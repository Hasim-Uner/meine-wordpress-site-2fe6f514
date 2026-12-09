# AGENTS.md

Global contract for agents in this repository.

## Context

Start small and load more only when the task needs it: this file, the local context of
the area you change, and the matching primary skill from `agents/skills/PRIMARY_SKILLS.txt`.

Local contexts:
- Theme/runtime: `blocksy-child/CONTEXT.md`
- PHP modules/registries: `blocksy-child/inc/CONTEXT.md`
- Shared sections: `blocksy-child/template-parts/CONTEXT.md`
- Durable docs: `docs/CONTEXT.md`
- Draft content: `content/CONTEXT.md`
- Agent/skill architecture: `agents/skills/CONTEXT.md`

A primary skill may delegate to its internal specialists. A later implementation phase
can hand off to its own primary owner.

## Canonical sources

- Public routes / route summaries: `llms.txt`
- Positioning / brand / public copy: `docs/standards/BRAND_AND_COPY.md`
- CTA routing: `docs/architecture/CONVERSION_ROUTING.md`
- SEO ownership: `docs/seo/query-ownership.csv`
- Live route/runtime status: `docs/architecture/LIVE_STATUS.md`
- Cross-system dependencies: `docs/architecture/SYSTEM_MAP.md`

Load a canonical source when the task touches its contract. Agent instructions reference
these sources instead of restating them.

## Skill routing

`agents/skills/` is the canonical store. Codex and Claude Code discover only the primary
skills mirrored in `.agents/skills/` and `.claude/skills/`.

- `agent-system-maintenance` — agent instructions, skill routing, context efficiency, skill tests.
- `frontend-system` — HTML, CSS, JS, accessibility, browser APIs, UI craft, motion.
- `seo-intelligence` — SEO triage, live QA, drift, internal links.
- `seo-cockpit-dev` — SEO output, IndexNow and the retired SEO Cockpit migration.
- `editorial-seo` — blog/archive/article UX, cornerstone content and editorial internal links.
- `conversion-copy` — buyer research, teardown, sales copy, iterative copy improvement.
- `offer-funnel-intelligence` — offer, proof, qualification, Marktcheck, funnel economics, retired-offer boundary.
- `conversion-architecture` — page CRO, route review, campaign landing pages.
- `wordpress-growth-architecture` — forms, lead routing, REST, CRM.
- `performance-marketing` — cross-site SEO/CRO/tracking audit and Core Web Vitals.
- `deploy-qa` — release smoke, registries, navigation migration and release gates.
- `revenue-learning-loop` — post-release evidence, KPI learning, keep/revert decisions.

Specialist skills are reached through their primary.

## Working with the repo

- Search before reading; read the relevant ranges of large files. Skip `node_modules`,
  `vendor`, `.build`, plans, historical audits, large references and binaries unless the
  task needs them.
- Temporary notes go to `.ai/memory/`, not to root-level scratch files.
- Ground claims in repo evidence. Analytics, rankings, keyword volumes, conversions and
  runtime state are reported only when measured, not estimated.

## WordPress/runtime rules

- Deployable runtime is `blocksy-child/`; do not move or rename it.
- `functions.php` stays a thin bootstrap; modules belong in `inc/`.
- Canonical/meta/schema/robots logic stays centralized.
- Use `home_url()` for internal URLs and escape output.
- Preserve `data-track-*` hooks on conversion surfaces.
- No frameworks (React/Vue/Angular), client-side routing, heavy libraries, analytics code,
  IDs, pixels, cookies or third-party scripts unless explicitly requested.
- Prefer vanilla JS, native browser APIs, progressive enhancement, feature detection and
  `prefers-reduced-motion`.

## Product boundaries

- Public role: WordPress Freelancer; connected expertise: technical SEO, tracking, conversion.
- Energy intent routes through the Solar/Wärmepumpe cluster and Marktcheck.
- Generic WordPress/tracking/CRO/technical-SEO intent routes to project enquiry.
- Agency intent routes to White-Label.
- SEO query ownership and CTA routing are separate contracts.
- Retired positioning, seat counters, deadlines, Shopify focus and site-wide Marktcheck
  routing stay retired.

Exact wording and route behavior live in the canonical sources.

## Validation

Quality control runs once, at the end of a coherent change, with deterministic checks:

```bash
npm run check
```

It selects checks from the diff (`-- --plan` previews, `--full` forces all; unknown paths
select the full suite). Before push or PR the run must include:

```bash
npm run lint:architecture
npm run lint:php
```

plus any CI script the routed skill names. A failing validator is fixed from its output,
not argued away in prose.

## Git / deploy

- One coherent intent per commit/PR.
- Prefer a PR for architecture, tracking contracts, REST contracts, schema, registries,
  deployment configuration or large theme changes.
- `main` may deploy production after CI passes.
- `.github/workflows/deploy.yml` changes only when deploy behavior is the task.
- After a merged PR, continue from updated `main`.

## Update triggers

Update the canonical source when its contract changes:
- runtime/route status → `docs/architecture/LIVE_STATUS.md`
- cross-system dependencies → `docs/architecture/SYSTEM_MAP.md`
- CTA routing → `docs/architecture/CONVERSION_ROUTING.md`
- positioning/public copy → `docs/standards/BRAND_AND_COPY.md`
- SEO ownership → `docs/seo/query-ownership.csv`
- repeatable agent workflow → primary skill or delegated specialist skill
