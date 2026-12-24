# Conversion Routing Architecture

Status: Code-Vertrag, aktualisiert 2026-10-19.
Live-Abnahme und Prüfgrenzen: `docs/architecture/LIVE_STATUS.md`.

This document separates **SEO ownership** from **conversion routing**. It exists to prevent a recurring failure mode: sending every page to the same funnel or moving a ranking query owner merely because another page has the preferred CTA.

## Core rule

**Search intent -> owning page -> next best action.**

Not:

**Search intent -> whichever landing page is currently the main sales focus.**

A page can remain the canonical SEO destination for its query while its CTA routes to a different next step.

## Offer navigation

`hu_offer_header()` in `inc/funnel-doors.php` defines the sections and enquiry
destination for each participating offer. Both header menus use the same anchors.
The header follows the service's contact focus, including analysis for CRO and
the local form at `#anfrage` for Server-Side Tracking. The website calculator
synchronizes both header links with the selected scope. The homepage, editorial
pages, dedicated Solar and White-Label headers and footer keep their own routing.

## Commercial routes

| Route | Primary audience / intent | Page role | Primary CTA | Secondary CTA / bridge |
| --- | --- | --- | --- | --- |
| `/` | Brand and direct WordPress/Freelancer intent | Homepage and direct WordPress money page | `Projekt anfragen` in header and hero; offer-specific project requests in price rows. With the Ersteinschätzung experiment on, case, the assessment card after offers and page close keep it as fallback; card and close use a URL field that prefills `/kontakt/?focus=ersteinschaetzung&url=…` | Scope/prices, proof / White-Label / Solar / tracking specialist |
| `/wordpress-freelancer-hannover/` | Retired direct-client route | 301 to `/`; excluded from sitemap | Homepage takes over content and query ownership | Legacy content anchors remain on `/` |
| `/whitelabel-retainer/` | Agencies seeking delivery capacity | Agency money page | White-Label request form (`?case=aufgabe` / `?case=angebotsphase` / `?case=vormerken`) or scoped first project | 30-minute call / proof |
| `/solar-waermepumpen-leadgenerierung/` | Solar, heat-pump and storage businesses | Energy vertical money page | Free Marktcheck for cold intent (since 2026-10-22); configurator for the enquiry system from 9.900 € | Sofortkontakt routes to the separate contact path; Solar proof / case study |
| `/server-side-tracking-b2b/` | Server-Side Tracking commercial intent | Specialist tracking money page (route `tracking_b2b`); linked as „Server-Side Tracking“, never as plain „Tracking“ | Tracking project request / scope clarification | White-Label bridge for agencies |
| `/webdesign-hannover/` | Unternehmen in der Region Hannover | Gestaltung und Relaunch | `/kontakt/?type=project&focus=website` | Umfangsrechner auf dem Website-Angebot |
| `/woocommerce-agentur-hannover/` | Händler in der Region Hannover | WooCommerce | Shop-Projekt anfragen → `/kontakt/?type=project&focus=woocommerce` (Projektanfrage, Vorhaben Website vorgewählt, sendet `woocommerce` an Mail und CRM; seit 23.12.2026) | Übernahme-Check |
| `/ga4-tracking-setup/` | Tracking purchase intent: GA4/GTM setup, consent, ads conversions | Tracking offer page; target of the header item „Tracking“ and the footer way (route `tracking_setup`) | `Tracking-Projekt anfragen` → `/kontakt/?type=project&focus=tracking` | Tracking specialist / project evidence |
| `/performance-marketing/` | B2B companies running Google Ads or Meta | Paid-demand money page (measurement → landing page → budget) | `Ausgangslage prüfen lassen` → `/kontakt/?type=project&focus=kampagnen` | Tracking setup, landing page offer (`/landingpage-erstellen-lassen/`, `perf_to_landingpage_offer`; the former `perf_to_landingpages` → `/#angebot-funnel` is retired), case study; performance agencies → White-Label task (`?type=whitelabel&case=aufgabe`) |
| `/landingpage-erstellen-lassen/` | Direct clients who need one page for one offer (`landingpage erstellen lassen`) | Fixed-price product page (route `landingpage`, since 2026-09-26) | `Landingpage anfragen` → `/kontakt/?type=project&focus=landingpage` (`cta_lp_offer_hero_project`, `cta_lp_offer_scope_project`, `cta_lp_offer_close_project`) | Full tracking setup and website offer as separate products, early case evidence; agencies → White-Label (`lp_offer_hero_whitelabel`) |
| `/conversion-optimierung/` | B2B websites with visitors but too few matching inquiries (`conversion optimierung b2b`) | Written finding of the inquiry path (Anfragesystem-Analyse), then fixed-price implementation (route `conversion`, since 2026-09-30) | `Analyse anfragen` → `/kontakt/?type=analysis&focus=conversion` (`cro_offer_cta_hero_analysis`, `cro_offer_cta_analysis_scope`, `cro_offer_cta_close_analysis`) | Landingpage and tracking setup as price rows (`cro_offer_to_landingpage`, `cro_offer_to_tracking`), case study (`cro_offer_proof_case`) and hero proof jump (`cro_offer_hero_to_beleg`); no footer door register on this page; no Marktcheck CTA. New direct-contact links in the close: `cro_offer_close_mail`, `cro_offer_close_tel`. Since 2026-10-01 the former `cro_offer_hero_whitelabel`, `cro_offer_to_website` and `cro_offer_reference_open` are retired (hero meta boxes, website row and reference list are gone) |
| `/wordpress-website-erstellen-lassen/` | Direktkunden, WordPress-Website erstellen lassen | Die Anfrage-Website: Produkt, Umfangsrechner, Festpreis und Bauzeit | `/kontakt/?type=project&focus=website&seiten=N&art=neubau\|relaunch` plus `tracking=1` bei Auswahl; Positionen hero/angebot/beleg/leiste/abschluss | Vergleich, Belege und Bauzeit; Kontextlink von der lokalen Agenturseite |
| `/wordpress-agentur-hannover/` | Local `wordpress agentur hannover` search intent | Local SEO acquisition + decision hub: Agenturmodell vs. direkte Verantwortung | Project request without preset focus (`hu_get_navigation_project_request_url()`, since 2026-09-26) | Context owners: Website, Conversion Tracking, Conversion-Optimierung; proof: public references `/#referenzen` and case study |
| `/technisches-seo-wordpress/` | Bestehende WordPress-Website mit technischem SEO-Problem | Befund, separat vereinbarte Korrektur und dokumentierte Abnahme | `SEO-Projekt anfragen` → `/kontakt/?type=project&focus=seo` | Fachartikel, eigenes prüfbares Arbeitsbeispiel, alternative Angebote nach Anlass |
| `/wordpress-wartung/` | Unternehmen mit bestehender WordPress-Website, die laufende Wartung suchen | WordPress-Wartung mit Anfrage-Test: Monatspreise für Website und WooCommerce, Ausfall-Reaktion werktags, Übernahme-Check angerechnet | `Wartung anfragen` → `/kontakt/?type=project&focus=wartung`; Positionen hero/price/close | Interaktiver Anfrage-Test im Hero, Status des wöchentlichen Monitors für hasimuener.de, Link zu `/anfrage-monitor/` (noindex), Beispiel eines privaten Monatsberichts und Ratgeber zu Wartungskosten |
| `/meta-ads-solar-betreuung/` | PV-Betriebe mit eigenem Vertrieb und laufenden Meta-Kampagnen, die die Betreuung übergeben wollen (route `meta_ads_solar`, seit 2026-12-12) | Laufende Betreuung von Facebook- und Instagram-Kampagnen mit monatlicher Entscheidung zusammen mit dem Vertrieb; kein öffentlicher Preis | `Betreuung besprechen` → `/kontakt/?type=project&focus=meta_ads_betreuung` (`cta_meta_solar_hero_request`, `cta_meta_solar_handover_request`, `cta_meta_solar_close_request`); Leser einer Akquise-Mail dürfen direkt auf die Mail antworten | Beispielbericht (`meta_solar_hero_to_report`), PV-Referenzfall (`meta_solar_hero_case`, `meta_solar_case_link`), Werdegang (`meta_solar_work_about`), Mail/Telefon im Abschluss (`meta_solar_close_mail`, `meta_solar_close_phone`); Druck des Übergabeprotokolls (`meta_solar_handover_print`). Bewusste Energie-Ausnahme: kein Marktcheck-Weg, weil der Leser schon Kampagnen fährt und keine Marktdiagnose sucht. Eingänge aus dem Angebotsabschnitt der PV-Fallstudie (`case_to_meta_ads_solar`), von `/performance-marketing/` (`perf_proof_meta_ads_solar`) und aus dem Fußverzeichnis (`cta_footer_nav_meta_ads_solar`). Kein Eintrag im Hauptmenü oder im Türregister |
| `/wordpress-website-uebernehmen/` | Unternehmen mit bestehender WordPress-Website | Übernahme-Check, danach abgegrenzte Weiterentwicklung | `Übernahme-Check anfragen` → `/kontakt/?type=project&focus=takeover` | E3-Projektbeleg, Website-/Relaunch-Angebot und leiser Agenturweg |
| `/referenzen/` | WordPress-Referenzen und Projektbelege | Kompakte Projektfälle aus dem Referenzkanon, ohne vertrauliche Kennzahlen | Allgemeine Projektanfrage; Agentur-Zweitweg | Neue eigenständige Übersicht; bestehende Ergebnisse-Redirects bleiben erhalten |
| `/ergebnisse/` | Retired proof hub (since 2026-09-25) | 301 to `/case-study-solar-leadgenerierung/`; excluded from sitemap and `llms.txt` | none | Menu item „Referenzen“ → `/referenzen/`; route `results` → case study |
| `/case-study-solar-leadgenerierung/` | Proof for all routes (homepage, menu, tracking, agency, Anfragestrecke offer); since 2026-10-23 a competence case with the scroll-driven Messgerät | Evidence page | `Projekt anfragen` in header door (`projekt`), hero (`case_hero_to_step1` → `#schritt1`) and sticky bar (`cta_sticky_case_study_project`). Schritt 1 asks the case form's own question; each answer links to `/kontakt/?type=project&focus=anfragestrecke&ausgangslage=…` (`case_step1_zu_wenige`, `case_step1_falsche`, `case_step1_herkunft`), and `/kontakt/` prefills the message with the answer (`hu_contact_situation_options()`). Without preselection: `cta_case_study_to_project` | Offer rows with fixed prices (`#angebot`); since 2026-11-19 the meter carries two ways: primary „Solar- oder Wärmepumpenbetrieb? Zum kostenlosen Marktcheck →“ (`case_meter_to_marktcheck` → `/solar-waermepumpen-leadgenerierung/#marktcheck`), secondary „Anfragestrecke für andere Branchen ab … →“ (`case_meter_to_offer` → `#angebot`); Solar/Wärmepumpe: quiet Marktcheck link (`cta_case_study_to_diagnostic_request`); methodology links (`cta_case_study_deeper_link`) |

