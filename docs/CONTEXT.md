# Docs Context

Scope: durable documentation under `docs/`.

## Durable Docs

- `docs/architecture/`: system map, contracts and live status. `LIVE_STATUS.md` and
  `CONVERSION_ROUTING.md` are entry points; details sit in `live-status/` and
  `conversion-routing/`, one file per topic
- `docs/systems/`: operating docs for real systems
- `docs/decisions/`: durable decisions
- `docs/seo/` and `docs/ux/`: stable guidance

## Non-Durable Docs

- `docs/archive/`: retired systems and finished phases, not source of truth
- `docs/audits/`: historical audits, not source of truth
- `docs/references/`: supporting artifacts and snapshots
- Repetitive agent workflows belong in `agents/skills/`, not in a docs playbook

## Rules

- Do not create new fix logs, session plans, or temporary workaround notes here.
- If information is short-lived and session-specific, store it under `.ai/memory/`.
- If the content is procedural and reusable, promote it to a skill instead of another playbook.
- Read long docs by section: `npm run -s context -- /route/` lists the matching ones with
  line ranges. Size ceilings: `scripts/context-budget.py`.
- Keep `LIVE_STATUS.md` about current behavior and `SYSTEM_MAP.md` about system boundaries.
