# Versuch: Kostenlose Ersteinschätzung

**Beendet, abgeschaltet am 2026-12-30.** Direktinteressenten ohne fertiges
Projekt bekamen auf der Startseite einen niedrigschwelligen ersten Schritt: URL
schicken, drei Befunde schriftlich zurück, ohne Verpflichtung. Der Versuch war
auf acht Wochen angelegt und per Schalter vollständig zurücknehmbar.

## Abschluss

- Die Laufzeit endete am 2026-11-20, ohne dass eine Entscheidung fiel.
- Am 2026-12-30 hat der Betreiber den Versuch abgeschaltet, mit der Folge, die
  die Regel unten für „Abschalten“ vorsieht: Die Projektanfrage ist wieder der
  einzige Button.
- Einsendungen nicht ausgewertet: Die Wochentabelle unter „Messung“ ist leer,
  dieses Repo enthält keine Zahlen. Eine Aussage über Wirkung oder Nachfrage
  lässt sich daraus nicht ableiten.
- Der Schalter steht im Kanon auf `false`. Code und An-Zustand bleiben als
  Rückweg erhalten und getestet.
- Mit dem Abschalten enden diese Klick-Aktionen: `home_case_ersteinschaetzung`,
  `home_offers_ersteinschaetzung`, `home_close_ersteinschaetzung`,
  `website_offer_ersteinschaetzung` und die Aktionen `…_close_ersteinschaetzung`
  der Abschluss-Tafeln in den drei Artikeln. `home_case_contact` beginnt
  mit demselben Livegang; Auswertungen davor und danach nicht zusammenlegen.

Die Abschnitte darunter sind das Protokoll des Versuchs.

## Laufzeit

