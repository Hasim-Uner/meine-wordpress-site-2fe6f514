<?php
/**
 * Suchergebnisse.
 *
 * Teilt sich das Kleid mit der Fehlerseite (assets/css/fehlerseite.css), deren
 * Suchfeld hierher fuehrt.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="site-main doku nexus-404-container">

	<section class="nexus-404 nexus-suche" data-track-section="search_results">
		<div class="blatt">

			<?php get_template_part( 'template-parts/breadcrumb' ); ?>

			<h1 class="nexus-404__title"><?php esc_html_e( 'Suche', 'blocksy-child' ); ?></h1>

			<form class="nexus-404__search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label for="nexus-suche"><?php esc_html_e( 'Suchbegriff', 'blocksy-child' ); ?></label>
				<div class="nexus-404__suchzeile">
					<input id="nexus-suche" type="search" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" required>
					<button class="tun" type="submit"><?php esc_html_e( 'Suchen', 'blocksy-child' ); ?></button>
				</div>
			</form>

			<?php if ( have_posts() ) : ?>
				<ol class="nexus-suche__liste">
					<?php
					while ( have_posts() ) :
						the_post();
						$auszug = wp_trim_words( get_the_excerpt(), 24 );
						?>
						<li>
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<?php if ( '' !== $auszug ) : ?>
								<p><?php echo esc_html( $auszug ); ?></p>
							<?php endif; ?>
						</li>
					<?php endwhile; ?>
				</ol>
				<?php
				the_posts_pagination(
					[
						'mid_size'  => 1,
						'prev_text' => esc_html__( 'Zurück', 'blocksy-child' ),
						'next_text' => esc_html__( 'Weiter', 'blocksy-child' ),
					]
				);
				?>
			<?php else : ?>
				<p class="nexus-404__text nexus-suche__leer"><?php esc_html_e( 'Keine Treffer. Versuchen Sie einen kürzeren oder anderen Begriff.', 'blocksy-child' ); ?></p>
			<?php endif; ?>

		</div>
	</section>

</div>

<?php
get_footer();
