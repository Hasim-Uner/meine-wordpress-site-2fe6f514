<?php
/** Isolated route and access checks. Run with php scripts/tests/event-demo.php. */
require __DIR__ . '/intake-wordpress-doubles.php';
require __DIR__ . '/../../blocksy-child/inc/event-demo.php';

class EventDemoQuery {
	public $posts = [], $query = [], $query_vars = [], $is_404 = true, $is_home = false, $is_page = false, $is_singular = false;
	public function set( $name, $value ) { $this->query_vars[ $name ] = $value; }
}
function get_stylesheet_directory() { return __DIR__ . '/../../blocksy-child'; }
function get_stylesheet_directory_uri() { return 'https://example.test/theme'; }
function is_admin() { return false; }
function wp_doing_ajax() { return false; }
function nexus_get_current_request_path() { return $GLOBALS['path']; }
function get_page_by_path( $slug ) { return $GLOBALS['existing']; }
function get_query_var( $key ) { return $GLOBALS['query']->query_vars[ $key ] ?? ''; }
function status_header( $code ) { $GLOBALS['status'] = $code; }
function nocache_headers() {}
function get_header() {}
function get_footer() {}
function get_queried_object() { return null; }
function current_user_can( $cap ) { return 'manage_options' === $cap && $GLOBALS['owner']; }
function wp_salt( $scheme ) { return 'fixture-salt'; }
function is_ssl() { return true; }
function wp_date( $format ) { return gmdate( $format, strtotime( $GLOBALS['heute'] ) ); }
$heute = '2026-12-24';
class DemoRedirect extends Exception {}
function wp_safe_redirect( $url, $status = 302 ) { throw new DemoRedirect( $status . ' ' . $url ); }
define( 'HU_EVENT_BERLIN_HASH', password_hash( 'fixturetafel12', PASSWORD_BCRYPT, [ 'cost' => 4 ] ) );
function hu_enqueue_css( ...$args ) { echo 'demo-css'; }
function hu_enqueue_js( ...$args ) { echo 'demo-js'; }

function check_demo( $condition, $message ) {
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
}
function render_demo( $as_owner, $password = null, $template = 'hu_event_demo_template' ) {
	$GLOBALS['owner'] = $as_owner;
	$_SERVER['REQUEST_METHOD'] = null === $password ? 'GET' : 'POST';
	$_POST = [ 'event_password' => $password ];
	ob_start();
	require $template();
	return ob_get_clean();
}

$query = new EventDemoQuery();
$_SERVER['REQUEST_METHOD'] = 'GET';
$existing = null;
$path = '/other/';
check_demo( ! hu_prepare_event_demo( false, $query ), 'Unrelated path' );
$path = '/la-cocina/';
$existing = (object) [ 'post_status' => 'draft' ];
check_demo( ! hu_prepare_event_demo( false, $query ), 'Existing page' );
$existing = null;
check_demo( hu_prepare_event_demo( false, $query ) && ! $query->is_404 && 200 === $status && DONOTCACHEPAGE, 'Virtual route' );

$key = hu_event_guest_password();
$_GET['event_password'] = $key;
foreach ( [ null, 'wrong', [ $key ] ] as $invalid ) {
	$html = render_demo( false, $invalid );
	check_demo( str_contains( $html, 'type="password"' ) && ! str_contains( $html, $key )
		&& ! str_contains( $html, 'hu-event-demo' ) && ! str_contains( $html, 'demo-js' ), 'Protected response' );
}
$guest = render_demo( false, $key );
check_demo( str_contains( $guest, 'hu-event-demo' ) && str_contains( $guest, 'demo-js' )
	&& ! str_contains( $guest, $key ), 'Guest access' );
$admin = render_demo( true );
check_demo( str_contains( $admin, $key ) && str_contains( $admin, 'hu-event-demo' ), 'Admin access' );

$path = '/la-cocina/berlin/';
$berlin_query = new EventDemoQuery();
check_demo( hu_prepare_event_demo( false, $berlin_query ) && 'la-cocina/berlin' === $berlin_query->query_vars['pagename'], 'Berlin route' );
foreach ( [ null, 'wrong', '', [ $key ] ] as $invalid ) {
	$html = render_demo( false, $invalid, 'hu_event_berlin_template' );
	check_demo( str_contains( $html, 'name="event_password" type="password"' ) && ! str_contains( $html, 'id="planer"' ) && ! str_contains( $html, $key )
		&& ( null === $invalid ) !== str_contains( $html, 'role="alert"' ), 'Berlin protected' );
}
if ( ( $argv[1] ?? '' ) === '--berlin-gate' ) {
	echo render_demo( false, null, 'hu_event_berlin_template' );
	exit;
}
foreach ( [ 'Fixture-Tafel-12', ' fixture tafel 12 ', $key ] as $valid ) {
	$_GET  = [ 'motiv' => 'agentur' ];
	$level = ob_get_level();
	$to    = '';
	try {
		render_demo( false, $valid, 'hu_event_berlin_template' );
	} catch ( DemoRedirect $redirect ) {
		$to = $redirect->getMessage();
	}
	while ( ob_get_level() > $level ) {
		ob_end_clean();
	}
	check_demo( '303 https://example.test/la-cocina/berlin/?motiv=agentur' === $to, 'Berlin password accepted' );
}
$_GET = [];
foreach ( [ hu_event_berlin_token( time() - 1 ), ( time() + 99 ) . '.x', (string) ( time() + 99 ), [ 'x' ] ] as $bad ) {
	$_COOKIE['hu_event_berlin'] = $bad;
	check_demo( ! hu_event_berlin_has_access(), 'Berlin invalid access' );
}
for ( $offset = 99; $offset < 599; $offset++ ) { // Signaturen wie „12e5…“ dürfen den Ablauf nicht verfälschen.
	$_COOKIE['hu_event_berlin'] = hu_event_berlin_token( time() + $offset );
	check_demo( hu_event_berlin_has_access(), 'Berlin valid access' );
}
$berlin = render_demo( false, null, 'hu_event_berlin_template' );
check_demo( str_contains( $berlin, 'id="planer"' ) && str_contains( $berlin, 'https://example.test/theme/assets/img/la-cocina-berlin/hero.webp' )
	&& ! str_contains( $berlin, 'fonts.googleapis' ) && ! str_contains( $berlin, $key ), 'Berlin guest access' );

