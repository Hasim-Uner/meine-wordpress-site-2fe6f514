<?php
/**
 * Template Name: Solar & Wärmepumpen Leadgenerierung (Anfragestrecke)
 * Description: Gutachten-Standard. Weisser Grund, Hausschrift im Fliesstext,
 *              Randspalte mit laufender Nummer, dunkle Tafeln fuer
 *              Beweis und Handlung. Umfang und Preis stehen vor der
 *              Vertiefung; der Marktcheck bleibt der primaere Einstieg.
 *
 *              Aufbau: Einstieg · 01 kompakter Fall · 02 Produkt ·
 *              03 Passung · 04 Marktcheck · 05 freiwillige Vertiefung ·
 *              Abschluss. Modell und Rechner bleiben im Dokument.
 *
 * Waehrungs-Doktrin: ausnahmslos EUR. Niemals $ oder generische Symbole.
 *
 * Zahlen-Doktrin: gemessene Werte des eigenen Falls kommen aus
 * canon/e3-proof-canon.php, Preise aus canon/pricing-canon.php, fremde
 * Marktzahlen aus canon/market-canon.php. Kein Literal im Template.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ── URLs ───────────────────────────────────────────────────────
$page_url     = function_exists( 'nexus_get_energy_systems_url' ) ? nexus_get_energy_systems_url() : home_url( '/solar-waermepumpen-leadgenerierung/' );
$page_url     = trailingslashit( explode( '#', (string) $page_url )[0] );
$e3_url       = home_url( '/case-study-solar-leadgenerierung/' );
$primary_urls = function_exists( 'nexus_get_primary_public_url_map' ) ? nexus_get_primary_public_url_map() : [];
$tracking_url = $primary_urls['tracking'] ?? home_url( '/ga4-tracking-setup/' );
$about_url    = $primary_urls['about'] ?? home_url( '/hasim-uener/' );

// ── Eigene, gemessene Werte (E3-Canon) ─────────────────────────
$e3_canon      = hu_e3_canon();
$e3_metrics    = isset( $e3_canon['metrics'] ) && is_array( $e3_canon['metrics'] ) ? $e3_canon['metrics'] : [];
$e3_case_label = isset( $e3_canon['case_label'] ) ? (string) $e3_canon['case_label'] : 'mittelständischer PV-Installationsbetrieb';

$e3_lead_count = hu_e3_metric( 'lead_count' );
$e3_sales_conv = hu_e3_metric( 'sales_conversion' );
$e3_cpl_reduction = hu_e3_metric( 'cpl_reduction' );
$e3_cpl_before = hu_e3_metric( 'cpl_before' );
$e3_cpl_after = hu_e3_metric( 'cpl_after' );
$e3_timeframe = hu_e3_metric( 'timeframe' );
$e3_timeline      = $e3_canon['timeline'];

// Voreinstellungen des Vergleichsrechners: Kosten pro Anfrage vorsichtiger als
// der Fall, Abschlussquote wie im Fall. Beides steht im Canon als eigene
// Kennzahl; als nacktes Literal im Template war die angesetzte Quote von der
// gemessenen Abschlussquote des Falls nicht zu unterscheiden.
$calc_cpl_display   = hu_e3_metric( 'calc_cpl_conservative' );
$calc_cpl_input     = hu_e3_metric( 'calc_cpl_conservative', 'input' );
$calc_quote_display = hu_e3_metric( 'calc_sales_conversion' );
$calc_quote_input   = hu_e3_metric( 'calc_sales_conversion', 'input' );
$calc_defaults = [
	'a1' => 25,
	'a2' => 80,
	'a3' => 4,
	'b1' => 2000,
	'b2' => (float) $calc_cpl_input,
	'b3' => (float) $calc_quote_input,
];

// Die Vorher-Quote ist eine Marktannahme, keine Messung dieses Betriebs.
// Deshalb die vorsichtige Fassung, sobald sie in einer Tabelle neben
// gemessenen Werten steht.
$e3_conv_before = $e3_metrics['sales_conversion_before']['display_hedged'] ?? 'einstellig';

// Zahlenwerte fuer den Messschrieb.
$e3_cpl_before_val = (int) ( $e3_metrics['cpl_before']['value'] ?? 150 );
$e3_cpl_after_val  = (int) ( $e3_metrics['cpl_after']['value'] ?? 22 );

// ── Preise (Pricing-Canon) ─────────────────────────────────────
// Erst die Rohwerte, dann die Anzeigeform daraus. Ein Fallback-Literal
// wie ein ausgeschriebener Betrag waere eine zweite Preisquelle im Template — genau das,
// was scripts/lint-canon-drift.sh verhindert.
$pricing_canon = function_exists( 'hu_pricing_canon' ) ? hu_pricing_canon() : [];

// Rohwerte gehen zusaetzlich als data-Attribute ins Markup, damit das
// JavaScript den Aufbaupreis nicht ein zweites Mal kennen muss.
$calc_build   = (int) ( $pricing_canon['foundation_price_standard'] ?? HU_FOUNDATION_PRICE_STANDARD );
$calc_extra_product = (int) ( $pricing_canon['foundation_extra_product_price'] ?? 1000 );
$marketcheck_price_value = (int) ( $pricing_canon['marketcheck_price'] ?? HU_MARKETCHECK_PRICE );
$calc_hosting = (int) ( $pricing_canon['foundation_hosting_monthly'] ?? 50 );
$calc_months  = 24;
$module_a_orders = $calc_defaults['a1'] * $calc_defaults['a3'] / 100;
$module_b_leads  = $calc_defaults['b1'] / $calc_defaults['b2'];
$module_b_orders = $module_b_leads * $calc_defaults['b3'] / 100;
$module_a_cpo    = $calc_defaults['a1'] * $calc_defaults['a2'] / max( 0.0001, $module_a_orders );
$module_b_cpo    = $module_b_orders > 0 ? ( $calc_defaults['b1'] + $calc_build / $calc_months + $calc_hosting ) / $module_b_orders : 0;

$format_eur = static function ( $value ) {
	return function_exists( 'hu_format_eur' )
		? hu_format_eur( $value )
		: number_format( (float) $value, 0, ',', '.' ) . ' €';
};
$format_orders = static function ( float $orders ): string {
	$formatted = number_format( $orders, 1, ',', '.' );
	return '1,0' === $formatted ? 'ein Auftrag' : $formatted . ' Aufträge';
};
$format_numeric_orders = static function ( float $orders ): string {
	$formatted = number_format( $orders, 1, ',', '.' );
	return $formatted . ( '1,0' === $formatted ? ' Auftrag' : ' Aufträge' );
};

$foundation_price    = $format_eur( $calc_build );
$extra_product_price = $format_eur( $calc_extra_product );
$marketcheck_price   = hu_marketcheck_price();
$hosting_price       = $format_eur( $calc_hosting );

// ── Marktcheck (Diagnose-Canon) ────────────────────────────────
$diagnose_canon    = function_exists( 'hu_diagnose_canon' ) ? hu_diagnose_canon() : [];
$analysis_days     = (int) ( $diagnose_canon['primary_days'] ?? 7 );
$marketcheck_reply = hu_marketcheck_reply_label();
$marketcheck_visible_steps = (int) ( $diagnose_canon['marketcheck_visible_steps'] ?? 6 );
$marketcheck_fit_q        = (int) ( $diagnose_canon['marketcheck_fit_questions'] ?? 4 );
$marketcheck_mins         = (int) ( $diagnose_canon['marketcheck_minutes'] ?? 2 );

// ── Kontakt (Messaging-Canon) ──────────────────────────────────
$contact_email = function_exists( 'hu_get_contact_email' ) ? hu_get_contact_email() : 'kontakt@hasimuener.de';
// Ausweichweg fuer den Marktcheck-Mount ohne JavaScript: ein echtes
// Formular auf /kontakt/, kein mailto. Siehe Abschnitt 07.
$contact_url        = function_exists( 'nexus_get_contact_url' ) ? nexus_get_contact_url() : home_url( '/kontakt/' );
$sofortkontakt_url = add_query_arg( [ 'type' => 'project', 'focus' => 'sofortkontakt' ], $contact_url );
$system_request_url = add_query_arg( [ 'type' => 'project', 'focus' => 'energy', 'products' => 'photovoltaik' ], $contact_url );
$privacy_url        = home_url( '/datenschutz/' );
$order_reply = hu_response_promise( 'window' );
$order_sources = [ 'aroundhome' => 'Aroundhome', 'daa' => 'DAA', 'wattfox' => 'Wattfox', 'check24_checkfox' => 'Check24/Checkfox', 'eigene_website' => 'eigene Website', 'andere' => 'andere' ];

// ── Kapitel ────────────────────────────────────────────────────
// Nummer, Titel und Anker an einer Stelle. Die Leiste oben, die
// Randspalten-Marken und die Sprungziele lesen alle hieraus.
//
// Drei Anker sind aelter als dieses Template und werden von anderen
// Seiten verlinkt: #marktcheck, #ergebnisse und #einstieg. Sie bleiben
// die Abschnitts-IDs. Die neuen Namen (fall, leiter) haengen zusaetzlich
// an der jeweiligen H2.
$chapters = [
	[ 'nr' => '01', 'id' => 'ergebnisse', 'titel' => 'Der Fall',          'kurz' => 'Fall' ],
	[ 'nr' => '02', 'id' => 'einstieg',   'titel' => 'Produkt & Preis',    'kurz' => 'Produkt' ],
	[ 'nr' => '03', 'id' => 'anteil',     'titel' => 'Passung',            'kurz' => 'Passung' ],
	[ 'nr' => '04', 'id' => 'marktcheck', 'titel' => 'Marktcheck',          'kurz' => 'Marktcheck' ],
	[ 'nr' => '05', 'id' => 'vertiefung', 'titel' => 'Details nach Bedarf', 'kurz' => 'Details' ],
];

$chapter_by_id = [];
foreach ( $chapters as $chapter ) {
	$chapter_by_id[ $chapter['id'] ] = $chapter;
}

/**
 * Render the chapter mark in the left margin column.
 *
 * @param array<string, string> $chapter Chapter record.
 * @return void
 */
$render_chapter = static function ( $chapter ) {
	?>
	<div class="spalte-links">
		<div class="kapitel">
			<span class="nr" aria-hidden="true"><?php echo esc_html( $chapter['nr'] ); ?></span>
			<span class="titel" aria-hidden="true"><?php echo esc_html( $chapter['titel'] ); ?></span>
			<span class="strich" aria-hidden="true"></span>
		</div>
	</div>
	<?php
};

