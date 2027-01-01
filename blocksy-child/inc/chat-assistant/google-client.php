<?php
/** Claude on Google Cloud, EU endpoint only: one streamed transport, no SDK, no provider fallback. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Last refusal (status, time and step only) for the admin page; cleared by the next answer. */
const HU_CHAT_GOOGLE_REJECTION = 'hu_chat_google_rejection';
const HU_CHAT_GOOGLE_TOKEN_URL = 'https://oauth2.googleapis.com/token';

/** Google answered with a 4xx status: nothing was generated, nothing is billed. */
class HU_Chat_Google_Rejected extends RuntimeException {}

/** The sign-in was refused (or the key cannot sign, code 0); the model was never called. */
final class HU_Chat_Google_Login_Rejected extends HU_Chat_Google_Rejected {}

/** Other HTTP error status (5xx, 529, redirect) or no connection at all: not billed, one more attempt is allowed. */
final class HU_Chat_Google_Unavailable extends RuntimeException {}

/** The visitor has already waited for the whole time limit; billing is uncertain. */
final class HU_Chat_Google_Timeout extends RuntimeException {}

/** Incremental text/event-stream parser; chunks may end anywhere, even inside a character. */
final class HU_Chat_SSE_Parser {
	private const MAX_BYTES = 262144;

	private string $line = '';
	private bool $skip_lf = false;
	private string $event = '';
	private string $data = '';
	private bool $open = false;

	/** @return array<int, array{event: string, data: string}> */
	public function push( string $chunk ): array {
		$events = [];
		$length = strlen( $chunk );
		$offset = 0;
		while ( $offset < $length ) {
			if ( $this->skip_lf ) {
				$this->skip_lf = false;
				if ( "\n" === $chunk[ $offset ] ) {
					$offset++;
					continue;
				}
			}
			$size        = strcspn( $chunk, "\r\n", $offset );
			$this->line .= substr( $chunk, $offset, $size );
			$offset     += $size;
			if ( strlen( $this->line ) + strlen( $this->data ) > self::MAX_BYTES ) {
				throw new RuntimeException( 'chat_sse_size' );
			}
			if ( $offset >= $length ) {
				break;
			}
			$this->skip_lf = "\r" === $chunk[ $offset ];
			$offset++;
			$line       = $this->line;
			$this->line = '';
			if ( '' !== $line ) {
				$this->field( $line );
			} elseif ( $this->open ) {
				$events[]    = [ 'event' => $this->event, 'data' => $this->data ];
				$this->event = '';
				$this->data  = '';
				$this->open  = false;
			}
		}
		return $events;
	}

	public function finish(): void {
		if ( '' !== $this->line || $this->open ) {
			throw new RuntimeException( 'chat_sse_truncated' );
		}
	}

	private function field( string $line ): void {
		if ( ':' === $line[0] ) {
			return;
		}
		$parts = explode( ':', $line, 2 );
		$value = $parts[1] ?? '';
		if ( '' !== $value && ' ' === $value[0] ) {
			$value = substr( $value, 1 );
		}
		if ( 'event' === $parts[0] ) {
			$this->event = $value;
			$this->open  = true;
		} elseif ( 'data' === $parts[0] ) {
			$this->data .= ( '' === $this->data ? '' : "\n" ) . $value;
			$this->open  = true;
		}
	}
}

/**
 * Service account from HU_GOOGLE_SERVICE_ACCOUNT: the JSON key file or base64 of
 * it. The project ID becomes part of the address, so both names are checked
 * strictly. `token_uri` and everything else in the file is ignored.
 *
 * @return array{project_id: string, client_email: string, private_key: string, private_key_id: string}|null
 */
