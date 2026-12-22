<?php
/**
 * Berliner Event-Entwurf: die ausziehbare Tafel als gezeichnete Szene in Perspektive (JavaScript, von beiden Fassungen eingebunden).
 *
 * Erwartet: $hu_licht (Stärke des Kerzenscheins, 0 bis 1), $hu_hell (wahr: heller Raum bei Tag). Im Skript vorhanden sein müssen c, x, r und n.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
/* Tafel ausziehen: eine gezeichnete Szene in echter Perspektive. Je weiter gezogen wird, desto länger wird die Tafel, desto mehr Stühle und Gedecke rücken nach. */
const KA=(()=>{const a=.60,p=.335,P=[-1.75,-2.75,2.62],f=[Math.cos(p)*Math.cos(a),Math.cos(p)*Math.sin(a),-Math.sin(p)],re=[Math.sin(a),-Math.cos(a),0],u=[re[1]*f[2]-re[2]*f[1],re[2]*f[0]-re[0]*f[2],re[0]*f[1]-re[1]*f[0]];return{P,f,re,u,F:.74,mx:.445}})();
const FEIN=<?php echo empty( $hu_hell ) ? "'217,207,193'" : "'60,46,34'"; ?>,LICHT=<?php echo (float) ( $hu_licht ?? 0.5 ); ?>,PL=.6,TB=.52,TH=.75,LMAX=75*PL,dot=(a,b)=>a[0]*b[0]+a[1]*b[1]+a[2]*b[2];
/* Reglerweg und Tischlänge gehören zusammen: der Griff liegt immer am Tischende. */
const anteil=L=>{const q=[L-KA.P[0],-KA.P[1],TH-KA.P[2]];return KA.mx+KA.F*dot(q,KA.re)/dot(q,KA.f)};
const laenge=t=>{const k=(t-KA.mx)/KA.F,q=[-KA.P[0],-KA.P[1],TH-KA.P[2]];return(k*dot(q,KA.f)-dot(q,KA.re))/(KA.re[0]-k*KA.f[0])};
const A0=anteil(PL*.5),A1=anteil(LMAX),VT=880;
const nAus=v=>v<=VT?Math.max(1,Math.min(150,2*laenge(A0+(A1-A0)*v/VT)/PL)):150*(1000/150)**((v-VT)/(1000-VT));
const vAus=n=>n<=150?Math.max(0,(anteil(n*PL/2)-A0)/(A1-A0)*VT):VT+(1000-VT)*Math.log(n/150)/Math.log(1000/150);
function male(v){
 const d=Math.min(2,devicePixelRatio),W=c.clientWidth,H=c.clientHeight;if(!W)return;

 c.width=W*d;c.height=H*d;x.setTransform(d,0,0,d,0,0);x.lineCap=x.lineJoin='round';
 const B=Math.max(W,H*1.25),ox=0,my=H*.485+B*.012,f=KA.F*B,px=(X,Y,Z)=>{const q=[X-KA.P[0],Y-KA.P[1],Z-KA.P[2]],t=Math.max(.05,dot(q,KA.f));return[ox+KA.mx*B+f*dot(q,KA.re)/t,my-f*dot(q,KA.u)/t,f/t]};
 const zug=(P,zu)=>{x.beginPath();P.forEach((p,i)=>{const q=px(...p);i?x.lineTo(q[0],q[1]):x.moveTo(q[0],q[1])});if(zu)x.closePath()};
 const ring=(X,Y,Z,R,m)=>{const P=[];for(let i=0;i<m;i++){const w=i/m*6.2832;P.push([X+R*Math.cos(w),Y+R*Math.sin(w),Z])}zug(P,true)};
 const HOLZ='#1b1512',RAND='#d9cfc1',ROHR='#c0955a',TUCH='#faf8f5',TINTE='#2a2521';
 /* Dielen */
 x.lineWidth=1;for(let y=-3;y<9;y+=.42){x.strokeStyle='rgba('+FEIN+',.09)';zug([[-1,y,0],[70,y,0]]);x.stroke()}
 /* Fensterfront */
 x.strokeStyle='rgba('+FEIN+',.24)';for(let X=-.6;X<62;X+=2.5){const k=px(X,3.6,1)[2];x.lineWidth=Math.min(1.1,k*.012+.15);const b=[];for(let i=0;i<=10;i++){const w=Math.PI*i/10;b.push([X+.8-.8*Math.cos(w),3.6,2.35+.8*Math.sin(w)])}zug([[X,3.6,.5],...b,[X+1.6,3.6,.5]],true);x.stroke();if(k>16){for(const q of[.53,1.07]){zug([[X+q,3.6,.5],[X+q,3.6,3.09]]);x.stroke()}for(const h of[1.1,1.72,2.35]){zug([[X,3.6,h],[X+1.6,3.6,h]]);x.stroke()}}}
 /* Bugholzstuhl: zwei Bögen, runder Sitz mit Wiener Geflecht */
 const kurve=(P,m)=>{const Q=[P[0],...P,P[P.length-1]],o=[];for(let i=1;i<Q.length-2;i++)for(let q=0;q<m;q++){const t=q/m;o.push([0,1,2].map(j=>.5*(2*Q[i][j]+(Q[i+1][j]-Q[i-1][j])*t+(2*Q[i-1][j]-5*Q[i][j]+4*Q[i+1][j]-Q[i+2][j])*t*t+(3*Q[i][j]-Q[i-1][j]-3*Q[i+1][j]+Q[i+2][j])*t**3)))}o.push(P[P.length-1]);return o};
 const sp=a=>[...a,...a.slice(0,-1).reverse().map(([X,Y,Z])=>[-X,Y,Z])];
 const stuhl=(X,Y,s)=>{const k=px(X,Y,.6)[2],m=k>70?6:k>22?3:2,o=P=>P.map(([a,b,e])=>[X+a,Y+s*b,e]),holz=(P,w)=>{zug(o(P));x.strokeStyle=RAND;x.lineWidth=Math.max(.9,w*k+Math.min(1.7,.5+k*.012));x.stroke();if(k>16){zug(o(P));x.strokeStyle=HOLZ;x.lineWidth=Math.max(.3,w*k);x.stroke()}};
  const bogen=kurve(sp([[-.19,-.1,.45],[-.205,-.17,.64],[-.19,-.225,.80],[-.12,-.255,.91],[0,-.265,.945]]),m),innen=kurve(sp([[-.105,-.165,.46],[-.118,-.2,.60],[-.098,-.23,.74],[0,-.245,.82]]),m);
  const sitz=()=>{x.fillStyle=HOLZ;ring(X,Y,.455,.215,k>50?36:14);x.fill();x.strokeStyle=RAND;x.lineWidth=Math.max(.7,Math.min(1.5,k*.012));x.stroke();if(k>24){ring(X,Y,.46,.172,k>50?32:14);x.strokeStyle=ROHR;x.lineWidth=.9;x.stroke()}
   if(k>44){x.lineWidth=k>90?.75:.5;const R=.168,g=k>90?.042:.056;x.beginPath();for(const w of[0,.7854,1.5708,2.3562])for(let q=-R+g/2;q<R;q+=w%1.57>.1&&w%1.57<1.5?g*1.41:g){const h=Math.sqrt(R*R-q*q),C=Math.cos(w),S=Math.sin(w),a=px(X+C*q-S*h,Y+S*q+C*h,.46),b=px(X+C*q+S*h,Y+S*q-C*h,.46);x.moveTo(a[0],a[1]);x.lineTo(b[0],b[1])}x.stroke()}};
  if(k>9){holz([[-.15,.13,.45],[-.18,.19,0]],.024);holz([[.15,.13,.45],[.18,.19,0]],.024);holz([[-.19,-.1,.45],[-.205,-.23,0]],.026);holz([[.19,-.1,.45],[.205,-.23,0]],.026)}
  if(s>0){sitz();if(k>13)holz(innen,.02);holz(bogen,.027)}else{if(k>13)holz(innen,.02);holz(bogen,.027);sitz()}};
 /* Gläser und Gedeck */
 const kerze=X=>{const[a,b,k]=px(X,0,TH),h=px(X,0,TH+.3);const g=x.createRadialGradient(h[0],h[1],0,h[0],h[1],k*.75);g.addColorStop(0,'rgba(255,186,96,'+LICHT+')');g.addColorStop(.3,'rgba(255,170,80,'+LICHT*.32+')');g.addColorStop(1,'rgba(255,160,70,0)');x.fillStyle=g;x.fillRect(h[0]-k*.8,h[1]-k*.8,k*1.6,k*1.6);
  x.strokeStyle=TINTE;x.lineWidth=Math.max(.9,k*.034);x.beginPath();x.moveTo(a,b);x.lineTo(h[0],h[1]);x.stroke();if(k>18){x.strokeStyle='#fff';x.lineWidth=k*.034-1.4;const m=px(X,0,TH+.06);x.beginPath();x.moveTo(m[0],m[1]);x.lineTo(h[0],h[1]);x.stroke();ring(X,0,TH+.004,.045,18);x.fillStyle='#c79a5b';x.fill();x.strokeStyle=TINTE;x.lineWidth=.8;x.stroke()}
  x.fillStyle='#ffc875';x.beginPath();x.ellipse(h[0],h[1]-k*.03,Math.max(.8,k*.013),Math.max(1.5,k*.036),0,0,7);x.fill()};
 const glas=(X,Y,wein)=>{const k=px(X,Y,TH)[2];if(k<26)return;const v=px(X,Y,TH),m=px(X,Y,TH+.09);x.strokeStyle='#4a423c';x.lineWidth=Math.max(.6,k*.006);ring(X,Y,TH,.032,14);x.fillStyle='rgba(255,255,255,.6)';x.fill();x.stroke();x.beginPath();x.moveTo(v[0],v[1]);x.lineTo(m[0],m[1]);x.stroke();
  const o=px(X,Y,TH+.2),u=px(X,Y,TH+.145),b=k*.036;x.beginPath();x.moveTo(o[0]-b*.86,o[1]);x.bezierCurveTo(o[0]-b*1.5,u[1]+b*.4,m[0]-b*.7,m[1],m[0],m[1]);x.bezierCurveTo(m[0]+b*.7,m[1],o[0]+b*1.5,u[1]+b*.4,o[0]+b*.86,o[1]);x.fillStyle='rgba(255,255,255,.5)';x.fill();
  if(wein){x.save();x.clip();x.fillStyle='#8c1420';x.fillRect(u[0]-b*2,u[1],b*4,k);x.restore()}x.stroke();x.beginPath();x.ellipse(o[0],o[1],b*.86,b*.3,0,0,7);x.stroke()};
 const gedeck=(X,Y,s,rot)=>{const k=px(X,Y,TH)[2],m=k>60?34:k>20?18:9;if(k>11){ring(X+.014,Y-.014,TH,.138,m);x.fillStyle='rgba(42,37,33,.16)';x.fill()}ring(X,Y,TH+.012,.135,m);x.fillStyle='#fff';x.fill();x.strokeStyle='#5b524b';x.lineWidth=Math.max(.45,Math.min(1.1,k*.009));x.stroke();if(k>24){ring(X,Y,TH+.008,.092,m);x.lineWidth*=.7;x.stroke()}
  if(k>15||rot){const w=rot?.145:.12,h=rot&&k<30?.075:.042;zug([[X-h,Y-w,TH+.02],[X+h,Y-w,TH+.02],[X+h,Y+w,TH+.02],[X-h,Y+w,TH+.02]],true);x.fillStyle=rot?'#b3141f':TINTE;x.fill()}
  if(k>34)for(const[q,a]of[[-.18,.1],[.175,.105],[.2,.09]]){zug([[X+q,Y-a,TH+.004],[X+q,Y+a,TH+.004]]);x.strokeStyle='#5b524b';x.lineWidth=Math.max(.8,k*.012);x.stroke();if(k>70){x.strokeStyle='#fff';x.lineWidth=k*.012-1;x.stroke()}}};
 const t=v<=VT?A0+(A1-A0)*v/VT:A1;let griff;
 if(n<=150){const L=laenge(t),s=Math.ceil(n/2),p=L/s,mitte=i=>p*(i+.5);
  for(let i=s-1;i>=0;i--)if(2*i+1<=n)stuhl(mitte(i),TB+.1,-1);
  /* Tischtuch: Fall vorn und links, dann die Platte */
  const E=.0,f0=TH-.27;zug([[-.08,-TB,TH],[L+.08,-TB,TH],[L+.08,-TB,f0],[-.08,-TB,f0]],true);x.fillStyle='#d8d1c7';x.fill();zug([[-.08,-TB,TH],[-.08,TB,TH],[-.08,TB,f0],[-.08,-TB,f0]],true);x.fillStyle='#e9e4dc';x.fill();
  x.strokeStyle='rgba(42,37,33,.3)';for(let X=.05;X<Math.min(L,14);X+=.17){const k=px(X,-TB,TH)[2];x.lineWidth=Math.min(.9,k*.008);zug([[X,-TB,TH-.03-.05*Math.abs(Math.sin(X*9))],[X+.012*Math.sin(X*31),-TB,f0]]);x.stroke()}for(let Y=-TB+.1;Y<TB;Y+=.16){x.lineWidth=.8;zug([[-.08,Y,TH-.05-.05*Math.abs(Math.sin(Y*11))],[-.08,Y+.014,f0]]);x.stroke()}
  zug([[-.08,-TB,TH],[L+.08,-TB,TH],[L+.08,TB,TH],[-.08,TB,TH]],true);x.fillStyle=TUCH;x.fill();x.strokeStyle='rgba(42,37,33,.28)';x.lineWidth=.8;x.stroke();
  const ker=[];for(let X=Math.min(.9,L/2);X<L-.1;X+=1.8)ker.push(X);let q=ker.length-1;
  for(let i=s-1;i>=0;i--){const X=mitte(i);if(2*i+1<=n)gedeck(X,TB-.2,-1,i===0);if(2*i+2<=n)gedeck(X,-TB+.2,1,false);if(2*i+1<=n)glas(X-.2,TB-.36,true);while(q>=0&&ker[q]>=X-p/2){kerze(ker[q--])}if(2*i+2<=n)glas(X+.2,-TB+.37,true)}while(q>=0)kerze(ker[q--]);
  for(let i=s-1;i>=0;i--)if(2*i+2<=n)stuhl(mitte(i),-TB-.14,1);
  griff=px(L+.08,0,TH);
 }else{const m=Math.ceil(n/8),T=[];/* Empfang: Stehtische füllen den Raum */
  for(let i=0;i<m;i++){const re=Math.floor(i/5);T.push([re*1.75+(i%5%2)*.6+.5,(i%5)*1.2-1.35])}
  T.sort((a,b)=>dot([b[0],b[1],0],KA.f)-dot([a[0],a[1],0],KA.f));let k=0;for(const[X,Y]of T){const g=px(X,Y,1.05)[2],a=px(X,Y,0),b=px(X,Y,1.05);ring(X,Y,0,.24,18);x.strokeStyle=RAND;x.fillStyle=HOLZ;x.lineWidth=Math.max(.6,g*.01);x.fill();x.stroke();x.lineWidth=Math.max(1,g*.05);x.beginPath();x.moveTo(a[0],a[1]);x.lineTo(b[0],b[1]);x.stroke();
   ring(X,Y,1.02,.36,g>40?34:16);x.fillStyle='#d8d1c7';x.fill();ring(X,Y,1.05,.36,g>40?34:16);x.fillStyle=TUCH;x.fill();x.lineWidth=.7;x.strokeStyle='rgba(42,37,33,.4)';x.stroke();for(let j=0;j<8;j++){const w=j*.7854+.3,Q=px(X+.25*Math.cos(w),Y+.25*Math.sin(w),1.05),R=Math.max(.8,g*.034);x.beginPath();x.ellipse(Q[0],Q[1],R,R*.6,0,0,7);x.fillStyle='#8c1420';x.fill()}}
  griff=px(LMAX,0,TH);griff[0]+=(W-42-griff[0])*(v-VT)/(1000-VT)}
 /* Der unsichtbare Regler liegt genau unter dem Weg des Griffs */
 if(r.style){const a=ox+A0*B+4;r.style.left=a+'px';r.style.width=W-22-a+'px'}
 const hx=Math.min(W-30,griff[0]+12),hy=Math.max(34,griff[1]);x.fillStyle='#a3161a';x.beginPath();x.arc(hx,hy,25,0,7);x.fill();x.strokeStyle='#fff';x.lineWidth=1.8;x.beginPath();x.moveTo(hx-5,hy-8);x.lineTo(hx-12,hy);x.lineTo(hx-5,hy+8);x.moveTo(hx+5,hy-8);x.lineTo(hx+12,hy);x.lineTo(hx+5,hy+8);x.stroke()}
