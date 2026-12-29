/**
 * Begleiter zum Mauszeiger (inc/flow-motion.php).
 *
 * Der Systemzeiger bleibt, wie er ist. Ein feiner Ring folgt ihm und hilft
 * nur dort, wo er etwas zu sagen hat: Er legt sich um Knoepfe, zeigt an Links,
 * wohin sie fuehren, und an Akkordeons, ob sie auf- oder zugehen. Ueber
 * Formularfeldern und beim Tippen verschwindet er.
 *
 * Nur mit Maus und ohne reduzierte Bewegung. Entsteht erst mit der ersten
 * Mausbewegung und rechnet nur, solange sich etwas bewegt.
 */
(() => {
  const fein = matchMedia('(hover: hover) and (pointer: fine)');
  const ruhig = matchMedia('(prefers-reduced-motion: reduce)');
  const erlaubt = () => fein.matches && !ruhig.matches;

  const KNOPF = '.tun, .tuer, .btn, .fs-knopf, button';
  const STUMM = 'input, textarea, select, label, iframe, video, form, [contenteditable], [role="dialog"], dialog, [class*="chat"], [id*="chat"]';
  const PFEIL = /\s*[\u2190-\u2199]\s*$/;
  const STILL = '.nur-vorlesen, .screen-reader-text';
  const FREI = 30;
  const MARKE = 26;

  const pfeile = new WeakMap();                 // Link -> Platz seines Pfeils
  const flaechen = new WeakMap();               // Links, die wie Knoepfe aussehen

  let ring = null;
  let zeichen = null;
  let bild = 0;
  let zuletzt = 0;
  let maus = { x: 0, y: 0 };
  let unter = null;                             // Element unter dem Zeiger
  let art = '';
  let ziel = null;                              // Element, an dem der Ring haengt
  let gehalten = null;                          // dasselbe im letzten Bild
  let oben = 0;                                 // und wo es dort stand
  let druck = 0;
  let geprueft = true;
  let hoch = scrollY;
  const ist = { x: 0, y: 0, b: FREI, h: FREI, r: FREI / 2 };

  // Was man vom Link sieht: Knoten ohne Leerraum und ohne Vorlesetext.
  const sichtbar = link => [...link.childNodes].filter(n => n.nodeType === 1 ? !n.matches(STILL) : n.nodeType === 3 && n.data.trim());
  const endetMitPfeil = link => PFEIL.test(sichtbar(link).pop()?.textContent || '');

  // Mit Maus zeigt der Ring den Pfeil eines Links erst beim Hingehen. Der
  // gedruckte Pfeil tritt dafuer zurueck, sein Platz bleibt. Karten und Knoepfe
  // behalten ihren; ohne Maus, beim Druck und bei Tastaturfokus steht er da.
  function ordnen() {
    const links = [...document.querySelectorAll('a[href]')].filter(a => endetMitPfeil(a)
      && sichtbar(a).filter(n => n.nodeType === 1).length < 2 && !a.closest(KNOPF + ', .leiste, ' + STUMM));
    const stile = links.map(a => { const c = getComputedStyle(a); return parseFloat(c.borderTopWidth) > 0 || !/^(transparent|rgba\(.*, 0\))$/.test(c.backgroundColor); });
    const mitLinie = [];
    links.forEach((link, i) => {
      if (stile[i]) return flaechen.set(link, link);
      const letzter = sichtbar(link).pop();
      let platz = letzter;
      if (letzter.nodeType === 3) {
        // Der Abstand davor gehoert zum Pfeil, sonst liefe die Unterstreichung weiter.
        // Gemeinsam gehuellt bleiben Text und Pfeil auch in Flex-Links ein Stueck.
        const pfeil = letzter.data.match(PFEIL)[0];
        const huelle = document.createElement('span');
        platz = document.createElement('span');
        letzter.data = letzter.data.slice(0, -pfeil.length);
        platz.textContent = pfeil;
        letzter.before(huelle);
        huelle.append(letzter, platz);
      } else if (letzter.textContent.trim().length !== 1) return;
      platz.classList.add('flow-pfeil-platz');
      link.classList.add('hat-pfeil');
      pfeile.set(link, platz);
      if (link.matches('.textlink')) mitLinie.push(link);
    });
    // Mit der endgueltigen Schrift erst alle messen, dann alle setzen.
    document.fonts.ready.then(() => mitLinie.map(link => pfeile.get(link).getBoundingClientRect().width + (pfeile.get(link).parentNode === link ? 4 : 0))
      .forEach((breite, i) => mitLinie[i].style.setProperty('--pfeil', breite.toFixed(1) + 'px')));
  }
  if (erlaubt()) ordnen();

  function bauen() {
    ring = document.createElement('div');
    ring.className = 'begleiter';
    ring.setAttribute('aria-hidden', 'true');
    ring.innerHTML = '<i></i><svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.6"><path class="begleiter__pfeil" d="M3 8h10M9 4l4 4-4 4"/><path class="begleiter__kreuz" d="M3 8h10M8 3v10"/></svg>';
    zeichen = ring.querySelector('svg');
    document.body.append(ring);
    ist.x = maus.x;
    ist.y = maus.y;
    hoch = scrollY;
  }

  // Wohin fuehrt der Link? Nach unten oder oben auf der Seite, weiter oder hinaus.
  function richtung(link) {
    if (link.origin !== location.origin) return 'hinaus';
    if (link.hash && link.pathname === location.pathname) {
      const marke = document.getElementById(link.hash.slice(1));
      return marke && marke.getBoundingClientRect().top < 0 ? 'hoch' : 'runter';
    }
    return 'weiter';
  }

  function deuten(el) {
    ziel = null;
    if (!el || !el.closest || el.closest(STUMM)) return 'aus';
    const knopf = el.closest(KNOPF) || flaechen.get(el.closest('a[href]'));
    if (knopf) {
      if (knopf.disabled) return 'aus';
      ziel = knopf;
      return 'knopf';
    }
    const kopf = el.closest('summary');
    if (kopf) {
      ziel = kopf;
      return kopf.parentElement.open ? 'zu' : 'auf';
    }
    const link = el.closest('a[href]');
    if (link) {
      if (pfeile.has(link)) {
        ziel = pfeile.get(link);
        return richtung(link);
      }
      // Grosse Linkflaechen umrandet er wie Knoepfe, statt ihren Text zu verdecken.
      if (link.offsetHeight > 60) {
        ziel = link;
        return 'knopf';
      }
      // Im Fliesstext und im Menue ist neben dem Link kein Platz fuer ein Zeichen.
      const absatz = link.closest('p, li, nav');
      if (absatz && (absatz.matches('.leiste nav') || absatz.textContent.trim().length > link.textContent.trim().length + 3)) return 'frei';
      if (endetMitPfeil(link)) return 'frei';
      ziel = link;
      return richtung(link);
    }
    if (el.closest('.weg-plan')) return 'linie';
    return 'frei';
  }

  function pruefen() {
    geprueft = true;
    const neu = deuten(unter);
    // Farbe des Grundes: --stempel ist auf Papier Tinte, auf dunklen Flaechen Butter.
    if (unter && unter.closest) {
      const stil = getComputedStyle(unter);
      ring.style.setProperty('--b-farbe', stil.getPropertyValue('--stempel'));
      ring.style.setProperty('--b-grund', stil.getPropertyValue('--papier'));
    }
    if (neu !== art) ring.dataset.art = art = neu;
  }

  function takt(zeit) {
    bild = 0;
    const dt = Math.min(.04, (zeit - zuletzt) / 1000 || .016);
    zuletzt = zeit;
    if (scrollY !== hoch) {
      hoch = scrollY;
      unter = document.elementFromPoint(maus.x, maus.y);
      geprueft = false;
    }
    if (!geprueft) pruefen();

    let soll = { x: maus.x, y: maus.y, b: FREI, h: FREI, r: FREI / 2 };
    const k = ziel && [...ziel.getClientRects()].pop();
    if (k) {
      // Rollt das Element mit der Seite, rollt der Ring ohne Verzug mit.
      if (gehalten === ziel) ist.y += k.top - oben;
      oben = k.top;
    }
    gehalten = k ? ziel : null;
    if (k && art === 'knopf') {
      const rand = 5;
      // Der Ring sitzt am Knopf und gibt dem Zeiger ein wenig nach.
      soll = {
        x: k.left + k.width / 2 + (maus.x - k.left - k.width / 2) * .04,
        y: k.top + k.height / 2 + (maus.y - k.top - k.height / 2) * .08,
        b: k.width + 2 * rand, h: k.height + 2 * rand,
        r: parseFloat(getComputedStyle(ziel).borderTopLeftRadius) + rand || rand,
      };
    } else if (k && ziel.classList.contains('flow-pfeil-platz')) {
      // Genau dort, wo der eigene Pfeil des Links stand.
      soll = { x: k.right + 1, y: k.top + k.height / 2, b: MARKE, h: MARKE, r: MARKE / 2 };
    } else if (k) {
      // Zeichen hinter dem Link, bei Akkordeons auf der Kante, an der sie aufgehen.
      const falte = art === 'auf' || art === 'zu';
      soll = {
        x: falte ? maus.x : Math.min(k.right + 20, innerWidth - 18),
        y: falte ? k.bottom : k.top + k.height / 2,
        b: MARKE, h: MARKE, r: MARKE / 2,
      };
    }

    const zug = 1 - Math.exp(-dt * (ziel || ist.b > FREI + 6 ? 22 : 15));
    let rest = 0;
    for (const w in ist) {
      const weg = soll[w] - ist[w];
      ist[w] += weg * zug;
      rest = Math.max(rest, Math.abs(weg));
    }
    druck *= Math.exp(-dt * 9);

    // Frei bewegt streckt er sich leicht in Fahrtrichtung.
    let form = '';
    if (art === 'frei' && ist.b < FREI + 6) {
      const dx = maus.x - ist.x;
      const dy = maus.y - ist.y;
      const s = Math.min(.35, Math.hypot(dx, dy) / 220);
      const w = Math.atan2(dy, dx);
      form = ` rotate(${w}rad) scale(${1 + s}, ${1 - s * .6}) rotate(${-w}rad)`;
    }
    ring.style.width = ist.b.toFixed(1) + 'px';
    ring.style.height = ist.h.toFixed(1) + 'px';
    ring.style.borderRadius = ist.r.toFixed(1) + 'px';
    ring.style.transform = `translate(${(ist.x - ist.b / 2).toFixed(1)}px, ${(ist.y - ist.h / 2).toFixed(1)}px)${form} scale(${(1 - druck * (ziel ? .04 : .25)).toFixed(3)})`;

    if (rest > .1 || druck > .01) bild = requestAnimationFrame(takt);
  }

  function los() {
    if (bild || !ring) return;
    zuletzt = performance.now();
    bild = requestAnimationFrame(takt);
  }

  function zeigen(an) {
    if (ring) ring.classList.toggle('ist-da', an);
  }

  addEventListener('pointermove', e => {
    if (e.pointerType !== 'mouse' || !erlaubt()) return zeigen(false);
    maus = { x: e.clientX, y: e.clientY };
    if (!ring) bauen();
    if (e.target !== unter) { unter = e.target; geprueft = false; }
    zeigen(true);
    los();
  }, { passive: true });

  addEventListener('pointerdown', e => {
    if (!ring || e.pointerType !== 'mouse') return;
    druck = 1;
    ring.classList.remove('ist-klick');
    void ring.offsetWidth;
    ring.classList.add('ist-klick');
    los();
  }, { passive: true });

  // Nach dem Klick kann sich die Bedeutung aendern: auf wird zu.
  addEventListener('click', () => setTimeout(() => {
    unter = document.elementFromPoint(maus.x, maus.y);
    geprueft = false;
    los();
  }, 60), { passive: true });
  addEventListener('scroll', () => {
    if (ring && ring.classList.contains('ist-da')) los();
  }, { passive: true });
  addEventListener('keydown', () => zeigen(false), { passive: true });
  document.documentElement.addEventListener('pointerleave', () => zeigen(false));
  addEventListener('blur', () => zeigen(false));
  ruhig.addEventListener('change', () => zeigen(false));
})();
