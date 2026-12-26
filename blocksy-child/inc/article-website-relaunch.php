<?php
/**
 * Cornerstone article: Website-Relaunch.
 *
 * Seeds the reviewed article into WordPress and updates its editorial identity.
 * The article is built from the editorial building blocks (inc/editorial-bausteine.php).
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Stable slug of the article.
 *
 * @return string
 */
function hu_website_relaunch_article_slug() : string {
	return 'website-relaunch';
}

/**
 * Return whether the current request is the Website-Relaunch article.
 *
 * @return bool
 */
function hu_is_website_relaunch_article() : bool {
	if ( ! is_singular( 'post' ) ) {
		return false;
	}

	$post_id = get_queried_object_id();

	return $post_id > 0 && hu_website_relaunch_article_slug() === (string) get_post_field( 'post_name', $post_id );
}

/**
 * Find the article by slug across public and editor statuses.
 *
 * @return int
 */
function hu_find_website_relaunch_article_id() : int {
	if ( function_exists( 'hu_blog_pillar_find_post_id_by_slug' ) ) {
		return (int) hu_blog_pillar_find_post_id_by_slug( hu_website_relaunch_article_slug() );
	}

	$posts = get_posts(
		[
			'name'                   => hu_website_relaunch_article_slug(),
			'post_type'              => 'post',
			'post_status'            => [ 'publish', 'draft', 'pending', 'future', 'private' ],
			'posts_per_page'         => 1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		]
	);

	return ! empty( $posts ) ? (int) $posts[0] : 0;
}

/**
 * Resolve the canonical "Conversion & Anfragearchitektur" dossier term.
 *
 * @return int Term ID or 0.
 */
function hu_website_relaunch_category_id() : int {
	if ( function_exists( 'hu_get_positioned_blog_dossier_taxonomy' ) && function_exists( 'hu_ensure_positioned_blog_dossier_term' ) ) {
		$canonical = hu_get_positioned_blog_dossier_taxonomy();

		if ( ! empty( $canonical['cro'] ) ) {
			return hu_ensure_positioned_blog_dossier_term( 'cro', $canonical['cro'], false );
		}
	}

	$term = get_term_by( 'slug', 'cro', 'category' );

	return $term instanceof WP_Term ? (int) $term->term_id : 0;
}

/**
 * Read the reviewed article body from the theme.
 *
 * Der Kopfkommentar der Datei richtet sich an die Redaktion im Repo und
 * gehoert nicht in post_content.
 *
 * @return string Empty string when the source is missing or incomplete.
 */
function hu_website_relaunch_article_source() : string {
	$source_path = get_stylesheet_directory() . '/assets/content/blog/website-relaunch.html';

	if ( ! is_readable( $source_path ) ) {
		return '';
	}

	$content = file_get_contents( $source_path );

	if ( false === $content ) {
		return '';
	}

	$content = trim( (string) preg_replace( '/^\s*<!--.*?-->\s*/s', '', $content ) );

	if ( '' === $content || false === strpos( $content, '[hu_abschluss' ) || false === strpos( $content, '[hu_quellen]' ) ) {
		return '';
	}

	return $content;
}

/**
 * Editorial metadata shared by the seed and the existing article update.
 *
 * @return array<string, mixed>
 */
function hu_website_relaunch_editorial_post_data() : array {
	return [
		'post_title'   => 'Website-Relaunch im B2B: Planung, SEO-Absicherung und Checkliste',
		'post_excerpt' => 'Website-Relaunch für B2B-Unternehmen richtig planen: welche Seiten mit 301-Weiterleitungen umziehen müssen, wie Sie Ziele je Übergang vorher festlegen, welche Messpunkte am Tag des Livegangs geprüft werden und was ein sauberer Relaunch kostet.',
		'meta_input'   => [
			'seo_title'        => 'Website-Relaunch planen: SEO, Checkliste & Kosten für B2B',
			'_seo_title'       => 'field_seo_title',
			'seo_description'  => 'Website-Relaunch ohne Ranking- und Anfrageverlust: URL-Inventar, 301-Weiterleitungen, Messpunkte und Livegang-Checkliste für B2B-Websites. Plus Kosten.',
			'_seo_description' => 'field_seo_description',
		],
	];
}

