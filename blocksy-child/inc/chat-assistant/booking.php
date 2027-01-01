<?php
/**
 * Terminbuchung im Chat: GET /nexus/v1/chat/slots und POST /nexus/v1/chat/booking.
 *
 * Der Besucher wählt die Zeit und bucht selbst, das Modell bucht nie. Freie
 * Zeiten und Buchung laufen über die öffentliche Cal.com-API, nur vom Server
 * aus und ohne Schlüssel; Benutzer und Terminart kommen aus
 * hu_chat_booking_urls(). CRM-Eintrag und interne Mail entstehen im
 * Cal.com-Webhook (inc/calcom-webhook.php), hier also nicht noch einmal.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const HU_CHAT_BOOKING_TOOL       = 'termin_anbieten';
const HU_CHAT_BOOKING_KINDS      = [ 'projekt', 'agentur' ];
const HU_CHAT_BOOKING_HOURLY     = 5;
const HU_CHAT_SLOTS_API          = 'https://api.cal.com/v2/slots';
const HU_CHAT_SLOTS_VERSION      = '2024-09-04';
const HU_CHAT_BOOKINGS_API       = 'https://api.cal.com/v2/bookings';
const HU_CHAT_BOOKINGS_VERSION   = '2026-02-25';
const HU_CHAT_SLOTS_RANGE        = 21;
const HU_CHAT_SLOTS_MAX_DAYS     = 8;
const HU_CHAT_SLOTS_CARD_AGE     = 120;
const HU_CHAT_SLOTS_PROMPT_AGE   = 600;
const HU_CHAT_SLOTS_FAILURE_AGE  = 60;

function hu_chat_berlin(): DateTimeZone {
	return new DateTimeZone( 'Europe/Berlin' );
}

/** The local start of the appointment decides, including at a UTC date boundary. */
function hu_chat_is_weekday( int $start ): bool {
	return (int) ( new DateTimeImmutable( '@' . $start ) )->setTimezone( hu_chat_berlin() )->format( 'N' ) <= 5;
}

function hu_chat_booking_kind( $raw ): string {
	return is_string( $raw ) && in_array( $raw, HU_CHAT_BOOKING_KINDS, true ) ? $raw : 'projekt';
}

/** Agency pages show the agency calendar. */
function hu_chat_booking_kind_for_page( string $page ): string {
	return 0 === strpos( $page, '/whitelabel-retainer/' ) ? 'agentur' : 'projekt';
}

/** @return array{username: string, eventTypeSlug: string}|null */
function hu_chat_calendar( string $kind ): ?array {
	$url  = hu_chat_booking_urls()[ 'agentur' === $kind ? 'agency' : 'general' ];
	$host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
	$path = (string) wp_parse_url( $url, PHP_URL_PATH );
	if ( 'cal.com' !== $host || ! preg_match( '#\A/([a-z0-9._-]+)/([a-z0-9._-]+)/?\z#i', $path, $match ) ) {
		return null;
	}
	return [ 'username' => $match[1], 'eventTypeSlug' => $match[2] ];
}

/** Date in German words, independent of the site locale. */
function hu_chat_day_label( DateTimeImmutable $day, string $form = 'lang' ): string {
	$days   = [ 'Sonntag', 'Montag', 'Dienstag', 'Mittwoch', 'Donnerstag', 'Freitag', 'Samstag' ];
	$months = [ 'Januar', 'Februar', 'März', 'April', 'Mai', 'Juni', 'Juli', 'August', 'September', 'Oktober', 'November', 'Dezember' ];
	$short  = [ 'Jan.', 'Feb.', 'März', 'Apr.', 'Mai', 'Juni', 'Juli', 'Aug.', 'Sept.', 'Okt.', 'Nov.', 'Dez.' ];
	$name   = $days[ (int) $day->format( 'w' ) ];
	$month  = (int) $day->format( 'n' ) - 1;
	if ( 'kurz' === $form ) {
		return substr( $name, 0, 2 ) . ' ' . $day->format( 'j' ) . '. ' . $short[ $month ];
	}
	return ( 'knapp' === $form ? substr( $name, 0, 2 ) : $name ) . ', ' . $day->format( 'j' ) . '. ' . $months[ $month ];
}

/**
 * Cal.com answer into Berlin days with Unix times. Anything that is not a
 * valid time on its stated day is dropped.
 *
 * @return array<string, int[]>|null Null when the answer has another shape.
 */
