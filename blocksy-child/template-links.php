<?php
/**
 * Verteilerseite /links/: Grad sitzt am Tisch, auf dem Tisch liegen die Wege.
 * Eigenständiges Dokument, Route und Ziele in inc/links-page.php.
 *
 * @package Blocksy_Child
 */

defined( 'ABSPATH' ) || exit;

$hu_ziel  = hu_links_page_targets();
$hu_film  = hu_links_page_film( time() );
$hu_base  = get_stylesheet_directory_uri();
$hu_bild  = $hu_base . '/assets/img/links/';
$hu_titel = 'Haşim Üner: Dokus und Websites';
?>
<!doctype html>
<html lang="de">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, follow">
<meta name="theme-color" content="#a7a39d">
<?php hu_output_brand_favicon_meta(); ?>
<title><?php echo esc_html( $hu_titel ); ?></title>
<meta name="description" content="Alle Wege zu Haşim Üner: die Dokus von Freiheitsgrad auf YouTube und TikTok und die Arbeit als Webentwickler.">
<link rel="preload" href="<?php echo esc_url( $hu_base . '/fonts/Satoshi-Variable.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?php echo esc_url( $hu_bild . 'grad-ring-butter.webp' ); ?>" as="image" fetchpriority="high">
<style>
@font-face{font-family:Satoshi;src:url(<?php echo esc_url( $hu_base . '/fonts/Satoshi-Variable.woff2' ); ?>) format("woff2");font-weight:300 900;font-display:swap}
:root{--stein:#a7a39d;--papier:#faf8ef;--tinte:#141414;--ring:#f3df8b;--tisch:#262422;--nacht:#0c0b0a;--rand:max(20px,5vw);--aus:cubic-bezier(.22,1,.36,1)}
*{box-sizing:border-box;margin:0;min-width:0}
html{color-scheme:light;scroll-behavior:smooth;-webkit-text-size-adjust:100%}
body{background:var(--nacht);color:var(--tinte);font:500 1.0625rem/1.4 Satoshi,system-ui,sans-serif;overflow-x:clip}
a{color:inherit;-webkit-tap-highlight-color:transparent}
h1,h2,b{font-weight:900;letter-spacing:-.03em;line-height:1.04}
:focus-visible{outline:3px solid var(--ring);outline-offset:4px}
.buehne :focus-visible{outline-color:var(--tinte)}

/* Grad */
.buehne{position:relative;background:var(--stein);overflow:clip;display:grid;justify-items:center}
.grad{position:relative;width:min(100%,56svh,620px);min-width:300px;aspect-ratio:1;margin-top:26px;margin-bottom:-6px}
.grad img{position:absolute;display:block}
.grad .k{inset:0;width:100%;height:100%;-webkit-mask:linear-gradient(90deg,#0000,#000 12% 88%,#0000);mask:linear-gradient(90deg,#0000,#000 12% 88%,#0000)}
.kopf{position:absolute;inset:0;transform-origin:50.6% 83%;animation:neigen 7s ease-in-out infinite}
.kopf .r{inset:0;width:100%;height:100%}
.auge{position:absolute;left:42.25%;top:36.5%;width:21.5%;aspect-ratio:1;transition:transform .45s var(--aus);will-change:transform}
.auge img{width:100%;height:100%}
@keyframes neigen{0%,100%{transform:rotate(-2.4deg)}50%{transform:rotate(2.4deg)}}
.schild{background:var(--papier);box-shadow:3px 5px 10px #0005;display:block;width:max-content;max-width:100%}
h1{position:absolute;left:var(--rand);top:18px;z-index:2;font-size:clamp(1.35rem,5.6vw,2rem);padding:.34em .6em .42em;rotate:-2deg}
.wahl{position:absolute;z-index:2;bottom:20px;left:0;right:0;display:flex;justify-content:center;gap:12px;padding-inline:var(--rand);list-style:none}
.wahl a{font-weight:900;letter-spacing:-.03em;font-size:clamp(1.7rem,7.6vw,2.6rem);line-height:1;padding:.4em .55em .48em;text-decoration:none;transition:rotate .3s var(--aus),translate .3s var(--aus)}
.wahl{align-items:end}.wahl li:first-child a{rotate:-3deg;font-size:min(11vw,3.7rem)}.wahl li:last-child a{rotate:2.4deg;font-size:min(5.4vw,1.8rem);padding-block:.6em .68em;background:var(--nacht);color:var(--papier)}
.wahl a:active{translate:0 3px;rotate:0deg}

/* Tisch mit Papieren */
.tisch{overflow:clip;background:linear-gradient(#36332f,var(--tisch) 90px);color:var(--papier);padding:34px var(--rand) 48px}
h2{font-size:clamp(2.1rem,9vw,3.4rem);text-wrap:balance}
h2+p{margin-top:10px;max-width:32em;color:#ddd6cb}
.papier{position:relative;display:block;background:var(--papier);color:var(--tinte);text-decoration:none;box-shadow:0 10px 22px #0007;transition:rotate .35s var(--aus),translate .35s var(--aus)}
.papier:active{rotate:0deg;translate:0 2px}
.film{margin-top:24px;rotate:-1.2deg}
.film img{display:block;width:100%;height:auto;aspect-ratio:16/9;object-fit:cover}
.film span,.klein span{display:block}
.unter{display:flex!important;gap:14px;align-items:center;padding:16px 18px 20px}
.unter svg{flex:none}
.unter b{display:block;font-size:1.3rem;line-height:1.12}
.unter i,.klein i{display:block;font-style:normal;margin-top:5px;color:#4b463f}
.paar{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,8.5rem),1fr));gap:16px;margin-top:22px}
.klein{padding:18px 16px 20px}
.klein:first-child{rotate:1.3deg}.klein:last-child{rotate:-1.6deg}
.klein b{font-size:clamp(1.35rem,6.2vw,1.8rem);display:block}
/* Der Stempel fällt beim Antippen */
.papier::after{content:"GESEHEN";position:absolute;right:12px;bottom:12px;padding:.14em .4em .18em;border:4px solid var(--tinte);color:var(--tinte);font-weight:900;font-size:1.7rem;line-height:1;letter-spacing:.01em;rotate:-9deg;background:var(--ring);opacity:0;scale:2.2;pointer-events:none}
.papier.zu::after{opacity:1;scale:1;transition:scale .16s ease-in,opacity .08s}

/* Beruf */
.beruf{background:var(--nacht);color:var(--papier);padding:52px var(--rand) 48px}
.strecke{font-size:min(1.0625rem,5vw);position:relative;display:flex;justify-content:space-between;margin:34px 0 30px;padding:30px 0 0;color:#ddd6cb;list-style:none}
.strecke::before{content:"";position:absolute;left:0;right:0;top:9px;height:3px;background:#5a5133}
.strecke::after{content:"";position:absolute;left:0;top:0;width:21px;height:21px;border-radius:50%;background:#f3df8b;animation:fahrt 4.5s var(--aus) infinite}
@keyframes fahrt{0%,8%{left:0}40%,52%{left:calc(50% - 10px)}86%,100%{left:calc(100% - 21px)}}
.strecke li:nth-child(2){position:absolute;left:50%;translate:-50%}
.knopf{display:flex;justify-content:space-between;align-items:center;gap:12px;min-height:64px;padding:12px 20px;font-weight:900;font-size:1.25rem;letter-spacing:-.02em;text-decoration:none;border:2px solid #6b625a}
.knopf+.knopf{margin-top:12px}
.knopf.an{background:#f3df8b;border-color:#f3df8b;color:var(--nacht)}
.knopf::after{content:"→";transition:translate .25s var(--aus)}
footer{background:var(--nacht);color:#cdc5ba;padding:0 var(--rand) 30px;display:flex;flex-wrap:wrap;gap:0 24px}
footer a{display:inline-flex;align-items:center;min-height:48px;text-underline-offset:.25em}
@media(hover:hover){.papier:hover{rotate:0deg;translate:0 -5px}.wahl a:hover{rotate:0deg}.knopf:hover::after{translate:6px}}
@media(max-width:350px){.wahl{gap:8px}}
@media(min-width:900px){
	:root{--rand:clamp(36px,4vw,72px)}
	body{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr)}
	.buehne{position:sticky;top:0;height:100vh;align-items:end;grid-row:1/4}
	.grad{width:min(100%,86vh);max-width:none;margin:0 0 -2px}
	h1{top:32px}.wahl{bottom:44px}
	.wahl li:first-child a{font-size:min(5.5vw,3.7rem)}.wahl li:last-child a{font-size:min(2.7vw,1.8rem)}
	.tisch{padding-block:56px 60px}
	main{display:contents}.rechts{grid-column:2}
}
@media(max-height:480px){.wahl{bottom:10px}.wahl li:first-child a{font-size:1.5rem}.wahl li:last-child a{font-size:1.1rem}}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important}html{scroll-behavior:auto}.strecke::after{left:calc(100% - 21px)}}
</style>
</head>
<body>
<main>
<div class="buehne">
	<h1 class="schild">Haşim Üner</h1>
	<div class="grad" id="grad">
		<img class="k" src="<?php echo esc_url( $hu_bild . 'grad-koerper.webp' ); ?>" alt="" width="800" height="800">
		<div class="kopf">
			<img class="r" src="<?php echo esc_url( $hu_bild . 'grad-ring-butter.webp' ); ?>" alt="Grad, eine Knetfigur mit buttergelbem Ring als Kopf und einem Auge in der Mitte" width="800" height="800" fetchpriority="high">
			<div class="auge" id="auge"><img src="<?php echo esc_url( $hu_bild . 'grad-auge-butter.webp' ); ?>" alt="" width="172" height="172"></div>
		</div>
	</div>
	<ul class="wahl">
		<li><a class="schild" href="#dokus">Dokus</a></li>
		<li><a class="schild" href="#websites">Websites</a></li>
	</ul>
</div>
<div class="rechts">
	<section class="tisch" id="dokus">
		<h2>Wie frei sind wir wirklich?</h2>
		<p>Darum geht es in meinen Dokus. Der Kanal heißt Freiheitsgrad.</p>
		<a class="papier film" href="<?php echo esc_url( $hu_film['url'] ); ?>">
			<img src="<?php echo esc_url( $hu_bild . 'film-butter.webp' ); ?>" alt="Grad hält einen Stempel über einen Eimer. Schrift: Bis mittags ersetzt." width="960" height="540">
			<span class="unter"><svg width="48" height="48" viewBox="0 0 44 44" aria-hidden="true"><circle cx="22" cy="22" r="22" fill="#f3df8b"/><path d="M17 13.5v17l14-8.5z" fill="#171412"/></svg><span><b><?php echo esc_html( $hu_film['titel'] ); ?></b><i><?php echo esc_html( $hu_film['hinweis'] ); ?></i></span></span>
		</a>
		<div class="paar">
			<a class="papier klein" href="<?php echo esc_url( $hu_ziel['youtube'] ); ?>"><b>YouTube</b><i>Alle Dokus</i></a>
			<a class="papier klein" href="<?php echo esc_url( $hu_ziel['tiktok'] ); ?>"><b>TikTok</b><i>Kurze Clips</i></a>
		</div>
	</section>
	<section class="beruf" id="websites">
		<h2>Websites, die Anfragen bringen.</h2>
		<p>Mein Beruf. Ich baue Websites für Unternehmen und messe, welche Werbung wirkt.</p>
		<ul class="strecke"><li>Klick</li><li>Anfrage</li><li>Auftrag</li></ul>
		<a class="knopf an" href="<?php echo esc_url( $hu_ziel['website'] ); ?>">Meine Website ansehen</a>
		<a class="knopf" href="<?php echo esc_url( $hu_ziel['projekt'] ); ?>">Projekt anfragen</a>
	</section>
	<footer>
		<a href="<?php echo esc_url( $hu_ziel['mail'] ); ?>">Zu den Dokus schreiben</a>
		<a href="<?php echo esc_url( $hu_ziel['impressum'] ); ?>">Impressum</a>
		<a href="<?php echo esc_url( $hu_ziel['datenschutz'] ); ?>">Datenschutz</a>
	</footer>
</div>
</main>
<script>
{
	const auge = document.getElementById('auge'), grad = document.getElementById('grad');
	const ruhig = matchMedia('(prefers-reduced-motion: reduce)').matches;
	let frei = 0;
	// Das Auge bleibt im Ring: höchstens 9 Prozent der Figurbreite in jede Richtung.
	const schau = (x, y) => {
		const g = grad.getBoundingClientRect(), weite = g.width * .09;
		const dx = x - g.left - g.width * .53, dy = y - g.top - g.height * .472, l = Math.hypot(dx, dy) || 1;
		const f = Math.min(1, l / (g.width * .6)) * weite / l;
		auge.style.transform = `translate(${dx * f}px,${dy * f}px)`;
	};
	if (!ruhig) {
		for (const art of ['pointermove', 'pointerdown']) addEventListener(art, e => { frei = Date.now() + 2500; schau(e.clientX, e.clientY); }, { passive: true });
		// Ohne Finger oder Maus schaut Grad abwechselnd auf die beiden Schilder.
		const schilder = [...document.querySelectorAll('.wahl a')];
		let i = 0;
		setInterval(() => {
			if (Date.now() < frei || document.hidden) return;
			if (i % 3 === 2) auge.style.transform = '';
			else { const r = schilder[i % 3].getBoundingClientRect(); schau(r.left + r.width / 2, r.top); }
			i++;
		}, 1500);
		for (const p of document.querySelectorAll('.papier')) p.addEventListener('click', () => { p.classList.add('zu'); setTimeout(() => p.classList.remove('zu'), 1600); });
	}
}
</script>
</body>
</html>
