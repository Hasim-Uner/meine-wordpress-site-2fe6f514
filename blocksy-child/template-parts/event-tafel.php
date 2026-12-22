<?php
/**
 * Entwurf „Die Tafel“: Event-Landingpage La Cocina Berlin als eigenständiges Dokument.
 * Wird nur von template-event-berlin.php nach der Passwortprüfung geladen. Sendet nichts.
 *
 * @package Blocksy_Child
 */

defined( 'ABSPATH' ) || exit;

$hu_base = get_stylesheet_directory_uri();
$hu_img  = $hu_base . '/assets/img/la-cocina-tafel/';
?>
<!doctype html><html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex, nofollow">
<title>Kochevents für Firmen in Berlin · La Cocina</title><meta name="description" content="Zusammen kochen, zusammen an einer Tafel sitzen: Kochevents für Firmen in Berlin-Friedrichshain, ab 11. Februar 2027.">
<style>
@font-face{font-family:Caslon;src:url(<?php echo esc_url( $hu_base . '/fonts/LibreCaslonCondensed-var-latin.woff2' ); ?>) format("woff2");font-weight:400 700;font-display:swap}
@font-face{font-family:Ysabeau;src:url(<?php echo esc_url( $hu_base . '/fonts/Ysabeau-var-latin.woff2' ); ?>) format("woff2");font-weight:100 900;font-display:swap}
:root{color-scheme:light;--aub:#14110f;--tuch:#fbfbfa;--kupfer:#a3161a;--fein:#dcd9d5;--gr:max(84px,calc((100vw - 1240px)/2));--in:132px;
 --g1:16px;--g2:20px;--g3:30px;--g4:clamp(42px,5vw,68px);--g5:clamp(52px,7vw,104px)}
