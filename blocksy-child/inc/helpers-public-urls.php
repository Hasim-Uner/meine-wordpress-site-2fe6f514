<?php
/**
 * Public URLs and route contexts.
 *
 * Einzige Quelle für interne Ziel-URLs, Seiten-IDs und Kontextfragen der öffentlichen Routen. Geladen von helpers.php.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the canonical public URL for one versioned service cluster route.
 *
 * Cluster routes stay on stable public slugs even if legacy editor pages with
 * shorter aliases still exist in the database.
 *
 * @param string $slug     Canonical cluster slug.
 * @param string $fallback Optional fallback URL.
 * @return string
 */
function nexus_get_service_cluster_route_url( $slug, $fallback = '' ) {
	$slug = sanitize_title( (string) $slug );

	if ( '' === $slug ) {
		return $fallback ? $fallback : home_url( '/' );
	}

	return home_url( '/' . $slug . '/' );
}

/**
 * Resolve the versioned set of primary public URLs used for SEO and internal linking.
 *
 * Keep all canonical internal targets in one place so template, footer, cockpit and
 * editorial bridges point to the same primary URLs.
 *
 * @return array<string, string>
 */
function nexus_get_primary_public_url_map() {
	static $urls = null;

	if ( is_array( $urls ) ) {
		return $urls;
	}

	$request_url = function_exists( 'hu_get_request_analysis_url' ) ? hu_get_request_analysis_url() : home_url( '/solar-waermepumpen-leadgenerierung/#marktcheck' );
	$agentur_url = nexus_get_page_url(
		[ 'wordpress-agentur-hannover', 'wordpress-agentur' ],
		home_url( '/wordpress-agentur-hannover/' )
	);
	// Generic technical SEO has its own offer. The local agency intent keeps
	// its separate URL; query ownership and article next steps stay distinct.
	// Conversion-Links führen zur Leistung "Anfragestrecken & Landingpages"
	// auf der Startseite.
	$seo_url     = home_url( '/technisches-seo-wordpress/' );
	$cro_url     = home_url( '/#angebot-funnel' );
	// Wartung hat seit 2026-10-24 eine eigene nationale Route.
	$wartung_url = nexus_get_page_url( [ 'wordpress-wartung' ], home_url( '/wordpress-wartung/' ) );
	$cwv_url     = $seo_url . '#pruefumfang';

	$urls = [
		'home'                 => home_url( '/' ),
		'blog'                 => function_exists( 'nexus_get_blog_posts_url' ) ? nexus_get_blog_posts_url() : home_url( '/blog/' ),
		'audit'                => $request_url,
		'audit_linkedin'       => $request_url,
		'results'              => function_exists( 'nexus_get_results_url' ) ? nexus_get_results_url() : home_url( '/case-study-solar-leadgenerierung/' ),
		'glossary'             => nexus_get_page_url(
			[ 'glossar' ],
			home_url( '/glossar/' )
		),
		'agentur'              => $agentur_url,
		'seo'                  => $seo_url,
		'wartung'              => $wartung_url,
		'tracking'             => nexus_get_service_cluster_route_url(
			'ga4-tracking-setup',
			home_url( '/ga4-tracking-setup/' )
		),
		'cwv'                  => $cwv_url,
		'cro'                  => $cro_url,
		'performance_marketing'=> nexus_get_service_cluster_route_url(
			'performance-marketing',
			home_url( '/performance-marketing/' )
		),
		'landingpage'          => nexus_get_page_url(
			[ 'landingpage-erstellen-lassen' ],
			home_url( '/landingpage-erstellen-lassen/' )
		),
		'conversion'           => nexus_get_page_url(
			[ 'conversion-optimierung' ],
			home_url( '/conversion-optimierung/' )
		),
		'website'              => nexus_get_page_url(
			[ 'wordpress-website-erstellen-lassen' ],
			home_url( '/wordpress-website-erstellen-lassen/' )
		),
		'tools'                => $request_url,
		'performance_analysis' => $request_url,
		'about'                => nexus_get_page_url(
			[ 'hasim-uener', 'uber-mich' ],
			home_url( '/hasim-uener/' )
		),
		'contact'              => function_exists( 'nexus_get_contact_url' ) ? nexus_get_contact_url() : home_url( '/kontakt/' ),
		'impressum'            => nexus_get_page_url(
			[ 'impressum' ],
			home_url( '/impressum/' )
		),
		'datenschutz'          => nexus_get_page_url(
			[ 'datenschutz' ],
			home_url( '/datenschutz/' )
		),
		'e3'                   => nexus_get_page_url(
			[ 'case-study-solar-leadgenerierung', 'e3-new-energy', 'case-studies/e3-new-energy', 'case-e3' ],
			home_url( '/case-study-solar-leadgenerierung/' )
		),
		'energy'               => function_exists( 'nexus_get_energy_systems_url' ) ? nexus_get_energy_systems_url() : home_url( '/solar-waermepumpen-leadgenerierung/' ),
		'solar_leads_alternative' => nexus_get_page_url(
			[ 'solar-leads-kaufen-alternative' ],
			home_url( '/solar-leads-kaufen-alternative/' )
		),
		'solar_leads_cost_study' => nexus_get_page_url(
			[ 'solar-leads-kaufen-alternative' ],
			home_url( '/solar-leads-kaufen-alternative/' )
		) . '#kosten',
		'solar_leads_tco'      => nexus_get_page_url(
			[ 'solar-leads-kaufen-alternative' ],
			home_url( '/solar-leads-kaufen-alternative/' )
		) . '#vergleich',
		'solar_cpl'            => nexus_get_page_url(
			[ 'solar-leads-kaufen-alternative' ],
			home_url( '/solar-leads-kaufen-alternative/' )
		) . '#kosten',
		'solar_funnel'         => nexus_get_page_url(
			[ 'solar-waermepumpen-leadgenerierung' ],
			home_url( '/solar-waermepumpen-leadgenerierung/' )
		) . '#strecke',
		'solar_tracking'       => nexus_get_page_url(
			[ 'server-side-tracking-b2b' ],
			home_url( '/server-side-tracking-b2b/' )
		),
		'request'              => $request_url,
		'whitelabel'           => function_exists( 'nexus_get_whitelabel_page_url' ) ? nexus_get_whitelabel_page_url() : home_url( '/whitelabel-retainer/' ),
		'seo_category'         => nexus_get_category_url( 'seo', home_url( '/category/seo/' ) ),
		'tracking_category'    => nexus_get_category_url( 'tracking', home_url( '/category/tracking/' ) ),
		'cro_category'         => nexus_get_category_url( 'cro', home_url( '/category/cro/' ) ),
		'performance_category' => nexus_get_category_url( 'wordpress-performance', home_url( '/category/wordpress-performance/' ) ),
	];

	return $urls;
}

