# Live Status

Verhalten laut Repository, nach Bereichen. Stand: 2026-10-22.
Der grundlegende Funnel-Umbau aus PR #565 und die Tracking-Korrekturen aus
PR #566 sowie die Kontaktübergabe aus PR #567 sind gemerged und deployed.
Startseite, GA4, Landingpage, Solar, Kontakt und Server-Side wurden im
Live-Browser geprüft. Die Kontakt-Titelkorrektur aus PR #569 ist mit Merge
`a033bfb612fc` und dem erfolgreichen Produktions-Deploy `38305055229`
veröffentlicht.

Diese Datei beschreibt den Ist-Zustand, keinen Verlauf. Die frühere,
chronologische Fassung mit Begründungen und Prüfprotokollen bis 2026-09-22
liegt in der Git-History: `git show ad69c5c:docs/architecture/LIVE_STATUS.md`.
Neue Einträge ersetzen den betroffenen Absatz, statt oben einen datierten
Abschnitt anzuhängen; der Verlauf gehört in Commit-Nachrichten.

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

## Positionierung und Navigation

### Cal.com-Buchungen im CRM

`inc/calcom-webhook.php` nimmt Cal.com-Webhooks unter
`POST /wp-json/nexus/v1/calcom-webhook` an (Signatur `x-cal-signature-256`),
legt den Kontakt mit Quelle `calendar_booking` an oder ordnet ihn zu, schreibt
„Termin gebucht/verschoben/abgesagt“ in die Timeline und schickt eine interne
Mail mit Quelle, Seite und Vorgeschichte. `cal-embed.js` gibt beim Öffnen des
Kalenders `metadata[quelle]` (`chat` oder Abschnitt) und `metadata[seite]` mit.
Repo-seitig wird das externe Embed ausschließlich beim abgeschlossenen Klick
geladen; Hover, Fokus und `pointerdown` laden nichts vor. Die
Datenschutzerklärung beschreibt Rückrufnummern, Google Kalender, Google Meet
und die US-Verarbeitung bei Cal.com. Vertrags- und Transfernachweise bleiben
eine separate externe Prüfung; der Text behauptet keinen abgeschlossenen AVV.
Ohne Geheimnis ist die Route aus; Einrichtung unter Werkzeuge →
Cal.com-Buchungen. Buchungen über direkte Links ohne Embed erscheinen als
„Direkt in Cal.com“.

### KI-Chat-Assistent

`inc/chat-assistant/` liefert NEXUS unten rechts: rundes schwarzes Symbol
und neutrales schwarzes Hochformat (maximal 380 px breit), etwas tiefer gesetzt.
Am tatsächlich sichtbaren Footer öffnet das vollständige Fenster einmal je
Sitzung automatisch ohne Fokuswechsel; aktive Formulare werden nicht gestört.
Die kleine Hinweisbox entfällt. Im Kopf steht NEXUS, die dezente KI-Kennzeichnung
bleibt unten bei Datenschutz. Hover/Fokus laden nur die Oberfläche vor, ohne
KI-Anfrage. Gespräche laufen über
`POST /wp-json/nexus/v1/chat/messages` (SSE, zustandslos) gegen Bedrock
Frankfurt, Übergaben nach Klick des Besuchers über
`POST /wp-json/nexus/v1/chat/handover` ins CRM mit interner Mail an die
Kanon-Adresse. Standard `off`; `preview` zeigt ihn nur eingeloggten Admins,
`live` allen Besuchern. `live` erst nach juristischer Prüfung des
Datenschutz-Entwurfs (`content/legal/datenschutz-ki-chat-entwurf.md`).
Die Wissensdatei baut sich täglich, nach jedem Deploy und per Knopf unter
Werkzeuge → KI-Assistent neu auf. Der Admin-Streaming-Test unter
`POST /wp-json/nexus/v1/chat` bleibt auf `preview` beschränkt.
Contract und Abnahme: `CHAT_ASSISTANT.md`.

- Öffentliche Rolle: WordPress Freelancer aus der Region Hannover; verbundene
  Kompetenz technisches SEO, Tracking und Conversion. Maßgeblich sind
  `docs/standards/BRAND_AND_COPY.md` und `docs/architecture/CONVERSION_ROUTING.md`.
- Drei Wege: direkte Projekte → `/kontakt/?type=project`, Agenturen →
  `/whitelabel-retainer/` (Platz 3 in der Navigation, direkt hinter den
  Leistungen; auf der Startseite seit
  2026-09-24 ein leiser Nebenausgang unter den Leistungen), Energie-Intent →
  `/solar-waermepumpen-leadgenerierung/#marktcheck`. Der Marktcheck ist kein
  globaler CTA.
- Kopf: `.leiste` aus `system.css` plus `leiste.js`, gerendert von
  `template-parts/site-header.php`. Seit 2026-10-01 entscheidet
  `hu_funnel_context()` (`inc/funnel-doors.php`) Modus und Tür; Kopf und Fuß
  lesen dieselbe Entscheidung. Modus `voll`: Wortmarke, Leistungen
  (`/#angebote`), Für Agenturen, Haarlinie, Referenzen (`/referenzen/`, Ziel
  aus `hu_get_results_nav_url()`), Über mich und die passende Anfragetür.
  Kopfzeile und Klappblatt führen dieselben vier Punkte. Auf den 13 Seiten
  in `hu_offer_header()` ersetzen Sprunglinks die vier Punkte. Die Anfragetür
  übernimmt den jeweiligen Leistungsbezug. Der Website-Konfigurator aktualisiert
  beide Links im Kopf. Fuß und WordPress-Menü bleiben unabhängig. Solar bleibt als
  Spezialisierung im ruhigeren Fußverzeichnis erreichbar. Modus `leser` (Einzelbeiträge): Wortmarke,
  Artikelpfad „Wissen / Dossier“, die Tür, kein Hauptmenü; der frühere
  Lesekopf (`article-reader-header.php`, `blog-header.css`) ist entfallen, die
  Klasse `nexus-article-reader-header` bleibt als Haken für die Artikel-
  Stylesheets. Modus `fokus` (Solar-Seite, `inc/header.php` rendert die Leiste
  dort): Wortmarke und nur der Marktcheck mit getrennten Feldern für
  Bezeichnung und Kanonpreis (Abstand `--s1`) auf `#marktcheck`, nicht sticky,
  höchstens 56 px; unter 561 px als gefüllter Button (44 px).
  Sofortkontakt steht im Seiteninhalt. Die Tür ist kontextabhängig (Matrix in
  `docs/architecture/CONVERSION_ROUTING.md`): Projekt anfragen (ohne Betrag),
  Tracking anfragen („ab“ Messung-Setup), Test-Sprint anfragen, Marktcheck
  (bezahlt) oder Sofortkontakt; Beträge kommen aus dem Kanon. Quelle der
  Punkte ist `hu_get_site_header_navigation_contract()` in
  `inc/commercial-routing.php`; Klappblatt, 404-Seite, gespeichertes
  WordPress-Menü (`inc/menu-setup.php`, nur Backend-Zustand, nirgends
  gerendert) lesen denselben Contract.
  `aria-current="page"` nur auf dem Link, der die Seite ist;
  `aria-current="true"` nur für einen tatsächlich verlinkten Bereich.
  Referenzen und Person markieren ihre jeweils eigene Seite mit `page`. Unter 1081 px bleibt die Tür in der Zeile
  neben „Menü“ (unter 561 px als Kurztext, unter 371 px ohne Betrag, unter
  340 px nur im Blatt); auf Seiten mit Sticky-CTA-Leiste übernimmt unter
  761 px die Leiste. Das Klappblatt scrollt selbst, wenn es höher als der
  Viewport ist (Handy quer). Auf `/kontakt/` entfällt die Tür.
  `HU_FEATURE_SOLAR_DOORS` (Vorgabe `false`, `inc/feature-flags.php`) steuert
  den Anker der historischen Analyse-Tür, die im Solar-Kopf und Energie-
  Fußregister nicht erscheint. Sofortkontakt führt unabhängig vom Flag auf
  `/kontakt/?type=project&focus=sofortkontakt`.
  `/whitelabel-retainer/` hat eine eigene Seitennavigation aus derselben
  `.leiste` (`template-parts/whitelabel-header.php`), ohne Klappblatt, mit der
  Tür „Projekt einschätzen lassen“ ohne Betrag (Action
  `cta_whitelabel_header_task_brief` bleibt, `data-door="aufgabe"`).
  Auf der Startseite (über `startseite-strecke.css/.js`) ist „Leistungen“ nur
  aktiv, solange `#angebote` im Blick ist (`aria-current="location"`), ohne
  JavaScript neutral; die Wortmarke trägt `aria-current="page"`. Der
  Menüknopf hat kein eigenes `aria-label`, der sichtbare Text
  „Menü“/„Schließen“ ist sein Name.
- Fuß: `template-parts/site-footer.php` liest den zentralen Contract und
  `hu_funnel_doors()`. Das Türregister führt Website-Projekt, Tracking und
  Agenturen. Der gesamte Fuß enthält keine Preise, Marktcheck-Links oder
  Kampagnenparameter. Auf Startseite, Kontakt, Conversion und Referenzübersicht
  entfällt das Register zugunsten des jeweiligen Abschlusses.
  Das Verzeichnis führt 17 Links unter „Website & WordPress“, „Messung &
  Conversion“, „Profil & Belege“ (mit der PV-Fallstudie) und „Solar &
  Wärmepumpe“ (Eigenes Anfragesystem und Meta Ads für PV-Betriebe).
  Unter 640 px lassen sich die vier Gruppen ohne JavaScript per Tastatur
  aufklappen. Ab 640 px sind alle Links direkt sichtbar.
  Impressum und Datenschutz stehen in der Schlusszeile neben
  „© Jahr Haşim Üner · WordPress-Entwickler“. Die Kontaktzeile heißt
  „Kontakt“. Bestehende Solar- und Tracking-Anfragewege bleiben aktiv.
- 404: dieselben Wege wie der Kopf plus Startseite und Blog; kein Marktcheck.
- Prüfung: `scripts/tests/navigation-contract.php` (Contract, Ziele,
  aria-current, bekannte Routen) und `scripts/tests/navigation.spec.cjs`
  (Desktop, Mobil, Tastatur, ohne JavaScript) laufen in CI.

## Semantic Cleanup / Evidence Pass (2026-10-07)

- Homepage-E3-Proof beschreibt den tatsächlichen Projektanteil: bestehende
  Unternehmenswebsite vorhanden; umgesetzt/verbunden wurden Landingpages,
  Kampagnen, Vorqualifizierung, Server-Side Tracking und Vertriebsübergabe.
- Strategische Blogbeiträge besitzen jeweils ein primäres Dossier. Kategorien
  sind Architektur, keine Tags; angrenzende Themen werden über interne Links
  verbunden.
- Core-Web-Vitals-Artikel auf Evidenzstandard umgestellt: keine deterministischen
  Ranking-, Conversion- oder ROI-Versprechen; Labor- und Felddaten werden
  getrennt, Page Experience wird nicht als Rankinggarantie dargestellt.
- Technisches-SEO-Cornerstone trennt Landingpage-Erfahrung, Quality Score und
  Core Web Vitals: keine direkte SEO→CPC-Formel, keine pauschalen Uplift-Claims.
- Globale Rollen-/Blog-Sprache folgt Final Cut; „Anfragesysteme“ bleibt dort
  erhalten, wo es die Energie-Vertikale oder einen konkreten Anfragepfad
  beschreibt, aber nicht mehr als globale Personen-/Blog-Identität.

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
  Reporting-Architektur ist in der [V3-Dokumentation](SEO_COCKPIT_DASHBOARD_V3.md)
  beschrieben.

## Routen

### `/technisches-seo-wordpress/` — Paket 4, veröffentlicht

