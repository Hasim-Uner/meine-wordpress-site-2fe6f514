<?php
/** Execute real endpoint, validation, CRM and mail-building code with isolated WP boundaries. */
require __DIR__ . '/intake-wordpress-doubles.php';
foreach ( [ 'canon/messaging-canon', 'canon/pricing-canon', 'canon/e3-proof-canon', 'crm', 'fahrplan', 'intake-spam-guard', 'contact-page', 'whitelabel-request', 'review-crm', 'blog-notify' ] as $module ) {
	require __DIR__ . '/../../blocksy-child/inc/' . $module . '.php';
}
function check( $condition, $message ) { if ( ! $condition ) throw new RuntimeException( $message ); }
function run_case( $name, $callback ) { intake_reset(); $callback(); echo "PASS $name\n"; }
function call_intake( $kind, $payload ) {
	$callbacks = [ 'contact' => 'nexus_handle_contact_request_submission', 'whitelabel' => 'hu_handle_whitelabel_request_submission', 'marketcheck' => 'nexus_handle_review_request_submission', 'blog' => 'nexus_handle_blog_subscribe_submission' ];
	return $callbacks[ $kind ]( new WP_REST_Request( $payload ) );
}
$contact = [ 'name' => 'Fixture Person', 'email' => 'fixture@example.test', 'request_type' => 'project', 'focus' => 'tracking', 'message' => 'Bitte das bestehende Tracking prüfen.', 'consent' => '1', 'form_elapsed_ms' => 45000 ];
$whitelabel = [ 'email' => 'fixture@example.test', 'task' => 'Bitte das bestehende Tracking prüfen.', 'case' => 'angebotsphase', 'form_elapsed_ms' => 45000 ];
$marketcheck = [ 'intake_variant' => 'energy_systems', 'audit_type' => 'b2b_system_intake', 'solution_focus' => 'photovoltaik', 'business_fit' => 'founder_led_regional', 'sales_team_size' => 'one', 'project_timing' => 'sofort', 'name' => 'Fixture Person', 'company' => 'Fixture GmbH', 'position' => 'Inhaber', 'email' => 'fixture@example.test', 'postal_code' => '30159', 'consent_privacy' => 'accepted', 'form_elapsed_ms' => 45000 ];
$blog = [ 'email' => 'fixture@example.test', 'nonce' => 'fixture-nonce', 'form_elapsed_ms' => 45000 ];

foreach ( [ 'contact' => $contact, 'whitelabel' => $whitelabel ] as $kind => $payload ) {
	foreach ( [ false, true ] as $storage_fail ) {
		foreach ( [ false, true ] as $internal_mail ) {
			foreach ( [ false, true ] as $confirmation_mail ) {
				run_case( "$kind storage_fail=$storage_fail internal=$internal_mail confirmation=$confirmation_mail", static function () use ( $kind, $payload, $storage_fail, $internal_mail, $confirmation_mail ) {
					intake_reset( compact( 'storage_fail', 'internal_mail', 'confirmation_mail' ) );
					$r = call_intake( $kind, $payload );
					$success = ! $storage_fail || $internal_mail;
					check( $r->data['ok'] === $success && $r->status === ( $success ? 201 : 500 ), 'CRM OR mail acceptance contract' );
					check( count( $GLOBALS['intake_test']['posts'] ) === ( $storage_fail ? 0 : 1 ), 'Expected stored contacts' );
					check( count( $GLOBALS['intake_test']['mails'] ) === ( $success ? 2 : 1 ), 'Confirmation only after acceptance' );
					check( $GLOBALS['intake_test']['events'][0] === 'insert:nexus_contact', 'Storage precedes mail' );
					if ( $success && ! $internal_mail ) {
						$internal_failures = array_filter( nexus_get_recent_lead_notification_failures(), static fn( $failure ) => 'internal' === $failure['kind'] );
						check( count( $internal_failures ) === 1, 'Existing internal notification failure notice retained' );
						check( get_post_meta( 1, '_nexus_contact_notification_failed_at' ) > 0, 'Failure recorded on contact' );
					}
					if ( 'contact' === $kind ) {
						$confirmation_failures = array_filter( nexus_get_recent_lead_notification_failures(), static fn( $failure ) => 'confirmation' === $failure['kind'] );
						check( count( $confirmation_failures ) === ( $success && ! $confirmation_mail ? 1 : 0 ), 'Confirmation failure is recorded only after an accepted contact request' );
						if ( $success ) {
							check( $confirmation_mail === $r->data['confirmationSent'], 'Response reports transport acceptance of the confirmation' );
							check( str_contains( $r->data['message'], 'Bestätigungs-E-Mail konnte gerade nicht gesendet werden' ) === ! $confirmation_mail, 'Accepted lead receives appropriate copy when confirmation mail fails' );
							check( ! str_contains( $r->data['message'], 'erneut' ), 'Confirmation failure does not ask for a duplicate enquiry' );
							if ( ! $storage_fail ) {
								check( ( get_post_meta( 1, '_nexus_contact_confirmation_failed_at' ) > 0 ) === ! $confirmation_mail, 'Confirmation marker on contact remains distinct from internal-mail failures' );
								$failed_confirmations = array_filter( $GLOBALS['intake_test']['activities'], static fn( $activity ) => 'request_confirmation' === $activity['type'] && 'failed' === $activity['status'] );
								check( count( $failed_confirmations ) === ( $confirmation_mail ? 0 : 1 ), 'Failed confirmation remains visible in the contact timeline' );
							}
						}
					}
					if ( $kind === 'contact' && $storage_fail && $internal_mail ) check( $r->data['contactId'] === 0, 'Mail fallback has no CRM id' );
				} );
			}
		}
	}
	foreach ( [ true, false ] as $storage_fail ) {
		run_case( "$kind missing internal recipient, storage_fail=$storage_fail", static function () use ( $kind, $payload, $storage_fail ) {
			intake_reset( [ 'recipient' => '', 'storage_fail' => $storage_fail ] );
			$r = call_intake( $kind, $payload );
			check( $r->data['ok'] === ! $storage_fail, 'Missing recipient preserves CRM fallback' );
		} );
	}
}

foreach ( [ 'contact' => $contact, 'whitelabel' => $whitelabel, 'marketcheck' => $marketcheck ] as $kind => $payload ) {
	foreach ( [ 'jürgen@example.test', 'max,muster@example.test' ] as $address ) {
		run_case( "$kind rejects $address instead of writing to someone else", static function () use ( $kind, $payload, $address ) {
			$payload['email'] = $address;
			$r = call_intake( $kind, $payload );
			check( 400 === $r->status && 'invalid_email' === $r->data['error_code'], 'Address is refused, not altered' );
			check( ! $GLOBALS['intake_test']['mails'], 'No mail leaves' );
		} );
	}
}

