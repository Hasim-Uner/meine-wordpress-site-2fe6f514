@AGENTS.md

Claude Code discovers primary skills via `.claude/skills/` symlinks.
Optional roles in `.claude/agents/` are Explore, implementer, implementer-deep
and reviewer. Escalate architecture blockers to an Opus session.

## Hooks

`.claude/settings.json` registers the shared scripts in `scripts/`:
- `claude-guardrails.py` asks before deploy or tracking removals and checks pushes.
- `claude-rule-router.py` flags possible durable rules.
- `claude-main-branch-reminder.sh` reports pending work.

Hooks grant no permissions. Claude tests live in
`agents/skills/agent-system-maintenance/tests/test_claude_hooks.py`.
