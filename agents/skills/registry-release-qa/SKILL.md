---
name: registry-release-qa
description: Run deploy and smoke-test QA whenever glossary or service registry data changes. Use when registry files, related routes, or sync behavior are edited.
---

# Registry Release QA

Use this skill when changes touch registry-backed routing or sync behavior.

## Affected routes

```bash
agents/skills/registry-release-qa/scripts/check_registry_changes.sh HEAD~1 HEAD
```

The script tells you whether the registry QA path applies and prints the mandatory smoke URLs.

## Post-deploy evidence

On the deployed revision, purge applicable page, CDN and object caches and trigger a frontend request so sync runs. Record the routing assertion, observability markers and a result for every printed smoke URL.

## Release criteria

- Registry observability values are present and plausible
- Routing assertion returns `pass: true`
- No link drift or incorrect fallback routing appears on required URLs
