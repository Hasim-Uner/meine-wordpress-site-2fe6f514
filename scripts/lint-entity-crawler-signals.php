<?php
/**
 * Static checks for the two signal layers AI search systems read first:
 * the crawler policy in robots.txt and the identity claims in the schema graph.
 *
 * Both are built in PHP inside the theme, so a broken edit is only visible after
 * a deploy. This harness stubs the handful of WordPress functions the two
 * modules touch, renders them, and asserts the invariants that actually matter.
 * It is not a WordPress test suite and does not try to be one.
 *
 * Usage: php scripts/lint-entity-crawler-signals.php
 * Exit 0 = all invariants hold, 1 = at least one finding.
 */

define( 'ABSPATH', __DIR__ );

$GLOBALS['hu_lint_failures'] = 0;

/**
 * @param bool   $condition Assertion result.
 * @param string $message   What was asserted.
 * @return void
 */
function hu_lint_assert( $condition, $message ) {
	if ( $condition ) {
		echo "OK:   {$message}\n";
		return;
	}

	echo "FAIL: {$message}\n";
	$GLOBALS['hu_lint_failures']++;
}

// --- Minimal WordPress surface -------------------------------------------

function get_stylesheet_directory_uri() { return 'https://hasimuener.de/wp-content/themes/blocksy-child'; }

function home_url( $path = '/' ) {
	$path = (string) $path;

	if ( '' === $path ) {
		return 'https://hasimuener.de';
	}

	return 'https://hasimuener.de' . ( '/' === $path[0] ? $path : '/' . $path );
}

function content_url( $path = '' ) {
	return 'https://hasimuener.de/wp-content' . (string) $path;
}

function trailingslashit( $string ) {
	return rtrim( (string) $string, '/\\' ) . '/';
}

function add_action() {}
function add_filter() {}
function remove_action() {}
function get_option( $option ) {
	return 'blog_charset' === $option ? 'UTF-8' : '';
}
// hu_get_profile_image_url() comes from helpers.php below; do not stub it.
function hu_get_brand_logo_url() {
	return 'https://hasimuener.de/wp-content/uploads/logo.webp';
}
function untrailingslashit( $string ) {
	return rtrim( (string) $string, '/' );
}
function wp_parse_url( $url, $component = -1 ) {
	return -1 === $component ? parse_url( $url ) : parse_url( $url, $component );
}
// Returning nothing from the page lookups makes every URL resolver fall back to
// its hardcoded default. Those defaults are what the live site serves today —
// verified by diffing this render against https://hasimuener.de/llms.txt — so
// the offline render stays faithful without a database.
function get_page_by_path() {
	return null;
}
function get_posts() {
	return [];
}
function get_permalink() {
	return false;
}
function get_post_status() {
	return false;
}
function get_term_by() {
	return false;
}
function get_term_link() {
	return false;
}
function is_wp_error( $thing ) {
	return false;
}
function sanitize_title( $title ) {
	$title = strtolower( (string) $title );
	$title = preg_replace( '/[^a-z0-9]+/', '-', $title );

	return trim( (string) $title, '-' );
}
function add_query_arg( $args, $url ) {
	$query = urldecode( http_build_query( (array) $args ) );

	return $url . ( false === strpos( $url, '?' ) ? '?' : '&' ) . $query;
}
// Needed by inc/commercial-routing.php, which schema-positioning.php uses
// to resolve the offer catalog's destination routes.
function sanitize_key( $key ) {
	return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $key ) );
}
// The route map is filterable at runtime. Returning the unfiltered value is the
// right stub here: this harness asserts what the theme itself states, and a
// filter that only exists on the live site is not part of that claim.
function apply_filters( $hook, $value ) {
	return $value;
}

require_once __DIR__ . '/../blocksy-child/inc/robots-txt.php';
require_once __DIR__ . '/../blocksy-child/inc/canon/messaging-canon.php';
require_once __DIR__ . '/../blocksy-child/inc/canon/pricing-canon.php'; // llms.txt liest Solar- und Marktcheck-Preise aus dem Kanon.
require_once __DIR__ . '/../blocksy-child/inc/canon/diagnose-canon.php';
require_once __DIR__ . '/../blocksy-child/inc/canon/e3-proof-canon.php';
require_once __DIR__ . '/../blocksy-child/inc/org-schema.php';
require_once __DIR__ . '/../blocksy-child/inc/helpers.php';
require_once __DIR__ . '/../blocksy-child/inc/llms-txt.php';
require_once __DIR__ . '/../blocksy-child/inc/commercial-routing.php';
require_once __DIR__ . '/../blocksy-child/inc/final-cut-authority.php';
require_once __DIR__ . '/../blocksy-child/inc/schema-positioning.php';

// --- robots.txt -----------------------------------------------------------

echo "\n########## robots.txt ##########\n\n";

$robots = nexus_get_robots_txt_content();
$groups = nexus_get_robots_txt_agent_groups();

// The vendors document one agent per purpose. Losing a search agent is the
// expensive mistake: it removes the site from that assistant's citable index.
$required_agents = [
	'OAI-SearchBot',
	'Claude-SearchBot',
	'PerplexityBot',
	'ChatGPT-User',
	'Claude-User',
	'Perplexity-User',
	'GPTBot',
	'ClaudeBot',
	'*',
];

