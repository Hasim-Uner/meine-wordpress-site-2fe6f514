<?php
/**
 * Homepage: canonical WordPress Freelancer money page.
 *
 * Die Seite ist die Strecke, die sie verkauft: Eine Messlinie laeuft in der
 * Randspalte vom Hero bis zum Anfrageblock und fuellt sich beim Lesen.
 * startseite-strecke.js sendet und speichert nichts (erzwungen ueber
 * scripts/canon-forbidden-values.txt, Regel strecke-js-privat). Das
 * Besuchsprotokoll im Hero ist seit dem 19.11.2026 entfallen; an seiner
 * Stelle steht das Portrait.
 *
 * Ohne JavaScript steht alles: Linie statisch, Stationen nativ bedienbar.
 * Balken wachsen beim Sichtkontakt; bei reduzierter Bewegung folgt nur die
 * Linie dem Scrollstand.
 *
 * Fakten (Preise, Antwortzeit, Kontakt, Fallzahlen, Referenzen) kommen aus
 * inc/canon/. Hier steht keine Zahl als Text.
 *
 * @package Blocksy_Child
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$routes         = hu_get_commercial_route_map();
$contact_url    = $routes['project_request'];
$whitelabel_url = $routes['whitelabel'];
$energy_url     = $routes['energy'];
$tracking_url   = $routes['tracking_setup'];
$website_url    = $routes['website'];
$landing_url    = $routes['landingpage'];
$conversion_url = $routes['conversion'];
$campaign_url   = home_url( '/performance-marketing/' );
$about_url      = $routes['about'];
$shop_url       = home_url( '/woocommerce-agentur-hannover/' );
$webdesign_url  = home_url( '/webdesign-hannover/' );
$own_shop_url   = hu_get_commercial_route( 'references' ) . '#eigener-shop';
$github_url     = 'https://github.com/Hasim-Uner/meine-wordpress-site-2fe6f514';
$psi_url        = 'https://pagespeed.web.dev/analysis?url=' . rawurlencode( home_url( '/' ) );
$img_uri        = get_stylesheet_directory_uri() . '/assets/img/';
$film_uri       = get_stylesheet_directory_uri() . '/assets/video/startseite/erklaervideo-berger';

// Betrag und Einheit bleiben in einer Zeile: "490" am Zeilenende und "€" am
// naechsten Anfang liest sich als zwei Angaben.
$fest           = static function ( $value ) {
	return str_replace( [ ' €', ' %' ], [ "\u{00A0}€", "\u{00A0}%" ], (string) $value );
};
$response_short = hu_response_promise_short();
$website_price  = $fest( hu_freelancer_website_price() );
// Ein Tracking-Produkt: der Einstieg liest den abgegrenzten Kernumfang.
// Technische Erweiterungen werden auf der Produktseite nach Bedarf erklaert.
$tracking_offer = hu_tracking_product_ladder()['measurement'];
$tracking_price = $fest( $tracking_offer['price'] );
$takeover_price = $fest( hu_freelancer_takeover_check_price() );
$landing_price  = $fest( hu_landingpage_price() );
$campaign_price = array_map( $fest, hu_campaign_prices() );
$strecke_price  = $fest( hu_anfragestrecke_price() );
$strecke_crm    = $fest( hu_anfragestrecke_price( true ) );
$seo_price      = $fest( hu_seo_finding_price() );
$analysis_price = $fest( hu_analysis_price() );
$retainer       = $fest( hu_freelancer_retainer_display() );
$shop_price     = $fest( hu_format_eur( HU_WOOCOMMERCE_SHOP_MIN ) );
$shop_care      = $fest( hu_maintenance_price( true ) );
$care_price     = $fest( hu_maintenance_price() );
$extra_page     = $fest( hu_freelancer_website_extra_page_price() );
// Eigener Shop (Shopify, Betreiberangaben mit Fussnote auf /referenzen/).
// Die Kaufquote ist eine rueckblickende Schaetzung und bleibt auf /referenzen/.
$own_shop       = array_diff_key( hu_own_shop_results(), [ 'Conversion-Rate' => true ] );
$own_shop_drop  = $fest( hu_own_shop_cpo_reduction_display() );

$e3          = hu_e3_canon();
$e3_case_url = $e3['url'];
$cpl_before = (float) hu_e3_metric( 'cpl_before', 'value' );
$cpl_after = (float) hu_e3_metric( 'cpl_after', 'value' );
$cpl_ratio = $cpl_before > 0 ? min( 1, $cpl_after / $cpl_before ) : 0;
// Minuszeichen U+2212, nicht der Bindestrich: Die Zahl ist ein Messwert.
$cpl_drop    = $fest( sprintf( '−%s %%', hu_e3_metric( 'cpl_reduction', 'value' ) ) );

// Grosse Mono-Zahlen: Die Einheit steht kleiner und ohne Monospace-Luecke
// daneben. Gibt escaptes HTML zurueck.
$zahl = static function ( $value ) {
	if ( preg_match( '/^(.*?)[\s\x{00A0}]*(%|€)$/u', (string) $value, $teile ) ) {
		return esc_html( $teile[1] ) . '<span class="st-einheit">' . esc_html( $teile[2] ) . '</span>';
	}
	return esc_html( (string) $value );
};

$project_link = static function ( $focus ) {
	return hu_get_contact_intake_url( 'project', $focus );
};

/*
 * Beendeter Versuch "Kostenlose Ersteinschaetzung" (Schalter und Texte im Kanon).
 * Aus (Standard): Projektanfrage ist der einzige Weg; die Karte nach den
 * Angeboten und die zweite Karte im Abschluss entfallen.
 * An (Rueckweg): Ersteinschaetzung in Fall, nach den Angeboten und im Abschluss.
 */
$first_assessment_on = hu_first_assessment_enabled();
// Projektanfrage ist das Hauptziel; die Ersteinschaetzung ist das Auffangnetz.
$project_cta_class   = 'tun';
$assessment_url      = $first_assessment_on ? hu_first_assessment_url() : $contact_url;
$assessment_label    = $first_assessment_on ? hu_first_assessment_text( 'cta' ) : 'Projekt anfragen';
// Gefuellt ist nur die Projektanfrage. Die Ersteinschaetzung steht als stiller
// Button daneben; ist der Versuch aus, fuehrt dieselbe Stelle zur Anfrage.
$assessment_class    = $first_assessment_on ? 'tun still' : 'tun';

/*
 * Ersteinschaetzung als URL-Feld: Die Adresse geht per GET an /kontakt/,
 * dort fuellt page-kontakt.php das Feld vor. Bewusst type="text" mit
 * inputmode="url": "beispiel.de" ohne Schema soll ohne JavaScript durchgehen;
 * /kontakt/ ergaenzt https:// serverseitig.
 */
$url_form = static function ( $form_id, $track_action, $track_section, $button_class = 'tun' ) {
	$contact_url = function_exists( 'nexus_get_contact_url' ) ? nexus_get_contact_url() : home_url( '/kontakt/' );
	ob_start();
	?>
	<form class="st-urlform" action="<?php echo esc_url( $contact_url ); ?>" method="get">
		<input type="hidden" name="focus" value="<?php echo esc_attr( hu_first_assessment_key() ); ?>">
		<label class="st-urlform__label" for="<?php echo esc_attr( $form_id ); ?>">Ihre Website</label>
		<span class="st-urlform__zeile">
			<input class="st-urlform__feld" id="<?php echo esc_attr( $form_id ); ?>" name="url" type="text" inputmode="url" autocomplete="url" spellcheck="false" autocapitalize="off" placeholder="https://ihre-website.de" required>
			<button class="<?php echo esc_attr( $button_class ); ?>" type="submit" data-track-action="<?php echo esc_attr( $track_action ); ?>" data-track-category="lead_gen" data-track-section="<?php echo esc_attr( $track_section ); ?>"><?php echo esc_html( hu_first_assessment_text( 'submit' ) ); ?> <span class="pf" aria-hidden="true">→</span></button>
		</span>
	</form>
	<?php
	return (string) ob_get_clean();
};

/*
 * Sechs Stationen einer Anfrage. Dieselben Namen wie die Marken auf der
 * Linie. Jede Station: Bruchstelle in einem Satz, dann was dort bricht,
 * was ich baue und, wo es einen gibt, der Beleg auf dieser Seite.
 */
