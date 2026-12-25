const { test, expect } = require('@playwright/test');
const fs = require('node:fs');
const path = require('node:path');
const { execFileSync } = require('node:child_process');

const theme = path.resolve(__dirname, '../../blocksy-child');
const types = { '.css': 'text/css', '.js': 'text/javascript', '.woff2': 'font/woff2', '.webp': 'image/webp' };
let rendered;
async function open(page, width = 1440, search = '', referer) {
  await page.setViewportSize({ width, height: 900 });
  rendered ??= execFileSync('php', [path.join(__dirname, 'render-whitelabel.php')], { encoding: 'utf8' });
  await page.route('https://hasimuener.de/**', route => {
    const url = new URL(route.request().url());
    const prefix = '/wp-content/themes/blocksy-child/';
    if (url.pathname.startsWith(prefix)) {
      const file = path.join(theme, url.pathname.slice(prefix.length));
      return fs.existsSync(file) ? route.fulfill({ path: file, contentType: types[path.extname(file)] || 'application/octet-stream' }) : route.fulfill({ status: 404 });
    }
    return route.fulfill({ contentType: 'text/html', body: rendered });
  });
  await page.goto('https://hasimuener.de/whitelabel-retainer/' + search, referer ? { referer } : {});
  if (await page.evaluate(() => !!document.fonts)) await page.evaluate(() => document.fonts.ready);
}
const finished = page => expect(page.locator('[data-wl-protokoll]')).toHaveClass(/is-complete/, { timeout: 6000 });
const sections = ['hero', 'lieferfelder', 'proof', 'zusammenarbeit', 'einstieg', 'absicherung', 'faq', 'naechster-schritt'];

test('whitelabel deploy protocol: origin line names the detected source and nothing else', async ({ page }) => {
  await open(page, 1440, '', 'https://www.google.de/');
  await expect(page.locator('[data-st-besuch] > .st-livegang__herkunft')).toHaveText('Ihr Besuch kam über Google · zugeordnet ohne Cookie');
  expect(await page.locator('.st-livegang__herkunft').evaluate(el => parseFloat(getComputedStyle(el).fontSize))).toBeGreaterThanOrEqual(12);
  expect(await page.locator('.st-livegang__herkunft').evaluate(el => getComputedStyle(el).position)).toBe('static');
});

test('whitelabel deploy protocol: origin line prefers campaign parameters and ignores the own domain', async ({ page }) => {
  await open(page, 1440, '?utm_source=chatgpt.com', 'https://www.bing.com/');
  await expect(page.locator('.st-livegang__quelle-wert')).toHaveText('ChatGPT');
  await page.unrouteAll();
  await open(page, 1440, '?utm_source=<b>x</b>&utm_medium=mail');
  await expect(page.locator('.st-livegang__quelle-wert')).toHaveText('Kampagne: <b>x</b> / mail');
  await expect(page.locator('.st-livegang__herkunft b')).toHaveCount(0);
  await page.unrouteAll();
  await open(page, 1440, '', 'https://hasimuener.de/kontakt/');
  await expect(page.locator('.st-livegang__herkunft')).toHaveCount(0);
});

test('whitelabel deploy protocol: navigation fallback labels actual load timing', async ({ page }) => {
  await page.addInitScript(() => { window.PerformanceObserver = undefined; });
  await open(page);
  const protocol = page.locator('#livegang-protokoll');
  await expect(protocol.locator('[data-st-lcp-label]')).toHaveText('Ladezeit (Seite geladen)');
  await expect(protocol.locator('[data-st-lcp-grenze]')).toHaveCount(1);
  await expect(protocol.locator('[data-st-lcp-grenze]')).toBeHidden();
  await expect(protocol.locator('[data-st-lcp-kopie]')).toHaveText(/^\d+,\d{2} s$/);
});

for (const width of [768, 1440]) {
  test(`whitelabel ${width}: the measurement layers do not move hero content`, async ({ page }) => {
    await open(page, width);
    const boxes = () => page.locator('#hero').evaluate(hero => {
      const demo = hero.querySelector('[data-wl-protokoll]').getBoundingClientRect();
      const button = hero.querySelector('.tun').getBoundingClientRect();
      return [hero.getBoundingClientRect().height, demo.top, button.top, button.height];
    });
    const before = await boxes();
    await finished(page);
    const after = await boxes();
    after.forEach((value, i) => expect(Math.abs(value - before[i])).toBeLessThan(1));
    expect(await page.locator('.wl-site-header').evaluate(el => el.getBoundingClientRect().height)).toBeLessThan(61);
  });
}

