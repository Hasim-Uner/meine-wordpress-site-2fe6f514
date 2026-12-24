<?php
/**
 * Contact page: REST endpoint and validation.
 *
 * Route, Verarbeitung, Prüfung, Umfang und Rate-Limit. Geladen von contact-page.php.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Validate and normalize an optional URL field.
 *
 * @param string $value         Raw user value.
 * @param string $error_code    Error code.
 * @param string $error_message Error message.
 * @return string|WP_Error
 */
function nexus_validate_contact_optional_url( $value, $error_code, $error_message ) {
	$value = trim( (string) $value );

	if ( '' === $value ) {
		return '';
	}

	if ( ! preg_match( '#^https?://#i', $value ) ) {
		$value = 'https://' . ltrim( $value, '/' );
	}

	$normalized = esc_url_raw( $value );

	if ( '' === $normalized || ! wp_http_validate_url( $normalized ) ) {
		return new WP_Error( $error_code, $error_message );
	}

	return $normalized;
}

/**
 * Register the public REST route for the lean contact form.
 *
 * @return void
 */
function nexus_register_contact_rest_routes() {
	register_rest_route(
		'nexus/v1',
		'/contact-request',
		[
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'nexus_handle_contact_request_submission',
			'permission_callback' => '__return_true',
		]
	);
}
add_action( 'rest_api_init', 'nexus_register_contact_rest_routes' );

/**
 * Handle public contact form submissions.
 *
 * @param WP_REST_Request $request REST request.
 * @return WP_REST_Response
 */
function nexus_handle_contact_request_submission( WP_REST_Request $request ) {
	$payload = $request->get_json_params();
	if ( ! is_array( $payload ) || empty( $payload ) ) {
		$payload = $request->get_body_params();
	}

	// Testanfrage des Anfrage-Monitors (inc/anfrage-monitor.php): gleicher Weg,
	// aber ohne Spam-Guard und Rate-Limit, damit der taegliche Lauf nie
	// selbst ausgesperrt wird. Der Honeypot bleibt aktiv.
	$monitor_run = function_exists( 'hu_monitor_request_run_id' ) ? hu_monitor_request_run_id( $payload ) : '';

	$honeypot = isset( $payload['company_website'] ) ? trim( (string) $payload['company_website'] ) : '';
	if ( '' !== $honeypot || ( '' === $monitor_run && function_exists( 'nexus_intake_is_spam' ) && nexus_intake_is_spam( $payload, 'contact' ) ) ) {
		return new WP_REST_Response(
			[
				'ok'      => true,
				'message' => 'Nachricht eingegangen.',
			],
			200
		);
	}

	$rate_limit_error = '' === $monitor_run ? nexus_validate_contact_request_rate_limit() : true;
	if ( is_wp_error( $rate_limit_error ) ) {
		return new WP_REST_Response(
			[
				'ok'    => false,
				'error' => $rate_limit_error->get_error_message(),
			],
			429
		);
	}

	$validated = nexus_validate_contact_request_payload( $payload );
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

	if ( '' !== $monitor_run ) {
		$validated['monitor_run_id'] = $monitor_run;
		hu_monitor_current_run( $monitor_run );
	}

	$contact_id = function_exists( 'nexus_sync_contact_request_to_crm' )
		? nexus_sync_contact_request_to_crm( $validated )
		: 0;
	$contact_id = is_wp_error( $contact_id ) ? 0 : (int) $contact_id;

	if ( $contact_id > 0 && function_exists( 'nexus_record_inbound_inquiry_activity' ) ) {
		nexus_record_inbound_inquiry_activity(
			$contact_id,
			$validated['request_type_label'] . ' · ' . $validated['focus_label'],
			nexus_get_contact_request_activity_summary( $validated ),
			'contact_request'
		);
	}

	// Die Anfrage gilt als angekommen, sobald CRM oder interne Mail sie haben.
	// Scheitert beides, bekommt die Person einen Fehler statt eines falschen Danke.
	$notified = nexus_send_contact_request_admin_notification( $validated, $contact_id );

	if ( 0 === $contact_id && ! $notified ) {
		error_log( '[Nexus Lead] Kontaktanfrage weder im CRM gespeichert noch zugestellt.' );

		return new WP_REST_Response(
			[
				'ok'    => false,
				'error' => 'Die Anfrage konnte gerade nicht übermittelt werden. Bitte versuchen Sie es erneut oder schreiben Sie direkt per E-Mail.',
			],
			500
		);
	}

	if ( 0 === $contact_id ) {
		error_log( '[Nexus Lead] Kontaktanfrage nicht im CRM gespeichert; interne Mail zugestellt.' );
	}

	if ( ! $notified && function_exists( 'nexus_record_lead_notification_failure' ) ) {
		nexus_record_lead_notification_failure( $contact_id, 'contact_request' );
	}

	$event_recorded = function_exists( 'hu_record_inquiry_event' )
		? hu_record_inquiry_event( hu_inquiry_event_form_for_contact( $validated, $payload ), $payload )
		: false;

	$confirmation_sent = nexus_send_contact_request_confirmation( $validated );
	if ( ! $confirmation_sent && function_exists( 'nexus_record_lead_notification_failure' ) ) {
		nexus_record_lead_notification_failure( $contact_id, 'contact_request', 'confirmation' );
	}

	$monitor = null;
	if ( '' !== $monitor_run ) {
		$monitor = [
			'runId'            => $monitor_run,
			'contactStored'    => $contact_id > 0,
			'notified'         => (bool) $notified,
			'eventRecorded'    => (bool) $event_recorded,
			'confirmationSent' => (bool) $confirmation_sent,
		];
		hu_monitor_record_intake( $monitor_run, $monitor );
		hu_monitor_current_run( '' );
	}

	return new WP_REST_Response(
		array_filter( [
			'monitor' => $monitor,
			'ok'      => true,
			'contactId' => $contact_id,
			'confirmationSent' => $confirmation_sent,
			// Konkrete Frist fuer die Danke-Ansicht, aus derselben Stundenzahl
			// wie hu_response_promise(). Steht nur in der Antwort, nie im
			// zwischengespeicherten Markup.
			'replyBy' => function_exists( 'nexus_compute_intake_response_deadline' ) ? nexus_compute_intake_response_deadline()['human'] : null,
			'message' => sprintf(
				$confirmation_sent
					? 'Danke. Ihre %1$s ist eingegangen. Sie erhalten %2$s meine persönliche Antwort.'
					: 'Danke. Ihre %1$s ist eingegangen. Die Bestätigungs-E-Mail konnte gerade nicht gesendet werden. Ich melde mich %2$s persönlich zurück.',
				nexus_get_contact_request_response_label( $validated['request_type'] ),
				hu_response_promise( 'window' )
			),
		], static function ( $value ) {
			return null !== $value;
		} ),
		201
	);
}

