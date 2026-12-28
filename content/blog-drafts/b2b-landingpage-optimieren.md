## WordPress Publish-Pack

- Titel: B2B-Landingpage optimieren: Wo gehen passende Anfragen verloren?
- Slug: `b2b-landingpage-optimieren`
- Kategorie: Conversion & Landingpages
- Tags: B2B-Landingpage, Message Match, Formular, Lead-Qualifizierung, A/B-Test
- SEO-Titel (max. 60): B2B-Landingpage optimieren: Wo Anfragen verloren gehen
- Meta-Description (max. 155): Ihre B2B-Landingpage bekommt Klicks, aber kaum passende Anfragen? Prüfen Sie Anzeige, Angebot und Formular an einem Beispiel aus der Praxis.
- Excerpt: Eine Anzeige verspricht eine Preisauskunft, das Formular verlangt einen Gesprächstermin. An solchen Übergängen zeigt sich, was Sie an Ihrer Landingpage zuerst ändern sollten.
- Hero-Bild: unverändert
- Primärer CTA: unverändert über das Template („Anfrageweg analysieren lassen“, daneben „Neue Landingpage erstellen lassen“)
- Primäre CTA-URL: `/conversion-optimierung/`
- Status: als HTML-Fassung im Theme umgesetzt am 28.12.2026 (`blocksy-child/assets/content/blog/b2b-landingpage-optimieren.html`) · ersetzt die Live-Fassung vom 24.11.2026 · WordPress-Editor ist Live-Owner
- Stand der Quellen: 28.12.2026

> Hinweise vor Veröffentlichung:
>
> 1. Titel, Slug, SEO-Titel, Meta-Description und Excerpt bleiben wie live. In `docs/seo/query-ownership.csv` hat der Artikel keine eigene Zeile. „landingpage erstellen lassen“ gehört `/landingpage-erstellen-lassen/`, „conversion optimierung b2b“ gehört `/conversion-optimierung/`. Der Entwurf bleibt deshalb bei der Prüfung einer bestehenden Seite.
> 2. Im Abschnitt „Muss die Landingpage dafür neu gebaut werden?“ endet der erste Absatz mit dem Satz über die Absichten, die sich schon im Einstieg unterscheiden lassen. An genau dieses Absatzende hängt `blocksy-child/template-parts/single-reader.php` einen Satz mit Link. Der Absatz ist wörtlich aus der Live-Fassung übernommen und darf nur einmal vorkommen.
> 3. Im selben Ordner liegt das ältere Paket `b2b-landingpage-optimieren.html`. Es entspricht der Live-Fassung und bleibt unangetastet. Alle Zwischenüberschriften sind unverändert, die Sprungmarken des Pakets (`#fundament`, `#praxis`, `#testing` und weitere) können beim Übertragen stehen bleiben.
> 4. Drei Glossarbeiträge (Message Match, Landingpage, Formularabbruch) verweisen auf diesen Artikel: für das ausführliche Beispiel, für das Nebeneinanderlegen von Anzeige, Seite und Formular und für die Frage, welches Feld seinen Platz wert ist. Alle drei Stellen sind erhalten.
> 5. Von den zitierten Studien lag jeweils nur die Zusammenfassung (Abstract) vor. Alle Studienzahlen stammen aus diesen Zusammenfassungen.
> 6. Das Beispiel aus dem PV-Projekt ist unverändert übernommen. Eine neue eigene Messung enthält der Artikel nicht. Offen: eine Auswertung aus einem eigenen Projekt, wie oft der Vertrieb nach einer Formularänderung noch dieselbe Rückfrage stellen musste.
> 7. Der Artikel nennt keinen Preis und keine Antwortzeit.
> 8. Umsetzung: `blocksy-child/inc/article-content-hygiene-landingpage.php` übernimmt die HTML-Fassung einmal und nur, solange der Beitrag noch der Fassung vom 24.11.2026 entspricht. Titel, Vorspann und Suchtexte bleiben wie live. Die Studienzahlen laufen dort über `[hu_markt]` (Schlüssel `miltgen_2009_n`, `berman_2022_…`, `kohavi_2026_…` in `inc/canon/market-canon.php`), die Glossarbegriffe über `[hu_begriff]`. Die vier Beobachtungen stehen als gestapelte Tabelle.

# B2B-Landingpage optimieren: Wo gehen passende Anfragen verloren?

*Stand: Dezember 2026*

