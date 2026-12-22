<?php
/**
 * Template Name: WooCommerce Agentur Hannover
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$prices  = hu_shop_prices();
$domdar  = hu_domdar_profile();
$results = hu_own_shop_results();
$request = hu_get_contact_intake_url( 'project', 'woocommerce' );
$images  = get_stylesheet_directory_uri() . '/assets/img/';
$cases   = [
	[ '#neubau', 'Sie planen einen neuen Shop oder wollen das System wechseln.', 'Neubau und Relaunch' ],
	[ '#check', 'Der Shop wird langsamer. Nach dem letzten Update hakt die Kasse.', 'Übernahme-Check' ],
	[ '#warenkorb', 'Sie verkaufen, aber pro Bestellung bleibt zu wenig übrig.', 'Warenkorbwert erhöhen' ],
	[ '#messung', 'Die Kaufzahlen bei Meta oder Google passen nicht zu Ihren Bestellungen.', 'Conversion-Tracking prüfen' ],
];
// Station, Risiko, Umsetzung, Händlerziel und Linienzeichnung.
$stages = [
	'produktseite' => [
		'Produktseite', 'Was kostet der Versand?',
		'Ich zeige die Versandkosten beim Preis. Schnelle Bilder und genaue Beschreibungen klären die letzten Fragen zum Produkt.',
		'Weniger Rückfragen und Absprünge.',
		'M7 28a17 17 0 0 1 34 0ZM20 28v13h8V28M15 41h18M11 33l-3 3m29-3 3 3',
	],
	'warenkorb' => [
		'Warenkorb', 'Ist die Birne dabei?',
		'Ich zeige, was mitgeliefert wird. Fehlt das Leuchtmittel, lässt es sich passend zur Lampe als Set bestellen.',
		'Ein höherer Warenkorbwert.',
		'M3 9h6l6 23h22l5-16H11M21 21v6m8-6v6M20 40a2 2 0 1 1-4 0 2 2 0 1 1 4 0m17 0a2 2 0 1 1-4 0 2 2 0 1 1 4 0',
	],
	'checkout' => [
		'Checkout', 'Muss ich ein Konto anlegen?',
		'Ich ermögliche den Gastkauf, kürze das Formular und binde die Zahlungsarten ein, die Ihre Kunden nutzen.',
		'Weniger Abbrüche an der Kasse.',
		'M8 10h32a3 3 0 0 1 3 3v22a3 3 0 0 1-3 3H8a3 3 0 0 1-3-3V13a3 3 0 0 1 3-3ZM5 19h38M11 30h9m11-2 3 3 5-6',
	],
	'nachkauf' => [
		'Bestätigung & Nachkauf', 'Wie finde ich den Shop wieder?',
		'Nach dem Kauf platziere ich ein passendes Folgeangebot und zeige, was ein Newsletter-Abo bringt.',
		'Wiederkäufe ohne neue Werbekosten.',
		'M5 14h38v25H5ZM5 14l19 15 19-15M5 39l14-14m24 14L29 25M18 7h12',
	],
	'messung' => [
		'Messung', 'Zählt dieser Kauf doppelt?',
		'Ich gleiche Bestellnummer und Wert mit den gemessenen Käufen ab. Auf Wunsch richte ich die Messung serverseitig ein.',
		'Anzeigen auf echte Bestellungen optimieren.',
		'M7 5v36h36M15 34v-9m10 9V17m10 17v-6M31 16l4 4 8-10',
	],
];

get_header();
?>
<div class="doku shop-h" data-motion-page data-track-page="woocommerce_agentur_hannover">
	<header id="hero" class="blatt shop-cover">
		<div>
			<p class="shop-label">WooCommerce-Agentur Hannover · ein Entwickler, kein Team</p>
			<h1>WooCommerce in Hannover: Shops, die schnell laden, sauber messen und <em>Ihnen gehören</em></h1>
			<p class="shop-lead">Ich entwickle neue Shops, begleite Relaunches und behebe Fehler an der Kasse. Wie in meinem eigenen Onlineshop rechne ich mit der Marge. Was bleibt Ihnen nach Einkauf, Versand und Werbung?</p>
			<div class="shop-wege">
				<a class="tun" href="<?php echo esc_url( $request ); ?>" data-track-action="shop_request_hero" data-track-category="lead_gen" data-track-section="hero">Shop-Projekt anfragen <span aria-hidden="true">→</span></a>
				<a href="#angebot">Bestehenden Shop prüfen lassen</a>
			</div>
			<p class="shop-meta">Übernahme-Check <b><?php echo esc_html( $prices['check'] ); ?></b> · Neuer Shop ab <b><?php echo esc_html( $prices['new'] ); ?></b> · jeweils netto<br>Antwort <?php echo esc_html( hu_response_promise_short() ); ?> · Pattensen, Region Hannover</p>
		</div>
		<div class="shop-product">
			<figure class="shop-demo">
				<img width="1120" height="1400" fetchpriority="high" src="<?php echo esc_url( $images . 'shop-leuchte-tag-1120.webp' ); ?>" srcset="<?php echo esc_url( $images . 'shop-leuchte-tag-560.webp' ); ?> 560w, <?php echo esc_url( $images . 'shop-leuchte-tag-800.webp' ); ?> 800w, <?php echo esc_url( $images . 'shop-leuchte-tag-1120.webp' ); ?> 1120w" sizes="(min-width: 1200px) 495px, (min-width: 900px) 41vw, 92vw" alt="Orange Tischleuchte mit rundem Schirm auf einem hellen Steinsockel.">
				<img width="1120" height="1400" decoding="async" fetchpriority="low" src="<?php echo esc_url( $images . 'shop-leuchte-abend-1120.webp' ); ?>" srcset="<?php echo esc_url( $images . 'shop-leuchte-abend-560.webp' ); ?> 560w, <?php echo esc_url( $images . 'shop-leuchte-abend-800.webp' ); ?> 800w, <?php echo esc_url( $images . 'shop-leuchte-abend-1120.webp' ); ?> 1120w" sizes="(min-width: 1200px) 495px, (min-width: 900px) 41vw, 92vw" alt="Die eingeschaltete Leuchte wirft warmes Licht auf ein Sideboard am Abend.">
				<figcaption>
					<div><small>Produktdemo</small>Tischleuchte in Orange</div>
					<label><input type="checkbox" role="switch" aria-label="Abendlicht"><span aria-hidden="true">Abendlicht</span></label>
				</figcaption>
			</figure>
			<button class="shop-start" type="button" hidden>3D-Demo starten</button>
			<span class="shop-status" role="status"></span>
			<figure class="shop-viewer" aria-label="Interaktive Tischleuchte" hidden>
				<canvas tabindex="0" aria-label="Tischleuchte. Zum Drehen ziehen oder Pfeiltasten verwenden."></canvas>
				<div class="headbar"><button class="film" type="button"><i aria-hidden="true"></i><span>Film starten</span></button>
				<button type="button" class="photo">Foto</button>
				<button class="expand" type="button" aria-label="Großansicht öffnen"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 10V4h6m4 0h6v6m0 4v6h-6m-4 0H4v-6"/></svg></button></div>
				<div class="panel">
					<div class="tools"><button class="assembly" type="button" aria-pressed="false"><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.55"><path d="M2 7l10-5 10 5-10 5zM2 12l10 5 10-5M2 17l10 5 10-5"/></svg><span>Aufbau</span></button><span class="hint">Ziehen zum Drehen</span></div>
					<div class="deck">
						<div class="options">
							<div class="colors" role="group" aria-label="Lackfarbe">
								<button type="button" style="--finish:#eb5210" aria-label="Mandarine" aria-pressed="true"></button>
								<button type="button" style="--finish:#eddfbc" aria-label="Elfenbein" aria-pressed="false"></button>
								<button type="button" style="--finish:#234539" aria-label="Tannengrün" aria-pressed="false"></button>
								<button type="button" style="--finish:#71222c" aria-label="Bordeaux" aria-pressed="false"></button>
							</div>
							<label class="light"><svg aria-hidden="true" viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="1.6" fill="none"><circle cx="12" cy="12" r="4"/><path d="M12 1v4m0 14v4M1 12h4m14 0h4M4 4l3 3m10 10 3 3M4 20l3-3M17 7l3-3"/></svg><input type="range" min="0" max="100" value="15" aria-label="Licht dimmen"></label>
						</div>
						<div class="names"><span aria-live="polite">Mandarine</span><span>Licht dimmen</span></div>
					</div>
				</div>
			</figure>
			<dialog class="shop-dialog" aria-label="Großansicht der Tischleuchte"></dialog>
		</div>
		<a class="shop-proof-link" href="#beweis">Domdar · Mein früherer Shopify-Shop <strong>Conversion-Rate von <?php echo esc_html( implode( ' auf ', $results['Conversion-Rate'] ) ); ?></strong><span aria-hidden="true">↓</span></a>
	</header>

	<div class="blatt">
		<p class="shop-answer">Ich bin Haşim Üner, WooCommerce-Entwickler aus Pattensen in der Region Hannover. Ich entwickle neue Shops und realisiere Relaunches ab <?php echo esc_html( $prices['new'] ); ?> netto. Der Übernahme-Check für einen bestehenden Shop kostet <?php echo esc_html( $prices['check'] ); ?> netto. Auf Ihre Anfrage antworte ich <?php echo esc_html( hu_response_promise_short() ); ?>.</p>
		<section class="shop-split">
			<div><p class="shop-label">Einstieg</p><h2 id="ausgangslagen">Wo stehen Sie mit Ihrem Shop?</h2></div>
			<ul class="shop-cases" role="list">
				<?php foreach ( $cases as $case ) : ?>
					<li><a href="<?php echo esc_url( $case[0] ); ?>"><?php echo esc_html( $case[1] ); ?><small><?php echo esc_html( $case[2] ); ?></small></a></li>
				<?php endforeach; ?>
			</ul>
		</section>
		<section class="shop-split">
			<div><p class="shop-label">Ursachen</p><h2 id="ursache">Der Kunde war schon an der Kasse. <em>Warum ist er weg?</em></h2></div>
			<div>
				<p>Ein Shop scheitert selten am Design. Stellen Sie sich vor, Sie wollen die Leuchte von oben kaufen. Erst nach Eingabe Ihrer Adresse erfahren Sie, was der Versand kostet. Dann verlangt der Shop ein Kundenkonto. Würden Sie weiterklicken?</p>
				<p>Andere Verluste fallen erst in der Abrechnung auf. Plugins bremsen die Produktseite und machen Updates riskant. Ohne passendes Zubehör bleibt es beim einzelnen Artikel. Zählt die Werbeplattform einen Kauf doppelt, wirkt selbst eine teure Anzeige rentabel.</p>
				<p>Für die <a href="<?php echo esc_url( home_url( '/conversion-optimierung/' ) ); ?>">Optimierung des Kaufprozesses</a> gehe ich deshalb eine Bestellung komplett durch, vom Produktbild bis zum Eintrag im Werbekonto.</p>
			</div>
		</section>
	</div>

	<section class="shop-path">
		<div class="blatt">
			<p class="shop-label">Der Kaufweg · Beispiel Tischleuchte</p>
			<h2 id="strecke">Was zwischen Klick und Kauf zählt</h2>
			<ol class="shop-strecke" data-motion="linie" data-motion-track role="list">
				<?php foreach ( $stages as $key => $stage ) : ?>
					<li data-motion-step>
						<svg aria-hidden="true" viewBox="0 0 48 48" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="<?php echo esc_attr( $stage[4] ); ?>"/></svg>
						<h3 id="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $stage[0] ); ?></h3>
						<em><?php echo esc_html( $stage[1] ); ?></em>
						<p><?php echo esc_html( $stage[2] ); ?></p>
						<p><small>Ihr Ziel</small><?php echo esc_html( $stage[3] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</section>

	<section class="shop-proof">
		<div class="blatt">
			<div class="shop-columns">
				<div>
					<p class="shop-label">Domdar · Mein früherer Shopify-Shop</p>
					<h2 id="beweis">Wie viel bleibt pro Bestellung?</h2>
					<p>Ich verkaufte nachhaltige Haushaltsprodukte. Bei meinen luftdichten Vorratsgläsern aus Borosilikatglas konnte der Kunde zwischen Kork und Bambus wählen. Für mich als Händler kam eine zweite Frage dazu. Lohnt es sich, die Gläser einzeln zu bewerben oder als Set?</p>
				</div>
				<div>
					<?php get_template_part( 'template-parts/domdar' ); ?>
					<a href="<?php echo esc_url( $domdar['instagram'] ); ?>" data-track-action="shop_domdar_instagram" data-track-category="proof" data-track-section="shop_proof">Neue Bildentwürfe · Domdar auf Instagram ↗</a>
				</div>
			</div>
			<dl>
				<?php foreach ( $results as $metric => $values ) : ?>
					<div><dt><?php echo esc_html( $metric ); ?></dt><dd><span><?php echo esc_html( $values[0] ); ?></span> → <b><?php echo esc_html( $values[1] ); ?></b></dd></div>
				<?php endforeach; ?>
			</dl>
			<div class="shop-columns">
				<p>Ich überarbeitete Fotos und Produkttexte für die Suche, bot Sets an und verkürzte den Weg durch die Kasse. Nach dem Kauf folgten passende Angebote per E-Mail.</p>
				<p>Mit Server-Side-Tracking erfasste ich Bestellungen. Für Anzeigen und Newsletter-Rabatte rechnete ich aus, wie viel Marge nach dem Verkauf blieb. Genau diese Rechnung prüfe ich heute auch bei WooCommerce.</p>
			</div>
			<p class="shop-source"><?php echo esc_html( $domdar['note'] ); ?></p>
			<a href="<?php echo esc_url( home_url( '/hasim-uener/' ) ); ?>">Mehr über meine Erfahrung als Shopbetreiber</a>
		</div>
	</section>
	<div class="blatt">
		<section class="shop-split">
			<div>
				<p class="shop-label">Leistungen · Nettopreise</p>
				<h2 id="angebot">Was kostet Ihr nächster Schritt?</h2>
				<p>Wenn Ihr Shop bereits läuft, beginne ich mit einem Befund. So wissen Sie vor einem Relaunch, was Sie behalten können.</p>
				<a class="tun" href="<?php echo esc_url( $request ); ?>" data-track-action="shop_request_angebot" data-track-category="lead_gen" data-track-section="angebot">Shop-Projekt anfragen <span aria-hidden="true">→</span></a>
			</div>
			<div class="shop-offers">
				<h3 id="check">Übernahme-Check <b><?php echo esc_html( $prices['check'] ); ?></b></h3>
				<p>Ich prüfe Plugins, Ladezeiten und die Kasse. Sie erhalten einen schriftlichen Befund mit Prioritäten. Der Check beginnt erst mit Ihrem Auftrag.</p>
				<h3>Conversion-Tracking <b><?php echo esc_html( $prices['tracking'] ); ?></b></h3>
				<p>Ich richte <a href="<?php echo esc_url( home_url( '/ga4-tracking-setup/' ) ); ?>">Conversion-Tracking für Bestellungen</a> ein und prüfe, ob Kauf und Bestellwert zusammenpassen.</p>
				<h3>Server-Side-Tracking <b>ab <?php echo esc_html( $prices['server'] ); ?></b></h3>
				<p>Wenn die Messung im Browser an ihre Grenzen stößt, richte ich <a href="<?php echo esc_url( home_url( '/server-side-tracking-b2b/' ) ); ?>">Server-Side-Tracking für Ihre Anzeigen</a> ein.</p>
				<h3 id="neubau">Neuer Shop oder Relaunch <b>ab <?php echo esc_html( $prices['new'] ); ?></b></h3>
				<p>Wir klären Sortiment, Datenübernahme, Versand und Zahlarten. Vor dem Start testen wir den Kauf bis zur Bestätigung. Sie verkaufen ohne Warenkorb? Dafür gibt es die <a href="<?php echo esc_url( home_url( '/wordpress-website-erstellen-lassen/' ) ); ?>">WordPress-Website für Kundenanfragen</a>.</p>
				<h3 class="shop-monat">Laufende Betreuung <b><?php echo esc_html( $prices['care'] ); ?> / Monat</b></h3>
				<p>Die <a href="<?php echo esc_url( home_url( '/wordpress-wartung/' ) ); ?>">WordPress-Wartung für Shops</a> umfasst Updates und Backups. Ich prüfe auch regelmäßig, ob Warenkorb und Kasse funktionieren.</p>
			</div>
		</section>
		<section class="shop-split shop-person">
			<img width="480" height="600" src="<?php echo esc_url( $images . 'hasim-freelancer-portrait-480x600.webp' ); ?>" loading="lazy" alt="Haşim Üner, WooCommerce-Entwickler aus Pattensen">
			<div>
				<p class="shop-label">Zusammenarbeit mit Haşim Üner</p>
				<h2 id="zusammenarbeit">Sie sprechen direkt mit mir. <em>Auch nach dem Start.</em></h2>
				<p>Ich baue Ihren Shop. Hosting, Zahlungsanbieter, Tag Manager und Tracking laufen auf Ihren Namen.</p>
				<blockquote><?php echo esc_html( HU_HANDOVER_PROMISE ); ?></blockquote>
				<p>AGB, Widerrufsbelehrung und Datenschutzerklärung kommen von Ihnen oder Ihrem Rechtstexte-Anbieter. Ich binde sie technisch ein und setze Bestellbutton und Preisangaben um. Ich leiste keine Rechtsberatung.</p>
				<p>Für die Wartung gilt eine garantierte Reaktionszeit. Einen Notdienst nachts oder am Wochenende biete ich nicht an.</p>
				<a href="<?php echo esc_url( 'https://pagespeed.web.dev/analysis?url=' . rawurlencode( home_url( '/' ) ) ); ?>">Ladezeit meiner Website bei PageSpeed Insights prüfen</a>
			</div>
		</section>
	</div>
	<section class="shop-contact">
		<div class="blatt shop-split">
			<div><p class="shop-label">Projektanfrage</p><h2 id="anfrage">Was soll Ihr Shop besser können?</h2></div>
			<div>
				<p>Schicken Sie mir Ihre Anfrage. Ich antworte <?php echo esc_html( hu_response_promise_short() ); ?> mit Rückfragen oder einem Terminvorschlag. Danach erhalten Sie eine schriftliche Einschätzung mit Preis.</p>
				<form action="<?php echo esc_url( home_url( '/kontakt/' ) ); ?>" method="get">
					<input type="hidden" name="type" value="project">
					<input type="hidden" name="focus" value="woocommerce">
					<label for="shop-url">Shop-Adresse (optional)</label>
					<div class="shop-wege">
						<input type="text" inputmode="url" autocomplete="url" id="shop-url" name="url">
						<button class="tun" type="submit" data-track-action="shop_request_anfrage" data-track-category="lead_gen" data-track-section="anfrage">Shop-Projekt anfragen <span aria-hidden="true">→</span></button>
					</div>
					<small>Weiter zum Formular · Ihr Shop-Vorhaben ist dort vorausgewählt.</small>
				</form>
			</div>
		</div>
	</section>
	<section class="blatt shop-split shop-faq" data-motion="rueckmeldung">
		<div><p class="shop-label">Häufige Fragen</p><h2 id="fragen">Vor dem Auftrag</h2></div>
		<div>
			<?php foreach ( hu_shop_faq_items() as $item ) : ?>
				<details>
					<summary><h3><?php echo esc_html( $item['question'] ); ?></h3></summary>
					<p><?php
					$answer = esc_html( $item['answer'] );
					if ( isset( $item['anchor'] ) ) {
						$answer = str_replace( $item['anchor'], '<a href="' . esc_url( $item['target'] ) . '">' . esc_html( $item['anchor'] ) . '</a>', $answer );
					}
					echo wp_kses_post( $answer );
					?></p>
				</details>
			<?php endforeach; ?>
		</div>
	</section>
</div>
<?php get_footer(); ?>