for (const width of [360, 768, 1024, 1100, 1440]) {
  test(`whitelabel ${width}: real protocol, geometry and native keyboard fields`, async ({ page }) => {
    const errors = [];
    page.on('pageerror', error => errors.push(error.message));
    await open(page, width);
    await expect(page.locator('[data-track-action="cta_whitelabel_hero_task_brief"]')).toBeEnabled();
    await finished(page);
    await expect(page.locator('[data-wl-status]')).toHaveText(/^7 von 7 bestanden ·/);
    await expect(page.locator('[data-wl-stempel-wert]')).toHaveText('7/7');
    await expect(page.locator('#hero')).toHaveClass(/is-approved/);
    expect(await page.locator('[data-st-abschnitt]').evaluateAll(els => els.map(el => el.id))).toEqual(sections);
    expect(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth)).toBe(true);
    expect(await page.locator('.wl-page *').evaluateAll(els => els.filter(el => {
      const r = el.getBoundingClientRect();
      // Later stops of the form wait outside the clipped track on purpose.
      const clipped = el.closest('.fp-gleis') && el.closest('.fp-strecke').getBoundingClientRect().right <= innerWidth + 1;
      return !clipped && r.width > 0 && r.right > innerWidth + 1 && getComputedStyle(el).position !== 'absolute';
    }).map(el => el.className))).toEqual([]);
    const protocol = page.locator('#livegang-protokoll');
    await expect(protocol.locator('.st-livegang__station')).toHaveCount(5);
    await expect(protocol.locator('.st-livegang__station--sie')).toHaveCount(1);
    await expect(protocol.locator('[data-st-lcp-grenze]')).toBeVisible();
    await expect(protocol.locator('[data-st-lcp-kopie]')).toHaveText(/^\d+,\d{2} s$/);
    await expect(protocol.getByRole('link', { name: /^PageSpeed jetzt messen/ })).toHaveAttribute('href', 'https://pagespeed.web.dev/analysis?url=https%3A%2F%2Fhasimuener.de%2Fwhitelabel-retainer%2F');
    await expect(protocol.locator('.st-livegang__herkunft')).toHaveCount(0);
    const hero = page.locator('#hero');
    const demo = hero.locator('[data-wl-protokoll]');
    const details = demo.locator('[data-wl-details]');
    const measure = demo.locator('[data-wl-mass-toggle]');
    await expect(hero.getByRole('heading', { level: 1 })).toContainText('WordPress');
    await expect(hero.getByRole('link', { name: 'Projekt einschätzen lassen' })).toBeVisible();
    await expect(demo.locator('[data-wl-lcp-kopie]')).toBeVisible();
    await expect(demo.locator('[data-wl-pruefung]').first()).toBeHidden();
    await expect(hero.locator('.wl-messmarke:visible')).toHaveCount(0);
    await details.locator('summary').focus();
    await page.keyboard.press('Enter');
    await expect(details).toHaveAttribute('open', '');
    await expect(demo.locator('[data-wl-pruefung]:visible')).toHaveCount(7);
    if (width >= 768) {
      await measure.click();
      await expect(measure).toHaveAttribute('aria-pressed', 'true');
      await expect(hero.locator('.wl-messmarke:visible')).toHaveCount(4);
      const marksAlign = () => hero.evaluate(el => {
        const content = el.querySelector('[data-wl-messfeld]').getBoundingClientRect();
        const rail = el.querySelector('.st-rail__punkt').getBoundingClientRect();
        const targets = el.querySelectorAll('[data-wl-mess]');
        return Array.from(el.querySelectorAll('.wl-messmarke')).every((mark, i) => {
          const r = mark.getBoundingClientRect();
          return r.left > rail.right && r.right <= content.left && Math.abs(r.top - targets[i].getBoundingClientRect().top) < 3;
        });
      });
      await expect.poll(marksAlign).toBe(true);
      await measure.click();
      await expect(measure).toHaveAttribute('aria-pressed', 'false');
      await expect(hero.locator('.wl-messmarke:visible')).toHaveCount(0);
    } else {
      await expect(measure).toBeHidden();
    }
    await details.locator('summary').click();
    await page.locator('#lieferfelder summary').nth(1).focus();
    await page.keyboard.press('Enter');
    await expect(page.locator('#lieferfelder details[open]')).toHaveCount(1);
    expect(await page.locator('#lieferfelder summary').nth(1).evaluate(el => getComputedStyle(el).outlineStyle)).not.toBe('none');
    await page.locator('#marge').scrollIntoViewIfNeeded();
    await expect(page.locator('#marge')).toHaveAttribute('data-st-gesehen', '');
    const ratios = await page.locator('#marge .st-balken i').evaluateAll(els => els.map(el => Number(getComputedStyle(el).getPropertyValue('--st-anteil'))));
    const amounts = (await page.locator('#marge .st-vergleich strong').allTextContents()).map(s => Number(s.replace(/\D/g, '')));
    expect(ratios[1] / ratios[0]).toBeCloseTo(amounts[1] / amounts[0], 5);
    expect(errors).toEqual([]);
    if (width === 360 || width === 1440) {
      await protocol.screenshot({ path: test.info().outputPath(`agenturseite-livegang-protokoll-${width}.png`), style: '.wl-site-header, .wl-sticky-cta { visibility: hidden; }' });
    }
    await page.evaluate(() => window.scrollTo(0, 0));
    await page.screenshot({ path: path.resolve(__dirname, `../../.build/whitelabel-${width}.png`), fullPage: true });
  });
}

