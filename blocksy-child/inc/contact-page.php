<?php
/**
 * Contact page route, lean form handling and email notifications.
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

/**
 * Whether the Ersteinschaetzung belongs to the contact options.
 *
 * Formular und Enqueue fragen ohne Argument: dann entscheidet der Schalter im
 * Kanon (HU_EXPERIMENT_ERSTEINSCHAETZUNG). Der Validator fragt mit true, damit
 * eine Einsendung aus einer noch zwischengespeicherten Seite auch nach dem
 * Abschalten ankommt.
 *
 * @param bool $include_inactive Include the entry although the switch is off.
 * @return bool
 */
function nexus_contact_offers_first_assessment( $include_inactive = false ) {
	if ( ! function_exists( 'hu_first_assessment_key' ) ) {
		return false;
	}

	return $include_inactive || hu_first_assessment_enabled();
}

/**
 * Whether a request type is the Ersteinschaetzung.
 *
 * @param string $request_type Request type key.
 * @return bool
 */
function nexus_is_first_assessment_request( $request_type ) {
	return function_exists( 'hu_first_assessment_key' ) && hu_first_assessment_key() === (string) $request_type;
}

/**
 * Return the available contact request type options.
 *
 * @param bool $include_inactive Include the Ersteinschaetzung although its switch is off.
 * @return array<string, array<string, string>>
 */
function nexus_get_contact_request_type_options( $include_inactive = false ) {
	$options = [
		'audit' => [
			'label'       => 'Marktcheck',
			'description' => 'Der saubere Ersteinstieg, wenn zuerst Klarheit und Priorisierung gebraucht werden.',
		],
		'analysis' => [
			'label'       => 'Website-Analyse',
			'description' => 'Für B2B-Websites, bei denen vor Relaunch, SEO oder Optimierung zuerst die Priorität geklärt werden soll.',
		],
		'project' => [
			'label'       => 'Projektanfrage',
			'description' => 'Für B2B-Projekte rund um WordPress, technisches SEO, Tracking und Conversion.',
		],
		'implementation' => [
			'label'       => 'Umsetzung / Optimierung',
			'description' => 'Für konkrete Korrekturen, Optimierungen oder einen klar umrissenen Umsetzungsbedarf.',
		],
		'ongoing' => [
			'label'       => 'Laufende Weiterentwicklung',
			'description' => 'Für planbare Growth-Kapazität und kontrollierte Weiterentwicklung ohne Abhängigkeit.',
		],
		'general' => [
			'label'       => 'Allgemeine Anfrage',
			'description' => 'Fragen, Kooperationen oder kurze Abstimmungen ohne Projektrahmen.',
		],
		'client'  => [
			'label'       => 'Bestehender Kunde',
			'description' => 'Laufende Themen, Priorisierung oder nächste Schritte im aktuellen Setup.',
		],
	];

	if ( nexus_contact_offers_first_assessment( $include_inactive ) ) {
		$options[ hu_first_assessment_key() ] = [
			'label'       => hu_first_assessment_text( 'label' ),
			'description' => hu_first_assessment_text( 'cta_note' ),
		];
	}

	return $options;
}

/**
 * Return the selectable contact request type labels.
 *
 * @param bool $include_inactive Include the Ersteinschaetzung although its switch is off.
 * @return array<string, string>
 */
function nexus_get_contact_request_type_labels( $include_inactive = false ) {
	$labels = [];

	foreach ( nexus_get_contact_request_type_options( $include_inactive ) as $type_key => $definition ) {
		$labels[ $type_key ] = isset( $definition['label'] ) ? (string) $definition['label'] : (string) $type_key;
	}

	return $labels;
}

/**
 * Return the available contact focus options.
 *
 * @param bool $include_inactive Include the Ersteinschaetzung although its switch is off.
 * @return array<string, array<string, mixed>>
 */
function nexus_get_contact_focus_options( $include_inactive = false ) {
	// Alle Schluessel bleiben gueltig (alte Links, zwischengespeicherte
	// Formulare). Die Labels der Gruppen-Schluessel aus
	// nexus_get_contact_project_focus_groups() sind die sichtbaren Vorhaben;
	// Mail, CRM und Aktivitaet tragen denselben Text.
	$options = [
		'audit_scope'      => [
			'label' => 'Marktcheck / Erstdiagnose',
			'types' => [ 'audit' ],
		],
		'followup_scope'   => [
			'label' => 'Website-Analyse / Priorisierung',
			'types' => [ 'analysis', 'project' ],
		],
		'implementation_scope' => [
			'label' => 'Bestehende Website übernehmen, warten, weiterentwickeln',
			'types' => [ 'implementation', 'project' ],
		],
		'takeover' => [
			'label' => 'WordPress-Übernahme-Check',
			'types' => [ 'project' ],
		],
		'wartung' => [
			'label' => 'WordPress-Wartung mit Anfrage-Test',
			'types' => [ 'project' ],
		],
		// Angebotsgebunden: nur ueber /meta-ads-solar-betreuung/ erreichbar,
		// nicht in der Vorhaben-Liste (nexus_get_contact_offer_focus_keys()).
		'meta_ads_betreuung' => [
			'label' => 'Meta-Ads-Betreuung für PV-Betriebe',
			'types' => [ 'project' ],
		],
		// Eigenes Vorhaben fuer Google Ads und Meta (/performance-marketing/).
		// Nicht 'performance': Dieser Schluessel steht seit jeher fuer Ladezeit.
		'kampagnen' => [
			'label' => 'Google Ads oder Meta betreuen lassen',
			'types' => [ 'project' ],
		],
		'ongoing_scope'    => [
			'label' => 'Laufende Weiterentwicklung',
			'types' => [ 'ongoing', 'client' ],
		],
		'website_strategy' => [
			'label' => 'Positionierung / Seitenbotschaft',
			'types' => [ 'audit', 'analysis', 'project', 'implementation', 'ongoing', 'client' ],
		],
		'seo'              => [
			'label' => 'Technisches SEO',
			'types' => [ 'audit', 'analysis', 'project', 'implementation', 'ongoing', 'client' ],
		],
		'performance'      => [
			'label' => 'Performance / Ladezeit',
			'types' => [ 'audit', 'analysis', 'project', 'implementation', 'ongoing', 'client' ],
		],
		'tracking'         => [
			'label' => 'Tracking und Messung',
			'types' => [ 'audit', 'analysis', 'project', 'implementation', 'ongoing', 'client' ],
		],
		'conversion'       => [
			'label' => 'Anfrageweg / Conversion-Optimierung',
			'types' => [ 'audit', 'analysis', 'project', 'implementation', 'ongoing', 'client' ],
		],
		'landingpage' => [
			'label' => 'WordPress-Landingpage für ein Angebot',
			'types' => [ 'project' ],
		],
		'website' => [
			'label' => 'Website oder Relaunch',
			'types' => [ 'project' ],
		],
		// Shop-Links (/woocommerce-agentur-hannover/, Startseite) waehlen das
		// Vorhaben Website vor und senden diesen Schluessel weiter, damit Mail
		// und CRM den Shop-Kontext tragen.
		'woocommerce' => [
			'label' => 'WooCommerce-Shop',
			'types' => [ 'project' ],
		],
		'landingpage_anfragestrecke' => [
			'label' => 'Landingpage oder Anfragestrecke',
			'types' => [ 'project' ],
		],
		'analyse_sonstiges' => [
			'label' => 'Analyse oder etwas anderes',
			'types' => [ 'project' ],
		],
		'anfragestrecke' => [
			'label' => 'Anfragestrecke · Landingpage, Formular, Tracking, CRM',
			'types' => [ 'project' ],
		],
		'energy' => [
			'label' => 'Anfragesystem Solar und Wärmepumpe',
			'types' => [ 'project' ],
		],
		'sofortkontakt' => [
			'label' => 'Sofortkontakt für vorhandene Anfragen',
			'types' => [ 'project' ],
		],
		'relaunch'         => [
			'label' => 'Relaunch oder neue Website',
			'types' => [ 'analysis', 'project', 'implementation' ],
		],
		'support'          => [
			'label' => 'Support / Weiterentwicklung',
			'types' => [ 'implementation', 'ongoing', 'client' ],
		],
		'existing_client'  => [
			'label' => 'Laufendes Projekt / Kundenanliegen',
			'types' => [ 'client' ],
		],
		'question'         => [
			'label' => 'Allgemeine Frage',
			'types' => [ 'general' ],
		],
		'cooperation'      => [
			'label' => 'Kooperation / Netzwerk / Sonstiges',
			'types' => [ 'general' ],
		],
	];

	// Thema und Typ tragen dieselbe Kennung: ?focus=ersteinschaetzung waehlt
	// damit beides vor, und die Typ/Thema-Pruefung bleibt unveraendert.
	if ( nexus_contact_offers_first_assessment( $include_inactive ) ) {
		$options[ hu_first_assessment_key() ] = [
			'label' => hu_first_assessment_text( 'label' ),
			'types' => [ hu_first_assessment_key() ],
		];
	}

	return $options;
}