// Die Zwischenstufen zeigen den Ort des Verlusts, nicht eine Prognose.
$module_counts = [
	'a' => [ (int) $calc_defaults['a1'], 12, 6, 3, (int) round( $module_a_orders ) ],
	'b' => [ (int) round( $module_b_leads ), 30, 22, 12, (int) round( $module_b_orders ) ],
];
$module_stations = [
	[ 'name' => 'Anfrage entsteht', 'built' => 'Landingpages und Kampagnen auf Ihrer Domain, ausgerichtet auf Ihr Zielgebiet.', 'a' => 'Bei geteilten Portal-Kontakten sprechen mehrere Betriebe denselben Interessenten an. Exklusivität hängt vom gebuchten Portalprodukt ab.', 'b' => 'Das Formular sendet die Anfrage direkt an Ihren Betrieb. Sie wird nicht durch mein System an Mitbewerber verkauft; der Interessent kann trotzdem andere Anbieter anfragen.' ],
	[ 'name' => 'Einordnung', 'built' => 'Formular mit Vorqualifizierung: Produkt, Objekt, Standort, Zeithorizont.', 'a' => 'Welche Projektangaben vorliegen, hängt vom Portalprodukt ab. Fehlende Angaben klärt Ihr Vertrieb im Gespräch.', 'b' => 'Ihr Vertrieb sieht Produkt, Objekt, Standort und Zeithorizont vor dem Rückruf. Die Angaben helfen bei der Einordnung; sie ersetzen keine Prüfung im Gespräch.' ],
	[ 'name' => 'Erster Anruf', 'built' => 'CRM-Übergabe mit Benachrichtigung und automatischer Eingangsbestätigung mit Terminlink.', 'a' => 'Wie schnell Ihr Team zurückruft, hängt auch bei gekauften Kontakten von Ihrem eigenen Ablauf ab.', 'b' => 'Die Anfrage landet bei der zuständigen Person. Eine Bestätigung mit Terminlink geht an den Interessenten; den persönlichen Rückruf übernimmt Ihr Team.' ],
	[ 'name' => 'Nachfassen', 'built' => 'Bearbeitungsstand im CRM und Rückmeldung an die Kampagnen über serverseitiges Tracking.', 'a' => 'Auch gekaufte Kontakte lassen sich im CRM nachverfolgen. Ohne erfasste Abschlüsse bleibt unklar, welche Quelle Aufträge bringt.', 'b' => 'Ihr Team erfasst den Abschluss im CRM. Wo technisch möglich und zulässig, fließt dieser Status an die Kampagnen zurück — als Grundlage für die Budgetentscheidung.' ],
	[ 'name' => 'Auftrag', 'built' => 'Dokumentation und Übergabe. Code, Konten und Daten liegen bei Ihnen.', 'a' => '', 'b' => '' ],
];
$module_stations[4]['a'] = sprintf( 'Rund %s im Monat, %s je Auftrag. Nächsten Monat beginnt alles von vorn.', $format_orders( $module_a_orders ), $format_eur( $module_a_cpo ) );
$module_stations[4]['b'] = sprintf( 'Im Rechenbeispiel: rund %s im Monat, %s je Auftrag. Die gebauten Seiten und Verbindungen bleiben bei Ihnen.', $format_orders( $module_b_orders ), $format_eur( $module_b_cpo ) );

// ── 05 Was es braucht ──────────────────────────────────────────
$conditions = [
	[
		'id'    => 'anteil-zugaenge',
		'titel' => 'Zugänge',
		'text'  => 'Domain, Hosting, Werbekonten und CRM auf Ihren Namen. Wo noch nichts existiert, wird es auf Ihren Namen angelegt. Die benötigten Zugänge klären wir vor dem Start.',
	],
	[
		'id'    => 'anteil-entscheider',
		'titel' => 'Eine Person, die entscheidet',
		'text'  => 'Eine feste Person aus Geschäftsführung oder Vertriebsleitung gibt Inhalte frei und entscheidet über die nächsten Schritte.',
	],
	[
		'id'    => 'anteil-rueckruf',
		'titel' => 'Rückruf-Disziplin',
		'text'  => 'Ihr Vertrieb ruft zurück, fasst nach und pflegt den Bearbeitungsstand im CRM. Erst damit werden aus Formulareingängen nachvollziehbare Ergebnisse.',
	],
];

// ── 04 Produktlogik ────────────────────────────────────────────
// Ein Systempreis, eine Produktstrecke inklusive. Jede weitere eigenstaendige
// Produktstrecke erhoeht den Preis transparent um den kanonischen Zuschlag.
$product_options = [
	[ 'key' => 'photovoltaik', 'label' => 'Photovoltaik', 'hint' => 'Seite und Formular für PV-Projekte in Ihrem Zielgebiet' ],
	[ 'key' => 'waermepumpe',  'label' => 'Wärmepumpe',   'hint' => 'Seite und Formular für Heizungsprojekte in Ihrem Zielgebiet' ],
	[ 'key' => 'speicher',     'label' => 'Speicher',     'hint' => 'Eigene Seite und Anfrageweg für Speicherprojekte' ],
];

$system_includes = [
	'Landingpage und Formular auf Ihrer Domain',
	'Produkt, Projekt und Region vor dem Rückruf erfassen',
	'Anfragen in Ihr CRM und an die zuständige Person übergeben',
	'Anfragequellen mit Server-Side-Tracking erfassen',
	'Kampagnenstruktur und technische SEO-Basis aufbauen',
	'Code, Konten und Bedienung dokumentiert übergeben',
];

$exits = [
	[
		'titel' => 'Nach dem Marktcheck.',
		'text'  => 'Sie erhalten den schriftlichen Befund unabhängig davon, ob anschließend ein Aufbau sinnvoll ist. Der Marktcheck kostet nichts und verpflichtet zu nichts.',
	],
	[
		'titel' => 'Während des Aufbaus.',
		'text'  => 'Jede fertige Komponente läuft auf Ihren Konten und ist dokumentiert. Wie Teilstände bezahlt und übergeben werden, vereinbaren wir vor dem Start.',
	],
	[
		'titel' => 'Danach.',
		'text'  => 'Die Weiterentwicklung ist optional. Was ich nicht zusage: ein bestimmtes Anfragevolumen oder garantierte Abschlüsse.',
	],
];

// ── 05 Passung ─────────────────────────────────────────────────
$fit_yes = [
	[ 't' => 'Projektwerte ab ca. 15.000 € privat, 50.000 € gewerblich', 's' => 'Richtwerte für die Einordnung; entscheidend sind Marge, Kapazität und Zielgebiet.' ],
	[ 't' => 'Definiertes Zielgebiet', 's' => 'Region oder Bundesland. Nicht „bundesweit, alles“.' ],
	[ 't' => 'Horizont 12 bis 24 Monate', 's' => 'Bereit, Anfragegewinnung über mehrere Monate aufzubauen und zu verbessern.' ],
];
// ── 06 Marktcheck: was im Befund steht ─────────────────────────
$report_items = [
	'Erste Einordnung Ihres Betriebs und Zielgebiets',
	'Einschätzung anhand Ihrer Projektgröße und Vertriebsstruktur',
	'Drei priorisierte Ansatzpunkte, auch wenn eine Zusammenarbeit nicht passt',
	'Eine klare Empfehlung: jetzt, später oder gar nicht',
];

// ── 07 Fragen ──────────────────────────────────────────────────
// `lead` und `rest` werden fuer die Anzeige getrennt gesetzt (der Lead
// steht in Tinte, der Rest in Grau) und fuer das FAQPage-Schema wieder
// zusammengefuegt. Dadurch kann der Schema-Text nicht vom sichtbaren
// Text abweichen — eine Abweichung waere ein Rich-Result-Verstoss.
$faq_items = [
	[
		'id'   => 'faq-definition',
		'q'    => 'Was ist ein eigenes Anfragesystem für Photovoltaik und Wärmepumpe?',
		'lead' => 'Eine eigene Website gewinnt Anfragen aus Anzeigen und organischer Suche. Formulare erfassen die wichtigsten Projektangaben und übergeben sie an den Vertrieb.',
		'rest' => 'Code, Werbekonten, Tracking-Container und Daten liegen beim Betrieb. Die Kosten hängen von Angebot, Region, Wettbewerb und Optimierung ab.',
	],
	[
		'id'   => 'faq-kosten',
		'q'    => 'Was kostet es, eigene Photovoltaik-Anfragen zu generieren statt zu kaufen?',
		'lead' => sprintf( 'Das standardisierte Anfragesystem startet bei %s netto für eine Produktstrecke. Jede weitere eigenständige Produktstrecke kostet %s zusätzlich.', $foundation_price, $extra_product_price ),
		'rest' => sprintf( 'Vorqualifizierung, CRM-Anbindung, Server-Side-Tracking, Messarchitektur und Übergabe sind im Grundsystem enthalten. Der Marktcheck vorab ist %s; Werbebudget und rund %s Hosting pro Monat kommen separat hinzu.', $marketcheck_price, $hosting_price ),
	],
	[
		'id'   => 'faq-cpo',
		'q'    => 'Warum ist Cost per Order aussagekräftiger als Cost per Lead?',
		'lead' => 'Cost per Order — die Kosten pro gewonnenem Auftrag — berücksichtigt die Abschlussquote und ist deshalb die belastbarere Kennzahl.',
		'rest' => 'Für einen sinnvollen Vergleich müssen Anfragekosten und Abschlussquote dieselbe Leadmenge und denselben Zeitraum betreffen. Der Rechner zeigt zusätzlich den anteiligen Aufbau und das Hosting. Vertriebszeit und Betreuung kommen hinzu.',
	],
	[
		'id'   => 'faq-tracking',
		'q'    => 'Funktioniert serverseitiges Tracking ohne Cookie-Banner?',
		'lead' => 'Serverseitiges Tracking ergänzt die Browsermessung um eine kontrollierte Server-Strecke und kann Signalverluste durch Browserbeschränkungen oder Blocker reduzieren. Es macht abgelehnte Einwilligungen nicht zu messbaren Nutzerprofilen und ersetzt keine erforderliche Einwilligung.',
		'rest' => 'Welche Messung einwilligungspflichtig ist, hängt von den eingesetzten Diensten ab; das ist eine rechtliche Bewertung und keine technische.',
	],
	[
		'id'   => 'faq-agentur',
		'q'    => 'Kann meine bestehende Website bleiben?',
		'lead' => 'Das wird vor dem Angebot geprüft. Bestehende Seiten, Formulare und Konten können Teil der Lösung bleiben, wenn sie technisch und inhaltlich geeignet sind.',
		'rest' => 'Der Marktcheck klärt zunächst, ob bestehende Seiten und Konten sinnvoll weiterverwendet werden können. Ein vollständiger Neuaufbau ist keine automatische Voraussetzung.',
	],
];

