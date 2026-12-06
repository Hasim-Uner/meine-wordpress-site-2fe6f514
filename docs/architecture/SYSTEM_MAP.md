# System Map

Stand: 2026-10-21. Diese Karte beschreibt Systemgrenzen und Abhängigkeiten nach dem Repo-Inhalt; das Routen- und Laufzeitverhalten steht in `LIVE_STATUS.md`.

## Hauptsysteme

| System | Zweck | Repo-Orte | Externe Abhaengigkeiten | Status |
| --- | --- | --- | --- | --- |
| Website | deploybarer WordPress-Theme-Code | `blocksy-child/`, `.github/workflows/ci.yml`, `.github/workflows/deploy.yml`, `docs/architecture/DEPLOYMENT.md` | WordPress, Blocksy Parent Theme, SCF | live |
| KI-Chat-Assistent | Beratung aus Website-Inhalt und Kanon, Übergabe qualifizierter Anfragen; Admin-Streaming-Test | `blocksy-child/inc/chat-assistant/`, `assets/js/chat-assistant.js`, `assets/css/chat-assistant.css`, `docs/architecture/CHAT_ASSISTANT.md` | AWS Bedrock Frankfurt/EU-Profil; Wissensdatei aus llms.txt-Routen per Loopback; Übergabe ins Nexus CRM (`chat_handover`), interne Mail über Brevo, `anfrage_gesendet` mit Formular `chat` | standardmäßig `off`; `preview` nur eingeloggte Admins, `live` alle Besucher; keine Netzanfrage vor dem ersten Klick |
| Cal.com-Buchungen | Buchung, Verschiebung und Absage aus Cal.com ins CRM, mit Quelle (KI-Assistent oder Seite) | `blocksy-child/inc/calcom-webhook.php`, `assets/js/cal-embed.js` (Metadata `quelle`, `seite`), Werkzeuge → Cal.com-Buchungen | Cal.com (USA); Google Kalender für Verfügbarkeit und Termine, Google Meet bei entsprechender Auswahl; Cal.com-Webhook mit HMAC-SHA256 (`x-cal-signature-256`); Nexus CRM (`calendar_booking`), interne Mail über Brevo, `anfrage_gesendet` mit Formular `termin` | Embed erst beim abgeschlossenen Klick; Route nur mit Geheimnis registriert (Admin-Einstellung oder `HU_CALCOM_WEBHOOK_SECRET`); Webhook in Cal.com manuell anzulegen; Vertragsnachweise extern zu prüfen |
| Anfrage-Monitor | Wöchentlicher Echtweg-Test (montags) des Kontaktformulars mit öffentlicher Ampel; Beleg für das Wartungsangebot | `blocksy-child/inc/anfrage-monitor.php`, `page-anfrage-monitor.php`, `assets/css/anfrage-monitor.css`, Marker in `inc/contact-page.php`, `inc/crm.php`, `inc/crm-sales/sync.php`, `inc/inquiry-events.php`; Runner `scripts/monitor/anfrage_monitor.py`, `.github/workflows/anfrage-monitor.yml`; Briefing `docs/briefings/anfrage-monitor/` | Runner GitHub Actions (montags, nur `main`): Browser-Testanfrage mit `monitor_token`/`monitor_run_id`, Postfachprüfung per IMAP (Infomaniak, nur Betreffzeilen, lesend), Meldung an `POST /nexus/v1/monitor/result` mit Bearer; GitHub-Secrets `HU_MONITOR_TOKEN`, `MONITOR_IMAP_USER`, `MONITOR_IMAP_PASSWORD`; `GET /nexus/v1/monitor/status` öffentlich | aus ohne `HU_MONITOR_TOKEN` (wp-config, ≥ 32 Zeichen); Testanfragen archiviert, nie Verkaufschance, Ereignis `monitor_test` statt `anfrage_gesendet` |
| Crawl- und KI-Signale | textbasierte Discovery- und Crawl-Signale für Search- und KI-Crawler; `llms.txt` ist der kompakte Routen- und Positionierungsindex fuer Agenten | `blocksy-child/inc/robots-txt.php`, `blocksy-child/inc/llms-txt.php`, `llms.txt` | Search-/KI-Crawler, native WordPress-Sitemap | repo-seitig live |
| Website-Kalkulation für Browser-Agenten | WebMCP-Werkzeug `calculate_website_quote` für unverbindlichen Preis, Produktionszeit und Anfragelink | `blocksy-child/assets/js/anfrage-website.js`, `blocksy-child/inc/canon/pricing-canon.php` | experimentelles `document.modelContext`; PHP-gerenderte Preisregeln; bestehende Kontaktstrecke | im Repo implementiert; Livegang ausstehend; rein lokale Berechnung, keine Speicherung oder Anfrageübermittlung |
| Growth-Audit-Legacypfad | keine eigene UI mehr; geschützte Audit-Einstiege führen per 301 zum Marktcheck, alte Tools liefern 410 | `blocksy-child/inc/system-diagnose-page.php`, `blocksy-child/inc/helpers.php`, `docs/systems/audit-funnel.md` | WordPress | öffentlich retired; nur Redirect-/Kompatibilitätsvertrag |
| Nexus CRM & Blog Notify | gemeinsames CRM für Projekt-, White-Label- und Marktcheck-Anfragen mit Sales-Pipeline, Aktivitätsverlauf, Herkunft und Antwortfrist-Wächter, plus DOI- und Artikel-Mail-Logik | `blocksy-child/inc/crm.php`, `blocksy-child/inc/crm-sales/`, `blocksy-child/inc/contact-page.php`, `blocksy-child/inc/whitelabel-request.php`, `blocksy-child/inc/review-crm.php`, `blocksy-child/inc/blog-notify.php`, `docs/systems/nexus-crm-sales.md`, `docs/systems/blog-notify.md` | WordPress CPT/Meta, WordPress REST, wp_mail, Brevo, WP-Cron | repo-seitig live; `analysis-submit` (`inc/analysis-intake.php`) standardmäßig abgeschaltet |
| SEO Cockpit | operatives SEO-/Revenue-Dashboard mit First-Party-Performance, CRM-Attribution, externer Market Intelligence, strategischer Wettbewerber-Ebene, Market-CSV und gemeinsamer Content-Decision-Layer | `blocksy-child/inc/seo-cockpit/`, `blocksy-child/assets/css/seo-cockpit-admin.css`, `blocksy-child/assets/css/seo-cockpit-content-decisions.css`, `docs/systems/seo-cockpit.md`, `docs/systems/seo-cockpit-market-intelligence.md`, `docs/systems/seo-cockpit-content-intelligence.md` | Google Search Console API, optional Koko Analytics, Nexus CRM / Audit-CRM, optional DataForSEO, Research-Provider | repo-seitig implementiert; Content-Chancen vereint direkte Market- und Research-Signale aus bestehenden Snapshots/lokalen Daten; automatische SERP-Konkurrenz und strategische Vergleichsgruppe bleiben getrennt; Market CSV ist read-only; strategische Domain-Metriken und Live-SERPs nur manuell |
| Messung | `data-track-*`-Hooks, cookiefreie Anfrage-Herkunft im CRM, SEO-/Schema-Layer | `blocksy-child/assets/js/nexus-core.js`, `blocksy-child/inc/crm.php`, `blocksy-child/inc/seo-meta.php`, `blocksy-child/inc/org-schema.php`, Templates mit `data-track-*` | Koko Analytics (Plugin), Google Search Console | live; kein GTM, GA4 oder Pixel auf dieser Website |
| CTA- und Leadflow | CTA-Hierarchie vom ersten Besuch bis zur Diagnose, Folgeeinordnung und Qualifizierung | `blocksy-child/inc/shortcodes.php`, `blocksy-child/template-parts/footer-cta.php`, `blocksy-child/template-parts/trust-section.php`, Service-Templates | WordPress-Editor, Audit-Funnel, Cal.com, CRM | live |
| Technisches SEO für WordPress | Befund, vereinbarte Korrektur und technische Abnahme als eigener Leistungseinstieg | `blocksy-child/page-technisches-seo-wordpress.php`, `blocksy-child/assets/css/technisches-seo.css`, `blocksy-child/page-seo-cornerstone.php`, `blocksy-child/inc/commercial-routing.php`, `blocksy-child/inc/helpers.php`, `blocksy-child/inc/contact-page.php`, `blocksy-child/inc/seo-meta.php`, `blocksy-child/inc/org-schema.php` | native Seiten-Provisionierung, bestehender Kontakt-/CRM-Vertrag mit SEO-Fokus | Paket 4: Repo-Stand, Live-Abnahme ausstehend |
| WordPress-Übernahme | vorhandenen Check und anschließende Weiterentwicklung als eigenen Einstieg erklären | `blocksy-child/page-wordpress-website-uebernehmen.php`, `blocksy-child/assets/css/wordpress-uebernahme.css`, `blocksy-child/inc/canon/pricing-canon.php`, `blocksy-child/inc/helpers.php`, `blocksy-child/inc/commercial-routing.php`, `blocksy-child/inc/contact-page.php`, `blocksy-child/inc/seo-meta.php`, `blocksy-child/inc/org-schema.php` | Referenzkanon, native Seiten-Provisionierung, bestehender Kontakt-REST-Endpunkt, CRM und Mails | Paket 3: Repo-Stand, Live-Abnahme ausstehend |
| Public Proof Layer | zentraler öffentlicher Proof- und Vokabular-Layer für kaufnahe Seiten, neue Referenzübersicht aus vorhandenem Projektkanon | `blocksy-child/inc/canon/reference-canon.php`, `blocksy-child/page-referenzen.php`, `blocksy-child/inc/helpers.php`, `blocksy-child/inc/shortcodes.php`, `blocksy-child/front-page.php`, `blocksy-child/page-wordpress-agentur.php`, `blocksy-child/page-kontakt.php`, `blocksy-child/inc/contact-page.php` | WordPress-Editor, öffentliche Cases und Profile | live |
| Content- und SEO-System | Blog, Kategorie-Archive, Cornerstone-Content, Glossar-Registry und interne Verlinkung | `blocksy-child/home.php`, `blocksy-child/category.php`, `blocksy-child/single.php`, `blocksy-child/template-parts/post-title-visual.php`, `blocksy-child/page-seo-cornerstone.php`, `blocksy-child/inc/glossary/`, `blocksy-child/inc/blog-provider-posts.php`, `content/blog-drafts/` | WordPress-Editor, einmalige Theme-Seeds | live plus Ausbau |
| Client Portal | Kunden-Cockpit mit Login, Upload und optionalen Nutzer-Metadaten für Ressourcen, KPI und Roadmap | `blocksy-child/template-portal.php`, `blocksy-child/inc/client-portal.php`, `blocksy-child/inc/snippets.php` | WordPress-User-System, User Meta, Media Library | live; keine Mock-Daten mehr, Empty-State ohne gepflegtes `nexus_client_portal`; Pflege im Benutzerprofil |
| Marktcheck / System-Diagnose-Legacy | aktiver B2B-System-Intake auf der Solar-Landingpage; frühere System-Diagnose-Route bleibt als Redirect erhalten | `blocksy-child/page-solar-waermepumpen-leadgenerierung.php`, `blocksy-child/assets/js/solar-leadgenerierung-solara.js`, `blocksy-child/assets/js/solar-marketcheck-compact.js`, `blocksy-child/inc/system-diagnose-page.php`, `blocksy-child/inc/review-crm.php` | WordPress, Audit-CRM, Brevo/wp_mail, Cal.com | System-Intake aktiv über `/wp-json/nexus/v1/audit-request` mit Contract `2026-05-26.audit-request.v1`, Trace-ID und strukturierten Fehlern; `/system-diagnose/`, `/readiness-diagnose/` und `/anfrage/` als Legacy-Redirects |
| Agenten- und Skill-System | Kontext, Guardrails und wiederholbare Skills; konkrete public Routes werden an `llms.txt` delegiert | `AGENTS.md`, `agents/skills/`, `llms.txt` | keine direkte Laufzeitabhaengigkeit | aktiv verdichtet |

