<?php
/**
 * Template Name: Server-Side Tracking für B2B-Leadgenerierung
 * Description: Money-Page für Server-Side Tracking (Server-GTM, GA4, Google Ads,
 *              Meta CAPI, Consent-Gate) mit First-Party-Routing-Prüfstand,
 *              Signalverlust-Graph, interaktivem Paralleltest-Diff,
 *              Dual-View-Architektur und eigenem Anfrageformular.
 *              Primärer CTA: Formular auf der Seite (#anfrage), das über
 *              nexus/v1/contact-request mit type=project und focus=tracking
 *              in den bestehenden Kontakt-Intake schreibt.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ── URLs ───────────────────────────────────────────────────────
$page_url        = trailingslashit( home_url( '/server-side-tracking-b2b/' ) );
$ga4_setup_url   = home_url( '/ga4-tracking-setup/' );
$gtm_guide_url   = home_url( '/server-side-tracking-gtm/' );
$e3_case_url     = function_exists( 'hu_e3_canon' )
	? (string) ( hu_e3_canon()['url'] ?? home_url( '/case-study-solar-leadgenerierung/' ) )
	: home_url( '/case-study-solar-leadgenerierung/' );
$privacy_url     = function_exists( 'nexus_get_page_url' )
	? nexus_get_page_url( [ 'datenschutz' ], home_url( '/datenschutz/' ) )
	: home_url( '/datenschutz/' );
$form_anchor     = '#anfrage';
$rest_endpoint   = rest_url( 'nexus/v1/contact-request' );
$setup_cta_label = 'Tracking anfragen';

$glossary = static function ( string $slug, string $label ) : string {
	return function_exists( 'nexus_glossary_link' )
		? nexus_glossary_link( $slug, $label )
		: esc_html( $label );
};

// ── Preis- und Lieferkanon ────────────────────────────────────
$ladder               = hu_tracking_product_ladder();
$measurement_product  = $ladder['measurement'];
$server_product       = $ladder['standard'];
$standard_setup_price = $server_product['price'];
$standard_care_price  = hu_tracking_price( 'standard', 'care' );
$standard_terms       = hu_tracking_package_detail( 'standard', 'terms' );
$standard_minutes     = hu_tracking_package_detail( 'standard', 'included_minutes' );
$delivery_window      = $server_product['weeks'];
$meta_product         = $ladder['pro'];
$crm_product          = $ladder['individual'];

// ── Beleg: ein Vorher-nachher-Wert aus dem dokumentierten Fall ─
$sst_effect = function_exists( 'hu_e3_metric' ) ? hu_e3_metric( 'sst_effect' ) : '';
$cpl_tested = function_exists( 'hu_e3_metric' ) ? hu_e3_metric( 'cpl_tested' ) : '';
$case_label = function_exists( 'hu_e3_canon' ) ? (string) ( hu_e3_canon()['case_label_genitive'] ?? '' ) : '';

// ── Formular-Registries (bestehender Kontakt-Intake) ──────────
$ad_platform_options = function_exists( 'nexus_get_contact_ad_platform_options' )
	? nexus_get_contact_ad_platform_options()
	: [];
$ad_budget_options   = function_exists( 'nexus_get_contact_ad_budget_options' )
	? nexus_get_contact_ad_budget_options()
	: [];
$referral_options    = function_exists( 'nexus_get_inquiry_referral_options' )
	? nexus_get_inquiry_referral_options()
	: [];
$focus_options       = function_exists( 'nexus_get_contact_focus_options' )
	? nexus_get_contact_focus_options()
	: [];
$tracking_focus_types = isset( $focus_options['tracking']['types'] )
	? implode( ',', array_map( 'sanitize_key', (array) $focus_options['tracking']['types'] ) )
	: 'project';

// ── Register REG. 01-06 ────────────────────────────────────────
$register_items = [
	[ 'id' => 'umfang', 'label' => 'Lieferumfang', 'action' => 'toc_scope' ],
	[ 'id' => 'pruefung', 'label' => 'Signal & Diff', 'action' => 'toc_acceptance' ],
	[ 'id' => 'pakete', 'label' => 'Preise & Stufen', 'action' => 'toc_packages' ],
	[ 'id' => 'vertiefung', 'label' => 'DSGVO & Technik', 'action' => 'toc_details' ],
	[ 'id' => 'faq', 'label' => 'Fragen', 'action' => 'toc_faq' ],
	[ 'id' => 'anfrage', 'label' => 'Anfrage', 'action' => 'toc_form' ],
];

// ── Hero-Routing-Prüfstand: 3 klickbare Szenarien ──────────────
$monitor_scenarios = [
	[
		'key'      => 'itp',
		'tab'      => '01 · Safari / ITP',
		'badge'    => 'HTTP 200 · FIRST-PARTY',
		'track'    => 'sst_monitor_scenario_itp',
		'targets'  => [
			[ 'name' => 'GA4 Measurement', 'state' => 'First-Party-Hit stabilisiert', 'tone' => 'ok' ],
			[ 'name' => 'Google Ads', 'state' => 'Enhanced Conversions aktiv', 'tone' => 'ok' ],
			[ 'name' => 'Meta CAPI', 'state' => 'Optional in Stufe 3', 'tone' => 'dedup' ],
		],
		'logs'     => [
			'GET https://sst.ihre-domain.de/g/collect → 200 OK (Same-Site DNS CNAME)',
			'First-Party-Session: serverseitiger Cookie-Kontext statt 7-Tage-Browser-Grenze',
			'Dispatch: GA4 + Google Ads nach geprüfter Consent-Freigabe',
		],
		'takeaway' => 'Safari ITP und viele Skriptblocker treffen Third-Party-Endpunkte zuerst. Über Ihre eigene Subdomain bleibt die technische Zustellung innerhalb erteilter Einwilligung stabil.',
	],
	[
		'key'      => 'dedup',
		'tab'      => '02 · Meta Dedup',
		'badge'    => 'EVENT_ID · DEDUPLIZIERT',
		'track'    => 'sst_monitor_scenario_dedup',
		'targets'  => [
			[ 'name' => 'GA4 Measurement', 'state' => '1 Lead-Ereignis erfasst', 'tone' => 'ok' ],
			[ 'name' => 'Google Ads', 'state' => 'Conversion eindeutig zugeordnet', 'tone' => 'ok' ],
			[ 'name' => 'Meta CAPI', 'state' => 'Pixel + Server über event_id vereint', 'tone' => 'dedup' ],
		],
		'logs'     => [
			'Browser Pixel: Lead (event_id: lead_94a2f1) an Meta übermittelt',
			'Server-GTM CAPI: Lead (event_id: lead_94a2f1) serverseitig nachgesendet',
			'Meta Event-Deduplizierung: identische event_id → exakt 1 Conversion gezählt',
		],
		'takeaway' => 'Wenn Meta Pixel und Conversion API parallel ohne gemeinsame event_id laufen, meldet das Werbekonto doppelte Leads. Im Paralleltest wird exakt auf 1-zu-1-Zählung abgeglichen.',
	],
	[
		'key'      => 'consent',
		'tab'      => '03 · Consent Gate',
		'badge'    => 'GATE · CONSENT DENIED',
		'track'    => 'sst_monitor_scenario_consent',
		'targets'  => [
			[ 'name' => 'GA4 Measurement', 'state' => 'Ohne Marketing-Cookie-Signal', 'tone' => 'blocked' ],
			[ 'name' => 'Google Ads', 'state' => 'Ad-Storage blockiert', 'tone' => 'blocked' ],
			[ 'name' => 'Meta CAPI', 'state' => 'Server-Tag am Gate gestoppt', 'tone' => 'blocked' ],
		],
		'logs'     => [
			'Consent-Signal: ad_storage=denied, analytics_storage=denied',
			'Server-GTM Gate: Marketing-Tags blockiert, IP und Cookies verworfen',
			'Prüfprotokoll: keine Umgehung der Einwilligung über den Server-Endpunkt',
		],
		'takeaway' => 'Server-Side Tracking umgeht keine Einwilligung. Lehnt ein Besucher ab, stoppt die Server-Weiche die Weiterleitung an Werbeplattformen nachvollziehbar und protokollierbar.',
	],
];

// ── Lieferumfang des serverseitigen Scopes ────────────────────
$setup_items = [
	[ 't' => 'Messplan, GA4, GTM und Google Ads', 's' => 'Die browserseitige Messbasis ist enthalten. Haupt-Conversions, Parameter und das Verhalten je Consent-Zustand werden schriftlich festgelegt.' ],
	[ 't' => 'Eigener Server-Endpunkt', 's' => 'Server-GTM auf Ihrer Tracking-Subdomain und in Ihren Konten. Hosting wird separat abgerechnet und bleibt in Ihrer Verfügung.' ],
	[ 't' => 'Enhanced Conversions nach Datenlage', 's' => 'Die Umsetzung hängt davon ab, was Formular und Consent tragen. Meta CAPI und das Rücksignal aus dem CRM sind eigene Stufen darüber.' ],
	[ 't' => 'Paralleltest vor der Umschaltung', 's' => 'Neue und bisherige Messung werden auf fehlende und doppelte Events geprüft. Unterschiede und bekannte Grenzen stehen im Protokoll.' ],
	[ 't' => 'Versionen und Übergabe', 's' => 'Sie erhalten GTM-Versionen, Messplan, Testprotokoll und die Dokumentation des Datenflusses. Zugänge und Konten bleiben bei Ihnen.' ],
];

// ── Budget- & Stufen-Einordnung für Geschäftsführer ───────────
$stage_fit_cards = [
	[
		'stage'  => 'Stufe 1 · Browser',
		'price'  => $measurement_product['price'],
		'title'  => 'Reicht im Browser',
		'fit'    => 'Für kleinere Ads-Budgets (unter ca. 2.000 € im Monat), eine Domain, klare Formular-Conversions und ohne Meta-Skalierung.',
		'note'   => 'Kein Server, kein monatliches Hosting.',
		'href'   => $ga4_setup_url . '#stufe-1',
		'link'   => 'Zur Browser-Basis',
		'action' => 'sst_fit_to_measurement',
		'mark'   => false,
	],
	[
		'stage'  => 'Stufe 2 · Diese Seite',
		'price'  => $standard_setup_price,
		'title'  => 'Ab hier trägt Server-Side',
		'fit'    => 'Sobald Google Ads das Budget trägt, Browser-Messlücken den CPL verzerren oder First-Party-Kontrolle gefordert ist.',
		'note'   => 'Inkl. Browser-Messbasis und Paralleltest.',
		'href'   => '#anfrage',
		'link'   => 'Scope anfragen',
		'action' => 'sst_fit_standard',
		'mark'   => true,
	],
	[
		'stage'  => 'Stufe 3 · Meta CAPI',
		'price'  => $meta_product['price'],
		'title'  => 'Ab hier mit Meta CAPI',
		'fit'    => 'Wenn Google und Meta parallel Leads liefern, mehrere Funnel laufen und pixelbasierte Doppelzählungen bereinigt werden müssen.',
		'note'   => 'Bis zu 8 Events + event_id-Deduplizierung.',
		'href'   => '#anfrage',
		'link'   => 'Mit Meta CAPI anfragen',
		'action' => 'sst_fit_pro',
		'mark'   => false,
	],
	[
		'stage'  => 'Stufe 4 · CRM-Signal',
		'price'  => $crm_product['price'],
		'title'  => 'Ab hier bis ins CRM',
		'fit'    => 'Für längere B2B-Angebotszyklen, in denen nicht jede Formular-Anfrage zählt, sondern qualifizierte Leads und Abschlüsse.',
		'note'   => 'Offline-Conversions direkt aus dem CRM.',
		'href'   => '#anfrage',
		'link'   => 'CRM-Anbindung klären',
		'action' => 'sst_fit_crm',
		'mark'   => false,
	],
];

// ── Interaktiver Paralleltest-Diff ────────────────────────────
$parallel_diff_cases = [
	[
		'key'         => 'form_lead',
		'tab'         => '01 · Formular-Anfrage (Safari)',
		'before'      => [
			'Endpoint: google-analytics.com (Third-Party)',
			'Cookie-Lebensdauer: durch Safari ITP begrenzt',
			'Skript blockiert → Anfrage fehlt in Google Ads',
			'Postfach zählt 1 Anfrage · Konto zählt 0',
		],
		'after'       => [
			'Endpoint: sst.ihre-domain.de (First-Party CNAME)',
			'Server-Client hält Parameter sauber über eigene Subdomain',
			'Enhanced Conversions (gehasht) bei vorliegendem Consent',
			'Paralleltest-Protokoll bestätigt 1:1 mit Postfach',
		],
		'biz_effect'  => 'Google Ads optimiert auf reale Anfragen statt fehlender Signale. Weniger Blindflug bei Geboten und Kosten pro Anfrage.',
		'tech_checks' => [
			'event_name'    => 'generate_lead',
			'delivery'      => 'HTTP 200 · sst.ihre-domain.de',
			'dedup_status'  => '1:1 Abgleich gegen CRM/Postfach',
			'consent_flags' => 'ad_storage=granted · ec_hash=sha256',
		],
	],
	[
		'key'         => 'meta_hybrid',
		'tab'         => '02 · Meta Pixel + CAPI Dedup',
		'before'      => [
			'Meta Pixel feuert im Browser unkontrolliert oder mehrfach',
			'Alternativ fehlt event_id zwischen Browser und Server',
			'Meta Ads zählt eine Anfrage zweimal',
			'CPL im Ads-Manager wirkt künstlich halb so hoch',
		],
		'after'       => [
			'Web-GTM und Server-GTM erzeugen eine geteilte event_id',
			'Meta CAPI sendet Server-Event mit derselben event_id',
			'Event-Match-Quality-Parameter (nach Consent) sauber geprüft',
			'Events Manager zeigt „Dedupliziert“ statt Doppelzählung',
		],
		'biz_effect'  => 'Keine geschönten Meta-Zahlen mehr. Budget fließt nur dort hin, wo tatsächlich ein eindeutiger Lead angekommen ist.',
		'tech_checks' => [
			'event_name'    => 'Lead (Pixel + CAPI)',
			'event_id'      => 'uuid_shared_web_and_sgtm',
			'dedup_status'  => '100 % dedupliziert im Paralleltest',
			'consent_flags' => 'Meta CAPI nur bei Marketing-Freigabe',
		],
	],
	[
		'key'         => 'consent_denied',
		'tab'         => '03 · Consent abgelehnt (Gate)',
		'before'      => [
			'Versteckte Pixel-Reste oder fehlerhafte Trigger feuern trotz Ablehnung',
			'Unklar, welche Daten an US-Drittanbieter abfließen',
			'Keine Trennung zwischen technischer Funktion und Marketing',
			'Risiko bei Prüfung durch Datenschutzbeauftragte',
		],
		'after'       => [
			'Consent-Status wird vor jedem Server-Dispatch geprüft',
			'Bei „denied“ blockiert das Server-Gate Marketing-Tags hart',
			'IP-Kürzung und Entfernung sensibler Header im Server-Container',
			'Prüfprotokoll dokumentiert das Verhalten je Banner-Zustand',
		],
		'biz_effect'  => 'Belastbare Grundlage für Geschäftsführung und Datenschutz. Saubere Trennung zwischen Einwilligung und Messung.',
		'tech_checks' => [
			'event_name'    => 'consent_update → denied',
			'delivery'      => 'Blocked at sGTM Server Gate',
			'dedup_status'  => '0 Marketing-Events ausgeliefert',
			'consent_flags' => 'gcs=G100 · strip_ip=true',
		],
	],
];

// ── Formular Quick-Chips ──────────────────────────────────────
$form_quick_chips = [
	[
		'key'    => 'ads_ga4_gap',
		'label'  => 'Ads vs. GA4 weichen ab',
		'action' => 'sst_form_chip_ads_ga4',
		'text'   => 'GA4 und Google Ads melden deutlich andere Anfragenzahlen als unser Postfach bzw. CRM.',
	],
	[
		'key'    => 'meta_capi',
		'label'  => 'Meta zählt doppelt / CAPI',
		'action' => 'sst_form_chip_meta',
		'text'   => 'Meta Pixel und Conversion API sollen mit sauberer event_id-Deduplizierung parallel laufen.',
	],
	[
		'key'    => 'safari_itp',
		'label'  => 'Safari / ITP & Signalverlust',
		'action' => 'sst_form_chip_itp',
		'text'   => 'Hoher Anteil an Safari-/iOS-Nutzern und Content-Blockern; wir brauchen eine eigene First-Party-Subdomain.',
	],
	[
		'key'    => 'crm_feedback',
		'label'  => 'CRM-Rücksignal an Ads',
		'action' => 'sst_form_chip_crm',
		'text'   => 'Qualifizierte Leads und Abschlüsse aus dem CRM sollen als Offline-Conversion zurück an die Werbekonten.',
	],
];

// ── 11) FAQ ───────────────────────────────────────────────────
$faq = [
	[
		'question' => 'Welches Problem löst Server-Side Tracking, und welches nicht?',
		'answer'   => 'Server-Side Tracking macht den Datenfluss kontrollierbarer: Messsignale laufen zunächst an einen eigenen Endpunkt und werden von dort gezielt an GA4, Google Ads oder Meta weitergegeben. Das kann fehlende oder doppelte Events reduzieren und die Zuordnung stabilisieren. Es erzeugt aber keine zusätzliche Nachfrage und ersetzt weder ein gutes Angebot noch funktionierende Kampagnen.',
	],
	[
		'question' => 'Brauche ich eine Server-Side-Tracking-Agentur oder einen spezialisierten Freelancer?',
		'answer'   => 'Für die Qualität des Setups ist weniger die Unternehmensform entscheidend als die Person, die Messkonzept, Server-GTM, Consent, Deduplizierung und Abnahme tatsächlich verantwortet. Als spezialisierter Freelancer plane und implementiere ich die Messstrecke selbst, ohne Übergabe zwischen Vertrieb, Projektmanagement und Technik. Für größere Setups mit mehreren Märkten, Shops oder komplexen Datenpipelines wird der Umfang vorab klar abgegrenzt.',
	],
	[
		'question' => 'Was kostet Server-Side Tracking?',
		'answer'   => sprintf( 'Der serverseitige Grundumfang kostet %1$s netto einmalig, inklusive browserseitiger Messbasis. Mit Meta Conversion API und Deduplizierung sind es %2$s netto, mit Rücksignal aus dem CRM %3$s netto. Server-Hosting kommt separat über Ihr Konto hinzu. Laufende Betreuung ist optional: für den Grundumfang %4$s netto, %5$s. Reicht Messung im Browser, kostet Conversion-Tracking %6$s netto.', $standard_setup_price, $meta_product['price'], $crm_product['price'], $standard_care_price, $standard_terms, $measurement_product['price'] ),
	],
	[
		'question' => 'Was ist der Unterschied zwischen Client-Side und Server-Side Tracking?',
		'answer'   => 'Client-Side bedeutet: der Browser des Besuchers sendet die Daten selbst an GA4, Google Ads oder Meta. Das ist einfach einzurichten, hängt aber von Browsereinstellungen, Erweiterungen und Skript-Laufzeiten ab. Server-Side bedeutet: der Browser sendet an einen eigenen Endpunkt, dieser verteilt weiter. In der Praxis ist meist ein hybrides Setup sinnvoll: beide Wege parallel, mit Deduplizierung, damit nichts doppelt gezählt wird.',
	],
	[
		'question' => 'Ist Server-Side Tracking automatisch DSGVO-konform?',
		'answer'   => 'Nein. Der Serverweg ändert nicht automatisch die rechtliche Grundlage einer Verarbeitung. Server-Side Tracking ersetzt weder Consent-Management noch Rechtsberatung. Das technische Setup berücksichtigt die Signale Ihres vorhandenen Consent-Tools; die rechtliche Bewertung des konkreten Datenflusses bleibt eine separate Aufgabe.',
	],
	[
		'question' => 'Funktioniert das mit WordPress und meinen Werbeplattformen?',
		'answer'   => sprintf( 'WordPress ist ein häufiger Ausgangspunkt. Der serverseitige Grundumfang umfasst die Messbasis mit GA4 und Google Ads, Server-GTM auf eigener Subdomain, Enhanced Conversions nach Datenlage sowie den Paralleltest. Mit Meta Conversion API und Deduplizierung kostet das Setup %1$s netto, mit Rücksignal aus dem CRM %2$s netto. Shops und zusätzliche Events werden nach technischer Aufnahme abgegrenzt.', $meta_product['price'], $crm_product['price'] ),
	],
	[
		'question' => 'Was bringt Server-Side Tracking messbar?',
		'answer'   => '' !== $sst_effect
			? sprintf( 'Das Ergebnis hängt von Setup, Browsermix, Consent-Verhalten und bisheriger Event-Qualität ab. Im dokumentierten Fall eines %1$s lagen die Kosten pro Anfrage drei bis vier Tage nach dem Livegang der serverseitigen Messung %2$s niedriger, während die Kampagnen weiterliefen. Der Vorher-nachher-Vergleich zeigt den Verlauf des Projekts. Den technischen Unterschied für Ihr Setup prüfe ich im Paralleltest in Ihren eigenen Konten.', $case_label, $sst_effect )
			: 'Eine seriöse Prozentzahl lässt sich vor dem Paralleltest nicht nennen. Das Ergebnis hängt vom bestehenden Setup, Browsermix, Consent-Verhalten und der bisherigen Event-Qualität ab. Deshalb läuft die neue Messung zunächst neben der alten. Entscheidend ist die nachvollziehbare Differenz in Ihren eigenen Konten, nicht eine pauschale Erfolgszahl.',
	],
	[
		'question' => 'Wie lange dauert die Einrichtung?',
		'answer'   => sprintf( 'Server-Side Tracking ist in der Regel innerhalb von %s produktiv, gerechnet ab Bereitstellung der Zugänge. Die größte Variable ist meist die Abstimmung der Conversion-Ziele sowie die Freigabe von DNS und Konten. Nach der Übergabe kann laufende Kontrolle separat vereinbart werden.', $delivery_window ),
	],
	[
		'question' => 'Wann lohnt es sich nicht?',
		'answer'   => 'Bei sehr wenig Traffic, ohne laufende Kampagnen, ohne klar definierte Conversion-Ziele oder wenn niemand auf Basis der Daten Budget steuert. Dann ist eine bessere Messung nicht die erste Baustelle. Konten, Container und Hosting würden zwar bei Ihnen bleiben, aber der technische Aufwand hätte noch keinen belastbaren Entscheidungsnutzen.',
	],
];

// ── Schema.org: Service + FAQPage ────────────────────────────
$author_person = function_exists( 'hu_get_canonical_author_person' )
	? hu_get_canonical_author_person()
	: [
		'@type' => 'Person',
		'name'  => 'Haşim Üner',
		'url'   => home_url( '/' ),
	];

$service_offers = array_values( array_slice( hu_tracking_ladder_offers(), 1 ) );
foreach ( $service_offers as &$offer_item ) {
	if ( isset( $offer_item['url'] ) && false === strpos( (string) $offer_item['url'], '/server-side-tracking-b2b/' ) ) {
		$offer_item['url'] = $page_url . '#messleiter';
	}
}
unset( $offer_item );

$service_schema = [
	'@context'         => 'https://schema.org',
	'@type'            => 'Service',
	'@id'              => $page_url . '#service',
	'name'             => 'Server-Side Tracking einrichten lassen',
	'serviceType'      => 'Server-Side Tagging: Server-GTM, GA4, Google Ads und Meta CAPI über eine eigene Tracking-Subdomain',
	'url'              => $page_url,
	'mainEntityOfPage' => [ '@id' => $page_url . '#webpage' ],
	'description'      => 'Einrichtung und Paralleltest von Server-Side Tracking: Server-GTM auf eigener Tracking-Subdomain, GA4, Google Ads, Consent-Gate und dokumentierte Übergabe. Meta Conversion API und CRM-Rücksignal als eigene Stufen mit vorab festem Preis, laufende Kontrolle optional. Hosting und Konten bleiben beim Kunden.',
	'serviceOutput'    => 'Server-GTM auf eigener Tracking-Subdomain, GA4, Google Ads, Consent-Gate, Paralleltest-Protokoll und dokumentierte Übergabe in Ihren Konten',
	'provider'         => [ '@id' => home_url( '/#organization' ) ],
	'author'           => $author_person,
	'areaServed'       => [
		[
			'@type' => 'Country',
			'name'  => 'Deutschland',
		],
		[
			'@type' => 'Country',
			'name'  => 'Österreich',
		],
		[
			'@type' => 'Country',
			'name'  => 'Schweiz',
		],
	],
	'offers'           => $service_offers,
];

$faq_schema = [
	'@context'   => 'https://schema.org',
	'@type'      => 'FAQPage',
	'@id'        => $page_url . '#faq',
	'url'        => $page_url,
	'mainEntity' => [],
];

foreach ( $faq as $faq_item ) {
	$faq_schema['mainEntity'][] = [
		'@type'          => 'Question',
		'name'           => $faq_item['question'],
		'acceptedAnswer' => [
			'@type' => 'Answer',
			'text'  => $faq_item['answer'],
		],
	];
}

get_header();
?>

<div id="primary" class="hu-sst doku sst-product-page" data-track-page="server-side-tracking-b2b">
	<header class="kopfteil" id="hero" data-track-section="hero">
		<div class="blatt sst-hero-grid">
			<div class="sst-hero-copy">
				<p class="gegenstand">Server-Side Tracking · Server-GTM · First-Party · Consent</p>
				<h1 id="hu-sst-hero-title">Server-Side Tracking einrichten lassen. Mit Paralleltest in Ihren Konten.</h1>
				<p class="aufriss">Wenn Safari, Content-Blocker und brüchige Browser-Skripte Conversions verschlucken, steuert Ihr Werbebudget nach lückenhaften Zahlen. Ich richte Ihre eigene First-Party-Messstrecke über <code>sst.ihre-domain.de</code> ein und prüfe jeden Event im Paralleltest gegen das bestehende Setup.</p>
				<div class="ausgang">
					<a class="tun" href="<?php echo esc_url( $form_anchor ); ?>" data-track-action="cta_form_tracking_check" data-track-category="server_side_tracking_b2b" data-track-section="hero"><?php echo esc_html( $setup_cta_label ); ?> <span class="pf" aria-hidden="true">→</span></a>
					<a class="textlink" href="#pruefung" data-track-action="cta_scope" data-track-category="server_side_tracking_b2b" data-track-section="hero">Paralleltest &amp; Diff ansehen</a>
				</div>
				<p class="mono sst-hero-promise"><?php echo esc_html( hu_response_promise( 'compact' ) ); ?> · Anfrage ist noch kein Auftrag</p>

				<div class="sst-hero-facts" aria-label="Eckdaten zum Server-Side-Setup">
					<div>
						<span>Grundsetup</span>
						<strong><?php echo esc_html( $standard_setup_price ); ?> netto</strong>
						<small>inkl. Browser-Messbasis</small>
					</div>
					<div>
						<span>Umsetzung</span>
						<strong><?php echo esc_html( $delivery_window ); ?></strong>
						<small>Paralleltest &amp; Protokoll</small>
					</div>
					<div>
						<span>Eigentum</span>
						<strong>Ihre Konten</strong>
						<small><a class="satzlink" href="#messleiter" data-track-action="sst_brief_to_ladder" data-track-category="server_side_tracking_b2b">Alle vier Stufen</a></small>
					</div>
				</div>
			</div>

			<aside class="tafel tafel--graphit sst-monitor" aria-label="First-Party-Routing-Prüfstand">
				<div class="sst-monitor__head">
					<span class="sst-monitor__title"><i class="sst-monitor__dot" aria-hidden="true"></i> First-Party-Routing-Prüfstand</span>
					<span class="sst-monitor__badge" data-sst-monitor-badge><?php echo esc_html( $monitor_scenarios[0]['badge'] ); ?></span>
				</div>

				<div class="sst-monitor__tabs" role="tablist" aria-label="Routing-Szenarien wählen">
					<?php foreach ( $monitor_scenarios as $index => $scenario ) : ?>
						<?php $is_first = 0 === $index; ?>
						<button
							type="button"
							class="sst-monitor__tab"
							role="tab"
							id="<?php echo esc_attr( 'sst-tab-' . $scenario['key'] ); ?>"
							aria-controls="<?php echo esc_attr( 'sst-sc-' . $scenario['key'] ); ?>"
							aria-selected="<?php echo $is_first ? 'true' : 'false'; ?>"
							data-sst-scenario="<?php echo esc_attr( $scenario['key'] ); ?>"
							data-badge="<?php echo esc_attr( $scenario['badge'] ); ?>"
							data-track-action="<?php echo esc_attr( $scenario['track'] ); ?>"
							data-track-category="server_side_tracking_b2b"
							data-track-section="hero"
						><?php echo esc_html( $scenario['tab'] ); ?></button>
					<?php endforeach; ?>
				</div>

				<div class="sst-monitor__pipeline" data-sst-pipeline data-active-scenario="itp" aria-hidden="true">
					<div class="sst-monitor__node">
						<span class="sst-monitor__node-kicker">01 · Client</span>
						<strong>Browser</strong>
						<small>Safari ITP / Banner</small>
					</div>
					<div class="sst-monitor__wire">
						<span class="sst-monitor__pulse"></span>
					</div>
					<div class="sst-monitor__node is-core">
						<span class="sst-monitor__node-kicker">02 · First-Party</span>
						<strong>sst.ihre-domain.de</strong>
						<small>Server-GTM · Gate</small>
					</div>
					<div class="sst-monitor__wire">
						<span class="sst-monitor__pulse"></span>
					</div>
					<div class="sst-monitor__node">
						<span class="sst-monitor__node-kicker">03 · Ziele</span>
						<strong>GA4 · Ads · CAPI</strong>
						<small>Prüfbar verteilt</small>
					</div>
				</div>

				<?php foreach ( $monitor_scenarios as $index => $scenario ) : ?>
					<?php $is_first = 0 === $index; ?>
					<div
						class="sst-monitor__panel"
						role="tabpanel"
						id="<?php echo esc_attr( 'sst-sc-' . $scenario['key'] ); ?>"
						aria-labelledby="<?php echo esc_attr( 'sst-tab-' . $scenario['key'] ); ?>"
						data-sst-scenario-panel="<?php echo esc_attr( $scenario['key'] ); ?>"
						<?php echo $is_first ? '' : 'hidden'; ?>
					>
						<div class="sst-monitor__targets">
							<?php foreach ( $scenario['targets'] as $target ) : ?>
								<div class="sst-monitor__target" data-tone="<?php echo esc_attr( $target['tone'] ); ?>">
									<span><?php echo esc_html( $target['name'] ); ?></span>
									<b><?php echo esc_html( $target['state'] ); ?></b>
								</div>
							<?php endforeach; ?>
						</div>
						<ul class="sst-monitor__log">
							<?php foreach ( $scenario['logs'] as $log_line ) : ?>
								<li><?php echo esc_html( $log_line ); ?></li>
							<?php endforeach; ?>
						</ul>
						<p class="sst-monitor__takeaway"><?php echo esc_html( $scenario['takeaway'] ); ?></p>
					</div>
				<?php endforeach; ?>

				<p class="sst-monitor__note">Schematische Datenfluss-Ansicht. Maßgeblich sind die realen Signale im Paralleltest Ihrer Konten.</p>
			</aside>
		</div>
	</header>

	<nav class="hu-page-toc sst-register" aria-label="Abschnitte dieses Dokuments" data-sst-register data-track-section="toc">
		<span class="sst-register__marke" aria-hidden="true"><span class="sst-register__short">Reg.</span><span class="sst-register__full">Register</span></span>
		<div class="sst-register__entries">
			<?php foreach ( $register_items as $idx => $reg ) : ?>
				<a href="#<?php echo esc_attr( $reg['id'] ); ?>" data-track-action="<?php echo esc_attr( $reg['action'] ); ?>" data-track-category="server_side_tracking_b2b" data-track-section="toc"<?php echo 0 === $idx ? ' aria-current="location"' : ''; ?>>
					<span class="sst-register__nr" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $idx + 1 ) ); ?></span>
					<span class="sst-register__txt"><?php echo esc_html( $reg['label'] ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</nav>

	<section id="umfang" data-track-section="umfang">
		<div class="blatt reihe">
			<div class="spalte-links"><div class="kapitel" aria-hidden="true"><span class="nr">01</span><span class="titel">Lieferumfang</span><span class="strich"></span></div></div>
			<div class="haupt">
				<h2 class="kopf">Eine kontrollierbare Server-Messstrecke. Fünf Lieferbausteine.</h2>
				<p>Bei <a href="<?php echo esc_url( home_url( '/woocommerce-agentur-hannover/' ) ); ?>">WooCommerce-Shops</a> gleiche ich die gemessenen Käufe mit den Bestellungen ab.</p>
				<ol class="sst-product-features" role="list" data-sst-reveal>
					<?php foreach ( $setup_items as $index => $item ) : ?>
						<li><span class="sst-product-features__nr" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span><div><h3><?php echo esc_html( $item['t'] ); ?></h3><p><?php echo esc_html( $item['s'] ); ?></p></div></li>
					<?php endforeach; ?>
				</ol>
			</div>
			<aside class="marg"><p class="note"><span class="label">Zuerst den Bedarf klären</span><a class="satzlink" href="<?php echo esc_url( $ga4_setup_url . '#stufe-1' ); ?>" data-track-action="cta_package_to_measurement" data-track-category="server_side_tracking_b2b">Das Tracking-Grundprodukt misst im Browser.</a> Ein Server wird ergänzt, wenn er für Ihre Messstrecke einen konkreten Zweck erfüllt.</p></aside>
		</div>
	</section>

	<section id="pruefung" data-track-section="acceptance">
		<div class="blatt reihe">
			<div class="spalte-links"><div class="kapitel" aria-hidden="true"><span class="nr">02</span><span class="titel">Signal &amp; Diff</span><span class="strich"></span></div></div>
			<div class="voll">
				<p class="mono stempelfarbe">Prüfbarer Lieferbeleg</p>
				<h2 class="kopf">Dasselbe Ereignis. Zwei Messwege. Ein prüfbares Protokoll.</h2>
				<p class="vorspann">Vor der Umschaltung vergleiche ich Browserweg und neuen Serverweg direkt in Ihren Konten. Das Protokoll trennt technische Zustellverluste von Regeln der <?php echo $glossary( 'attribution', 'Attribution' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by nexus_glossary_link(). ?> und hält fest, welche Signale ankommen, fehlen oder doppelt gezählt werden.</p>

				<div class="sst-signal-card" data-sst-chart data-sst-reveal>
					<div class="sst-signal-card__head">
						<div>
							<h3>Signalverlust im Browser vs. First-Party-Messstrecke</h3>
							<p>Warum reine Browser-Tags bei Safari ITP und Skriptblockern Lücken zeigen und wie die eigene Subdomain die Lücke technisch schließt.</p>
						</div>
						<p class="mono sst-signal-card__disclaimer">Schematischer Korridor · Ihren echten Delta-Wert liefert der Paralleltest</p>
					</div>

					<div class="sst-bars">
						<div class="sst-bar-row">
							<div class="sst-bar-row__label">
								<strong>Referenz: Postfach / CRM</strong>
								<span>Angenommene Anfragen im Betrieb</span>
							</div>
							<div class="sst-bar">
								<span class="sst-bar__fill is-ref" style="--bar-scale: 1;"></span>
							</div>
							<span class="sst-bar-row__val">100 %</span>
						</div>

						<div class="sst-bar-row">
							<div class="sst-bar-row__label">
								<strong>Nur Browser (Client-Side)</strong>
								<span>Verluste durch ITP, Blocker &amp; Abbrüche</span>
							</div>
							<div class="sst-bar">
								<span class="sst-bar__fill is-browser" style="--bar-scale: 0.72;"></span>
							</div>
							<span class="sst-bar-row__val">~65–80 %</span>
						</div>

						<div class="sst-bar-row">
							<div class="sst-bar-row__label">
								<strong>Server-Side (First-Party)</strong>
								<span>Stabilisierte Messung bei vorliegendem Consent</span>
							</div>
							<div class="sst-bar">
								<span class="sst-bar__fill is-server" style="--bar-scale: 0.94;"></span>
							</div>
							<span class="sst-bar-row__val">stabilisiert</span>
						</div>
					</div>
					<p class="sst-signal-card__foot">Ohne erteilte Einwilligung werden keine Marketing-Conversions erzwungen. Das Server-Setup schließt technische Transportlücken, kein Consent-Recht.</p>
				</div>

				<div class="sst-stage-fit" data-sst-reveal>
					<div class="sst-stage-fit__head">
						<p class="mono stempelfarbe">Entscheidungsmatrix für die Geschäftsführung</p>
						<h3>Wann Browser-Tracking reicht und ab wann Server-Side, Meta CAPI oder CRM tragen</h3>
					</div>
					<div class="sst-stage-fit__grid">
						<?php foreach ( $stage_fit_cards as $fit_card ) : ?>
							<article class="sst-fit-card<?php echo $fit_card['mark'] ? ' is-current' : ''; ?>">
								<p class="mono sst-fit-card__stage"><?php echo esc_html( $fit_card['stage'] ); ?></p>
								<p class="sst-fit-card__price"><?php echo esc_html( $fit_card['price'] ); ?> <small>netto</small></p>
								<h4><?php echo esc_html( $fit_card['title'] ); ?></h4>
								<p class="sst-fit-card__copy"><?php echo esc_html( $fit_card['fit'] ); ?></p>
								<p class="sst-fit-card__note"><?php echo esc_html( $fit_card['note'] ); ?></p>
								<a class="satzlink" href="<?php echo esc_url( $fit_card['href'] ); ?>" data-track-action="<?php echo esc_attr( $fit_card['action'] ); ?>" data-track-category="server_side_tracking_b2b" data-track-section="acceptance"><?php echo esc_html( $fit_card['link'] ); ?> →</a>
							</article>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="tafel sst-diff" data-sst-diff data-sst-reveal>
					<div class="sst-diff__head">
						<div>
							<p class="mono stempelfarbe">Interaktiver Paralleltest-Diff</p>
							<h3>Was Geschäftsführung und Technik vor der Umschaltung prüfen</h3>
						</div>
						<div class="sst-diff__tabs" role="tablist" aria-label="Prüffälle im Paralleltest wählen">
							<?php foreach ( $parallel_diff_cases as $idx => $diff_case ) : ?>
								<?php $is_first = 0 === $idx; ?>
								<button
									type="button"
									class="sst-diff__tab"
									role="tab"
									id="<?php echo esc_attr( 'sst-diff-tab-' . $diff_case['key'] ); ?>"
									aria-controls="<?php echo esc_attr( 'sst-diff-panel-' . $diff_case['key'] ); ?>"
									aria-selected="<?php echo $is_first ? 'true' : 'false'; ?>"
									data-sst-diff-tab="<?php echo esc_attr( $diff_case['key'] ); ?>"
									data-track-action="<?php echo esc_attr( 'sst_diff_tab_' . $diff_case['key'] ); ?>"
									data-track-category="server_side_tracking_b2b"
									data-track-section="acceptance"
								><?php echo esc_html( $diff_case['tab'] ); ?></button>
							<?php endforeach; ?>
						</div>
					</div>

					<?php foreach ( $parallel_diff_cases as $idx => $diff_case ) : ?>
						<?php $is_first = 0 === $idx; ?>
						<div
							class="sst-diff__panel"
							role="tabpanel"
							id="<?php echo esc_attr( 'sst-diff-panel-' . $diff_case['key'] ); ?>"
							aria-labelledby="<?php echo esc_attr( 'sst-diff-tab-' . $diff_case['key'] ); ?>"
							data-sst-diff-panel="<?php echo esc_attr( $diff_case['key'] ); ?>"
							<?php echo $is_first ? '' : 'hidden'; ?>
						>
							<div class="sst-diff__compare">
								<div class="sst-diff__col is-before">
									<p class="mono">Browser-Messung · Vorher</p>
									<ul>
										<?php foreach ( $diff_case['before'] as $line ) : ?>
											<li><?php echo esc_html( $line ); ?></li>
										<?php endforeach; ?>
									</ul>
								</div>
								<div class="sst-diff__col is-after">
									<p class="mono stempelfarbe">Server-Side · Nachher</p>
									<ul>
										<?php foreach ( $diff_case['after'] as $line ) : ?>
											<li><?php echo esc_html( $line ); ?></li>
										<?php endforeach; ?>
									</ul>
								</div>
							</div>

							<div class="sst-diff__readout">
								<div class="sst-diff__biz">
									<p class="mono">Wirkung für Geschäftsführung</p>
									<p><?php echo esc_html( $diff_case['biz_effect'] ); ?></p>
								</div>
								<div class="sst-diff__tech">
									<p class="mono">Technisches Prüfprotokoll</p>
									<dl>
										<?php foreach ( $diff_case['tech_checks'] as $tech_key => $tech_val ) : ?>
											<div><dt><?php echo esc_html( $tech_key ); ?></dt><dd><?php echo esc_html( $tech_val ); ?></dd></div>
										<?php endforeach; ?>
									</dl>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

				<?php if ( '' !== $sst_effect ) : ?>
					<div class="sst-beleg" data-sst-chart data-sst-reveal>
						<div class="sst-beleg__metric">
							<p class="sst-beleg__zahl"><?php echo esc_html( $sst_effect ); ?></p>
							<div class="sst-beleg__graph" aria-hidden="true">
								<div class="sst-beleg__step">
									<span>Vor Livegang (Browser<?php echo '' !== $cpl_tested ? ' · ' . esc_html( $cpl_tested ) : ''; ?>)</span>
									<div class="sst-bar"><span class="sst-bar__fill is-browser" style="--bar-scale: 1;"></span></div>
								</div>
								<div class="sst-beleg__step">
									<span>3–4 Tage nach Livegang (Server + CRM)</span>
									<div class="sst-bar"><span class="sst-bar__fill is-server" style="--bar-scale: 0.58;"></span></div>
								</div>
							</div>
						</div>
						<div class="sst-beleg__copy">
							<p class="mono stempelfarbe">Beobachteter Projektverlauf</p>
							<p><?php echo esc_html( sprintf( 'niedrigere Kosten pro Anfrage drei bis vier Tage nach dem Livegang der serverseitigen Messung. Die Kampagnen liefen durch. Das ist der beobachtete Verlauf im Projekt eines %s.', $case_label ) ); ?></p>
							<p>Ich habe im Projekt Browser- und Server-Tracking umgesetzt und Rückmeldungen zu qualifizierten Anfragen und Abschlüssen aus dem CRM an die Werbekonten übertragen.</p>
							<p class="sst-beleg__grenze">Hinweis zum Vergleich: Der Wert stammt aus einem Vorher-nachher-Vergleich bei laufenden Kampagnen, nicht aus einem isolierten Parallel-Split. Server-Side Tracking und CRM-Anbindung gingen gemeinsam live; der separate Anteil des Server-Trackings am Ergebnis wurde dabei nicht ermittelt.</p>
							<p><a class="satzlink" href="<?php echo esc_url( $e3_case_url . '#rueckmeldung' ); ?>" data-track-action="internal_sst_solar_case" data-track-category="internal_link" data-track-section="acceptance">Datenfluss und Verlauf im anonymisierten Praxisfall ansehen →</a></p>
						</div>
					</div>
				<?php else : ?>
					<p class="sst-product-evidence"><a class="satzlink" href="<?php echo esc_url( $e3_case_url . '#rueckmeldung' ); ?>" data-track-action="internal_sst_solar_case" data-track-category="internal_link" data-track-section="acceptance">Datenfluss im anonymisierten Praxisfall ansehen →</a><span>Der Fall zeigt, wie Browser- und Server-Tracking mit Rückmeldungen aus dem CRM verbunden wurden.</span></p>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section id="pakete" data-track-section="pakete">
		<div class="blatt reihe">
			<div class="spalte-links"><div class="kapitel" aria-hidden="true"><span class="nr">03</span><span class="titel">Preise &amp; Stufen</span><span class="strich"></span></div></div>
			<div class="voll">
				<div class="tafel sst-product-contract" data-sst-reveal>
					<div>
						<p class="mono stempelfarbe">Ein Festpreis für den beschriebenen Scope</p>
						<h2>Server-Messstrecke für <?php echo esc_html( $standard_setup_price ); ?> netto.</h2>
						<p class="aufriss">Der Gesamtpreis enthält die browserseitige Messbasis und die fünf serverseitigen Lieferbausteine. Die vereinbarten Systeme, Formulare, Events und Consent-Grenzen stehen vor Projektstart schriftlich fest.</p>
						<div class="ausgang"><a class="tun" href="<?php echo esc_url( $form_anchor ); ?>" data-track-action="cta_package_standard" data-track-category="server_side_tracking_b2b" data-track-section="pakete"><?php echo esc_html( $setup_cta_label ); ?> <span aria-hidden="true">→</span></a></div>
					</div>
					<div class="sst-product-contract__costs">
						<h3>Zusätzliche Kosten vorab klären.</h3>
						<p>Server-Hosting wird direkt über Ihr Konto abgerechnet. Meta CAPI und das Rücksignal aus dem CRM sind eigene Stufen mit vorab festem Preis, siehe unten. Zusätzliche Plattformen und größere Event-Umfänge kalkuliere ich nach der Bestandsaufnahme.</p>
						<p>Laufende Betreuung ist optional: <?php echo esc_html( $standard_care_price ); ?> netto für den Grundumfang, <?php echo esc_html( $standard_terms ); ?>. Größere Setups erhalten einen eigenen Prüfumfang und Preis.</p>
						<p>Reicht Messung im Browser, kostet das <a class="satzlink" href="<?php echo esc_url( $ga4_setup_url ); ?>" data-track-action="internal_ga4_setup" data-track-category="internal_link">Tracking-Grundprodukt <?php echo esc_html( $measurement_product['price'] ); ?> netto</a>.</p>
						<?php $sst_costs_url = function_exists( 'hu_sst_kosten_published_url' ) ? hu_sst_kosten_published_url() : ''; ?>
						<?php if ( '' !== $sst_costs_url ) : ?>
							<p>Einen Überblick über externe Hosting- und Einrichtungskosten finden Sie im Artikel <a class="satzlink" href="<?php echo esc_url( $sst_costs_url ); ?>" data-track-action="sst_to_cost_guide" data-track-category="internal_link">Marktpreise für Server-Side Tracking im Vergleich</a>.</p>
						<?php endif; ?>
					</div>
				</div>
				<?php
				get_template_part(
					'template-parts/tracking-ladder',
					null,
					[
						'current'        => 'standard',
						'heading'        => 'Wo dieses Setup in der Leiter steht.',
						'track_category' => 'server_side_tracking_b2b',
					]
				);
				?>
			</div>
		</div>
	</section>

	<section id="vertiefung" data-track-section="technical_details">
		<div class="blatt reihe">
			<div class="spalte-links"><div class="kapitel" aria-hidden="true"><span class="nr">04</span><span class="titel">DSGVO &amp; Technik</span><span class="strich"></span></div></div>
			<div class="voll">
				<p class="mono stempelfarbe">Sichtbare Prüfblöcke statt versteckter Akkordeons</p>
				<h2 class="kopf" id="dsgvo">DSGVO, First-Party und Architektur: klar für Geschäftsführung und Technik.</h2>
				<p class="vorspann">Geschäftsführer prüfen Rechtssicherheit, Eigentum und laufende Kosten; Entwickler prüfen Subdomain, Container-Aufbau und Consent-Signale. Beide Perspektiven bleiben hier sichtbar nebeneinander oder lassen sich gezielt filtern.</p>

				<div class="sst-dual-controls" role="group" aria-label="Perspektive wählen" data-sst-dual-controls>
					<button type="button" class="sst-dual-btn" data-sst-view="business" aria-pressed="false" data-track-action="sst_dual_view_business" data-track-category="server_side_tracking_b2b" data-track-section="technical_details">Geschäftsführer-Sicht</button>
					<button type="button" class="sst-dual-btn" data-sst-view="tech" aria-pressed="false" data-track-action="sst_dual_view_tech" data-track-category="server_side_tracking_b2b" data-track-section="technical_details">Techniker-Sicht</button>
					<button type="button" class="sst-dual-btn" data-sst-view="all" aria-pressed="true" data-track-action="sst_dual_view_all" data-track-category="server_side_tracking_b2b" data-track-section="technical_details">Beide Ansichten</button>
				</div>

				<div class="sst-dual-stack" data-sst-dual-container data-sst-dual-view="all">
					<article class="sst-dual-card" id="dsgvo-details" data-sst-reveal>
						<div class="sst-dual-card__head">
							<span class="mono sst-dual-card__nr">01 · DSGVO &amp; Consent</span>
							<h3>Server-Side Tracking, Consent Mode und First-Party-Kontrolle</h3>
							<p>Ein eigener Server-Endpunkt ersetzt keine Einwilligung: Über <?php echo $glossary( 'consent-mode', 'Consent Mode' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by nexus_glossary_link(). ?> und Ihr Consent-Tool bleibt technisch steuerbar, welche Signale Ihr Setup überhaupt verlassen.</p>
						</div>
						<div class="sst-dual-card__panes">
							<div class="sst-dual-pane" data-view-role="business">
								<p class="mono stempelfarbe">Geschäftsführer-Sicht</p>
								<ul>
									<li>Kein automatischer DSGVO-Freifahrtschein und kein Banner-Bypass</li>
									<li>Datenfluss-Dokumentation als Grundlage für Ihren Datenschutzbeauftragten</li>
									<li>First-Party-Subdomain reduziert unkontrollierte Drittanbieter-Abflüsse</li>
								</ul>
							</div>
							<div class="sst-dual-pane" data-view-role="tech">
								<p class="mono">Techniker-Sicht</p>
								<ul>
									<li>Auswertung von <code>ad_storage</code> &amp; <code>analytics_storage</code> vor jedem Server-Tag</li>
									<li>IP-Kürzung und Stripping nicht vereinbarter Header im sGTM-Client</li>
									<li>Strikte Trennung zwischen Transport-Endpunkt und Consent-CMP</li>
								</ul>
							</div>
						</div>
					</article>

					<article class="sst-dual-card" id="eigentum" data-sst-reveal>
						<div class="sst-dual-card__head">
							<span class="mono sst-dual-card__nr">02 · Hosting &amp; Eigentum</span>
							<h3>Eigene Konten, EU-Hosting und optionale Betreuung</h3>
							<p>Alle Container, DNS-Einträge und Werbekonten laufen auf Ihren Namen. Es entsteht kein Agentur-Lock-in.</p>
						</div>
						<div class="sst-dual-card__panes">
							<div class="sst-dual-pane" data-view-role="business">
								<p class="mono stempelfarbe">Geschäftsführer-Sicht</p>
								<ul>
									<li>Hosting direkt über Ihr eigenes Konto, ohne laufenden Agentur-Aufschlag</li>
									<li>Zugänge und GTM-Versionen bleiben dauerhaft in Ihrem Unternehmen</li>
									<li>Optionale Tracking Care: <?php echo esc_html( sprintf( '%1$s netto, %2$s (%3$s Min. Korrekturen/Monat)', $standard_care_price, $standard_terms, $standard_minutes ) ); ?></li>
								</ul>
							</div>
							<div class="sst-dual-pane" data-view-role="tech">
								<p class="mono">Techniker-Sicht</p>
								<ul>
									<li>EU-Serverbetrieb über Stape EU oder Google Cloud Run (Frankfurt <code>europe-west3</code>)</li>
									<li>Saubere Workspace-Versionierung für Web-GTM und Server-GTM</li>
									<li>Monatlicher Funktionstest prüft Haupt-Conversions, Subdomain &amp; Consent-Signale</li>
								</ul>
							</div>
						</div>
					</article>

					<article class="sst-dual-card" id="cname-sgtm" data-sst-reveal>
						<div class="sst-dual-card__head">
							<span class="mono sst-dual-card__nr">03 · CNAME &amp; sGTM</span>
							<h3>CNAME, Data Layer und Server-GTM im Zusammenspiel</h3>
							<p>Statt einzelner Browser-Pixel sammelt ein erster Datenstrom über den <?php echo $glossary( 'data-layer', 'Data Layer' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by nexus_glossary_link(). ?> die Ereignisse und verteilt sie kontrolliert am Server.</p>
						</div>
						<div class="sst-dual-card__panes">
							<div class="sst-dual-pane" data-view-role="business">
								<p class="mono stempelfarbe">Geschäftsführer-Sicht</p>
								<ul>
									<li>Weniger Skriptlast im Browser schützt Ladezeit und Formular-Performance</li>
									<li>Saubere Übergabe an Google Ads, GA4 und optional Meta CAPI aus einer Struktur</li>
									<li>Produktiv in <?php echo esc_html( $delivery_window ); ?> nach Zugangsfreigabe</li>
								</ul>
							</div>
							<div class="sst-dual-pane" data-view-role="tech">
								<p class="mono">Techniker-Sicht</p>
								<ul>
									<li>DNS-CNAME auf <code>sst.ihre-domain.de</code> mit eigenem TLS-Zertifikat</li>
									<li>Web-GTM → GA4-Server-Client → Verteilung an GA4, Ads EC &amp; Meta CAPI</li>
									<li>Preview-Abgleich und dokumentierter Paralleltest vor finaler Umschaltung</li>
								</ul>
							</div>
						</div>
					</article>

					<div class="sst-gtm-bridge" data-sst-reveal>
						<p class="mono stempelfarbe">Technische Vertiefung</p>
						<p>Container-Aufbau, Web-GTM-zu-sGTM-Datenfluss und die vollständige Checkliste für den Paralleltest finden Sie im technischen Leitfaden: <a class="satzlink" href="<?php echo esc_url( $gtm_guide_url ); ?>" data-track-action="internal_sst_gtm" data-track-category="internal_link" data-track-section="technical_details">Server-Side Tracking mit GTM im Detail →</a></p>
					</div>

					<div class="sst-provider-block" id="anbieterwahl" data-sst-reveal>
						<h2 class="kopf leise" id="anbieterwahl-titel">Anbieterwahl: Server-Side-Tracking-Agentur oder spezialisierter Freelancer?</h2>
						<article class="sst-dual-card">
							<div class="sst-dual-card__panes">
								<div class="sst-dual-pane" data-view-role="business">
									<p class="mono stempelfarbe">Geschäftsführer-Sicht</p>
									<ul>
										<li>Sie sprechen direkt mit der Person, die Messplan, DNS, sGTM und Abnahme umsetzt</li>
										<li>Fester Preis vor Projektstart statt unklarer Tagessätze über mehrere Projektmanager</li>
										<li>Ehrliche Abgrenzung: komplexe Multi-Market-Enterprise-Pipelines grenze ich vorab ab</li>
									</ul>
								</div>
								<div class="sst-dual-pane" data-view-role="tech">
									<p class="mono">Techniker-Sicht</p>
									<ul>
										<li>WordPress-Formular, Data Layer, Consent-Tool und Server-GTM kommen aus einer Hand</li>
										<li>Keine Reibungsverluste zwischen Web-Entwicklung, DNS-Setup und Ads-Team</li>
										<li>Übergabe mit sauberer Dokumentation für Ihr internes Entwickler-Team</li>
									</ul>
								</div>
							</div>
						</article>
					</div>
				</div>

				<div class="sst-process-strip" data-sst-reveal>
					<p class="mono stempelfarbe">Ablauf in <?php echo esc_html( $delivery_window ); ?></p>
					<ol>
						<li><span>01</span><strong>Bestandsaufnahme</strong><small>Ziele, Banner, Lücken</small></li>
						<li><span>02</span><strong>Messplan</strong><small>Scope &amp; Events fixiert</small></li>
						<li><span>03</span><strong>CNAME &amp; sGTM</strong><small>In Ihren Konten</small></li>
						<li><span>04</span><strong>Paralleltest</strong><small>Browser vs. Server</small></li>
						<li><span>05</span><strong>Übergabe</strong><small>Protokoll &amp; Doku</small></li>
					</ol>
				</div>
			</div>
		</div>
	</section>

	<section id="faq" data-track-section="faq">
		<div class="blatt reihe"><div class="spalte-links"><div class="kapitel" aria-hidden="true"><span class="nr">05</span><span class="titel">Fragen</span><span class="strich"></span></div></div><div class="haupt"><h2 class="kopf leise">Server-Side Tracking: Technik, Kosten und Grenzen.</h2><div class="fragen" data-faq-group>
			<?php foreach ( $faq as $item ) : ?>
				<details name="sst-faq"><summary><?php echo esc_html( $item['question'] ); ?></summary><div class="huelle"><div><p class="antwort"><?php echo esc_html( $item['answer'] ); ?></p></div></div></details>
			<?php endforeach; ?>
		</div></div></div>
	</section>

	<?php // ── 06 Formular ── dunkel auf .tafel ────────────────────────── ?>
	<section class="abschluss sst-product-form" id="anfrage" aria-labelledby="hu-sst-form-title" data-track-section="sst_form">
		<div class="blatt">
			<div class="tafel sst-form-shell">
				<div class="sst-form-aside">
					<p class="mono stempelfarbe">06 · Nächster Schritt</p>
					<h2 class="kopf" id="hu-sst-form-title">Welche Messstrecke soll bei Ihnen funktionieren?</h2>
					<p class="vorspann">
						Beschreiben Sie kurz, welche Zahlen nicht zusammenpassen oder was künftig sauber gemessen werden soll. Sie erhalten eine ehrliche Einordnung, die passende Stufe und die offenen Voraussetzungen. Die Anfrage ist unverbindlich.
					</p>
					<div class="protokoll">
						<div class="z"><span>Rückmeldung</span><b><?php echo esc_html( hu_response_promise( 'compact' ) ); ?></b></div>
						<div class="z"><span>Zugänge</span><b>Für Ersteinordnung nicht nötig</b></div>
						<div class="z"><span>Status</span><b>Anfrage ist noch kein Auftrag</b></div>
					</div>
				</div>

				<div class="sst-form-card">
					<div class="contact-error-summary is-hidden" role="alert" aria-live="assertive" tabindex="-1" data-contact-error-summary>
						<p class="contact-error-summary__title">Bitte prüfen Sie folgende Felder:</p>
						<ul class="contact-error-summary__list" data-contact-error-list></ul>
					</div>

					<form
						class="contact-form hu-sst__form"
						data-contact-form
						data-contact-dom-error-order
						action="<?php echo esc_url( $rest_endpoint ); ?>"
						method="post"
						novalidate
					>
						<div class="contact-form__honeypot" aria-hidden="true">
							<label for="contact-company-website">Website</label>
							<input id="contact-company-website" type="text" name="company_website" tabindex="-1" autocomplete="off">
						</div>
						<input type="hidden" name="ads_source" id="ads_source" value="">
						<input type="hidden" name="ads_keyword" id="ads_keyword" value="">
						<input type="hidden" name="utm_medium" id="utm_medium" value="">
						<input type="hidden" name="utm_campaign" id="utm_campaign" value="">
						<input type="hidden" name="gclid" id="gclid" value="">
						<input type="hidden" name="matchtype" id="matchtype" value="">

						<?php
						// Anfragetyp und Thema sind auf dieser Seite fest vorbelegt. Das
						// gemeinsame Formular-JS prüft ein gesetztes Radio und eine
						// Focus-Option, deren data-types den Anfragetyp enthält.
						?>
						<div class="hu-sst__form-fixed" hidden>
							<input type="hidden" name="form_origin" value="sst">
							<input
								id="contact-type-project"
								type="radio"
								name="request_type"
								value="project"
								checked
								required
								data-contact-type-input
							>
							<label for="contact-type-project">Projektprüfung</label>
							<label for="contact-focus">Thema</label>
							<select id="contact-focus" name="focus" required data-contact-focus-select aria-describedby="contact-focus-error">
								<option value="tracking" data-types="<?php echo esc_attr( $tracking_focus_types ); ?>" selected>Tracking &amp; Analytics</option>
							</select>
							<p class="contact-field__error is-hidden" id="contact-focus-error" aria-live="polite"></p>
						</div>

						<div class="contact-form__row">
							<div class="contact-field" data-contact-field="name">
								<label for="contact-name">Name</label>
								<input id="contact-name" name="name" type="text" autocomplete="name" required aria-describedby="contact-name-error">
								<p class="contact-field__error is-hidden" id="contact-name-error" aria-live="polite"></p>
							</div>

							<div class="contact-field" data-contact-field="email">
								<label for="contact-email">Geschäftliche E-Mail</label>
								<input id="contact-email" name="email" type="email" autocomplete="email" required aria-describedby="contact-email-error">
								<p class="contact-field__error is-hidden" id="contact-email-error" aria-live="polite"></p>
							</div>
						</div>

						<div class="contact-field" data-contact-field="website_url">
							<label for="contact-website">Website <span class="hu-sst__optional">optional</span></label>
							<p id="contact-website-help" class="contact-field__help">Hilft bei der ersten technischen Einordnung; Zugänge sind dafür nicht nötig.</p>
							<input id="contact-website" name="website_url" type="url" autocomplete="url" inputmode="url" placeholder="https://example.de" aria-describedby="contact-website-help contact-website-error">
							<p class="contact-field__error is-hidden" id="contact-website-error" aria-live="polite"></p>
						</div>

						<div class="contact-field" data-contact-field="message">
							<label for="contact-message">Konkretes Problem oder Ziel</label>
							<p id="contact-message-help" class="contact-field__help">Welche Zahlen widersprechen sich oder was soll künftig verlässlich als Conversion ankommen? Typische Ausgangslagen per Klick ergänzen:</p>
							<div class="sst-chips" role="group" aria-label="Typische Ausgangslagen einfügen" data-sst-chips hidden>
								<?php foreach ( $form_quick_chips as $chip ) : ?>
									<button
										type="button"
										class="sst-chip"
										aria-pressed="false"
										data-sst-chip="<?php echo esc_attr( $chip['key'] ); ?>"
										data-sst-chip-text="<?php echo esc_attr( $chip['text'] ); ?>"
										data-track-action="<?php echo esc_attr( $chip['action'] ); ?>"
										data-track-category="server_side_tracking_b2b"
										data-track-section="sst_form"
									><?php echo esc_html( $chip['label'] ); ?></button>
								<?php endforeach; ?>
							</div>
							<textarea
								id="contact-message"
								name="message"
								rows="5"
								required
								minlength="24"
								aria-describedby="contact-message-help contact-message-error"
								data-contact-message
								data-contact-message-placeholder="z. B. GA4 meldet weniger Anfragen als Google Ads; Meta zählt doppelt."
							></textarea>
							<p class="contact-field__error is-hidden" id="contact-message-error" aria-live="polite"></p>
						</div>

						<?php if ( ! empty( $referral_options ) ) : ?>
							<div class="contact-field">
								<label for="contact-referral">Wie sind Sie auf mich aufmerksam geworden? <span class="hu-sst__optional">optional</span></label>
								<select id="contact-referral" name="referral_source">
									<option value="" selected>Bitte auswählen</option>
									<?php foreach ( $referral_options as $referral_key => $referral_label ) : ?>
										<option value="<?php echo esc_attr( $referral_key ); ?>"><?php echo esc_html( $referral_label ); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
						<?php endif; ?>

						<details class="hu-sst__form-details">
							<summary>Technische Angaben <span>optional</span></summary>
							<div class="hu-sst__form-details-body">
								<div class="contact-field">
									<label for="contact-company">Unternehmen <span class="hu-sst__optional">optional</span></label>
									<input id="contact-company" name="company" type="text" autocomplete="organization" maxlength="120">
								</div>

								<fieldset class="hu-sst__fieldset">
									<legend>Verwendete Werbeplattformen <span class="hu-sst__optional">optional</span></legend>
									<div class="hu-sst__checks">
										<?php foreach ( $ad_platform_options as $platform_key => $platform_label ) : ?>
											<label class="hu-sst__check" for="<?php echo esc_attr( 'contact-ad-platform-' . $platform_key ); ?>">
												<input
													id="<?php echo esc_attr( 'contact-ad-platform-' . $platform_key ); ?>"
													type="checkbox"
													name="<?php echo esc_attr( 'ad_platform_' . $platform_key ); ?>"
													value="1"
												>
												<span><?php echo esc_html( $platform_label ); ?></span>
											</label>
										<?php endforeach; ?>
									</div>
								</fieldset>

								<div class="contact-field" data-contact-field="ad_budget">
									<label for="contact-ad_budget">Ungefähres monatliches Werbebudget <span class="hu-sst__optional">optional</span></label>
									<select id="contact-ad_budget" name="ad_budget" aria-describedby="contact-ad_budget-error">
										<option value="" selected>Bitte auswählen</option>
										<?php foreach ( $ad_budget_options as $budget_key => $budget_label ) : ?>
											<option value="<?php echo esc_attr( $budget_key ); ?>"><?php echo esc_html( $budget_label ); ?></option>
										<?php endforeach; ?>
									</select>
									<p class="contact-field__error is-hidden" id="contact-ad_budget-error" aria-live="polite"></p>
								</div>

								<div class="contact-field">
									<label for="contact-tracking-setup">Aktuelles Tracking-Setup <span class="hu-sst__optional">optional</span></label>
									<p id="contact-tracking-setup-help" class="contact-field__help">Was heute läuft: GA4, Google Ads, Meta Pixel, Plugins, bereits vorhandener Server-Container.</p>
									<textarea id="contact-tracking-setup" name="tracking_setup" rows="3" maxlength="2000" aria-describedby="contact-tracking-setup-help"></textarea>
								</div>

								<div class="contact-field">
									<label for="contact-consent-tool">Verwendetes Consent-Tool <span class="hu-sst__optional">optional</span></label>
									<input id="contact-consent-tool" name="consent_tool" type="text" maxlength="120" placeholder="z. B. Cookiebot, Usercentrics, Complianz">
								</div>
							</div>
						</details>

						<label class="contact-consent" data-contact-field="consent">
							<input type="checkbox" name="consent" value="1" required aria-describedby="contact-consent-error">
							<span>
								Ich stimme zu, dass meine Angaben zur Bearbeitung meiner Anfrage verarbeitet werden.
								Mehr dazu in der <a href="<?php echo esc_url( $privacy_url ); ?>">Datenschutzerklärung</a>.
							</span>
							<p class="contact-field__error is-hidden" id="contact-consent-error" aria-live="polite"></p>
						</label>

						<p class="hu-sst__form-hint">
							Bitte keine Passwörter, API-Keys oder Zugangsdaten in dieses Formular eintragen. Zugänge werden erst nach Beauftragung und auf sicherem Weg ausgetauscht.
						</p>

						<div class="contact-form__actions">
							<button class="contact-submit" type="submit" data-contact-submit data-contact-submit-label="<?php echo esc_attr( $setup_cta_label ); ?>" data-track-action="contact_submit" data-track-category="server_side_tracking_b2b" data-track-section="sst_form">
								<?php echo esc_html( $setup_cta_label ); ?>
							</button>
						</div>

						<div class="contact-form__feedback" data-contact-feedback aria-live="polite" role="status"></div>
					</form>
				</div>
			</div>
		</div>
	</section>

	<script type="application/ld+json"><?php echo wp_json_encode( $service_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
	<script type="application/ld+json"><?php echo wp_json_encode( $faq_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
</div>

<?php
get_template_part(
	'template-parts/seo-subpage-sticky-cta',
	null,
	[
		'cta_url'           => $form_anchor,
		'track_category'    => 'server_side_tracking_b2b',
		'region_label'      => 'Schnellzugang zur Anfrage',
		'lead'              => 'Tracking anfragen',
		'sub'               => 'Fit und Scope vor Angebot',
		'label'             => $setup_cta_label,
		'track_action'      => 'cta_sticky_form_tracking',
		'hide_when_visible' => '#anfrage',
	]
);

get_footer();
