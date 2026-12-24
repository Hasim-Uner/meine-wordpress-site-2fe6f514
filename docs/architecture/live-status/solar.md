# Live-Status: Energie-Cluster

## `/solar-waermepumpen-leadgenerierung/`

**`/solar-waermepumpen-leadgenerierung/`**
(`page-solar-waermepumpen-leadgenerierung.php`, `anfragestrecke.css` unter
`.strecke-doc`): Energie-Money-Page mit kurzem Kaufpfad: Einstieg → ein
kompakter Fallbeleg → Produkt/Preis → Passung → Marktcheck → freiwillige
Vertiefung → Abschluss. Ergebnis, Zielgruppe, Systemlieferung, Eigentum und
Zusatzkosten stehen früh; der E3-Fall wird einmal mit drei Projektphasen und
Einzelfallgrenzen erklärt. `#messschrieb` bleibt als Anker im kompakten Beleg.
Marktcheck und konfigurierbares Anfragesystem bleiben die zwei Hauptprodukte;
Preis, Anrechnung und weitere Produktstrecken stammen unverändert aus dem
Pricing-Kanon. `#einstieg` enthält den Konfigurator und eine Sofortkontakt-
Brücke zur separaten Kontaktstrecke. Aufbauanfragen verwenden
`type=project&focus=energy` mit Produktkennungen; der Server validiert und
berechnet den Scope. Auswahl und kalkulierter Preis bleiben in Formular,
beiden Mails und CRM erhalten; URL-/Browserpreise werden ignoriert.
`#anteil` und `#passung` bleiben beim Passungsabschnitt.
Systemmechanismus (`#strecke`), Modellrechnung (`#rechnung`), technische
Fragen und Cluster-Verweise liegen in nativen `details` unter `#vertiefung`.
Rechnerwerte sind Annahmen, keine Prognose; das Modell zählt Änderungen und
vergleicht Auftragskosten einschließlich anteiligem Aufbau und Hosting.
Der Handler in `solar-streckenmodul.js` öffnet bei direkten Hash-Aufrufen,
Hash-Wechseln und lokalen Ankerlinks die zugehörigen Details vor dem Sprung.
Einwilligungsgrenzen, Setup und CRM-Rücksignale bleiben im Detailtext erklärt.
CTA-Hooks, SEO-Title, Canonical und Query Ownership bleiben erhalten.
Marktcheck am Mount `#sol-quiz-mount`: vom Server gerendert, Ablauf in
`fahrplan.js` und `fahrplan-marktcheck.js`; vier Fit-Fragen plus Betrieb und
Kontaktdaten in `HU_MARKETCHECK_VISIBLE_STEPS` Schritten senden an
`audit-request`. Wer Anfragen nur weiterverkauft, bekommt vor dem Weitergehen
den Hinweis auf den Kostenvergleich. Ohne JavaScript verweist der Mount auf
`/kontakt/`. Freemail-Adressen bleiben
zulässig und werden im CRM markiert. Auf der Money Page stehen keine eigenen
Analyse- oder Sofortkontakt-Formulare. Der Kopf bleibt im Modus `fokus`;
`solar-events.js` zählt die vorhandenen CTA-/Formularereignisse über anonyme
UTC-Tageszähler (`nexus/v1/solar-events`, Details in `PRIVACY.md`).
Seit 06.12.2026 (Code, Live-Abnahme offen) zählt `contact-events.js` über
denselben Endpunkt die Schritte des Kontaktformulars je Formularvariante.

## Energie-Cluster

**Energie-Cluster** (`.hu-intercept`, Pfade in
`hu_get_solar_seo_subpage_paths()`): `/solar-leads-kaufen-alternative/`.
Elf frühere Inhalte sind auf diesen Ratgeber und die Hauptseite
konzentriert (Entscheidungen 2026-10-14 und 2026-12-22). Primärziel ist
der Marktcheck; Byline, Breadcrumb- und Service-Schema über Helper in
`inc/seo-meta.php`.

## Solar-Konsolidierung 2026-10-14 (Repository)

Fünf eigenständige Inhaltsrouten entfallen. Ihre Inhalte, Query-Owner und
weiterführenden Links liegen auf drei bestehenden Zielseiten:

