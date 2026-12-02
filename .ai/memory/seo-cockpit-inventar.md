# SEO-Cockpit · Bestand vor dem Rückbau

Basis ist `23a591cf` auf `main`. Die Suche umfasste Dateinamen, PHP-Hooks, API-Aufrufe, gespeicherte Daten, Assets und Referenzen außerhalb des Theme-Moduls.

## Bleibt

| Datei | Aufgabe |
| --- | --- |
| `blocksy-child/inc/seo-meta.php` | Title, Description, Canonical, Robots, Open Graph und Twitter-Tags ausgeben, SEO-Felder und Legacy-Post-Meta lesen |
| `blocksy-child/inc/org-schema.php` | Strukturierte Daten und Personenseite |
| `blocksy-child/inc/sitemap.php` | Native WordPress-Sitemap, Legacy-Redirect und Ausschlussregeln |
| `blocksy-child/inc/robots-txt.php` | Inhalt von `/robots.txt` |
| `blocksy-child/inc/llms-txt.php`, `llms.txt` | Separater Routenindex für Crawler |
| `blocksy-child/inc/helpers.php` | Gemeinsame URL-, Indexierungs- und Routenlogik |
| `blocksy-child/inc/acf.php` und vorhandene Post-Meta-Daten | SEO-Pflege im Editor, unabhängig vom Cockpit |
| `blocksy-child/inc/seo-cockpit/seo-cockpit-indexnow.php` | Schlüsseldatei und automatische Meldungen bei Publikation, Änderung und Löschung. Die Admin-Ansicht und der Drilldown entfallen. Die begrenzte Historie wird beim Ping weiter protokolliert. |
| `blocksy-child/inc/post-permalink-author-redirect.php` | 301 für alte Autoren-Suffixe. Ursache war `%author%` in den Permalinks. |
| `blocksy-child/template-parts/seo-subpage-byline.php` | Autorenverweis mit absoluter Standard-URL über `home_url()` |
| `blocksy-child/inc/seo-cockpit/seo-cockpit-koko.php` | Cockpit-Adapter für Koko Analytics. Datei bleibt unangetastet und entfällt im Bootstrap mit dem Verbraucher. Offen für den PR ist eine mögliche weitere Nutzung des Adapters. |
| `blocksy-child/functions.php` | Verdrahtet die Ausgabemodule. Cockpit-Lader durch IndexNow und die einmalige Migration ersetzen. |
| `scripts/tests/author-permalink-redirect.php` | Regressionstest für alte Permalinks, um die zweite gemeldete URL ergänzen |
| `blocksy-child/inc/header.php` | Navigation und Fallback. Nur die Referenz auf den entfernten Verbraucher ist veraltet. |
| `seo-research/`, SEO-Analyse- und Export-Skills außerhalb von `seo-cockpit-dev`, historische Audits | Recherche, bereitgestellte CSVs und manuelle Auswertung außerhalb der WordPress-Laufzeit |
| `docs/architecture/SYSTEM_MAP.md`, `docs/architecture/LIVE_STATUS.md`, `docs/systems/seo-cockpit.md` | Aktuelle Verantwortlichkeiten und Abnahme nachführen. Frühere Cockpit-Konzepte als historische Referenz belassen. |

## Raus

Dateipfade in der Tabelle sind relativ zu `blocksy-child/inc/seo-cockpit/`. Die Market- und Research-Module haben im Theme ausschließlich Verbraucher im Cockpit. Recherche und Daten im separaten SEO-Bereich bleiben erhalten.

