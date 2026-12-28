## WordPress Publish-Pack

- Titel: Agentic Coding: Was es ist und wo der Mensch entscheidet
- Slug: `agentic-coding`
- Kategorie: WordPress & technisches SEO
- Tags: keine, wie live
- SEO-Titel (max. 60): Agentic Coding: Bedeutung, Beispiel, Vibe-Coding-Vergleich
- Meta-Description (max. 155): Was Agentic Coding ist, was es von Vibe Coding unterscheidet und was die Studien wirklich zeigen. Mit Vorlage für den eigenen Auftrag zum Kopieren.
- Excerpt: Ein Coding-Agent schreibt Code, testet ihn und bessert nach. Was Sie davon haben, wo es schiefgeht und wie Sie einen Auftrag schreiben, den man abnehmen kann.
- Hero-Bild: unverändert
- Primärer CTA: unverändert über die Abschluss-Tafel (Ersteinschätzung, daneben „Projekt anfragen“)
- Primäre CTA-URL: `/kontakt/?focus=ersteinschaetzung`
- Status: übernommen in die Quelldatei des Themes, Fassung vom 28.12.2026 · maßgeblich ist seitdem `blocksy-child/assets/content/blog/agentic-coding.html`, dieser Entwurf wird nicht weiter gepflegt
- Stand der Quellen: 28.12.2026

> Stand der Übernahme in die Quelldatei (28.12.2026):
>
> 1. Titel, Slug, SEO-Titel, Meta-Description und Excerpt sind unverändert (`blocksy-child/inc/ratgeber.php`). Alle H2 sind wörtlich unverändert, `id` und `data-toc` passen weiter. Die neue H3 „Was bei Agenten bisher gemessen ist“ hat in der Quelldatei den festen Anker `agenten-messung`. Die übrigen H3 tragen dort keinen Anker, den vergibt das Inhaltsverzeichnis beim Laden.
> 2. Erledigt: Die Änderungen stehen in `blocksy-child/assets/content/blog/agentic-coding.html`, mit allen Bausteinen und Klassen der bisherigen Fassung. Eine Abweichung vom Entwurf: Die Quellen-Notiz zu METR steht dort direkt vor dem Absatz mit den METR-Zahlen und nicht mehr unter der Zwischenüberschrift.
> 3. Erledigt: In `hu_ratgeber_registry()` nennt `vorher` jetzt auch den Fingerabdruck der bisherigen Fassung, der Optionsname in `hu_maybe_refresh_ratgeber()` ist weitergezählt. Ersetzt wird der Beitrag nur, wenn er noch der bisherigen Fassung entspricht.
> 4. Erledigt: Die Studienzahlen kommen in der Quelldatei über `[hu_markt]`, dafür gibt es 20 neue Schlüssel in `inc/canon/market-canon.php`. Hier im Entwurf stehen sie weiter als Text.
> 5. Von den zitierten Studien lag jeweils nur die Zusammenfassung (Abstract) vor. Alle Studienzahlen stammen aus diesen Zusammenfassungen. Drei Arbeiten sind Vorabdrucke auf arXiv und im Text so gekennzeichnet. In der Quelldatei sagen das die Notiz „Datenlage“ im Abschnitt zur Studienlage und die Überschrift der Studienliste.
> 6. Die Stand-Zeile unter dem Titel entfällt in der Quelldatei, weil das Template dort das Veröffentlichungsdatum zeigt. Der Stand „Dezember 2026“ steht stattdessen in der Notiz „Datenlage“.
> 7. Die Quellen stehen in der Quelldatei in zwei Listen: „Quellen“ mit den sechs Originalquellen wie bisher und „Studien“ mit den zehn Studien, deren Titel auf die DOI verlinken. Bei Anthropic bleibt dort „aktualisiert 2026“ stehen, die Seite nennt als Änderungsdatum den 09.10.2026.
> 8. Offen: Das Praxisbeispiel ist wörtlich unverändert. Neu ist der Rückverweis darauf im Abschnitt zu den Fehlerquellen („ist so eine Nebenwirkung“). Bitte prüfen, ob die Einordnung stimmt. Im Beispielauftrag ist unter „Grenzen“ ein Satz ergänzt, in der Prüfliste ein Punkt, ihr letzter Punkt ist erweitert. In „Drei mögliche Folgen“ ist der letzte Satz von Punkt 3 ersetzt. Die Liste „Drei Ebenen getrennt prüfen“ behält in der Quelldatei ihre fetten Etiketten.
> 9. Nicht neu geprüft sind die Werkzeugnamen in der Tabelle „Drei Bauformen“. Dort bleibt „Stand Oktober 2026“ stehen.

# Agentic Coding: Was es ist und wo der Mensch entscheidet

*Stand: Dezember 2026*

Ein Coding-Agent schreibt Code, testet ihn und bessert nach. Was Sie davon haben, wo es schiefgeht und wie Sie einen Auftrag schreiben, den man abnehmen kann.

[hu_kurz]