| Alte Route | Permanente Zielroute |
|---|---|
| `/kunden-gewinnen-solarteure/` | `/solar-waermepumpen-leadgenerierung/` |
| `/lead-funnel-solar/` | `/solar-waermepumpen-leadgenerierung/#strecke` |
| `/eigene-leadgenerierung-vs-portale/` | `/solar-leads-kaufen-alternative/#vergleich` |
| `/cost-per-lead-photovoltaik/` | `/solar-leads-kosten-studie/#cpo` (seit 2026-12-22 direkt `/solar-leads-kaufen-alternative/#kosten`) |
| `/qualifizierte-pv-anfragen/` | `/solar-leads-kaufen-alternative/#qualitaet` |

`nexus_get_consolidated_solar_redirect_map()` ist die Routingquelle. Der
Redirect greift vor `redirect_canonical`, auch bei alten Templates und
`?page_id=`. Kampagnenparameter bleiben erhalten; WordPress-Routingparameter
werden entfernt. Die Quellseiten werden nicht mehr provisioniert, ihre
Templates sind entfernt und ihre Slugs aus der Sitemap ausgeschlossen.
Die Zielseiten behalten Self-Canonicals und Indexierbarkeit.

Die Hauptseite übernimmt den Aufbau und die Anfragearchitektur in nativen
Vertiefungen. Der Kaufvergleich führt durch Modellwahl, Eigentum, Qualität,
Kosten und Beleggrenzen. Der Kostenbeitrag nutzt den vorhandenen lokalen
CPO-Rechner mit leeren Eingaben; Anbieterpreise und Branchenquoten werden
nicht vorgegeben. Sichtbare FAQ und FAQ-Schema teilen ihre Texte.

Wärmepumpen und Gewerbe-PV behalten eigene Fragen und Beleggrenzen.
Aroundhome, Checkfox, Wattfox, DAA und Leadfluss bleiben erhalten. Eine
gezielte Migration repariert bekannte interne Markdown-Links und den
veralteten Case-Absatz, ohne vollständige Editor-Artikel neu zu seeden.
Die Seed-Version bleibt unverändert. Der Blog stellt WordPress, Tracking
und Conversion vor das Energie-Dossier; die Chronik bleibt chronologisch.

Live-Verifikation und CI gehören zur Abnahme dieses Änderungspakets; dieser
Abschnitt beschreibt bis dahin den Repository-Stand.

## Solar-Konsolidierung 2026-12-22 (Repository)

Entscheidung Haşim vom 22.12.2026: von zwölf Solarseiten bleiben sechs.
Grundlage: Search Console 19.09.–19.12.2026 und OpenSEO-Backlinks vom
22.12.2026. Die sechs gebündelten Routen hatten zusammen 4 Klicks.

| Alte Route | Permanente Zielroute |
|---|---|
| `/b2b-solar-leads/` | `/solar-waermepumpen-leadgenerierung/#gewerbe` |
| `/solar-leads-kosten-studie/` | `/solar-leads-kaufen-alternative/#kosten` |
| `/waermepumpen-leads/` | `/solar-leads-kaufen-alternative/#waermepumpe` |
| `/wattfox-solar-leads-einordnung/` | `/solar-leads-kaufen-alternative/#anbieter` |
| `/daa-photovoltaik-leads-einordnung/` | `/solar-leads-kaufen-alternative/#anbieter` |
| `/leadfluss-pv-leads-einordnung/` | `/solar-leads-kaufen-alternative/#anbieter` |

Bleiben: Hauptseite, Ratgeber `/solar-leads-kaufen-alternative/`,
`/checkfox-solar-waermepumpe-einordnung/`, `/aroundhome-solar-einordnung/`
(einzige redaktionelle Fremdlinks der Domain, URL unverändert),
`/meta-ads-solar-betreuung/` und die Fallstudie.

Die Routingquelle bleibt `nexus_get_consolidated_solar_redirect_map()`; die
Oktober-Ziele zeigen direkt aufs Endziel. Die drei Seiten werden nicht mehr
provisioniert, ihre Templates sind entfernt. Die drei Anbieterbeiträge werden
nicht mehr geseedet und einmalig auf Entwurf gesetzt
(`hu_maybe_retire_solar_provider_posts()`); nichts wird gelöscht. Alle sechs
Slugs stehen in `hu_get_noindex_follow_slugs()` und damit außerhalb der Sitemap.

Search-Console-Ausgangswert 11.01.2027: Gesamtwerte der Website verschieben
sich kaum. Seitenvergleiche gelten nur für die sechs verbleibenden Seiten;
Ausgangswert auf Website-Ebene sichern.
