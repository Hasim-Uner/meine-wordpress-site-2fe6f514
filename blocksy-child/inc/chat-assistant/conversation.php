<?php
/**
 * Conversation route: POST /nexus/v1/chat/messages.
 *
 * Stateless. The browser keeps the history and sends it with every message;
 * the server stores no conversation text, neither on success nor on error.
 * Only plain user/assistant text turns are accepted; tool calls are never
 * replayed from the client.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const HU_CHAT_MAX_TOKENS          = 450;
const HU_CHAT_MAX_USER_MESSAGES   = 20;
const HU_CHAT_MAX_USER_CHARS      = 2000;
const HU_CHAT_MAX_ASSISTANT_CHARS = 6000;
const HU_CHAT_HOURLY_LIMIT        = 30;
/**
 * Raw request cap. The longest valid history is 20 × 2000 + 22 × 6000 characters;
 * at six bytes each (fully escaped JSON) plus keys it stays just below 1 MiB.
 */
const HU_CHAT_MAX_BODY_BYTES      = 1048576;
const HU_CHAT_TOOL_NAME           = 'anfrage_uebergeben';
const HU_CHAT_ROUTES              = [ 'projekt', 'whitelabel', 'energie', 'sonstiges' ];

/** Visitor-facing failure text; names only the canonical contact address. */
function hu_chat_unavailable_text(): string {
	return 'Der Assistent ist gerade nicht erreichbar. Schreiben Sie bitte an ' . hu_get_contact_email() . '.';
}

/** @return array<string, mixed> */
function hu_chat_tool_definition(): array {
	return [
		'name'         => HU_CHAT_TOOL_NAME,
		'description'  => 'Bereitet eine Anfrage an Haşim Üner vor. Nur aufrufen, wenn der Besucher ausdrücklich eine schriftliche Antwort oder ein Angebot möchte und Name sowie E-Mail genannt hat. Der Besucher prüft und sendet danach selbst.',
		'input_schema' => [
			'type'       => 'object',
			'properties' => [
				'name'              => [ 'type' => 'string' ],
				'email'             => [ 'type' => 'string' ],
				'firma'             => [ 'type' => 'string' ],
				'weg'               => [ 'type' => 'string', 'enum' => HU_CHAT_ROUTES ],
				'zusammenfassung'   => [ 'type' => 'string', 'description' => 'Lage, Ziel, Engpass, Budget- und Zeitrahmen in drei bis sechs Sätzen, nur was der Besucher gesagt hat.' ],
				'naechster_schritt' => [ 'type' => 'string' ],
			],
			'required'   => [ 'name', 'email', 'weg', 'zusammenfassung' ],
		],
	];
}

/** Bound a free-text field to plain text of a maximum length. */
function hu_chat_limit_text( $value, int $max, bool $multiline = false ): string {
	if ( ! is_string( $value ) ) {
		return '';
	}
	$value = $multiline ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
	return mb_substr( trim( $value ), 0, $max, 'UTF-8' );
}

/**
 * Validate the browser history and turn it into Anthropic messages.
 * Leading assistant turns (the fixed greeting) are dropped; the last card note
 * in square brackets among them moves in front of the first question, consecutive turns
 * of one role are merged, and the last turn must come from the visitor.
 *
 * @return array<int, array{role: string, content: string}>|null
 */