function hu_chat_parse_slots( string $body ): ?array {
	$data = json_decode( $body, true, 8 );
	if ( ! is_array( $data ) || ! is_array( $data['data'] ?? null ) ) {
		return null;
	}
	$days = [];
	foreach ( $data['data'] as $day => $slots ) {
		if ( ! is_array( $slots ) ) {
			continue;
		}
		foreach ( $slots as $slot ) {
			$start = hu_chat_parse_start( is_array( $slot ) ? ( $slot['start'] ?? null ) : null );
			if ( null !== $start && ( new DateTimeImmutable( '@' . $start ) )->setTimezone( hu_chat_berlin() )->format( 'Y-m-d' ) === (string) $day ) {
				$days[ $day ][ $start ] = $start;
			}
		}
	}
	ksort( $days );
	foreach ( $days as $day => $starts ) {
		sort( $starts );
		$days[ $day ] = $starts;
	}
	return $days;
}

/** ISO time with an explicit zone, nothing else. */
function hu_chat_parse_start( $raw ): ?int {
	if ( ! is_string( $raw ) || ! preg_match( '/\A\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d{1,6})?(?:Z|[+-]\d{2}:\d{2})\z/', $raw ) ) {
		return null;
	}
	$time = strtotime( $raw );
	return false === $time ? null : $time;
}

/** Fixed category only: no answer text, no visitor data. */
function hu_chat_booking_log( string $category ): void {
	error_log( '[hu-chat] ' . $category );
}

/**
 * Free times from the cache if young enough, else from Cal.com. A failure is
 * remembered for a minute so a broken calendar slows down nobody.
 *
 * @param int $max_age Seconds a cached answer may be old; 0 always asks Cal.com.
 * @return array<string, int[]>|null Future times per day, null when unknown.
 */
function hu_chat_free_slots( string $kind, int $max_age, int $timeout ): ?array {
	$calendar = hu_chat_calendar( $kind );
	if ( null === $calendar ) {
		return null;
	}
	$key    = 'hu_chat_slots_' . $kind;
	$cached = get_transient( $key );
	$limit  = is_array( $cached ) && null === $cached['days'] ? min( $max_age, HU_CHAT_SLOTS_FAILURE_AGE ) : $max_age;
	if ( ! is_array( $cached ) || time() - $cached['at'] >= $limit ) {
		$today    = new DateTimeImmutable( 'now', hu_chat_berlin() );
		$query    = $calendar + [
			'start'    => $today->format( 'Y-m-d' ),
			'end'      => $today->modify( '+' . HU_CHAT_SLOTS_RANGE . ' days' )->format( 'Y-m-d' ),
			'timeZone' => 'Europe/Berlin',
		];
		$response = wp_remote_get( HU_CHAT_SLOTS_API . '?' . http_build_query( $query ), [
			'timeout'     => $timeout,
			'redirection' => 0,
			'headers'     => [ 'cal-api-version' => HU_CHAT_SLOTS_VERSION, 'Accept' => 'application/json' ],
		] );
		$days     = ! is_wp_error( $response ) && 200 === (int) wp_remote_retrieve_response_code( $response )
			? hu_chat_parse_slots( (string) wp_remote_retrieve_body( $response ) )
			: null;
		if ( null === $days ) {
			hu_chat_booking_log( 'calendar_slots_failed' );
		}
		$cached = [ 'at' => time(), 'days' => $days ];
		set_transient( $key, $cached, HU_CHAT_SLOTS_PROMPT_AGE );
	}
	if ( null === $cached['days'] ) {
		return null;
	}
	// Apply the rule to cached answers too, before limiting the number of days.
	$now  = time();
	$days = [];
	foreach ( $cached['days'] as $date => $starts ) {
		if ( ! $starts || ! hu_chat_is_weekday( $starts[0] ) ) {
			continue;
		}
		$future = array_values( array_filter( $starts, static fn( int $start ): bool => $start > $now ) );
		if ( $future ) {
			$days[ $date ] = $future;
			if ( count( $days ) >= HU_CHAT_SLOTS_MAX_DAYS ) {
				break;
			}
		}
	}
	return $days;
}

/** Days and times as the card shows them. */
function hu_chat_slots_payload( array $days ): array {
	$out = [];
	foreach ( $days as $date => $starts ) {
		$day   = new DateTimeImmutable( $date, hu_chat_berlin() );
		$out[] = [
			'datum'  => $date,
			'kurz'   => hu_chat_day_label( $day, 'kurz' ),
			'knapp'  => hu_chat_day_label( $day, 'knapp' ),
			'lang'   => hu_chat_day_label( $day ),
			'zeiten' => array_map( static fn( int $start ): array => [ 'start' => gmdate( 'Y-m-d\TH:i:s\Z', $start ), 'uhr' => hu_chat_clock( $start ) ], $starts ),
		];
	}
	return $out;
}

