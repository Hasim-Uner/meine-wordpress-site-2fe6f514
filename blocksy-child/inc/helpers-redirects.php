<?php
/**
 * Legacy redirects, retired paths and forced templates.
 *
 * 301-Ziele, 410-Pfade und Template-Zwang für Routen ohne eigene Seite. Geladen von helpers.php.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Map protected legacy entry slugs to their canonical targets.
 *
 * @return array<string, string>
 */
function nexus_get_consolidated_solar_redirect_map() {
	$energy_url  = nexus_get_energy_systems_url();
	$compare_url = home_url( '/solar-leads-kaufen-alternative/' );

	return [
		// Erste Konsolidierung 2026-10-14.
		'/kunden-gewinnen-solarteure/'        => $energy_url,
		'/lead-funnel-solar/'                => $energy_url . '#strecke',
		'/eigene-leadgenerierung-vs-portale/' => $compare_url . '#vergleich',
		'/cost-per-lead-photovoltaik/'        => $compare_url . '#kosten',
		'/qualifizierte-pv-anfragen/'         => $compare_url . '#qualitaet',
		// Zweite Konsolidierung 2026-12-22 (GSC 19.09.-19.12.2026: zusammen
		// 4 Klicks). Gewerbe-PV geht in die Hauptseite, Kosten, Waermepumpe und
		// die kleinen Anbieter-Einordnungen in den Ratgeber.
		'/b2b-solar-leads/'                   => $energy_url . '#gewerbe',
		'/solar-leads-kosten-studie/'         => $compare_url . '#kosten',
		'/waermepumpen-leads/'                => $compare_url . '#waermepumpe',
		'/wattfox-solar-leads-einordnung/'    => $compare_url . '#anbieter',
		'/daa-photovoltaik-leads-einordnung/' => $compare_url . '#anbieter',
		'/leadfluss-pv-leads-einordnung/'     => $compare_url . '#anbieter',
	];
}

/**
 * Resolve consolidated routes, including stored templates and page-ID URLs.
 *
 * @param string $request_path Normalized current request path.
 * @return string Final URL, or an empty string for a retained route.
 */
function nexus_get_consolidated_solar_redirect_url( $request_path ) {
	foreach ( nexus_get_consolidated_solar_redirect_map() as $source => $target ) {
		$slug = trim( $source, '/' );
		if ( $source !== $request_path && ! is_page( $slug ) && ! is_page_template( 'page-' . $slug . '.php' ) ) {
			continue;
		}
		if ( trailingslashit( (string) wp_parse_url( $target, PHP_URL_PATH ) ) === $request_path ) {
			return '';
		}
		return remove_query_arg(
			[ 'page_id', 'p', 'name', 'pagename' ],
			nexus_append_current_query_to_redirect_url( $target )
		);
	}
	return '';
}

/**
 * Return protected legacy entry paths and their final destinations.
 *
 * @return array<string, string>
 */