function hu_chat_google_credentials( #[\SensitiveParameter] string $raw ): ?array {
	$raw  = trim( $raw );
	$json = '{' === ( $raw[0] ?? '' ) ? $raw : (string) base64_decode( $raw, true );
	$data = json_decode( $json, true, 4 );
	if ( ! is_array( $data ) || 'service_account' !== ( $data['type'] ?? null ) ) {
		return null;
	}
	$patterns = [
		'project_id'     => '/\A[a-z][a-z0-9-]{4,28}[a-z0-9]\z/',
		'client_email'   => '/\A[a-z0-9-]{1,63}@[a-z0-9.-]{1,100}\.gserviceaccount\.com\z/',
		'private_key'    => '#\A-----BEGIN PRIVATE KEY-----\s[A-Za-z0-9+/=\s]+-----END PRIVATE KEY-----\s*\z#',
		'private_key_id' => '/\A[A-Za-z0-9_-]{8,128}\z/',
	];
	$account = [];
	foreach ( $patterns as $key => $pattern ) {
		if ( ! is_string( $data[ $key ] ?? null ) || ! preg_match( $pattern, $data[ $key ] ) ) {
			return null;
		}
		$account[ $key ] = $data[ $key ];
	}
	return $account;
}

/** Signed sign-in request (RS256), valid for ten minutes. */
function hu_chat_google_jwt( #[\SensitiveParameter] array $account, int $now ): string {
	$encode = static function ( #[\SensitiveParameter] string $bytes ): string {
		return rtrim( strtr( base64_encode( $bytes ), '+/', '-_' ), '=' );
	};
	$head   = [ 'alg' => 'RS256', 'typ' => 'JWT', 'kid' => $account['private_key_id'] ];
	$claims = [
		'iss'   => $account['client_email'],
		'scope' => 'https://www.googleapis.com/auth/cloud-platform',
		'aud'   => HU_CHAT_GOOGLE_TOKEN_URL,
		'iat'   => $now,
		'exp'   => $now + 600,
	];
	$input  = $encode( json_encode( $head, JSON_THROW_ON_ERROR ) ) . '.' . $encode( json_encode( $claims, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES ) );
	$key    = openssl_pkey_get_private( $account['private_key'] );
	if ( false === $key || ! openssl_sign( $input, $signature, $key, OPENSSL_ALGO_SHA256 ) ) {
		throw new HU_Chat_Google_Login_Rejected( 'chat_google_login_rejected' );
	}
	return $input . '.' . $encode( $signature );
}

/** Fixed address; the location is always the EU multi-region. */
function hu_chat_google_url( string $project, string $model ): string {
	return 'https://aiplatform.eu.rep.googleapis.com/v1/projects/' . rawurlencode( $project ) . '/locations/eu/publishers/anthropic/models/' . rawurlencode( $model ) . ':streamRawPredict';
}

class HU_Chat_Google_Client extends HU_Chat_Client {
	/** Everything else (ping, future event types) is skipped without being decoded. */
	private const EVENTS = [ 'message_start', 'content_block_start', 'content_block_delta', 'content_block_stop', 'message_delta', 'message_stop' ];

	/** Returns the parsed service account. Closures keep secrets out of var_export() and serialization. */
	private Closure $account;
	/** Returns the access token; lives only as long as this object, for the second attempt. */
	private ?Closure $token = null;
	private string $model;
	/** Internal transport seam for network-free tests; never read from runtime config. @var callable|null */
	private $transport;

	public function __construct(
		#[\SensitiveParameter]
		array $config,
		?callable $transport = null
	) {
		$account         = hu_chat_google_credentials( (string) ( $config['service_account'] ?? '' ) );
		$this->account   = static function () use ( $account ): ?array {
			return $account;
		};
		$this->model     = (string) ( $config['model'] ?? '' );
		$this->transport = $transport;
	}

	/** @return array<string, mixed> */
	public function __debugInfo(): array {
		return [ 'service_account' => '[redacted]', 'token' => '[redacted]', 'attempts' => $this->attempts ];
	}

