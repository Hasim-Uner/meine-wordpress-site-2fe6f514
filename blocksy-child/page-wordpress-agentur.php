<?php
/**
 * Template Name: WordPress Agentur Hannover
 * Description: Lokale Seite für den Agentur-Intent: Positionierung, Belege, Vergleich, drei Einstiege mit Kanonpreisen, Bestands-WooCommerce, Region Hannover und FAQ.
 *
 * Die Startseite besitzt den direkten WordPress-/Freelancer-Kaufintent.
 * /woocommerce-agentur-hannover/ besitzt WooCommerce-Neubau und -Relaunch.
 *
 * Copy-Regel der Route: kurze Sätze, Punkt statt Gedankenstrich-Kette.
 * Alle Preise, Kennzahlen, Kontaktwege und Fristen kommen aus inc/canon/.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'body_class', function ( $classes ) {
	$classes[] = 'hu-wayfinding-active';
	$classes[] = 'hu-wayfinding-results';
	$classes[] = 'hu-agentur-decision-page';
	return array_values( array_unique( $classes ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	$dir            = get_stylesheet_directory();
	$uri            = get_stylesheet_directory_uri();
	$navigation_css = '/assets/css/navigation-ecosystem.css';
	$navigation_js  = '/assets/js/navigation-ecosystem.js';
	$route_css      = '/assets/css/agentur-decision.css';

	if ( is_file( $dir . $navigation_css ) ) {
		wp_enqueue_style( 'hu-navigation-ecosystem', $uri . $navigation_css, [], (string) filemtime( $dir . $navigation_css ) );
	}
	if ( is_file( $dir . $route_css ) ) {
		wp_enqueue_style( 'hu-agentur-decision', $uri . $route_css, [ 'nexus-system-css', 'hu-navigation-ecosystem' ], (string) filemtime( $dir . $route_css ) );
	}
	if ( is_file( $dir . $navigation_js ) ) {
		wp_enqueue_script( 'hu-navigation-ecosystem', $uri . $navigation_js, [], (string) filemtime( $dir . $navigation_js ), true );
	}
}, 90 );

add_action( 'wp_body_open', function () {
	?>
	<div class="hu-wayfinding-breadcrumb agentur-breadcrumb">
		<ol aria-label="Navigationspfad">
			<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Startseite</a></li>
			<li><span aria-current="page">WordPress Agentur Hannover</span></li>
		</ol>
	</div>
	<?php
}, 30 );

$fest = static function ( $value ) {
	return str_replace( [ ' €', ' %' ], [ "\u{00A0}€", "\u{00A0}%" ], (string) $value );
};

// Kanonische Routen, Kontaktwege und Zusagen.
// Ohne Vorauswahl: Wer „WordPress Agentur“ sucht, will meist eine neue
// Website oder einen Relaunch. Die Kontaktseite fragt das Vorhaben selbst ab.
$contact_url      = hu_get_navigation_project_request_url();
$shop_contact_url = hu_get_contact_intake_url( 'project', 'implementation_scope' );
$website_url      = hu_get_commercial_route( 'website', home_url( '/wordpress-website-erstellen-lassen/' ) );
$takeover_url     = hu_get_commercial_route( 'takeover', home_url( '/wordpress-website-uebernehmen/' ) );
$conversion_url   = hu_get_commercial_route( 'conversion', home_url( '/conversion-optimierung/' ) );
$maintenance_url  = hu_get_commercial_route( 'maintenance', home_url( '/wordpress-wartung/' ) );
$references_url   = hu_get_commercial_route( 'references', home_url( '/referenzen/' ) );
$shop_hub_url     = home_url( '/woocommerce-agentur-hannover/' );
$case_url         = nexus_get_results_url();
$github_url       = 'https://github.com/Hasim-Uner/meine-wordpress-site-2fe6f514/commits/main/';
$psi_url          = 'https://pagespeed.web.dev/analysis?url=' . rawurlencode( home_url( '/wordpress-agentur-hannover/' ) );

$response         = hu_response_promise( 'compact' );
$response_value   = hu_response_promise( 'value' );
$contact_email    = hu_get_contact_email();
$contact_mailto   = hu_get_contact_mailto();
$contact_phone    = hu_get_contact_phone( 'display' );
$contact_tel      = hu_get_contact_phone( 'link' );
$faqs             = function_exists( 'nexus_get_agentur_faq_items' ) ? nexus_get_agentur_faq_items() : [];

// Kanonische Preise.
$website_price     = $fest( hu_freelancer_website_price() );
$extra_page_price  = $fest( hu_freelancer_website_extra_page_price() );
$takeover_price    = $fest( hu_freelancer_takeover_check_price() );
$landingpage_price = $fest( hu_landingpage_price() );
$strecke_price     = $fest( hu_anfragestrecke_price() );
$strecke_crm_price = $fest( hu_anfragestrecke_price( true ) );
$seo_price         = $fest( hu_seo_finding_price() );
$analysis_price    = $fest( hu_analysis_price() );
$tracking_price    = $fest( hu_tracking_price( 'measurement', 'setup' ) );
$care_price        = $fest( hu_maintenance_price() );
$shop_care_price   = $fest( hu_maintenance_price( true ) );
$shop_new_price    = $fest( hu_format_eur( HU_WOOCOMMERCE_SHOP_MIN ) );

// Kanonische Fallstudienwerte (anonymisierter PV-Fall, getrennt von namentlichen Referenzen).
$e3_canon        = hu_e3_canon();
$cpl_before      = $fest( hu_e3_metric( 'cpl_before' ) );
$cpl_after       = $fest( hu_e3_metric( 'cpl_after' ) );
$cpl_before_val  = (float) hu_e3_metric( 'cpl_before', 'value' );
$cpl_after_val   = (float) hu_e3_metric( 'cpl_after', 'value' );
$cpl_ratio       = $cpl_before_val > 0 ? min( 1, $cpl_after_val / $cpl_before_val ) : 0;
$cpl_reduction   = $fest( '−' . hu_e3_metric( 'cpl_reduction', 'value' ) . ' %' );
$lead_count      = hu_e3_metric( 'lead_count' );
$timeframe_dativ = hu_e3_metric( 'timeframe', 'display_dative' );
$sales_quote     = $fest( hu_e3_metric( 'sales_conversion' ) );
$reached_label   = (string) $e3_canon['cpl_reached_label'];

// Öffentlich prüfbare Projekte direkt aus dem Referenzkanon.
$public_projects = hu_public_reference_projects();
$project_hooks   = [
	'civaka-azad.org'    => 'agentur_proof_project_civaka_azad',
	'kurdischer-rat.org' => 'agentur_proof_project_kurdischer_rat',
];

// Drei klare Einstiege nach Kundensituation.
$entries = [
	[
		'nr'     => '01 · Neubau & Relaunch',
		'title'  => 'Neue WordPress-Website oder Relaunch',
		'price'  => sprintf( 'ab %s netto', $website_price ),
		'note'   => sprintf( 'Grundsystem und erste Hauptseite. Weitere Seiten ab %s netto.', $extra_page_price ),
		'points' => [
			'Individueller Code ohne Pagebuilder-Ballast',
			'Technisches SEO und Weiterleitungen beim Relaunch',
			'Texte, Screendesign, Tracking und CRM optional',
		],
		'cta'    => 'Umfang & Preis berechnen',
		'url'    => $website_url . '#angebot',
		'track'  => 'agentur_entry_website',
	],
	[
		'nr'     => '02 · Bestand & Betreuung',
		'title'  => 'Bestehende Website übernehmen & sichern',
		'price'  => sprintf( 'Check %s netto', $takeover_price ),
		'note'   => sprintf( 'Wartung %s/Monat · SEO-Befund %s netto.', $care_price, $seo_price ),
		'points' => [
			'Schriftlicher Befund vor jeder größeren Änderung',
			'Bei Wartung voll, bei Folgeprojekt ab ' . hu_credit_threshold( HU_FREELANCER_TAKEOVER_CHECK_PRICE ) . ' angerechnet',
			'Monatliche Wartung mit echter Testanfrage',
		],
		'cta'    => 'Übernahme-Check ansehen',
		'url'    => $takeover_url,
		'track'  => 'agentur_entry_takeover',
	],
	[
		'nr'     => '03 · Anfragen & Messung',
		'title'  => 'Mehr passende Anfragen & sauberes Tracking',
		'price'  => sprintf( 'Analyse %s netto', $analysis_price ),
		'note'   => sprintf( 'Tracking %1$s · Landingpage %2$s · Anfragestrecke %3$s netto.', $tracking_price, $landingpage_price, $strecke_price ),
		'points' => [
			'Prüfung vom Klick bis zur Rückmeldung im Vertrieb',
			'GA4, Tag Manager, Consent Mode & Google Ads',
			sprintf( 'Mit CRM & Server-Side als Strecke für %s netto', $strecke_crm_price ),
		],
		'cta'    => 'Conversion-Analyse ansehen',
		'url'    => $conversion_url,
		'track'  => 'agentur_entry_conversion',
	],
];

// Leistungen = Angebotsseiten. Eine Zeile pro Ausgangslage mit Orientierungspreis aus dem Kanon.
$services = [
	[
		'key'    => 'website',
		'label'  => 'Neu',
		'title'  => 'WordPress-Website erstellen lassen',
		'detail' => 'Neubau oder Relaunch. Der Preis steht vor dem Start fest.',
		'price'  => sprintf( 'ab %s', $website_price ),
		'track'  => 'agentur_to_website_offer',
	],
	[
		'key'    => 'landingpage',
		'label'  => 'Kampagne',
		'title'  => 'Landingpage für ein Angebot',
		'detail' => 'Eine Angebotsseite mit Text, Formular und Conversion-Abnahme.',
		'price'  => $landingpage_price,
		'track'  => 'agentur_to_landingpage_offer',
	],
	[
		'url'    => home_url( '/webdesign-hannover/' ),
		'label'  => 'Gestaltung',
		'title'  => 'Webdesign in Hannover',
		'detail' => 'Arbeitsproben zu Seitenaufbau, Navigation und Formularen.',
		'price'  => 'Arbeitsproben',
		'track'  => 'agentur_to_webdesign',
	],
	[
		'key'    => 'takeover',
		'label'  => 'Bestand',
		'title'  => 'Bestehende Website übernehmen',
		'detail' => 'Erst geprüft, dann weiterentwickelt. Auch fremde Installationen.',
		'price'  => sprintf( 'Check %s', $takeover_price ),
		'track'  => 'agentur_to_takeover_offer',
	],
	[
		'key'    => 'technical_seo',
		'label'  => 'Sichtbarkeit',
		'title'  => 'Technisches SEO für WordPress',
		'detail' => 'Seitenrollen, Canonicals, Schema, Ladezeit und Weiterleitungen.',
		'price'  => sprintf( 'Befund %s', $seo_price ),
		'track'  => 'agentur_to_technical_seo_offer',
	],
	[
		'key'    => 'tracking_setup',
		'label'  => 'Messung',
		'title'  => 'Conversion-Tracking einrichten lassen',
		'detail' => 'Woher jede Anfrage kommt. GA4, Tag Manager und Consent Mode.',
		'price'  => $tracking_price,
		'track'  => 'agentur_to_tracking_offer',
	],
	[
		'url'    => home_url( '/performance-marketing/' ),
		'label'  => 'Werbung',
		'title'  => 'Performance-Marketing mit Google Ads und Meta',
		'detail' => 'Kampagnen aufbauen und betreuen, sobald die Messung stimmt.',
		'price'  => sprintf( 'ab %s / Monat', $fest( hu_campaign_prices()['care_one'] ) ),
		'track'  => 'agentur_to_performance_offer',
	],
	[
		'key'    => 'conversion',
		'label'  => 'Wirkung',
		'title'  => 'Conversion-Optimierung für B2B',
		'detail' => 'Besucher sind da. Passende Anfragen fehlen.',
		'price'  => sprintf( 'Analyse %s', $analysis_price ),
		'track'  => 'agentur_to_conversion_offer',
	],
	[
		'key'    => 'maintenance',
		'label'  => 'Betrieb',
		'title'  => 'WordPress-Wartung mit Anfrage-Test',
		'detail' => 'Jeden Monat geprüft: Kommen Anfragen im Postfach an?',
		'price'  => sprintf( '%s / Monat', $care_price ),
		'track'  => 'agentur_to_maintenance_offer',
	],
	[
		'url'    => home_url( '/wordpress-agentur-hannover/#woocommerce' ),
		'label'  => 'Bestehender Shop',
		'title'  => 'WooCommerce-Shop optimieren',
		'detail' => 'Tracking, Checkout-Conversion und Wartung bestehender Shops.',
		'price'  => sprintf( 'Check %s', $takeover_price ),
		'track'  => 'agentur_to_woocommerce_scope',
	],
];

$workflow_steps = [
	[
		'01',
		'Einordnung',
		'Website, Ziel und Engpass klären. Sie erhalten Umfang, Festpreis und Zeitrahmen schriftlich vor dem Start.',
	],
	[
		'02',
		'Umsetzung auf Staging',
		'Sauberer WordPress-Code ohne Pagebuilder-Ballast, versioniert in Git. Ihre laufende Website bleibt unberührt.',
	],
	[
		'03',
		'Prüfung & Abnahme',
		'Mobilansicht, Ladezeit, Tastaturbedienung, echte Testanfrage bis ins Postfach oder CRM und dokumentierte Tracking-Abnahme.',
	],
	[
		'04',
		'Übergabe & Betrieb',
		'Code, Zugänge und Dokumentation gehen komplett an Sie. Optional danach monatliche Wartung mit Anfrage-Test.',
	],
];

$comparison = [
	[ 'Wenn die falschen Anfragen kommen', 'Kampagnen- und Webteam stimmen sich ab', 'dieselbe Person prüft Anzeige, Seite und Formular', true ],
	[ 'Erfahrung hinter der Umsetzung', 'je nach Team', 'eigene Kampagnen, E-Commerce und 8 Jahre B2B-Vertrieb', true ],
	[ 'Entscheidungsweg', 'Projektleitung und Fachteam getrennt', 'Entscheidung und Umsetzung in einem Gespräch', true ],
	[ 'WordPress, SEO, Tracking, CRO', 'hängt an Übergaben', 'ein gemeinsamer technischer Kontext', true ],
	[ 'Eigentum & Unabhängigkeit', 'oft Agentur-Hosting, Lizenzen oder Builder-Bindung', 'Domain, Hosting, Code und Zugänge laufen auf Ihren Namen', true ],
	[ 'Viele Rollen gleichzeitig', 'stark mit parallelen Teams', 'bewusst begrenzter Umfang', false ],
	[ 'Vertretung, SLA, 24/7', 'feste Vertretung möglich', 'keine 24/7-Bereitschaft, keine feste Vertretung', false ],
	[ 'Typischer Fit', 'großer Rollout, Ausschreibung, mehrere Gewerke', 'B2B-Website, Relaunch, Landingpage, Übernahme & Wartung', true ],
];

// Theme-gebündeltes WebP-Portrait (schnelleres LCP, keine externe Upload-Abhängigkeit).
$img_uri         = get_stylesheet_directory_uri() . '/assets/img/';
$portrait_src    = $img_uri . 'hasim-freelancer-portrait-800x1000.webp';
$portrait_srcset = $img_uri . 'hasim-freelancer-portrait-480x600.webp 480w, ' . $portrait_src . ' 800w';
$stations        = [ 'Anzeige', 'Website', 'Formular', 'Messung', 'Rückruf' ];
$handoffs        = [ 'Kampagne', 'Webentwicklung', 'Tracking', 'Vertrieb' ];
$places          = [ 'Pattensen', 'Hannover', 'Hildesheim', 'Braunschweig', 'Wolfsburg', 'Celle' ];

get_header();
?>

<div class="site-main doku agentur-decision" data-motion-page data-track-page="wordpress_agentur_hannover_decision">
	<header id="hero" class="agentur-hero" data-track-section="agentur_hero">
		<div class="agentur-breite">
			<div class="agentur-hero-text">
				<p class="agentur-label">WordPress Agentur Hannover · Direkt beim Entwickler aus Pattensen</p>
				<h1><span>WordPress Agentur Hannover.</span> Entwicklung, Relaunch und messbare Anfragen aus einer Hand.</h1>
				<p class="aufriss">Sie suchen eine WordPress-Agentur in Hannover, wollen aber direkt mit der Person arbeiten, die plant, programmiert und prüft. Ich entwickle oder übernehme Ihre Website, messe, woher Ihre Aufträge kommen, und steuere danach Ihre Werbung. Fertig ist die Arbeit erst, wenn eine echte Testanfrage bei Ihnen ankommt.</p>
				<div class="ausgang">
					<a class="tun" href="<?php echo esc_url( $contact_url ); ?>" data-track-action="cta_agentur_hero_project" data-track-category="lead_gen">Projekt einordnen <span class="pf" aria-hidden="true">→</span></a>
					<a class="tun still" href="<?php echo esc_url( $website_url . '#angebot' ); ?>" data-track-action="cta_agentur_hero_website" data-track-category="navigation">Website-Preis berechnen</a>
				</div>
				<p class="agentur-metazeile">
					<span>Websites ab <?php echo esc_html( $website_price ); ?></span>
					<span aria-hidden="true">·</span>
					<span>Übernahme-Check <?php echo esc_html( $takeover_price ); ?> netto</span>
					<span aria-hidden="true">·</span>
					<span><?php echo esc_html( $response ); ?></span>
				</p>
			</div>

			<figure class="agentur-portrait">
				<img src="<?php echo esc_url( $portrait_src ); ?>"
					srcset="<?php echo esc_attr( $portrait_srcset ); ?>"
					sizes="(max-width: 460px) calc(100vw - 2.5rem), (max-width: 1000px) 420px, 430px"
					width="800" height="1000" alt="Haşim Üner, WordPress-Entwickler aus Pattensen bei Hannover"
					fetchpriority="high" decoding="async">
				<figcaption><span>Haşim Üner</span><span>Einzelunternehmer · Pattensen</span></figcaption>
			</figure>

			<a class="agentur-proofline" href="<?php echo esc_url( $case_url ); ?>" data-track-action="agentur_hero_case" data-track-category="proof">
				<strong><?php echo esc_html( $cpl_before . ' → ' . $cpl_after ); ?></strong>
				<span>Reine Werbekosten je eigener Anfrage <?php echo esc_html( $reached_label ); ?> statt Portal-Einkaufspreis · <?php echo esc_html( $lead_count ); ?> Anfragen in <?php echo esc_html( $timeframe_dativ ); ?>, <?php echo esc_html( $sales_quote ); ?> Abschlussquote vorqualifizierter CRM-Anfragen (PV-Praxisfall, Aufbau separat)</span>
				<span class="agentur-label">Fall &amp; Methodik <span aria-hidden="true">→</span></span>
			</a>
		</div>
	</header>

	<section id="belege" aria-labelledby="belege-titel" data-track-section="agentur_proof">
		<div class="agentur-breite">
			<div class="agentur-kopfzeile">
				<div>
					<p class="agentur-label">01 · Beleg &amp; Prüfstand</p>
					<h2 id="belege-titel">Ein Ansprechpartner von der Website bis zur geprüften Anfrage.</h2>
				</div>
				<p>Fehlen passende Anfragen, liegt die Ursache selten nur in der Anzeige oder nur auf der Website. Meist geht Information zwischen Webagentur, Tracking-Dienstleister und Vertrieb verloren. Durch acht Jahre B2B-Vertrieb, eigene E-Commerce-Erfahrung und WordPress-Entwicklung prüfe und baue ich diese Strecke als eine Person.</p>
			</div>

			<figure class="agentur-strecke" aria-label="Von der Anzeige bis zum Rückruf. Häufig gibt es Übergaben zwischen Kampagne, Webentwicklung, Tracking und Vertrieb. Hier betreut Haşim Üner die Strecke mit Ihrem Vertrieb.">
				<?php foreach ( [ 'Häufig', 'Hier' ] as $row_label ) : ?>
					<?php $direct = 'Hier' === $row_label; ?>
					<div class="agentur-strecke-reihe<?php echo $direct ? ' agentur-strecke-direkt' : ''; ?>">
						<span class="agentur-label"><?php echo esc_html( $row_label ); ?></span>
						<div>
							<ol class="agentur-stationen" aria-label="Stationen bis zum Rückruf">
								<?php foreach ( $stations as $station ) : ?>
									<li><?php echo esc_html( $station ); ?></li>
								<?php endforeach; ?>
							</ol>
							<div class="agentur-klammern" aria-hidden="true">
								<?php if ( $direct ) : ?>
									<span class="agentur-klammer agentur-klammer-durchgehend">Haşim Üner · mit Ihrem Vertrieb</span>
								<?php else : ?>
									<?php foreach ( $handoffs as $handoff ) : ?>
										<span class="agentur-klammer"><?php echo esc_html( $handoff ); ?></span>
									<?php endforeach; ?>
								<?php endif; ?>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</figure>

			<div class="agentur-projektphasen">
				<h3 id="projektphasen-titel" class="agentur-phasen-titel">Was das im Projekt heißt</h3>
				<div class="agentur-szenen" data-motion="aufbau" data-motion-stagger>
					<div class="agentur-szene">
						<p class="agentur-label">Im ersten Gespräch</p>
						<h4>Welche Anfragen sind wertvoll?</h4>
						<p>Wir klären, welche Anfragen für Ihr Unternehmen zählen. Davon hängen Seitenaufbau, Inhalte und Formular ab.</p>
					</div>
					<div class="agentur-szene">
						<p class="agentur-label">Beim Bau</p>
						<h4>Das Formular fragt, was der Vertrieb braucht.</h4>
						<p>Ihre Rückfragen stehen im Formular statt in einem allgemeinen Freitextfeld. Die Messung zeigt, woher jede Anfrage kommt.</p>
					</div>
					<div class="agentur-szene">
						<p class="agentur-label">Im Betrieb</p>
						<h4>Änderung ohne Ticket.</h4>
						<p>Ich sehe mir mit Ihrem Vertrieb konkrete Anfragen an und ändere Seite, Formular oder Messung selbst. Ohne Reibungsverlust zwischen zwei Teams.</p>
					</div>
				</div>
			</div>

			<div class="agentur-fall agentur-dunkel">
				<div class="agentur-fall-zahl">
					<p class="agentur-label">Dokumentierter Praxisfall · B2B · Photovoltaik</p>
					<strong><?php echo esc_html( $cpl_before . ' → ' . $cpl_after ); ?></strong>
					<p class="agentur-metazeile">Reine Werbekosten je eigener Anfrage <?php echo esc_html( $reached_label ); ?> statt Portal-Einkaufspreis (<?php echo esc_html( $cpl_reduction ); ?>)</p>
					<div class="agentur-fall-balken" aria-hidden="true">
						<div><span>Portal-Einkauf</span><i style="--agentur-anteil: 1"></i></div>
						<div class="is-nach"><span>Eigene Werbung <?php echo esc_html( $reached_label ); ?></span><i style="--agentur-anteil: <?php echo esc_attr( number_format( $cpl_ratio, 4, '.', '' ) ); ?>"></i></div>
					</div>
				</div>
				<div class="agentur-fall-text">
					<h3>Vom Portal-Einkauf zu eigenen, vorqualifizierten Anfragen.</h3>
					<p>Für einen <?php echo esc_html( (string) $e3_canon['case_label_accusative'] ); ?> habe ich Landingpages, mehrstufige Vorqualifizierung, Browser- und Server-Side-Tracking sowie die Anbindung an Bitrix24 aufgebaut. Qualifizierte Anfragen und Abschlüsse gingen als Signal zurück an die Werbekonten.</p>
					<dl class="agentur-fall-werte">
						<div><dt>Kosten pro Anfrage</dt><dd><?php echo esc_html( $cpl_before . ' → ' . $cpl_after ); ?></dd><small>Portal-Einkauf vs. reine Werbekosten <?php echo esc_html( $reached_label ); ?></small></div>
						<div><dt>Anfragen</dt><dd><?php echo esc_html( $lead_count ); ?></dd><small>insgesamt in <?php echo esc_html( $timeframe_dativ ); ?> (alle Kanäle)</small></div>
						<div><dt>Abschlussquote</dt><dd><?php echo esc_html( $sales_quote ); ?></dd><small>vorqualifizierte CRM-Anfragen</small></div>
					</dl>
					<a class="agentur-textlink" href="<?php echo esc_url( $case_url ); ?>" data-track-action="agentur_proof_case" data-track-category="proof">Methodik und Zahlen im Detail <span aria-hidden="true">→</span></a>
					<p class="agentur-metazeile">Aufbau- und Betreuungskosten kommen bei eigenen Kampagnen hinzu. Keine Erfolgszusage für Ihr Projekt.</p>
				</div>
			</div>

			<div class="agentur-beleg-kopf">
				<h3 class="agentur-phasen-titel">Öffentlich prüfbare Projekte und technischer Prüfstand</h3>
			</div>

			<div class="beleg-links">
				<?php foreach ( $public_projects as $project ) : ?>
					<?php $project_hook = $project_hooks[ $project['name'] ] ?? 'agentur_proof_project'; ?>
					<a class="beleg-link" href="<?php echo esc_url( $project['url'] ); ?>" target="_blank" rel="noopener" data-track-action="<?php echo esc_attr( $project_hook ); ?>" data-track-category="proof">
						<span class="agentur-label"><?php echo esc_html( $project['role'] ); ?></span>
						<strong><?php echo esc_html( $project['name'] ); ?> ↗</strong>
						<span><?php echo esc_html( $project['text'] ); ?></span>
					</a>
				<?php endforeach; ?>
				<a class="beleg-link" href="<?php echo esc_url( $references_url ); ?>" data-track-action="agentur_proof_references" data-track-category="proof">
					<span class="agentur-label">Alle Referenzen</span>
					<strong>Projektübersicht &amp; eigener Shop</strong>
					<span>Reale URLs mit meinem Beitrag je Projekt sowie mein früherer eigener Shopify-Shop Domdar.</span>
				</a>
				<a class="beleg-link" href="<?php echo esc_url( $case_url ); ?>" data-track-action="agentur_proof_case" data-track-category="proof">
					<span class="agentur-label">Dokumentierter Fall</span>
					<strong>Methodik und Zahlen</strong>
					<span>Einkaufspreis, Werbekosten, Anlaufzeit und Grenzen sauber getrennt dargestellt.</span>
				</a>
			</div>

			<ul class="agentur-pruefstand" aria-label="Technische Nachweise zum Selbstprüfen">
				<li>
					<span class="agentur-label">01 · Ladezeit selbst messen</span>
					<strong>Diese Seite bei PageSpeed Insights</strong>
					<p>Messen Sie Ladezeit, Layoutstabilität und Barrierefreiheit dieser Landingpage unabhängig im Google-Prüftool.</p>
					<a class="satzlink" href="<?php echo esc_url( $psi_url ); ?>" target="_blank" rel="noopener" data-track-action="agentur_proof_pagespeed" data-track-category="proof">Messung öffnen ↗</a>
				</li>
				<li>
					<span class="agentur-label">02 · Offener Quellcode &amp; CI</span>
					<strong>Jede Änderung automatisch geprüft</strong>
					<p>Der Code dieser Website liegt offen auf GitHub. Vor jedem Livegang laufen PHP-, CSS-, Barrierefreiheits- und Browser-Tests.</p>
					<a class="satzlink" href="<?php echo esc_url( $github_url ); ?>" target="_blank" rel="noopener" data-track-action="agentur_proof_github" data-track-category="proof">Repository ansehen ↗</a>
				</li>
				<li>
					<span class="agentur-label">03 · Anfrage-Monitor</span>
					<strong>Wöchentlich echte Testanfragen</strong>
					<p>Ein automatisierter Monitor schickt wöchentlich eine Testanfrage durch mein Formular und prüft Postfach und CRM-Übergabe.</p>
					<a class="satzlink" href="<?php echo esc_url( $maintenance_url ); ?>" data-track-action="agentur_proof_monitor" data-track-category="proof">Wie der Anfrage-Test läuft →</a>
				</li>
			</ul>
		</div>
	</section>

	<section id="vergleich" class="agentur-dunkel" aria-labelledby="vergleich-titel" data-track-section="agentur_comparison">
		<div class="agentur-breite">
			<div class="agentur-kopfzeile">
				<div>
					<p class="agentur-label">02 · Größere Agentur oder direkt</p>
					<h2 id="vergleich-titel">Nicht das Etikett entscheidet. Ihr Projekt entscheidet.</h2>
				</div>
				<p>Ich bin Einzelunternehmer und erfinde kein Team. Jede Übergabe kostet Kontext; manche Vorhaben brauchen trotzdem mehrere parallele Rollen. So sehen Sie klar, welches Modell Ihr Risiko senkt.</p>
			</div>

			<table class="agentur-tabelle" role="table" aria-labelledby="vergleich-titel">
				<thead role="rowgroup">
					<tr role="row">
						<th scope="col" role="columnheader">Anforderung</th>
						<th scope="col" role="columnheader">Größere Agentur</th>
						<th scope="col" role="columnheader">Direkt mit Haşim Üner</th>
					</tr>
				</thead>
				<tbody role="rowgroup">
					<?php foreach ( $comparison as [ $requirement, $agency, $direct_service, $emphasized ] ) : ?>
						<tr role="row">
							<th scope="row" role="rowheader"><?php echo esc_html( $requirement ); ?></th>
							<td role="cell" data-k="Größere Agentur"><?php echo esc_html( $agency ); ?></td>
							<td role="cell" data-k="Direkt">
								<?php if ( $emphasized ) : ?>
									<strong><?php echo esc_html( $direct_service ); ?></strong>
								<?php else : ?>
									<?php echo esc_html( $direct_service ); ?>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>

			<div class="agentur-vergleich-grenze">
				<blockquote class="agentur-versprechen">
					<p class="agentur-label">Übergabe-Prinzip</p>
					<p><?php echo esc_html( HU_HANDOVER_PROMISE ); ?></p>
				</blockquote>
				<div>
					<p class="agentur-label">Wann eine größere Agentur besser passt</p>
					<p>Große Shop-Systeme mit ERP-Teams, reine Marken- und Design-Relaunches, vertragliche 24/7-Bereitschaft oder mehrere volle Projektteams parallel. In diesen Fällen sage ich das im ersten Gespräch offen.</p>
					<a class="agentur-textlink" href="<?php echo esc_url( home_url( '/' ) ); ?>" data-track-action="cta_vergleich_direkt" data-track-category="navigation">Wie die direkte Zusammenarbeit im Detail abläuft <span aria-hidden="true">→</span></a>
				</div>
			</div>
		</div>
	</section>

	<section id="zusammenarbeit" aria-labelledby="zusammenarbeit-titel" data-track-section="agentur_collaboration">
		<div class="agentur-breite">
			<div class="agentur-kopfzeile">
				<div>
					<p class="agentur-label">03 · Angebote, Preise &amp; Ablauf</p>
					<h2 id="zusammenarbeit-titel">Drei klare Einstiege statt unklarer Pakete.</h2>
				</div>
				<p>Wählen Sie den Einstieg passend zu Ihrer Lage. Alle Preise sind netto und stehen fest, bevor ich mit der Umsetzung beginne.</p>
			</div>

			<div class="agentur-einstiege" data-motion="aufbau" data-motion-stagger>
				<?php foreach ( $entries as $entry ) : ?>
					<article class="agentur-einstieg">
						<p class="agentur-label"><?php echo esc_html( $entry['nr'] ); ?></p>
						<h3><?php echo esc_html( $entry['title'] ); ?></h3>
						<p class="agentur-einstieg-preis"><?php echo esc_html( $entry['price'] ); ?></p>
						<p class="agentur-einstieg-note"><?php echo esc_html( $entry['note'] ); ?></p>
						<ul>
							<?php foreach ( $entry['points'] as $point ) : ?>
								<li><?php echo esc_html( $point ); ?></li>
							<?php endforeach; ?>
						</ul>
						<a class="satzlink" href="<?php echo esc_url( $entry['url'] ); ?>" data-track-action="<?php echo esc_attr( $entry['track'] ); ?>" data-track-category="navigation"><?php echo esc_html( $entry['cta'] ); ?> <span aria-hidden="true">→</span></a>
					</article>
				<?php endforeach; ?>
			</div>

			<p class="agentur-preisgrenze"><strong>Leistungsgrenze:</strong> Alle Beträge sind Nettopreise. Domain, Hosting, kostenpflichtige Drittanbieter-Lizenzen, Fotografie, Rechtstexte und laufendes Werbebudget sind nicht enthalten und laufen direkt auf Ihren Namen.</p>

			<h3 class="agentur-phasen-titel agentur-subtitel">Alle Leistungen im Überblick</h3>
			<nav aria-label="Leistungen">
				<ul class="agentur-index" data-motion="rueckmeldung">
					<?php foreach ( $services as $service ) : ?>
						<li>
							<a href="<?php echo esc_url( $service['url'] ?? hu_get_commercial_route( $service['key'] ) ); ?>" data-track-action="<?php echo esc_attr( $service['track'] ); ?>" data-track-category="internal_link">
								<span class="agentur-label"><?php echo esc_html( $service['label'] ); ?></span>
								<strong><?php echo esc_html( $service['title'] ); ?></strong>
								<span><?php echo esc_html( $service['detail'] ); ?></span>
								<span class="agentur-index-preis"><?php echo esc_html( $service['price'] ); ?></span>
								<span class="agentur-index-pfeil" aria-hidden="true">→</span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>

			<h3 class="agentur-phasen-titel agentur-subtitel">So läuft ein Projekt ab</h3>
			<ol class="agentur-ablauf" data-motion="aufbau" data-motion-stagger>
				<?php foreach ( $workflow_steps as [ $nr, $step_title, $step_text ] ) : ?>
					<li>
						<span class="agentur-label"><?php echo esc_html( $nr ); ?></span>
						<strong><?php echo esc_html( $step_title ); ?></strong>
						<p><?php echo esc_html( $step_text ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>

			<div class="ausgang">
				<a class="tun" href="<?php echo esc_url( $contact_url ); ?>" data-track-action="cta_agentur_collaboration_project" data-track-category="lead_gen">Projekt einordnen <span class="pf" aria-hidden="true">→</span></a>
			</div>
		</div>
	</section>

	<section id="woocommerce" aria-labelledby="woocommerce-titel" data-track-section="agentur_woocommerce">
		<div class="agentur-breite agentur-shop">
			<div>
				<p class="agentur-label">04 · Arbeit am Bestand</p>
				<h2 id="woocommerce-titel">Bestehende WooCommerce-Shops prüfen und absichern.</h2>
				<p>Ihr Shop läuft bereits und verliert Bestellungen oder saubere Kaufdaten. Ich prüfe Plugins, Ladezeiten und Kasse, behebe technische Hürden auf Staging und übernehme auf Wunsch die laufende Shop-Wartung für <?php echo esc_html( $shop_care_price ); ?> netto im Monat.</p>
				<p class="agentur-shop-grenze">Den Umfang klären wir anhand Ihres bestehenden Shops, seiner Plugins und Schnittstellen. Sie planen einen neuen Shop oder einen Relaunch (ab <?php echo esc_html( $shop_new_price ); ?> netto)? Dafür gibt es meine <a class="satzlink" href="<?php echo esc_url( $shop_hub_url ); ?>" data-track-action="agentur_to_woocommerce_hub" data-track-category="internal_link">WooCommerce-Seite für Hannover</a> mit dem Bereich <a class="satzlink" href="<?php echo esc_url( $shop_hub_url . '#neubau' ); ?>" data-track-action="agentur_to_woocommerce_new" data-track-category="internal_link">WooCommerce-Neubau und Relaunch</a>.</p>
				<div class="ausgang">
					<a class="tun still" href="<?php echo esc_url( $shop_contact_url ); ?>" data-track-action="cta_agentur_woocommerce_project" data-track-category="lead_gen">Bestehenden Shop prüfen lassen <span class="pf" aria-hidden="true">→</span></a>
				</div>
			</div>
			<ul class="agentur-pruefliste" aria-label="Was ich am Shop prüfe">
				<li>Übernahme-Check für <?php echo esc_html( $takeover_price ); ?> netto, schriftlicher Befund</li>
				<li>Werden Käufe und Bestellwerte korrekt gemessen?</li>
				<li>Wo hakt es in Warenkorb und Checkout?</li>
				<li>Änderungen zuerst auf Staging, Wartung <?php echo esc_html( $shop_care_price ); ?> / Monat</li>
			</ul>
		</div>
	</section>

	<section id="hannover" aria-labelledby="hannover-titel" data-track-section="agentur_local">
		<div class="agentur-breite">
			<div class="agentur-kopfzeile">
				<div>
					<p class="agentur-label">05 · Lokal erreichbar</p>
					<h2 id="hannover-titel">Pattensen bei Hannover. Vor Ort, wenn es hilft.</h2>
				</div>
				<p>Kein Büro in der Innenstadt, sondern direkter Kontakt aus Pattensen im Süden der Region Hannover. Workshops, Kick-offs und Abnahmen vor Ort sind nach Vereinbarung in der gesamten Region und in Niedersachsen möglich. Umsetzung, Tracking und laufende Abstimmung laufen remote im ganzen DACH-Raum.</p>
			</div>

			<p class="agentur-orte" role="group" aria-label="Vor Ort in <?php echo esc_attr( implode( ', ', $places ) ); ?>">
				<?php foreach ( $places as $index => $place ) : ?>
					<?php if ( $index > 0 ) : ?>
						<span class="agentur-ort-trenner" aria-hidden="true">·</span>
					<?php endif; ?>
					<span class="agentur-ort"><?php echo esc_html( $place ); ?></span>
				<?php endforeach; ?>
			</p>

			<dl class="agentur-ort-fakten">
				<div><dt class="agentur-label">Sitz</dt><dd>Pattensen bei Hannover</dd></div>
				<div><dt class="agentur-label">Vor Ort</dt><dd>Region Hannover &amp; Niedersachsen nach Vereinbarung</dd></div>
				<div><dt class="agentur-label">Remote</dt><dd>Deutschland, Österreich, Schweiz</dd></div>
			</dl>
		</div>
	</section>

	<section id="faq" aria-labelledby="faq-titel" data-track-section="agentur_faq">
		<div class="agentur-breite agentur-faq">
			<div class="agentur-faq-kopf">
				<p class="agentur-label">06 · Vor der Entscheidung</p>
				<h2 id="faq-titel">Fragen zur WordPress Agentur in Hannover.</h2>
				<p>Ihre Frage fehlt? Schreiben Sie kurz Ihr Anliegen. Antwort <?php echo esc_html( $response_value ); ?>.</p>
			</div>

			<?php if ( ! empty( $faqs ) ) : ?>
				<?php // name= öffnet immer nur eine Antwort; data-faq-group ist der JS-Rückfall in nexus-core.js. ?>
				<div class="agentur-fragen" data-motion="rueckmeldung" data-faq-group>
					<?php foreach ( $faqs as $index => $item ) : ?>
						<?php
						$question = isset( $item['question'] ) ? (string) $item['question'] : '';
						$answer   = isset( $item['answer'] ) ? (string) $item['answer'] : '';
						if ( '' === $question || '' === $answer ) {
							continue;
						}
						$link         = $item['link'] ?? null;
						$answer_parts = $link ? explode( $link['label'], $answer, 2 ) : [];
						?>
						<details name="agentur-faq">
							<summary data-track-action="agentur_faq_open" data-track-label="<?php echo esc_attr( (string) ( $index + 1 ) ); ?>" data-track-category="engagement" data-track-section="agentur_faq"><?php echo esc_html( $question ); ?></summary>
							<p class="antwort"><?php
								if ( 2 === count( $answer_parts ) ) {
									echo esc_html( $answer_parts[0] );
									?><a class="satzlink" href="<?php echo esc_url( $link['url'] ); ?>" data-track-action="cta_faq_performance" data-track-category="navigation"><?php echo esc_html( $link['label'] ); ?></a><?php
									echo esc_html( $answer_parts[1] );
								} else {
									echo esc_html( $answer );
								}
							?></p>
						</details>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section id="anfrage" class="agentur-dunkel" aria-labelledby="anfrage-titel" data-track-section="agentur_final_cta">
		<div class="agentur-breite agentur-abschluss">
			<img src="<?php echo esc_url( $portrait_src ); ?>" width="800" height="1000" loading="lazy" decoding="async" alt="">
			<div>
				<p class="agentur-label">Nächster Schritt</p>
				<h2 id="anfrage-titel">Passende Verantwortung statt Agentur-Umwege.</h2>
				<p>Drei Angaben reichen: Website, Ziel, Engpass. Sie bekommen eine klare Einordnung. Auch ein ehrliches Nein, wenn eine größere Agentur besser zu Ihrem Vorhaben passt.</p>
				<div class="ausgang">
					<a class="tun" href="<?php echo esc_url( $contact_url ); ?>" data-track-action="cta_agentur_final_project" data-track-category="lead_gen">Projekt einordnen <span class="pf" aria-hidden="true">→</span></a>
					<a class="tun still" href="<?php echo esc_url( $website_url . '#angebot' ); ?>" data-track-action="cta_agentur_final_website" data-track-category="navigation">Website-Preis berechnen</a>
				</div>
				<p class="agentur-direktkontakt">
					<a href="<?php echo esc_url( $contact_mailto ); ?>" data-track-action="agentur_close_mail" data-track-category="lead_gen"><?php echo esc_html( $contact_email ); ?></a>
					<span aria-hidden="true">·</span>
					<a href="<?php echo esc_url( $contact_tel ); ?>" data-track-action="agentur_close_phone" data-track-category="lead_gen"><?php echo esc_html( $contact_phone ); ?></a>
				</p>
				<p class="agentur-metazeile">Ausgang: Umfang, passende Angebotsseite oder ein klares Nein. Kein Pflicht-Relaunch. <?php echo esc_html( $response ); ?></p>
			</div>
		</div>
	</section>
</div>
<?php
get_footer();
