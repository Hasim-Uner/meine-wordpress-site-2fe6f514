# Live-Status: Tracking-Angebote

## `/ga4-tracking-setup/`

**`/ga4-tracking-setup/`** (`page-ga4.php`, virtuelle Cluster-Route):
Ein Grundprodukt für eine Website: Messplan, GTM/GA4, Consent-Anbindung,
Google Ads mit bis zu drei Haupt-Conversions sowie Abnahme/Übergabe.
Umfang, Preis und Lieferzeit bleiben aus
`hu_tracking_product_ladder()['measurement']`; `#stufe-1` bleibt als Anker,
`template-parts/tracking-ladder.php` (`#messleiter`) zeigt alle vier Stufen
mit Festpreis zur Einordnung (keine Paketwahl).
Entscheider- und Technik-Führung über interaktiven Hero-Signal-Prüfstand,
Vorher/Nachher-Vergleichsgraph (`#diagnose`), Dual-Perspektiv-Architekturpipeline
(`#architektur`, `Geschäftsführer-Sicht` / `Techniker-Sicht`), klickbaren
QA-Testfall-Prüfstand (`#pruefung`), 3-Klick-Stufen-Finder sowie progressive
GET-Domain-Übergabe (`?type=project&focus=tracking&url=…`) im Abschlussband
(`#anfrage`) via `ga4-tracking.js` (ohne Cookies, Storage oder Netzwerkanfragen).
`hu_align_tracking_product_schema_markup()` hält das `Service`-Schema mit allen
vier Offers aus `hu_tracking_ladder_offers()` synchron; gekürzte
SERP-Meta-Description in `seo-meta.php`; Route entkoppelt von
`design-system.css` und `wp-block-library`.
CTAs auf `/kontakt/?type=project&focus=tracking`.
Query-Owner für `conversion tracking einrichten lassen`. Ziel des Kopfpunkts „Tracking“, des
Tracking-Wegs im Fuß und der Station „Messung“ der Startseite (Route
`tracking_setup`).

## `/server-side-tracking-b2b/`

**`/server-side-tracking-b2b/`** (`page-server-side-tracking-b2b.php`):
Fachseite und Query-Owner für Server-Side Tracking mit eigenem Formular
(`contact-request`, `type=project`, `focus=tracking`). Der Hero trägt links
die Entscheider-Copy und rechts den graphit-dunklen Live-Routing-Monitor
(`First-Party-Routing-Prüfstand`, drei Szenarien: Safari/ITP, Meta Dedup,
Consent Gate). Darunter folgt das schwebende Register (`REG. 01–06`) mit
Scroll-Regie (`server-side-tracking.js`, `prefers-reduced-motion`).
Abschnitt `02` (`#pruefung`) zeigt den Signalverlust-Graph, die
vierstufige Budget-Orientierung aus `hu_tracking_product_ladder()`, den
interaktiven Paralleltest-Diff sowie den grafischen Belegverlauf aus
`hu_e3_metric( 'sst_effect' )` mit Vorher-nachher-Einordnung.
Service-Offers für Stufen 2–4 stammen aus `hu_tracking_ladder_offers()` und
verweisen im Seiten-Schema vollständig auf `/server-side-tracking-b2b/`;
`WebPage` in `inc/org-schema.php` setzt `mainEntity` auf `#service`.
Abschnitt `04` (`#vertiefung`) ersetzt die fünf früheren Akkordeons durch
sichtbare Dual-View-Blöcke (`Geschäftsführer-Sicht` / `Techniker-Sicht`)
mit sichtbaren `H2` für DSGVO und Anbieterwahl, Glossar-Links
(`attribution`, `consent-mode`, `data-layer`) sowie einem sichtbaren
Verweis auf `/server-side-tracking-gtm/`. Abschnitt `06` (`#anfrage`) steht
auf dunkler `.tafel` mit Problem-Quick-Chips vor `#contact-message` und
behält den `nexus/v1/contact-request`-Contract unverändert.
Der Marker `sst-product-page` hält den älteren JS-Template-Umbau fern;
die gemeinsame Sticky-Anfrageleiste bleibt aktiv.
Seitenweit verlinkt im Fuß als „Server-Side Tracking“ (Route
`tracking_b2b`). Beide Tracking-Seiten gelten als ein Kontext
(`hu_is_tracking_route_context()`). Die Route steht auf `system.css` plus
`server-side-tracking.css` und `server-side-tracking.js` ohne
`design-system.css` und ohne `--sst-*`/`--vp-*`-Tokens.

## Server-Side Tracking Kosten · 06.12.2026

Der Theme-Stand legt `/server-side-tracking-kosten/` als WordPress-Entwurf an.
Die redaktionelle Freigabe und Veröffentlichung erfolgen im WordPress-Editor.
Sobald der Beitrag öffentlich ist, verweisen die beiden Tracking-Angebotsseiten
auf den Kostenvergleich. Eine einmalige Migration ersetzt den Abschnitt
„Was die Umsetzung kostet“ im GTM-Leitfaden durch den Verweis auf den Artikel.
Der GTM-Leitfaden bleibt unter seinem bisherigen Pfad erreichbar.
