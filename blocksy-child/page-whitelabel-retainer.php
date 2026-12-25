<?php
/**
 * Template Name: Whitelabel & Weiterentwicklung
 * Description: White-Label WordPress und Tracking für Agenturen.
 *
 * Acht Stationen auf der bestehenden Strecke. Dunkel sind nur die beiden
 * Messinstrumente: der sich selbst prüfende Hero und die Margen-Tafel.
 * Fakten kommen aus inc/canon/. Der bestehende Formularvertrag bleibt.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$whitelabel_fit_url = function_exists( 'nexus_get_whitelabel_calendar_url' )
	? nexus_get_whitelabel_calendar_url()
	: 'https://cal.com/hasim-uener/whitelabel-fit-gesprach?overlayCalendar=true';

// Bestehenden Anfrageweg und die beiden Posteingangs-Kontexte erhalten.
$wl_page_url = get_permalink();
if ( ! $wl_page_url ) {
	$wl_page_url = function_exists( 'nexus_get_whitelabel_page_url' )
		? nexus_get_whitelabel_page_url()
		: home_url( '/whitelabel-retainer/' );
}

$wl_form_anchor = '#aufgabe';
$wl_form_url    = static function ( $case ) use ( $wl_page_url, $wl_form_anchor ) {
	return add_query_arg(
		[
			'type' => 'whitelabel',
			'case' => $case,
		],
		$wl_page_url
	) . $wl_form_anchor;
};
$wl_form_task_url  = $wl_form_url( 'aufgabe' );
$wl_form_offer_url = $wl_form_url( 'angebotsphase' );
$wl_form_later_url = $wl_form_url( 'vormerken' );
$wl_form_endpoint  = rest_url( 'nexus/v1/whitelabel-request' );

$imprint_url  = home_url( '/impressum/' );
$privacy_url  = home_url( '/datenschutz/' );
$current_year = wp_date( 'Y' );

$wl_routes     = function_exists( 'hu_get_commercial_route_map' ) ? hu_get_commercial_route_map() : [];
$wl_home_url   = $wl_routes['home'] ?? home_url( '/' );
$wl_brand_text = function_exists( 'hu_get_site_wordmark_text' ) ? hu_get_site_wordmark_text() : 'HAŞIM ÜNER';
$wl_home_label = sprintf(
	/* translators: %s: site or brand name. */
	__( 'Startseite - %s', 'blocksy-child' ),
	$wl_brand_text
);

/*
 * Reduzierte Seitennavigation: Die Seite ist die Landeseite der
 * Akquise-Mails. Gebaut aus der .leiste des Systems, ohne Klappblatt, in
 * template-parts/whitelabel-header.php; schmal bleiben Wortmarke und Tuer. Die
 * Anker markiert whitelabel.js, solange ihr Abschnitt im Blick ist
 * (aria-current="location").
 */
$wl_nav = [
	[ '#lieferfelder', 'Leistungen', 'nav_whitelabel_services' ],
	[ '#proof', 'Belege', 'nav_whitelabel_proof' ],
	[ '#zusammenarbeit', 'Ablauf', 'nav_whitelabel_process' ],
	[ '#einstieg', 'Preise', 'nav_whitelabel_pricing' ],
	[ '#faq', 'Fragen', 'nav_whitelabel_faq' ],
];

remove_action( 'wp_body_open', 'nexus_render_site_header', 20 );
add_action(
	'wp_body_open',
	static function () use ( $wl_home_url, $wl_brand_text, $wl_home_label, $wl_form_task_url, $wl_nav ) {
		get_template_part(
			'template-parts/whitelabel-header',
			null,
			[
				'home_url'   => $wl_home_url,
				'brand'      => $wl_brand_text,
				'home_label' => $wl_home_label,
				'form_url'   => $wl_form_task_url,
				'nav'        => $wl_nav,
			]
		);
	},
	20
);

get_header();

$fest = static function ( $value ) {
	// Betrag und Einheit bleiben in einer Zeile.
	return str_replace( [ ' €', ' %' ], [ "\u{00A0}€", "\u{00A0}%" ], (string) $value );
};
$liste = static function ( $value ) {
	// Der Trennpunkt hängt am vorigen Wort, damit keine Zeile mit „·“ beginnt.
	return str_replace( ' · ', "\u{00A0}· ", (string) $value );
};

$response_short    = hu_response_promise_short();
$response_sentence = hu_response_promise( 'sentence' );
$contact_email     = hu_get_contact_email();
$about_url         = $wl_routes['about'] ?? home_url( '/hasim-uener/' );
$tracking_b2b_url  = ( $wl_routes['tracking_b2b'] ?? home_url( '/server-side-tracking-b2b/' ) ) . '#pakete';
$img_uri           = get_stylesheet_directory_uri() . '/assets/img/';
$github_url        = 'https://github.com/Hasim-Uner/meine-wordpress-site-2fe6f514';
$psi_url           = 'https://pagespeed.web.dev/analysis?url=' . rawurlencode( $wl_page_url );

/*
 * Pruefprotokoll: was der Deploy ueber den Live-Stand dieser Seite
 * geschrieben hat (inc/helpers-provisioning.php, deploy.yml). Nur Werte aus der Datei;
 * fehlt einer, faellt seine Angabe weg statt geschaetzt zu werden.
 */
$deploy        = nexus_get_deploy_proof();
$deploy_short  = substr( $deploy['sha'], 0, 7 );
$deploy_clean  = $deploy['checks_total'] > 0 && $deploy['checks_passed'] === $deploy['checks_total'];
$deploy_checks = $deploy['checks_total'] > 0 ? sprintf( '%d von %d bestanden', $deploy['checks_passed'], $deploy['checks_total'] ) : '';
$deploy_when   = $deploy['deployed_at'] > 0 ? (string) wp_date( 'd.m.Y · H:i', $deploy['deployed_at'] ) : '';
// Google-Schwelle fuer eine gute LCP (web.dev/articles/lcp): 2,5 Sekunden.
// Der angezeigte Wert haengt auch von der aktuellen Besucher-Verbindung ab.
$lcp_grenze    = 'Eure Verbindung · Richtwert bis 2,5 s';
$neuer_tab     = '<span class="nur-vorlesen"> (öffnet in neuem Tab)</span>';

$retainer_price    = $fest( hu_whitelabel_price( 'retainer', 'display_hours_plain', hu_whitelabel_price( 'retainer' ) ) );

/*
 * Texte des Formulars je Weg. Der Server rendert immer `aufgabe`, weil die
 * Route gecacht wird; whitelabel.js setzt den Weg aus ?case= und tauscht
 * diese Texte. Die Wege selbst stehen in hu_whitelabel_request_cases().
 */
$task_texts    = [
	'label'       => 'Konkrete Aufgabe',
	'field'       => 'Was soll umgesetzt oder geklärt werden?',
	'placeholder' => 'Zum Beispiel: Unser Kunde braucht ein Anfrageformular in WordPress. Die Anfragen sollen ins vorhandene CRM gelangen …',
	'hint'        => 'Aufgabe, vorhandenes Setup und gewünschtes Ergebnis. Bitte keine Passwörter oder Kundendaten senden.',
	'error'       => 'Bitte die Aufgabe kurz beschreiben. Ein bis zwei Sätze genügen.',
	'submit'      => 'Aufgabe senden',
];
$wl_case_texts = [
	'aufgabe'       => $task_texts,
	'angebotsphase' => array_merge( $task_texts, [
		'label'       => 'Technische Einschätzung zur Angebotsphase',
		'field'       => 'Was müsst ihr vor dem Angebot klären?',
		'placeholder' => 'Zum Beispiel: Können wir die bestehende Buchung in WordPress übernehmen?',
		'hint'        => 'Was wünscht sich der Kunde und wann braucht ihr die Einschätzung? Bitte keine Kundendaten senden.',
		'submit'      => 'Einschätzung anfragen',
	] ),
	'vormerken'     => [
		'label'       => 'Für das nächste Projekt vormerken',
		'field'       => 'Womit arbeitet ihr, und was steht als Nächstes an?',
		'placeholder' => 'Zum Beispiel: WordPress mit Elementor, meist Landingpages für B2B-Kunden. Im Frühjahr stehen zwei Relaunches an …',
		'hint'        => 'Stack, typische Aufgaben und ungefähr, wann ihr Unterstützung braucht. Bitte keine Passwörter oder Kundendaten senden.',
		'error'       => 'Bitte kurz schreiben, womit ihr arbeitet. Zwei Sätze genügen.',
		'submit'      => 'Vormerken lassen',
	],
];

