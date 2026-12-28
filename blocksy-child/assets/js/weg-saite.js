/* Streckenplan als Saitenbuendel. Viele Faeden starten beim Klick, laufen an
   jeder Station zusammen und werden bis zum Auftrag zu einer Linie. Einmal
   rund vier Sekunden, danach steht das Bild und bewegt sich nur noch auf
   Zeigen, Tippen oder Scrollen. Sendet und speichert nichts. Ohne Skript und
   bis zum Start steht die Linie aus weg.css. */
(() => {
  const plan = document.querySelector('.hu-flow .weg-plan:not(.weg-motiv)');
  const gleis = plan?.querySelector('.weg-plan__gleis');
  const leinwand = document.createElement('canvas');
  const stift = leinwand.getContext('2d');
  if (!gleis || !stift) return;

  const ruhig = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const halte = [...gleis.querySelectorAll('.weg-plan__halt')];
  const hier = halte.map(h => h.classList.contains('ist-hier'));
  const von = hier.indexOf(true);
  const bis = hier.lastIndexOf(true);
  const ganz = von === 0 && bis === halte.length - 1;
  const RAND = 48;                              // Luft fuer ausschlagende Faeden
  const BAUCH = [1, .78, .56, .36, .2];         // Weite je Abschnitt: aus Streuung wird Klarheit
  const HIN = 2300;
  const ZURUECK = 1100;

  leinwand.className = 'weg-saite';
  leinwand.setAttribute('aria-hidden', 'true');
  gleis.prepend(leinwand);

  let farbe = '0,0,0';
  let schein = '0,0,0';                         // Butter, auch auf Papier
  let orte = [];                                // Mitte jeder Station in px
  let mitte = 0;
  let breite = 0;
  let hoehe = 0;
  let weite = 0;
  let faeden = 0;

  let drehung = .6;
  let schwung = 0;                              // Drehgeschwindigkeit, klingt ab
  const zug = BAUCH.map(() => ({ lage: 0, tempo: 0 }));
  let front = ruhig ? 9 : 0;                    // wie weit die Strecke gezeichnet ist
  let zeiger = null;                            // Ort der Maus in Stationen
  let glut = 1;                                 // Staerke des Lichts
  let licht = null;                             // Ort des laufenden Lichts in Stationen
  let start = 0;
  let zuletzt = 0;
  let bild = 0;
  let sichtbar = true;
  let zaeh = 0;                                 // Bilder ueber 40 ms
  let sparsam = false;                          // langsamer Rechner: halb so viele Faeden

  const klemme = (w, a, b) => Math.max(a, Math.min(b, w));
  const sanft = t => t < .5 ? 2 * t * t : 1 - (2 - 2 * t) ** 2 / 2;

  function messen() {
    const g = gleis.getBoundingClientRect();
    if (!g.width) return;
    orte = halte.map(h => {
      const r = h.querySelector('i').getBoundingClientRect();
      mitte = r.top + r.height / 2 - g.top;
      return r.left + r.width / 2 - g.left;
    });
    const schmal = innerWidth < 1024;
    weite = schmal ? 12 : 26;
    faeden = schmal ? 13 : 26;
    const dichte = sparsam ? 1 : Math.min(2, devicePixelRatio || 1);
    breite = g.width + 2 * RAND;
    hoehe = 2 * (mitte + 4);
    leinwand.width = Math.round(breite * dichte);
    leinwand.height = Math.round(hoehe * dichte);
    leinwand.style.cssText = 'left:' + -RAND + 'px;top:-4px;width:' + breite + 'px;height:' + hoehe + 'px';
    stift.setTransform(dichte, 0, 0, dichte, RAND * dichte, 0);
    stift.lineCap = 'round';
    farbe = kanaele('--stempel');
    schein = kanaele('--marker');
    malen();
  }

  function kanaele(token) {
    stift.fillStyle = '#000';
    stift.fillStyle = getComputedStyle(plan).getPropertyValue(token).trim();
    return stift.fillStyle.slice(1).match(/../g).map(p => parseInt(p, 16)).join(',');
  }

  const xVon = s => {
    const i = klemme(Math.floor(s), 0, orte.length - 2);
    return orte[i] + (orte[i + 1] - orte[i]) * (s - i);
  };
  const hell = s => s >= von - .02 && s <= bis + .02;

  // Farbstopps nur dort dicht, wo sich die Helligkeit schnell aendert.
  let stuetzen = [];
  function stuetzenSetzen() {
    const ende = orte.length - 1;
    stuetzen = [von - .03, von, bis, bis + .03];
    for (let s = 0; s <= ende; s += .5) stuetzen.push(s);
    if (front < ende + .7) for (let d = 0; d <= 6; d++) stuetzen.push(front - d * .1);
    if (licht !== null) for (let d = -3; d <= 3; d++) stuetzen.push(licht + d * .2);
    stuetzen = stuetzen.filter(s => s >= 0 && s <= ende).sort((a, b) => a - b);
  }

  function verlauf(staerke) {
    const v = stift.createLinearGradient(orte[0], 0, orte[orte.length - 1], 0);
    const ende = orte.length - 1;
    for (const s of stuetzen) {
      const nah = licht === null ? 0 : Math.exp(-(((s - licht) / .3) ** 2));
      const da = klemme((front - s) / .12, 0, 1);
      const kopf = front < ende + .2 ? Math.exp(-(((s - front + .15) / .22) ** 2)) : 0;
      const grund = hell(s) ? staerke(s) : staerke(s) * .34;
      v.addColorStop(s / ende, 'rgba(' + farbe + ',' + klemme(da * (grund + .75 * Math.max(nah * glut, kopf)), 0, 1).toFixed(3) + ')');
    }
    return v;
  }

  function leuchten(s, y) {
    const x = xVon(s);
    const r = weite * 1.7;
    stift.globalAlpha = licht === null ? 1 : glut;
    const g = stift.createRadialGradient(x, y, 0, x, y, r);
    g.addColorStop(0, 'rgba(' + schein + ',.5)');
    g.addColorStop(.35, 'rgba(' + schein + ',.16)');
    g.addColorStop(1, 'rgba(' + schein + ',0)');
    stift.fillStyle = g;
    stift.fillRect(x - r, y - r, 2 * r, 2 * r);
    stift.globalAlpha = 1;
  }

  function malen() {
    if (orte.length < 2) return;
    stift.clearRect(-RAND, 0, breite, hoehe);
    stuetzenSetzen();
    const y0 = hoehe / 2;
    const ende = orte.length - 1;
    if (licht !== null) leuchten(licht, y0);
    else if (front > 0 && front < ende) leuchten(front, y0);
    for (let j = 0; j < faeden; j += sparsam ? 2 : 1) {
      // Goldener Winkel und wechselnder Abstand zur Mitte: dicht, aber nie gleichmaessig.
      const phase = 2.399963 * j;
      const radius = .35 + .65 * Math.sqrt((j + .5) / faeden);
      // Vordere Faeden sind kraeftiger als hintere: daraus entsteht Tiefe.
      stift.strokeStyle = verlauf(s => .26 + .22 * Math.sin(phase + 1.25 * s + drehung));
      stift.lineWidth = 1;
      stift.beginPath();
      for (let n = 0; n < orte.length - 1; n++) {
        const x0 = orte[n];
        const l = orte[n + 1] - x0;
        const teile = Math.max(10, Math.round(l / 9));
        for (let k = n ? 1 : 0; k <= teile; k++) {
          const f = k / teile;
          const s = n + f;
          const huelle = Math.sin(Math.PI * f);
          // Hinter der Front oeffnet sich das Buendel mit leichtem Ueberschwingen.
          const seit = Math.max(0, front - s);
          const auf = front > 8 ? 1 : 1 - Math.exp(-3.2 * seit) * Math.cos(5 * seit);
          const y = y0 + huelle * (weite * radius * BAUCH[n] * auf * Math.cos(phase + 1.25 * s + drehung) * (1 - .25 * Math.min(1, Math.abs(zug[n].lage) / 14)) + zug[n].lage);
          if (n || k) stift.lineTo(x0 + l * f, y); else stift.moveTo(x0, y);
        }
      }
      stift.stroke();
    }
    // Der Kern: beim Klick kaum da, beim Auftrag eine klare Linie.
    stift.strokeStyle = verlauf(s => .12 + .88 * (s / (orte.length - 1)) ** 1.3);
    stift.lineWidth = 2;
    stift.beginPath();
    for (let n = 0; n < orte.length - 1; n++) {
      const x0 = orte[n];
      const l = orte[n + 1] - x0;
      for (let k = n ? 1 : 0; k <= 16; k++) {
        const y = y0 + Math.sin(Math.PI * k / 16) * zug[n].lage;
        if (n || k) stift.lineTo(x0 + l * k / 16, y); else stift.moveTo(x0, y);
      }
    }
    stift.stroke();
  }

  function zuenden(i) {
    halte[i].classList.add('ist-durch');
  }

  function schlag(n, kraft) {
    zug[klemme(n, 0, zug.length - 1)].tempo += kraft;
  }

  function takt(zeit) {
    bild = 0;
    const dt = Math.min(.04, (zeit - zuletzt) / 1000 || .016);
    if (!sparsam && dt >= .04 && ++zaeh === 8) {
      sparsam = true;
      messen();
    }
    zuletzt = zeit;
    let laeuft = false;

    if (start) {
      const t = zeit - start;
      const ende = orte.length - 1;
      front = t < HIN ? sanft(t / HIN) * (ende + .3) : ende + .3 + (t - HIN) / 260;
      halte.forEach((h, i) => { if (front >= i + .05) zuenden(i); });
      schwung = Math.max(schwung, 2.4 * (1 - t / (HIN + 700)));
      if (ganz && t > HIN + 250) {
        const r = (t - HIN - 250) / ZURUECK;
        licht = r < 1 ? ende * (1 - sanft(r)) : null;
      }
      if (t > HIN + (ganz ? ZURUECK + 250 : 700)) {
        start = 0;
        front = 9;
        licht = null;
        glut = 0;
        plan.dispatchEvent(new CustomEvent('weg:da', { bubbles: true }));
      }
      laeuft = true;
    }

    if (!start) {
      if (zeiger !== null) {
        licht = licht === null ? zeiger : licht + (zeiger - licht) * (1 - Math.exp(-12 * dt));
        glut = Math.min(1, glut + 5 * dt);
        if (glut < 1 || Math.abs(zeiger - licht) > .004) laeuft = true;
      } else if (licht !== null) {
        glut -= 2.5 * dt;
        if (glut <= 0) { glut = 0; licht = null; }
        laeuft = true;
      }
    }

    drehung += schwung * dt;
    schwung *= Math.exp(-1.5 * dt);
    if (Math.abs(schwung) > .02) laeuft = true;
    zug.forEach(z => {
      z.tempo += (-420 * z.lage - 5.2 * z.tempo) * dt;
      z.lage = klemme(z.lage + z.tempo * dt, -weite, weite);
      if (Math.abs(z.lage) > .08 || Math.abs(z.tempo) > 2) laeuft = true;
      else z.lage = z.tempo = 0;
    });

    malen();
    if (laeuft && sichtbar) bild = requestAnimationFrame(takt);
  }

  function los() {
    if (!bild && sichtbar && !ruhig) { zuletzt = performance.now(); bild = requestAnimationFrame(takt); }
  }

  messen();
  new ResizeObserver(messen).observe(gleis);
  plan.classList.add('ist-bereit');
  if (ruhig) {
    halte.forEach((h, i) => zuenden(i));
    return;
  }

  new IntersectionObserver(([e]) => { sichtbar = e.isIntersecting; if (sichtbar) los(); }).observe(plan);

  // Zupfen: Wer die Linie kreuzt oder antippt, bringt den Abschnitt zum Schwingen.
  let letzte = null;
  plan.addEventListener('pointermove', e => {
    const g = gleis.getBoundingClientRect();
    const x = e.clientX - g.left;
    const y = e.clientY - g.top - mitte;
    if (letzte && x > orte[0] && x < orte[orte.length - 1]) {
      const n = orte.findLastIndex(o => o <= x);
      const nah = Math.exp(-((y / (weite + 6)) ** 2));
      schlag(n, klemme((y - letzte.y) * 16, -190, 190) * nah);
      schwung = klemme(schwung + (x - letzte.x) * .012 * nah, -3, 3);
      los();
    }
    letzte = { x, y };
    if (e.pointerType === 'mouse') {
      const n = klemme(orte.findLastIndex(o => o <= x), 0, orte.length - 2);
      zeiger = klemme(n + (x - orte[n]) / (orte[n + 1] - orte[n]), 0, orte.length - 1);
      los();
    }
  }, { passive: true });
  plan.addEventListener('pointerleave', () => { letzte = zeiger = null; los(); });
  plan.addEventListener('pointerdown', e => {
    const x = e.clientX - gleis.getBoundingClientRect().left;
    schlag(orte.findLastIndex(o => o <= x), 260);
    los();
  }, { passive: true });

  let hoch = scrollY;
  addEventListener('scroll', () => {
    if (sichtbar && !start) { schwung = klemme(schwung + (scrollY - hoch) * .006, -2.5, 2.5); los(); }
    hoch = scrollY;
  }, { passive: true });

  start = performance.now() + 150;
  front = 0;
  los();
})();
