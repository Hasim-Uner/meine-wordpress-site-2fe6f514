<?php
/**
 * NEXUS SEO Meta & Indexierungssteuerung
 *
 * Pluginlose Eigenimplementierung fuer Title, Description, OG Tags,
 * Twitter Card, Canonical und Robots.
 *
 * Legacy: Liest noch vorhandene rank_math_* Post-Meta als Fallback,
 * falls ACF-Felder leer sind. Neue Inhalte nutzen ausschliesslich ACF.
 *
 * [SEO] inc/seo-meta: OG-Bild Override, Indexierungs-Logik
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_head', 'hu_seo_meta_tags', 1 );

/**
 * Silence the WordPress core robots tag.
 *
 * Ohne diesen Filter stehen zwei <meta name="robots"> im Head: einer vom Core
 * (max-image-preview:large) und einer aus hu_seo_meta_tags(). Suchmaschinen
 * fuehren beide zusammen, es ist also nicht schaedlich — aber es widerspricht
 * der Zusage in docs/architecture/LIVE_STATUS.md, dass das Theme die zentrale
 * Quelle fuer Robots ist, und macht die Diagnose im Quelltext unnoetig schwer.
 *
 * Bewusst diese Richtung: Der Theme-Tag bleibt die autoritative Ausgabe. Wuerde
 * man stattdessen den Theme-Tag entfernen und die Direktiven ueber wp_robots
 * ausspielen, haetten noindex-Routen keinen Schutz mehr, sobald der Filter
 * einmal nicht greift. So faellt der Fehlerfall auf den heutigen Zustand
 * zurueck (zwei Tags), nicht auf einen indexierbaren Dashboard-Pfad.
 *
 * Nebenwirkung: Direktiven, die Plugins ueber wp_robots ergaenzen wuerden,
 * entfallen. Das Repo faehrt bewusst ohne SEO-Plugin.
 *
 * @return array<string, mixed>
 */
function hu_silence_core_robots_tag() {
	return [];
}
add_filter( 'wp_robots', 'hu_silence_core_robots_tag', 99 );

add_filter( 'pre_get_document_title', 'hu_pre_get_document_title_override' );
add_filter( 'document_title_parts', 'hu_document_title_overrides' );

/**
 * Return the enforced homepage SEO title.
 *
 * @return string
 */
function hu_get_homepage_title() {
	// Primärer Query-Owner "wordpress freelancer hannover" vorn im Title; H1 bleibt nutzenorientiert ohne Ortsnamen.
	return (string) apply_filters(
		'hu_homepage_seo_title',
		'WordPress Freelancer Hannover: Websites & Tracking | Haşim Üner'
	);
}

/**
 * Homepage and direct Freelancer query ownership were consolidated at /.
 *
 * @return string
 */
function hu_get_homepage_description() {
	return (string) apply_filters(
		'hu_homepage_seo_description',
		sprintf(
			'WordPress-Websites, die Anfragen bringen, mit Messung bis zur Quelle. Festpreise ab %s netto, Antwort in %s. Aus Pattensen bei Hannover.',
			hu_freelancer_website_price(),
			hu_response_promise( 'badge' )
		)
	);
}

/**
 * Return the enforced blog index SEO title.
 *
 * @return string
 */
function hu_get_blog_archive_title() {
	$paged = max( 1, (int) get_query_var( 'paged', 1 ) );
	$title = $paged > 1
		? sprintf( 'Blog — Seite %d: WordPress, Tracking, SEO & Conversion | Haşim Üner', $paged )
		: 'Blog: WordPress, Tracking, SEO & Conversion | Haşim Üner';

	return (string) apply_filters( 'hu_blog_archive_seo_title', $title, $paged );
}

/**
 * Return the enforced blog index SEO description.
 *
 * @return string
 */
function hu_get_blog_archive_description() {
	$paged       = max( 1, (int) get_query_var( 'paged', 1 ) );
	$description = $paged > 1
		? sprintf( 'Seite %d im Blog-Archiv: weitere Analysen zu WordPress, technischem SEO, Tracking, Conversion und dokumentierter Projektarbeit.', $paged )
		: 'Analysen zu WordPress, technischem SEO, Tracking, Conversion und Leadökonomie. Dazu technische Praxis, Messmethoden und dokumentierte Projektarbeit.';

	return (string) apply_filters( 'hu_blog_archive_seo_description', $description, $paged );
}

/**
 * Identify each blog archive page without copying request/tracking parameters.
 *
 * @return string
 */
function hu_get_blog_archive_canonical_url() {
	global $wp_rewrite;

	$blog_page_id = (int) get_option( 'page_for_posts' );
	$blog_url     = $blog_page_id ? get_permalink( $blog_page_id ) : false;
	$blog_url     = $blog_url ? $blog_url : home_url( '/blog/' );
	$paged        = max( 1, (int) get_query_var( 'paged', 1 ) );

	if ( 1 === $paged ) {
		return $blog_url;
	}

	if ( ! $wp_rewrite->using_permalinks() ) {
		return add_query_arg( 'paged', $paged, $blog_url );
	}

	return user_trailingslashit( trailingslashit( $blog_url ) . $wp_rewrite->pagination_base . '/' . $paged, 'paged' );
}

/**
 * Return SEO defaults for public category archives.
 *
 * @return array<string, array<string, string>>
 */
function hu_get_category_archive_seo_map() {
	return (array) apply_filters(
		'hu_category_archive_seo_map',
		[
			'solar-waermepumpen-anfrage-systeme' => [
				'title'       => 'Solar & SHK Anfragesysteme | Haşim Üner',
				'description' => 'Analysen zu eigenen Anfragesystemen für Solar-/SHK-Betriebe: Portal-Leads, Marktcheck, Lead-Qualität, Tracking und Conversion statt gemieteter Nachfrage.',
			],
			'sichtbarkeit-daten-conversion' => [
				'title'       => 'Sichtbarkeit, Daten & Conversion | Haşim Üner',
				'description' => 'SEO, Tracking, Core Web Vitals und CRO für Anfragesysteme: wie Sichtbarkeit belastbare Daten liefert und aus Traffic qualifizierte Anfragen entstehen.',
			],
			'wordpress-growth-agentur' => [
				'title'       => 'WordPress-Systeme & Anfrage-Architektur | Haşim Üner',
				'description' => 'WordPress als technische Basis für Anfragesysteme: Struktur, SEO, Performance, Tracking und CRO in der richtigen Reihenfolge.',
			],
			'markteinordnung' => [
				'title'       => 'Lead-Portal Markteinordnung | Haşim Üner',
				'description' => 'Schonungslose Einordnung von Lead-Portalen, Kostenlogik und Nachfrage-Miete für Solar- und SHK-Betriebe mit Fokus auf CPO statt CPL.',
			],
			'owned-leads' => [
				'title'       => 'Owned Leads statt Portal-Leads | Haşim Üner',
				'description' => 'Beiträge zu eigener Leadgenerierung, First-Party-Daten und Nachfrage-Infrastruktur: weniger Portal-Abhängigkeit, mehr Kontrolle über Anfragequalität.',
			],
			'seo' => [
				'title'       => 'Technisches SEO für Anfragesysteme | Haşim Üner',
				'description' => 'Technisches SEO für Anfragesysteme: Struktur, Indexierung, Content-Architektur und interne Links als Fundament für qualifizierte Anfragen.',
			],
			'tracking' => [
				'title'       => 'Tracking & Analytics für Anfragesysteme | Haşim Üner',
				'description' => 'GA4, Server-Side Tracking, Consent und CRM-Rückführung für Anfragesysteme: Daten, die Budgetsteuerung und Conversion-Lernen ermöglichen.',
			],
			'cro' => [
				'title'       => 'CRO & UX für qualifizierte Anfragen | Haşim Üner',
				'description' => 'Conversion-Optimierung für Anfragesysteme: Angebotslogik, Reibungsverluste, Proof, Formulare und klare nächste Schritte für qualifizierte Anfragen.',
			],
			'wordpress-performance' => [
				'title'       => 'WordPress Performance & CWV | Haşim Üner',
				'description' => 'WordPress Performance, Core Web Vitals, Hosting und Frontend-Bloat: Ladezeit als SEO-, Ads- und Conversion-Hebel für Anfragesysteme.',
			],
			'strategie' => [
				'title'       => 'Strategie für eigene Anfragesysteme | Haşim Üner',
				'description' => 'Strategische Beiträge zu eigenen Anfragesystemen: Zielmarkt, Angebot, Funnel-Logik, Budgetsteuerung und Priorisierung vor der Umsetzung.',
			],
		]
	);
}

/**
 * Resolve the effective SEO title and description for a category archive.
 *
 * @param WP_Term|null $term Category term.
 * @return array{title: string, description: string}
 */
function hu_get_category_archive_seo( $term = null ) {
	if ( null === $term ) {
		$term = get_queried_object();
	}

	if ( ! ( $term instanceof WP_Term ) || 'category' !== $term->taxonomy ) {
		return [
			'title'       => '',
			'description' => '',
		];
	}

	$map = hu_get_category_archive_seo_map();

	if ( ! empty( $map[ $term->slug ] ) && is_array( $map[ $term->slug ] ) ) {
		return [
			'title'       => isset( $map[ $term->slug ]['title'] ) ? trim( wp_strip_all_tags( (string) $map[ $term->slug ]['title'] ) ) : '',
			'description' => isset( $map[ $term->slug ]['description'] ) ? trim( wp_strip_all_tags( (string) $map[ $term->slug ]['description'] ) ) : '',
		];
	}

	$term_name        = trim( wp_strip_all_tags( (string) $term->name ) );
	$term_description = trim( wp_strip_all_tags( (string) $term->description ) );

	return [
		'title'       => hu_build_compact_branded_title( $term_name . ' Blog' ),
		'description' => '' !== $term_description
			? wp_trim_words( $term_description, 24, '…' )
			: sprintf( 'Analysen und Einordnungen zu %s: Sichtbarkeit, Daten, Conversion und eigene Anfragesysteme.', $term_name ),
	];
}

/**
 * Return forced SEO overrides for singular pages that must ignore legacy DB meta.
 *
 * @return array<string, array<string, string>>
 */
