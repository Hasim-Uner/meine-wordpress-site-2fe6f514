# Conversion Routing: Angebotsseiten

Regeln und Routentabelle: [CONVERSION_ROUTING](../CONVERSION_ROUTING.md).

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
| `/performance-marketing/` | Kampagnenaufbau und Betreuung (`#betreuung`), dazu Conversion-Tracking, Server-Side mit Meta und Landingpage als Startkosten (`#start`, Summen aus `hu_campaign_prices()`) | `/kontakt/?type=project&focus=kampagnen` |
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
Ein fiktives Musterbeispiel führt vom Stichpunkt bis zur Anfrage. Preis,
Lieferzeit, Abnahmepunkte, Mitwirkung und Grenzen stehen sichtbar auf der Seite.

Die Angebotsseite selbst fragt seit 2026-12-25 über ihr eigenes Formular an
(`#anfrage`). Alle direkten Landingpage-Anfragen, einschließlich der Angebotszeilen auf
Homepage, Website- und Conversion-Seite, verwenden `type=project` und
`focus=landingpage`. Der Kontaktablauf übernimmt „WordPress-Landingpage für
ein Angebot“ als eigenes Thema; die bisherigen Action-Namen bleiben erhalten.
Eine Analyse einer bestehenden Strecke bleibt
`type=analysis&focus=conversion`.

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
Die Zeile für Unentschlossene unter dem Rechner-Button
(`website_offer_ersteinschaetzung`) entfällt mit dem Ende des Versuchs
Ersteinschätzung; sie erscheint nur bei wieder eingeschaltetem Schalter.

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

## Entfernung der ehemaligen Asset-Struktur (2026-10-03)

Die ehemalige Asset-Registry, ihre Landingpages und ihr Dashboard sind entfernt.
Glossar-Einträge schließen weiterhin mit der Projektanfrage ab; sie sind keine
Energie-Akquise. Fachbegriffe erhalten passende Erklärseiten, operative Themen
führen zu bestehenden Leistungsseiten. Pakete ohne inhaltlichen Nachfolger und
Hub-Routen liefern 410; es gibt keine pauschale Umleitung auf Startseite oder
Marktcheck. GA4- und Performance-Marketing-Routen bleiben eigenständig unter
`inc/service-cluster-pages.php`. Vollständige Zuordnung:
`docs/decisions/asset-system-retirement.md`.
