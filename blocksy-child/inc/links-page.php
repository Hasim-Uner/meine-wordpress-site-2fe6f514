<?php
/**
 * Verteilerseite /links/ für das Instagram-Profil, ohne Seitenanlage im Editor.
 *
 * Eigenständiges, schnelles Dokument ohne Theme-Rahmen, ohne Messung und ohne Cookies.
 * Trennt die Dokus (YouTube, TikTok) von der beruflichen Arbeit. Steht nicht im Menü,
 * nicht in der Sitemap und auf noindex.
 *
 * @package Blocksy_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Ziele der Seite. TikTok heißt bis zur Umbenennung des Kontos noch „machtfrage“.
 *
 * @return array<string, string>
 */
function hu_links_page_targets() {
	$campaign = [
		'utm_source'   => 'instagram',
		'utm_campaign' => 'linkseite',
	];

	return [
		'youtube'     => 'https://www.youtube.com/@freiheitsgrad',
		'tiktok'      => 'https://www.tiktok.com/@machtfrage',
		'website'     => add_query_arg( $campaign, home_url( '/' ) ),
		'projekt'     => add_query_arg( [ 'type' => 'project' ] + $campaign, home_url( '/kontakt/' ) ),
		'mail'        => 'mailto:kontakt@hasimuener.de?subject=' . rawurlencode( 'Zu deinen Dokus' ),
		'impressum'   => home_url( '/impressum/' ),
		'datenschutz' => home_url( '/datenschutz/' ),
	];
}

/**
 * Neuester Film. Bis zur Veröffentlichung führt das Bild zum Kanal, danach zum Film.
 *
 * @param int $now Zeitpunkt der Anfrage.
 * @return array{url:string, titel:string, hinweis:string}
 */
function hu_links_page_film( $now ) {
	$online = $now >= gmmktime( 17, 0, 0, 12, 28, 2026 ); // 18 Uhr in Berlin.

	return [
		'url'     => $online ? 'https://youtu.be/c6uvSiwcbv0' : hu_links_page_targets()['youtube'],
		'titel'   => 'KI nimmt dir die Arbeit ab. Was bleibt dann von dir?',
		'hinweis' => $online ? 'Der neueste Film, 13 Minuten' : 'Neuer Film ab Montag, 28. Dezember, 18 Uhr',
	];
}

/**
 * Nur die freie Adresse übernehmen. Eine im Editor angelegte Seite behält Vorrang.
 *
 * @param bool     $preempt Bisheriges Ergebnis.
 * @param WP_Query $query   Hauptabfrage.
 * @return bool
 */
function hu_prepare_links_page( $preempt, $query ) {
	if ( false !== $preempt || is_admin() || wp_doing_ajax() || ! empty( $query->posts )
		|| ! in_array( $_SERVER['REQUEST_METHOD'] ?? '', [ 'GET', 'HEAD' ], true )
		|| nexus_get_current_request_path() !== wp_parse_url( home_url( '/links/' ), PHP_URL_PATH )
		|| get_page_by_path( 'links' ) ) {
		return $preempt;
	}

	$query->is_404      = false;
	$query->is_home     = false;
	$query->is_page     = true;
	$query->is_singular = true;
	$query->set( 'pagename', 'links' );
	unset( $query->query['error'], $query->query_vars['error'] );

	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
	status_header( 200 );
	nocache_headers();
	header( 'X-Robots-Tag: noindex, follow', true );
	add_filter( 'redirect_canonical', '__return_false' );
	add_filter( 'template_include', 'hu_links_page_template', 99 );
	return true;
}
add_filter( 'pre_handle_404', 'hu_prepare_links_page', 10, 2 );

/** @return string */
function hu_links_page_template() {
	return get_stylesheet_directory() . '/template-links.php';
}
