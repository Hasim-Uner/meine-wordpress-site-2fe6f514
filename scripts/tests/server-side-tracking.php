<?php
/**
 * Deterministic contract test for /server-side-tracking-b2b/.
 *
 * Verifies the rendered PHP template markup, interactive state containers,
 * REG. 01-06 register anchors, visible Dual-View blocks (zero details inside
 * #vertiefung), DSGVO & Anbieterwahl H2s, glossary links, /server-side-tracking-gtm/
 * link, headline punctuation rules, dark form contract, and aligned Service
 * + FAQ JSON-LD schema.
 */

define( 'ABSPATH', sys_get_temp_dir() . '/' );

error_reporting( E_ALL );
set_error_handler( static function ( $severity, $message, $file, $line ) {
	throw new ErrorException( $message, 0, $severity, $file, $line );
} );

function sst_check( bool $condition, string $message ): void {
	if ( ! $condition ) {
		throw new RuntimeException( 'FAIL: ' . $message );
	}
	echo "PASS {$message}\n";
}

$root = dirname( __DIR__, 2 );
$cmd  = sprintf(
	'php %s server_side page-server-side-tracking-b2b.php assets/css/system.css,assets/css/contact.css,assets/css/server-side-tracking.css',
	escapeshellarg( __DIR__ . '/render-page.php' )
);

$output = [];
$code   = 0;
exec( $cmd, $output, $code );
sst_check( 0 === $code, 'render-page.php renders page-server-side-tracking-b2b.php with exit 0' );
$html = implode( "\n", $output );
sst_check( '' !== trim( $html ), 'rendered HTML is non-empty' );

$dom = new DOMDocument( '1.0', 'UTF-8' );
libxml_use_internal_errors( true );
$dom->loadHTML( '<?xml encoding="utf-8" ?>' . $html );
libxml_clear_errors();
$xpath = new DOMXPath( $dom );

// 1. Root wrapper & skip-link invariants.
$primary = $xpath->query( '//div[@id="primary" and contains(@class, "hu-sst") and contains(@class, "doku") and contains(@class, "sst-product-page")]' );
sst_check( 1 === $primary->length, '#primary keeps hu-sst, doku, and sst-product-page classes' );

// 2. Hero monitor with 3 clickable scenarios + sst.ihre-domain.de.
foreach ( [ 'itp', 'dedup', 'consent' ] as $scenario ) {
	$tab   = $xpath->query( sprintf( '//button[@data-sst-scenario="%s"]', $scenario ) );
	$panel = $xpath->query( sprintf( '//div[@data-sst-scenario-panel="%s"]', $scenario ) );
	sst_check( 1 === $tab->length && 1 === $panel->length, "Hero monitor exposes tab and panel for scenario {$scenario}" );
}
sst_check( str_contains( $html, 'sst.ihre-domain.de' ), 'Hero monitor shows first-party domain sst.ihre-domain.de' );

// 3. REG. 01-06 register links resolve to existing sections.
$expected_anchors = [ 'umfang', 'pruefung', 'pakete', 'vertiefung', 'faq', 'anfrage' ];
$reg_links        = $xpath->query( '//header[@data-offer-nav]//*[@data-leiste-zeile]//nav//a[@href]' );
sst_check( 6 === $reg_links->length, 'Header navigation contains all 6 entries (REG. 01-06)' );
$found_anchors = [];
foreach ( $reg_links as $link ) {
	$href = ltrim( (string) $link->getAttribute( 'href' ), '#' );
	$found_anchors[] = $href;
	$target = $xpath->query( sprintf( '//*[@id="%s"]', $href ) );
	sst_check( $target->length >= 1, "Register link #{$href} targets an existing element ID" );
}
sst_check( $expected_anchors === $found_anchors, 'Register links follow expected section order' );

// 4. Signal loss chart, 4-stage decision fit, Paralleltest-Diff (3 cases), E3 Case progression.
sst_check( $xpath->query( '//*[@data-sst-chart]' )->length >= 2, 'Signalverlust-Graph and Case progression carry data-sst-chart hooks' );
foreach ( [ 'form_lead', 'meta_hybrid', 'consent_denied' ] as $diff_key ) {
	$tab   = $xpath->query( sprintf( '//button[@data-sst-diff-tab="%s"]', $diff_key ) );
	$panel = $xpath->query( sprintf( '//div[@data-sst-diff-panel="%s"]', $diff_key ) );
	sst_check( 1 === $tab->length && 1 === $panel->length, "Paralleltest-Diff renders tab and panel for {$diff_key}" );
}

require_once $root . '/blocksy-child/inc/canon/pricing-canon.php';
require_once $root . '/blocksy-child/inc/canon/e3-proof-canon.php';

if ( ! function_exists( 'home_url' ) ) {
	function home_url( $path = '' ) {
		return 'https://hasimuener.de' . ( '' !== $path && '/' !== $path[0] ? '/' : '' ) . $path;
	}
}

