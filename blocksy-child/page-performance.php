<?php
/**
 * Template Name: Performance Marketing
 * Description: Google Ads Betreuung zum festen Monatspreis, mit geprüfter Messung vor dem Start.
 *
 * Query-Owner für „google ads freelancer“ und „google ads betreuung“
 * (docs/seo/query-ownership.csv). Verkauft Aufbau und Betreuung von Google Ads
 * und Meta; Messung und Landingpage stehen als mögliche Startkosten dabei.
 * Agenturen gehen über einen eigenen Verweis zu White-Label.
 *
 * Gutachten-System aus system.css, Bausteine aus landingpage-offer.css (lp-),
 * Delta in assets/css/performance.css (perf-). Beträge kommen aus
 * pricing-canon.php, die Antwortzeit aus hu_response_promise(), Fallzahlen aus
 * hu_e3_canon(). Titel, Meta und Fragen liefert
 * nexus_get_service_cluster_page_data(), das FAQPage-Schema liest dieselbe
 * Quelle; das Service-Schema steht in inc/org-schema.php.
 *
 * Die Route wird über nexus_get_service_cluster_route_templates() unabhängig von
 * der Template-Zuordnung in der Datenbank auf diese Datei gelegt.
 *
 * Primärer CTA: Projektanfrage im Kontaktfokus kampagnen. Kein eigenes Formular.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'body_class',
	static function ( $classes ) {
		$classes[] = 'hu-wayfinding-active';
		$classes[] = 'hu-performance-page';
		return array_values( array_unique( $classes ) );
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( function_exists( 'hu_enqueue_css' ) ) {
			hu_enqueue_css( 'hu-navigation-ecosystem', 'navigation-ecosystem.css', [ 'nexus-system-css' ] );
		}

		if ( function_exists( 'hu_enqueue_js' ) ) {
			hu_enqueue_js( 'hu-navigation-ecosystem', 'navigation-ecosystem.js', [] );
		}
	},
	90
);

add_action(
	'wp_body_open',
	static function () {
		?>
		<nav class="hu-wayfinding-breadcrumb" aria-label="Breadcrumb" data-track-section="breadcrumb">
			<ol>
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" data-track-action="breadcrumb_home" data-track-category="navigation">Startseite</a></li>
				<li><span aria-current="page">Google Ads Betreuung</span></li>
			</ol>
		</nav>
		<?php
	},
	30
);

// Betrag und Einheit bleiben in einer Zeile.
$fest = static function ( $value ) {
	return str_replace( [ ' €', ' %' ], [ "\u{00A0}€", "\u{00A0}%" ], (string) $value );
};

$routes         = hu_get_commercial_route_map();
$portrait       = get_stylesheet_directory_uri() . '/assets/img/hasim-portrait-office-440x550.webp';
$contact_url    = hu_get_contact_intake_url( 'project', 'kampagnen' );
$whitelabel_url = $routes['whitelabel'];
$wl_task_url    = add_query_arg( [ 'type' => 'whitelabel', 'case' => 'aufgabe' ], $whitelabel_url ) . '#aufgabe';

$campaign    = array_map( $fest, hu_campaign_prices() );
$price_parts = preg_split( '/[\s\x{00A0}]+/u', $campaign['care_one'], 2 );

$e3_canon   = hu_e3_canon();
$case_label = $e3_canon['case_label_accusative'] ?? HU_E3_CASE_LABEL_ACCUSATIVE;
$cpl_before = $e3_canon['metrics']['cpl_before'];
$cpl_after  = $e3_canon['metrics']['cpl_after'];
$cpl_share  = round( 100 * $cpl_after['value'] / $cpl_before['value'], 2 );

$page      = nexus_get_service_cluster_page( 'performance-marketing' );
$faq_items = $page['faq_items'] ?? [];

// Erfundenes Beispiel: Suchbegriff, Absicht, behalten oder ausschließen.
$search_terms = [
	[ 'gewerbehalle bauen lassen', 'sucht einen Anbieter', true ],
	[ 'hallenbau jobs', 'sucht Arbeit', false ],
	[ 'stahlhalle angebot gewerbe', 'vergleicht Preise', true ],
	[ 'halle selber bauen anleitung', 'baut selbst', false ],
	[ 'carport bausatz', 'sucht ein anderes Produkt', false ],
];

$causes = [
	[ 'Das Falsche zählt.', 'Newsletter-Anmeldung, Bewerbung und Projektanfrage werden gleich gezählt.' ],
	[ 'Die falschen Leute klicken.', 'Jobsuchende und Selbermacher klicken mit. Niemand sieht nach und schließt ihre Suchbegriffe aus.' ],
	[ 'Die Seite passt nicht zur Anzeige.', 'Die Anzeige nennt ein Angebot, der Klick landet auf der Startseite.' ],
];

$scope = [
	[ 'Jede Woche Kontrolle', 'Suchbegriffe, Gebote, Budget, abgelehnte Anzeigen und ob die Messung noch läuft.' ],
	[ 'Ein Anzeigentest', 'Jeden Monat einer je Kanal. Was besser läuft, bleibt.' ],
	[ 'Bericht auf einer Seite', 'Was die Werbung gekostet und gebracht hat, mit höchstens drei Entscheidungen.' ],
	[ '30 Minuten Gespräch', 'Wir gehen durch, welche Anfragen zu Ihnen passen.' ],
];

$prices = [
	[ 'Aufbau je Kanal, einmalig', 'ein Angebot, eine Zielregion, bis zu zwei Kampagnen', $campaign['setup'] ],
	[ 'Google Ads oder Meta', '', $campaign['care_one'] . ' im Monat' ],
	[ 'Google Ads und Meta', '', $campaign['care_two'] . ' im Monat' ],
];

$stations = [
	[ 'Zuerst', 'Testanfrage', 'Ich prüfe Zugänge, Messung und Zielseite. Kommt die Testanfrage nicht an, startet keine Kampagne.' ],
	[ 'Bis Tag 30', 'Aufbauen und starten', 'Ich baue die Kampagnen auf und schalte sie frei. Unpassende Suchbegriffe schließe ich aus.' ],
	[ 'Tag 31 bis 60', 'Testen', 'Wir sehen, welche Anzeigen Anfragen bringen, die zu Ihnen passen.' ],
	[ 'Tag 61 bis 90', 'Entscheiden', 'Das Budget geht dorthin, wo passende Anfragen entstehen. Danach: ausbauen, ändern oder beenden.' ],
];

$needs = [
	'Werbekonten auf Ihren Namen',
	'Fotos und eine feste Ansprechperson',
	'einmal pro Woche eine kurze Rückmeldung, welche Anfragen passen',
];

// Posten der Startkosten: Name, Betrag, Ziel, Track-Name.
$item_setup    = [ 'Aufbau', $campaign['setup'], '', '' ];
$item_landing  = [ 'Landingpage', $fest( hu_landingpage_price() ), $routes['landingpage'], 'perf_to_landingpage_offer' ];
$item_tracking = [ 'Conversion-Tracking', $fest( hu_tracking_price( 'measurement', 'setup' ) ), $routes['tracking_setup'], 'perf_to_tracking_setup' ];
$item_server   = [ 'Server-Side mit Meta', $fest( hu_tracking_price( 'pro', 'setup' ) ), $routes['tracking_b2b'], 'perf_to_server_side' ];
$start_rows    = [
	[ 'Messung und Zielseite stimmen', [ [ 'nur Aufbau', '', '', '' ] ], $campaign['setup'] ],
	[ 'Google Ads, beides fehlt', [ $item_tracking, $item_landing, $item_setup ], $campaign['start_google'] ],
	[ 'Meta, beides fehlt', [ $item_server, $item_landing, $item_setup ], $campaign['start_meta'] ],
];

$comparison_columns = [ 'Selbst', 'Agentur', 'Mit mir' ];
$comparison         = [
	'Im Konto arbeitet'     => [ 'Sie oder Ihr Team', 'ein Team, Ansprechpartner können wechseln', 'ich selbst, jede Woche' ],
	'Messung und Zielseite' => [ 'lösen Sie selbst', 'je nach Agentur', 'baue ich selbst, zum Festpreis' ],
	'Kosten'                => [ 'Ihre Zeit', 'Monatshonorar, teils mit Anteil am Budget', 'ein fester Monatspreis' ],
	'Passt, wenn'           => [ 'Sie jede Woche Zeit für das Konto haben', 'Sie viele Kanäle, Videos oder mehrere Länder brauchen', 'Sie Anfragen für ein klares Angebot suchen' ],
];

get_header();
?>

<div id="performance-content" class="doku lp-offer-page perf-page" data-track-page="performance_marketing">
	<header class="kopfteil lp-kopf" data-track-section="perf_hero">
		<div class="blatt">
			<div class="lp-kopf__text">
				<p class="gegenstand">Google Ads Betreuung für Unternehmen</p>
				<h1>Google Ads Freelancer für Anfragen, die zu Ihnen passen.</h1>
				<p class="lp-lead">Ich baue Ihre Kampagnen auf und betreue sie jede Woche selbst. Vorher schicke ich eine Testanfrage durch Anzeige, Seite und Messung. Kommt sie nicht bei Ihnen an, startet keine Werbung.</p>
				<p class="perf-preiszeile"><b><?php echo esc_html( $campaign['care_one'] ); ?> im Monat netto.</b> Monatlich kündbar. Aufbau einmalig <?php echo esc_html( $campaign['setup'] ); ?>.</p>
				<div class="ausgang">
					<a class="tun" href="<?php echo esc_url( $contact_url ); ?>" data-track-action="cta_perf_hero_project" data-track-category="lead_gen" data-track-section="perf_hero">Betreuung anfragen <span class="pf" aria-hidden="true">→</span></a>
					<a class="tun still" href="#betreuung" data-track-action="perf_hero_to_scope" data-track-category="navigation" data-track-section="perf_hero">Umfang und Preis ansehen</a>
				</div>
				<p class="lp-klein perf-startzeile">Fehlen Messung oder Landingpage, kommen sie einmalig dazu. <a class="satzlink" href="#start" data-track-action="perf_hero_to_start" data-track-category="navigation" data-track-section="perf_hero">Was der Start kostet</a></p>
			</div>
			<figure class="perf-konto tafel" aria-labelledby="perf-konto-titel">
				<figcaption id="perf-konto-titel">Jede Woche im Konto: Wer hat geklickt?</figcaption>
				<ul role="list">
					<?php foreach ( $search_terms as $term ) : ?>
					<li class="<?php echo $term[2] ? 'ist-drin' : 'ist-raus'; ?>">
						<p><b><?php echo esc_html( $term[0] ); ?></b><span><?php echo esc_html( $term[1] ); ?></span></p>
						<span class="perf-konto__urteil"><?php echo $term[2] ? 'Behalten' : 'Ausschließen'; ?></span>
					</li>
					<?php endforeach; ?>
				</ul>
				<p class="lp-klein">Erfundenes Beispiel. So bleibt mehr Budget für Menschen, die ein Angebot suchen.</p>
				<div class="perf-konto__person">
					<img src="<?php echo esc_url( $portrait ); ?>" alt="" width="440" height="550" decoding="async">
					<p><b>Haşim Üner</b><span>arbeitet selbst in Ihrem Konto</span></p>
				</div>
			</figure>
		</div>
	</header>

	<section class="lp-zone" id="diagnose" data-track-section="perf_diagnosis">
		<div class="blatt">
			<div class="lp-paar perf-oben">
				<h2>Die Kampagne wird besser. Nur in die falsche Richtung.</h2>
				<p class="lp-lead">Google bringt Ihnen mehr von dem, was als Erfolg gemeldet wird. Zählt eine Newsletter-Anmeldung so viel wie eine Projektanfrage, kauft Ihr Budget die billigeren Kontakte ein. Mehr Budget verstärkt den Fehler.</p>
			</div>
			<ul class="perf-spalten" role="list">
				<?php foreach ( $causes as $item ) : ?>
				<li><h3><?php echo esc_html( $item[0] ); ?></h3><p><?php echo esc_html( $item[1] ); ?></p></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section id="beleg" data-track-section="perf_proof">
		<div class="blatt lp-paar lp-paar--mittig">
			<div>
				<h2>Eine eigene Anfrage für <?php echo esc_html( $fest( $cpl_after['display'] ) ); ?> Werbung</h2>
				<p class="lp-lead">Für einen <?php echo esc_html( $case_label ); ?> habe ich Kampagnen, Landingpages, Messung und CRM verbunden. Für eine gekaufte Portal-Anfrage zahlte er vorher <?php echo esc_html( $fest( $cpl_before['display'] ) ); ?>.</p>
				<p class="lp-klein">Die Kampagnen liefen bei Meta und Google. <?php echo esc_html( $fest( $cpl_after['display'] ) ); ?> ist ein erreichter Wert, kein Durchschnitt. Aufbau und Betreuung kamen als Kosten hinzu. Eine Prognose für Ihr Unternehmen ist das nicht.</p>
				<p class="perf-verweise">
					<a class="textlink" href="<?php echo esc_url( $e3_canon['url'] ); ?>" data-track-action="perf_proof_case" data-track-category="proof" data-track-section="perf_proof">Fallstudie mit Methodik lesen</a>
					<a class="textlink" href="<?php echo esc_url( $routes['references'] ); ?>" data-track-action="perf_proof_references" data-track-category="proof" data-track-section="perf_proof">Weitere Projekte</a>
					<a class="textlink" href="<?php echo esc_url( $routes['meta_ads_solar'] ); ?>" data-track-action="perf_proof_meta_ads_solar" data-track-category="navigation" data-track-section="perf_proof">Meta-Kampagnen für PV-Betriebe</a>
				</p>
			</div>
			<div class="lp-balken" role="group" aria-label="Kosten pro Anfrage im Vergleich">
				<p class="lp-klein">Kosten pro Anfrage: Einkaufspreis im Portal gegen reine Werbekosten</p>
				<p><span>Über Portale eingekauft</span><b><?php echo esc_html( $fest( $cpl_before['display'] ) ); ?></b><i aria-hidden="true"></i></p>
				<p><span>Eigene Kampagne</span><b><?php echo esc_html( $fest( $cpl_after['display'] ) ); ?></b><i aria-hidden="true" style="--anteil: <?php echo esc_attr( (string) $cpl_share ); ?>%"></i></p>
			</div>
		</div>
	</section>

	<section class="tafel lp-dunkel" id="betreuung" data-track-section="perf_care">
		<div class="blatt">
			<h2>Das bekommen Sie jeden Monat</h2>
			<div class="lp-angebot">
				<ul class="lp-umfang" role="list">
					<?php foreach ( $scope as $item ) : ?>
					<li><h3><?php echo esc_html( $item[0] ); ?></h3><p><?php echo esc_html( $item[1] ); ?></p></li>
					<?php endforeach; ?>
				</ul>
				<div class="lp-preis">
					<p class="lp-preis__betrag"><?php echo esc_html( $price_parts[0] ); ?><small><?php echo esc_html( $price_parts[1] ?? '' ); ?></small></p>
					<p><b>im Monat netto für einen Kanal.</b> Monatlich kündbar.</p>
					<p>Eine Provision auf Ihr Werbebudget nehme ich nicht. So verdiene ich nichts daran, wenn Sie mehr ausgeben.</p>
					<a class="tun" href="<?php echo esc_url( $contact_url ); ?>" data-track-action="cta_perf_scope_project" data-track-category="lead_gen" data-track-section="perf_care">Betreuung anfragen <span class="pf" aria-hidden="true">→</span></a>
				</div>
			</div>
			<table class="lp-tabelle perf-preise">
				<thead><tr><th scope="col">Leistung</th><th scope="col">Preis netto</th></tr></thead>
				<tbody>
					<?php foreach ( $prices as $row ) : ?>
					<tr><th scope="row"><?php echo esc_html( $row[0] ); ?><?php if ( '' !== $row[1] ) : ?> <small>(<?php echo esc_html( $row[1] ); ?>)</small><?php endif; ?></th><td class="lp-tabelle__preis" data-l="Preis netto"><?php echo esc_html( $row[2] ); ?></td></tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			<p class="lp-lead perf-hinweis">Das Werbebudget zahlen Sie direkt an Google oder Meta, empfohlen ab <?php echo esc_html( $campaign['min_budget'] ); ?> im Monat je Kanal. Nicht enthalten: Videos, Werbung auf Marktplätzen und weitere Kampagnen. Mehr Umfang bekommt vorher einen eigenen Preis.</p>
		</div>
	</section>

	<section class="lp-zone" id="start" data-track-section="perf_start">
		<div class="blatt">
			<div class="lp-paar perf-oben">
				<h2 id="perf-start-titel">Was der Start kostet</h2>
				<p class="lp-lead">Vor dem Start prüfe ich, was schon da ist. Sie zahlen nur, was fehlt.</p>
			</div>
			<table class="lp-tabelle perf-start" aria-labelledby="perf-start-titel">
				<thead><tr><th scope="col">Ausgangslage</th><th scope="col">einmalig netto</th><th scope="col">danach</th></tr></thead>
				<tbody>
					<?php foreach ( $start_rows as $row ) : ?>
					<tr>
						<th scope="row"><?php echo esc_html( $row[0] ); ?>
							<span class="perf-posten">
								<?php foreach ( $row[1] as $item ) : ?>
								<span><?php if ( '' !== $item[2] ) : ?><a class="satzlink" href="<?php echo esc_url( $item[2] ); ?>" data-track-action="<?php echo esc_attr( $item[3] ); ?>" data-track-category="navigation" data-track-section="perf_start"><?php echo esc_html( $item[0] ); ?></a><?php else : ?><?php echo esc_html( $item[0] ); ?><?php endif; ?> <?php echo esc_html( $item[1] ); ?></span>
								<?php endforeach; ?>
							</span>
						</th>
						<td class="lp-tabelle__preis" data-l="einmalig netto"><?php echo esc_html( $row[2] ); ?></td>
						<td data-l="danach"><?php echo esc_html( $campaign['care_one'] ); ?>/Monat</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			<p class="lp-klein perf-hinweis">Werbebudget und Hosting des Tracking-Servers kommen dazu. Den Tracking-Server betreue ich auf Wunsch weiter, mit eigenem Monatspreis.</p>
		</div>
	</section>

	<section id="ablauf" data-track-section="perf_order">
		<div class="blatt">
			<h2>Die ersten 90 Tage</h2>
			<p class="lp-lead perf-hinweis">Die 90 Tage zählen ab Auftrag. Fehlen Messung oder Landingpage, verschiebt sich der Start der Anzeigen.</p>
			<ol class="perf-order-list" role="list">
				<?php foreach ( $stations as $i => $station ) : ?>
				<li<?php echo 0 === $i ? ' class="ist-tor"' : ''; ?>><i class="perf-halt" aria-hidden="true"></i><p class="perf-zeit"><?php echo esc_html( $station[0] ); ?></p><h3><?php echo esc_html( $station[1] ); ?></h3><p><?php echo esc_html( $station[2] ); ?></p></li>
				<?php endforeach; ?>
			</ol>
			<div class="perf-mitbringen">
				<h3>Was ich von Ihnen brauche</h3>
				<ul role="list">
					<?php foreach ( $needs as $need ) : ?>
					<li><?php echo esc_html( $need ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</section>

	<section class="lp-zone" id="vergleich" data-track-section="perf_comparison">
		<div class="blatt">
			<h2 id="perf-vergleich-titel">Selbst machen, Agentur oder Freelancer</h2>
			<table class="lp-tabelle perf-vergleich" aria-labelledby="perf-vergleich-titel">
				<thead><tr><td></td><?php foreach ( $comparison_columns as $column ) : ?><th scope="col"><?php echo esc_html( $column ); ?></th><?php endforeach; ?></tr></thead>
				<tbody>
					<?php foreach ( $comparison as $label => $cells ) : ?>
					<tr><th scope="row"><?php echo esc_html( $label ); ?></th><?php foreach ( $cells as $i => $cell ) : ?><td data-l="<?php echo esc_attr( $comparison_columns[ $i ] ); ?>"><?php echo esc_html( $cell ); ?></td><?php endforeach; ?></tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			<div class="perf-wege">
				<p>Soll auch die Website jeden Monat weiterkommen? Dann passt die <a class="satzlink" href="<?php echo esc_url( $routes['online_marketing_freelancer'] ); ?>" data-track-action="perf_to_omf" data-track-category="navigation" data-track-section="perf_comparison">laufende Betreuung als Online Marketing Freelancer</a>.</p>
				<div>
					<p>Sie sind selbst Agentur? Messung und Landingpages setze ich unter Ihrem Namen um.</p>
					<p class="perf-verweise">
						<a class="textlink" href="<?php echo esc_url( $wl_task_url ); ?>" data-track-action="perf_to_whitelabel_task" data-track-category="lead_gen" data-track-section="perf_comparison">White-Label-Aufgabe beschreiben</a>
						<a class="textlink" href="<?php echo esc_url( $whitelabel_url ); ?>" data-track-action="perf_to_whitelabel" data-track-category="navigation" data-track-section="perf_comparison">So läuft White-Label ab</a>
					</p>
				</div>
			</div>
		</div>
	</section>

	<section id="fragen" data-track-section="perf_faq">
		<div class="blatt lp-paar lp-paar--person">
			<figure>
				<img src="<?php echo esc_url( $portrait ); ?>" alt="Haşim Üner" width="440" height="550" loading="lazy" decoding="async">
				<figcaption><b>Haşim Üner</b><br>WordPress-Entwickler, Pattensen bei Hannover</figcaption>
			</figure>
			<div>
				<h2>Häufige Fragen</h2>
				<div class="fragen">
					<?php // Dieselbe Quelle wie das FAQPage-Schema in inc/org-schema.php. ?>
					<?php foreach ( $faq_items as $item ) : ?>
					<details name="perf-faq"><summary data-track-action="faq_perf_open" data-track-label="<?php echo esc_attr( $item['key'] ); ?>" data-track-category="engagement" data-track-section="perf_faq"><?php echo esc_html( $item['question'] ); ?></summary><div class="huelle"><div><p class="antwort"><?php echo esc_html( $fest( $item['answer'] ) ); ?></p></div></div></details>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<section class="abschluss tafel lp-dunkel" id="anfrage" data-track-section="perf_close">
		<div class="blatt lp-paar">
			<h2>Was kostet Sie heute eine brauchbare Anfrage?</h2>
			<div>
				<p class="lp-lead">Schreiben Sie kurz, was Sie anbieten und wo Sie heute werben. Ich antworte <?php echo esc_html( hu_response_promise( 'window' ) ); ?> und sage Ihnen, welcher Schritt zuerst zählt. Auch dann, wenn er gegen mehr Budget spricht.</p>
				<div class="ausgang"><a class="tun" href="<?php echo esc_url( $contact_url ); ?>" data-track-action="cta_perf_close_project" data-track-category="lead_gen" data-track-section="perf_close">Betreuung anfragen <span class="pf" aria-hidden="true">→</span></a></div>
			</div>
		</div>
	</section>
</div>

<?php
get_footer();
