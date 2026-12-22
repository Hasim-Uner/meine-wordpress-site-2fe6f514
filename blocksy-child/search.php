<?php
/** Search results, including empty searches. */
defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="blatt">
	<h1><?php printf( esc_html__( 'Suchergebnisse für „%s“', 'blocksy-child' ), esc_html( get_search_query( false ) ) ); ?></h1>
	<?php get_search_form(); ?>
	<?php get_template_part( 'template-parts/fallback-list' ); ?>
</div>
<?php get_footer(); ?>
