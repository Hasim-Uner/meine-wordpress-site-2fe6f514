<?php
/**
 * NEXUS MENU SETUP
 *
 * Persistiert dieselbe strategische Navigation, die der öffentliche Header
 * direkt rendert. Das gespeicherte WordPress-Menü ist damit Fallback/Backend-
 * Zustand und keine zweite Quelle der Informationsarchitektur mehr.
 *
 * Einmal-Setup: Wird beim Theme-Switch oder manuell via
 * ?nexus_rebuild_menu=1 ausgelöst.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Create the stored WordPress menu from the canonical navigation contract.
 *
 * Hier stand bis 2026-09-25 eine eigene Ersatzliste fuer den Fall, dass
 * inc/commercial-routing.php fehlt. functions.php laedt das Modul immer; die
 * Liste griff also nie, trug aber eine alte Navigation (Solar zuerst, kein
 * Tracking) und war damit die naechste Stelle, an der sie zurueckkommen
 * konnte. Ohne Contract wird kein Menue gebaut.
 *
 * @return void
 */
function nexus_setup_main_menu() {
	if ( ! function_exists( 'hu_get_primary_navigation_contract' ) ) {
		return;
	}

	$menu_name = 'Nexus Hauptmenü';
	$contract  = hu_get_primary_navigation_contract();

	$existing = wp_get_nav_menu_object( $menu_name );
	if ( $existing ) {
		wp_delete_nav_menu( $existing->term_id );
	}

	$menu_id = wp_create_nav_menu( $menu_name );
	if ( is_wp_error( $menu_id ) ) {
		return;
	}

	foreach ( $contract as $item ) {
		$title   = trim( (string) ( $item['label'] ?? '' ) );
		$url     = (string) ( $item['url'] ?? '' );
		$classes = trim( (string) ( $item['class'] ?? '' ) );

		if ( '' === $title || '' === $url ) {
			continue;
		}

		wp_update_nav_menu_item(
			$menu_id,
			0,
			[
				'menu-item-title'   => $title,
				'menu-item-object'  => 'custom',
				'menu-item-type'    => 'custom',
				'menu-item-url'     => $url,
				'menu-item-status'  => 'publish',
				'menu-item-classes' => $classes,
			]
		);
	}

	$locations = get_theme_mod( 'nav_menu_locations', [] );
	$locations['primary']      = $menu_id;
	$locations['primary-slim'] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

add_action( 'after_switch_theme', 'nexus_setup_main_menu' );

/**
 * Create proof/agency hub pages that are routed via page-slug templates.
 *
 * Triggered manually for admins so production content does not change
 * unexpectedly.
 *
 * @return void
 */
function nexus_seed_results_pages() {
	$pages = [
		[
			'slug'   => 'ergebnisse',
			'title'  => 'Ergebnisse',
			'update' => [ 'Case Studies', 'Case Studies E-Commerce', 'Results', 'Ergebnisse' ],
		],
		[
			'slug'   => 'whitelabel-retainer',
			'title'  => 'Whitelabel & Weiterentwicklung',
			'update' => [],
		],
	];

	foreach ( $pages as $page ) {
		$existing = get_page_by_path( $page['slug'] );

		if ( $existing instanceof WP_Post ) {
			if ( in_array( $existing->post_title, $page['update'], true ) ) {
				wp_update_post(
					[
						'ID'         => $existing->ID,
						'post_title' => $page['title'],
					]
				);
			}

			continue;
		}

		wp_insert_post(
			[
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $page['title'],
				'post_name'    => $page['slug'],
				'post_content' => '',
			]
		);
	}
}

// Manual admin maintenance routes.
add_action( 'admin_init', function () {
	if (
		isset( $_GET['nexus_rebuild_menu'] ) &&
		'1' === $_GET['nexus_rebuild_menu'] &&
		current_user_can( 'manage_options' )
	) {
		nexus_setup_main_menu();
		add_action( 'admin_notices', function () {
			echo '<div class="notice notice-success is-dismissible"><p>Nexus Hauptmenü wurde aus dem zentralen Routing-Contract erstellt.</p></div>';
		} );
	}

	if (
		isset( $_GET['nexus_seed_results_pages'] ) &&
		'1' === $_GET['nexus_seed_results_pages'] &&
		current_user_can( 'manage_options' )
	) {
		nexus_seed_results_pages();
		nexus_setup_main_menu();
		add_action( 'admin_notices', function () {
			echo '<div class="notice notice-success is-dismissible"><p>Ergebnisse- und Whitelabel-Seiten wurden angelegt bzw. aktualisiert.</p></div>';
		} );
	}
} );
