const { test, expect } = require('@playwright/test');
const fs = require('node:fs');
const path = require('node:path');
const { execFileSync } = require('node:child_process');

const theme = path.resolve(__dirname, '../../blocksy-child');
const renders = {};
const types = { '.css': 'text/css', '.js': 'text/javascript', '.woff2': 'font/woff2', '.webp': 'image/webp' };
async function open(page, { width = 1440, height = 900, assessment = false, search = '', referer, awaitFonts = true } = {}) {
  await page.setViewportSize({ width, height });
  const key = assessment ? 'on' : 'default';
  const html = renders[key] ??= execFileSync('php', [path.join(__dirname, 'render-homepage.php'), key], { encoding: 'utf8' });
  await page.route('https://hasimuener.de/**', route => {
    const url = new URL(route.request().url());
    const prefix = '/wp-content/themes/blocksy-child/';
    if (url.pathname.startsWith(prefix)) {
      const file = path.join(theme, url.pathname.slice(prefix.length));
      return fs.existsSync(file) ? route.fulfill({ path: file, contentType: types[path.extname(file)] || 'application/octet-stream' }) : route.fulfill({ status: 404 });
    }
    return route.fulfill({ contentType: 'text/html', body: html });
  });
  await page.goto('https://hasimuener.de/' + search, referer ? { referer } : {});
  // Firefox cannot settle the font Promise when JavaScript is disabled.
  // Native assertions wait for their DOM and actual stylesheet instead.
  if (awaitFonts) await page.evaluate(() => document.fonts.ready);
}
const sections = ['klick', 'strecke', 'angebote', 'arbeiten', 'pruefstand', 'ueber-mich', 'uebergabe', 'fragen', 'anfrage'];
const heroTitle = 'Websites, die vom ersten Klick bis zum Auftrag führen.';

test('homepage names the reading time only after ten seconds on the page', async ({ page }) => {
  await page.addInitScript(() => { const now = performance.now.bind(performance); performance.now = () => now() + 60000; });
  await open(page);
  await page.evaluate(() => window.scrollTo({ top: document.documentElement.scrollHeight, behavior: 'instant' }));
  await expect(page.locator('[data-st-ende-zeit]')).toHaveText(/^erreicht nach 01:\d{2}$/);
  await expect(page.locator('[data-st-ende-zeit]')).toBeVisible();
});