foreach ( $required_agents as $agent ) {
	hu_lint_assert(
		in_array( $agent, nexus_get_robots_txt_user_agents(), true ),
		"robots.txt addresses User-agent: {$agent}"
	);
}

hu_lint_assert(
	1 === preg_match( '/^Sitemap: https:\/\/hasimuener\.de\/wp-sitemap\.xml$/m', $robots ),
	'robots.txt ends with an absolute Sitemap directive'
);

hu_lint_assert(
	false === strpos( $robots, "\nDisallow: /\n" ),
	'robots.txt contains no blanket Disallow: /'
);

// A named group makes that agent ignore the `*` group, so an agent that is
// named but left without rules ends up with no directives at all.
$blocks = preg_split( '/\n\s*\n/', trim( $robots ) );
$agents_in_blocks = 0;

foreach ( (array) $blocks as $block ) {
	if ( false === strpos( $block, 'User-agent:' ) ) {
		continue;
	}

	$agents_in_blocks += preg_match_all( '/^User-agent: /m', $block );

	hu_lint_assert(
		false !== strpos( $block, 'Allow: /' )
			&& false !== strpos( $block, 'Disallow: /wp-admin/' )
			&& false !== strpos( $block, 'Allow: /wp-admin/admin-ajax.php' ),
		'robots.txt group carries the full rule set: ' . trim( explode( "\n", ltrim( $block, "# \n" ) )[0] )
	);
}

hu_lint_assert(
	$agents_in_blocks === count( nexus_get_robots_txt_user_agents() ),
	'every declared user agent appears in a rendered group'
);

// --- llms.txt -------------------------------------------------------------

echo "\n########## llms.txt ##########\n\n";

$llms_rendered = nexus_get_llms_txt_content();
$llms_snapshot = (string) file_get_contents( __DIR__ . '/../llms.txt' );

hu_lint_assert(
	false !== strpos( $llms_rendered, sprintf( 'in %d Werktagen', (int) hu_diagnose_canon()['primary_days'] ) ),
	'llms.txt renders the analysis delivery window from the loaded diagnosis canon'
);
hu_lint_assert(
	false !== strpos( $llms_rendered, hu_e3_metric( 'sst_effect' ) . ' niedriger' ) && '' !== hu_e3_metric( 'sst_effect' ),
	'llms.txt renders the tracking case metric from the loaded proof canon'
);

// AGENTS.md points every repo agent at the root llms.txt as the canonical route
// index, but the file the site actually serves is generated by llms-txt.php.
// A hand-edited snapshot silently drifts — it published a stale intake focus
// (followup_scope) while the live route used implementation_scope.
// Regenerate with: php scripts/lint-entity-crawler-signals.php --write-llms
if ( in_array( '--write-llms', (array) ( $argv ?? [] ), true ) ) {
	file_put_contents( __DIR__ . '/../llms.txt', $llms_rendered );
	echo "llms.txt neu geschrieben.\n";
	$llms_snapshot = $llms_rendered;
}

hu_lint_assert(
	$llms_snapshot === $llms_rendered,
	'root llms.txt matches the rendered route index (regenerate with --write-llms)'
);

preg_match_all( '/^- \[[^\]]+\]\(([^)]+)\)/m', $llms_rendered, $link_matches );
$llms_paths = $link_matches[1];

hu_lint_assert(
	count( $llms_paths ) > 0,
	'llms.txt lists routes at all'
);

// Links outside the route lists are advertised just as loudly. The intro
// carries one to the imprint as the NAP source, and it was not covered here: a
// wrong URL-map key rendered a dead /n/ silently, because every resolver falls
// back to a hardcoded default instead of failing. Validate every markdown link;
// the list-item set above stays separate for the count and duplicate rules,
// which are about the route index itself, not about links in prose.
preg_match_all( '/\[[^\]]+\]\(([^)]+)\)/', $llms_rendered, $all_link_matches );
$llms_linked_paths = array_values( array_unique( $all_link_matches[1] ) );

// The key the intro reads must exist in the map. This is the check that would
// have caught the dead imprint link: a missing key is invisible at runtime.
$primary_url_map = nexus_get_primary_public_url_map();

hu_lint_assert(
	isset( $primary_url_map['impressum'] ),
	'primary URL map exposes the imprint route under the key llms.txt reads'
);

hu_lint_assert(
	false !== mb_strpos( $llms_rendered, '](' . nexus_get_llms_txt_markdown_path( $primary_url_map['impressum'] ?? '' ) . ')' ),
	'llms.txt intro links the imprint route the URL map resolves'
);

$retired = nexus_get_retired_gone_paths();

foreach ( $llms_linked_paths as $path ) {
	hu_lint_assert(
		'/' === substr( $path, 0, 1 ),
		"llms.txt route is root-relative: {$path}"
	);

	// Strip query and fragment before comparing: /kontakt/?type=... is the
	// /kontakt/ route, and #marktcheck is a section of its page.
	$bare = strtok( strtok( $path, '?' ), '#' );
	$bare = '/' === $bare ? '/' : rtrim( $bare, '/' ) . '/';

	hu_lint_assert(
		! in_array( $bare, $retired, true ),
		"llms.txt route is not retired (410): {$bare}"
	);
}

