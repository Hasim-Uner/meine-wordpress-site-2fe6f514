<?php
/**
 * System-Diagnose intake.
 *
 * Receives the React-Funnel result + lean contact block, persists into the
 * shared CRM (nexus_contact) and notifies the admin and the lead via Brevo.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const HU_ANALYSIS_FIELD_LABELS = [
	'industry'               => 'Branche',
	'offerType'              => 'Angebotsart',
	'employeeRange'          => 'Teamgröße',
	'country'                => 'Land',
	'plzRegion'              => 'PLZ / Region',
	'offerFocus'             => 'Hauptleistung',
	'averageOrderValueRange' => 'Auftragswert',
	'adBudgetRange'          => 'Werbebudget / Monat',
	'websiteUrl'             => 'Website',
	'cms'                    => 'CMS',
	'pixelPresent'           => 'Werbepixel',
	'gtmPresent'             => 'Google Tag Manager',
	'consentMode'            => 'Consent Mode',
	'metaCapi'               => 'Meta CAPI',
	'crmPresent'             => 'CRM',
	'responseTime'           => 'Antwortzeit',
	'responsible'            => 'Verantwortlich',
	'targetRegion'           => 'Zielregion',
	'expectedChannelMix'     => 'Hauptkanal',
	'competition'            => 'Wettbewerb',
];

const HU_ANALYSIS_SIGNAL_LABELS = [
	'green'  => 'Grün',
	'yellow' => 'Gelb',
	'red'    => 'Rot',
];

const HU_ANALYSIS_RATE_LIMIT_PER_HOUR = 6;

/**
 * Resolve the Cal.com URL used after a successful submission. Filterable.
 */
function hu_get_analysis_calcom_base_url() {
	$default = function_exists( 'nexus_get_audit_calendar_url' )
		? nexus_get_audit_calendar_url()
		: 'https://cal.com/hasim-uener/30min?overlayCalendar=true';

	return (string) apply_filters( 'hu_analysis_calcom_url', $default );
}

/**
 * Build a Cal.com URL prefilled with the lead's data and analysis result.
 *
 * @param array $payload Validated payload.
 */
function hu_build_analysis_calcom_url( array $payload ) {
	$base   = hu_get_analysis_calcom_base_url();
	$signal = (string) ( $payload['signal'] ?? '' );
	$signal_label = HU_ANALYSIS_SIGNAL_LABELS[ $signal ] ?? '';
	$notes  = sprintf(
		'System-Diagnose · Signal %s · Score %s/100',
		$signal_label,
		(int) ( $payload['score'] ?? 0 )
	);

	$query = [
		'name'           => $payload['name'] ?? '',
		'email'          => $payload['email'] ?? '',
		'notes'          => $notes,
		'metadata[firma]' => $payload['company'] ?? '',
		'metadata[signal]' => $signal,
		'metadata[score]' => (string) ( $payload['score'] ?? '' ),
	];

	$query = array_filter( $query, static function ( $value ) { return '' !== (string) $value; } );

	if ( empty( $query ) ) {
		return $base;
	}

	return $base . ( false === strpos( $base, '?' ) ? '?' : '&' ) . http_build_query( $query );
}

/**
 * Register the public REST route for the analysis-intake submission.
 */
function hu_register_analysis_intake_routes() {
	$submit_enabled = defined( 'HU_FEATURE_READINESS_SUBMIT' ) ? (bool) constant( 'HU_FEATURE_READINESS_SUBMIT' ) : false;
	if ( ! $submit_enabled ) {
		return;
	}

	register_rest_route(
		'nexus/v1',
		'/analysis-submit',
		[
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'hu_handle_analysis_submit',
			'permission_callback' => '__return_true',
		]
	);
}
add_action( 'rest_api_init', 'hu_register_analysis_intake_routes' );

/**
 * Handle a POST to /wp-json/nexus/v1/analysis-submit.
 *
 * @param WP_REST_Request $request REST request.
 * @return WP_REST_Response
 */