test('whitelabel: layer model mirrors the open field and the calculator uses canon prices', async ({ page }) => {
  await open(page);
  await finished(page);
  const active = () => page.locator('[data-wl-platte].is-aktiv').evaluateAll(els => els.map(el => el.dataset.wlPlatte));
  await expect.poll(active).toEqual(['0']);
  await page.locator('#lieferfelder summary').nth(2).click();
  await expect.poll(active).toEqual(['2']);
  await page.locator('[data-wl-platte="1"]').dispatchEvent('click');
  await expect(page.locator('#lieferfelder details[open]')).toHaveCount(1);
  await expect(page.locator('#lieferfelder details').nth(1)).toHaveAttribute('open', '');
  await expect.poll(active).toEqual(['1']);
  await expect(page.locator('[data-wl-stack]')).toHaveAttribute('aria-hidden', 'true');

  const calc = page.locator('[data-wl-rechner]');
  await expect(calc).toBeVisible();
  const number = async selector => Number((await calc.locator(selector).textContent()).replace(/\D/g, ''));
  const tableAgency = Number((await page.locator('#marge .st-vergleich strong').nth(1).textContent()).replace(/\D/g, ''));
  const tableRetail = Number((await page.locator('#marge .st-vergleich strong').nth(0).textContent()).replace(/\D/g, ''));
  expect(await number('[data-wl-rechner-agentur]')).toBe(tableAgency);
  expect(await number('[data-wl-rechner-preis]')).toBe(tableRetail);
  expect(await number('[data-wl-rechner-marge]')).toBe(tableRetail - tableAgency);
  await calc.locator('input[type="range"]').fill(String(tableAgency + 1000));
  expect(await number('[data-wl-rechner-marge]')).toBe(1000);
  await calc.locator('input[value="landingpage"]').check({ force: true });
  expect(await number('[data-wl-rechner-marge]')).toBe(0);
  expect(await number('[data-wl-rechner-preis]')).toBe(await number('[data-wl-rechner-agentur]'));
});

test('whitelabel: recheck reports a real cookie finding and malformed schema', async ({ page, context }) => {
  await open(page);
  await finished(page);
  await page.locator('[data-wl-details] summary').click();
  await context.addCookies([{ name: 'wp-settings-1', value: 'fixture', domain: 'hasimuener.de', path: '/' }]);
  await page.locator('[data-wl-nochmal]').click();
  await finished(page);
  await expect(page.locator('[data-wl-status]')).toHaveText(/^6 von 7 bestanden ·/);
  await expect(page.locator('[data-wl-stempel]')).toHaveClass(/is-finding/);
  await expect(page.locator('#hero')).not.toHaveClass(/is-approved/);
  await page.evaluate(() => { document.querySelector('script[type="application/ld+json"]').textContent = '{'; });
  await page.locator('[data-wl-nochmal]').click();
  await finished(page);
  await expect(page.locator('[data-wl-status]')).toHaveText(/^5 von 7 bestanden ·/);
});