## Website

Die Website ist aktuell der stabilste Teil des Repos. `blocksy-child/` ist der deploybare Kern. Lokal und in CI wählt `scripts/check.py` die Prüfungen anhand der geänderten Dateien. `.toolchain.json` legt die CLI-Versionen für lokale Prüfungen, CI und den Deploy-Build fest; `scripts/toolchain.py` richtet sie projektlokal ein und prüft die Umgebung vor dem Testlauf (siehe `docs/development/TOOLCHAIN.md`). Der automatische Live-Deploy folgt nur einer erfolgreichen vollständigen Prüfung auf `main`; reine Dokumentations- und Skill-Änderungen lösen keinen Deploy aus. Unbekannte Pfade werden vollständig geprüft.

Wichtige Merkmale:

- `functions.php` laedt die Module aus `inc/` zentral.
- Der Asset-Katalog enthält kein Workflow-Angebot mehr. Der Versions-Sync
  entfernt dessen themeverwalteten Altbeitrag aus der Veröffentlichung;
  Formular- und CRM-Verträge bleiben unverändert.
- `inc/enqueue.php` ist der Asset-Hub fuer CSS und JS pro Seitentyp.
- `inc/robots-txt.php` und `inc/llms-txt.php` liefern textbasierte Crawl- und Zitat-Signale für Search- und KI-Crawler direkt aus dem Theme.
- Ein Teil der Seiten ist editor-getrieben und nutzt `the_content()`.
- Ein anderer Teil ist hart codiert und traegt Business-Logik direkt im Template.
- Die kanonische Kontaktseite `/kontakt/` rendert im Frontend jetzt immer das versionierte Theme-Template statt editorgetriebener Altinhalte.
- Die ehemalige Asset-Struktur ist repo-seitig vollständig eingestellt (2026-10-03; Livegang ausstehend). `inc/legacy-system-retirement.php` entfernt nach erfolgreichem Glossar-Sync Inhalte, ACF/SCF-Definitionen, alte Menüs, Rolle und Capability. Zugeordnete Begriffe führen direkt ins Glossar, entfernte Pakete ohne Ersatz liefern 410. Die unabhängigen GA4-/Performance-Routen leben in `inc/service-cluster-pages.php`.
- Die Homepage-Shortcodes liefern jetzt einen versionierten Public-Proof-Layer aus konservativen Leistungsmetriken, GitHub-Transparenz und audit-first Folgelogik statt Pilotangebot.

