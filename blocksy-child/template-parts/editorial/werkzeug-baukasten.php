<?php
/**
 * Gemeinsames Geruest der beiden Vorlagen. Felder und Texte kommen als $args aus
 * werkzeug-auftrag.php und werkzeug-ticket.php.
 *
 * Ohne JS bleibt eine lesbare Vorlage mit Beispiel stehen.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args    = (array) ( $args ?? [] );
$dom_id  = sanitize_html_class( (string) $args['dom_id'] );
$kontakt = (array) $args['kontakt'];
?>
<section class="hu-werkzeug hu-baukasten" id="<?php echo esc_attr( $dom_id ); ?>" data-hu-baukasten data-track-section="werkzeug" aria-labelledby="<?php echo esc_attr( $dom_id ); ?>-titel">
	<header class="hu-werkzeug__kopf">
		<p class="hu-werkzeug__art">Vorlage zum Ausfüllen und Kopieren</p>
		<h3 class="hu-werkzeug__titel" id="<?php echo esc_attr( $dom_id ); ?>-titel"><?php echo esc_html( $args['titel'] ); ?></h3>
		<p class="hu-werkzeug__satz"><?php echo esc_html( $args['satz'] ); ?></p>
	</header>
	<div class="hu-baukasten__felder">
		<?php foreach ( $args['felder'] as $key => $feld ) : ?>
			<div class="hu-baukasten__feld" data-name="<?php echo esc_attr( $feld['name'] ); ?>">
				<label for="<?php echo esc_attr( $dom_id . '-' . $key ); ?>"><b><?php echo esc_html( $feld['name'] ); ?></b> <?php echo esc_html( $feld['frage'] ); ?></label>
				<p class="hu-baukasten__beispiel"><b>Beispiel:</b> <span><?php echo esc_html( $feld['beispiel'] ); ?></span></p>
				<textarea id="<?php echo esc_attr( $dom_id . '-' . $key ); ?>" rows="2" hidden<?php echo ! empty( $feld['zustand'] ) ? ' data-zustand' : ''; ?> aria-describedby="<?php echo esc_attr( $dom_id . '-' . $key ); ?>-hinweis"></textarea>
				<p class="hu-baukasten__hinweis" id="<?php echo esc_attr( $dom_id . '-' . $key ); ?>-hinweis" aria-live="polite"></p>
			</div>
		<?php endforeach; ?>
	</div>
	<div class="hu-werkzeug__ergebnis tafel" hidden>
		<p class="hu-werkzeug__art"><span data-baukasten="stand"></span></p>
		<div class="hu-baukasten__balken" aria-hidden="true"><i></i></div>
		<div class="hu-werkzeug__tun">
			<button type="button" class="hu-tun" data-hu-kopieren>Vorlage kopieren</button>
			<button type="button" class="hu-knopf-text" data-hu-beispiel>Beispiel einsetzen</button>
			<button type="button" class="hu-knopf-text" data-hu-leeren>Leeren</button>
			<p class="hu-werkzeug__hinweis" aria-live="polite">Offene Felder werden als offen markiert mitkopiert.</p>
		</div>
		<?php hu_werkzeug_kontakt( $kontakt['satz'], $kontakt['label'], $kontakt['url'], $kontakt['action'] ); ?>
	</div>
	<p class="hu-werkzeug__fuss">Bleibt in Ihrem Browser. Es wird nichts gespeichert oder gesendet.</p>
</section>
