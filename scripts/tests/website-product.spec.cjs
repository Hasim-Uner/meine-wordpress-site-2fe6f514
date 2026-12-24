const { test, expect } = require('@playwright/test');
const path = require('node:path');
const fs = require('node:fs');
const { execFileSync } = require('node:child_process');

const theme = path.resolve(__dirname, '../../blocksy-child');
const render = () => execFileSync('php', [path.join(__dirname, 'render-website.php')], { encoding: 'utf8' });
const euro = n => n.toLocaleString('de-DE') + ' €';
const workingDays = n => n.toLocaleString('de-DE') + (n === 1 ? ' Werktag' : ' Werktage');
const canonicalQuotes = cases => JSON.parse(execFileSync('php', [path.join(__dirname, 'quote-website-fixture.php')], {
  input: JSON.stringify(cases),
  encoding: 'utf8',
}));
const types = { '.css':'text/css', '.js':'text/javascript', '.woff2':'font/woff2', '.webp':'image/webp' };

async function open(page, width = 1440, extensions = true, waitForFonts = true) {
  await page.setViewportSize({ width, height: 900 });
  await page.route('https://hasimuener.de/**', route => {
    const url = new URL(route.request().url());
    const prefix = '/wp-content/themes/blocksy-child/';
    if (url.pathname.startsWith(prefix)) {
      const file = path.join(theme, url.pathname.slice(prefix.length));
      return fs.existsSync(file)
        ? route.fulfill({ path:file, contentType:types[path.extname(file)] || 'application/octet-stream' })
        : route.fulfill({ status:404 });
    }
    return route.fulfill({ contentType:'text/html', body:render() });
  });
  await page.goto('https://hasimuener.de/wordpress-website-erstellen-lassen/');
  if (waitForFonts) await page.evaluate(() => document.fonts.ready);
  if (extensions && await page.locator('.aw-extras-panel').isVisible()) {
    await page.locator('.aw-extras-panel summary').click();
  }
}

async function choosePreset(page, pages) {
  await page.locator(`[data-website-scenario="${pages}"]`).click();
}

async function setComposition(page, { standard = 0, sales = 0 }) {
  await choosePreset(page, 1);
  for (let i = 0; i < standard; i++) await page.locator('#standard-plus').click();
  for (let i = 0; i < sales; i++) await page.locator('#sales-plus').click();
}

