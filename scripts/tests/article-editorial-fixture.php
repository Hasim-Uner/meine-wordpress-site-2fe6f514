<?php
/** WordPress boundary for editorial seed articles and a dated live layout snapshot, never live data. */
function add_shortcode( $tag, $callback ) { $GLOBALS['article_shortcodes'][ $tag ] = $callback; }
function shortcode_atts( $defaults, $atts, $name = '' ) { return array_merge( $defaults, (array) $atts ); }
function wp_parse_args( $args, $defaults = [] ) { return array_merge( $defaults, (array) $args ); }
function sanitize_text_field( $value ) { return strip_tags( (string) $value ); }
function number_format_i18n( $value, $decimals = 0 ) { return number_format( $value, $decimals, ',', '.' ); }
function hu_faq_schema_skip_attribute() { return 'data-hu-schema-skip'; }
function locate_template( $file ) { $path = get_stylesheet_directory() . '/' . $file; return is_file( $path ) ? $path : ''; }
function do_shortcode( $content ) {
	// Only the registered, quoted attributes in the repo seeds are supported.
	return preg_replace_callback( '~\[(hu_[a-z_]+)([^\]]*)\](?:(.*?)\[/\1\])?~s', static function ( $m ) {
		if ( ! isset( $GLOBALS['article_shortcodes'][ $m[1] ] ) ) { throw new RuntimeException( 'Unknown fixture shortcode: ' . $m[1] ); }
		preg_match_all( '~([a-z_]+)="([^"]*)"~', $m[2], $attrs, PREG_SET_ORDER );
		$atts = [];
		foreach ( $attrs as $attr ) { $atts[ $attr[1] ] = $attr[2]; }
		return ( $GLOBALS['article_shortcodes'][ $m[1] ] )( $atts, $m[3] ?? null );
	}, $content );
}
function the_post_thumbnail( $size = '', $attrs = [] ) {
	$image = $GLOBALS['article_test'];
	$src = $image['image_src'] ?? get_stylesheet_directory_uri() . '/assets/img/blog/' . $image['image'];
	echo '<img width="' . (int) ( $image['image_width'] ?? 2400 ) . '" height="' . (int) ( $image['image_height'] ?? 1260 ) . '" src="' . esc_url( $src ) . '" alt="' . esc_attr( $image['image_alt'] ?? $image['title'] ) . '"';
	foreach ( $attrs as $key => $value ) { echo ' ' . esc_attr( $key ) . '="' . esc_attr( $value ) . '"'; }
	echo '>';
}
foreach ( [ 'canon/market-canon', 'shortcodes', 'editorial-bausteine', 'wartung-rechner', 'ratgeber', 'article-website-relaunch' ] as $module ) {
	require_once get_stylesheet_directory() . '/inc/' . $module . '.php';
}
// Der Glossar-Baustein braucht das Register aus der Datenbank; hier zählt nur seine Form.
add_shortcode( 'hu_begriff', static function ( $atts, $content = null ) {
	return '<a class="glossary-autolink" href="' . esc_url( home_url( '/glossar/' . ( $atts['slug'] ?? '' ) . '/' ) ) . '">' . esc_html( (string) $content ) . '</a>';
} );
if ( 'design-ist-mehr-als-aesthetik' === $slug ) {
	require_once get_stylesheet_directory() . '/inc/article-covers.php';
	$cover  = hu_get_article_covers()[ $slug ];
	$source = file_get_contents( get_stylesheet_directory() . '/assets/content/blog/design-ist-mehr-als-aesthetik-v2.html' );
	$GLOBALS['article_test'] = [
		'title'        => 'Design ist kein Geschmack. Es ist Architektur.',
		'excerpt'      => '',
		'content'      => do_shortcode( $source ),
		'source'       => $source,
		'image'        => basename( $cover['asset'] ),
		'image_alt'    => $cover['alt'],
		'image_width'  => 1600,
		'image_height' => 840,
		'date'         => '10. September 2025',
		'served'       => false,
		'scripts'      => [ 'leiste', 'nexus-core', 'single-editorial', 'article-reader-toc', 'article-design-aesthetics' ],
	];
	$GLOBALS['nav_test']['path']               = '/' . $slug . '/';
	$GLOBALS['nav_test']['post']['categories'] = [ 'cro' ];
	return;
}
if ( null !== hu_ratgeber( $slug ) ) {
	require_once get_stylesheet_directory() . '/inc/article-agency-outsourcing.php';
	require_once get_stylesheet_directory() . '/inc/article-agentic-coding.php';
	$ratgeber = hu_ratgeber( $slug );
	$source   = hu_ratgeber_source( $slug );
	$GLOBALS['article_test'] = [
		'title'        => $ratgeber['title'],
		'excerpt'      => $ratgeber['excerpt'],
		'content'      => do_shortcode( $source ),
		'source'       => $source,
		'image'        => $ratgeber['motiv'] . '.webp',
		'image_width'  => 1600,
		'image_height' => 840,
		'date'         => '24. September 2026',
		'served'       => false,
		'scripts'      => [ 'leiste', 'nexus-core', 'single-editorial', 'article-reader-toc', 'editorial-bausteine', 'ratgeber' ],
	];
	$GLOBALS['nav_test']['path']               = '/' . $slug . '/';
	$GLOBALS['nav_test']['post']['categories'] = [ in_array( $slug, [ 'website-relaunch', 'wordpress-seo-keine-anfragen' ], true ) ? 'cro' : 'wordpress-performance' ];
	return;
}

