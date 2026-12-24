<?php
/**
 * Marktcheck intake: payload validation.
 *
 * Prüft und bereinigt die Nutzdaten aller Intake-Varianten. Geladen von review-crm.php.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Validate an optional client-declared contract version.
 *
 * @param array $payload Raw request payload.
 * @return true|WP_Error
 */
function nexus_validate_review_request_contract_version( $payload ) {
	$client_version = isset( $payload['contract_version'] ) ? sanitize_text_field( (string) $payload['contract_version'] ) : '';

	if ( '' === $client_version || nexus_get_review_request_contract_version() === $client_version ) {
		return true;
	}

	return new WP_Error(
		'unsupported_contract_version',
		'Die Anfrage nutzt eine veraltete Formular-Version. Bitte die Seite neu laden und erneut senden.',
		[
			'field'    => 'contract_version',
			'expected' => nexus_get_review_request_contract_version(),
			'received' => $client_version,
		]
	);
}

/**
 * Sanitize one optional internal attribution URL for audit requests.
 *
 * @param string $url Raw URL.
 * @return string
 */
function nexus_sanitize_review_request_internal_url( $url ) {
	$url = trim( (string) $url );

	if ( '' === $url ) {
		return '';
	}

	$url = esc_url_raw( $url );
	if ( ! $url || ! wp_http_validate_url( $url ) ) {
		return '';
	}

	$scheme = wp_parse_url( $url, PHP_URL_SCHEME );
	$host   = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
	$home   = strtolower( (string) wp_parse_url( home_url( '/' ), PHP_URL_HOST ) );

	if ( ! in_array( $scheme, [ 'http', 'https' ], true ) || '' === $host || $host !== $home ) {
		return '';
	}

	$path = (string) wp_parse_url( $url, PHP_URL_PATH );
	$path = '/' . ltrim( $path, '/' );

	if ( '/' !== $path ) {
		$path = trailingslashit( $path );
	}

	return home_url( $path );
}

/**
 * Sanitize one optional referrer URL for audit requests.
 *
 * @param string $url Raw URL.
 * @return string
 */
function nexus_sanitize_review_request_referrer_url( $url ) {
	$url = trim( (string) $url );

	if ( '' === $url ) {
		return '';
	}

	$url = esc_url_raw( $url );
	if ( ! $url || ! wp_http_validate_url( $url ) ) {
		return '';
	}

	$scheme = strtolower( (string) wp_parse_url( $url, PHP_URL_SCHEME ) );
	$host   = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
	$path   = (string) wp_parse_url( $url, PHP_URL_PATH );

	if ( ! in_array( $scheme, [ 'http', 'https' ], true ) || '' === $host ) {
		return '';
	}

	// Attribution needs the referring route, not query parameters or fragments
	// that may contain click IDs, search terms or unrelated personal data.
	return esc_url_raw( $scheme . '://' . $host . ( '' !== $path ? '/' . ltrim( $path, '/' ) : '/' ) );
}

/**
 * Validate and sanitize the review request payload.
 *
 * @param array $payload Raw request payload.
 * @return array|WP_Error
 */
