<?php
/**
 * Context and next steps for the single article reader.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$article_context = $args['context'] ?? [];
if ( ! $article_context ) {
	return;
}

$is_provider_post    = ! empty( $args['is_provider_post'] );
$is_solar_portal_cta = ! empty( $args['is_solar_portal'] );
// Der Tracking-Hook gehört zum Ziel, nicht zur Position des Knopfs.
$primary_track       = $article_context['primary_track'] ?? 'cta_portal_to_sofortkontakt';
$secondary_track     = $article_context['secondary_track'] ?? 'cta_portal_to_marktcheck';
?>
<section class="nexus-article-context nexus-reveal<?php echo esc_attr( $is_provider_post ? ' nexus-article-context--provider' : '' ); ?>" data-track-section="article_context_bridge" aria-labelledby="nexus-article-context-title">
	<div class="nexus-article-context__copy">
		<span class="nexus-article-context__eyebrow"><?php echo esc_html( $article_context['eyebrow'] ); ?></span>
		<h2 id="nexus-article-context-title" class="nexus-article-context__title"><?php echo esc_html( $article_context['title'] ); ?></h2>
		<p class="nexus-article-context__text"><?php echo esc_html( $article_context['text'] ); ?></p>
	</div>
	<div class="nexus-article-context__actions">
		<a class="nexus-article-context__link nexus-article-context__link--primary" href="<?php echo esc_url( $article_context['primary_url'] ); ?>"<?php if ( $is_solar_portal_cta ) : ?> data-track-action="<?php echo esc_attr( $primary_track ); ?>" data-track-category="lead_gen" data-track-section="article_context_bridge"<?php endif; ?>><?php echo esc_html( $article_context['primary_label'] ); ?></a>
		<a class="nexus-article-context__link" href="<?php echo esc_url( $article_context['secondary_url'] ); ?>"<?php if ( $is_solar_portal_cta ) : ?> data-track-action="<?php echo esc_attr( $secondary_track ); ?>" data-track-category="lead_gen" data-track-section="article_context_bridge"<?php endif; ?>><?php echo esc_html( $article_context['secondary_label'] ); ?></a>
	</div>
</section>
