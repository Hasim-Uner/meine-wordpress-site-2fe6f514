<?php
/** Atomic monthly cost reservations; stores numbers only, never a conversation. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Micro-USD: USD per million tokens multiplied by token count. */
function hu_chat_usage_cost( array $usage, array $prices ): int {
	return (int) ceil(
		max( 0, (int) ( $usage['input_tokens'] ?? 0 ) ) * (float) $prices['input'] +
		max( 0, (int) ( $usage['output_tokens'] ?? 0 ) ) * (float) $prices['output'] +
		max( 0, (int) ( $usage['cache_creation_input_tokens'] ?? 0 ) ) * (float) $prices['cache_write'] +
		max( 0, (int) ( $usage['cache_read_input_tokens'] ?? 0 ) ) * (float) $prices['cache_read']
	);
}

/** Counter key for this month: `gefragt` or `angefragt`. */
function hu_chat_count_key( string $step ): string {
	return 'hu_chat_' . $step . '_' . gmdate( 'Ym' );
}

/** Adds one to a monthly total. A bare number: no visitor, page, time or content. */
function hu_chat_count( string $step ): void {
	global $wpdb;
	$key = hu_chat_count_key( $step );
	add_option( $key, '0', '', false );
	$wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->options} SET option_value = CAST(option_value AS UNSIGNED) + %d WHERE option_name = %s", 1, $key ) );
	wp_cache_delete( $key, 'options' );
}

/** Worst case of one attempt: every byte one token at the highest price, plus the output cap. */
function hu_chat_attempt_ceiling( array $prices, int $request_bytes, int $max_tokens ): int {
	return (int) ceil( ( $request_bytes + 1024 ) * max( array_map( 'floatval', $prices ) ) + $max_tokens * (float) $prices['output'] );
}

/** @return array<string, mixed>|false */
function hu_chat_spike_reserve( array $config ) {
	global $wpdb;
	$key   = 'hu_chat_cost_' . gmdate( 'Ym' );
	$cap   = (int) floor( (float) $config['budget'] * 1000000 );
	// Fixed short request: conservative byte-bound plus protocol overhead and the
	// probe's output cap. Two attempts cover the stream and the single
	// non-streaming fallback together.
	$one   = (int) ceil( 1024 * max( array_map( 'floatval', $config['prices'] ) ) + HU_CHAT_SPIKE_MAX_TOKENS * (float) $config['prices']['output'] );
	$total = 2 * $one;
	if ( $total > $cap ) {
		return false;
	}
	add_option( $key, '0', '', false );
	$changed = $wpdb->query( $wpdb->prepare(
		"UPDATE {$wpdb->options} SET option_value = CAST(option_value AS UNSIGNED) + %d WHERE option_name = %s AND CAST(option_value AS UNSIGNED) <= %d",
		$total, $key, $cap - $total
	) );
	if ( 1 !== $changed ) {
		return false;
	}
	wp_cache_delete( $key, 'options' );
	return [ 'key' => $key, 'amount' => $total, 'one' => $one ];
}

/**
 * Conversation reservation: every request byte is counted as at most one token
 * at the highest configured price, plus the output cap. Stream and fallback
 * are covered together; settlement refunds the difference. `$lead` adds the
 * single attempt of the lead model (keys: config, bytes, max_tokens).
 *
 * @return array<string, mixed>|false
 */
function hu_chat_budget_reserve( array $config, int $request_bytes, int $max_tokens, ?array $lead = null ) {
	global $wpdb;
	$key   = 'hu_chat_cost_' . gmdate( 'Ym' );
	$cap   = (int) floor( (float) $config['budget'] * 1000000 );
	$one   = hu_chat_attempt_ceiling( $config['prices'], $request_bytes, $max_tokens );
	$first = null === $lead ? 0 : hu_chat_attempt_ceiling( $lead['config']['prices'], $lead['bytes'], $lead['max_tokens'] );
	$total = 2 * $one + $first;
	if ( $total > $cap ) {
		return false;
	}
	add_option( $key, '0', '', false );
	$changed = $wpdb->query( $wpdb->prepare(
		"UPDATE {$wpdb->options} SET option_value = CAST(option_value AS UNSIGNED) + %d WHERE option_name = %s AND CAST(option_value AS UNSIGNED) <= %d",
		$total, $key, $cap - $total
	) );
	if ( 1 !== $changed ) {
		return false;
	}
	wp_cache_delete( $key, 'options' );
	return [ 'key' => $key, 'amount' => $total, 'one' => $one, 'lead' => $first ];
}

/**
 * Unknown or interrupted attempts retain their full reservation.
 *
 * @param array<int, array<string, int>|null> $attempts      Attempts of the base model.
 * @param array<int, array<string, int>|null> $lead_attempts Attempts of the lead model.
 */
function hu_chat_spike_settle( array $reservation, array $attempts, array $prices, array $lead_attempts = [], array $lead_prices = [] ): void {
	global $wpdb;
	$cost = 0;
	foreach ( $attempts as $usage ) {
		$cost += is_array( $usage ) ? hu_chat_usage_cost( $usage, $prices ) : $reservation['one'];
	}
	$lead_cost = 0;
	foreach ( $lead_attempts as $usage ) {
		$lead_cost += is_array( $usage ) ? hu_chat_usage_cost( $usage, $lead_prices ) : $reservation['lead'];
	}
	if ( $lead_cost ) {
		$day = hu_chat_lead_day_key();
		set_transient( $day, (int) get_transient( $day ) + $lead_cost, 2 * DAY_IN_SECONDS );
	}
	$cost    += $lead_cost;
	$attempts = array_merge( $attempts, $lead_attempts );
	$refund = max( 0, $reservation['amount'] - $cost );
	if ( $refund ) {
		$wpdb->query( $wpdb->prepare(
			"UPDATE {$wpdb->options} SET option_value = GREATEST(0, CAST(option_value AS SIGNED) - %d) WHERE option_name = %s",
			$refund, $reservation['key']
		) );
		wp_cache_delete( $reservation['key'], 'options' );
	}
	foreach ( [ 'input_tokens', 'output_tokens', 'cache_creation_input_tokens', 'cache_read_input_tokens' ] as $field ) {
		$count = 0;
		foreach ( $attempts as $usage ) {
			$count += max( 0, (int) ( $usage[ $field ] ?? 0 ) );
		}
		if ( $count ) {
			$key = $reservation['key'] . '_' . $field;
			add_option( $key, '0', '', false );
			$wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->options} SET option_value = CAST(option_value AS UNSIGNED) + %d WHERE option_name = %s", $count, $key ) );
			wp_cache_delete( $key, 'options' );
		}
	}
}
