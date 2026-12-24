<?php
/**
 * Marktcheck intake: lead qualification.
 *
 * Qualifizierung, Antwortfrist und Ergebnisbild. Geladen von review-crm.php.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resolve a best-effort domain from a validated email address.
 *
 * @param string $email Email address.
 * @return string
 */
function nexus_get_review_request_domain_from_email( $email ) {
	$email = sanitize_email( (string) $email );

	if ( '' === $email || ! is_email( $email ) ) {
		return '';
	}

	$parts = explode( '@', $email );
	$host  = strtolower( trim( (string) end( $parts ) ) );

	return sanitize_text_field( $host );
}

/**
 * Check whether an address uses a consumer mailbox provider that cannot
 * identify the submitting business. This is an intake attribute, not a
 * validation rule.
 *
 * @param string $email Email address.
 * @return bool
 */
function nexus_is_review_request_freemail_address( $email ) {
	$domain = nexus_get_review_request_domain_from_email( $email );

	if ( '' === $domain ) {
		return false;
	}

	return 1 === preg_match(
		'/^(?:gmail|gmx|web|t-online|outlook|hotmail|yahoo|icloud|aol|live|mail|googlemail)\.(?:com|de|net|at|ch)$/i',
		$domain
	);
}

/**
 * Compute lead qualification from a validated payload.
 *
 * The current marketcheck gates on an explicit business fit and a named sales
 * owner. The legacy B2B payload did not contain business_fit, so only that
 * payload keeps portal_margin_loss as a compatibility fallback. Empty values
 * outside the B2B flow default to qualified so older submissions are not
 * silently downgraded.
 *
 * @param array $validated Validated payload.
 * @return array{status:string,reason:string}
 */
function nexus_compute_lead_qualification( $validated ) {
	$audit_type   = isset( $validated['audit_type'] ) ? (string) $validated['audit_type'] : '';
	$team         = isset( $validated['sales_team_size'] ) ? (string) $validated['sales_team_size'] : '';
	$business_fit = isset( $validated['business_fit'] ) ? (string) $validated['business_fit'] : '';

	if ( 'no_owner' === $team ) {
		return [ 'status' => 'nurture', 'reason' => 'no_sales_owner' ];
	}

	if ( 'resale_or_short_term' === $business_fit ) {
		return [ 'status' => 'nurture', 'reason' => 'fit_mismatch' ];
	}

	if ( '' !== $business_fit ) {
		return [ 'status' => 'qualified', 'reason' => 'sweet_spot' ];
	}

	if ( 'b2b_system_intake' === $audit_type ) {
		$margin   = isset( $validated['portal_margin_loss'] ) ? (string) $validated['portal_margin_loss'] : '';
		$has_pain = in_array( $margin, [ 'medium', 'high' ], true );

		if ( ! $has_pain ) {
			return [ 'status' => 'nurture', 'reason' => 'no_urgency' ];
		}
	}

	return [ 'status' => 'qualified', 'reason' => 'sweet_spot' ];
}

/**
 * Gesetzliche Feiertage in Niedersachsen: die neun bundesweiten und der
 * Reformationstag. Ohne sie nennt die Bestaetigung nach einer Anfrage an
 * Heiligabend den ersten Weihnachtstag als Termin.
 *
 * @param DateTimeInterface $day Tag in der Zeitzone der Website.
 * @return bool
 */
function nexus_is_public_holiday( DateTimeInterface $day ) {
	if ( in_array( $day->format( 'm-d' ), [ '01-01', '05-01', '10-03', '10-31', '12-25', '12-26' ], true ) ) {
		return true;
	}

	// Ostersonntag nach der gregorianischen Osterformel; easter_date() braucht
	// ext/calendar und ist nicht ueberall vorhanden.
	$year    = (int) $day->format( 'Y' );
	$a       = $year % 19;
	$century = intdiv( $year, 100 );
	$h       = ( 19 * $a + $century - intdiv( $century, 4 ) - intdiv( $century - intdiv( $century + 8, 25 ) + 1, 3 ) + 15 ) % 30;
	$rest    = $year % 100;
	$l       = ( 32 + 2 * ( $century % 4 ) + 2 * intdiv( $rest, 4 ) - $h - $rest % 4 ) % 7;
	$m       = intdiv( $a + 11 * $h + 22 * $l, 451 );
	$n       = $h + $l - 7 * $m + 114;
	$easter  = new DateTimeImmutable( sprintf( '%04d-%02d-%02d', $year, intdiv( $n, 31 ), $n % 31 + 1 ), new DateTimeZone( 'UTC' ) );
	$today   = $day->format( 'Y-m-d' );

	// Karfreitag, Ostermontag, Himmelfahrt, Pfingstmontag.
	foreach ( [ -2, 1, 39, 50 ] as $offset ) {
		if ( $easter->modify( sprintf( '%+d days', $offset ) )->format( 'Y-m-d' ) === $today ) {
			return true;
		}
	}

	return false;
}

