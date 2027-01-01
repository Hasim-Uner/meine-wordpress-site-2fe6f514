<?php
/** cURL transport; no SDK, redirects, provider logs, or request-body diagnostics. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** What the conversation needs from a provider. */
abstract class HU_Chat_Client {
	/** Each started request has an accounting slot, null if billing is uncertain. @var array<int, array<string, int>|null> */
	public array $attempts = [];

	abstract public function invoke( #[\SensitiveParameter] string $body, callable $emit, ?callable $tick = null ): string;
}

final class HU_Chat_Anthropic_Stream {
	/** @var array<string, int> */
	public array $usage = [];
	public bool $complete = false;
	public bool $visible = false;
	public ?string $stop_reason = null;
	private bool $usage_complete = false;
	/** Tool-use blocks in progress, keyed by content index. @var array<int, array{name: string, json: string}> */
	private array $tools = [];

	/** @param array<string, mixed> $event */
	public function accept( array $event, callable $emit ): void {
		$type = $event['type'] ?? '';
		if ( 'error' === $type ) {
			throw new RuntimeException( 'chat_model_error' );
		}
		$index = (int) ( $event['index'] ?? -1 );
		if ( 'message_start' === $type ) {
			$this->usage = $event['message']['usage'] ?? [];
			$emit( 'probe', [ 'stage' => 'bedrock_start' ] );
		} elseif ( 'content_block_start' === $type && 'tool_use' === ( $event['content_block']['type'] ?? '' ) ) {
			$this->tools[ $index ] = [ 'name' => (string) ( $event['content_block']['name'] ?? '' ), 'json' => '' ];
		} elseif ( 'content_block_delta' === $type && 'input_json_delta' === ( $event['delta']['type'] ?? '' ) && isset( $this->tools[ $index ] ) ) {
			$this->tools[ $index ]['json'] .= (string) ( $event['delta']['partial_json'] ?? '' );
			if ( strlen( $this->tools[ $index ]['json'] ) > 16384 ) {
				throw new RuntimeException( 'chat_tool_input_size' );
			}
		} elseif ( 'content_block_stop' === $type && isset( $this->tools[ $index ] ) ) {
			$tool = $this->tools[ $index ];
			unset( $this->tools[ $index ] );
			$input = '' === $tool['json'] ? [] : json_decode( $tool['json'], true, 8 );
			if ( is_array( $input ) ) {
				$this->visible = true;
				$emit( 'tool', [ 'name' => $tool['name'], 'input' => $input ] );
			}
		} elseif ( 'message_delta' === $type ) {
			$this->usage          = array_merge( $this->usage, $event['usage'] ?? [] );
			$this->usage_complete = $this->usage_complete || isset( $event['usage']['output_tokens'] );
			if ( is_string( $event['delta']['stop_reason'] ?? null ) ) {
				$this->stop_reason = $event['delta']['stop_reason'];
			}
		} elseif ( 'content_block_delta' === $type && 'text_delta' === ( $event['delta']['type'] ?? '' ) ) {
			$text = $event['delta']['text'] ?? '';
			if ( is_string( $text ) && '' !== $text ) {
				$this->visible = true;
				$emit( 'text', [ 'text' => $text ] );
			}
		} elseif ( 'message_stop' === $type ) {
			$this->complete = $this->usage_complete && isset( $this->usage['input_tokens'] );
		}
	}
}

/** AWS answered with a 4xx status: nothing was generated, nothing is billed. */
final class HU_Chat_Bedrock_Rejected extends RuntimeException {}

final class HU_Chat_Bedrock_Client extends HU_Chat_Client {
	/** @var array<string, mixed> */
	private array $config;
	/** Internal transport seam for network-free tests; never read from runtime config. @var callable|null */
	private $transport;

	public function __construct( array $config, ?callable $transport = null ) {
		$this->config = $config;
		$this->transport = $transport;
	}

	/** Single streamed attempt without retry; the caller decides about the next model. */
	public function invoke_stream( #[\SensitiveParameter] string $body, callable $emit, ?callable $tick = null ): void {
		$stream           = new HU_Chat_Anthropic_Stream();
		$this->attempts[] = null;
		try {
			$this->stream( $body, $stream, $emit, $tick );
		} catch ( HU_Chat_Bedrock_Rejected $error ) {
			$this->attempts[0] = [];
			throw $error;
		} catch ( Throwable $error ) {
			if ( $stream->complete ) {
				$this->attempts[0] = $stream->usage;
			}
			throw new RuntimeException( $stream->visible ? 'chat_partial_stream' : 'chat_lead_unanswered' );
		}
		$this->attempts[0] = $stream->usage;
	}