Auf `/wordpress-agentur-hannover/#woocommerce` führt der Bestandscheck zu
`/kontakt/?type=project&focus=implementation_scope`. Der Abschnitt und sein
Schema beschreiben die Optimierung bestehender Shops. Neubau und Relaunch
führen über `agentur_to_woocommerce_new` zu `/woocommerce-agentur-hannover/#neubau`.
Die allgemeinen Projektanfragen behalten ihren offenen Fokus.

Auf `/webdesign-hannover/#ablauf` verweist `webdesign_to_agentur_local` für
die technische Umsetzung auf `/wordpress-agentur-hannover/`.

Die Startseite verlinkt aus der FAQ „Arbeiten Sie nur mit Unternehmen aus Hannover?“
auf `/wordpress-agentur-hannover/`. Die Referenzübersicht verweist bei der
Projektklärung vor Ort auf `/wordpress-agentur-hannover/#hannover`. Im Hero der Hannover-Seite
führt der sekundäre Website-Link direkt zum vorhandenen Konfigurator unter
`/wordpress-website-erstellen-lassen/#angebot`.

## Glossar: erst erklären, dann Projektbezug

`/glossar/` führt über alphabetische Begriffe auf vorhandene Detail- oder
Themenseiten. Die allgemeine Projektanfrage steht am Abschluss
(`cta_glossary_hub_project`, Kategorie `lead_gen`). Auf den Detailseiten
bleibt `cta_glossary_term_project` mit Kategorie `project` am Abschluss;
`cta_glossary_hero_project` entfällt zusammen mit dem früheren Hero-CTA.
Beide verbleibenden Links nutzen die kanonische Route `project_request`.
Verwandte Begriffe führen auf aktuell verfügbare Ziele; fehlende Detailseiten
werden ausgelassen. Allgemeine Performance-Begriffe verweisen auf passende
WordPress-Leistungen. Solar-Themeneinträge behalten ihre fachlichen Ziele.

## GA4: direkte Tracking-Anfrage

GA4 verwendet für Hero, Angebot und Abschluss dieselbe direkte Projektanfrage
mit dem Fokus `tracking` (Action `cta_tracking_project`, je Abschnitt über
`data-track-section` unterscheidbar). Der zentrale Kontaktablauf übernimmt die
Vorauswahl. Die früheren Actions `cta_cluster_audit`,
`cta_cluster_proof_audit` und `cta_cluster_footer_audit` stehen nicht mehr im
Template.

## Tracking: ein Grundprodukt, Erweiterungen nach Bedarf

Seit 2026-09-26 (`docs/decisions/tracking-preisleiter.md`): Name, Umfang,
Preis und Lieferzeit der technischen Umfänge stehen einmal in
`hu_tracking_product_ladder()` (`inc/canon/pricing-canon.php`). Die vier
Kanon-Einträge bleiben als Preis- und Umfangsquelle erhalten. Die
Darstellung vom 2026-10-09 verkauft auf der allgemeinen Tracking-Seite ein
Grundprodukt mit fünf Lieferbausteinen: Messplan, GTM/GA4, Consent-Anbindung,
Google Ads mit bis zu drei Haupt-Conversions sowie Abnahme und Übergabe.
Server-Side, Meta CAPI und CRM-Rücksignale werden nur bei begründetem Bedarf
angeboten. Es gibt keine öffentliche Auswahl aus vier Preiskarten.

| Oberfläche | Zeigt | Ziel des CTA |
|---|---|---|
| Startseite, Angebot 04 und Station „Messung“ | Grundprodukt, technische Erweiterungen als bedarfsabhängiger Hinweis | `/kontakt/?type=project&focus=tracking` (`home_offer_tracking`) |
| `/ga4-tracking-setup/` | fünf Lieferbausteine, Abnahmeprotokoll und ein Grundpreis; `#stufe-1` bleibt als Anker | `/kontakt/?type=project&focus=tracking` (`cta_tracking_project`) |
| `/server-side-tracking-b2b/` | eine Server-Messstrecke mit fünf Bausteinen und einem Gesamtpreis einschließlich Browser-Messbasis; Meta/CRM und Hosting separat | eigenes Formular `#anfrage` (`cta_package_standard`); Verweis auf das Grundprodukt (`cta_package_to_measurement` → `/ga4-tracking-setup/#stufe-1`) |
| `/performance-marketing/` | Einstiegspreis der Messung, dazu Kampagnenaufbau und Betreuung (`#betreuung`) | `/kontakt/?type=project&focus=kampagnen` |
| `/whitelabel-retainer/`, Margenblock | Endkundenpreis von Stufe 2 neben dem Agenturpreis | Formular `#aufgabe` |
| `/whitelabel-retainer/`, Margen-Rechner `#rechner` | Agenturpreise aus dem Kanon gegen den Kundenpreis, den die Agentur selbst einstellt; Startwert über dem Agenturpreis nur beim Server-Side-Setup (öffentlicher Endkundenpreis) | kein eigener CTA; Engagement-Hooks `whitelabel_calc_product`, `whitelabel_calc_price` |

Optionale Tracking Care hängt nur an den serverseitigen Umfängen (intern
Stufen 2 bis 4). Umfang, Gesamtpreis und laufende Kosten werden vor einer
Beauftragung benannt. Die Guard-Regel
`preis-tracking-leiter` und `npm run test:pricing` halten die Leiter
als interne Kanon-Struktur zusammen; die Preise bleiben unverändert.

## Landingpage: Festpreisprodukt und eigenes Anfragethema

Das Produkt bleibt eine WordPress-Seite für ein Angebot. Fünf Liefergruppen
gliedern den Umfang: Text, WordPress-Umsetzung, Formular mit Bestätigung,
Herkunft/Conversion sowie Prüfung/Übergabe. Einstiegsseite und verfügbare
Kampagnenparameter werden mit der Anfrage übergeben; die vereinbarte
Seiten-Conversion wird in bestehenden GA4- oder Google-Ads-Konten eingerichtet.
Ein vollständiges GA4-/GTM-/Consent-Setup und CRM-Anbindungen sind separat.
Arbeitsbeleg und Einzelfallgrenzen stehen früh; Technik, Ablauf und weitere
Referenzen sind freiwillige Vertiefungen. Preis und wesentliche Grenzen
bleiben sichtbar.

Alle direkten Landingpage-Anfragen, einschließlich der Angebotszeilen auf
Homepage, Website- und Conversion-Seite, verwenden `type=project` und
`focus=landingpage`. Der Kontaktablauf übernimmt „WordPress-Landingpage für
ein Angebot“ als eigenes Thema; die bisherigen Action-Namen bleiben erhalten.
Eine Analyse einer bestehenden Strecke bleibt
`type=analysis&focus=conversion`.

### Produktkontext im Kontaktbriefing

Der zentrale Kontaktablauf fragt passend zum Projektfokus: Website nach
Angebot und Starttermin, Landingpage nach Angebot, Besucherquelle und Termin,
Energie-Anfragesystem nach Zielgebiet, Anfragequellen und Start, Sofortkontakt
nach Anfragequellen, CRM und Rückruf, Tracking nach Website, Messziel und
aktuellem Setup. `nexus_get_contact_project_focus_copy()` liefert dieselben
Texte für PHP und den Themenwechsel in `contact.js`; der Absenden-Button
folgt dem aktuellen Fokus. Das native SST-Formular behält seine eigene Copy.
Endpunkt, Anfragefelder, Typ-/Fokuswerte und Tracking-Actions bleiben erhalten.

### Kontakt: sieben Vorhaben (seit 2026-11-19, Kampagnen seit 2026-12-24)

Sieben Gruppen aus `nexus_get_contact_project_focus_groups()` bestimmen
die Werte im nativen Auswahlfeld, im CRM und in den Mails. Mit JavaScript
zeigt die Kontaktseite dafür sieben kürzer beschriftete Schaltflächen und
zwei direkte Links zu technischem SEO und zur White-Label-Anfrage.
Ein vorgewählter Fokus überspringt die Themenwahl.

`hu_contact_guided_questions()` liefert die zum Fokus passende Frage.
Eine Auswahl genügt. Frage, Antwort und optionaler Freitext bilden gemeinsam
`message`. Alternativ bleibt die reine Texteingabe möglich. Der Website-Rechner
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
Die Conversion-Analyse und die Ersteinschätzung behalten ihre eigenen Einstiege.
Der Server nimmt alle bisherigen Typen und Fokuswerte weiter an.

### Kontakt: angebotsgebundener Fokus (seit 2026-12-12)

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

## Homepage: direkter Freelancer-Einstieg

