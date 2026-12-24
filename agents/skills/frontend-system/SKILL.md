---
name: frontend-system
description: "Build or review WordPress theme UI, CSS, vanilla JS, accessibility, motion and Core Web Vitals."
---

# Frontend System

Read `docs/architecture/CSS_ARCHITECTURE.md` before changing shared CSS architecture.

Resources by task:
- Standards/browser behavior → `agents/skills/modern-web-guidance/SKILL.md`
- Design system/layout/components → `agents/skills/b2b-design-system/SKILL.md`
- Craft/motion detail → vendored `emil-design-eng`, `animate`, `review-animations`, or `improve-animations`

Hard rules:
- WordPress/PHP-rendered HTML, vanilla JS, CSS, native browser APIs.
- New and migrated surfaces use `assets/css/system.css` as the canonical design core; route CSS contains only justified deltas.
- `design-system.css` and `--nx-*` are legacy compatibility. Do not create a new `--nx-*` consumer or expand an existing one unless the task is explicitly a migration prerequisite.
- Prefer the Gutachten tokens (`--papier`, `--tinte`, `--stempel`, `--s0`…`--s6`, motion tokens) when their semantics fit.
- Progressive enhancement, feature detection, accessible semantics, `prefers-reduced-motion`.
- No React/Vue/Angular/component libraries unless explicitly requested.
- Open only task-matching guidance/references.

Done means, because these broke most often:
- 320, 390 and 1440 px without horizontal overflow, also with text at 200 % and after every
  entrance animation has finished.
- Route CSS does not redefine a core token of `system.css`; new literal colours or radii use
  tokens. After a cleanup lower the baseline: `python3 scripts/audit-css-values.py --write-baseline`.
- A changed label, count or price is changed in its browser check in the same commit.

Deliver the UI change and its final `npm run check` result. For runtime changes, the theme build in that run covers CSS ownership, legacy tokens and literal values.
