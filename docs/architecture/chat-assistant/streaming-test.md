# Chat-Assistent: Admin-Streaming-Test

Ergänzt [CHAT_ASSISTANT.md](../CHAT_ASSISTANT.md). Er nutzt den eingestellten
Anbieter; die Beschreibung unten entstand mit Bedrock. Bei `HU_CHAT_PROVIDER=anthropic`
läuft er mit Effort `low` und 2048 zusätzlichen Tokens, ohne AWS-Frames und SigV4.

## Spike-Contract

Dieser Stand implementiert ausschließlich den ersten, verpflichtenden Spike
und die separat beauftragte Prompt-Vorlage samt Kanon-Ersetzung. Ein öffentlicher
Chat, Knowledge-Builder, Tool-Aufruf und CRM-Handover sind noch nicht aktiv.
Es gibt keinen Orb, Footer-Hook, Browser-Speicher oder öffentlichen Chat-Asset-
Request. Bestehende Formulare, CRM- und Brevo-Strecken ändern ihren Contract nicht.

Der tatsächliche Testpfad:

1. Ein eingeloggter Administrator öffnet **Werkzeuge → Chat: Streaming-Test**.
2. Erst der Klick startet einen First-Party-POST an `/wp-json/nexus/v1/chat`.
3. Das Payload ist exakt `{}` oder `{"padding":true|false}`; der einzige
   Schalter wählt, ob jede Sendung aufgefüllt wird (`padded`) oder zum
   Vergleich nicht (`plain`). Nachrichten, Empfänger, Adressen und
   frei wählbare Modell- oder Hostnamen werden nicht akzeptiert.
4. Die Route verlangt `HU_CHAT_MODE=preview`,
   vollständige Runtime-Konfiguration, `manage_options` und einen REST-Nonce.
   Die WordPress-Umgebung schränkt den Durchlauf nicht ein; er ist auch auf
   der Live-Box erlaubt. `live` und anonyme Besucher bleiben gesperrt.
   Bei `off`, fehlender/ungültiger Konfiguration oder fehlendem cURL werden
   weder Route noch Admin-Menü registriert. Auch ein direkter Aufruf der
   Admin-Seite erzeugt dann kein Markup oder Skript.
5. Vor Inferenz reserviert die Route atomar das konservative Kostenmaximum
   für Stream **und** einen möglichen Fallback im laufenden UTC-Monat. Danach
   folgen Stundenlimit (gesalzener IP-Hash, höchstens 30 Aufrufe) und Payload.
6. WordPress sendet nur den festen Zähltest „Zähle langsam von 1 bis 30, jede
   Zahl in eine eigene Zeile.“ mit `max_tokens` 200 an Bedrock Frankfurt
   (`HU_CHAT_SPIKE_PROMPT`, `HU_CHAT_SPIKE_MAX_TOKENS` in `config.php`). Die
   Budgetreservierung deckt diese Ausgabegrenze für Stream und Fallback ab.
   Eigene SigV4-Signatur, cURL, TLS-Prüfung, keine Redirects und kein SDK.
7. Binäre AWS-Frames werden inkrementell einschließlich beider CRCs geprüft.
   Anthropic-Textdeltas werden als SSE `text` ausgegeben; Start und Transport
   erscheinen als `probe`, Abschluss als `done`, Fehler als `error`.
8. Ein Fallback auf `InvokeModel` erfolgt höchstens einmal und ausschließlich
   vor sichtbarem Text. Er gilt nicht als bestandener Streaming-Test.
9. Die endgültige Usage ersetzt bekannte Kostenreservierungen. Unterbrochene
   oder unklare Versuche behalten ihr Kostenmaximum. Zähler speichern nur
   Kosten und Tokenzahlen. Datenbankfehler verhindern neue Modellaufrufe.

`rest_pre_serve_request` liefert SSE ohne REST-JSON-Hülle. Vor dem ersten Byte
schaltet die Route PHP-seitige Komprimierung ab (`zlib.output_compression`,
`brotli.output_compression`, unter Apache `no-gzip`), schließt alle
Output-Buffer und entfernt `Content-Length` (`hu_chat_stream_begin()` in
`sse.php`). Gesendet werden `Content-Type: text/event-stream`,
`Cache-Control: no-store, no-transform`, `Content-Encoding: identity` und
`X-Accel-Buffering: no`. `identity` ist keine registrierte Inhaltskodierung, aber nginx
und viele Proxys komprimieren nicht erneut, sobald eine Kodierung gesetzt ist.
Was danach Raidboxes (nginx, Varnish, CDN) tut, kann PHP nicht erzwingen.

