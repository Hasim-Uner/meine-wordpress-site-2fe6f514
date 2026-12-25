<?php
/**
 * Marktcheck intake: REST endpoint.
 *
 * Route, Schema, Verarbeitung, Rate-Limit und Fehlervertrag. Geladen von review-crm.php.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the public REST route for audit request submissions.
 *
 * @return void
 */
function nexus_register_review_crm_rest_routes() {
	$routes = [
		'/audit-request',
		'/review-request',
	];

	foreach ( $routes as $route ) {
		register_rest_route(
			'nexus/v1',
			$route,
			[
				[
					'methods'             => WP_REST_Server::CREATABLE,
					'callback'            => 'nexus_handle_review_request_submission',
					'permission_callback' => '__return_true',
				],
				'schema' => 'nexus_get_review_request_rest_schema',
			]
		);
	}
}
add_action( 'rest_api_init', 'nexus_register_review_crm_rest_routes' );

/**
 * Return the public JSON schema for the audit-request REST route.
 *
 * @return array<string, mixed>
 */
function nexus_get_review_request_rest_schema() {
	return [
		'$schema'    => 'http://json-schema.org/draft-04/schema#',
		'title'      => 'nexus_audit_request',
		'type'       => 'object',
		'required'   => [ 'intake_variant', 'audit_type', 'name', 'email', 'consent_privacy' ],
		'properties' => [
			'contract_version'   => [
				'type'        => 'string',
				'enum'        => [ nexus_get_review_request_contract_version() ],
				'description' => 'Optional client-declared contract version. If present, it must match the active server contract.',
			],
			'intake_variant'     => [
				'type' => 'string',
				'enum' => [ 'energy_systems', 'growth_audit_simple', 'analyse', 'sofortkontakt' ],
			],
			'audit_type'         => [
				'type' => 'string',
				'enum' => array_keys( nexus_get_audit_request_type_options() ),
			],
			'sales_team_size'    => [
				'type' => 'string',
				'enum' => array_keys( nexus_get_energy_intake_field_options()['sales_team_size'] ),
			],
			'portal_margin_loss' => [
				'type' => 'string',
				'enum' => [ 'low', 'medium', 'high' ],
			],
			'solution_focus'     => [
				'type' => 'string',
				'enum' => array_keys( nexus_get_energy_intake_field_options()['solution_focus'] ),
			],
			'business_fit'       => [
				'type' => 'string',
				'enum' => array_keys( nexus_get_energy_intake_field_options()['business_fit'] ),
			],
			'project_timing'     => [
				'type' => 'string',
				'enum' => array_keys( nexus_get_energy_intake_field_options()['project_timing'] ),
			],
			'name'               => [ 'type' => 'string' ],
			'company'            => [ 'type' => 'string' ],
			'position'           => [ 'type' => 'string' ],
			'email'              => [ 'type' => 'string', 'format' => 'email' ],
			'phone'              => [ 'type' => 'string' ],
			'request_sources'    => [ 'type' => 'array', 'items' => [ 'type' => 'string' ] ],
			'lead_volume'       => [ 'type' => 'string' ],
			'lead_destination'  => [ 'type' => 'string' ],
			'crm_name'          => [ 'type' => 'string' ],
			'callback_name'     => [ 'type' => 'string' ],
			'callback_mobile'   => [ 'type' => 'string' ],
			'desired_start'     => [ 'type' => 'string' ],
			'analysis_question' => [ 'type' => 'string', 'maxLength' => 500 ],
			'postal_code'        => [ 'type' => 'string', 'pattern' => '^[0-9]{4,5}$' ],
			'page_url'           => [ 'type' => 'string', 'format' => 'uri' ],
			'consent_privacy'    => [ 'type' => 'string', 'enum' => [ 'accepted' ] ],
			'ads_source'         => [ 'type' => 'string' ],
			'ads_keyword'        => [ 'type' => 'string' ],
			'landing_page_url'   => [ 'type' => 'string', 'format' => 'uri' ],
			'entry_page_url'     => [ 'type' => 'string', 'format' => 'uri' ],
			'previous_internal_url' => [ 'type' => 'string', 'format' => 'uri' ],
			'referrer_url'       => [ 'type' => 'string', 'format' => 'uri' ],
		],
	];
}

