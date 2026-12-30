<?php
/**
 * Werkzeug: Selbsttest mit sieben Fragen entlang des Wegs zur Anfrage.
 *
 * Ohne JS stehen alle Fragen mit ihrem Rat untereinander. ratgeber.js ergaenzt
 * die Antworten, die Rinne mit der Kugel und das Ergebnis.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dom_id = sanitize_html_class( (string) ( $args['dom_id'] ?? 'werkzeug-engpass' ) );

$fragen = [
	[
		'ort'   => 'Suche',
		'frage' => 'Kommen Besucher, die suchen, was Sie verkaufen?',
		'probe' => 'Öffnen Sie in der Search Console „Leistung“ und lesen Sie die Suchbegriffe. Würde jemand mit dieser Suche bei Ihnen kaufen?',
		'rat'   => 'Kümmern Sie sich zuerst um passende Suchbegriffe und Themen. Ein neues Formular hilft nicht, solange die Falschen kommen.',
	],
	[
		'ort'   => 'Zielseite',
		'frage' => 'Landen sie auf einer Seite, die genau das anbietet?',
		'probe' => 'Klicken Sie in der Search Console auf Ihren wichtigsten Suchbegriff und dann auf „Seiten“.',
		'rat'   => 'Bauen Sie für Ihr wichtigstes Angebot eine eigene Seite und verlinken Sie von Startseite und Blog dorthin.',
	],
	[
		'ort'   => 'Einstieg',
		'frage' => 'Versteht ein Fremder in zehn Sekunden, was Sie anbieten und für wen?',
		'probe' => 'Zeigen Sie jemandem außerhalb der Firma zehn Sekunden lang nur den ersten Bildschirm. Lassen Sie ihn danach erzählen, was Sie tun.',
		'rat'   => 'Schreiben Sie die Überschrift neu: Leistung, für wen, was danach besser ist. Das kostet eine Stunde und wirkt auf jeden Besucher.',
	],
	[
		'ort'   => 'Beleg',
		'frage' => 'Steht neben Ihrer wichtigsten Aussage etwas, das man nachprüfen kann?',
		'probe' => 'Streichen Sie in Gedanken „individuell“, „professionell“ und „langjährig“. Was bleibt übrig?',
		'rat'   => 'Holen Sie ein echtes Projekt nach oben: Ausgangslage, was Sie getan haben, was herauskam, gern mit Namen und Foto.',
	],
	[
		'ort'   => 'Nächster Schritt',
		'frage' => 'Ist klar, was nach dem Klick auf den Knopf passiert?',
		'probe' => 'Lesen Sie Ihren Knopf und Ihr Formular laut vor. Steht dort, wer antwortet, wann und was der Kontakt kostet?',
		'rat'   => 'Schreiben Sie neben das Formular, was danach passiert und wie schnell. Streichen Sie jedes Feld, das Sie für die erste Antwort nicht brauchen.',
	],
	[
		'ort'   => 'Postfach',
		'frage' => 'Haben Sie in den letzten 30 Tagen eine Testanfrage geschickt, die angekommen ist?',
		'probe' => 'Schicken Sie jetzt eine ab, vom Handy, mit privater Adresse. Suchen Sie sie danach im Posteingang und im Spam.',
		'rat'   => 'Machen Sie die Probe sofort. Wenn das Formular still ausfällt, war alles davor umsonst, und niemand sagt Ihnen Bescheid.',
	],
	[
		'ort'   => 'Rückruf',
		'frage' => 'Wissen Sie, welche Anfragen zu Aufträgen wurden und woher sie kamen?',
		'probe' => 'Nehmen Sie Ihre letzten zehn Aufträge. Bei wie vielen können Sie den ersten Kontakt benennen?',
		'rat'   => 'Führen Sie eine einfache Liste: Datum, Herkunft, Einstiegsseite, was daraus wurde. Nach zwei Monaten wissen Sie, was sich lohnt.',
	],
];
?>
<section class="hu-werkzeug hu-finder" id="<?php echo esc_attr( $dom_id ); ?>" data-hu-finder data-track-section="werkzeug" aria-labelledby="<?php echo esc_attr( $dom_id ); ?>-titel">
	<header class="hu-werkzeug__kopf">
		<p class="hu-werkzeug__art">Selbsttest, etwa drei Minuten</p>
		<h3 class="hu-werkzeug__titel" id="<?php echo esc_attr( $dom_id ); ?>-titel">Wo gehen Ihre Anfragen verloren?</h3>
		<p class="hu-werkzeug__satz">Beantworten Sie die Fragen der Reihe nach. Die erste Lücke ist die wichtigste, denn alles dahinter bekommt nur noch, was sie durchlässt.</p>
	</header>
	<div class="hu-finder__rinne" aria-hidden="true" hidden>
		<span class="hu-finder__lauf"><i class="hu-finder__kugel"></i></span>
		<?php foreach ( $fragen as $frage ) : ?>
			<span class="hu-finder__stueck"><b><?php echo esc_html( $frage['ort'] ); ?></b></span>
		<?php endforeach; ?>
	</div>
	<ol class="hu-finder__fragen">
		<?php foreach ( $fragen as $index => $frage ) : ?>
			<li class="hu-finder__frage" data-ort="<?php echo esc_attr( $frage['ort'] ); ?>">
				<fieldset>
					<legend><?php echo esc_html( $frage['frage'] ); ?></legend>
					<p class="hu-finder__probe"><b>So prüfen Sie es:</b> <?php echo esc_html( $frage['probe'] ); ?></p>
					<div class="hu-finder__antworten" hidden>
						<?php foreach ( [ 'ja' => 'Ja', 'nein' => 'Nein', 'offen' => 'Weiß ich nicht' ] as $wert => $label ) : ?>
							<label><input type="radio" name="<?php echo esc_attr( $dom_id . '-' . $index ); ?>" value="<?php echo esc_attr( $wert ); ?>"><span><?php echo esc_html( $label ); ?></span></label>
						<?php endforeach; ?>
					</div>
					<p class="hu-finder__rat"><b>Wenn nicht:</b> <?php echo esc_html( $frage['rat'] ); ?></p>
				</fieldset>
			</li>
		<?php endforeach; ?>
	</ol>
	<div class="hu-werkzeug__ergebnis tafel" hidden>
		<div aria-live="polite">
			<p class="hu-werkzeug__art">Ihr Ergebnis</p>
			<p class="hu-werkzeug__zahl" data-finder="titel"></p>
			<p data-finder="satz"></p>
		</div>
		<div class="hu-werkzeug__tun">
			<button type="button" class="hu-tun" data-hu-kopieren>Ergebnis kopieren</button>
			<button type="button" class="hu-knopf-text" data-hu-leeren>Von vorn</button>
			<p class="hu-werkzeug__hinweis" aria-live="polite">Als Text, zum Weitergeben im Team.</p>
		</div>
		<?php
		hu_werkzeug_kontakt(
			'Sie möchten eine zweite Meinung zu genau dieser Stelle?',
			hu_first_assessment_enabled() ? 'Schicken Sie mir Ihre Website' : 'Projekt anfragen',
			hu_first_assessment_enabled() ? hu_first_assessment_url() : hu_get_contact_intake_url( 'project', 'conversion' ),
			'blog_keine_anfragen_tool_contact'
		);
		?>
	</div>
	<p class="hu-werkzeug__fuss">Läuft nur in Ihrem Browser. Es wird nichts gespeichert oder gesendet.</p>
</section>
