# Live Status

Index. Der Ist-Zustand laut Repository steht je Bereich in `live-status/`.
Nur die Datei lesen, die zur Aufgabe gehört. `npm run -s context -- /route/`
nennt sie samt Template, Assets, Tests und Zeilenbereich.

| Bereich | Datei |
| --- | --- |
| `/`, `/hasim-uener/` | [startseite](live-status/startseite.md) |
| Rolle, Wege, Kopf, Fuß, 404 | [navigation](live-status/navigation.md) |
| `/kontakt/`, REST-Endpunkte, CRM, Mail, Herkunft, Messung, Cal.com | [kontakt-crm](live-status/kontakt-crm.md) |
| KI-Chat-Assistent | [chat](live-status/chat.md) |
| `/whitelabel-retainer/` | [white-label](live-status/white-label.md) |
| `/wordpress-website-erstellen-lassen/` | [website](live-status/website.md) |
| `/ga4-tracking-setup/`, `/server-side-tracking-b2b/`, `/server-side-tracking-kosten/` | [tracking](live-status/tracking.md) |
| Performance, Online Marketing Freelancer, Landingpage, Conversion, Wartung, Meta Ads, technisches SEO, Übernahme | [leistungen](live-status/leistungen.md) |
| Agentur, Webdesign und WooCommerce Hannover | [hannover](live-status/hannover.md) |
| Solar, Wärmepumpe, Portal-Vergleiche, Konsolidierung | [solar](live-status/solar.md) |
| `/referenzen/`, Fallstudie, Belegregeln | [nachweise](live-status/nachweise.md) |
| Blog, Fachartikel, Artikel-Bausteine, Glossar | [blog-glossar](live-status/blog-glossar.md) |
| Meta, Schema, Sitemap, 301/410 | [seo](live-status/seo.md) |
| Abnahmen, Kanon und Guards, Seitenanlage, Barrierefreiheit, offene Punkte | [plattform](live-status/plattform.md) |

## Pflege

- Die Dateien beschreiben den Ist-Zustand, keinen Verlauf. Neue Einträge
  ersetzen den betroffenen Absatz, statt oben einen datierten Abschnitt
  anzuhängen; der Verlauf gehört in Commit-Nachrichten.
- Eine Route gehört in genau eine Datei. Größe begrenzt
  `scripts/context-budget.py`; wächst ein Bereich darüber, nach Routen teilen.
- Frühere Fassungen: `git show ad69c5c:docs/architecture/LIVE_STATUS.md`
  (chronologisch, bis 2026-09-22) und
  `git show fe2bfeb:docs/architecture/LIVE_STATUS.md` (eine Datei, bis 2026-12-24).
