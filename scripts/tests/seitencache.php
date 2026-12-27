<?php
/** Prüft inc/seitencache.php: einmal je Deploy leeren, erst nach dem Hochladen, Fehler festhalten. */
define( 'ABSPATH', __DIR__ . '/' );
define( 'MINUTE_IN_SECONDS', 60 );
function add_action() {}
function wp_installing() { return false; }
function wp_doing_ajax() { return false; }
function get_option( $name ) { return $GLOBALS['optionen'][ $name ] ?? false; }
function update_option( $name, $wert ) { $GLOBALS['optionen'][ $name ] = $wert; return true; }
function wp_schedule_single_event( $zeit, $hook ) { $GLOBALS['termine'][] = $hook; return true; }
function nexus_get_deploy_marker_sha() { return $GLOBALS['stand']; }
function nexus_get_deploy_proof() { return [ 'deployed_at' => $GLOBALS['deployed_at'] ]; }
require __DIR__ . '/../../blocksy-child/inc/seitencache.php';

function pruefe( $ok, $text ) { if ( ! $ok ) { throw new RuntimeException( $text ); } echo "PASS $text\n"; }
function ergebnis() { return $GLOBALS['optionen'][ HU_SEITENCACHE_OPTION ]['ergebnis'] ?? ''; }

$GLOBALS['optionen'] = $GLOBALS['termine'] = [];
$GLOBALS['leerungen'] = 0;
$GLOBALS['stand']       = '';
$GLOBALS['deployed_at'] = time() - 60;
hu_seitencache_nach_deploy();
pruefe( [] === $GLOBALS['optionen'], 'ohne Deploy-Marker passiert nichts' );

$GLOBALS['stand'] = 'abc1234';
hu_seitencache_nach_deploy();
pruefe( 'funktion_fehlt' === ergebnis(), 'fehlende Funktion des Hosters wird festgehalten' );

// eval, weil PHP die Klasse sonst schon vor dem ersten Fall kennt.
eval( 'class RaidboxesNginxCacheFunctions {
	public function purge_cache() {
		++$GLOBALS["leerungen"];
		if ( ! empty( $GLOBALS["wirft"] ) ) { throw new Error( "kaputt" ); }
	}
}' );
$GLOBALS['stand']       = 'def5678';
$GLOBALS['deployed_at'] = time() - 5;
hu_seitencache_nach_deploy();
pruefe( 0 === $GLOBALS['leerungen'], 'während des Hochladens wird nicht geleert' );

$GLOBALS['deployed_at'] = time() - 30;
$GLOBALS['termine']     = [];
hu_seitencache_nach_deploy();
hu_seitencache_nach_deploy();
pruefe( 1 === $GLOBALS['leerungen'] && 'geleert' === ergebnis(), 'je Deploy genau einmal geleert' );
pruefe( [ 'hu_seitencache_nachlauf' ] === $GLOBALS['termine'], 'zweiter Lauf ist eingeplant' );

$GLOBALS['wirft'] = true;
$GLOBALS['stand'] = '0123abc';
hu_seitencache_nach_deploy();
pruefe( 'fehler' === ergebnis(), 'ein Fehler des Hosters bricht die Seite nicht ab' );
echo "OK seitencache\n";
