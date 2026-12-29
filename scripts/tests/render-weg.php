<?php
/**
 * Streckenplan mit Leselinie und Flow Motion, ohne WordPress.
 * Aufruf: php render-weg.php <pfad> [Y-m-d]
 */
define( 'ABSPATH', __DIR__ );
$GLOBALS['hu_test_route'] = trim( $argv[1] ?? '/', '/' );
$GLOBALS['hu_test_today'] = $argv[2] ?? '2027-02-01';
$_SERVER['REQUEST_URI']   = '/' . $GLOBALS['hu_test_route'] . '/';
$GLOBALS['hu_test_files'] = [ 'css/system.css' ];

function add_action() {}
function add_filter() {}
function is_front_page() { return '' === $GLOBALS['hu_test_route']; }
function wp_parse_url( $url, $part ) { return parse_url( $url, $part ); }
function wp_date() { return $GLOBALS['hu_test_today']; }
function wp_style_is() { return true; }
function esc_attr( $text ) { return htmlspecialchars( (string) $text, ENT_QUOTES ); }
function esc_html( $text ) { return htmlspecialchars( (string) $text, ENT_QUOTES ); }
function hu_enqueue_css( $handle, $file ) { $GLOBALS['hu_test_files'][] = 'css/' . $file; }
function hu_enqueue_js( $handle, $file ) { $GLOBALS['hu_test_files'][] = 'js/' . $file; }

$inc = dirname( __DIR__, 2 ) . '/blocksy-child/inc/';
require $inc . 'weg.php';
require $inc . 'footer-uebergang.php';
require $inc . 'flow-motion.php';

hu_weg_assets();
hu_flow_assets();
$classes = implode( ' ', hu_flow_body_class( hu_weg_body_class( [] ) ) );

echo '<!doctype html><html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Weg</title>';
foreach ( $GLOBALS['hu_test_files'] as $file ) {
	echo str_ends_with( $file, '.css' )
		? '<link rel="stylesheet" href="/' . $file . '">'
		: '<script defer src="/' . $file . '"></script>';
}
echo '</head><body class="' . $classes . '">';
hu_weg_plan();
echo '<main id="main" class="doku"><section style="min-height:700px"><h1>Kopf</h1></section>';
foreach ( [ 'Eins', 'Zwei', 'Anfrage' ] as $title ) {
	echo '<section style="min-height:700px"><h2>' . $title . '</h2></section>';
}
echo '<section style="min-height:700px"><a class="tun" href="/kontakt/">Anfragen</a> <p><a class="textlink" href="/blog/">Weiter</a></p><p><a class="textlink" href="https://example.org/">Hinaus</a></p><p><a class="textlink" href="#%E0%A4%A">Kaputt</a></p><p><a class="textlink" href="/pfeil/">Preise <span aria-hidden="true">→</span></a></p><p><a class="textlink" href="https://example.com/">Code ↗ <span class="nur-vorlesen">(neues Fenster)</span></a></p><p>Ein Satz mit <a href="/satz/">Link</a> darin.</p>';
echo '<details><summary>Frage</summary><p>Antwort</p></details><form><input aria-label="Name"></form></section>';
echo '<section style="min-height:900px"><figure class="st-messtafel">';
foreach ( [ [ 'Vorher 7 Orte', 150, 1 ], [ 'Ab Monat 3', 22, 0.15 ] ] as [ $satz, $wert, $anteil ] ) {
	echo '<div class="st-vergleich"><div class="st-vergleich__kopf"><strong><span class="nur-vorlesen">' . $satz . ' </span>' . $wert . '&nbsp;€</strong></div><div class="st-balken"><i style="display:block;height:9px;transform:scaleX(' . $anteil . ');--st-anteil:' . $anteil . '"></i></div></div>';
}
echo '</figure><ol class="wl-ablauf">' . str_repeat( '<li style="min-height:60px"><span style="display:block;width:30px;height:30px;border-radius:50%">1</span></li>', 3 ) . '</ol></section>';
echo '</main></body></html>';
