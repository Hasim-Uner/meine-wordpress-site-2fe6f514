# Live-Status: Weitere Leistungsseiten

## `/performance-marketing/`

**`/performance-marketing/`** (`page-performance.php`, Gutachten-Layout):
Performance Marketing für B2B in der Reihenfolge Messung → Zielseite →
Betreuung mit öffentlichen Preisen (`#betreuung`, `hu_campaign_prices()`), mit eigenem Weg für Performance-Agenturen zu White-Label. Titel,
Beschreibung und FAQ kommen aus `nexus_get_service_cluster_page_data()`,
Service-Schema aus `inc/org-schema.php`. Query-Owner für
`performance marketing b2b`. Seit 2026-10-30 mit der Messleiter
(`template-parts/tracking-ladder.php`) im Abschnitt Umfang, Landingpage-
Festpreis aus `hu_landingpage_price()` statt „nach Umfang“, und der zweite
Belegverweis führt auf `/referenzen/` (`perf_proof_references`) statt ein
zweites Mal auf die Fallstudie.

## `/landingpage-erstellen-lassen/`

**`/landingpage-erstellen-lassen/`** (`page-landingpage-erstellen-lassen.php`,
Gutachten-Layout wie `/performance-marketing/`, seit 2026-09-26): Festpreis-
Angebot Landingpage für Direktkunden. Preis aus `hu_landingpage_price()`,
unverändert. Fünf Liefergruppen: Text, WordPress-Umsetzung mit technischer
SEO-Basis, Formular mit Bestätigung, Herkunft/Conversion und Prüfung/Übergabe
mit zwei Korrekturschleifen. Einstiegsseite und verfügbare Kampagnenparameter
kommen mit der Anfrage an; die vereinbarte Seiten-Conversion wird in
vorhandenen GA4- oder Google-Ads-Konten eingerichtet. Ein vollständiges
Tracking-System, CRM, Anzeigenbetreuung und externe Dienste sind separat.
Arbeitsbeleg mit Projektgrenzen steht vor dem Lieferumfang; weitere Arbeiten,
Ablauf und Technik liegen in nativen `details`. Preis, Mitwirkung und
Kernabgrenzung bleiben sichtbar. Der Vergleich zur Website erklärt deren
Grundsystem und optionalen Text gegenüber dem Landingpage-Produkt mit Text.
FAQ und FAQPage-Schema aus `nexus_get_landingpage_faq_items()`, Service mit
Offer in `inc/org-schema.php`, Title/Description in `inc/seo-meta.php`.
CTAs auf `/kontakt/?type=project&focus=landingpage`. Route `landingpage`,
Seitenanlage über `nexus_get_provisioned_pages()`. Query-Owner für
`landingpage erstellen lassen`. Eingehende Links: Fuß (Gruppe Leistungen),
`/performance-marketing/` (Vorgehen) und `/glossar/landingpage/`
(Hauptziel des Begriffs). Die Startseite verlinkt die Seite seit 2026-10-01
aus der Preisliste (`home_offer_landingpage_detail`).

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
vereinbarte Korrekturen. Kein beschlossener Festpreis: Prüfumfang, Seiten und
Abnahme vor dem Auftrag. Eigene Website als prüfbares Arbeitsbeispiel ohne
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
