// Vérifie que chaque lien, image, police et ancre interne de dist/ mène à quelque chose.
// Les sites externes ne sont pas testés : leur panne ne doit pas bloquer une mise en ligne.
import { existsSync, readdirSync, readFileSync, statSync } from 'node:fs';
import { join, relative, sep } from 'node:path';

const DIST = 'dist';
const BASE = process.env.BASE_PATH ? `${process.env.BASE_PATH}/` : '/';
const erreurs = new Set();
let total = 0;

const decoder = (s) => s.replaceAll('&quot;', '"').replaceAll('&#34;', '"').replaceAll('&#38;', '&').replaceAll('&amp;', '&');
const lire = (f) => readFileSync(f, 'utf8');
const fichiers = readdirSync(DIST, { recursive: true }).map((f) => join(DIST, f));
const pages = fichiers.filter((f) => f.endsWith('.html'));
if (!pages.length) { console.error('Aucune page dans dist/ : lancez d’abord npm run build.'); process.exit(1); }

function verifier(source, lien) {
  if (!lien || /^([a-z][a-z\d+.-]*:|\/\/)/i.test(lien)) return;
  total++;
  const signaler = (raison) => erreurs.add(`${relative(DIST, source)} : ${lien} (${raison})`);
  const adresse = relative(DIST, source).split(sep).join('/').replace(/index\.html$/, '');
  const url = new URL(lien, `http://local${BASE}${adresse}`);
  const chemin = decodeURIComponent(url.pathname);
  if (!chemin.startsWith(BASE)) return signaler(`hors de ${BASE}`);
  let cible = join(DIST, chemin.slice(BASE.length));
  if (existsSync(cible) && statSync(cible).isDirectory()) cible = join(cible, 'index.html');
  if (!existsSync(cible)) return signaler('introuvable');
  const ancre = decodeURIComponent(url.hash.slice(1));
  if (ancre && cible.endsWith('.html') && !lire(cible).includes(`id="${ancre}"`)) signaler('ancre absente');
}

for (const page of pages) {
  const html = lire(page);
  for (const [, attribut, valeur] of html.matchAll(/\s(href|src|action|poster|srcset)="([^"]*)"/g)) {
    const liens = attribut === 'srcset' ? valeur.split(',').map((s) => s.trim().split(/\s+/)[0]) : [valeur];
    liens.forEach((l) => verifier(page, decoder(l)));
  }
}
for (const f of fichiers.filter((f) => /\.(html|css)$/.test(f))) {
  // Les images data: contiennent parfois leurs propres url(), à ignorer.
  const texte = decoder(lire(f)).replace(/url\("data:[^"]*"\)|url\('data:[^']*'\)/g, '');
  for (const [, , lien] of texte.matchAll(/url\((["']?)([^"')]+)\1\)/g)) if (!lien.startsWith('#')) verifier(f, lien);
}

if (erreurs.size) {
  console.error(`${erreurs.size} lien(s) cassé(s) :\n${[...erreurs].map((e) => `- ${e}`).join('\n')}`);
  process.exit(1);
}
console.log(`${total} liens internes vérifiés dans ${pages.length} pages : tout est bon.`);