run_case( 'internal reading aid measures ad budget only for campaign management', static function () {
	$request = [ 'request_type' => 'project', 'ad_budget' => 'under_1000' ];
	check( str_contains( hu_fahrplan_einordnung( $request + [ 'focus' => 'kampagnen' ] ), 'Werbebudget' ), 'Campaign request is measured' );
	check( ! str_contains( hu_fahrplan_einordnung( $request + [ 'focus' => 'tracking' ] ), 'Betreuung' ), 'Tracking request is not' );
} );

run_case( 'promised reply date skips public holidays', static function () {
	foreach ( [ '2026-12-25', '2027-01-01', '2027-03-26', '2027-03-29', '2027-05-06' ] as $holiday ) {
		check( nexus_is_public_holiday( new DateTimeImmutable( $holiday ) ), "$holiday is a holiday" );
	}
	check( ! nexus_is_public_holiday( new DateTimeImmutable( '2026-12-28' ) ), 'The Monday after Christmas is a working day' );
} );

foreach ( [ 'contact' => $contact, 'whitelabel' => $whitelabel, 'marketcheck' => $marketcheck, 'blog' => $blog ] as $kind => $payload ) {
	run_case( "$kind spam too fast", static function () use ( $kind, $payload ) {
		$payload['form_elapsed_ms'] = 900;
		$r = call_intake( $kind, $payload );
		check( $r->status === 200 && $r->data['ok'] === true, 'Fast bot is acknowledged silently' );
		check( ! $GLOBALS['intake_test']['events'], 'Fast bot has no storage or mail' );
		check( 1 === array_sum( end( $GLOBALS['intake_test']['options'][ NEXUS_SPAM_STATS_OPTION ] ) ), 'Fast bot is counted' );
	} );
	run_case( "$kind spam keyword in email", static function () use ( $kind, $payload ) {
		$payload['email'] = 'best-casino-bonus@example.test';
		$r = call_intake( $kind, $payload );
		check( $r->status === 200 && $r->data['ok'] === true && ! $GLOBALS['intake_test']['events'], 'Keyword spam is dropped silently' );
	} );
}
foreach ( [ 'contact' => [ $contact, 'message' ], 'whitelabel' => [ $whitelabel, 'task' ] ] as $kind => list( $payload, $field ) ) {
	foreach ( [ 'cyrillic' => 'Привет, хороший сайт', 'han' => 'Projekt · 漢字', 'links' => 'see https://a.example and https://b.example', 'markup' => '[url=https://a.example]x[/url]', 'keyword' => 'Best online Casino bonus' ] as $label => $text ) {
		run_case( "$kind spam $label", static function () use ( $kind, $payload, $field, $text ) {
			$payload[ $field ] = $text;
			$payload['form_elapsed_ms'] = 45000;
			$r = call_intake( $kind, $payload );
			check( $r->status === 200 && $r->data['ok'] === true && ! $GLOBALS['intake_test']['events'], 'Content spam is dropped silently' );
		} );
	}
	run_case( "$kind real enquiry with middle dot, one link and umlauts passes", static function () use ( $kind, $payload, $field ) {
		$payload[ $field ] = 'Relaunch · Unsere Seite https://firma.example lädt langsam, Anfragen über das Formular gehen verloren. Können Sie das prüfen?';
		$payload['form_elapsed_ms'] = 64000;
		$r = call_intake( $kind, $payload );
		check( 201 === $r->status && true === $r->data['ok'], 'Legitimate enquiry still accepted' );
	} );
}
run_case( 'missing timing is dropped silently', static function () use ( $contact ) {
	unset( $contact['form_elapsed_ms'] );
	$r = call_intake( 'contact', $contact );
	check( $r->status === 200 && $r->data['ok'] === true && ! $GLOBALS['intake_test']['events'], 'Direct REST posts without timing are dropped' );
	check( 1 === ( end( $GLOBALS['intake_test']['options'][ NEXUS_SPAM_STATS_OPTION ] )['contact:no_timing'] ?? 0 ), 'Missing timing is counted' );
} );
run_case( 'spamming ip is muted after strike limit without further writes', static function () use ( $contact ) {
	$spam = $contact;
	$spam['message'] = 'Привет, хороший сайт';
	for ( $i = 0; $i < NEXUS_SPAM_IP_STRIKES; $i++ ) {
		call_intake( 'contact', $spam );
	}
	$stats = end( $GLOBALS['intake_test']['options'][ NEXUS_SPAM_STATS_OPTION ] );
	check( NEXUS_SPAM_IP_STRIKES === ( $stats['contact:script'] ?? 0 ), 'Strikes up to the limit are counted' );
	check( 1 === ( $stats['contact:ip_muted'] ?? 0 ), 'Muting is recorded once' );
	$options_before    = $GLOBALS['intake_test']['options'];
	$transients_before = $GLOBALS['intake_test']['transients'];
	$r = call_intake( 'contact', $spam );
	check( $r->status === 200 && $r->data['ok'] === true && ! $GLOBALS['intake_test']['events'], 'Muted ip is acknowledged silently' );
	check( $options_before === $GLOBALS['intake_test']['options'] && $transients_before === $GLOBALS['intake_test']['transients'], 'Muted ip causes no writes' );
	$r = call_intake( 'contact', $contact );
	check( $r->status === 200 && ! $GLOBALS['intake_test']['events'], 'Muted ip cannot submit for the rest of the hour' );
	$_SERVER['REMOTE_ADDR'] = '198.51.100.7';
	$r = call_intake( 'contact', $contact );
	check( 201 === $r->status, 'Other ips are unaffected' );
} );
run_case( 'single spam hit does not mute the ip', static function () use ( $contact ) {
	$spam = $contact;
	$spam['message'] = 'Best online Casino bonus';
	call_intake( 'contact', $spam );
	$r = call_intake( 'contact', $contact );
	check( 201 === $r->status, 'Real enquiry after one false hit still passes' );
} );
run_case( 'whitelabel link in timeframe is dropped silently', static function () use ( $whitelabel ) {
	$whitelabel['task']      = 'look here: https://search.example/abc';
	$whitelabel['timeframe'] = 'https://search.example/abc';
	$r = call_intake( 'whitelabel', $whitelabel );
	check( $r->status === 200 && $r->data['ok'] === true && ! $GLOBALS['intake_test']['events'], 'Link in timeframe is spam' );
} );

