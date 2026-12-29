<?php
/**
 * Page provisioning and deploy proof.
 *
 * Legt Pflichtseiten einmal pro Deploy an und liest den Deploy-Marker. Geladen von helpers.php.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Read the deployment marker shipped with the built child theme.
 *
 * @return string Commit SHA, or '' outside a deployed build.
 */
function nexus_get_deploy_marker_sha() {
	$path = trailingslashit( get_stylesheet_directory() ) . '.nexus-deploy-sha';

	if ( ! is_readable( $path ) ) {
		return '';
	}

	$sha = strtolower( trim( (string) file_get_contents( $path ) ) );

	return preg_match( '/^[a-f0-9]{7,40}$/', $sha ) ? $sha : '';
}

/**
 * Read what the production deploy recorded about the live revision.
 *
 * deploy.yml legt neben .nexus-deploy-sha die Datei .nexus-deploy-proof.json
 * ab: Zeitpunkt, Pull Request und das Ergebnis seiner Prueflaeufe. Fehlt sie
 * oder gehoert sie zu einem anderen Stand, bleiben diese Felder leer; Commit
 * und Zeitpunkt kommen dann nur aus dem Marker. Geschaetzt wird nichts.
 *
 * @param string $dir Theme directory; defaults to the active child theme.
 * @return array{sha:string,deployed_at:int,pr:int,checks_passed:int,checks_total:int}
 */
function nexus_get_deploy_proof( $dir = '' ) {
	$dir   = trailingslashit( '' !== $dir ? $dir : get_stylesheet_directory() );
	$proof = [
		'sha'           => '',
		'deployed_at'   => 0,
		'pr'            => 0,
		'checks_passed' => 0,
		'checks_total'  => 0,
	];

	$marker = $dir . '.nexus-deploy-sha';
	if ( ! is_readable( $marker ) ) {
		return $proof;
	}

	$sha = strtolower( trim( (string) file_get_contents( $marker ) ) );
	if ( ! preg_match( '/^[a-f0-9]{7,40}$/', $sha ) ) {
		return $proof;
	}

	$proof['sha']         = $sha;
	$proof['deployed_at'] = (int) filemtime( $marker );

	$file = $dir . '.nexus-deploy-proof.json';
	$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null;
	if ( ! is_array( $data ) || ( $data['sha'] ?? '' ) !== $sha ) {
		return $proof;
	}

	$deployed = isset( $data['deployed_at'] ) ? strtotime( (string) $data['deployed_at'] ) : false;
	if ( false !== $deployed && $deployed > 0 ) {
		$proof['deployed_at'] = (int) $deployed;
	}

	$pr = (int) ( $data['pull_request'] ?? 0 );
	if ( $pr > 0 ) {
		$proof['pr'] = $pr;
	}

	$passed = (int) ( $data['checks']['passed'] ?? 0 );
	$total  = (int) ( $data['checks']['total'] ?? 0 );
	if ( $total > 0 && $passed >= 0 && $passed <= $total ) {
		$proof['checks_passed'] = $passed;
		$proof['checks_total']  = $total;
	}

	return $proof;
}

/**
 * Return the revision stamp that page provisioning has to match.
 *
 * @return string
 */
function nexus_get_route_pages_stamp() {
	$sha = nexus_get_deploy_marker_sha();

	return '' !== $sha ? $sha : 'v' . (string) wp_get_theme()->get( 'Version' );
}

/**
 * Return a server-wide advisory lock name scoped to this WordPress database.
 *
 * MySQL/MariaDB named locks are tied to the current DB connection, so they are
 * released automatically if the PHP request dies before init finishes.
 *
 * @return string
 */
function nexus_get_route_pages_lock_name() {
	global $wpdb;

	$db_name = defined( 'DB_NAME' ) ? (string) DB_NAME : '';
	$prefix  = is_object( $wpdb ) && isset( $wpdb->prefix ) ? (string) $wpdb->prefix : '';

	return 'nexus_route_pages_' . substr( hash( 'sha256', $db_name . '|' . $prefix ), 0, 32 );
}

/**
 * Acquire the provisioning lock without waiting.
 *
 * Prefer a MySQL/MariaDB advisory lock because it is atomic across PHP workers
 * and cannot become permanently orphaned when a request is terminated. If the
 * database does not expose GET_LOCK(), fall back to WordPress's atomic
 * add_option() insert for the duration of this request.
 *
 * @return bool
 */
