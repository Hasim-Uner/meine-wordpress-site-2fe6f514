<?php
/**
 * Marktcheck intake: transactional mail.
 *
 * Mail-Hülle, interne Benachrichtigung und Bestätigung. Geladen von review-crm.php.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resolve the internal notification recipient for audit requests.
 *
 * Die öffentliche Kontaktadresse aus dem Kanon, wie beim Kontaktformular: Die
 * WordPress-Admin-Adresse ist privat und stünde sonst als Antwortadresse in der
 * Bestätigung an den Absender.
 *
 * @return string
 */
function nexus_get_audit_notification_email() {
	$address = function_exists( 'hu_get_contact_email' ) && is_email( hu_get_contact_email() )
		? hu_get_contact_email()
		: get_option( 'admin_email' );
	$default = (string) apply_filters( 'nexus_review_notification_email', $address );

	return (string) apply_filters( 'nexus_audit_notification_email', $default );
}

/**
 * Append Brevo mail tags to a wp_mail header array.
 *
 * @param array $headers Existing headers.
 * @param array $tags    Tag list.
 * @return array<int, string>
 */
function nexus_append_mail_tags_header( $headers, $tags ) {
	$headers = (array) $headers;
	$tags    = array_values(
		array_unique(
			array_filter(
				array_map(
					static function( $tag ) {
						return sanitize_key( (string) $tag );
					},
					(array) $tags
				)
			)
		)
	);

	if ( empty( $tags ) ) {
		return $headers;
	}

	$headers[] = 'X-Nexus-Brevo-Tags: ' . implode( ',', $tags );

	return $headers;
}

/**
 * Send an HTML transactional email via wp_mail.
 *
 * @param string $recipient Recipient email.
 * @param string $subject   Email subject.
 * @param string $html      Email HTML body.
 * @param array  $headers   Optional additional headers.
 * @return bool Whether wp_mail() accepted the message. Older callers may ignore it.
 */
function nexus_send_transactional_html_mail( $recipient, $subject, $html, $headers = [] ) {
	if ( ! $recipient || ! is_email( $recipient ) || '' === trim( (string) $html ) ) {
		return false;
	}

	$headers   = (array) $headers;
	$headers[] = 'Content-Type: text/html; charset=UTF-8';

	return (bool) wp_mail( $recipient, $subject, $html, $headers );
}

/**
 * Backward-compatible wrapper for audit mail sends.
 *
 * @param string $recipient Recipient email.
 * @param string $subject   Email subject.
 * @param string $html      Email HTML body.
 * @param array  $headers   Optional additional headers.
 * @return bool Whether wp_mail() accepted the message.
 */
function nexus_send_audit_html_mail( $recipient, $subject, $html, $headers = [] ) {
	return nexus_send_transactional_html_mail( $recipient, $subject, $html, $headers );
}

/**
 * Return compact detail rows for notification and confirmation emails.
 *
 * @param array $payload Validated payload.
 * @return array<int, array<string, string>>
 */