Kritische Dateien:

- `blocksy-child/functions.php`
- `blocksy-child/inc/robots-txt.php`
- `blocksy-child/inc/llms-txt.php`
- `blocksy-child/inc/enqueue.php`
- `blocksy-child/inc/seo-meta.php`
- `blocksy-child/inc/org-schema.php`

### Homepage-Verträge (2026-09-13)

- `/` ist Marke und Freelancer-Money-Page. `hu_get_commercial_route_map()`
  liefert für `home` und `freelancer` dieselbe URL. Spezialfunnel bleiben getrennt.
- `inc/helpers.php` leitet den früheren Freelancer-Pfad und alte Seiten-ID-/
  Template-Einstiege mit 301 nach `/` um; Routingparameter werden entfernt,
  Kampagnenparameter erhalten. `inc/seo-meta.php` schließt den alten Slug aus
  der Sitemap aus. Bestehende WordPress-Daten werden nicht gelöscht.
- Homepage-WebPage und Freelancer-Service verwenden `/`, `/#webpage` und
  `/#service`. Titel und Beschreibung kommen aus den zentralen Homepage-Helpers.
- Inhalte sind template-owned. Editor-FAQ-Caches bleiben ausgeschlossen.
- Fünf Angebotslinks nutzen den vorhandenen Kontaktablauf mit passendem Typ und `focus`.
- Finale Fassung (Repo 2026-10-02, Livegang offen): Der Ersteinschätzungs-Schalter
  steuert Kopf, Hero, Fall, Preisabschluss und Seitenabschluss. Die Kopf-Tür
  liegt zentral in `inc/funnel-doors.php`; dieselbe Datei unterdrückt nur auf
  der Homepage das Fußregister. Globale Kopf-/Fuß-Templates bleiben unverändert.
