# Präzision 2027 · Wie wird aus dem ersten Klick ein Auftrag?

## Regie für Webdesign Hannover

Stufe 2. Wer eine Website plant, soll am Küchenstudio sehen, wie die erste Suche dem späteren Auftrag zugeordnet wird. Die vier Textkapitel führen, das Bild zeigt jeweils die Sicht der Kundin oder des Vertriebs. Der Strich unter dem Bild zeigt, wie viel vom Weg erklärt ist. Der CTA „Meinen Anfrageweg besprechen“ bleibt direkt erreichbar.

Eine bewegte Gruppe im Blick. Bild und Text stehen fest, nur die Beschriftung wechselt und die Linie wächst. Auf dem Handy sitzt die Abbildung über dem Text. Bei wenig Höhe bleibt sie im Dokumentfluss. Hero, H1, Fließtext, echte Beträge, Links und Arbeitsproben sind sofort verfügbar. Im Preisbeispiel ordnen sich drei Varianten einmal ein. Im Fragenregister bestätigt ein Zeichen den Zustand des nativen Schalters.

Ohne JS, bei Datensparmodus, reduzierter Bewegung oder fehlender Beobachter-API bleiben das Projektbild und alle vier Kapitel lesbar. Ohne CSS-Zeitachse reichen vier diskrete Stufen. Kein zusätzlicher Download oder Scroll-Handler. Prüfen bei 390 und 1440 px, mit Tastatur, Rückwärtsscrollen, 4× CPU und drei mobilen Lighthouse-Läufen je Stand.

## Drei Arten für sechs Seiten

Die Zeiten und Kurven kommen aus `system.css`. A steht für `--ease-aus` (0.22, 1, 0.36, 1), W für `--ease-weich` (0.4, 0, 0.2, 1). Die drei Zeitwerte sind `--t-mikro` (130 ms), `--t-norm` (200 ms) und `--t-gross` (620 ms, Obergrenze). Beträge, echte Messwerte und deren Einheiten stehen in der endgültigen Form im HTML. Ein Zähler würde beim Vergleich zeitweise falsche Preise zeigen.

| Art | Frage | Umsetzung |
|---|---|---|
| Aufbau | Was gehört zusammen? | Drei Zeilen eines Angebots bewegen sich einmal um `--s1` (11,2 px bei 16 px Basis) auf ihre Position. 200 ms A, 0/50/100 ms Versatz. Beträge bleiben deckend. Beim Kapitelwechsel wechselt nur die Bildlegende über 200 ms W, ohne Weg. |
| Linie | Wie weit reicht der Weg? | Ein Messstrich wächst von links mit `scaleX`, ohne Verschiebung. Linear an die Lesehöhe gekoppelt, ohne Zeitverzögerung. Ohne Zeitachse je Kapitel ein Viertel in 200 ms A. |
| Rückmeldung | Ist die Antwort offen? | Das zweite Segment des Pluszeichens dreht sich beim Klick um 90° in 130 ms W. Der Fokusrahmen und die Antwort selbst sind sofort da. Touch braucht kein Hover. Künftige Pfeile höchstens 3 px in 200 ms A, nur bei feinem Zeiger mit Hover. |

Pro Seite höchstens ein Abschnitt, in dem das Scrollen eine fachliche Reihenfolge erklärt. Lesestoff und Preislisten bekommen keinen zweiten Scrollverlauf. Der Nutzer kann springen, zurücklesen und ohne Wartezeit handeln.

## Abschnittsauswahl

Die Links zeigen Ausschnitte des Ausgangsstands bei 1440 px. Für die Aufnahmen wurden überlagernde Kopfzeile und Chat ausgeblendet. Die sechs Seiten bleiben in ihrer Reihenfolge und behalten Wortlaut und Ziele.

