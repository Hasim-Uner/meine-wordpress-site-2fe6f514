<?php
/**
 * Flow Motion: Bewegung und Feinschliff als letzte Schicht auf allen Seiten.
 *
 * Haengt an einer Body-Klasse. Seiten in einer laufenden SEO-Messung bekommen
 * sie erst nach ihrem Fenster; die Stichtage stehen in footer-uebergang.php.
 * Entfaellt jenes Modul, entfaellt hier nur die Abfrage.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @return bool
 */
function hu_flow_aktiv() {
	return ! hu_footer_ist_bisher( hu_weg_kennung() );
}

/**
 * @param string[] $classes Body-Klassen.
 * @return string[]
 */
function hu_flow_body_class( $classes ) {
	if ( hu_flow_aktiv() ) {
		$classes[] = 'hu-flow';
	}
	return $classes;
}
add_filter( 'body_class', 'hu_flow_body_class' );

/**
 * Nach weg.css laden (Prioritaet 120).
 *
 * @return void
 */
function hu_flow_assets() {
	if ( ! hu_flow_aktiv() || ! wp_style_is( 'nexus-system-css', 'enqueued' ) ) {
		return;
	}
	hu_enqueue_css( 'hu-flow-motion', 'flow-motion.css', [ 'nexus-system-css' ] );
	hu_enqueue_js( 'hu-begleiter', 'begleiter.js' );
	if ( hu_weg_aktuell() && 'kontakt' !== hu_weg_kennung() ) {
		hu_enqueue_js( 'hu-flow-szenen', 'flow-szenen.js' );
	}
	if ( hu_weg_aktuell() && ! hu_weg_motiv() && 'kontakt' !== hu_weg_kennung() ) {
		hu_enqueue_js( 'hu-weg-saite', 'weg-saite.js' );
	}
}
add_action( 'wp_enqueue_scripts', 'hu_flow_assets', 130 );
