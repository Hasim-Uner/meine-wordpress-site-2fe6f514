<?php
/**
 * Guarded refreshes for the design / aesthetics flagship article.
 *
 * The WordPress editor remains the long-term content owner. Repo-managed
 * refreshes only run while a known article marker is present.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Determine whether the current request is the design essay.
 *
 * @return bool
 */
function hu_is_design_aesthetics_article() : bool {
	if ( ! is_singular( 'post' ) ) {
		return false;
	}

	$post_id = get_queried_object_id();

	return $post_id > 0 && 'design-ist-mehr-als-aesthetik' === (string) get_post_field( 'post_name', $post_id );
}

/**
 * Load the article-specific editorial layer.
 *
 * @return void
 */
function hu_enqueue_design_aesthetics_article_assets() : void {
	if ( ! hu_is_design_aesthetics_article() ) {
		return;
	}

	$style_path    = get_stylesheet_directory() . '/assets/css/article-design-aesthetics.css';
	$style_url     = get_stylesheet_directory_uri() . '/assets/css/article-design-aesthetics.css';
	$script_path   = get_stylesheet_directory() . '/assets/js/article-design-aesthetics.js';
	$script_url    = get_stylesheet_directory_uri() . '/assets/js/article-design-aesthetics.js';
	$fallback      = wp_get_theme()->get( 'Version' );
	$style_version = function_exists( 'hu_get_asset_version' ) ? hu_get_asset_version( $style_path ) : $fallback;
	$script_version = function_exists( 'hu_get_asset_version' ) ? hu_get_asset_version( $script_path ) : $fallback;

	wp_enqueue_style(
		'hu-article-design-aesthetics',
		$style_url,
		[ 'nexus-single-reader-unified-css' ],
		$style_version
	);

	wp_enqueue_script(
		'hu-article-design-aesthetics',
		$script_url,
		[ 'nexus-article-reader-toc-js' ],
		$script_version,
		true
	);

	if ( function_exists( 'hu_mark_script_for_defer' ) ) {
		hu_mark_script_for_defer( 'hu-article-design-aesthetics' );
	}
}
add_action( 'wp_enqueue_scripts', 'hu_enqueue_design_aesthetics_article_assets', 110 );

const HU_DESIGN_AESTHETICS_SEO_TITLE = 'Design ist mehr als Ästhetik: Funktion und Wirkung';

/**
 * Replace the previous repo-owned SEO title without changing the article body.
 *
 * @return void
 */
function hu_maybe_update_design_aesthetics_seo_title() : void {
	if ( ! hu_is_design_aesthetics_article() ) {
		return;
	}

	$post_id   = get_queried_object_id();
	$old_title = 'Design ist mehr als Ästhetik: Funktion, Wirkung und Entscheidungsarchitektur';

	if ( $old_title === get_post_meta( $post_id, 'seo_title', true ) ) {
		update_post_meta( $post_id, 'seo_title', HU_DESIGN_AESTHETICS_SEO_TITLE, $old_title );
	}
}
add_action( 'wp', 'hu_maybe_update_design_aesthetics_seo_title' );

/**
 * Keep the essay in the conversion / inquiry architecture cluster rather than
 * the lead-economy cluster. This affects breadcrumb and related-post context.
 *
 * @param int $post_id Post ID.
 * @return void
 */
function hu_design_aesthetics_sync_category( int $post_id ) : void {
	$term = get_term_by( 'slug', 'cro', 'category' );

	if ( $term instanceof WP_Term ) {
		wp_set_post_categories( $post_id, [ (int) $term->term_id ], false );
	}
}

/**
 * Apply the current editorial body once while a known fingerprint exists.
 *
 * @return void
 */
/**
 * Ist der Beitrag noch der Stand, den die Uebernahme vom 28.09.2026 geschrieben hat?
 *
 * Der Marker am Wurzelelement beweist das nicht: Wer den Text im Editor aendert,
 * laesst das Wurzelelement stehen. Ersetzt wird deshalb nur, wenn seit jener
 * Uebernahme niemand gespeichert hat oder der Text nachweislich derselbe ist.
 * Datum und Fingerabdruck stammen vom Live-Beitrag und von der Quelldatei jener
 * Fassung (Abgleich am 28.12.2026).
 *
 * @param string $content      Gespeicherter Beitragstext.
 * @param string $modified_gmt Aenderungsdatum des Beitrags in GMT.
 * @return bool
 */
function hu_design_aesthetics_is_untouched_previous_body( string $content, string $modified_gmt ) : bool {
	if ( '2026-09-28 16:26:23' === $modified_gmt ) {
		return true;
	}

	return function_exists( 'hu_ratgeber_fingerprint' )
		&& '0ac7cbb39cf866afcfedbc611365837f54575c85f4e850b4faab09ced0b0c107' === hu_ratgeber_fingerprint( $content );
}