function nexus_get_review_request_detail_rows( $payload ) {
	$variant = isset( $payload['intake_variant'] ) ? sanitize_key( (string) $payload['intake_variant'] ) : '';
	$rows    = [];

	if ( in_array( $variant, [ 'analyse', 'sofortkontakt' ], true ) ) {
		$source_labels = [ 'aroundhome' => 'Aroundhome', 'daa' => 'DAA', 'wattfox' => 'Wattfox', 'check24_checkfox' => 'Check24/Checkfox', 'eigene_website' => 'eigene Website', 'andere' => 'andere' ];
		$volume_labels = [ 'bis_20' => 'bis 20', '20_50' => '20–50', '50_100' => '50–100', 'ueber_100' => 'über 100' ];
		$destination_labels = [ 'email' => 'E-Mail-Postfach', 'portal' => 'Portal-Oberfläche', 'crm' => 'CRM', 'tabelle' => 'Tabelle' ];
		$start_labels = [ 'diese_woche' => 'diese Woche', 'naechste_woche' => 'nächste Woche', 'spaeter' => 'später' ];
		$source_values = isset( $payload['request_sources'] ) && is_array( $payload['request_sources'] ) ? $payload['request_sources'] : [];
		$rows = [
			[ 'label' => 'Anfragequellen', 'value' => implode( ', ', array_map( static function ( $value ) use ( $source_labels ) { return $source_labels[ $value ] ?? $value; }, $source_values ) ) ],
			[ 'label' => 'Anfragen im Monat', 'value' => $volume_labels[ $payload['lead_volume'] ?? '' ] ?? '' ],
			[ 'label' => 'Eingang heute', 'value' => $destination_labels[ $payload['lead_destination'] ?? '' ] ?? '' ],
			[ 'label' => 'CRM', 'value' => (string) ( $payload['crm_name'] ?? '' ) ],
			[ 'label' => 'Rückrufperson', 'value' => (string) ( $payload['callback_name'] ?? '' ) ],
			[ 'label' => 'Alarm-Mobilnummer', 'value' => (string) ( $payload['callback_mobile'] ?? '' ) ],
			[ 'label' => 'Telefon', 'value' => (string) ( $payload['phone'] ?? '' ) ],
			[ 'label' => 'Wunschstart', 'value' => $start_labels[ $payload['desired_start'] ?? '' ] ?? '' ],
			[ 'label' => 'Website', 'value' => (string) ( $payload['page_url'] ?? '' ) ],
			[ 'label' => 'Analyse-Frage', 'value' => (string) ( $payload['analysis_question'] ?? '' ) ],
		];
	} elseif ( nexus_is_growth_audit_simple_intake_variant( $variant ) ) {
		$rows = [
			[
				'label' => 'URL',
				'value' => (string) ( $payload['page_url'] ?? '' ),
			],
			[
				'label' => 'Nicht übersehen',
				'value' => (string) ( $payload['current_challenge'] ?? '' ),
			],
		];
	} elseif ( 'energy_systems' === $variant ) {
		if ( 'b2b_system_intake' === (string) ( $payload['audit_type'] ?? '' ) ) {
			$rows = [
				[
					'label' => 'Firmen-PLZ',
					'value' => (string) ( $payload['postal_code'] ?? '' ),
				],
				[
					'label' => 'Leistung',
					'value' => (string) ( $payload['solution_focus_label'] ?? '' ),
				],
				[
					'label' => 'Projekte',
					'value' => (string) ( $payload['business_fit_label'] ?? '' ),
				],
				[
					'label' => 'Vertrieb',
					'value' => (string) ( $payload['sales_team_size_label'] ?? '' ),
				],
				[
					'label' => 'Start',
					'value' => (string) ( $payload['project_timing_label'] ?? '' ),
				],
				[
					'label' => 'Portal-Margenverlust',
					'value' => (string) ( $payload['portal_margin_loss_label'] ?? '' ),
				],
				[
					'label' => 'Position',
					'value' => (string) ( $payload['position'] ?? '' ),
				],
				[
					'label' => 'Telefon',
					'value' => (string) ( $payload['phone'] ?? '' ),
				],
				[
					// page_url ist hier die eigene Money-Page, nicht der Betrieb.
					// Eine Freemail-Domain ist keine Firmen-Domain.
					'label' => 'Firmen-Domain',
					'value' => (string) ( $payload['domain'] ?? '' ),
				],
				[
					'label' => 'Private Adresse',
					'value' => ! empty( $payload['email_freemail'] ) ? 'Ja' : '',
				],
				[
					'label' => 'Eingang über',
					'value' => (string) ( $payload['page_url'] ?? '' ),
				],
			];
		} else {
			$rows = [
				[
					'label' => 'Region (PLZ)',
					'value' => (string) ( $payload['postal_code'] ?? '' ),
				],
				[
					'label' => 'Lead-Volumen',
					'value' => (string) ( $payload['lead_volume_label'] ?? '' ),
				],
				[
					'label' => 'CPL',
					'value' => (string) ( $payload['cpl_range_label'] ?? '' ),
				],
				[
					'label' => 'Engpass',
					'value' => (string) ( $payload['primary_bottleneck_label'] ?? $payload['focus_area_label'] ?? '' ),
				],
				[
					'label' => 'Leistung',
					'value' => (string) ( $payload['solution_focus_label'] ?? '' ),
				],
				[
					'label' => 'Projekte',
					'value' => (string) ( $payload['business_fit_label'] ?? '' ),
				],
				[
					'label' => 'Zielmarkt',
					'value' => (string) ( $payload['sales_audience_label'] ?? '' ),
				],
				[
					'label' => 'Aktueller Status',
					'value' => (string) ( $payload['site_state_label'] ?? '' ),
				],
				[
					'label' => 'Timing',
					'value' => (string) ( $payload['project_timing_label'] ?? '' ),
				],
				[
					'label' => 'Website',
					'value' => (string) ( $payload['page_url'] ?? '' ),
				],
				[
					'label' => 'Anmerkung',
					'value' => (string) ( $payload['current_challenge'] ?? '' ),
				],
			];
		}
	} else {
		$rows = [
			[
				'label' => 'URL',
				'value' => (string) ( $payload['page_url'] ?? '' ),
			],
			[
				'label' => 'Bereich',
				'value' => (string) ( $payload['focus_area_label'] ?? '' ),
			],
			[
				'label' => 'Kurzkontext',
				'value' => (string) ( $payload['current_challenge'] ?? '' ),
			],
			[
				'label' => 'Wichtigstes Ziel',
				'value' => (string) ( $payload['primary_goal_label'] ?? '' ),
			],
			[
				'label' => 'Nicht übersehen',
				'value' => (string) ( $payload['extra_context'] ?? '' ),
			],
		];
	}

	return array_values(
		array_filter(
			$rows,
			static function( $row ) {
				return ! empty( $row['value'] );
			}
		)
	);
}