for (const width of [360, 768, 1024, 1440]) {
  test(`homepage ${width}: complete route, gutter, keyboard and proportional proof`, async ({ page }) => {
    const errors = [];
    page.on('pageerror', e => errors.push(e.message));
    await open(page, { width });
    await expect(page).toHaveTitle('WordPress Freelancer Hannover: Websites & Tracking | Haşim Üner');
    expect(await page.locator('[data-st-abschnitt]').evaluateAll(els => els.map(el => el.id))).toEqual(sections);
    expect(await page.locator('[data-st-abschnitt]').evaluateAll(els => els.map(el => el.dataset.stAbschnitt))).toEqual(sections.map((_, index) => String(index + 1).padStart(2, '0')));
    await expect(page.locator('#klick [data-track-category="lead_gen"]')).toHaveCount(1);
    await expect(page.locator('#klick .tun')).toHaveAttribute('href', 'https://hasimuener.de/kontakt/?type=project');
    await expect(page.locator('.st-hero__ctas .tun')).toHaveCount(1);
    await expect(page.locator('.st-hero__ctas .st-link')).toHaveText('Leistungsumfang & Preise ↓');
    await expect(page.locator('.st-hero__kopfzeile a')).toHaveCount(0);
    // The project result links to the full case and the preview opens its CRM example.
    await expect(page.locator('.st-hero__beleg')).toHaveCount(0);
    await expect(page.locator('#klick .st-belege li').first().locator('a')).toHaveAttribute('data-track-action', 'home_hero_case_proof');
    await expect(page.locator('#klick .st-belege li').first().locator('a')).toHaveAttribute('href', /^https:\/\/hasimuener\.de\/.+/);
    await expect(page.locator('[data-track-action="home_case_crm_demo"]')).toHaveAttribute('href', 'https://hasimuener.de/case-study-solar-leadgenerierung/#uebergabe');
    // Direct visit: no origin line at all.
    await expect(page.locator('.st-livegang__herkunft')).toHaveCount(0);
    // The assessment is off: no card after the offers, one entry at the close.
    await expect(page.locator('.st-erstcheck, .st-urlform')).toHaveCount(0);
    await expect(page.locator('#anfrage .st-einstieg')).toHaveCount(1);
    await expect(page.locator('.leiste .rechts > .tuer')).toHaveAttribute('data-door', 'projekt');
    await expect(page.locator('.fuss .register')).toHaveCount(0);
    await expect(page.locator('.fuss .verzeichnis')).toHaveCount(1);
    // The visit protocol is gone; the portrait stands in its place without lazy loading.
    await expect(page.locator('[data-st-protokoll], [data-st-etikett], [data-st-signal], #eignung')).toHaveCount(0);
    const portrait = page.locator('#klick .st-hero__meta img.st-hero__portrait');
    await expect(portrait).toHaveAttribute('src', /hasim-portrait-office-440x550\.webp$/);
    await expect(portrait).toHaveAttribute('fetchpriority', 'high');
    await expect(portrait).toHaveAttribute('width', '440');
    await expect(portrait).toHaveAttribute('height', '550');
    await expect(portrait).not.toHaveAttribute('loading', /.*/);
    expect(await portrait.getAttribute('alt')).toContain('Haşim Üner');
    await expect(page.locator('#anfrage img')).toHaveCount(0);
    // The three specialist routes remain reachable after the project proof.
    const ways = page.locator('#klick .st-hero__wege a');
    await expect(ways).toHaveText(['WordPress-Wartung →', 'Für Agenturen →', 'Solar & Wärmepumpe →']);
    expect(await ways.evaluateAll(els => els.map(el => el.dataset.trackAction))).toEqual(['home_door_maintenance', 'home_door_whitelabel', 'home_door_energy']);
    // One filled action: offers stay quiet, the project request leads.
    await expect(page.locator('#angebote .tun:not(.still)')).toHaveCount(0);
    await expect(page.locator('#angebote .st-angebot .tun.still')).toHaveCount(4);
    // The offer list is folded; its summary opens it. Shop and Anfragestrecke stay visible above.
    await expect(page.locator('#alle-preise')).not.toHaveAttribute('open', '');
    await expect(page.locator('[data-track-action="home_services_shop"]')).toHaveAttribute('href', 'https://hasimuener.de/woocommerce-agentur-hannover/');
    await expect(page.locator('[data-track-action="home_services_anfragestrecke"]')).toHaveAttribute('href', '#angebot-anfragestrecke');
    await page.locator('#alle-preise > summary').click();
    // Two starting points as tabs: new build active, existing website hidden but in the DOM.
    await expect(page.locator('#angebote [role="tablist"]')).toBeVisible();
    await expect(page.locator('#angebote [role="tab"]')).toHaveText(['Neu bauen', 'Bestehende übernehmen']);
    await expect(page.locator('#angebote [role="tab"][aria-selected="true"]')).toHaveText('Neu bauen');
    await expect(page.locator('#neubau')).toBeVisible();
    await expect(page.locator('#bestand')).toBeHidden();
    expect(await page.locator('#angebote [role="tab"]').evaluateAll(els => els.map(el => el.dataset.trackAction))).toEqual(['home_offers_tab_new', 'home_offers_tab_existing']);
    expect(await page.locator('#angebote [role="tab"]').first().evaluate(el => el.getBoundingClientRect().height)).toBeGreaterThanOrEqual(44);
    // Existing website: one line per service, name, canon price and sub page.
    await expect(page.locator('#angebote .st-angebotsliste li')).toHaveCount(6);
    await expect(page.locator('#angebote .st-angebotsliste li a[href^="https://hasimuener.de/"]')).toHaveCount(6);
    // Takeover leads the existing-site tab; the shop card and the work samples sit in the new-build tab.
    await expect(page.locator('#angebote .st-angebotsliste li').first()).toHaveAttribute('id', 'angebot-weiterentwicklung');
    await expect(page.locator('#angebot-shop [data-track-action="home_offer_shop"]')).toHaveAttribute('href', 'https://hasimuener.de/kontakt/?type=project&focus=woocommerce');
    await expect(page.locator('#angebot-shop [data-track-action="home_offer_shop_detail"]')).toHaveAttribute('href', 'https://hasimuener.de/woocommerce-agentur-hannover/');
    await expect(page.locator('#angebot-website [data-track-action="home_offer_website_samples"]')).toHaveAttribute('href', 'https://hasimuener.de/webdesign-hannover/');
    await expect(page.locator('#angebote .st-weiter')).toHaveCount(0);
    // Case: Solar businesses first into the Marktcheck, other trades to the request route.
    await expect(page.locator('#arbeiten [data-track-action="home_work_marktcheck"]')).toHaveAttribute('href', 'https://hasimuener.de/solar-waermepumpen-leadgenerierung/#marktcheck');
    await expect(page.locator('#arbeiten [data-track-action="home_work_anfragestrecke"]')).toHaveAttribute('href', '#angebot-anfragestrecke');
    await expect(page.locator('#arbeiten [data-track-action="home_work_anfragestrecke"]')).toContainText('Anfragestrecke für andere Branchen ab');
    await expect(page.locator('#anfrage .st-einstieg').first()).toHaveClass(/st-einstieg--haupt/);
    await expect(page.locator('#anfrage .st-einstieg--haupt .tun:not(.still)')).toHaveText('Projekt anfragen →');
    await expect(page.locator('h1')).toHaveCount(1);
    await expect(page.locator('#st-h1')).toHaveText(heroTitle);
    await expect(page.locator('#klick .st-belege li')).toHaveCount(2);
    const caseProof = page.locator('#klick .st-belege li').first().locator('a');
    await expect(caseProof).toContainText('−85%');
    await expect(caseProof).toContainText('22\u00a0€');
    await expect(caseProof).toContainText('150\u00a0€');
    await expect(caseProof.locator('.st-belege__pfeil')).toHaveCount(1);
    const shopProof = page.locator('#klick .st-belege li').nth(1).locator('a');
    await expect(shopProof).toHaveAttribute('data-track-action', 'home_hero_shop_proof');
    await expect(shopProof).toHaveAttribute('href', 'https://hasimuener.de/referenzen/#eigener-shop');
    await expect(shopProof).toContainText('−69%');
    await expect(shopProof).toContainText('84\u00a0€');
    await expect(shopProof).toContainText('26\u00a0€');
    await expect(shopProof).toContainText('120\u00a0€');
    await expect(shopProof.locator('.st-belege__pfeil')).toHaveCount(1);
    await expect(page.locator('#klick .st-hero__person a')).toHaveAttribute('data-track-action', 'home_about');
    await expect(page.locator('#klick .st-hero__besitz')).toHaveText('Code, Zugänge und Hosting bleiben in Ihrer Hand.');
    // The own shop backs the order side of the case, with its source note.
    await expect(page.locator('#arbeiten .st-shopbeleg dl > div')).toHaveCount(2);
    await expect(page.locator('#arbeiten .st-shopbeleg__quelle')).toContainText('Mehrere Änderungen liefen gleichzeitig');
    await expect(page.locator('[data-track-action="home_takeover_intro"]')).toHaveAttribute('href', 'https://hasimuener.de/wordpress-website-uebernehmen/');
    await expect(page.locator('[data-track-action="home_own_shop"]')).toHaveAttribute('href', 'https://hasimuener.de/referenzen/#eigener-shop');
    const about = page.locator('#ueber-mich');
    await expect(about.getByRole('heading', { level: 2 })).toHaveText('Ich habe Anfragen selbst zurückgerufen und einen eigenen Shop geführt.');
    await expect(about.getByRole('link', { name: 'Woher dieser Blick kommt' })).toHaveAttribute('href', 'https://hasimuener.de/hasim-uener/');
    const proof = page.locator('#pruefstand.tafel');
    await expect(proof.locator('.st-pruefungen li')).toHaveCount(2);
    await expect(proof.getByRole('link', { name: /^Jetzt messen/ })).toHaveAttribute('href', 'https://pagespeed.web.dev/analysis?url=https%3A%2F%2Fhasimuener.de%2F');
    await expect(proof.getByRole('link', { name: /^Ansehen/ })).toHaveAttribute('href', 'https://github.com/Hasim-Uner/meine-wordpress-site-2fe6f514/commits/main/');
    await expect(page.locator('.st-livegang, a[href="#livegang-protokoll"]')).toHaveCount(0);
    expect(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth)).toBe(true);
    const overflow = await page.locator('[data-st-final] *').evaluateAll(els => els.filter(el => {
      const r = el.getBoundingClientRect();
      return r.width > 0 && r.right > innerWidth + 1;
    }).map(el => el.className));
    expect(overflow).toEqual([]);
    expect(await page.locator('#strecke').evaluate(el => {
      const rail = el.querySelector('.st-rail').getBoundingClientRect();
      return rail.left < el.querySelector('.st-inhalt').getBoundingClientRect().left;
    })).toBe(true);
    const summaries = page.locator('#angebot-funnel summary');
    await summaries.nth(2).focus();
    await page.keyboard.press('Enter');
    await expect(page.locator('#angebot-funnel details[open]')).toHaveCount(1);
    await expect(page.locator('#angebot-funnel details').nth(2)).toHaveAttribute('open', '');
    expect(await summaries.nth(2).evaluate(el => getComputedStyle(el).outlineStyle)).not.toBe('none');
    await page.locator('[data-st-messtafel]').scrollIntoViewIfNeeded();
    await expect(page.locator('[data-st-messtafel]')).toHaveAttribute('data-st-gesehen', '');
    const ratios = await page.locator('.st-balken i').evaluateAll(els => els.map(el => Number(getComputedStyle(el).getPropertyValue('--st-anteil'))));
    const values = await page.locator('.st-vergleich strong').allTextContents();
    const numeric = value => Number(value.replace(/[^\d,]/g, '').replace(',', '.'));
    expect(ratios[1]).toBeCloseTo(numeric(values[1]) / numeric(values[0]));
    await page.evaluate(() => window.scrollTo(0, document.documentElement.scrollHeight));
    await expect(page.locator('.st-rail__punkt.st-erreicht')).toHaveCount(sections.length);
    // Direkt ans Ende gesprungen: keine Uhr mit 00:00.
    await expect(page.locator('[data-st-ende-zeit]')).toBeHidden();
    await expect(page.locator('#station-seite-detail [data-st-lcp-kopie]')).toHaveText(/^\d+,\d{2} s$/);
    await expect.poll(() => portrait.evaluate(el => el.naturalWidth)).toBeGreaterThan(0);
    expect(errors).toEqual([]);
    if (width === 360 || width === 1440) {
      await page.evaluate(() => window.scrollTo({ top: 0, behavior: 'instant' }));
      await page.screenshot({ path: test.info().outputPath(`homepage-entry-${width}.png`) });
      await page.locator('#anfrage').scrollIntoViewIfNeeded();
      await page.screenshot({ path: test.info().outputPath(`homepage-close-${width}.png`) });
    }
  });

  test(`homepage ${width}: no JavaScript, native stations and full proof`, async ({ browser }) => {
    const context = await browser.newContext({ javaScriptEnabled: false });
    const page = await context.newPage();
    await open(page, { width, awaitFonts: false });
    await expect(page.locator('[data-st-titel]')).toHaveCSS('container-type', 'inline-size');
    await expect(page.getByRole('heading', { level: 1 })).toHaveAccessibleName(heroTitle);
    await expect(page.locator('#klick .st-hero__portrait')).toBeVisible();
    await expect(page.locator('.st-hero__wege a')).toHaveCount(3);
    // Without JavaScript: no origin line, no tab bar, both starting points stacked.
    await expect(page.locator('.st-livegang__herkunft')).toHaveCount(0);
    await page.locator('#alle-preise > summary').click();
    await expect(page.locator('#angebote [role="tablist"]')).toBeHidden();
    await expect(page.locator('#neubau')).toBeVisible();
    await expect(page.locator('#bestand')).toBeVisible();
    await page.locator('#angebot-funnel summary').nth(3).click();
    await expect(page.locator('#angebot-funnel details').nth(3)).toHaveAttribute('open', '');
    await expect(page.locator('#angebot-funnel details[open]')).toHaveCount(1);
    expect(await page.locator('.st-balken i').last().evaluate(el => new DOMMatrix(getComputedStyle(el).transform).a)).toBeGreaterThan(0);
    expect(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth)).toBe(true);
    await context.close();
  });
}

