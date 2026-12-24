<?php
/**
 * IndexNow integration.
 *
 * Serves the verification key and queues automatic notifications when public content changes.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return a valid stored IndexNow key without creating one.
 *
 * @return string
 */
function nexus_indexnow_get_key() {
	$key = trim( (string) get_option( 'nexus_seo_cockpit_indexnow_key', '' ) );

	return preg_match( '/^[A-Za-z0-9-]{8,128}$/', $key ) ? $key : '';
}

/**
 * Create the runtime IndexNow key when needed.
 *
 * The key is stored only in WordPress. No credential is committed to Git.
 *
 * @return string
 */
function nexus_indexnow_ensure_key() {
	$key = nexus_indexnow_get_key();
	if ( '' !== $key ) {
		return $key;
	}

	$key = wp_generate_password( 32, false, false );
	update_option( 'nexus_seo_cockpit_indexnow_key', $key, false );

	return $key;
}

/**
 * Return the canonical site host used in IndexNow payloads.
 *
 * @return string
 */
function nexus_indexnow_get_site_host() {
	$host = wp_parse_url( home_url( '/' ), PHP_URL_HOST );

	return strtolower( trim( (string) $host ) );
}

/**
 * Return the public key-file URL.
 *
 * @return string
 */
function nexus_indexnow_get_key_location() {
	$key = nexus_indexnow_get_key();
	if ( '' === $key ) {
		return '';
	}

	return home_url( '/' . rawurlencode( $key ) . '.txt' );
}

/**
 * Register the root-level IndexNow key route.
 *
 * @return void
 */
function nexus_indexnow_register_key_route() {
	add_rewrite_rule( '^([A-Za-z0-9-]{8,128})\.txt$', 'index.php?nexus_indexnow_key=$matches[1]', 'top' );
}
add_action( 'init', 'nexus_indexnow_register_key_route', 1 );

/**
 * Add the key route query variable.
 *
 * @param array<int, string> $vars Existing public query vars.
 * @return array<int, string>
 */
function nexus_indexnow_register_query_var( $vars ) {
	$vars[] = 'nexus_indexnow_key';
	return $vars;
}
add_filter( 'query_vars', 'nexus_indexnow_register_query_var' );

/**
 * Serve the runtime key as a UTF-8 text file from the site root.
 *
 * @return void
 */
function nexus_indexnow_maybe_serve_key_file() {
	$requested = trim( (string) get_query_var( 'nexus_indexnow_key', '' ) );
	if ( '' === $requested ) {
		return;
	}

	$key = nexus_indexnow_get_key();
	if ( '' === $key || ! hash_equals( $key, $requested ) ) {
		return;
	}

	status_header( 200 );
	nocache_headers();
	header( 'Content-Type: text/plain; charset=utf-8' );
	echo esc_html( $key );
	exit;
}
add_action( 'template_redirect', 'nexus_indexnow_maybe_serve_key_file', 0 );

/**
 * Flush rewrite rules once when the IndexNow route is introduced.
 *
 * @return void
 */
function nexus_indexnow_maybe_flush_rewrite_rules() {
	if ( '1' === (string) get_option( 'nexus_seo_cockpit_indexnow_rewrite_version', '' ) ) {
		return;
	}

	nexus_indexnow_register_key_route();
	flush_rewrite_rules( false );
	update_option( 'nexus_seo_cockpit_indexnow_rewrite_version', '1', false );
}
add_action( 'admin_init', 'nexus_indexnow_maybe_flush_rewrite_rules', 5 );

/**
 * Determine whether a URL belongs to the configured IndexNow host.
 *
 * @param string $url Candidate URL.
 * @return bool
 */
function nexus_indexnow_url_belongs_to_site( $url ) {
	$url    = esc_url_raw( trim( (string) $url ) );
	$host   = strtolower( trim( (string) wp_parse_url( $url, PHP_URL_HOST ) ) );
	$scheme = strtolower( trim( (string) wp_parse_url( $url, PHP_URL_SCHEME ) ) );

	return '' !== $url
		&& in_array( $scheme, [ 'http', 'https' ], true )
		&& '' !== $host
		&& $host === nexus_indexnow_get_site_host();
}

/**
 * Return the bounded IndexNow submission history.
 *
 * @return array<int, array<string, mixed>>
 */
function nexus_indexnow_get_history() {
	$history = get_option( 'nexus_seo_cockpit_indexnow_history', [] );
	return is_array( $history ) ? array_values( $history ) : [];
}

/**
 * Persist one IndexNow submission result.
 *
 * @param string $url    Submitted URL.
 * @param string $source Submission source.
 * @param int    $code   HTTP response code, or 0 on transport failure.
 * @param string $status Result status.
 * @param string $message Compact result message.
 * @return void
 */