/**
 * Resolve a single primary public URL by semantic key.
 *
 * @param string $key      URL key from nexus_get_primary_public_url_map().
 * @param string $fallback Optional fallback URL.
 * @return string
 */
function nexus_get_primary_public_url( $key, $fallback = '' ) {
	$key = (string) $key;
	$map = nexus_get_primary_public_url_map();

	if ( isset( $map[ $key ] ) && '' !== (string) $map[ $key ] ) {
		return (string) $map[ $key ];
	}

	return $fallback ? $fallback : home_url( '/' );
}

/**
 * Resolve the former audit page URL.
 *
 * The standalone Growth Audit and System-Diagnose page are retired; keep this
 * helper as a compatibility alias so older CTA surfaces route into the
 * marketcheck on the solar landing page.
 *
 * @return string
 */
function nexus_get_audit_url() {
	return function_exists( 'hu_get_request_analysis_url' ) ? hu_get_request_analysis_url() : home_url( '/solar-waermepumpen-leadgenerierung/#marktcheck' );
}

/**
 * Resolve the canonical energy systems landing page URL.
 *
 * @return string
 */
function nexus_get_energy_systems_url() {
	$page_id = nexus_get_page_id( [ 'solar-waermepumpen-leadgenerierung' ] );

	if ( $page_id ) {
		return get_permalink( $page_id );
	}

	$template_page_id = nexus_get_page_id_by_template( 'page-solar-waermepumpen-leadgenerierung.php' );

	if ( $template_page_id ) {
		$permalink = get_permalink( $template_page_id );
		$path      = trailingslashit( '/' . ltrim( (string) wp_parse_url( $permalink, PHP_URL_PATH ), '/' ) );

		if ( '/website-fuer-solar-und-waermepumpen-anbieter/' !== $path ) {
			return $permalink;
		}
	}

	return home_url( '/solar-waermepumpen-leadgenerierung/' );
}

/**
 * Resolve the canonical hard-CTA URL for qualified request analysis.
 *
 * @return string
 */
function nexus_get_primary_request_url() {
	return function_exists( 'hu_get_request_analysis_url' ) ? hu_get_request_analysis_url() : home_url( '/solar-waermepumpen-leadgenerierung/#marktcheck' );
}

/**
 * Return the canonical hard-CTA label for the solar inquiry flow.
 *
 * @return string
 */
function nexus_get_primary_request_cta_label() {
	return 'Marktcheck mit Fit-Entscheid starten';
}

/**
 * Resolve the primary results hub page ID.
 *
 * @return int
 */
function nexus_get_results_page_id() {
	$canonical_page_id = nexus_get_page_id( [ 'ergebnisse' ] );

	if ( $canonical_page_id ) {
		return $canonical_page_id;
	}

	// Der Hub hiess bis 2026-09 page-case-studies-e-commerce.php. In WordPress
	// gespeicherte Template-Zuweisungen zeigen weiter auf den alten Namen, also
	// bleibt er als zweiter Versuch stehen.
	foreach ( [ 'page-ergebnisse.php', 'page-case-studies-e-commerce.php' ] as $template ) {
		$template_page_id = nexus_get_page_id_by_template( $template );

		if ( $template_page_id ) {
			return $template_page_id;
		}
	}

	return nexus_get_page_id( [ 'case-studies-e-commerce', 'case-studies' ] );
}

