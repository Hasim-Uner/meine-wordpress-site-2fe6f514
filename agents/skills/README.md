# Agent Skills

This directory is the canonical store for repo-specific agent skills.

The router sees only the reduced public surface listed in `PRIMARY_SKILLS.txt`. Focused implementation workflows remain here as internal specialists and are loaded only through a primary skill.

## Discovery

- Canonical content: `agents/skills/`
- Codex discovery: `.agents/skills/`
- Claude Code discovery: `.claude/skills/`

The two discovery directories contain symlinks only for primary skills. Do not edit through them.

## Routing

Routing follows `AGENTS.md` Context and Skill routing. `agents/skills/CONTEXT.md`
holds the primary-to-specialist map.

## Why specialists remain

Specialist skills keep tested scripts, narrow workflows, vendored upstream material, and route-specific knowledge without forcing every agent host to discover all of them. This preserves capability while reducing routing ambiguity and default context.

## Agent-system checks

Local prerequisites: Bash, Python 3, PHP and ripgrep (`rg`). CI installs ripgrep when missing.

- `npm run lint:skills`: public entrypoint budgets, links in all skills, no `file:line` references into the repo, specialist ownership (CONTEXT.md delegation map), primaries name only their own specialists, no routing inside specialists, no paths to deleted skills, benchmark fixture validity.
- `npm run test:skills`: all specialist regression suites, with full logs only on failure. Includes the output budget for every runnable first command documented in a `SKILL.md` and a scan for cited files and theme functions that no longer exist.
- `python3 agents/skills/agent-system-maintenance/scripts/skill-learnings.py`: counts for the [learning review](agent-system-maintenance/references/learning-review.md).
- `npm run benchmark:agents -- --prompts`: blind routing prompts for independent host runs.

For measured comparisons use [the benchmark protocol](agent-system-maintenance/references/benchmark.md).
Static checks do not prove agent behavior or token savings. Host ignore-file behavior
must be verified in the host; the architecture guard only checks recorded patterns.
