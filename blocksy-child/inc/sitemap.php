<?php
/**
 * Native WordPress-Sitemap: Legacy-Redirect, noindex-Ausschluss, keine Users-Sitemap.
 *
 * Aus functions.php ausgelagert; functions.php laedt nur Module.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// --- 4b. SITEMAP ---
// Die native WordPress-Sitemap (/wp-sitemap.xml) ist aktiv.
// Legacy-Redirect: /sitemap_index.xml (fruehere Plugin-URL) leitet auf die
// native Sitemap weiter, damit externe Backlinks und GSC-Eintraege erhalten bleiben.
add_action(
	'template_redirect',
	function() {
		if ( is_admin() || wp_doing_ajax() ) {
			return;
		}

		$request_uri  = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/';
		$request_path = wp_parse_url( $request_uri, PHP_URL_PATH );
		$request_path = '/' . ltrim( (string) $request_path, '/' );

		if ( '/sitemap_index.xml' !== untrailingslashit( $request_path ) ) {
			return;
		}

		nocache_headers();
		wp_safe_redirect( home_url( '/wp-sitemap.xml' ), 301 );
		exit;
	},
	1
);

// --- 4c. SITEMAP: noindex-Seiten ausschließen ---
// Entfernt Posts aus der Sitemap, die per ACF oder Legacy-Meta als noindex markiert sind.
add_filter( 'wp_sitemaps_posts_query_args', function ( $args, $post_type ) {
	$args['meta_query'] = isset( $args['meta_query'] ) ? $args['meta_query'] : [];

	$args['meta_query'][] = [
		'relation' => 'AND',
		[
			'relation' => 'OR',
			[
				'key'     => 'seo_noindex',
				'compare' => 'NOT EXISTS',
			],
			[
				'key'     => 'seo_noindex',
				'value'   => '1',
				'compare' => '!=',
			],
		],
		[
			'relation' => 'OR',
			[
				'key'     => 'rank_math_robots',
				'compare' => 'NOT EXISTS',
			],
			[
				'key'     => 'rank_math_robots',
				'value'   => 'noindex',
				'compare' => 'NOT LIKE',
			],
		],
	];

	return $args;
}, 10, 2 );

// --- 4d. SITEMAP: lastmod für Seiten, deren Inhalt im Theme liegt ---
/**
 * Datum der letzten inhaltlichen Änderung je Theme-Seite (Slug => Tag).
 *
 * WordPress meldet als lastmod das Speicherdatum im Editor. Bei diesen Seiten
 * rendert das Theme den Inhalt, das Datum bleibt deshalb stehen. filemtime()
 * taugt nicht als Ersatz: Jedes Deployment setzt es für alle Dateien neu.
 *
 * Nur bei sichtbar geändertem Inhalt, Title, Schema oder Links nachziehen,
 * nicht bei reinem CSS. Google wertet lastmod nur aus, wenn es stimmt.
 *
 * @return array<string, string> Slug => Datum (JJJJ-MM-TT). '' ist die Startseite.
 */
function hu_get_template_content_dates(): array {
	return [
		''                                   => '2026-12-24',
		'wordpress-agentur-hannover'         => '2026-12-24',
		'wordpress-wartung'                  => '2026-12-24',
		'woocommerce-agentur-hannover'       => '2026-12-19',
		'webdesign-hannover'                 => '2026-12-19',
		'kontakt'                            => '2026-12-20',
		'hasim-uener'                        => '2026-12-20',
		'whitelabel-retainer'                => '2026-12-24',
		'performance-marketing'              => '2027-01-01',
		'technisches-seo-wordpress'          => '2027-01-01',
		'online-marketing-freelancer'        => '2026-12-29',
		'landingpage-erstellen-lassen'       => '2026-12-25',
		'ga4-tracking-setup'                 => '2026-12-24',
		'server-side-tracking-b2b'           => '2026-12-24',
		'wordpress-website-erstellen-lassen'  => '2026-12-24',
		'meta-ads-solar-betreuung'           => '2026-12-24',
		'conversion-optimierung'             => '2026-12-22',
		'referenzen'                         => '2026-12-16',
		'solar-waermepumpen-leadgenerierung' => '2026-12-22',
	];
}

