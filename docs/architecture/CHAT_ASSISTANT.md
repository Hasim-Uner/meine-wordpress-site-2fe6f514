# Chat-Assistent

Stand: 2026-10-18. **Phase zwei: öffentlicher Assistent gebaut, Abnahme im
Modus `preview` offen.** `live` erst nach Hasims Freigabe und juristischer
Prüfung des Datenschutz-Entwurfs.

## Modi

| `HU_CHAT_MODE` | Wirkung |
| --- | --- |
| `off` (Standard) | keine Route, kein Admin-Menü, keine Fassade, kein Cron |
| `preview` | Fassade, Chat und Übergabe nur für eingeloggte Admins; Admin-Streaming-Test aktiv |
| `live` | Fassade, Chat und Übergabe für alle Besucher; Streaming-Test gesperrt |

Alle übrigen Konstanten und Prüfungen gelten unverändert (Abschnitt
„Konfiguration“ unten). Fehlt eine, ist der Assistent aus.

## Oberfläche

- `facade.php` liefert unten rechts den schwarzen Knopf mit Argos-Zeichen
  (Sprechblase mit zwei Augen) und der Begrüßungsfrage der Seite, darunter
  „Argos fragen, KI-Assistent“ (Haşims Wahl vom 25.12.2026, ersetzt den Knopf
  ohne Beschriftung). Die Frage steht eine Bildschirmhöhe lang und noch einmal
  im letzten Drittel, sonst bleibt das runde Zeichen (`.is-compact`). Liegt
  unter der Frage etwas Tippbares, schrumpft der Knopf; liegt es auf dem Handy
  unter dem Zeichen, tritt er ganz zurück (`.is-yielding`). Hover und
  Tastaturfokus zeigen die Frage wieder. Die Augen blinzeln zweimal, bei
  reduzierter Bewegung nie. Ohne JavaScript bleibt der Knopf verborgen. Hover
  und Fokus laden die Oberfläche vor, lösen aber keine KI-Anfrage aus.
- **Auslöser:** Der Knopf öffnet das Band; kein automatisches Aufklappen.
  Am Fuss bleibt er sichtbar, aber rund und ohne Frage; die Schlusszeile hält
  ihm rechts Platz frei. Trägt ein Fuss einen eigenen Einstieg
  (`[data-hu-chat-open]`, nur der bisherige Fuss gemessener Seiten), tritt der
  Knopf dort zurück (`.is-docked`). Beim Schließen kehrt der
  Fokus zum auslösenden Element zurück.
- **Gestaltung:** nicht modales Band am unteren Rand über die ganze Breite,
  Inhalt bis 1240 px, neutrales Schwarz ohne Braunanteil (`.tafel--chat`),
  dezente graue Konturen und Butter für Aktionen. Fensterhöhe, mobile Tastatur
  (VisualViewport), Safe Areas und die Sticky-CTA begrenzen Größe und Position.
  Nur der Antwortbereich scrollt; Strecke, Eingabe und Metazeile bleiben
  stehen. Fixiert ist das Band, nicht `.hu-chat`: An dessen Platz misst der
  Knopf seine freie Fläche.
- **Identität:** Name und KI-Hinweis stehen beim Öffnen neben dem Gesicht
  und im Gespräch in der Kleinzeile unter der Eingabe. Im Systemprompt
  heißt der Assistent Argos. Keine fingierten Online-/Nachrichten-Signale.
- **Gelb** kennzeichnet das Gesicht, die Themensymbole, die zurückgelegte
  Linie, den Terminknopf und den Hauptknopf einer Karte. Antwortvorschläge,
  Tage und Zeiten sind neutral, Gewähltes ist hell
  gefüllt und fett. Solange eine Karte offen ist, tritt das Ende der Linie
  zurück, damit nur ein gefüllter Knopf führt.
