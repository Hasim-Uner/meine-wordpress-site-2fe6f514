<?php
/**
 * Passwortfenster vor dem Berliner Entwurf. Eigenständiges Dokument ohne Theme-Rahmen.
 * Erwartet $submitted und $hu_target aus template-event-berlin.php.
 *
 * @package Blocksy_Child
 */

defined( 'ABSPATH' ) || exit;

$submitted = $submitted ?? false;
$hu_target = $hu_target ?? home_url( '/la-cocina/berlin/' );
$hu_base   = get_stylesheet_directory_uri();
$hu_img    = $hu_base . '/assets/img/la-cocina-berlin/';
?>
<!doctype html>
<html lang="de">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<meta name="theme-color" content="#0e0d0c">
<title>La Cocina Berlin</title>
<style>
@font-face{font-family:'Montserrat';font-style:normal;font-weight:100 900;font-display:swap;src:url(<?php echo esc_url( $hu_base . '/fonts/Montserrat-var-latin.woff2' ); ?>) format('woff2')}
@font-face{font-family:'Cormorant Garamond';font-style:italic;font-weight:400 600;font-display:swap;src:url(<?php echo esc_url( $hu_base . '/fonts/CormorantGaramond-Italic-latin.woff2' ); ?>) format('woff2')}
*{box-sizing:border-box;margin:0}
html{color-scheme:light;background:#0e0d0c}
body{min-height:100vh;min-height:100svh;display:grid;place-items:center;padding:1.25rem;overflow-x:hidden;color:#15130f;font-family:Montserrat,system-ui,sans-serif;line-height:1.55}
.raum{position:fixed;inset:0;overflow:hidden}
.raum img{width:100%;height:100%;object-fit:cover;object-position:70% 30%;filter:blur(10px) brightness(.5);transform:scale(1.06)}
.karte{position:relative;width:min(100%,27rem);background:#fbf8f2;padding:clamp(2.2rem,8vw,3rem) clamp(1.5rem,7vw,2.6rem) clamp(1.9rem,7vw,2.4rem);text-align:center;box-shadow:0 2px 4px rgba(0,0,0,.3),0 28px 70px rgba(0,0,0,.5)}
.karte::before{content:"";position:absolute;inset:.6rem;border:1px solid #d9cfbe;pointer-events:none}
.karte>*{position:relative}
.marke{font-size:.7rem;font-weight:600;letter-spacing:.26em;text-transform:uppercase;color:#6a635a}
h1{margin-top:1.6rem;font-size:clamp(1.75rem,7.4vw,2.2rem);font-weight:700;line-height:1.08;letter-spacing:-.025em;text-wrap:balance}
h1 em{display:block;font-family:"Cormorant Garamond",Georgia,serif;font-weight:500;font-size:1.18em;letter-spacing:-.01em}
.linie{width:2.4rem;height:2px;margin:1.35rem auto;background:#C91B17}
.text{font-size:.95rem;color:#4d473f;text-wrap:balance}
form{margin-top:1.5rem;display:grid;gap:.8rem}
label{font-size:.7rem;font-weight:600;letter-spacing:.16em;text-transform:uppercase;color:#4d473f}
input{width:100%;min-height:3.25rem;border:1px solid #857c70;border-radius:2px;background:#fff;color:#15130f;font:500 1.05rem Montserrat,system-ui,sans-serif;text-align:center;padding:.6rem 1rem}
button{min-height:3.25rem;border:0;border-radius:2px;background:#15130f;color:#fbf8f2;font:600 .8rem Montserrat,system-ui,sans-serif;letter-spacing:.16em;text-transform:uppercase;cursor:pointer;transition:background-color .15s ease}
button span{display:inline-block;margin-left:.5rem;transition:transform .15s ease}
button:hover{background:#C91B17}
button:hover span{transform:translateX(3px)}
input:focus-visible,button:focus-visible{outline:2px solid #C91B17;outline-offset:3px}
input[aria-invalid=true]{border-color:#C91B17}
.fehler{font-size:.88rem;color:#a01411}
.fuss{margin-top:1.4rem;font-size:.78rem;color:#6a635a}
@media(prefers-reduced-motion:no-preference){.karte{animation:auf .5s cubic-bezier(.22,1,.36,1) both}@keyframes auf{from{opacity:0;transform:translateY(14px)}}}
@media(prefers-reduced-motion:reduce){*{transition:none!important}}
</style>
</head>
<body>
<div class="raum" aria-hidden="true"><picture><source media="(max-width:47.99rem)" srcset="<?php echo esc_url( $hu_img . 'hero-mobil.webp' ); ?>"><img src="<?php echo esc_url( $hu_img . 'hero.webp' ); ?>" alt=""></picture></div>
<main class="karte">
	<p class="marke">La Cocina · Berlin</p>
	<h1>Noch ist die <em>Tür zu.</em></h1>
	<div class="linie" aria-hidden="true"></div>
	<p class="text">Drinnen wartet der erste Entwurf der neuen Eventseite.</p>
	<form method="post" action="<?php echo esc_url( $hu_target ); ?>">
		<label for="event-password">Passwort</label>
		<input id="event-password" name="event_password" type="text" autocomplete="off" autocapitalize="none" autocorrect="off" spellcheck="false" maxlength="100" required<?php echo $submitted ? ' aria-invalid="true" aria-describedby="event-fehler" autofocus' : ''; ?>>
		<?php if ( $submitted ) : ?>
			<p class="fehler" id="event-fehler" role="alert">Das passt noch nicht. Bitte prüf das Passwort und versuch es noch einmal.</p>
		<?php endif; ?>
		<button type="submit">Tür öffnen <span aria-hidden="true">→</span></button>
	</form>
	<p class="fuss">Nicht öffentlich, nur für geladene Gäste.</p>
</main>
</body>
</html>
