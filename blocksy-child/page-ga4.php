<?php
/**
 * Template Name: GA4 Tracking Landing
 * Description: Conversion Tracking Setup für B2B – GA4, GTM, Consent Mode v2, Google Ads und optionale Server-/CRM-Erweiterung.
 *
 * Die Route bleibt /ga4-tracking-setup/. Diese Seite besitzt den breiten
 * Tracking-Kaufintent; /server-side-tracking-b2b/ bleibt die spezialisierte
 * Vertiefung für Server-GTM, CAPI und deduplizierte Serversignale.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'hu-wayfinding-active';
		$classes[] = 'hu-wayfinding-tracking-setup';
		$classes[] = 'hu-tracking-setup-page';
		return array_values( array_unique( $classes ) );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$dir            = get_stylesheet_directory();
		$uri            = get_stylesheet_directory_uri();
		$navigation_css = '/assets/css/navigation-ecosystem.css';
		$navigation_js  = '/assets/js/navigation-ecosystem.js';
		$route_css      = '/assets/css/tracking-setup.css';
		$product_css    = '/assets/css/ga4.css';
		$product_js     = '/assets/js/ga4-tracking.js';

		if ( is_file( $dir . $navigation_css ) ) {
			wp_enqueue_style( 'hu-navigation-ecosystem', $uri . $navigation_css, [], (string) filemtime( $dir . $navigation_css ) );
		}
		if ( is_file( $dir . $route_css ) ) {
			wp_enqueue_style( 'hu-tracking-setup', $uri . $route_css, [ 'hu-navigation-ecosystem' ], (string) filemtime( $dir . $route_css ) );
		}
		if ( is_file( $dir . $product_css ) ) {
			wp_enqueue_style( 'nexus-ga4-css', $uri . $product_css, [ 'nexus-system-css', 'hu-tracking-setup' ], (string) filemtime( $dir . $product_css ) );
		}
		if ( is_file( $dir . $navigation_js ) ) {
			wp_enqueue_script( 'hu-navigation-ecosystem', $uri . $navigation_js, [], (string) filemtime( $dir . $navigation_js ), true );
		}
		if ( is_file( $dir . $product_js ) ) {
			wp_enqueue_script( 'hu-ga4-tracking-js', $uri . $product_js, [], (string) filemtime( $dir . $product_js ), true );
		}
	},
	45
);

/**
 * Render breadcrumb for /ga4-tracking-setup/.
 *
 * @return void
 */
function hu_render_tracking_setup_breadcrumb() {
	?>
	<nav class="hu-wayfinding-breadcrumb" aria-label="Breadcrumb" data-track-section="breadcrumb">
		<ol>
			<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" data-track-action="breadcrumb_home" data-track-category="navigation">Startseite</a></li>
			<li><span aria-current="page">Conversion Tracking Setup</span></li>
		</ol>
	</nav>
	<?php
}
add_action( 'wp_body_open', 'hu_render_tracking_setup_breadcrumb', 30 );

/**
 * Render sticky section index for /ga4-tracking-setup/.
 *
 * @return void
 */