Eigene hardcodierte Leistungsseite für technischen SEO-Befund und separat
vereinbarte Korrekturen. Kein beschlossener Festpreis: Prüfumfang, Seiten und
Abnahme vor dem Auftrag. Eigene Website als prüfbares Arbeitsbeispiel ohne
Rankingbehauptung, drei alternative Angebote nach Anlass und eigener Abschluss.
Service-Schema ohne erfundenen Offer-Preis, zentrale Metadaten, automatische
Seiten-Provisionierung und `system.css` plus `technisches-seo.css`. Keine
neuen Seitenskripte oder Messung. Keine FAQ-Daten aus unsichtbarem Editor-Cache.

Startseite und Footer verlinken die Leistung. Der Fachartikel
`/technisches-seo-performance-fundament/` behält seine informative Rolle und
verlinkt den konkreten Umfang; direkte Projekt-CTAs tragen den bestehenden
SEO-Fokus. Kostenantwort in sichtbarem FAQ und Schema stimmen überein.
Andere Artikel-/Spezialpfade und retired SEO-Routen bleiben erhalten.
Kontakt über `type=project&focus=seo`, mit passendem Briefing bis ins CRM und
beide Mails. Keine Editor-Migration und keine Live-Testanfrage.

Scope, aktuelle Primärquellen, öffentlicher Beleg und Wirkungshypothese:
`docs/decisions/technical-seo-offer.md`. Keine gemessene Conversion-Wirkung und
kein Zielkunden-Nutzertest. Normale URL, Metadaten, Fachlink und
Anfrage-Vorauswahl wurden am 2026-10-22 öffentlich geprüft; die Seite wurde
durch die bestehende Provisionierung angelegt.

### `/wordpress-website-uebernehmen/` — Paket 3, veröffentlicht

Neue hardcodierte Angebotsseite für bestehende WordPress-Websites. Der
Übernahme-Check liest Preis und Anrechnung aus dem vorhandenen Angebotsvertrag;
Monatskontingente bleiben unverändert. Sichtbar: Anlass, E3-Arbeitsbeleg mit
Projektgrenze, Prüfbereiche, schriftlicher Befund, Weiterentwicklung,
Voraussetzungen und unverbindliche Anfrage. Kein Wartungsnotdienst und keine
garantierten Reaktionszeiten. Die Antwortfrist aus dem Kanon gilt nur für die
Anfrage. Kein fester Fertigstellungstermin für den Befund behauptet.

Automatische Seiten-Provisionierung, zentraler Title/Description-Override und
Service-Schema mit einem Offer ausschließlich für den Check. Keine FAQ-Ausgabe
aus unsichtbaren Editor-Caches. Layout: `system.css` plus
`wordpress-uebernahme.css`, ohne Legacy-Provider oder neue Seitenskripte.
Startseite und Footer verlinken den Einstieg; die vier Hauptmenüpunkte bleiben.
Der eigene Abschluss ersetzt auf dieser Seite das Footer-Türregister.

Kontakt über `type=project&focus=takeover`, mit passendem PHP-/JS-Briefing.
Der Fokus wird über den vorhandenen REST-Endpunkt in CRM und Mails übernommen.
Bestehendes `implementation_scope` bleibt kompatibel. Keine Live-Testanfrage.
CI und Browser-Abnahme vor Veröffentlichung sind erfolgreich. Die normale URL
inklusive Header/Footer und Anfrage-Vorauswahl wurde am 2026-10-22 öffentlich
geprüft. Kein Editor-Inhalt musste migriert werden.

Wirkungshypothese: Der eigene Anlass und der sichtbare Check-Umfang erleichtern
passende Übernahmeanfragen. Nach Veröffentlichung angenommene Anfragen mit Fokus
`takeover` und ihre Passung prüfen; Klicks allein belegen keinen Geschäftserfolg.
Keine Conversion-Steigerung gemessen und kein Nutzertest mit Zielkunden erfolgt.

### `/referenzen/`

Neue Referenzübersicht mit zwei kompakten Projektfällen (E3 New Energy und
Civaka Azad) aus `hu_reference_case_projects()`. Namentliche E3-Arbeit ohne
vertrauliche Kennzahlen und ohne Verlinkung zur anonymisierten Fallstudie.
Im Template folgt ein Hinweis auf vertrauliche White-Label-Projekte mit Link
zur Agenturzusammenarbeit. Der Abschluss führt zur direkten Projektanfrage.
Zentrale Metadaten und `CollectionPage` bleiben unverändert. Startseite und White-Label-Proof verlinken die Übersicht.
`/ergebnisse/` bleibt beim bestehenden Redirect auf die Solar-Fallstudie.


- **`/`** (`front-page.php`): Money Page für direkte WordPress-Projekte.
  Schichtenfolge am 2026-10-09 umgesetzt und auf der normalen Live-URL geprüft.
  Title „WordPress Freelancer Hannover: Websites & Tracking | Haşim Üner“,
  Query-Owner für `wordpress freelancer` und `wordpress freelancer hannover`.
  **Stand 2026-11-19 (Entschlackung, ersetzt die älteren Angaben unten, wo sie
  widersprechen):** Das Besuchsprotokoll im Hero (Herkunft, LCP, Klick,
  Abschnitte, Scrolltiefe, Etikett „Ihr Besuch kam über“, Signal,
  `home_hero_station`, `home_protocol_privacy`) und seine FAQ sind entfallen;
  an seiner Stelle steht das Portrait (480×600, `fetchpriority="high"`, ohne
  Lazy-Load), das bisher im Abschluss stand. Direkt unter den Hero-Aktionen
  stehen die drei Sonderwege Wartung, Agenturen, Solar & Wärmepumpe
  (`home_door_*`, Sektion `hero`); der Block „Drei Fälle mit eigenem Weg“
  (`#eignung`) entfällt. Preise: Neubau bleibt drei Karten, „Ihre Website steht
  schon“ ist eine Liste mit fünf Zeilen (Conversion-Analyse, Conversion-Tracking,
  Übernahme-Check, Weiterentwicklung, SEO-Befund; Name · Kanonpreis ·
  Unterseite). Fall: primär Marktcheck (`home_work_marktcheck`), sekundär
  Anfragestrecke für andere Branchen. Vier FAQ. `startseite-strecke.js` misst
  nur noch die Ladezeit für Station „Seite“ und Prüfstand; White-Label nutzt
  dasselbe Skript unverändert (Linie, Ende-Zeit).
  **Startseitenentwurf vom 06.12.2026 (Livegang nach Merge).** Auf Projektanfrage
  und Preise folgt der PV-Fallbeleg mit den Werbekosten je eigener Anfrage
  und dem erreichten Zeitraum; daneben steht der Einkaufspreis je
  Portal-Anfrage als Vergleich. Mobil folgen danach Person und Spezialwege.
  Die Herkunft wird bei identifizierbarer Quelle lokal im Prüfstand gezeigt.
  Die Angebotswahl „Neu bauen“ / „Bestehende Website verbessern“ unterstützt
  Tastatur und Direktanker. Ohne JavaScript stehen beide Angebote untereinander.
  Aus dem Bestandsangebot führt ein Link zur Anfragestrecke.
  Reihenfolge: Einstieg, Angebote, Fall mit verlinkter Formular-/CRM-Demo,
  sechs Stationen, Übergabe, Prüfstand, Fragen, Anfrage.
  CTA-Hierarchie seit 2026-10-30: gefüllt ist nur „Projekt anfragen“ (Hero,
  Abschluss); die sechs Angebots-Buttons, Fall-CTA und alle
  Ersteinschätzungs-Buttons sind still (`.tun.still`). Im Abschluss steht die
  Projektanfrage zuerst mit dunklem Rahmen (`.st-einstieg--haupt`), die
  Ersteinschätzung unter den Preisen ist eine Haarlinienkarte statt Tafel.
  Belegleiste im Hero: Fallwert und Prüfstand-Zähler (`home_proof_strip_pruefstand`);
  der Preisbeleg entfällt, der Preis steht nur im Kicker.
  Prüfstand (`#pruefstand`) ist seit 2026-10-30 die zweite dunkle Messfläche:
  Protokoll „Diese Website“ mit fünf Stationen (Änderung, Prüfungen, Freigabe,
  Livegang, Ihr Aufruf). Commit, Prüfläufe, PR und Zeitpunkt liest
  `nexus_get_deploy_proof()` aus `.nexus-deploy-sha` und
  `.nexus-deploy-proof.json`; beide schreibt `deploy.yml`
  (`scripts/stamp-deploy-proof.py`, `continue-on-error`). Fehlt die Datei,
  stehen dort die Regeln statt Zahlen. Neben der LCP steht Googles Schwelle
  „gut bis 2,5 s“, nur bei echter LCP; die Zeile ist reserviert, damit die
  Spur nicht springt.
  Hero und Startseiten-Kopf sind seit dem Umbau zur Messfläche dunkel; die
  gemeinsamen Flächen-, Raster- und Maskenregeln mit White-Label liegen einmal
  in `startseite-strecke.css`. Vier H1-Zeilen zeigen dieselbe Aussage; die Quelle
  dieses Besuchs hängt als dekoratives Etikett am letzten Satz. Die Herkunft
  bleibt in Station 01 für Hilfstechnik lesbar. Der Kicker enthält den Kanonpreis
  als Klartext. Seit dem zweiten Produktdurchgang vom 04.10.2026 führt die
  einzige Hauptaktion im Hero zur Projektanfrage (`home_head_contact`),
  daneben „Leistungsumfang & Preise“; ein leiser Case-Link folgt bei jeder
  Breite. Der frühere doppelte Preislink und Hero-Ersteinschätzungs-CTA entfallen.
  Das Protokoll ist die Bahn aus demselben Stationsarray wie Abschnitt 02:
  Herkunft, LCP und Klickstatus („noch offen“ / „geöffnet · Ort“), danach die
  gedämpften Stationen Messung, CRM und Anfrage. Das Signal hält bei Formular;
  Stationslinks (`home_hero_station`, Label = Slug) öffnen und fokussieren das
  passende native Akkordeon. Person und Belege folgen der Bahn im Hero.
  Die frühere Hero-Seitennavigation entfällt. Bestehende Angebots-, Stations-,
  Beleg- und Anfrageanker bleiben trotz der neuen Reihenfolge erhalten.
  Sechs Stationen sind native exklusive Akkordeons, die erste ist offen.
  Der dokumentierte Fall (`#arbeiten`, `#systemprojekt`) folgt auf die Angebote:
  heller Hintergrund, Drei-Phasen-Verlauf aus dem E3-Kanon und eine dunkle
  Messtafel mit maßstäblichen CPL-Balken. Diese wachsen einmal beim Sichtkontakt
  ausschließlich per Transform. Der Prüfstand enthält das Livegang-Protokoll,
  PageSpeed mit dem lokal gemessenen LCP und die Referenzen (`#referenzen`).
  Seit 2026-11-13 stehen die sechs Angebote in zwei Ausgangslagen
  (`#angebote-neu-h`: 01–03 neu bauen; `#angebote-bestand-h`: 04–06 bestehende
  Website prüfen, messen, übernehmen). Reihenfolge, Nummern, Anker und Hooks
  bleiben gleich. Website- und Landingpage-Zeile nennen den Textumfang (Website:
  fertige Texte, Texterstellung optional; Landingpage: Text enthalten), damit der
  höhere Landingpage-Festpreis neben „ab“ beim Website-Einstieg erklärt ist.
  Unter sechs Angeboten (`#angebote`, alle Schema-Anker erhalten; Kleingedrucktes
  steht im Preishinweis oder auf der Detailseite) stehen Weiterentwicklung,
  Hosting-Hinweis und eine bedingte Ersteinschätzungs-Karte: Website-URL/Ziel,
  schriftliche Befunde beziehungsweise Absage und Antwortzeit aus dem Kanon.
  Landingpage-Anfragen tragen `focus=landingpage`. Tracking erscheint als
  Grundprodukt; Server-Side, Meta und CRM sind bedarfsabhängige Erweiterungen.
  Die H1 endet mit „was funktioniert“; Herkunft und CRM werden nur im
  vereinbarten, technisch verfügbaren Umfang zugesagt.
  Übergabe enthält
  Eigentum, Ausfall-Einwand, Projektablauf und die Nebenwege zu White-Label und
  Solar/Wärmepumpe. Fünf sichtbare FAQ teilen ihr Array mit dem FAQPage-Schema.
  Der Abschluss (`#anfrage`, `#kontakt`) bleibt hell und enthält zwei Einstiege,
  die nächsten Schritte und das Portrait. Dunkel sind Hero-Messfläche,
  Messtafel und Prüfstand. Die gefüllte Zeile „was funktioniert.“ der H1 ist
  Generated Content (`data-text`), damit der Satz nur einmal im Text steht.
  Die Messlinie liegt in der linken Rinne und folgt
  einer Lesekante bei 45 % der Fensterhöhe; am Seitenende ist alles erreicht.
  Ohne JavaScript bleiben Stationen und FAQ bedienbar, das Protokoll bleibt leer.
  Bei reduzierter Bewegung stehen Etikett und Signal nach 200 ms im Endzustand;
  die Leselinie folgt ohne Übergang dem Scrollstand. Ohne JS fehlen Etikett und
  Signal, die H1 bleibt gefüllt, Messwerte stehen auf „…“ mit Ausfallhinweis.
  Die Hero-Choreografie startet nach `document.fonts.ready`, animiert nur Transform
  und Opacity und vermisst Etikett und Bahn bei Größenwechseln neu.
  Hypothese ab Freigabe 04.10.2026: klarere Projektanfragen im Hero bei
  erhaltenem Ersteinschätzungs-Weg nach den Angeboten. Sechs Wochen
  nach Livegang `home_head_contact` (Section = hero) und
  `home_hero_station` gegen den vorherigen Zeitraum prüfen; Stationsöffnungen
  sind ein neuer Hook und haben vor diesem Release keine eigene Baseline.
  Das Protokoll zeigt lokale Herkunft (UTM oder Verweis-Domain), Ladezeit,
  erreichte Abschnitte, Scrolltiefe und den Ort einer Anfrage-Aktion, auch im
  globalen Kopf. Es sendet und speichert nichts (`strecke-js-privat`).
  Der Ersteinschätzungs-Schalter gilt für Kopf, Hero, Fall, Preise und Abschluss;
  ohne Versuch führen die Einstiege zur Projektanfrage; die zusätzliche
  Ersteinschätzungs-Zeile am Preisabschluss entfällt, der Kickerpreis bleibt.
  Das globale Fußregister entfällt nur auf der Homepage; Verzeichnis,
  Kontaktzeile und Absender bleiben. `/wordpress-freelancer-hannover/` leitet
  unverändert per 301 hierher. Beobachtung nach sechs Wochen ab Livegang:
  Fall-CTA gegen Hero-CTA und Qualität der Einsendungen, siehe Experiment-Doku.
  Bei der Anfragestrecke ist serverseitiges Tracking nur in der Variante
  mit CRM-Anbindung enthalten.
