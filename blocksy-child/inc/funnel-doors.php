<?php
/**
 * Funnel doors: one decision for header and footer.
 *
 * Der Kopf zeigt dem Leser genau eine Tuer, der Fuss fuehrt alle Tueren als
 * Register. Beide lesen dieselbe Entscheidung, damit sie nie auseinander-
 * laufen: hu_funnel_doors() kennt die Tueren samt Homepage-Ersteinschaetzung,
 * hu_funnel_context()
 * entscheidet pro Anfrage Modus, Tuer und Weg.
 *
 * Betraege kommen ausschliesslich aus dem Kanon (inc/canon/pricing-canon.php).
 * Ein "ab"-Betrag steht nur an einer Tuer mit einem Produkt und ist die echte
 * Untergrenze dessen, was dahinter liegt. Die Tuer "Projekt anfragen" buendelt
 * Website, Landingpage, Relaunch und Optimierung und traegt deshalb keinen
 * Betrag. Tracking beginnt bei der Messung, nicht beim Basis-Paket.
 *
 * Ziele stehen in der Routen-Karte (inc/commercial-routing.php). Dieses Modul
 * haengt nur Anker an. Die Tracking-Actions des Kopfs sind eigene Werte
 * (`nav_header_door_*`); `nav_header_project` bleibt unveraendert.
 *
 * Doku: docs/architecture/conversion-routing/header-footer.md.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Append an anchor to the Solar/Waermepumpe route.
 *
 * @param string $fragment Anchor without the hash.
 * @return string
 */
function hu_funnel_energy_anchor( $fragment ) {
	$routes = hu_get_commercial_route_map();
	$base   = (string) preg_replace( '/#.*$/', '', (string) ( $routes['energy'] ?? home_url( '/solar-waermepumpen-leadgenerierung/' ) ) );

	return trailingslashit( $base ) . '#' . sanitize_key( (string) $fragment );
}

/**
 * Resolve the anchor of a Solar door on the Solar page.
 *
 * Aus HU_FEATURE_SOLAR_DOORS: an heisst der Anker der Tuer selbst, aus
 * (Vorgabe) der Einstieg der Angebotsleiter, den es heute schon gibt.
 *
 * @param string $own_anchor Anchor of the door itself (analyse, sofortkontakt).
 * @return string
 */
function hu_funnel_solar_door_anchor( $own_anchor ) {
	$enabled = defined( 'HU_FEATURE_SOLAR_DOORS' ) && (bool) constant( 'HU_FEATURE_SOLAR_DOORS' );

	return $enabled ? sanitize_key( (string) $own_anchor ) : 'einstieg';
}

/**
 * Return the six funnel doors, keyed by door key.
 *
 * Schluessel: projekt, tracking, aufgabe (White-Label), marktcheck, analyse,
 * sofort (Sofortkontakt). `data-door` und `cta_footer_door_<schluessel>` tragen
 * diese Schluessel; `track` ist die Action im Kopf.
 *
 * Die historische Analyse-Tuer bleibt fuer Legacy-Kontexte erhalten. Sofortkontakt
 * fuehrt unabhaengig vom Solar-Door-Flag in die separate Kontaktstrecke.
 *
 * `tier`: `scope` (Umfang offen, kein Betrag), `free` oder `paid`.
 *
 * @return array<string, array<string, string>>
 */
