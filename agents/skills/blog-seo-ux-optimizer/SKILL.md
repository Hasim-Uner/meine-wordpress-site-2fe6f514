---
name: blog-seo-ux-optimizer
description: "Improve blog index, category hubs and article UX, internal links and stale positioning on hasimuener.de."
---

# Blog SEO UX Optimizer

Use this skill for repo-owned blog work: `single.php`, `category.php`, blog header/related/author surfaces, category archive CSS, blog archive CSS, blog registry modules, and versioned Markdown under `blocksy-child/assets/content/blog/`.

## Blog inventory

```bash
sh agents/skills/blog-seo-ux-optimizer/scripts/blog-scan.sh
sh agents/skills/blog-seo-ux-optimizer/scripts/blog-link-map.sh
```

`blog-scan.sh` prints hits per file; open one surface with `--lines <path>`.

## Required Context

- Read `docs/standards/BRAND_AND_COPY.md`; do not duplicate its copy rules.
- Relevant browser standards are available in `modern-web-guidance`.
- For link equity, check `llms.txt` before adding or changing public URLs.

## Blog Strategy

- Blog supports the money pages that own each topic (`docs/architecture/CONVERSION_ROUTING.md`), not a generic magazine.
- Category archives are topic hubs: each needs a clear intro, useful internal links, and a next-step bridge.
- Single posts should connect to exactly useful next steps: category hub, matching money page, proof/case, and the CTA that route owns (Marktcheck only on energy topics).
- Internal anchors must describe the destination and intent; avoid generic "mehr erfahren" links.
- Old broad positioning must not survive in visible blog surfaces.

## Hard Rules

- Do not use user-facing `Growth Audit`, `Growth Partner`, `Growth Architect`, `WordPress Growth Operating System`, `WGOS`, or Shopify positioning. Keep internal IDs only when changing them would break legacy contracts.
- Do not add new CTAs before removing CTA drift.
- Do not move SEO/meta/schema logic out of centralized modules.
- Do not convert editor-owned content into templates unless the task explicitly asks.
- Keep UI changes scoped to blog surfaces; no global palette churn.

For single posts, consider the TOC, author bio, sharing, related content and mobile reading.

## Deliver

- `Repo changes`: exact files and behavior changed.
- `Manual WP`: editor/admin work that repo cannot safely own.
- `Validation`: scripts/checks run and live/deploy status if pushed.