function hu_get_forced_singular_seo_map() {
	$e3_cpl_reduction = function_exists( 'hu_e3_metric' ) ? hu_e3_metric( 'cpl_reduction', 'display', 'über 85 %' ) : 'über 85 %';
	$e3_cpl_before    = function_exists( 'hu_e3_metric' ) ? hu_e3_metric( 'cpl_before', 'display', '150 €' ) : '150 €';
	$e3_cpl_after     = function_exists( 'hu_e3_metric' ) ? hu_e3_metric( 'cpl_after', 'display', '22 €' ) : '22 €';
	$tracking_setup_price = hu_tracking_price( 'standard', 'setup' );

	return (array) apply_filters(
		'hu_forced_singular_seo_map',
		[
			// Eindeutige Meta-Descriptions für Seiten/Beiträge, die sonst ohne
			// bzw. mit doppelter Description ausgeliefert wurden (Semrush Site
			// Audit 2026-07-08). Nur 'description' gesetzt: Titel bleiben unberührt.
			'owned-leads-statt-ad-miete' => [
				'description' => 'Von gemieteter Reichweite zum eigenen B2B-Anfrageweg. Prüfen Sie, welche Kundendaten, Konten und Kontaktwege nach einer Kampagne bei Ihnen bleiben.',
			],
			'meta-ads-fuer-b2b' => [
				'description' => 'Fünf Kampagnenstrukturen für B2B-Anfragen mit Meta Ads. Dazu die Voraussetzungen für sauberes Tracking und die Auswertung qualifizierter Leads.',
			],
			'wordpress-seo-keine-anfragen' => [
				'description' => 'Sichtbarkeit ohne Anfragen? Finden Sie sieben typische Brüche zwischen Suchintention, Landingpage, Formular, Tracking und Vertriebsübergabe.',
			],
			'kontakt' => [
				'title'       => hu_get_contact_offer_title(),
				'description' => hu_get_contact_offer_description(),
			],
			'kontaktiere-mich' => [
				'title'       => hu_get_contact_offer_title(),
				'description' => hu_get_contact_offer_description(),
			],
			'hasim-uener' => [
				'title'       => 'Über mich: Haşim Üner | WordPress-Entwickler',
				'description' => 'Ihre Website führt Gespräche, bei denen Sie nicht dabei sind. Wie Haşim Üner Websites baut, die gut kommunizieren und zeigen, was aus Anfragen wird.',
			],
			'wordpress-agentur-hannover' => [
				'title'       => 'WordPress Agentur Hannover: Entwicklung, Relaunch & Wartung',
				'description' => hu_get_agentur_meta_description(),
			],
			// Seiten sind noindex, sitemap-excluded oder geschuetzte 301-Einstiege,
			// daher keine oeffentlichen Meta-Signale mehr.
			'wordpress-agentur' => [
				'title'       => 'WordPress Agentur Hannover: SEO, Tracking & CRO',
				'description' => sprintf( 'WordPress Agentur Hannover für messbare B2B-Anfragen: technisches SEO, Server-Side Tracking, CRO. Erst Projektprüfung, dann Umsetzung. CPL-Case: %s → %s.', $e3_cpl_before, $e3_cpl_after ),
			],
			'wordpress-website-uebernehmen' => [
				'title'       => 'WordPress-Website übernehmen & weiterentwickeln | Haşim Üner',
				'description' => sprintf( 'Bestehende WordPress-Website übernehmen und weiterentwickeln: Übernahme-Check für %s netto mit schriftlichem Befund, Prioritäten und Festpreis.', hu_freelancer_takeover_check_price() ),
			],
			'webdesign-hannover' => [
				'title'       => 'Webdesign Hannover – Gestaltung und Relaunch | Haşim Üner',
				'description' => 'Webdesigner aus Pattensen bei Hannover. Sehen Sie an echten Projekten, wie ich Inhalte ordne und Ihre WordPress-Website für Handy und Desktop gestalte.',
			],
			'woocommerce-agentur-hannover' => [
				'title'       => 'WooCommerce Agentur Hannover: Shop bauen & optimieren',
				'description' => sprintf( 'WooCommerce-Shops aus der Region Hannover: schnell, sauber gemessen, auf Ihren Namen. Neuer Shop, Relaunch oder Übernahme-Check ab %s netto.', hu_freelancer_takeover_check_price() ),
			],
			'wordpress-wartung' => [
				'title'       => sprintf( 'WordPress-Wartung mit Anfrage-Test | ab %s/Monat', hu_maintenance_price() ),
				'description' => sprintf( 'WordPress-Wartung ab %s netto im Monat. Mit Updates, Backups und echter Testanfrage inklusive Prüfung von Zustellung und Tracking. Monatlich kündbar.', hu_maintenance_price() ),
			],
			'meta-ads-solar-betreuung' => [
				'title'       => 'Meta Ads für PV-Betriebe übernehmen und betreuen | Haşim Üner',
				'description' => 'Haşim Üner übernimmt laufende Facebook- und Instagram-Kampagnen von PV-Betrieben und prüft mit dem Vertrieb, welche Anfragen zu Beratungsterminen führen.',
			],
			'technisches-seo-wordpress' => [
				'title'       => 'Technisches WordPress-SEO: Befund & Korrektur | Haşim Üner',
				'description' => sprintf( 'Technisches SEO für bestehende WordPress-Websites: SEO-Befund für %s netto zu Indexierung, Vorlagen und Ladezeit, danach Korrekturen zum Festpreis.', hu_seo_finding_price() ),
			],
			'referenzen' => [
				'title'       => 'WordPress-Referenzen und Projekte | Haşim Üner',
				'description' => 'WordPress-Projekte mit Ausgangslage, eigenem Beitrag und öffentlich prüfbaren Websites: Weiterentwicklung, Informationsarchitektur, Tracking und CRM.',
			],
			'ergebnisse' => [
				'title'       => 'WordPress-Projekte & Ergebnisse | Haşim Üner',
				'description' => 'WordPress-Arbeiten mit konkretem Umsetzungsumfang, eine technische Projektgeschichte, ein eingeordneter Solar-Fall und ein Übergabemuster für Agenturen.',
			],
			'case-studies-e-commerce' => [
				'title'       => 'WordPress-Projekte & Ergebnisse | Haşim Üner',
				'description' => 'WordPress-Arbeiten mit konkretem Umsetzungsumfang, eine technische Projektgeschichte, ein eingeordneter Solar-Fall und ein Übergabemuster für Agenturen.',
			],
			'case-studies' => [
				'title'       => 'WordPress-Projekte & Ergebnisse | Haşim Üner',
				'description' => 'WordPress-Arbeiten mit konkretem Umsetzungsumfang, eine technische Projektgeschichte, ein eingeordneter Solar-Fall und ein Übergabemuster für Agenturen.',
			],
			'case-study-solar-leadgenerierung' => [
				'title'       => hu_get_e3_methodology_case_title(),
				'description' => hu_get_e3_methodology_case_description(),
			],
			'e3-new-energy' => [
				'title'       => hu_get_e3_methodology_case_title(),
				'description' => hu_get_e3_methodology_case_description(),
			],
			'case-e3' => [
				'title'       => hu_get_e3_methodology_case_title(),
				'description' => hu_get_e3_methodology_case_description(),
			],
			// 'wordpress-wartung-hannover' + 'wordpress-seo-hannover' + 'ki-integration-wordpress' entfernt:
			// alte Service-Slugs bleiben noindex/sitemap-excluded, aber ohne erzwungene 301-Pflicht;
			// /ki-integration-wordpress/ ist noindex. Keine eigenstaendigen SEO-Signale mehr noetig.
			// Title und Description sprechen die Kaufentscheidung an, nicht die
			// Kategorie: "selbst generieren statt kaufen" ist die Frage, mit der
			// ein Betrieb sucht. Die beiden Preise stehen in der Description,
			// weil sie vorqualifizieren — wer den fünfstelligen Aufbau nicht plant,
			// klickt erst gar nicht, und das ist erwuenscht.
			'solar-waermepumpen-leadgenerierung' => [
				'title'       => 'Photovoltaik-Anfragen selbst generieren statt Leads kaufen',
				'description' => sprintf(
					'Anfragesystem für Photovoltaik und Wärmepumpe: eigene Anfragen, Vorqualifizierung, CRM und Server-Side-Tracking. Aufbau ab %s, Marktcheck %s.',
					hu_seo_price_display( 'foundation_price_standard', HU_FOUNDATION_PRICE_STANDARD ),
					hu_marketcheck_price()
				),
			],
			'website-fuer-solar-und-waermepumpen-anbieter' => [
				'title'       => 'Leadgenerierung Photovoltaik & Wärmepumpe ohne Portale',
				'description' => sprintf( 'Leadgenerierung für Photovoltaik und Wärmepumpe: eigene qualifizierte Anfragen statt geteilter Portal-Leads. Marktcheck plus Case Study: %s weniger CPL.', $e3_cpl_reduction ),
			],
			'solar-leads-kaufen-alternative' => [
				'title'       => 'Photovoltaik & Solar Leads kaufen? Alternative ohne Portale',
				'description' => 'Vergleichen Sie gekaufte Solar-Leads und eigene Anfragen von der Vorqualifizierung bis zum Auftrag. Prüfen Sie Übergabe, Vertriebsaufwand und Kosten.',
			],
			'waermepumpen-leads' => [
				'title'       => 'Wärmepumpen Leads kaufen? Alternative ohne Portale',
				'description' => sprintf( 'Wärmepumpen-Leads kaufen oder eigene Anfragen aufbauen? Portal-Leads gehen an mehrere Betriebe und schließen selten ab. Case Study: %s weniger CPL.', $e3_cpl_reduction ),
			],
			// Query-Owner "landingpage erstellen lassen" (docs/seo/query-ownership.csv).
			// Preis aus dem Kanon, damit Snippet und Seite denselben Betrag nennen.
			'landingpage-erstellen-lassen' => [
				'title'       => 'Landingpage erstellen lassen: Festpreis mit Text & Messung',
				'description' => sprintf( 'Landingpage erstellen lassen für %s: Konzept, Text, WordPress und Formular. Seiten-Conversion, Einstiegsseite und verfügbare Kampagnenparameter.', hu_landingpage_price( true ) ),
			],
			// Query-Owner "wordpress website erstellen lassen" (docs/seo/query-ownership.csv).
			// Preis und Seitenzahl aus dem Kanon, damit Snippet und Seite denselben
			// Umfang nennen. Der Relaunch ist ein Block der Seite, nicht ihr Fokus;
			// "website relaunch" gehoert dem Beitrag /website-relaunch/.
			'wordpress-website-erstellen-lassen' => [
				'title'       => sprintf( 'WordPress-Website erstellen lassen ab %s | Haşim Üner', hu_freelancer_website_price() ),
				'description' => sprintf( 'WordPress-Website ab %s: technisches SEO, geprüfte Anfrage-Strecke und Daten-Cockpit inklusive. Umfang wählen, Preis und Bauzeit sofort sehen.', hu_freelancer_website_price( true ) ),
			],
			// Query-Owner "conversion optimierung b2b" (docs/seo/query-ownership.csv).
			// Die Dauer der Analyse kommt aus dem Kanon, damit Snippet und Seite
			// dieselbe Zahl nennen.
			'conversion-optimierung' => [
				'title'       => 'Conversion-Optimierung B2B: mehr Anfragen | Haşim Üner',
				'description' => sprintf( 'Conversion-Optimierung für B2B-Websites mit wenig Traffic: schriftlicher Befund der Anfragestrecke in %d Werktagen, danach Umsetzung zu festen Preisen.', (int) hu_diagnose_canon()['primary_days'] ),
			],
			'ga4-tracking-setup' => [
				'title'       => sprintf( 'Conversion Tracking einrichten lassen: GA4 & Ads für %s', hu_tracking_price( 'measurement', 'setup' ) ),
				'description' => sprintf(
					'GA4 Tracking Setup für B2B-Websites: Messplan, GTM, Consent Mode v2, Google Ads & Abnahmeprotokoll. Festpreis %1$s netto (Server-Side ab %2$s).',
					hu_tracking_price( 'measurement', 'setup' ),
					hu_tracking_price( 'standard', 'setup' )
				),
			],
			'glossar' => [
				'title'       => 'Glossar: WordPress, SEO & Tracking erklärt | Haşim Üner',
				'description' => 'Glossar für WordPress, SEO, Tracking und Conversion: kurze Begriffserklärungen und Beispiele aus der Website-Praxis.',
			],
			// Seit 2026-10-30: Title auf die Kaufformulierung ("einrichten
			// lassen") plus Festpreis, weil die Search Console vor allem
			// Einrichtungs-, Kosten- und Anbieter-Queries zeigt ("server side
			// tracking agentur", "… einrichtung", "… kosten"). Die Description
			// trägt Anbieterform, Consent und die nächste Stufe.
			'server-side-tracking-b2b' => [
				'title'       => sprintf( 'Server-Side Tracking einrichten lassen | %s Festpreis', $tracking_setup_price ),
				'description' => sprintf( 'Server-Side Tracking vom Freelancer: Server-GTM auf eigener Subdomain, Consent-Gate, DSGVO-Doku und Paralleltest. %1$s netto, mit Meta CAPI %2$s.', $tracking_setup_price, hu_tracking_price( 'pro', 'setup' ) ),
			],
			// Informationaler Supporting-Artikel. Der Kaufintent und die Anbieter-
			// Queries bleiben beim Owner /server-side-tracking-b2b/.
			'server-side-tracking-gtm' => [
				'title'       => 'Server-Side Tracking mit GTM: Architektur & Paralleltest',
				'description' => 'So arbeiten Web-GTM und Server-GTM zusammen. Prüfen Sie im Paralleltest, welche Events ankommen, wie Consent greift und wo Duplikate entstehen.',
			],
			'wordpress-ttfb-google-ads-ladezeit' => [
				'title'       => 'WordPress TTFB messen & optimieren: Was für Google Ads zählt',
				'description' => 'So messen Sie die Server-Antwortzeit in WordPress, finden Engpässe bei Cache und Hosting und ordnen TTFB für Google Ads und den Qualitätsfaktor ein.',
			],
			'core-web-vitals-wachstum-seo-und-roas' => [
				'title'       => 'Core Web Vitals in WordPress: LCP, INP & CLS optimieren',
				'description' => 'So messen Sie Ladezeit, Reaktionsfähigkeit und Layoutstabilität in WordPress mit Feld- und Labordaten und prüfen, welche Optimierung wirkt.',
			],
			// GSC, 90 Tage (02.09.–02.12.2026): 873 Impressionen, 0 Klicks insgesamt.
			// "pv termine b2b": 91 Impressionen auf Ø-Position 3,3, 0 Klicks.
			// 90 Tage bis 05.08.2026: 148 Impressionen auf Pos. 7,95, ebenfalls ohne Klick.
			// Das Snippet greift den Kauf-Intent auf und verspricht eine Qualitätsprüfung
			// wie bei den Einordnungen zu Checkfox und Aroundhome.
			// Zuständig nur für Gewerbe-PV. "Photovoltaik Leads" gehört der Solar-Money-Page.
			'b2b-solar-leads' => [
				'title'       => 'PV-Termine B2B kaufen: Qualität prüfen, Alternative kennen',
				'description' => 'Gekaufte Gewerbe-PV-Termine prüfen: welche Angaben vorab vorliegen müssen, woran schwache Termine erkennbar sind und wann ein eigener Anfrageweg trägt.',
			],
			'solar-leads-kosten-studie' => [
				'title'       => 'Solar-Leads Kosten: CPL & Kosten pro Auftrag',
				'description' => 'Solar-Leads-Kosten mit eigenen Zahlen berechnen: CPL, Abschlussquote, Vertriebszeit und Gesamtkosten für Photovoltaik- und Wärmepumpen-Anfragen.',
			],
			// Groesste ungenutzte Chance der Domain: 315 Impressionen auf Pos. 8,4
			// (GSC 28d 2026-07-30) bei 1 Klick. Der alte Titel stellte die Query nur
			// als Frage zurueck und setzte "fuer Betriebe" als Filter davor — beides
			// ohne Klickgrund. Jetzt vorn die Query, dann das Versprechen (Erfahrungen,
			// Kosten), die Zielgruppe am Ende. Dass die Zielgruppe bleibt, ist Absicht:
			// CPC 3,24–6,63 € im Checkfox-Cluster gegen 0,51 € bei Aroundhome zeigt,
			// dass hier das kommerzielle Publikum sucht, nicht das Verbraucher-Volumen.
			// Ueberschreibt den Seeder-Wert aus blog-provider-posts.php, ohne die
			// Seed-Version zu heben — ein Bump wuerde Live-Inhalte ueberschreiben.
			'checkfox-solar-waermepumpe-einordnung' => [
				'title'       => 'Checkfox seriös? Erfahrungen & Kosten für Solar-Betriebe',
				'description' => 'Was steht im Checkfox-Vertrag? Prüfen Sie als Solar- oder Wärmepumpenbetrieb Verteilung, Reklamationsregeln und Kosten pro gewonnenem Auftrag.',
			],
			// GSC 90 Tage (02.09.–02.12.2026), Erfahrungs-Queries ohne Klicks:
			// "aroundhome erfahrungen handwerker" (83 Impressionen, Pos. 11,8),
			// "aroundhome solar erfahrungen" (37), "aroundhome erfahrung" (33)
			// und "aroundhome erfahrungen" (23). "Erfahrungen" fehlte im Titel.
			// Die Hauptquery "aroundhome kosten" (395 Impressionen, Pos. 6,7) bleibt vorn.
			'aroundhome-solar-einordnung' => [
				'title'       => 'Aroundhome Kosten & Erfahrungen für Handwerker im Check',
				'description' => 'Was kostet Aroundhome für Solar- und SHK-Betriebe wirklich? Erfahrungen einordnen, 4 Vertragsfragen prüfen und Kosten pro Auftrag selbst berechnen.',
			],
			'wattfox-solar-leads-einordnung' => [
				'title'       => 'Wattfox Erfahrungen für Solarteure: Lead-Kosten & Verteilung',
				'description' => 'Wattfox für Solarteure eingeordnet: Prüfen Sie, wie Anfragen verteilt werden, welche Konditionen im Vertrag stehen und was ein gewonnener Auftrag kostet.',
			],
			'daa-photovoltaik-leads-einordnung' => [
				'title'       => 'DAA Photovoltaik-Leads: Kosten, Qualität & Verteilung',
				'description' => 'DAA-Leads für Solarteure eingeordnet: Was die PV-Spezialisierung bringt und wie Sie Vorqualifizierung, Verteilung und Kosten pro Auftrag prüfen.',
			],
			'leadfluss-pv-leads-einordnung' => [
				'title'       => 'Leadfluss für Solarteure: Video, Anfragen & Datenzugriff',
				'description' => 'Wie Leadfluss mit regionalen Videos Anfragen gewinnt und was Solarteure zu Werbekonto, Landingpage und Kundendaten vorab klären sollten.',
			],
			'design-ist-mehr-als-aesthetik' => [
				'description' => 'Wie Form den Blick lenkt, Orientierung schafft und Entscheidungen prägt. Ein Essay über Ästhetik und Funktion im Design von Websites und Interfaces.',
			],
			// Die Agenturseite hat keine Editor-Copy (Template-Route mit leerem
			// post_content), lieferte also bis hierher weder Title noch
			// Description. Beide stehen jetzt hier, weil die Route indexierbar
			// ist. Zielgruppe und Ansprache folgen der Whitelabel-Ausnahme in
			// docs/standards/BRAND_AND_COPY.md: Agenturen, „ihr/euch“,
			// sichtbar immer „White-Label“, Einstieg über das Erstprojekt.
			// GSC 90 Tage bis 2026-10-22: "seo white label" 78 Impressionen auf
			// Pos. 2,3 ohne Klick — der Title nannte SEO nicht. Technisches SEO
			// ist Teil des Lieferumfangs (Leistungsfeld Weiterentwicklung), Content-
			// und Link-SEO nicht; deshalb "technisches SEO", nicht "SEO".
			'whitelabel-retainer' => [
				'title'       => 'White-Label WordPress & Tracking für Agenturen',
				'description' => sprintf( 'White-Label für Agenturen: WordPress, technisches SEO, Tracking und CRM unter eurem Namen. Test-Sprint %1$s, Antwort %2$s.', hu_whitelabel_price( 'test_sprint' ), hu_response_promise_short() ),
			],
			// Die Stack-Seite trug „White-Label“ in Title UND Description und
			// zielte damit auf dasselbe Signal wie /whitelabel-retainer/. Zwei
			// Seiten, die um dieselbe Query konkurrieren, schwaechen beide. Der
			// Stack behaelt seinen eigentlichen Gegenstand — Infrastruktur und
			// Deployment —, der kontextuelle Link auf die Agentur-Route bleibt.
			//
			// Nur Title und Description wandern hierher: die sichtbare Copy der
			// Seite ist editor-/templateseitig und bleibt unangetastet.
		]
	);
}

