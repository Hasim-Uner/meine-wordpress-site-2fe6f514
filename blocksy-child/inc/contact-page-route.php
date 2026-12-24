<?php
/**
 * Contact page: route and virtual page.
 *
 * Pfad, Legacy-Weiterleitungen, virtuelles Template und Seitenanlage. Geladen von contact-page.php.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the canonical request path for the public contact page.
 *
 * @return string
 */
function nexus_get_contact_request_path() {
	return trailingslashit( '/' . ltrim( (string) wp_parse_url( home_url( '/kontakt/' ), PHP_URL_PATH ), '/' ) );
}

/**
 * Return legacy contact paths that should redirect to /kontakt/.
 *
 * @return array<int, string>
 */
function nexus_get_contact_legacy_paths() {
	return [
		trailingslashit( '/' . ltrim( (string) wp_parse_url( home_url( '/kontaktiere-mich/' ), PHP_URL_PATH ), '/' ) ),
	];
}

/**
 * Check whether the current request targets the canonical contact path.
 *
 * @return bool
 */
function nexus_is_contact_request_path() {
	return nexus_get_current_request_path() === nexus_get_contact_request_path();
}

/**
 * Redirect the previous contact slug to the canonical /kontakt/ URL.
 *
 * @return void
 */
function nexus_redirect_legacy_contact_path() {
	if ( is_admin() || wp_doing_ajax() ) {
		return;
	}

	$request_path = nexus_get_current_request_path();

	if ( ! in_array( $request_path, nexus_get_contact_legacy_paths(), true ) ) {
		return;
	}

	nocache_headers();
	wp_safe_redirect( nexus_get_contact_url(), 301 );
	exit;
}
add_action( 'template_redirect', 'nexus_redirect_legacy_contact_path', 6 );

/**
 * Prevent canonical redirects from fighting the virtual /kontakt/ route.
 *
 * @param string|false $redirect_url Redirect target.
 * @return string|false
 */
function nexus_disable_canonical_redirect_for_contact( $redirect_url ) {
	if ( nexus_is_contact_request_path() ) {
		return false;
	}

	return $redirect_url;
}
add_filter( 'redirect_canonical', 'nexus_disable_canonical_redirect_for_contact' );

/**
 * Turn the contact request into a virtual page when no real page owns /kontakt/.
 *
 * @param bool     $preempt  Existing preempt flag.
 * @param WP_Query $wp_query Current query.
 * @return bool
 */
function nexus_preempt_contact_404( $preempt, $wp_query ) {
	if ( is_admin() || wp_doing_ajax() || ! ( $wp_query instanceof WP_Query ) ) {
		return $preempt;
	}

	// `pre_handle_404` runs before WordPress flips the main query to 404.
	// The route must therefore key off the request path, not `is_404()`.
	if ( ! nexus_is_contact_request_path() ) {
		return $preempt;
	}

	$wp_query->is_404             = false;
	$wp_query->is_page            = true;
	$wp_query->is_singular        = true;
	$wp_query->is_home            = false;
	$wp_query->is_archive         = false;
	$wp_query->is_posts_page      = false;
	$wp_query->queried_object     = null;
	$wp_query->queried_object_id  = 0;
	$wp_query->query_vars['pagename'] = 'kontakt';
	unset( $wp_query->query['error'], $wp_query->query_vars['error'] );

	status_header( 200 );

	return true;
}
add_filter( 'pre_handle_404', 'nexus_preempt_contact_404', 10, 2 );

/**
 * Use the native contact template for the canonical /kontakt/ route.
 *
 * @param string $template Resolved template path.
 * @return string
 */
function nexus_use_virtual_contact_template( $template ) {
	if ( ! nexus_is_contact_request_path() ) {
		return $template;
	}

	$virtual_template = get_stylesheet_directory() . '/page-kontakt.php';

	if ( file_exists( $virtual_template ) ) {
		return $virtual_template;
	}

	return $template;
}
add_filter( 'template_include', 'nexus_use_virtual_contact_template', 99 );

/**
 * Remove 404 body classes for the virtual contact route.
 *
 * @param array<int, string> $classes Existing body classes.
 * @return array<int, string>
 */
function nexus_add_virtual_contact_body_class( $classes ) {
	if ( ! nexus_is_contact_request_path() ) {
		return $classes;
	}

	$classes   = array_diff( $classes, [ 'error404' ] );
	$classes[] = 'page';
	$classes[] = 'page-kontakt';
	$classes[] = 'page-template-default';

	return array_values( array_unique( $classes ) );
}
add_filter( 'body_class', 'nexus_add_virtual_contact_body_class', 20 );

/**
 * Ensure the canonical /kontakt/ page exists as a published WordPress page.
 *
 * This keeps the public route compatible with native sitemap discovery and
 * page resolution helpers while the actual rendering stays template-driven.
 *
 * @return void
 */
function nexus_maybe_ensure_contact_page() {
	if ( ! nexus_route_pages_ensure_due() ) {
		return;
	}

	$page_id = nexus_get_page_id( [ 'kontakt' ] );

	if ( ! $page_id ) {
		$legacy_page = get_page_by_path( 'kontaktiere-mich' );

		if ( $legacy_page instanceof WP_Post ) {
			$page_id = wp_update_post(
				wp_slash(
					[
						'ID'          => (int) $legacy_page->ID,
						'post_name'   => 'kontakt',
						'post_status' => 'publish',
					]
				),
				true
			);

			if ( is_wp_error( $page_id ) ) {
				return;
			}
		} else {
			$page_id = wp_insert_post(
				wp_slash(
					[
						'post_type'    => 'page',
						'post_status'  => 'publish',
						'post_title'   => 'Kontakt',
						'post_name'    => 'kontakt',
						'post_content' => '',
						'post_excerpt' => 'Kontakt für Marktcheck, Website-Analyse, Umsetzung und laufende Weiterentwicklung.',
					]
				),
				true
			);

			if ( is_wp_error( $page_id ) ) {
				return;
			}
		}
	}

	$page_id = (int) $page_id;

	update_post_meta( $page_id, '_wp_page_template', 'page-kontakt.php' );
	delete_post_meta( $page_id, 'seo_noindex' );
	delete_post_meta( $page_id, 'rank_math_robots' );

	$current_excerpt = (string) get_post_field( 'post_excerpt', $page_id );

	if ( '' === trim( $current_excerpt ) ) {
		wp_update_post(
			[
				'ID'           => $page_id,
				'post_excerpt' => 'Kontakt für Marktcheck, Website-Analyse, Umsetzung und laufende Weiterentwicklung.',
			]
		);
	}

	if ( '' === trim( (string) get_post_meta( $page_id, 'seo_title', true ) ) ) {
		update_post_meta( $page_id, 'seo_title', 'Kontakt für WordPress, SEO und CRO | Haşim Üner' );
	}

	if ( '' === trim( (string) get_post_meta( $page_id, 'seo_description', true ) ) ) {
		update_post_meta( $page_id, 'seo_description', 'Kontakt für Marktcheck, Website-Analyse, Umsetzung und laufende Weiterentwicklung: direkter Einstieg ohne Sales-Team.' );
	}
}
add_action( 'init', 'nexus_maybe_ensure_contact_page', 28 );