Ihre Anzeige verspricht eine Preisauskunft. Auf der Landingpage steht „Individuelle Lösung anfragen“. Wer auf den Button klickt, soll einen Gesprächstermin buchen. Alles funktioniert. Trotzdem muss jemand, der nur einen Preis wissen wollte, jetzt entscheiden, ob er mit Ihrem Vertrieb sprechen möchte.

Das ist ein Gedankenbeispiel für einen häufig übersehenen Unterschied: Ein Formular kann technisch funktionieren und die falsche Frage stellen. Wenn Sie eine bestehende B2B-Landingpage optimieren, öffnen Sie zuerst den Einstieg, die Zielseite und eine eingegangene Anfrage nebeneinander. Ändern Sie zuerst die Stelle, an der das konkreteste Versprechen verloren geht. Fehlt die Nachricht im Postfach, klären Sie zuerst die Zustellung. Kommen Anfragen an, aber der Vertrieb kann sie kaum bearbeiten, sehen Sie sich Angebot und Formular an.

## Kurz beantwortet

- Suchen Sie zuerst an den Übergängen: Verspricht die Anzeige etwas anderes als die Überschrift? Verlangt das Formular mehr, als der Button ankündigt?
- Ein Formularfeld ist seinen Platz wert, wenn seine Antwort die erste Antwort Ihres Vertriebs verändert und der Interessent erkennt, wozu Sie fragen.
- Bei wenigen Anfragen lässt sich an der Conversion-Rate nicht ablesen, ob eine Änderung gewirkt hat. Prüfen können Sie, ob eine Angabe beim Vertrieb ankommt und ob eine Rückfrage entfällt.

## Viele Klicks, wenig Anfragen: Wo fangen Sie an?

Wählen Sie eine einzige Anzeige und ihre genaue Ziel-URL. Bei organischem Traffic nehmen Sie stattdessen eine bekannte Suchanfrage und die zugehörige Einstiegsseite. Halten Sie den Zeitraum und den Kanal fest. Sonst vergleichen Sie womöglich Besucher mit Preisinteresse und Besucher, die nur eine Anleitung lesen wollten.

Vier Beobachtungen und der jeweils nächste Prüfschritt:

| Was Sie beobachten | Was Sie als Nächstes prüfen |
|---|---|
| Der Vertrieb findet trotz Erfolgsanzeige keine Nachricht. | Verfolgen Sie eine gekennzeichnete Testanfrage bis zum vereinbarten Postfach oder CRM. Kommt sie dort nicht an, hat die Zustellung Vorrang. |
| Anfragen kommen an, die Auswertung zählt weniger oder mehr. | Gleichen Sie denselben Vorgang mit der Messung ab. Eine abweichende Berichtszahl allein begründet keinen Umbau der Seite. |
| Interessenten fragen regelmäßig nach einer anderen Leistung. | Lesen Sie die tatsächlichen Suchbegriffe oder den Anzeigentext. Ist die falsche Erwartung dort schon angelegt, korrigieren Sie den Einstieg. Entsteht sie erst auf der Seite, präzisieren Sie dort das Angebot. |
| Die Anfragen passen, vor jedem Angebot ist dieselbe Rückfrage nötig. | Fragen Sie den Vertrieb, welche Angabe seine erste Antwort verändert. Genau diese Angabe ist ein Kandidat fürs Formular. |

## Passen Anzeige, Überschrift und Formular zusammen?

Schreiben Sie den Wortlaut aller drei Stellen untereinander. Was darf der Interessent erwarten? Was müssen Sie von ihm wissen? Was bekommt er nach dem Absenden? Stimmen die drei überein, spricht man von [Message Match](/glossar/message-match/). Im Preisbeispiel muss sich das Unternehmen zunächst entscheiden, welches Angebot es tatsächlich machen kann.

- Eine Preisspanne ist möglich. Eine passende Überschrift wäre „Was kostet die Modernisierung Ihrer Anlage?“. Die Seite erklärt, wovon die Spanne abhängt. Der Button „Preisspanne anfordern“ passt, wenn mit der Antwort tatsächlich eine Spanne kommt.
- Ein Gespräch ist fachlich erforderlich. Dann sollte bereits die Anzeige eine technische Erstklärung ankündigen. Die Seite kann erklären, was der Interessent zum Gespräch mitbringt und welche Einschätzung er danach erhält. Wer vorab einen Preis braucht, erkennt den Ablauf schon vor dem Klick.

Das zweite Angebot kann weniger Formulareingänge erzeugen und für Ihren Vertrieb trotzdem besser passen. Ob das geschieht, zeigt sich erst an den eingegangenen Anfragen und ihrer Bearbeitung.

## Wie bauen Sie die Landingpage rund um diese Entscheidung auf?

