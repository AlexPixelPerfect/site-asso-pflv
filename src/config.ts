// Informations modifiables du site, regroupées ici.
export const EMAIL = 'assopourflavie@gmail.com';

export const LIENS = {
  devenirDonneur: 'https://www.dondemoelleosseuse.fr/se_preinscrire',
  infosDonMoelle: 'https://www.dondemoelleosseuse.fr/tout-savoir-sur-le-don-de-moelle',
  facebook: 'https://www.facebook.com/groups/851699191265003?locale=fr_FR',
  instagram: 'https://www.instagram.com/pourf_lavie',
  jardinCreatif: 'http://www.jardin-creatif.fr/',
  // À compléter quand le site existe. Vide : le logo s'affiche sans lien.
  pixelPerfect: '',
};

/** Dossier où le site est servi : « / » en production, « /site-asso-pflv/ » sur GitHub Pages. */
export const BASE = import.meta.env.BASE_URL;

export const PAGES = {
  accueil: BASE,
  association: `${BASE}association/`,
  donneur: `${BASE}#devenir-donneur`,
  colorRun: `${BASE}color-run-evenementassociationpourf-lavie/`,
  don: `${BASE}don/`,
  adherer: `${BASE}adherer/`,
  contact: `${BASE}contact/`,
  mentions: `${BASE}mentions-legales/`,
  confidentialite: `${BASE}politiques-de-confidentialite/`,
  cookies: `${BASE}politique-de-cookies/`,
  cgu: `${BASE}conditions-generales-dutilisation/`,
};

export const MENU = [
  { titre: 'Accueil', url: PAGES.accueil },
  { titre: 'L’association', url: PAGES.association },
  { titre: 'Devenir donneur', url: PAGES.donneur },
  { titre: 'Adhérer', url: PAGES.adherer },
  { titre: 'Contact', url: PAGES.contact },
];

/** Montants en euros. DON_MAX et PRIX_ADHESION sont à garder identiques à public/paiement.php. */
export const MONTANTS_DON = [10, 25, 50, 100];
export const DON_CONSEILLE = 25;
export const DON_MAX = 5000;
export const PRIX_ADHESION = 25;

/** Objets du formulaire. La clé sert aux liens du type /contact/?objet=benevole */
export const OBJETS = {
  benevole: 'Devenir bénévole',
  partenaire: 'Devenir partenaire',
  famille: 'Demander un soutien',
  autre: 'Autre demande',
};
