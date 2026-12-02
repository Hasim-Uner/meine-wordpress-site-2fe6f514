<?php
/**
 * Remove the legacy Search Console data and retired cockpit cron jobs once.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function hu_retire_seo_cockpit_reporting(): void {
	$version_option = 'hu_seo_cockpit_retirement_version';
	if ( '1' === get_option( $version_option ) ) {
		return;
	}

	$hooks_without_args = [
		'nexus_seo_cockpit_refresh_snapshot',
		'nexus_seo_cockpit_submit_sitemap_event',
		'nexus_seo_cockpit_audit_google_index_batch',
		'nexus_seo_cockpit_research_background_refresh',
		'nexus_dataforseo_market_weekly_refresh',
	];

	foreach ( $hooks_without_args as $hook ) {
		$result = wp_clear_scheduled_hook( $hook, [], true );
		if ( false === $result || is_wp_error( $result ) ) {
			return;
		}
	}

	// These jobs used run IDs or modes as arguments. Remove every variant.
	foreach ( [ 'nexus_seo_cockpit_site_audit_batch', 'nexus_market_intelligence_live_background_step' ] as $hook ) {
		$result = wp_unschedule_hook( $hook, true );
		if ( false === $result || is_wp_error( $result ) ) {
			return;
		}
	}

	$options = [
		'nexus_seo_cockpit_settings',
		'nexus_seo_cockpit_tokens',
		'nexus_seo_cockpit_runtime',
		'nexus_seo_cockpit_cache_version',
		'nexus_seo_cockpit_gsc_control',
		'nexus_seo_cockpit_site_audit_state',
		'nexus_seo_cockpit_site_audit_history',
		'nexus_content_intelligence_gsc_snapshot_v1',
		'nexus_content_intelligence_history_v1',
		'nexus_content_intelligence_last_capture',
	];

	foreach ( $options as $option ) {
		if ( ! delete_option( $option ) && false !== get_option( $option ) ) {
			return;
		}
	}

	global $wpdb;

	// Old cache keys contain hashes and may use any previous cache version.
	// Query names only and limit deletion to buckets owned by the retired reports.
	$value_prefix   = '_transient_';
	$timeout_prefix = '_transient_timeout_';
	$option_names   = $wpdb->get_col(
		$wpdb->prepare(
			"SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
			$wpdb->esc_like( $value_prefix . 'nexus_seo_' ) . '%',
			$wpdb->esc_like( $timeout_prefix . 'nexus_seo_' ) . '%'
		)
	);
	if ( '' !== $wpdb->last_error ) {
		return;
	}

	$transients = [
		'nexus_seo_cockpit_sync_lock',
		'nexus_seo_cockpit_sitemap_submit_lock',
		'nexus_seo_cockpit_site_audit_lock',
		'nexus_seo_cockpit_audit_google_index_lock',
	];
	$report_key = '/^nexus_seo_(?:cockpit_oauth_|(?:snapshot|detail|sites|sitemaps|inspection|link_graph|wc)_)/';

	foreach ( $option_names as $option_name ) {
		$prefix = str_starts_with( $option_name, $timeout_prefix ) ? $timeout_prefix : $value_prefix;
		$key    = substr( $option_name, strlen( $prefix ) );
		if ( preg_match( $report_key, $key ) ) {
			$transients[] = $key;
		}
	}

	foreach ( array_unique( $transients ) as $key ) {
		delete_transient( $key );
		// With external object caching, delete_transient() does not remove DB rows.
		// This also catches orphaned timeout rows.
		foreach ( [ $value_prefix . $key, $timeout_prefix . $key ] as $option ) {
			if ( ! delete_option( $option ) && false !== get_option( $option ) ) {
				return;
			}
		}
	}

	update_option( $version_option, '1', false );
}
add_action( 'init', 'hu_retire_seo_cockpit_reporting', 0 );
