# Skills Context

Scope: `agents/skills/`.

## Architecture

`agents/skills/` contains two layers:

1. **Primary skills** — the only skills exposed to Codex/Claude discovery. They are listed in `PRIMARY_SKILLS.txt`.
2. **Internal specialist skills** — focused workflows, scripts, vendored references, and legacy helpers loaded only when a primary skill delegates to them.

The primary layer reduces router ambiguity without deleting working specialist logic.

Hard rules:
- Every skill directory has `SKILL.md`.
- `PRIMARY_SKILLS.txt` is the discovery allowlist and single source for public skill exposure.
- `.agents/skills/` and `.claude/skills/` contain relative symlinks only for primary skills.
- Never edit skill content through discovery symlinks.
- Keep `SKILL.md` short: trigger, delegation, first command/check, hard rules, deliverable.
- Put repeatable mechanics in scripts instead of prose. Scripts read runtime facts (routes, redirects, slugs) from their source; never copy them.
- A documented first command prints a summary that fits a tool-output window; line-level detail is opt-in per path (`--lines`). `test_first_command_budget.py` enforces the size.
- Cite functions or sections, never `file:line`; line numbers go stale with the next edit.
- Specialists do not route: no routing tables, no dispatcher chains. Out-of-scope work goes back to the owning primary. `npm run lint:skills` enforces ownership, this rule and that a primary names only specialists from its row below.
- Do not duplicate brand/copy/CTA/SEO ownership rules; reference canonical docs.
- Large references/guides are opt-in, never default context.

## Primary routing

Primary routes: see `AGENTS.md` Skill routing. This file only holds the delegation below.

## Internal delegation map

| Primary | Internal specialists |
| --- | --- |
| `agent-system-maintenance` | no mandatory delegate |
| `frontend-system` | `b2b-design-system`, `modern-web-guidance`, `emil-design-eng`, `animate`, `review-animations`, `improve-animations` |
| `seo-intelligence` | `seo-agent`, `seo-live-qa`, `seo-drift`, `internal-linking-audit`, `route-lifecycle` |
| `seo-cockpit-dev` | no mandatory delegate |
| `editorial-seo` | `blog-seo-ux-optimizer`, `pillar-cornerstone-writer`; `internal-linking-audit`, `modern-web-guidance` when the subtask needs them |
| `conversion-copy` | `buyer-research`, `seo-conversion-copywriting`, `conversion-copy-loop`, `copy-anatomy`, `channel-copy` |
| `offer-funnel-intelligence` | `price-change`; `buyer-research`, `modern-web-guidance` when the subtask needs them |
| `conversion-architecture` | `wordpress-cro-content-design-audit`, `route-conversion-review`, `landing-page-builder`, `route-lifecycle` |
| `wordpress-growth-architecture` | `client-preview`; `b2b-design-system` for included UI craft |
| `performance-marketing` | `page-speed-audit` |
| `deploy-qa` | `pre-deploy-smoke`, `registry-release-qa`, `navigation-migration` |
| `site-operations` | no mandatory delegate |
| `revenue-learning-loop` | no mandatory delegate |

## Specialist-only notes

- `emil-design-eng`, `animate`, `review-animations`, `improve-animations` are vendored from `emilkowalski/skills` (MIT). Keep them unchanged and refresh from upstream when needed.
- `modern-web-guidance` remains a versioned specialist reference. Retrieve only task-matching guidance; never load its guide tree wholesale.

## Writing skills

A skill states its goal, completion criteria, hard constraints and deliverable, and
leaves the path to the agent. Use one end-of-workflow check (ideally a script) instead
of verification after each step. Reach for model effort or a time budget before adding
instructions. Delegation to subagents is a judgment call, never a required step.

A guard may state a fact once. A skill suite that repeats labels, counts or amounts
from `scripts/tests/` breaks on every content change without finding anything; assert
the structure and read the values from the source.

Validation follows `AGENTS.md` Validation. Routing evaluations use
`agent-system-maintenance/references/benchmark.md`.