$stations = [
	[
		'slug'   => 'klick',
		'name'   => 'Klick',
		'teaser' => 'Sie werden gefunden, nur nicht von Kunden.',
		'bricht' => 'Die Website wird für Fragen gefunden, die nicht zu Ihrem Angebot passen. Mehrere Seiten erklären dieselbe Aufgabe, ohne einen klaren nächsten Schritt. Nach einem Relaunch ohne Weiterleitungen laufen alte Links und Suchergebnisse ins Leere.',
		'baue'   => 'Eigenständige Seiten für unterschiedliche Suchintentionen und Käuferfragen, passende interne Links, saubere Titel und Canonicals sowie einen Weiterleitungsplan für alte URLs.',
		'beleg'  => [ 'text' => 'Titel, Canonical und Schema dieser Seite prüft die CI bei jeder Änderung.', 'url' => '#pruefstand', 'label' => 'Zum Prüfstand', 'hook' => 'home_station_pruefstand' ],
	],
	[
		'slug'   => 'seite',
		'name'   => 'Seite',
		'teaser' => 'Das Angebot steht zu weit unten.',
		'bricht' => 'Die Seite braucht auf dem Handy mehrere Sekunden. Das Angebot steht unter drei Absätzen Einleitung, ein Preis fehlt. Wer zwei Anbieter vergleicht, liest dort weiter, wo die Antwort schneller kommt.',
		'baue'   => 'WordPress-Seiten, die auf dem Handy schnell stehen. Angebot, Preis und Beleg kommen in dieser Reihenfolge. Die Inhalte pflegt Ihr Team selbst im Editor.',
		'beleg'  => [ 'lcp' => true ],
	],
	[
		'slug'   => 'formular',
		'name'   => 'Formular',
		'teaser' => 'Ein Interessent hat geschrieben, und Ihr Vertrieb weiß nichts davon.',
		'bricht' => 'Das Formular fragt mehr ab, als für eine erste Antwort nötig ist. Oder es sendet, aber die Mail landet im Spam, weil der Server nicht als Absender berechtigt ist.',
		'baue'   => 'Formulare mit so wenigen Pflichtfeldern wie möglich und Fehlermeldungen direkt am Feld. Der Versand ist über SPF und DKIM abgesichert, und die Danke-Seite sagt, was als Nächstes passiert.',
		'beleg'  => [],
	],
	[
		'slug'   => 'messung',
		'name'   => 'Messung',
		'teaser' => 'Sie zahlen für Werbung und wissen nicht, welche Kunden bringt.',
		'bricht' => 'Eine Conversion auf jedem Aufruf der Danke-Seite kann Neuladen mehrfach zählen. Einwilligung, Zählweise und fehlende Herkunftsdaten erklären weitere Abweichungen. Ohne dokumentierte Messlogik ist unklar, was die Zahlen bedeuten.',
		'baue'   => sprintf( 'Einen Messplan mit GA4, Google Tag Manager und Consent Mode. Jede Conversion wird mit einem Testfall abgenommen und protokolliert. %s ab %s netto.', $tracking_offer['name'], $tracking_price ),
		'beleg'  => [ 'url' => $tracking_url, 'label' => 'Tracking-Setup im Detail', 'hook' => 'home_proof_tracking_page' ],
	],
	[
		'slug'   => 'crm',
		'name'   => 'CRM',
		'teaser' => 'Ihr Vertrieb ruft zurück, ohne zu wissen, woher der Kunde kommt.',
		'bricht' => 'Die Anfrage landet als E-Mail in einem Sammelpostfach. Die Quelle fehlt, der Vertrieb tippt sie ab, und ob jemand zurückgerufen hat, steht nirgends.',
		'baue'   => 'Die Übergabe der Anfrage mit Formularinhalt und verfügbarer Quelle oder Kampagne in Ihr CRM, wenn vereinbart. Vor dem Livegang verfolge ich eine Testanfrage bis dorthin.',
		'beleg'  => [ 'text' => 'Im dokumentierten B2B-Fall reicht die Strecke bis ins CRM und von dort zurück an die Werbekonten.', 'url' => '#arbeiten', 'label' => 'Zum Fall', 'hook' => 'home_station_fall' ],
	],
	[
		'slug'   => 'auftrag',
		'name'   => 'Auftrag',
		'teaser' => 'Niemand weiß, welche Anfrage zum Auftrag wurde.',
		'bricht' => 'Nach dem Absenden kommt eine Standardmail ohne Termin. Wer nichts hört, schreibt den nächsten Anbieter an. Und ob aus einer Anfrage ein Auftrag wurde, erfährt die Werbung nie. Also lernt sie, Formulare zu füllen, statt Kunden zu finden.',
		'baue'   => 'Eine Bestätigung, die sagt, wer die Anfrage liest und bis wann eine Antwort kommt. Wenn vereinbart, meldet das CRM zurück, welche Anfrage zum Auftrag wurde, damit Kampagnen auf Aufträge optimieren.',
		'beleg'  => [ 'text' => sprintf( 'Meine eigene Zusage: Antwort %s.', $response_short ), 'url' => '#anfrage', 'label' => 'Zum Ende der Strecke', 'hook' => 'home_station_anfrage' ],
	],
];

/*
 * Neubau: drei Karten mit Kanonpreis. Die ids hier und in $offer_lines sind
 * die Anker der Angebote im Service-Schema (inc/schema-positioning.php);
 * scripts/lint-entity-crawler-signals.php prueft, dass jeder Schema-Anker
 * hier als 'id' => '…' steht.
 *
 * 'detail' ist die Produktseite zur Vertiefung (Sub-CTA neben der Anfrage). Sie
 * traegt den Umfang; die Zeile bleibt kurz.
 */
$chip_tones = [
	'Website'           => 'bau',
	'Relaunch'          => 'qualitaet',
	'Weiterleitungen'   => 'qualitaet',
	'WooCommerce'       => 'bau',
	'Kasse'             => 'bau',
	'Testkauf'          => 'qualitaet',
	'Kaufmessung'       => 'messung',
	'Landingpage'       => 'bau',
	'Anfrageformular'   => 'vertrieb',
	'Abnahme'           => 'qualitaet',
	'Vorqualifizierung' => 'vertrieb',
	'Messung'           => 'messung',
	'CRM'               => 'vertrieb',
];

$offers = [
	[
		'id' => 'angebot-website',
		'nr'      => '01',
		'tags'    => 'Website · Relaunch · Weiterleitungen',
		'title'   => 'WordPress-Website und Relaunch',
		'price'   => sprintf( 'ab %s', $website_price ),
		'situation' => 'Sie möchten Ihren Betrieb und seine Leistungen auf einer eigenen Website vorstellen.',
		'price_note' => 'netto · ' . $fest( hu_freelancer_website_scope_display() ),
		'text'    => 'Eine schnelle Website, die Ihr Team selbst pflegt. Sie prüfen alles vor dem Livegang. Beim Relaunch leite ich bisherige Adressen weiter, damit alte Links und Suchergebnisse weiter funktionieren. Ich baue mit Ihren fertigen Texten, neue Texte können Sie dazubuchen.',
		'request' => $project_link( 'website' ),
		'hook'    => 'home_offer_relaunch',
		'cta'     => 'Website-Projekt anfragen',
		'detail'  => [ 'url' => $website_url, 'hook' => 'home_offer_website_detail' ],
		'proof'   => [ 'url' => $webdesign_url, 'hook' => 'home_offer_website_samples', 'label' => 'Arbeitsproben ansehen' ],
	],
	[
		'id' => 'angebot-shop',
		'nr'      => '02',
		'tags'    => 'WooCommerce · Kasse · Testkauf · Kaufmessung',
		'title'   => 'WooCommerce-Shop',
		'price'   => sprintf( 'ab %s', $shop_price ),
		'situation' => 'Sie möchten online verkaufen und wissen, was nach Werbung pro Bestellung übrig bleibt.',
		'price_note' => sprintf( 'netto · Neubau oder Relaunch · Shop-Wartung %s im Monat', $shop_care ),
		'text'    => 'Wir klären Sortiment, Versand und Zahlarten. Ich baue Produktseiten, Warenkorb und Kasse und teste den Kauf vor dem Start bis zur Bestätigung. Gemessene Käufe gleiche ich mit echten Bestellungen ab, damit Ihre Anzeigen auf Umsatz optimieren.',
		'request' => $project_link( 'woocommerce' ),
		'hook'    => 'home_offer_shop',
		'cta'     => 'Shop-Projekt anfragen',
		'detail'  => [ 'url' => $shop_url, 'hook' => 'home_offer_shop_detail', 'label' => 'Kaufweg im Shop durchklicken' ],
	],
	[
		'id' => 'angebot-landingpage',
		'nr'      => '03',
		'tags'    => 'Landingpage · Anfrageformular · Abnahme',
		'title'   => 'Landingpage für ein Angebot',
		'price'   => $landing_price,
		'situation' => 'Sie möchten Anfragen für ein bestimmtes Angebot gewinnen.',
		'price_note' => 'netto · Festpreis',
		'text'    => 'Sie liefern die Fakten zu Ihrem Angebot. Ich entwickle das Konzept, schreibe den Text und baue die Seite mit Anfrageformular. Sie geben zuerst den Text und dann die fertige Seite frei.',
		'request' => $project_link( 'landingpage' ),
		'hook'    => 'home_offer_landingpage',
		'cta'     => 'Landingpage anfragen',
		'detail'  => [ 'url' => $landing_url, 'hook' => 'home_offer_landingpage_detail' ],
	],
	[
		'id' => 'angebot-anfragestrecke',
		'nr'      => '04',
		'tags'    => 'Landingpage · Vorqualifizierung · Messung · CRM',
		'title'   => 'Anfragestrecke',
		'price'   => $strecke_price,
		'situation' => 'Ihr Vertrieb möchte vor dem ersten Rückruf wissen, was der Interessent braucht.',
		'price_note' => sprintf( 'netto · Festpreis · mit CRM-Anbindung %s', $strecke_crm ),
		'text'    => 'Ich ergänze Ihre Website um eine Landingpage mit Formular und Erfolgsmessung: Sie sehen, welche Anzeige oder Seite eine Anfrage gebracht hat. Ihr Team bekommt Projekt, Region und Zeitrahmen, der Interessent eine Bestätigung mit Terminlink. Die Messung über den eigenen Server ist nur in der Variante mit CRM-Anbindung enthalten. Dort landen die Anfragen samt verfügbarer Quelle direkt im CRM.',
		'request' => $project_link( 'anfragestrecke' ),
		'hook'    => 'home_offer_anfragestrecke',
		'cta'     => 'Anfragestrecke anfragen',
		'detail'  => [ 'url' => $e3_case_url, 'hook' => 'home_offer_anfragestrecke_case', 'label' => 'So sah das im dokumentierten Fall aus' ],
	],
];

