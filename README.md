# vero-gmbh

Website der Vero GmbH. Gebaut mit [Astro](https://astro.build), ausgeliefert als reines HTML auf dem Webspace von World4You. Nur das Kontaktformular braucht PHP. Keine Cookies, kein Tracking.

## Lokal starten

```bash
npm install
npm run dev
```

Der Entwicklungsserver führt kein PHP aus. Das Formular lässt sich nur auf einem Webserver mit PHP testen.

## Inhalte ändern

| Was | Wo |
| --- | --- |
| Telefon, E-Mail, Adresse, Leistungstexte | `src/data/firma.js` |
| Startseite | `src/pages/index.astro` |
| Impressum, Datenschutz | `src/pages/impressum.astro`, `src/pages/datenschutz.astro` |
| Kontaktformular: Prüfung, Empfänger | `public/kontakt.php` |
| Weiterleitung auf HTTPS, 404-Seite, Sperre von `/stats/` | `public/.htaccess` |
| Farben und Layout | `src/styles/global.css` |
| Titel, Vorschaubild, Meta-Angaben | `src/layouts/Layout.astro` |
| Logo in allen Fassungen, Brandbook | `marke/` |
| Symbol im Browser-Tab | `public/favicon.svg`, `public/favicon.png` |

## Brandbook

`marke/brandbook.pdf` ist die Fassung zum Weitergeben, `marke/brandbook.html` die Quelle. Nach Änderungen die HTML-Datei in Chrome öffnen und als PDF drucken (Hintergrundgrafiken einschalten). Der Ordner `marke/` wird nicht auf die Website übertragen, nur das Logo im Kopfbereich kommt von dort.

## Veröffentlichen

Jeder Push auf `main` baut die Website und überträgt sie per rsync in den Ordner `web/` am Webspace. Andere Branches werden nur gebaut.

Der private SSH-Schlüssel dafür liegt als Secret `W4Y_SSH_KEY` im Repository. Der Schlüssel ist nur für diesen Zweck da, sein öffentlicher Teil ist im Kundenbereich von World4You eingetragen (`~/.ssh/authorized_keys` am Webspace wird ignoriert).

Als Hauptadresse für Suchmaschinen ist `https://www.vero-gmbh.at` eingetragen (`astro.config.mjs`, `public/robots.txt`, `public/sitemap.xml`).
