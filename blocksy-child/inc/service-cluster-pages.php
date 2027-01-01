<?php
/**
 * Versioned service routes for tracking and performance marketing.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the versioned cluster-page definitions that replace editor drift.
 *
 * @return array<string, array<string, mixed>>
 */
function nexus_get_service_cluster_page_data() {
	static $pages = null;

	if ( null !== $pages ) {
		return $pages;
	}

	// Die Cluster wordpress-seo-hannover, core-web-vitals und conversion-rate-optimization
	// sind in die Agentur-Page integriert; 301-Redirects sitzen in inc/helpers-redirects.php
	// (nexus_redirect_legacy_offer_paths). Daten-Arrays wurden hier entfernt, damit
	// kein verwaister Konfigurations-Ballast in jedem Request initialisiert wird.
	$pages = [
		// page-ga4.php rendert die Seite selbst; das Register liefert Titel,
		// Auszug, FAQ (sichtbar und als FAQPage-Schema) und Meta-Vorgaben.
		'ga4-tracking-setup' => [
			'title'            => 'GA4 Tracking Setup für B2B-WordPress-Websites',
			'lead'             => 'Conversion-Tracking für eine B2B-WordPress-Website: Messplan, GA4, GTM, Consent-Anbindung und Google Ads mit bis zu drei Haupt-Conversions, geprüft und dokumentiert.',
			'faq_items'        => hu_tracking_setup_faq_items(),
			'meta_title'       => 'GA4 Tracking Setup für B2B | Haşim Üner',
			'meta_description' => 'GA4 Tracking Setup für B2B-WordPress: Messplan, GA4, GTM, Consent-Anbindung, Google Ads und geprüfte Haupt-Conversions. Server-Side, Meta und CRM bei Bedarf.',
		],
		// page-performance.php rendert die Seite selbst; das Register liefert Titel,
		// Meta und FAQ. Sichtbare Fragen und FAQPage-Schema lesen dieselbe Quelle.
		'performance-marketing' => [
			'title'            => 'Google Ads Betreuung',
			'faq_items'        => [
				[
					'key'      => 'kosten',
					'question' => 'Was kostet ein Google Ads Freelancer?',
					'answer'   => sprintf( 'Bei mir kostet die Betreuung %1$s netto im Monat für einen Kanal und %2$s netto für Google Ads und Meta. Der Aufbau kostet einmalig %3$s netto je Kanal. Ihr Werbebudget zahlen Sie direkt an Google oder Meta.', hu_campaign_prices()['care_one'], hu_campaign_prices()['care_two'], hu_campaign_prices()['setup'] ),
				],
				[
					'key'      => 'guenstiger',
					'question' => 'Warum gibt es Betreuung auch deutlich günstiger?',
					'answer'   => 'Vergleichen Sie drei Dinge: wie oft jemand in Ihr Konto schaut, ob die Messung geprüft wird und wer die Seite hinter der Anzeige verbessert. Brauchen Sie das nicht, reicht ein günstigeres Angebot.',
				],
				[
					'key'      => 'werbebudget',
					'question' => 'Welches Werbebudget brauche ich?',
					'answer'   => sprintf( 'Ich empfehle mindestens %s im Monat für einen Kanal. Ist Ihr Budget kleiner, sind Messung und Landingpage meist der bessere erste Schritt.', hu_campaign_prices()['min_budget'] ),
				],
				[
					'key'      => 'konto',
					'question' => 'Wem gehört das Google-Ads-Konto?',
					'answer'   => 'Ihnen. Es läuft auf Ihren Namen, und Sie geben mir Zugriff. Endet die Zusammenarbeit, entziehen Sie den Zugriff und behalten Kampagnen und Daten.',
				],
				[
					'key'      => 'uebernahme',
					'question' => 'Übernehmen Sie ein bestehendes Konto?',
					'answer'   => 'Ja. Ich prüfe zuerst die Messung, die Suchbegriffe und die Zielseite. Danach sage ich Ihnen, was bleiben kann und ob ein neuer Aufbau nötig ist.',
				],
				[
					'key'      => 'dauer',
					'question' => 'Wann sehe ich, ob es sich lohnt?',
					'answer'   => 'Rechnen Sie mit rund drei Monaten, Aufbau eingerechnet. Das ist ein Erfahrungswert, keine Garantie. Anfragen oder Umsatz kann ich nicht zusagen.',
				],
				[
					'key'      => 'meta',
					'question' => 'Betreuen Sie auch Meta Ads?',
					'answer'   => 'Ja, einzeln oder zusammen mit Google Ads. Google erreicht Menschen, die gerade suchen. Meta zeigt Ihr Angebot Menschen, die noch nicht suchen.',
				],
				[
					'key'      => 'agentur',
					'question' => 'Arbeiten Sie auch für Agenturen?',
					'answer'   => 'Ja. Tracking, Server-Side und Landingpages setze ich unter dem Namen der Agentur um. Die Anfrage läuft über die White-Label-Seite.',
				],
			],
			'meta_title'       => 'Google Ads Freelancer: Betreuung zum Festpreis | Haşim Üner',
			'meta_description' => 'Google Ads Betreuung vom Freelancer: jede Woche Kontrolle, fester Monatspreis, monatlich kündbar. Werbung startet erst, wenn die Testanfrage ankommt.',
		],
	];

	return $pages;
}

