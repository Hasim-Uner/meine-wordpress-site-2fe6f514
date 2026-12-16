<?php
/**
 * Template Name: Webdesign Hannover
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$projects = array_column( hu_website_reference_projects(), null, 'name' );
$e3       = $projects['E3 New Energy'];
$rat      = array_column( hu_public_reference_projects(), null, 'name' )['kurdischer-rat.org'];
$images   = get_stylesheet_directory_uri() . '/assets/img/';
$steps    = [
	[ 'Startseite', $e3['screenshot'], $e3['alt'], 'Zwei Angebote, zwei Einstiege', 'Wer schon einen Hersteller im Kopf hat, wählt auf der Startseite direkt die passende Wärmepumpe.' ],
	[ 'Angebot', 'webdesign-e3.webp', 'Viessmann-Wärmepumpe neben dem direkten Einstieg ins Anfrageformular', 'Vom Gerät zum Angebot', 'Auf der Produktseite stehen Modell, Einbausituation und der Weg zum Formular zusammen. Wer noch vergleicht, findet darunter die Vorteile.' ],
	[ 'Anfrage', 'webdesign-form.webp', 'Erster Formularschritt mit vier Antworten zur vorhandenen Heizung', '„Womit wird aktuell geheizt?“', 'Diese Frage können viele Eigentümer sofort beantworten. Das Formular fragt Schritt für Schritt weiter. Die Angaben gehen ins Vertriebssystem.' ],
];
$domdar  = hu_domdar_profile();
$request = hu_get_contact_intake_url( 'project', 'website' );
$offer   = hu_get_commercial_route( 'website' ) . '#angebot';
get_header();
?>
<div class="doku wd" data-track-page="webdesign_hannover">
	<header class="blatt wd-cover">
		<div>
			<p class="gegenstand">Haşim Üner · WordPress &amp; Design</p>
			<h1>Webdesign<br><em>Hannover.</em></h1>
			<p class="aufriss">Ich gestalte WordPress-Websites für Unternehmen in Hannover und der Region. Mit Ihnen entwickle ich den Weg vom ersten Blick aufs Angebot bis zur Anfrage oder Bestellung.</p>
			<a class="tun" href="<?php echo esc_url( $request ); ?>" data-track-action="webdesign_request" data-track-category="lead_gen" data-track-section="hero">Projekt anfragen <span aria-hidden="true">→</span></a>
			<a class="textlink" href="#kosten" data-track-action="webdesign_costs" data-track-category="navigation" data-track-section="hero">Preise ansehen ↓</a>
		</div>
		<figure class="wd-shop">
			<?php get_template_part( 'template-parts/domdar', null, [ 'hero' => true ] ); ?>
			<figcaption>
				<p class="gegenstand">Domdar · Mein früherer Shop · Neue Bildentwürfe</p>
				<a class="textlink" href="#domdar">Zur Shopgeschichte ↓</a>
			</figcaption>
		</figure>
	</header>
	<nav class="blatt wd-nav" aria-label="Auf dieser Seite">
		<a href="#domdar">Shop</a><a href="#arbeiten">Energie &amp; NGO</a><a href="#agentur">White-Label</a><a href="#ablauf">Ablauf</a><a href="#kosten">Kosten</a><a href="#fragen">FAQ</a>
	</nav>
	<section class="wd-paper" id="domdar" aria-labelledby="wd-own">
		<div class="blatt wd-split">
			<div>
				<p class="gegenstand">Domdar · E-Commerce · Shopify</p>
				<h2 class="kopf" id="wd-own">Ein Glas oder <em>ein ganzes Set?</em></h2>
				<p>In meinem Shop Domdar verkaufte ich nachhaltige Haushaltsartikel. Bei den luftdichten Vorratsgläsern aus Borosilikatglas konnten Kunden zwischen Bambus und Kork wählen.</p>
				<p>Ich überarbeitete die Produktfotos, schrieb die Beschreibungen und stellte Sets zusammen. Im Warenkorb zeigte ich passende Ergänzungen. An der Kasse strich ich unnötige Schritte.</p>
				<a class="textlink" href="<?php echo esc_url( $domdar['instagram'] ); ?>" data-track-action="webdesign_sample_1" data-track-category="proof" data-track-section="examples">Domdar auf Instagram ↗</a>
			</div>
			<div>
				<h3>Vom Suchergebnis bis zum nächsten Einkauf</h3>
				<p>Ich kümmerte mich um Suchmaschinenoptimierung und Anzeigen, testete Rabatte und schrieb E-Mails mit Folgeangeboten. Über Server-Side-Tracking erfasste ich Bestellungen für die Auswertung der Kampagnen.</p>
				<dl>
					<?php foreach ( hu_own_shop_results() as $metric => $values ) : ?>
						<div><dt><?php echo esc_html( $metric ); ?></dt><dd><?php echo esc_html( implode( ' → ', $values ) ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
				<p class="wd-note"><?php echo esc_html( $domdar['note'] ); ?></p>
			</div>
		</div>
	</section>
	<section class="tafel wd-work" id="arbeiten" aria-labelledby="wd-proof">
		<div class="blatt">
			<p class="gegenstand">E3 New Energy · Leadgenerierung</p>
			<h2 class="kopf" id="wd-proof">Wie wird aus einem Besuch <em>eine Anfrage?</em></h2>
			<p class="aufriss">Für E3 New Energy habe ich die bestehende Website weiterentwickelt. Mein Beitrag reicht von den Landingpages über die Formulare und das Tracking bis zur Übergabe ins CRM.</p>
			<fieldset class="wd-samples">
				<legend class="nur-vorlesen">Schritt auf der E3-Website auswählen</legend>
				<?php foreach ( $steps as $index => $step ) : ?>
					<input class="nur-vorlesen" type="radio" name="arbeitsprobe" id="wd-<?php echo (int) $index; ?>" <?php echo 0 === $index ? 'checked' : ''; ?> aria-controls="wd-example-<?php echo (int) $index; ?>">
					<label for="wd-<?php echo (int) $index; ?>"><span>0<?php echo (int) $index + 1; ?></span> <?php echo esc_html( $step[0] ); ?></label>
					<figure id="wd-example-<?php echo (int) $index; ?>">
						<a class="wd-print" href="<?php echo esc_url( $images . $step[1] ); ?>" aria-label="<?php echo esc_attr( $step[0] . ' vergrößern' ); ?>">
							<img src="<?php echo esc_url( $images . $step[1] ); ?>" width="960" height="600" alt="<?php echo esc_attr( $step[2] ); ?>" loading="lazy">
						</a>
						<figcaption><h3><?php echo esc_html( $step[3] ); ?></h3><p><?php echo esc_html( $step[4] ); ?></p></figcaption>
					</figure>
				<?php endforeach; ?>
			</fieldset>
			<a class="textlink" href="<?php echo esc_url( $e3['url'] ); ?>" data-track-action="webdesign_sample_2" data-track-category="proof" data-track-section="examples">E3 New Energy ansehen ↗</a>
			<div class="wd-ngo">
				<div>
					<p class="gegenstand">Kurdischer Rat · NGO</p>
					<h3>Wer spricht hier und wie kann ich mitmachen?</h3>
					<p>Beim Kurdischen Rat habe ich die Inhalte so geordnet, dass Auftrag und Beteiligung gleich am Anfang stehen. Hinter der Website können die Verantwortlichen Änderungen vor der Veröffentlichung prüfen und frühere Fassungen nachvollziehen.</p>
					<a class="textlink" href="<?php echo esc_url( $rat['url'] ); ?>" data-track-action="webdesign_sample_3" data-track-category="proof" data-track-section="examples">Kurdischer Rat ansehen ↗</a>
				</div>
				<img src="<?php echo esc_url( $images . 'webdesign-rat.webp' ); ?>" width="1120" height="700" loading="lazy" alt="Startseite des Kurdischen Rats mit den Einstiegen Mitmachen und Über uns">
			</div>
		</div>
	</section>
	<section class="blatt wd-split" id="agentur" aria-labelledby="wd-label">
		<div>
			<p class="gegenstand">White-Label für Agenturen</p>
			<h2 class="kopf" id="wd-label">Ihr Kunde. <em>Ihr Auftritt.</em></h2>
			<p>Sie führen das Projekt und bleiben Ansprechpartner. Ich setze die vereinbarten Teile in WordPress unter Ihrem Namen um und dokumentiere die Übergabe für Ihr Team.</p>
			<a class="textlink" href="<?php echo esc_url( hu_get_commercial_route( 'whitelabel' ) ); ?>" data-track-action="webdesign_whitelabel" data-track-category="navigation" data-track-section="agency">White-Label-Zusammenarbeit →</a>
		</div>
		<div class="wd-flows">
			<h3>E-Commerce</h3>
			<p>Ich setze Ihr Produktlayout in WooCommerce um und prüfe mit einer Testbestellung, ob die Kaufmessung den richtigen Bestellwert erfasst.</p>
			<p class="wd-flow">Produkt <span>→</span> Kasse <span>→</span> Kaufmessung</p>
			<h3>B2B-Leadgenerierung</h3>
			<p>Ich baue die Landingpage und das Formular. Mit einer Testanfrage prüfe ich, ob der Vertrieb die Angaben und die vereinbarte Herkunft im CRM sieht.</p>
			<p class="wd-flow">Landingpage <span>→</span> Formular <span>→</span> CRM</p>
		</div>
	</section>
	<section class="wd-paper" id="ablauf" aria-labelledby="wd-process">
		<div class="blatt wd-split">
			<div>
				<p class="gegenstand">Webdesign und Relaunch</p>
				<h2 class="kopf" id="wd-process">„Kommen Sie auch <em>nach Garbsen?“</em></h2>
				<p class="aufriss">Wenn ein Betrieb diese Frage täglich hört, gehört das Einsatzgebiet direkt zum Angebot. Daneben zeige ich einen Umbau aus der Region und den Weg zum Ortstermin.</p>
			</div>
			<ol>
				<li><strong>Was fragen Ihre Kunden?</strong>Wir sammeln Fragen, Fotos und Arbeitsbeispiele. Daraus entsteht die Reihenfolge der Inhalte. Für die wichtigsten Leistungen legen wir fest, welche Seite die jeweilige Suchanfrage beantwortet.</li>
				<li><strong>Wie wirkt der Entwurf auf dem Handy?</strong>Wir testen die Hauptseite mit Ihren Farben und Schriften am Smartphone und am Rechner. Bleibt das entscheidende Bilddetail sichtbar? Lässt sich ein Termin mit dem Daumen anfragen?</li>
				<li><strong>Was passiert beim Start?</strong>Ich setze die Seiten in WordPress um, prüfe die Weiterleitungen und schicke eine Testanfrage. Nach Ihrer Freigabe geht die Website online. Ich zeige Ihnen, wie Sie Texte und Bilder selbst ändern.</li>
			</ol>
		</div>
	</section>
	<section id="kosten" class="blatt wd-split" aria-labelledby="wd-price">
		<div>
			<p class="gegenstand">Preisbeispiele · netto</p>
			<h2 class="kopf" id="wd-price">Was kostet Webdesign <em>in Hannover?</em></h2>
			<p>Bei mir beginnt eine neue WordPress-Website bei <?php echo esc_html( hu_freelancer_website_price( true ) ); ?>. Darin stecken das Grundsystem und die erste Hauptseite mit einem bewährten Layout in Ihren Farben und Schriften.</p>
			<a class="tun" href="<?php echo esc_url( $offer ); ?>" data-track-action="webdesign_calculate" data-track-category="navigation" data-track-section="price">Preis und Bauzeit berechnen →</a>
		</div>
		<div>
			<h3>Ein Beispiel mit vier Seiten</h3>
			<p>Eine Hauptseite und drei Standardseiten, etwa Leistungen, Team und Kontakt. Sie liefern die Texte.</p>
			<dl>
				<?php
				$variants = [
					'Neubau mit Basisgestaltung' => hu_website_quote( 4 ),
					'Neubau mit einem eigenen Layout' => hu_website_quote( 4, 'neubau', false, [ 'design' => 'neu' ] ),
					'Relaunch mit einem eigenen Layout' => hu_website_quote( 4, 'relaunch', false, [ 'design' => 'neu' ] ),
				];
				foreach ( $variants as $label => $variant ) :
					?>
					<div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( hu_format_eur( $variant['price'] ) ); ?></dd></div>
				<?php endforeach; ?>
			</dl>
			<p>Ein eigenes Layout umfasst den Entwurf für Desktop und Mobil. Sie können es mehrfach verwenden. Hosting, externe Lizenzen und zusätzliche Texte kommen bei Bedarf hinzu.</p>
			<p>Nur die Betreuung wechselt? Dann prüfe ich bei einer <a class="satzlink" href="<?php echo esc_url( hu_get_commercial_route( 'takeover' ) ); ?>" data-track-action="webdesign_takeover" data-track-category="navigation" data-track-section="price">WordPress-Übernahme</a>, was bleiben kann.</p>
		</div>
	</section>
	<section class="blatt wd-split wd-faq" aria-labelledby="fragen">
		<div>
			<p class="gegenstand">Häufige Fragen</p>
			<h2 class="kopf" id="fragen">Vor dem <em>Entwurf.</em></h2>
		</div>
		<div>
			<?php foreach ( hu_webdesign_faq_items() as $item ) : ?>
				<details name="wd-fragen">
					<summary><h3><?php echo esc_html( $item['question'] ); ?></h3></summary>
					<p><?php
					$answer = esc_html( $item['answer'] );
					if ( isset( $item['anchor'] ) ) {
						$answer = str_replace( $item['anchor'], '<a class="satzlink" href="' . esc_url( $item['target'] ) . '" data-track-action="webdesign_faq_calculate" data-track-category="navigation" data-track-section="faq">' . esc_html( $item['anchor'] ) . '</a>', $answer );
					}
					echo wp_kses_post( $answer );
					?></p>
				</details>
			<?php endforeach; ?>
		</div>
	</section>
	<section class="wd-close tafel" aria-labelledby="wd-contact">
		<div class="blatt wd-split">
			<img src="<?php echo esc_url( $images . 'hasim-freelancer-portrait-480x600.webp' ); ?>" width="480" height="600" alt="Haşim Üner" loading="lazy">
			<div>
				<p class="gegenstand">Haşim Üner · Pattensen bei Hannover</p>
				<h2 class="kopf" id="wd-contact">Was soll Ihre Website <em>leichter machen?</em></h2>
				<p>Schicken Sie mir eine Frage, die Ihre Kunden immer wieder stellen, und, falls vorhanden, den Link zu Ihrer Website. Für einen persönlichen Termin komme ich in Hannover und der Region zu Ihnen.</p>
				<a class="tun" href="<?php echo esc_url( $request ); ?>" data-track-action="webdesign_close" data-track-category="lead_gen" data-track-section="close">Projekt beschreiben <span aria-hidden="true">→</span></a>
			</div>
		</div>
	</section>
</div>
<?php get_footer(); ?>