test('homepage: offer tabs follow WAI-ARIA keys and open from an anchor', async ({ page }) => {
  await open(page, { search: '#angebot-tracking' });
  await expect(page.locator('#angebote [role="tab"][aria-selected="true"]')).toHaveText('Bestehende übernehmen');
  await expect(page.locator('#bestand')).toBeVisible();
  await expect(page.locator('#neubau')).toBeHidden();
  await expect(page.locator('#bestand')).toHaveAttribute('role', 'tabpanel');
  await expect(page.locator('#bestand')).toHaveAttribute('aria-labelledby', 'angebote-tab-bestand');
  const tabs = page.locator('#angebote [role="tab"]');
  await tabs.nth(1).focus();
  await page.keyboard.press('ArrowRight');
  await expect(tabs.nth(0)).toBeFocused();
  await expect(tabs.nth(0)).toHaveAttribute('aria-selected', 'true');
  await expect(tabs.nth(1)).toHaveAttribute('tabindex', '-1');
  await expect(page.locator('#neubau')).toBeVisible();
  expect(await tabs.nth(0).evaluate(el => getComputedStyle(el).outlineStyle)).not.toBe('none');
  await page.keyboard.press('End');
  await expect(tabs.nth(1)).toBeFocused();
  await expect(page.locator('#bestand')).toBeVisible();
  await page.screenshot({ path: path.resolve(__dirname, '../../.build/home-tabs-bestand.png') });
  await page.locator('[data-track-action="home_existing_anfragestrecke"]').click();
  await expect(page.locator('#angebot-anfragestrecke')).toBeInViewport();
  await expect(tabs.nth(0)).toHaveAttribute('aria-selected', 'true');
});

