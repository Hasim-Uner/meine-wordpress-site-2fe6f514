<?php
/**
 * Berliner Event-Entwurf: die ausziehbare Tafel als gerenderte Szene (JavaScript, von beiden Fassungen eingebunden).
 *
 * Es gibt je Tageszeit drei Bilder: volle Tafel, leerer Raum, Empfang. Eine Maske sagt für jeden Bildpunkt, ab welcher
 * Tischlänge er zur Tafel gehört. Beim Ziehen werden nur die Bildpunkte getauscht, die dazukommen oder wegfallen.
 * Bilder und Masken entstehen in Blender (hasim-betrieb, tisch-3d/zug.py und zpacken.py).
 *
 * Erwartet: $hu_licht (Stärke des Kerzenscheins, 0 bis 1), $hu_hell (wahr: heller Raum bei Tag). Im Skript vorhanden sein müssen c, x, r, n und RUHIG.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hu_img = get_stylesheet_directory_uri() . '/assets/img/la-cocina-tafel/';
?>
/* Tafel ausziehen: je weiter gezogen wird, desto länger wird die Tafel. Die Kamera hat dieselben Zahlen wie das gerenderte Bild. */
const KA=(()=>{const a=.62,p=.285,P=[-2.30,-3.25,2.50],f=[Math.cos(p)*Math.cos(a),Math.cos(p)*Math.sin(a),-Math.sin(p)],re=[Math.sin(a),-Math.cos(a),0],u=[re[1]*f[2]-re[2]*f[1],re[2]*f[0]-re[0]*f[2],re[0]*f[1]-re[1]*f[0]];return{P,f,re,u,F:.80,mx:.42,h:.84}})();
const LICHT=<?php echo (float) ( $hu_licht ?? 0.5 ); ?>,PL=.64,TH=.75,LMAX=75*PL,dot=(a,b)=>a[0]*b[0]+a[1]*b[1]+a[2]*b[2];
/* Reglerweg und Tischlänge gehören zusammen: der Griff liegt immer am Tischende. */
const anteil=L=>{const q=[L-KA.P[0],-KA.P[1],TH-KA.P[2]];return KA.mx+KA.F*dot(q,KA.re)/dot(q,KA.f)};
const laenge=t=>{const k=(t-KA.mx)/KA.F,q=[-KA.P[0],-KA.P[1],TH-KA.P[2]];return(k*dot(q,KA.f)-dot(q,KA.re))/(KA.re[0]-k*KA.f[0])};
const A0=anteil(PL*.5),A1=anteil(LMAX),VT=880;
const nAus=v=>v<=VT?Math.max(1,Math.min(150,2*laenge(A0+(A1-A0)*v/VT)/PL)):150*(1000/150)**((v-VT)/(1000-VT));
const vAus=n=>n<=150?Math.max(0,(anteil(n*PL/2)-A0)/(A1-A0)*VT):VT+(1000-VT)*Math.log(n/150)/Math.log(1000/150);
/* Die Stehtische in der Reihenfolge, in der sie dazukommen: von der Kamera nach hinten */
const STEH=[...Array(130)].map((_,i)=>[Math.floor(i/5)*1.9+i%5%2*.85+2.9,i%5*1.55-2.2]).sort((a,b)=>(a[0]-b[0])*Math.cos(.62)+(a[1]-b[1])*Math.sin(.62));
/* Bilder laden, sobald der Tisch in die Nähe kommt. Je Maske eine Liste aller Bildpunkte, sortiert nach ihrer Stufe. */
const SZ={an:false,zu:0,sicht:false,uhr:0};
async function szene(){if(SZ.an)return;SZ.an=true;
 const pfad='<?php echo esc_url( $hu_img . 'zug/' ); ?>',zeit='<?php echo empty( $hu_hell ) ? 'nacht' : 'tag'; ?>-',e=(innerWidth<700?'-k':'')+'.webp';
 const roh=async q=>{const b=new Image;b.src=pfad+q+e;await b.decode();const k=document.createElement('canvas');k.width=b.naturalWidth;k.height=b.naturalHeight;const z=k.getContext('2d',{willReadFrequently:true});z.drawImage(b,0,0);return z.getImageData(0,0,k.width,k.height)};
 try{const[leer,tafel,empfang,mt,me]=await Promise.all([zeit+'leer',zeit+'tafel',zeit+'empfang','maske-tafel','maske-empfang'].map(roh));const L=new Uint32Array(leer.data.buffer);
  const ebene=(voll,maske,stufe)=>{const m=maske.data,N=m.length/4,W=new Uint16Array(N),A=new Uint32Array(514);for(let i=0;i<N;i++){W[i]=stufe(m[i*4],m[i*4+1]);A[W[i]+1]++}for(let i=1;i<514;i++)A[i]+=A[i-1];const O=new Uint32Array(N),S=A.slice();for(let i=0;i<N;i++)O[S[W[i]]++]=i;
   const V=new Uint32Array(voll.data.buffer),bild=new ImageData(new Uint8ClampedArray(leer.data),leer.width,leer.height),Z=new Uint32Array(bild.data.buffer),k=document.createElement('canvas');k.width=leer.width;k.height=leer.height;const z=k.getContext('2d');let jetzt=-1;
   return q=>{if(q!==jetzt){const Q=q>jetzt?V:L;for(let i=A[Math.min(q,jetzt)+1],b=A[Math.max(q,jetzt)+1];i<b;i++)Z[O[i]]=Q[O[i]];jetzt=q;z.putImageData(bild,0,0)}return k}};
  SZ.tafel=ebene(tafel,mt,(a,b)=>a>75?512:a*6+Math.round(b/40));SZ.empfang=ebene(empfang,me,a=>a>125?512:a);SZ.neu=true;male(l)}catch{SZ.an=false}}