hu_lint_assert(
	count( $llms_paths ) === count( array_unique( $llms_paths ) )
		|| count( $llms_paths ) - count( array_unique( $llms_paths ) ) <= 2,
	'llms.txt repeats at most the two deliberate cross-section entries'
);

// --- Redirects ------------------------------------------------------------

echo "\n########## Redirect-Matrix ##########\n\n";

$redirect_map = nexus_get_legacy_offer_redirect_map();
$retired      = nexus_get_retired_gone_paths();

/**
 * Reduce an absolute or relative URL to its comparable path.
 *
 * @param string $url URL or path.
 * @return string
 */
$to_path = static function ( $url ) {
	$path = (string) wp_parse_url( (string) $url, PHP_URL_PATH );

	return '' === $path || '/' === $path ? '/' : rtrim( $path, '/' ) . '/';
};

$source_paths = array_map( $to_path, array_keys( $redirect_map ) );

foreach ( $redirect_map as $source => $target ) {
	$target_path = $to_path( $target );

	// A target that is itself a source produces a 301 chain. Every hop costs
	// crawl budget and dilutes the signal the consolidation was meant to bundle.
	hu_lint_assert(
		! in_array( $target_path, $source_paths, true ),
		"redirect target is not itself redirected: {$source} -> {$target_path}"
	);

	// A target that is retired answers 410, so the redirect would land on a
	// dead end instead of a successor.
	hu_lint_assert(
		! in_array( $target_path, $retired, true ),
		"redirect target is not a retired (410) path: {$source} -> {$target_path}"
	);

	hu_lint_assert(
		$to_path( $source ) !== $target_path,
		"redirect does not loop onto itself: {$source}"
	);
}

// A path cannot both redirect and answer 410; whichever hook runs first wins
// and the other rule becomes a lie in the source.
$conflicting = array_intersect( $source_paths, $retired );

hu_lint_assert(
	[] === $conflicting,
	'no path is both redirected and retired (conflict: ' . implode( ', ', $conflicting ) . ')'
);

// The route index must not advertise a path that redirects.
foreach ( $llms_linked_paths as $path ) {
	$bare = strtok( strtok( $path, '?' ), '#' );
	$bare = '/' === $bare ? '/' : rtrim( $bare, '/' ) . '/';

	hu_lint_assert(
		! in_array( $bare, $source_paths, true ),
		"llms.txt route is not a redirect source: {$bare}"
	);
}

// --- Homepage/Freelancer content migration --------------------------------
// Exercise the real redirect handler; intercept headers instead of exiting PHP.
function wp_unslash( $value ) { return stripslashes( (string) $value ); }
function is_admin() { return false; }
function wp_doing_ajax() { return false; }
function is_feed() { return false; }
function is_front_page() { return ! empty( $GLOBALS['hu_migration_front'] ); }
function is_page( $slug = '' ) { return $slug === ( $GLOBALS['hu_migration_slug'] ?? '' ); }
function is_page_template( $template = '' ) { return $template === ( $GLOBALS['hu_migration_template'] ?? '' ); }
function wp_safe_redirect( $url, $status = 302 ) { throw new RuntimeException( $url, $status ); }
function remove_query_arg( $keys, $url ) {
	$fragment_parts = explode( '#', $url, 2 );
	$fragment = isset( $fragment_parts[1] ) ? '#' . $fragment_parts[1] : '';
	$parts = explode( '?', $fragment_parts[0], 2 );
	if ( count( $parts ) < 2 ) { return $parts[0] . $fragment; }
	$kept = array_filter( explode( '&', $parts[1] ), static function ( $part ) use ( $keys ) {
		return ! in_array( rawurldecode( explode( '=', $part, 2 )[0] ), $keys, true );
	} );
	return $parts[0] . ( $kept ? '?' . implode( '&', $kept ) : '' ) . $fragment;
}

// The homepage description reads its price anchor from the pricing canon,
// the same getter the visible offer uses.
require_once __DIR__ . '/../blocksy-child/inc/canon/pricing-canon.php';
require_once __DIR__ . '/../blocksy-child/inc/seo-meta.php';