$faq_items           = nexus_get_whitelabel_faq_items();
$wl_access_options   = hu_whitelabel_request_access_options();
$wl_referral_options = function_exists( 'nexus_get_inquiry_referral_options' ) ? nexus_get_inquiry_referral_options() : [];

$references     = hu_whitelabel_reference_projects();
$reference_n    = count( $references );

// Sieben lokale Prüfungen, ohne eingetragene Ergebnisse.
$protocol = [
	[ 'ueberschriften', 'Überschriften', 'Genau eine H1, jede H2 mit Sprunganker.' ],
	[ 'bilder', 'Bilder', 'Jedes Bild hat ein Alt-Attribut, eine Breite und eine Höhe.' ],
	[ 'formular', 'Pflichtfelder', 'Jedes Pflichtfeld hat eine Beschriftung.' ],
	[ 'neuer-tab', 'Neuer Tab', 'Links mit neuem Tab haben einen Texthinweis und sind mit noopener gekennzeichnet.' ],
	[ 'lcp', 'Ladezeit (LCP)', 'Bis das größte Element steht. Der Browser misst diesen Besuch.' ],
	[ 'cookies', 'Cookies', 'Der Browser zählt die für diese Seite lesbaren Cookies.' ],
	[ 'schema', 'Strukturierte Daten', 'Die JSON-LD-Blöcke lassen sich lesen und enthalten typisierte Einträge.' ],
];

/*
 * Vier Arten von Aufgaben. Jede beginnt mit der Lage, in der Agenturen einen
 * Freelancer suchen (Auftragsspitzen, Tracking, CRM-Anbindung,
 * Barrierefreiheit), und endet mit dem, was die Agentur konkret abnimmt.
 */
$wl_chip_tones = [
	'WordPress'               => 'bau',
	'Templates'               => 'bau',
	'Landingpages'            => 'bau',
	'Content-System'          => 'bau',
	'Ladezeit'                => 'messung',
	'Technisches SEO'         => 'messung',
	'Tracking'                => 'messung',
	'GA4'                     => 'messung',
	'Tag Manager'             => 'messung',
	'Consent Mode'            => 'messung',
	'Server-Side-Tracking'    => 'messung',
	'Anfragestrecken'         => 'vertrieb',
	'Formular'                => 'vertrieb',
	'Mailversand'             => 'vertrieb',
	'CRM'                     => 'vertrieb',
	'CRM-Anbindung'           => 'vertrieb',
	'Barrierefreiheit'        => 'qualitaet',
	'WCAG 2.1 AA'             => 'qualitaet',
	'BFSG'                    => 'qualitaet',
	'Informationsarchitektur' => 'qualitaet',
	'Git'                     => 'qualitaet',
	'Workflow'                => 'qualitaet',
];

$services = [
	[
		'anlass'  => 'Design ist freigegeben, euer Team ist voll.',
		'tags'    => 'WordPress · Templates · Landingpages · Ladezeit · Technisches SEO',
		'text'    => 'Ich baue Landingpages, Templates und Komponenten sauber in eurem bestehenden WordPress oder übernehme ein angefangenes Projekt. Ladezeit und technisches SEO erledige ich direkt im Code statt über zusätzliche Plugins.',
		'abnahme' => 'Auf Staging vergleicht ihr die Seite direkt mit eurem Entwurf, prüft mobil und gebt erst danach für Live frei.',
	],
	[
		'anlass'  => 'GA4 zeigt andere Zahlen als der Vertrieb eures Kunden.',
		'tags'    => 'Tracking · GA4 · Tag Manager · Consent Mode',
		'text'    => 'Ich prüfe und korrigiere GA4, Google Tag Manager und Consent Mode sauber im bestehenden Setup. Braucht der Kunde Server-Side Tracking oder Meta CAPI, legen wir Events und Datenflüsse vorab fest.',
		'abnahme' => 'Schriftlicher Messplan plus Testprotokoll: Jedes vereinbarte Event wird vor Übergabe ausgelöst und nachweisbar dokumentiert.',
	],
	[
		'anlass'  => 'Anfragen landen im Postfach statt sauber im Kunden-CRM.',
		'tags'    => 'Anfragestrecken · Formular · Mailversand · CRM',
		'text'    => 'Ich baue die Formularstrecke mit Vorqualifizierung, ordne jedes Feld sauber zu und verbinde WordPress zuverlässig mit Mailversand oder dem CRM eures Kunden.',
		'abnahme' => 'Ihr schickt selbst eine Testanfrage ab und prüft im Ziel-Postfach oder CRM, ob jedes Feld und die Quelle sauber ankommen.',
	],
	[
		'anlass'  => 'Euer Kunde fordert WCAG-Konformität fürs BFSG.',
		'tags'    => 'Barrierefreiheit · WCAG 2.1 AA · BFSG',
		'text'    => 'Ich prüfe die vereinbarten Templates gegen WCAG 2.1 AA (Tastaturführung, Fokus-Ringe, Kontraste, Formularmeldungen, Semantik) und behebe technische Barrieren direkt in Theme und Templates.',
		'abnahme' => 'Protokoll je Template mit jedem Befund, der umgesetzten Korrektur und dem Ergebnis der Nachprüfung.',
	],
];

$service_names = [ 'WordPress', 'Tracking', 'CRM-Strecke', 'Barrierefreiheit' ];
$service_evidence = [
	[ 'Erst risikofrei an einem echten Ticket testen.', '#test-sprint', 'whitelabel_field_sprint', 'Zum Test-Sprint' ],
	[ 'Festpreis nach Umfangsklärung, ohne Überraschung.', '#einstieg', 'whitelabel_field_prices', 'Zu den Agenturpreisen' ],
	[ 'Testanfrage bis ins CRM ist fester Teil der Abnahme.', '#zusammenarbeit', 'whitelabel_field_process', 'Zum Ablauf' ],
	[ 'Alle Prüfkriterien laufen live direkt auf dieser Seite.', '#protokoll', 'whitelabel_field_protocol', 'Zum Protokoll' ],
];
$entry_projects = [
	[ 'id' => 'test-sprint', 'key' => 'test_sprint', 'name' => 'Test-Sprint', 'lage' => 'Ihr prüft Tempo, Code-Qualität und Kommunikation ohne Risiko an einem echten Backlog-Ticket.', 'text' => 'Eine klar abgegrenzte WordPress-Aufgabe, zum Beispiel ein Formularproblem beheben oder ein Template umbauen. Höchstens ein Arbeitstag, inklusive Funktionstest, Doku und einer Korrekturrunde.', 'more' => 'Umfangsgrenze: kein vollständiger Relaunch, keine komplette Landingpage und kein komplettes Tracking-Setup. Externe Lizenzen separat.', 'track' => 'cta_whitelabel_entry_task_brief' ],
	[ 'id' => 'angebot-tracking-audit', 'key' => 'tracking_audit', 'name' => 'Tracking-Audit', 'lage' => 'Zahlen in Analytics und CRM widersprechen sich oder der Consent Mode greift unsauber.', 'text' => 'Tiefenprüfung von GA4, Tag Manager und Consent-Logik. Ihr erhaltet einen klaren Befundbericht und eine nach Wirkung priorisierte To-do-Liste.', 'track' => 'cta_whitelabel_offer_audit' ],
	[ 'id' => 'angebot-server-side', 'key' => 'server_side', 'name' => 'Server-Side-Setup', 'lage' => 'Kampagnen brauchen belastbares serverseitiges Tracking trotz Browser-Restriktionen.', 'text' => 'Vollständiges Server-Container-, Event- und Consent-Setup, sauber dokumentiert und direkt in den Accounts eures Kunden übergeben.', 'track' => 'cta_whitelabel_offer_server_side' ],
	[ 'id' => 'angebot-landingpage', 'key' => 'landingpage', 'name' => 'Landingpage', 'lage' => 'Entwurf und Text liegen vor. Jetzt fehlt die saubere Umsetzung bis zur ersten Anfrage.', 'text' => 'Schnelle WordPress-Umsetzung inklusive Formularstrecke und vereinbarter Conversion-Messung, abgenommen auf Staging und bereit für Traffic.', 'track' => 'cta_whitelabel_offer_landingpage' ],
];
$margin_rows = hu_whitelabel_margin_rows();
$hero_margin = $margin_rows ? reset( $margin_rows ) : null;

/*
 * Margen-Rechner: Die Agentur rechnet mit ihrem eigenen Kundenpreis. Alle
 * Betraege kommen aus dem Preis-Kanon. Einen Startwert ueber dem Agenturpreis
 * gibt es nur dort, wo ich fuer denselben Umfang einen oeffentlichen
 * Endkundenpreis nenne (Server-Side-Setup); sonst beginnt der Regler bei
 * meinem Preis, also bei null Marge.
 */
