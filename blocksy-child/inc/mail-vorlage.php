<?php
/**
 * Gemeinsame Vorlage aller Mails, die die Website verschickt.
 *
 * Ein Aufrufer beschreibt den Inhalt als Bausteine; hier entstehen daraus die
 * HTML-Fassung und die Textfassung. Drei Arten:
 *
 * - `kunde`:  Bestaetigung. Fuehrt die Danke-Ansicht des Formulars weiter,
 *             mit derselben Strecke bis zum Portraet.
 * - `blog`:   Artikel-Hinweise, ohne Strecke, mit Impressum.
 * - `intern`: Meldung an kontakt@. Wer, was, bis wann, Antworten.
 *
 * Aufbau als Tabellen mit Inline-Farben: Outlook (Windows) kennt weder
 * flex/grid noch border-radius, Gmail verwirft unbekannte Regeln. Das <style>
 * enthaelt nur, worauf verzichtet werden kann: schmale Anzeigen und dunkle
 * Darstellung. Bilder sind Beiwerk, ohne sie fehlt keine Aussage.
 *
 * Die Farben entsprechen den Tokens in assets/css/system.css; Mails koennen
 * keine CSS-Variablen lesen.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const HU_MAIL_SCHRIFT = "Figtree, -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif";

/** Farben: --papier, --zone, --tinte, --grau, --haar, --stempel, --weg-nacht, --weg-glut. */
const HU_MAIL_FARBEN = [
	'papier'  => '#ffffff',
	'zone'    => '#f7f6f3',
	'tinte'   => '#171412',
	'grau'    => '#5b554d',
	'haar'    => '#dedad3',
	'stempel' => '#171412',
	'nacht'   => '#17140f',
	'glut'    => '#f3df8b',
	'hell'    => '#ffffff',
	'leise'   => '#a89f93',
];

/**
 * Eine Mail aus Bausteinen bauen.
 *
 * Bausteine:
 * - `daten`:   titel, zeilen (Bezeichnung => Text oder [ 'text', 'url' ]). Leere Werte entfallen.
 * - `text`:    titel, text (Zeilenumbrueche bleiben erhalten).
 * - `hinweis`: titel, text. Hervorgehoben.
 * - `knoepfe`: knoepfe, Liste aus [ 'text', 'url' ]. Der erste ist der Hauptweg.
 * - `klein`:   text, optional link [ 'text', 'url' ].
 *
 * Alle Texte werden hier maskiert; Aufrufer uebergeben Klartext.
 *
 * @param array $args art, vorschau, kopf, stand, titel, einleitung, bausteine, gruss, fuss.
 * @return string HTML. Die Textfassung liefert hu_mail_text().
 */
function hu_mail( array $args ) {
	$args += [
		'art'        => 'intern',
		'vorschau'   => '',
		'kopf'       => '',
		'stand'      => '',
		'titel'      => '',
		'einleitung' => '',
		'bausteine'  => [],
		'gruss'      => '',
		'fuss'       => '',
	];

	$html = hu_mail_html( $args );
	hu_mail_text( $html, hu_mail_klartext( $args ) );

	return $html;
}

/**
 * Textfassung zu einer HTML-Mail merken und lesen.
 *
 * wp_mail() nimmt nur einen Inhalt an. Der Versand holt sich hier die zweite.
 *
 * @param string      $html HTML-Fassung.
 * @param string|null $text Textfassung zum Merken; null liest nur.
 * @return string Leer, wenn die Mail nicht aus dieser Vorlage stammt.
 */
function hu_mail_text( $html, $text = null ) {
	static $texte = [];

	$schluessel = md5( (string) $html );
	if ( null !== $text ) {
		$texte[ $schluessel ] = (string) $text;
	}

	return $texte[ $schluessel ] ?? '';
}

/**
 * Zugesagte Antwortfrist als Datum.
 *
 * Im Mailtext reicht der Tag, eine Uhrzeit auf die Minute klingt nach Automat.
 * In der internen Meldung zaehlt sie.
 *
 * @param bool $mit_uhrzeit Kurzform mit Uhrzeit, wie in der Danke-Ansicht.
 * @return string "bis Montag, 28. Dezember" oder "bis Mo, 28. Dez, 14:00 Uhr".
 */
