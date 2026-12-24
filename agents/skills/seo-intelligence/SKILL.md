---
name: seo-intelligence
description: "Diagnose canonicals, indexing, ranking drift, query ownership and internal links in code or live; add, merge or retire public routes."
---

# SEO Intelligence

Resources by task:
- Keyword gaps / next topics, or a new page/post/cluster (ownership gate) → `seo-agent`
- Live canonical/indexing/redirect QA → `seo-live-qa`
- Period-over-period regression → `seo-drift`
- Internal link graph → `internal-linking-audit`
- Add, rename, merge or retire a public route → `route-lifecycle`
- Cockpit code → `seo-cockpit-dev`; page speed → `performance-marketing`

Hard rules:
- `docs/seo/query-ownership.csv` is canonical when ownership changes.
- Never invent GSC, rankings, volumes, clicks, or indexing state.
- Separate query ownership from CTA routing.

Deliverable: evidence-backed finding, exact affected routes, and only the necessary repo/admin actions.