function nexus_indexnow_store_history_row( $url, $source, $code, $status, $message ) {
	$history = nexus_indexnow_get_history();
	array_unshift(
		$history,
		[
			'url'       => esc_url_raw( $url ),
			'source'    => sanitize_key( $source ),
			'code'      => absint( $code ),
			'status'    => sanitize_key( $status ),
			'message'   => sanitize_text_field( $message ),
			'timestamp' => time(),
		]
	);

	update_option( 'nexus_seo_cockpit_indexnow_history', array_slice( $history, 0, 50 ), false );
}

/**
 * Return a compact human-readable response message.
 *
 * @param int $code HTTP response code.
 * @return string
 */
function nexus_indexnow_get_response_message( $code ) {
	$messages = [
		200 => 'URL erfolgreich an IndexNow gemeldet.',
		202 => 'URL empfangen; Key-Verifikation läuft noch.',
		400 => 'Ungültiger IndexNow-Request.',
		403 => 'IndexNow-Key konnte nicht verifiziert werden.',
		422 => 'URL, Host oder Key-Schema passt nicht.',
		429 => 'IndexNow drosselt die Meldungen vorübergehend.',
	];

	return $messages[ absint( $code ) ] ?? 'Unerwartete Antwort von IndexNow.';
}

/**
 * Submit one or more site URLs to the shared IndexNow endpoint.
 *
 * @param array<int, string>|string $urls   URLs to submit.
 * @param string                    $source Submission source.
 * @return array<string, mixed>|WP_Error
 */
function nexus_indexnow_submit_urls( $urls, $source = 'manual' ) {
	$urls       = is_array( $urls ) ? $urls : [ $urls ];
	$clean_urls = [];

	foreach ( $urls as $url ) {
		$url = esc_url_raw( trim( (string) $url ) );
		if ( nexus_indexnow_url_belongs_to_site( $url ) ) {
			$clean_urls[] = $url;
		}
	}

	$clean_urls = array_values( array_unique( $clean_urls ) );
	if ( empty( $clean_urls ) ) {
		return new WP_Error( 'indexnow_invalid_url', 'Die URL muss zu dieser Website gehören.' );
	}

	$key          = nexus_indexnow_ensure_key();
	$key_location = nexus_indexnow_get_key_location();
	$host         = nexus_indexnow_get_site_host();

	if ( '' === $host || '' === $key_location ) {
		return new WP_Error( 'indexnow_setup_incomplete', 'IndexNow-Key oder Website-Host ist nicht verfügbar.' );
	}

	$body = wp_json_encode(
		[
			'host'        => $host,
			'key'         => $key,
			'keyLocation' => $key_location,
			'urlList'     => $clean_urls,
		]
	);

	if ( false === $body ) {
		return new WP_Error( 'indexnow_json_failed', 'IndexNow-Request konnte nicht aufgebaut werden.' );
	}

	$response = wp_remote_post(
		'https://api.indexnow.org/indexnow',
		[
			'timeout'     => 15,
			'redirection' => 2,
			'headers'     => [
				'Accept'       => 'application/json',
				'Content-Type' => 'application/json; charset=utf-8',
			],
			'body'        => $body,
			'data_format' => 'body',
		]
	);

	if ( is_wp_error( $response ) ) {
		$message = $response->get_error_message();
		foreach ( $clean_urls as $url ) {
			nexus_indexnow_store_history_row( $url, $source, 0, 'error', $message );
		}
		update_option(
			'nexus_seo_cockpit_indexnow_last_result',
			[
				'code'      => 0,
				'success'   => false,
				'message'   => sanitize_text_field( $message ),
				'timestamp' => time(),
			],
			false
		);
		return $response;
	}

	$code    = absint( wp_remote_retrieve_response_code( $response ) );
	$success = in_array( $code, [ 200, 202 ], true );
	$message = nexus_indexnow_get_response_message( $code );

	foreach ( $clean_urls as $url ) {
		nexus_indexnow_store_history_row( $url, $source, $code, $success ? 'success' : 'error', $message );
	}

	$result = [
		'code'      => $code,
		'success'   => $success,
		'message'   => $message,
		'timestamp' => time(),
		'count'     => count( $clean_urls ),
	];
	update_option( 'nexus_seo_cockpit_indexnow_last_result', $result, false );

	if ( ! $success ) {
		return new WP_Error( 'indexnow_http_' . $code, $message, $result );
	}

	return $result;
}

/**
 * Determine whether automatic IndexNow notifications are enabled.
 *
 * Defaults to enabled for this dedicated custom SEO stack.
 *
 * @return bool
 */
function nexus_indexnow_auto_enabled() {
	return '1' === (string) get_option( 'nexus_seo_cockpit_indexnow_auto', '1' );
}

