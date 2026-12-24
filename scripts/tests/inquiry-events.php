<?php
/**
 * Server-side `anfrage_gesendet` log: one row per accepted request, correct form,
 * no personal data, never a reason to fail a request. Runs the real handlers with
 * isolated WP boundaries (no database, mail or network).
 */
require __DIR__ . '/intake-wordpress-doubles.php';
define( 'ARRAY_A', 'ARRAY_A' );
if ( ! function_exists( 'wp_salt' ) ) { function wp_salt( $scheme = 'auth' ) { return 'fixture-salt'; } }
if ( ! function_exists( 'wp_date' ) ) { function wp_date( $format, $timestamp = null ) { return gmdate( $format, $timestamp ?? time() ); } }
foreach ( [ 'canon/messaging-canon', 'canon/pricing-canon', 'canon/e3-proof-canon', 'crm', 'fahrplan', 'contact-page', 'whitelabel-request', 'review-crm', 'inquiry-events', 'anfrage-monitor', 'chat-assistant/config', 'chat-assistant/conversation', 'chat-assistant/handover', 'calcom-webhook' ] as $module ) {
	require __DIR__ . '/../../blocksy-child/inc/' . $module . '.php';
}
function is_admin() { return $GLOBALS['visit_context']['admin']; }
function is_feed() { return $GLOBALS['visit_context']['feed']; }
function is_preview() { return $GLOBALS['visit_context']['preview']; }
function current_user_can( $capability ) { return $GLOBALS['visit_context']['manage_options']; }
function nocache_headers() { $GLOBALS['visit_context']['nocache'] = true; }

class InquiryDatabase {
	public $prefix = 'wp_';
	public $rows = [];
	public $fail = false;
	public $summary_rows = [];
	public $campaign_rows = [];
	public function insert( $table, $data, $format ) {
		if ( $this->fail ) return false;
		$this->rows[] = [ 'table' => $table ] + $data;
		return 1;
	}
	public function prepare( $sql, ...$values ) { return [ $sql, $values ]; }
	public function get_results( $query, $format ) { return str_contains( $query[0], 'GROUP BY utm_source, utm_campaign' ) ? $this->campaign_rows : $this->summary_rows; }
}
function check( $condition, $message ) { if ( ! $condition ) throw new RuntimeException( $message ); }
function run_case( $name, $callback ) {
	intake_reset();
	update_option( 'hu_inquiry_events_schema', '1' );
	$GLOBALS['wpdb'] = new InquiryDatabase();
	$GLOBALS['visit_context'] = [ 'admin' => false, 'feed' => false, 'preview' => false, 'manage_options' => false, 'nocache' => false ];
	$_GET = [];
	$_SERVER['REQUEST_METHOD'] = 'GET';
	$_SERVER['REQUEST_URI'] = '/whitelabel-retainer/?utm_source=akquise&utm_campaign=kaltakquise';
	$_SERVER['HTTP_ACCEPT'] = 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8';
	$_SERVER['HTTP_USER_AGENT'] = 'Mozilla/5.0 Firefox/159.0';
	hu_monitor_current_run( '' );
	unset( $_SERVER['HTTP_REFERER'] );
	$callback();
	echo "PASS $name\n";
}
function rows() { return $GLOBALS['wpdb']->rows; }
function submit( $kind, $payload ) {
	$callbacks = [ 'contact' => 'nexus_handle_contact_request_submission', 'whitelabel' => 'hu_handle_whitelabel_request_submission', 'audit' => 'nexus_handle_review_request_submission', 'chat' => 'hu_chat_handle_handover', 'termin' => static fn( $request ) => hu_calcom_process_event( $request->get_json_params() ) ];
	return $callbacks[ $kind ]( new WP_REST_Request( $payload ) );
}