function hu_chat_clock( int $start ): string {
	return ( new DateTimeImmutable( '@' . $start ) )->setTimezone( hu_chat_berlin() )->format( 'G:i' );
}

/** Second, uncached system block: page, today and the next free times. */
function hu_chat_visitor_context( string $page ): string {
	$now  = new DateTimeImmutable( 'now', hu_chat_berlin() );
	$kind = hu_chat_booking_kind_for_page( $page );
	$text = 'Aktuelle Seite des Besuchers: ' . $page . "\nHeute ist " . hu_chat_day_label( $now ) . ' ' . $now->format( 'Y, G:i' ) . ' Uhr.';
	$days = hu_chat_free_slots( $kind, HU_CHAT_SLOTS_PROMPT_AGE, 3 );
	if ( ! $days ) {
		return $text;
	}
	$text .= "\n\nFREIE TERMINE (Auswahl, deutsche Zeit, Kalender " . $kind . ')';
	foreach ( array_slice( $days, 0, 3, true ) as $date => $starts ) {
		$last  = count( $starts ) - 1;
		$picks = array_unique( array_map( static fn( int $i ): int => (int) round( $i * $last / 3 ), [ 0, 1, 2, 3 ] ) );
		$text .= "\n" . hu_chat_day_label( new DateTimeImmutable( $date, hu_chat_berlin() ) ) . ': ' . implode( ', ', array_map( static fn( int $i ): string => hu_chat_clock( $starts[ $i ] ), $picks ) ) . ' Uhr';
	}
	return $text;
}

/** @return array<string, mixed> */
function hu_chat_booking_tool_definition(): array {
	return [
		'name'         => HU_CHAT_BOOKING_TOOL,
		'description'  => 'Zeigt dem Besucher im Chat die freien Zeiten für ein Gespräch mit Haşim Üner. Aufrufen, wenn der Besucher ein Gespräch möchte, nach freien Zeiten fragt oder deinen Vorschlag annimmt. Name und E-Mail sind dafür nicht nötig: Der Besucher wählt die Zeit, trägt seine Angaben ein und bucht selbst.',
		'input_schema' => [
			'type'       => 'object',
			'properties' => [
				'gespraech' => [ 'type' => 'string', 'enum' => HU_CHAT_BOOKING_KINDS, 'description' => 'agentur für Agenturen und Webdesigner, die Umsetzung suchen, sonst projekt.' ],
				'anliegen'  => [ 'type' => 'string', 'description' => 'Worum es geht, in zwei bis vier Sätzen, nur was der Besucher gesagt hat. Er sieht den Text und kann ihn ändern.' ],
				'tag'       => [ 'type' => 'string', 'description' => 'Wunschtag des Besuchers als YYYY-MM-DD, nur wenn er einen genannt hat.' ],
				'name'      => [ 'type' => 'string', 'description' => 'Nur wenn der Besucher ihn genannt hat.' ],
				'email'     => [ 'type' => 'string', 'description' => 'Nur wenn der Besucher sie genannt hat.' ],
			],
			'required'   => [ 'gespraech', 'anliegen' ],
		],
	];
}

/** @return array<string, string> */
function hu_chat_sanitize_booking_input( array $input ): array {
	$email = sanitize_email( is_string( $input['email'] ?? null ) ? $input['email'] : '' );
	$day   = is_string( $input['tag'] ?? null ) ? $input['tag'] : '';
	$valid = preg_match( '/\A(\d{4})-(\d{2})-(\d{2})\z/', $day, $match ) && checkdate( (int) $match[2], (int) $match[3], (int) $match[1] );
	return [
		'gespraech' => hu_chat_booking_kind( $input['gespraech'] ?? '' ),
		'anliegen'  => hu_chat_limit_text( $input['anliegen'] ?? '', 1500, true ),
		'tag'       => $valid ? $day : '',
		'name'      => hu_chat_limit_text( $input['name'] ?? '', 120 ),
		'email'     => is_email( $email ) ? $email : '',
	];
}