Seit der Betreiberentscheidung vom 2026-09-13 übernimmt `/` die Inhalte und
Suchintention der früheren Freelancer-Route. Die Template-Fassung
vom 2026-10-09 ordnet die vorhandene Strecke neu: Klick → Angebote → Strecke →
Fall → Prüfstand mit Referenzen → Übergabe → Fragen → Anfrage. Die sechs
Angebotszeilen mit Preisen stehen direkt nach dem Hero; Hero samt Kopf und
Messtafel sind die dunklen Messinstrumente.
Wartung, White-Label und Solar/Wärmepumpe stehen seit 2026-11-19 als eine
Zeile direkt unter den Hero-Aktionen („WordPress-Wartung →“, „Für Agenturen →“,
„Solar & Wärmepumpe →“; `home_door_maintenance`, `home_door_whitelabel`,
`home_door_energy`, Sektion `hero`). Der frühere Block „Drei Fälle mit eigenem
Weg.“ (`#eignung`) in der Übergabe entfällt. Die Agentur-Seite verlinkt die
Wartung als vierte Route-Kachel (`agentur_to_maintenance_offer`), die
Übernahme-FAQ im Ausfall-Absatz (`takeover_faq_to_maintenance`).

Hero und Abschluss nutzen die Projektanfrage `/kontakt/?type=project` ohne
Themenvorbelegung, wenn die Ersteinschätzung aus ist. Die sechs Leistungen
nutzen ihre passenden Fokusziele: Website `website`, Landingpage `landingpage`,
Anfragestrecke `anfragestrecke`,
Analyse `type=analysis&focus=conversion`, Tracking `tracking`, Übernahme
`takeover`. Der frühere Fokus `implementation_scope` bleibt für allgemeine
Weiterentwicklungsanfragen gültig. Produktseiten vertiefen den Umfang. Die Website-Zeile
verlinkt seit 2026-10-01 `/wordpress-website-erstellen-lassen/`
(`home_offer_website_detail`). Die Homepage hat kein eigenes Formular.
`#angebot-funnel` bleibt an der Stationsliste; `#arbeiten`, `#systemprojekt`,
`#referenzen`, alle `#angebot-*`, `#anfrage` und `#kontakt` bleiben erhalten.

Seit 2026-12-24 steht vor den Angebotskarten der Block „Drei Leistungen. Ein
Ansprechpartner.“ mit reinen Navigationslinks: `home_service_webentwicklung` →
`/wordpress-website-erstellen-lassen/`, `home_service_tracking` →
`/ga4-tracking-setup/`, `home_service_performance` →
`/performance-marketing/#betreuung`, `home_services_analysis` →
`/conversion-optimierung/`. Die Hannover-Seite führt über
`agentur_to_performance_offer` zu `/performance-marketing/`.
Darunter stehen drei kurze Einstiege: Übernahme-Check (`home_takeover_intro`),
WooCommerce-Shop (`home_services_shop` → `/woocommerce-agentur-hannover/`) und
Anfragestrecke (`home_services_anfragestrecke` → `#angebot-anfragestrecke`).
Die Angebotskarten und die Bestandsliste liegen im aufklappbaren
`#alle-preise` (`home_offers_open_list`); ein Anker auf ein Angebot öffnet sie.

| Zeile | Anfrage-Hook (`lead_gen`) | Ziel | Sub-CTA „Was drinsteckt“ (`navigation`) |
| --- | --- | --- | --- |
| 01 Website und Relaunch | `home_offer_relaunch` | `/kontakt/?type=project&focus=website` | `home_offer_website_detail` → `/wordpress-website-erstellen-lassen/` |
| 02 Landingpage | `home_offer_landingpage` | `/kontakt/?type=project&focus=landingpage` | `home_offer_landingpage_detail` → `/landingpage-erstellen-lassen/` |
| 03 Anfragestrecke | `home_offer_anfragestrecke` | `/kontakt/?type=project&focus=anfragestrecke` | `home_offer_anfragestrecke_case` (`proof`) → Fallstudie |

**Stand 17.12.2026:** Reihenfolge Klick → Strecke → Preise → Fall → Prüfstand →
Über mich → Übergabe → Fragen → Anfrage. Die Strecke erklärt direkt nach dem
Hero die H1; Station 06 heißt „Auftrag“ (`#station-auftrag`). Neubau hat vier
Karten: 01 Website (zusätzlich `home_offer_website_samples` (`proof`) →
`/webdesign-hannover/`), 02 WooCommerce-Shop (`home_offer_shop` →
`/kontakt/?type=project&focus=woocommerce`, `home_offer_shop_detail` (`proof`) →
`/woocommerce-agentur-hannover/`, Anker `#angebot-shop`), 03 Landingpage,
04 Anfragestrecke. Der Bestandstab heißt „Bestehende übernehmen“ und beginnt
mit Übernahme-Check und Weiterentwicklung; neu ist die Zeile WordPress-Wartung
(`home_offer_maintenance_detail`, `#angebot-wartung`). Im Hero ersetzt der
Shop-Beleg (`home_hero_shop_proof` (`proof`) → `/referenzen/#eigener-shop`) die
Besitz-Kachel; die Besitz-Zusage steht als Zeile unter den Aktionen. Im Fall
folgt der Shop-Beleg (`#shop-beleg`, `home_case_shop_route` →
`/woocommerce-agentur-hannover/#strecke`, `home_case_own_shop` →
`/referenzen/#eigener-shop`). Der Prüfstand verlinkt zusätzlich den
Shop-Kaufweg (`home_reference_shop_demo`). Die Schrittliste unter den
Abschlusskarten entfällt; es entfällt kein Hook.

Seit 2026-11-19 stehen nur 01 bis 03 als Karten. Mit JS wechseln „Neue Website“
(`home_offers_tab_new`, Gruppe `#neubau`) und „Website steht schon“
(`home_offers_tab_existing`, Gruppe `#bestand`) als Tabs; ein Anker in die
Bestandsgruppe öffnet ihren Tab. „Ihre Website steht schon“ ist
eine kompakte Liste, eine Zeile je Leistung (Name · Kanonpreis · Unterseite,
Kategorie `navigation`); die Anfrage-Hooks `home_offer_analysis`,
`home_offer_tracking` und `home_offer_takeover` entfallen mit den Karten:

| Zeile | Detail-Hook | Ziel | Anker |
| --- | --- | --- | --- |
| Conversion-Analyse | `home_offer_analysis_detail` | `/conversion-optimierung/` | `#angebot-conversion` |
| Conversion-Tracking | `home_offer_tracking_detail` | `/ga4-tracking-setup/` | `#angebot-tracking` |
| Übernahme-Check | `home_offer_takeover_detail` | `/wordpress-website-uebernehmen/` | `#angebot-weiterentwicklung` |
| Weiterentwicklung (Monatskontingent) | `home_offer_retainer_more` | `/wordpress-website-uebernehmen/` | `#angebot-kontingent` |
| SEO-Befund | `home_offer_technical_seo_detail` | `/technisches-seo-wordpress/` | `#angebot-seo` |

Im Fall stehen seit 2026-11-19 zwei Wege statt „Diese Strecke für Ihr Angebot“:
primär „Solar- oder Wärmepumpenbetrieb? Zum kostenlosen Marktcheck →“
(`home_work_marktcheck` → `/solar-waermepumpen-leadgenerierung/#marktcheck`),
sekundär „Anfragestrecke für andere Branchen ab … →“ (`home_work_anfragestrecke`
→ `#angebot-anfragestrecke`).

Der Hook `home_offer_conversion` aus der Konsolidierungsentscheidung vom
2026-09-13 bleibt stillgelegt, damit ein Eventname nicht zwei Angebote trägt;
die Analyse läuft unter `home_offer_analysis`.

**Versuch Ersteinschätzung (`HU_EXPERIMENT_ERSTEINSCHAETZUNG`):** Solange er an
ist, führen Fall, Preisabschluss und Seitenabschluss zur kostenlosen
Ersteinschätzung; Preisabschluss und Seitenabschluss als URL-Feld (GET an
`/kontakt/`, `focus=ersteinschaetzung`, `url=`), das /kontakt/ vorbefüllt.
Seit 22.10.2026 führt der Kopf auch bei aktivem Versuch zur Projektanfrage
(ein Hauptziel auf der Startseite). Seit Freigabe
vom 04.10.2026 ist im Hero die Projektanfrage (`home_head_contact`) die
Hauptaktion, auch bei aktivem Versuch. Die Kopf-Tür `ersteinschaetzung` trägt
`nav_header_ersteinschaetzung`; der Abschluss `home_close_ersteinschaetzung`.
Neu sind `home_case_ersteinschaetzung` und `home_offers_ersteinschaetzung`.
Im Hero steht daneben „Leistungsumfang & Preise“ (`home_hero_prices`).
Der Kanonpreis im Kicker ist Klartext. `home_hero_price_line` und
`home_head_ersteinschaetzung` sind stillgelegt. Unter den Angeboten erklärt
eine bedingte Ersteinschätzungs-Tafel Eingabe, drei Befunde und die Antwortzeit.
`home_hero_case_proof` liegt seit 2026-11-19 auf der Fall-Kennzahl der
Belege-Leiste (Ziel Fallstudie) statt als eigener Link unter der Hauptaktion;
seit 06.12.2026 zeigt sie die Werbekosten je eigener Anfrage mit Zeitpunkt und
nennt daneben den Portal-Einkaufspreis als Vergleich;
`home_proof_strip_case` (→ `#arbeiten`) entfällt damit.
Die frühere Hero-Seitennavigation mit `home_nav_prices`, `home_nav_case` und
`home_nav_pruefstand` entfällt. Fall und Referenzen bleiben in der Belege-Leiste.
Das Besuchsprotokoll im Hero mit den sechs Stationslinks (`home_hero_station`)
und `home_protocol_privacy` ist seit 2026-11-19 entfallen; an seiner Stelle steht
das Portrait. Direktlinks `#station-{slug}` öffnen weiter das Akkordeon.
Die Reihenfolge, Türen und Anker der globalen Navigation bleiben unverändert;
nur auf der Startseite trägt der globale Kopf die dunklen Tafel-Tokens.
Schalter aus: Kopf, Hero und Fall führen zur Projektanfrage, die zusätzliche
Ersteinschätzungs-Zeile bei den Preisen und ihre Abschlusskarte entfallen.
Auf der Kontaktseite und bei den Mails gelten die bestehenden Kanon-Verträge.
Die Umbauentscheidung ersetzt die bisherige Einfrierung der Homepage;
vorherige und spätere Versuchsdaten werden getrennt betrachtet. Die neue
Hypothese wird sechs Wochen ab Livegang geprüft, siehe
`docs/experimente/ersteinschaetzung.md`.