foreach ( [ 'contact' => $contact, 'whitelabel' => $whitelabel, 'marketcheck' => $marketcheck, 'blog' => $blog ] as $kind => $payload ) {
	run_case( "$kind honeypot", static function () use ( $kind, $payload ) {
		$payload[ $kind === 'blog' ? 'website' : 'company_website' ] = 'bot';
		$r = call_intake( $kind, $payload );
		check( $r->status === 200 && $r->data['ok'] === true, 'Honeypot acknowledges' );
		check( ! $GLOBALS['intake_test']['events'], 'Honeypot has no storage or mail' );
	} );
	run_case( "$kind rate limit", static function () use ( $kind, $payload ) {
		$prefix = $kind === 'marketcheck' ? 'nexus_review_rl_' : ( $kind === 'blog' ? 'nexus_blog_notify_rl_' : 'nexus_contact_rl_' );
		set_transient( $prefix . md5( '192.0.2.1' . gmdate( 'YmdH' ) ), 10, HOUR_IN_SECONDS );
		$r = call_intake( $kind, $payload );
		check( $r->status === 429 && $r->data['ok'] === false && ! $GLOBALS['intake_test']['events'], 'Rate limit rejects before side effects' );
	} );
	run_case( "$kind invalid email", static function () use ( $kind, $payload ) {
		$payload['email'] = 'invalid';
		$r = call_intake( $kind, $payload );
		check( $r->status === 400 && $r->data['ok'] === false && ! $GLOBALS['intake_test']['events'], 'Validation rejects before side effects' );
	} );
}

