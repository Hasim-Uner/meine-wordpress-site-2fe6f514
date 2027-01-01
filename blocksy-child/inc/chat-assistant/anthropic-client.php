<?php
/** Direct Anthropic Messages API: one streamed transport, no SDK, no provider fallback. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Last refusal (status and time only) for the admin page; cleared by the next answer. */
const HU_CHAT_ANTHROPIC_REJECTION = 'hu_chat_anthropic_rejection';

/** Anthropic answered with a 4xx status: nothing was generated, nothing is billed. */
final class HU_Chat_Anthropic_Rejected extends RuntimeException {}

/** Other HTTP error status (5xx, 529, redirect) or no connection at all: not billed, one more attempt is allowed. */
final class HU_Chat_Anthropic_Unavailable extends RuntimeException {}

/** The visitor has already waited for the whole time limit; billing is uncertain. */
final class HU_Chat_Anthropic_Timeout extends RuntimeException {}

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

class HU_Chat_Anthropic_Client extends HU_Chat_Client {
	private const ENDPOINT = 'https://api.anthropic.com/v1/messages';
	private const VERSION  = '2026-10-21';
	/** Everything else (ping, future event types) is skipped without being decoded. */
	private const EVENTS = [ 'message_start', 'content_block_start', 'content_block_delta', 'content_block_stop', 'message_delta', 'message_stop' ];

	/** Returns the API key. A closure keeps it out of var_export() and serialization. */
	private Closure $key;
	/** Internal transport seam for network-free tests; never read from runtime config. @var callable|null */
	private $transport;

	public function __construct(
		#[\SensitiveParameter]
		array $config,
		?callable $transport = null
	) {
		$key             = (string) ( $config['api_key'] ?? '' );
		$this->key       = static function () use ( $key ): string {
			return $key;
		};
		$this->transport = $transport;
	}

	/** @return array<string, mixed> */
	public function __debugInfo(): array {
		return [ 'api_key' => '[redacted]', 'attempts' => $this->attempts ];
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
			} catch ( HU_Chat_Anthropic_Rejected $error ) {
				$this->attempts[ $try ] = [];
				throw $error;
			} catch ( Throwable $error ) {
				if ( $stream->complete ) {
					$this->attempts[ $try ] = $stream->usage;
				} elseif ( $error instanceof HU_Chat_Anthropic_Unavailable ) {
					$this->attempts[ $try ] = [];
				}
				if ( $stream->visible ) {
					throw new RuntimeException( 'chat_partial_stream' );
				}
				if ( 'refusal' === $stream->stop_reason ) {
					throw new RuntimeException( 'chat_anthropic_refused' );
				}
				if ( $error instanceof HU_Chat_Anthropic_Timeout ) {
					throw $error;
				}
				if ( $try > 0 ) {
					throw new RuntimeException( 'chat_anthropic_transport' );
				}
			}
			$emit( 'probe', [ 'stage' => 'retry' ] );
		}
	}

	private function stream( #[\SensitiveParameter] string $body, HU_Chat_Anthropic_Stream $stream, callable $emit, ?callable $tick ): void {
		$parser = new HU_Chat_SSE_Parser();
		$relay  = static function ( string $event, array $data ) use ( $emit ): void {
			$emit( $event, 'probe' === $event ? [ 'stage' => 'anthropic_start' ] : $data );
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
					throw new RuntimeException( 'chat_anthropic_event' );
				}
				$stream->accept( $event, $relay );
			}
		} );
		$parser->finish();
		if ( ! $stream->complete || ! $stream->visible || 'refusal' === $stream->stop_reason ) {
			throw new RuntimeException( 'chat_incomplete_stream' );
		}
	}

	/** Address and limits; only the test subclass with its local server changes them. */
	protected function connection(): array {
		return [
			CURLOPT_URL            => self::ENDPOINT,
			CURLOPT_PROTOCOLS      => CURLPROTO_HTTPS,
			CURLOPT_CONNECTTIMEOUT => 5,
			CURLOPT_TIMEOUT        => 35,
		];
	}

	private function request( #[\SensitiveParameter] string $body, ?callable $tick, callable $consume ): void {
		if ( null !== $this->transport ) {
			( $this->transport )( $body, true, $consume, $tick );
			return;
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
				'anthropic-version: ' . self::VERSION,
				'x-api-key: ' . ( $this->key )(),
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
			throw new HU_Chat_Anthropic_Rejected( 'chat_anthropic_rejected', $status );
		}
		if ( 0 === $status && ! $sent ) {
			throw new HU_Chat_Anthropic_Unavailable( 'chat_anthropic_unavailable' ); // The request never left.
		}
		if ( CURLE_OPERATION_TIMEDOUT === $errno && ! $failed ) {
			throw new HU_Chat_Anthropic_Timeout( 'chat_anthropic_timeout' );
		}
		if ( $status >= 300 ) {
			throw new HU_Chat_Anthropic_Unavailable( 'chat_anthropic_unavailable', $status );
		}
		if ( false === $ok || $failed || 200 !== $status ) {
			throw new RuntimeException( 'chat_anthropic_transport' );
		}
	}
}