- Herkunft und Besuchsprotokoll bleiben ausschließlich im Browser; E3-Zahlen
  und der erreichte Projektmonat kommen aus `inc/canon/e3-proof-canon.php`.
  Details: `CONVERSION_ROUTING.md` und `../decisions/homepage-freelancer-konsolidierung.md`.

### Konsolidierter Solar-Bereich (2026-10-14, Repository)

- Fünf wiederholende Fachseiten gehen in Hauptangebot, Kaufvergleich und
  Kostenleitfaden auf. `inc/helpers.php` hält die direkten 301-Ziele,
  einschließlich früherer Template- und Seiten-ID-Einstiege.
- Die Kostenroute verwendet den bestehenden lokalen CPO-Rechner aus
  `inc/cpo-calculator.php` und dessen CSS/JS mit leeren Eingaben. Der Rechner
  überträgt oder speichert keine Werte; Fallmetriken bleiben getrennte Belege.
- `inc/seo-subpage-cluster-links.php` liefert vier aktive Fachrouten und
  repariert gespeicherte interne hrefs einmalig. `inc/blog-provider-posts.php`
  repariert bekannte Markdown-Links und veraltete Fallbezüge gezielt, ohne
  komplette Editor-Beiträge neu zu veröffentlichen.
- Der Blog führt zuerst zu WordPress, Tracking und Conversion; Energie bleibt
  als viertes Dossier erreichbar. Details und Datenbasis stehen in
  `../decisions/solar-cluster-konsolidierung-2026-10-14.md`.

## Crawl- und KI-Signale

Die Website stellt repo-seitig drei komplementäre Discovery-Flächen bereit:

- `/robots.txt` für generelle Crawl-Regeln inklusive expliziter KI-User-Agents
- `/llms.txt` für kompakte Entity-, Angebots- und URL-Signale in Markdown-Form
- `/wp-sitemap.xml` als native XML-Sitemap für kanonische URL-Discovery

Systemische Rolle:

- Search- und KI-Crawler bekommen eine saubere text/plain-Crawl-Oberfläche ohne Editor-Abhängigkeit.
- `llms.txt` verweist bewusst auf Money-Pages, Proof-Routen und Kontaktpfade statt auf eine lose URL-Liste.
- Die native Sitemap bleibt die kanonische URL-Quelle; `robots.txt` und `llms.txt` sind zusaetzliche Signale, kein Ersatz.

## Marktcheck / System-Diagnose-Legacy

- Aktive Route: `/solar-waermepumpen-leadgenerierung/#marktcheck`
- Legacy: `/system-diagnose/`, `/readiness-diagnose/` und `/anfrage/` leiten per 301 weiter
- Contract: aktiver REST-Contract `2026-05-26.audit-request.v1`
- Status: B2B-System-Intake im Marktcheck-Abschnitt der Solar-Landingpage, sichtbar in zwei Schritten (`HU_MARKETCHECK_VISIBLE_STEPS`), intern fünf Datengruppen (`HU_MARKETCHECK_STEPS`); vier tatsächliche Fit-Signale (`solution_focus`, `business_fit`, `sales_team_size`, `project_timing`) führen zu den geschäftlichen Kontaktdaten. CPL, Anfragevolumen oder Engpass werden nicht aus anderen Antworten abgeleitet; die Firmen-PLZ bleibt Pflicht für die regionale Einordnung. Die frühere Audit-/Instant-Results-UI ist aus der Runtime entfernt
- WordPress REST: `/wp-json/nexus/v1/audit-request`; Antworten tragen `contractVersion`, `traceId` sowie `X-Nexus-Contract-Version`/`X-Nexus-Trace-Id`
- Energie-Einstieg auf der Money Page: der Marktcheck ist das einzige eingebettete Intake und kostet 99 € netto. Die früheren eingebetteten Formulare `#analyse` und `#sofortkontakt` sind entfernt; `solar-order-forms.js` wird auf dieser Route nicht mehr geladen. Sofortkontakt bleibt als eigenes Backend-/Produkt-Variant erhalten und wird für eine separate Kontaktstrecke weiterverwendet.
- CRM: `nexus_review_request`, Audit-Typ `B2B-System-Intake`; Legacy-Energy-Intakes bleiben als `Marktcheck` rückwärtskompatibel
- Mail: interne Admin-Benachrichtigung und Lead-Bestätigung über zentrale Brevo-/`wp_mail`-Schicht
- Default-Fragepfad: Leistungsfokus, wirtschaftlicher Projekt-Fit, Vertriebsverantwortung, Umsetzungshorizont, Firma, Name, Position, geschäftliche E-Mail und Firmen-PLZ; keine personenbezogenen Endkundendaten