function hu_render_tracking_setup_toc() {
	$items = [
		[ 'id' => 'diagnose', 'label' => 'Diagnose' ],
		[ 'id' => 'umfang', 'label' => 'Lieferumfang' ],
		[ 'id' => 'architektur', 'label' => 'Architektur' ],
		[ 'id' => 'pruefung', 'label' => 'Abnahme' ],
		[ 'id' => 'angebot', 'label' => 'Preis & Stufen' ],
		[ 'id' => 'faq', 'label' => 'Fragen' ],
	];
	?>
	<nav class="hu-page-toc hu-tracking-register" aria-label="Abschnitte dieses Dokuments" data-hu-rail="true" data-track-section="page_toc">
		<span class="hu-tracking-register__marke" aria-hidden="true">Register</span>
		<div class="hu-tracking-register__eintraege">
			<?php foreach ( $items as $index => $item ) : ?>
				<a href="#<?php echo esc_attr( $item['id'] ); ?>" data-track-action="toc_<?php echo esc_attr( sanitize_key( $item['id'] ) ); ?>" data-track-category="navigation">
					<span class="hu-tracking-register__nr" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
					<span class="hu-tracking-register__txt"><?php echo esc_html( $item['label'] ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</nav>
	<?php
}
add_action( 'wp_body_open', 'hu_render_tracking_setup_toc', 31 );

$contact_url    = function_exists( 'hu_get_contact_intake_url' )
	? hu_get_contact_intake_url( 'project', 'tracking' )
	: add_query_arg(
		[
			'type'  => 'project',
			'focus' => 'tracking',
		],
		home_url( '/kontakt/' )
	);
$results_url    = function_exists( 'nexus_get_primary_public_url' )
	? nexus_get_primary_public_url( 'results', home_url( '/case-study-solar-leadgenerierung/' ) )
	: home_url( '/case-study-solar-leadgenerierung/' );
$sst_url        = function_exists( 'hu_get_commercial_route' )
	? hu_get_commercial_route( 'tracking_b2b' )
	: home_url( '/server-side-tracking-b2b/' );
$response_label = hu_response_promise( 'compact' );

$ladder        = hu_tracking_product_ladder();
$entry         = $ladder['measurement'];
$faq_items     = hu_tracking_setup_faq_items();
$sst_costs_url = hu_sst_kosten_published_url();

$e3_canon      = hu_e3_canon();
$e3_case_acc   = (string) ( $e3_canon['case_label_accusative'] ?? 'mittelständischen PV-Installationsbetrieb' );
$e3_crm_share  = hu_e3_metric( 'crm_capture_share' );
$e3_crm_label  = hu_e3_metric( 'crm_capture_share', 'label' );
$e3_sst_effect = hu_e3_metric( 'sst_effect' );
$e3_sst_label  = hu_e3_metric( 'sst_effect', 'label' );

$feature_details = [
	[
		'ceo'      => 'Bevor ein Tag ausgelöst wird, definieren wir schriftlich, welche konkrete Vertriebs-Handlung zählt — damit Gebote auf echte Anfragen optimieren statt auf Klicks.',
		'artifact' => 'Event-Schema · Haupt-Conversions · Priorisierung',
	],
	[
		'ceo'      => 'Veraltete oder doppelte Container-Reste werden bereinigt. GA4 und Tag Manager laufen sauber strukturiert in Ihren eigenen Konten.',
		'artifact' => 'Aufgeräumter Web-GTM · sauberes GA4-Datenmodell',
	],
	[
		'ceo'      => 'Die Messung folgt den Signalen Ihres vorhandenen Consent-Tools — sauber dokumentiert, ohne rechtliche Grauzonen und ohne versprochene Datenrettung.',
		'artifact' => 'Consent Mode v2 · Default/Update-Timing',
	],
	[
		'ceo'      => 'Maximal drei klare Haupt-Conversions für Google Ads statt dutzender weicher Mikro-Ziele, die das Smart Bidding in die falsche Richtung lenken.',
		'artifact' => 'Ads-Conversion-Linker · max. 3 Primary Actions',
	],
	[
		'ceo'      => 'Sie erhalten ein nachvollziehbares Testprotokoll über reale Prüffälle und sämtliche Export-Stände — verständlich für Ihren Vertrieb und den nächsten Entwickler.',
		'artifact' => 'QA-Protokoll · GTM-Version · Übergabe-Doku',
	],
];

$diagnosis_states = [
	'vorher' => [
		'badge'      => 'Typisches Ist-Bild',
		'adsWidth'   => '0.96',
		'adsOver'    => true,
		'adsLabel'   => 'Überzählt · Fehlklicks & Duplikate',
		'blindWidth' => '0.54',
		'blindLabel' => 'Fehlzuordnungen & Consent-Lücken',
		'ceoTitle'   => 'Teurer Blindflug im Werbebudget',
		'ceoText'    => 'Google Ads optimiert auf falsch gezählte Klicks, doppelte Formularversände oder abgebrochene Anfragen. Sie steuern Kampagnen mit geschönten Reports und zahlen für Kontakte, die nie ankommen.',
		'techTitle'  => 'Typische technische Fehlerquellen',
		'techText'   => 'Ungeschützte Click- oder Thank-You-Page-Trigger ohne Server-Bestätigung, fehlendes Once-per-event-Debouncing, widersprüchliche Container-Tags und unkontrolliert feuernde Ads-Tags bei fehlendem Consent.',
	],
	'nachher' => [
		'badge'      => 'Geprüfte Messbasis · Stufe 1',
		'adsWidth'   => '0.58',
		'adsOver'    => false,
		'adsLabel'   => '0 Phantom-Zählungen · 1× pro echtem Lead',
		'blindWidth' => '0.18',
		'blindLabel' => 'Dokumentierte Consent-Grenze (kein Bypass)',
		'ceoTitle'   => 'Verlässliche Datenbasis für Ihre Gebote',
		'ceoText'    => 'Jede gemeldete Conversion entspricht einer technisch angenommenen Anfrage im Rahmen erteilter Einwilligungen. Ihr Budget optimiert wieder auf echte Anfragen statt auf Messrauschen.',
		'techTitle'  => 'Saubere Browser-Architektur im eigenen Konto',
		'techText'   => 'dataLayer-Event ausschließlich nach bestätigtem Server-Response, GTM Consent-Checks je Tag, deduplizierter Trigger gegen Doppelklick und saubere Trennung zwischen GA4-Analyse und Ads-Bidding.',
	],
	'ausbau' => [
		'badge'      => 'Erweiterung · Stufen 2–4',
		'adsWidth'   => '0.64',
		'adsOver'    => false,
		'adsLabel'   => 'Stabilere Zuordnung + qualifizierte Signale',
		'blindWidth' => '0.07',
		'blindLabel' => 'First-Party sGTM + CRM-Feedback minimieren Streuung',
		'ceoTitle'   => 'Kampagnensteuerung nach Abschlusswert',
		'ceoText'    => 'Wenn Google Ads und Meta signifikantes Budget tragen oder nicht jede Anfrage ein passender Kunde ist, steuern Sie Gebote künftig nach realen CRM-Phasen statt nur nach Formulareingängen.',
		'techTitle'  => 'Server-GTM, Deduplizierung & Offline-Rücksignal',
		'techText'   => 'Eigener First-Party-Endpunkt auf Tracking-Subdomain, Enhanced Conversions nach Datenlage, event_id-Deduplizierung für Meta CAPI sowie Offline-Conversion-Upload aus dem CRM via GCLID.',
	],
];

$arch_nodes = [
	[
		'id'         => 'form',
		'nr'         => '01',
		'label'      => 'Website & Formular',
		'role'       => 'Auslöser · Bestätigt',
		'optional'   => false,
		'ceoTitle'   => 'Nur echte Anfragen werden als Signal freigegeben',
		'ceoText'    => 'Ein Klick auf „Senden“ bei vergessener E-Mail-Adresse darf niemals als Conversion zählen. Erst die erfolgreich verarbeitete Übermittlung stößt das Signal an.',
		'ceoCheck'   => 'Garantiert: keine Fehlversände in den Reports',
		'techTitle'  => 'Serverseitig verifizierter DataLayer-Push',
		'techText'   => 'Kein Klick- oder Seitenaufruf-Raten. Das Formular emittiert das Conversion-Ereignis ausschließlich nach positivem REST/AJAX-Status inklusive eindeutiger event_id und Fokus-Parametern.',
		'techCode'   => "window.dataLayer.push({\n  event: 'lead_submit_confirmed',\n  form_id: 'b2b_inquiry',\n  lead_focus: 'tracking',\n  event_id: 'req_9f2a4c'\n});",
	],
	[
		'id'         => 'consent',
		'nr'         => '02',
		'label'      => 'Consent Mode v2',
		'role'       => 'CMP · Gatekeeper',
		'optional'   => false,
		'ceoTitle'   => 'Saubere Einwilligungssteuerung ohne Grauzonen',
		'ceoText'    => 'Ihre Besucher entscheiden über das vorhandene Consent-Banner. Ohne Opt-in werden keine Werbe-Cookies gesetzt — jede Messung bleibt im rechtlich vorgesehenen Rahmen.',
		'ceoCheck'   => 'Garantiert: kein Bypass & keine Scheingarantie',
		'techTitle'  => 'Initiales Default-Blocking & CMP-Update-Hook',
		'techText'   => 'Vor Initialisierung von gtm.js stehen alle Storage-Signale auf denied. Erst das CMP-Update setzt die konkreten Google-Signale und schaltet freigegebene Tags deterministisch frei.',
		'techCode'   => "gtag('consent', 'update', {\n  ad_storage: 'granted',\n  analytics_storage: 'granted',\n  ad_user_data: 'granted',\n  ad_personalization: 'granted'\n});",
	],
	[
		'id'         => 'gtm',
		'nr'         => '03',
		'label'      => 'Google Tag Manager',
		'role'       => 'Orchestrierung · Filter',
		'optional'   => false,
		'ceoTitle'   => 'Ordnung statt Wildwuchs aus drei Agenturen',
		'ceoText'    => 'Doppelte Skripte und verwaiste Test-Tags werden entfernt. Jeder Trigger ist dokumentiert — Ihr Team und künftige Partner finden sich sofort zurecht.',
		'ceoCheck'   => 'Garantiert: Container bleibt in Ihrem Eigentum',
		'techTitle'  => 'Strikte Trigger-Exceptions & Reload-Deduplizierung',
		'techText'   => 'Benannte Variablen, saubere Built-in Consent Checks je Tag und Once-per-event/Session-Absicherung verhindern Mehrfachauslösungen bei Browser-Back oder Reload.',
		'techCode'   => "Tag: Google Ads Conversion\nTrigger: CE lead_submit_confirmed\nConsent Check: ad_storage + ad_user_data\nFiring Option: Once per event (guarded)",
	],
	[
		'id'         => 'platforms',
		'nr'         => '04',
		'label'      => 'GA4 & Google Ads',
		'role'       => 'Steuerung · max. 3 Ziele',
		'optional'   => false,
		'ceoTitle'   => 'Klare Signale für Smart Bidding und Budget',
		'ceoText'    => 'Statt Seitenaufrufe oder Scrolltiefe zu belohnen, lernt der Google-Ads-Algorithmus ausschließlich auf maximal drei geschäftskritische Haupt-Conversions.',
		'ceoCheck'   => 'Garantiert: scharfe Grenze bis Stufe 1 abgedeckt',
		'techTitle'  => 'Trennung von GA4-Key-Events & Ads-Bidding-Zielen',
		'techText'   => 'Sauberes Mapping von generate_lead Parametern in GA4 ohne Redundanz-Import in Ads. Native Ads Conversion Tags inkl. Conversion Linker, Zählweise „One“.',
		'techCode'   => "GA4 Key Event: generate_lead (Analysis)\nAds Primary Goal: Anfrage_Tracking (Count: One)\nAds Micro Actions: Secondary (No Bidding)",
	],
	[
		'id'         => 'expansion',
		'nr'         => '05',
		'label'      => 'sGTM & CRM',
		'role'       => 'Ausbau · Stufen 2–4',
		'optional'   => true,
		'ceoTitle'   => 'Nächster Hebel, sobald Volumen oder Meta wachsen',
		'ceoText'    => 'Reicht die Browser-Basis künftig nicht mehr aus, dockt der Ausbau nahtlos an: eigener Server-Endpunkt, Meta Conversion API und Rückmeldung echter CRM-Aufträge.',
		'ceoCheck'   => 'Optional & vorab gepreist — nur bei Bedarf',
		'techTitle'  => 'First-Party Server-GTM, event_id & Offline-Import',
		'techText'   => 'Umstellung des Transport-Endpunkts auf sst.domain.de, paralleler Vorher/Nachher-Abgleich gegen Event-Verlust sowie GCLID-/CRM-Status-Upload als Offline Conversion.',
		'techCode'   => "Transport URL: https://sst.ihre-domain.de\nMeta Dedup: browser pixel event_id == CAPI event_id\nCRM Feedback: GCLID -> Deal Won -> Ads Offline Import",
	],
];

$hero_scenarios = [
	'valid' => [
		'tag'     => 'TESTFALL 01 · GÜLTIGE ANFRAGE',
		'verdict' => 'Ergebnis: 1 Anfrage im Postfach = exakt 1 saubere Conversion in GA4 & Google Ads.',
		'tone'    => 'ok',
		'steps'   => [
			[ 'code' => '01 FORMULAR', 'state' => 'Angenommen', 'badge' => '200 OK', 'tone' => 'ok' ],
			[ 'code' => '02 CONSENT',  'state' => 'Opt-in aktiv', 'badge' => 'Granted', 'tone' => 'ok' ],
			[ 'code' => '03 GTM/GA4',  'state' => 'Sauberes Event', 'badge' => '1× Fired', 'tone' => 'ok' ],
			[ 'code' => '04 ADS',      'state' => 'Gebotssignal', 'badge' => '1× Gezählt', 'tone' => 'ok' ],
		],
	],
	'invalid' => [
		'tag'     => 'TESTFALL 02 · FEHLVERSAND / RELOAD',
		'verdict' => 'Ergebnis: Kein Lead im Postfach = 0 gezählte Conversions. Keine Budgetverschwendung.',
		'tone'    => 'warn',
		'steps'   => [
			[ 'code' => '01 FORMULAR', 'state' => 'Abgewiesen', 'badge' => 'Validierung', 'tone' => 'warn' ],
			[ 'code' => '02 CONSENT',  'state' => 'Opt-in aktiv', 'badge' => 'Granted', 'tone' => 'ok' ],
			[ 'code' => '03 GTM/GA4',  'state' => 'Event gestoppt', 'badge' => 'Blocked', 'tone' => 'warn' ],
			[ 'code' => '04 ADS',      'state' => 'Kein Fehlsignal', 'badge' => '0× Gezählt', 'tone' => 'warn' ],
		],
	],
	'denied' => [
		'tag'     => 'TESTFALL 03 · ABGELEHNTER CONSENT',
		'verdict' => 'Ergebnis: Datenschutz sauber eingehalten, Zustand im Abnahmeprotokoll dokumentiert.',
		'tone'    => 'muted',
		'steps'   => [
			[ 'code' => '01 FORMULAR', 'state' => 'Angenommen', 'badge' => '200 OK', 'tone' => 'ok' ],
			[ 'code' => '02 CONSENT',  'state' => 'Abgelehnt', 'badge' => 'Denied', 'tone' => 'muted' ],
			[ 'code' => '03 GTM/GA4',  'state' => 'Cookieless Ping', 'badge' => 'Mode v2', 'tone' => 'muted' ],
			[ 'code' => '04 ADS',      'state' => 'Kein Ads-Tag', 'badge' => 'Gesperrt', 'tone' => 'muted' ],
		],
	],
];

$stage_routes = [
	'measurement' => '#stufe-1',
	'standard'    => $sst_url,
	'pro'         => $sst_url . '#messleiter',
	'individual'  => '#messleiter',
];
$stage_rationales = [
	'measurement' => 'Für Ihren aktuellen Umfang reicht die saubere Browser-Messbasis inklusive GA4, GTM, Consent Mode v2 und Testprotokoll — ohne eigenen Server und ohne laufende Zusatzkosten.',
	'standard'    => 'Bei relevantem Google-Ads-Budget schützt ein eigener Server-GTM-Endpunkt samt Enhanced Conversions und Paralleltest zuverlässiger vor Signalverlust im Browser.',
	'pro'         => 'Wenn Google Ads und Meta parallel um B2B-Leads konkurrieren, verhindert event_id-Deduplizierung über die Conversion API teure Doppelzählungen.',
	'individual'  => 'Sobald nicht mehr jede Anfrage gleich wertvoll ist, verbinden wir Ihr CRM eindeutig mit den Werbekonten, damit Abschlüsse statt Rohklicks das Budget steuern.',
];
$finder_stages = [];
foreach ( $ladder as $key => $stage_data ) {
	$finder_stages[ $key ] = [
		'key'       => $key,
		'stage'     => (int) $stage_data['stage'],
		'name'      => (string) $stage_data['name'],
		'price'     => (string) $stage_data['price'],
		'weeks'     => '' !== (string) $stage_data['weeks'] ? (string) $stage_data['weeks'] : 'nach technischer Aufnahme',
		'scope'     => (string) $stage_data['scope'],
		'terms'     => (string) $stage_data['terms'],
		'rationale' => $stage_rationales[ $key ] ?? (string) $stage_data['lead'],
		'detailUrl' => $stage_routes[ $key ] ?? '#messleiter',
		'showSst'   => in_array( $key, [ 'standard', 'pro' ], true ),
	];
}

$hero_active = $hero_scenarios['valid'];
$diag_active = $diagnosis_states['vorher'];
$arch_active = $arch_nodes[0];

get_header();
?>

<div class="site-main doku ga4-page" data-track-page="conversion_tracking_setup">
	<header class="kopfteil" data-track-section="tracking_hero">
		<div class="blatt ga4-product-hero">
			<div class="ga4-hero-copy">
				<p class="gegenstand">GA4 · Google Tag Manager · Consent Mode v2 · Google Ads</p>
				<h1>Conversion Tracking einrichten lassen. Damit jede gezählte Anfrage stimmt.</h1>
				<p class="aufriss">Stehen in Google Ads mehr Conversions, als Anfragen in Ihrem Postfach ankommen? Dann optimiert Ihr Budget auf Messfehler. Ich richte Ihr GA4 Tracking Setup für B2B-Websites ein — vom schriftlichen Messplan über saubere Consent-Anbindung bis zur dokumentierten Testfall-Abnahme.</p>
				<ul class="ga4-hero-facts" aria-label="Eckdaten zum Setup">
					<li><span>Festpreis</span><strong><?php echo esc_html( $entry['price'] ); ?> netto</strong></li>
					<li><span>Umsetzung</span><strong><?php echo esc_html( $entry['weeks'] ); ?></strong></li>
					<li><span>Eigentum</span><strong>Alle Konten bleiben bei Ihnen</strong></li>
				</ul>
				<div class="ausgang">
					<a class="tun" href="<?php echo esc_url( $contact_url ); ?>" data-track-action="cta_tracking_project" data-track-category="lead_gen">Tracking anfragen <span class="pf" aria-hidden="true">→</span></a>
					<a class="textlink" href="#diagnose" data-track-action="tracking_hero_scope" data-track-category="navigation">Signalfluss &amp; Abnahme ansehen ↓</a>
				</div>
				<p class="mono"><?php echo esc_html( $response_label ); ?> · Anfrage ist noch kein Auftrag</p>
			</div>

			<aside class="tafel tafel--graphit ga4-hero-monitor" aria-label="Interaktiver Signal-Prüfstand und Produktübersicht" data-ga4-monitor="<?php echo esc_attr( (string) wp_json_encode( $hero_scenarios ) ); ?>">
				<div class="ga4-monitor-top">
					<span class="ga4-monitor-pill"><i class="ga4-pulse-dot" aria-hidden="true"></i>SIGNAL-PRÜFSTAND · LIVE-MODELL</span>
					<span class="ga4-monitor-tag" data-monitor-tag><?php echo esc_html( $hero_active['tag'] ); ?></span>
				</div>

				<div class="ga4-monitor-tabs" role="tablist" aria-label="Testfall im Prüfstand umschalten">
					<button type="button" role="tab" aria-selected="true" class="is-active" data-monitor-tab="valid">Gültige Anfrage</button>
					<button type="button" role="tab" aria-selected="false" data-monitor-tab="invalid">Fehlversand</button>
					<button type="button" role="tab" aria-selected="false" data-monitor-tab="denied">Ohne Consent</button>
				</div>

				<div class="ga4-monitor-bus" aria-hidden="true">
					<svg viewBox="0 0 360 14" preserveAspectRatio="none" focusable="false">
						<line class="ga4-bus-track" x1="8" y1="7" x2="352" y2="7"></line>
						<line class="ga4-bus-flow" data-tone="ok" data-monitor-flow x1="8" y1="7" x2="352" y2="7"></line>
					</svg>
				</div>

				<ol class="ga4-monitor-steps" data-monitor-steps>
					<?php foreach ( $hero_active['steps'] as $step ) : ?>
						<li class="ga4-m-step" data-tone="<?php echo esc_attr( $step['tone'] ); ?>">
							<span class="ga4-m-step__code"><?php echo esc_html( $step['code'] ); ?></span>
							<strong class="ga4-m-step__state"><?php echo esc_html( $step['state'] ); ?></strong>
							<span class="ga4-m-step__badge"><?php echo esc_html( $step['badge'] ); ?></span>
						</li>
					<?php endforeach; ?>
				</ol>

				<p class="ga4-monitor-verdict" data-tone="<?php echo esc_attr( $hero_active['tone'] ); ?>" data-monitor-verdict><?php echo esc_html( $hero_active['verdict'] ); ?></p>

				<div class="ga4-monitor-spec">
					<div class="ga4-monitor-spec__head">
						<div>
							<span class="mono stempelfarbe">Geprüfte Messbasis · Stufe 1</span>
							<p class="ga4-product-brief__name"><?php echo esc_html( $entry['name'] ); ?></p>
						</div>
						<p class="ga4-product-brief__price"><?php echo esc_html( $entry['price'] ); ?><small>netto · einmalig</small></p>
					</div>
					<dl class="ga4-monitor-spec__dl">
						<div><dt>Umfang</dt><dd><?php echo esc_html( $entry['scope'] ); ?></dd></div>
						<div><dt>Übergabe</dt><dd>Messplan, Testprotokoll &amp; GTM-Version</dd></div>
					</dl>
					<p class="ga4-product-brief__terms">Messung im Browser ohne eigenen Server. Server-Side, Meta CAPI und CRM sind feste Ausbaustufen — <a class="satzlink" href="#messleiter" data-track-action="tracking_brief_to_ladder" data-track-category="navigation">alle vier im Überblick</a>.</p>
				</div>
			</aside>
		</div>
	</header>

	<section id="diagnose" data-track-section="tracking_diagnosis">
		<div class="blatt reihe">
			<div class="spalte-links"><div class="kapitel" aria-hidden="true"><span class="nr">01</span><span class="titel">Diagnose</span><span class="strich"></span></div></div>
			<div class="haupt">
				<p class="mono stempelfarbe">Conversion-Wahrheit statt Reporting-Kosmetik</p>
				<h2 class="kopf">Warum Google Ads und Postfach selten zusammenpassen.</h2>
				<p class="vorspann">Fehlende oder doppelte Signale verzerren jede Gebotsstrategie. Der Vergleich macht sichtbar, was bei einem sauberen Setup tatsächlich gezählt wird — und was das für Ihr Werbebudget bedeutet.</p>

				<div class="ga4-chart-panel ga4-reveal" data-ga4-diagnosis="<?php echo esc_attr( (string) wp_json_encode( $diagnosis_states ) ); ?>">
					<div class="ga4-chart-header">
						<div>
							<p class="ga4-chart-eyebrow">Schematischer Abgleich · Bezugsgröße: reale Anfragen im Postfach</p>
							<span class="ga4-chart-state-badge" data-diag-badge><?php echo esc_html( $diag_active['badge'] ); ?></span>
						</div>
						<div class="ga4-chart-switch" role="tablist" aria-label="Messzustand im Diagramm wählen">
							<button type="button" role="tab" aria-selected="true" class="is-active" data-diag-mode="vorher">Vorher: Ungeprüft</button>
							<button type="button" role="tab" aria-selected="false" data-diag-mode="nachher">Nachher: Basis (Stufe 1)</button>
							<button type="button" role="tab" aria-selected="false" data-diag-mode="ausbau">Ausbau: sGTM &amp; CRM</button>
						</div>
					</div>

					<div class="ga4-chart-legend" aria-hidden="true">
						<span><i class="ga4-leg ga4-leg--base"></i>Reale Anfrage-Basis</span>
						<span><i class="ga4-leg ga4-leg--over"></i>Überzählung / Messfehler</span>
						<span><i class="ga4-leg ga4-leg--line"></i>Referenzlinie Postfach (Basis = 1,0)</span>
					</div>

					<div class="ga4-bars" data-diag-bars>
						<div class="ga4-ref-axis" aria-hidden="true">
							<span></span>
							<div class="ga4-ref-axis__track">
								<span class="ga4-ref-axis__base">Postfach-Basis ↓</span>
								<span class="ga4-ref-axis__over">+ Überhang →</span>
							</div>
							<span></span>
						</div>
						<div class="ga4-bar-row">
							<div class="ga4-bar-meta">
								<strong>Reale Anfragen im Postfach</strong>
								<span>Was tatsächlich im Vertrieb landet</span>
							</div>
							<div class="ga4-bar-track">
								<span class="ga4-ref-line" aria-hidden="true"></span>
								<div class="ga4-bar-fill ga4-bar-fill--ref" style="--fill: 0.68"></div>
							</div>
							<span class="ga4-bar-status">Bezugsgröße · Vertrieb</span>
						</div>

						<div class="ga4-bar-row">
							<div class="ga4-bar-meta">
								<strong>Gezählte Conversions in Google Ads</strong>
								<span>Worauf Smart Bidding Ihr Budget steuert</span>
							</div>
							<div class="ga4-bar-track">
								<span class="ga4-ref-line" aria-hidden="true"></span>
								<div class="ga4-bar-fill ga4-bar-fill--ads is-over" data-diag-ads-bar style="--fill: <?php echo esc_attr( $diag_active['adsWidth'] ); ?>"></div>
							</div>
							<span class="ga4-bar-status" data-diag-ads-label><?php echo esc_html( $diag_active['adsLabel'] ); ?></span>
						</div>

						<div class="ga4-bar-row">
							<div class="ga4-bar-meta">
								<strong>Unerklärte Abweichung / Blindflug</strong>
								<span>Unbekannte Quellen &amp; fehlende Zuordnung</span>
							</div>
							<div class="ga4-bar-track">
								<span class="ga4-ref-line" aria-hidden="true"></span>
								<div class="ga4-bar-fill ga4-bar-fill--blind" data-diag-blind-bar style="--fill: <?php echo esc_attr( $diag_active['blindWidth'] ); ?>"></div>
							</div>
							<span class="ga4-bar-status" data-diag-blind-label><?php echo esc_html( $diag_active['blindLabel'] ); ?></span>
						</div>
					</div>

					<div class="ga4-chart-verdicts">
						<div class="ga4-verdict-card">
							<span class="ga4-verdict-card__role">Für den Geschäftsführer</span>
							<h3 data-diag-ceo-title><?php echo esc_html( $diag_active['ceoTitle'] ); ?></h3>
							<p data-diag-ceo-text><?php echo esc_html( $diag_active['ceoText'] ); ?></p>
						</div>
						<div class="ga4-verdict-card ga4-verdict-card--tech">
							<span class="ga4-verdict-card__role">Für Techniker &amp; Marketing-Lead</span>
							<h3 data-diag-tech-title><?php echo esc_html( $diag_active['techTitle'] ); ?></h3>
							<p data-diag-tech-text><?php echo esc_html( $diag_active['techText'] ); ?></p>
						</div>
					</div>
				</div>

				<div class="ga4-symptom-grid ga4-reveal">
					<article>
						<span>01 · Klick-Rauschen</span>
						<h3>Phantom-Conversions</h3>
						<p>Button-Klicks bei Pflichtfeld-Fehlern oder Reloads melden Conversions, obwohl kein Vertriebskontakt entstanden ist.</p>
					</article>
					<article>
						<span>02 · Consent-Lücke</span>
						<h3>Timing-Fehler</h3>
						<p>Tags feuern vor der Einwilligung oder bleiben trotz Opt-in stumm. Ohne sauberes Default/Update-Timing bricht jede Zahl.</p>
					</article>
					<article>
						<span>03 · Doppelzählungen</span>
						<h3>Container-Wildwuchs</h3>
						<p>Alte Hardcoded-Snippets neben neuen GTM-Tags zählen denselben Lead doppelt — Google Ads bewertet Anfragen künstlich zu billig.</p>
					</article>
				</div>
			</div>
			<aside class="marg"><p class="note"><span class="label">Keine Schätzwerte</span>Der Graph zeigt bewusst das strukturelle Wirkprinzip statt geschönter Fantasieprozente. Nach dem Setup messen Sie in Ihren eigenen Konten.</p></aside>
		</div>
	</section>

	<section id="umfang" data-track-section="tracking_scope">
		<div class="blatt reihe">
			<div class="spalte-links"><div class="kapitel" aria-hidden="true"><span class="nr">02</span><span class="titel">Lieferumfang</span><span class="strich"></span></div></div>
			<div class="haupt">
				<p class="mono stempelfarbe">Im Grundprodukt enthalten</p>
				<h2 class="kopf">Fünf Bausteine. Eine nachvollziehbare Messung.</h2>
				<p class="vorspann">Jeder Baustein hat einen klaren geschäftlichen Zweck für die Führung und ein konkretes technisches Lieferartefakt für die Umsetzung.</p>
				<ol class="ga4-product-features ga4-reveal" role="list">
					<?php foreach ( $entry['items'] as $index => $item ) : ?>
						<?php $detail = $feature_details[ $index ] ?? [ 'ceo' => '', 'artifact' => '' ]; ?>
						<li>
							<span class="ga4-product-features__nr" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
							<div class="ga4-feature-body">
								<h3><?php echo esc_html( $item ); ?></h3>
								<p><?php echo esc_html( $detail['ceo'] ); ?></p>
								<p class="ga4-feature-artifact"><span>Lieferartefakt:</span> <?php echo esc_html( $detail['artifact'] ); ?></p>
							</div>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
			<aside class="marg"><p class="note"><span class="label">Grenze des Produkts</span>Gemessen werden vereinbarte Handlungen auf Ihrer Website. Ob ein Lead fachlich passt oder zum Auftrag wird, braucht ab Stufe 4 ein Geschäftssignal aus Ihrem CRM.</p></aside>
		</div>
	</section>

	<section id="architektur" data-track-section="tracking_architecture">
		<div class="blatt reihe">
			<div class="spalte-links"><div class="kapitel" aria-hidden="true"><span class="nr">03</span><span class="titel">Architektur</span><span class="strich"></span></div></div>
			<div class="voll">
				<div class="ga4-arch-head">
					<div>
						<p class="mono stempelfarbe">End-to-End Datenfluss · Entscheider &amp; Technik</p>
						<h2 class="kopf">Vom Klick bis zur sauberen Conversion — jeder Schritt prüfbar.</h2>
					</div>
					<div class="ga4-view-switch" role="tablist" aria-label="Erklärungsperspektive umschalten">
						<button type="button" role="tab" aria-selected="true" class="is-active" data-arch-view="ceo">Geschäftsführer-Sicht</button>
						<button type="button" role="tab" aria-selected="false" data-arch-view="tech">Techniker-Sicht (DataLayer)</button>
					</div>
				</div>

				<div class="tafel tafel--graphit ga4-pipeline-board ga4-reveal" data-ga4-arch="<?php echo esc_attr( (string) wp_json_encode( $arch_nodes ) ); ?>">
					<div class="ga4-pipeline-track" aria-hidden="true">
						<svg viewBox="0 0 800 12" preserveAspectRatio="none" focusable="false">
							<line class="ga4-bus-track" x1="20" y1="6" x2="780" y2="6"></line>
							<line class="ga4-bus-flow" data-tone="ok" x1="20" y1="6" x2="780" y2="6"></line>
						</svg>
					</div>

					<div class="ga4-pipeline-nodes" role="tablist" aria-label="Stationen der Messkette auswählen">
						<?php foreach ( $arch_nodes as $index => $node ) : ?>
							<button
								type="button"
								role="tab"
								aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>"
								class="ga4-p-node<?php echo 0 === $index ? ' is-active' : ''; ?><?php echo $node['optional'] ? ' is-optional' : ''; ?>"
								data-arch-node="<?php echo esc_attr( (string) $index ); ?>"
							>
								<span class="ga4-p-node__nr"><?php echo esc_html( $node['nr'] ); ?></span>
								<strong class="ga4-p-node__title"><?php echo esc_html( $node['label'] ); ?></strong>
								<span class="ga4-p-node__role"><?php echo esc_html( $node['role'] ); ?></span>
							</button>
						<?php endforeach; ?>
					</div>

					<div class="ga4-pipeline-inspector" data-arch-inspector>
						<div class="ga4-inspector-main">
							<span class="ga4-inspector-eyebrow" data-arch-eyebrow>Station <?php echo esc_html( $arch_active['nr'] ); ?> · <?php echo esc_html( $arch_active['label'] ); ?> · Geschäftsführer-Sicht</span>
							<h3 data-arch-title><?php echo esc_html( $arch_active['ceoTitle'] ); ?></h3>
							<p data-arch-text><?php echo esc_html( $arch_active['ceoText'] ); ?></p>
							<p class="ga4-inspector-check" data-arch-check><?php echo esc_html( $arch_active['ceoCheck'] ); ?></p>
						</div>
						<div class="ga4-inspector-code">
							<span class="ga4-inspector-code__label">Technisches Prüf-Schema</span>
							<pre><code data-arch-code><?php echo esc_html( $arch_active['techCode'] ); ?></code></pre>
						</div>
					</div>
				</div>

				<div id="messkette" class="ga4-chain-details" data-track-section="tracking_measurement_chain">
					<p class="mono stempelfarbe">Technische Vertiefung für Team &amp; Audit</p>
					<div class="fragen ga4-product-details">
						<details id="probleme" data-track-section="tracking_problems">
							<summary>Welche Abweichungen zuerst geprüft werden</summary>
							<div class="huelle"><div>
								<p>Fehlende oder doppelte Formulare, unklare Consent-Signale und unterschiedlich gezählte Conversions werden zunächst anhand des bestehenden Setups untersucht. Unterschiede zwischen GA4 und Google Ads können auch aus Zählweise, <?php echo nexus_glossary_link( 'attribution', 'Attribution' ); ?> und Zeitfenstern entstehen.</p>
								<p>Wenn die Messung sauber arbeitet und trotzdem zu wenige qualifizierte Anfragen entstehen, führt der nächste Schritt zur <a class="satzlink" href="<?php echo esc_url( home_url( '/conversion-optimierung/' ) ); ?>" data-track-action="tracking_problems_to_conversion" data-track-category="navigation">Conversion-Optimierung Ihrer Website</a>.</p>
							</div></div>
						</details>
						<details>
							<summary>Wie Website, Consent Mode v2 und Werbeplattformen zusammenarbeiten</summary>
							<div class="huelle"><div>
								<p>Ihre Website löst bei angenommener Anfrage ein definiertes DataLayer-Ereignis aus. Google Tag Manager prüft Trigger und Parameter. Ihr Consent-Tool steuert das vereinbarte Verhalten; GA4 und Google Ads erhalten exakt die freigegebenen Signale.</p>
								<p><?php echo nexus_glossary_link( 'consent-mode', 'Consent Mode' ); ?> holt selbst keine Einwilligung ein und umgeht keine Ablehnung. Der vollständige Datenfluss sowie technische Grenzen werden dokumentiert; Server-Side und CRM ergänzen wir nur nach klarem Bedarf.</p>
							</div></div>
						</details>
						<details id="ablauf" data-track-section="tracking_process">
							<summary>So kommen Sie in fünf klaren Schritten zur dokumentierten Übergabe</summary>
							<div class="huelle"><div>
								<ol>
									<li>Bestehende Tags, Ziele, Consent-Signale und Abweichungen zum Postfach aufnehmen.</li>
									<li>Conversions, Systeme und Projektumfang schriftlich im Messplan festlegen.</li>
									<li>GTM, GA4 und Google Ads nach diesem Messplan im eigenen Konto einrichten.</li>
									<li>Die definierten Formular-, Reload- und Consent-Zustände systematisch testen.</li>
									<li>Konten, GTM-Versionen, QA-Protokoll und dokumentierte Grenzen übergeben.</li>
								</ol>
								<p>Für den Start benötige ich lediglich die vereinbarten Kontenzugänge sowie eine feste Ansprechperson für Freigaben.</p>
							</div></div>
						</details>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section id="pruefung" data-track-section="tracking_acceptance">
		<div class="blatt reihe">
			<div class="spalte-links"><div class="kapitel" aria-hidden="true"><span class="nr">04</span><span class="titel">Abnahme</span><span class="strich"></span></div></div>
			<div class="haupt">
				<p class="mono stempelfarbe">Qualität am Testfall belegen</p>
				<h2 class="kopf">Sie bekommen ein Protokoll, das sich nachprüfen lässt.</h2>
				<p class="vorspann">Statt „müsste laufen“ erhalten Sie ein strukturiertes QA-Protokoll: Jede Conversion wird vor Livegang gegen reale Störfälle geprüft und dokumentiert.</p>

				<div class="ga4-qa-runner ga4-reveal" aria-label="Interaktiver Testfall-Prüfstand">
					<div class="ga4-qa-runner__head">
						<div>
							<p class="hu-tracking-proof-ledger__eyebrow">Muster-Abnahme · verbindliche Prüffälle vor Übergabe</p>
							<span class="ga4-qa-status" data-qa-summary>4 / 4 Prüffälle spezifiziert</span>
						</div>
						<button type="button" class="ga4-qa-btn" data-qa-run>Testfälle durchlaufen <span aria-hidden="true">→</span></button>
					</div>

					<div class="protokoll ga4-qa-rows">
						<button type="button" class="z ga4-qa-row" data-qa-row>
							<span class="ga4-qa-id">TC-01 · Erfolg</span>
							<span class="ga4-qa-case">Formular serverseitig angenommen</span>
							<b>1× Conversion ausgelöst · Parameter vollständig</b>
							<em class="ga4-qa-badge" data-qa-badge>Spezifiziert</em>
						</button>
						<button type="button" class="z ga4-qa-row" data-qa-row>
							<span class="ga4-qa-id">TC-02 · Fehler</span>
							<span class="ga4-qa-case">Pflichtfeld- oder Serverfehler</span>
							<b>0× gezählt · kein Fehlsignal an Ads/GA4</b>
							<em class="ga4-qa-badge" data-qa-badge>Spezifiziert</em>
						</button>
						<button type="button" class="z ga4-qa-row" data-qa-row>
							<span class="ga4-qa-id">TC-03 · Reload</span>
							<span class="ga4-qa-case">Doppelklick oder Seite neu geladen</span>
							<b>Dedupliziert · maximal 1 Zählung je Anfrage</b>
							<em class="ga4-qa-badge" data-qa-badge>Spezifiziert</em>
						</button>
						<button type="button" class="z ga4-qa-row" data-qa-row>
							<span class="ga4-qa-id">TC-04 · Consent</span>
							<span class="ga4-qa-case">Einwilligung erteilt vs. abgelehnt</span>
							<b>Tag- &amp; Consent-Verhalten strikt nach CMP-Signal</b>
							<em class="ga4-qa-badge" data-qa-badge>Spezifiziert</em>
						</button>
						<div class="z ga4-qa-deliver">
							<span>Übergabe-Paket</span>
							<b>Messplan · QA-Protokoll · GTM-Versionen · Dokumentierte Grenzen</b>
						</div>
					</div>
				</div>

				<div class="ga4-case-proof ga4-reveal">
					<p class="mono stempelfarbe">Arbeitsbeleg aus einem Gesamtprojekt (Stufe 4)</p>
					<h3>Praxisfall: Anfragen sauber bis ins CRM messen</h3>
					<p>Für einen <?php echo esc_html( $e3_case_acc ); ?> habe ich Formular, Tracking und Vertrieb verbunden. So waren Herkunft und Produktinteresse direkt im CRM erkennbar und qualifizierte Signale flossen zurück an die Werbekonten.</p>

					<div class="ga4-case-kpis">
						<div class="ga4-kpi-box">
							<span class="ga4-kpi-val"><?php echo esc_html( $e3_crm_share ); ?></span>
							<div class="ga4-kpi-bar"><i style="--fill: 0.95"></i></div>
							<p><?php echo esc_html( ucfirst( $e3_crm_label ) ); ?>.</p>
						</div>
						<div class="ga4-kpi-box">
							<span class="ga4-kpi-val"><?php echo esc_html( $e3_sst_effect ); ?></span>
							<div class="ga4-kpi-bar"><i style="--fill: 0.44"></i></div>
							<p><?php echo esc_html( ucfirst( $e3_sst_label ) ); ?>.</p>
						</div>
					</div>

					<p class="ga4-case-disclaimer">Wichtige Abgrenzung: Dieses Ergebnis stammt aus einem umfassenden Gesamtprojekt mit serverseitiger Messung und CRM-Anbindung (Stufe 4) — keine pauschale Prognose für das reine Browser-Setup.</p>
					<p><a class="satzlink" href="<?php echo esc_url( $results_url . '#rueckmeldung' ); ?>" data-track-action="tracking_acceptance_case" data-track-category="navigation">Datenfluss im anonymisierten Praxisfall ansehen →</a></p>
				</div>
			</div>
			<aside class="marg"><p class="note"><span class="label">Konten und Eigentum</span>GTM, GA4 und Werbekonten bleiben von Tag eins an bei Ihnen. Die Dokumentation erklärt das Setup auch dem nächsten Entwickler ohne Abhängigkeit.</p></aside>
		</div>
	</section>

	<section id="angebot" data-track-section="tracking_offer">
		<div class="blatt reihe">
			<div class="spalte-links"><div class="kapitel" aria-hidden="true"><span class="nr">05</span><span class="titel">Preis &amp; Stufen</span><span class="strich"></span></div></div>
			<div class="voll">
				<div class="ga4-stage-finder ga4-reveal" data-ga4-finder data-stages="<?php echo esc_attr( (string) wp_json_encode( $finder_stages ) ); ?>">
					<div class="ga4-finder-intro">
						<p class="mono stempelfarbe">Entscheidungshilfe in drei Klicks · kein unnötiger Overkill</p>
						<h2 class="kopf leise">Welche Ausbaustufe passt zu Ihrer aktuellen Lage?</h2>
						<p>Sie kaufen immer genau das Setup, das Ihre aktuelle Struktur wirklich braucht. Server-Side oder CRM werden erst empfohlen, wenn Ihr Setup es erfordert.</p>
					</div>

					<div class="ga4-finder-grid">
						<div class="ga4-finder-questions">
							<fieldset class="ga4-q-group">
								<legend>1. Was steht heute bereits?</legend>
								<div class="ga4-pill-row">
									<button type="button" aria-pressed="true" class="is-active" data-q="setup" data-v="fresh">Neu oder unsauber gemessen</button>
									<button type="button" aria-pressed="false" data-q="setup" data-v="browser_limits">Browser-Setup verliert Daten</button>
								</div>
							</fieldset>

							<fieldset class="ga4-q-group">
								<legend>2. Welche Kanäle tragen Ihr Budget?</legend>
								<div class="ga4-pill-row">
									<button type="button" aria-pressed="true" class="is-active" data-q="channels" data-v="ads_only">Google Ads / SEO</button>
									<button type="button" aria-pressed="false" data-q="channels" data-v="ads_meta">Google Ads + Meta parallel</button>
								</div>
							</fieldset>

							<fieldset class="ga4-q-group">
								<legend>3. Was soll die Kampagnen steuern?</legend>
								<div class="ga4-pill-row">
									<button type="button" aria-pressed="true" class="is-active" data-q="goal" data-v="leads">Saubere Anfrage-Conversions</button>
									<button type="button" aria-pressed="false" data-q="goal" data-v="crm">Qualifizierte CRM-Abschlüsse</button>
								</div>
							</fieldset>
						</div>

						<div class="ga4-finder-result" aria-live="polite" data-finder-result>
							<span class="ga4-finder-stage-tag" data-finder-tag>Empfehlung · Stufe 1</span>
							<h3 data-finder-name><?php echo esc_html( $entry['name'] ); ?></h3>
							<p class="ga4-finder-price"><strong data-finder-price><?php echo esc_html( $entry['price'] ); ?></strong> <small data-finder-weeks><?php echo esc_html( $entry['weeks'] ); ?></small></p>
							<p class="ga4-finder-scope" data-finder-scope><?php echo esc_html( $entry['scope'] ); ?></p>
							<p class="ga4-finder-rationale" data-finder-rationale><?php echo esc_html( $stage_rationales['measurement'] ); ?></p>
							<div class="ga4-finder-actions">
								<a class="tun" href="<?php echo esc_url( $contact_url ); ?>" data-track-action="cta_tracking_project" data-track-category="lead_gen">Tracking anfragen <span class="pf" aria-hidden="true">→</span></a>
								<a class="satzlink ga4-finder-sst" href="<?php echo esc_url( $sst_url ); ?>" hidden data-finder-sst data-track-action="tracking_finder_to_sst" data-track-category="navigation">Details zu Server-Side Tracking →</a>
							</div>
						</div>
					</div>
				</div>

				<div class="tafel ga4-product-contract" id="stufe-1">
					<div>
						<p class="mono stempelfarbe">Festpreis für das Grundprodukt</p>
						<h2><?php echo esc_html( $entry['name'] ); ?> für <?php echo esc_html( $entry['price'] ); ?> netto.</h2>
						<p class="aufriss">Alle fünf Lieferbausteine gelten für eine Website und bis zu drei Haupt-Conversions. Systeme, Formulare und Zugänge grenzen wir vor dem Start schriftlich ab.</p>
						<p class="mono"><?php echo esc_html( $entry['weeks'] ); ?> · <?php echo esc_html( $entry['terms'] ); ?></p>
						<div class="ausgang"><a class="tun" href="<?php echo esc_url( $contact_url ); ?>" data-track-action="cta_tracking_project" data-track-category="lead_gen">Tracking anfragen <span class="pf" aria-hidden="true">→</span></a></div>
					</div>
					<div class="ga4-product-contract__extension">
						<h3>Transparente Abgrenzung &amp; Folgekosten</h3>
						<p>Im Grundprodukt entstehen durch das Tracking keine laufenden Infrastrukturkosten: kein eigener Server, kein Hosting-Vertrag. Nutzen Sie ein kostenpflichtiges Consent-Tool, bleibt dessen Lizenz direkt bei Ihnen.</p>
						<p>Braucht Ihr Setup darüber hinaus einen eigenen Tracking-Server, Meta CAPI oder eine CRM-Übergabe, gelten die festen Stufen unten — vorab schriftlich geklärt.</p>
						<?php if ( '' !== $sst_costs_url ) : ?>
							<p>Für die Kostenkalkulation eines Server-Ausbaus: <a class="satzlink" href="<?php echo esc_url( $sst_costs_url ); ?>" data-track-action="ga4_to_sst_cost_guide" data-track-category="internal_link">was Server-Side Tracking kostet</a>.</p>
						<?php endif; ?>
						<a class="satzlink" href="#messleiter" data-track-action="tracking_offer_ladder" data-track-category="navigation">Die vier Stufen mit Festpreis im Überblick ↓</a>
					</div>
				</div>

				<?php
				get_template_part(
					'template-parts/tracking-ladder',
					null,
					[
						'current'        => 'measurement',
						'heading'        => 'Wenn die Messung im Browser nicht reicht.',
						'track_category' => 'navigation',
					]
				);
				?>
			</div>
		</div>
	</section>

	<section id="faq" data-track-section="tracking_faq">
		<div class="blatt reihe">
			<div class="spalte-links"><div class="kapitel" aria-hidden="true"><span class="nr">06</span><span class="titel">Fragen</span><span class="strich"></span></div></div>
			<div class="haupt">
				<h2 class="kopf leise">Was vor dem Auftrag noch wichtig ist.</h2>
				<?php if ( ! empty( $faq_items ) ) : ?>
					<div class="fragen" data-faq-group>
						<?php foreach ( $faq_items as $item ) : ?>
							<?php
							$question = isset( $item['question'] ) ? (string) $item['question'] : '';
							$answer   = isset( $item['answer'] ) ? (string) $item['answer'] : '';
							if ( '' === $question || '' === $answer ) {
								continue;
							}
							?>
							<details name="ga4-faq"><summary><?php echo esc_html( $question ); ?></summary><div class="huelle"><div><p class="antwort"><?php echo esc_html( $answer ); ?></p></div></div></details>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="abschluss" id="anfrage" data-track-section="tracking_final_cta">
		<div class="blatt reihe"><div class="ganz"><div class="tafel"><div class="reihe">
			<div class="haupt">
				<p class="mono stempelfarbe">Nächster Schritt · Unverbindliche Ersteinschätzung</p>
				<h2>Was soll bei Ihnen als Conversion ankommen?</h2>
				<p>Für <a href="<?php echo esc_url( home_url( '/woocommerce-agentur-hannover/' ) ); ?>">Bestellungen in WooCommerce</a> lässt sich der Kaufwert direkt mit dem Shop abgleichen.</p>
				<p class="aufriss">Nennen Sie mir Ihre Domain — oder starten Sie direkt in die kurze Projektanfrage. Sie erhalten eine klare Einschätzung, welche Stufe sinnvoll ist und was vorab geprüft werden sollte.</p>
				<form class="ga4-close-form" action="<?php echo esc_url( home_url( '/kontakt/' ) ); ?>" method="get">
					<input type="hidden" name="type" value="project">
					<input type="hidden" name="focus" value="tracking">
					<label class="nur-vorlesen" for="ga4-close-url">Ihre Website-Domain (optional)</label>
					<input id="ga4-close-url" type="text" inputmode="url" name="url" placeholder="ihre-firma.de (optional)" autocomplete="url">
					<button type="submit" class="tun" data-track-action="cta_tracking_project" data-track-category="lead_gen">Tracking anfragen <span class="pf" aria-hidden="true">→</span></button>
				</form>
				<p class="mono"><?php echo esc_html( $response_label ); ?> · Anfrage ist noch kein Auftrag</p>
			</div>
			<aside class="marg"><p class="note"><span class="label">Nach Ihrer Anfrage</span>Sie erhalten eine fachliche Einordnung zu Setup, Zugängen und sinnvollster Stufe. Beauftragt wird erst nach festem schriftlichem Scope und Ihrer Zusage.</p></aside>
		</div></div></div></div>
	</section>
</div>

<?php get_footer(); ?>
