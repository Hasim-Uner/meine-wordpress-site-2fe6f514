---
name: route-lifecycle
description: Add, rename or retire a public route of the theme, including provisioning, meta, schema, llms.txt, query ownership, redirects, 410 and internal links.
---

# Route Lifecycle

A route lives in many files, and CI only guards some of them. The script reads the
registries of the theme and shows what is missing or left over:

```bash
python3 agents/skills/route-lifecycle/scripts/route-surfaces.py <slug>
python3 agents/skills/route-lifecycle/scripts/route-surfaces.py <slug> --retired
```

## New route

Settle before writing code: which query does the page own
(`docs/seo/query-ownership.csv`), who loses it, and which CTA applies
(`docs/architecture/CONVERSION_ROUTING.md`). No free query and no campaign means an
existing page gets a section instead.

- Template plus entry in `nexus_get_provisioned_pages()`. The theme then creates the
  page on deploy. A template without the entry needs manual work in WordPress.
- Route key in `hu_get_commercial_route_map()` once anything links to it. Links use
  the key, not a path.
- At least one contextual link from an existing page; footer and `llms.txt` do not
  count as internal linking.
- Regenerate `llms.txt`; it is a rendered snapshot.

## Changed route

A visible change of text, title, schema or links moves the date in
`hu_get_template_content_dates()`. Pure CSS does not.

## Renamed or retired route

- One target that answers the same question → 301 with one hop. No such target → 410
  in `nexus_get_retired_gone_paths()`. The home page is not a fallback target.
- Check clicks and backlinks first and name period and source in the PR. No data is a
  finding, not a zero.
- Remove the provisioning entry, or the page comes back.
- Delete template, route CSS and tests in the same PR. A shared stylesheet goes with
  its last consumer; `python3 scripts/audit-theme-assets.py` finds orphans.
- Point internal links at the final target, including articles in
  `blocksy-child/assets/content/`.
- Move the query in `docs/seo/query-ownership.csv` to its new owner.

## Hard rules

- Confirm with the user before removing an indexed route or a conversion hook.
- Pages stored in WordPress are drafted or removed by hand; list that step.
- Status in `LIVE_STATUS.md` replaces the old line. No history in that file.

## Deliver

The decision (owner query, CTA, 301 or 410 with reason), script output with nothing
unexplained, manual WordPress steps, and the URL to check after the deploy.