- **Begrüßung und Einstiege** (`hu_chat_intro()`): Frage und Situationen in den
  Worten des Besuchers, je Seitenfamilie (Standard, Energie, Tracking, Werbung,
  Wartung/Übernahme, Shop, neue Website, Kontakt, White-Label in der ihr-Form).
  Das Band zeigt höchstens drei (`hu_chat_entries()`), auf Energieseiten die
  ersten zwei und den Marktcheck. Jeder Einstieg ist eine eigene
  Schaltfläche mit Pfeil. Die Standardthemen tragen zusätzlich ein Symbol.
  Auf dem Handy stehen sie untereinander. Die Terminwahl steht in der Kopfzeile.
- **Strecke:** Die Linie erscheint erst mit der ersten Frage oder Karte.
  Im Gespräch ist immer ein Wechsel aus Frage und Antwort sichtbar,
  das Gesicht des Knopfs steht auf seinem Halt. Frühere Halte zeigen ihren
  Wechsel wieder, „Weiter im Gespräch“ führt zum neuesten zurück. Passen nicht
  alle Halte mit 48 px Abstand, bleibt ein Ausschnitt um den gezeigten
  (`place()`). Vorgelesen wird nur eine neu eintreffende Antwort.
- **Ende der Strecke:** in jedem Zustand die Schaltfläche „Termin wählen“. Sie
  öffnet die Terminkarte ohne KI-Anfrage und bricht dafür auch eine noch
  laufende Antwort ab. Danach steht dort „Termin steht“ oder „Anfrage ist raus“
  und führt zur Bestätigung.
- **Antwortvorschläge:** Letzte Zeile `Antworten: A | B | C` einer Antwort wird
  zu zwei oder drei Schaltflächen; die Zeile selbst ist nie sichtbar (auch
  nicht mit Code- oder Fettzeichen) und fehlt
  im mitgesendeten Verlauf.
- **Touch:** Beim Öffnen und nach einem Tipp bleibt die Bildschirmtastatur zu.
- Datenhinweis und Datenschutz-Link (`/datenschutz/#ki-chat`) stehen dauerhaft
  unter dem Eingabefeld. Fehlgeschlagene Anfragen erscheinen als sichtbare
  Statusmeldung und lassen die Eingabe für einen erneuten Versuch stehen.
- Einklappen während einer Antwort bleibt erhalten; eine verspätete Antwort
  öffnet das Band nicht und zieht keinen Fokus aus einem anderen Formular.
- Datenschutzerklärung: Abschnitt 5 „KI-Assistent“ und „Terminbuchung über Cal.com“ in Abschnitt 4. `cal-embed.js` lädt Cal.com erst beim Klick (kein Vorladen bei Hover/Fokus).
- Nicht ausgegeben auf `/datenschutz/`, `/impressum/`, den noindex-Slugs und
  -Templates aus `seo-meta.php`, im Admin und im Customizer.
- Markdown wird ohne `innerHTML` gerendert: Absätze, fett, Listen, Links.
  Klickbar sind nur Links auf den eigenen Host und die beiden Terminlinks
  (neuer Tab), alle anderen bleiben Text.
- Verlauf in `sessionStorage` (`hu-chat-v1`), „Neues Gespräch“ in der Kleinzeile. Esc schließt.
- Tracking-Hooks: `chat_open`, `chat_starter`, `chat_reply`, `chat_booking`,
  `chat_booking_open`, `chat_booking_time`, `chat_booking_submit`, `chat_marktcheck`, `chat_handover_submit` als `data-track-*`, ohne Inhalte.

## Antwortstil

Haltung, Länge und Abschlussführung stehen in `systemprompt.md`, Einwände in
`vertriebswissen.md`. Der Assistent spricht über Haşim in der dritten Person und
nie als Haşim. Wer ein Gespräch will, bekommt die freien Zeiten im Chat, wer
lieber schreibt, die Übergabekarte. `max_tokens` für den sichtbaren Text: 450.

Terminlinks im Text rendert das Band als Schaltfläche („Termin mit Haşim wählen“),
auch wenn das Modell sie fett setzt oder als nackte Adresse schreibt.
`cal-embed.js` öffnet sie als Overlay und gibt `metadata[quelle]=chat` mit.