$calc_rows = [];
foreach ( [ 'tracking_audit' => 'Tracking-Audit', 'server_side' => 'Server-Side-Setup', 'landingpage' => 'Landingpage' ] as $calc_key => $calc_name ) {
	$calc_agency = (int) hu_whitelabel_price( $calc_key, 'value' );
	if ( $calc_agency <= 0 ) {
		continue;
	}
	$calc_start = $calc_agency;
	if ( $hero_margin && $calc_key === $hero_margin['key'] ) {
		$calc_start = (int) $hero_margin['retail_value'];
	}
	$calc_rows[] = [
		'key'    => $calc_key,
		'name'   => $calc_name,
		'agency' => $calc_agency,
		'start'  => $calc_start,
		'public' => $calc_start > $calc_agency,
	];
}
$calc_first = null;
foreach ( $calc_rows as $calc_row ) {
	if ( $calc_row['public'] ) {
		$calc_first = $calc_row;
		break;
	}
}
if ( ! $calc_first && $calc_rows ) {
	$calc_first = $calc_rows[0];
}
$process = [
	[ 'Aufgabe', 'Schickt mir Ziel, Wunschtermin und den aktuellen Stand. Ich melde mich mit klaren Rückfragen statt langem Vorgespräch.' ],
	[ 'Festpreis', 'Umfang, verbindlicher Festpreis, Liefertermin und Abnahmekriterien stehen schriftlich, bevor ihr eurem Kunden zusagt.' ],
	[ 'Umsetzung', 'Gebaut wird sauber auf Staging in eurem Workflow. Zeichnet sich eine Verzögerung ab, erfahrt ihr es sofort, nicht am Liefertag.' ],
	[ 'Abnahme', 'Ihr prüft gegen die vereinbarten Kriterien und gebt Live frei. Fehler in meiner Lieferung behebe ich ohne Berechnung, auch nach der Abnahme. Zusatzwünsche kalkulieren wir getrennt.' ],
	[ 'Übergabe', 'Code, Dokumentation und Zugänge liegen sauber in euren Accounts. Euer Team kann jederzeit ohne mich weiterarbeiten.' ],
];
$safeguards = [
	[ 'Zugänge', 'Ihr vergebt einen eigenen Projektzugang und entzieht ihn jederzeit per Klick, ohne Rückfragen.' ],
	[ 'Vertraulichkeit', 'NDA, bevor ich erste Kundendaten sehe. Bei personenbezogenen Daten schließen wir zusätzlich direkt einen AV-Vertrag.' ],
	[ 'Dokumentation', 'Aufbau, getroffene Entscheidungen und offene Punkte halte ich so fest, dass jedes Teammitglied sofort übernehmen kann.' ],
	[ 'Ausstieg', 'Einzelprojekte enden sauber mit der Abnahme. Im Monatskontingent gilt eine vorab vereinbarte, kurze Kündigungsfrist ohne Verlängerungsfalle.' ],
];

// Mono-Marke eines Abschnitts auf der Linie, wie auf der Startseite.
$marke = static function ( $nr, $name ) {
	return sprintf(
		'<div class="st-rail" aria-hidden="true"><span class="st-rail__fuellung" data-st-fuellung></span><span class="st-rail__punkt"></span></div><p class="st-marke"><span class="st-marke__nr">%1$s</span> <span class="st-marke__name">%2$s</span></p>',
		esc_html( $nr ),
		esc_html( $name )
	);
};
?>

