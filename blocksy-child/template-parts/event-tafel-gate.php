<?php
/**
 * Passwortfenster vor dem Entwurf „Die Tafel“. Eigenständiges Dokument ohne Theme-Rahmen.
 * Erwartet $submitted und $hu_target aus template-event-berlin.php.
 *
 * @package Blocksy_Child
 */

defined( 'ABSPATH' ) || exit;

$submitted = $submitted ?? false;
$hu_target = $hu_target ?? home_url( '/la-cocina/tafel/' );
$hu_base   = get_stylesheet_directory_uri();

/* Bis zum 6. Januar liegt hier ein Geschenk. Danach gilt wieder das Fenster darunter. */
if ( wp_date( 'Y-m-d' ) <= '2027-01-06' ) {
	require __DIR__ . '/event-tafel-gate-fest.php';
	return;
}
?>
<!doctype html>
<html lang="de">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<meta name="theme-color" content="#14110f">
<title>La Cocina Berlin</title>
<style>
@font-face{font-family:Caslon;src:url(<?php echo esc_url( $hu_base . '/fonts/LibreCaslonCondensed-var-latin.woff2' ); ?>) format("woff2");font-weight:400 700;font-display:swap}
@font-face{font-family:Ysabeau;src:url(<?php echo esc_url( $hu_base . '/fonts/Ysabeau-var-latin.woff2' ); ?>) format("woff2");font-weight:100 900;font-display:swap}
*{box-sizing:border-box;margin:0}
html{color-scheme:light;background:#14110f}
body{min-height:100vh;min-height:100svh;display:grid;place-items:center;padding:84px 20px;overflow-x:hidden;color:#14110f;font:480 20px/1.5 Ysabeau,sans-serif}
.tisch{position:relative;width:min(100%,460px)}
.stuhl{position:absolute;left:50%;width:84px;height:64px;margin-left:-42px;top:-56px;fill:none;stroke:#a69e95;stroke-width:1.1}
.stuhl.u{top:auto;bottom:-56px;transform:rotate(180deg)}
main{position:relative;background:#fff;padding:58px 48px 50px;outline:1px solid #14110f;outline-offset:-12px}
h1{font:400 clamp(42px,11vw,58px)/1.05 Caslon,serif;letter-spacing:-.018em;text-wrap:balance}
main p{margin-top:16px;text-wrap:balance}
form{margin-top:26px}
label{display:block;margin-bottom:10px;font-size:16px;font-weight:600}
input{width:100%;min-height:56px;border:0;border-bottom:2px solid #14110f;border-radius:0;background:#fff;color:#14110f;font:400 26px/1.2 Caslon,serif;padding:8px 10px}
button{width:100%;min-height:56px;margin-top:22px;border:0;border-radius:0;background:#a3161a;color:#fff;font:700 20px/1.2 Ysabeau,sans-serif;cursor:pointer;transition:background-color .15s ease}
button:hover{background:#7d0f13}
input:focus-visible,button:focus-visible{outline:3px solid #a3161a;outline-offset:3px}
input[aria-invalid=true]{border-bottom-style:dashed}
main .fehler{margin-top:10px;font-size:16px;font-weight:600;color:#a3161a}
@media(max-width:480px){main{padding:48px 34px 42px}}
@media(prefers-reduced-motion:reduce){*{transition:none!important}}
</style>
</head>
<body>
<div class="tisch">
<svg class="stuhl" viewBox="0 0 84 64" aria-hidden="true"><g transform="translate(126 10) rotate(90)"><path d="M84 50H33c-8 0-13 5-13 13v42c0 8 5 13 13 13h51"/><path d="M33 43c-15 0-21 8-22 20-1 14-1 28 0 42 1 12 7 20 22 20"/><path d="M30 48c-10 0-14 6-15 16-1 13-1 27 0 40 1 10 5 16 15 16"/></g></svg>
<svg class="stuhl u" viewBox="0 0 84 64" aria-hidden="true"><g transform="translate(126 10) rotate(90)"><path d="M84 50H33c-8 0-13 5-13 13v42c0 8 5 13 13 13h51"/><path d="M33 43c-15 0-21 8-22 20-1 14-1 28 0 42 1 12 7 20 22 20"/><path d="M30 48c-10 0-14 6-15 16-1 13-1 27 0 40 1 10 5 16 15 16"/></g></svg>
<main>
	<h1>Hier ist für euch gedeckt.</h1>
	<p>Mit dem Passwort geht es an die Berliner Tafel.</p>
	<form method="post" action="<?php echo esc_url( $hu_target ); ?>">
		<label for="event-password">Passwort</label>
		<input id="event-password" name="event_password" type="password" autocomplete="current-password" maxlength="100" required<?php echo $submitted ? ' aria-invalid="true" aria-describedby="event-fehler" autofocus' : ''; ?>>
		<?php if ( $submitted ) : ?>
			<p class="fehler" id="event-fehler" role="alert">Das passt noch nicht. Bitte prüft das Passwort und versucht es noch einmal.</p>
		<?php endif; ?>
		<button type="submit">Platz nehmen</button>
	</form>
</main>
</div>
</body>
</html>