function hu_handle_analysis_submit( WP_REST_Request $request ) {
	$payload = $request->get_json_params();
	if ( ! is_array( $payload ) || empty( $payload ) ) {
		$payload = $request->get_body_params();
	}

	$honeypot = isset( $payload['company_website'] ) ? trim( (string) $payload['company_website'] ) : '';
	if ( '' !== $honeypot || ( function_exists( 'nexus_intake_is_spam' ) && nexus_intake_is_spam( $payload, 'analysis' ) ) ) {
		return new WP_REST_Response(
			[
				'ok'        => true,
				'calcomUrl' => hu_get_analysis_calcom_base_url(),
			],
			200
		);
	}

	$rate_limit = hu_validate_analysis_rate_limit();
	if ( is_wp_error( $rate_limit ) ) {
		return new WP_REST_Response(
			[ 'ok' => false, 'error' => $rate_limit->get_error_message() ],
			429
		);
	}

	$validated = hu_validate_analysis_payload( $payload );
	if ( is_wp_error( $validated ) ) {
		return new WP_REST_Response(
			[
				'ok'         => false,
				'error'      => $validated->get_error_message(),
				'error_code' => $validated->get_error_code(),
			],
			400
		);
	}

	$contact_id = hu_sync_analysis_to_crm( $validated );
	if ( is_wp_error( $contact_id ) ) {
		return new WP_REST_Response(
			[ 'ok' => false, 'error' => 'Die Analyse konnte nicht im CRM gespeichert werden.' ],
			500
		);
	}

	hu_send_analysis_admin_notification( $validated, (int) $contact_id );
	hu_send_analysis_lead_confirmation( $validated );

	return new WP_REST_Response(
		[
			'ok'        => true,
			'contactId' => (int) $contact_id,
			'signal'    => $validated['signal'],
			'calcomUrl' => hu_build_analysis_calcom_url( $validated ),
		],
		201
	);
}

/**
 * Per-IP, per-hour rate-limit for the public analysis intake.
 *
 * @return true|WP_Error
 */
function hu_validate_analysis_rate_limit() {
	$ip = function_exists( 'nexus_get_review_request_ip' ) ? nexus_get_review_request_ip() : '';
	if ( '' === $ip ) {
		return true;
	}

	$key   = 'hu_analysis_rl_' . md5( $ip . gmdate( 'YmdH' ) );
	$count = (int) get_transient( $key );

	if ( $count >= HU_ANALYSIS_RATE_LIMIT_PER_HOUR ) {
		return new WP_Error( 'rate_limited', 'Zu viele Einsendungen in kurzer Zeit. Bitte später erneut versuchen.' );
	}

	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	return true;
}

/**
 * Validate and sanitize the analysis submission payload.
 *
 * @param array $payload Raw payload.
 * @return array|WP_Error
 */
function hu_validate_analysis_payload( $payload ) {
	$name    = isset( $payload['name'] ) ? sanitize_text_field( (string) $payload['name'] ) : '';
	$company = isset( $payload['company'] ) ? sanitize_text_field( (string) $payload['company'] ) : '';
	$email   = isset( $payload['email'] ) ? sanitize_email( (string) $payload['email'] ) : '';
	$consent = ! empty( $payload['consent'] );
	$signal  = isset( $payload['signal'] ) ? sanitize_key( (string) $payload['signal'] ) : '';
	$score   = isset( $payload['score'] ) ? (int) $payload['score'] : -1;

	if ( '' === $name ) {
		return new WP_Error( 'missing_name', 'Bitte Ihren Namen angeben.' );
	}

	if ( '' === $company ) {
		return new WP_Error( 'missing_company', 'Bitte den Betriebsnamen angeben.' );
	}

	if ( '' === $email || ! is_email( $email ) ) {
		return new WP_Error( 'invalid_email', 'Bitte eine gültige E-Mail-Adresse angeben.' );
	}

	if ( ! $consent ) {
		return new WP_Error( 'missing_consent', 'Bitte der Verarbeitung Ihrer Angaben zustimmen.' );
	}

	if ( ! isset( HU_ANALYSIS_SIGNAL_LABELS[ $signal ] ) ) {
		return new WP_Error( 'invalid_signal', 'Ungültiges Analyse-Signal.' );
	}

	if ( $score < 0 || $score > 100 ) {
		return new WP_Error( 'invalid_score', 'Ungültiger Score.' );
	}

	$raw_answers   = is_array( $payload['answers'] ?? null ) ? $payload['answers'] : [];
	$answers_clean = [];
	foreach ( HU_ANALYSIS_FIELD_LABELS as $field => $label ) {
		$value = isset( $raw_answers[ $field ] ) ? sanitize_text_field( (string) $raw_answers[ $field ] ) : '';
		$answers_clean[ $field ] = $value;
	}

	$reasons = [];
	if ( is_array( $payload['reasons'] ?? null ) ) {
		foreach ( $payload['reasons'] as $reason ) {
			$clean = sanitize_text_field( (string) $reason );
			if ( '' !== $clean ) {
				$reasons[] = $clean;
			}
		}
	}
	$reasons = array_slice( $reasons, 0, 12 );

	$action_plan_label = isset( $payload['action_plan_label'] ) ? sanitize_text_field( (string) $payload['action_plan_label'] ) : '';

	$ads_source   = isset( $payload['ads_source'] ) ? sanitize_text_field( (string) $payload['ads_source'] ) : '';
	$ads_keyword  = isset( $payload['ads_keyword'] ) ? sanitize_text_field( (string) $payload['ads_keyword'] ) : '';
	$utm_medium   = isset( $payload['utm_medium'] ) ? sanitize_text_field( (string) $payload['utm_medium'] ) : '';
	$utm_campaign = isset( $payload['utm_campaign'] ) ? sanitize_text_field( (string) $payload['utm_campaign'] ) : '';
	$gclid        = isset( $payload['gclid'] ) ? sanitize_text_field( (string) $payload['gclid'] ) : '';

	$website_url = '';
	$website_raw = isset( $payload['answers']['websiteUrl'] ) ? trim( (string) $payload['answers']['websiteUrl'] ) : '';
	if ( '' !== $website_raw ) {
		$normalized  = preg_match( '#^https?://#i', $website_raw ) ? $website_raw : ( 'https://' . ltrim( $website_raw, '/' ) );
		$website_url = esc_url_raw( $normalized );
	}

	return [
		'name'              => $name,
		'company'           => $company,
		'email'             => strtolower( $email ),
		'signal'            => $signal,
		'signal_label'      => HU_ANALYSIS_SIGNAL_LABELS[ $signal ],
		'score'             => $score,
		'answers'           => $answers_clean,
		'reasons'           => $reasons,
		'action_plan_label' => $action_plan_label,
		'website_url'       => $website_url,
		'ads_source'        => $ads_source,
		'ads_keyword'       => $ads_keyword,
		'utm_medium'        => $utm_medium,
		'utm_campaign'      => $utm_campaign,
		'gclid'             => $gclid,
	];
}