/**
 * Apply the new headings and the three link passages to editor-owned content.
 *
 * @param string $content Raw WordPress post content.
 * @param string $seed Approved source with the new headings and links.
 * @return string
 */
function hu_migrate_website_relaunch_passages( string $content, string $seed ) : string {
	preg_match_all( '~<h2 id="([^"]+)" data-toc="([^"]+)">(.*?)</h2>~s', $seed, $headings, PREG_SET_ORDER );
	$by_id   = array_column( $headings, null, 1 );
	$content = preg_replace_callback(
		'~(<h2\b[^>]*\sid=(["\'])([^"\']+)\2[^>]*>).*?</h2>~is',
		static function ( $match ) use ( $by_id ) {
			$heading = $by_id[ $match[3] ] ?? null;
			if ( null === $heading ) {
				return $match[0];
			}

			$tag = preg_replace( '~\s+data-toc\s*=\s*(?:"[^"]*"|\'[^\']*\')~i', '', $match[1] ) ?? $match[1];
			return substr( $tag, 0, -1 ) . ' data-toc="' . $heading[2] . '">' . $heading[3] . '</h2>';
		},
		$content
	) ?? $content;

	// Match the existing copy up to its closing tag. A modified or already
	// linked passage cannot match, and unrelated editor text stays untouched.
	foreach ( [
		'und auch nicht die Messung, an der Sie sehen, woher sie kommen.'  => '</p>',
		'weil weiter auf dieser Grundlage entschieden wird.'             => '</li>',
		'von den Seiten, auf die andere Websites verlinken.'              => '</li>',
	] as $tail => $close ) {
		$before = $tail . $close;
		$start  = strpos( $seed, $tail );
		if ( false === $start || 1 !== substr_count( $content, $before ) ) {
			continue;
		}

		$end = strpos( $seed, $close, $start );
		if ( false !== $end ) {
			$content = str_replace( $before, substr( $seed, $start, $end + strlen( $close ) - $start ), $content );
		}
	}

	return $content;
}

/**
 * Update an existing article only after checking its managed marker and body.
 *
 * @param int    $id Existing post ID.
 * @param string $seed Approved new seed content.
 * @param string $version New seed version for a managed post that passes the check.
 * @param string $option Completion flag for both update paths.
 * @return void
 */
function hu_update_existing_website_relaunch_article( int $id, string $seed, string $version, string $option ) : void {
	global $wpdb;
	$db_name = defined( 'DB_NAME' ) ? (string) DB_NAME : '';
	$lock    = 'hu_relaunch_editorial_' . md5( $db_name . '|' . $wpdb->options );
	if ( '1' !== (string) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 0)', $lock ) ) ) {
		return;
	}

	try {
		$before     = (string) get_post_field( 'post_content', $id, 'raw' );
		$is_managed = '1' === (string) get_post_meta( $id, '_hu_website_relaunch_seeded', true );
		// Fingerprint of the v4 seed after removing its comment, verified
		// against the stored production content before preparing this change.
		$matches_v4 = '345562972b55186f1492a7ebe241f73f0011128e1a9ce10373432ea1afd49711' === hash( 'sha256', trim( $before ) );
		$can_seed   = $is_managed && ( $matches_v4 || $seed === trim( $before ) );
		$after      = $can_seed ? $seed : hu_migrate_website_relaunch_passages( $before, $seed );
		$update     = hu_website_relaunch_editorial_post_data();

		if ( $can_seed ) {
			$update['meta_input']['_hu_website_relaunch_seed_version'] = $version;
		}
		if ( $after !== $before ) {
			$update['post_content'] = $after;
		}
		foreach ( [ 'post_title', 'post_excerpt' ] as $field ) {
			if ( $update[ $field ] === get_post_field( $field, $id, 'raw' ) ) {
				unset( $update[ $field ] );
			}
		}
		foreach ( $update['meta_input'] as $key => $value ) {
			if ( $value === get_post_meta( $id, $key, true ) ) {
				unset( $update['meta_input'][ $key ] );
			}
		}
		if ( empty( $update['meta_input'] ) ) {
			unset( $update['meta_input'] );
		}

		if ( $update ) {
			$result = wp_update_post( wp_slash( [ 'ID' => $id ] + $update ), true );
			if ( is_wp_error( $result ) || ! $result ) {
				error_log( '[HU Relaunch] Redaktionelle Aktualisierung fehlgeschlagen: website-relaunch' );
				return;
			}
		}

		if ( $can_seed ) {
			update_option( 'hu_website_relaunch_article_version', $version, false );
		}
		update_option( $option, $can_seed ? 'seed-v5' : 'targeted-migration', false );
	} finally {
		$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
	}
}