function nexus_get_legacy_offer_redirect_map() {
	$agentur_url = nexus_get_primary_public_url( 'agentur', home_url( '/wordpress-agentur-hannover/' ) );
	$request_url = nexus_get_primary_request_url();
	$energy_url  = nexus_get_energy_systems_url();
	$portal_url  = home_url( '/solar-leads-kaufen-alternative/' );
	$case_study_url = nexus_get_primary_public_url( 'e3', home_url( '/case-study-solar-leadgenerierung/' ) );
	// Aufgeloest statt hart verdrahtet: solange der Seeder die Seite noch nicht
	// umbenannt hat, zeigt der Resolver auf /uber-mich/ — der Pfadvergleich in
	// nexus_redirect_legacy_offer_paths() unterdrueckt die Weiterleitung dann,
	// statt in eine Schleife oder auf eine 404 zu laufen.
	$about_url   = nexus_get_primary_public_url( 'about', home_url( '/hasim-uener/' ) );
	$solar_alternative_url = nexus_get_primary_public_url( 'solar_leads_alternative', home_url( '/solar-leads-kaufen-alternative/' ) );
	$whitelabel_url = function_exists( 'nexus_get_whitelabel_page_url' )
		? nexus_get_whitelabel_page_url()
		: home_url( '/whitelabel-retainer/' );

	$meta_ads_url  = home_url( '/meta-ads-fuer-b2b/' );
	$meta_ads_post = get_page_by_path( 'meta-ads-fuer-b2b', 'OBJECT', 'post' );
	if ( $meta_ads_post instanceof WP_Post ) {
		$resolved_meta_ads_url = get_permalink( $meta_ads_post );
		if ( is_string( $resolved_meta_ads_url ) && '' !== $resolved_meta_ads_url ) {
			$meta_ads_url = $resolved_meta_ads_url;
		}
	}

	return array_merge( [
		// High-probability external entry paths. Internal/historical tool,
		// Content and query ownership moved to / by the homepage consolidation.
		'/wordpress-freelancer-hannover/' => home_url( '/' ),
		// Both live posts had identical content; the unsuffixed slug owns the query.
		'/wordpress-wartung-kosten-2/' => home_url( '/wordpress-wartung-kosten/' ),
		'/growth-audit/'             => $request_url,
		'/audit/'                    => $request_url,
		'/customer-journey-audit/'   => $request_url,
		'/360-audit/'                => $request_url,
		'/wordpress-tech-audit/'     => $request_url,
		'/wordpress-agentur/'        => $agentur_url,
		'/alle-loesungen-im-detail/' => nexus_get_page_url( [ 'alle-loesungen' ], home_url( '/alle-loesungen/' ) ),
		// Die alte Service-Landingpage existiert nicht mehr. Der redaktionelle B2B-Beitrag
		// bleibt der fachlich naechste Inhalt; sein Permalink wird dynamisch aufgeloest.
		'/meta-ads/'                 => $meta_ads_url,
		// Personenseite: alter Slug mit Umlaut-Ersatz auf die ASCII-Route.
		'/uber-mich/'                => $about_url,
		// Anonymized case study: old company-named slugs redirect to the anonymized slug.
		'/e3-new-energy/'              => $case_study_url,
		'/case-e3/'                    => $case_study_url,
		'/case-studies/e3-new-energy/' => $case_study_url,
		// Retired (Entwurf) Blog-Slug: 301 auf die Solar-Money-Page, damit
		// nachlaufende Impressionen/Backlinks das Hub-Signal stützen statt zu
		// kannibalisieren oder ins Leere (404) zu laufen.
		'/photovoltaik-leads-kaufen-alternative/' => $energy_url,
		// Historische Kategorie, die im Live-Log weiterhin von Googlebot
		// gecrawlt wurde, aber aktuell als 404 endet.
		'/category/owned-leads/'                  => $portal_url,
		// Belegte Kannibalisierung, nicht nur Stille: Der Pillar-Post rankte im
		// GSC-Export 28d (2026-07-30) auf Pos. 45-81 fuer "leadgenerierung
		// photovoltaik", "waermepumpen leads", "solar leads" und "leads solar" —
		// vier Queries, die docs/seo/query-ownership.csv anderen Seiten zuschreibt.
		// Er selbst besitzt keine Query. Das Ziel ist der Owner von "solar leads
		// kaufen" und damit der naechstliegende Intent.
		'/solar-leads-kaufen-lohnt-sich/'         => $solar_alternative_url,
		// Alter Slug desselben Posts. Er zeigt ueber
		// hu_blog_pillar_redirect_legacy_slugs() (Prioritaet 6) auf
		// /solar-leads-kaufen-lohnt-sich/ und liefe ab jetzt in eine Kette. Dieser
		// Eintrag laeuft auf Prioritaet 2 und damit vorher, also direkt aufs Endziel.
		'/photovoltaik-leads-tco-rechnung/'       => $solar_alternative_url,
		// Der technische Agentur-Stack ist als eigener Absatz in die
		// White-Label-Seite gewandert (Infrastrukturwechsel als Einwand, dazu
		// zwei FAQ). Die Seite trug 16 Impressionen und 0 Klicks in 90 Tagen
		// (Export 2026-09-01) und besitzt laut query-ownership.csv keine Query.
		'/stack-agentur/'                         => $whitelabel_url,
		// Der Solar-Stack beschrieb dieselben fuenf Schichten, die die Money Page
		// als fuenf Stationen fuehrt — dort mit Gegenrechnung und konkreten
		// Zahlen. 31 Impressionen, 0 Klicks in 90 Tagen (Export 2026-09-01),
		// keine eigene Query in query-ownership.csv.
		'/stack-solar/'                           => $energy_url,
	], nexus_get_consolidated_solar_redirect_map() );
}

