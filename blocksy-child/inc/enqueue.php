<?php
/**
 * NEXUS Asset Management (CSS/JS Enqueue)
 *
 * Zentrale Registrierung aller Styles und Scripts.
 * Static asset versions on live-like environments, filemtime() only in local development.
 *
 * [Speed] Enqueue-Logik: Conditional Loading per Template/Seitentyp.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', 'hu_enqueue_assets', 20 );

/**
 * Determine whether the current request renders the person page.
 *
 * @return bool
 */
function hu_is_person_page() {
	return is_page_template( 'page-hasim-uener.php' ) || is_page( 'hasim-uener' );
}

/**
 * Drop the core block stylesheet on the person page.
 *
 * Die Seite hat keinen Editor-Inhalt — das Markup kommt vollstaendig aus
 * page-hasim-uener.php, Header und Footer sind eigene Template-Parts. Das
 * Block-Stylesheet blockiert das Rendering trotzdem mit ~13 KB, von denen
 * Lighthouse 99,8 % als ungenutzt misst. Bewusst nur diese eine Route und
 * bewusst nur wp-block-library: die Inline-Variablen aus theme.json und
 * die Blocksy-Styles bleiben unangetastet.
 *
 * @return void
 */
function hu_dequeue_block_library_on_person_page() {
	if ( ! hu_is_person_page() ) {
		return;
	}

	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
}
add_action( 'wp_enqueue_scripts', 'hu_dequeue_block_library_on_person_page', 100 );

/**
 * WordPress-Emoji-Erkennung im Frontend abschalten.
 *
 * Das Kern-Skript legt sein Testergebnis im sessionStorage ab und laedt in
 * Browsern ohne passende Emoji-Schrift Bilder von s.w.org nach. Die Seite
 * speichert beim Lesen nichts im Browser und laedt nichts von Dritten;
 * aktuelle Browser zeigen Emoji selbst an.
 *
 * @return void
 */
function hu_disable_frontend_emoji_detection() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	// Ohne diesen Hook bricht wp_enqueue_emoji_styles() selbst ab (Core-Weg).
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
}
add_action( 'init', 'hu_disable_frontend_emoji_detection' );

/**
 * Enqueue all theme styles and scripts conditionally.
 *
 * @return void
 */
