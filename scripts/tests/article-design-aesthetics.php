<?php
/** Prüft die einmalige Übernahme des Design-Artikels gegen isolierte WordPress-Doubles. */
define( 'ABSPATH', __DIR__ . '/' );
$GLOBALS['design_test'] = [ 'options' => [], 'post' => [], 'updates' => 0, 'meta' => [] ];
function add_action() {}
function add_shortcode() {}
function wp_installing() { return false; }
function wp_doing_ajax() { return false; }
function wp_doing_cron() { return false; }
function wp_slash( $value ) { return $value; }
function is_wp_error( $value ) { return false; }
function get_term_by() { return false; }
function get_stylesheet_directory() { return dirname( __DIR__, 2 ) . '/blocksy-child'; }
function get_option( $key, $default = false ) { return $GLOBALS['design_test']['options'][ $key ] ?? $default; }
function update_option( $key, $value ) { $GLOBALS['design_test']['options'][ $key ] = $value; }
function update_post_meta( $id, $key, $value ) { $GLOBALS['design_test']['meta'][ $key ] = $value; }
function hu_article_content_hygiene_find_post_id( $slug ) { return empty( $GLOBALS['design_test']['post'] ) ? 0 : 9; }
function get_post_field( $field, $id ) { return $GLOBALS['design_test']['post'][ $field ] ?? ''; }
function wp_update_post( $data ) {
	$GLOBALS['design_test']['updates']++;
	$GLOBALS['design_test']['post'] = array_merge( $GLOBALS['design_test']['post'], $data, [ 'post_modified_gmt' => '2026-12-28 21:00:00' ] );
	return $data['ID'];
}
ini_set( 'error_log', '/dev/null' );
require get_stylesheet_directory() . '/inc/canon/market-canon.php';
require get_stylesheet_directory() . '/inc/ratgeber.php';
require get_stylesheet_directory() . '/inc/article-design-aesthetics.php';

function design_check( $condition, $message ) {
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
	echo "PASS $message\n";
}

function design_reset( array $post ) : void {
	$GLOBALS['design_test'] = [ 'options' => [], 'post' => $post, 'updates' => 0, 'meta' => [] ];
}

$title    = 'Design ist kein Geschmack. Es ist Architektur.';
$option   = 'hu_article_design_aesthetics_version';
$written  = '2026-09-28 16:26:23';
$previous = '<div class="hu-design-essay" data-design-essay="v6"><p>Ausgelieferter Text.</p></div>';
$source   = trim( (string) file_get_contents( get_stylesheet_directory() . '/assets/content/blog/design-ist-mehr-als-aesthetik-v2.html' ) );

design_check( false !== strpos( $source, 'data-design-essay="v7"' ) && false === strpos( $source, 'data-design-essay="v6"' ), 'Reviewed body carries the new marker only' );
preg_match_all( '/\[hu_markt key="([a-z0-9_]+)"\]/', $source, $used );
design_check( [] !== $used[1] && [] === array_diff( array_unique( $used[1] ), array_column( hu_b2b_market_figures(), 'key' ) ), 'Every market figure in the body exists in the canon' );
design_check( 0 === preg_match( '~href="/glossar/~', $source ) && substr_count( $source, '[hu_begriff ' ) === substr_count( $source, '[/hu_begriff]' ), 'Glossary terms use the building block, so the auto-linker counts them' );

design_check( hu_design_aesthetics_is_untouched_previous_body( $previous, $written ), 'Body nobody saved since the September rollout counts as untouched' );
design_check( ! hu_design_aesthetics_is_untouched_previous_body( $previous, '2026-11-02 09:00:00' ), 'Body saved later with different text counts as edited' );

design_reset( [ 'post_title' => $title, 'post_content' => $previous, 'post_excerpt' => 'alt', 'post_modified_gmt' => $written ] );
hu_maybe_refresh_design_aesthetics_article();
$post = $GLOBALS['design_test']['post'];
design_check( $source === $post['post_content'] && 'alt' !== $post['post_excerpt'], 'Untouched previous body is replaced together with the excerpt' );
design_check( $title === $post['post_title'] && isset( $GLOBALS['design_test']['meta']['seo_description'] ), 'Title stays, SEO description is stored' );
hu_maybe_refresh_design_aesthetics_article();
design_check( 1 === $GLOBALS['design_test']['updates'], 'Second request writes nothing' );

$edited = '<div class="hu-design-essay" data-design-essay="v6"><p>Im Editor ergänzter Absatz.</p></div>';
design_reset( [ 'post_title' => $title, 'post_content' => $edited, 'post_excerpt' => 'alt', 'post_modified_gmt' => '2026-11-02 09:00:00' ] );
hu_maybe_refresh_design_aesthetics_article();
design_check( 0 === $GLOBALS['design_test']['updates'] && $edited === $GLOBALS['design_test']['post']['post_content'], 'Previous body edited in the editor stays untouched despite the marker' );
design_check( isset( $GLOBALS['design_test']['options'][ $option ] ), 'Edited post is not checked again on every request' );

design_reset( [ 'post_title' => 'Eigener Titel', 'post_content' => $previous, 'post_modified_gmt' => $written ] );
hu_maybe_refresh_design_aesthetics_article();
design_check( 0 === $GLOBALS['design_test']['updates'] && ! isset( $GLOBALS['design_test']['options'][ $option ] ), 'Post with a changed title stays untouched' );

design_reset( [ 'post_title' => $title, 'post_content' => $source, 'post_excerpt' => 'Eigener Vorspann', 'post_modified_gmt' => '2026-12-28 21:00:00' ] );
hu_maybe_refresh_design_aesthetics_article();
design_check( 0 === $GLOBALS['design_test']['updates'] && 'Eigener Vorspann' === $GLOBALS['design_test']['post']['post_excerpt'], 'Current body is left alone, editor excerpt kept' );