test('homepage: a link to an offer opens the folded list', async ({ page }) => {
  await open(page);
  await expect(page.locator('#angebot-anfragestrecke')).toBeHidden();
  await page.locator('[data-track-action="home_services_anfragestrecke"]').click();
  await expect(page.locator('#alle-preise')).toHaveAttribute('open', '');
  await expect(page.locator('#angebot-anfragestrecke')).toBeInViewport();
});

test('homepage: without the assessment there is project routing at every remaining entry', async ({ page }) => {
  await open(page);
  await expect(page.locator('a[href*="focus=ersteinschaetzung"]')).toHaveCount(0);
  await expect(page.locator('.leiste .rechts > .tuer')).toHaveAttribute('data-door', 'projekt');
  await expect(page.locator('#klick [data-track-category="lead_gen"]')).toHaveText('Projekt anfragen →');
  await expect(page.locator('#arbeiten [data-track-category="lead_gen"]')).toHaveText('Projekt anfragen →');
  await expect(page.locator('#angebote .st-erstcheck')).toHaveCount(0);
  await expect(page.locator('#anfrage .st-einstieg')).toHaveCount(1);
  expect(await page.locator('#main').innerText()).not.toMatch(/Ersteinschätzung|drei Befunde/i);
});

// The switch in the canon stays as the way back.
for (const width of [360, 768, 1024, 1440]) {
  test(`homepage ${width}: switched back on, the assessment stands quietly beside the project request`, async ({ page }) => {
    await open(page, { width, assessment: true });
    await expect(page.locator('#klick .tun')).toHaveAttribute('href', 'https://hasimuener.de/kontakt/?type=project');
    await expect(page.locator('.leiste .rechts > .tuer')).toHaveAttribute('data-door', 'projekt');
    await expect(page.locator('#angebote .st-erstcheck')).toContainText('Drei Befunde');
    await expect(page.locator('#angebote .st-erstcheck form')).toHaveAttribute('action', 'https://hasimuener.de/kontakt/');
    await expect(page.locator('#angebote .st-erstcheck input[name="focus"]')).toHaveValue('ersteinschaetzung');
    await expect(page.locator('#angebote .st-erstcheck input[name="url"]')).toHaveAttribute('inputmode', 'url');
    await expect(page.locator('#angebote .tun:not(.still)')).toHaveCount(0);
    await expect(page.locator('#arbeiten a[href*="focus=ersteinschaetzung"]')).toHaveCount(1);
    await expect(page.locator('#anfrage .st-einstieg')).toHaveCount(2);
    await expect(page.locator('#anfrage .st-einstieg').first()).toHaveClass(/st-einstieg--haupt/);
    await expect(page.locator('#anfrage .st-einstieg--haupt .tun:not(.still)')).toHaveText('Projekt anfragen →');
    expect(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth)).toBe(true);
  });
}