- **`/kontakt/`** (`page-kontakt.php`): Anfrage-Intake, siehe „Anfragewege“.
  Die Themenwahl zeigt sechs Vorhaben sowie Links für SEO und Agenturen.
  Je nach Thema reicht ein Klick auf die passende Antwort oder eine eigene
  Beschreibung. Der Name ist optional. `?kurzfrage=1` öffnet direkt das
  Kurzformular für eine allgemeine Frage. Alte `?focus=`/`?type=`-Links
  wählen die passende Option vor (Mapping in `CONVERSION_ROUTING.md`, „Kontakt:
  sechs Vorhaben“). Fallstudie: Messgerät führt primär zum Marktcheck,
  sekundär zur Anfragestrecke; CRM-Preis ohne „wie in diesem Fall“.
  Website- und Landingpage-Seite zeigen im Fußregister keinen Agenturweg.
  Vorausgewählte Kontaktvarianten skalieren ihre H1 in der schmalen
  Einleitungsspalte kleiner und nutzen die verfügbare Breite. Der Titel
  passt bei normaler Schriftgröße mit ganzen Wörtern in die Spalte.
  Mobile Schriftgrößen und der Notumbruch für stark vergrößerten Text bleiben
  erhalten.
  `type=project&focus=landingpage` übernimmt „WordPress-Landingpage für ein
  Angebot“ als eigenständiges Thema und behält es für Formular, Mail und CRM
  bei. Die Eingabehilfe fragt nach Angebot, geplanter Besucherquelle und
  gewünschtem Termin. Die Themenwahl wird übersprungen; bestehende Nachrichten-
  und Kontaktschritte bleiben ohne neue CRM-Metakeys erhalten.
  Termin- und E-Mail-Alternative sind bereits in der Einleitung erreichbar;
  der Termin nutzt weiterhin den vorhandenen Link und Hook mit der Section
  `contact_intro`, der Link am Formularabschluss bleibt erhalten.
  Bis 820 px folgt das Formular direkt auf Titel und Einleitung,
  andere Einstiege und E-Mail stehen darunter. Direkt unter der H1 steht auf
  jeder Variante „Was passiert danach?“ (Antwortzeit aus dem Kanon). In der
  Aktionsleiste steht beim Absenden der Link „Lieber direkt Termin buchen →“. `/kontakt/?focus=ersteinschaetzung` ist ein
  Kurzformular mit drei Feldern (URL, Ziel, E-Mail) und Datenschutz-Checkbox,
  Button „Drei Befunde anfordern“, ohne Name; `request_type=ersteinschaetzung`
  bleibt das Unterscheidungsmerkmal im Backend.
- **`/whitelabel-retainer/`** (`page-whitelabel-retainer.php`): Agentur-Einstieg
  und Landeseite der Akquise-Mails. Basis bleibt `startseite-strecke.css/.js`,
  `whitelabel.css/.js` ergänzt nur die lokalen Komponenten. Acht Stationen:
  Auftrag (`#hero`), Felder (`#lieferfelder`), Belege (`#proof`, `#pruefstand`,
  `#referenzen`), Ablauf (`#zusammenarbeit`), Preise (`#einstieg`), Absicherung
  (`#absicherung`, `#eignung`), Fragen (`#faq`), Anfrage (`#naechster-schritt`,
  Formular `#aufgabe`). Seitennavigation: Leistungen/Belege/Ablauf/Preise/Fragen;
  Kopf und Hero bilden eine dunkle Fläche. „Projekt einschätzen lassen“ führt
  zum Aufgabenbriefing, der sekundäre Link zu den Agenturpreisen.
  Das kompakte Live-Protokoll im Hero zeigt den aktuellen Prüflauf. Die
  Einzelbefunde sind aufklappbar. Gemessen werden Überschriften, Bilder,
  Pflichtfelder, neue Tabs, LCP mit Dokument-Fallback, lesbare Cookies und
  JSON-LD. Jeder Wert stammt aus dem aktuellen Browser. Ohne JavaScript
  bleibt die Erläuterung sichtbar. E3 und die öffentlichen Projektbeispiele
  stehen vor den Links zu Code, Prüfläufen und PageSpeed.
  Die vier Felder sind native exklusive Akkordeons. Belege sind hell; dunkel
  sind nur Hero-Prüfstand und Margen-Tafel (`#marge`). Vier Preiszeilen mit
  eigenen Anfrage-CTAs; Monatskontingent danach. `hu_whitelabel_margin_rows()`
  berechnet Vergleich, Differenz, Abschlag und Skala ausschließlich für das
  Server-Side-Setup mit gleichem Umfang. Die Landingpage bleibt wegen des
  abweichenden Endkundenumfangs außerhalb des Vergleichs. Fehler/Änderung
  steht im Ablauf, Ausstieg in der Absicherung; die fünf übrigen FAQ-Antworten
  einschließlich `kapazitaet` stammen aus dem gemeinsamen FAQ-Kanon.
  Die Agentur kann den vorausgewählten Anlass im Formular ändern.
  Die Aufgabenbeschreibung passt sich der Auswahl an. Unverändert bleiben REST
  `nexus/v1/whitelabel-request`, Honeypot, Fehlerliste, Zugänge, Mail-Fallback,
  `?case=aufgabe`, `angebotsphase`, `vormerken`. Mobiler Sticky-CTA nach dem
  Hero, verborgen während das Formular im Bild ist. Preise und Antwortzeit
  aus dem Kanon, Service/BusinessAudience/OfferCatalog und FAQPage zentral in
  `inc/org-schema.php`; Offer-IDs auf `#test-sprint`, `#angebot-tracking-audit`,
  `#angebot-server-side`, `#angebot-landingpage`, mit Anker-Lint. Die Regel
  `strecke-js-privat` prüft auch das abgegrenzte White-Label-Messmodul;
  Cookie-Lesen ist eine Prüfung, Versand oder Speicherung dort verboten.
  Eigenes og:image `assets/img/whitelabel-retainer-og.jpg` bleibt.
  Hypothese und Auswertung: `docs/experimente/whitelabel-angebotsphase.md`.
- **`/performance-marketing/`** (`page-performance.php`, Gutachten-Layout):
  Performance Marketing für B2B in der Reihenfolge Messung → Zielseite →
  Betreuung mit öffentlichen Preisen (`#betreuung`, `hu_campaign_prices()`), mit eigenem Weg für Performance-Agenturen zu White-Label. Titel,
  Beschreibung und FAQ kommen aus `nexus_get_service_cluster_page_data()`,
  Service-Schema aus `inc/org-schema.php`. Query-Owner für
  `performance marketing b2b`. Seit 2026-10-30 mit der Messleiter
  (`template-parts/tracking-ladder.php`) im Abschnitt Umfang, Landingpage-
  Festpreis aus `hu_landingpage_price()` statt „nach Umfang“, und der zweite
  Belegverweis führt auf `/referenzen/` (`perf_proof_references`) statt ein
  zweites Mal auf die Fallstudie.
- **`/landingpage-erstellen-lassen/`** (`page-landingpage-erstellen-lassen.php`,
  Gutachten-Layout wie `/performance-marketing/`, seit 2026-09-26): Festpreis-
  Angebot Landingpage für Direktkunden. Preis aus `hu_landingpage_price()`,
  unverändert. Fünf Liefergruppen: Text, WordPress-Umsetzung mit technischer
  SEO-Basis, Formular mit Bestätigung, Herkunft/Conversion und Prüfung/Übergabe
  mit zwei Korrekturschleifen. Einstiegsseite und verfügbare Kampagnenparameter
  kommen mit der Anfrage an; die vereinbarte Seiten-Conversion wird in
  vorhandenen GA4- oder Google-Ads-Konten eingerichtet. Ein vollständiges
  Tracking-System, CRM, Anzeigenbetreuung und externe Dienste sind separat.
  Arbeitsbeleg mit Projektgrenzen steht vor dem Lieferumfang; weitere Arbeiten,
  Ablauf und Technik liegen in nativen `details`. Preis, Mitwirkung und
  Kernabgrenzung bleiben sichtbar. Der Vergleich zur Website erklärt deren
  Grundsystem und optionalen Text gegenüber dem Landingpage-Produkt mit Text.
  FAQ und FAQPage-Schema aus `nexus_get_landingpage_faq_items()`, Service mit
  Offer in `inc/org-schema.php`, Title/Description in `inc/seo-meta.php`.
  CTAs auf `/kontakt/?type=project&focus=landingpage`. Route `landingpage`,
  Seitenanlage über `nexus_get_provisioned_pages()`. Query-Owner für
  `landingpage erstellen lassen`. Eingehende Links: Fuß (Gruppe Leistungen),
  `/performance-marketing/` (Vorgehen) und `/glossar/landingpage/`
  (Hauptziel des Begriffs). Die Startseite verlinkt die Seite seit 2026-10-01
  aus der Preisliste (`home_offer_landingpage_detail`).
