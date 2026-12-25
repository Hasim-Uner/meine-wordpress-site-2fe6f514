# AGENTS.md

## Context

Start with `npm run -s context -- <target>`, where the target is a `/route/`, a file or a
term. It lists template, assets, modules, tests and the matching doc sections with line
ranges. Read those ranges, not whole canonical docs; `--read` prints them.
Then use the relevant local context and primary skill (`agents/skills/PRIMARY_SKILLS.txt`).
Load more only as needed.

- Theme/runtime: `blocksy-child/CONTEXT.md`
- PHP modules/registries: `blocksy-child/inc/CONTEXT.md`
- Shared sections: `blocksy-child/template-parts/CONTEXT.md`
- Durable docs: `docs/CONTEXT.md`
- Draft content: `content/CONTEXT.md`
- Agent/skill architecture: `agents/skills/CONTEXT.md`

Repo skills, the brand standard below and validators take precedence over account
skills. Use account skills only for gaps.

## Canonical sources

- Public routes / route summaries: `llms.txt`
- Positioning, brand and public copy: `docs/standards/BRAND_AND_COPY.md`
- CTA routing: `docs/architecture/CONVERSION_ROUTING.md` (rules, route table; details in
  `conversion-routing/`)
- SEO ownership: `docs/seo/query-ownership.csv`
- Live route/runtime status: `docs/architecture/LIVE_STATUS.md` (index of `live-status/`)
- Cross-system dependencies: `docs/architecture/SYSTEM_MAP.md`

Load only sources whose contracts the task touches.

## Skill routing

Edit `agents/skills/`. Only primaries appear in `.agents/skills/` and `.claude/skills/`.
Reach specialists through their primary.

- `agent-system-maintenance` — agent instructions, skill routing, context efficiency, skill tests.
- `frontend-system` — HTML, CSS, JS, accessibility, browser APIs, UI craft, motion.
- `seo-intelligence` — SEO triage, live QA, drift, internal links, adding or retiring routes.
- `seo-cockpit-dev` — SEO output, IndexNow and the retired SEO Cockpit migration.
- `editorial-seo` — blog/archive/article UX, cornerstone content and editorial internal links.
- `conversion-copy` — buyer research, teardown, sales copy, iterative copy improvement.
- `offer-funnel-intelligence` — offer, price changes, proof, qualification, Marktcheck, funnel economics, retired-offer boundary.
- `conversion-architecture` — page CRO, route review, campaign landing pages.
- `wordpress-growth-architecture` — forms, lead routing, REST, CRM, protected client previews.
- `performance-marketing` — cross-site SEO/CRO/tracking audit and Core Web Vitals.
- `deploy-qa` — release smoke, red CI, registries, navigation migration and release gates.
- `site-operations` — live state, red deploy, missing inquiries, rollback, post-merge check.
- `revenue-learning-loop` — post-release evidence, KPI learning, keep/revert decisions.

## Working with the repo

- Done means the requested result, no unrelated changes and green checks per Validation.
- Beyond a small, clear fix, state scope, files, checks, manual WordPress steps and risk
  before editing.
- Search first, read relevant ranges. Skip dependencies, builds, lockfiles, binaries,
  changelogs, plans, historical audits, memory and large references unless needed.
- Delegate only if it saves work. Give the goal, files and acceptance criteria.
  Consider one review of the finished diff for auth, payments, tracking data flow,
  DB migrations, >10 changed files or on request. Visible changes always get one (Validation).
- After two failed attempts at the same problem, stop and report findings in five lines.
- Maximum effort only on request. Report outcome, changed files and open issues. No logs.
- Keep temporary notes in `.ai/memory/`. Ground claims in repo evidence.
  Report only measured analytics, rankings, search volumes, conversions and runtime state.

## WordPress/runtime rules

- Deployable runtime is `blocksy-child/`; do not move or rename it.
- `functions.php` stays a thin bootstrap; modules belong in `inc/`, new ones under 900 lines.
  How to split a large one: `blocksy-child/inc/CONTEXT.md`.
- Canonical/meta/schema/robots logic stays centralized.
- Use `home_url()` for internal URLs and escape output.
- Preserve `data-track-*` on conversion surfaces. Confirm before removing hooks.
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

Run `npm run check` once on the final diff (`-- --plan` previews, `-- --full` runs all).
Unknown paths select all checks, architecture, PHP and skill lints included. Do not run
those separately. Fix failures from the printed log tail; the full log path is next to it.
Visible changes, except pure wording fixes, also need the click check and a second agent
(`deploy-qa`). Overview of hard limits: `docs/standards/SICHERHEITSBLATT.md`.
If the doctor rejects the toolchain (cloud containers), run
`bash agents/skills/deploy-qa/scripts/local-check.sh`; a version note is no reason to skip.

## Git / deploy

- One coherent intent per commit/PR.
- Clear defects and improvements to existing pages need no approval: fix, open a PR, merge on
  green checks, verify live, then report in one sentence. Ask first for new design, new copy or
  articles, prices, positioning, retired-boundary
  changes, redirects, money, access, anything sent outside and anything hard to reverse.
  Never edit legal texts, report deviations. Routes in a running SEO measurement get defect
  fixes only. This repo is public: no credentials, customer data or internals.
- Prefer a PR for architecture, tracking contracts, REST contracts, schema, registries,
  deployment configuration or large theme changes.
- `main` may deploy production after CI passes.
- Confirm before editing `.github/workflows/deploy.yml`, only for deploy tasks.
- After a merged PR, continue from updated `main`.

## Update triggers

Update the corresponding Canonical source above when its contract changes. Replace the
outdated paragraph instead of appending a dated one.
Keep repeatable agent workflows in the owning primary or delegated specialist skill.
