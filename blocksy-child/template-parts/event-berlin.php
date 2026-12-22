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
<html lang="de" class="ohne-js">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Firmenevents in Berlin: neues Haus ab 11.02.2027 | La Cocina Berlin</title>
<meta name="description" content="La Cocina eröffnet am 11. Februar 2027 in Berlin-Friedrichshain. Firmenevents, bei denen das ganze Team kocht. Jetzt Termin in der ersten Saison anfragen.">
<script>document.documentElement.className="js"</script>
<style>@font-face{font-family:'Montserrat';font-style:normal;font-weight:100 900;font-display:swap;src:url(<?php echo esc_url( $hu_base . '/fonts/Montserrat-var-latin.woff2' ); ?>) format('woff2')}@font-face{font-family:'Cormorant Garamond';font-style:italic;font-weight:400 600;font-display:swap;src:url(<?php echo esc_url( $hu_base . '/fonts/CormorantGaramond-Italic-latin.woff2' ); ?>) format('woff2')}</style>
<style>
:root{
  color-scheme: light;
  --nacht:#0e0d0c; --kohle:#181614; --linie:#34302b;
  --papier:#f6f2eb; --creme:#ece5d8; --karton:#fbf8f2;
  --tinte:#15130f; --stein:#6a635a; --nebel:#b8b0a4;
  --rot:#C91B17; --rot-d:#a01411;
  --s1:.5rem; --s2:1rem; --s3:1.5rem; --s4:2.5rem; --s5:4rem; --s6:6.5rem;
  --aus:cubic-bezier(.22,1,.36,1);
  --serif:"Cormorant Garamond","Cormorant",Georgia,serif;
}
*{box-sizing:border-box;margin:0}
html,body{overflow-x:clip}
html{scroll-behavior:smooth;-webkit-text-size-adjust:100%}
body{font-family:Montserrat,system-ui,sans-serif;font-size:1.0625rem;line-height:1.65;color:var(--tinte);background:var(--nacht);font-weight:400}
img{display:block;max-width:100%}
a{color:inherit}
[hidden]{display:none!important}
.wrap{width:min(100% - 2.75rem, 78rem);margin-inline:auto}
:focus-visible{outline:2px solid var(--rot);outline-offset:4px}
.dunkel :focus-visible{outline-color:var(--papier)}

/* Schrift: Montserrat trägt, Serife setzt den Akzent */
h1,h2,h3{font-weight:600;line-height:1.02;letter-spacing:-.035em;text-wrap:balance}
h1{font-size:clamp(3.4rem,10.5vw,9.25rem);font-weight:800;text-transform:uppercase;letter-spacing:-.05em;line-height:.9}
h2{font-size:clamp(2.1rem,4.6vw,3.9rem)}
h3{font-size:clamp(1.2rem,1.9vw,1.5rem);letter-spacing:-.02em;line-height:1.15}
em,.serif{font-family:var(--serif);font-style:italic;font-weight:500;letter-spacing:-.01em}
h1 em{text-transform:none;font-size:1.13em;letter-spacing:-.02em;font-weight:500}
h2 em{font-size:1.14em}
.punkt{color:var(--rot);font-family:Montserrat,sans-serif;font-style:normal;font-weight:800}
.label{display:flex;align-items:center;gap:.9rem;font-size:.72rem;font-weight:600;letter-spacing:.26em;text-transform:uppercase}
.label::before{content:"";width:2.2rem;height:1px;background:var(--rot);flex:none}
p{text-wrap:pretty}
.lauf{max-width:35rem}
.gross{font-size:clamp(1.1rem,1.6vw,1.3rem);line-height:1.55}