function nexus_acquire_route_pages_lock() {
	if ( ! empty( $GLOBALS['nexus_route_pages_lock_owner'] ) ) {
		return true;
	}

	global $wpdb;

	$lock_name = nexus_get_route_pages_lock_name();

	if ( is_object( $wpdb ) && method_exists( $wpdb, 'prepare' ) && method_exists( $wpdb, 'get_var' ) ) {
		$result = $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 0)', $lock_name ) );

		if ( null !== $result ) {
			if ( 1 !== (int) $result ) {
				return false;
			}

			$GLOBALS['nexus_route_pages_lock_owner'] = [
				'driver' => 'mysql',
				'name'   => $lock_name,
			];

			if ( empty( $GLOBALS['nexus_route_pages_lock_shutdown_registered'] ) ) {
				register_shutdown_function( 'nexus_release_route_pages_lock' );
				$GLOBALS['nexus_route_pages_lock_shutdown_registered'] = true;
			}

			return true;
		}
	}

	$option_name = 'nexus_route_pages_lock';
	$token       = nexus_get_route_pages_stamp() . '|' . uniqid( '', true );

	if ( ! add_option( $option_name, $token, '', false ) ) {
		return false;
	}

	$GLOBALS['nexus_route_pages_lock_owner'] = [
		'driver' => 'option',
		'name'   => $option_name,
		'token'  => $token,
	];

	if ( empty( $GLOBALS['nexus_route_pages_lock_shutdown_registered'] ) ) {
		register_shutdown_function( 'nexus_release_route_pages_lock' );
		$GLOBALS['nexus_route_pages_lock_shutdown_registered'] = true;
	}

	return true;
}

/**
 * Release the provisioning lock owned by this request.
 *
 * @return void
 */
function nexus_release_route_pages_lock() {
	$owner = $GLOBALS['nexus_route_pages_lock_owner'] ?? null;

	if ( ! is_array( $owner ) || empty( $owner['driver'] ) || empty( $owner['name'] ) ) {
		return;
	}

	global $wpdb;

	if ( 'mysql' === $owner['driver'] ) {
		if ( is_object( $wpdb ) && method_exists( $wpdb, 'prepare' ) && method_exists( $wpdb, 'get_var' ) ) {
			$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $owner['name'] ) );
		}
	} elseif ( 'option' === $owner['driver'] && ! empty( $owner['token'] ) ) {
		$current = get_option( $owner['name'] );

		if ( is_string( $current ) && hash_equals( (string) $owner['token'], $current ) ) {
			delete_option( $owner['name'] );
		}
	}

	unset( $GLOBALS['nexus_route_pages_lock_owner'] );
}

/**
 * Whether page provisioning runs in this request.
 *
 * Provisioning runs once per deployed revision (deploy marker, else theme
 * version) on the first regular request that wins the cross-request lock.
 * Concurrent requests skip provisioning entirely and therefore cannot insert
 * the same route page more than once. Cron, AJAX and installs never consume
 * the stamp.
 *
 * @return bool
 */
function nexus_route_pages_ensure_due() {
	static $due = null;

	if ( null === $due ) {
		$due = ! ( wp_installing() || wp_doing_ajax() || wp_doing_cron() )
			&& get_option( 'nexus_route_pages_stamp' ) !== nexus_get_route_pages_stamp()
			&& nexus_acquire_route_pages_lock();
	}

	return $due;
}

/**
 * Store the stamp after every provisioning hook of this request has run.
 *
 * Only the request that acquired the provisioning lock reaches this branch.
 * inside the same critical section.
 *
 * @return void
 */
function nexus_mark_route_pages_ensured() {
	if ( ! nexus_route_pages_ensure_due() ) {
		return;
	}

	update_option( 'nexus_route_pages_stamp', nexus_get_route_pages_stamp(), true );
	nexus_release_route_pages_lock();
}
add_action( 'init', 'nexus_mark_route_pages_ensured', 99 );

/**
 * Pages the theme provisions on their canonical slug with their template.
 *
 * `legacy` slugs are renamed before a new page is inserted, so page IDs stay
 * attached to menus and internal references.
 *
 * @return array<int, array{slug: string, legacy?: array<int, string>, title: string, excerpt: string, template: string}>
 */