foreach ( hu_tracking_product_ladder() as $stage_key => $product ) {
	sst_check( str_contains( $html, $product['price'] ), "Rendered page contains canonical price for stage {$stage_key}" );
}
$sst_effect = hu_e3_metric( 'sst_effect' );
sst_check( '' !== $sst_effect && str_contains( $html, $sst_effect ), 'Rendered page displays canonical sst_effect metric' );
sst_check( str_contains( $html, 'Vorher-nachher-Vergleich' ), 'Case progression retains honest Vorher-nachher disclaimer' );

// 5. Section #vertiefung: zero <details>, Dual-View controls, visible H2s for DSGVO & Anbieterwahl, glossary links, /server-side-tracking-gtm/.
$vertiefung_details = $xpath->query( '//section[@id="vertiefung"]//details' );
sst_check( 0 === $vertiefung_details->length, '#vertiefung replaces all 5 former accordions with visible Dual-View blocks (0 details)' );
foreach ( [ 'business', 'tech', 'all' ] as $view ) {
	$btn = $xpath->query( sprintf( '//section[@id="vertiefung"]//button[@data-sst-view="%s"]', $view ) );
	sst_check( 1 === $btn->length, "Dual-View toggle button present for {$view}" );
}
$h2_texts = [];
foreach ( $xpath->query( '//section[@id="vertiefung"]//h2' ) as $h2 ) {
	$h2_texts[] = trim( $h2->textContent );
}
$has_dsgvo_h2    = false;
$has_anbieter_h2 = false;
foreach ( $h2_texts as $text ) {
	if ( str_contains( $text, 'DSGVO' ) ) {
		$has_dsgvo_h2 = true;
	}
	if ( str_contains( $text, 'Anbieterwahl' ) ) {
		$has_anbieter_h2 = true;
	}
}
sst_check( $has_dsgvo_h2, 'Visible H2 in #vertiefung covers DSGVO' );
sst_check( $has_anbieter_h2, 'Visible H2 in #vertiefung covers Anbieterwahl' );

$gtm_links = $xpath->query( '//section[@id="vertiefung"]//a[contains(@href, "/server-side-tracking-gtm/")]' );
sst_check( $gtm_links->length >= 1, 'Visible link to /server-side-tracking-gtm/ is outside any <details>' );

foreach ( [ 'attribution', 'consent-mode', 'data-layer' ] as $slug ) {
	$g_links = $xpath->query( sprintf( '//a[contains(@href, "/glossar/%s/")]', $slug ) );
	sst_check( $g_links->length >= 1, "Glossary link for {$slug} rendered" );
}

// 6. Headline punctuation rule (no em-dash or en-dash in h1, h2, h3).
foreach ( $xpath->query( '//div[@id="primary"]//h1 | //div[@id="primary"]//h2 | //div[@id="primary"]//h3' ) as $heading ) {
	$text = $heading->textContent;
	sst_check( ! str_contains( $text, '—' ) && ! str_contains( $text, '–' ), "Headline free of em/en-dashes: {$text}" );
}

// 7. Form contract & Quick-Chips on dark .tafel (with real CRM/contact options loaded).
$with_options_cmd = sprintf(
	'php -r %s',
	escapeshellarg(
		sprintf(
			'require %s; function nexus_get_inquiry_referral_options(){return ["empfehlung"=>"Empfehlung","suche"=>"Google"];} function nexus_get_contact_ad_platform_options(){return ["google_ads"=>"Google Ads","meta"=>"Meta"];} function nexus_get_contact_ad_budget_options(){return ["1000_5000"=>"1.000 – 5.000 € pro Monat"];} require %s;',
			var_export( __DIR__ . '/glossary-links-harness.php', true ),
			var_export( __DIR__ . '/render-page.php', true )
		)
	)
);
// Use direct env/shim inline via php -r that sets argv for render-page.php.
$full_html = shell_exec(
	sprintf(
		'php -r %s server_side page-server-side-tracking-b2b.php assets/css/system.css,assets/css/contact.css,assets/css/server-side-tracking.css',
		escapeshellarg(
			'define("WP_TESTS_SHIM", true);' .
			'function nexus_get_inquiry_referral_options(){return ["empfehlung"=>"Empfehlung","suche"=>"Google oder andere Suche"];}' .
			'function nexus_get_contact_ad_platform_options(){return ["google_ads"=>"Google Ads","meta"=>"Meta (Facebook/Instagram)"];}' .
			'function nexus_get_contact_ad_budget_options(){return ["under_1000"=>"unter 1.000 € pro Monat","1000_5000"=>"1.000 – 5.000 € pro Monat"];}' .
			'$argv = ["render-page.php","server_side","page-server-side-tracking-b2b.php","assets/css/system.css"];' .
			'require ' . var_export( __DIR__ . '/render-page.php', true ) . ';'
		)
	)
);
$full_dom = new DOMDocument( '1.0', 'UTF-8' );
libxml_use_internal_errors( true );
$full_dom->loadHTML( '<?xml encoding="utf-8" ?>' . (string) $full_html );
libxml_clear_errors();
$full_xpath = new DOMXPath( $full_dom );

