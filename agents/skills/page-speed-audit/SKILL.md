---
name: page-speed-audit
description: Audit and fix Core Web Vitals and Lighthouse performance issues. Use when optimizing page speed, fixing LCP/CLS/INP, removing unused CSS/JS, or preparing for a performance push.
---

# Page Speed Audit

Use this skill to find and fix performance bottlenecks in the Blocksy child theme.

## Measurement

```bash
node agents/skills/page-speed-audit/scripts/ladezeit.cjs /route/ [/route/ …]
```

Median of three uncached phone loads with slow 4G and a four times slower CPU. About 15 seconds
per route. PageSpeed Insights without an API key is over its daily quota; field data are open.

## Budget

Per route, checked by the script (exit 1 when exceeded):

| Value | Limit | Measured 2026-12-25, 21 routes |
| --- | --- | --- |
| LCP | 2.0 s | 0.92 to 1.50 s, `/webdesign-hannover/` 2.44 s |
| CLS | 0.1 | up to 0.084, `/solar-waermepumpen-leadgenerierung/` 0.123 |
| Transfer | 500 KB | 225 to 475 KB |

A change may not push a route over the limit. When working towards the budget: at most three
rounds per route, each with a measured gain, then report what is left and why. Routes in a
running SEO measurement stay untouched. Never raise a limit to get green.

## Audit Scope

1. **LCP** — Largest Contentful Paint (limit: budget above)
2. **CLS** — Cumulative Layout Shift (target < 0.1)
3. **INP** — Interaction to Next Paint (target < 200ms)
4. **Unused CSS/JS** — bytes wasted by unused code
5. **Image optimization** — format, sizing, lazy-load
6. **Font loading** — self-hosted, preload, display swap

## Fix Patterns

- Unused CSS: isolate and remove from `style.css` or split into conditional loads via `enqueue.php`
- LCP images: add `fetchpriority="high"`, remove `loading="lazy"` on above-fold
- Fonts: already self-hosted in `blocksy-child/fonts/` — verify `font-display: swap` in `fonts.css`
- JS: defer or remove non-critical scripts in `enqueue.php`

## Deliver

- Prioritized fix list with file paths and line numbers
- Before/after metrics as measured values with a named run (tool, device/profile); without a measurement, label them explicitly as unverified estimates
- Files touched and rationale for each change