/** Normalize energy products and calculate exclusively from canonical prices. */
function nexus_get_energy_request_scope( $payload ) {
	if ( 'energy' !== ( $payload['focus'] ?? '' ) || 'project' !== ( $payload['request_type'] ?? '' ) || ! isset( $payload['products'] ) ) {
		return [];
	}
	if ( ! is_string( $payload['products'] ) || strlen( $payload['products'] ) > 100 ) {
		return new WP_Error( 'invalid_energy_scope', 'Bitte gültige Produkte für das Anfragesystem wählen.' );
	}
	$labels = [ 'photovoltaik' => 'Photovoltaik', 'waermepumpe' => 'Wärmepumpe', 'speicher' => 'Speicher' ];
	$products = array_unique( explode( ',', $payload['products'] ) );
	if ( empty( $products ) || array_diff( $products, array_keys( $labels ) ) ) {
		return new WP_Error( 'invalid_energy_scope', 'Bitte gültige Produkte für das Anfragesystem wählen.' );
	}
	// Stable canonical ordering also removes duplicate price contributions.
	$products = array_keys( array_intersect_key( $labels, array_flip( $products ) ) );
	$pricing = hu_pricing_canon();
	return [
		'products' => implode( ',', $products ),
		'energy_products_label' => implode( ' + ', array_intersect_key( $labels, array_flip( $products ) ) ),
		'energy_price' => (int) $pricing['foundation_price_standard'] + ( count( $products ) - 1 ) * (int) $pricing['foundation_extra_product_price'],
	];
}