	/** One streamed attempt plus at most one more, and only while the visitor has seen nothing. */
	public function invoke( #[\SensitiveParameter] string $body, callable $emit, ?callable $tick = null ): string {
		for ( $try = 0; ; $try++ ) {
			$stream                 = new HU_Chat_Anthropic_Stream();
			$this->attempts[ $try ] = null;
			try {
				$this->stream( $body, $stream, $emit, $tick );
				$this->attempts[ $try ] = $stream->usage;
				return 'stream';
			} catch ( HU_Chat_Google_Rejected $error ) {
				$this->attempts[ $try ] = [];
				throw $error;
			} catch ( Throwable $error ) {
				if ( $stream->complete ) {
					$this->attempts[ $try ] = $stream->usage;
				} elseif ( $error instanceof HU_Chat_Google_Unavailable ) {
					$this->attempts[ $try ] = [];
				}
				if ( $stream->visible ) {
					throw new RuntimeException( 'chat_partial_stream' );
				}
				if ( 'refusal' === $stream->stop_reason ) {
					throw new RuntimeException( 'chat_google_refused' );
				}
				if ( $error instanceof HU_Chat_Google_Timeout ) {
					throw $error;
				}
				if ( $try > 0 ) {
					throw new RuntimeException( 'chat_google_transport' );
				}
			}
			$emit( 'probe', [ 'stage' => 'retry' ] );
		}
	}

	private function stream( #[\SensitiveParameter] string $body, HU_Chat_Anthropic_Stream $stream, callable $emit, ?callable $tick ): void {
		$parser = new HU_Chat_SSE_Parser();
		$relay  = static function ( string $event, array $data ) use ( $emit ): void {
			$emit( $event, 'probe' === $event ? [ 'stage' => 'google_start' ] : $data );
		};
		$this->request( $body, $tick, static function ( string $chunk ) use ( $parser, $stream, $relay ): void {
			foreach ( $parser->push( $chunk ) as $frame ) {
				if ( 'error' === $frame['event'] ) {
					throw new RuntimeException( 'chat_model_error' );
				}
				if ( ! in_array( $frame['event'], self::EVENTS, true ) ) {
					continue;
				}
				$event = json_decode( $frame['data'], true, 32, JSON_THROW_ON_ERROR );
				if ( ! is_array( $event ) ) {
					throw new RuntimeException( 'chat_google_event' );
				}
				$stream->accept( $event, $relay );
			}
		} );
		$parser->finish();
		if ( ! $stream->complete || ! $stream->visible || 'refusal' === $stream->stop_reason ) {
			throw new RuntimeException( 'chat_incomplete_stream' );
		}
	}

	/** Addresses and limits; only the test subclass with its local server changes them. */
	protected function token_connection(): array {
		return [
			CURLOPT_URL            => HU_CHAT_GOOGLE_TOKEN_URL,
			CURLOPT_PROTOCOLS      => CURLPROTO_HTTPS,
			CURLOPT_CONNECTTIMEOUT => 5,
			CURLOPT_TIMEOUT        => 8,
		];
	}

	protected function connection(): array {
		return [
			CURLOPT_URL            => hu_chat_google_url( ( $this->account )()['project_id'], $this->model ),
			CURLOPT_PROTOCOLS      => CURLPROTO_HTTPS,
			CURLOPT_CONNECTTIMEOUT => 5,
			CURLOPT_TIMEOUT        => 35,
		];
	}

	/** Nothing here is billed: 4xx ends the answer, everything else allows the second attempt. */
	private function login(): void {
		$account = ( $this->account )();
		if ( null === $account ) {
			throw new HU_Chat_Google_Login_Rejected( 'chat_google_login_rejected' );
		}
		$handle = curl_init();
		if ( false === $handle ) {
			throw new HU_Chat_Google_Unavailable( 'chat_google_unavailable' );
		}
		$reply = '';
		curl_setopt_array( $handle, $this->token_connection() + [
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => http_build_query( [
				'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
				'assertion'  => hu_chat_google_jwt( $account, time() ),
			], '', '&' ),
			CURLOPT_HTTPHEADER => [ 'content-type: application/x-www-form-urlencoded', 'accept: application/json' ],
			CURLOPT_FOLLOWLOCATION => false,
			CURLOPT_VERBOSE => false,
			CURLOPT_SSL_VERIFYPEER => true,
			CURLOPT_SSL_VERIFYHOST => 2,
			CURLOPT_WRITEFUNCTION => static function ( $curl, #[\SensitiveParameter] string $chunk ) use ( &$reply ): int {
				$reply .= $chunk;
				return strlen( $reply ) > 16384 ? 0 : strlen( $chunk );
			},
		] );
		$ok     = curl_exec( $handle );
		$status = (int) curl_getinfo( $handle, CURLINFO_RESPONSE_CODE );
		curl_close( $handle );
		if ( $status >= 400 && $status < 500 ) {
			throw new HU_Chat_Google_Login_Rejected( 'chat_google_login_rejected', $status );
		}
		$data  = false !== $ok && 200 === $status ? json_decode( $reply, true, 4 ) : null;
		$token = is_array( $data ) ? ( $data['access_token'] ?? null ) : null;
		if ( ! is_string( $token ) || ! preg_match( '/\A[\x21-\x7e]+\z/', $token ) ) {
			throw new HU_Chat_Google_Unavailable( 'chat_google_unavailable', $status );
		}
		$this->token = static function () use ( $token ): string {
			return $token;
		};
	}

