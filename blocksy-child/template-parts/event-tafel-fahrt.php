<?php
/**
 * Skript für den Einstieg bei Kerzenlicht: Die Kerzen zünden nacheinander, beim Scrollen fährt die Kamera
 * über die ganze Tafel und taucht ins Tischtuch ein, auf dem die Seite weitergeht.
 * Wird in event-tafel.php mitten im Skript geladen. Erwartet dort $ und $$ sowie alles aus event-tafel-film.php.
 * Bilder: Blender, siehe assets/img/la-cocina-tafel/fahrt/. Ohne Bewegung bleibt das fertig beleuchtete Bild stehen.
 *
 * @package Blocksy_Child
 */

defined( 'ABSPATH' ) || exit;
?>
/* Die Reise über die Tafel. Alles hängt an einer einzigen, geglätteten Zahl: s = gescrollte Bildschirmhöhen. */
/* Ecken der leeren Tischkarte je Bild der Fahrt, damit der eingetippte Name mitwandert */
const ECK=<?php echo file_get_contents( __DIR__ . '/event-tafel-ecken.json' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents,WordPress.Security.EscapeOutput.OutputNotEscaped -- feste Zahlen aus dem Theme. ?>;
/* Wie die Tischebene von einem Bild zum nächsten wandert: Maßstab quer, Maßstab hoch, Versatz. Aus der Blender-Kamera berechnet. */
const BAHN=<?php echo file_get_contents( __DIR__ . '/event-tafel-weg.json' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents,WordPress.Security.EscapeOutput.OutputNotEscaped -- feste Zahlen aus dem Theme. ?>;
const START=$('.start'),WELT=$('.welt'),AK=$('[data-auf]');
const FORM={breit:{b:1440,h:864,n:80,hub:.115,fl:[[.5,.6563,.0195],[.5,.5489,.0139],[.5,.49,.0108]]},hoch:{b:720,h:1216,n:64,hub:.15,fl:[[.5,.5746,.0133],[.5,.4761,.0093],[.5,.4255,.0071]]}};
let hoch=innerWidth<701,fm=FORM[hoch?'hoch':'breit'],SW=0,SH=0,k=1,ox=0,oy=0;
function mass(){hoch=innerWidth<701;fm=FORM[hoch?'hoch':'breit'];SW=START.clientWidth;SH=START.clientHeight;k=Math.max(SW/fm.b,SH/fm.h);ox=(SW-fm.b*k)/2;oy=SH-fm.h*k}
function legen(i=0){const L=ECK[hoch?'hoch':'breit'],a=L[Math.min(L.length-1,Math.floor(i))],b=L[Math.min(L.length-1,Math.floor(i)+1)],t=i%1,q=a.map((v,j)=>(v+(b[j]-v)*t)*(j%2?fm.h*k:fm.b*k)+(j%2?oy:ox)),B=296,T=133,[x0,y0,x1,y1,x2,y2,x3,y3]=q;
 const m=x1-x2,n=x3-x2,c=x0-x1+x2-x3,d=y1-y2,e=y3-y2,f=y0-y1+y2-y3,z=m*e-n*d,g=(c*e-n*f)/z,h=(m*f-c*d)/z;
 AK.style.transform=`matrix3d(${(x1-x0+g*x1)/B},${(y1-y0+g*y1)/B},0,${g/B},${(x3-x0+h*x3)/T},${(y3-y0+h*y3)/T},0,${h/T},0,0,1,0,${x0},${y0},0,1)`;return i<L.length-1}
const schreibe=()=>{const v=$('#fa').value.trim()||'Eure Firma',e=AK.lastChild;e.textContent=v;e.style.fontSize=Math.min(60,60*10.5/Math.max(1,v.length))+'px'};
let reiseLeiste=()=>{};
if(!FAHRT){const still=()=>{if(START.clientHeight){mass();legen()}};new ResizeObserver(still).observe(START);AK.style.opacity=.92}
else{
 document.body.classList.add('fahrt');
 const REISE=$('[data-reise]'),CL=$('[data-licht]'),CF=$('[data-flug]'),zf=CF.getContext('2d',{alpha:false}),H1=$('[data-titel]'),KA=START.querySelector('.karte'),ZA=$('[data-zaehler]'),ZB=ZA.firstElementChild,AU=$('.heldt'),TU=$('[data-tuch]'),KO=$('.kopf');
 START.append(AU);
 /* Stühle und Gedecke, die am Ende der Fahrt an die Seite rücken */
 $$('[data-rand]').forEach(r=>{const gedeck=r.dataset.rand==='gedeck';r.innerHTML=[0,1,2,3,4,5,6,7].map(i=>['l','r'].map(s=>`<i class="da ${gedeck?'ge'+s+' dunkel':'st'+s}" style="--i:${i}"></i>`).join('')).join('')});

 /* 1. Licht: jede Kerzengruppe ist ein eigenes Bild. Der Shader addiert sie und rechnet erst danach den Farbton. */
 let gl,ort={},lichtDa=false,t0=0,wind=0,mausX=null;
 const VS='attribute vec2 p;void main(){gl_Position=vec4(p,0.,1.);}',FS=`precision highp float;uniform sampler2D t0,t1,t2,t3,t4;uniform vec4 o;uniform vec2 g;uniform float w[5];uniform vec3 f[3];uniform float z,wi;
vec3 l(sampler2D t,vec2 u){return pow(texture2D(t,u).rgb,vec3(2.2))*2.;}
void main(){vec2 u=(vec2(gl_FragCoord.x,g.y-gl_FragCoord.y)-o.xy)/o.zw;float as=o.z/o.w;
for(int i=0;i<3;i++){float d=(f[i].y-u.y)/f[i].z,q=(u.x-f[i].x)*as/f[i].z,h=float(i)*2.1;float m=smoothstep(-.1,.5,d)*(1.-smoothstep(1.5,2.6,d))*(1.-smoothstep(.45,1.1,abs(q)));
u.x-=m*d*d*(.05*sin(z*7.3+h)+.035*sin(z*12.7+h*3.)+wi)*f[i].z/as;u.y+=m*d*.05*sin(z*9.1+h*2.)*f[i].z;}
vec3 a=l(t0,u)*w[0]+l(t1,u)*w[1]+l(t2,u)*w[2]+l(t3,u)*w[3]+l(t4,u)*w[4];
vec3 c=pow(1.-exp(-a*2.5),vec3(1./1.75));float m=(c.r+c.g+c.b)/3.;c=clamp(m+(c-m)*1.35,0.,1.);c+=.8*(c*c*(3.-2.*c)-c);c*=pow(clamp((m-.08)/.3,0.,1.),.8);
float r=clamp((c.r-max(c.g,c.b)-.22)/.3,0.,1.);c*=vec3(1.-.24*r,1.-.6*r,1.-.55*r);
vec3 s=vec3(20.,17.,15.)/255.;c=1.-(1.-clamp(c,0.,1.))*(1.-s);if(u.y<0.||u.y>1.||u.x<0.||u.x>1.)c=s;gl_FragColor=vec4(c,1.);}`;
 function lichtBauen(){gl=CL.getContext('webgl',{alpha:false,antialias:false,powerPreference:'low-power'});if(!gl)return false;
  const pr=gl.createProgram();for(const[a,q]of[[gl.VERTEX_SHADER,VS],[gl.FRAGMENT_SHADER,FS]]){const h=gl.createShader(a);gl.shaderSource(h,q);gl.compileShader(h);if(!gl.getShaderParameter(h,gl.COMPILE_STATUS))return false;gl.attachShader(pr,h)}
  gl.linkProgram(pr);if(!gl.getProgramParameter(pr,gl.LINK_STATUS))return false;gl.useProgram(pr);gl.bindBuffer(gl.ARRAY_BUFFER,gl.createBuffer());gl.bufferData(gl.ARRAY_BUFFER,new Float32Array([-1,-1,3,-1,-1,3]),gl.STATIC_DRAW);const p=gl.getAttribLocation(pr,'p');gl.enableVertexAttribArray(p);gl.vertexAttribPointer(p,2,gl.FLOAT,false,0,0);
  for(const n of['o','g','w','f','z','wi','t0','t1','t2','t3','t4'])ort[n]=gl.getUniformLocation(pr,n);for(let i=0;i<5;i++)gl.uniform1i(ort['t'+i],i);return true}
 async function lichtLaden(){const art=hoch?'hoch':'breit',b=await Promise.all([0,1,2,3,4].map(async i=>createImageBitmap(await holBild(`${WEG}licht-${art}-${i}.webp`),{colorSpaceConversion:'none',premultiplyAlpha:'none'})));if(gl.isContextLost())throw 0;
  b.forEach((q,i)=>{gl.activeTexture(gl.TEXTURE0+i);gl.bindTexture(gl.TEXTURE_2D,gl.createTexture());gl.texImage2D(gl.TEXTURE_2D,0,gl.RGB,gl.RGB,gl.UNSIGNED_BYTE,q);for(const[a,v]of[[gl.TEXTURE_MIN_FILTER,gl.LINEAR],[gl.TEXTURE_MAG_FILTER,gl.LINEAR],[gl.TEXTURE_WRAP_S,gl.CLAMP_TO_EDGE],[gl.TEXTURE_WRAP_T,gl.CLAMP_TO_EDGE]])gl.texParameteri(gl.TEXTURE_2D,a,v);q.close()});
  gl.uniform3fv(ort.f,fm.fl.flat());lichtDa=art;t0=performance.now()}
 const flack=(t,g)=>1+.05*Math.sin(t*5.1+g*1.7)+.035*Math.sin(t*11.3+g*2.9)+.02*Math.sin(t*23.7+g*4.1);
 function lichtMalen(jetzt){const t=(jetzt-t0)/1000,an=[.35,.95,1.4,1.75].map(a=>weich(a,a+.55,t)*(1+.35*Math.exp(-((t-a-.45)**2)*14))),raum=.07+.93*(weich(.5,1.3,t)*.45+weich(1.3,2.9,t)*.55),d=CL.width/SW;wind*=.93;
  gl.viewport(0,0,CL.width,CL.height);gl.uniform4f(ort.o,ox*d,oy*d,fm.b*k*d,fm.h*k*d);gl.uniform2f(ort.g,CL.width,CL.height);gl.uniform1fv(ort.w,[raum,...an.map((v,g)=>v*flack(t,g))]);gl.uniform1f(ort.z,t);gl.uniform1f(ort.wi,wind);gl.drawArrays(gl.TRIANGLES,0,3);AK.style.opacity=.92*klemm(raum*1.4)}
 /* Der Luftzug der Maus bewegt die Flammen */
 START.addEventListener('pointermove',e=>{if(e.pointerType==='mouse'){if(mausX!==null)wind=klemm(wind-(e.clientX-mausX)*.0022,-.28,.28);mausX=e.clientX}},{passive:true});

 /* 2. Fahrt: Bildfolge aus Blender */
 let film=null,gemalt=-1,filmArt='';
 function folgeLaden(){filmArt=hoch?'hoch':'breit';if(film)film.weg();gemalt=-1;const art=filmArt;film=Film(fm.n,i=>`${WEG}${art}-${String(i).padStart(2,'0')}.webp`,()=>{gemalt=-1;wach()});return film.lade().then(()=>WELT.classList.toggle('steht',!film.hat()))}
 function flugMalen(i){if(!film||Math.abs(gemalt-i)<.02)return;const p=film.paar(i,8);if(!p)return;const d=CF.width/SW,B=fm.b*k*d,H=fm.h*k*d,X=ox*d,Y=oy*d,ort=bahn(i);
  /* Beide Nachbarbilder an den Ort schieben, an dem die Kamera gerade steht. So liegt Teller auf Teller, und dazwischen entsteht echte Bewegung. */
  const mal=([q,,j],a)=>{const v=bahn(j),x=ort[0]/v[0],y=ort[1]/v[1],t=ort[2]-y*v[2];zf.globalAlpha=a;zf.drawImage(q,X+B*(1-x)/2,Y+H*t,B*x,H*y)};
  zf.globalCompositeOperation='source-over';zf.globalAlpha=1;zf.fillStyle='#14110f';zf.fillRect(0,0,CF.width,CF.height);mal(p[0],1);if(p[1]){mal(p[1],1);mal(p[0],1-weich(.15,.85,p[1][1]))}gemalt=i}
 /* Lage der Tischebene an Stelle i, bezogen auf Bild 0. Zwischen zwei Bildern als Potenz, damit das Tempo gleich bleibt. */
 const BA={};for(const a in BAHN){let v=[1,1,0];BA[a]=[v,...BAHN[a].map(([x,y,t])=>v=[v[0]*x,v[1]*y,v[2]*y+t])]}
 function bahn(i){const j=Math.min(fm.n-1,Math.floor(i)),v=BA[filmArt][j],t=i-j;if(!t)return v;const[x,y,z]=BAHN[filmArt][j],yt=y**t;return[v[0]*x**t,v[1]*yt,v[2]*yt+(Math.abs(y-1)<1e-4?z*t:z*(yt-1)/(y-1))]}

 /* 3. Eine Uhr für alles */
 const LANG=2.6;let s=-1,ziel=0,vor=0,an=false,rf=0,zahl=0,schritt=0;
 const lies=()=>{ziel=klemm((scrollY-REISE.offsetTop)/SH,0,9)};
 function zeichne(jetzt){const i=klemm(s/LANG)*(fm.n-1),st=START.style,licht=lichtDa&&s<.16;
  if(licht)lichtMalen(jetzt);if(s>.004||!lichtDa)flugMalen(i);CF.style.opacity=lichtDa?weich(.01,.14,s):s>.01||!gl?1:0;
  const hub=1-weich(.02,.62,s);WELT.style.transform=`translate3d(0,${-hub*fm.hub*SH}px,0)`;st.setProperty('--hub',hub);
  const noch=legen(i);AK.style.visibility=noch?'':'hidden';
  const weg=weich(.06,.42,s);H1.style.transform=`translate3d(0,${-weg*SH*.10}px,0)`;H1.style.opacity=1-weg;KA.style.transform=`translate3d(0,${weg*SH*.14}px,0)`;KA.style.opacity=1-weg;KA.style.visibility=weg>.98?'hidden':'';
  const za=weich(.5,.68,s)*(1-weich(1.5,1.68,s));ZA.style.opacity=za;ZA.style.visibility=za?'visible':'hidden';if(za){/* Bleibt jemand mitten in der Fahrt stehen, zählt es von selbst bis 150 weiter. */zahl=Math.max(2+148*weich(.5,1.32,s),Math.min(150,zahl+schritt*.045));const v=2*Math.round(zahl/2);if(ZB.textContent!=v)ZB.textContent=v;ZA.classList.toggle('voll150',v===150)}else zahl=0;
  TU.style.opacity=weich(2.18,2.55,s);TU.style.visibility=s>2.15?'visible':'hidden';WELT.style.visibility=s>2.62?'hidden':'';const q=weich(2.6,2.95,s);st.setProperty('--q',q);
  const au=weich(2.3,2.6,s);AU.style.opacity=au;AU.style.visibility=au?'visible':'hidden';AU.style.transform=`translate3d(0,${(1-au)*46}px,0)`;
  const fest=ziel<3.1&&scrollY>=REISE.offsetTop,kw=fest?(1-weich(1.68,1.92,s))*(hoch?1-weich(1.3,1.5,s):1):1;KO.classList.toggle('fest',fest);KO.style.opacity=kw;KO.style.visibility=kw?'':'hidden'}
 function takt(jetzt){rf=0;if(!an)return;const dt=Math.min(64,jetzt-vor||16);vor=jetzt;schritt=dt;lies();const alt=s;s=s<0?ziel:s+(ziel-s)*(1-Math.exp(-dt/85));if(Math.abs(ziel-s)<.0006)s=ziel;zeichne(jetzt);reiseLeiste(ziel);if(an&&(s!==ziel||s!==alt||(lichtDa&&s<.16)||(zahl&&zahl<150)||film&&film.offen()))wach()}
 function wach(){if(!rf&&an)rf=requestAnimationFrame(takt)}
 function anpassen(){if(!START.clientHeight){an=false;return}const war=hoch,takt=innerWidth<861?128:178;mass();$('.raumboden').style.setProperty('--naht',takt*Math.floor(SH*.86/takt)-SH+'px');const d=Math.min(devicePixelRatio||1,hoch?2:1.5);for(const c of[CL,CF]){const b=Math.round(SW*d),h=Math.round(SH*d);if(c.width!==b||c.height!==h){c.width=b;c.height=h}}gemalt=-1;if(filmArt&&war!==hoch){lichtDa=false;if(gl)lichtLaden().catch(()=>{});folgeLaden()}an=true;wach()}
 new ResizeObserver(anpassen).observe(START);
 new IntersectionObserver(e=>{an=e[0].isIntersecting;if(an)wach();else{KO.classList.remove('fest');KO.style.cssText=''}}).observe(REISE);
 addEventListener('scroll',wach,{passive:true});
 mass();const ohne=()=>{gl=null;lichtDa=false;CL.remove();AK.style.opacity=.92;WELT.classList.add('an');wach()};
 CL.addEventListener('webglcontextlost',ohne);
 (lichtBauen()?lichtLaden():Promise.reject()).then(()=>{WELT.classList.add('an');wach()}).catch(ohne).then(folgeLaden);
}