/**
 * Persist the analysis lead into the shared CRM.
 *
 * @param array $payload Validated payload.
 * @return int|WP_Error Contact post ID.
 */
function hu_sync_analysis_to_crm( array $payload ) {
	$title = trim( $payload['name'] . ' · ' . $payload['company'] );

	$contact_meta = [
		'_nexus_contact_name'                    => $payload['name'],
		'_nexus_contact_request_type'            => 'analysis',
		'_nexus_contact_request_type_label'      => 'System-Diagnose',
		'_nexus_contact_website_url'             => $payload['website_url'],
		'_nexus_contact_consent_contact_request' => 1,
		'_nexus_contact_last_inquiry_at'         => current_time( 'timestamp' ),
		'_nexus_contact_ads_source'              => $payload['ads_source'],
		'_nexus_contact_ads_keyword'             => $payload['ads_keyword'],
	];

	$contact_id = nexus_upsert_crm_contact(
		[
			'email'         => $payload['email'],
			'title'         => '' !== $title ? $title : $payload['email'],
			'source'        => 'request_analysis',
			'latest_source' => 'request_analysis',
			'status'        => 'new',
			'segments'      => [ 'analysis_lead' ],
			'refresh_title' => true,
			'meta'          => $contact_meta,
		]
	);

	if ( is_wp_error( $contact_id ) ) {
		return $contact_id;
	}

	$contact_id = absint( $contact_id );
	if ( 0 === $contact_id ) {
		return new WP_Error( 'crm_contact_failed', 'Der CRM-Kontakt konnte nicht erstellt werden.' );
	}

	// nexus_upsert_crm_contact only writes _nexus_contact_* keys; persist
	// analysis-specific meta directly.
	update_post_meta( $contact_id, '_nexus_analysis_company',      $payload['company'] );
	update_post_meta( $contact_id, '_nexus_analysis_signal',       $payload['signal'] );
	update_post_meta( $contact_id, '_nexus_analysis_score',        (string) $payload['score'] );
	update_post_meta( $contact_id, '_nexus_analysis_answers',      $payload['answers'] );
	update_post_meta( $contact_id, '_nexus_analysis_reasons',      $payload['reasons'] );
	update_post_meta( $contact_id, '_nexus_analysis_action_plan',  $payload['action_plan_label'] );
	update_post_meta( $contact_id, '_nexus_analysis_completed_at', current_time( 'timestamp' ) );

	return $contact_id;
}

/**
 * Send the internal admin notification for a new analysis lead.
 */
