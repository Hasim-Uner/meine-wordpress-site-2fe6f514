/* Eigene Bilder der Verkaufsseiten (inc/weg-motive.php). Im HTML steht der
   Endzustand; hier laeuft er einmal ab, rund fuenf Sekunden, und auf Zeigen
   oder Tippen noch einmal. Bei reduzierter Bewegung bleibt alles stehen. */
(() => {
  const plan = document.querySelector('.weg-motiv');
  if (!plan || !plan.animate || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const bild = plan.querySelector('.weg-motiv__bild');
  const halte = [...bild.querySelectorAll('.weg-motiv__halt')];
  const AUS = 'cubic-bezier(.22,1,.36,1)';
  const WEICH = 'cubic-bezier(.4,0,.2,1)';
  let offen = [];

  const linie = name => bild.querySelector('[data-linie="' + name + '"]');

  // Alle Bewegungen starten sofort und warten ueber die Verzoegerung.
  function spiele(el, bilder, ab, dauer, easing = AUS, mehr = {}) {
    const a = el.animate(bilder, { delay: ab, duration: dauer, easing, fill: 'backwards', ...mehr });
    offen.push(a);
    return a;
  }

  function ziehe(name, ab, dauer, von = 'links', easing = 'linear') {
    const zu = von === 'links' ? 'inset(-10px 100% -10px -10px)' : 'inset(-10px -10px -10px calc(100% + 10px))';
    spiele(linie(name), [{ clipPath: zu }, { clipPath: 'inset(-10px)' }], ab, dauer, easing);
  }

  // Deckt eine Linie im selben Takt auf, in dem der Punkt sie abfaehrt.
  function ziehtMit(name, bei, ab, dauer) {
    const el = linie(name);
    const k = el.querySelector('path').getBBox();
    const stufen = Array.from({ length: 21 }, (_, i) => k.x + k.width * i / 20);
    spiele(el, stufen.map(x => ({
      clipPath: 'inset(-10px ' + (100 - x) + '% -10px -10px)',
      offset: Math.min(1, Math.max(0, (bei(x) - ab) / dauer)),
    })), ab, dauer, 'linear');
  }

  function erscheine(el, ab, pseudo) {
    spiele(el, [{ scale: 0 }, { scale: 1 }], ab, 320, AUS, pseudo ? { pseudoElement: pseudo } : {});
  }

  function zeichne(halt, ab, dauer = 380) {
    const pfad = halt.querySelector('path');
    if (pfad) spiele(pfad, [{ strokeDashoffset: 1, opacity: 0 }, { opacity: 1, offset: .1 }, { strokeDashoffset: 0 }], ab, dauer, WEICH);
  }

  function halt(h, ab) {
    erscheine(h.querySelector('i'), ab);
    zeichne(h, ab + 120);
  }

  function puls(h, ab) {
    spiele(h.querySelector('i'), [{ transform: 'none' }, { transform: 'scale(1.35)', offset: .3 }, { transform: 'none' }], ab, 420, WEICH, { fill: 'none' });
  }

  // Ein Punkt faehrt eine Linie ab, gleich schnell in Bildpunkten.
  // Liefert die Zeit, zu der er an einer x-Lage vorbeikommt.
  function sende(name, ab, dauer, { von = 0, bis = 1, ende = 'weg' } = {}) {
    const pfad = linie(name).querySelector('path');
    const lang = pfad.getTotalLength();
    const breit = bild.clientWidth / 100;
    const hoch = bild.clientHeight / 96;
    const punkte = [];
    let weit = 0;
    for (let i = 0; i <= 60; i++) {
      const p = pfad.getPointAtLength(lang * (von + (bis - von) * i / 60));
      const x = p.x * breit;
      const y = p.y * hoch;
      const vor = punkte[i - 1];
      if (vor) weit += Math.hypot(x - vor.x, y - vor.y);
      punkte.push({ x, y, weit });
    }
    const punkt = document.createElement('span');
    punkt.className = 'weg-motiv__signal';
    bild.append(punkt);
    const a = spiele(punkt, punkte.map(p => ({ transform: 'translate(' + p.x + 'px,' + p.y + 'px)', offset: weit ? p.weit / weit : undefined })), ab, dauer, 'linear', { fill: 'both' });
    spiele(punkt, [{ opacity: 0 }, { opacity: 1 }], ab, 60, 'linear');
    if (ende === 'verpufft') {
      spiele(punkt, [{ scale: 1, opacity: 1 }, { scale: 2.6, opacity: 0 }], ab + dauer, 420, AUS, { fill: 'forwards' });
      setTimeout(() => punkt.remove(), ab + dauer + 420);
    } else {
      a.finished.then(() => punkt.remove(), () => punkt.remove());
    }
    return x => {
      const p = punkte.find(q => q.x >= x * breit - .5) || punkte[60];
      return ab + dauer * p.weit / weit;
    };
  }

  const lage = h => +h.style.getPropertyValue('--x');

  const ablaeufe = {
    // Der Punkt faehrt vor, hinter ihm steht jedes Mal ein Teil mehr.
    bau() {
      const bei = sende('stamm', 200, 3200);
      ziehtMit('stamm', bei, 200, 3200);
      halte.forEach(h => {
        const ab = bei(lage(h));
        erscheine(h.querySelector('i'), ab);
        zeichne(h, ab, 800);
      });
      const ziel = halte.at(-1).querySelector('svg');
      spiele(ziel, [{ translate: '0 0' }, { translate: '0 -4px', offset: .4 }, { translate: '0 0' }], 4250, 420, WEICH, { fill: 'none' });
    },

    // Beide Zaehlungen laufen ein, dann prueft der Abgleich Paar fuer Paar.
    abgleich() {
      ziehe('ads', 150, 1500);
      ziehe('post', 350, 1500);
      const breit = 1500 / 100;
      const [ads, post] = halte;
      halt(ads, 100);
      halt(post, 300);
      halte.slice(2, -1).forEach((h, i) => {
        const falsch = h.classList.contains('ist-falsch');
        const pruefung = 2150 + 330 * i;
        erscheine(h.querySelector('i'), 150 + lage(h) * breit);
        if (falsch) {
          spiele(h.querySelector('i'), [
            { backgroundColor: 'var(--stempel)', borderColor: 'var(--stempel)' },
            { backgroundColor: 'var(--papier)', borderColor: 'var(--matt)' },
          ], pruefung, 260, WEICH);
          spiele(h, [{ scale: '0 1' }, { scale: '1 1' }], pruefung, 260, AUS, { pseudoElement: '::after' });
          spiele(h.querySelector('b'), [{ opacity: 0 }, { opacity: 1 }], pruefung, 260, WEICH);
        } else {
          erscheine(h, 350 + lage(h) * breit, '::after');
          spiele(h, [{ scale: '1 0' }, { scale: '1 1' }], pruefung, 260, AUS, { pseudoElement: '::before' });
        }
      });
      halt(halte.at(-1), 3850);
    },

    // Erste Runde langsam; mit der Rueckmeldung laufen danach mehr Signale.
    kreis() {
      const bei = sende('hin', 250, 1300);
      ziehtMit('hin', bei, 250, 1300);
      halte.slice(0, 4).forEach((h, i) => halt(h, i ? bei(lage(h)) : 100));
      ziehe('zurueck', 1800, 1500, 'rechts');
      sende('zurueck', 1800, 1500);
      puls(halte[0], 3300);
      [0, 170, 340].forEach(mehr => sende('hin', 3450 + mehr, 1000));
      puls(halte[3], 4450);
    },

    // Jedes Signal nimmt beide Wege. Im Browser kommt nur das erste durch.
    gabel() {
      ziehe('browser', 100, 900);
      ziehe('stamm', 100, 300);
      ziehe('server', 400, 700);
      halte.forEach((h, i) => halt(h, [100, 300, 600, 700, 1050][i]));
      [0, 1, 2, 3].forEach(n => {
        const ab = 1300 + 650 * n;
        sende('stamm', ab, 420);
        sende('server', ab + 420, 1050);
        puls(halte[4], ab + 1470);
        if (n === 0) sende('browser', ab + 420, 850);
        else sende('browser', ab + 420, 420, { bis: .47, ende: 'verpufft' });
      });
    },

    // Unterwegs fallen Punkte heraus. Wo sie fallen, setzt ein Hebel an.
    verlust() {
      ziehe('stamm', 100, 900, 'links', WEICH);
      halte.forEach((h, i) => erscheine(h.querySelector('i'), 100 + 150 * i));
      const hebel = halte.filter(h => h.classList.contains('ist-hebel'));
      const takt = 2200;
      [0, 1, 2, 3].forEach(n => {
        const ab = 1000 + 260 * n;
        const ziel = hebel[n];
        const bis = ziel ? lage(ziel) / 100 : 1;
        sende('spur', ab, takt * bis, { bis });
        if (!ziel) { puls(halte.at(-1), ab + takt); return; }
        const da = ab + takt * bis;
        spiele(ziel, [{ scale: '1 0', transformOrigin: '50% 0' }, { scale: '1 1', transformOrigin: '50% 0' }], da, 300, AUS, { pseudoElement: '::before' });
        erscheine(ziel.querySelector('em'), da + 180);
      });
    },

    // Der Crawler nimmt Ast fuer Ast; was erreichbar ist, wird zur Linie.
    baum() {
      const [start, k1, k2, k3, k4, weiter, tempo, index] = halte;
      halt(start, 100);
      ziehe('stamm', 150, 350);
      ['g1', 'g2', 'g3'].forEach(n => ziehe(n, 300, 700));
      const ast = (n, ab, dauer, knoten, blatt) => {
        const bei = sende('a' + n, ab, dauer);
        ziehtMit('a' + n, bei, ab, dauer);
        knoten.forEach(k => erscheine(k.querySelector('i'), bei(lage(k))));
        halt(blatt, ab + dauer);
      };
      ast(1, 900, 850, [k1], weiter);
      ast(3, 2050, 900, [k4], tempo);
      ast(2, 3250, 950, [k2, k3], index);
      puls(index, 4700);
    },
  };

  function spieleAb() {
    if (offen.some(a => a.playState !== 'finished' && a.playState !== 'idle')) return;
    offen = [];
    ablaeufe[plan.dataset.motiv]?.();
  }

  document.fonts.ready.then(() => {
    spieleAb();
    plan.classList.add('ist-bereit');
    bild.addEventListener('pointerenter', spieleAb);
    bild.addEventListener('click', spieleAb);
  });
})();