echo "\n########## Homepage consolidation ##########\n\n";
$scenarios = [
	[ '/wordpress-freelancer-hannover/', '', '', '', false, home_url( '/' ) ],
	[ '/wordpress-freelancer-hannover', '', '', '', false, home_url( '/' ) ],
	[ '/wordpress-freelancer-hannover/', 'utm_source=google&utm_campaign=WP%20Hannover&gclid=abc&focus=relaunch', '', '', false, home_url( '/?utm_source=google&utm_campaign=WP%20Hannover&gclid=abc&focus=relaunch' ) ],
	[ '/', 'page_id=123&utm_source=mail', 'wordpress-freelancer-hannover', '', false, home_url( '/?utm_source=mail' ) ],
	[ '/', 'pagename=wordpress-freelancer-hannover&paged=2', 'wordpress-freelancer-hannover', '', false, home_url( '/' ) ],
	[ '/old-template-alias/', 'preview=true&preview_id=123', '', 'page-wordpress-freelancer-hannover.php', false, home_url( '/' ) ],
	[ '/', '', '', 'page-wordpress-freelancer-hannover.php', true, null ],
	[ '/wordpress-agentur-hannover/', '', 'wordpress-agentur-hannover', '', false, null ],
	[ '/whitelabel-retainer/', '', 'whitelabel-retainer', '', false, null ],
	[ '/solar-waermepumpen-leadgenerierung/', '', 'solar-waermepumpen-leadgenerierung', '', false, null ],
	[ '/kunden-gewinnen-solarteure/', '', '', '', false, home_url( '/solar-waermepumpen-leadgenerierung/' ) ],
	[ '/lead-funnel-solar', 'utm_source=linkedin', '', '', false, home_url( '/solar-waermepumpen-leadgenerierung/?utm_source=linkedin#strecke' ) ],
	[ '/eigene-leadgenerierung-vs-portale/', '', '', '', false, home_url( '/solar-leads-kaufen-alternative/#vergleich' ) ],
	[ '/cost-per-lead-photovoltaik/', '', '', '', false, home_url( '/solar-leads-kaufen-alternative/#kosten' ) ],
	[ '/qualifizierte-pv-anfragen/', '', '', '', false, home_url( '/solar-leads-kaufen-alternative/#qualitaet' ) ],
	[ '/', 'page_id=42&utm_source=mail', 'lead-funnel-solar', '', false, home_url( '/solar-waermepumpen-leadgenerierung/?utm_source=mail#strecke' ) ],
	[ '/old-solar-template/', 'pagename=old&gclid=abc', '', 'page-cost-per-lead-photovoltaik.php', false, home_url( '/solar-leads-kaufen-alternative/?gclid=abc#kosten' ) ],
	[ '/solar-leads-kaufen-alternative/', '', 'solar-leads-kaufen-alternative', 'page-eigene-leadgenerierung-vs-portale.php', false, null ],
	[ '/solar-leads-kosten-studie/', '', '', '', false, home_url( '/solar-leads-kaufen-alternative/#kosten' ) ],
	[ '/b2b-solar-leads/', 'utm_source=mail', '', '', false, home_url( '/solar-waermepumpen-leadgenerierung/?utm_source=mail#gewerbe' ) ],
	[ '/wattfox-solar-leads-einordnung/', '', '', '', false, home_url( '/solar-leads-kaufen-alternative/#anbieter' ) ],
	[ '/aroundhome-solar-einordnung/', '', '', '', false, null ],
];
foreach ( $scenarios as $i => [ $path, $query, $slug, $template, $front, $expected ] ) {
	$_SERVER['REQUEST_URI'] = $path . ( $query ? '?' . $query : '' );
	$_SERVER['QUERY_STRING'] = $query;
	$GLOBALS['hu_migration_slug'] = $slug;
	$GLOBALS['hu_migration_template'] = $template;
	$GLOBALS['hu_migration_front'] = $front;
	$actual = null;
	$status = null;
	try {
		nexus_redirect_legacy_offer_paths();
	} catch ( RuntimeException $redirect ) {
		$actual = $redirect->getMessage();
		$status = $redirect->getCode();
	}
	hu_lint_assert( $actual === $expected && ( null === $expected || 301 === $status ), 'migration scenario ' . ( $i + 1 ) . ': ' . $path );
}
$_SERVER['REQUEST_URI'] = '/';
$_SERVER['QUERY_STRING'] = '';
$GLOBALS['hu_migration_front'] = true;
$GLOBALS['hu_migration_slug'] = '';
$GLOBALS['hu_migration_template'] = '';

hu_lint_assert( home_url( '/' ) === hu_get_commercial_route( 'freelancer' ), 'Freelancer commercial route owns root' );
hu_lint_assert( in_array( 'wordpress-freelancer-hannover', nexus_get_sitemap_excluded_slugs(), true ), 'retired Freelancer route excluded from sitemap' );
$service = hu_get_wordpress_freelancer_service_schema();
$homepage = hu_normalize_positioned_schema_node( [ '@id' => home_url( '/#webpage' ) ] );
hu_lint_assert( home_url( '/#service' ) === $service['@id'] && home_url( '/' ) === $service['url'], 'Service identity and URL move to homepage' );
hu_lint_assert( $service['@id'] === $homepage['mainEntity']['@id'], 'homepage WebPage references its Service' );
hu_lint_assert( hu_get_homepage_title() === $homepage['name'], 'homepage schema and SEO title agree' );
$template_html = (string) file_get_contents( __DIR__ . '/../blocksy-child/front-page.php' );
$film = hu_get_homepage_film_schema();
hu_lint_assert( false !== strpos( $template_html, $film['description'] ), 'homepage film schema repeats the visible caption' );
foreach ( [ 'thumbnailUrl', 'contentUrl' ] as $film_key ) {
	hu_lint_assert( is_file( __DIR__ . '/../blocksy-child/assets/video/startseite/' . basename( $film[ $film_key ] ) ), 'homepage film schema points to an existing file: ' . $film_key );
}
foreach ( $service['hasOfferCatalog']['itemListElement'] as $offer ) {
	$anchor = wp_parse_url( $offer['itemOffered']['url'], PHP_URL_FRAGMENT );
	hu_lint_assert( false !== strpos( $template_html, "'id' => '" . $anchor . "'" ), 'Service offer retains visible homepage anchor: ' . $anchor );
}