**Sendetakt gegen größenbasierte Proxy-Puffer** (`HU_Chat_SSE_Writer`):
Textdeltas werden gesammelt und höchstens alle 120 ms als ein `text`-Event
gesendet (`HU_CHAT_FLUSH_INTERVAL_MS`). Andere Events (`probe`, `done`,
`error`) gehen sofort raus, vorher der gesammelte Text. Damit Text auch
während einer Bedrock-Pause rechtzeitig rausgeht, prüft cURLs
Progress-Callback den Takt ebenfalls. Jede Sendung wird mit einem
SSE-Kommentar (`:` plus Leerzeichen) auf ganze Blöcke von `HU_CHAT_FLUSH_PAD`
Byte aufgefüllt, danach `flush()`. Standard 4096, per `wp-config.php`
überschreibbar, `0` schaltet das Auffüllen ab, Maximum 65536, ungültige
Werte behalten 4096. Der Browser-Parser ignoriert Kommentare. Kosten: ein
Block je Sendung, also bei 120 ms Takt rund 33 KB je Sekunde Antwortzeit.
Auf der Testseite wählt die Checkbox `padded` (Standard, konfigurierter
Block) oder `plain` (ohne Auffüllen, gleicher Takt) zum Vergleich.
Ein Client-Disconnect verhindert die abschließende Budgetabrechnung nicht.

Fehlertexte nennen nur die kanonische Kontaktadresse. `error_log` und vorhandene
API-Telemetrie erhalten ausschließlich feste Kategorien, keine AWS-Fehlertexte,
Nachrichten, Zugangsdaten oder Payload-Schlüssel. Die allgemeine API-Telemetrie
überspringt `/chat` und `/chat/*`, da auch fremde JSON-Schlüssel PII enthalten können.

## Streaming-Abnahme auf der Live-Box: offen

Erster Durchlauf (Hallo-Test, von Hasim gemeldet): `transport=stream`, also
lieferte Bedrock tatsächlich einen Stream. Alle Events kamen aber in einem
Chunk bei 630 ms an, obwohl `ready` bei `server_ms` 0 gesendet wurde. Status
`buffering_or_timing_unresolved`.

Zweiter Durchlauf (Zähltest mit einmaligem Padding nach `ready`, von Hasim
gemeldet): Das Padding kam bei 91 ms an, alle folgenden kleinen Events
gesammelt bei 763 ms. Befund: Die Strecke puffert größenbasiert (~4 KB).
Daraus folgt der Sendetakt mit aufgefüllten Blöcken oben. Offen ist der
dritte Durchlauf: `text_arrivals_distinct` muss größer als 1 sein.

Nach Deploy und privater Konfiguration auf der Live-Box:

1. Als Admin die Testseite öffnen; DevTools Network mit geöffnetem Timing-Panel.
2. Je einen Durchlauf **ohne** und **mit** Padding starten, Response und
   Event-Ankunft kontrollieren.
3. **Protokoll herunterladen**: `chat-live-stream-plain.json` bzw.
   `chat-live-stream-padded.json` enthalten Status, Chunk-Größen, Server- und
   Browserzeiten sowie `headers`: `Content-Encoding`, `Content-Length`,
   `Transfer-Encoding`, `Server`, `Via`, `Vary`, `X-Cache` und alle übrigen
   `X-*`-Header, die der Browser sieht. Namen mit `nonce`, `token`, `auth`,
   `key`, `secret`, `session` oder `cookie` (etwa `X-WP-Nonce`) werden
   ausgelassen. `summary` nennt Chunk- und Textanzahl, verschiedene
   Ankunftszeiten der Text-Events, Protokoll (`next_hop_protocol`) und
   `encoded_body_size`/`decoded_body_size`; weichen beide ab, wurde unterwegs
   komprimiert. Zusätzlich einen bereinigten DevTools-Ausschnitt ohne
   Cookies/Authorization sichern.
4. Mindestens zwei zeitlich getrennte Ankünfte nachweisen: `ready` vor dem
   Bedrock-Abschluss und tatsächliche `text`-Events mit `done.transport=stream`.
   `incremental_delivery_observed` verlangt zusätzlich mindestens zwei
   verschiedene Ankunftszeiten der `text`-Events. Es ist ein Hinweis, keine
   automatische Freigabe.
   Fallback oder unklare Zeiten verlangen Untersuchung/Wiederholung.
5. Ergebnis und bereinigte Protokolle am zugehörigen Spike-PR festhalten.
   Erst nach bestandenem Gate mit dem übrigen Ausbau beginnen.
6. Nach dem Durchlauf `HU_CHAT_MODE=off` setzen: Route und Admin-Menü
   verschwinden. Öffentliche Seiten erhalten in diesem Stand bei jedem
   Modus weder Orb noch Chat-Assets.
