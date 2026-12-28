<?php
/** Prüft die einmalige Übernahme der Core-Web-Vitals-Fassung gegen isolierte WordPress-Doubles. */
define( 'ABSPATH', __DIR__ . '/' );
$GLOBALS['cwv_test'] = [ 'options' => [], 'post' => [], 'updates' => 0 ];
function add_action() {}
function wp_installing() { return false; }
function wp_doing_ajax() { return false; }
function wp_doing_cron() { return false; }
function wp_slash( $value ) { return $value; }
function is_wp_error( $value ) { return false; }
function get_stylesheet_directory() { return dirname( __DIR__, 2 ) . '/blocksy-child'; }
function get_option( $key, $default = false ) { return $GLOBALS['cwv_test']['options'][ $key ] ?? $default; }
function update_option( $key, $value ) { $GLOBALS['cwv_test']['options'][ $key ] = $value; }
function hu_article_content_hygiene_find_post_id( $slug ) { return empty( $GLOBALS['cwv_test']['post'] ) ? 0 : 7; }
function get_post_field( $field, $id ) { return $GLOBALS['cwv_test']['post'][ $field ] ?? ''; }
function wp_update_post( $data ) {
	$GLOBALS['cwv_test']['updates']++;
	$GLOBALS['cwv_test']['post'] = array_merge( $GLOBALS['cwv_test']['post'], $data, [ 'post_modified_gmt' => '2026-12-28 21:00:00' ] );
	return $data['ID'];
}
ini_set( 'error_log', '/dev/null' );
require get_stylesheet_directory() . '/inc/canon/market-canon.php';
require get_stylesheet_directory() . '/inc/article-core-web-vitals.php';

function cwv_check( $condition, $message ) {
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
	echo "PASS $message\n";
}

function cwv_reset( array $post ) : void {
	$GLOBALS['cwv_test'] = [ 'options' => [], 'post' => $post, 'updates' => 0 ];
}

$previous = '<h2 id="warum-ladezeit-geld-ist">Warum Ladezeit geschäftlich relevant sein kann</h2><p>…</p>'
	. '<h3>Performance und Conversion sauber messen</h3><p>…</p>'
	. '<p>Viele WordPress-Performance-Probleme liegen in denselben technischen Bereichen. Welche davon bei Ihrer Website relevant sind, sollte jedoch gemessen werden, bevor Plugins oder Hosting gewechselt werden.</p>';
$option   = 'hu_core_web_vitals_article_version';
$source   = hu_core_web_vitals_article_source();

cwv_check( '' !== $source && str_starts_with( $source, '[hu_kurz]' ), 'Reviewed body is complete and starts without the source comment' );
cwv_check( 1 === substr_count( $source, 'bevor Plugins oder Hosting gewechselt werden.</p>' ), 'Reader anchor paragraph occurs exactly once' );
cwv_check( ! hu_core_web_vitals_article_is_previous_body( $source, '2026-10-06 22:49:02' ), 'Reviewed body is not mistaken for the previous one' );

preg_match_all( '~<h[2-4][^>]*>([^<]*\?)</h[2-4]>~', $source, $questions );
cwv_check( 3 === count( $questions[1] ) && 1 === preg_match( '~<h2 id="faq">.*' . preg_quote( $questions[1][0], '~' ) . '~s', $source ), 'Exactly the three FAQ headings end with a question mark' );

preg_match_all( '/\[hu_markt key="([a-z0-9_]+)"\]/', $source, $used );
cwv_check( [] !== $used[1] && [] === array_diff( array_unique( $used[1] ), array_column( hu_b2b_market_figures(), 'key' ) ), 'Every market figure in the body exists in the canon' );

cwv_reset( [ 'post_content' => $previous, 'post_excerpt' => 'alt', 'post_title' => 'Titel', 'post_modified_gmt' => '2026-10-06 22:49:02' ] );
hu_maybe_refresh_core_web_vitals_article();
$post = $GLOBALS['cwv_test']['post'];
cwv_check( $source === $post['post_content'] && hu_core_web_vitals_article_excerpt() === $post['post_excerpt'], 'Known previous body is replaced together with the excerpt' );
cwv_check( 'Titel' === $post['post_title'], 'Title stays untouched' );
cwv_check( '1' === ( $post['meta_input']['enable_faq_schema'] ?? '' ) && 'field_enable_faq_schema' === ( $post['meta_input']['_enable_faq_schema'] ?? '' ), 'Heading FAQ schema is switched on before the post is saved' );
hu_maybe_refresh_core_web_vitals_article();
cwv_check( 1 === $GLOBALS['cwv_test']['updates'], 'Second request writes nothing' );

cwv_reset( [ 'post_content' => $previous, 'post_excerpt' => 'alt', 'post_modified_gmt' => '2026-11-02 09:00:00' ] );
hu_maybe_refresh_core_web_vitals_article();
cwv_check( 0 === $GLOBALS['cwv_test']['updates'] && $previous === $GLOBALS['cwv_test']['post']['post_content'], 'Post saved in the editor since then stays untouched' );
cwv_check( hu_core_web_vitals_article_version() === $GLOBALS['cwv_test']['options'][ $option ], 'Edited post is not checked again on every request' );

cwv_reset( [ 'post_content' => 'Von Hand geschrieben', 'post_modified_gmt' => '2026-10-06 22:49:02' ] );
hu_maybe_refresh_core_web_vitals_article();
cwv_check( 0 === $GLOBALS['cwv_test']['updates'], 'Unknown body with the old date stays untouched' );

cwv_reset( [ 'post_content' => $source, 'post_excerpt' => 'Eigener Vorspann', 'post_modified_gmt' => '2026-12-28 21:00:00' ] );
hu_maybe_refresh_core_web_vitals_article();
cwv_check( 0 === $GLOBALS['cwv_test']['updates'] && 'Eigener Vorspann' === $GLOBALS['cwv_test']['post']['post_excerpt'], 'Current body is left alone, editor excerpt kept' );

cwv_reset( [] );
hu_maybe_refresh_core_web_vitals_article();
cwv_check( ! isset( $GLOBALS['cwv_test']['options'][ $option ] ), 'Missing post leaves the option open for the next request' );
