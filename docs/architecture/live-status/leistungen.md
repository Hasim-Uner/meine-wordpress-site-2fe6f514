# Live-Status: Weitere Leistungsseiten

## `/performance-marketing/`

**`/performance-marketing/`** (`page-performance.php`, Repo-Stand 2027-01-01):
Google Ads Betreuung zum festen Monatspreis, auf Wunsch mit Meta. Bausteine aus
`landingpage-offer.css`, Delta in `performance.css`. Reihenfolge: Kopf mit
Konto-Ansicht (erfundenes Beispiel), `#diagnose`, `#beleg` (PV-Fall aus
`hu_e3_canon()`), `#betreuung` (Umfang, Preis), `#start` (Startkosten),
`#ablauf` (90 Tage), `#vergleich`, `#fragen`, `#anfrage`. Ohne Türregister im Fuß. Preise aus
`hu_campaign_prices()`, Summen der Startkosten ebenfalls daraus.
Titel, Beschreibung und FAQ kommen aus `nexus_get_service_cluster_page_data()`,
Service-Schema aus `inc/org-schema.php`. Query-Owner für `google ads freelancer`,
`google ads betreuung`, `google ads experte`, `sea freelancer`,
`performance marketing freelancer` und `performance marketing b2b`.

CTAs: `cta_perf_hero_project`, `cta_perf_scope_project` (neu, Preiskarte) und
`cta_perf_close_project`. Neu sind auch `perf_hero_to_scope`, `perf_hero_to_start` und `faq_perf_open`.
Mit dem alten Aufbau entfallen `perf_hero_to_order`, `perf_hero_to_proof`,
`perf_hero_whitelabel` und die Messleiter samt `ladder_to_*` auf dieser Seite;
die Anker `#reihenfolge`, `#umfang` und `#agenturen` gibt es nicht mehr.

## `/online-marketing-freelancer/`

**`/online-marketing-freelancer/`** (`page-online-marketing-freelancer.php`,
Gutachten-Layout, Repo-Stand 2026-12-29): laufende Betreuung von Website,
Werbung und Messung mit festem Monatsumfang. Preise aus `hu_care_role_price()`,
Laufzeit aus `hu_care_role_term_months()`. Weitere Entwicklung liest die 8-Stunden-Stufe über
`hu_care_role_development_price()`.

Reihenfolge: Kopf mit Monatsplan, `#anlass`, `#umfang` (Liefergruppen, Preis,
Varianten), `#grenzen`, `#vergleich`, `#start`, `#beleg` (PV-Fall aus
`hu_e3_canon()`, Quellcode und PageSpeed), `#fragen`, `#anfrage`. Kein eigenes
Formular; alle CTAs führen auf `/kontakt/?type=project&focus=kampagnen`. FAQ und
FAQPage-Schema aus `nexus_get_online_marketing_freelancer_faq_items()`, Service
mit zwei Offers in `inc/org-schema.php`. Seitenanlage über
`nexus_get_provisioned_pages()`. Query-Owner für `online marketing freelancer`,
`marketing freelancer` und `freelancer online marketing`. Eingehende Links:
`/performance-marketing/#vergleich` (`perf_to_omf`) und Fuß; Seiten mit dem
bisherigen Fuß zeigen den Link erst nach ihrem Stichtag.

## `/landingpage-erstellen-lassen/`

**`/landingpage-erstellen-lassen/`** (`page-landingpage-erstellen-lassen.php`,
Gutachten-Layout auf `system.css`, Neufassung 2026-12-25): Festpreis-Angebot
Landingpage für Direktkunden. Preis aus `hu_landingpage_price()`, Lieferzeit
aus `hu_landingpage_delivery()`: zehn Werktage bis zur Testanfrage, sobald
Angaben, Bilder und Zugangsdaten vollständig sind. Die Zusage gilt nur für die
Landingpage, nicht für die größeren Ausbaustufen.

