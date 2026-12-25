#!/usr/bin/env node
/**
 * Klickprüfung: bedient Seiten von hasimuener.de am Handy und am Computer und
 * versucht, sie kaputt zu machen. Ablauf und Grenzen: ../SKILL.md.
 *
 * Aufruf: node klickpruefung.cjs [--entwurf] [--bilder=<Ordner>] /pfad/ [/pfad/ …]
 *   --entwurf  CSS, JS, Bilder und Schriften aus diesem Arbeitsbaum statt vom
 *              Server, also vor dem Merge. Geändertes PHP ist erst nach dem
 *              Livegang sichtbar, dafür gibt es die Browsertests in scripts/tests/.
 *   --selbsttest  Prüft an einer absichtlich kaputten Seite, ob jeder Fehler auffällt.
 * Exit 0 = kein Befund, 1 = Befunde, 2 = eine Seite war nicht prüfbar.
 *
 * Es geht nichts raus: Alles außer GET und HEAD sowie die Besucherzählung wird im
 * Browser abgefangen. Seiten laufen nacheinander und mit der Headless-Kennung, weil der
 * Server schnelle Abrufe mit 429 sperrt.
 */
const fs = require('node:fs');
const path = require('node:path');
const { chromium } = (() => {
  try { return require('@playwright/test'); } catch { return require('playwright'); }
})();
const wurzel = path.resolve(__dirname, '../../../..');
const sichtpruefung = require(path.join(wurzel, 'scripts/tests/sichtpruefung.cjs'));

const args = process.argv.slice(2);
const selbsttest = args.includes('--selbsttest');
const pfade = selbsttest ? ['/selbsttest/'] : args.filter(a => a.startsWith('/'));
const entwurf = args.includes('--entwurf');
const bilder = (args.find(a => a.startsWith('--bilder=')) || '').slice(9);
if (!pfade.length) { console.error('Aufruf: node klickpruefung.cjs [--entwurf] [--bilder=<Ordner>] /pfad/ …'); process.exit(2); }
if (bilder) fs.mkdirSync(bilder, { recursive: true });

const HOST = 'https://hasimuener.de';
const THEME = '/wp-content/themes/blocksy-child/';
const TYPEN = { '.css': 'text/css', '.js': 'text/javascript', '.svg': 'image/svg+xml', '.woff2': 'font/woff2', '.webp': 'image/webp', '.png': 'image/png', '.jpg': 'image/jpeg' };
const GERAETE = { Handy: { viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true }, Computer: { viewport: { width: 1440, height: 900 } } };
// Bekannt und harmlos: Browser bricht den animierten Seitenwechsel ab, die Seite lädt normal.
const HARMLOS = /ViewTransition|Transition was (aborted|skipped)|ERR_FAILED|ERR_BLOCKED/;
const linkStatus = new Map();

const KAPUTT = `<!doctype html><title>Kaputt</title><body style="margin:0"><main>
  <div style="width:1600px;height:9px">.</div><a href="#fehlt">Marke</a>
  <button aria-expanded="false">Tut nichts</button>
  <button aria-expanded="false" onclick="this.setAttribute('aria-expanded','true')">Bleibt offen</button>
  <details name="a"><summary onclick="event.preventDefault()">Tote Frage</summary>Text</details>
  <p style="color:#ddd">Kaum lesbar</p><a href="#" style="opacity:0">Unsichtbar</a>
  <form onsubmit="event.preventDefault();fetch('/senden/',{method:'POST'}).catch(()=>{})"><button type="submit">Absenden</button></form>
  <input aria-label="Falle" onkeydown="if(event.key==='Tab')event.preventDefault()">
  </main><script>throw new Error('Absicht')</script>`;
const ERWARTET = ['px zu breit', 'Sprungmarke ohne Ziel', 'Knopf öffnet nichts', 'nicht wieder schließen', 'Frage reagiert nicht',
  'Kontrast', 'unsichtbarem Element', 'Leeres Formular wird abgeschickt', 'Tastatur hängt fest', 'Skriptfehler: Absicht'];

const quer = seite => seite.evaluate(() => {
  const mehr = document.documentElement.scrollWidth - innerWidth;
  return mehr > 1 ? mehr : 0;
});

