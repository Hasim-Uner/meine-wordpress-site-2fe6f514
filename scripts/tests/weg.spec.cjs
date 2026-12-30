const { test, expect } = require('@playwright/test');
const path = require('node:path');
const { execFileSync } = require('node:child_process');

const assets = path.resolve(__dirname, '../../blocksy-child/assets');
const render = (...args) => execFileSync('php', [path.join(__dirname, 'render-weg.php'), ...args], { encoding: 'utf8' });

async function open(page, route = '/', width = 1440) {
  const errors = [];
  page.on('pageerror', e => errors.push(e.message));
  await page.setViewportSize({ width, height: 844 });
  await page.route('https://weg.test/**', r => {
    const { pathname } = new URL(r.request().url());
    if (pathname === '/') return r.fulfill({ contentType: 'text/html', body: render(route) });
    return r.fulfill({ path: path.join(assets, pathname) }).catch(() => r.abort());
  });
  await page.goto('https://weg.test/');
  return errors;
}
// Fingerabdruck der Leinwand: gleiche Werte heissen Stillstand.
const picture = page => page.locator('.weg-saite').evaluate(c => c.toDataURL().length + ':' + c.toDataURL().slice(-400));

for (const width of [360, 1440]) {
  test(`route line ${width}: runs once, lights every station and comes to rest`, async ({ page }) => {
    const errors = await open(page, '/', width);
    await expect(page.locator('.weg-plan__halt.ist-durch')).toHaveCount(6, { timeout: 6000 });
    await expect.poll(async () => { const a = await picture(page); await page.waitForTimeout(250); return a === await picture(page); }, { timeout: 7000 }).toBe(true);
    expect(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth)).toBe(true);
    const labels = await page.locator('.weg-plan__halt b').evaluateAll(els => els.map(e => e.getBoundingClientRect()).map(r => [r.left, r.right]));
    labels.forEach(([left, right], i) => {
      expect(left).toBeGreaterThanOrEqual(0);
      expect(right).toBeLessThanOrEqual(i < 5 ? labels[i + 1][0] : width);
    });
    expect(errors).toEqual([]);
  });
}

test('route line: reduced motion shows the finished picture at once', async ({ page }) => {
  await page.emulateMedia({ reducedMotion: 'reduce' });
  await open(page);
  await expect(page.locator('.weg-plan__halt.ist-durch')).toHaveCount(6);
  const first = await picture(page);
  await page.mouse.move(400, 20);
  await page.mouse.move(420, 50);
  await page.waitForTimeout(200);
  expect(await picture(page)).toBe(first);
});

test('route line: pointer sets the strings in motion again', async ({ page }) => {
  await open(page);
  await expect(page.locator('.weg-plan__halt.ist-durch')).toHaveCount(6, { timeout: 6000 });
  await page.waitForTimeout(4500);
  const rest = await picture(page);
  const box = await page.locator('.weg-saite').boundingBox();
  await page.mouse.move(box.x + 200, box.y + 5);
  await page.mouse.move(box.x + 210, box.y + 45, { steps: 4 });
  await page.waitForTimeout(80);
  expect(await picture(page)).not.toBe(rest);
});

test('route line stands without JavaScript', async ({ browser }) => {
  const context = await browser.newContext({ javaScriptEnabled: false });
  const page = await context.newPage();
  await open(page);
  await expect(page.locator('.weg-plan__abschnitt')).toBeVisible();
  await expect(page.locator('.weg-plan__halt b').last()).toHaveText('Auftrag');
  await context.close();
});

test('measured routes keep the previous motion until their window ends', () => {
  const before = render('/wordpress-agentur-hannover/', '2027-01-03');
  expect(before).not.toContain('hu-flow');
  expect(before).not.toContain('flow-motion.css');
  expect(before).not.toContain('begleiter.js');
  expect(before).not.toContain('flow-szenen.js');
  const after = render('/wordpress-agentur-hannover/', '2027-01-04');
  expect(after).toContain('hu-flow');
  expect(after).toContain('weg-saite.js');
  expect(after).toContain('flow-szenen.js');
  expect(render('/ga4-tracking-setup/')).not.toContain('weg-saite.js');
});

