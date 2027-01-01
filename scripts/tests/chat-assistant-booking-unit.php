<?php
/** Hermetic tests for free times and booking in the chat. HTTP is mocked; nothing is ever booked. */
define( 'ABSPATH', __DIR__ . '/' );
define( 'HOUR_IN_SECONDS', 3600 );
$root = dirname( __DIR__, 2 );
function add_action( ...$args ) {}
function add_filter( ...$args ) {}
function sanitize_text_field( $s ) { return trim( preg_replace( '/[\r\n\t ]+/', ' ', strip_tags( (string) $s ) ) ); }
function sanitize_textarea_field( $s ) { return trim( strip_tags( (string) $s ) ); }
function sanitize_email( $s ) { return preg_replace( '/[^a-z0-9@._+-]/i', '', (string) $s ); }
function is_email( $s ) { return (bool) filter_var( $s, FILTER_VALIDATE_EMAIL ); }
function wp_json_encode( $data, $flags = 0 ) { return json_encode( $data, $flags | JSON_THROW_ON_ERROR ); }
function wp_parse_url( $url, $component = -1 ) { return parse_url( $url, $component ); }
function wp_salt( $scheme ) { return 'salt'; }
function hu_get_contact_email() { return 'kontakt@example.test'; }
function hu_chat_booking_urls() { return [ 'general' => 'https://cal.com/example/projekt?overlayCalendar=true', 'agency' => 'https://cal.com/example/agentur?overlayCalendar=true' ]; }
$transients = [];
function get_transient( $key ) { return $GLOBALS['transients'][ $key ] ?? false; }
function set_transient( $key, $value, $ttl ) { $GLOBALS['transients'][ $key ] = $value; }
function delete_transient( $key ) { unset( $GLOBALS['transients'][ $key ] ); }
class WP_Error {
	public function __construct( public $code = '', public $message = '', public $data = [] ) {}
	public function get_error_message() { return $this->message; }
	public function get_error_code() { return $this->code; }
}
function is_wp_error( $value ) { return $value instanceof WP_Error; }
class WP_REST_Request {
	public function __construct( private array $data = [] ) {}
	public function get_json_params() { return $this->data; }
	public function get_param( $key ) { return $this->data[ $key ] ?? null; }
}
class WP_REST_Response {
	public array $headers = [];
	public function __construct( public $data, public int $status = 200 ) {}
	public function header( $name, $value ) { $this->headers[ $name ] = $value; }
}
$http = [ 'get' => [], 'post' => [], 'calls' => [] ];
function mock_http( string $method, string $url, array $args ) {
	$GLOBALS['http']['calls'][] = [ $method, $url, $args ];
	$queue = &$GLOBALS['http'][ $method ];
	return count( $queue ) > 1 ? array_shift( $queue ) : $queue[0];
}
function wp_remote_get( $url, $args ) { return mock_http( 'get', $url, $args ); }
function wp_remote_post( $url, $args ) { return mock_http( 'post', $url, $args ); }
function wp_remote_retrieve_response_code( $response ) { return $response['code']; }
function wp_remote_retrieve_body( $response ) { return $response['body']; }
$log = tempnam( sys_get_temp_dir(), 'hu-chat-log-' );
ini_set( 'error_log', $log );
foreach ( [ 'conversation', 'booking' ] as $file ) {
	require $root . '/blocksy-child/inc/chat-assistant/' . $file . '.php';
}
$checks = 0;
function check( bool $ok, string $label ): void {
	global $checks;
	if ( ! $ok ) throw new RuntimeException( 'FAIL: ' . $label );
	$checks++;
}
$berlin = new DateTimeZone( 'Europe/Berlin' );
$day    = static fn( int $offset ): string => ( new DateTimeImmutable( 'today', $berlin ) )->modify( "+$offset days" )->format( 'Y-m-d' );
$weekday = static fn( int $offset ): string => ( new DateTimeImmutable( 'today', $berlin ) )->modify( "+$offset weekdays" )->format( 'Y-m-d' );
$iso    = static fn( string $date, string $clock ): string => ( new DateTimeImmutable( "$date $clock", $berlin ) )->format( 'Y-m-d\TH:i:s.vP' );
$slots  = static function ( array $days ) use ( $iso ): array {
	$data = [];
	foreach ( $days as $date => $clocks ) $data[ $date ] = array_map( static fn( $clock ) => [ 'start' => $iso( $date, $clock ) ], $clocks );
	return [ 'code' => 200, 'body' => json_encode( [ 'data' => $data ] ) ];
};
$reset  = static function ( array $get, array $post = [ [ 'code' => 500, 'body' => '' ] ] ) {
	$GLOBALS['transients'] = [];
	$GLOBALS['http']       = [ 'get' => $get, 'post' => $post, 'calls' => [] ];
};
$posts  = static fn(): array => array_values( array_filter( $GLOBALS['http']['calls'], static fn( $call ) => 'post' === $call[0] ) );