// White-Label uses four distinct offer anchors. Render the same centralized
// schema nodes as wp_head, then resolve them against the template's offer map.
require_once __DIR__ . '/../blocksy-child/inc/canon/pricing-canon.php';
$wl_nodes = hu_get_whitelabel_schema_nodes();
$wl_service = array_values( array_filter( $wl_nodes, static function ( $node ) { return 'Service' === $node['@type']; } ) )[0];
$wl_faq = array_values( array_filter( $wl_nodes, static function ( $node ) { return 'FAQPage' === $node['@type']; } ) )[0];
$wl_template = (string) file_get_contents( __DIR__ . '/../blocksy-child/page-whitelabel-retainer.php' );
$wl_offers = $wl_service['hasOfferCatalog']['itemListElement'];
hu_lint_assert( 'BusinessAudience' === $wl_service['audience']['@type'], 'White-Label Service addresses agencies' );
hu_lint_assert( 4 === count( $wl_offers ), 'White-Label catalog contains all four agency offers' );
foreach ( $wl_offers as $offer ) {
	$anchor = wp_parse_url( $offer['url'], PHP_URL_FRAGMENT );
	hu_lint_assert( $offer['@id'] === $offer['url'], 'White-Label Offer ID is its public URL: ' . $anchor );
	hu_lint_assert( false !== strpos( $wl_template, "'id' => '" . $anchor . "'" ), 'White-Label Offer retains its visible anchor: ' . $anchor );
}
foreach ( nexus_get_whitelabel_faq_items() as $i => $item ) {
	hu_lint_assert( $item['question'] === $wl_faq['mainEntity'][ $i ]['name'] && $item['answer'] === $wl_faq['mainEntity'][ $i ]['acceptedAnswer']['text'], 'White-Label FAQ schema retains the visible answer: ' . $item['key'] );
}
hu_lint_assert( 5 === count( $wl_faq['mainEntity'] ), 'White-Label FAQ has five visible answers' );

// --- Entity graph ---------------------------------------------------------

echo "\n########## Person / Organization ##########\n\n";

$person_same_as   = hu_person_same_as_urls();
$business_same_as = hu_business_same_as_urls();
$person           = hu_get_person_node();

hu_lint_assert(
	'https://hasimuener.de/hasim-uener/#person' === hu_person_schema_id(),
	'Person node has one canonical @id'
);

hu_lint_assert(
	'Haşim Üner' === $person['name'],
	'Person.name uses the canonical Turkish spelling'
);

hu_lint_assert(
	! in_array( $person['name'], (array) $person['alternateName'], true ),
	'Person.alternateName does not repeat the canonical name'
);

// The core entity-resolution invariant. Person and Organization are two nodes
// with two @ids; an identical sameAs set claims they are one entity and makes
// worksFor/founder between them meaningless. Compare normalized: a trailing
// slash does not make two profile URLs different entities.
$normalize = static function ( array $urls ) {
	return array_map(
		static function ( $url ) {
			return rtrim( strtolower( (string) $url ), '/' );
		},
		$urls
	);
};

$overlap = array_intersect( $normalize( $person_same_as ), $normalize( $business_same_as ) );

hu_lint_assert(
	[] === $overlap,
	'Person.sameAs and Organization.sameAs share no URL (overlap: ' . implode( ', ', $overlap ) . ')'
);

// Verified 2026-09: github.com/Hasim-hannover is the personal user account
// (the ORCID record lists it as a researcher URL), github.com/Hasim-Uner is the
// organization account that owns the production repositories.
hu_lint_assert(
	in_array( 'https://github.com/Hasim-hannover', $person_same_as, true ),
	'Person.sameAs carries the personal GitHub account'
);

hu_lint_assert(
	! in_array( 'https://github.com/Hasim-Uner', $person_same_as, true )
		&& ! in_array( 'https://github.com/Hasim-Uner/', $person_same_as, true ),
	'Person.sameAs does not claim the GitHub organization'
);

hu_lint_assert(
	in_array( 'https://github.com/Hasim-Uner', $business_same_as, true ),
	'Organization.sameAs carries the GitHub organization'
);

// ORCID identifies a researcher, never an organization.
hu_lint_assert(
	[] === array_filter( $business_same_as, static function ( $url ) {
		return false !== strpos( $url, 'orcid.org' );
	} ),
	'Organization.sameAs carries no ORCID identifier'
);

foreach ( array_merge( $person_same_as, $business_same_as ) as $url ) {
	hu_lint_assert(
		1 === preg_match( '#^https://#', $url ) && false !== filter_var( $url, FILTER_VALIDATE_URL ),
		"sameAs entry is an absolute https URL: {$url}"
	);
}

// The strongest guard against the bug class this file exists for: the
// positioning layer rewrites the identity nodes at render time, so a wrong
// value in the graph builder stays invisible in the HTML while every direct
// caller of hu_get_person_node() still gets it. If builder and normalizer
// agree, normalizing is a no-op. Any future divergence — jobTitle,
// description, knowsAbout, anything — fails here instead of hiding.
$normalized_person = hu_normalize_positioned_schema_node( $person );
$person_drift      = [];

foreach ( $normalized_person as $field => $value ) {
	if ( ! array_key_exists( $field, $person ) || $person[ $field ] !== $value ) {
		$person_drift[] = $field;
	}
}