function nexus_validate_energy_order_request_payload( $payload, $variant ) {
	$scalar = static function ( $key ) use ( $payload ) {
		return isset( $payload[ $key ] ) && is_scalar( $payload[ $key ] ) ? (string) $payload[ $key ] : '';
	};
	$sources = [ 'aroundhome', 'daa', 'wattfox', 'check24_checkfox', 'eigene_website', 'andere' ];
	$volumes = [ 'bis_20', '20_50', '50_100', 'ueber_100' ];
	$destinations = [ 'email', 'portal', 'crm', 'tabelle' ];
	$starts = [ 'diese_woche', 'naechste_woche', 'spaeter' ];
	$raw_sources = isset( $payload['request_sources'] ) && is_array( $payload['request_sources'] ) ? $payload['request_sources'] : [];
	if ( count( $raw_sources ) > count( $sources ) || array_filter( $raw_sources, 'is_string' ) !== $raw_sources ) {
		return new WP_Error( 'invalid_request_sources', 'Bitte mindestens eine Anfragequelle auswählen.', [ 'field' => 'request_sources' ] );
	}
	$selected_sources = array_values( array_unique( array_map( 'sanitize_key', $raw_sources ) ) );
	$company = sanitize_text_field( $scalar( 'company' ) );
	$email = sanitize_email( $scalar( 'email' ) );
	$phone = sanitize_text_field( $scalar( 'phone' ) );
	$consent = sanitize_key( $scalar( 'consent_privacy' ) );
	$callback_name = sanitize_text_field( $scalar( 'callback_name' ) );
	$callback_mobile = sanitize_text_field( $scalar( 'callback_mobile' ) );
	$lead_volume = sanitize_key( $scalar( 'lead_volume' ) );
	$lead_destination = sanitize_key( $scalar( 'lead_destination' ) );
	$crm_name = sanitize_text_field( $scalar( 'crm_name' ) );
	$desired_start = sanitize_key( $scalar( 'desired_start' ) );
	$analysis_question = sanitize_textarea_field( $scalar( 'analysis_question' ) );
	$page_url = trim( $scalar( 'page_url' ) );

	if ( '' === $company || mb_strlen( $company ) > 150 ) {
		return new WP_Error( 'invalid_company', 'Bitte Ihre Firma angeben.', [ 'field' => 'company' ] );
	}
	if ( ! is_email( $email ) ) {
		return new WP_Error( 'invalid_email', 'Bitte eine gültige E-Mail-Adresse angeben.', [ 'field' => 'email' ] );
	}
	if ( 'accepted' !== $consent ) {
		return new WP_Error( 'missing_consent_privacy', 'Bitte den Datenschutzhinweis bestätigen.', [ 'field' => 'consent_privacy' ] );
	}
	if ( count( $selected_sources ) < 1 || count( $selected_sources ) > count( $sources ) || array_diff( $selected_sources, $sources ) ) {
		return new WP_Error( 'invalid_request_sources', 'Bitte mindestens eine Anfragequelle auswählen.', [ 'field' => 'request_sources' ] );
	}
	if ( mb_strlen( $phone ) > 80 || mb_strlen( $crm_name ) > 100 || mb_strlen( $analysis_question ) > 500 ) {
		return new WP_Error( 'invalid_field_length', 'Bitte die Länge Ihrer Angaben prüfen.' );
	}
	if ( 'sofortkontakt' === $variant ) {
		if ( ! in_array( $lead_volume, $volumes, true ) || ! in_array( $lead_destination, $destinations, true ) || ! in_array( $desired_start, $starts, true ) ) {
			return new WP_Error( 'missing_setup_details', 'Bitte Anfragezahl, Eingang und Wunschstart auswählen.' );
		}
		if ( '' === $callback_name || '' === $callback_mobile || '' === $phone || mb_strlen( $callback_name ) > 120 || mb_strlen( $callback_mobile ) > 80 ) {
			return new WP_Error( 'missing_callback_contact', 'Bitte Rückrufperson, Mobilnummer und Kontakttelefon angeben.' );
		}
		if ( 'crm' === $lead_destination && '' === $crm_name ) {
			return new WP_Error( 'missing_crm_name', 'Bitte Ihr CRM benennen.', [ 'field' => 'crm_name' ] );
		}
		$page_url = '';
	} else {
		$page_url = esc_url_raw( $page_url );
		if ( ! $page_url || ! wp_http_validate_url( $page_url ) || ! in_array( wp_parse_url( $page_url, PHP_URL_SCHEME ), [ 'http', 'https' ], true ) ) {
			return new WP_Error( 'invalid_page_url', 'Bitte eine gültige Website-Adresse angeben.', [ 'field' => 'page_url' ] );
		}
	}

	$audit_type = 'sofortkontakt' === $variant ? 'sofortkontakt_setup' : 'anfragesystem_analyse';
	$type_options = nexus_get_audit_request_type_options();
	$referrer_url = nexus_sanitize_review_request_referrer_url( $scalar( 'referrer_url' ) );

	return [
		'intake_variant' => $variant,
		'intake_variant_label' => $type_options[ $audit_type ],
		'audit_type' => $audit_type,
		'audit_type_label' => $type_options[ $audit_type ],
		'page_url' => $page_url,
		'domain' => $page_url ? (string) wp_parse_url( $page_url, PHP_URL_HOST ) : ( nexus_is_review_request_freemail_address( $email ) ? '' : nexus_get_review_request_domain_from_email( $email ) ),
		'company' => $company,
		'focus_area' => '',
		'focus_area_label' => '',
		'current_challenge' => $analysis_question,
		'primary_goal' => '',
		'primary_goal_label' => '',
		'extra_context' => '',
		'name' => 'sofortkontakt' === $variant ? $callback_name : $company,
		'position' => '',
		'email' => $email,
		'email_freemail' => nexus_is_review_request_freemail_address( $email ),
		'phone' => $phone,
		'linkedin' => '',
		'consent_privacy' => $consent,
		'request_sources' => $selected_sources,
		'lead_volume' => 'sofortkontakt' === $variant ? $lead_volume : '',
		'lead_destination' => 'sofortkontakt' === $variant ? $lead_destination : '',
		'crm_name' => $crm_name,
		'callback_name' => 'sofortkontakt' === $variant ? $callback_name : '',
		'callback_mobile' => 'sofortkontakt' === $variant ? $callback_mobile : '',
		'desired_start' => 'sofortkontakt' === $variant ? $desired_start : '',
		'analysis_question' => 'analyse' === $variant ? $analysis_question : '',
		'ads_source' => sanitize_text_field( $scalar( 'ads_source' ) ),
		'ads_keyword' => sanitize_text_field( $scalar( 'ads_keyword' ) ),
		'landing_page_url' => nexus_sanitize_review_request_internal_url( $scalar( 'landing_page_url' ) ),
		'entry_page_url' => nexus_sanitize_review_request_internal_url( $scalar( 'entry_page_url' ) ),
		'previous_internal_url' => nexus_sanitize_review_request_internal_url( $scalar( 'previous_internal_url' ) ),
		'referrer_url' => $referrer_url,
		'referrer_host' => $referrer_url ? sanitize_text_field( strtolower( (string) wp_parse_url( $referrer_url, PHP_URL_HOST ) ) ) : '',
	];
}