// Parsing.
$parsed = hu_chat_parse_slots( json_encode( [ 'data' => [
	'2027-01-05' => [ [ 'start' => '2027-01-05T10:00:00.000+01:00' ], [ 'start' => '2027-01-05T08:30:00.000+01:00' ], [ 'start' => 'morgen' ], [ 'start' => '2027-01-06T10:00:00.000+01:00' ], 'x' ],
	'2027-01-04' => [ [ 'start' => '2027-01-04T09:00:00Z' ] ],
	'<b>'        => [ [ 'start' => '2027-01-04T09:00:00Z' ] ],
] ] ) );
check( [ '2027-01-04', '2027-01-05' ] === array_keys( $parsed ) && 2 === count( $parsed['2027-01-05'] ), 'only valid times on their own day survive, sorted' );
check( null === hu_chat_parse_slots( '<html>' ) && null === hu_chat_parse_slots( '{"error":1}' ) && [] === hu_chat_parse_slots( '{"data":{}}' ), 'broken answers differ from an empty calendar' );
check( 'Di 5. Jan.' === hu_chat_day_label( new DateTimeImmutable( '2027-01-05', $berlin ), 'kurz' ) && 'Dienstag, 5. Januar' === hu_chat_day_label( new DateTimeImmutable( '2027-01-05', $berlin ) ), 'German labels' );
check( '8:30' === hu_chat_clock( strtotime( '2027-01-05T07:30:00Z' ) ) && '9:30' === hu_chat_clock( strtotime( '2027-07-05T07:30:00Z' ) ), 'Berlin time in winter and summer' );

// Fetching and caching.
$many = [];
for ( $i = 1; $i <= 14; $i++ ) $many[ $day( $i ) ] = [ '09:00', '10:00' ];
$reset( [ $slots( [ $day( 0 ) => [ '00:00' ] ] + $many ) ] );
$free = hu_chat_free_slots( 'projekt', 120, 4 );
check( HU_CHAT_SLOTS_MAX_DAYS === count( $free ) && ! isset( $free[ $day( 0 ) ] ), 'past times dropped, eight days at most' );
check( array_keys( $free ) === array_map( $weekday, range( 1, 8 ) ), 'weekends skipped before the eight-day limit' );
[ , $url, $args ] = $http['calls'][0];
check( str_starts_with( $url, 'https://api.cal.com/v2/slots?username=example&eventTypeSlug=projekt&start=' . $day( 0 ) . '&end=' . $day( 21 ) ) && '2024-09-04' === $args['headers']['cal-api-version'] && 4 === $args['timeout'], 'slots request derived from the booking link' );
$cached_days = hu_chat_handle_slots( new WP_REST_Request( [ 'art' => 'projekt' ] ) )->data['tage'];
check( array_column( $cached_days, 'datum' ) === array_keys( $free ), 'cached card still skips weekends' );
check( 1 === count( $http['calls'] ), 'young answer comes from the cache' );
$transients['hu_chat_slots_projekt']['at'] -= 300;
hu_chat_free_slots( 'projekt', HU_CHAT_SLOTS_PROMPT_AGE, 3 );
check( 1 === count( $http['calls'] ), 'the prompt accepts an older answer' );
hu_chat_free_slots( 'projekt', HU_CHAT_SLOTS_CARD_AGE, 4 );
check( 2 === count( $http['calls'] ), 'the card does not' );
$reset( [ new WP_Error( 'timeout', 'geheim' ) ] );
check( null === hu_chat_free_slots( 'agentur', 600, 3 ) && null === hu_chat_free_slots( 'agentur', 600, 3 ) && 1 === count( $http['calls'] ), 'failure remembered' );
$transients['hu_chat_slots_agentur']['at'] -= 61;
hu_chat_free_slots( 'agentur', 600, 3 );
check( 2 === count( $http['calls'] ), 'failure forgotten after a minute' );
check( 503 === hu_chat_handle_slots( new WP_REST_Request( [ 'art' => 'agentur' ] ) )->status, 'broken calendar answers 503' );