if ( 'b2b-landingpage-optimieren' === $slug ) {
	require_once get_stylesheet_directory() . '/inc/article-content-hygiene-landingpage.php';
	// Standard ist der Stand vom 01.11.2026: An ihm haengen die Tests fuer .kpi-table und .faq-item.
	// HU_ARTICLE_BODY=aktuell rendert die Fassung, die das Modul einmalig in den Beitrag uebernimmt.
	$reviewed = 'aktuell' === getenv( 'HU_ARTICLE_BODY' );
	$source   = $reviewed ? hu_landingpage_article_source() : file_get_contents( __DIR__ . '/../../docs/briefings/blog-agency-landingpage/landingpage-live-2026-11-01.html' );
	$GLOBALS['article_test'] = [
		'title' => $reviewed ? 'B2B-Landingpage optimieren: Wo gehen passende Anfragen verloren?' : 'B2B-Landingpage optimieren: Struktur, Proof und CTA systematisch verbessern',
		'excerpt' => $reviewed ? 'Eine Anzeige verspricht eine Preisauskunft, das Formular verlangt einen Gesprächstermin. An solchen Übergängen zeigt sich, was Sie an Ihrer Landingpage zuerst ändern sollten.' : hu_landingpage_article_reader_excerpt(),
		'content' => $reviewed ? do_shortcode( $source ) : $source,
		'image' => true,
		'image_src' => 'https://hasimuener.de/__article_fixture__/landing-cover.png',
		'image_width' => 1200,
		'image_height' => 1200,
		'served' => false,
		'bausteine' => $reviewed,
		'scripts' => $reviewed ? [ 'leiste', 'nexus-core', 'single-editorial', 'article-reader-toc', 'editorial-bausteine' ] : [ 'leiste', 'nexus-core', 'single-editorial', 'article-reader-toc' ],
	];
	$GLOBALS['nav_test']['path'] = '/' . $slug . '/';
	$GLOBALS['nav_test']['post']['categories'] = [ 'cro' ];
	return;
}

if ( in_array( $slug, [ 'meta-ads-fuer-b2b', 'owned-leads-statt-ad-miete' ], true ) ) {
	require_once get_stylesheet_directory() . '/inc/article-b2b-campaign-guides.php';
	require_once get_stylesheet_directory() . '/inc/article-covers.php';
	$guide  = hu_b2b_campaign_guides()[ $slug ];
	$cover  = hu_get_article_covers()[ $slug ];
	$source = hu_b2b_campaign_guide_source( $slug );
	$GLOBALS['article_test'] = [
		'title'        => $guide['title'],
		'excerpt'      => $guide['excerpt'],
		'content'      => do_shortcode( $source ),
		'source'       => $source,
		'image'        => basename( $cover['asset'] ),
		'image_alt'    => $cover['alt'],
		'image_width'  => 1600,
		'image_height' => 840,
		'date'         => '24. Dezember 2026',
		'served'       => false,
		'scripts'      => [ 'leiste', 'nexus-core', 'single-editorial', 'article-reader-toc', 'editorial-bausteine' ],
	];
	$GLOBALS['nav_test']['path']               = '/' . $slug . '/';
	$GLOBALS['nav_test']['post']['categories'] = [ 'leadgenerierung' ];
	return;
}

if ( 'core-web-vitals-wachstum-seo-und-roas' === $slug ) {
	require_once get_stylesheet_directory() . '/inc/article-core-web-vitals.php';
	$source = hu_core_web_vitals_article_source();
	$GLOBALS['article_test'] = [
		'title'     => 'Core Web Vitals in WordPress: messen, einordnen, optimieren',
		'excerpt'   => hu_core_web_vitals_article_excerpt(),
		'content'   => do_shortcode( $source ),
		'source'    => $source,
		'date'      => '6. September 2025',
		'served'    => false,
		'bausteine' => true,
		'scripts'   => [ 'leiste', 'nexus-core', 'single-editorial', 'article-reader-toc', 'editorial-bausteine' ],
	];
	$GLOBALS['nav_test']['path']               = '/' . $slug . '/';
	$GLOBALS['nav_test']['post']['categories'] = [ 'wordpress-performance' ];
	return;
}

require_once get_stylesheet_directory() . '/inc/article-wordpress-wartung-kosten.php';
$identity = hu_wartung_kosten_editorial_post_data();
$source   = file_get_contents( get_stylesheet_directory() . '/assets/content/blog/' . $slug . '.html' );
$GLOBALS['article_test'] = [
	'title' => $identity['post_title'],
	'excerpt' => $identity['post_excerpt'],
	'content' => do_shortcode( $source ),
	'source' => $source,
	'image' => 'wordpress-wartung-kosten-hero-butter.png',
	'date' => '26. Oktober 2026',
	'served' => false,
	'scripts' => [ 'leiste', 'nexus-core', 'single-editorial', 'article-reader-toc', 'editorial-bausteine', 'wartung-rechner' ],
];
$GLOBALS['nav_test']['path'] = '/' . $slug . '/';
$GLOBALS['nav_test']['post']['categories'] = [ 'wordpress-performance' ];
