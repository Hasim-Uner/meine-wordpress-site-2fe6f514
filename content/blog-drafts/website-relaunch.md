## WordPress Publish-Pack

- Titel: Website-Relaunch im B2B: Planung, SEO-Absicherung und Checkliste
- Slug: `website-relaunch`
- Kategorie: unverändert
- Tags: unverändert
- SEO-Titel (max. 60): Website-Relaunch planen: SEO, Checkliste & Kosten für B2B
- Meta-Description (max. 155): Website-Relaunch ohne Ranking- und Anfrageverlust: URL-Inventar, 301-Weiterleitungen, Rechner und Livegang-Checkliste zum Kopieren. Plus Kosten.
- Excerpt: Welche Seiten tragen, welche dürfen weg? So planen Sie den Relaunch, ohne Anfragen und Rankings zu verlieren. Mit Rechner und Checkliste für den Livegang.
- Hero-Bild: unverändert
- Primärer CTA: unverändert über `[hu_abschluss]`
- Status: in die Quelldatei des Themes übernommen am 29.12.2026 (`blocksy-child/assets/content/blog/website-relaunch.html`) · ersetzt die Live-Fassung vom 24.12.2026 · WordPress-Editor ist Live-Owner
- Stand der Quellen: 28.12.2026

> Hinweise vor Veröffentlichung:
>
> 1. Titel, Slug, SEO-Titel, Meta-Description und Excerpt bleiben wie live (`blocksy-child/inc/ratgeber.php`). Alle H2 und H3 sind wörtlich unverändert, ebenso die sechs Aufgaben, die Tabellen, der Rechner `[hu_werkzeug id="relaunch"]`, der Fall, die Prüfliste, die häufigen Fragen und der Abschluss.
> 2. Neu sind: Punkt 2 im Kurz-Block, ein Absatz nach der Gartner-Quellennotiz, drei Absätze unter „Relaunch-Ziele“ (Datenlage; Wikipedia-Auswertung; das Fünftel als Rechenbeispiel), Hebel 3 mit einem Absatz nach der Liste, ein Satz zum Vorjahresvergleich in der Nachkontrolle und die zweite Quellenliste.
> 3. Im Gartner-Absatz steht jetzt „Laut dem Marktforschungshaus Gartner“, „trifft er ohne Sie“ und „Ihre Stimme“ statt „Ihre einzige Stimme“. Gestrichen ist der Satz, ein Formular in mehreren Schritten könne mehr fragen und wirke trotzdem leichter. Die Forschung zu Online-Befragungen stützt ihn nicht.
> 4. Von den vier Studien lag jeweils nur die Zusammenfassung (Abstract) vor. Keine untersucht den Relaunch einer kleinen B2B-Website: Krijestorac und Kollegen befragten Einkäufer in Unternehmen, Wilson und Kollegen werteten Wikipedia aus, Kohavi und Kollegen prüften Gestaltungsmuster in großen Online-Experimenten nach, gemessen an Klicks und Warenkörben, Mavletova und Couper werteten Online-Befragungen in Panels aus. Der Text sagt das an der jeweiligen Stelle.
> 5. Die Gartner-Zahl stammt von einem Marktforschungshaus und ist keine begutachtete Studie. Sie bleibt, im Satz so benannt.
> 6. Die Studienzahlen laufen über `[hu_markt]`: `krijestorac_2021_n`, `wilson_2025_pageviews`, `mavletova_2015_studies` (neu) sowie `kohavi_2026_patterns`, `kohavi_2026_experiments` und `kohavi_2026_median_users` (schon im Kanon).
> 7. Der Satz zum Vorjahresvergleich ist ein Rat ohne Studie. Die Aussagen zur Datenlage („kaum gemessen“, „die ich gefunden habe“) beschreiben die Recherche zu diesem Beitrag, nicht die gesamte Forschung. Eine neue eigene Messung enthält der Artikel nicht. Der Fall und alle Erfahrungssätze sind unverändert.
> 8. Umsetzung: `hu_maybe_refresh_ratgeber()` übernimmt die Quelldatei einmal und nur, solange der Beitrag noch der Fassung vom 24.12.2026 entspricht (Fingerabdruck in `vorher`). Im Editor geänderte Beiträge bleiben unberührt.

