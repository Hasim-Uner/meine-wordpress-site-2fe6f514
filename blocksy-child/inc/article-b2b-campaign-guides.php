<?php
/**
 * Guarded one-time refresh of the two B2B campaign guides.
 *
 * The February 2026 bodies carried unsourced market averages, a promised cost
 * curve and case values that contradict the proof canon. The reviewed bodies in
 * assets/content/blog/ replace them once, and only while fingerprints of the
 * old text are still present. Afterwards the posts are editor-owned again.
 * WordPress keeps the previous body as a revision.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Editorial identity and legacy fingerprints per guide.
 *
 * @return array<string, array<string, mixed>>
 */
function hu_b2b_campaign_guides() : array {
	return [
		'meta-ads-fuer-b2b'          => [
			'title'        => 'Meta Ads für B2B: Fünf Kampagnenstrukturen und wann sie passen',
			'excerpt'      => 'Welche Kampagne auf Facebook und Instagram passt zu Ihrem Angebot? Fünf Strukturen im Vergleich, jeweils mit dem Kriterium, an dem Sie den Erfolg messen.',
			'seo_title'    => 'Meta Ads für B2B: 5 Kampagnenstrukturen im Vergleich',
			'fingerprints' => [ 'Spray-and-Pray', 'Vanity Metrics' ],
		],
		'owned-leads-statt-ad-miete' => [
			'title'        => 'Owned Leads statt Ad-Miete: Was Ihnen nach der Kampagne gehört',
			'excerpt'      => 'Die Kampagne endet oder die Agentur wechselt. Welche Konten, Kontakte und Seiten bleiben bei Ihnen? Mit Prüftabelle und Checkliste für die Übergabe.',
			'seo_title'    => 'Owned Leads: Was nach der Kampagne Ihnen gehört',
			'fingerprints' => [ 'Compound Returns', 'Ad-Blindheit' ],
		],
	];
}

/**
 * Read one reviewed article body from the theme.
 *
 * @param string $slug Post slug.
 * @return string Empty string when the source is missing or incomplete.
 */
function hu_b2b_campaign_guide_source( string $slug ) : string {
	$path = get_stylesheet_directory() . '/assets/content/blog/' . $slug . '.html';

	if ( ! is_readable( $path ) ) {
		return '';
	}

	$content = trim( (string) preg_replace( '/^\s*<!--.*?-->\s*/s', '', (string) file_get_contents( $path ) ) );

	return false !== strpos( $content, '[/hu_quellen]' ) ? $content : '';
}

/**
 * Whether stored content is still the known legacy body.
 *
 * @param string             $content      Stored post content.
 * @param array<int, string> $fingerprints Phrases that must all be present.
 * @return bool
 */
function hu_b2b_campaign_guide_is_legacy( string $content, array $fingerprints ) : bool {
	foreach ( $fingerprints as $fingerprint ) {
		if ( false === strpos( $content, $fingerprint ) ) {
			return false;
		}
	}

	return [] !== $fingerprints;
}

/**
 * Replace each legacy guide once with its reviewed body.
 *
 * @return void
 */
function hu_maybe_refresh_b2b_campaign_guides() : void {
	$option_key = 'hu_b2b_campaign_guides_refreshed_2026_12';

	if ( wp_installing() || wp_doing_ajax() || wp_doing_cron() || get_option( $option_key ) ) {
		return;
	}

	foreach ( hu_b2b_campaign_guides() as $slug => $guide ) {
		$post_id = hu_article_content_hygiene_find_post_id( $slug );

		// Missing or already edited by hand: leave the post alone.
		if ( $post_id <= 0 || ! hu_b2b_campaign_guide_is_legacy( (string) get_post_field( 'post_content', $post_id, 'raw' ), $guide['fingerprints'] ) ) {
			continue;
		}

		$content = hu_b2b_campaign_guide_source( $slug );
		if ( '' === $content ) {
			return;
		}

		$result = wp_update_post(
			wp_slash(
				[
					'ID'           => $post_id,
					'post_title'   => $guide['title'],
					'post_excerpt' => $guide['excerpt'],
					'post_content' => $content,
					'meta_input'   => [
						'seo_title'  => $guide['seo_title'],
						'_seo_title' => 'field_seo_title',
					],
				]
			),
			true
		);

		if ( is_wp_error( $result ) || ! $result ) {
			error_log( '[HU B2B-Ratgeber] Aktualisierung fehlgeschlagen: ' . $slug );
			return;
		}
	}

	update_option( $option_key, '1', false );
}
add_action( 'init', 'hu_maybe_refresh_b2b_campaign_guides', 45 );

/**
 * Give the server-side tracking guide a written lead.
 *
 * Without an excerpt the reader header shows the first words of the body,
 * including its first heading, cut off mid-sentence. An excerpt written in
 * the editor is never replaced.
 *
 * @return void
 */
function hu_maybe_set_tracking_guide_excerpt() : void {
	$option_key = 'hu_tracking_guide_excerpt_2026_12';

	if ( wp_installing() || wp_doing_ajax() || wp_doing_cron() || get_option( $option_key ) ) {
		return;
	}

	$post_id = hu_article_content_hygiene_find_post_id( 'server-side-tracking-gtm' );
	if ( $post_id <= 0 ) {
		return;
	}

	if ( '' === trim( (string) get_post_field( 'post_excerpt', $post_id, 'raw' ) ) ) {
		$result = wp_update_post(
			wp_slash(
				[
					'ID'           => $post_id,
					'post_excerpt' => 'Browser, Einwilligung und Werbenetzwerke zählen dieselbe Anfrage oft unterschiedlich. Der Beitrag erklärt, was ein eigener Tagging-Server daran ändert und was nicht.',
				]
			),
			true
		);
		if ( is_wp_error( $result ) || ! $result ) {
			return;
		}
	}

	update_option( $option_key, '1', false );
}
add_action( 'init', 'hu_maybe_set_tracking_guide_excerpt', 45 );
