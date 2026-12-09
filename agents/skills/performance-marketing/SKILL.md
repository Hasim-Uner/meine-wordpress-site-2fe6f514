---
name: performance-marketing
description: "Audit acquisition and conversion across routes, including SEO, CRO, tracking and Core Web Vitals."
---

# Performance Marketing

Trigger: repo-wide or multi-route audit spanning several acquisition/conversion
disciplines, or page-speed/CWV diagnosis. Keep this skill at the orchestration
layer; a single-domain task belongs to its own primary.

Audit checklist (modes: `full`, `seo`, `cro`, `content`, `tracking`, `offers`):

```bash
bash agents/skills/performance-marketing/scripts/render-checklist.sh full
```

Resources by task:
- Page speed, LCP/INP/CLS → `page-speed-audit`
- Depth in one domain → `seo-intelligence`, `seo-cockpit-dev`,
  `offer-funnel-intelligence`, `conversion-architecture`, `editorial-seo`,
  `wordpress-growth-architecture`

Project defaults:
- Positioning, offers and copy direction come from `docs/standards/BRAND_AND_COPY.md`
  and `llms.txt`; do not restate or invent offers here.
- RankMath is inactive: only legacy `rank_math_*` post-meta fallback remains in
  `blocksy-child/inc/seo-meta.php`. New content uses SCF (the `acf_*` API and
  `inc/acf.php` keep their names) plus theme-owned SEO output.
- Measurement is privacy-first. No consent banners, ad pixels or GA4/GTM runtime
  changes unless explicitly requested; keep measurement notes apart from code.
- Never invent analytics/ads data. Prefer deterministic measurements and existing
  scripts over qualitative guesses; do not touch live-critical files without an
  explicit, scoped task.

Identify weak or missing money pages from the route, offer, CTA and internal-link evidence.

Deliver `Critical`, `High leverage`, `Polish`, `Manual WordPress tasks`,
`Agent tasks / repo tasks`. Keep repo fixes apart from editor,
WordPress-admin, analytics and external-platform work.
