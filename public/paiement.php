<?php
/**
 * Prépare un don ou une adhésion, puis envoie la personne sur la page de paiement Stripe.
 * Aucune donnée bancaire ne passe par ce site.
 */
declare(strict_types=1);
require __DIR__ . '/commun.php';

// À garder identiques à src/config.ts.
const PRIX_ADHESION = 25;
const DON_MAX = 5000;

const MAX_PAR_HEURE = 20;
const VERSION_STRIPE = '2026-12-16.endive';

$type = champ('type', 20);
$page = $type === 'adhesion' ? 'adherer' : 'don';

function refuser(int $code): never
{
    global $page;
    repondre($code, false, "/$page/#erreur");
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    refuser(405);
}
// Champ invisible : seul un robot le remplit.
if (champ('site', 200) !== '') {
    refuser(422);
}

$infos = ['type' => $type];
$options = [];
if ($type === 'don') {
    $choix = champ('montant', 10);
    $saisie = $choix === 'autre' ? champ('montant_libre', 10) : $choix;
    $montant = preg_match('/^[1-9]\d{0,3}$/D', $saisie) === 1 ? (int) $saisie : 0;
    if ($montant < 1 || $montant > DON_MAX) {
        refuser(422);
    }
    $libelle = 'Don à l’association Pour (F) la vie';
    $annulation = "?annule=1&montant=$montant";
    $options['submit_type'] = 'donate';
} elseif ($type === 'adhesion') {
    $montant = PRIX_ADHESION;
    $prenom = ligne(champ('prenom', 80));
    $nom = ligne(champ('nom', 80));
    $email = filter_var(champ('email', 160), FILTER_VALIDATE_EMAIL);
    $telephone = ligne(champ('telephone', 30));
    if ($prenom === '' || $nom === '' || $email === false || champ('accord', 5) !== 'oui') {
        refuser(422);
    }
    $fin = new DateTimeImmutable('+1 year', new DateTimeZone('Europe/Paris'));
    $infos += ['prenom' => $prenom, 'nom' => $nom, 'telephone' => $telephone, 'fin_adhesion' => $fin->format('Y-m-d')];
    $libelle = 'Adhésion d’un an à l’association Pour (F) la vie';
    $annulation = '?annule=1';
    $options['customer_email'] = $email;
} else {
    refuser(422);
}

$config = configStripe();
if ($config === null) {
    refuser(500);
}
if (tropDEnvois('paiement', MAX_PAR_HEURE)) {
    refuser(429);
}

$infos = array_filter($infos, static fn (string $v): bool => $v !== '');
$site = rtrim($config['site'], '/');
$requete = curl_init(($config['api'] ?? 'https://api.stripe.com') . '/v1/checkout/sessions');
curl_setopt_array($requete, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 5,
    CURLOPT_TIMEOUT => 15,
    CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $config['cle'], 'Stripe-Version: ' . VERSION_STRIPE],
    CURLOPT_POSTFIELDS => http_build_query($options + [
        'mode' => 'payment',
        'locale' => 'fr',
        // Carte seulement, sans Klarna ni les autres moyens activés dans Stripe.
        'allowed_payment_method_types' => ['card'],
        'line_items' => [[
            'quantity' => 1,
            'price_data' => [
                'currency' => 'eur',
                'unit_amount' => $montant * 100,
                'product_data' => ['name' => $libelle],
            ],
        ]],
        'customer_creation' => 'always',
        'billing_address_collection' => 'required',
        'metadata' => $infos,
        'payment_intent_data' => ['description' => $libelle, 'metadata' => $infos],
        'success_url' => "$site/merci/$type/",
        'cancel_url' => "$site/$page/$annulation",
    ]),
]);
$reponse = curl_exec($requete);
$session = is_string($reponse) ? json_decode($reponse, true) : null;
$url = $session['url'] ?? null;
if (!is_string($url)) {
    // Ni les clés ni les coordonnées ne sont écrites dans le journal.
    error_log('Stripe : ' . ($session['error']['code'] ?? $session['error']['type'] ?? curl_error($requete) ?: 'réponse illisible'));
    refuser(502);
}
repondre(200, true, $url, ['url' => $url]);
