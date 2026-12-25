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
 * Wrap transactional emails in a consistent branded shell.
 *
 * @param array $args Email arguments.
 * @return string
 */
function nexus_get_transactional_email_shell( $args = [] ) {
	$args = wp_parse_args(
		$args,
		[
			'preheader' => '',
			'eyebrow'   => wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ),
			'headline'  => '',
			'intro'     => '',
			'content'   => '',
			'footer'    => 'Antworten Sie bei Rückfragen einfach auf diese E-Mail.',
		]
	);

	ob_start();
	?>
	<!doctype html>
	<html lang="de">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title><?php echo esc_html( $args['headline'] ); ?></title>
	</head>
	<body style="margin:0; padding:0; background:#f3ede6; color:#15181d;">
		<div style="display:none; max-height:0; overflow:hidden; opacity:0; mso-hide:all;">
			<?php echo esc_html( $args['preheader'] ); ?>
		</div>
		<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#f3ede6; padding:24px 12px;">
			<tr>
				<td align="center">
					<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:640px;">
						<tr>
							<td style="padding:0 0 12px 0; text-align:left; font-family:Helvetica, Arial, sans-serif; font-size:12px; line-height:1.5; letter-spacing:0.12em; text-transform:uppercase; color:#7f756b;">
								<?php echo esc_html( $args['eyebrow'] ); ?>
							</td>
						</tr>
						<tr>
							<td style="border:1px solid #ddd2c6; border-radius:24px; background:#14191f; padding:32px 28px; box-shadow:0 18px 50px rgba(20, 25, 31, 0.14);">
								<div style="display:inline-block; margin:0 0 16px 0; padding:6px 12px; border-radius:999px; background:rgba(180,106,60,0.12); border:1px solid rgba(180,106,60,0.25); font-family:Helvetica, Arial, sans-serif; font-size:11px; line-height:1.4; letter-spacing:0.1em; text-transform:uppercase; color:#d3a98c;">
									<?php echo esc_html( $args['eyebrow'] ); ?>
								</div>
								<h1 style="margin:0 0 12px 0; font-family:Helvetica, Arial, sans-serif; font-size:30px; line-height:1.12; font-weight:800; color:#f7f3ee;">
									<?php echo esc_html( $args['headline'] ); ?>
								</h1>
								<p style="margin:0 0 24px 0; font-family:Helvetica, Arial, sans-serif; font-size:16px; line-height:1.7; color:#c5ced7;">
									<?php echo esc_html( $args['intro'] ); ?>
								</p>
								<?php echo $args['content']; // raw-ok -- pre-sanitized HTML ?>
							</td>
						</tr>
						<tr>
							<td style="padding:14px 6px 0; font-family:Helvetica, Arial, sans-serif; font-size:12px; line-height:1.7; color:#7f756b; text-align:left;">
								<?php echo esc_html( $args['footer'] ); ?>
							</td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
	</body>
	</html>
	<?php

	return trim( ob_get_clean() );
}

/**
 * Backward-compatible wrapper for audit email shell rendering.
 *
 * @param array $args Email arguments.
 * @return string
 */
