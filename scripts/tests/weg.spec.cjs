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
  const after = render('/wordpress-agentur-hannover/', '2027-01-04');
  expect(after).toContain('hu-flow');
  expect(after).toContain('weg-saite.js');
  expect(render('/ga4-tracking-setup/')).not.toContain('weg-saite.js');
});