function hu_funnel_doors() {
	$routes       = hu_get_commercial_route_map();
	$analysis_url = hu_funnel_energy_anchor( hu_funnel_solar_door_anchor( 'analyse' ) );
	$instant_url  = function_exists( 'hu_get_contact_intake_url' )
		? hu_get_contact_intake_url( 'project', 'sofortkontakt' )
		: add_query_arg( [ 'type' => 'project', 'focus' => 'sofortkontakt' ], home_url( '/kontakt/' ) );

	return [
		'projekt'    => [
			'key'          => 'projekt',
			'label'        => __( 'Projekt anfragen', 'blocksy-child' ),
			'short'        => __( 'Projekt', 'blocksy-child' ),
			'footer_label' => __( 'Projekt anfragen', 'blocksy-child' ),
			'amount'       => '',
			'tier'         => 'scope',
			'url'          => (string) $routes['project_request'],
			'track'        => 'nav_header_project',
		],
		'ersteinschaetzung' => [
			'key'          => 'ersteinschaetzung',
			'label'        => hu_first_assessment_text( 'label' ),
			'short'        => hu_first_assessment_text( 'label' ),
			'footer_label' => hu_first_assessment_text( 'cta' ),
			'amount'       => hu_format_eur( 0 ),
			'tier'         => 'free',
			'url'          => hu_first_assessment_url(),
			'track'        => 'nav_header_ersteinschaetzung',
		],
		'tracking'   => [
			'key'          => 'tracking',
			'label'        => __( 'Tracking anfragen', 'blocksy-child' ),
			'short'        => __( 'Tracking', 'blocksy-child' ),
			'footer_label' => __( 'Tracking-Projekt anfragen', 'blocksy-child' ),
			'amount'       => 'ab ' . hu_tracking_price( 'measurement', 'setup' ),
			'tier'         => 'paid',
			'url'          => hu_get_contact_intake_url( 'project', 'tracking' ),
			'track'        => 'nav_header_door_tracking',
		],
		'aufgabe'    => [
			'key'          => 'aufgabe',
			'label'        => __( 'Test-Sprint anfragen', 'blocksy-child' ),
			'short'        => __( 'Test-Sprint', 'blocksy-child' ),
			'footer_label' => __( 'Test-Sprint anfragen', 'blocksy-child' ),
			'amount'       => hu_format_eur( HU_WHITELABEL_TEST_SPRINT_PRICE ),
			'tier'         => 'paid',
			'url'          => trailingslashit( (string) preg_replace( '/#.*$/', '', (string) $routes['whitelabel'] ) ) . '#aufgabe',
			'track'        => 'nav_header_door_whitelabel',
		],
		'marktcheck' => [
			'key'          => 'marktcheck',
			'label'        => HU_REQUEST_ANALYSIS_LABEL,
			'short'        => HU_REQUEST_ANALYSIS_LABEL,
			'footer_label' => sprintf(
				/* translators: %s: Marktcheck label. */
				__( '%s, regional', 'blocksy-child' ),
				HU_REQUEST_ANALYSIS_LABEL
			),
			// Kopf und Leiter brauchen die kurze Form: "kostenlos" passt unter 414 px
			// nicht neben Wortmarke und Menue. Gleiche Konvention wie die Ersteinschaetzung.
			'amount'       => hu_marketcheck_is_free() ? hu_format_eur( 0 ) : hu_marketcheck_price(),
			'tier'         => hu_marketcheck_is_free() ? 'free' : 'paid',
			'url'          => (string) $routes['marketcheck'],
			'track'        => 'nav_header_door_marktcheck',
		],
		'analyse'    => [
			'key'          => 'analyse',
			'label'        => __( 'Analyse anfragen', 'blocksy-child' ),
			'short'        => __( 'Analyse', 'blocksy-child' ),
			'footer_label' => __( 'Anfragesystem-Analyse', 'blocksy-child' ),
			'amount'       => hu_analysis_price(),
			'tier'         => 'paid',
			'url'          => $analysis_url,
			'track'        => 'nav_header_door_analyse',
		],
		'sofort'     => [
			'key'          => 'sofort',
			'label'        => __( 'Sofortkontakt', 'blocksy-child' ),
			'short'        => __( 'Sofortkontakt', 'blocksy-child' ),
			'footer_label' => __( 'Sofortkontakt-Setup', 'blocksy-child' ),
			'amount'       => hu_entry_setup_price(),
			'tier'         => 'paid',
			'url'          => $instant_url,
			'track'        => 'nav_header_door_sofortkontakt',
		],
	];
}