function hu_maybe_refresh_design_aesthetics_article() : void {
	if ( wp_installing() || wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}

	$version    = '2026-12-28-design-aesthetics-v8-v1';
	$option_key = 'hu_article_design_aesthetics_version';

	if ( (string) get_option( $option_key, '' ) === $version ) {
		return;
	}

	if ( ! function_exists( 'hu_article_content_hygiene_find_post_id' ) ) {
		return;
	}

	$post_id = hu_article_content_hygiene_find_post_id( 'design-ist-mehr-als-aesthetik' );
	if ( $post_id <= 0 ) {
		return;
	}

	$current_title   = (string) get_post_field( 'post_title', $post_id );
	$current_content = (string) get_post_field( 'post_content', $post_id );
	$new_marker      = 'data-design-essay="v7"';
	$previous_marker = 'data-design-essay="v6"';
	$expected_title  = 'Design ist kein Geschmack. Es ist Architektur.';
	$new_excerpt     = 'Das erste Urteil über eine Website fällt, bevor jemand liest, und es hängt am Aussehen. Wie weit dieser Vorschuss trägt, wann Inhalt und Bedienung übernehmen und woran sich ein Entwurf jenseits von „gefällt mir“ prüfen lässt.';
	$source_path     = get_stylesheet_directory() . '/assets/content/blog/design-ist-mehr-als-aesthetik-v2.html';

	if ( $expected_title !== $current_title ) {
		return;
	}

	// Already on the reviewed body: still finish SEO metadata / taxonomy sync.
	if ( false !== strpos( $current_content, $new_marker ) ) {
		update_post_meta( $post_id, 'seo_title', HU_DESIGN_AESTHETICS_SEO_TITLE );
		update_post_meta( $post_id, '_seo_title', 'field_seo_title' );
		update_post_meta( $post_id, 'seo_description', 'Ästhetik und Funktionalität im Design verbinden: was Studien zu erstem Eindruck, Vertrauen und Bedienbarkeit zeigen und was das für Ihre Website heißt.' );
		update_post_meta( $post_id, '_seo_description', 'field_seo_description' );
		hu_design_aesthetics_sync_category( $post_id );
		update_post_meta( $post_id, '_hu_article_design_aesthetics_version', $version );
		update_option( $option_key, $version, false );
		return;
	}

	$legacy_markers = [
		'Einleitung: Die unsichtbare Steuerung',
		'Design als Conversion-System – operativ und messbar',
		'Unser kostenloser Journey Audit analysiert',
		'Typische Verbesserung durch systematische Design-Optimierung: 20–50 %',
	];

	$known_content = false !== strpos( $current_content, $previous_marker );

	if ( $known_content && ! hu_design_aesthetics_is_untouched_previous_body( $current_content, (string) get_post_field( 'post_modified_gmt', $post_id, 'raw' ) ) ) {
		error_log( '[HU Design-Artikel] Im Editor geändert, nicht ersetzt.' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- einmaliger Hinweis fuer den Betrieb.
		update_option( $option_key, $version, false );
		return;
	}

	if ( ! $known_content ) {
		$remaining_markers = 0;
		foreach ( $legacy_markers as $marker ) {
			if ( false !== strpos( $current_content, $marker ) ) {
				$remaining_markers++;
			}
		}
		$known_content = $remaining_markers >= 2;
	}

	if ( ! $known_content || ! is_readable( $source_path ) ) {
		return;
	}

	$new_content = file_get_contents( $source_path );
	if ( false === $new_content || '' === trim( $new_content ) || false === strpos( $new_content, $new_marker ) ) {
		return;
	}

	$result = wp_update_post(
		wp_slash(
			[
				'ID'           => $post_id,
				'post_excerpt' => $new_excerpt,
				'post_content' => trim( $new_content ),
			]
		),
		true
	);

	if ( is_wp_error( $result ) || ! $result ) {
		return;
	}

	update_post_meta( $post_id, 'seo_title', HU_DESIGN_AESTHETICS_SEO_TITLE );
	update_post_meta( $post_id, '_seo_title', 'field_seo_title' );
	update_post_meta(
		$post_id,
		'seo_description',
		'Ästhetik und Funktionalität im Design verbinden: was Studien zu erstem Eindruck, Vertrauen und Bedienbarkeit zeigen und was das für Ihre Website heißt.'
	);
	update_post_meta( $post_id, '_seo_description', 'field_seo_description' );
	hu_design_aesthetics_sync_category( $post_id );
	update_post_meta( $post_id, '_hu_article_design_aesthetics_version', $version );
	update_option( $option_key, $version, false );
}
add_action( 'init', 'hu_maybe_refresh_design_aesthetics_article', 44 );