## Growth-Audit-Legacypfad

Der Growth Audit und die frühere System-Diagnose-Seite sind nicht mehr der Primär-CTA des Systems und dürfen nicht als Hauptfunnel zurückkehren. Geschützte Legacy-Einstiege mit wahrscheinlicher externer Nutzung leiten auf den Marktcheck; interne Tool-, ROI- und Service-Altlasten liefern 410 statt als Redirect-Netz weiterzulaufen. Die ehemaligen Asset-/Dashboard-Pfade sind vollständig entfernt und liefern direkte 301 oder 410.

Aktuelle Logik:

1. Kalter Solar-/SHK-Traffic führt primär zu `/solar-waermepumpen-leadgenerierung/#marktcheck`.
2. `/system-diagnose/`, `/readiness-diagnose/`, `/anfrage/`, `/growth-audit/`, alte Audit-Aliasse und `/wordpress-tech-audit/` leiten per 301 auf den Marktcheck; `/kostenlose-tools/`, `/tools/`, `/website-performance-analyse/`, `/roi-rechner/` und alte Service-Slugs liefern 410.
3. Die frühere Audit-/Instant-Results-UI ist aus der Runtime entfernt; verbleibende Deep-Dive-/Result-Artefakte werden separat als historische 3B-Reste bewertet.
4. Die Branchen-Landingpage für Solar-/Wärmepumpen-Anbieter führt ihre großen CTA-Flächen zum eigenen `#marktcheck` im Hero.

## Nexus CRM und Blog Notify

Das Repo enthält ein gemeinsames CRM-Modell für:

- Marktcheck-Anfragen (`audit-request`, Datensatz `nexus_review_request`)
- Projekt- und Kontaktanfragen (`contact-request`)
- White-Label-Anfragen (`whitelabel-request`, Quelle und Segment `whitelabel_request`)
- Blog-Abos

Vertriebsrelevante Kontakte bekommen eine Sales-Chance (`nexus_opportunity`) mit
Aktivitätsverlauf (`nexus_crm_activity`); Details in `docs/systems/nexus-crm-sales.md`.

Architektur:

- Die aktiven Submit-Controller für Kontakt, White-Label, Marktcheck und Blog-Abo
  nutzen den bereits geladenen `NexusCore`: `submitJson()` prüft das
  Antwortformat und begrenzt die Wartezeit, `lockForm()` erhält die gesendeten
  Werte während des Versuchs. Die Controller verlangen HTTP 2xx und
  `ok === true`, bevor sie Erfolg anzeigen oder zurücksetzen. REST-Payloads und
  serverseitige Annahmeregeln ändern sich dadurch nicht.
- `nexus_review_request` bleibt der spezialisierte Datensatz fuer Audit-Intake
- `nexus_contact` ist der gemeinsame Kontakt-Datensatz fuer kontaktnahe Folgeanliegen und Blog-Abos
- `contact.js` erlaubt gescopten Landingpages opt-in-spezifische Formularcopy und DOM-nahe Fehlerreihenfolge ueber `data-contact-submit-label`, `data-contact-message-placeholder` und `data-contact-dom-error-order`; Payload-Felder und REST-Endpunkt bleiben unveraendert
- Der zentrale Kontaktablauf rendert die Produktbriefings aus
  `nexus_get_contact_project_focus_copy()` in `data-contact-focus-copy`.
  PHP und `contact.js` verwenden so dieselben Fragen und Submitlabels;
  native Spezialformulare ohne diesen Marker behalten ihre eigenen Texte.
- Kontakt-Aktivitäten enthalten auch die optionalen Tracking-/Werbeangaben
  und LinkedIn-URL. Ein späterer Upsert ändert den aktuellen Kontakt, bewahrt
  aber den Kontext jeder Anfrage im Verlauf.
- `contact-request` prüft zusätzlich die Annahme der Bestätigungsmail.
  `confirmationSent` ergänzt die Erfolgsantwort kompatibel; ein Mailfehler
  macht einen angenommenen Lead nicht zum Fehler und wird privat protokolliert.
