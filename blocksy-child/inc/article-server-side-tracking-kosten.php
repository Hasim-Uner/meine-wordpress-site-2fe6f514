<?php
/**
 * Draft seed and publication dependencies for the server-side tracking cost guide.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function hu_sst_kosten_article_slug() : string {
	return 'server-side-tracking-kosten';
}

/** Public link for the service templates, once the editor publishes the draft. */
function hu_sst_kosten_published_url() : string {
	$post = get_page_by_path( hu_sst_kosten_article_slug(), OBJECT, 'post' );

	if ( ! ( $post instanceof WP_Post ) || 'publish' !== $post->post_status || '' !== $post->post_password ) {
		return '';
	}

	return (string) get_permalink( $post );
}

/** Seed the article once and leave subsequent edits and publishing to the editor. */
function hu_maybe_seed_sst_kosten_article() : void {
	$version    = '2026-12-06-sst-kosten-v1';
	$option_key = 'hu_sst_kosten_article_version';

	if ( wp_installing() || wp_doing_ajax() || wp_doing_cron() || $version === get_option( $option_key ) || ! nexus_acquire_route_pages_lock() ) {
		return;
	}

	try {
		$slug = hu_sst_kosten_article_slug();
		if ( $version === get_option( $option_key ) ) {
			return;
		}
		if ( hu_blog_pillar_find_post_id_by_slug( $slug ) ) {
			update_option( $option_key, $version, false );
			return;
		}

		$source = get_stylesheet_directory() . '/assets/content/blog/' . $slug . '.html';
		$body   = is_readable( $source ) ? trim( (string) file_get_contents( $source ) ) : '';
		if ( '' === $body || ! str_contains( $body, '[hu_quellen]' ) ) {
			return;
		}

		$category_id = hu_wartung_kosten_category_id();
		if ( $category_id <= 0 ) {
			return;
		}

		$post_id = wp_insert_post(
			wp_slash( [
				'post_type'      => 'post',
				'post_status'    => 'draft',
				'post_name'      => $slug,
				'post_title'     => 'Was kostet Server-Side Tracking? Einrichtung, Hosting und Pflege',
				'post_excerpt'   => 'Server-Side Tracking kostet zweimal: einmal für die Einrichtung, danach monatlich für Server und Pflege. Marktpreise mit Quellen, Hosting-Anbieter im Vergleich und wann sich der Umstieg lohnt.',
				'post_content'   => $body,
				'post_author'    => hu_blog_pillar_seed_author_id(),
				'post_category'  => [ $category_id ],
				'comment_status' => 'closed',
				'ping_status'    => 'closed',
				'meta_input'     => [
					'_hu_sst_kosten_seed_version' => $version,
					'seo_title'                   => 'Server-Side Tracking Kosten: Einrichtung, Hosting, Pflege',
					'_seo_title'                  => 'field_seo_title',
					'seo_description'             => 'Was Server-Side Tracking kostet: Einrichtung je Plattform, Hosting bei Stape, TAGGRS oder Google Cloud und laufende Pflege. Mit Marktpreisen und Quellen.',
					'_seo_description'            => 'field_seo_description',
				],
			] ),
			true
		);

		if ( $post_id && ! is_wp_error( $post_id ) ) {
			update_option( $option_key, $version, false );
		}
	} finally {
		nexus_release_route_pages_lock();
	}
}
add_action( 'init', 'hu_maybe_seed_sst_kosten_article', 33 );

/** Replace the known costs section, leaving surrounding editor blocks intact. */
function hu_sst_kosten_replace_guide_section( string $content, string $url ) : string {
	$heading_open = '(?:<!-- wp:heading\\b[^>]*-->\\s*)?';
	$section      = '~' . $heading_open . '<h2\\b[^>]*>\\s*Was die Umsetzung kostet\\s*</h2>.*?(?=' . $heading_open . '<h2\\b)~su';

	return preg_replace_callback(
		$section,
		static function ( $match ) use ( $url ) {
			$before = $match[0];
			if ( ! preg_match( '~<h3\\b[^>]*>\\s*Laufende Hosting-Kosten\\s*</h3>~u', $before )
				|| ! preg_match( '~<h3\\b[^>]*>\\s*Setup-Kosten\\s*</h3>~u', $before ) ) {
				return $before;
			}

			$paragraph = sprintf(
				'<p>Was Einrichtung, Hosting und Pflege kosten, steht im Artikel <a href="%s">Server-Side Tracking Kosten</a>.</p>',
				esc_url( $url )
			);
			if ( str_starts_with( $before, '<!-- wp:heading' ) ) {
				$paragraph = "<!-- wp:paragraph -->\n" . $paragraph . "\n<!-- /wp:paragraph -->";
			}

			return $paragraph . "\n\n";
		},
		$content,
		1
	) ?? $content;
}

/** Update only the published GTM guide after the new public destination exists. */
function hu_maybe_migrate_sst_guide_costs() : void {
	$option_key = 'hu_sst_guide_costs_migrated_2026_12';
	if ( wp_installing() || wp_doing_ajax() || wp_doing_cron() || get_option( $option_key ) ) {
		return;
	}

	$url = hu_sst_kosten_published_url();
	if ( '' === $url || ! nexus_acquire_route_pages_lock() ) {
		return;
	}

	try {
		if ( get_option( $option_key ) ) {
			return;
		}

		$post = get_page_by_path( 'server-side-tracking-gtm', OBJECT, 'post' );
		if ( ! ( $post instanceof WP_Post ) || 'publish' !== $post->post_status ) {
			return;
		}

		$before = $post->post_content;
		$after  = hu_sst_kosten_replace_guide_section( $before, $url );
		if ( $after !== $before ) {
			$result = wp_update_post( wp_slash( [ 'ID' => $post->ID, 'post_content' => $after ] ), true );
			if ( ! $result || is_wp_error( $result ) ) {
				return;
			}
		}

		update_option( $option_key, '1', false );
	} finally {
		nexus_release_route_pages_lock();
	}
}
add_action( 'init', 'hu_maybe_migrate_sst_guide_costs', 45 );
