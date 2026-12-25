<?php
/**
 * Contact page: transactional mail.
 *
 * Interne Benachrichtigung und Bestätigung. Geladen von contact-page.php.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resolve the internal recipient for contact requests.
 *
 * @return string
 */
function nexus_get_contact_notification_email() {
	// Seit 2026-10-26 die öffentliche Kontaktadresse aus dem Kanon statt der
	// WordPress-Admin-Adresse (privates Gmail). Grund: Die interne Mail landete
	// nicht in kontakt@, wo der Anfrage-Monitor prüft, und die Bestätigungsmail
	// trug das private Gmail als Antwortadresse. Der Filter bleibt der Weg für
	// eine abweichende Zieladresse.
	if ( function_exists( 'hu_get_contact_email' ) && is_email( hu_get_contact_email() ) ) {
		$default = hu_get_contact_email();
	} else {
		$default = function_exists( 'nexus_get_audit_notification_email' )
			? nexus_get_audit_notification_email()
			: (string) get_option( 'admin_email' );
	}

	return (string) apply_filters( 'nexus_contact_notification_email', $default );
}

/**
 * Resolve a label for response and email copy based on request type.
 *
 * @param string $request_type Current request type.
 * @return string
 */
function nexus_get_contact_request_response_label( $request_type ) {
	$labels = [
		'audit'          => 'Marktcheck',
		'analysis'       => 'Website-Analyse',
		'project'        => 'Projektanfrage',
		'implementation' => 'Umsetzungsanfrage',
		'ongoing'        => 'Weiterentwicklungsanfrage',
		'general'        => 'Anfrage',
		'client'         => 'Kundenanliegen',
	];

	return isset( $labels[ $request_type ] ) ? $labels[ $request_type ] : 'Anfrage';
}

/**
 * Return Brevo/mail tags for a contact request type.
 *
 * @param string $request_type Current request type.
 * @return array<int, string>
 */
function nexus_get_contact_request_mail_tags( $request_type ) {
	$map = [
		'audit'          => [ 'contact_request', 'growth_audit_request' ],
		'analysis'       => [ 'contact_request', 'website_analysis_request' ],
		'project'        => [ 'contact_request', 'project_request' ],
		'implementation' => [ 'contact_request', 'implementation_request' ],
		'ongoing'        => [ 'contact_request', 'ongoing_development_request' ],
		'general'        => [ 'contact_request', 'general_inquiry' ],
		'client'         => [ 'contact_request', 'client_request' ],
	];

	return $map[ $request_type ] ?? [ 'contact_request' ];
}

/**
 * Prefix a contact mail subject for requests that are counted by subject.
 *
 * Die Ersteinschaetzung wird ausschliesslich ueber den Betreff gezaehlt
 * (Praefix aus dem Kanon). Alle anderen Anliegen behalten ihren Betreff.
 *
 * @param string $subject      Mail subject.
 * @param string $request_type Current request type.
 * @return string
 */
function nexus_prefix_contact_mail_subject( $subject, $request_type ) {
	if ( nexus_is_first_assessment_request( $request_type ) ) {
		return hu_first_assessment_text( 'subject_prefix' ) . ' ' . $subject;
	}

	return $subject;
}

/**
 * Return the third step copy for the confirmation mail.
 *
 * @param string $request_type Current request type.
 * @return string
 */
function nexus_get_contact_confirmation_step_three( $request_type ) {
	if ( nexus_is_first_assessment_request( $request_type ) ) {
		return hu_first_assessment_text( 'promise' );
	}

	if ( in_array( $request_type, [ 'general', 'client' ], true ) ) {
		return 'Brauche ich mehr Angaben, frage ich per E-Mail nach.';
	}

	if ( 'project' === $request_type || 'implementation' === $request_type ) {
		return 'Passt das Vorhaben, bekommen Sie einen Vorschlag mit Umfang und Preis. Wenn ich nicht der Richtige bin, sage ich Ihnen das.';
	}

	return 'Passt das Vorhaben, schlage ich den nächsten Schritt vor. Wenn ich nicht der Richtige bin, sage ich Ihnen das.';
}

/**
 * Send an HTML mail with the shared branded shell when available.
 *
 * @param string $recipient Recipient email.
 * @param string $subject   Email subject.
 * @param string $html      Email HTML body.
 * @param array  $headers   Optional headers.
 * @return bool Whether wp_mail() accepted the message.
 */