/**
 * Return the public success message for a validated request.
 *
 * @param array $payload Validated payload.
 * @return string
 */
function nexus_get_review_request_success_message( $payload ) {
	$variant = isset( $payload['intake_variant'] ) ? sanitize_key( (string) $payload['intake_variant'] ) : '';
	if ( in_array( $variant, [ 'analyse', 'sofortkontakt' ], true ) ) {
		return 'Angekommen. Ich melde mich ' . hu_response_promise( 'window' ) . '.';
	}

	if ( 'energy_systems' === $variant ) {
		return 'Eingegangen. Ihre Standortbestimmung liegt in der Bearbeitung. Sie erhalten ' . hu_response_promise( 'window' ) . ' eine E-Mail von ' . hu_get_contact_email() . ' — bei Eignung mit Vorschlag für ein 30-minütiges Erstgespräch, bei Nicht-Eignung mit konkretem Hinweis auf eine realistischere Alternative.';
	}

	if ( nexus_is_growth_audit_simple_intake_variant( $variant ) ) {
		return 'Die Rückmeldung kommt ' . hu_response_promise( 'window' ) . ' per E-Mail.';
	}

	return 'Ihre Anfrage ist eingegangen. Ich ordne Seite, Angebot und Anfragepfad ein und melde mich mit einer konkreten nächsten Priorität per E-Mail.';
}

/**
 * Process a public review request submission.
 *
 * Shared by the REST callback and page-level fallback handling.
 *
 * @param array  $payload  Raw request payload.
 * @param string $trace_id Request trace ID.
 * @return array|WP_Error
 */
function nexus_process_review_request_submission( $payload, $trace_id = '' ) {
	$trace_id = '' !== $trace_id ? sanitize_key( $trace_id ) : nexus_generate_review_request_trace_id();

	// Testanfrage des Anfrage-Monitors: gleicher Weg ohne Spam-Guard und Rate-Limit.
	$monitor_run = function_exists( 'hu_monitor_request_run_id' ) ? hu_monitor_request_run_id( $payload ) : '';

	$honeypot = isset( $payload['company_website'] ) ? trim( (string) $payload['company_website'] ) : '';
	if ( '' !== $honeypot || ( '' === $monitor_run && function_exists( 'nexus_intake_is_spam' ) && nexus_intake_is_spam( $payload, 'audit' ) ) ) {
		return [
			'ok'              => true,
			'ignored'         => true,
			'requestId'       => 0,
			'message'         => 'Anfrage gespeichert.',
			'status'          => 'ignored',
			'statusLabel'     => 'Ignoriert',
			'auditType'       => isset( $payload['audit_type'] ) ? sanitize_key( (string) $payload['audit_type'] ) : 'growth_audit',
			'contractVersion' => nexus_get_review_request_contract_version(),
			'traceId'         => $trace_id,
			'http_status'     => 200,
		];
	}

	$contract_error = nexus_validate_review_request_contract_version( $payload );
	if ( is_wp_error( $contract_error ) ) {
		return $contract_error;
	}

	$rate_limit_error = '' === $monitor_run ? nexus_validate_review_request_rate_limit() : true;
	if ( is_wp_error( $rate_limit_error ) ) {
		return $rate_limit_error;
	}

	$validated = nexus_validate_review_request_payload( $payload );
	if ( is_wp_error( $validated ) ) {
		return $validated;
	}

	$validated['contract_version'] = nexus_get_review_request_contract_version();
	$validated['trace_id']         = $trace_id;

	if ( '' !== $monitor_run ) {
		$validated['monitor_run_id'] = $monitor_run;
		hu_monitor_current_run( $monitor_run );
	}

	$post_id = nexus_create_review_request_post( $validated );
	if ( is_wp_error( $post_id ) ) {
		return new WP_Error(
			'request_storage_failed',
			'Die Anfrage konnte gerade nicht gespeichert werden. Bitte später erneut versuchen.'
		);
	}

	// Vor der Qualifizierung: Deren Meta legt sonst eine Verkaufschance an.
	if ( '' !== $monitor_run ) {
		hu_monitor_archive_review_request( (int) $post_id, $monitor_run );
	}

	$qualification = nexus_compute_lead_qualification( $validated );
	update_post_meta( $post_id, '_nexus_review_qualification_status', sanitize_key( $qualification['status'] ) );
	update_post_meta( $post_id, '_nexus_review_qualification_reason', sanitize_key( $qualification['reason'] ) );

	$notified          = nexus_send_review_request_admin_notification( $post_id, $validated );
	$confirmation_sent = nexus_send_review_request_confirmation( $validated );
	$event_recorded    = function_exists( 'hu_record_inquiry_event' )
		? hu_record_inquiry_event( hu_inquiry_event_form_for_audit( $validated ), $payload )
		: false;

	$monitor = '' !== $monitor_run
		? hu_monitor_finish_intake( $monitor_run, $post_id > 0, $notified, $event_recorded, $confirmation_sent )
		: [];

	return $monitor + [
		'ok'            => true,
		'requestId'     => $post_id,
		'message'       => nexus_get_review_request_success_message( $validated ),
		'status'        => 'received',
		'statusLabel'   => 'Neu',
		'auditType'     => $validated['audit_type'],
		'qualification' => nexus_build_qualification_screen( $qualification, $validated, (int) $post_id ),
		'contractVersion' => nexus_get_review_request_contract_version(),
		'traceId'       => $trace_id,
		'http_status'   => 201,
	];
}

