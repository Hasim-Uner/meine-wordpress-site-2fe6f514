<?php
/**
 * Marktcheck intake: post type and persistence.
 *
 * CPT-Registrierung, Anlegen, Lesen und Zählen der Anfragen. Geladen von review-crm.php.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the first non-empty meta value from a list of keys.
 *
 * @param int          $post_id  Current post ID.
 * @param array|string $keys     Meta key or fallback key list.
 * @param string       $default  Default value.
 * @return string
 */
function nexus_get_review_meta_value( $post_id, $keys, $default = '' ) {
	foreach ( (array) $keys as $key ) {
		$value = (string) get_post_meta( $post_id, $key, true );
		if ( '' !== trim( $value ) ) {
			return $value;
		}
	}

	return $default;
}

/**
 * Register the internal CRM post type.
 *
 * @return void
 */
function nexus_register_review_request_post_type() {
	register_post_type(
		'nexus_review_request',
		[
			'labels' => [
				'name'               => 'Audit-Anfragen',
				'singular_name'      => 'Audit-Anfrage',
				'menu_name'          => 'Audit-Anfragen',
				'name_admin_bar'     => 'Audit-Anfrage',
				'add_new'            => 'Neu',
				'add_new_item'       => 'Neue Audit-Anfrage',
				'edit_item'          => 'Audit-Anfrage bearbeiten',
				'new_item'           => 'Neue Audit-Anfrage',
				'view_item'          => 'Audit-Anfrage ansehen',
				'search_items'       => 'Audit-Anfragen suchen',
				'not_found'          => 'Keine Audit-Anfragen gefunden.',
				'not_found_in_trash' => 'Keine Audit-Anfragen im Papierkorb.',
				'all_items'          => 'Alle Audit-Anfragen',
			],
			'public'              => false,
			'publicly_queryable'  => false,
			'show_ui'             => true,
			'show_in_menu'        => function_exists( 'nexus_get_crm_menu_slug' ) ? nexus_get_crm_menu_slug() : 'nexus-crm',
			'show_in_admin_bar'   => false,
			'show_in_nav_menus'   => false,
			'exclude_from_search' => true,
			'has_archive'         => false,
			'rewrite'             => false,
			'query_var'           => false,
			'map_meta_cap'        => true,
			'menu_icon'           => 'dashicons-clipboard',
			'supports'            => [ 'title' ],
		]
	);
}
add_action( 'init', 'nexus_register_review_request_post_type' );

/**
 * Create the CRM post entry for a new request.
 *
 * @param array $payload Validated payload.
 * @return int|WP_Error
 */
