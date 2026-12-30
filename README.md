# Site de l'association Pour (F) la vie

Site statique construit avec [Astro](https://astro.build), sans WordPress.

## Commandes

- `npm install` : installe les outils (la première fois)
- `npm run dev` : site en local sur http://localhost:4321, mis à jour à chaque modification
- `npm run build` : crée le site final dans `dist/`
- `npm run preview` : affiche le contenu de `dist/`
- `npm run check` : vérifie les types et les composants
- `npm run check:liens` : après un build, vérifie les liens, images et ancres internes

## Vérification et mise en ligne automatiques

À chaque push, GitHub Actions (`.github/workflows/site.yml`) lance ces vérifications et le build.
Sur `main`, si tout est bon, le site est publié sur https://alexpixelperfect.github.io/site-asso-pflv/

À faire une seule fois : dans GitHub, *Settings > Pages > Source*, choisir *GitHub Actions*.

Cette version est un aperçu : elle n'est pas référencée par Google et les formulaires (contact, don, adhésion) y affichent
leur message d'échec, car GitHub Pages n'exécute pas le PHP. Le site officiel reste à déposer chez l'hébergeur.
Dans le code, écrire les liens internes avec `PAGES` ou `BASE` (`src/config.ts`), jamais `/contact/` en dur.

## Où modifier quoi

- Adresse e-mail, montants des dons, menu, objets du formulaire : `src/config.ts`
- Textes des pages : `src/pages/`
- En-tête, pied de page, formulaire, partenaires : `src/components/`
- Couleurs et styles communs : `src/styles/global.css`
- Image de partage (Facebook, WhatsApp…) : `public/partage.jpg`
- Mail de bienvenue des adhérents : `public/mail-adhesion.php` (version mise en page) et `public/webhook-stripe.php` (version texte), à garder identiques.
  Il affiche les images de `public/email/` : ne pas les renommer ni les supprimer, les mails déjà reçus en dépendent
- Images : `src/assets/` (redimensionnées et allégées automatiquement)

## Couleurs

Les couleurs vives (`--rose`, `--jaune`, `--vert-pied`) servent aux aplats. Pour du texte,
utiliser `--rose-texte`, `--orange-texte`, `--vert-texte` ou `--encre`, assez foncées pour rester lisibles.

## Formulaire de contact

Le formulaire est envoyé par `public/contact.php`, copié dans `dist/` au moment du build.
Avant la mise en ligne :

1. autoriser l'hébergeur à envoyer des e-mails au nom du domaine de `EXPEDITEUR` (`public/commun.php`), avec les réglages DNS SPF et DKIM ;
2. vérifier que l'hébergement utilise PHP 8 ou plus récent ;
3. une fois en ligne, envoyer un message de test et vérifier aussi les indésirables.

Les objets de la liste sont définis à deux endroits, à garder identiques :
`OBJETS` dans `src/config.ts` et dans `public/contact.php`.
En local, PHP ne tourne pas : les formulaires affichent donc leur message d'échec, c'est normal.

## Dons et adhésions (Stripe)

1. `/don/` et `/adherer/` envoient le choix à `public/paiement.php`, qui ouvre la page de paiement Stripe.
2. Une fois le paiement confirmé, Stripe appelle `public/webhook-stripe.php` : l'association reçoit un e-mail,
   et le nouvel adhérent un message de bienvenue.

Le prix de l'adhésion et le don maximum sont définis à deux endroits, à garder identiques :
`src/config.ts` et `public/paiement.php`.

### Mise en service

1. Dans Stripe, créer une clé restreinte avec le seul droit d'écriture sur *Checkout Sessions*.
2. Créer un webhook vers `https://associationpourf-lavie.fr/webhook-stripe.php` avec les événements
   `checkout.session.completed` et `checkout.session.async_payment_succeeded`.
3. Copier `config-stripe.exemple.php` sous le nom `config-stripe.php` **à côté** de `public_html`, jamais dedans,
   puis y coller la clé et le secret du webhook. Ne jamais les mettre dans Git.
4. Dans les e-mails clients de Stripe, activer « Paiements réussis » pour envoyer les reçus de paiement.

Commencer avec les clés de test, sur un site de test ayant son propre dossier. Les e-mails y portent la mention [TEST].
Le dossier `stripe-traites`, créé à côté de `public_html`, évite d'envoyer deux fois les mêmes e-mails : le conserver.

Les adhérents se retrouvent dans Stripe : le type, le nom, le téléphone et `fin_adhesion` sont dans les métadonnées des paiements.
Les reçus de paiement Stripe ne sont pas des reçus fiscaux : ceux-ci restent à mettre en place.