/**
 * Determine whether the current request renders the results hub itself.
 *
 * Enger als nexus_is_results_context(): nur die Hub-Route, nicht der ganze
 * Proof-Bereich. wp_head laeuft vor template_include, deshalb entscheidet hier
 * die Seite, nicht das aufgeloeste Template.
 *
 * @return bool
 */
function hu_is_results_hub_request() {
	if ( is_admin() || ! is_page() ) {
		return false;
	}

	$results_page_id = nexus_get_results_page_id();

	if ( $results_page_id && is_page( $results_page_id ) ) {
		return true;
	}

	return is_page( [ 'ergebnisse', 'case-studies-e-commerce', 'case-studies' ] );
}

/**
 * Resolve the primary results URL.
 *
 * Der Hub /ergebnisse/ ist seit 2026-09-25 stillgelegt: veraltetes Menue,
 * alte Antwortzeit und Details, die den anonymisierten Fall wiedererkennbar
 * machten. Der Nachweis ist die Fallstudie. Jeder Verweis auf "Ergebnisse"
 * zeigt deshalb direkt dorthin, ohne Umweg ueber die Weiterleitung in
 * nexus_redirect_legacy_results_path().
 *
 * Nicht ueber nexus_get_primary_public_url(): Deren Map ruft diese Funktion
 * selbst auf.
 *
 * @return string
 */
function nexus_get_results_url() {
	$case = function_exists( 'hu_e3_canon' ) ? hu_e3_canon() : [];

	return (string) ( $case['url'] ?? home_url( '/case-study-solar-leadgenerierung/' ) );
}

/**
 * Resolve the whitelabel proof page ID.
 *
 * @return int
 */
function nexus_get_whitelabel_page_id() {
	$template_page_id = nexus_get_page_id_by_template( 'page-whitelabel-retainer.php' );

	if ( $template_page_id ) {
		return $template_page_id;
	}

	return nexus_get_page_id( [ 'whitelabel-retainer', 'whitelabel-retainer-proof', 'whitelabel' ] );
}

/**
 * Resolve the whitelabel proof page URL.
 *
 * @return string
 */
function nexus_get_whitelabel_page_url() {
	$page_id = nexus_get_whitelabel_page_id();

	if ( $page_id ) {
		return get_permalink( $page_id );
	}

	return home_url( '/whitelabel-retainer/' );
}

/**
 * Determine whether the current request is inside the public results area.
 *
 * @return bool
 */
function nexus_is_results_context() {
	$results_page_id = nexus_get_results_page_id();

	if ( $results_page_id && is_page( $results_page_id ) ) {
		return true;
	}

	return is_page( 'case-studies-e-commerce' )
		|| is_page( 'case-studies' )
		|| is_page( 'ergebnisse' )
		|| is_page( 'case-study-solar-leadgenerierung' )
		|| is_page( 'e3-new-energy' )
		|| is_page( 'case-study-domdar' )
		|| is_page( 'domdar' )
		|| is_page( 'whitelabel-retainer' )
		|| is_page( 'whitelabel-retainer-proof' )
		|| is_page( 'whitelabel' )
		|| is_page_template( 'page-ergebnisse.php' )
		|| is_page_template( 'page-case-studies-e-commerce.php' )
		|| is_page_template( 'page-whitelabel-retainer.php' );
}

/**
 * Resolve the primary contact page ID while supporting the legacy slug.
 *
 * @return int
 */
function nexus_get_contact_page_id() {
	$template_page_id = nexus_get_page_id_by_template( 'page-kontakt.php' );

	if ( $template_page_id ) {
		return $template_page_id;
	}

	return nexus_get_page_id( [ 'kontakt', 'kontaktiere-mich' ] );
}

/**
 * Resolve the primary contact URL while enforcing the new /kontakt/ path.
 *
 * @return string
 */
function nexus_get_contact_url() {
	$page_id = nexus_get_contact_page_id();

	if ( $page_id ) {
		$permalink = get_permalink( $page_id );
		$path      = trailingslashit( '/' . ltrim( (string) wp_parse_url( $permalink, PHP_URL_PATH ), '/' ) );

		if ( '/kontaktiere-mich/' !== $path ) {
			return $permalink;
		}
	}

	return home_url( '/kontakt/' );
}

/**
 * Determine whether the current request is the public contact page.
 *
 * @return bool
 */
function nexus_is_contact_page() {
	$contact_page_id = nexus_get_contact_page_id();
	$contact_path    = trailingslashit( '/' . ltrim( (string) wp_parse_url( home_url( '/kontakt/' ), PHP_URL_PATH ), '/' ) );

	if ( $contact_page_id && is_page( $contact_page_id ) ) {
		return true;
	}

	return $contact_path === nexus_get_current_request_path()
		|| is_page_template( 'page-kontakt.php' )
		|| is_page( 'kontakt' )
		|| is_page( 'kontaktiere-mich' );
}
