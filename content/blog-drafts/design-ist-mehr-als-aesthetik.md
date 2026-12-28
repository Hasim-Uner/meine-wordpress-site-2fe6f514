## WordPress Publish-Pack

- Titel: Design ist kein Geschmack. Es ist Architektur.
- Slug: `design-ist-mehr-als-aesthetik`
- Kategorie: Conversion & Landingpages
- Tags: Webdesign, Ästhetik und Funktionalität, Usability, Vertrauen, Dark Patterns
- SEO-Titel (max. 60): Design ist mehr als Ästhetik: Funktion und Wirkung
- Meta-Description (max. 155): Ästhetik und Funktionalität im Design verbinden: was Studien zu erstem Eindruck, Vertrauen und Bedienbarkeit zeigen und was das für Ihre Website heißt.
- Excerpt: Das erste Urteil über eine Website fällt, bevor jemand liest, und es hängt am Aussehen. Wie weit dieser Vorschuss trägt, wann Inhalt und Bedienung übernehmen und woran sich ein Entwurf jenseits von „gefällt mir“ prüfen lässt.
- Hero-Bild: unverändert
- Primärer CTA: unverändert über das Template (Verweis auf die Arbeitsproben unter dem Artikel, kein Abschlussblock im Essay-Layout)
- Primäre CTA-URL: `/webdesign-hannover/#arbeiten`
- Status: als HTML-Fassung im Theme umgesetzt am 28.12.2026 (Marker `data-design-essay="v7"`) · ersetzt die Live-Fassung vom 28.09.2026 · WordPress-Editor ist Live-Owner
- Stand der Quellen: 28.12.2026

> Hinweise zur Umsetzung:
>
> 1. Titel, Slug und SEO-Titel bleiben wie live. Die Meta-Description steht gleichlautend in `blocksy-child/inc/seo-meta.php` (maßgeblich für die Seite) und in `blocksy-child/inc/article-design-aesthetics.php`.
> 2. Hauptsuchanfrage laut den Suchdaten im Repo (`seo-research/`) ist „ästhetik und funktionalität im design verbinden“. In `docs/seo/query-ownership.csv` hat der Artikel keine eigene Zeile. Die Überschrift „Ästhetik und Funktionalität im Design verbinden“ und die gleichlautende Frage unter „Häufige Fragen“ bleiben deshalb wörtlich.
> 3. Kein Absatz hängt an einem wörtlichen Template-Anker. Überschrift und Vorspann setzt `blocksy-child/template-parts/single-reader.php` selbst, beide bleiben. Die Seite zeigt nicht diese Datei, sondern die HTML-Fassung im Theme (`blocksy-child/assets/content/blog/design-ist-mehr-als-aesthetik-v2.html`, Marker `data-design-essay="v7"`) mit zwei Schaubildern und eigenem CSS und JavaScript. `blocksy-child/inc/article-design-aesthetics.php` ersetzt den Stand v6 einmalig durch v7. Wer den Text hier ändert, zieht die HTML-Datei, den Marker und den Versionsschlüssel dort mit. In der HTML-Fassung kommen die Studienzahlen über `[hu_markt]` aus `blocksy-child/inc/canon/market-canon.php` und die Glossarbegriffe über `[hu_begriff]`.
> 4. Schaubilder: Die Vier-Felder-Matrix steht im ersten Abschnitt, die Ablaufgrafik (Wahrnehmung bis Messung) über der Prüfliste. Ihre Fragen sind an die Prüfliste angeglichen. Die Zeitleiste zur Designgeschichte ist mit dem Abschnitt zu Bauhaus, De Stijl und Swiss Style entfallen, ihr CSS bleibt bis nach dem Livegang im Stylesheet. Der Abschnitt war nicht falsch, half aber bei keiner Entscheidung. Soll er zurück, liegt er in der Git-Historie der HTML-Datei (Marker v6). Der Abschnitt zu KI-Interfaces ist ebenfalls entfallen. Dazu wurde keine Forschung gesucht, und für die eigene Website folgt daraus wenig.
> 4a. Abweichungen der HTML-Fassung von diesem Text: „Kurz beantwortet“ steht im hervorgehobenen Antwortkasten, „Stand: Dezember 2026“ direkt davor. Die Quellen stehen unter einer Zwischenüberschrift am Ende, die letzte Gruppe heißt dort „Aus der früheren Fassung übernommen“. Die Bildunterschriften der beiden Schaubilder stehen nur in der HTML-Datei.
> 5. Von den zitierten Studien lag jeweils nur die Zusammenfassung (Abstract) vor. Alle Studienzahlen stammen aus diesen Zusammenfassungen. Bei Tuch und Kollegen (2012) führen Crossref und OpenAlex keine Zusammenfassung. Gelesen wurde sie im Datenbankeintrag von Consensus.
> 6. Das Zitat von Herbert A. Simon stammt aus der Fassung vom 28.09.2026 und wurde nicht neu geprüft.
> 7. Der Absatz zum Digital Services Act gibt den Wortlaut wieder und ist keine Rechtsberatung.
> 8. Der Artikel enthält kein eigenes Projektbeispiel und keine eigene Messung. Offen: ein Vorher-nachher aus einem eigenen Projekt, etwa die Fünf-Sekunden-Probe an einer Startseite vor und nach der Überarbeitung.