/**
 * Detail rows as label => value for the shared mail template.
 *
 * @param array         $payload Validated payload.
 * @param string[]|null $only    Allowed labels; null returns every row.
 * @return array<string, string>
 */
function nexus_get_review_request_mail_rows( $payload, $only = null ) {
	$rows = array_column( nexus_get_review_request_detail_rows( $payload ), 'value', 'label' );

	return null === $only ? $rows : array_intersect_key( $rows, array_flip( $only ) );
}

/**
 * Interne Einordnung der Marktcheck-Angaben nach denselben Regeln wie der Status im CRM.
 *
 * @param array $payload Validated payload.
 * @return string Leer ausserhalb des Marktchecks.
 */
function nexus_get_review_request_assessment( $payload ) {
	if ( 'b2b_system_intake' !== ( $payload['audit_type'] ?? '' ) ) {
		return '';
	}

	$texts = [
		'sweet_spot'     => 'Projektgröße und Vertrieb passen. Vorschlag: Termin anbieten.',
		'no_sales_owner' => 'Im Vertrieb ist noch niemand fest zuständig. Vorschlag: Das zuerst klären.',
		'fit_mismatch'   => 'Sucht Vermittlung oder kurzfristig einzelne Leads. Vorschlag: Ehrlich absagen.',
	];

	return $texts[ nexus_compute_lead_qualification( $payload )['reason'] ] ?? '';
}

/**
 * Send the internal notification email for a new request.
 *
 * @param int   $post_id Request post ID.
 * @param array $payload Validated payload.
 * @return bool Whether wp_mail() accepted the notification.
 */
function nexus_send_review_request_admin_notification( $post_id, $payload ) {
	$recipient = nexus_get_audit_notification_email();
	if ( ! $recipient || ! is_email( $recipient ) ) {
		return false;
	}

	$lead_label = $payload['company'] ? $payload['company'] : ( $payload['domain'] ? $payload['domain'] : $payload['name'] );
	$topic      = (string) ( $payload['solution_focus_label'] ?? '' );
	$subject    = sprintf( '%1$s von %2$s', $payload['audit_type_label'], $lead_label ) . ( '' !== $topic ? ': ' . $topic : '' );
	if ( ! empty( $payload['monitor_run_id'] ) ) {
		$subject = hu_monitor_mark_subject( $subject, $payload['monitor_run_id'] );
	}
	$headers = [];

	if ( ! empty( $payload['email'] ) && is_email( $payload['email'] ) ) {
		$headers[] = 'Reply-To: ' . $payload['email'];
	}

	$headers = nexus_append_mail_tags_header(
		$headers,
		[
			'audit_request',
			'internal_notification',
			sanitize_key( (string) $payload['audit_type'] ),
		]
	);

	$rows     = nexus_get_review_request_mail_rows( $payload );
	$position = (string) ( $rows['Position'] ?? '' );
	unset( $rows['Position'] );

	$rows += [
		'Telefon'  => $payload['phone'] ?? '',
		'E-Mail'   => [ $payload['email'], 'mailto:' . $payload['email'] ],
		'LinkedIn' => [ $payload['linkedin'] ?? '', $payload['linkedin'] ?? '' ],
	];

	$blocks     = [ [ 'art' => 'daten', 'zeilen' => $rows ] ];
	$assessment = nexus_get_review_request_assessment( $payload );
	if ( '' !== $assessment ) {
		$blocks[] = [ 'art' => 'hinweis', 'titel' => 'Einordnung', 'text' => $assessment ];
	}

	$html = hu_mail(
		[
			'vorschau'   => implode( ', ', array_filter( [ $payload['name'], $payload['project_timing_label'] ?? '', $payload['business_fit_label'] ?? '' ] ) ),
			'kopf'       => $payload['audit_type_label'],
			'stand'      => 'Antwort ' . hu_mail_frist( true ),
			'titel'      => $lead_label,
			'einleitung' => implode( ', ', array_filter( [ $payload['name'], $position ] ) ),
			'bausteine'  => array_merge(
				$blocks,
				hu_mail_wege( $payload['email'], 'Ihre Anfrage: ' . $payload['audit_type_label'], $post_id ),
				[ hu_mail_herkunft( $payload ) ]
			),
		]
	);

	return nexus_send_audit_html_mail( $recipient, $subject, $html, $headers );
}

