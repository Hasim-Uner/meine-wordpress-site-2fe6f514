<?php
/**
 * Navigation contract: header, footer and 404 rendered from the real theme.
 *
 * Guards the decisions of the navigation rebuild (2026-09-25) and the bug it
 * fixed: the header item "Tracking" had switched twice between the Tracking
 * offer and the Server-Side specialist page, and the door matrix of the
 * header (2026-10-01): one door per context, amount only from the canon.
 * Exit 0 = all invariants hold.
 *
 * Usage: php scripts/tests/navigation-contract.php
 */

require __DIR__ . '/navigation-harness.php';

$failures = 0;

function nav_check( $condition, $message ) {
	global $failures;
	echo ( $condition ? 'PASS ' : 'FAIL ' ) . $message . "\n";
	if ( ! $condition ) {
		$failures++;
	}
}

function nav_path( $url ) {
	$path = (string) wp_parse_url( (string) $url, PHP_URL_PATH );
	return '' === $path ? '/' : trailingslashit( $path );
}

/**
 * Parse rendered markup into link records.
 *
 * @param string $html  Rendered template part.
 * @param string $xpath Query selecting the anchors.
 * @return array<int, array<string, string>>
 */
function nav_links( $html, $xpath ) {
	$dom = new DOMDocument();
	libxml_use_internal_errors( true );
	$dom->loadHTML( '<?xml encoding="utf-8"?><body>' . $html . '</body>' );
	libxml_clear_errors();

	$links = [];
	foreach ( ( new DOMXPath( $dom ) )->query( $xpath ) as $a ) {
		$links[] = [
			'href'    => (string) $a->getAttribute( 'href' ),
			'text'    => trim( preg_replace( '/\s+/u', ' ', (string) $a->textContent ) ),
			'current' => (string) $a->getAttribute( 'aria-current' ),
			'track'   => (string) $a->getAttribute( 'data-track-action' ),
			'door'    => (string) $a->getAttribute( 'data-door' ),
		];
	}
	return $links;
}

function nav_dom( $html ) {
	$dom = new DOMDocument();
	libxml_use_internal_errors( true );
	$dom->loadHTML( '<?xml encoding="utf-8"?><body>' . $html . '</body>' );
	libxml_clear_errors();
	return new DOMXPath( $dom );
}

// Every internal target must be a known public route: the llms.txt index plus
// the legal pages and the contact intake. Anything else is a 404 risk.
preg_match_all( '/\]\((\/[^)\s]*)\)/', (string) file_get_contents( __DIR__ . '/../../llms.txt' ), $llms );
$known_paths = array_unique( array_merge(
	array_map( 'nav_path', $llms[1] ),
	[ '/', '/kontakt/', '/impressum/', '/datenschutz/', '/blog/', '/glossar/', '/hasim-uener/' ]
) );
$known_anchors = [ '/#angebote', '/#arbeiten', '/whitelabel-retainer/#aufgabe', '/solar-waermepumpen-leadgenerierung/#einstieg' ];
$retired       = array_merge(
	function_exists( 'nexus_get_retired_gone_paths' ) ? nexus_get_retired_gone_paths() : [],
	[ '/ergebnisse/', '/audit/', '/growth-audit/', '/customer-journey-audit/', '/360-audit/', '/system-diagnose/', '/wordpress-freelancer-hannover/', '/case-studies/' ]
);

// --- 1. Contract --------------------------------------------------------------

nav_test_use_context( 'imprint' );
$routes   = hu_get_commercial_route_map();
$header   = hu_get_site_header_navigation_contract();
$footer   = hu_get_site_footer_navigation_contract();
$labels   = array_map( static function ( $item ) { return $item['label']; }, hu_get_primary_navigation_contract() );
$references = $header['groups'][0]['items'][0];

nav_check( [ 'Leistungen', 'Für Agenturen', 'Referenzen', 'Über mich', 'Projekt anfragen' ] === $labels, 'header order: projects, audience paths, proof, default door' );
nav_check( [ true, true ] === array_column( $header['groups'][0]['items'], 'row' ), 'header row and sheet both carry references and person' );
nav_check( [ 'location' ] === array_keys( $header['meta'] ) && '' !== $header['meta']['location'], 'header metadata keeps location without phantom links' );
nav_check( '/ga4-tracking-setup/' === nav_path( $routes['tracking_setup'] ), 'route tracking_setup is the Tracking offer' );
nav_check( '/server-side-tracking-b2b/' === nav_path( $routes['tracking_b2b'] ), 'route tracking_b2b stays the Server-Side specialist page' );
nav_check( '/referenzen/' === nav_path( $references['url'] ) && $routes['references'] === $references['url'], 'reference navigation uses the dedicated overview, not the Solar case' );
nav_check( 'https://hasimuener.de/kontakt/?type=project' === $header['cta']['url'], 'header CTA is the open project request' );
nav_check( [ 'freelancer', 'tracking', 'whitelabel' ] === array_column( $footer['routes'], 'route' ), 'footer ways follow the header order' );
nav_check( [ [ 'projekt' ], [ 'tracking' ], [ 'aufgabe' ] ] === array_column( $footer['routes'], 'doors' ), 'footer main ways cover services and agencies' );
nav_check( ! array_key_exists( 'picks', $footer ), 'footer contract no longer carries landing-page picks' );
nav_check( count( hu_get_site_footer_door_urls() ) === count( array_unique( hu_get_site_footer_door_urls() ) ) && 0 < count( hu_get_site_footer_door_urls() ), 'footer door URLs are listed once for the SEO cockpit' );
nav_check( [ 'Website & WordPress', 'Marketing & Messung', 'Hannover & Solar', 'Profil & Belege' ] === array_column( $footer['directory'], 'title' ), 'footer directory has four groups of similar length' );
nav_check( [ 'Impressum', 'Datenschutz' ] === array_column( (array) ( $footer['legal'] ?? [] ), 'label' ), 'legal links sit in the closing line, not in the directory' );
nav_check( count( hu_get_site_footer_directory_urls() ) === count( array_merge( ...array_column( $footer['directory'], 'items' ) ) ) + count( $footer['legal'] ), 'SEO cockpit counts directory and legal links as sitewide footer links' );