async function pruefe(browser, pfad, geraet) {
  const befunde = new Set();
  const kontext = await browser.newContext({ ...GERAETE[geraet], reducedMotion: 'reduce', serviceWorkers: 'block' });
  try {
    const seite = await kontext.newPage();
    const gesendet = [];
    await kontext.route('**/*', route => {
      const r = route.request(), url = new URL(r.url());
      if (url.pathname.includes('koko-analytics')) return route.abort();
      if (selbsttest && r.isNavigationRequest()) return route.fulfill({ contentType: 'text/html; charset=utf-8', body: KAPUTT });
      if (!['GET', 'HEAD'].includes(r.method())) { gesendet.push(url.pathname); return route.abort(); }
      if (entwurf && url.origin === HOST && url.pathname.startsWith(THEME)) {
        const datei = path.join(wurzel, 'blocksy-child', decodeURIComponent(url.pathname.slice(THEME.length)));
        if (TYPEN[path.extname(datei)] && fs.existsSync(datei)) return route.fulfill({ path: datei, contentType: TYPEN[path.extname(datei)] });
      }
      return route.continue();
    });
    seite.on('pageerror', e => { if (!HARMLOS.test(e.message)) befunde.add(`Skriptfehler: ${e.message.split('\n')[0]}`); });
    seite.on('response', r => { if (r.status() >= 400 && r.url().startsWith(HOST)) befunde.add(`Datei fehlt (${r.status()}): ${new URL(r.url()).pathname}`); });
    seite.on('dialog', d => { befunde.add(`Browserfenster geht auf: ${d.message().slice(0, 60)}`); d.dismiss(); });

    const antwort = await seite.goto(HOST + pfad, { waitUntil: 'load', timeout: 30000 });
    if (antwort.status() !== 200) throw new Error(`HTTP ${antwort.status()}`);
    await seite.waitForTimeout(600);
    if (bilder) await seite.screenshot({ path: path.join(bilder, `${pfad.replace(/\W+/g, '-').replace(/^-|-$/g, '') || 'start'}-${geraet.toLowerCase()}.jpg`), type: 'jpeg', quality: 80, fullPage: true });
    const start = seite.url();

    // 1. Sprungmarken und interne Links im Inhalt.
    const { marken, links } = await seite.evaluate(() => {
      const hier = [...document.querySelectorAll('a[href]')].filter(a => a.origin === location.origin);
      return {
        marken: [...new Set(hier.filter(a => a.pathname === location.pathname && a.hash.length > 1 && !document.getElementById(decodeURIComponent(a.hash.slice(1)))).map(a => a.hash))],
        links: [...new Set(hier.filter(a => a.closest('main, article') && a.pathname !== location.pathname && !/^\/wp-(admin|login)/.test(a.pathname)).map(a => a.origin + a.pathname))],
      };
    });
    marken.forEach(m => befunde.add(`Sprungmarke ohne Ziel: ${m}`));
    for (const link of links) {
      if (!linkStatus.has(link)) {
        linkStatus.set(link, await kontext.request.head(link, { timeout: 15000 }).then(r => r.status(), () => 0));
        await seite.waitForTimeout(250);
      }
      const status = linkStatus.get(link);
      if (status !== 200 && status !== 429) befunde.add(`Link führt ins Leere (${status || 'keine Antwort'}): ${link.slice(HOST.length)}`);
    }

    // 2. Knöpfe, die etwas aufklappen: auf, Escape oder zu, danach dreimal schnell.
    const klappen = seite.locator('button[aria-expanded="false"]:visible');
    for (let i = 0, n = Math.min(await klappen.count(), 12); i < n; i++) {
      const knopf = await klappen.nth(i).elementHandle({ timeout: 1000 }).catch(() => null);
      if (!knopf) break;
      // Der Chat-Knopf weicht Formularen aus und ist dann absichtlich unbedienbar.
      if (await knopf.evaluate(b => getComputedStyle(b).pointerEvents === 'none' || !b.checkVisibility({ opacityProperty: true, visibilityProperty: true }))) continue;
      const text = await knopf.evaluate(b => (b.getAttribute('aria-label') || b.textContent).trim().replace(/\s+/g, ' ').slice(0, 40));
      const offen = () => knopf.getAttribute('aria-expanded').then(w => w === 'true', () => null);
      const klick = () => knopf.click({ timeout: 2500 }).then(() => true, () => false);
      if (!await klick()) { befunde.add(`Knopf nicht klickbar: „${text}“`); continue; }
      // Der Chat lädt seine Dateien erst beim Klick, deshalb warten statt raten.
      const bis = async soll => {
        for (let t = 0; t < 30; t++) {
          if (await offen() !== !soll) return true;
          await seite.waitForTimeout(100);
        }
        return false;
      };
      if (!await bis(true)) { befunde.add(`Knopf öffnet nichts: „${text}“`); continue; }
      if (await quer(seite)) befunde.add(`Seite wird zu breit nach Klick auf „${text}“`);
      await seite.waitForTimeout(300);
      await seite.keyboard.press('Escape');
      await seite.waitForTimeout(300);
      if (await offen()) await klick();
      if (!await bis(false)) {
        befunde.add(`Lässt sich nicht wieder schließen: „${text}“`);
        if (!selbsttest) { await seite.goto(start); continue; }
      } else {
        await knopf.evaluate(b => { b.click(); b.click(); b.click(); }).catch(() => {});
        await seite.waitForTimeout(400);
        await seite.keyboard.press('Escape');
        await seite.waitForTimeout(300);
        if (await offen()) { await klick(); await bis(false); }
      }
      if (seite.url().split('#')[0] !== start) { befunde.add(`Knopf wechselt die Seite: „${text}“`); await seite.goto(start); }
    }

    // 3. Fragenlisten: jede Frage öffnen, danach zweimal schnell.
    for (const frage of (await seite.locator('main details > summary:visible, article details > summary:visible').elementHandles()).slice(0, 40)) {
      const text = await frage.evaluate(s => s.textContent.trim().replace(/\s+/g, ' ').slice(0, 40));
      const offen = () => frage.evaluate(s => s.parentElement.open);
      const vorher = await offen();
      if (!await frage.click({ timeout: 2500 }).then(() => true, () => false)) { befunde.add(`Frage nicht klickbar: „${text}“`); continue; }
      await seite.waitForTimeout(60);
      if (await offen() === vorher) befunde.add(`Frage reagiert nicht: „${text}“`);
      await frage.evaluate(s => { s.click(); s.click(); });
      await seite.waitForTimeout(60);
      if (await offen() === vorher) befunde.add(`Frage hängt nach Doppelklick: „${text}“`);
    }

    // 4. Leere Formulare absenden: Es darf nichts rausgehen.
    for (const form of await seite.locator('main form:visible').elementHandles()) {
      const vorher = gesendet.length;
      const pflicht = await form.evaluate(f => Boolean(f.querySelector('[required], [aria-required="true"]')));
      const senden = await form.$('button[type="submit"]:visible, input[type="submit"]:visible');
      if (!senden) continue;
      await senden.click({ timeout: 2500 }).catch(() => befunde.add('Absenden-Knopf nicht klickbar'));
      await seite.waitForTimeout(400);
      if (gesendet.length > vorher) befunde.add(`Leeres Formular wird abgeschickt an ${gesendet.at(-1)}`);
      if (seite.url().split('#')[0].split('?')[0] !== start) {
        if (pflicht) befunde.add('Leeres Formular mit Pflichtfeld wechselt die Seite');
        await seite.goto(start);
        break;
      }
    }

    // 5. Nur Tastatur: Fokus bleibt sichtbar und hängt nicht fest.
    await seite.evaluate(() => { document.body.tabIndex = -1; document.body.focus(); document.body.removeAttribute('tabindex'); scrollTo(0, 0); });
    let davor = null, gleich = 0;
    for (let i = 0; i < 40; i++) {
      await seite.keyboard.press('Tab');
      const lies = () => seite.evaluate(() => {
        const el = document.activeElement;
        if (!el || el === document.body || el.tagName === 'IFRAME') return null;
        window.__nr ??= new WeakMap(); window.__zahl ??= 0;
        if (!window.__nr.has(el)) window.__nr.set(el, ++window.__zahl);
        const b = el.getBoundingClientRect();
        return { nr: window.__nr.get(el), leer: !el.matches('input[type=radio], input[type=checkbox]') && (b.width < 1 || b.height < 1 || !el.checkVisibility({ opacityProperty: true, visibilityProperty: true })),
          name: `${el.tagName.toLowerCase()} „${(el.getAttribute('aria-label') || el.textContent || el.name || '').trim().replace(/\s+/g, ' ').slice(0, 30)}“` };
      });
      let f = await lies();
      // Manches blendet erst beim Fokus weich ein.
      if (f?.leer) { await seite.waitForTimeout(400); f = await lies(); }
      if (!f) { davor = null; continue; }
      if (f.leer) befunde.add(`Tastaturfokus auf unsichtbarem Element: ${f.name}`);
      gleich = f.nr === davor ? gleich + 1 : 0;
      if (gleich === 2) { befunde.add(`Tastatur hängt fest bei ${f.name}`); break; }
      davor = f.nr;
    }

    // 6. Breite, auch auf dem schmalsten Handy, mit doppelter Schrift und bei 200 % Zoom.
    const zuBreit = async wann => {
      await seite.waitForTimeout(200);
      const px = await quer(seite);
      if (px) befunde.add(`Seite ist ${wann}${px} px zu breit`);
    };
    await zuBreit('');
    if (geraet === 'Handy') {
      await seite.evaluate(() => { document.documentElement.style.fontSize = '200%'; });
      await zuBreit('bei 200 % Schrift ');
      await seite.evaluate(() => { document.documentElement.style.fontSize = ''; });
      await seite.setViewportSize({ width: 320, height: 700 });
      await zuBreit('bei 320 px Breite ');
    } else {
      await seite.setViewportSize({ width: 720, height: 450 });
      await zuBreit('bei 200 % Zoom ');
    }
    await seite.setViewportSize(GERAETE[geraet].viewport);
    await seite.waitForTimeout(200);

    // 7. Lesbarkeit und Überstand. Zuletzt, weil sie alle Fragen aufklappt.
    (await seite.evaluate(sichtpruefung)).forEach(b => befunde.add(b));
    return { befunde: [...befunde] };
  } catch (e) {
    return { befunde: [...befunde], fehler: e.message.split('\n')[0] };
  } finally {
    await kontext.close();
  }
}

