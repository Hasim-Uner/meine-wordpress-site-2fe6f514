<?php
/**
 * Rechner: Was kostet ein Formular, das still ausfällt?
 *
 * `[hu_wartung_rechner]` für den Fachartikel zu den Kosten der WordPress-Wartung.
 * Rechnet den verlorenen Deckungsbeitrag eines unbemerkten Formularausfalls
 * gegen den Jahrespreis der Wartung. Der Wartungspreis kommt aus dem Kanon
 * (HU_MAINTENANCE_PRICE). The user's numbers stay empty and the browser
 * calculates the result only when every input is valid.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Field labels, units and valid numeric steps.
 *
 * @return array<string, array<string, int|string>>
 */
function hu_wartung_rechner_fields() : array {
	return [
		'anfragen' => [ 'label' => 'Anfragen über die Website pro Monat', 'placeholder' => 'Anzahl', 'step' => 1 ],
		'quote'    => [ 'label' => 'Davon werden zu Aufträgen (%)', 'placeholder' => 'Prozent', 'step' => 'any', 'max' => 100 ],
		'db'       => [ 'label' => 'Deckungsbeitrag je Auftrag (€)', 'placeholder' => 'Euro', 'step' => '0.01' ],
		'tage'     => [ 'label' => 'Tage, bis es jemand merkt', 'placeholder' => 'Tage', 'step' => 1 ],
		'wartung'  => [ 'label' => 'Wartung pro Monat, netto (€)', 'placeholder' => 'Euro', 'step' => '0.01', 'value' => (int) HU_MAINTENANCE_PRICE ],
	];
}

/**
 * Render the calculator.
 *
 * @return string
 */
function hu_wartung_rechner_shortcode() : string {
	$fields = hu_wartung_rechner_fields();

	ob_start();
	?>
	<section class="hu-wartung-rechner" data-hu-wartung-rechner data-track-section="wartung_rechner" aria-labelledby="hu-wartung-rechner-titel">
		<div class="hu-wartung-rechner__eingabe">
			<p class="hu-wartung-rechner__kicker">Rechner · Ihre Zahlen</p>
			<p class="hu-wartung-rechner__titel" id="hu-wartung-rechner-titel">Was kostet ein Formular, das still ausfällt?</p>
			<?php foreach ( $fields as $key => $field ) : ?>
				<div class="hu-wartung-rechner__feld">
					<label for="hu-wr-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
					<input type="number" id="hu-wr-<?php echo esc_attr( $key ); ?>" data-wr-feld="<?php echo esc_attr( $key ); ?>"
						min="0" step="<?php echo esc_attr( (string) $field['step'] ); ?>" inputmode="<?php echo esc_attr( 1 === $field['step'] ? 'numeric' : 'decimal' ); ?>"
						placeholder="<?php echo esc_attr( $field['placeholder'] ); ?>" value="<?php echo esc_attr( (string) ( $field['value'] ?? '' ) ); ?>"
						<?php if ( isset( $field['max'] ) ) : ?>max="<?php echo esc_attr( (string) $field['max'] ); ?>"<?php endif; ?> required>
					<?php if ( 'db' === $key ) : ?>
						<p class="hu-wartung-rechner__hinweis">Umsatz minus Material und Fremdleistung, nicht der Umsatz.</p>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="hu-wartung-rechner__ergebnis" aria-live="polite">
			<p data-wr-prompt>Für die automatische Berechnung muss JavaScript aktiviert sein. Die Formel steht unter dem Rechner.</p>
			<div class="hu-wartung-rechner__werte" data-wr-results hidden>
				<div>
					<p class="hu-wartung-rechner__kicker">Verlorener Deckungsbeitrag</p>
					<p class="hu-wartung-rechner__zahl" data-wr-out="verlust"></p>
				</div>
				<dl class="hu-wartung-rechner__zeilen">
					<div><dt>Anfragen, die nie ankommen</dt><dd data-wr-out="anfragen"></dd></div>
					<div><dt>Aufträge, die daraus geworden wären</dt><dd data-wr-out="auftraege"></dd></div>
					<div><dt>Wartung im Jahr</dt><dd data-wr-out="jahr"></dd></div>
				</dl>
				<p class="hu-wartung-rechner__satz" data-wr-out="satz"></p>
				<p class="hu-wartung-rechner__notiz">Erwartungswert, gerechnet mit 30 Tagen pro Monat. Nichts wird gespeichert oder gesendet.</p>
			</div>
		</div>
	</section>
	<?php
	$html = (string) ob_get_clean();

	return function_exists( 'hu_editorial_bausteine_skip_faq' ) ? hu_editorial_bausteine_skip_faq( $html ) : $html;
}
add_shortcode( 'hu_wartung_rechner', 'hu_wartung_rechner_shortcode' );
