<?php
/**
 * NEXUS Helper Functions
 *
 * Wiederverwendbare Utility-Funktionen für das gesamte Theme.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Module liegen als Geschwister daneben: Der Deploy überträgt Dateien
// alphabetisch, `helpers-*` ist damit vor dieser Datei am Ziel.
require_once __DIR__ . '/helpers-faq.php';
require_once __DIR__ . '/helpers-public-urls.php';
require_once __DIR__ . '/helpers-provisioning.php';
require_once __DIR__ . '/helpers-redirects.php';

/**
 * Calculate estimated reading time for a post.
 *
 * @param  int|null $post_id  Post ID (defaults to current post).
 * @param  int      $wpm      Words per minute.
 * @return int      Reading time in minutes (minimum 1).
 */
function nexus_get_reading_time( $post_id = null, $wpm = 200 ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}

	$content    = get_post_field( 'post_content', $post_id );
	$word_count = str_word_count( wp_strip_all_tags( $content ) );
	$minutes    = max( 1, (int) ceil( $word_count / $wpm ) );

	return $minutes;
}

/**
 * Return the default profile image URL (Profilbild).
 *
 * @return string Absolute URL.
 */
function hu_get_profile_image_url() {
	return home_url( '/wp-content/uploads/2024/10/Profilbild_Hasim-Uener.webp' );
}

/**
 * Return the portrait image URL (Startseite/Whitelabel variant).
 *
 * @return string Absolute URL.
 */
function hu_get_portrait_image_url() {
	return home_url( '/wp-content/uploads/2026/01/Hasim-Uener-Prtraeit_Startseite.webp' );
}

/**
 * Return the canonical public proof and vocabulary set for public pages.
 *
 * @return array<string, mixed>
 */
function nexus_get_public_proof_data() {
	static $proof = null;

	if ( null !== $proof ) {
		return $proof;
	}

	$e3_metrics = function_exists( 'hu_e3_canon' ) ? hu_e3_canon()['metrics'] : [];

	$proof = [
		'metrics'             => [
			'lead_count'       => [
				'value'   => $e3_metrics['lead_count']['display'] ?? '1.750',
				'label'   => 'Anfragen insgesamt',
				'context' => 'im aufgebauten System',
			],
			'sales_conversion' => [
				'value'   => $e3_metrics['sales_conversion']['display'] ?? '15 %',
				'label'   => 'Abschlussquote',
				'context' => 'unter vorqualifizierten CRM-Leads',
			],
			'cpl_reduction'    => [
				'value'   => $e3_metrics['cpl_reduction']['display'] ?? 'über 85 %',
				'label'   => 'Kosten pro Anfrage',
				'context' => 'gegenüber Lead-Einkauf',
			],
		],
		'ownership_sentence'  => 'Code, Inhalte, Zugänge und Setups bleiben bei Ihnen. Laufende Zusammenarbeit bedeutet Weiterentwicklung, nicht Abhängigkeit.',
		'primary_term'        => 'Eigenes Anfragesystem für Solar- und Wärmepumpen-Anbieter',
		'framework_label'     => 'Anfragesystem-Methode',
		'framework_long'      => 'Methode für eigene Anfragesysteme',
		'allowed_subterms'    => [
			'Marktcheck',
			'priorisierte Folgeanalyse',
			'kontrollierte Weiterentwicklung',
			'planbare Growth-Kapazität',
		],
	];

	return $proof;
}

/**
 * Return selected canonical public proof metrics in display order.
 *
 * @param array<int, string> $keys Metric keys.
 * @return array<int, array<string, string>>
 */
function nexus_get_public_proof_metric_list( $keys ) {
	$proof   = nexus_get_public_proof_data();
	$metrics = isset( $proof['metrics'] ) && is_array( $proof['metrics'] ) ? $proof['metrics'] : [];
	$list    = [];

	foreach ( (array) $keys as $key ) {
		if ( isset( $metrics[ $key ] ) && is_array( $metrics[ $key ] ) ) {
			$list[] = $metrics[ $key ];
		}
	}

	return $list;
}

/**
 * Return the public ownership sentence used on kaufnahen Seiten.
 *
 * @return string
 */
function nexus_get_public_ownership_sentence() {
	$proof = nexus_get_public_proof_data();

	return isset( $proof['ownership_sentence'] ) ? (string) $proof['ownership_sentence'] : '';
}

/**
 * Return the primary public market category.
 *
 * @return string
 */
function nexus_get_public_primary_term() {
	$proof = nexus_get_public_proof_data();

	return isset( $proof['primary_term'] ) ? (string) $proof['primary_term'] : '';
}

/**
 * Inline up-right arrow for "this leads somewhere" affordances.
 *
 * ↗ (U+2197) has Emoji_Presentation fallbacks in the system font stacks of
 * macOS and iOS: statt eines Pfeils erscheint ein blau-weisser Kasten, im
 * orangenen Header-CTA besonders auffaellig. Ein Variation Selector wuerde das
 * fuer die meisten, aber nicht fuer alle Kombinationen aus Schrift und
 * Systemversion loesen. Inline-SVG nimmt die Schrift ganz aus der Gleichung,
 * erbt currentColor und traegt damit Hover-, Fokus- und Theme-Zustaende
 * unveraendert weiter.
 *
 * Das Markup ist dekorativ: aria-hidden, focusable=false. Umgebende Container
 * behalten ihre Groesse und Zentrierung.
 *
 * @param int $size Edge length in pixels.
 * @return string
 */