# Design ist kein Geschmack. Es ist Architektur.

*Stand: Dezember 2026*

Drei Entwürfe liegen auf dem Tisch. Der Vertrieb mag den dunklen, die Geschäftsführung den hellen, die Agentur verteidigt den dritten. Am Ende gewinnt, wer am längsten redet.

Die Frage lässt sich anders stellen: Was muss ein Besucher auf dieser Seite verstehen, glauben und tun? Und welcher Entwurf macht ihm das am leichtesten?

Dieser Artikel zeigt, wie sich Ästhetik und Funktionalität im Design verbinden lassen. Er stützt sich auf Studien zu erstem Eindruck, Vertrauen und Bedienbarkeit, meist mit Verbrauchern und Online-Shops. Wo die Übertragung auf eine B2B-Website eine Annahme ist, steht es dabei.

## Kurz beantwortet

- Das erste Urteil fällt, bevor jemand liest, und es hängt am Aussehen. Eine Seite, die gut aussieht, bekommt Vertrauen und Bedienbarkeit auf den ersten Blick mit zugeschrieben.
- Dieser Vorschuss trägt nicht weit. Ob jemand wiederkommt oder die Seite empfiehlt, hing in den Studien vor allem am Inhalt. Hakt die Bedienung, wirkt auch die Gestaltung schlechter.
- Vertraut schlägt originell. Seiten, die so aufgebaut sind, wie Besucher es von dieser Art Anbieter erwarten, wurden als vertrauenswürdiger eingeschätzt.

## Ästhetik und Funktionalität im Design verbinden

Ästhetik und Funktion sind keine Gegensätze. Gute Gestaltung nutzt Form, um Funktion verständlich zu machen. Typografie schafft Hierarchie. Kontrast trennt Wichtiges von Nebensächlichem. Weißraum reduziert visuelle Konkurrenz. Konsistenz hilft, Muster wiederzuerkennen.