Reihenfolge: Kopf mit Musterseite, `#beispiel` (vier Reiter mit einem fiktiven,
so gekennzeichneten Küchenstudio; ohne JavaScript stehen alle Felder
untereinander), `#anlass`, `#umfang` (fünf Liefergruppen, Preis, Grenzen),
`#abnahme` (Protokoll), `#beleg` (PV-Fall aus `hu_e3_canon()`), `#ablauf`,
`#stufen` (Landingpage, Anfragestrecke, mit CRM), `#fragen`, `#anfrage`.

Primärer CTA ist seit der Neufassung das Formular auf der Seite (`#anfrage`,
Fahrplan-System, ein Schritt). Es sendet an `nexus/v1/contact-request` mit
`request_type=project` und `focus=landingpage`; der Besucherweg steht als
eigene Zeile in der Nachricht. FAQ und FAQPage-Schema aus
`nexus_get_landingpage_faq_items()`, Service mit Offer in
`inc/org-schema.php`, Title/Description in `inc/seo-meta.php`. Route
`landingpage`, Seitenanlage über `nexus_get_provisioned_pages()`. Query-Owner
für `landingpage erstellen lassen`. Eingehende Links: Fuß (Gruppe Leistungen),
`/performance-marketing/` (Vorgehen), `/glossar/landingpage/` und die Preisliste
der Startseite (`home_offer_landingpage_detail`).

## `/conversion-optimierung/`

**`/conversion-optimierung/`** (`page-conversion-optimierung.php`,
Gutachten-Layout wie `/landingpage-erstellen-lassen/`, seit 2026-09-30):
Conversion-Optimierung für B2B-Websites mit wenig Traffic, Einstieg ist die
Anfragesystem-Analyse (`hu_analysis_price()`, Dauer aus
`hu_diagnose_canon()['primary_days']`), danach Umsetzung zu Festpreisen aus
dem Kanon. Verdichtet in Kopf und sechs Abschnitte (Anlass, Strecke, Analyse,
Danach, Beleg, Fragen) plus Abschluss: Im Hero beginnt `.aufriss` mit dem
Symptom („Besucher kommen. Anfragen kaum. Oder die falschen.“) neben dem
CTA und einer anonymisierten Kanon-Belegtafel (`.tafel`,
`cro_offer_hero_to_beleg` → `#beleg` mit Einzelfall-Einordnung); die
Überschrift in `#anlass` doppelt den Hero-Satz nicht. Die Kernaussage „Drei
von sechs Stationen liegen hinter dem Formular“ trägt Abschnitt 2 als
2×3-Pipeline-Raster (geordnete Liste, sechs native Outline-SVGs unter
`blocksy-child/assets/icons/station-*.svg`, 2-px-Formularkante, mobil
einspaltig), gefolgt vom HBR-Studienbefund `7×` als dunkler `.tafel` mit
`<blockquote>` und `<figcaption>`; „Warum kein A/B-Test“ ist Marginalie in
Abschnitt 3, die Vorqualifizierung nur Station 05 und eine Preiszeile. Beleg
ist allein der PV-Fall (kein Firmenname, keine Region), die Referenzliste
entfällt. Layout aus `system.css` plus Delta
`assets/css/conversion-optimierung.css`. Seit 2026-10-30 trägt die H1 den
Query-Begriff, der Beleg folgt den Stationen der Strecke (nur Stationen mit
Kanon-Aussage: Landingpages, Vorqualifizierung, 95 % CRM-Erfassung mit
Rücksignal, 15 % Abschlussquote) statt eines Portalvergleichs. FAQ (fünf Fragen,
Kosten und „kein Conversion-Problem“) und FAQPage-Schema aus
`nexus_get_conversion_faq_items()`, Service mit Offer (Betrag, netto in der
Beschreibung) in `inc/org-schema.php`, Title/Description in `inc/seo-meta.php`.
CTAs auf `/kontakt/?type=analysis&focus=conversion`, alle Tracking-Werte mit
Präfix `cro_offer_`, kein Marktcheck-CTA. Der Fuß zeigt auf dieser Seite kein
Türregister (`hu_footer_register_suppressed_templates()`). Route `conversion`,
Seitenanlage über `nexus_get_provisioned_pages()`. Query-Owner für
`conversion optimierung b2b`, `conversion optimierung`,
`conversion rate optimierung` und `wordpress conversion optimieren`.
Der Fallbeleg benennt die Gesamtanfragen, den getrennten Bezug der
CRM-Abschlussquote und den ab Projektmonat drei erreichten Kampagnenwert.
Er ist kein isolierter Wirkungsnachweis für CRO. Neben der Herleitung bleibt
eine Analyseanfrage im gewählten Produktkontext (`cro_offer_proof_analysis`),
mit Kanonpreis und Anrechnungshinweis.
Eingehende Links: Fuß (Gruppe Leistungen, `cta_footer_nav_conversion`),
`/landingpage-erstellen-lassen/` (Anlass 04), `/ga4-tracking-setup/`
(Abschnitt Probleme), Artikel `/website-relaunch/` und die Glossarbegriffe
`conversion`, `conversion-rate`, `formularabbruch`, `lead-qualifizierung`
(Hauptziel „Passende Leistung“). Die Startseite verlinkt die Seite seit
2026-10-01 aus der Preisliste (`home_offer_analysis_detail`). `assets/css/cro.css` (Scope
`.cro-page`) lädt nur noch auf der stillgelegten Route
`/conversion-rate-optimization/` und bleibt unberührt.
`/conversion-rate-optimization/` liefert weiter 410. Die Backlink-Prüfung
für 301 statt 410 konnte nicht abgeschlossen werden (DataForSEO ohne
Guthaben, Bing-Linkdaten nicht angebunden, im Repo nur Domain-Summary:
31 Backlinks, 25 verweisende Domains); Entscheidung offen.