function nexus_send_contact_html_mail( $recipient, $subject, $html, $headers = [] ) {
	if ( function_exists( 'nexus_send_transactional_html_mail' ) ) {
		return (bool) nexus_send_transactional_html_mail( $recipient, $subject, $html, $headers );
	}

	if ( function_exists( 'nexus_send_audit_html_mail' ) ) {
		return (bool) nexus_send_audit_html_mail( $recipient, $subject, $html, $headers );
	}

	$headers   = (array) $headers;
	$headers[] = 'Content-Type: text/html; charset=UTF-8';

	return (bool) wp_mail( $recipient, $subject, $html, $headers );
}

/**
 * Angaben, die beide Mails zeigen: nur Auswahlfelder und Serverwerte.
 *
 * Freitext (Name, Nachricht, URLs) gehoert nicht hierher. Die Bestaetigung geht
 * an eine ungepruefte Adresse und darf kein Relay fuer fremde Inhalte sein.
 *
 * @param array $payload Validated payload.
 * @return array<string, string>
 */
function nexus_get_contact_mail_rows( $payload ) {
	// Die Umfangszeilen sind fuer CRM und Aktivitaet einzeilig; in der Mail
	// liest sich jede Angabe auf einer eigenen Zeile besser.
	$lines = static function ( $summary ) {
		return str_replace( ' · ', "\n", (string) $summary );
	};
	// Zeit und Budget so, wie sie im Formular standen.
	$level = static function ( $label ) {
		return function_exists( 'hu_fahrplan_stufentext' ) ? hu_fahrplan_stufentext( (string) $label ) : (string) $label;
	};

	return [
		'Thema'         => (string) $payload['focus_label'],
		'Anfragesystem' => $lines( nexus_get_energy_scope_summary( $payload ) ),
		'Umfang'        => $lines( nexus_get_website_scope_summary( $payload ) ),
		'Zeitfenster'   => $level( $payload['timeline_label'] ),
		'Budget'        => $level( $payload['budget_label'] ),
		'Werbebudget'   => $level( $payload['ad_budget_label'] ?? '' ) . ( empty( $payload['ad_budget_label'] ) || 'unsure' === ( $payload['ad_budget'] ?? '' ) ? '' : ' im Monat' ),
	];
}

/**
 * Send the internal contact notification.
 *
 * @param array $payload    Validated payload.
 * @param int   $contact_id CRM contact, 0 when the CRM write failed.
 * @return bool Whether wp_mail() accepted the notification.
 */
