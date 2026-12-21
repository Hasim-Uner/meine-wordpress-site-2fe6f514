<?php
/**
 * Geschützte Event-Vorschau ohne Seitenanlage im Editor.
 *
 * @package Blocksy_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Virtuelle Vorschau-Adressen und ihre Templates.
 *
 * @return array<string, string>
 */
function hu_event_demo_routes() {
	return [
		'la-cocina'        => 'template-event-demo.php',
		'la-cocina/berlin' => 'template-event-berlin.php',
	];
}

/**
 * Nur die freie Adresse übernehmen. Auch Entwürfe behalten ihren Platz.
 *
 * @param bool     $preempt Bisheriges Ergebnis.
 * @param WP_Query $query   Hauptabfrage.
 * @return bool
 */
function hu_prepare_event_demo( $preempt, $query ) {
	if ( false !== $preempt || is_admin() || wp_doing_ajax() || ! empty( $query->posts )
		|| ! in_array( $_SERVER['REQUEST_METHOD'] ?? '', [ 'GET', 'HEAD', 'POST' ], true ) ) {
		return $preempt;
	}

	$slug = '';
	foreach ( array_keys( hu_event_demo_routes() ) as $candidate ) {
		if ( nexus_get_current_request_path() === wp_parse_url( home_url( '/' . $candidate . '/' ), PHP_URL_PATH ) ) {
			$slug = $candidate;
		}
	}
	if ( '' === $slug || get_page_by_path( $slug ) ) {
		return $preempt;
	}

	$query->is_404      = false;
	$query->is_home     = false;
	$query->is_page     = true;
	$query->is_singular = true;
	$query->set( 'pagename', $slug );
	$query->set( 'hu_event_preview', true );
	unset( $query->query['error'], $query->query_vars['error'] );

	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
	status_header( 200 );
	nocache_headers();
	header( 'X-Robots-Tag: noindex, nofollow', true );
	add_filter( 'redirect_canonical', '__return_false' );
	add_filter( 'template_include', 'la-cocina' === $slug ? 'hu_event_demo_template' : 'hu_event_berlin_template', 99 );
	return true;
}
add_filter( 'pre_handle_404', 'hu_prepare_event_demo', 10, 2 );

/** @return string */
function hu_event_demo_template() {
	return get_stylesheet_directory() . '/template-event-demo.php';
}

/** @return string */
function hu_event_berlin_template() {
	return get_stylesheet_directory() . '/template-event-berlin.php';
}

/**
 * Je Website eigener Zugang. Zum Wechseln die Versionsnummer erhöhen.
 *
 * @return string
 */
function hu_event_guest_password() {
	return substr( hash_hmac( 'sha256', 'event-demo:v1:' . home_url( '/la-cocina/' ), wp_salt( 'auth' ) ), 0, 20 );
}
