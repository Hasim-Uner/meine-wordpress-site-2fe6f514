# Live-Status: KI-Chat-Assistent

## KI-Chat-Assistent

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