function nexus_get_audit_email_shell( $args = [] ) {
	return nexus_get_transactional_email_shell( $args );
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
					'label' => 'Region (Firmen-PLZ)',
					'value' => (string) ( $payload['postal_code'] ?? '' ),
				],
				[
					'label' => 'Leistung',
					'value' => (string) ( $payload['solution_focus_label'] ?? '' ),
				],
				[
					'label' => 'Wirtschaftlicher Fit',
					'value' => (string) ( $payload['business_fit_label'] ?? '' ),
				],
				[
					'label' => 'Vertriebsverantwortung',
					'value' => (string) ( $payload['sales_team_size_label'] ?? '' ),
				],
				[
					'label' => 'Projekt-Timing',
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
					'label' => 'Freemail',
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
					'label' => 'Wirtschaftlicher Fit',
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
 * Render compact email HTML rows for a validated request.
 *
 * @param array $rows Detail rows.
 * @return string
 */
function nexus_render_review_request_detail_rows_html( $rows ) {
	$markup = [];

	foreach ( (array) $rows as $row ) {
		$label = isset( $row['label'] ) ? trim( (string) $row['label'] ) : '';
		$value = isset( $row['value'] ) ? trim( (string) $row['value'] ) : '';

		if ( '' === $label || '' === $value ) {
			continue;
		}

		$markup[] = sprintf(
			'<strong style="color:#f7f3ee;">%1$s:</strong> %2$s',
			esc_html( $label ),
			esc_html( $value )
		);
	}

	return implode( '<br>', $markup );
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
	$subject    = sprintf(
		'[%s] Neue Anfrage - %s',
		$payload['audit_type_label'],
		$lead_label
	);
	if ( ! empty( $payload['monitor_run_id'] ) ) {
		$subject = hu_monitor_mark_subject( $subject, $payload['monitor_run_id'] );
	}
	$edit_url = admin_url( 'post.php?post=' . $post_id . '&action=edit' );
	$page_url = $payload['page_url'];
	$headers  = [];
	$detail_rows = nexus_get_review_request_detail_rows( $payload );
	$detail_html = nexus_render_review_request_detail_rows_html( $detail_rows );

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

	$lead_meta_parts = [ esc_html( $payload['email'] ) ];

	if ( ! empty( $payload['phone'] ) ) {
		$lead_meta_parts[] = esc_html( (string) $payload['phone'] );
	}

	if ( ! empty( $payload['intake_variant_label'] ) ) {
		$lead_meta_parts[] = esc_html( (string) $payload['intake_variant_label'] );
	}

	$lead_meta_html = implode( '<br>', array_filter( $lead_meta_parts ) );
	if ( ! empty( $payload['linkedin'] ) ) {
		$lead_meta_html .= '<br><a href="' . esc_url( $payload['linkedin'] ) . '" style="color:#d3a98c; text-decoration:none;">LinkedIn</a>';
	}

	$content = sprintf(
		'<table role="presentation" width="100%%" cellspacing="0" cellpadding="0" border="0" style="margin:0 0 20px 0;">
			<tr>
				<td style="padding:0 0 12px 0;">
					<table role="presentation" width="100%%" cellspacing="0" cellpadding="0" border="0" style="border-collapse:separate; border-spacing:0 10px;">
						<tr>
							<td style="width:50%%; padding:14px 16px; border:1px solid rgba(255,255,255,0.08); border-radius:18px; background:rgba(255,255,255,0.03); font-family:Helvetica, Arial, sans-serif;">
								<div style="font-size:11px; letter-spacing:0.08em; text-transform:uppercase; color:#9ea8b2; margin-bottom:6px;">Lead</div>
								<div style="font-size:16px; line-height:1.5; color:#f7f3ee; font-weight:700;">%1$s</div>
								<div style="font-size:14px; line-height:1.6; color:#c5ced7;">%2$s<br>%3$s</div>
							</td>
							<td style="width:50%%; padding:14px 16px; border:1px solid rgba(255,255,255,0.08); border-radius:18px; background:rgba(255,255,255,0.03); font-family:Helvetica, Arial, sans-serif;">
								<div style="font-size:11px; letter-spacing:0.08em; text-transform:uppercase; color:#9ea8b2; margin-bottom:6px;">Audit</div>
								<div style="font-size:16px; line-height:1.5; color:#f7f3ee; font-weight:700;">%4$s</div>
								<div style="font-size:14px; line-height:1.6; color:#c5ced7;">%5$s</div>
							</td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
		<table role="presentation" width="100%%" cellspacing="0" cellpadding="0" border="0" style="margin:0 0 18px 0; border-collapse:collapse;">
			<tr>
				<td style="padding:14px 16px; border:1px solid rgba(255,255,255,0.08); border-radius:18px; background:rgba(255,255,255,0.03); font-family:Helvetica, Arial, sans-serif;">
					<div style="font-size:11px; letter-spacing:0.08em; text-transform:uppercase; color:#9ea8b2; margin-bottom:8px;">Intake</div>
					<div style="font-size:14px; line-height:1.75; color:#c5ced7;">%6$s</div>
				</td>
			</tr>
		</table>
		<table role="presentation" width="100%%" cellspacing="0" cellpadding="0" border="0">
			<tr>
				<td style="padding:0 12px 0 0;">
					<a href="%7$s" style="display:inline-block; padding:14px 18px; border-radius:14px; background:#b46a3c; color:#fff8f3; text-decoration:none; font-family:Helvetica, Arial, sans-serif; font-size:14px; font-weight:700;">Im CRM öffnen</a>
				</td>
				<td>
					<a href="%8$s" style="display:inline-block; padding:14px 18px; border-radius:14px; border:1px solid rgba(255,255,255,0.12); color:#f7f3ee; text-decoration:none; font-family:Helvetica, Arial, sans-serif; font-size:14px; font-weight:700;">Seite ansehen</a>
				</td>
			</tr>
		</table>',
		esc_html( $lead_label ),
		esc_html( $payload['name'] ),
		$lead_meta_html,
		esc_html( $payload['audit_type_label'] ),
		esc_html( sprintf( 'Persönliche Rückmeldung %s', hu_response_promise( 'window' ) ) ),
		$detail_html,
		esc_url( $edit_url ),
		esc_url( $page_url ? $page_url : admin_url( 'post.php?post=' . $post_id . '&action=edit' ) )
	);

	$ads_source_label  = ! empty( $payload['ads_source'] ) ? $payload['ads_source'] : 'Organisch/Direkt';
	$ads_keyword_label = ! empty( $payload['ads_keyword'] ) ? $payload['ads_keyword'] : 'Keines';

	$content .= sprintf(
		'<table role="presentation" width="100%%%%" cellspacing="0" cellpadding="0" border="0" style="margin:18px 0 0 0; border-collapse:separate; border-spacing:0 10px;">
			<tr>
				<td style="padding:14px 16px; border:1px solid rgba(255,255,255,0.08); border-radius:18px; background:rgba(255,255,255,0.03); font-family:Helvetica, Arial, sans-serif;">
					<div style="font-size:11px; letter-spacing:0.08em; text-transform:uppercase; color:#9ea8b2; margin-bottom:8px;">Tracking Info</div>
					<div style="font-size:14px; line-height:1.75; color:#c5ced7;">
						<strong style="color:#f7f3ee;">Quelle:</strong> %1$s<br>
						<strong style="color:#f7f3ee;">Keyword:</strong> %2$s
					</div>
				</td>
			</tr>
		</table>',
		esc_html( $ads_source_label ),
		esc_html( $ads_keyword_label )
	);

	$html = nexus_get_transactional_email_shell(
		[
			'preheader' => 'Neue Audit-Anfrage von ' . $lead_label,
			'eyebrow'   => $payload['audit_type_label'],
			'headline'  => 'Neue Audit-Anfrage',
			'intro'     => 'Ein neuer Lead ist eingegangen. Seite und Intake sind unten kompakt zusammengefasst.',
			'content'   => $content,
			'footer'    => 'Sie können direkt auf diese E-Mail antworten. Reply-To zeigt bereits auf den Lead.',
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
	$subject  = sprintf( '[%s] %s angefragt', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $payload['audit_type_label'] );
	if ( ! empty( $payload['monitor_run_id'] ) ) {
		$subject = hu_monitor_mark_subject( $subject, $payload['monitor_run_id'], true );
	}
	$detail_rows = nexus_get_review_request_detail_rows( $payload );
	$detail_html = nexus_render_review_request_detail_rows_html( $detail_rows );
	$is_order = in_array( $payload['intake_variant'] ?? '', [ 'analyse', 'sofortkontakt' ], true );
	// Der Marktcheck fragt weder Domain noch Seite ab.
	$is_market = 'energy_systems' === ( $payload['intake_variant'] ?? '' );
	$next_step = $is_market ? 'Ich ordne Ihr Angebot, Ihre Region und Ihren Vertrieb ein.' : 'Ich ordne Seite, Angebot und Anfragepfad gegen den nächsten sinnvollen Schritt ein.';
	if ( $is_order ) {
		$next_step = 'Sie bekommen ' . hu_response_promise( 'window' ) . ' einen Starttermin und die Liste der Zugänge, die ich brauche.';
	}

	$content  = sprintf(
		'<table role="presentation" width="100%%" cellspacing="0" cellpadding="0" border="0" style="margin:0 0 20px 0; border-collapse:separate; border-spacing:0 10px;">
			<tr>
				<td style="padding:14px 16px; border:1px solid rgba(255,255,255,0.08); border-radius:18px; background:rgba(255,255,255,0.03); font-family:Helvetica, Arial, sans-serif;">
					<div style="font-size:11px; letter-spacing:0.08em; text-transform:uppercase; color:#9ea8b2; margin-bottom:6px;">Was jetzt passiert</div>
					<div style="font-size:14px; line-height:1.8; color:#c5ced7;">
						<strong style="color:#f7f3ee;">1.</strong> Ihre Anfrage ist angekommen.<br>
						<strong style="color:#f7f3ee;">2.</strong> %2$s<br>
						<strong style="color:#f7f3ee;">3.</strong> Sie erhalten die Rückmeldung per E-Mail.
					</div>
				</td>
			</tr>
			<tr>
				<td style="padding:14px 16px; border:1px solid rgba(255,255,255,0.08); border-radius:18px; background:rgba(255,255,255,0.03); font-family:Helvetica, Arial, sans-serif;">
					<div style="font-size:11px; letter-spacing:0.08em; text-transform:uppercase; color:#9ea8b2; margin-bottom:8px;">Ihre Anfrage</div>
					<div style="font-size:14px; line-height:1.75; color:#c5ced7;">%1$s</div>
				</td>
			</tr>
		</table>
		<p style="margin:0; font-family:Helvetica, Arial, sans-serif; font-size:14px; line-height:1.8; color:#c5ced7;">
			Sie müssen jetzt nichts weiter vorbereiten. Wenn es eine Frist oder laufende Kampagne gibt,
			antworten Sie einfach kurz auf diese E-Mail.
		</p>',
		$detail_html,
		esc_html( $next_step )
	);

	$html = nexus_get_audit_email_shell(
		[
			'preheader' => $is_order ? 'Ihre Anfrage für ' . $payload['audit_type_label'] . ' ist eingegangen.' : 'Ihre Anfrage für den ' . $payload['audit_type_label'] . ' ist eingegangen.',
			'eyebrow'   => $payload['audit_type_label'],
			'headline'  => $is_order ? 'Ihre Anfrage ist angekommen.' : 'Ihr ' . $payload['audit_type_label'] . ' ist angekommen.',
			'intro'     => $is_order ? 'Danke. Ich melde mich ' . hu_response_promise( 'window' ) . '.' : 'Danke. Ich prüfe ' . ( $is_market ? 'Ihre Angaben selbst' : 'die Seite' ) . ' und melde mich ' . hu_response_promise( 'window' ) . ' per E-Mail.',
			'content'   => $content,
			'footer'    => 'Viele Grüße, Haşim Üner',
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