function nexus_create_review_request_post( $payload ) {
	$title_parts = array_filter(
		[
			$payload['company'],
			$payload['domain'],
		]
	);

	$post_id = wp_insert_post(
		[
			'post_type'   => 'nexus_review_request',
			'post_status' => 'private',
			'post_title'  => implode( ' - ', $title_parts ),
		],
		true
	);

	if ( is_wp_error( $post_id ) ) {
		return $post_id;
	}

	$deadline = nexus_compute_intake_response_deadline();
	$due_at   = ! empty( $deadline['iso'] ) ? strtotime( (string) $deadline['iso'] ) : false;
	if ( false === $due_at ) {
		$due_at = current_time( 'timestamp', true ) + ( 48 * HOUR_IN_SECONDS );
	}

	update_post_meta( $post_id, '_nexus_review_status', 'new' );
	update_post_meta( $post_id, '_nexus_review_priority', 'normal' );
	update_post_meta( $post_id, '_nexus_review_due_at', (int) $due_at );
	update_post_meta( $post_id, '_nexus_review_intake_variant', sanitize_key( (string) ( $payload['intake_variant'] ?? '' ) ) );
	update_post_meta( $post_id, '_nexus_review_intake_variant_label', sanitize_text_field( (string) ( $payload['intake_variant_label'] ?? '' ) ) );
	update_post_meta( $post_id, '_nexus_review_audit_type', $payload['audit_type'] );
	update_post_meta( $post_id, '_nexus_review_audit_type_label', $payload['audit_type_label'] );
	update_post_meta( $post_id, '_nexus_review_page_url', $payload['page_url'] );
	update_post_meta( $post_id, '_nexus_review_domain', $payload['domain'] );
	update_post_meta( $post_id, '_nexus_review_focus_area', $payload['focus_area'] );
	update_post_meta( $post_id, '_nexus_review_focus_area_label', $payload['focus_area_label'] );
	update_post_meta( $post_id, '_nexus_review_current_challenge', $payload['current_challenge'] );
	update_post_meta( $post_id, '_nexus_review_primary_goal', $payload['primary_goal'] );
	update_post_meta( $post_id, '_nexus_review_primary_goal_label', $payload['primary_goal_label'] );
	update_post_meta( $post_id, '_nexus_review_extra_context', $payload['extra_context'] );
	update_post_meta( $post_id, '_nexus_review_name', $payload['name'] );
	update_post_meta( $post_id, '_nexus_review_email', $payload['email'] );
	update_post_meta( $post_id, '_nexus_review_email_freemail', ! empty( $payload['email_freemail'] ) ? 1 : 0 );
	update_post_meta( $post_id, '_nexus_review_company', $payload['company'] );
	update_post_meta( $post_id, '_nexus_review_position', sanitize_text_field( (string) ( $payload['position'] ?? '' ) ) );
	update_post_meta( $post_id, '_nexus_review_phone', sanitize_text_field( (string) ( $payload['phone'] ?? '' ) ) );
	update_post_meta( $post_id, '_nexus_review_linkedin', $payload['linkedin'] );
	update_post_meta( $post_id, '_nexus_review_consent_privacy', $payload['consent_privacy'] );
	update_post_meta(
		$post_id,
		'_nexus_review_source',
		in_array( $payload['intake_variant'] ?? '', [ 'analyse', 'sofortkontakt' ], true )
			? 'energy_order_landing'
			: ( 'energy_systems' === ( $payload['intake_variant'] ?? '' )
			? 'energy_systems_landing'
			: ( nexus_is_growth_audit_simple_intake_variant( $payload['intake_variant'] ?? '' ) ? 'growth_audit_landing' : 'growth_audit_funnel' ) )
	);
	update_post_meta( $post_id, '_nexus_review_ads_source', sanitize_text_field( (string) ( $payload['ads_source'] ?? '' ) ) );
	update_post_meta( $post_id, '_nexus_review_ads_keyword', sanitize_text_field( (string) ( $payload['ads_keyword'] ?? '' ) ) );
	update_post_meta( $post_id, '_nexus_review_landing_page_url', sanitize_text_field( (string) ( $payload['landing_page_url'] ?? '' ) ) );
	update_post_meta( $post_id, '_nexus_review_entry_page_url', sanitize_text_field( (string) ( $payload['entry_page_url'] ?? '' ) ) );
	update_post_meta( $post_id, '_nexus_review_previous_internal_url', sanitize_text_field( (string) ( $payload['previous_internal_url'] ?? '' ) ) );
	update_post_meta( $post_id, '_nexus_review_referrer_url', sanitize_text_field( (string) ( $payload['referrer_url'] ?? '' ) ) );
	update_post_meta( $post_id, '_nexus_review_referrer_host', sanitize_text_field( (string) ( $payload['referrer_host'] ?? '' ) ) );
	update_post_meta( $post_id, '_nexus_review_contract_version', sanitize_text_field( (string) ( $payload['contract_version'] ?? '' ) ) );
	update_post_meta( $post_id, '_nexus_review_trace_id', sanitize_key( (string) ( $payload['trace_id'] ?? '' ) ) );
	if ( in_array( $payload['intake_variant'] ?? '', [ 'analyse', 'sofortkontakt' ], true ) ) {
		foreach ( [ 'lead_volume', 'lead_destination', 'crm_name', 'callback_name', 'callback_mobile', 'desired_start', 'analysis_question' ] as $field ) {
			update_post_meta( $post_id, '_nexus_review_order_' . $field, (string) ( $payload[ $field ] ?? '' ) );
		}
		update_post_meta( $post_id, '_nexus_review_order_request_sources', implode( ', ', $payload['request_sources'] ) );
	}

	if ( 'energy_systems' === ( $payload['intake_variant'] ?? '' ) ) {
		update_post_meta( $post_id, '_nexus_review_energy_postal_code', sanitize_text_field( (string) ( $payload['postal_code'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_sales_team_size', sanitize_key( (string) ( $payload['sales_team_size'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_sales_team_size_label', sanitize_text_field( (string) ( $payload['sales_team_size_label'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_portal_margin_loss', sanitize_key( (string) ( $payload['portal_margin_loss'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_portal_margin_loss_label', sanitize_text_field( (string) ( $payload['portal_margin_loss_label'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_lead_volume', sanitize_key( (string) ( $payload['lead_volume'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_lead_volume_label', sanitize_text_field( (string) ( $payload['lead_volume_label'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_cpl_range', sanitize_key( (string) ( $payload['cpl_range'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_cpl_range_label', sanitize_text_field( (string) ( $payload['cpl_range_label'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_primary_bottleneck', sanitize_key( (string) ( $payload['primary_bottleneck'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_primary_bottleneck_label', sanitize_text_field( (string) ( $payload['primary_bottleneck_label'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_solution_focus', sanitize_key( (string) ( $payload['solution_focus'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_solution_focus_label', sanitize_text_field( (string) ( $payload['solution_focus_label'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_business_fit', sanitize_key( (string) ( $payload['business_fit'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_business_fit_label', sanitize_text_field( (string) ( $payload['business_fit_label'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_sales_audience', sanitize_key( (string) ( $payload['sales_audience'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_sales_audience_label', sanitize_text_field( (string) ( $payload['sales_audience_label'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_region_scope', sanitize_key( (string) ( $payload['region_scope'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_region_scope_label', sanitize_text_field( (string) ( $payload['region_scope_label'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_primary_challenge', sanitize_key( (string) ( $payload['primary_challenge'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_primary_challenge_label', sanitize_text_field( (string) ( $payload['primary_challenge_label'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_measurement_state', sanitize_key( (string) ( $payload['measurement_state'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_measurement_state_label', sanitize_text_field( (string) ( $payload['measurement_state_label'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_acquisition_mix', sanitize_key( (string) ( $payload['acquisition_mix'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_acquisition_mix_label', sanitize_text_field( (string) ( $payload['acquisition_mix_label'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_site_state', sanitize_key( (string) ( $payload['site_state'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_site_state_label', sanitize_text_field( (string) ( $payload['site_state_label'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_improvement_goal', sanitize_key( (string) ( $payload['improvement_goal'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_improvement_goal_label', sanitize_text_field( (string) ( $payload['improvement_goal_label'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_project_timing', sanitize_key( (string) ( $payload['project_timing'] ?? '' ) ) );
		update_post_meta( $post_id, '_nexus_review_energy_project_timing_label', sanitize_text_field( (string) ( $payload['project_timing_label'] ?? '' ) ) );
	}

	if ( function_exists( 'nexus_bump_seo_cockpit_cache_version' ) ) {
		nexus_bump_seo_cockpit_cache_version();
	}

	return (int) $post_id;
}

/**
 * Count requests by a given workflow status.
 *
 * @param string $status Status key.
 * @return int
 */
function nexus_count_review_requests_by_status( $status ) {
	$query = new WP_Query(
		[
			'post_type'      => 'nexus_review_request',
			'post_status'    => 'private',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => [
				[
					'key'   => '_nexus_review_status',
					'value' => $status,
				],
			],
		]
	);

	return (int) $query->found_posts;
}