/**
 * Resolve one cluster page by slug or current post.
 *
 * @param string|WP_Post|null $value Page slug or post object.
 * @return array<string, mixed>|null
 */
function nexus_get_service_cluster_page( $value = null ) {
	if ( null === $value ) {
		$value = get_post();

		if ( ! ( $value instanceof WP_Post ) && function_exists( 'nexus_get_current_service_cluster_route_slug' ) ) {
			$value = nexus_get_current_service_cluster_route_slug();
		}
	}

	if ( $value instanceof WP_Post ) {
		$value = $value->post_name;
	}

	$slug  = sanitize_title( (string) $value );
	$pages = nexus_get_service_cluster_page_data();

	return $pages[ $slug ] ?? null;
}

/**
 * Check whether the current request belongs to a versioned cluster page.
 *
 * @param string|WP_Post|null $value Page slug or post object.
 * @return bool
 */
function nexus_is_service_cluster_page( $value = null ) {
	return is_array( nexus_get_service_cluster_page( $value ) );
}

/**
 * Get SEO defaults for a cluster page.
 *
 * @param string|WP_Post|null $value Page slug or post object.
 * @return array<string, string>|null
 */
function nexus_get_service_cluster_page_seo_defaults( $value = null ) {
	$page = nexus_get_service_cluster_page( $value );

	if ( ! is_array( $page ) ) {
		return null;
	}

	return [
		'title'       => (string) ( $page['meta_title'] ?? '' ),
		'description' => (string) ( $page['meta_description'] ?? '' ),
	];
}

/**
 * Return FAQ entities for one cluster page.
 *
 * @param string|WP_Post|null $value Page slug or post object.
 * @return array<int, array<string, mixed>>
 */
function nexus_get_service_cluster_page_faq_entities( $value = null ) {
	$page = nexus_get_service_cluster_page( $value );

	if ( ! is_array( $page ) ) {
		return [];
	}

	$entities = [];

	foreach ( (array) ( $page['faq_items'] ?? [] ) as $item ) {
		$question = isset( $item['question'] ) ? trim( wp_strip_all_tags( (string) $item['question'] ) ) : '';
		$answer   = isset( $item['answer'] ) ? trim( wp_strip_all_tags( (string) $item['answer'] ) ) : '';

		if ( '' === $question || '' === $answer ) {
			continue;
		}

		$entities[] = [
			'@type'          => 'Question',
			'name'           => $question,
			'acceptedAnswer' => [
				'@type' => 'Answer',
				'text'  => $answer,
			],
		];
	}

	return $entities;
}

/**
 * Return the slug-to-template mapping for versioned cluster routes.
 *
 * @return array<string, string>
 */
function nexus_get_service_cluster_route_templates() {
	return [
		'ga4-tracking-setup'           => get_stylesheet_directory() . '/page-ga4.php',
		'performance-marketing'        => get_stylesheet_directory() . '/page-performance.php',
	];
}

/**
 * Return the active cluster slug for the current request path if available.
 *
 * @return string
 */
function nexus_get_current_service_cluster_route_slug() {
	if ( ! function_exists( 'nexus_get_current_request_path' ) ) {
		return '';
	}

	$request_path = nexus_get_current_request_path();

	foreach ( array_keys( nexus_get_service_cluster_route_templates() ) as $slug ) {
		if ( trailingslashit( '/' . $slug ) === $request_path ) {
			return $slug;
		}
	}

	return '';
}

/**
 * Prevent canonical redirects from fighting virtual cluster routes.
 *
 * @param string|false $redirect_url Redirect target.
 * @return string|false
 */
function nexus_disable_canonical_redirect_for_cluster_routes( $redirect_url ) {
	if ( '' !== nexus_get_current_service_cluster_route_slug() ) {
		return false;
	}

	return $redirect_url;
}
add_filter( 'redirect_canonical', 'nexus_disable_canonical_redirect_for_cluster_routes' );

/**
 * Turn cluster routes into virtual pages when no published page owns the slug.
 *
 * @param bool     $preempt  Existing preempt flag.
 * @param WP_Query $wp_query Current query.
 * @return bool
 */
function nexus_preempt_cluster_404( $preempt, $wp_query ) {
	if ( is_admin() || wp_doing_ajax() || ! ( $wp_query instanceof WP_Query ) ) {
		return $preempt;
	}

	$slug = nexus_get_current_service_cluster_route_slug();

	// `pre_handle_404` fires before WordPress marks the request as 404.
	// Virtual cluster routes must therefore key off the route slug alone.
	if ( '' === $slug ) {
		return $preempt;
	}

	$wp_query->is_404                = false;
	$wp_query->is_page               = true;
	$wp_query->is_singular           = true;
	$wp_query->is_home               = false;
	$wp_query->is_archive            = false;
	$wp_query->is_posts_page         = false;
	$wp_query->queried_object        = null;
	$wp_query->queried_object_id     = 0;
	$wp_query->query_vars['pagename'] = $slug;
	unset( $wp_query->query['error'], $wp_query->query_vars['error'] );

	status_header( 200 );

	return true;
}
add_filter( 'pre_handle_404', 'nexus_preempt_cluster_404', 10, 2 );