new IntersectionObserver((e,o)=>{if(e[0].isIntersecting){o.disconnect();szene()}},{rootMargin:'1400px'}).observe(c);
new IntersectionObserver(e=>{SZ.sicht=e[0].isIntersecting;if(SZ.sicht&&LICHT>.5&&!RUHIG)flackern()}).observe(c);
/* Die Kerzen leben, aber leise: zwölf Bilder in der Sekunde und nur, solange man sie sieht */
function flackern(t=0){if(!SZ.sicht)return;if(t-SZ.uhr>80&&SZ.tafel){SZ.uhr=t;male(l)}requestAnimationFrame(flackern)}
function male(v){
 const d=Math.min(2,devicePixelRatio),W=c.clientWidth,H=c.clientHeight;if(!W)return;
 if(c.width!==Math.round(W*d)||c.height!==Math.round(H*d)){c.width=Math.round(W*d);c.height=Math.round(H*d)}x.setTransform(d,0,0,d,0,0);x.clearRect(0,0,W,H);x.imageSmoothingQuality='high';
 const B=Math.max(W,H*1.25),my=Math.min(B*KA.h/2,Math.max(H-B*KA.h/2,B*.24)),f=KA.F*B,px=(X,Y,Z)=>{const q=[X-KA.P[0],Y-KA.P[1],Z-KA.P[2]],t=Math.max(.05,dot(q,KA.f));return[KA.mx*B+f*dot(q,KA.re)/t,my-f*dot(q,KA.u)/t,f/t]};
 /* Beim Ziehen wächst das Tuch stufenlos, in Ruhe steht immer ein ganzes Stuhlpaar */
 const steh=v>VT+.5,R=laenge(v<=VT?A0+(A1-A0)*v/VT:A1)/PL+1e-4,g=Math.floor(R),reihen=Math.min(75,g+Math.min(1,(R-g)*2.2));
 if(SZ.tafel){const ziel=steh?1:0;if(SZ.zu!==ziel){const t=performance.now(),dt=Math.min(60,t-(SZ.blende||t-16));SZ.blende=t;SZ.zu=RUHIG||SZ.neu?ziel:Math.max(0,Math.min(1,SZ.zu+(steh?dt:-dt)/420));if(SZ.zu!==ziel){cancelAnimationFrame(SZ.rf);SZ.rf=requestAnimationFrame(()=>male(l))}else SZ.blende=0}SZ.neu=false;
  const lege=(k,a)=>{x.globalAlpha=a;x.drawImage(k,0,my-B*KA.h/2,B,B*KA.h);x.globalAlpha=1};
  if(SZ.zu<1)lege(SZ.tafel(Math.max(6,Math.round(reihen*6))),1);
  const dank=document.body.classList.contains('fertig'),tische=Math.min(125,Math.ceil((dank?Math.max(8,n):Math.max(151,nAus(v)))/8-.01));if(SZ.zu>0)lege(SZ.empfang(tische),SZ.zu);
  /* Lichthof der Kerzen, auf der Tafel wie auf den Stehtischen */
  if(LICHT>.5){x.globalCompositeOperation='lighter';const hof=(X,Y,Z,gr,a,i)=>{const h=px(X,Y,Z),q=h[2]*gr,s=a*(RUHIG?1:.86+.09*Math.sin(SZ.uhr/310+i*2.1)+.05*Math.sin(SZ.uhr/117+i*5.3)),k=x.createRadialGradient(h[0],h[1],0,h[0],h[1],q);k.addColorStop(0,'rgba(255,176,92,'+.40*s+')');k.addColorStop(.18,'rgba(255,150,66,'+.15*s+')');k.addColorStop(1,'rgba(255,130,50,0)');x.fillStyle=k;x.fillRect(h[0]-q,h[1]-q,q*2,q*2)};
   if(SZ.zu<1)for(let i=0;i<reihen-.4&&i<40;i+=2)hof(PL*(i+.5)+.22,0,TH+.27,.62,1-SZ.zu,i);
   if(SZ.zu>0)for(let i=0;i<Math.min(48,tische);i++)hof(...STEH[i],1.2,.8,SZ.zu,i);
   x.globalCompositeOperation='source-over'}}
 if(document.body.classList.contains('fertig'))return; /* Auf der Dankesseite wird nicht mehr gezogen */
 const griff=px(steh?LMAX:reihen*PL,0,TH);if(steh)griff[0]+=(W-42-griff[0])*(v-VT)/(1000-VT);
 /* Der unsichtbare Regler liegt genau unter dem Weg des Griffs */
 if(r.style){const a=A0*B+4;r.style.left=a+'px';r.style.width=W-22-a+'px'}
 const hx=Math.min(W-30,griff[0]+12),hy=Math.max(34,griff[1]);x.fillStyle='#a3161a';x.beginPath();x.arc(hx,hy,25,0,7);x.fill();x.strokeStyle='#fff';x.lineWidth=1.8;x.lineCap=x.lineJoin='round';x.beginPath();x.moveTo(hx-5,hy-8);x.lineTo(hx-12,hy);x.lineTo(hx-5,hy+8);x.moveTo(hx+5,hy-8);x.lineTo(hx+12,hy);x.lineTo(hx+5,hy+8);x.stroke()}