/**
 * Compute the SLA deadline for a fresh intake.
 *
 * Die Stundenzahl kommt aus HU_RESPONSE_HOURS — das ist dieselbe Zusage, die
 * hu_response_promise() sichtbar macht, nur als konkretes Datum. Bis 2026-09
 * stand hier eine eigene 48, waehrend die Copy eine andere Frist nannte: die
 * Mail versprach das eine, der berechnete Termin das andere.
 *
 * Weekends and the public holidays in Lower Saxony are skipped: an intake
 * submitted Friday afternoon shifts into Monday afternoon, not Saturday.
 *
 * $hours overrides the working-hour span; the response watchdog uses it to
 * compute its reminder point on the same weekday logic as the promise.
 *
 * @param int|null $now_ts Optional override for the reference timestamp.
 * @param int|null $hours  Optional working hours, defaults to HU_RESPONSE_HOURS.
 * @return array{iso:string,human:string}
 */
function nexus_compute_intake_response_deadline( $now_ts = null, $hours = null ) {
	$tz_string = function_exists( 'wp_timezone_string' ) ? wp_timezone_string() : 'Europe/Berlin';
	try {
		$tz = new DateTimeZone( $tz_string );
	} catch ( Exception $e ) {
		$tz = new DateTimeZone( 'Europe/Berlin' );
	}

	$now = null === $now_ts ? new DateTimeImmutable( 'now', $tz ) : ( new DateTimeImmutable( '@' . (int) $now_ts ) )->setTimezone( $tz );

	$hours_left = null === $hours ? HU_RESPONSE_HOURS : max( 0, (int) $hours );
	$cursor     = $now;
	while ( $hours_left > 0 ) {
		$cursor = $cursor->modify( '+1 hour' );
		$dow    = (int) $cursor->format( 'N' );
		if ( $dow < 6 && ! nexus_is_public_holiday( $cursor ) ) {
			$hours_left--;
		}
	}

	$weekday_map = [
		1 => 'Mo',
		2 => 'Di',
		3 => 'Mi',
		4 => 'Do',
		5 => 'Fr',
		6 => 'Sa',
		7 => 'So',
	];
	$month_map = [
		1 => 'Jan', 2 => 'Feb', 3 => 'Mär', 4 => 'Apr', 5 => 'Mai', 6 => 'Jun',
		7 => 'Jul', 8 => 'Aug', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Dez',
	];

	$human = sprintf(
		'%s, %d. %s, %s Uhr',
		$weekday_map[ (int) $cursor->format( 'N' ) ],
		(int) $cursor->format( 'j' ),
		$month_map[ (int) $cursor->format( 'n' ) ],
		$cursor->format( 'H:i' )
	);

	return [
		'iso'   => $cursor->format( DateTimeInterface::ATOM ),
		'human' => $human,
	];
}

/**
 * Format a request post ID as a public-facing ticket reference.
 *
 * @param int $post_id WordPress post ID.
 * @return string
 */
function nexus_format_intake_ticket_id( $post_id ) {
	$post_id = (int) $post_id;
	if ( $post_id <= 0 ) {
		return '';
	}
	return 'INT-' . $post_id;
}

/**
 * Build the on-page success screen payload tailored to qualification status.
 *
 * The handwritten two-business-day email response remains unchanged — this only varies the
 * immediate post-submit screen so unqualified leads are not pushed into a
 * Cal.com booking that would waste both sides' time.
 *
 * @param array $qualification Result of nexus_compute_lead_qualification().
 * @param array $validated     Validated payload.
 * @param int   $post_id       Stored request post ID (for the public ticket reference).
 * @return array
 */