/**
 * Die sieben sichtbaren Vorhaben der Projektanfrage (seit 19.11.2026,
 * Kampagnen seit 24.12.2026).
 *
 * Schluessel ist der Fokus, den die Option sendet, wenn sie in der Liste
 * gewaehlt wird; sein Label in nexus_get_contact_focus_options() ist der
 * sichtbare Text. `members` sind alle frueheren Fokus-Schluessel, die diese
 * Option vorauswaehlen (?focus=…). Jeder Schluessel aus
 * nexus_get_contact_focus_options() steht in genau einer Gruppe, die
 * Ersteinschaetzung ausgenommen (eigener Typ, eigenes Formular).
 *
 * @return array<string, string[]> Gruppen-Schluessel => Mitglieder.
 */
function nexus_get_contact_project_focus_groups() {
	return [
		'website'                    => [ 'website', 'relaunch', 'woocommerce' ],
		'landingpage_anfragestrecke' => [ 'landingpage_anfragestrecke', 'landingpage', 'anfragestrecke' ],
		'tracking'                   => [ 'tracking' ],
		'kampagnen'                  => [ 'kampagnen' ],
		'implementation_scope'       => [ 'implementation_scope', 'takeover', 'wartung', 'ongoing_scope', 'support', 'existing_client' ],
		'energy'                     => [ 'energy', 'sofortkontakt' ],
		'analyse_sonstiges'          => [ 'analyse_sonstiges', 'followup_scope', 'conversion', 'seo', 'performance', 'website_strategy', 'audit_scope', 'question', 'cooperation' ],
	];
}

/**
 * Angebotsgebundene Vorhaben der Projektanfrage.
 *
 * Diese Schluessel stehen in keiner der Gruppen und erscheinen nicht in
 * der Vorhaben-Liste. Nur ein Link mit ?focus=<schluessel> waehlt sie vor; das
 * Formular zeigt das Vorhaben dann sichtbar an und sendet genau diesen
 * Schluessel, damit Mail, CRM und Aktivitaet den Angebotskontext tragen.
 *
 * @return string[]
 */
function nexus_get_contact_offer_focus_keys() {
	return [ 'meta_ads_betreuung' ];
}

/**
 * Gruppe eines Fokus-Schluessels in der Projektanfrage.
 *
 * @param string $focus Fokus-Schluessel, auch ein frueherer.
 * @return string Gruppen-Schluessel oder '' fuer unbekannt.
 */
function nexus_get_contact_project_focus_group( $focus ) {
	foreach ( nexus_get_contact_project_focus_groups() as $group => $members ) {
		if ( in_array( (string) $focus, $members, true ) ) {
			return $group;
		}
	}

	return '';
}

/**
 * Return the selectable contact focus labels.
 *
 * @param bool $include_inactive Include the Ersteinschaetzung although its switch is off.
 * @return array<string, string>
 */
function nexus_get_contact_focus_labels( $include_inactive = false ) {
	$labels = [];

	foreach ( nexus_get_contact_focus_options( $include_inactive ) as $focus_key => $definition ) {
		$labels[ $focus_key ] = isset( $definition['label'] ) ? (string) $definition['label'] : (string) $focus_key;
	}

	return $labels;
}

/**
 * Product briefing copy shared by the rendered intake and its topic switch.
 * The keys remain the existing request_type=project focus values.
 *
 * @return array<string, array<string, string>>
 */
function nexus_get_contact_project_focus_copy() {
	return [
		'seo' => [
			'messageLabel'       => 'Website, betroffene Seiten und beobachtetes Problem',
			'messageHelp'        => 'Welche URLs oder Seitentypen sind betroffen? Was fällt auf, und was wurde zuletzt geändert? Umfang und Preis werden vor dem Start vereinbart. Bitte keine Zugangsdaten eintragen.',
			'messagePlaceholder' => 'Website: … · Betroffene Seiten: … · Problem oder letzte Änderung: …',
			'submitLabel'        => 'SEO-Projekt anfragen',
		],
		'takeover' => [
			'messageLabel'       => 'Website und Anlass der Übernahme',
			'messageHelp'        => sprintf( 'Welche Website soll übernommen werden, und was bleibt liegen? Der Check kostet %s netto und beginnt erst nach Beauftragung. Bitte keine Passwörter eintragen.', hu_freelancer_takeover_check_price() ),
			'messagePlaceholder' => 'Website: … · Bisherige Betreuung: … · Als Nächstes soll …',
			'submitLabel'        => 'Übernahme-Check anfragen',
		],
		'wartung' => [
			'messageLabel'       => 'Website-Adresse und Ihr Anliegen',
			'messageHelp'        => sprintf( 'Ein kurzer Satz reicht. Läuft darauf ein WooCommerce-Shop, erwähnen Sie ihn bitte. Der Übernahme-Check für %s netto beginnt nach Beauftragung und wird bei Buchung der Wartung angerechnet. Bitte keine Zugangsdaten eintragen.', hu_freelancer_takeover_check_price() ),
			'messagePlaceholder' => 'https://ihre-firma.de – Wir möchten Updates und Kontaktformular regelmäßig prüfen lassen.',
			'submitLabel'        => 'Wartung anfragen',
		],
		'website' => [
			'messageLabel'       => 'Ihr Angebot und gewünschter Starttermin',
			'messageHelp'        => 'Welche Leistungen zeigen Sie, und bis wann soll die Website stehen?',
			'messagePlaceholder' => 'Wir bieten … an. Die Website soll … live gehen.',
			'submitLabel'        => 'Website-Projekt anfragen',
		],
		'landingpage' => [
			'messageLabel'       => 'Angebot, Besucherquelle und Termin',
			'messageHelp'        => 'Was bieten Sie an, woher kommen die Besucher und wann soll die Seite live gehen?',
			'messagePlaceholder' => 'Angebot: … · Besucherquelle: … · Gewünschter Termin: …',
			'submitLabel'        => 'Landingpage anfragen',
		],
		'anfragestrecke' => [
			'messageLabel'       => 'Angebot, Anfragequellen und CRM',
			'messageHelp'        => sprintf( 'Für welches Angebot sollen Anfragen kommen, woher kommen sie heute, und welches CRM nutzen Sie? Die Anfragestrecke kostet %1$s netto, mit CRM-Anbindung %2$s netto. Bitte keine Zugangsdaten eintragen.', hu_anfragestrecke_price(), hu_anfragestrecke_price( true ) ),
			'messagePlaceholder' => 'Angebot: … · Anfragen kommen heute über … · Unser CRM: …',
			'submitLabel'        => 'Anfragestrecke anfragen',
		],
		'energy' => [
			'messageLabel'       => 'Zielgebiet, Anfragequellen und Start',
			'messageHelp'        => 'In welcher Region möchten Sie Anfragen gewinnen, woher kommen sie heute und wann möchten Sie starten?',
			'messagePlaceholder' => 'Zielgebiet: … · Bisherige Anfragequellen: … · Gewünschter Start: …',
			'submitLabel'        => 'Anfragesystem anfragen',
		],
		'sofortkontakt' => [
			'messageLabel'       => 'Anfragequellen, CRM und Rückruf',
			'messageHelp'        => 'Wo gehen Ihre Anfragen ein, welches CRM nutzen Sie und wer übernimmt den Rückruf?',
			'messagePlaceholder' => 'Anfragen kommen über … · Unser CRM: … · Den Rückruf übernimmt …',
			'submitLabel'        => 'Sofortkontakt anfragen',
		],
		'meta_ads_betreuung' => [
			'messageLabel'       => 'Laufende Kampagnen, Einsatzgebiet und Weg der Anfragen',
			'messageHelp'        => 'Welche Kampagnen laufen auf Facebook und Instagram, wer betreut sie heute, wo montieren Sie und wo landen die Anfragen? Stichworte reichen. Bitte keine Zugangsdaten eintragen.',
			'messagePlaceholder' => 'Kampagnen: … · Betreut bisher: … · Einsatzgebiet: … · Anfragen landen in …',
			'submitLabel'        => 'Betreuung besprechen',
		],
		'kampagnen' => [
			'messageLabel'       => 'Angebot, laufende Werbung und Ziel',
			'messageHelp'        => 'Was bieten Sie an, wo werben Sie heute, und was kostet Sie eine Anfrage? Wenn Sie es nicht wissen, schreiben Sie das einfach. Bitte keine Zugangsdaten eintragen.',
			'messagePlaceholder' => 'Angebot: … · Werbung läuft bei … · Eine Anfrage kostet etwa …',
			'submitLabel'        => 'Betreuung anfragen',
		],
		'woocommerce' => [
			'messageLabel'       => 'Shop, Sortiment und Ziel',
			'messageHelp'        => 'Neuer Shop oder bestehender? Wie viele Produkte etwa, und was soll der Shop besser können? Stichworte reichen. Bitte keine Zugangsdaten eintragen.',
			'messagePlaceholder' => 'Shop: neu / bestehend unter … · Etwa … Produkte · Ziel: …',
			'submitLabel'        => 'Shop-Projekt anfragen',
		],
		'tracking' => [
			'messageLabel'       => 'Website, Messziel und aktuelles Setup',
			'messageHelp'        => 'Welche Website und welche Anfragen oder Buchungen sollen gemessen werden? Was läuft bereits, etwa GA4 oder Google Ads?',
			'messagePlaceholder' => 'Website: … · Wir möchten … messen. · Bisher läuft …',
			'submitLabel'        => 'Tracking anfragen',
		],
	];
}

