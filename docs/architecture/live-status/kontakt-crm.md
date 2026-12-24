# Live-Status: Anfragewege, CRM und Messung

## `/kontakt/`

**`/kontakt/`** (`page-kontakt.php`): Anfrage-Intake, siehe „Anfragewege“.
Die Themenwahl zeigt sechs Vorhaben sowie Links für SEO und Agenturen.
Je nach Thema reicht ein Klick auf die passende Antwort oder eine eigene
Beschreibung. Der Name ist optional. `?kurzfrage=1` öffnet direkt das
Kurzformular für eine allgemeine Frage. Alte `?focus=`/`?type=`-Links
wählen die passende Option vor (Mapping in `conversion-routing/kontakt.md`, „Kontakt:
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

## Cal.com-Buchungen im CRM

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
  - `audit-request` (`inc/review-crm-*.php`): Marktcheck, CPT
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