/** The one client for the configured provider; there is no fallback to the other one. */
function hu_chat_client(
	#[\SensitiveParameter]
	array $config
): HU_Chat_Client {
	return 'anthropic' === ( $config['provider'] ?? '' ) ? new HU_Chat_Anthropic_Client( $config ) : new HU_Chat_Bedrock_Client( $config );
}

/**
 * The current models always think, and thinking counts toward max_tokens. „Aus“
 * therefore becomes low effort with its own tokens; fixed Haiku budgets map to
 * the nearest effort.
 *
 * @return array{thinking: array<string, mixed>, output_config: array<string, string>, extra_tokens: int}
 */
function hu_chat_anthropic_thinking( string $value ): array {
	$value  = strtolower( trim( $value ) );
	$budget = hu_chat_thinking_settings( $value )['thinking']['budget_tokens'] ?? 0;
	if ( $budget ) {
		$value = $budget < 4096 ? 'medium' : 'high';
	}
	$effort = isset( HU_CHAT_ANTHROPIC_EFFORTS[ $value ] ) ? $value : 'low';
	return [ 'thinking' => [ 'type' => 'adaptive' ], 'output_config' => [ 'effort' => $effort ], 'extra_tokens' => HU_CHAT_ANTHROPIC_EFFORTS[ $effort ] ];
}

/** HU_ANTHROPIC_EFFORT before the shared switch; an unknown value is ignored. */
function hu_chat_anthropic_effort_fixed( array $config ): string {
	$effort = (string) ( $config['effort'] ?? '' );
	return isset( HU_CHAT_ANTHROPIC_EFFORTS[ $effort ] ) ? $effort : '';
}

/** Body fields every direct request shares. @return array<string, mixed> */
function hu_chat_anthropic_body_base( string $model, int $max_tokens, array $thinking ): array {
	return [
		'model'         => $model,
		'stream'        => true,
		'inference_geo' => HU_CHAT_ANTHROPIC_GEO,
		'max_tokens'    => $max_tokens,
		'thinking'      => $thinking['thinking'],
		'output_config' => $thinking['output_config'],
	];
}

/** Fixed category for log and admin page; never the exception text. */
function hu_chat_anthropic_record_failure( Throwable $error ): void {
	if ( $error instanceof HU_Chat_Anthropic_Rejected ) {
		$status = (int) $error->getCode();
		error_log( '[hu-chat] anthropic_rejected_' . $status );
		set_transient( HU_CHAT_ANTHROPIC_REJECTION, [ 'status' => $status, 'time' => time() ], 30 * DAY_IN_SECONDS );
		return;
	}
	$known = [
		'chat_anthropic_timeout' => 'anthropic_timeout',
		'chat_anthropic_refused' => 'anthropic_refused',
		'chat_partial_stream'    => 'anthropic_partial_stream',
	];
	error_log( '[hu-chat] ' . ( $known[ $error->getMessage() ] ?? 'anthropic_transport_failed' ) );
}

function hu_chat_anthropic_record_success(): void {
	if ( false !== get_transient( HU_CHAT_ANTHROPIC_REJECTION ) ) {
		delete_transient( HU_CHAT_ANTHROPIC_REJECTION );
	}
}

function hu_chat_anthropic_rejection_text( int $status ): string {
	$texts = [
		400 => 'Anfrage abgelehnt oder eigenes Ausgabenlimit erreicht',
		401 => 'API-Key ungültig oder ohne Berechtigung',
		402 => 'Guthaben oder Zahlung prüfen',
		403 => 'API-Key ungültig oder ohne Berechtigung',
		404 => 'Modell nicht gefunden, HU_ANTHROPIC_MODEL_ID prüfen',
		429 => 'Limit bei Anthropic erreicht',
	];
	return ( $texts[ $status ] ?? 'Anfrage abgelehnt' ) . ' (HTTP ' . $status . ')';
}