# Website-Relaunch im B2B: Planung, SEO-Absicherung und Checkliste

*Stand: Dezember 2026*

Welche Seiten tragen, welche dürfen weg? So planen Sie den Relaunch, ohne Anfragen und Rankings zu verlieren. Mit Rechner und Checkliste für den Livegang.

[hu_kurz]

1. Eine B2B-Website ist ein Verkaufsgespräch, das ohne Sie stattfindet. Sie kann nicht nachfragen, also muss sie die Fragen kennen.
2. Dass ein neues Aussehen allein mehr Anfragen bringt, habe ich in der Forschung nicht belegt gefunden. Besser wird die Website, wenn an den Übergängen vom Suchbegriff bis zum Rückruf mehr der richtigen Besucher weiterkommen. Den heutigen Wert und das Ziel legen Sie vor dem Relaunch fest.
3. Die Pflicht kommt dazu: Was heute Anfragen bringt, zieht mit allen Messpunkten um. Sonst ist die neue Website schöner und trotzdem schlechter.

[/hu_kurz]

## Vor dem Website-Relaunch: Welche sechs Aufgaben Ihre B2B-Website erfüllt

Eine B2B-Website ist ein Verkaufsgespräch, das stattfindet, bevor Sie davon wissen. Ein Einkäufer, eine Geschäftsführerin oder ein Techniker prüft dort, ob Ihr Unternehmen das Problem versteht, ob es liefern kann und ob sich ein Anruf lohnt. Laut dem Marktforschungshaus Gartner entfallen nur 17 % des gesamten Kaufprozesses im B2B auf Gespräche mit Vertriebsleuten. Prüft ein Käufer mehrere Anbieter, teilt sich diese Zeit auf alle auf. Den größeren Teil der Entscheidung trifft er ohne Sie, und die Website ist in dieser Zeit Ihre Stimme.

[hu_notiz label="Quelle"]

Gartner, *5 Ways the Shift in B2B Buying Will Reconfigure B2B Selling*, 2020, aktualisiert 2022.

[/hu_notiz]

