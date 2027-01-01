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
  startseite: ['render-homepage.php'],
  whitelabel: ['render-whitelabel.php'],
  blog: ['render-blog-entry.php', 'home'],
  artikel: ['render-article.php', 'technisches-seo-performance-fundament', `${artikelCss},assets/css/seo-cornerstone.css`],
  fuss: ['render-navigation.php', 'imprint'],
  'fuss-bisher': ['render-navigation.php', 'agentur_local'],
  impressum: ['render-legal.php', 'impressum'],
  datenschutz: ['render-legal.php', 'datenschutz'],
};
const html = {};
// Rechtsseiten kommen ohne Kopf aus der Vorlage.
const rechtsseite = inhalt => `<!doctype html><html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  ${['system', 'legal-pages'].map(s => `<link rel="stylesheet" href="/wp-content/themes/blocksy-child/assets/css/${s}.css">`).join('')}
  <script src="/wp-content/themes/blocksy-child/assets/js/legal-pages.js" defer></script></head><body>${inhalt}</body></html>`;

async function open(page, seite, width) {
  await page.setViewportSize({ width, height: 900 });
  await page.emulateMedia({ reducedMotion: 'reduce' });
  const [skript, ...argumente] = seiten[seite];
  if (!html[seite]) {
    const inhalt = execFileSync('php', [path.join(__dirname, skript), ...argumente], { encoding: 'utf8' });
    html[seite] = skript === 'render-legal.php' ? rechtsseite(inhalt) : inhalt;
  }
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
        // Artikel aus der Datenbank nutzen schlichte <details> und das alte Dunkel-Theme.
        await page.evaluate(() => {
          document.documentElement.dataset.theme = document.documentElement.dataset.nxTheme = 'dark';
          document.querySelector('.nexus-article-content').insertAdjacentHTML('beforeend',
            '<details name="liste"><summary>Frage aus der Datenbank</summary><p>Antwort mit <strong>Betonung</strong>.</p></details>');
        });
      }
      // Auch mit reduzierter Bewegung laufen Farbwechsel 0,01 ms je Ebene. Erst die fertigen Farben messen.
      await page.waitForFunction(() => !document.getAnimations().some(a => a instanceof CSSTransition));
      expect(await page.evaluate(sichtpruefung)).toEqual([]);
    });
  }
}

for (const width of [390, 1440]) {
  test(`fragenliste ${width}: nur eine Antwort offen, die gewählte Frage bleibt an ihrer Stelle`, async ({ page }) => {
    const absatz = '<p>Eine längere Antwort, damit beim Schließen Höhe verloren geht.</p>'.repeat(8);
    const frage = n => `<details><summary>Frage ${n}</summary>${absatz}</details>`;
    await page.setViewportSize({ width, height: 844 });
    await page.setContent(`<main><p style="height:900px">Text</p>${frage(1)}${frage(2)}${frage(3)}<h2>Zweite Liste</h2>${frage(4)}${frage(5)}
      <form>${frage(6)}${frage(7)}</form><p style="height:1600px">Text</p></main>`);
    await page.addScriptTag({ path: path.join(theme, 'assets/js/nexus-core.js') });
    const offen = () => page.locator('details[open] > summary').allTextContents();

    await page.getByText('Frage 1').click();
    const zweite = page.getByText('Frage 2');
    await zweite.evaluate(el => window.scrollBy(0, el.getBoundingClientRect().top - 400));
    await zweite.focus();
    await page.keyboard.press('Enter');
    await expect.poll(offen).toEqual(['Frage 2']);
    await page.waitForTimeout(300);
    expect(Math.abs(await zweite.evaluate(el => el.getBoundingClientRect().top) - 400)).toBeLessThan(2);
    await expect(zweite).toBeFocused();

    // Listen sind unabhängig, optionale Formularfelder bleiben unberührt.
    for (const n of [4, 6, 7]) await page.getByText(`Frage ${n}`).click();
    expect(await offen()).toEqual(['Frage 2', 'Frage 4', 'Frage 6', 'Frage 7']);
  });
}

test('sichtprüfung erkennt hellen Text auf hellem Grund und eine überstehende Auswahl', async ({ page }) => {
  await page.setContent(`<main style="background:#fff"><p style="color:#e7e6e4">Kaum lesbar</p>
    <form style="width:300px;border:1px solid #000;display:flex"><label style="flex:none;width:200px;height:44px;border:1px solid #000">Eins</label>
    <label style="flex:none;width:200px;height:51px;border:1px solid #000">Zwei</label></form></main>`);
  await page.locator('main').evaluate(el => el.insertAdjacentHTML('beforeend', '<section><b>02</b><h2>2. Kontakt</h2></section><h2>3. Einzelne Nummer</h2><details><summary>A</summary></details><details><summary>B</summary></details>'));
  const befunde = (await page.evaluate(sichtpruefung)).join('\n');
  expect(befunde).toMatch(/Nummer doppelt: h2 „2\. Kontakt“/);
  expect(befunde).not.toMatch(/Einzelne Nummer/);
  expect(befunde).toMatch(/Mehrere Antworten bleiben offen: „A“/);
  expect(befunde).toMatch(/Kontrast 1\.\d+: p „Kaum lesbar“/);
  expect(befunde).toMatch(/Ragt \d+ px über den Innenraum der Karte: label aus form „Zwei“/);
  expect(befunde).toMatch(/Karten nebeneinander \d+ px ungleich hoch: form/);
});
