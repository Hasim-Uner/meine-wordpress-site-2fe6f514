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

	if ( 'client' === $request_type ) {
		return 'Wenn es schneller geht, ziehen wir das Thema direkt in die laufende Priorisierung.';
	}

	if ( 'general' === $request_type ) {
		return 'Wenn ein Termin sinnvoller ist als E-Mail-Pingpong, schlage ich direkt den passenden nächsten Schritt vor.';
	}

	if ( 'audit' === $request_type ) {
		return 'Sie erhalten die Bestätigung und die diagnostische Rückmeldung per E-Mail.';
	}

	if ( 'analysis' === $request_type ) {
		return 'Wenn der Fit klar ist, verdichten wir die Website-Hebel und den sinnvollsten nächsten Schritt sauber.';
	}

	if ( 'project' === $request_type ) {
		return 'Wenn der Fit klar ist, folgt daraus eine saubere Entscheidung: Korrektur, Umsetzung, Weiterentwicklung oder bewusst kein gemeinsamer nächster Schritt.';
	}

	if ( 'ongoing' === $request_type ) {
		return 'Wenn die Zusammenarbeit passt, entsteht daraus planbare Weiterentwicklung statt loses Ticket-Pingpong.';
	}

	return 'Wenn der Fit klar ist, folgt daraus ein sauber umrissener Umsetzungs- oder Optimierungsschritt.';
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
 * Wrap a contact email in the shared branded shell when available.
 *
 * @param array $args Mail shell arguments.
 * @return string
 */