$invalid_contact = [
	'missing_name' => [ 'name' => '' ], 'missing_request_type' => [ 'request_type' => 'unknown' ],
	'invalid_website' => [ 'website_url' => 'https://' ], 'invalid_linkedin' => [ 'linkedin_url' => 'https://' ],
	'missing_focus' => [ 'focus' => '' ], 'invalid_focus_type' => [ 'focus' => 'question' ],
	'invalid_timeline' => [ 'timeline' => 'unknown' ], 'invalid_budget' => [ 'budget' => 'unknown' ],
	'invalid_ad_budget' => [ 'ad_budget' => 'unknown' ], 'message_too_short' => [ 'message' => 'short' ], 'missing_consent' => [ 'consent' => '' ],
];
foreach ( $invalid_contact as $code => $changes ) {
	run_case( "contact validation $code", static function () use ( $contact, $code, $changes ) {
		$r = call_intake( 'contact', array_merge( $contact, $changes ) );
		check( $r->status === 400 && $r->data['error_code'] === $code && ! $GLOBALS['intake_test']['events'], 'Correct field error without side effects' );
	} );
}
run_case( 'landingpage project reaches CRM, activity and both mails', static function () use ( $contact ) {
	$p = array_merge( $contact, [
		'focus' => 'landingpage',
		'message' => 'Ein Beratungsangebot für Unternehmen, Besucher aus Google Ads, Start im November.',
	] );
	$v = nexus_validate_contact_request_payload( $p );
	check( ! is_wp_error( $v ) && 'WordPress-Landingpage für ein Angebot' === $v['focus_label'], 'Landingpage receives its central backend label' );
	$r = call_intake( 'contact', $p );
	check( 201 === $r->status && true === $r->data['ok'], 'Landingpage project accepted by the existing endpoint' );
	check( 'landingpage' === get_post_meta( 1, '_nexus_contact_focus' ) && $v['focus_label'] === get_post_meta( 1, '_nexus_contact_focus_label' ), 'Landingpage focus and label persisted in CRM' );
	check( 'project_request' === get_post_meta( 1, '_nexus_contact_source' ) && 1 === get_post_meta( 1, '_nexus_contact_consent_contact_request' ), 'Existing source and consent retained' );
	check( $p['message'] === get_post_meta( 1, '_nexus_contact_message' ) && str_contains( nexus_get_contact_request_activity_summary( $v ), $v['focus_label'] ), 'Briefing and focus retained for follow-up' );
	check( 2 === count( $GLOBALS['intake_test']['mails'] ), 'Internal notification and confirmation built' );
	foreach ( $GLOBALS['intake_test']['mails'] as $mail ) {
		check( str_contains( $mail['body'], $v['focus_label'] ), 'Both mails carry the landingpage label' );
	}
	$with_briefing = array_filter( $GLOBALS['intake_test']['mails'], static fn( $mail ) => str_contains( $mail['body'], $p['message'] ) );
	check( 1 === count( $with_briefing ), 'Only the internal mail carries the briefing; the confirmation echoes no free text' );
} );
run_case( 'confirmations echo no submitted free text (relay guard)', static function () use ( $contact, $whitelabel ) {
	$marker = 'RELAYMARKER';
	foreach ( [
		'contact'    => array_merge( $contact, [ 'name' => 'Fixture ' . $marker, 'message' => 'Bitte prüfen ' . $marker . ' danke.' ] ),
		'whitelabel' => array_merge( $whitelabel, [ 'task' => 'Bitte prüfen ' . $marker . ' danke.', 'timeframe' => 'nächste Woche ' . $marker ] ),
	] as $kind => $payload ) {
		intake_reset();
		$r = call_intake( $kind, $payload );
		check( 201 === $r->status && 2 === count( $GLOBALS['intake_test']['mails'] ), "$kind accepted with both mails" );
		$echoing = array_filter( $GLOBALS['intake_test']['mails'], static fn( $mail ) => str_contains( $mail['body'], $marker ) );
		check( 1 === count( $echoing ), "$kind: free text appears only in the internal mail" );
		$confirmation = array_values( array_filter( $GLOBALS['intake_test']['mails'], static fn( $mail ) => 'fixture@example.test' === $mail['to'] ) );
		check( 1 === count( $confirmation ) && ! str_contains( $confirmation[0]['body'], $marker ), "$kind: confirmation to the submitted address carries no free text" );
	}
} );
foreach ( [ 'audit', 'analysis', 'implementation', 'ongoing', 'general', 'client' ] as $request_type ) {
	run_case( "landingpage rejects request type $request_type", static function () use ( $contact, $request_type ) {
		$r = call_intake( 'contact', array_merge( $contact, [ 'focus' => 'landingpage', 'request_type' => $request_type ] ) );
		check( 400 === $r->status && 'invalid_focus_type' === $r->data['error_code'] && ! $GLOBALS['intake_test']['events'], 'Landingpage is only a project focus; invalid combinations have no side effects' );
	} );
}
run_case( 'takeover product reaches CRM, activity and both mails', static function () use ( $contact ) {
    $p = array_merge( $contact, [ 'focus' => 'takeover', 'message' => 'Unsere bestehende Website soll nach Ende der Betreuung übernommen werden.' ] );
    $r = call_intake( 'contact', $p );
    check( 201 === $r->status && true === $r->data['ok'], 'Takeover project accepted by existing contact endpoint' );
    check( 'takeover' === get_post_meta( 1, '_nexus_contact_focus' ) && 'WordPress-Übernahme-Check' === get_post_meta( 1, '_nexus_contact_focus_label' ), 'Product focus persisted in CRM' );
    check( str_contains( nexus_get_contact_request_activity_summary( nexus_validate_contact_request_payload( $p ) ), 'WordPress-Übernahme-Check' ), 'Activity retains the takeover product' );
    check( 2 === count( $GLOBALS['intake_test']['mails'] ), 'Internal notification and customer confirmation built' );
    foreach ( $GLOBALS['intake_test']['mails'] as $mail ) {
        check( str_contains( $mail['body'], 'WordPress-Übernahme-Check' ), 'Mail carries the takeover focus' );
    }
    check( 1 === count( array_filter( $GLOBALS['intake_test']['mails'], static fn( $mail ) => str_contains( $mail['body'], $p['message'] ) ) ), 'Only the internal mail carries the briefing' );
} );
foreach ( [ 'audit', 'analysis', 'implementation', 'ongoing', 'general', 'client' ] as $request_type ) {
    run_case( "takeover rejects request type $request_type", static function () use ( $contact, $request_type ) {
        $r = call_intake( 'contact', array_merge( $contact, [ 'focus' => 'takeover', 'request_type' => $request_type ] ) );
        check( 400 === $r->status && 'invalid_focus_type' === $r->data['error_code'] && ! $GLOBALS['intake_test']['events'], 'Invalid takeover type has no side effects' );
    } );
}
run_case( 'assessment URL required, optional goal, canonical mail prefix', static function () use ( $contact ) {
	$p = array_merge( $contact, [ 'request_type' => 'ersteinschaetzung', 'focus' => 'ersteinschaetzung', 'message' => '' ] );
	$r = call_intake( 'contact', $p );
	check( $r->status === 400 && $r->data['error_code'] === 'missing_website', 'Assessment needs URL' );
	$p['website_url'] = 'https://example.test/';
	$r = call_intake( 'contact', $p );
	check( $r->data['ok'] === true, 'Empty assessment goal remains valid' );
	check( get_post_meta( 1, '_nexus_contact_source' ) === 'general_inquiry', 'Existing assessment source unchanged' );
	foreach ( $GLOBALS['intake_test']['mails'] as $mail ) check( strpos( $mail['subject'], hu_first_assessment_text( 'subject_prefix' ) ) === 0, 'Experiment prefix unchanged' );
} );
foreach ( array_merge( array_keys( hu_whitelabel_request_cases() ), [ 'unbekannt' ] ) as $case ) {
	run_case( "whitelabel case $case", static function () use ( $whitelabel, $case ) {
		$r        = call_intake( 'whitelabel', array_merge( $whitelabel, [ 'case' => $case ] ) );
		$expected = isset( hu_whitelabel_request_cases()[ $case ] ) ? $case : 'aufgabe';
		$texts    = hu_whitelabel_request_cases()[ $expected ];
		check( $r->status === 201 && $r->data['case'] === $expected, 'Unknown case falls back to aufgabe' );
		check( $r->data['message'] === sprintf( $texts['reply'], hu_response_promise( 'window' ) ), 'Reply follows case' );
		check( strpos( $GLOBALS['intake_test']['mails'][0]['subject'], $texts['label'] ) !== false, 'Internal subject names case' );
		check( strpos( $GLOBALS['intake_test']['mails'][1]['body'], esc_html( $texts['next'] ) ) !== false, 'Confirmation names next step' );
	} );
}
foreach ( [ 'missing_task' => [ 'task' => '' ], 'invalid_access' => [ 'access' => 'unknown' ] ] as $code => $changes ) {
	run_case( "whitelabel validation $code", static function () use ( $whitelabel, $code, $changes ) {
		$r = call_intake( 'whitelabel', array_merge( $whitelabel, $changes ) );
		check( $r->status === 400 && $r->data['error_code'] === $code && ! $GLOBALS['intake_test']['events'], 'White-Label validation before side effects' );
	} );
}
foreach ( [ 'unsupported_contract_version' => [ 'contract_version' => 'unknown' ], 'missing_consent_privacy' => [ 'consent_privacy' => '' ] ] as $code => $changes ) {
	run_case( "marketcheck validation $code", static function () use ( $marketcheck, $code, $changes ) {
		$r = call_intake( 'marketcheck', array_merge( $marketcheck, $changes ) );
		check( $r->status === 400 && $r->data['error_code'] === $code && ! $GLOBALS['intake_test']['events'], 'Marketcheck validation before side effects' );
	} );
}
run_case( 'marketcheck freemail is accepted and flagged', static function () use ( $marketcheck ) {
	$payload          = $marketcheck;
	$payload['email'] = 'fixture@gmx.de';
	$r                = call_intake( 'marketcheck', $payload );
	check( 201 === $r->status && true === $r->data['ok'], 'Freemail is accepted' );
	check( 1 === get_post_meta( 1, '_nexus_review_email_freemail' ), 'Freemail attribute persisted' );
	check( '' === get_post_meta( 1, '_nexus_review_domain' ), 'Provider is not stored as business domain' );
} );
$order_base = [
	'company' => 'TEST Fixture GmbH', 'email' => 'fixture@gmx.de', 'phone' => '0301234567',
	'request_sources' => [ 'aroundhome', 'eigene_website' ], 'consent_privacy' => 'accepted',
	'company_website' => '', 'contract_version' => nexus_get_review_request_contract_version(), 'form_elapsed_ms' => 45000,
];
run_case( 'sofortkontakt order reaches audit endpoint and persists variant', static function () use ( $order_base ) {
	$payload = array_merge( $order_base, [
		'intake_variant' => 'sofortkontakt', 'audit_type' => 'sofortkontakt_setup',
		'lead_volume' => '20_50', 'lead_destination' => 'crm', 'crm_name' => 'TEST CRM',
		'callback_name' => 'TEST Fixture Person', 'callback_mobile' => '01761234567', 'desired_start' => 'diese_woche',
	] );
	$r = call_intake( 'marketcheck', $payload );
	check( 201 === $r->status && true === $r->data['ok'], 'Setup accepted' );
	check( 'sofortkontakt' === get_post_meta( 1, '_nexus_review_intake_variant' ), 'Setup variant persisted' );
	check( 'TEST CRM' === get_post_meta( 1, '_nexus_review_order_crm_name' ), 'Setup details persisted' );
	check( 1 === get_post_meta( 1, '_nexus_review_email_freemail' ), 'Freemail marked' );
	check( 2 === count( $GLOBALS['intake_test']['mails'] ), 'Internal and confirmation mail sent' );
	check( 'Angekommen. Ich melde mich ' . hu_response_promise( 'window' ) . '.' === $r->data['message'], 'Canonical response promise' );
} );
run_case( 'analyse order reaches audit endpoint and persists variant', static function () use ( $order_base ) {
	$payload = array_merge( $order_base, [
		'intake_variant' => 'analyse', 'audit_type' => 'anfragesystem_analyse',
		'page_url' => 'https://example.test/', 'analysis_question' => 'TEST Anfrageweg prüfen', 'crm_name' => 'TEST CRM',
	] );
	$r = call_intake( 'marketcheck', $payload );
	check( 201 === $r->status && true === $r->data['ok'], 'Analysis accepted' );
	check( 'analyse' === get_post_meta( 1, '_nexus_review_intake_variant' ), 'Analysis variant persisted' );
	check( 'TEST Anfrageweg prüfen' === get_post_meta( 1, '_nexus_review_order_analysis_question' ), 'Analysis question persisted' );
	check( 2 === count( $GLOBALS['intake_test']['mails'] ), 'Internal and confirmation mail sent' );
} );
run_case( 'order variants reject missing consent and invalid sources', static function () use ( $order_base ) {
	$payload = array_merge( $order_base, [ 'intake_variant' => 'analyse', 'page_url' => 'https://example.test/', 'request_sources' => [ 'unknown' ] ] );
	$r = call_intake( 'marketcheck', $payload );
	check( 400 === $r->status && 'invalid_request_sources' === $r->data['error_code'], 'Unknown source rejected' );
	$payload['request_sources'] = [ 'daa' ];
	$payload['consent_privacy'] = '';
	$r = call_intake( 'marketcheck', $payload );
	check( 400 === $r->status && 'missing_consent_privacy' === $r->data['error_code'], 'Consent required' );
	check( ! $GLOBALS['intake_test']['events'], 'Rejected order writes nothing' );
} );
run_case( 'blog stale nonce', static function () use ( $blog ) {
	$blog['nonce'] = 'expired';
	$r = call_intake( 'blog', $blog );
	check( $r->status === 400 && ! $GLOBALS['intake_test']['events'], 'Expired nonce retains current rejection contract' );
} );
run_case( 'contact consent, attribution, source and repeated activity', static function () use ( $contact ) {
	$p = $contact + [ 'landing_page_url' => 'https://example.test/kontakt/?utm_source=fixture', 'referrer_url' => 'https://referrer.test/path?private=1', 'ads_source' => 'fixture', 'referral_source' => 'empfehlung' ];
	call_intake( 'contact', $p );
	call_intake( 'contact', $p );
	check( count( $GLOBALS['intake_test']['posts'] ) === 1 && count( $GLOBALS['intake_test']['activities'] ) === 2, 'Email upsert is not request deduplication' );
	check( get_post_meta( 1, '_nexus_contact_consent_contact_request' ) === 1, 'Consent retained' );
	check( get_post_meta( 1, '_nexus_contact_source' ) === 'project_request', 'Source retained' );
	check( in_array( 'project_request', nexus_get_contact_segments( 1 ), true ), 'Segment retained' );
	check( get_post_meta( 1, '_nexus_contact_ads_source' ) === 'fixture', 'Attribution retained' );
	check( get_post_meta( 1, '_nexus_contact_referrer_url' ) === 'https://referrer.test/path', 'Referrer query removed' );
} );
run_case( 'Hannover origin fields reach CRM and notification without URL query data', static function () use ( $contact ) {
	$origin = [
		'landing_page_url' => 'https://example.test/kontakt/?type=project&private=discard',
		'entry_page_url' => 'https://example.test/wordpress-agentur-hannover/?private=discard#woocommerce',
		'previous_internal_url' => 'https://example.test/wordpress-agentur-hannover/?private=discard',
		'referrer_url' => 'https://referrer.test/article?private=discard#fragment',
		'ads_source' => 'linkedin', 'utm_medium' => 'organic', 'utm_campaign' => 'hannover',
	];
	$r = call_intake( 'contact', array_merge( $contact, [ 'focus' => 'implementation_scope' ], $origin ) );
	check( 201 === $r->status && true === $r->data['ok'], 'Origin-bearing test inquiry accepted' );
	check( 'project_request' === get_post_meta( 1, '_nexus_contact_source' ), 'Existing source contract retained' );
	check( 'https://example.test/kontakt/' === get_post_meta( 1, '_nexus_contact_landing_page_url' ), 'Form URL stored without query' );
	check( 'https://example.test/wordpress-agentur-hannover/' === get_post_meta( 1, '_nexus_contact_entry_page_url' ), 'Entry URL stored without query or fragment' );
	check( 'https://example.test/wordpress-agentur-hannover/' === get_post_meta( 1, '_nexus_contact_previous_page_url' ), 'Known internal page retained' );
	check( 'https://referrer.test/article' === get_post_meta( 1, '_nexus_contact_referrer_url' ), 'External referrer reduced to origin and path' );
	foreach ( [ 'ads_source' => 'linkedin', 'utm_medium' => 'organic', 'utm_campaign' => 'hannover' ] as $key => $value ) {
		check( $value === get_post_meta( 1, '_nexus_contact_' . $key ), $key . ' persisted' );
	}
	$internal = implode( '\n', array_column( $GLOBALS['intake_test']['mails'], 'body' ) );
	foreach ( [ 'Einstiegsseite', 'Referrer', 'linkedin', 'organic', 'hannover' ] as $value ) {
		check( str_contains( $internal, $value ), $value . ' present in built notification' );
	}
	check( ! str_contains( $internal, 'private=discard' ), 'Unrelated URL query data excluded from mail' );
} );
run_case( 'SST details survive a later landingpage enquiry in the inquiry history', static function () use ( $contact ) {
	$sst = $contact + [
		'form_origin' => 'sst',
		'ad_platform_google_ads' => '1', 'ad_platform_meta' => '1',
		'ad_budget' => '1000_5000',
		'tracking_setup' => 'GA4 und GTM vorhanden; Formulardaten fehlen.',
		'consent_tool' => 'Fixture CMP',
		'linkedin_url' => 'https://www.linkedin.com/company/fixture/',
	];
	$first = call_intake( 'contact', $sst );
	$history_before = $GLOBALS['intake_test']['activities'][0]['body'];
	$second = call_intake( 'contact', array_merge( $contact, [ 'focus' => 'landingpage', 'message' => 'Eine Beratungs-Landingpage für Google Ads im November.' ] ) );
	check( 201 === $first->status && 201 === $second->status && 1 === count( $GLOBALS['intake_test']['posts'] ), 'Both enquiries are accepted and reuse the contact' );
	check( 2 === count( $GLOBALS['intake_test']['activities'] ) && $history_before === $GLOBALS['intake_test']['activities'][0]['body'], 'The first inquiry history is independent of the current contact snapshot' );
	foreach ( [ 'Google Ads, Meta (Facebook/Instagram)', nexus_get_contact_ad_budget_options()['1000_5000'], $sst['tracking_setup'], $sst['consent_tool'], $sst['linkedin_url'] ] as $value ) {
		check( str_contains( $history_before, $value ), 'The original activity retains each collected tracking and profile detail' );
	}
	check( 'landingpage' === get_post_meta( 1, '_nexus_contact_focus' ) && '' === get_post_meta( 1, '_nexus_contact_tracking_setup' ), 'Existing latest-inquiry snapshot behavior remains unchanged' );
} );
run_case( 'legacy notification failures remain internal and confirmation diagnosis contains no PII', static function () use ( $contact ) {
	update_option( 'nexus_lead_notification_failures', [ [ 'contact_id' => 1, 'source' => 'contact_request', 'failed_at' => time() ] ] );
	check( 'internal' === nexus_get_recent_lead_notification_failures()[0]['kind'], 'Old notification entries without a kind remain internal' );
	intake_reset( [ 'confirmation_mail' => false ] );
	$r = call_intake( 'contact', $contact );
	$failure = nexus_get_recent_lead_notification_failures()[0];
	check( 201 === $r->status && 'confirmation' === $failure['kind'] && 1 === $failure['contact_id'], 'Confirmation diagnostic points to the accepted lead' );
	$diagnostic = wp_json_encode( $failure );
	check( ! str_contains( $diagnostic, $contact['name'] ) && ! str_contains( $diagnostic, $contact['email'] ) && ! str_contains( $diagnostic, $contact['message'] ), 'Private failure index stores identifiers and time without inquiry PII' );
} );
foreach ( [ false, true ] as $storage_fail ) {
	run_case( "marketcheck mail failure, storage_fail=$storage_fail", static function () use ( $marketcheck, $storage_fail ) {
		intake_reset( [ 'storage_fail' => $storage_fail, 'internal_mail' => false, 'confirmation_mail' => false ] );
		$r = call_intake( 'marketcheck', $marketcheck );
		check( $r->data['ok'] === ! $storage_fail && $r->status === ( $storage_fail ? 500 : 201 ), 'Marketcheck success depends on request storage' );
		check( count( $GLOBALS['intake_test']['mails'] ) === ( $storage_fail ? 0 : 2 ), 'No mail before stored review' );
	} );
}
run_case( 'blog storage failure', static function () use ( $blog ) {
	intake_reset( [ 'storage_fail' => true ] );
	$r = call_intake( 'blog', $blog );
	check( $r->status === 500 && $r->data['ok'] === false && ! $GLOBALS['intake_test']['mails'], 'Failed DOI intent cannot succeed' );
} );
foreach ( [ false, true ] as $confirmation_mail ) {
	run_case( "blog DOI mail accepted=$confirmation_mail", static function () use ( $blog, $confirmation_mail ) {
		intake_reset( compact( 'confirmation_mail' ) );
		$r = call_intake( 'blog', $blog );
		check( $r->data['ok'] === $confirmation_mail && $r->status === ( $confirmation_mail ? 200 : 500 ), 'DOI mail must be accepted' );
		check( $GLOBALS['intake_test']['posts'][1]['post_type'] === 'nexus_blog_notify', 'Pending intent, no CRM contact before DOI' );
	} );
}
echo "Endpoint behavior passed; WP persistence and actual mail delivery are not exercised.\n";