hu_lint_assert(
	[] === $person_drift,
	'positioning layer is a no-op on the Person node (drifting: ' . implode( ', ', $person_drift ) . ')'
);

hu_lint_assert(
	! in_array( 'Medienwissenschaft', (array) $person['knowsAbout'], true ),
	'Person.knowsAbout carries no publicist topic — sameAs links the spheres, knowsAbout states the expertise'
);

// Schema and visible content must tell the same story. The person hub surfaces
// a subset of the profiles as rel="me" links; every URL it links must be a
// profile the Person node actually claims, or the page corroborates something
// the graph does not say (and vice versa: a sameAs nobody can see is asserted,
// not verifiable).
$about_template = (string) file_get_contents( __DIR__ . '/../blocksy-child/page-hasim-uener.php' );

hu_lint_assert(
	false === strpos( $about_template, 'hasimuener.org' )
		&& false === strpos( implode( ' ', $person_same_as ), 'hasimuener.org' ),
	'Retired journal is absent from the profile and Person.sameAs'
);

foreach ( [ 'https://www.linkedin.com/in/hasim-uener/', 'https://github.com/Hasim-hannover' ] as $visible_profile ) {
	hu_lint_assert(
		false !== strpos( $about_template, $visible_profile ),
		"person hub links the profile visibly: {$visible_profile}"
	);

	hu_lint_assert(
		in_array( $visible_profile, $person_same_as, true ),
		"Person.sameAs claims the profile the person hub links: {$visible_profile}"
	);
}

// Hard bans from docs/standards/BRAND_AND_COPY.md must not survive in the graph
// builder, not even where the positioning layer would overwrite them at render
// time. A masked claim is still a claim any direct caller can emit.
$banned = [ 'Architekt für eigene Anfragesysteme', 'Growth Architect', 'WordPress Growth Operating System' ];
$graph  = wp_json_encode_stub( [ $person, hu_brand_map_url(), $business_same_as ] );

foreach ( $banned as $term ) {
	hu_lint_assert(
		false === mb_strpos( $graph, $term ),
		"retired claim absent from the identity nodes: {$term}"
	);
}

// --- OfferCatalog ---------------------------------------------------------

echo "\n########## OfferCatalog ##########\n\n";

// The same bug class as the Person no-op above, for the node where it actually
// bit. hu_normalize_positioned_schema_node() replaces hasOfferCatalog wholesale
// at render time, so a second catalog literal in the graph builder reaches no
// page and drifts unseen — one did, naming the Energy vertical as the umbrella
// and pointing at /wgos-assets/… routes. hu_output_schema() builds $org inline
// and offers no builder function to diff, so the guard is structural: the
// builder must delegate instead of restating.
$org_source = (string) file_get_contents( __DIR__ . '/../blocksy-child/inc/org-schema.php' );

hu_lint_assert(
	1 === preg_match(
		"#'hasOfferCatalog'\s*=>\s*function_exists\(\s*'hu_get_positioned_schema_offer_catalog'\s*\)#",
		$org_source
	),
	'Organization builder delegates hasOfferCatalog to the positioning layer instead of restating it'
);

// An Offer states commercial terms; the Service states what is being sold. A
// bare Offer with only name and description asserts a sale without ever naming
// the thing — which is what an answer engine reads the catalog for.
$catalog = hu_get_positioned_schema_offer_catalog();

hu_lint_assert(
	'OfferCatalog' === ( $catalog['@type'] ?? '' ) && ! empty( $catalog['itemListElement'] ),
	'positioned offer catalog is an OfferCatalog and carries entries'
);

foreach ( (array) ( $catalog['itemListElement'] ?? [] ) as $entry ) {
	$service = is_array( $entry ) && isset( $entry['itemOffered'] ) ? (array) $entry['itemOffered'] : [];
	$label   = (string) ( $service['name'] ?? '(unbenannt)' );

	hu_lint_assert(
		'Offer' === ( $entry['@type'] ?? '' ) && 'Service' === ( $service['@type'] ?? '' ),
		"catalog entry is an Offer wrapping a Service: {$label}"
	);

	hu_lint_assert(
		'' !== trim( (string) ( $service['description'] ?? '' ) )
			&& 1 === preg_match( '#^https://#', (string) ( $service['url'] ?? '' ) ),
		"catalog Service carries a description and an absolute URL: {$label}"
	);

	hu_lint_assert(
		home_url( '/#organization' ) === ( $service['provider']['@id'] ?? '' ),
		"catalog Service names the Organization as provider: {$label}"
	);
}

// --- Final-Cut commercial authority ---------------------------------------

echo "\n########## Final-Cut authority graph ##########\n\n";

$catalog_services = array_map(
	static function ( $entry ) {
		return (array) ( $entry['itemOffered'] ?? [] );
	},
	(array) ( $catalog['itemListElement'] ?? [] )
);
$catalog_names = array_map(
	static function ( $service ) {
		return (string) ( $service['name'] ?? '' );
	},
	$catalog_services
);
$catalog_urls = array_map(
	static function ( $service ) {
		return (string) ( $service['url'] ?? '' );
	},
	$catalog_services
);