/**
 * Frage und Antwort gehen als lesbarer Teil der bestehenden Nachricht ein.
 * Mit Konfigurator ist die Projektart bereits bekannt.
 */
function hu_contact_guided_questions( $configured_website ) {
	$questions = [
		'website' => [
			'Was steht bei Ihrer Website an?',
			[ 'Eine neue Website', 'Ein Relaunch', 'Eine einzelne Angebotsseite', 'Ich brauche eine Einschätzung' ],
		],
		'landingpage_anfragestrecke' => [
			'Wo brauchen Sie Unterstützung?',
			[ 'Landingpage für ein Angebot', 'Mehr passende Anfragen', 'Formular verbessern', 'Anfragen ins CRM übertragen' ],
		],
		'tracking' => [
			'Was soll bei der Messung besser werden?',
			[ 'Tracking neu einrichten', 'Abweichende Zahlen klären', 'Doppelte Anfragen erkennen', 'Abschlüsse im CRM zuordnen' ],
		],
		'implementation_scope' => [
			'Was braucht Ihre bestehende Website?',
			[ 'Betreuung übernehmen', 'Regelmäßig warten', 'Fehler beheben', 'Neue Funktionen entwickeln' ],
		],
		'energy' => [
			'Für welche Anlagen suchen Sie Kunden?',
			[ 'Photovoltaik', 'Wärmepumpen', 'Stromspeicher', 'Mehrere Produkte' ],
		],
		'seo' => [
			'Was fällt Ihnen an Ihrer Website auf?',
			[ 'Seiten fehlen bei Google', 'Website lädt zu langsam', 'Weniger Besucher', 'Relaunch vorbereiten' ],
		],
		'conversion' => [
			'Wo hakt es bei Ihren Anfragen?',
			[ 'Zu wenige Anfragen', 'Unpassende Anfragen', 'Abbrüche im Formular', 'Ursache noch unklar' ],
		],
		'landingpage' => [
			'Woher kommen Ihre Besucher?',
			[ 'Google Ads', 'Facebook oder Instagram', 'Organische Suche', 'Mehrere Quellen' ],
		],
		'anfragestrecke' => [
			'Was möchten Sie zuerst verbessern?',
			[ 'Mehr Anfragen gewinnen', 'Passendere Anfragen erhalten', 'Herkunft messen', 'Übergabe an den Vertrieb' ],
		],
		'takeover' => [
			'Warum möchten Sie die Betreuung wechseln?',
			[ 'Bisherige Betreuung endet', 'Technische Probleme', 'Änderungen bleiben liegen', 'Ich möchte den Stand prüfen lassen' ],
		],
		'wartung' => [
			'Welche Website soll ich betreuen?',
			[ 'Unternehmenswebsite', 'WooCommerce-Shop', 'Mehrere Websites', 'Andere WordPress-Website' ],
		],
		'sofortkontakt' => [
			'Wo gehen Ihre Anfragen bisher ein?',
			[ 'Im E-Mail-Postfach', 'Im CRM', 'Bei einem Portal', 'An mehreren Stellen' ],
		],
		'meta_ads_betreuung' => [
			'Worum geht es bei Ihren Kampagnen?',
			[ 'Anfragen sind zu teuer', 'Zu wenige Termine', 'Abschlüsse sind unklar', 'Ich möchte die Betreuung abgeben' ],
		],
		'kampagnen' => [
			'Was soll Ihre Werbung besser machen?',
			[ 'Mehr passende Anfragen', 'Anfragen sind zu teuer', 'Ergebnis ist unklar', 'Ich möchte neu starten' ],
		],
		'performance' => [
			'Wann ist Ihre Website zu langsam?',
			[ 'Beim ersten Aufruf', 'Auf dem Smartphone', 'Beim Ausfüllen des Formulars', 'Im Shop' ],
		],
	];
	if ( $configured_website ) {
		$questions['website'] = [
			'Was soll Ihre neue Website leisten?',
			[ 'Anfragen gewinnen', 'Leistungen vorstellen', 'Bei Google gefunden werden', 'Buchungen ermöglichen' ],
		];
	}
	return $questions;
}

/**
 * Return the available budget options for implementation and ongoing requests.
 *
 * @return array<string, string>
 */
function nexus_get_contact_budget_options() {
	return [
		'under_2000' => 'unter 2.000 EUR',
		'2000_5000'  => '2.000 - 5.000 EUR',
		'5000_10000' => '5.000 - 10.000 EUR',
		'10000_plus' => '10.000 EUR+',
	];
}

/**
 * Return the selectable advertising platforms for tracking intake forms.
 *
 * Rendered as single checkboxes named `ad_platform_<key>`, not as a group.
 * The shared form JS flattens FormData into a JSON object, so repeated field
 * names would overwrite each other — distinct names keep every selection.
 *
 * @return array<string, string>
 */
function nexus_get_contact_ad_platform_options() {
	return [
		'google_ads' => 'Google Ads',
		'meta'       => 'Meta (Facebook/Instagram)',
		'microsoft'  => 'Microsoft Ads',
		'linkedin'   => 'LinkedIn Ads',
		'tiktok'     => 'TikTok Ads',
		'other'      => 'Andere',
	];
}

/**
 * Return the available monthly advertising budget ranges for tracking intakes.
 *
 * Separate from nexus_get_contact_budget_options(): that one asks for the
 * project budget, this one for recurring media spend.
 *
 * @return array<string, string>
 */
function nexus_get_contact_ad_budget_options() {
	return [
		'under_1000' => 'unter 1.000 € pro Monat',
		'1000_5000'  => '1.000 – 5.000 € pro Monat',
		'5000_15000' => '5.000 – 15.000 € pro Monat',
		'15000_plus' => 'über 15.000 € pro Monat',
		'unsure'     => 'Noch offen',
	];
}

/**
 * Return the available timing options for follow-up, implementation and client requests.
 *
 * @return array<string, string>
 */
function nexus_get_contact_timeline_options() {
	return [
		'this_week'         => 'Heute / diese Woche',
		'two_to_four_weeks' => 'In 2-4 Wochen',
		'this_quarter'      => 'In diesem Quartal',
		'flexible'          => 'Noch offen',
	];
}

/**
 * Resolve the internal recipient for contact requests.
 *
 * @return string
 */
function nexus_get_contact_notification_email() {
	// Seit 2026-10-26 die öffentliche Kontaktadresse aus dem Kanon statt der
	// WordPress-Admin-Adresse (privates Gmail). Grund: Die interne Mail landete
	// nicht in kontakt@, wo der Anfrage-Monitor prüft, und die Bestätigungsmail
	// trug das private Gmail als Antwortadresse. Der Filter bleibt der Weg für
	// eine abweichende Zieladresse.
	if ( function_exists( 'hu_get_contact_email' ) && is_email( hu_get_contact_email() ) ) {
		$default = hu_get_contact_email();
	} else {
		$default = function_exists( 'nexus_get_audit_notification_email' )
			? nexus_get_audit_notification_email()
			: (string) get_option( 'admin_email' );
	}

	return (string) apply_filters( 'nexus_contact_notification_email', $default );
}

/**
 * Resolve a label for response and email copy based on request type.
 *
 * @param string $request_type Current request type.
 * @return string
 */
function nexus_get_contact_request_response_label( $request_type ) {
	$labels = [
		'audit'          => 'Marktcheck',
		'analysis'       => 'Website-Analyse',
		'project'        => 'Projektanfrage',
		'implementation' => 'Umsetzungsanfrage',
		'ongoing'        => 'Weiterentwicklungsanfrage',
		'general'        => 'Anfrage',
		'client'         => 'Kundenanliegen',
	];

	return isset( $labels[ $request_type ] ) ? $labels[ $request_type ] : 'Anfrage';
}

/**
 * Return Brevo/mail tags for a contact request type.
 *
 * @param string $request_type Current request type.
 * @return array<int, string>
 */
function nexus_get_contact_request_mail_tags( $request_type ) {
	$map = [
		'audit'          => [ 'contact_request', 'growth_audit_request' ],
		'analysis'       => [ 'contact_request', 'website_analysis_request' ],
		'project'        => [ 'contact_request', 'project_request' ],
		'implementation' => [ 'contact_request', 'implementation_request' ],
		'ongoing'        => [ 'contact_request', 'ongoing_development_request' ],
		'general'        => [ 'contact_request', 'general_inquiry' ],
		'client'         => [ 'contact_request', 'client_request' ],
	];

	return $map[ $request_type ] ?? [ 'contact_request' ];
}

/**
 * Prefix a contact mail subject for requests that are counted by subject.
 *
 * Die Ersteinschaetzung wird ausschliesslich ueber den Betreff gezaehlt
 * (Praefix aus dem Kanon). Alle anderen Anliegen behalten ihren Betreff.
 *
 * @param string $subject      Mail subject.
 * @param string $request_type Current request type.
 * @return string
 */
function nexus_prefix_contact_mail_subject( $subject, $request_type ) {
	if ( nexus_is_first_assessment_request( $request_type ) ) {
		return hu_first_assessment_text( 'subject_prefix' ) . ' ' . $subject;
	}

	return $subject;
}

