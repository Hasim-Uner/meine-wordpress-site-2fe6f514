## WordPress Publish-Pack

- Titel: Core Web Vitals in WordPress: messen, einordnen, optimieren
- Slug: `core-web-vitals-wachstum-seo-und-roas`
- Kategorie: WordPress & technisches SEO
- Tags: Core Web Vitals, WordPress Performance, LCP, INP, CLS, PageSpeed Insights
- SEO-Titel (max. 60): Core Web Vitals in WordPress: LCP, INP & CLS optimieren
- Meta-Description (max. 155): Wann Ladezeit Anfragen kostet und wann nicht: Core Web Vitals in WordPress richtig messen, einordnen und in sinnvoller Reihenfolge verbessern.
- Excerpt: Ein roter PageSpeed-Wert ist noch kein Problem und ein grüner kein Beweis. Was die drei Google-Werte messen, wann Tempo Anfragen kostet und in welcher Reihenfolge sich Optimieren in WordPress lohnt.
- Hero-Bild: unverändert
- Primärer CTA: unverändert über das Template (technisches SEO)
- Primäre CTA-URL: `/technisches-seo-wordpress/#pruefumfang`
- Status: als HTML-Fassung im Theme umgesetzt am 28.12.2026 (`blocksy-child/assets/content/blog/core-web-vitals-wachstum-seo-und-roas.html`) · ersetzt die Live-Fassung vom 07.10.2026 · WordPress-Editor ist Live-Owner
- Stand der Quellen: 28.12.2026

> Hinweise zur Umsetzung:
>
> 1. Titel, Slug und SEO-Titel bleiben wie live. Die Meta-Description steht in `blocksy-child/inc/seo-meta.php`, der Excerpt in `blocksy-child/inc/article-core-web-vitals.php`.
> 2. Die Seite zeigt nicht diese Datei, sondern die HTML-Fassung im Theme. `blocksy-child/inc/article-core-web-vitals.php` übernimmt sie einmal in den Beitrag und nur, wenn er noch der Fassung vom 07.10.2026 entspricht. Danach wird der Beitrag wieder im Editor gepflegt.
> 3. Der Absatz unter „In welcher Reihenfolge optimieren“ endet wörtlich mit „bevor Plugins oder Hosting gewechselt werden.“ Das Template hängt dort den Satz mit dem Link zur WordPress-Entwicklung in Hannover an (`blocksy-child/template-parts/single-reader.php`).
> 4. Abweichungen der HTML-Fassung von diesem Text: „Kurz beantwortet“ steht als Baustein ganz oben, der Stand als Randnotiz. Googles Grenzwerte und die Studienzahlen kommen über `[hu_markt]` aus `blocksy-child/inc/canon/market-canon.php` (Schlüssel `cwv_…`), Glossarbegriffe über `[hu_begriff]`. Die häufigen Fragen sind Zwischenüberschriften statt aufklappbarer Blöcke; das FAQ-Schema mit drei Fragen bleibt über `enable_faq_schema` erhalten.
> 5. Von den zitierten Studien lag jeweils nur die Zusammenfassung (Abstract) vor. Alle Studienzahlen stammen aus diesen Zusammenfassungen.
> 6. Der Artikel enthält keine eigene Messung. Offen: eine eigene Seite fünfmal in PageSpeed Insights messen und die Spanne der Punktzahl im Abschnitt „So messen Sie richtig“ zeigen.

# Core Web Vitals in WordPress: messen, einordnen, optimieren

*Stand: Dezember 2026*

Ihre Agentur schickt einen PageSpeed-Bericht. Oben steht eine rote 43, darunter ein Angebot für die Optimierung. Oder Sie haben Ihre Website selbst getestet und wissen nicht, ob die Zahl ein Problem ist.

Dahinter steht eine andere Frage: Verliere ich deshalb Anfragen? Und wenn ja, welche Korrektur lohnt sich?

Dieser Artikel ordnet die Core Web Vitals für WordPress-Websites ein, mit Googles eigenen Angaben und mit Studien zu Ladezeit und Nutzerverhalten. Wo die Forschung für eine kleine B2B-Website nichts hergibt, steht es dabei.

## Kurz beantwortet