$dark_form = $full_xpath->query( '//section[@id="anfrage"]//div[contains(@class, "tafel")]//form[@data-contact-form]' );
sst_check( 1 === $dark_form->length, '#anfrage wraps the contact form inside a dark .tafel container' );

$chips_before_textarea = $full_xpath->query( '//div[@data-contact-field="message"]//div[@data-sst-chips]/following-sibling::textarea[@id="contact-message"]' );
sst_check( 1 === $chips_before_textarea->length, 'Problem Quick-Chips sit directly before #contact-message' );
sst_check( $full_xpath->query( '//button[@data-sst-chip]' )->length >= 4, 'At least 4 problem Quick-Chips rendered' );

$required_controls = [
	'//input[@name="form_origin" and @value="sst"]',
	'//input[@name="request_type" and @value="project"]',
	'//select[@name="focus"]//option[@value="tracking"]',
	'//input[@name="name"]',
	'//input[@name="email"]',
	'//input[@name="website_url"]',
	'//textarea[@name="message"]',
	'//select[@name="referral_source"]/option[@value="suche"]',
	'//input[@name="company"]',
	'//input[@name="ad_platform_google_ads"]',
	'//select[@name="ad_budget"]/option[@value="1000_5000"]',
	'//textarea[@name="tracking_setup"]',
	'//input[@name="consent_tool"]',
	'//input[@name="consent"]',
	'//input[@name="company_website"]',
	'//button[@data-contact-submit]',
	'//div[@data-contact-feedback]',
];
foreach ( $required_controls as $query ) {
	sst_check( $full_xpath->query( $query )->length >= 1, "Form preserves required control: {$query}" );
}

// 8. JSON-LD Service & FAQPage verification.
$scripts        = $xpath->query( '//div[@id="primary"]/script[@type="application/ld+json"]' );
$service_schema = null;
$faq_schema     = null;
foreach ( $scripts as $script ) {
	$decoded = json_decode( $script->textContent, true );
	if ( is_array( $decoded ) && 'Service' === ( $decoded['@type'] ?? '' ) ) {
		$service_schema = $decoded;
	}
	if ( is_array( $decoded ) && 'FAQPage' === ( $decoded['@type'] ?? '' ) ) {
		$faq_schema = $decoded;
	}
}
sst_check( is_array( $service_schema ), 'Service JSON-LD emitted' );
sst_check( 'https://hasimuener.de/server-side-tracking-b2b/#service' === ( $service_schema['@id'] ?? '' ), 'Service @id matches /server-side-tracking-b2b/#service' );
sst_check( 'https://hasimuener.de/server-side-tracking-b2b/' === ( $service_schema['url'] ?? '' ), 'Service url matches /server-side-tracking-b2b/' );
sst_check( 'https://hasimuener.de/server-side-tracking-b2b/#webpage' === ( $service_schema['mainEntityOfPage']['@id'] ?? '' ), 'Service mainEntityOfPage links to #webpage' );
sst_check( 3 === count( $service_schema['offers'] ?? [] ), 'Service offers include stages 2-4' );
foreach ( $service_schema['offers'] as $idx => $offer ) {
	$offer_url = (string) ( $offer['url'] ?? '' );
	sst_check( str_starts_with( $offer_url, 'https://hasimuener.de/server-side-tracking-b2b/' ), "Service offer #{$idx} points to /server-side-tracking-b2b/: {$offer_url}" );
}

$faq_details_count = $xpath->query( '//section[@id="faq"]//details' )->length;
sst_check( is_array( $faq_schema ) && count( $faq_schema['mainEntity'] ?? [] ) === $faq_details_count, 'FAQPage schema count matches visible FAQ details count' );

// 9. SEO Meta description & org-schema WebPage mainEntity check.
$seo_meta_src = file_get_contents( $root . '/blocksy-child/inc/seo-meta.php' );
sst_check( false !== $seo_meta_src && str_contains( $seo_meta_src, 'Consent-Gate, DSGVO-Doku und Paralleltest' ), 'seo-meta.php carries sharpened SST meta description' );

$org_schema_src = file_get_contents( $root . '/blocksy-child/inc/org-schema.php' );
sst_check( false !== $org_schema_src && str_contains( $org_schema_src, "'server-side-tracking-b2b' === \$slug" ), 'org-schema.php links WebPage mainEntity to #service for server-side-tracking-b2b' );

echo "OK server-side-tracking\n";