function hu_mail_frist( $mit_uhrzeit = false ) {
	if ( ! function_exists( 'nexus_compute_intake_response_deadline' ) ) {
		return hu_response_promise( 'window' );
	}

	$frist = nexus_compute_intake_response_deadline();
	if ( $mit_uhrzeit ) {
		return 'bis ' . $frist['human'];
	}

	$tag    = new DateTimeImmutable( $frist['iso'] );
	$tage   = [ 1 => 'Montag', 'Dienstag', 'Mittwoch', 'Donnerstag', 'Freitag', 'Samstag', 'Sonntag' ];
	$monate = [ 1 => 'Januar', 'Februar', 'März', 'April', 'Mai', 'Juni', 'Juli', 'August', 'September', 'Oktober', 'November', 'Dezember' ];

	return sprintf( 'bis %1$s, %2$d. %3$s', $tage[ (int) $tag->format( 'N' ) ], (int) $tag->format( 'j' ), $monate[ (int) $tag->format( 'n' ) ] );
}

/**
 * Fusszeile einer Bestaetigung an eine ungepruefte Adresse.
 *
 * @param bool $ihr Anrede "ihr" statt "Sie".
 * @return string
 */
function hu_mail_fuss_kunde( $ihr = false ) {
	return $ihr
		? 'Ihr bekommt diese E-Mail, weil mit eurer Adresse eine Anfrage auf hasimuener.de abgeschickt wurde. Wart ihr das nicht, löscht diese E-Mail einfach.'
		: 'Sie bekommen diese E-Mail, weil mit Ihrer Adresse eine Anfrage auf hasimuener.de abgeschickt wurde. Waren Sie das nicht, löschen Sie diese E-Mail einfach.';
}

/**
 * Baustein mit den Wegen aus einer internen Meldung: antworten, CRM.
 *
 * @param string $email   Adresse der anfragenden Person.
 * @param string $betreff Betreff der Antwort.
 * @param int    $eintrag CRM-Eintrag, 0 wenn die Speicherung gescheitert ist.
 * @return array[] Bausteine.
 */
function hu_mail_wege( $email, $betreff, $eintrag ) {
	$knoepfe = [ [ 'Antworten', 'mailto:' . $email . '?subject=' . rawurlencode( $betreff ) ] ];
	if ( (int) $eintrag > 0 ) {
		$knoepfe[] = [ 'Im CRM öffnen', admin_url( 'post.php?post=' . (int) $eintrag . '&action=edit' ) ];
	}

	$bausteine = [ [ 'art' => 'knoepfe', 'knoepfe' => $knoepfe ] ];
	if ( (int) $eintrag <= 0 ) {
		$bausteine[] = [ 'art' => 'hinweis', 'titel' => 'Nicht im CRM gespeichert', 'text' => 'Bitte von Hand anlegen.' ];
	}

	return $bausteine;
}

/**
 * Baustein zur Herkunft einer Anfrage. Eigene Adressen stehen als Pfad.
 *
 * @param array                 $payload Payload mit den bereinigten Herkunftsfeldern.
 * @param array<string, string> $weitere Weitere Zeilen, z. B. die Klick-ID.
 * @return array Baustein.
 */
function hu_mail_herkunft( array $payload, array $weitere = [] ) {
	$zeilen = function_exists( 'nexus_get_inquiry_attribution_pairs' ) ? nexus_get_inquiry_attribution_pairs( $payload ) : [];
	$zeilen = array_filter( array_map( 'strval', $zeilen + $weitere ), static function ( $wert ) { return '' !== $wert; } );
	$start  = rtrim( home_url( '/' ), '/' );

	if ( ! $zeilen ) {
		return [ 'art' => 'klein', 'text' => 'Herkunft: direkter Aufruf, keine weiteren Angaben.' ];
	}

	return [
		'art'    => 'daten',
		'titel'  => 'Herkunft',
		'zeilen' => array_map(
			static function ( $wert ) use ( $start ) {
				if ( 0 !== strpos( $wert, $start . '/' ) ) {
					return $wert;
				}

				return $start . '/' === $wert ? 'Startseite' : substr( $wert, strlen( $start ) );
			},
			$zeilen
		),
	];
}

/* ── HTML ─────────────────────────────────────────────────────────── */

/**
 * @param array $args Siehe hu_mail().
 * @return string
 */
