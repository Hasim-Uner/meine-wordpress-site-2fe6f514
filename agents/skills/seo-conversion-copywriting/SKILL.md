---
name: seo-conversion-copywriting
description: "Deutsche Conversion-Copy für Money-Pages, Leistungsseiten und Landingpages schreiben oder schärfen, einschließlich Hero, CTA, FAQ, Proof und Metadaten."
---

# SEO & Conversion Copywriting

## Quellen

1. `docs/standards/BRAND_AND_COPY.md` — Positionierung, Ton, Hard Bans
2. `blocksy-child/inc/canon/messaging-canon.php` — kundenseitig gesperrte Begriffe
3. `blocksy-child/inc/canon/e3-proof-canon.php` — die einzige Quelle für
   Ergebniszahlen. Preise stehen in `pricing-canon.php` daneben, Such- und
   GSC-Zahlen in `seo-research/<periode>/reports/`.
4. `docs/standards/VOICE_OF_CUSTOMER.md` — Kundensprache, sofern gefüllt. Fehlt
   sie für die Aussage, gilt der Belegmarker. Proxy-Evidenz ersetzt
   keine direkte Kundenstimme und hebt keinen Belegmarker auf.
5. Die Zielseite selbst, dazu `llms.txt` für Route und CTA-Ziel

## A — Harte Regeln

- Keine erfundenen Zahlen, Referenzen oder Kundenergebnisse.
- Keine Garantien, keine Aussagen zu Rechtskonformität, keine absoluten
  Versprechen. Technische Tatsache statt Rechtsurteil: „läuft ohne Cookies" ja,
  „DSGVO-konform" nein.
- Belegbare Zahlen stehen ausschließlich in den Canon-Dateien oben. Was dort
  nicht steht, wird nicht geschrieben, sondern als `[BELEG FEHLT: Aussage]`
  markiert und offen zurückgemeldet.
- Für Kundensprache gilt dasselbe: Ist `VOICE_OF_CUSTOMER.md` leer oder deckt
  die Aussage nicht ab, wird die Formulierung nicht erfunden, sondern als
  `[KUNDENSPRACHE FEHLT: Aussage]` markiert. Eine geratene Kundenstimme ist
  genauso wertlos wie eine geratene Zahl.
- Keine Kundennamen. Neu geschriebene Copy beschreibt anonymisiert: Gewerk,
  Größenordnung, Ausgangslage. (Bestehende freigegebene Cases zu entfernen ist
  eine eigene Entscheidung, keine Nebenwirkung dieser Regel.)
- Fachliche Einschränkungen und Nachteile offen benennen. Eine genannte Grenze
  qualifiziert vor; eine verschwiegene kostet den Termin später.

## B — Handwerk

- Mache Problem, Ursache und Lösung nachvollziehbar. Beleg und Einwand führen zur nächsten Entscheidung.
- Erst für Menschen, dann für Suchmaschinen. Suchintention und primäres Keyword
  bestimmen Thema, H1 und Einstieg. Wiederholt wird ein Keyword nur, wenn der
  Satz es ohnehin braucht.
- Nutzen konkret mit wirtschaftlicher Folge: was sich ändert, woran der Betrieb
  es merkt, was es kostet oder spart.
- Tragende Überschriften. Wer nur die H2 liest, kennt die Argumentation. Keine
  Etiketten wie „Unsere Leistungen".
- Eine Handlungsaufforderung pro Entscheidungszone. Das Label sagt, was der
  Besucher bekommt, nicht was er tut.
- Natürliche deutsche Sätze, keine KI-, Marketing- oder Agenturfloskeln
  (ganzheitlich, maßgeschneidert, passgenau, innovativ, nahtlos, aus einer Hand,
  Ihr Partner für). Ein Satz, der auf jeder Wettbewerberseite stehen könnte, ist
  noch nicht fertig.

## C — Prüfung vor Abschluss

```bash
agents/skills/seo-conversion-copywriting/scripts/copy-check.sh
```

Nutze die Hinweise zu Zahlen, Versprechen, Floskeln und Belegmarkern für die Abschlussbewertung. Fehlende Voraussetzungen, Nachteile oder Einschränkungen erfordern fachliches Urteil.

## Deliver

- Fertige Copy je Abschnitt, in der Reihenfolge der Seite
- Liste der offenen `[BELEG FEHLT: …]`- und `[KUNDENSPRACHE FEHLT: …]`-Marker:
  was geliefert werden muss, damit die Aussage stehen bleiben darf
- Trennung `Repo` (Template/Partial) und `Manual WP` (Editor-Copy)
- Meta-Title und -Description, wenn die Seite eine eigene Route hat