/**
 * Join the two halves of an answer into the single string the schema needs.
 *
 * @param array<string, string> $item FAQ record.
 * @return string
 */
$faq_answer_text = static function ( $item ) {
	return trim( $item['lead'] . ' ' . $item['rest'] );
};

// Aufbauphasen ersetzen die eigenständige Funnel-/Kundengewinnungsseite.
$implementation_steps = [
	[ 't' => 'Ausgangslage und Zielgebiet prüfen', 's' => 'Angebot, Projektgrößen, heutige Quellen und Vertriebsbearbeitung werden eingeordnet. Der Marktcheck liefert die Entscheidung für den nächsten Schritt.' ],
	[ 't' => 'Umfang und Verantwortlichkeiten festlegen', 's' => 'Produktstrecke, Konten, CRM-Felder, Freigaben und Start werden vor der Beauftragung vereinbart. Bestehende Seiten werden auf Weiterverwendung geprüft.' ],
	[ 't' => 'Anfrageweg aufbauen und gemeinsam prüfen', 's' => 'Landingpage, Projektfragen, Messung und CRM-Übergabe werden verbunden. Testanfragen prüfen Bestätigung, Zuständigkeit und die erfassten Angaben.' ],
	[ 't' => 'Abnehmen und dokumentiert übergeben', 's' => 'Code, Konten und Bedienung werden übergeben. Der Vertrieb pflegt die Ergebnisse; eine weitere Optimierung wird bei Bedarf separat vereinbart.' ],
];

// ── 08 Verweise ────────────────────────────────────────────────
// Nach der Frage sortiert, die dahintersteckt — nicht nach Kategorie.
// Wer sucht, sucht eine Antwort, keine Rubrik.
$references = [
	[ 'f' => 'Was kostet eine Anfrage und ein gewonnener Auftrag?', 'z' => 'CPL, Vertriebszeit und Kosten mit Ihren Zahlen rechnen', 'url' => home_url( '/solar-leads-kaufen-alternative/#kosten' ) ],
	[ 'f' => 'Zukaufen oder einen eigenen Anfrageweg aufbauen?', 'z' => 'Beschaffung, Eigentum und Qualitätskriterien vergleichen', 'url' => home_url( '/solar-leads-kaufen-alternative/' ) ],
	[ 'f' => 'Was braucht der Wärmepumpen-Vertrieb vor dem Rückruf?', 'z' => 'Bestandsheizung, Gebäude und Projekthorizont', 'url' => home_url( '/solar-leads-kaufen-alternative/#waermepumpe' ) ],
	[ 'f' => 'Was ist von Checkfox oder Aroundhome zu halten?', 'z' => 'Portal-Mechanik, Vertragsfragen und Kosten pro Auftrag', 'url' => home_url( '/solar-leads-kaufen-alternative/#anbieter' ) ],
];

// ── Gewerbe-PV (seit 2026-12-22 aus /b2b-solar-leads/) ─────────
// Die 50.000 € sind die eigene Fit-Schwelle, keine Marktstudie. Der PV-
// Referenzfall ist kein Gewerbe-Pilot; hier stehen deshalb keine Fallzahlen.
$gewerbe_criteria = [
	[ 't' => 'Projektwert ab etwa 50.000 €', 's' => 'Eigene Fit-Schwelle: Darunter ist ein vollständiges Gewerbe-Anfragesystem meist nicht der erste wirtschaftliche Hebel.' ],
	[ 't' => 'Technische Substanz', 's' => 'Dachfläche, Anschlussleistung, Trafostation und Nutzungsprofil müssen vor dem Vertriebsgespräch belastbar einzuordnen sein.' ],
	[ 't' => 'Entscheidungsrollen', 's' => 'Die Anfrage zeigt, wer fachlich prüft, wer Budget freigibt und wer den Vertrag verantwortet. Eine Kontaktperson ist noch kein Buying-Center.' ],
	[ 't' => 'Investitionspfad', 's' => 'Budgetrahmen, Zeithorizont und nächster interner Beschluss gehören in die Vorqualifizierung, nicht in ein spätes Nachfassgespräch.' ],
	[ 't' => 'Gekaufte PV-Termine prüfen', 's' => 'Ein voller Kalender ist noch keine Pipeline. Prüfen Sie bei Terminierungs-Dienstleistern, welche dieser Angaben vor dem Termin vorliegen und wer die Kriterien festlegt.' ],
];

// ── Abschluss: Protokollzeile ──────────────────────────────────
// "Befund", nicht "Antwort": es sind zwei Vorgaenge. Der Fuss der Domain
// verspricht eine Antwort auf eine gewoehnliche Anfrage, diese Zeile den
// haendisch geschriebenen Marktcheck-Befund. Seit der Vereinheitlichung am
// 2026-09-12 nennen beide dieselbe Frist — das Label unterscheidet sie, nicht
// die Zahl, und genau so ist es gemeint.
$protocol_rows = [
	[ 'k' => 'Befund',      'v' => $marketcheck_reply ],
	[ 'k' => 'Sitz',        'v' => 'Pattensen · Hannover' ],
	[ 'k' => 'Arbeitsweise', 'v' => 'remote in DACH, 1:1' ],
	[ 'k' => 'Messung',     'v' => 'serverseitig, Frankfurt' ],
	[ 'k' => 'Kontakt',     'v' => $contact_email ],
];

// ── Breadcrumb ─────────────────────────────────────────────────
// Sichtbar in der Dokumentsprache plus genau ein Schema-Block weiter
// unten. Die geteilte template-parts/breadcrumb.php bleibt hier aussen
// vor: sie brächte ein zweites BreadcrumbList-Markup mit.
$breadcrumb_trail = [
	[ 'name' => 'Start', 'url' => home_url( '/' ) ],
	[ 'name' => 'Anfragestrecke Photovoltaik & Wärmepumpe', 'url' => $page_url ],
];

// ══ Schema.org ═════════════════════════════════════════════════
$organization_id = trailingslashit( home_url( '/' ) ) . '#organization';
$person_id       = function_exists( 'hu_person_schema_id' ) ? hu_person_schema_id() : home_url( '/hasim-uener/#person' );

$schema_blocks = [];

// 1 · Service
$schema_blocks[] = [
	'@context'         => 'https://schema.org',
	'@type'            => 'Service',
	'@id'              => $page_url . '#service',
	'name'             => 'Aufbau eigener Anfragesysteme für Photovoltaik, Wärmepumpe und Speicher',
	'alternateName'    => [ 'Photovoltaik Leadgenerierung', 'Eigene Solar Leads gewinnen', 'B2B Solar Leads' ],
	'serviceType'      => 'Eigene Anfragestrecke auf der Domain des Betriebs: Vorqualifizierung, serverseitiges Tracking, Vertriebsanschluss und dokumentierte Übergabe',
	'category'         => 'B2B Lead Generation Infrastructure',
	'url'              => $page_url,
	'mainEntityOfPage' => $page_url,
	'description'      => sprintf(
		'Eigene Anfragestrecke für Solar-, Wärmepumpen- und Speicher-Betriebe im DACH-Raum statt gekaufter Portal-Leads. Im dokumentierten Fall (%1$s) fielen die Kosten pro qualifizierter Anfrage in %2$s von %3$s auf %4$s, eine Reduktion von %5$s.',
		$e3_case_label,
		$e3_timeframe,
		$e3_cpl_before,
		$e3_cpl_after,
		$e3_cpl_reduction
	),
	'provider'         => [
		'@type'   => 'Organization',
		'@id'     => $organization_id,
		'name'    => 'Haşim Üner — Anfragesysteme für Solar & Wärmepumpe',
		'url'     => home_url( '/' ),
		'founder' => [ '@id' => $person_id ],
	],
	'audience'         => [
		'@type'        => 'BusinessAudience',
		'audienceType' => 'Solar-, Wärmepumpen-, Speicher- und SHK-Betriebe im DACH-Mittelstand mit eigenem Vertrieb',
	],
	'areaServed'       => [
		[ '@type' => 'Country', 'name' => 'Deutschland' ],
		[ '@type' => 'Country', 'name' => 'Österreich' ],
		[ '@type' => 'Country', 'name' => 'Schweiz' ],
	],
	'serviceOutput'    => [
		'@type'       => 'Thing',
		'name'        => 'Eigene Anfragestrecke',
		'description' => 'Anfragestrecke auf der Domain des Betriebs. Code, Werbekonten, Tracking-Container und Daten verbleiben beim Auftraggeber.',
	],
	'offers'           => [
		[
			'@type'         => 'Offer',
			'name'          => 'Marktcheck für Solar- und SHK-Betriebe',
			'price'         => (string) $marketcheck_price_value,
			'priceCurrency' => 'EUR',
			'description'   => sprintf( '%d Fit-Fragen plus Kontaktdaten in %d Schritten. Persönlicher schriftlicher Befund mit drei priorisierten Hebeln und klarer Empfehlung — %s. Kostenlos.', $marketcheck_fit_q, $marketcheck_visible_steps, $marketcheck_reply ),
			'availability'  => 'https://schema.org/InStock',
		],
		[
			'@type'         => 'Offer',
			'name'          => 'Eigenes Anfragesystem für Photovoltaik, Wärmepumpe oder Speicher',
			'price'         => (string) $calc_build,
			'priceCurrency' => 'EUR',
			'description'   => sprintf( 'Eine Produktstrecke inklusive; jede weitere eigenständige Produktstrecke %s zusätzlich. Vorqualifizierung, CRM-Anbindung, Server-Side-Tracking, Messarchitektur und Übergabe inklusive. Netto, einmalig, zuzüglich rund %s Hosting im Monat.', $extra_product_price, $hosting_price ),
			'availability'  => 'https://schema.org/InStock',
		],
	],
	'isRelatedTo'      => array_map(
		static function ( $reference ) {
			return [
				'@type' => 'WebPage',
				'url'   => $reference['url'],
				'name'  => $reference['f'],
			];
		},
		array_slice( $references, 0, 5 )
	),
];

