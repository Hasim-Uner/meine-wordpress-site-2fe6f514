/* Leselinie der Verkaufsseiten. Der Streckenplan darueber ist reines HTML.
   Sendet und speichert nichts. Ohne Skript fehlt nur die Linie am Rand. */
(() => {
  const main = document.getElementById('main');
  const plan = document.querySelector('.weg-plan');
  if (!main || !plan) return;
  const ruhig = matchMedia('(prefers-reduced-motion: reduce)').matches;
  // Flow Motion (inc/flow-motion.php): Licht laeuft weich nach, das
  // Saitenbuendel (weg-saite.js) ersetzt Signal und Kapsel.
  const fluss = document.body.classList.contains('hu-flow');

  const linie = document.createElement('div');
  linie.className = 'weg-linie';
  linie.setAttribute('aria-hidden', 'true');
  linie.innerHTML = '<span class="weg-linie__grund"></span><span class="weg-linie__stand"></span>' +
    '<span class="weg-linie__ziel"><svg viewBox="0 0 24 24"><path d="M2 0a22 22 0 0 0 22 22" fill="none" stroke="currentColor" stroke-width="4"/></svg></span>';
  main.append(linie);
  const stand = linie.children[1];
  const ziel = linie.children[2];

  // Ein Halt je Abschnitt mit Ueberschrift; der letzte ist die Anfrage.
  const titel = [...main.querySelectorAll('section')]
    .filter(s => !s.parentElement.closest('section') && !s.closest('.hu-authority-links') && !s.querySelector('h1'))
    .map(s => s.querySelector('h2')).filter(Boolean);
  const halte = titel.map(() => {
    const halt = document.createElement('span');
    halt.className = 'weg-linie__halt';
    linie.append(halt);
    return halt;
  });

  let oben = 0;
  let hoehe = 1;
  let lagen = [];
  let flaechen = [];
  let geplant = false;
  let lage = 0;
  let wartet = fluss && !ruhig;
  const kopf = fluss ? linie.appendChild(document.createElement('span')) : null;
  if (kopf) kopf.className = 'weg-linie__kopf';

  function mitlaufend(h) {
    for (let e = h; e && e.tagName !== 'SECTION'; e = e.parentElement) {
      if (getComputedStyle(e).position === 'sticky') return e;
    }
    return null;
  }

  function vermessen() {
    const m = main.getBoundingClientRect();
    oben = m.top + scrollY;
    lagen = titel.map(h => {
      const zeile = parseFloat(getComputedStyle(h).lineHeight) || 40;
      // Mitlaufende Ueberschriften stehen je nach Scrollstand woanders;
      // dann zaehlt der Anfang ihres Rasters.
      const eigen = h.getBoundingClientRect().top;
      const raster = mitlaufend(h)?.parentElement.getBoundingClientRect().top;
      return (raster ?? eigen) - m.top + zeile / 2;
    });
    // Die Linie endet an der Oberkante der Anfrage-Tafel, sonst an der Ueberschrift.
    const letzte = titel[titel.length - 1];
    const tafel = letzte?.closest('.tafel, .contact-form-panel');
    if (tafel) lagen[lagen.length - 1] = tafel.getBoundingClientRect().top - m.top - 20;
    hoehe = lagen.length ? lagen[lagen.length - 1] : m.height;
    linie.style.height = hoehe + 'px';
    // Auf dunklen Flaechen traegt die Linie Butter, auf Papier Tinte.
    const x = linie.getBoundingClientRect().left;
    // Manche Tafeln fuellen die Seite nur per Schatten; ihr Kasten ist schmaler.
    const randlos = e => (getComputedStyle(e).boxShadow.match(/[\d.]+px/g) || []).some(wert => parseFloat(wert) >= document.documentElement.clientWidth);
    const dunkel = [...main.querySelectorAll('.tafel, .agentur-dunkel')]
      .map(e => ({ r: e.getBoundingClientRect(), randlos: randlos(e) }))
      .filter(({ r, randlos }) => r.height && (randlos || (r.left <= x && r.right > x)))
      .map(({ r }) => r)
      .map(r => [r.top - m.top, r.bottom - m.top]);
    flaechen = dunkel;
    const teile = dunkel.flatMap(([von, bis]) => [
      'var(--stempel) ' + von + 'px', 'var(--marker) ' + von + 'px', 'var(--marker) ' + bis + 'px', 'var(--stempel) ' + bis + 'px'
    ]);
    if (teile.length) linie.style.setProperty('--weg-verlauf', 'linear-gradient(' + teile.join(', ') + ')');
    else linie.style.removeProperty('--weg-verlauf');
    const aufDunkel = y => dunkel.some(([von, bis]) => y >= von && y <= bis);
    halte.forEach((halt, i) => { halt.classList.toggle('ist-dunkel', aufDunkel(lagen[i])); });
    ziel.classList.toggle('ist-dunkel', aufDunkel(hoehe));
    halte.forEach((halt, i) => { halt.style.top = lagen[i] + 'px'; });
    if (letzte) {
      const am = tafel || letzte.closest('section').querySelector('.st-marke__nr, img') || letzte;
      ziel.style.width = Math.max(24, am.getBoundingClientRect().left - linie.getBoundingClientRect().left - (tafel ? 0 : 14)) + 'px';
    }
    zeichnen();
  }

  function zeichnen() {
    geplant = false;
    const unten = scrollY >= document.documentElement.scrollHeight - innerHeight - 4;
    let y = unten ? hoehe : scrollY + innerHeight * .5 - oben;
    if (kopf) y = nachziehen(Math.max(0, Math.min(hoehe, y)));
    stand.style.clipPath = 'inset(0 0 ' + (100 - 100 * Math.max(0, Math.min(1, y / hoehe))).toFixed(2) + '% 0)';
    let aktiv = -1;
    lagen.forEach((lage, i) => { if (y >= lage) aktiv = i; });
    halte.forEach((halt, i) => {
      halt.classList.toggle('ist-da', i <= aktiv);
      halt.classList.toggle('ist-aktiv', i === aktiv);
    });
    ziel.classList.toggle('ist-da', y >= hoehe);
  }

  // Das Licht folgt dem Scrollstand weich und zieht bei Tempo einen Schweif.
  function nachziehen(ziel) {
    if (wartet) ziel = 0;
    const rest = ziel - lage;
    if (ruhig || Math.abs(rest) < .5) lage = ziel;
    else {
      lage += rest * .16;
      planen();
    }
    kopf.style.transform = 'translateY(' + lage.toFixed(1) + 'px)';
    kopf.style.setProperty('--weg-tempo', Math.min(1, Math.abs(rest) / 260).toFixed(3));
    kopf.classList.toggle('ist-weg', lage < 2 || lage >= hoehe - 1);
    kopf.classList.toggle('ist-dunkel', flaechen.some(([von, bis]) => lage >= von && lage <= bis));
    return lage;
  }

  // Erst laeuft die Strecke durch, dann fliesst das Licht in die Leselinie.
  // Wer vorher scrollt, wartet nicht.
  function freigeben() {
    if (wartet) { wartet = false; planen(); }
  }

  function planen() {
    if (!geplant) { geplant = true; requestAnimationFrame(zeichnen); }
  }

  new ResizeObserver(vermessen).observe(main);
  addEventListener('scroll', planen, { passive: true });
  if (wartet) {
    plan.addEventListener('weg:da', freigeben, { once: true });
    addEventListener('scroll', freigeben, { once: true, passive: true });
    setTimeout(freigeben, plan.classList.contains('weg-motiv') ? 900 : 5000);
  }
  document.fonts?.ready.then(vermessen);

  // Routen mit eigenem Bild spielt weg-motiv.js ab.
  const mitMotiv = plan.classList.contains('weg-motiv');
  const mitKapsel = !fluss && !mitMotiv && document.body.classList.contains('hu-weg-fahrt');
  if (mitKapsel) fahrt();
  if (ruhig) return;

  // Der erste Bericht kennt die Lage beim Laden: Was schon zu sehen ist,
  // bleibt stehen. Alles darunter zeichnet sich beim Erreichen einmal.
  const beobachter = new IntersectionObserver(eintraege => {
    eintraege.forEach(({ target, isIntersecting }) => {
      const wartet = target.classList.contains('weg-wartet');
      if (isIntersecting) {
        beobachter.unobserve(target);
        if (wartet) target.classList.replace('weg-wartet', 'weg-lauf');
      } else if (!wartet) {
        target.classList.add('weg-wartet');
      }
    });
  }, { threshold: .35 });
  // Mit Flow Motion spielt flow-szenen.js alle Bilder ausser denen der Agentur-Seite.
  main.querySelectorAll('.agentur-strecke, .agentur-fall-balken' + (fluss ? '' : ', .st-messtafel, .perf-order-list, .strecke:has(.stationen), .ablauf, .wl-ablauf, .mas-schritte, .seo-angebot-schritte'))
    .forEach(bild => beobachter.observe(bild));

  if (!fluss && !mitKapsel && !mitMotiv) {
    const signal = document.createElement('span');
    signal.className = 'weg-plan__signal';
    // Vor dem letzten Halt: Der bleibt :last-child und schliesst rechts ab.
    plan.querySelector('.weg-plan__halt:last-child').before(signal);
  }

  /* Die Fahrt: Eine Kapsel faehrt den Abschnitt der Seite einmal ab. An jedem
     Halt oeffnet sie sich und zeichnet das Zeichen der Station, dann bleibt
     sie am letzten Halt stehen. Rund fuenf Sekunden, danach bewegt sie sich
     nur noch auf Zeigen oder Tippen. Bei reduzierter Bewegung steht sie gleich
     am Ziel. */
  function fahrt() {
    const gleis = plan.querySelector('.weg-plan__gleis');
    const abschnitt = plan.querySelector('.weg-plan__abschnitt');
    const alle = [...plan.querySelectorAll('.weg-plan__halt')];
    const hier = alle.filter(h => h.classList.contains('ist-hier'));
    const letzter = hier.length - 1;
    const zeichen = [
      'M4 3l9 4-3.9 1.3L7.6 12.6z',
      'M3 2.5h10v11H3zM3 6h10',
      'M3 4.5h10M3 8h10M3 11.5h5',
      'M4 13V9M8 13V3.5M12 13V6.5',
      'M8 3a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3.3 13.2a4.7 4.7 0 0 1 9.4 0',
      'M3 8.6l3.4 3.4L13 4.6',
    ];

    const kapsel = document.createElement('span');
    kapsel.className = 'weg-kapsel';
    kapsel.innerHTML = '<span class="weg-kapsel__schweif"></span><span class="weg-kapsel__welle"></span>' +
      '<span class="weg-kapsel__kern"></span><svg viewBox="0 0 16 16"><path pathLength="1"/></svg>';
    const pfad = kapsel.querySelector('path');
    const welle = kapsel.children[1];

    // Auf der Startseite leuchten die beiden Enden der Strecke auch in der Ueberschrift.
    const worte = document.body.classList.contains('home') ? [wort('Klick'), wort('Auftrag')] : [];

    let x = 0;
    let stelle = 0;
    let zug = null;
    let nummer = 0;

    const warte = ms => new Promise(r => { setTimeout(r, ms); });

    function wort(text) {
      const lauf = document.createTreeWalker(main.querySelector('h1'), NodeFilter.SHOW_TEXT);
      while (lauf.nextNode()) {
        const ab = lauf.currentNode.data.indexOf(text);
        if (ab < 0) continue;
        const rest = lauf.currentNode.splitText(ab);
        rest.splitText(text.length);
        const span = document.createElement('span');
        span.className = 'weg-wort';
        rest.replaceWith(span);
        span.append(rest);
        return span;
      }
      return null;
    }

    function mitte(i) {
      const punkt = hier[i].querySelector('i').getBoundingClientRect();
      return punkt.left + punkt.width / 2 - gleis.getBoundingClientRect().left;
    }

    function anteil(px) {
      return abschnitt.offsetWidth ? Math.max(0, Math.min(1, (px - abschnitt.offsetLeft) / abschnitt.offsetWidth)) : 1;
    }

    function stelleAuf(i) {
      x = mitte(i);
      kapsel.style.transform = 'translateX(' + x + 'px)';
    }

    function oeffnen(i, mitWelle) {
      stelle = i;
      hier.forEach((h, n) => h.classList.toggle('ist-aktiv', n === i));
      hier[i].classList.add('ist-durch');
      pfad.setAttribute('d', zeichen[alle.indexOf(hier[i])]);
      kapsel.classList.add('ist-offen');
      worte[0]?.classList.toggle('ist-an', i === 0 && letzter > 0);
      worte[1]?.classList.toggle('ist-an', i === letzter);
      if (mitWelle && !ruhig) {
        welle.animate(
          [{ transform: 'scale(1)', opacity: .8 }, { transform: 'scale(1.9)', opacity: 0 }],
          { duration: 700, easing: 'cubic-bezier(.22,1,.36,1)' }
        );
      }
    }

    // Faehrt zum Halt i. Ein neues Ziel uebernimmt aus der laufenden Bewegung.
    async function fahre(i, dauer, fuellen) {
      const nr = ++nummer;
      if (zug) {
        x = new DOMMatrix(getComputedStyle(kapsel).transform).m41;
        zug.cancel();
      }
      const von = x;
      const nach = mitte(i);
      const takt = { duration: dauer, easing: 'cubic-bezier(.6,0,.2,1)' };
      kapsel.classList.remove('ist-offen');
      kapsel.classList.add('ist-unterwegs');
      kapsel.style.setProperty('--weg-richtung', nach < von ? -1 : 1);
      hier.forEach(h => h.classList.remove('ist-aktiv'));
      if (fuellen) {
        abschnitt.animate([{ transform: 'scaleX(' + anteil(von) + ')' }, { transform: 'scaleX(' + anteil(nach) + ')' }], takt);
        abschnitt.style.transform = 'scaleX(' + anteil(nach) + ')';
      }
      zug = kapsel.animate([{ transform: 'translateX(' + von + 'px)' }, { transform: 'translateX(' + nach + 'px)' }], takt);
      x = nach;
      kapsel.style.transform = 'translateX(' + nach + 'px)';
      await zug.finished.catch(() => {});
      if (nr !== nummer) return;
      zug = null;
      kapsel.classList.remove('ist-unterwegs');
      oeffnen(i, i === letzter);
    }

    async function ersteFahrt() {
      abschnitt.style.transform = 'scaleX(0)';
      plan.classList.add('ist-bereit');
      stelleAuf(0);
      await warte(250);
      oeffnen(0, true);
      await warte(letzter ? 550 : 0);
      for (let i = 1; i <= letzter; i++) {
        await fahre(i, 400, true);
        if (i < letzter) await warte(200);
      }
      abschnitt.style.transform = '';
      zeigen();
      if (worte.length) rueckweg();
    }

    // Startseite: Der Auftrag meldet sich beim Klick zurueck, so wie
    // Abschluesse aus dem CRM an die Werbekonten gehen.
    async function rueckweg() {
      await warte(250);
      const licht = document.createElement('span');
      licht.className = 'weg-kapsel';
      licht.innerHTML = '<span class="weg-kapsel__schweif"></span><span class="weg-kapsel__welle"></span><span class="weg-kapsel__kern"></span>';
      licht.style.setProperty('--weg-richtung', -1);
      gleis.insertBefore(licht, kapsel);
      const ab = 'translateX(' + mitte(letzter) + 'px)';
      const an = 'translateX(' + mitte(0) + 'px)';
      licht.style.transform = an;
      const zugZurueck = licht.animate([{ transform: ab }, { transform: an }], { duration: 900, easing: 'cubic-bezier(.6,0,.2,1)' });
      requestAnimationFrame(() => licht.classList.add('ist-unterwegs'));
      await zugZurueck.finished;
      licht.classList.remove('ist-unterwegs');
      await licht.children[1].animate(
        [{ transform: 'scale(.5)', opacity: .8 }, { transform: 'scale(1.6)', opacity: 0 }],
        { duration: 600, easing: 'cubic-bezier(.22,1,.36,1)' }
      ).finished;
      licht.remove();
    }

    // Danach folgt die Kapsel dem Zeiger und kehrt an ihren Platz zurueck.
    function zeigen() {
      if (!letzter) return;
      const ziel = i => {
        if (i !== stelle || zug) { stelle = i; fahre(i, 260 + 60 * Math.abs(mitte(i) - x) / 200, false); }
      };
      const naechster = e => {
        const px = e.clientX - gleis.getBoundingClientRect().left;
        let best = 0;
        hier.forEach((h, i) => { if (Math.abs(mitte(i) - px) < Math.abs(mitte(best) - px)) best = i; });
        if (best !== stelle) ziel(best);
      };
      gleis.addEventListener('pointermove', naechster);
      gleis.addEventListener('pointerdown', naechster);
      gleis.addEventListener('pointerleave', () => { if (stelle !== letzter) ziel(letzter); });
    }

    gleis.append(kapsel);
    new ResizeObserver(() => { if (!zug) stelleAuf(stelle); }).observe(gleis);
    if (ruhig) {
      hier.forEach(h => h.classList.add('ist-durch'));
      stelleAuf(letzter);
      oeffnen(letzter, false);
    } else {
      ersteFahrt();
    }
  }
})();
