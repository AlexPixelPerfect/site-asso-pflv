// Informations modifiables du site, regroupées ici.
export const EMAIL = 'assopourflavie@gmail.com';

export const LIENS = {
  // À remplacer par l'adresse du formulaire de don HelloAsso dès qu'il est créé.
  don: 'https://www.helloasso.com/associations/pour-f-la-vie',
  devenirDonneur: 'https://www.dondemoelleosseuse.fr/se_preinscrire',
  infosDonMoelle: 'https://www.dondemoelleosseuse.fr/tout-savoir-sur-le-don-de-moelle',
  facebook: 'https://www.facebook.com/groups/851699191265003?locale=fr_FR',
  instagram: 'https://www.instagram.com/pourf_lavie',
  jardinCreatif: 'http://www.jardin-creatif.fr/',
  // À compléter quand le site existe. Vide : le logo s'affiche sans lien.
  pixelPerfect: '',
};

export const PAGES = {
  accueil: '/',
  association: '/association/',
  donneur: '/#devenir-donneur',
  colorRun: '/color-run-evenementassociationpourf-lavie/',
  contact: '/contact/',
  mentions: '/mentions-legales/',
  confidentialite: '/politiques-de-confidentialite/',
  cookies: '/politique-de-cookies/',
  cgu: '/conditions-generales-dutilisation/',
};

export const MENU = [
  { titre: 'Accueil', url: PAGES.accueil },
  { titre: 'L’association', url: PAGES.association },
  { titre: 'Devenir donneur', url: PAGES.donneur },
  { titre: 'Contact', url: PAGES.contact },
];

/** Objets du formulaire. La clé sert aux liens du type /contact/?objet=benevole */
export const OBJETS = {
  benevole: 'Devenir bénévole',
  partenaire: 'Devenir partenaire',
  famille: 'Demander un soutien',
  autre: 'Autre demande',
};
