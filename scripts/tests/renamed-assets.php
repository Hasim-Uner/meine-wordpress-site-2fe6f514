<?php
/** Prüft, dass jeder am 2026-12-26 umbenannte Dateiname auf eine vorhandene Datei führt. */
define( 'ABSPATH', __DIR__ . '/' );
function add_action() {}
function add_filter() {}
function get_stylesheet_directory() { return dirname( __DIR__, 2 ) . '/blocksy-child'; }
require __DIR__ . '/../../blocksy-child/inc/helpers-redirects.php';

$alt = [
	'brand/favicon-copper.svg',
	'brand/favicon-dark.svg',
	'img/anfragestrecke-og.png',
	'img/blog/agentic-coding-hero.png',
	'img/blog/agentic-coding-schlussstein.webp',
	'img/blog/aroundhome-kosten-handwerker.webp',
	'img/blog/b2b-landingpage-anfrageweg.webp',
	'img/blog/checkfox-vertragscheck-solar.webp',
	'img/blog/core-web-vitals-wordpress.webp',
	'img/blog/daa-photovoltaik-leads.webp',
	'img/blog/leadfluss-videomarketing-solar.webp',
	'img/blog/meta-ads-b2b-fuenf-kampagnen.webp',
	'img/blog/owned-leads-eigener-anfrageweg.webp',
	'img/blog/photovoltaik-leads-kaufen-alternative-hero.png',
	'img/blog/ratgeber/agentic-coding-schlussstein-640.webp',
	'img/blog/ratgeber/agentic-coding-schlussstein-960.webp',
	'img/blog/ratgeber/website-keine-anfragen-rinne-640.webp',
	'img/blog/ratgeber/website-keine-anfragen-rinne-960.webp',
	'img/blog/ratgeber/website-relaunch-tragende-steine-640.webp',
	'img/blog/ratgeber/website-relaunch-tragende-steine-960.webp',
	'img/blog/ratgeber/wordpress-projekte-auslagern-passstueck-640.webp',
	'img/blog/ratgeber/wordpress-projekte-auslagern-passstueck-960.webp',
	'img/blog/server-side-gtm-paralleltest.webp',
	'img/blog/solar-leads-vom-lead-zum-auftrag.webp',
	'img/blog/technisches-seo-website-fundament.webp',
	'img/blog/wattfox-leads-solarteure.webp',
	'img/blog/website-keine-anfragen-rinne.webp',
	'img/blog/website-relaunch-hero-v2.png',
	'img/blog/website-relaunch-tragende-steine.webp',
	'img/blog/website-sichtbarkeit-keine-anfragen.webp',
	'img/blog/wordpress-projekte-auslagern-passstueck.webp',
	'img/blog/wordpress-ttfb-server-antwortzeit.webp',
	'img/blog/wordpress-wartung-kosten-hero.png',
	'img/fallstudie-og.jpg',
	'img/links/film.webp',
	'img/links/grad-auge.webp',
	'img/links/grad-ring.webp',
	'video/blog/agentic-coding-schlussstein.mp4',
	'video/blog/website-keine-anfragen-rinne.mp4',
	'video/blog/website-relaunch-tragende-steine.mp4',
	'video/blog/wordpress-projekte-auslagern-passstueck.mp4',
];
foreach ( $alt as $datei ) {
	$neu = hu_get_renamed_asset( $datei );
	if ( '' === $neu || $neu === $datei || pathinfo( $neu, PATHINFO_EXTENSION ) !== pathinfo( $datei, PATHINFO_EXTENSION ) ) {
		throw new RuntimeException( "$datei: kein Ziel, erhalten '$neu'" );
	}
}
foreach ( [ 'img/gibt-es-nicht.png', 'img/links/film-butter.webp', 'img/../brand/favicon-dark.svg', 'css/system.css', '' ] as $datei ) {
	if ( '' !== hu_get_renamed_asset( $datei ) ) {
		throw new RuntimeException( "$datei: darf nicht weiterleiten" );
	}
}
echo 'PASS ' . count( $alt ) . " umbenannte Dateien fuehren auf ihr Ziel\n";