test('homepage: reached line and static bars under reduced motion', async ({ page }) => {
  await page.emulateMedia({ reducedMotion: 'reduce' });
  await open(page, { width: 360 });
  expect(await page.locator('.st-balken i').last().evaluate(el => getComputedStyle(el).transitionDuration)).toBe('0s');
  expect(await page.locator('.st-balken i').last().evaluate(el => new DOMMatrix(getComputedStyle(el).transform).a)).toBeGreaterThan(0);
  await page.evaluate(() => window.scrollTo(0, document.documentElement.scrollHeight));
  await expect(page.locator('.st-rail__punkt.st-erreicht')).toHaveCount(sections.length);
  expect(await page.locator('[data-st-fuellung]').last().evaluate(el => getComputedStyle(el).display)).not.toBe('none');
});

test('homepage: FAQ schema and retained anchors', async ({ page }) => {
  await open(page);
  const visible = await page.locator('#fragen details').evaluateAll(els => els.map(el => ({ q: el.querySelector('summary').textContent, a: el.querySelector('.antwort').textContent })));
  const schema = await page.locator('#fragen script[type="application/ld+json"]').textContent();
  expect(JSON.parse(schema).mainEntity.map(entry => ({ q: entry.name, a: entry.acceptedAnswer.text }))).toEqual(visible);
  expect(visible.length).toBe(7);
  expect(visible.map(entry => entry.q).join(' ')).not.toContain('Protokoll');
  const fragments = await page.locator('a[href^="#"]:not([href="#"])').evaluateAll(links => [...new Set(links.map(link => link.hash.slice(1)))]);
  for (const id of new Set([...fragments, 'ueber-mich', 'pruefstand', 'angebot-funnel', 'systemprojekt', 'arbeiten', 'referenzen', 'kontakt', 'angebot-website', 'angebot-landingpage', 'angebot-anfragestrecke', 'angebot-conversion', 'angebot-tracking', 'angebot-weiterentwicklung'])) {
    await expect(page.locator(`[id="${id}"]`)).toHaveCount(1);
  }
});

