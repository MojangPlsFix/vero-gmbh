# vero-gmbh

Website der Vero GmbH. Gebaut mit [Astro](https://astro.build), ausgeliefert als reines HTML über GitHub Pages. Kein PHP, keine Cookies, kein Tracking.

## Lokal starten

```bash
npm install
npm run dev
```

## Inhalte ändern

| Was | Wo |
| --- | --- |
| Telefon, E-Mail, Adresse, Leistungstexte | `src/data/firma.js` |
| Startseite | `src/pages/index.astro` |
| Impressum, Datenschutz | `src/pages/impressum.astro`, `src/pages/datenschutz.astro` |
| Farben und Layout | `src/styles/global.css` |
| Titel, Vorschaubild, Meta-Angaben | `src/layouts/Layout.astro` |

## Veröffentlichen

Jeder Push auf `main` baut die Website und veröffentlicht sie. Dafür muss im Repository unter **Settings → Pages → Source** die Option **GitHub Actions** gewählt sein.

Als Hauptadresse für Suchmaschinen ist `https://www.vero-gmbh.at` eingetragen (`astro.config.mjs`, `public/robots.txt`, `public/sitemap.xml`).