/**
 * Send a short confirmation email to the requester.
 *
 * @param array $payload Validated payload.
 * @return bool Whether wp_mail() accepted the confirmation.
 */
function nexus_send_review_request_confirmation( $payload ) {
	if ( empty( $payload['email'] ) || ! is_email( $payload['email'] ) ) {
		return false;
	}

	$reply_to = nexus_get_audit_notification_email();
	$subject  = 'Ihre Anfrage ist angekommen';
	if ( ! empty( $payload['monitor_run_id'] ) ) {
		$subject = hu_monitor_mark_subject( $subject, $payload['monitor_run_id'], true );
	}

	$intro = 'Danke. Ich lese Ihre Angaben selbst und antworte Ihnen ' . hu_mail_frist() . ' per E-Mail.';
	if ( in_array( $payload['intake_variant'] ?? '', [ 'analyse', 'sofortkontakt' ], true ) ) {
		$next_step = 'Sie bekommen einen Starttermin und die Liste der Zugänge, die ich brauche.';
	} elseif ( 'energy_systems' === ( $payload['intake_variant'] ?? '' ) ) {
		// Die Seite verspricht einen Befund. Domain und Seite fragt der Marktcheck nicht ab.
		$intro     = 'Danke. Ich lese Ihre Angaben selbst und schicke Ihnen den Befund ' . hu_mail_frist() . '.';
		$next_step = 'Der Befund enthält drei Ansatzpunkte und eine klare Empfehlung. Lohnt sich ein eigener Anfrageweg für Sie nicht, sage ich Ihnen das.';
	} else {
		$next_step = 'Ich sehe mir Ihre Seite an und sage Ihnen, welcher Schritt als Nächstes sinnvoll ist.';
	}

	$html = hu_mail(
		[
			'art'        => 'kunde',
			'vorschau'   => 'Meine Antwort bekommen Sie ' . hu_mail_frist() . '.',
			'kopf'       => 'Ihre Anfrage',
			'stand'      => 'Angekommen',
			'titel'      => 'Angekommen.',
			'einleitung' => $intro,
			'bausteine'  => [
				[ 'art' => 'text', 'titel' => 'So geht es weiter', 'text' => $next_step ],
				[
					'art'    => 'daten',
					'titel'  => 'Ihre Angaben',
					// Nur Auswahlfelder: Die Adresse ist ungeprueft, Freitext, Telefon
					// und URLs gehoeren nicht in eine Mail an sie.
					'zeilen' => [ 'Anfrage' => $payload['audit_type_label'] ] + nexus_get_review_request_mail_rows(
						$payload,
						[ 'Leistung', 'Projekte', 'Vertrieb', 'Start', 'Anfragequellen', 'Anfragen im Monat', 'Eingang heute', 'Wunschstart' ]
					),
				],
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

	$headers = nexus_append_mail_tags_header(
		$headers,
		[
			'audit_request',
			'lead_confirmation',
			sanitize_key( (string) $payload['audit_type'] ),
		]
	);

	return nexus_send_audit_html_mail( $payload['email'], $subject, $html, $headers );
}