/**
 * Render one door as the link of a header: label, short label and amount.
 *
 * Eine Ausgabe fuer jeden Kopf, der eine Tuer traegt (site-header.php und der
 * Kopf der White-Label-Seite), damit Markup, Klassen und data-door nicht
 * auseinanderlaufen. Bezeichnung und Kurztext liegen beide im Markup; CSS
 * blendet je Breite einen aus (ausgeblendete Varianten zaehlen nicht zum Namen
 * des Links). Ohne Betrag steht nur ein Feld.
 *
 * `track` und `section` ueberschreiben die Tracking-Werte der Tuer, wenn ein
 * Kopf seine bestehende Action behalten muss (White-Label:
 * cta_whitelabel_header_task_brief). `href` ersetzt das Ziel; `attributes`
 * haengt weitere Attribute an (Name => Wert, leerer Wert = boolesches Attribut).
 * Alle Werte werden hier escaped.
 *
 * @param array<string, string>               $door Door record from hu_funnel_doors().
 * @param array<string, string|array<string>> $args Optional: track, section, href, attributes.
 * @return string
 */
function hu_funnel_door_link( array $door, array $args = [] ) {
	$args = array_merge(
		[
			'track'      => $door['track'],
			'section'    => 'header',
			'href'       => $door['url'],
			'attributes' => [],
		],
		$args
	);

	$extra = '';

	foreach ( (array) $args['attributes'] as $name => $value ) {
		$extra .= ' ' . sanitize_key( (string) $name ) . ( '' !== (string) $value ? '="' . esc_attr( (string) $value ) . '"' : '' );
	}

	$html  = '<a class="tuer" href="' . esc_url( (string) $args['href'] ) . '"';
	$html .= ' data-door="' . esc_attr( $door['key'] ) . '"';
	$html .= $extra;
	$html .= ' data-track-action="' . esc_attr( (string) $args['track'] ) . '"';
	$html .= ' data-track-category="lead_gen"';
	$html .= ' data-track-section="' . esc_attr( (string) $args['section'] ) . '">';
	$html .= '<span class="lang">' . esc_html( $door['label'] ) . '<i class="pf" aria-hidden="true">&rarr;</i></span>';
	$html .= '<span class="kurz">' . esc_html( $door['short'] ) . '</span>';

	if ( '' !== $door['amount'] ) {
		$html .= '<span class="preis">' . esc_html( $door['amount'] ) . '</span>';
	}

	return $html . '</a>';
}

/**
 * Return the slugs of the portal assessments with the Sofortkontakt door.
 *
 * Checkfox zeigt die Marktcheck-Tür des Dossiers. Aroundhome behält den
 * Sofortkontakt bis zum Ende der Messung (03.01.2027); danach Slug entfernen.
 *
 * @return array<int, string>
 */
function hu_funnel_portal_post_slugs() {
	return [
		'aroundhome-solar-einordnung',
	];
}

/**
 * These campaign guides share an archive with PV portal reviews, but address all B2B teams.
 */
function hu_is_b2b_campaign_article( string $slug ) : bool {
	return in_array( $slug, [ 'meta-ads-fuer-b2b', 'owned-leads-statt-ad-miete' ], true );
}

/**
 * Resolve the dossier of an article: slug, label and archive URL.
 *
 * Eine Funktion fuer Lesemodus der Leiste und Tuerentscheidung. Reihenfolge:
 * feste Zuordnung je Beitrag, dann die erste passende Kategorie in der
 * Prioritaet unten, sonst "leadgenerierung" als Beschriftung des Pfads.
 *
 * `matched` sagt, ob die Zuordnung belegt ist (Zuordnung je Beitrag oder
 * Kategorie). Der Rueckfall auf "leadgenerierung" beschriftet nur den Pfad;
 * eine Tuer entscheidet er nicht: ein Beitrag ohne Dossier-Kategorie bekommt
 * keine Energie-Tuer.
 *
 * @param string $post_slug Post slug.
 * @return array{slug: string, label: string, url: string, matched: bool}
 */
