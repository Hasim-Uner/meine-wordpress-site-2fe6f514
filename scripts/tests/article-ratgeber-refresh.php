<?php
/** Prüft die einmalige Übernahme der vier Ratgeber gegen isolierte WordPress-Doubles. */
define( 'ABSPATH', __DIR__ . '/' );
$GLOBALS['rg_test'] = [ 'options' => [], 'posts' => [], 'updates' => [] ];
function add_action() {}
function add_shortcode() {}
function wp_installing() { return false; }
function wp_doing_ajax() { return false; }
function wp_doing_cron() { return false; }
function wp_slash( $value ) { return $value; }
function is_wp_error( $value ) { return 'FEHLER' === $value; }
function get_stylesheet_directory() { return $GLOBALS['rg_dir'] ?? dirname( __DIR__, 2 ) . '/blocksy-child'; }
function get_option( $key, $default = false ) { return $GLOBALS['rg_test']['options'][ $key ] ?? $default; }
function update_option( $key, $value ) { $GLOBALS['rg_test']['options'][ $key ] = $value; }
function hu_article_content_hygiene_find_post_id( $slug ) { return array_search( $slug, array_column( $GLOBALS['rg_test']['posts'], 'post_name', 'ID' ), true ) ?: 0; }
function get_post_field( $field, $id ) { return $GLOBALS['rg_test']['posts'][ $id ][ $field ] ?? ''; }
function wp_update_post( $data ) {
	if ( ! empty( $GLOBALS['rg_fail'] ) ) {
		return 'FEHLER';
	}
	$GLOBALS['rg_test']['updates'][] = $data['ID'];
	$GLOBALS['rg_test']['posts'][ $data['ID'] ] = array_merge( $GLOBALS['rg_test']['posts'][ $data['ID'] ], $data );
	return $data['ID'];
}
ini_set( 'error_log', '/dev/null' );
require get_stylesheet_directory() . '/inc/canon/market-canon.php';
require get_stylesheet_directory() . '/inc/ratgeber.php';

function rg_check( $condition, $message ) {
	if ( ! $condition ) {
		throw new RuntimeException( $message );
	}
	echo "PASS $message\n";
}

/** Legt je Ratgeber einen Beitrag an; $bodies ueberschreibt einzelne Inhalte. */
function rg_reset( array $bodies = [] ) : void {
	$posts = [];
	$id    = 0;
	foreach ( array_keys( hu_ratgeber_registry() ) as $slug ) {
		$posts[ ++$id ] = [ 'ID' => $id, 'post_name' => $slug, 'post_content' => $bodies[ $slug ] ?? hu_ratgeber_source( $slug ) ];
	}
	$GLOBALS['rg_test'] = [ 'options' => [], 'posts' => $posts, 'updates' => [] ];
}

function rg_body( string $slug ) : string {
	foreach ( $GLOBALS['rg_test']['posts'] as $post ) {
		if ( $slug === $post['post_name'] ) {
			return $post['post_content'];
		}
	}
	return '';
}

$keys = array_column( hu_b2b_market_figures(), 'key' );
foreach ( hu_ratgeber_registry() as $slug => $ratgeber ) {
	$source = hu_ratgeber_source( $slug );
	rg_check( '' !== $source, 'Reviewed body is complete: ' . $slug );
	rg_check( ! in_array( hu_ratgeber_fingerprint( $source ), (array) $ratgeber['vorher'], true ), 'Reviewed body is not listed as its own predecessor: ' . $slug );
	preg_match_all( '/\[hu_markt key="([a-z0-9_]+)"\]/', $source, $used );
	rg_check( [] === array_diff( array_unique( $used[1] ), $keys ), 'Every market figure exists in the canon: ' . $slug );
}