/**
 * Return the third step copy for the confirmation mail.
 *
 * @param string $request_type Current request type.
 * @return string
 */
function nexus_get_contact_confirmation_step_three( $request_type ) {
	if ( nexus_is_first_assessment_request( $request_type ) ) {
		return hu_first_assessment_text( 'promise' );
	}

	if ( 'client' === $request_type ) {
		return 'Wenn es schneller geht, ziehen wir das Thema direkt in die laufende Priorisierung.';
	}

	if ( 'general' === $request_type ) {
		return 'Wenn ein Termin sinnvoller ist als E-Mail-Pingpong, schlage ich direkt den passenden nächsten Schritt vor.';
	}

	if ( 'audit' === $request_type ) {
		return 'Sie erhalten die Bestätigung und die diagnostische Rückmeldung per E-Mail.';
	}

	if ( 'analysis' === $request_type ) {
		return 'Wenn der Fit klar ist, verdichten wir die Website-Hebel und den sinnvollsten nächsten Schritt sauber.';
	}

	if ( 'project' === $request_type ) {
		return 'Wenn der Fit klar ist, folgt daraus eine saubere Entscheidung: Korrektur, Umsetzung, Weiterentwicklung oder bewusst kein gemeinsamer nächster Schritt.';
	}

	if ( 'ongoing' === $request_type ) {
		return 'Wenn die Zusammenarbeit passt, entsteht daraus planbare Weiterentwicklung statt loses Ticket-Pingpong.';
	}

	return 'Wenn der Fit klar ist, folgt daraus ein sauber umrissener Umsetzungs- oder Optimierungsschritt.';
}

/**
 * Validate and normalize an optional URL field.
 *
 * @param string $value         Raw user value.
 * @param string $error_code    Error code.
 * @param string $error_message Error message.
 * @return string|WP_Error
 */
function nexus_validate_contact_optional_url( $value, $error_code, $error_message ) {
	$value = trim( (string) $value );

	if ( '' === $value ) {
		return '';
	}

	if ( ! preg_match( '#^https?://#i', $value ) ) {
		$value = 'https://' . ltrim( $value, '/' );
	}

	$normalized = esc_url_raw( $value );

	if ( '' === $normalized || ! wp_http_validate_url( $normalized ) ) {
		return new WP_Error( $error_code, $error_message );
	}

	return $normalized;
}

/**
 * Register the public REST route for the lean contact form.
 *
 * @return void
 */
function nexus_register_contact_rest_routes() {
	register_rest_route(
		'nexus/v1',
		'/contact-request',
		[
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'nexus_handle_contact_request_submission',
			'permission_callback' => '__return_true',
		]
	);
}
add_action( 'rest_api_init', 'nexus_register_contact_rest_routes' );

/**
 * Handle public contact form submissions.
 *
 * @param WP_REST_Request $request REST request.
 * @return WP_REST_Response
 */
function nexus_handle_contact_request_submission( WP_REST_Request $request ) {
	$payload = $request->get_json_params();
	if ( ! is_array( $payload ) || empty( $payload ) ) {
		$payload = $request->get_body_params();
	}

	// Testanfrage des Anfrage-Monitors (inc/anfrage-monitor.php): gleicher Weg,
	// aber ohne Spam-Guard und Rate-Limit, damit der taegliche Lauf nie
	// selbst ausgesperrt wird. Der Honeypot bleibt aktiv.
	$monitor_run = function_exists( 'hu_monitor_request_run_id' ) ? hu_monitor_request_run_id( $payload ) : '';

	$honeypot = isset( $payload['company_website'] ) ? trim( (string) $payload['company_website'] ) : '';
	if ( '' !== $honeypot || ( '' === $monitor_run && function_exists( 'nexus_intake_is_spam' ) && nexus_intake_is_spam( $payload, 'contact' ) ) ) {
		return new WP_REST_Response(
			[
				'ok'      => true,
				'message' => 'Nachricht eingegangen.',
			],
			200
		);
	}

	$rate_limit_error = '' === $monitor_run ? nexus_validate_contact_request_rate_limit() : true;
	if ( is_wp_error( $rate_limit_error ) ) {
		return new WP_REST_Response(
			[
				'ok'    => false,
				'error' => $rate_limit_error->get_error_message(),
			],
			429
		);
	}

	$validated = nexus_validate_contact_request_payload( $payload );
	if ( is_wp_error( $validated ) ) {
		return new WP_REST_Response(
			[
				'ok'         => false,
				'error'      => $validated->get_error_message(),
				'error_code' => $validated->get_error_code(),
			],
			400
		);
	}

	if ( '' !== $monitor_run ) {
		$validated['monitor_run_id'] = $monitor_run;
		hu_monitor_current_run( $monitor_run );
	}

	$contact_id = function_exists( 'nexus_sync_contact_request_to_crm' )
		? nexus_sync_contact_request_to_crm( $validated )
		: 0;
	$contact_id = is_wp_error( $contact_id ) ? 0 : (int) $contact_id;

	if ( $contact_id > 0 && function_exists( 'nexus_record_inbound_inquiry_activity' ) ) {
		nexus_record_inbound_inquiry_activity(
			$contact_id,
			$validated['request_type_label'] . ' · ' . $validated['focus_label'],
			nexus_get_contact_request_activity_summary( $validated ),
			'contact_request'
		);
	}

	// Die Anfrage gilt als angekommen, sobald CRM oder interne Mail sie haben.
	// Scheitert beides, bekommt die Person einen Fehler statt eines falschen Danke.
	$notified = nexus_send_contact_request_admin_notification( $validated, $contact_id );

	if ( 0 === $contact_id && ! $notified ) {
		error_log( '[Nexus Lead] Kontaktanfrage weder im CRM gespeichert noch zugestellt.' );

		return new WP_REST_Response(
			[
				'ok'    => false,
				'error' => 'Die Anfrage konnte gerade nicht übermittelt werden. Bitte versuchen Sie es erneut oder schreiben Sie direkt per E-Mail.',
			],
			500
		);
	}

	if ( 0 === $contact_id ) {
		error_log( '[Nexus Lead] Kontaktanfrage nicht im CRM gespeichert; interne Mail zugestellt.' );
	}

	if ( ! $notified && function_exists( 'nexus_record_lead_notification_failure' ) ) {
		nexus_record_lead_notification_failure( $contact_id, 'contact_request' );
	}

	$event_recorded = function_exists( 'hu_record_inquiry_event' )
		? hu_record_inquiry_event( hu_inquiry_event_form_for_contact( $validated, $payload ), $payload )
		: false;

	$confirmation_sent = nexus_send_contact_request_confirmation( $validated );
	if ( ! $confirmation_sent && function_exists( 'nexus_record_lead_notification_failure' ) ) {
		nexus_record_lead_notification_failure( $contact_id, 'contact_request', 'confirmation' );
	}

	$monitor = null;
	if ( '' !== $monitor_run ) {
		$monitor = [
			'runId'            => $monitor_run,
			'contactStored'    => $contact_id > 0,
			'notified'         => (bool) $notified,
			'eventRecorded'    => (bool) $event_recorded,
			'confirmationSent' => (bool) $confirmation_sent,
		];
		hu_monitor_record_intake( $monitor_run, $monitor );
		hu_monitor_current_run( '' );
	}

	return new WP_REST_Response(
		array_filter( [
			'monitor' => $monitor,
			'ok'      => true,
			'contactId' => $contact_id,
			'confirmationSent' => $confirmation_sent,
			'message' => sprintf(
				$confirmation_sent
					? 'Danke. Ihre %1$s ist eingegangen. Sie erhalten %2$s eine händisch geprüfte Rückmeldung.'
					: 'Danke. Ihre %1$s ist eingegangen. Die Bestätigungs-E-Mail konnte gerade nicht gesendet werden. Ich melde mich %2$s persönlich zurück.',
				nexus_get_contact_request_response_label( $validated['request_type'] ),
				hu_response_promise( 'window' )
			),
		], static function ( $value ) {
			return null !== $value;
		} ),
		201
	);
}

/** Normalize energy products and calculate exclusively from canonical prices. */
function nexus_get_energy_request_scope( $payload ) {
	if ( 'energy' !== ( $payload['focus'] ?? '' ) || 'project' !== ( $payload['request_type'] ?? '' ) || ! isset( $payload['products'] ) ) {
		return [];
	}
	if ( ! is_string( $payload['products'] ) || strlen( $payload['products'] ) > 100 ) {
		return new WP_Error( 'invalid_energy_scope', 'Bitte gültige Produkte für das Anfragesystem wählen.' );
	}
	$labels = [ 'photovoltaik' => 'Photovoltaik', 'waermepumpe' => 'Wärmepumpe', 'speicher' => 'Speicher' ];
	$products = array_unique( explode( ',', $payload['products'] ) );
	if ( empty( $products ) || array_diff( $products, array_keys( $labels ) ) ) {
		return new WP_Error( 'invalid_energy_scope', 'Bitte gültige Produkte für das Anfragesystem wählen.' );
	}
	// Stable canonical ordering also removes duplicate price contributions.
	$products = array_keys( array_intersect_key( $labels, array_flip( $products ) ) );
	$pricing = hu_pricing_canon();
	return [
		'products' => implode( ',', $products ),
		'energy_products_label' => implode( ' + ', array_intersect_key( $labels, array_flip( $products ) ) ),
		'energy_price' => (int) $pricing['foundation_price_standard'] + ( count( $products ) - 1 ) * (int) $pricing['foundation_extra_product_price'],
	];
}

