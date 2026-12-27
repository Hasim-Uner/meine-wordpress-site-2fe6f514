/**
 * Sichtprüfung für gerenderte Seiten: findet Text unter dem AA-Kontrast,
 * Eingabefelder, deren Rand und Fläche unter 3:1 bleiben, und
 * Elemente, die aus ihrer Karte ragen oder ungleich hoch nebeneinander stehen,
 * dazu Fragenlisten, in denen mehrere Antworten offen bleiben, und Nummern,
 * die im Text und noch einmal aus dem Design erscheinen („02“ neben „2. Kontakt“).
 *
 * Läuft als Ganzes im Browser: `await page.evaluate(sichtpruefung)`.
 * Klappt alle <details> auf. Text auf Bildern und absolut Positioniertes
 * bewertet sie nicht, das bleibt Sache des Auges.
 */
module.exports = function sichtpruefung() {
  const befunde = new Set();

  /* ── Aufklapplisten: benachbarte <details> teilen sich einen name ── */
  const listen = new Map();
  document.querySelectorAll('details').forEach(d => {
    if (d.closest('nav, footer, form, [data-faq-multi]')) return;
    const liste = d.parentElement.matches('li') ? d.parentElement.parentElement : d.parentElement;
    listen.set(liste, [...(listen.get(liste) || []), d]);
  });
  listen.forEach(liste => {
    const ohne = liste.filter(d => !d.getAttribute('name'));
    if (liste.length > 1 && ohne.length) befunde.add(`Mehrere Antworten bleiben offen: „${ohne[0].querySelector('summary').textContent.trim().slice(0, 40)}“`);
  });
  document.querySelectorAll('details').forEach(d => { d.removeAttribute('name'); d.open = true; });

  const stile = new Map();
  const stil = el => stile.get(el) || stile.set(el, getComputedStyle(el)).get(el);
  const name = el => el.tagName.toLowerCase() + (el.id ? `#${el.id}` : '')
    + [...el.classList].slice(0, 2).map(c => `.${c}`).join('');
  const zitat = el => `„${(el.textContent || '').trim().replace(/\s+/g, ' ').slice(0, 30)}“`;
  const sichtbar = el => el.checkVisibility({ opacityProperty: true, visibilityProperty: true });

  /* ── Farbe ── */
  const ctx = document.createElement('canvas').getContext('2d', { willReadFrequently: true });
  const farben = {};
  const rgba = wert => {
    if (!farben[wert]) {
      ctx.clearRect(0, 0, 1, 1);
      ctx.fillStyle = wert;
      ctx.fillRect(0, 0, 1, 1);
      const [r, g, b, a] = ctx.getImageData(0, 0, 1, 1).data;
      farben[wert] = [r, g, b, a / 255];
    }
    return farben[wert];
  };
  const ueber = (oben, unten) => [0, 1, 2].map(i => oben[i] * oben[3] + unten[i] * (1 - oben[3])).concat(1);
  const helligkeit = farbe => {
    const [r, g, b] = farbe.slice(0, 3).map(v => v / 255).map(v => (v <= 0.04045 ? v / 12.92 : ((v + 0.055) / 1.055) ** 2.4));
    return 0.2126 * r + 0.7152 * g + 0.0722 * b;
  };

  const verhaeltnis = (a, b) => {
    const [hell, dunkel] = [helligkeit(a), helligkeit(b)].sort((x, y) => y - x);
    return (hell + 0.05) / (dunkel + 0.05);
  };

  // Ein Feld muss sich über Rand oder Fläche vom Grund abheben (WCAG 1.4.11).
  function pruefeFeld(el) {
    const flaechen = [];
    for (let x = el.parentElement; x; x = x.parentElement) {
      if (stil(x).backgroundImage !== 'none') return;
      const f = rgba(stil(x).backgroundColor);
      if (f[3] > 0) flaechen.push(f);
      if (f[3] > 0.99) break;
    }
    const grund = flaechen.reverse().reduce((unten, oben) => ueber(oben, unten), [255, 255, 255, 1]);
    const s = stil(el);
    const raender = ['Top', 'Right', 'Bottom', 'Left']
      .filter(k => parseFloat(s[`border${k}Width`]) > 0 && s[`border${k}Style`] !== 'none')
      .map(k => rgba(s[`border${k}Color`]));
    const wert = Math.max(...[...raender, rgba(s.backgroundColor)].map(f => verhaeltnis(ueber(f, grund), grund)));
    if (wert < 2.99) befunde.add(`Feldrand ${wert.toFixed(2)}: ${name(el)}`);
  }

  function pruefeKontrast(el) {
    const s = stil(el);
    const flaechen = [];
    let deckkraft = 1;
    for (let x = el; x; x = x.parentElement) {
      const t = stil(x);
      deckkraft *= Number(t.opacity);
      // Verlauf, Bild oder daneben liegendes <img>: Hintergrund nicht berechenbar.
      if (t.backgroundImage !== 'none' || (t.position === 'absolute' && x.parentElement?.querySelector(':scope > :is(img, picture, video)'))) return;
      const f = rgba(t.backgroundColor);
      if (f[3] > 0) flaechen.push(f);
      if (f[3] > 0.99) break;
    }
    const grund = flaechen.reverse().reduce((unten, oben) => ueber(oben, unten), [255, 255, 255, 1]);
    const schrift = rgba(el instanceof SVGElement ? s.fill : s.color).slice();
    schrift[3] *= deckkraft;
    const wert = verhaeltnis(ueber(schrift, grund), grund);
    const px = parseFloat(s.fontSize);
    const gross = px >= 24 || (px >= 18.66 && Number(s.fontWeight) >= 700);
    if (wert < (gross ? 3 : 4.5) - 0.01) befunde.add(`Kontrast ${wert.toFixed(2)}: ${name(el)} ${zitat(el)}`);
  }

  /* ── Karten ── */
  const deckend = farbe => rgba(farbe)[3] > 0;
  const istKarte = el => {
    const s = stil(el);
    const kanten = ['Top', 'Right', 'Bottom', 'Left']
      .filter(k => parseFloat(s[`border${k}Width`]) > 0 && s[`border${k}Style`] !== 'none' && deckend(s[`border${k}Color`])).length;
    return kanten >= 3 || (deckend(s.backgroundColor) && el.parentElement && s.backgroundColor !== stil(el.parentElement).backgroundColor);
  };
  const losgeloest = s => s.position === 'absolute' || s.position === 'fixed' || s.position === 'sticky';

  function pruefeUeberstand(el, box) {
    for (let x = el.parentElement; x && x !== document.body; x = x.parentElement) {
      const t = stil(x);
      if (t.overflowX !== 'visible' || losgeloest(t)) return;
      if (t.display === 'inline' || !istKarte(x)) continue;
      const k = x.getBoundingClientRect();
      // Felder und Karten halten auch den seitlichen Innenabstand ein, Text nur den Rand.
      const innen = istKarte(el) && !el.matches('img, picture') ? 1 : 0;
      const px = Math.max(
        box.right - k.right + innen * parseFloat(t.paddingRight),
        k.left - box.left + innen * parseFloat(t.paddingLeft),
        box.bottom - k.bottom, k.top - box.top);
      if (px > 4) befunde.add(`Ragt ${Math.round(px)} px über den Innenraum der Karte: ${name(el)} aus ${name(x)} ${zitat(el)}`);
      return;
    }
  }

  function pruefeReihe(el) {
    const reihen = {};
    for (const kind of el.children) {
      if (!sichtbar(kind) || losgeloest(stil(kind)) || !istKarte(kind)) continue;
      const k = kind.getBoundingClientRect();
      (reihen[`${kind.tagName} ${Math.round(k.top)}`] ??= []).push(k.height);
    }
    for (const hoehen of Object.values(reihen)) {
      const px = Math.max(...hoehen) - Math.min(...hoehen);
      if (px > 2) befunde.add(`Karten nebeneinander ${Math.round(px)} px ungleich hoch: ${name(el)}`);
    }
  }

  /* ── Doppelte Nummern ── */
  function pruefeNummer(el) {
    const nr = el.textContent.trim().match(/^0?(\d{1,2})[.)]\s/)?.[1];
    if (!nr) return;
    const gleich = text => new RegExp(`^"?0?${nr}\\W*$`).test(text.trim());
    for (let x = el, i = 0; x && i < 3 && !x.matches('body, main, article'); x = x.parentElement, i++) {
      const design = ['::before', '::after'].map(p => getComputedStyle(x, p).content);
      if (design.some(c => c.includes('counter(') || gleich(c)) || gleich(x.previousElementSibling?.textContent || '')
        || (x.matches('li') && stil(x).listStyleType.startsWith('decimal'))) {
        befunde.add(`Nummer doppelt: ${name(el)} ${zitat(el)}`);
        return;
      }
    }
  }

  for (const el of document.body.querySelectorAll('*')) {
    if (el.closest('script, style, noscript, [aria-hidden="true"]') || !sichtbar(el)) continue;
    const s = stil(el);
    const box = el.getBoundingClientRect();
    if (box.width < 4 || box.height < 4 || s.clipPath !== 'none') continue;
    const hatText = [...el.childNodes].some(n => n.nodeType === Node.TEXT_NODE && n.data.trim());
    if (hatText) { pruefeKontrast(el); pruefeNummer(el); }
    if (el.matches('input:is([type="text"], [type="email"], [type="url"], [type="tel"], [type="number"], [type="search"], [type="password"], [type="date"], :not([type])), select, textarea') && !el.matches(':disabled') && !losgeloest(s)) pruefeFeld(el);
    if (el instanceof SVGElement) continue;
    if (s.display !== 'inline' && !losgeloest(s) && (hatText || el.matches('img, input, select, textarea, button') || istKarte(el))) pruefeUeberstand(el, box);
    if (/flex|grid/.test(s.display)) pruefeReihe(el);
  }
  return [...befunde];
};
