---
name: wordpress-cro-content-design-audit
description: Deep CRO and conversion-copy audit of hasimuener.de pages — offer clarity, CTA hierarchy, proof, objections, section order and measurement readiness, grounded in the Blocksy child theme.
---

# WordPress CRO Content Design Audit

Goal: decide whether a page makes the right buyer understand the offer, trust the
mechanism, feel the cost of inaction and take the next step, and say exactly what to
change. This is a copy and conversion diagnosis, not visual polish.

## Inputs

Canonical sources: `docs/standards/BRAND_AND_COPY.md` (role, positioning, bans),
`docs/architecture/CONVERSION_ROUTING.md` (route role, audience, primary CTA), `llms.txt`.

`bash agents/skills/route-conversion-review/scripts/review-route.sh /<route>/` resolves a
route to its template. Audit a single route by default; sweep several pages only when the
task asks for it.

Classify each page as editor-driven wrapper, hardcoded template, shared partial or
helper-driven copy. That decides whether a fix belongs in Git, the WordPress editor, or both.

## Lenses

Copy diagnosis comes before design polish.

1. **First-screen clarity** — who it is for, which business problem changes, the
   mechanism, the next step, the strongest proof before scroll. Message match: the H1
   continues the exact promise of each main inflow (ad, acquisition mail, post, query);
   a break here caps everything downstream.
2. **Buyer language** — Geschäftsführer/Vertriebsleiter language over marketing language;
   abstractions translated into loss, risk, control, time, cost, lead quality, sales capacity.
3. **Offer architecture** — follows the route's role and primary CTA; the Marktcheck
   ladder belongs to energy routes only. No equal service tiles, feature catalogs or
   generic agency positioning.
4. **CTA hierarchy** — one primary action per decision zone; secondary links support
   trust or segmentation; labels say what the visitor receives.
5. **Proof density** — claims carry numbers, mechanism, constraints, named cases,
   before/after contrast or precise limits. One strong proof surface beats scattered fragments.
6. **Objections** — cost, timeline, risk, handoff, data ownership, lock-in, existing
   website, qualification, what happens after submission.
7. **Friction and scan path** — a busy buyer understands the page in about 20 seconds;
   cut duplicate framing, ornamental metaphors, repeated claims, unclear gateways.
8. **Measurement readiness** — key CTAs, qualifiers, accordions, proof links, sticky CTAs
   and form handoffs have stable tracking hooks, and the conversion fires once per real
   submission. Click IDs (`gclid`, `gbraid`/`wbraid`, `fbclid`, `msclkid`) follow
   `docs/architecture/PRIVACY.md` section "Herkunft", as three separate cases:
   - (a) direct load of the form page with `?gclid=TEST123`, then submit: the click ID
     is in the lead payload;
   - (b) arrival via a previous page without consent: a missing click ID is documented
     behavior (NexusCore reads the form page URL only at submit), not a finding;
   - (c) cross-page attribution: assess only if the consent flag is active per PRIVACY.md.
   Click IDs belong to the CRM attribution contract, not to analytics parameters
   (`agents/skills/revenue-learning-loop/references/measurement-contract.md`).

## Evidence limits

- State the data first: inflow with a sample ad/mail, sessions and inquiries for the last
  14–30 days, device split, and what was missing.
- Below roughly 1,000 sessions or 30 inquiries in the window (rule of thumb, not a
  statistical threshold), rank by first-principles friction and say the data cannot
  separate a real problem from noise.
- Give direction and rank, not a percentage lift for a single change.
- If the problem sits upstream (audience, offer, inflow), say so and stop: a page rebuild
  does not repair a broken offer.
- Proven numbers stay only when the referenced case or canon supports them.

## Deliverable

A prioritized report with `Critical`, `High leverage`, `Copy rewrites` (replacement copy),
`Repo changes`, `Manual WordPress tasks`, `Measurement tasks`, `Do not touch` and
`Could not check`. Each finding names route or file, issue, why it hurts conversion,
replacement or action, and priority `P0`–`P2`. Default fix order: hero and first proof →
first three scroll stops → CTA and form handoff → objections → proof → consistency → polish.

Done when every finding has evidence or is marked as an assumption, and edits (if any)
list the changed files and the editor-owned sections that still need manual follow-up.
