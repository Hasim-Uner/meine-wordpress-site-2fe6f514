#!/usr/bin/env node
/**
 * Ladezeit im Labor: LCP, CLS, Blockierzeit und Datenmenge je Seite am Handy.
 * Median aus drei Aufrufen ohne Cache, gedrosselt wie langsames 4G
 * (1,6 Mbit/s, 150 ms Verzögerung, CPU viermal langsamer).
 *
 * Aufruf: node ladezeit.cjs [--laeufe=3] [--json] /pfad/ [/pfad/ …]
 * Exit 0 = alle Grenzen gehalten, 1 = Grenze gerissen, 2 = nicht messbar.
 *
 * Laborwerte vergleichen Versionen derselben Seite. Sie ersetzen keine Felddaten.
 * Die Headless-Kennung bleibt, Seiten laufen nacheinander: Der Server antwortet
 * vielen schnellen Abrufen sonst mit 429.
 */
const fs = require('node:fs');
const { chromium } = (() => {
  try { return require('@playwright/test'); } catch { return require('playwright'); }
})();
const chrome = '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome';
const executablePath = process.env.PLAYWRIGHT_CHROMIUM_EXECUTABLE_PATH || (fs.existsSync(chrome) ? chrome : undefined);
// Grenzwerte: agents/skills/page-speed-audit/SKILL.md, Abschnitt „Budget“.
const GRENZEN = { lcp: 2000, cls: 0.1, kb: 500 };

const args = process.argv.slice(2);
const pfade = args.filter(a => a.startsWith('/'));
const laeufe = Number((args.find(a => a.startsWith('--laeufe=')) || '=3').split('=')[1]);
if (!pfade.length || !(laeufe > 0)) { console.error('Aufruf: node ladezeit.cjs [--laeufe=3] [--json] /pfad/ …'); process.exit(2); }
const median = werte => [...werte].sort((a, b) => a - b)[Math.floor(werte.length / 2)];

async function messen(browser, pfad) {
  const kontext = await browser.newContext({ viewport: { width: 390, height: 844 }, deviceScaleFactor: 2, isMobile: true, hasTouch: true });
  try {
    const seite = await kontext.newPage();
    await seite.addInitScript(() => {
      const w = window.__ladezeit = { lcp: 0, element: '', cls: 0, block: 0 };
      new PerformanceObserver(l => l.getEntries().forEach(e => {
        w.lcp = e.startTime;
        w.element = e.element ? e.element.tagName.toLowerCase() + [...e.element.classList].slice(0, 2).map(c => `.${c}`).join('') : '';
      })).observe({ type: 'largest-contentful-paint', buffered: true });
      new PerformanceObserver(l => l.getEntries().forEach(e => { if (!e.hadRecentInput) w.cls += e.value; })).observe({ type: 'layout-shift', buffered: true });
      new PerformanceObserver(l => l.getEntries().forEach(e => { w.block += Math.max(0, e.duration - 50); })).observe({ type: 'longtask', buffered: true });
    });
    // Nichts absenden, auch keine Besucherzählung.
    await seite.addInitScript(() => { navigator.sendBeacon = () => true; });
    await seite.route('**/*', route => (['GET', 'HEAD'].includes(route.request().method()) ? route.continue() : route.abort()));
    const cdp = await kontext.newCDPSession(seite);
    let bytes = 0, anfragen = 0;
    cdp.on('Network.loadingFinished', e => { bytes += e.encodedDataLength; anfragen++; });
    await cdp.send('Network.enable');
    await cdp.send('Network.emulateNetworkConditions', { offline: false, latency: 150, downloadThroughput: 1.6e6 / 8, uploadThroughput: 750e3 / 8 });
    await cdp.send('Emulation.setCPUThrottlingRate', { rate: 4 });
    const antwort = await seite.goto('https://hasimuener.de' + pfad, { waitUntil: 'load', timeout: 60000 });
    if (antwort.status() !== 200) throw new Error(`HTTP ${antwort.status()}`);
    if (new URL(seite.url()).pathname !== pfad) throw new Error(`leitet weiter auf ${new URL(seite.url()).pathname}`);
    await seite.waitForTimeout(2500);
    const werte = await seite.evaluate(() => ({ ...window.__ladezeit, ttfb: performance.getEntriesByType('navigation')[0].responseStart }));
    if (!werte.lcp) throw new Error('kein LCP gemessen');
    return { ...werte, kb: bytes / 1024, anfragen };
  } finally {
    await kontext.close();
  }
}

(async () => {
  const browser = await chromium.launch(executablePath ? { executablePath } : {});
  const ergebnis = [];
  let ausgang = 0;
  for (const pfad of pfade) {
    try {
      const alle = [];
      for (let i = 0; i < laeufe; i++) alle.push(await messen(browser, pfad));
      const m = feld => median(alle.map(a => a[feld]));
      const r = { pfad, lcp: Math.round(m('lcp')), lcpVon: Math.round(Math.min(...alle.map(a => a.lcp))), lcpBis: Math.round(Math.max(...alle.map(a => a.lcp))),
        cls: +m('cls').toFixed(3), block: Math.round(m('block')), ttfb: Math.round(m('ttfb')), kb: Math.round(m('kb')), anfragen: m('anfragen'), element: alle.at(-1).element };
      r.gerissen = Object.keys(GRENZEN).filter(k => r[k] > GRENZEN[k]);
      if (r.gerissen.length && ausgang === 0) ausgang = 1;
      ergebnis.push(r);
    } catch (e) {
      ausgang = 2;
      ergebnis.push({ pfad, fehler: e.message.split('\n')[0] });
    }
  }
  await browser.close();
  if (args.includes('--json')) console.log(JSON.stringify(ergebnis, null, 2));
  else ergebnis.forEach(r => console.log(r.fehler ? `NICHT GEMESSEN ${r.pfad}: ${r.fehler}`
    : `${r.gerissen.length ? 'ÜBER ' : 'OK   '} ${r.pfad} · LCP ${(r.lcp / 1000).toFixed(2)} s (${(r.lcpVon / 1000).toFixed(2)}–${(r.lcpBis / 1000).toFixed(2)}, ${r.element}) · CLS ${r.cls} · ${r.kb} KB in ${r.anfragen} Anfragen · Serverantwort ${r.ttfb} ms · blockiert ${r.block} ms${r.gerissen.length ? ` · gerissen: ${r.gerissen.join(', ')}` : ''}`));
  process.exitCode = ausgang;
})().catch(e => { console.error(`NICHT GEMESSEN: ${e.message}`); process.exitCode = 2; });