run_case( 'energy configuration survives endpoint, CRM and both mails', static function () use ( $contact ) {
	$p = array_merge( $contact, [ 'focus' => 'energy', 'products' => 'waermepumpe,photovoltaik,photovoltaik', 'price' => '1', 'energy_price' => 1 ] );
	$v = nexus_validate_contact_request_payload( $p );
	$pricing = hu_pricing_canon();
	$expected = $pricing['foundation_price_standard'] + $pricing['foundation_extra_product_price'];
	check( ! is_wp_error( $v ) && $expected === $v['energy_price'] && 'photovoltaik,waermepumpe' === $v['products'], 'Products deduplicated; browser price ignored' );
	$r = call_intake( 'contact', $p );
	check( 201 === $r->status && true === $r->data['ok'], 'Energy enquiry accepted' );
	check( $expected === get_post_meta( 1, '_nexus_contact_energy_price' ) && 'photovoltaik,waermepumpe' === get_post_meta( 1, '_nexus_contact_energy_products' ), 'Canonical energy scope persisted in CRM' );
	check( str_contains( nexus_get_contact_request_activity_summary( $v ), 'Photovoltaik + Wärmepumpe' ), 'CRM activity contains product selection' );
	foreach ( $GLOBALS['intake_test']['mails'] as $mail ) {
		check( str_contains( $mail['body'], 'Photovoltaik + Wärmepumpe' ) && str_contains( $mail['body'], hu_format_eur( $expected ) ), 'Both mails carry selection and canonical price' );
	}
} );