// Die echten Vorgaenger: Quelldateien, wie sie vor der jeweiligen Neufassung im Theme lagen.
$fixtures = glob( __DIR__ . '/fixtures/ratgeber-vorher/*.html' );
rg_check( [] !== $fixtures, 'At least one real predecessor is kept as a fixture' );
foreach ( $fixtures as $file ) {
	$slug     = basename( $file, '.html' );
	$previous = trim( (string) preg_replace( '/^\s*<!--.*?-->\s*/s', '', (string) file_get_contents( $file ) ) );
	$source   = hu_ratgeber_source( $slug );
	rg_check( in_array( hu_ratgeber_fingerprint( $previous ), (array) hu_ratgeber_registry()[ $slug ]['vorher'], true ), 'Real predecessor is listed: ' . $slug );

	rg_reset( [ $slug => $previous ] );
	hu_maybe_refresh_ratgeber();
	rg_check( $source === rg_body( $slug ) && 1 === count( $GLOBALS['rg_test']['updates'] ), 'Real predecessor is replaced and no other article is written: ' . $slug );
	hu_maybe_refresh_ratgeber();
	rg_check( 1 === count( $GLOBALS['rg_test']['updates'] ), 'Second request writes nothing: ' . $slug );

	rg_reset( [ $slug => $previous . '<p>Im Editor ergänzt.</p>' ] );
	hu_maybe_refresh_ratgeber();
	rg_check( [] === $GLOBALS['rg_test']['updates'] && false !== strpos( rg_body( $slug ), 'Im Editor ergänzt.' ), 'Post changed in the editor stays untouched: ' . $slug );

	rg_reset( [ $slug => $previous ] );
	$GLOBALS['rg_fail'] = true;
	hu_maybe_refresh_ratgeber();
	unset( $GLOBALS['rg_fail'] );
	rg_check( $previous === rg_body( $slug ) && [] === $GLOBALS['rg_test']['options'], 'Failed write leaves the option open: ' . $slug );

	// Deploy-Zwischenstand: neues PHP, aber im Theme liegt noch die alte Quelldatei.
	$stale = sys_get_temp_dir() . '/rg-stale-' . getmypid();
	@mkdir( $stale . '/assets/content/blog', 0777, true );
	foreach ( array_keys( hu_ratgeber_registry() ) as $other ) {
		copy( $slug === $other ? $file : dirname( __DIR__, 2 ) . '/blocksy-child/assets/content/blog/' . $other . '.html', $stale . '/assets/content/blog/' . $other . '.html' );
	}
	rg_reset( [ $slug => $previous ] );
	$GLOBALS['rg_dir'] = $stale;
	hu_maybe_refresh_ratgeber();
	unset( $GLOBALS['rg_dir'] );
	rg_check( [] === $GLOBALS['rg_test']['updates'] && [] === $GLOBALS['rg_test']['options'], 'Old source file during a deploy writes nothing and leaves the option open: ' . $slug );

	// Halb geschriebene Quelldatei: der Abschluss fehlt noch.
	file_put_contents( $stale . '/assets/content/blog/' . $slug . '.html', substr( $source, 0, (int) ( strlen( $source ) / 2 ) ) );
	$GLOBALS['rg_dir'] = $stale;
	hu_maybe_refresh_ratgeber();
	unset( $GLOBALS['rg_dir'] );
	rg_check( [] === $GLOBALS['rg_test']['updates'] && [] === $GLOBALS['rg_test']['options'], 'Half written source file writes nothing and leaves the option open: ' . $slug );

	array_map( 'unlink', glob( $stale . '/assets/content/blog/*.html' ) );
	foreach ( [ '/assets/content/blog', '/assets/content', '/assets', '' ] as $dir ) {
		rmdir( $stale . $dir );
	}
	hu_maybe_refresh_ratgeber();
	rg_check( $source === rg_body( $slug ) && [] !== $GLOBALS['rg_test']['options'], 'Next request with the new source file replaces the body: ' . $slug );
}

rg_reset();
hu_maybe_refresh_ratgeber();
rg_check( [] === $GLOBALS['rg_test']['updates'] && [] !== $GLOBALS['rg_test']['options'], 'Current bodies are left alone and the run is recorded' );