- **`/conversion-optimierung/`** (`page-conversion-optimierung.php`,
  Gutachten-Layout wie `/landingpage-erstellen-lassen/`, seit 2026-09-30):
  Conversion-Optimierung für B2B-Websites mit wenig Traffic, Einstieg ist die
  Anfragesystem-Analyse (`hu_analysis_price()`, Dauer aus
  `hu_diagnose_canon()['primary_days']`), danach Umsetzung zu Festpreisen aus
  dem Kanon. Verdichtet in Kopf und sechs Abschnitte (Anlass, Strecke, Analyse,
  Danach, Beleg, Fragen) plus Abschluss: Im Hero beginnt `.aufriss` mit dem
  Symptom („Besucher kommen. Anfragen kaum. Oder die falschen.“) neben dem
  CTA und einer anonymisierten Kanon-Belegtafel (`.tafel`,
  `cro_offer_hero_to_beleg` → `#beleg` mit Einzelfall-Einordnung); die
  Überschrift in `#anlass` doppelt den Hero-Satz nicht. Die Kernaussage „Drei
  von sechs Stationen liegen hinter dem Formular“ trägt Abschnitt 2 als
  2×3-Pipeline-Raster (geordnete Liste, sechs native Outline-SVGs unter
  `blocksy-child/assets/icons/station-*.svg`, 2-px-Formularkante, mobil
  einspaltig), gefolgt vom HBR-Studienbefund `7×` als dunkler `.tafel` mit
  `<blockquote>` und `<figcaption>`; „Warum kein A/B-Test“ ist Marginalie in
  Abschnitt 3, die Vorqualifizierung nur Station 05 und eine Preiszeile. Beleg
  ist allein der PV-Fall (kein Firmenname, keine Region), die Referenzliste
  entfällt. Layout aus `system.css` plus Delta
  `assets/css/conversion-optimierung.css`. Seit 2026-10-30 trägt die H1 den
  Query-Begriff, der Beleg folgt den Stationen der Strecke (nur Stationen mit
  Kanon-Aussage: Landingpages, Vorqualifizierung, 95 % CRM-Erfassung mit
  Rücksignal, 15 % Abschlussquote) statt eines Portalvergleichs. FAQ (fünf Fragen,
  Kosten und „kein Conversion-Problem“) und FAQPage-Schema aus
  `nexus_get_conversion_faq_items()`, Service mit Offer (Betrag, netto in der
  Beschreibung) in `inc/org-schema.php`, Title/Description in `inc/seo-meta.php`.
  CTAs auf `/kontakt/?type=analysis&focus=conversion`, alle Tracking-Werte mit
  Präfix `cro_offer_`, kein Marktcheck-CTA. Der Fuß zeigt auf dieser Seite kein
  Türregister (`hu_footer_register_suppressed_templates()`). Route `conversion`,
  Seitenanlage über `nexus_get_provisioned_pages()`. Query-Owner für
  `conversion optimierung b2b`, `conversion optimierung`,
  `conversion rate optimierung` und `wordpress conversion optimieren`.
  Der Fallbeleg benennt die Gesamtanfragen, den getrennten Bezug der
  CRM-Abschlussquote und den ab Projektmonat drei erreichten Kampagnenwert.
  Er ist kein isolierter Wirkungsnachweis für CRO. Neben der Herleitung bleibt
  eine Analyseanfrage im gewählten Produktkontext (`cro_offer_proof_analysis`),
  mit Kanonpreis und Anrechnungshinweis.
  Eingehende Links: Fuß (Gruppe Leistungen, `cta_footer_nav_conversion`),
  `/landingpage-erstellen-lassen/` (Anlass 04), `/ga4-tracking-setup/`
  (Abschnitt Probleme), Artikel `/website-relaunch/` und die Glossarbegriffe
  `conversion`, `conversion-rate`, `formularabbruch`, `lead-qualifizierung`
  (Hauptziel „Passende Leistung“). Die Startseite verlinkt die Seite seit
  2026-10-01 aus der Preisliste (`home_offer_analysis_detail`). `assets/css/cro.css` (Scope
  `.cro-page`) lädt nur noch auf der stillgelegten Route
  `/conversion-rate-optimization/` und bleibt unberührt.
  `/conversion-rate-optimization/` liefert weiter 410. Die Backlink-Prüfung
  für 301 statt 410 konnte nicht abgeschlossen werden (DataForSEO ohne
  Guthaben, Bing-Linkdaten nicht angebunden, im Repo nur Domain-Summary:
  31 Backlinks, 25 verweisende Domains); Entscheidung offen.
