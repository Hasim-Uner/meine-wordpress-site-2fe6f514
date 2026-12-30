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

// Zweite, eigens gesicherte Übernahme je Ratgeber: Meta Ads (28.12.2026), Owned Leads (29.12.2026).
$figure_keys = array_column( hu_b2b_market_figures(), 'key' );
$was         = '2026-12-24 17:27:46';

foreach ( hu_b2b_campaign_guide_updates() as $slug => $update ) {
	$source   = hu_b2b_campaign_guide_source( $slug );
	$option   = $update['option'];
	$previous = implode( '', $update['phrases'] );
	$refresh  = 'hu_maybe_refresh_b2b_campaign_guide_bodies';
	$reset    = static function ( array $post ) use ( $slug ) : void {
		$GLOBALS['guides_test'] = [ 'options' => [], 'updates' => [], 'posts' => [ 1 => $post + [ 'ID' => 1, 'post_name' => $slug, 'post_title' => 'Titel', 'post_excerpt' => 'Vorspann' ] ] ];
	};

	preg_match_all( '/\[hu_markt key="([a-z0-9_]+)"\]/', $source, $used );
	guides_check( in_array( $update['marker'], $used[1], true ) && [] === array_diff( array_unique( $used[1] ), $figure_keys ), 'Every market figure in the body exists in the canon: ' . $slug );
	guides_check( ! hu_b2b_campaign_guide_is_previous_body( $slug, $source, '2026-12-29 12:00:00' ), 'Reviewed body is not mistaken for the previous one: ' . $slug );

	$reset( [ 'post_content' => $previous, 'post_modified_gmt' => $was ] );
	$refresh();
	$post = $GLOBALS['guides_test']['posts'][1];
	guides_check( $source === $post['post_content'] && 'Titel' === $post['post_title'] && 'Vorspann' === $post['post_excerpt'], 'Previous body is replaced, title and excerpt stay: ' . $slug );
	$refresh();
	guides_check( 1 === count( $GLOBALS['guides_test']['updates'] ), 'Second request writes nothing: ' . $slug );

	$reset( [ 'post_content' => $previous . '<p>Im Editor ergänzt.</p>', 'post_modified_gmt' => '2026-12-27 08:00:00' ] );
	$refresh();
	guides_check( [] === $GLOBALS['guides_test']['updates'] && isset( $GLOBALS['guides_test']['options'][ $option ] ), 'Post saved in the editor since then stays untouched and is not checked again: ' . $slug );

	$reset( [ 'post_content' => 'Ganz anderer Text', 'post_modified_gmt' => $was ] );
	$refresh();
	guides_check( [] === $GLOBALS['guides_test']['updates'], 'Unknown body with the old date stays untouched: ' . $slug );

	$reset( [ 'post_content' => $source, 'post_modified_gmt' => '2026-12-29 22:00:00' ] );
	$refresh();
	guides_check( [] === $GLOBALS['guides_test']['updates'] && isset( $GLOBALS['guides_test']['options'][ $option ] ), 'Current body is left alone: ' . $slug );

	$reset( [ 'post_name' => 'anderer-beitrag', 'post_content' => $previous, 'post_modified_gmt' => $was ] );
	$refresh();
	guides_check( [] === $GLOBALS['guides_test']['updates'] && ! isset( $GLOBALS['guides_test']['options'][ $option ] ), 'Missing post leaves the option open for the next request: ' . $slug );

	// Der echte Vorgaenger: die Quelldatei, wie sie bis zur Neufassung im Theme lag.
	$real_previous = trim( (string) preg_replace( '/^\s*<!--.*?-->\s*/s', '', (string) file_get_contents( __DIR__ . '/fixtures/' . $slug . '-2026-12-24.html' ) ) );
	guides_check( hu_b2b_campaign_guide_is_previous_body( $slug, $real_previous, '2000-01-01 00:00:00' ), 'Real previous body is recognised by its fingerprint alone: ' . $slug );
	guides_check( hu_b2b_campaign_guide_is_previous_body( $slug, str_replace( '<p>', '<p class="x">', $real_previous ), '2000-01-01 00:00:00' ) && ! hu_b2b_campaign_guide_is_previous_body( $slug, $real_previous . '<p>Neuer Satz.</p>', '2000-01-01 00:00:00' ), 'Fingerprint ignores markup and notices new text: ' . $slug );
	guides_check( false === strpos( $real_previous, $update['marker'] ), 'Marker of the new body is absent from the real previous one: ' . $slug );

	$reset( [ 'post_content' => $real_previous, 'post_modified_gmt' => '2000-01-01 00:00:00' ] );
	$refresh();
	guides_check( $source === $GLOBALS['guides_test']['posts'][1]['post_content'], 'Real previous body is replaced: ' . $slug );

	$reset( [ 'post_content' => $real_previous, 'post_modified_gmt' => $was ] );
	$GLOBALS['guides_fail'] = true;
	$refresh();
	unset( $GLOBALS['guides_fail'] );
	guides_check( $real_previous === $GLOBALS['guides_test']['posts'][1]['post_content'] && ! isset( $GLOBALS['guides_test']['options'][ $option ] ), 'Failed write leaves the option open: ' . $slug );

	// Waehrend eines Deploys: neues PHP trifft auf die alte oder eine halbe Quelldatei.
	$tmp = sys_get_temp_dir() . '/hu-guides-' . getmypid();
	mkdir( $tmp . '/assets/content/blog', 0777, true );
	foreach ( [ 'old source file' => $real_previous, 'half written source file' => substr( $source, 0, strpos( $source, '[/hu_quellen]' ) + 13 ) ] as $label => $on_disk ) {
		file_put_contents( $tmp . '/assets/content/blog/' . $slug . '.html', $on_disk );
		$reset( [ 'post_content' => $real_previous, 'post_modified_gmt' => $was ] );
		$GLOBALS['guides_dir'] = $tmp;
		$refresh();
		unset( $GLOBALS['guides_dir'] );
		guides_check( [] === $GLOBALS['guides_test']['updates'] && ! isset( $GLOBALS['guides_test']['options'][ $option ] ), 'Nothing is written and the option stays open, ' . $label . ': ' . $slug );
	}
	unlink( $tmp . '/assets/content/blog/' . $slug . '.html' );
	foreach ( [ '/assets/content/blog', '/assets/content', '/assets', '' ] as $dir ) {
		rmdir( $tmp . $dir );
	}
}