// First screen: price, headline and the main action.
for (const [width, height] of [[320, 740], [390, 844], [768, 900], [1100, 900], [1280, 800], [1440, 900], [1920, 1080]]) {
  test(`homepage hero ${width}x${height}: geometry and first screen`, async ({ page }) => {
    const errors = [];
    page.on('pageerror', error => errors.push(error.message));
    await open(page, { width, height });
    await expect(page.locator('.leiste')).toHaveClass(/st-messkopf.*tafel/);
    await expect(page.locator('#klick .st-seitennav')).toHaveCount(0);
    const geometry = await page.locator('#klick').evaluate(hero => {
      const rect = selector => hero.querySelector(selector).getBoundingClientRect();
      const probe = document.createElement('span');
      probe.style.cssText = 'position: absolute; visibility: hidden; font-size: var(--grad-h1)';
      hero.append(probe);
      const displaySize = parseFloat(getComputedStyle(probe).fontSize);
      probe.remove();
      return {
        displaySize,
        firstScreen: ['.st-hero__kopfzeile', '.st-hero__h1', '.tun'].every(selector => rect(selector).top >= 0 && rect(selector).bottom <= innerHeight),
        waysBelowActions: rect('.st-hero__wege').top >= rect('.st-hero__ctas').bottom,
        proofBeforePortrait: rect('.st-belege').bottom <= rect('.st-hero__portrait').top,
        proofOnScreen: rect('.st-belege li:first-child a').bottom <= innerHeight,
        portraitBesideH1: rect('.st-hero__portrait').left >= Math.max(...Array.from(hero.querySelectorAll('h1 .st-messwort')).map(el => el.getBoundingClientRect().right)) && rect('.st-hero__portrait').top < rect('.st-hero__h1').bottom,
        portraitOnScreen: rect('.st-hero__portrait').bottom <= innerHeight,
        nameOnScreen: rect('.st-hero__name').bottom <= innerHeight,
        h1Size: parseFloat(getComputedStyle(hero.querySelector('h1')).fontSize),
        overflow: document.documentElement.scrollWidth > innerWidth,
        lines: Array.from(hero.querySelectorAll('h1 .st-messzeile')).map(line => line.offsetHeight),
        clipped: Array.from(hero.querySelectorAll('h1 .st-messzeile')).some(line => line.scrollWidth > line.clientWidth + 1),
      };
    });
    expect(geometry.overflow).toBe(false);
    expect(geometry.waysBelowActions).toBe(true);
    // From 1100 px the portrait fills the space beside the H1; on tablets the project proof comes first,
    // below 768 px the compact person card.
    if (width >= 1100) {
      expect(geometry.portraitBesideH1).toBe(true);
      if (height >= 800) expect(geometry.portraitOnScreen).toBe(true);
    } else {
      expect(geometry.proofBeforePortrait).toBe(width >= 768);
      if (width === 390) expect([geometry.portraitOnScreen, geometry.nameOnScreen, geometry.proofOnScreen]).toEqual([true, true, true]);
    }
    expect(geometry.clipped).toBe(false);
    expect(geometry.lines).toHaveLength(3);
    expect(Math.max(...geometry.lines) - Math.min(...geometry.lines)).toBeLessThan(2);
    if (width === 1280 || width === 1440) expect(geometry.firstScreen).toBe(true);
    expect(geometry.h1Size).toBe(geometry.displaySize);
    await page.screenshot({ path: test.info().outputPath(`startseite-hero-${width}.png`), animations: 'disabled' });
    if (width === 390 || width === 1440) {
      const style = '.leiste { visibility: hidden; }';
      await page.locator('#ueber-mich').screenshot({ path: test.info().outputPath(`startseite-ueber-mich-${width}.png`), style });
      await page.locator('#pruefstand').screenshot({ path: test.info().outputPath(`startseite-pruefstand-${width}.png`), style });
    }
    expect(errors).toEqual([]);
  });
}