/** Human-readable normalized energy scope, shared by the form, CRM and mails. */
function nexus_get_energy_scope_summary( $payload ) {
	if ( empty( $payload['energy_products_label'] ) || ! isset( $payload['energy_price'] ) ) {
		return '';
	}
	$pricing = hu_pricing_canon();
	return sprintf( 'Anfragesystem: %s · %s netto einmalig · zzgl. rund %s/Mon. Hosting, Werbebudget und ggf. separat vereinbarter Betreuung. Anfrage, keine Beauftragung.', $payload['energy_products_label'], hu_format_eur( $payload['energy_price'] ), hu_format_eur( $pricing['foundation_hosting_monthly'] ) );
}

/** Validate the product configuration independently of URL or browser prices. */
function nexus_get_website_request_scope( $payload ) {
	if ( 'website' !== ( $payload['focus'] ?? '' ) || 'project' !== ( $payload['request_type'] ?? '' ) || ! isset( $payload['seiten'] ) ) {
		return [];
	}

	$pages = $payload['seiten'];
	$kind = $payload['art'] ?? 'neubau';
	$options = [];
	foreach ( [ 'tracking', 'texte', 'screendesign', 'crm', 'dashboard' ] as $key ) {
		$value = $payload[ $key ] ?? '0';
		if ( ! in_array( $value, [ '0', '1', 0, 1, false, true ], true ) ) {
			return new WP_Error( 'invalid_website_scope', 'Bitte gültige Website-Optionen wählen.' );
		}
		$options[ $key ] = (bool) $value ? 1 : 0;
	}
	if ( ! is_scalar( $pages ) || ! preg_match( '/^[1-9][0-9]*$/D', (string) $pages ) || (int) $pages > HU_WEBSITE_CALCULATOR_MAX ) {
		return new WP_Error( 'invalid_website_scope', 'Bitte zwischen einer und zehn Seiten wählen.' );
	}
	if ( ! in_array( $kind, [ 'neubau', 'relaunch' ], true ) ) {
		return new WP_Error( 'invalid_website_scope', 'Bitte einen gültigen Website-Umfang wählen.' );
	}

	$type_map = [ 'kurz' => 'utility_pages', 'standard' => 'standard_pages', 'leistung' => 'sales_pages' ];
	$has_typed_pages = false;
	$typed_total = 0;
	foreach ( $type_map as $request_key => $option_key ) {
		if ( array_key_exists( $request_key, $payload ) ) {
			$has_typed_pages = true;
			$value = $payload[ $request_key ];
			if ( ! is_scalar( $value ) || ! preg_match( '/^[0-9]+$/D', (string) $value ) ) {
				return new WP_Error( 'invalid_website_scope', 'Bitte gültige Seitentypen wählen.' );
			}
			$options[ $option_key ] = (int) $value;
			$typed_total += (int) $value;
		} else {
			$options[ $option_key ] = 0;
		}
	}
	if ( $has_typed_pages ) {
		if ( 1 + $typed_total !== (int) $pages ) {
			return new WP_Error( 'invalid_website_scope', 'Seitentypen und Seitenzahl passen nicht zusammen.' );
		}
	} else {
		// Alte Links bleiben gültig: zusätzliche Seiten werden als Standardseiten interpretiert.
		$options['standard_pages'] = (int) $pages - 1;
	}

	$design = $payload['design'] ?? ( $options['screendesign'] ? 'neu' : 'basis' );
	if ( ! in_array( $design, [ 'basis', 'vorhanden', 'neu' ], true ) || ( isset( $payload['design'] ) && $options['screendesign'] && 'neu' !== $design ) ) {
		return new WP_Error( 'invalid_website_scope', 'Bitte einen gültigen Design-Umfang wählen.' );
	}
	$layouts = $payload['design_layouts'] ?? 1;
	if ( ! is_scalar( $layouts ) || ! preg_match( '/^[1-9][0-9]*$/D', (string) $layouts ) || (int) $layouts > (int) $pages ) {
		return new WP_Error( 'invalid_website_scope', 'Bitte eine gültige Zahl unterschiedlicher Layouts wählen.' );
	}
	$options['screendesign'] = 'neu' === $design ? 1 : 0;
	$options['design'] = $design;
	$options['design_layouts'] = 'neu' === $design ? (int) $layouts : 0;

	$quote = hu_website_quote( (int) $pages, $kind, (bool) $options['tracking'], $options );
	return $options + [
		'seiten' => $quote['pages'],
		'kurz' => $quote['page_types']['utility'],
		'standard' => $quote['page_types']['standard'],
		'leistung' => $quote['page_types']['sales'],
		'art' => $quote['kind'],
		'website_price' => $quote['price'],
		'website_page_price' => $quote['page_price'],
		'website_relaunch_price' => $quote['relaunch_price'],
		'website_text_price' => $quote['text_price'],
		'website_weeks' => $quote['weeks'],
		'website_days' => $quote['days'],
		'website_preparation_days' => $quote['preparation_days'],
		'website_implementation_days' => $quote['implementation_days'],
		'website_duration_open' => (int) $quote['duration_open'],
		'website_calc_version' => $quote['version'],
		'website_design_price' => $quote['design_price'],
	];
}

