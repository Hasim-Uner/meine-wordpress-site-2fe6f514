---
name: conversion-copy
description: "Research buyer language, analyze reference copy and improve German conversion copy."
---

# Conversion Copy

Resources by task:
- Buyer language/evidence → `buyer-research`
- Write money-page/landing/service copy → `seo-conversion-copywriting`
- Iterative improvement loop → `conversion-copy-loop`
- Structural teardown of external/reference copy → `copy-anatomy`
- Print-Brief an Geschäftsführung / LinkedIn-Beitrag oder -Auswertung → `channel-copy`

Hard rules:
- Follow `docs/standards/BRAND_AND_COPY.md` when positioning/public copy is touched.
- Evidence beats invented persuasion claims.
- Preserve SEO intent while improving clarity and conversion.
- Amounts, deadlines and response times come from the canon helpers, in examples too.
  `bash scripts/lint-canon-drift.sh origin/main` shows blocked wording before the push.
- Visible text changed on a theme-rendered page: move its date in
  `hu_get_template_content_dates()`.
- Do not duplicate offer/funnel decisions owned by `offer-funnel-intelligence`.

Deliverable: finished copy or a precise copy decision grounded in evidence and route intent.