/**
 * Resolve forced SEO overrides for the current singular object.
 *
 * @param int $post_id Post ID.
 * @return array<string, string>
 */
function hu_get_forced_singular_seo( $post_id = 0 ) {
	$post_id = (int) $post_id;

	if ( $post_id <= 0 ) {
		$post_id = (int) get_queried_object_id();
	}

	$slug = $post_id > 0 ? (string) get_post_field( 'post_name', $post_id ) : '';
	if ( $post_id <= 0 && function_exists( 'nexus_get_current_service_cluster_route_slug' ) ) {
		$slug = nexus_get_current_service_cluster_route_slug();
	}
	if ( '' === $slug ) {
		return [];
	}

	$map = hu_get_forced_singular_seo_map();

	if ( empty( $map[ $slug ] ) || ! is_array( $map[ $slug ] ) ) {
		return [];
	}

	return [
		'title'       => isset( $map[ $slug ]['title'] ) ? trim( wp_strip_all_tags( (string) $map[ $slug ]['title'] ) ) : '',
		'description' => isset( $map[ $slug ]['description'] ) ? trim( wp_strip_all_tags( (string) $map[ $slug ]['description'] ) ) : '',
	];
}

/**
 * Build a compact branded title that stays within SERP-safe bounds.
 *
 * @param string $title      Raw title value.
 * @param string $brand      Brand suffix.
 * @param int    $max_length Target maximum length.
 * @return string
 */