function hu_arrow_up_right_svg( $size = 14 ) {
	return sprintf(
		'<svg class="hu-arrow-svg" width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M7 17 17 7"/><path d="M8 7h9v9"/></svg>',
		(int) $size
	);
}

/**
 * Get theme asset URL (shortcut for frequent use).
 *
 * @param  string $path Relative path within /assets/.
 * @return string Full URL.
 */
function nexus_asset_url( $path ) {
	return get_stylesheet_directory_uri() . '/assets/' . ltrim( $path, '/' );
}

/**
 * Resolve a page ID from one or more possible slugs.
 *
 * @param string|array $paths Candidate page paths, ordered by preference.
 * @return int
 */
function nexus_get_page_id( $paths ) {
	$paths = (array) $paths;

	foreach ( $paths as $path ) {
		$page = get_page_by_path( trim( (string) $path, '/' ) );
		if ( $page instanceof WP_Post ) {
			return (int) $page->ID;
		}
	}

	return 0;
}

/**
 * Resolve a page ID by assigned page template.
 *
 * Cached per request so repeated CTA helpers stay cheap.
 *
 * @param string $template Page template filename.
 * @return int
 */
function nexus_get_page_id_by_template( $template ) {
	static $cache = [];

	$template = (string) $template;

	if ( isset( $cache[ $template ] ) ) {
		return $cache[ $template ];
	}

	$page_ids = get_posts(
		[
			'post_type'              => 'page',
			'post_status'            => 'publish',
			'posts_per_page'         => 1,
			'orderby'                => 'menu_order title',
			'order'                  => 'ASC',
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
			'meta_key'               => '_wp_page_template',
			'meta_value'             => $template,
		]
	);

	$cache[ $template ] = ! empty( $page_ids ) ? (int) $page_ids[0] : 0;

	return $cache[ $template ];
}

/**
 * Resolve a permalink from one or more possible slugs with a sane fallback.
 *
 * @param string|array $paths    Candidate page paths, ordered by preference.
 * @param string       $fallback Optional fallback URL.
 * @return string
 */
function nexus_get_page_url( $paths, $fallback = '' ) {
	$paths   = (array) $paths;
	$page_id = nexus_get_page_id( $paths );

	if ( $page_id ) {
		return get_permalink( $page_id );
	}

	if ( $fallback ) {
		return $fallback;
	}

	if ( ! empty( $paths ) ) {
		return home_url( '/' . trim( (string) $paths[0], '/' ) . '/' );
	}

	return home_url( '/' );
}

/**
 * Resolve a category archive URL by slug with a deterministic fallback.
 *
 * @param string $slug     Category slug.
 * @param string $fallback Optional fallback URL.
 * @return string
 */
function nexus_get_category_url( $slug, $fallback = '' ) {
	$slug = sanitize_title( (string) $slug );

	if ( '' === $slug ) {
		return $fallback ? $fallback : home_url( '/category/' );
	}

	$term = get_term_by( 'slug', $slug, 'category' );

	if ( $term instanceof WP_Term ) {
		$url = get_term_link( $term );

		if ( ! is_wp_error( $url ) ) {
			return $url;
		}
	}

	if ( $fallback ) {
		return $fallback;
	}

	return home_url( '/category/' . $slug . '/' );
}

/**
 * Return the public category label for legacy category slugs.
 *
 * Keep database slugs stable while avoiding retired Growth wording in visible
 * blog navigation, cards and archive headings.
 *
 * @param WP_Term|string $category Category term or fallback label.
 * @return string
 */
function hu_get_public_category_label( $category ) {
	$slug = '';
	$name = '';

	if ( $category instanceof WP_Term ) {
		$slug = (string) $category->slug;
		$name = (string) $category->name;
	} else {
		$name = (string) $category;
		$slug = sanitize_title( $name );
	}

	$labels = [
		'wordpress-growth-agentur' => __( 'WordPress-Systeme', 'blocksy-child' ),
	];

	return $labels[ $slug ] ?? $name;
}

/**
 * Shared description for the local agency page metadata and Service schema.
 */
function hu_get_agentur_meta_description() {
	return sprintf(
		'WordPress Agentur Hannover ohne Übergaben: Neubau ab %1$s, Übernahme-Check %2$s netto, Tracking & Wartung direkt vom Entwickler aus Pattensen.',
		hu_freelancer_website_price(),
		hu_freelancer_takeover_check_price()
	);
}

/**
 * Return the current request path with leading and trailing slash.
 *
 * @return string
 */
function nexus_get_current_request_path() {
	$request_uri  = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/';
	$request_path = wp_parse_url( $request_uri, PHP_URL_PATH );

	return trailingslashit( '/' . ltrim( (string) $request_path, '/' ) );
}
