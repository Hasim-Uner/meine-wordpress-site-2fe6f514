<?php
/**
 * Bildfolgen aus Blender, an das Scrollen gebunden, für beide Fassungen: Laden, Mischen und der Wurf aus der Pfanne.
 * Wird mitten im Skript geladen. Erwartet dort $, $$ und RUHIG.
 *
 * @package Blocksy_Child
 */

defined( 'ABSPATH' ) || exit;

$hu_img = get_stylesheet_directory_uri() . '/assets/img/la-cocina-tafel/';
?>
const FAHRT=!RUHIG&&'createImageBitmap'in window&&!(navigator.connection&&navigator.connection.saveData),WEG='<?php echo esc_url( $hu_img . 'fahrt/' ); ?>';
const klemm=(v,a=0,b=1)=>v<a?a:v>b?b:v,weich=(a,b,v)=>{v=klemm((v-a)/(b-a));return v*v*(3-2*v)};
/* Bilddaten holen. Wo fetch gesperrt ist, etwa bei lokal geöffneten Dateien, übernimmt ein normales Bild. */
const holBild=async u=>{try{const a=await fetch(u);if(a.ok)return await a.blob()}catch{const b=new Image;b.src=u;await b.decode();return b}throw new Error(u)};
/* Bildfolge für das Scrollen: erst grob, dann fein geladen. Dekodiert bleibt nur die Umgebung des aktuellen Bilds, das hält den Speicher klein. */
function Film(n,url,wecken,weit=11){let da=true;const roh=[],bm=new Map(),wt=new Set();
 const bereit=i=>{const m=Math.round(i);for(let d=0;d<=8;d++)for(const j of d?[m+d,m-d]:[m])if(roh[j]&&!bm.has(j)&&!wt.has(j)&&wt.size<4){wt.add(j);createImageBitmap(roh[j]).then(b=>{wt.delete(j);if(!da)return b.close();bm.set(j,b);wecken()}).catch(()=>{wt.delete(j);roh[j]=null})}
  if(bm.size>2*weit+3)for(const[j,b]of bm)if(Math.abs(j-m)>weit){b.close();bm.delete(j)}};
 return{offen:()=>wt.size>0,hat:()=>roh.some(Boolean),weg(){da=false;bm.forEach(b=>b.close());bm.clear()},
  async lade(){const L=[n-1];for(const q of[8,4,2,1])for(let i=0;i<n;i+=q)if(!L.includes(i))L.push(i);const hol=async()=>{while(L.length&&da){const i=L.shift();try{roh[i]=await holBild(url(i));wecken()}catch{}}};await Promise.all([1,2,3,4,5,6].map(hol))},
  /* Liefert ein oder zwei Bilder mit Deckkraft, damit auch zwischen zwei Bildern nichts springt */
  paar(i,luecke=3){bereit(i);let a=-1,b=-1;for(const j of bm.keys()){if(j<=i&&(a<0||j>a))a=j;if(j>i&&(b<0||j<b))b=j}if(a<0&&b<0)return null;if(a<0||b<0)return[[bm.get(a<0?b:a),1,a<0?b:a]];if(b-a>luecke)return[[bm.get(i-a<b-i?a:b),1,i-a<b-i?a:b]];const t=(i-a)/(b-a);return t<.02?[[bm.get(a),1,a]]:[[bm.get(a),1-t,a],[bm.get(b),t,b]]}}}
/* Zwei Nachbarbilder nach Anteil addiert, das bleibt auch bei durchsichtigem Grund sauber */
const mischen=(z,p,x,y,b,h)=>{z.globalCompositeOperation='source-over';z.globalAlpha=1;z.clearRect(0,0,z.canvas.width,z.canvas.height);z.globalCompositeOperation='lighter';for(const[q,t]of p){z.globalAlpha=t;z.drawImage(q,x,y,b,h)}};

/* Zwiebeln und Pfanne: das Scrollen wirft die Ringe hoch und fängt sie wieder auf. data-wurf nennt Bildname, Anzahl und Kantenlänge. */
{const W=$('[data-wurf]'),C=W.querySelector('canvas');if(FAHRT){document.body.classList.add('wirft');const[NAME,N,G]=W.dataset.wurf.split(' '),fest=NAME==='wurf',z=C.getContext('2d',{alpha:!fest});let film=null,rf=0,an=false,t=-1,war=0,gem=-1;C.width=C.height=+G;
 const wach=()=>{if(!rf&&an)rf=requestAnimationFrame(takt)};
 function takt(j){rf=0;const dt=Math.min(64,j-war||16),H=innerHeight;war=j;const b=(fest?W:C).getBoundingClientRect(),ziel=klemm(fest?(H*.35-b.top)/(b.height-H*.65):(H*.9-b.top)/(H*.78)),alt=t;t=t<0?ziel:t+(ziel-t)*(1-Math.exp(-dt/85));if(Math.abs(ziel-t)<.0006)t=ziel;const i=t*(N-1);if(Math.abs(gem-i)>.02){const p=film.paar(i);if(p){mischen(z,p,0,0,+G,+G);gem=i;C.classList.add('da')}}if(t!==ziel||t!==alt)wach()}
 new IntersectionObserver((e,o)=>{if(e[0].isIntersecting){o.disconnect();film=Film(+N,i=>`${WEG}${NAME}-${String(i).padStart(2,'0')}.webp`,()=>{gem=-1;wach()},8);film.lade();new IntersectionObserver(e=>{an=e[0].isIntersecting;wach()}).observe(W);addEventListener('scroll',wach,{passive:true})}},{rootMargin:'150% 0px'}).observe(W)}}