test('homepage: reduced motion and navigation fallback show the measured load time', async ({ page }) => {
  await page.emulateMedia({ reducedMotion: 'reduce' });
  await page.addInitScript(() => { window.PerformanceObserver = undefined; });
  await open(page);
  await page.locator('#station-seite').click();
  await expect(page.locator('#station-seite-detail [data-st-lcp-kopie]')).toHaveText(/^\d+,\d{2} s$/);
  await expect(page.locator('#station-seite-detail [data-st-lcp-kopie]')).toBeVisible();
  expect(await page.locator('#st-h1 .st-messwort').first().evaluate(el => getComputedStyle(el).transform)).toBe('none');
});


test('homepage instrument: a direct station fragment opens its native panel', async ({ page }) => {
  const errors = [];
  page.on('pageerror', error => errors.push(error.message));
  await open(page, { search: '#station-crm' });
  await expect(page.locator('#station-crm').locator('..')).toHaveAttribute('open', '');
  await expect(page.locator('#angebot-funnel details[open]')).toHaveCount(1);
  await expect(page.locator('#angebot-funnel .st-station__teaser')).toHaveText([
    'Sie werden gefunden, nur nicht von Kunden.',
    'Das Angebot steht zu weit unten.',
    'Ein Interessent hat geschrieben, und Ihr Vertrieb weiß nichts davon.',
    'Sie zahlen für Werbung und wissen nicht, welche Kunden bringt.',
    'Ihr Vertrieb ruft zurück, ohne zu wissen, woher der Kunde kommt.',
    'Niemand weiß, welche Anfrage zum Auftrag wurde.',
  ]);
  expect(errors).toEqual([]);
});

