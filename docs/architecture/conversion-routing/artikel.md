# Conversion Routing: Artikel und Glossar

Regeln und Routentabelle: [CONVERSION_ROUTING](../CONVERSION_ROUTING.md).

## Artikel mit konkretem Projektanlass

In `template-parts/single-reader.php` haben diese Artikel einen eigenen
Kontext vor den allgemeinen Dossier-Zielen. Dieselben Ziele erscheinen
unter „Weiterarbeiten“; die vorhandenen Abschnittsmarker
`article_context_bridge` und `article_next_steps` bleiben erhalten.

- `/meta-ads-fuer-b2b/` und `/owned-leads-statt-ad-miete/` behalten das
  Dossier Leadgenerierung. Für diese beiden B2B-Ratgeber gilt die Projekttür
  im Kopf. Die Kontextlinks führen zu Performance Marketing und GA4, der
  Service-Link unter dem Artikel zum Landingpage-Angebot.
- `/b2b-landingpage-optimieren/` trennt die Analyse einer bestehenden Strecke
  vom Auftrag für eine neue Landingpage. Das CRO-Archiv bietet beide Wege.
- `/wordpress-wartung-kosten/` führt zur Wartung und zum Übernahme-Check.
  `/server-side-tracking-kosten/` und `/server-side-tracking-gtm/` führen zur
  Server-Side-Leistung und zum Paketvergleich auf `/ga4-tracking-setup/#messleiter`.
- `/wordpress-seo-keine-anfragen/`: primär Umfang und Preis der
  Anfragesystem-Analyse auf `/conversion-optimierung/`, sekundär
  `hu_get_contact_intake_url('analysis', 'conversion')`. Die lokale
  Hannover-Seite ist hier kein nächster Schritt.
- `/wordpress-projekte-auslagern/`: primär White-Label-Zusammenarbeit,
  sekundär die konkrete Aufgabe unter `/whitelabel-retainer/?case=aufgabe#aufgabe`.
  Im Kopf steht der Test-Sprint. Unter dem Beitrag stehen die Leistungen des Sprints
  (`#test-sprint`) und die Aufgabenbeschreibung (`cta_footer_whitelabel_task`).

Auf `/conversion-optimierung/` kann der Besucher direkt am Fallbeleg eine
Analyse anfragen (`cro_offer_proof_analysis`, Kategorie `lead_gen`, Abschnitt
`cro_offer_proof`). Ziel und Preis entsprechen den übrigen Analyse-CTAs.
Der bestehende Fallstudien-Link (`cro_offer_proof_case`) bleibt erhalten.
Die Zahlen vergleichen Anfragequellen; Gesamtanfragen, vorqualifizierte
CRM-Leads und der erreichte Kampagnen-CPL bleiben getrennt erläutert.

## Blog-Cornerstone `/website-relaunch/`

Der Beitrag besitzt die informationelle Query „website relaunch“
(`docs/seo/query-ownership.csv`) und führt Leser mit Relaunch-Vorhaben direkt
in die Projektanfrage, nicht auf `/wordpress-agentur-hannover/`:

- **Abschluss-Tafel** (`[hu_abschluss]`, `inc/editorial-bausteine.php`):
  primär die Ersteinschätzung (`hu_first_assessment_url()`, Hook
  `blog_relaunch_close_ersteinschaetzung`), sekundär „Relaunch-Projekt
  anfragen“ (`/kontakt/?type=project&focus=relaunch`, Hook
  `blog_relaunch_close_project`), beide `data-track-category="lead_gen"`,
  `data-track-section="abschluss"`. Schalter der Ersteinschätzung aus: nur die
  Projektanfrage als primärer Button.

Kein Marktcheck: Der Beitrag steht im Dossier `cro`, nicht im Energie-Pfad.

## Fachartikel Agentic Coding (`/agentic-coding/`)

- **Abschluss-Tafel**: primär die Ersteinschätzung (Hook
  `blog_agentic_close_ersteinschaetzung`), sekundär „Projekt anfragen“
  (`/kontakt/?type=project&focus=website`, Hook `blog_agentic_close_project`),
  beide `data-track-category="lead_gen"`, `data-track-section="abschluss"`.
  Die Zusatzzeile verweist Agenturen auf `/whitelabel-retainer/`.

Kein Marktcheck: Der Beitrag steht im Dossier `wordpress-performance`.

## Technische SEO-Artikel — Konsistenzkorrektur 30.10.2026

Die zentralen URL-Schlüssel `seo` und `cwv` führen auf
`/technisches-seo-wordpress/` beziehungsweise dessen Abschnitt `#pruefumfang`.
Artikel-Kontext und verwandte Inhalte nutzen diese Ziele für das technische
SEO-Angebot. `agentur` bleibt `/wordpress-agentur-hannover/`; lokale
Query-Ownership und White-Label-Wege ändern sich nicht.

Der Leitartikel `/technisches-seo-performance-fundament/` bezieht sichtbare
Hauptüberschrift, Suchmetadaten und Article-Identität aus
`hu_get_seo_cornerstone_identity()`. Der anonymisierte Fall liest die
Kostenwerte und deren zeitliche Einordnung aus `e3-proof-canon.php`.

## Glossar: erst erklären, dann Projektbezug

`/glossar/` führt über alphabetische Begriffe auf vorhandene Detail- oder
Themenseiten. Die allgemeine Projektanfrage steht am Abschluss
(`cta_glossary_hub_project`, Kategorie `lead_gen`). Auf den Detailseiten
bleibt `cta_glossary_term_project` mit Kategorie `project` am Abschluss;
`cta_glossary_hero_project` entfällt zusammen mit dem früheren Hero-CTA.
Beide verbleibenden Links nutzen die kanonische Route `project_request`.
Verwandte Begriffe führen auf aktuell verfügbare Ziele; fehlende Detailseiten
werden ausgelassen. Allgemeine Performance-Begriffe verweisen auf passende
WordPress-Leistungen. Solar-Themeneinträge behalten ihre fachlichen Ziele.

## Vier Ratgeber mit Werkzeug (`inc/ratgeber.php`)

`/agentic-coding/`, `/website-relaunch/`, `/wordpress-projekte-auslagern/` und
`/wordpress-seo-keine-anfragen/` helfen auch Lesern, die nie anfragen. Deshalb
entfallen dort Kontextbrücke und Footer-CTA. Es bleiben drei Kontaktwege:
Kopfleiste, eine Textzeile im Ergebnis jedes Werkzeugs und die Abschluss-Tafel.

| Beitrag | Zeile im Werkzeug (`data-track-section="werkzeug"`) | Abschluss (`abschluss`) |
|---|---|---|
| Agentic Coding | `blog_agentic_tool_contact` | `blog_agentic_close_*` |
| Website-Relaunch | `blog_relaunch_tool_contact` | `blog_relaunch_close_*` |
| Keine Anfragen | `blog_keine_anfragen_tool_contact` | `blog_keine_anfragen_close_*` |
| Projekte auslagern | `blog_auslagern_tool_contact`, `blog_auslagern_ticket_contact` | `blog_auslagern_close_whitelabel_task` → `/whitelabel-retainer/#aufgabe`, `blog_auslagern_close_whitelabel` → White-Label-Seite |

Alle mit `data-track-category="lead_gen"`. Die Eingaben in den Werkzeugen
bleiben im Browser, sie werden weder gespeichert noch gemessen.