/** German phone input to E.164, or an empty string. */
function hu_chat_normalize_phone( $raw ): string {
	if ( ! is_string( $raw ) || strlen( $raw ) > 40 || ! preg_match( '#\A[0-9+()/.\s-]+\z#', $raw ) ) {
		return '';
	}
	$phone = (string) preg_replace( '#[^0-9+]#', '', str_replace( '(0)', '', $raw ) );
	$phone = (string) preg_replace( '/\A00/', '+', $phone );
	$phone = (string) preg_replace( '/\A0/', '+49', $phone );
	$phone = (string) preg_replace( '/\A\+490+/', '+49', $phone );
	return preg_match( '/\A\+[1-9]\d{6,14}\z/', $phone ) ? $phone : '';
}

/** @return array<string, mixed>|WP_Error */
function hu_chat_validate_booking( array $payload ) {
	$name  = hu_chat_limit_text( $payload['name'] ?? '', 120 );
	$email = sanitize_email( is_string( $payload['email'] ?? null ) ? $payload['email'] : '' );
	$start = hu_chat_parse_start( $payload['start'] ?? null );
	$phone = '';
	if ( mb_strlen( $name, 'UTF-8' ) < 2 ) {
		return new WP_Error( 'missing_name', 'Bitte einen Namen angeben.' );
	}
	if ( '' === $email || ! is_email( $email ) ) {
		return new WP_Error( 'invalid_email', 'Bitte eine gültige E-Mail-Adresse angeben.' );
	}
	if ( null === $start ) {
		return new WP_Error( 'invalid_start', 'Bitte eine Zeit auswählen.' );
	}
	if ( ! hu_chat_is_weekday( $start ) ) {
		return new WP_Error( 'weekend', 'Am Wochenende finden keine Gespräche statt. Bitte einen anderen Tag wählen.' );
	}
	if ( 'telefon' === ( $payload['weise'] ?? '' ) ) {
		$phone = hu_chat_normalize_phone( $payload['telefon'] ?? '' );
		if ( '' === $phone ) {
			return new WP_Error( 'invalid_phone', 'Bitte eine Telefonnummer mit Vorwahl angeben.' );
		}
	}
	return [
		'art'      => hu_chat_booking_kind( $payload['art'] ?? '' ),
		'name'     => $name,
		'email'    => $email,
		'start'    => $start,
		'telefon'  => $phone,
		'anliegen' => hu_chat_limit_text( $payload['anliegen'] ?? '', 1500, true ),
		'page'     => hu_chat_normalize_page( $payload['page'] ?? '/' ),
	];
}

/** Request body for POST /v2/bookings, version 2026-02-25. */
function hu_chat_booking_body( array $booking, array $calendar ): array {
	$attendee = [ 'name' => $booking['name'], 'email' => $booking['email'], 'timeZone' => 'Europe/Berlin', 'language' => 'de' ];
	$location = [ 'type' => 'integration', 'integration' => 'google-meet' ];
	if ( '' !== $booking['telefon'] ) {
		$attendee['phoneNumber'] = $booking['telefon'];
		$location                = [ 'type' => 'attendeePhone', 'phone' => $booking['telefon'] ];
	}
	$body = $calendar + [
		'start'    => gmdate( 'Y-m-d\TH:i:s\Z', $booking['start'] ),
		'attendee' => $attendee,
		'location' => $location,
		'metadata' => [ 'quelle' => 'chat', 'seite' => $booking['page'] ],
	];
	if ( '' !== $booking['anliegen'] ) {
		$body['bookingFieldsResponses'] = [ 'notes' => $booking['anliegen'] ];
	}
	return $body;
}

function hu_chat_slot_is_free( ?array $days, int $start ): bool {
	return null !== $days && in_array( $start, array_merge( [], ...array_values( $days ) ), true );
}

function hu_chat_booking_taken( array $days ): WP_REST_Response {
	return new WP_REST_Response( [ 'ok' => false, 'error_code' => 'slot_taken', 'error' => 'Diese Zeit ist gerade vergeben worden. Bitte eine andere wählen.', 'tage' => hu_chat_slots_payload( $days ) ], 409 );
}

function hu_chat_booking_failure( string $code, string $text, int $status ): WP_REST_Response {
	return new WP_REST_Response( [ 'ok' => false, 'error_code' => $code, 'error' => $text ], $status );
}

/** @return WP_REST_Response */
function hu_chat_handle_slots( WP_REST_Request $request ) {
	$days     = hu_chat_free_slots( hu_chat_booking_kind( $request->get_param( 'art' ) ), HU_CHAT_SLOTS_CARD_AGE, 4 );
	$response = null === $days
		? hu_chat_booking_failure( 'calendar_unavailable', 'Der Kalender ist gerade nicht erreichbar.', 503 )
		: new WP_REST_Response( [ 'ok' => true, 'tage' => hu_chat_slots_payload( $days ) ], 200 );
	$response->header( 'Cache-Control', 'no-store' );
	return $response;
}

