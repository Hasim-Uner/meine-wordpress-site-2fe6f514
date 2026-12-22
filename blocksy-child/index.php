<?php
/** Last resort for singular content and post collections. */
defined( 'ABSPATH' ) || exit;

if ( is_singular() ) {
	get_template_part( 'page' );
	return;
}

get_header();
?>
<div class="blatt">
	<h1><?php echo esc_html( wp_get_document_title() ); ?></h1>
	<?php get_template_part( 'template-parts/fallback-list' ); ?>
</div>
<?php get_footer(); ?>
