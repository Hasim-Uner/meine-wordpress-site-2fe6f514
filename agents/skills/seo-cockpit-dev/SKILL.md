---
name: seo-cockpit-dev
description: "Maintain the custom WordPress SEO output, IndexNow integration, and migration from the retired SEO Cockpit."
---

# SEO Cockpit Dev

Runtime entry points: `bash agents/skills/seo-cockpit-dev/scripts/print-focus.sh`. Migration contract: `docs/systems/seo-cockpit.md`.

- Keep title, meta, canonical, robots, and schema in their existing theme modules.
- Preserve the SEO fields in the editor and their stored values.
- Preserve the IndexNow key route, stored configuration, and queued submissions.
- Check stored WordPress options and cron hooks when adjusting the migration.

The final `npm run check` covers retirement fixtures and, for runtime changes, author-suffix redirects. End-to-end comparisons use the same site data on both revisions.
