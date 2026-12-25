<?php
/**
 * Fahrplan: das gemeinsame Formularsystem der Website.
 *
 * Eine Frage je Ansicht. Links (mobil oben) liegt die Strecke der Anfrage:
 * ein Halt je Frage, am Ende der Mensch, der sie liest. Jede Antwort steht
 * danach an ihrem Halt und laesst sich dort aendern.
 *
 * Diese Datei liefert die Bausteine (Zeichen, Antworten, Strecke, Danke),
 * die Preisorientierung je Vorhaben und die interne Einordnung. Ablauf und
 * Versand: assets/js/fahrplan.js. Die Formulare selbst stehen in ihren
 * Templates, Endpunkte und Felder bleiben die bisherigen.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Zeichen in einer Linie, 24 x 24. Kein Icon-Font, keine Bilddatei.
 *
 * @return array<string,string> Name => SVG-Pfad.
 */
function hu_fahrplan_zeichen_pfade() {
	return [
		'website'   => 'M3 5h18v14H3zM3 9.5h18M6 7.25h.01M8.5 7.25h.01',
		'anfragen'  => 'M3 6h18v12.5H3zM3.5 6.5l8.5 7 8.5-7',
		'messung'   => 'M3 20.5h18M6 17v-5M11 17V5M16 17v-8',
		'werbung'   => 'M4 10v4h3.5l9 4.5v-13L7.5 10zM19.5 9.5a4 4 0 0 1 0 5M8.5 14.5l1.5 5',
		'bestand'   => 'M20 12a8 8 0 1 1-2.4-5.7M20 3.5V8h-4.5',
		'sonne'     => 'M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8zM12 2.5V5M12 19v2.5M2.5 12H5M19 12h2.5M5.3 5.3L7 7M17 17l1.7 1.7M18.7 5.3L17 7M7 17l-1.7 1.7',
		'offen'     => 'M8.8 9.3a3.2 3.2 0 1 1 4.9 2.7c-1.1.7-1.7 1.3-1.7 2.7M12 18.2v.01',
		'lage'      => 'M4 6.5h16M4 12h16M4 17.5h9',
		'zeit'      => 'M12 4a8 8 0 1 0 0 16 8 8 0 0 0 0-16zM12 8v4.2l3 1.8',
		'rahmen'    => 'M17.5 7.2a6.3 6.3 0 1 0 0 9.6M4 10.4h8.5M4 13.6h8.5',
		'kontakt'   => 'M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8zM16 12v1.5a2.5 2.5 0 0 0 5 0V12a9 9 0 1 0-3.5 7.1',
		'haken'     => 'M5 12.5l4.5 4.5L19 7.5',
		'waerme'    => 'M10 14.2V5.5a2 2 0 1 1 4 0v8.7a4 4 0 1 1-4 0zM12 9v7M17.5 6h3M17.5 9.5h2',
		'speicher'  => 'M3 7.5h16v9H3zM21.5 10.5v3M6.5 10.5v3M10 10.5v3M13.5 10.5v3',
		'mehrere'   => 'M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z',
		'haus'      => 'M3.5 11.5L12 4.5l8.5 7M6 9.8V19.5h12V9.8M10 19.5v-5h4v5',
		'betrieb'   => 'M3.5 20.5h17M5 20.5V8l7-4v16.5M12 9.5h7v11M8 10.5h.01M8 14h.01M15.5 13h.01M15.5 16.5h.01',
		'person'    => 'M12 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8zM4.5 20.5a7.5 7.5 0 0 1 15 0',
		'team'      => 'M9 5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7zM2.5 20a6.5 6.5 0 0 1 13 0M16 5.3a3.5 3.5 0 0 1 0 6.4M18 14.5a6.5 6.5 0 0 1 3.5 5.5',
		'tausch'    => 'M4 8.5h15M15.5 5l3.5 3.5-3.5 3.5M20 15.5H5M8.5 12L5 15.5 8.5 19',
		'aufgabe'   => 'M5 4h14v16.5H5zM8.5 9h7M8.5 12.5h7M8.5 16h4',
		// Zeit: je weiter weg, desto weiter rechts steht der Halt.
		'zeit1'     => 'M2 12h1.5M8.5 12H22M6 9.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z',
		'zeit2'     => 'M2 12h6.5M13.5 12H22M11 9.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z',
		'zeit3'     => 'M2 12h12.5M19.5 12H22M17 9.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z',
		'zeit4'     => 'M2 12h2.5M8 12h2.5M14 12h2.5M20 12h2',
		// Rahmen: ein Balken je Stufe.
		'stufe1'    => 'M3 20.5h18M5.5 17v-3',
		'stufe2'    => 'M3 20.5h18M5.5 17v-3M10 17v-6',
		'stufe3'    => 'M3 20.5h18M5.5 17v-3M10 17v-6M14.5 17V8',
		'stufe4'    => 'M3 20.5h18M5.5 17v-3M10 17v-6M14.5 17V8M19 17V4.5',
	];
}

