<?php
/**
 * One-time body replacement for the Core Web Vitals article.
 *
 * Der Beitrag /core-web-vitals-wachstum-seo-und-roas/ gehoert dem Editor.
 * Dieses Modul uebernimmt genau einmal die gepruefte Fassung aus
 * assets/content/blog/core-web-vitals-wachstum-seo-und-roas.html und legt
 * den Vorspann dazu ab. Danach wird der Beitrag wieder im Editor gepflegt.
 *
 * Ersetzt wird nur der bekannte Stand vom 07.10.2026: unveraendertes
 * Aenderungsdatum und die Anker der alten Gliederung. Jede Aenderung im
 * Editor seither laesst den Beitrag unberuehrt. Titel und SEO-Titel bleiben;
 * die Meta-Description steht in inc/seo-meta.php.
 *
 * Das FAQ-Schema bleibt: Die alte Fassung lieferte es ueber <details>, die
 * neue fuehrt die drei Fragen als Ueberschriften und schaltet dafuer
 * enable_faq_schema ein (inc/org-schema.php).
 *
 * Rueckweg: wp_update_post() legt eine Revision an. Die Fassung vom
 * 07.10.2026 laesst sich im Editor unter „Revisionen“ wiederherstellen.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Version of the reviewed body. Counts up with every new reviewed body.
 *
 * @return string
 */
function hu_core_web_vitals_article_version() : string {
	return '2026-12-28-1';
}

/**
 * Excerpt shown as the reader's lead and in listings.
 *
 * @return string
 */
function hu_core_web_vitals_article_excerpt() : string {
	return 'Ein roter PageSpeed-Wert ist noch kein Problem und ein grüner kein Beweis. Was die drei Google-Werte messen, wann Tempo Anfragen kostet und in welcher Reihenfolge sich Optimieren in WordPress lohnt.';
}

/**
 * Read the reviewed article body from the theme.
 *
 * Unvollstaendig ist die Quelle, wenn ein Baustein fehlt oder der Absatz,
 * an den template-parts/single-reader.php den Hannover-Verweis haengt, nicht
 * genau einmal vorkommt.
 *
 * @return string Empty string when the source is missing or incomplete.
 */
function hu_core_web_vitals_article_source() : string {
	$path = get_stylesheet_directory() . '/assets/content/blog/core-web-vitals-wachstum-seo-und-roas.html';

	if ( ! is_readable( $path ) ) {
		return '';
	}

	$content = trim( (string) preg_replace( '/^\s*<!--.*?-->\s*/s', '', (string) file_get_contents( $path ) ) );

	foreach ( [ '[hu_kurz]', '[/hu_quellen]', 'id="messwerte"' ] as $needle ) {
		if ( false === strpos( $content, $needle ) ) {
			return '';
		}
	}

	return 1 === substr_count( $content, 'bevor Plugins oder Hosting gewechselt werden.</p>' ) ? $content : '';
}

/**
 * Whether the stored post is still the body published on 07.10.2026.
 *
 * @param string $content      Raw post content.
 * @param string $modified_gmt Stored post_modified_gmt.
 * @return bool
 */
function hu_core_web_vitals_article_is_previous_body( string $content, string $modified_gmt ) : bool {
	if ( '2026-10-06 22:49:02' !== $modified_gmt ) {
		return false;
	}

	// Alle drei Stellen hat inc/article-content-hygiene-cwv.php am 07.10.2026 geschrieben.
	$markers = [
		'<h2 id="warum-ladezeit-geld-ist">Warum Ladezeit geschäftlich relevant sein kann</h2>',
		'<h3>Performance und Conversion sauber messen</h3>',
		'<p>Viele WordPress-Performance-Probleme liegen in denselben technischen Bereichen.',
	];

	foreach ( $markers as $marker ) {
		if ( false === strpos( $content, $marker ) ) {
			return false;
		}
	}

	return true;
}

/**
 * Replace the known previous body once.
 *
 * Die Option wird auch gesetzt, wenn der Beitrag im Editor geaendert wurde:
 * Dieser Zustand aendert sich nicht von selbst, eine Pruefung bei jedem
 * Aufruf waere nutzlos. Fehlt dagegen der Beitrag oder ist die Quelle
 * unvollstaendig (etwa waehrend eines Deploys), bleibt die Option offen und
 * der naechste Aufruf versucht es erneut.
 *
 * @return void
 */
function hu_maybe_refresh_core_web_vitals_article() : void {
	if ( wp_installing() || wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}

	$version    = hu_core_web_vitals_article_version();
	$option_key = 'hu_core_web_vitals_article_version';

	if ( (string) get_option( $option_key, '' ) === $version ) {
		return;
	}

	$post_id = hu_article_content_hygiene_find_post_id( 'core-web-vitals-wachstum-seo-und-roas' );
	$source  = hu_core_web_vitals_article_source();

	if ( $post_id <= 0 || '' === $source ) {
		return;
	}

	$stored = (string) get_post_field( 'post_content', $post_id, 'raw' );

	if ( false !== strpos( $stored, 'id="messwerte"' ) && false !== strpos( $stored, '[hu_kurz]' ) ) {
		update_option( $option_key, $version, false );
		return;
	}

	if ( ! hu_core_web_vitals_article_is_previous_body( $stored, (string) get_post_field( 'post_modified_gmt', $post_id, 'raw' ) ) ) {
		error_log( '[HU Core Web Vitals] Im Editor geändert, nicht ersetzt.' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- einmaliger Hinweis fuer den Betrieb.
		update_option( $option_key, $version, false );
		return;
	}

	$result = wp_update_post(
		wp_slash(
			[
				'ID'           => $post_id,
				'post_excerpt' => hu_core_web_vitals_article_excerpt(),
				'post_content' => $source,
				// Vor save_post gesetzt: Die bisherige Fassung trug ihr FAQ-Schema ueber
				// <details>, die neue fuehrt die drei Fragen als Ueberschriften.
				'meta_input'   => [
					'enable_faq_schema'  => '1',
					'_enable_faq_schema' => 'field_enable_faq_schema',
				],
			]
		),
		true
	);

	if ( is_wp_error( $result ) || ! $result ) {
		return;
	}

	update_option( $option_key, $version, false );
}
add_action( 'init', 'hu_maybe_refresh_core_web_vitals_article', 43 );