test('whitelabel: reduced motion, document fallback and local privacy', async ({ page }) => {
  await page.emulateMedia({ reducedMotion: 'reduce' });
  await page.addInitScript(() => {
    window.PerformanceObserver = undefined;
    window.protocolTransport = [];
    window.fetch = (...args) => { window.protocolTransport.push(args); throw new Error('Protocol must not send'); };
    navigator.sendBeacon = (...args) => { window.protocolTransport.push(args); return false; };
  });
  await open(page, 768);
  await finished(page);
  await page.locator('[data-wl-details] summary').click();
  await expect(page.locator('[data-wl-lcp-label]')).toHaveText('Ladezeit (Dokument)');
  await expect(page.locator('[data-wl-status]')).toHaveText(/^7 von 7 bestanden ·/);
  expect(await page.locator('#marge .st-balken i').first().evaluate(el => getComputedStyle(el).transitionDuration)).toBe('0s');
  expect(await page.evaluate(() => ({ sent: window.protocolTransport.length, cookies: document.cookie, local: localStorage.length, session: sessionStorage.length }))).toEqual({ sent: 0, cookies: '', local: 0, session: 0 });
  await page.locator('[data-wl-nochmal]').click();
  await finished(page);
  expect(await page.evaluate(() => window.protocolTransport.length)).toBe(0);
  await page.locator('#faq summary').first().focus();
  await page.keyboard.press('Enter');
  await expect(page.locator('#faq details').first()).toHaveAttribute('open', '');
});

// Ersetzt den LCP-Beobachter: Der Test bestimmt, wann welcher Messwert eintrifft.
async function openWithLcp(page, first) {
  await page.addInitScript(ms => {
    const callbacks = [];
    const entry = value => ({ getEntries: () => [{ startTime: value }] });
    window.emitLcp = value => callbacks.forEach(callback => callback(entry(value)));
    window.PerformanceObserver = class {
      static supportedEntryTypes = ['largest-contentful-paint'];
      constructor(callback) { this.callback = callback; }
      observe() { callbacks.push(this.callback); queueMicrotask(() => this.callback(entry(ms))); }
    };
    document.addEventListener('DOMContentLoaded', () => {
      const headline = document.querySelector('.wl-protokoll__messwert');
      window.headlines = [];
      new MutationObserver(() => window.headlines.push(headline.textContent)).observe(headline, { childList: true, subtree: true });
    });
  }, first);
  await open(page);
  await finished(page);
}

async function expectResult(page, headline, caption, count) {
  await expect(page.locator('.wl-protokoll__messwert')).toHaveText(headline);
  await expect(page.locator('.wl-protokoll__kennzahl')).toHaveText(caption);
  await expect(page.locator('[data-wl-status]')).toContainText(`${count} von 7 bestanden`);
  await expect(page.locator('[data-wl-stempel-wert]')).toHaveText(`${count}/7`);
}

test('whitelabel: a fast LCP stays the headline number', async ({ page }) => {
  await openWithLcp(page, 2500);
  await expectResult(page, '2,50 s', 'Ladezeit bei eurem Besuch · LCP', 7);
});

test('whitelabel: a slow LCP shows the run result and fails its row', async ({ page }) => {
  await openWithLcp(page, 6400);
  await expectResult(page, '6 von 7', 'Prüfpunkte bestanden', 6);
  const row = page.locator('[data-wl-pruefung="lcp"]');
  await expect(row.locator('.wl-pl-wert')).toHaveText('6,40 s');
  await expect(row.locator('.wl-pl-wert')).toHaveAttribute('data-ergebnis', 'befund');
  await expect(row.locator('.wl-pl-satz')).toHaveText('Dieser Besuch lag über 2,5 s. Gerät und Netz zählen mit.');
  await expect(page.locator('#proof [data-wl-lcp-proof]')).toHaveText('Dieser Besuch: LCP 6,40 s.');
  expect((await page.evaluate(() => window.headlines)).filter(text => text !== '–' && text !== '6 von 7')).toEqual([]);
});

test('whitelabel: a late slow LCP entry updates the result, also during and after a rerun', async ({ page }) => {
  await openWithLcp(page, 1200);
  await page.locator('[data-wl-details] summary').click();
  // Trifft ein, nachdem der Lauf die LCP-Zeile schon bewertet hat.
  await page.locator('[data-wl-nochmal]').click();
  await expect(page.locator('[data-wl-pruefung="lcp"] .wl-pl-wert')).toHaveText('1,20 s');
  await page.evaluate(() => window.emitLcp(3100));
  await finished(page);
  await expectResult(page, '6 von 7', 'Prüfpunkte bestanden', 6);
  await expect(page.locator('[data-wl-pruefung="lcp"] .wl-pl-wert')).toHaveText('3,10 s');
  await page.evaluate(() => window.emitLcp(1300));
  await expectResult(page, '1,30 s', 'Ladezeit bei eurem Besuch · LCP', 7);
  await page.evaluate(() => window.emitLcp(4000));
  await expectResult(page, '6 von 7', 'Prüfpunkte bestanden', 6);
  await page.locator('[data-wl-nochmal]').click();
  await finished(page);
  await expectResult(page, '6 von 7', 'Prüfpunkte bestanden', 6);
});