$path    = '/la-cocina/tafel/';
$query   = new EventDemoQuery();
$_COOKIE = [];
check_demo( hu_prepare_event_demo( false, $query ) && 'la-cocina/tafel' === get_query_var( 'pagename' ), 'Tafel route' );
foreach ( [ null, 'wrong' ] as $invalid ) {
	$gate = render_demo( false, $invalid, 'hu_event_berlin_template' );
	check_demo( str_contains( $gate, 'action="https://example.test/la-cocina/tafel/"' ) && ! str_contains( $gate, 'id="platz"' )
		&& ( null === $invalid ) !== str_contains( $gate, 'role="alert"' ), 'Tafel protected' );
}
check_demo( str_contains( $gate, 'Auspacken' ), 'Christmas gate' );
$heute = '2026-12-23 22:39';
check_demo( str_contains( render_demo( false, null, 'hu_event_berlin_template' ), 'fassung=2"' ), 'Tafel briefly open' );
$query->set( 'pagename', 'la-cocina/berlin' );
check_demo( str_contains( render_demo( false, null, 'hu_event_berlin_template' ), 'name="event_password"' ), 'Berlin stays protected' );
$query->set( 'pagename', 'la-cocina/tafel' );
$heute = '2026-12-23 22:40';
check_demo( str_contains( render_demo( false, null, 'hu_event_berlin_template' ), 'Auspacken' ), 'Tafel closes by itself' );
$heute = '2027-01-07';
check_demo( str_contains( render_demo( false, null, 'hu_event_berlin_template' ), 'Platz nehmen' ), 'Regular gate after Epiphany' );
$heute = '2026-12-24';
if ( ( $argv[1] ?? '' ) === '--tafel-gate' ) {
	echo $gate;
	exit;
}
$level = ob_get_level();
$to    = '';
try {
	render_demo( false, 'fixturetafel12', 'hu_event_berlin_template' );
} catch ( DemoRedirect $redirect ) {
	$to = $redirect->getMessage();
}
while ( ob_get_level() > $level ) {
	ob_end_clean();
}
check_demo( '303 https://example.test/la-cocina/tafel/' === $to, 'Tafel password accepted' );
$_COOKIE['hu_event_berlin'] = hu_event_berlin_token( time() + 99 );
foreach ( [ null, '3', [ '1' ] ] as $fassung ) {
	$_GET = [ 'motiv' => 'agentur', 'fassung' => $fassung ];
	$wahl = render_demo( false, null, 'hu_event_berlin_template' );
	check_demo( str_contains( $wahl, '?motiv=agentur&amp;fassung=1"' ) && str_contains( $wahl, '?motiv=agentur&amp;fassung=2"' )
		&& ! str_contains( $wahl, 'id="platz"' ) && ! str_contains( $wahl, $key ), 'Tafel overview' );
}
$_GET   = [ 'fassung' => '1' ];
$linien = render_demo( false, null, 'hu_event_berlin_template' );
check_demo( str_contains( $linien, 'id="platz"' ) && str_contains( $linien, 'stuhl-l.svg' ) && str_contains( $linien, 'data-wurf="tagwurf' ) && str_contains( $linien, 'viewBox="214 484 436 56"' ) && str_contains( $linien, 'fassung=1" aria-current="page"' )
	&& ! str_contains( $linien, 'fonts.googleapis' ) && ! str_contains( $linien, $key ), 'Tafel version 1' );
$_COOKIE = [];
check_demo( str_contains( render_demo( false, null, 'hu_event_berlin_template' ), 'action="https://example.test/la-cocina/tafel/?fassung=1"' ), 'Version kept at gate' );
$_COOKIE['hu_event_berlin'] = hu_event_berlin_token( time() + 99 );
$_GET['fassung']            = '2';
$tafel                      = render_demo( false, null, 'hu_event_berlin_template' );
check_demo( str_contains( $tafel, 'id="platz"' ) && str_contains( $tafel, 'https://example.test/theme/assets/img/la-cocina-tafel/tafel.webp' )
	&& str_contains( $tafel, 'data-reise' ) && str_contains( $tafel, 'viewBox="0 0 3715 782"' ) && ! str_contains( $tafel, 'id="planer"' ) && ! str_contains( $tafel, 'fonts.googleapis' ) && ! str_contains( $tafel, $key ), 'Tafel guest access' );
if ( ( $argv[1] ?? '' ) === '--tafel' ) {
	echo $tafel;
} elseif ( ( $argv[1] ?? '' ) === '--tafel-linien' ) {
	echo $linien;
} elseif ( ( $argv[1] ?? '' ) === '--tafel-wahl' ) {
	echo $wahl;
} elseif ( ( $argv[1] ?? '' ) === '--berlin' ) {
	echo $berlin;
} elseif ( ( $argv[1] ?? '' ) === '--guest' ) {
	echo $guest;
} else {
	echo "PASS event preview\n";
}
