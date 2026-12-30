<?php
/**
 * Appelé par Stripe quand un paiement est confirmé : prévient l'association
 * et souhaite la bienvenue aux nouveaux adhérents.
 */
declare(strict_types=1);
require __DIR__ . '/commun.php';
require __DIR__ . '/mail-adhesion.php';

const TOLERANCE = 300;
const EVENEMENTS = ['checkout.session.completed', 'checkout.session.async_payment_succeeded'];

function finir(int $code, string $texte): never
{
    http_response_code($code);
    header('Content-Type: text/plain; charset=utf-8');
    echo $texte;
    exit;
}

function signatureValide(string $corps, string $entete, string $secret): bool
{
    $date = '';
    $signatures = [];
    foreach (explode(',', $entete) as $partie) {
        [$cle, $valeur] = explode('=', trim($partie), 2) + [1 => ''];
        if ($cle === 't') {
            $date = $valeur;
        } elseif ($cle === 'v1') {
            $signatures[] = $valeur;
        }
    }
    if ($secret === '' || !ctype_digit($date) || abs(time() - (int) $date) > TOLERANCE) {
        return false;
    }
    $attendue = hash_hmac('sha256', "$date.$corps", $secret);
    foreach ($signatures as $signature) {
        if (hash_equals($attendue, $signature)) {
            return true;
        }
    }
    return false;
}

$config = configStripe();
if ($config === null) {
    finir(500, 'configuration absente');
}
$corps = (string) file_get_contents('php://input');
if (!signatureValide($corps, $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '', $config['webhook'] ?? '')) {
    finir(400, 'signature refusée');
}

$evenement = json_decode($corps, true);
$session = $evenement['data']['object'] ?? [];
$infos = $session['metadata'] ?? [];
$type = $infos['type'] ?? '';
if (
    !in_array($evenement['type'] ?? '', EVENEMENTS, true)
    || !in_array($type, ['don', 'adhesion'], true)
    || ($session['payment_status'] ?? '') !== 'paid'
) {
    finir(200, 'rien à faire');
}
$id = (string) ($session['id'] ?? '');
if (preg_match('/^cs_\w+$/D', $id) !== 1) {
    finir(400, 'session inconnue');
}

$client = $session['customer_details'] ?? [];
$email = filter_var($client['email'] ?? '', FILTER_VALIDATE_EMAIL) ?: '';
$nom = ligne($type === 'adhesion' ? "{$infos['prenom']} {$infos['nom']}" : (string) ($client['name'] ?? ''));
$montant = number_format(($session['amount_total'] ?? 0) / 100, 2, ',', ' ') . ' €';
$a = $client['address'] ?? [];
$adresse = array_filter([
    $a['line1'] ?? '', $a['line2'] ?? '',
    trim(($a['postal_code'] ?? '') . ' ' . ($a['city'] ?? '')), $a['country'] ?? '',
]);
$finAdhesion = $type === 'adhesion' ? (new DateTimeImmutable($infos['fin_adhesion']))->format('d/m/Y') : '';
$essai = ($session['livemode'] ?? false) ? '' : '[TEST] ';

$lignes = [
    $type === 'adhesion' ? 'Nouvelle adhésion payée en ligne.' : 'Nouveau don reçu en ligne.', '',
    "Montant : $montant", "Nom : $nom", "E-mail : $email",
];
if ($type === 'adhesion') {
    $lignes[] = 'Téléphone : ' . ($infos['telephone'] ?? 'non indiqué');
    $lignes[] = "Adhésion valable jusqu’au : $finAdhesion";
}
array_push($lignes, 'Adresse : ' . implode(', ', $adresse), '', 'Référence Stripe : ' . ($session['payment_intent'] ?? $id));

$sujet = $type === 'adhesion' ? 'Nouvelle adhésion' : 'Nouveau don';
$mails = ['association' => [DESTINATAIRE, "{$essai}[Site] $sujet : $montant", implode("\n", $lignes), $email ?: DESTINATAIRE]];
if ($type === 'adhesion' && $email !== '') {
    $mails['adherent'] = [
        $email,
        "{$essai}Bienvenue dans l’association Pour (F) la vie",
        "Bonjour {$infos['prenom']},\n\n"
        . "Merci ! Votre adhésion à l’association Pour (F) la vie est enregistrée.\n\n"
        . "Montant réglé : $montant\nValable jusqu’au : $finAdhesion\n\n"
        . "Votre adhésion ne se renouvelle pas automatiquement : aucun autre prélèvement ne sera effectué.\n\n"
        . "Merci de ne pas répondre directement à cet e-mail, envoyé automatiquement.\n"
        . 'Une question ? Écrivez-nous à ' . DESTINATAIRE . ".\n\n"
        . "À bientôt,\nL’association Pour (F) la vie",
        DESTINATAIRE,
        htmlAdhesion($config['site'], $infos['prenom'], $nom, $montant, $finAdhesion),
    ];
}

// Stripe peut envoyer deux fois le même événement : on note, par paiement, les e-mails déjà partis.
$dossier = dirname(__DIR__) . '/stripe-traites';
if (!is_dir($dossier)) {
    @mkdir($dossier, 0700);
}
$suivi = @fopen("$dossier/$id", 'c+');
if ($suivi === false) {
    error_log('Stripe : impossible d’écrire dans stripe-traites.');
    finir(500, 'suivi impossible');
}
flock($suivi, LOCK_EX);
$partis = explode("\n", (string) stream_get_contents($suivi));
$echec = false;
foreach ($mails as $cle => $mail) {
    if (in_array($cle, $partis, true)) {
        continue;
    }
    if (envoyerMail(...$mail)) {
        fwrite($suivi, "$cle\n");
    } else {
        $echec = true;
    }
}
fclose($suivi);
// En cas d'échec, Stripe rappellera cette page pendant trois jours.
finir($echec ? 500 : 200, $echec ? 'e-mail non envoyé' : 'ok');
