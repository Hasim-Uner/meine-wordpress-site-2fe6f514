<?php
/** Standalone contract: theme-rendered pages are reported to IndexNow once per content change. */
define( 'ABSPATH', __DIR__ . '/' );
define( 'HOUR_IN_SECONDS', 3600 );
$options = [];
$events  = [];
$dates   = [ '' => '2026-12-24', 'kontakt' => '2026-12-20' ];
function add_action( ...$args ) {}
function add_filter( ...$args ) {}
function home_url( $path = '' ) { return 'https://example.test' . $path; }
function get_option( $key, $default = false ) { return $GLOBALS['options'][ $key ] ?? $default; }
function update_option( $key, $value, $autoload = null ) {
	if ( ( $GLOBALS['options'][ $key ] ?? null ) === $value ) {
		return false;
	}
	$GLOBALS['options'][ $key ] = $value;
	return true;
}
function wp_schedule_single_event( $time, $hook, $args ) { $GLOBALS['events'][] = [ $time, $hook, $args ]; }
function hu_get_template_content_dates() { return $GLOBALS['dates']; }

require dirname( __DIR__, 2 ) . '/blocksy-child/inc/seo-cockpit/seo-cockpit-indexnow.php';

function check( $condition, $message ) {
	if ( ! $condition ) {
		fwrite( STDERR, "FAIL: $message\n" );
		exit( 1 );
	}
}

nexus_indexnow_queue_template_changes();
check( [ [ 'https://example.test/', 'https://example.test/kontakt/' ], 'auto-theme' ] === ( $events[0][2] ?? null ), 'first run reports all theme pages in one job' );
check( 'nexus_indexnow_submit_scheduled' === $events[0][1] && $events[0][0] > time() + 12 * HOUR_IN_SECONDS, 'job waits for the page cache' );

nexus_indexnow_queue_template_changes();
check( 1 === count( $events ), 'unchanged dates report nothing' );

$dates['kontakt'] = '2026-12-25';
nexus_indexnow_queue_template_changes();
check( 2 === count( $events ) && [ 'https://example.test/kontakt/' ] === $events[1][2][0], 'only the changed page is reported' );

$options['nexus_seo_cockpit_indexnow_auto'] = '0';
$dates['kontakt'] = '2026-12-26';
nexus_indexnow_queue_template_changes();
check( 2 === count( $events ), 'disabled setting reports nothing' );
echo "IndexNow theme pages: OK\n";
