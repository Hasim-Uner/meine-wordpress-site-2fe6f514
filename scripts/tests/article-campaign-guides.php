<?php
/** Prüft die einmalige Erneuerung der B2B-Ratgeber gegen isolierte WordPress-Doubles. */
define( 'ABSPATH', __DIR__ . '/' );
$GLOBALS['guides_test'] = [ 'options' => [], 'posts' => [], 'updates' => [] ];
function add_action() {}
function wp_installing() { return false; }
function wp_doing_ajax() { return false; }
function wp_doing_cron() { return false; }
function wp_slash( $value ) { return $value; }
function is_wp_error( $value ) { return 'FEHLER' === $value; }
function get_stylesheet_directory() { return $GLOBALS['guides_dir'] ?? dirname( __DIR__, 2 ) . '/blocksy-child'; }
function get_option( $key, $default = false ) { return $GLOBALS['guides_test']['options'][ $key ] ?? $default; }
function update_option( $key, $value ) { $GLOBALS['guides_test']['options'][ $key ] = $value; }
function hu_article_content_hygiene_find_post_id( $slug ) { return array_search( $slug, array_column( $GLOBALS['guides_test']['posts'], 'post_name', 'ID' ), true ) ?: 0; }
function get_post_field( $field, $id ) { return $GLOBALS['guides_test']['posts'][ $id ][ $field ] ?? ''; }
function wp_update_post( $data ) {
	if ( ! empty( $GLOBALS['guides_fail'] ) ) {
		return 'FEHLER';
	}
	$GLOBALS['guides_test']['updates'][] = $data;
	$GLOBALS['guides_test']['posts'][ $data['ID'] ] = array_merge( $GLOBALS['guides_test']['posts'][ $data['ID'] ], $data );
	return $data['ID'];
}
function add_shortcode() {}
ini_set( 'error_log', '/dev/null' );
require get_stylesheet_directory() . '/inc/canon/market-canon.php';
require get_stylesheet_directory() . '/inc/ratgeber.php';
require get_stylesheet_directory() . '/inc/article-b2b-campaign-guides.php';

function guides_check( $condition, $message ) {
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
	echo "PASS $message\n";
}

$GLOBALS['guides_test']['posts'] = [
	1 => [ 'ID' => 1, 'post_name' => 'meta-ads-fuer-b2b', 'post_content' => 'Spray-and-Pray … Vanity Metrics', 'post_title' => 'alt' ],
	2 => [ 'ID' => 2, 'post_name' => 'owned-leads-statt-ad-miete', 'post_content' => 'Von Hand geschrieben', 'post_title' => 'eigener Titel' ],
	3 => [ 'ID' => 3, 'post_name' => 'server-side-tracking-gtm', 'post_content' => 'Text', 'post_excerpt' => '' ],
];
hu_maybe_refresh_b2b_campaign_guides();
hu_maybe_set_tracking_guide_excerpt();
$posts = $GLOBALS['guides_test']['posts'];
guides_check( str_starts_with( $posts[1]['post_content'], '[hu_kurz]' ), 'Known legacy body is replaced without the source comment' );
guides_check( 'eigener Titel' === $posts[2]['post_title'] && 'Von Hand geschrieben' === $posts[2]['post_content'], 'Edited post stays untouched' );
guides_check( '' !== $posts[3]['post_excerpt'] && 'Text' === $posts[3]['post_content'], 'Empty tracking excerpt is filled, body unchanged' );
$count = count( $GLOBALS['guides_test']['updates'] );
hu_maybe_refresh_b2b_campaign_guides();
hu_maybe_set_tracking_guide_excerpt();
guides_check( $count === count( $GLOBALS['guides_test']['updates'] ), 'Second request writes nothing' );

$GLOBALS['guides_test']['options'] = [];
$GLOBALS['guides_test']['posts'][3]['post_excerpt'] = 'Eigener Vorspann';
hu_maybe_set_tracking_guide_excerpt();
guides_check( 'Eigener Vorspann' === $GLOBALS['guides_test']['posts'][3]['post_excerpt'], 'Editor excerpt is kept' );

foreach ( hu_b2b_campaign_guides() as $slug => $guide ) {
	$source = hu_b2b_campaign_guide_source( $slug );
	guides_check( '' !== $source && ! hu_b2b_campaign_guide_is_legacy( $source, $guide['fingerprints'] ), 'Reviewed body is complete and not legacy: ' . $slug );
	guides_check( mb_strlen( $guide['seo_title'] ) <= 60, 'SEO title fits: ' . $slug );
}

// Meta Ads: zweite, eigens gesicherte Übernahme der Fassung vom 28.12.2026.
$meta_source = hu_b2b_campaign_guide_source( 'meta-ads-fuer-b2b' );
$meta_option = 'hu_meta_ads_guide_version';
$previous    = '<p>rund 50 Optimierungsereignisse je Anzeigengruppe</p><h3>Brauche ich die Conversions API?</h3>';
preg_match_all( '/\[hu_markt key="([a-z0-9_]+)"\]/', $meta_source, $used );
guides_check( [] !== $used[1] && [] === array_diff( array_unique( $used[1] ), array_column( hu_b2b_market_figures(), 'key' ) ), 'Every market figure in the Meta Ads body exists in the canon' );
guides_check( ! hu_meta_ads_guide_is_previous_body( $meta_source, '2026-12-24 17:27:46' ), 'Reviewed Meta Ads body is not mistaken for the previous one' );