function hu_build_compact_branded_title( $title, $brand = 'Haşim Üner', $max_length = 60 ) {
	$title = trim( wp_strip_all_tags( (string) $title ) );
	$brand = trim( wp_strip_all_tags( hu_normalize_brand_text( (string) $brand ) ) );

	if ( '' === $title ) {
		return $brand;
	}

	$separator       = ' | ';
	$available_title = max( 15, (int) $max_length - mb_strlen( $separator . $brand ) );

	if ( mb_strlen( $title ) > $available_title ) {
		$title = mb_substr( $title, 0, $available_title );
		$space = mb_strrpos( $title, ' ' );

		if ( false !== $space ) {
			$title = mb_substr( $title, 0, $space );
		}

		$title = rtrim( $title, " \t\n\r\0\x0B|:-" );
	}

	return trim( $title ) . $separator . $brand;
}

/**
 * Return the enforced SEO title for single blog posts.
 *
 * @param int $post_id Current post ID.
 * @return string
 */
function hu_get_post_title_pattern( $post_id ) {
	$post_id = (int) $post_id;

	if ( $post_id <= 0 ) {
		return 'Haşim Üner';
	}

	return hu_build_compact_branded_title( get_the_title( $post_id ) );
}

/**
 * Determine whether a stored SEO string still contains unresolved token syntax.
 *
 * @param mixed $value Raw SEO value.
 * @return bool
 */
function hu_seo_value_has_tokens( $value ) {
	if ( ! is_string( $value ) || '' === trim( $value ) ) {
		return false;
	}

	return (bool) preg_match( '/%[a-z0-9_-]+%/i', $value );
}

/**
 * Read an SEO value from ACF first, then from legacy post meta.
 *
 * Legacy post meta (e.g. rank_math_title, rank_math_description) may still
 * exist in the database from a previous plugin installation. New content
 * should use ACF fields exclusively.
 *
 * @param int    $post_id          Post ID.
 * @param string $acf_field        ACF field name.
 * @param string $legacy_meta_key  Legacy post meta key (e.g. former plugin data).
 * @return string
 */
function hu_get_stored_seo_value( $post_id, $acf_field, $legacy_meta_key = '' ) {
	$post_id = (int) $post_id;

	if ( $post_id <= 0 ) {
		return '';
	}

	if ( function_exists( 'get_field' ) && $acf_field ) {
		$acf_value = get_field( $acf_field, $post_id );
		if ( is_string( $acf_value ) && '' !== trim( $acf_value ) ) {
			return trim( wp_strip_all_tags( $acf_value ) );
		}
	}

	if ( ! $legacy_meta_key ) {
		return '';
	}

	$legacy_value = get_post_meta( $post_id, $legacy_meta_key, true );
	if ( ! is_string( $legacy_value ) || '' === trim( $legacy_value ) ) {
		return '';
	}

	if ( hu_seo_value_has_tokens( $legacy_value ) ) {
		return '';
	}

	return trim( wp_strip_all_tags( $legacy_value ) );
}

/**
 * Resolve image metadata for social previews.
 *
 * @param string $url           Image URL.
 * @param int    $attachment_id Optional attachment ID.
 * @param string $size          WordPress image size.
 * @return array{url: string, width: int, height: int, type: string}
 */
function hu_get_social_image_meta( $url = '', $attachment_id = 0, $size = 'full' ) {
	$url           = is_string( $url ) ? trim( $url ) : '';
	$attachment_id = absint( $attachment_id );
	$image         = [
		'url'    => $url,
		'width'  => 0,
		'height' => 0,
		'type'   => '',
	];

	if ( $attachment_id > 0 ) {
		$src = wp_get_attachment_image_src( $attachment_id, $size );

		if ( is_array( $src ) && ! empty( $src[0] ) ) {
			$image['url']    = (string) $src[0];
			$image['width']  = ! empty( $src[1] ) ? absint( $src[1] ) : 0;
			$image['height'] = ! empty( $src[2] ) ? absint( $src[2] ) : 0;
		}

		$mime_type = get_post_mime_type( $attachment_id );
		if ( is_string( $mime_type ) && '' !== $mime_type ) {
			$image['type'] = $mime_type;
		}
	}

	if ( '' !== $image['url'] && ( 0 === $image['width'] || 0 === $image['height'] || '' === $image['type'] ) ) {
		$resolved_id = function_exists( 'attachment_url_to_postid' ) ? absint( attachment_url_to_postid( $image['url'] ) ) : 0;

		if ( $resolved_id > 0 && $resolved_id !== $attachment_id ) {
			$resolved = hu_get_social_image_meta( $image['url'], $resolved_id, $size );
			$image    = array_merge(
				$image,
				array_filter(
					$resolved,
					static function ( $value ) {
						return '' !== $value && 0 !== $value;
					}
				)
			);
		}
	}

	if ( '' !== $image['url'] && '' === $image['type'] ) {
		$path      = (string) wp_parse_url( $image['url'], PHP_URL_PATH );
		$file_type = wp_check_filetype( $path );

		if ( ! empty( $file_type['type'] ) ) {
			$image['type'] = (string) $file_type['type'];
		}
	}

	return $image;
}

/**
 * Merge social image metadata into an SEO meta array.
 *
 * @param array<string, mixed> $meta  Current meta array.
 * @param array<string, mixed> $image Image metadata.
 * @return array<string, mixed>
 */
function hu_apply_social_image_meta( $meta, $image ) {
	if ( empty( $image['url'] ) ) {
		return $meta;
	}

	$meta['og_image'] = (string) $image['url'];

	if ( ! empty( $image['width'] ) ) {
		$meta['og_image_width'] = absint( $image['width'] );
	}

	if ( ! empty( $image['height'] ) ) {
		$meta['og_image_height'] = absint( $image['height'] );
	}

	if ( ! empty( $image['type'] ) ) {
		$meta['og_image_type'] = (string) $image['type'];
	}

	return $meta;
}



/**
 * Check whether current query is the SEO cornerstone article.
 *
 * @return bool
 */
function hu_is_seo_cornerstone_article() {
	if ( ! is_singular() ) {
		return false;
	}

	$post_id = get_queried_object_id();
	if ( ! $post_id ) {
		return false;
	}

	$slug = get_post_field( 'post_name', $post_id );
	return 'technisches-seo-performance-fundament' === $slug;
}

/**
 * Shared identity for the template-owned technical SEO article.
 *
 * The stored WordPress title can predate the visible template. Headline,
 * search metadata and Article markup must describe the same current article.
 *
 * @return array{headline: string, title: string, description: string}
 */
function hu_get_seo_cornerstone_identity() {
	return [
		'headline'    => 'Technisches SEO im B2B: Was ein Audit prüft und wie Technik zu Anfragen führt',
		'title'       => 'Technisches SEO im B2B: Audit-Umfang, Technik & Tracking',
		'description' => 'Technisches SEO für B2B-Websites: Crawlability, Vorlagen, Core Web Vitals und Conversion-Tracking systematisch prüfen. Ohne Ranking-Versprechen.',
	];
}



/**
 * Check whether current query is the contact request page.
 *
 * @return bool
 */
function hu_is_contact_offer_page() {
	return function_exists( 'nexus_is_contact_page' ) && nexus_is_contact_page();
}

/**
 * Check whether a post object is the E3 methodology case.
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function hu_is_e3_methodology_case_post( $post_id = 0 ) {
	$post_id = absint( $post_id );

	if ( $post_id <= 0 ) {
		$post_id = absint( get_queried_object_id() );
	}

	if ( $post_id <= 0 ) {
		return false;
	}

	$slug     = (string) get_post_field( 'post_name', $post_id );
	$template = (string) get_page_template_slug( $post_id );

	return in_array( $slug, [ 'case-study-solar-leadgenerierung', 'e3-new-energy', 'case-e3' ], true )
		|| in_array( $template, [ 'page-case-study-solar.php' ], true );
}

/**
 * Check whether current query is the E3 methodology case.
 *
 * @return bool
 */
function hu_is_e3_methodology_case_page() {
	return is_singular() && hu_is_e3_methodology_case_post();
}

/**
 * Return a pure @id reference to the canonical Person entity used as author.
 *
 * The full Person node is emitted site-wide by hu_output_schema(), so callers
 * only reference it by @id rather than repeating an inline Person object.
 *
 * @return array<string, string>
 */
