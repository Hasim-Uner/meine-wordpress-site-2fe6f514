---
name: wordpress-growth-architecture
description: "Implement or repair WordPress forms, REST intake, CRM contracts, lead routing, attribution and password-protected client previews. Pure visual work belongs to frontend-system."
---

# WordPress Growth Architecture

Own the path from a native theme form through first-party REST to CRM and handoff.

## Load by surface

- Forms, submit JS, REST or CRM payloads: [intake-contract](references/intake-contract.md).
- Attribution fields or storage: also read [attribution](references/attribution.md).
- CTA destinations or external integration: [routing-handoffs](references/routing-handoffs.md).
- Repo/editor ownership uncertainty: [hybrid-change-map](references/hybrid-change-map.md).
- Password-protected client draft on the own domain → `client-preview`.
- Implementation and validation: [delivery-validation](references/delivery-validation.md).

## Invariants

- Native theme forms, first-party REST and CRM own lead capture. No third-party
  form plugins or direct browser submissions to external services.
- Preserve accepted fields, consent, source/status/segment values and attribution.
  Update server validation, frontend and spec together; breaking migration needs
  explicit authorization. External booking follows a successful CRM write.
- Keep cached anonymous forms resilient: stable page config, no stale HTML nonces,
  safe retries, duplicate-submit and network-failure handling.
- Public intake requires validation, sanitization, rate limits and spam protection;
  privileged actions require authorization. Escape output and keep diagnostics private.
- Preserve the existing consent/privacy boundaries. No new pixels, persistent
  attribution cookies or external configuration without an explicit request.
- Read canonical routing/dependency docs when their contracts are touched.

`b2b-design-system` covers UI craft when the change includes a form surface.
Pure visual requests start at `frontend-system`; copy requests at `conversion-copy`.

Deliver: verified data path, payload compatibility, checks and any separate
WordPress/editor or external follow-ups. Never claim success without verifying
CRM persistence, cache behavior and the consent boundary.