$reset = static function ( array $post ) : void {
	$GLOBALS['guides_test'] = [ 'options' => [], 'updates' => [], 'posts' => [ 1 => $post + [ 'ID' => 1, 'post_name' => 'meta-ads-fuer-b2b', 'post_title' => 'Titel', 'post_excerpt' => 'Vorspann' ] ] ];
};

$reset( [ 'post_content' => $previous, 'post_modified_gmt' => '2026-12-24 17:27:46' ] );
hu_maybe_refresh_meta_ads_guide();
$post = $GLOBALS['guides_test']['posts'][1];
guides_check( $meta_source === $post['post_content'] && 'Titel' === $post['post_title'] && 'Vorspann' === $post['post_excerpt'], 'Previous Meta Ads body is replaced, title and excerpt stay' );
hu_maybe_refresh_meta_ads_guide();
guides_check( 1 === count( $GLOBALS['guides_test']['updates'] ), 'Second Meta Ads request writes nothing' );

$reset( [ 'post_content' => $previous . '<p>Im Editor ergänzt.</p>', 'post_modified_gmt' => '2026-12-27 08:00:00' ] );
hu_maybe_refresh_meta_ads_guide();
guides_check( [] === $GLOBALS['guides_test']['updates'] && isset( $GLOBALS['guides_test']['options'][ $meta_option ] ), 'Meta Ads post saved in the editor since then stays untouched and is not checked again' );

$reset( [ 'post_content' => 'Ganz anderer Text', 'post_modified_gmt' => '2026-12-24 17:27:46' ] );
hu_maybe_refresh_meta_ads_guide();
guides_check( [] === $GLOBALS['guides_test']['updates'], 'Unknown Meta Ads body with the old date stays untouched' );

$reset( [ 'post_content' => $meta_source, 'post_modified_gmt' => '2026-12-28 22:00:00' ] );
hu_maybe_refresh_meta_ads_guide();
guides_check( [] === $GLOBALS['guides_test']['updates'] && isset( $GLOBALS['guides_test']['options'][ $meta_option ] ), 'Current Meta Ads body is left alone' );

$reset( [ 'post_name' => 'anderer-beitrag', 'post_content' => $previous, 'post_modified_gmt' => '2026-12-24 17:27:46' ] );
hu_maybe_refresh_meta_ads_guide();
guides_check( [] === $GLOBALS['guides_test']['updates'] && ! isset( $GLOBALS['guides_test']['options'][ $meta_option ] ), 'Missing Meta Ads post leaves the option open for the next request' );

// Der echte Vorgaenger: die Quelldatei, wie sie bis zum 28.12.2026 im Theme lag.
$real_previous = trim( (string) preg_replace( '/^\s*<!--.*?-->\s*/s', '', (string) file_get_contents( __DIR__ . '/fixtures/meta-ads-fuer-b2b-2026-12-24.html' ) ) );
guides_check( hu_meta_ads_guide_is_previous_body( $real_previous, '2000-01-01 00:00:00' ), 'Real previous Meta Ads body is recognised by its fingerprint alone' );
guides_check( hu_meta_ads_guide_is_previous_body( str_replace( '<p>', '<p class="x">', $real_previous ), '2000-01-01 00:00:00' ) && ! hu_meta_ads_guide_is_previous_body( $real_previous . '<p>Neuer Satz.</p>', '2000-01-01 00:00:00' ), 'Fingerprint ignores markup and notices a changed sentence' );

$reset( [ 'post_content' => $real_previous, 'post_modified_gmt' => '2026-12-24 17:27:46' ] );
$GLOBALS['guides_fail'] = true;
hu_maybe_refresh_meta_ads_guide();
unset( $GLOBALS['guides_fail'] );
guides_check( $real_previous === $GLOBALS['guides_test']['posts'][1]['post_content'] && ! isset( $GLOBALS['guides_test']['options'][ $meta_option ] ), 'Failed write leaves the Meta Ads option open' );

// Waehrend eines Deploys: neues PHP trifft auf die alte oder eine halbe Quelldatei.
$tmp = sys_get_temp_dir() . '/hu-guides-' . getmypid();
mkdir( $tmp . '/assets/content/blog', 0777, true );
foreach ( [ 'old source file' => $real_previous, 'half written source file' => substr( $meta_source, 0, strpos( $meta_source, '[/hu_quellen]' ) + 13 ) ] as $label => $on_disk ) {
	file_put_contents( $tmp . '/assets/content/blog/meta-ads-fuer-b2b.html', $on_disk );
	$reset( [ 'post_content' => $real_previous, 'post_modified_gmt' => '2026-12-24 17:27:46' ] );
	$GLOBALS['guides_dir'] = $tmp;
	hu_maybe_refresh_meta_ads_guide();
	unset( $GLOBALS['guides_dir'] );
	guides_check( [] === $GLOBALS['guides_test']['updates'] && ! isset( $GLOBALS['guides_test']['options'][ $meta_option ] ), 'Nothing is written and the option stays open: ' . $label );
}
unlink( $tmp . '/assets/content/blog/meta-ads-fuer-b2b.html' );
rmdir( $tmp . '/assets/content/blog' );
rmdir( $tmp . '/assets/content' );
rmdir( $tmp . '/assets' );
rmdir( $tmp );
