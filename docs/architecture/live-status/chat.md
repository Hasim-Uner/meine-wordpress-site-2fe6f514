# Live-Status: KI-Chat-Assistent

## KI-Chat-Assistent

`inc/chat-assistant/` liefert ARGOS unten rechts: schwarzer Knopf mit der Frage
der Seite, beim Weiterlesen rundes Symbol, und neutrales schwarzes Hochformat
(maximal 380 px breit). Es öffnet nur auf Klick (Knopf oder „Argos fragen“ im Footer), nie von selbst. Einstiege je
Seitenfamilie, Gespräch als Strecke, Antwortvorschläge und Anfragekarte
beschreibt `CHAT_ASSISTANT.md`. Hover/Fokus laden nur die Oberfläche vor, ohne
KI-Anfrage. Gespräche laufen über
`POST /wp-json/nexus/v1/chat/messages` (SSE, zustandslos) gegen Bedrock
Frankfurt (Standard) oder, mit `HU_CHAT_PROVIDER=google`, gegen Claude
über Google Cloud (nur EU-Endpunkt), Übergaben nach Klick des Besuchers über
`POST /wp-json/nexus/v1/chat/handover` ins CRM mit interner Mail an die
Kanon-Adresse. Standard `off`; `preview` zeigt ihn nur eingeloggten Admins,
`live` allen Besuchern. `live` erst nach juristischer Prüfung des
Datenschutz-Entwurfs (`content/legal/datenschutz-ki-chat-entwurf.md`).
Die Wissensdatei baut sich täglich, nach jedem Deploy und per Knopf unter
Werkzeuge → KI-Assistent neu auf. Der Admin-Streaming-Test unter
`POST /wp-json/nexus/v1/chat` bleibt auf `preview` beschränkt.
Contract und Abnahme: `CHAT_ASSISTANT.md`.