- Schnell genug reicht. Google wertet drei Messwerte aus echten Besuchen aus: LCP, INP und CLS. Liegen Ihre wichtigen Seiten im grünen Bereich, ist die Pflicht erfüllt. Dass sich mehr als das für eine kleine B2B-Website auszahlt, ist nicht belegt.
- Tempo zählt nicht überall gleich. Für den Online-Handel ist gemessen: An der Kasse reagieren Kunden empfindlicher als davor, Handynutzer stärker als andere. Bei Ihnen ist die Kasse das Formular.
- Erst weglassen, dann beschleunigen. Die Zahl der geladenen Dateien sagt am besten vorher, wie eine Seite lädt. Ein großer Teil davon kommt heute von fremden Servern.

## Was die drei Werte messen

Core Web Vitals sind drei Messwerte aus echten Besuchen, mit denen Google beschreibt, wie sich eine Seite anfühlt:

- [LCP](/glossar/lcp/): Wann ist der größte sichtbare Inhalt da? Gut sind höchstens 2,5 Sekunden.
- [INP](/glossar/inp/): Wie schnell reagiert die Seite auf Klick oder Eingabe? Gut sind höchstens 200 Millisekunden.
- [CLS](/glossar/cls/): Verschiebt sich das Layout beim Laden? Gut ist ein Wert von höchstens 0,1.

