<?php
/**
 * One-time hygiene for the B2B landing-page flagship article.
 *
 * The article body remains editor-owned. This migration only removes the
 * unsupported hard conversion-rate promise from the title/SEO metadata and
 * aligns the post with the canonical Conversion dossier. A separately guarded
 * migration supplies the reader excerpt only when no editor excerpt exists.
 *
 * Seit 28.12.2026 uebernimmt eine dritte, eigens gesicherte Funktion einmalig
 * den ueberarbeiteten Text aus assets/content/blog/b2b-landingpage-optimieren.html,
 * und nur, solange der Beitrag noch der Fassung vom 24.11.2026 entspricht.
 * Danach gehoert er wieder dem Editor. Titel, Vorspann und SEO-Felder bleiben.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Clean the legacy B2B landing-page title and canonical dossier relation.
 *
 * @return void
 */
function hu_maybe_refresh_landingpage_article_metadata() : void {
	if ( wp_installing() || wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}

	$version    = '2026-11-24-1';
	$option_key = 'hu_article_content_hygiene_landingpage_version';

	if ( (string) get_option( $option_key, '' ) === $version ) {
		return;
	}

	if ( ! function_exists( 'hu_article_content_hygiene_find_post_id' ) ) {
		return;
	}

	$post_id = hu_article_content_hygiene_find_post_id( 'b2b-landingpage-optimieren' );
	if ( $post_id <= 0 ) {
		return;
	}

	$current_title = trim( (string) get_post_field( 'post_title', $post_id ) );
	// Only migrate the two known snippet values for the published November revision.
	if ( 'B2B-Landingpage optimieren: Wo gehen passende Anfragen verloren?' === $current_title ) {
		$snippet = [
			'seo_title'       => [
				'B2B-Landingpage optimieren: Struktur, Proof & CTA',
				'B2B-Landingpage optimieren: Wo Anfragen verloren gehen',
			],
			'seo_description' => [
				'B2B-Landingpages systematisch optimieren: Botschaft, Proof, CTA, Formular und Messung so ordnen, dass Reibung sichtbar und testbar wird.',
				'Ihre B2B-Landingpage bekommt Klicks, aber kaum passende Anfragen? Prüfen Sie Anzeige, Angebot und Formular an einem Beispiel aus der Praxis.',
			],
		];
		foreach ( $snippet as $key => [ $previous, $revised ] ) {
			if ( $previous === get_post_meta( $post_id, $key, true ) && ! update_post_meta( $post_id, $key, $revised, $previous ) ) {
				return;
			}
		}
		update_option( $option_key, $version, false );
		return;
	}

	$new_title     = 'B2B-Landingpage optimieren: Struktur, Proof und CTA systematisch verbessern';
	$legacy_title  = (bool) preg_match(
		'/^B2B-Landingpage optimieren: Das System hinter 8(?:–|-|—)12\s*% Conversion \[2026\]$/u',
		$current_title
	);

	// If an editor has already chosen another title, do not overwrite it.
	if ( ! $legacy_title && $new_title !== $current_title ) {
		return;
	}

	if ( $legacy_title ) {
		$result = wp_update_post(
			[
				'ID'         => $post_id,
				'post_title' => $new_title,
			],
			true
		);

		if ( is_wp_error( $result ) || ! $result ) {
			return;
		}

		update_post_meta( $post_id, 'seo_title', 'B2B-Landingpage optimieren: Struktur, Proof & CTA' );
		update_post_meta(
			$post_id,
			'seo_description',
			'B2B-Landingpages systematisch optimieren: Botschaft, Proof, CTA, Formular und Messung so ordnen, dass Reibung sichtbar und testbar wird.'
		);
	}

	// The Article System routes this post through Conversion &
	// Anfragearchitektur. Keep the underlying WordPress taxonomy consistent so
	// it does not also surface in the Leadökonomie dossier because of historical
	// Solar/Performance category assignments.
	if ( function_exists( 'hu_get_positioned_blog_dossier_taxonomy' ) && function_exists( 'hu_ensure_positioned_blog_dossier_term' ) ) {
		$canonical = hu_get_positioned_blog_dossier_taxonomy();
		if ( ! empty( $canonical['cro'] ) ) {
			$cro_id = hu_ensure_positioned_blog_dossier_term( 'cro', $canonical['cro'], false );
			if ( $cro_id > 0 ) {
				$current_ids   = wp_get_post_terms( $post_id, 'category', [ 'fields' => 'ids' ] );
				$canonical_ids = [];

				foreach ( $canonical as $slug => $data ) {
					$term = get_term_by( 'slug', (string) $slug, 'category' );
					if ( $term instanceof WP_Term ) {
						$canonical_ids[] = (int) $term->term_id;
					}
				}

				if ( ! is_wp_error( $current_ids ) ) {
					// Preserve unknown/editor-owned categories, but allow only CRO among
					// the four canonical dossier terms for this article.
					$kept_ids = array_values(
						array_filter(
							array_map( 'absint', (array) $current_ids ),
							static function( $term_id ) use ( $canonical_ids ) {
								return ! in_array( (int) $term_id, $canonical_ids, true );
							}
						)
					);
					$kept_ids[] = (int) $cro_id;
					$set = wp_set_post_terms( $post_id, array_values( array_unique( $kept_ids ) ), 'category', false );
					if ( is_wp_error( $set ) ) {
						return;
					}
				}
			}
		}
	}

	update_post_meta( $post_id, '_hu_article_content_hygiene_landingpage_version', $version );
	update_option( $option_key, $version, false );
}
add_action( 'init', 'hu_maybe_refresh_landingpage_article_metadata', 44 );

