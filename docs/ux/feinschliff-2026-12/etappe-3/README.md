# Etappe 3 · Feinschliff für 27 Seiten

Die Übersicht folgt den Gruppen 2 bis 14 im [Plan](../../feinschliff-plan-2026-12.md). Der erste Stand enthält das gemeinsame Fundament aus Etappe 2 (`5986a70`). Die rechte Hälfte jeder Aufnahme zeigt das Zusammenspiel aller 13 Änderungen. Die Agenturseite baut auf WooCommerce auf, weil erst dort die letzten Shop-Verweise auf die Agenturvariablen entfallen.

## Bildvergleich

| Gruppe | Desktop und Mobil | Seiten | Stand |
| --- | --- | ---: | --- |
| 2 | [WooCommerce](shop.md) | 1 | `7a4a423` |
| 3 | [WordPress-Agentur](agentur.md) | 1 | `641bfc3` |
| 4 | [Webdesign und Referenzen](projekte.md) | 2 | `8a3c22a` |
| 5 | [Wartung](wartung.md) | 1 | `f104ed1` |
| 6 | [Startseite und White-Label](stationen.md) | 2 | `70a72d7` |
| 7 | [Kontakt](kontakt.md) | 1 | `30fd84d` |
| 8 | [Über mich](profil.md) | 1 | `d68dc75` |
| 9 | [Leistungsseiten](leistungen.md) | 6 | `0547672` |
| 10 | [Website-Konfigurator](konfigurator.md) | 1 | `48a2457` |
| 11 | [GA4 und Server-Side](tracking.md) | 2 | `70fa9bb` |
| 12 | [Blog und Glossar](wissen.md) | 2 | `eb676ef` |
| 13 | [Ratgeber und Portalvergleiche](artikel.md) | 3 | `c202594` |
| 14 | [Solar- und Wärmepumpen-Leistungsseiten](energie.md) | 4 | `65f0b28` |

## Was geprüft wurde

- Die 26 Seiten aus der Inventur und die Kostenstudie wegen des geteilten Stylesheets. Playwright hat 81 Ansichten mit 360, 390 und 1440 px geprüft. Keine Seite war breiter als der Bildschirm. Das Server-Side-Register bleibt in seiner eigenen Zeile scrollbar.
- Die H1 nutzt auf allen Seiten aufrecht gesetzte Satoshi mit 35,2, 36,4 und 70,4 px. Die neun A-Seiten verwenden im geprüften Hauptinhalt Satoshi, Figtree und IBM Plex Mono. Die erfassten primären `.tun`- und `.tuer`-Aktionen zeigen #b8420f und Radius 0. Messwerte, Einheiten, Preise und Grafiken behalten eigene Größen.
- Der H1-Wortlaut nach Vereinheitlichung der Leerzeichen sowie die erfassten Linkziele, Formularattribute und Trackingwerte stimmen überein. Ohne JavaScript blieben auf allen 27 Seiten bei 390 px H1 und Hauptinhalt sichtbar.
- Nach dem ersten Tab wurden **3.974** sichtbare Ziele über alle Breiten programmatisch fokussiert. Bei jedem fand sich eine Kontur oder ein Schatten. Das belegt weder die vollständige Tab-Reihenfolge noch durchgängig ausreichenden Kontrast.
- Auf den neun A-Seiten hat axe bei 390 und 1440 px für die Regel `color-contrast` 2.999 bestandene Prüfungen und keinen bestätigten Verstoß gemeldet. 544 Fälle blieben automatisch unentschieden. Für diese Fälle, etwa Text über Bildern, bleibt die manuelle WCAG-AA-Prüfung offen.
- Die 13 Änderungen ließen sich in der Reihenfolge des Plans konfliktfrei zum geprüften Stand zusammensetzen. Vier Lints und die CSS-Prüfungen je Gruppe waren grün. Die Zahl der Dateien mit NX-Abhängigkeiten bleibt bei 13. Direkt gesetzte Farben sinken von 1593 auf 1444, Radien von 352 auf 329. Der Legacy-Provider bleibt geladen.
- Keine manuellen Schritte in WordPress. Die Aufnahmen liegen auf dem Dokumentationsbranch, getrennt vom Theme.

## Lighthouse mobil

Je Seite drei Messpaare auf lokalen Kopien derselben HTML-Seiten und Ressourcen. Der Browser lud vor und nach der Änderung die jeweils passenden CSS-Quelldateien. In Runde zwei lief die geänderte Fassung zuerst. Externe Verbindungen und Formularversand waren gesperrt. Die Werte stammen aus der mobilen Lighthouse-Simulation und können bei gleichzeitig laufenden Tests schwanken. Sie erlauben keine Aussage zur tatsächlichen Ladezeit in Produktion.

Der Vergleich verwendet den Median je Messgröße. Ein höherer Wert bleibt auch bei kleinen Differenzen zur Prüfung markiert. Differenzen basieren auf den ungerundeten Medianen. Die ursprüngliche Ausgangsmessung vor der Bearbeitung ist zusätzlich bei jeder A-Seite angegeben.

| Seite | LCP vorher → nachher in ms | Δ ms | CLS vorher → nachher | Ziel |
| --- | ---: | ---: | ---: | --- |
| [`/woocommerce-agentur-hannover/`](shop.md) | 2420,0 → 1510,3 | -909,7 | 0 → 0 | Erfüllt |
| [`/wordpress-agentur-hannover/`](agentur.md) | 1510,2 → 1577,8 | +67,7 | 0 → 0 | Prüfen |
| [`/webdesign-hannover/`](projekte.md) | 2873,1 → 3088,7 | +215,5 | 0 → 0 | Prüfen |
| [`/referenzen/`](projekte.md) | 2570,9 → 2494,1 | -76,8 | 0 → 0 | Erfüllt |
| [`/wordpress-wartung/`](wartung.md) | 1659,9 → 1754,2 | +94,3 | 0 → 0 | Prüfen |
| [`/`](stationen.md) | 1513,6 → 1514,9 | +1,3 | 0 → 0 | Prüfen |
| [`/whitelabel-retainer/`](stationen.md) | 1657,2 → 1665,0 | +7,8 | 0,000229 → 0 | Prüfen |
| [`/kontakt/`](kontakt.md) | 1514,8 → 1536,7 | +21,9 | 0,010308 → 0 | Prüfen |
| [`/hasim-uener/`](profil.md) | 2634,7 → 2787,6 | +152,9 | 0 → 0 | Prüfen |
