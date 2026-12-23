<?php
/**
 * Stile zu event-tafel-danke.php, für beide Fassungen. $hu_hell unterscheidet Tageslicht und Kerzenlicht.
 *
 * @package Blocksy_Child
 */

defined( 'ABSPATH' ) || exit;
?>
/* Dankesseite: die eigene Tafel */
body.fertig .seite,body.fertig .leiste,body.fertig .kopf nav,body:not(.fertig) #danke{display:none}
#danke{padding-bottom:110px}#danke h1{font-size:clamp(56px,5.6vw,80px)}#danke h1:focus{outline:0}#danke h1 span{display:block}#danke h2{font-size:clamp(36px,3.7vw,52px);line-height:1.05}
.dkopf{z-index:2;padding-top:54px;padding-bottom:34px}.dkopf p{margin-top:16px;max-width:44ch;overflow-wrap:anywhere}
.dbild{position:relative;height:clamp(280px,47svh,540px);overflow:hidden;background:#ddd6ca}.dbild canvas{display:block;width:100%;height:100%}
.dfuss{display:grid;grid-template-columns:minmax(0,1fr) minmax(300px,380px);gap:48px;align-items:start}.dfuss .unterbild{padding:34px 0 40px;grid-template-columns:auto minmax(0,1fr);gap:24px}.dfuss .zahl{min-width:1.45ch}.dfuss .unterbild span>*{display:block}.dfuss .unterbild span>b{font-size:var(--g3);line-height:1.2;font-weight:650}
.dfuss .karte{z-index:1;margin-top:-168px;padding:44px 40px 40px;box-shadow:0 24px 50px -18px rgba(0,0,0,.55)}.dfuss .karte strong{display:block;font:400 clamp(34px,3.6vw,50px)/1.08 Caslon,serif;margin:8px 0 16px;overflow-wrap:anywhere;hyphens:auto}
.fliesst .dfuss .karte{animation:karte .9s .5s cubic-bezier(.22,1,.36,1) backwards}@keyframes karte{from{opacity:0;transform:translateY(38px) rotate(-3deg)}}
.dweiter{padding-top:96px}.dzwei{display:grid;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr);gap:64px;align-items:start}
.folge{list-style:none;counter-reset:f;padding:0;margin:30px 0 0}.folge li{counter-increment:f;display:grid;grid-template-columns:52px 1fr;padding:0 0 26px}.folge li:before{content:counter(f);grid-row:1/3;font:400 46px/.9 Caslon,serif;color:var(--kupfer)}.folge b{font-size:22px;line-height:1.3}.folge span{max-width:36ch}
.dangaben h3{font-size:var(--g1);font-weight:700;padding:14px 0 10px}.dangaben dl{border-top:1px solid var(--aub)}.dangaben :is(dt,dd){border-color:rgba(20,17,15,.2)}
.dteam{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.15fr);gap:28px 64px;margin-top:84px;padding-top:48px;border-top:2px solid var(--aub);align-items:start}.dteam h2+p{margin-top:18px;max-width:34ch}
.dteam blockquote{position:relative;margin:0;padding:24px 28px;background:#fff;border-radius:18px 18px 18px 3px;line-height:1.45}.knr{display:flex;gap:14px;flex-wrap:wrap;margin-top:22px}.dteam .klein{margin-top:12px;min-height:24px;white-space:pre-line}
.entwurf{border-top:1px solid rgba(20,17,15,.2);padding:18px 0 0;font-size:var(--g1);margin-top:56px;max-width:none}.entwurf .zu{background:none;border:0;padding:0;min-height:48px;font-weight:700;text-decoration:underline;cursor:pointer}
@media(max-width:1100px){.dzwei,.dteam{gap:36px}}
@media(max-width:860px){#danke{padding-bottom:84px}#danke h1{font-size:clamp(32px,10.8vw,64px)}.dkopf{padding-top:44px;padding-bottom:26px}.dbild{height:min(42svh,330px)}.dfuss{grid-template-columns:minmax(0,1fr);gap:0}.dfuss .karte{order:-1;margin:-44px 0 0;padding:32px 30px 30px}.dfuss .unterbild{padding:30px 0 34px;gap:18px}.dweiter{padding-top:58px}.dzwei,.dteam{grid-template-columns:minmax(0,1fr);gap:40px}.dteam{margin-top:52px;padding-top:40px;gap:24px}.knr .knopf{flex:1 1 100%}.folge li{grid-template-columns:42px 1fr}}
<?php if ( empty( $hu_hell ) ) : ?>
/* Kerzenlicht: die Bühne bleibt dunkel, das Tischtuch wird zur Anfrage hin immer wärmer */
.dbuehne{background:var(--aub);color:var(--tuch);border-radius:8px 8px 0 0}.dbuehne .zahl{color:var(--tuch)}.dbild{background:var(--aub)}@media(min-width:861px){.dbild{margin-top:-84px;height:calc(clamp(280px,47svh,540px) + 84px)}}.dbild:before,.dbild:after{content:"";position:absolute;z-index:1;left:0;right:0;height:70px;background:linear-gradient(var(--aub),transparent);pointer-events:none}.dbild:after{top:auto;bottom:0;transform:scaleY(-1)}.dfuss .karte{background:#fff8ea;box-shadow:0 0 90px 6px rgba(255,170,80,.28)}
.kerzen{position:absolute;inset:0;pointer-events:none;mix-blend-mode:multiply;opacity:var(--kerzen,0);border-radius:inherit}.kerzen i{position:sticky;top:0;display:block;height:min(100vh,100%);background:radial-gradient(ellipse 74% 62% at 50% 40%,#fffaf0 0,#fdf0d8 44%,#f6dfba 78%,#edcb9c 100%)}
@media(prefers-reduced-motion:no-preference){.kerzen i{animation:flamme 5.2s ease-in-out infinite}@keyframes flamme{0%,100%{opacity:1}18%{opacity:.93}31%{opacity:.99}47%{opacity:.9}62%{opacity:.98}80%{opacity:.94}}}
.fertig .kerzen{opacity:1}.fahrt.fertig .raumboden{margin-top:0}.fertig .tafel{border-radius:8px}
.plan .karte,.f :is(input,textarea):not([type=checkbox]),.zelte .o:not(:has(:checked)),.dteam blockquote{background:#fffaf0}
<?php endif; ?>
