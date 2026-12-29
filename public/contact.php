<?php
/**
 * Envoi du formulaire de contact.
 * EXPEDITEUR doit être une vraie boîte du domaine, créée chez l'hébergeur,
 * sinon les messages risquent d'être refusés ou classés en indésirables.
 */
declare(strict_types=1);

const DESTINATAIRE = 'assopourflavie@gmail.com';
const EXPEDITEUR = 'contact@associationpourf-lavie.fr';
const MAX_PAR_HEURE = 5;
const OBJETS = [
    'benevole' => 'Devenir bénévole',
    'partenaire' => 'Devenir partenaire',
    'famille' => 'Demander un soutien',
    'autre' => 'Autre demande',
];

function repondre(int $code, bool $ok): void
{
    if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok]);
    } else {
        header('Location: /contact/#' . ($ok ? 'envoye' : 'erreur'), true, 303);
    }
    exit;
}

/** Limite les envois par adresse IP. L'IP n'est stockée que sous forme d'empreinte. */
function tropDEnvois(): bool
{
    $cle = hash('sha256', __DIR__ . ($_SERVER['REMOTE_ADDR'] ?? ''));
    $f = @fopen(sys_get_temp_dir() . '/pflv_' . $cle, 'c+');
    if ($f === false) {
        return false;
    }
    flock($f, LOCK_EX);
    $limite = time() - 3600;
    $envois = array_filter(
        array_map('intval', explode(',', (string) stream_get_contents($f))),
        static fn (int $t): bool => $t > $limite
    );
    $trop = count($envois) >= MAX_PAR_HEURE;
    if (!$trop) {
        $envois[] = time();
    }
    ftruncate($f, 0);
    rewind($f);
    fwrite($f, implode(',', $envois));
    fclose($f);
    return $trop;
}

function champ(string $nom, int $max): string
{
    $v = $_POST[$nom] ?? '';
    if (!is_string($v) || preg_match('//u', $v) !== 1) {
        return '';
    }
    $v = trim($v);
    return strlen($v) <= $max * 4 ? $v : '';
}

/** Retire les retours à la ligne et caractères de contrôle (injection d'en-têtes). */
function ligne(string $v): string
{
    return trim((string) preg_replace('/[\x00-\x1F\x7F]+/', ' ', $v));
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    repondre(405, false);
}
// Champ invisible : seul un robot le remplit. On répond « ok » sans rien envoyer.
if (champ('site', 200) !== '' ) {
    repondre(200, true);
}

$prenom = ligne(champ('prenom', 80));
$nom = ligne(champ('nom', 80));
$email = filter_var(champ('email', 160), FILTER_VALIDATE_EMAIL);
$objet = OBJETS[champ('objet', 20)] ?? null;
$message = champ('message', 5000);

if ($prenom === '' || $nom === '' || $email === false || $objet === null || $message === '') {
    repondre(422, false);
}
if (tropDEnvois()) {
    repondre(429, false);
}

$corps = "$message\n\n--\n$prenom $nom\n$email\nMessage envoyé depuis le formulaire du site";
$envoye = mail(
    DESTINATAIRE,
    '=?UTF-8?B?' . base64_encode("[Site] $objet") . '?=',
    chunk_split(base64_encode($corps)),
    [
        'From' => 'Site Pour F la vie <' . EXPEDITEUR . '>',
        'Reply-To' => $email,
        'MIME-Version' => '1.0',
        'Content-Type' => 'text/plain; charset=UTF-8',
        'Content-Transfer-Encoding' => 'base64',
    ],
    '-f' . EXPEDITEUR
);
repondre($envoye ? 200 : 500, $envoye);