for (const width of [320, 360, 768, 1440]) {
  test(`request website ${width}: responsive calculator and product proof`, async ({ page }) => {
    const errors = [];
    page.on('pageerror', error => errors.push(error.message));
    await open(page, width);

    await expect(page).toHaveTitle('WordPress-Website erstellen lassen ab ' + euro(1900) + ' | Haşim Üner');
    await expect(page.locator('meta[name="description"]')).toHaveAttribute('content', /technisches SEO, geprüfte Anfrage-Strecke und Daten-Cockpit inklusive/);
    await expect(page.locator('h1')).toHaveCount(1);
    expect(await page.locator('.anfrage-website > section').evaluateAll(els => els.map(el => el.id)))
      .toEqual(['hero','unterschied','beleg','angebot','zeit','fragen','anfrage']);

    expect(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth)).toBe(true);
    const overflow = await page.locator('.anfrage-website *').evaluateAll(els => els.filter(el => {
      const rect = el.getBoundingClientRect();
      return rect.width > 0 && rect.right > innerWidth + 1;
    }).map(el => el.className));
    expect(overflow).toEqual([]);

    const references = page.locator('#beleg .aw-projekt');
    await expect(references).toHaveCount(1);
    await expect(references.nth(0)).toContainText('E3 New Energy');
    await expect(page.locator('#qualitaet, #durch, #m-anfragen, #m-klassisch')).toHaveCount(0);
    await expect(page.locator('.aw-kapitel')).toHaveCount(0);
    await expect(page.locator('[data-offer-nav] .rechts nav a')).toHaveCount(5);
    await expect(page.locator('.aw-produktkarte')).toBeVisible();
    await expect(page.locator('.aw-hero-objekt .aw-modell--hero .aw-schicht')).toHaveCount(5);
    await expect(page.locator('#unterschied .aw-modell--buehne .aw-schicht')).toHaveCount(5);
    await expect(page.locator('.aw-modell')).toHaveCount(2);
    expect(await page.locator('.aw-modell').evaluateAll(els => els.every(el => el.getAttribute('aria-hidden') === 'true'))).toBe(true);
    await expect(page.locator('#unterschied .aw-ebene')).toHaveCount(5);
    await expect(page.locator('#unterschied .aw-ebene h3')).toHaveText([
      'Die Seite, die Ihr Angebot erklärt.',
      'Technisches SEO ist Teil des Produkts.',
      'Der Anfrageweg wird als Strecke gebaut.',
      'Sie sehen, was aus Sichtbarkeit wird.',
      'Und es bleibt Ihr System.',
    ]);
    await expect(page.locator('#unterschied .aw-ebene').nth(3)).toContainText('Basis-Daten-Cockpit');
    await expect(page.locator('#unterschied .aw-ebene').nth(3)).toContainText('ohne GA4-Pflicht');
    await expect(page.locator('#unterschied .aw-pruefung a[href="#angebot"]')).toHaveAttribute('data-track-action', 'website_offer_system_to_scope');
    await expect(page.locator('#anfrage .aw-zusagen li')).toHaveCount(4);

    // Scrolling to a layer lights it in the model and names it in the counter.
    await page.locator('[data-aw-ebene="3"]').evaluate(el => {
      const rect = el.getBoundingClientRect();
      scrollTo(0, scrollY + rect.top + rect.height / 2 - innerHeight * .56);
    });
    await expect(page.locator('.aw-anatomie-buehne')).toHaveAttribute('data-aktiv', '3');
    await expect(page.locator('[data-aw-ebene="3"]')).toHaveClass(/ist-aktiv/);
    await expect(page.locator('#aw-ebene-name')).toHaveText('Anfrage-Strecke');
    await expect(page.locator('#aw-ebene-nr')).toHaveText('03');
    await page.evaluate(() => scrollTo(0, 0));

    const premiumUi = await page.evaluate(() => {
      const card = document.querySelector('.aw-produktkarte');
      const price = card.querySelector('.betrag');
      const system = document.querySelector('#unterschied');
      const layerTitle = system.querySelector('.aw-ebene h3');
      const included = document.querySelector('.aw-lieferumfang-kompakt .aw-status');
      return {
        cardBackground: getComputedStyle(card).backgroundColor,
        cardColor: getComputedStyle(card).color,
        priceColor: getComputedStyle(price).color,
        systemBackground: getComputedStyle(system).backgroundColor,
        layerTitleColor: getComputedStyle(layerTitle).color,
        includedBackground: getComputedStyle(included).backgroundColor,
        includedColor: getComputedStyle(included).color,
        cardHeight: card.getBoundingClientRect().height,
      };
    });
    expect(premiumUi.cardBackground).toBe('rgb(23, 20, 15)');
    expect(premiumUi.cardColor).toBe('rgb(244, 241, 236)');
    expect(premiumUi.priceColor).toBe('rgb(244, 241, 236)');
    expect(premiumUi.systemBackground).toBe('rgb(23, 20, 15)');
    expect(premiumUi.layerTitleColor).toBe('rgb(244, 241, 236)');
    expect(premiumUi.includedBackground).toBe('rgb(23, 20, 18)');
    expect(premiumUi.includedColor).toBe('rgb(255, 255, 255)');
    if (width === 1440) expect(premiumUi.cardHeight).toBeLessThan(540);

    await expect(page.locator('#fragen details')).toHaveCount(6);
    await expect(page.locator('#beleg')).not.toContainText(/150\s*€|22\s*€|85\s*%|1[.,]750|15\s*%/);

    await expect(page.locator('.aw-szenario')).toHaveCount(3);
    await expect(page.locator('#gesamt')).toHaveText(euro(2790));
    await expect(page.locator('#standard-pages')).toHaveText('1');
    await expect(page.locator('#sales-pages')).toHaveText('1');
    await expect(page.locator('#texte')).not.toBeChecked();

    await page.locator('[data-website-scenario="1"]').focus();
    await page.keyboard.press('Enter');
    await expect(page.locator('#gesamt')).toHaveText(euro(1900));
    for (const id of ['standard-minus','sales-minus']) await expect(page.locator('#' + id)).toBeDisabled();

    await page.locator('#standard-plus').focus();
    await page.keyboard.press('Space');
    await expect(page.locator('#standard-pages')).toHaveText('1');
    await expect(page.locator('#gesamt')).toHaveText(euro(2200));
    await expect(page.locator('#bauzeit')).toHaveText(workingDays(3));

    expect(errors).toEqual([]);
  });
}