add_action( 'template_redirect', 'nexus_redirect_legacy_offer_paths', 2 );

/**
 * Return retired public paths that should disappear instead of redirecting.
 *
 * These were internal tool, ROI and service-era slugs. They are intentionally
 * not part of the protected legacy redirect map because they should no longer
 * collect public crawl demand or split canonical signals.
 *
 * @return array<int, string>
 */
function nexus_get_retired_gone_paths() {
	return [
		'/audit-linkedin/',
		'/kostenlose-tools/',
		'/tools/',
		'/website-performance-analyse/',
		'/kostenlose-tools/website-performance-analyse/',
		'/tools/website-performance-analyse/',
		'/roi-rechner/',
		'/wordpress-seo-hannover/',
		'/core-web-vitals/',
		'/conversion-rate-optimization/',
		'/wordpress-wartung-hannover/',
		'/seo/',
		'/shopify-wartungsvertrag/',
	];
}

add_action( 'template_redirect', 'nexus_send_retired_gone_paths', 3 );

/**
 * Serve 410 for retired public tool, ROI and service slugs.
 *
 * @return void
 */
function nexus_send_retired_gone_paths() {
	if ( is_admin() || wp_doing_ajax() || is_feed() ) {
		return;
	}

	$current_path = nexus_get_current_request_path();

	if ( ! in_array( $current_path, nexus_get_retired_gone_paths(), true ) ) {
		return;
	}

	global $wp_query;

	if ( is_object( $wp_query ) && method_exists( $wp_query, 'set_404' ) ) {
		$wp_query->set_404();
	}

	status_header( 410 );
	nocache_headers();

	if ( ! headers_sent() ) {
		header( 'X-Robots-Tag: noindex, nofollow', true );
	}

	$template = get_query_template( '404' );

	if ( $template ) {
		include $template;
		exit;
	}

	wp_die( esc_html__( 'Diese Seite ist nicht mehr verfügbar.', 'blocksy-child' ), esc_html__( 'Nicht mehr verfügbar', 'blocksy-child' ), [ 'response' => 410 ] );
}

/**
 * Preserve the current request query string when redirecting legacy URLs.
 *
 * @param string $target_url Absolute redirect target.
 * @return string
 */
function nexus_append_current_query_to_redirect_url( $target_url ) {
	$query_string = isset( $_SERVER['QUERY_STRING'] ) ? trim( (string) wp_unslash( $_SERVER['QUERY_STRING'] ) ) : '';

	if ( '' === $query_string ) {
		return $target_url;
	}

	$fragment = '';
	$base_url  = $target_url;

	if ( false !== strpos( $target_url, '#' ) ) {
		$parts    = explode( '#', $target_url, 2 );
		$base_url = $parts[0];
		$fragment = '#' . $parts[1];
	}

	$separator = false === strpos( $base_url, '?' ) ? '?' : '&';

	return $base_url . $separator . $query_string . $fragment;
}

/**
 * Retain campaign context without carrying WordPress routing back to the old post.
 * A redirect to /?page_id=OLD would otherwise resolve the retired page again.
 *
 * @return string
 */
function nexus_get_freelancer_redirect_url() {
	return remove_query_arg(
		[ 'page_id', 'p', 'pagename', 'name', 'attachment', 'attachment_id', 'post_type', 'page', 'paged', 'feed', 'preview', 'preview_id', 'preview_nonce', 'rest_route', 's' ],
		nexus_append_current_query_to_redirect_url( home_url( '/' ) )
	);
}

/**
 * Redirect protected legacy entry slugs to their current canonical destinations.
 *
 * @return void
 */