function hu_get_canonical_author_person() {
	// Eine Quelle fuer die Person-@id: sonst zeigt die Autoren-Referenz nach
	// einem Slug-Wechsel auf einen Knoten, den es im Graph nicht mehr gibt.
	return function_exists( 'hu_person_schema_id' )
		? [ '@id' => hu_person_schema_id() ]
		: [ '@id' => home_url( '/hasim-uener/#person' ) ];
}

/**
 * Build a BreadcrumbList schema array for a Solar/SHK sub-page.
 *
 * @param string $current_url   Absolute current URL.
 * @param string $current_label Human-readable current page label.
 * @return array<string, mixed>
 */
function hu_get_solar_subpage_breadcrumb_schema( $current_url, $current_label ) {
	return [
		'@context'        => 'https://schema.org',
		'@type'           => 'BreadcrumbList',
		'@id'             => trailingslashit( (string) $current_url ) . '#breadcrumb',
		'itemListElement' => [
			[
				'@type'    => 'ListItem',
				'position' => 1,
				'name'     => 'Startseite',
				'item'     => home_url( '/' ),
			],
			[
				'@type'    => 'ListItem',
				'position' => 2,
				'name'     => 'Solar & Wärmepumpen Leadgenerierung',
				'item'     => home_url( '/solar-waermepumpen-leadgenerierung/' ),
			],
			[
				'@type'    => 'ListItem',
				'position' => 3,
				'name'     => (string) $current_label,
				'item'     => (string) $current_url,
			],
		],
	];
}

/**
 * Return the canonical list of SEO sub-page paths in the Solar/SHK cluster.
 *
 * These pages are deeper content assets that route into the marktcheck on
 * /solar-waermepumpen-leadgenerierung/ and form the topical authority
 * cluster around the Solar money page. Used by the SEO cockpit to classify
 * them with a dedicated page role and priority score.
 *
 * @return array<int, string>
 */
function hu_get_solar_seo_subpage_paths() {
	static $cache = null;

	if ( null === $cache ) {
		$cache = [
			trailingslashit( '/solar-leads-kaufen-alternative' ),
			trailingslashit( '/waermepumpen-leads' ),
			trailingslashit( '/b2b-solar-leads' ),
			trailingslashit( '/solar-leads-kosten-studie' ),
		];
	}

	return $cache;
}

/**
 * Check whether a URL path belongs to the Solar SEO sub-page cluster.
 *
 * @param string $path Normalized URL path (with leading and trailing slash).
 * @return bool
 */
function hu_is_solar_seo_subpage_path( $path ) {
	$path = '/' === substr( (string) $path, -1 ) ? (string) $path : trailingslashit( (string) $path );

	return in_array( $path, hu_get_solar_seo_subpage_paths(), true );
}

/**
 * Return page templates that should stay noindex/nofollow.
 *
 * @return array<int, string>
 */
function hu_get_noindex_nofollow_templates() {
	return [
		'template-portal.php',
	];
}

/**
 * Return slugs that should stay noindex/nofollow because they are protected or private.
 *
 * @return array<int, string>
 */
function hu_get_noindex_nofollow_slugs() {
	return [
		'portal',
		'login',
		'kunden-login',
	];
}

/**
 * Return public/legacy slugs that should be noindex but still pass link equity.
 *
 * Release decision 2026-10-03: the solar proof page
 * (case-study-solar-leadgenerierung) is indexable. Bis dahin lag sie hier mit
 * einem Anonymisierungs-Hold; derselbe Eintrag hat zugleich ihr robots-Meta
 * und den Sitemap-Ausschluss erzeugt (nexus_get_sitemap_excluded_slugs() liest
 * diese Liste). Wer sie wieder aufnimmt, braucht eine neue Entscheidung des
 * Inhabers; scripts/validate-route-architecture.py hält das fest. Eine
 * Notbremse bleibt das ACF-Feld seo_noindex an der Seite.
 *
 * @return array<int, string>
 */
function hu_get_noindex_follow_slugs() {
	return [
		'wordpress-freelancer-hannover', // Retired; 301 to the homepage, excluded from sitemaps.
		'wordpress-wartung-kosten-2', // Duplicate; redirects to the retained article owner.
		// Five content routes consolidated on 2026-10-14; their destinations remain indexable.
		'eigene-leadgenerierung-vs-portale',
		'lead-funnel-solar',
		'kunden-gewinnen-solarteure',
		'cost-per-lead-photovoltaik',
		'qualifizierte-pv-anfragen',
		'alle-loesungen',
		'alle-loesungen-im-detail',
		'anfrage',
		'audit-linkedin',
		'case-studies',
		'case-studies-e-commerce',
		// Seit 2026-09-25 per 301 auf die Fallstudie
		// (nexus_redirect_legacy_results_path()). Der Eintrag haelt die Seite
		// aus der Sitemap, auch solange sie im Editor noch veroeffentlicht ist.
		'ergebnisse',
		// Alias-Slugs der Fallstudie: bleiben noindex, damit dieselbe Seite nicht
		// mehrfach im Index steht. Die Fallstudie selbst steht nicht hier.
		'e3-new-energy',
		'case-e3',
		'conversion-rate-optimization',
		'core-web-vitals',
		'danke',
		'danke-anfage-audit',
		'danke-anfrage-audit',
		'energie-fahrplan-demo',
		'thank-you',
		'kontaktiere-mich',
		'loesungen',
		'360-deep-dive',
		'readiness-diagnose',
		'system-diagnose',
		'growth-audit',
		'audit',
		'customer-journey-audit',
		'360-audit',
		'wordpress-tech-audit',
		'kostenlose-tools',
		'tools',
		'website-performance-analyse',
		'website-fuer-solar-und-waermepumpen-anbieter',
		'ki-integration-wordpress',
		'ki-integration',
		'wordpress-agentur',
		'wordpress-seo-hannover',
		'wordpress-wartung-hannover',
		'roi-rechner',
		'seo',
		// Ab 2026-09-04 auf /solar-leads-kaufen-alternative/ umgeleitet. Der
		// Eintrag hier haelt beide Slugs aus der Sitemap; das Redirect-Ziel
		// bleibt indexierbar. Beides sind Posts, keine Pages — siehe die
		// erweiterte Aufloesung in nexus_get_sitemap_excluded_ids().
		'solar-leads-kaufen-lohnt-sich',
		'photovoltaik-leads-tco-rechnung',
		// '/whitelabel-retainer/' ist bewusst nicht mehr hier gelistet: die
		// Agenturseite ist ab sofort ein indexierbarer Einstieg mit eigenem
		// Navigationspunkt "Für Agenturen". Die beiden Alias-Slugs bleiben
		// noindex, damit dieselbe Seite nicht mehrfach in den Index kommt.
		'whitelabel',
		'whitelabel-retainer-proof',
	];
}

/**
 * Resolve the effective robots directive for a singular post/page.
 *
 * @param int $post_id Post ID.
 * @return array{robots: string, noindex: bool}
 */
function hu_get_singular_robots_context( $post_id ) {
	$post_id = absint( $post_id );
	if ( $post_id <= 0 ) {
		return [
			'robots'  => 'index, follow',
			'noindex' => false,
		];
	}

	$template            = (string) get_page_template_slug( $post_id );
	$slug                = (string) get_post_field( 'post_name', $post_id );
	$acf_noindex         = function_exists( 'get_field' ) ? (bool) get_field( 'seo_noindex', $post_id ) : false;
	$legacy_robots_meta  = get_post_meta( $post_id, 'rank_math_robots', true );
	$legacy_noindex      = is_array( $legacy_robots_meta ) ? in_array( 'noindex', $legacy_robots_meta, true ) : 'noindex' === $legacy_robots_meta;
	$is_noindex_nofollow = in_array( $template, hu_get_noindex_nofollow_templates(), true )
		|| in_array( $slug, hu_get_noindex_nofollow_slugs(), true );
	$is_noindex_follow   = in_array( $slug, hu_get_noindex_follow_slugs(), true )
		|| $acf_noindex
		|| $legacy_noindex;

	if ( $is_noindex_nofollow ) {
		return [
			'robots'  => 'noindex, nofollow',
			'noindex' => true,
		];
	}

	if ( $is_noindex_follow ) {
		return [
			'robots'  => 'noindex, follow',
			'noindex' => true,
		];
	}

	return [
		'robots'  => 'index, follow',
		'noindex' => false,
	];
}

/**
 * Return a localized last-updated date for a template-driven sub-page.
 *
 * @param string $template_path Absolute filesystem path to the template file.
 * @return string ISO 8601 date string (YYYY-MM-DD) or empty string on failure.
 */
function hu_get_subpage_last_updated_iso( $template_path ) {
	$mtime = @filemtime( (string) $template_path );

	if ( ! $mtime ) {
		return '';
	}

	return gmdate( 'Y-m-d', (int) $mtime );
}

/**
 * Return a human-readable German last-updated label for a template-driven sub-page.
 *
 * @param string $template_path Absolute filesystem path to the template file.
 * @return string e.g. "17. Mai 2026" or empty string on failure.
 */
function hu_get_subpage_last_updated_label( $template_path ) {
	$mtime = @filemtime( (string) $template_path );

	if ( ! $mtime ) {
		return '';
	}

	$months = [
		1 => 'Januar', 2 => 'Februar', 3 => 'März', 4 => 'April', 5 => 'Mai', 6 => 'Juni',
		7 => 'Juli', 8 => 'August', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Dezember',
	];

	$day   = (int) gmdate( 'j', (int) $mtime );
	$month = (int) gmdate( 'n', (int) $mtime );
	$year  = (int) gmdate( 'Y', (int) $mtime );

	if ( ! isset( $months[ $month ] ) ) {
		return '';
	}

	return sprintf( '%d. %s %d', $day, $months[ $month ], $year );
}

/**
 * Get the SEO title for the anonymized solar methodology case.
 *
 * @return string
 */
function hu_get_e3_methodology_case_title() {
	return 'Solar Case Study: Cost per Lead von 150 € auf 22 € gesenkt';
}

/**
 * Return the public WebPage and breadcrumb name of the anonymized solar case.
 *
 * @return string
 */
function hu_get_e3_methodology_case_schema_name() {
	return 'Fallstudie: Von gekauften Leads zum eigenen Anfragesystem';
}

/**
 * Get the SEO description for the anonymized solar methodology case.
 *
 * @return string
 */