/** Public scope summary, shared by form, mail and CRM. */
function nexus_get_website_scope_summary( $payload ) {
	if ( empty( $payload['seiten'] ) ) { return ''; }

	$summary = sprintf(
		'%1$d %2$s · %3$s · Tracking %4$s · %5$s netto · %6$s%7$d Werktage geplant bis zum Abnahmestand, ohne Kundenfreigabezeiten',
		$payload['seiten'],
		1 === (int) $payload['seiten'] ? 'Seite' : 'Seiten',
		'relaunch' === $payload['art'] ? 'Relaunch' : 'Neubau',
		empty( $payload['tracking'] ) ? 'ohne' : 'dazu',
		hu_format_eur( $payload['website_price'] ),
		empty( $payload['dashboard'] ) ? '' : 'mindestens ',
		$payload['website_days'] ?? ( ( $payload['website_weeks'] ?? 0 ) * 5 )
	);

	if ( ! empty( $payload['website_relaunch_price'] ) ) {
		$summary .= sprintf(
			' · Relaunch-Aufpreis im Gesamtpreis enthalten (%d × %s = %s)',
			$payload['seiten'],
			hu_format_eur( HU_WEBSITE_RELAUNCH_PER_PAGE ),
			hu_format_eur( $payload['website_relaunch_price'] )
		);
	}

	$types = [];
	if ( ! empty( $payload['kurz'] ) ) {
		$types[] = (int) $payload['kurz'] . ' kurze ' . ( 1 === (int) $payload['kurz'] ? 'Seite' : 'Seiten' );
	}
	if ( ! empty( $payload['standard'] ) ) {
		$types[] = (int) $payload['standard'] . ' ' . ( 1 === (int) $payload['standard'] ? 'Standardseite' : 'Standardseiten' );
	}
	if ( ! empty( $payload['leistung'] ) ) {
		$types[] = (int) $payload['leistung'] . ' ' . ( 1 === (int) $payload['leistung'] ? 'Leistungsseite' : 'Leistungsseiten' );
	}
	if ( $types ) {
		$summary .= ' · Zusatzseiten: ' . implode( ', ', $types );
	}

	$summary .= empty( $payload['texte'] )
		? ' · Freigegebene Texte vorhanden'
		: ' · Texterstellung ' . hu_format_eur( $payload['website_text_price'] ?? 0 ) . ' im Preis enthalten';

	if ( 'vorhanden' === ( $payload['design'] ?? '' ) ) {
		$summary .= ' · Freigegebenes Design umsetzen; Basispreis und Zeit nach Vorlagenprüfung bestätigen';
	}
	if ( ! empty( $payload['screendesign'] ) ) {
		$layouts = $payload['design_layouts'] ?? 1;
		$summary .= sprintf(
			' · Screendesign: %d %s erstellen (%s im Preis enthalten)',
			$layouts,
			1 === (int) $layouts ? 'Layout' : 'Layouts',
			hu_format_eur( $payload['website_design_price'] ?? ( HU_WEBSITE_DESIGN_FIRST + ( $layouts - 1 ) * HU_WEBSITE_DESIGN_EXTRA ) )
		);
	}
	if ( ! empty( $payload['crm'] ) ) {
		$summary .= ' · CRM-Anbindung Standard (' . hu_format_eur( HU_WEBSITE_CRM_STANDARD ) . ' im Preis enthalten): ein Formular, bestehendes HubSpot oder Bitrix24, bis zehn Felder, ein Kontakt- oder Lead-Objekt; nach Systemprüfung bestätigen';
	}
	if ( ! empty( $payload['dashboard'] ) ) {
		$summary .= ' · Zusätzlich: individuelles Daten-Dashboard nach Angebot; Basis-Daten-Cockpit inklusive, zusätzlicher Dashboard-Aufwand noch nicht in Preis und Zeit enthalten';
	}
	$summary .= ' · Einmalpreis; verbindlicher Umfang, vollständiger Preis und Termin vor Beauftragung';
	return $summary;
}