/**
 * Supply a concise introduction only while the editor excerpt is empty.
 * No article body, title, taxonomy or editor-written excerpt is replaced.
 *
 * @return string
 */
function hu_landingpage_article_reader_excerpt() : string {
	return 'Eine B2B-Landingpage muss Angebot, Belege und nächsten Schritt verständlich verbinden. Dieser Artikel zeigt, wie Sie Struktur, Formulare und Messung gemeinsam prüfen und gezielt verbessern.';
}

/** @return void */
function hu_maybe_set_landingpage_article_reader_excerpt() : void {
	if ( wp_installing() || wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}

	$option_key = 'hu_landingpage_article_reader_excerpt_version';
	$version    = '2026-11-01-1';
	if ( (string) get_option( $option_key, '' ) === $version || ! function_exists( 'hu_article_content_hygiene_find_post_id' ) ) {
		return;
	}

	$post_id = hu_article_content_hygiene_find_post_id( 'b2b-landingpage-optimieren' );
	if ( $post_id <= 0 ) {
		return;
	}

	if ( '' === trim( (string) get_post_field( 'post_excerpt', $post_id ) ) ) {
		$result = wp_update_post(
			wp_slash( [ 'ID' => $post_id, 'post_excerpt' => hu_landingpage_article_reader_excerpt() ] ),
			true
		);
		if ( is_wp_error( $result ) || ! $result ) {
			return;
		}
	}

	update_option( $option_key, $version, false );
}
add_action( 'init', 'hu_maybe_set_landingpage_article_reader_excerpt', 45 );

/**
 * Read the reviewed article body from the theme.
 *
 * Unvollstaendig ist die Quelle, wenn ein Baustein fehlt oder der Absatz,
 * an den template-parts/single-reader.php den Hannover-Verweis haengt, nicht
 * genau einmal vorkommt.
 *
 * @return string Empty string when the source is missing or incomplete.
 */
function hu_landingpage_article_source() : string {
	$path = get_stylesheet_directory() . '/assets/content/blog/b2b-landingpage-optimieren.html';

	if ( ! is_readable( $path ) ) {
		return '';
	}

	$content = trim( (string) preg_replace( '/^\s*<!--.*?-->\s*/s', '', (string) file_get_contents( $path ) ) );

	foreach ( [ '[hu_kurz]', '[/hu_quellen]', 'id="praxis"' ] as $needle ) {
		if ( false === strpos( $content, $needle ) ) {
			return '';
		}
	}

	return 1 === substr_count( $content, 'ob sich diese Absichten schon im Einstieg unterscheiden lassen.</p>' ) ? $content : '';
}

/**
 * Whether the stored post is still the body published on 24.11.2026.
 *
 * @param string $content      Raw post content.
 * @param string $modified_gmt Stored post_modified_gmt.
 * @return bool
 */
function hu_landingpage_article_is_previous_body( string $content, string $modified_gmt ) : bool {
	if ( '2026-11-24 02:10:26' !== $modified_gmt || false !== strpos( $content, '[hu_kurz]' ) ) {
		return false;
	}

	// Zwei Saetze der Fassung vom 24.11.2026. Die neue Fassung fuehrt sie weiter
	// und unterscheidet sich durch den Baustein [hu_kurz], der oben geprueft ist.
	$markers = [
		'Ein Formular kann technisch funktionieren und die falsche Frage stellen.',
		'Ein noch unbewerteter Kontakt zählt weder als Erfolg noch als Absage.',
	];

	foreach ( $markers as $marker ) {
		if ( false === strpos( $content, $marker ) ) {
			return false;
		}
	}

	return true;
}

/**
 * Replace the known previous body once. Title, excerpt and SEO fields stay.
 *
 * Die Option wird auch gesetzt, wenn der Beitrag im Editor geaendert wurde:
 * Dieser Zustand aendert sich nicht von selbst. Fehlt der Beitrag oder ist die
 * Quelle unvollstaendig (etwa waehrend eines Deploys), bleibt die Option offen
 * und der naechste Aufruf versucht es erneut.
 *
 * @return void
 */
function hu_maybe_refresh_landingpage_article_body() : void {
	if ( wp_installing() || wp_doing_ajax() || wp_doing_cron() || ! function_exists( 'hu_article_content_hygiene_find_post_id' ) ) {
		return;
	}

	$version    = '2026-12-28-1';
	$option_key = 'hu_landingpage_article_body_version';

	if ( (string) get_option( $option_key, '' ) === $version ) {
		return;
	}

	$post_id = hu_article_content_hygiene_find_post_id( 'b2b-landingpage-optimieren' );
	$source  = hu_landingpage_article_source();

	if ( $post_id <= 0 || '' === $source ) {
		return;
	}

	$stored = (string) get_post_field( 'post_content', $post_id, 'raw' );

	if ( false !== strpos( $stored, '[hu_kurz]' ) && false !== strpos( $stored, 'id="praxis"' ) ) {
		update_option( $option_key, $version, false );
		return;
	}

	if ( ! hu_landingpage_article_is_previous_body( $stored, (string) get_post_field( 'post_modified_gmt', $post_id, 'raw' ) ) ) {
		error_log( '[HU Landingpage-Artikel] Im Editor geändert, nicht ersetzt.' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- einmaliger Hinweis fuer den Betrieb.
		update_option( $option_key, $version, false );
		return;
	}

	$result = wp_update_post( wp_slash( [ 'ID' => $post_id, 'post_content' => $source ] ), true );

	if ( is_wp_error( $result ) || ! $result ) {
		return;
	}

	update_option( $option_key, $version, false );
}
add_action( 'init', 'hu_maybe_refresh_landingpage_article_body', 46 );
