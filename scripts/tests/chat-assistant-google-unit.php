<?php
/**
 * Hermetic tests for Claude on Google Cloud. No WordPress boot; the only
 * sockets are on 127.0.0.1 (a local mock started as `… server <log>`).
 */
// Traces carry arguments here, whatever the local php.ini says: the leak checks need the worst case.
ini_set( 'zend.exception_ignore_args', '0' );
function mock_events( array $events ): string {
	return implode( '', array_map( static fn( $e ) => 'event: ' . $e['type'] . "\ndata: " . json_encode( $e, JSON_UNESCAPED_UNICODE ) . "\n\n", $events ) );
}
function mock_answer( string $text, array $usage = [ 'input_tokens' => 10, 'cache_read_input_tokens' => 1000 ] ): string {
	return mock_events( [
		[ 'type' => 'message_start', 'message' => [ 'usage' => $usage ] ],
		[ 'type' => 'ping' ],
		[ 'type' => 'content_block_start', 'index' => 0, 'content_block' => [ 'type' => 'thinking', 'thinking' => '' ] ],
		[ 'type' => 'content_block_delta', 'index' => 0, 'delta' => [ 'type' => 'thinking_delta', 'thinking' => 'geheim' ] ],
		[ 'type' => 'content_block_stop', 'index' => 0 ],
		[ 'type' => 'content_block_start', 'index' => 1, 'content_block' => [ 'type' => 'text', 'text' => '' ] ],
		[ 'type' => 'content_block_delta', 'index' => 1, 'delta' => [ 'type' => 'text_delta', 'text' => $text ] ],
		[ 'type' => 'content_block_stop', 'index' => 1 ],
		[ 'type' => 'message_delta', 'delta' => [ 'stop_reason' => 'end_turn' ], 'usage' => [ 'output_tokens' => 5 ] ],
		[ 'type' => 'message_stop' ],
	] );
}

if ( 'server' === ( $argv[1] ?? '' ) ) {
	$server = stream_socket_server( 'tcp://127.0.0.1:0' );
	echo stream_socket_get_name( $server, false ) . "\n";
	$seen = [];
	while ( $socket = @stream_socket_accept( $server, 20 ) ) {
		$head = '';
		while ( ! str_contains( $head, "\r\n\r\n" ) && ! feof( $socket ) ) $head .= fread( $socket, 8192 );
		[ $head, $body ] = explode( "\r\n\r\n", $head, 2 ) + [ '', '' ];
		preg_match( '/content-length: (\d+)/i', $head, $length );
		while ( strlen( $body ) < (int) ( $length[1] ?? 0 ) && ! feof( $socket ) ) $body .= fread( $socket, 8192 );
		preg_match( '#^POST /(\S+)#', $head, $path );
		$path          = $path[1] ?? '';
		$seen[ $path ] = ( $seen[ $path ] ?? 0 ) + 1;
		file_put_contents( $argv[2], "$path $body\n", FILE_APPEND );
		if ( str_starts_with( $path, 'token' ) ) {
			$status = [ 'token400' => '400 Bad Request', 'token500' => '500 Internal Server Error', 'token302' => '302 Found' ][ $path ] ?? '200 OK';
			if ( 'tokenflaky' === $path && 1 === $seen[ $path ] ) $status = '503 Service Unavailable';
			if ( 'tokenslow' === $path ) sleep( 2 );
			$reply = '200 OK' === $status ? '{"access_token":"ya29.fixture-SECRET","expires_in":3599,"token_type":"Bearer"}' : '{"error":"invalid_grant","error_description":"' . $body . '"}';
			if ( 'tokenbig' === $path ) $reply .= str_repeat( ' ', 20000 );
			if ( 'tokenjunk' === $path ) $reply = '{"access_token":"a\r\nb"}';
			@fwrite( $socket, "HTTP/1.1 $status\r\nContent-Type: application/json\r\nLocation: /token\r\nContent-Length: " . strlen( $reply ) . "\r\nConnection: close\r\n\r\n$reply" );
			fclose( $socket );
			continue;
		}
		$status        = [ '401' => '401 Unauthorized', '403' => '403 Forbidden', '429' => '429 Too Many Requests', '302' => '302 Found' ][ $path ] ?? '200 OK';
		if ( 'overloaded' === $path && 1 === $seen[ $path ] ) $status = '529 Overloaded';
		foreach ( [ 'content-type: application/json', 'accept: text/event-stream', 'authorization: Bearer ya29.fixture-SECRET' ] as $needed ) {
			if ( ! preg_match( '/^' . preg_quote( $needed, '/' ) . '\r?$/mi', $head ) ) $status = '418 Missing header';
		}
		$type = 'html' === $path ? 'text/html' : 'text/event-stream; charset=utf-8';
		if ( '200 OK' !== $status ) {
			$error = '{"type":"error","error":{"message":"ya29.fixture-SECRET ' . $body . '"}}';
			fwrite( $socket, "HTTP/1.1 $status\r\nContent-Type: application/json\r\nLocation: /ok\r\nContent-Length: " . strlen( $error ) . "\r\nConnection: close\r\n\r\n$error" );
			fclose( $socket );
			continue;
		}
		fwrite( $socket, "HTTP/1.1 200 OK\r\nContent-Type: $type\r\nTransfer-Encoding: chunked\r\nConnection: close\r\n\r\n" );
		$bytes = mock_answer( 'Grüße für Haşim' );
		if ( 'slow' === $path ) $bytes = substr( $bytes, 0, 150 );
		foreach ( str_split( $bytes, 7 ) as $part ) {
			@fwrite( $socket, dechex( strlen( $part ) ) . "\r\n$part\r\n" );
			if ( 'ok' === $path ) usleep( 1000 );
		}
		if ( 'slow' === $path ) sleep( 3 );
		if ( 'reset' !== $path ) @fwrite( $socket, "0\r\n\r\n" );
		fclose( $socket );
	}
	exit;
}

