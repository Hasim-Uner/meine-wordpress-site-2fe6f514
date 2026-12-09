---
name: buyer-research
description: "Käufersprache, Kaufanlässe und Einwände für Solar, PV, Wärmepumpe, Energie und SHK aus Gesprächen, CRM und Marktquellen ableiten. Direkte Belege, Proxy und Hypothesen unterscheiden."
---

# Buyer Research

Research buyer reality before changing offers or copy. Produce an evidence
ledger and synthesis; do not write the landing page in this skill.

## Evidence inventory

```bash
python3 agents/skills/buyer-research/scripts/evidence-check.py --inventory
```

The inventory distinguishes an empty validated VoC canon from missing raw data.
If WordPress CRM data is in scope, run `scripts/harvest-voice-of-customer.sh` on
the server with WP-CLI; it writes sensitive raw material only to `.ai/memory/`.

## Decision and evidence

Name the buyer role, segment, decision and what evidence would change it. Ground positioning in `docs/standards/BRAND_AND_COPY.md` and buyer language in `docs/standards/VOICE_OF_CUSTOMER.md`.

Keep a semicolon CSV ledger at `.ai/memory/buyer-evidence-YYYY-MM-DD.csv` using `references/evidence-standard.md`. Prospects, lost leads, interviews, emails, sales calls and Marktcheck answers can all be direct sources. Public statements by identifiable buyers can inform hypotheses. Competitor pages and industry press are market language.

A deliverable ledger passes `python3 agents/skills/buyer-research/scripts/evidence-check.py .ai/memory/buyer-evidence-YYYY-MM-DD.csv`. Show contradictions and bias alongside the segment synthesis. Only manually reviewed, anonymized, verbatim `direct_voc` is eligible for the canon, and promotion requires explicit authorization. A paraphrase remains a `direct_note` hypothesis and is never reconstructed as a quote.

## Case Study / Proof Asset

When the task turns raw data (CRM or tracking export, canon values) into a case
study or proof asset, load `references/case-study-engineering.md`, keep a claim
ledger in `.ai/memory/case-<slug>-YYYY-MM-DD.csv` and validate it:

```bash
python3 agents/skills/buyer-research/scripts/case-proof-check.py \
  .ai/memory/case-<slug>-YYYY-MM-DD.csv --brief
```

Public numbers come only from the canon; a new one needs a separate authorized
canon task first. The brief supports subsequent copy decisions.

## Hard Rules

- Never invent, smooth, merge, or back-translate a quote.
- Never call proxy, competitor, industry, search, or agent-generated language
  Voice of Customer.
- A proxy finding never removes a `[KUNDENSPRACHE FEHLT: ...]` marker.
- Keep names, companies, emails, phone numbers, and raw CRM exports out of Git.
- Do not combine Solar/PV, Wärmepumpe, Energie, and SHK segments when their
  evidence differs.
- Count one person as one independent source, even across several channels or
  evidence rows.
- Treat frequency labels as research confidence, not statistical prevalence.
- A raw quote may contain a banned term; that does not make the term publishable.
- Do not fabricate numbers, results, guarantees, personas, or awareness stages.
- Do not recommend A/B tests before obvious clarity and qualification debt is
  resolved or before the required traffic and conversion volume is known.

## Deliver

- `Evidence ledger` — validated source-level register, kept gitignored
- `Theme map` — frequency × intensity × evidence quality, split by segment
- `Buyer language` — direct quotes separate from direct notes, proxy phrases,
  and market terms
- `Decision map` — triggers, JTBD, alternatives, objections, anxieties, criteria
- `Confidence and gaps` — what is known, hypothesized, contradicted, or missing
- `Handoff brief` — implications for offer, funnel, landing page, proof, and copy
- `Promotion list` — direct quotes eligible for manual VoC review; never auto-copy
- `Case brief` — only for case/proof tasks: validated claim ledger plus brief skeleton
