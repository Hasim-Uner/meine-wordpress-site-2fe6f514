# Conversion Routing: Kopf, Fuß und 404

Regeln und Routentabelle: [CONVERSION_ROUTING](../CONVERSION_ROUTING.md).

## Offer navigation

`hu_offer_header()` in `inc/funnel-doors.php` defines the sections and enquiry
destination for each participating offer. Both header menus use the same anchors.
The header follows the service's contact focus, including analysis for CRO and
the local form at `#anfrage` for Server-Side Tracking. The website calculator
synchronizes both header links with the selected scope. The homepage, editorial
pages, dedicated Solar and White-Label headers and footer keep their own routing.

## Header (seit 2026-10-01: Türen)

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
| Portal-Einordnung Aroundhome (bis Messende 03.01.2027) | leser | Sofortkontakt | Sofortkontakt-Setup | `/kontakt/?type=project&focus=sofortkontakt` | `nav_header_door_sofortkontakt` |
| `/wordpress-projekte-auslagern/` | leser | Test-Sprint anfragen | Sprintpreis | `/whitelabel-retainer/#aufgabe` | `nav_header_door_whitelabel` |
| B2B-Kampagnenratgeber (`hu_is_b2b_campaign_article`) | leser | Projekt anfragen | kein Betrag | `/kontakt/?type=project` | `nav_header_project` |
| Übrige Beiträge, Dossier „Leadgenerierung“, auch Checkfox | leser | Marktcheck | Marktcheck-Preis | `…/#marktcheck` | `nav_header_door_marktcheck` |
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

## Footer: Türregister (seit 2026-10-01)

Seit 2026-12-25 ist der Fuß ein dunkler Abschluss (`.fuss--strecke`): Türregister,
Kontakt mit großer Mailadresse, Verzeichnis als Linie mit vier Stationen,
Schlusszeile. Seiten in laufender SEO-Messung zeigen bis zu ihrem Stichtag
`template-parts/site-footer-bisher.php`; Routen und Daten stehen in
`hu_footer_bisher_bis()` (`inc/footer-uebergang.php`), der Wechsel geschieht am
Folgetag von selbst. Sind alle Daten vorbei, beide Dateien entfernen.

Quelle: `hu_get_site_footer_navigation_contract()` in
`blocksy-child/inc/commercial-routing.php` (Wege, Selbstauskunftssätze,
Türschlüssel) und `hu_funnel_doors()` in `blocksy-child/inc/funnel-doors.php`
(Bezeichnung und Ziel), gerendert von `template-parts/site-footer.php`.
Der Fuß trägt keinen Sammel-CTA. Er fragt, wer der Besucher ist, in derselben
Reihenfolge wie der Kopf, und führt jeden Weg auf seine Türen statt auf eine
Landingpage. Die drei Wege folgen Leistungen und Agenturen. Kopfzeile des Registers: „Welcher Weg passt?“. Die Antwortzusage
(`hu_response_promise()`) steht im Kontaktblock.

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

„Hannover & Solar“ bündelt im Verzeichnis die lokalen Seiten, das eigene
Anfragesystem und die laufende Meta-Ads-Betreuung. Die PV-Fallstudie belegt die Arbeit für alle
Routen und bleibt deshalb unter „Profil & Belege“. Das
Türregister enthält nur Projekt, Tracking und Agenturen. Der Kopf zeigt den
Marktcheck weiterhin ausschließlich im Energie-Kontext.

Darunter der Kontaktblock (Etikett „Kontakt“): Mailadresse groß, „Kontaktformular“
als einzige Schaltfläche, auf `/kontakt/` leise und mit `aria-current="page"`:

| Direct path | Destination | Event |
|---|---|---|
| E-Mail | `mailto:` the canonical address | `cta_footer_mail` |
| Telefon | `tel:` the canonical number | `cta_footer_tel` |
| Kontaktformular | `/kontakt/` | `cta_footer_form` |
| LinkedIn (Profil, neuer Tab, `rel="me"`) | `https://www.linkedin.com/in/hasim-uener/` | `cta_footer_linkedin` (Category `trust`) |

