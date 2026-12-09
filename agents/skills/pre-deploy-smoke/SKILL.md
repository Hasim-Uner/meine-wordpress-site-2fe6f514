---
name: pre-deploy-smoke
description: "Diagnose PHP, URL, escaping, asset and template issues in changed theme files before release."
---

# Pre-Deploy Smoke

Assess the changed theme files for release blockers.

## Smoke report

```bash
agents/skills/pre-deploy-smoke/scripts/smoke.sh
```

The script checks all changed PHP files, scans for common breakage patterns, and prints a PASS/FAIL summary.

## What It Checks

1. **PHP lint** — `php -l` on every changed `.php` file
2. **home_url() hygiene** — no hardcoded domain URLs in templates
3. **Escaping** — changed files use `esc_html`, `esc_attr`, `esc_url` (warns on raw `echo $`)
4. **Asset references** — CSS/JS files referenced in `enqueue.php` exist on disk
5. **Template integrity** — no unclosed PHP tags in template files

## Deliver

- PASS/FAIL per check category
- File paths and line numbers for every failure
- Clear "safe to push" or "fix before push" verdict