1. Agentic Coding heißt: Eine KI bearbeitet eine Entwicklungsaufgabe über mehrere Schritte selbst. Sie liest Code, ändert Dateien, führt Tests aus und reagiert auf das Ergebnis.
2. Der Mensch legt Ziel, Grenzen und Abnahme fest und entscheidet, was live geht. Auftrag und Abnahme kann ein Agent nicht selbst absichern: Eine Lücke im Auftrag erkennt er oft nicht als Lücke, und Tests, die er nach seinem eigenen Code schreibt, können dessen Fehler übernehmen.
3. KI-Unterstützung macht einzelne Entwickler im Mittel mäßig produktiver, je nach Umfeld sehr unterschiedlich. Für ein ganzes Projekt mit Agenten gibt es noch keine belastbare Zahl. Schneller wird ein Projekt nur, wenn Auftrag, Prüfung und Freigabe mithalten.

[/hu_kurz]

## Was ist Agentic Coding?

Agentic Coding ist eine Arbeitsweise, bei der ein KI-System eine Entwicklungsaufgabe über mehrere Schritte selbst bearbeitet. Innerhalb seiner Zugriffsrechte liest es Projektdateien, ändert Code, führt Befehle und Tests aus und wertet das Ergebnis aus. Die Zwischenschritte wählt es selbst und passt sein Vorgehen an, sobald es Neues erfährt. Der Mensch legt fest, welches Problem gelöst werden soll, welche Grenzen gelten und woran eine gute Lösung erkennbar ist.

[hu_abb id="agent-schleife"]

### Die Rückkopplung macht den Unterschied

[hu_notiz label="Quelle"]Anthropic, <a href="https://www.anthropic.com/engineering/building-effective-agents" target="_blank" rel="noopener">Building effective agents</a>.[/hu_notiz]

„Agentisch“ beschreibt diesen Handlungsspielraum. Der entscheidende Mechanismus ist eine Rückkopplung: Das System handelt, beobachtet das Ergebnis und entscheidet über den nächsten Schritt. Anthropic unterscheidet genau danach. Bei einem Workflow sind die Schritte im Code fest vorgegeben, ein Agent steuert seinen Ablauf und seine Werkzeuge selbst.

Daraus folgt der Unterschied zur Codevervollständigung. Eine Vervollständigung schlägt an einer Stelle Text vor. Ein Coding-Agent arbeitet an einer Aufgabe über mehrere Dateien und Schritte hinweg, bis eine Abbruchbedingung erreicht ist: Die Tests laufen durch, ein Schrittlimit ist erreicht, oder er braucht eine Entscheidung, die ihm nicht zusteht.

Dass sich gerade Programmierung für Agenten eignet, hat einen nüchternen Grund. Code lässt sich ausführen und testen. Der Agent bekommt nach jedem Schritt eine Rückmeldung aus der Umgebung, statt sich auf seine eigene Einschätzung zu verlassen. Eine automatische Prüfung findet allerdings nur, wonach sie fragt. Ob die Lösung zum größeren System passt, beurteilt weiterhin ein Mensch.

## Was ist der Unterschied zwischen Agentic Coding und Vibe Coding?

Beim Vibe Coding beschreibt man, was man will, und vertraut dem Ergebnis, ohne den Code genau zu prüfen. Beim Agentic Coding ist die Prüfung fester Bestandteil der Arbeit: Jemand formuliert den Auftrag so, dass er sich abnehmen lässt, und nimmt ihn ab. Die Werkzeuge sind oft dieselben. Der Unterschied liegt darin, wer steuert und wer für das Ergebnis geradesteht.

### Vier Arbeitsweisen im Vergleich

| Arbeitsweise | Was die KI tut | Was der Mensch tut | Passt für |
|---|---|---|---|
| Codevervollständigung | schlägt die nächsten Zeilen vor | schreibt und entscheidet jede Zeile | Routinecode im Editor |
| Chat-Assistent | erklärt, entwirft Codeschnipsel | kopiert, passt an, testet selbst | Fragen und Einzelprobleme |
| Vibe Coding | baut nach Beschreibung, oft mit Agenten-Werkzeugen | beschreibt, sieht sich das Ergebnis an, liest den Code kaum | Prototypen, Wegwerf-Werkzeuge |
| Agentic Coding | plant, ändert Dateien, testet, korrigiert in Schleifen | legt Ziel, Grenzen und Abnahme fest, prüft und gibt frei | abgegrenzte Aufgaben in echten Projekten |

Den Begriff Vibe Coding hat Andrej Karpathy Anfang 2025 geprägt. Das Verfahren funktioniert, solange ein Fehler nichts kostet. Für die professionelle Variante hat sich zusätzlich der Begriff **Agentic Engineering** verbreitet. Gemeint ist dasselbe Prinzip mit einem klaren Anspruch: Coding-Agenten verstärken vorhandene Fachkenntnis, sie ersetzen kein Urteilsvermögen.

> Je teurer ein Fehler wäre, desto mehr hängt an Auftrag und Abnahme.

## Welche Werkzeuge gibt es für Agentic Coding?

