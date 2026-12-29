<?php
/** Render the actual contact template for controller tests without booting WP. */
// The short form exists only with the assessment switched back on;
// 'assessment_closed' follows the same old link with the canon default.
if ( 'assessment' === ( $argv[1] ?? '' ) ) define( 'HU_EXPERIMENT_ERSTEINSCHAETZUNG', true );
require __DIR__ . '/intake-wordpress-doubles.php';
require __DIR__ . '/../../blocksy-child/inc/canon/messaging-canon.php';
require __DIR__ . '/../../blocksy-child/inc/canon/pricing-canon.php';
require __DIR__ . '/../../blocksy-child/inc/fahrplan.php';
require __DIR__ . '/../../blocksy-child/inc/contact-page.php';
require __DIR__ . '/../../blocksy-child/inc/crm.php';
require __DIR__ . '/../../blocksy-child/inc/review-crm.php';
function get_header() {}
function get_stylesheet_directory_uri() { return home_url( '/wp-content/themes/blocksy-child' ); }
function get_footer() {}
function rest_url( $path ) { return home_url( '/wp-json/' . $path ); }
function selected( $left, $right ) { if ( (string) $left === (string) $right ) echo 'selected'; }
$_GET = ( $argv[1] ?? '' ) === 'assessment' ? [ 'focus' => 'ersteinschaetzung' ] : [ 'type' => 'project', 'focus' => 'tracking' ];
if ( ( $argv[1] ?? '' ) === 'assessment_closed' ) $_GET = [ 'focus' => 'ersteinschaetzung', 'url' => 'beispiel.de' ];
if ( ( $argv[1] ?? '' ) === 'project' ) unset( $_GET['focus'] );
if ( ( $argv[1] ?? '' ) === 'landingpage' ) $_GET['focus'] = 'landingpage';
if ( ( $argv[1] ?? '' ) === 'takeover' ) $_GET['focus'] = 'takeover';
if ( ( $argv[1] ?? '' ) === 'kampagnen' ) $_GET['focus'] = 'kampagnen';
if ( ( $argv[1] ?? '' ) === 'seo' ) $_GET['focus'] = 'seo';
if ( ( $argv[1] ?? '' ) === 'meta_ads_betreuung' ) $_GET['focus'] = 'meta_ads_betreuung';
if ( in_array( $argv[1] ?? '', [ 'website', 'energy', 'sofortkontakt', 'woocommerce' ], true ) ) {
    $default_query = 'website' === $argv[1] ? 'type=project&focus=website&seiten=5&art=relaunch&tracking=1' : 'type=project&focus=' . $argv[1];
    parse_str( $argv[2] ?? $default_query, $_GET );
}
require __DIR__ . '/../../blocksy-child/page-kontakt.php';