function hu_funnel_reader_dossier( $post_slug = '' ) {
	$post_slug    = sanitize_title( (string) $post_slug );
	$primary_urls = function_exists( 'nexus_get_primary_public_url_map' ) ? nexus_get_primary_public_url_map() : [];
	$blog_url     = $primary_urls['blog'] ?? home_url( '/blog/' );

	$priority = [
		'wordpress-performance',
		'tracking',
		'cro',
		'leadgenerierung',
	];
	$labels   = [
		'leadgenerierung'       => 'Leadökonomie & Energie',
		'wordpress-performance' => 'WordPress & technisches SEO',
		'tracking'              => 'Tracking & Attribution',
		'cro'                   => 'Conversion & Landingpages',
	];
	$overrides = [
		'aroundhome-solar-einordnung'           => 'leadgenerierung',
		'checkfox-solar-waermepumpe-einordnung' => 'leadgenerierung',
		'wordpress-ttfb-google-ads-ladezeit'    => 'wordpress-performance',
		'server-side-tracking-gtm'              => 'tracking',
		'server-side-tracking-kosten'           => 'tracking',
		'b2b-landingpage-optimieren'            => 'cro',
		'wordpress-seo-keine-anfragen'          => 'cro',
	];

	if ( function_exists( 'hu_get_positioned_blog_dossier_taxonomy' ) ) {
		foreach ( (array) hu_get_positioned_blog_dossier_taxonomy() as $key => $data ) {
			if ( ! empty( $data['name'] ) ) {
				$labels[ (string) $key ] = (string) $data['name'];
			}
		}
	}

	$categories = function_exists( 'get_the_category' ) ? get_the_category() : [];
	$cat_slugs  = ! empty( $categories ) && ! is_wp_error( $categories )
		? array_map( 'strval', wp_list_pluck( $categories, 'slug' ) )
		: [];
	$slug       = $overrides[ $post_slug ] ?? '';

	if ( '' === $slug ) {
		foreach ( $priority as $candidate ) {
			if ( in_array( $candidate, $cat_slugs, true ) ) {
				$slug = $candidate;
				break;
			}
		}
	}

	$matched = '' !== $slug;

	if ( ! $matched ) {
		$slug = 'leadgenerierung';
	}

	return [
		'slug'    => $slug,
		'label'   => $labels[ $slug ] ?? 'Werkstatt',
		'url'     => function_exists( 'nexus_get_category_url' ) ? (string) nexus_get_category_url( $slug, $blog_url ) : (string) $blog_url,
		'matched' => $matched,
	];
}

/**
 * Templates, deren Seite im Fuss kein Tuerregister ("Welcher Weg passt?") traegt.
 *
 * Eine Money Page mit genau einem Angebot und einem eigenen Abschluss braucht
 * keine zweite Auswahl unter ihrem Abschluss. Wer eine weitere Seite aus dem
 * Register nehmen will, traegt hier ihre Template-Datei ein; der Fuss selbst
 * bleibt unveraendert. /kontakt/ steht nicht in dieser Liste, hu_footer_shows_register()
 * behandelt sie eigens.
 *
 * @return string[]
 */
function hu_footer_register_suppressed_templates() {
	return [
		'page-conversion-optimierung.php',
		'page-referenzen.php',
		'page-wordpress-website-uebernehmen.php',
		'page-wordpress-wartung.php',
		'page-technisches-seo-wordpress.php',
		'page-meta-ads-solar-betreuung.php',
		'page-online-marketing-freelancer.php',
		'page-performance.php',
	];
}

/**
 * Wege des Tuerregisters, die eine Seite nicht zeigt, je Template.
 *
 * Website- und Landingpage-Seite verkaufen Direktkunden ein Produkt; der
 * Agenturweg ("Ich bin Agentur …", Test-Sprint) lenkt dort ab. Die Agentur
 * bleibt ueber die Navigation erreichbar. Schluessel ist das Template,
 * Wert die Liste der `route`-Schluessel aus
 * hu_get_site_footer_navigation_contract().
 *
 * @return array<string, string[]>
 */
function hu_footer_register_hidden_routes_by_template() {
	return [
		'page-wordpress-website-erstellen-lassen.php' => [ 'whitelabel' ],
		'page-landingpage-erstellen-lassen.php'       => [ 'whitelabel' ],
	];
}

/**
 * Footer register ways for the current request, without hidden ways.
 *
 * @param array<int, array<string, mixed>> $routes Ways from the footer contract.
 * @return array<int, array<string, mixed>>
 */
