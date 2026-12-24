# Live-Status: SEO, Crawler und Weiterleitungen

## SEO und Crawler

- Das Theme ist die einzige Quelle für Title, Meta, Canonical, Robots und
  Schema; es gibt kein SEO-Plugin. Resolver in `inc/seo-meta.php`, Schema in
  `inc/org-schema.php`.
- `/robots.txt` und `/llms.txt` sind Theme-Routen. Die `llms.txt` im
  Repo-Root ist ein Abzug der Route (`lint-entity-crawler-signals.php
  --write-llms`), kein zweiter Pflegeort.
- Sitemap: `/wp-sitemap.xml`; ausgeschlossene und `noindex, follow`-Slugs
  zentral in `inc/seo-meta.php` und `inc/helpers*.php`. `lastmod` von Seiten,
  deren Inhalt im Theme liegt, kommt aus `hu_get_template_content_dates()` in
  `inc/sitemap.php`; bei sichtbarer Inhaltsänderung dort das Datum nachziehen.
- Query-Ownership: `docs/seo/query-ownership.csv`, geprüft mit
  `agents/skills/seo-agent/scripts/intent-gate.sh`.
- og:image: Routen mit Theme-Kachel (`hu_get_route_social_image()`) gehen vor
  ACF-Feld und Beitragsbild. Standard für jede Seite ohne eigenes Bild ist seit
  2026-09-25 `assets/img/standard-og.jpg` (1200 × 630, JPG), nicht mehr das
  Porträt im Hochformat; kommt das Porträt noch als Seitenbild an, ersetzt die
  Kachel es ebenfalls. Alle Theme-Kacheln außer der Solar-Kachel erzeugt
  `scripts/build-og-images.py`.

## SEO / GEO Final Cut

- Seit 2026-10-06 gilt die kommerzielle Kernarchitektur als Final Cut:
  WordPress-Entwicklung, technisches SEO, Tracking/Attribution, Conversion,
  Landingpages und White-Label. Solar/Wärmepumpe bleibt eine spezialisierte
  Vertikale mit eigenem Cluster und eigenem Funnel.
- `inc/final-cut-authority.php` bildet den kontextuellen Core-Graph zwischen
  den kommerziellen Query-Ownern. Pro Seite maximal drei fachlich angrenzende
  Ziele; Supporting-Artikel können Ziel sein, rendern aber keinen zusätzlichen
  Linkblock. Der Solar-Cluster bleibt davon getrennt.
- `inc/schema-positioning.php` spiegelt dieselbe Hierarchie im globalen
  OfferCatalog: Website, Landingpage, Conversion Tracking, Server-Side,
  Conversion, White-Label; Energie zuletzt als Spezialisierung.
- Die öffentliche Entity-Rolle ist WordPress-Entwickler. Die Startseite bleibt
  aus SEO-Gründen Query-Owner für `wordpress freelancer` und
  `wordpress freelancer hannover`; Suchintent und Entity-Rolle werden nicht
  mehr gleichgesetzt.
- Die vier Werkstatt-Dossiers heißen ab derselben Revision:
  Leadökonomie & Energie, WordPress & technisches SEO, Tracking & Attribution,
  Conversion & Landingpages.
- Historische GSC-Sichtbarkeit, insbesondere Solar/Leadgen, wird als
  Legacy-/Bestandssignal interpretiert und nicht als Zielgewicht der neuen
  Positionierung. Neue Entscheidungen folgen Query Ownership, aktuellem Intent,
  Business-Fit und stabilen Nachher-Daten.
- GEO bleibt Teil der SEO-Architektur: Person/Organization/Service-Konsistenz,
  zitierfähige Primärsubstanz und Retrieval-Zugänglichkeit; kein eigener
  Sonder-Markup-Pfad neben klassischer SEO.

## SEO-Cockpit-Rückbau

- Der PR entfernt Reporting, Search-Console-Zugriffe und Cockpit-Cron-Jobs aus
  der Theme-Laufzeit. Title, Meta, Schema, Sitemap, robots.txt und IndexNow
  werden weiterhin vom Theme ausgeliefert.
- Live-Abnahme der neuen Theme-Version steht aus. Die bisherige
  Reporting-Architektur ist in der [V3-Dokumentation](../../archive/SEO_COCKPIT_DASHBOARD_V3.md)
  beschrieben.

## Weiterleitungen und entfernte Routen

- 301 auf `/solar-waermepumpen-leadgenerierung/#marktcheck`: `/system-diagnose/`,
  `/anfrage-system-analyse/`, `/readiness-diagnose/`, `/anfrage/`,
  `/growth-audit/`, `/audit/`, `/customer-journey-audit/`, `/360-audit/`,
  `/wordpress-tech-audit/`.
- Weitere 301: `/stack-solar/` → Energie-Money-Page, `/stack-agentur/` →
  `/whitelabel-retainer/`, `/meta-ads/` → Beitrag `meta-ads-fuer-b2b`,
  `/solar-leads-kaufen-lohnt-sich/` und `/photovoltaik-leads-tco-rechnung/` →
  `/solar-leads-kaufen-alternative/`, `/ergebnisse/`, `/case-studies/` und
  `/case-studies-e-commerce/` → `/case-study-solar-leadgenerierung/` (ein
  Schritt, Query-String bleibt), `/wordpress-agentur/` →
  `/wordpress-agentur-hannover/`, `/category/owned-leads/` →
  `/solar-leads-kaufen-alternative/`.
- 301 von `/<beitrag>/<autoren-slug>/` auf den Beitrag
  (`inc/post-permalink-author-redirect.php`, geprüft mit `npm run test:permalinks`).
  Greift nur, solange die Permalink-Struktur kein `%author%` enthält.
  Am 2026-12-02 für `/checkfox-solar-waermepumpe-einordnung/hasim/` und
  `/meta-ads-fuer-b2b/hasim/` live als direkte 301 auf die Elternseite bestätigt.
- `410 Gone` (`nexus_get_retired_gone_paths()`): `/wordpress-seo-hannover/`,
  `/core-web-vitals/`, `/conversion-rate-optimization/`,
  `/wordpress-wartung-hannover/`, `/seo/`, `/kostenlose-tools/`, `/tools/`,
  `/website-performance-analyse/`, `/roi-rechner/`, `/audit-linkedin/`,
  `/shopify-wartungsvertrag/`.
- Die ehemaligen Asset-Pfade erhalten direkte 301-Ziele oder 410 aus
  `inc/legacy-system-retirement.php`, keine Dashboard- oder Asset-Fallbacks.
