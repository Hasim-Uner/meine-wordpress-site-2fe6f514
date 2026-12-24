<?php
/**
 * Der Weg: eigene Bilder fuer Seiten, deren Thema mehr verlangt als den
 * Streckenplan mit sechs Stationen.
 *
 * Jedes Motiv zeigt den Kern seiner Leistung in derselben Linie: Es beginnt
 * am Bogen der Leselinie und ist ohne JavaScript vollstaendig gezeichnet.
 * weg-motiv.js laesst es einmal ablaufen.
 *
 * Koordinaten: x in Prozent der Breite, y in Sechzehnteln eines rem
 * (Hoehe 96). Linien stehen in einem gestreckten SVG, deshalb liegen
 * Zeichen und Namen als HTML darueber.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Motive je Route.
 *
 * - text:   Beschreibung fuer Vorleseprogramme
 * - y:      Hoehe, auf der die Linie am Bogen ansetzt
 * - linien: Name => [ Pfad, Art ]; Art: grund, aktiv, offen
 * - halte:  [ x, y, Name, Lage des Namens, Zeichen, Klassen ]
 *
 * @return array<string,array<string,mixed>>
 */
function hu_weg_motive() {
	return [
		// Eine Linie, an der die fuenf Teile des Angebots entstehen.
		'wordpress-website-erstellen-lassen' => [
			'name'   => 'bau',
			'text'   => 'Eine Linie, an der die Website entsteht: Seite, Suche, Formular, Cockpit und zuletzt die Testanfrage.',
			'y'      => 60,
			'linien' => [ 'stamm' => [ 'M0 60H92', 'aktiv' ] ],
			'halte'  => [
				[ 8, 60, 'Seite', 'unten', 'M1 1h42v34H1zM1 9h42M7 16h15M7 22h11M7 28h13M28 16h9v12h-9z', 'ist-teil' ],
				[ 29, 60, 'Suche', 'unten', 'M6 1h32a5 5 0 0 1 0 10H6A5 5 0 0 1 6 1zM2 19h26M2 26h40M2 33h18', 'ist-teil' ],
				[ 50, 60, 'Formular', 'unten', 'M2 1h40v8H2zM2 14h40v8H2zM2 27h20v8H2z', 'ist-teil' ],
				[ 71, 60, 'Cockpit', 'unten', 'M1 1v34h42M10 28v-9M19 28V13M28 28v-6M37 28V6', 'ist-teil' ],
				[ 92, 60, 'Testanfrage', 'unten', 'M2 4h40v30H2zM2 4l20 17L42 4', 'ist-teil ist-ziel' ],
			],
		],
		// Zwei Zaehlungen nebeneinander; eine Conversion hat keine Anfrage.
		'ga4-tracking-setup'                 => [
			'name'   => 'abgleich',
			'text'   => 'Zwei Linien im Abgleich: was Google Ads zählt und was im Postfach ankommt. Eine gezählte Conversion ohne Anfrage wird gestrichen, die übrigen stimmen überein.',
			'y'      => 30,
			'linien' => [
				'ads'  => [ 'M0 30H96.5C99 30 100 36 100 48', 'aktiv' ],
				'post' => [ 'M0 66H96.5C99 66 100 60 100 48', 'aktiv' ],
			],
			'halte'  => [
				[ 0, 30, 'Google Ads zählt', 'oben-start', '', '' ],
				[ 0, 66, 'Im Postfach', 'unten-start', '', '' ],
				[ 24, 30, '', '', '', 'ist-paar' ],
				[ 40, 30, '', '', '', 'ist-paar' ],
				[ 56, 30, 'Doppelt gezählt', 'unten', '', 'ist-falsch' ],
				[ 72, 30, '', '', '', 'ist-paar' ],
				[ 86, 30, '', '', '', 'ist-paar' ],
				[ 100, 48, 'Stimmt', 'unten-ende', 'M3 8.6l3.4 3.4L13 4.6', 'ist-scheibe' ],
			],
		],
		// Ein Kreislauf: Was im Vertrieb passiert, steuert die naechste Anzeige.
		'performance-marketing'              => [
			'name'   => 'kreis',
			'text'   => 'Ein Kreislauf: von der Anzeige über Seite und Anfrage zum Auftrag und als Rückmeldung zurück zur Anzeige.',
			'y'      => 24,
			'linien' => [
				'hin'     => [ 'M0 24H92', 'aktiv' ],
				'zurueck' => [ 'M92 24H96.5C99 24 100 28 100 38V62C100 72 99 76 96.5 76H3.5C1 76 0 72 0 62V24', 'rueck' ],
			],
			'halte'  => [
				[ 0, 24, 'Anzeige', 'unten-innen', 'M4 3l9 4-3.9 1.3L7.6 12.6z', 'ist-scheibe' ],
				[ 32, 24, 'Seite', 'unten', '', '' ],
				[ 63, 24, 'Anfrage', 'unten', '', '' ],
				[ 92, 24, 'Auftrag', 'unten-links', 'M3 8.6l3.4 3.4L13 4.6', 'ist-scheibe' ],
				[ 50, 76, 'Rückmeldung', 'auf', '', 'ist-stumm' ],
			],
		],
		// Paralleltest: im Browser gehen Signale verloren, ueber den Server nicht.
		'server-side-tracking-b2b'           => [
			'name'   => 'gabel',
			'text'   => 'Zwei Messwege nach der Einwilligung: Im Browser bleiben Signale hängen, über den eigenen Server kommen sie bei Google Ads an.',
			'y'      => 48,
			'linien' => [
				'browser' => [ 'M30 48C34 48 34 14 38 14H76C80 14 80 48 84 48', 'offen' ],
				'stamm'   => [ 'M0 48H30', 'aktiv' ],
				'server'  => [ 'M30 48C34 48 34 82 38 82H76C80 82 80 48 84 48H100', 'aktiv' ],
			],
			'halte'  => [
				[ 0, 48, 'Website', 'unten-start', '', '' ],
				[ 21, 48, 'Einwilligung', 'oben', '', '' ],
				[ 57, 14, 'Browser', 'unten', '', 'ist-sperre' ],
				[ 57, 82, 'Eigener Server', 'oben', '', '' ],
				[ 100, 48, 'Google Ads', 'unten-ende', 'M4 13V9M8 13V3.5M12 13V6.5', 'ist-scheibe' ],
			],
		],
		// Die Strecke wird duenner; an drei Stellen setzt der Befund an.
		'conversion-optimierung'             => [
			'name'   => 'verlust',
			'text'   => 'Vom Einstieg bis zur Rückmeldung wird die Linie dünner, weil unterwegs Anfragen verloren gehen. Drei nummerierte Hebel zeigen, wo die Arbeit ansetzt.',
			'y'      => 42,
			'linien' => [
				'stamm' => [ 'M0 40L2 33H18L20 35.5H38L40 37.5H78L80 39.5H100V44.5H80L78 46.5H40L38 48.5H20L18 51H2L0 44z', 'flaeche' ],
				'spur'  => [ 'M0 42H100', 'spur' ],
			],
			'halte'  => [
				[ 0, 42, 'Einstieg', 'oben-start', '', '' ],
				[ 20, 42, 'Angebot', 'oben', '1', 'ist-hebel' ],
				[ 40, 42, 'Formular', 'oben', '2', 'ist-hebel' ],
				[ 60, 42, 'Messung', 'oben', '', 'ist-schmal-aus' ],
				[ 80, 42, 'Einordnung', 'oben', '3', 'ist-hebel ist-schmal-aus' ],
				[ 100, 42, 'Rückmeldung', 'oben-ende', '', '' ],
			],
		],
		// Der Weg eines Crawlers durch die Website.
		'technisches-seo-wordpress'          => [
			'name'   => 'baum',
			'text'   => 'Der Weg einer Suchmaschine durch die Website: von der Startseite über Weiterleitungen und Ladezeit bis in den Index.',
			'y'      => 48,
			'linien' => [
				'g1'    => [ 'M22 48C27 48 27 16 32 16H60', 'offen' ],
				'g2'    => [ 'M22 48H90', 'offen' ],
				'g3'    => [ 'M22 48C27 48 27 80 32 80H74', 'offen' ],
				'stamm' => [ 'M0 48H22', 'aktiv' ],
				'a1'    => [ 'M22 48C27 48 27 16 32 16H60', 'aktiv' ],
				'a2'    => [ 'M22 48H90', 'aktiv' ],
				'a3'    => [ 'M22 48C27 48 27 80 32 80H74', 'aktiv' ],
			],
			'halte'  => [
				[ 0, 48, 'Startseite', 'unten-start', '', '' ],
				[ 42, 16, '', '', '', 'ist-klein' ],
				[ 42, 48, '', '', '', 'ist-klein' ],
				[ 66, 48, '', '', '', 'ist-klein' ],
				[ 53, 80, '', '', '', 'ist-klein' ],
				[ 60, 16, 'Weiterleitung', 'rechts', 'M3 4v3.5a2 2 0 0 0 2 2h7.5M9.8 6.7l2.8 2.8-2.8 2.8', 'ist-scheibe' ],
				[ 74, 80, 'Ladezeit', 'rechts', 'M9 2.5L4 9h4l-1 4.5L12 7H8z', 'ist-scheibe' ],
				[ 90, 48, 'Index', 'rechts', 'M7 2.8a4.2 4.2 0 1 1 0 8.4 4.2 4.2 0 0 1 0-8.4zM10.2 10.2l3.3 3.3', 'ist-scheibe' ],
			],
		],
	];
}

