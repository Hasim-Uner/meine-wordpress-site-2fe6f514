# Claude Code Instructions

@AGENTS.md

Pick the matching primary skill from `agents/skills/`. Claude Code exposes it through
`.claude/skills/`; edit the canonical files, not the symlinks.

Account skills such as `money-page`, `web-handwerk`, `flow` and `ki-check` are
cross-repo and do not know this repo. Here the primary skills,
`docs/standards/BRAND_AND_COPY.md` and the validators take precedence; use an
account skill only for craft the primary skill leaves open.

## Arbeitsweise

- Ziel: genau das umsetzen, was die Anfrage und der gewählte Skill abdecken. Fertig ist
  eine Aufgabe, wenn das Ergebnis da ist, nichts außerhalb des Auftrags geändert wurde und
  die Checks aus `AGENTS.md` Validation für die berührten Pfade grün sind.
- Vor Dateiänderungen, die über eine kleine, klare Korrektur hinausgehen, kurz den Plan
  nennen: Umfang, Dateien, Validierung, nötige manuelle WordPress-Schritte, Risiko.
- Den Weg wählst du selbst, auch ob du delegierst. Delegieren lohnt sich, wenn der Weg
  viel Kontext kostet, das Ergebnis aber klein ist, oder wenn unabhängige Teile parallel
  laufen können. Was du danach ohnehin selbst nachliest, kostet doppelt. Die Agents in
  `.claude/agents/` sind Angebote; ihre Beschreibungen sagen, wofür sie taugen. Wer
  delegiert, gibt Ziel, Dateien und Akzeptanzkriterium mit.
- `reviewer` lohnt sich einmal auf den fertigen Diff, nicht pro Schritt: bei Auth,
  Zahlung, Tracking-Datenfluss, DB-Migration, mehr als 10 geänderten Dateien oder auf Ansage.
- Zweimal am selben Problem gescheitert: stoppen und den Befund in fünf Zeilen melden.
  Architekturfragen löst eine Opus-Session, kein weiterer Versuch.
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