// Beide Beitraege zugleich: jeder wird fuer sich ersetzt, der andere bleibt unberuehrt.
$updates = hu_b2b_campaign_guide_updates();
$GLOBALS['guides_test'] = [ 'options' => [ $updates['meta-ads-fuer-b2b']['option'] => $updates['meta-ads-fuer-b2b']['version'] ], 'updates' => [], 'posts' => [
	1 => [ 'ID' => 1, 'post_name' => 'meta-ads-fuer-b2b', 'post_content' => 'Im Editor gepflegt', 'post_modified_gmt' => '2026-12-28 23:00:00' ],
	2 => [ 'ID' => 2, 'post_name' => 'owned-leads-statt-ad-miete', 'post_content' => implode( '', $updates['owned-leads-statt-ad-miete']['phrases'] ), 'post_modified_gmt' => $was ],
] ];
hu_maybe_refresh_b2b_campaign_guide_bodies();
guides_check( 'Im Editor gepflegt' === $GLOBALS['guides_test']['posts'][1]['post_content'] && hu_b2b_campaign_guide_source( 'owned-leads-statt-ad-miete' ) === $GLOBALS['guides_test']['posts'][2]['post_content'] && 1 === count( $GLOBALS['guides_test']['updates'] ), 'With the Meta Ads run recorded, only the Owned Leads body is replaced' );

// Einmalige Satzkorrektur vom 30.12.2026 im gespeicherten Beitrag.
foreach ( hu_b2b_campaign_guide_corrections() as $slug => $correction ) {
	$source  = hu_b2b_campaign_guide_source( $slug );
	$pairs   = $correction['pairs'];
	$option  = $correction['option'];
	$correct = 'hu_maybe_correct_b2b_campaign_guides';
	$reset   = static function ( string $content, string $name = '' ) use ( $slug ) : void {
		$GLOBALS['guides_test'] = [ 'options' => [], 'updates' => [], 'posts' => [ 1 => [ 'ID' => 1, 'post_name' => $name ?: $slug, 'post_title' => 'Titel', 'post_excerpt' => 'Vorspann', 'post_content' => $content ] ] ];
	};
	$body    = static fn() : string => $GLOBALS['guides_test']['posts'][1]['post_content'];
	$is_done = static fn() : bool => ( $GLOBALS['guides_test']['options'][ $option ] ?? '' ) === $correction['version'];

	// Die Fassung vor der Korrektur: die Paare aus der neuen Quelle zurueckgesetzt.
	$before = $source;
	foreach ( $pairs as $old => $new ) {
		guides_check( 1 === substr_count( $source, $new ), 'Corrected sentence stands once in the source: ' . $slug );
		$before = str_replace( $new, $old, $before );
	}
	foreach ( $pairs as $old => $new ) {
		guides_check( 1 === substr_count( $before, $old ) && false === strpos( $before, $new ), 'Old sentence is unique before the correction: ' . $slug );
	}

	$reset( $before );
	$correct();
	guides_check( $source === $body() && $is_done() && [ [ 'ID', 'post_content' ] ] === array_map( 'array_keys', $GLOBALS['guides_test']['updates'] ), 'Stored body becomes exactly the new source, only post_content is written: ' . $slug );
	$correct();
	$GLOBALS['guides_test']['options'] = [];
	$correct();
	guides_check( $source === $body() && 1 === count( $GLOBALS['guides_test']['updates'] ) && $is_done(), 'Corrected body is not written again, even with the option lost: ' . $slug );

	$reset( $before . '<p>Im Editor ergänzt.</p>' );
	$correct();
	guides_check( $source . '<p>Im Editor ergänzt.</p>' === $body(), 'Editor addition is kept: ' . $slug );

	$first = (string) array_key_first( $pairs );
	$reset( str_replace( $first, 'Von Hand umgeschrieben.', $before ) );
	$correct();
	guides_check( str_replace( $pairs[ $first ], 'Von Hand umgeschrieben.', $source ) === $body() && $is_done(), 'Rewritten sentence stays, the others are corrected: ' . $slug );

	$reset( $first . ' ' . $first );
	$correct();
	guides_check( [] === $GLOBALS['guides_test']['updates'], 'Ambiguous sentence is not replaced: ' . $slug );

	$reset( 'Ganz anderer Text' );
	$correct();
	guides_check( 'Ganz anderer Text' === $body() && [] === $GLOBALS['guides_test']['updates'], 'Unknown text is not changed: ' . $slug );

	$reset( $before );
	$GLOBALS['guides_fail'] = true;
	$correct();
	unset( $GLOBALS['guides_fail'] );
	guides_check( $before === $body() && ! $is_done(), 'Failed correction leaves the option open: ' . $slug );

	$reset( $before, 'anderer-beitrag' );
	$correct();
	guides_check( $before === $body() && [] === $GLOBALS['guides_test']['updates'] && ! $is_done(), 'Missing post leaves the correction open: ' . $slug );
}
