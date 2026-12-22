<?php
/**
 * Übersicht der beiden Fassungen, erste Seite nach der Passwortabfrage. Eigenständiges Dokument.
 * Erwartet $hu_args aus template-event-berlin.php.
 *
 * @package Blocksy_Child
 */

defined( 'ABSPATH' ) || exit;

$hu_args      = $hu_args ?? [];
$hu_base      = get_stylesheet_directory_uri();
$hu_fassungen = [
	'1' => [ 'Bei Tageslicht', 'Die Sonne wandert über das Tischtuch. Mit dem heutigen Logo.' ],
	'2' => [ 'Bei Kerzenlicht', 'Eine Fahrt über die lange Tafel. Mit einem neuen Schriftzug.' ],
];
?>
<!doctype html>
<html lang="de">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<meta name="theme-color" content="#14110f">
<title>La Cocina Berlin · Zwei Fassungen</title>
<style>
@font-face{font-family:Caslon;src:url(<?php echo esc_url( $hu_base . '/fonts/LibreCaslonCondensed-var-latin.woff2' ); ?>) format("woff2");font-weight:400 700;font-display:swap}
@font-face{font-family:Ysabeau;src:url(<?php echo esc_url( $hu_base . '/fonts/Ysabeau-var-latin.woff2' ); ?>) format("woff2");font-weight:100 900;font-display:swap}
*{box-sizing:border-box;margin:0}
html{color-scheme:dark;background:#14110f}
body{min-height:100vh;min-height:100svh;display:grid;align-content:center;padding:clamp(36px,6vw,72px) clamp(20px,5vw,72px);color:#faf8f5;font:480 20px/1.45 Ysabeau,sans-serif}
main{width:100%;max-width:1320px;margin:auto}
header{display:grid;grid-template-columns:1.35fr 1fr;gap:20px 48px;align-items:end;margin-bottom:clamp(28px,4vw,52px)}
h1{font:400 clamp(42px,6vw,88px)/1.02 Caslon,serif;letter-spacing:-.018em;text-wrap:balance}
header p{max-width:30em;text-wrap:pretty}
ul{list-style:none;padding:0;display:grid;grid-template-columns:1fr 1fr;gap:clamp(24px,3vw,44px)}
a{display:block;color:inherit;text-decoration:none}
.bild{display:block;overflow:hidden;border-radius:3px;box-shadow:0 0 0 1px rgba(250,248,245,.22)}
img{display:block;width:100%;height:auto;transition:transform .5s cubic-bezier(.22,1,.36,1)}
b{display:block;margin-top:20px;font:400 clamp(28px,2.6vw,38px)/1.1 Caslon,serif}
a span:last-child{display:block;margin-top:6px;color:#cfc8c0}
@media(hover:hover){a:hover img{transform:scale(1.015)}a:hover b{text-decoration:underline;text-decoration-thickness:1px;text-underline-offset:7px}}
a:focus-visible{outline:3px solid #faf8f5;outline-offset:8px}
@media(max-width:760px){header,ul{grid-template-columns:minmax(0,1fr)}ul{gap:36px}}
@media(prefers-reduced-motion:reduce){img{transition:none}}@media(prefers-reduced-motion:no-preference){@view-transition{navigation:auto}}
</style>
</head>
<body>
<main>
	<header>
		<h1>Eine Seite, zweimal gedeckt.</h1>
		<p>Einmal mittags am Fenster, einmal abends bei Kerzen. Texte, Fotos und Fragen sind gleich. Oben auf jeder Seite könnt ihr wechseln.</p>
	</header>
	<ul>
		<?php foreach ( $hu_fassungen as $hu_nr => $hu_text ) : ?>
			<li><a href="<?php echo esc_url( hu_event_tafel_url( $hu_args + [ 'fassung' => (string) $hu_nr ] ) ); ?>">
				<span class="bild"><img src="<?php echo esc_url( $hu_base . '/assets/img/la-cocina-tafel/fassung-' . $hu_nr . '.webp' ); ?>" alt="" width="1400" height="875"></span>
				<b><?php echo esc_html( $hu_nr . ' ' . $hu_text[0] ); ?></b>
				<span><?php echo esc_html( $hu_text[1] ); ?></span>
			</a></li>
		<?php endforeach; ?>
	</ul>
</main>
</body>
</html>
