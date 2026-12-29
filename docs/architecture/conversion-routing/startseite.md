# Conversion Routing: Startseite und Personenseite

Regeln und Routentabelle: [CONVERSION_ROUTING](../CONVERSION_ROUTING.md).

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
ist, führen eine leise Zeile unter den Hero-Aktionen
(`home_hero_ersteinschaetzung`), Fall, Preisabschluss und Seitenabschluss zur
kostenlosen Ersteinschätzung; Preisabschluss und Seitenabschluss als URL-Feld (GET an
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
Schalter aus: Kopf, Hero und Fall führen zur Projektanfrage; die Hero-Zeile, die
Ersteinschätzungs-Tafel bei den Preisen und ihre Abschlusskarte entfallen.
Auf der Kontaktseite und bei den Mails gelten die bestehenden Kanon-Verträge.
Die Umbauentscheidung ersetzt die bisherige Einfrierung der Homepage;
vorherige und spätere Versuchsdaten werden getrennt betrachtet. Die neue
Hypothese wird sechs Wochen ab Livegang geprüft, siehe
`docs/experimente/ersteinschaetzung.md`.

Routing, Inhalte, Weiterleitung, Analytics-Zuordnung und Nachkontrolle:
`docs/decisions/homepage-freelancer-konsolidierung.md`.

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