/*
 * Bestand: eine kompakte Liste statt Karten (seit 19.11.2026). Je Leistung
 * eine Zeile: Name, Kanonpreis, Link auf die Unterseite. Die Anker der
 * frueheren Karten (Schema, Direktlinks) bleiben an ihren Zeilen; die
 * Detail-Hooks bleiben, die Anfrage-Buttons der Karten entfallen.
 * Das Monatskontingent hat keine eigene Seite: Es steht auf der
 * Uebernahme-Seite im Umfang.
 */
$offer_lines = [
	[
		'id' => 'angebot-weiterentwicklung',
		'name'  => 'Übernahme-Check',
		'kurz'  => 'Technik, Plugins, Zugänge und Risiken, bevor ich Website oder Shop übernehme',
		'price' => $takeover_price,
		'url'   => $routes['takeover'],
		'hook'  => 'home_offer_takeover_detail',
	],
	[
		'id' => 'angebot-kontingent',
		'name'  => 'Weiterentwicklung',
		'kurz'  => 'Liegengebliebene Änderungen planbar umsetzen, zum festen Monatsrahmen',
		'price' => $retainer . ' im Monat',
		'url'   => $routes['takeover'],
		'hook'  => 'home_offer_retainer_more',
	],
	[
		'id' => 'angebot-wartung',
		'name'  => 'WordPress-Wartung',
		'kurz'  => 'Updates, Backups und regelmäßige Prüfung, ob Anfragen und Bestellungen durchgehen',
		'price' => sprintf( '%s im Monat', $care_price ),
		'url'   => $routes['maintenance'],
		'hook'  => 'home_offer_maintenance_detail',
	],
	[
		'id' => 'angebot-conversion',
		'name'  => 'Conversion-Analyse',
		'kurz'  => 'Wo Besucher abspringen und welche Korrekturen zuerst wirken',
		'price' => $analysis_price,
		'url'   => $conversion_url,
		'hook'  => 'home_offer_analysis_detail',
	],
	[
		'id' => 'angebot-tracking',
		'name'  => $tracking_offer['name'],
		'kurz'  => 'GA4, Tag Manager und Consent Mode sauber geprüft abgenommen',
		'price' => $tracking_price,
		'url'   => $tracking_url,
		'hook'  => 'home_offer_tracking_detail',
	],
	[
		'id' => 'angebot-seo',
		'name'  => 'SEO-Befund',
		'kurz'  => 'Indexierung, Struktur und technische Bremsen klar priorisiert',
		'price' => $seo_price,
		'url'   => $routes['technical_seo'],
		'hook'  => 'home_offer_technical_seo_detail',
	],
];

/*
 * Drei Leistungen (Entscheidung 24.12.2026) als Einstieg in die Preise. Jede
 * nennt den Nutzen, einen Satz zum Umfang und den Kanonpreis; Details stehen
 * auf der jeweiligen Fachseite.
 */
$services = [
	[
		'title' => 'Webentwicklung',
		'nutzen' => 'Aus Besuchern werden Anfragen.',
		'text'  => 'Website, Shop oder Landingpage in WordPress. Die technische SEO-Basis ist enthalten.',
		'price' => sprintf( 'Website ab %1$s · Landingpage %2$s', $website_price, $landing_price ),
		'url'   => $website_url,
		'hook'  => 'home_service_webentwicklung',
		'label' => 'Website planen',
	],
	[
		'title' => 'Conversion-Tracking',
		'nutzen' => 'Sie sehen, welche Werbung Anfragen bringt.',
		'text'  => 'Ich prüfe die Messung mit einer echten Testanfrage. Mit CRM-Anbindung sehen Sie auch, welche Anfrage zum Auftrag wurde.',
		'price' => sprintf( '%1$s · mit eigenem Server %2$s · bis ins CRM %3$s', $tracking_price, $fest( hu_tracking_price( 'standard', 'setup' ) ), $fest( hu_tracking_price( 'individual', 'setup' ) ) ),
		'url'   => $tracking_url,
		'hook'  => 'home_service_tracking',
		'label' => 'Messung ansehen',
	],
	[
		'title' => 'Performance-Marketing',
		'nutzen' => 'Ihr Budget geht dorthin, wo Aufträge entstehen.',
		'text'  => 'Ich baue Ihre Kampagnen bei Google und Meta auf und betreue sie. Vorher prüfe ich, ob die Messung stimmt.',
		'price' => sprintf( 'Aufbau %1$s je Kanal · Betreuung ab %2$s im Monat', $campaign_price['setup'], $campaign_price['care_one'] ),
		'url'   => $campaign_url . '#betreuung',
		'hook'  => 'home_service_performance',
		'label' => 'Betreuung ansehen',
	],
];

/*
 * Drei Sonderwege am Ende des Heros (frueher der Block
 * "Drei Faelle mit eigenem Weg" in der Uebergabe). Ziele und Hooks wie dort.
 */
$special_ways = [
	[ 'label' => 'WordPress-Wartung', 'url' => $routes['maintenance'], 'hook' => 'home_door_maintenance' ],
	[ 'label' => 'Für Agenturen', 'url' => $whitelabel_url, 'hook' => 'home_door_whitelabel' ],
	[ 'label' => 'Solar & Wärmepumpe', 'url' => $energy_url, 'hook' => 'home_door_energy' ],
];

$handover = [
	[ 'Code und Repository', 'In Ihrem Account, mit jeder Änderung und ihrem Grund.', false ],
	[ 'Zugänge und Konten', 'Domain, Hosting und jeder eingesetzte Dienst laufen auf Ihren Namen.', false ],
	[ 'Dokumentation', 'Aufbau, Pflege und offene Punkte, geschrieben für den nächsten Entwickler.', false ],
	[ 'Messplan', 'Jede gemessene Aktion mit Auslöser und Consent-Verhalten, in GA4 geprüft.', true ],
	[ 'Testanfrage im CRM', 'Eine Anfrage mit ihrer Quelle bis ins CRM verfolgt und protokolliert.', true ],
];

$project_steps = [
	[ 'Ziel und Umfang klären', 'Ausgangslage, Engpass und Ziel werden konkret. Sie bekommen ein Angebot mit Umfang, Festpreis und Zeitrahmen.' ],
	[ 'Aufbauen und abnehmen', 'Gebaut wird auf einer Testumgebung. Vor dem Livegang prüfen Sie die vereinbarten Funktionen und schicken eine Testanfrage oder einen Testkauf ab. Spätere Änderungen laufen zuerst dort.' ],
	[ 'Übergeben und erklären', 'Sie erhalten Code, Zugänge und Dokumentation. Danach entscheiden Sie, ob und mit wem es weitergeht.' ],
];

$faqs = [
	[
		'q' => 'Muss unsere Website komplett neu gebaut werden?',
		'a' => 'Das entscheidet der Befund, nicht meine Vorliebe. Trägt der vorhandene Aufbau, baue ich darauf weiter. Ein Theme oder Page Builder wird nur ersetzt, wenn er Ladezeit, Pflege oder eine Anbindung nachweisbar blockiert, und die Begründung steht dann im Befund.',
	],
	[
		'q' => 'Brauchen wir Website, Erfolgsmessung und CRM zusammen?',
		'a' => 'Der Umfang richtet sich nach Ihrem Ziel. Website, Landingpage und Erfolgsmessung sind eigenständig anfragbar. Messung über den eigenen Server, Meta-Anbindung und CRM werden bei passendem Bedarf vereinbart; zusätzliche Einrichtung und laufende Kosten stehen vor dem Start fest. Wer alles zusammen will, bucht die Anfragestrecke zum Festpreis.',
	],
	[
		'q' => 'Übernehmen Sie auch eine Website oder einen Shop, den jemand anders gebaut hat?',
		'a' => sprintf( 'Ja. Ich beginne mit dem Übernahme-Check für %s netto. Ich prüfe Technik, Plugins, Zugänge und bei Shops auch die Kasse. Danach wissen Sie, was bleiben kann, was zuerst erledigt werden sollte und was die laufende Betreuung kostet. Ein Neubau ist dafür nicht nötig.', $takeover_price ),
	],
	[
		'q' => 'Was kostet eine Website insgesamt?',
		'a' => sprintf( 'Das Grundsystem mit der ersten Hauptseite kostet ab %1$s netto. Jede weitere Seite kommt je nach Seitentyp ab %2$s netto dazu, ein WooCommerce-Shop beginnt bei %3$s netto. Den Endpreis bekommen Sie vor dem Start schriftlich als Festpreis. Hosting und Lizenzen stehen getrennt im Angebot und laufen auf Ihren Namen.', $website_price, $extra_page, $shop_price ),
	],
	[
		'q' => 'Wie lange dauert ein Projekt, und was brauchen Sie von uns?',
		'a' => 'Den Zeitrahmen nenne ich mit dem Angebot. Darin steht auch, wann ich Texte, Bilder, Zugänge und Freigaben von Ihnen brauche. Auf Ihrer Seite braucht es eine Person, die entscheidet und freigibt.',
	],
	[
		'q' => 'Arbeiten Sie mit KI?',
		'a' => 'Ja, für Recherche, Entwürfe und Prüfungen. Was Sie bekommen, entscheide und verantworte ich. Sie zahlen den vereinbarten Festpreis, egal mit welchen Werkzeugen ich arbeite.',
	],
	[
		'q' => 'Arbeiten Sie nur mit Unternehmen aus Hannover?',
		'a' => 'Nein. Ich sitze in Pattensen bei Hannover und arbeite remote mit Unternehmen in Deutschland, Österreich und der Schweiz.',
		'link' => [
			'url'  => $routes['agentur_local'],
			'text' => 'WordPress-Projekt in der Region Hannover',
		],
	],
];

