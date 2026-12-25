# Sicherheitsblatt Website

Eine Seite für jeden Agenten: Was darf nie passieren, was ist in Ordnung, wann wird gefragt.
Das Blatt fasst zusammen. Regeln und Wortlaut stehen in `AGENTS.md` und den dort genannten
Quellen und gehen bei Widerspruch vor. Dieses Repo ist öffentlich: keine Interna eintragen.

## Darf nie passieren

| Was | Was es verhindert |
| --- | --- |
| Zugangsdaten, Schlüssel oder Kundendaten im Repo | Regel in `site-operations`, eigener Blick auf den Diff |
| Änderung live ohne grüne Prüfungen | GitHub: `main` nur über PR mit grünem `validate` |
| Verlauf von `main` überschreiben oder löschen | GitHub-Regel „Protect main“ |
| Anfragen gehen verloren | Formulartests je PR, montags echte Testanfrage (`anfrage-monitor.yml`) |
| Cookies, fremde Skripte, Pixel oder Analytics ohne ausdrücklichen Auftrag | Regel in `AGENTS.md`, Teilprüfung in den Browsertests |
| Falsche Preise, erfundene Zahlen, gesperrte Aussagen | `canon-guard`, `canon-drift`, Preistests |
| Rechtstexte durch Agenten geändert | Regel, Abweichungen nur melden |
| Echte Formularanfrage zum Testen ohne Ansage | Klickprüfung fängt alles Ausgehende ab |

## Ist in Ordnung, ohne Rückfrage

Von Haşim festgelegt, soweit nicht anders genannt am 25.12.2026:

- Klare Fehler beheben und Bestehendes verbessern: PR, grüne Prüfungen, Merge, live nachsehen,
  danach ein Satz.
- Kurzfristige Schwankungen bei Google durch den Umbau vom 24.12.2026 (Haşim, 24.12.2026).

## Vorher fragen

Neues Design, neue Texte und Artikel, Preise, Positionierung, Weiterleitungen (301), Geld,
Zugänge, Versand nach außen und alles, was sich schwer zurücknehmen lässt. Seiten mit laufender
SEO-Messung bekommen keine Optimierung, klare Fehler werden auch dort behoben.

## Wenn doch etwas passiert

Live-Zustand feststellen, dann Rücknahme per PR: `agents/skills/site-operations/references/deploy-incidents.md`.
