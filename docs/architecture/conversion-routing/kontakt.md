# Conversion Routing: Kontaktformular

Regeln und Routentabelle: [CONVERSION_ROUTING](../CONVERSION_ROUTING.md).

## Produktkontext im Kontaktbriefing

Der zentrale Kontaktablauf fragt passend zum Projektfokus: Website nach
Angebot und Starttermin, Landingpage nach Angebot, Besucherquelle und Termin,
Energie-Anfragesystem nach Zielgebiet, Anfragequellen und Start, Sofortkontakt
nach Anfragequellen, CRM und Rückruf, Tracking nach Website, Messziel und
aktuellem Setup. `nexus_get_contact_project_focus_copy()` liefert dieselben
Texte; ist ein Vorhaben vorgewählt, folgt der Absenden-Button dem Fokus,
sonst heißt er „Anfrage senden“. Das native SST-Formular behält seine eigene Copy.
Endpunkt, Anfragefelder, Typ-/Fokuswerte und Tracking-Actions bleiben erhalten.

## Kontakt: sieben Vorhaben (seit 2026-11-19, Kampagnen seit 2026-12-24)

Sieben Gruppen aus `nexus_get_contact_project_focus_groups()` bestimmen
die Werte im nativen Auswahlfeld, im CRM und in den Mails. Mit JavaScript
zeigt die Kontaktseite dafür sieben kürzer beschriftete Antworten und
zwei direkte Links zu technischem SEO und zur White-Label-Anfrage.
Ein vorgewählter Fokus überspringt die Themenwahl.

`hu_contact_guided_questions()` liefert die zum Fokus passende Frage.
Eine Auswahl genügt. Frage, Antwort und optionaler Freitext bilden gemeinsam
`message`. Alternativ bleibt die reine Texteingabe möglich. Danach folgen
Start (`timeline`), Rahmen (`budget` oder `ad_budget`) und Kontakt als eigene
Schritte; ein Weg ohne passenden Rahmen überspringt die Budgetfrage. Der Website-Rechner
führt direkt zur Frage nach dem Ziel. Eine vorausgefüllte Ausgangslage aus
der Fallstudie und ein konfiguriertes Energie-Angebot behalten ihr Briefing.
Die Kurzfrage unter `/kontakt/?kurzfrage=1` nutzt `general` und `question`
in einem Schritt mit Nachricht, E-Mail und Einwilligung.

| Option | Gruppen-Schlüssel (Auswahl in der Liste) | Frühere `focus`-Werte, die sie vorauswählen |
| --- | --- | --- |
| Website oder Relaunch | `website` | `website`, `relaunch` |
| Landingpage oder Anfragestrecke | `landingpage_anfragestrecke` (neu) | `landingpage`, `anfragestrecke` |
| Tracking und Messung | `tracking` | `tracking` |
| Google Ads oder Meta betreuen lassen | `kampagnen` (neu) | `kampagnen`; kommt von `/performance-marketing/`, fragt nach dem Werbebudget statt nach dem Projektbudget. `performance` steht weiter für Ladezeit |
| Bestehende Website übernehmen, warten, weiterentwickeln | `implementation_scope` | `takeover`, `wartung`, `ongoing_scope`, `support`, `existing_client` |
| Anfragesystem Solar und Wärmepumpe | `energy` | `sofortkontakt` |
| Analyse oder etwas anderes | `analyse_sonstiges` (neu) | `followup_scope`, `conversion`, `seo`, `performance`, `website_strategy`, `audit_scope`, `question`, `cooperation` |

Ein früherer Fokus, der für `project` gilt, wird weiter gesendet (Texte,
Website-/Solar-Umfang, Mail- und CRM-Label wie bisher); die Option zeigt nur
das Gruppen-Label. Fokuswerte ohne `project` (`ongoing_scope`, `support`,
`existing_client`, `audit_scope`, `question`, `cooperation`) senden den
Gruppen-Schlüssel. `?type=` `audit`, `implementation`, `ongoing`, `general`
und `client` öffnen ohne `kurzfrage=1` weiterhin die Projektanfrage.
Die Conversion-Analyse behält ihren eigenen Einstieg. `?focus=ersteinschaetzung`
aus alten Links öffnet die Projektanfrage ohne Vorauswahl.
Der Server nimmt alle bisherigen Typen und Fokuswerte weiter an.

## Kontakt: angebotsgebundener Fokus (seit 2026-12-12)

`nexus_get_contact_offer_focus_keys()` nennt Fokuswerte, die zu genau einer
Angebotsseite gehören und nicht unter den sieben Vorhaben stehen. Einziger Wert:
`meta_ads_betreuung` (nur `type=project`). Kommt `/kontakt/` mit diesem Fokus,
steht die Option sichtbar und ausgewählt an erster Stelle der Vorhaben-Liste;
Überschrift, Briefing-Fragen und Absenden-Button („Betreuung besprechen“)
folgen dem Fokus, das allgemeine Budget entfällt, stattdessen gibt es das
optionale Feld `ad_budget` (monatliches Werbebudget). Den Marktcheck-Link zeigt
die Kontaktseite bei diesem Fokus nicht. Label, Werbebudget-Label und Fokus
setzt der Server; Mail und CRM tragen „Meta-Ads-Betreuung für PV-Betriebe“.
Ohne diesen Fokus bleibt die Kontaktseite unverändert.