// 2 · DefinedTerm — der Begriff, den diese Seite besetzt
//
// Kein eigener WebPage- und kein eigener BreadcrumbList-Block: beide gibt
// inc/org-schema.php global aus, unter exakt denselben @ids
// (<permalink>#webpage und <permalink>#breadcrumb). Ein zweiter Knoten
// unter derselben @id ist kein zusaetzliches Signal, sondern ein
// widerspruechlicher Graph. Der sichtbare Breadcrumb oben im Dokument
// bleibt davon unberuehrt — er gehoert zur Seite, nicht zum Schema.
//
// Der Begriff haengt deshalb per subjectOf an der globalen WebPage, statt
// sie zu ersetzen.
$schema_blocks[] = [
	'@context'         => 'https://schema.org',
	'@type'            => 'DefinedTerm',
	'@id'              => $page_url . '#begriff-anfragesystem',
	'name'             => 'Eigenes Anfragesystem',
	'description'      => $faq_answer_text( $faq_items[0] ),
	'url'              => $page_url,
	'subjectOf'        => [ '@id' => $page_url . '#webpage' ],
	'inDefinedTermSet' => [
		'@type' => 'DefinedTermSet',
		'name'  => 'Anfragegewinnung für Photovoltaik, Wärmepumpe und Speicher',
		'url'   => home_url( '/glossar/' ),
	],
];

// 4 · DefinedTerm — die Kennzahl, auf der die Rechnung steht
$schema_blocks[] = [
	'@context'         => 'https://schema.org',
	'@type'            => 'DefinedTerm',
	'@id'              => $page_url . '#begriff-cost-per-order',
	'name'             => 'Cost per Order',
	'description'      => $faq_answer_text( $faq_items[2] ),
	'url'              => $page_url . '#rechnung',
	'subjectOf'        => [ '@id' => $page_url . '#webpage' ],
	'inDefinedTermSet' => [
		'@type' => 'DefinedTermSet',
		'name'  => 'Anfragegewinnung für Photovoltaik, Wärmepumpe und Speicher',
		'url'   => home_url( '/glossar/' ),
	],
];

// 5 · FAQPage — Text wortgleich zur sichtbaren Antwort
$schema_blocks[] = [
	'@context'   => 'https://schema.org',
	'@type'      => 'FAQPage',
	'@id'        => $page_url . '#faq',
	'url'        => $page_url . '#fragen',
	'mainEntity' => array_map(
		static function ( $item ) use ( $faq_answer_text ) {
			return [
				'@type'          => 'Question',
				'name'           => $item['q'],
				'acceptedAnswer' => [
					'@type' => 'Answer',
					'text'  => $faq_answer_text( $item ),
				],
			];
		},
		$faq_items
	),
];

get_header();
?>

