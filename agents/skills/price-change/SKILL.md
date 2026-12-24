---
name: price-change
description: Change a public price, package scope or term in the canon and find every consumer, literal, check, schema entry and guard rule it touches.
---

# Price Change

Prices live in `blocksy-child/inc/canon/pricing-canon.php`. Before editing, list what
the price touches. The input is a constant or an amount:

```bash
python3 agents/skills/price-change/scripts/price-impact.py <HU_CONSTANT|amount>
```

Run it with the old amount again after the edit. What is left is either history or a miss.

## Order

1. The user releases the new amount and its date. Never derive a price.
2. Change the constant and note date and reason in its comment.
3. Read each consumer in context. The number follows the canon, but the sentence
   around it may no longer hold: comparisons, "ab", sums, sample invoices, scope, terms.
4. Checks that write the amount out: take it from the canon where the check is not
   meant to prove the released amount itself.
5. Block the old amount in `scripts/canon-forbidden-values.txt` with a context that
   leaves other products alone.
6. Regenerate `llms.txt` with `php scripts/lint-entity-crawler-signals.php --write-llms`.
7. Move the dates in `hu_get_template_content_dates()` for the pages whose text changed.

## Easy to miss

- Combined prices: calculator, intake end-to-end expectation, CRM values and mails use
  sums of several constants. A search for the single amount does not find them.
- Offer schema and visible text must show the same amount.
- `docs/architecture/CONVERSION_ROUTING.md` and `docs/standards/BRAND_AND_COPY.md` name
  the price ladder. Decision records in `docs/decisions/` stay as they were.
- Longer amounts change line breaks: look at 320 px and with text at 200 %.
- Offers already sent keep their price. Name the open ones as a manual step.

## Checks

`npm run test:pricing`, `npm run test:intake`, `npm run lint:canon` and the forms browser
suite, all part of the full `npm run check`.

## Deliver

Old and new amount with release date, touched surfaces, what stays on the old price on
purpose, and the pages to view after the deploy.
