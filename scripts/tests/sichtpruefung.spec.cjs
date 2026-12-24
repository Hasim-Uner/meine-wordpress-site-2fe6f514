const { test, expect } = require('@playwright/test');
const fs = require('node:fs');
const path = require('node:path');
const { execFileSync } = require('node:child_process');
const sichtpruefung = require('./sichtpruefung.cjs');

const theme = path.resolve(__dirname, '../../blocksy-child');
const types = { '.css': 'text/css', '.js': 'text/javascript', '.woff2': 'font/woff2', '.webp': 'image/webp', '.png': 'image/png', '.svg': 'image/svg+xml' };
const artikelCss = ['design-system', 'system', 'single', 'single-editorial', 'editorial-bausteine', 'article-reader-body', 'article-reader-toc', 'single-reader-unified']
  .map(s => `assets/css/${s}.css`).join(',');
const seiten = {
  startseite: ['render-homepage.php', 'on'],
  whitelabel: ['render-whitelabel.php'],
  blog: ['render-blog-entry.php', 'home'],
  artikel: ['render-article.php', 'technisches-seo-performance-fundament', `${artikelCss},assets/css/seo-cornerstone.css`],
};
const html = {};

async function open(page, seite, width) {
  await page.setViewportSize({ width, height: 900 });
  await page.emulateMedia({ reducedMotion: 'reduce' });
  const [skript, ...argumente] = seiten[seite];
  html[seite] ??= execFileSync('php', [path.join(__dirname, skript), ...argumente], { encoding: 'utf8' });
  await page.route('https://hasimuener.de/**', route => {
    const url = new URL(route.request().url());
    const prefix = '/wp-content/themes/blocksy-child/';
    if (url.pathname.startsWith(prefix)) {
      const file = path.join(theme, url.pathname.slice(prefix.length));
      return fs.existsSync(file) ? route.fulfill({ path: file, contentType: types[path.extname(file)] || 'application/octet-stream' }) : route.fulfill({ status: 404 });
    }
    return route.request().isNavigationRequest() ? route.fulfill({ contentType: 'text/html', body: html[seite] }) : route.fulfill({ status: 404 });
  });
  await page.goto(`https://hasimuener.de/${seite === 'startseite' ? '' : `${seite}/`}`);
  await page.evaluate(() => document.fonts.ready);
}

for (const seite of Object.keys(seiten)) {
  for (const width of [390, 768, 1024, 1440]) {
    test(`sichtprüfung ${seite} ${width}: lesbarer Text, nichts ragt aus seiner Karte`, async ({ page }) => {
      await open(page, seite, width);
      if (seite === 'artikel') {
        // Artikel aus der Datenbank nutzen nackte <details> und das alte Dunkel-Theme.
        await page.evaluate(() => {
          document.documentElement.dataset.theme = document.documentElement.dataset.nxTheme = 'dark';
          document.querySelector('.nexus-article-content').insertAdjacentHTML('beforeend',
            '<details><summary>Frage aus der Datenbank</summary><p>Antwort mit <strong>Betonung</strong>.</p></details>');
        });
      }
      // Die Auswahl im Formular blendet erst das Skript ein, das hier nicht läuft.
      if (seite === 'whitelabel') await page.locator('[data-wl-intent]').evaluate(el => { el.hidden = false; });
      expect(await page.evaluate(sichtpruefung)).toEqual([]);
    });
  }
}

test('sichtprüfung erkennt hellen Text auf hellem Grund und eine überstehende Auswahl', async ({ page }) => {
  await page.setContent(`<main style="background:#fff"><p style="color:#e7e6e4">Kaum lesbar</p>
    <form style="width:300px;border:1px solid #000;display:flex"><label style="flex:none;width:200px;height:44px;border:1px solid #000">Eins</label>
    <label style="flex:none;width:200px;height:51px;border:1px solid #000">Zwei</label></form></main>`);
  const befunde = (await page.evaluate(sichtpruefung)).join('\n');
  expect(befunde).toMatch(/Kontrast 1\.\d+: p „Kaum lesbar“/);
  expect(befunde).toMatch(/Ragt \d+ px über den Innenraum der Karte: label aus form „Zwei“/);
  expect(befunde).toMatch(/Karten nebeneinander \d+ px ungleich hoch: form/);
});