/* Knöpfe: ruhig, das Rot bleibt dem Punkt und dem Hover */
.knopf{display:inline-flex;align-items:center;gap:.8rem;min-height:3.4rem;padding:0 1.8rem;border:1px solid var(--tinte);background:var(--tinte);color:var(--papier);font:600 .76rem/1 Montserrat,sans-serif;letter-spacing:.2em;text-transform:uppercase;text-decoration:none;cursor:pointer;transition:background .2s ease,border-color .2s ease,color .2s ease}
.knopf:hover{background:var(--rot);border-color:var(--rot);color:#fff}
.knopf .pfeil{transition:transform .25s var(--aus)}
.knopf:hover .pfeil{transform:translateX(5px)}
.dunkel .knopf{background:var(--papier);border-color:var(--papier);color:var(--tinte)}
.dunkel .knopf:hover{background:var(--rot);border-color:var(--rot);color:#fff}
.knopf.linie,.dunkel .knopf.linie{background:none;border-color:currentColor;color:inherit}
.knopf.linie:hover,.dunkel .knopf.linie:hover{background:var(--rot);border-color:var(--rot);color:#fff}

/* Offene Angaben */
.luecke{background:#fff1b8;color:#3d2e00;padding:.05em .45em;font:600 .86em/1.5 Montserrat,sans-serif;letter-spacing:0;text-transform:none;font-style:normal;box-shadow:inset 0 -1px 0 #b8930a}
.ohne-luecken .luecke{background:none;box-shadow:none;color:inherit;padding:0;font:inherit}

/* Kopf */
.kopf{position:absolute;inset:0 0 auto 0;z-index:5;color:var(--papier)}
.kopf .wrap{display:flex;align-items:center;justify-content:space-between;gap:1rem;padding-block:1.6rem}
.marke{display:grid;line-height:.9;text-decoration:none;text-transform:uppercase}
.marke b{font-weight:800;font-size:1.2rem;letter-spacing:-.01em}
.marke span{font-weight:400;font-size:.98rem;letter-spacing:.06em}
.kopf nav{display:flex;align-items:center;gap:1.8rem;font-size:.7rem;font-weight:500;letter-spacing:.24em;text-transform:uppercase}
.kopf nav span{display:none}
.kopf .knopf{min-height:2.75rem;padding:0 1.2rem}
@media(min-width:48rem){.kopf nav span{display:inline}}

/* Hero */
.hero{position:relative;min-height:100svh;display:grid;align-items:end;color:var(--papier);background:var(--nacht);overflow:hidden;isolation:isolate}
.hero-bild{position:absolute;inset:0;z-index:-2}
.hero-bild img{width:100%;height:100%;object-fit:cover;object-position:62% 28%;animation:atmen 18s var(--aus) both}
@keyframes atmen{from{transform:scale(1.06)}to{transform:scale(1)}}
.hero::before{content:"";position:absolute;inset:0;z-index:-1;background:linear-gradient(180deg,rgba(14,13,12,.62) 0%,rgba(14,13,12,.3) 28%,rgba(14,13,12,.86) 68%,var(--nacht) 100%)}
.hero-inhalt{padding-block:8rem var(--s5)}
.hero h1{margin:var(--s3) 0 var(--s3)}
.hero .sub{font-size:clamp(1.1rem,1.7vw,1.4rem);line-height:1.5;max-width:31rem;font-weight:300}
.sterne{display:inline-flex;align-items:center;gap:.7rem;margin-top:var(--s3);font-size:.82rem;letter-spacing:.04em;text-decoration:none;border-bottom:1px solid rgba(246,242,235,.35);padding-bottom:.35rem}
.sterne i{font-style:normal;color:#e8b64c;letter-spacing:.12em}
.einstieg{margin-top:var(--s4);border-top:1px solid rgba(246,242,235,.25);padding-top:var(--s3);max-width:44rem}
.einstieg h2{font:600 .74rem/1.4 Montserrat,sans-serif;letter-spacing:.24em;text-transform:uppercase;margin-bottom:var(--s2)}
.einstieg small{display:block;margin-top:var(--s2);font-size:.8rem;color:var(--nebel)}
@media(min-width:62rem){
  .hero::before{background:linear-gradient(90deg,var(--nacht) 0%,rgba(14,13,12,.94) 30%,rgba(14,13,12,.55) 52%,rgba(14,13,12,.05) 80%),linear-gradient(180deg,rgba(14,13,12,.55) 0,transparent 24%,transparent 70%,rgba(14,13,12,.7) 100%)}
}

/* Auswahl */
.chips{display:flex;flex-wrap:wrap;gap:.55rem}
.chip{position:relative;cursor:pointer}
.chip input{position:absolute;opacity:0;inset:0;cursor:pointer}
.chip>span{display:grid;align-content:center;min-height:3rem;padding:.5rem 1.15rem;border:1px solid currentColor;font-weight:500;font-size:.95rem;transition:background .18s ease,color .18s ease,border-color .18s ease}
.chip b{font-weight:600}
.chip small{display:block;font-size:.8rem;line-height:1.4;opacity:.72;margin-top:.15rem;font-weight:400}
.chip:hover>span{border-color:var(--rot)}
.chip input:checked+span{background:var(--papier);border-color:var(--papier);color:var(--tinte)}
.chip input:focus-visible+span{outline:2px solid var(--papier);outline-offset:3px}
.dunkel .chip>span{border-color:rgba(246,242,235,.4)}
.dunkel .chip:hover>span{border-color:var(--papier)}
.chips.karten{display:grid;gap:.6rem}
@media(min-width:40rem){.chips.karten{grid-template-columns:repeat(2,1fr)}}
.chips.karten .chip>span{min-height:4.6rem;padding:.9rem 1.15rem}

/* Schmale Zeile zur Eröffnung */
.band{background:var(--nacht);color:var(--papier);border-top:1px solid var(--linie);border-bottom:1px solid var(--linie)}
.band .wrap{display:flex;flex-wrap:wrap;align-items:baseline;justify-content:space-between;gap:.5rem 2rem;padding-block:1.15rem;font-size:.72rem;font-weight:500;letter-spacing:.22em;text-transform:uppercase}
.band .tage{font-family:var(--serif);font-style:italic;font-size:1.9rem;letter-spacing:0;text-transform:none;margin-right:.5rem;line-height:1}
.band a{text-underline-offset:5px;text-decoration-color:var(--rot)}

/* Abschnitte */
.abschnitt{padding-block:clamp(4.5rem,10vw,8.5rem)}
.hell{background:var(--papier)}
.creme{background:var(--creme)}
.dunkel{background:var(--nacht);color:var(--papier)}
.dunkel .leise{color:var(--nebel)}
.leise{color:var(--stein)}
.kopfzeile{display:grid;gap:var(--s3);margin-bottom:var(--s5)}
.kopfzeile h2{margin-top:var(--s3)}
.kopfzeile p.lauf{align-self:end}
@media(min-width:62rem){.kopfzeile{grid-template-columns:1.2fr .8fr;gap:var(--s6)}}

/* Warum */
.drei{display:grid;gap:var(--s4)}
@media(min-width:54rem){.drei{grid-template-columns:repeat(3,1fr);gap:var(--s5)}}
.drei>div{border-top:1px solid var(--tinte);padding-top:var(--s3)}
.dunkel .drei>div{border-color:var(--linie)}
.drei .nr{font-family:var(--serif);font-style:italic;font-size:1.6rem;color:var(--rot);display:block;margin-bottom:var(--s2);line-height:1}
.drei h3{margin-bottom:.7rem}
.drei p{font-size:.98rem;color:var(--stein)}

/* Anlässe als Liste */
.formate{border-top:1px solid var(--linie)}
.format{appearance:none;border:0;border-bottom:1px solid var(--linie);background:none;color:inherit;font:inherit;text-align:left;width:100%;cursor:pointer;display:grid;grid-template-columns:3rem 1fr auto;gap:var(--s2);align-items:baseline;padding:1.6rem 0;transition:padding .35s var(--aus),background .2s ease}
.format .nr{font-family:var(--serif);font-style:italic;font-size:1.5rem;color:var(--rot)}
.format h3{font-size:clamp(1.7rem,3.6vw,3rem);font-weight:600;letter-spacing:-.035em}
.format p{color:var(--nebel);font-size:.98rem;max-width:34rem;margin-top:.5rem}
.format .mehr{font-size:.7rem;font-weight:600;letter-spacing:.22em;text-transform:uppercase;white-space:nowrap;opacity:.55;transition:opacity .2s ease,transform .3s var(--aus)}
.format:hover{padding-left:1rem}
.format:hover .mehr{opacity:1;transform:translateX(4px);color:var(--papier)}
@media(min-width:62rem){.format{grid-template-columns:5rem 1fr 1fr auto;gap:var(--s4)}.format p{margin:0}}
@media(max-width:39.99rem){.format .mehr{display:none}}

/* Ablauf */
.ablauf{counter-reset:a;display:grid;gap:var(--s4)}
.ablauf li{list-style:none;counter-increment:a;border-top:1px solid var(--tinte);padding-top:var(--s3)}
.ablauf li::before{content:"0" counter(a);font-family:var(--serif);font-style:italic;font-size:1.5rem;color:var(--rot);display:block;margin-bottom:var(--s2);line-height:1}
.ablauf h3{margin-bottom:.6rem}
.ablauf p{color:var(--stein);font-size:.98rem}
@media(min-width:54rem){.ablauf{grid-template-columns:repeat(4,1fr)}}

/* Haus */
.zahlen{display:grid;grid-template-columns:repeat(2,1fr);gap:var(--s4) var(--s3)}
@media(min-width:62rem){.zahlen{grid-template-columns:repeat(4,1fr)}}
.zahl b{display:block;font-family:var(--serif);font-style:italic;font-weight:500;font-size:clamp(3.6rem,8vw,6.8rem);line-height:.85;letter-spacing:-.02em}
.zahl span{display:block;margin-top:1rem;font-size:.9rem;max-width:13rem;border-top:1px solid var(--linie);padding-top:.8rem;color:var(--nebel)}
.bildband{display:grid;gap:.75rem;margin-top:var(--s5)}
.bildband img{width:100%;height:100%;object-fit:cover;aspect-ratio:16/10}
@media(min-width:48rem){.bildband{grid-template-columns:1.45fr 1fr}}
.klein{font-size:.82rem;color:var(--stein);margin-top:var(--s2)}

/* Bewertungen */
.wertung{display:grid;gap:var(--s4)}
@media(min-width:62rem){.wertung{grid-template-columns:.8fr 1.2fr;gap:var(--s6);align-items:start}}
.note-gross{font-family:var(--serif);font-style:italic;font-weight:500;font-size:clamp(5rem,12vw,9rem);line-height:.8;letter-spacing:-.03em}
.gold{color:#b8860b;letter-spacing:.2em;font-size:1.1rem;margin:var(--s2) 0 .4rem}
.haeuser{margin-top:var(--s3);border-top:1px solid var(--tinte)}
.haeuser div{display:flex;justify-content:space-between;gap:1rem;padding:.75rem 0;border-bottom:1px solid #cfc7b8;font-size:.92rem}
.haeuser b{font-weight:600}
.stimmen{display:grid;gap:var(--s3)}
.stimme{background:var(--karton);padding:var(--s4) var(--s3) var(--s3);position:relative;border-top:2px solid var(--tinte)}
.stimme blockquote{font-family:var(--serif);font-style:italic;font-size:clamp(1.3rem,2.1vw,1.65rem);line-height:1.35;letter-spacing:-.005em}
.stimme footer{margin-top:var(--s3);display:flex;justify-content:space-between;gap:1rem;font-size:.72rem;letter-spacing:.16em;text-transform:uppercase;color:var(--stein);background:none;padding:0}
.stimme footer span:first-child{color:#b8860b;letter-spacing:.18em}

/* Erste Saison */
.monate{display:grid;grid-template-columns:repeat(2,1fr);border-top:1px solid var(--linie);border-left:1px solid var(--linie);margin-top:var(--s4)}
.monat{appearance:none;background:none;color:inherit;border:0;border-right:1px solid var(--linie);border-bottom:1px solid var(--linie);padding:1.3rem 1.1rem 1.2rem;text-align:left;font:inherit;cursor:pointer;display:grid;gap:.5rem;min-height:8rem;align-content:space-between;transition:background .2s ease,color .2s ease}
.monat:hover{background:var(--papier);color:var(--tinte)}
.monat b{font-family:var(--serif);font-style:italic;font-weight:500;font-size:2.1rem;line-height:1}
.monat small{font-size:.66rem;font-weight:600;letter-spacing:.2em;text-transform:uppercase;opacity:.7}
.monat .status{font-size:.74rem;opacity:.75}
.monat.erster small{color:var(--rot);opacity:1}
@media(min-width:48rem){.monate{grid-template-columns:repeat(3,1fr)}}
@media(min-width:75rem){.monate{grid-template-columns:repeat(6,1fr)}}

/* Planer */
.planer{background:var(--nacht);color:var(--papier);padding-block:clamp(4.5rem,10vw,8rem);scroll-margin-top:1rem;border-top:1px solid var(--linie)}
.planer-gitter{display:grid;gap:var(--s5)}
@media(min-width:66rem){.planer-gitter{grid-template-columns:1.25fr .75fr;gap:var(--s6);align-items:start}}
.satz{font-size:clamp(1.55rem,3.3vw,2.7rem);font-weight:500;line-height:1.35;letter-spacing:-.03em;margin:var(--s3) 0 var(--s4);text-wrap:balance}
.satz button{appearance:none;background:none;border:0;border-bottom:1px dashed rgba(246,242,235,.5);color:var(--nebel);font:inherit;cursor:pointer;padding:0 .08em;transition:color .2s ease,border-color .2s ease}
.satz .zus{white-space:nowrap}
.satz button:hover{color:var(--papier);border-color:var(--papier)}
.satz button.voll{font-family:var(--serif);font-style:italic;font-size:1.14em;letter-spacing:-.01em;color:var(--papier);border-bottom:1px solid var(--rot)}
.satz button.neu{animation:neu .7s var(--aus)}
.satz button.dran{color:var(--papier);border-bottom:2px solid var(--rot)}
@keyframes neu{from{opacity:.2;transform:translateY(6px)}to{opacity:1;transform:none}}
.fortschritt{display:grid;grid-template-columns:repeat(5,1fr);gap:6px;margin-bottom:var(--s4)}
.fortschritt i{height:2px;background:var(--linie);position:relative;overflow:hidden}
.fortschritt i::after{content:"";position:absolute;inset:0;background:var(--papier);transform:scaleX(0);transform-origin:left;transition:transform .5s var(--aus)}
.fortschritt i.an::after{transform:scaleX(1)}
.hp{position:absolute;left:-999rem}
fieldset{border:0;padding:0;min-width:0}
.schritt{display:none}
.schritt.aktiv{display:block;animation:rein .4s var(--aus)}
@keyframes rein{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:none}}
.schritt legend{padding:0;width:100%}
.schritt h3{font-size:clamp(1.25rem,2.1vw,1.6rem);outline:0;font-weight:600}
.schritt .unter{margin:.5rem 0 var(--s3);color:var(--nebel);max-width:34rem;font-size:.98rem}
.zaehler{font-size:.68rem;font-weight:600;letter-spacing:.24em;text-transform:uppercase;color:var(--nebel);margin-bottom:.7rem;display:block}
.unterfrage{margin-top:var(--s3);padding-top:var(--s3);border-top:1px solid var(--linie)}
.unterfrage p{font-weight:600;font-size:.7rem;letter-spacing:.2em;text-transform:uppercase;margin-bottom:.8rem;color:var(--nebel)}
.hinweis-box{margin-top:var(--s3);padding:1rem 1.2rem;border-left:2px solid var(--rot);background:var(--kohle);font-size:.95rem}
.felder{display:grid;gap:var(--s3) var(--s3)}
@media(min-width:40rem){.felder{grid-template-columns:1fr 1fr}.feld.breit{grid-column:1/-1}}
.feld label{display:block;font-weight:600;font-size:.68rem;letter-spacing:.2em;text-transform:uppercase;margin-bottom:.3rem;color:var(--nebel)}
.feld input:not([type=checkbox]),.feld textarea{width:100%;min-height:3rem;padding:.6rem 0;border:0;border-bottom:1px solid rgba(246,242,235,.45);border-radius:0;background:none;font:400 1.1rem Montserrat,sans-serif;color:var(--papier);transition:border-color .2s ease}
.feld textarea{border:1px solid rgba(246,242,235,.3);padding:.8rem 1rem;margin-top:.3rem}
.feld input:focus-visible,.feld textarea:focus-visible{outline:0;border-color:var(--papier);box-shadow:0 1px 0 var(--papier)}
.feld[data-fehler] input{border-color:#ff8f8a}
.feld[data-fehler]::after{content:attr(data-fehler);display:block;margin-top:.4rem;color:#ff8f8a;font-weight:500;font-size:.85rem}
.feld .check{display:flex;gap:.8rem;align-items:flex-start;font-weight:400;font-size:.92rem;letter-spacing:0;text-transform:none;cursor:pointer;color:var(--papier)}
.feld .check input{width:1.25rem;height:1.25rem;flex:none;margin-top:.2rem;accent-color:var(--rot)}
.planer .klein{color:var(--nebel)}
.navi{display:flex;justify-content:space-between;align-items:center;gap:1rem;margin-top:var(--s4)}
.zurueck{background:none;border:0;color:var(--nebel);font:600 .7rem Montserrat,sans-serif;letter-spacing:.2em;text-transform:uppercase;cursor:pointer;min-height:2.75rem;padding:0 .2rem}
.zurueck:hover{color:var(--papier)}
.danke h3{font-size:clamp(1.8rem,3.4vw,2.8rem)}
.danke ol{margin:var(--s2) 0 var(--s3);padding-left:1.3rem;display:grid;gap:.6rem;color:var(--nebel)}
.danke ol li::marker{font-family:var(--serif);font-style:italic;color:var(--rot)}
.danke-plan{margin:0 0 var(--s2);color:var(--papier)}
.danke .reihe{display:flex;flex-wrap:wrap;gap:.8rem;align-items:center}

/* Tischkarte: das eigene Element */
.tisch{perspective:1200px}
@media(min-width:66rem){.tisch{position:sticky;top:2rem}}
.tischkarte{background:var(--karton);color:var(--tinte);padding:2.6rem 2rem 2rem;text-align:center;position:relative;box-shadow:0 1px 0 #fff inset,0 30px 60px -30px rgba(0,0,0,.8),0 2px 6px rgba(0,0,0,.4);transform:rotate(-1.2deg);transition:transform .6s var(--aus)}
.tischkarte::before{content:"";position:absolute;inset:.7rem;border:1px solid #d9cfbd;pointer-events:none}
.tischkarte.fertig{transform:rotate(0)}
.tk-marke{font-size:.62rem;font-weight:600;letter-spacing:.3em;text-transform:uppercase;color:var(--stein)}
.tk-res{font-size:.66rem;font-weight:600;letter-spacing:.3em;text-transform:uppercase;margin-top:2.2rem;color:var(--rot)}
.tk-firma{font-family:var(--serif);font-style:italic;font-weight:500;font-size:clamp(2rem,3.4vw,2.9rem);line-height:1.05;margin:.6rem 0 1.4rem;overflow-wrap:anywhere}
.tk-firma.leer{color:#b9ae9c}
.tk-linie{width:2.5rem;height:1px;background:var(--tinte);margin:0 auto 1.2rem}
.tk-zeile{font-size:.9rem;line-height:1.7;min-height:3.2rem}
.tk-name{font-size:.78rem;color:var(--stein);min-height:1.2rem;margin-top:.4rem}
.tk-fuss{margin-top:1.8rem;font-size:.6rem;font-weight:600;letter-spacing:.24em;text-transform:uppercase;color:var(--stein)}
.tisch-hinweis{margin-top:var(--s3);font-size:.82rem;color:var(--nebel);text-align:center}

/* Preis + Fragen */
.zwei{display:grid;gap:var(--s5)}
@media(min-width:62rem){.zwei{grid-template-columns:.85fr 1.15fr;gap:var(--s6)}}
details{border-bottom:1px solid #cfc7b8}
details:first-of-type{border-top:1px solid var(--tinte)}
summary{cursor:pointer;list-style:none;padding:1.35rem 3rem 1.35rem 0;font-weight:600;font-size:1.05rem;letter-spacing:-.015em;position:relative}
summary::-webkit-details-marker{display:none}
summary::after{content:"+";position:absolute;right:.3rem;top:.95rem;font-size:1.6rem;font-weight:300;color:var(--rot);transition:transform .25s var(--aus)}
details[open] summary::after{transform:rotate(45deg)}
details p{padding:0 0 1.5rem;color:var(--stein);max-width:38rem}
.sanft{margin-top:var(--s4);padding:var(--s3);background:var(--karton);border-top:2px solid var(--tinte)}
.sanft h3{margin-bottom:.5rem}
.sanft p{font-size:.95rem;color:var(--stein)}
.sanft form{display:flex;flex-wrap:wrap;gap:.6rem;margin-top:var(--s2)}
.sanft input{flex:1 1 14rem;min-height:3.4rem;padding:0 1rem;border:1px solid var(--tinte);border-radius:0;background:#fff;font:inherit}

/* Abschluss */
.schluss{background:var(--nacht);color:var(--papier);padding-block:clamp(5rem,12vw,9rem);text-align:center;border-top:1px solid var(--linie)}
.schluss h2{font-size:clamp(2.6rem,7vw,6rem);margin-bottom:var(--s3)}
.schluss p{max-width:30rem;margin:0 auto var(--s4);color:var(--nebel)}
footer{background:var(--nacht);color:var(--nebel);padding-block:var(--s4);font-size:.8rem;border-top:1px solid var(--linie)}
footer .wrap{display:flex;flex-wrap:wrap;gap:1rem 2rem;justify-content:space-between}
footer a{text-underline-offset:4px}

/* Mobile Leiste */
.leiste{position:fixed;inset:auto 0 0 0;z-index:20;background:var(--nacht);border-top:1px solid var(--linie);padding:.7rem 1.1rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;color:var(--papier);font-size:.7rem;font-weight:600;letter-spacing:.14em;text-transform:uppercase;transform:translateY(110%);transition:transform .35s var(--aus)}
.leiste.zeigen{transform:none}
.leiste .knopf{min-height:2.75rem;padding:0 1.1rem;background:var(--papier);border-color:var(--papier);color:var(--tinte)}
@media(min-width:62rem){.leiste{display:none}}

/* Einblenden beim Scrollen */
.js .auf{opacity:0;transform:translateY(18px);transition:opacity .8s var(--aus),transform .8s var(--aus)}
.js .auf.da{opacity:1;transform:none}

@media(max-width:40rem){.label .tr{display:none}.label .z2{display:block}}
.fuss-wertung{display:flex;align-items:center;justify-content:flex-start!important;flex-wrap:nowrap!important;gap:clamp(1.2rem,3vw,2.5rem);text-decoration:none;color:var(--papier);padding-bottom:var(--s4);margin-bottom:var(--s4);border-bottom:1px solid var(--linie)}
.fw-note{font-family:var(--serif);font-style:italic;font-weight:500;font-size:clamp(4.5rem,11vw,8rem);line-height:.8;letter-spacing:-.03em}
.fw-text{display:grid;gap:.45rem}
footer{padding-bottom:6rem}
@media(max-width:40rem){.fuss-wertung{flex-direction:column;align-items:flex-start}}
.fw-text i{font-style:normal;color:#e8b64c;letter-spacing:.2em;font-size:1rem}
.fw-text b{font-weight:600;font-size:clamp(1.15rem,2.4vw,1.9rem);letter-spacing:-.02em;line-height:1.15;color:var(--papier)}
.fw-text small{font-size:.68rem;letter-spacing:.18em;text-transform:uppercase;color:var(--nebel)}
.fuss-wertung:hover b{text-decoration:underline;text-decoration-color:var(--rot);text-underline-offset:6px}
/* Datenebene (nur Entwurf) */
#roentgen{position:fixed;inset:0 0 0 auto;width:min(27rem,100%);z-index:40;background:#0a0908;color:#e9e4da;border-left:1px solid var(--rot);transform:translateX(102%);transition:transform .4s var(--aus);overflow:auto;padding:1.6rem;font-size:.85rem}
#roentgen.offen{transform:none}
#roentgen h4{font-weight:600;text-transform:uppercase;letter-spacing:.2em;font-size:.66rem;margin:1.6rem 0 .6rem;color:#fff}
#roentgen .zu{float:right;background:none;border:1px solid #fff;color:#fff;font:600 .62rem Montserrat;letter-spacing:.16em;text-transform:uppercase;padding:.45rem .7rem;cursor:pointer}
.stufen{display:grid;gap:3px}
.stufe{padding:.6rem .8rem;background:#161412;border-left:2px solid #3a352f;display:flex;justify-content:space-between;gap:1rem}
.stufe.erreicht{border-left-color:var(--rot);background:#1f1512;color:#fff}
.stufe small{color:#9a938a}
#roentgen pre{background:#000;border:1px solid #2c2823;padding:.8rem;overflow:auto;font:.72rem/1.5 ui-monospace,Menlo,monospace;white-space:pre-wrap;color:#cfe3cf}
#roentgen [data-log] div{padding:.3rem 0;border-bottom:1px solid #1e1b18;font:.72rem/1.4 ui-monospace,Menlo,monospace;word-break:break-word}
#roentgen [data-log] b{color:#ff8b87}
.note{font-family:var(--serif);font-style:italic;font-size:3rem;color:#fff;line-height:1}
#roentgen ul{list-style:none;padding:0;margin:.5rem 0 0}
#roentgen li.ja{color:#9fd49f}#roentgen li.nein{color:#8b857c}

@media (prefers-reduced-motion: reduce){*,*::before,*::after{animation:none!important;transition:none!important}html{scroll-behavior:auto}.auf{opacity:1;transform:none}}

/* Assistent (Attrappe im Entwurf) */
.as-knopf{position:fixed;right:1.25rem;bottom:1.25rem;z-index:25;display:flex;align-items:center;gap:.7rem;min-height:3.25rem;padding:0 1.15rem 0 .95rem;background:var(--papier);color:var(--tinte);border:1px solid var(--tinte);font:600 .68rem Montserrat,sans-serif;letter-spacing:.18em;text-transform:uppercase;cursor:pointer;box-shadow:0 1px 0 rgba(0,0,0,.2),0 12px 30px -12px rgba(0,0,0,.55);transition:transform .2s var(--aus)}
.as-knopf:hover{transform:translateY(-2px)}
.as-knopf i{width:.55rem;height:.55rem;border-radius:50%;background:var(--rot);display:block}
#assistent{position:fixed;right:1.25rem;bottom:5.25rem;z-index:26;width:min(24rem,calc(100% - 2.5rem));max-height:min(34rem,calc(100dvh - 7rem));display:flex;flex-direction:column;background:var(--karton);color:var(--tinte);border:1px solid var(--tinte);box-shadow:0 30px 60px -20px rgba(0,0,0,.6);opacity:0;visibility:hidden;transform:translateY(12px);transition:opacity .25s var(--aus),transform .25s var(--aus),visibility 0s .25s}
#assistent.offen{opacity:1;visibility:visible;transform:none;transition:opacity .25s var(--aus),transform .25s var(--aus)}
.as-kopf{display:flex;justify-content:space-between;align-items:flex-start;gap:1rem;padding:1.1rem 1.2rem;border-bottom:1px solid #d9d1c2}
.as-kopf strong{display:block;font-family:var(--serif);font-style:italic;font-weight:500;font-size:1.55rem;line-height:1.1}
.as-kopf small{display:block;margin-top:.3rem;font-size:.62rem;letter-spacing:.16em;text-transform:uppercase;color:var(--stein)}
.as-kopf button{background:none;border:0;font:600 .62rem Montserrat,sans-serif;letter-spacing:.16em;text-transform:uppercase;cursor:pointer;min-height:2.75rem;padding:0 .2rem;color:var(--tinte)}
.as-verlauf{flex:1;overflow:auto;padding:1.1rem 1.2rem;display:grid;gap:.7rem;align-content:start;font-size:.92rem;line-height:1.5}
.as-er,.as-ich{max-width:88%;padding:.7rem .9rem}
.as-er{background:#fff;border-left:2px solid var(--rot);justify-self:start}
.as-ich{background:var(--tinte);color:var(--papier);justify-self:end}
.as-er a{font-weight:600;text-underline-offset:3px}
.as-fragen{display:flex;flex-wrap:wrap;gap:.4rem;padding:0 1.2rem .9rem}
.as-fragen button{background:none;border:1px solid #cfc7b8;font:500 .78rem Montserrat,sans-serif;padding:.5rem .7rem;cursor:pointer;color:var(--tinte);min-height:2.4rem;transition:border-color .15s}
.as-fragen button:hover{border-color:var(--tinte)}
.as-form{display:flex;border-top:1px solid var(--tinte)}
.as-form input{flex:1;min-width:0;border:0;background:#fff;padding:0 1rem;min-height:3.25rem;font:inherit;font-size:1rem;border-radius:0}
.as-form button{border:0;background:var(--tinte);color:var(--papier);font:600 .66rem Montserrat,sans-serif;letter-spacing:.16em;text-transform:uppercase;padding:0 1.1rem;cursor:pointer}
.as-form button:hover{background:var(--rot)}

/* ===== Feinschliff 21.12. ===== */
:root{--rot-hell:#ef5b52}
.unsichtbar{position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%);white-space:nowrap}
@media(max-width:47.99rem){.nur-breit{display:none}}
[id]{scroll-margin-top:5rem}
#oben,#planer{scroll-margin-top:0}
.kopfzeile h2{margin-top:var(--s3)}

/* Offene Angaben: kleine Marke, Text auf Klick */
.luecke{border:0;cursor:pointer;display:inline;font-size:.72rem;line-height:1.7;padding:.1em .55em;text-align:left;vertical-align:.08em;box-decoration-break:clone;-webkit-box-decoration-break:clone}
.luecke+.luecke{margin-left:.35rem}
.luecke .lt{display:none}
.luecke[aria-expanded=true] .lt,.alle-luecken .luecke .lt{display:inline}

/* Hero: Gesichter bleiben frei */
.kopf.dunkel{background:none}
.hero h1{font-size:clamp(3.4rem,6.5vw,6.9rem)}
.hero-bild img{object-position:0 30%}
.sterne{border-bottom:0;padding-bottom:0}
.sterne:hover b{text-decoration:underline;text-underline-offset:4px}
.hero-inhalt{padding-block:8rem var(--s4)}
.einstieg .chips{gap:.5rem}
button.chip{appearance:none;background:none;border:0;padding:0;font:inherit;color:inherit;text-align:center}
button.chip[aria-pressed=true]>span{background:var(--papier);border-color:var(--papier);color:var(--tinte)}
.dunkel .einstieg .chip:hover>span,.einstieg button.chip:hover>span{background:var(--papier);border-color:var(--papier);color:var(--tinte)}
@media(min-width:62rem){
  .hero-bild{left:36%}
  .hero::before{background:linear-gradient(90deg,var(--nacht) 36%,rgba(14,13,12,.72) 48%,rgba(14,13,12,.12) 66%,rgba(14,13,12,0) 80%),linear-gradient(180deg,rgba(14,13,12,.7) 0,transparent 22%,transparent 72%,var(--nacht) 100%)}
  .einstieg{max-width:50rem}
  .einstieg .chip>span{padding-inline:1rem}
}
@media(min-width:48rem) and (max-width:61.99rem){.hero-bild{bottom:34%}.hero::before{background:linear-gradient(180deg,rgba(14,13,12,.6) 0,rgba(14,13,12,.05) 22%,rgba(14,13,12,.35) 42%,var(--nacht) 66%)}}
@media(max-width:47.99rem){
  .hero-bild{bottom:auto;height:25rem}
  .hero-bild img{object-position:50% 0}
  .hero::before{background:linear-gradient(180deg,rgba(14,13,12,.66) 0,rgba(14,13,12,.05) 7rem,rgba(14,13,12,.1) 12rem,rgba(14,13,12,.82) 19rem,var(--nacht) 25rem)}
  .hero-inhalt{padding-block:16rem var(--s3)}
  .hero h1{font-size:clamp(3.1rem,15.2vw,4.6rem);margin:var(--s2) 0}
  .hero .label{font-size:.66rem;letter-spacing:.2em}
  .hero .sub{font-size:1.06rem}
  .sterne{margin-top:var(--s2);font-size:.8rem;letter-spacing:0;gap:.5rem;min-height:2.4rem;padding:0}
  .sterne i{letter-spacing:.04em}
  .einstieg{margin-top:var(--s3);padding-top:1.2rem}
  .einstieg .chips{display:grid;grid-template-columns:repeat(6,1fr)}
  .einstieg .chip{grid-column:span 2}
  .einstieg .chip:nth-child(n+4){grid-column:span 3}
  .einstieg .chip>span{padding-inline:.2rem;min-height:2.9rem}
  .einstieg small{font-size:.72rem;margin-top:.8rem}
}

/* Zeile zur Eröffnung */
.band .tage,.note-gross,.fw-note,.zahl b{font-variant-numeric:lining-nums}
.band .wrap{align-items:center}
.band .tage{color:var(--papier);vertical-align:-.12em}
@media(max-width:47.99rem){.band .wrap{font-size:.62rem;letter-spacing:.1em;white-space:nowrap;flex-wrap:nowrap;gap:1rem}.band a{text-align:right;line-height:1.7}}

/* Warum */
.drei h3{font-size:clamp(1.25rem,1.9vw,1.55rem)}
.drei>div{padding-top:1.35rem}
@media(max-width:53.99rem){.drei{gap:var(--s3)}}

/* Anlässe */
.dunkel .formate{border-color:var(--linie)}
.format{grid-template-columns:1fr auto;grid-template-areas:"h m" "p p";gap:.6rem 1rem;padding:1.7rem 0}
.format h3{grid-area:h;transition:color .2s ease}
.format p{grid-area:p;margin:0}
.format .mehr{grid-area:m;opacity:1;color:var(--nebel);display:inline-flex;align-items:center;gap:.6rem}
.format .pfeil{font-size:1.1rem;transition:transform .3s var(--aus)}
.format:hover{padding-left:0}
.format:hover h3{color:#fff}
.format:hover .mehr{transform:none;color:var(--papier)}
.format:hover .pfeil{transform:translateX(6px)}
.format[aria-pressed=true]{border-bottom-color:var(--rot)}
.format[aria-pressed=true] .mehr{color:var(--rot-hell)}
@media(min-width:62rem){.format{grid-template-columns:1.1fr 1fr 9.5rem;grid-template-areas:"h p m";gap:var(--s4);align-items:center;padding:1.9rem 0}.format .mehr{justify-content:flex-end}}
@media(max-width:39.99rem){.format .mehr{display:inline-flex}.format .mehr [data-wort]{position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%)}}

/* Ablauf als Menükarte */
.menue-gitter{display:grid;gap:var(--s5)}
.menue-gitter>*,.haus-gitter>*,.zwei>*,.wertung>*,.planer-gitter>*{min-width:0}
@media(max-width:47.99rem){.tk-stempel{right:.6rem}}
@media(max-width:22rem){.band .wrap{white-space:normal}.menue-kopf h2,.zwei h2{font-size:1.85rem}.schluss h2{font-size:2.3rem}.menue{padding-inline:1.5rem}}
.menue-kopf h2{margin:var(--s3) 0}
.menue{background:var(--karton);text-align:center;padding:3.4rem 1.8rem 2.8rem;position:relative;box-shadow:0 30px 60px -40px rgba(60,45,20,.55),0 1px 3px rgba(60,45,20,.16)}
.menue::before{content:"";position:absolute;inset:.8rem;border:1px solid #d9cfbd;pointer-events:none}
.menue ol{list-style:none;padding:0;margin:var(--s4) auto 0;max-width:27rem}
.menue li+li{margin-top:1.8rem;padding-top:1.8rem;position:relative}
.menue li+li::before{content:"";position:absolute;top:0;left:50%;width:2.2rem;height:1px;margin-left:-1.1rem;background:var(--rot)}
.gang{display:block;font-size:.66rem;font-weight:600;letter-spacing:.24em;text-transform:uppercase;color:var(--stein)}
.menue h3{font-family:var(--serif);font-style:italic;font-weight:500;font-size:clamp(2.2rem,3.6vw,3rem);letter-spacing:-.01em;margin:.35rem 0 .5rem}
.menue li p{font-size:.98rem;color:var(--stein)}
.menue .tk-fuss{margin-top:var(--s4)}
@media(min-width:62rem){.menue-gitter{grid-template-columns:1fr 1fr;gap:var(--s6);align-items:start}.menue-kopf{position:sticky;top:8rem}.menue{padding:4rem 3rem 3.2rem}}

/* Haus */
.haus-gitter{display:grid;gap:var(--s4)}
.haus-gitter figure{margin:0;overflow:hidden}
.haus-gitter img{width:100%;object-fit:cover}
.haus-bild{display:flex;flex-direction:column}
.haus-bild .rahmen{position:relative;overflow:hidden;aspect-ratio:16/11}
.haus-bild img{position:absolute;inset:0;width:100%;height:100%;object-position:50% 74%;filter:saturate(.62) contrast(1.05) brightness(.86)}
.haus-bild figcaption{margin-top:.8rem;font-size:.82rem;color:var(--nebel)}
.haus-rechts{display:grid;gap:var(--s4);align-content:space-between}
.haus-rechts img{aspect-ratio:16/9;height:auto}
.zahl b sup{font-size:.42em;vertical-align:.9em;line-height:0;margin-left:.06em}
.zahl span{max-width:none}
.zahl b{font-size:clamp(3.6rem,7vw,6rem)}
@media(min-width:62rem){.haus-gitter{grid-template-columns:.8fr 1.2fr;gap:var(--s5)}.zahlen{grid-template-columns:repeat(2,1fr)}.haus-bild .rahmen{flex:1;aspect-ratio:auto;min-height:30rem}.haus-bild img{transform:scale(1.28);transform-origin:52% 78%}.haus-rechts img{aspect-ratio:2/1}}
@media(max-width:47.99rem){.haus-bild .rahmen{aspect-ratio:1/1}}

/* Bewertungen */
.note-gross{margin-top:var(--s3);line-height:1;margin-left:-.03em}
.gold{margin:.9rem 0 var(--s2);line-height:1}
.h2-klein{font-size:clamp(1.6rem,2.5vw,2.1rem);line-height:1.12}
.stimme{margin:0;padding:var(--s4) clamp(1.5rem,3vw,2.5rem) var(--s3);display:flex;flex-direction:column;justify-content:space-between}
.stimme blockquote{margin:0}
.stimme figcaption{margin-top:var(--s3);display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.4rem 1rem;font-size:.84rem;color:var(--stein)}
.stimme figcaption b{color:var(--tinte);font-weight:600}
.stimme figcaption i{font-style:normal;color:#8a6508;letter-spacing:.16em;font-size:.95rem}
@media(min-width:48rem){.stimmen{grid-template-columns:1fr 1fr}.stimme:first-child{grid-column:1/-1}.stimme:first-child blockquote{font-size:clamp(1.8rem,2.7vw,2.35rem);line-height:1.25}}

/* Saison */
.monat{position:relative;min-height:9rem;padding:1.25rem 1.1rem}
.monat b{font-size:clamp(1.9rem,2.4vw,2.3rem)}
.monat small{letter-spacing:.14em}
.monat.erster small{color:var(--rot-hell)}
.monat .status{opacity:1;color:var(--nebel);font-size:.8rem}
.monat:hover .status,.monat[aria-pressed=true] .status{color:var(--stein)}
.monat:hover small,.monat.erster:hover small,.monat[aria-pressed=true] small{color:var(--rot);opacity:1}
.monat[aria-pressed=true]{background:var(--papier);color:var(--tinte)}
@media(max-width:47.99rem){.monat{min-height:7.4rem}.monat.erster small{letter-spacing:.06em}}

/* Planer */
.planer{background:var(--kohle);border-top:0}
.planer h2.label{letter-spacing:.26em;line-height:1.4}
.planer .chip>span{border-color:rgba(246,242,235,.4)}
.planer .chip:hover>span{border-color:var(--papier);background:rgba(246,242,235,.07)}
.planer .chip input:checked+span,.planer .chip:hover input:checked+span{background:var(--papier);border-color:var(--papier);color:var(--tinte)}
.planer .fortschritt i{background:#3b3631}
.planer [data-gruppe=gaeste] .chip>span{padding-inline:1rem}
@media(max-width:47.99rem){.planer [data-gruppe=gaeste]{display:grid;grid-template-columns:repeat(6,1fr);gap:.5rem}.planer [data-gruppe=gaeste] .chip{grid-column:span 2;text-align:center}.planer [data-gruppe=gaeste] .chip:nth-child(n+4){grid-column:span 3}.planer [data-gruppe=gaeste] .chip>span{padding-inline:.2rem}}
.hinweis-box{background:var(--nacht)}
.wahl-fehler,.sanft-fehler{margin-top:var(--s2);font-weight:500;font-size:.9rem;color:#ff8f8a}
.sanft-fehler{color:var(--rot);flex-basis:100%;margin:0}
.navi .knopf{min-width:11rem;justify-content:space-between}
.feld .check input{appearance:none;width:1.4rem;height:1.4rem;margin-top:.1rem;border:1px solid rgba(246,242,235,.55);background:none;display:grid;place-content:center;cursor:pointer}
.feld .check input::before{content:"";width:.8rem;height:.8rem;background:var(--tinte);clip-path:polygon(14% 44%,0 62%,42% 100%,100% 18%,84% 4%,40% 68%);transform:scale(0);transition:transform .15s var(--aus)}
.feld .check input:checked{background:var(--papier);border-color:var(--papier)}
.feld .check input:checked::before{transform:none}
.zaehler{color:var(--nebel)}
.tk-firma.leer{color:#8d8373}
.tk-stempel{position:absolute;right:-.6rem;top:-.9rem;background:var(--karton);border:2px solid var(--rot);color:var(--rot);font-weight:700;font-size:.78rem;letter-spacing:.2em;text-transform:uppercase;padding:.4rem .7rem;transform:rotate(-9deg) scale(1.5);opacity:0;transition:opacity .2s ease .35s,transform .3s var(--aus) .35s}
.gesendet .tk-stempel{opacity:1;transform:rotate(-9deg)}
.gesendet .tischkarte{transform:rotate(-1.2deg)}
.gesendet .satz button{cursor:default}
.gesendet .fortschritt{display:none}
@media(max-width:65.99rem){.gesendet .satz,.gesendet h2.label{display:none}}
.danke ol{padding-left:1.5rem;color:var(--papier)}
.danke ol li::marker{color:var(--rot-hell)}
@media(max-width:65.99rem){.gesendet .tisch{order:-1}.tisch{max-width:30rem;width:100%;margin-inline:auto}}
@media(max-width:39.99rem){.navi .knopf{min-width:0;letter-spacing:.12em;padding-inline:1.2rem;line-height:1.3}.zurueck{white-space:nowrap}.planer-gitter{gap:var(--s4)}}

/* Preis und Fragen */
.zwei h2{margin:var(--s3) 0}
.fragen .label{margin-bottom:var(--s3);line-height:1.4}
.sanft{padding:clamp(1.5rem,3vw,2rem)}
.sanft form{gap:.6rem}
.sanft input{flex:1 1 11rem;min-width:0}
.sanft .knopf{flex:none}
@media(max-width:39.99rem){.sanft .knopf{flex:1 1 100%;justify-content:center}}
summary{transition:color .2s ease;padding-block:1.45rem}
summary:hover{color:var(--rot)}
summary::after{content:"";width:.95rem;height:.95rem;top:50%;right:.2rem;margin-top:-.48rem;background:linear-gradient(currentColor,currentColor) 50%/100% 1.5px no-repeat,linear-gradient(currentColor,currentColor) 50%/1.5px 100% no-repeat;color:var(--rot)}
details p{color:#4d473f;padding-right:3rem}
@media(max-width:47.99rem){details p{padding-right:0}}
@supports(interpolate-size:allow-keywords){
  :root{interpolate-size:allow-keywords}
  details::details-content{height:0;opacity:0;overflow:clip;transition:height .3s var(--aus),opacity .25s ease,content-visibility .3s allow-discrete}
  details[open]::details-content{height:auto;opacity:1}
}

/* Abschluss */
.schluss{position:relative;isolation:isolate;overflow:hidden;padding-block:clamp(6.5rem,14vw,11rem)}
.schluss-bild{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:50% 40%;z-index:-2;opacity:.62}
.schluss::before{content:"";position:absolute;inset:0;z-index:-1;background:radial-gradient(ellipse at center,rgba(14,13,12,.84) 0,rgba(14,13,12,.7) 45%,rgba(14,13,12,.5) 75%),linear-gradient(180deg,var(--nacht) 0,transparent 25%,transparent 75%,var(--nacht) 100%)}
.schluss p{color:var(--papier);font-size:1.1rem;max-width:32rem;text-wrap:balance}
footer button{appearance:none;background:none;border:0;padding:.3rem 0;font:inherit;color:inherit;text-decoration:underline;text-underline-offset:4px;cursor:pointer}
footer a:hover,footer button:hover{color:var(--papier)}
footer .wrap:last-child{align-items:center}
@media(max-width:47.99rem){footer .wrap:last-child{line-height:2.1}.fw-text small{letter-spacing:.1em;line-height:1.7}}

/* Leiste: am Handy unten, am Rechner oben */
.leiste{padding:0;display:block;transform:translateY(110%);visibility:hidden;transition:transform .35s var(--aus),visibility 0s .35s}
.leiste.zeigen{visibility:visible;transition:transform .35s var(--aus)}
.leiste .wrap{display:flex;align-items:center;gap:.7rem;padding-block:.65rem;letter-spacing:0}
.leiste .knopf,.leiste-frage{flex:none}
.leiste .marke{display:none}
.leiste-text{flex:1;min-width:0;font-size:.8rem;font-weight:500;letter-spacing:0;text-transform:none;line-height:1.35}
.leiste .knopf{padding:0 1rem;font-size:.7rem;letter-spacing:.1em;white-space:nowrap}
.leiste-frage{appearance:none;background:none;border:1px solid rgba(246,242,235,.45);color:var(--papier);min-height:2.75rem;padding:0 .8rem;font:600 .7rem Montserrat,sans-serif;letter-spacing:.08em;cursor:pointer;text-transform:uppercase}
@media(min-width:62rem){
  .leiste{display:block;inset:0 0 auto 0;border-top:0;border-bottom:1px solid var(--linie);transform:translateY(-110%)}
  .leiste .marke{display:grid}
  .leiste-text{text-align:right;font-size:.88rem;color:var(--nebel)}
  .leiste-frage{display:none}
  .leiste .knopf{letter-spacing:.16em;padding:0 1.3rem}
}
@media(max-width:61.99rem){.as-knopf{display:none}#assistent{left:0;right:0;bottom:0;width:100%;max-height:82dvh;border-inline:0;border-bottom:0;z-index:35}}
#assistent .luecke{font-size:.72rem}

@media(prefers-reduced-motion:reduce){
  html{scroll-behavior:auto}
  *,*::before,*::after{animation:none!important;transition:none!important}
  .js .auf{opacity:1;transform:none}
}
</style>
</head>
<body id="oben">

<header class="kopf dunkel">
  <div class="wrap">
    <a class="marke" href="#oben" aria-label="La Cocina Berlin"><b>La Cocina</b><span>Berlin</span></a>
    <nav aria-label="Kurz"><span data-motiv-nav>Firmenevents</span><a class="knopf linie" href="#planer" data-cta="kopf">Anfragen</a></nav>
  </div>
</header>

<main>
<section class="hero dunkel" aria-labelledby="h1">
  <div class="hero-bild"><picture><source media="(max-width:47.99rem)" srcset="<?php echo esc_url( $hu_base . '/assets/img/la-cocina-berlin/hero-mobil.webp' ); ?>" width="1170" height="1199"><img src="<?php echo esc_url( $hu_base . '/assets/img/la-cocina-berlin/hero.webp' ); ?>" alt="Ein Team kocht gemeinsam an der Kochinsel und lacht dabei" width="2116" height="1800" fetchpriority="high"></picture></div>
  <div class="wrap hero-inhalt">
    <p class="label"><span><span data-motiv-label>Firmenevents in Friedrichshain</span><span class="tr"> · </span><span class="z2">ab 11. Februar 2027</span></span></p>
    <h1 id="h1" data-motiv-h1>Berlin <em>kocht<span class="punkt">.</span></em></h1>
    <p class="sub" data-motiv-text>Der Abend, von dem am Montag alle erzählen. Ihr kocht zusammen, wir kümmern uns um alles andere.</p>
    <a class="sterne" href="#stimmen" data-cta="sterne"><i aria-hidden="true">★★★★★</i><span><b>5,0</b> bei über 18.000 Google-Bewertungen<span class="nur-breit"> in Hamburg, Hannover, Bremen und Wien</span></span></a>
    <div class="einstieg" id="einstieg">
      <h2 id="einstieg-h">Wie viele seid ihr?</h2>
      <div class="chips" data-einstieg role="group" aria-labelledby="einstieg-h"></div>
      <small>Die erste von fünf kurzen Fragen. Unverbindlich, bis ihr zusagt.</small>
    </div>
  </div>
</section>

<div class="band" role="note">
  <div class="wrap">
    <span><span class="tage" data-tage>52</span><span data-tage-text>Tage bis zur Eröffnung</span></span>
    <span class="nur-breit">Koppenstraße 8 · Berlin-Friedrichshain</span>
    <a href="#saison">Die erste Saison<span class="nur-breit"> ansehen</span></a>
  </div>
</div>

<section class="abschnitt hell" aria-labelledby="h-warum">
  <div class="wrap">
    <div class="kopfzeile auf">
      <div><p class="label">Warum kochen</p><h2 id="h-warum">Am Herd gibt es <em>keine Hierarchie.</em></h2></div>
      <p class="lauf gross">Die Geschäftsführung schneidet Zwiebeln, der Azubi führt die Pfanne. Nach zehn Minuten redet niemand mehr über die Arbeit, und alle reden miteinander.</p>
    </div>
    <div class="drei auf">
      <div><h3>Alle machen mit</h3><p>Kein Vortrag, keine Zuschauer. Jede und jeder hat eine Aufgabe, auch wer sonst nie kocht.</p></div>
      <div><h3>Ein Ergebnis zum Anfassen</h3><p>Am Ende steht ein Menü auf dem Tisch, das ihr zusammen gekocht habt. Darauf stößt man anders an.</p></div>
      <div><h3>Ihr müsst nichts organisieren</h3><p>Zutaten, Getränke, Köche, Ablauf und Abwasch liegen bei uns. Ihr kommt und geht als Gäste.</p></div>
    </div>
  </div>
</section>

<section class="abschnitt dunkel" aria-labelledby="h-formate">
  <div class="wrap">
    <div class="kopfzeile auf">
      <div><p class="label">Vier Anlässe</p><h2 id="h-formate">Was habt ihr <em>vor?</em></h2></div>
      <p class="lauf leise">Tippt an, was am besten passt. Wir übernehmen es direkt in eure Anfrage.</p>
    </div>
    <div class="formate auf">
      <button class="format" type="button" data-anlass="teamevent"><h3>Teamevent</h3><p>In kleinen Gruppen an den Kochinseln, danach zusammen an einem Tisch. Für Kick-off, Sommerfest oder einfach so.</p><span class="mehr"><span data-wort>Auswählen</span> <span class="pfeil" aria-hidden="true">→</span></span></button>
      <button class="format" type="button" data-anlass="feier"><h3>Firmenfeier</h3><p>Jubiläum, Jahresabschluss oder Dank ans Team. Erst an den Herd, dann an die lange Tafel.</p><span class="mehr"><span data-wort>Auswählen</span> <span class="pfeil" aria-hidden="true">→</span></span></button>
      <button class="format" type="button" data-anlass="empfang"><h3>Kundenabend</h3><p>Empfang mit offenen Kochstationen. Eure Gäste schauen zu, probieren und kommen dabei ins Gespräch.</p><span class="mehr"><span data-wort>Auswählen</span> <span class="pfeil" aria-hidden="true">→</span></span></button>
      <button class="format" type="button" data-anlass="konferenz"><h3>Abend zur Konferenz</h3><p>Das Abendprogramm nach Messe, Tagung oder Kongress. Auch als Baustein für Agenturen.</p><span class="mehr"><span data-wort>Auswählen</span> <span class="pfeil" aria-hidden="true">→</span></span></button>
    </div>
  </div>
</section>

<section class="abschnitt creme" aria-labelledby="h-ablauf">
  <div class="wrap menue-gitter">
    <div class="menue-kopf auf">
      <p class="label">Ein Abend bei uns</p>
      <h2 id="h-ablauf">Vom Brett <em>an die Tafel.</em></h2>
      <p class="lauf gross">Ihr müsst nichts vorbereiten und nichts können. Unsere Köche führen euch durch den Abend.</p>
      <p class="klein"><button type="button" class="luecke" aria-expanded="false">Offen<span class="lt">: Dauer, Getränke, Programmpunkte und ob ein Abend auch auf Englisch geht</span></button></p>
    </div>
    <div class="menue auf">
      <p class="tk-marke">Das Menü des Abends</p>
      <ol>
        <li><span class="gang">Erster Gang</span><h3>Ankommen</h3><p>Empfang mit Getränk. Die Köche stellen das Menü vor und teilen die Gruppen ein.</p></li>
        <li><span class="gang">Zweiter Gang</span><h3>Kochen</h3><p>Jede Gruppe übernimmt einen Teil des Menüs. Wer nicht an den Herd mag, deckt, probiert oder mixt.</p></li>
        <li><span class="gang">Dritter Gang</span><h3>Essen</h3><p>Alle sitzen an einer Tafel und essen, was sie zusammen gekocht haben.</p></li>
        <li><span class="gang">Vierter Gang</span><h3>Bleiben</h3><p>Zeit für Gespräche, eine Rede oder ein Programm.</p></li>
      </ol>
      <p class="tk-fuss">Den Abwasch machen wir</p>
    </div>
  </div>
</section>

<section class="abschnitt dunkel" aria-labelledby="h-groesse">
  <div class="wrap">
    <div class="kopfzeile auf">
      <div><p class="label">Das Haus</p><h2 id="h-groesse">Drei Flächen. <em>Ein Abend.</em></h2></div>
      <p class="lauf leise">Über 800 Quadratmeter in Friedrichshain. Einzeln für ein Team, zusammen für einen großen Abend. <button type="button" class="luecke" aria-expanded="false">Offen<span class="lt">: „bis 1.000 Gäste“ nur mit Raumplan als Beleg, die Broschüre nennt 300</span></button></p>
    </div>
    <div class="haus-gitter">
      <figure class="haus-bild auf"><div class="rahmen"><img src="<?php echo esc_url( $hu_base . '/assets/img/la-cocina-berlin/haus.jpg' ); ?>" alt="Das Gebäude an der Koppenstraße 8 mit gestufter Glasfassade" width="826" height="1168"></div><figcaption>Koppenstraße 8, Friedrichshain</figcaption></figure>
      <div class="haus-rechts">
        <div class="zahlen auf">
          <div class="zahl"><b>800<sup>+</sup></b><span>Quadratmeter auf drei Flächen</span></div>
          <div class="zahl"><b>100</b><span>Gäste kochen gleichzeitig an den Kochinseln</span></div>
          <div class="zahl"><b>150</b><span>Gäste an der langen Tafel</span></div>
          <div class="zahl"><b>300</b><span>Gäste beim Empfang ohne Bestuhlung</span></div>
        </div>
        <figure class="auf"><img src="<?php echo esc_url( $hu_base . '/assets/img/la-cocina-berlin/teller.webp' ); ?>" alt="Ein Teller wird frisch angerichtet" width="1600" height="901" loading="lazy"></figure>
      </div>
    </div>
    <p class="klein" style="color:var(--nebel)"><button type="button" class="luecke" aria-expanded="false">Offen<span class="lt">: 6 bis 8 echte Fotos der Berliner Räume (Flächen, Kochinseln, Tafel). Die Eventfotos auf dieser Seite stammen aus anderen Häusern von La Cocina, das Gebäude aus der Broschüre.</span></button></p>
  </div>
</section>

<section class="abschnitt hell" id="stimmen" aria-labelledby="h-stimmen">
  <div class="wrap wertung">
    <div class="auf">
      <p class="label">Google-Bewertungen</p>
      <p class="note-gross" >5,0</p>
      <p class="gold" aria-hidden="true">★★★★★</p>
      <h2 id="h-stimmen" class="h2-klein">Über 18.000 Gäste haben uns <em>bewertet.</em></h2>
      <div class="haeuser">
        <div><b>Hamburg</b><span>8.701 Bewertungen · 5,0</span></div>
        <div><b>Hannover</b><span>5.639 Bewertungen · 5,0</span></div>
        <div><b>Bremen</b><span>3.285 Bewertungen · 5,0</span></div>
        <div><b>Wien</b><span>464 Bewertungen · 5,0</span></div>
      </div>
      <p class="klein">Stand 21. und 22.12.2026, Google-Profile unserer Häuser, in Hannover sind es zwei. Berlin eröffnet im Februar, die Stimmen stammen aus Hamburg, Hannover und Bremen.</p>
    </div>
    <div class="stimmen auf">
      <figure class="stimme"><blockquote>„Wir waren mit 30 Kollegen da und waren vom ersten Moment an begeistert. Toller Empfang, viel Spaß beim Kochen, gute Gespräche, vor allem aber leckeres Essen in einer tollen Atmosphäre.“</blockquote><figcaption><span><b>Jürgen Brandt</b><br>Bremen, Dezember 2026</span><i role="img" aria-label="5 von 5 Sternen bei Google">★★★★★</i></figcaption></figure>
      <figure class="stimme"><blockquote>„Teambuilding und Feinkost vom Feinsten. Ist zwar Chefs Entscheidung aber wenn’s nach mir geht gerne jedes Jahr wieder“</blockquote><figcaption><span><b>Kevin Wachsmann</b><br>Hannover, Dezember 2026</span><i role="img" aria-label="5 von 5 Sternen bei Google">★★★★★</i></figcaption></figure>
      <figure class="stimme"><blockquote>„Ich war echt skeptisch und fand es hervorragend. Hat echt Spaß gemacht!“</blockquote><figcaption><span><b>I. K.</b><br>Hamburg, November 2026</span><i role="img" aria-label="5 von 5 Sternen bei Google">★★★★★</i></figcaption></figure>
    </div>
  </div>
</section>

<section class="abschnitt dunkel" id="saison" aria-labelledby="h-saison">
  <div class="wrap">
    <div class="kopfzeile auf">
      <div><p class="label">Die erste Saison</p><h2 id="h-saison">Neues Haus. <em>Neuer Kalender.</em></h2></div>
      <p class="lauf leise">Am 11. Februar 2027 geht es los. Jede Fläche gibt es pro Abend nur einmal. Je früher ihr anfragt, desto größer ist eure Auswahl. Tippt auf euren Monat.</p>
    </div>
    <div class="monate auf" data-monate></div>
    <p class="klein" style="color:var(--nebel)"><button type="button" class="luecke" aria-expanded="false">Offen<span class="lt">: Sind schon Termine vergeben? Status je Monat (frei, wenige Termine, ausgebucht) nur aus dem echten Berliner Kalender. Erster buchbarer Tag, hier angenommen: 12.02.</span></button> <button type="button" class="luecke" aria-expanded="false">Entscheidung Wolfgang<span class="lt">: Bekommen Firmen der ersten Saison etwas Besonderes, etwa die Begrüßung durch den Küchenchef?</span></button></p>
  </div>
</section>

<section class="planer dunkel" id="planer" aria-labelledby="h-planer">
  <div class="wrap planer-gitter">
    <form id="flow" novalidate>
      <h2 class="label" id="h-planer">Eure Anfrage in einem Satz</h2>
      <p class="satz" aria-live="polite">Für <button type="button" data-luecke="gaeste" data-zu="gaeste">… Gäste</button> planen wir <button type="button" data-luecke="anlass" data-zu="anlass">einen Abend</button> <span class="zus"><button type="button" data-luecke="monat" data-zu="wann">im Eröffnungsjahr</button>.</span> Wir fragen <button type="button" data-luecke="wer" data-zu="wer">für …</button> an.</p>
      <div class="fortschritt" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></div>
      <p class="hp" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></p>

      <fieldset class="schritt" data-schritt="gaeste">
        <legend><span class="zaehler">Frage 1 von 5</span><h3>Wie viele seid ihr?</h3></legend>
        <p class="unter">Eine grobe Zahl reicht. Danach richten wir Fläche und Aufbau aus. <button type="button" class="luecke" aria-expanded="false">Offen<span class="lt">: ab wie vielen Gästen lohnt sich ein Abend in Berlin?</span></button></p>
        <div class="chips" data-gruppe="gaeste"></div>
        <div class="hinweis-box" data-hinweis="gross" hidden>Ab 200 Gästen planen wir über alle Flächen und rufen kurz an. Klickt einfach weiter.</div>
      </fieldset>

      <fieldset class="schritt" data-schritt="anlass">
        <legend><span class="zaehler">Frage 2 von 5</span><h3>Was soll es werden?</h3></legend>
        <p class="unter">Wir schlagen den Aufbau vor, der zu eurer Gästezahl passt. Ihr könnt ihn ändern.</p>
        <div class="chips karten" data-gruppe="anlass"></div>
        <div class="unterfrage"><p>Unser Vorschlag für den Aufbau</p><div class="chips" data-gruppe="aufbau"></div></div>
      </fieldset>

      <fieldset class="schritt" data-schritt="wann">
        <legend><span class="zaehler">Frage 3 von 5</span><h3>Wann ungefähr?</h3></legend>
        <p class="unter">Wir eröffnen am 11.02.2027. Ein Monat genügt, den Tag klären wir zusammen.</p>
        <div class="chips" data-gruppe="monat"></div>
        <div class="unterfrage"><p>Tageszeit</p><div class="chips" data-gruppe="zeit"></div></div>
      </fieldset>

      <fieldset class="schritt" data-schritt="wer">
        <legend><span class="zaehler">Frage 4 von 5</span><h3>Für wen fragt ihr an?</h3></legend>
        <p class="unter">Damit wir euch die richtigen Unterlagen schicken.</p>
        <div class="chips karten" data-gruppe="wer"></div>
      </fieldset>

      <fieldset class="schritt" data-schritt="kontakt">
        <legend><span class="zaehler">Frage 5 von 5</span><h3>Wohin schicken wir euer Angebot?</h3></legend>
        <p class="unter">Wir prüfen den Termin und melden uns persönlich. Bis zu eurer Zusage ist nichts verbindlich.</p>
        <div class="felder">
          <div class="feld"><label for="firma">Firma oder Agentur</label><input id="firma" name="firma" autocomplete="organization" required></div>
          <div class="feld"><label for="name">Name</label><input id="name" name="name" autocomplete="name" required></div>
          <div class="feld"><label for="email">E-Mail-Adresse</label><input id="email" name="email" type="email" autocomplete="email" inputmode="email" required></div>
          <div class="feld"><label for="tel">Telefon <span data-tel-optional>(optional)</span></label><input id="tel" name="tel" type="tel" autocomplete="tel" inputmode="tel"></div>
          <div class="feld breit"><label class="check"><input type="checkbox" id="rueckruf" name="rueckruf"> Lieber ein kurzer Anruf statt Mail</label></div>
          <div class="feld breit"><label for="notiz">Etwas, das wir wissen sollten? (optional)</label><textarea id="notiz" name="notiz" rows="3" maxlength="800"></textarea></div>
          <div class="feld breit"><label class="check"><input type="checkbox" name="news"> Ich möchte gelegentlich Neuigkeiten zu Events in Berlin bekommen. Jederzeit abbestellbar.</label></div>
        </div>
        <p class="klein">Wir nutzen eure Angaben nur für diese Anfrage. <a href="https://lacocina.de/datenschutz/">Datenschutz</a></p>
      </fieldset>

      <div class="schritt danke" data-schritt="danke" tabindex="-1">
        <span class="zaehler">Angekommen</span>
        <h3>Eure Anfrage ist <em>in Berlin.</em></h3>
        <p class="unter">Das passiert jetzt:</p>
        <ol>
          <li>Unser Berliner Team prüft euren Wunschmonat im Kalender. <button type="button" class="luecke" aria-expanded="false">Offen<span class="lt">: Name der Ansprechperson</span></button></li>
          <li>Ihr bekommt eine persönliche Antwort mit Ablauf und Preis<span data-danke-anruf hidden>, vorher rufen wir kurz an</span>. <button type="button" class="luecke" aria-expanded="false">Offen<span class="lt">: Frist, etwa innerhalb eines Werktags</span></button></li>
          <li>Ihr entscheidet in Ruhe.</li>
        </ol>
        <p class="danke-plan" data-danke-agentur hidden>Raumpläne und technische Angaben kommen mit der Antwort. <button type="button" class="luecke" aria-expanded="false">Offen<span class="lt">: Raumpläne als PDF, dann hier direkt zum Herunterladen</span></button></p>
        <div class="reihe">
          <a class="knopf" href="#" data-team>Kurzinfo ans Team senden <span class="pfeil">→</span></a>
          <button type="button" class="knopf linie" data-kopie>Für den Chat kopieren</button>
        </div>
        <p class="klein" data-kopie-ok role="status">Öffnet eine fertige Mail in eurem Programm. Wir versenden nichts in eurem Namen.</p>
      </div>

      <p class="wahl-fehler" role="alert" data-wahlfehler hidden></p>
      <div class="navi" data-navi>
        <button type="button" class="zurueck" data-zurueck>← Zurück</button>
        <button type="button" class="knopf" data-weiter>Weiter <span class="pfeil">→</span></button>
      </div>
    </form>

    <aside class="tisch" aria-label="Eure Tischkarte">
      <div class="tischkarte" data-tischkarte>
        <p class="tk-marke">La Cocina · Berlin</p>
        <p class="tk-res">Ein Tisch für</p>
        <p class="tk-firma leer" data-tk="firma">eure Firma</p>
        <div class="tk-linie" aria-hidden="true"></div>
        <p class="tk-zeile" data-tk="zeile">Mit jeder Antwort füllt sich eure Karte.</p>
        <p class="tk-name" data-tk="name"></p>
        <p class="tk-fuss">Erste Saison 2027 · unverbindlich</p>
        <p class="tk-stempel" aria-hidden="true">Angefragt</p>
      </div>
      <p class="tisch-hinweis">So könnte sie auf eurem Tisch stehen.</p>
    </aside>
  </div>
</section>

<section class="abschnitt hell" aria-labelledby="h-faq">
  <div class="wrap zwei">
    <div class="auf">
      <p class="label">Preis und Fragen</p>
      <h2 id="h-faq" >Was kostet <em>der Abend?</em></h2>
      <p class="lauf gross">Das kommt auf Gästezahl, Menü und Fläche an. Den genauen Preis bekommt ihr mit dem Angebot. <button type="button" class="luecke" aria-expanded="false">Offen<span class="lt">: Preisrahmen „ab … € pro Person“ und was enthalten ist. Ein Rahmen spart beiden Seiten unpassende Anfragen.</span></button></p>
      <div class="sanft">
        <h3>Erst intern klären?</h3>
        <p>Beispielmenü und Raumplan per Mail, direkt zum Weiterleiten. <button type="button" class="luecke" aria-expanded="false">Offen<span class="lt">: Unterlagen als PDF</span></button></p>
        <form data-sanft novalidate>
          <label class="unsichtbar" for="sanft-mail">E-Mail</label>
          <input id="sanft-mail" type="email" placeholder="E-Mail-Adresse" autocomplete="email" required>
          <button class="knopf" type="submit">Anfordern</button>
          <p class="sanft-fehler" role="alert" data-sanft-fehler hidden>Bitte eine gültige E-Mail angeben.</p>
        </form>
        <p class="klein" data-sanft-ok hidden>Danke. Die Unterlagen sind unterwegs.</p>
      </div>
    </div>
    <div class="fragen auf">
      <h3 class="label">Häufige Fragen</h3>
      <details name="fragen" open><summary>Müssen alle kochen können?</summary><p>Nein. Die Köche zeigen jeden Handgriff. Wer nicht an den Herd möchte, findet eine andere Aufgabe.</p></details>
      <details name="fragen"><summary>Können wir schon vor der Eröffnung anfragen?</summary><p>Ja, ab sofort, für alle Termine nach dem 11.02.2027. <button type="button" class="luecke" aria-expanded="false">Offen<span class="lt">: ab wann verbindliche Zusagen möglich sind</span></button></p></details>
      <details name="fragen"><summary>Vegetarisch, vegan oder Allergien?</summary><p>Gebt uns vorab Bescheid, wir planen das direkt im Menü ein.</p></details>
      <details name="fragen"><summary>Wie kommen wir hin?</summary><p>Koppenstraße 8 in Friedrichshain. <button type="button" class="luecke" aria-expanded="false">Offen<span class="lt">: Fußweg vom Ostbahnhof, Parken, Anlieferung</span></button></p></details>
      <details name="fragen"><summary>Wir sind eine Agentur. Was bekommen wir?</summary><p>Raumpläne und technische Angaben. Wählt im Formular „Für einen Kunden unserer Agentur“. <button type="button" class="luecke" aria-expanded="false">Offen<span class="lt">: feste Ansprechperson, Unterlagen</span></button></p></details>
      <details name="fragen"><summary>Was, wenn sich die Gästezahl ändert?</summary><p>Gebt uns Bescheid, sobald ihr es wisst. <button type="button" class="luecke" aria-expanded="false">Offen<span class="lt">: bis wann die Zahl angepasst werden kann und was eine Absage kostet</span></button></p></details>
    </div>
  </div>
</section>

<section class="schluss dunkel" aria-labelledby="h-schluss">
  <img class="schluss-bild" src="<?php echo esc_url( $hu_base . '/assets/img/la-cocina-berlin/tafel.webp' ); ?>" alt="" width="1920" height="1080" loading="lazy">
  <div class="wrap auf">
    <h2 id="h-schluss">Euer Tisch <em>wartet.</em></h2>
    <p data-schluss-text>Fünf Fragen, keine Verpflichtung. Danach meldet sich Berlin.</p>
    <a class="knopf" href="#planer" data-cta="schluss"><span data-cta-wort>Termin anfragen</span> <span class="pfeil">→</span></a>
  </div>
</section>
</main>

<footer>
  <a class="wrap fuss-wertung" href="#stimmen" data-cta="fuss-wertung">
    <span class="fw-note">5,0</span>
    <span class="fw-text"><i aria-hidden="true">★★★★★</i><b>Über 18.000 Google-Bewertungen</b><small>Hamburg · Hannover · Bremen · Wien · ab Februar auch Berlin</small></span>
  </a>
  <div class="wrap">
    <span>La Cocina GmbH · Koppenstraße 8 · 10243 Berlin</span>
    <span><a href="https://lacocina.de/impressum/">Impressum</a> · <a href="https://lacocina.de/datenschutz/">Datenschutz</a> · <button type="button" data-luecken aria-pressed="false">Offene Punkte zeigen</button> · <button type="button" data-roentgen-auf>Datenebene</button></span>
  </div>
</footer>

<div class="leiste dunkel" data-leiste>
  <div class="wrap">
    <a class="marke" href="#oben" aria-label="La Cocina Berlin, nach oben"><b>La Cocina</b><span>Berlin</span></a>
    <span class="leiste-text" data-leiste-text>Ab 11.02.2027</span>
    <button type="button" class="leiste-frage" data-as-auf aria-controls="assistent">Fragen?</button>
    <a class="knopf" href="#planer" data-cta="leiste"><span data-cta-wort>Termin anfragen</span></a>
  </div>
</div>


<!-- Assistent: im Entwurf eine Attrappe, antwortet aus den Seiteninhalten -->
<button class="as-knopf" type="button" data-as-auf aria-controls="assistent"><i aria-hidden="true"></i>Frag die Küche</button>
<div id="assistent" role="dialog" aria-label="Fragen an die Küche">
  <div class="as-kopf">
    <div><strong>Frag die Küche.</strong><small>Assistent · im Entwurf eine Attrappe</small></div>
    <button type="button" data-as-zu>Schließen</button>
  </div>
  <div class="as-verlauf" data-as-verlauf aria-live="polite">
    <div class="as-er">Schreibt mir, was ihr vorhabt, zum Beispiel „Wir sind 40 Leute und denken an März“. Ich antworte und trage es gleich in eure Anfrage ein.</div>
  </div>
  <div class="as-fragen">
    <button type="button" data-as-frage>Muss man kochen können?</button>
    <button type="button" data-as-frage>Wie läuft der Abend ab?</button>
    <button type="button" data-as-frage>Was kostet das?</button>
  </div>
  <form class="as-form" data-as-form>
    <label for="as-eingabe" style="position:absolute;left:-999rem">Eure Frage</label>
    <input id="as-eingabe" type="text" autocomplete="off" placeholder="Wir sind 40 Leute im März …">
    <button type="submit">Senden</button>
  </form>
</div>

<!-- Nur im Entwurf: zeigt, was im Hintergrund gemessen und übergeben wird -->
<aside id="roentgen" aria-label="Datenebene (nur Entwurf)">
  <button class="zu" type="button" data-roentgen-zu>Schließen</button>
  <p class="label" style="color:#fff">Nur im Entwurf</p>
  <p style="margin-top:.8rem">Die Seite von hinten: was gemessen wird, wie die Anfrage bewertet wird und was im Berliner Postfach und im CRM ankommt.</p>
  <h4>Herkunft</h4><p data-quelle></p>
  <h4>Weg des Besuchers</h4>
  <div class="stufen">
    <div class="stufe erreicht" data-stufe="besuch">Seite geöffnet</div>
    <div class="stufe" data-stufe="start">Formular begonnen</div>
    <div class="stufe" data-stufe="schritte">Fragen beantwortet<small data-schrittzahl>0 / 5</small></div>
    <div class="stufe" data-stufe="lead">Anfrage gesendet</div>
    <div class="stufe" data-stufe="team">Ans Team weitergeleitet</div>
    <div class="stufe" data-stufe="sanft">Nur Unterlagen angefordert</div>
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
  else { $('[data-tage]').textContent = 'Neu'; $('[data-tage-text]').textContent = 'in Berlin seit dem 11. Februar'; }

  /* Botschaft = Anzeige */
  const P = '<span class="punkt">.</span>';
  const MOTIVE = {
    teams:   ['Berlin <em>kocht' + P + '</em>', null],
    agentur: ['Eure Gäste<br><em>kochen' + P + '</em>', 'Für Agenturen und Veranstalter: drei Flächen in einem Haus, bis 100 Gäste am Herd, bis 300 beim Empfang.'],
    feier:   ['Erst kochen,<br><em>dann feiern' + P + '</em>', 'Jubiläum, Jahresabschluss oder Dank ans Team: Ihr kocht zusammen und feiert an der langen Tafel. Wir übernehmen den Rest.']
  };
  if (MOTIVE[motiv]) { $('[data-motiv-h1]').innerHTML = MOTIVE[motiv][0]; if (MOTIVE[motiv][1]) $('[data-motiv-text]').textContent = MOTIVE[motiv][1]; }
  if (motiv === 'agentur') { $('[data-motiv-label]').textContent = 'Eventlocation in Friedrichshain'; $('[data-motiv-nav]').textContent = 'Eventlocation'; }
  $('[data-quelle]').textContent = (params.get('utm_source') || 'meta') + ' · motiv=' + motiv;

  /* Optionen (Gästegruppen und Rollen nach Kerns Prüfung vom 19.12.) */
  const MON = [['2027-02','Februar','ab 12.02.'],['2027-03','März',''],['2027-04','April',''],['2027-05','Mai',''],['2027-06','Juni',''],['2027-07','Juli','']];
  const OPT = {
    gaeste: [['10-19','10–19'],['20-30','20–30'],['31-80','31–80'],['81-200','81–200'],['201-500','201–500'],['501-1000','501–1.000'],['offen','Noch offen']],
    wer: [['firma','Für unser Unternehmen','Team, Abteilung oder ganze Firma'],['agentur','Für einen Kunden unserer Agentur','Mit Raumplänen und technischen Angaben'],['veranstalter','Als Veranstalter oder Verband','Kongress, Messe, Mitgliederabend']],
    anlass: [['teamevent','Teamevent','Kick-off, Sommerfest, Abteilungsabend'],['feier','Firmenfeier','Jubiläum, Jahresabschluss, Weihnachtsfeier'],['empfang','Kundenabend','Empfang mit offenen Kochstationen'],['konferenz','Abend zur Konferenz','Programm nach Messe oder Tagung'],['offen','Wissen wir noch nicht','Wir schlagen euch etwas vor']],
    zeit: [['mittag','Mittag'],['abend','Abend'],['offen','Noch offen']],
    monat: [['frueh','So früh wie möglich'], ...MON.map(m => [m[0], m[1]]), ['2027-h2','Herbst oder Winter'], ['offen','Noch offen']]
  };
  const AUFBAU = { kochen:['Alle kochen',100], tafel:['Kochen und Tafel',150], empfang:['Empfang mit Kochstationen',300], individuell:['Individuell, alle Flächen',1000] };
  const OBERGRENZE = { '10-19':19,'20-30':30,'31-80':80,'81-200':200,'201-500':500,'501-1000':1000,'offen':150 };

  const chips = (box, name, list) => { box.innerHTML = list.map(([v,l,d]) => `<label class="chip"><input type="radio" name="${name}" value="${v}"><span><b>${l}</b>${d ? `<small>${d}</small>` : ''}</span></label>`).join(''); };
  $$('[data-gruppe]').forEach(box => { const g = box.dataset.gruppe; if (OPT[g]) chips(box, g, OPT[g]); });
  $('[data-einstieg]').innerHTML = OPT.gaeste.map(([v,l]) => `<button type="button" class="chip" data-gaeste="${v}"><span><b>${l}</b></span></button>`).join('');
  $('[data-monate]').innerHTML = MON.map((m,i) => `<button type="button" class="monat${i===0?' erster':''}" data-monat="${m[0]}"><small>${i===0?'Eröffnungsmonat':'2027'}</small><b>${m[1]}</b><span class="status">${m[2] || '&nbsp;'}</span></button>`).join('');

  /* Zustand: bleibt bei Neuladen erhalten */
  const KEY = 'lc_tischkarte_v4';
  const st = Object.assign({ schritt:0, a:{} }, JSON.parse(sessionStorage.getItem(KEY) || '{}'));
  /* Vorbelegt, aber erst nach der Frage bestätigt: Das Motiv spricht auch Veranstalter an */
  if (motiv === 'agentur' && !st.a.wer) { st.a.wer = 'agentur'; st.vorbelegt = true; }
  const save = () => sessionStorage.setItem(KEY, JSON.stringify(st));
  const SCHRITTE = ['gaeste','anlass','wann','wer','kontakt'];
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

  /* Der Satz und die Tischkarte füllen sich mit jeder Antwort */
  const label = (g, v) => (OPT[g] || []).find(o => o[0] === v)?.[1] || v;
  const ART = { teamevent:'ein Teamevent', feier:'eine Firmenfeier', empfang:'einen Kundenabend', konferenz:'einen Abend zur Konferenz', offen:'einen Abend' };
  const ROLLE = { firma:'für unser Unternehmen', agentur:'für einen Kunden unserer Agentur', veranstalter:'als Veranstalter' };
  const wann = m => m === 'frueh' ? 'so früh wie möglich' : m === 'offen' ? 'im Eröffnungsjahr' : m === '2027-h2' ? 'im Herbst oder Winter 2027' : 'im ' + label('monat', m) + ' 2027';
  const luecke = (k, text, voll) => { const b = $(`[data-luecke="${k}"]`); if (b.textContent === text) return; b.textContent = text; b.classList.toggle('voll', voll); if (voll) { b.classList.remove('neu'); void b.offsetWidth; b.classList.add('neu'); } };
  const karte = () => {
    const a = st.a;
    luecke('anlass', a.anlass ? ART[a.anlass] : 'einen Abend', !!a.anlass && a.anlass !== 'offen');
    luecke('gaeste', a.gaeste ? (a.gaeste === 'offen' ? 'eine noch offene Gästezahl' : label('gaeste', a.gaeste) + ' Gäste') : '… Gäste', !!a.gaeste);
    luecke('monat', a.monat ? wann(a.monat) : 'im Eröffnungsjahr', !!a.monat && a.monat !== 'offen');
    luecke('wer', a.wer ? ROLLE[a.wer] : 'für …', !!a.wer);
    const f = $('[data-tk="firma"]'); f.textContent = (a.firma || '').trim() || 'eure Firma'; f.classList.toggle('leer', !(a.firma || '').trim());
    const teile = [a.gaeste && a.gaeste !== 'offen' ? label('gaeste', a.gaeste) + ' Gäste' : '', a.anlass && a.anlass !== 'offen' ? label('anlass', a.anlass) : '', a.monat && a.monat !== 'offen' ? (a.monat === 'frueh' ? 'so früh wie möglich' : a.monat === '2027-h2' ? 'Herbst oder Winter 2027' : label('monat', a.monat) + ' 2027') + (a.zeit && a.zeit !== 'offen' ? ', ' + label('zeit', a.zeit).toLowerCase() : '') : ''].filter(Boolean);
    $('[data-tk="zeile"]').textContent = teile.length ? teile.join(' · ') : 'Mit jeder Antwort füllt sich eure Karte.';
    $('[data-tk="name"]').textContent = (a.name || '').trim() ? 'Gastgeber: ' + a.name.trim() : '';
    $('[data-tischkarte]').classList.toggle('fertig', !!(a.firma || '').trim() && teile.length >= 2);
    [['gaeste','gaeste'],['anlass','anlass'],['monat','monat']].forEach(([d,k]) => $$(`button[data-${d}]`).forEach(b => {
      const an = b.dataset[d] === a[k]; b.setAttribute('aria-pressed', an);
      const w = $('[data-wort]', b); if (w) w.textContent = an ? 'Ausgewählt' : 'Auswählen';
    }));
    /* Leiste und Abschluss greifen auf, was schon beantwortet ist */
    const kurz = teile.slice(0, 2).join(' · ');
    $('[data-leiste-text]').textContent = kurz || (tage > 0 ? tage + (tage === 1 ? ' Tag' : ' Tage') + ' bis zur Eröffnung' : 'Neu in Berlin');
    $('[data-schluss-text]').textContent = kurz ? 'Eure Anfrage ist angefangen: ' + teile.join(', ') + '. Es fehlt nicht mehr viel.' : 'Fünf Fragen, keine Verpflichtung. Danach meldet sich Berlin.';
    $$('[data-cta-wort]').forEach(w => { w.textContent = !kurz ? 'Termin anfragen' : w.closest('[data-leiste]') ? 'Weiter' : 'Weiter ausfüllen'; });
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
    $('[data-weiter]').innerHTML = i === SCHRITTE.length - 1 ? 'Termin anfragen <span class="pfeil">→</span>' : 'Weiter <span class="pfeil">→</span>';
    if (SCHRITTE[i] === 'anlass') aufbauOptionen();
    $$('[data-luecke]').forEach(b => b.classList.toggle('dran', b.dataset.zu === SCHRITTE[i]));
    restore(); wahlFehler('');
    $('[data-schrittzahl]').textContent = Math.min(i, 5) + ' / 5'; if (i > 0) stufe('schritte');
    if (fokus) { const ziel = $('.schritt.aktiv h3', flow) || $('.schritt.aktiv', flow); ziel?.setAttribute('tabindex','-1'); ziel?.focus({preventScroll:true}); imBlick(ziel); }
  };
  const imBlick = el => { if (!el) return; const o = el.getBoundingClientRect().top; if (o < 90 || o > innerHeight * .72) scrollTo({ top: scrollY + o - Math.min(260, innerHeight * .3), behavior: ruhig ? 'auto' : 'smooth' }); };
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
      pruef('name', (a.name||'').trim().length > 1 && !/https?:|www\./i.test(a.name), 'Bitte einen Namen angeben.');
      pruef('firma', (a.firma||'').trim().length > 1, 'Bitte Firma oder Agentur angeben.');
      pruef('email', /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(a.email||''), 'Bitte eine gültige E-Mail angeben.');
      pruef('tel', !a.rueckruf || (a.tel||'').replace(/\D/g,'').length >= 6, 'Für den Rückruf brauchen wir eine Nummer.');
      return ok;
    }
    return true;
  };
  const zumPlaner = () => { $('#planer').scrollIntoView({ behavior: ruhig ? 'auto' : 'smooth' }); setTimeout(() => $('.schritt.aktiv h3', flow)?.focus({preventScroll:true}), 500); };
  /* Springt zur ersten Frage, die noch offen ist */
  const ersteOffene = () => { const a = st.a; return !a.gaeste ? 0 : !a.anlass ? 1 : !a.monat ? 2 : !a.wer || st.vorbelegt ? 3 : 4; };

  let perZeiger = false;
  flow.addEventListener('pointerdown', () => { perZeiger = true; });
  flow.addEventListener('keydown', () => { perZeiger = false; });
  flow.addEventListener('change', e => {
    const t = e.target; if (!t.name || t.name === 'website') return;
    start();
    st.a[t.name] = t.type === 'checkbox' ? t.checked : t.value; save(); wahlFehler('');
    if (t.type === 'radio' && ['gaeste','wer','anlass','monat'].includes(t.name)) {
      if (t.name === 'anlass') { st.a.aufbau = null; aufbauOptionen(); }
      restore(); karte();
      /* Fragen mit einer Antwort gehen von selbst weiter */
      if (perZeiger && ['gaeste','wer'].includes(t.name) && !(t.name==='gaeste' && ['201-500','501-1000'].includes(t.value))) setTimeout(() => weiter(), 260);
      return;
    }
    restore(); karte();
  });
  flow.addEventListener('input', e => {
    const t = e.target; if (['name','firma','email','tel','notiz'].includes(t.name)) { st.a[t.name] = t.value; delete t.closest('.feld').dataset.fehler; save(); karte(); }
  });

  const wahlFehler = txt => { const f = $('[data-wahlfehler]'); f.textContent = txt; f.hidden = !txt; };
  const FEHLT = { gaeste:'Bitte wählt eine Gruppengröße, „Noch offen“ geht auch.', wer:'Bitte wählt, für wen ihr anfragt.', anlass:'Bitte wählt einen Anlass, „Wissen wir noch nicht“ geht auch.', wann:'Bitte wählt einen Zeitraum, „Noch offen“ geht auch.' };
  const weiter = () => {
    const s = SCHRITTE[st.schritt];
    if (!gueltig()) { log('event_form_error', { step_name:s, error_class: s === 'kontakt' ? 'pflichtfeld' : 'keine_auswahl' }); if (FEHLT[s]) wahlFehler(FEHLT[s]); const erste = $('.schritt.aktiv [data-fehler] input', flow) || $('.schritt.aktiv input', flow); erste?.focus(); return; }
    if (s === 'wer') st.vorbelegt = false;
    log('event_form_step_complete', { step_name:s, step_index: st.schritt + 1, ...(s==='gaeste'?{gruppe:st.a.gaeste}:{}) });
    if (st.schritt === SCHRITTE.length - 1) return senden();
    zeige(st.schritt + 1);
  };
  $('[data-weiter]').addEventListener('click', weiter);
  $('[data-zurueck]').addEventListener('click', () => { log('event_form_back', { step_name: SCHRITTE[st.schritt] }); zeige(Math.max(0, st.schritt - 1)); });

  /* Kurzinfo für den Chat: Zwischenablage, sonst Text zum Markieren */
  let kurzinfo = '';
  $('[data-kopie]').addEventListener('click', async () => {
    const ok = $('[data-kopie-ok]');
    try { await navigator.clipboard.writeText(kurzinfo); ok.textContent = 'Kopiert. Jetzt in euren Chat einfügen.'; }
    catch { ok.textContent = kurzinfo; ok.style.whiteSpace = 'pre-line'; getSelection().selectAllChildren(ok); }
    log('event_team_share', { weg:'chat' }); stufe('team');
  });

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
    $('[data-danke-agentur]').hidden = st.a.wer === 'firma';
    if (st.a.wer !== 'firma') $('[data-team]').firstChild.textContent = 'Kurzinfo weiterleiten ';
    const text = 'Hallo zusammen,\n\nich habe gerade bei La Cocina in Berlin angefragt: ' + $('.satz').textContent.replace(/\s+/g, ' ').split('. Wir fragen')[0].trim() + '.\n\nDie eröffnen am 11.02.2027 in Friedrichshain. Wir kochen zusammen und essen danach an einer Tafel. Sobald der Termin steht, melde ich mich.\n\nWer hat Allergien oder isst vegetarisch?';
    $('[data-team]').href = 'mailto:?subject=' + encodeURIComponent('Wir gehen kochen') + '&body=' + encodeURIComponent(text);
    kurzinfo = text;
    $('#planer').classList.add('gesendet'); gesendet = true; leisteZeigen();
    $$('.satz button').forEach(b => { b.disabled = true; });
    zeige(SCHRITTE.length, false); zumPlaner();
    sessionStorage.removeItem(KEY);
  };

  /* Einstiege: Gästezahl im Hero, Monat im Eröffnungskalender, Anlass in den Formaten */
  $$('[data-gaeste]').forEach(b => b.addEventListener('click', () => {
    const v = b.dataset.gaeste;
    start(); st.a.gaeste = v; save(); karte();
    log('event_cta_click', { position:'hero', gruppe: v });
    log('event_form_step_complete', { step_name:'gaeste', step_index:1, gruppe: v });
    zeige(ersteOffene(), false); zumPlaner();
  }));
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

  /* Leiste: nach dem Hero sichtbar, im Formular und nach dem Absenden weg */
  const leiste = $('[data-leiste]');
  let nachHero = false, imPlaner = false, gesendet = false;
  const leisteZeigen = () => leiste.classList.toggle('zeigen', nachHero && !imPlaner && !gesendet);
  new IntersectionObserver(([e]) => { nachHero = !e.isIntersecting && e.boundingClientRect.top < 0; leisteZeigen(); }).observe($('#einstieg'));
  new IntersectionObserver(([e]) => { imPlaner = e.isIntersecting; leisteZeigen(); }, { rootMargin:'-20% 0px -20% 0px' }).observe($('#planer'));

  /* Datenebene */
  const rp = $('#roentgen');
  $('[data-roentgen-auf]').addEventListener('click', () => rp.classList.add('offen'));
  $('[data-roentgen-zu]').addEventListener('click', () => rp.classList.remove('offen'));
  $('[data-luecken]').addEventListener('click', e => { const an = document.body.classList.toggle('alle-luecken'); e.target.setAttribute('aria-pressed', an); e.target.textContent = an ? 'Offene Punkte einklappen' : 'Offene Punkte zeigen'; });
  document.addEventListener('click', e => { const l = e.target.closest('.luecke'); if (l) l.setAttribute('aria-expanded', l.getAttribute('aria-expanded') !== 'true'); });

  /* Fragen: immer nur eine offen, auch in älteren Browsern */
  const fragen = $$('.fragen details');
  fragen.forEach(d => d.addEventListener('toggle', () => { if (d.open) fragen.forEach(x => { if (x !== d) x.open = false; }); }));

  /* Lücken im Satz führen zur passenden Frage */
  $$('[data-luecke]').forEach(b => b.addEventListener('click', () => { if (st.schritt >= SCHRITTE.length) return; start(); zeige(SCHRITTE.indexOf(b.dataset.zu)); }));
  $('[data-team]').addEventListener('click', () => { log('event_team_share', { weg:'mail' }); stufe('team'); });

  /* Zweiter, leiser Weg: nur Unterlagen */
  $('[data-sanft]').addEventListener('submit', e => {
    e.preventDefault(); const m = $('#sanft-mail');
    const ok = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(m.value); $('[data-sanft-fehler]').hidden = ok; if (!ok) { m.focus(); return; }
    log('event_unterlagen', { weg:'sanft' }); stufe('sanft'); e.target.hidden = true; $('[data-sanft-ok]').hidden = false;
  });

  /* Einblenden beim Scrollen */
  if (ruhig || !('IntersectionObserver' in window)) $$('.auf').forEach(el => el.classList.add('da'));
  else { const io = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('da'); io.unobserve(e.target); } }), { rootMargin:'0px 0px -8% 0px' }); $$('.auf').forEach(el => io.observe(el)); }

  /* Assistent (Attrappe): antwortet aus den Seiteninhalten und trägt Angaben in die Anfrage ein */
  const as = $('#assistent'), verlauf = $('[data-as-verlauf]');
  const sag = (wer, html) => { const d = document.createElement('div'); d.className = 'as-' + wer; d.innerHTML = html; verlauf.append(d); verlauf.scrollTop = verlauf.scrollHeight; };
  const WISSEN = [
    [/kost|preis|teuer|budget|€|euro/i, 'Den Preis nennen wir im Angebot, sobald Gästezahl, Menü und Fläche feststehen. <button type="button" class="luecke" aria-expanded="false">Offen<span class="lt">: Preisrahmen</span></button>'],
    [/eröffn|eroeffn|ab wann|vorher|schon buchen/i, 'Wir eröffnen am 11. Februar 2027. Anfragen könnt ihr ab sofort, für alle Termine danach.'],
    [/können|erfahrung|talent|nicht kochen/i, 'Niemand muss kochen können. Die Köche zeigen jeden Handgriff, und wer nicht an den Herd mag, bekommt eine andere Aufgabe.'],
    [/vegan|vegetar|allerg|halal|glutenfrei/i, 'Sagt uns das vorher, dann planen wir es im Menü mit ein.'],
    [/wie viele|platz|kapazit|groß|gross|fläche|flaeche/i, 'Drei Flächen auf über 800 Quadratmetern: 100 Gäste an den Kochinseln, 150 an der langen Tafel, 300 beim Empfang.'],
    [/ablauf|wie läuft|wie laeuft|dauer|abend/i, 'Ankommen mit Getränk, in Gruppen kochen, zusammen an der Tafel essen, bleiben. Den Abwasch machen wir.'],
    [/wo |adresse|anfahrt|parken|bahnhof/i, 'Koppenstraße 8 in Berlin-Friedrichshain. <button type="button" class="luecke" aria-expanded="false">Offen<span class="lt">: Anfahrt und Parken</span></button>'],
    [/bewert|google|erfahrungen/i, '5,0 Sterne bei über 18.000 Google-Bewertungen in Hamburg, Hannover, Bremen und Wien. Berlin eröffnet im Februar.']
  ];
  const MONATE = { feb:'2027-02', 'märz':'2027-03', maerz:'2027-03', mrz:'2027-03', apr:'2027-04', mai:'2027-05', jun:'2027-06', jul:'2027-07', herbst:'2027-h2', winter:'2027-h2', sept:'2027-h2', okt:'2027-h2', nov:'2027-h2', dez:'2027-h2' };
  const antworte = (frage) => {
    sag('ich', frage.replace(/[<>&]/g, ''));
    log('event_assistent_frage');
    const neu = [];
    const zahl = (frage.match(/(\d{2,4})\s*(leute|personen|gäste|gaeste|kolleg|mitarbeit|mann|köpfe)?/i) || [])[1];
    if (zahl) { const n = +zahl; const g = n < 10 ? null : n <= 19 ? '10-19' : n <= 30 ? '20-30' : n <= 80 ? '31-80' : n <= 200 ? '81-200' : n <= 500 ? '201-500' : n <= 1000 ? '501-1000' : null; if (g) { st.a.gaeste = g; neu.push(label('gaeste', g) + ' Gäste'); } }
    const mk = Object.keys(MONATE).find(k => frage.toLowerCase().includes(k)); if (mk) { st.a.monat = MONATE[mk]; neu.push(wann(MONATE[mk])); }
    const an = /weihnacht|jubil|feier/i.test(frage) ? 'feier' : /team|kick|sommerfest|abteilung/i.test(frage) ? 'teamevent' : /kunden|empfang/i.test(frage) ? 'empfang' : /messe|konferenz|tagung|kongress/i.test(frage) ? 'konferenz' : null;
    if (an) { st.a.anlass = an; st.a.aufbau = null; aufbauOptionen(); neu.push(label('anlass', an)); }
    const w = WISSEN.find(([re]) => re.test(frage));
    let html = w ? w[1] : '';
    if (neu.length) { start(); save(); karte(); zeige(ersteOffene(), false); html += (html ? '<br><br>' : '') + 'Ich habe eingetragen: <b>' + neu.join(', ') + '</b>. <a href="#planer" data-as-weiter>Zur Anfrage →</a>'; }
    if (!html) html = 'Das kläre ich lieber nicht aus dem Kopf. Schreibt es in die Anfrage, dann antwortet euch das Berliner Team persönlich. <a href="#planer" data-as-weiter>Zur Anfrage →</a>';
    setTimeout(() => sag('er', html), ruhig ? 0 : 450);
  };
  let asKnopf = null;
  const asZu = () => { as.classList.remove('offen'); asKnopf?.focus({ preventScroll:true }); };
  $$('[data-as-auf]').forEach(k => k.addEventListener('click', () => {
    if (as.classList.contains('offen')) return asZu();
    asKnopf = k; as.classList.add('offen'); log('event_assistent_open'); setTimeout(() => $('#as-eingabe').focus({ preventScroll:true }), 60);
  }));
  $('[data-as-zu]').addEventListener('click', asZu);
  document.addEventListener('keydown', e => { if (e.key === 'Escape') { if (as.classList.contains('offen')) asZu(); rp.classList.remove('offen'); } });
  $('[data-as-form]').addEventListener('submit', e => { e.preventDefault(); const i = $('#as-eingabe'); if (i.value.trim()) { antworte(i.value.trim()); i.value = ''; } });
  $$('[data-as-frage]').forEach(b => b.addEventListener('click', () => antworte(b.textContent)));
  verlauf.addEventListener('click', e => { if (e.target.matches('[data-as-weiter]')) as.classList.remove('offen'); });

  zeige(st.schritt > SCHRITTE.length - 1 ? 0 : st.schritt, false); karte();
  log('page_view', { motiv });
})();

</script>
</body>
</html>