// A weekend-only calendar never feeds the assistant or the booking card.
$saturday = new DateTimeImmutable( 'next saturday', $berlin );
$weekend = [ $saturday->format( 'Y-m-d' ) => [ '09:00' ], $saturday->modify( '+1 day' )->format( 'Y-m-d' ) => [ '10:00' ] ];
$reset( [ $slots( $weekend ) ] );
check( ! str_contains( hu_chat_visitor_context( '/whitelabel-retainer/' ), 'FREIE TERMINE' ), 'weekend-only agency calendar has no suggestions' );
check( [] === hu_chat_handle_slots( new WP_REST_Request( [ 'art' => 'agentur' ] ) )->data['tage'], 'weekend-only cached calendar has no times' );

// Prompt block.
$reset( [ $slots( [ $weekday( 1 ) => [ '08:30', '09:00', '09:30', '10:00', '10:30', '11:00', '11:30' ], $weekday( 2 ) => [ '09:00' ], $weekday( 3 ) => [ '09:00', '14:00' ], $weekday( 4 ) => [ '16:45' ] ] ) ] );
$context = hu_chat_visitor_context( '/whitelabel-retainer/' );
check( str_contains( $context, 'Aktuelle Seite des Besuchers: /whitelabel-retainer/' ) && str_contains( $context, 'Heute ist ' . hu_chat_day_label( new DateTimeImmutable( 'now', $berlin ) ) ), 'page and date' );
check( str_contains( $context, ': 8:30, 9:30, 10:30, 11:30 Uhr' ) && str_contains( $context, ': 9:00, 14:00 Uhr' ) && ! str_contains( $context, '16:45' ), 'three days, up to four times spread over the day' );
check( str_contains( $http['calls'][0][1], 'eventTypeSlug=agentur' ) && 3 === $http['calls'][0][2]['timeout'], 'agency page uses the agency calendar' );
$reset( [ [ 'code' => 500, 'body' => '' ] ] );
check( ! str_contains( hu_chat_visitor_context( '/' ), 'FREIE TERMINE' ), 'no times, no section' );

// Tool.
$tool = hu_chat_sanitize_tool_event( [ 'name' => 'termin_anbieten', 'input' => [ 'gespraech' => 'x', 'anliegen' => '<b>Relaunch</b>', 'tag' => '2027-02-30', 'email' => 'nope', 'fremd' => 1 ] ] );
check( [ 'gespraech' => 'projekt', 'anliegen' => 'Relaunch', 'tag' => '', 'name' => '', 'email' => '' ] === $tool['input'], 'booking tool sanitized' );
check( '2027-02-28' === hu_chat_sanitize_booking_input( [ 'tag' => '2027-02-28' ] )['tag'], 'valid day kept' );

// Phone.
foreach ( [ '0511 123456' => '+49511123456', '+49 (0)511 / 12 34-56' => '+49511123456', '0049 511 123456' => '+49511123456', '+43 1 234567' => '+431234567', '511 123456' => '', '0511 12a' => '', '+49' => '' ] as $raw => $expected ) {
	check( $expected === hu_chat_normalize_phone( (string) $raw ), 'phone ' . $raw );
}

// Booking.
$open  = $slots( [ $weekday( 2 ) => [ '10:00', '11:00' ] ] );
$start = gmdate( 'Y-m-d\TH:i:s\Z', strtotime( $iso( $weekday( 2 ), '10:00' ) ) );
$input = [ 'art' => 'projekt', 'name' => 'Petra Geheim', 'email' => 'petra.geheim@example.test', 'start' => $start, 'weise' => 'telefon', 'telefon' => '0511 123456', 'anliegen' => 'Vertraulicher Relaunch', 'page' => '/kontakt/' ];
$book  = static fn( array $change = [] ) => hu_chat_handle_booking( new WP_REST_Request( array_merge( $input, $change ) ) );
$made  = [ 'code' => 201, 'body' => '{"status":"success"}' ];

$reset( [ $slots( $weekend ) ], [ $made ] );
foreach ( array_keys( $weekend ) as $date ) {
	$refused = $book( [ 'start' => $iso( $date, '10:00' ) ] );
	check( 400 === $refused->status && 'weekend' === $refused->data['error_code'] && [] === $http['calls'], 'weekend rejected before contacting Cal.com' );
}
foreach ( [ '2027-01-01T23:30:00Z', '2027-07-02T22:30:00Z' ] as $friday ) {
	check( 'weekend' === $book( [ 'art' => 'agentur', 'start' => $friday ] )->data['error_code'], 'Friday UTC already Saturday in Berlin' );
}
check( hu_chat_is_weekday( strtotime( '2027-07-04T22:30:00Z' ) ), 'Sunday UTC already Monday in Berlin' );