- das Admin-Menue heisst jetzt `Nexus CRM`
- Audit-, Kontakt- und White-Label-Anfragen speichern Formular-Landingpage, ersten internen Einstieg, vorherige interne Seite, Referrer und Kampagnenangaben; Kontakt und White-Label zusätzlich die optionale Angabe, wie jemand aufmerksam wurde
- Blog-Abos arbeiten mit eigenem DOI- und Abmelde-Flow ueber `/neue-artikel-per-email/`
- Artikel-Benachrichtigungen werden in V1 manuell pro Beitrag angestossen und dann in kleinen Batches versendet

## Messung

Diese Website misst bewusst schlank und ohne Cookie-Banner.

Im Repo:

- `data-track-*`-Attribute auf CTAs und Content-Bausteinen; auf der Solar-Money-Page liest `assets/js/solar-events.js` sie für anonyme Tageszähler über `inc/solar-events.php` (`POST nexus/v1/solar-events`), unabhängig von Koko und CRM; auf `/kontakt/` zählt `assets/js/contact-events.js` über denselben Endpunkt die Formularschritte, gemeldet von `contact.js` per `nexus:contact-form` (Vokabular in `nexus_counter_event_rules()`, Details in `PRIVACY.md`); `GET` ist nur für Administratoren verfügbar
- Formularereignisse der drei Solar-Türen übertragen nur Ereignis/Tür/Seitenpfad/UTC-Tag; keine Formularwerte, Referrer, Browser-Speicherung oder Identifikatoren. Andere vorhandene Skripte schreiben nur dann in `dataLayer`, wenn eines existiert
- serverseitiges Anfrage-Protokoll `anfrage_gesendet` (`inc/inquiry-events.php`, Tabelle `hu_inquiry_events`): je erfolgreich verarbeiteter Anfrage eine Zeile mit Formular, Seitenpfad, utm_source, utm_campaign, Zeitpunkt; aufgerufen von `contact-request`, `whitelabel-request` und `audit-request`; keine IP, keine Personendaten; Admin-Seite „Anfrage-Eingänge“. Der Marker `form_origin=sst` im Formular von `/server-side-tracking-b2b/` trennt es vom Kontaktformular. Zusätzlich schreibt `template_redirect` gefilterte Kampagnen-GETs als `besuch` mit leerem Formular; keine Browser-Requests oder Kennungen, kein Aufruf des Anfrage-Monitors. Auswertung nach Quelle × Kampagne oberhalb der Formularübersicht. Abhängigkeit: Der Host-/Varnish-Cache muss URLs mit `utm_source` bis PHP durchlassen; `DONOTCACHEPAGE` und No-Cache-Header wirken erst ab WordPress.
- cookiefreie Anfrage-Herkunft aus der Browser-Session, gespeichert am CRM-Kontakt (`nexus_get_inquiry_attribution_meta()` in `inc/crm.php`)
- noindex- und SEO-Meta-Logik; Schema-Ausgabe für Organisation, Services und Profile; editorgetriebenes FAQPage-Schema wird per `save_post` gecacht und im Frontend nur gelesen

Außerhalb des Repos:

- Koko Analytics als Plugin (admin-owned) für Seitenaufrufe
- Google Search Console, angebunden über das SEO-Cockpit
- DataForSEO optional als Admin-/Background-Datenquelle für Suchmarkt und Wettbewerb

GTM, sGTM, GA4, Consent Mode und Meta CAPI sind Leistungen für Kunden, keine Abhängigkeiten dieser Website.

## SEO Cockpit

Neu im Repo:

- eigener Admin-Bereich `SEO Cockpit`
- kompaktes Snapshot-Widget im WordPress-Dashboard
- Search-Console-Anbindung per OAuth-Flow direkt im Theme
- gecachte Kernmetriken fuer Klicks, Impressionen, CTR, Position, Top Pages und Top Queries
- automatischer Snapshot-Refresh per WP-Cron
- optionale Koko-Erkennung als lokaler Traffic-Layer fuer spaetere Zusammenfuehrung
- Audit-Lead-Layer aus `nexus_review_request` mit dem gemeinsamen Statusvertrag `qualified|nurture`, qualifizierter Anzahl, Source-Mix und intern attribuierten Seiten für neue Leads
- Market-Intelligence-Layer aus DataForSEO Labs mit eigenem Snapshot, Kostenledger, Wettbewerbern und manueller Organic-/Maps-Live-Watchlist

Systemische Rolle:

- Search Console liefert die externe SEO-Sicht
- Koko liefert optional die lokale Seiten- und Traffic-Sicht
- das Audit-CRM liefert zusätzlich Lead-Signale, qualifizierte Anfragen und interne Attributionsdaten; der sessionbasierte Frontend-Helper übernimmt `utm_source`/`utm_term` als Quelle bzw. Suchbegriff, erkennt Google-/Meta-Klickparameter nur als Quellensignal und speichert keine rohe Klick-ID
- DataForSEO liefert optional den externen Suchmarkt; seine Schätzwerte werden nicht als GSC- oder CRM-Messwerte ausgegeben
- WordPress bleibt der Ort, an dem diese Perspektiven in einem operativen Cockpit zusammenlaufen
- Der CSV-Vertrag exportiert Query×URL- und Page-Total-Zeilen getrennt, vereinigt aktuelle und vorherige Perioden und kennzeichnet vollständig verschwundene Rankings explizit für Gap-/Drift-Auswertungen