function wp_json_encode( $value, $flags = 0 ) { return json_encode( $value, $flags ); }
$organization_markup = '<script type="application/ld+json">' . wp_json_encode( [
	'@id'             => home_url( '/#organization' ),
	'hasOfferCatalog' => $catalog,
] ) . '</script>';
$live_catalog_schema = json_decode( strip_tags( hu_align_tracking_product_schema_markup( $organization_markup ) ), true );
$live_catalog_urls   = array_column( array_column( $live_catalog_schema['hasOfferCatalog']['itemListElement'] ?? [], 'itemOffered' ), 'url' );

foreach ( [ '/ga4-tracking-setup/', '/server-side-tracking-b2b/' ] as $tracking_route ) {
	hu_lint_assert(
		1 === count( array_keys( $live_catalog_urls, home_url( $tracking_route ), true ) ),
		"Final Organization OfferCatalog lists {$tracking_route} exactly once"
	);
}

hu_lint_assert(
	'WordPress-Website erstellen lassen' === ( $catalog_names[0] ?? '' ),
	'OfferCatalog starts with the direct WordPress product, not the Energy specialization'
);

foreach (
	[
		home_url( '/wordpress-website-erstellen-lassen/' ),
		home_url( '/landingpage-erstellen-lassen/' ),
		home_url( '/ga4-tracking-setup/' ),
		home_url( '/server-side-tracking-b2b/' ),
		home_url( '/conversion-optimierung/' ),
		home_url( '/whitelabel-retainer/' ),
		home_url( '/solar-waermepumpen-leadgenerierung/' ),
	] as $expected_service_url
) {
	hu_lint_assert(
		in_array( $expected_service_url, $catalog_urls, true ),
		"OfferCatalog exposes the canonical service owner: {$expected_service_url}"
	);
}

hu_lint_assert(
	home_url( '/solar-waermepumpen-leadgenerierung/' ) === ( $catalog_urls[ count( $catalog_urls ) - 1 ] ?? '' ),
	'Energy remains a specialization at the end of the global OfferCatalog'
);

$authority_nodes = hu_get_final_cut_authority_nodes();
$authority_edges = hu_get_final_cut_authority_edges();

foreach ( [ 'website', 'landingpage', 'tracking', 'server_side', 'conversion', 'whitelabel', 'agentur_local' ] as $required_node ) {
	hu_lint_assert(
		isset( $authority_nodes[ $required_node ] ),
		"Final-Cut graph contains commercial node: {$required_node}"
	);
}

foreach ( $authority_edges as $source => $targets ) {
	hu_lint_assert(
		isset( $authority_nodes[ $source ] ),
		"Final-Cut graph source exists: {$source}"
	);
	hu_lint_assert(
		count( $targets ) <= 3,
		"Final-Cut graph keeps contextual outlinks curated (max 3): {$source}"
	);
	foreach ( $targets as $target ) {
		hu_lint_assert(
			isset( $authority_nodes[ $target ] ) && $target !== $source,
			"Final-Cut graph edge resolves without self-link: {$source} -> {$target}"
		);
	}
}

$authority_urls = array_map(
	static function ( $node ) {
		return (string) ( $node['url'] ?? '' );
	},
	$authority_nodes
);

hu_lint_assert(
	! in_array( home_url( '/solar-waermepumpen-leadgenerierung/' ), $authority_urls, true ),
	'Core authority graph stays separate from the Solar/Waermepumpe cluster'
);

// --- Sichtbare NAP --------------------------------------------------------

echo "\n########## Sichtbare NAP ##########\n\n";

// Same principle as the areaServed check further down: a local entity is worth
// only as much as the agreement between what the page shows and what the graph
// claims. The postal address lives in the Organization node and the footer
// prints it on every route. Editing one alone fails here instead of leaving a
// near-match — "Warschauer Str. 5" against "Warschauer Straße 5" — that no
// crawler can reconcile and no human would notice.
$footer_source = (string) file_get_contents( __DIR__ . '/../blocksy-child/template-parts/site-footer.php' );

// Anchor on streetAddress: only the Organization node carries one. The Person
// node states locality and country without a street on purpose.
$address_block = '';
if ( preg_match( "#'streetAddress'.{0,400}?'addressCountry'\s*=>\s*'[A-Z]{2}'#s", $org_source, $block ) ) {
	$address_block = $block[0];
}

preg_match( "#'streetAddress'\s*=>\s*'([^']+)'#", $address_block, $street );
preg_match( "#'postalCode'\s*=>\s*'([^']+)'#", $address_block, $postal );
preg_match( "#'addressLocality'\s*=>\s*'([^']+)'#", $address_block, $locality );

hu_lint_assert(
	'' !== trim( $street[1] ?? '' ) && '' !== trim( $postal[1] ?? '' ) && '' !== trim( $locality[1] ?? '' ),
	'Organization node states street, postal code and locality'
);

$visible_nap = sprintf( '%s, %s %s', $street[1] ?? '', $postal[1] ?? '', $locality[1] ?? '' );

hu_lint_assert(
	false !== strpos( $footer_source, $visible_nap ),
	"footer prints the postal address the Organization node claims: {$visible_nap}"
);

