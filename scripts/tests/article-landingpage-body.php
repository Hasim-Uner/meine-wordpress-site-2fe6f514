<?php
/** Prüft die einmalige Übernahme des Landingpage-Artikels gegen isolierte WordPress-Doubles. */
define( 'ABSPATH', __DIR__ . '/' );
$GLOBALS['lp_test'] = [ 'options' => [], 'post' => [], 'updates' => 0 ];
function add_action() {}
function wp_installing() { return false; }
function wp_doing_ajax() { return false; }
function wp_doing_cron() { return false; }
function wp_slash( $value ) { return $value; }
function is_wp_error( $value ) { return 'FEHLER' === $value; }
function get_stylesheet_directory() { return dirname( __DIR__, 2 ) . '/blocksy-child'; }
function get_option( $key, $default = false ) { return $GLOBALS['lp_test']['options'][ $key ] ?? $default; }
function update_option( $key, $value ) { $GLOBALS['lp_test']['options'][ $key ] = $value; }
function hu_article_content_hygiene_find_post_id( $slug ) { return empty( $GLOBALS['lp_test']['post'] ) ? 0 : 14802; }
function get_post_field( $field, $id ) { return $GLOBALS['lp_test']['post'][ $field ] ?? ''; }
function wp_update_post( $data ) {
	if ( ! empty( $GLOBALS['lp_fail'] ) ) {
		return 'FEHLER';
	}
	$GLOBALS['lp_test']['updates']++;
	$GLOBALS['lp_test']['post'] = array_merge( $GLOBALS['lp_test']['post'], $data, [ 'post_modified_gmt' => '2026-12-28 22:00:00' ] );
	return $data['ID'];
}
ini_set( 'error_log', '/dev/null' );
require get_stylesheet_directory() . '/inc/canon/market-canon.php';
require get_stylesheet_directory() . '/inc/article-content-hygiene-landingpage.php';

function lp_check( $condition, $message ) {
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
	echo "PASS $message\n";
}

function lp_reset( array $post ) : void {
	$GLOBALS['lp_test'] = [ 'options' => [], 'post' => $post, 'updates' => 0 ];
}

$written  = '2026-11-24 02:10:26';
$option   = 'hu_landingpage_article_body_version';
$anchor   = 'Prüfen Sie vorher, ob sich diese Absichten schon im Einstieg unterscheiden lassen.</p>';
$previous = '<p>Ein Formular kann technisch funktionieren und die falsche Frage stellen.</p>'
	. '<p>Ein noch unbewerteter Kontakt zählt weder als Erfolg noch als Absage.</p><p>' . $anchor;
$source   = hu_landingpage_article_source();

lp_check( '' !== $source && str_starts_with( $source, '[hu_kurz]' ), 'Reviewed body is complete and starts without the source comment' );
lp_check( 1 === substr_count( $source, $anchor ), 'Reader anchor paragraph occurs exactly once' );
lp_check( ! hu_landingpage_article_is_previous_body( $source, $written ), 'Reviewed body is not mistaken for the previous one' );
foreach ( [ 'fundament', 'message-match', 'architektur', 'praxis', 'testing', 'checkliste', 'faq' ] as $id ) {
	lp_check( 1 === substr_count( $source, '<h2 id="' . $id . '"' ), 'Jump mark of the previous body is kept: #' . $id );
}
foreach ( [ 'psychologie', 'skalierung', 'fazit' ] as $id ) {
	lp_check( 1 === substr_count( $source, '<p id="' . $id . '">' ), 'Older deep link still lands on its paragraph: #' . $id );
}
preg_match_all( '/\[hu_markt key="([a-z0-9_]+)"\]/', $source, $used );
lp_check( [] !== $used[1] && [] === array_diff( array_unique( $used[1] ), array_column( hu_b2b_market_figures(), 'key' ) ), 'Every market figure in the body exists in the canon' );
lp_check( 0 === preg_match( '~href="/glossar/~', $source ) && substr_count( $source, '[hu_begriff ' ) === substr_count( $source, '[/hu_begriff]' ), 'Glossary terms use the building block' );

lp_reset( [ 'post_content' => $previous, 'post_excerpt' => 'Vorspann', 'post_title' => 'Titel', 'post_modified_gmt' => $written ] );
hu_maybe_refresh_landingpage_article_body();
$post = $GLOBALS['lp_test']['post'];
lp_check( $source === $post['post_content'], 'Known previous body is replaced' );
lp_check( 'Titel' === $post['post_title'] && 'Vorspann' === $post['post_excerpt'] && ! isset( $post['meta_input'] ), 'Title, excerpt and SEO fields stay untouched' );
hu_maybe_refresh_landingpage_article_body();
lp_check( 1 === $GLOBALS['lp_test']['updates'], 'Second request writes nothing' );

lp_reset( [ 'post_content' => $previous, 'post_modified_gmt' => '2026-12-02 09:00:00' ] );
hu_maybe_refresh_landingpage_article_body();
lp_check( 0 === $GLOBALS['lp_test']['updates'] && $previous === $GLOBALS['lp_test']['post']['post_content'], 'Post saved in the editor since then stays untouched' );
lp_check( isset( $GLOBALS['lp_test']['options'][ $option ] ), 'Edited post is not checked again on every request' );

lp_reset( [ 'post_content' => 'Von Hand geschrieben', 'post_modified_gmt' => $written ] );
hu_maybe_refresh_landingpage_article_body();
lp_check( 0 === $GLOBALS['lp_test']['updates'], 'Unknown body with the old date stays untouched' );

lp_reset( [ 'post_content' => $source, 'post_modified_gmt' => '2026-12-28 22:00:00' ] );
hu_maybe_refresh_landingpage_article_body();
lp_check( 0 === $GLOBALS['lp_test']['updates'] && isset( $GLOBALS['lp_test']['options'][ $option ] ), 'Current body is left alone' );

lp_reset( [] );
hu_maybe_refresh_landingpage_article_body();
lp_check( ! isset( $GLOBALS['lp_test']['options'][ $option ] ), 'Missing post leaves the option open for the next request' );

// Der echte Vorgaenger: die Fassung vom 24.11.2026, wie sie im Repo liegt.
$real_previous = (string) file_get_contents( dirname( __DIR__, 2 ) . '/content/blog-drafts/b2b-landingpage-optimieren.html' );
lp_check( hu_landingpage_article_is_previous_body( $real_previous, $written ) && ! hu_landingpage_article_is_previous_body( $real_previous, '2026-11-24 02:10:27' ), 'Real previous body is recognised, and only with its date' );

lp_reset( [ 'post_content' => $real_previous, 'post_modified_gmt' => $written ] );
$GLOBALS['lp_fail'] = true;
hu_maybe_refresh_landingpage_article_body();
unset( $GLOBALS['lp_fail'] );
lp_check( 0 === $GLOBALS['lp_test']['updates'] && ! isset( $GLOBALS['lp_test']['options'][ $option ] ), 'Failed write leaves the option open' );

lp_reset( [ 'post_content' => $real_previous, 'post_modified_gmt' => $written ] );
hu_maybe_refresh_landingpage_article_body();
lp_check( $source === $GLOBALS['lp_test']['post']['post_content'], 'Real previous body is replaced' );