/**
 * Ein Zeichen als SVG, rein dekorativ.
 *
 * @param string $name Name aus hu_fahrplan_zeichen_pfade().
 * @return string
 */
function hu_fahrplan_zeichen( $name ) {
	$pfade = hu_fahrplan_zeichen_pfade();

	return isset( $pfade[ $name ] )
		? '<svg class="fp-zeichen" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="' . $pfade[ $name ] . '"/></svg>'
		: '';
}

/**
 * Antworten einer Frage: echte Radio-Knoepfe in grossen Flaechen.
 *
 * Jede Antwort: titel (Pflicht), text, zeichen, offen (oeffnet ein Textfeld
 * statt weiterzuschalten), attr (weitere Attribute am Eingabefeld).
 *
 * @param string $name     Feldname im Formular. Mit mehrfach der Anfang des
 *                         Feldnamens: Jede Antwort wird ein eigenes Haekchen.
 * @param array  $antworten Wert => Angaben.
 * @param array  $args     frage (ID der Ueberschrift), gewaehlt, fehlt, klasse, fuer, aus, haken, mehrfach.
 * @return void
 */
function hu_fahrplan_antworten( $name, $antworten, $args = [] ) {
	$gewaehlt = $args['gewaehlt'] ?? null;
	$i        = 0;
	$mehrfach = ! empty( $args['mehrfach'] );
	$fehler   = 'fp-' . sanitize_key( $name ) . ( isset( $args['bei'] ) ? '-' . sanitize_key( $args['bei'] ) : '' ) . '-error';
	?>
	<div class="fp-gruppe" data-fp-gruppe data-fp-fehlt="<?php echo esc_attr( $args['fehlt'] ?? 'Bitte eine Antwort wählen.' ); ?>"<?php if ( isset( $args['bei'] ) ) : ?> data-fp-fuer="<?php echo esc_attr( $args['bei'] ); ?>"<?php endif; ?><?php if ( ! empty( $args['aus'] ) ) : ?> hidden<?php endif; ?>>
		<div class="fp-wahl<?php echo esc_attr( isset( $args['klasse'] ) ? ' ' . $args['klasse'] : '' ); ?>" role="<?php echo $mehrfach ? 'group' : 'radiogroup'; ?>" aria-labelledby="<?php echo esc_attr( $args['frage'] ?? '' ); ?>" aria-describedby="<?php echo esc_attr( $fehler ); ?>">
			<?php foreach ( $antworten as $wert => $antwort ) : ?>
			<label class="fp-antwort<?php echo esc_attr( empty( $antwort['leise'] ) ? '' : ' fp-antwort--leise' ); ?>" style="--i:<?php echo (int) $i++; ?>"<?php if ( ! empty( $args['haken'] ) ) : ?> <?php echo esc_attr( $args['haken'] ); ?>="<?php echo esc_attr( (string) $wert ); ?>"<?php endif; ?>>
				<input type="<?php echo $mehrfach ? 'checkbox' : 'radio'; ?>" name="<?php echo esc_attr( $mehrfach ? $name . $wert : $name ); ?>" value="<?php echo esc_attr( $mehrfach ? '1' : (string) $wert ); ?>"<?php if ( null !== $gewaehlt && (string) $gewaehlt === (string) $wert ) : ?> checked<?php endif; ?><?php if ( ! empty( $antwort['offen'] ) ) : ?> data-fp-offen<?php endif; ?><?php foreach ( (array) ( $antwort['attr'] ?? [] ) as $attr => $attr_wert ) : ?> <?php echo esc_attr( $attr ); ?>="<?php echo esc_attr( $attr_wert ); ?>"<?php endforeach; ?><?php if ( ! empty( $args['aus'] ) ) : ?> disabled<?php endif; ?>>
				<?php echo isset( $antwort['zeichen'] ) ? hu_fahrplan_zeichen( $antwort['zeichen'] ) : ''; // raw-ok -- feste SVG-Pfade. ?>
				<span class="fp-antwort__text"><span class="fp-antwort__titel" data-fp-titel><?php echo esc_html( $antwort['titel'] ); ?></span><?php if ( ! empty( $antwort['text'] ) ) : ?><small><?php echo esc_html( $antwort['text'] ); ?></small><?php endif; ?></span>
				<span class="fp-antwort__halt" aria-hidden="true"></span>
			</label>
			<?php endforeach; ?>
		</div>
		<p class="fp-fehler" id="<?php echo esc_attr( $fehler ); ?>" data-fp-fehler hidden></p>
	</div>
	<?php
}