Wer die Seite über eine konkrete Anzeige erreicht, kennt das Thema bereits. Der erste Bildschirm sollte die noch offene Frage beantworten: „Bekomme ich hier das, wofür ich geklickt habe?“ Nennen Sie die Leistung, die Voraussetzung und den nächsten Schritt in der Reihenfolge, in der ein Käufer sie braucht.

Setzen Sie den passenden Beleg vor die Entscheidung. Versprechen Sie eine technische Einschätzung, zeigen Sie etwa einen anonymisierten Ausschnitt aus einer solchen Einschätzung: Welche Angaben lagen vor, was konnte der Betrieb entscheiden, was blieb bis zur Besichtigung offen? Das beantwortet die Frage „Was bekomme ich?“ genauer als eine Reihe von Kundenlogos. Verwenden Sie dafür ein freigegebenes Arbeitsergebnis oder kennzeichnen Sie ein Muster ausdrücklich als Muster.

## Ein Beispiel aus der Praxis: Welches Formularfeld ist seinen Platz wert?

Für einen PV-Installationsbetrieb habe ich Landingpages, Formular und CRM verbunden. Eine der Fragen im Formular lautete, ob sich jemand für Photovoltaik, eine Wärmepumpe oder beides interessiert. Der Vertrieb konnte das Produktinteresse zusammen mit der Herkunft der Anfrage sehen, bevor er anrief. Die öffentliche Fallstudie zeigt an einem Schema, welche Angaben aus dem Formular im CRM ankommen. [Formular und CRM-Übergabe im PV-Projekt ansehen](/case-study-solar-leadgenerierung/).

Hätte man diese Auswahl zur Verkürzung des Formulars gestrichen, hätte der Vertrieb das Thema unter Umständen im Gespräch erneut erfragen müssen. Umgekehrt lohnt sich ein zusätzliches Feld kaum, wenn seine Antwort weder die Zuständigkeit noch die erste fachliche Antwort verändert. Im Projekt wurden mehrere Teile des Anfragewegs gemeinsam aufgebaut. Der Anteil eines einzelnen Feldes an den gewonnenen Aufträgen lässt sich daraus nicht bestimmen.

