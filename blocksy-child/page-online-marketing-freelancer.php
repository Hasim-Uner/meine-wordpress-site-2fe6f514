<?php
/**
 * Template Name: Online Marketing Freelancer
 * Description: Laufende Betreuung von Website, Werbung und Messung zum festen Monatspreis.
 *
 * Query-Owner für „online marketing freelancer“ (docs/seo/query-ownership.csv).
 * Verkauft einen festen Leistungsumfang im Monat, keine Stunden.
 *
 * Gutachten-System aus system.css, Bausteine aus landingpage-offer.css (lp-),
 * Delta in assets/css/online-marketing-freelancer.css (omf-). Preise und
 * Laufzeit kommen aus pricing-canon.php, Antwortzeit aus hu_response_promise(),
 * Fallzahlen aus hu_e3_canon(). Fragen und FAQPage-Schema lesen
 * nexus_get_online_marketing_freelancer_faq_items(), das Service-Schema steht in
 * inc/org-schema.php, Title und Description in inc/seo-meta.php.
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
		return array_values( array_unique( $classes ) );
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( function_exists( 'hu_enqueue_css' ) ) {
			hu_enqueue_css( 'hu-navigation-ecosystem', 'navigation-ecosystem.css', [ 'nexus-system-css' ] );
			hu_enqueue_css( 'hu-landingpage-offer', 'landingpage-offer.css', [ 'nexus-system-css' ] );
			hu_enqueue_css( 'hu-online-marketing-freelancer', 'online-marketing-freelancer.css', [ 'hu-landingpage-offer' ] );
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
				<li><span aria-current="page">Online Marketing Freelancer</span></li>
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

$routes      = hu_get_commercial_route_map();
$images      = get_stylesheet_directory_uri() . '/assets/img/';
$contact_url = hu_get_contact_intake_url( 'project', 'kampagnen' );
$perf_url    = home_url( '/performance-marketing/' );
$github_url  = 'https://github.com/Hasim-Uner/meine-wordpress-site-2fe6f514';
$psi_url     = 'https://pagespeed.web.dev/analysis?url=' . rawurlencode( $routes['online_marketing_freelancer'] );

$campaign    = array_map( $fest, hu_campaign_prices() );
$price       = $fest( hu_care_role_price() );
$price_parts = preg_split( '/[\s\x{00A0}]+/u', $price, 2 );
$price_one   = $fest( hu_care_role_price( 'one_channel' ) );
$block_price = $fest( hu_care_role_development_price() );
$term        = hu_pricing_count_word( hu_care_role_term_months() );

$e3_canon   = hu_e3_canon();
$case_label = $e3_canon['case_label_accusative'] ?? HU_E3_CASE_LABEL_ACCUSATIVE;
$cpl_before = $e3_canon['metrics']['cpl_before'];
$cpl_after  = $e3_canon['metrics']['cpl_after'];
$cpl_share  = round( 100 * $cpl_after['value'] / $cpl_before['value'], 2 );

$faq_items = nexus_get_online_marketing_freelancer_faq_items();

$month_plan = [ 'Schwerpunkt festlegen', 'Anzeigentest', 'Website weiterbauen', 'Testanfrage und Bericht' ];

$occasions = [
	[ 'Die Stelle bleibt offen.', 'Sie suchen seit Monaten jemanden für Website und Online-Marketing. In der Zwischenzeit bleibt die Arbeit liegen.' ],
	[ 'Die Agentur liefert Berichte, aber keine Antwort.', 'Sie zahlen für Kampagnen und wissen trotzdem nicht, welche Anzeige eine Anfrage gebracht hat.' ],
	[ 'Drei Dienstleister, keiner zuständig.', 'Einer baut die Website, einer schaltet Anzeigen, einer richtet die Messung ein. Für den Weg vom Klick bis zur Anfrage fühlt sich niemand verantwortlich.' ],
];

$scope = [
	[ 'Werbung', 'Betreuung Ihrer Kampagnen bei Google Ads und Meta: wöchentliche Kontrolle und ein Anzeigentest je Kanal im Monat.' ],
	[ 'Website', 'Bis zu 16 Stunden Weiterentwicklung Ihrer WordPress-Website: neue Abschnitte und einzelne Seiten im bestehenden Design, Formulare, Ladezeit, technische SEO-Korrekturen.' ],
	[ 'Betrieb', 'Updates, Backups, Überwachung der Erreichbarkeit und jeden Monat eine echte Testanfrage bis in Ihr Postfach.' ],
	[ 'Messung', 'Prüfung, ob Anfragen und Käufe richtig gezählt und der Werbung zugeordnet werden.' ],
	[ 'Steuerung', 'Ein Bericht auf einer Seite, 30 Minuten Gespräch, ein Schwerpunkt für den nächsten Monat. Im dritten Monat eine schriftliche Entscheidungsgrundlage: ausbauen, ändern oder beenden.' ],
];

$variants = [
	[ 'Ein Kanal statt zwei', $price_one . ' im Monat' ],
	[ 'Standard', $price . ' im Monat' ],
	[ 'Mehr Entwicklung', 'je weitere 8 Stunden ' . $block_price ],
];

// Neubauten mit eigenem Festpreis: Text, Ziel, Track-Name.
$fixed_price_offers = [
	[ 'Relaunch', $routes['website'], 'omf_to_website' ],
	[ 'Shop', home_url( '/woocommerce-agentur-hannover/' ), 'omf_to_shop' ],
	[ 'Landingpage', $routes['landingpage'], 'omf_to_landingpage' ],
	[ 'Anfragestrecke', home_url( '/#angebot-anfragestrecke' ), 'omf_to_anfragestrecke' ],
	[ 'Tracking-Setup', $routes['tracking_setup'], 'omf_to_tracking_setup' ],
	[ 'Kampagnenaufbau', $perf_url . '#betreuung', 'omf_to_campaign_setup' ],
];

$comparison_columns = [ 'Eigene Stelle', 'Agentur', 'Freelancer mit festem Umfang' ];
$comparison         = [
	'Start'       => [ 'nach Ausschreibung, Auswahl und Kündigungsfrist', 'nach Angebot und Einarbeitung des Teams', 'nach Zahlungseingang und geprüfter Messung' ],
	'Bindung'     => [ 'unbefristet oder befristet', 'Laufzeit je nach Vertrag', $term . ' Monate, danach monatlich' ],
	'Abdeckung'   => [ 'eine Person, selten Entwicklung, Werbung und Messung zugleich', 'mehrere Stellen, wechselnde Ansprechpartner möglich', 'eine Person für Website, Werbung und Messung' ],
	'Kosten'      => [ 'Gehalt, Nebenkosten, Arbeitsplatz', 'Monatshonorar je Leistung', 'ein fester Monatspreis' ],
	'Bei Ausfall' => [ 'Vertretung im Haus', 'Vertretung im Team', 'keine Vertretung. Die Kampagnen laufen in Ihren Konten weiter, Urlaub kündige ich vier Wochen vorher an' ],
];

get_header();
?>

<div id="omf-content" class="doku lp-offer-page omf-page" data-track-page="online_marketing_freelancer">
	<header class="kopfteil lp-kopf" data-track-section="omf_hero">
		<div class="blatt">
			<div class="lp-kopf__text">
				<p class="gegenstand">Online Marketing Freelancer</p>
				<h1>Online Marketing Freelancer für Website, Werbung und Messung</h1>
				<p class="lp-lead">Sie brauchen jemanden für Ihr Online-Marketing und wollen dafür weder eine Stelle besetzen noch drei Dienstleister koordinieren. Ich übernehme Website, Kampagnen und Messung jeden Monat mit festem Umfang. Sie sehen, welche Werbung Anfragen bringt.</p>
				<p class="omf-preiszeile"><b><?php echo esc_html( $price ); ?> im Monat netto.</b> <?php echo esc_html( ucfirst( $term ) ); ?> Monate Laufzeit, danach monatlich kündbar.</p>
				<div class="ausgang">
					<a class="tun" href="<?php echo esc_url( $contact_url ); ?>" data-track-action="cta_omf_hero_request" data-track-category="lead_gen" data-track-section="omf_hero">Betreuung anfragen <span class="pf" aria-hidden="true">→</span></a>
					<a class="tun still" href="#umfang" data-track-action="omf_hero_to_scope" data-track-category="navigation" data-track-section="omf_hero">Was jeden Monat geliefert wird</a>
				</div>
			</div>
			<figure class="omf-plan tafel" aria-labelledby="omf-plan-titel">
				<figcaption id="omf-plan-titel">Monatsplan. Kampagnenkontrolle jede Woche</figcaption>
				<ol role="list">
					<?php foreach ( $month_plan as $i => $task ) : ?>
					<li style="--woche: <?php echo (int) $i + 1; ?>"><span class="omf-plan__woche">Woche <?php echo (int) $i + 1; ?></span><b><?php echo esc_html( $task ); ?></b><i aria-hidden="true"></i></li>
					<?php endforeach; ?>
				</ol>
			</figure>
		</div>
	</header>

	<section class="lp-zone" id="anlass" data-track-section="omf_occasion">
		<div class="blatt">
			<h2>Wann sich ein Online Marketing Freelancer lohnt</h2>
			<ul class="omf-spalten" role="list">
				<?php foreach ( $occasions as $item ) : ?>
				<li><h3><?php echo esc_html( $item[0] ); ?></h3><p><?php echo esc_html( $item[1] ); ?></p></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section class="tafel lp-dunkel" id="umfang" data-track-section="omf_scope">
		<div class="blatt">
			<h2>Was jeden Monat geliefert wird</h2>
			<div class="lp-angebot">
				<ul class="lp-umfang omf-umfang" role="list">
					<?php foreach ( $scope as $item ) : ?>
					<li><h3><?php echo esc_html( $item[0] ); ?></h3><p><?php echo esc_html( $item[1] ); ?></p></li>
					<?php endforeach; ?>
				</ul>
				<div class="lp-preis">
					<p class="lp-preis__betrag"><?php echo esc_html( $price_parts[0] ); ?><small><?php echo esc_html( $price_parts[1] ?? '' ); ?></small></p>
					<p><b>im Monat netto</b></p>
					<p><?php echo esc_html( sprintf( 'So setzt sich der Preis zusammen: Kampagnenbetreuung für zwei Kanäle %1$s, WordPress-Wartung %2$s, 16 Stunden Weiterentwicklung %3$s. Einzeln gebucht kostet das mehr.', $campaign['care_two'], $fest( hu_maintenance_price() ), $fest( hu_care_role_development_price( 2 ) ) ) ); ?></p>
					<a class="tun" href="<?php echo esc_url( $contact_url ); ?>" data-track-action="cta_omf_scope_request" data-track-category="lead_gen" data-track-section="omf_scope">Betreuung anfragen <span class="pf" aria-hidden="true">→</span></a>
				</div>
			</div>
			<table class="lp-tabelle omf-varianten">
				<thead><tr><th scope="col">Variante</th><th scope="col">Preis netto</th></tr></thead>
				<tbody>
					<?php foreach ( $variants as $variant ) : ?>
					<tr><th scope="row"><?php echo esc_html( $variant[0] ); ?></th><td data-l="Preis netto"><?php echo esc_html( $variant[1] ); ?></td></tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			<p class="lp-lead omf-hinweis">Werbebudget, Lizenzen und Hosting laufen über Ihre Konten und sind nicht enthalten. Empfohlen ab <?php echo esc_html( $campaign['min_budget'] ); ?> Werbebudget im Monat je Kanal.</p>
		</div>
	</section>

	<section id="grenzen" data-track-section="omf_limits">
		<div class="blatt lp-paar omf-oben">
			<h2>Was nicht dazugehört</h2>
			<ul class="omf-liste" role="list">
				<li>Neubauten: <?php
				foreach ( $fixed_price_offers as $i => $offer ) {
					$separator = 0 === $i ? '' : ( count( $fixed_price_offers ) - 1 === $i ? ' und ' : ', ' );
					printf(
						'%1$s<a class="satzlink" href="%2$s" data-track-action="%3$s" data-track-category="navigation" data-track-section="omf_limits">%4$s</a>',
						esc_html( $separator ),
						esc_url( $offer[1] ),
						esc_attr( $offer[2] ),
						esc_html( $offer[0] )
					);
				}
				?>. Dafür gelten Festpreise.</li>
				<li>Texte in Serie, Fotos, Videos und Social-Media-Beiträge.</li>
				<li>Rechtsberatung, auch zu Datenschutz und Cookie-Texten.</li>
				<li>Notdienst, feste Arbeitszeiten und Anwesenheit vor Ort. Sie kaufen einen Leistungsumfang mit Ergebnis, keine Stelle auf Zeit.</li>
			</ul>
		</div>
	</section>

	<section class="lp-zone" id="vergleich" data-track-section="omf_comparison">
		<div class="blatt">
			<h2 id="omf-vergleich-titel">Anstellen, Agentur oder Freelancer</h2>
			<table class="lp-tabelle omf-vergleich" aria-labelledby="omf-vergleich-titel">
				<thead><tr><td></td><?php foreach ( $comparison_columns as $column ) : ?><th scope="col"><?php echo esc_html( $column ); ?></th><?php endforeach; ?></tr></thead>
				<tbody>
					<?php foreach ( $comparison as $label => $cells ) : ?>
					<tr><th scope="row"><?php echo esc_html( $label ); ?></th><?php foreach ( $cells as $i => $cell ) : ?><td data-l="<?php echo esc_attr( $comparison_columns[ $i ] ); ?>"><?php echo esc_html( $cell ); ?></td><?php endforeach; ?></tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			<p class="lp-grenze">Eine Agentur ist die bessere Wahl, wenn Sie Kreation in Serie, Social Media oder viele Kanäle gleichzeitig brauchen.</p>
		</div>
	</section>

	<section id="start" data-track-section="omf_start">
		<div class="blatt">
			<h2>So beginnt die Zusammenarbeit</h2>
			<ol class="omf-spalten omf-schritte" role="list">
				<li><h3>Messung prüfen.</h3><p>Die Betreuung beginnt erst, wenn eine echte Testanfrage ankommt und gezählt wird. Fehlt das, kommt zuerst die <a class="satzlink" href="<?php echo esc_url( $routes['conversion'] ); ?>" data-track-action="omf_to_conversion" data-track-category="navigation" data-track-section="omf_start">Conversion-Analyse</a> für <?php echo esc_html( $fest( hu_analysis_price() ) ); ?> oder das <a class="satzlink" href="<?php echo esc_url( $routes['tracking_setup'] ); ?>" data-track-action="omf_start_to_tracking_setup" data-track-category="navigation" data-track-section="omf_start">Tracking zum Festpreis</a>. Übernehme ich eine bestehende Website, steht davor der Übernahme-Check für <?php echo esc_html( $fest( hu_freelancer_takeover_check_price() ) ); ?>. Den Betrag rechne ich an.</p></li>
				<li><h3>Kampagnen aufbauen.</h3><p>Laufen noch keine Kampagnen, baue ich sie auf: <?php echo esc_html( $campaign['setup'] ); ?> je Kanal, einmalig.</p></li>
				<li><h3>Erster Monat.</h3><p>Rechnung zehn Tage vor Monatsbeginn. Die Arbeit beginnt nach Zahlungseingang.</p></li>
				<li><h3>Im dritten Monat.</h3><p>Sie bekommen schriftlich, was die Werbung gebracht hat, bevor die Rechnung für den vierten Monat kommt. Dann entscheiden Sie: ausbauen, ändern oder beenden.</p></li>
			</ol>
		</div>
	</section>

	<section class="lp-zone" id="beleg" data-track-section="omf_proof">
		<div class="blatt">
			<div class="lp-paar">
				<div>
					<h2>Woran Sie die Arbeit prüfen können</h2>
					<p class="lp-lead">Für einen <?php echo esc_html( $case_label ); ?> habe ich Landingpages, Vorqualifizierung, Messung und die Übergabe an den Vertrieb verbunden.</p>
					<p class="lp-klein">Verglichen werden zwei Quellen für Anfragen. Das Ergebnis stammt aus dem Gesamtprojekt mit Kampagnen und CRM und ist keine Prognose für Ihr Unternehmen.</p>
					<p class="lp-mehr"><a class="textlink" href="<?php echo esc_url( $e3_canon['url'] ); ?>" data-track-action="omf_proof_case" data-track-category="proof" data-track-section="omf_proof">Fallstudie mit Methodik lesen</a></p>
				</div>
				<div class="lp-balken" role="group" aria-label="Kosten pro Anfrage im Vergleich">
					<p class="lp-klein">Kosten pro Anfrage: Einkaufspreis im Portal gegen reine Werbekosten</p>
					<p><span>Über Portale eingekauft</span><b><?php echo esc_html( $fest( $cpl_before['display'] ) ); ?></b><i aria-hidden="true"></i></p>
					<p><span>Eigene Kampagne, <?php echo esc_html( $e3_canon['cpl_reached_label'] ); ?></span><b><?php echo esc_html( $fest( $cpl_after['display'] ) ); ?></b><i aria-hidden="true" style="--anteil: <?php echo esc_attr( (string) $cpl_share ); ?>%"></i></p>
				</div>
			</div>
			<?php // Dieselben Prüfstand-Ziele wie auf der Startseite. ?>
			<p class="lp-grenze">Diese Website ist selbst so gebaut: <a class="satzlink" href="<?php echo esc_url( $github_url . '/commits/main/' ); ?>" target="_blank" rel="noopener" data-track-action="omf_proof_github" data-track-category="proof" data-track-section="omf_proof">öffentlicher Quellcode<span class="nur-vorlesen"> (öffnet in neuem Tab)</span></a>, <a class="satzlink" href="<?php echo esc_url( $psi_url ); ?>" target="_blank" rel="noopener" data-track-action="omf_proof_pagespeed" data-track-category="proof" data-track-section="omf_proof">unabhängige Ladezeitmessung<span class="nur-vorlesen"> (öffnet in neuem Tab)</span></a>.</p>
		</div>
	</section>

	<section id="fragen" data-track-section="omf_faq">
		<div class="blatt lp-paar lp-paar--person">
			<figure>
				<img src="<?php echo esc_url( $images . 'hasim-portrait-office-440x550.webp' ); ?>" alt="Haşim Üner" width="440" height="550" loading="lazy" decoding="async">
				<figcaption><b>Haşim Üner</b><br>WordPress-Entwickler, Pattensen bei Hannover</figcaption>
			</figure>
			<div>
				<h2>Häufige Fragen</h2>
				<div class="fragen">
					<?php // Dieselbe Quelle wie das FAQPage-Schema in inc/org-schema.php. ?>
					<?php foreach ( $faq_items as $item ) : ?>
					<details name="omf-faq"><summary data-track-action="faq_omf_open" data-track-label="<?php echo esc_attr( $item['key'] ); ?>" data-track-category="engagement" data-track-section="omf_faq"><?php echo esc_html( $item['question'] ); ?></summary><div class="huelle"><div><p class="antwort"><?php echo esc_html( $item['answer'] ); ?><?php if ( isset( $item['link'] ) ) : ?> <a class="satzlink" href="<?php echo esc_url( $item['link'][0] ); ?>" data-track-action="<?php echo esc_attr( $item['link'][2] ); ?>" data-track-category="navigation" data-track-section="omf_faq"><?php echo esc_html( $item['link'][1] ); ?></a><?php endif; ?></p></div></div></details>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<section class="abschluss tafel lp-dunkel" id="anfrage" data-track-section="omf_close">
		<div class="blatt lp-paar">
			<h2>Schreiben Sie mir, was liegen bleibt</h2>
			<div>
				<p class="lp-lead">Zwei Sätze reichen: was Sie verkaufen und wo es hakt. Ich antworte <?php echo esc_html( hu_response_promise( 'window' ) ); ?> und sage Ihnen, ob die Betreuung passt oder ob ein kleineres Paket reicht.</p>
				<div class="ausgang"><a class="tun" href="<?php echo esc_url( $contact_url ); ?>" data-track-action="cta_omf_close_request" data-track-category="lead_gen" data-track-section="omf_close">Betreuung anfragen <span class="pf" aria-hidden="true">→</span></a></div>
			</div>
		</div>
	</section>
</div>

<?php
get_footer();
