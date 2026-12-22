<?php
/**
 * Template Name: Solar Leads kaufen – Alternative (Intercept)
 * Description: Ratgeber für Suchintent "Solar Leads kaufen", "Photovoltaik Leads
 *              kaufen", "Wärmepumpen Leads kaufen" und Lead-Kosten.
 *              Argumentation: Portal-Leads vs. eigenes Anfragesystem (CPL-Senkung).
 *              Seit 2026-12-22 bündelt die Seite die frühere Kostenroute (#kosten),
 *              die Wärmepumpen-Seite (#waermepumpe) und die Einordnungen zu
 *              Wattfox, DAA und Leadfluss (#anbieter).
 *              Primärer Pfad: Marktcheck auf /solar-waermepumpen-leadgenerierung/#marktcheck.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ── URLs ───────────────────────────────────────────────────────
$page_url        = home_url( '/solar-leads-kaufen-alternative/' );
$solar_money_url = function_exists( 'nexus_get_energy_systems_url' )
	? nexus_get_energy_systems_url()
	: home_url( '/solar-waermepumpen-leadgenerierung/' );
$marktcheck_url  = trailingslashit( $solar_money_url ) . '#marktcheck';
$e3_url          = home_url( '/case-study-solar-leadgenerierung/' );
$marketcheck_price = hu_marketcheck_price();
$foundation_price = hu_foundation_price_display();
$extra_product_price = hu_foundation_extra_product_price_display();
$hosting_price = hu_foundation_hosting_display();
$checkfox_url    = home_url( '/checkfox-solar-waermepumpe-einordnung/' );
$aroundhome_url  = home_url( '/aroundhome-solar-einordnung/' );

$linked_assets = [
	[ 't' => 'Checkfox einordnen', 's' => 'Portal-Mechanik, Vertragsprüfung und Kosten pro Auftrag mit eigenen Werten.', 'url' => $checkfox_url ],
	[ 't' => 'Aroundhome einordnen', 's' => 'Kosten, Vertragsfragen und Portal-Fit für Handwerksbetriebe.', 'url' => $aroundhome_url ],
	[ 't' => 'Gewerbe-PV und PV-Termine', 's' => 'Projektwert, Technik und Entscheidungsrollen vor der Terminvergabe.', 'url' => trailingslashit( $solar_money_url ) . '#gewerbe' ],
];

// ── Kosten (seit 2026-12-22 aus /solar-leads-kosten-studie/) ─────
$cost_factors = [
	[ 't' => 'Was wird abgerechnet?', 's' => 'Kontakt, qualifizierte Anfrage oder vereinbarter Termin: Preis und Leistung sind erst vergleichbar, wenn das abrechenbare Ereignis feststeht.' ],
	[ 't' => 'Welche Arbeit bleibt im Vertrieb?', 's' => 'Rückrufversuche, fehlende Projektangaben, Angebote und Nachfassen gehören in dieselbe Kostenrechnung wie der Einkauf.' ],
	[ 't' => 'Welche Aufträge sind daraus entstanden?', 's' => 'Ordnen Sie abgeschlossene Projekte der ursprünglichen Anfragequelle zu. Offene Angebote sind noch keine gewonnenen Aufträge.' ],
	[ 't' => 'Welcher Zeitraum ist vergleichbar?', 's' => 'Verwenden Sie eine ausreichend nachverfolgte Anfragegruppe. Neue Kontakte und Abschlüsse aus älteren Anfragen dürfen nicht in einer Quote vermischt werden.' ],
];

// ── Wärmepumpe (seit 2026-12-22 aus /waermepumpen-leads/) ──────
// Kein veröffentlichter Wärmepumpen-Ergebnisfall: Der PV-Referenzfall belegt
// nur die Architektur, keine Wärmepumpen-Kennzahl.
$wp_prequal_criteria = [
	[ 'k' => 'Bestandsheizung & Energieträger', 'l' => 'Öl, Gas, Nachtspeicher oder bereits Hybrid? Der Ausgangspunkt bestimmt Aufwand, technische Vorprüfung und Projektumfang.' ],
	[ 'k' => 'Gebäude & Sanierungsstand', 'l' => 'Baujahr, Dämmung, Heizkörper oder Flächenheizung: Ohne diese Angaben ist keine seriöse Ersteinschätzung möglich.' ],
	[ 'k' => 'Fördersituation', 'l' => 'Ob und wie ein Endkunde von Förderung profitiert, beeinflusst Budget und Zeitpunkt. Eine eigene Strecke kann das vor dem Vertrieb erfassen.' ],
	[ 'k' => 'Zeithorizont & Budget', 'l' => 'Defekte Heizung mit Handlungsdruck oder frühe Orientierung? Die Dringlichkeit gehört in die Qualifizierung, bevor Vertriebszeit gebunden wird.' ],
];

// ── Anbieter (seit 2026-12-22 aus den Einzel-Einordnungen) ─────
// Nur Aussagen, die in den bisherigen Einordnungen auf öffentlich
// zugänglichen Informationen beruhten. Keine Preise, keine Bewertung.
$provider_profiles = [
	[
		'name'  => 'Wattfox',
		'model' => 'Lead-Anbieter im Photovoltaik-Segment',
		'text'  => 'Prüfen Sie drei Punkte: wie Anfragen verteilt werden, welche Konditionen und Reklamationsregeln im Vertrag stehen und wie schnell Ihr Vertrieb nach dem Eingang reagieren muss.',
	],
	[
		'name'  => 'DAA',
		'model' => 'Spezialisiertes Portal für Erneuerbare Energien',
		'text'  => 'Die thematische Nähe kann technisch tiefer vorqualifizierte Anfragen bringen, etwa zu Dachfläche oder Heizart. Wird derselbe Datensatz an mehrere Betriebe verteilt, entsteht trotzdem wieder Reaktions- und Preiswettbewerb.',
	],
	[
		'name'  => 'Leadfluss',
		'model' => 'Regionale Werbevideos im Namen des Betriebs',
		'text'  => 'Die Anfrage entsteht stärker unter Ihrer Marke und landet nicht parallel bei Wettbewerbern. Klären Sie vorab, wem Werbekonto, Landingpage, Tracking und Kundendaten gehören und was bei Kündigung übergeben wird.',
	],
];

// ── E3-Proof-Canon ─────────────────────────────────────────────
$e3_canon            = hu_e3_canon();
$e3_metrics          = isset( $e3_canon['metrics'] ) && is_array( $e3_canon['metrics'] ) ? $e3_canon['metrics'] : [];
$e3_case_label       = isset( $e3_canon['case_label'] ) ? (string) $e3_canon['case_label'] : 'mittelständischer PV-Installationsbetrieb';
$e3_lead_count = hu_e3_metric( 'lead_count' );
$e3_sales_conversion = hu_e3_metric( 'sales_conversion' );
$e3_cpl_reduction = hu_e3_metric( 'cpl_reduction' );
$e3_cpl_before = hu_e3_metric( 'cpl_before' );
$e3_cpl_after = hu_e3_metric( 'cpl_after' );
$e3_timeframe = hu_e3_metric( 'timeframe' );

// ── Inhalt: Portal vs. eigenes System (Problem → Lösung) ──────
$portal_facts = [
	[
		'k' => 'Einkauf',
		'l' => 'Jeder zusätzliche Kontakt erzeugt erneut variable Kosten.',
	],
	[
		'k' => 'Kontaktlage',
		'l' => 'Exklusivität, Alter und Herkunft müssen vor dem Kauf geklärt sein.',
	],
	[
		'k' => 'Vertrieb',
		'l' => 'Nachqualifizierung und schnelle Reaktion bleiben beim Betrieb.',
	],
	[
		'k' => 'Externer Kanal',
		'l' => 'Die Quelle neuer Anfragen bleibt beim Anbieter. Bereits gewonnene Kundenbeziehungen können in Ihrem CRM bleiben.',
	],
];

$own_facts = [
	[
		'k' => $e3_cpl_after,
		'l' => 'Cost per Lead im eigenen Anfragesystem (Case-Study-Referenz)',
	],
	[
		'k' => 'Eigener Kontakt',
		'l' => 'Die Anfrage läuft direkt und ohne Portal-Parallelversand in den Vertrieb.',
	],
	[
		'k' => $e3_sales_conversion,
		'l' => 'Abschlussquote der vorqualifizierten CRM-Leads des dokumentierten Falls — kein allgemeines Versprechen.',
	],
	[
		'k' => 'Eigenes Asset',
		'l' => 'Seite, Tracking, Prozess und Datenbasis bleiben beim Betrieb.',
	],
];



$market_models = [
	[
		't' => 'Geteilte Datensätze',
		's' => 'Ein Kontakt kann mehreren Betrieben angeboten werden. Der Einstiegspreis ist nur zusammen mit Empfängerzahl, Alter und Rückerstattungsregeln aussagekräftig.',
	],
	[
		't' => 'Exklusive Datensätze',
		's' => 'Der Kontakt wird einem Betrieb zugesagt. Entscheidend bleibt, wie Exklusivität definiert, geprüft und bei Fehlkontakten behandelt wird.',
	],
	[
		't' => 'Regional erzeugte Leads',
		's' => 'Kampagnen werden für ein Zielgebiet ausgespielt. Vor dem Auftrag sollte klar sein, wem Werbekonto, Landingpage und Rohdaten gehören.',
	],
	[
		't' => 'Eigene Anfrage-Infrastruktur',
		's' => 'Suchseite, Vorqualifizierung, Messung und Übergabe laufen unter eigener Kontrolle. Der Aufbau dauert länger, schafft dafür ein übergebbares Asset.',
	],
];

$buyer_check_criteria = [
	[
		'k' => 'Intent-Stärke',
		'l' => 'Löst die Anfrage nur Informationsbedarf aus — oder ist bereits ein konkretes Projekt erkennbar?',
	],
	[
		'k' => 'Exklusivität',
		'l' => 'Wie viele Betriebe erhalten denselben Kontakt und wie wird diese Zusage kontrolliert?',
	],
	[
		'k' => 'Vorqualifizierung',
		'l' => 'Sind Region, Vorhaben, Gebäudesituation und zeitlicher Horizont vor dem Rückruf bekannt?',
	],
	[
		'k' => 'Übergabe & Daten',
		'l' => 'Wann kommt der Kontakt an, welche Einwilligung liegt vor und kann der Vertriebsstatus zurückgespielt werden?',
	],
];

$own_system_layers = [
	[
		't' => 'Kaufnahe Seite mit Vorqualifizierung',
		's' => 'Suchintention, Zielgebiet und Projektmerkmale werden vor dem ersten Vertriebskontakt zusammengeführt.',
	],
	[
		't' => 'Messbare Anfrage-Strecke',
		's' => 'Formular, Consent-Signale und Kampagnenquellen werden technisch nachvollziehbar verbunden.',
	],
	[
		't' => 'Vertriebsübergabe und Priorisierung',
		's' => 'Anfragen kommen mit den entscheidenden Kontextdaten an und können nach Fit und Dringlichkeit bearbeitet werden.',
	],
	[
		't' => 'Lernen auf eigener Datenbasis',
		's' => 'SEO und bezahlte Kanäle werden anhand der Anfragequalität gesteuert — nicht nur anhand eines Formularabschlusses.',
	],
];

$objections = [
	[
		'question' => 'Was kosten Photovoltaik-Leads im Einkauf?',
		'answer'   => 'Der Preis hängt unter anderem von Exklusivität, Region, Produkt, Vorqualifizierung und Rückerstattungsregeln ab. Ein einzelner CPL ist deshalb keine belastbare Einkaufsentscheidung. Der Kostenrechner auf dieser Seite verbindet Anfrage- und Vertriebskosten mit Ihren Zahlen; die Grenzen des dokumentierten Referenzfalls stehen im Abschnitt zum Nachweis.',
	],
	[
		'question' => 'Wo kann man PV-Leads kaufen – und worauf ist zu achten?',
		'answer'   => 'Der Markt lässt sich in geteilte Datensätze, exklusive Datensätze, regional erzeugte Kampagnen-Leads und eigene Anfrage-Infrastruktur einordnen. Unabhängig vom Anbieter entscheiden Intent-Stärke, Exklusivität, Vorqualifizierung sowie Übergabe- und Datenregeln über die Wirtschaftlichkeit.',
	],
	[
		'question' => 'Aber Portal-Leads liefern doch sofort Anfragen.',
		'answer'   => 'Zukauf kann eine kurzfristige Kapazitätslücke überbrücken. Ein eigener Anfragekanal hat einen anderen Zweck: Er soll Nachfrage, Qualifizierung und Lerndaten schrittweise in das Eigentum des Betriebs holen. Welcher Weg gerade sinnvoll ist, hängt von Zielgebiet, Vertrieb und Zeithorizont ab.',
	],
	[
		'question' => 'Was kostet der Aufbau eines eigenen Anfragesystems?',
		'answer'   => sprintf( 'Der Aufbau beginnt bei %s netto für eine Produktstrecke; jede weitere kostet %s zusätzlich. Rund %s Hosting pro Monat und Werbebudget kommen hinzu. Der Marktcheck vorab ist %s. Umfang und Start werden vor dem Auftrag vereinbart.', $foundation_price, $extra_product_price, $hosting_price, $marketcheck_price ),
	],
	[
		'question' => 'Wie lange dauert es, bis sich das rechnet?',
		'answer'   => sprintf( 'Eine allgemeine Amortisationsdauer wäre unseriös. Im dokumentierten Fall wurden über %1$s %2$s Anfragen insgesamt erfasst; die Abschlussquote der vorqualifizierten CRM-Leads lag bei %3$s und die Kosten pro Anfrage gingen von %4$s auf %5$s zurück. Ob diese Mechanik übertragbar ist, prüft der Marktcheck anhand Ihrer Ausgangslage.', $e3_timeframe, $e3_lead_count, $e3_sales_conversion, $e3_cpl_before, $e3_cpl_after ),
	],
	[
		'question' => 'Verkaufen Sie selbst Leads?',
		'answer'   => 'Nein. Es werden keine Datensätze weiterverkauft. Aufgebaut wird die Infrastruktur, die in Ihrem Eigentum bleibt: Code, Tracking, CRM-Anbindung und Datenhoheit. Was Sie damit anfangen, bleibt Ihre Entscheidung.',
	],
	[
		'question' => 'Funktioniert das auch für Wärmepumpen und Speicher?',
		'answer'   => 'Die Grundarchitektur kann für Photovoltaik, Wärmepumpe und Speicher eingesetzt werden. Suchintention, Fragen und Fit-Kriterien müssen jedoch pro Produkt angepasst werden. Für Wärmepumpen zählen vor allem Bestandsheizung, Gebäude, Fördersituation und Zeithorizont. Der dokumentierte PV-Fall belegt die Architektur, aber kein Wärmepumpen-Ergebnis.',
	],
	[
		'question' => 'Wie berechnet man die Kosten pro Auftrag?',
		'answer'   => 'Die reinen Anfragekosten pro Auftrag ergeben sich aus CPL geteilt durch Abschlussquote. Anfragekosten und Quote müssen sich auf dieselbe Anfragegruppe beziehen. Für eine vollständigere Rechnung addieren Sie Vertriebszeit, Betreuung und gegebenenfalls den anteiligen Aufbau, bevor Sie durch die gewonnenen Aufträge teilen.',
	],
	[
		'question' => 'Sind exklusive Leads automatisch wirtschaftlicher?',
		'answer'   => 'Exklusivität verringert die direkte Parallelverteilung, belegt aber weder Projektpassung noch Erreichbarkeit oder einen Abschluss. Ein höherer Preis kann sich tragen, wenn Ihre tatsächlich gemessene Abschlussquote und Ihr Vertriebseinsatz dazu passen.',
	],
	[
		'question' => 'Was kosten Wärmepumpen-Leads im Einkauf?',
		'answer'   => 'Je nach Anbieter, Region, Exklusivität und Qualifizierung unterscheiden sich die Preise deutlich. Entscheidend ist der Preis pro gewonnenem Auftrag: Einkauf, Vertriebszeit und tatsächlich gewonnene Aufträge müssen für dieselbe Anfragegruppe zusammen betrachtet werden.',
	],
	[
		'question' => 'Wir nutzen schon DAA, Aroundhome oder Checkfox. Was ist anders?',
		'answer'   => 'Der Unterschied liegt nicht im Namen des Anbieters, sondern im Eigentum am Anfrageweg. Prüfen Sie, wem Landingpage, Tracking, Kampagnendaten und Vertriebsfeedback gehören. Ein eigenes System soll diese Ebenen unter Ihrer Kontrolle verbinden; bestehender Zukauf kann während des Übergangs weiterlaufen.',
	],
];

// ── Schema.org: Service + FAQPage + BreadcrumbList ────────────
$author_person   = function_exists( 'hu_get_canonical_author_person' ) ? hu_get_canonical_author_person() : [ '@type' => 'Person', 'name' => 'Haşim Üner', 'url' => home_url( '/' ) ];
$breadcrumb_schema = function_exists( 'hu_get_solar_subpage_breadcrumb_schema' )
	? hu_get_solar_subpage_breadcrumb_schema( $page_url, 'Solar Leads kaufen – Alternative' )
	: [];

$service_schema = [
	'@context'    => 'https://schema.org',
	'@type'       => 'Service',
	'@id'         => trailingslashit( $page_url ) . '#service',
	'name'        => 'Eigenes Anfragesystem statt Portal-Leads für Solar, Wärmepumpe und Speicher',
	'serviceType' => 'Alternative zu Lead-Portalen: Aufbau eigener Anfrage-Infrastruktur',
	'url'         => $page_url,
	'description' => sprintf( 'Aufbau eines eigenen Anfragesystems für Solar-, Wärmepumpen- und Speicher-Anbieter im DACH-Raum. Referenz %1$s: %2$s niedrigere Cost per Lead in %3$s.', $e3_case_label, $e3_cpl_reduction, $e3_timeframe ),
	'provider'    => [ '@id' => home_url( '/#organization' ) ],
	'author'      => $author_person,
	'areaServed'  => [
		[ '@type' => 'Country', 'name' => 'Deutschland' ],
		[ '@type' => 'Country', 'name' => 'Österreich' ],
		[ '@type' => 'Country', 'name' => 'Schweiz' ],
	],
];

$faq_schema = [
	'@context'   => 'https://schema.org',
	'@type'      => 'FAQPage',
	'@id'        => trailingslashit( $page_url ) . '#faq',
	'url'        => trailingslashit( $page_url ) . '#faq',
	'mainEntity' => [],
];

foreach ( $objections as $faq_item ) {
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

<div id="primary" class="hu-intercept hu-buy" data-track-page="solar-leads-kaufen-alternative">

	<section class="hu-buy__band hu-buy__band--dark hu-buy__band--hero" id="hero" data-nx-theme="dark" data-track-section="hero" aria-labelledby="hu-buy-hero-title">
		<div class="hu-buy__container">
			<div class="hu-buy__hero-grid">
				<div class="hu-buy__hero-copy">
					<p class="hu-buy__eyebrow">Für Solar-, Wärmepumpen- und Speicher-Anbieter im DACH-Markt</p>
					<h1 class="hu-buy__h1" id="hu-buy-hero-title">
						<span class="hu-buy__h1-line">Solar Leads kaufen —</span>
						<span class="hu-buy__h1-line">oder eigene Anfragen</span>
						<span class="hu-buy__h1-line">gewinnen?</span>
					</h1>
					<p class="hu-buy__lead">
						Der Zukauf kann kurzfristig die Pipeline füllen. Er löst aber nicht automatisch Exklusivität, Vorqualifizierung, Messbarkeit oder Datenbesitz. Diese Seite zeigt, welche Modelle Sie vergleichen sollten — und wann ein eigener Anfrageweg wirtschaftlich sinnvoller sein kann.
					</p>
					<?php get_template_part( 'template-parts/seo-subpage-byline', null, [ 'template_path' => __FILE__ ] ); ?>
					<div class="hu-buy__actions">
						<a class="hu-buy__button hu-buy__button--primary"
						   href="<?php echo esc_url( $marktcheck_url ); ?>"
						   data-track-action="cta_marktcheck"
						   data-track-category="intercept_solar_leads"
						   data-track-section="hero">
							Marktcheck anfragen
							<span aria-hidden="true">→</span>
						</a>
						<a class="hu-buy__button hu-buy__button--secondary"
						   href="#kosten"
						   data-track-action="cta_cost_study"
						   data-track-category="internal_link_hierarchy"
						   data-track-section="hero">
							Kosten mit eigenen Zahlen prüfen
						</a>
					</div>
					<p class="hu-buy__microcopy"><?php echo esc_html( ucfirst( $marketcheck_price ) ); ?> · Befund per E-Mail · Absenden ist noch keine Buchung</p>
				</div>

				<aside class="hu-buy__proof" aria-labelledby="hu-buy-proof-title">
					<p class="hu-buy__proof-kicker">Dokumentierter Wechsel</p>
					<h2 class="hu-buy__proof-title" id="hu-buy-proof-title">Von gekauften Kontakten zu einem eigenen Anfrageweg</h2>
					<dl class="hu-buy__proof-grid">
						<div>
							<dt>Kosten pro Anfrage</dt>
							<dd><?php echo esc_html( $e3_cpl_before ); ?> <span>→</span> <?php echo esc_html( $e3_cpl_after ); ?></dd>
						</div>
						<div>
							<dt>Abschlussquote der CRM-Leads</dt>
							<dd><?php echo esc_html( $e3_sales_conversion ); ?></dd>
						</div>
						<div>
							<dt>Anfragen insgesamt</dt>
							<dd><?php echo esc_html( $e3_lead_count ); ?></dd>
						</div>
						<div>
							<dt>Beobachteter Zeitraum</dt>
							<dd><?php echo esc_html( $e3_timeframe ); ?></dd>
						</div>
					</dl>
					<p class="hu-buy__proof-note">Ein anonymisierter <?php echo esc_html( $e3_case_label ); ?>. Der erreichte CPL ist kein Durchschnitt über den gesamten Zeitraum; die Quote betrifft vorqualifizierte CRM-Leads. Kein allgemeines Ergebnisversprechen.</p>
					<a class="hu-buy__text-link"
					   href="<?php echo esc_url( $e3_url ); ?>"
					   data-track-action="cta_case_study"
					   data-track-category="proof"
					   data-track-section="hero">Methodik und Grenzen des Falls ansehen <span aria-hidden="true"><?php echo hu_arrow_up_right_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static inline SVG ?></span></a>
				</aside>
			</div>

			<nav class="hu-buy__jump" aria-label="Entscheidungspfade auf dieser Seite">
				<a href="#kosten"><span>01</span> Kosten pro Auftrag</a>
				<a href="#waermepumpe"><span>02</span> Wärmepumpe</a>
				<a href="#anbieter"><span>03</span> Anbieter einordnen</a>
				<a href="#qualitaet"><span>04</span> Leadqualität prüfen</a>
			</nav>
		</div>
	</section>

	<section class="hu-buy__band hu-buy__band--light hu-buy__band--cream" id="vergleich" data-nx-theme="light" data-track-section="vergleich" aria-labelledby="hu-buy-compare-title">
		<div class="hu-buy__container">
			<header class="hu-buy__section-head">
				<p class="hu-buy__eyebrow">Die erste Entscheidung</p>
				<h2 class="hu-buy__h2" id="hu-buy-compare-title">Vergleichen Sie den Anfrageweg und die Arbeit bis zum Auftrag.</h2>
				<p class="hu-buy__section-lead">Prüfen Sie bei jedem Modell: Was wird geliefert, welche Angaben liegen vor und welche Arbeit bleibt bei Ihrem Team? Ein eigener Kanal braucht Aufbau und laufende Nachfragegewinnung. Ein Portal ergänzt Kontakte zu den vereinbarten Konditionen.</p>
			</header>
			<div class="hu-buy__compare-grid">
				<article class="hu-buy__compare-card hu-buy__compare-card--rent">
					<p class="hu-buy__compare-label">Variable Beschaffung</p>
					<h3>Portal-Leads kaufen</h3>
					<ul class="hu-buy__fact-list" role="list">
						<?php foreach ( $portal_facts as $fact ) : ?>
							<li><strong><?php echo esc_html( $fact['k'] ); ?></strong><span><?php echo esc_html( $fact['l'] ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				</article>
				<article class="hu-buy__compare-card hu-buy__compare-card--own">
					<p class="hu-buy__compare-label">Eigene Infrastruktur</p>
					<h3>Eigenes Anfragesystem</h3>
					<ul class="hu-buy__fact-list" role="list">
						<?php foreach ( $own_facts as $fact ) : ?>
							<li><strong><?php echo esc_html( $fact['k'] ); ?></strong><span><?php echo esc_html( $fact['l'] ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				</article>
			</div>
			<div class="hu-buy__model-grid solar-model-choice">
				<article class="hu-buy__model-card"><h3>Zukauf ergänzen</h3><p>Sinnvoll, wenn Sie kurzfristig Kontakte bearbeiten können und Vertrag, Projektpassung und Ihre tatsächlichen Kosten pro Auftrag tragfähig sind.</p></article>
				<article class="hu-buy__model-card"><h3>Beide Wege parallel nutzen</h3><p>Bestehende Versorgung weiterführen und den eigenen Kanal aufbauen. Quellen im CRM getrennt halten, damit ihre Kosten und Ergebnisse vergleichbar bleiben.</p></article>
				<article class="hu-buy__model-card"><h3>Eigenen Anfrageweg aufbauen</h3><p>Passend, wenn Zielgebiet, Marge und Vertrieb den Aufbau tragen. Code, Konten und Daten werden übergeben; laufende Nachfragegewinnung bleibt eine Aufgabe.</p></article>
			</div>
			<p class="hu-buy__compare-note">Für den Gesamtkostenvergleich zählen auf beiden Seiten Anfragegewinnung, Bearbeitung und Betreuung im selben Zeitraum. Beim eigenen Weg kommen Aufbau und Betrieb hinzu. Eine pauschale Amortisation lässt sich daraus nicht zusagen.</p>
			<div class="hu-buy__source-bar">
				<span>Sauber getrennte Quellen:</span>
				<a href="#kosten" data-track-action="source_cost_study" data-track-category="proof" data-track-section="vergleich">Kostenrechnung und Methodik</a>
				<a href="<?php echo esc_url( $e3_url ); ?>" data-track-action="source_case_study" data-track-category="proof" data-track-section="vergleich">eigene Case-Zahlen</a>
			</div>
			<?php
			$comparison_cover = get_the_post_thumbnail(
				get_queried_object_id(),
				'medium_large',
				[
					'loading'  => 'lazy',
					'decoding' => 'async',
					'sizes'    => '(max-width: 800px) 90vw, 736px',
				]
			);
			?>
			<?php if ( '' !== $comparison_cover ) : ?>
				<figure class="hu-buy__cover" data-track-section="article_cover">
					<?php echo $comparison_cover; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress thumbnail markup. ?>
				</figure>
			<?php endif; ?>
		</div>
	</section>


	<section class="hu-buy__band hu-buy__band--light hu-buy__band--white hu-cost" id="kosten" data-nx-theme="light" data-track-section="kosten" aria-labelledby="hu-buy-costs-title">
		<div class="hu-buy__container">
			<header class="hu-buy__section-head">
				<p class="hu-buy__eyebrow">Solar-Leads-Kosten</p>
				<h2 class="hu-buy__h2" id="hu-buy-costs-title">Was kostet Ihr Anfragekanal pro gewonnenem Auftrag?</h2>
				<p class="hu-buy__section-lead">Der Preis pro Anfrage ist nur der Einstieg. Für die Kanalentscheidung zählen Vertriebszeit, Abschlussquote und die Kosten des gesamten Anfragewegs. Legen Sie für jeden Anbieter und Ihren eigenen Kanal dieselben Maßstäbe an.</p>
			</header>
			<div class="hu-buy__model-grid">
				<?php foreach ( $cost_factors as $item ) : ?>
					<article class="hu-buy__model-card"><h3><?php echo esc_html( $item['t'] ); ?></h3><p><?php echo esc_html( $item['s'] ); ?></p></article>
				<?php endforeach; ?>
			</div>
			<span id="cpo" aria-hidden="true"></span>
			<aside class="hu-buy__equation" aria-label="Formel für die Anfragekosten pro Auftrag"><span>CPL</span><b aria-hidden="true">÷</b><span>Abschlussquote</span><b aria-hidden="true">=</b><strong>reine Anfragekosten je Auftrag</strong></aside>
			<?php
			echo hu_render_portal_cpo_calculator( [ // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Shared renderer escapes every value.
				'provider_label'   => 'Ihren Anfragekanal',
				'tracking_prefix'  => 'solar_costs',
				'tracking_section' => 'kosten',
				'defaults'         => [ 'cpl' => '', 'leads' => '', 'close_rate' => '', 'sales_minutes' => '', 'hourly_rate' => '' ],
				'require_complete' => true,
				'heading'          => 'Anfrage- und Vertriebskosten zusammen rechnen',
				'description'      => 'Tragen Sie Preis und Menge aus Ihrem Vertrag oder Ihrer Auswertung ein. Abschlussquote, Bearbeitungszeit und interner Stundensatz ergänzen die Rechnung.',
				'example_text'     => 'Keine Anbieterpreise oder Branchenquoten voreingestellt. Es werden keine Eingaben gespeichert oder übertragen.',
				'cta_label'        => 'Ausgangslage im Marktcheck einordnen',
				'cta_note'         => sprintf( 'Marktcheck: %s, Befund per E-Mail %s. Aufbau, Betreuung und weitere Kanal-Kosten sind in dieser Rechnung nicht enthalten.', $marketcheck_price, hu_marketcheck_reply_label() ),
			] );
			?>
			<noscript><p class="hu-buy__section-lead">Der Rechner benötigt JavaScript. Sie können mit der Formel rechnen: Anfragegebühren plus interne Vertriebskosten, geteilt durch gewonnene Aufträge.</p></noscript>
			<p class="hu-buy__compare-note">Ein eigener Anfrageweg beginnt bei <?php echo esc_html( $foundation_price ); ?> netto für eine Produktstrecke. Hinzu kommen rund <?php echo esc_html( $hosting_price ); ?> monatlich für Hosting sowie Werbebudget, vereinbarte Betreuung und interner Vertrieb. Verteilen Sie den Aufbau auf denselben Zeitraum, den Sie beim Zukauf betrachten.</p>
		</div>
	</section>

	<section class="hu-buy__band hu-buy__band--dark hu-buy__band--deep" id="waermepumpe" data-nx-theme="dark" data-track-section="waermepumpe" aria-labelledby="hu-buy-heatpump-title">
		<div class="hu-buy__container">
			<header class="hu-buy__section-head">
				<p class="hu-buy__eyebrow">Wärmepumpen-Leads</p>
				<h2 class="hu-buy__h2" id="hu-buy-heatpump-title">Wärmepumpen-Anfragen brauchen andere Angaben als PV-Anfragen.</h2>
				<p class="hu-buy__section-lead">Ein Heizungstausch ist beratungsintensiv. Portale verkaufen den Erstkontakt, die fachliche Prüfung danach bleibt beim Betrieb. Ob gekauft oder selbst gewonnen: Diese vier Angaben gehören vor den ersten Rückruf.</p>
			</header>
			<ol class="hu-buy__quality-grid">
				<?php foreach ( $wp_prequal_criteria as $i => $crit ) : ?>
					<li>
						<span class="hu-buy__quality-number"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<div><h3><?php echo esc_html( $crit['k'] ); ?></h3><p><?php echo esc_html( $crit['l'] ); ?></p></div>
					</li>
				<?php endforeach; ?>
			</ol>
			<p class="hu-buy__section-lead">Photovoltaik und Wärmepumpe können dieselbe technische Basis nutzen: Website, Messung, CRM und Vertriebsanschluss. Vorqualifizierung, Botschaften und Erfolgsbewertung bleiben pro Produkt getrennt. Es gibt bisher keinen veröffentlichten Wärmepumpen-Fall mit eigenen Ergebniszahlen.</p>
		</div>
	</section>

	<section class="hu-buy__band hu-buy__band--light hu-buy__band--white" id="markt-modelle" data-nx-theme="light" data-track-section="markt-modelle" aria-labelledby="hu-buy-market-title">
		<div class="hu-buy__container">
			<header class="hu-buy__section-head">
				<p class="hu-buy__eyebrow">Vier Beschaffungsmodelle</p>
				<h2 class="hu-buy__h2" id="hu-buy-market-title">Welches Beschaffungsmodell passt zu Ihrem Betrieb?</h2>
				<p class="hu-buy__section-lead">Klären Sie Kontaktverteilung, Projektangaben, Kontenzugriff und Kündigungsfolgen schriftlich. Der Markenname allein beantwortet diese Fragen nicht.</p>
			</header>
			<div class="hu-buy__model-grid">
				<?php foreach ( $market_models as $i => $model ) : ?>
					<article class="hu-buy__model-card">
						<span class="hu-buy__model-number"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<h3><?php echo esc_html( $model['t'] ); ?></h3>
						<p><?php echo nexus_glossary_explain_text( $model['s'], 'lead-qualifizierung', 'Vorqualifizierung' ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
			<div id="anbieter" class="hu-buy__providers" data-track-section="anbieter">
				<header class="hu-buy__section-head">
					<p class="hu-buy__eyebrow">Anbieter einordnen</p>
					<h3 class="hu-buy__h2" id="hu-buy-providers-title">Wattfox, DAA, Leadfluss, Checkfox und Aroundhome</h3>
					<p class="hu-buy__section-lead">Eine Einordnung auf Basis öffentlich zugänglicher Informationen, kein Erfahrungsbericht und keine Rechtsberatung. Markenrechte verbleiben bei den jeweiligen Inhabern. Was ein Anbieter Ihren Betrieb kostet, zeigt erst Ihre Rechnung pro gewonnenem Auftrag.</p>
				</header>
				<div class="hu-buy__model-grid">
					<?php foreach ( $provider_profiles as $provider ) : ?>
						<article class="hu-buy__model-card">
							<h4><?php echo esc_html( $provider['name'] ); ?></h4>
							<p class="hu-buy__provider-model"><?php echo esc_html( $provider['model'] ); ?></p>
							<p><?php echo esc_html( $provider['text'] ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
				<nav class="hu-buy__provider-nav" aria-label="Ausführliche Anbieter-Einordnungen">
					<p>Ausführlich mit Vertragsfragen und Rechner:</p>
					<ul role="list">
						<li><a href="<?php echo esc_url( $checkfox_url ); ?>" data-track-action="provider_checkfox" data-track-category="internal_link_hierarchy" data-track-section="anbieter">Checkfox</a></li>
						<li><a href="<?php echo esc_url( $aroundhome_url ); ?>" data-track-action="provider_aroundhome" data-track-category="internal_link_hierarchy" data-track-section="anbieter">Aroundhome</a></li>
					</ul>
				</nav>
			</div>
		</div>
	</section>

	<section class="hu-buy__band hu-buy__band--dark hu-buy__band--warm" id="qualitaet" data-nx-theme="dark" data-track-section="qualitaet" aria-labelledby="hu-buy-quality-title">
		<div class="hu-buy__container">
			<header class="hu-buy__section-head hu-buy__section-head--split">
				<div>
					<p class="hu-buy__eyebrow">Vor jedem Einkauf prüfen</p>
					<h2 class="hu-buy__h2" id="hu-buy-quality-title">Qualifizierte PV-Anfragen: Vier Angaben vor dem Rückruf prüfen.</h2>
				</div>
				<p class="hu-buy__section-lead">Die Kriterien gelten für Portal-Zukauf, regionale Kampagnen und eigene Strecken. Ein Modell ist nur so gut wie die Informationen, die der Vertrieb vor dem Rückruf erhält.</p>
			</header>
			<ol class="hu-buy__quality-grid">
				<?php foreach ( $buyer_check_criteria as $i => $crit ) : ?>
					<li>
						<span class="hu-buy__quality-number"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<div><h3><?php echo esc_html( $crit['k'] ); ?></h3><p><?php echo esc_html( $crit['l'] ); ?></p></div>
					</li>
				<?php endforeach; ?>
			</ol>
			<details class="hu-buy__faq-item" name="hu-quality-detail">
				<summary>Welche Warnsignale sollte Ihr Vertrieb prüfen?</summary>
				<p>Fehlende Region, unklare Projektabsicht, ein unbekannter Erfassungszeitpunkt oder fehlende Einwilligungs- und Quelldaten gehören in die Nachprüfung. Ein älterer Kontakt ist nicht automatisch wertlos; entscheidend sind Erreichbarkeit, Projektstatus und Ihr weiterer Umgang damit.</p>
				<p>Erfassen Sie im CRM Quelle, Projektmerkmale, ersten Kontaktversuch und Ergebnis. Vergleichen Sie anschließend passende und gewonnene Projekte je Quelle; ein hoher Formularzähler allein belegt noch keine Lead-Qualität.</p>
			</details>
		</div>
	</section>

	<section class="hu-buy__band hu-buy__band--light hu-buy__band--cream" id="system" data-nx-theme="light" data-track-section="system" aria-labelledby="hu-buy-system-title">
		<div class="hu-buy__container">
			<header class="hu-buy__section-head">
				<p class="hu-buy__eyebrow">Die Alternative zum dauerhaften Zukauf</p>
				<h2 class="hu-buy__h2" id="hu-buy-system-title">Ein eigener Anfragekanal verbindet Nachfrage, Qualifizierung und Vertrieb.</h2>
				<p class="hu-buy__section-lead">Nicht jede Firma braucht sofort den vollständigen Aufbau. Der Marktcheck klärt zuerst, welcher Engpass tatsächlich vorliegt. Wenn ein eigener Kanal sinnvoll ist, greifen diese vier Ebenen ineinander.</p>
			</header>
			<ol class="hu-buy__layers">
				<?php foreach ( $own_system_layers as $i => $layer ) : ?>
					<li>
						<span class="hu-buy__layer-index"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<div class="hu-buy__layer-body">
							<h3><?php echo esc_html( $layer['t'] ); ?></h3>
							<p><?php echo esc_html( $layer['s'] ); ?></p>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
			<div class="hu-buy__inline-action">
				<p>Für Gewerbe-PV mit längeren Entscheidungswegen beschreibt die <a href="<?php echo esc_url( trailingslashit( $solar_money_url ) . '#gewerbe' ); ?>" data-track-action="related_gewerbe" data-track-category="internal_link_hierarchy" data-track-section="system">Hauptseite</a>, welche Angaben vor einem Termin vorliegen sollten.</p>
				<a class="hu-buy__button hu-buy__button--primary" href="<?php echo esc_url( $marktcheck_url ); ?>" data-track-action="cta_marktcheck" data-track-category="intercept_solar_leads" data-track-section="system">Marktcheck anfragen <span aria-hidden="true">→</span></a>
			</div>
		</div>
	</section>

	<section class="hu-buy__band hu-buy__band--dark hu-buy__band--deep" id="nachweis" data-nx-theme="dark" data-track-section="nachweis" aria-labelledby="hu-buy-case-title">
		<div class="hu-buy__container">
			<div class="hu-buy__case-grid">
				<div>
					<p class="hu-buy__eyebrow">Beleg mit klarer Grenze</p>
					<h2 class="hu-buy__h2" id="hu-buy-case-title">Was sich im dokumentierten Fall verändert hat.</h2>
					<p class="hu-buy__section-lead">Der Fall beweist kein allgemeines Ergebnis. Er zeigt, was möglich wurde, als Anfrageweg, Vorqualifizierung und Messung nicht mehr voneinander getrennt liefen.</p>
					<ul class="hu-buy__case-mechanism" role="list">
						<li>Eigene Seitenstrecke statt ausschließlichem Datensatzbezug</li>
						<li>Projektkontext vor der Übergabe an den Vertrieb</li>
						<li>Rückführung von Anfragequalität und Abschlussstatus</li>
					</ul>
					<a class="hu-buy__button hu-buy__button--secondary" href="<?php echo esc_url( $e3_url ); ?>" data-track-action="cta_case_study" data-track-category="proof" data-track-section="nachweis">Vollständige Methodik lesen</a>
				</div>
				<dl class="hu-buy__case-stats">
					<div><dt>Vorher</dt><dd><?php echo esc_html( $e3_cpl_before ); ?> CPL</dd><span>gekaufte Portal-Anfragen</span></div>
					<div><dt>Nachher</dt><dd><?php echo esc_html( $e3_cpl_after ); ?> CPL</dd><span>eigener Anfrageweg</span></div>
					<div><dt>Vertrieb</dt><dd><?php echo esc_html( $e3_sales_conversion ); ?></dd><span>Abschlussquote der CRM-Leads</span></div>
					<div><dt>Zeitraum</dt><dd><?php echo esc_html( $e3_timeframe ); ?></dd><span><?php echo esc_html( $e3_lead_count ); ?> Anfragen insgesamt</span></div>
				</dl>
			</div>
		</div>
	</section>

	<section class="hu-buy__band hu-buy__band--light hu-buy__band--white" id="vertiefung" data-nx-theme="light" data-track-section="vertiefung" aria-labelledby="hu-buy-linked-title">
		<div class="hu-buy__container">
			<header class="hu-buy__section-head">
				<p class="hu-buy__eyebrow">Für die eigene Prüfung</p>
				<h2 class="hu-buy__h2" id="hu-buy-linked-title">Die nächste Frage gezielt vertiefen.</h2>
				<p class="hu-buy__section-lead">Zwei Anbieter ausführlich mit Vertragsfragen und Rechner, dazu die Anforderungen an Gewerbe-PV-Projekte.</p>
			</header>
			<div class="hu-buy__resource-grid">
				<?php foreach ( $linked_assets as $i => $item ) : ?>
					<article class="hu-buy__resource-card">
						<span><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<h3><a href="<?php echo esc_url( $item['url'] ); ?>" data-track-action="related_content" data-track-category="internal_link_hierarchy" data-track-section="vertiefung"><?php echo esc_html( $item['t'] ); ?></a></h3>
						<p><?php echo esc_html( $item['s'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="hu-buy__band hu-buy__band--dark hu-buy__band--warm" id="faq" data-nx-theme="dark" data-track-section="faq" aria-labelledby="hu-buy-faq-title">
		<div class="hu-buy__container hu-buy__container--narrow">
			<header class="hu-buy__section-head">
				<p class="hu-buy__eyebrow">Vor der Entscheidung</p>
				<h2 class="hu-buy__h2" id="hu-buy-faq-title">Häufige Fragen zum Kauf von Photovoltaik- und Solar-Leads.</h2>
			</header>
			<div class="hu-buy__faq-list">
				<?php foreach ( $objections as $item ) : ?>
					<details class="hu-buy__faq-item" name="hu-faq-buy-alternative">
						<summary><?php echo esc_html( $item['question'] ); ?></summary>
						<p><?php echo esc_html( $item['answer'] ); ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="hu-buy__band hu-buy__band--light hu-buy__band--final" id="final-cta" data-nx-theme="light" data-track-section="final" aria-labelledby="hu-buy-final-title">
		<div class="hu-buy__container hu-buy__container--narrow hu-buy__final-inner">
			<p class="hu-buy__eyebrow">Nächster sinnvoller Schritt</p>
			<h2 class="hu-buy__h2" id="hu-buy-final-title">Klären Sie zuerst, welches Beschaffungsmodell zu Ihrem Betrieb passt.</h2>
			<p class="hu-buy__final-text">Der Marktcheck ordnet Zielgebiet, Vertrieb, aktuelle Leadquellen und Anfragequalität ein. Das Ergebnis ist eine klare Empfehlung für Zukauf, Übergang oder eigenen Anfragekanal — auch dann, wenn eine Umsetzung aktuell nicht sinnvoll ist.</p>
			<div class="hu-buy__actions hu-buy__actions--centered">
				<a class="hu-buy__button hu-buy__button--primary" href="<?php echo esc_url( $marktcheck_url ); ?>" data-track-action="cta_marktcheck" data-track-category="intercept_solar_leads" data-track-section="final">Marktcheck anfragen <span aria-hidden="true">→</span></a>
			</div>
			<p class="hu-buy__final-note"><?php echo esc_html( ucfirst( $marketcheck_price ) ); ?> · Absenden ist noch keine Buchung.</p>
			<p class="hu-buy__final-note">Erst die Gesamtmethode verstehen? <a href="<?php echo esc_url( $solar_money_url ); ?>" data-track-action="cta_money_page" data-track-category="internal_link_hierarchy" data-track-section="final">Das eigene Anfragesystem ansehen</a>.</p>
		</div>
	</section>

	<script type="application/ld+json"><?php echo wp_json_encode( $service_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
	<script type="application/ld+json"><?php echo wp_json_encode( $faq_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
	<?php if ( ! empty( $breadcrumb_schema ) ) : ?>
	<script type="application/ld+json"><?php echo wp_json_encode( $breadcrumb_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
	<?php endif; ?>
</div>

<?php
get_template_part(
	'template-parts/seo-subpage-sticky-cta',
	null,
	[
		'marktcheck_url' => $marktcheck_url,
		'track_category' => 'intercept_solar_leads',
	]
);

get_footer();
