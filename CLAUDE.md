# Claude Code Instructions

@AGENTS.md

Follow the shared contract's load order and select the matching canonical skill from
`agents/skills/` before implementation. Claude Code exposes those skills through
`.claude/skills/`; do not edit the symlinks or their targets through that path.

Account skills such as `money-page`, `web-handwerk`, `flow` and `ki-check` are
cross-repo and do not know this repo. Here the primary skills,
`docs/standards/BRAND_AND_COPY.md` and the validators take precedence; use an
account skill only for craft the primary skill leaves open.

## Working style

Change only what the request and the selected skill place in scope. For a
non-trivial change, name the plan in a few lines before editing (scope, change,
validation; manual WordPress/admin follow-ups and risk when they apply), so a
wrong direction is caught before files change. Done means the `AGENTS.md`
Validation checks for the touched paths pass.

## Claude Code hooks

Registered in `.claude/settings.json`; tests live in
`agents/skills/agent-system-maintenance/tests/test_claude_hooks.py`.

- `scripts/claude-guardrails.py` (PreToolUse) asks before edits to
  `.github/workflows/deploy.yml` or edits that remove `data-track-*` hooks, and
  runs `lint:architecture` plus `lint:php` before `git push`, denying it on failure.
- `scripts/claude-rule-router.py` (UserPromptSubmit) flags durable rules in a
  prompt; after the task, ask where to store them per `AGENTS.md` Update triggers.
- `scripts/claude-main-branch-reminder.sh` (Stop) reports unpublished commits and
  work left on a branch.

Hooks are reminders of the `AGENTS.md` policy, not authorization to commit,
push, merge, or deploy, and not a security boundary.

## Arbeitsweise & Token-Budget

Delegieren lohnt sich, wenn der Weg zum Ergebnis viel Kontext kostet, das
Ergebnis aber klein ist, oder wenn unabhängige Teile parallel laufen können.
Sonst selbst erledigen: Was du nach der Delegation ohnehin selbst nachliest,
kostet doppelt. Kleine, klare Änderungen (1–3 Dateien, Ursache bekannt) brauchen
keinen Subagenten.

- `Explore`: breite Suche über viele Dateien, Logs oder Testausgaben, wenn nur das Fazit zählt.
- `implementer`: fertiger Plan, dessen Umsetzung viel Dateikontext braucht, den du danach nicht mehr brauchst.
- `implementer-deep`: Ursache unklar und über mehrere Subsysteme verteilt, oder `implementer` ist zweimal an derselben Stelle gescheitert; Fehlversuche in den Auftrag.
- Scheitert auch der: stoppen, Befund in 5 Zeilen an mich. Architekturfragen löst eine Opus-Session, kein weiterer Versuch.
- `reviewer` einmal auf den fertigen Diff, nicht pro Schritt: bei Auth, Zahlung, Tracking-Datenfluss, DB-Migration, mehr als 10 geänderten Dateien oder auf Ansage.
- Max-Effort nie automatisch.
- Subagenten-Aufträge vollständig schreiben (Ziel, betroffene Dateien, Akzeptanzkriterium), damit sie nicht neu suchen müssen.
- Berichte an mich: Ergebnis, geänderte Dateien, offene Punkte. Keine Logs.