test('pointer companion: tells buttons, links and folds apart and rests on fields', async ({ page }) => {
  const errors = await open(page);
  const ring = page.locator('.begleiter');
  await expect(ring).toHaveCount(0);
  const over = async (selector, kind) => {
    await page.locator(selector).first().hover();
    await expect(ring).toHaveAttribute('data-art', kind);
  };
  await over('.tun', 'knopf');
  // Der Ring schliesst den Knopf ganz ein und nimmt ihm den Klick nicht.
  await expect.poll(async () => { const [r, b] = [await ring.boundingBox(), await page.locator('.tun').boundingBox()]; return r.x < b.x && r.y < b.y && r.x + r.width > b.x + b.width && r.y + r.height > b.y + b.height; }).toBe(true);
  expect(await page.locator('.tun').evaluate(b => { const r = b.getBoundingClientRect(); return document.elementFromPoint(r.x + r.width / 2, r.y + r.height / 2) === b; })).toBe(true);
  await over('a[href="/blog/"]', 'weiter');
  await over('a[href="https://example.org/"]', 'hinaus');
  await over('a[href^="#%E0"]', 'runter');
  // Ein Pfeil je Link: Der eigene ruht, sein Platz bleibt, der Ring zeigt ihn dort.
  const eigener = page.locator('a[href="/pfeil/"] .flow-pfeil-platz');
  await expect(eigener).toHaveCSS('opacity', '0');
  await expect(page.locator('a[href="/pfeil/"]')).toHaveText('Preise →');
  await over('a[href="/pfeil/"]', 'weiter');
  await expect(ring.locator('svg')).toHaveCSS('opacity', '1');
  await expect.poll(async () => { const [r, b] = [await ring.boundingBox(), await eigener.boundingBox()]; return Math.abs(Math.round(r.x + r.width / 2 - 1 - b.x - b.width)); }).toBe(0);
  // Auch wenn hinter dem Pfeil noch Text zum Vorlesen steht.
  await expect(page.locator('a[href="https://example.com/"] .flow-pfeil-platz')).toHaveCSS('opacity', '0');
  await expect(page.locator('a[href="https://example.com/"]')).toHaveText('Code ↗ (neues Fenster)');
  await over('a[href="/satz/"]', 'frei');
  await over('summary', 'auf');
  await page.locator('summary').click();
  await expect(ring).toHaveAttribute('data-art', 'zu');
  // Rollt der Knopf unter dem Zeiger weg, laesst der Ring ihn los.
  await over('.tun', 'knopf');
  await page.mouse.wheel(0, -300);
  await expect(ring).not.toHaveAttribute('data-art', 'knopf');
  await over('input', 'aus');
  await expect(ring).toHaveCSS('opacity', '0');
  expect(errors).toEqual([]);
});

test('pointer companion stays away with reduced motion and on touch screens', async ({ page, browser }) => {
  await page.emulateMedia({ reducedMotion: 'reduce' });
  await open(page);
  await page.locator('.tun').hover();
  await expect(page.locator('.begleiter')).toHaveCount(0);
  const context = await browser.newContext({ hasTouch: true, isMobile: true });
  const phone = await context.newPage();
  await open(phone, '/', 390);
  await phone.locator('summary').tap();
  await expect(phone.locator('.begleiter, .flow-pfeil-platz')).toHaveCount(0);
  await context.close();
});

test('scenes: figures wait below the fold, count once and end on the real value', async ({ page }) => {
  const errors = await open(page);
  const text = () => page.locator('.st-messtafel').textContent();
  const bars = () => page.locator('.st-balken i').evaluateAll(els => els.map(el => Math.round(new DOMMatrix(getComputedStyle(el).transform).a * 100)));
  const real = await text();
  await expect.poll(bars).toEqual([0, 0]);
  // Der Text wartet nie, auch wenn der Balken noch leer ist.
  expect(real).toContain('22');
  await page.locator('.st-messtafel').scrollIntoViewIfNeeded();
  await page.mouse.wheel(0, 500);
  await expect.poll(text, { intervals: [40] }).not.toBe(real);
  const running = await text();
  expect(running).toContain('Vorher 7 Orte');
  expect(running).toContain('Ab Monat 3');
  await expect.poll(text, { timeout: 5000 }).toBe(real);
  await expect.poll(bars).toEqual([100, 15]);
  await expect(page.locator('.flow-licht, .flow-welle, .flow-strich-licht')).toHaveCount(0, { timeout: 6000 });
  expect(errors).toEqual([]);
});

test('scenes: printing and reduced motion show the finished picture', async ({ page }) => {
  await open(page);
  const bar = page.locator('.st-balken i').first();
  await expect(bar).toHaveCSS('transform', 'matrix(0, 0, 0, 1, 0, 0)');
  await page.evaluate(() => dispatchEvent(new Event('beforeprint')));
  await expect(bar).toHaveCSS('transform', 'matrix(1, 0, 0, 1, 0, 0)');
  // Auch mitten im Zaehlen steht im Druck der echte Wert.
  await open(page);
  await page.locator('.st-messtafel').scrollIntoViewIfNeeded();
  await page.mouse.wheel(0, 500);
  const text = () => page.locator('.st-messtafel').textContent();
  await expect.poll(text, { intervals: [40] }).not.toMatch(/150.*22/);
  expect(await page.evaluate(() => { dispatchEvent(new Event('beforeprint')); return document.querySelector('.st-messtafel').textContent; })).toMatch(/150.*22/);
  await page.emulateMedia({ reducedMotion: 'reduce' });
  await open(page);
  await expect(bar).toHaveCSS('transform', 'matrix(1, 0, 0, 1, 0, 0)');
});