function hu_footer_register_routes( array $routes ) {
	$hidden = [];
	foreach ( hu_footer_register_hidden_routes_by_template() as $template => $route_keys ) {
		if ( is_page_template( $template ) ) {
			$hidden = array_merge( $hidden, $route_keys );
		}
	}

	if ( empty( $hidden ) ) {
		return $routes;
	}

	return array_values(
		array_filter(
			$routes,
			static function ( $way ) use ( $hidden ) {
				return ! in_array( (string) ( $way['route'] ?? '' ), $hidden, true );
			}
		)
	);
}

/**
 * Whether the footer renders the door register on the current request.
 *
 * Das Register steht auf jeder Seite ausser der Kontaktseite (sie ist das Ziel
 * jeder Tuer, eine erneute Auswahl wuerde aus dem Abschluss einen Ausgang
 * zurueck in die Orientierung machen) und den Seiten aus
 * hu_footer_register_suppressed_templates().
 *
 * @return bool
 */
function hu_footer_shows_register() {
	if ( is_front_page() ) {
		return false;
	}

	if ( function_exists( 'nexus_is_contact_page' ) && nexus_is_contact_page() ) {
		return false;
	}

	foreach ( hu_footer_register_suppressed_templates() as $template ) {
		if ( is_page_template( $template ) ) {
			return false;
		}
	}

	return true;
}

/**
 * Decide mode, door and way for the current request.
 *
 * `mode`  voll (Hauptmenue plus Tuer), leser (Artikelpfad plus Tuer) oder
 *         fokus (nur die Leiter der Seite, ohne Hauptmenue).
 * `door`  Tuerschluessel aus hu_funnel_doors() oder null, wenn die Seite
 *         selbst das Ziel ist (Kontakt) oder keine Tuer zeigt (fokus).
 * `route` Weg fuer die markierte Zeile im Fuss: freelancer, tracking,
 *         whitelabel, energy oder ''.
 *
 * Reihenfolge der Pruefung ist die Tuerenmatrix in
 * docs/architecture/conversion-routing/header-footer.md. White-Label steht vor der
 * Fallstudie, weil nexus_is_results_context() die Agenturseite einschliesst.
 *
 * @return array{mode: string, door: string|null, route: string}
 */
function hu_funnel_context() {
	if ( function_exists( 'nexus_is_energy_systems_context' ) && nexus_is_energy_systems_context() ) {
		return [ 'mode' => 'fokus', 'door' => null, 'route' => 'energy' ];
	}

	if ( function_exists( 'nexus_is_contact_page' ) && nexus_is_contact_page() ) {
		return [ 'mode' => 'voll', 'door' => null, 'route' => '' ];
	}

	if ( is_singular( 'post' ) ) {
		$slug    = (string) get_post_field( 'post_name', get_queried_object_id() );
		$reader  = hu_funnel_reader_dossier( $slug );
		$dossier = $reader['matched'] ? $reader['slug'] : '';

		if ( function_exists( 'hu_is_agency_outsourcing_article' ) && hu_is_agency_outsourcing_article() ) {
			return [ 'mode' => 'leser', 'door' => 'aufgabe', 'route' => 'whitelabel' ];
		}

		if ( in_array( $slug, hu_funnel_portal_post_slugs(), true ) ) {
			return [ 'mode' => 'leser', 'door' => 'sofort', 'route' => 'energy' ];
		}

		if ( 'leadgenerierung' === $dossier && ! hu_is_b2b_campaign_article( $slug ) ) {
			return [ 'mode' => 'leser', 'door' => 'marktcheck', 'route' => 'energy' ];
		}

		if ( 'tracking' === $dossier ) {
			return [ 'mode' => 'leser', 'door' => 'tracking', 'route' => 'tracking' ];
		}

		return [ 'mode' => 'leser', 'door' => 'projekt', 'route' => '' ];
	}

	if ( hu_is_tracking_route_context() ) {
		return [ 'mode' => 'voll', 'door' => 'tracking', 'route' => 'tracking' ];
	}

	if ( function_exists( 'nexus_is_agency_nav_context' ) && nexus_is_agency_nav_context() ) {
		return [ 'mode' => 'voll', 'door' => 'aufgabe', 'route' => 'whitelabel' ];
	}

	// Seit 2026-10-23 Kompetenzbeleg fuer alle Wege, nicht mehr Eingang in den
	// Solar-Trichter: Kopf fuehrt zur Projektanfrage. Der Marktcheck bleibt als
	// leiser Link im Abschluss der Seite.
	if ( is_page( [ 'case-study-solar-leadgenerierung', 'e3-new-energy' ] ) || is_page_template( 'page-case-study-solar.php' ) ) {
		return [ 'mode' => 'voll', 'door' => 'projekt', 'route' => '' ];
	}

	if ( function_exists( 'hu_get_solar_cluster_link_map' ) && is_page( array_keys( hu_get_solar_cluster_link_map() ) ) ) {
		return [ 'mode' => 'voll', 'door' => 'marktcheck', 'route' => 'energy' ];
	}

	// Startseite: ein Hauptziel. Die Projektanfrage fuehrt im Kopf; die
	// Ersteinschaetzung steht als Auffangnetz unter den Preisen und im
	// Abschluss (Entscheidung 22.10.2026).
	if ( is_front_page() ) {
		return [ 'mode' => 'voll', 'door' => 'projekt', 'route' => 'freelancer' ];
	}

	return [ 'mode' => 'voll', 'door' => 'projekt', 'route' => '' ];
}