function nexus_build_qualification_screen( $qualification, $validated, $post_id = 0 ) {
	if ( in_array( $validated['intake_variant'] ?? '', [ 'analyse', 'sofortkontakt' ], true ) ) {
		$deadline = nexus_compute_intake_response_deadline();
		return [
			'status' => $qualification['status'],
			'reason' => $qualification['reason'],
			'headline' => 'Angekommen.',
			'message' => nexus_get_review_request_success_message( $validated ),
			'ticket_id' => nexus_format_intake_ticket_id( $post_id ),
			'response_deadline_iso' => $deadline['iso'],
			'response_deadline_human' => $deadline['human'],
			'proof' => null,
		];
	}
	$first_name = '';
	$name       = isset( $validated['name'] ) ? trim( (string) $validated['name'] ) : '';
	if ( '' !== $name ) {
		$parts      = preg_split( '/\s+/', $name );
		$first_name = is_array( $parts ) && ! empty( $parts ) ? (string) $parts[0] : '';
	}

	$headline = 'Danke' . ( '' !== $first_name ? ', ' . $first_name : '' ) . '.';
	$deadline = nexus_compute_intake_response_deadline();
	$ticket   = nexus_format_intake_ticket_id( $post_id );

	if ( 'qualified' === $qualification['status'] ) {
		return [
			'status'                  => 'qualified',
			'reason'                  => $qualification['reason'],
			'headline'                => $headline,
			'message'                 => 'Ihr Marktcheck ist eingegangen. Ich prüfe Ihre Domain und Region persönlich-händisch und sende den Befund an Ihre geschäftliche E-Mail.',
			'ticket_id'               => $ticket,
			'response_deadline_iso'   => $deadline['iso'],
			'response_deadline_human' => $deadline['human'],
			'proof'                   => [
				'label' => 'Echte Zahlen aus einem laufenden Setup',
				'body'  => sprintf(
					'%1$s — CPL von %2$s auf %3$s in %4$s, Abschlussquote auf %5$s. Gleiche Methode, die für Ihren Betrieb geprüft wird.',
					ucfirst( HU_E3_CASE_LABEL ),
					hu_e3_metric( 'cpl_before' ),
					hu_e3_metric( 'cpl_after' ),
					hu_e3_metric( 'timeframe' ),
					hu_e3_metric( 'sales_conversion' )
				),
			],
		];
	}

	$reason_phrase = 'die aktuellen Angaben weisen auf einen wahrscheinlichen Nicht-Fit hin';
	switch ( $qualification['reason'] ) {
		case 'no_sales_owner':
			$reason_phrase = 'aktuell fehlt eine feste Vertriebsverantwortung, die neue Anfragen verbindlich übernimmt';
			break;
		case 'no_sales_infrastructure':
			$reason_phrase = 'aktuell fehlt eine Vertriebsstruktur, die das System tragen würde';
			break;
		case 'no_urgency':
			$reason_phrase = 'der wirtschaftliche Druck durch Portal-Leads ist aktuell zu gering, damit ein eigenes Anfrage-Asset wirtschaftlich wird';
			break;
		case 'fit_mismatch':
			$reason_phrase = 'die aktuelle Geschäftsausrichtung deutet eher auf Vermittlung oder kurzfristigen Lead-Bedarf hin';
			break;
	}

	return [
		'status'                  => 'nurture',
		'reason'                  => $qualification['reason'],
		'headline'                => $headline,
		'message'                 => 'Ihr Marktcheck ist eingegangen. Ihre Auswahl deutet auf einen wahrscheinlichen Nicht-Fit für ein eigenes Anfrage-Asset über 12–24 Monate hin — ' . $reason_phrase . '. Ich prüfe das persönlich und sende Ihnen trotzdem eine schriftliche Einordnung mit einer konkreten, ehrlichen Alternative. Wenn sich Ihre Situation ändert, können Sie den Marktcheck erneut starten.',
		'ticket_id'               => $ticket,
		'response_deadline_iso'   => $deadline['iso'],
		'response_deadline_human' => $deadline['human'],
		'proof'                   => null,
	];
}