/**
 * Zeit- und Budgetstufen so, wie sie auf der Seite stehen. Mail und CRM fuehren
 * dieselben Optionen in Kurzform ("2.000 - 5.000 EUR"); "pro Monat" sagt auf
 * der Seite schon die Frage.
 *
 * @param string $label Beschriftung aus contact-page-options.php.
 * @return string
 */
function hu_fahrplan_stufentext( $label ) {
	return strtr( ucfirst( $label ), [
		'10.000 EUR+'         => 'Über 10.000 €',
		'über'                => 'Über',
		'EUR'                 => '€',
		' - '                 => ' bis ',
		' – '                 => ' bis ',
		'2-4'                 => '2 bis 4',
		'Heute / diese Woche' => 'Diese Woche',
		' pro Monat'          => '',
	] );
}

/**
 * Feld mit Beschriftung, Fehlerzeile und Platz fuer einen Tippvorschlag.
 *
 * @param string $name  Feldname.
 * @param string $label Beschriftung.
 * @param array  $args  id, zusatz, typ (input-Typ, textarea oder select),
 *                      optionen (Wert => Text), wert, pflicht (Fehlertext),
 *                      hilfe, attr, aus.
 * @return void
 */
function hu_fahrplan_feld( $name, $label, $args = [] ) {
	$id   = $args['id'] ?? 'fp-' . str_replace( '_', '-', $name );
	$typ  = $args['typ'] ?? 'text';
	$attr = (array) ( $args['attr'] ?? [] ) + [ 'aria-describedby' => trim( ( isset( $args['hilfe'] ) ? $id . '-help ' : '' ) . $id . '-error' ) ];
	if ( ! empty( $args['pflicht'] ) ) {
		$attr += [ 'required' => '', 'data-fp-fehlt' => $args['pflicht'] ];
	}
	$paare = '';
	foreach ( $attr as $schluessel => $wert ) {
		$paare .= ' ' . esc_attr( $schluessel ) . ( '' === $wert && 'value' !== $schluessel ? '' : '="' . esc_attr( $wert ) . '"' );
	}
	?>
	<div class="fp-feld" data-fp-feld="<?php echo esc_attr( $name ); ?>"<?php if ( ! empty( $args['aus'] ) ) : ?> hidden<?php endif; ?>>
		<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?><?php if ( ! empty( $args['zusatz'] ) ) : ?> <small><?php echo esc_html( $args['zusatz'] ); ?></small><?php endif; ?></label>
		<?php if ( 'textarea' === $typ ) : ?>
		<textarea id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>"<?php echo $paare; // raw-ok -- oben escaped. ?>><?php echo esc_textarea( $args['wert'] ?? '' ); ?></textarea>
		<?php elseif ( 'select' === $typ ) : ?>
		<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>"<?php echo $paare; // raw-ok -- oben escaped. ?>>
			<option value="" selected>Bitte wählen</option>
			<?php foreach ( (array) ( $args['optionen'] ?? [] ) as $wert => $text ) : ?>
			<option value="<?php echo esc_attr( (string) $wert ); ?>"><?php echo esc_html( $text ); ?></option>
			<?php endforeach; ?>
		</select>
		<?php else : ?>
		<input id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" type="<?php echo esc_attr( $typ ); ?>" value="<?php echo esc_attr( $args['wert'] ?? '' ); ?>"<?php echo $paare; // raw-ok -- oben escaped. ?>>
		<?php endif; ?>
		<p class="fp-fehler" id="<?php echo esc_attr( $id ); ?>-error" data-fp-fehler hidden></p>
		<p class="fp-tipp" data-fp-tipp aria-live="polite" hidden></p>
		<?php if ( isset( $args['hilfe'] ) ) : ?>
		<p class="fp-hilfe" id="<?php echo esc_attr( $id ); ?>-help" data-fp-hilfe<?php if ( '' === $args['hilfe'] ) : ?> hidden<?php endif; ?>><?php echo esc_html( $args['hilfe'] ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Einwilligung als letztes Feld.
 *
 * @param string $name Feldname.
 * @param string $html Text neben dem Haekchen, fertig escaped.
 * @param string $wert Gesendeter Wert.
 * @return void
 */
function hu_fahrplan_einwilligung( $name, $html, $wert = '1' ) {
	$id = 'fp-' . str_replace( '_', '-', $name ) . '-error';
	?>
	<div class="fp-feld fp-feld--ja" data-fp-feld="<?php echo esc_attr( $name ); ?>">
		<label><input type="checkbox" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $wert ); ?>" required data-fp-fehlt="Bitte zustimmen, sonst darf ich die Angaben nicht bearbeiten." aria-describedby="<?php echo esc_attr( $id ); ?>"><span><?php echo wp_kses( $html, [ 'a' => [ 'href' => true ] ] ); ?></span></label>
		<p class="fp-fehler" id="<?php echo esc_attr( $id ); ?>" data-fp-fehler hidden></p>
	</div>
	<?php
}

/** Verstecktes Feld gegen Formular-Bots; der Server verwirft Anfragen mit Inhalt. */
function hu_fahrplan_koeder() {
	?>
	<div class="fp-koeder" aria-hidden="true">
		<label for="fp-company-website">Website</label>
		<input id="fp-company-website" type="text" name="company_website" tabindex="-1" autocomplete="off">
	</div>
	<?php
}

/**
 * Die Strecke: ein Halt je Frage, am Ende das Ziel mit Portraet.
 *
 * @param array $halte Schritt => [ name, zeichen, aus? ].
 * @param array $args  titel, ziel (Zeile unter dem Namen).
 * @return void
 */
function hu_fahrplan_strecke( $halte, $args = [] ) {
	?>
	<div class="fp-strecke tafel">
		<p class="fp-strecke__titel"><?php echo esc_html( $args['titel'] ?? 'Ihre Anfrage' ); ?></p>
		<p class="fp-strecke__stand" data-fp-stand></p>
		<div class="fp-gleis" data-fp-gleis>
			<span class="fp-gleis__stand" aria-hidden="true"></span>
			<ol class="fp-halte" aria-label="<?php echo esc_attr( $args['titel'] ?? 'Ihre Anfrage' ); ?>">
				<?php foreach ( $halte as $schritt => $halt ) : ?>
				<li class="fp-halt" data-fp-halt="<?php echo esc_attr( $schritt ); ?>" data-fp-pfad="<?php echo esc_attr( hu_fahrplan_zeichen_pfade()[ $halt[1] ] ?? '' ); ?>"<?php if ( ! empty( $halt[2] ) ) : ?> hidden<?php endif; ?>>
					<span class="fp-halt__punkt" aria-hidden="true"></span>
					<button type="button" class="fp-halt__knopf" data-fp-zu="<?php echo esc_attr( $schritt ); ?>" disabled>
						<span class="fp-halt__name"><?php echo esc_html( $halt[0] ); ?></span>
						<span class="fp-halt__wert" data-fp-wert></span>
					</button>
				</li>
				<?php endforeach; ?>
				<li class="fp-halt fp-halt--ziel" data-fp-ziel>
					<span class="fp-halt__punkt" aria-hidden="true"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/hasim-portrait-192.webp' ); ?>" width="56" height="56" alt="" decoding="async"></span>
					<span class="fp-halt__knopf">
						<span class="fp-halt__name">Haşim Üner</span>
						<span class="fp-halt__wert"><?php echo esc_html( $args['ziel'] ?? ucfirst( hu_response_promise( 'phrase' ) ) ); ?></span>
					</span>
				</li>
			</ol>
			<span class="fp-kapsel" aria-hidden="true"><svg viewBox="0 0 24 24"><path pathLength="1" d=""/></svg></span>
		</div>
	</div>
	<?php
}

/**
 * Knopfzeile unter der Frage.
 *
 * @param string $senden Beschriftung des Absendeknopfs.
 * @param array  $attr   Weitere Attribute des Absendeknopfs (data-track-*).
 * @return void
 */
function hu_fahrplan_knoepfe( $senden, $attr = [] ) {
	?>
	<div class="fp-panne" data-fp-panne role="alert" tabindex="-1" hidden>
		<p data-fp-panne-text></p>
		<a data-fp-panne-mail href="<?php echo esc_url( 'mailto:' . hu_get_contact_email() ); ?>">Stattdessen per E-Mail senden</a>
	</div>
	<div class="fp-knoepfe">
		<button type="button" class="fp-zurueck" data-fp-zurueck hidden>Zurück</button>
		<button type="button" class="fp-weiter" data-fp-weiter hidden>Weiter</button>
		<button type="submit" class="fp-weiter fp-weiter--senden" data-fp-senden<?php foreach ( $attr as $name => $wert ) : ?> <?php echo esc_attr( $name ); ?>="<?php echo esc_attr( $wert ); ?>"<?php endforeach; ?> hidden><?php echo esc_html( $senden ); ?></button>
	</div>
	<?php
}

/**
 * Danke-Ansicht. Erscheint erst nach bestaetigtem Eingang.
 *
 * @param array $args titel, text, termin (URL), termin_text, attr.
 * @return void
 */
function hu_fahrplan_danke( $args = [] ) {
	?>
	<div class="fp-danke" data-fp-danke hidden>
		<h2 class="fp-frage" id="anfrage-angekommen" tabindex="-1" data-fp-danke-titel><?php echo esc_html( $args['titel'] ?? 'Angekommen.' ); ?></h2>
		<p class="fp-danke__text" data-fp-danke-text><?php echo esc_html( $args['text'] ?? '' ); ?></p>
		<dl class="fp-danke__daten">
			<div data-fp-zeile="frist" hidden><dt><?php echo esc_html( $args['frist'] ?? 'Meine Antwort' ); ?></dt><dd></dd></div>
			<div data-fp-zeile="mail" hidden><dt>Bestätigung</dt><dd></dd></div>
			<div data-fp-zeile="nummer" hidden><dt>Referenz</dt><dd></dd></div>
		</dl>
		<?php if ( ! empty( $args['termin'] ) ) : ?>
		<p class="fp-danke__termin"><?php echo esc_html( $args['termin_text'] ?? 'Lieber gleich sprechen?' ); ?>
			<a class="fp-link" href="<?php echo esc_url( $args['termin'] ); ?>"<?php foreach ( (array) ( $args['attr'] ?? [] ) as $name => $wert ) : ?> <?php echo esc_attr( $name ); ?>="<?php echo esc_attr( $wert ); ?>"<?php endforeach; ?>><?php echo esc_html( $args['termin_link'] ?? 'Termin wählen' ); ?></a>
		</p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Preisorientierung je Vorhaben. Alle Betraege kommen aus dem Kanon.
 *
 * text  Satz ueber den Budgetstufen.
 * ab    kleinster Einstieg in Euro; darunter liegt eine Stufe, wenn auch ihr
 *       oberes Ende nicht reicht.
 * statt kleinerer Einstieg: hinweis, knopf, wunsch (geht in die Nachricht)
 *       oder link.
 *
 * @param string $focus Fokus-Schluessel der Projektanfrage.
 * @return array{text:string,ab:int,statt:array<string,string>}
 */
function hu_fahrplan_rahmen( $focus ) {
	$leer    = [ 'text' => '', 'ab' => 0, 'statt' => [] ];
	$gruppe  = function_exists( 'nexus_get_contact_project_focus_group' ) ? nexus_get_contact_project_focus_group( $focus ) : '';
	$analyse = [
		'hinweis' => sprintf( 'Mit weniger Budget ist die Conversion-Analyse für %s der bessere Anfang. Danach wissen Sie, was Ihre Seite bremst.', hu_analysis_price( true ) ),
		'knopf'   => 'Mit der Analyse beginnen',
		'wunsch'  => 'Einstieg über die Conversion-Analyse',
	];
	$plan    = [
		'website'                    => [
			'text' => sprintf( 'Websites beginnen bei %s.', hu_freelancer_website_price( true ) ),
			'ab'   => HU_FREELANCER_WEBSITE_MIN,
		],
		'woocommerce'                => [
			'text'  => sprintf( 'Shops beginnen bei %s netto.', hu_format_eur( HU_WOOCOMMERCE_SHOP_MIN ) ),
			'ab'    => HU_WOOCOMMERCE_SHOP_MIN,
			'statt' => [ 'hinweis' => sprintf( 'Ein neuer Shop kostet mindestens %s netto. Läuft schon einer, kann ich ihn in kleineren Schritten verbessern. Schreiben Sie mir dann kurz, was zuerst dran ist.', hu_format_eur( HU_WOOCOMMERCE_SHOP_MIN ) ) ],
		],
		'landingpage'                => [
			'text'  => sprintf( 'Eine Landingpage kostet %s.', hu_landingpage_price( true ) ),
			'ab'    => HU_LANDINGPAGE_PRICE,
			'statt' => $analyse,
		],
		'anfragestrecke'             => [
			'text'  => sprintf( 'Die Anfragestrecke kostet %1$s, mit CRM-Anbindung %2$s.', hu_anfragestrecke_price( false, true ), hu_anfragestrecke_price( true, true ) ),
			'ab'    => HU_ANFRAGESTRECKE_PRICE,
			'statt' => $analyse,
		],
		'landingpage_anfragestrecke' => [
			'text'  => sprintf( 'Eine Landingpage kostet %1$s, eine Anfragestrecke mit Formular und Messung %2$s.', hu_landingpage_price( true ), hu_anfragestrecke_price( false, true ) ),
			'ab'    => HU_LANDINGPAGE_PRICE,
			'statt' => $analyse,
		],
		'tracking'                   => [
			'text' => sprintf( 'Tracking-Projekte beginnen bei %s netto.', hu_tracking_price( 'measurement', 'setup' ) ),
			'ab'   => HU_TRACKING_MEASUREMENT_SETUP,
		],
		'implementation_scope'       => [
			'text' => sprintf( 'Fremde Websites prüfe ich vor der Übernahme für %s.', hu_freelancer_takeover_check_price( true ) ),
			'ab'   => HU_FREELANCER_TAKEOVER_CHECK_PRICE,
		],
		'energy'                     => [
			'text'  => sprintf( 'Das Anfragesystem kostet ab %s netto.', hu_format_eur( HU_FOUNDATION_PRICE_STANDARD ) ),
			'ab'    => HU_FOUNDATION_PRICE_STANDARD,
			'statt' => [
				'hinweis' => 'Dafür reicht der Rahmen nicht. Der Marktcheck ist kostenlos und klärt vorher, ob sich ein eigenes Anfragesystem für Ihren Betrieb lohnt.',
				'knopf'   => 'Zum Marktcheck',
				'link'    => function_exists( 'hu_get_request_analysis_url' ) ? hu_get_request_analysis_url() : home_url( '/solar-waermepumpen-leadgenerierung/#marktcheck' ),
			],
		],
		// Eigener Preis steht auf der Angebotsseite, nicht hier.
		'sofortkontakt'              => $leer,
		'seo'                        => [
			'text' => sprintf( 'Der technische SEO-Befund kostet %s. Die Umsetzung bekommen Sie danach als Angebot.', hu_seo_finding_price( true ) ),
			'ab'   => HU_SEO_FINDING_PRICE,
		],
		'conversion'                 => [
			'text' => sprintf( 'Die Conversion-Analyse kostet %s.', hu_analysis_price( true ) ),
			'ab'   => HU_ANALYSIS_PRICE,
		],
		'analyse_sonstiges'          => [
			'text' => 'Eine grobe Größenordnung reicht. So schlage ich nichts vor, was nicht passt.',
			'ab'   => 0,
		],
	];
	if ( in_array( $focus, [ 'relaunch' ], true ) ) {
		$focus = 'website';
	}

	return ( $plan[ $focus ] ?? $plan[ $gruppe ] ?? [] ) + $leer;
}

/** Oberes Ende einer Budgetstufe in Euro; 0 = nach oben offen. */
function hu_fahrplan_stufe_bis( $budget ) {
	return [ 'under_2000' => 2000, '2000_5000' => 5000, '5000_10000' => 10000 ][ $budget ] ?? 0;
}

/**
 * Reicht die Budgetstufe fuer den kleinsten Einstieg des Vorhabens?
 *
 * @param string $focus  Fokus-Schluessel.
 * @param string $budget Budget-Schluessel.
 * @return bool|null null, wenn nichts angegeben oder nichts zu vergleichen ist.
 */
function hu_fahrplan_budget_reicht( $focus, $budget ) {
	$rahmen = hu_fahrplan_rahmen( $focus );
	if ( '' === (string) $budget || $rahmen['ab'] <= 0 ) {
		return null;
	}
	$bis = hu_fahrplan_stufe_bis( $budget );

	return 0 === $bis || $bis >= $rahmen['ab'];
}

/**
 * E-Mail-Adresse uebernehmen, aber nie stillschweigend veraendern.
 *
 * sanitize_email() entfernt Umlaute und Kommas. Aus juergen mit Umlaut wuerde
 * so eine fremde Adresse, an die Bestaetigung und Antwort gingen.
 *
 * @param mixed $eingabe Roher Wert aus dem Formular.
 * @return string Leer, wenn die Adresse so nicht zustellbar ist.
 */
function hu_fahrplan_email( $eingabe ) {
	$roh     = trim( (string) $eingabe );
	$adresse = sanitize_email( $roh );

	return $adresse === $roh ? $adresse : '';
}

/**
 * Interne Einordnung einer Projektanfrage fuer Mail und Aktivitaet.
 *
 * Feste Regeln aus den Angaben der Person, keine Bewertung und keine
 * automatische Entscheidung: Jede Anfrage wird gelesen und beantwortet.
 *
 * @param array $payload Validierter Payload von contact-request.
 * @return string Leer, wenn es nichts einzuordnen gibt.
 */
function hu_fahrplan_einordnung( $payload ) {
	if ( 'project' !== ( $payload['request_type'] ?? '' ) ) {
		return '';
	}

	$focus  = (string) ( $payload['focus'] ?? '' );
	$budget = (string) ( $payload['budget'] ?? '' );
	// Nur wer Betreuung anfragt, wird am Werbebudget gemessen.
	$werbung = in_array( $focus, [ 'kampagnen', 'meta_ads_betreuung' ], true ) ? (string) ( $payload['ad_budget'] ?? '' ) : '';
	$teile  = [];
	$reicht = hu_fahrplan_budget_reicht( $focus, $budget );
	$naechster = 'Einschätzung mit Rückfragen schicken';

	if ( ! empty( $payload['website_price'] ) || ! empty( $payload['energy_price'] ) ) {
		$teile[]   = 'Umfang und Preis sind im Rechner gewählt';
		$naechster = 'Umfang bestätigen und Festpreis schicken';
	} elseif ( true === $reicht ) {
		$teile[]   = 'Budget reicht für den Einstieg';
		$naechster = 'Termin vorschlagen';
	} elseif ( false === $reicht ) {
		$teile[]   = 'Budget liegt unter dem Einstieg';
		$naechster = 'Kleineren Einstieg nennen oder ehrlich absagen';
	} elseif ( 'under_1000' === $werbung ) {
		$teile[]   = sprintf( 'Werbebudget liegt unter %s im Monat', hu_format_eur( HU_CAMPAIGN_MIN_BUDGET ) );
		$naechster = 'Alternative zur laufenden Betreuung nennen';
	} elseif ( '1000_5000' === $werbung ) {
		$teile[]   = sprintf( 'Werbebudget klären, laufende Betreuung lohnt ab %s im Monat', hu_format_eur( HU_CAMPAIGN_MIN_BUDGET ) );
	} elseif ( in_array( $werbung, [ '5000_15000', '15000_plus' ], true ) ) {
		$teile[]   = 'Werbebudget reicht für laufende Betreuung';
		$naechster = 'Termin vorschlagen';
	} else {
		$teile[] = 'Budget offen';
	}

	if ( 'this_week' === ( $payload['timeline'] ?? '' ) ) {
		$teile[] = 'eilig';
	}
	if ( '' !== (string) ( $payload['website_url'] ?? '' ) ) {
		$teile[] = 'Website vor der Antwort ansehen';
	}

	return implode( ', ', $teile ) . '. Vorschlag: ' . $naechster . '.';
}

/**
 * Assets des Fahrplans auf der aktuellen Route laden.
 *
 * @return void
 */
function hu_fahrplan_assets() {
	hu_enqueue_css( 'hu-fahrplan', 'fahrplan.css', [ 'nexus-system-css' ] );
	hu_enqueue_js( 'hu-fahrplan', 'fahrplan.js', [ 'nexus-core-js' ] );
}