/*
 * Mono-Marke eines Abschnitts auf der Linie. Die Linie selbst ist
 * aria-hidden; die Marke steht als Text im Dokument und traegt Nummer und
 * Namen fuer alle.
 */
$marke = static function ( $nr, $name ) {
	return sprintf(
		'<div class="st-rail" aria-hidden="true"><span class="st-rail__fuellung" data-st-fuellung></span><span class="st-rail__punkt"></span></div><p class="st-marke"><span class="st-marke__nr">%1$s</span> <span class="st-marke__name">%2$s</span></p>',
		esc_html( $nr ),
		esc_html( $name )
	);
};

hu_enqueue_css( 'nexus-startseite-strecke-css', 'startseite-strecke.css', [ 'nexus-system-css' ] );
hu_enqueue_js( 'nexus-startseite-strecke-js', 'startseite-strecke.js', [] );
get_header();
?>

<?php // data-st-final grenzt die Homepage-Deltas von der gemeinsamen White-Label-Basis ab. ?>
<div class="doku st" data-motion-page id="top" data-track-section="homepage" data-st data-st-final data-st-home>

	<section class="st-abschnitt st-hero st-hero--messflaeche st-messflaeche tafel" id="klick" aria-labelledby="st-h1" data-st-abschnitt="01" data-track-section="hero" data-st-hero>
		<?php echo $marke( '01', 'Klick' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper. ?>
		<div class="st-inhalt">
			<div class="st-hero__kopfzeile">
				<p class="st-klein-label st-hero__kicker">Für den Mittelstand · Pattensen bei Hannover</p>
			</div>
			<div class="st-hero__titel" data-st-titel>
				<h1 class="st-hero__h1" id="st-h1"><span class="st-messzeile"><span class="st-messwort">Websites, die vom</span></span> <span class="st-messzeile st-leise"><span class="st-messwort">ersten Klick bis</span></span> <span class="st-messzeile st-leise"><span class="st-messwort">zum Auftrag führen.</span></span></h1>
			</div>
			<div class="st-hero__unten">
				<p class="st-hero__satz">Sie sehen, welche Werbung Anfragen bringt. Dafür baue ich Ihre WordPress-Website oder Ihren Shop, richte die Messung ein und betreue Ihre Werbung. Fertig ist die Arbeit erst, wenn eine echte Testanfrage oder ein Testkauf bei Ihnen ankommt.</p>
				<div class="st-hero__aktionen">
					<div class="st-hero__ctas">
						<a class="tun" href="<?php echo esc_url( $contact_url ); ?>" data-track-action="home_head_contact" data-track-category="lead_gen" data-track-section="hero">Projekt anfragen <span class="pf" aria-hidden="true">→</span></a>
						<a class="st-link" href="#angebote" data-track-action="home_hero_prices" data-track-category="navigation" data-track-section="hero">Leistungsumfang &amp; Preise <span class="pf" aria-hidden="true">↓</span></a>
					</div>
					<p class="st-hero__besitz">Code, Zugänge und Hosting bleiben in Ihrer Hand.</p>
				</div>
			</div>

			<div class="st-hero__meta">
				<img class="st-hero__portrait" src="<?php echo esc_url( $img_uri . 'hasim-portrait-office-440x550.webp' ); ?>" width="440" height="550" alt="Haşim Üner, WordPress-Entwickler aus Pattensen bei Hannover" decoding="async" fetchpriority="high">
				<p class="st-hero__person"><strong class="st-hero__name">Haşim Üner</strong><span class="st-hero__rolle">WordPress-Entwickler mit Vertriebserfahrung</span><a class="st-link st-hero__ueber" href="<?php echo esc_url( $about_url ); ?>" data-track-action="home_about" data-track-category="trust" data-track-section="hero">Wer hier für Sie arbeitet <span aria-hidden="true">→</span></a></p>
			</div>
			<?php // Die Kennzahl selbst fuehrt zur Fallstudie (frueher ein eigener Link unter den Aktionen, Hook home_hero_case_proof). ?>
			<ul class="st-belege" aria-label="Belege">
				<li><a href="<?php echo esc_url( $e3_case_url ); ?>" data-track-action="home_hero_case_proof" data-track-category="proof" data-track-section="hero"><span class="st-belege__zahl st-belege__zahl--messwert"><?php echo $zahl( $cpl_drop ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper. ?></span> <span class="st-belege__text"><strong>PV-Projekt</strong> Werbekosten je eigener Anfrage <?php echo esc_html( $e3['cpl_reached_label'] ); ?>: <?php echo esc_html( $fest( hu_e3_metric( 'cpl_after' ) ) ); ?> statt <?php echo esc_html( $fest( hu_e3_metric( 'cpl_before' ) ) ); ?> je gekaufter Portal-Anfrage.</span><span class="st-belege__pfeil" aria-hidden="true">→</span></a></li>
				<?php // Zweiter Beleg fuer Bestellungen: der eigene Shop, Werte mit Fussnote auf /referenzen/. ?>
				<li><a href="<?php echo esc_url( $own_shop_url ); ?>" data-track-action="home_hero_shop_proof" data-track-category="proof" data-track-section="hero"><span class="st-belege__zahl st-belege__zahl--messwert"><?php echo $zahl( $own_shop_drop ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper. ?></span> <span class="st-belege__text"><strong>Eigener Shop</strong> Kosten pro Bestellung von <?php echo esc_html( $fest( $own_shop['Kosten pro Bestellung'][0] ) ); ?> auf <?php echo esc_html( $fest( $own_shop['Kosten pro Bestellung'][1] ) ); ?> gesenkt, bei <?php echo esc_html( $fest( $own_shop['Durchschnittlicher Bestellwert'][1] ) ); ?> Bestellwert (vorher <?php echo esc_html( $fest( $own_shop['Durchschnittlicher Bestellwert'][0] ) ); ?>).</span><span class="st-belege__pfeil" aria-hidden="true">→</span></a></li>
			</ul>
			<p class="st-hero__wege"><?php foreach ( $special_ways as $way ) : ?><a class="st-link" href="<?php echo esc_url( $way['url'] ); ?>" data-track-action="<?php echo esc_attr( $way['hook'] ); ?>" data-track-category="navigation" data-track-section="hero"><?php echo esc_html( $way['label'] ); ?> <span aria-hidden="true">→</span></a><?php endforeach; ?></p>
		</div>
	</section>

	<section class="st-abschnitt st-strecke" id="strecke" aria-labelledby="strecke-h" data-st-abschnitt="02" data-track-section="strecke">
		<?php echo $marke( '02', 'Strecke' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper. ?>
		<div class="st-inhalt">
			<h2 class="st-h2" id="strecke-h">Sechs Stationen vom ersten Klick bis zum Auftrag. An jeder kann ein Kunde verloren gehen.</h2>
			<p class="st-vorspann">Anfragen, die nie ankommen, stehen in keinem Bericht. Darum sieht eine Website oft gesund aus, während sie Interessenten verliert. Zu jeder Station steht hier, was dort bricht und was ich dagegen baue.</p>
			<?php // Ohne Skript oeffnet der Link die Datei. Das Video laedt erst nach dem Klick (startseite-strecke.js). ?>
			<figure class="st-film">
				<a class="st-film__start" href="<?php echo esc_url( $film_uri . '.mp4' ); ?>" data-st-film data-untertitel="<?php echo esc_url( $film_uri . '.de.vtt' ); ?>" data-track-action="home_video_play" data-track-category="engagement" data-track-section="strecke">
					<img src="<?php echo esc_url( $film_uri . '-800.webp' ); ?>" srcset="<?php echo esc_url( $film_uri . '-800.webp' ); ?> 800w, <?php echo esc_url( $film_uri . '-1600.webp' ); ?> 1600w" sizes="(min-width: 1280px) 1064px, (min-width: 768px) calc(100vw - 13rem), calc(100vw - 2.25rem)" width="1600" height="900" alt="" loading="lazy" decoding="async">
					<span class="st-film__knopf"><svg viewBox="0 0 44 44" width="44" height="44" aria-hidden="true" focusable="false"><circle cx="22" cy="22" r="22"/><path d="M17 13.5v17l14-8.5z"/></svg><span><span class="st-film__titel">Film ansehen</span> <span class="st-film__dauer">2 Minuten, mit Untertiteln</span></span></span>
				</a>
				<figcaption>Herr Bergers Hallentor klemmt. Er drückt auf Senden, und bei Ihnen kommt nichts an. Der Film zeigt, wo solche Anfragen verloren gehen. Die Zahlen darin sind Beispielzahlen.</figcaption>
			</figure>
			<?php // #angebot-funnel: frueherer Anker des Angebots "Anfragestrecken", von CRO-Links im ganzen Theme verlinkt. ?>
			<ol class="st-stationen" id="angebot-funnel" data-st-stationen data-motion="linie" data-motion-track>
				<?php foreach ( $stations as $i => $station ) : ?>
					<li data-motion-step><details class="st-station" data-motion="rueckmeldung" name="station"<?php echo 0 === $i ? ' open' : ''; ?>>
						<summary id="station-<?php echo esc_attr( $station['slug'] ); ?>"><span class="st-station__nr"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><span class="st-station__name"><?php echo esc_html( $station['name'] ); ?></span><span class="st-station__teaser"><?php echo esc_html( $station['teaser'] ); ?></span></summary>
						<div class="st-station__detail" id="station-<?php echo esc_attr( $station['slug'] ); ?>-detail">
							<div><p class="st-klein-label">Was bricht</p><p><?php echo esc_html( $station['bricht'] ); ?></p></div>
							<div><p class="st-klein-label">Was ich baue</p><p><?php echo esc_html( $station['baue'] ); ?></p></div>
							<?php if ( ! empty( $station['beleg']['lcp'] ) ) : ?>
								<p class="st-station__beleg" data-st-nur-js hidden>Diese Seite stand in Ihrem Browser nach <span class="st-messwert" data-st-lcp-kopie>…</span>.</p>
							<?php elseif ( ! empty( $station['beleg'] ) ) : ?>
								<p class="st-station__beleg">
									<?php if ( ! empty( $station['beleg']['text'] ) ) : ?><?php echo esc_html( $station['beleg']['text'] ); ?><?php endif; ?>
									<a class="st-link" href="<?php echo esc_url( $station['beleg']['url'] ); ?>" data-track-action="<?php echo esc_attr( $station['beleg']['hook'] ); ?>" data-track-category="<?php echo esc_attr( 'home_proof_tracking_page' === $station['beleg']['hook'] ? 'proof' : 'navigation' ); ?>" data-track-section="strecke"><?php echo esc_html( $station['beleg']['label'] ); ?>&nbsp;<span aria-hidden="true">→</span></a>
								</p>
							<?php endif; ?>
						</div>
					</details></li>
				<?php endforeach; ?>
			</ol>
		</div>
	</section>

	<section class="st-abschnitt st-leistungen st-wash" id="angebote" aria-labelledby="angebote-h" data-st-abschnitt="03" data-track-section="angebote">
		<?php echo $marke( '03', 'Preise' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper. ?>
		<div class="st-inhalt">
			<h2 class="st-h2" id="angebote-h">Drei Leistungen. Ein Ansprechpartner.</h2>
			<p class="st-vorspann">Sie können jede Leistung einzeln beauftragen. Den Preis kennen Sie vorher. Alle Preise sind netto.</p>
			<ul class="st-saeulen">
				<?php foreach ( $services as $service ) : ?>
					<li>
						<h3 class="st-h3"><?php echo esc_html( $service['title'] ); ?></h3>
						<p class="st-saeulen__nutzen"><?php echo esc_html( $service['nutzen'] ); ?></p>
						<p class="st-saeulen__text"><?php echo esc_html( $service['text'] ); ?></p>
						<p class="st-saeulen__preis"><?php echo esc_html( $service['price'] ); ?></p>
						<a class="st-link" href="<?php echo esc_url( $service['url'] ); ?>" data-track-action="<?php echo esc_attr( $service['hook'] ); ?>" data-track-category="navigation" data-track-section="angebote"><?php echo esc_html( $service['label'] ); ?> <span aria-hidden="true">→</span></a>
					</li>
				<?php endforeach; ?>
			</ul>
			<p class="st-preisnotiz">Sie wissen nicht, wo es hakt? Die <a class="st-link" href="<?php echo esc_url( $conversion_url ); ?>" data-track-action="home_services_analysis" data-track-category="navigation" data-track-section="angebote">Conversion-Analyse</a> kostet <?php echo esc_html( $analysis_price ); ?> netto und zeigt Ihnen schriftlich, was zuerst zu tun ist.</p>
			<ul class="st-einstiege-kurz">
				<li>
					<h3 class="st-h3">Ihre Website gibt es schon?</h3>
					<p>Dann beginnt es mit dem Übernahme-Check für <?php echo esc_html( $takeover_price ); ?>. Danach wissen Sie, was bleiben kann und was zuerst dran ist.</p>
					<a class="st-link" href="<?php echo esc_url( $routes['takeover'] ); ?>" data-track-action="home_takeover_intro" data-track-category="navigation" data-track-section="angebote">Übernahme-Check ansehen <span aria-hidden="true">→</span></a>
				</li>
				<li>
					<h3 class="st-h3">Sie möchten online verkaufen?</h3>
					<p>Einen WooCommerce-Shop baue ich ab <?php echo esc_html( $shop_price ); ?>. Vor dem Start teste ich den Kauf bis zur Bestätigung.</p>
					<a class="st-link" href="<?php echo esc_url( $shop_url ); ?>" data-track-action="home_services_shop" data-track-category="navigation" data-track-section="angebote">Kaufweg im Shop durchklicken <span aria-hidden="true">→</span></a>
				</li>
				<li>
					<h3 class="st-h3">Ihr Vertrieb braucht bessere Anfragen?</h3>
					<p>Die Anfragestrecke verbindet Landingpage, Formular und Messung für <?php echo esc_html( $strecke_price ); ?>.</p>
					<a class="st-link" href="#angebot-anfragestrecke" data-track-action="home_services_anfragestrecke" data-track-category="navigation" data-track-section="angebote">Anfragestrecke ansehen <span aria-hidden="true">↓</span></a>
				</li>
			</ul>
			<?php
			/*
			 * Einzelne Angebote eingeklappt (Copy-Analyse 24.12.2026): Die drei
			 * Leistungen tragen die Entscheidung, die Liste ist Nachschlagewerk.
			 * Ein Anker in die Liste oeffnet sie (startseite-strecke.js); ohne
			 * Skript bleibt sie nativ bedienbar.
			 */
			?>
			<details class="st-preisliste" id="alle-preise" data-st-preisliste>
				<summary data-track-action="home_offers_open_list" data-track-category="navigation" data-track-section="angebote">Alle Angebote mit Festpreis ansehen</summary>
			<?php
			/*
			 * Zwei Ausgangslagen als Tabs (seit 19.11.2026). Ohne JS stehen beide
			 * Gruppen untereinander und die Tableiste bleibt hidden; startseite-strecke.js
			 * macht daraus Tabs nach WAI-ARIA. Beide Gruppen bleiben im DOM, die
			 * inaktive nur per hidden. Ein Anker in eine Gruppe (#bestand,
			 * #angebot-tracking ...) oeffnet ihren Tab.
			 */
			?>
			<div class="st-angebote" data-st-ausgangslage>
				<div class="st-ausgangslage" role="tablist" aria-label="Ausgangslage" hidden>
					<button type="button" class="st-ausgangslage__tab" role="tab" id="angebote-tab-neu" aria-controls="neubau" aria-selected="true" data-track-action="home_offers_tab_new" data-track-category="navigation" data-track-section="angebote">Neu bauen</button>
					<button type="button" class="st-ausgangslage__tab" role="tab" id="angebote-tab-bestand" aria-controls="bestand" aria-selected="false" tabindex="-1" data-track-action="home_offers_tab_existing" data-track-category="navigation" data-track-section="angebote">Bestehende übernehmen</button>
				</div>
				<div class="st-angebotsgruppe" id="neubau" role="group" aria-labelledby="angebote-neu-h" data-st-tab="angebote-tab-neu">
					<p class="st-klein-label st-angebotsgruppe__kopf" id="angebote-neu-h">Website, Shop, einzelne Angebotsseite oder kompletter Anfrageweg</p>
				<?php foreach ( $offers as $offer ) : ?>
					<article class="st-angebot" id="<?php echo esc_attr( $offer['id'] ); ?>" aria-labelledby="<?php echo esc_attr( $offer['id'] ); ?>-h">
						<span class="st-angebot__nr st-klein-label" aria-hidden="true"><?php echo esc_html( $offer['nr'] ); ?></span>
						<div class="st-angebot__kopf"><h3 class="st-angebot__titel" id="<?php echo esc_attr( $offer['id'] ); ?>-h"><?php echo esc_html( $offer['title'] ); ?></h3><p class="st-angebot__lage"><?php echo esc_html( $offer['situation'] ); ?></p></div>
						<div class="st-angebot__text">
							<p><?php echo esc_html( $offer['text'] ); ?></p>
							<ul class="st-angebot__chips" aria-hidden="true">
								<?php foreach ( explode( ' · ', $offer['tags'] ) as $tag ) : ?>
									<li data-chip-tone="<?php echo esc_attr( $chip_tones[ $tag ] ?? 'qualitaet' ); ?>"><?php echo esc_html( $tag ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
						<div class="st-angebot__preise">
							<?php
							$price_note_parts = explode( ' · ', (string) $offer['price_note'] );
							$price_note_html  = implode(
								' · ',
								array_map(
									static function ( $part ) {
										$class = 'st-angebot__notiz-teil';
										if ( mb_strlen( $part ) <= 34 ) {
											$class .= ' st-angebot__notiz-teil--fest';
										}
										return '<span class="' . esc_attr( $class ) . '">' . esc_html( $part ) . '</span>';
									},
									$price_note_parts
								)
							);
							?>
							<p class="st-angebot__preis"><?php echo esc_html( $offer['price'] ); ?><small><?php echo $price_note_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped per segment above. ?></small></p>
							<p class="st-angebot__wege"><a class="tun still" href="<?php echo esc_url( $offer['request'] ); ?>" data-track-action="<?php echo esc_attr( $offer['hook'] ); ?>" data-track-category="lead_gen" data-track-section="angebote"><?php echo esc_html( $offer['cta'] ); ?> <span aria-hidden="true">→</span></a>
							<?php if ( ! empty( $offer['detail']['label'] ) ) : ?><a class="st-link" href="<?php echo esc_url( $offer['detail']['url'] ); ?>" data-track-action="<?php echo esc_attr( $offer['detail']['hook'] ); ?>" data-track-category="proof" data-track-section="angebote"><?php echo esc_html( $offer['detail']['label'] ); ?> <span aria-hidden="true">→</span></a><?php else : ?><a class="st-link" href="<?php echo esc_url( $offer['detail']['url'] ); ?>" data-track-action="<?php echo esc_attr( $offer['detail']['hook'] ); ?>" data-track-category="navigation" data-track-section="angebote">Umfang im Detail <span aria-hidden="true">→</span><span class="nur-vorlesen"> zu <?php echo esc_html( $offer['title'] ); ?></span></a><?php endif; ?>
							<?php if ( ! empty( $offer['proof'] ) ) : ?><a class="st-link" href="<?php echo esc_url( $offer['proof']['url'] ); ?>" data-track-action="<?php echo esc_attr( $offer['proof']['hook'] ); ?>" data-track-category="proof" data-track-section="angebote"><?php echo esc_html( $offer['proof']['label'] ); ?> <span aria-hidden="true">→</span></a><?php endif; ?></p>
						</div>
					</article>
				<?php endforeach; ?>
				</div>
				<div class="st-angebotsgruppe" id="bestand" role="group" aria-labelledby="angebote-bestand-h" data-st-tab="angebote-tab-bestand">
					<p class="st-klein-label st-angebotsgruppe__kopf" id="angebote-bestand-h">Website oder Shop stehen schon · übernehmen, pflegen, messen</p>
					<ul class="st-angebotsliste">
						<?php foreach ( $offer_lines as $line ) : ?>
							<li id="<?php echo esc_attr( $line['id'] ); ?>"><span class="st-angebotsliste__titel"><span class="st-angebotsliste__name"><?php echo esc_html( $line['name'] ); ?></span><span class="st-angebotsliste__kurz"><?php echo esc_html( $line['kurz'] ); ?></span></span><span class="st-angebotsliste__preis"><?php echo esc_html( $line['price'] ); ?></span><a class="st-link" href="<?php echo esc_url( $line['url'] ); ?>" data-track-action="<?php echo esc_attr( $line['hook'] ); ?>" data-track-category="navigation" data-track-section="angebote">Umfang im Detail <span aria-hidden="true">→</span><span class="nur-vorlesen"> zu <?php echo esc_html( $line['name'] ); ?></span></a></li>
						<?php endforeach; ?>
					</ul>
					<p class="st-preisnotiz">Sie brauchen für Ihre bestehende Website einen vollständigen Anfrageweg? <a class="st-link" href="#angebot-anfragestrecke" data-track-action="home_existing_anfragestrecke" data-track-category="navigation" data-track-section="angebote">Anfragestrecke ab <?php echo esc_html( $strecke_price ); ?> netto ansehen <span aria-hidden="true">→</span></a></p>
				</div>
			</div>
			</details>
			<p class="st-preisnotiz">Umfang und Festpreis vereinbaren wir vorab schriftlich. Hosting, Lizenzen und externe Dienste stehen getrennt im Angebot und laufen auf Ihren Namen.</p>
			<?php if ( $first_assessment_on ) : ?>
			<?php // Auffangnetz unter den Preisen: Haarlinie statt dunkler Tafel, damit es leiser steht als die Angebote. ?>
			<aside class="st-erstcheck" aria-labelledby="home-erstcheck-h">
				<div><p class="st-klein-label">Noch unsicher? Kostenlose Ersteinschätzung</p><h3 class="st-h3" id="home-erstcheck-h"><?php echo esc_html( hu_first_assessment_text( 'card_title' ) ); ?></h3><p>Ich sehe mir Ladezeit, Messung und den Weg zur Anfrage an. Für die Prüfung: <?php echo esc_html( hu_first_assessment_text( 'card_send' ) ); ?>.</p></div>
				<div><p><?php echo esc_html( hu_first_assessment_text( 'promise' ) ); ?> Antwort <?php echo esc_html( hu_response_promise( 'window' ) ); ?>.</p><?php echo $url_form( 'home-erstcheck-url', 'home_offers_ersteinschaetzung', 'angebote', $assessment_class ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper. ?><p class="st-klein-label">Ohne Verpflichtung. Ein Projekt beginnt erst nach Ihrer Zusage.</p></div>
			</aside>
			<?php endif; ?>
		</div>
	</section>

	<section class="st-abschnitt st-arbeiten" id="arbeiten" aria-labelledby="arbeiten-h" data-st-abschnitt="04" data-track-section="beweis">
		<?php echo $marke( '04', 'Fall' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper. ?>
		<div class="st-inhalt" id="fall">
			<h2 class="st-h2" id="arbeiten-h">Von <?php echo esc_html( $fest( hu_e3_metric( 'cpl_before' ) ) ); ?> auf <?php echo esc_html( $fest( hu_e3_metric( 'cpl_after' ) ) ); ?> pro Anfrage.</h2>
			<p class="st-vorspann">Für einen <?php echo esc_html( $e3['case_label_accusative'] ); ?> habe ich Kampagnen, Landingpages und Vertrieb verbunden.</p>
			<article class="st-fall" id="systemprojekt" aria-label="Dokumentierter B2B-Fall">
				<div class="st-fall__text">
					<p class="st-klein-label">Dokumentierter Fall · B2B · Photovoltaik</p>
					<p>Der Betrieb kaufte Anfragen bei Portalen ein. Für seine eigenen Kampagnen habe ich Landingpages und ein Formular mit <?php echo nexus_glossary_link( 'lead-qualifizierung', 'Vorqualifizierung' ); ?> gebaut und beides an das CRM angebunden. So sah der Vertrieb vor dem Rückruf, ob jemand Photovoltaik, eine Wärmepumpe oder beides suchte. Die bestehende Unternehmenswebsite lief weiter.</p>
					<p class="st-fall__demo"><a class="st-link" href="<?php echo esc_url( $e3_case_url . '#uebergabe' ); ?>" data-track-action="home_case_crm_demo" data-track-category="proof" data-track-section="beweis">Formular ausprobieren und CRM-Eintrag ansehen <span aria-hidden="true">→</span></a></p>
					<ol class="st-verlauf" aria-label="Verlauf des Projekts">
						<li><span class="st-klein-label"><?php echo esc_html( $e3['homepage_build_label'] ); ?></span><span>Aufbau von Landingpages, Formular, Erfolgsmessung und Übergabe an den Vertrieb</span></li>
						<li><span class="st-klein-label"><?php echo esc_html( $e3['cpl_reached_label'] ); ?></span><span>Rund <?php echo esc_html( $fest( hu_e3_metric( 'cpl_after' ) ) ); ?> pro eigener Anfrage erreicht</span></li>
						<li><span class="st-klein-label">nach <?php echo esc_html( hu_e3_metric( 'timeframe', 'display_dative' ) ); ?></span><span><?php echo esc_html( hu_e3_metric( 'lead_count' ) ); ?> Anfragen insgesamt</span></li>
					</ol>
					<div class="st-fall__aktionen">
						<a class="st-link st-link--stark st-fall__cta" href="<?php echo esc_url( $e3_case_url ); ?>" data-track-action="home_work_system_case" data-track-category="proof" data-track-section="beweis">Den Fall mit allen Zahlen lesen <span aria-hidden="true">→</span></a>
						<?php // Solarbetriebe zuerst in den eigenen Weg; die Anfragestrecke bleibt der Weg für andere Branchen. ?>
						<p class="st-fall__route"><a class="st-link st-link--stark" href="<?php echo esc_url( $routes['marketcheck'] ); ?>" data-track-action="home_work_marktcheck" data-track-category="navigation" data-track-section="beweis">Solar- oder Wärmepumpenbetrieb? Zum kostenlosen Marktcheck <span aria-hidden="true">→</span></a></p>
						<p class="st-fall__route"><a class="st-link" href="#angebot-anfragestrecke" data-track-action="home_work_anfragestrecke" data-track-category="navigation" data-track-section="beweis">Anfragestrecke für andere Branchen ab <?php echo esc_html( $strecke_price ); ?> <span aria-hidden="true">→</span></a></p>
					</div>
				</div>
				<figure class="st-messtafel tafel" aria-labelledby="messtafel-h" data-st-messtafel>
					<div class="st-messtafel__kopf"><p class="st-klein-label" id="messtafel-h">Messwerte · Kosten pro Anfrage</p><span class="st-klein-label st-messtafel__mass">Maßstäblich</span></div>
					<div class="st-vergleich"><div class="st-vergleich__kopf"><span>Gekaufte Portal-Anfrage vorher</span><strong><?php echo $zahl( hu_e3_metric( 'cpl_before' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper. ?></strong></div><div class="st-balken" aria-hidden="true"><i style="--st-anteil: 1"></i></div></div>
					<div class="st-vergleich st-vergleich--nach"><div class="st-vergleich__kopf"><span>Eigene Anfrage <?php echo esc_html( $e3['cpl_reached_label'] ); ?></span><strong><?php echo $zahl( hu_e3_metric( 'cpl_after' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper. ?></strong></div><div class="st-balken" aria-hidden="true"><i style="--st-anteil: <?php echo esc_attr( (string) $cpl_ratio ); ?>"></i></div></div>
					<div class="st-skala" aria-hidden="true"><?php foreach ( range( 0, 3 ) as $tick ) : ?><span style="--st-position: <?php echo esc_attr( (string) ( $tick / 3 * 100 ) ); ?>%"><?php echo esc_html( hu_format_eur( $cpl_before * $tick / 3 ) ); ?></span><?php endforeach; ?></div>
					<dl class="st-kennzahlen" data-motion="aufbau" data-motion-stagger>
						<div><dt><?php echo esc_html( hu_e3_metric( 'cpl_reduction', 'label' ) ); ?></dt><dd><span class="st-kennzahl"><?php echo $zahl( $cpl_drop ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper. ?></span></dd></div>
						<div><dt>Anfragen insgesamt in <?php echo esc_html( hu_e3_metric( 'timeframe', 'display_dative' ) ); ?></dt><dd><span class="st-kennzahl"><?php echo esc_html( hu_e3_metric( 'lead_count' ) ); ?></span></dd></div>
						<div><dt><?php echo esc_html( hu_e3_metric( 'sales_conversion', 'label' ) ); ?></dt><dd><span class="st-kennzahl"><?php echo $zahl( hu_e3_metric( 'sales_conversion' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper. ?></span></dd></div>
					</dl>
					<figcaption>Verglichen werden der Einkaufspreis je Portal-Anfrage und die reinen Werbekosten je eigener Anfrage <?php echo esc_html( $e3['cpl_reached_label'] ); ?>. Die Kosten für Aufbau und Betreuung kommen bei den eigenen Kampagnen hinzu.</figcaption>
				</figure>
			</article>
			<?php
			/*
			 * Zweiter Beleg fuer Bestellungen (seit 17.12.2026): der eigene
			 * Shopify-Shop, nie als WooCommerce- oder Kundenprojekt benannt.
			 * Werte und Fussnote kommen aus inc/canon/reference-canon.php.
			 */
			?>
			<article class="st-shopbeleg" id="shop-beleg" aria-labelledby="shopbeleg-h">
				<div class="st-shopbeleg__text">
					<p class="st-klein-label">Eigener Shop · Domdar · Shopify</p>
					<h3 class="st-h3" id="shopbeleg-h">Bei Bestellungen zählt, was nach der Werbung übrig bleibt.</h3>
					<p>In meinem früheren Shop lagen Kampagnen, Kasse und Kaufmessung bei mir. Für jede Anzeige und jeden Rabatt rechnete ich aus, wie viel Marge nach dem Verkauf blieb. Diese Rechnung mache ich heute für WooCommerce-Shops.</p>
					<ul class="st-shopbeleg__punkte">
						<li><strong>Marge statt Umsatz.</strong> Was bleibt nach Anzeige, Rabatt und Versand?</li>
						<li><strong>Kasse.</strong> Gastkauf, kurzes Formular, die Zahlarten Ihrer Kunden.</li>
						<li><strong>Warenkorbwert.</strong> Sets und passende Ergänzungen statt Einzelstücke.</li>
						<li><strong>Kaufmessung.</strong> Gemessene Käufe stimmen mit echten Bestellungen überein.</li>
					</ul>
					<p class="st-shopbeleg__wege"><a class="st-link st-link--stark" href="<?php echo esc_url( $shop_url . '#strecke' ); ?>" data-track-action="home_case_shop_route" data-track-category="proof" data-track-section="beweis">Was zwischen Klick und Kauf zählt <span aria-hidden="true">→</span></a> <a class="st-link" href="<?php echo esc_url( $own_shop_url ); ?>" data-track-action="home_case_own_shop" data-track-category="proof" data-track-section="beweis">Das Shop-Projekt im Detail <span aria-hidden="true">→</span></a></p>
				</div>
				<div class="st-shopbeleg__werte">
					<p class="st-klein-label">Vorher → nachher</p>
					<dl>
						<?php foreach ( $own_shop as $metric => $values ) : ?>
							<div><dt><?php echo esc_html( $metric ); ?></dt><dd><span class="nur-vorlesen">Vorher </span><span class="st-shopbeleg__vorher"><?php echo esc_html( $fest( $values[0] ) ); ?></span> <span aria-hidden="true">→</span> <span class="nur-vorlesen">Nachher </span><strong><?php echo esc_html( $fest( $values[1] ) ); ?></strong></dd></div>
						<?php endforeach; ?>
					</dl>
					<p class="st-shopbeleg__quelle"><?php echo esc_html( hu_domdar_profile()['note_costs'] ); ?></p>
				</div>
			</article>
			<div class="st-folge"><p>Sie möchten wissen, wo auf Ihrer Website oder in Ihrem Shop Kunden verloren gehen?</p><a class="<?php echo esc_attr( $assessment_class ); ?>" href="<?php echo esc_url( $assessment_url ); ?>" data-track-action="<?php echo esc_attr( $first_assessment_on ? 'home_case_ersteinschaetzung' : 'home_case_contact' ); ?>" data-track-category="lead_gen" data-track-section="beweis"><?php echo esc_html( $assessment_label ); ?> <span class="pf" aria-hidden="true">→</span></a></div>
		</div>
	</section>

	<?php $neuer_tab = '<span class="nur-vorlesen"> (öffnet in neuem Tab)</span>'; ?>
	<section class="st-abschnitt st-pruefstand st-messflaeche tafel" id="pruefstand" aria-labelledby="pruefstand-h" data-st-abschnitt="05" data-track-section="pruefstand">
		<?php echo $marke( '05', 'Prüfstand' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper. ?>
		<div class="st-inhalt">
			<div class="st-pruefstand__kopf">
				<h2 class="st-h2" id="pruefstand-h">Prüfen Sie mich, <span class="st-leise">bevor Sie mir schreiben.</span></h2>
				<p class="st-vorspann">Diese Website ist mein Arbeitsbeleg. Zwei Dinge können Sie selbst nachprüfen, ohne mir etwas glauben zu müssen:</p>
			</div>
			<ul class="st-pruefungen">
				<li class="st-pruefungen__mess">
					<p class="st-pruefungen__label">01 · Performance</p>
					<p class="st-pruefungen__text"><strong>Ladezeit.</strong> Messen Sie diese Seite selbst mit Google PageSpeed.</p>
					<p class="st-pruefungen__messung" data-st-nur-js hidden>Gemessen in Ihrem Browser: <span class="st-messwert" data-st-lcp-kopie>…</span></p>
					<a class="st-link" href="<?php echo esc_url( $psi_url ); ?>" target="_blank" rel="noopener" data-track-action="home_proof_pagespeed" data-track-category="proof" data-track-section="pruefstand">Jetzt messen <span aria-hidden="true">↗</span><?php echo $neuer_tab; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup. ?></a>
				</li>
				<li>
					<p class="st-pruefungen__label">02 · Code &amp; Qualität</p>
					<p class="st-pruefungen__text"><strong>Sorgfalt.</strong> Keine Änderung geht live, bevor automatische Prüfungen bestanden sind. Der Code liegt offen.</p>
					<p class="st-pruefungen__messung">Öffentliches GitHub-Repository · automatisierte CI-Prüfung</p>
					<a class="st-link" href="<?php echo esc_url( $github_url . '/commits/main/' ); ?>" target="_blank" rel="noopener" data-track-action="home_proof_github_history" data-track-category="proof" data-track-section="pruefstand">Ansehen <span aria-hidden="true">↗</span><?php echo $neuer_tab; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup. ?></a>
				</li>
			</ul>
			<?php
			/*
			 * Kommerzielle Arbeitsprobe statt Organisationsseiten: Die eigene
			 * Solar-Money-Page ist eine vollstaendige Anfragestrecke. Sie wird
			 * als eigenes Angebot benannt, nie als Kundenprojekt. Die
			 * Referenzliste bleibt auf /referenzen/ und der White-Label-Seite.
			 */
			?>
			<div class="st-referenzen" id="referenzen">
				<div class="st-referenzen__raster">
					<div class="st-referenzen__copy">
						<h3 class="st-h3">Zwei Strecken, die Sie jetzt durchklicken können.</h3>
						<p class="st-referenzen__intro">Für Anfragen: meine eigene Seite für Solar- und Wärmepumpenbetriebe mit Rechner, mehrstufigem Formular und festen Preisen. Für Bestellungen: ein WooCommerce-Kaufweg von der Produktseite bis zur Kasse. Beides gebaut und betrieben von mir.</p>
					</div>
					<div class="st-referenzen__aktionen">
						<a class="st-link st-link--stark" href="<?php echo esc_url( $energy_url ); ?>" data-track-action="home_reference_anfragestrecke" data-track-category="proof" data-track-section="pruefstand">Anfragestrecke ansehen <span aria-hidden="true">→</span></a>
						<a class="st-link st-link--stark" href="<?php echo esc_url( $shop_url ); ?>" data-track-action="home_reference_shop_demo" data-track-category="proof" data-track-section="pruefstand">Shop-Kaufweg ansehen <span aria-hidden="true">→</span></a>
						<a class="st-link" href="<?php echo esc_url( hu_get_commercial_route( 'references' ) ); ?>" data-track-action="home_references_overview" data-track-category="proof" data-track-section="pruefstand">Weitere Projekte und mein Anteil daran <span aria-hidden="true">→</span></a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="st-abschnitt st-ueber-mich" id="ueber-mich" aria-labelledby="ueber-mich-h" data-st-abschnitt="06" data-track-section="about">
		<?php echo $marke( '06', 'Über mich' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper. ?>
		<div class="st-inhalt">
			<div class="st-ueber-mich__raster">
				<div class="st-ueber-mich__text">
					<h2 class="st-h2" id="ueber-mich-h">Ich habe Anfragen selbst zurückgerufen und einen eigenen Shop geführt.</h2>
					<p class="st-vorspann">Im B2B-Vertrieb wollte ich vor dem Rückruf wissen, was der Kunde braucht und ob wir ihm helfen können. Heute baue ich Formulare, die genau das abfragen. Im <a class="st-link" href="<?php echo esc_url( hu_get_commercial_route( 'references' ) . '#eigener-shop' ); ?>" data-track-action="home_own_shop" data-track-category="proof" data-track-section="about">eigenen Shop Domdar</a> rechnete ich nach, was nach Werbung und Rabatten pro Bestellung übrig blieb.</p>
					<a class="st-link st-ueber-mich__link" href="<?php echo esc_url( $about_url ); ?>" data-track-action="home_about_story" data-track-category="trust" data-track-section="about">Woher dieser Blick kommt <span aria-hidden="true">→</span></a>
				</div>
				<ol class="st-werdegang" aria-label="Beruflicher Hintergrund">
					<li><span class="st-werdegang__nr" aria-hidden="true">01</span><div><strong>Medienwissenschaft</strong><p>Struktur, Verständlichkeit und klare Seitenführung</p></div></li>
					<li><span class="st-werdegang__nr" aria-hidden="true">02</span><div><strong>B2B-Vertrieb</strong><p>Vorqualifizierung, Einwände und Abschlusslogik</p></div></li>
					<li><span class="st-werdegang__nr" aria-hidden="true">03</span><div><strong>E-Commerce</strong><p>Domdar · Sortiment, Kampagnen und Kaufmessung</p></div></li>
					<li><span class="st-werdegang__nr" aria-hidden="true">04</span><div><strong>WordPress &amp; Erfolgsmessung</strong><p>Saubere Technik, belastbare Zahlen und Übergabe aus einer Hand</p></div></li>
				</ol>
			</div>
		</div>
	</section>

	<section class="st-abschnitt st-uebergabe" id="uebergabe" aria-labelledby="uebergabe-h" data-st-abschnitt="07" data-track-section="uebergabe">
		<?php echo $marke( '07', 'Übergabe' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper. ?>
		<div class="st-inhalt"><div class="st-zweispaltig">
			<div>
				<h2 class="st-h2" id="uebergabe-h">Sie behalten die Kontrolle <span class="st-leise">über Ihre Website.</span></h2>
				<p class="st-vorspann">Hosting und die vereinbarten Dienste laufen auf Ihren Namen. Bei der Übergabe erhalten Sie den Code, Ihre Zugänge und eine Anleitung für die Pflege. Sie entscheiden, wer die Website künftig betreut.</p>
				<p class="st-einwand"><strong>Und wenn Sie als Freelancer ausfallen?</strong> Ihre Zugänge und der aktuelle Code liegen bei Ihnen. Ein anderer Entwickler kann anhand der Dokumentation übernehmen.</p>
			</div>
			<ol class="st-liste">
				<?php foreach ( $handover as $i => $item ) : ?>
					<li>
						<span class="st-liste__nr" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
						<p class="st-liste__begriff"><?php echo esc_html( $item[0] ); ?><?php if ( $item[2] ) : ?> <span class="st-liste__zusatz">falls beauftragt</span><?php endif; ?></p>
						<p class="st-liste__satz"><?php echo esc_html( $item[1] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
			</div>
			<div class="st-ablauf"><h3 class="st-h3">So läuft ein Projekt.</h3><ol><?php foreach ( $project_steps as $i => $step ) : ?><li><p class="st-klein-label">Schritt <?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></p><h4><?php echo esc_html( $step[0] ); ?></h4><p><?php echo esc_html( $step[1] ); ?></p></li><?php endforeach; ?></ol></div>
		</div>
	</section>

	<section class="st-abschnitt st-fragen st-wash" id="fragen" aria-labelledby="fragen-h" data-st-abschnitt="08" data-track-section="fragen">
		<?php echo $marke( '08', 'Fragen' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper. ?>
		<div class="st-inhalt st-zweispaltig">
			<h2 class="st-h2" id="fragen-h">Häufige Fragen vor dem Projektstart</h2>
			<div class="fragen" data-motion="rueckmeldung">
				<?php foreach ( $faqs as $faq ) : ?>
					<details name="home-faq">
						<summary><?php echo esc_html( $faq['q'] ); ?></summary>
						<div class="huelle"><div>
							<p class="antwort"><?php echo esc_html( $faq['a'] ); ?></p>
							<?php if ( isset( $faq['link'] ) ) : ?>
								<p><a class="st-link" href="<?php echo esc_url( $faq['link']['url'] ); ?>" data-track-action="home_faq_agentur_hannover" data-track-category="navigation" data-track-section="faq"><?php echo esc_html( $faq['link']['text'] ); ?></a></p>
							<?php endif; ?>
						</div></div>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
		// inc/org-schema.php unterdrueckt den Editor-FAQ-Cache auf der Startseite,
		// weil die Fragen hier template-owned sind. Der Knoten wird deshalb hier
		// gebaut, aus demselben Array wie die sichtbaren Antworten.
		$faq_schema = [
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'@id'        => home_url( '/' ) . '#faq',
			'url'        => home_url( '/' ),
			'inLanguage' => 'de',
			'publisher'  => [ '@id' => home_url( '/#organization' ) ],
			'mainEntity' => [],
		];
		foreach ( $faqs as $faq ) {
			$faq_schema['mainEntity'][] = [
				'@type'          => 'Question',
				'name'           => $faq['q'],
				'acceptedAnswer' => [
					'@type' => 'Answer',
					'text'  => $faq['a'],
				],
			];
		}
		?>
		<script type="application/ld+json"><?php echo wp_json_encode( $faq_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
	</section>

	<section class="st-abschnitt st-anfrage" id="anfrage" aria-labelledby="anfrage-h" data-st-abschnitt="09" data-track-section="abschluss" tabindex="-1">
		<?php echo $marke( '09', 'Anfrage' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper. ?>
		<div class="st-inhalt" id="kontakt">
			<p class="st-ende" data-st-ende><span class="st-ende__text">Ende der Strecke</span><span class="st-ende__zeit" data-st-ende-zeit hidden></span></p>
			<?php
			/*
			 * Heller Abschluss: Ueberschrift, Einstiege, naechste Schritte.
			 * Das Portrait steht seit dem 19.11.2026 im Hero.
			 */
			?>
			<div class="st-schluss">
				<h2 class="st-h2 st-anfrage__h2" id="anfrage-h">Ich lese Ihre Anfrage selbst und antworte <?php echo esc_html( $response_short ); ?>.</h2>
				<div class="st-einstiege">
					<?php // Hauptziel zuerst und stark gerahmt; die Ersteinschaetzung ist das Auffangnetz. ?>
					<article class="st-einstieg st-einstieg--haupt" aria-labelledby="einstieg-projekt-h">
						<p class="st-klein-label">Projektanfrage</p>
						<h3 class="st-h3" id="einstieg-projekt-h"><?php echo esc_html( hu_project_request_text( 'title' ) ); ?></h3>
						<dl>
							<div><dt>Sie schicken</dt><dd><?php echo esc_html( hu_project_request_text( 'send' ) ); ?></dd></div>
							<div><dt>Sie bekommen</dt><dd><?php echo esc_html( hu_project_request_text( 'get' ) ); ?></dd></div>
						</dl>
						<a class="<?php echo esc_attr( $project_cta_class ); ?>" href="<?php echo esc_url( $contact_url ); ?>" data-track-action="home_close_contact" data-track-category="lead_gen" data-track-section="abschluss">Projekt anfragen <span class="pf" aria-hidden="true">→</span></a>
					</article>
					<?php if ( $first_assessment_on ) : ?>
						<article class="st-einstieg" aria-labelledby="einstieg-erst-h">
							<p class="st-klein-label"><?php echo esc_html( hu_first_assessment_text( 'label' ) ); ?> · kostenlos</p>
							<h3 class="st-h3" id="einstieg-erst-h"><?php echo esc_html( hu_first_assessment_text( 'card_title' ) ); ?></h3>
							<dl>
								<div><dt>Sie schicken</dt><dd><?php echo esc_html( hu_first_assessment_text( 'card_send' ) ); ?></dd></div>
								<div><dt>Sie bekommen</dt><dd><?php echo esc_html( hu_first_assessment_text( 'card_get' ) ); ?></dd></div>
							</dl>
							<?php echo $url_form( 'home-abschluss-url', 'home_close_ersteinschaetzung', 'abschluss', $assessment_class ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper. ?>
						</article>
					<?php endif; ?>
				</div>
				<?php // Kontaktzeile (E-Mail, Telefon) steht direkt darunter im Fuss; hier nicht ein zweites Mal. ?>
			</div>
		</div>
	</section>
</div>
<?php get_footer(); ?>