$contact     = [ 'name' => 'Fixture Person', 'email' => 'fixture@example.test', 'request_type' => 'project', 'focus' => 'tracking', 'message' => 'Bitte das bestehende Tracking prüfen.', 'consent' => '1' ];
$assessment  = [ 'email' => 'fixture@example.test', 'request_type' => 'ersteinschaetzung', 'focus' => 'ersteinschaetzung', 'website_url' => 'https://www.example.test/seite', 'message' => '', 'consent' => '1' ];
$whitelabel  = [ 'email' => 'fixture@example.test', 'task' => 'Bitte das bestehende Tracking prüfen.' ];
$termin      = [ 'triggerEvent' => 'BOOKING_CREATED', 'payload' => [ 'uid' => 'fixture-uid', 'startTime' => '2026-10-21T08:30:00Z', 'attendees' => [ [ 'name' => 'Fixture Person', 'email' => 'fixture@example.test' ] ], 'metadata' => [ 'quelle' => 'chat', 'seite' => '/kontakt/' ] ] ];
$chat        = [ 'name' => 'Fixture Person', 'email' => 'fixture@example.test', 'weg' => 'projekt', 'zusammenfassung' => 'Bitte das bestehende Tracking prüfen.', 'page' => '/kontakt/' ];
$marketcheck = [ 'intake_variant' => 'energy_systems', 'audit_type' => 'b2b_system_intake', 'solution_focus' => 'photovoltaik', 'business_fit' => 'founder_led_regional', 'sales_team_size' => 'one', 'project_timing' => 'sofort', 'name' => 'Fixture Person', 'company' => 'Fixture GmbH', 'position' => 'Inhaber', 'email' => 'fixture@example.test', 'postal_code' => '30159', 'consent_privacy' => 'accepted' ];
$order_base  = [ 'company' => 'TEST Fixture GmbH', 'email' => 'fixture@gmx.de', 'phone' => '0301234567', 'request_sources' => [ 'aroundhome', 'eigene_website' ], 'consent_privacy' => 'accepted', 'contract_version' => nexus_get_review_request_contract_version() ];
$sofortkontakt = $order_base + [ 'intake_variant' => 'sofortkontakt', 'audit_type' => 'sofortkontakt_setup', 'lead_volume' => '20_50', 'lead_destination' => 'crm', 'crm_name' => 'TEST CRM', 'callback_name' => 'TEST Fixture Person', 'callback_mobile' => '01761234567', 'desired_start' => 'diese_woche' ];
$analyse       = $order_base + [ 'intake_variant' => 'analyse', 'audit_type' => 'anfragesystem_analyse', 'page_url' => 'https://example.test/', 'analysis_question' => 'TEST Anfrageweg prüfen', 'crm_name' => 'TEST CRM' ];

$cases = [
	'kontakt'           => [ 'contact', $contact ],
	'ersteinschaetzung' => [ 'contact', $assessment ],
	'sst'               => [ 'contact', $contact + [ 'form_origin' => 'sst' ] ],
	'whitelabel'        => [ 'whitelabel', $whitelabel ],
	'marktcheck'        => [ 'audit', $marketcheck ],
	'analyse'           => [ 'audit', $analyse ],
	'sofortkontakt'     => [ 'audit', $sofortkontakt ],
	'chat'              => [ 'chat', $chat ],
	'termin'            => [ 'termin', $termin ],
];
$known = array_keys( hu_inquiry_event_forms() );
$tested = array_keys( $cases );
sort( $known );
sort( $tested );
check( $known === $tested, 'Every known form has a test case' );