<div class="site-main">
	<?php
	// .solara-landing bleibt als Wurzel stehen: solar-leadgenerierung-solara.js
	// haengt seinen Marktcheck-Mount und den Ankerhandler daran. Alle uebrigen
	// Setups dieser Datei greifen ins Leere und tun still nichts.
	?>
	<div class="solara-landing strecke-doc" data-track-section="anfragestrecke">
		<?php
		// ════════ Kapitelregister ════════
		//
		// Auf breiten Schirmen eine schmale senkrechte Leiste am linken
		// Rand, die nur die Nummern zeigt und bei Hover oder Tastaturfokus
		// auf die volle Breite mit Titeln aufklappt. Darunter eine flache
		// waagerechte Leiste unter dem Header.
		//
		// Dieselbe Liste in beiden Fassungen, ein Markup: der Unterschied
		// liegt vollstaendig im Stylesheet. Ein zweites, per Media Query
		// ausgeblendetes Markup haette dieselben Anker doppelt im Dokument
		// und damit doppelt im Tastaturlauf.
		?>
		<nav class="register" aria-label="Abschnitte dieses Dokuments" data-strecke-leiste>
			<span class="marke" aria-hidden="true">
				<span class="marke-kuerzel">Reg.</span>
				<span class="marke-voll">Register</span>
			</span>
			<div class="eintraege">
				<?php foreach ( $chapters as $chapter ) : ?>
					<a href="#<?php echo esc_attr( $chapter['id'] ); ?>"
						data-track-action="chapter_jump"
						data-track-category="navigation"
						data-track-section="register"
					>
						<span class="nr"><?php echo esc_html( $chapter['nr'] ); ?></span>
						<span class="txt"><?php echo esc_html( $chapter['titel'] ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</nav>

		<!-- ════════ Dokumentkopf ════════ -->
		<div class="solar-hero-stage">
			<div class="blatt kopfteil">

				<nav class="pfad" aria-label="Brotkrumennavigation">
					<ol>
						<?php
						$crumb_total = count( $breadcrumb_trail );
						foreach ( $breadcrumb_trail as $crumb_index => $crumb ) :
							$is_last = ( $crumb_index === $crumb_total - 1 );
							?>
							<?php if ( $is_last ) : ?>
								<li aria-current="page"><?php echo esc_html( $crumb['name'] ); ?></li>
							<?php else : ?>
								<li><a href="<?php echo esc_url( $crumb['url'] ); ?>"><?php echo esc_html( $crumb['name'] ); ?></a></li>
								<li class="tr" aria-hidden="true">/</li>
							<?php endif; ?>
						<?php endforeach; ?>
					</ol>
				</nav>

				<div class="solar-hero-grid">
					<div class="solar-hero-main">
						<p class="gegenstand">Eigenes Anfragesystem · Photovoltaik · Wärmepumpe · Speicher</p>

						<h1>Eigene Anfragen für Photovoltaik und Wärmepumpe. <em>Direkt in Ihren Vertrieb.</em></h1>

						<p class="aufriss">
							<span class="erst">Für ausführende Solar- und SHK-Betriebe mit eigenem Vertrieb: eine eigene Landingpage gewinnt Anfragen, das Formular erfasst Projektangaben und die Übergabe verbindet sie mit Ihrem CRM.</span>
							Ihr Team sieht Produkt, Region und Projekt vor dem Rückruf. Code, Konten und Daten bleiben bei Ihnen.
						</p>

						<ul class="solar-hero-chips" aria-hidden="true">
							<li data-chip-tone="bau">Photovoltaik</li>
							<li data-chip-tone="bau">Wärmepumpe</li>
							<li data-chip-tone="bau">Speicher</li>
							<li data-chip-tone="vertrieb">Vorqualifizierung</li>
							<li data-chip-tone="vertrieb">CRM-Übergabe</li>
							<li data-chip-tone="messung">Server-Side-Tracking</li>
						</ul>

						<div class="ausgang">
							<a class="tun" href="#marktcheck"
								data-track-action="cta_strecke_kopf_to_marktcheck"
								data-track-category="lead_gen"
								data-track-section="dokumentkopf"
							>Marktcheck anfragen · <?php echo esc_html( $marketcheck_price ); ?> <span class="pf" aria-hidden="true">→</span></a>
							<a class="hero-nebenweg" href="<?php echo esc_url( $sofortkontakt_url ); ?>"
								data-track-action="cta_strecke_kopf_to_sofortkontakt"
								data-track-category="lead_gen"
								data-track-section="dokumentkopf"
							>Bestehende Leads schneller bearbeiten? Sofortkontakt →</a>
						</div>
						<p class="cta-sicherheit"><?php echo esc_html( sprintf( 'Formular: etwa %d Minuten · Absenden ist noch keine Buchung · Befund %s', $marketcheck_mins, $marketcheck_reply ) ); ?></p>
					</div>

					<aside class="tafel solar-hero-panel" aria-label="Dokumentierter Praxisfall und persönlicher Ansprechpartner">
						<p class="mono solar-hero-panel__kicker">Dokumentierter Praxisfall · PV-Betrieb (DACH)</p>
						<div class="solar-hero-panel__cpl">
							<span class="solar-hero-panel__before zahl"><?php echo esc_html( $e3_cpl_before ); ?></span>
							<span class="solar-hero-panel__arrow" aria-hidden="true">→</span>
							<strong class="solar-hero-panel__after zahl"><?php echo esc_html( $e3_cpl_after ); ?></strong>
						</div>
						<p class="solar-hero-panel__cpl-note">Reine Werbekosten je eigener Anfrage statt Portal-Einkaufspreis · <?php echo esc_html( $e3_timeline['result_label'] ); ?>.</p>
						<dl class="solar-hero-panel__stats">
							<div>
								<dt>Anfragen · <?php echo esc_html( $e3_timeframe ); ?></dt>
								<dd class="zahl"><?php echo esc_html( $e3_lead_count ); ?></dd>
							</div>
							<div>
								<dt>Abschlussquote vorqualifiziert</dt>
								<dd class="zahl"><?php echo esc_html( $e3_sales_conv ); ?></dd>
							</div>
						</dl>
						<ul class="solar-hero-panel__flow" aria-hidden="true">
							<li data-chip-tone="bau">Landingpage</li>
							<li data-chip-tone="vertrieb">Formular</li>
							<li data-chip-tone="messung">Tracking</li>
							<li data-chip-tone="vertrieb">CRM</li>
						</ul>
						<div class="solar-hero-panel__person">
							<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/hasim-portrait-office-440x550.webp' ); ?>" alt="Haşim Üner, Entwickler für Solar- und Wärmepumpen-Anfragesysteme" width="440" height="550" fetchpriority="high" decoding="async">
							<div>
								<strong>Haşim Üner</strong>
								<span>Strategie, Umsetzung und Marktcheck-Befund persönlich</span>
							</div>
						</div>
						<p class="solar-hero-panel__note">Einzelfall, keine Prognose · Aufbau &amp; Betreuung separat. <a class="solar-hero-panel__link" href="<?php echo esc_url( $e3_url ); ?>" data-track-action="cta_strecke_hero_to_case" data-track-category="proof" data-track-section="dokumentkopf">Zur Fallstudie →</a></p>
					</aside>
				</div>

				<div class="meta">
					<dl>
						<div>
							<dt>Aufbau</dt>
							<dd><span class="zahl"><?php echo esc_html( $foundation_price ); ?></span> netto für eine Produktstrecke · zzgl. rund <span class="zahl"><?php echo esc_html( $hosting_price ); ?></span>/Mon. Hosting und Werbebudget</dd>
						</div>
						<div>
							<dt>Eigentum</dt>
							<dd>Domain, Code, Werbekonten und Daten bleiben bei Ihrem Betrieb.</dd>
						</div>
						<div>
							<dt>Verantwortlich</dt>
							<dd class="hero-person">
								<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/hasim-freelancer-portrait-112.webp' ); ?>" alt="" width="44" height="44" decoding="async">
								<span>Haşim Üner · Strategie, Umsetzung und Befund persönlich</span>
							</dd>
						</div>
					</dl>
				</div>

			</div>
		</div>

		<!-- ════════ 01 Ein kompakter Fallbeleg ════════ -->
		<section id="ergebnisse">
			<div class="blatt reihe">
				<?php $render_chapter( $chapter_by_id['ergebnisse'] ); ?>
				<div class="voll">
					<span id="messschrieb" aria-hidden="true"></span>
					<h2 class="kopf" id="fall">Eigene Anfragen statt Lead-Kauf.</h2>
					<p class="vorspann klein">Dokumentierter Fall · <?php echo esc_html( ucfirst( $e3_case_label ) ); ?> in DACH · <?php echo esc_html( $e3_timeframe ); ?>. Landingpages, Kampagnen, Tracking und CRM-Übergabe wurden gemeinsam aufgebaut.</p>
					<div class="hero-beleg solar-fallbeleg" aria-label="Kennzahlen des dokumentierten Referenzfalls">
						<div>
							<span class="hero-beleg-wert zahl"><?php echo esc_html( $e3_cpl_before ); ?> → <?php echo esc_html( $e3_cpl_after ); ?></span>
							<span class="hero-beleg-label">Anfragekosten: Portalwert vorher → <?php echo esc_html( $e3_timeline['result_label'] ); ?></span>
						</div>
						<div>
							<span class="hero-beleg-wert zahl"><?php echo esc_html( $e3_lead_count ); ?></span>
							<span class="hero-beleg-label">Anfragen insgesamt · Zeitraum: <?php echo esc_html( $e3_timeframe ); ?></span>
						</div>
						<div>
							<span class="hero-beleg-wert zahl"><?php echo esc_html( $e3_sales_conv ); ?></span>
							<span class="hero-beleg-label">Abschlussquote vorqualifizierter CRM-Leads</span>
						</div>
					</div>
					<p class="belegzeile" id="treppe-hinweis">Einzelfall, keine Prognose. Der erreichte Anfragepreis ist kein Durchschnitt über den gesamten Zeitraum. Der Beitrag einzelner Maßnahmen wurde nicht isoliert gemessen.</p>
					<div class="ausgang">
						<a class="textlink" href="<?php echo esc_url( $e3_url ); ?>" data-track-action="cta_strecke_fall_to_case" data-track-category="proof" data-track-section="fall">Herleitung und Methodik in der Fallstudie →</a>
					</div>
				</div>
			</div>
		</section>

		<!-- ════════ 02 Produkt & Preis ════════ -->
		<section id="einstieg">
			<div class="blatt reihe">
				<?php $render_chapter( $chapter_by_id['einstieg'] ); ?>
				<div class="voll">
					<h2 class="kopf" id="leiter">Ihr Anfragesystem beginnt bei <?php echo esc_html( $foundation_price ); ?> netto.</h2>
					<p class="vorspann">Enthalten ist der Anfrageweg für ein Produkt: eigene Landingpage, Formular, CRM-Übergabe, Server-Side-Tracking, Kampagnenstruktur und technische SEO-Basis. Die Anfragestrecke aus der Fallstudie (ab <?php echo esc_html( hu_anfragestrecke_price() ); ?> netto) baut Seite, Formular und Messung, aber keine Kampagnen. Jede weitere Produktstrecke kostet <?php echo esc_html( $extra_product_price ); ?> netto zusätzlich. Wählen Sie, ob Sie Anfragen für Photovoltaik, Wärmepumpen oder Speicher gewinnen möchten.</p>

					<div class="system-konfigurator tafel"
						data-system-konfigurator
						data-base-price="<?php echo esc_attr( (string) $calc_build ); ?>"
						data-extra-price="<?php echo esc_attr( (string) $calc_extra_product ); ?>"
					>
						<div class="system-konfigurator-wahl">
							<p class="mono">01 · Produktstrecken</p>
							<h3>Was soll das System abdecken?</h3>
							<p class="system-konfigurator-hinweis">Mindestens eine Strecke. Die erste ist im Grundpreis enthalten.</p>
							<fieldset class="system-produkte" hidden>
								<legend class="nur-vorlesen">Produkte für Ihren Anfrageweg auswählen</legend>
								<?php foreach ( $product_options as $product_index => $product ) : ?>
									<label class="system-produkt<?php echo 0 === $product_index ? ' is-active' : ''; ?>">
										<input type="checkbox" value="<?php echo esc_attr( $product['key'] ); ?>" <?php checked( 0 === $product_index ); ?>>
										<span class="system-produkt-text"><b><?php echo esc_html( $product['label'] ); ?></b><small><?php echo esc_html( $product['hint'] ); ?></small></span>
										<span class="system-produkt-preis" data-config-status><?php echo 0 === $product_index ? 'inklusive' : '+' . esc_html( $extra_product_price ); ?></span>
									</label>
								<?php endforeach; ?>
							</fieldset>
							<noscript><p class="system-konfigurator-hinweis">Ohne JavaScript sehen Sie das Grundangebot für Photovoltaik. Weitere Produkte können Sie in Ihrer Anfrage nennen.</p></noscript>
						</div>

						<div class="system-konfigurator-ergebnis">
							<p class="mono">02 · Ihr System</p>
							<div class="system-preis">
								<strong data-config-price aria-live="polite" aria-atomic="true"><?php echo esc_html( $foundation_price ); ?></strong>
								<span>netto einmalig</span>
							</div>
							<p class="system-auswahl" data-config-selection aria-live="polite">Photovoltaik · 1 Produktstrecke</p>
							<ul class="system-inklusive">
								<?php foreach ( $system_includes as $included_item ) : ?>
									<li><?php echo esc_html( $included_item ); ?></li>
								<?php endforeach; ?>
							</ul>
							<p class="system-nebenkosten">zzgl. rund <?php echo esc_html( $hosting_price ); ?>/Mon. Hosting und Ihrem Werbebudget</p>
							<div class="ausgang">
								<a class="tun" href="<?php echo esc_url( $system_request_url ); ?>" data-system-request-link data-track-action="cta_strecke_configurator_project" data-track-category="lead_gen" data-track-section="einstieg">Anfragesystem anfragen <span class="pf" aria-hidden="true">→</span></a>
								<a class="hero-nebenweg" href="#marktcheck" data-track-action="cta_strecke_configurator_marktcheck" data-track-category="lead_gen" data-track-section="einstieg">Erst Marktcheck · <?php echo esc_html( $marketcheck_price ); ?> →</a>
							</div>
							<p class="system-klarstellung">Absenden ist noch keine Beauftragung. Sie erhalten eine Rückmeldung zu Umfang und Start. Sonder-CRM, mehrere Marken, zusätzliche Integrationen und laufende Betreuung werden vor Beauftragung separat vereinbart.</p>
						</div>
					</div>

					<div class="sofortkontakt-bruecke" id="sofortkontakt">
						<div><span class="mono">Für vorhandene Anfragen</span><h3>Die Leads sind da. Der Rückruf kommt zu spät?</h3><p>Das Sofortkontakt-Setup verbindet den Anfrageeingang mit einer Benachrichtigung für Ihr Team und einer Bestätigung mit Terminlink für den Interessenten. Beschreiben Sie auf der Kontaktseite, wo Ihre Anfragen heute ankommen.</p></div>
						<a class="textlink" href="<?php echo esc_url( $sofortkontakt_url ); ?>" data-track-action="cta_strecke_sofortkontakt_external" data-track-category="lead_gen" data-track-section="einstieg">Sofortkontakt anfragen →</a>
					</div>

					<div class="ausstieg">
						<span class="mono">Risiko & Eigentum</span>
						<div class="ag">
							<?php foreach ( $exits as $exit ) : ?>
								<p><b><?php echo esc_html( $exit['titel'] ); ?></b> <?php echo esc_html( $exit['text'] ); ?></p>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- ════════ 03 Was es braucht ════════ -->
		<section id="anteil">
			<div class="blatt reihe">
				<?php $render_chapter( $chapter_by_id['anteil'] ); ?>
				<div class="voll">
					<span id="passung" aria-hidden="true"></span>
					<h2 class="kopf leise" id="anteil-titel">Passt ein eigener Anfrageweg zu Ihrem Betrieb?</h2>
					<p class="vorspann">Das System ist für ausführende Solar-, Wärmepumpen- und Speicherbetriebe mit eigenem Vertrieb gebaut. Drei Dinge müssen vorhanden sein: Zugriff auf die eigenen Konten, eine entscheidungsfähige Person und ein Vertrieb, der konsequent nachfasst.</p>
					<div class="bedingungen">
						<?php foreach ( $conditions as $condition_index => $condition ) : ?>
							<div>
								<span class="i" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $condition_index + 1 ) ); ?></span>
								<h3 id="<?php echo esc_attr( $condition['id'] ); ?>"><?php echo esc_html( $condition['titel'] ); ?></h3>
								<p><?php echo 'anteil-zugaenge' === $condition['id'] ? nexus_glossary_explain_text( $condition['text'], 'crm', 'CRM' ) : esc_html( $condition['text'] ); ?></p>
							</div>
						<?php endforeach; ?>
					</div>
					<h3 class="passung-untertitel" id="passung-titel">Diese Richtwerte klären wir im Marktcheck.</h3>

					<div class="passung">
						<div class="ja">
							<span class="mono">Passt</span>
							<ul>
								<?php foreach ( $fit_yes as $item ) : ?>
									<li>
										<b><?php echo esc_html( $item['t'] ); ?></b>
										<span><?php echo esc_html( $item['s'] ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
						<div class="solar-passung-grenze">
							<span class="mono">Wichtig vor dem Start</span>
							<p>Der Neuaufbau liefert keine Kontakte für nächste Woche. Er passt zu ausführenden Betrieben, die eine eigene Präsenz aufbauen und Anfragen konsequent bearbeiten; reines Vermittlungsgeschäft ist nicht der vorgesehene Einsatz.</p>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- ════════ 04 Marktcheck ════════ -->
		<section id="marktcheck">
			<div class="blatt reihe">
				<?php $render_chapter( $chapter_by_id['marktcheck'] ); ?>
				<div class="voll">
					<h2 class="kopf" id="marktcheck-titel">Marktcheck, <?php echo esc_html( $marketcheck_price ); ?>.</h2>
					<p class="vorspann">Bevor Sie in den Aufbau investieren, prüfe ich Ihr Angebot, Ihre Projektgrößen, Ihr Zielgebiet und die Bearbeitung Ihrer Anfragen. Sie erhalten <?php echo esc_html( $marketcheck_reply ); ?> einen Befund per E-Mail: eine Empfehlung und drei priorisierte Ansatzpunkte. Der Marktcheck kostet nichts und verpflichtet zu nichts.</p>

					<?php
					// #sol-quiz-mount ist der Anker der Messung (solar-events.js) und
					// bleibt am Formular. Ablauf: fahrplan-marktcheck.js.
					?>
					<div class="fp" id="sol-quiz-mount" data-fahrplan="marktcheck">
						<div class="fp-karte">
						<?php
						hu_fahrplan_strecke( [
							'angebot'  => [ 'Angebot', 'sonne' ],
							'projekte' => [ 'Projekte', 'haus' ],
							'vertrieb' => [ 'Vertrieb', 'team' ],
							'zeit'     => [ 'Zeit', 'zeit' ],
							'betrieb'  => [ 'Betrieb', 'betrieb' ],
							'kontakt'  => [ 'Ihre E-Mail', 'kontakt' ],
						], [ 'titel' => 'Ihr Marktcheck', 'ziel' => 'Befund ' . $marketcheck_reply ] );
						?>
						<div class="fp-buehne">
							<form class="fp-form" data-fp-form action="<?php echo esc_url( rest_url( 'nexus/v1/audit-request' ) ); ?>" method="post" novalidate>
								<?php hu_fahrplan_koeder(); ?>
								<div class="fp-schritt" data-fp-schritt="angebot">
									<h3 class="fp-frage" id="fp-frage-angebot" tabindex="-1">Was verkaufen Sie?</h3>
									<?php
									hu_fahrplan_antworten( 'solution_focus', [
										'photovoltaik'      => [ 'titel' => 'Photovoltaik', 'zeichen' => 'sonne' ],
										'waermepumpen'      => [ 'titel' => 'Wärmepumpen', 'zeichen' => 'waerme' ],
										'speicher'          => [ 'titel' => 'Speicher', 'zeichen' => 'speicher' ],
										'mehrere_loesungen' => [ 'titel' => 'Mehreres davon', 'zeichen' => 'mehrere' ],
										'sonstiges'         => [ 'titel' => 'Etwas anderes', 'leise' => true ],
									], [ 'frage' => 'fp-frage-angebot' ] );
									?>
								</div>
								<div class="fp-schritt" data-fp-schritt="projekte" hidden>
									<h3 class="fp-frage" id="fp-frage-projekte" tabindex="-1">Welche Projekte verkaufen Sie?</h3>
									<?php
									hu_fahrplan_antworten( 'business_fit', [
										'b2c_high_value_own_sales' => [ 'titel' => 'Privat ab ca. 15.000 €', 'text' => 'mit eigenem Vertrieb', 'zeichen' => 'haus' ],
										'b2b_high_value_own_sales' => [ 'titel' => 'Gewerbe ab ca. 50.000 €', 'text' => 'mit eigenem Vertrieb', 'zeichen' => 'betrieb' ],
										'founder_led_regional'     => [ 'titel' => 'Kleiner Betrieb', 'text' => 'die Geschäftsführung verkauft', 'zeichen' => 'person' ],
										'resale_or_short_term'     => [ 'titel' => 'Vermittlung', 'text' => 'oder schnell einzelne Leads', 'zeichen' => 'tausch' ],
									], [ 'frage' => 'fp-frage-projekte' ] );
									?>
									<div class="fp-rat" data-fp-rat aria-live="polite" hidden>
										<p>Einzelne Leads verkaufe ich nicht. Ein eigener Anfrageweg braucht etwas Zeit und einen Vertrieb, der nachfasst. Ob sich das gegen gekaufte Leads rechnet, können Sie vorher selbst vergleichen.</p>
										<p class="fp-rat__wege">
											<a class="fp-weiter" href="<?php echo esc_url( home_url( '/solar-leads-kaufen-alternative/' ) ); ?>">Kosten vergleichen</a>
											<button type="button" class="fp-zurueck" data-fp-rat-nein>Trotzdem prüfen lassen</button>
										</p>
									</div>
								</div>
								<div class="fp-schritt" data-fp-schritt="vertrieb" hidden>
									<h3 class="fp-frage" id="fp-frage-vertrieb" tabindex="-1">Wer verkauft bei Ihnen?</h3>
									<?php
									hu_fahrplan_antworten( 'sales_team_size', [
										'none'           => [ 'titel' => 'Die Geschäftsführung' ],
										'one'            => [ 'titel' => 'Eine Person' ],
										'two_to_five'    => [ 'titel' => '2 bis 5 Personen' ],
										'more_than_five' => [ 'titel' => 'Mehr als 5 Personen' ],
										'no_owner'       => [ 'titel' => 'Noch niemand fest', 'leise' => true ],
									], [ 'frage' => 'fp-frage-vertrieb' ] );
									?>
								</div>
								<div class="fp-schritt" data-fp-schritt="zeit" hidden>
									<h3 class="fp-frage" id="fp-frage-zeit" tabindex="-1">Wann soll sich etwas ändern?</h3>
									<?php
									hu_fahrplan_antworten( 'project_timing', [
										'sofort'               => [ 'titel' => 'Sofort', 'zeichen' => 'zeit1' ],
										'naechste_4_wochen'    => [ 'titel' => 'Binnen 4 Wochen', 'zeichen' => 'zeit2' ],
										'eins_bis_drei_monate' => [ 'titel' => 'In 1 bis 3 Monaten', 'zeichen' => 'zeit3' ],
										'erstmal_orientierung' => [ 'titel' => 'Erst mal orientieren', 'zeichen' => 'zeit4' ],
									], [ 'frage' => 'fp-frage-zeit', 'klasse' => 'fp-wahl--kachel' ] );
									?>
								</div>
								<div class="fp-schritt" data-fp-schritt="betrieb" data-fp-meldet="step_identity" hidden>
									<h3 class="fp-frage" id="fp-frage-betrieb" tabindex="-1">Welchen Betrieb prüfe ich?</h3>
									<?php
									hu_fahrplan_feld( 'company', 'Unternehmen', [ 'id' => 'mc-company', 'pflicht' => 'Bitte Unternehmen angeben.', 'attr' => [ 'autocomplete' => 'organization', 'minlength' => '2', 'data-fp-zeige' => '' ] ] );
									hu_fahrplan_feld( 'postal_code', 'Firmen-PLZ', [ 'id' => 'mc-postal-code', 'pflicht' => 'Bitte die Firmen-PLZ angeben.', 'hilfe' => 'Für den Wettbewerb in Ihrer Region.', 'attr' => [ 'autocomplete' => 'postal-code', 'inputmode' => 'numeric', 'pattern' => '[0-9]{4,5}', 'maxlength' => '5' ] ] );
									?>
								</div>
								<div class="fp-schritt" data-fp-schritt="kontakt" hidden>
									<h3 class="fp-frage" id="fp-frage-kontakt" tabindex="-1">Wohin darf ich den Befund schicken?</h3>
									<?php
									$marketcheck_roles = [ 'Geschäftsführung / Inhaber', 'Vertriebsleitung', 'Marketing / Web-Verantwortung', 'Andere' ];
									hu_fahrplan_feld( 'email', 'E-Mail', [ 'id' => 'mc-email', 'typ' => 'email', 'pflicht' => 'Bitte eine gültige E-Mail-Adresse angeben.', 'attr' => [ 'autocomplete' => 'email', 'inputmode' => 'email', 'data-fp-zeige' => '' ] ] );
									hu_fahrplan_feld( 'name', 'Ihr Name', [ 'id' => 'mc-name', 'pflicht' => 'Bitte Ihren Namen angeben.', 'attr' => [ 'autocomplete' => 'name', 'minlength' => '2' ] ] );
									hu_fahrplan_feld( 'position', 'Ihre Rolle', [ 'id' => 'mc-position', 'typ' => 'select', 'optionen' => array_combine( $marketcheck_roles, $marketcheck_roles ), 'pflicht' => 'Bitte Ihre Rolle wählen.' ] );
									hu_fahrplan_einwilligung( 'consent_privacy', sprintf( 'Ich akzeptiere die <a href="%s">Datenschutzhinweise</a> und möchte zu meiner Anfrage kontaktiert werden.', esc_url( $privacy_url ) ), 'accepted' );
									?>
								</div>
								<?php hu_fahrplan_knoepfe( 'Marktcheck anfragen' ); ?>
							</form>
							<?php
							hu_fahrplan_danke( [
								'frist'       => 'Ihr Befund',
								'termin'      => home_url( '/case-study-solar-leadgenerierung/' ),
								'termin_text' => 'Bis dahin:',
								'termin_link' => 'So lief es bei einem anderen Betrieb',
							] );
							?>
							<noscript><p class="fp-ohne-skript">Ohne JavaScript sendet der Marktcheck nicht. Schreiben Sie mir über das <a href="<?php echo esc_url( $contact_url ); ?>" data-track-action="cta_strecke_marktcheck_fallback_kontakt" data-track-category="lead_gen" data-track-section="marktcheck" data-track-funnel-stage="intake_open">Kontaktformular</a> oder an <?php echo esc_html( $contact_email ); ?>.</p></noscript>
						</div>
						</div>
					</div>

					<div class="mc-befund">
						<h3>Das steht im Befund</h3>
						<ul>
							<?php foreach ( $report_items as $report_item ) : ?>
								<li><?php echo esc_html( $report_item ); ?></li>
							<?php endforeach; ?>
						</ul>
						<p><?php echo esc_html( sprintf( '%d kurze Schritte, etwa %d Minuten.', $marketcheck_visible_steps, $marketcheck_mins ) ); ?> Ihre Angaben liest <a class="textlink" href="<?php echo esc_url( $about_url ); ?>" data-track-action="cta_strecke_marktcheck_to_about" data-track-category="trust" data-track-section="marktcheck">Haşim Üner</a> persönlich.</p>
					</div>
				</div>
			</div>
		</section>

		<!-- ════════ 05 Freiwillige Vertiefung ════════ -->
		<section id="vertiefung">
			<div class="blatt reihe">
				<?php $render_chapter( $chapter_by_id['vertiefung'] ); ?>
				<div class="voll">
					<h2 class="kopf leise" id="vertiefung-titel">Ablauf, Zahlen und Technik.</h2>
					<p class="vorspann klein">Öffnen Sie die Details, die Sie für Ihre Entscheidung brauchen.</p>
					<div class="solar-vertiefungen">
						<details class="solar-vertiefung" data-solar-disclosure>
							<summary><span>Wie arbeitet das System – und rechnet es sich?<small>Ablaufmodell und Vergleich mit Ihren Zahlen</small></span><span class="solar-detail-plus" aria-hidden="true">+</span></summary>
							<div class="solar-vertiefung-inhalt">
		<!-- ════════ 01 Die Strecke ════════ -->
		<section id="strecke">
			<div class="solar-detail-block">
				<div class="voll">
					<h3 class="kopf" id="strecke-titel">Vom Formular bis zum erfassten Auftrag.</h3>
					<p class="vorspann">Kundengewinnung beginnt vor dem Formular: Suchseite und Kampagne richten sich an passende Projekte im Zielgebiet. Das Formular erfasst Produkt, Objekt, Standort und Zeithorizont. Ihr Vertrieb bekommt den Kontext, ruft zurück und dokumentiert den nächsten Schritt. Die Modellrechnung darunter zeigt den Ablauf mit frei veränderbaren Annahmen.</p>

					<div class="streckenmodul tafel" id="modul" data-streckenmodul data-counts="<?php echo esc_attr( wp_json_encode( $module_counts ) ); ?>">
						<div class="modul-kopf"><h3>Wo der Unterschied entsteht.</h3><span class="mono">Modellrechnung · ein Punkt = eine Anfrage</span></div>
						<div class="modul-buehne" data-module-stage>
							<?php
							$module_layouts = [
								'wide' => [ 'w' => 1000, 'h' => 400, 'xs' => [ 100, 280, 460, 640, 820 ], 'a' => 110, 'b' => 296, 'r' => 4.6, 'spread' => 26, 'fall' => 40 ],
								'narrow' => [ 'w' => 520, 'h' => 470, 'xs' => [ 40, 135, 230, 325, 420 ], 'a' => 95, 'b' => 330, 'r' => 6.5, 'spread' => 30, 'fall' => 46 ],
							];
							?>
							<?php foreach ( $module_layouts as $layout_name => $layout ) : ?>
								<svg class="modul-svg modul-svg--<?php echo esc_attr( $layout_name ); ?>" viewBox="0 0 <?php echo esc_attr( (string) $layout['w'] ); ?> <?php echo esc_attr( (string) $layout['h'] ); ?>" role="img" aria-label="Zwei Wege, ein Monatsbudget" aria-describedby="modul-<?php echo esc_attr( $layout_name ); ?>-desc" data-layout="<?php echo esc_attr( $layout_name ); ?>">
									<desc id="modul-<?php echo esc_attr( $layout_name ); ?>-desc">Weg A kauft <?php echo esc_html( (string) $module_counts['a'][0] ); ?> Anfragen. Daraus werden <?php echo esc_html( $format_numeric_orders( $module_a_orders ) ); ?> zu <?php echo esc_html( $format_eur( $module_a_cpo ) ); ?> je Auftrag. Weg B gewinnt rund <?php echo esc_html( (string) $module_counts['b'][0] ); ?> eigene Anfragen. Daraus werden <?php echo esc_html( $format_numeric_orders( $module_b_orders ) ); ?> zu <?php echo esc_html( $format_eur( $module_b_cpo ) ); ?> je Auftrag einschließlich anteiligem Aufbau und Hosting.</desc>
									<g class="modul-raster" aria-hidden="true">
										<?php foreach ( $layout['xs'] as $station_index => $x ) : ?>
											<line x1="<?php echo esc_attr( (string) $x ); ?>" x2="<?php echo esc_attr( (string) $x ); ?>" y1="<?php echo esc_attr( (string) ( $layout['a'] - 50 ) ); ?>" y2="<?php echo esc_attr( (string) ( $layout['b'] + 75 ) ); ?>" data-station="<?php echo esc_attr( (string) $station_index ); ?>" />
										<?php endforeach; ?>
										<line class="modul-linie modul-linie--a" x1="10" x2="<?php echo esc_attr( (string) ( $layout['w'] - 10 ) ); ?>" y1="<?php echo esc_attr( (string) $layout['a'] ); ?>" y2="<?php echo esc_attr( (string) $layout['a'] ); ?>" />
										<line class="modul-linie modul-linie--b" x1="10" x2="<?php echo esc_attr( (string) ( $layout['w'] - 10 ) ); ?>" y1="<?php echo esc_attr( (string) $layout['b'] ); ?>" y2="<?php echo esc_attr( (string) $layout['b'] ); ?>" />
									</g>
									<g class="modul-punkte" aria-hidden="true">
										<?php foreach ( [ 'a', 'b' ] as $way ) : ?>
											<?php for ( $dot = 0; $dot < $module_counts[ $way ][0]; $dot++ ) : ?>
												<?php
											$last = 4;
											for ( $station = 1; $station < 5; $station++ ) {
												if ( $dot >= $module_counts[ $way ][ $station ] ) {
													$last = $station - 1;
													break;
												}
											}
											$dot_y = $layout[ $way ] + ( ( $dot * 17 ) % ( $layout['spread'] * 2 ) ) - $layout['spread'] + ( $last < 4 ? $layout['fall'] : 0 );
											$dot_x = $layout['xs'][ $last ] + ( $dot % 7 - 3 ) * 3;
												?>
												<circle class="modul-punkt modul-punkt--<?php echo esc_attr( $way ); ?>" r="<?php echo esc_attr( (string) $layout['r'] ); ?>" cx="<?php echo esc_attr( (string) $dot_x ); ?>" cy="<?php echo esc_attr( (string) $dot_y ); ?>" data-way="<?php echo esc_attr( $way ); ?>" data-last="<?php echo esc_attr( (string) $last ); ?>" data-index="<?php echo esc_attr( (string) $dot ); ?>" />
											<?php endfor; ?>
										<?php endforeach; ?>
									</g>
								</svg>
							<?php endforeach; ?>
							<div class="modul-labels" aria-hidden="true">
								<?php foreach ( [ 'a' => sprintf( 'Weg A · %d Anfragen gekauft', $module_counts['a'][0] ), 'b' => sprintf( 'Weg B · %d eigene Anfragen', $module_counts['b'][0] ) ] as $way => $label ) : ?>
									<div class="modul-labels-row modul-labels-row--<?php echo esc_attr( $way ); ?>">
										<span class="modul-way mono"><?php echo esc_html( $label ); ?></span>
										<div class="modul-counts">
											<?php foreach ( $module_counts[ $way ] as $count ) : ?><span class="modul-count"><?php echo esc_html( (string) $count ); ?></span><?php endforeach; ?>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
						<div class="modul-ende">
							<div><span class="mono">Weg A · Anfragen einkaufen</span><b><?php echo esc_html( $format_eur( $module_a_cpo ) ); ?></b><small>je Auftrag · <?php echo esc_html( $format_numeric_orders( $module_a_orders ) ); ?> im Monat</small></div>
							<div class="modul-ende-b"><span class="mono">Weg B · Eigene Strecke</span><b><?php echo esc_html( $format_eur( $module_b_cpo ) ); ?></b><small>je Auftrag · <?php echo esc_html( $format_numeric_orders( $module_b_orders ) ); ?> · inkl. Aufbau/<?php echo esc_html( (string) $calc_months ); ?> Mon. und Hosting</small></div>
						</div>
						<div class="modul-tabs" role="tablist" aria-label="Stationen einer Anfrage">
							<?php foreach ( $module_stations as $station_index => $station ) : ?>
								<button type="button" role="tab" id="modul-tab-<?php echo esc_attr( (string) $station_index ); ?>" aria-label="<?php echo esc_attr( sprintf( '%02d · %s', $station_index + 1, $station['name'] ) ); ?>" aria-controls="modul-panel" aria-selected="<?php echo 0 === $station_index ? 'true' : 'false'; ?>" tabindex="<?php echo 0 === $station_index ? '0' : '-1'; ?>" data-name="<?php echo esc_attr( $station['name'] ); ?>" data-built="<?php echo esc_attr( $station['built'] ); ?>" data-a="<?php echo esc_attr( $station['a'] ); ?>" data-b="<?php echo esc_attr( $station['b'] ); ?>">
									<span class="mono"><?php echo esc_html( sprintf( '%02d', $station_index + 1 ) ); ?></span>
									<span class="modul-tab-name"><?php echo esc_html( $station['name'] ); ?></span>
								</button>
							<?php endforeach; ?>
						</div>
						<div class="modul-panel" id="modul-panel" role="tabpanel" aria-labelledby="modul-tab-0" aria-live="polite">
							<p class="modul-panel-name">01 · <?php echo esc_html( $module_stations[0]['name'] ); ?></p>
							<div><span class="mono">Was gebaut wird</span><p data-module-copy="built"><?php echo esc_html( $module_stations[0]['built'] ); ?></p></div>
							<div><span class="mono">Weg A · Einkauf</span><p data-module-copy="a"><?php echo esc_html( $module_stations[0]['a'] ); ?></p></div>
							<div><span class="mono">Weg B · Eigene Strecke</span><p data-module-copy="b"><?php echo esc_html( $module_stations[0]['b'] ); ?></p></div>
						</div>
						<div class="modul-leiste">
							<p>Anfang und Ende gerechnet wie im Rechner unten. Die Zwischenstufen sind schematisch und zeigen, wo verloren wird, nicht wie viel.</p>
							<button class="modul-replay" type="button">Noch einmal abspielen</button>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- ════════ 02 Die Rechnung ════════ -->
		<section id="rechnung">
			<div class="solar-detail-block">
				<div class="voll">
					<h3 class="kopf" id="rechnung-titel">Was kostet Sie ein gewonnener Auftrag?</h3>
					<p class="vorspann">Rechnen Sie beide Wege mit denselben Bezugsgrößen. Anfragekosten, Abschlussquote und laufender Aufwand müssen zusammenpassen. Die vorbelegten Werte sind ein Rechenbeispiel, keine Prognose.</p>

					<div class="rechenblatt"
						data-strecke-rechner
						data-aufbau="<?php echo esc_attr( (string) $calc_build ); ?>"
						data-monate="<?php echo esc_attr( (string) $calc_months ); ?>"
						data-hosting="<?php echo esc_attr( (string) $calc_hosting ); ?>">

						<div class="weg">
							<span class="mono">Weg A · Anfragen einkaufen</span>

							<div class="eingabe">
								<label for="strecke-a1">Gekaufte Anfragen pro Monat</label>
								<span class="feld">
									<input id="strecke-a1" data-feld="a1" type="number" inputmode="numeric" min="0" max="500" step="1" value="<?php echo esc_attr( (string) $calc_defaults['a1'] ); ?>">
									<span class="einheit">Stk</span>
								</span>
							</div>
							<div class="eingabe">
								<label for="strecke-a2">Preis pro Anfrage</label>
								<span class="feld">
									<input id="strecke-a2" data-feld="a2" type="number" inputmode="numeric" min="0" max="1000" step="1" value="<?php echo esc_attr( (string) $calc_defaults['a2'] ); ?>">
									<span class="einheit">€</span>
								</span>
							</div>
							<div class="eingabe">
								<label for="strecke-a3">Abschlussquote auf diese Anfragen</label>
								<span class="feld">
									<input id="strecke-a3" data-feld="a3" type="number" inputmode="decimal" min="0" max="100" step="0.5" value="<?php echo esc_attr( (string) $calc_defaults['a3'] ); ?>">
									<span class="einheit">%</span>
								</span>
							</div>

							<div class="summe" aria-live="polite">
								<div class="z"><span>Einkauf pro Monat</span><b data-ausgabe="oA1">–</b></div>
								<div class="z"><span>Aufträge pro Monat</span><b data-ausgabe="oA2">–</b></div>
								<div class="haupt">
									<span class="k">Kosten je gewonnener Auftrag</span>
									<span class="w" data-ausgabe="oA3">–</span>
								</div>
							</div>
							<p class="quote-hinweis">Tragen Sie Ihre tatsächlich gemessene Abschlussquote ein. Geteilte und exklusive Portal-Kontakte können sich in Preis und Qualität unterscheiden.</p>
						</div>

						<div class="weg b">
							<span class="mono">Weg B · Eigene Strecke</span>

							<div class="eingabe">
								<label for="strecke-b1">Werbebudget pro Monat</label>
								<span class="feld">
									<input id="strecke-b1" data-feld="b1" type="number" inputmode="numeric" min="0" max="50000" step="100" value="<?php echo esc_attr( (string) $calc_defaults['b1'] ); ?>">
									<span class="einheit">€</span>
								</span>
							</div>
							<div class="eingabe">
								<label for="strecke-b2">Kosten pro Anfrage, die Sie ansetzen</label>
								<span class="feld">
									<input id="strecke-b2" data-feld="b2" type="number" inputmode="numeric" min="1" max="1000" step="1" value="<?php echo esc_attr( (string) $calc_defaults['b2'] ); ?>">
									<span class="einheit">€</span>
								</span>
							</div>
							<div class="eingabe">
								<label for="strecke-b3">Abschlussquote auf vorqualifizierte Anfragen</label>
								<span class="feld">
									<input id="strecke-b3" data-feld="b3" type="number" inputmode="decimal" min="0" max="100" step="0.5" value="<?php echo esc_attr( (string) $calc_defaults['b3'] ); ?>">
									<span class="einheit">%</span>
								</span>
							</div>

							<div class="summe" aria-live="polite">
								<div class="z"><span>Budget + Aufbau/<?php echo esc_html( (string) $calc_months ); ?> Mon. + Hosting</span><b data-ausgabe="oB1">–</b></div>
								<div class="z"><span>Aufträge pro Monat</span><b data-ausgabe="oB2">–</b></div>
								<div class="haupt">
									<span class="k">Kosten je gewonnener Auftrag</span>
									<span class="w" data-ausgabe="oB3">–</span>
								</div>
							</div>
						</div>
						<figure class="auftragsbalken" aria-label="Kosten je gewonnener Auftrag im gemeinsamen Maßstab">
							<figcaption class="mono">Kosten je gewonnener Auftrag</figcaption>
							<?php foreach ( [ 'A', 'B' ] as $bar_way ) : ?>
								<div class="balken-zeile" data-balken="<?php echo esc_attr( $bar_way ); ?>">
									<span class="mono">Weg <?php echo esc_html( $bar_way ); ?></span>
									<div class="balken-spur">
										<span class="balken-flaeche"></span>
										<span class="balken-wert"><b>–</b></span>
									</div>
								</div>
							<?php endforeach; ?>
						</figure>
					</div>

					<p class="fuss">
						<b>Enthalten:</b> In Weg B sind <?php echo esc_html( $foundation_price ); ?> Aufbau auf
						<?php echo esc_html( (string) $calc_months ); ?> Monate verteilt, rund
						<?php echo esc_html( $hosting_price ); ?> Hosting monatlich und Ihr Werbebudget.
						Vertriebszeit und laufende Betreuung sind nicht eingerechnet.
						Voreingestellt sind <?php echo esc_html( $calc_cpl_display ); ?> pro Anfrage und
						<?php echo esc_html( $calc_quote_display ); ?> Abschlussquote als Rechenannahme. Das ist kein gemessener Gesamtpreis pro Auftrag aus dem Referenzfall.
						Kosten und Quote müssen sich auf dieselbe Leadmenge beziehen.
					</p>
				</div>
			</div>
		</section>

							</div>
						</details>
						<details class="solar-vertiefung" data-solar-disclosure id="gewerbe">
							<summary><span>Gewerbe-PV: Projekte vor dem Termin prüfen<small>Hallendach, Speicher und PPA mit längeren Entscheidungswegen</small></span><span class="solar-detail-plus" aria-hidden="true">+</span></summary>
							<div class="solar-vertiefung-inhalt"><div class="solar-detail-block solar-fragen-liste">
								<?php foreach ( $gewerbe_criteria as $item ) : ?>
								<article><h3><?php echo esc_html( $item['t'] ); ?></h3><p><?php echo esc_html( $item['s'] ); ?></p></article>
								<?php endforeach; ?>
							</div></div>
						</details>
						<details class="solar-vertiefung" data-solar-disclosure id="aufbau">
							<summary><span>Wie wird Ihr Anfrageweg aufgebaut?<small>Vom Marktcheck bis zur geprüften Übergabe</small></span><span class="solar-detail-plus" aria-hidden="true">+</span></summary>
							<div class="solar-vertiefung-inhalt"><div class="solar-detail-block solar-fragen-liste">
								<?php foreach ( $implementation_steps as $step ) : ?>
								<article><h3><?php echo esc_html( $step['t'] ); ?></h3><p><?php echo esc_html( $step['s'] ); ?></p></article>
								<?php endforeach; ?>
							</div></div>
						</details>
						<details class="solar-vertiefung" data-solar-disclosure>
							<summary><span>Technische Fragen und passende Vertiefungen<small>Website, Tracking, Kosten und bestehende Fachseiten</small></span><span class="solar-detail-plus" aria-hidden="true">+</span></summary>
							<div class="solar-vertiefung-inhalt">
		<section id="fragen">
			<div class="solar-detail-block">
				<h3 class="kopf" id="fragen-titel">Fragen zur bestehenden Website und zur Messung.</h3>
				<div class="solar-fragen-liste">
					<?php foreach ( $faq_items as $faq_item ) : ?>
						<article>
							<h4 id="<?php echo esc_attr( $faq_item['id'] ); ?>"><?php echo esc_html( $faq_item['q'] ); ?></h4>
							<p><span class="erst"><?php echo esc_html( $faq_item['lead'] ); ?></span> <?php echo esc_html( $faq_item['rest'] ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<!-- ════════ 08 Verweise ════════ -->
		<section id="verweise">
			<div class="solar-detail-block">
				<div class="voll">
					<h3 class="kopf" id="verweise-titel">Die passende Fachseite für Ihre nächste Frage.</h3>


					<div class="verweise">
						<?php foreach ( $references as $reference_index => $reference ) : ?>
							<a href="<?php echo esc_url( $reference['url'] ); ?>"
								data-track-action="link_strecke_vertiefung"
								data-track-category="internal_link"
								data-track-section="verweise"
							>
								<span class="i" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $reference_index + 1 ) ); ?></span>
								<span class="f"><?php echo esc_html( $reference['f'] ); ?></span>
								<span class="z"><?php echo esc_html( $reference['z'] ); ?></span>
								<span class="p" aria-hidden="true">→</span>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</section>

							</div>
						</details>
					</div>
				</div>
			</div>
		</section>

		<!-- ════════ Abschluss ════════ -->
		<div class="abschluss">
			<div class="blatt">
				<div class="tafel reihe">
					<div class="haupt breit">
						<h2 id="abschluss">Erst prüfen. Dann investieren.</h2>
						<p class="aufriss">Der Marktcheck klärt schriftlich, ob ein eigener Anfrageweg zu Projektwert, Region und Vertrieb Ihres Betriebs passt. Wenn nicht, sage ich das genauso klar.</p>
						<div class="ausgang">
							<a class="tun" href="#marktcheck"
								data-track-action="cta_strecke_abschluss_to_marktcheck"
								data-track-category="lead_gen"
								data-track-section="abschluss"
							>Marktcheck anfragen · <?php echo esc_html( $marketcheck_price ); ?> <span class="pf" aria-hidden="true">→</span></a>
							<a class="hero-nebenweg" href="<?php echo esc_url( $sofortkontakt_url ); ?>"
								data-track-action="cta_strecke_abschluss_to_sofortkontakt"
								data-track-category="lead_gen"
								data-track-section="abschluss"
							>Bestehende Leads schneller bearbeiten? Sofortkontakt →</a>
						</div>
					</div>
					<div class="marg">
						<div class="protokoll">
							<?php foreach ( $protocol_rows as $protocol_row ) : ?>
								<div class="z">
									<span><?php echo esc_html( $protocol_row['k'] ); ?></span>
									<b><?php echo esc_html( $protocol_row['v'] ); ?></b>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>

<?php foreach ( $schema_blocks as $schema_block ) : ?>
	<script type="application/ld+json"><?php echo wp_json_encode( $schema_block, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
<?php endforeach; ?>

<?php get_footer(); ?>
