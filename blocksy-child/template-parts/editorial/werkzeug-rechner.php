<?php
/**
 * Gemeinsames Geruest der beiden Rechner. Felder und Texte kommen als $args aus
 * werkzeug-relaunch.php und werkzeug-auslagern.php, die Rechnung aus ratgeber.js.
 *
 * Die Felder bleiben leer, bis jemand eigene Werte eintraegt oder bewusst
 * Beispielzahlen einsetzt.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args     = (array) ( $args ?? [] );
$dom_id   = sanitize_html_class( (string) $args['dom_id'] );
$spalten  = (array) ( $args['spalten'] ?? [] );
$kontakt  = (array) $args['kontakt'];
$feld_tag = static function ( string $id, string $key, array $feld, string $beispiel, string $spalte = '' ) : void {
	printf(
		'<span class="hu-rechner__eingabe"><input type="number" id="%1$s" data-feld="%2$s" data-beispiel="%3$s" min="0"%4$s step="any" inputmode="decimal"%5$s><i aria-hidden="true">%6$s</i></span>',
		esc_attr( $id ),
		esc_attr( $key ),
		esc_attr( $beispiel ),
		isset( $feld['max'] ) ? ' max="' . esc_attr( (string) $feld['max'] ) . '"' : '',
		'' !== $spalte ? ' aria-label="' . esc_attr( $feld['label'] . ', ' . $spalte ) . '"' : '',
		esc_html( $feld['einheit'] )
	);
};
?>
<section class="hu-werkzeug hu-rechner<?php echo $spalten ? ' hu-rechner--vergleich' : ''; ?>" id="<?php echo esc_attr( $dom_id ); ?>" data-hu-rechner="<?php echo esc_attr( $args['rechnung'] ); ?>" data-track-section="werkzeug" aria-labelledby="<?php echo esc_attr( $dom_id ); ?>-titel">
	<header class="hu-werkzeug__kopf">
		<p class="hu-werkzeug__art">Rechner mit Ihren Zahlen</p>
		<h3 class="hu-werkzeug__titel" id="<?php echo esc_attr( $dom_id ); ?>-titel"><?php echo esc_html( $args['titel'] ); ?></h3>
		<p class="hu-werkzeug__satz"><?php echo esc_html( $args['satz'] ); ?></p>
	</header>
	<div class="hu-rechner__raster">
		<div class="hu-rechner__felder">
			<?php if ( $spalten ) : ?>
				<p class="hu-rechner__spalten" aria-hidden="true"><span></span><?php foreach ( $spalten as $spalte ) : ?><span><?php echo esc_html( $spalte ); ?></span><?php endforeach; ?></p>
			<?php endif; ?>
			<?php foreach ( $args['felder'] as $key => $feld ) : ?>
				<div class="hu-rechner__zeile<?php echo count( $feld['beispiel'] ) > 1 ? ' ist-paar' : ''; ?>">
					<label for="<?php echo esc_attr( $dom_id . '-' . $key ); ?>"><?php echo esc_html( $feld['label'] ); ?>
						<?php if ( ! empty( $feld['hinweis'] ) ) : ?><small><?php echo esc_html( $feld['hinweis'] ); ?></small><?php endif; ?>
					</label>
					<?php
					foreach ( $feld['beispiel'] as $nr => $beispiel ) {
						$feld_tag( $dom_id . '-' . $key . ( $nr ? '-' . $nr : '' ), $key . ( $nr ? '_ziel' : '' ), $feld, (string) $beispiel, $spalten[ $nr ] ?? '' );
					}
					?>
				</div>
			<?php endforeach; ?>
			<button type="button" class="hu-knopf-text" data-hu-beispiel hidden>Mit Beispielzahlen ausprobieren</button>
		</div>
		<div class="hu-werkzeug__ergebnis tafel">
			<p data-rechner="leer"><?php echo esc_html( $args['formel'] ); ?></p>
			<div data-rechner="voll" hidden>
				<div aria-live="polite">
					<p class="hu-werkzeug__art" data-rechner="art"><?php echo esc_html( $args['ergebnis'] ); ?></p>
					<p class="hu-werkzeug__zahl" data-rechner="zahl"></p>
				</div>
				<div class="hu-rechner__balken" aria-hidden="true">
					<?php foreach ( $args['balken'] as $balken ) : ?>
						<span><i></i><b><?php echo esc_html( $balken ); ?></b><em></em></span>
					<?php endforeach; ?>
				</div>
				<p data-rechner="satz"></p>
				<p class="hu-rechner__zusatz" data-rechner="zusatz"></p>
				<?php hu_werkzeug_kontakt( $kontakt['satz'], $kontakt['label'], $kontakt['url'], $kontakt['action'] ); ?>
			</div>
		</div>
	</div>
	<p class="hu-werkzeug__fuss">Rechnet nur in Ihrem Browser. Es wird nichts gespeichert oder gesendet.</p>
</section>
