<?php
/**
 * Entwurf „Die Tafel“, Fassung 2 bei Kerzenlicht: Event-Landingpage La Cocina Berlin als eigenständiges Dokument.
 * Wird nur von template-event-berlin.php nach der Passwortprüfung geladen. Sendet nichts.
 *
 * @package Blocksy_Child
 */

defined( 'ABSPATH' ) || exit;

$hu_base = get_stylesheet_directory_uri();
$hu_img  = $hu_base . '/assets/img/la-cocina-tafel/';
?>
<!doctype html><html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex, nofollow">
<title>Kochevents für Firmen in Berlin · La Cocina</title><meta name="description" content="Zusammen kochen, zusammen an einer Tafel sitzen: Kochevents für Firmen in Berlin-Friedrichshain, ab 12. Februar 2027.">
<style>
@font-face{font-family:Caslon;src:url(<?php echo esc_url( $hu_base . '/fonts/LibreCaslonCondensed-var-latin.woff2' ); ?>) format("woff2");font-weight:400 700;font-display:swap}
@font-face{font-family:Ysabeau;src:url(<?php echo esc_url( $hu_base . '/fonts/Ysabeau-var-latin.woff2' ); ?>) format("woff2");font-weight:100 900;font-display:swap}
:root{color-scheme:light;--aub:#14110f;--tuch:#faf8f5;--kupfer:#a3161a;--fein:#dcd9d5;--gr:max(84px,calc((100vw - 1240px)/2));--in:150px;
 --g1:16px;--g2:20px;--g3:30px;--g4:clamp(42px,5vw,68px);--g5:clamp(52px,7vw,104px)}
*{box-sizing:border-box;margin:0}html{scroll-behavior:smooth;-webkit-text-size-adjust:100%}
body{font:480 var(--g2)/1.5 Ysabeau,sans-serif;font-feature-settings:"lnum";color:var(--aub);background:var(--aub);overflow-x:clip}
h1,h2{font-family:Caslon,serif;font-weight:400;line-height:1;letter-spacing:-.018em;text-wrap:balance}h1{font-size:var(--g5)}h2{font-size:var(--g4)}
img{display:block;width:100%;height:100%;object-fit:cover}:focus-visible{outline:3px solid var(--kupfer);outline-offset:4px}
.kopf{display:flex;justify-content:space-between;padding:22px var(--gr) 26px;color:var(--tuch);font-size:var(--g2);font-weight:700}
.kopf b{font:400 var(--g3)/1 Caslon,serif;}
.raumboden{position:relative;padding-top:48px;overflow-x:clip;padding-bottom:110px}
.kopfstuhl{position:absolute;left:50%;width:196px;height:196px;margin-left:-98px;top:-66px;background:url(<?php echo esc_url( $hu_img . 'stuhl-o.webp' ); ?>) 0 0/100%}.kopfstuhl.u{top:auto;bottom:-2px;background-image:url(<?php echo esc_url( $hu_img . 'stuhl-u.webp' ); ?>)}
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
.plaetze{position:absolute;inset:0;pointer-events:none}.plaetze.st{z-index:-1}.plaetze i{position:absolute;opacity:0;background:0 0/100% no-repeat;transition:opacity .6s ease-out,transform .9s cubic-bezier(.22,1,.36,1)}.plaetze .da{opacity:1;transform:none!important}
.plaetze .stl,.plaetze .str{width:180px;height:180px;margin-top:-90px}.plaetze .stl{left:-100px;transform:translateX(-34px)}.plaetze .str{right:-100px;transform:translateX(34px)}.plaetze .stl.da{background-image:url(<?php echo esc_url( $hu_img . 'stuhl-l.webp' ); ?>)}.plaetze .str.da{background-image:url(<?php echo esc_url( $hu_img . 'stuhl-r.webp' ); ?>)}
.plaetze .gel,.plaetze .ger{width:166px;height:166px;margin-top:-83px;transform:translateY(-10px) scale(1.03);transition-delay:.14s}.plaetze .gel{left:-8px}.plaetze .ger{right:-8px}.gel.dunkel.da{background-image:url(<?php echo esc_url( $hu_img . 'dunkel-l.webp' ); ?>)}.ger.dunkel.da{background-image:url(<?php echo esc_url( $hu_img . 'dunkel-r.webp' ); ?>)}.gel.rot.da{background-image:url(<?php echo esc_url( $hu_img . 'rot-l.webp' ); ?>)}.ger.rot.da{background-image:url(<?php echo esc_url( $hu_img . 'rot-r.webp' ); ?>)}.gel.wein.da{background-image:url(<?php echo esc_url( $hu_img . 'wein-l.webp' ); ?>)}.ger.wein.da{background-image:url(<?php echo esc_url( $hu_img . 'wein-r.webp' ); ?>)}.gel.suppe.da{background-image:url(<?php echo esc_url( $hu_img . 'suppe-l.webp' ); ?>)}.ger.suppe.da{background-image:url(<?php echo esc_url( $hu_img . 'suppe-r.webp' ); ?>)}.gel.satt.da{background-image:url(<?php echo esc_url( $hu_img . 'satt-l.webp' ); ?>)}.ger.satt.da{background-image:url(<?php echo esc_url( $hu_img . 'satt-r.webp' ); ?>)}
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
.anz p{flex:1 1 280px;min-height:132px;display:flex;flex-direction:column;justify-content:center}@media(min-width:1400px){.anz p{min-height:96px}}.anz p b{display:block;font-size:var(--g3);line-height:1.2}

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
@media(max-width:1100px) and (min-width:861px){:root{--in:0px;--gr:84px}.plaetze .gel,.plaetze .ger{display:none}.inn{padding-left:48px;padding-right:48px}}
@media(max-width:860px){:root{--gr:26px;--in:0px;--g2:18px;--g3:27px}
 .kopf{padding:8px 26px 4px}.plaetze .gel,.plaetze .ger{display:none}.plaetze .stl,.plaetze .str{width:86px;height:86px;margin-top:-43px}.plaetze .stl{left:-36px}.plaetze .str{right:-36px}.kopfstuhl{width:92px;height:92px;margin-left:-46px;top:-10px}.kopfstuhl.u{bottom:62px}
 .inn{padding-left:20px;padding-right:20px}.held{padding:40px 0 0}.held h1{margin-bottom:24px}.karte{margin-top:20px}.held .karte{position:relative;right:auto;top:auto;width:auto;margin:-64px 20px 0}.heldt{grid-template-columns:minmax(0,1fr);padding-top:28px}.voll img,.dazw img{height:270px}
 .abs{padding-top:84px}.gang,.gang.um{grid-template-columns:minmax(0,1fr);gap:18px;padding-top:44px}.gang.um .b{order:0}.dazw{padding-top:44px}.rollen{margin-top:24px}.rollen li{gap:10px;padding:14px 0 12px}.rollen b{font-size:var(--g1)}.rollen span{font-size:24px}
 .stimmen{grid-template-columns:minmax(0,1fr);gap:36px;margin-top:32px}.stimmen figure:first-child{padding-bottom:36px}.stimmen figure:first-child blockquote{font-size:var(--g3);line-height:1.3}.zug{height:200px;margin:20px -10px 12px}.anz p{flex-basis:100%;order:3;min-height:92px;justify-content:start}.anz{gap:16px}
 .plan{padding-top:84px}.teller{margin:24px -8px 28px}.teller i{width:40px;height:40px}.teller:before{top:19px}.teller button{min-height:74px}.teller em{display:none}.feldh{min-height:430px}
 .runde{grid-template-columns:1fr 1fr;gap:14px;margin-top:22px}.runde .o{padding:10px}.saison{columns:1;margin-top:16px}.saison .o{min-height:50px}.zelte{grid-template-columns:minmax(0,1fr);gap:14px;margin-top:22px}.zelte .o{min-height:0;padding:24px 26px 22px}.schreib{grid-template-columns:minmax(0,1fr);gap:26px;margin-top:14px}
 .navi{gap:12px}.navi .knopf{flex:1 1 100%;order:-1}.navi [role=status]{order:-2}.navi [role=status]{flex:1 1 100%;min-height:27px}
 .ende{padding-top:84px;padding-bottom:120px}.fuss{padding-bottom:110px}.fuss a{margin:0 18px 0 0}#danke{padding-top:64px}.dzwei{grid-template-columns:minmax(0,1fr);gap:40px;margin-top:36px}.wer-a{margin-top:52px}.knr .knopf{width:100%}
 .leiste{display:block;position:fixed;z-index:5;left:0;right:0;bottom:0;padding:10px 16px calc(10px + env(safe-area-inset-bottom));background:var(--aub);transform:translateY(110%);visibility:hidden;transition:transform .2s cubic-bezier(.22,1,.36,1),visibility .2s}.leiste.an{transform:none;visibility:visible}.leiste .knopf{width:100%;min-height:52px}}
