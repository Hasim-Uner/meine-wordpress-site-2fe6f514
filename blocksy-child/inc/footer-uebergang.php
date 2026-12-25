<?php
/**
 * Uebergang zum neuen Fuss.
 *
 * Seiten in einer laufenden SEO-Messung behalten den bisherigen Fuss bis zum
 * Ende ihres Fensters und wechseln am Folgetag von selbst. Verlaengert sich ein
 * Fenster, genuegt das Datum hier. Nach dem letzten Stichtag entfallen dieses
 * Modul, template-parts/site-footer-bisher.php und die Regeln in system.css,
 * die nur ohne .fuss--strecke greifen.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Pfad ohne Schraegstriche => letzter Tag (Ortszeit) mit dem bisherigen Fuss.
 *
 * @return array<string, string>
 */
function hu_footer_bisher_bis() {
	return [
		'wordpress-agentur-hannover'   => '2027-01-03',
		'aroundhome-solar-einordnung'  => '2027-01-03',
		'woocommerce-agentur-hannover' => '2027-01-12',
		'wordpress-wartung'            => '2027-01-23',
		'wordpress-wartung-kosten'     => '2027-01-23',
	];
}

/**
 * Ob die Route heute noch den bisherigen Fuss zeigt.
 *
 * @param string $path  Pfad der Anfrage.
 * @param string $today Datum als Y-m-d, leer fuer heute.
 * @return bool
 */
function hu_footer_ist_bisher( $path, $today = '' ) {
	$segments = explode( '/', trim( (string) $path, '/' ) );
	$last_day = hu_footer_bisher_bis()[ (string) end( $segments ) ] ?? '';

	return '' !== $last_day && ( '' !== $today ? $today : wp_date( 'Y-m-d' ) ) <= $last_day;
}

/**
 * Verzeichnis in der frueheren Gruppierung, mit den Eintraegen des Contracts.
 *
 * @param array<int, array<string, mixed>> $directory Gruppen des neuen Fusses.
 * @return array<int, array<string, mixed>>
 */
function hu_footer_bisher_verzeichnis( array $directory ) {
	$items  = array_column( array_merge( ...array_column( $directory, 'items' ) ), null, 'track' );
	$groups = [
		[ 'website', 'Website & WordPress', [ 'website_offer', 'shop', 'landingpage', 'takeover', 'maintenance', 'technical_seo', 'webdesign_local', 'agentur_local' ] ],
		[ 'messung', 'Messung & Conversion', [ 'tracking', 'server_side_tracking', 'conversion', 'performance_marketing' ] ],
		[ 'belege', 'Profil & Belege', [ 'about', 'references', 'case_study_proof', 'insights', 'glossary' ] ],
		[ 'solar', 'Solar & Wärmepumpe', [ 'energy', 'meta_ads_solar' ] ],
	];

	return array_map(
		static function ( $group ) use ( $items ) {
			return [
				'key'   => $group[0],
				'title' => $group[1],
				'items' => array_map(
					static function ( $key ) use ( $items ) {
						return $items[ 'cta_footer_nav_' . $key ];
					},
					$group[2]
				),
			];
		},
		$groups
	);
}
