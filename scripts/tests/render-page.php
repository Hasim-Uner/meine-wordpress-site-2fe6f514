<?php
/**
 * Render one real page template with the real header and footer, for visual
 * and computed-style comparisons without booting WordPress.
 *
 * Usage: php scripts/tests/render-page.php <context> <template-file> <css,css,...>
 *
 * <context>  key from nav_test_contexts() (request path, page slug)
 * <template> file name below blocksy-child/ (page-server-side-tracking-b2b.php)
 * PAGE_WRAP  (env, optional) classes of a wrapper div around the template output
 * <css>      comma-separated stylesheet paths below blocksy-child/, in load order
 *            (the route's real enqueue order, see inc/enqueue.php)
 *
 * The WordPress boundary is the same set of doubles as the navigation tests
 * (scripts/tests/navigation-harness.php); page lookups return nothing, so
 * every resolver uses its hardcoded default.
 */

require __DIR__ . '/glossary-links-harness.php';
require_once get_stylesheet_directory() . '/inc/canon/reference-canon.php';
require_once get_stylesheet_directory() . '/inc/fahrplan.php';

$context  = $argv[1] ?? 'imprint';
$template = $argv[2] ?? '';
$sheets   = array_filter( explode( ',', $argv[3] ?? '' ) );

// The cost route shares real schema and calculator modules with WordPress.
// Load them rather than replacing its evidence or calculations with fixtures.
if ( 'page-solar-leads-kaufen-alternative.php' === $template ) {
	require_once get_stylesheet_directory() . '/inc/org-schema.php';
	require_once get_stylesheet_directory() . '/inc/seo-meta.php';
	require_once get_stylesheet_directory() . '/inc/cpo-calculator.php';
}

// The Server-Side form takes its answers from the shared contact options.
if ( 'page-server-side-tracking-b2b.php' === $template ) {
	require_once get_stylesheet_directory() . '/inc/contact-page-options.php';
}

// The Meta-Ads page reads its handover protocol and contact URL from its module.
if ( 'page-meta-ads-solar-betreuung.php' === $template ) {
	require_once get_stylesheet_directory() . '/inc/meta-ads-solar.php';
}

if ( 'page-wordpress-agentur.php' === $template ) {
	require_once get_stylesheet_directory() . '/inc/snippets.php';
}

if ( 'page-woocommerce-agentur-hannover.php' === $template ) {
	require_once get_stylesheet_directory() . '/inc/woocommerce-hannover.php';
}

if ( 'page-webdesign-hannover.php' === $template ) {
	require_once get_stylesheet_directory() . '/inc/webdesign-hannover.php';
}

nav_test_use_context( $context );

if ( 'page-solar-leads-kaufen-alternative.php' === $template ) {
	require_once get_stylesheet_directory() . '/inc/article-covers.php';
	$GLOBALS['nav_page_cover'] = hu_get_article_covers()['solar-leads-kaufen-alternative'];
}

function get_the_post_thumbnail( $post_id, $size, $attributes ) {
	$cover = $GLOBALS['nav_page_cover'] ?? null;
	if ( null === $cover ) {
		return '';
	}

	return sprintf(
		'<img src="%s" width="1600" height="840" alt="%s" loading="%s">',
		esc_url( get_stylesheet_directory_uri() . '/' . $cover['asset'] ),
		esc_attr( $cover['alt'] ),
		esc_attr( $attributes['loading'] ?? 'eager' )
	);
}

if ( ! function_exists( 'rest_url' ) ) {
	function rest_url( $path ) { return home_url( '/wp-json/' . $path ); }
}
if ( ! function_exists( 'wp_parse_args' ) ) {
	function wp_parse_args( $args, $defaults = [] ) { return array_merge( $defaults, (array) $args ); }
}
if ( ! function_exists( 'sanitize_text_field' ) ) {
	function sanitize_text_field( $value ) { return trim( strip_tags( (string) $value ) ); }
}

// Templates enqueue their own stylesheet and call get_header()/get_footer();
// this script prints the header, footer and the stylesheet list itself.
// Article-level template tags used by the decision cockpits.
if ( ! function_exists( 'get_the_modified_date' ) ) {
	function get_the_modified_date() { return '1. September 2026'; }
}
if ( ! function_exists( 'get_the_author' ) ) {
	function get_the_author() { return 'Haşim Üner'; }
}
foreach ( [ 'wp_kses', 'wp_kses_post', 'wp_kses_data' ] as $kses ) {
	if ( ! function_exists( $kses ) ) {
		eval( "function {$kses}( \$html ) { return \$html; }" ); // phpcs:ignore Squiz.PHP.Eval.Discouraged -- test double: markup is already escaped by the template.
	}
}

foreach ( [ 'wp_enqueue_style', 'wp_enqueue_script', 'get_header', 'get_footer' ] as $noop ) {
	if ( ! function_exists( $noop ) ) {
		eval( "function {$noop}() {}" ); // phpcs:ignore Squiz.PHP.Eval.Discouraged -- test double.
	}
}

$theme = '/wp-content/themes/blocksy-child';

ob_start();
try {
	require get_stylesheet_directory() . '/' . $template;
} catch ( Throwable $error ) {
	fwrite( STDERR, 'Template failed: ' . $error->getMessage() . ' at ' . $error->getFile() . ':' . $error->getLine() . "\n" );
	exit( 1 );
}
$body = (string) ob_get_clean();
?>
<!doctype html>
<html lang="de">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Page fixture</title>
<link rel="stylesheet" href="<?php echo esc_attr( $theme ); ?>/fonts.css">
<?php foreach ( $sheets as $sheet ) : ?>
<link rel="stylesheet" href="<?php echo esc_attr( $theme . '/' . $sheet ); ?>">
<?php endforeach; ?>
<style>body { margin: 0; } *, *::before, *::after { box-sizing: border-box; }</style>
</head>
<body class="nx-custom-header-active">
<?php echo nav_test_render( 'template-parts/site-header.php' ); // phpcs:ignore -- rendered template. ?>
<main id="main"><?php
$wrap = (string) getenv( 'PAGE_WRAP' ); // Optional wrapper classes, e.g. the article shell.
echo '' !== $wrap ? '<div class="' . esc_attr( $wrap ) . '">' . $body . '</div>' : $body; // phpcs:ignore -- rendered template.
?></main>
<?php echo nav_test_render( 'template-parts/site-footer.php' ); // phpcs:ignore -- rendered template. ?>
</body>
</html>