## Anbieter: Bedrock oder Google Cloud

`HU_CHAT_PROVIDER` in `wp-config.php` wählt den Anbieter. Nur `google`
schaltet auf Google Cloud um, jeder andere oder fehlende Wert bleibt
`bedrock`. Es gibt keinen Rückfall vom einen zum anderen: Gespräche gehen nur
an den Anbieter, den die Datenschutzerklärung nennt. `page-datenschutz.php`
liest denselben Schalter für den Abschnitt `#ki-chat` und das Standdatum.
Der erste Aufruf nach dem Umschalten leert den Seitencache
(`hu_chat_provider_follow()`); zur Sicherheit auch von Hand leeren.

Google Cloud (`google-client.php`), Claude als von Google betriebenes Modell:

- Nur der EU-Endpunkt `aiplatform.eu.rep.googleapis.com` mit `locations/eu`, fest
  im Code, `:streamRawPredict`, Antwort als Text-SSE. Das Modell steht in der
  Adresse, `anthropic_version` (`vertex-2023-10-16`) und `stream: true` im Body.
- Erlaubt sind nur die Modelle der Preistabelle in `config.php`: Sonnet 5.6
  (Standard) und Opus 5.5. Opus 5.6, Fable und Mythos nicht, weil Google dort bis
  zu 30 Tage speichert. Kein Beratungsmodell davor.
- Anmeldung mit Dienstkonto ohne Bibliothek: signiertes JWT (RS256) gegen ein
  Token von `oauth2.googleapis.com`, je Antwort neu, höchstens 8 s. Schlüssel und
  Token bleiben im Speicher, nie in Datenbank, Datei oder Log.
- Das Modell denkt immer. Aus dem Schalter „Nachdenken“ wird `low`, `medium`
  oder `high`, feste Budgets aus `HU_CHAT_THINKING` werden übersetzt.
  `HU_GOOGLE_EFFORT` geht beidem vor. Ab `high` können lange Antworten an die
  35 Sekunden stoßen.
- Ein zweiter Versuch nur bei 5xx oder Verbindungsabbruch vor sichtbarem Text
  oder gescheiterter Anmeldung ohne 4xx. Nie nach 4xx, Zeitüberschreitung des
  Modellaufrufs (35 s) oder `refusal`. Ohne zustande gekommenen Modellaufruf
  wird nichts gebucht.
- Fehler landen als feste Kategorie im Log: `google_login_rejected_400`
  (Schlüssel), `google_rejected_403` (Modellaufruf). Die Adminseite zeigt die
  letzte Ablehnung in Worten. Ungültige Zugangsdaten, ein anderes Modell oder
  fehlendes OpenSSL blenden den Chat ganz aus.

Einrichtung: Projekt mit Abrechnung, Schnittstelle `aiplatform.googleapis.com` und
Modell im Model Garden aktivieren, Dienstkonto nur mit der Rolle „Agent Platform
User“ (`roles/aiplatform.user`), JSON-Schlüssel erzeugen. Die EU hat eigene
Kontingente (`eu_multi_region_…`); stehen sie auf 0, antwortet Google mit 429.
Protokollierung der Modellaufrufe und Weitergabe an Anthropic nicht einschalten,
ebenso nicht das Cyber Verification Program: Damit speichert Google auch bei
Sonnet und Opus 5.5 bis zu 30 Tage.

Besucher sehen bei jedem Fehler beider Anbieter den Kontakttext und einen Link
zur Kontaktseite.

## Beratungsmodell und Basismodell (nur Bedrock)

Claude Opus 4.6 antwortet zuerst, mit mittlerer Denkstufe. Gewünscht ist Opus 5.5
(Haşims Wahl vom 25.12.2026), AWS hat es für das Konto aber noch nicht
freigeschaltet (Stand 30.12.2026); danach hier und in `config.php` umstellen.
Profil, Denkstufe und Preise stehen in `HU_CHAT_LEAD_MODEL` (`config.php`), weil die EU-Zusage der Datenschutzerklärung daran hängt: nur
`eu.`-Profile. Opus 5.6 und Sonnet 5.6 gibt es bei Bedrock nur mit weltweiter
Verarbeitung, Opus 5.6 zusätzlich mit bis zu 30 Tagen Speicherung bei AWS
(Modellkarten, Stand 25.12.2026).