Routing, Inhalte, Weiterleitung, Analytics-Zuordnung und Nachkontrolle:
`docs/decisions/homepage-freelancer-konsolidierung.md`.

## Artikel mit konkretem Projektanlass

In `template-parts/single-reader.php` haben diese Artikel einen eigenen
Kontext vor den allgemeinen Dossier-Zielen. Dieselben Ziele erscheinen
unter „Weiterarbeiten“; die vorhandenen Abschnittsmarker
`article_context_bridge` und `article_next_steps` bleiben erhalten.

- `/meta-ads-fuer-b2b/` und `/owned-leads-statt-ad-miete/` behalten das
  Dossier Leadgenerierung. Für diese beiden B2B-Ratgeber gilt die Projekttür
  im Kopf. Die Kontextlinks führen zu Performance Marketing und GA4, der
  Service-Link unter dem Artikel zum Landingpage-Angebot.
- `/b2b-landingpage-optimieren/` trennt die Analyse einer bestehenden Strecke
  vom Auftrag für eine neue Landingpage. Das CRO-Archiv bietet beide Wege.
- `/wordpress-wartung-kosten/` führt zur Wartung und zum Übernahme-Check.
  `/server-side-tracking-kosten/` und `/server-side-tracking-gtm/` führen zur
  Server-Side-Leistung und zum Paketvergleich auf `/ga4-tracking-setup/#messleiter`.
- `/wordpress-seo-keine-anfragen/`: primär Umfang und Preis der
  Anfragesystem-Analyse auf `/conversion-optimierung/`, sekundär
  `hu_get_contact_intake_url('analysis', 'conversion')`. Die lokale
  Hannover-Seite ist hier kein nächster Schritt.
- `/wordpress-projekte-auslagern/`: primär White-Label-Zusammenarbeit,
  sekundär die konkrete Aufgabe unter `/whitelabel-retainer/?case=aufgabe#aufgabe`.
  Im Kopf steht der Test-Sprint. Unter dem Beitrag stehen die Leistungen des Sprints
  (`#test-sprint`) und die Aufgabenbeschreibung (`cta_footer_whitelabel_task`).

Auf `/conversion-optimierung/` kann der Besucher direkt am Fallbeleg eine
Analyse anfragen (`cro_offer_proof_analysis`, Kategorie `lead_gen`, Abschnitt
`cro_offer_proof`). Ziel und Preis entsprechen den übrigen Analyse-CTAs.
Der bestehende Fallstudien-Link (`cro_offer_proof_case`) bleibt erhalten.
Die Zahlen vergleichen Anfragequellen; Gesamtanfragen, vorqualifizierte
CRM-Leads und der erreichte Kampagnen-CPL bleiben getrennt erläutert.

## Blog-Cornerstone `/website-relaunch/`

Der Beitrag besitzt die informationelle Query „website relaunch“
(`docs/seo/query-ownership.csv`) und führt Leser mit Relaunch-Vorhaben direkt
in die Projektanfrage, nicht auf `/wordpress-agentur-hannover/`:

- **Abschluss-Tafel** (`[hu_abschluss]`, `inc/editorial-bausteine.php`):
  primär die Ersteinschätzung (`hu_first_assessment_url()`, Hook
  `blog_relaunch_close_ersteinschaetzung`), sekundär „Relaunch-Projekt
  anfragen“ (`/kontakt/?type=project&focus=relaunch`, Hook
  `blog_relaunch_close_project`), beide `data-track-category="lead_gen"`,
  `data-track-section="abschluss"`. Schalter der Ersteinschätzung aus: nur die
  Projektanfrage als primärer Button.

Kein Marktcheck: Der Beitrag steht im Dossier `cro`, nicht im Energie-Pfad.

### Fachartikel Agentic Coding (`/agentic-coding/`)

- **Abschluss-Tafel**: primär die Ersteinschätzung (Hook
  `blog_agentic_close_ersteinschaetzung`), sekundär „Projekt anfragen“
  (`/kontakt/?type=project&focus=website`, Hook `blog_agentic_close_project`),
  beide `data-track-category="lead_gen"`, `data-track-section="abschluss"`.
  Die Zusatzzeile verweist Agenturen auf `/whitelabel-retainer/`.

Kein Marktcheck: Der Beitrag steht im Dossier `wordpress-performance`.

### Vier Ratgeber mit Werkzeug (`inc/ratgeber.php`)

`/agentic-coding/`, `/website-relaunch/`, `/wordpress-projekte-auslagern/` und
`/wordpress-seo-keine-anfragen/` helfen auch Lesern, die nie anfragen. Deshalb
entfallen dort Kontextbrücke und Footer-CTA. Es bleiben drei Kontaktwege:
Kopfleiste, eine Textzeile im Ergebnis jedes Werkzeugs und die Abschluss-Tafel.

| Beitrag | Zeile im Werkzeug (`data-track-section="werkzeug"`) | Abschluss (`abschluss`) |
|---|---|---|
| Agentic Coding | `blog_agentic_tool_contact` | `blog_agentic_close_*` |
| Website-Relaunch | `blog_relaunch_tool_contact` | `blog_relaunch_close_*` |
| Keine Anfragen | `blog_keine_anfragen_tool_contact` | `blog_keine_anfragen_close_*` |
| Projekte auslagern | `blog_auslagern_tool_contact`, `blog_auslagern_ticket_contact` | `blog_auslagern_close_whitelabel_task` → `/whitelabel-retainer/#aufgabe`, `blog_auslagern_close_whitelabel` → White-Label-Seite |

Alle mit `data-track-category="lead_gen"`. Die Eingaben in den Werkzeugen
bleiben im Browser, sie werden weder gespeichert noch gemessen.

## Über Haşim: persönliche Methodik und Belege

`/hasim-uener/` erklärt zuerst die Person und ihren Werdegang, dann Perspektive,
Arbeitsweise und Zusammenarbeit (vier Kapitel: Mein Weg, Mein Blick,
Arbeitsweise, Zusammenarbeit; Stand 2026-12-20); Leistungen und Preisrahmen
bleiben auf der Homepage. Der Solar-Fall steht dort als eigener Beitrag ohne
Zahl; die Zahlen stehen eingeordnet in der Fallstudie. Der alte dunkle
Breadcrumb-Balken und `navigation-ecosystem.css/.js` entfallen (wie bei
White-Label und `/referenzen/`); `BreadcrumbList` JSON-LD bleibt in
`inc/org-schema.php`.

- Hero: `about_read_method` springt zu `#arbeitsweise` (Navigation);
  4-Spalten-Index ohne Legacy-Wayfinding.
- Beleg in `about_method`: `about_station_solar_case` → Fallstudie,
  `about_reference_open` → `/referenzen/`. Herkunft: `about_domdar` →
  `/referenzen/#eigener-shop`. Übergabe: `about_code_history`.
- Abschluss (zweispaltige `.tafel`): links `cta_about_project` → kanonische
  Projektanfrage (einziger Haupt-CTA); rechts Standort, `link_about_mail`,
  `link_about_linkedin`, `link_about_github` sowie `link_about_whitelabel` als
  Textzeile → White-Label-Seite.
- Entfallen 2026-10-23: `link_about_freelancer`, `about_view_results`
  (Menü und Footer tragen beide Wege). Profil-/Mail-Actions bleiben erhalten.
- Profil, Kontaktformular, Consent und CRM bleiben in ihren bisherigen
  Zuständigkeiten. Kein Solar-Marktcheck als allgemeiner Seiten-CTA.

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

## Cluster rules

### 1. Energy cluster -> Marktcheck

Use the Marktcheck as primary next action when the page is clearly about:

- Solar / Photovoltaik / PV leads
- Wärmepumpen leads
- Speicher lead generation
- lead portals / lead buying / portal dependency
- provider comparisons such as Aroundhome, Checkfox, Wattfox, DAA
- Solar lead costs, CPO/CPL and own lead generation versus portals
- Solar-specific funnel architecture and qualification

On the two provider decision articles for Aroundhome and Checkfox, the primary context CTA goes to `/solar-waermepumpen-leadgenerierung/#sofortkontakt` for businesses already buying leads. The secondary CTA remains the Marktcheck. Other Energy-cluster routes retain the Marktcheck as their primary destination.
On the Solar money page itself, the primary hero CTA stays on `#marktcheck`; the secondary hero CTA addresses existing lead buyers and goes to `/kontakt/?type=project&focus=sofortkontakt`. The `#sofortkontakt` bridge remains on the page. Editorial links from the ten related guides open the page without a form anchor; explicit „Marktcheck starten“ CTAs keep `#marktcheck`.

Examples:

- `/solar-leads-kaufen-alternative/` (Kosten, Wärmepumpe, Anbieter, Qualität)
- `/aroundhome-solar-einordnung/`
- `/checkfox-solar-waermepumpe-einordnung/`

Consolidated routes redirect permanently (see `docs/architecture/LIVE_STATUS.md`,
Solar-Konsolidierung 2026-10-14 and 2026-12-22).

### 2. Direct WordPress / tracking / CRO -> project request

Use the generic project route when the visitor is evaluating an implementation problem rather than the energy vertical.

Typical topics:

- WordPress development
- Landingpages / funnel pages
- Server-Side Tracking
- GA4 / GTM / attribution
- Conversion optimization
- technical SEO
- WordPress performance / Core Web Vitals

Do **not** route these pages to the Solar Marktcheck merely because `hu_get_request_analysis_url()` exists as a shared helper.