test('FAQ keeps only one answer open at a time', async ({ page }) => {
  await open(page);
  const items = page.locator('#fragen details');
  await items.nth(0).locator('summary').click();
  await expect(items.nth(0)).toHaveAttribute('open', '');

  await items.nth(1).locator('summary').click();
  await expect(items.nth(1)).toHaveAttribute('open', '');
  await expect(items.nth(0)).not.toHaveAttribute('open', '');
});

test('relaunch charges each content page once and reverses on Neubau', async ({ page }) => {
  await open(page, 390);
  const relaunch = page.locator('[data-art="relaunch"]');
  const presets = page.locator('[data-base-price]');
  await expect(relaunch).toContainText('199 € je Inhaltsseite');
  await relaunch.click();
  await expect(presets).toHaveText([2099, 3387, 4675].map(euro));
  await expect(page.locator('#relaunch-kosten')).toHaveText('Relaunch-Aufpreis: 3 × 199 € = 597 € netto');
  await expect(page.locator('#gesamt')).toHaveText(euro(3387));
  await page.locator('#sales-minus').click();
  await expect(page.locator('#gesamt')).toHaveText(euro(2598));
  await expect(page.locator('#betrag-relaunch')).toHaveText(euro(398));
  await page.locator('#standard-minus').click();
  await relaunch.click();
  await expect(page.locator('#gesamt')).toHaveText(euro(2099));
  await expect(page.locator('#bauzeit')).toHaveText(workingDays(4));
  await choosePreset(page, 5);
  await expect(page.locator('#abschluss-preis')).toHaveText(euro(4675));
  await page.locator('[data-art="neubau"]').click();
  await expect(page.locator('#gesamt')).toHaveText(euro(3680));
  await expect(page.locator('#relaunch-kosten')).toBeHidden();
  await expect(page.locator('#summary-relaunch')).toHaveAttribute('hidden', '');
  await expect(presets).toHaveText([1900, 2790, 3680].map(euro));
});

test('presets, project-wide tracking and CTA contract agree with PHP canon', async ({ page }) => {
  await open(page);
  const scenarios = [
    { pages:1, utility:0, standard:0, sales:0 },
    { pages:3, utility:0, standard:1, sales:1 },
    { pages:5, utility:0, standard:2, sales:2 },
  ];

  for (const scenario of scenarios) {
    await choosePreset(page, scenario.pages);
    for (const art of ['neubau','relaunch']) {
      await page.locator(`.art [data-art="${art}"]`).click();
      for (const tracking of [0,1]) {
        await page.locator('#tracking').setChecked(Boolean(tracking));
        const quote = canonicalQuotes([{
          seiten:scenario.pages,
          art,
          tracking,
          texte:0,
          utility_pages:scenario.utility,
          standard_pages:scenario.standard,
          sales_pages:scenario.sales,
        }])[0];

        await expect(page.locator('#gesamt')).toHaveText(euro(quote.price));
        await expect(page.locator('#bauzeit')).toHaveText((tracking || art === 'relaunch' || quote.days !== 1) ? workingDays(quote.days) : workingDays(quote.days));

        const hrefs = await page.locator('[data-website-cta], [data-offer-nav] .tuer').evaluateAll(els => els.map(el => el.href));
        expect(new Set(hrefs).size).toBe(1);
        const params = Object.fromEntries(new URL(hrefs[0]).searchParams);
        expect(params).toEqual({
          type:'project',
          focus:'website',
          seiten:String(scenario.pages),
          art,
          kurz:String(scenario.utility),
          standard:String(scenario.standard),
          leistung:String(scenario.sales),
          texte:'0',
          ...(tracking ? { tracking:'1' } : {}),
        });
      }
    }
  }
});