## CTA- und Leadflow

Die CTA-Hierarchie ist klar und sollte nicht verwischt werden.

- Primärer CTA für kalten Solar-/SHK-Traffic: `Marktcheck`
- Retired Warm-intent Intake: `/anfrage/` leitet auf `/solar-waermepumpen-leadgenerierung/#marktcheck`
- Proof-Pfad: `/case-study-solar-leadgenerierung/` (`/ergebnisse/` seit 2026-09-25 per 301 dorthin)
- Kein separater öffentlicher Tiefendiagnose-Schritt im Hauptfunnel
- Umsetzungsnahe Kontaktwege: `Umsetzung / Optimierung`, `Laufende Weiterentwicklung`
- Partner-/Agentur-Einstieg auf der Whitelabel-Seite: `Whitelabel-Fit-Gespraech`
- Kein oeffentlicher 360-/Blueprint-CTA mehr im Erstkontakt
- Eskalations-CTA: `Cal.com`-Strategiecall
- Default-URL für direkte Gesprächsbuchung in Audit- und Kontakt-Kontexten: `https://cal.com/hasim-uener/30min?overlayCalendar=true`
- Partner-/Agentur-URL fuer direkte Gespraechsbuchung auf der Whitelabel-Seite: `https://cal.com/hasim-uener/whitelabel-fit-gesprach?overlayCalendar=true`
- Direkte Gespraechsbuchung wird repo-seitig als progressive Enhancement umgesetzt: Modal bei aktivem JS, normaler Link als Fallback, auch bei mehreren Cal.com-Event-Typen.
- Utility-CTA: Kunden-Portal fuer Bestandskunden

Wichtige Repopunkte:

- `blocksy-child/template-parts/footer-cta.php`
- `blocksy-child/template-parts/trust-section.php`
- `blocksy-child/inc/shortcodes.php`
- `blocksy-child/page-kontakt.php`
- `blocksy-child/inc/contact-page.php`
- Service- und Hub-Templates mit Audit-CTA

## Content- und SEO-System

Das Content-System ist auf Pillar- und Cluster-Logik aufgebaut.

Bausteine:

- `home.php`: reduziertes Editorial-Blogarchiv mit echten Kategorie-Links, bildloser Artikelliste, CollectionPage-/ItemList-Schema und Marktcheck-Führung
- `category.php`: bildloses Archiv der vier Dossiers (`leadgenerierung`, `wordpress-performance`, `tracking`, `cro`) mit Kategorienavigation, zentralen SEO-Fallbacks, thematischen Vertiefungslinks und CollectionPage-/ItemList-Schema; Marktcheck-Führung nur im Dossier `leadgenerierung`, sonst Projektanfrage
- `single.php` → `template-parts/single-reader.php`: Artikel mit reduziertem Editorial-Hero, dossierabhängiger Kontextbrücke, TOC, strukturierter Next-Step-Zone, thematischem Related Content und Footer-CTA; die Provider-Entscheide für Checkfox und Aroundhome ersetzen den Editor-Inhalt slug-spezifisch durch repo-eigene Templates und Assets
- `template-parts/post-title-visual.php`: generierte Titelgrafik als Fallback für Beiträge ohne Featured Image
- `page-seo-cornerstone.php`: Cornerstone-Template mit starkem Entscheider-Fokus
- `inc/glossary/`: zentrale Definitionen und Alias-Ziele, begrenzte Artikel-Verlinkung und gezielte Template-/Editor-Verknüpfungen; `assets/css/glossary-links.css` und `assets/js/glossary-links.js` übernehmen den gemeinsamen Hover-/Fokus-Baustein, ohne Dictionary-Download oder neue Datenhaltung
- `content/blog-drafts/`: Rohfassungen ausserhalb von WordPress; Lead-Anbieter-Markteinordnungen werden zusätzlich einmalig über `blocksy-child/inc/blog-provider-posts.php` in WordPress veröffentlicht.

Risiko:

- Content liegt teils im Repo, teils im WordPress-Editor.
- Ohne saubere Statuspflege kann die Source of Truth unscharf werden.

## Systemabhaengigkeiten

