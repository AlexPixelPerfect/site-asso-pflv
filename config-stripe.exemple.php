<?php
/**
 * Modèle à copier sous le nom config-stripe.php, UN DOSSIER AU-DESSUS du site
 * (à côté de public_html, jamais dedans). Ne jamais mettre les vraies clés dans Git.
 */
return [
    // Adresse du site, pour revenir après le paiement.
    'site' => 'https://associationpourf-lavie.fr',
    // Clé restreinte Stripe, avec le seul droit d'écriture sur Checkout Sessions.
    'cle' => 'rk_test_A_REMPLACER',
    // Secret de signature du webhook.
    'webhook' => 'whsec_A_REMPLACER',
];