function nexus_validate_review_request_payload( $payload ) {
	$intake_variant = isset( $payload['intake_variant'] ) ? sanitize_key( (string) $payload['intake_variant'] ) : '';
	if ( in_array( $intake_variant, [ 'analyse', 'sofortkontakt' ], true ) ) {
		return nexus_validate_energy_order_request_payload( $payload, $intake_variant );
	}

	if ( nexus_is_growth_audit_simple_intake_variant( $intake_variant ) ) {
		return nexus_validate_growth_audit_simple_review_request_payload( $payload );
	}

	if ( 'energy_systems' === $intake_variant ) {
		return nexus_validate_energy_review_request_payload( $payload );
	}

	$type_options      = nexus_get_audit_request_type_options();
	$focus_area_map    = nexus_get_review_focus_area_options();
	$primary_goal_map  = nexus_get_review_primary_goal_options();
	$audit_type        = isset( $payload['audit_type'] ) ? sanitize_key( (string) $payload['audit_type'] ) : 'growth_audit';
	$page_url          = isset( $payload['page_url'] ) ? trim( (string) $payload['page_url'] ) : '';
	$company           = isset( $payload['company'] ) ? sanitize_text_field( (string) $payload['company'] ) : '';
	$focus_area        = isset( $payload['focus_area'] ) ? sanitize_key( (string) $payload['focus_area'] ) : '';
	$current_challenge = isset( $payload['current_challenge'] ) ? sanitize_textarea_field( (string) $payload['current_challenge'] ) : '';
	$primary_goal      = isset( $payload['primary_goal'] ) ? sanitize_key( (string) $payload['primary_goal'] ) : '';
	$extra_context     = isset( $payload['extra_context'] ) ? sanitize_textarea_field( (string) $payload['extra_context'] ) : '';
	$name              = isset( $payload['name'] ) ? sanitize_text_field( (string) $payload['name'] ) : '';
	$email             = isset( $payload['email'] ) ? sanitize_email( (string) $payload['email'] ) : '';
	$linkedin          = isset( $payload['linkedin'] ) ? trim( (string) $payload['linkedin'] ) : '';
	$consent_privacy   = isset( $payload['consent_privacy'] ) ? sanitize_key( (string) $payload['consent_privacy'] ) : '';

	if ( empty( $page_url ) ) {
		return new WP_Error( 'missing_page_url', 'Bitte die URL der Seite angeben.' );
	}

	$page_url = esc_url_raw( $page_url );
	if ( ! $page_url || ! wp_http_validate_url( $page_url ) ) {
		return new WP_Error( 'invalid_page_url', 'Bitte eine gültige URL angeben, z. B. https://example.de.' );
	}

	$scheme = wp_parse_url( $page_url, PHP_URL_SCHEME );
	if ( ! in_array( $scheme, [ 'http', 'https' ], true ) ) {
		return new WP_Error( 'invalid_scheme', 'Nur http- oder https-URLs sind erlaubt.' );
	}

	if ( empty( $focus_area ) || ! isset( $focus_area_map[ $focus_area ] ) ) {
		return new WP_Error( 'missing_focus_area', 'Bitte den Bereich mit dem größten Klärungsbedarf auswählen.' );
	}

	if ( empty( $primary_goal ) || ! isset( $primary_goal_map[ $primary_goal ] ) ) {
		return new WP_Error( 'missing_primary_goal', 'Bitte das wichtigste Ziel für diese Seite auswählen.' );
	}

	if ( empty( $name ) ) {
		return new WP_Error( 'missing_name', 'Bitte Ihren Namen angeben.' );
	}

	if ( empty( $email ) || ! is_email( $email ) ) {
		return new WP_Error( 'invalid_email', 'Bitte eine gültige geschäftliche E-Mail-Adresse angeben.' );
	}

	if ( 'accepted' !== $consent_privacy ) {
		return new WP_Error( 'missing_consent_privacy', 'Bitte bestätigen Sie den Datenschutzhinweis, damit ich Ihre Anfrage bearbeiten darf.' );
	}

	if ( '' !== $linkedin ) {
		$linkedin = esc_url_raw( $linkedin );

		if ( ! $linkedin || ! wp_http_validate_url( $linkedin ) ) {
			return new WP_Error( 'invalid_linkedin', 'Bitte eine gültige LinkedIn-URL angeben oder das Feld leer lassen.' );
		}

		$linkedin_scheme = wp_parse_url( $linkedin, PHP_URL_SCHEME );
		if ( ! in_array( $linkedin_scheme, [ 'http', 'https' ], true ) ) {
			return new WP_Error( 'invalid_linkedin_scheme', 'Bitte eine gültige LinkedIn-URL mit http oder https angeben.' );
		}
	}

	if ( empty( $audit_type ) || ! isset( $type_options[ $audit_type ] ) ) {
		$audit_type = 'growth_audit';
	}

	$ads_source            = isset( $payload['ads_source'] ) ? sanitize_text_field( (string) $payload['ads_source'] ) : '';
	$ads_keyword           = isset( $payload['ads_keyword'] ) ? sanitize_text_field( (string) $payload['ads_keyword'] ) : '';
	$landing_page_url      = nexus_sanitize_review_request_internal_url( $payload['landing_page_url'] ?? '' );
	$entry_page_url        = nexus_sanitize_review_request_internal_url( $payload['entry_page_url'] ?? '' );
	$previous_internal_url = nexus_sanitize_review_request_internal_url( $payload['previous_internal_url'] ?? '' );
	$referrer_url          = nexus_sanitize_review_request_referrer_url( $payload['referrer_url'] ?? '' );
	$referrer_host         = $referrer_url ? sanitize_text_field( strtolower( (string) wp_parse_url( $referrer_url, PHP_URL_HOST ) ) ) : '';

	return [
		'intake_variant'       => '',
		'intake_variant_label' => '',
		'audit_type'        => $audit_type,
		'audit_type_label'  => $type_options[ $audit_type ],
		'page_url'          => $page_url,
		'domain'            => (string) wp_parse_url( $page_url, PHP_URL_HOST ),
		'company'           => $company,
		'focus_area'        => $focus_area,
		'focus_area_label'  => $focus_area_map[ $focus_area ],
		'current_challenge' => $current_challenge,
		'primary_goal'      => $primary_goal,
		'primary_goal_label' => $primary_goal_map[ $primary_goal ],
		'extra_context'     => $extra_context,
		'name'              => $name,
		'email'             => $email,
		'phone'             => '',
		'linkedin'          => $linkedin,
		'consent_privacy'   => $consent_privacy,
		'ads_source'        => $ads_source,
		'ads_keyword'       => $ads_keyword,
		'landing_page_url'  => $landing_page_url,
		'entry_page_url'    => $entry_page_url,
		'previous_internal_url' => $previous_internal_url,
		'referrer_url'      => $referrer_url,
		'referrer_host'     => $referrer_host,
	];
}

