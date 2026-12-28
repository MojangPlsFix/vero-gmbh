import { defineConfig } from 'astro/config';

export default defineConfig({
  // Endgültige Adresse: steht in canonical, Open Graph und den strukturierten Daten.
  site: 'https://www.vero-gmbh.at',
  // Adressen bleiben wie bisher: /impressum.html, /datenschutz.html
  build: { format: 'file', inlineStylesheets: 'always' },
});
