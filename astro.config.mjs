import { defineConfig } from 'astro/config';

export default defineConfig({
  // Endgültige Adresse: steht in canonical, Open Graph und den strukturierten Daten.
  site: 'https://www.vero-gmbh.at',
  // GitHub Pages liegt ohne eigene Domain unter /vero-gmbh; der Workflow setzt den Wert selbst.
  base: process.env.BASE_PATH || '/',
  // Adressen bleiben wie bisher: /impressum.html, /datenschutz.html
  build: { format: 'file', inlineStylesheets: 'always' },
});
