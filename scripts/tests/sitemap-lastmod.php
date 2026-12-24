<?php
/** Standalone contract: theme-rendered pages report their real content date in the sitemap. */
define( 'ABSPATH', __DIR__ . '/' );
define( 'DAY_TOLERANCE', 86400 );
function add_action( ...$args ) {}
function add_filter( ...$args ) {}
function get_option( $key ) { return 'page_on_front' === $key ? '7' : false; }
function wp_get_sitemap_providers() {
	return [ 'posts' => new class() {
		public function get_url_list( $page, $subtype ) {
			return 'post' === $subtype && 1 === $page
				? [ [ 'loc' => 'a', 'lastmod' => '2026-12-24' ], [ 'loc' => 'b', 'lastmod' => '2026-12-25T00:06:42+01:00' ], [ 'loc' => 'c' ] ]
				: [ [ 'loc' => 'd' ] ];
		}
	} ];
}

require dirname( __DIR__, 2 ) . '/blocksy-child/inc/sitemap.php';

function check( $condition, $message ) {
	if ( ! $condition ) {
		fwrite( STDERR, "FAIL: $message\n" );
		exit( 1 );
	}
}
function entry( $id, $slug, $lastmod, $type = 'page' ) {
	return hu_filter_sitemap_template_lastmod(
		array_filter( [ 'loc' => 'x', 'lastmod' => $lastmod ] ),
		(object) [ 'ID' => $id, 'post_name' => $slug, 'post_type' => $type ]
	)['lastmod'] ?? null;
}

$dates = hu_get_template_content_dates();
foreach ( $dates as $slug => $date ) {
	$parsed = DateTime::createFromFormat( '!Y-m-d', $date );
	check( $parsed && $parsed->format( 'Y-m-d' ) === $date, "invalid date for '$slug'" );
	check( $parsed->getTimestamp() <= time() + DAY_TOLERANCE, "future date for '$slug'" );
}

check( $dates[''] === entry( 7, 'startseite', '2026-10-09T21:46:23+02:00' ), 'front page uses the theme date regardless of its slug' );
check( $dates['wordpress-wartung'] === entry( 8, 'wordpress-wartung', '2026-11-18T03:37:45+01:00' ), 'older editor date is raised' );
check( '2099-01-01T00:00:00+01:00' === entry( 8, 'wordpress-wartung', '2099-01-01T00:00:00+01:00' ), 'newer editor date wins' );
check( '2026-01-01' === entry( 9, 'impressum', '2026-01-01' ), 'unlisted page stays unchanged' );
check( '2026-01-01' === entry( 10, 'kontakt', '2026-01-01', 'post' ), 'posts stay unchanged' );
check( $dates['kontakt'] === entry( 11, 'kontakt', null ), 'missing lastmod is filled' );

$index = [ 'loc' => 'x' ];
check( '2026-12-25T00:06:42+01:00' === hu_filter_sitemap_index_lastmod( $index, 'post', 'post', 1 )['lastmod'], 'index reports the newest entry across date formats' );
check( $index === hu_filter_sitemap_index_lastmod( $index, 'post', 'page', 1 ), 'index entry without dates stays unchanged' );
check( $index === hu_filter_sitemap_index_lastmod( $index, 'term', 'category', 1 ), 'taxonomy index entry stays unchanged' );
echo "Sitemap lastmod: OK\n";