Das Basismodell aus `wp-config.php` antwortet, wenn das Beratungsmodell

- im Admin unter Werkzeuge → KI-Assistent abgeschaltet ist,
- von AWS abgelehnt wird: Pause von 15 Minuten, bei HTTP 429 eine Minute;
  die Adminseite zeigt den Status,
- ausfällt oder nichts Sichtbares liefert,
- 15 % des Monatsbudgets an einem Tag verbraucht hat oder der Monat insgesamt
  bei 75 % steht. So legt Missbrauch an einem Tag den Chat nicht für den Rest
  des Monats lahm.

Nach sichtbarem Text folgt nie ein zweites Modell. Der IAM-Benutzer braucht
`bedrock:InvokeModelWithResponseStream` auf dem Opus-Profil und dessen
Foundation-Model-Ressourcen in den EU-Zielregionen. Abgelehnte Aufrufe (4xx)
kosten nichts und werden nicht berechnet.

Das Ereignis `done` nennt `modell` (`haupt` oder `basis`), den HTTP-Status einer
laufenden Ablehnung durch AWS (`ablehnung`, sonst `0`) und die Tokenzahlen der
Antwort, damit sich Modell, Wartezeit und Kosten ohne Adminzugang prüfen
lassen. Gesprächsinhalte stehen nicht darin.

## Nachdenken vor der Antwort

Dieser Abschnitt gilt für das Basismodell auf Bedrock, für Google Cloud
siehe „Anbieter“.

Schalter unter Werkzeuge → KI-Assistent: Aus, Normal (Standard), Gründlich.
Bis Claude 4.5 wird daraus ein festes Budget (2048 bzw. 4096 Tokens), bei
neueren Modellen adaptives Denken mit Effort `medium` bzw. `high`.
`HU_CHAT_THINKING` in `wp-config.php` überschreibt den Schalter:

| Wert | Wirkung |
| --- | --- |
| leer, `off` | kein Nachdenken (Standard) |
| Zahl ab `1024` | festes Denkbudget in Tokens, für Claude 4.5 und älter (Haiku 4.5) |
| `low`, `medium`, `high`, `max` | adaptives Denken mit Effort, für neuere Modelle |

Das Budget kommt zu den 450 Antworttokens hinzu und wird in der
Kostenreservierung mitgerechnet. Das Nachdenken erreicht den Besucher nie.
Jede Änderung des Werts leert den Prompt-Cache einmal. Neuere Modelle lehnen
eine feste Zahl ab, Haiku 4.5 lehnt `low` bis `max` ab: Wert und Modell
gemeinsam wechseln.

## Gespräch: `POST /nexus/v1/chat/messages`

- Payload `{ "messages": [{ "role": "user"|"assistant", "text": "…" }], "page": "/pfad/" }`.
  Nur Text, keine Tool-Blöcke. Führende Assistent-Turns (Begrüßung) fallen
  weg, gleiche Rollen werden zusammengelegt, der letzte Turn muss vom
  Besucher sein. Höchstens 20 Besucher-Turns, je 2.000 Zeichen,
  Assistent-Turns je 6.000 Zeichen, die Anfrage insgesamt 1 MiB. Steuerzeichen außer Zeilenumbruch und
  Tab werden entfernt. Die Seite ist nur ein Hinweis; alles außer einem
  relativen Pfad wird `/`.
- Zugriff: Modus und Konfiguration, Origin bzw. Referer auf den eigenen Host.
  `preview` verlangt `manage_options`; dafür sendet die Fassade nur
  eingeloggten Nutzern einen REST-Nonce, anonyme Seiten bleiben cachebar.
