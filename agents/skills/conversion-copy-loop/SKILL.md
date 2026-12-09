---
name: conversion-copy-loop
description: "Verbessere die Copy einer Route bis zum vereinbarten Qualitätsziel. Für belegbare Vorher/Nachher-Vergleiche und priorisierte Textkorrekturen."
---

# Conversion Copy Loop

Ziel ist eine Route ohne kritische Copy-Hürde. Halte den Ausgangsstand fest, wenn du eine Verbesserung belegen willst. Für eine Aussage zur Conversion-Wirkung braucht es Messdaten.

## Kriterien

Die Angebotslogik steht in `agents/skills/offer-funnel-intelligence/references/diagnosis.md`, die CRO-Kriterien in `agents/skills/wordpress-cro-content-design-audit/SKILL.md` und die Textkriterien in `agents/skills/seo-conversion-copywriting/SKILL.md`. Ein P0 im Angebot oder eine editorverwaltete Änderung bleibt als eigener Befund offen.

- Der Endstand der Route besteht `bash agents/skills/conversion-copy-loop/scripts/gate-check.sh /<route>/` (Exit 0). Kein P0 bleibt offen. Die Ampel kommt aus `review-route.sh`.
- Treffer aus `copy-check.sh` sind Hinweise. Behebe sie oder begründe, warum der Text stehen bleibt. P1/P2 erscheinen im Bericht.
- Bei einer externen Gegenprüfung gilt das [Kern-Gate](../agent-system-maintenance/references/adversarial-review.md). Ein gültiges Urteil mit Exit 0 schließt die Kritik ab. Befunde aus gültigen Urteilen mit Exit 1 brauchen eine Korrektur oder einen Gegenbeleg mit Repo-Pfad. Abgelehnte Kritik ist kein Abschluss.
- Zahlen ausschließlich aus `blocksy-child/inc/canon/`. Auf `/whitelabel-*` gelten die Ausnahmen aus `BRAND_AND_COPY.md`.

## Abschluss

Berichte Ausgangs- und Endstand, geänderte Dateien, begründete Ausnahmen und offene Punkte getrennt nach Repo und Manual WP in `.ai/memory/loop-<slug>.md`. Bei Stillstand, Rückschritt oder ausgeschöpftem Budget bleibt das Ziel offen. Höchstens drei Copy-Runden und zwei gesonderte Kritikrunden. Für Repo-Änderungen gilt die gemeinsame Abschlussprüfung aus `AGENTS.md`.
