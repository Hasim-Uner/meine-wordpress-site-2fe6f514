<?php
/**
 * Seitencache des Hosters nach jedem Deploy leeren.
 *
 * Vor PHP liegt der Varnish von Raidboxes. Er weiß nichts von einem neuen
 * Theme-Stand und lieferte alte Seiten bis zu zwei Tage lang weiter aus.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const HU_SEITENCACHE_OPTION = 'hu_seitencache_geleert';

/**
 * Den ganzen Seitencache leeren, mit der Funktion aus dem Raidboxes-Plugin.
 *
 * @return string `geleert`, `funktion_fehlt` oder `fehler`.
 */
function hu_seitencache_leeren() {
	$klasse = 'RaidboxesNginxCacheFunctions';
	if ( ! class_exists( $klasse ) ) {
		return 'funktion_fehlt';
	}

	try {
		( new $klasse() )->purge_cache();
	} catch ( \Throwable $fehler ) {
		return 'fehler';
	}

	return 'geleert';
}

/**
 * Leeren und das Ergebnis zum laufenden Theme-Stand festhalten.
 *
 * @return void
 */
function hu_seitencache_leeren_und_merken() {
	update_option(
		HU_SEITENCACHE_OPTION,
		[
			'stand'    => nexus_get_deploy_marker_sha(),
			'ergebnis' => hu_seitencache_leeren(),
			'zeit'     => time(),
		],
		true
	);
}
add_action( 'hu_seitencache_nachlauf', 'hu_seitencache_leeren_und_merken' );

/**
 * Einmal je Deploy leeren.
 *
 * Der Marker liegt als erste Datei auf dem Server, der Rest folgt in den
 * Sekunden danach. Deshalb die Wartezeit und der zweite Lauf: Sonst landet
 * eine Seite aus halb übertragenen Dateien frisch im Cache.
 *
 * @return void
 */
function hu_seitencache_nach_deploy() {
	if ( wp_installing() || wp_doing_ajax() ) {
		return;
	}

	$stand = nexus_get_deploy_marker_sha();
	$letzt = get_option( HU_SEITENCACHE_OPTION );
	if ( '' === $stand || ( is_array( $letzt ) && ( $letzt['stand'] ?? '' ) === $stand ) ) {
		return;
	}

	if ( time() - nexus_get_deploy_proof()['deployed_at'] < 20 ) {
		return;
	}

	hu_seitencache_leeren_und_merken();
	wp_schedule_single_event( time() + 2 * MINUTE_IN_SECONDS, 'hu_seitencache_nachlauf' );
}
// Nach Seitenanlage (99) und Titelbildern (100), damit deren Ergebnis im Cache landet.
add_action( 'init', 'hu_seitencache_nach_deploy', 200 );

add_action( 'rest_api_init', 'hu_seitencache_status_route' );
/**
 * Öffentlicher Stand für die Prüfung nach dem Deploy (site-operations).
 *
 * @return void
 */
function hu_seitencache_status_route() {
	register_rest_route(
		'nexus/v1',
		'/seitencache',
		[
			'methods'             => 'GET',
			'permission_callback' => '__return_true',
			'callback'            => static function () {
				nocache_headers();
				$letzt = get_option( HU_SEITENCACHE_OPTION );

				return is_array( $letzt ) ? $letzt : [ 'ergebnis' => 'noch_nie' ];
			},
		]
	);
}