$directory_items = array_merge( ...array_column( $footer['directory'], 'items' ) );
$by_label        = array_column( $directory_items, 'url', 'label' );
nav_check( ( $by_label['Eigenes Anfragesystem'] ?? '' ) === $routes['energy'], 'Solar stays reachable in the quiet footer directory' );
nav_check( '/meta-ads-solar-betreuung/' === nav_path( $routes['meta_ads_solar'] ) && ( $by_label['Meta Ads für PV-Betriebe'] ?? '' ) === $routes['meta_ads_solar'], 'Meta Ads uses the PV management route' );
nav_check( '/case-study-solar-leadgenerierung/' === nav_path( $by_label['PV-Fallstudie'] ?? '' ), 'PV proof keeps its case study target' );
$action_groups = [
	[ 'website_offer', 'shop', 'landingpage', 'takeover', 'maintenance' ],
	[ 'technical_seo', 'performance_marketing', 'online_marketing_freelancer', 'tracking', 'server_side_tracking', 'conversion' ],
	[ 'webdesign_local', 'agentur_local', 'energy', 'meta_ads_solar' ],
	[ 'about', 'references', 'case_study_proof', 'insights', 'glossary' ],
];
foreach ( $action_groups as $index => $actions ) {
	$expected = array_map( static function ( $key ) { return 'cta_footer_nav_' . $key; }, $actions );
	nav_check( $expected === array_column( $footer['directory'][ $index ]['items'], 'track' ), "directory group {$index}: actions and order" );
}
nav_check( ( $by_label['Conversion-Tracking'] ?? '' ) === $routes['tracking_setup'], 'broad Tracking offer stays linked from the footer' );
nav_check( ( $by_label['Referenzen'] ?? '' ) === $routes['references'], 'footer links the reference overview' );
nav_check( ( $by_label['Übernahme & Weiterentwicklung'] ?? '' ) === $routes['takeover'], 'footer links the dedicated takeover offer' );
nav_check( ( $by_label['Technisches SEO'] ?? '' ) === $routes['technical_seo'], 'footer links the technical SEO service' );
nav_check( ( $by_label['WordPress-Wartung'] ?? '' ) === $routes['maintenance'], 'footer gives the maintenance offer its sitewide link' );
nav_check( ( $by_label['Server-Side Tracking'] ?? '' ) === $routes['tracking_b2b'], 'specialist page keeps a sitewide link with its exact name' );
nav_check( '/performance-marketing/' === nav_path( $by_label['Google Ads Betreuung'] ?? '' ), 'Google Ads query owner is linked sitewide' );
nav_check( '/online-marketing-freelancer/' === nav_path( $routes['online_marketing_freelancer'] ) && ( $by_label['Online Marketing Freelancer'] ?? '' ) === $routes['online_marketing_freelancer'], 'ongoing care offer is linked sitewide' );

// Reference schema and visible project anchors share the approved source.
require_once get_stylesheet_directory() . '/inc/canon/reference-canon.php';
require_once get_stylesheet_directory() . '/inc/org-schema.php';
nav_test_use_context( 'references' );
$reference_schema = hu_get_reference_collection_schema();
$reference_page   = nav_dom( nav_test_render( 'page-referenzen.php' ) );
nav_check( 'CollectionPage' === $reference_schema['@type'] && $routes['references'] === $reference_schema['url'], 'reference schema identifies the dedicated collection URL' );
nav_check( 2 === count( $reference_schema['hasPart'] ), 'reference collection includes the two approved compact cases' );
foreach ( $reference_schema['hasPart'] as $part ) {
    $anchor = (string) wp_parse_url( $part['@id'], PHP_URL_FRAGMENT );
    nav_check( 1 === $reference_page->query( '//section[@id="' . $anchor . '"]' )->length, 'reference schema part has a visible project section: ' . $anchor );
}
nav_check( 1 === $reference_page->query( '//h1' )->length, 'reference page has one main heading' );
nav_check( 0 === $reference_page->query( '//section[@id="e3-new-energy"]//a[contains(@href,"case-study")]' )->length, 'named E3 portrait stays separate from the anonymous numerical case' );
nav_test_use_context( 'takeover' );
$takeover_page = nav_dom( nav_test_render( 'page-wordpress-website-uebernehmen.php' ) );
$takeover_definition = hu_get_wordpress_takeover_service_definition();
$takeover_offer = $takeover_definition['offers'][0];
nav_check( 1 === $takeover_page->query( '//h1' )->length, 'takeover offer has one main heading' );
nav_check( HU_FREELANCER_TAKEOVER_CHECK_PRICE === $takeover_offer['price'] && false === $takeover_offer['priceSpecification']['valueAddedTaxIncluded'], 'takeover schema reads the canonical net check price' );
nav_check( $routes['takeover'] . '#uebernahme-check' === $takeover_offer['url'], 'takeover schema points to the visible check scope' );
nav_check( str_contains( $takeover_page->query( '//*[@class="zahl"]' )->item(0)->textContent, hu_freelancer_takeover_check_price() ), 'visible takeover price matches the schema canon' );
$takeover_ctas = $takeover_page->query( '//a[@data-track-action="takeover_request_hero" or @data-track-action="takeover_request_close"]' );
nav_check( 2 === $takeover_ctas->length, 'takeover request is available at entry and close' );
foreach ( $takeover_ctas as $cta ) {
    nav_check( hu_get_contact_intake_url( 'project', 'takeover' ) === $cta->getAttribute( 'href' ), 'takeover request preserves its product focus' );
}
nav_check( 0 === $takeover_page->query( '//*[@id="beleg"]//a[contains(@href,"case-study")]' )->length, 'takeover named proof stays separate from the anonymous case' );
nav_test_use_context( 'technical_seo' );
$technical_seo_page = nav_dom( nav_test_render( 'page-technisches-seo-wordpress.php' ) );
$technical_seo_definition = hu_get_wordpress_technical_seo_service_definition();
nav_check( 1 === $technical_seo_page->query( '//h1' )->length, 'technical SEO service has one main heading' );
nav_check( ! isset( $technical_seo_definition['offers'] ) && ! isset( $technical_seo_definition['price'] ), 'technical SEO schema invents no fixed or free price' );
$technical_seo_ctas = $technical_seo_page->query( '//a[@data-track-action="technical_seo_request_hero" or @data-track-action="technical_seo_request_close"]' );
nav_check( 2 === $technical_seo_ctas->length, 'technical SEO request available at entry and close' );
foreach ( $technical_seo_ctas as $cta ) {
    nav_check( hu_get_contact_intake_url( 'project', 'seo' ) === $cta->getAttribute( 'href' ), 'technical SEO uses the existing typed contact contract' );
}
nav_check( 1 === $technical_seo_page->query( '//*[@id="abnahme"]' )->length && 1 === $technical_seo_page->query( '//*[@id="arbeitsbeispiel"]' )->length, 'technical SEO offer exposes acceptance and own evidence' );
nav_test_use_context( 'imprint' );