/** Human-readable normalized energy scope, shared by the form, CRM and mails. */
function nexus_get_energy_scope_summary( $payload ) {
	if ( empty( $payload['energy_products_label'] ) || ! isset( $payload['energy_price'] ) ) {
		return '';
	}
	$pricing = hu_pricing_canon();
	return sprintf( 'Anfragesystem: %s · %s netto einmalig · zzgl. rund %s/Mon. Hosting, Werbebudget und ggf. separat vereinbarter Betreuung. Anfrage, keine Beauftragung.', $payload['energy_products_label'], hu_format_eur( $payload['energy_price'] ), hu_format_eur( $pricing['foundation_hosting_monthly'] ) );
}

/** Validate the product configuration independently of URL or browser prices. */
function nexus_get_website_request_scope( $payload ) {
	if ( 'website' !== ( $payload['focus'] ?? '' ) || 'project' !== ( $payload['request_type'] ?? '' ) || ! isset( $payload['seiten'] ) ) {
		return [];
	}

	$pages = $payload['seiten'];
	$kind = $payload['art'] ?? 'neubau';
	$options = [];
	foreach ( [ 'tracking', 'texte', 'screendesign', 'crm', 'dashboard' ] as $key ) {
		$value = $payload[ $key ] ?? '0';
		if ( ! in_array( $value, [ '0', '1', 0, 1, false, true ], true ) ) {
			return new WP_Error( 'invalid_website_scope', 'Bitte gültige Website-Optionen wählen.' );
		}
		$options[ $key ] = (bool) $value ? 1 : 0;
	}
	if ( ! is_scalar( $pages ) || ! preg_match( '/^[1-9][0-9]*$/D', (string) $pages ) || (int) $pages > HU_WEBSITE_CALCULATOR_MAX ) {
		return new WP_Error( 'invalid_website_scope', 'Bitte zwischen einer und zehn Seiten wählen.' );
	}
	if ( ! in_array( $kind, [ 'neubau', 'relaunch' ], true ) ) {
		return new WP_Error( 'invalid_website_scope', 'Bitte einen gültigen Website-Umfang wählen.' );
	}

	$type_map = [ 'kurz' => 'utility_pages', 'standard' => 'standard_pages', 'leistung' => 'sales_pages' ];
	$has_typed_pages = false;
	$typed_total = 0;
	foreach ( $type_map as $request_key => $option_key ) {
		if ( array_key_exists( $request_key, $payload ) ) {
			$has_typed_pages = true;
			$value = $payload[ $request_key ];
			if ( ! is_scalar( $value ) || ! preg_match( '/^[0-9]+$/D', (string) $value ) ) {
				return new WP_Error( 'invalid_website_scope', 'Bitte gültige Seitentypen wählen.' );
			}
			$options[ $option_key ] = (int) $value;
			$typed_total += (int) $value;
		} else {
			$options[ $option_key ] = 0;
		}
	}
	if ( $has_typed_pages ) {
		if ( 1 + $typed_total !== (int) $pages ) {
			return new WP_Error( 'invalid_website_scope', 'Seitentypen und Seitenzahl passen nicht zusammen.' );
		}
	} else {
		// Alte Links bleiben gültig: zusätzliche Seiten werden als Standardseiten interpretiert.
		$options['standard_pages'] = (int) $pages - 1;
	}

	$design = $payload['design'] ?? ( $options['screendesign'] ? 'neu' : 'basis' );
	if ( ! in_array( $design, [ 'basis', 'vorhanden', 'neu' ], true ) || ( isset( $payload['design'] ) && $options['screendesign'] && 'neu' !== $design ) ) {
		return new WP_Error( 'invalid_website_scope', 'Bitte einen gültigen Design-Umfang wählen.' );
	}
	$layouts = $payload['design_layouts'] ?? 1;
	if ( ! is_scalar( $layouts ) || ! preg_match( '/^[1-9][0-9]*$/D', (string) $layouts ) || (int) $layouts > (int) $pages ) {
		return new WP_Error( 'invalid_website_scope', 'Bitte eine gültige Zahl unterschiedlicher Layouts wählen.' );
	}
	$options['screendesign'] = 'neu' === $design ? 1 : 0;
	$options['design'] = $design;
	$options['design_layouts'] = 'neu' === $design ? (int) $layouts : 0;

	$quote = hu_website_quote( (int) $pages, $kind, (bool) $options['tracking'], $options );
	return $options + [
		'seiten' => $quote['pages'],
		'kurz' => $quote['page_types']['utility'],
		'standard' => $quote['page_types']['standard'],
		'leistung' => $quote['page_types']['sales'],
		'art' => $quote['kind'],
		'website_price' => $quote['price'],
		'website_page_price' => $quote['page_price'],
		'website_relaunch_price' => $quote['relaunch_price'],
		'website_text_price' => $quote['text_price'],
		'website_weeks' => $quote['weeks'],
		'website_days' => $quote['days'],
		'website_preparation_days' => $quote['preparation_days'],
		'website_implementation_days' => $quote['implementation_days'],
		'website_duration_open' => (int) $quote['duration_open'],
		'website_calc_version' => $quote['version'],
		'website_design_price' => $quote['design_price'],
	];
}

/** Public scope summary, shared by form, mail and CRM. */
function nexus_get_website_scope_summary( $payload ) {
	if ( empty( $payload['seiten'] ) ) { return ''; }

	$summary = sprintf(
		'%1$d %2$s · %3$s · Tracking %4$s · %5$s netto · %6$s%7$d Werktage geplant bis zum Abnahmestand, ohne Kundenfreigabezeiten',
		$payload['seiten'],
		1 === (int) $payload['seiten'] ? 'Seite' : 'Seiten',
		'relaunch' === $payload['art'] ? 'Relaunch' : 'Neubau',
		empty( $payload['tracking'] ) ? 'ohne' : 'dazu',
		hu_format_eur( $payload['website_price'] ),
		empty( $payload['dashboard'] ) ? '' : 'mindestens ',
		$payload['website_days'] ?? ( ( $payload['website_weeks'] ?? 0 ) * 5 )
	);

	if ( ! empty( $payload['website_relaunch_price'] ) ) {
		$summary .= sprintf(
			' · Relaunch-Aufpreis im Gesamtpreis enthalten (%d × %s = %s)',
			$payload['seiten'],
			hu_format_eur( HU_WEBSITE_RELAUNCH_PER_PAGE ),
			hu_format_eur( $payload['website_relaunch_price'] )
		);
	}

	$types = [];
	if ( ! empty( $payload['kurz'] ) ) {
		$types[] = (int) $payload['kurz'] . ' kurze ' . ( 1 === (int) $payload['kurz'] ? 'Seite' : 'Seiten' );
	}
	if ( ! empty( $payload['standard'] ) ) {
		$types[] = (int) $payload['standard'] . ' ' . ( 1 === (int) $payload['standard'] ? 'Standardseite' : 'Standardseiten' );
	}
	if ( ! empty( $payload['leistung'] ) ) {
		$types[] = (int) $payload['leistung'] . ' ' . ( 1 === (int) $payload['leistung'] ? 'Leistungsseite' : 'Leistungsseiten' );
	}
	if ( $types ) {
		$summary .= ' · Zusatzseiten: ' . implode( ', ', $types );
	}

	$summary .= empty( $payload['texte'] )
		? ' · Freigegebene Texte vorhanden'
		: ' · Texterstellung ' . hu_format_eur( $payload['website_text_price'] ?? 0 ) . ' im Preis enthalten';

	if ( 'vorhanden' === ( $payload['design'] ?? '' ) ) {
		$summary .= ' · Freigegebenes Design umsetzen; Basispreis und Zeit nach Vorlagenprüfung bestätigen';
	}
	if ( ! empty( $payload['screendesign'] ) ) {
		$layouts = $payload['design_layouts'] ?? 1;
		$summary .= sprintf(
			' · Screendesign: %d %s erstellen (%s im Preis enthalten)',
			$layouts,
			1 === (int) $layouts ? 'Layout' : 'Layouts',
			hu_format_eur( $payload['website_design_price'] ?? ( HU_WEBSITE_DESIGN_FIRST + ( $layouts - 1 ) * HU_WEBSITE_DESIGN_EXTRA ) )
		);
	}
	if ( ! empty( $payload['crm'] ) ) {
		$summary .= ' · CRM-Anbindung Standard (' . hu_format_eur( HU_WEBSITE_CRM_STANDARD ) . ' im Preis enthalten): ein Formular, bestehendes HubSpot oder Bitrix24, bis zehn Felder, ein Kontakt- oder Lead-Objekt; nach Systemprüfung bestätigen';
	}
	if ( ! empty( $payload['dashboard'] ) ) {
		$summary .= ' · Zusätzlich: individuelles Daten-Dashboard nach Angebot; Basis-Daten-Cockpit inklusive, zusätzlicher Dashboard-Aufwand noch nicht in Preis und Zeit enthalten';
	}
	$summary .= ' · Einmalpreis; verbindlicher Umfang, vollständiger Preis und Termin vor Beauftragung';
	return $summary;
}

