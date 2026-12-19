# LinkedIn Inbound: Beitrag aus Audit oder Konzept

Herkunft: Prüfraster, Bewusstseinsstufen und Positionierungskette stammen aus coreyhaines31/marketingskills. Ein LinkedIn-Hook-Rahmen steht dort nicht; Beitragsgerüst und Übersetzungsregeln unten sind eigene Herleitungen aus Grundprinzipien, kein Import. Kalte Social-Inhalte wurden verworfen.

## Zweck und Grenzen

Inbound-Positionierung: Wer den Beitrag liest, soll die Beobachtung bei sich wiederfinden. Der Beitrag verkauft nicht.

- Keine Direktnachrichten an Fremde mit Werbeinhalt (elektronische Werbung ohne Einwilligung, Risiko nach § 7 UWG). Keine Rechtsberatung, im Zweifel vor dem Posten prüfen lassen.
- Kein Engagement-Köder: kein „Kommentiere …“, kein „Like wenn …“, kein „Link in den Kommentaren“.
- Höchstens 3 Hashtags, keine URL im Beitragstext.
- Kein Verkaufs-CTA im Text; eine offene Frage am Ende oder nichts.

## Gerüst

1. Gegenthese: der verbreitete Glaube in einer Zeile, höchstens 120 Zeichen. Sie steht vor dem „mehr anzeigen“ und ist der Hook.
2. Beobachtung: eigene, anonymisierte Audit-Evidenz, mit `[Q: …]`-Marker.
3. Mechanismus: warum es so ist.
4. Grenze: wann die These nicht gilt. Erst die Grenze trennt These von Provokation.
5. Offene Frage oder nichts.

Höchstens 3000 Zeichen. Der Linter `channel-check.py linkedin` erwartet mindestens einen `[Q: …]`-Marker (die Beobachtung) und eine Grenze-Zeile mit mindestens 8 Wörtern, die ein Signal enthält (Gilt nicht, Grenze, Ausnahme, funktioniert nicht, wenn). „Es gibt eine Ausnahme.“ genügt nicht: sagen, wann die These nicht gilt.

## Tiefe Audits übersetzen

- Ein Befund pro Beitrag, ein Beobachtbares.
- Zahlen nur mit Quellenmarker; Zahlen aus dem Kanon mit `[Q: canon:<Schlüssel>]`.
- Kundennamen nur mit schriftlicher Freigabe, sonst anonymisieren (Gewerk, Größenordnung, Ausgangslage; vgl. `agents/skills/seo-conversion-copywriting/SKILL.md`, Abschnitt „A — Harte Regeln“).
- Befund und Deutung trennen: erst was zu sehen war, dann warum.

## Eigene Konzepte übersetzen

- Der Leser kennt den Begriff nicht. Erst in einem Satz über die beobachtbare Wirkung in einer Website, einem Funnel oder einem Tracking-Aufbau definieren, danach den Begriff benutzen.
- Lässt sich der Begriff an keiner Beobachtung festmachen, ist es noch kein Beitrag.
- Die Bedeutung eines selbst geprägten Begriffs definiert ausschließlich der Inhaber. Im Entwurf steht dafür der Platzhalter `[DEFINITION OWNER: <Begriff>]`; der Linter meldet ihn als offen, bis er ersetzt ist.

## Prüfung

- Prüfraster aus `SKILL.md` auf jeden Satz: vorstellbar, beweisbar, Swap-Test.
- Bewusstseinsstufe: Leser sind meist problem-unaware oder problem-aware. Nächster Schritt ist das Erkennen im eigenen Aufbau, nicht eine Anfrage.
- Positionierungskette bestimmt, welcher eine Unterschied im Beitrag steht; Begriffe und Ton nach BRAND Preferred Terms und Tone.
- Posting nur mit `--strip`-Fassung und Freigabe des Inhabers.

## Auswertung: Wer liest mit?

Ziel ist Auffindbarkeit bei den Zielgruppen aus `docs/standards/BRAND_AND_COPY.md` (Commercial Architecture), nicht Reichweite. Viele Impressionen bei den falschen Lesern sind ein Fehlschuss.

Eingang (keine API: Composio liest nur Profil-Basisdaten, Windsor `linkedin_personal` ist für neue Teams gesperrt, `linkedin_organic` gilt nur für Unternehmensseiten):
- Analyse-Export des Inhabers: LinkedIn → Analysen → Beitragsimpressionen → Exportieren (Excel, bis 365 Tage).
- Beitragstexte: Datenexport `Shares.csv` (Einstellungen → Datenschutz → Kopie Ihrer Daten).
- Anfragen, Profilbesuche von Wunschkontakten, DMs: nur was der Inhaber nennt.
- Rohdaten und Bericht liegen in `.ai/memory/linkedin/` (gitignored), nie im Repo.

Ablauf:
1. Jeden Beitrag einordnen: Gegenthese, angesprochene Zielgruppe, Bewusstseinsstufe, Format, Wochentag und Uhrzeit.
2. Zielgruppen-Fit zuerst: Jobtitel, Branchen, Unternehmensgröße und Standort der Leser gegen die Zielgruppen aus BRAND. Bewertet wird, ob die Richtigen erreicht wurden.
3. Resonanz danach: Interaktionsrate = (Reaktionen + Kommentare + Reposts) / Impressionen. Kommentare von Zielgruppen-Lesern wiegen mehr als Reaktionen.
4. Top und Flop mit Mechanismus begründen: warum hat der Hook getragen oder nicht.
5. Ableiten: höchstens drei Themen für die nächsten Beiträge (je Gegenthese plus Zielgruppe) und genau ein Test (eine Variable).

Grenzen:
- Nur gemessene Zahlen aus dem Export; keine Schätzungen, keine Benchmarks ohne Quelle.
- Unter zehn Beiträgen im Zeitraum sind Muster Hypothesen, keine Befunde.
- Anfragen aus LinkedIn bewertet `revenue-learning-loop`, nicht diese Auswertung.

Bericht: `.ai/memory/linkedin/auswertung-JJJJ-MM.md` mit Zeitraum, Zielgruppen-Fit, Top/Flop mit Begründung, drei Themen, ein Test. Neue Beiträge danach mit dem Gerüst oben.