/**
 * Force key legacy routes onto versioned cluster templates.
 *
 * @param string $template Resolved template path.
 * @return string
 */
function nexus_force_cluster_route_templates( $template ) {
	if ( is_admin() ) {
		return $template;
	}

	$current_slug     = nexus_get_current_service_cluster_route_slug();
	$route_templates  = nexus_get_service_cluster_route_templates();

	foreach ( $route_templates as $slug => $forced_template ) {
		if ( ( is_page( $slug ) || $current_slug === $slug ) && file_exists( $forced_template ) ) {
			return $forced_template;
		}
	}

	return $template;
}
add_filter( 'template_include', 'nexus_force_cluster_route_templates', 97 );

/**
 * Remove 404 body classes for virtual cluster routes.
 *
 * @param array<int, string> $classes Existing body classes.
 * @return array<int, string>
 */
function nexus_add_virtual_cluster_body_class( $classes ) {
	$slug = nexus_get_current_service_cluster_route_slug();

	if ( '' === $slug ) {
		return $classes;
	}

	$classes   = array_diff( $classes, [ 'error404' ] );
	$classes[] = 'page';
	$classes[] = 'page-' . sanitize_html_class( $slug );
	$classes[] = 'page-template-default';

	return array_values( array_unique( $classes ) );
}
add_filter( 'body_class', 'nexus_add_virtual_cluster_body_class', 20 );

/**
 * Ensure versioned cluster routes exist as published WordPress pages.
 *
 * Virtual rendering stays active, but real published pages make native sitemap
 * output, URL resolution and admin-level SEO tooling align with the public URL.
 *
 * @return void
 */
function nexus_maybe_ensure_cluster_route_pages() {
	if ( ! nexus_route_pages_ensure_due() ) {
		return;
	}

	$route_templates = nexus_get_service_cluster_route_templates();
	$page_data       = nexus_get_service_cluster_page_data();

	foreach ( $route_templates as $slug => $template_path ) {
		$page_id  = 0;
		$existing = get_page_by_path( $slug );

		if ( $existing instanceof WP_Post ) {
			$page_id = (int) $existing->ID;

			if ( 'publish' !== (string) $existing->post_status ) {
				$updated_id = wp_update_post(
					wp_slash(
						[
							'ID'          => $page_id,
							'post_status' => 'publish',
						]
					),
					true
				);

				if ( is_wp_error( $updated_id ) ) {
					continue;
				}
			}
		} else {
			$definition = isset( $page_data[ $slug ] ) && is_array( $page_data[ $slug ] ) ? $page_data[ $slug ] : [];
			$title      = ! empty( $definition['title'] ) ? (string) $definition['title'] : ucwords( str_replace( '-', ' ', $slug ) );
			$excerpt    = ! empty( $definition['lead'] ) ? (string) $definition['lead'] : '';

			$page_id = wp_insert_post(
				wp_slash(
					[
						'post_type'    => 'page',
						'post_status'  => 'publish',
						'post_title'   => $title,
						'post_name'    => $slug,
						'post_content' => '',
						'post_excerpt' => $excerpt,
					]
				),
				true
			);

			if ( is_wp_error( $page_id ) ) {
				continue;
			}
		}

		$page_id = (int) $page_id;

		if ( $page_id <= 0 ) {
			continue;
		}

		update_post_meta( $page_id, '_wp_page_template', basename( $template_path ) );
		delete_post_meta( $page_id, 'seo_noindex' );
		delete_post_meta( $page_id, 'rank_math_robots' );

		$definition = isset( $page_data[ $slug ] ) && is_array( $page_data[ $slug ] ) ? $page_data[ $slug ] : [];
		$lead       = ! empty( $definition['lead'] ) ? (string) $definition['lead'] : '';

		if ( '' !== $lead && '' === trim( (string) get_post_field( 'post_excerpt', $page_id ) ) ) {
			wp_update_post(
				[
					'ID'           => $page_id,
					'post_excerpt' => $lead,
				]
			);
		}

		if ( '' === trim( (string) get_post_meta( $page_id, 'seo_title', true ) ) && ! empty( $definition['meta_title'] ) ) {
			update_post_meta( $page_id, 'seo_title', (string) $definition['meta_title'] );
		}

		if ( '' === trim( (string) get_post_meta( $page_id, 'seo_description', true ) ) && ! empty( $definition['meta_description'] ) ) {
			update_post_meta( $page_id, 'seo_description', (string) $definition['meta_description'] );
		}
	}
}
add_action( 'init', 'nexus_maybe_ensure_cluster_route_pages', 28 );