function hu_chat_normalize_messages( $raw ): ?array {
	if ( ! is_array( $raw ) || ! array_is_list( $raw ) || count( $raw ) > 2 * HU_CHAT_MAX_USER_MESSAGES + 2 ) {
		return null;
	}
	$messages = [];
	$users    = 0;
	$notes    = '';
	foreach ( $raw as $item ) {
		if ( ! is_array( $item ) || ! is_string( $item['role'] ?? null ) || ! is_string( $item['text'] ?? null ) ) {
			return null;
		}
		$role = $item['role'];
		if ( ! in_array( $role, [ 'user', 'assistant' ], true ) ) {
			return null;
		}
		$limit = 'user' === $role ? HU_CHAT_MAX_USER_CHARS : HU_CHAT_MAX_ASSISTANT_CHARS;
		if ( mb_strlen( $item['text'], 'UTF-8' ) > $limit ) {
			return null;
		}
		// Control characters other than line breaks and tabs never reach the model.
		$text = trim( (string) preg_replace( '/[^\P{C}\n\t]/u', '', $item['text'] ) );
		if ( '' === $text ) {
			continue;
		}
		if ( 'user' === $role ) {
			$users++;
		}
		if ( ! $messages && 'assistant' === $role ) {
			// Card notes such as a booking made before the first question.
			if ( preg_match( '/\A\[[^\]\n]{1,300}\]\z/u', $text ) ) {
				$notes = $text . "\n\n";
			}
			continue;
		}
		if ( ! $messages ) {
			$text = $notes . $text;
		}
		$last = count( $messages ) - 1;
		if ( $last >= 0 && $messages[ $last ]['role'] === $role ) {
			$messages[ $last ]['content'] .= "\n\n" . $text;
			continue;
		}
		$messages[] = [ 'role' => $role, 'content' => $text ];
	}
	if ( ! $messages || $users > HU_CHAT_MAX_USER_MESSAGES || 'user' !== $messages[ count( $messages ) - 1 ]['role'] ) {
		return null;
	}
	return $messages;
}

/** Current page path as a hint for the model; anything odd becomes '/'. */
function hu_chat_normalize_page( $raw ): string {
	if ( ! is_string( $raw ) || strlen( $raw ) > 200 || ! preg_match( '#\A/[A-Za-z0-9/_\-.~%]*\z#', $raw ) ) {
		return '/';
	}
	return $raw;
}

/**
 * Denkmodus aus `HU_CHAT_THINKING` (wp-config):
 * - leer oder `off`: kein Nachdenken vor der Antwort (Standard)
 * - Zahl ab 1024: festes Denkbudget in Tokens (Claude 4.5 und älter, z. B. Haiku 4.5)
 * - `low`, `medium`, `high`, `max`: adaptives Denken mit Effort (neuere Modelle)
 * Das Budget kommt zu den Antworttokens hinzu; die Kostenreservierung deckt beides.
 *
 * @return array{thinking?: array<string, mixed>, output_config?: array<string, string>, extra_tokens: int}
 */
function hu_chat_thinking_settings( string $value ): array {
	$value = strtolower( trim( $value ) );
	if ( preg_match( '/\A\d{4,5}\z/', $value ) && (int) $value >= 1024 ) {
		$budget = min( (int) $value, 16000 );
		return [ 'thinking' => [ 'type' => 'enabled', 'budget_tokens' => $budget ], 'extra_tokens' => $budget ];
	}
	if ( in_array( $value, [ 'low', 'medium', 'high', 'max' ], true ) ) {
		$extra = [ 'low' => 2048, 'medium' => 4096, 'high' => 8192, 'max' => 16000 ][ $value ];
		return [ 'thinking' => [ 'type' => 'adaptive' ], 'output_config' => [ 'effort' => $value ], 'extra_tokens' => $extra ];
	}
	return [ 'extra_tokens' => 0 ];
}

const HU_CHAT_THINKING_OPTION = 'hu_chat_thinking_level';

/** Stufen des Admin-Schalters. Direkt bei Anthropic lässt sich das Denken nicht abschalten. @return array<string, string> */
function hu_chat_thinking_levels( string $provider = 'bedrock' ): array {
	return [
		'off'        => 'anthropic' === $provider ? 'Kurz – so wenig nachdenken wie möglich, schnellste Antwort' : 'Aus – schnellste Antwort',
		'normal'     => 'Normal – kurz nachdenken (empfohlen)',
		'gruendlich' => 'Gründlich – länger nachdenken, langsamer und teurer',
	];
}

/**
 * Modelle bis Claude 4.5 kennen nur ein festes Denkbudget, neuere nur
 * adaptives Denken mit Effort.
 */
function hu_chat_model_uses_budget( string $model ): bool {
	return (bool) preg_match( '/claude-(?:3|(?:haiku|sonnet|opus)-4-[0-5](?![0-9]))/', $model );
}