// --- 1b. Doors: one decision for header and footer ------------------------------

$doors     = hu_funnel_doors();
// Die Betraege stehen hier nicht als Zahl: auch Tests tragen keine Preisliterale (scripts/canon-guard.sh).
$door_spec = [
	'projekt'    => [ 'Projekt anfragen', 'Projekt', '', '/kontakt/?type=project', 'nav_header_project' ],
	'ersteinschaetzung' => [ hu_first_assessment_text( 'label' ), hu_first_assessment_text( 'label' ), hu_format_eur( 0 ), '/kontakt/?focus=ersteinschaetzung', 'nav_header_ersteinschaetzung' ],
	'tracking'   => [ 'Tracking anfragen', 'Tracking', 'ab ' . hu_tracking_price( 'measurement', 'setup' ), '/kontakt/?type=project&focus=tracking', 'nav_header_door_tracking' ],
	'aufgabe'    => [ 'Test-Sprint anfragen', 'Test-Sprint', hu_format_eur( HU_WHITELABEL_TEST_SPRINT_PRICE ), '/whitelabel-retainer/#aufgabe', 'nav_header_door_whitelabel' ],
	'marktcheck' => [ 'Marktcheck', 'Marktcheck', hu_funnel_doors()['marktcheck']['amount'], '/solar-waermepumpen-leadgenerierung/#marktcheck', 'nav_header_door_marktcheck' ],
	'analyse'    => [ 'Analyse anfragen', 'Analyse', hu_analysis_price(), '/solar-waermepumpen-leadgenerierung/#einstieg', 'nav_header_door_analyse' ],
	'sofort'     => [ 'Sofortkontakt', 'Sofortkontakt', hu_entry_setup_price(), '/kontakt/?type=project&focus=sofortkontakt', 'nav_header_door_sofortkontakt' ],
];

nav_check( array_keys( $door_spec ) === array_keys( $doors ), 'doors include the homepage assessment and the six footer doors' );

foreach ( $door_spec as $key => $spec ) {
	$door = $doors[ $key ] ?? [];
	nav_check(
		[ $spec[0], $spec[1], $spec[2], $spec[3], $spec[4] ] === [
			$door['label'] ?? '',
			$door['short'] ?? '',
			$door['amount'] ?? '',
			str_replace( 'https://hasimuener.de', '', (string) ( $door['url'] ?? '' ) ),
			$door['track'] ?? '',
		],
		"door {$key}: label, amount, target and tracking action match the matrix"
	);
}

// Betrag nur aus dem Kanon. Ein "ab"-Betrag ist die echte Untergrenze dessen, was hinter der Tuer liegt.
nav_check( $doors['tracking']['amount'] === 'ab ' . hu_tracking_price( 'measurement', 'setup' ), 'tracking door amount is the canon measurement setup' );
nav_check( min( HU_TRACKING_STANDARD_SETUP, HU_TRACKING_PRO_SETUP, HU_TRACKING_CUSTOM_SETUP_MIN ) >= HU_TRACKING_MEASUREMENT_SETUP, 'tracking "ab" amount is not above any price of the tracking ladder' );
nav_check( $doors['aufgabe']['amount'] === hu_format_eur( HU_WHITELABEL_TEST_SPRINT_PRICE ), 'White-Label door amount is the canon test sprint price' );
nav_check( $doors['analyse']['amount'] === hu_analysis_price() && $doors['sofort']['amount'] === hu_entry_setup_price(), 'analysis and Sofortkontakt amounts come from the canon' );
nav_check( '' === $doors['projekt']['amount'], 'project door bundles several products and carries no amount' );
nav_check( [ 'tracking' ] === array_keys( array_filter( array_column( $doors, 'amount', 'key' ), static function ( $amount ) { return 0 === strpos( (string) $amount, 'ab ' ); } ) ), 'only the tracking door carries an "ab" amount' );

foreach ( [ 'inc/funnel-doors.php', 'template-parts/site-header.php', 'template-parts/site-footer.php' ] as $source ) {
	nav_check( ! preg_match( '/\d[\d.]*\s*(?:€|EUR|&euro;)/u', (string) file_get_contents( get_stylesheet_directory() . '/' . $source ) ), "{$source}: no price literal, amounts come from the canon" );
}

// Der Schalter HU_FEATURE_SOLAR_DOORS: aus -> #einstieg, an -> eigene Anker. Konstanten lassen
// sich nicht umdefinieren, deshalb ein zweiter Prozess.
$flag_run = shell_exec( escapeshellarg( PHP_BINARY ) . ' -r ' . escapeshellarg( 'define("HU_FEATURE_SOLAR_DOORS", true); require ' . var_export( __DIR__ . '/navigation-harness.php', true ) . '; nav_test_use_context("imprint"); echo json_encode(array_column(hu_funnel_doors(), "url", "key"));' ) );
$flag_on  = json_decode( (string) $flag_run, true );
nav_check( 'https://hasimuener.de/solar-waermepumpen-leadgenerierung/#einstieg' === $doors['analyse']['url'] && str_contains( $doors['sofort']['url'], '/kontakt/' ), 'flag off: analysis keeps its legacy anchor while Sofortkontakt uses the separate contact path' );
nav_check( is_array( $flag_on ) && str_ends_with( (string) $flag_on['analyse'], '/#analyse' ) && str_contains( (string) $flag_on['sofort'], '/kontakt/' ) && str_ends_with( (string) $flag_on['marktcheck'], '/#marktcheck' ), 'flag on: legacy analysis anchor remains, Sofortkontakt stays external, Marktcheck stays on-page' );