Der KI-Assistent hat im Fuß keinen eigenen Eintrag. Sein Knopf bleibt dort
sichtbar, rund und ohne Frage; die Schlusszeile lässt ihm rechts seine Ecke
(Details `docs/architecture/CHAT_ASSISTANT.md`).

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
| Marketing & Messung | Technisches SEO | `/technisches-seo-wordpress/` | `cta_footer_nav_technical_seo` | `navigation` |
| Marketing & Messung | Google Ads Betreuung | `/performance-marketing/` | `cta_footer_nav_performance_marketing` | `navigation` |
| Marketing & Messung | Online Marketing Freelancer | `/online-marketing-freelancer/` | `cta_footer_nav_online_marketing_freelancer` | `navigation` |
| Marketing & Messung | Conversion-Tracking | `/ga4-tracking-setup/` | `cta_footer_nav_tracking` | `navigation` |
| Marketing & Messung | Server-Side Tracking | `/server-side-tracking-b2b/` | `cta_footer_nav_server_side_tracking` | `navigation` |
| Marketing & Messung | Conversion-Optimierung | `/conversion-optimierung/` | `cta_footer_nav_conversion` | `navigation` |
| Hannover & Solar | Webdesign Hannover | `/webdesign-hannover/` | `cta_footer_nav_webdesign_local` | `navigation` |
| Hannover & Solar | WordPress Agentur Hannover | `/wordpress-agentur-hannover/` | `cta_footer_nav_agentur_local` | `navigation` |
| Hannover & Solar | Eigenes Anfragesystem | `/solar-waermepumpen-leadgenerierung/` | `cta_footer_nav_energy` | `navigation` |
| Hannover & Solar | Meta Ads für PV-Betriebe | `/meta-ads-solar-betreuung/` | `cta_footer_nav_meta_ads_solar` | `navigation` |
| Profil & Belege | Über mich | `/hasim-uener/` | `cta_footer_nav_about` | `navigation` |
| Profil & Belege | Referenzen | `/referenzen/` | `cta_footer_nav_references` | `trust` |
| Profil & Belege | PV-Fallstudie | `/case-study-solar-leadgenerierung/` | `cta_footer_nav_case_study_proof` | `trust` |
| Profil & Belege | Blog | `/blog/` | `cta_footer_nav_insights` | `navigation` |
| Profil & Belege | Glossar | `/glossar/` | `cta_footer_nav_glossary` | `navigation` |

Rechtliches steht seit 2026-10-30 nicht mehr als Verzeichnisgruppe, sondern im
Contract-Schlüssel `legal` und in der Schlusszeile neben „© Jahr Haşim Üner ·
WordPress-Entwickler“ und der Anschrift (`nav.recht`, `aria-label="Rechtliches"`).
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
Ankertext zurück; `/performance-marketing/` hatte bis dahin gar keinen. Der
Linktext heißt seit 2027-01-01 „Google Ads Betreuung“; gemessene Seiten mit dem
bisherigen Fuß zeigen bis zum Stichtag „Performance Marketing“. `cta_footer_nav_tracking` bleibt dem Link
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

## 404

`404.php` bietet dieselben Wege wie der Kopf: Startseite, die vier Routen aus
dem Header-Contract und den Blog (`404_nav_home`, `404_nav_freelancer`,
`404_nav_tracking`, `404_nav_whitelabel`, `404_nav_solar`, `404_nav_blog`).
Entfallen sind `404_nav_audit` (Marktcheck als seitenweiter Einstieg) und
`404_nav_seo` (Anker, den die Zielseite nicht mehr hat).

Note for the Energy cluster: the footer no longer repeats the Marktcheck CTA.
The Marktcheck stays the cluster's primary action on
`/solar-waermepumpen-leadgenerierung/#marktcheck` and in
`template-parts/footer-cta.php`; the footer's job is the self-selection above.