function hu_send_analysis_admin_notification( array $payload, $contact_id ) {
	$recipient = function_exists( 'nexus_get_contact_notification_email' )
		? nexus_get_contact_notification_email()
		: get_option( 'admin_email' );

	if ( ! $recipient || ! is_email( $recipient ) ) {
		return;
	}

	$subject = sprintf( 'Analyse von %1$s: %2$s, %3$d von 100', $payload['company'], $payload['signal_label'], (int) $payload['score'] );

	$headers = [];
	if ( ! empty( $payload['email'] ) && is_email( $payload['email'] ) ) {
		$headers[] = 'Reply-To: ' . $payload['email'];
	}
	if ( function_exists( 'nexus_append_mail_tags_header' ) ) {
		$headers = nexus_append_mail_tags_header( $headers, [ 'request_analysis', 'internal_notification', 'signal_' . $payload['signal'] ] );
	}

	$answers = [];
	foreach ( HU_ANALYSIS_FIELD_LABELS as $field => $label ) {
		$answers[ $label ] = (string) ( $payload['answers'][ $field ] ?? '' );
	}

	$html = hu_mail(
		[
			'vorschau'   => $payload['action_plan_label'],
			'kopf'       => 'System-Diagnose',
			'stand'      => 'Antwort ' . hu_mail_frist( true ),
			'titel'      => $payload['company'],
			'einleitung' => $payload['name'],
			'bausteine'  => array_merge(
				[
					[
						'art'    => 'daten',
						'zeilen' => [
							'Ergebnis'   => sprintf( '%1$s, %2$d von 100', $payload['signal_label'], (int) $payload['score'] ),
							'Empfehlung' => $payload['action_plan_label'],
							'Begründung' => implode( "\n", (array) $payload['reasons'] ),
							'E-Mail'     => [ $payload['email'], 'mailto:' . $payload['email'] ],
							'Website'    => [ $payload['website_url'], $payload['website_url'] ],
						],
					],
				],
				hu_mail_wege( $payload['email'], 'Ihre System-Diagnose', $contact_id ),
				[ [ 'art' => 'daten', 'titel' => 'Antworten', 'zeilen' => $answers ] ]
			),
		]
	);

	if ( function_exists( 'nexus_send_contact_html_mail' ) ) {
		nexus_send_contact_html_mail( $recipient, $subject, $html, $headers );
	} else {
		wp_mail( $recipient, $subject, $html, array_merge( [ 'Content-Type: text/html; charset=UTF-8' ], $headers ) );
	}
}

/**
 * Send the lead-facing confirmation email after a successful submission.
 */
function hu_send_analysis_lead_confirmation( array $payload ) {
	if ( empty( $payload['email'] ) || ! is_email( $payload['email'] ) ) {
		return;
	}

	$subject = 'Ihre System-Diagnose ist angekommen';

	$html = hu_mail(
		[
			'art'        => 'kunde',
			'vorschau'   => 'Ihr Ergebnis und der Weg zum Gespräch.',
			'kopf'       => 'Ihre System-Diagnose',
			'stand'      => 'Angekommen',
			'titel'      => 'Angekommen.',
			'einleitung' => 'Danke für Ihre Antworten. Buchen Sie einen Termin, bereite ich das Gespräch mit Ihren Angaben vor. Sonst melde ich mich ' . hu_marketcheck_reply_label() . '.',
			'bausteine'  => [
				[ 'art' => 'daten', 'titel' => 'Ihr Ergebnis', 'zeilen' => [ 'Signal' => $payload['signal_label'], 'Punkte' => (int) $payload['score'] . ' von 100' ] ],
				[ 'art' => 'knoepfe', 'knoepfe' => [ [ 'Termin buchen', hu_build_analysis_calcom_url( $payload ) ] ] ],
			],
			'gruss'      => "Viele Grüße\nHaşim Üner",
			'fuss'       => hu_mail_fuss_kunde(),
		]
	);

	$headers = [];
	$reply_to = function_exists( 'nexus_get_contact_notification_email' ) ? nexus_get_contact_notification_email() : '';
	if ( $reply_to && is_email( $reply_to ) ) {
		$headers[] = 'Reply-To: ' . $reply_to;
	}
	if ( function_exists( 'nexus_append_mail_tags_header' ) ) {
		$headers = nexus_append_mail_tags_header( $headers, [ 'request_analysis', 'lead_confirmation', 'signal_' . $payload['signal'] ] );
	}

	if ( function_exists( 'nexus_send_contact_html_mail' ) ) {
		nexus_send_contact_html_mail( $payload['email'], $subject, $html, $headers );
	} else {
		wp_mail( $payload['email'], $subject, $html, array_merge( [ 'Content-Type: text/html; charset=UTF-8' ], $headers ) );
	}
}