// --- 1c. Decision per context ---------------------------------------------------

$expect_funnel = [
	'home'          => [ 'voll', 'projekt', 'freelancer' ],
	'tracking'      => [ 'voll', 'tracking', 'tracking' ],
	'server_side'   => [ 'voll', 'tracking', 'tracking' ],
	'case_study'    => [ 'voll', 'projekt', '' ],
	'solar_cluster' => [ 'voll', 'marktcheck', 'energy' ],
	'about'         => [ 'voll', 'projekt', '' ],
	'references'    => [ 'voll', 'projekt', '' ],
	'takeover'      => [ 'voll', 'projekt', '' ],
	'webdesign'     => [ 'voll', 'projekt', '' ],
	'woocommerce'   => [ 'voll', 'projekt', '' ],
	'technical_seo' => [ 'voll', 'projekt', '' ],
	'contact'       => [ 'voll', null, '' ],
	'agentur_local' => [ 'voll', 'projekt', '' ],
	'imprint'       => [ 'voll', 'projekt', '' ],
	'conversion'    => [ 'voll', 'projekt', '' ],
	'meta_ads_solar' => [ 'voll', 'projekt', '' ],
	'online_marketing' => [ 'voll', 'projekt', '' ],
	'performance'   => [ 'voll', 'projekt', '' ],
	'not_found'     => [ 'voll', 'projekt', '' ],
	'whitelabel'    => [ 'voll', 'aufgabe', 'whitelabel' ],
	'solar'         => [ 'fokus', null, 'energy' ],
	'portal'        => [ 'leser', 'sofort', 'energy' ],
	'portal_checkfox' => [ 'leser', 'marktcheck', 'energy' ],
	'article_lead'  => [ 'leser', 'marktcheck', 'energy' ],
	'article_track' => [ 'leser', 'tracking', 'tracking' ],
	'article_cro'   => [ 'leser', 'projekt', '' ],
	'article_plain' => [ 'leser', 'projekt', '' ],
];

foreach ( array_keys( nav_test_contexts() ) as $context ) {
	nav_test_use_context( $context );
	$decision = hu_funnel_context();
	nav_check( isset( $expect_funnel[ $context ] ) && $expect_funnel[ $context ] === [ $decision['mode'], $decision['door'], $decision['route'] ], "{$context}: funnel decision " . json_encode( $decision ) );
}

// Alle Cluster-Seiten lesen dieselbe Registry; keine zweite Slug-Liste.
foreach ( hu_get_solar_cluster_link_map() as $slug => $cluster_page ) {
	$GLOBALS['nav_test'] = [ 'page' => $slug, 'front' => false, 'template' => '', 'path' => $cluster_page['path'] ];
	$_SERVER['REQUEST_URI'] = $cluster_page['path'];
	$decision = hu_funnel_context();
	nav_check( [ 'voll', 'marktcheck', 'energy' ] === [ $decision['mode'], $decision['door'], $decision['route'] ], "{$slug}: registry routes to the Energy door" );
}

nav_test_use_context( 'imprint' );

$footer_link_items = array_merge( $directory_items, (array) ( $footer['legal'] ?? [] ) );
$tracks            = array_merge(
	array_column( hu_get_primary_navigation_contract(), 'track' ),
	array_column( $footer_link_items, 'track' )
);
nav_check( ! in_array( '', $tracks, true ), 'every header and footer item carries a tracking action' );
nav_check( count( array_column( $footer_link_items, 'track' ) ) === count( array_unique( array_column( $footer_link_items, 'track' ) ) ), 'footer directory and legal tracking actions are unique' );

// --- 2. Rendered surfaces per context ------------------------------------------

$expect_current = [
	'home'          => [],
	'tracking'      => [],
	'server_side'   => [],
	'case_study'    => [],
	'solar_cluster' => [],
	'about'         => [ 'Über mich' => 'page' ],
	'references'    => [ 'Referenzen' => 'page' ],
	'takeover'      => [],
	'webdesign'     => [],
	'woocommerce'   => [],
	'technical_seo' => [],
	'contact'       => [],
	'agentur_local' => [],
	'imprint'       => [],
	'conversion'    => [],
	'meta_ads_solar' => [],
	'online_marketing' => [],
	'performance'   => [],
	'not_found'     => [],
	// Agency and reference pages are distinct destinations.
	'whitelabel'    => [ 'Für Agenturen' => 'page' ],
];

// Mark per context which way the footer register flags as "Ihr Weg" and where its doors point.
$footer_door_order = [ 'projekt', 'tracking', 'aufgabe' ];

$offer_headers = [
	'wordpress-wartung' => [ 'Wartung', '/kontakt/?type=project&focus=wartung', '#preis #blindes-feld #bericht #zusage #fragen' ],
	'ga4-tracking-setup' => [ 'Tracking', '/kontakt/?type=project&focus=tracking', '#diagnose #umfang #architektur #pruefung #angebot #faq' ],
	'wordpress-website-erstellen-lassen' => [ 'Website', '/kontakt/?type=project&focus=website', '#unterschied #beleg #angebot #zeit #fragen' ],
	'wordpress-website-uebernehmen' => [ 'Übernahme', '/kontakt/?type=project&focus=takeover', '#beleg #uebernahme-check #weiterentwicklung #voraussetzungen' ],
	'woocommerce-agentur-hannover' => [ 'Shop', '/kontakt/?type=project&focus=woocommerce', '#ausgangslagen #strecke #beweis #angebot #fragen' ],
	'landingpage-erstellen-lassen' => [ 'Landingpage', '#anfrage', '#beispiel #umfang #abnahme #ablauf #fragen' ],
	'conversion-optimierung' => [ 'Analyse', '/kontakt/?type=analysis&focus=conversion', '#anlass #strecke #analyse #beleg #fragen' ],
	'technisches-seo-wordpress' => [ 'SEO', '/kontakt/?type=project&focus=seo', '#pruefumfang #ki-suche #abnahme #arbeitsbeispiel #abgrenzung' ],
	'wordpress-agentur-hannover' => [ 'Projekt', '/kontakt/?type=project', '#belege #vergleich #zusammenarbeit #woocommerce #hannover #faq' ],
	'webdesign-hannover' => [ 'Website', '/kontakt/?type=project&focus=website', '#kundenweg #domdar #arbeiten #ablauf #kosten #fragen' ],
	'performance-marketing' => [ 'Betreuung', '/kontakt/?type=project&focus=kampagnen', '#beleg #betreuung #ablauf #vergleich #fragen' ],
	'meta-ads-solar-betreuung' => [ 'Betreuung', '/kontakt/?type=project&focus=meta_ads_betreuung', '#bericht #zusammenarbeit #fall #uebergabe' ],
	'online-marketing-freelancer' => [ 'Betreuung', '/kontakt/?type=project&focus=kampagnen', '#umfang #grenzen #vergleich #start #beleg #fragen' ],
	'server-side-tracking-b2b' => [ 'Tracking', '#anfrage', '#umfang #pruefung #pakete #vertiefung #faq #anfrage' ],
];