test('manual page types reach ten pages and price each type independently', async ({ page }) => {
  await open(page);
  await setComposition(page, { standard:5, sales:4 });
  await expect(page.locator('[data-page-row]')).toHaveCount(2);
  await expect(page.locator('#standard-pages')).toHaveText('5');
  await expect(page.locator('#sales-pages')).toHaveText('4');

  for (const id of ['standard-plus','sales-plus']) await expect(page.locator('#' + id)).toBeDisabled();

  const quote = canonicalQuotes([{
    seiten:10, art:'neubau', tracking:0, texte:0,
    utility_pages:0, standard_pages:5, sales_pages:4,
  }])[0];
  await expect(page.locator('#gesamt')).toHaveText(euro(quote.price));
  await expect(page.locator('#bauzeit')).toHaveText(workingDays(quote.days));

  const params = Object.fromEntries(new URL(await page.locator('#cta-angebot').getAttribute('href')).searchParams);
  expect(params).toMatchObject({ seiten:'10', kurz:'0', standard:'5', leistung:'4', texte:'0' });
});

test('copywriting is priced by selected page type instead of being free', async ({ page }) => {
  await open(page);
  await choosePreset(page, 1);
  await expect(page.locator('#text-option-preis')).toHaveText('+' + euro(290));
  await page.locator('#texte').check();
  await expect(page.locator('#gesamt')).toHaveText(euro(2190));
  await expect(page.locator('#betrag-texte')).toHaveText(euro(290));

  await choosePreset(page, 3);
  await expect(page.locator('#text-option-preis')).toHaveText('+' + euro(730));
  await expect(page.locator('#gesamt')).toHaveText(euro(3520));

  await choosePreset(page, 5);
  await expect(page.locator('#text-option-preis')).toHaveText('+' + euro(1170));
  await expect(page.locator('#gesamt')).toHaveText(euro(4850));
  await expect(page.locator('#tage-texts')).toHaveText(workingDays(2));

  await page.locator('#texte').uncheck();
  await expect(page.locator('#gesamt')).toHaveText(euro(3680));
  await expect(page.locator('#auswahl-texte')).toHaveText('Eigene Texte');
});

test('screendesign counts layouts; tracking and CRM remain project modules', async ({ page }) => {
  await open(page);
  await choosePreset(page, 5);
  await page.locator('#screendesign').check();
  await page.locator('#design-layouts').selectOption('2');
  await page.locator('#tracking').check();
  await page.locator('#crm').check();

  const quote = canonicalQuotes([{
    seiten:5, art:'neubau', tracking:1, texte:0, design:'neu', design_layouts:2, crm:1,
    utility_pages:0, standard_pages:2, sales_pages:2,
  }])[0];
  await expect(page.locator('#gesamt')).toHaveText(euro(quote.price));
  await expect(page.locator('#betrag-design')).toHaveText(euro(940));
  await expect(page.locator('#bauzeit')).toHaveText(workingDays(quote.days));

  await page.locator('#sales-plus').click();
  const six = canonicalQuotes([{
    seiten:6, art:'neubau', tracking:1, texte:0, design:'neu', design_layouts:2, crm:1,
    utility_pages:0, standard_pages:2, sales_pages:3,
  }])[0];
  await expect(page.locator('#gesamt')).toHaveText(euro(six.price));
  expect(six.price - quote.price).toBe(590);
});