Oft heißt es, ein Formular könne gar nicht kurz genug sein. Für B2B-Anfragen fand sich bei der Recherche zu diesem Artikel keine Studie, die das prüft. Am nächsten kommt ein Experiment von [Lancelot Miltgen (2009)](https://doi.org/10.3917/sim.093.0009): 252 Mitglieder eines französischen Online-Panels füllten ein Formular mit mehr oder weniger heiklen Angaben aus. Ob sie es abschickten und ob ihre Angaben stimmten, hing damit zusammen, wie lohnend ihnen der Tausch erschien. Die Studie nennt sich selbst erkundend, Einkäufer waren nicht dabei.

Auf Ihr Formular übertragen: Erkennt der Interessent nicht, wozu Sie eine Angabe brauchen, füllt er das Formular vermutlich seltener aus oder trägt irgendetwas ein. Falsche Angaben sieht Ihr Vertrieb der Anfrage nicht an. Stellen Sie deshalb an jedes Feld zwei Fragen:

1. Ändert die Antwort, wer zuständig ist oder was Ihr Vertrieb als Erstes antwortet?
2. Erkennt der Interessent ohne Erklärung, wozu Sie das wissen müssen?

Scheitert ein Feld an der ersten Frage, streichen Sie es. Scheitert es nur an der zweiten, schreiben Sie einen Halbsatz dazu, etwa „damit der passende Kollege Sie zurückruft“.

## Wie beurteilen Sie Änderungen bei wenigen Anfragen?

Ein fehlender Eingang lässt sich an einer einzigen eindeutig markierten Testanfrage nachweisen. Ob eine neue Überschrift mehr passende Kunden gewinnt, ist eine andere Frage. Wenn in einer Woche eine Anfrage eingeht und in der nächsten zwei, können schon die Herkunft der Besucher und die Zusammensetzung der Interessenten den Unterschied erklären.

Ein [A/B-Test](/glossar/ab-test/) löst das auf einer Seite mit wenigen Anfragen nicht. [Berman und Van den Bulte (2022)](https://doi.org/10.1287/mnsc.2021.4207) werteten 2.766 Experimente einer kommerziellen A/B-Test-Plattform aus. Von den Ergebnissen, die an der üblichen 5-Prozent-Schwelle als signifikant galten, war nach ihrer Schätzung etwa jedes fünfte in Wahrheit wirkungslos. [Kohavi und Kollegen (2026)](https://doi.org/10.1145/3770855.3818498) testeten vier Gestaltungsmuster nach, für die große Steigerungen berichtet worden waren, in acht Experimenten mit im Median 2,4 Millionen Nutzern. In allen fielen die Effekte deutlich kleiner aus.

Eine B2B-Seite mit einer Handvoll Anfragen im Monat liegt weit unter diesen Größen. Meldet Ihnen jemand nach einem kurzen Vergleich eine deutlich höhere [Conversion-Rate](/glossar/conversion-rate/), fragen Sie nach Fallzahl und Laufzeit, bevor Sie Budget verschieben.

Führen Sie für die nächste Änderung ein kurzes Protokoll. Zum Beispiel: „Bei Anfragen zu Bestandsanlagen fehlt dem Vertrieb der Anlagentyp. Wir ergänzen eine Auswahl und prüfen bei den folgenden Anfragen, ob die Rückfrage weiter nötig ist.“ Halten Sie neben passenden und unpassenden Anfragen auch offene Fälle fest. Ein noch unbewerteter Kontakt zählt weder als Erfolg noch als Absage.

Vergleichen Sie anschließend Anfragen aus derselben Quelle und lassen Sie dem Vertrieb Zeit für die Bearbeitung. Hat sich gleichzeitig das Anzeigenbudget, das Zielgebiet oder die Zuständigkeit im Vertrieb geändert, schreiben Sie das dazu. Selbst wenn die Fallzahl für eine belastbare Conversion-Rate zu klein bleibt, können Sie feststellen, ob ein Feld im CRM ankommt und ob der zuständige Mitarbeiter es verwendet.

## Eine kurze Abnahme vor der nächsten Kampagne

1. Lesen Sie Anzeige und Seitenüberschrift laut hintereinander. Versprechen beide dieselbe Leistung?
2. Öffnen Sie die Zielseite am Smartphone. Verstehen Sie vor dem ersten Pflichtfeld, was nach dem Absenden passiert?
3. Lesen Sie jedes Feld aus Sicht des Interessenten. Ist erkennbar, wozu Sie die Angabe brauchen?
4. Gehen Sie das Formular mit passenden Testdaten durch. Lassen sich auch fehlende oder ungültige Angaben korrigieren, ohne alles neu einzugeben?
5. Lassen Sie den vorgesehenen Empfänger den Eingang bestätigen. Sind genau die Angaben da, die er für seine erste Antwort braucht?
6. Vergleichen Sie den bestätigten Eingang mit dem vereinbarten Zählpunkt. Erst dann taugt der Bericht als Grundlage für die nächste Entscheidung.

## Muss die Landingpage dafür neu gebaut werden?

Wenn nur der Button ein anderes Ergebnis verspricht als das Formular liefert, können Text und Ablauf auf der bestehenden Seite korrigiert werden. Ein eigener Seitenaufbau wird interessant, wenn dieselbe Zielseite zwei verschiedene Käufer bedienen soll: etwa jemanden, der eine erste Kostenspanne sucht, und einen Einkauf, der bereits ein konkretes Angebot einholen möchte. Prüfen Sie vorher, ob sich diese Absichten schon im Einstieg unterscheiden lassen.

Wenn Sie gemeinsam klären möchten, an welcher Stelle Ihre bestehende Seite passende Anfragen verliert, sehe ich mir den Weg vom Einstieg bis zur Rückmeldung des Vertriebs an. [Bestehende Anfragestrecke analysieren lassen](/conversion-optimierung/).

## Quellen

Studien, jeweils die Zusammenfassung gelesen, nicht den Volltext:

- Lancelot Miltgen, C. (2009): Propension à fournir des données personnelles mensongères sur Internet : une étude exploratoire. Systèmes d’Information et Management 14(3), 9–42. [doi.org/10.3917/sim.093.0009](https://doi.org/10.3917/sim.093.0009)
- Berman, R., Van den Bulte, C. (2022): False Discovery in A/B Testing. Management Science 68(9), 6762–6782. [doi.org/10.1287/mnsc.2021.4207](https://doi.org/10.1287/mnsc.2021.4207)
- Kohavi, R., Linowski, J., Vermeer, L., Andreev, A., Dodin, M., Furuseth, J. (2026): Trustworthy A/B Patterns and the Winner’s Curse: Lessons from Eight Large-Scale Replications. Proceedings of the 32nd ACM SIGKDD Conference on Knowledge Discovery and Data Mining, 7533–7544. [doi.org/10.1145/3770855.3818498](https://doi.org/10.1145/3770855.3818498)
