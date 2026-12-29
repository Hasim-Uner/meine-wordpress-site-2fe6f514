# Conversion Routing Architecture

Status: Code-Vertrag, aktualisiert 2026-10-19.
Live-Abnahme und Prüfgrenzen: `docs/architecture/LIVE_STATUS.md`.

This document separates **SEO ownership** from **conversion routing**. It exists to prevent a recurring failure mode: sending every page to the same funnel or moving a ranking query owner merely because another page has the preferred CTA.

## Details je Fläche

Nur die Datei lesen, die zur Aufgabe gehört; `npm run -s context -- /route/` nennt den Abschnitt.

| Fläche | Datei |
| --- | --- |
| Kopf, Angebotsnavigation, Fuß, 404 | [header-footer](conversion-routing/header-footer.md) |
| `/`, `/hasim-uener/` | [startseite](conversion-routing/startseite.md) |
| Vorhaben, Fokus und Produktkontext auf `/kontakt/` | [kontakt](conversion-routing/kontakt.md) |
| Tracking, Landingpage, Anfrage-Website, Übernahme, technisches SEO | [angebote](conversion-routing/angebote.md) |
| Solar-Produktanfrage und Solar-Inhaltsrouten | [solar](conversion-routing/solar.md) |
| Artikel mit Projektanlass, Cornerstones, Glossar | [artikel](conversion-routing/artikel.md) |
| Referenzen, Ergebnisse-Weiterleitung | [nachweise](conversion-routing/nachweise.md) |

## Core rule

**Search intent -> owning page -> next best action.**

Not:

**Search intent -> whichever landing page is currently the main sales focus.**

A page can remain the canonical SEO destination for its query while its CTA routes to a different next step.

## Commercial routes

| Route | Primary audience / intent | Page role | Primary CTA | Secondary CTA / bridge |
| --- | --- | --- | --- | --- |
| `/` | Brand and direct WordPress/Freelancer intent | Homepage and direct WordPress money page | `Projekt anfragen` in header and hero; offer-specific project requests in price rows. With the Ersteinschätzung experiment on, a quiet text line below the hero actions, case, the assessment card after offers and page close keep it as fallback; card and close use a URL field that prefills `/kontakt/?focus=ersteinschaetzung&url=…` | Scope/prices, proof / White-Label / Solar / tracking specialist |
| `/wordpress-freelancer-hannover/` | Retired direct-client route | 301 to `/`; excluded from sitemap | Homepage takes over content and query ownership | Legacy content anchors remain on `/` |
| `/whitelabel-retainer/` | Agencies seeking delivery capacity | Agency money page | White-Label request form (`?case=aufgabe` / `?case=angebotsphase` / `?case=vormerken`) or scoped first project | 30-minute call / proof |
| `/solar-waermepumpen-leadgenerierung/` | Solar, heat-pump and storage businesses | Energy vertical money page | Free Marktcheck for cold intent (since 2026-10-22); configurator for the enquiry system from 9.900 € | Sofortkontakt routes to the separate contact path; Solar proof / case study |
| `/server-side-tracking-b2b/` | Server-Side Tracking commercial intent | Specialist tracking money page (route `tracking_b2b`); linked as „Server-Side Tracking“, never as plain „Tracking“ | Tracking project request / scope clarification | White-Label bridge for agencies |
| `/webdesign-hannover/` | Unternehmen in der Region Hannover | Gestaltung und Relaunch | `/kontakt/?type=project&focus=website` | Umfangsrechner auf dem Website-Angebot |
| `/woocommerce-agentur-hannover/` | Händler in der Region Hannover | WooCommerce | Shop-Projekt anfragen → `/kontakt/?type=project&focus=woocommerce` (Projektanfrage, Vorhaben Website vorgewählt, sendet `woocommerce` an Mail und CRM; seit 23.12.2026) | Übernahme-Check |
| `/ga4-tracking-setup/` | Tracking purchase intent: GA4/GTM setup, consent, ads conversions | Tracking offer page; target of the header item „Tracking“ and the footer way (route `tracking_setup`) | `Tracking-Projekt anfragen` → `/kontakt/?type=project&focus=tracking` | Tracking specialist / project evidence |
| `/performance-marketing/` | B2B companies running Google Ads or Meta | Paid-demand money page (measurement → landing page → budget) | `Ausgangslage prüfen lassen` → `/kontakt/?type=project&focus=kampagnen` | Tracking setup, landing page offer (`/landingpage-erstellen-lassen/`, `perf_to_landingpage_offer`; the former `perf_to_landingpages` → `/#angebot-funnel` is retired), case study; performance agencies → White-Label task (`?type=whitelabel&case=aufgabe`) |
| `/online-marketing-freelancer/` | Companies that need one person for website, ads and measurement every month (`online marketing freelancer`) | Ongoing care with a fixed monthly scope and price (route `online_marketing_freelancer`, since 2026-12-29) | `Betreuung anfragen` → `/kontakt/?type=project&focus=kampagnen` (`cta_omf_hero_request`, `cta_omf_scope_request`, `cta_omf_close_request`); no form on the page | Fixed-price offers for new builds (`omf_to_*`), campaign care alone (`omf_to_performance`), case study (`omf_proof_case`); agencies → White-Label (`omf_to_whitelabel`). Inbound: `/performance-marketing/#betreuung` (`perf_to_omf`) and footer. No footer door register |
| `/landingpage-erstellen-lassen/` | Direct clients who need one page for one offer (`landingpage erstellen lassen`) | Fixed-price product page (route `landingpage`, since 2026-09-26) | `Landingpage anfragen` → form on the page (`#anfrage`, `type=project`, `focus=landingpage`, since 2026-12-25; `cta_lp_offer_hero_project`, `cta_lp_offer_scope_project`, `cta_lp_offer_close_project`) | Anfragestrecke (`landingpage_to_anfragestrecke`), website offer, tracking setup and conversion analysis as separate products, case study (`lp_offer_proof_case`); agencies → White-Label (`lp_offer_hero_whitelabel`, now below the price steps). Retired 2026-12-25: `lp_offer_hero_to_scope`, `lp_offer_proof_pagespeed`, `lp_offer_reference_open` |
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

On both provider decision articles, the context box follows the calculator and is labelled as an own offer. Its primary CTA goes to `/solar-waermepumpen-leadgenerierung/#sofortkontakt` for businesses already buying leads, the secondary CTA remains the Marktcheck; the calculator directly above the box ends with the Marktcheck CTA. Other Energy-cluster routes retain the Marktcheck as their primary destination.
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