$reset( [ $open ], [ $made ] );
$result = $book();
$sent   = json_decode( $posts()[0][2]['body'], true );
check( 201 === $result->status && hu_chat_day_label( new DateTimeImmutable( $weekday( 2 ), $berlin ) ) . ', 10:00 Uhr' === $result->data['wann'], 'booked with a spoken time' );
check( 'https://api.cal.com/v2/bookings' === $posts()[0][1] && '2026-02-25' === $posts()[0][2]['headers']['cal-api-version'] && 12 === $posts()[0][2]['timeout'], 'booking endpoint' );
check( $start === $sent['start'] && 'example' === $sent['username'] && 'projekt' === $sent['eventTypeSlug'] && [ 'quelle' => 'chat', 'seite' => '/kontakt/' ] === $sent['metadata'], 'booking names calendar, time and source' );
check( [ 'type' => 'attendeePhone', 'phone' => '+49511123456' ] === $sent['location'] && '+49511123456' === $sent['attendee']['phoneNumber'] && [ 'notes' => 'Vertraulicher Relaunch' ] === $sent['bookingFieldsResponses'], 'phone call and notes' );
check( ! isset( $transients['hu_chat_slots_projekt'] ), 'cached times dropped after a booking' );

$reset( [ $open ], [ $made ] );
$book( [ 'weise' => 'video', 'anliegen' => '' ] );
$sent = json_decode( $posts()[0][2]['body'], true );
check( [ 'type' => 'integration', 'integration' => 'google-meet' ] === $sent['location'] && ! isset( $sent['attendee']['phoneNumber'], $sent['bookingFieldsResponses'] ), 'video call carries no phone number' );

$reset( [ $open ], [ $made ] );
check( 200 === $book( [ 'company_website' => 'x' ] )->status && [] === $http['calls'], 'honeypot books nothing' );
foreach ( [ [ 'name' => '' ], [ 'email' => 'nope' ], [ 'start' => 'morgen' ], [ 'telefon' => '12' ] ] as $change ) {
	check( 400 === $book( $change )->status && [] === $http['calls'], 'incomplete: ' . key( $change ) );
}
$gone = $book( [ 'start' => gmdate( 'Y-m-d\TH:i:s\Z', strtotime( $iso( $weekday( 2 ), '12:00' ) ) ) ] );
check( 409 === $gone->status && 2 === count( $gone->data['tage'][0]['zeiten'] ) && [] === $posts(), 'time that is not free: 409 with new times, no booking' );

$reset( [ $open, $slots( [ $weekday( 2 ) => [ '11:00' ] ] ) ], [ [ 'code' => 400, 'body' => 'petra.geheim@example.test no_available_users' ] ] );
check( 409 === $book()->status, 'time taken in the same moment: 409' );
$reset( [ $open ], [ [ 'code' => 400, 'body' => 'internal detail' ] ] );
$result = $book();
check( 502 === $result->status && 'booking_rejected' === $result->data['error_code'] && ! str_contains( json_encode( $result->data ), 'internal' ), 'Cal.com errors never reach the visitor' );
$reset( [ $open ], [ new WP_Error( 'http', 'petra.geheim timeout' ) ] );
check( 'booking_unclear' === $book()->data['error_code'] && 1 === count( $posts() ), 'timeout: exactly one attempt' );
$reset( [ [ 'code' => 500, 'body' => '' ] ] );
check( 503 === $book()->status && [] === $posts(), 'no booking without fresh times' );
$reset( [ $open ], [ $made ] );
for ( $i = 0; $i < HU_CHAT_BOOKING_HOURLY; $i++ ) $book();
check( 429 === $book()->status && HU_CHAT_BOOKING_HOURLY === count( $posts() ), 'own hourly limit' );

$written = file_get_contents( $log );
unlink( $log );
check( str_contains( $written, 'booking_rejected' ) && ! preg_match( '/geheim|petra|511|Relaunch|internal/i', preg_replace( '/^\[[^\]]*\] /m', '', $written ) ), 'log carries fixed categories only' );

echo "Chat booking: $checks checks passed; no network used.\n";