Werkzeuge für Agentic Coding gibt es in drei Bauformen: als Agent im Terminal, als Agent in der Entwicklungsumgebung und als Hintergrund-Agent, der in einer Cloud-Umgebung arbeitet und einen Pull Request zurückgibt, also einen Änderungsvorschlag zur Prüfung. Die Produktnamen ändern sich schnell, die Bauformen kaum. Entscheidend ist, wo der Agent arbeitet und wie viel er ohne Rückfrage darf.

### Drei Bauformen

| Bauform | Wo der Agent arbeitet | Beispiele, Stand Oktober 2026 | Passt für |
|---|---|---|---|
| Terminal-Agent | in der Kommandozeile, direkt im Projektordner | Claude Code, OpenAI Codex CLI, Gemini CLI | Entwickler, die Schritt für Schritt mitlesen |
| Agent in der Entwicklungsumgebung | im Editor, mit Vorschau jeder Änderung | Cursor, GitHub Copilot im Agentenmodus | Arbeit an bestehendem Code mit kurzer Rückkopplung |
| Hintergrund-Agent | in einer Cloud-Umgebung, liefert einen Pull Request | Codex in der Cloud, GitHub Copilot Coding Agent | klar abgegrenzte Aufgaben, die man später prüft |

[hu_notiz label="Datenlage"]Stack Overflow Developer Survey 2025 und Folgebefragung April 2026, <a href="https://stackoverflow.blog/2026/09/30/getting-ready-for-2026-results-a-look-back-on-developer-survey-findings/" target="_blank" rel="noopener">Stack Overflow Blog</a>. Die Folgebefragung war kleiner als die Hauptumfrage.[/hu_notiz]

Wie schnell sich das Feld bewegt, zeigt Stack Overflow: In der Entwicklerumfrage 2025 nutzten [hu_markt key="so_2025_agent_use"] der Befragten KI-Agenten, in einer kleineren Folgebefragung im April 2026 waren es [hu_markt key="so_2026_agent_use"].

Für ein Unternehmen ist die Werkzeugwahl selten die wichtigste Frage. Wichtiger ist, welche Rechte der Agent bekommt, wo er arbeitet und wer seine Änderungen freigibt.

## Wie funktioniert Agentic Coding an einer Website?

Agentic Coding an einer Website funktioniert wie die Arbeit eines neuen Entwicklers, der Zugang zur Testumgebung hat. Erscheinen auf einer WordPress-Website Formularanfragen gelegentlich nicht im CRM, untersucht der Agent zuerst, wie das Formular aufgebaut ist. Dann verfolgt er die Verarbeitung vom Absenden bis zur Schnittstelle, sucht nach Ursachen und entwickelt eine Änderung. Scheitert eine Prüfung, fließt ihr Ergebnis in den nächsten Versuch ein.

### Der Auftrag entscheidet über die Untersuchung

Was bedeutet „gelegentlich“? Betrifft es bestimmte Eingaben? Zeigt das Formular trotzdem eine Erfolgsmeldung? Geht die Anfrage verloren oder kommt sie verspätet an? Welche Daten dürfen zur Fehlersuche protokolliert werden, ohne gegen den Datenschutz zu verstoßen?

Diese Fragen bilden den fachlichen Rahmen. Fehlt er, geht auch eine technisch plausible Änderung am eigentlichen Problem vorbei.