/** @return WP_REST_Response */
function hu_chat_handle_booking( WP_REST_Request $request ) {
	$payload = $request->get_json_params();
	$payload = is_array( $payload ) ? $payload : [];

	// Honeypot: answered like a success so bots learn nothing.
	$trap = $payload['company_website'] ?? '';
	if ( ! is_string( $trap ) || '' !== trim( $trap ) ) {
		return new WP_REST_Response( [ 'ok' => true, 'wann' => '', 'message' => 'Termin eingegangen.' ], 200 );
	}
	$booking = hu_chat_validate_booking( $payload );
	if ( is_wp_error( $booking ) ) {
		return hu_chat_booking_failure( $booking->get_error_code(), $booking->get_error_message(), 400 );
	}
	$contact = hu_get_contact_email();
	if ( ! hu_chat_rate_allow( 'booking', HU_CHAT_BOOKING_HOURLY ) ) {
		return hu_chat_booking_failure( 'rate_limited', 'Zu viele Versuche in kurzer Zeit. Bitte später erneut buchen oder an ' . $contact . ' schreiben.', 429 );
	}
	$calendar = hu_chat_calendar( $booking['art'] );
	$days     = hu_chat_free_slots( $booking['art'], 0, 4 );
	if ( null === $calendar || null === $days ) {
		return hu_chat_booking_failure( 'calendar_unavailable', 'Der Kalender ist gerade nicht erreichbar. Gebucht wurde nichts.', 503 );
	}
	if ( ! hu_chat_slot_is_free( $days, $booking['start'] ) ) {
		return hu_chat_booking_taken( $days );
	}

	// Exactly one attempt: a repeated request could book twice.
	$response = wp_remote_post( HU_CHAT_BOOKINGS_API, [
		'timeout'     => 12,
		'redirection' => 0,
		'headers'     => [ 'cal-api-version' => HU_CHAT_BOOKINGS_VERSION, 'Content-Type' => 'application/json', 'Accept' => 'application/json' ],
		'body'        => wp_json_encode( hu_chat_booking_body( $booking, $calendar ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ),
	] );
	delete_transient( 'hu_chat_slots_' . $booking['art'] );
	$status = is_wp_error( $response ) ? 0 : (int) wp_remote_retrieve_response_code( $response );
	if ( 0 === $status || 408 === $status || $status >= 500 ) {
		// The booking may have gone through; never invite a blind repeat.
		hu_chat_booking_log( 'booking_unclear' );
		return hu_chat_booking_failure( 'booking_unclear', 'Der Kalender hat nicht rechtzeitig geantwortet. Bitte sehen Sie in Ihr Postfach: Kommt in den nächsten Minuten keine Einladung, schreiben Sie an ' . $contact . '.', 502 );
	}
	if ( $status < 200 || $status > 299 ) {
		$days = hu_chat_free_slots( $booking['art'], 0, 4 );
		if ( null !== $days && ! hu_chat_slot_is_free( $days, $booking['start'] ) ) {
			return hu_chat_booking_taken( $days );
		}
		hu_chat_booking_log( 'booking_rejected' );
		return hu_chat_booking_failure( 'booking_rejected', 'Das Buchen hat hier nicht geklappt, der Termin ist noch nicht eingetragen.', 502 );
	}

	$day = ( new DateTimeImmutable( '@' . $booking['start'] ) )->setTimezone( hu_chat_berlin() );
	return new WP_REST_Response(
		[
			'ok'      => true,
			'wann'    => hu_chat_day_label( $day ) . ', ' . hu_chat_clock( $booking['start'] ) . ' Uhr',
			'message' => 'Die Einladung geht an ' . $booking['email'] . '.',
		],
		201
	);
}

function hu_chat_register_booking_routes(): void {
	if ( ! hu_chat_assistant_enabled() ) {
		return;
	}
	register_rest_route( 'nexus/v1', '/chat/slots', [
		'methods'             => WP_REST_Server::READABLE,
		'callback'            => 'hu_chat_handle_slots',
		'permission_callback' => 'hu_chat_conversation_permission',
	] );
	register_rest_route( 'nexus/v1', '/chat/booking', [
		'methods'             => WP_REST_Server::CREATABLE,
		'callback'            => 'hu_chat_handle_booking',
		'permission_callback' => 'hu_chat_conversation_permission',
	] );
}
add_action( 'rest_api_init', 'hu_chat_register_booking_routes' );
