const { test, expect } = require('@playwright/test');
const { execFileSync } = require('node:child_process');
const path = require('node:path');
const { buildSync } = require('esbuild');

const theme = path.resolve(__dirname, '../../blocksy-child');
const pageUrl = 'https://hasimuener.de/woocommerce-agentur-hannover/';
const prefix = '/wp-content/themes/blocksy-child/assets/';
const loader = prefix + 'js/shop-demo.js';

async function openShop(page, fail = false) {
  const requests = [];
  const html = execFileSync('php', [
    path.join(__dirname, 'render-page.php'), 'woocommerce', 'page-woocommerce-agentur-hannover.php',
    'assets/css/system.css,assets/css/domdar.css,assets/css/woocommerce-hannover.css',
  ], { encoding: 'utf8' });
  await page.route('**/*', route => {
    const { pathname } = new URL(route.request().url());
    if (route.request().url() === pageUrl) {
      return route.fulfill({ contentType: 'text/html; charset=utf-8', body: html + '<script src="' + loader + '?ver=fixture"></script>' });
    }
    if (!pathname.startsWith(prefix)) return route.abort();
    const file = pathname.slice(prefix.length);
    if (file.startsWith('shop-3d/')) requests.push(file);
    if (file === 'shop-3d/viewer.js') {
      if (fail) return route.abort();
      const bundle = buildSync({
        entryPoints: [path.resolve(__dirname, '../shop-viewer.mjs')],
        bundle: true, format: 'esm', minify: true, write: false,
      });
      return route.fulfill({ contentType: 'text/javascript', body: bundle.outputFiles[0].text });
    }
    return route.fulfill({ path: path.join(theme, 'assets', file) });
  });
  await page.goto(pageUrl);
  return requests;
}

test('shop keeps the photo switch if the optional viewer cannot load', async ({ page }) => {
  const requests = await openShop(page, true);
  expect(requests).toEqual([]);
  await page.locator('.shop-start').click();
  await expect(page.locator('.shop-status')).toContainText('Fotoansicht');
  await page.locator('.shop-demo input').check();
  await expect(page.locator('.shop-demo img').last()).toBeVisible();
  expect(requests).toEqual(['shop-3d/viewer.js']);
});

test('shop loads on demand, respects reduced motion and returns from the dialog', async ({ page }) => {
  await page.setViewportSize({ width: 360, height: 800 });
  await page.emulateMedia({ reducedMotion: 'reduce' });
  const requests = await openShop(page);
  expect(requests).toEqual([]);
  await page.locator('.shop-start').click();
  const viewer = page.locator('.shop-viewer');
  await expect(viewer).toBeVisible({ timeout: 15000 });
  expect(requests).toEqual(expect.arrayContaining(['shop-3d/Leuchte.glb', 'shop-3d/studio.hdr']));
  await expect(viewer.locator('.film')).toHaveText('Film starten');
  await viewer.locator('.assembly').click();
  await expect(viewer.locator('.assembly')).toHaveAttribute('aria-pressed', 'true');
  await viewer.locator('[aria-label="Tannengrün"]').click();
  await expect(viewer.locator('.names')).toContainText('Tannengrün');
  await viewer.locator('input').fill('85');
  await viewer.locator('.expand').click();
  await expect(page.locator('dialog[open]')).toBeVisible();
  await page.keyboard.press('Escape');
  await expect(viewer.locator('.expand')).toBeFocused();
  await viewer.locator('.photo').click();
  await expect(page.locator('.shop-start')).toBeFocused();
  await expect(page.locator('.shop-demo')).toBeVisible();
  expect(await page.evaluate(() => document.documentElement.scrollWidth)).toBe(360);
});