/** Admin-Stufe in den technischen Wert für das jeweilige Modell übersetzen. */
function hu_chat_thinking_from_level( string $level, string $model ): string {
	$map = hu_chat_model_uses_budget( $model )
		? [ 'normal' => '2048', 'gruendlich' => '4096' ]
		: [ 'normal' => 'medium', 'gruendlich' => 'high' ];
	return $map[ $level ] ?? '';
}

/** wp-config (`HU_CHAT_THINKING`) vor dem Admin-Schalter; Standard „Normal“. */
function hu_chat_thinking_value(): string {
	$constant = function_exists( 'nexus_get_mail_runtime_value' ) ? (string) nexus_get_mail_runtime_value( [ 'HU_CHAT_THINKING' ] ) : '';
	if ( '' !== trim( $constant ) ) {
		return $constant;
	}
	$level = function_exists( 'get_option' ) ? (string) get_option( HU_CHAT_THINKING_OPTION, 'normal' ) : 'normal';
	$model = function_exists( 'hu_chat_config' ) ? (string) ( hu_chat_config()['model'] ?? '' ) : '';
	return hu_chat_thinking_from_level( $level, $model );
}

/** Antworttokens plus Denkbudget: die harte Obergrenze je Aufruf. */
function hu_chat_max_tokens( array $thinking ): int {
	return HU_CHAT_MAX_TOKENS + (int) $thinking['extra_tokens'];
}

/** Thinking settings of the configured model; the lead model has its own. */
function hu_chat_base_thinking( array $config ): array {
	if ( 'anthropic' !== ( $config['provider'] ?? 'bedrock' ) ) {
		return hu_chat_thinking_settings( hu_chat_thinking_value() );
	}
	$fixed = hu_chat_anthropic_effort_fixed( $config );
	return hu_chat_anthropic_thinking( '' !== $fixed ? $fixed : hu_chat_thinking_value() );
}

