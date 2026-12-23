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
		'la-cocina/tafel'  => 'template-event-berlin.php',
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

/**
 * Adresse des Entwurfs „Die Tafel“, wahlweise mit Anzeigenmotiv und Fassung.
 *
 * @param array<string, string> $args Bereits geprüfte Parameter.
 * @return string
 */
function hu_event_tafel_url( $args = [] ) {
	$url = home_url( '/la-cocina/tafel/' );
	return $args ? add_query_arg( $args, $url ) : $url;
}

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

/**
 * Eigenes Passwort der Berliner Seite, nur als Prüfwert. Das Repo ist öffentlich:
 * Klartext nie eintragen. Wechsel ohne Deployment: HU_EVENT_BERLIN_HASH in wp-config.php,
 * erzeugt aus dem Passwort in Kleinbuchstaben ohne Leer- und Sonderzeichen.
 *
 * @return string
 */
function hu_event_berlin_hash() {
	return defined( 'HU_EVENT_BERLIN_HASH' ) ? (string) HU_EVENT_BERLIN_HASH : '$2y$12$tJumXma7DDn.IV46U9znJ.vH3u9IY92GcxRTrg6EeQgmOzHTNKJ4u';
}

/**
 * Groß- und Kleinschreibung, Leerzeichen und Bindestriche zählen nicht.
 * Das bisherige Gästepasswort öffnet die Seite weiterhin.
 *
 * @param string $given Eingabe.
 * @return bool
 */
function hu_event_berlin_password_ok( $given ) {
	if ( '' === $given || strlen( $given ) > 100 ) {
		return false;
	}
	$plain = (string) preg_replace( '/[^a-z0-9]/', '', strtolower( $given ) );
	return hash_equals( hu_event_guest_password(), $given ) || password_verify( $plain, hu_event_berlin_hash() );
}

/**
 * Signierter Zugang. Ein neues Passwort macht alte Zugänge ungültig.
 *
 * @param int $expires Ablaufzeitpunkt.
 * @return string
 */
function hu_event_berlin_token( $expires ) {
	return $expires . '.' . hash_hmac( 'sha256', 'event-berlin:' . $expires . ':' . hu_event_berlin_hash(), wp_salt( 'auth' ) );
}

/** @return bool */
function hu_event_berlin_has_access() {
	$token   = is_string( $_COOKIE['hu_event_berlin'] ?? null ) ? wp_unslash( $_COOKIE['hu_event_berlin'] ) : '';
	$stamp   = strstr( $token, '.', true );
	$expires = is_string( $stamp ) && ctype_digit( $stamp ) ? (int) $stamp : 0; // Kein (int) auf das ganze Token: „1.2e3…“ wäre eine Zahl mit Exponent.
	return $expires > time() && hash_equals( hu_event_berlin_token( $expires ), $token );
}

/**
 * Kurze Öffnung des Entwurfs „Die Tafel“ ohne Passwort, etwa für eine Prüfung.
 * Endet von selbst. Passwort und noindex bleiben unverändert.
 *
 * @return bool
 */
function hu_event_tafel_is_open() {
	$now = (string) wp_date( 'Y-m-d H:i', null, new DateTimeZone( 'Europe/Berlin' ) );
	return $now >= '2026-12-23 22:00' && $now < '2026-12-23 22:40';
}