function hu_mail_html( array $args ) {
	$f     = HU_MAIL_FARBEN;
	$kunde = 'kunde' === $args['art'];
	$html  = '';

	foreach ( $args['bausteine'] as $baustein ) {
		$html .= hu_mail_baustein( $baustein );
	}

	if ( '' !== $args['gruss'] ) {
		$html .= '<p class="m-text" style="' . hu_mail_stil( 'tinte', 16, 1.6 ) . ' margin:32px 0 0;">' . nl2br( esc_html( $args['gruss'] ) ) . '</p>';
	}

	ob_start();
	?>
<!doctype html>
<html lang="de">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="x-apple-disable-message-reformatting">
<meta name="format-detection" content="telephone=no, date=no, address=no, email=no, url=no">
<meta name="color-scheme" content="light dark">
<meta name="supported-color-schemes" content="light dark">
<?php // Leer: Manche Postfaecher zeigen den Titel in der Vorschau vor dem Vorschautext. ?>
<title></title>
<style>
@media (max-width: 480px) {
	.m-innen { padding-left: 22px !important; padding-right: 22px !important; }
	.m-titel { font-size: 29px !important; }
	.m-knoepfe { width: 100% !important; }
	.m-knopf { display: block !important; text-align: center !important; }
	.m-knopfzelle { display: block !important; width: 100% !important; padding: 0 0 10px !important; }
}
@media (prefers-color-scheme: dark) {
	.m-grund { background: #0e0c09 !important; }
	.m-karte, .m-innen--hell { background: #1f1b16 !important; }
	.m-karte { border-color: #3a342c !important; }
	.m-text { color: #f3eee7 !important; }
	.m-grau { color: #bdb4a8 !important; }
	.m-linie { border-color: #3a342c !important; }
	.m-link { color: #f3df8b !important; }
	.m-hinweis { background: #2b251e !important; border-left-color: #f3df8b !important; }
	.m-haupt { background: #f3df8b !important; border-color: #f3df8b !important; }
	.m-haupt a { color: #171412 !important; }
}
</style>
</head>
<body class="m-grund" style="margin:0; padding:0; background:<?php echo $f['zone']; ?>;">
<div style="display:none; max-height:0; overflow:hidden; opacity:0; mso-hide:all; font-size:1px; line-height:1px; color:<?php echo $f['zone']; ?>;"><?php echo esc_html( $args['vorschau'] ) . str_repeat( ' &#847;&zwnj;&nbsp;', 60 ); ?></div>
<table role="presentation" class="m-grund" width="100%" cellspacing="0" cellpadding="0" border="0" bgcolor="<?php echo $f['zone']; ?>" style="background:<?php echo $f['zone']; ?>;">
<tr><td align="center" style="padding:28px 12px;">
<!--[if mso]><table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0"><tr><td><![endif]-->
<table role="presentation" class="m-karte" width="100%" cellspacing="0" cellpadding="0" border="0" bgcolor="<?php echo $f['papier']; ?>" style="max-width:600px; background:<?php echo $f['papier']; ?>; border:1px solid <?php echo $f['haar']; ?>; border-radius:3px; border-collapse:separate; overflow:hidden;">
<tr><td class="m-innen" bgcolor="<?php echo $f['nacht']; ?>" style="background:<?php echo $f['nacht']; ?>; padding:22px 36px <?php echo $kunde ? '24px' : '20px'; ?>;">
<?php echo hu_mail_kopf( $args, $kunde ); // raw-ok -- unten maskiert. ?>
</td></tr>
<tr><td class="m-innen m-innen--hell" style="padding:36px 36px 40px;">
<h1 class="m-text m-titel" style="<?php echo hu_mail_stil( 'tinte', 34, 1.15 ); ?> margin:0; font-weight:600; letter-spacing:-0.02em; word-break:break-word;"><?php echo esc_html( $args['titel'] ); ?></h1>
<?php if ( '' !== $args['einleitung'] ) : ?>
<p class="m-text" style="<?php echo hu_mail_stil( 'tinte', 17, 1.55 ); ?> margin:12px 0 0;"><?php echo nl2br( esc_html( $args['einleitung'] ) ); ?></p>
<?php endif; ?>
<?php echo $html; // raw-ok -- Bausteine sind maskiert. ?>
</td></tr>
</table>
<!--[if mso]></td></tr></table><![endif]-->
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;">
<tr><td class="m-innen m-grau" style="padding:18px 36px 0; <?php echo hu_mail_stil( 'grau', 13, 1.6 ); ?>">
<?php echo esc_html( $args['fuss'] ); ?>
<?php if ( 'intern' !== $args['art'] ) : ?>
<br><br>Haşim Üner &middot; <?php echo implode( ' &middot; ', array_map( static function ( $link ) { return hu_mail_link( $link[0], $link[1], 'grau' ); }, hu_mail_fusslinks() ) ); // raw-ok -- hu_mail_link() maskiert. ?>
<?php endif; ?>
</td></tr>
</table>
</td></tr>
</table>
</body>
</html>
	<?php

	return trim( ob_get_clean() );
}

/**
 * Dunkler Kopf: bei Bestaetigungen die Strecke bis zum Portraet, sonst eine Zeile.
 *
 * @param array $args  Siehe hu_mail().
 * @param bool  $kunde Bestaetigung.
 * @return string
 */
function hu_mail_kopf( array $args, $kunde ) {
	$f     = HU_MAIL_FARBEN;
	$zeile = '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0"><tr>'
		. '<td align="left" style="' . hu_mail_stil( 'hell', 15, 1.4 ) . ' font-weight:600;">' . esc_html( $args['kopf'] ) . '</td>'
		. '<td align="right" style="' . hu_mail_stil( $kunde ? 'leise' : 'glut', 15, 1.4 ) . ( $kunde ? '' : ' font-weight:600;' ) . '">' . esc_html( $args['stand'] ) . '</td>'
		. '</tr></table>';

	if ( ! $kunde ) {
		return $zeile;
	}

	$punkt  = '<td width="13" style="width:13px;"><table role="presentation" cellspacing="0" cellpadding="0" border="0"><tr><td width="13" height="13" bgcolor="' . $f['glut'] . '" style="width:13px; height:13px; border-radius:50%; background:' . $f['glut'] . '; font-size:0; line-height:0;">&nbsp;</td></tr></table></td>';
	$gleis  = '<td><table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0"><tr><td height="3" bgcolor="' . $f['glut'] . '" style="height:3px; background:' . $f['glut'] . '; font-size:0; line-height:0; mso-line-height-rule:exactly;">&nbsp;</td></tr></table></td>';
	$ziel   = '<td width="72" style="width:72px;"><img src="' . esc_url( get_stylesheet_directory_uri() . '/assets/img/mail-angekommen-144.png?v=2' ) . '" width="72" height="72" alt="" style="display:block; width:72px; height:72px; border:0;"></td>';

	return $zeile . '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-top:12px;"><tr>'
		. str_repeat( $punkt . $gleis, 4 ) . $ziel . '</tr></table>';
}

/**
 * @param array $baustein Siehe hu_mail().
 * @return string
 */
function hu_mail_baustein( array $baustein ) {
	$f     = HU_MAIL_FARBEN;
	$titel = (string) ( $baustein['titel'] ?? '' );
	$kopf  = '' !== $titel
		? '<h2 class="m-text" style="' . hu_mail_stil( 'tinte', 17, 1.4 ) . ' margin:%s; font-weight:600;">' . str_replace( '%', '%%', esc_html( $titel ) ) . '</h2>'
		: '';

	switch ( $baustein['art'] ) {
		case 'daten':
			$zeilen = hu_mail_zeilen( $baustein );
			if ( ! $zeilen ) {
				return '';
			}

			$html = '';
			$rand = 'border-top:1px solid ' . $f['tinte'] . ';';
			foreach ( $zeilen as $name => $wert ) {
				$inhalt = '' !== $wert[1] ? hu_mail_link( $wert[0], $wert[1] ) : nl2br( esc_html( $wert[0] ) );
				$html  .= '<tr><td class="m-grau m-linie" width="36%" valign="top" style="width:36%; padding:11px 14px 11px 0; ' . $rand . ' border-bottom:1px solid ' . $f['haar'] . '; ' . hu_mail_stil( 'grau', 15, 1.5 ) . '">' . esc_html( $name ) . '</td>'
					. '<td class="m-text m-linie" valign="top" style="padding:11px 0; ' . $rand . ' border-bottom:1px solid ' . $f['haar'] . '; ' . hu_mail_stil( 'tinte', 15, 1.5 ) . ' font-weight:600; word-break:break-word;">' . $inhalt . '</td></tr>';
				$rand   = '';
			}

			return sprintf( $kopf, '34px 0 12px' ) . '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-collapse:collapse;' . ( '' === $kopf ? ' margin-top:26px;' : '' ) . '">' . $html . '</table>';

		case 'text':
			return sprintf( $kopf, '34px 0 8px' ) . '<p class="m-text" style="' . hu_mail_stil( 'tinte', 16, 1.6 ) . ' margin:' . ( '' === $kopf ? '26px' : '0' ) . ' 0 0; word-break:break-word;">' . nl2br( esc_html( (string) $baustein['text'] ) ) . '</p>';

		case 'hinweis':
			return '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-top:26px;"><tr><td class="m-hinweis" bgcolor="' . $f['zone'] . '" style="padding:16px 18px; background:' . $f['zone'] . '; border-left:3px solid ' . $f['stempel'] . ';">'
				. sprintf( $kopf, '0 0 4px' ) . '<p class="m-text" style="' . hu_mail_stil( 'tinte', 15, 1.55 ) . ' margin:0;">' . nl2br( esc_html( (string) $baustein['text'] ) ) . '</p></td></tr></table>';

		case 'knoepfe':
			$html = '';
			foreach ( $baustein['knoepfe'] as $nummer => $knopf ) {
				$haupt = 0 === $nummer;
				$html .= '<td class="m-knopfzelle" style="padding:0 10px 0 0;"><table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0"><tr><td' . ( $haupt ? ' class="m-haupt" bgcolor="' . $f['stempel'] . '"' : ' class="m-linie"' ) . ' style="mso-padding-alt:13px 22px; border-radius:3px; border:1px solid ' . ( $haupt ? $f['stempel'] . '; background:' . $f['stempel'] : $f['haar'] ) . ';">'
					. '<a class="m-knopf' . ( $haupt ? '' : ' m-text' ) . '" href="' . esc_url( $knopf[1] ) . '" style="display:inline-block; padding:13px 22px; ' . hu_mail_stil( $haupt ? 'hell' : 'tinte', 16, 1.3 ) . ' font-weight:600; text-decoration:none;">' . esc_html( $knopf[0] ) . '</a></td></tr></table></td>';
			}

			return '<table role="presentation" cellspacing="0" cellpadding="0" border="0" class="m-knoepfe" style="margin-top:28px;"><tr>' . $html . '</tr></table>';

		case 'klein':
			return '<p class="m-grau" style="' . hu_mail_stil( 'grau', 14, 1.6 ) . ' margin:26px 0 0;">' . nl2br( esc_html( (string) $baustein['text'] ) )
				. ( ! empty( $baustein['link'] ) ? ' ' . hu_mail_link( $baustein['link'][0], $baustein['link'][1] ) : '' ) . '</p>';
	}

	return '';
}

/**
 * Schriftangaben eines Elements. Jedes nennt sie selbst, weil Outlook nicht erbt.
 *
 * @param string $farbe  Schluessel aus HU_MAIL_FARBEN.
 * @param int    $groesse Pixel.
 * @param float  $hoehe   Zeilenhoehe.
 * @return string
 */
function hu_mail_stil( $farbe, $groesse, $hoehe ) {
	return 'font-family:' . HU_MAIL_SCHRIFT . '; font-size:' . $groesse . 'px; line-height:' . $hoehe . '; color:' . HU_MAIL_FARBEN[ $farbe ] . ';';
}

/**
 * @param string $text  Linktext.
 * @param string $url   Ziel.
 * @param string $farbe Schluessel aus HU_MAIL_FARBEN.
 * @return string
 */
function hu_mail_link( $text, $url, $farbe = 'stempel' ) {
	return '<a class="' . ( 'grau' === $farbe ? 'm-grau' : 'm-link' ) . '" href="' . esc_url( $url ) . '" style="color:' . HU_MAIL_FARBEN[ $farbe ] . '; text-decoration:underline;">' . esc_html( $text ) . '</a>';
}

/** @return array<int, array{0:string,1:string}> */
function hu_mail_fusslinks() {
	return [
		[ 'hasimuener.de', home_url( '/' ) ],
		[ 'Impressum', home_url( '/impressum/' ) ],
		[ 'Datenschutz', home_url( '/datenschutz/' ) ],
	];
}

/**
 * Zeilen eines Datenbausteins ohne leere Werte.
 *
 * @param array $baustein Siehe hu_mail().
 * @return array<string, array{0:string,1:string}> Bezeichnung => [ Text, URL ].
 */
function hu_mail_zeilen( array $baustein ) {
	$zeilen = [];
	foreach ( (array) ( $baustein['zeilen'] ?? [] ) as $name => $wert ) {
		$wert = is_array( $wert ) ? [ trim( (string) $wert[0] ), (string) ( $wert[1] ?? '' ) ] : [ trim( (string) $wert ), '' ];
		if ( '' !== $wert[0] ) {
			$zeilen[ $name ] = $wert;
		}
	}

	return $zeilen;
}

/* ── Text ─────────────────────────────────────────────────────────── */

/**
 * @param array $args Siehe hu_mail().
 * @return string
 */
function hu_mail_klartext( array $args ) {
	$teile = [ $args['titel'], $args['einleitung'] ];

	if ( 'intern' === $args['art'] ) {
		array_unshift( $teile, implode( ' · ', array_filter( [ $args['kopf'], $args['stand'] ] ) ) );
	}

	foreach ( $args['bausteine'] as $baustein ) {
		$zeilen = '' !== (string) ( $baustein['titel'] ?? '' ) ? [ $baustein['titel'] ] : [];

		if ( 'daten' === $baustein['art'] ) {
			$daten = hu_mail_zeilen( $baustein );
			if ( ! $daten ) {
				continue;
			}
			foreach ( $daten as $name => $wert ) {
				$zeilen[] = $name . ': ' . $wert[0] . ( preg_match( '~^https?:~', $wert[1] ) && $wert[1] !== $wert[0] ? ' (' . $wert[1] . ')' : '' );
			}
		} elseif ( 'knoepfe' === $baustein['art'] ) {
			foreach ( $baustein['knoepfe'] as $knopf ) {
				// Antworten geht in der Textfassung ueber das Mailprogramm.
				if ( 0 !== strpos( $knopf[1], 'mailto:' ) ) {
					$zeilen[] = $knopf[0] . ': ' . $knopf[1];
				}
			}
		} else {
			$zeilen[] = (string) $baustein['text'] . ( ! empty( $baustein['link'] ) ? ' ' . $baustein['link'][0] . ': ' . $baustein['link'][1] : '' );
		}

		$teile[] = implode( "\n", $zeilen );
	}

	$teile[] = $args['gruss'];
	$teile[] = '' !== $args['fuss'] ? "--\n" . $args['fuss'] : '';

	if ( 'intern' !== $args['art'] ) {
		$teile[] = implode( "\n", array_map( static function ( $link ) { return $link[0] . ': ' . $link[1]; }, hu_mail_fusslinks() ) );
	}

	return implode( "\n\n", array_filter( array_map( 'trim', $teile ), static function ( $wert ) { return '' !== $wert; } ) ) . "\n";
}

/* ── Versand ──────────────────────────────────────────────────────── */

/**
 * Textfassung, Absendername und Zaehlverzicht fuer den Versand ueber Brevo.
 *
 * @param array $payload  Anfrage an die Brevo-API.
 * @param array $atts     Argumente von wp_mail().
 * @param array $settings Mail-Einstellungen.
 * @param array $headers  Zerlegte Kopfzeilen.
 * @return array
 */
function hu_mail_brevo_payload( $payload, $atts = [], $settings = [], $headers = [] ) {
	$text = hu_mail_text( (string) ( $payload['htmlContent'] ?? '' ) );
	if ( '' === $text ) {
		return $payload;
	}

	$payload['textContent'] = $text;

	// Meldungen an mich selbst sollen im Posteingang nicht wie eigene Mails aussehen.
	if ( isset( $payload['sender'] ) ) {
		$payload['sender']['name'] = in_array( 'internal_notification', (array) ( $payload['tags'] ?? [] ), true )
			? 'Website Haşim Üner'
			: wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	}

	// Brevo ordnet Oeffnungen und Klicks damit keiner Person zu.
	foreach ( (array) ( $payload['to'] ?? [] ) as $nummer => $empfaenger ) {
		$payload['to'][ $nummer ]['contactPixelTrackingConsent'] = false;
	}

	return $payload;
}
add_filter( 'nexus_brevo_api_payload', 'hu_mail_brevo_payload', 10, 4 );

/**
 * Textfassung auch auf dem SMTP-Weg mitgeben.
 *
 * @param object $phpmailer PHPMailer.
 * @return void
 */
function hu_mail_phpmailer_text( $phpmailer ) {
	$text = hu_mail_text( (string) $phpmailer->Body );
	if ( '' !== $text && '' === (string) $phpmailer->AltBody ) {
		$phpmailer->AltBody = $text;
	}
}
add_action( 'phpmailer_init', 'hu_mail_phpmailer_text', 20 );