function hu_get_e3_methodology_case_description() {
	return sprintf( 'Solar-Fallstudie: %1$s Anfragen insgesamt in %2$s. %3$s Abschlussquote der vorqualifizierten CRM-Leads. Aufbau, Tracking und Ergebnisse.', hu_e3_metric( 'lead_count' ), hu_e3_metric( 'timeframe', 'display_dative' ), hu_e3_metric( 'sales_conversion' ) );
}

/**
 * Get the SEO title for the contact request page.
 *
 * @return string
 */
function hu_get_contact_offer_title() {
	return 'Kontakt & Projektanfrage | Haşim Üner';
}

/**
 * Get the SEO description for the contact request page.
 *
 * @return string
 */
function hu_get_contact_offer_description() {
	return sprintf(
		'Projekt oder Frage kurz einordnen: ein Formular, händisch geprüfte Rückmeldung %s. Kein Pflicht-Call, kein Vertriebsteam.',
		hu_response_promise( 'window' )
	);
}



/**
 * Resolve the effective document title for all title filters.
 *
 * @return string
 */
function hu_get_resolved_document_title() {
	if ( true === get_query_var( 'hu_event_preview' ) ) {
		return 'Interaktive Event-Vorschau | Haşim Üner';
	}

	if ( is_front_page() ) {
		return hu_get_homepage_title();
	}

	if ( is_home() ) {
		return hu_get_blog_archive_title();
	}

	if ( is_category() ) {
		$category_seo = hu_get_category_archive_seo();
		if ( ! empty( $category_seo['title'] ) ) {
			return (string) $category_seo['title'];
		}
	}

	$forced_seo = hu_get_forced_singular_seo();
	if ( ! empty( $forced_seo['title'] ) ) {
		return (string) $forced_seo['title'];
	}

	if ( function_exists( 'nexus_get_current_service_cluster_route_slug' ) && function_exists( 'nexus_get_service_cluster_page_seo_defaults' ) ) {
		$cluster_slug     = nexus_get_current_service_cluster_route_slug();
		$cluster_defaults = '' !== $cluster_slug ? nexus_get_service_cluster_page_seo_defaults( $cluster_slug ) : null;

		if ( ! empty( $cluster_defaults['title'] ) ) {
			return (string) $cluster_defaults['title'];
		}
	}

	if ( hu_is_seo_cornerstone_article() ) {
		return hu_get_seo_cornerstone_identity()['title'];
	}

	if ( is_singular( 'post' ) ) {
		$post_id   = get_queried_object_id();
		$seo_title = hu_get_stored_seo_value( $post_id, 'seo_title', 'rank_math_title' );

		return '' !== $seo_title ? $seo_title : hu_get_post_title_pattern( $post_id );
	}

	if ( hu_is_contact_offer_page() ) {
		return hu_get_contact_offer_title();
	}

	if ( function_exists( 'hu_monitor_is_route' ) && hu_monitor_is_route() ) {
		return 'Anfrage-Monitor: Kommen Anfragen an? | Haşim Üner';
	}

	if ( is_singular() ) {
		$post_id    = get_queried_object_id();
		$slug       = $post_id ? get_post_field( 'post_name', $post_id ) : '';
		$seo_title  = hu_get_stored_seo_value( $post_id, 'seo_title', 'rank_math_title' );
		$defaults   = function_exists( 'nexus_get_service_cluster_page_seo_defaults' ) ? nexus_get_service_cluster_page_seo_defaults( get_post( $post_id ) ) : null;

		if ( '' !== $seo_title ) {
			return $seo_title;
		} elseif ( ! empty( $defaults['title'] ) ) {
			return (string) $defaults['title'];

		}
	}

	return '';
}

/**
 * Override the document title where an exact title string is required.
 *
 * @param string $title Existing title.
 * @return string
 */
function hu_pre_get_document_title_override( $title ) {
	$resolved_title = hu_get_resolved_document_title();

	return '' !== $resolved_title ? $resolved_title : $title;
}

/**
 * Override document titles when no SEO plugin takes over.
 *
 * @param array $parts Current title parts.
 * @return array
 */
function hu_document_title_overrides( $parts ) {
	$resolved_title = hu_get_resolved_document_title();

	if ( '' !== $resolved_title ) {
		$parts['title'] = $resolved_title;
		unset( $parts['page'] );
	}

	return $parts;
}

/**
 * Return the effective singular SEO context for one post ID.
 *
 * This helper is reused by admin tooling like the SEO cockpit so the
 * backend can evaluate SEO state on the same basis as frontend output.
 *
 * @param int $post_id Post ID.
 * @return array<string, mixed>
 */
function hu_get_singular_post_seo_context( $post_id ) {
	$post_id = absint( $post_id );
	$post    = get_post( $post_id );

	if ( ! ( $post instanceof WP_Post ) ) {
		return [];
	}

	$forced           = hu_get_forced_singular_seo( $post_id );
	$cluster_defaults = function_exists( 'nexus_get_service_cluster_page_seo_defaults' ) ? nexus_get_service_cluster_page_seo_defaults( $post ) : null;
	$stored_title     = hu_get_stored_seo_value( $post_id, 'seo_title', 'rank_math_title' );
	$stored_desc      = hu_get_stored_seo_value( $post_id, 'seo_description', 'rank_math_description' );
	$title            = $stored_title;
	$description      = $stored_desc;
	$title_source     = '' !== $stored_title ? 'stored' : 'fallback';
	$desc_source      = '' !== $stored_desc ? 'stored' : 'fallback';

	if ( ! empty( $forced['title'] ) ) {
		$title        = (string) $forced['title'];
		$title_source = 'forced';
	} elseif ( '' === $title && 'post' === $post->post_type ) {
		$title        = hu_get_post_title_pattern( $post_id );
		$title_source = 'post_pattern';
	} elseif ( '' === $title && is_array( $cluster_defaults ) && ! empty( $cluster_defaults['title'] ) ) {
		$title        = (string) $cluster_defaults['title'];
		$title_source = 'cluster_default';
	} elseif ( '' === $title ) {
		$title = get_the_title( $post_id );
	}

	if ( ! empty( $forced['description'] ) ) {
		$description = (string) $forced['description'];
		$desc_source = 'forced';
	} elseif ( '' === $description && is_array( $cluster_defaults ) && ! empty( $cluster_defaults['description'] ) ) {
		$description = (string) $cluster_defaults['description'];
		$desc_source = 'cluster_default';
	} elseif ( '' === $description ) {
		$excerpt     = get_post_field( 'post_excerpt', $post_id );
		$description = '' !== trim( $excerpt ) ? wp_trim_words( wp_strip_all_tags( $excerpt ), 25, '…' ) : '';
	}

	$robots_context       = hu_get_singular_robots_context( $post_id );
	$canonical            = hu_is_e3_methodology_case_post( $post_id ) ? home_url( '/case-study-solar-leadgenerierung/' ) : (string) get_permalink( $post_id );

	return [
		'title'              => trim( wp_strip_all_tags( (string) $title ) ),
		'description'        => trim( wp_strip_all_tags( (string) $description ) ),
		'canonical'          => $canonical,
		'robots'             => $robots_context['robots'],
		'noindex'            => $robots_context['noindex'],
		'title_source'       => $title_source,
		'description_source' => $desc_source,
	];
}

/**
 * Output SEO meta tags.
 *
 * Pluginlose Eigenimplementierung: Title, Description, OG Tags,
 * Twitter Card, Canonical und Robots.
 *
 * @return void
 */
function hu_seo_meta_tags() {
	if ( is_admin() || wp_doing_ajax() ) {
		return;
	}

	if ( true === get_query_var( 'hu_event_preview' ) ) {
		echo '<meta name="robots" content="noindex, nofollow">' . "\n";
		return;
	}

	$meta = hu_get_seo_meta();

	if ( empty( $meta ) ) {
		return;
	}

	// Meta Description
	if ( ! empty( $meta['description'] ) ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $meta['description'] ) );
	}

	// Canonical URL
	if ( ! empty( $meta['canonical'] ) ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $meta['canonical'] ) );
	}

	// Robots. Der Core-Tag ist per wp_robots abgeschaltet (siehe unten), damit
	// nur ein <meta name="robots"> im Head steht. Deshalb muss die Direktive
	// max-image-preview, die sonst der Core beisteuert, hier mitlaufen.
	if ( ! empty( $meta['robots'] ) ) {
		$robots_value = (string) $meta['robots'];

		if ( false === stripos( $robots_value, 'noindex' ) && false === stripos( $robots_value, 'max-image-preview' ) ) {
			$robots_value .= ', max-image-preview:large';
		}

		printf( '<meta name="robots" content="%s">' . "\n", esc_attr( $robots_value ) );
	}

	// Open Graph
	if ( ! empty( $meta['og_title'] ) ) {
		printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $meta['og_title'] ) );
	}
	if ( ! empty( $meta['description'] ) ) {
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $meta['description'] ) );
	}
	if ( ! empty( $meta['canonical'] ) ) {
		printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $meta['canonical'] ) );
	}
	if ( ! empty( $meta['og_image'] ) ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $meta['og_image'] ) );
		if ( ! empty( $meta['og_image_width'] ) ) {
			printf( '<meta property="og:image:width" content="%d">' . "\n", absint( $meta['og_image_width'] ) );
		}
		if ( ! empty( $meta['og_image_height'] ) ) {
			printf( '<meta property="og:image:height" content="%d">' . "\n", absint( $meta['og_image_height'] ) );
		}
		if ( ! empty( $meta['og_image_type'] ) ) {
			printf( '<meta property="og:image:type" content="%s">' . "\n", esc_attr( $meta['og_image_type'] ) );
		}
	}
	printf( '<meta property="og:type" content="%s">' . "\n", esc_attr( $meta['og_type'] ) );
	echo '<meta property="og:locale" content="de_DE">' . "\n";
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );

	// Twitter Card
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	if ( ! empty( $meta['og_title'] ) ) {
		printf( '<meta name="twitter:title" content="%s">' . "\n", esc_attr( $meta['og_title'] ) );
	}
	if ( ! empty( $meta['description'] ) ) {
		printf( '<meta name="twitter:description" content="%s">' . "\n", esc_attr( $meta['description'] ) );
	}
	if ( ! empty( $meta['og_image'] ) ) {
		printf( '<meta name="twitter:image" content="%s">' . "\n", esc_url( $meta['og_image'] ) );
	}
}

