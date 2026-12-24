<?php
/**
 * Abbildung: fuenf Uebergaben zwischen Agentur und Entwickler.
 *
 * Nutzt die Kette aus editorial-bausteine.css. Gefuellte Punkte liegen bei der
 * Agentur, offene beim Entwickler.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dom_id    = sanitize_html_class( (string) ( $args['dom_id'] ?? 'abb-auslagern-uebergaben' ) );
$nr        = (string) ( $args['nr'] ?? '1' );
$stationen = [
	[ 'Auftrag', 'Agentur', 'Ticket, Design, Texte', 'Handy-Ansicht fehlt im Design' ],
	[ 'Bau', 'Entwickler', 'Stand in der Testumgebung', '' ],
	[ 'Eigenprüfung', 'Entwickler', 'Prüfergebnis, offene Punkte', '' ],
	[ 'Abnahme', 'Agentur', 'Freigabe oder Mängelliste', 'Neuer Wunsch wird als Mangel gemeldet' ],
	[ 'Livegang', 'Agentur', 'Code, Zugänge, Beschreibung', 'Niemand weiß, wie es zurückgeht' ],
];
?>
<figure class="hu-abb hu-abb--kette hu-abb--uebergaben tafel" aria-labelledby="<?php echo esc_attr( $dom_id ); ?>-titel">
	<figcaption class="hu-abb__kopf">
		<span class="hu-abb__titelzeile">
			<span class="hu-abb__nr"><?php echo esc_html( 'Abb. ' . $nr ); ?></span>
			<span class="hu-abb__titel" id="<?php echo esc_attr( $dom_id ); ?>-titel">Wer hat gerade den Ball?</span>
		</span>
		<span class="hu-kette-legende" aria-hidden="true">
			<span><i class="is-bruch"></i>bei der Agentur</span>
			<span><i></i>beim Entwickler</span>
		</span>
	</figcaption>
	<ol class="hu-kette" data-hu-kette>
		<?php foreach ( $stationen as $index => [ $name, $wer, $uebergabe, $riss ] ) : ?>
			<li class="hu-kette__station<?php echo 'Agentur' === $wer ? ' is-bruch' : ''; ?>">
				<span class="hu-kette__punkt" aria-hidden="true"></span>
				<span class="hu-kette__nr"><?php echo esc_html( sprintf( '%02d', $index + 1 ) . ' ' . $wer ); ?></span>
				<span class="hu-kette__name"><?php echo esc_html( $name ); ?></span>
				<span class="hu-kette__mess"><em>Gibt weiter</em><?php echo esc_html( $uebergabe ); ?></span>
				<?php if ( '' !== $riss ) : ?>
					<span class="hu-kette__riss"><em>Hier hakt es</em><?php echo esc_html( $riss ); ?></span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
	<p class="hu-abb__fuss">Alle drei Stolperstellen liegen auf der Seite der Agentur. Das ist die gute Nachricht: Sie haben sie selbst in der Hand.</p>
</figure>