foreach ( $cases as $form => $case ) {
	run_case( "one row for $form", static function () use ( $form, $case ) {
		$r = submit( $case[0], $case[1] );
		check( true === $r->data['ok'] && 201 === $r->status, 'Request accepted' );
		check( 1 === count( rows() ), 'Exactly one row per accepted request' );
		$row = rows()[0];
		check( $form === $row['form'], "Form is $form, got {$row['form']}" );
		check( 'anfrage_gesendet' === $row['event'] && 'wp_hu_inquiry_events' === $row['table'], 'Event and table' );
		check( 1 === preg_match( '/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $row['created_at'] ), 'UTC timestamp' );
		check( [ 'table', 'event', 'form', 'seite', 'utm_source', 'utm_campaign', 'created_at' ] === array_keys( $row ), 'Only the agreed columns are written' );
	} );
}

run_case( 'source, campaign and page path, no query string', static function () use ( $contact ) {
	$_SERVER['HTTP_REFERER'] = 'https://example.test/kontakt/?focus=ersteinschaetzung&email=private@example.test';
	submit( 'contact', $contact + [ 'ads_source' => 'Google Ads', 'utm_campaign' => 'Sommer 2026 <b>', 'utm_medium' => 'cpc' ] );
	$row = rows()[0];
	check( '/kontakt/' === $row['seite'], 'Path only' );
	check( 'google-ads' === $row['utm_source'], 'ads_source (the contact form field for utm_source) is normalized' );
	check( 'sommer-2026-b' === $row['utm_campaign'], 'Campaign reduced to a safe token' );
	run_case( 'utm_source alias wins over ads_source', static function () use ( $contact ) {
		submit( 'contact', $contact + [ 'utm_source' => 'newsletter', 'ads_source' => 'other' ] );
		check( 'newsletter' === rows()[0]['utm_source'], 'utm_source alias' );
	} );
} );

run_case( 'foreign or missing referer falls back to landing page, else empty', static function () use ( $contact ) {
	$_SERVER['HTTP_REFERER'] = 'https://foreign.example/kontakt/';
	submit( 'contact', $contact + [ 'landing_page_url' => 'https://example.test/server-side-tracking-b2b/?x=1' ] );
	check( '/server-side-tracking-b2b/' === rows()[0]['seite'], 'Own landing page path used, foreign referer dropped' );
	$_SERVER['HTTP_REFERER'] = 'https://foreign.example/kontakt/';
	submit( 'contact', $contact );
	check( '' === rows()[1]['seite'], 'No same-site page, no path' );
} );

run_case( 'no personal data in any column', static function () use ( $contact ) {
	$_SERVER['HTTP_REFERER'] = 'https://example.test/kontakt/';
	submit( 'contact', $contact + [ 'ads_source' => 'google', 'utm_campaign' => 'brand' ] );
	$dump = json_encode( rows() );
	foreach ( [ 'fixture@example.test', 'Fixture Person', 'Tracking prüfen', '192.0.2.1' ] as $private ) {
		check( false === strpos( $dump, $private ), "Row contains no $private" );
	}
} );

run_case( 'ersteinschaetzung without name: domain label, no stored name, plain thanks', static function () use ( $assessment ) {
	$v = nexus_validate_contact_request_payload( $assessment );
	check( ! is_wp_error( $v ) && 'example.test' === $v['name'] && false === $v['name_provided'], 'Domain stands in for the name, www removed' );
	$r = submit( 'contact', $assessment );
	check( 201 === $r->status, 'Accepted without name' );
	check( '' === get_post_meta( 1, '_nexus_contact_name' ), 'No name is written when none was asked' );
	$confirmation = $GLOBALS['intake_test']['mails'][1]['body'];
	check( false !== strpos( $confirmation, 'Danke. Ich lese' ) && false === strpos( $confirmation, 'Danke, example.test' ), 'Confirmation does not greet a domain' );
	check( false !== strpos( $GLOBALS['intake_test']['mails'][0]['subject'], 'example.test' ), 'Internal subject names the domain' );
} );

run_case( 'ersteinschaetzung keeps a known contact name', static function () use ( $contact, $assessment ) {
	submit( 'contact', $contact );
	submit( 'contact', $assessment );
	check( 'Fixture Person' === get_post_meta( 1, '_nexus_contact_name' ), 'Earlier name survives a nameless request' );
} );

run_case( 'other request types still need a name; assessment still needs a URL', static function () use ( $contact, $assessment ) {
	$r = submit( 'contact', array_merge( $contact, [ 'name' => '' ] ) );
	check( 400 === $r->status && 'missing_name' === $r->data['error_code'], 'Name stays required for other types' );
	$r = submit( 'contact', array_merge( $assessment, [ 'website_url' => '' ] ) );
	check( 400 === $r->status && 'missing_website' === $r->data['error_code'], 'URL stays required for the assessment' );
	check( ! rows(), 'Rejected requests leave no row' );
} );

foreach ( $cases as $form => $case ) {
	if ( 'termin' === $form ) {
		// Server-to-server webhook: no honeypot or IP limit; the signature guards it.
		run_case( 'termin: bad signature and unusable booking leave no row', static function () use ( $case ) {
			update_option( HU_CALCOM_SECRET_OPTION, 'fixture-secret' );
			$unsigned = new class( json_encode( $case[1] ) ) extends WP_REST_Request {
				public function __construct( private string $raw ) { parent::__construct( [] ); }
				public function get_body() { return $this->raw; }
			};
			check( 401 === hu_calcom_handle_webhook( $unsigned )->status && ! rows(), 'Unsigned webhook' );
			$broken = $case[1];
			$broken['payload']['attendees'][0]['email'] = 'invalid';
			check( 200 === hu_calcom_process_event( $broken )->status && ! rows(), 'Unusable booking' );
		} );
		continue;
	}
	run_case( "$form: honeypot, validation error and rate limit leave no row", static function () use ( $case ) {
		[ $kind, $payload ] = $case;
		$r = submit( $kind, $payload + [ 'company_website' => 'bot' ] );
		check( 200 === $r->status && ! rows(), 'Honeypot' );
		$r = submit( $kind, array_merge( $payload, [ 'email' => 'invalid' ] ) );
		check( 400 === $r->status && ! rows(), 'Validation error' );
		$prefix = 'audit' === $kind ? 'nexus_review_rl_' : 'nexus_contact_rl_';
		set_transient( $prefix . md5( '192.0.2.1' . gmdate( 'YmdH' ) ), 10, HOUR_IN_SECONDS );
		$r = submit( $kind, $payload );
		check( 429 === $r->status && ! rows(), 'Rate limit' );
	} );
}

run_case( 'both CRM and mail failed: error, no row', static function () use ( $contact ) {
	intake_reset( [ 'storage_fail' => true, 'internal_mail' => false ] );
	$r = submit( 'contact', $contact );
	check( 500 === $r->status && ! rows(), 'Failed request is not counted' );
} );

run_case( 'CRM failed but internal mail delivered: accepted and counted once', static function () use ( $contact, $whitelabel ) {
	intake_reset( [ 'storage_fail' => true ] );
	update_option( 'hu_inquiry_events_schema', '1' );
	check( 201 === submit( 'contact', $contact )->status && 1 === count( rows() ), 'Contact' );
	check( 201 === submit( 'whitelabel', $whitelabel )->status && 2 === count( rows() ), 'White-Label' );
} );

run_case( 'a failing log write never fails the request', static function () use ( $contact, $marketcheck ) {
	$GLOBALS['wpdb']->fail = true;
	$r = submit( 'contact', $contact );
	check( 201 === $r->status && true === $r->data['ok'] && 2 === count( $GLOBALS['intake_test']['mails'] ), 'Contact still accepted and confirmed' );
	$r = submit( 'audit', $marketcheck );
	check( 201 === $r->status && true === $r->data['ok'], 'Marktcheck still accepted' );
	unset( $GLOBALS['wpdb'] );
	check( 201 === submit( 'contact', $contact )->status, 'No database object at all is tolerated' );
} );

run_case( 'unknown form is never written', static function () {
	check( false === hu_record_inquiry_event( 'newsletter', [] ) && false === hu_record_inquiry_event( '', [] ) && ! rows(), 'Whitelist' );
} );

run_case( 'summary groups by form and source in display order', static function () {
	$GLOBALS['wpdb']->summary_rows = [
		[ 'form' => 'sst', 'utm_source' => '', 'total' => '1' ],
		[ 'form' => 'kontakt', 'utm_source' => 'google', 'total' => '2' ],
		[ 'form' => 'kontakt', 'utm_source' => '', 'total' => '5' ],
		[ 'form' => 'unbekannt', 'utm_source' => 'x', 'total' => '9' ],
	];
	$summary = hu_inquiry_events_summary();
	check( [ 'kontakt', 'sst' ] === array_keys( $summary ), 'Display order, unknown rows dropped' );
	check( 7 === $summary['kontakt']['total'] && [ '' => 5, 'google' => 2 ] === $summary['kontakt']['sources'], 'Totals and sources, largest first' );
} );

run_case( 'campaign landing and whitelabel enquiry each write exactly one event', static function () use ( $whitelabel ) {
	$_GET = [ 'utm_source' => 'akquise', 'utm_campaign' => 'kaltakquise' ];
	$_SERVER['HTTP_REFERER'] = 'https://example.test/kontakt/?email=private@example.test';
	hu_record_acquisition_visit();
	check( 1 === count( rows() ), 'Exactly one row for a landing request' );
	$row = rows()[0];
	check( 'besuch' === $row['event'] && '' === $row['form'], 'Visit with no form' );
	check( '/whitelabel-retainer/' === $row['seite'], 'Current path, never the same-site referrer' );
	check( 'akquise' === $row['utm_source'] && 'kaltakquise' === $row['utm_campaign'], 'Campaign attribution' );
	check( [ 'table', 'event', 'form', 'seite', 'utm_source', 'utm_campaign', 'created_at' ] === array_keys( $row ), 'No identifiers or request headers are written' );
	check( ! $GLOBALS['intake_test']['posts'] && ! $GLOBALS['intake_test']['mails'] && ! $GLOBALS['intake_test']['activities'], 'Visit does not create a lead, mail or CRM activity' );
	check( $GLOBALS['visit_context']['nocache'] && DONOTCACHEPAGE, 'WordPress responses opt out of page caching' );
	check( 201 === submit( 'whitelabel', $whitelabel + [ 'ads_source' => 'akquise', 'utm_campaign' => 'kaltakquise' ] )->status, 'Real whitelabel handler accepts the existing payload' );
	check( 2 === count( rows() ) && 'anfrage_gesendet' === rows()[1]['event'], 'One visit and one inquiry' );
} );

run_case( 'reloads count as additional views without deduplication', static function () {
	$_GET = [ 'utm_source' => 'akquise' ];
	hu_record_acquisition_visit();
	hu_record_acquisition_visit();
	check( 2 === count( rows() ), 'Two HTTP requests count as two views' );
	check( '' === rows()[0]['utm_campaign'], 'Missing campaign stays empty' );
} );

foreach ( [ 'HEAD', 'POST', 'OPTIONS' ] as $method ) {
	run_case( "$method is not a visit", static function () use ( $method ) {
		$_GET = [ 'utm_source' => 'akquise' ];
		$_SERVER['REQUEST_METHOD'] = $method;
		hu_record_acquisition_visit();
		check( ! rows(), 'Only GET requests count' );
	} );
}
foreach ( [ 'admin', 'feed', 'preview', 'manage_options' ] as $context ) {
	run_case( "$context is not a visit", static function () use ( $context ) {
		$_GET = [ 'utm_source' => 'akquise' ];
		$GLOBALS['visit_context'][ $context ] = true;
		hu_record_acquisition_visit();
		check( ! rows(), 'Excluded WordPress context' );
	} );
}
foreach ( [ [], [ 'utm_campaign' => 'kaltakquise' ], [ 'utm_source' => '' ], [ 'utm_source' => [ 'akquise' ] ], [ 'utm_source' => '<>' ] ] as $query ) {
	run_case( 'missing or invalid source is not a visit: ' . json_encode( $query ), static function () use ( $query ) {
		$_GET = $query;
		hu_record_acquisition_visit();
		check( ! rows(), 'A nonempty source token in the URL is required' );
	} );
}
foreach ( [ '', '*/*', 'application/json', 'application/nottext/html' ] as $accept ) {
	run_case( "non-HTML Accept is not a visit: $accept", static function () use ( $accept ) {
		$_GET = [ 'utm_source' => 'akquise' ];
		$_SERVER['HTTP_ACCEPT'] = $accept;
		hu_record_acquisition_visit();
		check( ! rows(), 'Explicit HTML Accept is required' );
	} );
}
foreach ( [ 'Googlebot', 'Crawler', 'Spider', 'Outlook Preview', 'GoogleImageProxy', 'Microsoft SafeLinks', 'Monitor', 'curl/8.0', 'python-requests', 'HeadlessChrome' ] as $agent ) {
	run_case( "scanner is not a visit: $agent", static function () use ( $agent ) {
		$_GET = [ 'utm_source' => 'akquise' ];
		$_SERVER['HTTP_USER_AGENT'] = $agent;
		hu_record_acquisition_visit();
		check( ! rows(), 'Agent filter also applies to scanners accepting HTML' );
	} );
}
run_case( 'campaign tokens are bounded and malformed campaign cannot break a page', static function () {
	$_GET = [ 'utm_source' => str_repeat( 'A', 100 ), 'utm_campaign' => str_repeat( 'B', 150 ) ];
	hu_record_acquisition_visit();
	check( str_repeat( 'a', 64 ) === rows()[0]['utm_source'] && str_repeat( 'b', 96 ) === rows()[0]['utm_campaign'], 'Token bounds apply to visits too' );
	$_GET['utm_campaign'] = [ 'unexpected' ];
	hu_record_acquisition_visit();
	check( '' === rows()[1]['utm_campaign'], 'Array campaign is ignored' );
	$GLOBALS['wpdb']->fail = true;
	hu_record_acquisition_visit();
	check( 2 === count( rows() ), 'Failed insert does not throw or interrupt rendering' );
} );
run_case( 'visits bypass the real monitor even when a monitor run is active', static function () {
	$_GET = [ 'utm_source' => 'akquise' ];
	hu_monitor_current_run( 'run-20261029' );
	hu_record_acquisition_visit();
	check( 'besuch' === rows()[0]['event'], 'Visit is never renamed to monitor_test' );
	check( 'run-20261029' === hu_monitor_current_run() && [] === get_option( 'hu_monitor_intake', [] ), 'Visit never changes monitor state' );
} );
run_case( 'campaign overview renders before any enquiry exists and escapes labels', static function () {
	$GLOBALS['visit_context']['manage_options'] = true;
	$GLOBALS['wpdb']->campaign_rows = [ [ 'utm_source' => '<akquise>', 'utm_campaign' => 'kaltakquise', 'visits' => '1', 'inquiries' => '0' ] ];
	ob_start();
	hu_render_inquiry_events_admin_page();
	$html = ob_get_clean();
	check( str_contains( $html, '&lt;akquise&gt;' ) && ! str_contains( $html, '<akquise>' ), 'Output is escaped' );
	check( str_contains( $html, 'kaltakquise' ) && str_contains( $html, '0,0 %' ), 'Visit-only campaign is visible' );
	check( str_contains( $html, 'keine Deduplizierung' ), 'Counting semantics are visible' );
	check( strpos( $html, 'Nach Quelle und Kampagne' ) < strpos( $html, 'Nach Formular' ), 'Campaign overview comes first' );
} );
run_case( 'campaign ratio handles zero, missing labels and values above 100 percent', static function () {
	$GLOBALS['visit_context']['manage_options'] = true;
	$GLOBALS['wpdb']->campaign_rows = [
		[ 'utm_source' => 'akquise', 'utm_campaign' => 'kaltakquise', 'visits' => '1', 'inquiries' => '1' ],
		[ 'utm_source' => '', 'utm_campaign' => '', 'visits' => '0', 'inquiries' => '1' ],
		[ 'utm_source' => 'akquise', 'utm_campaign' => 'ausschreibung', 'visits' => '1', 'inquiries' => '2' ],
	];
	$GLOBALS['wpdb']->summary_rows = [ [ 'form' => 'whitelabel', 'utm_source' => 'akquise', 'total' => '3' ] ];
	ob_start();
	hu_render_inquiry_events_admin_page();
	$html = ob_get_clean();
	check( str_contains( $html, '100,0 %' ) && str_contains( $html, '200,0 %' ) && str_contains( $html, '>–</td>' ), 'Ratio is not capped or divided by zero' );
	check( str_contains( $html, 'ohne utm_source' ) && str_contains( $html, 'ohne utm_campaign' ), 'Empty labels are explained' );
	check( str_contains( $html, 'White-Label' ) && str_contains( $html, 'Gesamt' ), 'Existing form summary remains visible' );
} );
run_case( 'overview requires manage_options', static function () {
	ob_start();
	hu_render_inquiry_events_admin_page();
	check( '' === ob_get_clean(), 'No output for unprivileged users' );
} );
// Constants cannot be reset between cases; keep the REST exclusion last.
run_case( 'REST requests are never visits', static function () {
	define( 'REST_REQUEST', true );
	$_GET = [ 'utm_source' => 'akquise' ];
	hu_record_acquisition_visit();
	check( ! rows(), 'REST excluded even for HTML GET with a campaign' );
} );

echo "Inquiry event log passed; the database write itself is not exercised.\n";