/**
 * Validate and sanitize the public contact form payload.
 *
 * @param array $payload Raw payload.
 * @return array|WP_Error
 */
function nexus_validate_contact_request_payload( $payload ) {
	// true: die Ersteinschaetzung wird auch bei ausgeschaltetem Schalter
	// angenommen (Einsendungen aus zwischengespeicherten Seiten).
	$request_type_options = nexus_get_contact_request_type_options( true );
	$request_type_labels  = nexus_get_contact_request_type_labels( true );
	$focus_options        = nexus_get_contact_focus_options( true );
	$focus_labels         = nexus_get_contact_focus_labels( true );
	$budget_options       = nexus_get_contact_budget_options();
	$timeline_options     = nexus_get_contact_timeline_options();
	$ad_budget_options    = nexus_get_contact_ad_budget_options();
	$ad_platform_options  = nexus_get_contact_ad_platform_options();
	$name                 = isset( $payload['name'] ) ? sanitize_text_field( (string) $payload['name'] ) : '';
	$email                = isset( $payload['email'] ) ? sanitize_email( (string) $payload['email'] ) : '';
	$request_type         = isset( $payload['request_type'] ) ? sanitize_key( (string) $payload['request_type'] ) : '';
	$website_url_raw      = isset( $payload['website_url'] ) ? (string) $payload['website_url'] : '';
	$linkedin_url_raw     = isset( $payload['linkedin_url'] ) ? (string) $payload['linkedin_url'] : '';
	$focus                = isset( $payload['focus'] ) ? sanitize_key( (string) $payload['focus'] ) : '';
	$timeline             = isset( $payload['timeline'] ) ? sanitize_key( (string) $payload['timeline'] ) : '';
	$message              = isset( $payload['message'] ) ? sanitize_textarea_field( (string) $payload['message'] ) : '';
	$budget               = isset( $payload['budget'] ) ? sanitize_key( (string) $payload['budget'] ) : '';
	$consent              = ! empty( $payload['consent'] );
	$minimum_message_len  = 'general' === $request_type ? 18 : 24;
	$is_first_assessment  = nexus_is_first_assessment_request( $request_type );

	// Optionale Zusatzangaben. Formulare, die sie nicht senden, bleiben unveraendert gueltig.
	$company        = isset( $payload['company'] ) ? mb_substr( sanitize_text_field( (string) $payload['company'] ), 0, 120 ) : '';
	$consent_tool   = isset( $payload['consent_tool'] ) ? mb_substr( sanitize_text_field( (string) $payload['consent_tool'] ), 0, 120 ) : '';
	$tracking_setup = isset( $payload['tracking_setup'] ) ? mb_substr( sanitize_textarea_field( (string) $payload['tracking_setup'] ), 0, 2000 ) : '';
	$ad_budget      = isset( $payload['ad_budget'] ) ? sanitize_key( (string) $payload['ad_budget'] ) : '';

	// Ohne contact_variant=guided (z. B. aelteres HTML aus dem Seitencache) bleibt der Name Pflicht.
	$is_guided = 'guided' === ( $payload['contact_variant'] ?? '' )
		&& ( in_array( $request_type, [ 'project', 'analysis' ], true ) || ( 'general' === $request_type && 'question' === $focus ) );
	if ( '' === $name && ! $is_first_assessment && ! $is_guided ) {
		return new WP_Error( 'missing_name', 'Bitte Ihren Namen angeben.' );
	}

	if ( '' === $email || ! is_email( $email ) ) {
		return new WP_Error( 'invalid_email', 'Bitte eine gültige E-Mail-Adresse angeben.' );
	}

	if ( ! isset( $request_type_options[ $request_type ] ) ) {
		return new WP_Error( 'missing_request_type', 'Bitte auswählen, worum es geht.' );
	}

	$website_url = nexus_validate_contact_optional_url(
		$website_url_raw,
		'invalid_website',
		'Bitte eine gültige Website-URL angeben.'
	);
	if ( is_wp_error( $website_url ) ) {
		return $website_url;
	}

	// Ersteinschaetzung: ohne URL gibt es nichts anzusehen.
	if ( $is_first_assessment && '' === $website_url ) {
		return new WP_Error( 'missing_website', hu_first_assessment_text( 'website_missing' ) );
	}

	// Ohne Namen traegt der Kontakt die Domain der Website, wie bei der
	// White-Label-Anfrage: Betreff, CRM-Titel und Mail bleiben lesbar.
	$name_provided = '' !== $name;
	if ( ! $name_provided ) {
		$name = (string) preg_replace( '/^www\./i', '', (string) wp_parse_url( $website_url, PHP_URL_HOST ) );
		if ( '' === $name ) {
			$name = 'Kontakt ohne Namen';
		}
	}

	$linkedin_url = nexus_validate_contact_optional_url(
		$linkedin_url_raw,
		'invalid_linkedin',
		'Bitte einen gültigen LinkedIn-Link angeben.'
	);
	if ( is_wp_error( $linkedin_url ) ) {
		return $linkedin_url;
	}

	if ( ! isset( $focus_options[ $focus ] ) ) {
		return new WP_Error( 'missing_focus', 'Bitte ein passendes Thema auswählen.' );
	}

	$focus_types = isset( $focus_options[ $focus ]['types'] ) ? (array) $focus_options[ $focus ]['types'] : [];
	if ( empty( $focus_types ) || ! in_array( $request_type, $focus_types, true ) ) {
		return new WP_Error( 'invalid_focus_type', 'Bitte ein Thema wählen, das zu Ihrer Anfrage passt.' );
	}

	if ( in_array( $request_type, [ 'analysis', 'project', 'implementation', 'ongoing', 'client' ], true ) ) {
		if ( '' !== $timeline && ! isset( $timeline_options[ $timeline ] ) ) {
			return new WP_Error( 'invalid_timeline', 'Bitte ein gültiges Zeitfenster auswählen.' );
		}
	} else {
		$timeline = '';
	}

	if ( in_array( $request_type, [ 'project', 'implementation', 'ongoing' ], true ) ) {
		if ( '' !== $budget && ! isset( $budget_options[ $budget ] ) ) {
			return new WP_Error( 'invalid_budget', 'Bitte ein gültiges Budget auswählen.' );
		}
	} else {
		$budget = '';
	}

	if ( '' !== $ad_budget && ! isset( $ad_budget_options[ $ad_budget ] ) ) {
		return new WP_Error( 'invalid_ad_budget', 'Bitte ein gültiges Werbebudget auswählen.' );
	}

	$ad_platform_labels = [];
	foreach ( $ad_platform_options as $ad_platform_key => $ad_platform_label ) {
		if ( ! empty( $payload[ 'ad_platform_' . $ad_platform_key ] ) ) {
			$ad_platform_labels[] = $ad_platform_label;
		}
	}

	if ( $is_first_assessment ) {
		// Das Ziel ist ein optionaler Satz: kein Mindestumfang, aber eine Obergrenze.
		$message = mb_substr( trim( $message ), 0, HU_FIRST_ASSESSMENT_GOAL_MAXLENGTH );
	} elseif ( '' === trim( $message ) || mb_strlen( trim( $message ) ) < $minimum_message_len ) {
		return new WP_Error( 'message_too_short', 'Bitte Ihr Anliegen kurz und konkret beschreiben.' );
	}

	if ( ! $consent ) {
		return new WP_Error( 'missing_consent', 'Bitte der Verarbeitung Ihrer Nachricht zustimmen.' );
	}

	$website_scope = nexus_get_website_request_scope( $payload );
	if ( is_wp_error( $website_scope ) ) { return $website_scope; }
	$energy_scope = nexus_get_energy_request_scope( $payload );
	if ( is_wp_error( $energy_scope ) ) { return $energy_scope; }

	// Herkunft (Einstiegsseite, Referrer, Kampagne, Selbstauskunft) nach denselben
	// Regeln wie beim Marktcheck. Alle Felder sind optional.
	$attribution = function_exists( 'nexus_sanitize_inquiry_attribution' ) ? nexus_sanitize_inquiry_attribution( $payload ) : [];
	$gclid       = isset( $payload['gclid'] ) ? sanitize_text_field( (string) $payload['gclid'] ) : '';
	$matchtype   = isset( $payload['matchtype'] ) ? sanitize_text_field( (string) $payload['matchtype'] ) : '';

	return $energy_scope + $website_scope + $attribution + [
		'name'               => $name,
		'name_provided'      => $name_provided,
		'email'              => $email,
		'request_type'       => $request_type,
		'request_type_label' => $request_type_labels[ $request_type ],
		'website_url'        => $website_url,
		'linkedin_url'       => $linkedin_url,
		'focus'              => $focus,
		'focus_label'        => $focus_labels[ $focus ],
		'timeline'           => $timeline,
		'timeline_label'     => '' !== $timeline ? $timeline_options[ $timeline ] : '',
		'message'            => $message,
		'budget'             => $budget,
		'budget_label'       => '' !== $budget ? $budget_options[ $budget ] : '',
		'company'            => $company,
		'ad_platforms'       => implode( ', ', $ad_platform_labels ),
		'ad_budget'          => $ad_budget,
		'ad_budget_label'    => '' !== $ad_budget ? $ad_budget_options[ $ad_budget ] : '',
		'tracking_setup'     => $tracking_setup,
		'consent_tool'       => $consent_tool,
		'ads_source'         => '',
		'ads_keyword'        => '',
		'utm_medium'         => '',
		'utm_campaign'       => '',
		'gclid'              => $gclid,
		'matchtype'          => $matchtype,
	];
}