	private function request( #[\SensitiveParameter] string $body, ?callable $tick, callable $consume ): void {
		if ( null !== $this->transport ) {
			( $this->transport )( $body, true, $consume, $tick );
			return;
		}
		if ( null === $this->token ) {
			$this->login();
		}
		$handle = curl_init();
		if ( false === $handle ) {
			throw new RuntimeException( 'chat_curl_init' );
		}
		$status       = 0;
		$content_type = '';
		$received     = 0;
		$failed       = false;
		curl_setopt_array( $handle, $this->connection() + [
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => $body,
			CURLOPT_HTTPHEADER => [
				'content-type: application/json',
				'accept: text/event-stream',
				'authorization: Bearer ' . ( $this->token )(),
			],
			CURLOPT_FOLLOWLOCATION => false,
			CURLOPT_VERBOSE => false,
			CURLOPT_SSL_VERIFYPEER => true,
			CURLOPT_SSL_VERIFYHOST => 2,
			CURLOPT_NOPROGRESS => null === $tick,
			CURLOPT_XFERINFOFUNCTION => static function () use ( $tick ): int {
				if ( null !== $tick ) {
					$tick();
				}
				return 0;
			},
			CURLOPT_HEADERFUNCTION => static function ( $curl, string $line ) use ( &$status, &$content_type ): int {
				if ( preg_match( '/^HTTP\/\S+\s+(\d{3})/', $line, $match ) ) {
					$status       = (int) $match[1];
					$content_type = '';
				} elseif ( 0 === stripos( $line, 'content-type:' ) ) {
					$content_type = strtolower( trim( substr( $line, 13 ) ) );
				}
				return strlen( $line );
			},
			CURLOPT_WRITEFUNCTION => static function ( $curl, string $chunk ) use ( $consume, &$status, &$content_type, &$received, &$failed ): int {
				$received += strlen( $chunk );
				if ( $received > 2 * 1024 * 1024 ) {
					$failed = true;
					return 0;
				}
				if ( 200 !== $status ) {
					return strlen( $chunk ); // Discard error bodies, including echoed inputs.
				}
				try {
					if ( 0 !== strpos( $content_type, 'text/event-stream' ) ) {
						throw new RuntimeException( 'chat_stream_content_type' );
					}
					$consume( $chunk );
				} catch ( Throwable $error ) {
					$failed = true;
					return 0;
				}
				return strlen( $chunk );
			},
		] );
		$ok    = curl_exec( $handle );
		$errno = curl_errno( $handle );
		$sent  = curl_getinfo( $handle, CURLINFO_PRETRANSFER_TIME ) > 0;
		curl_close( $handle );
		if ( $status >= 400 && $status < 500 ) {
			throw new HU_Chat_Google_Rejected( 'chat_google_rejected', $status );
		}
		if ( 0 === $status && ! $sent ) {
			throw new HU_Chat_Google_Unavailable( 'chat_google_unavailable' ); // The request never left.
		}
		if ( CURLE_OPERATION_TIMEDOUT === $errno && ! $failed ) {
			throw new HU_Chat_Google_Timeout( 'chat_google_timeout' );
		}
		if ( $status >= 300 ) {
			throw new HU_Chat_Google_Unavailable( 'chat_google_unavailable', $status );
		}
		if ( false === $ok || $failed || 200 !== $status ) {
			throw new RuntimeException( 'chat_google_transport' );
		}
	}
}