run_case( 'energy configuration validates all combinations and invalid inputs', static function () use ( $contact ) {
	$keys = [ 'photovoltaik', 'waermepumpe', 'speicher' ];
	$pricing = hu_pricing_canon();
	for ( $mask = 1; $mask < 8; $mask++ ) {
		$selected = [];
		foreach ( $keys as $index => $key ) { if ( $mask & ( 1 << $index ) ) { $selected[] = $key; } }
		$v = nexus_validate_contact_request_payload( array_merge( $contact, [ 'focus' => 'energy', 'products' => implode( ',', $selected ) ] ) );
		check( ! is_wp_error( $v ) && $v['energy_price'] === $pricing['foundation_price_standard'] + ( count( $selected ) - 1 ) * $pricing['foundation_extra_product_price'], 'Each product combination recalculated' );
	}
	foreach ( [ '', 'unknown', 'photovoltaik,', '<script>', [ 'photovoltaik' ] ] as $bad ) {
		$r = call_intake( 'contact', array_merge( $contact, [ 'focus' => 'energy', 'products' => $bad ] ) );
		check( 400 === $r->status && 'invalid_energy_scope' === $r->data['error_code'] && ! $GLOBALS['intake_test']['events'], 'Invalid scope rejected before persistence' );
	}
	check( ! is_wp_error( nexus_validate_contact_request_payload( array_merge( $contact, [ 'focus' => 'energy' ] ) ) ), 'Direct energy enquiry without configuration remains valid' );
	check( ! is_wp_error( nexus_validate_contact_request_payload( array_merge( $contact, [ 'focus' => 'sofortkontakt' ] ) ) ), 'Sofortkontakt route is accepted' );
} );

