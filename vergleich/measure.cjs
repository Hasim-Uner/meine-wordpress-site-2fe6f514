// Run from the repository root with its locked dependencies installed.
// node /path/to/measure.cjs <output-directory>
const fs = require('node:fs');
const path = require('node:path');
const assert = require('node:assert/strict');
const { execFileSync } = require('node:child_process');
const { chromium } = require(require.resolve('@playwright/test', { paths: [process.cwd()] }));
const out = path.resolve(process.argv[2]);
fs.mkdirSync(out, { recursive: true });
const html = execFileSync('php', ['scripts/tests/render-homepage.php'], { encoding: 'utf8' });
(async () => {
  const browser = await chromium.launch({ executablePath: process.env.PLAYWRIGHT_CHROMIUM_EXECUTABLE_PATH });
  const result = [];
  for (const [width, height] of [[320,740],[390,844],[768,1024],[1024,900],[1440,900]]) {
    const page = await browser.newPage({ viewport: { width, height }, reducedMotion: 'reduce' });
    await page.route('https://hasimuener.de/**', route => {
      const url = new URL(route.request().url());
      return url.pathname === '/' ? route.fulfill({ contentType: 'text/html', body: html })
        : route.fulfill({ path: path.resolve('blocksy-child', url.pathname.split('/blocksy-child/')[1]) });
    });
    await page.goto('https://hasimuener.de/');
    await page.evaluate(() => document.fonts.ready);
    await page.locator('#arbeiten-h').evaluate(e => e.scrollIntoView({block:'start', behavior:'instant'}));
    result.push(await page.evaluate(() => {
      const all = s => [...document.querySelectorAll(s)];
      const first = s => document.querySelector(s);
      const rect = s => first(s).getBoundingClientRect();
      const offer = first('#neubau .st-angebot__text');
      const probe = document.createElement('span');
      probe.style.cssText = 'display:block;width:1ch;position:absolute;visibility:hidden';
      offer.append(probe);
      const ch = offer.clientWidth / probe.getBoundingClientRect().width;
      probe.remove();
      return {
        width: innerWidth, height: innerHeight, gap: Math.round(rect('.st-messtafel').top - rect('#arbeiten-h').bottom),
        barsVisible: all('.st-vergleich').every(e => e.getBoundingClientRect().top >= 0 && e.getBoundingClientRect().bottom <= innerHeight),
        labelOverflow: Math.max(...all('.st-kennzahlen dt').map(e => e.scrollWidth-e.clientWidth)),
        cta: all('#neubau .st-angebot__wege .tun').map(e => Math.round(e.getBoundingClientRect().height)),
        textWidth: offer.clientWidth, textCh: +ch.toFixed(1), hero: Math.round(rect('#klick').height),
        h1: getComputedStyle(first('h1')).fontSize, overflow: document.documentElement.scrollWidth - innerWidth
      };
    }));
    for (const id of ['klick','angebote','arbeiten']) {
      const section = page.locator('#'+id);
      await section.evaluate(e => e.scrollIntoView({ block:'start', behavior:'instant' }));
      if (id === 'arbeiten') await page.locator('.st-messtafel').scrollIntoViewIfNeeded();
      await section.screenshot({style: '.leiste { visibility: hidden !important; }', path:path.join(out,id+'-'+width+'.png'), animations:'disabled'});
    }
    await page.close();
  }
  await browser.close();
  fs.writeFileSync(path.join(out,'metrics.json'), JSON.stringify(result,null,2));
  console.table(result);
  if (process.argv.includes('--verify')) {
    for (const row of result) {
      assert.equal(row.overflow, 0);
      if (row.width <= 390) {
        assert.equal(row.labelOverflow, 0);
        assert.ok(row.textWidth >= (row.width === 320 ? 280 : 350));
      }
      if (row.width === 390) {
        assert.ok(row.gap <= 260 && row.barsVisible && row.hero <= 1040);
      }
      if (row.width >= 1024) {
        assert.ok(row.textCh >= 36);
        assert.ok(row.cta.length === 3 && row.cta.every(height => height <= 48));
      }
    }
  }
})().catch(err=>{console.error(err);process.exit(1)});