| | Datum |
| --- | --- |
| Schalter an | 2026-09-23 (#440) |
| Zählung ab | 2026-09-25: Relaunch der Startseite als Strecke (#453, #455). Was vorher einging, lief auf einer anderen Seite und zählt nicht mit. |
| Ende | Zählbeginn + 8 Wochen: 2026-11-20 |
| Startseite | Einfrierung durch den Auftrag zur finalen Fassung vom 2026-10-02 aufgehoben. Der Livegang dieser Fassung wird als neue Beobachtungsphase notiert; Daten davor und danach nicht zusammen auswerten. |

## Entscheidung am Ende

Festgelegt vor dem ersten Ergebnis, damit die Zahl die Entscheidung trifft und
nicht umgekehrt. „Passend“ heißt: ein Vorhaben, das ich als Projekt annehmen
würde (WordPress, Tracking oder Conversion für ein Unternehmen, kein
Privatprojekt, kein reiner Preisvergleich).

| Ergebnis nach 8 Wochen | Entscheidung |
| --- | --- |
| Mindestens ein bezahltes Gespräch oder Projekt aus einer Ersteinschätzung | Behalten |
| Kein bezahltes Gespräch, aber mindestens die Hälfte der Einsendungen passend | Vier Wochen verlängern, dann dieselbe Regel |
| Weniger als die Hälfte passend, oder keine Einsendung | Abschalten; die Projektanfrage wird wieder der einzige Button |

Die Abbruchregel unten gilt daneben weiter.

## Was sich ändert, solange der Schalter an ist

- **Startseite `/`**: Fall, Ersteinschätzungs-Karte nach den Angeboten und
  Seitenabschluss führen zur Ersteinschätzung. Der Kopf führt seit 2026-10-22
  auch bei aktivem Versuch zur Projektanfrage, davor zur Ersteinschätzung. Die Hauptaktion im Hero führt unabhängig vom Versuch
  zur Projektanfrage; daneben „Leistungsumfang & Preise“. Ein Preislink im
  Kicker entfällt, der Kanonpreis bleibt Klartext. Kanon-Schalter und Texte
  bleiben zentral; Vorher/Nachher des Hero-Routingwechsels separat auswerten.
  Schalter aus: Projektanfrage in Kopf, Hero, Fall und Abschluss; die Karte
  nach den Angeboten und die Ersteinschätzungs-Karte im Abschluss entfallen.
- **`/kontakt/?focus=ersteinschaetzung`**: Kurzformular mit drei Feldern
  (seit 2026-10-03): Website-URL (Pflicht), „Was soll die Seite erreichen?“
  (ein Satz, optional) und E-Mail, dazu die Datenschutz-Checkbox. H1 „Welche
  Website soll ich mir ansehen?“, Button „Drei Befunde anfordern“, darunter die
  Antwortzeit aus dem Kanon. Kein Name, kein Themenschritt. Das Anliegen bleibt
  `request_type=ersteinschaetzung`. Der Server zählt jede Einsendung zusätzlich
  als `anfrage_gesendet` mit `form=ersteinschaetzung` (Admin-Seite
  „Anfrage-Eingänge“); die Betreff-Zählung bleibt daneben bestehen.
- **Mails**: Die interne Benachrichtigung und die Bestätigung tragen im
  Betreff das Präfix `[Ersteinschätzung]`.

Die finale Homepage-Fassung aktualisiert Title, Meta und das gemeinsame
FAQ-Array. `/kontakt/` behält ihre SEO- und Schema-Verträge. `/kontakt/` ohne Parameter und alle anderen Seiten verhalten sich
wie vorher.

### Zusätzlicher Einstieg: Beitrag `/website-relaunch/` (seit 2026-09-24)

Die Abschluss-Tafel des Beitrags (`[hu_abschluss variante="ersteinschaetzung"]`,
`inc/editorial-bausteine.php`) führt mit derselben URL, demselben Button-Text
und denselben Kanon-Texten in die Ersteinschätzung. Daneben steht
„Relaunch-Projekt anfragen“ (`/kontakt/?type=project&focus=relaunch`). Hooks:
`blog_relaunch_close_ersteinschaetzung` und `blog_relaunch_close_project`.
Ist der Schalter aus, zeigt die Tafel nur die Projektanfrage; Titel und Ablauf
kommen dann aus `hu_project_request_text()` statt aus dem Artikel. Dasselbe gilt
für `/agentic-coding/` und `/wordpress-seo-keine-anfragen/`. Die Links unter den
Werkzeugen „Relaunch“ und „Engpass“ führen dann ebenfalls zur Projektanfrage.

- **Zählung:** unverändert über das Betreff-Präfix. Einsendungen aus dem
  Beitrag laufen in dieselbe Summe wie die der Startseite.
- **Getrennt auswerten:** im CRM über die Herkunftsfelder der Einsendung.
  Ohne Einwilligung kennt der Kontaktablauf nur die interne Vorseite
  („Vorige Seite“, `_nexus_contact_previous_page_url` = `/website-relaunch/`),
  mit Einwilligung zusätzlich die Einstiegsseite („Einstiegsseite“,
  `_nexus_contact_entry_page_url`). Eine eigene Messung für den Beitrag gibt
  es nicht.
- Der Beitrag verlängert die Laufzeit nicht. Endet der Versuch, gilt für die
  Tafel dieselbe Entscheidung wie für die Startseite.

### Zusätzlicher Einstieg: `/wordpress-website-erstellen-lassen/` (seit 2026-10-16)

Unter dem Button des Umfangsrechners steht eine Zeile für Besucher, die den
Umfang nicht selbst einschätzen können: URL und ein Satz zum Ziel, Einordnung
innerhalb der kanonischen Antwortzeit. Link auf `hu_first_assessment_url()`,
Button-Text aus `hu_first_assessment_text( 'cta' )`, Hook
`website_offer_ersteinschaetzung`. Die Hauptaktion „Weiter zur Anfrage“
bleibt unverändert. Ist der Schalter aus, entfällt die Zeile.

- **Zählung:** wie beim Beitrag über das Betreff-Präfix, getrennt auswerten
  über die Vorseite `/wordpress-website-erstellen-lassen/`.
- Verlängert die Laufzeit nicht.

### Preiskorrektur am 2026-09-26

Der Website-Preis auf der Startseite sinkt. Statt eines Einstiegspreises ohne
Seitenangabe gilt Website Kompakt: Festpreis für bis zu drei Seiten, jede
weitere Seite zum Zusatzpreis (Werte im Kanon, Herleitung und alter Betrag in
`docs/decisions/preise-website-landingpage.md`). Das ist
eine Preiskorrektur für alle Wege und nach der Regel oben erlaubt. Ein
niedrigerer Preis kann die Zahl direkter Projektanfragen erhöhen. Bei der
Auswertung Anfragen vor und nach dem 2026-09-26 getrennt ansehen.

### Umbau der Startseite am 2026-10-01

Der Betreiber hat den Freeze für Reihenfolge und Leistungen aufgehoben. Geändert
ab Deploy: Der Prüfstand wandert von Position 02 hinter die Arbeiten und wird ein
schmaler heller Streifen statt einer dunklen Tafel. Die drei Leistungskarten
werden fünf Zeilen (neu: Landingpage, Conversion-Optimierung); Zeilen mit
Produktseite bekommen neben der Anfrage den Sub-CTA „Was drinsteckt“. Hero und
Abschluss, also die beiden Buttons des Versuchs, bleiben unverändert.

Die Änderung ging in zwei Deploys live. **Trennpunkt für die Auswertung ist der
erste Deploy: 2026-10-01, 23:16 Uhr MESZ (21:16 UTC), Pull Request 511.** Er
brachte die neue Reihenfolge (Prüfstand hinter den Arbeiten) und die fünf Zeilen.
Pull Request 513 folgte danach mit dem schmalen Prüfstand-Streifen, dem Link der
Website-Zeile auf die neue Produktseite und den eindeutigen Hook-Namen; er ändert
nichts mehr an der Reihenfolge. Einsendungen vor und nach dem ersten Deploy
getrennt ansehen. Die Entscheidungsregel gilt unverändert; die Zählung danach
läuft auf einer anderen Seitenstruktur und ist mit der davor nur eingeschränkt
vergleichbar. Ein längerer Weg bis zu den Preisen oder neue
Ausgänge zu Produktseiten können Anfragen vom Hero-Button wegziehen.

### Hero als Messfläche (Auftrag 2026-10-02)

Nachtrag 04.10.2026: Der Nutzer hat die Verdichtung der Hauptaktion bestätigt.
`home_head_ersteinschaetzung` ist deshalb im Hero stillgelegt, dort gilt
`home_head_contact`. Eine klare Tafel nach den Angeboten behält
`home_offers_ersteinschaetzung`. Die folgende Messflächen-Hypothese beschreibt
die vorige Fassung; ihre Hero-Klickzahlen nicht mit der neuen Projektanfrage
als derselben Conversion vergleichen. Herkunftsprotokoll und Stationslinks
bleiben technisch unverändert.

Die nächste Änderung betrifft nur den Kopf und Abschnitt 01. Hero und Kopf
bilden ein dunkles Messinstrument. Ein Herkunftsetikett und der Besuch als
Signal führen auf einer Bahn von Klick über Seite bis Formular. Die sechs
Stationslinks öffnen die bestehenden Akkordeons in Abschnitt 02.

**Hypothese:** mehr Ersteinschätzungs-Klicks aus dem ersten Bildschirm und mehr
Stationsöffnungen. Sechs Wochen ab dem tatsächlichen Livegang auswerten:

- `home_head_ersteinschaetzung`, `data-track-section=hero`: Anteil der
  Hero-Klicks an Startseitenaufrufen, verglichen mit den sechs Wochen davor.
- `home_hero_station`, `data-track-label={slug}`: Anteil der Aufrufe mit
  mindestens einer Stationsöffnung und Verteilung auf die sechs Slugs.
  Dieser Hook ist neu; vor dem Release gibt es dafür keine vergleichbare
  Ereignisreihe. Erst ab Livegang eine Baseline bilden.
- Herkunftsmix und passende Einsendungen daneben betrachten. Mehr Klicks
  allein belegen keinen zusätzlichen Umsatz; Vorher/Nachher ist bei
  verändertem Traffic kein kausaler Nachweis.

### Preisblock in zwei Ausgangslagen (Repo 2026-11-13)

Die sechs Angebotszeilen stehen unter zwei Marken (neu bauen 01–03,
bestehende Website 04–06); Website- und Landingpage-Zeile nennen den
Textumfang. Hooks, Ziele und die Ersteinschätzungs-Tafel bleiben gleich.
Empfehlung: erst nach dem Versuchsende am 2026-11-20 mergen, damit die letzte
Versuchswoche nicht mit einer Preisblock-Änderung vermischt wird. Den
tatsächlichen Livegang hier nachtragen; `home_offer_*`-Klicks davor und danach
getrennt auswerten.

Livegang und Ende der Beobachtung werden nach dem erfolgreichen Deploy
notiert. Die `data-track-*`-Hooks sind vorhanden; die lokale Messfläche
sendet keine Ereignisse. Vor der Auswertung prüfen, ob das bestehende
Tracking die beiden Hooks erfasst. Keine neue Analytics im Messmodul.

## Wo was steht

| Was | Wo |
| --- | --- |
| Schalter `HU_EXPERIMENT_ERSTEINSCHAETZUNG` | `blocksy-child/inc/canon/messaging-canon.php` |
| Alle Texte, Kennung `ersteinschaetzung`, Betreff-Präfix | `hu_first_assessment_text()` im selben Abschnitt |
| URL `/kontakt/?focus=ersteinschaetzung` | `hu_first_assessment_url()` |
| Antwortzeit | `hu_response_promise()`, keine eigene Fassung |
| Buttons Startseite | `blocksy-child/front-page.php`, Stil in `assets/css/system.css` (`.tun`), Anordnung in `assets/css/startseite-strecke.css` |
| Abschluss-Tafel im Beitrag | `[hu_abschluss]` in `blocksy-child/inc/editorial-bausteine.php`, Intro ohne Antwortzeit `hu_first_assessment_text( 'intro_short' )` |
| Formular-Variante | `blocksy-child/page-kontakt.php`, `assets/js/fahrplan-kontakt.js` |
| Validierung, Betreff-Präfix | `blocksy-child/inc/contact-page.php` |

Das Formular ist das bestehende `/kontakt/`-Formular am Endpoint
`nexus/v1/contact-request`. Neu ist nur der Anfragetyp `ersteinschaetzung`.
Im CRM landet die Einsendung als `nexus_contact` mit Quelle `general_inquiry`
und `_nexus_contact_request_type = ersteinschaetzung`. Neue Felder, Quellen
oder Segmente gibt es nicht.

## Schalter

Standard ist aus. Wieder einschalten ohne Deploy über `wp-config.php`:

```php
define( 'HU_EXPERIMENT_ERSTEINSCHAETZUNG', true );
```

Steht dort noch ein eigener Wert, gilt dieser vor dem Kanon.

Ist der Schalter aus, zeigt die finale Startseite Projektanfragen und
`/kontakt/` verhält sich wie vor dem Versuch; `?focus=ersteinschaetzung` fällt auf die normale Projektanfrage
zurück. Einzige Ausnahme: Der Endpoint nimmt eine Ersteinschätzung weiter an
und versieht die Mails mit dem Präfix. Sonst ginge eine Einsendung aus einer
noch zwischengespeicherten Seite nach dem Abschalten verloren.

## Messung

Gezählt wird nur über den Betreff. Kein Cookie, kein Skript, kein
Consent-Banner, keine neue Analytics.

- **Einsendungen**: Mails im Postfach kontakt@hasimuener.de mit
  `[Ersteinschätzung]` am Anfang und „Neue Ersteinschätzung“ im Betreff. Die
  Bestätigung geht an die einsendende Person, nicht ins eigene Postfach.
  Antworten darauf beginnen mit „Re:“ und zählen nicht als Einsendung.
- **Bezahlte Gespräche**: trägt der Betreiber selbst nach.

Schlägt die interne Mail fehl, steht die Einsendung trotzdem im CRM
(Anfragetyp „Ersteinschätzung“); der Fehler wird protokolliert.

| Woche | Einsendungen | davon bezahlte Gespräche | Notiz |
| --- | --- | --- | --- |
| 1 | | | |
| 2 | | | |
| 3 | | | |
| 4 | | | |
| 5 | | | |
| 6 | | | |
| 7 | | | |
| 8 | | | |
| **Summe** | | | |

## Beobachtung der finalen Fassung

Repo-Umsetzung: 2026-10-02. Livegang und Beginn der Beobachtung sind noch offen.
Hypothese: Fall vor Preis und die Herkunftszeile erhöhen den Anteil der
Ersteinschätzungen über den Fall-CTA. Nach sechs Wochen ab Livegang werden
`home_case_ersteinschaetzung` und `home_head_ersteinschaetzung` sowie die
Qualität der daraus entstandenen Einsendungen verglichen. Der Kopf trug
bis 2026-10-22 separat `nav_header_ersteinschaetzung`; Preise und Abschluss tragen eigene
Hooks. Kein neuer Analytics-Code, Speicher oder Netzaufruf wird ergänzt.
Die Herkunft bleibt lokal und wird nicht als CRM- oder Kampagnendatum ausgegeben.

Die ursprüngliche Entscheidung über die Ersteinschätzung bleibt bestehen;
vorherige und spätere Phase werden separat berichtet. Keine Ergebnisse oder
Einsendungszahlen aus der Umsetzung ableiten.

## Abbruchregel

Kommen überwiegend Anfragen, die ich nicht annehmen will, wird der Schalter
ausgeschaltet. Das geht jederzeit, auch vor Ablauf der acht Wochen.

## Nach dem Ende

- **Behalten**: Den Versuch in den regulären Routing-Vertrag übernehmen
  (`docs/architecture/CONVERSION_ROUTING.md`) und den Abschnitt „Versuch“ im
  Kanon umbenennen.
- **Zurücknehmen** (gewählt): Schalter aus. Den Code später in einem eigenen PR
  entfernen. Einsendungen im CRM bleiben erhalten.

## Manuell nach einem Wiedereinschalten

- Eine Testeinsendung über `/kontakt/?focus=ersteinschaetzung` schicken und
  prüfen, dass sie mit dem Präfix bei kontakt@hasimuener.de ankommt. Den
  Empfänger der internen Mail bestimmt die Laufzeit (`admin_email` bzw. der
  Filter `nexus_contact_notification_email`), nicht das Repo.
- Die drei Befunde pro passender Einsendung schreibt der Betreiber selbst.
  Über dem Formular steht die Antwortzeit direkt nach der Zusage. Besucher
  lesen sie deshalb als Frist für die Befunde oder die Absage.
