<?php
/** Envoi du formulaire de contact. Les adresses e-mail sont réglées dans commun.php. */
declare(strict_types=1);
require __DIR__ . '/commun.php';

const MAX_PAR_HEURE = 5;
const OBJETS = [
    'benevole' => 'Devenir bénévole',
    'partenaire' => 'Devenir partenaire',
    'famille' => 'Demander un soutien',
    'autre' => 'Autre demande',
];

function fin(int $code, bool $ok): never
{
    repondre($code, $ok, '/contact/#' . ($ok ? 'envoye' : 'erreur'));
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    fin(405, false);
}
// Champ invisible : seul un robot le remplit. On répond « ok » sans rien envoyer.
if (champ('site', 200) !== '' ) {
    fin(200, true);
}

$prenom = ligne(champ('prenom', 80));
$nom = ligne(champ('nom', 80));
$email = filter_var(champ('email', 160), FILTER_VALIDATE_EMAIL);
$objet = OBJETS[champ('objet', 20)] ?? null;
$message = champ('message', 5000);

if ($prenom === '' || $nom === '' || $email === false || $objet === null || $message === '') {
    fin(422, false);
}
if (tropDEnvois('contact', MAX_PAR_HEURE)) {
    fin(429, false);
}

$corps = "$message\n\n--\n$prenom $nom\n$email\nMessage envoyé depuis le formulaire du site";
$envoye = envoyerMail(DESTINATAIRE, "[Site] $objet", $corps, $email);
fin($envoye ? 200 : 500, $envoye);