function hu_enqueue_assets() {
	$css_dir = get_stylesheet_directory() . '/assets/css/';
	$css_uri = get_stylesheet_directory_uri() . '/assets/css/';
	$js_dir  = get_stylesheet_directory() . '/assets/js/';
	$js_uri  = get_stylesheet_directory_uri() . '/assets/js/';
	$queried_id = get_queried_object_id();
	$is_seo_cornerstone_template = $queried_id && 'page-seo-cornerstone.php' === get_page_template_slug( $queried_id );
	$is_cluster_page = function_exists( 'nexus_is_service_cluster_page' ) && nexus_is_service_cluster_page();
	$is_checkfox_decision = is_singular( 'post' ) && $queried_id && 'checkfox-solar-waermepumpe-einordnung' === get_post_field( 'post_name', $queried_id );
	$is_sst_route = is_page( 'server-side-tracking-b2b' ) || is_page_template( 'page-server-side-tracking-b2b.php' );
	$is_ga4_route = is_page( 'ga4-tracking-setup' )
		|| is_page_template( 'page-ga4.php' )
		|| ( function_exists( 'nexus_get_current_service_cluster_route_slug' ) && 'ga4-tracking-setup' === nexus_get_current_service_cluster_route_slug() );
	$is_case_study_route = is_page( [ 'case-study-solar-leadgenerierung', 'e3-new-energy' ] ) || is_page_template( 'page-case-study-solar.php' );

	$is_aroundhome_decision = is_singular( 'post' ) && $queried_id && 'aroundhome-solar-einordnung' === get_post_field( 'post_name', $queried_id );
	$is_provider_decision   = $is_checkfox_decision || $is_aroundhome_decision;
	$is_client_portal = is_page_template( 'template-portal.php' );
	$is_glossary_hub = function_exists( 'nexus_is_glossary_hub_page' ) && nexus_is_glossary_hub_page();
	$is_glossary = $is_glossary_hub || is_singular( 'glossary_term' );
	$is_results_hub = function_exists( 'hu_is_results_hub_request' ) && hu_is_results_hub_request();
	$is_references = is_page( 'referenzen' ) || is_page_template( 'page-referenzen.php' );
	$is_webdesign = is_page( 'webdesign-hannover' );
	$is_shop_page = is_page( 'woocommerce-agentur-hannover' );
	$is_takeover = is_page( 'wordpress-website-uebernehmen' ) || is_page_template( 'page-wordpress-website-uebernehmen.php' );
	$is_technical_seo = is_page( 'technisches-seo-wordpress' ) || is_page_template( 'page-technisches-seo-wordpress.php' );
	$is_whitelabel = function_exists( 'nexus_is_agency_nav_context' ) && nexus_is_agency_nav_context();

	// ── Parent Theme ──────────────────────────────────────────────
	wp_enqueue_style(
		'blocksy-child-style',
		get_stylesheet_uri(),
		[],
		hu_get_asset_version( get_stylesheet_directory() . '/style.css' )
	);

	// ── Legacy compatibility provider ──────────────────────────────
	// Startseite, Personenseite, Ergebnisse-Hub, Glossar, White-Label, Kontakt
	// Server-Side Tracking, GA4 Conversion-Tracking und Fallstudie stehen vollstaendig auf system.css und konsumieren weder NX- noch
	// unpraefixierte Provider-Tokens. Alle anderen Routen behalten den
	// Legacy-Provider, bis ihre impliziten Token-/Selector-Abhaengigkeiten
	// einzeln nachgewiesen und migriert sind.
	$is_contact_route          = function_exists( 'nexus_is_contact_page' ) && nexus_is_contact_page();
	$is_monitor_route          = function_exists( 'hu_monitor_is_route' ) && hu_monitor_is_route();
	$is_maintenance            = function_exists( 'hu_is_maintenance_page' ) && hu_is_maintenance_page();
	$is_meta_ads_solar         = function_exists( 'hu_is_meta_ads_solar_page' ) && hu_is_meta_ads_solar_page();
	$uses_legacy_design_system = ! ( is_front_page() || hu_is_person_page() || $is_results_hub || $is_references || $is_webdesign || $is_shop_page || $is_takeover || $is_technical_seo || $is_glossary || $is_whitelabel || $is_contact_route || $is_monitor_route || $is_maintenance || $is_meta_ads_solar || is_page( 'wordpress-website-erstellen-lassen' ) || is_page_template( 'page-wordpress-website-erstellen-lassen.php' ) || $is_sst_route || $is_ga4_route || $is_case_study_route );
	if ( $uses_legacy_design_system ) {
		hu_enqueue_css( 'nexus-design-system', 'design-system.css', [ 'blocksy-child-style' ] );
	}

	/*
	 * Das Gutachten-Designsystem: Tokens auf :root, Kopf und Fuss, die
	 * Bausteine der umgestellten Routen. Global, weil Kopf und Fuss auf jeder
	 * Route erscheinen — auch auf denen, die ihren Seiteninhalt noch im alten
	 * Kleid rendern. Loest site-header-premium.css und site-footer.css ab.
	 */
	hu_enqueue_css( 'nexus-system-css', 'system.css', [ 'blocksy-child-style' ] );

	if ( nexus_glossary_has_link_context() ) {
		hu_enqueue_css( 'nexus-glossary-links-css', 'glossary-links.css', [ 'nexus-system-css' ] );
		hu_enqueue_js( 'nexus-glossary-links-js', 'glossary-links.js', [] );
	}

	// ── Client Portal only ─────────────────────────────────────────
	if ( $is_client_portal ) {
		hu_enqueue_css( 'nexus-client-portal-css', 'client-portal.css', [ 'blocksy-child-style' ] );
	}

	// ── GLOBAL: Core JS (Scroll-Spy, FAQ, Counter, Progress Bar) ──
	hu_enqueue_js( 'nexus-core-js', 'nexus-core.js' );
	/*
	 * Die Leiste bringt ihr eigenes, kleines Skript mit: Klappblatt auf
	 * schmalen Schirmen und gemessene Hoehe als --leiste-h.
	 */
	$uses_leiste = ( ! function_exists( 'nexus_is_blog_header_context' ) || ! nexus_is_blog_header_context() )
		&& ( ! function_exists( 'nexus_is_energy_systems_context' ) || ! nexus_is_energy_systems_context() )
		&& ( ! function_exists( 'hu_is_energy_demo_request_path' ) || ! hu_is_energy_demo_request_path() );

	if ( $uses_leiste ) {
		hu_enqueue_js( 'nexus-leiste-js', 'leiste.js', [] );
	}

	// ── RECHTLICHES: gemeinsames Editorial-Layout + Modal ───────────
	$is_legal_page = is_page( [ 'datenschutz', 'impressum' ] );

	if ( $is_legal_page ) {
		hu_enqueue_css( 'nexus-legal-pages-css', 'legal-pages.css', [ 'nexus-system-css' ] );
		hu_enqueue_js( 'nexus-legal-pages-js', 'legal-pages.js', [] );
	} else {
		// Auf allen anderen Seiten werden Legal-CSS und Interaktion erst beim
		// Oeffnen des Overlays von legal-modal.js nachgeladen. So bleibt die
		// Startseite frei von ungenutzten Rechtstext-Assets.
		hu_enqueue_js( 'nexus-legal-modal-js', 'legal-modal.js' );
	}

	if ( ( is_front_page() || $is_sst_route || $is_ga4_route || $is_whitelabel ) && wp_script_is( 'ct-scripts', 'registered' ) ) {
		hu_mark_script_for_defer( 'ct-scripts' );
	}

	$calendar_embed = function_exists( 'nexus_get_audit_calendar_embed_config' ) ? nexus_get_audit_calendar_embed_config() : [];

	if ( ! $is_sst_route && ! empty( $calendar_embed['origin'] ) && ! empty( $calendar_embed['cal_link'] ) && ! empty( $calendar_embed['url'] ) ) {
		hu_enqueue_js( 'nexus-cal-embed-js', 'cal-embed.js', [ 'nexus-core-js' ] );
		wp_localize_script(
			'nexus-cal-embed-js',
			'NexusCalEmbedConfig',
			[
				'bookingUrl'     => esc_url_raw( (string) $calendar_embed['url'] ),
				'calOrigin'      => esc_url_raw( (string) $calendar_embed['origin'] ),
				'calLink'        => sanitize_text_field( (string) $calendar_embed['cal_link'] ),
				'bookingLinks'   => array_values(
					array_filter(
						array_map(
							static function ( $entry ) {
								if ( ! is_array( $entry ) ) {
									return null;
								}

								$url      = isset( $entry['url'] ) ? esc_url_raw( (string) $entry['url'] ) : '';
								$cal_link = isset( $entry['cal_link'] ) ? sanitize_text_field( (string) $entry['cal_link'] ) : '';

								if ( '' === $url || '' === $cal_link ) {
									return null;
								}

								return [
									'url'      => $url,
									'calLink'  => $cal_link,
								];
							},
							(array) ( $calendar_embed['booking_links'] ?? [] )
						)
					)
				),
				'namespace'      => 'nexus-audit-call',
				'embedScriptUrl' => esc_url_raw( 'https://app.cal.com/embed/embed.js' ),
			]
		);
	}


	// ── GLOBAL: Blog-Header (nicht auf Blog-Index — nutzt Site-Header) ──
	// Die Leiste im Lesemodus kommt aus system.css; blog-header.css ist entfallen.
	// Der Blog-Bereich laedt leiste.js hier selbst: der globale Block oben
	// schliesst ihn aus, weil der Kopf dort ueber blog-header.php entsteht.
	if ( ( is_archive() || is_singular( 'post' ) ) && ! is_home() ) {
		hu_enqueue_js( 'nexus-leiste-js', 'leiste.js', [] );
	}

	// ── GLOBAL: Blog Notify ────────────────────────────────────────
	if ( is_archive() || ( is_singular( 'post' ) && ! $is_provider_decision ) || ( function_exists( 'nexus_is_blog_notify_page' ) && nexus_is_blog_notify_page() ) ) {
		hu_enqueue_css( 'nexus-blog-notify-css', 'blog-notify.css', [ 'nexus-design-system' ] );
		hu_enqueue_js( 'nexus-blog-notify-js', 'blog-notify.js', [ 'nexus-core-js' ] );
		wp_localize_script(
			'nexus-blog-notify-js',
			'NexusBlogNotifyConfig',
			[
				'restEndpoint'   => esc_url_raw( rest_url( 'nexus/v1/blog-subscribe' ) ),
				'nonce'          => wp_create_nonce( 'nexus_blog_notify_subscribe' ),
				'successMessage' => 'Fast geschafft. Bitte bestätigen Sie Ihre Anmeldung über die E-Mail in Ihrem Postfach.',
				'errorMessage'   => 'Das hat gerade nicht funktioniert. Bitte prüfen Sie Ihre E-Mail-Adresse oder versuchen Sie es gleich noch einmal.',
			]
		);
	}

	if ( is_category() || ( is_singular( 'post' ) && ! $is_provider_decision ) ) {
		hu_enqueue_css( 'nexus-post-visual-css', 'post-visual.css', [ 'nexus-design-system' ] );
	}

	/*
	 * ── A) Startseite ──────────────────────────────────────────────
	 * Seit dem Umbau auf den Gutachten-Standard (2026-09-12) laedt die Route
	 * nur noch system.css plus ihr eigenes Delta; front-page.php haengt
	 * startseite-strecke.css und startseite-strecke.js selbst an (seit
	 * 2026-09-24, vorher startseite.css, startseite-rest-v1.css, home-feld.js,
	 * home-uebergabe.js und navigation-ecosystem.css/.js).
	 *
	 * startseite.js ist 2026-09-16 entfallen. Es hat Hero-Copy, Trust-Zeile und
	 * Fall-Text zur Laufzeit ueberschrieben und sein CSS in den head injiziert;
	 * beides liegt jetzt im Template und im Stylesheet. Die Route laedt auf
	 * dieser Ebene kein eigenes JavaScript mehr.
	 *
	 * Abgehaengt sind homepage.css, homepage-redesign.css, homepage-art.css,
	 * homepage-art-v3.css, homepage-flow.css und homepage-redesign.js — rund
	 * 139 KB CSS, von denen die neue Seite keine Regel mehr benutzt.
	 * homepage.css und homepage-redesign.css bleiben im Repo: Agentur-,
	 */

	// ── B) Blog archive surfaces ──────────────────────────────────
	if ( is_home() || is_category() ) {
		hu_enqueue_css( 'nexus-blog-archive-css', 'blog-archive.css', [ 'nexus-design-system' ] );
		hu_enqueue_js( 'nexus-blog-archive-js', 'blog-archive.js', [ 'nexus-core-js' ] );
	}

	// ── C) Kategorie-Seiten (Pillar Hub) ──────────────────────────
	if ( is_category() ) {
		hu_enqueue_css( 'nexus-category-hub-css', 'category-hub.css', [ 'nexus-blog-archive-css' ] );
	}

	// ── C2) Sonstige Archiv-Seiten (Tag, Datum etc.) ──────────────
	if ( is_archive() && ! is_home() && ! is_category() ) {
		hu_enqueue_css( 'nexus-archive-css', 'archive.css', [ 'nexus-design-system' ] );
		hu_enqueue_css( 'nexus-home-css', 'homepage.css', [ 'nexus-design-system' ] );
	}

	// ── D) Einzelbeitrag (Blog Post) ──────────────────────────────
	if ( is_singular( 'post' ) || $is_seo_cornerstone_template ) {
		hu_enqueue_css( 'nexus-single-css', 'single.css', [ 'nexus-design-system' ] );
	}

	if ( is_singular( 'post' ) ) {
		if ( ! $is_provider_decision ) {
			hu_enqueue_css( 'nexus-related-content-css', 'related-content.css', [ 'nexus-design-system' ] );
			hu_enqueue_css( 'nexus-footer-cta-css', 'footer-cta.css', [ 'nexus-design-system' ] );
			hu_enqueue_js( 'nexus-blog-inline-cta-js', 'blog-inline-cta.js', [ 'nexus-core-js' ] );
		}

		// Editorial layer: progress bar, share rail, FAQ, rating, author bio.
		hu_enqueue_css( 'nexus-single-editorial-css', 'single-editorial.css', [ 'nexus-single-css' ] );
		hu_enqueue_js( 'nexus-single-editorial-js', 'single-editorial.js', [ 'nexus-core-js' ] );

		$post_content = $queried_id ? (string) get_post_field( 'post_content', $queried_id ) : '';
		if ( $is_provider_decision || has_shortcode( $post_content, 'hu_cpo_calculator' ) ) {
			hu_enqueue_css( 'nexus-cpo-calculator-css', 'cpo-calculator.css', [ 'nexus-single-editorial-css' ] );
			hu_enqueue_js( 'nexus-cpo-calculator-js', 'cpo-calculator.js', [ 'nexus-core-js' ] );
		}

		if ( has_shortcode( $post_content, 'hu_wartung_rechner' ) ) {
			hu_enqueue_css( 'nexus-wartung-rechner-css', 'wartung-rechner.css', [ 'nexus-single-editorial-css' ] );
			hu_enqueue_js( 'nexus-wartung-rechner-js', 'wartung-rechner.js', [] );
		}

		if ( $is_checkfox_decision ) {
			hu_enqueue_css( 'nexus-checkfox-decision-css', 'checkfox-decision.css', [ 'nexus-cpo-calculator-css' ] );
			hu_enqueue_js( 'nexus-checkfox-decision-js', 'checkfox-decision.js', [ 'nexus-cpo-calculator-js' ] );
		}

		if ( $is_aroundhome_decision ) {
			hu_enqueue_css( 'nexus-aroundhome-decision-css', 'aroundhome-decision.css', [ 'nexus-cpo-calculator-css' ] );
			hu_enqueue_js( 'nexus-aroundhome-decision-js', 'aroundhome-decision.js', [ 'nexus-cpo-calculator-js' ] );
		}

		wp_localize_script(
			'nexus-single-editorial-js',
			'NexusSingleEditorial',
			[
				'restEndpoint' => esc_url_raw( rest_url( 'nexus/v1/post-rating' ) ),
				'nonce'        => wp_create_nonce( 'wp_rest' ),
				'postId'       => (int) get_the_ID(),
				'successMsg'   => __( 'Danke für Ihr Feedback.', 'blocksy-child' ),
				'errorMsg'     => __( 'Das hat gerade nicht funktioniert. Bitte erneut versuchen.', 'blocksy-child' ),
				'shareUrl'     => esc_url_raw( get_permalink() ),
				'shareTitle'   => wp_strip_all_tags( get_the_title() ),
			]
		);
	}

	if ( is_singular( 'post' ) || $is_seo_cornerstone_template ) {

		// Hide duplicate title from Blocksy (single posts + cornerstone template)
		wp_add_inline_style( 'blocksy-child-style', '
			.single-post .entry-header .entry-title,
			.single-post .ct-page-title,
			.page-template-page-seo-cornerstone .entry-header .entry-title,
			.page-template-page-seo-cornerstone .ct-page-title,
			.single-template-page-seo-cornerstone .entry-header .entry-title,
			.single-template-page-seo-cornerstone .ct-page-title {
				display: none !important;
			}
		' );
	}

	// ── E) Personenseite /hasim-uener/ ────────────────────────────
	// Das Story-Delta steht auf system.css. Das kleine Seitenskript setzt nur
	// den aktiven Abschnitt und den Fortschritt; alle Inhalte bleiben ohne JS
	// sichtbar und prefers-reduced-motion wird im Stylesheet respektiert.
	if ( hu_is_person_page() ) {
		hu_enqueue_css( 'nexus-about-css', 'hasim-uener.css', [ 'nexus-system-css' ] );
		hu_enqueue_js( 'nexus-about-js', 'hasim-uener.js', [] );
	}

	// ── E1) Anfrage-Monitor ───────────────────────────────────────
	if ( $is_monitor_route ) {
		hu_enqueue_css( 'hu-anfrage-monitor-css', 'anfrage-monitor.css', [ 'nexus-system-css' ] );
	}

	// ── E1b) WordPress-Wartung ────────────────────────────────────
	if ( $is_maintenance ) {
		hu_enqueue_css( 'hu-wordpress-wartung-css', 'wordpress-wartung.css', [ 'nexus-system-css' ] );
		hu_enqueue_js( 'hu-wordpress-wartung-js', 'wordpress-wartung.js', [] );
	}

	// ── E1c) Meta-Ads-Betreuung für PV-Betriebe ───────────────────
	// Das Skript blendet nur Druckknopf und Zählzeile des Übergabeprotokolls
	// ein und setzt den aktiven Abschnitt. Ohne JS bleibt alles lesbar.
	if ( $is_meta_ads_solar ) {
		hu_enqueue_css( 'hu-meta-ads-solar-css', 'meta-ads-solar.css', [ 'nexus-system-css' ] );
		hu_enqueue_js( 'hu-meta-ads-solar-js', 'meta-ads-solar.js', [] );
	}

	// ── E2) Kontakt ───────────────────────────────────────────────
	if ( $is_contact_route ) {
		hu_enqueue_css( 'nexus-contact-css', 'contact.css', [ 'nexus-system-css' ] );
		// Vor contact.js, damit der Zuhoerer steht, bevor das Formular den ersten Schritt meldet.
		hu_enqueue_js( 'nexus-contact-events-js', 'contact-events.js', [] );
		wp_localize_script( 'nexus-contact-events-js', 'NexusContactEventsConfig', [
			'endpoint' => esc_url_raw( rest_url( 'nexus/v1/solar-events' ) ),
			'page'     => nexus_contact_event_page(),
		] );
		hu_enqueue_js( 'nexus-contact-js', 'contact.js', [ 'nexus-core-js' ] );
		$contact_requested_type = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : '';
		$contact_type_options   = function_exists( 'nexus_get_contact_request_type_options' ) ? nexus_get_contact_request_type_options() : [];
		$contact_is_scoped_landing = in_array( $contact_requested_type, [ 'audit', 'implementation', 'ongoing' ], true )
			&& isset( $contact_type_options[ $contact_requested_type ] );

		wp_localize_script(
			'nexus-contact-js',
			'NexusContactConfig',
			[
				'restEndpoint'     => esc_url_raw( rest_url( 'nexus/v1/contact-request' ) ),
				'successMessage'   => sprintf(
					'Danke. Ihre Anfrage ist eingegangen. Sie erhalten %s eine persönliche, händisch geprüfte Rückmeldung per E-Mail.',
					hu_response_promise( 'window' )
				),
				'errorMessage'     => 'Die Anfrage konnte gerade nicht gesendet werden. Bitte versuchen Sie es erneut.',
				'callUrl'          => esc_url_raw( function_exists( 'nexus_get_audit_calendar_url' ) ? nexus_get_audit_calendar_url() : home_url( '/kontakt/' ) ),
				'isScopedLanding'  => $contact_is_scoped_landing,
			]
		);
	}

	// ── F) Template: Agentur ──────────────────────────────────────
	// page-wordpress-agentur.php laedt seine Assets (agentur-decision.css,
	// Navigation) selbst. Das fruehere Agentur-Stylesheet samt Formular-JS
	// wurde hier geladen und im Template sofort wieder entfernt; es ist seit
	// 2026-09-22 geloescht.

	// ── F1a) Solar-/Wärmepumpen-Leadgenerierung (Anfragestrecke) ──
	// Die Seite steht im Gutachten-Standard und bringt ihr Designsystem
	// vollstaendig selbst mit: eigene Tokens unter .strecke-doc, eigene
	// Schriftfamilien, kein .hu-hp-Brand-Kit. homepage-redesign.css und
	// solar-leadgenerierung-solara.css werden deshalb NICHT mehr geladen —
	// sie brachten das Karten-/Creme-System der uebrigen Domain mit, gegen
	// das dieses Blatt gerade gebaut ist.
	//
	// solar-leadgenerierung-solara.js bleibt: darin lebt der mehrstufige
	// Marktcheck (REST → CRM) samt Ankerbehandlung. Es haengt an
	// .solara-landing, das die Seite weiterhin als Wurzelklasse traegt.
	// anfragestrecke.js kommt daneben und macht nur Rechner, die beiden
	// Aufbau-Bewegungen und die Kapitelmarke.
	if ( is_page( 'solar-waermepumpen-leadgenerierung' ) || is_page_template( 'page-solar-waermepumpen-leadgenerierung.php' ) ) {
		hu_enqueue_css( 'nexus-anfragestrecke-css', 'anfragestrecke.css', [ 'nexus-design-system' ] );
		hu_enqueue_js( 'nexus-anfragestrecke-js', 'anfragestrecke.js', [] );
		hu_enqueue_js( 'nexus-solar-streckenmodul-js', 'solar-streckenmodul.js', [] );
		hu_enqueue_js( 'nexus-solar-events-js', 'solar-events.js', [] );
		wp_localize_script( 'nexus-solar-events-js', 'NexusSolarEventsConfig', [
			'endpoint' => esc_url_raw( rest_url( 'nexus/v1/solar-events' ) ),
			'page' => nexus_solar_event_page(),
		] );
		hu_enqueue_js( 'nexus-solar-leadgen-solara-js', 'solar-leadgenerierung-solara.js', [ 'nexus-core-js' ] );

		$marktcheck_cfg = [
			'restEndpoint' => esc_url_raw( rest_url( 'nexus/v1/audit-request' ) ),
			'contractVersion' => function_exists( 'nexus_get_review_request_contract_version' )
				? nexus_get_review_request_contract_version()
				: '',
			'calcomUrl'    => function_exists( 'hu_get_analysis_calcom_base_url' )
				? hu_get_analysis_calcom_base_url()
				: 'https://cal.com/hasim-uener/30min?overlayCalendar=true',
			'diagnoseUrl'  => function_exists( 'hu_get_request_analysis_url' )
				? hu_get_request_analysis_url()
				: home_url( '/solar-waermepumpen-leadgenerierung/#marktcheck' ),
			'caseUrl'      => home_url( '/case-study-solar-leadgenerierung/' ),
			'privacyUrl'   => home_url( '/datenschutz/' ),
			// Der Erfolgsdialog des Marktchecks hatte seine eigene Fassung der
			// Zusage im Skript stehen und konnte sie damit ueberschreiben.
			// Jetzt reicht der Canon sie durch.
			'replyPromise' => hu_response_promise( 'window' ),
			'marketcheckPrice' => function_exists( 'hu_marketcheck_price' ) ? hu_marketcheck_price( true ) : 'kostenlos',
			'pageUrl'      => function_exists( 'nexus_get_energy_systems_url' )
				? nexus_get_energy_systems_url()
				: home_url( '/solar-waermepumpen-leadgenerierung/' ),
		];
		wp_localize_script( 'nexus-solar-leadgen-solara-js', 'NexusMarktcheckConfig', $marktcheck_cfg );
	}

	// ── F1a-int) SEO-Sub-Pages mit gemeinsamem .hu-intercept-System ──
	$intercept_routes = [
		'solar-leads-kaufen-alternative'    => 'page-solar-leads-kaufen-alternative.php',
		'waermepumpen-leads'                => 'page-waermepumpen-leads.php',
		'server-side-tracking-b2b'          => 'page-server-side-tracking-b2b.php',
		'b2b-solar-leads'                   => 'page-b2b-solar-leads.php',
		'solar-leads-kosten-studie'         => 'page-solar-leads-kosten-studie.php',
	];

	foreach ( $intercept_routes as $slug => $template ) {
		if ( is_page( $slug ) || is_page_template( $template ) ) {
			// Server-Side Tracking steht auf system.css und braucht weder das
			// Intercept-Blatt noch den Legacy-Provider (siehe unten).
			if ( ! $is_sst_route ) {
				hu_enqueue_css( 'nexus-intercept-solar-leads-css', 'solar-leads-kaufen-alternative.css', [ 'nexus-design-system' ] );
			}
			hu_enqueue_css( 'nexus-sticky-cta-css', 'sticky-cta.css', [ $is_sst_route ? 'nexus-system-css' : 'nexus-design-system' ] );
			hu_enqueue_js( 'nexus-seo-subpage-sticky-cta-js', 'seo-subpage-sticky-cta.js', [] );
			break;
		}
	}

	// Konsolidierte Kostenroute: gleiche Leselogik, bestehender lokaler Rechner.
	if ( is_page( 'solar-leads-kosten-studie' ) || is_page_template( 'page-solar-leads-kosten-studie.php' ) ) {
		hu_enqueue_css( 'nexus-solar-costs-page-css', 'solar-leads-kaufen-alternative-page.css', [ 'nexus-intercept-solar-leads-css' ] );
		hu_enqueue_css( 'nexus-cpo-calculator-css', 'cpo-calculator.css', [ 'nexus-system-css' ] );
		hu_enqueue_js( 'nexus-cpo-calculator-js', 'cpo-calculator.js', [ 'nexus-core-js' ] );
	}

	// ── F1a-int-buy) Kauf-Intent-Redesign NUR auf /solar-leads-kaufen-alternative/ ──
	// Das alternierende Editorial-Layout bleibt als Page-Delta isoliert, damit
	// die übrigen Intercept-Routen das umfangreiche Design-CSS nicht laden.
	if ( is_page( 'solar-leads-kaufen-alternative' ) || is_page_template( 'page-solar-leads-kaufen-alternative.php' ) ) {
		hu_enqueue_css( 'nexus-solar-leads-buy-css', 'solar-leads-kaufen-alternative-page.css', [ 'nexus-intercept-solar-leads-css' ] );
	}

	// ── F1a-int-b2b) Gewerbe-PV Qualification-Gate NUR auf /b2b-solar-leads/ ──
	// Das Premium-Layout bleibt als Page-Delta isoliert. Andere Intercept-Routen
	// laden weder die alternierenden Hell-/Dunkel-Sektionen noch die B2B-Komponenten.
	if ( is_page( 'b2b-solar-leads' ) || is_page_template( 'page-b2b-solar-leads.php' ) ) {
		hu_enqueue_css( 'nexus-b2b-solar-leads-css', 'b2b-solar-leads-page.css', [ 'nexus-intercept-solar-leads-css' ] );
	}

	// ── F1a-int-pilot) Light-Body-Design-Pilot NUR auf /waermepumpen-leads/ ──
	// Lädt nach dem gemeinsamen Intercept-CSS und überschreibt scoped
	// (data-track-page). Isoliert – berührt keine andere Intercept-Seite.
	if ( is_page( 'waermepumpen-leads' ) || is_page_template( 'page-waermepumpen-leads.php' ) ) {
		hu_enqueue_css( 'nexus-waermepumpen-leads-css', 'waermepumpen-leads.css', [ 'nexus-intercept-solar-leads-css' ] );
	}

	// ── F1a-int-sst) Money-Page-Layout NUR auf /server-side-tracking-b2b/ ──
	// Die Seite rendert ein eigenes Formular auf den bestehenden Kontakt-Intake
	// (nexus/v1/contact-request, type=project, focus=tracking) und braucht dafür
	// contact.css/contact.js wie die Agentur-Seite. Das Page-Delta-Stylesheet
	// lädt zuletzt und ist über .hu-sst gescopet – keine andere Intercept-Seite
	// wird berührt.
	if ( $is_sst_route ) {
		hu_enqueue_css( 'nexus-contact-css', 'contact.css', [ 'nexus-system-css' ] );
		hu_enqueue_css( 'nexus-sst-css', 'server-side-tracking.css', [ 'nexus-system-css', 'nexus-contact-css' ] );
		hu_enqueue_js( 'nexus-contact-js', 'contact.js', [ 'nexus-core-js' ] );
		hu_enqueue_js( 'nexus-sst-js', 'server-side-tracking.js', [] );

		wp_localize_script(
			'nexus-contact-js',
			'NexusContactConfig',
			[
				'restEndpoint'    => esc_url_raw( rest_url( 'nexus/v1/contact-request' ) ),
				// Stand zuvor auf einer eigenen Support-Frist der Tracking Care.
				// Das war die Reaktionszeit im laufenden Vertrag, nicht die
				// Antwort auf eine Anfrage — und als Intake-Zusage die zweite
				// Antwortzeit der Seite. Heute gilt dieselbe Zusage.
				'successMessage'  => sprintf(
					'Danke. Ihre Anfrage ist eingegangen. Sie erhalten %s eine persönliche Rückmeldung zu Ihrem Tracking-Setup.',
					hu_response_promise( 'window' )
				),
				'errorMessage'    => 'Die Anfrage konnte gerade nicht gesendet werden. Bitte versuchen Sie es erneut.',
				'callUrl'         => esc_url_raw(
					function_exists( 'nexus_get_audit_calendar_url' )
						? nexus_get_audit_calendar_url()
						: home_url( '/kontakt/' )
				),
				'isScopedLanding' => true,
			]
		);
	}

	// ── F1b) Fallstudie (page-case-study-solar.php) ─────────────────────────
	// Das Template haengt e3-case-v2.css selbst an (Deps: system.css). Seit
	// 2026-10-23 gibt es auf der Fallstudie kein Reveal pro Abschnitt mehr;
	// case-study-motion.js traegt genau drei Bewegungen (Strecke, Balken,
	// Zaehler). Der Slug website-fuer-solar-und-waermepumpen-anbieter hat kein
	// Template im Theme und behaelt Legacy-Provider, Sticky-Leiste und Hero-Skript.
	if ( $is_case_study_route ) {
		hu_enqueue_js( 'hu-case-study-motion-js', 'case-study-motion.js', [] );
	}
	if ( is_page( 'website-fuer-solar-und-waermepumpen-anbieter' ) || $is_case_study_route ) {
		if ( ! $is_case_study_route ) {
			hu_enqueue_js( 'nexus-solar-hero-js', 'solar-hero.js', [ 'nexus-core-js' ] );
		}

		// Sticky-CTA-Bar: die Case Study hatte bis 2026-08 keinen einzigen CTA
		// oberhalb des Seitenendes. Gleiche Komponente wie auf den Intercept-Routen.
		hu_enqueue_css( 'nexus-sticky-cta-css', 'sticky-cta.css', [ $is_case_study_route ? 'nexus-system-css' : 'nexus-design-system' ] );
		hu_enqueue_js( 'nexus-seo-subpage-sticky-cta-js', 'seo-subpage-sticky-cta.js', [] );
	}

	// ── G4) Template: Glossar Hub ─────────────────────────────────
	if ( $is_glossary_hub ) {
		hu_enqueue_css( 'nexus-glossary-css', 'glossary.css', [ 'nexus-system-css' ] );
		hu_enqueue_js( 'nexus-glossary-js', 'glossary.js' );
	}

	// ── G5) Template: Glossar Detail ──────────────────────────────
	if ( is_singular( 'glossary_term' ) ) {
		hu_enqueue_css( 'nexus-glossary-css', 'glossary.css', [ 'nexus-system-css' ] );

		wp_add_inline_style(
			'blocksy-child-style',
			'
			.single-glossary_term .entry-header .entry-title,
			.single-glossary_term .ct-page-title {
				display: none !important;
			}
		'
		);
	}

	// ── H2) Template: 360° Deep-Dive ─────────────────────────────
	if ( is_page_template( 'page-360-deep-dive.php' ) || is_page( '360-deep-dive' ) ) {
		hu_enqueue_css( 'nexus-audit-results-css', 'audit-results.css', [ 'nexus-design-system' ] );
		hu_enqueue_css( 'nexus-deepdive-css', 'deep-dive.css', [ 'nexus-audit-results-css' ] );
	}

	// ── I) Template: SEO Landing (Hannover) ───────────────────────
	// page-seo.php entfernt (Cluster-Daten weg, /seo/ liefert 410). Slug-Bedingungen
	// bleiben als Absicherung, falls im Admin noch eine Seite dieser Namen existiert.
	if ( ! $is_cluster_page && ( is_page( 'seo' ) || is_page( 'wordpress-seo-hannover' ) ) ) {
		hu_enqueue_css( 'nexus-seo-css', 'seo.css', [ 'nexus-design-system' ] );
		hu_enqueue_js( 'nexus-seo-js', 'seo.js', [ 'nexus-core-js' ] );
	}

	// ── I2) Template: SEO Cornerstone Artikel (Post + Page) ────────
	if ( $is_seo_cornerstone_template ) {
		hu_enqueue_css( 'nexus-seo-cornerstone-css', 'seo-cornerstone.css', [ 'nexus-single-css' ] );
	}

	// ── J) Template: Core Web Vitals ──────────────────────────────
	// page-cwv.php entfernt. /core-web-vitals/ liefert 410, aber
	// /core-web-vitals-optimierung/ steht nicht in der 410-Liste — Bedingung bleibt.
	if ( ! $is_cluster_page && ( is_page( 'core-web-vitals' ) || is_page( 'core-web-vitals-optimierung' ) ) ) {
		hu_enqueue_css( 'nexus-cwv-css', 'cwv.css', [ 'nexus-design-system' ] );
	}

	// ── K) Template: Performance Marketing ────────────────────────
	// Seit 2026-09-22 Gutachten-Layout: performance.css ist nur noch ein
	// kleines Delta auf system.css. Die Route ist Cluster-Route (Meta und FAQ
	// kommen aus dem Register), rendert aber page-performance.php.
	if ( is_page_template( 'page-performance.php' ) || is_page( 'performance-marketing' ) || ( function_exists( 'nexus_get_current_service_cluster_route_slug' ) && 'performance-marketing' === nexus_get_current_service_cluster_route_slug() ) ) {
		hu_enqueue_css( 'nexus-performance-css', 'performance.css', [ 'nexus-system-css' ] );
	}

	// ── L) Template: Conversion Rate Optimization (CRO) ──────────
	// page-cro.php entfernt (Cluster-Daten weg, /conversion-rate-optimization/ liefert 410).
	if ( ! $is_cluster_page && is_page( 'conversion-rate-optimization' ) ) {
		hu_enqueue_css( 'nexus-cro-css', 'cro.css', [ 'nexus-design-system' ] );
	}

	// ── M) Template: GA4 & Tracking Setup ─────────────────────────
	if ( ! $is_cluster_page && $is_ga4_route ) {
		hu_enqueue_css( 'nexus-ga4-css', 'ga4.css', [ 'nexus-system-css' ] );
	}

	// ── P) Template: Ergebnisse Hub ────────────────────────────────
	if ( $is_results_hub ) {
		hu_enqueue_css( 'hu-ergebnisse-css', 'ergebnisse.css', [ 'nexus-system-css' ] );
	}
	if ( $is_webdesign || $is_references || $is_shop_page ) {
		hu_enqueue_css( 'hu-domdar-css', 'domdar.css', [ 'nexus-system-css' ] );
	}
	if ( $is_references ) {
		hu_enqueue_css( 'hu-referenzen-css', 'referenzen.css', [ 'nexus-system-css' ] );
	}
	// Nur die sechs freigegebenen Templates schalten Motion per Datenattribut ein.
	if ( is_front_page() || $is_webdesign || $is_shop_page || $is_maintenance || $is_contact_route || is_page( [ 'wordpress-agentur', 'wordpress-agentur-hannover' ] ) ) {
		// Bei einem unvollständigen Asset-Upload bleibt der Prototyp bedienbar.
		if ( $is_webdesign && ! file_exists( get_stylesheet_directory() . '/assets/js/motion.js' ) ) {
			hu_enqueue_js( 'hu-webdesign-story', 'webdesign-hannover.js' );
		} else {
			hu_enqueue_js( 'hu-motion', 'motion.js' );
		}
	}
	if ( $is_webdesign ) {
		hu_enqueue_css( 'hu-webdesign-css', 'webdesign-hannover.css', [ 'nexus-system-css' ] );
	}
	if ( $is_shop_page ) {
		hu_enqueue_css( 'hu-shop-css', 'woocommerce-hannover.css', [ 'nexus-system-css' ] );
		hu_enqueue_js( 'hu-shop-demo', 'shop-demo.js' );
	}
	if ( $is_takeover ) {
		hu_enqueue_css( 'hu-wordpress-uebernahme-css', 'wordpress-uebernahme.css', [ 'nexus-system-css' ] );
	}
	if ( $is_technical_seo ) {
		hu_enqueue_css( 'hu-technisches-seo-css', 'technisches-seo.css', [ 'nexus-system-css' ] );
	}

	// ── P2) Template: Whitelabel-Retainer ──────────────────────────
	// Die Route steht auf dem System der Startseite: startseite-strecke.css
	// und startseite-strecke.js tragen Linie, Marken, Typo-Skala, Tafel und
	// Bewegungsregeln; whitelabel.css ist nur das Delta dazu.
	if ( $is_whitelabel ) {
		hu_enqueue_css( 'nexus-startseite-strecke-css', 'startseite-strecke.css', [ 'nexus-system-css' ] );
		hu_enqueue_css( 'nexus-whitelabel-css', 'whitelabel.css', [ 'nexus-startseite-strecke-css' ] );
		hu_enqueue_js( 'nexus-startseite-strecke-js', 'startseite-strecke.js', [] );
		hu_enqueue_js( 'nexus-whitelabel-js', 'whitelabel.js', [ 'nexus-core-js' ] );
	}

}

/**
 * Disable core block styles on the fully versioned homepage.
 *
 * The homepage is rendered from PHP templates and does not need the global
 * block library in its critical rendering path.
 *
 * @return void
 */
function hu_disable_core_block_styles_on_custom_templates() {
	if ( is_admin() ) {
		return;
	}

	$post_id  = get_queried_object_id();
	$template = $post_id ? (string) get_page_template_slug( $post_id ) : '';
	$hardcoded_templates = [
		'page-solar-waermepumpen-leadgenerierung.php',
		'page-solar-leads-kaufen-alternative.php',
		'page-waermepumpen-leads.php',
		'page-server-side-tracking-b2b.php',
		'page-ga4.php',
		'page-b2b-solar-leads.php',
		'page-solar-leads-kosten-studie.php',
		'page-case-study-solar.php',
		'page-wordpress-agentur.php',
		'page-wordpress-agentur-hannover.php',
		'page-kontakt.php',
		'page-case-studies-e-commerce.php',
	];
	$hardcoded_slugs = [
		'solar-waermepumpen-leadgenerierung',
		'solar-leads-kaufen-alternative',
		'waermepumpen-leads',
		'server-side-tracking-b2b',
		'ga4-tracking-setup',
		'b2b-solar-leads',
		'solar-leads-kosten-studie',
		'case-study-solar-leadgenerierung',
		'e3-new-energy',
		'case-e3',
		'wordpress-agentur',
		'wordpress-agentur-hannover',
		'kontakt',
		'ergebnisse',
		'case-studies-e-commerce',
	];

	$is_ga4_virtual = function_exists( 'nexus_get_current_service_cluster_route_slug' )
		&& 'ga4-tracking-setup' === nexus_get_current_service_cluster_route_slug();

	if ( is_front_page() || is_home() || in_array( $template, $hardcoded_templates, true ) || is_page( $hardcoded_slugs ) || $is_ga4_virtual ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
	}
}
add_action( 'wp_enqueue_scripts', 'hu_disable_core_block_styles_on_custom_templates', 100 );

/**
 * Return the active WordPress environment name for asset versioning.
 *
 * @return string
 */
function hu_get_asset_environment_type() {
	if ( function_exists( 'wp_get_environment_type' ) ) {
		return sanitize_key( (string) wp_get_environment_type() );
	}

	return 'production';
}

/**
 * Determine whether asset versions should stay dynamic for local work.
 *
 * @return bool
 */
function hu_should_use_dynamic_asset_versions() {
	return in_array( hu_get_asset_environment_type(), [ 'local', 'development' ], true );
}

/**
 * Return the static asset version used on live-like environments.
 *
 * The deployed child theme stylesheet is the primary source of truth.
 * `HU_THEME_VERSION` remains a defensive fallback only when the stylesheet
 * does not expose a version, so a stale server constant cannot pin old assets.
 *
 * @return string
 */
function hu_get_static_asset_version() {
	static $version = null;

	if ( null !== $version ) {
		return $version;
	}

	$theme         = wp_get_theme( get_stylesheet() );
	$theme_version = $theme instanceof WP_Theme ? trim( (string) $theme->get( 'Version' ) ) : '';

	if ( '' !== $theme_version ) {
		$version = $theme_version;

		return $version;
	}

	if ( defined( 'HU_THEME_VERSION' ) ) {
		$constant_version = trim( (string) HU_THEME_VERSION );

		if ( '' !== $constant_version ) {
			$version = $constant_version;

			return $version;
		}
	}

	$version = '1.0.0';

	return $version;
}

/**
 * Resolve the correct asset version for the current environment.
 *
 * Local and development keep `filemtime()` for zero-config cache busting.
 * Live-like environments use the static theme version and avoid per-request
 * filesystem I/O.
 *
 * @param string $path Absolute asset path.
 * @return string
 */
function hu_get_asset_version( $path ) {
	static $dynamic_versions = [];

	$path = (string) $path;

	if ( '' === $path || ! file_exists( $path ) ) {
		return hu_get_static_asset_version();
	}

	if ( ! hu_should_use_dynamic_asset_versions() ) {
		return hu_get_static_asset_version();
	}

	if ( isset( $dynamic_versions[ $path ] ) ) {
		return $dynamic_versions[ $path ];
	}

	$dynamic_versions[ $path ] = (string) filemtime( $path );

	return $dynamic_versions[ $path ];
}

/**
 * Helper: Enqueue a CSS file with environment-aware cache busting.
 *
 * @param string $handle  Stylesheet handle.
 * @param string $file    Filename inside assets/css/.
 * @param array  $deps    Dependencies.
 * @return void
 */
function hu_enqueue_css( $handle, $file, $deps = [] ) {
	$path = get_stylesheet_directory() . '/assets/css/' . $file;
	if ( ! file_exists( $path ) ) {
		return;
	}
	wp_enqueue_style(
		$handle,
		get_stylesheet_directory_uri() . '/assets/css/' . $file,
		$deps,
		hu_get_asset_version( $path )
	);
}

/**
 * Helper: Enqueue a JS file with environment-aware cache busting (footer, defer).
 *
 * @param string $handle  Script handle.
 * @param string $file    Filename inside assets/js/.
 * @param array  $deps    Dependencies.
 * @return void
 */
function hu_enqueue_js( $handle, $file, $deps = [] ) {
	$path = get_stylesheet_directory() . '/assets/js/' . $file;
	if ( ! file_exists( $path ) ) {
		return;
	}
	wp_enqueue_script(
		$handle,
		get_stylesheet_directory_uri() . '/assets/js/' . $file,
		$deps,
		hu_get_asset_version( $path ),
		true
	);

	hu_mark_script_for_defer( $handle );
}

/**
 * Return theme script handles that should stay blocking/immediate.
 *
 * Keep core boot logic and the global header runtime outside the defer path.
 *
 * @return array<int, string>
 */
function hu_get_non_deferred_script_handles() {
	$handles = apply_filters(
		'hu_non_deferred_script_handles',
		[
			'nexus-core-js',
		]
	);

	$handles = array_filter(
		array_map(
			static function ( $handle ) {
				return sanitize_key( (string) $handle );
			},
			(array) $handles
		)
	);

	return array_values( array_unique( $handles ) );
}

/**
 * Return script handles that should be force-deferred for the current request.
 *
 * This is used for route-specific performance tuning where otherwise-blocking
 * scripts are safe to delay until after parsing.
 *
 * @return array<int, string>
 */
function hu_get_force_deferred_script_handles() {
	$handles = [];
	$is_sst_route = is_page( 'server-side-tracking-b2b' ) || is_page_template( 'page-server-side-tracking-b2b.php' );
	$is_whitelabel = function_exists( 'nexus_is_agency_nav_context' ) && nexus_is_agency_nav_context();

	if ( is_front_page() || $is_sst_route || $is_whitelabel ) {
		$handles = [
			'ct-scripts',
			'nexus-core-js',
		];
	}

	$handles = apply_filters( 'hu_force_deferred_script_handles', $handles );
	$handles = array_filter(
		array_map(
			static function ( $handle ) {
				return sanitize_key( (string) $handle );
			},
			(array) $handles
		)
	);

	return array_values( array_unique( $handles ) );
}

/**
 * Check whether a theme script should receive defer.
 *
 * @param string $handle Script handle.
 * @return bool
 */
function hu_should_defer_script( $handle ) {
	$handle = sanitize_key( (string) $handle );

	if ( '' === $handle ) {
		return false;
	}

	if ( in_array( $handle, hu_get_force_deferred_script_handles(), true ) ) {
		return true;
	}

	if ( 0 !== strpos( $handle, 'nexus-' ) ) {
		return false;
	}

	return ! in_array( $handle, hu_get_non_deferred_script_handles(), true );
}

/**
 * Mark a script handle for deferred loading with a WordPress strategy plus fallback.
 *
 * @param string $handle Script handle.
 * @return void
 */
function hu_mark_script_for_defer( $handle ) {
	global $hu_deferred_script_handles;

	if ( ! hu_should_defer_script( $handle ) ) {
		return;
	}

	if ( ! is_array( $hu_deferred_script_handles ) ) {
		$hu_deferred_script_handles = [];
	}

	$hu_deferred_script_handles[] = sanitize_key( (string) $handle );
	$hu_deferred_script_handles   = array_values( array_unique( $hu_deferred_script_handles ) );

	wp_script_add_data( $handle, 'strategy', 'defer' );
}

/**
 * Helper: Enqueue a JS module file with environment-aware cache busting.
 *
 * @param string $handle Script handle.
 * @param string $file   Filename inside assets/js/.
 * @param array  $deps   Dependencies.
 * @return void
 */
function hu_enqueue_module_js( $handle, $file, $deps = [] ) {
	global $hu_module_script_handles;

	hu_enqueue_js( $handle, $file, $deps );

	if ( ! is_array( $hu_module_script_handles ) ) {
		$hu_module_script_handles = [];
	}

	$hu_module_script_handles[] = $handle;
}

/**
 * Print selected script handles as ES modules.
 *
 * @param string $tag    Original script tag.
 * @param string $handle Script handle.
 * @param string $src    Script source URL.
 * @return string
 */
function hu_filter_module_script_tag( $tag, $handle, $src ) {
	global $hu_deferred_script_handles, $hu_module_script_handles;

	if ( empty( $hu_module_script_handles ) || ! in_array( $handle, $hu_module_script_handles, true ) ) {
		if ( empty( $hu_deferred_script_handles ) || ! in_array( $handle, $hu_deferred_script_handles, true ) ) {
			return $tag;
		}

		if ( false !== strpos( $tag, ' defer' ) || false !== strpos( $tag, ' async' ) ) {
			return $tag;
		}

		return preg_replace( '/<script\b/', '<script defer', $tag, 1 ) ?: $tag;
	}

	return sprintf(
		'<script type="module" src="%1$s" id="%2$s-js"></script>' . "\n",
		esc_url( $src ),
		esc_attr( $handle )
	);
}
add_filter( 'script_loader_tag', 'hu_filter_module_script_tag', 10, 3 );
