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
$examples = [
	'hasimuener.org' => [ 'Journal', 'Wo beginnt der Text?', 'In meinem eigenen Journal geben die große Überschrift und der freie Raum dem Titel den Vorrang. Beim Lesen hält eine schmale Textspalte die Zeilen kurz.' ],
	'E3 New Energy'  => [ 'Unternehmen', 'Welches Angebot passt zu mir?', 'Bei E3 New Energy habe ich die bestehende Website weiterentwickelt. Eigene Landingpages führen vom jeweiligen Angebot zum passenden Anfrageformular.' ],
	'civaka-azad.org' => [ 'Archiv', 'Wie finde ich einen älteren Beitrag?', 'Bei Civaka Azad habe ich Navigation und Archive nach Themen strukturiert. So können Leser im Bestand stöbern, auch wenn sie das Datum des Beitrags nicht kennen.' ],
];
$request = hu_get_contact_intake_url( 'project', 'website' );
$offer   = hu_get_commercial_route( 'website' ) . '#angebot';
get_header();
?>
<div class="doku wd" data-track-page="webdesign_hannover">
	<header class="blatt wd-cover">
		<div>
			<p class="gegenstand">Haşim Üner · Pattensen bei Hannover</p>
			<h1>Webdesign<br><em>Hannover.</em></h1>
			<p class="aufriss">Was soll ein Besucher auf Ihrer Website zuerst sehen? Und was soll er danach tun?</p>
			<p>Ich gestalte und entwickle WordPress-Websites für Unternehmen in der Region Hannover. Vom ersten Entwurf bis zum Start sprechen Sie direkt mit mir.</p>
			<a class="tun" href="<?php echo esc_url( $request ); ?>" data-track-action="webdesign_request" data-track-category="lead_gen" data-track-section="hero">Projekt anfragen <span aria-hidden="true">→</span></a>
			<a class="textlink" href="#kosten" data-track-action="webdesign_costs" data-track-category="navigation" data-track-section="hero">Umfang und Preis ↓</a>
		</div>
		<fieldset class="wd-samples">
			<legend class="gegenstand">Arbeitsprobe wählen</legend>
			<?php $number = 0; ?>
			<?php foreach ( $examples as $name => $example ) : ?>
				<?php
				$project = $projects[ $name ];
				++$number;
				?>
				<input class="nur-vorlesen" type="radio" name="arbeitsprobe" id="wd-<?php echo (int) $number; ?>" <?php echo 1 === $number ? 'checked' : ''; ?> aria-controls="wd-example-<?php echo (int) $number; ?>">
				<label for="wd-<?php echo (int) $number; ?>"><?php echo esc_html( $example[0] ); ?></label>
				<figure id="wd-example-<?php echo (int) $number; ?>">
					<div class="wd-print">
						<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/' . $project['screenshot'] ); ?>" width="960" height="600" alt="<?php echo esc_attr( $project['alt'] ); ?>" <?php echo 1 === $number ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
					</div>
					<figcaption>
						<strong><?php echo esc_html( $example[1] ); ?></strong>
						<p><?php echo esc_html( $example[2] ); ?></p>
						<a class="textlink" href="<?php echo esc_url( $project['url'] ); ?>" data-track-action="webdesign_sample_<?php echo (int) $number; ?>" data-track-category="proof" data-track-section="examples"><?php echo esc_html( $name ); ?> ansehen <span aria-hidden="true">↗</span></a>
					</figcaption>
				</figure>
			<?php endforeach; ?>
		</fieldset>
	</header>

	<section class="tafel" aria-labelledby="wd-process">
		<div class="blatt wd-split">
			<h2 class="kopf" id="wd-process">Wir beginnen mit einer Frage aus Ihrem Alltag.</h2>
			<div>
				<p class="aufriss">„Kommen Sie für einen Umbau auch nach Garbsen?“</p>
				<p>Wenn ein Handwerksbetrieb diese Frage ständig am Telefon hört, gehört das Einsatzgebiet direkt zum Angebot. Daneben zeige ich einen vergleichbaren Umbau und einen kurzen Weg zum Ortstermin. So wird aus einem Kundengespräch ein Seitenentwurf.</p>
				<ol>
					<li><strong>Inhalte auswählen</strong>Wir sammeln typische Fragen aus Ihren Gesprächen, passende Fotos und Beispiele. Beim Relaunch prüfen wir auch, welche Seiten heute Besucher bringen.</li>
					<li><strong>Entwurf ausprobieren</strong>Sie öffnen die wichtigste Seite auf Ihrem Handy und am Rechner. Finden Sie die Leistung, ein passendes Projekt und den Kontakt? Wir ändern Reihenfolge, Schrift oder Bildausschnitt, bevor die übrigen Seiten entstehen.</li>
					<li><strong>Veröffentlichen</strong>Ich setze den Entwurf in WordPress um, prüfe das Formular und leite geänderte Adressen weiter. Sie bekommen die Zugänge und sehen, wie Sie Texte und Bilder selbst austauschen.</li>
				</ol>
			</div>
		</div>
	</section>

	<section id="kosten" class="blatt wd-split" aria-labelledby="wd-price">
		<div>
			<p class="gegenstand">Neubau und Relaunch</p>
			<h2 class="kopf" id="wd-price">Was kostet Ihr Webdesign?</h2>
		</div>
		<div>
			<p class="aufriss">Die WordPress-Website beginnt bei <strong><?php echo esc_html( hu_freelancer_website_price() ); ?> netto</strong> für das Grundsystem und die erste Hauptseite.</p>
			<p>Weitere Seiten und Texterstellung kalkuliere ich nach Umfang. Hosting und externe Lizenzen stehen separat im Angebot. Im Rechner können Sie Neubau und Relaunch mit derselben Seitenzahl vergleichen.</p>
			<a class="textlink" href="<?php echo esc_url( $offer ); ?>" data-track-action="webdesign_calculate" data-track-category="navigation" data-track-section="price">Preis und Bauzeit berechnen →</a>
			<p>Das Design passt noch, aber die bisherige Betreuung hört auf? Dann prüfe ich zuerst, was sich bei einer <a class="satzlink" href="<?php echo esc_url( hu_get_commercial_route( 'takeover' ) ); ?>" data-track-action="webdesign_takeover" data-track-category="navigation" data-track-section="price">WordPress-Übernahme</a> weiterverwenden lässt.</p>
		</div>
	</section>
	<section class="blatt wd-split wd-faq" aria-labelledby="fragen">
		<div>
			<p class="gegenstand">Häufige Fragen</p>
			<h2 class="kopf" id="fragen">Vor dem Entwurf</h2>
		</div>
		<div>
			<?php foreach ( hu_webdesign_faq_items() as $item ) : ?>
				<details>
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
	<section class="wd-close" aria-labelledby="wd-contact">
		<div class="blatt wd-split">
			<h2 class="kopf" id="wd-contact">Welche Frage hören Sie immer wieder?</h2>
			<div>
				<p>Schicken Sie mir die Frage und, falls vorhanden, Ihre Website. Ich arbeite in Pattensen und komme für einen persönlichen Termin in der Region Hannover zu Ihnen.</p>
				<a class="tun" href="<?php echo esc_url( $request ); ?>" data-track-action="webdesign_close" data-track-category="lead_gen" data-track-section="close">Projekt beschreiben <span aria-hidden="true">→</span></a>
			</div>
		</div>
	</section>
</div>
<?php get_footer(); ?>