## `/wordpress-wartung/`

**`/wordpress-wartung/`** (`page-wordpress-wartung.php`, ab 2026-10-24,
Branch `feat/wordpress-wartung-money-page`): nationale Money Page für den
Wartungs-Intent auf `system.css` plus `wordpress-wartung.css`. Preise und
Zusagen aus `canon/pricing-canon.php` (`HU_MAINTENANCE_*`), Antwortzeit aus
`hu_response_promise()`, Fragen aus `inc/wordpress-wartung.php` (zugleich
FAQPage-Quelle). Anfrage-CTAs → `/kontakt/?type=project&focus=wartung`.
Der Einstieg zeigt den Anfrageweg als umschaltbares Beispiel, gefolgt von
Preisen für Website und WooCommerce, Vertragspunkten (`#vertrag`, aus
`hu_maintenance_contract_terms()`), Ablauf und privatem Monatsbericht.
Den letzten Status des wöchentlichen Tests für hasimuener.de lädt die
Seite über die öffentliche Status-API und verlinkt `/anfrage-monitor/`.
Ortsbezogene Wartungs-Queries bleiben auf
`/wordpress-agentur-hannover/`; `/wordpress-wartung-hannover/` bleibt 410.

## `/meta-ads-solar-betreuung/`

**`/meta-ads-solar-betreuung/`** (`page-meta-ads-solar-betreuung.php`, Repo-Stand
2026-12-12, noch nicht live): Leistungsseite „Meta-Ads-Betreuung für
PV-Betriebe“ auf `system.css` plus `meta-ads-solar.css` und
`meta-ads-solar.js` (Kapitelmarke, Zähler und Druck des Übergabeprotokolls;
ohne Speicherung, ohne Netzwerk). Daten aus `inc/meta-ads-solar.php`,
Fallzahlen aus `hu_e3_canon()`/`hu_e3_metric()`. Seite wird beim Deploy über
`hu_get_provisioned_pages()` angelegt; Route `meta_ads_solar`, Service-Schema
ohne Angebot, Title/Description aus `seo-meta.php`, Query-Owner für
`meta ads photovoltaik betreuung`. Kopf in Modus `voll` mit Tür „Projekt
anfragen“, Footer-Register unterdrückt. Eingänge von
`/performance-marketing/` (`perf_proof_meta_ads_solar`) und aus dem
Fußverzeichnis (`cta_footer_nav_meta_ads_solar`). Kontakt:
`focus=meta_ads_betreuung` (siehe CONVERSION_ROUTING).

