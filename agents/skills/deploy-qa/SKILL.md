---
name: deploy-qa
description: "Assess release readiness, registry changes and navigation migrations."
---

# Deploy QA

Resources by task:
- General pre-deploy checks → `pre-deploy-smoke`
- Glossary/service-registry release → `registry-release-qa`
- Header/menu/navigation migration → `navigation-migration`

Release evidence comes from the final `npm run check` and any required live observations.

Hard rules:
- A failing deterministic gate blocks release.
- Do not change deploy workflow unless deploy behavior is explicitly in scope.
- Report manual WordPress/admin follow-ups separately from repo checks.

Deliverable: pass/fail release evidence and exact blockers.
