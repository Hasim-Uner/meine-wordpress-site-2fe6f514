<?php
/**
 * Bewegung für beide Fassungen: Fotos öffnen sich beim Hineinscrollen, Überschriften steigen Wort für Wort auf,
 * Zahlen zählen hoch, die erste Gästestimme wird mitgelesen. Wird mitten im Skript geladen.
 * Erwartet $, $$, RUHIG und TA. Nur transform, opacity und clip-path, alle Maße werden vorab gelesen.
 *
 * @package Blocksy_Child
 */

defined( 'ABSPATH' ) || exit;
?>
/* Alles fließt: eine geglättete Scrollzahl treibt Fotos und Zitat, der Rest startet beim Hineinscrollen */
const fluss=[];
if(!RUHIG){document.body.classList.add('fliesst');
 const worte=(e,k)=>{if([...e.childNodes].some(n=>n.nodeType!==3))return[];const t=e.textContent;e.textContent='';return t.split(/(\s+)/).map(w=>{if(!w.trim()){e.append(w);return null}const s=document.createElement('span');s.className=k;s.textContent=w;e.append(s);return s}).filter(Boolean)};
 const zaehle=(e,z)=>{const t0=performance.now();(function f(t){const p=Math.min(1,Math.max(0,(t-t0)/1200));e.textContent=Math.round(z*(1-(1-p)**4));if(p<1)requestAnimationFrame(f)})(t0)};
 const auf=new IntersectionObserver(e=>e.forEach(x=>{if(x.isIntersecting){auf.unobserve(x.target);x.target.classList.add('auf');if(x.target.dataset.bis)zaehle(x.target,+x.target.dataset.bis)}}),{rootMargin:'0px 0px -14% 0px'});
 $$('.seite h2:not(.hp)').forEach(h=>{worte(h,'wo').forEach((s,i)=>s.style.transitionDelay=i*55+'ms');auf.observe(h)});
 $$('.gang>div,section>.vor,.rollen,.note').forEach(e=>{e.classList.add('steigt');auf.observe(e)});
 $$('.gang .zahl').forEach(z=>{z.dataset.bis=z.textContent;z.style.minWidth='2.2ch';auf.observe(z)});
 $$('.voll:not(.wurf)').forEach(f=>fluss.push({e:f,b:f.querySelector('img'),art:'voll'}));$$('.gang img').forEach(f=>fluss.push({e:f,b:f,art:'bild'}));
 const Q=$('.stimmen blockquote');if(Q)fluss.push({e:Q,w:worte(Q,'le'),art:'lesen'});
 let y=scrollY,rf=0,vor=0,H=innerHeight;
 const wecken=()=>{if(!rf)rf=requestAnimationFrame(takt)},messen=()=>{H=innerHeight;fluss.forEach(f=>{let o=0,e=f.e;while(e){o+=e.offsetTop;e=e.offsetParent}f.o=o;f.h=f.e.offsetHeight;f.z=null});wecken()};
 function takt(t){rf=0;const dt=Math.min(64,t-vor||16);vor=t;y+=(scrollY-y)*(1-Math.exp(-dt/70));if(Math.abs(scrollY-y)<.3||Math.abs(scrollY-y)>H*3)y=scrollY;
  for(const f of fluss){const q=Math.max(0,Math.min(1,(y+H-f.o)/(H+f.h))),z=Math.round(q*1500);if(z===f.z)continue;f.z=z;
   if(f.art==='voll'){const c=Math.max(0,1-(y+H-f.o)/(H*.72))**2;f.b.style.clipPath=c?`inset(${5+c*14}% ${5+c*20}% ${5+c*9}% round ${c*10}px)`:'';f.b.style.transform=`translate3d(0,${(q-.5)*-9}%,0) scale(1.12)`}
   else if(f.art==='bild'){const c=Math.max(0,1-(y+H-f.o)/(H*.5))**2;f.b.style.clipPath=c?`inset(${c*34}% 0 0)`:'';f.b.style.transform=c?`translate3d(0,${c*26}px,0)`:''}
   else{const l=Math.max(0,Math.min(1,(y+H*.8-f.o)/(f.h+H*.26)))*(f.w.length+3);f.w.forEach((w,i)=>w.style.opacity=.2+.8*Math.max(0,Math.min(1,(l-i)/3)))}}
  if(y!==scrollY)wecken()}
 addEventListener('scroll',wecken,{passive:true});new ResizeObserver(messen).observe(TA);addEventListener('load',messen)}