/**
 * Validate and sanitize the public contact form payload.
 *
 * @param array $payload Raw payload.
 * @return array|WP_Error
 */
function nexus_validate_contact_request_payload( $payload ) {
	// true: die Ersteinschaetzung wird auch bei ausgeschaltetem Schalter
	// angenommen (Einsendungen aus zwischengespeicherten Seiten).
	$request_type_options = nexus_get_contact_request_type_options( true );
	$request_type_labels  = nexus_get_contact_request_type_labels( true );
	$focus_options        = nexus_get_contact_focus_options( true );
	$focus_labels         = nexus_get_contact_focus_labels( true );
	$budget_options       = nexus_get_contact_budget_options();
	$timeline_options     = nexus_get_contact_timeline_options();
	$ad_budget_options    = nexus_get_contact_ad_budget_options();
	$ad_platform_options  = nexus_get_contact_ad_platform_options();
	$name                 = isset( $payload['name'] ) ? sanitize_text_field( (string) $payload['name'] ) : '';
	$email                = isset( $payload['email'] ) ? sanitize_email( (string) $payload['email'] ) : '';
	$request_type         = isset( $payload['request_type'] ) ? sanitize_key( (string) $payload['request_type'] ) : '';
	$website_url_raw      = isset( $payload['website_url'] ) ? (string) $payload['website_url'] : '';
	$linkedin_url_raw     = isset( $payload['linkedin_url'] ) ? (string) $payload['linkedin_url'] : '';
	$focus                = isset( $payload['focus'] ) ? sanitize_key( (string) $payload['focus'] ) : '';
	$timeline             = isset( $payload['timeline'] ) ? sanitize_key( (string) $payload['timeline'] ) : '';
	$message              = isset( $payload['message'] ) ? sanitize_textarea_field( (string) $payload['message'] ) : '';
	$budget               = isset( $payload['budget'] ) ? sanitize_key( (string) $payload['budget'] ) : '';
	$consent              = ! empty( $payload['consent'] );
	$minimum_message_len  = 'general' === $request_type ? 18 : 24;
	$is_first_assessment  = nexus_is_first_assessment_request( $request_type );

	// Optionale Zusatzangaben. Formulare, die sie nicht senden, bleiben unveraendert gueltig.
	$company        = isset( $payload['company'] ) ? mb_substr( sanitize_text_field( (string) $payload['company'] ), 0, 120 ) : '';
	$consent_tool   = isset( $payload['consent_tool'] ) ? mb_substr( sanitize_text_field( (string) $payload['consent_tool'] ), 0, 120 ) : '';
	$tracking_setup = isset( $payload['tracking_setup'] ) ? mb_substr( sanitize_textarea_field( (string) $payload['tracking_setup'] ), 0, 2000 ) : '';
	$ad_budget      = isset( $payload['ad_budget'] ) ? sanitize_key( (string) $payload['ad_budget'] ) : '';

	// Bestehende Formulare (u. a. Server-Side-Tracking) behalten ihre Pflichtfelder.
	$is_guided = 'guided' === ( $payload['contact_variant'] ?? '' )
		&& ( in_array( $request_type, [ 'project', 'analysis' ], true ) || ( 'general' === $request_type && 'question' === $focus ) );
	if ( '' === $name && ! $is_first_assessment && ! $is_guided ) {
		return new WP_Error( 'missing_name', 'Bitte Ihren Namen angeben.' );
	}

	if ( '' === $email || ! is_email( $email ) ) {
		return new WP_Error( 'invalid_email', 'Bitte eine gültige E-Mail-Adresse angeben.' );
	}

	if ( ! isset( $request_type_options[ $request_type ] ) ) {
		return new WP_Error( 'missing_request_type', 'Bitte auswählen, worum es geht.' );
	}

	$website_url = nexus_validate_contact_optional_url(
		$website_url_raw,
		'invalid_website',
		'Bitte eine gültige Website-URL angeben.'
	);
	if ( is_wp_error( $website_url ) ) {
		return $website_url;
	}

	// Ersteinschaetzung: ohne URL gibt es nichts anzusehen.
	if ( $is_first_assessment && '' === $website_url ) {
		return new WP_Error( 'missing_website', hu_first_assessment_text( 'website_missing' ) );
	}

	// Ohne Namen traegt der Kontakt die Domain der Website, wie bei der
	// White-Label-Anfrage: Betreff, CRM-Titel und Mail bleiben lesbar.
	$name_provided = '' !== $name;
	if ( ! $name_provided ) {
		$name = (string) preg_replace( '/^www\./i', '', (string) wp_parse_url( $website_url, PHP_URL_HOST ) );
		if ( '' === $name ) {
			$name = 'Kontakt ohne Namen';
		}
	}

	$linkedin_url = nexus_validate_contact_optional_url(
		$linkedin_url_raw,
		'invalid_linkedin',
		'Bitte einen gültigen LinkedIn-Link angeben.'
	);
	if ( is_wp_error( $linkedin_url ) ) {
		return $linkedin_url;
	}

	if ( ! isset( $focus_options[ $focus ] ) ) {
		return new WP_Error( 'missing_focus', 'Bitte ein passendes Thema auswählen.' );
	}

	$focus_types = isset( $focus_options[ $focus ]['types'] ) ? (array) $focus_options[ $focus ]['types'] : [];
	if ( empty( $focus_types ) || ! in_array( $request_type, $focus_types, true ) ) {
		return new WP_Error( 'invalid_focus_type', 'Bitte ein Thema wählen, das zu Ihrer Anfrage passt.' );
	}

	if ( in_array( $request_type, [ 'analysis', 'project', 'implementation', 'ongoing', 'client' ], true ) ) {
		if ( '' !== $timeline && ! isset( $timeline_options[ $timeline ] ) ) {
			return new WP_Error( 'invalid_timeline', 'Bitte ein gültiges Zeitfenster auswählen.' );
		}
	} else {
		$timeline = '';
	}

	if ( in_array( $request_type, [ 'project', 'implementation', 'ongoing' ], true ) ) {
		if ( '' !== $budget && ! isset( $budget_options[ $budget ] ) ) {
			return new WP_Error( 'invalid_budget', 'Bitte ein gültiges Budget auswählen.' );
		}
	} else {
		$budget = '';
	}

	if ( '' !== $ad_budget && ! isset( $ad_budget_options[ $ad_budget ] ) ) {
		return new WP_Error( 'invalid_ad_budget', 'Bitte ein gültiges Werbebudget auswählen.' );
	}

	$ad_platform_labels = [];
	foreach ( $ad_platform_options as $ad_platform_key => $ad_platform_label ) {
		if ( ! empty( $payload[ 'ad_platform_' . $ad_platform_key ] ) ) {
			$ad_platform_labels[] = $ad_platform_label;
		}
	}

	if ( $is_first_assessment ) {
		// Das Ziel ist ein optionaler Satz: kein Mindestumfang, aber eine Obergrenze.
		$message = mb_substr( trim( $message ), 0, HU_FIRST_ASSESSMENT_GOAL_MAXLENGTH );
	} elseif ( '' === trim( $message ) || mb_strlen( trim( $message ) ) < $minimum_message_len ) {
		return new WP_Error( 'message_too_short', 'Bitte Ihr Anliegen kurz und konkret beschreiben.' );
	}

	if ( ! $consent ) {
		return new WP_Error( 'missing_consent', 'Bitte der Verarbeitung Ihrer Nachricht zustimmen.' );
	}

	$website_scope = nexus_get_website_request_scope( $payload );
	if ( is_wp_error( $website_scope ) ) { return $website_scope; }
	$energy_scope = nexus_get_energy_request_scope( $payload );
	if ( is_wp_error( $energy_scope ) ) { return $energy_scope; }

	// Herkunft (Einstiegsseite, Referrer, Kampagne, Selbstauskunft) nach denselben
	// Regeln wie beim Marktcheck. Alle Felder sind optional.
	$attribution = function_exists( 'nexus_sanitize_inquiry_attribution' ) ? nexus_sanitize_inquiry_attribution( $payload ) : [];
	$gclid       = isset( $payload['gclid'] ) ? sanitize_text_field( (string) $payload['gclid'] ) : '';
	$matchtype   = isset( $payload['matchtype'] ) ? sanitize_text_field( (string) $payload['matchtype'] ) : '';

	return $energy_scope + $website_scope + $attribution + [
		'name'               => $name,
		'name_provided'      => $name_provided,
		'email'              => $email,
		'request_type'       => $request_type,
		'request_type_label' => $request_type_labels[ $request_type ],
		'website_url'        => $website_url,
		'linkedin_url'       => $linkedin_url,
		'focus'              => $focus,
		'focus_label'        => $focus_labels[ $focus ],
		'timeline'           => $timeline,
		'timeline_label'     => '' !== $timeline ? $timeline_options[ $timeline ] : '',
		'message'            => $message,
		'budget'             => $budget,
		'budget_label'       => '' !== $budget ? $budget_options[ $budget ] : '',
		'company'            => $company,
		'ad_platforms'       => implode( ', ', $ad_platform_labels ),
		'ad_budget'          => $ad_budget,
		'ad_budget_label'    => '' !== $ad_budget ? $ad_budget_options[ $ad_budget ] : '',
		'tracking_setup'     => $tracking_setup,
		'consent_tool'       => $consent_tool,
		'ads_source'         => '',
		'ads_keyword'        => '',
		'utm_medium'         => '',
		'utm_campaign'       => '',
		'gclid'              => $gclid,
		'matchtype'          => $matchtype,
	];
}