function nexus_get_provisioned_pages() {
	return [
		[
			'slug'     => 'technisches-seo-wordpress',
			'title'    => 'Technisches SEO für WordPress',
			'excerpt'  => 'Technischer SEO-Befund und vereinbarte Korrekturen für bestehende WordPress-Websites. Prüfumfang, Preis und Abnahme stehen vor dem Start fest.',
			'template' => 'page-technisches-seo-wordpress.php',
		],
		[
			'slug'     => 'wordpress-website-uebernehmen',
			'title'    => 'WordPress-Website übernehmen und weiterentwickeln',
			'excerpt'  => 'Bestehende WordPress-Website prüfen: Übernahme-Check mit schriftlichem Befund, danach gezielte Weiterentwicklung mit vereinbartem Umfang.',
			'template' => 'page-wordpress-website-uebernehmen.php',
		],
		[
			'slug'     => 'referenzen',
			'title'    => 'WordPress-Referenzen und Projekte',
			'excerpt'  => 'Ausgewählte WordPress-Projekte mit Ausgangslage, eigenem Beitrag und öffentlich prüfbaren Websites.',
			'template' => 'page-referenzen.php',
		],
		[
			'slug'     => 'solar-waermepumpen-leadgenerierung',
			'legacy'   => [ 'website-fuer-solar-und-waermepumpen-anbieter' ],
			'title'    => 'Leadgenerierung für Solar- und Wärmepumpen-Anbieter',
			'excerpt'  => 'B2B-Landingpage für Solar-, Wärmepumpen- und Speicher-Anbieter mit Website-, Tracking- und Conversion-Fokus.',
			'template' => 'page-solar-waermepumpen-leadgenerierung.php',
		],
		[
			'slug'     => 'hasim-uener',
			'legacy'   => [ 'uber-mich' ],
			'title'    => 'Haşim Üner',
			'excerpt'  => 'Personenseite: Stationen, Kompetenzen und Arbeitsweise von Haşim Üner.',
			'template' => 'page-hasim-uener.php',
		],
		[
			'slug'     => 'solar-leads-kaufen-alternative',
			'title'    => 'Solar Leads kaufen – Alternative: eigenes Anfragesystem',
			'excerpt'  => 'Intercept-Landingpage für Suchintent „Solar Leads kaufen": Argumentation für eigene Anfragesysteme statt Portal-Leads.',
			'template' => 'page-solar-leads-kaufen-alternative.php',
		],
		[
			'slug'     => 'server-side-tracking-b2b',
			'title'    => 'Server-Side Tracking für B2B-Leadgenerierung',
			'excerpt'  => 'Server-Side Tracking auf eigenem Server: GA4, Meta CAPI, Consent Mode v2 für B2B-Anfragesysteme.',
			'template' => 'page-server-side-tracking-b2b.php',
		],
		[
			'slug'     => 'landingpage-erstellen-lassen',
			'title'    => 'Landingpage erstellen lassen',
			'excerpt'  => 'Landingpage zum Festpreis: eine WordPress-Seite für ein Angebot mit Konzept, Text, Anfrageformular, seitenbezogener Herkunfts- und Conversion-Erfassung und Abnahme.',
			'template' => 'page-landingpage-erstellen-lassen.php',
		],
		[
			'slug'     => 'conversion-optimierung',
			'title'    => 'Conversion-Optimierung für B2B',
			'excerpt'  => 'Conversion-Optimierung für B2B-Websites mit wenig Traffic: schriftlicher Befund der Anfragestrecke, danach Umsetzung zu festen Preisen.',
			'template' => 'page-conversion-optimierung.php',
		],
		[
			'slug'     => 'wordpress-website-erstellen-lassen',
			'title'    => 'WordPress-Website erstellen lassen',
			'excerpt'  => 'WordPress-Website zum Festpreis: Neubau oder Relaunch auf einer Testumgebung, live nach Ihrer Abnahme. Jede alte URL bekommt eine Weiterleitung.',
			'template' => 'page-wordpress-website-erstellen-lassen.php',
		],
		[
			'slug'     => 'webdesign-hannover',
			'title'    => 'Webdesign Hannover',
			'excerpt'  => 'Gestaltung und Relaunch von WordPress-Websites für Unternehmen in Hannover und der Region.',
			'template' => 'page-webdesign-hannover.php',
		],
		[
			'slug'     => 'woocommerce-agentur-hannover',
			'title'    => 'WooCommerce Agentur Hannover',
			'excerpt'  => 'WooCommerce-Shops in der Region Hannover entwickeln, übernehmen und betreuen.',
			'template' => 'page-woocommerce-agentur-hannover.php',
		],
		[
			'slug'     => 'wordpress-wartung',
			'title'    => 'WordPress-Wartung mit Anfrage-Test',
			'excerpt'  => 'Monatliche WordPress-Wartung mit echter Testanfrage: Updates, Backups und die Prüfung, ob Anfragen ankommen und gemessen werden.',
			'template' => 'page-wordpress-wartung.php',
		],
		[
			'slug'     => 'meta-ads-solar-betreuung',
			'title'    => 'Meta-Ads-Betreuung für PV-Betriebe',
			'excerpt'  => 'Laufende Facebook- und Instagram-Kampagnen für Photovoltaikbetriebe, persönlich betreut und mit dem Vertrieb abgestimmt: welche Anfragen zu Beratungsterminen und Angeboten führen.',
			'template' => 'page-meta-ads-solar-betreuung.php',
		],
		[
			'slug'     => 'online-marketing-freelancer',
			'title'    => 'Online Marketing Freelancer',
			'excerpt'  => 'Laufende Betreuung von Website, Werbung und Messung mit festem Monatsumfang und festem Monatspreis.',
			'template' => 'page-online-marketing-freelancer.php',
		],
	];
}