test('whitelabel: mobile sticky follows hero and actual form visibility', async ({ page }) => {
  await open(page, 360);
  await finished(page);
  await expect(page.locator('#wl-sticky-cta')).toHaveAttribute('aria-hidden', 'true');
  await page.locator('#lieferfelder').scrollIntoViewIfNeeded();
  await expect(page.locator('#wl-sticky-cta')).toHaveAttribute('aria-hidden', 'false');
  await expect(page.locator('#wl-sticky-cta a')).toHaveAttribute('tabindex', '0');
  await page.locator('#aufgabe').scrollIntoViewIfNeeded();
  await expect(page.locator('#wl-sticky-cta')).toHaveAttribute('aria-hidden', 'true');
  await expect(page.locator('#wl-sticky-cta a')).toHaveAttribute('tabindex', '-1');
});

for (const width of [360, 1440]) {
  test(`whitelabel ${width}: complete contents and operable disclosures without JavaScript`, async ({ browser }) => {
    const context = await browser.newContext({ javaScriptEnabled: false });
    const page = await context.newPage();
    await open(page, width);
    await expect(page.locator('[data-wl-status]')).toHaveText('Prüflauf braucht JavaScript. Es läuft keine Prüfung.');
    await expect(page.locator('.wl-stempel')).toBeHidden();
    await expect(page.locator('.fp-ohne-skript')).toBeVisible();
    await expect(page.locator('[data-wl-rechner]')).toBeHidden();
    await expect(page.locator('[data-wl-submit]')).toBeHidden();
    await page.locator('#lieferfelder summary').nth(2).click();
    await expect(page.locator('#lieferfelder details').nth(2)).toHaveAttribute('open', '');
    await page.locator('#faq summary').first().click();
    await expect(page.locator('#faq details').first()).toHaveAttribute('open', '');
    expect(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth)).toBe(true);
    await context.close();
  });
}

for (const [way, hook] of [['aufgabe', 'cta_whitelabel_hero_task_brief'], ['angebotsphase', 'cta_whitelabel_offers_assessment'], ['vormerken', 'cta_whitelabel_way_later']]) {
  test(`whitelabel actual page submits ${way} to the unchanged REST contract`, async ({ page }) => {
    await open(page, 1440, `?case=${way}`);
    await page.locator(`[data-track-action="${hook}"]`).click();
    // The link preselects the way and opens its question; the first stop changes it.
    await expect(page.locator('[name="case"]:checked')).toHaveValue(way);
    await expect(page.locator('[data-fp-schritt="aufgabe"]')).toBeVisible();
    const alternative = way === 'aufgabe' ? 'vormerken' : 'aufgabe';
    for (const choice of [alternative, way]) {
      await page.locator('[data-fp-zurueck]').click();
      await page.locator('[name="case"][value="' + choice + '"]').check();
      await expect(page.locator('[data-fp-schritt="aufgabe"]')).toBeVisible();
      await expect(page.locator('[name="case"]:checked')).toHaveValue(choice);
    }
    let received;
    await page.route('**/wp-json/nexus/v1/whitelabel-request', route => {
      received = route.request().postDataJSON();
      return route.fulfill({ status: 201, contentType: 'application/json', body: JSON.stringify({ ok: true, case: way, message: 'Testanfrage angekommen.' }) });
    });
    await page.locator('[name="task"]').fill('WordPress-Formular an das vorhandene CRM anbinden.');
    await page.locator('[data-fp-weiter]').click();
    await page.locator('[name="timeframe"]').first().check();
    await page.locator('[name="email"]').fill('fixture@example.test');
    await page.locator('[data-wl-submit]').click();
    await expect(page.locator('[data-fp-danke]')).toHaveClass(/is-success/);
    await expect(page.locator('[data-fp-danke]')).toContainText('Testanfrage angekommen.');
    expect(received.case).toBe(way);
    expect(received.company_website).toBe('');
  });
}
