<?php
/**
 * Entwurf der Berliner Event-Landingpage. Eigenständiges Dokument ohne Theme-Rahmen.
 * Wird nur von template-event-berlin.php nach der Passwortprüfung geladen.
 *
 * @package Blocksy_Child
 */

defined( 'ABSPATH' ) || exit;

$hu_base = get_stylesheet_directory_uri();
?>
<!doctype html>
<html lang="de">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Firmenevents in Berlin: Eröffnung 11.02.2027 | La Cocina Kochschule</title>
<meta name="description" content="La Cocina eröffnet am 11. Februar 2027 in Berlin-Friedrichshain. Firmenevents, bei denen alle mitkochen. Jetzt Termin im Eröffnungsjahr anfragen.">
<style>
@font-face{font-family:Montserrat;font-style:normal;font-weight:400 900;font-display:swap;src:url(<?php echo esc_url( $hu_base . '/fonts/Montserrat-var-latin.woff2' ); ?>) format('woff2')}
:root{
  color-scheme: light;
  --schwarz:#000; --tinte:#0c0c0c; --kohle:#161616; --linie:#2b2b2b;
  --weiss:#fff; --papier:#f4f2ee; --grau:#b9b6b0; --grau-d:#5a5650;
  --rot:#C91B17; --rot-d:#872722;
  --s1:.5rem; --s2:1rem; --s3:1.5rem; --s4:2.5rem; --s5:4rem; --s6:7rem;
  --aus:cubic-bezier(.22,1,.36,1);
}
*{box-sizing:border-box;margin:0}
html{scroll-behavior:smooth;-webkit-text-size-adjust:100%}
body{font-family:Montserrat,system-ui,sans-serif;font-size:1.0625rem;line-height:1.6;color:var(--schwarz);background:var(--schwarz)}
img{display:block;max-width:100%}
a{color:inherit}
[hidden]{display:none!important}
.wrap{width:min(100% - 2.5rem, 84rem);margin-inline:auto}
:focus-visible{outline:3px solid var(--rot);outline-offset:3px}
.dunkel :focus-visible{outline-color:var(--weiss)}

/* Schrift */
h1,h2,h3,.riesig{font-weight:900;text-transform:uppercase;line-height:.92;letter-spacing:-.045em;text-wrap:balance}
h1{font-size:clamp(3.6rem,13.5vw,11rem)}
h2{font-size:clamp(2.2rem,6vw,5rem)}
h3{font-size:clamp(1.25rem,2.2vw,1.75rem);letter-spacing:-.025em;line-height:1.05}
.punkt{color:var(--rot)}
.label{display:flex;align-items:center;gap:.9rem;font-size:.78rem;font-weight:500;letter-spacing:.22em;text-transform:uppercase}
.label::before{content:"";width:2.6rem;height:2px;background:var(--rot);flex:none}
p{text-wrap:pretty}
.lauf{max-width:38rem}

