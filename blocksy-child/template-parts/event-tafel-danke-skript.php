<?php
/**
 * Berliner Event-Entwurf: Dankesseite füllen und die Tafel des Gastes aufdecken (JavaScript, von beiden Fassungen eingebunden).
 *
 * Die Szene ist dieselbe wie beim Ausziehen: das Bild zieht für die Dankesseite um und danach zurück.
 * Im Skript vorhanden sein müssen st, n, l, raf, c, male, SZ, VT, vAus und die Texthelfer der Anfrage.
 *
 * @package Blocksy_Child
 */

defined( 'ABSPATH' ) || exit;
?>
let text='';
const HEIM=$('.zug'),istEmpfang=()=>aufbau().startsWith('Empfang')||n>300;
/* Vorname nur, wenn er sicher einer ist */
const vorname=v=>{const w=v.trim().split(/\s+/);return w.length>1&&/^\p{Lu}[\p{L}'’-]{1,13}$/u.test(w[0])&&!/^(Herr|Frau|Familie|Dr|Prof|Firma|Team)$/i.test(w[0])?w[0]:''};
function danke(){const a=st.a,m=MON.find(q=>q[0]===a.monat),vor=vorname(a.name),wann=m?`${m[1]} 2027`:'',tag=a.mittag?'Mittag':'Abend',fremd=a.wer==='agentur'||a.wer==='veranstalter';
 const plan=n>300?'La Cocina macht uns einen Vorschlag für den Ablauf.':istEmpfang()?'Angefragt ist ein Empfang mit offenen Kochstationen.':'Erst kochen wir zusammen, dann sitzen wir an einer Tafel.';
 text=fremd?`Ich habe bei La Cocina in Berlin für ${menge()} angefragt${wann?`, für ${wann}`:''}. ${plan} Der Termin steht noch nicht fest. Das Angebot mit Ablauf, Menü und Preis folgt.`
  :`Wir gehen kochen! Ich habe bei La Cocina in Berlin für ${menge()} angefragt${wann?`, für ${wann}`:''}. ${plan} Der Termin steht noch nicht fest. Zwei Fragen vorab: Wer isst vegetarisch oder hat Allergien? Und wer schneidet freiwillig die Zwiebeln?`;
 const d={danke:vor?`Danke, ${vor}.`:'Danke.',firma:a.firma.trim(),karte:wann?`La Cocina Berlin, ${wann.replace(' ','\u00a0')}`:'La Cocina Berlin',weg:a.anruf?`telefonisch unter ${a.tel.trim()}.`:`per Mail an ${a.email.trim()}.`,
  plaetze:n>300||istEmpfang()?(n==1?'Gast':'Gäste'):(n==1?'Platz':'Plätze')+' an einer Tafel',bild:n>300?'So viele Gäste planen wir mit euch persönlich.':istEmpfang()?'So könnte euer Empfang aussehen.':`So könnte euer ${tag} aussehen.`,
  termin:m?`Welcher ${tag} im ${m[1]} ist noch frei?`:a.monat==='frueh'?`Welcher ${tag} ist als erster frei?`:'Wir schlagen euch freie Termine vor.',angebot:`Mit Ablauf, Menü und Preis für ${menge()}.`,
  gaeste:zahl(n),anlass:anlass(),aufbau:aufbau(),monat:monat()+(a.mittag?', lieber mittags':''),kontakt:`${a.name.trim()}, ${a.email.trim()}`,
  frage:fremd?'Gebt es schon mal weiter.':'Und wer schneidet die Zwiebeln?',fragetext:fremd?'Die Kurzfassung für alle, die mitentscheiden, ist fertig.':'Das könnt ihr schon mal unter euch klären. Die Nachricht ans Team ist fertig.',nachricht:text};
 for(const k in d)$(`[data-d=${k}]`).textContent=d[k];
 $('[data-kok]').textContent='';$('[data-team]').href='mailto:?subject='+encodeURIComponent(fremd?'Anfrage bei La Cocina Berlin':'Wir gehen kochen')+'&body='+encodeURIComponent(text);
 $('.dbild').append(c);document.body.classList.add('fertig');document.title='Anfrage angekommen · La Cocina Berlin';scrollTo({top:0,behavior:'instant'});$('#dh').focus({preventScroll:true});aufdecken()}
/* Die Tafel wächst auf genau die angefragte Gästezahl */
function aufdecken(){cancelAnimationFrame(raf);const Z=$('[data-dn]'),ziel=istEmpfang()?Math.max(VT+1,vAus(n)):vAus(n),gross=n>999?.62:n>99?.86:1;Z.style.fontSize=`calc(var(--g5)*${gross})`;Z.style.minWidth=zahl(n).length*.5+'em';szene();
 if(RUHIG){l=ziel;Z.textContent=zahl(n);return male(l)}
 const dauer=1500+Math.min(150,n)*9,da0=performance.now();let t0=0;l=0;Z.textContent=1;
 raf=requestAnimationFrame(function f(t){if(!SZ.tafel&&t-da0<4000){raf=requestAnimationFrame(f);return}t0||=t;const p=Math.min(1,Math.max(0,(t-t0-250)/dauer)),q=p<.5?4*p**3:1-(2-2*p)**3/2;l=ziel*q;Z.textContent=zahl(p<1?Math.max(1,istEmpfang()?Math.round(n*q):Math.min(n,Math.round(nAus(l)))):n);male(l);if(p<1)raf=requestAnimationFrame(f)})}
const zur=()=>{cancelAnimationFrame(raf);l=vAus(n);HEIM.prepend(c);document.body.classList.remove('fertig');document.title='Kochevents für Firmen in Berlin · La Cocina'};