/**
 * Hebt lastmod auf das Theme-Datum an, wenn es jünger als das Editordatum ist.
 *
 * @param array<string, mixed> $entry Sitemap-Eintrag.
 * @param WP_Post              $post  Beitrag oder Seite.
 * @return array<string, mixed>
 */
function hu_filter_sitemap_template_lastmod( $entry, $post ) {
	if ( 'page' !== $post->post_type ) {
		return $entry;
	}

	$is_front = (int) get_option( 'page_on_front' ) === (int) $post->ID;
	$date     = hu_get_template_content_dates()[ $is_front ? '' : $post->post_name ] ?? '';

	if ( '' === $date ) {
		return $entry;
	}

	$current = isset( $entry['lastmod'] ) ? substr( (string) $entry['lastmod'], 0, 10 ) : '';
	if ( $date > $current ) {
		$entry['lastmod'] = $date;
	}

	return $entry;
}
add_filter( 'wp_sitemaps_posts_entry', 'hu_filter_sitemap_template_lastmod', 10, 2 );

// --- 4e. SITEMAP: lastmod im Sitemap-Index ---
/**
 * Jüngstes lastmod einer Sitemap, unverändert im Format des Eintrags.
 *
 * @param array<int, array<string, mixed>> $url_list Einträge einer Sitemap.
 * @return string Leer, wenn kein Eintrag ein Datum hat.
 */
function hu_get_latest_sitemap_lastmod( array $url_list ): string {
	$latest      = '';
	$latest_time = 0;

	foreach ( $url_list as $entry ) {
		$lastmod = (string) ( $entry['lastmod'] ?? '' );
		$time    = '' === $lastmod ? 0 : (int) strtotime( $lastmod );
		if ( $time > $latest_time ) {
			$latest      = $lastmod;
			$latest_time = $time;
		}
	}

	return $latest;
}

/**
 * Nennt im Sitemap-Index, wann sich eine Teil-Sitemap zuletzt geändert hat.
 *
 * WordPress lässt das Datum dort weg. Google holt den Index fast täglich, die
 * Teil-Sitemaps aber nur alle paar Tage; das Datum zeigt, welche neu ist.
 *
 * @param array<string, mixed> $entry          Eintrag im Sitemap-Index.
 * @param string               $object_type    Objekttyp der Sitemap.
 * @param string               $object_subtype Beitragstyp.
 * @param int                  $page           Seitennummer der Sitemap.
 * @return array<string, mixed>
 */
function hu_filter_sitemap_index_lastmod( $entry, $object_type, $object_subtype, $page ) {
	if ( 'post' !== $object_type ) {
		return $entry;
	}

	$provider = wp_get_sitemap_providers()['posts'] ?? null;
	if ( ! $provider ) {
		return $entry;
	}

	$lastmod = hu_get_latest_sitemap_lastmod( $provider->get_url_list( (int) $page, (string) $object_subtype ) );
	if ( '' !== $lastmod ) {
		$entry['lastmod'] = $lastmod;
	}

	return $entry;
}
add_filter( 'wp_sitemaps_index_entry', 'hu_filter_sitemap_index_lastmod', 10, 4 );

// Entferne die native Users-Sitemap (z.B. /wp-sitemap-users-1.xml).
// Gründe: die Seite ist eine persönliche Autoren-/User-Seite ("Über mich")
// und soll nicht als eigenständige Sitemap-Quelle ausgegeben werden.
// Wir versuchen hier robust zwei Ebenen: den Sitemap-Provider entfernen
// und zusätzlich direkte Anfragen an die Users-Sitemap mit 410 beantworten.
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	if ( 'users' === $name ) {
		return false;
	}

	return $provider;
}, 10, 2 );

add_filter( 'wp_sitemaps_register_providers', function ( $providers ) {
	if ( isset( $providers['users'] ) ) {
		unset( $providers['users'] );
	}

	return $providers;
} );

// Fallback: blockiere direkte Aufrufe an die users-Sitemap (sicherheits-/hygienegrund).
add_action( 'template_redirect', function() {
	if ( ! isset( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}

	$request_path = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
	$request_path = '/' . ltrim( (string) $request_path, '/' );

	if ( preg_match( '#^/wp-sitemap-users(?:-\d+)?\.xml$#', untrailingslashit( $request_path ) ) ) {
		// Gone — signalisiert Crawlern, dass die Ressource nicht (mehr) existiert.
		status_header( 410 );
		nocache_headers();
		exit;
	}
}, 0 );
