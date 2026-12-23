<?php
/**
 * Geschützte Entwürfe der Event-Landingpage La Cocina Berlin.
 * Beide Adressen teilen sich das Passwort. Der Zugang gilt je Adresse.
 *
 * @package Blocksy_Child
 */

defined( 'ABSPATH' ) || exit;

nocache_headers();
$submitted = 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' );
$given     = $submitted && is_string( $_POST['event_password'] ?? null ) ? trim( wp_unslash( $_POST['event_password'] ) ) : '';

/* Anzeigenmotiv und gewählte Fassung bleiben über die Passwortabfrage hinweg erhalten. */
$hu_tafel  = 'la-cocina/tafel' === get_query_var( 'pagename' );
$hu_part   = $hu_tafel ? 'event-tafel' : 'event-berlin';
$hu_url    = home_url( $hu_tafel ? '/la-cocina/tafel/' : '/la-cocina/berlin/' );
$hu_args   = [];
$hu_motiv  = is_string( $_GET['motiv'] ?? null ) ? sanitize_key( wp_unslash( $_GET['motiv'] ) ) : '';
if ( in_array( $hu_motiv, [ 'teams', 'agentur', 'feier' ], true ) ) {
	$hu_args['motiv'] = $hu_motiv;
}
$hu_fassung = is_string( $_GET['fassung'] ?? null ) ? sanitize_key( wp_unslash( $_GET['fassung'] ) ) : '';
$hu_fassung = $hu_tafel && in_array( $hu_fassung, [ '1', '2' ], true ) ? $hu_fassung : '';
$hu_target  = $hu_args ? add_query_arg( $hu_args, $hu_url ) : $hu_url;
if ( '' !== $hu_fassung ) {
	$hu_target = hu_event_tafel_url( $hu_args + [ 'fassung' => $hu_fassung ] );
}

if ( $submitted && hu_event_berlin_password_ok( $given ) ) {
	$hu_expires = time() + 14 * DAY_IN_SECONDS;
	setcookie(
		'hu_event_berlin',
		hu_event_berlin_token( $hu_expires ),
		[
			'expires'  => $hu_expires,
			'path'     => (string) wp_parse_url( $hu_url, PHP_URL_PATH ),
			'secure'   => is_ssl(),
			'httponly' => true,
			'samesite' => 'Lax',
		]
	);
	wp_safe_redirect( $hu_target, 303 );
	exit;
}

if ( current_user_can( 'manage_options' ) || hu_event_berlin_has_access() || ( $hu_tafel && hu_event_tafel_is_open() ) ) {
	if ( $hu_tafel ) {
		$hu_part = [
			''  => 'event-tafel-wahl',
			'1' => 'event-tafel-linien',
			'2' => 'event-tafel',
		][ $hu_fassung ];
	}
	require __DIR__ . '/template-parts/' . $hu_part . '.php';
	return;
}

require __DIR__ . '/template-parts/' . $hu_part . '-gate.php';