/**
 * Queue an automatic notification without blocking an editor save request.
 *
 * @param string $url    URL to submit.
 * @param string $source Submission source.
 * @return void
 */
function nexus_indexnow_queue_url( $url, $source ) {
	$url = esc_url_raw( trim( (string) $url ) );
	if ( ! nexus_indexnow_url_belongs_to_site( $url ) ) {
		return;
	}

	$debounce_key = 'nexus_indexnow_' . md5( $source . '|' . $url );
	if ( get_transient( $debounce_key ) ) {
		return;
	}

	set_transient( $debounce_key, '1', 5 * MINUTE_IN_SECONDS );
	wp_schedule_single_event( time() + 20, 'nexus_indexnow_submit_scheduled', [ $url, sanitize_key( $source ) ] );
}

/**
 * Run one queued IndexNow submission.
 *
 * @param array<int, string>|string $url    URL or URLs to submit.
 * @param string                    $source Submission source.
 * @return void
 */
function nexus_indexnow_run_scheduled_submission( $url, $source ) {
	nexus_indexnow_submit_urls( $url, (string) $source );
}
add_action( 'nexus_indexnow_submit_scheduled', 'nexus_indexnow_run_scheduled_submission', 10, 2 );

/**
 * Queue pages whose content ships with the theme after their content date changed.
 *
 * A deployment saves no post, so transition_post_status never fires for them.
 * The delay outlasts the host's page cache (about 12 hours), which a deployment
 * does not clear; crawlers would otherwise fetch the previous version.
 *
 * @return void
 */
function nexus_indexnow_queue_template_changes() {
	if ( ! nexus_indexnow_auto_enabled() || ! function_exists( 'hu_get_template_content_dates' ) ) {
		return;
	}

	$dates    = hu_get_template_content_dates();
	$reported = get_option( 'nexus_indexnow_template_dates', [] );
	$reported = is_array( $reported ) ? $reported : [];

	// update_option() returns true for one of several parallel requests only.
	if ( $reported === $dates || ! update_option( 'nexus_indexnow_template_dates', $dates, true ) ) {
		return;
	}

	$urls = [];
	foreach ( array_keys( array_diff_assoc( $dates, $reported ) ) as $slug ) {
		$urls[] = home_url( '' === $slug ? '/' : '/' . $slug . '/' );
	}

	if ( $urls ) {
		wp_schedule_single_event( time() + 13 * HOUR_IN_SECONDS, 'nexus_indexnow_submit_scheduled', [ $urls, 'auto-theme' ] );
	}
}
add_action( 'init', 'nexus_indexnow_queue_template_changes', 30 );

/**
 * Notify IndexNow when a public post is published or updated.
 *
 * @param string  $new_status New post status.
 * @param string  $old_status Previous post status.
 * @param WP_Post $post       Saved post.
 * @return void
 */
function nexus_indexnow_handle_post_transition( $new_status, $old_status, $post ) {
	if ( ! nexus_indexnow_auto_enabled() || 'publish' !== $new_status || ! ( $post instanceof WP_Post ) ) {
		return;
	}

	if ( wp_is_post_revision( $post->ID ) || wp_is_post_autosave( $post->ID ) ) {
		return;
	}

	$post_type = get_post_type_object( $post->post_type );
	if ( ! $post_type || empty( $post_type->public ) ) {
		return;
	}

	if ( ! apply_filters( 'nexus_indexnow_should_auto_submit', true, $post, $old_status ) ) {
		return;
	}

	$url = get_permalink( $post );
	if ( is_string( $url ) && '' !== $url ) {
		nexus_indexnow_queue_url( $url, 'publish' === $old_status ? 'auto-update' : 'auto-publish' );
	}
}
add_action( 'transition_post_status', 'nexus_indexnow_handle_post_transition', 20, 3 );

/**
 * Notify IndexNow before a previously public URL is deleted.
 *
 * @param int $post_id Post ID.
 * @return void
 */
function nexus_indexnow_handle_before_delete( $post_id ) {
	if ( ! nexus_indexnow_auto_enabled() || 'publish' !== get_post_status( $post_id ) ) {
		return;
	}

	$post = get_post( $post_id );
	if ( ! ( $post instanceof WP_Post ) ) {
		return;
	}

	$post_type = get_post_type_object( $post->post_type );
	if ( ! $post_type || empty( $post_type->public ) ) {
		return;
	}

	$url = get_permalink( $post );
	if ( is_string( $url ) && '' !== $url ) {
		nexus_indexnow_queue_url( $url, 'auto-delete' );
	}
}
add_action( 'before_delete_post', 'nexus_indexnow_handle_before_delete', 10, 1 );
