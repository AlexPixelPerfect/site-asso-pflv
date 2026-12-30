import { defineConfig } from 'astro/config';
import sitemap from '@astrojs/sitemap';

export default defineConfig({
  site: 'https://associationpourf-lavie.fr',
  // GitHub Pages sert le site dans un sous-dossier : le workflow l'indique avec BASE_PATH.
  base: process.env.BASE_PATH ? `${process.env.BASE_PATH}/` : '/',
  trailingSlash: 'always',
  integrations: [sitemap({ filter: (page) => !page.includes('/merci/') })],
});