function nexus_send_contact_request_admin_notification( $payload, $contact_id = 0 ) {
	$recipient = nexus_get_contact_notification_email();
	if ( ! $recipient || ! is_email( $recipient ) ) {
		return false;
	}

	$label   = nexus_is_first_assessment_request( $payload['request_type'] )
		? $payload['request_type_label']
		: nexus_get_contact_request_response_label( $payload['request_type'] );
	$subject = sprintf( '%1$s von %2$s: %3$s', $label, $payload['name'], $payload['focus_label'] );
	if ( nexus_is_first_assessment_request( $payload['request_type'] ) ) {
		// Praefix und „Neue Ersteinschätzung“ sind die Zaehlstelle in docs/experimente/ersteinschaetzung.md.
		$subject = nexus_prefix_contact_mail_subject( sprintf( 'Neue %1$s von %2$s', $label, $payload['name'] ), $payload['request_type'] );
	}
	if ( ! empty( $payload['monitor_run_id'] ) ) {
		$subject = hu_monitor_mark_subject( $subject, $payload['monitor_run_id'] );
	}
	$headers = [];

	if ( ! empty( $payload['email'] ) && is_email( $payload['email'] ) ) {
		$headers[] = 'Reply-To: ' . $payload['email'];
	}

	if ( function_exists( 'nexus_append_mail_tags_header' ) ) {
		$headers = nexus_append_mail_tags_header(
			$headers,
			array_merge(
				nexus_get_contact_request_mail_tags( $payload['request_type'] ),
				[ 'internal_notification' ]
			)
		);
	}

	$rows  = nexus_get_contact_mail_rows( $payload );
	$rows += [
		'Website'          => [ $payload['website_url'], $payload['website_url'] ],
		'E-Mail'           => [ $payload['email'], 'mailto:' . $payload['email'] ],
		'LinkedIn'         => [ $payload['linkedin_url'], $payload['linkedin_url'] ],
		'Werbeplattformen' => $payload['ad_platforms'] ?? '',
		'Consent-Tool'     => $payload['consent_tool'] ?? '',
		'Tracking heute'   => $payload['tracking_setup'] ?? '',
	];

	$blocks = [ [ 'art' => 'daten', 'zeilen' => $rows ] ];

	if ( '' !== trim( (string) $payload['message'] ) ) {
		$blocks[] = [ 'art' => 'text', 'titel' => 'Nachricht', 'text' => $payload['message'] ];
	}

	// Interne Lesehilfe: was die Angaben fuer die Antwort bedeuten. Steht nie
	// in der Bestaetigung an die anfragende Person.
	$assessment = function_exists( 'hu_fahrplan_einordnung' ) ? hu_fahrplan_einordnung( $payload ) : '';
	if ( '' !== $assessment ) {
		$blocks[] = [ 'art' => 'hinweis', 'titel' => 'Einordnung', 'text' => $assessment ];
	}

	$html = hu_mail(
		[
			'vorschau'   => implode( ', ', array_filter( [ $rows['Zeitfenster'], $rows['Budget'], $payload['company'] ?? '' ] ) ) ?: 'Antwort ' . hu_mail_frist( true ),
			'kopf'       => $label,
			'stand'      => 'Antwort ' . hu_mail_frist( true ),
			'titel'      => $payload['name'],
			'einleitung' => (string) ( $payload['company'] ?? '' ),
			'bausteine'  => array_merge(
				$blocks,
				hu_mail_wege( $payload['email'], 'Ihre Anfrage: ' . $payload['focus_label'], $contact_id ),
				[ hu_mail_herkunft( $payload, [ 'GCLID' => $payload['gclid'], 'Matchtype' => $payload['matchtype'] ] ) ]
			),
		]
	);

	return nexus_send_contact_html_mail( $recipient, $subject, $html, $headers );
}

/**
 * Send a short confirmation email to the requester.
 *
 * @param array $payload Validated payload.
 * @return bool Whether the mail transport accepted the confirmation.
 */
function nexus_send_contact_request_confirmation( $payload ) {
	if ( empty( $payload['email'] ) || ! is_email( $payload['email'] ) ) {
		return false;
	}

	$reply_to = nexus_get_contact_notification_email();
	$ihre     = 'question' === $payload['focus'] ? 'Ihre Frage' : 'Ihre Anfrage';
	$subject  = nexus_prefix_contact_mail_subject( $ihre . ' ist angekommen', $payload['request_type'] );
	if ( ! empty( $payload['monitor_run_id'] ) ) {
		$subject = hu_monitor_mark_subject( $subject, $payload['monitor_run_id'], true );
	}

	$html = hu_mail(
		[
			'art'        => 'kunde',
			'vorschau'   => 'Meine Antwort bekommen Sie ' . hu_mail_frist() . '.',
			'kopf'       => $ihre,
			'stand'      => 'Angekommen',
			'titel'      => 'Angekommen.',
			'einleitung' => 'Danke. Ich lese ' . $ihre . ' selbst und antworte Ihnen ' . hu_mail_frist() . '.',
			'bausteine'  => [
				[ 'art' => 'text', 'titel' => 'So geht es weiter', 'text' => nexus_get_contact_confirmation_step_three( $payload['request_type'] ) ],
				[ 'art' => 'daten', 'titel' => 'Ihre Angaben', 'zeilen' => nexus_get_contact_mail_rows( $payload ) ],
				[ 'art' => 'text', 'text' => 'Etwas vergessen? Antworten Sie einfach auf diese E-Mail.' ],
			],
			'gruss'      => "Viele Grüße\nHaşim Üner",
			'fuss'       => hu_mail_fuss_kunde(),
		]
	);

	$headers = [];
	if ( $reply_to && is_email( $reply_to ) ) {
		$headers[] = 'Reply-To: ' . $reply_to;
	}

	if ( function_exists( 'nexus_append_mail_tags_header' ) ) {
		$headers = nexus_append_mail_tags_header(
			$headers,
			array_merge(
				nexus_get_contact_request_mail_tags( $payload['request_type'] ),
				[ 'lead_confirmation' ]
			)
		);
	}

	return nexus_send_contact_html_mail( $payload['email'], $subject, $html, $headers );
}