// Auf das Element pruefen, nicht auf eine Klasse: die Pruefung meint die
// Auszeichnung, und eine Klasse ist eine Gestaltungsentscheidung. Bis
// 2026-09-12 stand hier '<address class="ft-imprint__address">'. Der Fuss
// steht seither auf dem Designsystem, die Klasse ist mit site-footer.css
// entfallen — und die Pruefung schlug fehl, obwohl die Adresse unveraendert
// in einem <address> steht. Ein Guard, der beim Umbenennen einer Klasse
// anschlaegt, misst die Klasse und nicht das Signal.
hu_lint_assert(
	1 === preg_match( '#<address[ >]#', $footer_source ),
	'footer marks the address up as <address>, not as loose prose'
);

// --- areaServed -----------------------------------------------------------

echo "\n########## areaServed ##########\n\n";

// The local layer of the entity claim. It is asserted in JSON-LD only, so a
// wrong value here is invisible on the page and still read by every knowledge
// graph. These checks cover shape and internal consistency; the meaning of a
// Q-ID can only be verified against Wikidata itself (see the docblock on
// hu_get_business_area_served()).
$area_served  = hu_get_business_area_served();
$business_geo = hu_get_business_geo_coordinates();

$geo_circles = array_values(
	array_filter(
		$area_served,
		static function ( $area ) {
			return 'GeoCircle' === ( $area['@type'] ?? '' );
		}
	)
);

hu_lint_assert(
	1 === count( $geo_circles ),
	'areaServed carries exactly one GeoCircle'
);

// A circle around a different point than the seat claims an on-site radius the
// business does not have. One helper feeds both, so this can only fail if a
// future edit hardcodes coordinates again.
hu_lint_assert(
	isset( $geo_circles[0] )
		&& ( $geo_circles[0]['geoMidpoint']['latitude'] ?? null ) === $business_geo['latitude']
		&& ( $geo_circles[0]['geoMidpoint']['longitude'] ?? null ) === $business_geo['longitude'],
	'GeoCircle midpoint equals the business geo coordinates'
);

hu_lint_assert(
	isset( $geo_circles[0]['geoRadius'] )
		&& 1 === preg_match( '/^[0-9]+$/', (string) $geo_circles[0]['geoRadius'] ),
	'GeoCircle carries a numeric geoRadius (meters)'
);

$wikidata_uris = [];

foreach ( $area_served as $area ) {
	$name    = (string) ( $area['name'] ?? '(unnamed)' );
	$same_as = (array) ( $area['sameAs'] ?? [] );

	if ( [] === $same_as ) {
		continue;
	}

	$wikidata = array_values(
		array_filter(
			$same_as,
			static function ( $url ) {
				return 1 === preg_match( '#^https://www\.wikidata\.org/wiki/Q[0-9]+$#', (string) $url );
			}
		)
	);

	$wikipedia = array_values(
		array_filter(
			$same_as,
			static function ( $url ) {
				return 1 === preg_match( '#^https://de\.wikipedia\.org/wiki/#', (string) $url );
			}
		)
	);

	// Wikidata is what a graph resolves, Wikipedia is what a human can check.
	// Dropping either one weakens a different reader.
	hu_lint_assert(
		1 === count( $wikidata ) && 1 === count( $wikipedia ),
		"areaServed place carries one Wikidata URI and one Wikipedia article: {$name}"
	);

	$wikidata_uris = array_merge( $wikidata_uris, $wikidata );
}

hu_lint_assert(
	count( $wikidata_uris ) > 0,
	'areaServed carries Wikidata identifiers at all'
);

// The realistic mistake is a pasted Q-ID that belongs to another place. A
// duplicate is the one form of that mistake a static check can see.
hu_lint_assert(
	count( $wikidata_uris ) === count( array_unique( $wikidata_uris ) ),
	'no Wikidata identifier is claimed for two different places'
);

// Same rule as for Person.sameAs and the person hub: schema and visible content
// must tell the same story. A city the graph claims as service area but that
// appears nowhere on the local money page is an assertion nothing corroborates,
// and the two lists drifted exactly that way before (Wolfsburg in the graph,
// Celle in the copy). Only the named cities are checked — the administrative
// areas and DACH are broader than any single sentence has to spell out.
$agentur_template = (string) file_get_contents( __DIR__ . '/../blocksy-child/page-wordpress-agentur.php' );

foreach ( $area_served as $area ) {
	if ( 'City' !== ( $area['@type'] ?? '' ) ) {
		continue;
	}

	$city = (string) ( $area['name'] ?? '' );

	hu_lint_assert(
		false !== mb_strpos( $agentur_template, $city ),
		"areaServed city is named on the local money page: {$city}"
	);
}

// The llms.txt intro is the first thing an AI agent reads; without the seat and
// the region there, a local prompt cannot resolve the entity as locally
// available no matter how complete the JSON-LD is.
foreach ( [ 'Pattensen', 'Region Hannover', 'Niedersachsen' ] as $local_anchor ) {
	hu_lint_assert(
		false !== mb_strpos( $llms_rendered, $local_anchor ),
		"llms.txt intro carries the local anchor: {$local_anchor}"
	);
}

/**
 * @param mixed $value Value to serialize.
 * @return string
 */
function wp_json_encode_stub( $value ) {
	return (string) json_encode( $value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
}

echo "\n";

if ( $GLOBALS['hu_lint_failures'] > 0 ) {
	echo "{$GLOBALS['hu_lint_failures']} Befund(e).\n";
	exit( 1 );
}

echo "Alle Signal-Invarianten erfuellt.\n";
exit( 0 );
