# Conversion Routing: Solar und Wärmepumpe

Regeln und Routentabelle: [CONVERSION_ROUTING](../CONVERSION_ROUTING.md).

## Solar-Produktanfrage (08.10.2026)

Der Marktcheck bleibt der primäre Energie-Einstieg. Der Konfigurator der
Solar-Money-Page bietet zusätzlich `/kontakt/?type=project&focus=energy`
mit `products=photovoltaik,waermepumpe,speicher` (eine beliebige nicht leere
Teilmenge). Der Server validiert die Kennungen, entfernt Duplikate und
berechnet den Preis aus dem Pricing-Kanon; Browserpreise sind keine Quelle.
Die Auswahl bleibt in Formular, beiden Mails und CRM erhalten.
Sofortkontakt führt mit `focus=sofortkontakt` auf eine thematisch vorbereitete
Kontaktanfrage. Beide Wege sind Anfragen, keine kostenpflichtige Beauftragung.

## Solar-Inhaltsrouten nach Konsolidierung (2026-10-14)

Seit der zweiten Konsolidierung (2026-12-22) gibt es zwei zentrale Rollen:
Angebot (`/solar-waermepumpen-leadgenerierung/`, mit Abschnitt `#gewerbe` für
Gewerbe-PV) und Beschaffungsentscheidung (`/solar-leads-kaufen-alternative/`,
mit `#kosten`, `#waermepumpe` und `#anbieter`). Wärmepumpe und Gewerbe-PV
behalten ihre produktspezifischen Fragen als eigene Abschnitte. Anbieterartikel führen kontextuell zum Vergleich,
zu Kosten oder zum Marktcheck, ohne zusätzliche Angebote einzuführen.

Marktcheck-Preis und Antwortzeit kommen aus dem Kanon; die Anfrage ist noch
keine Buchung. Die weitere kostenpflichtige Analyse-Stufe ist nicht Teil
dieses Funnels. Sofortkontakt bleibt ein separater Kontaktweg.

Die Redirect-Ziele der fünf entfallenen Routen stehen in
`nexus_get_consolidated_solar_redirect_map()`. Interne Links zeigen direkt auf
die endgültige Route bzw. den passenden Abschnitt. Die Query-Registry nennt
kanonische Pfade ohne Fragmente. Vorhandene CTA-Hooks und Endpunkte bleiben.
