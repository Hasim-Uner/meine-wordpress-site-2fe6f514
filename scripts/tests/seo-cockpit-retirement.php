<?php
/** Regression test for the one-time reporting cleanup. */
define( 'ABSPATH', __DIR__ . '/' );

class WP_Error {}

class Retirement_Test_DB {
	public string $options = 'wp_options';
	public string $last_error = '';

	public function get_col( $query ): array {
		return array_filter(
			array_keys( $GLOBALS['options'] ),
			static fn( string $name ): bool => str_starts_with( $name, '_transient_' )
		);
	}

	public function prepare( $query, ...$args ): string {
		return $query;
	}

	public function esc_like( $value ): string {
		return addcslashes( $value, '_%\\' );
	}
}

function add_action() {}

function is_wp_error( $value ): bool {
	return $value instanceof WP_Error;
}

function wp_clear_scheduled_hook( $hook, $args, $wp_error ) {
	if ( $GLOBALS['cron_write_fails'] ) {
		return new WP_Error();
	}

	$GLOBALS['cron'][$hook] = array_filter( $GLOBALS['cron'][$hook] ?? [], static fn( array $event ): bool => $event !== $args );
	return 0;
}

function wp_unschedule_hook( $hook, $wp_error ): int {
	unset( $GLOBALS['cron'][$hook] );
	return 0;
}

function get_option( $key ) {
	return $GLOBALS['options'][$key] ?? false;
}

function update_option( $key, $value, $autoload ): void {
	$GLOBALS['options'][$key] = $value;
}

function delete_option( $key ): bool {
	$exists = isset( $GLOBALS['options'][$key] );
	unset( $GLOBALS['options'][$key] );
	return $exists;
}

function delete_transient( $key ): void {
	// Model an external object cache: the database rows must be cleaned separately.
	unset( $GLOBALS['object_cache'][$key] );
}

function check_retirement( bool $condition, string $message ): void {
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
}

require __DIR__ . '/../../blocksy-child/inc/seo-cockpit-retirement.php';

$wpdb = new Retirement_Test_DB();
$removed = [
	'nexus_seo_cockpit_tokens' => [ 'refresh_token' => 'fixture' ],
	'nexus_seo_cockpit_settings' => [ 'client_secret' => 'fixture' ],
	'nexus_content_intelligence_gsc_snapshot_v1' => [ 'rows' => 1 ],
	'_transient_nexus_seo_cockpit_oauth_fixture' => 'oauth-state',
	'_transient_timeout_nexus_seo_cockpit_oauth_fixture' => 100,
	'_transient_nexus_seo_snapshot_7_abc' => 'snapshot',
	'_transient_timeout_nexus_seo_detail_3_def' => 100,
];
$kept = [
	'nexus_seo_cockpit_indexnow_key' => 'local-fixture-key',
	'nexus_seo_cockpit_indexnow_auto' => '0',
	'_transient_nexus_indexnow_fixture' => '1',
	'_transient_nexus_seo_koko_totals_3_xyz' => 'analytics',
	'_transient_nexus_seo_unrelated_fixture' => 'unrelated',
];
$options = $removed + $kept;
$object_cache = [
	'nexus_seo_cockpit_sync_lock' => '1',
	'nexus_seo_snapshot_7_abc' => 'snapshot',
];
$cron = [
	'nexus_seo_cockpit_refresh_snapshot' => [ [] ],
	'nexus_seo_cockpit_submit_sitemap_event' => [ [] ],
	'nexus_seo_cockpit_audit_google_index_batch' => [ [] ],
	'nexus_seo_cockpit_research_background_refresh' => [ [] ],
	'nexus_dataforseo_market_weekly_refresh' => [ [] ],
	'nexus_seo_cockpit_site_audit_batch' => [ [ 'first-run' ], [ 'second-run' ] ],
	'nexus_market_intelligence_live_background_step' => [ [ 'first-mode' ], [ 'second-mode' ] ],
	'nexus_indexnow_submit_scheduled' => [ [ 'https://example.test/article/', 'auto-update' ] ],
];
$cron_write_fails = true;

hu_retire_seo_cockpit_reporting();
check_retirement( $options === $removed + $kept && false === get_option( 'hu_seo_cockpit_retirement_version' ), 'Cron failures must allow a retry.' );

$cron_write_fails = false;
hu_retire_seo_cockpit_reporting();
check_retirement( $options === $kept + [ 'hu_seo_cockpit_retirement_version' => '1' ], 'Remove only the retired options and transient rows.' );
check_retirement( [] === $object_cache, 'Remove known transient keys from the object cache.' );
check_retirement( [ 'nexus_indexnow_submit_scheduled' ] === array_keys( array_filter( $cron ) ), 'Preserve IndexNow jobs and clear all retired jobs.' );

$options['nexus_seo_cockpit_tokens'] = 'one-time-check';
hu_retire_seo_cockpit_reporting();
check_retirement( 'one-time-check' === get_option( 'nexus_seo_cockpit_tokens' ), 'A completed migration must not run again.' );

echo "OK SEO cockpit retirement\n";
