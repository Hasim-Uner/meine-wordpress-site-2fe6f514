# Measurement Readiness

Run both repo checks:

```bash
python3 agents/skills/revenue-learning-loop/scripts/tracking-inventory.py
python3 agents/skills/revenue-learning-loop/scripts/outcome-contract-check.py
```

The inventory proves repo hooks/emitters exist. The outcome check verifies that
qualification and route of a Marktcheck request reach the CRM sales pipeline. Neither
proves external mappings, collection, consent or fresh production data.

Read Source Ownership / Event Contract in
[measurement-contract](measurement-contract.md). Verify external
mapping and fresh CRM statuses/attribution for the decision-critical signal.
A blocked outcome contract or missing mapping means `INSUFFICIENT`, not zero
conversions. The SEO Cockpit is retired: take requests and stages from the CRM
(`docs/systems/nexus-crm-sales.md`), demand from GSC. Distinguish GSC demand, CTA events, requests, qualified, progressed and won.