(async () => {
  const exe = process.env.PLAYWRIGHT_CHROMIUM_EXECUTABLE_PATH;
  const browser = await chromium.launch(exe ? { executablePath: exe } : {});
  let summe = 0, offen = 0;
  for (const pfad of pfade) {
    // Handy und Computer zugleich: zwei Abrufe nebeneinander verträgt der Server.
    const geraete = Object.keys(GERAETE);
    const ergebnisse = await Promise.all(geraete.map(geraet => pruefe(browser, pfad, geraet)));
    for (const [i, { befunde, fehler }] of ergebnisse.entries()) {
      const geraet = geraete[i];
      if (selbsttest) {
        const blind = ERWARTET.filter(e => !befunde.some(b => b.includes(e)));
        console.log(blind.length || fehler ? `BLIND · ${geraet}: ${blind.join(', ')} ${fehler || ''}` : `Selbsttest · ${geraet}: alle ${ERWARTET.length} Fehler gefunden`);
        if (blind.length || fehler) offen++;
        continue;
      }
      summe += befunde.length;
      if (fehler) offen++;
      console.log(`${fehler ? 'NICHT GEPRÜFT' : befunde.length ? 'BEFUND' : 'OK'} ${pfad} · ${geraet}${fehler ? ` · ${fehler}` : ''}`);
      befunde.forEach(b => console.log(`   ${b}`));
    }
  }
  await browser.close();
  if (!selbsttest) console.log(`${pfade.length} Seiten, ${summe} Befunde, ${offen} nicht geprüft${entwurf ? ' · Entwurf aus dem Arbeitsbaum' : ''}`);
  process.exitCode = offen ? 2 : summe ? 1 : 0;
})();