/**
 * Rate-limit public contact form submissions per IP and hour.
 *
 * @return true|WP_Error
 */
function nexus_validate_contact_request_rate_limit() {
	$ip_address = function_exists( 'nexus_get_review_request_ip' ) ? nexus_get_review_request_ip() : '';
	if ( '' === $ip_address ) {
		return true;
	}

	$key   = 'nexus_contact_rl_' . md5( $ip_address . gmdate( 'YmdH' ) );
	$count = (int) get_transient( $key );

	if ( $count >= 8 ) {
		return new WP_Error( 'rate_limited', 'Zu viele Nachrichten in kurzer Zeit. Bitte später erneut versuchen.' );
	}

	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	return true;
}

/**
 * Send an HTML mail with the shared branded shell when available.
 *
 * @param string $recipient Recipient email.
 * @param string $subject   Email subject.
 * @param string $html      Email HTML body.
 * @param array  $headers   Optional headers.
 * @return bool Whether wp_mail() accepted the message.
 */
function nexus_send_contact_html_mail( $recipient, $subject, $html, $headers = [] ) {
	if ( function_exists( 'nexus_send_transactional_html_mail' ) ) {
		return (bool) nexus_send_transactional_html_mail( $recipient, $subject, $html, $headers );
	}

	if ( function_exists( 'nexus_send_audit_html_mail' ) ) {
		return (bool) nexus_send_audit_html_mail( $recipient, $subject, $html, $headers );
	}

	$headers   = (array) $headers;
	$headers[] = 'Content-Type: text/html; charset=UTF-8';

	return (bool) wp_mail( $recipient, $subject, $html, $headers );
}

/**
 * Wrap a contact email in the shared branded shell when available.
 *
 * @param array $args Mail shell arguments.
 * @return string
 */
function nexus_get_contact_email_shell( $args = [] ) {
	if ( function_exists( 'nexus_get_transactional_email_shell' ) ) {
		return nexus_get_transactional_email_shell( $args );
	}

	if ( function_exists( 'nexus_get_audit_email_shell' ) ) {
		return nexus_get_audit_email_shell( $args );
	}

	return (string) ( $args['content'] ?? '' );
}

/**
 * Plain-text summary of one contact request for the CRM timeline.
 *
 * @param array $payload Validated payload.
 * @return string
 */
function nexus_get_contact_request_activity_summary( $payload ) {
	$lines = [
		'Anfragetyp: ' . $payload['request_type_label'],
		'Thema: ' . $payload['focus_label'],
	];

	$optional = [
		'Unternehmen' => $payload['company'] ?? '',
		'Zeitfenster' => $payload['timeline_label'] ?? '',
		'Budget'      => $payload['budget_label'] ?? '',
		'Website'     => $payload['website_url'] ?? '',
		'LinkedIn'    => $payload['linkedin_url'] ?? '',
		'Werbeplattformen' => $payload['ad_platforms'] ?? '',
		'Werbebudget' => $payload['ad_budget_label'] ?? '',
		'Tracking-Setup' => $payload['tracking_setup'] ?? '',
		'Consent-Tool' => $payload['consent_tool'] ?? '',
		'Website-Umfang' => nexus_get_website_scope_summary( $payload ),
		'Anfragesystem' => nexus_get_energy_scope_summary( $payload ),
	];

	foreach ( $optional as $label => $value ) {
		if ( '' !== (string) $value ) {
			$lines[] = $label . ': ' . $value;
		}
	}

	$lines[] = '';
	$lines[] = 'Nachricht:';
	$lines[] = $payload['message'];

	$attribution = function_exists( 'nexus_get_inquiry_attribution_pairs' ) ? nexus_get_inquiry_attribution_pairs( $payload ) : [];

	if ( ! empty( $attribution ) ) {
		$lines[] = '';
		$lines[] = 'Herkunft:';

		foreach ( $attribution as $label => $value ) {
			$lines[] = $label . ': ' . $value;
		}
	}

	return implode( "\n", $lines );
}

/**
 * Send the internal contact notification.
 *
 * @param array $payload    Validated payload.
 * @param int   $contact_id CRM contact, 0 when the CRM write failed.
 * @return bool Whether wp_mail() accepted the notification.
 */
function nexus_send_contact_request_admin_notification( $payload, $contact_id = 0 ) {
	$recipient = nexus_get_contact_notification_email();
	if ( ! $recipient || ! is_email( $recipient ) ) {
		return false;
	}

	$subject = nexus_prefix_contact_mail_subject(
		sprintf(
			'[%s] Neue %s - %s',
			wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ),
			$payload['request_type_label'],
			$payload['name']
		),
		$payload['request_type']
	);
	if ( ! empty( $payload['monitor_run_id'] ) ) {
		$subject = '[MONITOR ' . $payload['monitor_run_id'] . '] ' . $subject;
	}
	$headers = [];

	if ( ! empty( $payload['email'] ) && is_email( $payload['email'] ) ) {
		$headers[] = 'Reply-To: ' . $payload['email'];
	}

	if ( function_exists( 'nexus_append_mail_tags_header' ) ) {
		$headers = nexus_append_mail_tags_header(
			$headers,
			array_merge(
				nexus_get_contact_request_mail_tags( $payload['request_type'] ),
				[ 'internal_notification' ]
			)
		);
	}

	$meta_rows = sprintf(
		'<strong style="color:#f7f3ee;">Anfragetyp:</strong> %1$s<br><strong style="color:#f7f3ee;">Thema:</strong> %2$s',
		esc_html( $payload['request_type_label'] ),
		esc_html( $payload['focus_label'] )
	);

	if ( ! empty( $payload['company'] ) ) {
		$meta_rows .= sprintf(
			'<br><strong style="color:#f7f3ee;">Unternehmen:</strong> %s',
			esc_html( (string) $payload['company'] )
		);
	}

	$energy_summary = nexus_get_energy_scope_summary( $payload );
	if ( '' !== $energy_summary ) {
		$meta_rows .= '<br><strong>Anfragesystem:</strong> ' . esc_html( $energy_summary );
	}

	$scope_summary = nexus_get_website_scope_summary( $payload );
	if ( '' !== $scope_summary ) {
		$meta_rows .= '<br><strong>Website-Umfang:</strong> ' . esc_html( $scope_summary );
	}

	if ( '' !== $payload['timeline_label'] ) {
		$meta_rows .= sprintf(
			'<br><strong style="color:#f7f3ee;">Zeitfenster:</strong> %s',
			esc_html( $payload['timeline_label'] )
		);
	}

	if ( '' !== $payload['budget_label'] ) {
		$meta_rows .= sprintf(
			'<br><strong style="color:#f7f3ee;">Budget:</strong> %s',
			esc_html( $payload['budget_label'] )
		);
	}

	if ( '' !== $payload['website_url'] ) {
		$meta_rows .= sprintf(
			'<br><strong style="color:#f7f3ee;">Website:</strong> <a href="%1$s" style="color:#f7f3ee;">%2$s</a>',
			esc_url( $payload['website_url'] ),
			esc_html( $payload['website_url'] )
		);
	}

	if ( '' !== $payload['linkedin_url'] ) {
		$meta_rows .= sprintf(
			'<br><strong style="color:#f7f3ee;">LinkedIn:</strong> <a href="%1$s" style="color:#f7f3ee;">%2$s</a>',
			esc_url( $payload['linkedin_url'] ),
			esc_html( $payload['linkedin_url'] )
		);
	}

	if ( ! empty( $payload['ad_platforms'] ) ) {
		$meta_rows .= sprintf(
			'<br><strong style="color:#f7f3ee;">Werbeplattformen:</strong> %s',
			esc_html( (string) $payload['ad_platforms'] )
		);
	}

	if ( ! empty( $payload['ad_budget_label'] ) ) {
		$meta_rows .= sprintf(
			'<br><strong style="color:#f7f3ee;">Werbebudget:</strong> %s',
			esc_html( (string) $payload['ad_budget_label'] )
		);
	}

	if ( ! empty( $payload['consent_tool'] ) ) {
		$meta_rows .= sprintf(
			'<br><strong style="color:#f7f3ee;">Consent-Tool:</strong> %s',
			esc_html( (string) $payload['consent_tool'] )
		);
	}

	if ( ! empty( $payload['tracking_setup'] ) ) {
		$meta_rows .= sprintf(
			'<br><strong style="color:#f7f3ee;">Aktuelles Tracking-Setup:</strong><br>%s',
			nl2br( esc_html( (string) $payload['tracking_setup'] ) )
		);
	}

	$attribution_rows = function_exists( 'nexus_get_inquiry_attribution_mail_rows' )
		? nexus_get_inquiry_attribution_mail_rows( $payload )
		: '';

	// Nutzerwerte nie in den sprintf-Formatstring haengen: ein "%" in einer
	// Klick-ID haette die Mail mit einem ValueError abbrechen lassen.
	if ( '' !== $payload['gclid'] ) {
		$attribution_rows .= '<br><strong style="color:#f7f3ee;">GCLID:</strong> ' . esc_html( $payload['gclid'] );
	}

	if ( '' !== $payload['matchtype'] ) {
		$attribution_rows .= '<br><strong style="color:#f7f3ee;">Matchtype:</strong> ' . esc_html( $payload['matchtype'] );
	}

	$crm_note = (int) $contact_id > 0
		? sprintf(
			'<a href="%s" style="color:#f7f3ee;">Im CRM öffnen</a>',
			esc_url( admin_url( 'post.php?post=' . (int) $contact_id . '&action=edit' ) )
		)
		: esc_html( 'Nicht im CRM gespeichert – bitte manuell anlegen.' );

	$content = sprintf(
		'<table role="presentation" width="100%%" cellspacing="0" cellpadding="0" border="0" style="margin:0 0 18px 0; border-collapse:separate; border-spacing:0 10px;">
			<tr>
				<td style="padding:14px 16px; border:1px solid rgba(255,255,255,0.08); border-radius:18px; background:rgba(255,255,255,0.03); font-family:Helvetica, Arial, sans-serif;">
					<div style="font-size:11px; letter-spacing:0.08em; text-transform:uppercase; color:#9ea8b2; margin-bottom:8px;">Kontaktanfrage</div>
					<div style="font-size:14px; line-height:1.75; color:#c5ced7;">
						<strong style="color:#f7f3ee;">Name:</strong> %1$s<br>
						<strong style="color:#f7f3ee;">E-Mail:</strong> %2$s<br>
						%3$s
					</div>
				</td>
			</tr>
			<tr>
				<td style="padding:16px; border:1px solid rgba(255,255,255,0.08); border-radius:18px; background:rgba(255,255,255,0.03); font-family:Helvetica, Arial, sans-serif;">
					<div style="font-size:11px; letter-spacing:0.08em; text-transform:uppercase; color:#9ea8b2; margin-bottom:8px;">Nachricht</div>
					<div style="font-size:14px; line-height:1.85; color:#c5ced7;">%4$s</div>
				</td>
			</tr>
			<tr>
				<td style="padding:14px 16px; border:1px solid rgba(255,255,255,0.08); border-radius:18px; background:rgba(255,255,255,0.03); font-family:Helvetica, Arial, sans-serif;">
					<div style="font-size:11px; letter-spacing:0.08em; text-transform:uppercase; color:#9ea8b2; margin-bottom:8px;">Herkunft</div>
					<div style="font-size:14px; line-height:1.75; color:#c5ced7;">
						%5$s
					</div>
				</td>
			</tr>
			<tr>
				<td style="padding:14px 16px; border:1px solid rgba(255,255,255,0.08); border-radius:18px; background:rgba(255,255,255,0.03); font-family:Helvetica, Arial, sans-serif;">
					<div style="font-size:11px; letter-spacing:0.08em; text-transform:uppercase; color:#9ea8b2; margin-bottom:8px;">CRM</div>
					<div style="font-size:14px; line-height:1.75; color:#c5ced7;">%6$s</div>
				</td>
			</tr>
		</table>',
		esc_html( $payload['name'] ),
		esc_html( $payload['email'] ),
		$meta_rows,
		nl2br( esc_html( $payload['message'] ) ),
		$attribution_rows,
		wp_kses( $crm_note, [ 'a' => [ 'href' => true, 'style' => true ] ] )
	);

	$html = nexus_get_contact_email_shell(
		[
			'preheader' => 'Neue ' . strtolower( $payload['request_type_label'] ) . ' von ' . $payload['name'],
			'eyebrow'   => $payload['request_type_label'],
			'headline'  => 'Neue Anfrage eingegangen',
			'intro'     => 'Eine neue qualifizierte Anfrage ist über die Kontaktseite eingegangen.',
			'content'   => $content,
			'footer'    => 'Sie können direkt auf diese E-Mail antworten. Reply-To zeigt bereits auf die anfragende Person.',
		]
	);

	return nexus_send_contact_html_mail( $recipient, $subject, $html, $headers );
}