Cross-route pages that serve all three paths use the generic project request as
well, even when they are not themselves an implementation page:

- `/hasim-uener/` — the final project request uses the direct-project path; the agency bridge leads to White-Label
- `/glossar/` — definitional layer below every cluster
- the technical-SEO cornerstone template (`page-seo-cornerstone.php`)

Use `hu_get_commercial_route( 'project_request' )` for those, with the label
`Projekt anfragen`.

Three Marktcheck links on non-energy pages are deliberate segmentation, not
misrouting, and stay: the energy branch in `page-wordpress-agentur.php`, the
energy branch in the `page-server-side-tracking-b2b.php` hero, and the energy
card in the `page-ergebnisse.php` close. All three name the energy vertical
explicitly before they hand off.

### 3. Agency intent -> White-Label

Use White-Label as primary route when intent explicitly involves:

- agency delivery capacity
- implementation under the agency brand
- NDA / invisible delivery
- partner / subcontractor / external implementation
- repeatable client project support

A specialist page may show a **secondary** White-Label bridge when the topic is relevant to agencies, but it should not lose its own SEO intent.

The final White-Label route keeps one primary hero action: `Projekt einschätzen lassen`
(`cta_whitelabel_hero_task_brief`). Prices are an anchor link. The offer-stage
assessment follows proof and prices (`cta_whitelabel_offers_assessment`) and
remains one of the three enquiry ways (`cta_whitelabel_way_offer`). All three
ways retain the same REST form and their `case` values. Review after six weeks
from deployment: `docs/experimente/whitelabel-angebotsphase.md`.

### 4. Local Agentur search intent stays separate

`/wordpress-agentur-hannover/` owns `wordpress agentur hannover` and related local variants. This SEO route must not be redirected to the Freelancer page.

The visible route switch to `/wordpress-freelancer-hannover/` is an intent correction for visitors who actually want direct collaboration.

## SEO ownership is independent

`docs/seo/query-ownership.csv` remains the authoritative query registry.

Changing a CTA does **not** automatically change:

- canonical URL
- page title / H1 owner
- internal SEO anchor ownership
- sitemap inclusion
- redirects

Changing query ownership requires separate evidence and a separate decision.

## Primary CTA destinations

### Generic project request

Canonical helper: `hu_get_navigation_project_request_url()`

Expected destination:

`/kontakt/?type=project`

Use outside the dedicated Solar and White-Label funnels. Without a `focus`
parameter the contact page shows its topic step and always shows the switch to
White-Label and Marktcheck. Add a `focus` only where the linking page already
answered the topic question (offer cards, tracking pages); a pre-set focus
skips the topic step. Until 2026-09-22 the generic CTA carried
`focus=implementation_scope`, which labelled every generic lead as
"Umsetzung / Optimierung".

Die frühere lokale Formularausnahme der Freelancer-Seite entfällt mit ihrer
Konsolidierung auf `/`. Homepage, Header und Footer verwenden den gemeinsamen
Kontaktweg; Angebotslinks tragen die passende Vorauswahl. Alte Formularanker
zeigen auf den Anfrageabschluss der Homepage.

### Solar Marktcheck

Canonical helper: `hu_get_request_analysis_url()`

Expected destination:

`/solar-waermepumpen-leadgenerierung/#marktcheck`

Use only for Energy-cluster purchase / diagnosis intent.

### White-Label

Canonical page helper where available: `nexus_get_whitelabel_page_url()`

Expected route:

`/whitelabel-retainer/`

The page owns its own local request form (`nexus/v1/whitelabel-request`) and its own success event `whitelabel_request_submit`.

The local header, hero and mobile sticky action use “Projekt einschätzen lassen”
and open the project brief (`?case=aufgabe#aufgabe`). The paid WordPress test
sprint has its own price card. The optional monthly allocation follows a successful
first project. The assessment links after prices and beside the form select
`?case=angebotsphase` and display the corresponding context label. Agencies without a current project use
`?case=vormerken` (`cta_whitelabel_way_later`, beside the form only); the form
swaps label, field text, hint, validation message and button per case. The
calendar is a secondary option beside the form only (`cta_whitelabel_form_call`).
Both required fields (task and email), optional timeframe/access, REST payload and
success event are preserved. Without the form script, an explicit email fallback
remains available.

Since 2026-09-25 the page runs on the homepage's Strecke system and has no
breadcrumb or wayfinding layer. Hooks kept from the previous version:
`nav_whitelabel_home|services|pricing|proof|faq`, `cta_whitelabel_header_task_brief`,
`cta_whitelabel_hero_task_brief`, `cta_whitelabel_entry_task_brief`,
`cta_whitelabel_proof_test_sprint`, `whitelabel_proof_repo`, `faq_whitelabel_open`,
`cta_whitelabel_way_offer`, `cta_whitelabel_form_call`,
`cta_sticky_whitelabel_task_brief`, `nav_whitelabel_footer_*`. New:
`nav_whitelabel_process`, `whitelabel_proof_ci`,
`whitelabel_proof_pagespeed`, `whitelabel_margin_reference`,
`whitelabel_reference_open`, `whitelabel_about`. Since 2026-09-26
`nav_whitelabel_proof` labels „Belege“ (`#proof`: test bench and references in
one section), `nav_whitelabel_process` labels „Ablauf“; `cta_whitelabel_hero_call`
was replaced by `cta_whitelabel_hero_offer`, and `cta_whitelabel_way_later` is new.

### Header (seit 2026-10-01: Türen)

Quelle der Punkte: `hu_get_site_header_navigation_contract()` in
`blocksy-child/inc/commercial-routing.php`. Quelle der Tür und des Modus:
`hu_funnel_doors()` und `hu_funnel_context()` in
`blocksy-child/inc/funnel-doors.php`; Kopf und Fuß lesen dieselbe
Entscheidung. Kopfzeile und Klappblatt rendern dieselbe Liste in derselben
Reihenfolge; das gespeicherte
WordPress-Menü, die 404-Seite und das SEO Cockpit lesen denselben Contract.
Geprüft von `scripts/tests/navigation-contract.php` (CI).

| Punkt | Ziel | Event | Zeile |
|---|---|---|---|
| Leistungen | `/#angebote` | `nav_header_freelancer` | ja |
| Für Agenturen | `/whitelabel-retainer/` | `nav_header_whitelabel` | ja |
| Referenzen (hinter einer Haarlinie) | `/referenzen/` | `nav_header_results` | ja |
| Über mich | `/hasim-uener/` | `nav_header_about` | ja |

Der Anfragebutton bleibt kontextabhängig. Solar steht als Spezialisierung im
ruhigeren Fußverzeichnis. Das breite Tracking-Angebot bleibt über die
Leistungsübersicht und den Fuß erreichbar. Die bestehenden Actions bleiben
an erhaltenen Links stabil; `nav_header_results` führt seit Paket 2 zur neuen
Referenzübersicht. Tracking und Solar sind keine primären Menüpunkte mehr.

Seit 2026-10-03 trägt die Wortmarke (Ziel `/`) `nav_header_home`.
Die Zeitreihe von `nav_header_about` ist bis zu dieser Umstellung mit
Logo-Klicks vermischt; „Über mich“ behält `nav_header_about`.

`meta.location` bleibt im Kopf-Contract für das Klappblatt. Die dort nie
gerenderten E-Mail-, Telefon- und hasimuener.org-Links (`meta.links`) sind
entfernt; das SEO Cockpit liest nur die tatsächlich definierten Kopfpunkte.

Die Tür ersetzt den kontextblinden CTA. Der Contract behält `cta` als
Standardtür „Projekt anfragen“ für Menü, 404 und SEO Cockpit.

Seit 2026-10-03 blendet nur die Zeilentür `ersteinschaetzung` ihren Betrag
unter 414 px aus, damit Wortmarke, Tür und Menü ohne Überlauf passen.
Im Klappblatt bleibt der Betrag sichtbar. Für alle übrigen Türen bleibt
die Grenze unter 371 px unverändert.

Türmatrix (Modus `voll` zeigt das Hauptmenü, `leser` den Artikelpfad statt des
Menüs, `fokus` den Marktcheck-Einstieg der Solar-Seite):

| Route | Modus | Tür | Betrag (Kanon) | Ziel | `data-track-action` |
|---|---|---|---|---|---|
| Startseite, Über, sonstige Seiten | voll | Projekt anfragen | kein Betrag | `/kontakt/?type=project` | `nav_header_project` |
| `/ga4-tracking-setup/`, `/server-side-tracking-b2b/` | voll | Tracking anfragen | „ab“ Messung-Setup | `/kontakt/?type=project&focus=tracking` | `nav_header_door_tracking` |
| White-Label | voll | Test-Sprint anfragen | Test-Sprint | `/whitelabel-retainer/#aufgabe` | `nav_header_door_whitelabel` |
| Portal-Einordnungen (Checkfox, Aroundhome, Wattfox, DAA) | leser | Sofortkontakt | Sofortkontakt-Setup | `/kontakt/?type=project&focus=sofortkontakt` | `nav_header_door_sofortkontakt` |
| `/wordpress-projekte-auslagern/` | leser | Test-Sprint anfragen | Sprintpreis | `/whitelabel-retainer/#aufgabe` | `nav_header_door_whitelabel` |
| B2B-Kampagnenratgeber (`hu_is_b2b_campaign_article`) | leser | Projekt anfragen | kein Betrag | `/kontakt/?type=project` | `nav_header_project` |
| Übrige Beiträge, Dossier „Leadgenerierung“ | leser | Marktcheck | Marktcheck-Preis | `…/#marktcheck` | `nav_header_door_marktcheck` |
| Übrige Beiträge, Dossier „Tracking“ | leser | Tracking anfragen | „ab“ Messung-Setup | wie oben | `nav_header_door_tracking` |
| Übrige Beiträge, sonst | leser | Projekt anfragen | kein Betrag | wie oben | `nav_header_project` |
| Fallstudie | voll | Marktcheck | Marktcheck-Preis | `…/#marktcheck` | `nav_header_door_marktcheck` |
| Solar-Cluster (Slugs aus `hu_get_solar_cluster_link_map()`) | voll | Marktcheck | Marktcheck-Preis | `…/#marktcheck` | `nav_header_door_marktcheck` |
| Solar-Seite | fokus | Marktcheck | Marktcheck-Preis | `#marktcheck` | `nav_header_door_marktcheck` |
| Kontakt | voll | keine Tür | | | |