test('product -> contact -> REST -> CRM keeps typed scope and recalculates server-side', async ({ page }) => {
  await open(page);
  await choosePreset(page, 5);
  await page.locator('.art [data-art="relaunch"]').click();
  await page.locator('#tracking').check();
  await page.locator('#screendesign').check();
  await page.locator('#design-layouts').selectOption('2');
  await page.locator('#crm').check();
  await page.locator('#dashboard').check();

  const search = new URL(await page.locator('#cta-angebot').getAttribute('href')).searchParams.toString();
  const html = execFileSync('php', [path.join(__dirname,'render-contact.php'), 'website', search], { encoding:'utf8' });
  await page.setContent('<style>.is-hidden,[hidden]{display:none!important}</style>' + html);

  await expect(page.locator('[name="focus"]:checked')).toHaveValue('website');
  await expect(page.locator('[name="kurz"]')).toHaveValue('0');
  await expect(page.locator('[name="standard"]')).toHaveValue('2');
  await expect(page.locator('[name="leistung"]')).toHaveValue('2');
  await expect(page.locator('[data-website-scope]')).toContainText('5 Seiten · Relaunch · Tracking dazu · 7.895 € netto · mindestens ' + workingDays(14));

  let response;
  await page.route('**/wp-json/nexus/v1/contact-request', async route => {
    response = JSON.parse(execFileSync('php', [path.join(__dirname,'submit-website-fixture.php')], {
      input:JSON.stringify(route.request().postDataJSON()),
      encoding:'utf8',
    }));
    await route.fulfill({ status:response.status, contentType:'application/json', body:JSON.stringify(response.data) });
  });

  await page.evaluate(() => { window.NexusContactConfig = { restEndpoint:'/wp-json/nexus/v1/contact-request' }; });
  for (const file of ['nexus-core.js','fahrplan.js','fahrplan-kontakt.js']) await page.addScriptTag({ path:path.join(theme,'assets/js',file) });
  const question = page.locator('[data-fp-schritt="lage"]');
  await expect(question.locator('.fp-frage:visible')).toHaveText('Was soll Ihre neue Website leisten?');
  await expect(question.locator('.fp-antwort:visible', { hasText:'Relaunch' })).toHaveCount(0);
  await question.locator('[name="fp_lage"][value="eigene"]:not(:disabled)').check();
  await page.locator('[name="fp_text"]').fill('Wir bieten Beratung an und möchten im November starten.');
  await page.locator('[data-fp-weiter]').click();
  // The configured scope already names the price: no second budget question.
  await page.locator('[name="timeline"]').first().check();
  await page.locator('[name="name"]').fill('Fixture Person');
  await page.locator('[name="email"]').fill('fixture@example.test');
  await page.locator('[name="consent"]').check();
  await page.locator('[data-contact-submit]').click();
  await expect(page.locator('[data-fp-danke]')).toHaveClass(/is-success/);

  expect(response.status).toBe(201);
  const meta = response.meta['1'];
  expect(meta._nexus_contact_website_pages).toBe(5);
  expect(meta._nexus_contact_website_pages_utility).toBe(0);
  expect(meta._nexus_contact_website_pages_standard).toBe(2);
  expect(meta._nexus_contact_website_pages_sales).toBe(2);
  expect(meta._nexus_contact_website_texts).toBe(0);
  expect(meta._nexus_contact_website_screendesign).toBe(1);
  expect(meta._nexus_contact_website_design_layouts).toBe(2);
  expect(meta._nexus_contact_website_days).toBe(14);
  expect(meta._nexus_contact_website_preparation_days).toBe(2.5);
  expect(meta._nexus_contact_website_implementation_days).toBe(11);
  expect(meta._nexus_contact_website_duration_open).toBe(1);
  expect(meta._nexus_contact_website_price).toBe(7895);
  expect(meta._nexus_contact_website_relaunch_price).toBe(995);
  expect(meta._nexus_contact_website_page_price).toBe(1780);
  expect(meta._nexus_contact_website_text_price).toBe(0);
  expect(meta._nexus_contact_website_design_price).toBe(940);

  expect(response.mails).toHaveLength(2);
  for (const mail of response.mails) {
    expect(mail.body).toContain('7.895');
    expect(mail.body).toContain('5 × 199 € = 995 €');
    expect(mail.body).toContain('Freigegebene Texte vorhanden');
    expect(mail.body).toContain('CRM-Anbindung Standard');
    expect(mail.body).toContain('Zusätzlich: individuelles Daten-Dashboard nach Angebot');
  }
});