foreach ( $offer_headers as $slug => $expected ) {
	$GLOBALS['nav_test'] = [ 'path' => '/' . $slug . '/', 'front' => false, 'page' => $slug, 'template' => '' ];
	$_SERVER['REQUEST_URI'] = $GLOBALS['nav_test']['path'];
	$html = nav_test_render( 'template-parts/site-header.php' );
	foreach ( [ 'data-leiste-zeile', 'data-leiste-blatt' ] as $part ) {
		$links = nav_links( $html, "//*[@{$part}]//nav//a" );
		nav_check( explode( ' ', $expected[2] ) === array_column( $links, 'href' ), "{$slug}: {$part} section order" );
		$cta = nav_links( $html, "//*[@{$part}]//a[@data-door]" );
		nav_check( [ $expected[1] ] === array_map( static fn( $link ) => str_replace( 'https://hasimuener.de', '', $link['href'] ), $cta ), "{$slug}: {$part} request" );
	}
}

// Seiten in laufender Messung behalten den bisherigen Fuss bis zum Stichtag.
foreach ( [ 'wordpress-agentur-hannover' => '2027-01-03', 'blog/aroundhome-solar-einordnung' => '2027-01-03', 'woocommerce-agentur-hannover' => '2027-01-12', 'wordpress-wartung' => '2027-01-23', 'wordpress-wartung-kosten' => '2027-01-23' ] as $slug => $last_day ) {
	nav_check( hu_footer_ist_bisher( "/{$slug}/", $last_day ), "{$slug}: previous footer through {$last_day}" );
	nav_check( ! hu_footer_ist_bisher( "/{$slug}/", gmdate( 'Y-m-d', strtotime( $last_day . ' +1 day' ) ) ), "{$slug}: new footer the day after" );
}
nav_check( ! hu_footer_ist_bisher( '/', '2026-12-25' ) && ! hu_footer_ist_bisher( '/ga4-tracking-setup/', '2026-12-25' ), 'every other page shows the new footer at once' );