Die Zeile „White-Label“ beschreibt den globalen Kopf. Die Akquise-Landeseite
`/whitelabel-retainer/` verwendet einen eigenen Kopf mit fünf Ankern und
„Projekt einschätzen lassen“ ohne Betrag. Die Action
`cta_whitelabel_header_task_brief` und `data-door="aufgabe"` führen die
bestehende Messung des Formularwegs fort. Ein Beitrag
ohne Dossier-Kategorie bekommt „Projekt anfragen“: der Rückfall auf das Dossier
„Leadgenerierung“ beschriftet nur den Artikelpfad.

Jede Tür trägt zusätzlich `data-door="<schlüssel>"` (`projekt`, `tracking`,
`aufgabe`, `marktcheck`, `analyse`, `sofort`), `data-track-category="lead_gen"`
und `data-track-section="header"`. Die Beträge kommen ausschließlich aus
`inc/canon/pricing-canon.php` (`hu_tracking_price( 'measurement', 'setup' )`,
`HU_WHITELABEL_TEST_SPRINT_PRICE`, `hu_marketcheck_price()`, `hu_analysis_price()`,
`hu_entry_setup_price()`); die Navigationsprüfung verbietet Preisliterale in
`inc/funnel-doors.php` und im Template. Ein „ab“-Betrag ist die echte
Untergrenze dessen, was hinter der Tür liegt: Tracking beginnt beim
browserseitigen Grundprodukt. Die Tür „Projekt anfragen“ bündelt
Website, Landingpage, Relaunch und Optimierung und trägt keinen Betrag.
Der Marktcheck erscheint als Tür nur im Energie-Kontext (Fallstudie, Dossier
„Leadgenerierung“, Portal-Einordnungen).

Der Modus `fokus` (Solar-Seite) zeigt Wortmarke links und rechts nur den
Marktcheck mit Kanonpreis, Mono, Betrag in `--tinte`. Bezeichnung und Betrag
sind getrennte Felder mit Abstand `--s1`; die Abstände zwischen den Einstiegen
passen sich zwischen `--s1` und `--s2` an. Die globale Accessibility-Schicht
hält die Klickflächen mindestens 44 px hoch. Kein Hauptmenü, nicht
sticky, höchstens 56 px, Haarlinie unten, unter 561 px der Marktcheck als
gefüllter Button. Der Sofortkontakt steht im Seiteninhalt. Die
sticky Kapitel-Leiste der Seite bleibt im Seiteninhalt.

Die historische Analyse-Tür bleibt in `hu_funnel_doors()` für Legacy-Kontexte;
`HU_FEATURE_SOLAR_DOORS` steuert nur deren Anker (`#einstieg` oder `#analyse`).
Sie ist weder im Solar-Kopf noch im Energie-Fußregister sichtbar.
Sofortkontakt führt unabhängig vom Flag auf die eigene Kontaktstrecke.

Der Lesemodus übernimmt den Artikelpfad des früheren Lesekopfs:
„Wissen“ → Blog (`article_reader_back_blog`), Dossier →
Dossier-Archiv (`article_reader_open_dossier`). Die Metazeile
(Autor, Aktualisiert, Minuten) des früheren Lesekopfs entfällt im Kopf.

Reihenfolge: erst was angeboten wird (Projekte, Tracking), dann die Wege für
bestimmte Absender (Agenturen, Energiebetriebe), dann Belege. Der
Punkt „Tracking“ führt auf das Grundprodukt „Conversion-Tracking“, das auch
die Startseite mit demselben Kanonpreis anbietet. Die Server-Side-Seite
bleibt Query-Owner für Server-Side-Tracking-Suchen und wird mit genau diesem
Namen verlinkt (Fuß, GA4-Seite, White-Label-Margenblock), nie als bloßes
„Tracking“. `aria-current="page"` steht nur auf dem Link, der die aufgerufene
Seite ist; liegt die Seite nur im Bereich eines Punkts (Server-Side-Seite unter
Tracking, Fallstudie unter Ergebnisse), steht `aria-current="true"`.

Unter 1081 px bleibt die Tür in der Kopfzeile sichtbar, unter 561 px als
Kurztext, unter 371 px ohne Betrag (Ersteinschätzung bereits unter 414 px).
Nur im Klappblatt steht sie unter 340 px
und auf Seiten mit eigener Sticky-CTA-Leiste (unter 761 px). Ohne JavaScript
ist das Klappblatt offen. Der Kopf von `/whitelabel-retainer/` zeigt die Tür
zwischen 768 und 1080 px neben der Wortmarke und über 1080 px neben den Ankern;
unter 768 px trägt die Sticky-Leiste am unteren Rand den Weg zum Formular. Die
Seite rendert einen eigenen, reduzierten Fuß ohne Türregister (Landeseite).

### Footer: Türregister (seit 2026-10-01)

Quelle: `hu_get_site_footer_navigation_contract()` in
`blocksy-child/inc/commercial-routing.php` (Wege, Selbstauskunftssätze,
Türschlüssel) und `hu_funnel_doors()` in `blocksy-child/inc/funnel-doors.php`
(Bezeichnung und Ziel), gerendert von `template-parts/site-footer.php`.
Der Fuß trägt keinen Sammel-CTA. Er fragt, wer der Besucher ist, in derselben
Reihenfolge wie der Kopf, und führt jeden Weg auf seine Türen statt auf eine
Landingpage. Die drei Wege folgen Leistungen und Agenturen. Kopfzeile des Registers: links „Welcher Weg passt?“, rechts
`hu_response_promise()`.

| Satz | Türen (Schlüssel) | Event je Tür |
|---|---|---|
| Ich habe **eine Website** … | Projekt anfragen (`projekt`) | `cta_footer_door_projekt` |
| Ich brauche **belastbare Messung** … | Tracking-Projekt anfragen (`tracking`) | `cta_footer_door_tracking` |
| Ich bin **Agentur** … | Test-Sprint anfragen (`aufgabe`) | `cta_footer_door_aufgabe` |

Jede Tür zeigt Bezeichnung und Pfeil. Der gesamte Fuß bleibt frei von Preisen,
Marktcheck und Kampagnenparametern. Die Preise im Kopf bleiben unverändert.
Einzelne Wege blendet `hu_footer_register_routes()` je Template aus
(`hu_footer_register_hidden_routes_by_template()`): Seit 2026-11-19 zeigen
`/wordpress-website-erstellen-lassen/` und `/landingpage-erstellen-lassen/` den
Agenturweg („Ich bin Agentur …“, Test-Sprint) nicht; der Navigationspunkt
„Für Agenturen“ bleibt.
Die Navigationsprüfung prüft diese Vorgaben am gerenderten Fuß je Seitenkontext.
Alle tragen `data-door="<schlüssel>"`, `data-track-category="lead_gen"` und
`data-track-section="footer"`. Die früheren `cta_footer_pick_project|tracking|
agency|energy` entfallen; ältere Zeitreihen enden am 2026-10-01.

Die eigene Route wird nicht mehr ausgeblendet, sondern markiert (3-px-Kante in
`--stempel`, Etikett „Ihr Weg“); `hu_funnel_context()` liefert sie (beide
Tracking-Seiten zählen als Tracking; Fallstudie, Portal-Einordnungen und das
Dossier „Leadgenerierung“ außer den beiden B2B-Kampagnenratgebern als Energie; Dossier „Tracking“ als Tracking). Auf
der Seite, die den Anker besitzt, zeigt die Tür auf den Anker der Seite
(White-Label-Seite: `#aufgabe`). Solar hat keine Zeile im globalen Register. Auf der Startseite bleibt es
wegen der eigenen Nebenwege und des Abschlusses weg; auf `/kontakt/` ebenso, die
Seite ist das Ziel jeder Tür. `/whitelabel-retainer/` rendert einen eigenen
Fuß und zeigt das Register nicht.

Der Schalter sitzt zentral: `hu_footer_shows_register()` in
`blocksy-child/inc/funnel-doors.php` liefert `false` für die Startseite, die Kontaktseite und für
jede Seite, deren Template in `hu_footer_register_suppressed_templates()`
steht (derzeit `page-conversion-optimierung.php` und `page-referenzen.php`: eine Money Page mit genau einem
Angebot und eigenem Abschluss braucht darunter keine zweite Auswahl). Der Fuß
(`template-parts/site-footer.php`) liest nur die Funktion und bleibt sonst
unverändert, Direktzeile, Verzeichnis und Absender erscheinen weiter. Eine weitere
Money Page ohne Register trägt man mit ihrer Template-Datei in diese Liste ein;
`scripts/tests/navigation-contract.php` prüft unter anderem `home`, `conversion` und `references`.

„Solar & Wärmepumpe“ bündelt im Verzeichnis das eigene Anfragesystem und
die laufende Meta-Ads-Betreuung. Die PV-Fallstudie belegt die Arbeit für alle
Routen und bleibt deshalb unter „Profil & Belege“. Das
Türregister enthält nur Projekt, Tracking und Agenturen. Der Kopf zeigt den
Marktcheck weiterhin ausschließlich im Energie-Kontext.

Darunter die Kontaktzeile (Etikett „Kontakt“, seit 2026-10-30; vorher „Lieber
direkt“, das ohne Register darüber keinen Bezug hatte), ebenfalls `lead_gen`.
Auf `/kontakt/` trägt „Kontaktformular“ `aria-current="page"`:

