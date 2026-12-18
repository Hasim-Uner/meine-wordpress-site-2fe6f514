# Feinschliff für hasimuener.de · Dezember 2026

**Etappe 1 · Entscheidungsvorlage für Haşim · 18.12.2026**

Mein Vorschlag ist, alle H1 aufrecht in Satoshi zu setzen und den dunklen Einstieg für die beiden Seiten mit Messraster und durchgehenden Stationen zu reservieren. Ein einheitlicher Primärbutton soll auf Papier und Tafel gleich aussehen. Damit bleiben die Seiten schon am Kopf als Teil derselben Website erkennbar, auch wenn Bilder, Rechner und Belege wechseln.

**Freigabe steht aus.** Der Plan betrifft die Gestaltung. Wortlaut, Reihenfolge der Inhalte, CTA-Ziele, Formulare, Hooks und Tracking bleiben bestehen. Die [Messwerte](#messwerte) stehen am Ende. Die neun Einstiege lassen sich [am Desktop](feinschliff-2026-12/vorher-1440.jpg) und [mobil](feinschliff-2026-12/vorher-390.jpg) vergleichen.

## Was die Messung ändert

- Bei den neun A-Seiten reichen die H1-Größen von **51,79 bis 105,6 px** am Desktop und von **33,54 bis 58,5 px** mobil. Die größte Überschrift steht auf Webdesign. Auf den Referenzen wächst nur das zweite Wort am Desktop von 70,4 auf 82,37 px.
- **Drei** A-Seiten haben eine kursive orange H1-Passage. Bei Webdesign und Referenzen wechselt die Schrift mitten in der Überschrift. WooCommerce nutzt Georgia auch für den übrigen Text. Wartung hebt die zweite Zeile aufrecht hervor.
- **Drei Orangetöne** füllen bereits auf A-Seiten Buttons. Das hellere Orange im Blog stammt aus dem gemeinsamen Tafel-Kontext. Es erscheint auch auf Start und White-Label. Die Agentur setzt ein eigenes Orange, einen Radius von 2 px und eine eigene Schrift für Metadaten.
- Die Größe hängt stark von der Rolle ab. Die ausgewählten Etiketten der A-Seiten allein liefern 9,92, 10,72, 11,2, 11,52 und 12 px. Weitere Beispiele sind der White-Label-Stempel mit 9,6 px, der Plattenname mit 12,48 px und der Status mit 12,8 px. Ein Zähler über alle Mono-Elemente würde auch Preise, Buttons und Kennzahlen erfassen.
- Von 75 Dateien in `blocksy-child/assets/css/` konsumieren **13** Legacy-Tokens. **11 von 26** untersuchten Seiten laden `design-system.css`, darunter nur eine A-Seite. Das Laden des Providers und eine direkte Abhängigkeit im jeweiligen Seitenblatt sind zwei getrennte Befunde.

### Vorher im direkten Vergleich

Je Reihe von links nach rechts stehen oben Start, Webdesign und WooCommerce, in der Mitte Agentur, Wartung und White-Label, unten Kontakt, Referenzen und Über mich.

![Die neun Einstiege bei 1440 Pixeln](feinschliff-2026-12/vorher-1440.jpg)

<details>
<summary>Dieselben neun Einstiege bei 390 Pixeln</summary>

![Die neun Einstiege bei 390 Pixeln](feinschliff-2026-12/vorher-390.jpg)

</details>

## Kanon zur Freigabe

Alle Rollen gehören in `blocksy-child/assets/css/system.css`. Die Token-Namen bleiben bestehen. Die Größenpaare zeigen 1440 und 390 px bei 16 px Basisgröße.

| Rolle | Verbindlicher Vorschlag | Warum |
| --- | --- | --- |
| Display | Satoshi über `--serif-display`. H1 `--grad-h1` (70,4 · 36,4), H2 `--grad-h2` (49,6 · 30,16), leise Zwischenüberschrift `--grad-h2-leise` (35,2 · 24,66). H3 als kompakte Zwischenüberschrift mit `--grad-text` und höherem Gewicht. | Die vorhandenen Rollen decken die Hierarchie ab. Enge Spalten bekommen mehr Platz oder brechen früher um. |
| H1-Akzent | Durchgehend aufrecht, gleiche Farbe und Größe innerhalb der H1. Vorhandene `em` und `span` semantisch erhalten, den Schriftschnitt per CSS erben lassen. Keine zusätzliche Akzentphrase. | Die Betonung würde auf sechs A-Seiten eine neue redaktionelle Auswahl erzwingen. Orange bleibt für das nächste Ziel sichtbar. |
| Text | Figtree über `--serif`, Fließtext und Vorspann `--grad-text` (18 · 16,18). Vorspann durch Breite und Abstand führen. Hinweise und Bildtexte `--grad-klein`. | Lesetext bis `--satz` (62ch), auf breiten Bildschirmen höchstens 720 px. Keine Systemschrift für Bildtexte. |
| Etiketten | IBM Plex Mono über `--mono`, `--mono-m` (11,2) für Metadaten und Register, `--mono-l` (13,12) für Kapitel und Einstieg. | Zwei Stufen. Tabellenwerte und Zahlen nach Funktion prüfen. Kein pauschales Skalieren aller Mono-Texte. |
| Primär | `.tun`, Fläche #b8420f und weiße Schrift auf beiden Hintergründen. IBM Plex Mono 500, `--mono-l`, `--r0`, Padding `--s1 --s2`, mindestens 46 px hoch. Ein Hauptziel je Abschnitt. | Weiß auf dem Primärton erreicht 5,49∶1. Der Button hebt sich von der dunklen Tafel #17140f mit 3,34∶1 ab. |
| Sekundär und Link | `.tun.still` mit identischer Geometrie, transparenter Fläche, `--strich` und `--tinte`. `.textlink` mit Pfeil, ohne Fläche, gleiche Schriftrolle. | Drei Aktionsarten einschließlich Primär. Filter, Themenwahl, Demoschalter und Eingabefelder bleiben Bedienelemente mit eigenem Zustand. |
| Dunkler Einstieg | Nur für die durchgehende Stationsfolge mit Messraster auf Start und White-Label, einschließlich zugehöriger Kopfleiste. Alle anderen Köpfe hell auf Papier. | Die dunkle Fläche kündigt einen zusammenhängenden Ablauf an. Einzelne Beleg- und Handlungstafeln bleiben auch innerhalb heller Seiten möglich. |
| Abschnitt | Inhaltsabschnitte oben und unten `--s6` (104 · 56), Einstieg und Abschluss `--s5` (60 · 40). Pro Kante genau ein zuständiger Container. | Eine Trennlinie hat beidseits denselben Abstand bei gleichrangigen Kapiteln. Verschachtelte Tafeln, Figuren und Formschritte addieren keinen zweiten Abschnittsabstand. |
| Raster und Register | Gemeinsames `.blatt` mit maximal 1200 px nutzbarer Breite. Volle Hintergrundflächen dürfen durchlaufen. Vorhandene Sprungregister nur dort zeigen, wo es Abschnittsziele gibt. Stationslinien nur im Messraster. | Breite am Inhalt nach Abzug der Ränder prüfen. Mobil bleiben alle Sprungziele erreichbar. Schmucklinien sind keine Navigation. |

**Farben auf dunklen Flächen.** Die Primärfläche und ihre Schrift in `:root` an den Stempel auf Papier und den weißen Papierwert binden, bevor `.tafel` die lokalen Farben wechselt. Den helleren Tafel-Stempel für lesbare Markierungen und Fokus erhalten. #b8420f allein erreicht auf #17140f für kleine Schrift keine 4,5∶1. Beim Hover auf dunklem Grund deshalb mit heller Schrift und ausreichend sichtbarer Kontur arbeiten. Bestehende Navigation mit `.tuer` und ihre kurzen Mobiltexte in dieselbe Aktionshierarchie einordnen.

**Bedienung.** Sichtbarer, kontrastreicher `:focus-visible` auch auf dunklen Flächen, Tastaturreihenfolge und Fokus unter fixierten Leisten prüfen. Hover ausschließlich unter `(hover: hover) and (pointer: fine)`. Nur benannte Eigenschaften animieren, Zeiten aus dem Core verwenden, bei `prefers-reduced-motion: reduce` sofort den Endzustand zeigen. Ohne JavaScript muss der Inhalt lesbar bleiben.

## Abweichungen und Reihenfolge der PRs

Die Nummern geben die Reihenfolge nach Freigabe an. PR 1 ist Etappe 2. Ab PR 2 folgt Etappe 3. Pfade für CSS beziehen sich auf `blocksy-child/assets/css/`. Die Messwerte weiter unten ordnen jeder Route ihre heutigen Varianten zu.

| PR | Bereich und Befund | Änderung und begründete Grenzen |
| --- | --- | --- |
| 1 | Gemeinsame Basis. `.kopfteil` startet oft bei 52 · 32 px. `.abschluss` hat eigene Abstände und einen H2-Grad bis 54,4 px. `.tun` übernimmt die lokale Tafel-Farbe. | Nur `system.css` und gemeinsame Template-Parts. Rollen, Aktionen, Fokus, Kopf, Abschluss und Abstände bündeln. Zunächst auf die betroffenen Seitentypen begrenzen. Bestehende Sonderregeln bis zur jeweiligen Migration funktionsfähig halten. Alle neun A-Seiten vorher und nachher vergleichen. |
| 2 | WooCommerce. Georgia für H1 bis H3, Absätze, Listen und Demo-Beschriftung. Mobil 44 px je Abschnittskante. | In `woocommerce-hannover.css` Essay-Zuweisungen und lokale Größen entfernen. Produktansicht und Interaktion erhalten. Komposita, Shop-Name, Bildunterschrift und 3D-Schalter nach Schriftwechsel prüfen. |
| 3 | Agentur. `.doku.agentur-decision` überschreibt Palette, Mono, `--s1` bis `--s6` und `--r1`. Die erste H1-Zeile schrumpft mobil auf 14,45 px. | In `agentur-decision.css` zuerst direkte `--agentur-*`-Leser einschließlich Breadcrumb und dunkler Bereiche auf Papier, Zone, Tinte, Grau, Haar, Stempel und Tafel umstellen. Dann den Override-Block und nach letzter Nutzung die Aliaswerte im Core löschen. Raster und Projektphasen behalten. Tabellen, Register, 350-px-Spalte und Kontrast prüfen. Provider separat nach untenstehender Regel behandeln. |
| 4 | Webdesign und Referenzen. Kursives Georgia, eigene mobile H1 und lokale Grade. Bei Webdesign tragen teils innere Container das Padding. | In `webdesign-hannover.css`, `referenzen.css` und den eingebetteten HTML-Mustern aus `domdar.css` Essay und abweichende Textrollen ablösen. Bildwechsel und Projektbelege behalten. Rahmen und Innenblatt gemeinsam prüfen, damit kein doppelter Abstand entsteht. |
| 5 | Wartung. Zweite H1-Zeile orange, H3 teils so groß wie der Text. Rechner mit Graphitpalette. | In `wordpress-wartung.css` H1-Farbe und lokale Größen bereinigen. `wartung-rechner.css` auf die vorhandene Graphit-Tafel abbilden. Das Messgerät darf als abgegrenzter Beleg dunkel bleiben. Keine Änderung der Rechnerfunktion. |
| 6 | Start und White-Label. Beide verwenden `startseite-strecke.css`. Unterschiedliche H1, Figtree-Buttons, 3-px-Linkflächen, kleine Stationsmarken und 40 px mobile Kapitelkanten. | Gemeinsame Basis und `whitelabel.css` zusammen prüfen. Schrift-, Button- und Abstandsregeln löschen, CTA-Rollen zuordnen. Positionswerte für Linie, Raster und Plattengeometrie bleiben lokal. Beide Seiten mit und ohne Bewegung, inklusive Kopf und mobiler Leiste, vergleichen. |
| 7 | Kontakt. 351 px breite Titelspalte am Desktop, eigene Größenregel für die H1 und 72/104 px Außenabstand. | `contact.css` auf Titel und äußere Hülle begrenzen. Die Themenwahl ist eine Eingabe mit `--r1`. Formularlogik, Felder, Zustände und Beschriftungen unverändert lassen. Mitverbraucher Server-Side prüfen. |
| 8 | Über mich. Äußerer Kopf und inneres Hero-Raster addieren Padding. Bildtexte und Zwischenüberschriften weichen ab. | In `hasim-uener.css` den Außenabstand nur am Kopf setzen, Metadaten und H3 anbinden. Erzählstruktur und Porträt behalten. Breadcrumb gegen den Agenturkopf vergleichen. |
| 9 | Technisches SEO, Übernahme, Landingpage, Conversion, Performance und Meta Ads. Die meisten H1 passen bereits. Leise Titel, Belegtexte und Abschlüsse variieren. | In `technisches-seo.css`, `wordpress-uebernahme.css`, `landingpage-offer.css`, `conversion-optimierung.css`, `performance.css` und `meta-ads-solar.css` nur verbleibende Abweichungen bei Schrift und Abständen entfernen. Angebotsraster und Belegtafeln bleiben lokal. |
| 10 | Website-Konfigurator. Zweite H1-Größe, `.btn`, eigene Radien und `--aw-*`-Kopien. | In `anfrage-website.css` direkte Rollen nutzen. Nur Illustrationsgeometrie und daraus abgeleitete Schattierungen behalten. Preise, Auswahl und Zusammenfassung gegenprüfen. |
| 11 | GA4 und Server-Side. Kleine H1, mehrere H3-Grade, Monitor- und Sticky-Aktionen. | `tracking-setup.css`, `server-side-tracking.css` und gemeinsame Sticky-Aktion angleichen. Vorhandene Tabs und Schaltzustände bleiben funktionsgleich. Auf 360 px verdeckte Ziele prüfen. |
| 12 | Blog und Glossar. H1 72 bzw. 52 px, Blog-Benachrichtigung auf Tafel, Glossaretikett 14 px. | `blog-archive.css`, `blog-home-v2.css` und `glossary.css` auf Rollen reduzieren. Listen, Suchfilter und Lesebreite behalten. Kein neues Conversion-Element im Glossar. |
| 13 | Beispielartikel, Aroundhome und Checkfox. 80-px-Titel, eigene Reader- und Rechneraktionen. | Gemeinsamen Reader, `article-reader-body.css`, `single-reader-unified.css`, `editorial-bausteine.css` und die Entscheidungs- und Rechnerblätter isoliert prüfen. Überschriften, Metadaten und CTA-Stile migrieren. Inhaltsverzeichnis, Lesemaß und Rechner bleiben. |
| 14 | Solar-Kauf, Wärmepumpen und B2B Solar. Eigene dunkle Köpfe, Verläufe, Gold, Radien bis 11,2 px und Kanten bis 130 px. | Die drei eigenständigen Leistungsseiten getrennt von der Anfragestrecke behandeln. In `solar-leads-kaufen-alternative-page.css`, `waermepumpen-leads.css` und `b2b-solar-leads-page.css` Paletten und Skalen wie `--buy-*` und `--b2b-*` ablösen. Heller Einstieg, dunkle Belege. Geteilte Styles nur nach Wirkungsprüfung. Die Anfragestrecke bleibt unverändert. |

### Grenzen und Risiken

- **Seiteneffekte im Core.** `--essay-display-font` hat weitere Leser, darunter die Event-Demo. Nur die betroffenen Verwendungen entfernen. `--geraet-*` bildet in `.tafel--graphit` die neutrale Messfläche ab. Als Komponentenausnahme erhalten, ohne eigene Schrift- oder Abstandsskala. Die dokumentierte Chat-Ausnahme bleibt separat. Keine Änderung an `anfragestrecke*.css`, Anfragestrecke, Kundenportal, CRM-Admin oder Event-Demo. Gemeinsame Selektoren dort vor einer Freigabe auf unbeabsichtigte Effekte prüfen.
- **Legacy.** `inc/enqueue.php` lädt den Provider auch für Seiten ohne direkte NX-Verwendung im Seitenblatt. Erst geladene Abhängigkeiten, unpräfixierte Variablen und globale Selektoren prüfen. Einen Provider oder Verbraucher nur bei mindestens gleichwertigem Bild und sinkender Legacy-Baseline entfernen. Ohne nachgewiesenen Rückgang bleibt er aktiv. Bei einer echten Reduktion den Guard im selben PR nachziehen. Keine neuen NX-Leser.
- **Inhalte.** Vorher und nachher H1-Wortlaut, Links einschließlich Parameter, Formulare, Hooks und `data-track-*` vergleichen. Keine Änderung an Positionierung, REST, Schema, Canonical, Robots oder Deploy-Workflow. Keine neuen Fonts, Bibliotheken, Pixel, Cookies oder Fremdskripte. Keine manuellen WordPress-Schritte vorgesehen.
- **Abnahme.** Vor der ersten CSS-Änderung je A-Seite drei mobile Lighthouse-Läufe unter identischen Bedingungen sichern. LCP und CLS einzeln als Median vergleichen, keine Verschlechterung. Nach jedem PR Desktop- und Mobilbilder, JavaScript aus, reduzierte Bewegung, Tastatur, sichtbarer Fokus, WCAG-AA-Kontrast und Umbruch der längsten deutschen Wörter bei 360 px prüfen. Screenshots allein belegen weder Barrierefreiheit noch Ladeleistung.
- **Prüfungen.** `npm run check`, `npm run lint:architecture`, `npm run lint:php`, `npm run lint:css-architecture` und `npm run lint:legacy-css`. Kurzer deutscher PR-Bericht mit Dateien, Bildpaaren, Prüfergebnis, Restrisiko und etwaigen WordPress-Schritten. Kein Merge oder Push auf `main`.

## Fünf Referenzen

**[Linear](https://linear.app/)** lässt um die kurze Überschrift und das Aktionspaar Platz, bevor die dichte Produktansicht beginnt. Für die eigenen Seiten folgt daraus ein fester Abstand zwischen Einstieg und erstem Beleg, auch wenn der Beleg sehr unterschiedlich aufgebaut ist.

**[Stripe](https://stripe.com/)** hebt den ersten Satz deutlich vom anschließenden Erklärungstext ab und trennt die Belegreihe mit einer feinen Linie. Wir trennen Titel, Vorspann und Belege über feste Rollen und behalten beim Flächenwechsel die gleiche Textkante.

**[Stripe Press](https://press.stripe.com/)** leitet auf stripe.press weiter. Dort unterscheiden sich Buchtitel und Katalogsteuerung sichtbar durch Schrift und Funktion. Bei Haşim leisten Satoshi und IBM Plex Mono diese Trennung, ohne dass einzelne Titelwörter eine weitere Familie brauchen.

**[Vercel](https://vercel.com/)** ordnet in Kopf und Einstieg jeweils eine gefüllte und eine zurückhaltende Aktion nebeneinander an. Wir behalten dieselbe Rangfolge, Schrift und Kontur über alle Seitentypen hinweg.

**[Are.na](https://www.are.na/)** nutzt kleine Listenmarker, gleich große H1 und H2 sowie viel freien Raum für Orientierung. Für uns heißt das, wiederkehrende Metadaten leise in einer festen Mono-Stufe zu setzen. Die Referenz selbst verwendet hier überwiegend die Schrift Areal.

## Messwerte

**Basis.** Live unter https://hasimuener.de am 18.12.2026 mit Playwright und Chromium 156.0.8078.79, 1440 × 960 und 390 × 844 CSS-Pixel, DPR 1, mobil mit Touch. Quellabgleich mit `Hasim-Uner/meine-wordpress-site-2fe6f514` bei `43787eb`. Der Live-Stand wurde unabhängig davon gemessen. `/wordpress-agentur/` führt auf `/wordpress-agentur-hannover/`. Beide sind ein Messfall. B enthält die übrigen Fachseiten aus `llms.txt`, Blog, den dort verlinkten Beispielartikel `/website-relaunch/`, Glossar sowie vorsorglich fünf eigenständige Clusterseiten. Die ausgeschlossene Anfragestrecke wurde nicht durchlaufen.

**Messverfahren.** Lokales Skript `.ai/memory/feinschliff.cjs`, ergänzende Schriftprüfung `.ai/memory/zusatz.cjs`. Vollseiten-JPEGs und JSON-Messwerte unter `test-results/feinschliff/vorher/<slug>-<breite>.*`, Start als `start`, Agentur als `wordpress-agentur`. Diese Dateien und Skripte bleiben lokal. Bei reduziertem Bewegungsmodus nach Schriftladung durchgescrollt, Bilder geladen und zum Seitenanfang zurückgekehrt. Die Aufnahme lud Seite und Ressourcen von der eigenen Domain. Es wurden keine Formulare abgeschickt. Die isolierten Browserkontexte akzeptierten das Cloud-Proxy-Zertifikat. Ein Blocksy-Skript lieferte auf Server-Side zunächst HTTP 503. Die erneute vollständige Aufnahme war fehlerfrei. Keine fehlenden sichtbaren Bilder in der finalen Serie.

**Grenzen.** Sichtbarer Ausgangszustand einschließlich erreichter Abschnitte. Dialoge, weitere Formularschritte und Hover-Zustände wurden nicht als geöffnet vermessen. Zusätzlich lief die Messlogik von `layout-audit.mjs` mit lokal angepasstem Browserstart und Netzfilter bei 360 × 800 auf A, mit `.doku h1` und `--grad-h1` als Anker. Alle neun Dokumente hatten 360 px Scrollbreite. Worttrennung, Fokus, Kontrast und Lighthouse bleiben eigene Abnahmeschritte.

**Leseschlüssel.** Alle Maße in CSS-Pixeln, auf zwei Nachkommastellen gerundet. S = Satoshi, F = Figtree, M = IBM Plex Mono, G = Georgia, U = ui-monospace. Die Tabelle nennt die erste berechnete CSS-Familie. Die Chromium-Schriftprüfung zeigte für das Georgia-H1 von WooCommerce und die kursiven Passagen von Webdesign und Referenzen tatsächlich Liberation Serif, für das Agenturetikett DejaVu Sans Mono. Einzelne Bildtexte und eingebettete Beschriftungen beginnen außerdem mit `-apple-system`, etwa bei Start, White-Label, Referenzen, Webdesign und Über mich. Diese Stellen ebenfalls den Textrollen zuordnen.

**Typografie.** Alle sichtbaren H1-, H2- und H3-Grade im Hauptinhalt, einschließlich funktionaler Zwischenüberschriften. Ein Schrägstrich trennt Varianten. Text ist der erste längere einfache Absatz ab 65 Zeichen und 15 px in Figtree oder Georgia. Bei Kontakt, Blog und Wärmepumpen dient der Hinweis-, Vorschau- bzw. Kartentext als Probe. Das Etikett ist die erste passende Einstiegsmarke, bei Wartung die erste Mono-Marke und bei Artikeln das Datum. Ein Strich bedeutet, dass es keine sichtbare Probe gibt.

**H1-Details.** In beiden Breiten sind Webdesign und WooCommerce im Akzent kursiv in G bei unveränderter Größe, Referenzen in G82,37 · G59,32. Wartung färbt die Folgezeile, das Glossar den Punkt und der Website-Konfigurator den Zusatz in S25,6 · S19,2 jeweils aufrecht #b8420f. Start und White-Label setzen Textteile in #9c948a, die Agentur die Vorzeile in S32,59 · S14,45 und #4a4038. Alle übrigen gemessenen H1 sind einfarbig und aufrecht.

**Geometrie und Aktionen.** Der Punkt · trennt Desktop und Mobil, ein einzelner Wert gilt für beide. Rahmen meint die Breite des umschließenden Inhaltsrasters inklusive seiner eigenen Innenränder, H1-Box die tatsächliche Titelbreite. Hero nennt die nächste deckende Hintergrundfarbe hinter der H1, bei Verläufen den Grundton. Die Pfeilspalten zeigen Padding oben/unten am Kopf und am genannten Beispielabschnitt, keine Summe verschachtelter Abstände. Bei Kontakt ist es der erste Formschritt, beim Glossar der Hinweisblock. Legacy bezeichnet das geladene Stylesheet. In der Aktionstabelle stehen die wichtigsten CTA-Klassen und ausgewählte Bedienelemente, gruppiert nach CSS-Werten. Ein Strich beim Hintergrund steht für transparent. Padding folgt der CSS-Reihenfolge. Gewichte stehen in Klammern.


### A · Hauptseiten

| Seite | Breite | H1 | H2 | H3 | Text | Vorspann | Etikett |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Start | 1440 | S89,78 | S42,24 / S35,68 / S49,6 | S22,4 / S27,2 | F15,52 | F19,44 | M12 |
| ↳ | 390 | S40,95 | S28 / S25,6 / S30,4 | S22,4 / S21,13 | F15,52 | F17 | M12 |
| Webdesign | 1440 | S105,6 | S61,92 | S30,24 / S23,04 | F18 | F20 | M11,2 |
| ↳ | 390 | S58,5 | S37,6 | S21,6 / S18,4 | F16,18 | F17,56 | M11,2 |
| WooCommerce | 1440 | G60,8 | G49,6 | G20,48 / G23,92 | G18 | G20,32 | M11,52 |
| ↳ | 390 | G34,32 | G30,16 | G20,48 / G20 | G16,18 | G17,28 | M10,72 |
| Agentur | 1440 | S77,6 | S49,6 | S30 | F18 | F20 | U11,2 |
| ↳ | 390 | S34,4 | S30,16 | S30 | F16,18 | F17,56 | U11,2 |
| Wartung | 1440 | S70,4 | S49,6 / S35,2 / S54,4 | S18 | F18 | F20 | M11,2 |
| ↳ | 390 | S36,4 | S30,16 / S24,66 / S30,94 | S16,18 | F16,18 | F17,56 | M11,2 |
| White-Label | 1440 | S51,79 | S42,24 / S35,68 | S27,2 / M9,92 / S22,4 | F15,52 | F19,04 | M9,92 |
| ↳ | 390 | S40,8 | S28 / S25,6 | S21,13 / M9,92 / S22,4 | F15,52 | F19,04 | M9,92 |
| Kontakt | 1440 | S70,56 | S35,2 | – | F15,36 | F15,36 | M11,2 |
| ↳ | 390 | S33,54 | S24,66 | – | F15,36 | F15,36 | M11,2 |
| Referenzen | 1440 | S70,4 | S49,6 / S35,2 | S22,5 | F18 | F20 | M11,2 |
| ↳ | 390 | S50,7 | S30,16 / S24,66 | S20,22 | F16,18 | F17,56 | M11,2 |
| Über mich | 1440 | S70,4 | S49,6 | S23,2 | F18 | F20 | M11,2 |
| ↳ | 390 | S36,4 | S30,16 | S23,2 | F16,18 | F17,56 | M11,2 |

### B · Leistung und Wissen

| Seite | Breite | H1 | H2 | H3 | Text | Vorspann | Etikett |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Technisches SEO | 1440 | S70,4 | S35,2 / S49,6 | S18 | F18 | F20 | M11,2 |
| ↳ | 390 | S36,4 | S24,66 / S30,16 | S16,18 | F16,18 | F17,56 | M11,2 |
| Übernahme | 1440 | S70,4 | S35,2 / S49,6 | S35,2 | F18 | F20 | M11,2 |
| ↳ | 390 | S36,4 | S24,66 / S30,16 | S24,66 | F16,18 | F17,56 | M11,2 |
| Landingpage | 1440 | S70,4 | S49,6 / S35,2 / S54,4 | S19,2 | F15,2 | F20 | M11,2 |
| ↳ | 390 | S36,4 | S30,16 / S24,66 / S30,94 | S19,2 | F15,2 | F17,56 | M11,2 |
| Website | 1440 | S70,4 | S35 / S35,2 / S49,6 | S32 / S34,4 / S28 | F18 | F18 | M11,2 |
| ↳ | 390 | S36,4 | S35 / S24,66 / S30,16 | S22,4 / S24 / S21,6 | F16,18 | F16,18 | M11,2 |
| Conversion | 1440 | S70,4 | S49,6 / S35,2 | S17,6 | F18 | F20 | M11,2 |
| ↳ | 390 | S36,4 | S30,16 / S24,66 | S17,6 | F16,18 | F17,56 | M11,2 |
| GA4 | 1440 | S55,2 | S49,6 / S35,2 / S35 / S54,4 | S16,8 / S16,32 / S18 / S20 / S23,04 / S35,2 | F18 | F20 | M11,2 |
| ↳ | 390 | S32 | S30,16 / S24,66 / S35 / S30,94 | S16,8 / S16,32 / S16,18 / S20 / S24,66 | F16,18 | F17,56 | M11,2 |
| Server-Side | 1440 | S49,6 | S49,6 / S35 / S35,2 / S54,4 | S18 / S20,16 / S35,2 / S23,04 / S21,6 | F18 | F20 | M11,2 |
| ↳ | 390 | S30,16 | S30,16 / S35 / S24,66 / S30,94 | S16,18 / S17,6 / S24,66 / S19,2 / S18,4 | F16,18 | F17,56 | M11,2 |
| Performance | 1440 | S70,4 | S49,6 / S35,2 / S54,4 | S35,2 | F18 | F20 | M11,2 |
| ↳ | 390 | S36,4 | S30,16 / S24,66 / S30,94 | S24,66 | F16,18 | F17,56 | M11,2 |
| Meta Ads | 1440 | S70,4 | S49,6 / S54,4 | M9,92 / S35,2 | F16,8 | F20 | M11,2 |
| ↳ | 390 | S36,4 | S30,16 / S30,94 | M9,92 / S24,66 | F16,8 | F17,56 | M11,2 |
| Blog | 1440 | S72 | S42,4 / S49,6 / S53,6 | S26,4 | F18,9 | F21,76 | M11,2 |
| ↳ | 390 | S42 | S28 / S30,16 / S34,4 | S22,4 | F16,98 | F18 | M11,2 |
| Beispielartikel | 1440 | S80 | S32 / S40,8 / S30,4 / S23,2 | S26,4 / M9,92 / S20,8 / S36,8 | F18,08 | F24,8 | M9,92 |
| ↳ | 390 | S39 | S21,6 / S28 / S23,2 | S20,14 / M9,92 / S17,6 / S25,6 | F18 | F18,73 | M9,92 |
| Glossar | 1440 | S52 | S35,2 / M14 | S20 | F16 | F18 | M14 |
| ↳ | 390 | S32 | S24,66 / M14 | S20 | F16 | F16,18 | M14 |
| Solar-Kauf | 1440 | S54,4 | S25,92 / S58,4 / F24 | S29,6 / S24,8 / S17,28 / S23,2 | F15,36 | F17,28 | F12,48 |
| ↳ | 390 | S38,22 | S21,6 / S32 / F18,4 | S21,6 / S19,2 / S17,28 / S18,4 | F15,36 | F16 | F12,48 |
| Aroundhome | 1440 | S80 | S40,8 / S30,4 / S23,2 | S26,4 / M9,92 | F18 | F24,8 | M9,92 |
| ↳ | 390 | S39 | S28 / S23,2 | S20,14 / M9,92 | F16,18 | F18,73 | M9,92 |
| Checkfox | 1440 | S80 | S32 / S40,8 / S30,4 / S23,2 | S26,4 / M9,92 | F16 | F24,8 | M9,92 |
| ↳ | 390 | S39 | S21,6 / S28 / S23,2 | S20,14 / M9,92 | F16 | F18,73 | M9,92 |
| Wärmepumpen | 1440 | S57,6 | S38,4 / F24 | S20 / S17,6 | F15,2 | F20 | F13,12 |
| ↳ | 390 | S35,2 | S27,2 / F18,4 | S20 / S17,6 | F15,2 | F16,8 | F13,12 |
| B2B Solar | 1440 | S54,72 | S37,44 / S28,8 / S54 / F24 | S14,72 / S24,8 / S23,2 / S30,4 / S25,6 | F15,04 | F18,24 | F12 |
| ↳ | 390 | S39 | S28,8 / S20,8 / S33,6 / F18,4 | S14,72 / S19,2 / S18,4 / S22,4 / S20 | F15,04 | F16,32 | F12 |

### Seitenrahmen und Innenabstände

| Route | Hero | Rahmen | H1-Box | Kopf ↕ | Abschnitt ↕ | Messpunkt | Legacy |
| --- | --- | --- | --- | --- | --- | --- | --- |
| `/` | dunkel #17140f | 1044 · 354 | 1044 · 354 | 28/44 | 104/104 · 40/40 | `#strecke` | – |
| `/webdesign-hannover/` | hell #ffffff | 1312 · 390 | 520,88 · 350 | 60/44 · 28/28 | 104/104 · 56/56 | `#arbeiten` | – |
| `/woocommerce-agentur-hannover/` | hell #ffffff | 1232 · 390 | 569,11 · 350 | 60/0 · 40/0 | 104/104 · 44/44 | `section.shop-split` | – |
| `/wordpress-agentur/` | hell #f6f1ea | 1200 · 350 | 710 · 350 | 64/64 · 24/40 | 129,6/129,6 · 40/40 | `#belege` | ja |
| `/wordpress-wartung/` | hell #ffffff | 1227,34 · 390 | 549,41 · 350 | 104/60 · 56/40 | 104/104 · 56/56 | `#preis` | – |
| `/whitelabel-retainer/` | dunkel #17140f | 1004 · 354 | 602,25 · 354 | 28/28 | 104/104 · 40/40 | `#lieferfelder` | – |
| `/kontakt/` | hell #f7f6f3 | 1216 · 390 | 351,42 · 358 | 72/104 · 28/56 | 28/28 · 17,6/17,6 | `.contact-flow-step` | – |
| `/referenzen/` | hell #f7f6f3 | 1227,34 · 390 | 517,78 · 350 | 60/44 · 40/44 | 104/104 · 56/56 | `#e3-new-energy` | – |
| `/hasim-uener/` | hell #ffffff | 1227,34 · 390 | 664,22 · 350 | 52/60 · 32/40 | 104/104 · 56/56 | `#hintergrund` | – |
| `/technisches-seo-wordpress/` | hell #ffffff | 1227,34 · 390 | 605,53 · 350 | 52/60 · 32/40 | 104/104 · 56/56 | `#pruefumfang` | – |
| `/wordpress-website-uebernehmen/` | hell #ffffff | 1227,34 · 390 | 605,53 · 350 | 52/60 · 32/40 | 104/104 · 56/56 | `#beleg` | – |
| `/landingpage-erstellen-lassen/` | hell #ffffff | 1227,34 · 390 | 829,27 · 350 | 52/60 · 32/40 | 104/104 · 56/56 | `#beleg` | ja |
| `/wordpress-website-erstellen-lassen/` | hell #ffffff | 1180 · 390 | 678,84 · 358 | 17,6/44 | 104/104 · 56/56 | `#unterschied` | – |
| `/conversion-optimierung/` | hell #ffffff | 1227,34 · 390 | 829,27 · 350 | 52/60 · 32/40 | 104/104 · 56/56 | `#anlass` | ja |
| `/ga4-tracking-setup/` | hell #ffffff | 1227,34 · 390 | 618,66 · 350 | 52/60 · 32/40 | 104/104 · 56/56 | `#diagnose` | – |
| `/server-side-tracking-b2b/` | hell #ffffff | 1227,34 · 390 | 534,39 · 350 | 52/60 · 32/40 | 104/104 · 56/56 | `#umfang` | – |
| `/performance-marketing/` | hell #ffffff | 1227,34 · 390 | 829,27 · 350 | 52/60 · 32/40 | 104/104 · 56/56 | `#diagnose` | ja |
| `/meta-ads-solar-betreuung/` | hell #ffffff | 1227,34 · 390 | 642,38 · 332,09 | 52/60 · 32/40 | 104/104 · 56/56 | `#bericht` | – |
| `/blog/` | hell #ffffff | 1227,34 · 390 | 1047,81 · 350 | 60/60 · 40/40 | 104/104 · 56/56 | `#chronik` | ja |
| `/website-relaunch/` | hell #ffffff | 1100 · 354,8 | 1100 · 354,8 | 0/44 | 48/48 · 22,4/22,4 | `aside.hu-abschluss` | ja |
| `/glossar/` | hell #ffffff | 1184 · 390 | 989,81 · 350 | 60/44 · 40/44 | 28/28 · 17,6/17,6 | `.glossary-relaunch` | – |
| `/solar-leads-kaufen-alternative/` | dunkel #151513 | 1312 · 390 | 696 · 350 | 72/80 · 40/52 | 120/120 · 64/64 | `#vergleich` | ja |
| `/aroundhome-solar-einordnung/` | hell #ffffff | 1100 · 354,8 | 1100 · 354,8 | 0/44 | 44/44 | `#kostenrechner` | ja |
| `/checkfox-solar-waermepumpe-einordnung/` | hell #ffffff | 1100 · 354,8 | 1100 · 354,8 | 0/44 | 44/44 | `#portal-kostenrechner` | ja |
| `/waermepumpen-leads/` | dunkel #0e0d0c | 1180 · 390 | 893,27 · 350 | 130/130 · 72/72 | 130/130 · 72/72 | `#vergleich` | ja |
| `/b2b-solar-leads/` | dunkel #151310 | 1312 · 390 | 677,84 · 350 | 86,4/80 · 56/56 | 112/112 · 72/72 | `#fakten` | ja |

### Sichtbare Aktionen im Hauptinhalt

Außerhalb des Hauptinhalts hat der Desktop-Kopflink `.leiste .tuer` auf den A-Seiten mit Projektaktion Radius 0 und am Link selbst Padding 0. Die Innenabstände sitzen an den Kindern. Schrift M11,52 (500), Hintergrund auf Start und White-Label #ef8b4d, sonst #b8420f. Auf Kontakt fehlt diese Projektaktion. Die Themenwahl im Formular, der Demo-Start und die Glossarfilter sind zur Abgrenzung mit aufgeführt.

| Seite | Element | Hintergrund | Radius | Padding | Schrift und Gewicht |
| --- | --- | --- | --- | --- | --- |
| Start, White-Label | `.tun` | #ef8b4d | 0 | 10,4 18,4 | F15,04 (600) |
| Start | `.st-link` | – | 0 | 0 | F18 / F14,72 / F20,8 · F16,18 / F14,72 / F17,6 (400) |
| White-Label | `.st-link` | – | 0 | 0 | F18 / F14,08 / F14,72 / F15,52 · F16,18 / F14,08 / F14,72 / F15,52 (400) |
| Start | `.st-link` | – | 0 | 8 0 | F15 (400) |
| Start | `.tun` | – | 0 | 10,4 17,6 | F14,08 (600) |
| Start | `.st-link` | – | 0 | 5,6 0 | F14,08 (400) |
| White-Label | `.st-link` | – | 0 | 5,6 0 | F13,44 (400) |
| Start | `.tun` | – | 0 | 10,4 18,4 | F15,04 / F14,4 (600) |
| Start | `.st-link--stark` | #ffffff | 3 | 11,2 17,6 | F18 · F16,18 (600) |
| Start, White-Label | `.st-link--stark` | – | 0 | 0 | F18 · F16,18 (600) |
| Start, White-Label | `.st-link` | – | 0 | 17,6 0 0 | F18 · F16,18 (400) |
| Start | `.st-link--stark` | – | 3 | 11,2 17,6 | F18 · F16,18 (600) |
| Start | `.st-link` | – | 3 | 11,2 17,6 | F18 · F16,18 (400) |
| Start | `.tun` | #b8420f | 0 | 10,4 18,4 | F14,4 (600) |
| White-Label | `.tun` | #b8420f | 0 | 10,4 18,4 | F15,04 (600) |
| Webdesign, WooCommerce, Wartung, Über mich, Landingpage, Conversion, GA4, Server-Side, Performance, Meta Ads | `.tun` | #b8420f | 0 | 10,4 18,4 | M12,48 (500) |
| Webdesign, Wartung, Referenzen, Über mich, Technisches SEO, Übernahme, Landingpage, Conversion, GA4, Server-Side, Performance, Meta Ads | `.textlink` | – | 0 | 4 0 3 | M12,48 (400) |
| Webdesign, Wartung, Referenzen, Über mich, Technisches SEO, Übernahme, Landingpage, GA4, Server-Side, Performance, Meta Ads, Blog | `.tun` | #ef8b4d | 0 | 10,4 18,4 | M12,48 (500) |
| Webdesign | `.tun` | #b8420f | 0 | 10,4 11,2 | – · M12,48 (500) |
| WooCommerce | `.shop-start` | #171412 | 3 | 0 15 | F13 (500) |
| Agentur | `.tun` | #b5461a | 2 | 16 24 | U12,48 (500) |
| Agentur | `.tun` | – | 2 | 16 24 | U12,48 (500) |
| Agentur | `.agentur-textlink` | – | 0 | 0 | U13,12 (600) |
| White-Label | `.st-link--stark` | – | 0 | 0 0 11,2 | S21,6 (500) |
| White-Label | `.st-link--stark` | #b8420f | 3 | 0 17,6 | F14,4 (600) |
| Kontakt | `.contact-choice` | #ffffff | 3 | 17,6 | F18 · – (620) |
| Kontakt | `.contact-choice` | #ffffff | 3 | 11,2 | – · F15,04 (620) |
| Landingpage, Performance, Meta Ads | `.tun` | – | 0 | 10,4 18,4 | M12,48 (500) |
| Website | `.btn` | #b8420f | 3 | 11,2 17,6 | F18 / F13,12 · F16,18 / F13,12 (600) |
| Website | `.btn` | – | 3 | 11,2 17,6 | F18 / F13,12 · F16,18 / F13,12 (600) |
| Website | `.aw-produkt-cta` | #f4f1ec | 3 | 0 17,6 | F18 · F16,18 (650) |
| Website | `.btn` | #ef8b4d | 3 | 11,2 17,6 | F18 · F16,18 (600) |
| Server-Side | `.contact-submit` | #ef8b4d | 0 | 17,6 | M13,6 (600) |
| Server-Side, Solar-Kauf, Wärmepumpen, B2B Solar | `.hu-sticky-cta__primary` | #ef8b4d | 0 | 12 18 | – · F14,72 (700) |
| Beispielartikel, Aroundhome, Checkfox | `.nexus-article-context__link` | #b8420f | 0 | 11,2 17,6 | M9,92 (800) |
| Beispielartikel, Aroundhome, Checkfox | `.nexus-article-context__link` | – | 0 | 11,2 17,6 | M9,92 (800) |
| Beispielartikel | `.hu-tun` | – | 0 | 10,4 18,4 | M12,16 (500) |
| Beispielartikel | `.hu-tun` | #ef8b4d | 0 | 10,4 18,4 | M12,16 (500) |
| Beispielartikel | `.nexus-blog-notify__button` | #b8420f | 0 | 0 28 | M12,16 (500) |
| Beispielartikel | `.btn` | #ef8b4d | 0 | 0 28 | M12,16 (500) |
| Glossar | `.glossary-filter` | #171412 | 0 | 5,6 17,6 | F15 (400) |
| Glossar | `.glossary-filter` | #ffffff | 0 | 5,6 17,6 | F15 (400) |
| Solar-Kauf | `.hu-buy__button` | #e28a66 → #d77a55 | 8,8 | 14,4 20 | F15,36 (750) |
| Solar-Kauf | `.hu-buy__button` | – | 8,8 | 14,4 20 | F15,36 (750) |
| Solar-Kauf | `.hu-buy__text-link` | – | 0 | 0 | F16 (700) |
| Solar-Kauf | `.hu-buy__button` | #e28a66 → #d77a55 | 8,8 | 14,4 20 | F15,36 (700) |
| Aroundhome | `.hu-cpo-calculator__cta` | #b8420f | 0 | 11,2 28 | F18,08 · F18 (750) |
| Aroundhome | `.hu-aroundhome__button` | #b8420f | 0 | 11,2 28 | F15,2 (750) |
| Checkfox | `.hu-cpo-calculator__cta` | #b8420f | 0 | 10,85 22 | F18,08 · – (800) |
| Checkfox | `.hu-checkfox__button` | #b8420f | 0 | 11 20 | F18,08 · F18 (760) |
| Checkfox | `.hu-cpo-calculator__cta` | #b8420f | 0 | 10,8 22 | – · F18 (800) |
| Wärmepumpen | `.hu-intercept__cta-primary` | #c9974a | 4 | 16 28 | F16 (600) |
| Wärmepumpen | `.hu-intercept__cta-secondary` | – | 4 | 16 28 | F16 (600) |
| B2B Solar | `.hu-intercept__cta-primary` | #e1a078 → #dc966c | 11,2 | 14,4 21,6 | F15,36 (760) |
| B2B Solar | `.hu-b2b__text-link` | – | 0 | 0 | F14,72 (700) |
