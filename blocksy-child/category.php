<?php
/**
 * Editorial category archive in the shared Gutachten design system.
 *
 * Deep links connect each dossier to its specialist offers. The
 * template only replaces the legacy blog shell with the global site header and
 * the same document grammar used by the homepage.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
// Category archives are still excluded from the automatic global-header hook
// while generic legacy archives use the older fallback. Render the canonical
// shared header explicitly until that final compatibility gate is retired.
get_template_part( 'template-parts/site-header' );

$primary_urls       = function_exists( 'nexus_get_primary_public_url_map' ) ? nexus_get_primary_public_url_map() : [];
$audit_url          = $primary_urls['audit'] ?? ( function_exists( 'nexus_get_audit_url' ) ? nexus_get_audit_url() : home_url( '/solar-waermepumpen-leadgenerierung/#marktcheck' ) );
$agentur_url        = $primary_urls['agentur'] ?? home_url( '/wordpress-agentur-hannover/' );
$seo_url            = $primary_urls['seo'] ?? trailingslashit( $agentur_url ) . '#zusammenarbeit';
$cro_url            = $primary_urls['conversion'] ?? home_url( '/conversion-optimierung/' );
$tracking_url       = home_url( '/server-side-tracking-b2b/' );
$portal_url         = home_url( '/solar-leads-kaufen-alternative/#vergleich' );
$cpl_url            = home_url( '/solar-leads-kaufen-alternative/#kosten' );
$project_url        = function_exists( 'hu_get_navigation_project_request_url' )
	? hu_get_navigation_project_request_url()
	: add_query_arg( [ 'type' => 'project', 'focus' => 'followup_scope' ], home_url( '/kontakt/' ) );
$posts_page_id      = (int) get_option( 'page_for_posts' );
$blog_url           = $posts_page_id ? get_permalink( $posts_page_id ) : home_url( '/blog/' );
$current_category   = get_queried_object();
$current_term_id    = $current_category instanceof WP_Term ? (int) $current_category->term_id : 0;
$current_term_name  = $current_category instanceof WP_Term ? $current_category->name : get_the_archive_title();
$current_term_slug  = $current_category instanceof WP_Term ? $current_category->slug : '';
$current_term_label = function_exists( 'hu_get_public_category_label' )
	? hu_get_public_category_label( $current_category instanceof WP_Term ? $current_category : $current_term_name )
	: $current_term_name;
$category_text      = $current_term_id ? wp_strip_all_tags( category_description( $current_term_id ) ) : '';
$category_seo       = $current_category instanceof WP_Term && function_exists( 'hu_get_category_archive_seo' )
	? hu_get_category_archive_seo( $current_category )
	: [];
$category_intro     = $category_text ?: ( $category_seo['description'] ?? '' );

$categories = get_categories(
	[
		'hide_empty' => true,
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 10,
	]
);

// Seit der Konsolidierung (inc/positioning-meta.php) gibt es nur noch vier
// Dossiers; die alten Kategorie-Archive leiten per 301 dorthin um und werden
// hier nie mehr gerendert.
$category_deep_link_map = [
	'leadgenerierung' => [
		[ 'label' => 'Regionaler Marktcheck', 'url' => $audit_url ],
		[ 'label' => 'Zukauf oder eigener Anfrageweg?', 'url' => $portal_url ],
		[ 'label' => 'Kosten pro Anfrage und Auftrag', 'url' => $cpl_url ],
	],
	'wordpress-performance' => [
		[ 'label' => 'WordPress-Wartung', 'url' => $primary_urls['wartung'] ?? home_url( '/wordpress-wartung/' ) ],
		[ 'label' => 'Technisches SEO', 'url' => $seo_url ],
	],
	'tracking' => [
		[ 'label' => 'Server-Side Tracking', 'url' => $tracking_url ],
		[ 'label' => 'Conversion-Tracking mit GA4', 'url' => $primary_urls['tracking'] ?? home_url( '/ga4-tracking-setup/' ) ],
	],
	'cro' => [
		[ 'label' => 'Conversion-Optimierung für B2B', 'url' => $cro_url ],
		[ 'label' => 'Landingpage erstellen lassen', 'url' => $primary_urls['landingpage'] ?? home_url( '/landingpage-erstellen-lassen/' ) ],
	],
];

$category_deep_links = $category_deep_link_map[ $current_term_slug ] ?? [
	[ 'label' => 'Alle Analysen', 'url' => $blog_url ],
];

// Nur das Leadökonomie-Dossier gehört zum Energie-Pfad mit Marktcheck.
$is_energy_category = 'leadgenerierung' === $current_term_slug;

$category_cta = $is_energy_category
	? [
		'title' => 'Lohnt sich ein eigener Anfrageweg in Ihrer Region?',
		'text'  => 'Für Solar- und Wärmepumpenbetriebe prüfe ich, wie gut Einzugsgebiet, Angebot und Vertrieb zusammenpassen.',
		'label' => 'Regionalen Marktcheck starten',
		'url'   => $audit_url,
	]
	: [
		'title' => 'Was möchten Sie an Ihrer Website ändern?',
		'text'  => 'Beschreiben Sie kurz, was heute passiert und welches Ergebnis Sie sich wünschen.',
		'label' => 'Projekt anfragen',
		'url'   => $project_url,
	];
?>

<div class="site-main doku blog-category" data-track-section="category_archive">
	<header class="blatt kopfteil blog-category__kopf" aria-labelledby="category-archive-heading" data-track-section="category_archive_hero">
		<p class="gegenstand">Wissen / Thema</p>
		<h1 id="category-archive-heading"><?php echo esc_html( $current_term_label ); ?></h1>
		<p class="aufriss">
			<?php
			echo esc_html(
				$category_intro
					? $category_intro
					: 'Analysen, Einordnungen und technische Notizen zu diesem Themenbereich.'
			);
			?>
		</p>

		<?php if ( ! empty( $category_deep_links ) ) : ?>
			<nav class="blog-category__deep" aria-label="<?php esc_attr_e( 'Passende Vertiefungen', 'blocksy-child' ); ?>" data-track-section="category_archive_deep_links">
				<span class="mono">Vertiefen</span>
				<?php foreach ( $category_deep_links as $index => $deep_link ) : ?>
					<?php if ( empty( $deep_link['url'] ) ) : ?>
						<?php continue; ?>
					<?php endif; ?>
					<a
						class="textlink"
						href="<?php echo esc_url( $deep_link['url'] ); ?>"
						data-track-action="<?php echo esc_attr( 'category_deep_link_' . ( $index + 1 ) ); ?>"
						data-track-category="internal_link"
					>
						<?php echo esc_html( $deep_link['label'] ); ?>
					</a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
	</header>

	<section id="beitraege" data-track-section="category_archive_list">
		<div class="blatt reihe">
			<div class="spalte-links">
				<div class="kapitel" aria-hidden="true">
					<span class="nr">01</span>
					<span class="titel">Beiträge</span>
					<span class="strich"></span>
				</div>
			</div>

			<div class="voll">
				<p class="mono stempelfarbe">Dossier</p>
				<h2 class="kopf">Alle Arbeiten zu diesem Thema.</h2>

				<?php if ( ! empty( $categories ) ) : ?>
					<nav class="blog-category__filter" aria-label="<?php esc_attr_e( 'Artikel nach Kategorie filtern', 'blocksy-child' ); ?>" data-track-section="category_archive_filter">
						<a class="blog-category__filter-link" href="<?php echo esc_url( $blog_url ); ?>">Alle Analysen</a>
						<?php foreach ( $categories as $category ) : ?>
							<?php
							$category_url = get_category_link( $category->term_id );
							$is_active    = (int) $category->term_id === $current_term_id;

							if ( is_wp_error( $category_url ) ) {
								continue;
							}
							?>
							<a
								class="blog-category__filter-link<?php echo esc_attr( $is_active ? ' is-active' : '' ); ?>"
								href="<?php echo esc_url( $category_url ); ?>"
								<?php if ( $is_active ) : ?>aria-current="page"<?php endif; ?>
							>
								<?php echo esc_html( function_exists( 'hu_get_public_category_label' ) ? hu_get_public_category_label( $category ) : $category->name ); ?>
							</a>
						<?php endforeach; ?>
					</nav>
				<?php endif; ?>

				<div class="blog-category__list blog-card-grid">
					<?php if ( have_posts() ) : ?>
						<?php
						while ( have_posts() ) :
							the_post();
							get_template_part( 'template-parts/blog-card' );
						endwhile;
						?>
					<?php else : ?>
						<p class="blog-category__empty"><?php esc_html_e( 'In dieser Kategorie sind aktuell keine Beiträge veröffentlicht.', 'blocksy-child' ); ?></p>
					<?php endif; ?>
				</div>

				<nav class="blog-category__pagination" aria-label="<?php esc_attr_e( 'Seiten', 'blocksy-child' ); ?>">
					<?php
					the_posts_pagination(
						[
							'mid_size'  => 1,
							'prev_text' => __( 'Zurück', 'blocksy-child' ),
							'next_text' => __( 'Weiter', 'blocksy-child' ),
						]
					);
					?>
				</nav>
			</div>
		</div>
	</section>

	<section class="abschluss blog-category__abschluss" data-track-section="category_archive_final_cta">
		<div class="blatt">
			<div class="tafel">
				<div class="reihe">
					<div class="spalte-links">
						<p class="mono">Nächster Schritt</p>
					</div>
					<div class="haupt">
						<h2><?php echo esc_html( $category_cta['title'] ); ?></h2>
						<p class="aufriss"><?php echo esc_html( $category_cta['text'] ); ?></p>
						<div class="ausgang">
							<a
								class="tun"
								href="<?php echo esc_url( $category_cta['url'] ); ?>"
								data-track-action="cta_category_archive_next_step"
								data-track-category="lead_gen"
							>
								<?php echo esc_html( $category_cta['label'] ); ?> <span class="pf" aria-hidden="true">→</span>
							</a>
						</div>
					</div>
					<aside class="marg">
						<div class="note">
							<span class="label">Für den Start</span>
							<?php echo esc_html( $is_energy_category ? 'In welcher Region installieren Sie und welche Anlagen bieten Sie an?' : 'Wenn es um eine bestehende Seite geht, schicken Sie den Link gerne mit.' ); ?>
						</div>
					</aside>
				</div>
			</div>
		</div>
	</section>
</div>

<?php get_footer(); ?>