	/**
	 * Return transport name; never retry after a visible partial response.
	 * $tick runs from cURL's progress callback so collected text leaves on time while Bedrock pauses.
	 */
	public function invoke( #[\SensitiveParameter] string $body, callable $emit, ?callable $tick = null ): string {
		$stream = new HU_Chat_Anthropic_Stream();
		$this->attempts[] = null;
		try {
			$this->stream( $body, $stream, $emit, $tick );
			$this->attempts[0] = $stream->usage;
			return 'stream';
		} catch ( Throwable $error ) {
			if ( $error instanceof HU_Chat_Bedrock_Rejected ) {
				$this->attempts[0] = [];
			}
			if ( $stream->visible ) {
				throw new RuntimeException( 'chat_partial_stream' );
			}
		}
		$emit( 'probe', [ 'stage' => 'fallback' ] );
		$this->attempts[] = null;
		$reply = $this->request( $body, false );
		$data  = json_decode( $reply, true, 32, JSON_THROW_ON_ERROR );
		if ( ! isset( $data['usage']['input_tokens'], $data['usage']['output_tokens'] ) || ! is_array( $data['content'] ?? null ) ) {
			throw new RuntimeException( 'chat_fallback_shape' );
		}
		$text  = '';
		$tools = [];
		foreach ( $data['content'] as $block ) {
			if ( 'text' === ( $block['type'] ?? '' ) && is_string( $block['text'] ?? null ) ) {
				$text .= $block['text'];
			} elseif ( 'tool_use' === ( $block['type'] ?? '' ) && is_array( $block['input'] ?? null ) ) {
				$tools[] = [ 'name' => (string) ( $block['name'] ?? '' ), 'input' => $block['input'] ];
			}
		}
		if ( '' === $text && ! $tools ) {
			throw new RuntimeException( 'chat_fallback_empty' );
		}
		$this->attempts[1] = $data['usage'];
		if ( '' !== $text ) {
			$emit( 'text', [ 'text' => $text ] );
		}
		foreach ( $tools as $tool ) {
			$emit( 'tool', $tool );
		}
		return 'fallback';
	}

	private function stream( #[\SensitiveParameter] string $body, HU_Chat_Anthropic_Stream $stream, callable $emit, ?callable $tick ): void {
		$decoder = new HU_Chat_Eventstream();
		$this->request( $body, true, $tick, static function ( string $chunk ) use ( $decoder, $stream, $emit ): void {
			foreach ( $decoder->push( $chunk ) as $frame ) {
				if ( 'event' !== ( $frame['headers'][':message-type'] ?? '' ) || 'chunk' !== ( $frame['headers'][':event-type'] ?? '' ) ) {
					throw new RuntimeException( 'chat_bedrock_event_error' );
				}
				$envelope = json_decode( $frame['payload'], true, 32, JSON_THROW_ON_ERROR );
				$bytes    = isset( $envelope['bytes'] ) && is_string( $envelope['bytes'] ) ? base64_decode( $envelope['bytes'], true ) : false;
				if ( false === $bytes ) {
					throw new RuntimeException( 'chat_bedrock_envelope' );
				}
				$event = json_decode( $bytes, true, 32, JSON_THROW_ON_ERROR );
				if ( ! is_array( $event ) ) {
					throw new RuntimeException( 'chat_bedrock_event' );
				}
				$stream->accept( $event, $emit );
			}
		} );
		$decoder->finish();
		if ( ! $stream->complete || ! $stream->visible ) {
			throw new RuntimeException( 'chat_incomplete_stream' );
		}
	}

	private function request( #[\SensitiveParameter] string $body, bool $stream, ?callable $tick = null, ?callable $consume = null ): string {
		if ( null !== $this->transport ) {
			return ( $this->transport )( $body, $stream, $consume, $tick );
		}
		$url = 'https://bedrock-runtime.eu-central-1.amazonaws.com/model/' . rawurlencode( $this->config['model'] ) . ( $stream ? '/invoke-with-response-stream' : '/invoke' );
		$headers = HU_Chat_SigV4::sign( 'POST', $url, $body, [
			'content-type' => 'application/json',
			'accept' => $stream ? 'application/vnd.amazon.eventstream' : 'application/json',
			'x-amzn-bedrock-accept' => 'application/json',
		], $this->config['access_key'], $this->config['secret_key'], 'eu-central-1', 'bedrock', gmdate( 'Ymd\THis\Z' ) );
		$header_lines = [];
		foreach ( $headers as $name => $value ) {
			$header_lines[] = $name . ': ' . $value;
		}
		$handle = curl_init( $url );
		if ( false === $handle ) {
			throw new RuntimeException( 'chat_curl_init' );
		}
		$status       = 0;
		$content_type = '';
		$response     = '';
		$received     = 0;
		$failed       = false;
		curl_setopt_array( $handle, [
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => $body,
			CURLOPT_HTTPHEADER => $header_lines,
			CURLOPT_FOLLOWLOCATION => false,
			CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
			CURLOPT_CONNECTTIMEOUT => 5,
			CURLOPT_TIMEOUT => 35,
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
					$status = (int) $match[1];
					$content_type = '';
				} elseif ( 0 === stripos( $line, 'content-type:' ) ) {
					$content_type = strtolower( trim( substr( $line, 13 ) ) );
				}
				return strlen( $line );
			},
			CURLOPT_WRITEFUNCTION => static function ( $curl, string $chunk ) use ( $stream, $consume, &$status, &$content_type, &$response, &$received, &$failed ): int {
				$received += strlen( $chunk );
				if ( $received > 2 * 1024 * 1024 ) {
					$failed = true;
					return 0;
				}
				if ( 200 !== $status ) {
					return strlen( $chunk ); // Discard AWS error bodies, including echoed inputs.
				}
				try {
					if ( $stream ) {
						if ( 0 !== strpos( $content_type, 'application/vnd.amazon.eventstream' ) || null === $consume ) {
							throw new RuntimeException( 'chat_stream_content_type' );
						}
						$consume( $chunk );
					} else {
						$response .= $chunk;
					}
				} catch ( Throwable $error ) {
					$failed = true;
					return 0;
				}
				return strlen( $chunk );
			},
		] );
		$ok = curl_exec( $handle );
		curl_close( $handle );
		if ( false !== $ok && ! $failed && $status >= 400 && $status < 500 ) {
			throw new HU_Chat_Bedrock_Rejected( 'chat_bedrock_rejected', $status );
		}
		if ( false === $ok || $failed || 200 !== $status ) {
			throw new RuntimeException( 'chat_bedrock_transport' );
		}
		return $response;
	}
}
