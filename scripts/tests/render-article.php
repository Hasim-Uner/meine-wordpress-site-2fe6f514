<?php
/**
 * Render one real single post (template-parts/single-reader.php) with the real
 * header and footer, for visual comparisons without booting WordPress.
 *
 * Usage: php scripts/tests/render-article.php <slug> <css,css,...>
 *
 * <slug>  a post slug known to the navigation harness (portal contexts below)
 * <css>   comma-separated stylesheet paths below blocksy-child/, in load order
 *         (the route's real enqueue order, see inc/enqueue.php and
 *         inc/article-reader-toc.php)
 *
 * The four Portal-Einordnungen come from inc/blog-provider-posts.php (seed
 * markdown) or the slug-specific decision cockpits; the post body of a seeded
 * post is the real converted markdown. Everything else is a test double.
 */

require __DIR__ . '/navigation-harness.php';

$slug   = $argv[1] ?? 'checkfox-solar-waermepumpe-einordnung';
$sheets = array_filter( explode( ',', $argv[2] ?? '' ) );
$template = 'technisches-seo-performance-fundament' === $slug ? 'page-seo-cornerstone.php' : 'template-parts/single-reader.php';
if ( 'page-seo-cornerstone.php' === $template ) {
	require_once __DIR__ . '/glossary-links-harness.php';
	require_once get_stylesheet_directory() . '/inc/seo-meta.php';
}

$GLOBALS['nav_test'] = [
	'path'     => '/blog/' . $slug . '/',
	'front'    => false,
	'page'     => '',
	'template' => '',
	'post'     => [ 'slug' => $slug, 'categories' => [ 'technisches-seo-performance-fundament' === $slug ? 'seo' : 'leadgenerierung' ] ],
];
$_SERVER['REQUEST_URI'] = $GLOBALS['nav_test']['path'];

require_once get_stylesheet_directory() . '/inc/blog-provider-posts.php';

$article = null;
foreach ( hu_get_lead_provider_posts_seed_data() as $seed ) {
	if ( $slug === $seed['slug'] ) {
		$article = $seed;
	}
}
$GLOBALS['article_test'] = [
	'title'   => $article['title'] ?? 'Einordnung',
	'excerpt' => $article['excerpt'] ?? '',
	'content' => $article ? hu_lead_provider_markdown_to_html( $article['markdown_content'] ) : '',
	'served'  => false,
];

// Editor-owned bodies are outside the fixture. Use their live dossier for routing.
$reader_categories = [
	'server-side-tracking-kosten' => 'wordpress-performance',
	'server-side-tracking-gtm'    => 'tracking',
];
if ( isset( $reader_categories[ $slug ] ) ) {
	$GLOBALS['nav_test']['post']['categories'] = [ $reader_categories[ $slug ] ];
	$GLOBALS['article_test']['excerpt'] = 'Beispiel für die Prüfung der Artikelverweise.';
}

// The reviewed reader references use their actual versioned content,
// shortcode callbacks, canon and modules instead of an empty article double.
if ( in_array( $slug, [ 'wordpress-wartung-kosten', 'website-relaunch', 'wordpress-projekte-auslagern', 'agentic-coding', 'wordpress-seo-keine-anfragen', 'b2b-landingpage-optimieren', 'design-ist-mehr-als-aesthetik', 'meta-ads-fuer-b2b', 'owned-leads-statt-ad-miete', 'core-web-vitals-wachstum-seo-und-roas' ], true ) ) {
	require __DIR__ . '/article-editorial-fixture.php';
}