/**
 * Rate-limit public contact form submissions per IP and hour.
 *
 * @return true|WP_Error
 */
function nexus_validate_contact_request_rate_limit() {
	$ip_address = function_exists( 'nexus_get_review_request_ip' ) ? nexus_get_review_request_ip() : '';
	if ( '' === $ip_address ) {
		return true;
	}

	$key   = 'nexus_contact_rl_' . md5( $ip_address . gmdate( 'YmdH' ) );
	$count = (int) get_transient( $key );

	if ( $count >= 8 ) {
		return new WP_Error( 'rate_limited', 'Zu viele Nachrichten in kurzer Zeit. Bitte später erneut versuchen.' );
	}

	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	return true;
}

/**
 * Plain-text summary of one contact request for the CRM timeline.
 *
 * @param array $payload Validated payload.
 * @return string
 */
function nexus_get_contact_request_activity_summary( $payload ) {
	$lines = [
		'Anfragetyp: ' . $payload['request_type_label'],
		'Thema: ' . $payload['focus_label'],
	];

	$optional = [
		'Unternehmen' => $payload['company'] ?? '',
		'Zeitfenster' => $payload['timeline_label'] ?? '',
		'Budget'      => $payload['budget_label'] ?? '',
		'Website'     => $payload['website_url'] ?? '',
		'LinkedIn'    => $payload['linkedin_url'] ?? '',
		'Werbeplattformen' => $payload['ad_platforms'] ?? '',
		'Werbebudget' => $payload['ad_budget_label'] ?? '',
		'Tracking-Setup' => $payload['tracking_setup'] ?? '',
		'Consent-Tool' => $payload['consent_tool'] ?? '',
		'Website-Umfang' => nexus_get_website_scope_summary( $payload ),
		'Anfragesystem' => nexus_get_energy_scope_summary( $payload ),
	];

	foreach ( $optional as $label => $value ) {
		if ( '' !== (string) $value ) {
			$lines[] = $label . ': ' . $value;
		}
	}

	$assessment = function_exists( 'hu_fahrplan_einordnung' ) ? hu_fahrplan_einordnung( $payload ) : '';
	if ( '' !== $assessment ) {
		$lines[] = 'Einordnung: ' . $assessment;
	}

	$lines[] = '';
	$lines[] = 'Nachricht:';
	$lines[] = $payload['message'];

	$attribution = function_exists( 'nexus_get_inquiry_attribution_pairs' ) ? nexus_get_inquiry_attribution_pairs( $payload ) : [];

	if ( ! empty( $attribution ) ) {
		$lines[] = '';
		$lines[] = 'Herkunft:';

		foreach ( $attribution as $label => $value ) {
			$lines[] = $label . ': ' . $value;
		}
	}

	return implode( "\n", $lines );
}
