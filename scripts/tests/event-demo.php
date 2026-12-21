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
foreach ( [ null, 'wrong' ] as $invalid ) {
	$html = render_demo( false, $invalid, 'hu_event_berlin_template' );
	check_demo( str_contains( $html, 'type="password"' ) && ! str_contains( $html, 'id="planer"' ) && ! str_contains( $html, $key ), 'Berlin protected' );
}
$berlin = render_demo( false, $key, 'hu_event_berlin_template' );
check_demo( str_contains( $berlin, 'id="planer"' ) && str_contains( $berlin, 'https://example.test/theme/assets/img/la-cocina-berlin/hero.webp' )
	&& ! str_contains( $berlin, 'fonts.googleapis' ) && ! str_contains( $berlin, $key ), 'Berlin guest access' );
if ( ( $argv[1] ?? '' ) === '--berlin' ) {
	echo $berlin;
} elseif ( ( $argv[1] ?? '' ) === '--guest' ) {
	echo $guest;
} else {
	echo "PASS event preview\n";
}
