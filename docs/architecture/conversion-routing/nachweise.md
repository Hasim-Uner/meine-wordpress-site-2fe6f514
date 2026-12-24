# Conversion Routing: Referenzen und Fallstudie

Regeln und Routentabelle: [CONVERSION_ROUTING](../CONVERSION_ROUTING.md).

## Referenzübersicht: eigener Beitrag und öffentliche Arbeiten

`/referenzen/` wird als eigene WordPress-Seite mit `page-referenzen.php`
provisioniert. Die zwei kompakten Projektfälle kommen aus
`hu_reference_case_projects()` in `inc/canon/reference-canon.php`: E3 New
Energy (Weiterentwicklung und Anfrageweg) und Civaka Azad
(Informationsarchitektur, Navigation und Archive). Vorhandene Projektporträts,
Screenshots und Rollenbeschreibungen werden wiederverwendet. Weitere öffentliche
Arbeiten bleiben als kurze Links sichtbar; das eigene Journal ist als eigenes
Projekt gekennzeichnet. Keine erfundenen Kennzahlen oder alleinige Urheberschaft.

Die namentliche E3-Projektbeschreibung enthält keine Kennzahlen und keinen Link
zur anonymisierten Fallstudie. Ausgangslage, eigener Beitrag und Umfang werden
getrennt erläutert. Der Abschluss führt zur offenen Projektanfrage
(`references_request_project`); der ruhigere Agentur-Link zur White-Label-Seite
(`references_agency_collaboration`). Startseite und White-Label-Proof verlinken
mit `home_references_overview` und `whitelabel_references_overview` hierher.
Die Übersicht erhält zentrale Metadaten und einen `CollectionPage`-Knoten aus
demselben Projektkanon; CSS verwendet nur `system.css` plus `referenzen.css`.

## Ergebnisse-Hub: Arbeitsbelege für die drei Geschäftspfade

Stillgelegt seit 2026-09-25: `/ergebnisse/` leitet per 301 auf die Fallstudie,
die neue Referenzübersicht liegt unabhängig davon auf `/referenzen/`. Der folgende Stand
beschreibt `page-ergebnisse.php`, das im Repo bleibt, aber nicht mehr
ausgeliefert wird.

`/ergebnisse/` folgt seit dem Umbau vom 2026-09-14 der Reihenfolge
WordPress-Arbeiten → technische Projektgeschichte → Solar-Fall →
Übergabemuster → passender nächster Schritt. Die bestehende generierte TOC
kommt aus `inc/commercial-routing.php`; ihre Einträge folgen der DOM-Reihenfolge.
Es gibt keine zweite seitenlokale TOC und keine eigene JavaScript-Laufzeit.

- Öffentliche Projekte und deren Beitrag stammen unverändert aus
  `inc/canon/reference-canon.php`. Ergänzte Prüfhinweise erklären, worauf
  Besucher achten können; sie behaupten keine zusätzlichen Messergebnisse.
- Die technische Projektgeschichte dokumentiert die Homepage-/Freelancer-
  Zusammenführung am eigenen Projekt. Die Quellen verlinken die umgesetzte
  Revision `569055ddd28214a9ff6e511369619f5a604eff07`. Technische Regeln sind
  damit nachprüfbar; Rankings, Live-Tracking und Conversions werden nicht
  daraus abgeleitet.
- Solar-Kennzahlen stammen aus `inc/canon/e3-proof-canon.php`. Die frühere
  angenommene Abschlussquote erscheint nicht mehr als gemessener Vorher-Wert.
  CPL, Zeitraum, Anfrage- und Abschlussquote haben direkt sichtbaren Kontext.
  Die bestehende Indexierungssperre der separaten Fallstudie bleibt erhalten.
- Das Übergabemuster verwendet das eigene Projekt und ist ausdrücklich keine
  veröffentlichte Agenturreferenz. Ein kundenspezifisches Abnahmeprotokoll oder
  Tracking-Messprotokoll wird damit nicht vorgetäuscht.
- Hero-Links führen zu Belegen. Der Abschluss hat drei getrennte Aktionen:
  direkte Projektanfrage, White-Label-Aufgabe und Energy-Marktcheck. Die
  Formulare und ihre Verarbeitung bleiben bei den bestehenden Routen.
- Blocksy besitzt den Hauptbereich `#main`; das Template ergänzt nur
  `#results-content`. Die bestehenden Abschnittsanker bleiben erhalten.

Tracking-Actions bleiben bei gleicher Handlung erhalten. Neu sind
`results_hero_to_wordpress`, `results_proof_migration_scope`,
`results_proof_migration_checks` und `results_proof_request_routing`.
`results_proof_tracking_page` führt weiter zum Tracking-Angebot, steht jetzt
aber im Abschnitt `whitelabel`; es ist kein Beleg für aktives Live-Tracking.
`cta_results_next_unsure` entfällt mit dem zusätzlichen allgemeinen
Anfrage-Link. Die drei segmentierten Abschluss-Actions sowie Case-,
Referenz-, PageSpeed-, GitHub- und Angebotslinks bleiben bestehen.
Keine externe Event-Konfiguration und kein Analytics-Runtime wurde verändert.