Verlassen Sie sich nicht darauf, dass der Agent bei einer Lücke nachfragt. In einer Versuchsreihe mit absichtlich lückenhaften Programmieraufgaben konnten die geprüften Modelle vollständige und unvollständige Aufträge nur schwer unterscheiden. Durften sie nachfragen, wurden die Ergebnisse um bis zu 74 % besser ([Vijayvargiya u. a., 2026](https://doi.org/10.48550/arXiv.2502.13069)). Schreiben Sie deshalb in den Auftrag, dass der Agent offene Fragen und Annahmen nennt, bevor er etwas ändert.

So könnte der Auftrag aussehen:

1. **Ziel** Jede abgeschickte Anfrage landet im CRM. Schlägt die Übertragung fehl, wird sie gespeichert und erneut versucht.
2. **Ausgangslage** Ein Teil der Anfragen fehlt im CRM, das Formular meldet trotzdem Erfolg. Betroffene Fälle mit Zeitstempel liegen bei.
3. **Grenzen** Nur in der Testumgebung arbeiten. Keine neuen Plugins. Keine personenbezogenen Daten ins Log, nur Zeitpunkt, Formular und Fehlercode. Offene Fragen zuerst nennen, dann ändern.
4. **Abnahme** Eine Testreihe schickt Anfragen in Serie, alle kommen an. Eine simulierte CRM-Störung erzeugt einen sichtbaren Fehlerzustand und einen erneuten Versuch.
5. **Übergabe** Die Änderung kommt als Pull Request mit einer kurzen Begründung, welche Ursache gefunden wurde.

Der fünfte Punkt wird leicht vergessen. Ohne Begründung lässt sich nicht beurteilen, ob der Agent die Ursache behoben oder nur das Symptom verdeckt hat.

> Eine Aufgabe braucht einen überprüfbaren Zielzustand. Wer ihn nicht formulieren kann, sollte noch nicht delegieren, sondern erst klären.

[hu_werkzeug id="auftrag"]

**Aus meiner Praxis**

Änderungen an dieser Website setze ich mit Coding-Agenten um. Jede Änderung kommt als Pull Request und durchläuft automatische Prüfungen. Bei einem Umbau sollte ein Agent eine Seite nach einer neuen Vorlage gestalten. In der Vorlage war der Anfrage-Button nur ein Platzhalter, und mein Auftrag sagte nicht ausdrücklich, dass das bestehende Formular erhalten bleiben muss. Aus dem Formular wurde ein einfacher E-Mail-Link. Technisch sauber umgesetzt, fachlich falsch. Keine der automatischen Prüfungen hat es bemerkt, weil keine danach gefragt hat.

[hu_pruefliste id="agent-auftrag" titel="Prüfliste: Auftrag an einen Coding-Agenten"]

1. Das Ziel ist als Zustand beschrieben, nicht als Tätigkeit: „Jede Anfrage kommt an“, nicht „Formular überarbeiten“.
2. Die Ausgangslage enthält echte Beispiele, nicht nur eine Vermutung.
3. Die Grenzen stehen fest: welche Umgebung, welche Dateien, keine neuen Abhängigkeiten ohne Rückfrage.
4. Der Agent nennt offene Fragen und Annahmen, bevor er etwas ändert.
5. Keine echten Zugangsdaten und keine Kundendaten im Arbeitsbereich des Agenten.
6. Die Abnahmekriterien sind aufgeschrieben, bevor der Agent startet, und ohne den Code verständlich.
7. Es ist klar, wie das Ergebnis unter realistischen Bedingungen geprüft wird.
8. Die Übergabe kommt als Pull Request mit Begründung der gefundenen Ursache.
9. Eine Person ist benannt, die die Änderung erklären kann, sie freigibt und danach für die Lösung zuständig ist.

[/hu_pruefliste]

## Warum ist Agentic Coding wichtig?

Agentic Coding ist wichtig, weil sich damit größere Teile der Umsetzung delegieren lassen, nicht nur einzelne Zeilen. Daraus können Veränderungen entstehen, die über eingesparte Arbeitsschritte hinausgehen: Kleine Vorhaben werden wirtschaftlich, Ideen lassen sich früher prüfen, und Fachwissen fließt direkter in Software ein. Wie stark das eintritt, hängt davon ab, wie zuverlässig die Systeme arbeiten und wie gut Unternehmen sie in ihre Abläufe einbinden.

### Drei mögliche Folgen

1. **Kleine Vorhaben werden wirtschaftlich** Eine interne Auswertung, eine Schnittstellenanpassung, ein kleines Werkzeug für einen wiederkehrenden Prozess: Vieles scheitert heute daran, dass der Aufwand größer wirkt als der Nutzen. Sinkt der Entwicklungsaufwand, rechnet sich mehr davon, vorausgesetzt, Prüfung, Betrieb und Wartung sind mitgedacht.
2. **Ideen werden früher prüfbar** Ein funktionsfähiger Prototyp klärt Anforderungen schneller als jedes Konzeptpapier. Nutzer sehen, was gemeint ist, und geben konkrete Rückmeldungen. Der Nutzen entsteht erst, wenn diese Rückmeldungen in die weitere Entwicklung eingehen.
3. **Fachwissen fließt direkter in Software ein** Wer einen Geschäftsprozess gut kennt, kann Anforderungen präzise beschreiben und fachliche Fehler erkennen. Coding-Agenten machen die technische Umsetzung zugänglicher. Den Code verstehen muss am Ende trotzdem jemand, sonst kann ihn niemand abnehmen.

## Werden Projekte durch Agentic Coding schneller?

Projekte werden durch Agentic Coding nicht automatisch schneller. Der erste Entwurf entsteht meist zügig, aber zur Projektarbeit gehören auch Auftrag, Rückfragen, Kontrolle, Korrekturen und Integration. Ein schneller Entwurf verkürzt nur einen dieser Schritte. Kontrollierte Studien messen bisher die Arbeit einzelner Entwickler und finden im Mittel einen mäßigen Gewinn, je nach Umfeld sehr unterschiedlich. Für ein ganzes Projekt mit Agenten gibt es noch keine belastbare Zahl.

### Was die Studien zeigen

[hu_notiz label="Quelle"]METR, <a href="https://metr.org/blog/2025-07-10-early-2025-ai-experienced-os-dev-study/" target="_blank" rel="noopener">Studie vom 10.07.2025</a> und <a href="https://metr.org/blog/2026-02-24-uplift-update/" target="_blank" rel="noopener">Update vom 24.02.2026</a>.[/hu_notiz]

Die Ergebnisse liegen weit auseinander. In drei Feldversuchen mit zusammen 4.867 Entwicklern bei Microsoft, Accenture und einem weiteren Großunternehmen erledigte die Gruppe mit KI-Assistent rund 26 % mehr Aufgaben, bei großer Unsicherheit der Schätzung. Weniger Erfahrene gewannen mehr ([Cui u. a., 2026](https://doi.org/10.1287/mnsc.2025.00535)). Eine Meta-Analyse, die 23 Studien zusammenfasst, findet im Mittel einen mäßigen Gewinn, in kontrollierten Versuchen tendenziell größer als in Open-Source-Projekten und Unternehmen ([Maier u. a., 2026](https://doi.org/10.48550/arXiv.2605.04779), Vorabdruck).

Am anderen Ende steht die bekannteste Studie zum Thema. Sie zeigt auch, wie weit Gefühl und Messung auseinanderliegen können. Das Forschungsinstitut METR ließ Anfang 2025 [hu_markt key="metr_2025_devs"] erfahrene Open-Source-Entwickler [hu_markt key="metr_2025_tasks"] echte Aufgaben aus ihren eigenen Projekten bearbeiten, mal mit, mal ohne KI. Mit KI brauchten sie [hu_markt key="metr_2025_slowdown"] länger. Vorher hatten sie mit [hu_markt key="metr_2025_expected"] Zeitersparnis gerechnet, und selbst hinterher glaubten sie, [hu_markt key="metr_2025_believed"] schneller gewesen zu sein.

Dieses Ergebnis wird seither in beide Richtungen falsch zitiert. Im Februar 2026 berichtete METR über die Folgestudie mit neueren Werkzeugen. Die Forschenden halten größere Zeitgewinne inzwischen für wahrscheinlich, nennen ihre neuen Daten aber unzuverlässig: Viele Entwickler wollten Aufgaben nicht mehr ohne KI bearbeiten und fielen aus dem Vergleich heraus, und wer mehrere Agenten parallel arbeiten ließ, war mit einfacher Zeitmessung nicht mehr korrekt zu erfassen. Eine belastbare neue Zahl gibt es damit nicht.

| Quelle | Befund | Was sich daraus nicht ableiten lässt |
|---|---|---|
| METR, Studie 2025 | mit KI [hu_markt key="metr_2025_slowdown"] langsamer, gefühlt schneller | dass KI generell bremst; gemessen wurden Werkzeuge von Anfang 2025 |
| METR, Update 2026 | Zeitgewinne wahrscheinlich gestiegen, Umfang nicht messbar | eine Beschleunigung in Prozent |
| Stack Overflow, Umfrage 2025 | [hu_markt key="so_2025_distrust"] misstrauen der Genauigkeit von KI-Ergebnissen; von den Agenten-Nutzern sehen [hu_markt key="so_2025_agent_time"] Zeitersparnis, [hu_markt key="so_2025_agent_quality"] bessere Codequalität | dass Zeitersparnis bessere Software bedeutet |
| Stack Overflow, Umfrage 2026 | knapp die Hälfte vertraut KI-Ergebnissen, wenn sie sie selbst prüfen kann; [hu_markt key="so_2026_decision_trust"] würden ihr eine wichtige Entscheidung überlassen | dass Prüfung künftig entfällt |

Das Muster ist deutlich: Die Nutzung steigt, das Vertrauen hängt an der Prüfbarkeit. Dazu passt eine systematische Übersicht über die Forschung: Positive Effekte fallen in Selbsteinschätzungen deutlicher aus als in objektiven Messungen ([Wittig u. a., 2026](https://doi.org/10.1145/3832783.3834386)). Verspricht Ihnen jemand Zeitersparnis, fragen Sie, ob sie gemessen oder geschätzt ist.

### Was bei Agenten bisher gemessen ist

Die Studien oben haben überwiegend Assistenten gemessen. Zu Agenten gibt es bisher vor allem Auswertungen ihrer Pull Requests in Open-Source-Projekten. Von 567 Pull Requests, die mit Claude Code entstanden waren, wurden 83,8 % übernommen. Gut die Hälfte davon ging unverändert durch, die übrigen 45,1 % brauchten Nacharbeit durch Menschen ([Watanabe u. a., 2026](https://doi.org/10.1145/3798166)). In einer Auswertung von rund 33.000 Agenten-Pull-Requests wurden Dokumentation sowie Änderungen an automatischen Build- und Prüfabläufen am häufigsten übernommen, Fehlerbehebungen und Arbeiten an der Geschwindigkeit am seltensten. Nicht übernommene Änderungen waren tendenziell größer ([Ehsani u. a., 2026](https://doi.org/10.1145/3793302.3793579)).

Das sind Zusammenhänge aus offenen Projekten, keine Ursachen. Für Ihre Planung lässt sich trotzdem etwas mitnehmen: Aufgaben klein schneiden und Nacharbeit einplanen, besonders bei Fehlerbehebungen. Daraus folgt auch eine bessere Messgröße als die Geschwindigkeit des ersten Entwurfs.

> Gemessen wird, wie viel Aufwand eine Änderung insgesamt braucht, bis sie geprüft und nutzbar ist.

## Wo liegen die Fehlerquellen beim Agentic Coding?

Die Fehlerquellen beim Agentic Coding liegen oft am Rand der Aufgabe und nicht darin, dass der Code nicht läuft: Der Agent setzt eine unvollständige Anforderung sehr konsequent um, übersieht Regeln des bestehenden Systems, baut mehr als verlangt, holt unnötige Abhängigkeiten ins Projekt oder liefert eine Lösung, die in der Testumgebung funktioniert und unter realen Bedingungen scheitert. Weil der Agent in Schleifen arbeitet, können sich kleine Fehler über mehrere Schritte verstärken.

In einer Auswertung von 500 zurückgenommenen Agenten-Änderungen waren die häufigsten Gründe unbeabsichtigte Nebenwirkungen (22,3 %) und unnötig aufwendige Lösungen (22,1 %), noch vor fachlich falschem Verhalten (17,7 %). Eine solche Rücknahme enthielten allerdings nur 2,66 % der untersuchten Pull Requests ([Oukhay u. a., 2026](https://doi.org/10.1145/3793302.3793587)). Das Formular aus dem Praxisbeispiel oben ist so eine Nebenwirkung.

### Drei Ebenen getrennt prüfen

- Funktion: Erfüllt die Änderung die vereinbarten Anforderungen?
- Einbindung: Passt sie zum bestehenden System, seinen Schnittstellen und Betriebsabläufen?
- Wirkung: Hilft sie den Menschen, für die sie entwickelt wurde?

Beim Formularbeispiel kann eine automatische Prüfung bestätigen, dass bestimmte Eingaben verarbeitet werden. Ob die richtige Person im Vertrieb eine brauchbare Anfrage erhält, verlangt eine Prüfung des gesamten Ablaufs.

Eine besonders wichtige Grenze betrifft die Prüfung selbst. Leitet dieselbe KI die Lösung und deren Tests aus einer missverstandenen Anforderung ab, passen beide zusammen und bestätigen trotzdem das falsche Verhalten. Das ist inzwischen gemessen: Schrieb ein Modell die Tests erst, nachdem fehlerhafter Code vorlag, lag die Fehlererkennung in einer Untersuchung bei 14 % statt bei 25 % mit unabhängig erzeugten Tests ([Konstantinou u. a., 2026](https://doi.org/10.48550/arXiv.2607.05139), Vorabdruck).

Auch der Blick eines Menschen fängt das nicht sicher auf. In einem Experiment beurteilten 86 Python-Entwickler korrekte, von einer KI erzeugte Prüfbedingungen in 74 % der Fälle richtig, fehlerhafte nur in 49 %, bei ähnlicher Zuversicht ([Kaufman u. a., 2026](https://doi.org/10.48550/arXiv.2607.08885), Vorabdruck). Bloßes Durchlesen ist deshalb eine schwache Abnahme.

> Abnahmekriterien entstehen vor dem Code und unabhängig von ihm.

### Zugriffsrechte sind eine Projektentscheidung

[hu_notiz label="Quelle"]Anthropic empfiehlt für Agenten ausgiebige Tests in abgeschotteten Umgebungen, klare Abbruchbedingungen und Schutzmechanismen, <a href="https://www.anthropic.com/engineering/building-effective-agents" target="_blank" rel="noopener">Building effective agents</a>.[/hu_notiz]

Ein Agent, der Befehle ausführen darf, braucht dieselbe Sorgfalt wie ein neuer Mitarbeiter mit Serverzugang. Vier Regeln decken die meisten Risiken ab:

- **Getrennte Umgebung.** Der Agent arbeitet auf einer Kopie oder in einer Testumgebung, nie direkt auf der Live-Website.
- **Keine echten Zugangsdaten.** Passwörter, API-Schlüssel und Kundendaten gehören nicht in seinen Arbeitsbereich.
- **Freigabe durch einen Menschen.** Änderungen kommen als Pull Request und gehen erst nach Prüfung live.
- **Fremde Inhalte sind Daten, keine Anweisungen.** Ein Agent, der Webseiten, Tickets oder Dokumente liest, kann darin versteckte Anweisungen finden. Je mehr er darf, desto wichtiger ist diese Trennung.

## Was verändert Agentic Coding für Entwickler, Agenturen und Auftraggeber?

Agentic Coding verschiebt bei allen drei die Arbeit vom Schreiben zum Beschreiben und Prüfen. Entwickler brauchen weiterhin technisches Verständnis, vermutlich mehr als vorher, weil sie fremden Code in größerer Menge beurteilen. Agenturen müssen Prüfung und Freigabe so ausbauen, dass sie mit der Umsetzung mithalten. Auftraggeber sollten nicht fragen, ob ein Dienstleister mit Agenten arbeitet, sondern wie er die Ergebnisse prüft.

Gerade dieses Verständnis kann leiden, wenn die KI den Code schreibt. In einem Experiment mit 69 Teilnehmenden, überwiegend Studierenden, kamen die Teilnehmenden mit KI-Unterstützung deutlich weiter als ohne, schnitten bei Fragen zu diesem Code aber um 12,5 % schlechter ab ([Martin-Lopez u. a., 2026](https://doi.org/10.1109/TSE.2026.3679627)). Wer freigibt, sollte die Änderung deshalb erklären können.

### Agenturen: Die Warteschlange wandert

Wenn Änderungen schneller entstehen, müssen Besprechung, Prüfung und Freigabe mithalten. Sonst wächst nur die Warteschlange vor dem nächsten Arbeitsschritt. Wer Prüfung und Freigabe nicht im eigenen Team abbilden kann, holt sie sich als Kapazität dazu, etwa über [White-Label-Entwicklung](/whitelabel-retainer/).

### Auftraggeber: vier Fragen an jedes Angebot

- Welches Problem soll die Änderung lösen?
- Woran wird das Ergebnis abgenommen?
- Wie wird es unter realistischen Bedingungen geprüft?
- Wer betreut die Lösung nach der Veröffentlichung?

Dass ein Dienstleister mit Coding-Agenten arbeitet, sagt für sich genommen wenig über die Qualität eines Projekts. Aussagekräftig wird die Arbeitsweise durch nachvollziehbare Entscheidungen und geprüfte Ergebnisse. Eine gute Gegenfrage im Erstgespräch: Woran sehe ich, dass eine Änderung geprüft wurde, bevor sie live ging? Und eine zweite: Wer bei Ihnen kann mir erklären, was geändert wurde?

## Welche Fähigkeit wird durch Agentic Coding wertvoller?

Am wertvollsten wird die Fähigkeit, eine überzeugend wirkende Lösung von einer tatsächlich geeigneten zu unterscheiden. Dafür braucht es Verständnis für Nutzer, Geschäftsprozesse und technische Zusammenhänge, und die Bereitschaft, Anforderungen zu hinterfragen und eine unnötige Funktion zu verwerfen. Wenn Agenten mehr Umsetzung ermöglichen, wächst die Zahl der Entscheidungen darüber, was gebaut werden sollte.

### Auswahl statt Ausstoß

Gute Entwicklung muss diese Auswahl beherrschen. Ihr Wert zeigt sich nicht daran, wie viel Code entsteht, sondern daran, ob aus einer Möglichkeit eine verlässliche, nützliche Lösung wird.

> Der Agent baut. Ob es live geht, entscheidet ein Mensch, der weiß, wofür.

## Häufige Fragen zu Agentic Coding

### Was ist Agentic Engineering?

Agentic Engineering bezeichnet den professionellen Einsatz von Coding-Agenten in Projekten, die andere Menschen betreiben und warten. Die Agenten übernehmen Umsetzung und Tests, Fachleute geben Ziel und Grenzen vor, prüfen das Ergebnis und verantworten, was live geht. Der Begriff grenzt diese Arbeitsweise bewusst vom Vibe Coding ab, bei dem das Ergebnis ohne genaue Prüfung übernommen wird.

### Braucht man noch Entwickler, wenn KI-Agenten programmieren?

Ja, man braucht weiterhin Entwickler. Jemand muss Aufgaben abgrenzen, fachliche und technische Fehler erkennen und verantworten, was live geht. Die Arbeit verschiebt sich vom Schreiben jeder Zeile zum Beschreiben, Prüfen und Entscheiden. Wer Code nicht lesen kann, kann auch nicht beurteilen, ob ein Agent die Ursache behoben oder nur das Symptom verdeckt hat.

### Ist Agentic Coding mit Kundendaten sicher?

Agentic Coding ist mit Kundendaten nur dann vertretbar, wenn der Agent gar nicht an sie herankommt. Das heißt: Arbeit in einer getrennten Testumgebung mit Beispieldaten, keine echten Zugangsdaten im Arbeitsbereich und Freigabe jeder Änderung durch einen Menschen. Welche Daten ein Werkzeug an seinen Anbieter überträgt, gehört vor dem Einsatz in die Datenschutzprüfung.

### Lohnt sich Agentic Coding für eine WordPress-Website?

Für klar abgegrenzte Aufgaben lohnt sich Agentic Coding auch bei einer WordPress-Website: Fehlersuche, Anpassungen am Theme, Schnittstellen zu CRM und Tracking, automatische Tests. Planen Sie bei Fehlerbehebungen Nacharbeit ein: Dort werden Agenten-Änderungen in offenen Projekten mit am seltensten übernommen. Für Entscheidungen über Inhalte, Seitenstruktur und Angebot lohnt es sich nicht. Die bleiben bei dem Menschen, der das Geschäft und seine Kunden kennt.

### Wie formuliert man einen guten Auftrag an einen Coding-Agenten?

Ein guter Auftrag an einen Coding-Agenten beschreibt das Ziel als überprüfbaren Zustand, nennt die Ausgangslage mit echten Beispielen, legt Grenzen für Umgebung, Dateien und Abhängigkeiten fest und schreibt die Abnahmekriterien auf, bevor der Agent startet. Er verlangt, dass der Agent offene Fragen nennt, bevor er etwas ändert. Dazu gehört, wie das Ergebnis übergeben wird: als Pull Request mit einer Begründung, welche Ursache gefunden wurde.

[hu_abschluss variante="ersteinschaetzung" fokus="website" kicker="Bevor Sie delegieren" titel="Schicken Sie mir Ihre URL. Ich sage Ihnen, wo Ihre Website eine Prüfung braucht, bevor jemand sie umbaut." projekt_label="Projekt anfragen" track="blog_agentic"]Sie sind Agentur und brauchen geprüfte Umsetzung unter Ihrem Namen? Dafür gibt es <a href="/whitelabel-retainer/">White-Label</a>.[/hu_abschluss]

[hu_quellen]

Studien, jeweils die Zusammenfassung gelesen, nicht den Volltext:

1. Cui, K. Z., Demirer, M., Jaffe, S., Musolff, L., Peng, S., Salz, T. (2026): The Effects of Generative AI on High-Skilled Work: Evidence from Three Field Experiments with Software Developers. Management Science. [doi.org/10.1287/mnsc.2025.00535](https://doi.org/10.1287/mnsc.2025.00535)
2. Maier, S., Gunzenhäuser, M., Schweisthal, J., Schneider, M., Feuerriegel, S. (2026): A meta-analysis of the effect of generative AI on productivity and learning in programming. Vorabdruck, arXiv. [doi.org/10.48550/arXiv.2605.04779](https://doi.org/10.48550/arXiv.2605.04779)
3. Wittig, A., Mailach, A., Siegmund, N. (2026): Fragmented Markers, Mixed Results: A Systematic Review of AI Coding Assistants and Developer Productivity. IEEE/ACM International Conference on Automated Software Engineering. [doi.org/10.1145/3832783.3834386](https://doi.org/10.1145/3832783.3834386)
4. Watanabe, M., Li, H., Kashiwa, Y., Reid, B., Iida, H., Hassan, A. E. (2026): On the Use of Agentic Coding: An Empirical Study of Pull Requests on GitHub. ACM Transactions on Software Engineering and Methodology. [doi.org/10.1145/3798166](https://doi.org/10.1145/3798166)
5. Ehsani, R., Pathak, S., Rawal, S., Al Mujahid, A., Imran, M. M., Chatterjee, P. (2026): Where Do AI Coding Agents Fail? An Empirical Study of Failed Agentic Pull Requests in GitHub. International Conference on Mining Software Repositories. [doi.org/10.1145/3793302.3793579](https://doi.org/10.1145/3793302.3793579)
6. Oukhay, I., Begoug, M., Chouchen, M., Ouni, A. (2026): When AI Code Doesn’t Stick: An Empirical Study on Reverted Changes Introduced by AI Coding Agents. International Conference on Mining Software Repositories. [doi.org/10.1145/3793302.3793587](https://doi.org/10.1145/3793302.3793587)
7. Vijayvargiya, S., Zhou, X., Yerukola, A., Sap, M., Neubig, G. (2026): Ambig-SWE: Interactive Agents to Overcome Underspecificity in Software Engineering. International Conference on Learning Representations, DOI der arXiv-Fassung. [doi.org/10.48550/arXiv.2502.13069](https://doi.org/10.48550/arXiv.2502.13069)
8. Konstantinou, M., Tambon, F., Papadakis, M. (2026): On the risk of coding before testing: An empirical study on LLM-based test generation workflow. Vorabdruck, arXiv. [doi.org/10.48550/arXiv.2607.05139](https://doi.org/10.48550/arXiv.2607.05139)
9. Kaufman, Z., Brun, Y., Murali, A., Endres, M. (2026): Programmers Are Poor and Overconfident Judges of LLM-Generated Assertions. Vorabdruck, arXiv. [doi.org/10.48550/arXiv.2607.08885](https://doi.org/10.48550/arXiv.2607.08885)
10. Martin-Lopez, A., Tufano, R., Guglielmi, E., Sánchez, A. B., Sanz, A. L., Scalabrino, S., Oliveto, R., Segura, S., Bavota, G. (2026): More Code, Less Understanding? On the Impact of AI Assistants on Developers’ Productivity and Code Ownership. IEEE Transactions on Software Engineering. [doi.org/10.1109/TSE.2026.3679627](https://doi.org/10.1109/TSE.2026.3679627)

Originalquellen, abgerufen am 28.12.2026:

1. Anthropic, [Building effective agents](https://www.anthropic.com/engineering/building-effective-agents), 19.12.2024.
2. METR, [Measuring the Impact of Early-2025 AI on Experienced Open-Source Developer Productivity](https://metr.org/blog/2025-07-10-early-2025-ai-experienced-os-dev-study/), 10.07.2025.
3. METR, [We are Changing our Developer Productivity Experiment Design](https://metr.org/blog/2026-02-24-uplift-update/), 24.02.2026.
4. Stack Overflow Blog, [Getting ready for 2026 results](https://stackoverflow.blog/2026/09/30/getting-ready-for-2026-results-a-look-back-on-developer-survey-findings/), 30.09.2026.
5. InfoWorld zur Stack Overflow Developer Survey 2025, [AI use among software developers grows but trust remains an issue](https://infoworld.com/article/4031673/ai-use-among-software-developers-grows-but-trust-remains-an-issue-stack-overflow-survey.html), 29.07.2025.
6. IT Brief zur Stack Overflow Developer Survey 2026, [Stack Overflow survey finds developers wary of AI tools](https://itbrief.co.uk/story/stack-overflow-survey-finds-developers-wary-of-ai-tools).

[/hu_quellen]