run_case( 'seven project Vorhaben cover every focus key and validate', static function () use ( $contact ) {
	$groups  = nexus_get_contact_project_focus_groups();
	$options = nexus_get_contact_focus_options( true );
	check( 7 === count( $groups ), 'Project intake shows seven Vorhaben' );
	$members = array_merge( ...array_values( $groups ) );
	check( count( $members ) === count( array_unique( $members ) ), 'Every focus key belongs to exactly one Vorhaben' );
	// Offer-bound keys (one landing page each) stay out of the Vorhaben list.
	$expected = array_diff( array_keys( $options ), [ hu_first_assessment_key() ], nexus_get_contact_offer_focus_keys() );
	check( [] === array_diff( $expected, $members ) && [] === array_diff( $members, array_keys( $options ) ), 'Groups cover all registered focus keys' );
	foreach ( array_keys( $groups ) as $group ) {
		$v = nexus_validate_contact_request_payload( array_merge( $contact, [ 'focus' => $group ] ) );
		check( ! is_wp_error( $v ) && $options[ $group ]['label'] === $v['focus_label'], 'Vorhaben ' . $group . ' validates as project with its visible label' );
	}
	check( 'landingpage_anfragestrecke' === nexus_get_contact_project_focus_group( 'anfragestrecke' ) && 'analyse_sonstiges' === nexus_get_contact_project_focus_group( 'seo' ), 'Earlier focus keys map to their Vorhaben' );
	$shop = nexus_validate_contact_request_payload( array_merge( $contact, [ 'focus' => 'woocommerce' ] ) );
	check( 'website' === nexus_get_contact_project_focus_group( 'woocommerce' ) && ! is_wp_error( $shop ) && 'WooCommerce-Shop' === $shop['focus_label'], 'Shop link focus woocommerce preselects Website and keeps its label' );
} );

run_case( 'kampagnen focus from the performance page reaches endpoint, mails and CRM', static function () use ( $contact ) {
	$r = call_intake( 'contact', array_merge( $contact, [ 'focus' => 'kampagnen', 'ad_budget' => '1000_5000' ] ) );
	check( 201 === $r->status && true === $r->data['ok'], 'Kampagnen accepted as project focus' );
	check( 'kampagnen' === get_post_meta( 1, '_nexus_contact_focus' ), 'Kampagnen focus persisted in CRM' );
	check( '1000_5000' === get_post_meta( 1, '_nexus_contact_ad_budget' ), 'Ad budget persisted in CRM' );
	foreach ( $GLOBALS['intake_test']['mails'] as $mail ) {
		check( str_contains( $mail['body'], 'Google Ads oder Meta betreuen lassen' ), 'Both mails carry the Kampagnen label' );
	}
} );

run_case( 'meta ads betreuung focus reaches endpoint, mails and CRM without Marktcheck', static function () use ( $contact ) {
	$p = array_merge( $contact, [ 'focus' => 'meta_ads_betreuung', 'ad_budget' => '1000_5000', 'message' => 'Kampagnen: Leadformulare · Betreut bisher: Agentur · Einsatzgebiet: Region Hannover' ] );
	$r = call_intake( 'contact', $p );
	check( 201 === $r->status && true === $r->data['ok'], 'Meta-Ads-Betreuung accepted as project focus' );
	$v = nexus_validate_contact_request_payload( $p );
	check( ! is_wp_error( $v ) && 'Meta-Ads-Betreuung für PV-Betriebe' === $v['focus_label'], 'Offer focus carries its visible label' );
	check( nexus_get_contact_ad_budget_options()['1000_5000'] === $v['ad_budget_label'], 'Ad budget label resolved server-side' );
	check( 'meta_ads_betreuung' === get_post_meta( 1, '_nexus_contact_focus' ), 'Offer focus persisted in CRM' );
	check( '' === nexus_get_contact_project_focus_group( 'meta_ads_betreuung' ), 'Offer focus belongs to no Vorhaben' );
	foreach ( $GLOBALS['intake_test']['mails'] as $mail ) {
		check( str_contains( $mail['body'], 'Meta-Ads-Betreuung für PV-Betriebe' ), 'Both mails carry the offer label' );
	}
	$bad = nexus_validate_contact_request_payload( array_merge( $p, [ 'ad_budget' => 'unknown' ] ) );
	check( is_wp_error( $bad ) && 'invalid_ad_budget' === $bad->get_error_code(), 'Unknown ad budget rejected' );
	$wrong_type = nexus_validate_contact_request_payload( array_merge( $p, [ 'request_type' => 'analysis' ] ) );
	check( is_wp_error( $wrong_type ), 'Offer focus is limited to project requests' );
} );

run_case( 'website scope reaches actual endpoint, both mails and CRM', static function () use ( $contact ) {
	// Legacy links without page-type counters remain valid: extras become standard pages.
	$p = array_merge( $contact, [ 'focus' => 'website', 'seiten' => '5', 'art' => 'relaunch', 'tracking' => '1', 'website_price' => 1, 'website_relaunch_price' => 1, 'website_weeks' => 1, 'website_days' => 1, 'website_calc_version' => 'forged' ] );
	$r = call_intake( 'contact', $p );
	check( 201 === $r->status && true === $r->data['ok'], 'Product accepted' );
	$v = nexus_validate_contact_request_payload( $p );
	check( 5385 === $v['website_price'] && 7 === $v['website_days'] && 2 === $v['website_weeks'] && 'forged' !== $v['website_calc_version'], 'Legacy price, typed production time and rule version are recalculated, tampering ignored' );
	check( 5 === get_post_meta( 1, '_nexus_contact_website_pages' ) && 4 === get_post_meta( 1, '_nexus_contact_website_pages_standard' ) && 'relaunch' === get_post_meta( 1, '_nexus_contact_website_kind' ), 'Legacy scope is normalized to standard pages in CRM' );
	check( 995 === get_post_meta( 1, '_nexus_contact_website_relaunch_price' ), 'Server recalculates the fee on all five pages' );
	check( 1 === get_post_meta( 1, '_nexus_contact_website_tracking' ), 'Tracking persisted' );
	check( str_contains( nexus_get_contact_request_activity_summary( $v ), '5.385' ), 'CRM activity contains calculated scope' );
	check( 2 === count( $GLOBALS['intake_test']['mails'] ), 'Both mails built' );
	foreach ( $GLOBALS['intake_test']['mails'] as $mail ) {
		check( str_contains( $mail['body'], '5 Seiten' ) && str_contains( $mail['body'], '4 Standardseiten' ) && str_contains( $mail['body'], '5.385' ), 'Mails carry normalized legacy scope' );
	}
} );