/**
 * Ensure one provisioned page exists on its slug with its template.
 *
 * @param array{slug: string, legacy?: array<int, string>, title: string, excerpt: string, template: string} $page Page definition.
 * @return void
 */
function nexus_ensure_provisioned_page( array $page ) {
	$page_id = nexus_get_page_id( [ $page['slug'] ] );

	if ( ! $page_id ) {
		foreach ( $page['legacy'] ?? [] as $legacy_slug ) {
			$legacy_page = get_page_by_path( $legacy_slug );

			if ( $legacy_page instanceof WP_Post ) {
				$page_id = wp_update_post(
					wp_slash(
						[
							'ID'        => (int) $legacy_page->ID,
							'post_name' => $page['slug'],
						]
					),
					true
				);
				break;
			}
		}
	}

	if ( ! $page_id ) {
		$page_id = wp_insert_post(
			wp_slash(
				[
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $page['title'],
					'post_name'    => $page['slug'],
					'post_content' => '',
					'post_excerpt' => $page['excerpt'],
				]
			),
			true
		);
	}

	if ( is_wp_error( $page_id ) || ! $page_id ) {
		return;
	}

	if ( $page['template'] !== (string) get_post_meta( (int) $page_id, '_wp_page_template', true ) ) {
		update_post_meta( (int) $page_id, '_wp_page_template', $page['template'] );
	}
}

/**
 * Provision every page from nexus_get_provisioned_pages() once per deploy.
 *
 * @return void
 */
function nexus_maybe_ensure_provisioned_pages() {
	if ( ! nexus_route_pages_ensure_due() ) {
		return;
	}

	foreach ( nexus_get_provisioned_pages() as $page ) {
		nexus_ensure_provisioned_page( $page );
	}
}
add_action( 'init', 'nexus_maybe_ensure_provisioned_pages', 27 );

/**
 * Ensure the anonymized methodology case lives on the anonymized slug.
 *
 * Redirect map, canonicals and internal links already target
 * /case-study-solar-leadgenerierung/, but the editor-owned page keeps its
 * stored post_name until it is migrated here. Without the rename the URL
 * resolver falls back to /e3-new-energy/ and the legacy 301 stays a
 * self-referencing no-op. Rename only, never insert: an intentionally
 * unpublished case must not resurface through provisioning.
 *
 * @return void
 */
function nexus_maybe_ensure_case_study_page() {
	if ( ! nexus_route_pages_ensure_due() ) {
		return;
	}

	$case_page_id = nexus_get_page_id( [ 'case-study-solar-leadgenerierung' ] );
	if ( $case_page_id ) {
		if ( 'page-e3-new-energy.php' === get_post_meta( (int) $case_page_id, '_wp_page_template', true ) ) {
			update_post_meta( (int) $case_page_id, '_wp_page_template', 'page-case-study-solar.php' );
		}
		return;
	}

	$legacy_page = null;

	foreach ( [ 'e3-new-energy', 'case-e3' ] as $legacy_slug ) {
		$legacy_page = get_page_by_path( $legacy_slug );

		if ( $legacy_page instanceof WP_Post ) {
			break;
		}
	}

	if ( ! ( $legacy_page instanceof WP_Post ) ) {
		return;
	}

	$page_id = wp_update_post(
		wp_slash(
			[
				'ID'        => (int) $legacy_page->ID,
				'post_name' => 'case-study-solar-leadgenerierung',
			]
		),
		true
	);

	if ( is_wp_error( $page_id ) ) {
		return;
	}

	update_post_meta( (int) $page_id, '_wp_page_template', 'page-case-study-solar.php' );
}
add_action( 'init', 'nexus_maybe_ensure_case_study_page', 27 );
