# Failure patterns

Measured over 1,811 workflow runs from 2026-09-24 to 2026-12-24 (81 failed). Counts
are failed steps. Refresh them with
`agents/skills/agent-system-maintenance/scripts/skill-learnings.py`, not from memory.

## What turned red, and what prevents it

| Check | Failed steps | Usual cause | Before the push |
| --- | --- | --- | --- |
| Browser, navigation | 20 | Label or count in header, footer or 404 changed, spec still expects the old one | Change `scripts/tests/navigation-contract.php` and `navigation.spec.cjs` in the same commit |
| Browser, forms | 17 | Price or wording changed in the canon, spec holds the literal; calculator overflows with text at 200 % on 320/390 px | Search the old amount in `scripts/tests/`; look at 320 px with doubled text |
| Core checks | 17 | see below | `local-check.sh core` |
| PHPStan | 12 | see below | `local-check.sh analysis` |

Core checks in detail:

- `crawler-signals`: `llms.txt` is a snapshot of the rendered route index. Regenerate it with
  `php scripts/lint-entity-crawler-signals.php --write-llms`, never by hand. A new
  city in `areaServed` must also stand on the local page.
- `canon-drift`: reads added lines, docs and skills included. Typical hits are amounts
  written out instead of read from the canon, and blocked words. The list is
  `scripts/canon-forbidden-values.txt` plus the patterns in `scripts/lint-canon-drift.sh`.
- `theme-build`: route CSS redefines a core token of `system.css`, or literal values
  grew. After a cleanup, lower the baseline with
  `python3 scripts/audit-css-values.py --write-baseline`; never raise it to get green.
- `german-copy`: ASCII umlauts in added lines, JavaScript object keys included. Pick an
  English key instead.
- `theme-assets`: a file lost its last consumer. Delete the file.

PHPStan in detail:

- Variables that a template part receives from its includer: declare them with a
  `@var` block or read them from `$args`.
- Comparisons with a literal canon constant are "always true". Go through the getter.
- WordPress constants missing in the stubs (`OBJECT`, `ARRAY_A`): add the stub, no ignore.
- An ignored pattern that no longer matches must go from the baseline.

## Findings that exist only locally

A browser failure counts as local only if unchanged `origin/main` fails with the
same case in the same container. Prove it in a second worktree, then name the case in
the PR. CI stays the reference.

- `article-reader.spec.cjs`, "next reader wordpress-projekte-auslagern 1440": the scroll
  region does not overflow with the fonts of the container, so ArrowRight cannot move it.
- `solar-product.spec.cjs`, "solar reduced motion preserves an immediate price update":
  reported in earlier PRs, passed on 2026-12-24.

## Red only in production

`Live smoke test` runs after the upload. A red step there says nothing about whether the
code is live. That belongs to `site-operations`.