Seine einzige Quelle ist sie nicht. In einer Befragung von 196 Einkäufern in Unternehmen achteten nach eigener Auskunft diejenigen, die sich stärker auf digitale Quellen wie Blogs, soziale Medien und Foren stützten, zugleich stärker auf bekannte Marken und auf die Meinung von Fachkollegen ([Krijestorac, Garg und Konana 2021](https://doi.org/10.1111/poms.13363)). Ein kleiner Anbieter ist selten eine bekannte Marke. Machen Sie es deshalb leicht, andere nach Ihnen zu fragen: Nennen Sie Referenzen mit Namen, Aufgabe und Ergebnis.

### Ein Gespräch ohne Rückfrage

Ich habe acht Jahre im B2B-Vertrieb gearbeitet. Im Gespräch sieht man, wann jemand zögert. Man fragt nach, räumt einen Einwand aus, bevor er ausgesprochen ist, und merkt, wenn man mit dem Falschen spricht. Die wenigsten Abschlüsse sind am Preis gescheitert. Meistens lag es am falschen Ansprechpartner, an einem fehlenden Vergleichsmaßstab oder an zu vielen Optionen.

Eine Website kann nichts davon. Sie sieht kein Gesicht und kann nicht nachfragen. Was sie nicht beantwortet, bleibt unbeantwortet, und der Besucher geht, ohne sich zu verabschieden. Eine gute B2B-Website ist deshalb ein vorweggenommenes Gespräch: Sie beantwortet die Fragen in der Reihenfolge, in der sie gestellt würden, und die Einwände, bevor jemand sie ausspricht.

Eine Website kann nicht nachfragen. Also muss sie die Fragen kennen.

### Sie spricht mit mehreren Menschen zugleich

Im B2B entscheidet selten eine Person allein. Die Geschäftsführung fragt nach Risiko und Wirtschaftlichkeit, die Fachabteilung nach Machbarkeit, der Einkauf nach Vergleichbarkeit, die IT nach Sicherheit und Anbindung. Oft sieht nur einer von ihnen die Website zuerst und leitet den Link weiter, mit einem Satz dazu. Die Seite muss dann jemanden überzeugen, der sie nicht gesucht hat und keine Zeit mitbringt.

### Sechs Aufgaben, die gleichzeitig laufen

Daraus ergeben sich sechs Aufgaben. Das Aussehen ist keine davon. Es entscheidet mit darüber, ob die sechs gelingen.

1. **Gefunden werden** In Suchmaschinen und in den Antworten, die Maschinen aus Ihren Inhalten zusammenstellen, bevor jemand klickt.
2. **Die stille Prüfung bestehen** Ein Einkäufer vergleicht drei Anbieter an einem Nachmittag. Er ruft niemanden an, um eine Frage zu stellen, deren Antwort auf der Seite hätte stehen können.
3. **Weitergereicht werden** Der Link geht an Kolleginnen und Vorgesetzte. Die Seite muss dort überzeugen, wo Sie nicht im Raum sind.
4. **Die Anfrage auslösen** Über Formular, Telefonnummer oder Terminlink, ohne Umweg und auf dem Handy genauso wie am Schreibtisch.
5. **Sortieren** Eine gute B2B-Website bringt die passenden Anfragen und hält die unpassenden fern. Dafür sorgen Preisrahmen, Mindestumfang und klare Grenzen.
6. **Zurückmelden** Woher kam die Anfrage, über welche Seite, auf welchen Suchbegriff? Ohne diese Rückmeldung bleibt jede spätere Entscheidung geraten.

Nebenbei ist dieselbe Seite Bewerbungsmappe für Fachkräfte und Nachschlagewerk für Bestandskunden. Und sie ist das einzige Stück Vertrieb, das Ihrem Unternehmen vollständig gehört. Anzeigen enden, wenn das Budget endet, Portale gehören anderen. Die Website bleibt.

## Relaunch-Planung nach Übergängen statt nach Seitendesign

[hu_notiz label="Begriff"]

**Übergang:** jede Stelle, an der ein Besucher einen Schritt weitergehen oder abspringen kann. Jeder Übergang hat genau eine Aufgabe und einen Messpunkt.

[/hu_notiz]

Wer eine Website nach Seiten plant, plant zu grob. Eine Seite erledigt mehrere Dinge zugleich, und ob sie funktioniert, entscheidet sich an kleineren Stellen. Die kleinste sinnvolle Einheit ist der Übergang: jede Stelle, an der ein Besucher einen Schritt weitergehen oder abspringen kann.

Ein Suchbegriff führt auf eine Seite. Eine Überschrift entscheidet, ob weitergelesen wird. Ein Beleg entscheidet, ob man Ihnen glaubt. Ein Button führt ins Formular, das Formular zur Absendung, die Absendung zu einer E-Mail in Ihrem Postfach, die E-Mail zu einem Rückruf. Reißt einer dieser Übergänge, war alles davor umsonst, egal wie gut es aussah.

Jeder Übergang braucht genau eine Aufgabe und einen Messpunkt. Die Aufgabe sagt, wozu er da ist. Der Messpunkt ersetzt, was der Website im Gespräch fehlt: den Blick ins Gesicht des Gegenübers. Er zeigt, wo Menschen zögern.

Messpunkte sind die Augen der Website. Ein Übergang ohne Aufgabe ist Ballast, ein Übergang ohne Messpunkt arbeitet im Dunkeln.

[hu_abb id="relaunch-kette"]

## Relaunch-Ziele messbar festlegen: Vorher-Nachher je Übergang

Besser ist keine Geschmacksfrage.

Schöner, moderner, schneller: Das sind Mittel. Ob sie etwas bewirken, zeigt sich an den Übergängen. Eine neue Website ist besser, wenn an möglichst vielen Übergängen mehr der richtigen Besucher weiterkommen als vorher und keiner schlechter geworden ist.

Wie viel eine Neugestaltung allein bewegt, ist kaum gemessen. Die Recherche zu diesem Beitrag fand fast nur Versuche, in denen wenige Personen einen Entwurf auf Bedienbarkeit prüften, nicht auf Anfragen.

Die umfangreichste Auswertung im laufenden Betrieb, die ich gefunden habe, betrifft Wikipedia. Nach der größten Umgestaltung der Oberfläche seit über zehn Jahren lagen die Seitenaufrufe im Startmonat nach Schätzung der Autoren um 1,25 % höher, beim Start selbst brachen sie einmalig ein ([Wilson, Gandharv und Vachuska 2025](https://doi.org/10.3390/informatics12030097)). Wikipedia verkauft nichts, auf Ihre Website übertragen lässt sich die Zahl nicht. Sie zeigt aber, wie wenig sich die Seitenaufrufe selbst nach einem großen Umbau bewegen können. Was Ihr Relaunch bringt, lesen Sie an Ihren eigenen Übergängen ab.

Kleine Verbesserungen multiplizieren sich dabei. Wer an vier Übergängen jeweils ein Fünftel mehr Besucher weiterbringt und den Rest der Kette hält, hat am Ende mehr als doppelt so viele Anfragen. Kein einzelner Eingriff muss dafür spektakulär sein.

Das Fünftel ist ein Rechenbeispiel, keine Erfahrungszahl. Als [Kohavi und Kollegen (2026)](https://doi.org/10.1145/3770855.3818498) vier Gestaltungsmuster nachprüften, für die große Steigerungen berichtet worden waren, fielen die Effekte in allen acht Experimenten deutlich kleiner aus. Die Experimente hatten im Median 2,4 Millionen Nutzer und maßen Klicks und Warenkörbe, keine Anfragen. Mit den Besucherzahlen einer kleinen B2B-Website lässt sich so etwas nicht nachmessen. Verspricht Ihnen ein Angebot eine bestimmte Steigerung durch eine einzelne Änderung, fragen Sie deshalb, wo sie gemessen wurde.

Trägt die Website im Kern und verliert nur an einer Stelle, ist oft keine neue Website nötig, sondern eine [Conversion-Optimierung der Anfragestrecke](/conversion-optimierung/).

[hu_abb id="relaunch-besser"]

[hu_werkzeug id="relaunch"]

Deshalb gehört vor den ersten Entwurf eine Liste: jeder Übergang mit seinem heutigen Wert und einem Ziel. Ein Briefing, das mit Farben und Vorbildern beginnt, fängt am falschen Ende an.

| Übergang | Woran Sie „besser“ erkennen |
|---|---|
| Suchbegriff → Seite | Mehr Klicks über Suchbegriffe mit Kaufabsicht, nicht mehr Impressionen insgesamt |
| Seite → Weiterlesen | Mehr Besucher lesen oder klicken über den ersten Bildschirm hinaus |
| Beleg → Vertrauen | Referenzen und Fallbeispiele werden geöffnet |
| Button → Formular | Mehr Besucher beginnen eine Anfrage |
| Formular → Absendung | Mehr begonnene Anfragen werden abgeschickt |
| Absendung → Postfach | Jede Anfrage kommt an. Hier gibt es kein „besser“, nur vollständig |
| Postfach → Rückruf | Die Zeit bis zur ersten Antwort sinkt |
| Anfrage → Auftrag | Ein größerer Anteil der Anfragen passt, und mehr davon werden zu Aufträgen |

### Das Zeichen, das kein Werkzeug misst

Das deutlichste Zeichen für eine bessere B2B-Website steht in keinem Bericht. Es zeigt sich im Erstgespräch. Wenn die Website ihre Arbeit tut, fragen Interessenten nicht mehr, was Sie eigentlich genau machen und was das ungefähr kostet. Sie fragen, wann Sie anfangen können und wie die Übergabe läuft. Die Website hat das halbe Gespräch dann schon geführt.

## Fünf Hebel mit der größten Wirkung beim Relaunch

Die größten Hebel liegen selten dort, wo ein Relaunch meistens anfängt, bei Startseite und Bildsprache. Sie liegen an den Übergängen, an denen heute die meisten aussteigen. Fünf Stellen lohnen fast immer einen zweiten Blick.

1. **Antworten statt Behauptungen** „Innovativ“, „kundenorientiert“ und „Qualität“ beantworten keine Frage. Ein Preisrahmen, ein beschriebener Ablauf und ein Satz dazu, für wen Sie nicht die Richtigen sind, beantworten drei.
2. **Belege, die man prüfen kann** Ein Fallbeispiel mit Ausgangslage, Vorgehen und Ergebnis wiegt mehr als zehn Logos. Am meisten wiegt, was der Besucher selbst nachprüfen kann.
3. **Ein Formular, das sortiert** Wenige Fragen, die entscheidenden zuerst. Ob sie auf einer Seite stehen oder in mehreren Schritten, ist vermutlich weniger wichtig als ihre Zahl.
4. **Geschwindigkeit** Eine langsame Seite ist ein unhöflicher Gesprächspartner. Jede Sekunde Warten ist eine Gelegenheit zu gehen, besonders unterwegs am Handy.
5. **Ein Rückkanal, der die richtigen Anfragen meldet** Wer Anzeigen schaltet, sollte dem Werbesystem vor allem die Anfragen als Erfolg melden, aus denen etwas wird. Dann lernt es, mehr von den Richtigen zu bringen.

Zum Formular gibt es Befunde, allerdings aus Online-Befragungen am Handy und nicht aus Anfrageformularen. Eine Auswertung von 14 Studien fand weniger Abbrüche bei kürzeren und einfacher gebauten Fragebögen. Dass es einen Unterschied macht, ob die Fragen auf einer Seite stehen oder auf mehrere verteilt sind, fanden die Autoren nicht ([Mavletova und Couper 2015](https://doi.org/10.5334/bar.f)). Streichen Sie also zuerst die Fragen, deren Antwort an Ihrer ersten Rückmeldung nichts ändert. Mehrere Schritte sind sinnvoll, wenn die nächste Frage von der vorigen Antwort abhängt.

[hu_fall id="pv-anfragesystem"]

Das war kein Relaunch, sondern ein Neuaufbau. Er zeigt, wie „besser“ aussieht, wenn jede Station ein Ziel und einen Messpunkt hat: Das Ergebnis kam aus vielen kleinen Verbesserungen an den Übergängen. An der Abschlussquote hatte der Vertrieb des Betriebs einen wesentlichen Anteil.

[/hu_fall]

## SEO-Absicherung beim Relaunch: URL-Inventar, 301-Weiterleitungen und stille Risse

Ein Ranking ist kein Vermögenswert, eine Anfrage schon.

Besser werden kann nur, was vorher nicht verloren geht. Ein Relaunch darf Rankings kosten, die nie eine Anfrage gebracht haben. Er darf nie die Anfragen selbst kosten und auch nicht die Messung, an der Sie sehen, woher sie kommen. Zum URL-Inventar gehört eine [technische SEO-Prüfung vor dem Relaunch](/technisches-seo-wordpress/).

Sortieren Sie jede bestehende Seite in eine von drei Gruppen:

| Gruppe | Woran Sie sie erkennen | Was beim Relaunch mit ihr passiert |
|---|---|---|
| Trägt | bringt Anfragen oder rankt für Begriffe mit Kaufabsicht | Der Inhalt bleibt gleichwertig erhalten, 301 auf die neue URL, alle Messpunkte ziehen mit um |
| Stützt | bringt selbst keine Anfragen, macht andere Seiten glaubwürdig: Referenzen, Team, Fallbeispiele | bleibt erhalten und darf neu geschrieben werden |
| Ballast | weder Anfragen noch Suchbegriffe mit Kaufabsicht, oft seit Jahren unverändert | wird zusammengelegt, auf das nächste passende Thema weitergeleitet oder bewusst entfernt |

[hu_notiz label="Datenlage"]

Die Search Console kennt Suchbegriffe und Klicks. Welche Seite Anfragen bringt, steht in Ihrem Postfach oder CRM. Für die Zuordnung brauchen Sie beides.

[/hu_notiz]

Verlorene Positionen auf Ballast-Seiten sind Bereinigung. Verlorene Positionen auf tragenden Seiten sind ein Schaden, den die richtigen Weiterleitungen fast immer verhindert hätten.

### Vier Stellen, die leise reißen

[hu_notiz label="Quelle"]

Google Search Central, [Websites mit URL-Änderungen verschieben](https://developers.google.com/search/docs/crawling-indexing/site-move-with-url-changes).

[/hu_notiz]

Was bei einem Relaunch kaputtgeht, meldet sich selten. Es gibt keine Fehlermeldung, und niemand beschwert sich über eine Anfrage, die nie angekommen ist. Der Vertrieb merkt nach ein paar Wochen nur, dass es ruhig ist, und hält das für die Saison. Vier Stellen reißen dabei typischerweise, Abb. 1 zeigt, wo sie in der Kette liegen:

- **Das Formular sendet, aber nichts kommt an.** Der Besucher sieht „Vielen Dank“, die Mail landet im Spam oder bei einer Adresse, die niemand mehr liest. Prüfen lässt sich das nur mit einer echten Anfrage von außen, bis in das Postfach, in dem sie bearbeitet wird.
- **Die Messung zählt das Falsche.** Messpunkte hängen an Adressen, Klassen und Kennungen, und genau die ändert ein Relaunch. Dann zählt die Messung eine Anfrage doppelt oder gar nicht. Beides ist schlimmer als keine Messung, weil weiter auf dieser Grundlage entschieden wird. Vor dem Livegang sollten Sie das [Conversion-Tracking sauber aufsetzen und abnehmen lassen](/ga4-tracking-setup/).
- **Das Werbesystem lernt falsch.** Automatische Gebotsstrategien lernen aus dem, was ihnen gemeldet wird. Kommen nach dem Relaunch falsche Conversions an, suchen sie mit Ihrem Budget nach den falschen Leuten.
- **Tragende Seiten laufen ins Leere.** Eine alte Adresse ohne Weiterleitung endet im Fehler 404, für Google und für jeden Link in Verzeichnissen, alten Angeboten und E-Mail-Signaturen. Google empfiehlt dauerhafte Weiterleitungen (301) von jeder alten auf die passende neue Adresse und rät, sie so lange wie möglich stehen zu lassen, in der Regel mindestens ein Jahr.

## Website-Relaunch Ablauf und Checkliste: Vorher, Livegang, Nachkontrolle

Ob eine Website besser geworden ist, lässt sich nur sagen, wenn es ein Vorher gibt. Oft wird erst gemessen, wenn die neue Seite live ist. Dann fehlt die Vergleichsbasis, und sie lässt sich nicht nachholen.

### T − 4 Wochen Vorher

- Für jeden Übergang den heutigen Wert festhalten und ein Ziel danebenschreiben.
- Die Anfragen der letzten zwölf Monate nach Einstiegsseite auszählen, notfalls von Hand aus dem Postfach.
- Die Daten der Search Console und des Analysewerkzeugs exportieren. Viele Werkzeuge bewahren Detaildaten nur begrenzt auf, und was gelöscht ist, kommt nicht zurück.
- Alle Adressen sammeln: aus der Sitemap, aus einem Crawl, aus der Search Console und von den Seiten, auf die andere Websites verlinken. Der [Übernahme-Check](/wordpress-website-uebernehmen/) erfasst den technischen Bestand.
- Jede Seite einer der drei Gruppen zuordnen.

### T Am Tag des Livegangs

[hu_pruefliste id="relaunch-livegang" titel="Prüfliste Livegang"]

1. Die Sperre der Testumgebung ist entfernt: kein noindex im Quelltext, keine Sperre in der robots.txt.
2. Jedes Formular ist einmal von außen abgeschickt, vom Handy und vom Rechner.
3. Jede Testanfrage ist im richtigen Postfach und im CRM angekommen.
4. Das Absende-Ereignis wird pro Anfrage genau einmal gezählt.
5. Die Conversion kommt im Werbekonto an.
6. Die 20 wichtigsten tragenden Adressen leiten per 301 auf ihr neues Gegenstück, nicht pauschal auf die Startseite.
7. Die neue Sitemap ist in der Search Console eingereicht.
8. Die Canonical-Angaben zeigen auf die Live-Domain, nicht auf die Testumgebung.
9. Telefonnummer und E-Mail-Adresse lassen sich auf dem Handy antippen.
10. Das Einwilligungsbanner und die Messung arbeiten zusammen: ohne Einwilligung keine Marketing-Tags, mit Einwilligung alle vorgesehenen.

[/hu_pruefliste]

### T + 2 bis 8 Wochen Danach

- **Gegen die Ziele vergleichen.** Übergang für Übergang gegen die Werte von vorher, nicht gegen den Eindruck, dass die neue Seite schöner ist.
- **Gleiches mit Gleichem vergleichen.** Die durchschnittliche Position einer Seite fällt oft schon deshalb, weil neue Suchbegriffe mit schwacher Position hinzukommen. Aussagekraft haben nur Suchbegriffe, die vorher und nachher Impressionen hatten. Hat Ihr Geschäft eine Saison, vergleichen Sie außerdem mit denselben Wochen des Vorjahres.
- **Anfragen zählen, nicht Besucher.** Weniger Besucher bei mehr passenden Anfragen sind ein Erfolg.
- **Geduld einplanen.** Bei mittelgroßen Websites kann es laut Google einige Wochen oder länger dauern, bis die neuen Adressen die alten in der Suche ersetzen. Schwankungen in dieser Zeit sind normal.
- **Kein zweiter Umbau im Messfenster.** Wer zwei Wochen nach dem Relaunch Titel und Texte erneut umschreibt, kann keine der beiden Änderungen je bewerten.

## Häufige Fragen zu Website-Relaunch, SEO und Kosten

### Woran erkennt man, dass ein Website-Relaunch erfolgreich war?

Ein Website-Relaunch war erfolgreich, wenn an den wichtigen Übergängen mehr der richtigen Besucher weiterkommen als vorher: mehr begonnene und abgeschickte Anfragen, ein größerer Anteil passender Anfragen und am Ende mehr Aufträge. Voraussetzung ist, dass die Werte von vorher festgehalten wurden. Ein zweites Zeichen zeigt sich im Vertrieb: Interessenten kommen besser informiert ins Erstgespräch.

### Wie lange dauert es, bis sich Rankings nach einem Relaunch erholen?

Bei mittelgroßen Websites dauert es nach Angaben von Google einige Wochen oder länger, bis die neuen Adressen die alten in der Suche ersetzen, bei großen Websites noch länger. Schwankungen in dieser Zeit sind normal. Liegt eine tragende Seite nach sechs bis acht Wochen immer noch deutlich unter ihrem alten Stand, fehlt meistens eine Weiterleitung oder ein Inhalt, oder die Seite ist versehentlich für Suchmaschinen gesperrt.

### Wie lange müssen Weiterleitungen nach einem Relaunch bestehen bleiben?

Weiterleitungen sollten so lange wie möglich bestehen bleiben, nach Empfehlung von Google in der Regel mindestens ein Jahr. In der Praxis gibt es kaum einen Grund, sie überhaupt zu entfernen. Alte Adressen stehen noch Jahre später in Verzeichnissen, Angeboten und E-Mail-Signaturen. Eine 301-Weiterleitung kostet fast nichts, eine tote Adresse kostet jeden Besucher, der über sie kommt.

### Braucht ein Website-Relaunch ein Lastenheft?

Ein Website-Relaunch braucht ein Lastenheft, und dessen wichtigstes Kapitel ist das Inventar der Übergänge: welche Seiten heute Anfragen bringen, welche Werte die Übergänge heute haben, welche Ziele gelten und welche Weiterleitungen nötig sind. Die Gestaltungswünsche kommen danach. Ohne dieses Inventar vergleicht jedes Angebot nur Gestaltungsaufwand, und niemand kann nach dem Livegang sagen, ob die neue Website besser ist.

### Was kostet ein Website-Relaunch?

Die Kosten eines Website-Relaunchs hängen weniger von der Seitenzahl ab als davon, wie viele Übergänge verbessert, abgesichert und neu gemessen werden müssen. Eine [kompakte Unternehmenswebsite mit WordPress](/wordpress-website-erstellen-lassen/) setze ich ab

[hu_price key="freelancer_website_price"]

 netto um. Anbindungen an ein CRM, Tracking-Setups und Anfragestrecken kommen je nach Umfang dazu. Ein Angebot ohne Position für Weiterleitungen und Messung ist nicht günstiger, sondern unvollständig.

## Fazit: Relaunch als messbarer Umbau statt reiner Neugestaltung

Ein Relaunch ist die seltene Gelegenheit, das Verkaufsgespräch neu zu schreiben, das Ihre Website jeden Tag ohne Sie führt. Er gelingt, wenn vorher feststeht, was an jedem Übergang besser werden soll, wenn am Tag des Livegangs nichts verloren geht, was heute trägt, und wenn danach gegen die Werte von vorher gemessen wird. Dann ist die neue Website nicht nur neuer. Sie bringt an jeder Stelle mehr der Richtigen einen Schritt weiter, und Sie können es sehen.

[hu_abschluss variante="ersteinschaetzung" fokus="relaunch" kicker="Vor dem Relaunch" titel="Schicken Sie mir Ihre URL. Ich zeige Ihnen, wo am meisten zu holen ist." projekt_label="Relaunch-Projekt anfragen" track="blog_relaunch"]

Für das vollständige Inventar gibt es den Übernahme-Check für

[hu_price key="freelancer_takeover_check_price"]

 netto. Er wird bei Beauftragung verrechnet, und der Befund gehört Ihnen, auch wenn Sie mit jemand anderem weiterarbeiten.

[/hu_abschluss]

[hu_quellen]

1. Gartner, *5 Ways the Shift in B2B Buying Will Reconfigure B2B Selling*, 2020, aktualisiert 2022, zitiert in der [Gartner-Mitteilung vom 27.03.2023](https://www.businesswire.com/news/home/20230327005123/en/New-Research-B2B-Sellers-Must-Uplevel-Financial-Acumen-Fast-to-Retain-Customers-and-Win-Deals).
2. Google Search Central, [Websites mit URL-Änderungen verschieben](https://developers.google.com/search/docs/crawling-indexing/site-move-with-url-changes).

[/hu_quellen]

[hu_quellen titel="Studien, jeweils die Zusammenfassung gelesen, nicht den Volltext"]

1. Krijestorac, H., Garg, R., Konana, P. (2021): Decisions Under the Illusion of Objectivity: Digital Embeddedness and B2B Purchasing. Production and Operations Management 30(7), 2232–2251. [doi.org/10.1111/poms.13363](https://doi.org/10.1111/poms.13363). Befragung, kein Experiment.
2. Wilson, T., Gandharv, P., Vachuska, K. (2025): The Impact of the 2023 Wikipedia Redesign on User Experience. Informatics 12(3), 97. [doi.org/10.3390/informatics12030097](https://doi.org/10.3390/informatics12030097). Vergleich vor und nach dem Start, keine Unternehmenswebsite.
3. Kohavi, R., Linowski, J., Vermeer, L., Andreev, A., Dodin, M., Furuseth, J. (2026): Trustworthy A/B Patterns and the Winner’s Curse: Lessons from Eight Large-Scale Replications. Proceedings of the 32nd ACM SIGKDD Conference on Knowledge Discovery and Data Mining, 7533–7544. [doi.org/10.1145/3770855.3818498](https://doi.org/10.1145/3770855.3818498). Große Online-Experimente, gemessen an Klicks und Warenkörben, keine Anfrageformulare.
4. Mavletova, A., Couper, M. P. (2015): A Meta-Analysis of Breakoff Rates in Mobile Web Surveys. In: Mobile Research Methods: Opportunities and challenges of mobile research methodologies. Ubiquity Press, S. 81–98. [doi.org/10.5334/bar.f](https://doi.org/10.5334/bar.f). Online-Befragungen in Panels, keine Anfrageformulare.

[/hu_quellen]
