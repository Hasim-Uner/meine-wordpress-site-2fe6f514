# Webdesign Hannover · Prototyp und Bestand

[Konzept und zwölf Abschnittsaufnahmen](../../ux/motion-upgrade-2027.md) · Basis [f980ebf](https://github.com/Hasim-Uner/meine-wordpress-site-2fe6f514/commit/f980ebfe102356cce2280be0a4c888c1c6308ce9) · Etappe 1

Wie wird aus der Suche nach einer Küche ein messbarer Auftrag? Die Abbildung wechselt von der Suche über Gestaltung und Aufmaß zum CRM. Das Foto steht still. Der Preisvergleich hat eine eigene Tafel, die FAQ ein Register. Geändert wurden ausschließlich `blocksy-child/page-webdesign-hannover.php`, `blocksy-child/assets/css/webdesign-hannover.css`, `blocksy-child/assets/js/webdesign-hannover.js` und die Dokumentation. Kein Skript entfernt. Keine Arbeit im WordPress-Backend.

| Aufnahme | Vorher | Nachher |
|---|---|---|
| 1440 × 900 | [Film](vorher-1440.mp4) · [Preise](webdesign-hannover-1440-0.webp) · [FAQ](webdesign-hannover-1440-1.webp) | [Film](nachher-1440.mp4) · [Preise](prototyp-1440-0.webp) · [FAQ](prototyp-1440-1.webp) |
| 390 × 844 | [Film](vorher-390.mp4) · [Preise](webdesign-hannover-390-0.webp) · [FAQ](webdesign-hannover-390-1.webp) | [Film](nachher-390.mp4) · [Preise](prototyp-390-0.webp) · [FAQ](prototyp-390-1.webp) |

Playwright `recordVideo`, danach MP4. Der Sprung von der vierten Station zum Preisblatt kürzt die Aufnahme ab. Er ist kein Verhalten der Seite.

## Messgrundlage

Der Feinschliff ist im Theme enthalten. Der optionale Plan fehlt im Checkout. Die beim Abruf ausgelieferte Webdesign-Seite hatte noch kein Küchenbeispiel. Deshalb stammen beide Vergleichsstände aus dem echten PHP-Template über `scripts/tests/render-page.php`, eingebettet in dieselbe lokal gespeicherte WordPress-Seitenhülle mit Parent-Theme, Schriften, Bildern und Skripten. Das Enqueue von `webdesign-hannover.js` entspricht dem Repository. Die anderen Seiten sind HTML-Abrufe mit lokalen Assets. Die Werte beschreiben dieses Labor, keine Live-Feldmessung. Es wurden weder Formulare versandt noch CRM- oder Kalenderaktionen ausgeführt.

## Bestand vor dem Prototyp

Verglichen wurden die Script-Tags der öffentlichen Antworten, die Enqueues des Themes, die Selektoren im gerenderten HTML und die zugehörigen CSS-Regeln. Angaben in px bei 16 px Basis. A und W bezeichnen die im [Konzept](../../ux/motion-upgrade-2027.md) definierten Kurven. „Nativ“ bedeutet, dass der Browser die Zeit oder Position bestimmt. Ein Strich steht für keine zeitliche Animation.

### Gemeinsame Dateien der sechs Seiten

| Datei | Aufgabe und Bewegung | Reduce | Ohne JS |
|---|---|---|---|
| `nexus-core.js` | Sprünge über lokale Anker mit nativem Smooth-Scroll, Weg je nach Ziel. Reveal-Observer auf 19 Agentur-Elementen, siehe unten. Zähler 1500 ms quartisch auslaufend, keine Treffer auf diesen sechs Seiten. | Reveal und Zähler ja, erzwungenes Smooth-Scroll nein | Fragmente, Zahlen und Inhalte sichtbar |
| `leiste.js` mit `system.css` | Mobilmenü schalten und Höhe bestimmen. Balken ±4 px, ±45°, Registerstrich scaleX, Pfeil 3 px, 200 ms A. Farbe 200 ms W. | Ja, Dauer praktisch null | Links bleiben im alternativen Navigationszustand erreichbar |
| `legal-modal.js` mit `style.css` | Overlay einblenden und Panel 12 px, 300 ms ease. Auch visibility im Bestand. | Keine eigene Reduktion im Modal | Rechtsseiten über reguläre Links |
| `cal-embed.js` | Lädt das Kalenderfenster erst auf Wunsch. Keine eigene Bewegung, Timing des externen Fensters offen. | Extern ungeprüft | Normales Linkziel |
| `skip-link-focus.js` mit `accessibility-navigation.css` | Fokus und Ankersprung. Skip-Link aus −100 % minus 2 rem, 120 ms ease. | CSS ja | Sprunglink vorhanden |
| Blocksy `static/bundle/main.js` | Parent-Bundle mit nachgeladenen Teilen. Kein eigener Kapitel- oder Zählablauf auf diesen Seiten identifiziert. | Nicht durchgängig geprüft | Hauptinhalt serverseitig |
| Inline-Loader → `chat-assistant.js` und CSS | Chat bei Bedarf. Leiste 12 px und Deckkraft, 200 ms A. Tippanzeige 1100 ms ease-in-out, Versatz 150 ms, im Bestand wiederholt. | Ja | Chat entfällt, Projektlinks bleiben |

### Seitenspezifische Dateien

| Seite und Datei | Aufgabe, Dauer, Kurve und Weg | Reduce | Ohne JS |
|---|---|---|---|
| Start · `startseite-strecke.js` | Leselinie scaleY 0–1 bei 45 % der Höhe per rAF. Observer für Messwerte und aktiven Leistungslink. Kennzahlen 620 ms A, 11,2 px, 0/80/160 ms. Tabs ändern Höhe über 240 ms A und blenden über 220 ms A mit 6 px ein. Stationen 200 ms A, 4 px. Hero-Begleittext 420 ms A, 10 px, 60–240 ms Versatz. | Übergänge reduziert, Linie folgt weiter direkt | Native Stationen, Preise und Text vorhanden, Live-Ladezeit entfällt |
| Start und Agentur · `glossary-links.js` | Positioniert Begriffshinweise. Hintergrund über 130 ms W, kein Weg. | Ja | Begriffslinks bleiben |
| Webdesign · `webdesign-hannover.js` | Im Checkout ein Observer für die Sequenz, Scroll- und Resize-Handler mit rAF. Legende 200 ms W und 620 ms A, 17,6 px. Zoom bis 1,16 und −4 % horizontal. Balken in Vierteln über 620 ms A. CSS-Auftritte linear über View-Timeline, 28 bzw. 17,6 px. Arbeitsprobe 350 ms ease-out, 11,2 px. | CSS ja, JS wechselt weiter das Kapitel | Statisches Projekt und vier Kapitel, native Auswahl und FAQ. Im Alt-CSS liefen einzelne Auftritte auch ohne JS. |
| Webdesign und Shop · `domdar.css` | Bildbeschriftung bei Radiowechsel, 350 ms ease-out, 11,2 px und Deckkraft. | Ja | Radios mit beiden Fotos |
| Shop · `shop-demo.js` | Wechselt erst auf Wunsch zum separaten `assets/shop-3d/viewer.js`. Bestehender Rundgang 15 s, Smoothstep zwischen Kamerapositionen, Rotation über eine Umdrehung, Nachlauf exponentiell. Kein Reveal-Observer. | Automatischer Film und Trägheit reduziert | Beide Fotos nutzbar |
| Agentur · `nexus-core.js` und `agentur-decision.css` | Elemente mit `.auf` einmalig, 600 ms A, 14 px und Deckkraft, Szenenversatz 0/60/120 ms. Linien scaleX 0–1, 600 ms A. Indexpfeil 4 px, 200 ms A. | Ja | Kein Pending-Zustand, Text sichtbar |
| Agentur · `navigation-ecosystem.js` | Scrollposition und Register per rAF. Strich scaleX und Breite 200 ms A, Farbe 200 ms W. | CSS teilweise | Verzeichnis und Anker vorhanden |
| Wartung · `wordpress-wartung.js` | Status und Datum aus öffentlichem Monitor, keine Animation. `wordpress-wartung.css` zeichnet die Teststrecke je nach Radiowahl bis zur Hälfte oder bis zum Ziel, scaleX 0–1, 620 ms A. | Linie statisch | Beide Szenarien schaltbar, Monitorlink bleibt |
| Kontakt · `contact.js` | Schaltet drei Schritte, setzt Fokus und Balkenbreite auf den jeweiligen Prozentwert, 200 ms A. Optionalsymbol 45° und Einzug 5,6 px, 130 ms W. Native weiche Sprünge zu Formular und Fehlern. | CSS reduziert, explizite Sprünge bleiben | Alle drei Schritte sichtbar, keine Prüfung der Übermittlung |
| Kontakt · `contact-events.js` | Ereigniszuordnung, keine Animation | – | Inhalte unabhängig |

`homepage-wow.js` lädt auf der kanonischen Startseite nicht. Die allgemeine Auftrittslogik von `startseite-strecke.js` benötigt `data-st-einblenden`, das auf dem geprüften Startseiten-Markup fehlt. Der White-Label-Maskenaufstieg ist hier ebenfalls inaktiv. Die CSS-Referenz `--t-lang` der alten Messbalken hat im geladenen System keinen Zeitwert. Diese Altlasten und die fremden Laufzeiten sind keine Freigabe für weitere Effekte.

## Messprotokoll

**TBT-Kriterium offen.** Lighthouse 13.9.0, mobil, Performance-Kategorie, Chromium 156, lokaler HTTP-Server mit gzip. Erst drei Läufe je Stand nacheinander, danach drei abwechselnde Paare zur Kontrolle der Streuung. Werte sind Mediane der jeweiligen drei Läufe. Der Prototyp erreicht in beiden Reihen 94 Punkte und CLS 0, hat aber eine höhere Total Blocking Time. Keine Aussage über echte INP-Werte.

| Serie | Stand | Leistung | LCP | CLS | TBT | TBT der Einzelläufe in ms |
|---|---|---:|---:|---:|---:|---|
| Nacheinander | Vorher | 94 | 2944 ms | 0 | 38 ms | 144 / 17 / 38 |
| Nacheinander | Prototyp | 94 | 2951 ms | 0 | 107 ms | 221 / 0 / 107 |
| Abwechselnd | Vorher | 94 | 2948 ms | 0 | 0 ms | 0 / 0 / 126 |
| Abwechselnd | Prototyp | 94 | 2956 ms | 0 | 69 ms | 69 / 13 / 165 |

Im Lighthouse-Ressourcenbericht sinkt die Übertragung externer Skripte von 22.792 auf 22.745 Byte. Das Seitenskript sinkt minifiziert von 832 auf 709 Byte, gzip von 470 auf 423 Byte. Das Seiten-CSS wächst minifiziert von 8.859 auf 10.507 Byte, gzip von 2.489 auf 2.859 Byte. Es gibt keine neue Laufzeitabhängigkeit.

**4× CPU.** Im Chromium-Trace liefen die vier Kapitel vorwärts durch. Die drei Preiszeilen starteten beim zweiten Besuch nicht erneut. Das 95. Perzentil der Frame-Abstände betrug bei beiden Breiten 16,8 ms. Beim automatisierten Scrollen traten je drei lange Tasks auf, maximal 85 ms am Desktop und 82 ms mobil. Die gemessenen Funktionsaufrufe der Routendatei dauerten maximal 0,9 bzw. 1,6 ms. Der Trace enthält unter anderem Scrollbefehle der Teststeuerung, Style- und Layoutarbeit. Die Ursache des TBT-Unterschieds ist damit nicht geklärt. Keine Zusage durchgängig flüssiger Darstellung auf echten Geräten.

**Bedienung.** Bei 1440 und 390 px liefen die Schritte 1 → 2 → 3 → 4 → 2 → 1 auch ohne CSS-Zeitachse passend zum Text. Bei Reduce, Save-Data, deaktiviertem JS und fehlendem IntersectionObserver standen das Projektbild und alle vier Textkapitel statisch bereit. Beim Umschalten auf Reduce während der Nutzung endete die Sequenz. Die FAQ ließ sich per Enter öffnen, der 2-px-Fokusring war sichtbar. Die dekorative Nummer ist für assistive Technik ausgeblendet. axe-core fand im geprüften Webdesign-Hauptbereich mit geöffneter erster Frage keine automatisiert erkennbaren Verstöße gegen die geprüften WCAG-2.0/2.1-A/AA-Regeln. Ein manueller Screenreader-Test steht aus.

**Grenzen.** Der Layout-Audit mit geöffneten Details meldet 40 Hinweise bei 390 und 34 bei 1440 px, darunter absichtlich visuell ausgeblendete Legends und Radiofelder, kurze Linkflächen unter dem 44-px-Richtwert und Abweichungen vom Prüfraster. Kein horizontaler Seitenüberlauf in den Stichproben bei 320, 390, 900 und 1440 px. Die sechs Zielseiten wurden bei beiden angeforderten Breiten mit Reduce und ohne JS auf Überschriften, Breite und vorhandene Bedienelemente geprüft. Kontakt zeigt ohne JS alle drei Schritte. Globales Ankerscrollen, Kalender, Chat und Altbewegungen anderer Seiten bleiben Bestand. Eine Abnahme aller sechs Seiten folgt erst nach der jeweiligen Umsetzung.

**Unverändert.** Der Text im gerenderten Hauptteil und alle 60 verglichenen href- und Tracking-Attribute stimmen überein. Auf `/blog/`, `/server-side-tracking-kosten/` und `/referenzen/` waren bei 1440 und 390 px Positionen und Maße der geprüften Abschnitte, H1, H2 und Summary-Elemente identisch. Keine globale CSS-, Formular-, Routing-, SEO- oder Deployment-Änderung.
