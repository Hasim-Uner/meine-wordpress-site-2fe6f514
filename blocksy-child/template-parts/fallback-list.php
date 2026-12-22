<?php
/** Use the main query so pagination and visibility rules remain intact. */
defined( 'ABSPATH' ) || exit;

if ( ! have_posts() ) :
	?>
	<p><?php esc_html_e( 'Keine Ergebnisse gefunden.', 'blocksy-child' ); ?></p>
	<?php
	return;
endif;

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<h2><a href="<?php the_permalink(); ?>"><?php echo esc_html( get_the_title() ?: __( 'Ohne Titel', 'blocksy-child' ) ); ?></a></h2>
		<?php the_excerpt(); ?>
	</article>
	<?php
endwhile;
the_posts_pagination();
