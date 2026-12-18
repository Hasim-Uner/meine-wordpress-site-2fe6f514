# Etappe 2 · Vorher und nachher

**Links** steht der Stand von `main` bei `43787eb`, **rechts** derselbe Seiteninhalt mit dem neuen `system.css`. Verglichen wurden lokale Kopien der neun A-Seiten mit denselben Bildern, Schriften und Skripten. Die Messanzeigen der Website ändern sich bei jedem Aufruf. Der [Plan aus Etappe 1](../feinschliff-plan-2026-12.md) ordnet die seitenspezifischen Ausnahmen ein.

Am deutlichsten ist der Wechsel auf Start und White-Label. Der Primärbutton hat jetzt auch auf dunklem Grund eine Fläche in `#b8420f` und weiße Schrift (Kontrast 5,49∶1). Die kürzeren Vorspänne auf Webdesign und Agentur entstehen durch den gemeinsamen Textgrad. Der Wortlaut bleibt gleich.

## Start · Webdesign · WooCommerce

Von oben nach unten folgen Start, Webdesign und WooCommerce.

![Desktop bei 1440 × 960 px, jeweils vorher und nachher für Start, Webdesign und WooCommerce](fundament-1-1440.jpg)

<details>
<summary>Mobil bei 390 × 844 px</summary>

![Mobil, jeweils vorher und nachher für Start, Webdesign und WooCommerce](fundament-1-390.jpg)

</details>

## WordPress-Agentur · Wartung · White-Label

Von oben nach unten folgen WordPress-Agentur, Wartung und White-Label.

![Desktop bei 1440 × 960 px, jeweils vorher und nachher für WordPress-Agentur, Wartung und White-Label](fundament-2-1440.jpg)

<details>
<summary>Mobil bei 390 × 844 px</summary>

![Mobil, jeweils vorher und nachher für WordPress-Agentur, Wartung und White-Label](fundament-2-390.jpg)

</details>

## Kontakt · Referenzen · Über mich

Von oben nach unten folgen Kontakt, Referenzen und Über mich.

![Desktop bei 1440 × 960 px, jeweils vorher und nachher für Kontakt, Referenzen und Über mich](fundament-3-1440.jpg)

<details>
<summary>Mobil bei 390 × 844 px</summary>

![Mobil, jeweils vorher und nachher für Kontakt, Referenzen und Über mich](fundament-3-390.jpg)

</details>

## Bedienung und Layout

- Bei 360, 390 und 1440 px gab es auf keiner A-Seite horizontalen Seitenscroll. Die H1-Texte und Linkziele blieben gleich. Bei 390 px waren Überschrift und Hauptinhalt auch ohne JavaScript sichtbar.
- Die Fokusprüfung erfasste sichtbare, fokussierbare Elemente im Hauptbereich sowie in Kopf- und Fußleiste. Das Shop-URL-Feld zeigte nach dem Fokuswechsel auf allen drei Breiten die 3 px starke Kontur mit 3 px Abstand.
- Auf der Startseite wechselte der Primärbutton mit der Maus auf eine transparente Fläche mit heller Beschriftung. In der Touch-Emulation blieb die gefüllte Variante erhalten.
- Seiteneigene Schriftregeln, darunter Georgia bei WooCommerce und die kursiven Akzente bei Webdesign und Referenzen, folgen in Etappe 3. Die Prüfung deckt keine vollständige WCAG-Zertifizierung ab.

## Lighthouse mobil

Lighthouse 13.9.0, simulierte mobile Drosselung, drei Läufe je Seite und Stand. Die Tabelle zeigt die Mediane. LCP-Werte und Differenzen sind jeweils separat auf Millisekunden gerundet. Die Messungen liefen lokal mit parallelen Prüfprozessen. Sie geben keine Auskunft über die tatsächliche Ladezeit auf dem Produktionsserver.

| Seite | LCP vorher (ms) | LCP nachher (ms) | Änderung (ms) | CLS vorher | CLS nachher |
| --- | ---: | ---: | ---: | ---: | ---: |
| Start | 1508 | 1506 | -2 | 0 | 0 |
| Webdesign | 3009 | 2941 | -68 | 0 | 0 |
| WooCommerce | 2413 | 2421 | +7 | 0 | 0 |
| WordPress-Agentur | 1511 | 1509 | -1 | 0 | 0 |
| Wartung | 1666 | 1661 | -4 | 0 | 0 |
| White-Label | 1660 | 1659 | -1 | 0,000224 | 0,000229 |
| Kontakt | 1507 | 1511 | +4 | 0,010780 | 0,010780 |
| Referenzen | 2784 | 2790 | +5 | 0 | 0 |
| Über mich | 2871 | 2864 | -7 | 0 | 0 |

**Die strenge Performance-Abnahme bleibt offen.** Bei WooCommerce, Kontakt und Referenzen stieg der LCP-Median geringfügig. Bei White-Label stieg der CLS um rund 0,000005. Die Unterschiede sind klein. Mit drei Läufen lässt sich ihr Zusammenhang mit dem CSS nicht sicher beurteilen.
