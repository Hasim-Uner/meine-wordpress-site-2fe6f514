<?php
/**
 * Der Weg: gemeinsamer Rahmen der Verkaufsseiten.
 *
 * Unter dem Kopf liegt der Streckenplan mit den sechs Stationen der
 * Startseite (Klick bis Auftrag). Er zeigt, welchen Abschnitt die Seite
 * abdeckt. Am linken Ende biegt die Linie ab und laeuft als Lesefortschritt
 * bis zur Anfrage (weg.js). Eine Seite kommt dazu, indem sie hier eine Zeile
 * bekommt; Templates bleiben unberuehrt.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/weg-motive.php';

/**
 * Stationen in Reihenfolge. Namen wie in front-page.php ($stations).
 *
 * @return string[]
 */
function hu_weg_stationen() {
	return [ 'Klick', 'Seite', 'Formular', 'Messung', 'CRM', 'Auftrag' ];
}

/**
 * Abdeckung je Route: erste und letzte Station (Index), Grundflaeche und ob
 * die Kapsel faehrt. Ohne den vierten Wert zeigt die Seite das einfache
 * Signal; das gilt fuer die ersten sechs Seiten, bis die Bewegung der
 * Startseite freigegeben ist.
 *
 * @return array<string,array{0:int,1:int,2:string,3?:bool}>
 */
function hu_weg_routen() {
	return [
		'/'                                    => [ 0, 5, 'tafel' ],
		'wordpress-website-erstellen-lassen'   => [ 0, 2, '' ],
		'ga4-tracking-setup'                   => [ 3, 3, '' ],
		'performance-marketing'                => [ 0, 3, '' ],
		'wordpress-agentur-hannover'           => [ 0, 5, '' ],
		'kontakt'                              => [ 2, 2, 'weg-plan--zone' ],
		'landingpage-erstellen-lassen'         => [ 1, 2, '', true ],
		'conversion-optimierung'               => [ 1, 5, '', true ],
		'server-side-tracking-b2b'             => [ 3, 4, '', true ],
		'technisches-seo-wordpress'            => [ 0, 1, '', true ],
		'webdesign-hannover'                   => [ 1, 1, '', true ],
		'wordpress-website-uebernehmen'        => [ 1, 2, '', true ],
		'whitelabel-retainer'                  => [ 1, 3, 'tafel', true ],
		'meta-ads-solar-betreuung'             => [ 0, 0, '', true ],
		'online-marketing-freelancer'          => [ 0, 3, '', true ],
	];
}

/**
 * Eintrag der aktuellen Route oder null.
 *
 * @return array{0:int,1:int,2:string,3?:bool}|null
 */
function hu_weg_aktuell() {
	return hu_weg_routen()[ hu_weg_kennung() ] ?? null;
}

/**
 * Kennung der Route: "/" oder der Pfad ohne Schraegstriche. Kontakt und die
 * Cluster-Routen laufen auch ohne Seite in der Datenbank.
 *
 * @return string
 */
function hu_weg_kennung() {
	if ( is_front_page() ) {
		return '/';
	}
	$pfad = (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- nur Vergleich gegen feste Schluessel.
	return trim( $pfad, '/' );
}

/**
 * Eigenes Bild der Route (weg-motive.php) oder null fuer den Streckenplan.
 *
 * @return array<string,mixed>|null
 */
function hu_weg_motiv() {
	return hu_weg_motive()[ hu_weg_kennung() ] ?? null;
}

/**
 * @param string[] $classes Body-Klassen.
 * @return string[]
 */
function hu_weg_body_class( $classes ) {
	$route = hu_weg_aktuell();
	if ( $route ) {
		$classes[] = 'hu-weg';
		if ( ! empty( $route[3] ) ) {
			$classes[] = 'hu-weg-fahrt';
		}
	}
	return $classes;
}
add_filter( 'body_class', 'hu_weg_body_class' );

/**
 * Nach allen Routen-Stylesheets laden: weg.css ist die letzte Schicht.
 *
 * @return void
 */
function hu_weg_assets() {
	if ( ! hu_weg_aktuell() ) {
		return;
	}
	hu_enqueue_css( 'hu-weg', 'weg.css', [ 'nexus-system-css' ] );
	hu_enqueue_js( 'hu-weg', 'weg.js' );
	if ( hu_weg_motiv() ) {
		hu_enqueue_css( 'hu-weg-motiv', 'weg-motiv.css', [ 'hu-weg' ] );
		hu_enqueue_js( 'hu-weg-motiv', 'weg-motiv.js' );
	}
}
add_action( 'wp_enqueue_scripts', 'hu_weg_assets', 120 );

/**
 * Streckenplan ausgeben. Ein Bild mit Beschreibung, keine zweite Navigation.
 *
 * @return void
 */
function hu_weg_plan() {
	$route = hu_weg_aktuell();
	// Auf /kontakt/ ist das Formular selbst die Strecke (inc/fahrplan.php).
	if ( ! $route || 'kontakt' === hu_weg_kennung() ) {
		return;
	}
	list( $von, $bis, $flaeche ) = $route;
	$motiv = hu_weg_motiv();
	if ( $motiv ) {
		hu_weg_motiv_ausgeben( $motiv, $flaeche );
		return;
	}
	$stationen = hu_weg_stationen();
	$abschnitt = $von === $bis ? $stationen[ $von ] : $stationen[ $von ] . ' bis ' . $stationen[ $bis ];
	?>
	<div class="weg-plan <?php echo esc_attr( $flaeche ); ?>" role="img" aria-label="<?php echo esc_attr( 'Strecke vom Klick bis zum Auftrag. Diese Seite: ' . $abschnitt . '.' ); ?>" style="--weg-von: <?php echo (int) $von; ?>; --weg-bis: <?php echo (int) $bis; ?>">
		<div class="weg-plan__bogen"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 24A22 22 0 0 1 24 2" fill="none" stroke="currentColor" stroke-width="4"/></svg></div>
		<div class="weg-plan__gleis">
			<span class="weg-plan__abschnitt"></span>
			<?php foreach ( $stationen as $i => $name ) : ?>
				<span class="weg-plan__halt<?php echo $i >= $von && $i <= $bis ? ' ist-hier' : ''; ?>" style="--i: <?php echo (int) $i; ?>"><i></i><b><?php echo esc_html( $name ); ?></b></span>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
}
add_action( 'wp_body_open', 'hu_weg_plan', 40 );