test('no JavaScript keeps a valid static three-page offer', async ({ browser }) => {
  const context = await browser.newContext({ javaScriptEnabled:false });
  const page = await context.newPage();
  await open(page, 360, false, false);

  await expect(page.locator('#leiste')).toBeHidden();
  await expect(page.locator('.aw-szenario')).toHaveCount(3);
  expect(await page.locator('[data-website-controls]').evaluateAll(els => els.every(el => getComputedStyle(el).display === 'none'))).toBe(true);
  await expect(page.locator('#gesamt')).toHaveText(euro(2790));
  await expect(page.locator('#unterschied .aw-ebene')).toHaveCount(5);
  expect(await page.locator('#unterschied .aw-ebene').evaluateAll(els => els.every(el => getComputedStyle(el).opacity === '1'))).toBe(true);

  const url = new URL(await page.locator('#cta-angebot').getAttribute('href'));
  expect(Object.fromEntries(url.searchParams)).toMatchObject({
    type:'project', focus:'website', seiten:'3', kurz:'0', standard:'1', leistung:'1', texte:'0',
  });
  expect(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth)).toBe(true);
  await context.close();
});

test('reduced motion has no simulated loading or browser storage', async ({ page }) => {
  await page.emulateMedia({ reducedMotion:'reduce' });
  await open(page);
  await expect(page.locator('.laden, #ladebalken')).toHaveCount(0);
  expect(await page.locator('.anfrage-website').evaluate(el => el.getAnimations({ subtree:true }).length)).toBe(0);
  await page.locator('#cta-angebot').evaluate(el => { el.addEventListener('click', e => e.preventDefault()); el.click(); });
  expect(await page.evaluate(() => [localStorage.length, sessionStorage.length, document.cookie])).toEqual([0,0,'']);
});

async function captureWebsiteTool(page, mode = 'available') {
  await page.addInitScript(mode => {
    Object.defineProperty(document, 'modelContext', {
      configurable: true,
      value: mode === 'absent' ? undefined : {
        registerTool(tool) {
          if (mode === 'throws') throw new DOMException('Tools disabled', 'SecurityError');
          if (mode === 'rejects') return Promise.reject(new DOMException('Trial unavailable', 'NotSupportedError'));
          window.websiteQuoteTool = tool;
        },
      },
    });
  }, mode);
}

test('WebMCP quotes match PHP canon and prepare the existing inquiry path without side effects', async ({ page }) => {
  await captureWebsiteTool(page);
  await open(page);
  // open() scrolls to the calculator; let the lazy reference image finish before counting tool requests.
  await page.waitForLoadState('networkidle');
  const requests = [];
  page.on('request', request => requests.push(request.url()));
  const initialUrl = page.url();
  const initialCta = await page.locator('#cta-angebot').getAttribute('href');
  const cases = [
    {},
    { utility_pages: 1, standard_pages: 1, sales_pages: 2, art: 'relaunch', tracking: true, design: 'neu', design_layouts: 2, crm: true, dashboard: true },
    { standard_pages: 9, texte: true },
    { sales_pages: 1, design: 'vorhanden' },
    { utility_pages: 1, texte: true, design: 'neu', design_layouts: 2 },
  ];
  const actual = await page.evaluate(cases => {
    const tool = window.websiteQuoteTool;
    return { name: tool.name, annotations: tool.annotations, schema: tool.inputSchema, results: cases.map(input => tool.execute(input)) };
  }, cases);
  expect(actual.name).toBe('calculate_website_quote');
  expect(actual.annotations).toMatchObject({ readOnlyHint: true, consequentialHint: false });
  expect(actual.schema.additionalProperties).toBe(false);
  const canonical = canonicalQuotes(cases.map(input => ({
    ...input, seiten: 1 + (input.utility_pages || 0) + (input.standard_pages || 0) + (input.sales_pages || 0),
    utility_pages: input.utility_pages || 0, standard_pages: input.standard_pages || 0, sales_pages: input.sales_pages || 0,
    art: input.art || 'neubau', tracking: input.tracking || false,
  })));
  for (const [index, result] of actual.results.entries()) {
    const expected = canonical[index];
    expect(result).toMatchObject({
      kind: 'non_binding_estimate', currency: 'EUR', vat_included: false,
      calculation_version: expected.version, price_net: expected.price,
      production_days: expected.days, production_components: expected.components,
      production_days_are_minimum: expected.duration_open, pages: expected.pages,
    });
    expect(result.price_breakdown.relaunch).toBe(expected.relaunch_price);
    expect(Object.values(result.price_breakdown).reduce((sum, value) => sum + value, 0)).toBe(expected.price);
    const url = new URL(result.request_url);
    expect(url.origin).toBe('https://hasimuener.de');
    expect(url.pathname).toBe('/kontakt/');
    expect(Object.fromEntries(url.searchParams)).toMatchObject({
      type: 'project', focus: 'website', seiten: String(expected.pages),
      kurz: String(expected.page_types.utility), standard: String(expected.page_types.standard), leistung: String(expected.page_types.sales),
    });
  }
  expect(actual.results[1].price_excludes).toContain('Individuelles Daten-Dashboard');
  expect(actual.results[1].scope_review).toHaveLength(2);
  expect(actual.results[3].scope_review).toHaveLength(1);
  await expect(page.locator('#gesamt')).toHaveText(euro(2790));
  expect(await page.locator('#cta-angebot').getAttribute('href')).toBe(initialCta);
  expect(page.url()).toBe(initialUrl);
  expect(requests).toEqual([]);

  // Follow the returned scope through the real isolated PHP intake/CRM/mail builders.
  const scope = Object.fromEntries(new URL(actual.results[1].request_url).searchParams);
  const response = JSON.parse(execFileSync('php', [path.join(__dirname, 'submit-website-fixture.php')], {
    input: JSON.stringify({ ...scope, request_type: 'project', name: 'Fixture Agent', email: 'agent@example.test',
      consent: true, message: 'Wir möchten eine Website mit den angegebenen Erweiterungen anfragen.' }), encoding: 'utf8',
  }));
  expect(response.status).toBe(201);
  expect(response.meta['1']._nexus_contact_website_price).toBe(actual.results[1].price_net);
  expect(response.meta['1']._nexus_contact_website_days).toBe(actual.results[1].production_days);
  expect(response.meta['1']._nexus_contact_website_duration_open).toBe(1);
  expect(response.mails).toHaveLength(2);
});