foreach ( nav_test_contexts() as $context => $definition ) {
	nav_test_use_context( $context );
	$is_previous = hu_footer_ist_bisher( $definition['path'] );
	$mode        = $expect_funnel[ $context ][0];
	$door_key    = $expect_funnel[ $context ][1];
	$footer_html = nav_test_render( 'template-parts/site-footer.php' );
	$footer_x    = nav_dom( $footer_html );
	$register    = nav_links( $footer_html, '//nav[@class="register"]//a' );
	$route_now   = 'energy' === $expect_funnel[ $context ][2] ? '' : $expect_funnel[ $context ][2];

	// Door register: on every page except /kontakt/ and the Money Pages in hu_footer_register_suppressed_templates(),
	// three doors in one click, own way marked, not hidden.
	nav_check( ! preg_match( '/€|\bEUR\b|Preise? netto|Marktcheck|[?&](?:utm_\w+|gclid|fbclid)=/iu', html_entity_decode( $footer_html ) ), "{$context}: no price, Marktcheck or campaign parameters anywhere in the footer" );
	nav_check( 4 === $footer_x->query( '//nav[@class="verzeichnis"]//details/summary[@aria-controls]' )->length, "{$context}: four native group controls in the HTML" );
	if ( in_array( $context, [ 'home', 'contact', 'conversion', 'meta_ads_solar', 'online_marketing', 'performance', 'references', 'takeover', 'technical_seo' ], true ) ) {
		nav_check( 0 === $footer_x->query( '//nav[@class="register"]' )->length, "{$context}: footer skips the door register" );
		nav_check( 1 === $footer_x->query( '//footer[@id="footer"]' )->length && 1 === $footer_x->query( '//nav[@aria-label="Weitere Seiten"]' )->length, "{$context}: footer keeps direct line, directory and sender" );
	} else {
		nav_check( 1 === $footer_x->query( '//nav[@class="register"]' )->length, "{$context}: footer shows the door register" );
		nav_check( $footer_door_order === array_column( $register, 'door' ), "{$context}: every door is one click from the footer, in header order" );
		nav_check( array_map( static function ( $key ) { return 'cta_footer_door_' . $key; }, $footer_door_order ) === array_column( $register, 'track' ), "{$context}: footer doors carry cta_footer_door_<key>" );

		$marked = $footer_x->query( '//div[contains(concat(" ", @class, " "), " ist-hier ")]' );
		nav_check( '' === $route_now ? 0 === $marked->length : ( 1 === $marked->length && 'fuss-weg-' . $route_now . '' === ( $marked->item( 0 )->getAttribute( 'aria-labelledby' ) ) ), "{$context}: own way " . ( '' === $route_now ? 'none marked' : "{$route_now} marked, not hidden" ) );
		nav_check( 3 === $footer_x->query( '//nav[@class="register"]//div[@class="tueren" or contains(@class,"weg")]/p[@class="satz"]' )->length, "{$context}: three main ways stay in the register" );

		foreach ( $register as $door_link ) {
			$spec_row = $door_spec[ $door_link['door'] ];
			$target   = str_replace( 'https://hasimuener.de', '', html_entity_decode( $door_link['href'] ) );
			$on_page  = 0 === strpos( $target, '#' ) && str_ends_with( $spec_row[3], $target ) && 0 === strpos( $spec_row[3], nav_path( $definition['path'] ) );
			nav_check( $spec_row[3] === $target || $on_page, "{$context}: footer door {$door_link['door']} targets " . ( $on_page ? "the anchor {$target} of its own page" : $spec_row[3] ) );
			nav_check( $doors[ $door_link['door'] ]['footer_label'] . ' →' === $door_link['text'], "{$context}: footer door {$door_link['door']} shows only its canonical label and arrow" );
		}
	}

	// On the page that owns the anchors, the doors point at the page itself.
	if ( 'solar' === $context ) {
		nav_check( ! in_array( '#marktcheck', array_column( $register, 'href' ), true ), 'solar: global footer keeps the specialisation in its directory' );
	}

	$expected_offer = null;
	$header_html = nav_test_render( 'template-parts/site-header.php' );
	$row         = nav_links( $header_html, '//nav[@aria-label="Hauptnavigation"]//a' );
	$sheet       = nav_links( $header_html, '//div[@data-leiste-blatt]//nav//a' );
	$trail       = nav_links( $header_html, '//nav[@class="pfad"]//a' );
	$footer_nav  = array_merge(
		nav_links( $footer_html, '//nav[@class="verzeichnis"]//a' ),
		nav_links( $footer_html, '//nav[@class="recht"]//a' )
	);
	$expected_tracks = array_column( $footer_link_items, 'track' );
	$rendered_tracks = array_column( $footer_nav, 'track' );
	nav_check( ( $is_previous ? 'Performance Marketing' : 'Google Ads Betreuung' ) === trim( (string) $footer_x->query( '//nav[@class="verzeichnis"]//a[@data-track-action="cta_footer_nav_performance_marketing"]' )->item( 0 )->textContent ), "{$context}: measured pages keep their previous campaign label" );
	if ( $is_previous ) {
		// Gemessene Seiten bekommen neue Fussziele erst nach ihrem Stichtag.
		$expected_tracks = array_diff( $expected_tracks, [ 'cta_footer_nav_online_marketing_freelancer' ] );
		sort( $expected_tracks );
		sort( $rendered_tracks );
	}
	nav_check( $expected_tracks === $rendered_tracks, "{$context}: every directory and legal link rendered exactly once in contract order" );
	nav_check( ( $is_previous ? 0 : 1 ) === $footer_x->query( '//footer[contains(@class,"fuss--strecke")]' )->length, "{$context}: " . ( $is_previous ? 'previous' : 'new' ) . ' footer' );
	nav_check( $is_previous || 0 === $footer_x->query( '//footer//*[@data-hu-chat-open]' )->length, "{$context}: new footer has no second chat entry" );
	nav_check( 1 === $footer_x->query( '//nav[@class="verzeichnis"]//a[@data-track-action="cta_footer_nav_meta_ads_solar" and @data-track-category="navigation" and @data-track-section="footer"]' )->length, "{$context}: Meta Ads navigation tracking" );
	nav_check( 0 === $footer_x->query( '//nav[@class="verzeichnis"]//a[contains(@href, "?")]' )->length, "{$context}: directory links have no parameters" );
	nav_check( 2 === count( nav_links( $footer_html, '//div[@class="schluss"]/nav[@aria-label="Rechtliches"]//a' ) ), "{$context}: Impressum and Datenschutz sit in the closing line" );
	nav_check( 'Kontakt' === trim( (string) nav_dom( $footer_html )->query( '//*[@class="direkt"]//span[@class="was"]' )->item( 0 )->textContent ), "{$context}: contact line is labelled Kontakt" );
	$header_x    = nav_dom( $header_html );
	$doors_html  = nav_links( $header_html, '//a[contains(concat(" ", @class, " "), " tuer ")]' );
	$header_el   = $header_x->query( '//header' )->item( 0 );
	$wordmark    = $header_x->query( '//a[@rel="home"]' )->item( 0 );
	nav_check( $wordmark && 'nav_header_home' === $wordmark->getAttribute( 'data-track-action' ), "{$context}: wordmark tracks the homepage" );

	$expected_header_class = "leiste leiste--{$mode}" . ( 'home' === $context ? ' st-messkopf tafel' : '' );
	nav_check( $header_el && $expected_header_class === preg_replace( '/ nexus-article-reader-header$/', '', $header_el->getAttribute( 'class' ) ), "{$context}: header renders mode {$mode} with dark measurement tokens only on home" );

	if ( 'voll' === $mode ) {
		nav_check( array_column( $row, 'href' ) === array_column( $sheet, 'href' ), "{$context}: row and sheet list the same targets in the same order" );
		$expected_offer = $offer_headers[ $definition['page'] ] ?? null;
		if ( $expected_offer ) {
			nav_check( $header_el->hasAttribute( 'data-offer-nav' ), "{$context}: offer header" );
			nav_check( explode( ' ', $expected_offer[2] ) === array_column( $sheet, 'href' ), "{$context}: exact offer sections in document order" );
		} else {
			nav_check( [ 'Leistungen', 'Für Agenturen', 'Referenzen', 'Über mich' ] === array_column( $sheet, 'text' ), "{$context}: main navigation focuses on services, agencies, evidence and person" );
			nav_check( 'nav_header_about' === $sheet[3]['track'], "{$context}: person link keeps its tracking action" );
			nav_check( 1 === $header_x->query( '//nav[@aria-label="Hauptnavigation"]//a[@class="beleg"]' )->length && 'Referenzen' === $row[2]['text'], "{$context}: hairline sits before references" );
			nav_check( ! in_array( 'Solar & Wärmepumpe', array_column( $sheet, 'text' ), true ), "{$context}: energy is not a primary-menu topic" );

			$current = [];
			foreach ( $sheet as $link ) {
				if ( '' !== $link['current'] ) {
					$current[ $link['text'] ] = $link['current'];
				}
			}
			nav_check( $expect_current[ $context ] === $current, "{$context}: aria-current " . json_encode( $current, JSON_UNESCAPED_UNICODE ) );

		}
		$toggle = $header_x->query( '//button[@data-leiste-klappe]' )->item( 0 );
		nav_check(
			$toggle && 'false' === $toggle->getAttribute( 'aria-expanded' )
				&& 1 === $header_x->query( '//*[@id="' . $toggle->getAttribute( 'aria-controls' ) . '"]' )->length,
			"{$context}: menu button controls an existing sheet"
		);
	} elseif ( 'fokus' === $mode ) {
		$ladder = nav_links( $header_html, '//nav[@class="leiter"]//a' );
		nav_check( [] === $row && [] === $sheet && 0 === $header_x->query( '//button[@data-leiste-klappe]' )->length, "{$context}: focus mode has no main menu, sheet or menu button" );
		nav_check( [ 'marktcheck' ] === array_column( $ladder, 'door' ), "{$context}: focus ladder is the Marktcheck only" );
		nav_check( [ '#marktcheck' ] === array_column( $ladder, 'href' ), "{$context}: focus ladder points at anchors of the page" );
		nav_check( [ 'nav_header_door_marktcheck' ] === array_column( $ladder, 'track' ), "{$context}: focus ladder keeps the nav_header_door_* actions" );
		nav_check(
			[ 'Marktcheck ' . $door_spec['marktcheck'][2] ] === array_column( $ladder, 'text' ),
			"{$context}: focus ladder shows each step with its canon amount"
		);
	} else {
		nav_check( [] === $row && [] === $sheet && 0 === $header_x->query( '//button[@data-leiste-klappe]' )->length, "{$context}: reader mode has no main menu, sheet or menu button" );
		nav_check( [ 'Wissen' ] === [ $trail[0]['text'] ?? '' ] && [ 'article_reader_back_blog', 'article_reader_open_dossier' ] === array_column( $trail, 'track' ), "{$context}: article path Wissen / dossier keeps its tracking" );
		nav_check( $header_el && false !== strpos( $header_el->getAttribute( 'class' ), 'nexus-article-reader-header' ), "{$context}: reader hook class stays for the article stylesheets" );
		// Das Dossier-Etikett steht als CSS-String im Beitrag: Umlaute roh, kein JSON-Escape (\u00f6 ist in CSS kein Escape).
		nav_check( 1 === preg_match( '/content: "([^"]*)";/', $header_html, $label_match ) && false === strpos( $label_match[1], '\\u' ) && html_entity_decode( strip_tags( $trail[1]['text'] ?? '' ) ) === $label_match[1], "{$context}: dossier label is a plain CSS string equal to the path label" );
	}

	// One door per context, the same one in the row and in the sheet.
	if ( null === $door_key ) {
		nav_check( [] === $doors_html, "{$context}: no header door" );
	} else {
		$spec = $door_spec[ $door_key ];
		if ( $expected_offer ) {
			$spec[0] = $expected_offer[0] . ' anfragen';
			$spec[1] = $expected_offer[0];
			$spec[3] = $expected_offer[1];
		}
		nav_check( count( $doors_html ) === ( 'voll' === $mode ? 2 : 1 ), "{$context}: door " . ( 'voll' === $mode ? 'in row and sheet' : 'in the row' ) );

		foreach ( $doors_html as $door_link ) {
			nav_check(
				$door_key === $door_link['door'] && $spec[4] === $door_link['track'] && $spec[3] === str_replace( 'https://hasimuener.de', '', html_entity_decode( $door_link['href'] ) ),
				"{$context}: door {$door_key} carries data-door, tracking action and target"
			);
		}

		$door_xpath = nav_dom( $header_html );
		$label      = trim( (string) $door_xpath->query( '(//a[contains(@class,"tuer")])[1]/span[@class="lang"]' )->item( 0 )->textContent );
		$short      = trim( (string) $door_xpath->query( '(//a[contains(@class,"tuer")])[1]/span[@class="kurz"]' )->item( 0 )->textContent );
		$amount     = $door_xpath->query( '(//a[contains(@class,"tuer")])[1]/span[@class="preis"]' )->item( 0 );
		nav_check(
			trim( $spec[0] . ' →' ) === $label || $spec[0] === trim( str_replace( '→', '', $label ) ),
			"{$context}: door label {$spec[0]}"
		);
		nav_check( $spec[1] === $short, "{$context}: door short label {$spec[1]}" );
		nav_check( '' === $spec[2] ? null === $amount : ( $amount && $spec[2] === trim( $amount->textContent ) ), "{$context}: door amount " . ( '' === $spec[2] ? 'none' : $spec[2] ) );
	}

	if ( in_array( $context, [ 'tracking', 'server_side' ], true ) ) {
		nav_check( 'fuss-weg-tracking' === $footer_x->query( '//div[contains(@class,"ist-hier")]' )->item( 0 )->getAttribute( 'aria-labelledby' ), "{$context}: both tracking pages mark the tracking way" );
	}

	if ( 'home' === $context ) {
		$sig = $header_x->query( '//a[contains(@class,"sig")]' )->item( 0 );
		nav_check( $sig && 'page' === $sig->getAttribute( 'aria-current' ), 'home: wordmark marks the current page' );
	}

	foreach ( array_merge( $row, $sheet, $trail, $footer_nav ) as $link ) {
		$href = $link['href'];
		if ( $expected_offer && in_array( $href, explode( ' ', $expected_offer[2] ), true ) ) {
			continue;
		}
		if ( 0 !== strpos( $href, 'https://hasimuener.de' ) ) {
			nav_check( 1 === preg_match( '#^(mailto:|tel:|https://www\.linkedin\.com/)#', $href ), "{$context}: external link is intended: {$href}" );
			continue;
		}
		$path     = nav_path( $href );
		$fragment = (string) wp_parse_url( $href, PHP_URL_FRAGMENT );
		nav_check( ! in_array( $path, $retired, true ) && 'marktcheck' !== $fragment, "{$context}: no retired or Marktcheck target outside the door: {$href}" );
		nav_check(
			'' === $fragment ? in_array( $path, $known_paths, true ) : in_array( $path . '#' . $fragment, $known_anchors, true ),
			"{$context}: known public route: {$href}"
		);
		nav_check( '' !== $link['track'], "{$context}: tracked: {$link['text']}" );
	}

	// Marktcheck is a door of the Energy context only (AGENTS.md): header doors on other routes never point at it.
	foreach ( $doors_html as $door_link ) {
		$path     = nav_path( $door_link['href'] );
		$fragment = (string) wp_parse_url( html_entity_decode( $door_link['href'] ), PHP_URL_FRAGMENT );
		nav_check( ! in_array( $path, $retired, true ), "{$context}: door target is not retired: {$door_link['href']}" );
		nav_check( 'marktcheck' !== $fragment || 'energy' === $expect_funnel[ $context ][2], "{$context}: a Marktcheck door appears only in the Energy context" );
		nav_check( '' !== $door_link['track'] && '' !== $door_link['door'], "{$context}: door is tracked and keyed" );
	}

	$generic_to_specialist = array_filter( array_merge( $row, $footer_nav ), static function ( $link ) {
		return 'Tracking' === $link['text'] && '/server-side-tracking-b2b/' === nav_path( $link['href'] );
	} );
	nav_check( [] === $generic_to_specialist, "{$context}: plain \"Tracking\" never points at the specialist page" );
}