/**
 * Handle incoming review requests from public audit landing pages.
 *
 * @param WP_REST_Request $request REST request object.
 * @return WP_REST_Response
 */
function nexus_handle_review_request_submission( WP_REST_Request $request ) {
	$trace_id = nexus_generate_review_request_trace_id();
	$payload = $request->get_json_params();
	if ( ! is_array( $payload ) || empty( $payload ) ) {
		$payload = $request->get_body_params();
	}

	$result = nexus_process_review_request_submission( is_array( $payload ) ? $payload : [], $trace_id );
	if ( is_wp_error( $result ) ) {
		$status = 400;

		if ( 'rate_limited' === $result->get_error_code() ) {
			$status = 429;
		} elseif ( 'request_storage_failed' === $result->get_error_code() ) {
			$status = 500;
		}

		return nexus_build_review_request_rest_response(
			nexus_build_review_request_error_payload( $result, $trace_id ),
			$status,
			$trace_id
		);
	}

	$response_status = isset( $result['http_status'] ) ? (int) $result['http_status'] : 201;
	unset( $result['http_status'] );

	return nexus_build_review_request_rest_response( $result, $response_status, $trace_id );
}

/**
 * Generate a stable trace ID for one public review request.
 *
 * @return string
 */
function nexus_generate_review_request_trace_id() {
	$uuid = function_exists( 'wp_generate_uuid4' ) ? (string) wp_generate_uuid4() : md5( uniqid( '', true ) );

	return 'rr_' . sanitize_key( str_replace( '-', '', $uuid ) );
}

/**
 * Build a REST response with contract headers.
 *
 * @param array  $payload  Response payload.
 * @param int    $status   HTTP status.
 * @param string $trace_id Request trace ID.
 * @return WP_REST_Response
 */
function nexus_build_review_request_rest_response( array $payload, $status, $trace_id = '' ) {
	$response = new WP_REST_Response( $payload, (int) $status );
	$response->header( 'X-Nexus-Contract-Version', nexus_get_review_request_contract_version() );

	if ( '' !== $trace_id ) {
		$response->header( 'X-Nexus-Trace-Id', $trace_id );
	}

	return $response;
}

/**
 * Build a structured, backwards-compatible error response.
 *
 * @param WP_Error $error    Validation or processing error.
 * @param string   $trace_id Request trace ID.
 * @return array<string, mixed>
 */
