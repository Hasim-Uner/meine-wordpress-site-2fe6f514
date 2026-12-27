<?php
/** Prüft inc/seitencache.php: einmal je Deploy leeren, erst nach dem Hochladen, Fehler festhalten. */
define( 'ABSPATH', __DIR__ . '/' );
define( 'MINUTE_IN_SECONDS', 60 );
function add_action( $hook, $funktion ) { $GLOBALS['hooks'][ $hook ] = $funktion; }
function remove_action( $hook ) { unset( $GLOBALS['hooks'][ $hook ] ); }
function home_url( $pfad = '' ) { return 'https://hasimuener.de' . $pfad; }
function wp_remote_retrieve_response_code( $antwort ) { return $antwort['code'] ?? ''; }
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

/** Verhält sich wie das Must-Use-Plugin von Raidboxes. */
class CachePlugin {
	public function execute_purge() {}
	public static function purge_url( $url ) {
		$GLOBALS['adressen'][] = $url;
		++$GLOBALS['leerungen'];
		if ( 'wirft' === $GLOBALS['antwort'] ) { throw new Error( 'kaputt' ); }
		if ( $GLOBALS['antwort'] ) { $GLOBALS['hooks']['after_purge_url']( $url, $url, [ 'code' => $GLOBALS['antwort'] ] ); }
	}
}
$GLOBALS['wp_filter']['shutdown'] = (object) [ 'callbacks' => [
	1  => [ [ 'function' => 'wp_ob_end_flush_all' ], [ 'function' => static function () {} ] ],
	10 => [ [ 'function' => [ new CachePlugin(), 'execute_purge' ] ] ],
] ];
$GLOBALS['antwort'] = 200;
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

pruefe( [ 'https://hasimuener.de/?vhp-regex' ] === $GLOBALS['adressen'], 'geleert wird der ganze Cache' );
pruefe( ! isset( $GLOBALS['hooks']['after_purge_url'] ), 'die Prüfung der Antwort bleibt nicht hängen' );

foreach ( [ [ 405, 'antwort_405' ], [ 0, 'unbestaetigt' ], [ 'wirft', 'fehler' ] ] as $nummer => [ $antwort, $erwartet ] ) {
	$GLOBALS['antwort'] = $antwort;
	$GLOBALS['stand']   = '0123abc' . $nummer;
	hu_seitencache_nach_deploy();
	pruefe( $erwartet === ergebnis(), "ohne Bestätigung kein Erfolg: $erwartet" );
}
echo "OK seitencache\n";