/**
 * Validate and sanitize the simplified marketcheck landing page payload.
 *
 * @param array $payload Raw request payload.
 * @return array|WP_Error
 */
function nexus_validate_growth_audit_simple_review_request_payload( $payload ) {
	$type_options        = nexus_get_audit_request_type_options();
	$audit_type          = isset( $payload['audit_type'] ) ? sanitize_key( (string) $payload['audit_type'] ) : 'growth_audit';
	$page_url            = isset( $payload['page_url'] ) ? trim( (string) $payload['page_url'] ) : '';
	$current_challenge   = isset( $payload['current_challenge'] ) ? sanitize_textarea_field( (string) $payload['current_challenge'] ) : '';
	$name                = isset( $payload['name'] ) ? sanitize_text_field( (string) $payload['name'] ) : '';
	$email               = isset( $payload['email'] ) ? sanitize_email( (string) $payload['email'] ) : '';
	$consent_privacy     = isset( $payload['consent_privacy'] ) ? sanitize_key( (string) $payload['consent_privacy'] ) : '';

	if ( empty( $page_url ) ) {
		return new WP_Error( 'missing_page_url', 'Bitte die URL der Seite angeben.' );
	}

	$page_url = esc_url_raw( $page_url );
	if ( ! $page_url || ! wp_http_validate_url( $page_url ) ) {
		return new WP_Error( 'invalid_page_url', 'Bitte eine gültige URL angeben, z. B. https://example.de.' );
	}

	$scheme = wp_parse_url( $page_url, PHP_URL_SCHEME );
	if ( ! in_array( $scheme, [ 'http', 'https' ], true ) ) {
		return new WP_Error( 'invalid_scheme', 'Nur http- oder https-URLs sind erlaubt.' );
	}

	if ( empty( $name ) ) {
		return new WP_Error( 'missing_name', 'Bitte Ihren Namen angeben.' );
	}

	if ( empty( $email ) || ! is_email( $email ) ) {
		return new WP_Error( 'invalid_email', 'Bitte eine gültige geschäftliche E-Mail-Adresse angeben.' );
	}

	if ( 'accepted' !== $consent_privacy ) {
		return new WP_Error( 'missing_consent_privacy', 'Bitte bestätigen Sie den Datenschutzhinweis, damit ich Ihre Anfrage bearbeiten darf.' );
	}

	if ( empty( $audit_type ) || ! isset( $type_options[ $audit_type ] ) ) {
		$audit_type = 'growth_audit';
	}

	$ads_source            = isset( $payload['ads_source'] ) ? sanitize_text_field( (string) $payload['ads_source'] ) : '';
	$ads_keyword           = isset( $payload['ads_keyword'] ) ? sanitize_text_field( (string) $payload['ads_keyword'] ) : '';
	$landing_page_url      = nexus_sanitize_review_request_internal_url( $payload['landing_page_url'] ?? '' );
	$entry_page_url        = nexus_sanitize_review_request_internal_url( $payload['entry_page_url'] ?? '' );
	$previous_internal_url = nexus_sanitize_review_request_internal_url( $payload['previous_internal_url'] ?? '' );
	$referrer_url          = nexus_sanitize_review_request_referrer_url( $payload['referrer_url'] ?? '' );
	$referrer_host         = $referrer_url ? sanitize_text_field( strtolower( (string) wp_parse_url( $referrer_url, PHP_URL_HOST ) ) ) : '';

	return [
		'intake_variant'         => 'growth_audit_simple',
		'intake_variant_label'   => nexus_get_growth_audit_simple_intake_variant_label(),
		'audit_type'             => $audit_type,
		'audit_type_label'       => $type_options[ $audit_type ],
		'page_url'               => $page_url,
		'domain'                 => (string) wp_parse_url( $page_url, PHP_URL_HOST ),
		'company'                => '',
		'focus_area'             => '',
		'focus_area_label'       => '',
		'current_challenge'      => $current_challenge,
		'primary_goal'           => '',
		'primary_goal_label'     => '',
		'extra_context'          => '',
		'name'                   => $name,
		'email'                  => $email,
		'phone'                  => '',
		'linkedin'               => '',
		'consent_privacy'        => $consent_privacy,
		'ads_source'             => $ads_source,
		'ads_keyword'            => $ads_keyword,
		'landing_page_url'       => $landing_page_url,
		'entry_page_url'         => $entry_page_url,
		'previous_internal_url'  => $previous_internal_url,
		'referrer_url'           => $referrer_url,
		'referrer_host'          => $referrer_host,
	];
}