define( 'ABSPATH', __DIR__ . '/' );
define( 'HOUR_IN_SECONDS', 3600 );
define( 'MINUTE_IN_SECONDS', 60 );
define( 'DAY_IN_SECONDS', 86400 );
// A throwaway key pair per run; the key ID carries the marker every leak check looks for.
$pair = openssl_pkey_new( [ 'private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA ] );
openssl_pkey_export( $pair, $pem );
$public  = openssl_pkey_get_details( $pair )['key'];
$account = [ 'type' => 'service_account', 'project_id' => 'mein-projekt-123456', 'private_key_id' => 'kid-fixture-SECRET', 'private_key' => $pem, 'client_email' => 'chat@mein-projekt-123456.iam.gserviceaccount.com', 'token_uri' => 'https://evil.example/token' ];
define( 'KEY', json_encode( $account ) );
$root   = dirname( __DIR__, 2 );
$env    = [];
$store  = [ 'options' => [], 'transients' => [] ];
$routes = [];
$telemetry = [];
$log_file  = tempnam( sys_get_temp_dir(), 'hu-chat-log' );
ini_set( 'error_log', $log_file );
function add_action( ...$args ) {}
function add_filter( ...$args ) {}
function current_user_can( $cap ) { return true; }
function wp_verify_nonce( ...$args ) { return true; }
function wp_salt( $scheme ) { return 'salt'; }
function sanitize_text_field( $s ) { return trim( strip_tags( (string) $s ) ); }
function sanitize_textarea_field( $s ) { return trim( strip_tags( (string) $s ) ); }
function sanitize_email( $s ) { return (string) $s; }
function is_email( $s ) { return (bool) filter_var( $s, FILTER_VALIDATE_EMAIL ); }
function wp_json_encode( $data, $flags = 0 ) { return json_encode( $data, $flags | JSON_THROW_ON_ERROR ); }
function home_url( $path = '/' ) { return 'https://example.test' . $path; }
function admin_url( $path = '' ) { return 'https://example.test/wp-admin/' . $path; }
function rest_url( $path ) { return 'https://example.test/wp-json/' . $path; }
function wp_create_nonce( $action ) { return 'nonce'; }
function wp_nonce_field( $action ) {}
function submit_button( ...$args ) {}
function checked( ...$args ) {}
function selected( ...$args ) {}
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $s ) { return esc_html( $s ); }
function esc_url( $s ) { return esc_html( $s ); }
function number_format_i18n( $n, $d = 0 ) { return number_format( $n, $d, ',', '.' ); }
function wp_date( $format, $time ) { return gmdate( $format, $time ); }
function current_time( $type ) { return time(); }
function wp_parse_url( $url, $component = -1 ) { return parse_url( $url, $component ); }
function hu_get_contact_email() { return 'kontakt@example.test'; }
function nexus_get_mail_runtime_value( $keys, $default = '' ) { $v = trim( (string) ( $GLOBALS['env'][ $keys[0] ] ?? '' ) ); return '' !== $v ? $v : $default; }
function nexus_api_telemetry_append_log( $entry ) { $GLOBALS['telemetry'][] = $entry; }
function get_option( $key, $default = false ) { return $GLOBALS['store']['options'][ $key ] ?? $default; }
function update_option( $key, $value, $autoload = null ) { $GLOBALS['store']['options'][ $key ] = $value; }
function hu_seitencache_leeren() { $GLOBALS['purged'] = ( $GLOBALS['purged'] ?? 0 ) + 1; }
function add_option( $key, $value ) { $GLOBALS['store']['options'][ $key ] ??= $value; }
function get_transient( $key ) { return $GLOBALS['store']['transients'][ $key ] ?? false; }
function set_transient( $key, $value, $ttl ) { $GLOBALS['store']['transients'][ $key ] = $value; }
function delete_transient( $key ) { unset( $GLOBALS['store']['transients'][ $key ] ); }
function wp_cache_delete( ...$args ) {}
function hu_chat_booking_urls() { return [ 'general' => 'https://example.test/kontakt/', 'agency' => 'https://example.test/kontakt/' ]; }
function hu_chat_system_prompt() { return 'SYSTEM'; }
function is_wp_error( $value ) { return $value instanceof WP_Error; }
class WP_Error { public function __construct( public $code = '', public $message = '', public $data = [] ) {} }
class WP_REST_Response { public function __construct( public $data, public $status ) {} }
class WP_REST_Request {
	public function __construct( private string $body = '{}' ) {}
	public function get_header( $key ) { return 'origin' === $key ? 'https://example.test' : 'valid'; }
	public function get_body() { return $this->body; }
}
class Chat_Google_DB {
	public string $options = 'wp_options';
	private array $args = [];
	public function prepare( $sql, ...$args ) { $this->args = $args; return $sql; }
	public function query( $sql ) {
		[ $amount, $key ] = $this->args;
		$value = (int) ( $GLOBALS['store']['options'][ $key ] ?? 0 );
		if ( isset( $this->args[2] ) && $value > $this->args[2] ) return 0;
		$GLOBALS['store']['options'][ $key ] = str_contains( $sql, 'GREATEST' ) ? max( 0, $value - $amount ) : $value + $amount;
		return 1;
	}
}
$wpdb = new Chat_Google_DB();
foreach ( [ 'config', 'sigv4', 'eventstream', 'bedrock-client', 'google-client', 'sse', 'budget', 'knowledge', 'rest', 'spike', 'conversation', 'booking', 'admin' ] as $file ) {
	require $root . '/blocksy-child/inc/chat-assistant/' . $file . '.php';
}
$checks = 0;
function check( bool $ok, string $label ): void {
	global $checks;
	if ( ! $ok ) { fwrite( STDERR, "FAIL: $label\n" ); exit( 1 ); }
	$checks++;
}
/** @return Throwable|null */
function thrown( callable $call ) {
	try { $call(); } catch ( Throwable $error ) { return $error; }
	return null;
}

// Provider switch: only the exact word selects Google; the discarded direct API is unknown.
$bedrock_env   = [ 'HU_CHAT_MODE' => 'live', 'HU_BEDROCK_ACCESS_KEY_ID' => 'AKID', 'HU_BEDROCK_SECRET_ACCESS_KEY' => 'AWSSECRET', 'HU_BEDROCK_MODEL_ID' => 'eu.anthropic.claude-haiku-4-5-20251001-v1:0', 'HU_CHAT_PRICE_INPUT' => '1', 'HU_CHAT_PRICE_OUTPUT' => '5', 'HU_CHAT_PRICE_CACHE_WRITE' => '1.25', 'HU_CHAT_PRICE_CACHE_READ' => '0.1' ];
$env           = $bedrock_env + [ 'HU_GOOGLE_SERVICE_ACCOUNT' => KEY ];
$bedrock       = hu_chat_config();
foreach ( [ '', 'bedrock', 'anthropic', 'Anthropic', 'google-cloud', 'vertex', 'aws' ] as $value ) {
	$env['HU_CHAT_PROVIDER'] = $value;
	check( 'bedrock' === hu_chat_provider() && $bedrock === hu_chat_config() && hu_chat_client( hu_chat_config() ) instanceof HU_Chat_Bedrock_Client, 'provider stays Bedrock for "' . $value . '"' );
}
check( 'bedrock' === $bedrock['provider'] && ! isset( $bedrock['service_account'] ) && ! in_array( KEY, $bedrock, true ), 'Bedrock config carries no service account' );
check( hu_chat_public_config_valid( $bedrock ) && is_array( hu_chat_lead_config( $bedrock ) ), 'Bedrock stays valid with its lead model' );
foreach ( [ 'google', ' Google ', 'GOOGLE' ] as $value ) {
	$env['HU_CHAT_PROVIDER'] = $value;
	check( 'google' === hu_chat_provider(), 'provider Google for "' . $value . '"' );
}
$config = hu_chat_config();
check( [ 'provider', 'mode', 'service_account', 'model', 'effort', 'budget', 'prices' ] === array_keys( $config ) && ! str_contains( json_encode( $config ), 'AWSSECRET' ), 'Google config carries no AWS credentials' );
check( 'claude-sonnet-5-6' === $config['model'] && [ 'input' => '2.20', 'output' => '11', 'cache_write' => '2.75', 'cache_read' => '0.11' ] === $config['prices'], 'default model with its own prices, never the Bedrock ones' );
check( hu_chat_public_config_valid( $config ) && ! hu_chat_config_valid( $config ) && hu_chat_assistant_enabled(), 'live valid for the assistant, not for the probe' );
check( null === hu_chat_lead_config( $config ) && 'aus' === hu_chat_lead_block( $config ) && null === hu_chat_lead_job( $config, [], '/', 'S' ), 'no lead model, so nothing goes to Bedrock' );
check( hu_chat_client( $config ) instanceof HU_Chat_Google_Client, 'factory follows the provider' );
foreach ( [ [ 'service_account', '' ], [ 'service_account', 'a b' ], [ 'model', 'eu.anthropic.claude-sonnet-5-6' ], [ 'model', 'claude-haiku-4-5' ], [ 'model', 'claude-opus-5-6' ], [ 'model', 'claude-fable-5-2' ], [ 'model', 'claude-sonnet-5-6/../x' ], [ 'model', '' ], [ 'mode', 'off' ], [ 'budget', 'NaN' ], [ 'prices', [ 'output' => '' ] ] ] as [ $key, $value ] ) {
	check( ! hu_chat_public_config_valid( array_merge( $config, [ $key => $value ] ) ), 'reject ' . $key . ' ' . json_encode( $value ) );
}
$env['HU_GOOGLE_MODEL_ID'] = 'claude-opus-5-6';
$env += [ 'HU_GOOGLE_PRICE_INPUT' => '4.4', 'HU_GOOGLE_PRICE_OUTPUT' => '22', 'HU_GOOGLE_PRICE_CACHE_WRITE' => '5.5', 'HU_GOOGLE_PRICE_CACHE_READ' => '0.22' ];
check( [] === hu_chat_config()['prices'] && ! hu_chat_assistant_enabled(), 'Opus 5.6 stays refused, prices from wp-config do not open it' );
$env['HU_GOOGLE_MODEL_ID'] = 'claude-opus-5-5';
check( hu_chat_assistant_enabled() && '22' === hu_chat_config()['prices']['output'], 'Opus 5.5 is allowed with its own prices' );
$env = $bedrock_env;
$env['HU_CHAT_PROVIDER'] = 'google';
check( ! hu_chat_assistant_enabled(), 'missing key disables the chat, no fallback to Bedrock' );
unset( $env['HU_CHAT_PROVIDER'] );
check( $bedrock === hu_chat_config(), 'switching back restores the Bedrock config' );

// Service account: JSON or base64, everything that could bend the address or sender is refused.
$parsed = array_intersect_key( $account, array_flip( [ 'project_id', 'client_email', 'private_key', 'private_key_id' ] ) );
foreach ( [ KEY, base64_encode( KEY ), chunk_split( base64_encode( KEY ) ), " \n" . json_encode( $account, JSON_PRETTY_PRINT ) ] as $raw ) {
	$got = hu_chat_google_credentials( $raw );
	ksort( $got );
	ksort( $parsed );
	check( $parsed === $got, 'service account parsed, token_uri dropped' );
}
foreach ( [
	[ 'type', 'authorized_user' ], [ 'type', null ],
	[ 'project_id', 'mein/projekt' ], [ 'project_id', '../../evil' ], [ 'project_id', "mein-projekt\n" ], [ 'project_id', 'mein-projekt?x=1' ], [ 'project_id', 'Mein-Projekt' ], [ 'project_id', [ 'mein-projekt' ] ], [ 'project_id', null ],
	[ 'client_email', 'chat@example.test' ], [ 'client_email', 'chat@evil.example/.gserviceaccount.com' ], [ 'client_email', "a@b.iam.gserviceaccount.com\n" ], [ 'client_email', null ],
	[ 'private_key', 'geheim' ], [ 'private_key', $public ], [ 'private_key', substr( $pem, 0, 200 ) ], [ 'private_key', null ],
	[ 'private_key_id', '' ], [ 'private_key_id', "ab\"cdefgh" ], [ 'private_key_id', 12345678 ],
] as [ $key, $value ] ) {
	check( null === hu_chat_google_credentials( json_encode( [ $key => $value ] + $account ) ), 'refused ' . $key . ' ' . substr( json_encode( $value ), 0, 40 ) );
}
foreach ( [ '', '{', '[]', '"x"', 'null', '%%%', base64_encode( 'kein json' ), substr( KEY, 0, 300 ) ] as $raw ) check( null === hu_chat_google_credentials( $raw ), 'refused raw value ' . substr( $raw, 0, 20 ) );

// Signed sign-in request, checked with the public key.
$decode = static fn( string $part ) => base64_decode( strtr( $part, '-_', '+/' ) );
$jwt    = hu_chat_google_jwt( $parsed, 1800000000 );
$parts  = explode( '.', $jwt );
check( 3 === count( $parts ) && ! preg_match( '/[^A-Za-z0-9._-]/', $jwt ) && 1 === openssl_verify( $parts[0] . '.' . $parts[1], $decode( $parts[2] ), $public, OPENSSL_ALGO_SHA256 ), 'JWT signature verifies' );
check( [ 'alg' => 'RS256', 'typ' => 'JWT', 'kid' => $account['private_key_id'] ] === json_decode( $decode( $parts[0] ), true ), 'JWT header names the key' );
check( [ 'iss' => $account['client_email'], 'scope' => 'https://www.googleapis.com/auth/cloud-platform', 'aud' => 'https://oauth2.googleapis.com/token', 'iat' => 1800000000, 'exp' => 1800000600 ] === json_decode( $decode( $parts[1] ), true ), 'JWT claims' );
$broken = [ 'private_key' => "-----BEGIN PRIVATE KEY-----\nR0VIRUlNLVNFQ1JFVA==\n-----END PRIVATE KEY-----\n" ] + $account;
$e      = null;
try { hu_chat_google_jwt( $broken, 1 ); } catch ( Throwable $e ) {} // No closure here: print_r() would show what it captured.
check( $e instanceof HU_Chat_Google_Login_Rejected && 0 === $e->getCode() && ! str_contains( $e . print_r( $e, true ), 'R0VIRUl' ), 'unusable key refused without a trace of it' );
foreach ( array_keys( HU_CHAT_GOOGLE_PRICES ) as $model ) check( "https://aiplatform.eu.rep.googleapis.com/v1/projects/mein-projekt-123456/locations/eu/publishers/anthropic/models/$model:streamRawPredict" === hu_chat_google_url( 'mein-projekt-123456', $model ), 'EU address for ' . $model );

// Bodies.
$messages = [ [ 'role' => 'user', 'content' => 'Grüße' ] ];
$expected = json_encode( [
	'anthropic_version' => 'bedrock-2023-05-31',
	'max_tokens'        => 2498,
	'system'            => [ [ 'type' => 'text', 'text' => 'SYSTEM', 'cache_control' => [ 'type' => 'ephemeral' ] ], [ 'type' => 'text', 'text' => hu_chat_visitor_context( '/' ) ] ],
	'tools'             => [ hu_chat_tool_definition(), hu_chat_booking_tool_definition() ],
	'messages'          => $messages,
	'thinking'          => [ 'type' => 'enabled', 'budget_tokens' => 2048 ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
check( $expected === hu_chat_conversation_body( $messages, '/', 'SYSTEM', null, $bedrock ) && $expected === hu_chat_conversation_body( $messages, '/', 'SYSTEM' ), 'Bedrock body byte-identical' );
check( '{"anthropic_version":"bedrock-2023-05-31","max_tokens":200,"messages":[{"role":"user","content":"' . HU_CHAT_SPIKE_PROMPT . '"}]}' === hu_chat_spike_probe_body( $bedrock ) && 200 === hu_chat_spike_max_tokens( $bedrock ), 'Bedrock probe byte-identical' );
$env  = [ 'HU_CHAT_MODE' => 'live', 'HU_CHAT_PROVIDER' => 'google', 'HU_GOOGLE_SERVICE_ACCOUNT' => KEY ];
$body = json_decode( hu_chat_conversation_body( $messages, '/', 'SYSTEM', null, $config ), true );
$was  = json_decode( $expected, true );
$keys = array_keys( $body );
sort( $keys );
check( [ 'anthropic_version', 'max_tokens', 'messages', 'output_config', 'stream', 'system', 'thinking', 'tools' ] === $keys, 'Google body has exactly the supported fields' );
check( 'vertex-2023-10-16' === $body['anthropic_version'] && true === $body['stream'] && [ 'type' => 'adaptive' ] === $body['thinking'] && [ 'effort' => 'medium' ] === $body['output_config'] && 450 + 4096 === $body['max_tokens'], 'Google body values' );
check( $was['system'] === $body['system'] && $was['tools'] === $body['tools'] && $was['messages'] === $body['messages'], 'prompt, cache marker, tools and history are the same on both paths' );
foreach ( [ '' => 'low', 'off' => 'low', '512' => 'low', 'unsinn' => 'low', '1024' => 'medium', '2048' => 'medium', '4095' => 'medium', '4096' => 'high', '16000' => 'high', 'low' => 'low', 'medium' => 'medium', 'high' => 'high', 'max' => 'max' ] as $value => $effort ) {
	$thinking = hu_chat_google_thinking( (string) $value );
	check( $effort === $thinking['output_config']['effort'] && 'adaptive' === $thinking['thinking']['type'] && ! isset( $thinking['thinking']['budget_tokens'] ) && $thinking['extra_tokens'] >= 2048, 'thinking ' . $value . ' becomes ' . $effort );
}
$store['options'][ HU_CHAT_THINKING_OPTION ] = 'off';
check( 'low' === hu_chat_base_thinking( $config )['output_config']['effort'], 'admin level off becomes low effort' );
$store['options'] = [];
$probe = json_decode( hu_chat_spike_probe_body( $config ), true );
check( 200 + 2048 === $probe['max_tokens'] && 'low' === $probe['output_config']['effort'] && 'vertex-2023-10-16' === $probe['anthropic_version'] && ! isset( $probe['model'] ) && ! isset( $probe['inference_geo'] ), 'probe leaves room for thinking' );
check( hu_chat_spike_reserve( $config, hu_chat_spike_max_tokens( $config ) )['amount'] === 2 * (int) ceil( 1024 * 11 + 2248 * 11 ), 'probe reservation covers two attempts with thinking' );

// SSE parser.
$stream = ": Kommentar\r\n\r\nevent: a\r\ndata: eins\r\ndata:zwei ü\r\nid: 7\r\n\r\nevent: ping\ndata: {}\n\ndata: 3\r\rdata\n\n";
$wanted = [ [ 'event' => 'a', 'data' => "eins\nzwei ü" ], [ 'event' => 'ping', 'data' => '{}' ], [ 'event' => '', 'data' => '3' ], [ 'event' => '', 'data' => '' ] ];
for ( $size = 1; $size <= strlen( $stream ); $size++ ) {
	$parser = new HU_Chat_SSE_Parser();
	$got    = array_merge( ...array_map( [ $parser, 'push' ], str_split( $stream, $size ) ) );
	$parser->finish();
	check( $wanted === $got, 'SSE chunk size ' . $size );
}
foreach ( [ 'data: x', "data: x\n", "event: a\n", "data: x\n\ndat" ] as $cut ) {
	$parser = new HU_Chat_SSE_Parser();
	$parser->push( $cut );
	check( null !== thrown( [ $parser, 'finish' ] ), 'incomplete trailing event is an error' );
}
check( null !== thrown( static function () { $p = new HU_Chat_SSE_Parser(); for ( $i = 0; $i < 300; $i++ ) $p->push( 'data: ' . str_repeat( 'x', 1000 ) . "\n" ); } ), 'event size bounded' );

// Client through the transport seam. Each step is bytes to stream and/or an exception.
$events = [];
$emit   = static function ( $event, $data ) use ( &$events ) { $events[] = [ $event, $data ]; };
$texts  = static function () use ( &$events ) { return implode( '', array_map( static fn( $e ) => $e[1]['text'], array_filter( $events, static fn( $e ) => 'text' === $e[0] ) ) ); };
$calls  = 0;
$client = static function ( array ...$steps ) use ( &$calls, &$events, $config ) {
	$calls  = 0;
	$events = [];
	return new HU_Chat_Google_Client( $config, static function ( $body, $stream, $consume, $tick ) use ( &$calls, $steps ) {
		$step = $steps[ $calls++ ] ?? [ '', new RuntimeException( 'unexpected attempt' ) ];
		if ( $tick ) $tick();
		foreach ( '' === $step[0] ? [] : str_split( $step[0], 5 ) as $chunk ) $consume( $chunk );
		if ( isset( $step[1] ) ) throw $step[1];
	} );
};
$usage   = [ 'input_tokens' => 10, 'cache_read_input_tokens' => 1000, 'output_tokens' => 5 ];
$http    = static fn( int $status ) => $status < 500 ? new HU_Chat_Google_Rejected( 'chat_google_rejected', $status ) : new HU_Chat_Google_Unavailable( 'chat_google_unavailable', $status );
$start   = mock_events( [ [ 'type' => 'message_start', 'message' => [ 'usage' => [ 'input_tokens' => 10 ] ] ] ] );
$spoken  = $start . mock_events( [ [ 'type' => 'content_block_delta', 'index' => 0, 'delta' => [ 'type' => 'text_delta', 'text' => 'Halb' ] ] ] );
$error   = mock_events( [ [ 'type' => 'error', 'error' => [ 'type' => 'overloaded_error' ] ] ] );
$refusal = mock_events( [ [ 'type' => 'message_delta', 'delta' => [ 'stop_reason' => 'refusal' ], 'usage' => [ 'output_tokens' => 2 ] ], [ 'type' => 'message_stop' ] ] );

$ticks = 0;
$c     = $client( [ "event: future\ndata: kein json\n\n" . mock_answer( 'Grüße' ) ] );
check( 'stream' === $c->invoke( '{}', $emit, static function () use ( &$ticks ) { $ticks++; } ) && 'Grüße' === $texts() && [ $usage ] === $c->attempts && 1 === $ticks, 'normal answer, unknown event ignored, usage recorded, tick passed on' );
check( ! str_contains( json_encode( $events ), 'geheim' ) && ! str_contains( json_encode( $events ), 'bedrock' ), 'thinking stays internal' );
$c = $client( [ $start . mock_events( [
	[ 'type' => 'content_block_start', 'index' => 0, 'content_block' => [ 'type' => 'tool_use', 'name' => HU_CHAT_TOOL_NAME, 'input' => [] ] ],
	[ 'type' => 'content_block_delta', 'index' => 0, 'delta' => [ 'type' => 'input_json_delta', 'partial_json' => '{"name":"A' ] ],
	[ 'type' => 'content_block_delta', 'index' => 0, 'delta' => [ 'type' => 'input_json_delta', 'partial_json' => 'na"}' ] ],
	[ 'type' => 'content_block_stop', 'index' => 0 ],
	[ 'type' => 'message_delta', 'delta' => [ 'stop_reason' => 'tool_use' ], 'usage' => [ 'output_tokens' => 9 ] ],
	[ 'type' => 'message_stop' ],
] ) ] );
check( 'stream' === $c->invoke( '{}', $emit ) && [ 'tool', [ 'name' => HU_CHAT_TOOL_NAME, 'input' => [ 'name' => 'Ana' ] ] ] === end( $events ), 'tool call assembled' );
foreach ( [ 400, 401, 403, 404, 429 ] as $status ) {
	$c = $client( [ '', $http( $status ) ] );
	$e = thrown( static fn() => $c->invoke( '{}', $emit ) );
	check( $e instanceof HU_Chat_Google_Rejected && $status === $e->getCode() && 1 === $calls && [ [] ] === $c->attempts, $status . ' is not retried and costs nothing' );
}
$c = $client( [ '', $http( 529 ) ], [ mock_answer( 'Da' ) ] );
check( 'stream' === $c->invoke( '{}', $emit ) && [ [], $usage ] === $c->attempts && 'Da' === $texts(), '529 then success' );
$c = $client( [ '', $http( 500 ) ], [ '', $http( 529 ) ], [ mock_answer( 'nie' ) ] );
check( null !== thrown( static fn() => $c->invoke( '{}', $emit ) ) && 2 === $calls && [ [], [] ] === $c->attempts, 'two attempts at most' );
$c = $client( [ '', new RuntimeException( 'reset' ) ], [ mock_answer( 'Da' ) ] );
check( 'stream' === $c->invoke( '{}', $emit ) && [ null, $usage ] === $c->attempts, 'reset retried, first attempt stays reserved' );
$c = $client( [ $start, new HU_Chat_Google_Timeout( 'chat_google_timeout' ) ] );
check( thrown( static fn() => $c->invoke( '{}', $emit ) ) instanceof HU_Chat_Google_Timeout && 1 === $calls && [ null ] === $c->attempts, 'timeout is not retried' );
$c = $client( [ $start . $error ], [ mock_answer( 'Da' ) ] );
check( 'stream' === $c->invoke( '{}', $emit ) && 2 === $calls && 'Da' === $texts(), 'error event before text is retried' );
foreach ( [ 'error event' => [ $spoken . $error ], 'reset' => [ $spoken, new RuntimeException( 'x' ) ], 'truncated stream' => [ $spoken ] ] as $label => $step ) {
	$c = $client( $step );
	$e = thrown( static fn() => $c->invoke( '{}', $emit ) );
	check( 'chat_partial_stream' === $e->getMessage() && 1 === $calls && [ null ] === $c->attempts && 'Halb' === $texts(), $label . ' after text is never retried' );
}
$c = $client( [ $start . $refusal ] );
$e = thrown( static fn() => $c->invoke( '{}', $emit ) );
check( 'chat_google_refused' === $e->getMessage() && 1 === $calls && [ [ 'input_tokens' => 10, 'output_tokens' => 2 ] ] === $c->attempts, 'refusal is not retried and its usage is booked' );
$c = $client( [ $spoken . $refusal ] );
check( 'chat_partial_stream' === thrown( static fn() => $c->invoke( '{}', $emit ) )->getMessage() && 1 === $calls && 2 === $c->attempts[0]['output_tokens'], 'refusal after text' );

// Whole route: twenty turns, settlement, done and error event, categories, rejection notice.
$raw = [];
for ( $i = 1; $i <= 20; $i++ ) {
	$raw[] = [ 'role' => 'user', 'text' => "Frage $i" ];
	if ( $i < 20 ) $raw[] = [ 'role' => 'assistant', 'text' => "Antwort $i" ];
}
$run = static function ( array $raw, array ...$steps ) use ( $client, $config ) {
	$response = hu_chat_conversation_prepare( new WP_REST_Request( json_encode( [ 'messages' => $raw, 'page' => '/' ] ) ) );
	if ( $response instanceof WP_Error ) return $response;
	$job = $GLOBALS['hu_chat_conversation'];
	$out = '';
	$c   = $client( ...$steps );
	hu_chat_conversation_answer( $job, $config, $c, null, new HU_Chat_SSE_Writer( 0, static function ( $bytes ) use ( &$out ) { $out .= $bytes; } ) );
	return [ $job, $out ];
};
$cost_key = 'hu_chat_cost_' . gmdate( 'Ym' );
$store    = [ 'options' => [], 'transients' => [] ];
[ $job, $out ] = $run( $raw, [ mock_answer( 'Gern.' ) ] );
$sent = json_decode( $job['body'], true );
check( 39 === count( $sent['messages'] ) && 'Frage 20' === $sent['messages'][38]['content'] && null === $job['lead'], 'twenty-turn history reaches Google complete' );
check( 2 * hu_chat_attempt_ceiling( $config['prices'], strlen( $job['body'] ), $sent['max_tokens'] ) === $job['reservation']['amount'], 'reservation covers both streamed attempts' );
check( str_contains( $out, 'event: done' ) && str_contains( $out, '"anbieter":"google"' ) && str_contains( $out, '"modell":"basis"' ) && str_contains( $out, '"cache_gelesen":1000' ), 'done event names the provider' );
check( (int) ceil( 10 * 2.2 + 5 * 11 + 1000 * 0.11 ) === $store['options'][ $cost_key ], 'settled at the EU prices' );
$before = $store['options'][ $cost_key ];
[ , $out ] = $run( $raw, [ '', $http( 401 ) ] );
check( str_contains( $out, 'event: error' ) && str_contains( $out, 'kontakt@example.test' ) && ! str_contains( $out, '401' ), 'visitor sees the usual error text only' );
check( $before === $store['options'][ $cost_key ] && 'google_transport_failed' === end( $telemetry )['error_code'], 'rejection refunded completely, telemetry names the provider' );
check( [ 'status', 'time', 'login' ] === array_keys( get_transient( HU_CHAT_GOOGLE_REJECTION ) ) && str_contains( file_get_contents( $log_file ), '[hu-chat] google_rejected_401' ), 'rejection stored as status, time and step, logged as category' );
$page = static function () { ob_start(); hu_chat_admin_page(); return ob_get_clean(); };
$html = $page();
check( str_contains( $html, 'Google Cloud, nur EU' ) && str_contains( $html, 'Anmeldung abgelehnt (HTTP 401)' ) && str_contains( $html, '<th>Modell</th>' ) && ! str_contains( $html, 'Beratungsmodell' ) && str_contains( $html, 'Kurz – ' ) && ! str_contains( $html, 'Aus – ' ), 'admin page for Google Cloud' );
check( ! str_contains( $html, 'SECRET' ) && ! str_contains( $html, 'PRIVATE KEY' ) && ! str_contains( $html, 'mein-projekt' ), 'admin page never shows the key, not even partly' );
foreach ( [ 400 => 'Anfrage abgelehnt', 403 => 'Agent Platform User', 404 => 'Modell nicht aktiviert oder unbekannt', 429 => 'Limit bei Google erreicht' ] as $status => $text ) check( str_contains( hu_chat_google_rejection_text( $status ), $text ), 'admin text for ' . $status );
$run( $raw, [ '', new HU_Chat_Google_Login_Rejected( 'chat_google_login_rejected', 400 ) ] );
check( $before === $store['options'][ $cost_key ] && str_contains( $page(), 'Google nimmt den Schlüssel nicht an (gelöscht oder falsch kopiert) (HTTP 400)' ) && str_contains( file_get_contents( $log_file ), '[hu-chat] google_login_rejected_400' ), 'refused sign-in costs nothing and has its own text and category' );
check( str_contains( hu_chat_google_rejection_text( 429, true ), 'Limit' ) && ! str_contains( hu_chat_google_rejection_text( 0, true ), 'HTTP' ), 'sign-in texts for 429 and an unusable key' );
$run( $raw, [ mock_answer( 'Gern.' ) ] );
check( false === get_transient( HU_CHAT_GOOGLE_REJECTION ), 'next success clears the notice' );
$env['HU_CHAT_MODE'] = 'preview';
ob_start(); hu_chat_spike_admin_page(); $html = ob_get_clean();
check( str_contains( $html, 'Zähltest an Google Cloud' ) && ! str_contains( $html, 'SECRET' ), 'streaming test available for Google Cloud' );
check( hu_chat_spike_prepare( new WP_REST_Request( '{}' ) ) instanceof WP_REST_Response, 'streaming test request accepted' );
$env = $bedrock_env;
$html = $page();
check( str_contains( $html, 'AWS Bedrock Frankfurt' ) && str_contains( $html, 'Beratungsmodell' ) && str_contains( $html, '<th>Basismodell</th>' ) && str_contains( $html, 'Aus – schnellste Antwort' ), 'admin page for Bedrock keeps its rows' );
$env = [ 'HU_CHAT_MODE' => 'live', 'HU_CHAT_PROVIDER' => 'google', 'HU_GOOGLE_SERVICE_ACCOUNT' => KEY ];

// Raw request cap: the longest valid history fits even fully escaped.
$full = [];
for ( $i = 0; $i < 20; $i++ ) { $full[] = [ 'role' => 'assistant', 'text' => str_repeat( 'ş', 6000 ) ]; $full[] = [ 'role' => 'user', 'text' => str_repeat( 'ş', 2000 ) ]; }
array_unshift( $full, $full[0], $full[0] );
$json = json_encode( [ 'messages' => $full, 'page' => '/' . str_repeat( 'a', 199 ) ] );
$env['HU_CHAT_MONTHLY_BUDGET_USD'] = '200';
check( strlen( $json ) > 1000000 && hu_chat_conversation_prepare( new WP_REST_Request( $json ) ) instanceof WP_REST_Response, 'longest valid history fits under the cap' );
$big = hu_chat_conversation_prepare( new WP_REST_Request( '{"messages":[{"role":"user","text":"Hallo"}]' . str_repeat( ' ', HU_CHAT_MAX_BODY_BYTES ) . '}' ) );
check( $big instanceof WP_Error && 'chat_payload' === $big->code && 400 === $big->data['status'], 'oversized request rejected before decoding' );

// Real HTTP against a local mock.
final class Local_Google_Client extends HU_Chat_Google_Client {
	public string $url = '';
	public string $token_url = '';
	protected function token_connection(): array {
		return [ CURLOPT_URL => $this->token_url ] + $this->connection();
	}
	protected function connection(): array {
		return [ CURLOPT_URL => $this->url, CURLOPT_PROTOCOLS => CURLPROTO_HTTP, CURLOPT_CONNECTTIMEOUT => 1, CURLOPT_TIMEOUT => 1, CURLOPT_PROXY => '' ];
	}
}
foreach ( [ 'connection' => [ 'https://aiplatform.eu.rep.googleapis.com/v1/projects/mein-projekt-123456/locations/eu/publishers/anthropic/models/claude-sonnet-5-6:streamRawPredict', 35 ], 'token_connection' => [ 'https://oauth2.googleapis.com/token', 8 ] ] as $method => [ $url, $limit ] ) {
	$production = new ReflectionMethod( HU_Chat_Google_Client::class, $method );
	$production->setAccessible( true );
	check( [ CURLOPT_URL => $url, CURLOPT_PROTOCOLS => CURLPROTO_HTTPS, CURLOPT_CONNECTTIMEOUT => 5, CURLOPT_TIMEOUT => $limit ] === $production->invoke( new HU_Chat_Google_Client( $config ) ), 'production address and limits: ' . $method );
}
$seen_file = tempnam( sys_get_temp_dir(), 'hu-chat-seen' );
$server = proc_open( [ PHP_BINARY, __FILE__, 'server', $seen_file ], [ 1 => [ 'pipe', 'w' ] ], $pipes );
$exposed = '';
try {
	$address = trim( fgets( $pipes[1] ) );
	$local   = static function ( string $path, string $token = 'token' ) use ( $address, $config, $seen_file, &$events ) {
		$events = [];
		file_put_contents( $seen_file, '' );
		$c      = new Local_Google_Client( $config );
		$c->url = 'http://' . $address . '/' . $path;
		$c->token_url = 'http://' . $address . '/' . $token;
		return $c;
	};
	$paths = static fn() => array_map( static fn( $line ) => explode( ' ', $line )[0], file( $seen_file ) );
	$ticks = 0;
	$c     = $local( 'ok' );
	check( 'stream' === $c->invoke( '{"frage":"geheimtext"}', $emit, static function () use ( &$ticks ) { $ticks++; } ) && 'Grüße für Haşim' === $texts() && [ $usage ] === $c->attempts && $ticks > 0, 'real HTTP: headers accepted, chunks inside characters' );
	parse_str( explode( ' ', file( $seen_file, FILE_IGNORE_NEW_LINES )[0] )[1], $form );
	[ $head, $claims, $signature ] = explode( '.', $form['assertion'] );
	check( [ 'token', 'ok' ] === $paths() && [ 'grant_type', 'assertion' ] === array_keys( $form ) && 'urn:ietf:params:oauth:grant-type:jwt-bearer' === $form['grant_type'] && 1 === openssl_verify( "$head.$claims", $decode( $signature ), $public, OPENSSL_ALGO_SHA256 ), 'real HTTP: sign-in request is complete and verifiable' );
	foreach ( [ 401, 403, 429 ] as $status ) {
		$c = $local( (string) $status );
		$e = thrown( static fn() => $c->invoke( '{"frage":"geheimtext"}', $emit ) );
		check( $e instanceof HU_Chat_Google_Rejected && $status === $e->getCode() && [ [] ] === $c->attempts, 'real HTTP: ' . $status );
		hu_chat_conversation_log_failure( $e, 'google' );
		$exposed .= $e . print_r( $e, true );
	}
	$c = $local( 'overloaded' );
	check( 'stream' === $c->invoke( '{}', $emit ) && [ [], $usage ] === $c->attempts, 'real HTTP: 529 then success' );
	check( [ 'token', 'overloaded', 'overloaded' ] === $paths(), 'real HTTP: token reused for the second attempt' );
	$c = $local( 'ok', 'token400' );
	$e = thrown( static fn() => $c->invoke( '{"frage":"geheimtext"}', $emit ) );
	check( $e instanceof HU_Chat_Google_Login_Rejected && 400 === $e->getCode() && [ [] ] === $c->attempts && [ 'token400' ] === $paths(), 'real HTTP: refused sign-in is not retried and never reaches the model' );
	hu_chat_conversation_log_failure( $e, 'google' );
	$exposed .= $e . print_r( $e, true );
	foreach ( [ 'token500', 'token302', 'tokenbig', 'tokenjunk', 'tokenslow' ] as $token ) {
		$c = $local( 'ok', $token );
		$e = thrown( static fn() => $c->invoke( '{"frage":"geheimtext"}', $emit ) );
		check( null !== $e && ! $e instanceof HU_Chat_Google_Rejected && [ [], [] ] === $c->attempts && ! in_array( 'ok', $paths(), true ), 'real HTTP: failed sign-in tried twice, nothing booked: ' . $token );
		$exposed .= $e . print_r( $e, true );
	}
	$c = $local( 'ok', 'tokenflaky' );
	check( 'stream' === $c->invoke( '{}', $emit ) && [ [], $usage ] === $c->attempts && [ 'tokenflaky', 'tokenflaky', 'ok' ] === $paths(), 'real HTTP: sign-in succeeds at the second attempt' );
	$c = new class( $config ) extends HU_Chat_Google_Client {
		protected function token_connection(): array { return $this->connection(); }
		protected function connection(): array { return [ CURLOPT_URL => 'http://127.0.0.1:1/', CURLOPT_CONNECTTIMEOUT => 1, CURLOPT_TIMEOUT => 1 ]; }
	};
	check( null !== thrown( static fn() => $c->invoke( '{}', $emit ) ) && [ [], [] ] === $c->attempts, 'real HTTP: no connection books nothing' );
	$c = $local( '302' );
	check( null !== thrown( static fn() => $c->invoke( '{}', $emit ) ) && [ [], [] ] === $c->attempts, 'real HTTP: redirect not followed' );
	$c = $local( 'html' );
	check( null !== thrown( static fn() => $c->invoke( '{}', $emit ) ) && '' === $texts(), 'real HTTP: wrong content type rejected' );
	$c = $local( 'reset' );
	check( 'chat_partial_stream' === thrown( static fn() => $c->invoke( '{}', $emit ) )->getMessage() && $usage === $c->attempts[0], 'real HTTP: connection cut after text' );
	$c     = $local( 'slow' );
	$begun = microtime( true );
	$e     = thrown( static fn() => $c->invoke( '{}', $emit ) );
	check( $e instanceof HU_Chat_Google_Timeout && [ null ] === $c->attempts && microtime( true ) - $begun < 1.9, 'real HTTP: slow server times out once' );
	hu_chat_conversation_log_failure( $e, 'google' );
	ob_start();
	var_dump( $c );
	var_export( $c );
	print_r( $c );
	$exposed .= ob_get_clean() . $e . print_r( $e, true ) . json_encode( $c ) . print_r( $telemetry, true );
} finally {
	proc_terminate( $server );
	unlink( $seen_file );
}
$logged = file_get_contents( $log_file );
unlink( $log_file );
check( str_contains( $logged, 'google_rejected_429' ) && str_contains( $logged, 'google_login_rejected_400' ) && str_contains( $logged, 'google_timeout' ), 'failure categories logged' );
$pem_line = trim( explode( "\n", $pem )[3] );
foreach ( [ 'SECRET', 'ya29', 'PRIVATE KEY', substr( $pem_line, 0, 12 ), substr( KEY, 0, 12 ), 'eyJhbGci', 'geheimtext' ] as $needle ) check( ! str_contains( $exposed . $logged, $needle ), 'never in exception, dump, log or telemetry: ' . $needle );
check( null !== thrown( static fn() => serialize( new HU_Chat_Google_Client( $config ) ) ), 'client cannot be serialized' );

// A later message_delta without usage must not undo a complete answer.
$stream = new HU_Chat_Anthropic_Stream();
foreach ( [
	[ 'type' => 'message_start', 'message' => [ 'usage' => [ 'input_tokens' => 5 ] ] ],
	[ 'type' => 'message_delta', 'delta' => [], 'usage' => [ 'output_tokens' => 2 ] ],
	[ 'type' => 'message_delta', 'delta' => [ 'stop_reason' => 'end_turn' ] ],
	[ 'type' => 'message_stop' ],
] as $event ) $stream->accept( $event, static function () {} );
check( $stream->complete, 'several message_delta events' );

// The privacy page is cached: a provider change empties the cache once and dates the page.
$before = $env;
unset( $store['options'][ HU_CHAT_PROVIDER_OPTION ], $env['HU_CHAT_PROVIDER'] );
hu_chat_provider_follow();
check( 0 === ( $GLOBALS['purged'] ?? 0 ) && 0 === hu_chat_provider_since(), 'default provider changes nothing' );
foreach ( [ 'google' => 1, 'bedrock' => 2 ] as $value => $times ) {
	$env['HU_CHAT_PROVIDER'] = $value;
	hu_chat_provider_follow();
	hu_chat_provider_follow();
	check( $times === $GLOBALS['purged'] && hu_chat_provider_since() > 0, 'cache emptied once for ' . $value );
}
$env = $before;

// Effort from wp-config beats the admin switch; anything undocumented is ignored.
$effort = static fn( string $value ) => hu_chat_base_thinking( [ 'provider' => 'google', 'effort' => $value ] )['output_config']['effort'];
$store['options'][ HU_CHAT_THINKING_OPTION ] = 'gruendlich';
foreach ( [ 'low', 'medium', 'high', 'xhigh', 'max' ] as $value ) check( $value === $effort( $value ), 'effort constant ' . $value );
foreach ( [ '', 'off', '2048', 'turbo' ] as $value ) check( $effort( '' ) === $effort( $value ), 'effort constant ignored: ' . $value );
foreach ( array_keys( HU_CHAT_GOOGLE_PRICES ) as $model ) check( hu_chat_config_valid( [ 'provider' => 'google', 'mode' => 'preview', 'service_account' => KEY, 'model' => $model, 'budget' => '20', 'prices' => HU_CHAT_GOOGLE_PRICES[ $model ] ] ), 'known model ' . $model );

echo "Chat Google: $checks checks passed; local sockets only.\n";