<div class="doku st wl-page" id="top" data-track-section="whitelabel_page" data-st data-st-final>

	<section class="st-abschnitt st-hero st-messflaeche wl-hero tafel" id="hero" aria-labelledby="wl-title" data-st-abschnitt="01" data-track-section="hero" data-wl-pruefstand>
		<?php echo $marke( '01', 'Auftrag' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<div class="st-inhalt" data-wl-messfeld>
			<div class="wl-hero__kopf">
				<p class="st-klein-label">White-Label für Agenturen · Region Hannover · remote in DACH</p>
				<p class="st-klein-label wl-hero__preis">Test-Sprint: <?php echo esc_html( $fest( hu_whitelabel_price( 'test_sprint' ) ) ); ?> Festpreis</p>
			</div>
			<div class="wl-hero__raster">
				<div class="wl-hero__links">
					<h1 class="wl-hero__h1" id="wl-title" data-wl-mess="h1">WordPress, Tracking &amp; CRM <span class="st-leise">unter eurem Namen.</span></h1>
					<p class="st-hero__satz" data-wl-mess="satz">Eure Projekte warten nicht auf Entwickler-Termine. Ich übernehme Landingpages, Tracking und CRM-Anbindungen in eurem Stack. Die Kampagnen bleiben bei euch. Fertig ist eine Strecke erst, wenn eine echte Testanfrage beim Kunden ankommt. Festpreis und Liefertermin stehen vor eurer Kundenzusage.</p>
					<div class="st-hero__ctas">
						<a class="tun" href="<?php echo esc_url( $wl_form_task_url ); ?>" data-wl-form-link data-wl-mess="cta" data-track-action="cta_whitelabel_hero_task_brief" data-track-category="lead_gen" data-track-section="hero">Projekt einschätzen lassen <span class="pf" aria-hidden="true">→</span></a>
						<a class="st-link" href="#einstieg" data-track-action="cta_whitelabel_hero_prices" data-track-category="navigation" data-track-section="hero">Agenturpreise &amp; Marge ansehen <span aria-hidden="true">↓</span></a>
					</div>
					<p class="st-hero__notiz">Kostenlose Einschätzung. <?php echo esc_html( $response_sentence ); ?></p>
					<div class="st-hero__meta">
						<img class="st-hero__portrait" src="<?php echo esc_url( $img_uri . 'hasim-freelancer-portrait-112.webp' ); ?>" width="48" height="48" alt="" decoding="async" fetchpriority="low" data-wl-mess="bild">
						<p class="st-hero__person"><strong>Haşim Üner</strong> · Entwicklung, Tracking und CRM für Agenturen <br><a class="st-link" href="<?php echo esc_url( $about_url ); ?>" data-track-action="whitelabel_about" data-track-category="trust" data-track-section="hero">Wer für euch arbeitet <span aria-hidden="true">→</span></a></p>
					</div>
				</div>
				<aside class="wl-protokoll" id="protokoll" aria-labelledby="wl-protokoll-titel" data-wl-protokoll>
					<div class="wl-protokoll__kopf">
						<p class="st-klein-label" id="wl-protokoll-titel">Arbeitsprobe · Live-Messung</p>
						<div class="wl-stempel" data-wl-stempel aria-hidden="true"><span class="wl-stempel__kopf">Geprüft</span><span class="wl-stempel__wert" data-wl-stempel-wert></span></div>
					</div>
					<p class="wl-protokoll__messwert"><span data-wl-lcp-kopie>–</span></p>
					<p class="wl-protokoll__kennzahl">Ladezeit bei eurem Besuch · <span data-wl-lcp-proof-label>Browsermessung</span></p>
					<div class="wl-protokoll__balken" aria-hidden="true"><i data-wl-fortschritt></i></div>
					<p class="wl-protokoll__status" data-wl-status aria-live="polite" aria-atomic="true">Prüflauf braucht JavaScript. Es läuft keine Prüfung.</p>
					<p class="wl-protokoll__erklaerung">Diese Werte misst euer Browser jetzt. Bei eurem Projekt zeigt das Abnahmeprotokoll zum Beispiel, ob eine Testanfrage im CRM ankommt.</p>
					<details class="wl-protokoll__details" data-wl-details>
						<summary>Prüfpunkte ansehen</summary>
						<ol class="wl-protokoll__liste">
							<?php foreach ( $protocol as $point ) : ?>
								<li data-wl-pruefung="<?php echo esc_attr( $point[0] ); ?>"><span class="wl-pl-name"<?php echo 'lcp' === $point[0] ? ' data-wl-lcp-label' : ''; ?>><?php echo esc_html( $point[1] ); ?></span><span class="wl-pl-wert">–</span><span class="wl-pl-satz"><?php echo esc_html( $point[2] ); ?></span></li>
							<?php endforeach; ?>
						</ol>
						<div class="wl-protokoll__controls"><button type="button" class="wl-protokoll__nochmal" data-wl-nochmal hidden data-track-action="whitelabel_protocol_rerun" data-track-category="engagement" data-track-section="hero">Erneut prüfen <span aria-hidden="true">↻</span></button><button type="button" class="wl-protokoll__masse" data-wl-mass-toggle hidden aria-pressed="false">Designmaße anzeigen</button></div>
					</details>
				</aside>
			</div>
			<ul class="st-belege" aria-label="Belege auf dieser Seite">
				<li><a href="#test-sprint" data-track-action="whitelabel_proof_strip_sprint" data-track-category="proof" data-track-section="hero"><span class="st-belege__zahl"><?php echo esc_html( $fest( hu_format_eur( (int) hu_whitelabel_price( 'test_sprint', 'value' ) ) ) ); ?></span><span class="st-belege__text">Festpreis Test-Sprint: ein Ticket aus eurem Backlog, max. ein Arbeitstag</span><span class="wl-belege__pfeil" aria-hidden="true">↓</span></a></li>
				<?php if ( $hero_margin ) : ?><li><a href="#marge" data-track-action="whitelabel_proof_strip_margin" data-track-category="proof" data-track-section="hero"><span class="st-belege__zahl st-belege__zahl--messwert"><?php echo esc_html( $fest( $hero_margin['discount_display'] ) ); ?></span><span class="st-belege__text">unter Endkundenpreis beim Server-Side-Setup · die Marge bleibt bei euch</span><span class="wl-belege__pfeil" aria-hidden="true">↓</span></a></li><?php endif; ?>
				<li><a href="#proof" data-track-action="whitelabel_proof_strip_references" data-track-category="proof" data-track-section="hero"><span class="st-belege__zahl"><?php echo esc_html( (string) $reference_n ); ?></span><span class="st-belege__text">öffentliche Websites, offener Code und CI-Protokoll zum Prüfen</span><span class="wl-belege__pfeil" aria-hidden="true">↓</span></a></li>
			</ul>
		</div>
	</section>

	<section class="st-abschnitt st-leistungen wl-leistungen" id="lieferfelder" aria-labelledby="lieferfelder-h" data-st-abschnitt="02" data-track-section="services">
		<?php echo $marke( '02', 'Felder' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<div class="st-inhalt">
			<h2 class="st-h2" id="lieferfelder-h">Vom freigegebenen Entwurf <span class="st-leiser">bis zur geprüften Anfrage im CRM.</span></h2>
			<p class="st-vorspann">Kein Entwickler-Pingpong zwischen Design, Formular und Tracking. Ich baue das Template, messe jede Conversion sauber in GA4 und prüfe mit euch die erste Testanfrage im Kunden-CRM. Einzeln beauftragbar oder als komplette Strecke.</p>
			<div class="wl-schichten">
				<div class="wl-stack" aria-hidden="true" data-wl-stack>
					<div class="wl-stack__szene" data-wl-szene>
						<?php foreach ( $service_names as $i => $service_name ) : ?>
							<div class="wl-platte wl-platte--<?php echo esc_attr( (string) ( $i + 1 ) ); ?><?php echo 0 === $i ? ' is-aktiv' : ''; ?>" style="--i:<?php echo esc_attr( (string) $i ); ?>" data-wl-platte="<?php echo esc_attr( (string) $i ); ?>" data-track-action="whitelabel_stack_layer" data-track-label="<?php echo esc_attr( $service_name ); ?>" data-track-category="engagement" data-track-section="services"><span class="wl-platte__nr"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><span class="wl-platte__name"><?php echo esc_html( $service_name ); ?></span><span class="wl-platte__bild"></span><span class="wl-platte__puls"></span></div>
						<?php endforeach; ?>
					</div>
					<p class="wl-stack__legende"><span class="wl-stack__punkt"></span>eine Anfrage, von der Seite bis ins CRM</p>
				</div>
				<div class="wl-schichten__felder">
					<p class="wl-schichten__satz">Einzelne Aufgabe aus eurem Backlog oder die komplette Strecke bis ins CRM.</p>
					<div class="st-stationen">
						<?php foreach ( $services as $i => $service ) : ?>
							<details class="st-station wl-feld" name="feld" data-wl-feld="<?php echo esc_attr( (string) $i ); ?>"<?php echo 0 === $i ? ' open' : ''; ?>>
								<summary><span class="st-station__nr"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><span class="st-station__name" id="leistung-<?php echo esc_attr( (string) ( $i + 1 ) ); ?>-h"><?php echo esc_html( $service_names[ $i ] ); ?></span><span class="st-station__teaser"><?php echo esc_html( $service['anlass'] ); ?></span></summary>
								<div class="st-station__detail">
									<ul class="wl-feld__chips" aria-hidden="true">
										<?php foreach ( explode( ' · ', $service['tags'] ) as $tag ) : ?>
											<li data-chip-tone="<?php echo esc_attr( $wl_chip_tones[ $tag ] ?? 'qualitaet' ); ?>"><?php echo esc_html( $tag ); ?></li>
										<?php endforeach; ?>
									</ul>
									<div><p><?php echo nexus_glossary_explain_text( $service['text'], 'consent-mode' ); ?></p></div>
									<div class="wl-feld__abnahme"><p class="st-klein-label">So prüft ihr das Ergebnis</p><p><?php echo esc_html( $service['abnahme'] ); ?></p></div>
									<p class="st-station__beleg"><?php echo esc_html( $service_evidence[ $i ][0] ); ?> <a class="st-link" href="<?php echo esc_attr( $service_evidence[ $i ][1] ); ?>" data-track-action="<?php echo esc_attr( $service_evidence[ $i ][2] ); ?>" data-track-category="navigation" data-track-section="services"><?php echo esc_html( $service_evidence[ $i ][3] ); ?> <span aria-hidden="true">→</span></a></p>
								</div>
							</details>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="st-abschnitt st-pruefstand st-wash wl-belege" id="proof" aria-labelledby="pruefstand-h" data-st-abschnitt="03" data-track-section="pruefstand">
		<?php echo $marke( '03', 'Belege' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper. ?>
		<div class="st-inhalt">
			<div class="wl-referenzen" id="referenzen" data-track-section="proof">
				<div class="wl-referenzen__kopf">
					<h2 class="st-h2" id="pruefstand-h"><span id="proof-h">Öffentliche Systeme und mein konkreter Beitrag.</span></h2>
					<p class="st-vorspann">White-Label-Kunden bleiben unter NDA. Hier seht ihr öffentliche Websites, an denen euer Team Code-Struktur, Formularlogik und Ladezeit selbst prüfen kann.</p>
				</div>
				<?php if ( $reference_n ) : ?>
					<ul class="st-referenzen__liste">
						<?php foreach ( $references as $i => $reference ) : ?>
							<li class="wl-ref-card<?php echo 0 === $i ? ' wl-ref-card--lead' : ''; ?>">
								<div class="wl-ref-card__kopf">
									<span class="wl-ref-card__nr" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
									<span class="st-klein-label"><?php echo esc_html( $liste( $reference['tag'] ) ); ?></span>
								</div>
								<p class="st-referenzen__name wl-ref-card__titel"><a class="st-link st-link--stark" href="<?php echo esc_url( $reference['url'] ); ?>" target="_blank" rel="noopener" data-track-action="whitelabel_reference_open" data-track-category="proof" data-track-section="proof"><span><?php echo esc_html( $reference['name'] ); ?></span><span class="wl-ref-card__ext" aria-hidden="true">↗</span><span class="nur-vorlesen"> (öffnet in neuem Tab)</span></a></p>
								<?php if ( ! empty( $reference['role'] ) ) : ?>
									<p class="wl-ref-card__rolle"><?php echo esc_html( (string) $reference['role'] ); ?></p>
								<?php endif; ?>
								<div class="wl-ref-card__beitrag">
									<p class="st-klein-label wl-ref-card__sub">Mein Beitrag</p>
									<p><?php echo esc_html( $reference['text'] ); ?></p>
								</div>
								<?php if ( ! empty( $reference['stack'] ) && is_array( $reference['stack'] ) ) : ?>
									<div class="wl-ref-card__fuss">
										<div class="wl-ref__chips" aria-hidden="true">
											<?php foreach ( $reference['stack'] as $stack_item ) : ?>
												<span data-chip-tone="<?php echo esc_attr( $wl_chip_tones[ (string) $stack_item ] ?? 'qualitaet' ); ?>"><?php echo esc_html( (string) $stack_item ); ?></span>
											<?php endforeach; ?>
										</div>
									</div>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<div class="wl-referenzen__fuss">
					<p class="wl-referenzen__satz">White-Label-Kunden nenne ich nur mit Freigabe der Agentur. Für eine erste gemeinsame Aufgabe ohne Risiko gibt es den <a class="st-link" href="#test-sprint" data-track-action="cta_whitelabel_proof_test_sprint" data-track-category="lead_gen" data-track-section="proof">Test-Sprint zum Festpreis</a>.</p>
					<p class="wl-referenzen__satz"><a class="st-link" href="<?php echo esc_url( hu_get_commercial_route( 'references' ) ); ?>" data-track-action="whitelabel_references_overview" data-track-category="proof" data-track-section="proof">Projektaufgaben und meinen Beitrag ansehen <span aria-hidden="true">→</span></a></p>
				</div>
			</div>

			<div id="pruefstand">
				<div class="st-tafel__kopf">
					<h3 class="st-h3">Gebaut. Gemessen. Abgenommen.</h3>
					<p class="st-vorspann">Für euer Entwicklungsteam: offener Code, automatisierte CI-Prüfungen vor jedem Livegang und unabhängige Ladezeitmessung.</p>
				</div>
				<ol class="st-pruefungen">
					<li>
						<p class="st-pruefungen__label">01 · Quellcode</p>
						<p class="st-pruefungen__text">Im öffentlichen Repository prüft euer Team Architektur, CSS-Disziplin und jede Änderung bis ins Detail.</p>
						<p class="wl-pruefung__meta">GitHub · öffentliches Child-Theme &amp; Commit-Historie</p>
						<a class="st-link" href="<?php echo esc_url( $github_url . '/commits/main/' ); ?>" target="_blank" rel="noopener" data-track-action="whitelabel_proof_repo" data-track-category="proof" data-track-section="pruefstand">Code und Änderungen auf GitHub&nbsp;<span aria-hidden="true">↗</span><span class="nur-vorlesen"> (öffnet in neuem Tab)</span></a>
					</li>
					<li>
						<p class="st-pruefungen__label">02 · Prüfungen</p>
						<p class="st-pruefungen__text">Vor jedem Merge prüft die CI unter anderem PHP-Syntax, PHPStan, Browser-Tests, Schema und eine Sperrliste gegen veraltete Zusagen.</p>
						<p class="wl-pruefung__meta">CI · PHPStan, Browser-Tests &amp; Kanon-Guard</p>
						<a class="st-link" href="<?php echo esc_url( $github_url . '/actions' ); ?>" target="_blank" rel="noopener" data-track-action="whitelabel_proof_ci" data-track-category="proof" data-track-section="pruefstand">Prüfläufe auf GitHub&nbsp;<span aria-hidden="true">↗</span><span class="nur-vorlesen"> (öffnet in neuem Tab)</span></a>
					</li>
					<li class="wl-pruefung--live">
						<p class="st-pruefungen__label">03 · Ladezeit</p>
						<p class="st-pruefungen__text">Öffnet den unabhängigen Bericht in PageSpeed Insights für diese Seite statt geschönter Behauptungen.</p>
						<p class="wl-lcp wl-pruefung__meta" data-wl-lcp-proof hidden>Dieser Besuch: <span data-wl-lcp-proof-label>LCP</span> <span data-wl-lcp-kopie></span>.</p>
						<a class="st-link" href="<?php echo esc_url( $psi_url ); ?>" target="_blank" rel="noopener" data-track-action="whitelabel_proof_pagespeed" data-track-category="proof" data-track-section="pruefstand">PageSpeed jetzt messen&nbsp;<span aria-hidden="true">↗</span><span class="nur-vorlesen"> (öffnet in neuem Tab)</span></a>
					</li>
				</ol>
			</div>
			<section class="st-livegang" id="livegang-protokoll" aria-labelledby="st-livegang-titel">
				<div class="st-protokoll__kopf"><h3 id="st-livegang-titel">Protokoll · Diese Website</h3><?php if ( '' !== $deploy['sha'] ) : ?><span class="st-livegang__quelle">vom Deploy geschrieben</span><?php endif; ?></div>
				<ol class="st-livegang__stationen">
					<li class="st-livegang__station">
						<span class="st-livegang__punkt" aria-hidden="true"></span>
						<p class="st-livegang__name"><span class="st-livegang__nr">01</span> Änderung</p>
						<p class="st-livegang__wert"><?php echo esc_html( '' !== $deploy_short ? 'Commit ' . $deploy_short : 'jede Datei öffentlich' ); ?></p>
						<a class="st-link" href="<?php echo esc_url( '' !== $deploy['sha'] ? $github_url . '/commit/' . $deploy['sha'] : $github_url . '/commits/main/' ); ?>" target="_blank" rel="noopener" data-track-action="whitelabel_deploy_github_history" data-track-category="proof" data-track-section="pruefstand">Code auf GitHub&nbsp;<span aria-hidden="true">↗</span><?php echo $neuer_tab; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup. ?></a>
					</li>
					<li class="st-livegang__station">
						<span class="st-livegang__punkt" aria-hidden="true"></span>
						<p class="st-livegang__name"><span class="st-livegang__nr">02</span> Prüfungen</p>
						<p class="st-livegang__wert<?php echo $deploy_clean ? ' st-messwert' : ''; // raw-ok -- static class. ?>"><?php echo esc_html( '' !== $deploy_checks ? $deploy_checks : 'automatisch vor jedem Merge' ); ?></p>
						<a class="st-link" href="<?php echo esc_url( $deploy['pr'] > 0 ? $github_url . '/pull/' . $deploy['pr'] . '/checks' : $github_url . '/actions' ); ?>" target="_blank" rel="noopener" data-track-action="whitelabel_deploy_github_ci" data-track-category="proof" data-track-section="pruefstand">Prüfläufe ansehen&nbsp;<span aria-hidden="true">↗</span><?php echo $neuer_tab; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup. ?></a>
					</li>
					<li class="st-livegang__station">
						<span class="st-livegang__punkt" aria-hidden="true"></span>
						<p class="st-livegang__name"><span class="st-livegang__nr">03</span> Freigabe</p>
						<p class="st-livegang__wert"><?php echo esc_html( $deploy['pr'] > 0 ? 'Pull Request #' . $deploy['pr'] : 'nur über Pull Request' ); ?></p>
						<a class="st-link" href="<?php echo esc_url( $deploy['pr'] > 0 ? $github_url . '/pull/' . $deploy['pr'] : $github_url . '/pulls?q=is%3Apr+is%3Amerged' ); ?>" target="_blank" rel="noopener" data-track-action="whitelabel_deploy_github_pr" data-track-category="proof" data-track-section="pruefstand">Änderung lesen&nbsp;<span aria-hidden="true">↗</span><?php echo $neuer_tab; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup. ?></a>
					</li>
					<li class="st-livegang__station">
						<span class="st-livegang__punkt" aria-hidden="true"></span>
						<p class="st-livegang__name"><span class="st-livegang__nr">04</span> Livegang</p>
						<p class="st-livegang__wert"><?php echo esc_html( '' !== $deploy_when ? $deploy_when : 'automatisch nach dem Merge' ); ?></p>
						<p class="st-livegang__notiz">Ohne bestandene Prüfung kein Merge, ohne Merge kein Livegang.</p>
					</li>
					<li class="st-livegang__station st-livegang__station--sie" data-st-besuch>
						<span class="st-livegang__punkt" aria-hidden="true"></span>
						<p class="st-livegang__name"><span class="st-livegang__nr">05</span> Euer Aufruf</p>
						<p class="st-livegang__wert st-messwert" data-st-nur-js hidden><span data-st-lcp-kopie>…</span><span class="st-livegang__einheit" data-st-lcp-label>Ladezeit (LCP)</span></p>
						<p class="st-livegang__notiz" data-st-lcp-grenze><?php echo esc_html( $lcp_grenze ); ?></p>
						<a class="st-link" href="<?php echo esc_url( $psi_url ); ?>" target="_blank" rel="noopener" data-track-action="whitelabel_deploy_pagespeed" data-track-category="proof" data-track-section="pruefstand">PageSpeed jetzt messen&nbsp;<span aria-hidden="true">↗</span><?php echo $neuer_tab; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup. ?></a>
					</li>
				</ol>
				<p class="st-livegang__fuss">Eine Ladezeit von mir wäre nur eine Behauptung: Station 05 misst euer Browser, PageSpeed Insights misst ohne mich. Laborwerte schwanken mit Uhrzeit und Serverlast.</p>
			</section>
		</div>
	</section>

	<section class="st-abschnitt wl-ablauf-abschnitt" id="zusammenarbeit" aria-labelledby="zusammenarbeit-h" data-st-abschnitt="04" data-track-section="process">
		<?php echo $marke( '04', 'Ablauf' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<div class="st-inhalt st-zweispaltig">
			<div><h2 class="st-h2" id="zusammenarbeit-h">So arbeiten wir <span class="st-leiser">unter eurem Namen.</span></h2>
				<p class="st-vorspann">Ihr führt das Kundenprojekt und stellt die Rechnung. Ich arbeite in euren Tools, eurem Git und euren Accounts: unsichtbar im Hintergrund oder auf Wunsch als euer Technik-Lead im Kundengespräch.</p>
				<div class="st-einwand">
					<p><strong>Kundenschutz.</strong> Direkte Anfragen eures Kunden verweise ich an euch, während der Zusammenarbeit und <?php echo esc_html( hu_whitelabel_delivery_promise( 'customer_protection' ) ); ?> danach. In eurem Kundenstamm mache ich keine Akquise.</p>
					<p><strong>Beide Modi · ihr entscheidet.</strong> Ob ich komplett unsichtbar im Hintergrund bleibe oder technische Fragen direkt im Kundencall kläre, legt ihr vorab fest.</p>
				</div>
			</div>
			<ol class="wl-ablauf">
				<?php foreach ( $process as $i => $step ) : ?>
					<li class="wl-ablauf__station"><span class="wl-ablauf__nr"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><p class="wl-ablauf__name"><?php echo esc_html( $step[0] ); ?></p><p class="wl-ablauf__text"><?php echo esc_html( $step[1] ); ?></p></li>
				<?php endforeach; ?>
			</ol>
		</div>
	</section>

	<section class="st-abschnitt st-leistungen st-wash wl-preise" id="einstieg" aria-labelledby="einstieg-h" data-st-abschnitt="05" data-track-section="entry">
		<?php echo $marke( '05', 'Preise' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<div class="st-inhalt">
			<div class="wl-preise__kopf">
				<h2 class="st-h2" id="einstieg-h">Agenturpreise <span class="st-leiser">für eure Kalkulation.</span></h2>
				<p class="st-vorspann">Testet die Zusammenarbeit risikofrei an einem Ticket im Test-Sprint. Für größere Vorhaben liefern die Ab-Preise eure Kalkulationsbasis. Den verbindlichen Festpreis bekommt ihr vor eurer Kundenzusage. Alle Beträge netto.</p>
			</div>
			<div class="st-angebote">
				<?php foreach ( $entry_projects as $i => $project ) : ?>
					<?php $is_entry = 'test_sprint' === $project['key']; ?>
					<article class="st-angebot<?php echo $is_entry ? ' wl-angebot--einstieg' : ''; ?>" id="<?php echo esc_attr( $project['id'] ); ?>" aria-labelledby="<?php echo esc_attr( $project['id'] . '-h' ); ?>">
						<span class="st-angebot__nr" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
						<div>
							<?php if ( $is_entry ) : ?><p class="wl-angebot__badge">Empfohlener Einstieg</p><?php endif; ?>
							<h3 class="st-angebot__titel" id="<?php echo esc_attr( $project['id'] . '-h' ); ?>"><?php echo esc_html( $project['name'] ); ?></h3>
							<p class="st-angebot__lage"><?php echo esc_html( $project['lage'] ); ?></p>
						</div>
						<div class="st-angebot__text"><p><?php echo esc_html( $project['text'] ); ?></p><?php if ( ! empty( $project['more'] ) ) : ?><p class="st-angebot__mehr"><?php echo esc_html( $project['more'] ); ?></p><?php endif; ?></div>
						<div class="st-angebot__preise"><p class="st-angebot__preis"><?php echo esc_html( $fest( hu_whitelabel_price( $project['key'], 'test_sprint' === $project['key'] ? 'display_fixed' : 'display' ) ) ); ?></p><p class="st-angebot__wege"><a class="st-link st-link--stark" href="<?php echo esc_url( $wl_form_task_url ); ?>" data-wl-form-link data-track-action="<?php echo esc_attr( $project['track'] ); ?>" data-track-category="lead_gen" data-track-section="entry"><?php echo esc_html( $project['name'] ); ?> anfragen <span aria-hidden="true">→</span></a></p></div>
					</article>
				<?php endforeach; ?>
			</div>
			<div class="st-weiter" id="kontingent"><span class="st-klein-label">05</span><p><strong>Monatskontingent nach einem erfolgreichen Erstprojekt.</strong> <?php echo esc_html( $retainer_price ); ?> für vereinbarte Aufgaben. Prioritäten und Kündigungsfrist klären wir vor dem Start.</p><a class="st-link" href="#absicherung" data-track-action="whitelabel_offer_retainer_more" data-track-category="navigation" data-track-section="entry">Übergabe und Kündigung <span aria-hidden="true">↓</span></a></div>
			<?php foreach ( $margin_rows as $row ) : ?>
				<figure class="st-messtafel messtafel tafel wl-marge" id="marge" aria-labelledby="marge-h" data-wl-marge>
					<div class="st-messtafel__kopf"><h3 class="st-klein-label" id="marge-h">Messwerte · Endkundenpreis gegen Agenturpreis</h3><span class="st-klein-label wl-marge__mass">Maßstäblich</span></div>
					<p class="wl-marge__name"><?php echo esc_html( $row['name'] ); ?> · gleicher Umfang</p>
					<div class="st-vergleich"><div class="st-vergleich__kopf"><span>Endkunden, öffentlich</span><strong><?php echo esc_html( $fest( $row['retail_display'] ) ); ?></strong></div><div class="st-balken" aria-hidden="true"><i style="--st-anteil:<?php echo esc_attr( $row['retail_ratio'] ); ?>"></i></div></div>
					<div class="st-vergleich st-vergleich--nach"><div class="st-vergleich__kopf"><span>Agenturen, ab</span><strong><?php echo esc_html( $fest( $row['agency_display'] ) ); ?></strong></div><div class="st-balken" aria-hidden="true"><i style="--st-anteil:<?php echo esc_attr( $row['agency_ratio'] ); ?>"></i></div></div>
					<div class="st-skala" aria-hidden="true"><?php foreach ( $row['scale_ticks'] as $tick ) : ?><span style="--st-position:<?php echo esc_attr( $tick['position'] ); ?>"><?php echo esc_html( $fest( $tick['display'] ) ); ?></span><?php endforeach; ?></div>
					<dl class="st-kennzahlen"><div><dt>unter dem Endkundenpreis</dt><dd class="st-kennzahl"><?php echo esc_html( $fest( $row['discount_display'] ) ); ?></dd></div><div><dt>Abstand zum Endkundenpreis</dt><dd class="st-kennzahl"><?php echo esc_html( $fest( $row['difference_display'] ) ); ?></dd></div></dl>
					<figcaption>Den Endkundenpreis nenne ich öffentlich auf meiner Seite zum <a href="<?php echo esc_url( $tracking_b2b_url ); ?>" data-track-action="whitelabel_margin_reference" data-track-category="proof" data-track-section="entry">Server-Side Tracking</a>. Verglichen wird nur, was denselben Umfang hat. Was ihr eurem Kunden berechnet, legt ihr fest.</figcaption>
				</figure>
			<?php endforeach; ?>
			<?php if ( $calc_first ) : ?>
				<div class="wl-rechner" id="rechner" role="group" aria-labelledby="rechner-h" data-wl-rechner hidden>
					<div class="wl-rechner__kopf">
						<h3 class="st-h3" id="rechner-h">Wie viel bleibt für eure eigene Arbeit?</h3>
						<p>Wählt die Leistung und zieht den Regler auf den Betrag, den ihr eurem Kunden berechnet.</p>
					</div>
					<fieldset class="wl-rechner__wahl">
						<legend class="st-klein-label">Leistung</legend>
						<?php foreach ( $calc_rows as $calc_row ) : ?>
							<label for="wl-rechner-<?php echo esc_attr( $calc_row['key'] ); ?>"><input type="radio" id="wl-rechner-<?php echo esc_attr( $calc_row['key'] ); ?>" name="wl-rechner-leistung" value="<?php echo esc_attr( $calc_row['key'] ); ?>" data-agentur="<?php echo esc_attr( (string) $calc_row['agency'] ); ?>" data-start="<?php echo esc_attr( (string) $calc_row['start'] ); ?>"<?php echo $calc_row['public'] ? ' data-oeffentlich' : ''; ?><?php checked( $calc_row['key'], $calc_first['key'] ); ?> data-track-action="whitelabel_calc_product" data-track-label="<?php echo esc_attr( $calc_row['key'] ); ?>" data-track-category="engagement" data-track-section="entry"><span><?php echo esc_html( $calc_row['name'] ); ?></span></label>
						<?php endforeach; ?>
					</fieldset>
					<div class="wl-rechner__regler">
						<label for="wl-rechner-preis">Euer Preis an den Kunden, netto</label>
						<output for="wl-rechner-preis" data-wl-rechner-preis><?php echo esc_html( $fest( hu_format_eur( $calc_first['start'] ) ) ); ?></output>
						<input type="range" id="wl-rechner-preis" min="<?php echo esc_attr( (string) $calc_first['agency'] ); ?>" max="<?php echo esc_attr( (string) ( (int) ceil( $calc_first['agency'] * 3 / 100 ) * 100 ) ); ?>" step="10" value="<?php echo esc_attr( (string) $calc_first['start'] ); ?>" aria-describedby="wl-rechner-hinweis">
						<p class="wl-rechner__hinweis" id="wl-rechner-hinweis" data-wl-rechner-hinweis>Startwert: mein öffentlicher Endkundenpreis für denselben Umfang.</p>
					</div>
					<div class="wl-rechner__legende" aria-hidden="true"><span>Mein Agenturpreis</span><span>Euer Spielraum vor Eigenkosten</span></div>
					<div class="wl-rechner__balken" aria-hidden="true"><i data-wl-rechner-balken></i></div>
					<dl class="wl-rechner__ergebnis" aria-live="polite">
						<div><dt>Mein Agenturpreis, ab</dt><dd data-wl-rechner-agentur><?php echo esc_html( $fest( hu_format_eur( $calc_first['agency'] ) ) ); ?></dd></div>
						<div class="wl-rechner__marge"><dt>Differenz vor eigenen Kosten</dt><dd data-wl-rechner-marge><?php echo esc_html( $fest( hu_format_eur( $calc_first['start'] - $calc_first['agency'] ) ) ); ?></dd></div>
						<div><dt>Anteil an eurem Preis</dt><dd data-wl-rechner-anteil><?php echo esc_html( $fest( (string) (int) round( ( $calc_first['start'] - $calc_first['agency'] ) / $calc_first['start'] * 100 ) . ' %' ) ); ?></dd></div>
					</dl>
					<p class="wl-rechner__notiz">Die Rechnung nutzt den jeweiligen Ab-Preis. Aus der Differenz deckt ihr unter anderem eure Projektleitung und weiteren eigenen Aufwand. Euer Verkaufspreis bleibt in eurem Browser.</p>
				</div>
			<?php endif; ?>
			<div class="st-folge"><p>Angebot beim Kunden noch offen? Ich prüfe Machbarkeit und Festpreis, bevor ihr zusagt. Kostenlos.</p><a class="tun" href="<?php echo esc_url( $wl_form_offer_url ); ?>" data-wl-form-link data-track-action="cta_whitelabel_offers_assessment" data-track-category="lead_gen" data-track-section="entry">Vorhaben einschätzen lassen <span class="pf" aria-hidden="true">→</span></a></div>
		</div>
	</section>

	<section class="st-abschnitt wl-absicherung" id="absicherung" aria-labelledby="absicherung-h" data-st-abschnitt="06" data-track-section="absicherung">
		<?php echo $marke( '06', 'Absicherung' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<div class="st-inhalt">
			<div class="st-zweispaltig">
				<div>
					<h2 class="st-h2" id="absicherung-h">Null Abhängigkeit. <span class="st-leiser">Euer Team kann jederzeit übernehmen.</span></h2>
					<p class="st-vorspann">Kein Vendor Lock-in, keine versteckten Zugänge, kein unkommentierter Code. Wenn ein anderes Teammitglied übernimmt, liegen Repository, Zugänge, Doku und offene Punkte sauber bei euch.</p>
					<div class="wl-absicherung__links">
						<p><a class="st-link" href="<?php echo esc_url( home_url( '/wordpress-projekte-auslagern/' ) ); ?>" data-track-action="whitelabel_abnahme_leitfaden" data-track-category="navigation" data-track-section="absicherung">So prüft ihr auf Staging, ob ein WordPress-Projekt bereit für die Abnahme ist <span aria-hidden="true">→</span></a></p>
						<p id="eignung">Ihr sucht Unterstützung für eure eigene Unternehmenswebsite? <a class="st-link" href="<?php echo esc_url( $wl_home_url ); ?>" data-track-action="nav_whitelabel_door_home" data-track-category="navigation" data-track-section="absicherung">Zum Angebot für Unternehmen <span aria-hidden="true">→</span></a></p>
					</div>
				</div>
				<ol class="wl-ablauf"><?php foreach ( $safeguards as $i => $step ) : ?><li class="wl-ablauf__station"><span class="wl-ablauf__nr"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><p class="wl-ablauf__name"><?php echo esc_html( $step[0] ); ?></p><p class="wl-ablauf__text"><?php echo esc_html( $step[1] ); ?></p></li><?php endforeach; ?></ol>
			</div>
		</div>
	</section>

	<section class="st-abschnitt st-fragen st-wash" id="faq" aria-labelledby="faq-h" data-st-abschnitt="07" data-track-section="faq">
		<?php echo $marke( '07', 'Fragen' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper. ?>
		<div class="st-inhalt st-zweispaltig">
			<div class="wl-faq__kopf">
				<h2 class="st-h2" id="faq-h">Fragen vor dem ersten Projekt.</h2>
				<p class="st-vorspann">Die fünf Punkte, die Agentur-Geschäftsführer und Projektleiter vor einem Test-Sprint klären.</p>
			</div>
			<div class="fragen">
				<?php // Dieselbe Quelle wie das FAQPage-Schema in inc/org-schema.php. ?>
				<?php foreach ( $faq_items as $item ) : ?>
					<details class="wl-faq__item" name="hu-faq-whitelabel"><summary class="wl-faq__summary" data-track-action="faq_whitelabel_open" data-track-label="<?php echo esc_attr( $item['key'] ); ?>" data-track-category="engagement" data-track-section="faq"><?php echo esc_html( $item['question'] ); ?></summary><div class="huelle"><div><p class="antwort"><?php echo esc_html( $item['answer'] ); ?></p></div></div></details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="st-abschnitt st-anfrage wl-anfrage" id="naechster-schritt" aria-labelledby="anfrage-h" data-st-abschnitt="08" data-track-section="naechster_schritt">
		<?php echo $marke( '08', 'Anfrage' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the helper. ?>
		<div class="st-inhalt"><p class="st-ende"><span>Ende der Strecke</span><span class="st-ende__zeit" data-st-ende-zeit hidden></span></p></div>
		<div class="st-inhalt wl-anfrage__raster">
			<div class="wl-anfrage__text">
				<h2 class="st-h2 st-anfrage__h2" id="anfrage-h">Konkretes Projekt <span class="st-leiser">oder erste Einschätzung?</span></h2>
				<p class="st-vorspann">Schickt mir Ziel, aktuellen Stand und Wunschtermin. Ich lese selbst und antworte persönlich <?php echo esc_html( $response_short ); ?> mit klarer Einschätzung, Festpreisrahmen oder gezielten Rückfragen.</p>
			</div>

			<div class="fp" id="aufgabe" data-fahrplan="whitelabel">
				<div class="fp-karte">
				<?php
				// Texte je Weg stehen oben in $wl_case_texts. Serverseitig ist kein
				// Weg gewaehlt, weil die Route gecacht wird; ?case= und die Links der
				// Seite setzt fahrplan-whitelabel.js.
				hu_fahrplan_strecke( [
					'weg'     => [ 'Euer Stand', 'lage' ],
					'aufgabe' => [ 'Aufgabe', 'aufgabe' ],
					'zeit'    => [ 'Zeit', 'zeit' ],
					'kontakt' => [ 'Eure E-Mail', 'kontakt' ],
				], [ 'titel' => 'Eure Anfrage' ] );
				?>
				<div class="fp-buehne">
					<form class="fp-form" data-fp-form data-wl-case-texts="<?php echo esc_attr( (string) wp_json_encode( $wl_case_texts ) ); ?>" action="<?php echo esc_url( $wl_form_endpoint ); ?>" method="post" novalidate>
						<?php hu_fahrplan_koeder(); ?>
						<div class="fp-schritt" data-fp-schritt="weg">
							<h3 class="fp-frage" id="fp-frage-weg" tabindex="-1">Wo steht ihr gerade?</h3>
							<?php
							hu_fahrplan_antworten( 'case', [
								'aufgabe'       => [ 'titel' => 'Konkrete Aufgabe', 'text' => 'Das Projekt steht, die Umsetzung fehlt', 'zeichen' => 'aufgabe' ],
								'angebotsphase' => [ 'titel' => 'Angebot vorbereiten', 'text' => 'Machbarkeit und Preis vor eurer Zusage', 'zeichen' => 'rahmen' ],
								'vormerken'     => [ 'titel' => 'Künftige Projekte', 'text' => 'Noch kein Ticket, aber bald wieder Bedarf', 'zeichen' => 'zeit3' ],
							], [ 'frage' => 'fp-frage-weg', 'klasse' => 'fp-wahl--eine' ] );
							?>
						</div>
						<div class="fp-schritt" data-fp-schritt="aufgabe" hidden>
							<h3 class="fp-frage" id="fp-frage-aufgabe" tabindex="-1" data-wl-frage><?php echo esc_html( $wl_case_texts['aufgabe']['field'] ); ?></h3>
							<?php hu_fahrplan_feld( 'task', 'Eure Beschreibung', [ 'id' => 'wl-task', 'typ' => 'textarea', 'pflicht' => $wl_case_texts['aufgabe']['error'], 'hilfe' => $wl_case_texts['aufgabe']['hint'], 'attr' => [ 'rows' => '6', 'minlength' => '12', 'maxlength' => '4000', 'placeholder' => $wl_case_texts['aufgabe']['placeholder'] ] ] ); ?>
						</div>
						<div class="fp-schritt" data-fp-schritt="zeit" hidden>
							<h3 class="fp-frage" id="fp-frage-zeit" tabindex="-1">Wann braucht ihr mich?</h3>
							<?php
							$wl_times = [];
							foreach ( [ 'So schnell wie möglich', 'In 2 bis 4 Wochen', 'In 1 bis 3 Monaten', 'Noch offen' ] as $position => $wl_time ) {
								$wl_times[ $wl_time ] = [ 'titel' => $wl_time, 'zeichen' => 'zeit' . ( $position + 1 ) ];
							}
							hu_fahrplan_antworten( 'timeframe', $wl_times, [ 'frage' => 'fp-frage-zeit', 'klasse' => 'fp-wahl--kachel' ] );
							?>
						</div>
						<div class="fp-schritt" data-fp-schritt="kontakt" hidden>
							<h3 class="fp-frage" id="fp-frage-kontakt" tabindex="-1">Wohin darf ich antworten?</h3>
							<?php hu_fahrplan_feld( 'email', 'Eure geschäftliche E-Mail', [ 'id' => 'wl-email', 'typ' => 'email', 'pflicht' => 'Bitte eine gültige E-Mail-Adresse angeben.', 'attr' => [ 'autocomplete' => 'email', 'inputmode' => 'email', 'placeholder' => 'name@agentur.de', 'data-fp-zeige' => '' ] ] ); ?>
							<details class="fp-mehr">
								<summary>Noch etwas mitgeben</summary>
								<?php
								hu_fahrplan_feld( 'access', 'Sind die benötigten Zugänge schon da?', [ 'id' => 'wl-access', 'zusatz' => 'optional', 'typ' => 'select', 'optionen' => $wl_access_options ] );
								if ( ! empty( $wl_referral_options ) ) {
									hu_fahrplan_feld( 'referral_source', 'Wie seid ihr auf mich aufmerksam geworden?', [ 'id' => 'wl-referral', 'zusatz' => 'optional', 'typ' => 'select', 'optionen' => $wl_referral_options ] );
								}
								?>
							</details>
							<p class="fp-hilfe">Mit dem Absenden fragt ihr unverbindlich an. Eure Angaben nutze ich zur Beantwortung. Details in der <a href="<?php echo esc_url( $privacy_url ); ?>">Datenschutzerklärung</a>.</p>
						</div>
						<?php hu_fahrplan_knoepfe( $wl_case_texts['aufgabe']['submit'], [ 'data-wl-submit' => '' ] ); ?>
					</form>
					<?php
					hu_fahrplan_danke( [
						'termin'      => $whitelabel_fit_url,
						'termin_text' => 'Lieber gleich sprechen?',
						'attr'        => [ 'data-track-action' => 'cta_whitelabel_success_call', 'data-track-category' => 'lead_gen', 'data-track-section' => 'naechster_schritt' ],
					] );
					?>
					<noscript><p class="fp-ohne-skript">Ohne JavaScript sendet das Formular nicht. Schickt eure Aufgabe dann an <a href="<?php echo esc_url( 'mailto:' . $contact_email ); ?>"><?php echo esc_html( $contact_email ); ?></a>.</p></noscript>
				</div>
				</div>
				<p class="wl-direkt">Ihr habt meine E-Mail schon? Antwortet direkt darauf oder schreibt an <a href="<?php echo esc_url( 'mailto:' . $contact_email ); ?>"><?php echo esc_html( $contact_email ); ?></a>.</p>
			</div>

			<ul class="wl-wege">
				<li>
					<p class="st-klein-label wl-wege__label">Angebotsphase</p>
					<p>Ihr steckt noch in der Angebotsphase? Dann sage ich euch, ob es machbar ist und was es kostet, bevor ihr eurem Kunden zusagt.</p>
					<a class="st-link st-link--stark" href="<?php echo esc_url( $wl_form_offer_url ); ?>" data-wl-form-link data-track-action="cta_whitelabel_way_offer" data-track-category="lead_gen" data-track-section="naechster_schritt">Vorhaben zur Einschätzung beschreiben&nbsp;<span aria-hidden="true">→</span></a>
				</li>
				<li>
					<p class="st-klein-label wl-wege__label">Vormerken</p>
					<p>Gerade kein aktuelles Ticket, aber bald wieder Bedarf? Dann schickt mir kurz euren Stack und typische Aufgaben.</p>
					<a class="st-link st-link--stark" href="<?php echo esc_url( $wl_form_later_url ); ?>" data-wl-form-link data-track-action="cta_whitelabel_way_later" data-track-category="lead_gen" data-track-section="naechster_schritt">Für das nächste Projekt vormerken&nbsp;<span aria-hidden="true">→</span></a>
				</li>
				<li>
					<p class="st-klein-label wl-wege__label">Direktgespräch</p>
					<p>Lieber zuerst kurz persönlich sprechen, ob Arbeitsweise und Stack zusammenpassen?</p>
					<a class="st-link st-link--stark" href="<?php echo esc_url( $whitelabel_fit_url ); ?>" data-track-action="cta_whitelabel_form_call" data-track-category="lead_gen" data-track-section="naechster_schritt"><?php echo esc_html( hu_whitelabel_delivery_promise( 'call' ) ); ?> buchen&nbsp;<span aria-hidden="true">↗</span></a>
				</li>
			</ul>
		</div>
	</section>

	<div class="wl-sticky-cta" id="wl-sticky-cta" aria-hidden="true"><a href="<?php echo esc_url( $wl_form_task_url ); ?>" class="tun" data-wl-form-link data-track-action="cta_sticky_whitelabel_task_brief" data-track-category="lead_gen" data-track-section="sticky_mobile" tabindex="-1">Projekt einschätzen lassen <span class="pf" aria-hidden="true">→</span></a></div>
</div>

<?php
if ( function_exists( 'blocksy_after_current_template' ) ) {
	blocksy_after_current_template();
}

do_action( 'blocksy:content:bottom' );
?>
	</main>
<?php
do_action( 'blocksy:content:after' );
do_action( 'blocksy:footer:before' );
?>
	<footer id="footer" class="wl-page-footer" aria-labelledby="wl-page-footer-heading" role="contentinfo">
		<h2 id="wl-page-footer-heading" class="nur-vorlesen">Seitenabschluss</h2>
		<div class="blatt wl-page-footer__inner">
			<nav class="wl-page-footer__site" aria-label="Weitere Seiten">
				<a href="<?php echo esc_url( $wl_home_url ); ?>" rel="home" data-track-action="nav_whitelabel_footer_home" data-track-category="navigation" data-track-section="whitelabel_footer">Startseite</a>
			</nav>
			<p>&copy; <time datetime="<?php echo esc_attr( $current_year ); ?>"><?php echo esc_html( $current_year ); ?></time> Haşim Üner <span aria-hidden="true">·</span> White-Label für Agenturen</p>
			<nav class="wl-page-footer__legal" aria-label="Rechtliches">
				<a href="<?php echo esc_url( $imprint_url ); ?>" data-track-action="nav_whitelabel_footer_imprint" data-track-category="navigation" data-track-section="whitelabel_footer">Impressum</a>
				<a href="<?php echo esc_url( $privacy_url ); ?>" data-track-action="nav_whitelabel_footer_privacy" data-track-category="navigation" data-track-section="whitelabel_footer">Datenschutz</a>
			</nav>
		</div>
	</footer>
<?php
do_action( 'blocksy:footer:after' );
?>
</div>

<?php wp_footer(); ?>
</body>
</html>