/**
 * Send a short confirmation email to the requester.
 *
 * @param array $payload Validated payload.
 * @return bool Whether the mail transport accepted the confirmation.
 */
function nexus_send_contact_request_confirmation( $payload ) {
	if ( empty( $payload['email'] ) || ! is_email( $payload['email'] ) ) {
		return false;
	}

	$reply_to  = nexus_get_contact_notification_email();
	$subject   = nexus_prefix_contact_mail_subject(
		sprintf( '[%s] %s eingegangen', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $payload['request_type_label'] ),
		$payload['request_type']
	);
	if ( ! empty( $payload['monitor_run_id'] ) ) {
		$subject = '[MONITOR ' . $payload['monitor_run_id'] . ' · Bestätigung] ' . $subject;
	}
	$meta_rows = sprintf(
		'<strong style="color:#f7f3ee;">Anfragetyp:</strong> %1$s<br><strong style="color:#f7f3ee;">Thema:</strong> %2$s',
		esc_html( $payload['request_type_label'] ),
		esc_html( $payload['focus_label'] )
	);

	$energy_summary = nexus_get_energy_scope_summary( $payload );
	if ( '' !== $energy_summary ) {
		$meta_rows .= '<br><strong>Anfragesystem:</strong> ' . esc_html( $energy_summary );
	}

	$scope_summary = nexus_get_website_scope_summary( $payload );
	if ( '' !== $scope_summary ) {
		$meta_rows .= '<br><strong>Website-Umfang:</strong> ' . esc_html( $scope_summary );
	}

	if ( '' !== $payload['timeline_label'] ) {
		$meta_rows .= sprintf(
			'<br><strong style="color:#f7f3ee;">Zeitfenster:</strong> %s',
			esc_html( $payload['timeline_label'] )
		);
	}

	if ( '' !== $payload['budget_label'] ) {
		$meta_rows .= sprintf(
			'<br><strong style="color:#f7f3ee;">Budget:</strong> %s',
			esc_html( $payload['budget_label'] )
		);
	}

	// Freitext (Name, Nachricht, URLs) bleibt bewusst draussen: Die Bestaetigung
	// geht an eine ungepruefte Adresse und darf kein Relay fuer fremde Inhalte sein.
	$content = sprintf(
		'<table role="presentation" width="100%%" cellspacing="0" cellpadding="0" border="0" style="margin:0 0 18px 0; border-collapse:separate; border-spacing:0 10px;">
			<tr>
				<td style="padding:14px 16px; border:1px solid rgba(255,255,255,0.08); border-radius:18px; background:rgba(255,255,255,0.03); font-family:Helvetica, Arial, sans-serif;">
					<div style="font-size:11px; letter-spacing:0.08em; text-transform:uppercase; color:#9ea8b2; margin-bottom:8px;">Was jetzt passiert</div>
					<div style="font-size:14px; line-height:1.8; color:#c5ced7;">
						<strong style="color:#f7f3ee;">1.</strong> Ihre Nachricht ist sauber eingegangen.<br>
						<strong style="color:#f7f3ee;">2.</strong> Sie erhalten ' . esc_html( hu_response_promise( 'window' ) ) . ' eine händisch geprüfte, persönliche Rückmeldung.<br>
						<strong style="color:#f7f3ee;">3.</strong> %1$s
					</div>
				</td>
			</tr>
			<tr>
				<td style="padding:14px 16px; border:1px solid rgba(255,255,255,0.08); border-radius:18px; background:rgba(255,255,255,0.03); font-family:Helvetica, Arial, sans-serif;">
					<div style="font-size:11px; letter-spacing:0.08em; text-transform:uppercase; color:#9ea8b2; margin-bottom:8px;">Ihre Angaben</div>
					<div style="font-size:14px; line-height:1.8; color:#c5ced7;">
						%2$s
					</div>
				</td>
			</tr>
		</table>',
		esc_html( nexus_get_contact_confirmation_step_three( $payload['request_type'] ) ),
		$meta_rows
	);

	$html = nexus_get_contact_email_shell(
		[
			'preheader' => 'Ihre Anfrage ist eingegangen.',
			'eyebrow'   => $payload['request_type_label'],
			'headline'  => 'Ihre Anfrage ist eingegangen.',
			'intro'     => 'Danke. Ich prüfe Ihre Angaben persönlich und melde mich zeitnah zurück.',
			'content'   => $content,
			'footer'    => 'Viele Grüße, Haşim Üner',
		]
	);

	$headers = [];
	if ( $reply_to && is_email( $reply_to ) ) {
		$headers[] = 'Reply-To: ' . $reply_to;
	}

	if ( function_exists( 'nexus_append_mail_tags_header' ) ) {
		$headers = nexus_append_mail_tags_header(
			$headers,
			array_merge(
				nexus_get_contact_request_mail_tags( $payload['request_type'] ),
				[ 'lead_confirmation' ]
			)
		);
	}

	return nexus_send_contact_html_mail( $payload['email'], $subject, $html, $headers );
}
