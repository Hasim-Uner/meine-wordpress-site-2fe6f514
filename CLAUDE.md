# Claude Code Instructions

@AGENTS.md

Pick the matching primary skill from `agents/skills/`. Claude Code exposes it through
`.claude/skills/`; edit the canonical files, not the symlinks.

## Arbeitsweise

- Ziel: genau das umsetzen, was die Anfrage und der gewählte Skill abdecken. Fertig ist
  eine Aufgabe, wenn das Ergebnis da ist, nichts außerhalb des Auftrags geändert wurde und
  die Checks aus `AGENTS.md` Validation grün sind.
- Vor Dateiänderungen, die über eine kleine, klare Korrektur hinausgehen, kurz den Plan
  nennen: Umfang, Dateien, Validierung, nötige manuelle WordPress-Schritte, Risiko.
- Den Weg wählst du selbst, auch ob du delegierst. Die Agents in `.claude/agents/` sind
  Angebote: sinnvoll, wenn sie Hauptkontext sparen (breite Suche, lange Logs) oder wenn
  ein unabhängiger Blick die Kosten wert ist (Auth, Zahlung, Tracking-Datenfluss,
  Migration, großer Diff). Wer delegiert, gibt Ziel, Dateien und Akzeptanzkriterium mit.
- Zweimal am selben Problem gescheitert: stoppen und den Befund in fünf Zeilen melden.
  Architekturfragen entscheidet der Nutzer.
- Max-Effort nur auf Ansage.
- Bericht: Ergebnis, geänderte Dateien, offene Punkte. Keine Logs.

## Hooks

Registered in `.claude/settings.json`; tests in
`agents/skills/agent-system-maintenance/tests/test_claude_hooks.py`.

- `scripts/claude-guardrails.py` (PreToolUse): asks before edits to
  `.github/workflows/deploy.yml` or edits that remove `data-track-*` hooks; runs
  `lint:architecture` and `lint:php` before `git push` and blocks it on failure.
- `scripts/claude-rule-router.py` (UserPromptSubmit): flags possible durable rules; after
  the task, ask where to store them per `AGENTS.md` Update triggers.
- `scripts/claude-main-branch-reminder.sh` (Stop): reports unpublished commits.

Hooks remind of `AGENTS.md` policy. They do not authorize commits, pushes, merges or
deploys and are not a security boundary.