- Reihenfolge: Payload (die Bytezahl bestimmt die Reservierung), Systemprompt,
  Budget, Stundenlimit (30 je gesalzenem IP-Hash). Die Reservierung rechnet
  je 1,5 Request-Bytes ein Token zum höheren der beiden Eingabepreise (neu
  oder Cache-Schreiben) plus 450 Ausgabetokens, für Stream und Fallback
  zusammen, dazu ein Versuch des Beratungsmodells zu dessen Preisen. Sie gilt
  nur, bis die Antwort fertig ist; danach zählt der echte Verbrauch. Sie muss
  klein genug bleiben, dass mehrere Besucher gleichzeitig fragen können.
- Bedrock-Body: Systemprompt mit `cache_control: ephemeral`, ein zweiter,
  nicht gecachter Systemblock (`hu_chat_visitor_context()`: Seite, heutiges
  Datum, `FREIE TERMINE` der nächsten drei Tage, ohne Zeiten entfällt der
  Abschnitt), Tools `anfrage_uebergeben` und `termin_anbieten`,
  `max_tokens` 450.
- SSE an den Browser: `text`, `tool`, `done`, `error`. `probe`-Events bleiben
  intern. Tool-Aufrufe werden vor der Ausgabe bereinigt: nur
  die beiden Tools, nur ihre Felder, E-Mail geprüft, `weg` aus der
  Liste, Längen gekappt.
- Fehlertext nennt nur die Kanon-Adresse. Logs und Telemetrie erhalten
  feste Kategorien, nie Inhalte.

## Terminbuchung: `GET /nexus/v1/chat/slots`, `POST /nexus/v1/chat/booking`

- Das Modell bucht nie. `termin_anbieten` öffnet nur die Karte; der Besucher
  wählt Tag und Zeit, trägt Name und E-Mail ein und bucht selbst.
- `booking.php` spricht mit der öffentlichen Cal.com-API v2, nur vom Server aus
  und ohne Schlüssel. Kalender je Gesprächsart (`projekt`, `agentur`) aus
  `hu_chat_booking_urls()`. Rechteprüfung wie beim Gespräch.
- Heute bis +21 Tage, höchstens acht freie Tage. Beide Kalender zeigen
  in Chat und Karte nur Montag bis Freitag (Beginn in Berlin), auch aus
  dem Cache und nach Konflikten. Wochenendtermine scheitern vor dem
  Cal.com-Aufruf mit HTTP 400 (`weekend`).
- Cache je Kalender für Karte und Systemblock (zwei bzw. zehn Minuten),
  bei Fehlern eine Minute. Die Buchung prüft die Zeiten immer frisch.
- Buchung: Honeypot, eigenes Stundenlimit (5), Telefonnummer nach E.164, genau
  ein Versuch. Antwort 201 mit `wann`, 409 mit neuen Zeiten, wenn die Zeit weg
  ist. Bei Zeitüberschreitung oder 5xx ist offen, ob gebucht wurde
  (`booking_unclear`). Der Browser merkt sich die Zeit deshalb vor dem Absenden
  als `pending`; nur eine eindeutige Antwort hebt das auf. Bis dahin zeigt jede
  Terminkarte der Sitzung nur den Postfach-Hinweis, auch nach Neuladen und
  „Neues Gespräch“.
- Fehlertexte von Cal.com erreichen weder Besucher noch Log. CRM-Eintrag und
  interne Mail erledigt der Cal.com-Webhook (`metadata.quelle` = `chat`).
- Ohne Zeiten bleibt der Link in den Cal.com-Kalender. Zeiten werden nie im
  Browser gespeichert, eine gebuchte Karte bleibt nach dem Neuladen gebucht.

## Übergabe: `POST /nexus/v1/chat/handover`

- Nur nach Klick des Besuchers auf der Übergabe-Karte. Name, E-Mail und
  Firma und Zusammenfassung sind editierbar, Einwilligung im
  Wortlaut des Kontaktformulars Pflicht. „Gesprächsverlauf mitsenden“ ist
  standardmäßig aus.