| Datei | Aufgabe |
| --- | --- |
| `seo-cockpit.php` | Lader der Admin-, AJAX-, Cron- und REST-Module |
| `seo-cockpit-core.php` | Menü, Rollen, Einstellungen, Cache-Schlüssel, OAuth-Konfiguration |
| `seo-cockpit-api.php` | Google OAuth, Speicherung und Erneuerung der Tokens, GSC-Berichte und URL Inspection |
| `seo-cockpit-http-compat.php` | Transport für Search-Console-Schreibzugriffe |
| `seo-cockpit-search-console-control.php` | GSC-Admin-Seite und geplante Sitemap-Einreichung |
| `seo-cockpit-sync.php` | Automatischer GSC-Abruf, Snapshots, Zeitreihen und Cache |
| `seo-cockpit-ui.php` | Admin-Ansichten, Detailberichte und Dashboard-Widget |
| `seo-cockpit-dashboard-v3.php` | Cockpit-Hauptmenü, Dashboard und Komponenten |
| `seo-cockpit-diagnostics.php` | Diagnose von OAuth, GSC, Sync und Cockpit-Datenquellen |
| `seo-cockpit-insights.php` | GSC-Auswertung, SEO-Hinweise und Detailberichte |
| `seo-cockpit-export.php` | CSV-Export aus dem Cockpit |
| `seo-cockpit-links.php` | Interner Linkgraph für Cockpit-Berichte |
| `seo-cockpit-leads.php` | Liest bestehende CRM-Daten für Cockpit-Berichte |
| `seo-cockpit-command-center.php` | Cockpit-Attribution und Status von Handlungsempfehlungen |
| `seo-cockpit-audit.php` | Crawl und Bericht des Admin-Audits |
| `seo-cockpit-audit-canonical-fetch.php` | URL-Auflösung für den Admin-Crawl |
| `seo-cockpit-audit-runtime.php` | Fallback für Audit-Daten und Laufzeit |
| `seo-cockpit-audit-ui.php` | Admin-Seite mit Audit-Berichten |
| `seo-cockpit-audit-intelligence.php` | Audit-Auswertung mit Indexierungs- und Cockpit-Daten |
| `seo-cockpit-audit-intelligence-ui.php` | Darstellung der Audit-Auswertung |
| `seo-cockpit-audit-index-queue.php` | Geplante GSC-URL-Inspection |
| `seo-cockpit-content-intelligence.php` | Reports zu Content-Chancen aus GSC, Research und Markt |
| `seo-cockpit-content-intelligence-refresh.php` | Manueller Refresh der Daten für Content-Chancen |
| `seo-cockpit-content-intelligence-state.php` | Persistierte GSC-Snapshots und kombinierte Report-Zustände |
| `seo-cockpit-content-intelligence-v11.php` | Erweiterte Content-Chancen und Admin-Seite |
| `seo-cockpit-content-decisions.php` | Kombinierte GSC-/Markt-/Research-Auswertung im Admin |
| `seo-cockpit-dataforseo-client.php` | DataForSEO-Client für das Ranking- und Marktmodul |
| `seo-cockpit-market-intelligence.php` | Konkurrenz, Rankings, SERP-Snapshots und Jobs für Marktberichte |
| `seo-cockpit-market-export.php` | Marktbericht-Export, teilweise mit GSC-Daten |
| `seo-cockpit-market-ui.php` | Admin-Ansicht für Markt und Rankings |
| `seo-cockpit-research.php` | Einstellungen, CrUX und Admin-Research |
| `seo-cockpit-research-async.php` | Admin-Nachladen und Hintergrundaktualisierung der Research-Berichte |
| `seo-cockpit-research-crux-diagnostics.php` | CrUX-Abdeckungsbericht |
| `seo-cockpit-research-destatis.php` | GENESIS-Provider für Cockpit-Reports |
| `seo-cockpit-research-destatis-compat.php` | GENESIS-Kompatibilität und Diagnose |
| `seo-cockpit-research-energy-charts.php` | Energy-Charts-Provider für Cockpit-Reports |
| `seo-cockpit-research-eurostat.php` | Eurostat-Provider für Cockpit-Reports |
| `seo-cockpit-research-v2.php` | Research-Admin-Oberfläche V2 |
| `seo-cockpit-research-v3.php` | Research-Admin-Oberfläche V3 |

Unter `blocksy-child/assets/css/` gibt es sieben ausschließlich von diesen Oberflächen benutzte Dateien: `seo-cockpit-admin.css`, `seo-cockpit-audit.css`, `seo-cockpit-content-decisions.css`, `seo-cockpit-dashboard-v3.css`, `seo-cockpit-indexnow.css`, `seo-cockpit-market.css`, `seo-cockpit-research.css`. JavaScript für Cockpit-Ansichten ist in den PHP-Modulen eingebettet.

Die Prüfungen der entfernten Ansichten, Exporte und Reports stehen in `agents/skills/seo-cockpit-dev/tests/`, `scripts/tests/seo-cockpit-action-hub.php`, `scripts/smoke-dataforseo-market-contract.sh`, `scripts/smoke-content-decision-layer.sh` und in einem Teil von `scripts/smoke-lead-path-contract.sh`. `scripts/check.py` wählt diese Prüfungen aus. `phpstan.neon` und `phpstan-baseline.neon` referenzieren einzelne Altmodule. Die CSS-Prüfungen führen die alten Assets teils in Ausnahmen bzw. Baselines.

## Live-Befund vor Änderung · 2026-12-02

- GET auf beide gemeldeten `/hasim/`-Varianten liefert unmittelbar 301 mit der jeweiligen Elternseite im `Location`-Header. Beide Zielseiten liefern 200.
- Die alte WordPress-Option mit `/%postname%/%author%/` ist in `docs/architecture/LIVE_STATUS.md` und im Weiterleitungsmodul dokumentiert. Alle 104 URLs aus der Live-Sitemap waren erreichbar. Ihr HTML enthielt keinen relativen Verweis der Form `href="hasim/"` oder `href="./hasim/"`.
- `/sitemap.xml` liefert 301 auf `/wp-sitemap.xml`. Die native Sitemap und `/robots.txt` liefern jeweils 200. Die Vorher-Antworten wurden lokal gespeichert.