function nexus_build_review_request_error_payload( WP_Error $error, $trace_id = '' ) {
	$code    = $error->get_error_code();
	$message = $error->get_error_message();
	$data    = $error->get_error_data();
	$field   = is_array( $data ) && ! empty( $data['field'] ) ? sanitize_key( (string) $data['field'] ) : nexus_get_review_request_error_field( $code );

	return [
		'ok'              => false,
		'message'         => $message,
		'error'           => $message,
		'error_code'      => $code,
		'error_details'   => array_filter(
			[
				'field'    => $field,
				'expected' => is_array( $data ) && isset( $data['expected'] ) ? (string) $data['expected'] : '',
				'received' => is_array( $data ) && isset( $data['received'] ) ? (string) $data['received'] : '',
			],
			static function ( $value ) {
				return '' !== (string) $value;
			}
		),
		'contractVersion' => nexus_get_review_request_contract_version(),
		'traceId'         => $trace_id,
		'retryable'       => in_array( $code, [ 'rate_limited', 'request_storage_failed' ], true ),
	];
}

/**
 * Map validation error codes to payload fields for client-side handling.
 *
 * @param string $code WP_Error code.
 * @return string
 */
function nexus_get_review_request_error_field( $code ) {
	$map = [
		'missing_sales_team_size'     => 'sales_team_size',
		'missing_portal_margin_loss'  => 'portal_margin_loss',
		'missing_solution_focus'      => 'solution_focus',
		'missing_business_fit'        => 'business_fit',
		'missing_project_timing'      => 'project_timing',
		'missing_position'            => 'position',
		'invalid_postal_code'         => 'postal_code',
		'invalid_postal_code_range'   => 'postal_code',
		'missing_lead_volume'         => 'lead_volume',
		'missing_cpl_range'           => 'cpl_range',
		'missing_primary_bottleneck'  => 'primary_bottleneck',
		'missing_page_url'            => 'page_url',
		'invalid_page_url'            => 'page_url',
		'invalid_scheme'              => 'page_url',
		'missing_name'                => 'name',
		'missing_company'             => 'company',
		'invalid_email'               => 'email',
		'missing_consent_privacy'     => 'consent_privacy',
		'invalid_linkedin'            => 'linkedin',
		'invalid_linkedin_scheme'     => 'linkedin',
		'unsupported_contract_version' => 'contract_version',
	];

	return $map[ $code ] ?? '';
}

/**
 * Basic per-IP rate limit for public submissions.
 *
 * @return true|WP_Error
 */
function nexus_validate_review_request_rate_limit() {
	$ip_address = nexus_get_review_request_ip();
	if ( '' === $ip_address ) {
		return true;
	}

	$key   = 'nexus_review_rl_' . md5( $ip_address . gmdate( 'YmdH' ) );
	$count = (int) get_transient( $key );

	if ( $count >= 10 ) {
		return new WP_Error( 'rate_limited', 'Zu viele Anfragen in kurzer Zeit. Bitte später erneut versuchen.' );
	}

	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	return true;
}

/**
 * Resolve the current request IP for transient-based rate limiting.
 *
 * X-Forwarded-For zählt nur, wenn die Anfrage von einem internen Proxy kommt
 * (REMOTE_ADDR privat oder reserviert; live sitzen nginx und Varnish davor).
 * Dann gilt die rechteste öffentliche Adresse: Einträge links davon kann der
 * Client selbst mitschicken, rechts hängt nur die eigene Proxy-Kette an. Der
 * erste Eintrag, wie früher, ließ sich frei fälschen und hebelte jedes
 * Rate-Limit aus. Direkte Anfragen nutzen REMOTE_ADDR.
 *
 * @return string
 */
function nexus_get_review_request_ip() {
	$remote = isset( $_SERVER['REMOTE_ADDR'] ) ? trim( (string) wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';

	if ( ! filter_var( $remote, FILTER_VALIDATE_IP ) ) {
		return '';
	}

	$public_flags = FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE;

	if ( filter_var( $remote, FILTER_VALIDATE_IP, $public_flags ) ) {
		return $remote;
	}

	$forwarded = isset( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ? (string) wp_unslash( $_SERVER['HTTP_X_FORWARDED_FOR'] ) : '';

	foreach ( array_reverse( explode( ',', $forwarded ) ) as $candidate ) {
		$candidate = trim( $candidate );

		if ( filter_var( $candidate, FILTER_VALIDATE_IP, $public_flags ) ) {
			return $candidate;
		}
	}

	return $remote;
}