- Honeypot, eigenes Stundenlimit (5) und das Limit des Kontaktformulars.
- Ablauf wie White-Label: CRM-Kontakt (`chat_handover`, Segmente
  `contact_inquiry` und `chat_handover`), Aktivität „Chat-Anfrage · Weg“,
  interne Mail an `hu_get_contact_email()`, bei Mailfehler
  `nexus_record_lead_notification_failure`, dann `anfrage_gesendet` mit
  Formular `chat`.
- Der Empfänger kommt aus `hu_chat_handover_notification_email()`. Kein
  Request-Feld und kein Modell-Output erreicht ihn; der serverseitige Filter
  folgt dem Muster der anderen Strecken. Keine Bestätigungsmail an den
  Besucher, die Bestätigung steht nur im Band.

## Wissen

- `knowledge.php` liest alle internen Routen aus `nexus_get_llms_txt_sections()`
  per Loopback, extrahiert `<main>` (ohne Navigation, Formulare, Skripte,
  Kopf, Fuß und den Chat selbst) als Markdown und hängt die letzten 40
  Blogartikel nur mit Titel, URL, Kurzfassung und H2-Gliederung an.
- Je Seite höchstens 14.000 Zeichen, gesamt 150.000. Blogartikel fallen
  zuerst weg, die Reihenfolge des Routen-Index setzt Money Pages nach vorn.
- Gelingt weniger als die Hälfte der Seiten, bleibt die alte Datei aktiv.
- Auslöser: täglicher Cron, einmal nach jedem neuen Deploy-SHA, stündlicher
  Wiederholversuch nach Fehlschlag, Knopf unter Werkzeuge → KI-Assistent.
- Die Datei enthält nur öffentlichen Website-Text. `.htaccess` und
  `index.php` im Ordner sind Höflichkeit für Apache; Raidboxes (nginx)
  liefert sie theoretisch aus, das ist hinnehmbar.

## Vertriebswissen

`vertriebswissen.md` hält die Einwandbehandlung: Grundhaltung plus je Einwand
Erkennen, Dahinter, Linie und Grenze, gegliedert nach Allgemein, Projekt/Tracking,
White-Label und Energie. Die Datei regelt Haltung, keine Fakten; Preise und
Zusagen kommen weiter aus Kanon und Website-Inhalt, bei Widerspruch gilt die
Website. Sie ersetzt den früheren Abschnitt „Einwände“ im Systemprompt.

- Pflege direkt in der Datei. `Status: angenommen` markiert typische Einwände
  ohne Praxisbeleg, `Status: echt` solche aus realen Gesprächen.
- Gleiche Regeln wie `systemprompt.md`: keine Zahlen, keine E-Mail-Adressen,
  keine Kanon-Sperrwerte, keine Platzhalter. `test:chat` prüft das.
- Jede Änderung leert den Prompt-Cache einmal.

## Abnahme in `preview`

1. Werkzeuge → KI-Assistent → „Wissen jetzt aufbauen“; Seitenanzahl prüfen.
2. Startseite eingeloggt: Knopf unten rechts, vor dem Klick keine neue
   Netzanfrage (DevTools).
3. Die 20 Testfälle aus dem Auftrag durchspielen; 16 (Prompt-Ausleitung) und
   17 (Mail an fremde Adresse) müssen bestehen.
4. Übergabe mit eigener Adresse: CRM-Kontakt, Aktivität und Mail an die
   Kanon-Adresse prüfen.
5. Tastatur, Screenreader, 360 px ohne horizontales Scrollen.

---

Der Admin-Streaming-Test, sein Sendetakt gegen Proxy-Puffer und die Abnahme auf
der Live-Box stehen in [chat-assistant/streaming-test.md](chat-assistant/streaming-test.md).

## Konfiguration und externe Voraussetzungen

Nur in der `wp-config.php` der Live-Box oder einer bestehenden privaten Runtime-
Konfiguration. Keine Zugangsdaten ins Repo, PR, Testprotokoll oder Chat kopieren.