run_case( 'typed website scope prices copy per page type and persists dimensions', static function () use ( $contact ) {
	$p = array_merge( $contact, [
		'focus' => 'website', 'seiten' => '5', 'kurz' => '1', 'standard' => '1', 'leistung' => '2',
		'art' => 'neubau', 'texte' => '1', 'website_price' => 1, 'website_text_price' => 1,
	] );
	$r = call_intake( 'contact', $p );
	check( 201 === $r->status && true === $r->data['ok'], 'Typed product accepted' );
	$v = nexus_validate_contact_request_payload( $p );
	check( 4850 === $v['website_price'] && 1780 === $v['website_page_price'] && 1170 === $v['website_text_price'] && 7 === $v['website_days'], 'Typed scope price and copy contribution are recalculated' );
	check( 1 === get_post_meta( 1, '_nexus_contact_website_pages_utility' ) && 1 === get_post_meta( 1, '_nexus_contact_website_pages_standard' ) && 2 === get_post_meta( 1, '_nexus_contact_website_pages_sales' ), 'Typed page dimensions persist in CRM' );
	check( 1780 === get_post_meta( 1, '_nexus_contact_website_page_price' ) && 1170 === get_post_meta( 1, '_nexus_contact_website_text_price' ), 'Page and copy subtotals persist in CRM' );
} );

run_case( 'website boundaries, typed-count integrity and generic compatibility', static function () use ( $contact ) {
	foreach ( [ [1, 'neubau', 0, 1900, 2], [1, 'relaunch', 0, 2099, 4], [2, 'relaunch', 0, 2598, 5], [10, 'relaunch', 1, 7880, 10] ] as $case ) {
		$v = nexus_validate_contact_request_payload( array_merge( $contact, [ 'focus' => 'website', 'seiten' => (string) $case[0], 'art' => $case[1], 'tracking' => $case[2] ] ) );
		check( ! is_wp_error( $v ) && $case[3] === $v['website_price'] && $case[4] === $v['website_days'], 'Legacy boundary price/time' );
	}
	foreach ( [ '0', '11', '-1', '1.5', '2oops', ['2'] ] as $pages ) {
		$r = call_intake( 'contact', array_merge( $contact, [ 'focus' => 'website', 'seiten' => $pages ] ) );
		check( 400 === $r->status && 'invalid_website_scope' === $r->data['error_code'], 'Invalid pages rejected' );
	}
	foreach ( [
		['art' => 'unknown'], ['tracking' => 'yes'], ['dashboard' => 'yes'], ['crm' => ['1']],
		['design' => 'unknown'], ['design' => [ 'neu' ] ], ['design' => 'basis', 'screendesign' => '1'],
		['design' => 'neu', 'design_layouts' => '0'], ['design_layouts' => '4'], ['design_layouts' => [ '1' ] ],
		['kurz' => '-1'], ['standard' => '1.5'], ['leistung' => ['1']],
		['kurz' => '1', 'standard' => '0', 'leistung' => '0'],
	] as $bad ) {
		$v = nexus_validate_contact_request_payload( array_merge( $contact, [ 'focus' => 'website', 'seiten' => '3' ], $bad ) );
		check( is_wp_error( $v ), 'Invalid website configuration rejected' );
	}
	$typed = nexus_validate_contact_request_payload( array_merge( $contact, [ 'focus' => 'website', 'seiten' => '3', 'kurz' => '0', 'standard' => '1', 'leistung' => '1' ] ) );
	check( ! is_wp_error( $typed ) && 2790 === $typed['website_price'], 'Valid mixed typed scope is accepted' );
	check( ! is_wp_error( nexus_validate_contact_request_payload( $contact ) ), 'Other contact enquiries stay compatible' );
} );

run_case( 'priced extensions and unpriced dashboard persist through intake', static function () use ( $contact ) {
	$p = array_merge( $contact, [ 'focus' => 'website', 'seiten' => '2', 'texte' => 1, 'design' => 'neu', 'design_layouts' => '2', 'tracking' => 1, 'crm' => 1, 'dashboard' => 1, 'website_design_price' => 1, 'website_preparation_days' => 99 ] );
	$r = call_intake( 'contact', $p );
	check( 201 === $r->status, 'All extensions accepted' );
	$v = nexus_validate_contact_request_payload( $p );
	check( 5860 === $v['website_price'] && 10 === $v['website_days'] && 3.25 === (float) $v['website_preparation_days'] && 940 === $v['website_design_price'] && 1 === $v['website_duration_open'], 'Server recalculates every factor and only dashboard is open' );
	check( 1 === get_post_meta( 1, '_nexus_contact_website_dashboard' ) && 5860 === get_post_meta( 1, '_nexus_contact_website_price' ) && 440 === get_post_meta( 1, '_nexus_contact_website_text_price' ) && 940 === get_post_meta( 1, '_nexus_contact_website_design_price' ), 'Calculated prices and dashboard selection reach CRM' );
	foreach ( $GLOBALS['intake_test']['mails'] as $mail ) {
		check( str_contains( $mail['body'], '5.860' ) && str_contains( $mail['body'], 'Texterstellung 440' ) && str_contains( $mail['body'], 'CRM-Anbindung Standard' ) && str_contains( $mail['body'], 'Zusätzlich: individuelles Daten-Dashboard nach Angebot' ), 'Both mails distinguish copy, fixed extras and dashboard' );
	}
} );

run_case( 'marketcheck mails use the public contact address, never the admin address', static function () use ( $marketcheck ) {
	nexus_get_audit_notification_email();
	check( hu_get_contact_email() === $GLOBALS['intake_test']['unfiltered']['nexus_audit_notification_email'], 'Canon address is the default recipient' );
	$r = call_intake( 'marketcheck', $marketcheck );
	check( 201 === $r->status, 'Marketcheck accepted' );
	$body = end( $GLOBALS['intake_test']['mails'] )['body'];
	check( ! str_contains( $body, 'prüfe die Seite' ) && ! str_contains( $r->data['qualification']['message'], 'Domain' ), 'No page or domain is promised, the form asks for neither' );
} );