function nexus_get_contact_email_shell( $args = [] ) {
	if ( function_exists( 'nexus_get_transactional_email_shell' ) ) {
		return nexus_get_transactional_email_shell( $args );
	}

	if ( function_exists( 'nexus_get_audit_email_shell' ) ) {
		return nexus_get_audit_email_shell( $args );
	}

	return (string) ( $args['content'] ?? '' );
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

	$subject = nexus_prefix_contact_mail_subject(
		sprintf(
			'[%s] Neue %s - %s',
			wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ),
			$payload['request_type_label'],
			$payload['name']
		),
		$payload['request_type']
	);
	if ( ! empty( $payload['monitor_run_id'] ) ) {
		$subject = '[MONITOR ' . $payload['monitor_run_id'] . '] ' . $subject;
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

	$meta_rows = sprintf(
		'<strong style="color:#f7f3ee;">Anfragetyp:</strong> %1$s<br><strong style="color:#f7f3ee;">Thema:</strong> %2$s',
		esc_html( $payload['request_type_label'] ),
		esc_html( $payload['focus_label'] )
	);

	if ( ! empty( $payload['company'] ) ) {
		$meta_rows .= sprintf(
			'<br><strong style="color:#f7f3ee;">Unternehmen:</strong> %s',
			esc_html( (string) $payload['company'] )
		);
	}

	$energy_summary = nexus_get_energy_scope_summary( $payload );
	if ( '' !== $energy_summary ) {
		$meta_rows .= '<br><strong>Anfragesystem:</strong> ' . esc_html( $energy_summary );
	}

	$scope_summary = nexus_get_website_scope_summary( $payload );
	if ( '' !== $scope_summary ) {
		$meta_rows .= '<br><strong>Website-Umfang:</strong> ' . esc_html( $scope_summary );
	}

	if ( '' !== $payload['timeline_label'] ) {
		$meta_rows .= sprintf(
			'<br><strong style="color:#f7f3ee;">Zeitfenster:</strong> %s',
			esc_html( $payload['timeline_label'] )
		);
	}

	if ( '' !== $payload['budget_label'] ) {
		$meta_rows .= sprintf(
			'<br><strong style="color:#f7f3ee;">Budget:</strong> %s',
			esc_html( $payload['budget_label'] )
		);
	}

	if ( '' !== $payload['website_url'] ) {
		$meta_rows .= sprintf(
			'<br><strong style="color:#f7f3ee;">Website:</strong> <a href="%1$s" style="color:#f7f3ee;">%2$s</a>',
			esc_url( $payload['website_url'] ),
			esc_html( $payload['website_url'] )
		);
	}

	if ( '' !== $payload['linkedin_url'] ) {
		$meta_rows .= sprintf(
			'<br><strong style="color:#f7f3ee;">LinkedIn:</strong> <a href="%1$s" style="color:#f7f3ee;">%2$s</a>',
			esc_url( $payload['linkedin_url'] ),
			esc_html( $payload['linkedin_url'] )
		);
	}

	if ( ! empty( $payload['ad_platforms'] ) ) {
		$meta_rows .= sprintf(
			'<br><strong style="color:#f7f3ee;">Werbeplattformen:</strong> %s',
			esc_html( (string) $payload['ad_platforms'] )
		);
	}

	if ( ! empty( $payload['ad_budget_label'] ) ) {
		$meta_rows .= sprintf(
			'<br><strong style="color:#f7f3ee;">Werbebudget:</strong> %s',
			esc_html( (string) $payload['ad_budget_label'] )
		);
	}

	if ( ! empty( $payload['consent_tool'] ) ) {
		$meta_rows .= sprintf(
			'<br><strong style="color:#f7f3ee;">Consent-Tool:</strong> %s',
			esc_html( (string) $payload['consent_tool'] )
		);
	}

	if ( ! empty( $payload['tracking_setup'] ) ) {
		$meta_rows .= sprintf(
			'<br><strong style="color:#f7f3ee;">Aktuelles Tracking-Setup:</strong><br>%s',
			nl2br( esc_html( (string) $payload['tracking_setup'] ) )
		);
	}

	$attribution_rows = function_exists( 'nexus_get_inquiry_attribution_mail_rows' )
		? nexus_get_inquiry_attribution_mail_rows( $payload )
		: '';

	// Nutzerwerte nie in den sprintf-Formatstring haengen: ein "%" in einer
	// Klick-ID haette die Mail mit einem ValueError abbrechen lassen.
	if ( '' !== $payload['gclid'] ) {
		$attribution_rows .= '<br><strong style="color:#f7f3ee;">GCLID:</strong> ' . esc_html( $payload['gclid'] );
	}

	if ( '' !== $payload['matchtype'] ) {
		$attribution_rows .= '<br><strong style="color:#f7f3ee;">Matchtype:</strong> ' . esc_html( $payload['matchtype'] );
	}

	$crm_note = (int) $contact_id > 0
		? sprintf(
			'<a href="%s" style="color:#f7f3ee;">Im CRM öffnen</a>',
			esc_url( admin_url( 'post.php?post=' . (int) $contact_id . '&action=edit' ) )
		)
		: esc_html( 'Nicht im CRM gespeichert – bitte manuell anlegen.' );

	$content = sprintf(
		'<table role="presentation" width="100%%" cellspacing="0" cellpadding="0" border="0" style="margin:0 0 18px 0; border-collapse:separate; border-spacing:0 10px;">
			<tr>
				<td style="padding:14px 16px; border:1px solid rgba(255,255,255,0.08); border-radius:18px; background:rgba(255,255,255,0.03); font-family:Helvetica, Arial, sans-serif;">
					<div style="font-size:11px; letter-spacing:0.08em; text-transform:uppercase; color:#9ea8b2; margin-bottom:8px;">Kontaktanfrage</div>
					<div style="font-size:14px; line-height:1.75; color:#c5ced7;">
						<strong style="color:#f7f3ee;">Name:</strong> %1$s<br>
						<strong style="color:#f7f3ee;">E-Mail:</strong> %2$s<br>
						%3$s
					</div>
				</td>
			</tr>
			<tr>
				<td style="padding:16px; border:1px solid rgba(255,255,255,0.08); border-radius:18px; background:rgba(255,255,255,0.03); font-family:Helvetica, Arial, sans-serif;">
					<div style="font-size:11px; letter-spacing:0.08em; text-transform:uppercase; color:#9ea8b2; margin-bottom:8px;">Nachricht</div>
					<div style="font-size:14px; line-height:1.85; color:#c5ced7;">%4$s</div>
				</td>
			</tr>
			<tr>
				<td style="padding:14px 16px; border:1px solid rgba(255,255,255,0.08); border-radius:18px; background:rgba(255,255,255,0.03); font-family:Helvetica, Arial, sans-serif;">
					<div style="font-size:11px; letter-spacing:0.08em; text-transform:uppercase; color:#9ea8b2; margin-bottom:8px;">Herkunft</div>
					<div style="font-size:14px; line-height:1.75; color:#c5ced7;">
						%5$s
					</div>
				</td>
			</tr>
			<tr>
				<td style="padding:14px 16px; border:1px solid rgba(255,255,255,0.08); border-radius:18px; background:rgba(255,255,255,0.03); font-family:Helvetica, Arial, sans-serif;">
					<div style="font-size:11px; letter-spacing:0.08em; text-transform:uppercase; color:#9ea8b2; margin-bottom:8px;">CRM</div>
					<div style="font-size:14px; line-height:1.75; color:#c5ced7;">%6$s</div>
				</td>
			</tr>
		</table>',
		esc_html( $payload['name'] ),
		esc_html( $payload['email'] ),
		$meta_rows,
		nl2br( esc_html( $payload['message'] ) ),
		$attribution_rows,
		wp_kses( $crm_note, [ 'a' => [ 'href' => true, 'style' => true ] ] )
	);

	$html = nexus_get_contact_email_shell(
		[
			'preheader' => 'Neue ' . strtolower( $payload['request_type_label'] ) . ' von ' . $payload['name'],
			'eyebrow'   => $payload['request_type_label'],
			'headline'  => 'Neue Anfrage eingegangen',
			'intro'     => 'Eine neue qualifizierte Anfrage ist über die Kontaktseite eingegangen.',
			'content'   => $content,
			'footer'    => 'Sie können direkt auf diese E-Mail antworten. Reply-To zeigt bereits auf die anfragende Person.',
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

	$reply_to  = nexus_get_contact_notification_email();
	$subject   = nexus_prefix_contact_mail_subject(
		sprintf( '[%s] %s eingegangen', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $payload['request_type_label'] ),
		$payload['request_type']
	);
	if ( ! empty( $payload['monitor_run_id'] ) ) {
		$subject = '[MONITOR ' . $payload['monitor_run_id'] . ' · Bestätigung] ' . $subject;
	}
	$meta_rows = sprintf(
		'<strong style="color:#f7f3ee;">Anfragetyp:</strong> %1$s<br><strong style="color:#f7f3ee;">Thema:</strong> %2$s',
		esc_html( $payload['request_type_label'] ),
		esc_html( $payload['focus_label'] )
	);

	$energy_summary = nexus_get_energy_scope_summary( $payload );
	if ( '' !== $energy_summary ) {
		$meta_rows .= '<br><strong>Anfragesystem:</strong> ' . esc_html( $energy_summary );
	}

	$scope_summary = nexus_get_website_scope_summary( $payload );
	if ( '' !== $scope_summary ) {
		$meta_rows .= '<br><strong>Website-Umfang:</strong> ' . esc_html( $scope_summary );
	}

	if ( '' !== $payload['timeline_label'] ) {
		$meta_rows .= sprintf(
			'<br><strong style="color:#f7f3ee;">Zeitfenster:</strong> %s',
			esc_html( $payload['timeline_label'] )
		);
	}

	if ( '' !== $payload['budget_label'] ) {
		$meta_rows .= sprintf(
			'<br><strong style="color:#f7f3ee;">Budget:</strong> %s',
			esc_html( $payload['budget_label'] )
		);
	}

	// Freitext (Name, Nachricht, URLs) bleibt bewusst draussen: Die Bestaetigung
	// geht an eine ungepruefte Adresse und darf kein Relay fuer fremde Inhalte sein.
	$content = sprintf(
		'<table role="presentation" width="100%%" cellspacing="0" cellpadding="0" border="0" style="margin:0 0 18px 0; border-collapse:separate; border-spacing:0 10px;">
			<tr>
				<td style="padding:14px 16px; border:1px solid rgba(255,255,255,0.08); border-radius:18px; background:rgba(255,255,255,0.03); font-family:Helvetica, Arial, sans-serif;">
					<div style="font-size:11px; letter-spacing:0.08em; text-transform:uppercase; color:#9ea8b2; margin-bottom:8px;">Was jetzt passiert</div>
					<div style="font-size:14px; line-height:1.8; color:#c5ced7;">
						<strong style="color:#f7f3ee;">1.</strong> Ihre Nachricht ist sauber eingegangen.<br>
						<strong style="color:#f7f3ee;">2.</strong> Sie erhalten ' . esc_html( hu_response_promise( 'window' ) ) . ' eine händisch geprüfte, persönliche Rückmeldung.<br>
						<strong style="color:#f7f3ee;">3.</strong> %1$s
					</div>
				</td>
			</tr>
			<tr>
				<td style="padding:14px 16px; border:1px solid rgba(255,255,255,0.08); border-radius:18px; background:rgba(255,255,255,0.03); font-family:Helvetica, Arial, sans-serif;">
					<div style="font-size:11px; letter-spacing:0.08em; text-transform:uppercase; color:#9ea8b2; margin-bottom:8px;">Ihre Angaben</div>
					<div style="font-size:14px; line-height:1.8; color:#c5ced7;">
						%2$s
					</div>
				</td>
			</tr>
		</table>',
		esc_html( nexus_get_contact_confirmation_step_three( $payload['request_type'] ) ),
		$meta_rows
	);

	$html = nexus_get_contact_email_shell(
		[
			'preheader' => 'Ihre Anfrage ist eingegangen.',
			'eyebrow'   => $payload['request_type_label'],
			'headline'  => 'Ihre Anfrage ist eingegangen.',
			'intro'     => 'Danke. Ich prüfe Ihre Angaben persönlich und melde mich zeitnah zurück.',
			'content'   => $content,
			'footer'    => 'Viele Grüße, Haşim Üner',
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