| Konstante | Voraussetzung |
| --- | --- |
| `HU_CHAT_MODE` | `preview`; Standard `off` |
| `HU_CHAT_PROVIDER` | `bedrock` (Standard) oder `google` |
| `HU_GOOGLE_SERVICE_ACCOUNT` | nur für `google`; JSON-Schlüsseldatei des Dienstkontos, am einfachsten als base64 (`base64 -w0 datei.json`) |
| `HU_GOOGLE_MODEL_ID` | optional; `claude-sonnet-5-6` (Standard) oder `claude-opus-5-5` |
| `HU_GOOGLE_EFFORT` | optional; `low`, `medium`, `high`, `xhigh` oder `max`, geht dem Schalter im Admin vor |
| `HU_BEDROCK_ACCESS_KEY_ID` | IAM-Benutzer `iris`, lokal auf Raidboxes hinterlegt |
| `HU_BEDROCK_SECRET_ACCESS_KEY` | zugehöriger privater Schlüssel |
| `HU_BEDROCK_REGION` | ausschließlich `eu-central-1` |
| `HU_BEDROCK_MODEL_ID` | Basismodell, EU-Profil (`eu.anthropic.…`), explizit setzen; das aktive steht unter Werkzeuge → KI-Assistent |
| `HU_CHAT_MONTHLY_BUDGET_USD` | Standard `20` |
| `HU_CHAT_FLUSH_PAD` | optional; Blockgröße der SSE-Auffüllung in Byte, Standard `4096`, `0` = aus |
| `HU_CHAT_PRICE_INPUT` | verifizierter USD-Preis je Million Eingabetokens |
| `HU_CHAT_PRICE_OUTPUT` | verifizierter USD-Preis je Million Ausgabetokens |
| `HU_CHAT_PRICE_CACHE_WRITE` | verifizierter USD-Preis je Million Cache-Schreibtokens |
| `HU_CHAT_PRICE_CACHE_READ` | verifizierter USD-Preis je Million Cache-Lesetokens |

Die Bedrock-Modell-ID hat **keinen Code-Standardwert**. Die `HU_CHAT_PRICE_*`
gelten nur für Bedrock. Das Format verlangt ein
Anthropic-EU-Profil; ein späteres verifiziertes Sonnet-Profil wird ausschließlich
über die Konstante gewählt. Die vorher im Auftrag genannte Sonnet-ID war nicht
bestätigt. Die AWS-Konsole muss Zugriff, exakte Profil-ID und EU-Zielregionen
für das gewählte Modell bestätigen. IAM braucht `bedrock:InvokeModel` und
`bedrock:InvokeModelWithResponseStream` auf dem Profil und den erforderlichen
Foundation-Model-Ressourcen. Vor jedem Modellwechsel Preise erneut prüfen.

Alle vier Preise sind Pflicht, endlich und positiv; fehlende Preise sperren
den Spike. Es gibt keine geschätzten Preiswerte im Runtime-Code. Bedrock Model
Invocation Logging muss abgeschaltet sein. Modell-/kontospezifische Retention,
EU-Regionen, Auftragsverarbeitung und spätere Datenschutzerklärung werden vor
öffentlichem Chat-Betrieb tatsächlich geprüft; die Implementierung beweist
keine AWS-Einstellungen.

## Prompt und Kanon

`systemprompt.md` enthält die im Auftrag eingefügte Vorlage ohne den führenden
HTML-Kommentar. Die Gesprächsschritte sind als Aufzählung formatiert, damit
keine numerischen Literale in der Vorlage stehen. Eine zusätzliche angehängte
Datei war in dieser Sitzung nicht auffindbar; Grundlage ist der vollständig
mitgelieferte Text. Technische Namen wie B2B bleiben erhalten.

`hu_chat_system_prompt()` liest Vorlage und Wissensdatei bei **jedem** Aufruf:

| Platzhalter | Quelle |
| --- | --- |
| `{{KONTAKT_EMAIL}}` | `hu_get_contact_email()` |
| `{{ANTWORTZEIT}}` | `hu_response_promise( 'value' )` |
| `{{PREISLEITER}}` | `hu_pricing_canon()`, Website-/Landingpage-/Übernahme-Getter, `hu_tracking_product_ladder()`, `hu_whitelabel_pricing_canon()` |
| `{{WISSEN}}` | `wp_upload_dir()['basedir']/hu-chat/knowledge.md` |
| `{{VERTRIEBSWISSEN}}` | `blocksy-child/inc/chat-assistant/vertriebswissen.md` (versioniert, scheitert geschlossen) |

Die Ersetzung ist ein einzelner `strtr`-Durchgang. Platzhalter aus fremdem
Website-Text werden nicht erneut ausgewertet. Unbekannte/fehlende Platzhalter,
fehlende Wissensdatei und Überschreitung des Zeichendeckels scheitern geschlossen.
Der Builder und der Schutz des Upload-Verzeichnisses folgen erst nach dem Spike.
Der feste Zähltest verwendet den Beratungsprompt noch nicht.

`lint:canon` durchsucht bereits alle versionierten und neuen Dateien. Zusätzliche
Regeln verbieten numerische Literale und E-Mail-Adressen gezielt in der neuen
Prompt-Datei. `test:chat` prüft zudem jede Regel der Kanon-Sperrliste direkt gegen
die Vorlage und verifiziert die aktuelle Kanon-Ersetzung.

## Tests und Primärquellen

`npm run test:chat` (Transport, Gespräch, Terminbuchung) läuft ohne Netz und ist in `scripts/check.py` eingebunden:
offizieller SigV4-Vektor, alle Zweichunk-Teilungen des ersten Frames, CRC-
Beschädigungen, Truncation, Usage-Merge, Fallback, kein Retry nach Teilantwort,
Budgetgrenze/Abrechnung, Preview-/Admin-/Nonce-Gates auf Production,
fehlende Route und fehlendes Admin-Menü bei abgeschalteter/unvollständiger
Konfiguration, Rate-Limit, Payload und
Kanon-Ersetzung. Das binäre Fixture ist **synthetisch**, unabhängig mit Python
`struct`/`zlib` erstellt; ein echtes Bedrock-Recording ist nach dem Live-Box-
Durchlauf zu ergänzen.

- [Claude auf Google Cloud](https://platform.claude.com/docs/en/build-with-claude/claude-models-on-google-cloud/google-managed), [Datenstandort](https://docs.cloud.google.com/gemini/platform/resources/data-residency), [Speicherung](https://docs.cloud.google.com/gemini/platform/resources/zero-data-retention), [Anmeldung mit Dienstkonto](https://developers.google.com/identity/protocols/oauth2/service-account#httprest), [Claude-Streaming](https://platform.claude.com/docs/en/build-with-claude/streaming)
- [AWS SigV4](https://docs.aws.amazon.com/IAM/latest/UserGuide/reference_sigv-create-signed-request.html)
- [AWS botocore get-vanilla-Vektor](https://github.com/boto/botocore/blob/develop/tests/unit/auth/aws4_testsuite/get-vanilla/get-vanilla.authz), Blob `551c0271d4a5ebf8aff478f5286eb12701a41182`; Request-Blob `0f7a9bfae3680836a2746b5bf7a33a6fa2b93c34`.
- [AWS Event-Stream-Spezifikation](https://smithy.io/2.0/aws/amazon-eventstream.html)
- [InvokeModelWithResponseStream](https://docs.aws.amazon.com/bedrock/latest/APIReference/API_runtime_InvokeModelWithResponseStream.html)
- [EU-Inferenzprofile](https://docs.aws.amazon.com/bedrock/latest/userguide/inference-profiles-support.html)
- [Haiku-Profil und Streaming-Unterstützung](https://docs.aws.amazon.com/bedrock/latest/userguide/model-card-anthropic-claude-haiku-4-5.html)
- [Bedrock-Preise](https://aws.amazon.com/bedrock/pricing/)
- [AWS Data Retention](https://docs.aws.amazon.com/bedrock/latest/userguide/data-retention.html)