function nexus_redirect_legacy_offer_paths() {
	if ( is_admin() || wp_doing_ajax() || is_feed() ) {
		return;
	}

	$current_path = nexus_get_current_request_path();
	// Also handle ?page_id= and legacy template assignments before redirect_canonical.
	$is_retired_freelancer = '/wordpress-freelancer-hannover/' === $current_path
		|| ( ! is_front_page() && ( is_page( 'wordpress-freelancer-hannover' ) || is_page_template( 'page-wordpress-freelancer-hannover.php' ) ) );
	if ( $is_retired_freelancer ) {
		wp_safe_redirect( nexus_get_freelancer_redirect_url(), 301 );
		exit;
	}

	$solar_target = nexus_get_consolidated_solar_redirect_url( $current_path );
	if ( '' !== $solar_target ) {
		wp_safe_redirect( $solar_target, 301 );
		exit;
	}

	$redirect_map = nexus_get_legacy_offer_redirect_map();

	if ( empty( $redirect_map[ $current_path ] ) ) {
		return;
	}

	$target_url  = $redirect_map[ $current_path ];
	$target_path = trailingslashit( '/' . ltrim( (string) wp_parse_url( $target_url, PHP_URL_PATH ), '/' ) );

	if ( $target_path === $current_path ) {
		return;
	}

	wp_safe_redirect( nexus_append_current_query_to_redirect_url( $target_url ), 301 );
	exit;
}

/**
 * Neuer Name eines Theme-Bildes, das 2026-12-26 mit der Akzentfarbe umbenannt wurde.
 *
 * Der Seitencache liefert altes HTML noch Stunden nach einem Deploy aus, und
 * Vorschauen in anderen Diensten kennen nur die alten Adressen.
 *
 * @param string $datei Pfad unter assets/, ohne fuehrenden Schraegstrich.
 * @return string Neuer Pfad unter assets/ oder leer.
 */
function hu_get_renamed_asset( $datei ) {
	if ( ! preg_match( '#^(brand|img|img/blog|img/blog/ratgeber|img/links|video/blog)/([a-z0-9-]+)\.(svg|png|jpg|webp|mp4)$#', $datei, $teile ) || str_contains( $teile[2], '-butter' ) ) {
		return '';
	}

	$name = in_array( $teile[2], [ 'favicon-copper', 'favicon-dark' ], true )
		? 'favicon-butter'
		: preg_replace( '/(?=-og$|-(?:640|960)$)|$/', '-butter', $teile[2], 1 );
	$neu  = $teile[1] . '/' . $name . '.' . $teile[3];

	return is_file( get_stylesheet_directory() . '/assets/' . $neu ) ? $neu : '';
}

add_action( 'template_redirect', 'hu_redirect_renamed_assets', 1 );
/**
 * Alte Bildadressen auf die neuen Dateien leiten. Vorhandene Dateien beantwortet
 * der Webserver, hier kommen nur fehlende an.
 *
 * @return void
 */
function hu_redirect_renamed_assets() {
	if ( ! is_404() ) {
		return;
	}

	$pfad  = (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '', PHP_URL_PATH );
	$basis = (string) wp_parse_url( get_stylesheet_directory_uri(), PHP_URL_PATH ) . '/assets/';
	$neu   = str_starts_with( $pfad, $basis ) ? hu_get_renamed_asset( substr( $pfad, strlen( $basis ) ) ) : '';

	if ( '' !== $neu ) {
		wp_safe_redirect( get_stylesheet_directory_uri() . '/assets/' . $neu, 301 );
		exit;
	}
}

add_action( 'template_redirect', 'nexus_redirect_legacy_results_path', 1 );
/**
 * Redirect legacy proof overview paths to the case study.
 *
 * Seit 2026-09-25 gehoert /ergebnisse/ selbst dazu. Alle drei Pfade gehen in
 * einem Schritt auf nexus_get_results_url(), also ohne Kette ueber den
 * stillgelegten Hub. Prioritaet 1 laeuft vor redirect_canonical, deshalb
 * landet auch /ergebnisse ohne Schraegstrich direkt am Ziel. Die
 * Weiterleitung greift unabhaengig davon, ob die Seite im Editor
 * veroeffentlicht oder ein Entwurf ist.
 *
 * @return void
 */