for (const width of [390, 1440]) {
  test(`homepage film ${width}: loads on demand, swaps in place and keeps the tracking click`, async ({ page }) => {
    const errors = [];
    const media = [];
    page.on('pageerror', error => errors.push(error.message));
    page.on('request', request => { if (/\.(mp4|vtt)$/.test(request.url())) media.push(request.url()); });
    await open(page, { width });
    const figure = page.locator('#strecke .st-film');
    const start = figure.getByRole('link', { name: 'Film ansehen 2 Minuten, mit Untertiteln' });
    await start.scrollIntoViewIfNeeded();
    await expect(start).toHaveAttribute('href', /\/assets\/video\/startseite\/erklaervideo-berger\.mp4$/);
    await expect.poll(() => start.locator('img').evaluate(img => img.complete && img.naturalWidth > 0)).toBe(true);
    expect(media).toEqual([]);
    const before = await start.boundingBox();
    const caption = await figure.locator('figcaption').boundingBox();
    const button = await start.locator('.st-film__knopf').boundingBox();
    expect(button.height).toBeGreaterThanOrEqual(44);
    // The button stays clear of the seated man in the middle of the still.
    if (width >= 768) expect(button.x + button.width).toBeLessThan(before.x + before.width * 0.45);
    else expect(button.y).toBeGreaterThanOrEqual(before.y + before.width * 9 / 16 - 1);

    await page.evaluate(() => {
      window.filmClicks = [];
      document.addEventListener('click', event => {
        const link = event.target.closest('#strecke [data-track-action]');
        window.filmClicks.push(link && link.dataset.trackAction);
        // Ctrl-click has to stay native; keep the test on this page.
        if (event.ctrlKey) { window.filmNative = !event.defaultPrevented; event.preventDefault(); }
      });
    });
    await start.click({ modifiers: ['Control'] });
    expect(await page.evaluate(() => window.filmNative)).toBe(true);
    await expect(figure.locator('video')).toHaveCount(0);

    await start.focus();
    await page.keyboard.press('Enter');
    const video = figure.locator('video');
    await expect(video).toBeFocused();
    await expect(start).toHaveCount(0);
    expect(await page.evaluate(() => window.filmClicks)).toEqual(['home_video_play', 'home_video_play']);
    expect(await video.evaluate(el => [el.controls, el.playsInline, el.textTracks[0].kind, el.textTracks[0].language, el.textTracks[0].label, el.textTracks[0].mode])).toEqual([true, true, 'captions', 'de', 'Deutsch', 'showing']);
    const after = await video.boundingBox();
    for (const side of ['x', 'y', 'width', 'height']) expect(Math.abs(after[side] - before[side])).toBeLessThan(1);
    expect(Math.abs((await figure.locator('figcaption').boundingBox()).y - caption.y)).toBeLessThan(1);
    expect(await page.evaluate(() => document.documentElement.scrollWidth > innerWidth)).toBe(false);
    await expect.poll(() => media.some(url => url.endsWith('.mp4'))).toBe(true);
    expect(errors).toEqual([]);
  });
}