// --- 2b. White-Label landing page keeps its own header and leads to the project enquiry ----

nav_test_use_context( 'whitelabel' );
ob_start();
get_template_part( 'template-parts/whitelabel-header', null, [
	'home_url'   => home_url( '/' ),
	'brand'      => 'HAŞIM ÜNER',
	'home_label' => 'Startseite',
	'form_url'   => home_url( '/whitelabel-retainer/?case=aufgabe#aufgabe' ),
	'nav'        => [ [ '#lieferfelder', 'Leistungen', 'nav_whitelabel_services' ], [ '#faq', 'Fragen', 'nav_whitelabel_faq' ] ],
] );
$wl_header = (string) ob_get_clean();
$wl_x      = nav_dom( $wl_header );
$wl_door   = $wl_x->query( '//a[contains(@class,"tuer")]' )->item( 0 );
nav_check( null !== $wl_door && 'aufgabe' === $wl_door->getAttribute( 'data-door' ), 'white-label header retains the task form door' );
nav_check( null !== $wl_door && 'cta_whitelabel_header_task_brief' === $wl_door->getAttribute( 'data-track-action' ) && 'whitelabel_header' === $wl_door->getAttribute( 'data-track-section' ), 'white-label door keeps its existing tracking action' );
nav_check( null !== $wl_door && $wl_door->hasAttribute( 'data-wl-form-link' ), 'white-label door keeps data-wl-form-link for whitelabel.js' );
nav_check( null !== $wl_door && str_ends_with( $wl_door->getAttribute( 'href' ), '#aufgabe' ), 'white-label door targets the form anchor' );
nav_check( null !== $wl_door && str_contains( $wl_door->textContent, 'Projekt einschätzen lassen' ) && ! str_contains( $wl_door->textContent, '€' ), 'white-label header invites a project assessment' );
nav_check( [ 'nav_whitelabel_services', 'nav_whitelabel_faq' ] === array_column( nav_links( $wl_header, '//nav[@data-wl-anker]//a' ), 'track' ), 'white-label page anchors keep their nav_whitelabel_* actions' );
nav_check( 'nav_whitelabel_home' === ( nav_links( $wl_header, '//a[contains(@class,"sig")]' )[0]['track'] ?? '' ), 'white-label wordmark keeps nav_whitelabel_home' );
nav_check( false !== strpos( (string) file_get_contents( get_stylesheet_directory() . '/page-whitelabel-retainer.php' ), "'template-parts/whitelabel-header'" ), 'white-label template renders its header through the partial' );