@media(max-width:560px){.anz p{min-height:120px}}@media(max-width:340px){.anz p{min-height:147px}}
@media(prefers-reduced-motion:reduce){*{transition:none!important;scroll-behavior:auto!important}}
*,button.knopf{font-variant-numeric:lining-nums!important}h1,h2,legend{line-height:1.05}.teller button{display:flex;flex-direction:column;align-items:center;justify-content:flex-start}.teller i{flex:none}.held .karte{top:44px}
@media(max-width:860px){.held .voll img{height:300px;object-position:38% 50%}.held .karte{top:auto}.rollen span{font-size:22px}.rollen li{gap:8px}.voll img{height:340px}}
.nb,.teller span{white-space:nowrap}.wahl legend{text-wrap:balance}.knopf{user-select:none;-webkit-user-select:none}.fragen summary:focus-visible{outline-offset:-2px}.fragen p{padding-top:4px}
@keyframes rein{from{opacity:0;transform:translateX(14px)}}.wahl{animation:rein .32s cubic-bezier(.22,1,.36,1)}@media(prefers-reduced-motion:reduce){*{animation:none!important}}
@media(max-width:860px){.fragen summary{font-size:24px;text-wrap:balance}.navi [role=status]{min-height:0}}@media(min-width:561px) and (max-width:860px){.held .voll img,.voll img,.dazw img{height:440px}}@media(max-width:560px){.rollen li{display:block;padding:15px 0 16px}.rollen li:before{display:none}.rollen span{display:block;font-size:var(--g3);margin-top:2px}}
.voll{background:none}.inn{padding-inline:calc(var(--in) + 34px)}@media(max-width:1100px) and (min-width:861px){.inn{padding-inline:48px}}@media(max-width:860px){.inn{padding-inline:20px}}
@media(max-width:700px){.nb{white-space:normal}}
.kopf{position:absolute;z-index:6;left:0;right:0;top:44px}.kopf.fest{position:fixed;top:0;mix-blend-mode:difference;color:#fff}.kopf.fest nav a{text-decoration-color:currentColor}
.reise{position:relative;z-index:2;background:var(--aub)}
.start{--hub:1;--q:0;position:relative;height:calc(100svh - 44px);min-height:600px;color:var(--tuch);overflow:hidden;background:var(--aub)}
.welt,.welt picture,.welt canvas,.tuch{position:absolute;inset:0;width:100%;height:100%}.welt{transform:translateY(-11.5%);will-change:transform}.welt img{object-position:50% 100%}
.start:before,.start:after{content:"";position:absolute;z-index:1;left:0;right:0;pointer-events:none;opacity:var(--hub)}.start:before{top:0;height:calc(clamp(82px,12svh,122px) + 1.9*clamp(48px,min(6.6vw,11.2svh),100px));background:linear-gradient(var(--aub) 58%,transparent)}.start:after{bottom:0;height:36%;opacity:1;transform:scaleY(var(--hub));transform-origin:50% 100%;background:linear-gradient(transparent,var(--aub) 66%)}
.start h1{position:absolute;z-index:2;left:0;right:0;top:clamp(82px,12svh,122px);text-align:center;font-size:clamp(48px,min(6.6vw,11.2svh),100px);max-width:13.2em;margin:auto;padding:0 24px;line-height:1;will-change:transform,opacity}
.start .karte{position:absolute;z-index:2;left:50%;bottom:calc(100% - 100svh + 78px);width:min(700px,calc(100% - 52px));margin-left:max(-350px,calc(-50% + 26px));padding:26px 28px;display:grid;grid-template-columns:1fr auto;gap:26px;align-items:end;outline-offset:-9px;box-shadow:0 24px 60px rgba(0,0,0,.45);will-change:transform,opacity}.start .karte .knopf{margin:0;width:auto;padding-inline:34px}.start .karte input{padding:4px 0}
@media(min-width:861px) and (max-height:780px){.start .karte{padding:18px 26px;bottom:calc(100% - 100svh + 52px)}}body:not(.fahrt) .start .karte{bottom:34px}body:not(.fahrt) :is(.zaehler,.tuch,.rand,.welt canvas){display:none}
.aufkarte{position:absolute;left:0;top:0;width:296px;height:133px;transform-origin:0 0;display:flex;flex-direction:column;align-items:center;justify-content:center;color:#1b1613;opacity:0;overflow:hidden;pointer-events:none}.aufkarte span{font:400 60px/1.1 Caslon,serif;white-space:nowrap}
/* Fahrt über die Tafel: Bühne bleibt stehen, bis das Tischtuch der Seite übernommen hat */
.fahrt .reise{height:calc(100lvh*4.1)}.fahrt .start{position:sticky;top:0;height:100lvh}.fahrt .welt picture{visibility:hidden}.fahrt .welt.steht picture{visibility:visible}.fahrt .welt canvas{opacity:0}.fahrt .welt.an [data-licht]{opacity:1;transition:opacity .3s}
.zaehler{position:absolute;z-index:2;inset:0 var(--gr);display:grid;grid-template-columns:1fr 1fr;gap:min(44vw,680px);align-items:center;visibility:hidden}.zaehler b{font:400 clamp(110px,13.5vw,220px)/.8 Caslon,serif;letter-spacing:-.03em;justify-self:start}.zaehler span{font:400 clamp(28px,2.7vw,42px)/1.15 Caslon,serif;justify-self:end;max-width:7.5em}.zaehler i{display:block;font-style:normal;opacity:0;transform:translateY(12px);transition:opacity .35s ease-out,transform .5s cubic-bezier(.22,1,.36,1)}.zaehler.voll150 i{opacity:1;transform:none}
.tuch{z-index:3;background:var(--tuch);visibility:hidden;clip-path:inset(0 calc(var(--gr)*var(--q)))}
.rand{position:absolute;top:0;bottom:0;left:var(--gr);right:var(--gr);opacity:min(1,var(--q)*3)}.rand[data-rand=stuhl]{z-index:2}.rand[data-rand=gedeck]{z-index:4}.rand i{top:calc((var(--i) + .5)*178px);transition:none!important}.start .rand .stl{transform:translateX(calc((1 - var(--q))*-240px))!important}.start .rand .str{transform:translateX(calc((1 - var(--q))*240px))!important}.start .rand .gel{transform:translateX(calc((1 - var(--q))*-90px))!important}.start .rand .ger{transform:translateX(calc((1 - var(--q))*90px))!important}
.start .heldt{position:absolute;z-index:5;left:var(--gr);right:var(--gr);top:50%;translate:0 -50%;color:var(--aub);visibility:hidden;padding-block:0!important;grid-template-columns:minmax(0,1fr)}.start .heldt .unterbild{display:none}.start .heldt p[data-sub]{font:400 clamp(32px,3.7vw,58px)/1.16 Caslon,serif;letter-spacing:-.012em;max-width:18.5em;text-wrap:balance}
.fahrt .raumboden{padding-top:0}.fahrt .raumboden .kopfstuhl:first-child{display:none}.fahrt .tafel{border-radius:0 0 8px 8px}
.raumboden{isolation:isolate;padding-top:150px;padding-bottom:128px}.tafel{box-shadow:0 0 0 1px rgba(255,255,255,.04),0 30px 90px 10px rgba(0,0,0,.75),inset 0 0 46px rgba(92,66,38,.13)}
.raumboden .kopfstuhl:first-child{top:34px}
/* Dankesseite: Kopf steht ruhig über dem Tisch */
body.fertig .kopf{position:static;mix-blend-mode:normal;color:var(--tuch)}body.fertig .raumboden{padding-top:48px}body.fertig .raumboden .kopfstuhl:first-child{display:block;top:-66px}@media(max-width:860px){body.fertig .raumboden .kopfstuhl:first-child{top:-10px}}
.held{padding:0}.held .heldt{display:grid;grid-template-columns:1.35fr 1fr;gap:44px;align-items:end;padding-top:84px;padding-bottom:64px}.held .heldt p[data-sub]{font:400 var(--g3)/1.32 Caslon,serif;text-wrap:pretty}.held .heldt .unterbild{grid-column:auto;padding:0}
.zug{background:#14110f;border-radius:4px;height:clamp(300px,46svh,450px);overflow:hidden}
.runde .o{background:url(<?php echo esc_url( $hu_img . 'teller-weiss.webp' ); ?>) 50%/112% no-repeat!important;border:0;box-shadow:none!important;transition:transform .35s cubic-bezier(.22,1,.36,1)}.runde .o:hover{transform:translateY(-4px)}.runde .o:before{content:"";position:absolute;inset:0;background:url(<?php echo esc_url( $hu_img . 'teller-schwarz.webp' ); ?>) 50%/112% no-repeat;opacity:0;transition:opacity .28s;border-radius:50%;margin:-6%}.runde .o:has(:checked):before{opacity:1}.runde .o b{position:relative;font-size:27px}
.teller i{border:0!important;box-shadow:none!important;background:url(<?php echo esc_url( $hu_img . 'teller-k.webp' ); ?>) 50%/100% no-repeat;width:58px;height:58px;margin:-5px auto 3px}.teller .da i{background-image:url(<?php echo esc_url( $hu_img . 'teller-sk.webp' ); ?>)}.teller .jetzt i{background-image:url(<?php echo esc_url( $hu_img . 'teller-rot.webp' ); ?>)}.teller i{position:relative}
@media(max-width:700px),(max-aspect-ratio:1/1){.zaehler{inset:auto 0 0;padding:130px 24px 104px;grid-template-columns:3.1ch 1fr;font-size:96px;gap:0;align-items:end;background:linear-gradient(transparent,var(--aub) 46%)}.zaehler b{font-size:96px}.zaehler span{font-size:25px;justify-self:start;max-width:none}}
@media(max-width:700px){.welt{transform:translateY(-15%)}.start:after{height:48%}.start{min-height:540px}.start h1{top:92px;font-size:clamp(34px,11.6vw,52px);padding:0 18px}.start:before{height:290px;background:linear-gradient(var(--aub) 62%,transparent)}.start .karte{grid-template-columns:1fr;gap:16px;padding:22px 24px;bottom:calc(100% - 100svh + 60px)}.start .karte .knopf{width:100%}.rand i{top:calc((var(--i) + .5)*128px)}.start .rand .stl{transform:translateX(calc((1 - var(--q))*-90px))!important}.start .rand .str{transform:translateX(calc((1 - var(--q))*90px))!important}.start .heldt p[data-sub]{font-size:clamp(28px,8.4vw,36px)}}
@media(max-width:860px){.held .heldt{grid-template-columns:minmax(0,1fr);gap:26px;padding-top:52px;padding-bottom:40px}.zug{height:250px}.teller i{width:48px;height:48px;margin:-4px auto 2px}.runde .o b{font-size:23px}}
@media(prefers-reduced-motion:reduce){.plaetze i{opacity:1;transform:none!important}}
[data-h1n]{display:inline-block;white-space:nowrap}
/* Pfanne: dunkle Bühne im Tisch */
.wurf{background:var(--aub)!important;color:var(--tuch)}.wurfb{position:relative;overflow:hidden;height:min(100svh,900px);display:flex;align-items:center}.wurf .wurfb :is(img,canvas){position:absolute;height:min(96%,860px);width:auto;aspect-ratio:1;right:-15%;top:50%;translate:0 -53%;object-fit:contain}.wurf .wurfb canvas,.wirft .wurf .wurfb img{display:none}.wirft .wurf .wurfb canvas{display:block}.wurfb>div{position:relative;width:min(46%,560px);margin-left:calc(var(--in) + 34px)}.wurf h2{font-size:var(--g5);line-height:1.08}.wurf p{margin-top:22px;max-width:24em}
.wurf .wurfb :is(img,canvas){mask-image:linear-gradient(90deg,transparent,#000 6%),linear-gradient(transparent,#000 5%,#000 95%,transparent);mask-composite:intersect}.wirft .wurf{height:230svh}.wirft .wurfb{position:sticky;top:0;height:100svh}
@media(min-width:861px){.wurf+.inn{padding-top:72px}}
<?php require __DIR__ . '/event-tafel-fluss-stil.php'; ?>
/* Der Weg zur Anfrage */
.was{font-weight:600;text-wrap:balance}.was .nb{white-space:nowrap!important}.fuenf{font-size:var(--g1)}.anf+.vor{margin-bottom:56px}.schluss{margin-top:48px}@media(max-width:860px){.schluss{display:none}.anf+.vor{margin-bottom:40px}}
.start .titel{position:absolute;z-index:2;left:0;right:0;top:clamp(74px,10.4svh,104px);text-align:center;will-change:transform,opacity}.start .titel h1{position:static;margin-top:10px}.start .karte>div{grid-area:1/1}.start .karte>.knopf{grid-area:1/2}.start .fuenf{grid-area:1/1;align-self:start;justify-self:end}
@media(max-width:700px){.start .titel{top:84px}.start .titel h1{margin-top:8px}.start .was{font-size:17px;padding:0 16px}.start .karte>*{grid-area:auto!important}.start .fuenf{justify-self:start;margin-top:-4px}}
/* Kurze Handys: flaches Formular, damit die Tischkarte mit dem Firmennamen frei bleibt */
@media(max-width:700px) and (max-height:740px){.start .karte{padding:18px 18px 16px;gap:10px 14px;bottom:calc(100% - 100svh + 56px)}.start .karte .knopf{min-height:48px;padding:10px 16px}.start .fuenf{margin-top:0;letter-spacing:-.01em}}@media(max-width:350px) and (max-height:740px){.start .fuenf{display:none}}
@media(min-width:351px) and (max-width:700px) and (max-height:740px){.start .karte{grid-template-columns:minmax(0,1fr) auto}.start .karte>div{grid-area:1/1!important}.start .karte>.knopf{grid-area:1/2!important;width:auto}.start .karte>.fuenf{grid-area:2/1/3/3!important}}
/* Das erste Foto schiebt sich über das Ende des Tischtuchs. Die Naht liegt zwischen zwei Stühlen, den Abstand rechnet das Skript aus. */
.fahrt .raumboden{margin-top:var(--naht,0);z-index:3;background:var(--aub)}.fahrt .tafel{box-shadow:0 0 0 1px rgba(255,255,255,.04),0 120px 90px 10px rgba(0,0,0,.75),inset 0 0 46px rgba(92,66,38,.13)}
@media(max-width:1200px) and (min-width:861px){.wurfb>div{margin-left:48px}.wurf .wurfb :is(img,canvas){height:min(92%,68vw);right:-24%}}@media(max-width:860px){.wurfb{align-items:flex-start;padding-top:74px}.wurfb>div{width:auto;margin:0 20px}.wurf h2{font-size:clamp(40px,11.4vw,64px)}.wurf p{margin-top:14px}.wurf .wurfb :is(img,canvas){height:auto!important;width:min(124%,60svh);left:56%;right:auto;top:auto;bottom:62px;translate:-50% 0}.wurf+.inn{padding-top:44px}.wirft .wurf{height:200svh}}
</style></head><body>
<?php require __DIR__ . '/event-tafel-wechsel.php'; ?>
<header class="kopf"><a href="#oben"><?php $hu_logo = 'edel'; require __DIR__ . '/event-tafel-logo.php'; ?></a><nav><a href="#platz" data-cta="kopf">Anfragen</a></nav></header>
<section class="reise seite" id="oben" data-reise>
<div class="start">
 <div class="welt">
  <picture><source media="(max-width:700px)" srcset="<?php echo esc_url( $hu_img . 'fahrt/hoch.webp' ); ?>" width="900" height="1520"><img src="<?php echo esc_url( $hu_img . 'fahrt/breit.webp' ); ?>" alt="Lange weiß gedeckte Tafel bei Kerzenlicht. Vorn stehen Tischkarten mit den Aufgaben Zwiebeln und Pfanne, gegenüber ist ein Platz mit roter Serviette frei." width="2000" height="1200" fetchpriority="high"></picture>
  <canvas data-licht aria-hidden="true"></canvas><canvas data-flug aria-hidden="true"></canvas>
  <div class="aufkarte" data-auf aria-hidden="true"><span>Eure Firma</span></div>
 </div>
 <div class="titel" data-titel><p class="was">Kochevents für Firmen in <span class="nb">Berlin-Friedrichshain</span></p><h1 data-h1>Heute kocht <span data-h1n>eure Firma.</span></h1></div>
 <form class="karte" data-kf><div><label for="fa">Wer kocht?</label><input id="fa" autocomplete="organization" placeholder="Eure Firma" maxlength="40"></div><button class="knopf" data-cta="einstieg">Tafel decken</button><p class="fuenf">Fünf Fragen, dann kommt euer Angebot.</p></form>
 <p class="zaehler" data-zaehler aria-hidden="true"><b>2</b><span>Gäste an einer Tafel,<i>alle in einem Raum.</i></span></p>
 <div class="rand plaetze" data-rand="stuhl" aria-hidden="true"></div><div class="tuch" data-tuch aria-hidden="true"></div><div class="rand plaetze" data-rand="gedeck" aria-hidden="true"></div>
</div>
</section>
<div class="raumboden">
<div class="kopfstuhl"></div><div class="kopfstuhl u"></div>
<main class="tafel"><div class="plaetze st" aria-hidden="true"></div><div class="plaetze" aria-hidden="true"></div>

<div class="seite">
<section class="held" data-tisch="dunkel"><div class="inn heldt"><p data-sub>Erst schneidet ihr Zwiebeln, dann steht ihr an der Pfanne, und am Ende esst ihr, was ihr gekocht habt. Die ersten Termine gibt es ab 12.&nbsp;Februar&nbsp;2027.</p><p class="unterbild"><b class="zahl">150</b><span>Gäste sitzen an einer Tafel, alle in einem Raum.</span></p></div>
<figure class="voll"><img src="<?php echo esc_url( $hu_img . 'tafel.webp' ); ?>" alt="Lange schwarze Tafel mit gefalteten Servietten, Gläsern und Blumen vor hohen Fenstern" width="2200" height="1156" loading="lazy"></figure>
</section>

<section class="inn abs" data-tisch="dunkel"><h2>Ein Abend in vier Gängen.</h2><p class="vor">Über 800 Quadratmeter auf drei Flächen. Ihr wandert durchs Haus, von der ersten Begrüßung bis zum letzten Glas.</p>
 <div class="gang"><img class="b" src="<?php echo esc_url( $hu_img . 'empfang.webp' ); ?>" alt="Gäste stehen mit Getränken beim Empfang zusammen" width="1800" height="1013" loading="lazy"><div><h3>Ankommen</h3><p>Getränk in die Hand, Schürze um. Die Köche stellen das Menü vor und teilen die Gruppen ein.</p><b class="zahl">300</b><small>Gäste passen zum Empfang ins Haus. An der Tafel sitzen 150.</small></div></div></section>
<figure class="voll dazw"><img src="<?php echo esc_url( $hu_img . 'viele.webp' ); ?>" alt="Eine große Gruppe kocht gemeinsam an einer langen Kochinsel" width="1800" height="1012" loading="lazy"></figure>
<section class="inn"><div class="gang" data-tisch="wein" style="align-items:start"><div><h3>Kochen</h3><p>Jede Gruppe übernimmt einen Teil des Menüs. Wer nicht an den Herd mag, deckt, probiert oder mixt.</p></div><div><b class="zahl" style="margin:0">100</b><small>kochen gleichzeitig an den Inseln. Seid ihr mehr, kocht ihr in Gruppen.</small></div></div>
 <div class="gang um" data-tisch="suppe"><img class="b" src="<?php echo esc_url( $hu_img . 'tafelraum.webp' ); ?>" alt="Heller Raum mit langen gedeckten Tischen, grauen Sesseln und hohen Fenstern" width="1800" height="1237" loading="lazy"><div><h3>Essen</h3><p>Alle nehmen Platz. Was eben noch in der Pfanne lag, liegt jetzt auf dem Teller. Den Abwasch machen wir.</p></div></div>
 <div class="gang"><img class="b" src="<?php echo esc_url( $hu_img . 'kueche-gaeste.webp' ); ?>" alt="Zwei Gäste und ein Koch unterhalten sich an der Kochinsel" width="1800" height="1013" loading="lazy"><div><h3>Bleiben</h3><p>Der letzte Teller ist leer, der Abend noch nicht vorbei. Haltet eine Rede, trinkt noch ein Glas oder bringt euer eigenes Programm mit.</p></div></div>
 <p class="klein" style="padding-top:32px">Die Fotos zeigen unsere Häuser in Hannover und Bremen. Berlin öffnet im Februar 2027. Die Tafel ganz oben und die Pfanne weiter unten sind am Computer entstanden.</p></section>

<section class="voll wurf" data-wurf="wurf 48 960" aria-labelledby="herd"><div class="wurfb"><img src="<?php echo esc_url( $hu_img . 'fahrt/wurf.webp' ); ?>" alt="Rote Zwiebelringe fliegen aus einer gusseisernen Pfanne" width="960" height="960" loading="lazy"><canvas aria-hidden="true"></canvas><div><h2 id="herd">Am Herd gibt es keine Hierarchie.</h2><p>Die Geschäftsführung schneidet Zwiebeln, der Azubi führt die Pfanne.</p></div></div></section>
<section class="inn abs" data-tisch="suppe">
 <p class="vor">Dann wird getauscht. Und wer sonst die Meetings leitet, fragt nach dem Salz.</p>
 <ul class="rollen" data-rollen aria-live="polite"><li><b>Geschäftsführung</b><span></span></li><li><b>Azubi</b><span></span></li><li><b>Vertrieb</b><span></span></li><li><b>Buchhaltung</b><span></span></li></ul>
 <button class="knopf leer" type="button" data-misch>Aufgaben neu verteilen</button></section>
<figure class="voll dazw"><img src="<?php echo esc_url( $hu_img . 'schuerzen.webp' ); ?>" alt="Gäste in La-Cocina-Schürzen mit Namensschildern stehen gemeinsam am Tisch" width="1800" height="1283" loading="lazy" style="object-position:50% 30%"></figure>

<section class="inn abs buch" data-tisch="satt"><h2>Was Gäste danach schreiben.</h2>
 <div class="stimmen"><figure><blockquote>„Wir waren mit 30 Kollegen da und waren vom ersten Moment an begeistert. Toller Empfang, viel Spaß beim Kochen, gute Gespräche, vor allem aber leckeres Essen in einer tollen Atmosphäre.“</blockquote><figcaption>Jürgen Brandt, Bremen, Dezember&nbsp;2026</figcaption></figure>
 <figure><blockquote>„Teambuilding und Feinkost vom Feinsten. Ist zwar Chefs Entscheidung aber wenn’s nach mir geht gerne jedes Jahr wieder“</blockquote><figcaption>Kevin Wachsmann, Hannover, Dezember&nbsp;2026</figcaption></figure>
 <figure><blockquote>„Ich war echt skeptisch und fand es hervorragend. Hat echt Spaß gemacht!“</blockquote><figcaption>I. K., Hamburg, November&nbsp;2026</figcaption></figure></div>
 <div class="note" style="margin-top:56px"><b class="zahl">5,0</b><p>Sterne bei Google, aus über 18.000 Bewertungen in Hamburg, Hannover, Bremen und Wien. Berlin kommt im Februar dazu.</p></div></section>

<section class="inn plan" id="platz" data-tisch="rot"><form id="flow" novalidate>
 <h2 class="anf">Eure Anfrage</h2><p class="vor">Fünf Fragen, dann bekommt ihr ein Angebot mit Ablauf, Menü und Preis. Bis zu eurer Zusage ist nichts verbindlich.</p>
 <ol class="teller" data-teller></ol>
 <p class="hp" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></p>
 <div class="feldh">
 <fieldset class="wahl" data-s="gaeste"><legend tabindex="-1">Zieht die Tafel aus, bis alle sitzen.</legend>
  <div class="zug"><canvas data-c aria-hidden="true"></canvas><input type="range" min="0" max="1000" value="500" aria-label="Anzahl Gäste" data-r></div>
  <div class="anz"><button class="k" type="button" data-m aria-label="Weniger Gäste">−</button><output data-o>50</output><button class="k" type="button" data-p aria-label="Mehr Gäste">+</button><p data-t aria-live="polite"></p></div></fieldset>
 <fieldset class="wahl" data-s="anlass" hidden><legend tabindex="-1">Was ist euer Anlass?</legend><div class="runde" data-anlass></div><div class="zeil"><label class="o"><input type="radio" name="anlass" value="offen">Wissen wir noch nicht</label></div><p class="rat" data-rat aria-live="polite"></p></fieldset>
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

<section class="inn ende" data-tisch="dunkel"><h2>Was ihr vorher wissen wollt.</h2><div class="fragen">
 <details name="fragen" open><summary>Was kostet ein Abend?</summary><p>Das hängt von Gästezahl, Menü und Fläche ab. Den genauen Preis bekommt ihr mit dem Angebot.</p></details>
 <details name="fragen"><summary>Müssen alle kochen können?</summary><p>Nein. Die Köche zeigen jeden Handgriff. Wer nicht an den Herd möchte, findet eine andere Aufgabe.</p></details>
 <details name="fragen"><summary>Vegetarisch, vegan oder Allergien?</summary><p>Gebt uns vorab Bescheid, wir planen das direkt im Menü ein.</p></details>
 <details name="fragen"><summary>Können wir schon vor der Eröffnung anfragen?</summary><p>Ja, ab sofort, für alle Termine ab dem 12. Februar 2027.</p></details>
 <details name="fragen"><summary>Wir sind eine Agentur. Was bekommen wir?</summary><p>Raumpläne und technische Angaben. Wählt in der Anfrage „Kunde unserer Agentur“.</p></details>
 <details name="fragen"><summary>Wo sitzt ihr?</summary><p>Koppenstraße 8 in Berlin-Friedrichshain.</p></details></div><a class="knopf schluss" href="#platz" data-cta="ende">Event anfragen</a></section>
</div>

<section class="inn" id="danke" data-tisch="rot" aria-labelledby="dh"><h1 id="dh" tabindex="-1">Eure Anfrage liegt in Berlin auf dem Tisch.</h1>
 <div class="dzwei"><div class="karte"><span>Dieser Platz ist für</span><strong data-d="firma"></strong><span data-d="karte"></span></div>
 <dl><dt>Gäste</dt><dd data-d="gaeste"></dd><dt>Anlass</dt><dd data-d="anlass"></dd><dt>Aufbau</dt><dd data-d="aufbau"></dd><dt>Wann</dt><dd data-d="monat"></dd><dt>Kontakt</dt><dd data-d="kontakt"></dd></dl></div>
 <div class="wer-a"><h2 style="font-size:var(--g3)">Antwort bekommt ihr aus Berlin.</h2><p>Unser Team meldet sich <span data-d="weg"></span></p></div>
 <h2 style="font-size:var(--g3);margin-top:56px">Das passiert jetzt</h2><ol class="folge"><li>Unser Berliner Team prüft euren Monat im Kalender.</li><li>Ihr bekommt ein Angebot mit Ablauf, Menü und Preis.</li><li>Ihr entscheidet in Ruhe.</li></ol>
 <h2 style="font-size:var(--g3)">Sagt es schon mal eurem Team</h2><div class="knr"><a class="knopf" data-team href="#">Mail ans Team öffnen</a><button class="knopf leer" type="button" data-kopie>Text für den Chat kopieren</button></div><p class="klein" role="status" data-kok style="margin-top:12px;white-space:pre-line"></p>
 <p class="entwurf">Nur im Entwurf: Es wurde nichts verschickt. Auf der fertigen Seite geht eine Kopie an eure E-Mail-Adresse. <button type="button" class="zu" data-neu style="background:none;border:0;padding:0;min-height:48px;font-weight:700;text-decoration:underline;cursor:pointer">Zurück zur Seite</button></p></section>
</main></div>
<footer class="fuss"><span>La Cocina GmbH · Koppenstraße 8 · 10243 Berlin</span><span><a href="https://lacocina.de/impressum/">Impressum</a><a href="https://lacocina.de/datenschutz/">Datenschutz</a></span></footer>
<div class="leiste" data-leiste><a class="knopf" href="#platz" data-cta="leiste">Event anfragen</a></div>
<script>
const $=s=>document.querySelector(s),$$=s=>document.querySelectorAll(s),RUHIG=matchMedia('(prefers-reduced-motion:reduce)').matches;
const uri=s=>`url("data:image/svg+xml,${encodeURIComponent(s)}")`;

/* Der Tisch am Rand. Jeder Platz ist Stuhl und Gedeck zusammen; das Gedeck erzählt den Abend: frisch gedeckt, Wein, Suppe, leer gegessen. Neben der Anfrage liegt die eine rote Serviette. */
const PS=$('.tafel>.plaetze.st'),PG=$('.tafel>.plaetze:not(.st)'),TA=$('.tafel'),da=RUHIG?null:new IntersectionObserver(e=>e.forEach(x=>{if(x.isIntersecting){x.target.classList.add('da');da.unobserve(x.target)}}),{rootMargin:'0px 0px -6% 0px'});
const decken=()=>{const o=TA.getBoundingClientRect(),H=o.height,eng=innerWidth<861?128:178,teile=[];let y=0;$$('.tafel .voll').forEach(v=>{const b=v.getBoundingClientRect();if(!b.height)return;teile.push([y,b.top-o.top,1],[b.top-o.top,b.bottom-o.top,0]);y=b.bottom-o.top});teile.push([y,H,1]);
 const Z=[...$$('[data-tisch]')].filter(e=>e.offsetParent).map(e=>[e.getBoundingClientRect().top-o.top,e.dataset.tisch]);let rot=0;
 const zu=(m,s)=>{let z='dunkel',k=0;Z.forEach(([t,n],i)=>{if(m>=t-30){z=n;k=i}});const ende=(Z.find((q,i)=>i>k&&q[1]!==z)||[H])[0];if(z==='suppe'&&ende-m<620&&(Math.round(m)+(s==='l'?0:1))%3)z='satt';if(z==='rot')return s==='l'&&!rot++?'rot':'dunkel';return z};
 const soll=[];teile.forEach(([a,b,g],i)=>{if(!i)a+=16;if(i==teile.length-1)b-=24;const h=b-a;if(h<60)return;const m=Math.max(1,Math.floor(h/eng));for(let k=0;k<m;k++)for(const s of['l','r']){const m1=a+h/m*(k+.5);soll.push(['st'+s,m1,PS]);if(g)soll.push(['ge'+s+' '+zu(m1,s),m1,PG])}});
 const alt={};[...PS.children,...PG.children].forEach(e=>(alt[e.dataset.a]||=[]).push(e));soll.forEach(([a,m,P],i)=>{let e=(alt[a]||[]).shift();if(!e){e=document.createElement('i');e.className=a;e.dataset.a=a;P.append(e);da?da.observe(e):e.classList.add('da')}e.style.top=Math.round(m)+'px';e.style.rotate=(a[0]==='s'?[-4,3,-1.5,5,-3,1.5,4][i%7]:[-.8,.5,1,-.4,.7][i%5])+'deg'});Object.values(alt).flat().forEach(e=>e.remove())};
new ResizeObserver(decken).observe(TA);

<?php
require __DIR__ . '/event-tafel-film.php';
require __DIR__ . '/event-tafel-fahrt.php';
require __DIR__ . '/event-tafel-fluss.php';
?>
/* Botschaft passend zur Anzeige */
const MOTIV=new URLSearchParams(location.search).get('motiv'),MO={agentur:['Heute kochen eure Gäste.','Erst stehen sie zusammen am Herd, dann sitzen sie an einer Tafel. Drei Flächen für Agenturen und Veranstalter, ab 12.\u00a0Februar\u00a02027.'],feier:['Erst kochen, dann feiert eure Firma.','Jubiläum, Jahresabschluss oder Dank ans Team. Die ersten Termine gibt es ab 12.\u00a0Februar\u00a02027.']}[MOTIV];
if(MO){$('[data-h1]').textContent=MO[0];if(MOTIV==='feier')$('[data-h1]').innerHTML='Erst kochen, dann feiert <span data-h1n>eure Firma.</span>';$('[data-sub]').textContent=MO[1]}

/* Aufgaben: der Satz an der Pfanne nennt die erste Verteilung, die Liste beginnt mit dem Tausch */
const AUF=['schneidet die Zwiebeln','führt die Pfanne','rührt die Soße','richtet die Teller an'];let dreh=1;
const rollen=()=>$$('[data-rollen] span').forEach((e,i)=>e.textContent=AUF[(i+dreh)%4]);rollen();
$('[data-misch]').onclick=()=>{dreh=(dreh+1)%4;const u=$('[data-rollen]');u.classList.add('w');setTimeout(()=>{rollen();u.classList.remove('w')},RUHIG?0:170)};

/* Wer seinen Firmennamen eintippt, liest ihn sofort in der Überschrift. Lange Namen werden kleiner gesetzt, damit nichts springt. */
const HN=$('[data-h1n]'),gruss=()=>{const f=$('#fa');f.style.fontSize='';if(f.scrollWidth>f.clientWidth)f.style.fontSize=Math.max(17,parseFloat(getComputedStyle(f).fontSize)*f.clientWidth/f.scrollWidth-.5)+'px';if(!HN||!HN.isConnected)return;HN.textContent=($('#fa').value.trim().replace(/\.$/,'')||'eure Firma')+'.';HN.style.fontSize='';const s=getComputedStyle(HN.parentNode),W=HN.parentNode.clientWidth-parseFloat(s.paddingLeft)-parseFloat(s.paddingRight)-14,w=HN.offsetWidth;if(w>W)HN.style.fontSize=Math.max(.3,W/w)+'em'};
addEventListener('resize',gruss);document.fonts&&document.fonts.ready.then(gruss);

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
const merke=()=>{try{sessionStorage.setItem(KEY,JSON.stringify(st))}catch{}},rein=t=>t.replace(/&shy;/g,''),zahl=n=>n.toLocaleString('de-DE'),menge=()=>`${zahl(n)} ${n==1?'Gast':'Gäste'}`;
const anlass=()=>rein((ANL.find(a=>a[0]===st.a.anlass)||[,'Noch offen'])[1]),monat=()=>{const m=MON.find(m=>m[0]===st.a.monat);return m?m[1]+' 2027':st.a.monat==='frueh'?'So früh wie möglich':'Noch offen'};
const aufbau=()=>n>300?'Persönliche Planung':n>150||st.a.anlass==='empfang'||st.a.anlass==='konferenz'?'Empfang mit offenen Kochstationen':n>100?'In Gruppen kochen, dann an die Tafel':'Zusammen kochen, dann an die Tafel';
const antwort=i=>i==0?(st.max>0?zahl(n):''):i==1?(st.a.anlass?(st.a.anlass==='offen'?'offen':anlass()):''):i==2?(st.a.monat?(st.a.monat==='frueh'?'bald':monat().replace(' 2027','').replace('Noch ','')):''):i==3?({firma:'Firma',agentur:'Agentur',veranstalter:'Verband'}[st.a.wer]&&st.max>3?{firma:'Firma',agentur:'Agentur',veranstalter:'Verband'}[st.a.wer]:''):'';
$('[data-teller]').innerHTML=NAME.map((t,i)=>`<li><button type="button" data-i="${i}"><i></i><span>${t}</span><em></em></button></li>`).join('');
const teller=()=>$$('[data-teller] button').forEach((b,i)=>{const a=antwort(i);b.disabled=i>st.max;b.classList.toggle('da',!!a&&i!=st.s);b.classList.toggle('jetzt',i==st.s);i==st.s?b.setAttribute('aria-current','step'):b.removeAttribute('aria-current');b.querySelector('em').textContent=a});
const hinweis=t=>$('[data-h]').textContent=t;
function rat(){const a=st.a.anlass;$('[data-rat]').innerHTML=a?`Unser Vorschlag für ${menge()}: <b>${aufbau()}.</b>`:''}
function satz(){const m=MON.find(m=>m[0]===st.a.monat),art=(ANL.find(a=>a[0]===st.a.anlass)||[,,'einen Abend'])[2];$('[data-satz]').textContent=`Ihr plant ${art} für ${menge()}${m?` im ${m[1]} 2027`:st.a.monat==='frueh'?', so früh wie möglich':''}. Wohin dürfen wir das Angebot schicken?`;$('[data-lf]').textContent={agentur:'Agentur',veranstalter:'Verband oder Veranstalter'}[st.a.wer]||'Firma'}
let seit=0,ruhe; /* kurze Ruhe nach dem Wechsel, damit ein zweiter Klick nichts Neues trifft */
function zeige(i,fokus=true){st.s=i;st.max=Math.max(st.max,i);merke();seit=performance.now();$$('.wahl').forEach(f=>f.hidden=f.dataset.s!==S[i]);const fh=$('.feldh');fh.style.pointerEvents='none';clearTimeout(ruhe);ruhe=setTimeout(()=>fh.style.pointerEvents='',450);$('[data-z]').style.visibility=i?'visible':'hidden';hinweis('');knopf();teller();if(i==0)requestAnimationFrame(()=>male(l));if(i==1)rat();if(i==4)satz();
 if(fokus){const t=$('[data-teller]').getBoundingClientRect().top;if(Math.abs(t-22)>40)scrollTo({top:scrollY+t-22,behavior:RUHIG?'auto':'smooth'});$(`[data-s=${S[i]}] legend`).focus({preventScroll:true})}}
const knopf=()=>$('[data-w]').textContent=st.s==0?`Weiter mit ${zahl(n)} ${n==1?'Gast':'Gästen'}`:st.s==4?'Anfrage nach Berlin schicken':'Weiter';
$('[data-teller]').onclick=e=>{const b=e.target.closest('button');if(b&&!b.disabled)zeige(+b.dataset.i)};
$('[data-z]').onclick=()=>zeige(st.s-1);
$('[data-w]').onclick=()=>{if(performance.now()-seit<600)return; /* Doppelklick löst nie den nächsten Schritt aus */
 const s=S[st.s];if(s!=='gaeste'&&s!=='kontakt'&&!st.a[s])return hinweis({anlass:'Wählt noch einen Anlass aus.',monat:'Wählt noch einen Monat aus.',wer:'Wählt noch eine Karte aus.'}[s]);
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
function danke(){const a=st.a,d={firma:a.firma.trim(),karte:`La Cocina Berlin, ${monat().replace(' 2027','\u00a02027')}`,gaeste:zahl(n),anlass:anlass(),aufbau:aufbau(),monat:monat()+(a.mittag?', lieber mittags':''),kontakt:`${a.name.trim()}, ${a.email.trim()}`,weg:a.anruf?`telefonisch unter ${a.tel.trim()}.`:`per Mail an ${a.email.trim()}.`};if(!MON.some(m=>m[0]===a.monat))d.karte='La Cocina Berlin';
 for(const k in d)$(`[data-d=${k}]`).textContent=d[k];
 /* Der Text an die Kollegen nennt denselben Aufbau wie die Anfrage: über 150 Gäste passen nicht an eine Tafel */
 const plan=n>300?'La Cocina macht uns einen Vorschlag für den Ablauf.':aufbau().startsWith('Empfang')?'Angefragt ist ein Empfang mit offenen Kochstationen.':'Erst kochen wir zusammen, dann sitzen wir an einer Tafel.';
 text=`Wir gehen kochen! Ich habe bei La Cocina in Berlin für ${menge()} angefragt${MON.some(m=>m[0]===a.monat)?', für '+monat():''}. ${plan} Der Termin steht noch nicht fest. Wer isst vegetarisch oder hat Allergien?`;$('[data-team]').href='mailto:?subject='+encodeURIComponent('Wir gehen kochen')+'&body='+encodeURIComponent(text);
 document.body.classList.add('fertig');document.title='Anfrage angekommen · La Cocina Berlin';scrollTo({top:0,behavior:'instant'});$('#dh').focus({preventScroll:true})}
const zur=()=>{document.body.classList.remove('fertig');document.title='Kochevents für Firmen in Berlin · La Cocina'};
addEventListener('popstate',e=>{if(e.state&&e.state.d&&!['firma','name','email','tel'].some(pruef))danke();else if(e.state&&e.state.d){try{history.replaceState(null,'',location.pathname+location.search)}catch{}zeige(4)}else if(document.body.classList.contains('fertig')){zur();zeige(4)}});
$('[data-neu]').onclick=()=>{zur();try{history.replaceState(null,'',location.pathname+location.search)}catch{}zeige(0,false);scrollTo({top:0,behavior:'instant'})};
$('[data-kopie]').onclick=async()=>{const o=$('[data-kok]');try{await navigator.clipboard.writeText(text);o.textContent='Kopiert. Jetzt im Chat einfügen.'}catch{o.textContent=text}};

/* Tafel ausziehen */
const c=$('[data-c]'),x=c.getContext('2d'),r=$('[data-r]');let n=50,l=0,raf;
<?php $hu_licht = 0.55; require __DIR__ . '/event-tafel-ziehen.php'; ?>
function setze(v,q){n=Math.max(1,Math.min(1000,v));st.g=n;const i=q=='r'?+r.value:vAus(n);if(q!='r')r.value=i;$('[data-o]').textContent=zahl(n);r.setAttribute('aria-valuetext',menge());
 $('[data-t]').innerHTML=n<=100?'<b>Ihr sitzt alle zusammen.</b>Vorher kocht ihr gleichzeitig an den Inseln.':n<=150?'<b>Ihr sitzt alle an einer Tafel.</b>150 Plätze hat sie. An den Inseln stehen bis zu 100 gleichzeitig.':n<=300?'<b>Jetzt steht ihr besser.</b>Als Empfang mit offenen Kochstationen passen bis zu 300 ins Haus.':'<b>Das planen wir mit euch persönlich.</b>Schickt uns die Zahl, wir melden uns mit einem Vorschlag.';
 knopf();teller();cancelAnimationFrame(raf);const von=l,t0=performance.now();if(RUHIG){l=i;return male(l)}(function f(t){const p=Math.min(1,Math.max(0,(t-t0)/220));l=von+(i-von)*(1-(1-p)**3);male(l);if(p<1)raf=requestAnimationFrame(f)})(t0)}
r.oninput=()=>{const v=nAus(+r.value);setze(v>300?Math.round(v/50)*50:v>50?Math.round(v/5)*5:Math.round(v),'r')};r.onchange=merke;
const schritt=d=>{setze(n+d*(d<0?(n>100?10:n>20?5:1):(n>=100?10:n>=20?5:1)));merke()};$('[data-m]').onclick=()=>schritt(-1);$('[data-p]').onclick=()=>schritt(1);
/* Tastatur: jeder Druck ändert die Zahl sichtbar */
r.onkeydown=e=>{const d={ArrowRight:1,ArrowUp:1,ArrowLeft:-1,ArrowDown:-1,PageUp:5,PageDown:-5}[e.key];if(d){e.preventDefault();schritt(d)}};
$('#fa').oninput=e=>{gruss();schreibe();st.a.firma=e.target.value;$('#firma').value=e.target.value;merke()};
$('[data-kf]').onsubmit=e=>{e.preventDefault();zeige(st.s)};$$('a[href="#platz"]').forEach(a=>a.onclick=e=>{e.preventDefault();zeige(st.s)});
for(const[k,v]of Object.entries(st.a)){F.querySelectorAll(`[name="${k}"]`).forEach(e=>e.type==='radio'?e.checked=e.value===v:e.type==='checkbox'?e.checked=v:e.value=v)}if(st.a.firma)$('#fa').value=st.a.firma;gruss();schreibe();if(st.a.anruf)$('[data-lt]').textContent='Telefon';
setze(st.g||50);zeige(Math.min(st.s,4),false);if(location.hash==='#danke'){if(!['firma','name','email','tel'].some(pruef))danke();else history.replaceState(null,'',location.pathname+location.search)}
let br=innerWidth;addEventListener('resize',()=>{if(br!==innerWidth){br=innerWidth;male(l)}});
/* Leiste auf dem Handy: nach dem Einstieg, nicht während der Fragen */
const L=$('[data-leiste]'),sicht={};sicht.held=true;const leiste=()=>L.classList.toggle('an',!sicht.held&&!sicht.platz);reiseLeiste=s=>{const h=s<.3;if(h!==sicht.held){sicht.held=h;leiste()}};if(!FAHRT)new IntersectionObserver(e=>{sicht.held=e[0].isIntersecting;leiste()}).observe($('.start'));
const io=new IntersectionObserver(e=>{sicht.platz=e[0].isIntersecting;leiste()});io.observe($('#platz'));

</script></body></html>
