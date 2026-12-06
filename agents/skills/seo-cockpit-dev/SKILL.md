---
name: seo-cockpit-dev
description: "Maintain the custom WordPress SEO output, IndexNow integration, and migration from the retired SEO Cockpit."
---

# SEO Cockpit Dev

Run `bash agents/skills/seo-cockpit-dev/scripts/print-focus.sh` for the runtime entry points and read the matching sections of `docs/systems/seo-cockpit.md`.

- Keep title, meta, canonical, robots, and schema in their existing theme modules.
- Preserve the SEO fields in the editor and their stored values.
- Preserve the IndexNow key route, stored configuration, and queued submissions.
- Check stored WordPress options and cron hooks when adjusting the migration.

Run `bash agents/skills/seo-cockpit-dev/tests/run-retirement-tests.sh` for changes to the cleanup and `npm run test:permalinks` for author-suffix redirects. For end-to-end verification compare the same site data on both theme revisions.