- Website -> CTA-Layer -> Marktcheck -> Fitentscheidung -> Umsetzung / CRM / Sales
- Website -> Anfrage-Formulare -> WordPress REST -> CRM mit Herkunft -> Sales-Pipeline / Antwortfrist-Wächter
- Website -> `data-track-*` / Koko Analytics / Search Console -> SEO-Cockpit
- DataForSEO -> Market-Intelligence-Snapshot -> Join mit GSC / CRM -> SEO-Cockpit-Priorisierung
- Blog / SEO -> interne Verlinkung -> Service-Seiten / Audit -> Leadflow
- WordPress-Editor -> Theme-Struktur -> Live-Seiten
- `npm run check` / GitHub Actions CI → gemeinsame Prüfauswahl (`scripts/check.py`) → bei Runtime-Änderungen Build-Paket aus `blocksy-child/` → erfolgreicher main-Lauf → GitHub Actions Deploy → Live-Theme
- GitHub Actions Deploy → GitHub-API (PR des Commits, Check-Runs seines Heads; `scripts/stamp-deploy-proof.py`, Rechte `checks: read`) → `.nexus-deploy-proof.json` neben `.nexus-deploy-sha` im Theme → `nexus_get_deploy_proof()` → Prüfstand der Startseite. Fällt die API aus, fehlt nur die Datei; der Deploy läuft weiter.

## Kritische Abhaengigkeiten

- WordPress Block-Editor fuer editorgetriebene Seiten ausserhalb des Audit-Shells
- SCF (Secure Custom Fields) fuer SEO- und Content-Fallbacks. ACF ist
  deinstalliert; SCF ist dessen WordPress.org-Fork, daher bleiben die `acf_*`-API
  (`acf/init`, `acf_add_local_field_group()`) und der Dateiname `inc/acf.php`
  unveraendert gueltig.
- Theme-eigener SEO-Layer (seo-meta.php) für Title, Description, OG, Canonical und Robots
- Native WordPress-Sitemap (/wp-sitemap.xml)
- Theme-eigene Crawl-Signale für `/robots.txt` und `/llms.txt`
- Brevo-API für Transaktionsmails (über `wp_mail`, Zugangsdaten außerhalb des Repos)
- WP-Cron für Follow-ups, Antwortfrist-Wächter, SEO-Cockpit-Snapshots und den optionalen wöchentlichen DataForSEO-Labs-Refresh; wegen des Seiten-Caches sollte ein Server-Cron `wp-cron.php` aufrufen
- Cal.com fuer direkte Gespraechsbuchung
- SSH-Deploy auf Basis des gebauten `blocksy-child/`-Pakets

## Groesste Risiken

- Kaufnahe Inhalte liegen weiter teils im Repo und teils im WordPress-Editor; Titel, Excerpts, Karten und manuell kuratierte Related-Module koennen die neue Proof- und Tonalitaetslogik unterlaufen, wenn sie nicht separat gepflegt werden.
- WP-Cron hängt ohne Server-Cron an nicht gecachten Aufrufen; Follow-ups und Antwortfrist-Erinnerungen können sich dann verzögern.
- Manuelle WordPress-Admin-Schritte existieren noch als Betriebswissen und muessen weiter systematisiert werden.

## Anfrage-Website → Kontakt (02.10.2026)

`pricing-canon.php` liefert Grundsystem, drei Seitentypen,
Texterstellung je Seitentyp, Tracking und Produktionszeit;
`anfrage-website.js` liest die gemeinsame JSON-Konfiguration und übergibt Umfang
in allen CTA-URLs. Seit 06.10.2026 gehören die Zähler `kurz`, `standard` und
`leistung` zum Vertrag; `texte`, `screendesign`, `crm` und `dashboard`
bleiben Optionen. `page-kontakt.php` übernimmt `focus=website`, Gesamtseiten,
Seitentypen, Art und Optionen; `contact-page.php` prüft, dass Zähler und
Gesamtseitenzahl zusammenpassen, und berechnet Preis und Zeit serverseitig neu.
`crm.php` speichert Dimensionen, Optionen und Umfang; beide Mails nennen ihn.
`hu_website_calculator_rules()` liefert seit 04.10.2026 Preise und Tagesfaktoren
als gemeinsame Browser-Konfiguration. `design=basis|vorhanden|neu` und
`design_layouts` (nur neue Gestaltung, höchstens Seitenzahl) ergänzen den Vertrag.
Altes `screendesign=1` bleibt kompatibel. `contact-page.php` berechnet Werktage,
Vorbereitungs-/Umsetzungstage und Regelversion selbst; Browserwerte werden ignoriert.
CRM persistiert diese Planung, Gesamt-/Designpreis und die Auswahl des individuellen Dashboard-Zusatzes.
Das Basis-Daten-Cockpit aus Search Console, gespeicherten Formularanfragen und Top-Landingpages
gehört zum Grundprodukt und benötigt kein GA4. Screendesign und Standard-CRM sind vollständig
eingerechnete feste Extras. Nur das individuelle Daten-Dashboard mit zusätzlichen Quellen hat
offenen Zusatzpreis und zusätzliche Zeit; fertige Designs und CRM benötigen Preflight.
Seitentyp- und Teil-Tagesbeiträge stehen im Kanon; Rundung erst nach Addition aller Phasen.
Die Skripte der Seite senden keine Browser-Ereignisse mehr; gezählt wird
serverseitig über `inc/inquiry-events.php` (Formular `kontakt`).
`helpers.php` besitzt FAQ-Copy, `org-schema.php` und Template lesen denselben Satz.