/** The one client for the configured provider; there is no fallback to the other one. */
function hu_chat_client(
	#[\SensitiveParameter]
	array $config
): HU_Chat_Client {
	return 'google' === ( $config['provider'] ?? '' ) ? new HU_Chat_Google_Client( $config ) : new HU_Chat_Bedrock_Client( $config );
}

/**
 * The current models always think, and thinking counts toward max_tokens. „Aus“
 * therefore becomes low effort with its own tokens; fixed Haiku budgets map to
 * the nearest effort.
 *
 * @return array{thinking: array<string, mixed>, output_config: array<string, string>, extra_tokens: int}
 */
function hu_chat_google_thinking( string $value ): array {
	$value  = strtolower( trim( $value ) );
	$budget = hu_chat_thinking_settings( $value )['thinking']['budget_tokens'] ?? 0;
	if ( $budget ) {
		$value = $budget < 4096 ? 'medium' : 'high';
	}
	$effort = isset( HU_CHAT_GOOGLE_EFFORTS[ $value ] ) ? $value : 'low';
	return [ 'thinking' => [ 'type' => 'adaptive' ], 'output_config' => [ 'effort' => $effort ], 'extra_tokens' => HU_CHAT_GOOGLE_EFFORTS[ $effort ] ];
}

/** HU_GOOGLE_EFFORT before the shared switch; an unknown value is ignored. */
function hu_chat_google_effort_fixed( array $config ): string {
	$effort = (string) ( $config['effort'] ?? '' );
	return isset( HU_CHAT_GOOGLE_EFFORTS[ $effort ] ) ? $effort : '';
}

/** Body fields every request to Google shares; the model is part of the address. @return array<string, mixed> */
function hu_chat_google_body_base( int $max_tokens, array $thinking ): array {
	return [
		'anthropic_version' => 'vertex-2023-10-16',
		'stream'            => true,
		'max_tokens'        => $max_tokens,
		'thinking'          => $thinking['thinking'],
		'output_config'     => $thinking['output_config'],
	];
}

/** Fixed category for log and admin page; never the exception text. */
function hu_chat_google_record_failure( Throwable $error ): void {
	if ( $error instanceof HU_Chat_Google_Rejected ) {
		$status = (int) $error->getCode();
		$login  = $error instanceof HU_Chat_Google_Login_Rejected;
		error_log( '[hu-chat] google_' . ( $login ? 'login_' : '' ) . 'rejected_' . $status );
		set_transient( HU_CHAT_GOOGLE_REJECTION, [ 'status' => $status, 'time' => time(), 'login' => $login ], 30 * DAY_IN_SECONDS );
		return;
	}
	$known = [
		'chat_google_timeout' => 'google_timeout',
		'chat_google_refused' => 'google_refused',
		'chat_partial_stream' => 'google_partial_stream',
	];
	error_log( '[hu-chat] ' . ( $known[ $error->getMessage() ] ?? 'google_transport_failed' ) );
}

function hu_chat_google_record_success(): void {
	if ( false !== get_transient( HU_CHAT_GOOGLE_REJECTION ) ) {
		delete_transient( HU_CHAT_GOOGLE_REJECTION );
	}
}

function hu_chat_google_rejection_text( int $status, bool $login = false ): string {
	$texts = [
		400 => 'Anfrage abgelehnt',
		401 => 'Anmeldung abgelehnt',
		403 => 'Dienstkonto ohne Rolle „Agent Platform User“, Schnittstelle oder Modell nicht aktiviert',
		404 => 'Modell nicht aktiviert oder unbekannt',
		429 => 'Limit bei Google erreicht',
	];
	$text = $login && 429 !== $status ? 'Google nimmt den Schlüssel nicht an (gelöscht oder falsch kopiert)' : ( $texts[ $status ] ?? 'Anfrage abgelehnt' );
	return $text . ( $status ? ' (HTTP ' . $status . ')' : '' );
}