function nexus_redirect_legacy_results_path() {
	if ( is_admin() || wp_doing_ajax() || is_feed() ) {
		return;
	}

	$current_path = nexus_get_current_request_path();
	$legacy_paths = [
		'/ergebnisse/',
		'/case-studies/',
		'/case-studies-e-commerce/',
	];

	if ( ! in_array( $current_path, $legacy_paths, true ) ) {
		return;
	}

	$target_url = nexus_get_results_url();
	$target_path = trailingslashit( '/' . ltrim( (string) wp_parse_url( $target_url, PHP_URL_PATH ), '/' ) );

	if ( $target_path === $current_path ) {
		return;
	}

	// Query-String wie in der Legacy-Tabelle mitnehmen, damit alte
	// Kampagnenlinks ihre UTM-Parameter behalten.
	wp_safe_redirect( nexus_append_current_query_to_redirect_url( $target_url ), 301 );
	exit;
}

add_action( 'template_redirect', 'nexus_redirect_legacy_energy_systems_path', 1 );
/**
 * Redirect the deprecated energy landing slug to the canonical path.
 *
 * @return void
 */
function nexus_redirect_legacy_energy_systems_path() {
	if ( is_admin() || wp_doing_ajax() || is_feed() ) {
		return;
	}

	$current_path = nexus_get_current_request_path();

	if ( '/website-fuer-solar-und-waermepumpen-anbieter/' !== $current_path ) {
		return;
	}

	$target_url  = nexus_get_energy_systems_url();
	$target_path = trailingslashit( '/' . ltrim( (string) wp_parse_url( $target_url, PHP_URL_PATH ), '/' ) );

	if ( $target_path === $current_path ) {
		return;
	}

	wp_safe_redirect( $target_url, 301 );
	exit;
}

add_filter( 'template_include', 'nexus_force_results_route_templates', 98 );
/**
 * Force route-specific proof templates even if WordPress pages use another template in admin.
 *
 * @param string $template Resolved template path.
 * @return string
 */
function nexus_force_results_route_templates( $template ) {
	if ( is_admin() || ! is_page() ) {
		return $template;
	}

	$route_templates = [
		'case-studies-e-commerce'   => get_stylesheet_directory() . '/page-ergebnisse.php',
		'ergebnisse'                => get_stylesheet_directory() . '/page-ergebnisse.php',
		'whitelabel-retainer'       => get_stylesheet_directory() . '/page-whitelabel-retainer.php',
		'whitelabel-retainer-proof' => get_stylesheet_directory() . '/page-whitelabel-retainer.php',
		'whitelabel'                => get_stylesheet_directory() . '/page-whitelabel-retainer.php',
	];

	foreach ( $route_templates as $slug => $forced_template ) {
		if ( ! is_page( $slug ) ) {
			continue;
		}

		if ( file_exists( $forced_template ) ) {
			return $forced_template;
		}
	}

	return $template;
}

add_filter( 'template_include', 'nexus_force_energy_systems_route_template', 98 );
/**
 * Force the energy systems route templates even if the page template was changed in admin.
 *
 * @param string $template Resolved template path.
 * @return string
 */
function nexus_force_energy_systems_route_template( $template ) {
	if ( is_admin() || ! is_page() ) {
		return $template;
	}

	$route_templates = [
		'solar-waermepumpen-leadgenerierung'             => get_stylesheet_directory() . '/page-solar-waermepumpen-leadgenerierung.php',
		'solar-leads-kaufen-alternative'                 => get_stylesheet_directory() . '/page-solar-leads-kaufen-alternative.php',
		'server-side-tracking-b2b'                       => get_stylesheet_directory() . '/page-server-side-tracking-b2b.php',
	];

	foreach ( $route_templates as $slug => $forced_template ) {
		if ( ! is_page( $slug ) ) {
			continue;
		}

		if ( file_exists( $forced_template ) ) {
			return $forced_template;
		}
	}

	return $template;
}