| Seite und Fokus | Vorher | Nachher | Warum |
|---|---|---|---|
| Startseite · Stufe 2 · sechs Stationen bis zum Auftrag | [Angebote](../qa/motion-2027/home-1440-0.webp) | Leistungsnamen links als Register, Preise rechts bündig, gemeinsamer Fuß für Hinweise | Der lange Wechsel aus gleich gewichteten Zeilen erschwert die Suche nach der passenden Einstiegssumme. |
| / | [Projektfragen](../qa/motion-2027/home-1440-1.webp) | Kürzere Antwortbreite und sichtbare Markierung der offenen Frage | Die sechs gleichförmigen Zeilen lassen beim Zurücklesen wenig Orientierung. |
| Webdesign Hannover · Stufe 2 · Suche bis CRM | [Preisbeispiel](../qa/motion-2027/webdesign-hannover-1440-0.webp) | **Prototyp** · dunkle Tafel mit tabellarischen Beträgen und abgesetzter Erläuterung | Der Einstiegspreis und die drei Vierseitenangebote wirken wie vier gleichartige Preise. |
| /webdesign-hannover/ | [Vor dem Entwurf](../qa/motion-2027/webdesign-hannover-1440-1.webp) | **Prototyp** · Nummern 01–08, gemeinsame Textkante, Minus und Akzent für die offene Frage | Die gleichartigen Pluszeilen erschweren es, eine Antwort wiederzufinden. |
| WooCommerce · Stufe 2 · Klick bis Kauf | [Nächster Schritt](../qa/motion-2027/woocommerce-agentur-hannover-1440-0.webp) | Einmalige Beträge in einer Preisspalte, laufende Betreuung durch Schlusslinie absetzen | Monatspreis und Einzelaufträge verschwimmen in einer Liste. |
| /woocommerce-agentur-hannover/ | [Vor dem Auftrag](../qa/motion-2027/woocommerce-agentur-hannover-1440-1.webp) | Überschrift und erste Zeile ausrichten, offene Antwort einrücken | Kurze und lange Fragen stehen gleich weit vom Schalter entfernt. |
| WordPress-Agentur · Stufe 1 · kein Scrollmoment | [Leistungen](../qa/motion-2027/wordpress-agentur-1440-0.webp) | Anlass als knappe Randnotiz, Leistungsname und Erklärung auf einer Achse | Die wiederholten drei Spalten verlangen beim Lesen jedes Eintrags mehrere Blicksprünge. |
| /wordpress-agentur/ | [Fragen zur Agentur](../qa/motion-2027/wordpress-agentur-1440-1.webp) | Antwortzeit in die Randspalte und Fragen als ruhiges Register setzen | Der Hinweis auf die Antwortzeit konkurriert mit der ersten Frage. |
| WordPress-Wartung · Stufe 2 · wo bricht eine Anfrage ab? | [Wartungsvertrag](../qa/motion-2027/wordpress-wartung-1440-0.webp) | Preis und Monatseinheit an einer Grundlinie, gemeinsamer Leistungsumfang unter beiden Varianten | Die Zwillingsflächen trennen, was für beide Tarife gilt. |
| /wordpress-wartung/ | [Wartungsfragen](../qa/motion-2027/wordpress-wartung-1440-1.webp) | Frage und Antwort an einer Lesekante, aktiven Eintrag mit einem Strich markieren | Bei zehn fast identischen Zeilen geht die offene Position leicht verloren. |
| Kontakt · Stufe 1 · nur Eingaberückmeldung | [Was passiert danach?](../qa/motion-2027/kontakt-1440-0.webp) | Zusage und Antwortzeit typografisch bündeln | Die beiden Alternativlinks und der Antworttext wirken wie ein einziger Absatz. |
| /kontakt/ | [Andere Einstiege](../qa/motion-2027/kontakt-1440-1.webp) | Zwei kompakte Verweise mit fester Pfeilkante, direkte Mail eigenständig darunter | Die ähnlichen Linkblöcke haben beinahe das Gewicht des Formulareinstiegs. |