/**
 * Seed a new article or update the existing one once.
 *
 *
 * @return void
 */
function hu_maybe_seed_website_relaunch_article() : void {
	if ( wp_installing() || wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}

	$version    = '2026-12-05-website-relaunch-v5';
	$option_key = 'hu_website_relaunch_editorial_2026_12';

	if ( get_option( $option_key ) ) {
		return;
	}

	$content = hu_website_relaunch_article_source();
	if ( '' === $content ) {
		return;
	}

	$existing_id = hu_find_website_relaunch_article_id();
	if ( $existing_id > 0 ) {
		hu_update_existing_website_relaunch_article( $existing_id, $content, $version, $option_key );
		return;
	}

	$category_id = hu_website_relaunch_category_id();
	if ( $category_id <= 0 ) {
		return;
	}

	$post_data = hu_website_relaunch_editorial_post_data() + [
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'post_name'      => hu_website_relaunch_article_slug(),
		'post_content'   => $content,
		'post_author'    => function_exists( 'hu_blog_pillar_seed_author_id' ) ? hu_blog_pillar_seed_author_id() : 1,
		'comment_status' => 'closed',
		'ping_status'    => 'closed',
	];
	// Set before save_post so the FAQ cache sees the seed's own questions.
	$post_data['meta_input']['enable_faq_schema'] = '1';
	$post_data['meta_input']['_enable_faq_schema'] = 'field_enable_faq_schema';

	$result = wp_insert_post( wp_slash( $post_data ), true );

	if ( is_wp_error( $result ) || ! $result ) {
		return;
	}

	$post_id = (int) $result;

	wp_set_post_terms( $post_id, [ $category_id ], 'category', false );
	wp_set_post_terms(
		$post_id,
		[
			'Website-Relaunch',
			'WordPress Relaunch',
			'Relaunch Checkliste',
			'Conversion-Tracking',
			'Weiterleitungen',
			'Lastenheft',
		],
		'post_tag',
		false
	);

	$image_id = function_exists( 'hu_blog_pillar_ensure_featured_image' )
		? (int) hu_blog_pillar_ensure_featured_image(
			$post_id,
			'assets/img/blog/website-relaunch-hero-v2-butter.png',
			'Website-Relaunch: Wann die neue Website wirklich besser ist',
			'Titelbild: Wann die neue Website wirklich besser ist. Darunter zwei Bänder von der Suche bis zum Auftrag: An vier Übergängen kommt nachher jeweils ein Fünftel mehr weiter, am Ende rund doppelt so viele.'
		)
		: 0;

	// Ohne eigenes og_image nimmt seo-meta.php fuer Beitraege die Groesse
	// "large" (1024 px). Das Titelbild ist fuer 2400 × 1260 gebaut und soll in
	// voller Groesse geteilt werden; das SCF-Feld "Open Graph Bild" liefert
	// die URL der Originaldatei.
	if ( $image_id > 0 ) {
		update_post_meta( $post_id, 'og_image', $image_id );
		update_post_meta( $post_id, '_og_image', 'field_og_image' );
	}

	// Der Cache entsteht bei save_post. Nach Schlagworten und Titelbild noch
	// einmal ausdruecklich, damit das FAQ-Schema nicht vom Hook-Timing abhaengt.
	if ( function_exists( 'hu_update_post_faq_schema_cache' ) ) {
		$post = get_post( $post_id );

		if ( $post instanceof WP_Post ) {
			hu_update_post_faq_schema_cache( $post_id, $post );
		}
	}

	update_post_meta( $post_id, '_hu_website_relaunch_seeded', '1' );
	update_post_meta( $post_id, '_hu_website_relaunch_seed_version', $version );
	update_option( 'hu_website_relaunch_article_version', $version, false );
	update_option( $option_key, 'seed-v5', false );
}
add_action( 'init', 'hu_maybe_seed_website_relaunch_article', 33 );