*{box-sizing:border-box;margin:0}html{scroll-behavior:smooth;-webkit-text-size-adjust:100%}
body{font:480 var(--g2)/1.5 Ysabeau,sans-serif;font-feature-settings:"lnum";color:var(--aub);background:var(--aub);overflow-x:clip}
h1,h2{font-family:Caslon,serif;font-weight:400;line-height:1;letter-spacing:-.018em;text-wrap:balance}h1{font-size:var(--g5)}h2{font-size:var(--g4)}
img{display:block;width:100%;height:100%;object-fit:cover}:focus-visible{outline:3px solid var(--kupfer);outline-offset:4px}
.kopf{display:flex;justify-content:space-between;padding:22px var(--gr) 26px;color:var(--tuch);font-size:var(--g2);font-weight:700}
.kopf b{font:400 var(--g3)/1 Caslon,serif;}
.raumboden{position:relative;padding-top:48px;overflow-x:clip;padding-bottom:110px}
.kopfstuhl{position:absolute;left:50%;width:84px;height:120px;top:-8px;margin-left:-42px}.kopfstuhl.u{top:auto;bottom:48px;transform:rotate(180deg)}
.tafel{position:relative;margin:0 var(--gr);background:var(--tuch);border-radius:8px}
.inn{position:relative;padding:0 calc(var(--in) + 24px)}
.held{padding-top:76px;padding-bottom:52px;display:grid;grid-template-columns:minmax(0,1.45fr) minmax(0,1fr);gap:48px;align-items:end}
.held h1{grid-column:1/-1}.held p{max-width:36ch}
.karte{position:relative;background:#fff;color:var(--aub);padding:40px 38px 38px;border-radius:0;outline:1px solid var(--aub);outline-offset:-12px}
.karte label{display:block;font-size:var(--g1);font-weight:600}
.karte input{width:100%;background:none;border:0;border-bottom:2px solid #14110f;color:inherit;font:400 var(--g3)/1.3 Caslon,serif;padding:8px 0;border-radius:0}.karte input::placeholder{color:#6b645e}.karte input:focus{outline:0;border-color:var(--kupfer)}
.knopf{display:inline-flex;align-items:center;justify-content:center;min-height:56px;padding:14px 26px;background:var(--kupfer);color:#fff;border:0;font:700 var(--g2)/1.2 Ysabeau;text-decoration:none;cursor:pointer;border-radius:0;transition:background .15s}.knopf:hover{background:#7d0f13}.karte .knopf{margin-top:18px;width:100%}

a{color:inherit}button,input,textarea{font:inherit;color:inherit}p{text-wrap:pretty}
.kopf{align-items:center}.kopf a{text-decoration:none;min-height:48px;display:inline-flex;align-items:center}.kopf nav{display:flex;gap:28px}.kopf nav a{text-decoration:underline;text-decoration-thickness:2px;text-underline-offset:6px;text-decoration-color:#a3161a}
.plaetze{position:absolute;inset:0;pointer-events:none}.plaetze i{position:absolute;opacity:0;transition:opacity .5s ease-out,transform .6s cubic-bezier(.22,1,.36,1)}.plaetze .da{opacity:1;transform:none!important}
.plaetze .st{width:66px;height:80px;margin-top:-40px;background:var(--stuhl) 0 0/100% 100% no-repeat}.plaetze .st.l{right:100%;transform:translateX(-14px)}.plaetze .st.r{left:100%}.plaetze .st.r:before{content:"";position:absolute;inset:0;background:inherit;transform:scaleX(-1)}.plaetze .st.r{background-size:0 0;transform:translateX(14px)}.plaetze .st.r:before{background-size:100% 100%}
.plaetze .ge{width:var(--in);height:120px;margin-top:-60px;transform:translateY(8px);transition-delay:.12s}.plaetze .ge:before{content:"";position:absolute;inset:0;background:var(--gedeck) 0 0/100% 100% no-repeat}.plaetze .ge.l{left:0}.plaetze .ge.r{right:0}.plaetze .ge.r:before{transform:scaleX(-1)}
.held{display:block;position:relative;padding:60px 0 0}.held h1{margin-bottom:40px}.held p{max-width:none}.buehne{position:relative}.held .karte{position:absolute;z-index:2;top:64px;right:calc(var(--in) + 24px);width:330px;margin:0}.heldt{display:grid;grid-template-columns:1fr 330px;gap:20px 48px;padding-top:44px}.heldt .unterbild{grid-column:1;padding-top:8px}

.voll{position:relative;margin:0;background:var(--tuch)}.voll img{height:min(78vh,760px)}.held .voll img{height:min(74vh,700px);object-position:50% 50%}
.zahl{font:400 var(--g5)/.9 Caslon,serif;letter-spacing:-.02em;color:var(--aub);font-feature-settings:"lnum"}
.unterbild{display:grid;grid-template-columns:auto 1fr;gap:20px;align-items:center;padding-top:18px}
.abs{padding-top:112px;padding-bottom:0}.abs>h2{max-width:20ch}.vor{max-width:52ch;margin-top:18px}
.gang{display:grid;grid-template-columns:1.35fr 1fr;gap:44px;align-items:center;padding-top:52px}.gang img{height:auto;aspect-ratio:3/2}.gang h3,.wahl h3{font:400 var(--g3)/1.15 Caslon,serif;margin-bottom:8px}.gang.um{grid-template-columns:1fr 1.35fr}.gang.um .b{order:2}.gang .zahl{display:block;margin-top:20px}.gang small{font-size:var(--g1)}
.dazw{padding-top:64px}.dazw img{height:min(82vh,780px)}
.rollen{margin:34px 0 34px;padding:0;list-style:none;border-top:1px solid var(--aub)}.rollen li{display:grid;grid-template-columns:auto 1fr auto;gap:16px;align-items:baseline;border-bottom:1px solid var(--fein);padding:17px 0 15px}.rollen li:before{content:"";order:1;border-bottom:1.5px dotted #8e877f}.rollen b{font-weight:500}.rollen span{order:2;font:400 var(--g3)/1.1 Caslon,serif;transition:opacity .16s,transform .16s}.rollen.w span{opacity:0;transform:translateY(8px)}
.leer{background:none;border:1px solid var(--aub);color:var(--aub)}.leer:hover{background:var(--aub);color:var(--tuch)}
.buch blockquote{margin:0;font:400 var(--g3)/1.35 Caslon,serif;max-width:36ch}.stimmen{display:grid;grid-template-columns:1.35fr 1fr;gap:52px 44px;margin-top:44px}.stimmen figure{margin:0}.stimmen figure:first-child{grid-column:1/-1;padding-bottom:52px;border-bottom:1px solid var(--fein)}.stimmen figure:first-child blockquote{font-size:clamp(30px,2.9vw,42px);line-height:1.25;letter-spacing:-.01em;max-width:none}.buch figcaption{margin-top:14px;font-size:var(--g1)}
.note{display:grid;grid-template-columns:auto 1fr;gap:24px;align-items:center}
.zug{position:relative;margin:36px 0 20px;height:300px;background:var(--tuch);touch-action:none}.zug canvas{width:100%;height:100%;display:block}
.zug input{position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:ew-resize;margin:0}.zug:focus-within{outline:3px solid var(--kupfer);outline-offset:6px}
.anz{display:flex;align-items:center;gap:22px;flex-wrap:wrap}.anz output{font:400 var(--g5)/1 Caslon,serif;color:var(--aub);min-width:2.7ch;text-align:center}
.anz button.k{width:56px;height:56px;border-radius:50%!important;border:1px solid var(--aub);background:none;font:700 var(--g3)/1 Ysabeau;color:inherit;cursor:pointer;border-radius:0}.anz button.k:hover{background:var(--aub);color:var(--tuch)}
.anz p{flex:1 1 280px;min-height:62px}.anz p b{display:block;font-size:var(--g3);line-height:1.2}

.plan{scroll-margin-top:10px;padding-top:120px}.teller{display:grid;grid-template-columns:repeat(5,1fr);list-style:none;padding:0;margin:34px 0 40px;position:relative}.teller:before{content:"";position:absolute;left:10%;right:10%;top:23px;height:1px;background:#a8a29b}
.teller button{position:relative;width:100%;background:none;border:0;padding:0 2px;cursor:pointer;text-align:center;font-size:var(--g1);font-weight:650;line-height:1.25;min-height:86px;display:block}.teller button:disabled{cursor:default;color:#6b645e}.teller i{display:block;width:48px;height:48px;margin:0 auto 8px;border-radius:50%;background:#fff;border:1px solid #8e877f;box-shadow:inset 0 0 0 8px #fff,inset 0 0 0 9px #c9c4be}.teller .da i{border-color:var(--aub);box-shadow:inset 0 0 0 7px #fff,inset 0 0 0 30px var(--aub)}.teller .jetzt i{border:1px solid var(--kupfer);box-shadow:inset 0 0 0 7px #fff,inset 0 0 0 30px var(--kupfer)}.teller .jetzt span{text-decoration:underline;text-underline-offset:5px;text-decoration-thickness:2px}
.teller em{display:block;font-style:normal;font-weight:500;overflow-wrap:anywhere}
.wahl{border:0;padding:0;margin:0;min-width:0}.wahl[hidden]{display:none}.wahl legend{padding:0;font:400 var(--g4)/1.08 Caslon,serif;letter-spacing:-.02em}.wahl legend:focus{outline:0}.feldh{min-height:470px}
.o{position:relative;cursor:pointer;display:block}.o input{position:absolute;opacity:0;inset:0;width:100%;height:100%;margin:0;cursor:pointer}
.runde{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin:32px 0 22px}.runde .o{aspect-ratio:1;border-radius:50%;background:#fff;border:1px solid var(--aub);display:grid;place-content:center;text-align:center;padding:18px;box-shadow:inset 0 0 0 3px #fff,inset 0 0 0 4px #14110f,inset 0 0 0 20px #fff,inset 0 0 0 21px #a8a29b;transition:background .15s,color .15s}.runde b{font:400 var(--g3)/1.1 Caslon,serif}.runde .o:hover{border-color:var(--aub)}
.runde .o:has(:checked){background:var(--aub);color:var(--tuch);border-color:var(--aub);box-shadow:inset 0 0 0 3px #14110f,inset 0 0 0 4px #fff,inset 0 0 0 20px #14110f,inset 0 0 0 21px #8e877f}.o:has(:focus-visible){outline:3px solid var(--kupfer);outline-offset:4px}.o input:focus-visible{outline:0}
.zeil .o{display:inline-flex;align-items:center;min-height:52px;padding:6px 18px 6px 0;font-weight:700;text-decoration:underline;text-decoration-thickness:2px;text-underline-offset:6px;margin-right:18px}.zeil .o:has(:checked){background:var(--aub);color:var(--tuch);padding-left:18px;text-decoration:none}
.rat{border-left:1px solid var(--kupfer);padding-left:18px;margin-top:20px;max-width:56ch;min-height:60px}
.saison{columns:2;column-gap:44px;margin:26px 0 12px}.saison .o{break-inside:avoid;display:grid;grid-template-columns:auto 1fr auto;align-items:center;gap:12px;min-height:54px;border-bottom:1px solid var(--fein);padding:4px 0;transition:background .15s}.saison b{font:400 var(--g3)/1.1 Caslon,serif}.saison .p{border-bottom:2px dotted #a8a29b}.saison .o:hover b{color:var(--kupfer)}.saison .z:before{content:"";display:inline-block;width:14px;height:14px;border-radius:50%;background:var(--f);margin-right:9px;vertical-align:-1px}.saison .o:has(:checked){background:var(--aub);color:var(--tuch);padding:4px 14px}.saison .o:has(:checked) b{color:inherit}
.haken{display:flex;gap:12px;align-items:flex-start;min-height:48px;padding:10px 0;cursor:pointer}.haken input,.f .haken input{width:26px;height:26px;min-height:0;padding:0;margin:2px 0 0;accent-color:var(--kupfer);flex:none}
.zelte{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;margin:32px 0 20px}.zelte .o{background:#fff;outline:1px solid var(--aub);outline-offset:-10px;border:1px solid #a8a29b;padding:34px 30px 32px;min-height:210px;transition:background .15s,color .15s}.zelte b{display:block;font:400 var(--g3)/1.15 Caslon,serif;margin-bottom:10px}.zelte .o:hover{border-color:var(--aub)}.zelte .o:has(:checked){background:var(--aub);color:#fff;border-color:var(--aub);outline-color:#8e877f}.zelte .o:has(:focus-visible){outline:3px solid var(--kupfer);outline-offset:4px}
.schreib{display:grid;grid-template-columns:1fr 1fr;gap:44px;margin-top:30px;align-items:start}.schreib .karte{padding:40px 38px 34px;margin-top:0}.f label{display:block;font-weight:700}.f input,.f textarea{width:100%;min-height:52px;border:0;border-bottom:2px solid var(--aub);background:#fff;padding:10px 12px;border-radius:0}.f textarea{min-height:88px;resize:vertical;display:block}
.f .haken{display:flex;font-weight:550}.fe{display:block;font-size:var(--g1);line-height:1.4;font-weight:700;min-height:23px;margin:4px 0 5px;color:#7d0f13}[aria-invalid=true]{border-color:currentColor!important;border-bottom-style:dashed!important}
.navi{display:flex;align-items:center;gap:24px;flex-wrap:wrap;margin-top:26px;padding-top:22px;border-top:2px solid var(--aub)}.navi .zu{background:none;border:0;min-height:56px;padding:0 6px;font-weight:700;cursor:pointer;text-decoration:underline;text-underline-offset:6px;text-decoration-thickness:2px}.navi [role=status]{flex:1 1 240px;font-weight:650}
.klein{font-size:var(--g1);max-width:62ch}
.fragen{margin-top:30px}.fragen details{border-bottom:1px solid #a8a29b}.fragen summary{cursor:pointer;min-height:64px;display:flex;align-items:center;justify-content:space-between;gap:20px;font:400 var(--g3)/1.2 Caslon,serif;list-style:none;padding:12px 0}.fragen summary::-webkit-details-marker{display:none}.fragen{border-top:1px solid var(--aub)}.fragen summary{position:relative;padding-right:56px!important;transition:color .15s}.fragen summary:hover{color:var(--kupfer)}.fragen summary:before,.fragen summary:after{content:"";position:absolute;right:4px;top:50%;width:20px;height:2px;margin-top:-1px;background:var(--kupfer);transition:transform .28s cubic-bezier(.22,1,.36,1)}.fragen summary:after{transform:rotate(90deg)}.fragen details[open] summary:after{transform:none}
@supports(interpolate-size:allow-keywords){.fragen{interpolate-size:allow-keywords}.fragen details::details-content{height:0;opacity:0;overflow:clip;transition:height .3s cubic-bezier(.22,1,.36,1),opacity .2s ease-out,content-visibility .3s allow-discrete}.fragen details[open]::details-content{height:auto;opacity:1}}
.fragen p{padding:0 0 22px;max-width:60ch}
.ende{padding-top:112px;padding-bottom:150px}
.fuss{color:var(--tuch);padding:0 var(--gr) 48px;font-size:var(--g1);display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap}.fuss a{display:inline-flex;min-height:48px;align-items:center;margin-left:20px}.fuss span:first-child{align-self:center}
#danke{padding-top:88px;padding-bottom:150px}#danke h1{font-size:var(--g5);max-width:15ch}#danke h1:focus{outline:0}.dzwei{display:grid;grid-template-columns:1fr 1.1fr;gap:52px;margin-top:64px;align-items:start}.dzwei .karte{padding:56px 44px 50px}.dzwei .karte strong{display:block;font:400 var(--g4)/1.1 Caslon,serif;margin:8px 0 20px;overflow-wrap:anywhere}
dl{display:grid;grid-template-columns:auto 1fr;margin:0}dt,dd{margin:0;padding:12px 24px 12px 0;border-bottom:1px solid var(--fein)}dd{font-weight:750;overflow-wrap:anywhere}
.wer-a{margin-top:72px}.wer-a p{margin-top:8px}
.folge{padding-left:1.3em;margin:18px 0 32px;max-width:52ch}.folge li{padding:5px 0}.knr{display:flex;gap:16px;flex-wrap:wrap;margin-top:24px}
.entwurf{border-top:1px solid var(--fein);padding:18px 0 0;font-size:var(--g1);margin-top:40px;max-width:70ch}
body.fertig .seite,body.fertig .leiste,body.fertig .kopf nav,body:not(.fertig) #danke{display:none}
.leiste{display:none}.hp{position:absolute;left:-999rem}
@media(max-width:1100px) and (min-width:861px){:root{--in:0px;--gr:84px}.plaetze .ge{display:none}.inn{padding-left:48px;padding-right:48px}}
@media(max-width:860px){:root{--gr:26px;--in:0px;--g2:18px;--g3:27px}
 .kopf{padding:8px 26px 4px}.plaetze .ge{display:none}.plaetze .st{width:20px;height:46px;margin-top:-23px;background-image:var(--stuhlk)}.kopfstuhl{width:62px;height:90px;margin-left:-31px;top:4px}.kopfstuhl.u{bottom:66px}
 .inn{padding-left:20px;padding-right:20px}.held{padding:40px 0 0}.held h1{margin-bottom:24px}.karte{margin-top:20px}.held .karte{position:relative;right:auto;top:auto;width:auto;margin:-64px 20px 0}.heldt{grid-template-columns:minmax(0,1fr);padding-top:28px}.voll img,.dazw img{height:270px}
 .abs{padding-top:84px}.gang,.gang.um{grid-template-columns:minmax(0,1fr);gap:18px;padding-top:44px}.gang.um .b{order:0}.dazw{padding-top:44px}.rollen{margin-top:24px}.rollen li{gap:10px;padding:14px 0 12px}.rollen b{font-size:var(--g1)}.rollen span{font-size:24px}
 .stimmen{grid-template-columns:minmax(0,1fr);gap:36px;margin-top:32px}.stimmen figure:first-child{padding-bottom:36px}.stimmen figure:first-child blockquote{font-size:var(--g3);line-height:1.3}.zug{height:200px;margin:20px -10px 12px}.anz p{flex-basis:100%;order:3}.anz{gap:16px}
 .plan{padding-top:84px}.teller{margin:24px -8px 28px}.teller i{width:40px;height:40px}.teller:before{top:19px}.teller button{min-height:74px}.teller em{display:none}.feldh{min-height:430px}
 .runde{grid-template-columns:1fr 1fr;gap:14px;margin-top:22px}.runde .o{padding:10px}.saison{columns:1;margin-top:16px}.saison .o{min-height:50px}.zelte{grid-template-columns:minmax(0,1fr);gap:14px;margin-top:22px}.zelte .o{min-height:0;padding:24px 26px 22px}.schreib{grid-template-columns:minmax(0,1fr);gap:26px;margin-top:14px}
 .navi{gap:12px}.navi .knopf{flex:1 1 100%;order:-1}.navi [role=status]{order:-2}.navi [role=status]{flex:1 1 100%;min-height:27px}
 .ende{padding-top:84px;padding-bottom:120px}.fuss{padding-bottom:110px}.fuss a{margin:0 18px 0 0}#danke{padding-top:64px}.dzwei{grid-template-columns:minmax(0,1fr);gap:40px;margin-top:36px}.wer-a{margin-top:52px}.knr .knopf{width:100%}
 .leiste{display:block;position:fixed;z-index:5;left:0;right:0;bottom:0;padding:10px 16px calc(10px + env(safe-area-inset-bottom));background:var(--aub);transform:translateY(110%);visibility:hidden;transition:transform .2s cubic-bezier(.22,1,.36,1),visibility .2s}.leiste.an{transform:none;visibility:visible}.leiste .knopf{width:100%;min-height:52px}}
@media(prefers-reduced-motion:reduce){*{transition:none!important;scroll-behavior:auto!important}}
*,button.knopf{font-variant-numeric:lining-nums!important}h1,h2,legend{line-height:1.05}.teller button{display:flex;flex-direction:column;align-items:center;justify-content:flex-start}.teller i{flex:none}.held .karte{top:44px}
@media(max-width:860px){.held .voll img{height:300px;object-position:38% 50%}.held .karte{top:auto}.rollen span{font-size:22px}.rollen li{gap:8px}.voll img{height:340px}}
.nb,.teller span{white-space:nowrap}.wahl legend{text-wrap:balance}.knopf{user-select:none;-webkit-user-select:none}.fragen summary:focus-visible{outline-offset:-2px}.fragen p{padding-top:4px}
@keyframes rein{from{opacity:0;transform:translateX(14px)}}.wahl{animation:rein .32s cubic-bezier(.22,1,.36,1)}@media(prefers-reduced-motion:reduce){*{animation:none!important}}
@media(max-width:860px){.fragen summary{font-size:24px;text-wrap:balance}.navi [role=status]{min-height:0}}@media(min-width:561px) and (max-width:860px){.held .voll img,.voll img,.dazw img{height:440px}}@media(max-width:560px){.rollen li{display:block;padding:15px 0 16px}.rollen li:before{display:none}.rollen span{display:block;font-size:var(--g3);margin-top:2px}}
</style></head><body>
<header class="kopf"><a href="#oben"><b>La Cocina</b></a><nav><a href="#platz" data-cta="kopf">Anfragen</a></nav></header>
<div class="raumboden" id="oben">
<div class="kopfstuhl"></div><div class="kopfstuhl u"></div>
<main class="tafel"><div class="plaetze" aria-hidden="true"></div>

<div class="seite">
<section class="held"><h1 class="inn" data-h1>An dieser Tafel sitzt der Chef neben dem Azubi.</h1>
 <div class="buehne"><figure class="voll"><img src="<?php echo esc_url( $hu_img . 'tafel.webp' ); ?>" alt="Lange schwarze Tafel mit gefalteten Servietten, Gläsern und Blumen vor hohen Fenstern" width="2200" height="1156" fetchpriority="high"></figure>
 <form class="karte" data-kf><label for="fa">Für wen decken wir?</label><input id="fa" autocomplete="organization" placeholder="Eure Firma" maxlength="40"><button class="knopf" data-cta="einstieg">Tafel decken</button></form></div>
 <div class="inn heldt"><p data-sub>Vorher haben beide gekocht: die Geschäftsführung die Zwiebeln, der Azubi die Pfanne. Kochevents für Firmen in <span class="nb">Berlin-Friedrichshain</span>, ab 11.&nbsp;Februar&nbsp;2027.</p><p class="unterbild"><b class="zahl">150</b><span>sitzen an der langen Tafel, alle in einem Raum.</span></p></div>
</section>

<section class="inn abs"><h2>Ein Abend in vier Gängen.</h2><p class="vor">Über 800 Quadratmeter auf drei Flächen. Ihr wandert durchs Haus, von der ersten Begrüßung bis zum letzten Glas.</p>
 <div class="gang"><img class="b" src="<?php echo esc_url( $hu_img . 'empfang.webp' ); ?>" alt="Gäste stehen mit Getränken beim Empfang zusammen" width="1800" height="1013" loading="lazy"><div><h3>Ankommen</h3><p>Getränk in die Hand, Schürze um. Die Köche stellen das Menü vor und teilen die Gruppen ein.</p><b class="zahl">300</b><small>Gäste passen zum Empfang ins Haus</small></div></div></section>
<figure class="voll dazw"><img src="<?php echo esc_url( $hu_img . 'viele.webp' ); ?>" alt="Eine große Gruppe kocht gemeinsam an einer langen Kochinsel" width="1800" height="1012" loading="lazy"></figure>
<section class="inn"><div class="gang" style="align-items:start"><div><h3>Kochen</h3><p>Jede Gruppe übernimmt einen Teil des Menüs. Wer nicht an den Herd mag, deckt, probiert oder mixt.</p></div><div><b class="zahl" style="margin:0">100</b><small>kochen gleichzeitig an den Inseln</small></div></div>
 <div class="gang um"><img class="b" src="<?php echo esc_url( $hu_img . 'tafelraum.webp' ); ?>" alt="Heller Raum mit langen gedeckten Tischen, grauen Sesseln und hohen Fenstern" width="1800" height="1237" loading="lazy"><div><h3>Essen</h3><p>Alle sitzen zusammen und essen, was sie selbst gekocht haben. Den Abwasch machen wir.</p></div></div>
 <div class="gang"><img class="b" src="<?php echo esc_url( $hu_img . 'kueche-gaeste.webp' ); ?>" alt="Zwei Gäste und ein Koch unterhalten sich an der Kochinsel" width="1800" height="1013" loading="lazy"><div><h3>Bleiben</h3><p>Zeit für eine Rede, für Gespräche oder euer eigenes Programm.</p></div></div>
 <p class="klein" style="padding-top:32px">Die Fotos zeigen unsere Häuser in Hannover und Bremen. Berlin öffnet im Februar 2027.</p></section>

<section class="inn abs"><h2>Am Herd gibt es keine Hierarchie.</h2><p class="vor">Nach zehn Minuten redet niemand mehr über die Arbeit, und alle reden miteinander.</p>
 <ul class="rollen" data-rollen aria-live="polite"><li><b>Geschäftsführung</b><span></span></li><li><b>Azubi</b><span></span></li><li><b>Vertrieb</b><span></span></li><li><b>Buchhaltung</b><span></span></li></ul>
 <button class="knopf leer" type="button" data-misch>Aufgaben neu verteilen</button></section>
<figure class="voll dazw"><img src="<?php echo esc_url( $hu_img . 'schuerzen.webp' ); ?>" alt="Gäste in La-Cocina-Schürzen mit Namensschildern stehen gemeinsam am Tisch" width="1800" height="1283" loading="lazy" style="object-position:50% 30%"></figure>

<section class="inn abs buch"><h2>Was andere ins Gästebuch schreiben.</h2>
 <div class="stimmen"><figure><blockquote>„Wir waren mit 30 Kollegen da und waren vom ersten Moment an begeistert. Toller Empfang, viel Spaß beim Kochen, gute Gespräche, vor allem aber leckeres Essen in einer tollen Atmosphäre.“</blockquote><figcaption>Jürgen Brandt, Bremen, Dezember&nbsp;2026</figcaption></figure>
 <figure><blockquote>„Teambuilding und Feinkost vom Feinsten. Ist zwar Chefs Entscheidung aber wenn’s nach mir geht gerne jedes Jahr wieder“</blockquote><figcaption>Kevin Wachsmann, Hannover, Dezember&nbsp;2026</figcaption></figure>
 <figure><blockquote>„Ich war echt skeptisch und fand es hervorragend. Hat echt Spaß gemacht!“</blockquote><figcaption>I. K., Hamburg, November&nbsp;2026</figcaption></figure></div>
 <div class="note" style="margin-top:56px"><b class="zahl">5,0</b><p>Sterne bei Google, aus über 18.000 Bewertungen in Hamburg, Hannover, Bremen und Wien. Berlin kommt im Februar dazu.</p></div></section>

<section class="inn plan" id="platz"><form id="flow" novalidate>
 <h2 class="hp">Eure Anfrage</h2>
 <ol class="teller" data-teller></ol>
 <p class="hp" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></p>
 <div class="feldh">
 <fieldset class="wahl" data-s="gaeste"><legend tabindex="-1">Zieht die Tafel aus, bis alle sitzen.</legend>
  <div class="zug"><canvas data-c aria-hidden="true"></canvas><input type="range" min="0" max="1000" value="500" aria-label="Anzahl Gäste" data-r></div>
  <div class="anz"><button class="k" type="button" data-m aria-label="Weniger Gäste">−</button><output data-o>50</output><button class="k" type="button" data-p aria-label="Mehr Gäste">+</button><p data-t aria-live="polite"></p></div></fieldset>
 <fieldset class="wahl" data-s="anlass" hidden><legend tabindex="-1">Was kommt auf den Teller?</legend><div class="runde" data-anlass></div><div class="zeil"><label class="o"><input type="radio" name="anlass" value="offen">Wissen wir noch nicht</label></div><p class="rat" data-rat aria-live="polite"></p></fieldset>
 <fieldset class="wahl" data-s="monat" hidden><legend tabindex="-1">Wann soll serviert werden?</legend><p class="vor">Der Monat genügt. Rechts steht, was dann in Deutschland Saison hat.</p><div class="saison" data-saison></div><div class="zeil"><label class="o"><input type="radio" name="monat" value="frueh">So früh wie möglich</label><label class="o"><input type="radio" name="monat" value="offen">Noch offen</label></div><label class="haken"><input type="checkbox" name="mittag">Lieber mittags als abends</label><p class="klein">Jede Fläche gibt es pro Abend nur einmal.</p></fieldset>
 <fieldset class="wahl" data-s="wer" hidden><legend tabindex="-1">Wessen Karte steht auf dem Tisch?</legend><div class="zelte" data-wer></div></fieldset>
 <fieldset class="wahl" data-s="kontakt" hidden><legend tabindex="-1">Schreibt eure Tischkarte.</legend><p class="vor" data-satz></p>
  <div class="schreib"><div class="karte"><label for="firma" data-lf>Firma</label><input id="firma" name="firma" autocomplete="organization" maxlength="60" aria-describedby="e-firma"><span class="fe" id="e-firma"></span><label for="name">Euer Gastgeber</label><input id="name" name="name" autocomplete="name" placeholder="Vor- und Nachname" maxlength="60" aria-describedby="e-name"><span class="fe" id="e-name"></span></div>
  <div class="f"><label for="email">E-Mail-Adresse</label><input id="email" name="email" type="email" inputmode="email" autocomplete="email" aria-describedby="e-email"><span class="fe" id="e-email"></span><label for="tel" data-lt>Telefon (freiwillig)</label><input id="tel" name="tel" type="tel" inputmode="tel" autocomplete="tel" aria-describedby="e-tel"><span class="fe" id="e-tel"></span><label class="haken" style="font-weight:550"><input type="checkbox" name="anruf">Ruft uns lieber an</label><label for="notiz">Was sollten wir wissen? (freiwillig)</label><textarea id="notiz" name="notiz" rows="2" maxlength="800"></textarea></div></div>
  <label class="haken"><input type="checkbox" name="news">Schickt mir gelegentlich Neues zu Events in Berlin. Jederzeit abbestellbar.</label>
  <p class="klein">Bis zu eurer Zusage ist nichts verbindlich. Wir nutzen eure Angaben nur für diese Anfrage. <a href="https://lacocina.de/datenschutz/">Datenschutz</a></p></fieldset>
 </div>
 <div class="navi"><button class="knopf" type="button" data-w></button><button class="zu" type="button" data-z>Zurück</button><span role="status" data-h></span></div>
</form></section>

<section class="inn ende"><h2>Was ihr vorher wissen wollt.</h2><div class="fragen">
 <details name="fragen" open><summary>Was kostet ein Abend?</summary><p>Das hängt von Gästezahl, Menü und Fläche ab. Den genauen Preis bekommt ihr mit dem Angebot.</p></details>
 <details name="fragen"><summary>Müssen alle kochen können?</summary><p>Nein. Die Köche zeigen jeden Handgriff. Wer nicht an den Herd möchte, findet eine andere Aufgabe.</p></details>
 <details name="fragen"><summary>Vegetarisch, vegan oder Allergien?</summary><p>Gebt uns vorab Bescheid, wir planen das direkt im Menü ein.</p></details>
 <details name="fragen"><summary>Können wir schon vor der Eröffnung anfragen?</summary><p>Ja, ab sofort, für alle Termine nach dem 11. Februar 2027.</p></details>
 <details name="fragen"><summary>Wir sind eine Agentur. Was bekommen wir?</summary><p>Raumpläne und technische Angaben. Wählt in der Anfrage „Kunde unserer Agentur“.</p></details>
 <details name="fragen"><summary>Wo sitzt ihr?</summary><p>Koppenstraße 8 in Berlin-Friedrichshain.</p></details></div></section>
</div>

<section class="inn" id="danke" aria-labelledby="dh"><h1 id="dh" tabindex="-1">Eure Anfrage liegt in Berlin auf dem Tisch.</h1>
 <div class="dzwei"><div class="karte"><span>Dieser Platz ist für</span><strong data-d="firma"></strong><span data-d="karte"></span></div>
 <dl><dt>Gäste</dt><dd data-d="gaeste"></dd><dt>Anlass</dt><dd data-d="anlass"></dd><dt>Aufbau</dt><dd data-d="aufbau"></dd><dt>Wann</dt><dd data-d="monat"></dd><dt>Kontakt</dt><dd data-d="kontakt"></dd></dl></div>
 <div class="wer-a"><h2 style="font-size:var(--g3)">Antwort bekommt ihr aus Berlin.</h2><p>Unser Team meldet sich <span data-d="weg"></span></p></div>
 <h2 style="font-size:var(--g3);margin-top:56px">Das passiert jetzt</h2><ol class="folge"><li>Unser Berliner Team prüft euren Monat im Kalender.</li><li>Ihr bekommt ein Angebot mit Ablauf, Menü und Preis.</li><li>Ihr entscheidet in Ruhe.</li></ol>
 <h2 style="font-size:var(--g3)">Sagt es schon mal eurem Team</h2><div class="knr"><a class="knopf" data-team href="#">Mail ans Team öffnen</a><button class="knopf leer" type="button" data-kopie>Text für den Chat kopieren</button></div><p class="klein" role="status" data-kok style="margin-top:12px;white-space:pre-line"></p>
 <p class="entwurf">Nur im Entwurf: Es wurde nichts verschickt. Auf der fertigen Seite geht eine Kopie an eure E-Mail-Adresse. <button type="button" class="zu" data-neu style="background:none;border:0;padding:0;min-height:48px;font-weight:700;text-decoration:underline;cursor:pointer">Zurück zur Seite</button></p></section>
</main></div>
<footer class="fuss"><span>La Cocina GmbH · Koppenstraße 8 · 10243 Berlin</span><span><a href="https://lacocina.de/impressum/">Impressum</a><a href="https://lacocina.de/datenschutz/">Datenschutz</a></span></footer>
<div class="leiste" data-leiste><a class="knopf" href="#platz" data-cta="leiste">Tafel decken</a></div>
<script>
const $=s=>document.querySelector(s),$$=s=>document.querySelectorAll(s),RUHIG=matchMedia('(prefers-reduced-motion:reduce)').matches;
const K=innerWidth<600?[[0,10],[620,50],[880,150],[940,300],[1000,1000]]:[[0,10],[500,50],[860,150],[940,300],[1000,1000]];
const auf=(v,a,b)=>{let i=1;while(i<4&&v>K[i][a])i++;const p=K[i-1],q=K[i];return p[b]+(q[b]-p[b])*(v-p[a])/(q[a]-p[a])};
const uri=s=>`url("data:image/svg+xml,${encodeURIComponent(s)}")`;
const STUHL='<path d="M84 50H33c-8 0-13 5-13 13v42c0 8 5 13 13 13h51"/><path d="M33 43c-15 0-21 8-22 20-1 14-1 28 0 42 1 12 7 20 22 20"/><path d="M30 48c-10 0-14 6-15 16-1 13-1 27 0 40 1 10 5 16 15 16"/>';
const svg=(b,g,o='')=>uri(`<svg xmlns="http://www.w3.org/2000/svg" viewBox="${b}" preserveAspectRatio="none" fill="none" stroke="#a69e95" stroke-width="1.1"${o}>${g}</svg>`),W0=document.documentElement.style;
W0.setProperty('--stuhl',svg('10 41 66 80',STUHL));W0.setProperty('--stuhlk',svg('9 40 40 92',STUHL,' vector-effect="non-scaling-stroke"').replace('1.1','2'));
$$('.kopfstuhl').forEach(e=>e.style.background=uri(`<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 84 120" fill="none" stroke="#a69e95" stroke-width="1.1"><g transform="translate(126 10) rotate(90)">${STUHL}</g></svg>`)+' 0 0/100% 100%');

/* Gedecke als feine Planzeichnung. Jeder Platz ist Stuhl und Gedeck zusammen; zwischen den großen Fotos wird gleichmäßig verteilt, nie angeschnitten. */
W0.setProperty('--gedeck',uri('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 24 132 120" fill="none" stroke="#8e877f" stroke-width=".9" stroke-linecap="round" stroke-linejoin="round"><circle cx="60" cy="84" r="41"/><circle cx="60" cy="84" r="39.2"/><circle cx="60" cy="84" r="27"/><path d="M92 30.500H54c-4 0-5 1.200-8 2.600-3 1.400-5 1.900-9 1.900H22M36 26H22M36 29H22M36 32H22M36 26c5 0 7 1 10 2.200 3 1.400 4 2.300 8 2.300"/><path d="M92 136.500H56v3.500H28c-5 0-8-1.200-9-3.500h37M92 136.500c2.500 0 2.500 3.500 0 3.500H56"/><circle cx="117" cy="42" r="11"/><circle cx="117" cy="42" r="9.600"/><circle cx="117" cy="42" r="2.200"/></svg>'));
const P=$('.plaetze'),TA=$('.tafel'),da=RUHIG?null:new IntersectionObserver(e=>e.forEach(x=>{if(x.isIntersecting){x.target.classList.add('da');da.unobserve(x.target)}}),{rootMargin:'0px 0px -8% 0px'});
const decken=()=>{const o=TA.getBoundingClientRect(),H=o.height,eng=innerWidth<861?118:160,teile=[];let y=0;$$('.tafel .voll').forEach(v=>{const b=v.getBoundingClientRect();if(!b.height)return;teile.push([y,b.top-o.top,1],[b.top-o.top,b.bottom-o.top,0]);y=b.bottom-o.top});teile.push([y,H,1]);
 const soll=[];teile.forEach(([a,b,g],i)=>{if(!i)a+=24;if(i==teile.length-1)b-=24;const h=b-a,m=Math.max(1,Math.floor(h/eng));for(let k=0;k<m;k++)for(const s of['l','r']){const m1=a+h/m*(k+.5);soll.push(['st '+s,m1]);if(g)soll.push(['ge '+s,m1])}});
 const alt={};[...P.children].forEach(e=>(alt[e.dataset.a]||=[]).push(e));soll.forEach(([a,m])=>{let e=(alt[a]||[]).shift();if(!e){e=document.createElement('i');e.className=a;e.dataset.a=a;P.append(e);da?da.observe(e):e.classList.add('da')}e.style.top=Math.round(m)+'px'});Object.values(alt).flat().forEach(e=>e.remove())};
new ResizeObserver(decken).observe($('.tafel'));

/* Botschaft passend zur Anzeige */
const MOTIV=new URLSearchParams(location.search).get('motiv'),MO={agentur:['An dieser Tafel sitzen eure Gäste.','Erst kochen sie zusammen, dann essen sie zusammen. Drei Flächen in Berlin-Friedrichshain für Agenturen und Veranstalter, ab 11. Februar 2027.'],feier:['Erst kochen, dann an die Tafel.','Jubiläum, Jahresabschluss oder Dank ans Team. Kochevents für Firmen in Berlin-Friedrichshain, ab 11. Februar 2027.']}[MOTIV];
if(MO){$('[data-h1]').textContent=MO[0];$('[data-sub]').textContent=MO[1]}

/* Aufgaben: die erste Verteilung ist die aus dem Text */
const AUF=['schneidet die Zwiebeln','führt die Pfanne','rührt die Soße','richtet die Teller an'];let dreh=0;
const rollen=()=>$$('[data-rollen] span').forEach((e,i)=>e.textContent=AUF[(i+dreh)%4]);rollen();
$('[data-misch]').onclick=()=>{dreh=(dreh+1)%4;const u=$('[data-rollen]');u.classList.add('w');setTimeout(()=>{rollen();u.classList.remove('w')},RUHIG?0:170)};

/* Häufige Fragen: ältere Browser kennen die Gruppe am name nicht */
$$('.fragen details').forEach(d=>d.addEventListener('toggle',()=>{if(d.open)$$('.fragen details[open]').forEach(e=>{if(e!==d)e.open=false})}));

/* Fragen */
const ANL=[['teamevent','Team&shy;event','ein Teamevent'],['feier','Firmen&shy;feier','eine Firmenfeier'],['empfang','Kunden&shy;abend','einen Kundenabend'],['konferenz','Abend zur Konferenz','einen Abend zur Konferenz']];
const MON=[['02','Februar','Grünkohl','#3f6b3a','ab 12.02.'],['03','März','Bärlauch','#6d9a3c'],['04','April','Spargel','#d8d29a'],['05','Mai','Rhabarber','#c4566a'],['06','Juni','Erdbeeren','#c8322b'],['07','Juli','Kirschen','#7d1530'],['08','August','Tomaten','#d5472c'],['09','September','Pflaumen','#5b3b78'],['10','Oktober','Kürbis','#dd8224'],['11','November','Rote Bete','#7a1f45'],['12','Dezember','Rosenkohl','#6b8a45']];
const WER=[['firma','Unser Unternehmen','Team, Abteilung oder die ganze Firma'],['agentur','Kunde unserer Agentur','Mit Raumplänen und technischen Angaben'],['veranstalter','Verband oder Veranstalter','Kongress, Messe oder Mitgliederabend']];
$('[data-anlass]').innerHTML=ANL.map(a=>`<label class="o"><input type="radio" name="anlass" value="${a[0]}"><b>${a[1]}</b></label>`).join('');
$('[data-saison]').innerHTML=MON.map(m=>`<label class="o"><input type="radio" name="monat" value="${m[0]}"><b>${m[1]}</b><span class="p"></span><span class="z" style="--f:${m[3]}">${m[2]}</span></label>`).join('');
$('[data-wer]').innerHTML=WER.map(a=>`<label class="o"><input type="radio" name="wer" value="${a[0]}"><b>${a[1]}</b><span>${a[2]}</span></label>`).join('');
const S=['gaeste','anlass','monat','wer','kontakt'],NAME=['Gäste','Anlass','Monat','Für wen','Karte'],F=$('#flow'),KEY='lc_tafel_1';
let st={s:0,max:0,g:0,a:{}};try{st=Object.assign(st,JSON.parse(sessionStorage.getItem(KEY)||'{}'))}catch{}
if(MOTIV==='agentur'&&!st.a.wer)st.a.wer='agentur';
const merke=()=>{try{sessionStorage.setItem(KEY,JSON.stringify(st))}catch{}},rein=t=>t.replace(/&shy;/g,''),zahl=n=>n.toLocaleString('de-DE');
const anlass=()=>rein((ANL.find(a=>a[0]===st.a.anlass)||[,'Noch offen'])[1]),monat=()=>{const m=MON.find(m=>m[0]===st.a.monat);return m?m[1]+' 2027':st.a.monat==='frueh'?'So früh wie möglich':'Noch offen'};
const aufbau=()=>n>300?'Persönliche Planung':n>150||st.a.anlass==='empfang'||st.a.anlass==='konferenz'?'Empfang mit offenen Kochstationen':n>100?'In Gruppen kochen, dann an die Tafel':'Zusammen kochen, dann an die Tafel';
const antwort=i=>i==0?(st.max>0?zahl(n):''):i==1?(st.a.anlass?(st.a.anlass==='offen'?'offen':anlass()):''):i==2?(st.a.monat?(st.a.monat==='frueh'?'bald':monat().replace(' 2027','').replace('Noch ','')):''):i==3?({firma:'Firma',agentur:'Agentur',veranstalter:'Verband'}[st.a.wer]&&st.max>3?{firma:'Firma',agentur:'Agentur',veranstalter:'Verband'}[st.a.wer]:''):'';
$('[data-teller]').innerHTML=NAME.map((t,i)=>`<li><button type="button" data-i="${i}"><i></i><span>${t}</span><em></em></button></li>`).join('');
const teller=()=>$$('[data-teller] button').forEach((b,i)=>{const a=antwort(i);b.disabled=i>st.max;b.classList.toggle('da',!!a&&i!=st.s);b.classList.toggle('jetzt',i==st.s);i==st.s?b.setAttribute('aria-current','step'):b.removeAttribute('aria-current');b.querySelector('em').textContent=a});
const hinweis=t=>$('[data-h]').textContent=t;
function rat(){const a=st.a.anlass;$('[data-rat]').innerHTML=a?`Unser Vorschlag für ${zahl(n)} ${n==1?'Gast':'Gäste'}: <b>${aufbau()}.</b>`:''}
function satz(){const m=MON.find(m=>m[0]===st.a.monat),art=(ANL.find(a=>a[0]===st.a.anlass)||[,,'einen Abend'])[2];$('[data-satz]').textContent=`Ihr plant ${art} für ${zahl(n)} ${n==1?'Gast':'Gäste'}${m?` im ${m[1]} 2027`:st.a.monat==='frueh'?', so früh wie möglich':''}. Wohin dürfen wir das Angebot schicken?`;$('[data-lf]').textContent={agentur:'Agentur',veranstalter:'Verband oder Veranstalter'}[st.a.wer]||'Firma'}
let seit=0,ruhe; /* kurze Ruhe nach dem Wechsel, damit ein zweiter Klick nichts Neues trifft */
function zeige(i,fokus=true){st.s=i;st.max=Math.max(st.max,i);merke();seit=performance.now();$$('.wahl').forEach(f=>f.hidden=f.dataset.s!==S[i]);const fh=$('.feldh');fh.style.pointerEvents='none';clearTimeout(ruhe);ruhe=setTimeout(()=>fh.style.pointerEvents='',450);$('[data-z]').style.visibility=i?'visible':'hidden';hinweis('');knopf();teller();if(i==0)requestAnimationFrame(()=>male(l));if(i==1)rat();if(i==4)satz();
 if(fokus){const t=$('[data-teller]').getBoundingClientRect().top;if(Math.abs(t-22)>40)scrollTo({top:scrollY+t-22,behavior:RUHIG?'auto':'smooth'});$(`[data-s=${S[i]}] legend`).focus({preventScroll:true})}}
const knopf=()=>$('[data-w]').textContent=st.s==0?`Weiter mit ${zahl(n)} ${n==1?'Gast':'Gästen'}`:st.s==4?'Anfrage nach Berlin schicken':'Weiter';
$('[data-teller]').onclick=e=>{const b=e.target.closest('button');if(b&&!b.disabled)zeige(+b.dataset.i)};
$('[data-z]').onclick=()=>zeige(st.s-1);
$('[data-w]').onclick=()=>{if(performance.now()-seit<600)return; /* Doppelklick löst nie den nächsten Schritt aus */
 const s=S[st.s];if(s!=='gaeste'&&s!=='kontakt'&&!st.a[s])return hinweis({anlass:'Wählt noch einen Teller aus.',monat:'Wählt noch einen Monat aus.',wer:'Wählt noch eine Karte aus.'}[s]);
 st.s<4?zeige(st.s+1):senden()};
F.onsubmit=e=>{e.preventDefault();if(st.s==4)senden()};
F.addEventListener('change',e=>{const t=e.target;if(!t.name||t.name==='website')return;st.a[t.name]=t.type==='checkbox'?t.checked:t.value;merke();hinweis('');if(t.name==='anlass')rat();if(t.name==='anruf'){$('[data-lt]').textContent=t.checked?'Telefon':'Telefon (freiwillig)';if(!t.checked)fehler('tel','')}teller()});
F.addEventListener('input',e=>{const t=e.target;if(['firma','name','email','tel','notiz'].includes(t.name)){st.a[t.name]=t.value;merke();if(t.getAttribute('aria-invalid')&&!pruef(t.name))fehler(t.name,'')}});

/* Meldungen: beim Verlassen nur, wenn etwas drinsteht. Leere Felder erst beim Absenden. */
const pruef=k=>{const v=(st.a[k]||'').trim();return k==='firma'?(v?'':'Wie heißt ihr?'):k==='name'?(v?'':'Wer lädt ein?'):k==='email'?(!v?'Wohin soll das Angebot?':/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v)?'':'Da fehlt noch etwas, zum Beispiel name@firma.de'):st.a.anruf&&!v?'Unter welcher Nummer erreichen wir euch?':v&&v.replace(/\D/g,'').length<6?'Die Nummer ist noch zu kurz.':''};
const fehler=(k,t)=>{$('#e-'+k).textContent=t;t?$('#'+k).setAttribute('aria-invalid','true'):$('#'+k).removeAttribute('aria-invalid')};
['email','tel'].forEach(k=>$('#'+k).addEventListener('blur',()=>{if($('#'+k).value.trim())fehler(k,pruef(k))}));
let text='';
function senden(){if(F.website.value)return;const f=['firma','name','email','tel'].filter(k=>{const t=pruef(k);fehler(k,t);return t});if(f.length){$('#'+f[0]).focus();return hinweis(f.length==1?'Ein Feld fehlt noch.':`${f.length} Felder fehlen noch.`)}hinweis('');try{history.pushState({d:1},'','#danke')}catch{}danke()}
function danke(){const a=st.a,d={firma:a.firma.trim(),karte:`La Cocina Berlin, ${monat()}`,gaeste:zahl(n),anlass:anlass(),aufbau:aufbau(),monat:monat()+(a.mittag?', lieber mittags':''),kontakt:`${a.name.trim()}, ${a.email.trim()}`,weg:a.anruf?`telefonisch unter ${a.tel.trim()}.`:`per Mail an ${a.email.trim()}.`};if(!MON.some(m=>m[0]===a.monat))d.karte='La Cocina Berlin';
 for(const k in d)$(`[data-d=${k}]`).textContent=d[k];
 text=`Wir gehen kochen! Ich habe bei La Cocina in Berlin für ${zahl(n)} Gäste angefragt${MON.some(m=>m[0]===a.monat)?', für '+monat():''}. Erst kochen wir zusammen, dann sitzen wir an einer Tafel. Der Termin steht noch nicht fest. Wer isst vegetarisch oder hat Allergien?`;$('[data-team]').href='mailto:?subject='+encodeURIComponent('Wir gehen kochen')+'&body='+encodeURIComponent(text);
 document.body.classList.add('fertig');document.title='Anfrage angekommen · La Cocina Berlin';scrollTo({top:0,behavior:'instant'});$('#dh').focus({preventScroll:true})}
const zur=()=>{document.body.classList.remove('fertig');document.title='Kochevents für Firmen in Berlin · La Cocina'};
addEventListener('popstate',e=>{if(e.state&&e.state.d)danke();else if(document.body.classList.contains('fertig')){zur();zeige(4)}});
$('[data-neu]').onclick=()=>{zur();try{history.replaceState(null,'',location.pathname+location.search)}catch{}zeige(0,false);scrollTo({top:0,behavior:'instant'})};
$('[data-kopie]').onclick=async()=>{const o=$('[data-kok]');try{await navigator.clipboard.writeText(text);o.textContent='Kopiert. Jetzt im Chat einfügen.'}catch{o.textContent=text}};

/* Tafel ausziehen */
const c=$('[data-c]'),x=c.getContext('2d'),r=$('[data-r]');let n=50,l=0,raf;
function male(v){const d=Math.min(2,devicePixelRatio),W=c.clientWidth,H=c.clientHeight;c.width=W*d;c.height=H*d;x.scale(d,d);const g=16,x1=Math.max(g+70,g+(W-g-34)*v/1000);
 const h=Math.min(150,H*(W<500?.42:.5)),y=(H-h)/2;x.lineCap='round';
 if(n<=150){const s=Math.ceil((n-0)/2),st=(x1-g)/s,b=Math.min(st*.78,58);for(let i=0;i<n;i++){const o=i%2,cx=g+st*(Math.floor(i/2)+.5);x.fillStyle='#fff';const t=b*.9;x.beginPath();x.roundRect(cx-b/2,o?y+h-b*.35:y-t+b*.35,b,t,b*.22);x.fill();x.strokeStyle='#14110f';x.lineWidth=1;x.stroke();x.beginPath();const yy=o?y+h+t-b*.32:y-t+b*.32;x.moveTo(cx-b*.42,yy);x.quadraticCurveTo(cx,yy+(o?b*.16:-b*.16),cx+b*.42,yy);x.stroke()}
  x.fillStyle='#fff';x.strokeStyle='#14110f';x.lineWidth=1.4;x.beginPath();x.roundRect(g-6,y,x1-g+12,h,3);x.fill();x.stroke();
  for(let i=0;i<n;i++){const o=i%2,cx=g+st*(Math.floor(i/2)+.5),q=Math.min(b*.46,24),cy=o?y+h-q-7:y+q+7;x.fillStyle=i==0?'#a3161a':'#fff';x.strokeStyle=i==0?'#a3161a':'#14110f';x.lineWidth=.9;x.beginPath();x.arc(cx,cy,q,0,7);x.fill();x.stroke();if(q>7){x.beginPath();x.arc(cx,cy,q*.64,0,7);x.stroke()}}
 }else{const m=Math.ceil(n/8),R=x1-g,A=R*(H-30)/m,z=Math.sqrt(A);const sp=Math.max(1,Math.round(R/z)),ze=Math.ceil(m/sp),sx=R/sp,sy=(H-24)/ze,rr=Math.min(sx,sy)*.2;let k=n;for(let i=0;i<m;i++){const cx=g+sx*(i%sp+.5),cy=12+sy*(Math.floor(i/sp)+.5);x.fillStyle='#fff';x.strokeStyle='#14110f';x.lineWidth=1;x.beginPath();x.arc(cx,cy,rr,0,7);x.fill();x.stroke();for(let j=0;j<8&&k>0;j++,k--){const w=j*Math.PI/4;x.fillStyle=i+j==0?'#a3161a':'#14110f';x.beginPath();x.arc(cx+Math.cos(w)*rr*1.75,cy+Math.sin(w)*rr*1.75,Math.max(1.1,rr*.34),0,7);x.fill()}}}
 x.fillStyle='#14110f';x.beginPath();x.arc(Math.min(W-24,x1+12),H/2,24,0,7);x.fill();x.strokeStyle='#fff';x.lineWidth=1.6;const hx=Math.min(W-24,x1+12);x.beginPath();x.moveTo(hx-5,H/2-8);x.lineTo(hx-12,H/2);x.lineTo(hx-5,H/2+8);x.moveTo(hx+5,H/2-8);x.lineTo(hx+12,H/2);x.lineTo(hx+5,H/2+8);x.stroke()}

function setze(v,q){n=Math.max(1,Math.min(1000,v));st.g=n;const i=q=='r'?+r.value:Math.max(0,auf(n,1,0));if(q!='r')r.value=i;$('[data-o]').textContent=zahl(n);r.setAttribute('aria-valuetext',n+' Gäste');
 $('[data-t]').innerHTML=n<=100?'<b>Ihr sitzt alle zusammen.</b>Vorher kocht ihr gleichzeitig an den Inseln.':n<=150?'<b>Ihr sitzt alle an einer Tafel.</b>150 Plätze hat sie. An den Inseln stehen bis zu 100 gleichzeitig.':n<=300?'<b>Jetzt steht ihr besser.</b>Als Empfang mit offenen Kochstationen passen bis zu 300 ins Haus.':'<b>Das planen wir mit euch persönlich.</b>Schickt uns die Zahl, wir melden uns mit einem Vorschlag.';
 knopf();teller();cancelAnimationFrame(raf);const von=l,t0=performance.now();if(RUHIG){l=i;return male(l)}(function f(t){const p=Math.min(1,Math.max(0,(t-t0)/220));l=von+(i-von)*(1-(1-p)**3);male(l);if(p<1)raf=requestAnimationFrame(f)})(t0)}
r.oninput=()=>{const v=auf(+r.value,0,1);setze(v>300?Math.round(v/50)*50:v>50?Math.round(v/5)*5:Math.round(v),'r')};r.onchange=merke;
$('[data-m]').onclick=()=>{setze(n-(n>100?10:n>20?5:1));merke()};$('[data-p]').onclick=()=>{setze(n+(n>=100?10:n>=20?5:1));merke()};
$('#fa').oninput=e=>{st.a.firma=e.target.value;$('#firma').value=e.target.value;merke()};
$('[data-kf]').onsubmit=e=>{e.preventDefault();zeige(st.s)};$$('a[href="#platz"]').forEach(a=>a.onclick=e=>{e.preventDefault();zeige(st.s)});
for(const[k,v]of Object.entries(st.a)){F.querySelectorAll(`[name="${k}"]`).forEach(e=>e.type==='radio'?e.checked=e.value===v:e.type==='checkbox'?e.checked=v:e.value=v)}if(st.a.firma)$('#fa').value=st.a.firma;if(st.a.anruf)$('[data-lt]').textContent='Telefon';
setze(st.g||50);zeige(Math.min(st.s,4),false);if(location.hash==='#danke'){if(!['firma','name','email','tel'].some(pruef))danke();else history.replaceState(null,'',location.pathname+location.search)}
let br=innerWidth;addEventListener('resize',()=>{if(br!==innerWidth){br=innerWidth;male(l)}});
/* Leiste auf dem Handy: nach dem Einstieg, nicht während der Fragen */
const L=$('[data-leiste]'),sicht={};new IntersectionObserver(e=>{e.forEach(x=>sicht[x.target.id||'held']=x.isIntersecting);L.classList.toggle('an',!sicht.held&&!sicht.platz)}).observe($('.held'));
const io=new IntersectionObserver(e=>{sicht.platz=e[0].isIntersecting;L.classList.toggle('an',!sicht.held&&!sicht.platz)});io.observe($('#platz'));

</script></body></html>