/**
 * Validate and sanitize the energy-systems landing page payload.
 *
 * @param array $payload Raw request payload.
 * @return array|WP_Error
 */
function nexus_validate_energy_review_request_payload( $payload ) {
	$type_options          = nexus_get_audit_request_type_options();
	$field_options         = nexus_get_energy_intake_field_options();
	$audit_type            = isset( $payload['audit_type'] ) ? sanitize_key( (string) $payload['audit_type'] ) : 'growth_audit';
	$is_b2b_system_intake  = 'b2b_system_intake' === $audit_type;
	$postal_code           = isset( $payload['postal_code'] ) ? sanitize_text_field( trim( (string) $payload['postal_code'] ) ) : '';
	$lead_volume           = isset( $payload['lead_volume'] ) ? sanitize_key( (string) $payload['lead_volume'] ) : '';
	$cpl_range             = isset( $payload['cpl_range'] ) ? sanitize_key( (string) $payload['cpl_range'] ) : '';
	$primary_bottleneck    = isset( $payload['primary_bottleneck'] ) ? sanitize_key( (string) $payload['primary_bottleneck'] ) : '';
	$sales_team_size       = isset( $payload['sales_team_size'] ) ? sanitize_key( (string) $payload['sales_team_size'] ) : '';
	$portal_margin_loss    = isset( $payload['portal_margin_loss'] ) ? sanitize_key( (string) $payload['portal_margin_loss'] ) : '';
	$solution_focus        = isset( $payload['solution_focus'] ) ? sanitize_key( (string) $payload['solution_focus'] ) : '';
	$business_fit          = isset( $payload['business_fit'] ) ? sanitize_key( (string) $payload['business_fit'] ) : '';
	$sales_audience        = isset( $payload['sales_audience'] ) ? sanitize_key( (string) $payload['sales_audience'] ) : '';
	$region_scope          = isset( $payload['region_scope'] ) ? sanitize_key( (string) $payload['region_scope'] ) : '';
	$primary_challenge     = isset( $payload['primary_challenge'] ) ? sanitize_key( (string) $payload['primary_challenge'] ) : '';
	$measurement_state     = isset( $payload['measurement_state'] ) ? sanitize_key( (string) $payload['measurement_state'] ) : '';
	$acquisition_mix       = isset( $payload['acquisition_mix'] ) ? sanitize_key( (string) $payload['acquisition_mix'] ) : '';
	$site_state            = isset( $payload['site_state'] ) ? sanitize_key( (string) $payload['site_state'] ) : '';
	$improvement_goal      = isset( $payload['improvement_goal'] ) ? sanitize_key( (string) $payload['improvement_goal'] ) : '';
	$project_timing        = isset( $payload['project_timing'] ) ? sanitize_key( (string) $payload['project_timing'] ) : '';
	$page_url              = isset( $payload['page_url'] ) ? trim( (string) $payload['page_url'] ) : '';
	$current_challenge     = isset( $payload['current_challenge'] ) ? sanitize_textarea_field( (string) $payload['current_challenge'] ) : '';
	$company               = isset( $payload['company'] ) ? sanitize_text_field( (string) $payload['company'] ) : '';
	$name                  = isset( $payload['name'] ) ? sanitize_text_field( (string) $payload['name'] ) : '';
	$position              = isset( $payload['position'] ) ? sanitize_text_field( (string) $payload['position'] ) : '';
	$email                 = isset( $payload['email'] ) ? sanitize_email( (string) $payload['email'] ) : '';
	$phone                 = isset( $payload['phone'] ) ? sanitize_text_field( (string) $payload['phone'] ) : '';
	$consent_privacy       = isset( $payload['consent_privacy'] ) ? sanitize_key( (string) $payload['consent_privacy'] ) : '';
	$has_current_qualification_fields = $is_b2b_system_intake && (
		array_key_exists( 'solution_focus', $payload )
		|| array_key_exists( 'business_fit', $payload )
		|| array_key_exists( 'project_timing', $payload )
	);
	$sales_team_options = [];
	foreach ( $field_options['sales_team_size'] as $option_key => $option ) {
		$sales_team_options[ $option_key ] = (string) $option['label'];
	}
	$portal_margin_loss_options = [
		'low'    => 'Kaum spürbar',
		'medium' => 'Spürbarer Margendruck im Vertrieb',
		'high'   => 'Massive Frustration und verbranntes Budget',
	];

	if ( '' === $postal_code || ! preg_match( '/^[0-9]{4,5}$/', $postal_code ) ) {
		return new WP_Error( 'invalid_postal_code', 'Bitte eine gültige vier- bis fünfstellige Firmen-Postleitzahl angeben.' );
	}

	if ( (int) $postal_code < 1000 || (int) $postal_code > 99999 ) {
		return new WP_Error( 'invalid_postal_code_range', 'Bitte eine Firmen-Postleitzahl im gültigen Bereich angeben.' );
	}

	if ( $is_b2b_system_intake ) {
		if ( empty( $sales_team_size ) || ! isset( $sales_team_options[ $sales_team_size ] ) ) {
			return new WP_Error( 'missing_sales_team_size', 'Bitte die Größe Ihres Vertriebsteams auswählen.' );
		}

		if ( $has_current_qualification_fields ) {
			if ( empty( $solution_focus ) || ! isset( $field_options['solution_focus'][ $solution_focus ] ) ) {
				return new WP_Error( 'missing_solution_focus', 'Bitte den Schwerpunkt Ihres Angebots auswählen.' );
			}

			if ( empty( $business_fit ) || ! isset( $field_options['business_fit'][ $business_fit ] ) ) {
				return new WP_Error( 'missing_business_fit', 'Bitte den wirtschaftlichen Fit Ihres Geschäftsmodells auswählen.' );
			}

			if ( empty( $project_timing ) || ! isset( $field_options['project_timing'][ $project_timing ] ) ) {
				return new WP_Error( 'missing_project_timing', 'Bitte den geplanten Projektzeitraum auswählen.' );
			}
		} elseif ( empty( $portal_margin_loss ) || ! isset( $portal_margin_loss_options[ $portal_margin_loss ] ) ) {
			// Compatibility path for the previous two-question marketcheck.
			return new WP_Error( 'missing_portal_margin_loss', 'Bitte den Margenverlust durch Portal-Leads einordnen.' );
		}

		if ( empty( $position ) ) {
			return new WP_Error( 'missing_position', 'Bitte Ihre Position im Unternehmen angeben.' );
		}

		// The previous UI submitted estimates derived from team size and perceived
		// portal pressure. Accept those payloads, but do not persist proxy values as
		// if the business had supplied real volume, CPL or bottleneck data.
		$lead_volume        = '';
		$cpl_range          = '';
		$primary_bottleneck = '';
	} else {
		if ( empty( $lead_volume ) || ! isset( $field_options['lead_volume'][ $lead_volume ] ) ) {
			return new WP_Error( 'missing_lead_volume', 'Bitte das aktuelle Lead-Volumen auswählen.' );
		}

		if ( empty( $cpl_range ) || ! isset( $field_options['cpl_range'][ $cpl_range ] ) ) {
			return new WP_Error( 'missing_cpl_range', 'Bitte den aktuellen CPL-Bereich auswählen.' );
		}

		if ( empty( $primary_bottleneck ) || ! isset( $field_options['primary_bottleneck'][ $primary_bottleneck ] ) ) {
			return new WP_Error( 'missing_primary_bottleneck', 'Bitte den größten aktuellen Engpass auswählen.' );
		}
	}

	if ( '' !== $solution_focus && ! isset( $field_options['solution_focus'][ $solution_focus ] ) ) {
		$solution_focus = '';
	}

	if ( '' !== $business_fit && ! isset( $field_options['business_fit'][ $business_fit ] ) ) {
		$business_fit = '';
	}

	if ( '' !== $sales_audience && ! isset( $field_options['sales_audience'][ $sales_audience ] ) ) {
		$sales_audience = '';
	}

	if ( '' !== $region_scope && ! isset( $field_options['region_scope'][ $region_scope ] ) ) {
		$region_scope = '';
	}

	if ( '' !== $primary_challenge && ! isset( $field_options['primary_challenge'][ $primary_challenge ] ) ) {
		$primary_challenge = '';
	}

	if ( '' !== $measurement_state && ! isset( $field_options['measurement_state'][ $measurement_state ] ) ) {
		$measurement_state = '';
	}

	if ( '' !== $acquisition_mix && ! isset( $field_options['acquisition_mix'][ $acquisition_mix ] ) ) {
		$acquisition_mix = '';
	}

	if ( '' !== $site_state && ! isset( $field_options['site_state'][ $site_state ] ) ) {
		$site_state = '';
	}

	if ( '' !== $improvement_goal && ! isset( $field_options['improvement_goal'][ $improvement_goal ] ) ) {
		$improvement_goal = '';
	}

	if ( '' !== $project_timing && ! isset( $field_options['project_timing'][ $project_timing ] ) ) {
		$project_timing = '';
	}

	if ( '' !== $page_url ) {
		$page_url = esc_url_raw( $page_url );
		if ( ! $page_url || ! wp_http_validate_url( $page_url ) ) {
			return new WP_Error( 'invalid_page_url', 'Bitte eine gültige Website- oder Landingpage-URL angeben oder das Feld leer lassen.' );
		}

		$scheme = wp_parse_url( $page_url, PHP_URL_SCHEME );
		if ( ! in_array( $scheme, [ 'http', 'https' ], true ) ) {
			return new WP_Error( 'invalid_scheme', 'Nur http- oder https-URLs sind erlaubt.' );
		}
	}

	if ( empty( $name ) ) {
		return new WP_Error( 'missing_name', 'Bitte Ihren Namen angeben.' );
	}

	if ( empty( $company ) ) {
		return new WP_Error( 'missing_company', 'Bitte Ihr Unternehmen angeben.' );
	}

	if ( empty( $email ) || ! is_email( $email ) ) {
		return new WP_Error( 'invalid_email', 'Bitte eine gültige E-Mail-Adresse angeben.' );
	}

	if ( 'accepted' !== $consent_privacy ) {
		return new WP_Error( 'missing_consent_privacy', 'Bitte bestätigen Sie den Datenschutzhinweis, damit ich Ihre Anfrage bearbeiten darf.' );
	}

	if ( empty( $audit_type ) || ! isset( $type_options[ $audit_type ] ) ) {
		$audit_type = 'growth_audit';
	}

	$ads_source            = isset( $payload['ads_source'] ) ? sanitize_text_field( (string) $payload['ads_source'] ) : '';
	$ads_keyword           = isset( $payload['ads_keyword'] ) ? sanitize_text_field( (string) $payload['ads_keyword'] ) : '';
	$landing_page_url      = nexus_sanitize_review_request_internal_url( $payload['landing_page_url'] ?? '' );
	$entry_page_url        = nexus_sanitize_review_request_internal_url( $payload['entry_page_url'] ?? '' );
	$previous_internal_url = nexus_sanitize_review_request_internal_url( $payload['previous_internal_url'] ?? '' );
	$referrer_url          = nexus_sanitize_review_request_referrer_url( $payload['referrer_url'] ?? '' );
	$email_domain      = nexus_get_review_request_domain_from_email( $email );
	$email_is_freemail = nexus_is_review_request_freemail_address( $email );

	if ( $is_b2b_system_intake ) {
		$resolved_domain = $email_domain && ! $email_is_freemail
			? $email_domain
			: '';
	} else {
		$resolved_domain = $page_url
			? (string) wp_parse_url( $page_url, PHP_URL_HOST )
			: $email_domain;
	}

	$lookup_label = static function( $group, $key ) use ( $field_options ) {
		if ( '' === $key || ! isset( $field_options[ $group ][ $key ]['label'] ) ) {
			return '';
		}

		return (string) $field_options[ $group ][ $key ]['label'];
	};

	return [
		'intake_variant'               => 'energy_systems',
		'intake_variant_label'         => nexus_get_energy_intake_variant_label(),
		'audit_type'                  => $audit_type,
		'audit_type_label'            => $type_options[ $audit_type ],
		'page_url'                    => $page_url,
		'domain'                      => $resolved_domain,
		'company'                     => $company,
		'focus_area'                  => $primary_bottleneck,
		'focus_area_label'            => $lookup_label( 'primary_bottleneck', $primary_bottleneck ),
		'current_challenge'           => $current_challenge,
		'primary_goal'                => $improvement_goal,
		'primary_goal_label'          => $lookup_label( 'improvement_goal', $improvement_goal ),
		'extra_context'               => '',
		'name'                        => $name,
		'position'                    => $position,
		'email'                       => $email,
		'email_freemail'              => $email_is_freemail,
		'phone'                       => $phone,
		'linkedin'                    => '',
		'consent_privacy'             => $consent_privacy,
		'ads_source'                  => $ads_source,
		'ads_keyword'                 => $ads_keyword,
		'landing_page_url'            => $landing_page_url,
		'entry_page_url'              => $entry_page_url,
		'previous_internal_url'       => $previous_internal_url,
		'referrer_url'                => $referrer_url,
		'referrer_host'               => $referrer_url ? sanitize_text_field( strtolower( (string) wp_parse_url( $referrer_url, PHP_URL_HOST ) ) ) : '',
		'postal_code'                 => $postal_code,
		'sales_team_size'             => $sales_team_size,
		'sales_team_size_label'       => $sales_team_options[ $sales_team_size ] ?? '',
		'portal_margin_loss'          => $portal_margin_loss,
		'portal_margin_loss_label'    => $portal_margin_loss_options[ $portal_margin_loss ] ?? '',
		'lead_volume'                 => $lead_volume,
		'lead_volume_label'           => $lookup_label( 'lead_volume', $lead_volume ),
		'cpl_range'                   => $cpl_range,
		'cpl_range_label'             => $lookup_label( 'cpl_range', $cpl_range ),
		'estimates_are_derived'       => false,
		'primary_bottleneck'          => $primary_bottleneck,
		'primary_bottleneck_label'    => $lookup_label( 'primary_bottleneck', $primary_bottleneck ),
		'solution_focus'              => $solution_focus,
		'solution_focus_label'        => $lookup_label( 'solution_focus', $solution_focus ),
		'business_fit'                => $business_fit,
		'business_fit_label'          => $lookup_label( 'business_fit', $business_fit ),
		'sales_audience'              => $sales_audience,
		'sales_audience_label'        => $lookup_label( 'sales_audience', $sales_audience ),
		'region_scope'                => $region_scope,
		'region_scope_label'          => $lookup_label( 'region_scope', $region_scope ),
		'primary_challenge'           => $primary_challenge,
		'primary_challenge_label'     => $lookup_label( 'primary_challenge', $primary_challenge ),
		'measurement_state'           => $measurement_state,
		'measurement_state_label'     => $lookup_label( 'measurement_state', $measurement_state ),
		'acquisition_mix'             => $acquisition_mix,
		'acquisition_mix_label'       => $lookup_label( 'acquisition_mix', $acquisition_mix ),
		'site_state'                  => $site_state,
		'site_state_label'            => $lookup_label( 'site_state', $site_state ),
		'improvement_goal'            => $improvement_goal,
		'improvement_goal_label'      => $lookup_label( 'improvement_goal', $improvement_goal ),
		'project_timing'              => $project_timing,
		'project_timing_label'        => $lookup_label( 'project_timing', $project_timing ),
	];
}