Die Grenze gilt als eingehalten, wenn [drei von vier Seitenaufrufen](https://web.dev/articles/vitals) sie schaffen, getrennt nach Handy und Desktop.

Im November 2026 hat Google [rund 18 Millionen Websites ausgewertet](https://developer.chrome.com/docs/crux/release-notes). 85,2 % hatten einen guten INP, 82,0 % einen guten CLS, aber nur 70,1 % einen guten LCP. Alle drei Werte zugleich schafften 57,5 %. Ist bei Ihnen etwas rot, dann am ehesten der LCP.

## Wann Tempo Anfragen kostet

Für den Online-Handel ist der Schaden gemessen. [Gallino, Karacaoglu und Moreno (2023)](https://doi.org/10.1287/opre.2022.2262) ermittelten deutliche Einbußen bei Umsatz und Abschlussquote, wenn Shop-Seiten langsamer wurden, an der Kasse stärker als in früheren Phasen des Einkaufs. Auf einer Handelsplattform reagierten laut [Basalla und Kollegen (2021)](https://doi.org/10.1080/10919392.2021.1882240) Handynutzer und Besucher, die sich schnell durch die Seiten klicken, stärker auf Verzögerungen. Wer die Website schon kannte, verzieh mehr.

Für Websites, die Anfragen statt Bestellungen einsammeln, habe ich keine vergleichbare Studie gefunden. Die Übertragung liegt nahe, bleibt aber eine Annahme: Ihre Kasse ist das Kontaktformular. Und wer über Google zum ersten Mal kommt, kennt Ihre Seite nicht.

Wie groß der Anteil des Tempos ist, zeigt ein [Experiment von Galletta und Kollegen (2004)](https://doi.org/10.17705/1jais.00044) mit 196 Studierenden und Wartezeiten von 0 bis 12 Sekunden. Die Wartezeit erklärte nur rund 2 bis 7 % der Unterschiede in Leistung, Einstellung und Verhaltensabsicht. Der Rückgang bei Leistung und Verhaltensabsicht flachte ab etwa vier Sekunden ab. Das Experiment ist über zwanzig Jahre alt, die Sekundenwerte sind nicht wörtlich zu nehmen.

Für Ihre Entscheidung heißt das:

- Der Schaden entsteht in den ersten Sekunden. Von zehn auf acht zu kommen rettet wenig. Es zählt, ob die Seite nach wenigen Sekunden nutzbar ist. Googles 2,5 Sekunden für den LCP sind dafür eine brauchbare Marke.
- Tempo ist ein Faktor unter vielen. Für B2B-Websites ist anderes untersucht: In einem [Experiment von McLean (2017)](https://doi.org/10.1108/MIP-12-2016-0222) mit 195 Teilnehmenden prägten Glaubwürdigkeit und Informationsqualität das Erlebnis auf Websites von Beratungsunternehmen. Bevor Sie Millisekunden kaufen, lesen Sie Ihre wichtigste Seite einmal wie ein Fremder.
- Nachmessen können Sie den Effekt bei wenigen Anfragen kaum. Bei einer Handvoll im Monat geht ein kleiner Unterschied im Zufall unter. Entscheiden Sie nach Schwellen, nicht nach erhofften Prozenten.

## Was Google daraus fürs Ranking macht

In der [Dokumentation zur Seitenerfahrung](https://developers.google.com/search/docs/appearance/page-experience) sagt Google drei Dinge. Die Core Web Vitals werden von den Ranking-Systemen verwendet. Gute Werte garantieren keine vorderen Plätze, und eine perfekte Punktzahl nur aus SEO-Gründen anzustreben sei womöglich keine gut genutzte Zeit. Google will den relevantesten Inhalt zeigen, auch wenn die Seitenerfahrung mäßig ist. Gibt es zu einer Suche viele hilfreiche Seiten, kann eine sehr gute Seitenerfahrung zum Erfolg beitragen.

Tempo ersetzt also keinen Inhalt. Es kann helfen, wenn mehrere Seiten die Frage ähnlich gut beantworten.

Die Punktzahl von 0 bis 100 aus PageSpeed Insights kommt in dieser Beschreibung nicht vor. Sie stammt aus einem Labortest.

## So messen Sie richtig, auch bei wenigen Besuchern

[PageSpeed Insights](https://pagespeed.web.dev/) zeigt zwei Dinge, die oft verwechselt werden. Oben stehen Felddaten: Werte echter Chrome-Nutzer aus den letzten 28 Tagen. Das sind die Core Web Vitals. Darunter steht ein Labortest: ein einzelner simulierter Aufruf mit Punktzahl.

Bei wenigen Besuchern kann der obere Teil fehlen. Google nimmt eine Seite nur in den Datensatz auf, wenn sie genug Besucher hat, und [nennt die Mindestzahl nicht](https://developer.chrome.com/docs/crux/methodology). Reichen die Daten weder für die Seite noch für die ganze Website, [bleibt der Bereich leer](https://developers.google.com/speed/docs/insights/v5/about).

Dann bleibt der Labortest, und der schwankt. Laut [Heričko, Šumak und Brdnik (2021)](https://doi.org/10.18690/978-961-286-516-0.9) ist ein einzelner Lauf nicht repräsentativ. Fünf Läufe hintereinander und davon der mittlere Wert verringern die Streuung deutlich. Google [nennt selbst Gründe](https://developer.chrome.com/docs/lighthouse/performance/performance-scoring) wie wechselnde Netzwerkwege und unterschiedliche Geräte. Ein Vorher-nachher-Vergleich aus je einem Lauf beweist nichts.

Selbst gute Werte belegen nicht, dass sich eine Seite schnell anfühlt. [Wehner, Seufert, Schatz und Hoßfeld (2023)](https://doi.org/10.1007/s41233-023-00058-3) ließen Testpersonen nachgestellte Seitenaufrufe bewerten und veränderten dabei gezielt die Core Web Vitals. Die Werte sagten das erlebte Tempo deutlich schlechter vorher als erwartet. Am stärksten zählte weiterhin die Ladezeit. Die Autoren raten außerdem, die Zeit am Cookie-Banner zur Ladezeit zu rechnen. Die Studie entstand, bevor [INP im März 2024](https://developers.google.com/search/blog/2023/05/introducing-inp) zu den Core Web Vitals kam.

Was Sie daraus machen:

1. Testen Sie die Seiten, auf die es ankommt: die Seite, auf der Besucher von Google landen, und die Seite mit dem Formular. Fünf Läufe, mittlerer Wert.
2. Öffnen Sie diese Seiten auf dem eigenen Handy, im Mobilfunknetz, in einem privaten Fenster. Zählen Sie mit, bis Sie den Text lesen können, Banner eingeschlossen. Das ist kein Messwert, aber das, was ein neuer Besucher erlebt.
3. Wer es genau wissen will, lässt die drei Werte auf der eigenen Website mitmessen, etwa mit Googles [web-vitals-Bibliothek](https://web.dev/articles/vitals). Bei wenigen Besuchern bleibt auch diese Stichprobe klein.

## In welcher Reihenfolge optimieren

Viele WordPress-Performance-Probleme liegen in denselben technischen Bereichen. Welche davon bei Ihrer Website relevant sind, sollte jedoch gemessen werden, bevor Plugins oder Hosting gewechselt werden.

Die Reihenfolge unten ist meine Ableitung aus einer aktuellen Vermessung des Webs und aus Googles Anleitungen. Sie ersetzt die Messung nicht. Sie sagt, wo man zuerst hinsieht.

### 1. Weglassen

[Kunz, Kawollek, Alhamwy und Hohlfeld (2026)](https://doi.org/10.1145/3777912.3839809) haben den Aufbau heutiger Websites vermessen. Die Zahl der geladenen Dateien sagt das Ladeverhalten am besten vorher, wenn auch schwächer als bei der ersten Messung 2011. Inhalte von fremden Servern haben die eigenen an Bedeutung überholt. JavaScript macht 77,9 % der fremden Datenmenge aus, ein Tag Manager läuft auf 67,1 % der untersuchten Websites.

In WordPress sind das Plugins, die auf jeder Seite Skripte laden, eingebettete Karten und Videos, Chat-Fenster, Tracking-Tags und Schriften von fremden Servern. Fragen Sie bei jedem Eintrag: Wer bei uns nutzt die Funktion oder die Daten? Meldet sich niemand, kann es weg. Der Schritt ist der günstigste, weil er nichts Neues braucht.

### 2. Das größte Element oben

Ist das größte Element ein Bild, darf es nicht verzögert geladen werden ([Lazy Loading](/glossar/lazy-loading/)). Google [warnt ausdrücklich davor](https://web.dev/articles/optimize-lcp). WordPress markiert seit [Version 6.3](https://make.wordpress.org/core/2023/07/13/image-performance-enhancements-in-wordpress-6-3/) das vermutlich größte Bild selbst als vorrangig. Ob das bei Ihrem Theme greift, zeigt die Messung.

Als Richtwert nennt Google je rund 40 % der LCP-Zeit für die Antwort des Servers und für das Laden des Elements. Braucht schon der Server den größten Teil der Zeit, hilft kein Bildformat. Weiter bei Schritt 4.

### 3. Stabilität und Reaktion

Für ein springendes Layout nennt Google [vier häufige Ursachen](https://web.dev/articles/optimize-cls): Bilder ohne Größenangabe, Anzeigen und Einbettungen ohne reservierten Platz, nachträglich eingefügte Inhalte und Web-Schriften. Die Reaktion auf Klicks leidet laut [Googles Anleitung zum INP](https://web.dev/articles/optimize-inp), wenn der Browser noch Skripte abarbeitet oder die Seite aus sehr vielen Elementen besteht. Schritt 1 hilft also auch hier.

### 4. Server, Cache und PHP

[Cache](/glossar/caching/), Hosting und PHP-Version bestimmen die Antwort des Servers. Wann sich ein Wechsel lohnt, steht im Artikel zur [Server-Antwortzeit in WordPress](/wordpress-ttfb-google-ads-ladezeit/).

WordPress [empfiehlt PHP 8.3 oder neuer](https://wordpress.org/about/requirements/). PHP 8.2 erhält laut [php.net](https://www.php.net/supported-versions.php) nach dem 31.12.2026 keine Sicherheitsupdates mehr. Das Update gehört zur Pflege. Wie viel Tempo es bringt, zeigt erst die Messung.

Zuletzt kommt der Feinschliff. Das Verkleinern von CSS und JavaScript bringt laut Kunz und Kollegen vielen Websites nur noch wenig. Ein [CDN](/glossar/cdn/) hilft, wenn Besucher weit vom Server entfernt sitzen.

## Drei Fragen an Ihren Dienstleister

Statt „Machen Sie die Seite schneller“:

1. Welche unserer wichtigen Seiten liegt bei echten Besuchern über einer der drei Grenzen? Falls Felddaten fehlen: Was ergibt der mittlere Wert aus fünf Labortests?
2. Wie schnell lädt und reagiert der Weg zur Anfrage auf einem durchschnittlichen Handy?
3. Welche fremden Skripte laden wir, und wer bei uns braucht sie?

Ein Angebot, das mit einer Punktzahl beginnt und mit einer Punktzahl endet, beantwortet keine davon. Ein brauchbares Angebot nennt die Seite, den Messwert, die vermutete Ursache und wie danach nachgemessen wird.

Wie ich Ladezeit und mobile Darstellung prüfe, steht im [Prüfumfang für technisches SEO in WordPress](/technisches-seo-wordpress/#pruefumfang).

## Häufige Fragen

### Warum ist meine WordPress-Seite trotz Caching langsam?

Ein Cache verkürzt die Antwort des Servers. An großen Bildern, fremden Skripten oder einem Banner vor dem Inhalt ändert er nichts. Antwortet der Server schnell und die Seite fühlt sich trotzdem zäh an, liegt die Ursache im Browser.

### Brauche ich 100 Punkte in PageSpeed Insights?

Nein. Die Punktzahl stammt aus einem einzelnen Labortest und schwankt von Lauf zu Lauf. Für das Ranking nennt Google die drei Werte aus echter Nutzung und schreibt selbst, eine perfekte Zahl nur für SEO sei womöglich keine gut genutzte Zeit.

### Was kostet eine Optimierung?

Das hängt vom technischen Umfang ab. Eine seriöse Prüfung dokumentiert zuerst Engpässe und Messwerte. Erst danach lässt sich abschätzen, welche Korrektur wirtschaftlich sinnvoll ist. Bessere Rankings oder mehr Anfragen sind mögliche Ergebnisse, aber keine garantierte Folge.

## Quellen

Studien, jeweils die Zusammenfassung gelesen, nicht den Volltext:

- Gallino, S., Karacaoglu, N., Moreno, A. (2023): Need for Speed: The Impact of In-Process Delays on Customer Behavior in Online Retail. Operations Research 71(3). [doi.org/10.1287/opre.2022.2262](https://doi.org/10.1287/opre.2022.2262)
- Basalla, M., Schneider, J., Luksik, M., Jaakonmäki, R., vom Brocke, J. (2021): On Latency of E-Commerce Platforms. Journal of Organizational Computing and Electronic Commerce. [doi.org/10.1080/10919392.2021.1882240](https://doi.org/10.1080/10919392.2021.1882240)
- Galletta, D., Henry, R., McCoy, S., Polak, P. (2004): Web Site Delays: How Tolerant are Users? Journal of the Association for Information Systems. [doi.org/10.17705/1jais.00044](https://doi.org/10.17705/1jais.00044)
- Heričko, T., Šumak, B., Brdnik, S. (2021): Towards Representative Web Performance Measurements with Google Lighthouse. StuCoSReC 2021. [doi.org/10.18690/978-961-286-516-0.9](https://doi.org/10.18690/978-961-286-516-0.9)
- Wehner, N., Seufert, M., Schatz, R., Hoßfeld, T. (2023): Do you agree? Contrasting Google's Core Web Vitals and the impact of cookie consent banners with actual web QoE. Quality and User Experience. [doi.org/10.1007/s41233-023-00058-3](https://doi.org/10.1007/s41233-023-00058-3)
- Kunz, A., Kawollek, L., Alhamwy, Y., Hohlfeld, O. (2026): A Fresh Look at Website Complexity. Proceedings of the 2026 ACM Internet Measurement Conference. [doi.org/10.1145/3777912.3839809](https://doi.org/10.1145/3777912.3839809)
- McLean, G. (2017): Investigating the online customer experience – a B2B perspective. Marketing Intelligence & Planning. [doi.org/10.1108/MIP-12-2016-0222](https://doi.org/10.1108/MIP-12-2016-0222)

Originalquellen, abgerufen am 28.12.2026:

- Google Search Central: [Understanding page experience in Google Search results](https://developers.google.com/search/docs/appearance/page-experience) und [Understanding Core Web Vitals and Google search results](https://developers.google.com/search/docs/appearance/core-web-vitals)
- web.dev: [Web Vitals](https://web.dev/articles/vitals), [Optimize LCP](https://web.dev/articles/optimize-lcp), [Optimize CLS](https://web.dev/articles/optimize-cls), [Optimize INP](https://web.dev/articles/optimize-inp)
- Chrome for Developers: [CrUX methodology](https://developer.chrome.com/docs/crux/methodology), [CrUX release notes, November 2026](https://developer.chrome.com/docs/crux/release-notes), [Lighthouse performance scoring](https://developer.chrome.com/docs/lighthouse/performance/performance-scoring)
- Google: [About PageSpeed Insights](https://developers.google.com/speed/docs/insights/v5/about)
- WordPress: [Requirements](https://wordpress.org/about/requirements/), [Image performance enhancements in WordPress 6.3](https://make.wordpress.org/core/2023/07/13/image-performance-enhancements-in-wordpress-6-3/)
- PHP: [Supported Versions](https://www.php.net/supported-versions.php)