Herbert A. Simon beschrieb Design 1969 sinngemäß als das Verändern bestehender Situationen in gewünschte ([The Sciences of the Artificial](https://mitpress.mit.edu/9780262354752/the-sciences-of-the-artificial/)). Das trennt Gestaltung vom Geschmack. Ein Formular oder eine Navigation kann gut oder schlecht gestaltet sein, ohne dass die Bewertung bei „gefällt mir“ endet.

Für die Arbeit am Entwurf gilt: erst klären, was die Seite leisten soll, dann gestalten. Der Besucher erlebt es umgekehrt. Er sieht zuerst, liest dann und klickt zuletzt. Ästhetik ist deshalb keine Dekoration, die nach der Funktion kommt. Sie ist die erste Funktion der Seite.

Vier Fälle helfen, einen Entwurf einzuordnen:

- Ästhetisch und funktional: das Ziel.
- Ästhetisch, aber unklar: gewinnt den ersten Blick und verliert beim Lesen.
- Funktional, aber beliebig: bedienbar und austauschbar.
- Weder schön noch funktional.

## Der erste Eindruck fällt vor dem ersten Wort

[Lindgaard und Kollegen (2011)](https://doi.org/10.1145/1959022.1959023) zeigten Testpersonen Startseiten für 50 Millisekunden und ließen sie Aussehen, Bedienbarkeit und Vertrauenswürdigkeit einschätzen. Die Autoren schließen aus drei Experimenten, dass alle drei Urteile weitgehend vom Aussehen getrieben waren. Was gut aussah, galt auch als bedienbar und vertrauenswürdig, obwohl niemand etwas gelesen oder geklickt hatte.

Wie weit dieser Eindruck trägt, haben [Thielsch, Blotenberg und Jaron (2014)](https://doi.org/10.1093/iwc/iwt033) in drei Studien untersucht. 330 befragte Nutzer nannten den Inhalt als das Wichtigste an einer Website, vor Bedienbarkeit und Aussehen. Als 300 Personen vier Websites ausprobierten, prägte das Aussehen den ersten Eindruck am stärksten. Zur Absicht, wiederzukommen oder die Seite zu empfehlen, trug nur der Inhalt nachweisbar bei. Eine dritte Studie mit 512 Personen und 42 Websites bestätigte das Muster, mit einem kleinen zusätzlichen Einfluss des Aussehens.

Für B2B-Websites gibt es wenig eigene Forschung. In einem [Experiment von McLean (2017)](https://doi.org/10.1108/MIP-12-2016-0222) mit 195 Teilnehmenden prägten Glaubwürdigkeit und Informationsqualität das Erlebnis auf Websites von Beratungsunternehmen.

Für Ihre Website heißt das:

- Der Bereich, den man ohne Scrollen sieht ([Above the Fold](/glossar/above-the-fold/)), prägt das Vertrauen, bevor jemand liest. Hier zahlt gestalterische Sorgfalt zuerst ein.
- Direkt darunter muss der Vorschuss eingelöst werden: was Sie anbieten, für wen und woran man es prüfen kann.
- Eine einfache Probe: Zeigen Sie die Startseite fünf Sekunden lang jemandem, der Ihre Firma nicht kennt. Fragen Sie, was die Firma anbietet und ob er ihr eine Anfrage zutrauen würde.

## Vertraut schlägt originell

Menschen lesen eine Oberfläche nicht neutral. Ein unterstrichener Text wirkt wie ein Link, ein hervorgehobener Button wichtiger als ein Textlink. Solche Bedeutungen entstehen aus Konvention und Wiederholung.

[Miniukovich und Figl (2023)](https://doi.org/10.1016/j.ijhcs.2023.103103) ließen 1.530 Personen Webseiten verschiedener Art beurteilen. Je typischer eine Seite für ihre Art aussah, desto schöner, bedienbarer und vertrauenswürdiger wurde sie eingeschätzt. Im Modell der Autoren wirkte das Typische auf die Vertrauenswürdigkeit stärker direkt als über den Umweg Aussehen und Bedienbarkeit. Alle drei zusammen erklärten je nach Art der Seite 29 bis 68 % der Unterschiede bei der Vertrauenswürdigkeit. Die Studie zeigt einen Zusammenhang, keine Ursache, und sie erfasst das Urteil vor der Nutzung.

Pauschale Regeln wie „Blau schafft Vertrauen“ sind damit zu simpel. Es zählt, ob eine Seite zu dem passt, was Besucher von einem Anbieter dieser Art kennen.

Meine Ableitung daraus:

- Halten Sie den Aufbau erwartbar. Navigation, Leistungen, Belege und Kontakt stehen dort, wo Ihre Kunden sie auf vergleichbaren Seiten finden.
- Unterscheiden Sie sich in dem, was nur Sie sagen können: Aussage, Belege, Bildsprache und Ton.
- Das Feld „funktional, aber beliebig“ ist weniger schlimm, als es klingt. Beliebig darf der Aufbau sein, die Aussage nicht.

## Schön ersetzt nicht bedienbar

Hilft gutes Aussehen auch bei der Arbeit mit einer Seite? Eine [Meta-Analyse von Schlamann, Nestler und Thielsch (2026)](https://doi.org/10.1080/10447318.2026.2664081) über 31 Studien zu Benutzeroberflächen mit 18.794 Teilnehmenden sagt: im Schnitt etwas. Der Effekt war klein bis mittel, und die Einzelergebnisse lagen weit auseinander, ohne dass sich das erklären ließ. Ein Experiment mit 331 Teilnehmenden fand [keinen nachweisbaren Unterschied](https://doi.org/10.7717/peerj.6516). In einem anderen mit 257 glich gute Gestaltung schlechte Bedienbarkeit bei der Bearbeitungszeit [ein Stück weit aus](https://doi.org/10.1080/00140130903061717). Verlassen können Sie sich darauf nicht.

Eindeutiger ist die Gegenrichtung. In zwei Experimenten, einem [Online-Shop mit 80 Teilnehmenden](https://doi.org/10.1016/j.chb.2012.03.024) und einem [Telefon-Prototyp mit 88](https://doi.org/10.1155/2014/946239), wurde die schönere Variante nicht als bedienbarer eingeschätzt. Die schlecht bedienbare Variante galt dagegen als weniger schön. Die Autoren des Shop-Experiments vermuten Frust als Grund. Beim kurzen Blick färbt das Aussehen also ab, bei echten Aufgaben in diesen beiden Experimenten nicht.

Bevor am Aussehen gefeilt wird, lassen Sie zwei oder drei Personen, die die Seite nicht kennen, die wichtigste Aufgabe erledigen: Leistung finden, Ablauf verstehen, Anfrage absenden. Wo sie hängen bleiben, liegt die Arbeit. Code ermöglicht die Funktion. Design macht sie benutzbar.

Zur Bedienbarkeit gehört die Technik. Wann Ladezeit Anfragen kostet, steht im Artikel zu den [Core Web Vitals in WordPress](/core-web-vitals-wachstum-seo-und-roas/).

## Wie viele Optionen eine Seite verträgt

„Weniger Auswahl, mehr Abschlüsse“ gilt als Grundregel. So einfach ist es nicht. [Scheibehenne, Greifeneder und Todd (2010)](https://doi.org/10.1086/651235) werteten 50 Experimente mit 5.036 Teilnehmenden aus. Im Mittel hatte eine größere Auswahl praktisch keinen Effekt, die Einzelergebnisse lagen aber weit auseinander. [Chernev, Böckenholt und Goodman (2015)](https://doi.org/10.1016/j.jcps.2014.08.002) werteten 99 Beobachtungen mit 7.202 Teilnehmenden aus und fanden vier Bedingungen, unter denen viel Auswahl überfordert. Die Entscheidung ist schwierig, die Auswahl unübersichtlich, die eigene Vorliebe unklar, oder der Entscheider will möglichst wenig Aufwand.

Beide Auswertungen stammen aus der Konsumforschung. Die Übertragung auf eine B2B-Website ist eine Annahme, liegt aber nahe: Wer Ihre Leistungen zum ersten Mal sieht, weiß oft noch nicht, was er braucht.

Streichen müssen Sie nichts. Machen Sie die Entscheidung leichter: Ordnen Sie Leistungen nach dem Anlass des Kunden, benennen Sie die Unterschiede in einem Satz und heben Sie einen Weg als den üblichen hervor.

## Wenn Gestaltung Entscheidungen verzerrt

Eine Oberfläche legt fest, welche Optionen sichtbar sind, welche hervorgehoben werden und wie leicht sich eine Entscheidung zurücknehmen lässt.

Wie stark das wirkt, haben [Luguri und Strahilevitz (2021)](https://doi.org/10.1093/jla/laaa006) in zwei großen Experimenten mit repräsentativ ausgewählten US-Verbrauchern gemessen. Mit milden manipulativen Mustern (Dark Patterns) meldeten sich mehr als doppelt so viele für einen zweifelhaften Dienst an wie in der Vergleichsgruppe, mit aggressiven fast viermal so viele. Besonders wirksam waren versteckte Informationen, Fangfragen und künstliche Hürden. Der Preis des Dienstes wurde dabei unerheblich. Druck nach dem Muster „Jetzt handeln“ brachte dagegen nichts.

Eine [Übersicht von Schaffner, Heysen und Chetty (2026)](https://doi.org/10.1145/3772318.3790383) über die vorliegenden Experimente bestätigt das: Solche Muster verändern Verhalten deutlich, wenn auch unterschiedlich stark, und fast alle untersuchten Gruppen waren ähnlich betroffen.

Nicht alles, was konvertiert, ist gutes Design. Eine gestiegene [Conversion Rate](/glossar/conversion-rate/) sagt nicht, ob Besucher besser verstanden haben oder nur schlechter ausweichen konnten. Fragen Sie bei jeder gemeldeten Steigerung, was genau geändert wurde.

Und die Hoffnung, Manipulation räche sich von selbst, trägt nicht. Im selben Experiment lösten aggressive Muster eine starke Gegenreaktion aus, milde nicht. Gegen die milden schützt also nur Ihre eigene Regel. Vier reichen:

- Optionen verständlich und vergleichbar darstellen.
- Kosten und Folgen zeigen, bevor jemand klickt.
- Ablehnen und Kündigen so leicht machen wie Zustimmen.
- Keinen künstlichen Zeitdruck erzeugen.

Prüfen Sie auf Ihrer Website vor allem drei Stellen: das Cookie-Banner, vorangekreuzte Häkchen in Formularen und den Weg zur Newsletter-Abmeldung.

Für Online-Plattformen verbietet [Artikel 25 des Digital Services Act](https://eur-lex.europa.eu/legal-content/DE/TXT/?uri=CELEX:32022R2065) Oberflächen, die Nutzer täuschen, manipulieren oder in ihrer Fähigkeit zu freien und informierten Entscheidungen maßgeblich beeinträchtigen. Ausgenommen sind Praktiken, die schon unter die Richtlinie über unlautere Geschäftspraktiken oder die DSGVO fallen. Welche Regeln für Ihre Website gelten, hängt vom Angebot und vom Einzelfall ab.

## Design als messbares System

Aus einer Meinung wird eine Annahme, wenn man sie prüft: formulieren, umsetzen, beobachten. Die Beobachtung muss zur Frage passen.

| Designfrage | Sinnvolle Beobachtung |
|---|---|
| Ist die Botschaft sofort verständlich? | Fünf-Sekunden-Probe, Einstiegsverhalten, Scrolltiefe |
| Ist der nächste Schritt klar? | Klicks auf den Hauptbutton, Pfadanalysen, gelöste Aufgaben |
| Ist das Formular verständlich? | Fehlerraten, Abbruchpunkte, erfolgreiche Übermittlungen |
| Ist die Seite technisch ruhig und schnell? | Core Web Vitals aus echten Besuchen, Ladepfad |
| Schafft die Seite ausreichend Vertrauen? | Interviews, Nutzertests, qualifizierte Anfragen |

Eine bessere Conversion Rate beweist nicht, dass das Design die Ursache war. Angebot, Herkunft der Besucher, Preis und Saison wirken gleichzeitig. Bei wenigen Anfragen im Monat geht ein kleiner Unterschied ohnehin im Zufall unter. Dann sagt Zusehen mehr als Rechnen.

### Prüfliste vor dem Livegang

1. Wahrnehmung: Wirkt der erste Bildschirm sorgfältig, und passt er zu dem, was Besucher von einem Anbieter Ihrer Art erwarten?
2. Orientierung („Bin ich hier richtig?“): Bestätigen Überschrift und Bild, was Suche, Anzeige oder Empfehlung versprochen haben ([Message Match](/glossar/message-match/))? Ist der Text auch auf dem Handy gut lesbar?
3. Vertrauen („Kann ich vertrauen?“): Sind Aussagen belegt und nachprüfbar? Bleibt die Seite schnell und stabil?
4. Handlung („Was soll ich tun?“): Ist ein nächster Schritt als der wichtigste erkennbar? Sind Formulare und Fehlermeldungen verständlich, auch mit Tastatur und Screenreader? Sind Auswahlmöglichkeiten fair gestaltet?
5. Messung: Ist vorab festgelegt, woran Erfolg oder Reibung erkannt wird?

Die bessere Frage im Abstimmungstermin lautet nicht: „Welche Farbe soll der Button haben?“ Sie lautet: „Welche Entscheidung soll hier verständlicher werden, und welche Gestaltung unterstützt sie?“

Wie diese Prinzipien auf Angebotsseiten zusammenwirken, zeigt der Beitrag [B2B-Landingpage optimieren: Wo gehen passende Anfragen verloren?](/b2b-landingpage-optimieren/).

## Häufige Fragen

### Warum ist Design mehr als Ästhetik?

Weil Design auch bestimmt, wie Informationen geordnet sind, welche Erwartungen entstehen und wie leicht eine Aufgabe gelingt. Das Aussehen prägt den ersten Eindruck. Ob jemand wiederkommt oder die Seite empfiehlt, hängt vor allem am Inhalt.

### Wie lassen sich Ästhetik und Funktionalität im Design verbinden?

Indem die Aufgabe der Seite zuerst geklärt und die Form daraus entwickelt wird. Geprüft wird in der Reihenfolge des Besuchers: erster Blick, Lesen, Handeln. Typografie, Farbe, Weißraum und Bilder sollen Orientierung und Verständlichkeit stützen.

### Wie kann man gutes Webdesign messen?

Nicht mit einer einzigen Kennzahl. Je nach Frage helfen Nutzertests, Fehlerraten, Formularabbrüche, Core Web Vitals und Conversion-Daten. Eine gestiegene Conversion Rate allein belegt noch keine bessere Gestaltung.

### Was sind Dark Patterns?

Dark Patterns sind manipulative oder irreführende Gestaltungsmuster, die Entscheidungen verzerren, etwa versteckte Kosten, schwer auffindbare Ablehnungsoptionen oder unnötige Kündigungshürden. In Experimenten haben sie die Zahl der Abschlüsse deutlich erhöht. In der EU gibt es dafür je nach Anwendungsfall rechtliche Grenzen.

## Quellen

Studien, jeweils die Zusammenfassung gelesen, nicht den Volltext:

- Lindgaard, G., Dudek, C., Sen, D., Sumegi, L., Noonan, P. (2011): An exploration of relations between visual appeal, trustworthiness and perceived usability of homepages. ACM Transactions on Computer-Human Interaction 18(1). [doi.org/10.1145/1959022.1959023](https://doi.org/10.1145/1959022.1959023)
- Thielsch, M. T., Blotenberg, I., Jaron, R. (2014): User Evaluation of Websites: From First Impression to Recommendation. Interacting with Computers 26(1). [doi.org/10.1093/iwc/iwt033](https://doi.org/10.1093/iwc/iwt033)
- McLean, G. (2017): Investigating the online customer experience – a B2B perspective. Marketing Intelligence & Planning. [doi.org/10.1108/MIP-12-2016-0222](https://doi.org/10.1108/MIP-12-2016-0222)
- Miniukovich, A., Figl, K. (2023): The effect of prototypicality on webpage aesthetics, usability, and trustworthiness. International Journal of Human-Computer Studies 179. [doi.org/10.1016/j.ijhcs.2023.103103](https://doi.org/10.1016/j.ijhcs.2023.103103)
- Schlamann, M., Nestler, S., Thielsch, M. T. (2026): Attractive Things Do Work Better: A Meta-Analysis on Visual Aesthetics and User Performance. International Journal of Human–Computer Interaction. [doi.org/10.1080/10447318.2026.2664081](https://doi.org/10.1080/10447318.2026.2664081)
- Thielsch, M. T., Haines, R., Flacke, L. (2019): Experimental investigation on the effects of website aesthetics on user performance in different virtual tasks. PeerJ 7. [doi.org/10.7717/peerj.6516](https://doi.org/10.7717/peerj.6516)
- Moshagen, M., Musch, J., Göritz, A. S. (2009): A blessing, not a curse: Experimental evidence for beneficial effects of visual aesthetics on performance. Ergonomics 52(10). [doi.org/10.1080/00140130903061717](https://doi.org/10.1080/00140130903061717)
- Tuch, A. N., Roth, S. P., Hornbæk, K., Opwis, K., Bargas-Avila, J. A. (2012): Is beautiful really usable? Toward understanding the relation between usability, aesthetics, and affect in HCI. Computers in Human Behavior 28(5). [doi.org/10.1016/j.chb.2012.03.024](https://doi.org/10.1016/j.chb.2012.03.024)
- Hamborg, K.-C., Hülsmann, J., Kaspar, K. (2014): The Interplay between Usability and Aesthetics: More Evidence for the “What Is Usable Is Beautiful” Notion. Advances in Human-Computer Interaction. [doi.org/10.1155/2014/946239](https://doi.org/10.1155/2014/946239)
- Scheibehenne, B., Greifeneder, R., Todd, P. M. (2010): Can There Ever Be Too Many Options? A Meta-Analytic Review of Choice Overload. Journal of Consumer Research 37(3). [doi.org/10.1086/651235](https://doi.org/10.1086/651235)
- Chernev, A., Böckenholt, U., Goodman, J. (2015): Choice overload: A conceptual review and meta-analysis. Journal of Consumer Psychology 25(2). [doi.org/10.1016/j.jcps.2014.08.002](https://doi.org/10.1016/j.jcps.2014.08.002)
- Luguri, J., Strahilevitz, L. J. (2021): Shining a Light on Dark Patterns. Journal of Legal Analysis 13(1). [doi.org/10.1093/jla/laaa006](https://doi.org/10.1093/jla/laaa006)
- Schaffner, B., Heysen, L., Chetty, M. (2026): A Systematic Review of User Experiments on the Effects of Dark Patterns. Proceedings of the 2026 CHI Conference on Human Factors in Computing Systems. [doi.org/10.1145/3772318.3790383](https://doi.org/10.1145/3772318.3790383)

Originalquellen, abgerufen am 28.12.2026:

- EUR-Lex: [Verordnung (EU) 2022/2065 (Digital Services Act)](https://eur-lex.europa.eu/legal-content/DE/TXT/?uri=CELEX:32022R2065), Artikel 25

Aus der Live-Fassung übernommen, nicht neu geprüft:

- MIT Press: [Herbert A. Simon, The Sciences of the Artificial](https://mitpress.mit.edu/9780262354752/the-sciences-of-the-artificial/)
