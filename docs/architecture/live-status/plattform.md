# Live-Status: Plattform, Abnahmen und offene Punkte

## Interne Verweise im Theme

Die B2B-Ratgeber zu Meta Ads und Owned Leads verwenden im Lesekopf die
Projektanfrage. Das Dossier und die Wege der PV-Portale bleiben erhalten.
Der Beitrag zum Auslagern von WordPress-Projekten führt im Kopf und am
Artikelende zur White-Label-Aufgabe.
Der Kostenratgeber für Wartung führt zur Wartung und zur Übernahme, der für
Server-Side Tracking zum Angebot und zum Paketvergleich. Der Designartikel
und das E3-Projekt verweisen auf die Arbeitsproben unter
`/webdesign-hannover/#arbeiten`. Die PV-Fallstudie bietet im Preisabschnitt
einen separaten Weg zur laufenden Meta-Ads-Betreuung. Das Glossar verwendet
fachliche Leistungsziele für die Karten und den CRO-Alias.

Das beschreibt den Code. Die Live-Abnahme dieser Änderungen einschließlich
Glossar-Synchronisierung steht aus.

## Grundlage und Grenzen

- Paket 2 (Referenzen und fokussierte Navigation, PR #587), Paket 3
  (WordPress-Übernahme und Weiterentwicklung, PR #588) und Paket 4
  (Technisches SEO für WordPress, PR #589) sind gemergt und veröffentlicht.
  Der Produktions-Deploy `39693342063` zu Merge `8ffa46703ece` ist erfolgreich.
  Frische öffentliche Abrufe am 2026-10-22 bestätigen HTTP 200, eigene
  Canonicals, eine H1 und die vorgesehenen Schema-Typen auf `/referenzen/`,
  `/wordpress-website-uebernehmen/` und `/technisches-seo-wordpress/`.
  Header und Footer zeigen die neue Navigation; Startseite und SEO-Ratgeber
  verlinken die vorgesehenen Leistungs- und Anfragewege. Die Kontaktaufrufe
  mit `type=project&focus=takeover` beziehungsweise `focus=seo` wählen das
  richtige Thema, Briefing und den passenden Absende-Text vor. Das ist eine
  Inhalts- und Linkkontrolle, keine visuelle Live-Abnahme oder Prüfung der
  tatsächlichen Formular- und Mailzustellung.
- Basis: Repo-Inhalt, Deploy-Workflows und die Template- und Funnel-Logik im
  Theme `blocksy-child/`.
- Die Korrekturen an Fallbezeichnungen, Artikel-Kontextlinks und Anfragewegen
  aus PR #585 sind mit Merge `cf4d6c112591` und Produktions-Deploy
  `39435620953` veröffentlicht. CI `39433864980` einschließlich PHPStan und
  aller vier Browser-Shards sowie Linkprüfung `39433864827` sind erfolgreich.
  Frische öffentliche Inhaltsabrufe am 2026-10-21 bestätigen die korrigierten
  Bezeichnungen auf Startseite/CRO-Seite, die Analyse- und White-Label-Ziele
  beider Artikel und den zusätzlichen B2B-Projektweg in der Solar-Fallstudie.
  Das ist eine Inhalts- und Linkkontrolle, keine visuelle Live-Abnahme und
  keine Prüfung der tatsächlichen Mailzustellung.
- Der Editor-Inhalt von `/wordpress-seo-keine-anfragen/` wurde am 2026-10-22
  über WPWriter korrigiert (Beitrag `14989`). Ausschließlich der Abschnitt
  `proof-systemwirkung` wurde durch die vorbereitete Passage der versionierten
  Artikelquelle ersetzt. Der gespeicherte Inhalt stimmt außerhalb dieses
  Abschnitts exakt mit dem vorherigen Stand überein. Der frische öffentliche
  Abruf bestätigt die korrigierte Einordnung und den Wegfall der alten
  Zahlenbehauptungen samt Kennzahlenleiste; URL, Titel und Canonical bleiben
  erhalten. Die bestehende Einmalmigration bleibt unverändert, der
  WordPress-Editor bleibt Content-Owner. Details stehen in
  `content/blog-drafts/wordpress-seo-keine-anfragen.html`.
- Nicht aus dem Repo verifizierbar: WordPress-Admin (Menüs, Editor-Inhalte,
  Plugins), Brevo-, Cal.com- und Koko-Setups, Server-Cron und die tatsächliche
  Mailzustellung.
- Live-Abnahme am 2026-10-09 auf den normalen URLs: neue Angebotsreihenfolge,
  fünf Tracking-/Landingpage-Bausteine, native Vertiefungen, Solar-Produktwahl
  samt Preis und Anfrageparameter sowie Landingpage-Fokus im Kontaktformular.
  Theme-Asset-Version `9674a6afa06e`. Keine Produktionsanfrage versendet;
  CRM und Mail sind durch isolierte Tests, nicht durch Live-Zustellung belegt.
- Abschlussprüfung am 2026-10-14: normale Live-Adressen für Tracking,
  Landingpage und Solar sowie das allgemeine Kontaktformular geprüft.
  Tracking zeigt fünf Bausteine und denselben kanonischen Einstiegspreis im
  Produkt, Header und Footer. Landingpage bleibt ein Festpreisprodukt mit
  eigenem Anfragefokus.
  Der allgemeine Themenwechsel behält das Landingpage-Briefing bis zum letzten
  Formularschritt. Solar übergibt Photovoltaik + Wärmepumpe mit kanonisch
  berechnetem Gesamtpreis und produktspezifischem Briefing. Kontakt-Titel und Layout sind im geprüften
  Desktop-Viewport ohne horizontalen Seitenüberlauf.
  Die öffentliche Maildiagnose bestätigt aktiven Brevo-API-Transport und einen
  letzten erfolgreichen Versandversuch am 2026-10-13 um 06:00:38 UTC
  (HTTP 201). Das ist keine zugeordnete Formularabnahme oder Postfachprüfung.
  Es wurde keine Produktionsanfrage abgesendet; der CRM-/Postfachnachweis bleibt
  als eigener Abnahmeschritt offen. Der 60-Sekunden-Check bleibt eine
  Entwurfsprüfung, kein durchgeführter Nutzertest.
- Deploy: `.github/workflows/ci.yml` prüft; `.github/workflows/deploy.yml`
  deployt bei Runtime-/Tooling-Änderungen nach grünem CI-Lauf auf `main` oder
  manuell. Reine Dokumentations- und Skill-Änderungen lösen keinen automatischen
  Deploy aus; die gemeinsame Prüfauswahl liegt in `scripts/check.py`. Die statische `llms.txt`
  wird zusätzlich ins Webroot kopiert.
- Live liegt ein Cache vor PHP (nginx, Varnish). Formulare arbeiten deshalb
  ohne Nonce im HTML; öffentliche REST-Endpunkte sind zustandslos abgesichert.

## Barrierefreiheit

- Genau ein `main`-Landmark: Blocksy öffnet `<main id="main">`, Vorlagen
  rendern darin nur `<div>`-Wrapper. Einige Energie-Vorlagen beginnen bei
  `#primary`; der Skip-Link folgt dem Ziel (`hu_get_skip_link_target_id()`).
- Ein Skip-Link pro Seite („Zum Hauptinhalt springen“ aus
  `inc/accessibility-navigation.php`); Blocksys englischer Link wird entfernt.

## Kanon und Guards

- Fakten stehen nur in `blocksy-child/inc/canon/`: Antwortzeit und Kontakt
  (`messaging-canon.php`, `hu_response_promise()`, `HU_RESPONSE_HOURS`), Preise
  (`pricing-canon.php`), Fallzahlen (`e3-proof-canon.php`), Marktcheck
  (`diagnose-canon.php`), Marktzahlen und Referenzen. Getter werden ohne
  Literal-Fallback aufgerufen; diese Datei nennt bewusst keine Beträge.
- Die Antwortfrist in Mails (`nexus_compute_intake_response_deadline()`) nutzt
  dieselbe Konstante und überspringt Wochenenden.
- Guards: `scripts/canon-guard.sh` (repo-weit, Sperrliste in
  `scripts/canon-forbidden-values.txt`), `lint-canon-drift.sh`,
  `lint-e3-canon.sh`, `check-german-copy.sh`, `validate-architecture.sh`,
  beide Funnel-Smoke-Contracts, `smoke-dataforseo-market-contract.sh`, CSS-Audits,
  `lint-entity-crawler-signals.php` und PHPStan mit Baseline. Der Theme-Build führt den Kanon-Guard erneut aus.
- Vorher-Abschlussquote des Falls (Marktannahme, nicht gemessen): Oberflächen
  lesen nur `display_hedged` und nennen sie Annahme; ein Vorher-Nachher-Feld
  gibt es seit 2026-09-26 nicht mehr. Guard-Regel `e3-vorher-quote`.
- Tracking-Kanon: Name, Umfang, Preis und Lieferzeit der vier internen
  Preisumfänge nur in `hu_tracking_product_ladder()`. Die öffentliche
  Produktdarstellung auf GA4- und Server-Side-Seite hat jeweils fünf Bausteine
  und einen Kernpreis, ohne Vier-Karten-Auswahl. `npm run test:pricing`
  (`scripts/tests/tracking-ladder.php`, CI) prüft Reihenfolge, steigende
  Preise, Server-Side-Preis als Stufe 2 und den Abstand zum White-Label-Preis.

## Offen und manuell

- Permalinks stehen seit 2026-09-26 wieder auf „Beitragsname“ (vorher etwa
  01.–25.09. mit `%author%`). Live am 2026-09-26 geprüft: alle 16 Beiträge der
  Sitemap antworten mit 200 und eigenem Canonical, `/<beitrag>/hasim/` leitet
  per 301 zurück, Sitemap neu eingereicht. Google führte am selben Tag für
  `/checkfox-solar-waermepumpe-einordnung/` noch die `/hasim/`-Variante als
  indexiert (letzter Crawl vor der Korrektur). Offen: In der Search Console
  für `/checkfox-solar-waermepumpe-einordnung/`, `/aroundhome-solar-einordnung/`,
  `/wattfox-solar-leads-einordnung/` und `/daa-photovoltaik-leads-einordnung/`
  „Indexierung beantragen“; der nächste GSC-Export zeigt, ob die Impressionen
  zurückkommen.
- Nach dem Merge je eine Testanfrage über `/kontakt/`, `/whitelabel-retainer/`
  und den Marktcheck: CRM-Eintrag, Sales-Chance, interne Mail und Bestätigung
  prüfen.
- Versuch Ersteinschätzung: Zählung 2026-09-25 bis 2026-11-20, Entscheidung
  nach der Tabelle in `docs/experimente/ersteinschaetzung.md`. Die finale
  Fassung bildet eine eigene Beobachtungsphase; Einsendungen vor und nach dem
  Deploy getrennt auswerten. Nach dem Deploy eine Einsendung über
  `/kontakt/?focus=ersteinschaetzung` schicken (Betreff-Präfix bei
  kontakt@hasimuener.de prüfen) und die Wochentabelle führen.
- WP-Cron: Wegen des Seiten-Caches ist ein echter Server-Cron für `wp-cron.php`
  nötig, sonst laufen Follow-ups und Antwortfrist-Wächter nur bei
  Admin-Besuchen zuverlässig. Im Repo nicht prüfbar.
- WordPress-Admin: die Seiten zu `/stack-solar/` und `/stack-agentur/` löschen,
  falls noch vorhanden (sonst Sitemap-Einträge trotz 301).
- WordPress-Admin: die Seite `/ergebnisse/` auf Entwurf setzen, nicht löschen.
  Die 301 greift auch ohne diesen Schritt.
- Seitencache: Der Server-Cache (`x-cacheable: YES`) wird beim Deploy nicht
  geleert und lieferte `/whitelabel-retainer/` am 2026-09-25 rund 18 Stunden
  nach dem Deploy noch im alten Stand aus. Nach jedem Deploy mit sichtbarer
  Änderung invalidieren. Am 2026-10-01 nach PR 3/4 verifiziert: erneutes
  Speichern der Solar-Seite (15048) mit unverändertem Titel invalidiert ihren
  Varnish-Eintrag; danach normale URL mit `age: 0` / `MISS` und neuen Modulen.
  Ein zusätzlicher Query-Parameter umgeht den Cache, leert die normale URL
  aber nicht.
  Altes HTML nennt deshalb noch Stunden später gelöschte Dateinamen. Wer
  Theme-Bilder umbenennt, ergänzt `hu_get_renamed_asset()` in
  `inc/helpers-redirects.php`; so geschehen am 2026-12-26 für `*-butter.*`.
- Mediathek: `Featured_CaseStudy_E3_1200x627.webp` (Anhang 14765) ist noch
  Beitragsbild der Fallstudie (Seite 12092) und öffentlich abrufbar; der
  Seitentitel im Editor lautet „Case Studies- e3-new-energy“. Das Theme
  überschreibt den WebPage- und BreadcrumbList-Schema-Namen. Der Editor-Titel
  bleibt in der REST-API sichtbar. Über Löschen bzw. Umbenennen entscheidet Hasim.
- Partnerlinks aus `inc/affiliate-links.php` tragen `rel="sponsored"`, aber
  keinen sichtbaren Werbehinweis; zu prüfen.
- Browser- und Lighthouse-Abnahmen der jüngsten Seitenumbauten stehen aus,
  soweit sie in den Commits nicht als geprüft vermerkt sind.

## Nicht mehr Zielbild

- Growth Audit, System-Diagnose und kostenlose Tools als öffentliche
  Funnel-Stufen; der Marktcheck als sitewide CTA.
- Öffentliche Copy mit abgelösten Angebotsbegriffen (Sperrlisten in
  `docs/standards/BRAND_AND_COPY.md` und `scripts/lint-canon-drift.sh`) oder
  unbelegten Leistungszahlen; `Retainer` als kaufnaher Standardbegriff.
- Ein WordPress-Editor-Shell als Quelle für Funnel-Logik; lose Root-Ablagen für
  Playbooks und Entwürfe.

## Seitenanlage

**Seitenanlage:** Theme-eigene Seiten stehen in `nexus_get_provisioned_pages()`
(`inc/helpers-provisioning.php`); Kontakt, Glossar und Service-Seiten haben eigene
Funktionen in ihrer Datei. Seit 2026-09-26 laufen alle nur noch einmal je
Deploy (`.nexus-deploy-sha`, Option `nexus_route_pages_stamp`) statt bei jedem
ungecachten Aufruf. Eine im Editor gelöschte Seite kommt mit dem nächsten Deploy
zurück, solange sie in der Liste steht. Prüfung: `npm run test:provisioning`.

## Weitere öffentliche Seiten

**Weitere öffentliche Seiten:** `/impressum/`, `/datenschutz/`
(Kontaktdaten aus dem Messaging-Canon).

## Stillgelegte Asset-Struktur (Repo 2026-10-03; Livegang ausstehend)

**Stillgelegte Asset-Struktur (Repo 2026-10-03; Livegang ausstehend):**
CPT, Templates, Explorer, Synchronisierung, lokale ACF-Feldgruppe und
Dashboard-Zugriff sind entfernt. `inc/legacy-system-retirement.php` löscht
den kompletten alten CPT-Bestand einschließlich Papierkorb und Post-Meta,
alte Hub-Seiten und ausschließlich zugehörige importierte ACF/SCF-Definitionen.
Gemeinsame Feldgruppen behalten ihre übrigen Standortregeln und Felder;
vorhandene Benutzer behalten ihre anderen Rollen, reine ehemalige Kunden
bekommen `subscriber`. Der Lauf erfolgt erst nach erfolgreichem Glossar-Sync,
schreibt den Abschlussmarker nur bei vollständigem Erfolg und versucht
fehlgeschlagene Löschungen erneut. Alte Editor-Links und Shortcodes werden
bereinigt. Einzelne passende Begriffe erhalten direkte 301-Ziele;
Hub, Pakete ohne Ersatz und unbekannte alte Asset-Slugs liefern 410.
Zuordnung und Live-Prüfung: `docs/decisions/asset-system-retirement.md`.

## Intern

**Intern:** Das Kundenportal (`template-portal.php`) zeigt hinterlegte Daten;
`/startseite-wow/` ist eine `noindex`-Testroute.

## Linkseite

**Linkseite** `/links/` für das Instagram-Profil (Live-Prüfung ausstehend).
Virtuelle Route aus `inc/links-page.php`, eigenständiges Dokument
`template-links.php` ohne Theme-Rahmen, Messung und Cookies, `noindex, follow`,
nicht im Menü und nicht in der Sitemap. Dokus (YouTube, TikTok) stehen vorn,
die Websites abgesetzt darunter. Den neuesten Film und alle Ziele pflegt
`hu_links_page_film()` und `hu_links_page_targets()`. Prüfung:
`php scripts/tests/links-page.php`.

## Event-Vorschau

**Event-Vorschau** (im Theme vorbereitet, Live-Prüfung ausstehend). Auf
`/la-cocina/` greift die virtuelle Vorschau nur bei freiem Pfad. Keine
Seitenanlage, kein Menüeintrag. Administratoren sehen dort „Gästepasswort
anzeigen“. Gäste geben das Passwort pro Aufruf ein. Die Simulation nutzt
Beispieldaten. Nach dem Deployment ausgeloggt mit und ohne Passwort prüfen,
insbesondere bei vorgeschaltetem Cache.
`/la-cocina/berlin/` ist seit 27.12.2026 vorläufig abgeschaltet und antwortet mit 404
(Eintrag in `hu_event_demo_routes()`). Der Code bleibt im Theme. Freigeschaltet zeigt
die Adresse hinter einem eigenen Passwortfenster
(`template-parts/event-berlin-gate.php`, Prüfwert in `inc/event-demo.php`,
Zugang 14 Tage per Cookie nur auf diesem Pfad) den Entwurf der Berliner
Event-Landingpage als eigenständiges Dokument ohne Theme-Rahmen
(`template-event-berlin.php`, Schrift und Bilder lokal, keine Messung,
das Formular sendet nichts).
`/la-cocina/tafel/` zeigt nach demselben Muster und mit demselben Passwort
den überarbeiteten Entwurf in zwei Fassungen. Ohne Parameter erscheint die
Übersicht (`template-parts/event-tafel-wahl.php`), `?fassung=1` lädt
`event-tafel-linien.php`, `?fassung=2` lädt `event-tafel.php`,
beide binden die in 3D gerenderte Tafel zum Ausziehen aus `event-tafel-ziehen.php` und die
Bewegung aus `event-tafel-film.php` und `event-tafel-fluss.php` ein
(Passwortfenster `event-tafel-gate.php`, bis 6. Januar 2027 das Geschenk aus
`event-tafel-gate-fest.php`). Den Schriftzug je Fassung wählt
`$hu_logo` (`event-tafel-logo.php`). Bei reduzierter Bewegung oder
Datensparmodus stehen fertige Bilder statt der Bildfolgen. Beide Adressen bleiben unabhängig voneinander.
