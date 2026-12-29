/* Flow Motion, Szenen: Jede Verkaufsseite bewegt das Bild, das ihr Thema
   erklaert. Im HTML steht der Endzustand; Linien, Balken und Zahlen laufen
   beim Erreichen einmal dorthin. Text wartet nie. Ohne Skript, beim Drucken
   und bei reduzierter Bewegung steht alles fertig da. */
(() => {
  const main = document.getElementById('main');
  if (!main || !main.animate || !window.IntersectionObserver ||
    matchMedia('(prefers-reduced-motion: reduce)').matches || navigator.connection?.saveData) return;

  const AUS = 'cubic-bezier(.22,1,.36,1)';
  const WEICH = 'cubic-bezier(.5,0,.25,1)';
  const eins = (wahl, in_ = main) => in_.querySelector(wahl);
  const alle = (wahl, in_ = main) => [...in_.querySelectorAll(wahl)];

  /* ── Buehne ─────────────────────────────────────────────────── */

  // Eine Szene haelt ihre Bewegungen am Anfang an, bis ihr Bild zu sehen ist.
  const szenen = new Map();

  function neueSzene(los) {
    const s = { teile: [], danach: [], enden: [], los };
    s.bewege = (el, bilder, ab, dauer, easing = AUS, mehr = {}) => {
      if (!el) return null;
      const a = el.animate(bilder, { delay: ab, duration: dauer, easing, fill: 'backwards', ...mehr });
      if (!s.los) a.pause();
      s.teile.push(a);
      return a;
    };
    // Fuer alles, was erst beim Start gemessen oder geschrieben werden darf.
    s.beiStart = tun => { if (los) tun(); else s.danach.push(tun); };
    return s;
  }

  function szene(ziel, baue) {
    if (!ziel) return;
    const s = neueSzene(false);
    s.baue = () => baue(s, ziel);
    szenen.set(ziel, s);
    waechter.observe(ziel);
  }

  // Im Kopf der Seite: spielt beim Laden, wenn oben begonnen wird.
  function kopfszene(ziel, baue) {
    if (!ziel || scrollY > 40) return;
    const s = neueSzene(true);
    szenen.set(ziel, s);
    baue(s, ziel);
  }

  function starte(s) {
    if (s.los) return;
    s.los = true;
    s.teile.forEach(a => a.play());
    s.danach.forEach(tun => tun());
  }

  // Der erste Bericht kennt die Lage beim Laden: Was schon zu sehen oder
  // vorbei ist, bleibt stehen. Alles darunter spielt beim Erreichen.
  const waechter = new IntersectionObserver(berichte => {
    berichte.forEach(({ target, isIntersecting, boundingClientRect, rootBounds }) => {
      const s = szenen.get(target);
      if (!s.gebaut) {
        const unten = rootBounds ? rootBounds.bottom : innerHeight * .78;
        if (isIntersecting || boundingClientRect.top < unten) { waechter.unobserve(target); return; }
        s.gebaut = true;
        s.baue();
      } else if (isIntersecting) {
        waechter.unobserve(target);
        starte(s);
      }
    });
  }, { rootMargin: '0px 0px -22% 0px' });

  addEventListener('beforeprint', () => szenen.forEach(s => {
    s.los = s.fertig = true;
    s.danach = [];
    s.teile.forEach(a => a.finish());
    s.enden.forEach(tun => tun());
  }));

  // Dreht jemand das Handy, stimmen die gemessenen Lagen nicht mehr.
  let breit = innerWidth;
  addEventListener('resize', () => {
    if (innerWidth === breit) return;
    breit = innerWidth;
    alle('.flow-licht, .flow-welle, .flow-strich-licht').forEach(e => e.remove());
  });

  /* ── Gesten ─────────────────────────────────────────────────── */

  const zahl = text => parseFloat(text.replace(/\./g, '').replace(',', '.'));
  const alsText = w => Math.round(w).toString().replace(/\B(?=(\d{3})+$)/g, '.');

  // Textstueck mit der sichtbaren Zahl; Zusaetze fuer Vorleser bleiben unberuehrt.
  function zahlText(el) {
    const lauf = document.createTreeWalker(el, NodeFilter.SHOW_TEXT);
    let text;
    while ((text = lauf.nextNode()) && (!/\d/.test(text.data) || text.parentElement.closest('.nur-vorlesen')));
    return text;
  }
  const wert = el => zahl(zahlText(el)?.data.match(/\d[\d.]*/)[0] || '');

  // Zaehlt die letzte Zahl im ersten Textstueck durch die Stufen [Zeit, Wert]
  // bis zum echten Wert, der danach unveraendert wieder dasteht.
  function zaehle(s, el, stufen) {
    if (!el) return;
    const text = zahlText(el);
    if (!text || stufen.some(([, w]) => Number.isNaN(w))) return;
    const echt = text.data;
    const teile = [...echt.matchAll(/\d[\d.]*/g)];
    const treffer = teile[teile.length - 1];
    const ziel = zahl(treffer[0]);
    s.beiStart(() => {
      const start = performance.now();
      const ende = stufen[stufen.length - 1][0];
      const vor = echt.slice(0, treffer.index);
      const nach = echt.slice(treffer.index + treffer[0].length);
      const steht = () => { text.data = echt; el.classList.remove('flow-zahl'); };
      // Aendert ein Zwischenstand den Umbruch, bleibt die Zahl stehen.
      const hoehe = () => Math.round(main.getBoundingClientRect().height);
      const ruhe = hoehe();
      el.classList.add('flow-zahl');
      const passt = stufen.every(([, w]) => { text.data = vor + alsText(w ?? ziel) + nach; return hoehe() === ruhe; });
      steht();
      if (!passt || s.fertig) return;
      el.classList.add('flow-zahl');
      s.enden.push(steht);
      const schritt = jetzt => {
        const zeit = Math.max(0, jetzt - start);
        if (zeit < ende && !s.fertig) {
          const n = Math.max(1, stufen.findIndex(([bis]) => zeit < bis));
          const [von, a] = stufen[n - 1];
          const [bis, b] = stufen[n];
          const t = Math.max(0, Math.min(1, (zeit - von) / (bis - von)));
          const weich = t < .5 ? 4 * t ** 3 : 1 - (2 - 2 * t) ** 3 / 2;
          text.data = vor + alsText(a + ((b ?? ziel) - a) * weich) + nach;
          requestAnimationFrame(schritt);
        } else steht();
      };
      requestAnimationFrame(schritt);
    });
  }

  const abWert = (von, ab, dauer) => [[0, von], [ab, von], [ab + dauer]];

  const wachse = (s, el, bis, ab, dauer, von = 0) =>
    s.bewege(el, [{ transform: 'scaleX(' + von + ')' }, { transform: 'scaleX(' + bis + ')' }], ab, dauer, WEICH);

  // Zwei Werte, ein Massstab: Erst steht der alte Wert, dann schrumpft er
  // vor den Augen auf den neuen.
  function vergleich(s, { alt, neu, altZahl, neuZahl, altAnteil = 1, neuAnteil, breite }) {
    if (!alt || !neu) return;
    const verhaeltnis = altAnteil / neuAnteil;
    s.bewege(alt, [{ transform: 'scaleX(0)' }, { transform: breite ? 'none' : 'scaleX(' + altAnteil + ')' }], 0, 700, WEICH);
    s.bewege(neu, [
      { transform: 'scaleX(0)', easing: WEICH },
      { transform: 'scaleX(' + (breite ? verhaeltnis : altAnteil) + ')', offset: .3, easing: 'linear' },
      { transform: 'scaleX(' + (breite ? verhaeltnis : altAnteil) + ')', offset: .42, easing: WEICH },
      { transform: breite ? 'none' : 'scaleX(' + neuAnteil + ')' },
    ], 450, 1900, 'linear');
    if (altZahl && neuZahl) {
      const vorher = wert(altZahl);
      zaehle(s, altZahl, [[0, 0], [700]]);
      zaehle(s, neuZahl, [[0, 0], [450, 0], [1020, vorher], [1250, vorher], [2350]]);
    }
  }

  // Manche Bloecke schweben beim Erreichen noch an ihren Platz. Gemessen
  // wird der Platz, an dem sie ankommen.
  function lage(el, kasten = el.getBoundingClientRect()) {
    let dx = 0;
    let dy = 0;
    for (let e = el; e && e !== main; e = e.parentElement) {
      const t = getComputedStyle(e).transform;
      if (t !== 'none') { const m = new DOMMatrix(t); dx += m.m41; dy += m.m42; }
    }
    return { left: kasten.left - dx, top: kasten.top - dy, bottom: kasten.bottom - dy, width: kasten.width, height: kasten.height };
  }

  const rund = stil => stil.content !== 'none' && stil.borderRadius === '50%' && parseFloat(stil.width) > 6;

  // Findet den Haltepunkt eines Schritts: eigenes Element oder Pseudoelement.
  function halt(li) {
    const kind = [...li.children].find(k => k.tagName !== 'IMG' && k.offsetWidth < 60 && getComputedStyle(k).borderRadius === '50%');
    if (kind) return { el: kind, mass: () => {
      // Der Punkt wartet verkleinert; gezeichnet wird um seine volle Groesse.
      const r = lage(kind);
      const [w, h] = [kind.offsetWidth, kind.offsetHeight];
      return { left: r.left + (r.width - w) / 2, top: r.top + (r.height - h) / 2, width: w, height: h };
    } };
    const pseudo = ['::before', '::after'].find(p => rund(getComputedStyle(li, p)));
    if (!pseudo) return null;
    return {
      el: li, pseudo, mass: () => {
        const stil = getComputedStyle(li, pseudo);
        const r = lage(li);
        const box = getComputedStyle(li);
        const links = parseFloat(stil.left) || 0;
        const oben = parseFloat(stil.top) || 0;
        const rand = stil.boxSizing === 'border-box' ? 0 : 2 * parseFloat(stil.borderLeftWidth);
        return {
          left: r.left + parseFloat(box.borderLeftWidth) + links, top: r.top + parseFloat(box.borderTopWidth) + oben,
          width: parseFloat(stil.width) + rand, height: parseFloat(stil.height) + rand,
        };
      },
    };
  }

  // Licht auf einer eigenen Lage ueber dem Inhalt, damit nichts verrutscht.
  function lichtBei(el) {
    const licht = document.createElement('span');
    licht.className = 'flow-licht' + (el.closest('.tafel, .agentur-dunkel') ? ' ist-dunkel' : '');
    licht.setAttribute('aria-hidden', 'true');
    main.append(licht);
    return licht;
  }

  function welle(punkt, ab, dunkel) {
    const m = main.getBoundingClientRect();
    const ring = document.createElement('span');
    ring.className = 'flow-welle' + (dunkel ? ' ist-dunkel' : '');
    ring.setAttribute('aria-hidden', 'true');
    ring.style.cssText = 'left:' + (punkt.left - m.left) + 'px;top:' + (punkt.top - m.top) + 'px;width:' + punkt.width + 'px;height:' + punkt.height + 'px';
    main.append(ring);
    ring.animate([{ transform: 'none', opacity: .9 }, { transform: 'scale(2.3)', opacity: 0 }], { delay: ab, duration: 620, easing: AUS, fill: 'forwards' })
      .finished.then(() => ring.remove(), () => ring.remove());
  }

  // Das Licht faehrt von Punkt zu Punkt. Ein null dazwischen ist ein Sprung.
  function fahre(punkte, ab, takt, el) {
    const m = main.getBoundingClientRect();
    const mitte = p => [p.left - m.left + p.width / 2, p.top - m.top + p.height / 2];
    const licht = lichtBei(el);
    const letzter = punkte.length - 1;
    const bilder = punkte.map((p, i) => {
      const [x, y] = mitte(p);
      const [nx, ny] = mitte(punkte[Math.min(letzter, i + 1)]);
      const winkel = i < letzter ? Math.atan2(ny - y, nx - x) : null;
      return { x, y, winkel };
    });
    bilder.forEach((b, i) => { if (b.winkel === null) b.winkel = i ? bilder[i - 1].winkel : 0; });
    licht.animate(bilder.map(b => ({ transform: 'translate(' + b.x + 'px,' + b.y + 'px) rotate(' + b.winkel + 'rad)', easing: WEICH })),
      { delay: ab, duration: Math.max(1, takt * letzter), fill: 'both' });
    licht.animate([{ opacity: 0 }, { opacity: 1, offset: .12 }, { opacity: 1, offset: .86 }, { opacity: 0 }],
      { delay: ab, duration: takt * letzter + 260, fill: 'both' })
      .finished.then(() => licht.remove(), () => licht.remove());
  }

  // Schritte an einer Linie: Licht laeuft durch, jeder Halt springt an.
  function strecke(s, liste, { takt = 420, ab = 0 } = {}) {
    const schritte = [...liste.children].map(li => ({ li, h: halt(li) })).filter(x => x.h);
    if (schritte.length < 2) return;
    const lagen = schritte.map(x => x.h.mass());
    // Bricht die Strecke in eine zweite Zeile um, setzt das Licht neu an.
    const gruppen = [[0]];
    lagen.slice(1).forEach((p, i) => {
      const vor = lagen[i];
      if (Math.abs(p.left - vor.left) > 24 && Math.abs(p.top - vor.top) > 24) gruppen.push([]);
      gruppen[gruppen.length - 1].push(i + 1);
    });
    const zeiten = [];
    let uhr = ab;
    gruppen.forEach((g, n) => {
      if (n) uhr += 420;
      g.forEach((i, k) => { if (k) uhr += takt; zeiten[i] = uhr; });
    });
    schritte.forEach(({ li, h }, i) => {
      s.bewege(h.el, [{ scale: .4 }, { scale: 1 }], zeiten[i], 420, AUS, h.pseudo ? { pseudoElement: h.pseudo } : {});
      const linie = ['::before', '::after'].find(p => p !== h.pseudo && getComputedStyle(li, p).content !== 'none');
      const naechste = zeiten[i + 1];
      if (!linie || naechste === undefined) return;
      const quer = Math.abs(lagen[i + 1].left - lagen[i].left) > 24;
      s.bewege(li, [{ clipPath: quer ? 'inset(-6px 100% -6px 0)' : 'inset(0 -6px 100% -6px)' }, { clipPath: 'inset(0 -6px 0 -6px)' }],
        zeiten[i], naechste - zeiten[i] || takt, WEICH, { pseudoElement: linie });
    });
    s.beiStart(() => {
      const jetzt = schritte.map(x => x.h.mass());
      const dunkel = !!liste.closest('.tafel, .agentur-dunkel');
      gruppen.forEach(g => { if (g.length > 1) fahre(g.map(i => jetzt[i]), zeiten[g[0]], takt, liste); });
      jetzt.forEach((p, i) => welle(p, zeiten[i], dunkel));
    });
  }

  // Ein Lichtstrich laeuft einmal quer, oben oder auf halber Hoehe.
  function strich(el, ab, dauer, hoehe = 0) {
    const m = main.getBoundingClientRect();
    const r = lage(el);
    const strich = document.createElement('span');
    strich.className = 'flow-strich-licht' + (el.closest('.tafel') ? ' ist-dunkel' : '');
    strich.setAttribute('aria-hidden', 'true');
    strich.style.cssText = 'left:' + (r.left - m.left) + 'px;top:' + (r.top - m.top + r.height * hoehe) + 'px;width:' + r.width + 'px';
    main.append(strich);
    strich.animate([
      { clipPath: 'inset(-2px 100% -2px 0)' },
      { clipPath: 'inset(-2px 0 -2px 0)', offset: .5 },
      { clipPath: 'inset(-2px 0 -2px 100%)' },
    ], { delay: ab, duration: dauer, easing: WEICH, fill: 'both' })
      .finished.then(() => strich.remove(), () => strich.remove());
  }

  // Zeile fuer Zeile geprueft: Licht laeuft ueber die Trennlinie jeder Zeile.
  function zeilen(s, liste, versatz = 170) {
    const reihen = [...liste.children].filter(z => z.offsetHeight);
    s.beiStart(() => reihen.forEach((z, i) => strich(z, versatz * i, 1100)));
  }

  // Der Textmarker streicht einmal von links nach rechts.
  function marker(s, el, ab = 0) {
    if (!el) return;
    s.bewege(el, [{ backgroundSize: '0% 100%' }, { backgroundSize: '100% 100%' }], ab, 900, WEICH);
    el.classList.add('flow-marker');
  }

  /* ── Szenen ─────────────────────────────────────────────────── */

  // Startseite und White-Label: Messtafel im gemeinsamen Massstab.
  szene(eins('.st-messtafel'), (s, tafel) => {
    const [alt, neu] = alle('.st-balken i', tafel);
    const [altZahl, neuZahl] = alle('.st-vergleich__kopf strong', tafel);
    const anteil = el => parseFloat(el.style.getPropertyValue('--st-anteil'));
    if (!neu) return;
    vergleich(s, { alt, neu, altZahl, neuZahl, altAnteil: anteil(alt), neuAnteil: anteil(neu) });
  });

  // Startseite: Beim Oeffnen faehrt das Licht von der alten zur neuen Station.
  const stationen = eins('[data-st-home] .st-stationen');
  if (stationen) {
    const reihen = [...stationen.children];
    let offen = Math.max(0, reihen.findIndex(li => li.querySelector('[open]')));
    stationen.addEventListener('toggle', e => {
      const ziel = reihen.findIndex(li => li.contains(e.target));
      if (!e.target.open || ziel === offen) return;
      const lagen = reihen.map(li => halt(li)?.mass());
      const [von, nach] = [lagen[offen], lagen[ziel]];
      offen = ziel;
      if (!von || !nach) return;
      const r = nach.top < 0 || nach.top > innerHeight;
      if (r) return;
      fahre([von, nach], 0, 460, stationen);
      welle(nach, 400, false);
    }, true);
  }
  alle('.st-saeulen').forEach(l => szene(l, s => zeilen(s, l, 220)));
  alle('.st-werdegang, .st-liste').forEach(l => szene(l, s => zeilen(s, l)));

  // Vorher und nachher im Shop: Der neue Wert zaehlt vom alten los.
  szene(eins('.st-shopbeleg__werte dl'), (s, dl) => alle('dd', dl).forEach((dd, i) => {
    zaehle(s, eins('strong', dd), abWert(wert(eins('.st-shopbeleg__vorher', dd)), 200 * i, 1100));
  }));
  alle('.wd dl').forEach(dl => szene(dl, s => {
    zeilen(s, dl);
    alle('dd', dl).forEach((dd, i) => {
      const werte = dd.textContent.match(/\d[\d.]*/g);
      if (werte?.length === 2) zaehle(s, dd, abWert(zahl(werte[0]), 200 * i, 1100));
    });
  }));

  // Alles, was Schritt fuer Schritt laeuft.
  alle('.perf-order-list, .stationen, .ablauf, .seo-angebot-schritte, .sst-process-strip ol, .wl-ablauf, .mas-strang, .mas-schritte, .wd-split > ol')
    .forEach(l => szene(l, s => strecke(s, l)));

  // Performance: Im Kopf faehrt die Reihenfolge schon beim Laden einmal durch.
  kopfszene(eins('.perf-hero-steps'), (s, l) => strecke(s, l, { ab: 700, takt: 620 }));

  // White-Label: Der Weg einer Aenderung bis zum Livegang.
  szene(eins('.st-livegang__stationen'), (s, l) => {
    strecke(s, l);
    s.bewege(l, [{ clipPath: 'inset(-4px 100% -4px 0)' }, { clipPath: 'inset(-4px 0 -4px 0)' }], 0, 420 * (l.children.length - 1), 'linear', { pseudoElement: '::before' });
  });

  // Tracking: Erst die echten Anfragen, dann zaehlt Google ueber die Linie hinaus.
  szene(eins('.ga4-bars'), (s, bild) => {
    const fuell = el => parseFloat(el.style.getPropertyValue('--fill'));
    const [ref, ads, blind] = alle('.ga4-bar-fill', bild);
    if (!blind) return;
    wachse(s, ref, fuell(ref), 0, 800);
    s.bewege(ads, [
      { transform: 'scaleX(0)', easing: WEICH },
      { transform: 'scaleX(' + fuell(ref) + ')', offset: .5, easing: 'linear' },
      { transform: 'scaleX(' + fuell(ref) + ')', offset: .66, easing: AUS },
      { transform: 'scaleX(' + fuell(ads) + ')' },
    ], 300, 1700, 'linear');
    wachse(s, blind, fuell(blind), 1500, 700);
  });
  szene(eins('.ga4-qa-rows'), (s, l) => {
    zeilen(s, l);
    alle('.ga4-qa-badge', l).forEach((b, i) => s.bewege(b, [{ scale: .8 }, { scale: 1.08, offset: .5 }, { scale: 1 }], 420 + 170 * i, 420, WEICH));
  });
  szene(eins('.ga4-case-kpis'), (s, k) => alle('.ga4-kpi-bar i', k).forEach((b, i) =>
    wachse(s, b, parseFloat(b.style.getPropertyValue('--fill')), 180 * i, 1000)));

  // Server-Side: Der Browserbalken bricht ein, der eigene Server haelt.
  alle('[data-sst-chart]').concat(alle('.sst-beleg__graph')).forEach(bild => szene(bild, (s, b) => {
    const anteil = el => parseFloat(el.style.getPropertyValue('--bar-scale')) || 1;
    const balken = alle('.sst-bar__fill', b);
    if (balken.length === 2) {
      vergleich(s, { alt: balken[0], neu: balken[1], altAnteil: anteil(balken[0]), neuAnteil: anteil(balken[1]) });
      return;
    }
    balken.forEach((el, i) => {
      if (el.classList.contains('is-browser')) {
        s.bewege(el, [{ transform: 'scaleX(0)' }, { transform: 'scaleX(1)', offset: .5 }, { transform: 'scaleX(1)', offset: .6 }, { transform: 'scaleX(' + anteil(el) + ')' }], 250 * i, 1700, WEICH);
      } else wachse(s, el, anteil(el), 250 * i, 900);
    });
  }));

  // Landingpage: Viele Wege zur Startseite, ein Weg zur Landingpage.
  szene(eins('.lp-bahnen'), (s, bild) => {
    const [viele, einer] = alle('svg', bild);
    if (!einer) return;
    const auf = [{ clipPath: 'inset(0 -4px 100% -4px)' }, { clipPath: 'inset(0 -4px 0 -4px)' }];
    s.bewege(viele, auf, 0, 900, WEICH);
    alle('.lp-ziele span', bild).forEach((z, i) => s.bewege(z, [{ translate: '0 0' }, { translate: '0 5px', offset: .3 }, { translate: '0 0' }], 780 + 70 * i, 420, WEICH));
    s.bewege(einer, auf, 1150, 420, WEICH);
    s.bewege(eins('.lp-ziel', bild), [{ scale: 1 }, { scale: 1.025, offset: .35 }, { scale: 1 }], 1520, 480, WEICH);
  });
  szene(eins('.lp-protokoll ul'), (s, l) => alle('.lp-ok', l).forEach((h, i) => {
    s.bewege(h, [{ scale: 0 }, { scale: 1.18, offset: .6 }, { scale: 1 }], 190 * i, 380, WEICH);
    s.bewege(h, [{ clipPath: 'inset(-2px 100% -2px -2px)' }, { clipPath: 'inset(-2px)' }], 190 * i + 200, 260, WEICH, { pseudoElement: '::after' });
  }));
  szene(eins('.lp-balken'), (s, bild) => {
    const [alt, neu] = alle('i', bild);
    const [altZahl, neuZahl] = alle('b', bild);
    if (!neu) return;
    neu.style.transformOrigin = alt.style.transformOrigin = '0 50%';
    vergleich(s, { alt, neu, altZahl, neuZahl, neuAnteil: parseFloat(neu.style.getPropertyValue('--anteil')) / 100, breite: true });
  });
  szene(eins('.lp-bogen'), (s, l) => { marker(s, eins('mark', l), 250); });

  // Meta Ads: Die Leitfrage wird im Bericht angestrichen.
  szene(eins('.mas-befund__massstab'), (s, z) => { marker(s, eins('mark', z), 150); });

  // Conversion: Im Kopf wird der alte Preis gestrichen und der neue springt
  // an, im Beispiel unten zaehlt er herunter.
  kopfszene(eins('.cro-hero-proof-cpl'), (s, p) => {
    s.bewege(eins('.von', p), [{ textDecorationColor: 'transparent' }, { textDecorationColor: 'transparent', offset: .7 }, {}], 0, 1300, 'linear');
    strich(eins('.von', p), 700, 800, .49);
    s.bewege(eins('.bis', p), [{ scale: 1 }, { scale: 1.14, offset: .35 }, { scale: 1 }], 1250, 620, WEICH);
  });
  szene(eins('.cro-offer-page .fall-zahl'), (s, p) => zaehle(s, eins('.bis', p), abWert(wert(eins('.von', p)), 250, 1300)));

  // Listen, die eine Pruefung beschreiben.
  alle('.uebernahme-liste, .seo-angebot-liste').forEach(l => szene(l, s => zeilen(s, l, 220)));

  // Website: Die Schichten setzen sich im Kopf aufeinander, unten zuerst.
  kopfszene(eins('.aw-modell--hero .aw-stapel'), (s, stapel) => alle('.aw-schicht', stapel).reverse().forEach((schicht, i) => {
    const ziel = getComputedStyle(schicht).transform;
    s.bewege(schicht, [
      { transform: 'translateZ(' + (30 + 5 * i) + 'px) ' + ziel, opacity: 0 },
      { opacity: 1, offset: .35 },
      { transform: ziel, opacity: 1 },
    ], 250 + 170 * i, 850);
  }));
  szene(eins('.aw-bahn-kompakt'), (s, bahn) => {
    alle('.aw-zb-seg', bahn.parentElement).forEach((seg, i) => {
      s.bewege(seg, [{ clipPath: 'inset(0 100% 0 0)' }, { clipPath: 'inset(0)' }], 350 * i, 900, WEICH);
    });
    zeilen(s, bahn, 380);
  });
})();