## `/technisches-seo-wordpress/` — Paket 4, veröffentlicht

Eigene hardcodierte Leistungsseite für technischen SEO-Befund und separat
vereinbarte Korrekturen. Befund zum Festpreis (`hu_seo_finding_price()`),
KI-Suche ohne Aufpreis enthalten (`#ki-suche`); Prüfumfang, Seiten und Abnahme vor dem Auftrag. Eigene Website als prüfbares Arbeitsbeispiel ohne
Rankingbehauptung, drei alternative Angebote nach Anlass und eigener Abschluss.
Service-Schema ohne erfundenen Offer-Preis, zentrale Metadaten, automatische
Seiten-Provisionierung und `system.css` plus `technisches-seo.css`. Keine
neuen Seitenskripte oder Messung. Keine FAQ-Daten aus unsichtbarem Editor-Cache.

Startseite und Footer verlinken die Leistung. Der Fachartikel
`/technisches-seo-performance-fundament/` behält seine informative Rolle und
verlinkt den konkreten Umfang; direkte Projekt-CTAs tragen den bestehenden
SEO-Fokus. Kostenantwort in sichtbarem FAQ und Schema stimmen überein.
Andere Artikel-/Spezialpfade und retired SEO-Routen bleiben erhalten.
Kontakt über `type=project&focus=seo`, mit passendem Briefing bis ins CRM und
beide Mails. Keine Editor-Migration und keine Live-Testanfrage.

Scope, aktuelle Primärquellen, öffentlicher Beleg und Wirkungshypothese:
`docs/decisions/technical-seo-offer.md`. Keine gemessene Conversion-Wirkung und
kein Zielkunden-Nutzertest. Normale URL, Metadaten, Fachlink und
Anfrage-Vorauswahl wurden am 2026-10-22 öffentlich geprüft; die Seite wurde
durch die bestehende Provisionierung angelegt.

## `/wordpress-website-uebernehmen/` — Paket 3, veröffentlicht

Neue hardcodierte Angebotsseite für bestehende WordPress-Websites. Der
Übernahme-Check liest Preis und Anrechnung aus dem vorhandenen Angebotsvertrag;
Monatskontingente bleiben unverändert. Sichtbar: Anlass, E3-Arbeitsbeleg mit
Projektgrenze, Prüfbereiche, schriftlicher Befund, Weiterentwicklung,
Voraussetzungen und unverbindliche Anfrage. Kein Wartungsnotdienst und keine
garantierten Reaktionszeiten. Die Antwortfrist aus dem Kanon gilt nur für die
Anfrage. Kein fester Fertigstellungstermin für den Befund behauptet.

Automatische Seiten-Provisionierung, zentraler Title/Description-Override und
Service-Schema mit einem Offer ausschließlich für den Check. Keine FAQ-Ausgabe
aus unsichtbaren Editor-Caches. Layout: `system.css` plus
`wordpress-uebernahme.css`, ohne Legacy-Provider oder neue Seitenskripte.
Startseite und Footer verlinken den Einstieg; die vier Hauptmenüpunkte bleiben.
Der eigene Abschluss ersetzt auf dieser Seite das Footer-Türregister.

Kontakt über `type=project&focus=takeover`, mit passendem PHP-/JS-Briefing.
Der Fokus wird über den vorhandenen REST-Endpunkt in CRM und Mails übernommen.
Bestehendes `implementation_scope` bleibt kompatibel. Keine Live-Testanfrage.
CI und Browser-Abnahme vor Veröffentlichung sind erfolgreich. Die normale URL
inklusive Header/Footer und Anfrage-Vorauswahl wurde am 2026-10-22 öffentlich
geprüft. Kein Editor-Inhalt musste migriert werden.

Wirkungshypothese: Der eigene Anlass und der sichtbare Check-Umfang erleichtern
passende Übernahmeanfragen. Nach Veröffentlichung angenommene Anfragen mit Fokus
`takeover` und ihre Passung prüfen; Klicks allein belegen keinen Geschäftserfolg.
Keine Conversion-Steigerung gemessen und kein Nutzertest mit Zielkunden erfolgt.
