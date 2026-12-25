<?php
/**
 * Template Name: Landingpage erstellen lassen
 * Description: Festpreis-Angebot Landingpage für Direktkunden – eine Seite, ein Angebot, ein Ziel.
 *
 * Query-Owner für „landingpage erstellen lassen“ (docs/seo/query-ownership.csv).
 * Das Angebot ist als Produkt gebaut: ein Festpreis, ein fester Umfang, eine
 * klare Grenze dessen, was nicht dazugehört. Herleitung des Preises:
 * docs/decisions/preise-website-landingpage.md.
 *
 * Aufbau: Die Seite führt das Produkt an einem fiktiven Küchenstudio vor. Ein
 * Kundenzweifel läuft durch Angaben, Text, Seite und Anfrage. Danach Umfang und
 * Festpreis, Abnahmeprotokoll, Beleg, Ablauf, Ausbaustufen, Fragen, Formular.
 *
 * Gutachten-System aus system.css, Delta in assets/css/landingpage-offer.css.
 * Fakten kommen aus dem Kanon: Preise und Lieferzeit aus pricing-canon.php,
 * Antwortzeit aus hu_response_promise(), Fallzahlen aus hu_e3_canon(). Fragen
 * und FAQPage-Schema lesen nexus_get_landingpage_faq_items(), das Service-Schema
 * steht in inc/org-schema.php, Title und Description in inc/seo-meta.php.
 *
 * Primärer CTA: das Formular auf der Seite (#anfrage). Es sendet über den
 * gemeinsamen Fahrplan an nexus/v1/contact-request mit type=project und
 * focus=landingpage, wie /kontakt/?type=project&focus=landingpage.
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
		$classes[] = 'hu-landingpage-offer-page';
		return array_values( array_unique( $classes ) );
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( function_exists( 'hu_enqueue_css' ) ) {
			hu_enqueue_css( 'hu-navigation-ecosystem', 'navigation-ecosystem.css', [ 'nexus-system-css' ] );
			hu_fahrplan_assets();
			hu_enqueue_css( 'hu-landingpage-offer', 'landingpage-offer.css', [ 'nexus-system-css', 'hu-fahrplan' ] );
		}

		if ( function_exists( 'hu_enqueue_js' ) ) {
			hu_enqueue_js( 'hu-navigation-ecosystem', 'navigation-ecosystem.js', [] );
			hu_enqueue_js( 'hu-landingpage-offer', 'landingpage-offer.js', [] );
			hu_enqueue_js( 'nexus-contact-js', 'fahrplan-kontakt.js', [ 'hu-fahrplan' ] );
			wp_localize_script(
				'nexus-contact-js',
				'NexusContactConfig',
				[ 'restEndpoint' => esc_url_raw( rest_url( 'nexus/v1/contact-request' ) ) ]
			);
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
				<li><span aria-current="page">Landingpage erstellen lassen</span></li>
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
$privacy_url = home_url( '/datenschutz/' );

$price         = $fest( hu_landingpage_price() );
$price_parts   = preg_split( '/[\s\x{00A0}]+/u', $price, 2 );
$price_amount  = $price_parts[0];
$price_unit    = $price_parts[1] ?? '';
$delivery      = str_replace( ' ', "\u{00A0}", hu_landingpage_delivery() );
$response      = hu_response_promise( 'compact' );
$website_price = $fest( hu_freelancer_website_price() );

$e3_canon   = hu_e3_canon();
$case_label = $e3_canon['case_label_accusative'] ?? HU_E3_CASE_LABEL_ACCUSATIVE;
$cpl_before = $e3_canon['metrics']['cpl_before'];
$cpl_after  = $e3_canon['metrics']['cpl_after'];
$cpl_share  = round( 100 * $cpl_after['value'] / $cpl_before['value'], 2 );

$faq_items = nexus_get_landingpage_faq_items();

// Lieferumfang des Festpreises.
$scope = [
	[ 'Konzept und Text', 'Auftaktgespräch, Fragebogen, Aufbau und fertiger Text für ein Angebot. Freigabe durch Sie vor dem Bau.' ],
	[ 'Eine Seite in WordPress', 'Für Handy und Rechner, mit technischer SEO-Basis. Texte und Bilder ändern Sie danach selbst.' ],
	[ 'Formular mit Bestätigung', 'Nur die nötigen Angaben. Der Interessent bekommt eine Bestätigung, Sie die Anfrage per E-Mail.' ],
	[ 'Messung dieser Seite', 'Die vereinbarte Conversion in Ihrem vorhandenen GA4- oder Google-Ads-Konto, dazu die verfügbare Herkunft jeder Anfrage.' ],
	[ 'Abnahme und Übergabe', 'Zwei Korrekturschleifen, Testanfrage, Ladezeitprüfung und Protokoll. Domain, Hosting und Zugänge bleiben bei Ihnen.' ],
];

$acceptance = [
	'Text und Angaben sind von Ihnen freigegeben',
	'Darstellung auf Handy und Rechner geprüft',
	'Testanfrage liegt in Ihrem Postfach',
	'Bestätigung ist beim Interessenten angekommen',
	'Vereinbarte Conversion wurde gezählt',
	'Ladezeit gemessen und notiert',
	'Zugänge und Übergabe sind bei Ihnen',
];

$process = [
	[ 'Auftakt', 'Gespräch führen, Ziel und Umfang festhalten', 'Fakten zum Angebot, typische Kundenfragen, Bilder, Zugänge zu Website und Messkonto' ],
	[ 'Text', 'Aufbau und Text schreiben', 'Korrekturen und Ihre Freigabe' ],
	[ 'Bau', 'Seite, Formular und Messung auf einer Testumgebung einrichten', 'Kurze Antworten, falls Fragen auftauchen' ],
	[ 'Abnahme', 'Testanfrage schicken, Protokoll führen, live stellen', 'Ein Blick ins Postfach und Ihr Ja' ],
];

$example_steps = [
	[ 'Angaben', 'Sie liefern Stichpunkte' ],
	[ 'Text', 'Ich schreibe, Sie geben frei' ],
	[ 'Seite', 'Gebaut in WordPress' ],
	[ 'Anfrage', 'Geprüft bis ins Postfach' ],
];

// Musterseite des fiktiven Küchenstudios: im Kopf ohne, im Beispiel mit Marke.
$sample_page = static function ( $marked ) use ( $images ) {
	?>
	<div class="lp-fenster" role="img" aria-label="Musterbeispiel: Landingpage eines fiktiven Küchenstudios mit der Überschrift „Ihre Küche passt. Auch wenn keine Wand gerade ist.“">
		<div aria-hidden="true">
			<div class="lp-adresse"><i></i><i></i><i></i><span>musterkuechen.example/altbau</span></div>
			<div class="lp-muster"><div class="lp-muster__bild">
				<img src="<?php echo esc_url( $images . 'webdesign-kueche.webp' ); ?>" width="1280" height="853" alt="" decoding="async" <?php echo $marked ? 'loading="lazy"' : 'fetchpriority="high"'; ?>>
				<p class="lp-muster__name">Muster Küchen</p>
				<div>
					<p class="lp-muster__titel">Ihre Küche passt. <?php if ( $marked ) : ?><mark>Auch wenn keine Wand gerade ist.</mark><?php else : ?>Auch wenn keine Wand gerade ist.<?php endif; ?></p>
					<p class="lp-muster__text">Wir messen Ihren Altbau aus, bevor wir planen. Danach wissen Sie, was möglich ist und was es kostet.</p>
					<span class="lp-muster__knopf">Aufmaß anfragen</span>
				</div>
				<?php if ( $marked ) : ?><p class="lp-muster__fuss"><span>Aufmaß vor Ort</span><span>Plan mit Festpreis</span><span>Einbau durch eigene Monteure</span></p><?php endif; ?>
			</div></div>
		</div>
	</div>
	<?php
};

get_header();
?>

<div id="landingpage-content" class="doku lp-offer-page" data-track-page="landingpage_offer">
	<header class="kopfteil lp-kopf" data-track-section="lp_hero">
		<div class="blatt">
			<div class="lp-kopf__text">
				<h1>Landingpage erstellen lassen. Fertig, wenn die Testanfrage bei Ihnen ankommt.</h1>
				<p class="lp-lead">Sie nennen mir Ihr Angebot in Stichpunkten. Ich schreibe den Text, baue die Seite in WordPress und schicke eine Anfrage hindurch, bis sie in Ihrem Postfach liegt.</p>
				<a class="tun" href="#anfrage" data-track-action="cta_lp_offer_hero_project" data-track-category="lead_gen" data-track-section="lp_hero">Landingpage anfragen <span class="pf" aria-hidden="true">→</span></a>
				<p class="lp-eckdaten"><span><b><?php echo esc_html( $price ); ?> netto</b>, Festpreis</span><span><b><?php echo esc_html( $delivery ); ?></b> ab vollständigen Unterlagen</span><span><b>Text inklusive</b></span><span><?php echo esc_html( $response ); ?></span></p>
			</div>
			<figure class="lp-bild">
				<?php $sample_page( false ); ?>
				<div class="lp-post tafel">
					<p class="lp-post__titel"><i class="lp-ok" aria-hidden="true"></i>Testanfrage angekommen</p>
					<dl><dt>Wunsch</dt><dd>Küche im Altbau, schiefe Wände</dd><dt>Herkunft</dt><dd>Google Ads, Kampagne Altbau</dd></dl>
				</div>
				<figcaption>Musterbeispiel, fiktiver Betrieb</figcaption>
			</figure>
		</div>
	</header>

	<section class="lp-zone" id="beispiel" data-track-section="lp_offer_example">
		<div class="blatt">
			<div class="lp-zwei">
				<h2>Folgen Sie einem Satz vom Fragebogen bis ins Postfach.</h2>
				<p class="lp-lead">Der <mark>markierte Satz</mark> ist der Zweifel, den ein Küchenstudio im Verkaufsgespräch ständig hört. Er entscheidet, was auf der Seite oben steht.</p>
			</div>
			<div class="lp-weg" data-lp-weg>
				<div class="lp-reiter" role="tablist" aria-label="Vom Stichpunkt zur Anfrage">
					<?php foreach ( $example_steps as $i => $step ) : ?>
					<button type="button" role="tab" id="lp-reiter-<?php echo (int) $i; ?>" aria-controls="lp-feld-<?php echo (int) $i; ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"<?php if ( $i ) : ?> tabindex="-1"<?php endif; ?>><b><?php echo esc_html( $step[0] ); ?></b><small><?php echo esc_html( $step[1] ); ?></small></button>
					<?php endforeach; ?>
				</div>
				<div class="lp-buehne">
					<div class="lp-feld ist-an" role="tabpanel" id="lp-feld-0" aria-labelledby="lp-reiter-0" tabindex="0">
						<div class="lp-was"><dl class="lp-bogen">
							<div><dt>Angebot</dt><dd>Einbauküchen für Altbauwohnungen</dd></div>
							<div><dt>Für wen</dt><dd>Eigentümer, die gerade renovieren</dd></div>
							<div><dt>Häufigster Zweifel</dt><dd><mark>„Bei uns ist keine Wand gerade. Geht das überhaupt?“</mark></dd></div>
							<div><dt>Was dafür spricht</dt><dd>Aufmaß vor Ort, eigene Monteure, Fotos von fertigen Küchen</dd></div>
							<div><dt>Nächster Schritt</dt><dd>Termin für ein Aufmaß</dd></div>
						</dl></div>
						<div class="lp-warum"><h3>Sie müssen nichts formulieren.</h3><p>Ein Gespräch und ein kurzer Fragebogen reichen. Ich frage nach dem, was Ihre Kunden vor dem Auftrag wissen wollen.</p></div>
					</div>
					<div class="lp-feld" role="tabpanel" id="lp-feld-1" aria-labelledby="lp-reiter-1" tabindex="0">
						<div class="lp-was"><div class="lp-text">
							<p class="lp-text__titel">Ihre Küche passt. <mark>Auch wenn keine Wand gerade ist.</mark></p>
							<p>Wir messen Ihren Altbau aus, bevor wir planen. Danach wissen Sie, was möglich ist und was es kostet.</p>
							<p>Sehen Sie sich drei Küchen an, bei denen es zuerst nicht danach aussah.</p>
							<p><b>Aufmaß anfragen</b></p>
						</div></div>
						<div class="lp-warum"><h3>Aus dem Zweifel wird die Überschrift.</h3><p>Wer mit dieser Frage kommt, findet die Antwort im ersten Satz. Gebaut wird erst, wenn Sie den Text freigegeben haben.</p></div>
					</div>
					<div class="lp-feld" role="tabpanel" id="lp-feld-2" aria-labelledby="lp-reiter-2" tabindex="0">
						<div class="lp-was lp-was--seite"><?php $sample_page( true ); ?></div>
						<div class="lp-warum"><h3>Eine Seite, eine Entscheidung.</h3><p>Bild, Text und Formular führen zum selben Schritt. Sie prüfen die Seite auf einer Testumgebung, am Handy und am Rechner.</p></div>
					</div>
					<div class="lp-feld" role="tabpanel" id="lp-feld-3" aria-labelledby="lp-reiter-3" tabindex="0">
						<div class="lp-was"><div class="lp-mail">
							<p class="lp-mail__titel">Neue Anfrage: Aufmaß Altbau</p>
							<p class="lp-klein">an info@musterkuechen.example</p>
							<dl><dt>Nachricht</dt><dd><mark>„Unsere Wände sind schief. Können Sie sich das ansehen?“</mark></dd><dt>Wunsch</dt><dd>Aufmaß vor Ort</dd><dt>Herkunft</dt><dd>Google Ads, Kampagne Altbau</dd><dt>Einstieg</dt><dd>/altbau</dd></dl>
							<p class="lp-mail__stand"><i class="lp-ok" aria-hidden="true"></i>Testanfrage, zugestellt und gezählt</p>
						</div></div>
						<div class="lp-warum"><h3>Sie sehen, was die Anfrage ausgelöst hat.</h3><p>Einstiegsseite und verfügbare Kampagnendaten stehen in der E-Mail. Mit dieser Testanfrage nehmen wir die Seite ab.</p></div>
					</div>
				</div>
			</div>
			<p class="lp-klein lp-hinweis">Musterbeispiel mit einem fiktiven Küchenstudio.</p>
		</div>
	</section>

	<section id="anlass" data-track-section="lp_offer_occasion">
		<div class="blatt">
			<div class="lp-zwei">
				<h2>Ihre Startseite spricht mit allen. Ihre Anzeige nur mit einem.</h2>
				<p class="lp-lead">Wer auf ein bestimmtes Angebot klickt und auf der Startseite landet, muss es dort noch einmal suchen. Den Klick haben Sie da schon bezahlt.</p>
			</div>
			<div class="lp-bahnen">
				<div>
					<h3>Anzeige führt zur Startseite</h3>
					<p class="lp-anzeige">Küchen für den Altbau<small>Anzeige</small></p>
					<svg viewBox="0 0 500 92" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M250 0C250 50 50 40 50 92M250 0C250 50 150 40 150 92M250 0V92M250 0C250 50 350 40 350 92M250 0C250 50 450 40 450 92"/></svg>
					<p class="lp-ziele"><span>Küchen</span> <span>Bäder</span> <span>Team</span> <span>Jobs</span> <span>Blog</span></p>
					<p>Viele Wege, von denen einer passt. Der Besucher sortiert selbst.</p>
				</div>
				<div>
					<h3>Anzeige führt zur Landingpage</h3>
					<p class="lp-anzeige">Küchen für den Altbau<small>Anzeige</small></p>
					<svg class="lp-direkt" viewBox="0 0 500 92" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M250 0V92"/></svg>
					<p class="lp-ziel">Küchen für den Altbau: Aufmaß anfragen</p>
					<p>Die Seite macht dort weiter, wo die Anzeige aufgehört hat. Es gibt einen nächsten Schritt.</p>
				</div>
			</div>
		</div>
	</section>

	<section class="tafel lp-dunkel" id="umfang" data-track-section="lp_offer_scope">
		<div class="blatt">
			<h2>Das bekommen Sie für einen festen Preis.</h2>
			<div class="lp-angebot">
				<ul class="lp-umfang" role="list">
					<?php foreach ( $scope as $item ) : ?>
					<li><h3><?php echo esc_html( $item[0] ); ?></h3><p><?php echo esc_html( $item[1] ); ?></p></li>
					<?php endforeach; ?>
				</ul>
				<div class="lp-preis">
					<p class="lp-preis__betrag"><?php echo esc_html( $price_amount ); ?><?php if ( '' !== $price_unit ) : ?><small><?php echo esc_html( $price_unit ); ?></small><?php endif; ?></p>
					<p>netto, Festpreis für eine Seite und ein Angebot. Testanfrage <?php echo esc_html( $delivery ); ?>, nachdem alle Angaben, Bilder und Zugangsdaten da sind.</p>
					<a class="tun" href="#anfrage" data-track-action="cta_lp_offer_scope_project" data-track-category="lead_gen" data-track-section="lp_offer_scope">Landingpage anfragen <span class="pf" aria-hidden="true">→</span></a>
					<p><b>Nicht enthalten:</b> Anzeigenbetreuung, Foto und Video, weitere Seitenvarianten, CRM- oder Shop-Anbindung, Mehrsprachigkeit. Hosting und externe Dienste zahlen Sie direkt.</p>
				</div>
			</div>
		</div>
	</section>

	<section id="abnahme" data-track-section="lp_offer_acceptance">
		<div class="blatt lp-paar lp-paar--mittig">
			<div>
				<h2>„Fertig“ steht bei mir auf einem Protokoll.</h2>
				<p class="lp-lead">Wir gehen diese Punkte gemeinsam durch. Live geht die Seite erst, wenn Sie sie abgenommen haben.</p>
			</div>
			<div class="lp-protokoll">
				<div class="lp-protokoll__kopf"><h3>Abnahme Landingpage</h3><span class="lp-klein">Muster</span></div>
				<ul role="list">
					<?php foreach ( $acceptance as $point ) : ?>
					<li><i class="lp-ok" aria-hidden="true"></i><?php echo esc_html( $point ); ?></li>
					<?php endforeach; ?>
				</ul>
				<p class="lp-protokoll__fuss"><span>Ihre Freigabe</span><span>Haşim Üner</span></p>
			</div>
		</div>
	</section>

	<section class="lp-zone" id="beleg" data-track-section="lp_offer_proof">
		<div class="blatt lp-paar">
			<div>
				<h2>Was eine eigene Strecke verändern kann.</h2>
				<p class="lp-lead">Für einen <?php echo esc_html( $case_label ); ?> habe ich Landingpages, Vorqualifizierung, Messung und die Übergabe an den Vertrieb verbunden.</p>
				<p class="lp-klein">Verglichen werden zwei Quellen für Anfragen. Das Ergebnis stammt aus dem Gesamtprojekt mit Kampagnen und CRM und ist keine Prognose für eine einzelne Seite.</p>
				<p class="lp-mehr"><a class="textlink" href="<?php echo esc_url( $e3_canon['url'] ); ?>" data-track-action="lp_offer_proof_case" data-track-category="proof" data-track-section="lp_offer_proof">Fallstudie mit Methodik lesen</a></p>
			</div>
			<div class="lp-balken" role="group" aria-label="Kosten pro Anfrage im Vergleich">
				<p class="lp-klein">Kosten pro Anfrage: Einkaufspreis im Portal gegen reine Werbekosten</p>
				<p><span>Über Portale eingekauft</span><b><?php echo esc_html( $fest( $cpl_before['display'] ) ); ?></b><i aria-hidden="true"></i></p>
				<p><span>Eigene Kampagne, <?php echo esc_html( $e3_canon['cpl_reached_label'] ); ?></span><b><?php echo esc_html( $fest( $cpl_after['display'] ) ); ?></b><i aria-hidden="true" style="--anteil: <?php echo esc_attr( (string) $cpl_share ); ?>%"></i></p>
			</div>
		</div>
	</section>

	<section id="ablauf" data-track-section="lp_offer_process">
		<div class="blatt">
			<div class="lp-zwei">
				<h2>Vier Schritte. Bei jedem wissen Sie, was von Ihnen kommt.</h2>
				<p class="lp-lead">Sobald Angaben, Bilder und Zugangsdaten vollständig sind, laufen <?php echo esc_html( $delivery ); ?> bis zur Testanfrage.</p>
			</div>
			<table class="lp-tabelle">
				<thead><tr><th scope="col">Schritt</th><th scope="col">Das mache ich</th><th scope="col">Das brauche ich von Ihnen</th></tr></thead>
				<tbody>
					<?php foreach ( $process as $step ) : ?>
					<tr><th scope="row"><?php echo esc_html( $step[0] ); ?></th><td data-l="Das mache ich"><?php echo esc_html( $step[1] ); ?></td><td data-l="Das brauche ich von Ihnen"><?php echo esc_html( $step[2] ); ?></td></tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</section>

	<section class="lp-zone" id="stufen" data-track-section="lp_offer_addons">
		<div class="blatt">
			<div class="lp-zwei">
				<h2>Eine Seite reicht oft. Manchmal braucht der Vertrieb mehr.</h2>
				<p class="lp-lead">Alle Stufen enthalten eine Landingpage mit Text. Sie unterscheiden sich darin, was nach dem Absenden passiert.</p>
			</div>
			<table class="lp-tabelle lp-tabelle--stufen">
				<thead><tr><th scope="col">Ausbaustufe</th><th scope="col">Passt, wenn</th><th scope="col">Nach dem Absenden</th><th scope="col">Festpreis netto</th></tr></thead>
				<tbody>
					<tr class="ist-hier"><th scope="row">Landingpage</th><td data-l="Passt, wenn">Sie ein Angebot bewerben und Anfragen per E-Mail bearbeiten.</td><td data-l="Nach dem Absenden">E-Mail an Sie, Bestätigung an den Interessenten</td><td class="lp-tabelle__preis" data-l="Festpreis netto"><?php echo esc_html( $price ); ?></td></tr>
					<tr><th scope="row"><a class="satzlink" href="<?php echo esc_url( home_url( '/#angebot-anfragestrecke' ) ); ?>" data-track-action="landingpage_to_anfragestrecke" data-track-category="navigation" data-track-section="lp_offer_addons">Anfragestrecke</a></th><td data-l="Passt, wenn">Ihr Team vor dem Rückruf Projekt, Region und Zeitrahmen kennen will.</td><td data-l="Nach dem Absenden">Dazu mehrstufiges Formular, Tracking-Setup und Bestätigung mit Terminlink</td><td class="lp-tabelle__preis" data-l="Festpreis netto"><?php echo esc_html( $fest( hu_anfragestrecke_price() ) ); ?></td></tr>
					<tr><th scope="row">Mit CRM</th><td data-l="Passt, wenn">Anfragen samt Quelle direkt im CRM landen sollen.</td><td data-l="Nach dem Absenden">Dazu CRM-Übergabe und Messung über den eigenen Server</td><td class="lp-tabelle__preis" data-l="Festpreis netto"><?php echo esc_html( $fest( hu_anfragestrecke_price( true ) ) ); ?></td></tr>
				</tbody>
			</table>
			<p class="lp-grenze"><b>Eine Landingpage passt nicht,</b> wenn Sie mehrere Leistungen zeigen wollen oder noch keine Website haben. Dann ist eine <a class="satzlink" href="<?php echo esc_url( $routes['website'] ); ?>" data-track-action="lp_offer_to_website_offer" data-track-category="navigation" data-track-section="lp_offer_addons">Website ab <?php echo esc_html( $website_price ); ?> netto</a> der bessere Anfang. Texte sind dort optional. Fehlt Ihnen nur die Messung, hilft das <a class="satzlink" href="<?php echo esc_url( $routes['tracking_setup'] ); ?>" data-track-action="lp_offer_to_tracking_setup" data-track-category="navigation" data-track-section="lp_offer_addons">Conversion-Tracking</a>. Kommen genug Besucher, aber zu wenig passende Anfragen, klärt zuerst die <a class="satzlink" href="<?php echo esc_url( $routes['conversion'] ); ?>" data-track-action="lp_offer_occasion_to_conversion" data-track-category="navigation" data-track-section="lp_offer_addons">Conversion-Analyse</a>, wo es hakt.</p>
			<p class="lp-klein lp-agentur">Für Agenturen: <a class="satzlink" href="<?php echo esc_url( $routes['whitelabel'] ); ?>" data-track-action="lp_offer_hero_whitelabel" data-track-category="navigation" data-track-section="lp_offer_addons">Umsetzung unter Ihrem Namen</a></p>
		</div>
	</section>

	<section id="fragen" data-track-section="lp_offer_faq">
		<div class="blatt lp-paar lp-paar--person">
			<figure>
				<img src="<?php echo esc_url( $images . 'hasim-portrait-office-440x550.webp' ); ?>" alt="Haşim Üner" width="440" height="550" loading="lazy" decoding="async">
				<figcaption><b>Haşim Üner</b><br>WordPress-Entwickler, Pattensen bei Hannover</figcaption>
			</figure>
			<div>
				<h2>Sie sprechen mit dem, der schreibt und baut.</h2>
				<p class="lp-lead">Konzept, Text, Umsetzung und Messung mache ich selbst. Was wir im Gespräch klären, muss niemand weitergeben.</p>
				<div class="fragen">
					<?php // Dieselbe Quelle wie das FAQPage-Schema in inc/org-schema.php. ?>
					<?php foreach ( $faq_items as $item ) : ?>
					<details name="lp-offer-faq"><summary data-track-action="faq_lp_offer_open" data-track-label="<?php echo esc_attr( $item['key'] ); ?>" data-track-category="engagement" data-track-section="lp_offer_faq"><?php echo esc_html( $item['question'] ); ?></summary><div class="huelle"><div><p class="antwort"><?php echo esc_html( $item['answer'] ); ?></p></div></div></details>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<section class="abschluss lp-anfrage" id="anfrage" aria-labelledby="lp-anfrage-titel" data-track-section="lp_offer_close">
		<div class="blatt lp-paar">
			<div class="tafel lp-dunkel">
				<h2 id="lp-anfrage-titel">Landingpage anfragen. Ein Satz genügt.</h2>
				<p class="lp-lead">Sie bekommen von mir Rückfragen oder einen Terminvorschlag.</p>
				<dl class="lp-danach">
					<div><dt>Jetzt</dt><dd>Sie schicken die Anfrage. Das ist noch kein Auftrag.</dd></div>
					<div><dt><?php echo esc_html( sprintf( '%d Stunden', HU_RESPONSE_HOURS ) ); ?></dt><dd>Ich antworte persönlich, werktags innerhalb dieser Zeit.</dd></div>
					<div><dt>Danach</dt><dd>Wir halten Umfang, Preis und Termin schriftlich fest. Dann entscheiden Sie.</dd></div>
				</dl>
			</div>
			<div class="fp" data-fahrplan="kontakt">
				<div class="fp-karte">
					<?php hu_fahrplan_strecke( [ 'lage' => [ 'Ihr Angebot', 'website' ] ] ); ?>
					<div class="fp-buehne">
						<form class="fp-form" data-contact-form data-fp-form action="<?php echo esc_url( rest_url( 'nexus/v1/contact-request' ) ); ?>" method="post" novalidate>
							<?php hu_fahrplan_koeder(); ?>
							<?php // Anfragetyp und Thema stehen auf dieser Seite fest. ?>
							<input type="hidden" name="contact_variant" value="guided">
							<input type="hidden" name="request_type" value="project">
							<input type="hidden" name="focus" value="landingpage">
							<?php foreach ( [ 'landing_page_url', 'entry_page_url', 'previous_internal_url', 'referrer_url', 'ads_source', 'ads_keyword', 'utm_medium', 'utm_campaign', 'gclid', 'matchtype' ] as $hidden_field ) : ?>
							<input type="hidden" name="<?php echo esc_attr( $hidden_field ); ?>" value="">
							<?php endforeach; ?>

							<div class="fp-schritt" data-fp-schritt="lage" data-fp-text-gilt>
								<h3 class="fp-frage" id="lp-frage-angebot" tabindex="-1">Welches Angebot soll die Seite verkaufen?</h3>
								<?php hu_fahrplan_feld( 'fp_text', 'Ihr Angebot', [ 'typ' => 'textarea', 'pflicht' => 'Ein kurzer Satz reicht: Was bieten Sie an?', 'attr' => [ 'rows' => '3', 'placeholder' => 'Zum Beispiel: Einbauküchen für Altbauwohnungen' ] ] ); ?>
								<p class="lp-formfrage" id="lp-frage-quelle">Wie kommen Besucher auf die Seite?</p>
								<?php
								// fp_notiz haengt fahrplan-kontakt.js als eigene Zeile an die Nachricht.
								hu_fahrplan_antworten( 'fp_notiz', [
									'Besucher kommen über Anzeigen.' => [ 'titel' => 'Anzeigen' ],
									'Besucher kommen über die Google-Suche.' => [ 'titel' => 'Google-Suche' ],
									'Besucher kommen über Mail oder Social Media.' => [ 'titel' => 'Mail oder Social Media' ],
									'Besucherweg noch offen.' => [ 'titel' => 'Noch offen' ],
								], [ 'frage' => 'lp-frage-quelle', 'gewaehlt' => 'Besucherweg noch offen.' ] );
								hu_fahrplan_feld( 'email', 'E-Mail', [ 'id' => 'contact-email', 'typ' => 'email', 'pflicht' => 'Bitte eine gültige E-Mail-Adresse angeben.', 'attr' => [ 'autocomplete' => 'email', 'inputmode' => 'email' ] ] );
								hu_fahrplan_feld( 'name', 'Name', [ 'id' => 'contact-name', 'zusatz' => 'optional', 'attr' => [ 'autocomplete' => 'name' ] ] );
								hu_fahrplan_einwilligung( 'consent', sprintf( 'Ich stimme zu, dass meine Angaben zur Bearbeitung meiner Anfrage verarbeitet werden. Mehr dazu in der <a href="%s">Datenschutzerklärung</a>.', esc_url( $privacy_url ) ) );
								?>
							</div>
							<?php hu_fahrplan_knoepfe( 'Landingpage anfragen', [ 'data-contact-submit' => '', 'data-track-action' => 'cta_lp_offer_close_project', 'data-track-category' => 'lead_gen', 'data-track-section' => 'lp_offer_close' ] ); ?>
						</form>
						<?php hu_fahrplan_danke( [ 'text' => 'Ihre Anfrage ist da. Ich lese sie selbst und schreibe Ihnen zurück.' ] ); ?>
						<noscript><p class="fp-ohne-skript">Ohne JavaScript sendet dieses Formular nicht. Schreiben Sie mir direkt an <a href="<?php echo esc_url( 'mailto:' . hu_get_contact_email() ); ?>"><?php echo esc_html( hu_get_contact_email() ); ?></a>.</p></noscript>
					</div>
				</div>
			</div>
		</div>
	</section>
</div>

<?php
get_footer();