foreach ( [ 'wp_enqueue_style', 'wp_enqueue_script', 'get_header', 'get_footer', 'the_post_thumbnail', 'comments_template' ] as $noop ) {
	if ( ! function_exists( $noop ) ) {
		eval( "function {$noop}() {}" ); // phpcs:ignore Squiz.PHP.Eval.Discouraged -- test double.
	}
}
$doubles = [
	'get_post' => static function ( ...$a ) { return null; },
	'wp_parse_args' => static function ( $args, $defaults = [] ) { return array_merge( (array) $defaults, (array) $args ); },
	'wp_create_nonce' => static function ( ...$a ) { return ''; },
	'set_query_var' => static function ( $key, $value ) { $GLOBALS['nav_test_query_vars'][ $key ] = $value; },
	'get_query_var' => static function ( ...$a ) { return ''; },
	'wp_reset_postdata' => static function ( ...$a ) { return ''; },
	'is_single'             => static function ( $slug = '' ) { return '' === $slug || $slug === $GLOBALS['nav_test']['post']['slug']; },
	'have_posts'            => static function () { return ! $GLOBALS['article_test']['served']; },
	'the_post'              => static function () { $GLOBALS['article_test']['served'] = true; },
	'get_the_ID'            => static function () { return 1; },
	'has_post_thumbnail'    => static function () { return ! empty( $GLOBALS['article_test']['image'] ); },
	'get_the_title'         => static function () { return $GLOBALS['article_test']['title']; },
	'get_the_excerpt'       => static function () { return $GLOBALS['article_test']['excerpt']; },
	'the_title'             => static function () { echo $GLOBALS['article_test']['title']; },
	'the_excerpt'           => static function () { echo $GLOBALS['article_test']['excerpt']; },
	'get_the_content'       => static function () { return $GLOBALS['article_test']['content']; },
	'the_content'           => static function () { echo $GLOBALS['article_test']['content']; }, // phpcs:ignore
	'get_the_date'          => static function () { return $GLOBALS['article_test']['date'] ?? '1. September 2026'; },
	'get_the_modified_date' => static function () { return '1. September 2026'; },
	'get_the_author'        => static function () { return 'Haşim Üner'; },
	'the_author'            => static function () { echo 'Haşim Üner'; },
	'get_the_author_meta'   => static function () { return ''; },
	'get_avatar'            => static function () { return ''; },
	'get_category_link'     => static function () { return home_url( '/blog/' ); },
];
foreach ( $doubles as $name => $impl ) {
	if ( ! function_exists( $name ) ) {
		$GLOBALS['article_doubles'][ $name ] = $impl;
		eval( "function {$name}( ...\$a ) { return (\$GLOBALS['article_doubles']['{$name}'])( ...\$a ); }" ); // phpcs:ignore Squiz.PHP.Eval.Discouraged -- test double.
	}
}

// related-content.php queries siblings; the fixture has none.
if ( ! class_exists( 'WP_Query' ) ) {
	class WP_Query {
		public $posts = [];
		public $found_posts = 0;
		public function __construct( $args = [] ) {}
		public function have_posts() { return false; }
		public function the_post() {}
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
<title>Article fixture</title>
<link rel="stylesheet" href="<?php echo esc_attr( $theme ); ?>/fonts.css">
<?php foreach ( $sheets as $sheet ) : ?>
<link rel="stylesheet" href="<?php echo esc_attr( $theme . '/' . $sheet ); ?>">
<?php endforeach; ?>
<style>body { margin: 0; } *, *::before, *::after { box-sizing: border-box; }</style>
</head>
<body class="single single-post nx-custom-header-active<?php echo ( function_exists( 'hu_ratgeber' ) && null !== hu_ratgeber( $slug ) ) || ! empty( $GLOBALS['article_test']['bausteine'] ) ? ' hu-bausteine' : ''; ?>">
<?php echo $body; // phpcs:ignore -- rendered template. ?>
<?php echo nav_test_render( 'template-parts/site-footer.php' ); // phpcs:ignore -- rendered template. ?>
<?php foreach ( $GLOBALS['article_test']['scripts'] ?? [] as $script ) : ?>
<script src="<?php echo esc_attr( $theme . '/assets/js/' . $script . '.js' ); ?>"></script>
<?php endforeach; ?>
</body>
</html>
