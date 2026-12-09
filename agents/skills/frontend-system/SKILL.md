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

Deliver the UI change and its final `npm run check` result. For runtime changes, the theme build in that run covers CSS ownership, legacy tokens and literal values.
