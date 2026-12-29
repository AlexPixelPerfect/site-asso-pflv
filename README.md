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

Cette version est un aperçu : elle n'est pas référencée par Google et le formulaire de contact y affiche
son message d'échec, car GitHub Pages n'exécute pas le PHP. Le site officiel reste à déposer chez l'hébergeur.
Dans le code, écrire les liens internes avec `PAGES` ou `BASE` (`src/config.ts`), jamais `/contact/` en dur.

## Où modifier quoi

- Adresse e-mail, lien de don, menu, objets du formulaire : `src/config.ts`
- Textes des pages : `src/pages/`
- En-tête, pied de page, formulaire, partenaires : `src/components/`
- Couleurs et styles communs : `src/styles/global.css`
- Image de partage (Facebook, WhatsApp…) : `public/partage.jpg`
- Images : `src/assets/` (redimensionnées et allégées automatiquement)

## Couleurs

Les couleurs vives (`--rose`, `--jaune`, `--vert-pied`) servent aux aplats. Pour du texte,
utiliser `--rose-texte`, `--orange-texte`, `--vert-texte` ou `--encre`, assez foncées pour rester lisibles.

## Formulaire de contact

Le formulaire est envoyé par `public/contact.php`, copié dans `dist/` au moment du build.
Avant la mise en ligne :

1. créer chez l'hébergeur l'adresse indiquée par `EXPEDITEUR` dans `contact.php` ;
2. vérifier que l'hébergement utilise PHP 8 ou plus récent ;
3. une fois en ligne, envoyer un message de test et vérifier aussi les indésirables.

Les objets de la liste sont définis à deux endroits, à garder identiques :
`OBJETS` dans `src/config.ts` et dans `public/contact.php`.
En local, PHP ne tourne pas : le formulaire affiche donc son message d'échec, c'est normal.