/* Knöpfe */
.knopf{display:inline-flex;align-items:center;gap:.7rem;min-height:3.25rem;padding:0 1.6rem;border:2px solid var(--rot);background:var(--rot);color:#fff;font:900 .82rem/1 Montserrat,sans-serif;letter-spacing:.14em;text-transform:uppercase;text-decoration:none;cursor:pointer;transition:background .18s ease,border-color .18s ease}
.knopf:hover{background:var(--rot-d);border-color:var(--rot-d)}
.knopf .pfeil{transition:transform .2s var(--aus)}
.knopf:hover .pfeil{transform:translateX(4px)}
.knopf.weiss{background:#fff;border-color:#fff;color:#000}
.knopf.weiss:hover{background:var(--papier);border-color:var(--papier)}
.knopf.linie{background:none;border-color:currentColor;color:inherit}
.knopf.linie:hover{background:#000;border-color:#000;color:#fff}

/* Lücken (offene Angaben) */
.luecke{background:repeating-linear-gradient(135deg,#fff3c4 0 8px,#ffe89a 8px 16px);color:#3d2e00;padding:.05em .4em;font-weight:700;font-size:.9em;letter-spacing:0;text-transform:none;border:1px dashed #8a6d00}
.ohne-luecken .luecke{background:none;border:0;color:inherit;padding:0;font-weight:inherit}

/* Kopf */
.kopf{position:absolute;inset:0 0 auto 0;z-index:5;color:#fff}
.kopf .wrap{display:flex;align-items:center;justify-content:space-between;gap:1rem;padding-block:1.4rem}
.marke{display:grid;line-height:.86;text-decoration:none;text-transform:uppercase}
.marke b{font-weight:900;font-size:1.35rem;letter-spacing:-.02em}
.marke span{font-weight:400;font-size:1.12rem;letter-spacing:.02em}
.kopf nav{display:flex;align-items:center;gap:1.5rem;font-size:.78rem;letter-spacing:.16em;text-transform:uppercase}
.kopf nav span{display:none}
@media(min-width:48rem){.kopf nav span{display:inline}}

/* Hero */
.hero{position:relative;min-height:100svh;display:grid;align-items:end;color:#fff;background:#000;overflow:hidden;isolation:isolate}
.hero-bild{position:absolute;inset:0 0 0 auto;width:100%;z-index:-2}
.hero-bild img{width:100%;height:100%;object-fit:cover;object-position:60% 30%}
.hero::before{content:"";position:absolute;inset:0;z-index:-1;background:linear-gradient(180deg,rgba(0,0,0,.55) 0%,rgba(0,0,0,.35) 30%,rgba(0,0,0,.92) 72%,#000 100%)}
.hero-inhalt{padding-block:7.5rem var(--s5)}
.hero h1{margin:var(--s3) 0 var(--s3)}
.hero .sub{font-size:clamp(1.1rem,1.9vw,1.45rem);line-height:1.45;max-width:33rem}
.einstieg{margin-top:var(--s4);border-top:1px solid rgba(255,255,255,.28);padding-top:var(--s3);max-width:46rem}
.einstieg h2{font-size:1rem;letter-spacing:.14em;line-height:1.3;margin-bottom:var(--s2)}
.einstieg small{display:block;margin-top:var(--s2);font-size:.82rem;color:var(--grau)}
@media(min-width:62rem){
  .hero-bild{width:62%}
  .hero::before{background:linear-gradient(90deg,#000 0%,#000 36%,rgba(0,0,0,.78) 50%,rgba(0,0,0,.08) 78%,rgba(0,0,0,.25) 100%),linear-gradient(180deg,rgba(0,0,0,.5) 0,transparent 22%)}
}

/* Chips */
.chips{display:flex;flex-wrap:wrap;gap:.6rem}
.chip{position:relative;cursor:pointer}
.chip input{position:absolute;opacity:0;inset:0;cursor:pointer}
.chip span{display:flex;align-items:center;min-height:3rem;padding:0 1.15rem;border:2px solid currentColor;font-weight:700;font-size:.95rem;transition:background .15s ease,color .15s ease,border-color .15s ease}
.chip:hover span{border-color:var(--rot)}
.chip input:checked+span{background:var(--rot);border-color:var(--rot);color:#fff}
.chip input:focus-visible+span{outline:3px solid var(--rot);outline-offset:3px}
.dunkel .chip span{border-color:rgba(255,255,255,.55);color:#fff}
.dunkel .chip:hover span{background:#fff;border-color:#fff;color:#000}
.dunkel .chip input:focus-visible+span{outline-color:#fff}

/* Eröffnungsband */
.band{background:var(--rot);color:#fff}
.band .wrap{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.6rem 2rem;padding-block:1rem;font-weight:900;text-transform:uppercase;letter-spacing:.1em;font-size:.86rem}
.band .tage{font-size:1.5rem;letter-spacing:-.02em;margin-right:.3rem}
.band a{font-weight:700;text-underline-offset:4px}

/* Abschnitte */
.abschnitt{padding-block:clamp(4rem,9vw,7.5rem)}
.hell{background:#fff;color:#000}
.papier{background:var(--papier);color:#000}
.dunkel{background:#000;color:#fff}
.kopfzeile{display:grid;gap:var(--s3);margin-bottom:var(--s5)}
.kopfzeile h2{margin-top:var(--s2)}
.kopfzeile p.lauf{align-self:end}
@media(min-width:62rem){.kopfzeile{grid-template-columns:1.15fr .85fr;gap:var(--s5)}}

/* Eröffnung */
.monate{display:grid;grid-template-columns:repeat(2,1fr);gap:0;border:2px solid #000;margin-top:var(--s4)}
.monat{appearance:none;background:#fff;border:0;border-right:2px solid #000;border-bottom:2px solid #000;padding:1.1rem 1rem 1rem;text-align:left;font:inherit;cursor:pointer;display:grid;gap:.25rem;transition:background .15s ease,color .15s ease;min-height:6.5rem}
.monat:hover{background:#000;color:#fff}
.monat b{font-weight:900;font-size:1.5rem;letter-spacing:-.03em;text-transform:uppercase;line-height:1}
.monat small{font-size:.78rem;letter-spacing:.08em;text-transform:uppercase}
.monat .status{font-size:.75rem;margin-top:.3rem}
.monat.erster{background:var(--rot);color:#fff}
.monat.erster:hover{background:var(--rot-d)}
.monate .monat:nth-child(2n){border-right:0}
.monate .monat:nth-last-child(-n+2){border-bottom:0}
@media(min-width:48rem){.monate{grid-template-columns:repeat(3,1fr)}.monate .monat:nth-child(2n){border-right:2px solid #000}.monate .monat:nth-child(3n){border-right:0}.monate .monat:nth-last-child(-n+3){border-bottom:0}}
@media(min-width:75rem){.monate{grid-template-columns:repeat(6,1fr)}.monate .monat{border-bottom:0;border-right:2px solid #000!important}.monate .monat:last-child{border-right:0!important}}
.drei{display:grid;gap:var(--s3);margin-top:var(--s4)}
@media(min-width:48rem){.drei{grid-template-columns:repeat(3,1fr);gap:var(--s4)}}
.drei h3{margin-bottom:.6rem}
.drei p{font-size:.98rem}
.drei .nr{font-weight:900;color:var(--rot);font-size:.85rem;letter-spacing:.14em;margin-bottom:.8rem;display:block}

/* Formate */
.formate{display:grid;gap:2px;background:var(--linie);border:2px solid var(--linie)}
@media(min-width:48rem){.formate{grid-template-columns:repeat(2,1fr)}}
@media(min-width:75rem){.formate{grid-template-columns:repeat(4,1fr)}}
.format{appearance:none;border:0;text-align:left;font:inherit;color:#fff;background:#000;padding:var(--s3);min-height:17rem;display:flex;flex-direction:column;justify-content:space-between;gap:var(--s3);cursor:pointer;position:relative;overflow:hidden;transition:background .2s ease}
.format::after{content:"";position:absolute;left:0;bottom:0;height:4px;width:100%;background:var(--rot);transform:scaleX(0);transform-origin:left;transition:transform .35s var(--aus)}
.format:hover{background:var(--kohle)}
.format:hover::after{transform:scaleX(1)}
.format .nr{font-weight:900;color:var(--rot);font-size:.85rem;letter-spacing:.14em}
.format h3{font-size:clamp(1.5rem,2.4vw,2rem);margin-bottom:.7rem}
.format p{font-size:.95rem;color:var(--grau)}
.format .mehr{font-weight:900;font-size:.75rem;letter-spacing:.14em;text-transform:uppercase;margin-top:1rem;display:inline-block}

/* Zahlen */
.zahlen{display:grid;grid-template-columns:repeat(2,1fr);gap:var(--s4) var(--s3)}
@media(min-width:62rem){.zahlen{grid-template-columns:repeat(4,1fr)}}
.zahl b{display:block;font-weight:900;font-size:clamp(3rem,7vw,6rem);letter-spacing:-.05em;line-height:.9}
.zahl span{display:block;margin-top:.7rem;font-size:.92rem;max-width:14rem;border-top:2px solid #000;padding-top:.7rem}
.bildband{display:grid;gap:2px;margin-top:var(--s5);background:#000}
.bildband img{width:100%;height:100%;object-fit:cover;aspect-ratio:16/10}
@media(min-width:48rem){.bildband{grid-template-columns:1.4fr 1fr}}

/* Ablauf */
.ablauf{display:grid;gap:0;counter-reset:a;border-top:2px solid #fff}
.ablauf li{list-style:none;counter-increment:a;display:grid;grid-template-columns:4rem 1fr;gap:var(--s2);padding:var(--s3) 0;border-bottom:1px solid var(--linie)}
.ablauf li::before{content:"0" counter(a);font-weight:900;color:var(--rot);font-size:1.1rem;letter-spacing:.06em}
.ablauf h3{margin-bottom:.4rem}
.ablauf p{color:var(--grau);max-width:36rem}
@media(min-width:62rem){.ablauf li{grid-template-columns:8rem 20rem 1fr;align-items:baseline}.ablauf h3{margin:0}}

/* Beweis */
.beweis{display:grid;gap:var(--s4)}
@media(min-width:62rem){.beweis{grid-template-columns:.85fr 1.15fr;gap:var(--s6);align-items:start}}
.staedte{font-weight:900;text-transform:uppercase;letter-spacing:-.04em;line-height:.95;font-size:clamp(2rem,5vw,4rem)}
.staedte span{color:var(--grau-d)}
.staedte em{font-style:normal;color:var(--rot)}
.liste{list-style:none;padding:0;display:grid;gap:0;border-top:2px solid #000}
.liste li{padding:1rem 0;border-bottom:1px solid #cfcbc4;display:grid;grid-template-columns:1.5rem 1fr;gap:.6rem}
.liste li::before{content:"";width:.7rem;height:.7rem;background:var(--rot);margin-top:.5rem}

/* Planer */
.planer{background:var(--papier);color:#000;padding-block:clamp(4rem,9vw,7rem);scroll-margin-top:1rem}
.planer-gitter{display:grid;gap:var(--s4)}
@media(min-width:62rem){.planer-gitter{grid-template-columns:1.2fr .8fr;gap:var(--s5);align-items:start}}
.planer h2{font-size:clamp(2rem,4.6vw,3.8rem);margin:var(--s2) 0 var(--s3)}
.fortschritt{display:grid;grid-template-columns:repeat(5,1fr);gap:4px;margin-bottom:var(--s4)}
.fortschritt i{height:6px;background:#d6d1c8;position:relative;overflow:hidden}
.fortschritt i::after{content:"";position:absolute;inset:0;background:var(--rot);transform:scaleX(0);transform-origin:left;transition:transform .4s var(--aus)}
.fortschritt i.an::after{transform:scaleX(1)}
.hp{position:absolute;left:-999rem}
fieldset{border:0;padding:0;min-width:0}
.schritt{display:none}
.schritt.aktiv{display:block;animation:rein .35s var(--aus)}
@keyframes rein{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:none}}
.schritt legend{padding:0;width:100%}
.schritt h3{font-size:clamp(1.5rem,3vw,2.2rem);outline:0}
.schritt .unter{margin:.6rem 0 var(--s3);color:var(--grau-d);max-width:34rem}
.zaehler{font-weight:900;font-size:.78rem;letter-spacing:.16em;color:var(--rot);margin-bottom:.6rem;display:block}
.unterfrage{margin-top:var(--s3);padding-top:var(--s3);border-top:1px solid #cfcbc4}
.unterfrage p{font-weight:700;font-size:.82rem;letter-spacing:.1em;text-transform:uppercase;margin-bottom:.8rem}
.hinweis-box{margin-top:var(--s3);padding:1rem 1.2rem;background:#000;color:#fff;border-left:6px solid var(--rot);font-size:.95rem}
.felder{display:grid;gap:var(--s2)}
@media(min-width:40rem){.felder{grid-template-columns:1fr 1fr}.feld.breit{grid-column:1/-1}}
.feld label{display:block;font-weight:700;font-size:.8rem;letter-spacing:.08em;text-transform:uppercase;margin-bottom:.4rem}
.feld input:not([type=checkbox]),.feld textarea{width:100%;min-height:3.25rem;padding:.8rem 1rem;border:2px solid #000;border-radius:0;background:#fff;font:inherit;color:#000}
.feld input:focus-visible,.feld textarea:focus-visible{outline:3px solid var(--rot);outline-offset:0}
.feld[data-fehler] input{border-color:var(--rot)}
.feld[data-fehler]::after{content:attr(data-fehler);display:block;margin-top:.35rem;color:var(--rot);font-weight:700;font-size:.85rem}
.feld .check{display:flex;gap:.7rem;align-items:flex-start;font-weight:400;font-size:.95rem;letter-spacing:0;text-transform:none;cursor:pointer}
.feld .check input{width:1.35rem;height:1.35rem;flex:none;margin-top:.15rem;accent-color:var(--rot)}
.klein{font-size:.82rem;color:var(--grau-d);margin-top:var(--s2)}
.navi{display:flex;justify-content:space-between;align-items:center;gap:1rem;margin-top:var(--s4)}
.zurueck{background:none;border:0;font:700 .82rem Montserrat,sans-serif;letter-spacing:.12em;text-transform:uppercase;cursor:pointer;min-height:2.75rem;padding:0 .4rem}
.danke .haken{width:3.5rem;height:3.5rem;background:var(--rot);color:#fff;display:grid;place-items:center;font-weight:900;font-size:1.6rem;margin-bottom:var(--s3)}
.danke ol{margin:var(--s2) 0 0;padding-left:1.3rem;display:grid;gap:.6rem}

/* Eventkarte: das eigene Element */
.karte{background:#000;color:#fff;position:relative;border-top:10px solid var(--rot)}
@media(min-width:62rem){.karte{position:sticky;top:1.5rem}}
.karte-kopf{padding:1.5rem 1.5rem 1.2rem;display:flex;justify-content:space-between;align-items:flex-end;gap:1rem}
.karte-kopf .riesig{font-size:2.2rem}
.karte-kopf small{font-size:.68rem;letter-spacing:.16em;text-transform:uppercase;color:var(--grau);text-align:right;line-height:1.5}
.riss{height:0;border-top:2px dashed rgba(255,255,255,.4);margin:0 1.5rem;position:relative}
.riss::before,.riss::after{content:"";position:absolute;top:-.8rem;width:1.5rem;height:1.5rem;border-radius:50%;background:var(--papier)}
.riss::before{left:-2.25rem}.riss::after{right:-2.25rem}
.karte dl{padding:1.2rem 1.5rem .6rem}
.zeile{display:grid;grid-template-columns:5.5rem 1fr;gap:.8rem;padding:.7rem 0;border-bottom:1px solid var(--linie);align-items:baseline}
.zeile dt{font-size:.68rem;letter-spacing:.16em;text-transform:uppercase;color:var(--grau)}
.zeile dd{font-weight:700;font-size:1.02rem;line-height:1.3}
.zeile dd.leer{color:#6d6a65;font-weight:400}
.zeile dd.neu{animation:neu .6s var(--aus)}
@keyframes neu{from{color:var(--rot);transform:translateX(-6px)}to{transform:none}}
.karte-fuss{padding:1rem 1.5rem 1.4rem;font-size:.72rem;letter-spacing:.14em;text-transform:uppercase;color:var(--grau);display:flex;justify-content:space-between;gap:1rem;flex-wrap:wrap}
.karte-fuss b{color:#fff}

/* Preis + FAQ */
.zwei{display:grid;gap:var(--s4)}
@media(min-width:62rem){.zwei{grid-template-columns:.85fr 1.15fr;gap:var(--s6)}}
details{border-bottom:1px solid var(--linie)}
details:first-of-type{border-top:2px solid #fff}
summary{cursor:pointer;list-style:none;padding:1.3rem 3rem 1.3rem 0;font-weight:900;text-transform:uppercase;letter-spacing:-.01em;font-size:1.05rem;position:relative}
summary::-webkit-details-marker{display:none}
summary::after{content:"+";position:absolute;right:.4rem;top:1rem;font-size:1.6rem;font-weight:400;color:var(--rot);transition:transform .2s ease}
details[open] summary::after{transform:rotate(45deg)}
details p{padding:0 0 1.4rem;color:var(--grau);max-width:40rem}

/* Abschluss */
.schluss{background:var(--rot);color:#fff;padding-block:clamp(4rem,9vw,7rem)}
.schluss h2{font-size:clamp(2.6rem,8vw,7rem);margin-bottom:var(--s3)}
.schluss p{max-width:34rem;margin-bottom:var(--s4);font-size:1.15rem}
footer{background:#000;color:var(--grau);padding-block:var(--s4);font-size:.85rem}
footer .wrap{display:flex;flex-wrap:wrap;gap:1rem 2rem;justify-content:space-between}
footer a{text-underline-offset:3px}

/* Mobile Leiste */
.leiste{position:fixed;inset:auto 0 0 0;z-index:20;background:#000;border-top:3px solid var(--rot);padding:.7rem 1rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;color:#fff;font-size:.8rem;font-weight:700;transform:translateY(110%);transition:transform .3s var(--aus)}
.leiste.zeigen{transform:none}
.leiste .knopf{min-height:2.75rem;padding:0 1.1rem}
@media(min-width:62rem){.leiste{display:none}}

/* Datenebene (nur Prototyp) */
.daten-knopf{position:fixed;right:1rem;top:5.2rem;z-index:30;background:#fff;color:#000;border:2px solid #000;font:900 .7rem Montserrat,sans-serif;letter-spacing:.14em;text-transform:uppercase;padding:.7rem .9rem;cursor:pointer;box-shadow:4px 4px 0 var(--rot)}
@media(max-width:61.99rem){.daten-knopf{position:absolute}}
#roentgen{position:fixed;inset:0 0 0 auto;width:min(27rem,100%);z-index:40;background:#0b0b0b;color:#e9e6e0;border-left:4px solid var(--rot);transform:translateX(102%);transition:transform .35s var(--aus);overflow:auto;padding:1.5rem;font-size:.85rem}
#roentgen.offen{transform:none}
#roentgen h4{font-weight:900;text-transform:uppercase;letter-spacing:.12em;font-size:.75rem;margin:1.5rem 0 .6rem;color:#fff}
#roentgen .zu{float:right;background:none;border:2px solid #fff;color:#fff;font:900 .7rem Montserrat;padding:.4rem .7rem;cursor:pointer}
.stufen{display:grid;gap:4px}
.stufe{padding:.6rem .8rem;background:#1b1b1b;border-left:4px solid #333;display:flex;justify-content:space-between;gap:1rem}
.stufe.erreicht{border-left-color:var(--rot);background:#241212;color:#fff}
.stufe small{color:#9a968f}
#roentgen pre{background:#000;border:1px solid #333;padding:.8rem;overflow:auto;font:.72rem/1.5 ui-monospace,Menlo,monospace;white-space:pre-wrap;color:#cfe3cf}
#roentgen [data-log] div{padding:.3rem 0;border-bottom:1px solid #222;font:.72rem/1.4 ui-monospace,Menlo,monospace;word-break:break-word}
#roentgen [data-log] b{color:#ff8b87}
.note{font-weight:900;font-size:2.4rem;color:#fff;line-height:1}
#roentgen ul{list-style:none;padding:0;margin:.5rem 0 0}
#roentgen li.ja{color:#9fd49f}#roentgen li.nein{color:#8b8780}

@media (prefers-reduced-motion: reduce){*,*::before,*::after{animation:none!important;transition:none!important}html{scroll-behavior:auto}}
</style>
</head>
<body>

<header class="kopf dunkel">
  <div class="wrap">
    <a class="marke" href="https://lacocina.de/" aria-label="La Cocina Kochschule"><b>La Cocina</b><span>Kochschule</span></a>
    <nav aria-label="Kurz"><span>Berlin · Firmenevents</span><a class="knopf" href="#planer" data-cta="kopf">Anfragen</a></nav>
  </div>
</header>

<main>
<section class="hero dunkel" aria-labelledby="h1">
  <div class="hero-bild"><img src="<?php echo esc_url( $hu_base . '/assets/img/la-cocina-berlin/team.jpg' ); ?>" alt="Ein Team kocht gemeinsam an einer Kochinsel" width="939" height="453" fetchpriority="high"></div>
  <div class="wrap hero-inhalt">
    <p class="label">Neu · Eröffnung 11. Februar 2027 · Friedrichshain</p>
    <h1 id="h1" data-motiv-h1>Berlin<br>kocht<span class="punkt">.</span></h1>
    <p class="sub" data-motiv-text>Firmenevents, bei denen alle mitkochen. Für 10 bis 300 Gäste im neuen Haus an der Koppenstraße. Wer jetzt anfragt, sucht sich den Termin noch aus.</p>
    <div class="einstieg" id="einstieg">
      <h2 id="einstieg-h">Wie viele Gäste plant ihr?</h2>
      <div class="chips" data-gruppe="gaeste" role="radiogroup" aria-labelledby="einstieg-h"></div>
      <small>Erste von fünf kurzen Fragen. Unverbindlich, bis ihr zusagt.</small>
    </div>
  </div>
</section>

<div class="band" role="note">
  <div class="wrap">
    <span><span class="tage" data-tage>52</span> <span data-tage-text>Tage bis zur Eröffnung</span></span>
    <span>11.02.2027 · Koppenstraße 8 · 10243 Berlin</span>
    <a href="#eroeffnung">Erste Termine ansehen</a>
  </div>
</div>

<section class="abschnitt hell" id="eroeffnung" aria-labelledby="h-eroeffnung">
  <div class="wrap">
    <div class="kopfzeile">
      <div><p class="label">Neu in Berlin</p><h2 id="h-eroeffnung">Neues Haus.<br>Leerer Kalender<span class="punkt">.</span></h2></div>
      <p class="lauf">Am 11. Februar 2027 eröffnet La Cocina in Berlin. Danach beginnt der Kalender bei null, und jede Fläche gibt es pro Abend genau einmal. Wer früh anfragt, wählt Tag und Fläche frei. Wählt einen Monat, wir prüfen die Termine.</p>
    </div>
    <div class="monate" data-monate></div>
    <p class="klein"><span class="luecke">[STATUS JE MONAT FEHLT: frei / wenige Termine / ausgebucht. Kommt aus dem echten Berliner Kalender, sonst bleibt das Feld leer]</span> <span class="luecke">[ERSTER BUCHBARER TAG FEHLT: hier angenommen 12.02.2027]</span></p>
    <div class="drei">
      <div><span class="nr">01</span><h3>Unter den Ersten im Haus</h3><p>Euer Team kocht in Küchen, in denen vorher kaum jemand gekocht hat. Das lässt sich im Kalender nur einmal vergeben.</p></div>
      <div><span class="nr">02</span><h3>Freie Wahl bei Tag und Fläche</h3><p>Im Eröffnungsjahr sind die beliebten Abende noch offen. Donnerstag vor dem Sommerfest oder Montag zum Kick-off: Ihr sagt, was passt.</p></div>
      <div><span class="nr">03</span><h3><span class="luecke">[Eröffnungsvorteil]</span></h3><p><span class="luecke">[ENTSCHEIDUNG WOLFGANG: Was bekommen Firmen, die im Eröffnungsquartal buchen? Zum Beispiel Begrüßung durch den Küchenchef oder Aperitif vom Haus. Ohne Entscheidung entfällt dieser Punkt.]</span></p></div>
    </div>
  </div>
</section>

<section class="abschnitt dunkel" aria-labelledby="h-formate">
  <div class="wrap">
    <div class="kopfzeile">
      <div><p class="label">Vier Anlässe</p><h2 id="h-formate">Was habt ihr vor<span class="punkt">?</span></h2></div>
      <p class="lauf" style="color:var(--grau)">Wählt, was eurem Anlass am nächsten kommt. Die Auswahl landet direkt in eurer Eventkarte.</p>
    </div>
    <div class="formate">
      <button class="format" type="button" data-anlass="teamevent"><span class="nr">01</span><span><h3>Teamevent</h3><p>Alle kochen ein Menü, in kleinen Gruppen an den Kochinseln. Danach esst ihr zusammen, was ihr gekocht habt.</p><span class="mehr">Auswählen →</span></span></button>
      <button class="format" type="button" data-anlass="feier"><span class="nr">02</span><span><h3>Firmenfeier</h3><p>Jubiläum, Jahresabschluss oder Dank ans Team. Erst an den Herd, dann an die lange Tafel.</p><span class="mehr">Auswählen →</span></span></button>
      <button class="format" type="button" data-anlass="empfang"><span class="nr">03</span><span><h3>Kundenabend</h3><p>Empfang mit offenen Kochstationen. Eure Gäste schauen zu, probieren und kommen dabei ins Gespräch.</p><span class="mehr">Auswählen →</span></span></button>
      <button class="format" type="button" data-anlass="konferenz"><span class="nr">04</span><span><h3>Abend zur Konferenz</h3><p>Das Abendprogramm nach Messe, Tagung oder Kongress. Auch als Baustein für Agenturen und Veranstalter.</p><span class="mehr">Auswählen →</span></span></button>
    </div>
  </div>
</section>

<section class="abschnitt hell" aria-labelledby="h-groesse">
  <div class="wrap">
    <div class="kopfzeile">
      <div><p class="label">Das Haus</p><h2 id="h-groesse">Platz für 300<span class="punkt">.</span></h2></div>
      <p class="lauf">Drei Flächen auf über 800 Quadratmetern. Einzeln für ein Team, zusammen für einen großen Abend. <span class="luecke">[BIS 1.000 GÄSTE: Wolfgang nennt diese Zahl. In der Broschüre stehen 300. Auf die Seite kommt nur, was ein Raumplan belegt.]</span></p>
    </div>
    <div class="zahlen">
      <div class="zahl"><b>800+</b><span>Quadratmeter auf drei Flächen</span></div>
      <div class="zahl"><b>100</b><span>Gäste kochen gleichzeitig an Kochinseln</span></div>
      <div class="zahl"><b>150</b><span>Gäste an der langen Tafel</span></div>
      <div class="zahl"><b>300</b><span>Gäste beim Empfang ohne Bestuhlung</span></div>
    </div>
    <div class="bildband">
      <img src="<?php echo esc_url( $hu_base . '/assets/img/la-cocina-berlin/buffet.jpg' ); ?>" alt="Gäste nehmen sich am Buffet von den selbst gekochten Gerichten" width="939" height="500">
      <img src="<?php echo esc_url( $hu_base . '/assets/img/la-cocina-berlin/schrift.jpg' ); ?>" alt="Leuchtschrift La Cocina an der Fassade" width="939" height="425">
    </div>
    <p class="klein"><span class="luecke">[FOTOS FEHLEN: Bilder stammen aus der Broschüre. Für die Seite brauchen wir 6 bis 8 echte Berliner Fotos: Flächen leer, Kochinseln, Tafel, Fassade.]</span></p>
  </div>
</section>

<section class="abschnitt dunkel" aria-labelledby="h-ablauf">
  <div class="wrap">
    <div class="kopfzeile">
      <div><p class="label">Ein Abend bei uns</p><h2 id="h-ablauf">Vom Brett an die Tafel<span class="punkt">.</span></h2></div>
      <p class="lauf" style="color:var(--grau)">Ihr müsst nichts vorbereiten und nichts können. Unsere Köche führen durch den Abend.</p>
    </div>
    <ol class="ablauf">
      <li><h3>Ankommen</h3><p>Empfang mit Getränk. Die Köche stellen das Menü vor und teilen die Gruppen ein.</p></li>
      <li><h3>Kochen</h3><p>Jede Gruppe übernimmt einen Gang. Wer nicht kochen mag, deckt, probiert oder mixt die Getränke.</p></li>
      <li><h3>Essen</h3><p>Alle sitzen an einer Tafel und essen, was sie zusammen gekocht haben.</p></li>
      <li><h3>Bleiben</h3><p>Zeit für Gespräche, Reden oder ein Programm. Aufgeräumt wird von uns.</p></li>
    </ol>
    <p class="klein" style="color:var(--grau)"><span class="luecke">[ABLAUF BESTÄTIGEN: Dauer, Getränke, Programmpunkte laut Berliner Büro]</span></p>
  </div>
</section>

<section class="abschnitt papier" aria-labelledby="h-beweis">
  <div class="wrap beweis">
    <div>
      <p class="label">20 Jahre Erfahrung</p>
      <h2 id="h-beweis" class="staedte" style="margin-top:var(--s2)"><span>Hannover.<br>Hamburg.<br>Bremen.<br>Wien.</span><br><em>Berlin.</em></h2>
    </div>
    <div>
      <p class="lauf" style="font-size:1.15rem">Das Haus in Berlin ist neu, das Team dahinter nicht. La Cocina richtet seit 20 Jahren Kochevents für Unternehmen aus. Der Ablauf, die Köche und die Küche sind erprobt.</p>
      <ul class="liste" style="margin-top:var(--s3)">
        <li><span>Ein fester Ansprechpartner von der Anfrage bis zum Abend: <span class="luecke">[NAME FEHLT]</span></span></li>
        <li><span>Angebot mit Ablauf und Preis pro Person: <span class="luecke">[FRIST FEHLT, z. B. innerhalb eines Werktags]</span></span></li>
        <li><span>Vegetarisch, vegan, Allergien: planen wir im Menü mit ein</span></li>
        <li><span><span class="luecke">[REFERENZEN FEHLEN: 3 bis 5 Firmennamen oder Logos mit Freigabe, gern aus Hannover und Hamburg]</span></span></li>
      </ul>
    </div>
  </div>
</section>

<section class="planer" id="planer" aria-labelledby="h-planer">
  <div class="wrap planer-gitter">
    <form id="flow" novalidate>
      <p class="label">Termin anfragen</p>
      <h2 id="h-planer">Fünf Fragen.<br>Dann meldet sich Berlin<span class="punkt">.</span></h2>
      <div class="fortschritt" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></div>
      <p class="hp" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></p>

      <fieldset class="schritt" data-schritt="gaeste">
        <legend><span class="zaehler">Frage 1 von 5</span><h3>Wie viele Gäste plant ihr?</h3></legend>
        <p class="unter">Eine grobe Zahl reicht. Danach richten wir Fläche und Aufbau aus.</p>
        <div class="chips" data-gruppe="gaeste"></div>
        <div class="hinweis-box" data-hinweis="gross" hidden>Ab 200 Gästen planen wir über alle Flächen und rufen euch dazu kurz an. Fragt einfach weiter an.</div>
      </fieldset>

      <fieldset class="schritt" data-schritt="wer">
        <legend><span class="zaehler">Frage 2 von 5</span><h3>Für wen plant ihr?</h3></legend>
        <p class="unter">Agenturen bekommen von uns zusätzlich Raumpläne und technische Angaben.</p>
        <div class="chips" data-gruppe="wer"></div>
      </fieldset>

      <fieldset class="schritt" data-schritt="anlass">
        <legend><span class="zaehler">Frage 3 von 5</span><h3>Was soll es werden?</h3></legend>
        <p class="unter">Wir schlagen den Aufbau vor, der zu eurer Gästezahl passt. Ihr könnt ihn ändern.</p>
        <div class="chips" data-gruppe="anlass"></div>
        <div class="unterfrage"><p>Aufbau für eure Gästezahl (optional)</p><div class="chips" data-gruppe="aufbau"></div></div>
      </fieldset>

      <fieldset class="schritt" data-schritt="wann">
        <legend><span class="zaehler">Frage 4 von 5</span><h3>Wann ungefähr?</h3></legend>
        <p class="unter">Wir eröffnen am 11.02.2027. Ein Monat genügt, den Tag klären wir zusammen.</p>
        <div class="chips" data-gruppe="monat"></div>
        <div class="unterfrage"><p>Tageszeit</p><div class="chips" data-gruppe="zeit"></div></div>
      </fieldset>

      <fieldset class="schritt" data-schritt="kontakt">
        <legend><span class="zaehler">Frage 5 von 5</span><h3>An wen dürfen wir uns wenden?</h3></legend>
        <p class="unter">Eure Eventkarte ist fast fertig. Wir prüfen den Termin und melden uns persönlich.</p>
        <div class="felder">
          <div class="feld"><label for="name">Name</label><input id="name" name="name" autocomplete="name" required></div>
          <div class="feld"><label for="firma">Firma oder Agentur</label><input id="firma" name="firma" autocomplete="organization" required></div>
          <div class="feld"><label for="email">Geschäftliche E-Mail</label><input id="email" name="email" type="email" autocomplete="email" inputmode="email" required></div>
          <div class="feld"><label for="tel">Telefon <span data-tel-optional>(optional)</span></label><input id="tel" name="tel" type="tel" autocomplete="tel" inputmode="tel"></div>
          <div class="feld breit"><label class="check"><input type="checkbox" id="rueckruf" name="rueckruf"> Lieber ein kurzer Anruf statt Mail</label></div>
          <div class="feld breit"><label for="notiz">Noch etwas, das wir wissen sollten? (optional)</label><textarea id="notiz" name="notiz" rows="3" maxlength="800"></textarea></div>
          <div class="feld breit"><label class="check"><input type="checkbox" name="news"> Ich möchte gelegentlich Neuigkeiten zu Events in Berlin bekommen. Jederzeit abbestellbar.</label></div>
        </div>
        <p class="klein">Wir nutzen eure Angaben nur für diese Anfrage. <a href="https://lacocina.de/datenschutz/">Datenschutz</a></p>
      </fieldset>

      <div class="schritt danke" data-schritt="danke" tabindex="-1">
        <div class="haken" aria-hidden="true">✓</div>
        <h3>Danke. Eure Eventkarte ist in Berlin.</h3>
        <p class="unter">Das passiert jetzt:</p>
        <ol>
          <li><span class="luecke">[Name]</span> prüft euren Wunschmonat im Kalender.</li>
          <li>Ihr bekommt <span class="luecke">[innerhalb eines Werktags]</span> eine persönliche Antwort mit Ablauf und Preis<span data-danke-anruf hidden>, vorher rufen wir kurz an</span>.</li>
          <li>Ihr entscheidet in Ruhe. Bis zu eurer Zusage ist nichts verbindlich.</li>
        </ol>
        <p data-danke-agentur hidden style="margin-top:var(--s3)"><a class="knopf linie" href="#">Raumpläne als PDF <span class="pfeil">↓</span></a> <span class="luecke">[PDF FEHLT]</span></p>
      </div>

      <div class="navi" data-navi>
        <button type="button" class="zurueck" data-zurueck>← Zurück</button>
        <button type="button" class="knopf" data-weiter>Weiter <span class="pfeil">→</span></button>
      </div>
    </form>

    <aside class="karte" aria-label="Eure Eventkarte" aria-live="polite">
      <div class="karte-kopf"><p class="riesig">Event<br>karte<span class="punkt">.</span></p><small>La Cocina Berlin<br>Eröffnungsjahr 2027</small></div>
      <div class="riss" aria-hidden="true"></div>
      <dl>
        <div class="zeile"><dt>Gäste</dt><dd data-karte="gaeste" class="leer">offen</dd></div>
        <div class="zeile"><dt>Für</dt><dd data-karte="wer" class="leer">offen</dd></div>
        <div class="zeile"><dt>Anlass</dt><dd data-karte="anlass" class="leer">offen</dd></div>
        <div class="zeile"><dt>Aufbau</dt><dd data-karte="aufbau" class="leer">offen</dd></div>
        <div class="zeile"><dt>Wann</dt><dd data-karte="wann" class="leer">offen</dd></div>
        <div class="zeile"><dt>Kontakt</dt><dd data-karte="kontakt" class="leer">offen</dd></div>
      </dl>
      <p class="karte-fuss"><span>Koppenstraße 8 · 10243 Berlin</span><b>Unverbindlich</b></p>
    </aside>
  </div>
</section>

<section class="abschnitt dunkel" aria-labelledby="h-faq">
  <div class="wrap zwei">
    <div>
      <p class="label">Preis und Fragen</p>
      <h2 id="h-faq" style="margin:var(--s2) 0 var(--s3)">Was kostet der Abend<span class="punkt">?</span></h2>
      <p class="lauf" style="color:var(--grau)"><span class="luecke">[PREISRAHMEN FEHLT: „ab … € pro Person“ mit dem, was enthalten ist. Ein Rahmen auf der Seite spart beiden Seiten unpassende Anfragen.]</span></p>
      <p class="lauf" style="color:var(--grau);margin-top:var(--s2)">Den genauen Preis nennen wir im Angebot, sobald Gästezahl, Menü und Fläche feststehen.</p>
    </div>
    <div>
      <details><summary>Müssen alle kochen können?</summary><p>Nein. Die Köche zeigen jeden Handgriff. Wer nicht an den Herd möchte, findet eine andere Aufgabe.</p></details>
      <details><summary>Könnt ihr schon vor der Eröffnung zusagen?</summary><p>Ja. Wir nehmen Anfragen ab sofort an und bestätigen Termine für die Zeit nach dem 11.02.2027. <span class="luecke">[BESTÄTIGEN: ab wann verbindliche Zusagen möglich sind]</span></p></details>
      <details><summary>Wie kommen wir hin?</summary><p>Koppenstraße 8 in Friedrichshain. <span class="luecke">[ANFAHRT FEHLT: Fußweg vom Ostbahnhof, Parken, Anlieferung]</span></p></details>
      <details><summary>Wir sind eine Agentur. Was bekommen wir?</summary><p>Raumpläne, technische Angaben und einen festen Ansprechpartner. Wählt im Formular „Als Agentur für einen Kunden“. <span class="luecke">[UNTERLAGEN FEHLEN]</span></p></details>
      <details><summary>Was, wenn sich die Gästezahl ändert?</summary><p><span class="luecke">[REGEL FEHLT: bis wann die Zahl angepasst werden kann und was eine Absage kostet]</span></p></details>
    </div>
  </div>
</section>

<section class="schluss" aria-labelledby="h-schluss">
  <div class="wrap">
    <h2 id="h-schluss">Der Kalender<br>ist noch leer.</h2>
    <p>Sucht euch euren Abend aus, bevor es andere tun. Fünf Fragen, keine Verpflichtung.</p>
    <a class="knopf weiss" href="#planer" data-cta="schluss">Termin anfragen <span class="pfeil">→</span></a>
  </div>
</section>
</main>

<footer>
  <div class="wrap">
    <span>La Cocina GmbH · Koppenstraße 8 · 10243 Berlin</span>
    <span><a href="https://lacocina.de/impressum/">Impressum</a> · <a href="https://lacocina.de/datenschutz/">Datenschutz</a> · <a href="#" data-luecken>Lücken ein/aus</a></span>
  </div>
</footer>

<div class="leiste" data-leiste><span>Eröffnung 11.02.2027</span><a class="knopf" href="#planer" data-cta="leiste">Termin anfragen</a></div>

<!-- Nur im Prototyp: zeigt, was im Hintergrund gemessen und übergeben wird -->
<button class="daten-knopf" type="button" data-roentgen-auf>Datenebene</button>
<aside id="roentgen" aria-label="Datenebene (nur Prototyp)">
  <button class="zu" type="button" data-roentgen-zu>Schließen</button>
  <p class="label" style="color:#fff">Nur im Prototyp</p>
  <p style="margin-top:.8rem">So sieht die Seite von hinten aus: Was gemessen wird, wie die Anfrage bewertet wird und was im Berliner Postfach und im CRM ankommt.</p>
  <h4>Herkunft</h4><p data-quelle></p>
  <h4>Weg des Besuchers</h4>
  <div class="stufen">
    <div class="stufe erreicht" data-stufe="besuch">Seite geöffnet</div>
    <div class="stufe" data-stufe="start">Formular begonnen</div>
    <div class="stufe" data-stufe="schritte">Fragen beantwortet<small data-schrittzahl>0 / 5</small></div>
    <div class="stufe" data-stufe="lead">Anfrage gesendet</div>
    <div class="stufe">Qualifiziert<small>pflegt das Büro</small></div>
    <div class="stufe">Gebucht mit Wert<small>pflegt das Büro</small></div>
  </div>
  <h4>Bewertung der Anfrage</h4>
  <div class="note" data-note>–</div><ul data-gruende></ul>
  <h4>Ans Büro und ins CRM</h4><pre data-deal>(nach dem Absenden)</pre>
  <h4>An Meta, nur mit Einwilligung, genau einmal</h4><pre data-capi>(nach dem Absenden)</pre>
  <h4>Messpunkte</h4><div data-log></div>
</aside>

<script>
(() => {
  const $ = (s, el = document) => el.querySelector(s);
  const $$ = (s, el = document) => [...el.querySelectorAll(s)];
  const params = new URLSearchParams(location.search);
  const motiv = params.get('motiv') || 'teams';
  const ruhig = matchMedia('(prefers-reduced-motion: reduce)').matches;
  window.dataLayer = window.dataLayer || [];

  /* Eröffnung: echte Tage bis zum 11.02.2027 */
  const EROEFFNUNG = new Date(2027, 1, 11);
  const tage = Math.ceil((EROEFFNUNG - new Date()) / 864e5);
  if (tage > 0) { $('[data-tage]').textContent = tage; $('[data-tage-text]').textContent = tage === 1 ? 'Tag bis zur Eröffnung' : 'Tage bis zur Eröffnung'; }
  else { $('[data-tage]').textContent = 'Neu'; $('[data-tage-text]').textContent = 'in Berlin, eröffnet am'; }

  /* Botschaft = Anzeige */
  const P = '<span class="punkt">.</span>';
  const MOTIVE = {
    teams:   ['Berlin<br>kocht' + P, null],
    agentur: ['Eure Gäste<br>kochen' + P, 'Für Agenturen und Veranstalter: neue Eventlocation in Friedrichshain, drei Flächen, Kochinseln für 100 und Empfang für 300 Gäste. Eröffnung am 11.02.2027, der Kalender ist noch frei.'],
    feier:   ['Erst kochen<br>dann feiern' + P, 'Jubiläum, Jahresabschluss oder Dank ans Team: Ihr kocht zusammen und feiert an der langen Tafel. Im neuen Haus in Friedrichshain, ab Februar 2027.']
  };
  if (MOTIVE[motiv]) { $('[data-motiv-h1]').innerHTML = MOTIVE[motiv][0]; if (MOTIVE[motiv][1]) $('[data-motiv-text]').textContent = MOTIVE[motiv][1]; }
  $('[data-quelle]').textContent = (params.get('utm_source') || 'meta') + ' · motiv=' + motiv;

  /* Optionen (Gästegruppen und Rollen nach Kerns Prüfung vom 19.12.) */
  const MON = [['2027-02','Feb 27','ab 12.02.'],['2027-03','März 27',''],['2027-04','Apr 27',''],['2027-05','Mai 27',''],['2027-06','Juni 27',''],['2027-07','Juli 27','']];
  const OPT = {
    gaeste: [['10-19','10–19'],['20-30','20–30'],['31-80','31–80'],['81-200','81–200'],['201-500','201–500'],['501-1000','501–1.000'],['offen','Noch offen']],
    wer: [['firma','Für unser Team oder Unternehmen'],['agentur','Als Agentur für einen Kunden'],['veranstalter','Als Veranstalter oder Verband']],
    anlass: [['teamevent','Teamevent oder Kick-off'],['feier','Firmenfeier oder Jubiläum'],['empfang','Empfang oder Kundenabend'],['konferenz','Abend zur Konferenz'],['offen','Noch offen']],
    zeit: [['mittag','Mittag'],['abend','Abend'],['offen','Noch offen']],
    monat: [['frueh','So früh wie möglich'], ...MON.map(m => [m[0], m[1]]), ['2027-h2','Herbst / Winter 27'], ['offen','Noch offen']]
  };
  const AUFBAU = { kochen:['Alle kochen',100], tafel:['Kochen und Tafel',150], empfang:['Empfang mit Kochstationen',300], individuell:['Individuell, alle Flächen',1000] };
  const OBERGRENZE = { '10-19':19,'20-30':30,'31-80':80,'81-200':200,'201-500':500,'501-1000':1000,'offen':150 };

  const chips = (box, name, list) => { box.innerHTML = list.map(([v,l]) => `<label class="chip"><input type="radio" name="${name}" value="${v}"><span>${l}</span></label>`).join(''); };
  $$('[data-gruppe]').forEach(box => { const g = box.dataset.gruppe; if (OPT[g]) chips(box, box.closest('#einstieg') ? 'gaeste_hero' : g, OPT[g]); });
  $('[data-monate]').innerHTML = MON.map((m,i) => `<button type="button" class="monat${i===0?' erster':''}" data-monat="${m[0]}"><small>${i===0?'Eröffnungsmonat':'2027'}</small><b>${m[1].replace(' 27','')}</b><span class="status">${m[2] || '&nbsp;'}</span></button>`).join('');

  /* Zustand: bleibt bei Neuladen erhalten */
  const KEY = 'lc_eventkarte_v2';
  const st = Object.assign({ schritt:0, a:{} }, JSON.parse(sessionStorage.getItem(KEY) || '{}'));
  const save = () => sessionStorage.setItem(KEY, JSON.stringify(st));
  const SCHRITTE = ['gaeste','wer','anlass','wann','kontakt'];
  const startZeit = Date.now();
  let gestartet = false;

  const log = (event, extra = {}) => {
    const obj = Object.assign({ event, form_id:'events_berlin', standort:'berlin', motiv }, extra);
    window.dataLayer.push(obj);
    const div = document.createElement('div');
    div.innerHTML = `<b>${event}</b> ${JSON.stringify(extra)}`;
    $('[data-log]').prepend(div);
  };
  const stufe = (n) => $(`[data-stufe="${n}"]`).classList.add('erreicht');
  const start = () => { if (!gestartet) { gestartet = true; log('event_form_start'); stufe('start'); } };

  /* Eventkarte */
  const label = (g, v) => (OPT[g] || []).find(o => o[0] === v)?.[1] || v;
  const setKarte = (k, text) => { const dd = $(`[data-karte="${k}"]`); if (!dd || dd.textContent === text) return; dd.textContent = text; dd.classList.remove('leer','neu'); void dd.offsetWidth; dd.classList.add('neu'); };
  const karte = () => {
    const a = st.a;
    if (a.gaeste) setKarte('gaeste', a.gaeste === 'offen' ? 'Noch offen' : label('gaeste', a.gaeste) + ' Gäste');
    if (a.wer) setKarte('wer', {firma:'Unternehmen',agentur:'Agentur',veranstalter:'Veranstalter'}[a.wer]);
    if (a.anlass) setKarte('anlass', label('anlass', a.anlass));
    if (a.aufbau) setKarte('aufbau', AUFBAU[a.aufbau][0]);
    if (a.monat) setKarte('wann', label('monat', a.monat) + (a.zeit && a.zeit !== 'offen' ? ' · ' + label('zeit', a.zeit) : ''));
    if (a.firma || a.name) setKarte('kontakt', [a.name, a.firma].filter(Boolean).join(', '));
    score();
  };

  /* Aufbau-Vorschlag nach Gästezahl und Anlass */
  const aufbauOptionen = () => {
    const max = OBERGRENZE[st.a.gaeste] || 150;
    const list = Object.entries(AUFBAU).filter(([k,[,cap]]) => k === 'individuell' ? max > 300 : cap >= Math.min(max, 300)).map(([k,[l]]) => [k,l]);
    chips($('[data-gruppe="aufbau"]'), 'aufbau', list);
    if (!st.a.aufbau || !list.some(o => o[0] === st.a.aufbau)) {
      const vorschlag = st.a.anlass === 'empfang' || st.a.anlass === 'konferenz' ? 'empfang' : st.a.anlass === 'feier' ? 'tafel' : 'kochen';
      st.a.aufbau = list.some(o => o[0] === vorschlag) ? vorschlag : list[0][0];
    }
  };

  /* Bewertung: 100 Punkte, A ab 80, B ab 60 (Kern 19.12.). Keine Abwertung für private Mailadressen. */
  const score = () => {
    const a = st.a; const g = [];
    const p = (ok, txt, pts) => { g.push([ok, txt + ' (' + pts + ')']); return ok ? pts : 0; };
    let s = 0;
    s += p(!!a.gaeste && !['offen','10-19'].includes(a.gaeste) && (OBERGRENZE[a.gaeste] <= 300 || a.aufbau === 'individuell' || a.aufbau === 'empfang'), 'Größe und Aufbau machbar', 30);
    s += p(!!a.anlass && a.anlass !== 'offen', 'Passender Anlass', 25);
    s += p(!!a.wer && !!a.firma, 'Firma, Agentur oder Veranstalter', 20);
    s += p(!!a.monat && a.monat !== 'offen', 'Zeitraum genannt', 15);
    s += p(!!a.email && (!a.rueckruf || !!a.tel), 'Erreichbarer Kontakt', 10);
    const note = !a.email ? '–' : s >= 80 ? 'A' : s >= 60 ? 'B' : 'C';
    $('[data-note]').textContent = note;
    $('[data-gruende]').innerHTML = g.map(([ok,t]) => `<li class="${ok?'ja':'nein'}">${ok?'✓':'·'} ${t}</li>`).join('') + `<li>${s} / 100</li>`;
    st.fit = note; return note;
  };

  /* Schritte */
  const flow = $('#flow');
  const zeige = (i, fokus = true) => {
    st.schritt = i; save();
    $$('.schritt', flow).forEach(el => el.classList.toggle('aktiv', el.dataset.schritt === (SCHRITTE[i] || 'danke')));
    $$('.fortschritt i').forEach((el, j) => el.classList.toggle('an', j <= i));
    $('[data-navi]').hidden = i >= SCHRITTE.length;
    $('[data-zurueck]').style.visibility = i === 0 ? 'hidden' : 'visible';
    $('[data-weiter]').innerHTML = i === SCHRITTE.length - 1 ? 'Eventkarte senden <span class="pfeil">→</span>' : 'Weiter <span class="pfeil">→</span>';
    if (SCHRITTE[i] === 'anlass') aufbauOptionen();
    restore();
    $('[data-schrittzahl]').textContent = Math.min(i, 5) + ' / 5'; if (i > 0) stufe('schritte');
    if (fokus) { const ziel = $('.schritt.aktiv h3', flow) || $('.schritt.aktiv', flow); ziel?.setAttribute('tabindex','-1'); ziel?.focus({preventScroll:true}); }
  };
  const restore = () => {
    Object.entries(st.a).forEach(([k,v]) => {
      $$(`input[name="${k}"], textarea[name="${k}"]`, flow).forEach(inp => { if (inp.type === 'radio') inp.checked = inp.value === v; else if (inp.type === 'checkbox') inp.checked = !!v; else inp.value = v ?? ''; });
    });
    const gross = ['201-500','501-1000'].includes(st.a.gaeste);
    $('[data-hinweis="gross"]').hidden = !gross;
    $('[data-tel-optional]').textContent = st.a.rueckruf ? '(für den Rückruf)' : gross ? '(empfohlen bei großen Events)' : '(optional)';
  };
  const gueltig = () => {
    const s = SCHRITTE[st.schritt]; const a = st.a;
    if (s === 'gaeste') return !!a.gaeste; if (s === 'wer') return !!a.wer; if (s === 'anlass') return !!a.anlass;
    if (s === 'wann') return !!a.monat;
    if (s === 'kontakt') {
      let ok = true;
      const pruef = (id, bed, msg) => { const f = $('#'+id).closest('.feld'); if (!bed) { f.dataset.fehler = msg; ok = false; } else delete f.dataset.fehler; };
      pruef('name', (a.name||'').trim().length > 1 && !/https?:|www\./i.test(a.name), 'Bitte euren Namen angeben.');
      pruef('firma', (a.firma||'').trim().length > 1, 'Bitte Firma oder Agentur angeben.');
      pruef('email', /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(a.email||''), 'Bitte eine gültige E-Mail angeben.');
      pruef('tel', !a.rueckruf || (a.tel||'').replace(/\D/g,'').length >= 6, 'Für den Rückruf brauchen wir eine Nummer.');
      return ok;
    }
    return true;
  };
  const zumPlaner = () => { $('#planer').scrollIntoView({ behavior: ruhig ? 'auto' : 'smooth' }); setTimeout(() => $('.schritt.aktiv h3', flow)?.focus({preventScroll:true}), 500); };
  /* Springt zur ersten Frage, die noch offen ist */
  const ersteOffene = () => { const a = st.a; return !a.gaeste ? 0 : !a.wer ? 1 : !a.anlass ? 2 : !a.monat ? 3 : 4; };

  flow.addEventListener('change', e => {
    const t = e.target; if (!t.name || t.name === 'website') return;
    start();
    st.a[t.name] = t.type === 'checkbox' ? t.checked : t.value; save();
    if (t.type === 'radio' && ['gaeste','wer','anlass','monat'].includes(t.name)) {
      if (t.name === 'anlass') { st.a.aufbau = null; aufbauOptionen(); }
      restore(); karte();
      /* Fragen mit einer Antwort gehen von selbst weiter */
      if (['gaeste','wer'].includes(t.name) && !(t.name==='gaeste' && ['201-500','501-1000'].includes(t.value))) setTimeout(() => weiter(), 260);
      return;
    }
    restore(); karte();
  });
  flow.addEventListener('input', e => {
    const t = e.target; if (['name','firma','email','tel','notiz'].includes(t.name)) { st.a[t.name] = t.value; save(); karte(); }
  });

  const weiter = () => {
    const s = SCHRITTE[st.schritt];
    if (!gueltig()) { log('event_form_error', { step_name:s, error_class: s === 'kontakt' ? 'pflichtfeld' : 'keine_auswahl' }); const erste = $('.schritt.aktiv [data-fehler] input', flow) || $('.schritt.aktiv input', flow); erste?.focus(); return; }
    log('event_form_step_complete', { step_name:s, step_index: st.schritt + 1, ...(s==='gaeste'?{gruppe:st.a.gaeste}:{}) });
    if (st.schritt === SCHRITTE.length - 1) return senden();
    zeige(st.schritt + 1);
  };
  $('[data-weiter]').addEventListener('click', weiter);
  $('[data-zurueck]').addEventListener('click', () => { log('event_form_back', { step_name: SCHRITTE[st.schritt] }); zeige(Math.max(0, st.schritt - 1)); });

  /* Absenden: im Prototyp simuliert */
  const senden = () => {
    if (flow.website.value || Date.now() - startZeit < 4000) { log('spam_blocked'); }
    const fit = score();
    const event_id = 'lc-' + Date.now().toString(36) + '-' + Math.random().toString(36).slice(2,7);
    log('generate_lead', { event_id, gruppe: st.a.gaeste, aufbau: st.a.aufbau, fit });
    stufe('lead');
    const deal = {
      postfach: '[BERLINER ADRESSE FEHLT]', crm_stufe: 'Neu', bewertung: fit, vorgang_id: 'v-' + event_id.slice(3),
      gaeste: st.a.gaeste, rolle: st.a.wer, anlass: st.a.anlass, aufbau: st.a.aufbau,
      monat: st.a.monat, tageszeit: st.a.zeit || null, rueckruf: !!st.a.rueckruf,
      eroeffnungsquartal: ['frueh','2027-02','2027-03','2027-04'].includes(st.a.monat),
      motiv, utm_source: params.get('utm_source') || 'meta',
      fbc: params.get('fbclid') ? 'fb.1.' + Date.now() + '.' + params.get('fbclid') : '(aus Cookie _fbc, nur mit Einwilligung)',
      event_id, einwilligung_werbung: '(Status aus Usercentrics)',
      aufgabe: 'Antwort bis ' + new Date(Date.now() + 864e5).toLocaleDateString('de-DE') + (st.a.rueckruf ? ' · Anruf' : '')
    };
    $('[data-deal]').textContent = JSON.stringify(deal, null, 2);
    $('[data-capi]').textContent = JSON.stringify({ event_name:'Lead', event_id, action_source:'website', user_data:{ em:'sha256(…)', ph: st.a.tel ? 'sha256(…)' : null, fbc: deal.fbc }, custom_data:{ gaeste: st.a.gaeste, bewertung: fit }, spaeter:['Qualifiziert (pflegt das Büro)','Gebucht mit Wert (pflegt das Büro)'] }, null, 2);
    $('[data-danke-anruf]').hidden = !st.a.rueckruf;
    $('[data-danke-agentur]').hidden = st.a.wer !== 'agentur';
    zeige(SCHRITTE.length);
    sessionStorage.removeItem(KEY);
  };

  /* Einstiege: Gästezahl im Hero, Monat im Eröffnungskalender, Anlass in den Formaten */
  $('#einstieg').addEventListener('change', e => {
    start(); st.a.gaeste = e.target.value; save(); karte();
    log('event_cta_click', { position:'hero', gruppe: e.target.value });
    log('event_form_step_complete', { step_name:'gaeste', step_index:1, gruppe: e.target.value });
    zeige(ersteOffene(), false); zumPlaner();
  });
  $$('[data-monat]').forEach(b => b.addEventListener('click', () => {
    start(); st.a.monat = b.dataset.monat; save(); karte();
    log('event_cta_click', { position:'eroeffnung', monat: b.dataset.monat });
    zeige(ersteOffene(), false); zumPlaner();
  }));
  $$('[data-anlass]').forEach(b => b.addEventListener('click', () => {
    start(); st.a.anlass = b.dataset.anlass; st.a.aufbau = null; aufbauOptionen(); save(); karte();
    log('event_cta_click', { position:'formate', anlass: b.dataset.anlass });
    zeige(ersteOffene(), false); zumPlaner();
  }));
  $$('[data-cta]').forEach(a => a.addEventListener('click', () => log('event_cta_click', { position:a.dataset.cta })));

  /* Mobile Leiste */
  const leiste = $('[data-leiste]');
  new IntersectionObserver(([e]) => leiste.classList.toggle('zeigen', !e.isIntersecting && e.boundingClientRect.top < 0), {}).observe($('#einstieg'));
  new IntersectionObserver(([e]) => { if (e.isIntersecting) leiste.classList.remove('zeigen'); }, {}).observe($('#planer'));

  /* Datenebene */
  const rp = $('#roentgen');
  $('[data-roentgen-auf]').addEventListener('click', () => rp.classList.add('offen'));
  $('[data-roentgen-zu]').addEventListener('click', () => rp.classList.remove('offen'));
  $('[data-luecken]').addEventListener('click', e => { e.preventDefault(); document.body.classList.toggle('ohne-luecken'); });

  zeige(st.schritt > SCHRITTE.length - 1 ? 0 : st.schritt, false); karte();
  log('page_view', { motiv });
})();
</script>
</body>
</html>
