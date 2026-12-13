<?php
/**
 * Template Name: WooCommerce Agentur Hannover
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$prices  = hu_shop_prices();
$results = hu_own_shop_results();
$request = hu_get_contact_intake_url( 'project', 'woocommerce' );
$stages  = [
	[ 'Produktseite', 'Versandkosten bleiben unklar.', 'Ich zeige Preis und Versand zusammen, komprimiere Bilder und beschreibe, was zum Produkt gehört.', 'Weniger Rückfragen und Absprünge.' ],
	[ 'Warenkorb', 'Eine passende Ergänzung fehlt.', 'Ich stelle passende Produkte als Set zusammen und zeige Zubehör direkt im Warenkorb.', 'Ein höherer Warenkorbwert pro Bestellung.' ],
	[ 'Checkout', 'Pflichtfelder bremsen den Kauf.', 'Ich kürze die Kasse auf die nötigen Angaben und binde gängige Zahlungsarten ein.', 'Weniger abgebrochene Käufe.' ],
	[ 'Bestätigung & Nachkauf', 'Der Kontakt endet mit dem Kauf.', 'Auf der Bestätigungsseite platziere ich ein passendes Angebot und einen Anreiz fürs Newsletter-Abo.', 'Wiederkäufe ohne neue Werbekosten.' ],
	[ 'Messung', 'Ein Kauf zählt doppelt.', 'Ich gleiche gemessene Käufe anhand der Bestellnummer ab, auf Wunsch auch serverseitig.', 'Die Werbeplattform optimiert auf echte Bestellungen.' ],
];

get_header();
?>
<div class="doku shop-h" data-track-page="woocommerce_agentur_hannover">
	<header id="hero" class="blatt kopfteil">
		<p class="gegenstand">WooCommerce-Agentur Hannover · ein Entwickler, kein Team</p>
		<h1>WooCommerce in Hannover: Shops, die schnell laden, sauber messen und Ihnen gehören</h1>
		<p class="aufriss">Sie planen einen neuen Shop, stehen vor einem Relaunch oder Ihr WooCommerce-Shop hakt? Ich entwickle Ihren Shop und habe selbst einen Onlineshop betrieben. Deshalb schaue ich bei jeder Änderung darauf, was Ihnen nach dem Verkauf bleibt.</p>
		<p>Übernahme-Check <b class="zahl"><?php echo esc_html( $prices['check'] ); ?></b> netto · Neuer Shop ab <b class="zahl"><?php echo esc_html( $prices['new'] ); ?></b> netto<br>Antwort <?php echo esc_html( hu_response_promise_short() ); ?> · Sitz in Pattensen, Region Hannover</p>
		<div class="shop-wege">
			<a class="tun" href="<?php echo esc_url( $request ); ?>" data-track-action="shop_request_hero" data-track-category="lead_gen" data-track-section="hero">Shop-Projekt anfragen</a>
			<a href="#angebot">Bestehenden Shop prüfen lassen</a>
		</div>
		<a href="#beweis">Eigener Onlineshop: Conversion-Rate von <?php echo esc_html( implode( ' auf ', $results['Conversion-Rate'] ) ); ?></a>
	</header>

	<div class="blatt">
		<p>Ich bin Haşim Üner, WooCommerce-Entwickler aus Pattensen in der Region Hannover. Ich baue neue Shops und überarbeite bestehende ab <?php echo esc_html( $prices['new'] ); ?> netto. Der Übernahme-Check für einen bestehenden Shop kostet <?php echo esc_html( $prices['check'] ); ?> netto. Auf Ihre Anfrage antworte ich <?php echo esc_html( hu_response_promise_short() ); ?>.</p>

		<section>
			<h2 id="ausgangslagen">Was führt Sie zu mir?</h2>
			<ul>
				<li>Sie planen einen neuen Shop oder wollen vom alten System weg. <a href="#neubau">Neubau und Relaunch</a></li>
				<li>Ihr WooCommerce-Shop wird langsamer oder nach einem Update funktioniert die Kasse nicht mehr. <a href="#check">Übernahme-Check</a></li>
				<li>Sie verkaufen, aber pro Bestellung bleibt zu wenig übrig. <a href="#warenkorb">Den Warenkorbwert erhöhen</a></li>
				<li>Die Käufe in Meta oder Google passen nicht zu Ihren Bestellungen. <a href="#messung">Conversion-Tracking prüfen</a></li>
			</ul>
		</section>
		<section>
			<h2 id="ursache">Wo geht beim Verkauf Geld verloren?</h2>
			<p>Ein Shop scheitert selten am Design. Wer die Versandkosten erst nach Eingabe der Adresse sieht oder sich durch unnötige Felder klicken muss, bricht den Kauf womöglich an der Kasse ab. Genau dort setze ich mit der <a href="<?php echo esc_url( home_url( '/conversion-optimierung/' ) ); ?>">Optimierung des Kaufprozesses</a> an.</p>
			<p>Oft laden mehrere Plugins dieselben Funktionen. Das kostet Zeit und macht Updates riskant. Fehlen passende Sets und Angebote nach dem Kauf, bleibt es beim einzelnen Artikel. Und zählt die Werbeplattform denselben Kauf mehrfach, fließt mehr Budget in Anzeigen, als deren Ertrag rechtfertigt.</p>
		</section>
		<section>
			<h2 id="strecke">Vom Produkt bis zum nächsten Kauf</h2>
			<ol class="shop-strecke" role="list">
				<?php foreach ( $stages as $stage ) : ?>
					<li>
						<h3 id="<?php echo esc_attr( sanitize_title( $stage[0] ) ); ?>"><?php echo esc_html( $stage[0] ); ?></h3>
						<strong><?php echo esc_html( $stage[1] ); ?></strong>
						<p><?php echo esc_html( $stage[2] ); ?></p>
						<p><b>Ihr Ziel</b><br><?php echo esc_html( $stage[3] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</section>
		<section>
			<h2 id="beweis">Was sich in meinem eigenen Shop verändert hat</h2>
			<p>Ich habe nachhaltige Produkte über meinen eigenen Shopify-Shop verkauft. Die Fragen nach Checkout, Warenkorbwert und Messung stellen sich bei WooCommerce genauso.</p>
			<dl>
				<?php foreach ( $results as $metric => $values ) : ?>
					<div><dt><?php echo esc_html( $metric ); ?></dt><dd class="zahl"><?php echo esc_html( implode( ' → ', $values ) ); ?></dd></div>
				<?php endforeach; ?>
			</dl>
			<p>Ich habe Seiten und Checkout beschleunigt, Produkte genauer beschrieben und bessere Bilder gezeigt. Bundles, Upsells und Angebote direkt nach dem Checkout ergänzten den Einkauf. Für das Newsletter-Abo gab es einen Rabatt. Bei E-Mail-Marketing und bezahlten Anzeigen rechnete ich mit der Marge pro Bestellung.</p>
			<p>Mehr über <a href="<?php echo esc_url( home_url( '/hasim-uener/' ) ); ?>">meine Erfahrung als Shopbetreiber</a>. Die Ladezeit dieser Website können Sie selbst <a href="<?php echo esc_url( 'https://pagespeed.web.dev/analysis?url=' . rawurlencode( home_url( '/' ) ) ); ?>">bei PageSpeed Insights prüfen</a>.</p>
		</section>
		<section>
			<h2 id="angebot">Womit fangen Sie an und was kostet es?</h2>
			<h3 id="check">Übernahme-Check · <?php echo esc_html( $prices['check'] ); ?> netto</h3>
			<p>Bei einem langsamen oder instabilen Shop prüfe ich zuerst Plugins, Ladezeiten und den Weg durch die Kasse. Sie erhalten einen schriftlichen Befund mit Prioritäten.</p>
			<h3>Messung und Anzeigen</h3>
			<p>Ich richte <a href="<?php echo esc_url( home_url( '/ga4-tracking-setup/' ) ); ?>">Conversion-Tracking für Bestellungen</a> für <?php echo esc_html( $prices['tracking'] ); ?> netto ein. Die Einrichtung von <a href="<?php echo esc_url( home_url( '/server-side-tracking-b2b/' ) ); ?>">Server-Side-Tracking für Ihre Anzeigen</a> beginnt bei <?php echo esc_html( $prices['server'] ); ?> netto.</p>
			<h3 id="neubau">Neuer Shop oder Relaunch · ab <?php echo esc_html( $prices['new'] ); ?> netto</h3>
			<p>Ich plane mit Ihnen Sortiment, Datenübernahme, Versand und Zahlarten. Vor dem Start testen wir eine Bestellung bis zur Bestätigung. Für Angebote ohne Warenkorb können Sie eine <a href="<?php echo esc_url( home_url( '/wordpress-website-erstellen-lassen/' ) ); ?>">WordPress-Website für Kundenanfragen</a> beauftragen.</p>
			<h3>Laufende Betreuung · <?php echo esc_html( $prices['care'] ); ?> netto im Monat</h3>
			<p>Bei der <a href="<?php echo esc_url( home_url( '/wordpress-wartung/' ) ); ?>">WordPress-Wartung für Shops</a> prüfe ich neben Updates und Backups auch Warenkorb und Kasse.</p>
			<a class="tun" href="<?php echo esc_url( $request ); ?>" data-track-action="shop_request_angebot" data-track-category="lead_gen" data-track-section="angebot">Shop-Projekt anfragen</a>
		</section>
		<section>
			<h2 id="zusammenarbeit">Wer betreut den Shop und wem gehört er?</h2>
			<p>Sie sprechen direkt mit mir. Ich entwickle den Shop und richte Hosting, Zahlungsanbieter, Tag Manager und Tracking auf Ihren Namen ein. Nach der Übergabe können Sie mich ersetzen. Das ist Absicht.</p>
			<p>AGB, Widerrufsbelehrung und Datenschutzerklärung kommen von Ihnen oder Ihrem Rechtstexte-Anbieter. Ich binde sie technisch ein und setze Bestellbutton und Preisangaben um. Ich leiste keine Rechtsberatung.</p>
			<p>Für die Wartung gilt eine garantierte Reaktionszeit. Wenn Sie nachts oder am Wochenende einen Notdienst brauchen, bin ich der falsche Ansprechpartner.</p>
		</section>
		<section>
			<h2 id="anfrage">Was soll Ihr Shop besser können?</h2>
			<p>Schicken Sie mir Ihre Anfrage. Ich antworte <?php echo esc_html( hu_response_promise_short() ); ?> mit Rückfragen oder einem Terminvorschlag. Danach erhalten Sie eine schriftliche Einschätzung mit Preis.</p>
			<form action="<?php echo esc_url( home_url( '/kontakt/' ) ); ?>" method="get">
				<input type="hidden" name="type" value="project">
				<input type="hidden" name="focus" value="woocommerce">
				<label for="shop-url">Shop-Adresse (optional)</label>
				<div class="shop-wege">
					<input type="text" inputmode="url" autocomplete="url" id="shop-url" name="url">
					<button class="tun" type="submit" data-track-action="shop_request_anfrage" data-track-category="lead_gen" data-track-section="anfrage">Shop-Projekt anfragen</button>
				</div>
			</form>
		</section>
		<section>
			<h2 id="fragen">Häufige Fragen zu WooCommerce</h2>
			<?php foreach ( hu_shop_faq_items() as $item ) : ?>
				<h3><?php echo esc_html( $item['question'] ); ?></h3>
				<p><?php
				$answer = esc_html( $item['answer'] );
				if ( isset( $item['anchor'] ) ) {
					$answer = str_replace( $item['anchor'], '<a href="' . esc_url( $item['target'] ) . '">' . esc_html( $item['anchor'] ) . '</a>', $answer );
				}
				echo wp_kses_post( $answer );
				?></p>
			<?php endforeach; ?>
		</section>
	</div>
</div>
<?php get_footer(); ?>
