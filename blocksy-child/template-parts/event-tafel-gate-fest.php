<?php
/**
 * Passwortfenster zu Weihnachten: ein Geschenk mit Samtschleife zwischen Tannenzweigen. Eigenständiges Dokument ohne Theme-Rahmen.
 * Wird bis zum 6. Januar von event-tafel-gate.php eingebunden. Erwartet $submitted und $hu_target.
 *
 * Bilder aus Blender (hasim-betrieb, tisch-3d/feier.py).
 *
 * @package Blocksy_Child
 */

defined( 'ABSPATH' ) || exit;

$submitted   = $submitted ?? false;
$hu_target   = $hu_target ?? home_url( '/la-cocina/tafel/' );
$hu_base     = get_stylesheet_directory_uri();
$hu_fest_img = $hu_base . '/assets/img/la-cocina-tafel/fest/';

/* Lämpchen im Tannenzweig, Lage in Prozent des Bildes */
$hu_lichter = [ [ 3.8, 10.5 ], [ 14.8, 15.5 ], [ 23.8, 24.5 ], [ 20, 7.5 ], [ 33, 20 ], [ 31.5, 7 ], [ 44, 16 ], [ 53, 7.5 ], [ 62, 11 ], [ 7, 29.5 ], [ 17, 38 ], [ 2.5, 39 ], [ 10, 49 ], [ 5, 62 ], [ 71.5, 7.5 ] ];
?>
<!doctype html>
<html lang="de">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<meta name="theme-color" content="#14110f">
<title>La Cocina Berlin</title>
<link rel="preload" as="image" href="<?php echo esc_url( $hu_fest_img . 'tanne.webp' ); ?>">
<style>
@font-face{font-family:Caslon;src:url(<?php echo esc_url( $hu_base . '/fonts/LibreCaslonCondensed-var-latin.woff2' ); ?>) format("woff2");font-weight:400 700;font-display:swap}
@font-face{font-family:Ysabeau;src:url(<?php echo esc_url( $hu_base . '/fonts/Ysabeau-var-latin.woff2' ); ?>) format("woff2");font-weight:100 900;font-display:swap}
*{box-sizing:border-box;margin:0}
html{color-scheme:light;background:#14110f}
body{position:relative;min-height:100vh;min-height:100svh;display:grid;place-items:center;padding:150px 20px 90px;overflow:hidden auto;color:#14110f;font:480 20px/1.5 Ysabeau,sans-serif}
.raum{position:fixed;inset:0;overflow:hidden;pointer-events:none;background:radial-gradient(60vmax 46vmax at 50% 48%,#33231a,#1c1512 55%,#14110f)}
.zweig{position:absolute;width:min(58vw,820px,86vh);aspect-ratio:1;transition:transform 1.5s cubic-bezier(.5,0,.2,1),opacity 1.2s}
.zweig.lo{left:0;top:0}.zweig.ru{right:0;bottom:0}.zweig.ru .dreh{transform:rotate(180deg)}
.dreh{position:absolute;inset:0}
.zweig img{display:block;width:100%;height:100%}
.zweig i{position:absolute;width:15%;height:15%;margin:-7.5%;border-radius:50%;background:radial-gradient(closest-side,rgba(255,196,120,.62),rgba(255,160,74,.2) 34%,transparent);mix-blend-mode:screen;animation:glimmen 4.6s ease-in-out infinite alternate}
@keyframes glimmen{0%{opacity:.5}40%{opacity:.95}70%{opacity:.7}100%{opacity:1}}
canvas{position:absolute;inset:0;width:100%;height:100%}
.paket{position:relative;width:min(100%,460px);perspective:1400px}
.band{position:absolute;left:50%;bottom:calc(100% - 6px);width:54px;height:100vh;margin-left:-27px;background:linear-gradient(90deg,#6d0a0e,#9a1218 14%,#a3161a 50%,#8d1015 86%,#5f080c);box-shadow:0 0 22px rgba(0,0,0,.45);transition:transform .9s cubic-bezier(.6,0,.3,1)}
.schleife{position:absolute;z-index:2;left:50%;top:0;width:min(312px,82%);height:auto;transform:translate(-50%,-31%);pointer-events:none;transition:transform .9s cubic-bezier(.6,0,.3,1),opacity .5s .35s}
main{position:relative;background:#fff;padding:142px 48px 50px;outline:1px solid #14110f;outline-offset:-12px;box-shadow:0 34px 80px -20px rgba(0,0,0,.75);transform-origin:50% 0;transition:transform .95s cubic-bezier(.5,0,.2,1) .28s,opacity .7s .5s}
h1{font:400 clamp(42px,11vw,58px)/1.05 Caslon,serif;letter-spacing:-.018em;text-align:center}
main p{margin-top:14px;text-wrap:balance;text-align:center}
form{margin-top:26px}
label{display:block;margin-bottom:8px;font-size:16px;font-weight:600}
input{width:100%;min-height:56px;border:0;border-bottom:2px solid #14110f;border-radius:0;background:#fff;color:#14110f;font:400 26px/1.2 Caslon,serif;padding:8px 10px}
button{width:100%;min-height:56px;margin-top:22px;border:0;border-radius:0;background:#a3161a;color:#fff;font:700 20px/1.2 Ysabeau,sans-serif;cursor:pointer;transition:background-color .15s ease}
button:hover{background:#7d0f13}button[disabled]{background:#7d0f13;cursor:default}
input:focus-visible,button:focus-visible{outline:3px solid #a3161a;outline-offset:3px}
input[aria-invalid=true]{border-bottom-style:dashed}
main .fehler{margin-top:10px;font-size:16px;font-weight:600;color:#a3161a;text-align:left}
/* Auspacken: Schleife zieht sich auf, die Zweige geben den Blick frei, das Papier klappt weg */
.auf .band{transform:translateY(-110%)}.auf .schleife{transform:translate(-50%,-70vh) rotate(-7deg);opacity:0}.auf main{transform:rotateX(-78deg) translateY(20px);opacity:0}
.auf .zweig.lo{transform:translate(-38%,-38%);opacity:0}.auf .zweig.ru{transform:translate(38%,38%);opacity:0}
@media(max-width:700px){.zweig{width:min(92vw,58vh)}.zweig.lo{left:-7vw;top:-4vw}.zweig.ru{right:-10vw;bottom:-8vw}body{padding:138px 20px 70px}main{padding:116px 32px 40px}.schleife{width:252px}}
@media(max-height:760px) and (min-width:701px){body{padding:96px 20px 40px}main{padding:112px 48px 36px}.schleife{width:246px}}
@media(prefers-reduced-motion:reduce){*{transition:none!important;animation:none!important}}
</style>
</head>
<body>
<div class="raum" aria-hidden="true">
<?php foreach ( [ 'lo', 'ru' ] as $hu_i => $hu_ecke ) : ?>
<div class="zweig <?php echo esc_attr( $hu_ecke ); ?>"><div class="dreh"><img src="<?php echo esc_url( $hu_fest_img . 'tanne.webp' ); ?>" alt="" width="1500" height="1500">
	<?php foreach ( $hu_lichter as $hu_n => $hu_l ) : ?>
<i style="left:<?php echo (float) $hu_l[0]; ?>%;top:<?php echo (float) $hu_l[1]; ?>%;animation-delay:-<?php echo (int) ( ( $hu_n * 2 + $hu_i * 3 ) % 9 ); ?>s;animation-duration:<?php echo (float) ( 3.6 + $hu_n % 4 ); ?>s"></i>
	<?php endforeach; ?>
</div></div>
<?php endforeach; ?>
<canvas></canvas>
</div>
<div class="paket">
<div class="band" aria-hidden="true"></div>
<img class="schleife" src="<?php echo esc_url( $hu_fest_img . 'schleife.webp' ); ?>" alt="" width="960" height="730">
<main>
	<h1>Frohe Weihnachten.</h1>
	<p>Hier liegt eine Überraschung für euch. Das Passwort macht sie auf.</p>
	<form method="post" action="<?php echo esc_url( $hu_target ); ?>">
		<label for="event-password">Passwort</label>
		<input id="event-password" name="event_password" type="password" autocomplete="current-password" maxlength="100" required<?php echo $submitted ? ' aria-invalid="true" aria-describedby="event-fehler" autofocus' : ''; ?>>
		<?php if ( $submitted ) : ?>
			<p class="fehler" id="event-fehler" role="alert">Das passt noch nicht. Bitte prüft das Passwort und versucht es noch einmal.</p>
		<?php endif; ?>
		<button type="submit">Auspacken</button>
	</form>
</main>
</div>
<script>
(()=>{
const RUHIG=matchMedia('(prefers-reduced-motion:reduce)').matches,F=document.querySelector('form'),I=document.querySelector('#event-password'),K=F.querySelector('button');
/* Passwort im Hintergrund prüfen, damit das Papier aufgehen kann. Ohne Skript oder bei einer Störung schickt das Formular ganz normal ab. */
F.addEventListener('submit',async e=>{e.preventDefault();if(K.disabled)return;K.disabled=true;
 try{const a=await fetch(F.action,{method:'POST',body:new URLSearchParams(new FormData(F)),credentials:'same-origin'});if(!a.ok)throw 0;
  if((await a.text()).includes('id="event-password"')){K.disabled=false;let E=document.querySelector('#event-fehler');if(E)E.remove();E=document.createElement('p');E.className='fehler';E.id='event-fehler';E.setAttribute('role','alert');E.textContent='Das passt noch nicht. Bitte prüft das Passwort und versucht es noch einmal.';I.after(E);I.setAttribute('aria-invalid','true');I.setAttribute('aria-describedby','event-fehler');I.select();return}
  document.querySelector('#event-fehler')?.remove();I.removeAttribute('aria-invalid');document.body.classList.add('auf');setTimeout(()=>location.assign(F.action),RUHIG?0:1050)}catch{F.submit()}});
addEventListener('pageshow',e=>{if(e.persisted){document.body.classList.remove('auf');K.disabled=false}});
if(RUHIG)return;
/* Leiser Schnee hinter dem Geschenk */
const c=document.querySelector('canvas'),x=c.getContext('2d');let W,H,S=[];
const mass=()=>{const d=Math.min(2,devicePixelRatio);W=innerWidth;H=innerHeight;c.width=W*d;c.height=H*d;x.setTransform(d,0,0,d,0,0);const n=Math.round(Math.min(90,W*H/14000));S=Array.from({length:n},()=>({x:Math.random()*W,y:Math.random()*H,t:Math.random()**2,p:Math.random()*6.3}))};
mass();addEventListener('resize',mass);let alt=0;
(function f(t){const dt=Math.min(50,t-alt);alt=t;x.clearRect(0,0,W,H);x.fillStyle='#fff';for(const s of S){s.y+=dt*(.012+.034*s.t);s.x+=Math.sin(t/1900+s.p)*dt*.008;if(s.y>H+6){s.y=-6;s.x=Math.random()*W}x.globalAlpha=.16+.5*s.t;x.beginPath();x.arc(s.x,s.y,.9+2.1*s.t,0,7);x.fill()}requestAnimationFrame(f)})(0);
})();
</script>
</body>
</html>