Die angefragte Adresse `/wordpress-agentur/` führte beim Abruf auf `/wordpress-agentur-hannover/`. Das ist dieselbe Prüfung. Die Weiterleitung bleibt bestehen.

## Prinzipien aus den Referenzen

HTML und ausgelieferte Stylesheets wurden abgerufen und ausgewertet. Das ist eine statische Sicht auf die Bewegungsregeln. Es wurden keine fremden Inhalte oder Implementierungen übernommen.

- [Linear](https://linear.app) trennt schnelle Linkzustände von größeren Abschnitten. Das Preisblatt darf nie die erste Handlung verzögern.
- [Stripe](https://stripe.com) koordiniert Pfeil, Bewegung und Deckkraft. Die Kapitellegende und ihr Messstrich beziehen sich deshalb auf dieselbe Lesestelle.
- [Rauno](https://rauno.me) behandelt Deckkraft und Position als getrennte Entscheidungen. Beim Bildwechsel bleibt das Foto stehen.
- [Vercel](https://vercel.com) zeigt Aktivität innerhalb eines festen Rasters. Eine Linie unter der Abbildung reicht für den Verlauf.
- [Family](https://family.co) verwendet kurze, rasch auslaufende Transformationen. Das FAQ-Zeichen reagiert direkt und ohne Nachschwingen.

## Nach Freigabe

1. Im PHP-Enqueue nur die sechs aufgelösten Routenkontexte freischalten. Die jeweilige Hülle erhält ein Opt-in. Innerhalb der Hülle werden `data-motion` und `data-motion-stagger` ausgewertet. Keine Erkennung über Teilstrings der URL. Die Variante des Agentur-Slugs zählt nur einmal.
2. Gemeinsame Regeln in `system.css` unter der Hülle. Ein kleines `assets/js/motion.js` unter 3 KB minifiziert, ein IntersectionObserver für einmalige Gruppen, danach `unobserve`. Nur Ziele außerhalb des ersten Bildschirms vorbereiten. Ohne Unterstützung, bei Fehler, Fokus im Ziel, Save-Data oder Reduce gilt sofort die lesbare Enddarstellung. Präferenzwechsel beenden laufende Effekte. Kapitel bleiben für die Leserichtung beobachtbar. Native View-Timelines steuern kontinuierlichen Fortschritt ohne Scroll-Listener.
3. Cross-Document View Transitions erst mit einem zweiten freigegebenen Dokument testen. Die Regel dafür nur auf freigegebenen Seiten und bei erlaubter Bewegung ausliefern, da eine globale At-Regel nicht durch einen Nachfahrenselektor eingeschränkt wird. Eindeutiger Name für die sichtbare Kopfzeile, keine Animation ihres Snapshots, Inhalt über Deckkraft in 200 ms W wechseln. Ohne Unterstützung normale Navigation. Bei Save-Data kein Opt-in. Keine Änderung am Router.
4. Im Modul-PR die alten Dateien erhalten. Danach pro Route visuelle Teile ablösen und doppelte Initialisierung verhindern. Messung und Tabs, Shopsteuerung, Monitorabruf, Formular, Navigation und Chat bleiben bei ihren jeweiligen Besitzern. Mit White-Label, Referenzen und Artikeln geteilte Komponenten nie pauschal verändern.
5. Budget je Route vor und nach dem Build messen. Das gemeinsame Skript erst einbinden, wenn die eingesparten Bytes dafür reichen. Große Bildflächen, gleichzeitige Deckkraftwechsel und wechselnde Schriftmetriken sind die Hauptrisiken. Keine dauernden Layer, kein Polling. Tastatur, sichtbarer Fokus, Kontrast, 320-px-Umbruch, dynamisches Reduce, zurück/vor, langsame CPU und unveränderte Ziel- und Trackingwerte prüfen. Screenreader manuell gegenprüfen.

[Bestand, Vorher/Nachher und Messprotokoll](../qa/motion-2027/README.md)