/** Anthropic Messages body with the cached system prompt and both tools. `$config` selects the request shape. */
function hu_chat_conversation_body( array $messages, string $page, string $system, ?array $thinking = null, array $config = [] ): string {
	$thinking = $thinking ?? hu_chat_base_thinking( $config );
	$body     = [
		'anthropic_version' => 'bedrock-2023-05-31',
		'max_tokens'        => hu_chat_max_tokens( $thinking ),
		'system'            => [
			[ 'type' => 'text', 'text' => $system, 'cache_control' => [ 'type' => 'ephemeral' ] ],
			[ 'type' => 'text', 'text' => hu_chat_visitor_context( $page ) ],
		],
		'tools'             => [ hu_chat_tool_definition(), hu_chat_booking_tool_definition() ],
		'messages'          => $messages,
	];
	if ( 'anthropic' === ( $config['provider'] ?? 'bedrock' ) ) {
		unset( $body['anthropic_version'] ); // A request header on the direct API.
		$body = hu_chat_anthropic_body_base( $config['model'], $body['max_tokens'], $thinking ) + $body;
	}
	foreach ( [ 'thinking', 'output_config' ] as $key ) {
		if ( isset( $thinking[ $key ] ) ) {
			$body[ $key ] = $thinking[ $key ];
		}
	}
	return wp_json_encode( $body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
}

/**
 * Sanitize a tool call before it reaches the browser. Only handover and
 * booking card exist; anything else is dropped.
 *
 * @return array<string, mixed>|null
 */
function hu_chat_sanitize_tool_event( array $data ): ?array {
	if ( HU_CHAT_BOOKING_TOOL === ( $data['name'] ?? '' ) && is_array( $data['input'] ?? null ) ) {
		return [ 'name' => HU_CHAT_BOOKING_TOOL, 'input' => hu_chat_sanitize_booking_input( $data['input'] ) ];
	}
	if ( HU_CHAT_TOOL_NAME !== ( $data['name'] ?? '' ) || ! is_array( $data['input'] ?? null ) ) {
		return null;
	}
	$input = $data['input'];
	$email = sanitize_email( is_string( $input['email'] ?? null ) ? $input['email'] : '' );
	$route = is_string( $input['weg'] ?? null ) && in_array( $input['weg'], HU_CHAT_ROUTES, true ) ? $input['weg'] : 'sonstiges';
	return [
		'name'  => HU_CHAT_TOOL_NAME,
		'input' => [
			'name'              => hu_chat_limit_text( $input['name'] ?? '', 120 ),
			'email'             => is_email( $email ) ? $email : '',
			'firma'             => hu_chat_limit_text( $input['firma'] ?? '', 160 ),
			'weg'               => $route,
			'zusammenfassung'   => hu_chat_limit_text( $input['zusammenfassung'] ?? '', 1500, true ),
			'naechster_schritt' => hu_chat_limit_text( $input['naechster_schritt'] ?? '', 300 ),
		],
	];
}

/** Browser requests must come from this site (Origin, else Referer). */
function hu_chat_same_origin( WP_REST_Request $request ): bool {
	$home = strtolower( (string) wp_parse_url( home_url( '/' ), PHP_URL_HOST ) );
	foreach ( [ 'origin', 'referer' ] as $header ) {
		$value = (string) $request->get_header( $header );
		if ( '' !== $value ) {
			return strtolower( (string) wp_parse_url( $value, PHP_URL_HOST ) ) === $home;
		}
	}
	return false;
}

/** Salted hourly IP counter; returns false once the limit is reached. */
function hu_chat_rate_allow( string $scope, int $limit ): bool {
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? (string) $_SERVER['REMOTE_ADDR'] : '';
	$key   = 'hu_chat_' . $scope . '_rl_' . substr( hash_hmac( 'sha256', $ip . gmdate( 'YmdH' ), wp_salt( 'nonce' ) ), 0, 32 );
	$count = (int) get_transient( $key );
	if ( $count >= $limit ) {
		return false;
	}
	set_transient( $key, $count + 1, HOUR_IN_SECONDS );
	return true;
}

/** @return true|WP_Error */
function hu_chat_conversation_permission( WP_REST_Request $request ) {
	if ( ! hu_chat_visitor_allowed() ) {
		return new WP_Error( 'chat_unavailable', 'Der Assistent ist nicht verfügbar.', [ 'status' => 403 ] );
	}
	if ( ! hu_chat_same_origin( $request ) ) {
		return new WP_Error( 'chat_origin', 'Der Assistent ist nur auf dieser Website verfügbar.', [ 'status' => 403 ] );
	}
	return true;
}

/**
 * Checks in contract order: mode/config, budget, rate limit, payload. The
 * stream itself is written by hu_chat_conversation_serve().
 *
 * @return WP_REST_Response|WP_Error
 */
function hu_chat_conversation_prepare( WP_REST_Request $request ) {
	$permission = hu_chat_conversation_permission( $request );
	if ( is_wp_error( $permission ) ) {
		return $permission;
	}
	$raw      = (string) $request->get_body();
	$data     = strlen( $raw ) <= HU_CHAT_MAX_BODY_BYTES ? json_decode( $raw, true, 8 ) : null;
	$messages = is_array( $data ) ? hu_chat_normalize_messages( $data['messages'] ?? null ) : null;
	if ( null === $messages ) {
		return new WP_Error( 'chat_payload', 'Die Nachricht ist zu lang oder ungültig. Bitte kürzer formulieren oder ein neues Gespräch beginnen.', [ 'status' => 400 ] );
	}
	try {
		$system = hu_chat_system_prompt();
	} catch ( Throwable $error ) {
		error_log( '[hu-chat] prompt_unavailable' );
		return new WP_Error( 'chat_unavailable', hu_chat_unavailable_text(), [ 'status' => 503 ] );
	}
	$config      = hu_chat_config();
	$thinking    = hu_chat_base_thinking( $config );
	$body        = hu_chat_conversation_body( $messages, hu_chat_normalize_page( $data['page'] ?? '/' ), $system, $thinking, $config );
	$lead        = hu_chat_lead_job( $config, $messages, hu_chat_normalize_page( $data['page'] ?? '/' ), $system );
	$reservation = hu_chat_budget_reserve( $config, strlen( $body ), hu_chat_max_tokens( $thinking ), $lead );
	if ( false === $reservation && null !== $lead ) {
		$lead        = null;
		$reservation = hu_chat_budget_reserve( $config, strlen( $body ), hu_chat_max_tokens( $thinking ) );
	}
	if ( false === $reservation ) {
		return new WP_Error( 'chat_budget', 'Der Assistent macht für diesen Monat Pause. Schreiben Sie bitte direkt an ' . hu_get_contact_email() . '.', [ 'status' => 429 ] );
	}
	if ( ! hu_chat_rate_allow( 'msg', HU_CHAT_HOURLY_LIMIT ) ) {
		hu_chat_spike_settle( $reservation, [], $config['prices'] );
		return new WP_Error( 'chat_rate_limited', 'Das waren viele Nachrichten in kurzer Zeit. Bitte in einer Stunde weiterschreiben oder direkt an ' . hu_get_contact_email() . '.', [ 'status' => 429 ] );
	}
	if ( 1 === count( $messages ) ) {
		hu_chat_count_started();
	}
	// Body and reservation stay server-side; the REST object carries a marker only.
	$GLOBALS['hu_chat_conversation'] = [ 'body' => $body, 'reservation' => $reservation, 'lead' => $lead ];
	return new WP_REST_Response( [ 'hu_chat_conversation' => true ], 200 );
}

/**
 * Request for the lead model, or null when only the base model answers.
 *
 * @return array{config: array<string, mixed>, body: string, bytes: int, max_tokens: int}|null
 */
function hu_chat_lead_job( array $config, array $messages, string $page, string $system ): ?array {
	$lead = hu_chat_lead_config( $config );
	if ( null === $lead ) {
		return null;
	}
	$thinking = hu_chat_thinking_settings( HU_CHAT_LEAD_MODEL['effort'] );
	$body     = hu_chat_conversation_body( $messages, $page, $system, $thinking );
	return [ 'config' => $lead, 'body' => $body, 'bytes' => strlen( $body ), 'max_tokens' => hu_chat_max_tokens( $thinking ) ];
}

/**
 * Lead model first, base model only while the visitor has not seen any text.
 *
 * @return string `haupt` or `basis`.
 */
function hu_chat_conversation_run( ?HU_Chat_Bedrock_Client $lead, string $lead_body, HU_Chat_Client $base, string $body, callable $emit, ?callable $tick = null ): string {
	if ( null !== $lead ) {
		try {
			$lead->invoke_stream( $lead_body, $emit, $tick );
			return 'haupt';
		} catch ( HU_Chat_Bedrock_Rejected $error ) {
			// Missing access or an unknown profile will not heal within the next message.
			error_log( '[hu-chat] lead_model_rejected_' . (int) $error->getCode() );
			set_transient( HU_CHAT_LEAD_PAUSE, (int) $error->getCode(), 429 === $error->getCode() ? MINUTE_IN_SECONDS : 15 * MINUTE_IN_SECONDS );
		} catch ( RuntimeException $error ) {
			if ( 'chat_partial_stream' === $error->getMessage() ) {
				throw $error;
			}
			error_log( '[hu-chat] lead_model_failed' );
		}
	}
	$base->invoke( $body, $emit, $tick );
	return 'basis';
}

/** Token counts of the answered attempt, for checks from outside; no content. */
function hu_chat_usage_summary( array $attempts ): array {
	$usage = end( $attempts );
	$usage = is_array( $usage ) ? $usage : [];
	return [
		'ein'           => (int) ( $usage['input_tokens'] ?? 0 ),
		'aus'           => (int) ( $usage['output_tokens'] ?? 0 ),
		'cache_neu'     => (int) ( $usage['cache_creation_input_tokens'] ?? 0 ),
		'cache_gelesen' => (int) ( $usage['cache_read_input_tokens'] ?? 0 ),
	];
}

/** Constant error category only; never the exception text or any message. */
function hu_chat_conversation_log_failure( ?Throwable $error = null, string $provider = 'bedrock' ): void {
	if ( 'anthropic' === $provider && null !== $error ) {
		hu_chat_anthropic_record_failure( $error );
	} else {
		error_log( '[hu-chat] conversation_transport_failed' );
	}
	if ( function_exists( 'nexus_api_telemetry_append_log' ) ) {
		nexus_api_telemetry_append_log( [
			'timestamp'    => current_time( 'timestamp' ),
			'route'        => '/nexus/v1/chat/messages',
			'error_code'   => $provider . '_transport_failed',
			'http_status'  => 502,
			'payload_keys' => [],
		] );
	}
}

/**
 * Event filter between model and browser: probes stay internal, tool calls
 * are sanitized, text passes through.
 */
function hu_chat_conversation_emitter( HU_Chat_SSE_Writer $writer ): callable {
	return static function ( string $event, array $data ) use ( $writer ): void {
		if ( 'probe' === $event ) {
			return;
		}
		if ( 'tool' === $event ) {
			$data = hu_chat_sanitize_tool_event( $data );
			if ( null === $data ) {
				return;
			}
		}
		$writer->emit( $event, $data );
	};
}

/** One answer into the open stream: done or error event, failure category, settlement. */
function hu_chat_conversation_answer( array $job, array $config, HU_Chat_Client $client, ?HU_Chat_Bedrock_Client $lead, HU_Chat_SSE_Writer $writer ): void {
	$emit = hu_chat_conversation_emitter( $writer );
	try {
		$model = hu_chat_conversation_run( $lead, $job['lead']['body'] ?? '', $client, $job['body'], $emit, [ $writer, 'tick' ] );
		$used  = 'haupt' === $model ? $lead->attempts : $client->attempts;
		if ( 'anthropic' === $config['provider'] ) {
			hu_chat_anthropic_record_success();
		}
		$writer->emit( 'done', [ 'anbieter' => $config['provider'], 'modell' => $model, 'ablehnung' => (int) get_transient( HU_CHAT_LEAD_PAUSE ), 'tokens' => hu_chat_usage_summary( $used ) ] );
	} catch ( Throwable $error ) {
		hu_chat_conversation_log_failure( $error, $config['provider'] );
		$writer->emit( 'error', [ 'text' => hu_chat_unavailable_text() ] );
	} finally {
		$writer->finish();
		hu_chat_spike_settle( $job['reservation'], $client->attempts, $config['prices'], $lead ? $lead->attempts : [], $lead ? HU_CHAT_LEAD_MODEL['prices'] : [] );
	}
}

/** @return bool */
function hu_chat_conversation_serve( $served, $response, $request, $server ) {
	if ( '/nexus/v1/chat/messages' !== rtrim( $request->get_route(), '/' ) || ! isset( $GLOBALS['hu_chat_conversation'] ) || 200 !== $response->get_status() ) {
		return $served;
	}
	$job = $GLOBALS['hu_chat_conversation'];
	unset( $GLOBALS['hu_chat_conversation'] );
	$config = hu_chat_config();
	hu_chat_stream_begin();
	ignore_user_abort( true ); // Always settle the reservation after disconnect.
	hu_chat_conversation_answer( $job, $config, hu_chat_client( $config ), isset( $job['lead'] ) ? new HU_Chat_Bedrock_Client( $job['lead']['config'] ) : null, new HU_Chat_SSE_Writer( hu_chat_flush_pad() ) );
	return true;
}
add_filter( 'rest_pre_serve_request', 'hu_chat_conversation_serve', 10, 4 );

function hu_chat_register_conversation_route(): void {
	if ( ! hu_chat_assistant_enabled() ) {
		return;
	}
	register_rest_route( 'nexus/v1', '/chat/messages', [
		'methods'             => WP_REST_Server::CREATABLE,
		'callback'            => 'hu_chat_conversation_prepare',
		'permission_callback' => 'hu_chat_conversation_permission',
	] );
}
add_action( 'rest_api_init', 'hu_chat_register_conversation_route' );
