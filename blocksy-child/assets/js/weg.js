/* Leselinie der Verkaufsseiten. Der Streckenplan darueber ist reines HTML.
   Sendet und speichert nichts. Ohne Skript fehlt nur die Linie am Rand. */
(() => {
  const main = document.getElementById('main');
  if (!main || !document.querySelector('.weg-plan')) return;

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
  let geplant = false;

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
      const lage = h.getBoundingClientRect().top;
      const raster = mitlaufend(h)?.parentElement.getBoundingClientRect().top;
      return (raster ?? lage) - m.top + zeile / 2;
    });
    // Die Linie endet an der Oberkante der Anfrage-Tafel, sonst an der Ueberschrift.
    const letzte = titel[titel.length - 1];
    const tafel = letzte?.closest('.tafel, .contact-form-panel');
    if (tafel) lagen[lagen.length - 1] = tafel.getBoundingClientRect().top - m.top - 20;
    hoehe = lagen.length ? lagen[lagen.length - 1] : m.height;
    linie.style.height = hoehe + 'px';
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
    const y = unten ? hoehe : scrollY + innerHeight * .5 - oben;
    stand.style.transform = 'scaleY(' + Math.max(0, Math.min(1, y / hoehe)).toFixed(4) + ')';
    let aktiv = -1;
    lagen.forEach((lage, i) => { if (y >= lage) aktiv = i; });
    halte.forEach((halt, i) => {
      halt.classList.toggle('ist-da', i <= aktiv);
      halt.classList.toggle('ist-aktiv', i === aktiv);
    });
    ziel.classList.toggle('ist-da', y >= hoehe);
  }

  function planen() {
    if (!geplant) { geplant = true; requestAnimationFrame(zeichnen); }
  }

  new ResizeObserver(vermessen).observe(main);
  addEventListener('scroll', planen, { passive: true });
  document.fonts?.ready.then(vermessen);

  if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;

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
  main.querySelectorAll('.st-messtafel, .agentur-strecke, .agentur-fall-balken, .perf-order-list')
    .forEach(bild => beobachter.observe(bild));

  const signal = document.createElement('span');
  signal.className = 'weg-plan__signal';
  document.querySelector('.weg-plan__gleis').append(signal);
})();