/**
 * Build SEO meta data array for the current page.
 *
 * Priority: ACF fields → Post/Page data → Auto-generated fallbacks.
 *
 * @return array{description: string, canonical: string, robots: string, og_title: string, og_image: string, og_image_width: int, og_image_height: int, og_image_type: string, og_type: string}
 */
function hu_get_seo_meta() {

	$meta = [
		'description'     => '',
		'canonical'       => '',
		'robots'          => 'index, follow',
		'og_title'        => '',
		'og_image'        => '',
		'og_image_width'  => 0,
		'og_image_height' => 0,
		'og_image_type'   => '',
		'og_type'         => 'website',
	];

	if ( is_front_page() ) {
		$meta['og_title']    = hu_get_homepage_title();
		$meta['description'] = hu_get_homepage_description();
		$meta['canonical']   = home_url( '/' );

	} elseif ( is_home() ) {
		$meta['og_title']    = hu_get_blog_archive_title();
		$meta['description'] = hu_get_blog_archive_description();
		$meta['canonical']   = hu_get_blog_archive_canonical_url();

	} elseif ( hu_is_contact_offer_page() ) {
		$meta['og_title']    = hu_get_contact_offer_title();
		$meta['description'] = hu_get_contact_offer_description();
		$meta['canonical']   = function_exists( 'nexus_get_contact_url' ) ? nexus_get_contact_url() : home_url( '/kontakt/' );

	} elseif ( function_exists( 'hu_monitor_is_route' ) && hu_monitor_is_route() ) {
		// Beleg-Seite fuer die Wartung: oeffentlich pruefbar, aber kein Suchziel.
		$meta['og_title']    = 'Anfrage-Monitor: Kommen Anfragen an? | Haşim Üner';
		$meta['description'] = 'Jeden Morgen läuft eine echte Testanfrage durch das Kontaktformular dieser Website. Die Ampel zeigt, ob sie im Postfach und im CRM ankommt.';
		$meta['canonical']   = home_url( '/anfrage-monitor/' );
		$meta['robots']      = 'noindex, follow';

	} elseif ( function_exists( 'hu_is_request_analysis_request_path' ) && hu_is_request_analysis_request_path() ) {
		$meta['og_title']    = 'Marktcheck | Haşim Üner';
		$meta['description'] = 'Manueller Marktcheck für Solar- und Wärmepumpen-Betriebe: händische Einordnung von Region, Vertrieb und Anfragequalität mit klarem Fit-Entscheid.';
		$meta['canonical']   = function_exists( 'hu_get_request_analysis_url' ) ? hu_get_request_analysis_url() : home_url( '/solar-waermepumpen-leadgenerierung/#marktcheck' );
		$meta['robots']      = 'noindex, follow';

	} elseif ( function_exists( 'nexus_get_current_service_cluster_route_slug' ) && '' !== nexus_get_current_service_cluster_route_slug() ) {
		$cluster_slug        = nexus_get_current_service_cluster_route_slug();
		$cluster_defaults    = function_exists( 'nexus_get_service_cluster_page_seo_defaults' ) ? nexus_get_service_cluster_page_seo_defaults( $cluster_slug ) : null;
		$cluster_page        = function_exists( 'nexus_get_service_cluster_page' ) ? nexus_get_service_cluster_page( $cluster_slug ) : null;
		$forced_seo          = hu_get_forced_singular_seo();
		$meta['og_title']    = ! empty( $forced_seo['title'] ) ? $forced_seo['title'] : (string) ( $cluster_defaults['title'] ?? '' );
		$meta['description'] = ! empty( $forced_seo['description'] ) ? $forced_seo['description'] : (string) ( $cluster_defaults['description'] ?? '' );
		$meta['canonical']   = home_url( '/' . $cluster_slug . '/' );

		if ( empty( $meta['og_title'] ) && is_array( $cluster_page ) && ! empty( $cluster_page['title'] ) ) {
			$meta['og_title'] = (string) $cluster_page['title'];
		}

	} elseif ( is_singular() ) {
		$post_id  = get_queried_object_id();
		$template = get_page_template_slug( $post_id );
		$slug     = get_post_field( 'post_name', $post_id );
		$forced_seo = hu_get_forced_singular_seo( $post_id );

		$robots_context = hu_get_singular_robots_context( $post_id );
		$meta['robots'] = $robots_context['robots'];

		// ACF fields first (if ACF Pro is active)
		$meta['description'] = hu_get_stored_seo_value( $post_id, 'seo_description', 'rank_math_description' );
		$meta['og_title']    = hu_get_stored_seo_value( $post_id, 'seo_title', 'rank_math_title' );
		$cluster_defaults    = function_exists( 'nexus_get_service_cluster_page_seo_defaults' ) ? nexus_get_service_cluster_page_seo_defaults( get_post( $post_id ) ) : null;

		if ( ! empty( $forced_seo['description'] ) ) {
			$meta['description'] = (string) $forced_seo['description'];
		}

		if ( ! empty( $forced_seo['title'] ) ) {
			$meta['og_title'] = (string) $forced_seo['title'];
		}

		if ( function_exists( 'get_field' ) ) {
			$og_image_arr = get_field( 'og_image', $post_id );
			if ( is_array( $og_image_arr ) && ! empty( $og_image_arr['url'] ) ) {
				$meta = hu_apply_social_image_meta(
					$meta,
					[
						'url'    => (string) $og_image_arr['url'],
						'width'  => isset( $og_image_arr['width'] ) ? absint( $og_image_arr['width'] ) : 0,
						'height' => isset( $og_image_arr['height'] ) ? absint( $og_image_arr['height'] ) : 0,
						'type'   => isset( $og_image_arr['mime_type'] ) ? (string) $og_image_arr['mime_type'] : '',
					]
				);

				if ( empty( $meta['og_image_width'] ) || empty( $meta['og_image_height'] ) ) {
					$meta = hu_apply_social_image_meta(
						$meta,
						hu_get_social_image_meta( (string) $og_image_arr['url'], absint( $og_image_arr['ID'] ?? 0 ), 'full' )
					);
				}
			} elseif ( is_string( $og_image_arr ) && $og_image_arr ) {
				$meta = hu_apply_social_image_meta( $meta, hu_get_social_image_meta( $og_image_arr ) );
			}
		}

		// Fallbacks: auto-generate from post data
		if ( empty( $meta['og_title'] ) ) {
			if ( ! empty( $cluster_defaults['title'] ) ) {
				$meta['og_title'] = (string) $cluster_defaults['title'];
			} else {
				$meta['og_title'] = get_the_title( $post_id ) . ' · ' . get_bloginfo( 'name' );
			}
		}

		if ( 'technisches-seo-performance-fundament' === $slug ) {
			$cornerstone         = hu_get_seo_cornerstone_identity();
			$meta['og_title']    = $cornerstone['title'];
			$meta['description'] = $cornerstone['description'];
		}



		if ( empty( $meta['description'] ) ) {
			if ( ! empty( $cluster_defaults['description'] ) ) {
				$meta['description'] = (string) $cluster_defaults['description'];
			}
		}

		// noindex pages need no public snippet; the auto-excerpt can surface
		// raw editor markup (e.g. inline CSS on thank-you pages).
		if ( empty( $meta['description'] ) && empty( $robots_context['noindex'] ) ) {
			$excerpt = get_the_excerpt( $post_id );
			if ( $excerpt ) {
				$meta['description'] = wp_trim_words( wp_strip_all_tags( $excerpt ), 25, '…' );
			}
		}

		if ( empty( $meta['og_image'] ) ) {
			$thumb_id = get_post_thumbnail_id( $post_id );
			if ( $thumb_id ) {
				$meta = hu_apply_social_image_meta( $meta, hu_get_social_image_meta( '', $thumb_id, 'large' ) );
			}
		}

		// Canonical
		$meta['canonical'] = get_permalink( $post_id );

		// OG type
		if ( is_singular( 'post' ) ) {
			$meta['og_type'] = 'article';
		}

		if ( hu_is_e3_methodology_case_post( $post_id ) ) {
			$meta['og_title']    = hu_get_e3_methodology_case_title();
			$meta['description'] = hu_get_e3_methodology_case_description();
			$meta['canonical']   = home_url( '/case-study-solar-leadgenerierung/' );
			$meta['og_type']     = 'article';
		}

	} elseif ( is_category() || is_tag() || is_tax() ) {

		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			if ( 'category' === $term->taxonomy ) {
				$category_seo        = hu_get_category_archive_seo( $term );
				$meta['og_title']    = $category_seo['title'];
				$meta['description'] = $category_seo['description'];
			} else {
				$meta['robots']  = 'noindex, follow';
				$meta['og_title'] = single_term_title( '', false ) . ' · ' . get_bloginfo( 'name' );
				if ( $term->description ) {
					$meta['description'] = wp_trim_words( wp_strip_all_tags( $term->description ), 25, '…' );
				}
			}

			$term_link = get_term_link( $term );
			if ( ! is_wp_error( $term_link ) ) {
				$meta['canonical'] = $term_link;
			}
		}

	} elseif ( is_author() || is_date() ) {

		$meta['robots']  = 'noindex, follow';
		$meta['og_title'] = wp_get_document_title();

	} elseif ( is_search() ) {

		$meta['robots']   = 'noindex, follow';
		$meta['og_title'] = sprintf(
			/* translators: %s: search query */
			__( 'Suche: %s', 'blocksy-child' ),
			get_search_query()
		) . ' · ' . get_bloginfo( 'name' );

	} elseif ( is_404() ) {

		$meta['robots']   = 'noindex, follow';
		$meta['og_title'] = __( 'Seite nicht gefunden (404)', 'blocksy-child' ) . ' · ' . get_bloginfo( 'name' );
	}

	// Routen-eigene Social-Kachel. Sie geht auch einem Beitragsbild oder
	// ACF-Bild vor: Die Kachel ist versioniert und wird mit dem Template
	// deployt, das Editor-Bild nicht. Auf der Fallstudie trug das
	// Beitragsbild den Namen des anonymisierten Betriebs im Dateinamen.
	$route_image = hu_get_route_social_image_meta();

	if ( $route_image ) {
		$meta = hu_apply_social_image_meta( $meta, $route_image );
	}

	// Standard-Kachel fuer jede Seite ohne eigenes Bild. Bis 2026-09-25 stand
	// hier das Portraet im Hochformat (1066 x 1600); als Social-Karte wurde
	// es auf 1,91 : 1 beschnitten, je nach Plattform blieb der Kopf oder die
	// Schultern uebrig. Wo das Portraet noch als Seitenbild ankommt (ACF-Feld
	// mit derselben Datei), ersetzt die Kachel es ebenfalls.
	if ( empty( $meta['og_image'] ) || hu_get_profile_image_url() === $meta['og_image'] ) {
		$meta = hu_apply_social_image_meta( $meta, hu_get_default_social_image_meta() );
	}

	return $meta;
}