test('WebMCP validates types and cross-field limits before quoting', async ({ page }) => {
  await captureWebsiteTool(page);
  await open(page);
  const invalid = [null, [], '5 pages', { standard_pages: -1 }, { sales_pages: 1.5 }, { utility_pages: 10 },
    { tracking: 'true' }, { crm: 1 }, { texte: null }, { design: 'luxury' }, { art: 'migration' },
    { design_layouts: 0 }, { price: 1 }, { utility_pages: 5, standard_pages: 5 }, { design: 'neu', design_layouts: 2 }];
  const results = await page.evaluate(inputs => inputs.map(input => window.websiteQuoteTool.execute(input)), invalid);
  for (const result of results) {
    expect(result.error).toBeTruthy();
    expect(result.message).toBeTruthy();
    expect(result.price_net).toBeUndefined();
    expect(result.request_url).toBeUndefined();
  }
  expect(results.at(-2).error).toBe('too_many_pages');
  expect(results.at(-1).error).toBe('too_many_layouts');
  await expect(page.locator('#gesamt')).toHaveText(euro(2790));
});

for (const mode of ['absent', 'throws', 'rejects']) {
  test(`WebMCP ${mode}: the normal calculator stays usable`, async ({ page }) => {
    const errors = [];
    page.on('pageerror', error => errors.push(error.message));
    await captureWebsiteTool(page, mode);
    await open(page);
    await choosePreset(page, 1);
    await expect(page.locator('#gesamt')).toHaveText(euro(1900));
    await page.locator('#standard-plus').click();
    await expect(page.locator('#gesamt')).toHaveText(euro(2200));
    expect(errors).toEqual([]);
  });
}

for (const width of [320, 390, 768, 1440]) {
  test(`200 percent text: calculator reflows at ${width}`, async ({ page }) => {
    await open(page, width);
    await page.locator('#texte').check();
    await page.locator('#screendesign').check();
    await page.locator('#tracking').check();
    await page.locator('#crm').check();
    await page.locator('#dashboard').check();
    await page.evaluate(() => { document.documentElement.style.fontSize = '200%'; });
    await expect.poll(() => page.evaluate(() => document.documentElement.scrollWidth <= innerWidth)).toBe(true);
    const overflow = await page.locator('.anfrage-website *').evaluateAll(els => els.filter(el => {
      const r = el.getBoundingClientRect();
      return r.width > 0 && r.right > innerWidth + 1;
    }).map(el => el.className));
    expect(overflow).toEqual([]);
  });
}