/**
 * Motiv ausgeben.
 *
 * @param array<string,mixed> $motiv   Eintrag aus hu_weg_motive().
 * @param string              $flaeche Klasse der Grundflaeche.
 * @return void
 */
function hu_weg_motiv_ausgeben( $motiv, $flaeche ) {
	?>
	<div class="weg-plan weg-motiv <?php echo esc_attr( $flaeche ); ?>" data-motiv="<?php echo esc_attr( $motiv['name'] ); ?>" role="img" aria-label="<?php echo esc_attr( $motiv['text'] ); ?>" style="--weg-y: <?php echo (int) $motiv['y']; ?>">
		<div class="weg-plan__bogen"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 24A22 22 0 0 1 24 2" fill="none" stroke="currentColor" stroke-width="4"/></svg></div>
		<div class="weg-motiv__bild">
			<?php foreach ( $motiv['linien'] as $name => $linie ) : ?>
				<svg class="weg-motiv__linie ist-<?php echo esc_attr( $linie[1] ); ?>" data-linie="<?php echo esc_attr( $name ); ?>" viewBox="0 0 100 96" preserveAspectRatio="none" aria-hidden="true"><path d="<?php echo esc_attr( $linie[0] ); ?>" vector-effect="non-scaling-stroke"/></svg>
			<?php endforeach; ?>
			<?php
			foreach ( $motiv['halte'] as list( $x, $y, $name, $lage, $zeichen, $klassen ) ) :
				$kasten = false !== strpos( $klassen, 'ist-teil' ) ? '-1 -1 46 38' : '0 0 16 16';
				?>
				<span class="weg-motiv__halt <?php echo esc_attr( $klassen ); ?>" style="--x: <?php echo (int) $x; ?>; --y: <?php echo (int) $y; ?>"><i></i>
					<?php if ( is_numeric( $zeichen ) ) : ?>
						<em><?php echo esc_html( $zeichen ); ?></em>
					<?php elseif ( $zeichen ) : ?>
						<svg viewBox="<?php echo esc_attr( $kasten ); ?>" aria-hidden="true"><path pathLength="1" d="<?php echo esc_attr( $zeichen ); ?>"/></svg>
					<?php endif; ?>
					<?php if ( $name ) : ?>
						<b class="ist-<?php echo esc_attr( $lage ); ?>"><?php echo esc_html( $name ); ?></b>
					<?php endif; ?>
				</span>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
}