/**
 * Format a canonical price for use inside a meta description.
 *
 * Meta-Descriptions nennen Preise, und Preise leben im Pricing-Canon. Ein
 * Literal als Fallback waere eine zweite Quelle fuer denselben Betrag —
 * der Fallback bekommt deshalb nur die nackte Zahl, nie eine fertige
 * Preisangabe.
 *
 * @param string $key      Key inside hu_pricing_canon().
 * @param int    $fallback Raw amount in EUR if the canon is unavailable.
 * @return string
 */
function hu_seo_price_display( $key, $fallback ) {
	$canon = function_exists( 'hu_pricing_canon' ) ? hu_pricing_canon() : [];
	$value = (int) ( $canon[ $key ] ?? $fallback );

	return function_exists( 'hu_format_eur' )
		? hu_format_eur( $value )
		: number_format( (float) $value, 0, ',', '.' ) . ' €';
}

/**
 * Return a theme-shipped 1200x630 social image for the current route.
 *
 * Themeeigene Dateien statt Medienbibliothek: die Kachel gehoert zum
 * Template und wird mit ihm deployt. Waere sie ein Upload, haenge das
 * Social-Bild einer versionierten Seite an einer Editor-Handlung.
 *
 * Die Masse setzt hu_get_theme_social_image_meta() fest:
 * hu_get_social_image_meta() ermittelt sie ueber attachment_url_to_postid()
 * und findet fuer eine Theme-Datei nichts. Jede hier eingetragene Kachel muss
 * deshalb 1200x630 sein, als PNG oder JPG; der Typ kommt aus der Dateiendung.
 * Generatoren: scripts/build-anfragestrecke-og-image.py,
 * scripts/build-og-images.py.
 *
 * @param int $post_id Optional page ID. Without it, the queried page is used.
 * @return string Absolute URL or empty string.
 */
function hu_get_route_social_image( $post_id = 0 ) {
	$routes = [
		'solar-waermepumpen-leadgenerierung' => 'anfragestrecke-og.png',
		// JPG, weil die halbe Kachel ein Foto ist; als PNG waere sie ein
		// Vielfaches groesser.
		'whitelabel-retainer'                => 'whitelabel-retainer-og.jpg',
		// Nur Werte aus inc/canon/e3-proof-canon.php, kein Firmenname.
		'case-study-solar-leadgenerierung'   => 'fallstudie-og.jpg',
	];

	$slug    = '';
	$post_id = absint( $post_id );

	if ( $post_id > 0 ) {
		$slug = 'page' === get_post_type( $post_id ) ? (string) get_post_field( 'post_name', $post_id ) : '';
	} elseif ( is_page() ) {
		$queried = get_queried_object();
		$slug    = ( $queried instanceof WP_Post ) ? (string) $queried->post_name : '';
	}

	if ( '' === $slug || ! isset( $routes[ $slug ] ) ) {
		return '';
	}

	return hu_get_theme_social_image_url( $routes[ $slug ] );
}

/**
 * Return the route tile as social image metadata.
 *
 * @param int $post_id Optional page ID. Without it, the queried page is used.
 * @return array<string, int|string> Empty when the route has no tile.
 */
function hu_get_route_social_image_meta( $post_id = 0 ) {
	$url = hu_get_route_social_image( $post_id );

	return '' === $url ? [] : hu_get_theme_social_image_meta( $url );
}

/**
 * Return the sitewide default social image metadata.
 *
 * Querformat mit Name, Leistungen und Portraet (scripts/build-og-images.py).
 * Fehlt die Datei, bleibt das Portraet der Standard.
 *
 * @return array<string, int|string>
 */
function hu_get_default_social_image_meta() {
	$url = hu_get_theme_social_image_url( 'standard-og.jpg' );

	if ( '' === $url ) {
		return hu_get_social_image_meta( hu_get_profile_image_url() );
	}

	return hu_get_theme_social_image_meta( $url );
}

/**
 * Resolve a theme-shipped social image in assets/img/.
 *
 * @param string $filename File name inside assets/img/.
 * @return string Absolute URL, or empty string when the file is missing.
 */
function hu_get_theme_social_image_url( $filename ) {
	$relative = 'assets/img/' . ltrim( (string) $filename, '/' );

	if ( ! file_exists( trailingslashit( get_stylesheet_directory() ) . $relative ) ) {
		return '';
	}

	return trailingslashit( get_stylesheet_directory_uri() ) . $relative;
}

/**
 * Describe a theme-shipped 1200x630 social image.
 *
 * @param string $url Absolute URL of the tile.
 * @return array<string, int|string>
 */
function hu_get_theme_social_image_meta( $url ) {
	$type = wp_check_filetype( (string) $url );

	return [
		'url'    => (string) $url,
		'width'  => 1200,
		'height' => 630,
		'type'   => (string) ( $type['type'] ?? '' ),
	];
}

/**
 * Remove Blocksy's default canonical since we manage it ourselves.
 *
 * If a third-party SEO plugin is ever re-introduced, this guard prevents
 * duplicate canonical tags by only removing rel_canonical when no known
 * plugin is active.
 */
add_action( 'template_redirect', function () {
	if ( ! defined( 'WPSEO_VERSION' ) && ! defined( 'SEOPRESS_VERSION' ) ) {
		remove_action( 'wp_head', 'rel_canonical' );
	}
} );

/**
 * Slugs deprecated in der neuen Positionierung:
 * - ki-integration-wordpress / ki-integration: noindex (Legacy-Thema)
 * - loesungen / alle-loesungen: noindex (interne Angebotsübersicht, nicht mehr beworben)
 * - energie-fahrplan-demo: Showroom/Legacy-Demo, kein aktiver Leadpfad
 * - case-studies* / Agentur- und Solar-Aliasse: 301 auf kanonische Ziele
 * - alte Service-, Tool- und ROI-Slugs: 410 Gone und aus Sitemap entfernen
 * - growth-audit und generische Audit-Aliasse: 301 auf Marktcheck
 * - whitelabel / whitelabel-retainer-proof: Alias-Slugs derselben Agenturseite,
 *   noindex gegen Duplikate. `/whitelabel-retainer/` selbst ist indexierbar und
 *   steht damit auch in der Sitemap.
 *
 * @return array<int, string>
 */
function nexus_get_sitemap_excluded_slugs() {
	return array_values(
		array_unique(
			array_merge(
				hu_get_noindex_follow_slugs(),
				hu_get_noindex_nofollow_slugs()
			)
		)
	);
}

/**
 * Resolve excluded slugs to page IDs once per request.
 *
 * @return array<int, int>
 */
function nexus_get_sitemap_excluded_ids() {
	static $ids = null;

	if ( null !== $ids ) {
		return $ids;
	}

	$ids = [];
	foreach ( nexus_get_sitemap_excluded_slugs() as $slug ) {
		// Auch `post` aufloesen, nicht nur `page`. Bis 2026-09-04 waren alle
		// ausgeschlossenen Slugs zufaellig Seiten, deshalb fiel die Luecke nicht
		// auf; ein noindex- oder 301-Blogpost blieb in der Sitemap stehen und
		// erzeugte genau das Mischsignal, das dieser Filter verhindern soll.
		//
		// get_posts() statt get_page_by_path(): Letzteres braucht die Konstante
		// OBJECT als zweites Argument, um einen abweichenden Post-Typ zu
		// akzeptieren, und die kennen die WordPress-Stubs der statischen Analyse
		// nicht. Die Abfrage entspricht hu_lead_provider_find_post_id_by_slug().
		$post_ids = get_posts(
			[
				'name'                   => (string) $slug,
				'post_type'              => [ 'page', 'post' ],
				'post_status'            => [ 'publish', 'draft', 'pending', 'future', 'private' ],
				'posts_per_page'         => 1,
				'fields'                 => 'ids',
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			]
		);

		if ( ! empty( $post_ids ) ) {
			$ids[] = (int) $post_ids[0];
		}
	}

	$ids = array_values( array_unique( $ids ) );
	return $ids;
}

/**
 * Exclude deprecated/noindex pages from WordPress core sitemap (wp-sitemap.xml).
 *
 * Verhindert Mischsignale: Sitemap-Eintrag ("crawl mich") vs. noindex-Header
 * oder 301-Redirect. Google würde sonst Crawl-Budget auf Dead-End-URLs verschwenden.
 */
add_filter( 'wp_sitemaps_posts_query_args', function ( $args, $post_type ) {
	// IDs sind global eindeutig, deshalb ist es unschaedlich, dieselbe
	// Ausschlussliste an beide Abfragen zu geben.
	if ( ! in_array( $post_type, [ 'page', 'post' ], true ) ) {
		return $args;
	}

	$excluded_ids = nexus_get_sitemap_excluded_ids();
	if ( empty( $excluded_ids ) ) {
		return $args;
	}

	$existing               = $args['post__not_in'] ?? [];
	$args['post__not_in']   = array_values( array_unique( array_merge( (array) $existing, $excluded_ids ) ) );

	return $args;
}, 10, 2 );

/**
 * Keep native taxonomy sitemaps focused on curated category archives.
 *
 * Tags and ad-hoc taxonomies are intentionally noindex/follow unless they are
 * built as maintained landing pages with explicit SEO defaults.
 *
 * @param array<string, WP_Taxonomy> $taxonomies Public taxonomy objects.
 * @return array<string, WP_Taxonomy>
 */
function hu_filter_indexable_sitemap_taxonomies( $taxonomies ) {
	if ( ! is_array( $taxonomies ) ) {
		return $taxonomies;
	}

	foreach ( array_keys( $taxonomies ) as $taxonomy ) {
		if ( 'category' !== $taxonomy ) {
			unset( $taxonomies[ $taxonomy ] );
		}
	}

	return $taxonomies;
}
add_filter( 'wp_sitemaps_taxonomies', 'hu_filter_indexable_sitemap_taxonomies' );
