<?php
/** Isolated route, target and render checks. Run with php scripts/tests/links-page.php [output.html base-url]. */
define( 'ABSPATH', __DIR__ );
function add_filter( ...$args ) {}
function home_url( $path = '' ) { return 'https://hasimuener.de' . $path; }
function wp_parse_url( $url, $part = -1 ) { return parse_url( $url, $part ); }
function add_query_arg( $args, $url ) { return $url . '?' . http_build_query( $args ); }
function esc_url( $url ) { return htmlspecialchars( $url, ENT_QUOTES ); }
function esc_html( $text ) { return htmlspecialchars( $text, ENT_QUOTES ); }
function get_stylesheet_directory() { return __DIR__ . '/../../blocksy-child'; }
function get_stylesheet_directory_uri() { return $GLOBALS['argv'][2] ?? 'https://hasimuener.de/theme'; }
function is_admin() { return false; }
function wp_doing_ajax() { return false; }
function nexus_get_current_request_path() { return $GLOBALS['path']; }
function get_page_by_path( $slug ) { return $GLOBALS['existing']; }
function status_header( $code ) { $GLOBALS['status'] = $code; }
function nocache_headers() {}
function hu_output_brand_favicon_meta() { echo '<link rel="icon" href="favicon-butter.svg">'; }
class LinksQuery {
	public $posts = [], $query = [], $query_vars = [], $is_404 = true, $is_home = false, $is_page = false, $is_singular = false;
	public function set( $name, $value ) { $this->query_vars[ $name ] = $value; }
}
function check_links( $condition, $message ) {
	if ( ! $condition ) {
		fwrite( STDERR, "FAIL: $message\n" );
		exit( 1 );
	}
}
require __DIR__ . '/../../blocksy-child/inc/links-page.php';

$_SERVER['REQUEST_METHOD'] = 'GET';
$existing = null;
$path     = '/kontakt/';
check_links( false === hu_prepare_links_page( false, new LinksQuery() ), 'Other routes stay untouched' );
$path     = '/links/';
$existing = (object) [ 'ID' => 1 ];
check_links( false === hu_prepare_links_page( false, new LinksQuery() ), 'An editor page keeps the address' );
$existing = null;
$query    = new LinksQuery();
check_links( true === hu_prepare_links_page( false, $query ) && ! $query->is_404 && 200 === $status, 'Virtual route' );

$before = hu_links_page_film( strtotime( '2026-12-28T17:59:59+01:00' ) );
$after  = hu_links_page_film( strtotime( '2026-12-28T18:00:00+01:00' ) );
check_links( str_contains( $before['url'], '@freiheitsgrad' ) && str_contains( $after['url'], 'youtu.be' ), 'Film link switches at release' );

ob_start();
require hu_links_page_template();
$html = ob_get_clean();
foreach ( hu_links_page_targets() as $name => $url ) {
	check_links( str_contains( $html, 'href="' . esc_url( $url ) . '"' ), "Link $name" );
}
check_links( 1 === substr_count( $html, '<h1' ) && str_contains( $html, 'noindex, follow' ), 'One h1 and noindex' );
check_links( str_contains( $html, 'rel="icon"' ), 'Favicon' );
check_links( ! preg_match( '#<(script|link|img)[^>]+(src|href)="https?://(?!hasimuener\.de)#', $html ) || isset( $argv[2] ), 'No third-party resources' );
if ( isset( $argv[1] ) ) {
	file_put_contents( $argv[1], $html );
}
echo "links page ok\n";