// --- 3. 404 recovery links ----------------------------------------------------

nav_test_use_context( 'not_found' );
$not_found = nav_links( nav_test_render( '404.php' ), '//div[contains(@class,"nexus-404__links")]//a' );
nav_check( [ 'Startseite', 'Leistungen', 'Für Agenturen', 'Referenzen', 'Über mich', 'Blog' ] === array_column( $not_found, 'text' ), '404: recovery links mirror the header routes' );
nav_check( ! preg_grep( '/marktcheck/i', array_column( $not_found, 'href' ) ), '404: no sitewide Marktcheck link' );
nav_check( count( $not_found ) === count( array_unique( array_column( $not_found, 'track' ) ) ), '404: tracking actions are unique' );

// Die Solar-Seite hat genau einen Kopf: die Leiste im Modus fokus. Die frueher im Template
// stehende Kopfzeile (.strecke-kopfleiste) wuerde sie verdoppeln.
$solar_template = (string) file_get_contents( get_stylesheet_directory() . '/page-solar-waermepumpen-leadgenerierung.php' );
nav_check( false === strpos( $solar_template, '<header' ) && false === strpos( $solar_template, 'strecke-kopfleiste' ), 'solar: the page template carries no header of its own' );
nav_check( false === strpos( (string) file_get_contents( get_stylesheet_directory() . '/assets/css/anfragestrecke.css' ), 'strecke-kopfleiste' ), 'solar: no leftover Kopfleiste styles' );
// Am Render-Ergebnis: Kopf der Harness (Leiste, Modus fokus) plus das echte Seitentemplate.
$solar_page = (string) shell_exec( 'php ' . escapeshellarg( __DIR__ . '/render-page.php' ) . ' solar page-solar-waermepumpen-leadgenerierung.php assets/css/system.css 2>/dev/null' );
nav_check( '' !== $solar_page && 1 === preg_match_all( '/<header\b[^>]*\bclass="leiste\b/s', $solar_page ) && false === strpos( $solar_page, 'strecke-kopfleiste' ), 'solar: the rendered page has exactly one header, the bar in mode fokus' );

echo $failures ? "\n{$failures} navigation invariant(s) failed.\n" : "\nNavigation contract ok.\n";
exit( $failures ? 1 : 0 );