| Direct path | Destination | Event |
|---|---|---|
| E-Mail | `mailto:` the canonical address | `cta_footer_mail` |
| Telefon | `tel:` the canonical number | `cta_footer_tel` |
| Kontaktformular | `/kontakt/` | `cta_footer_form` |
| LinkedIn (Profil, neuer Tab, `rel="me"`) | `https://www.linkedin.com/in/hasim-uener/` | `cta_footer_linkedin` (Category `trust`) |
| Argos fragen (nur wenn der Assistent auf der Route freigegeben ist) | Chat öffnen; ohne Skript `/kontakt/` | `chat_open` (Category `engagement`, Section `footer`) |

Seit 2026-10-31 stehen LinkedIn und der KI-Assistent in der Kontaktzeile;
das LinkedIn-Zeichen in der Schlusszeile entfällt, und der Chat klappt am Fuss
nicht mehr automatisch auf (Details `docs/architecture/CHAT_ASSISTANT.md`).

Das Verzeichnis gruppiert die Seiten nach Aufgabe. Alle Links stehen einmal
im HTML. Unter 640 px schaltet je ein natives `details` mit `summary` die
zugehörige Liste per CSS, auch ohne JavaScript. Ab 640 px sind alle Listen
ohne Bedienelement sichtbar. Der Link zur aktuellen Seite trägt
`aria-current="page"`.

| Gruppe | Link | Destination | Event | Category |
|---|---|---|---|---|
| Website & WordPress | WordPress-Website | `/wordpress-website-erstellen-lassen/` | `cta_footer_nav_website_offer` | `navigation` |
| Website & WordPress | WooCommerce-Shop | `/woocommerce-agentur-hannover/` | `cta_footer_nav_shop` | `navigation` |
| Website & WordPress | Landingpage | `/landingpage-erstellen-lassen/` | `cta_footer_nav_landingpage` | `navigation` |
| Website & WordPress | Übernahme & Weiterentwicklung | `/wordpress-website-uebernehmen/` | `cta_footer_nav_takeover` | `navigation` |
| Website & WordPress | WordPress-Wartung | `/wordpress-wartung/` | `cta_footer_nav_maintenance` | `navigation` |
| Website & WordPress | Technisches SEO | `/technisches-seo-wordpress/` | `cta_footer_nav_technical_seo` | `navigation` |
| Website & WordPress | Webdesign Hannover | `/webdesign-hannover/` | `cta_footer_nav_webdesign_local` | `navigation` |
| Website & WordPress | WordPress Agentur Hannover | `/wordpress-agentur-hannover/` | `cta_footer_nav_agentur_local` | `navigation` |
| Messung & Conversion | Conversion-Tracking | `/ga4-tracking-setup/` | `cta_footer_nav_tracking` | `navigation` |
| Messung & Conversion | Server-Side Tracking | `/server-side-tracking-b2b/` | `cta_footer_nav_server_side_tracking` | `navigation` |
| Messung & Conversion | Conversion-Optimierung | `/conversion-optimierung/` | `cta_footer_nav_conversion` | `navigation` |
| Messung & Conversion | Performance Marketing | `/performance-marketing/` | `cta_footer_nav_performance_marketing` | `navigation` |
| Profil & Belege | Über mich | `/hasim-uener/` | `cta_footer_nav_about` | `navigation` |
| Profil & Belege | Referenzen | `/referenzen/` | `cta_footer_nav_references` | `trust` |
| Profil & Belege | PV-Fallstudie | `/case-study-solar-leadgenerierung/` | `cta_footer_nav_case_study_proof` | `trust` |
| Profil & Belege | Blog | `/blog/` | `cta_footer_nav_insights` | `navigation` |
| Profil & Belege | Glossar | `/glossar/` | `cta_footer_nav_glossary` | `navigation` |
| Solar & Wärmepumpe | Eigenes Anfragesystem | `/solar-waermepumpen-leadgenerierung/` | `cta_footer_nav_energy` | `navigation` |
| Solar & Wärmepumpe | Meta Ads für PV-Betriebe | `/meta-ads-solar-betreuung/` | `cta_footer_nav_meta_ads_solar` | `navigation` |

Rechtliches steht seit 2026-10-30 nicht mehr als Verzeichnisgruppe, sondern im
Contract-Schlüssel `legal` und in der Schlusszeile neben „© Jahr Haşim Üner ·
WordPress-Entwickler“ und LinkedIn (`nav.recht`, `aria-label="Rechtliches"`).
`hu_get_site_footer_directory_urls()` zählt beide Listen für das SEO Cockpit.

| Ort | Link | Destination | Event | Category |
|---|---|---|---|---|
| Schlusszeile | Impressum | `/impressum/` | `cta_footer_nav_imprint` | `navigation` |
| Schlusszeile | Datenschutz | `/datenschutz/` | `cta_footer_nav_privacy` | `navigation` |

Neu seit 2026-10-30: `cta_footer_nav_maintenance` für `/wordpress-wartung/`.
Die Seite hatte bis dahin keinen seitenweiten Link (weder Kopf noch Fuß).

Neu seit 2026-09-25: `cta_footer_nav_server_side_tracking` und
`cta_footer_nav_performance_marketing`. Die Server-Side-Seite verlor mit dem
Kopfpunkt ihren seitenweiten Link und bekommt ihn hier mit ihrem eigenen
Ankertext zurück; `/performance-marketing/` (Query-Owner seit 2026-09-22) hatte
bis dahin gar keinen. `cta_footer_nav_tracking` bleibt dem Link
„Conversion-Tracking“ vorbehalten.

Neu seit 2026-09-26: `cta_footer_nav_landingpage` für das Festpreis-Angebot
`/landingpage-erstellen-lassen/`, als letzter Eintrag der Gruppe Leistungen.

Neu seit 2026-09-30: `cta_footer_nav_conversion` für `/conversion-optimierung/`,
als letzter Eintrag der Gruppe Leistungen. Die Kopfnavigation führt die Seite
nicht (ihr Punkt „Leistungen“ ist ein Anker auf der Startseite); die
Startseite führt die Seite seit 2026-10-01 in der Preisliste
(`home_offer_analysis_detail`).

Neu seit 2026-10-01: `cta_footer_nav_website_offer` für das Festpreis-Angebot
`/wordpress-website-erstellen-lassen/`, als letzter Eintrag der Gruppe Leistungen.
Auf `/landingpage-erstellen-lassen/` führt die Zusatzzeile „Website“ jetzt dorthin
(`lp_offer_to_website_offer`; der frühere `lp_offer_to_website` → `/#angebot-website`
ist stillgelegt). Die Startseite verlinkt die Seite seit 2026-10-01 aus der
Preisliste (`home_offer_website_detail`).

Retired with the CTA band and the merged minimal footers:
`cta_footer_primary`, `cta_footer_primary_mobile`, `cta_footer_route_*`,
`cta_footer_min_route_*`, `cta_energy_footer_analysis`,
`cta_audit_footer_analysis`, `cta_footer_nav_project` and
`cta_footer_social_github`.

Retired with the two-volume footer, when the service and proof columns went:
`cta_footer_nav_freelancer`, `cta_footer_nav_tracking`, `cta_footer_nav_energy`,
`cta_footer_nav_agentur`, `cta_footer_nav_results`, `cta_footer_nav_whitelabel`
and `cta_footer_nav_contact`. `cta_footer_direct_mail` and
`cta_footer_direct_phone` were replaced by `cta_footer_mail` and
`cta_footer_tel`.

### 404

`404.php` bietet dieselben Wege wie der Kopf: Startseite, die vier Routen aus
dem Header-Contract und den Blog (`404_nav_home`, `404_nav_freelancer`,
`404_nav_tracking`, `404_nav_whitelabel`, `404_nav_solar`, `404_nav_blog`).
Entfallen sind `404_nav_audit` (Marktcheck als seitenweiter Einstieg) und
`404_nav_seo` (Anker, den die Zielseite nicht mehr hat).

Note for the Energy cluster: the footer no longer repeats the Marktcheck CTA.
The Marktcheck stays the cluster's primary action on
`/solar-waermepumpen-leadgenerierung/#marktcheck` and in
`template-parts/footer-cta.php`; the footer's job is the self-selection above.

## Migration checklist

When auditing an existing page:

1. Identify its query owner from `docs/seo/query-ownership.csv`.
2. Classify audience: Energy, direct project, agency, proof/information, mixed.
3. Keep the owning URL unless there is separate SEO evidence for a migration.
4. Replace only the CTA destination / copy that conflicts with this routing contract.
5. Preserve tracking attributes and give new actions explicit event names.
6. Check footer, sticky CTA, reusable partials and helper-generated links, not only the hero button.
7. Run repo drift checks before merge.

## Known migration hotspots

These areas must be audited because the old architecture used the Marktcheck broadly:

- `hu_get_request_analysis_url()` call sites outside Energy pages
- `nexus_get_primary_public_url_map()` keys whose names imply generic actions but currently resolve to the Marktcheck
- `template-parts/footer-cta.php`
- `template-parts/seo-subpage-sticky-cta.php`
- `single.php` and category/archive CTAs
- specialist service pages such as Server-Side Tracking
- `llms.txt` and dynamic `inc/llms-txt.php`
- Organization / WebSite / Service schema descriptions and offer catalogs

## Guardrail

If intent is unclear, do not guess based on the current business priority. Keep the page's SEO owner stable and prefer a neutral `Projekt anfragen` route until the page is explicitly classified.

## Die Anfrage-Website (freigegeben 02.10.2026)

Die Route verkauft ein konfigurierbares Website-Grundprodukt. Der Hero führt
mit `website_offer_hero_configure` in die Umfangswahl; er löst selbst keine
Projektanfrage aus. Reale Projektbelege stehen vor dem Rechner. Direkte
Anfrageziele liegen nach dem Proof, in der Rechner-Zusammenfassung, im Abschluss
und in der kontextuellen Sticky-Leiste:
`cta_website_offer_proof_project`,
`cta_website_offer_scope_project`,
`cta_website_offer_close_project` und
`cta_website_offer_sticky_project`.
Solange der Versuch Ersteinschätzung an ist, steht unter dem Rechner-Button
eine Zeile für Unentschlossene: `website_offer_ersteinschaetzung` führt über
`hu_first_assessment_url()` zur Ersteinschätzung (seit 16.10.2026).