- **`/webdesign-hannover/`** (im Theme vorbereitet, Live-Prüfung ausstehend). Automatische Anlage, Gestaltung und Relaunch mit Arbeitsproben. Eigene lokale Suchintention, unveränderte Agenturseite und Fußnavigation.
- **`/woocommerce-agentur-hannover/`** (Hebel 3). Automatische Seitenanlage, Shop-Template mit eigener Kaufstrecke, Service und FAQ aus dem Theme. Kontakt über den Projekttyp, WooCommerce noch ohne eigene Vorauswahl. Keine Änderung der Agenturseite oder des Footers.
  Die Fotoansicht mit Abendlicht funktioniert ohne JavaScript. Erst „3D-Demo starten“ lädt den 3D-Viewer, das Blender-Modell und die Beleuchtung. Bei reduzierter Bewegung beginnt der Film nur auf ausdrücklichen Klick auf „Film starten“.
  Der Theme-Build bündelt `scripts/shop-viewer.mjs` mit Three.js in `assets/shop-3d/viewer.js`. Die Namen der GLB-Teile steuern die Montageansicht. Die Beleuchtung stammt aus [Studio Small 08 von Poly Haven](https://polyhaven.com/a/studio_small_08) (CC0). Für die Liveprüfung nach dem Deployment Modell, Licht, Großansicht und Rückkehr zum Foto kontrollieren.
- **`/wordpress-wartung/`** (`page-wordpress-wartung.php`, ab 2026-10-24,
  Branch `feat/wordpress-wartung-money-page`): nationale Money Page für den
  Wartungs-Intent auf `system.css` plus `wordpress-wartung.css`. Preise und
  Zusagen aus `canon/pricing-canon.php` (`HU_MAINTENANCE_*`), Antwortzeit aus
  `hu_response_promise()`, Fragen aus `inc/wordpress-wartung.php` (zugleich
  FAQPage-Quelle). Anfrage-CTAs → `/kontakt/?type=project&focus=wartung`.
  Der Einstieg zeigt den Anfrageweg als umschaltbares Beispiel, gefolgt von
  Preisen für Website und WooCommerce, Vertragspunkten (`#vertrag`, aus
  `hu_maintenance_contract_terms()`), Ablauf und privatem Monatsbericht.
  Den letzten Status des wöchentlichen Tests für hasimuener.de lädt die
  Seite über die öffentliche Status-API und verlinkt `/anfrage-monitor/`.
  Ortsbezogene Wartungs-Queries bleiben auf
  `/wordpress-agentur-hannover/`; `/wordpress-wartung-hannover/` bleibt 410.
- **`/meta-ads-solar-betreuung/`** (`page-meta-ads-solar-betreuung.php`, Repo-Stand
  2026-12-12, noch nicht live): Leistungsseite „Meta-Ads-Betreuung für
  PV-Betriebe“ auf `system.css` plus `meta-ads-solar.css` und
  `meta-ads-solar.js` (Kapitelmarke, Zähler und Druck des Übergabeprotokolls;
  ohne Speicherung, ohne Netzwerk). Daten aus `inc/meta-ads-solar.php`,
  Fallzahlen aus `hu_e3_canon()`/`hu_e3_metric()`. Seite wird beim Deploy über
  `hu_get_provisioned_pages()` angelegt; Route `meta_ads_solar`, Service-Schema
  ohne Angebot, Title/Description aus `seo-meta.php`, Query-Owner für
  `meta ads photovoltaik betreuung`. Kopf in Modus `voll` mit Tür „Projekt
  anfragen“, Footer-Register unterdrückt. Eingänge von
  `/performance-marketing/` (`perf_proof_meta_ads_solar`) und aus dem
  Fußverzeichnis (`cta_footer_nav_meta_ads_solar`). Kontakt:
  `focus=meta_ads_betreuung` (siehe CONVERSION_ROUTING).
- **`/wordpress-website-erstellen-lassen/`** (`page-wordpress-website-erstellen-lassen.php`,
  Die Anfrage-Website, finale Gestaltung 06.10.2026, Produktmodell 14.11.2026):
  Hero und Abschnitt 01 zeigen dasselbe Produktmodell aus fünf Schichten
  (Oberfläche, Technisches SEO, Anfrage-Strecke, Basis-Daten-Cockpit, Eigentum)
  als CSS-3D-Körper ohne Bibliothek und ohne Bilddatei; das Modell ist
  dekorativ (`aria-hidden`), die Aussagen stehen als Text daneben. Abschnitt 01
  auf dunkler Tafel: beim Scrollen leuchtet die Schicht des gelesenen Textes,
  die Schichten darüber werden zur Umrisslinie; ohne JavaScript bleibt das
  Modell geöffnet und alle Texte voll lesbar, Reduced Motion schaltet nur
  Zustände ohne Animation. Die drei Prinzipkarten, Cockpit-Kasten, Ergebnisband
  und Modulband sind darin aufgegangen. Abschnitt 01 endet mit dem Sprung zum
  Konfigurator (`website_offer_system_to_scope`). Unter dem Abschluss-CTA
  stehen vier Zusagen: Festpreis vor Auftrag, Einmalpreis, Übergabe auf Ihren
  Namen, 30 Tage Fehlerbehebung. Abschnittsfolge, CTA-Ziele, Rechner, FAQ und
  Schema unverändert. Seit 14.11.2026 zwei öffentliche Seitentypen im Rechner
  (weitere Seite, Leistungsseite; „kurze Seite“ bleibt als Eingabe gültig und
  wird wie eine Standardseite gerechnet, Regelversion `2026-12-13.scope.v6`),
  feste Zeile für Grundsystem und Hauptseite, eigene Frage für Neubau oder
  Relaunch, Auswahlfelder unabhängig vom Farbschema des Browsers.
  Der Relaunch-Aufpreis gilt pro gewählter Inhaltsseite einschließlich der
  Hauptseite (`HU_WEBSITE_RELAUNCH_PER_PAGE`). Die zusätzliche Produktionszeit
  fällt einmal pro Projekt an. Hero mit
  kürzerer H1-Zeile, Unterzeile und drei Zusagen statt Leistungsliste;
  Schichtbeschriftungen des Modells kontraststärker. Frühe Qualitätsgründe
  mit Prüflinks, Kapitelziele und reale Projekte vor dem Konfigurator.
  E3 als erste große Referenz, die zwei weiteren auf Desktop nebeneinander.
  Gut lesbare Haupt- und sekundäre Buttons mit Hover-, Fokus- und Touch-Zuständen.
  Der Qualitätsvergleich zeigt schematischen Aufbau ohne simulierte Ladezeiten;
  technische Lieferkriterien und Abnahmeprüfung bleiben konkret.
  Abschlussumfang und bekannter Preis folgen demselben Rechnerzustand, auch
  bei einem zusätzlich zu kalkulierenden Dashboard. Eine Auswahlspalte für
  Umfang, Texte und Gestaltung; optionale Erweiterungen in nativen Details.
  Drei Umfangsvorlagen direkt in der Seitenwahl, ohne zweite Beispielstrecke.
  Extras und Tastaturfokus bleiben erhalten. Helle, kompakte Preisübersicht
  auf Desktop sticky; Preisdetails bei Bedarf. Individuelles Screendesign
  startet mit einem wiederverwendbaren Layout statt einem Layout pro Seite.
  Der Optionspreis zeigt den tatsächlichen Aufpreis der gewählten Layoutzahl.
  Kurze unterbrechbare Bestätigung bei Preisänderung und abhängigen Optionen;
  Preis sofort korrekt, Reduced Motion auch bei laufenden Animationen.
  Die Referenzdaten enthalten zwei Projektporträts, E3 New Energy
  und Civaka Azad; E3 als Weiterentwicklung vom Klick bis CRM,
  ohne vertrauliche Zahlen oder Link zum anonymisierten Fall.
  Referenzdaten aus `hu_website_reference_projects()`. Tablet/Mobil stapeln.
  Sticky-Auswahl ausblenden, wenn Umfangswahl, Zusammenfassungs-CTA oder
  Abschluss sichtbar sind; fokussierte Leiste bleibt bedienbar. Dynamische
  Abstandreserve und Safe Area verhindern Überdeckung der Auswahlcontrols.
  Preisstrategie seit 06.10.2026: 1.900 € für Grundsystem und erste
  Hauptseite; zusätzliche kurze Seiten, Standardseiten und Leistungs-/Verkaufsseiten
  haben eigene kanonische Preis- und Zeitbeiträge. Die Formel steht im Hero und
  der Konfigurator führt mit „Weiter zur Anfrage“ in die unverbindliche
  Scope-Übergabe. Direktkunden-Stundensatz und Agenturfaktor sind keine
  öffentlichen Preisanker dieser Produktseite. Fertige Texte werden eingepflegt;
  Texterstellung ist optional und je Seitentyp kalkuliert. Technisches SEO,
  Formular mit gespeicherter Anfrage, Bestätigungsmail und Danke-Seite sowie
  Rechtstext-Seiten sind Standard. Custom Code statt Pagebuilder, Gutenberg/ACF,
  GitHub, KI-Workflow mit Prüfung. Einmalpreis, kein Website-Abo/Pflichtwartung,
  keine Pflichtlizenzen im Grundprodukt; Hosting und externe Dienste separat.
  Grundprodukt zusätzlich mit Basis-Daten-Cockpit aus Search Console, gespeicherten
  Formularanfragen und Top-Landingpages, ohne GA4-Pflicht. Feste Erweiterungen aus dem
  Preiskanon: individuelles Screendesign je unterschiedlichem Layout, projektweites
  Standard-Tracking und CRM (ein Formular → bestehendes HubSpot/Bitrix24). Individuelles
  Daten-Dashboard mit weiteren Quellen nach Angebot; bekannte Summe und Zeit ausdrücklich
  ohne diesen Dashboard-Zusatz. Produktionszeit wird aus Grundsystem,
  Seitentypen, optionaler Texterstellung und Projektmodulen addiert; Teil-Tage
  erst nach der Gesamtsumme aufrunden. Planungswerte,
  Kundenfreigaben/Start/Livegang separat. Fertige Designs/CRM vor Auftrag prüfen.
  Sechs native geschlossene Liefergruppen, vier geschlossene Erweiterungsdetails.
  FAQ und Schema derselbe Getter. CTA-URL → Kontakt → REST → CRM → beide Mails;
  Optionen um `dashboard` kompatibel erweitert. Preis, Designpreis, halbe
  Vorbereitungstage, Produktionstage und Regelversion serverseitig berechnet.
  Kein Dashboard-Plugin/Analytics-Setup in diesem Auftrag, keine neue Messung,
  Cookies oder Browser-Speicherung. No-JS zeigt gültiges Standardangebot;
  Tastatur und Reduced Motion bleiben erhalten. Globaler Kopf/Fuß und Query-Owner
  im Inhalt unverändert; die Route erlaubt im vorhandenen Kopf/Fuß Umbrüche
  bei vergrößerter Schrift. Auswertung nach acht Wochen oder 300 Aufrufen, siehe
  `docs/experimente/anfrage-website.md`.
  Repo-Ergänzung vom 18.10.2026, Livegang ausstehend: In unterstützenden
  Browsern registriert der Konfigurator `calculate_website_quote` über
  `document.modelContext`. Rein lesende Vergleichskalkulation aus derselben
  JS-Formel und denselben PHP-gerenderten Regeln wie die sichtbare Auswahl;
  Nettopreis, Zeitbeiträge, offene Dashboard-Kosten und Anfragelink als Ergebnis.
  Die sichtbare Auswahl bleibt erhalten. Strikte Typ-, Seiten- und Layoutprüfung;
  keine Netzwerkanfrage, Speicherung, Formularübermittlung oder automatische
  Navigation. Ohne WebMCP bzw. bei abgelehnter Registrierung bleibt der Rechner
  normal nutzbar. Native Unterstützung erfordert aktuell einen passenden
  Browser mit aktiviertem WebMCP-Testflag oder gültigem Origin-Trial-Zugang;
  ein Produktions-Token ist nicht Teil des Repos.
- **`/ga4-tracking-setup/`** (`page-ga4.php`, virtuelle Cluster-Route):
  Ein Grundprodukt für eine Website: Messplan, GTM/GA4, Consent-Anbindung,
  Google Ads mit bis zu drei Haupt-Conversions sowie Abnahme/Übergabe.
  Umfang, Preis und Lieferzeit bleiben aus
  `hu_tracking_product_ladder()['measurement']`; `#stufe-1` bleibt als Anker,
  `template-parts/tracking-ladder.php` (`#messleiter`) zeigt alle vier Stufen
  mit Festpreis zur Einordnung (keine Paketwahl).
  Entscheider- und Technik-Führung über interaktiven Hero-Signal-Prüfstand,
  Vorher/Nachher-Vergleichsgraph (`#diagnose`), Dual-Perspektiv-Architekturpipeline
  (`#architektur`, `Geschäftsführer-Sicht` / `Techniker-Sicht`), klickbaren
  QA-Testfall-Prüfstand (`#pruefung`), 3-Klick-Stufen-Finder sowie progressive
  GET-Domain-Übergabe (`?type=project&focus=tracking&url=…`) im Abschlussband
  (`#anfrage`) via `ga4-tracking.js` (ohne Cookies, Storage oder Netzwerkanfragen).
  `hu_align_tracking_product_schema_markup()` hält das `Service`-Schema mit allen
  vier Offers aus `hu_tracking_ladder_offers()` synchron; gekürzte
  SERP-Meta-Description in `seo-meta.php`; Route entkoppelt von
  `design-system.css` und `wp-block-library`.
  CTAs auf `/kontakt/?type=project&focus=tracking`.
  Query-Owner für `conversion tracking einrichten lassen`. Ziel des Kopfpunkts „Tracking“, des
  Tracking-Wegs im Fuß und der Station „Messung“ der Startseite (Route
  `tracking_setup`).
- **`/server-side-tracking-b2b/`** (`page-server-side-tracking-b2b.php`):
  Fachseite und Query-Owner für Server-Side Tracking mit eigenem Formular
  (`contact-request`, `type=project`, `focus=tracking`). Der Hero trägt links
  die Entscheider-Copy und rechts den graphit-dunklen Live-Routing-Monitor
  (`First-Party-Routing-Prüfstand`, drei Szenarien: Safari/ITP, Meta Dedup,
  Consent Gate). Darunter folgt das schwebende Register (`REG. 01–06`) mit
  Scroll-Regie (`server-side-tracking.js`, `prefers-reduced-motion`).
  Abschnitt `02` (`#pruefung`) zeigt den Signalverlust-Graph, die
  vierstufige Budget-Orientierung aus `hu_tracking_product_ladder()`, den
  interaktiven Paralleltest-Diff sowie den grafischen Belegverlauf aus
  `hu_e3_metric( 'sst_effect' )` mit Vorher-nachher-Einordnung.
  Service-Offers für Stufen 2–4 stammen aus `hu_tracking_ladder_offers()` und
  verweisen im Seiten-Schema vollständig auf `/server-side-tracking-b2b/`;
  `WebPage` in `inc/org-schema.php` setzt `mainEntity` auf `#service`.
  Abschnitt `04` (`#vertiefung`) ersetzt die fünf früheren Akkordeons durch
  sichtbare Dual-View-Blöcke (`Geschäftsführer-Sicht` / `Techniker-Sicht`)
  mit sichtbaren `H2` für DSGVO und Anbieterwahl, Glossar-Links
  (`attribution`, `consent-mode`, `data-layer`) sowie einem sichtbaren
  Verweis auf `/server-side-tracking-gtm/`. Abschnitt `06` (`#anfrage`) steht
  auf dunkler `.tafel` mit Problem-Quick-Chips vor `#contact-message` und
  behält den `nexus/v1/contact-request`-Contract unverändert.
  Der Marker `sst-product-page` hält den älteren JS-Template-Umbau fern;
  die gemeinsame Sticky-Anfrageleiste bleibt aktiv.
  Seitenweit verlinkt im Fuß als „Server-Side Tracking“ (Route
  `tracking_b2b`). Beide Tracking-Seiten gelten als ein Kontext
  (`hu_is_tracking_route_context()`). Die Route steht auf `system.css` plus
  `server-side-tracking.css` und `server-side-tracking.js` ohne
  `design-system.css` und ohne `--sst-*`/`--vp-*`-Tokens.
- **`/wordpress-agentur-hannover/`** (`page-wordpress-agentur.php`):
  Entscheidungsseite „Agentur oder direkte Umsetzung“ mit den Ankern
  `#technik`, `#zusammenarbeit`, `#belege`, `#woocommerce`, `#hannover`, `#faq`,
  `#anfrage`. CTAs seit 2026-09-26 auf die Projektanfrage ohne Vorauswahl;
  Belege: öffentliche Referenzen (`/#referenzen`) und die Fallstudie. Hält die lokalen Agentur-, SEO- und Wartungs-Queries; die
  URL-Karte führt „Technisches SEO“, „Wartung“ und „Methode“ auf
  `#zusammenarbeit`.
  Plan 07.11.2026 ergänzt ausschließlich Bestands-WooCommerce: Tracking,
  Checkout-Conversion und Wartung, kein Shop-Neubau. Leistungskarte und
  Service-Katalog führen zum selben Abschnitt. Sein konkreter CTA verwendet
  den bestehenden Fokus `implementation_scope`; allgemeine CTAs bleiben offen.
  Die alte Freelancer-URL bleibt bei der vorhandenen 301 auf `/`.
- **`/solar-waermepumpen-leadgenerierung/`**
  (`page-solar-waermepumpen-leadgenerierung.php`, `anfragestrecke.css` unter
  `.strecke-doc`): Energie-Money-Page mit kurzem Kaufpfad: Einstieg → ein
  kompakter Fallbeleg → Produkt/Preis → Passung → Marktcheck → freiwillige
  Vertiefung → Abschluss. Ergebnis, Zielgruppe, Systemlieferung, Eigentum und
  Zusatzkosten stehen früh; der E3-Fall wird einmal mit drei Projektphasen und
  Einzelfallgrenzen erklärt. `#messschrieb` bleibt als Anker im kompakten Beleg.
  Marktcheck und konfigurierbares Anfragesystem bleiben die zwei Hauptprodukte;
  Preis, Anrechnung und weitere Produktstrecken stammen unverändert aus dem
  Pricing-Kanon. `#einstieg` enthält den Konfigurator und eine Sofortkontakt-
  Brücke zur separaten Kontaktstrecke. Aufbauanfragen verwenden
  `type=project&focus=energy` mit Produktkennungen; der Server validiert und
  berechnet den Scope. Auswahl und kalkulierter Preis bleiben in Formular,
  beiden Mails und CRM erhalten; URL-/Browserpreise werden ignoriert.
  `#anteil` und `#passung` bleiben beim Passungsabschnitt.
  Systemmechanismus (`#strecke`), Modellrechnung (`#rechnung`), technische
  Fragen und Cluster-Verweise liegen in nativen `details` unter `#vertiefung`.
  Rechnerwerte sind Annahmen, keine Prognose; das Modell zählt Änderungen und
  vergleicht Auftragskosten einschließlich anteiligem Aufbau und Hosting.
  Der Handler in `solar-streckenmodul.js` öffnet bei direkten Hash-Aufrufen,
  Hash-Wechseln und lokalen Ankerlinks die zugehörigen Details vor dem Sprung.
  Einwilligungsgrenzen, Setup und CRM-Rücksignale bleiben im Detailtext erklärt.
  CTA-Hooks, SEO-Title, Canonical und Query Ownership bleiben erhalten.
  Marktcheck am Mount `#sol-quiz-mount`: `solar-leadgenerierung-solara.js` lädt
  `solar-marketcheck-compact.js` nach; vier Fit-Fragen plus Kontaktdaten in
  `HU_MARKETCHECK_VISIBLE_STEPS` Schritten senden an `audit-request`. Ohne
  JavaScript verweist der Mount auf `/kontakt/`. Freemail-Adressen bleiben
  zulässig und werden im CRM markiert. Auf der Money Page stehen keine eigenen
  Analyse- oder Sofortkontakt-Formulare. Der Kopf bleibt im Modus `fokus`;
  `solar-events.js` zählt die vorhandenen CTA-/Formularereignisse über anonyme
  UTC-Tageszähler (`nexus/v1/solar-events`, Details in `PRIVACY.md`).
  Seit 06.12.2026 (Code, Live-Abnahme offen) zählt `contact-events.js` über
  denselben Endpunkt die Schritte des Kontaktformulars je Formularvariante.


- **Energie-Cluster** (`.hu-intercept`, Pfade in
  `hu_get_solar_seo_subpage_paths()`): `/solar-leads-kaufen-alternative/`.
  Elf frühere Inhalte sind auf diesen Ratgeber und die Hauptseite
  konzentriert (Entscheidungen 2026-10-14 und 2026-12-22). Primärziel ist
  der Marktcheck; Byline, Breadcrumb- und Service-Schema über Helper in
  `inc/seo-meta.php`.
- **Nachweise:** `/case-study-solar-leadgenerierung/` ist die Fallstudie; sie
  ist seit der Freigabe des Inhabers vom 2026-10-03 indexierbar (kein
  `noindex`, in `wp-sitemap.xml`); der frühere Anonymisierungs-Hold ist aus
  `hu_get_noindex_follow_slugs()` entfernt, `scripts/validate-route-architecture.py`
  hält den neuen Stand fest. Notbremse: ACF-Feld `seo_noindex` an der Seite.
  Bereits in der Einordnung steht ein leiser Weg zur allgemeinen
  B2B-Projektanfrage (`case_transfer_project`). Der Marktcheck darunter
  benennt ausdrücklich Solar- und Wärmepumpenbetriebe. Der bestehende
  Projektlink unter dem Marktcheck bleibt erhalten (`cta_case_study_to_project`).
  Seit 2026-10-01
  steht die Seite auf `system.css` und `e3-case-v2.css` (vier `.tafel`-Flächen,
  kein `design-system.css`, kein `energy-systems.css`). Eigenes og:image
  `assets/img/fallstudie-og.jpg` (1200 × 630, JPG, nur Kanonwerte), das auch
  das Beitragsbild im Schema ersetzt. Der Hub `/ergebnisse/` ist seit 2026-09-25
  stillgelegt: 301 auf die Fallstudie (`nexus_redirect_legacy_results_path()`),
  nicht in Sitemap, `llms.txt` und Fuß; die Route `results` und
  `nexus_get_results_url()` zeigen direkt auf die Fallstudie. Template
  `page-ergebnisse.php` bleibt im Repo, ist aber nicht mehr erreichbar. Kennzahlen nur aus
  `inc/canon/e3-proof-canon.php`, Referenzen aus
  `inc/canon/reference-canon.php`.
- **`/hasim-uener/`** (`page-hasim-uener.php`): Personenseite mit
  Person-/ProfilePage-Bezug; `/uber-mich/` leitet per 301 hierher. Seit
  2026-12-20 vier überarbeitete Kapitel (Mein Weg, Mein Blick, Arbeitsweise,
  Zusammenarbeit) mit redaktionellem Hero auf `--zone`, sauberem Portraitrahmen,
  4-Spalten-Index und zweispaltiger Abschluss-`.tafel`; Title „Über mich:
  Haşim Üner | WordPress-Entwickler“. Sichtbarer Legacy-Breadcrumb-Balken
  entfällt; `BreadcrumbList` und `ProfilePage` JSON-LD bleiben in
  `inc/org-schema.php`.
- **Blog:** `/blog/` (`home.php`) und vier Dossiers unter `/category/`:
  Der Blog-Einstieg beginnt mit „WordPress, Tracking und Conversion aus der
  Praxis.“, Einleitung und direkter Themenwahl; die Zusammenarbeit folgt
  nach den Artikeln. Blog und Kategoriearchive verwenden dieselbe
  `template-parts/blog-card.php`: echtes Beitragsbild vollständig sichtbar,
  vollständiger Titel, Veröffentlichungsdatum, Lesezeit und Auszug. Ein
  bildloser Beitrag erhält eine dekorative Themenfläche, kein vorgetäuschtes
  Beitragsbild. WordPress-Loop, Sortierung, Pagination und Ziele bleiben
  erhalten. Repo-Stand; Gegenprüfung und Produktionsverifikation offen.
  `leadgenerierung`, `wordpress-performance`, `tracking`, `cro`. Alte
  Kategorien leiten per 301 auf das passende Dossier. Beiträge rendern über
  `template-parts/single-reader.php`; die Kontextbrücke richtet sich nach dem
  Dossier, ohne passende Kategorie führt sie zu den WordPress-Leistungen. Nur
  `leadgenerierung` führt in den Marktcheck. Aroundhome und Checkfox tragen
  eigene Entscheidungs-Cockpits statt des Editor-Inhalts. Der Fuß jedes
  Beitrags (Weiterarbeiten, Leserfeedback, Benachrichtigung, Teilen, Autor,
  Weiterlesen, Projekt-Abschluss) steht in einer Spalte auf `system.css`;
  Gestaltung im Nachsatz von `assets/css/article-reader-body.css`. Das
  Einblenden beim Scrollen versteckt nur unter `.hu-js`; ohne JavaScript
  bleiben alle Blöcke sichtbar, nur das Leserfeedback entfällt.
  Der konkrete Artikelanlass hat Vorrang: `/wordpress-seo-keine-anfragen/`
  führt zur CRO-Analyse und ihrer Anfrage; `/wordpress-projekte-auslagern/`
  zu White-Label und zur Aufgabenbeschreibung. Die Kontextbrücke und
  „Weiterarbeiten“ verwenden dieselben Ziele und behalten ihre Tracking-Hooks.
- **Technischer SEO-Fachartikel** (`/technisches-seo-performance-fundament/`):
  `page-seo-cornerstone.php` bleibt Quelle für Artikeltext und sein bestehendes
  Schema, verwendet aber den gemeinsamen Lesekopf und die Reader-Klassen:
  Titel über dem vollständig sichtbaren Beitragsbild, gemeinsamer Satzspiegel
  und Kapitelskala. `seo-cornerstone.css` gestaltet ausschließlich die lokalen
  Inhaltsmodule mit Gutachten-Tokens. Breite Tabellen scrollen innerhalb der
  Lesespalte; das statische Inhaltsverzeichnis bleibt ohne JavaScript nutzbar.
  Buttons, FAQ und Autor verwenden lesbare Kontraste. Die Agentic-Coding-Route,
  gemeinsame Reader-Dateien, URL, Anfrageziele und Schema bleiben unverändert.
  Repo-Stand; Produktionsverifikation erfolgt nach Veröffentlichung.
- **Reader-Paket BD-READER@2026-11-01-v2**: gemeinsame H1 bis 80 px,
  mobil 36–42 px, mobiler Fließtext 18 px. Kategorie bleibt im Lesepfad
  und als Kicker, ohne zweites Kategorie-Badge in der Metazeile. Cover nutzt
  sein natürliches Seitenverhältnis und `sizes` passend zur maximal 1100 px
  breiten Fläche. Die Kapitelskala nimmt eingeklappte Unterpunkte auch aus
  Tab-Reihenfolge und Accessibility-Baum; fokussierte Unterpunkte bleiben
  bis zum Verlassen erreichbar. Reduced Motion wird beim Sprung aktuell
  abgefragt, mobile Kapitel haben mindestens 44 px Zielfläche und das
  geöffnete Blatt kann intern scrollen. Validiert mit Wartung und Relaunch
  bei 390/1440 px, inklusive ihrer Inhaltsmodule. Repo-/Fixture-Nachweis,
  kein Veröffentlichungsbeleg und keine Abnahme aller übrigen Artikel.
  Details: `docs/briefings/blog-reader/README.md`.
- **Artikel-Bausteine** (`inc/editorial-bausteine.php`): Shortcodes
  `[hu_kurz]`, `[hu_notiz]`, `[hu_abb]`, `[hu_fall]`, `[hu_pruefliste]`,
  `[hu_abschluss]`, `[hu_quellen]` und Klassen für reines HTML. CSS und JS
  laden nur auf Beiträgen, die einen Baustein enthalten; dort bekommt der
  Reader ab 1280 px eine Marginalspalte. Notiz, Abbildung, Fall,
  Abschluss-Tafel und Quellen tragen `data-hu-schema-skip` und landen nie im
  FAQ-Schema. Referenz:
  `agents/skills/pillar-cornerstone-writer/references/bausteine.md`.
- **`/website-relaunch/`** (Dossier `cro`): „Website-Relaunch im B2B:
  Planung, SEO-Absicherung und Checkliste“. Kernaussage seit Fassung 2: Besser ist die
  neue Website, wenn an jedem Übergang mehr der richtigen Besucher
  weiterkommen, festgelegt als heutiger Wert und Ziel vor dem Relaunch; was
  heute trägt, darf dabei nicht verloren gehen. Erster Beitrag auf den
  Bausteinen, aus `assets/content/blog/website-relaunch.html` angelegt.
  Welle 4 aktualisiert die Metadaten, Überschriften und internen Links. Der gemanagte
  Originaltext erhält Seed-Version `2026-12-05-website-relaunch-v5`.
  Redaktionell geänderte oder nicht gemanagte Fassungen erhalten dieselben
  Änderungen per gezielter Migration (`inc/article-website-relaunch.php`). Zwei
  Abbildungen (Kette, schematisches Vorher/Nachher), FAQ-Schema mit sechs
  Fragen, Titelbild und og:image `website-relaunch-hero-v2.png` in voller
  Größe über das Feld „Open Graph Bild“. Kontextbrücke und Abschluss führen in
  die Projektanfrage mit Fokus `relaunch` bzw. in die Ersteinschätzung
  (`docs/architecture/CONVERSION_ROUTING.md`).
- **`/wordpress-wartung-kosten/`** (Dossier `wordpress-performance`): „WordPress-Wartung
  Kosten: Was sie kostet und was ein stiller Ausfall kostet“. Fachartikel auf den
  Bausteinen, aus `assets/content/blog/wordpress-wartung-kosten.html` mit
  Seed-Version `2026-10-26-wartung-kosten-v1` angelegt
  (`inc/article-wordpress-wartung-kosten.php`), danach im Editor gepflegt.
  Welle 3 aktualisiert ausgewählte Passagen und Metadaten per einmaliger Migration.
  Rechner `[hu_wartung_rechner]` (`inc/wartung-rechner.php`, eigenes CSS/JS,
  nur auf Beiträgen mit dem Shortcode), Ergebnis nach Eingabe der eigenen Werte,
  Prüfliste `wartung-selbst`,
  FAQ-Schema mit fünf Fragen, Marktpreise über `hu_markt`, eigene Preise über
  `hu_price`. Titelbild `wordpress-wartung-kosten-hero.png`. Abschluss führt in
  die Projektanfrage mit Fokus `wartung`, Fließtext auf `/wordpress-wartung/`
  und `/anfrage-monitor/`. Besitzt „wordpress wartung kosten“.
- **`/agentic-coding/`** (Dossier `wordpress-performance`): „Agentic Coding:
  Was es bedeutet und warum es Softwareentwicklung verändert“. Fachartikel auf
  den Bausteinen, aus `assets/content/blog/agentic-coding.html` mit
  Seed-Version `2026-10-18-agentic-coding-v1` angelegt
  (`inc/article-agentic-coding.php`), danach im Editor gepflegt. Abb. 1
  `abb-agent-schleife` (sechs Schritte, Schleife 04 → 03), Prüfliste
  `agent-auftrag`, FAQ-Schema mit 14 Fragen, Studien- und Umfragezahlen über
  `[hu_markt]` aus `inc/canon/market-canon.php`, Titelbild und og:image
  `agentic-coding-hero.png` (Quelle `docs/briefings/blog-agentic-coding/`).
  Kontextbrücke: Projektanfrage mit Fokus `website`, sekundär White-Label;
  Abschluss: Ersteinschätzung, Hooks `blog_agentic_close_*`.
- **Vier Ratgeber mit Werkzeug** (`inc/ratgeber.php`, Dezember 2026):
  `/agentic-coding/`, `/website-relaunch/`, `/wordpress-projekte-auslagern/` und
  `/wordpress-seo-keine-anfragen/` bekommen Kopfbild neben dem Titel mit kurzem,
  einmaligem Clip (lädt nach dem Seitenaufbau, nicht bei reduzierter Bewegung
  oder Datensparmodus), eigene Werkzeuge (`[hu_werkzeug]`) und neue Titel,
  Vorspänne und Suchtexte. Quelle je Slug: `hu_ratgeber_registry()`, sie geht
  den Angaben oben vor. Der Text wird einmalig aus `assets/content/blog/`
  übernommen, aber nur, wenn der veröffentlichte Stand dem erwarteten
  Vorgänger entspricht; im Editor geänderte Beiträge bleiben unberührt (Eintrag
  im Fehlerprotokoll). Titelbilder: `inc/article-covers.php`.
- **Inhaltsverzeichnis (alle Beiträge mit `#article-content`):** Version 2
  „Kapitelskala“ (`assets/js/article-reader-toc.js`): nur H2 als nummerierte
  Kapitel, H3 nur unter dem aktiven Kapitel, Lesefortschritt als Linie,
  Stand „03 / 10“ und Restlesezeit; unter 981 px eine Leiste unter der
  Kopfleiste, die die Kapitel als Blatt öffnet. `data-toc` an einer H2
  setzt die Kurzbezeichnung. Essay-Lesepfad und Entscheidungsbeiträge behalten
  Version 1.
- **Glossar:** `/glossar/` und `/glossar/<begriff>/` verwenden `system.css`
  mit `glossary.css` als Layout-Ergänzung. Die Übersicht zeigt das zentrale
  Register alphabetisch, mit Definitionen sowie einer optionalen Suche und
  Themenfiltern (`glossary.js`); ohne JavaScript bleiben alle Links sichtbar.
  Einträge bestehen aus Kurzdefinition, Beispiel, Einordnung und typischen
  Fehlern. Registrierte Detailseiten rendern ihre Inhalte und verwandten Links
  beim Aufruf, damit frühere Sync-Fallbacks nicht im HTML stehen bleiben.
  Der Sync aktualisiert weiterhin Posts, Metadaten und seine Prüfmarker;
  Das Register enthält repo-seitig 68 Definitionen, mindestens zwölf je Bereich
  in Anfragen, Ladezeit & Technik, Tracking, SEO und Conversion. 59 Detailseiten erlauben Indexierung;
  CTA-Hierarchie und die acht neu übernommenen Fachbegriffe bleiben `noindex, follow`. Fünf Alias-Ziele bleiben erhalten:
  vier sind sichtbare Themenverweise, der lokale Agentur-Alias ist ausgeblendet.
  Damit enthält die Übersicht repo-seitig 72 Einträge. Definitionsfragen und kommerzielle
  Suchintentionen sind in `docs/seo/query-ownership.csv` getrennt;
  die Entscheidung erläutert `docs/seo/glossar-indexierung.md`.
  Neue Begriffe werden in `inc/glossary/glossary-registry-data.php` gepflegt;
  `search_terms` erweitert nur die Glossarsuche; Titel und `keywords_match` steuern
  die Artikel-Verlinkung (ein Treffer je Begriff und Absatz, höchstens acht).
  Kontextuelle Integration (Repo 2026-10-03; Livegang ausstehend):
  `glossary-autolink.php` stellt denselben Definitionsbaustein für gezielte
  Template-Verknüpfungen auf Startseite und zwanzig Unterseiten bereit.
  Hover und Tastaturfokus zeigen die Kurzdefinition, Escape schließt sie;
  Touch und Betrieb ohne JavaScript behalten den normalen Link.
  Ziele werden aus veröffentlichten Details bzw. bestehenden Alias-Eigentümern
  aufgelöst. Formulare, Überschriften, bestehende Links, Code und versteckte
  Inhalte bleiben bei der automatischen Verarbeitung unverändert.
  `glossary-links.css` und `glossary-links.js` laden nur im vorgesehenen
  Seitenkontext oder bei ausdrücklichem Editor-Opt-in `[hu_begriff]`.
  Architektur und Auswahl: `docs/decisions/glossary-context-integration.md`.
  Abschlussziel: Projektanfrage.
- **Weitere öffentliche Seiten:** `/impressum/`, `/datenschutz/`
  (Kontaktdaten aus dem Messaging-Canon).
- **Stillgelegte Asset-Struktur (Repo 2026-10-03; Livegang ausstehend):**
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
- **Intern:** Das Kundenportal (`template-portal.php`) zeigt hinterlegte Daten;
  `/startseite-wow/` ist eine `noindex`-Testroute.
- **Event-Vorschau** (im Theme vorbereitet, Live-Prüfung ausstehend). Auf
  `/la-cocina/` greift die virtuelle Vorschau nur bei freiem Pfad. Keine
  Seitenanlage, kein Menüeintrag. Administratoren sehen dort „Gästepasswort
  anzeigen“. Gäste geben das Passwort pro Aufruf ein. Die Simulation nutzt
  Beispieldaten. Nach dem Deployment ausgeloggt mit und ohne Passwort prüfen,
  insbesondere bei vorgeschaltetem Cache.
  `/la-cocina/berlin/` zeigt hinter einem eigenen Passwortfenster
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

- **Seitenanlage:** Theme-eigene Seiten stehen in `nexus_get_provisioned_pages()`
  (`inc/helpers.php`); Kontakt, Glossar und Service-Seiten haben eigene
  Funktionen in ihrer Datei. Seit 2026-09-26 laufen alle nur noch einmal je
  Deploy (`.nexus-deploy-sha`, Option `nexus_route_pages_stamp`) statt bei jedem
  ungecachten Aufruf. Eine im Editor gelöschte Seite kommt mit dem nächsten Deploy
  zurück, solange sie in der Liste steht. Prüfung: `npm run test:provisioning`.

## Anfragewege und CRM

- Repo-Korrektur vom 2026-09-25 (Live-Nachweis erst nach Deployment): Kontakt,
  Ersteinschätzung, White-Label, Marktcheck und Blog-Abo bestätigen im Browser
  Erfolg nur bei HTTP 2xx und einem JSON-Objekt mit `ok === true`. Ungültige
  Antworten erhalten die Eingaben. `NexusCore.submitJson()` begrenzt einen
  Versuch einschließlich Antwortkörper auf 30 Sekunden; ein Timeout bedeutet
  einen unbestätigten Eingang, keine nachgewiesene Ablehnung. Späte Antworten
  ändern die Oberfläche nicht mehr. Während des Versuchs sind Eingaben und
  Formularnavigation gesperrt; anschließend wieder bedienbar. Keine automatische
  Wiederholung und keine Zusage serverseitiger Einmalverarbeitung.
  Browser- und isolierte Endpoint-Prüfungen laufen in CI; Umfang und Grenzen:
  `scripts/tests/README.md`. Payload, Consent, Quellen, Segmente, Honeypot,
  Rate-Limits und der Versuch Ersteinschätzung bleiben unverändert.
- Öffentliche REST-Endpunkte unter `nexus/v1`, jeweils mit Honeypot und
  IP-Rate-Limit. Die IP liefert `nexus_get_review_request_ip()`: `REMOTE_ADDR`,
  hinter einem internen Proxy die rechteste öffentliche Adresse aus
  `X-Forwarded-For`.
  - `contact-request` (`inc/contact-page.php`): `/kontakt/` und das
    Server-Side-Formular. Bei `type=project` ohne gültigen Fokus erscheint
    zuerst die Themenwahl (Vorhaben); `landingpage` ist ein eigenes Thema,
    ein gültiger Fokus übernimmt die Vorauswahl. Der Agentur-Hinweis ist
    sichtbar, Budget ist optional.
    Produktbezogene Briefingtexte und Submitlabels kommen aus einer gemeinsamen
    PHP-Registry; der Themenwechsel übernimmt sie auch im Browser.
    Anfragetyp `ersteinschaetzung` (Versuch): Website-URL Pflicht, Nachricht
    optional, Betreff-Präfix aus dem Kanon; der Endpoint nimmt ihn auch bei
    ausgeschaltetem Schalter an.
  - `whitelabel-request` (`inc/whitelabel-request.php`): legt einen
    CRM-Kontakt mit Quelle und Segment `whitelabel_request` und eine
    Sales-Chance an.
  - `audit-request` (`inc/review-crm.php`): Marktcheck, CPT
    `nexus_review_request`, Contract `2026-05-26.audit-request.v1`; die
    Qualifizierung (`qualified` oder `nurture`) setzt die Stufe der Sales-Chance.
  - Blog-Abo (`inc/blog-notify.php`) mit Double-Opt-in.
  - `analysis-submit` ist standardmäßig aus (`HU_FEATURE_READINESS_SUBMIT`),
    kein Formular sendet dorthin.
- Reihenfolge bei Kontakt und White-Label: CRM → interne Mail → Bestätigung.
  Ein Fehler 500 kommt nur, wenn CRM und interne Mail beide scheitern.
  Scheitert nur die Mail, erscheint ein Hinweis im Dashboard und in den
  CRM-Ansichten (Option `nexus_lead_notification_failures`, 7 Tage) und eine
  Aktivität im Verlauf.
  Bei Kontakt/SST wird auch eine fehlgeschlagene Bestätigung unterschieden
  protokolliert. Ein angenommener Lead behält HTTP 201; `confirmationSent`
  meldet die Transportannahme, keine nachgewiesene Postfachzustellung.
- CRM: `nexus_contact` (Upsert pro E-Mail), `nexus_opportunity` mit den Stufen
  aus `nexus_get_crm_sales_stages()`, `nexus_crm_activity` als Verlauf. Jede
  Kontakt- und White-Label-Anfrage schreibt eine Aktivität `inbound_inquiry`
  mit Anfragetext und Herkunft, auch bei wiederholten Anfragen. Admin: Nexus
  CRM mit Vertrieb, Kommunikation, Projektanfragen, White-Label-Anfragen und
  Blog-Abos.
  Kontakt-Aktivitäten bewahren zusätzlich LinkedIn, Werbeplattformen,
  Werbebudget, Tracking-Setup und Consent-Tool, wenn angegeben.
- Herkunft: cookiefrei aus der Browser-Session (`NexusCore`): Landing-, Einstiegs-,
  vorherige und Referrer-URL, Kampagnenquelle, Suchbegriff, `utm_medium`,
  `utm_campaign` und die optionale Frage, wie jemand aufmerksam wurde. Die
  Meta-Keys liefert `nexus_get_inquiry_attribution_meta()` in `inc/crm.php`.
- Anfrage-Monitor (`inc/anfrage-monitor.php`, Route `/anfrage-monitor/`,
  `noindex, follow`): aktiv erst mit `HU_MONITOR_TOKEN` in `wp-config.php`;
  ohne Runner (GitHub Actions `anfrage-monitor.yml`, Stufe 1b; läuft nur auf
  `main` und braucht die drei GitHub-Secrets) zeigt die Seite "Noch kein Testlauf".
  Testanfragen umgehen Spam-Guard und Rate-Limit, nicht den Honeypot, und
  erscheinen weder in Pipeline noch Antwortfrist-Wächter noch Anfrage-Eingängen.
- Antwortfrist-Wächter (`inc/crm-sales/watchdog.php`): stündlich am Event
  `nexus_crm_sales_followup_cron`. Sechs Werktagsstunden vor Ablauf der
  zugesagten Antwortzeit geht eine interne Sammelmail raus, wenn es seit Anlage
  weder eine ausgehende Mail über das CRM noch einen Stufenwechsel gab. Pro
  Sales-Chance einmal, nur für Chancen der letzten 14 Tage.
- Mail: `wp_mail` läuft über die Brevo-API (`pre_wp_mail`). Diagnose über
  `/wp-json/nexus/v1/mail-diagnostics` (Admin) und
  `/wp-json/nexus/v1/mail-diagnostics-public` (redigiert, ohne Fehlertext).
- Termine: Cal.com-Links (30 Minuten, White-Label-Fit-Gespräch) als Popup mit
  direktem Link als Rückfall.

## Messung

- Das Theme bindet weder GTM noch GA4 ein. `data-track-*`-Hooks bleiben an
  allen Conversion-Flächen; Skripte schreiben nur dann in `dataLayer`, wenn
  eines existiert. Das Absenden einer Anfrage zählt der Server (`anfrage_gesendet`
  in `inc/inquiry-events.php`, Admin-Seite „Anfrage-Eingänge“, letzte 90 Tage
  je Formular und `utm_source`); `contact.js` und die Produktseite der
  Anfrage-Website senden dafür keine Browser-Ereignisse mehr.
- Branch `feat/akquise-besuche`: `inc/inquiry-events.php` ergänzt gefilterte
  Frontend-GETs mit `utm_source` als `besuch` (leeres Formular), ohne Cookies,
  Browser-Request oder Besucherkennung. Die Admin-Seite zeigt darüber Quelle
  × Kampagne mit Besuchen, Anfragen und deren Verhältnis. Deployment und
  Live-Abnahme stehen aus. Betriebsvoraussetzung: Im Hosting URLs mit
  `utm_source` vom Varnish-/Seitencache ausnehmen und Cache leeren. Die
  Beispiel-URL war am 29.10.2026 vor dieser Änderung ein Cache-HIT; ein
  PHP-Hook allein zählt solche Treffer nicht. Details: `PRIVACY.md`.
- Koko Analytics (Plugin, admin-owned) misst Seitenaufrufe cookielos per
  `fingerprint`. Die Search-Console-Auswertung wechselt mit dem
  Cockpit-Rückbau ins externe Dashboard.
- Öffentliche Besuche setzen keine Cookies und schreiben nichts in
  `localStorage` oder `sessionStorage`; kein Cookie-Banner. Formulare lesen die
  Herkunft erst beim Absenden aus der Formularseite (Adresse, utm-Parameter,
  Referrer). Die Sitzungs-Herkunft über mehrere Seiten ist vorbereitet, aber
  nur mit Einwilligung aktiv (`window.huConsent`). Sticky-CTA und
  „Gefällt mir“ speichern nichts, das WordPress-Emoji-Skript ist im Frontend
  aus. Details: `docs/architecture/PRIVACY.md`.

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

## SEO und Crawler

- Das Theme ist die einzige Quelle für Title, Meta, Canonical, Robots und
  Schema; es gibt kein SEO-Plugin. Resolver in `inc/seo-meta.php`, Schema in
  `inc/org-schema.php`.
- `/robots.txt` und `/llms.txt` sind Theme-Routen. Die `llms.txt` im
  Repo-Root ist ein Abzug der Route (`lint-entity-crawler-signals.php
  --write-llms`), kein zweiter Pflegeort.
- Sitemap: `/wp-sitemap.xml`; ausgeschlossene und `noindex, follow`-Slugs
  zentral in `inc/seo-meta.php` und `inc/helpers.php`. `lastmod` von Seiten,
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

## Barrierefreiheit

- Genau ein `main`-Landmark: Blocksy öffnet `<main id="main">`, Vorlagen
  rendern darin nur `<div>`-Wrapper. Einige Energie-Vorlagen beginnen bei
  `#primary`; der Skip-Link folgt dem Ziel (`hu_get_skip_link_target_id()`).
- Ein Skip-Link pro Seite („Zum Hauptinhalt springen“ aus
  `inc/accessibility-navigation.php`); Blocksys englischer Link wird entfernt.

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


## Solar-Konsolidierung 2026-10-14 (Repository)

Fünf eigenständige Inhaltsrouten entfallen. Ihre Inhalte, Query-Owner und
weiterführenden Links liegen auf drei bestehenden Zielseiten:

| Alte Route | Permanente Zielroute |
|---|---|
| `/kunden-gewinnen-solarteure/` | `/solar-waermepumpen-leadgenerierung/` |
| `/lead-funnel-solar/` | `/solar-waermepumpen-leadgenerierung/#strecke` |
| `/eigene-leadgenerierung-vs-portale/` | `/solar-leads-kaufen-alternative/#vergleich` |
| `/cost-per-lead-photovoltaik/` | `/solar-leads-kosten-studie/#cpo` (seit 2026-12-22 direkt `/solar-leads-kaufen-alternative/#kosten`) |
| `/qualifizierte-pv-anfragen/` | `/solar-leads-kaufen-alternative/#qualitaet` |

`nexus_get_consolidated_solar_redirect_map()` ist die Routingquelle. Der
Redirect greift vor `redirect_canonical`, auch bei alten Templates und
`?page_id=`. Kampagnenparameter bleiben erhalten; WordPress-Routingparameter
werden entfernt. Die Quellseiten werden nicht mehr provisioniert, ihre
Templates sind entfernt und ihre Slugs aus der Sitemap ausgeschlossen.
Die Zielseiten behalten Self-Canonicals und Indexierbarkeit.

Die Hauptseite übernimmt den Aufbau und die Anfragearchitektur in nativen
Vertiefungen. Der Kaufvergleich führt durch Modellwahl, Eigentum, Qualität,
Kosten und Beleggrenzen. Der Kostenbeitrag nutzt den vorhandenen lokalen
CPO-Rechner mit leeren Eingaben; Anbieterpreise und Branchenquoten werden
nicht vorgegeben. Sichtbare FAQ und FAQ-Schema teilen ihre Texte.

Wärmepumpen und Gewerbe-PV behalten eigene Fragen und Beleggrenzen.
Aroundhome, Checkfox, Wattfox, DAA und Leadfluss bleiben erhalten. Eine
gezielte Migration repariert bekannte interne Markdown-Links und den
veralteten Case-Absatz, ohne vollständige Editor-Artikel neu zu seeden.
Die Seed-Version bleibt unverändert. Der Blog stellt WordPress, Tracking
und Conversion vor das Energie-Dossier; die Chronik bleibt chronologisch.

Live-Verifikation und CI gehören zur Abnahme dieses Änderungspakets; dieser
Abschnitt beschreibt bis dahin den Repository-Stand.


## Solar-Konsolidierung 2026-12-22 (Repository)

Entscheidung Haşim vom 22.12.2026: von zwölf Solarseiten bleiben sechs.
Grundlage: Search Console 19.09.–19.12.2026 und OpenSEO-Backlinks vom
22.12.2026. Die sechs gebündelten Routen hatten zusammen 4 Klicks.

| Alte Route | Permanente Zielroute |
|---|---|
| `/b2b-solar-leads/` | `/solar-waermepumpen-leadgenerierung/#gewerbe` |
| `/solar-leads-kosten-studie/` | `/solar-leads-kaufen-alternative/#kosten` |
| `/waermepumpen-leads/` | `/solar-leads-kaufen-alternative/#waermepumpe` |
| `/wattfox-solar-leads-einordnung/` | `/solar-leads-kaufen-alternative/#anbieter` |
| `/daa-photovoltaik-leads-einordnung/` | `/solar-leads-kaufen-alternative/#anbieter` |
| `/leadfluss-pv-leads-einordnung/` | `/solar-leads-kaufen-alternative/#anbieter` |

Bleiben: Hauptseite, Ratgeber `/solar-leads-kaufen-alternative/`,
`/checkfox-solar-waermepumpe-einordnung/`, `/aroundhome-solar-einordnung/`
(einzige redaktionelle Fremdlinks der Domain, URL unverändert),
`/meta-ads-solar-betreuung/` und die Fallstudie.

Die Routingquelle bleibt `nexus_get_consolidated_solar_redirect_map()`; die
Oktober-Ziele zeigen direkt aufs Endziel. Die drei Seiten werden nicht mehr
provisioniert, ihre Templates sind entfernt. Die drei Anbieterbeiträge werden
nicht mehr geseedet und einmalig auf Entwurf gesetzt
(`hu_maybe_retire_solar_provider_posts()`); nichts wird gelöscht. Alle sechs
Slugs stehen in `hu_get_noindex_follow_slugs()` und damit außerhalb der Sitemap.

Search-Console-Ausgangswert 11.01.2027: Gesamtwerte der Website verschieben
sich kaum. Seitenvergleiche gelten nur für die sechs verbleibenden Seiten;
Ausgangswert auf Website-Ebene sichern.

## Server-Side Tracking Kosten · 06.12.2026

Der Theme-Stand legt `/server-side-tracking-kosten/` als WordPress-Entwurf an.
Die redaktionelle Freigabe und Veröffentlichung erfolgen im WordPress-Editor.
Sobald der Beitrag öffentlich ist, verweisen die beiden Tracking-Angebotsseiten
auf den Kostenvergleich. Eine einmalige Migration ersetzt den Abschnitt
„Was die Umsetzung kostet“ im GTM-Leitfaden durch den Verweis auf den Artikel.
Der GTM-Leitfaden bleibt unter seinem bisherigen Pfad erreichbar.

## Artikel-Konsistenz — 30.10.2026

- `/wordpress-wartung-kosten/` bleibt der informationelle Query-Owner.
  Die identische veröffentlichte Dublette `/wordpress-wartung-kosten-2/`
  erhält eine permanente Weiterleitung auf den Owner und steht in der
  zentralen Sitemap-Ausschlussliste. WordPress-Beitrag 15832 wird als
  Entwurf erhalten; Beitrag 15831 bleibt veröffentlicht.
- `/technisches-seo-performance-fundament/`: H1 und Article-Headline
  stammen aus derselben zentralen Identität; die Description folgt dem
  aktuellen Meta-Text. Die Kosten pro Anfrage stammen aus dem Proof-Kanon.
  Der erreichte Wert ist kein Durchschnitt oder isolierter SEO-Effekt.
- `/wordpress-ttfb-google-ads-ladezeit/`: Der Zahlenfall wird anonym
  bezeichnet. Die korrigierten Seed-Metadaten entsprechen der bereits
  überarbeiteten fachlichen Fassung. Keine Seed-Version erhöht, keine
  pauschale Wiederveröffentlichung redaktioneller Artikel.
- Generische SEO-/CWV-Links führen zur eigenen technischen SEO-Leistung;
  der lokale Agenturpfad bleibt bestehen.

Abnahme: `npm run test:permalinks` prüft den Redirect-Vertrag, die
Sitemap-Auswahl und das gerenderte H1/Article-/Proof-Ergebnis zusätzlich zu
den bestehenden Autoren-Permalinktests. Live-Abnahme und Deploymentbeleg
werden im bestehenden Notion-Prüfbericht nachgetragen.

## Blog-Pagination und Kontextlinks — 30.10.2026

- Jede Blog-Folgeseite erhält ihre eigene saubere Canonical-URL.
  `hu_get_blog_archive_canonical_url()` liefert dieselbe Identität für
  Canonical, Open Graph und CollectionPage-/ItemList-Schema. Die erste
  Blogseite bleibt auf `/blog/`; Kampagnenparameter gehören nicht in die
  Identität. WordPress-Pagination, Unterverzeichnis, Index-Permalinks und
  einfache Query-Permalinks werden berücksichtigt.
- Der SEO-Leitartikel verweist beim Thema Kampagnen-Zielseite auf das
  Landingpage-Angebot. Der Relaunch-Artikel verlinkt im Kostenabschnitt den
  Website-Grundumfang. Der Artikel über fehlende Anfragen unterscheidet
  den vollständigen Neuaufbau und die einzelne Angebotsseite mit zwei
  passenden Produktlinks. Bestehende Hauptaktionen bleiben erhalten.
- Die beiden redaktionellen Artikel werden nach dem Deploy per exakter
  WordPress-Textänderung mit ihren Quellenassets abgeglichen. Keine
  Seed-Version wird erhöht; kein bestehender Beitrag wird neu erzeugt.

Abnahme: `npm run test:permalinks` enthält neun Pagination-Fälle mit dem
echten Meta-Renderer und Schema-Erzeuger. Live-Nachweis für Blogseite 1/2,
Parameter und Kontextlinks sowie CI-/Deploymentbelege stehen im bestehenden
Notion-Prüfbericht. Hier wird der Repository-Vertrag beschrieben, keine
Ranking- oder Anfragewirkung behauptet. HTML-Guide: `html`, Abschnitt 1.