/**
 * Section links and intake for offer pages. Only the header uses this map.
 * Keep footer doors and the saved WordPress menu independent.
 */
function hu_offer_header() {
	if ( is_front_page() || ! is_page() ) {
		return [];
	}

	$offers = [
		'wordpress-wartung' => [
			'short' => 'Wartung',
			'focus' => 'wartung',
			'links' => [ 'preis' => 'Pakete & Preise', 'blindes-feld' => 'Prüfung', 'bericht' => 'Bericht', 'zusage' => 'Zusage', 'fragen' => 'FAQ' ],
		],
		'ga4-tracking-setup' => [
			'short' => 'Tracking',
			'focus' => 'tracking',
			'links' => [ 'diagnose' => 'Diagnose', 'umfang' => 'Umfang', 'architektur' => 'Technik', 'pruefung' => 'Abnahme', 'angebot' => 'Preise', 'faq' => 'FAQ' ],
		],
		'wordpress-website-erstellen-lassen' => [
			'short' => 'Website',
			'focus' => 'website',
			'links' => [ 'unterschied' => 'System', 'beleg' => 'Beispiel', 'angebot' => 'Preis & Umfang', 'zeit' => 'Ablauf', 'fragen' => 'FAQ' ],
		],
		'wordpress-website-uebernehmen' => [
			'short' => 'Übernahme',
			'focus' => 'takeover',
			'links' => [ 'beleg' => 'Beispiel', 'uebernahme-check' => 'Check', 'weiterentwicklung' => 'Ausbau', 'voraussetzungen' => 'Voraussetzungen' ],
		],
		'woocommerce-agentur-hannover' => [
			'short' => 'Shop',
			'focus' => 'woocommerce',
			'links' => [ 'ausgangslagen' => 'Einstieg', 'strecke' => 'Kaufweg', 'beweis' => 'Ergebnis', 'angebot' => 'Preise', 'fragen' => 'FAQ' ],
		],
		'landingpage-erstellen-lassen' => [
			'short' => 'Landingpage',
			'focus' => '#anfrage',
			'links' => [ 'beispiel' => 'Beispiel', 'umfang' => 'Umfang', 'abnahme' => 'Abnahme', 'ablauf' => 'Ablauf', 'fragen' => 'FAQ' ],
		],
		'conversion-optimierung' => [
			'short' => 'Analyse',
			'focus' => 'conversion',
			'links' => [ 'anlass' => 'Anlass', 'strecke' => 'Kundenweg', 'analyse' => 'Analyse', 'beleg' => 'Beispiel', 'fragen' => 'FAQ' ],
		],
		'technisches-seo-wordpress' => [
			'short' => 'SEO',
			'focus' => 'seo',
			'links' => [ 'pruefumfang' => 'Prüfumfang', 'ki-suche' => 'KI-Suche', 'abnahme' => 'Abnahme', 'arbeitsbeispiel' => 'Beispiel', 'abgrenzung' => 'Eignung' ],
		],
		'wordpress-agentur-hannover' => [
			'short' => 'Projekt',
			'focus' => '',
			'links' => [ 'belege' => 'Beleg', 'vergleich' => 'Vergleich', 'zusammenarbeit' => 'Leistung', 'woocommerce' => 'Shop', 'hannover' => 'Hannover', 'faq' => 'FAQ' ],
		],
		'webdesign-hannover' => [
			'short' => 'Website',
			'focus' => 'website',
			'links' => [ 'kundenweg' => 'Kundenweg', 'domdar' => 'Shop', 'arbeiten' => 'Projekte', 'ablauf' => 'Ablauf', 'kosten' => 'Kosten', 'fragen' => 'FAQ' ],
		],
		'performance-marketing' => [
			'short' => 'Betreuung',
			'focus' => 'kampagnen',
			'links' => [ 'beleg' => 'Beleg', 'betreuung' => 'Umfang & Preis', 'ablauf' => '90 Tage', 'vergleich' => 'Vergleich', 'fragen' => 'FAQ' ],
		],
		'meta-ads-solar-betreuung' => [
			'short' => 'Betreuung',
			'focus' => 'meta_ads_betreuung',
			'links' => [ 'bericht' => 'Bericht', 'zusammenarbeit' => 'Betreuung', 'fall' => 'Ergebnis', 'uebergabe' => 'Übergabe' ],
		],
		'online-marketing-freelancer' => [
			'short' => 'Betreuung',
			'focus' => 'kampagnen',
			'links' => [ 'umfang' => 'Umfang & Preis', 'grenzen' => 'Grenzen', 'vergleich' => 'Vergleich', 'start' => 'Start', 'beleg' => 'Beleg', 'fragen' => 'FAQ' ],
		],
		'server-side-tracking-b2b' => [
			'short' => 'Tracking',
			'focus' => '#anfrage',
			'links' => [ 'umfang' => 'Umfang', 'pruefung' => 'Abnahme', 'pakete' => 'Preise', 'vertiefung' => 'Technik', 'faq' => 'FAQ', 'anfrage' => 'Anfrage' ],
		],
	];

	foreach ( $offers as $slug => $offer ) {
		if ( ! is_page( $slug ) ) {
			continue;
		}

		$focus = $offer['focus'];
		$url   = hu_get_commercial_route_map()['project_request'];
		if ( '#anfrage' === $focus ) {
			$url = $focus;
		} elseif ( '' !== $focus ) {
			$url = hu_get_contact_intake_url( 'conversion' === $focus ? 'analysis' : 'project', $focus );
		}

		$actions = [
			'wordpress-website-erstellen-lassen' => [
				'unterschied' => 'website_offer_chapter_system',
				'beleg'       => 'website_offer_chapter_proof',
				'angebot'     => 'website_offer_chapter_scope',
			],
			'server-side-tracking-b2b' => [
				'umfang' => 'toc_scope', 'pruefung' => 'toc_acceptance', 'pakete' => 'toc_packages',
				'vertiefung' => 'toc_details', 'faq' => 'toc_faq', 'anfrage' => 'toc_form',
			],
		];
		$prefix = 'wordpress-agentur-hannover' === $slug ? 'toc_agentur_' : 'toc_';
		$links  = [];
		foreach ( $offer['links'] as $id => $label ) {
			$links[] = [
				'label'    => $label,
				'url'      => '#' . $id,
				'track'    => $actions[ $slug ][ $id ] ?? $prefix . $id,
				'category' => 'server-side-tracking-b2b' === $slug ? 'server_side_tracking_b2b' : 'navigation',
			];
		}

		return [
			'links' => $links,
			'door'  => [ 'short' => $offer['short'], 'label' => $offer['short'] . ' anfragen', 'url' => $url ],
		];
	}

	return [];
}