Die drei `website_offer_scenario_1|3|5`-Hooks sind Abkürzungen für
Seitentyp-Mischungen, keine Pakete. Seit 06.10.2026 setzen sie
`kurz`, `standard` und `leistung` passend zur Gesamtseitenzahl.
Texterstellung, Design und Projektmodule bleiben bei einem Preset-Wechsel
erhalten. Tastaturfokus bleibt auf der aktivierten Auswahl; es gibt keinen
automatischen Scroll-/Fokuswechsel. Die Auswahl sendet keine Anfrage.

Der Browser übergibt `seiten`, `kurz`, `standard`, `leistung`, `art`,
`texte`, optional `design`/`design_layouts`, `tracking`, `crm` und
`dashboard`. Der Server prüft, dass Seitentypen und Gesamtseitenzahl
zusammenpassen, und berechnet Preis sowie Produktionszeit ausschließlich aus
dem Kanon neu. Alte Links ohne Seitentyp-Zähler bleiben kompatibel und werden
als Standardseiten interpretiert. Preis- oder Zeitwerte aus dem Browser werden
niemals als Angebotswerte übernommen. Der normalisierte Scope wird im
Kontaktformular, in beiden Mails und im CRM weitergeführt.

WebMCP-Ergänzung (18.10.2026): `calculate_website_quote` ist ausschließlich auf
der Produktseite verfügbar, wenn `document.modelContext.registerTool` unterstützt
wird. Optional sind zusätzliche `utility_pages`, `standard_pages`, `sales_pages`,
`art`, `texte`, `design`, `design_layouts`, `tracking`, `crm` und `dashboard`.
Eine Hauptseite ist enthalten; leere Optionen bedeuten eine Hauptseite mit
Basisgestaltung und eigenen Texten. Eingaben werden in JS strikt validiert.
Das Werkzeug nutzt dieselbe Kalkulation und denselben URL-Builder wie die UI,
liefert Nettopreis, Produktionszeit, offene Kosten/Prüfvorbehalte und `request_url`.
Es ändert keine Auswahl und sendet keine Anfrage. Der Link durchläuft den oben
beschriebenen Kontakt-/REST-/CRM-Vertrag mit serverseitiger Nachberechnung.
API-Anbindung nach `modern-web-guidance` Guide `agentic-javascript-tools` und
der aktuellen Chrome-Dokumentation zur Imperative API (16.10.2026).

Seit der CRO-Kürzung vom 06.10.2026 gibt es keinen eigenen frühen
Qualitätsblock, keinen PageSpeed-Prüflink und keinen interaktiven
Sieben-Punkte-Vergleich mehr. Die Kapitelzeile enthält nur Preis & Umfang,
Projekte und Fragen. E3 ist der einzige ausführliche Projektbeleg und führt
weiter in den Rechner. Lieferumfang und Erweiterungsdetails bleiben direkt beim
Konfigurator; danach folgen drei statische Qualitätsprinzipien, der kompakte
Ablauf und sechs FAQ. Direkte Wege im Abschluss:
`website_offer_close_mail` und `website_offer_close_tel`.
`focus=website` ist das gültige Projekt-Thema; alte
`focus=relaunch`-Links bleiben kompatibel.

Matomo: Kategorie `anfrage_website`, Aktionen `cta_click`,
`rechner_change` und `form_submit`; `toggle_durchleuchtung` ist mit dem
entfernten Vergleich retired. `form_submit` erst nach bestätigter erfolgreicher
Antwort.

## Entfernung der ehemaligen Asset-Struktur (2026-10-03)

Die ehemalige Asset-Registry, ihre Landingpages und ihr Dashboard sind entfernt.
Glossar-Einträge schließen weiterhin mit der Projektanfrage ab; sie sind keine
Energie-Akquise. Fachbegriffe erhalten passende Erklärseiten, operative Themen
führen zu bestehenden Leistungsseiten. Pakete ohne inhaltlichen Nachfolger und
Hub-Routen liefern 410; es gibt keine pauschale Umleitung auf Startseite oder
Marktcheck. GA4- und Performance-Marketing-Routen bleiben eigenständig unter
`inc/service-cluster-pages.php`. Vollständige Zuordnung:
`docs/decisions/asset-system-retirement.md`.

## Solar-Produktanfrage (08.10.2026)

Der Marktcheck bleibt der primäre Energie-Einstieg. Der Konfigurator der
Solar-Money-Page bietet zusätzlich `/kontakt/?type=project&focus=energy`
mit `products=photovoltaik,waermepumpe,speicher` (eine beliebige nicht leere
Teilmenge). Der Server validiert die Kennungen, entfernt Duplikate und
berechnet den Preis aus dem Pricing-Kanon; Browserpreise sind keine Quelle.
Die Auswahl bleibt in Formular, beiden Mails und CRM erhalten.
Sofortkontakt führt mit `focus=sofortkontakt` auf eine thematisch vorbereitete
Kontaktanfrage. Beide Wege sind Anfragen, keine kostenpflichtige Beauftragung.


### Solar-Inhaltsrouten nach Konsolidierung (2026-10-14)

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

## WordPress-Übernahme und Weiterentwicklung (Paket 3)

`/wordpress-website-uebernehmen/` erklärt das bestehende Angebot für fremden
WordPress-Bestand: Theme/Plugins, Updates/Backups/Zugänge und Ladezeit prüfen,
schriftlichen Befund mit Prioritäten und Festpreis für den nächsten Schritt
liefern. Der Check wird bei Beauftragung des Folgeprojekts verrechnet; der
Befund gehört dem Kunden. Reparaturen, Migrationen und neue Seiten sind separat.
Preis und Monatskontingente lesen den vorhandenen Preiskanon unverändert.
Keine Rufbereitschaft und keine garantierten Wartungsreaktionszeiten.

Die beiden Seiten-CTAs (`takeover_request_hero`, `takeover_request_close`) und
`home_offer_takeover` nutzen `type=project&focus=takeover`. Der neue Fokus ist
nur für Projektanfragen zulässig. PHP und der bestehende Themenwechsel lesen
dasselbe Briefing aus `nexus_get_contact_project_focus_copy()`; REST, CRM,
Aktivitätsverlauf und beide Mails übernehmen Fokus und Anlass. Der Endpunkt
bleibt unverändert. Anfrage und kostenpflichtige Beauftragung bleiben getrennt.
Der frühere Fokus `implementation_scope` bleibt mit seiner Bedeutung erhalten.

Die Hauptnavigation bleibt bei vier Punkten. Startseiten-Detail und ruhiger
Footer-Link erschließen die neue Seite. Das prominente Footer-Türregister
entfällt auf ihr zugunsten des eigenen Abschlusses. E3 wird als Arbeit an einer
bestehenden Website aus dem Referenzkanon gezeigt, ohne vertrauliche Kennzahlen
und ohne Link zur anonymisierten Zahlenfallstudie im Projektbeleg.

## Technisches SEO für WordPress (Paket 4)

Die neue Leistungsseite `/technisches-seo-wordpress/` beschreibt möglichen
Prüfumfang, Befund, getrennte Umsetzung und Abnahme. Preis, Seitenauswahl und
Termin werden vor Beauftragung vereinbart. Keine Verdoppelung des Übernahme-
Checks, keine Ranking- oder Indexierungszusage. Entscheidung und Beleggrenzen:
`docs/decisions/technical-seo-offer.md`.

`technical_seo_request_hero` und `technical_seo_request_close` nutzen den
bestehenden Kontaktfokus `type=project&focus=seo`. Briefing in PHP und JS aus
`nexus_get_contact_project_focus_copy()`; REST, CRM und Mails bleiben auf dem
bestehenden Vertrag. Die anderen zulässigen Typen des SEO-Fokus bleiben gültig.
Startseite: ruhiger Detail-Link `home_offer_technical_seo_detail` nach den
bestehenden Preiszeilen. Footer: `cta_footer_nav_technical_seo` im Verzeichnis,
keine weitere Hauptmenüposition. Das prominente Footer-Register entfällt auf
der Seite zugunsten ihres eigenen Abschlusses.

Der Fachartikel `/technisches-seo-performance-fundament/` behält URL und
informative Rolle. Sein `$seo_url` führt zur Leistungsseite; die direkten
Projekt-CTAs führen nun mit SEO-Fokus in den Kontakt. Bestehende Action-Namen
bleiben. Kostenantwort im sichtbaren FAQ und dessen Schema aus demselben Wert.
Der allgemeine öffentliche URL-Schlüssel `seo` bleibt aus Kompatibilitätsgründen
auf der lokalen Agenturseite; die neue Route heißt explizit `technical_seo`.
`/wordpress-seo-keine-anfragen/` bleibt mit seinem Conversion-Analyse-Einstieg
unverändert. Energie und Agenturen behalten ihre eigenen Anfragewege.


## Technische SEO-Artikel — Konsistenzkorrektur 30.10.2026

Die zentralen URL-Schlüssel `seo` und `cwv` führen auf
`/technisches-seo-wordpress/` beziehungsweise dessen Abschnitt `#pruefumfang`.
Artikel-Kontext und verwandte Inhalte nutzen diese Ziele für das technische
SEO-Angebot. `agentur` bleibt `/wordpress-agentur-hannover/`; lokale
Query-Ownership und White-Label-Wege ändern sich nicht.

Der Leitartikel `/technisches-seo-performance-fundament/` bezieht sichtbare
Hauptüberschrift, Suchmetadaten und Article-Identität aus
`hu_get_seo_cornerstone_identity()`. Der anonymisierte Fall liest die
Kostenwerte und deren zeitliche Einordnung aus `e3-proof-canon.php`.
