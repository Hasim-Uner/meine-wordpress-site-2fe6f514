const { test, expect } = require('@playwright/test');
const path = require('node:path');
const { execFileSync } = require('node:child_process');
const sichtpruefung = require('./sichtpruefung.cjs');
const js = name => path.resolve(__dirname, '../../blocksy-child/assets/js', name);

test('Solar counters send only daily aggregates, without cookies or form values', async ({ page, context }) => {
  const records = [];
  await context.addCookies([{ name: 'existing', value: 'fixture', domain: 'example.test', path: '/' }]);
  await page.route('**/*', route => route.fulfill({ contentType: 'text/html', body: '<html></html>' }));
  await page.goto('https://example.test/solar-waermepumpen-leadgenerierung/?email=private@example.test');
  // Kopf der Seite (Leiste im Modus fokus): steht ausserhalb von .strecke-doc, die Tueren tragen data-door.
  await page.setContent(`<header class="leiste leiste--fokus">
    <a href="#marktcheck" data-door="marktcheck" data-track-action="nav_header_door_marktcheck">Marktcheck</a>
    <a href="#einstieg" data-door="sofort" data-track-action="nav_header_door_sofortkontakt">Sofortkontakt</a>
    <a href="#analyse" data-door="analyse" data-track-action="nav_header_door_analyse">Analyse</a></header>
    <div class="strecke-doc">
    <a href="#analyse" data-track-action="cta_strecke_leiter_to_analyse">Analyse</a>
    <form data-order-form="analyse"><input name="company" required><input name="email" required>
      <button>Absenden</button></form><div id="sol-quiz-mount"></div></div>`);
  await page.route('**/wp-json/nexus/v1/solar-events', async route => {
    const request = route.request();
    expect(request.headers().cookie).toBeUndefined();
    expect(request.headers().referer).toBeUndefined();
    records.push(request.postDataJSON());
    await route.fulfill({ status: 202, contentType: 'application/json', body: '{"ok":true}' });
  });
  await page.evaluate(() => {
    window.NexusSolarEventsConfig = { endpoint: '/wp-json/nexus/v1/solar-events', page: '/solar-waermepumpen-leadgenerierung/' };
  });
  await page.addScriptTag({ path: js('solar-events.js') });
  await page.locator('a[href="#marktcheck"]').focus();
  expect(records).toHaveLength(0); // Focusing a CTA has not opened the form.
  await page.locator('a[href="#marktcheck"]').click();
  await page.locator('a[href="#marktcheck"]').click();
  await page.locator('a[data-door="sofort"]').click(); // Ziel #einstieg: die Leiter, kein Formular
  await page.locator('.leiste a[data-door="analyse"]').click(); // Ziel #analyse: das Formular der Tuer
  await page.locator('.strecke-doc a[href="#analyse"]').click();
  await page.locator('button').click(); // Multiple invalid controls: one failed attempt.
  await page.locator('[name="email"]').fill('private@example.test');
  await page.evaluate(() => {
    for (let i = 0; i < 2; i++) {
      window.dispatchEvent(new CustomEvent('nexus:solar-form', { detail: { event: 'form_step_two', door: 'marktcheck', email: 'private@example.test' } }));
    }
    window.dispatchEvent(new CustomEvent('nexus:solar-form', { detail: { event: 'form_submitted', door: 'analyse' } }));
  });
  await expect.poll(() => records.filter(r => r.event === 'form_submitted').length).toBe(1);
  expect(records.filter(r => r.event === 'form_opened' && r.door === 'marktcheck')).toHaveLength(1);
  expect(records.filter(r => r.event === 'form_opened' && r.door === 'analyse')).toHaveLength(1);
  // Die Tueren des Kopfes zaehlen unter dem Namen der Tuer der Seite (sofort -> sofortkontakt).
  expect(records.filter(r => r.event === 'nav_header_door_marktcheck' && r.door === 'marktcheck')).toHaveLength(2);
  expect(records.filter(r => r.event === 'nav_header_door_sofortkontakt' && r.door === 'sofortkontakt')).toHaveLength(1);
  expect(records.filter(r => r.event === 'nav_header_door_analyse' && r.door === 'analyse')).toHaveLength(1);
  // #einstieg ist keine Tuer: der Klick zaehlt als Klick, nicht als geoeffnetes Formular.
  expect(records.filter(r => r.event === 'form_opened' && r.door === 'sofortkontakt')).toHaveLength(0);
  expect(records.filter(r => r.event === 'form_step_two')).toHaveLength(1);
  expect(records.filter(r => r.event === 'form_validation_error')).toHaveLength(1);
  for (const record of records) {
    expect(Object.keys(record).sort()).toEqual(['day', 'door', 'event', 'page']);
    expect(record.day).toMatch(/^\d{4}-\d{2}-\d{2}$/);
    expect(record.page).toBe('/solar-waermepumpen-leadgenerierung/');
    expect(JSON.stringify(record)).not.toContain('private');
  }
  expect(await page.evaluate(() => [localStorage.length, sessionStorage.length])).toEqual([0, 0]);
  expect(await context.cookies()).toHaveLength(1);
});

// Actual PHP templates for every inquiry form; a small native fixture for the blog.
const contactHtml = (kind, query) => execFileSync('php', [path.join(__dirname, 'render-contact.php'), kind, ...(query ? [query] : [])], { encoding: 'utf8' });
const pageHtml = (script, ...args) => execFileSync('php', [path.join(__dirname, script), ...args], { encoding: 'utf8', maxBuffer: 8e6 });
const css = name => path.resolve(__dirname, '../../blocksy-child/assets/css', name);
// The flying answer is out of the flow, as in fahrplan.css. In the flow its removal
// shortens the page and can move a button away between mouse down and mouse up.
const hiddenStyle = '<style>[hidden]{display:none!important}.fp-flug{position:fixed}</style>';

// Cuts the element carrying data-fahrplan out of a full page render.
function formOf(html) {
  const [, tag] = html.match(/<(\w+)[^>]*\sdata-fahrplan=/);
  const start = html.search(new RegExp(`<${tag}[^>]*\\sdata-fahrplan=`));
  const tags = new RegExp(`<(/?)${tag}\\b`, 'g');
  tags.lastIndex = start;
  for (let depth = 0, match; (match = tags.exec(html));) {
    depth += match[1] ? -1 : 1;
    if (!depth) return html.slice(start, html.indexOf('>', match.index) + 1);
  }
  throw new Error('Unclosed form element');
}

const fahrplan = { form: '[data-fp-form]', feedback: '[data-fp-panne]', success: '[data-fp-danke]', button: '[data-fp-senden]' };
const step = (page, name) => page.locator(`[data-fp-schritt="${name}"]`);
const answer = async (page, name, value) => {
  await page.locator(`[name="${name}"][value="${value}"]:not(:disabled)`).check();
};
const next = page => page.click('[data-fp-weiter]');

const fixtures = {
  contact: { ...fahrplan, scripts: ['fahrplan.js', 'fahrplan-kontakt.js'], html: contactHtml('contact') },
  assessment: { ...fahrplan, scripts: ['fahrplan.js', 'fahrplan-kontakt.js'], html: contactHtml('assessment') },
  sst: { ...fahrplan, scripts: ['fahrplan.js', 'fahrplan-kontakt.js'], html: formOf(pageHtml('render-page.php', 'server_side', 'page-server-side-tracking-b2b.php')) },
  landingpage: { ...fahrplan, scripts: ['fahrplan.js', 'fahrplan-kontakt.js'], html: formOf(pageHtml('render-page.php', 'conversion', 'page-landingpage-erstellen-lassen.php')) },
  whitelabel: { ...fahrplan, scripts: ['fahrplan.js', 'fahrplan-whitelabel.js'], html: formOf(pageHtml('render-whitelabel.php')) },
  marketcheck: { ...fahrplan, scripts: ['fahrplan.js', 'fahrplan-marktcheck.js'], html: formOf(pageHtml('render-page.php', 'solar', 'page-solar-waermepumpen-leadgenerierung.php')) },
  blog: {
    scripts: ['blog-notify.js'], form: '[data-blog-notify-form]', feedback: '[data-blog-notify-feedback]', success: '[data-blog-notify-feedback]', button: 'button[type="submit"]',
    html: `<form data-blog-notify-form novalidate><input name="email" type="email" required><input name="nonce" value="fixture-nonce" hidden>
      <button type="submit">Neue Artikel erhalten</button><div data-blog-notify-feedback role="status"></div></form>`,
  },
};

const firstTrackingAnswer = 'Tracking neu einrichten';

// Answers every question up to the contact details, like a visitor would.
const walk = {
  async contact(page) {
    await answer(page, 'fp_lage', firstTrackingAnswer);
    await answer(page, 'timeline', 'this_week');
    await answer(page, 'budget', '');
    await page.fill('[name="website_url"]', 'https://example.test/');
    await page.fill('[name="name"]', 'Fixture Person');
    await page.check('[name="consent"]');
  },
  async assessment(page) {
    await page.fill('[name="website_url"]', 'https://example.test/');
    await page.check('[name="consent"]');
  },
  async sst(page) {
    await answer(page, 'fp_lage', 'eigene');
    await page.fill('[name="fp_text"]', 'Bitte das bestehende Tracking prüfen.');
    await next(page);
    await page.check('[name="ad_platform_google_ads"]');
    await page.check('[name="ad_platform_meta"]');
    await next(page);
    await answer(page, 'ad_budget', '1000_5000');
    await page.check('[name="consent"]');
  },
  async landingpage(page) {
    await page.fill('[name="fp_text"]', 'Einbauküchen für Altbauwohnungen');
    await answer(page, 'fp_notiz', 'Besucher kommen über Anzeigen.');
    await page.check('[name="consent"]');
  },
  async whitelabel(page) {
    await answer(page, 'case', 'aufgabe');
    await page.fill('[name="task"]', 'Bitte das bestehende Tracking prüfen.');
    await next(page);
    await answer(page, 'timeframe', 'Noch offen');
  },
  async marketcheck(page) {
    await answer(page, 'solution_focus', 'photovoltaik');
    await answer(page, 'business_fit', 'founder_led_regional');
    await answer(page, 'sales_team_size', 'one');
    await answer(page, 'project_timing', 'sofort');
    await page.fill('[name="company"]', 'Fixture GmbH');
    await page.fill('[name="postal_code"]', '30159');
    await next(page);
    await page.fill('[name="name"]', 'Fixture Person');
    await page.selectOption('[name="position"]', 'Geschäftsführung / Inhaber');
    await page.check('[name="consent_privacy"]');
  },
  async blog() {},
};

async function controller(page, scripts) {
  await page.evaluate(() => {
    window.NexusContactConfig = { restEndpoint: '/wp-json/nexus/v1/contact-request' };
    window.NexusBlogNotifyConfig = { restEndpoint: '/wp-json/nexus/v1/blog-subscribe' };
    window.NexusMarktcheckConfig = { restEndpoint: '/wp-json/nexus/v1/audit-request', contractVersion: '2026-05-26.audit-request.v1' };
  });
  for (const file of ['nexus-core.js', ...scripts]) await page.addScriptTag({ path: js(file) });
}

async function setup(page, kind, { url = 'https://example.test/kontakt/?utm_source=fixture', referer, filled = true } = {}) {
  const fixture = fixtures[kind];
  // No real server, cookies, CRM or mail: every network attempt is intercepted.
  await page.route('**/*', route => route.fulfill({ contentType: 'text/html', body: '<html></html>' }));
  await page.goto(url, { referer });
  await page.setContent(hiddenStyle + fixture.html);
  await page.clock.install();
  await page.evaluate(() => {
    window.requests = [];
    window.nativeFetch = window.fetch;
    window.fetch = (url, options) => new Promise((resolve, reject) => {
      // Deliberately ignore abort: prove late transport completions cannot touch UI.
      window.requests.push({ url, options, resolve, reject });
    });
  });
  await controller(page, fixture.scripts);
  if (!filled) return fixture;
  await walk[kind](page);
  await page.fill('[name="email"]', 'fixture@example.test');
  return fixture;
}

async function values(page, fixture) {
  return page.locator(fixture.form).evaluate(form => [...form.elements]
    .filter(control => control.name && control.type !== 'hidden')
    .map(control => [control.name, control.value, control.checked]));
}

async function respond(page, status, body, index = 0) {
  await page.evaluate(({ status, body, index }) => {
    window.requests[index].resolve(new Response(status === 204 ? null : body, { status }));
  }, { status, body, index });
}

const sent = (page, index = 0) => page.evaluate(i => JSON.parse(window.requests[i].options.body), index);

async function submit(page, fixture) {
  await page.click(fixture.button);
  await expect.poll(() => page.evaluate(() => window.requests.length)).toBe(1);
  await expect(page.locator(fixture.button)).toBeDisabled();
}

// Runs the payload through the real REST handler with CRM and mail doubles.
async function realEndpoint(page, before = () => null) {
  const log = { payloads: [], results: [] };
  await page.route('**/wp-json/nexus/v1/contact-request', async route => {
    const payload = route.request().postDataJSON();
    log.payloads.push(payload);
    const early = before(log.payloads.length);
    if (early) return route.fulfill(early);
    const result = JSON.parse(execFileSync('php', [path.join(__dirname, 'submit-website-fixture.php')], { input: JSON.stringify(payload), encoding: 'utf8' }));
    log.results.push(result);
    return route.fulfill({ status: result.status, json: result.data });
  });
  return log;
}

async function openContact(page, kind, url) {
  const query = url.split('?')[1] || '';
  await page.route('**/*', route => route.fulfill({ contentType: 'text/html; charset=utf-8', body: hiddenStyle + contactHtml(kind, ['website', 'energy', 'sofortkontakt', 'woocommerce'].includes(kind) ? query : '') }));
  await page.goto(url);
}

const gbpLandingPath = '/wordpress-agentur-hannover/?utm_source=google&utm_medium=organic&utm_campaign=google_business_profile';
const contactUrl = 'https://example.test/kontakt/';

test('blog sends nothing while the address is missing or malformed', async ({ page }) => {
  const fixture = await setup(page, 'blog', { filled: false });
  const email = page.locator('[name="email"]');
  for (const value of ['', 'keine-adresse']) {
    await email.fill(value);
    await page.click(fixture.button);
    await expect(email).toBeFocused();
    await expect(page.locator(fixture.button)).toBeEnabled();
    expect(await page.evaluate(() => window.requests.length)).toBe(0);
  }
  await email.fill('fixture@example.test');
  await submit(page, fixture);
});

test('contact reads origin fields only on submit and keeps attribution out of storage', async ({ page, context }) => {
  const url = contactUrl + '?type=project&focus=tracking&utm_source=linkedin&utm_medium=organic&utm_campaign=hannover';
  const fixture = await setup(page, 'contact', { url, referer: 'https://referrer.test/article?private=discard#fragment' });
  for (const name of ['landing_page_url', 'entry_page_url', 'previous_internal_url', 'referrer_url', 'ads_source', 'utm_medium', 'utm_campaign']) {
    await expect(page.locator(`[name="${name}"]`)).toHaveValue('');
  }
  expect(await page.evaluate(() => window.requests.length)).toBe(0);
  expect(await page.evaluate(() => [localStorage.length, sessionStorage.length])).toEqual([0, 0]);

  await submit(page, fixture);
  const payload = await sent(page);
  expect(payload).toMatchObject({
    landing_page_url: contactUrl, entry_page_url: contactUrl, previous_internal_url: '',
    referrer_url: 'https://referrer.test/article', ads_source: 'linkedin', utm_medium: 'organic', utm_campaign: 'hannover',
    request_type: 'project', focus: 'tracking', consent: '1',
  });
  expect(JSON.stringify(payload)).not.toContain('private=');
  for (const name of ['fp_lage', 'fp_text', 'fp_notiz']) expect(payload).not.toHaveProperty(name);
  expect(await page.evaluate(() => [localStorage.length, sessionStorage.length])).toEqual([0, 0]);
  expect(await context.cookies()).toEqual([]);
  expect(page.url()).toBe(url);
});

test('contact retains the known internal page without inventing an earlier entry', async ({ page }) => {
  const fixture = await setup(page, 'contact', { url: contactUrl, referer: 'https://example.test/wordpress-agentur-hannover/?private=discard#woocommerce' });
  await submit(page, fixture);
  expect(await sent(page)).toMatchObject({
    entry_page_url: '', previous_internal_url: 'https://example.test/wordpress-agentur-hannover/',
    referrer_url: 'https://example.test/wordpress-agentur-hannover/',
  });
});

test('contact refreshes campaign fields on retry after the URL changes', async ({ page }) => {
  const fixture = await setup(page, 'contact', { url: contactUrl + '?utm_source=old&utm_medium=cpc&utm_campaign=old' });
  await submit(page, fixture);
  await respond(page, 500, '{"ok":false}');
  await expect(page.locator(fixture.button)).toBeEnabled();
  await page.evaluate(() => history.replaceState(null, '', '/kontakt/?utm_source=current'));
  await page.click(fixture.button);
  await expect.poll(() => page.evaluate(() => window.requests.length)).toBe(2);
  expect(await sent(page, 1)).toMatchObject({ ads_source: 'current', utm_medium: '', utm_campaign: '' });
});

for (const [label, url, refererOrigin, expected] of [
  ['keeps the GBP campaign', contactUrl, 'https://example.test', { ads_source: 'google', utm_medium: 'organic', utm_campaign: 'google_business_profile' }],
  ['preserves explicit attribution', contactUrl + '?utm_source=direct&utm_campaign=explicit', 'https://example.test', { ads_source: 'direct', utm_campaign: 'explicit' }],
  ['ignores external referrers', contactUrl, 'https://elsewhere.test', { ads_source: '', utm_campaign: '' }],
]) {
  test(`contact ${label}`, async ({ page }) => {
    const fixture = await setup(page, 'contact', { url, referer: refererOrigin + gbpLandingPath });
    await submit(page, fixture);
    expect(await sent(page)).toMatchObject(expected);
    expect(page.url()).toBe(url);
  });
}

const malformed = [
  ['invalid JSON', '{'], ['empty body', ''], ['HTML', '<html>Proxy error</html>'],
  ['empty object', '{}'], ['foreign JSON', '{"status":"ok"}'], ['null', 'null'],
  ['array', '[]'], ['boolean', 'true'], ['number', '1'], ['string', '"ok"'],
  ['string ok', '{"ok":"false"}'], ['numeric ok', '{"ok":1}'], ['null ok', '{"ok":null}'],
];

for (const kind of Object.keys(fixtures)) {
  test.describe(kind, () => {
    // The response parser is shared (NexusCore.submitJson); the full list runs
    // once per controller family, every other form proves its wiring once.
    for (const [label, body] of ['contact', 'blog'].includes(kind) ? malformed : malformed.slice(2, 3)) {
      test(`rejects ${label} with HTTP 200`, async ({ page }) => {
        const f = await setup(page, kind);
        const before = await values(page, f);
        await submit(page, f);
        await respond(page, 200, body);
        await expect(page.locator(f.feedback)).toContainText('nicht bestätigt');
        await expect(page.locator(f.button)).toBeEnabled();
        expect(await values(page, f)).toEqual(before);
        await expect(page.locator('.is-success')).toHaveCount(0);
        await expect(page.locator('[name="email"]')).toBeEnabled();
      });
    }

    for (const status of [204, 400, 429, 500, 200]) {
      test(`retains inputs for HTTP ${status}${status === 200 ? ' ok false' : ''}`, async ({ page }) => {
        const f = await setup(page, kind);
        const before = await values(page, f);
        await submit(page, f);
        await respond(page, status, JSON.stringify({ ok: false, error: 'Bitte später erneut versuchen.', message: 'Bitte später erneut versuchen.' }));
        await expect(page.locator(f.feedback)).toContainText(status === 204 ? 'nicht bestätigt' : 'Bitte später');
        await expect(page.locator(f.button)).toBeEnabled();
        expect(await values(page, f)).toEqual(before);
      });
    }

    for (const status of [200, 201]) {
      test(`accepts explicit success HTTP ${status} without CRM id`, async ({ page }) => {
        const f = await setup(page, kind);
        await submit(page, f);
        await respond(page, status, '{"ok":true,"contactId":0,"message":"Danke. Eingegangen."}');
        await expect(page.locator(f.success)).toHaveClass(/is-success/);
        if (kind === 'blog') {
          await expect(page.locator('[name="email"]')).toHaveValue('');
          await expect(page.locator(f.button)).toBeEnabled();
        } else {
          await expect(page.locator(f.success)).toBeVisible();
          await expect(page.locator(f.form)).toBeHidden();
          await expect(page.locator('[data-fp-danke-titel]')).toBeFocused();
          await page.locator(f.form).dispatchEvent('submit');
          expect(await page.evaluate(() => window.requests.length)).toBe(1);
        }
      });
    }

    test('HTTP failure overrides ok true', async ({ page }) => {
      const f = await setup(page, kind);
      const before = await values(page, f);
      await submit(page, f);
      await respond(page, 500, '{"ok":true}');
      await expect(page.locator(f.button)).toBeEnabled();
      expect(await values(page, f)).toEqual(before);
      await expect(page.locator('.is-success')).toHaveCount(0);
      await expect(page.locator(f.feedback)).not.toBeEmpty();
    });

    test('network failure keeps inputs and permits recovery', async ({ page }) => {
      const f = await setup(page, kind);
      const before = await values(page, f);
      await submit(page, f);
      await page.evaluate(() => window.requests[0].reject(new TypeError('Failed to fetch')));
      await expect(page.locator(f.feedback)).toContainText('bereits angekommen');
      await expect(page.locator(f.button)).toBeEnabled();
      expect(await values(page, f)).toEqual(before);
    });

    test('double submit, timeout and late response during a newer attempt', async ({ page }) => {
      const f = await setup(page, kind);
      const before = await values(page, f);
      await submit(page, f);
      await expect(page.locator('[name="email"]')).toBeDisabled();
      await page.locator(f.form).dispatchEvent('submit');
      expect(await page.evaluate(() => window.requests.length)).toBe(1);
      await page.clock.fastForward(30001);
      await expect(page.locator(f.feedback)).toContainText('bereits angekommen');
      await expect(page.locator(f.button)).toBeEnabled();
      await expect(page.locator('[name="email"]')).toBeEnabled();
      expect(await values(page, f)).toEqual(before);
      expect(await page.evaluate(() => window.requests.length)).toBe(1); // No automatic retry.
      await page.click(f.button);
      expect(await page.evaluate(() => window.requests.length)).toBe(2);
      await respond(page, 201, '{"ok":true}', 0);
      await expect(page.locator(f.button)).toBeDisabled();
      expect(await values(page, f)).toEqual(before);
      await expect(page.locator('.is-success')).toHaveCount(0);
      await respond(page, 429, '{"ok":false,"error":"Bitte später.","message":"Bitte später."}', 1);
      await expect(page.locator(f.feedback)).toContainText('Bitte später');
      await expect(page.locator(f.button)).toBeEnabled();
    });
  });
}

for (const [kind, expected] of Object.entries({
  sst: { request_type: 'project', focus: 'tracking', form_origin: 'sst', contact_variant: 'guided', ad_platform_google_ads: '1', ad_platform_meta: '1', ad_budget: '1000_5000', message: 'Was stimmt bei Ihrer Messung nicht? Bitte das bestehende Tracking prüfen.', consent: '1' },
  landingpage: { request_type: 'project', focus: 'landingpage', contact_variant: 'guided', message: 'Welches Angebot soll die Seite verkaufen? Einbauküchen für Altbauwohnungen\nBesucher kommen über Anzeigen.', consent: '1' },
  whitelabel: { case: 'aufgabe', task: 'Bitte das bestehende Tracking prüfen.', timeframe: 'Noch offen' },
  marketcheck: {
    contract_version: '2026-05-26.audit-request.v1', intake_variant: 'energy_systems', audit_type: 'b2b_system_intake',
    solution_focus: 'photovoltaik', business_fit: 'founder_led_regional', sales_team_size: 'one', project_timing: 'sofort',
    company: 'Fixture GmbH', postal_code: '30159', name: 'Fixture Person', position: 'Geschäftsführung / Inhaber', consent_privacy: 'accepted',
  },
})) {
  test(`${kind} payload keeps its REST contract`, async ({ page }) => {
    const f = await setup(page, kind);
    await submit(page, f);
    const payload = await sent(page);
    expect(payload).toMatchObject({ ...expected, email: 'fixture@example.test', company_website: '' });
    expect(payload.form_elapsed_ms).toBeGreaterThanOrEqual(0);
    for (const name of ['fp_lage', 'fp_text']) expect(payload).not.toHaveProperty(name);
  });
}

test('landingpage shows the offer, not the visitor source, on its route line', async ({ page }) => {
  await setup(page, 'landingpage');
  await expect(page.locator('[data-fp-wert]')).toHaveText('Einbauküchen für Altbauwohnungen');
});

test('assessment short form: three fields, canonical copy, request_type, no browser event sink', async ({ page }) => {
  const f = await setup(page, 'assessment');
  await expect(page.locator('h1')).toHaveText('Welche Website soll ich mir ansehen?');
  await expect(page.locator('.kontakt-kopf__text')).toContainText('kostenlos');
  await expect(page.locator(f.button)).toHaveText('Drei Befunde anfordern');
  // Sichtbare Eingaben: genau URL, Ziel, E-Mail (plus die Datenschutz-Checkbox).
  const visible = await page.locator(f.form).evaluate(form => [...form.querySelectorAll('input, select, textarea')]
    .filter(control => !['hidden', 'radio', 'checkbox'].includes(control.type) && control.name !== 'company_website')
    .map(control => control.name));
  expect(visible).toEqual(['website_url', 'message', 'email']);
  await expect(page.locator('[data-fp-weiter]')).toBeHidden();
  await expect(page.locator('[name="website_url"]')).toHaveAttribute('required', '');
  await expect(page.locator('[name="message"]')).not.toHaveAttribute('required', '');
  await submit(page, f);
  const payload = await sent(page);
  expect(payload).toMatchObject({ request_type: 'ersteinschaetzung', focus: 'ersteinschaetzung', website_url: 'https://example.test/', email: 'fixture@example.test', consent: '1' });
  expect(payload).not.toHaveProperty('name');
  expect(await page.evaluate(() => typeof window.dataLayer)).toBe('undefined');
});

test('assessment requires the URL on the client before sending', async ({ page }) => {
  const f = await setup(page, 'assessment');
  await page.fill('[name="website_url"]', '');
  await page.click(f.button);
  await expect(page.locator('[data-fp-feld="website_url"] [data-fp-fehler]')).toContainText('Adresse Ihrer Website');
  await expect(page.locator('[name="website_url"]')).toBeFocused();
  expect(await page.evaluate(() => window.requests.length)).toBe(0);
});

// Old links and cached pages still carry ?focus=ersteinschaetzung&url=…
test('closed assessment: an old link opens the project request, keeps the URL and reaches the endpoint', async ({ page }) => {
  await openContact(page, 'assessment_closed', contactUrl + '?focus=ersteinschaetzung&url=beispiel.de');
  await expect(page.locator('h1')).toHaveText('Ihre Anfrage landet bei mir.');
  await expect(page.locator('[name="request_type"]')).toHaveValue('project');
  await expect(page.locator('body')).not.toContainText(/Ersteinschätzung|Befunde|kostenlos/);
  await expect(page.locator('[name="website_url"]')).toHaveValue('https://beispiel.de');
  const log = await realEndpoint(page);
  await controller(page, fixtures.contact.scripts);
  await answer(page, 'focus', 'tracking');
  await answer(page, 'fp_lage', firstTrackingAnswer);
  await answer(page, 'timeline', 'this_week');
  await answer(page, 'budget', '');
  await page.fill('[name="email"]', 'fixture@example.test');
  await page.check('[name="consent"]');
  await page.click(fahrplan.button);
  await expect(page.locator(fahrplan.success)).toHaveClass(/is-success/);
  expect(log.payloads[0]).toMatchObject({ request_type: 'project', focus: 'tracking', website_url: 'https://beispiel.de' });
  expect(log.results[0].data.ok).toBe(true);
});

test('whitelabel takes utm_source and utm_campaign from the URL, like the contact form', async ({ page }) => {
  const f = await setup(page, 'whitelabel', { url: 'https://example.test/whitelabel-retainer/?utm_source=linkedin&utm_campaign=agentur-herbst' });
  await submit(page, f);
  expect(await sent(page)).toMatchObject({ ads_source: 'linkedin', utm_campaign: 'agentur-herbst', email: 'fixture@example.test' });
});

for (const kind of ['contact', 'assessment', 'sst', 'landingpage', 'whitelabel', 'marketcheck']) {
  test(`${kind} server validation marks the field and preserves inputs`, async ({ page }) => {
    const f = await setup(page, kind);
    const before = await values(page, f);
    await submit(page, f);
    await respond(page, 400, JSON.stringify({ ok: false, error: 'Bitte E-Mail prüfen.', message: 'Bitte E-Mail prüfen.', error_code: 'invalid_email', error_details: { field: 'email' } }));
    await expect(page.locator('[name="email"]')).toHaveAttribute('aria-invalid', 'true');
    await expect(page.locator('[name="email"]')).toBeFocused();
    await expect(page.locator('[data-fp-feld="email"] [data-fp-fehler]')).toContainText('Bitte E-Mail prüfen');
    await expect(page.locator(f.button)).toBeEnabled();
    expect(await values(page, f)).toEqual(before);
  });
}

test('a server error on an earlier answer reveals that question', async ({ page }) => {
  const f = await setup(page, 'contact');
  await submit(page, f);
  await respond(page, 400, '{"ok":false,"error":"Bitte Starttermin prüfen.","error_code":"invalid_timeline"}');
  await expect(step(page, 'zeit')).toBeVisible();
  await expect(step(page, 'zeit').locator('[data-fp-fehler]')).toContainText('Bitte Starttermin prüfen');
  await expect(page.locator('[name="email"]')).toHaveValue('fixture@example.test');
});

test('response body timeout, without AbortController, ignores a late body', async ({ page }) => {
  const f = await setup(page, 'contact');
  await page.evaluate(() => { window.AbortController = undefined; });
  const before = await values(page, f);
  await submit(page, f);
  await page.evaluate(() => window.requests[0].resolve({ ok: true, json: () => new Promise(resolve => { window.finishBody = resolve; }) }));
  await page.clock.fastForward(30001);
  await expect(page.locator(f.feedback)).toContainText('Antwort dauert zu lange');
  await expect(page.locator(f.button)).toBeEnabled();
  await page.evaluate(() => window.finishBody({ ok: true }));
  await expect(page.locator(f.feedback)).toContainText('nicht bestätigt');
  expect(await values(page, f)).toEqual(before);
});

test('contact native fetch confirms payload and rejects a proxy HTML response', async ({ page }) => {
  const f = await setup(page, 'contact');
  let payload;
  await page.route('**/wp-json/nexus/v1/contact-request', route => {
    payload = route.request().postDataJSON();
    return route.fulfill({ status: 200, contentType: 'text/html', body: '<html>Proxy</html>' });
  });
  await page.evaluate(() => { window.fetch = window.nativeFetch; });
  const before = await values(page, f);
  await page.click(f.button);
  await expect(page.locator(f.feedback)).toContainText('nicht bestätigt');
  expect(payload).toMatchObject({ request_type: 'project', focus: 'tracking', consent: '1', ads_source: 'fixture', company_website: '' });
  expect(await values(page, f)).toEqual(before);
  // The way out keeps the visitor's words: a prefilled mail.
  await expect(page.locator('[data-fp-panne-mail]')).toHaveAttribute('href', /^mailto:.+body=.*Tracking/);
});

test('answers move on by pointer, wait for the button by keyboard, and browser back goes one question back', async ({ page }) => {
  const f = await setup(page, 'contact', { url: contactUrl + '?type=project&focus=tracking', filled: false });
  await expect(step(page, 'lage')).toBeVisible();
  await expect(page.locator('[data-fp-weiter]')).toBeHidden();
  await page.locator('[name="fp_lage"]:not(:disabled)').first().focus();
  await page.keyboard.press('ArrowDown');
  await page.clock.fastForward(1000);
  await expect(step(page, 'lage')).toBeVisible();
  await expect(page.locator('[data-fp-weiter]')).toBeVisible();
  await page.keyboard.press('Enter');
  await expect(step(page, 'zeit')).toBeVisible();
  await expect(step(page, 'zeit').locator('.fp-frage')).toBeFocused();
  await answer(page, 'timeline', 'this_week');
  await expect(step(page, 'rahmen')).toBeVisible();
  await page.goBack();
  await expect(step(page, 'zeit')).toBeVisible();
  await expect(page.locator('[name="timeline"][value="this_week"]')).toBeChecked();
  await page.goForward();
  await expect(step(page, 'rahmen')).toBeVisible();
  await page.click('[data-fp-zu="lage"]');
  await expect(step(page, 'lage')).toBeVisible();
  expect(page.url()).toBe(contactUrl + '?type=project&focus=tracking');
  await expect(page.locator(f.button)).toBeHidden();
});

test('a double click answers one question, not two', async ({ page }) => {
  await setup(page, 'contact', { url: contactUrl + '?type=project&focus=tracking', filled: false });
  const label = page.locator('[name="fp_lage"]:not(:disabled)').first().locator('xpath=ancestor::label');
  await label.scrollIntoViewIfNeeded();
  const box = await label.boundingBox();
  const [x, y] = [box.x + box.width / 2, box.y + box.height / 2];
  await page.mouse.click(x, y);
  await expect(step(page, 'zeit')).toBeVisible();
  await page.mouse.click(x, y);
  await page.clock.fastForward(1000);
  await expect(step(page, 'zeit')).toBeVisible();
  await expect(page.locator('[name="timeline"]:checked')).toHaveCount(0);
});

test('browser back while sending still ends on the confirmation of this page', async ({ page }) => {
  await page.route('**/davor/', route => route.fulfill({ contentType: 'text/html', body: '<p>davor</p>' }));
  await page.goto('https://example.test/davor/');
  const f = await setup(page, 'whitelabel');
  const url = page.url();
  await submit(page, f);
  await page.goBack();
  await respond(page, 201, JSON.stringify({ ok: true, message: 'Angekommen.' }));
  await expect(page.locator(f.success)).toHaveClass(/is-success/);
  await page.waitForTimeout(300);
  expect(page.url()).toBe(url);
  await expect(page.locator(f.success)).toBeVisible();
});

test('addresses the server would silently alter are stopped in the form', async ({ page }) => {
  const f = await setup(page, 'whitelabel');
  for (const address of ['jürgen@web.de', 'max,muster@web.de']) {
    await page.fill('[name="email"]', address);
    await page.click(f.button);
    await expect(page.locator('[name="email"]')).toHaveAttribute('aria-invalid', 'true');
  }
  expect(await page.evaluate(() => window.requests.length)).toBe(0);
});

test('answers fly to their stop only where the stop shows text, and stay readable while sending', async ({ page }) => {
  const flights = async width => {
    await setup(page, 'contact', { url: contactUrl + '?type=project&focus=tracking', filled: false });
    await page.setViewportSize({ width, height: 900 });
    for (const file of ['system.css', 'fahrplan.css']) await page.addStyleTag({ path: css(file) });
    await page.evaluate(() => {
      window.flights = 0;
      new MutationObserver(changes => changes.forEach(change => change.addedNodes.forEach(node => { if (node.className === 'fp-flug') window.flights += 1; })))
        .observe(document.querySelector('[data-fahrplan]'), { childList: true });
    });
    await page.locator('[name="fp_lage"]:not(:disabled)').first().check();
    await expect(step(page, 'zeit')).toBeVisible();
    return page.evaluate(() => window.flights);
  };
  expect(await flights(390)).toBe(0);
  expect(await flights(1280)).toBe(1);

  const f = await setup(page, 'contact');
  const value = page.locator('[data-fp-halt="zeit"] [data-fp-wert]');
  const before = await value.textContent();
  await submit(page, f);
  expect(before).not.toBe('');
  await expect(value).toHaveText(before);
});

test('leaving the mail field by clicking the consent box never loses that click', async ({ page }) => {
  await setup(page, 'sst');
  // Without a website the form offers one from the mail domain, right above the box.
  await page.uncheck('[name="consent"]');
  await page.fill('[name="email"]', 'person@musterfirma.test');
  await page.locator('[name="consent"]').click();
  await expect(page.locator('[name="consent"]')).toBeChecked();
  await expect(page.locator('[data-fp-feld="website_url"] [data-fp-tipp] button')).toBeVisible();
});

test('typing help repairs a mistyped mail domain and offers the company website', async ({ page }) => {
  await setup(page, 'contact');
  await page.fill('[name="website_url"]', '');
  await page.fill('[name="email"]', 'person@gmial.com');
  await page.locator('[name="name"]').focus();
  await page.locator('[data-fp-feld="email"] [data-fp-tipp] button').click();
  await expect(page.locator('[name="email"]')).toHaveValue('person@gmail.com');
  await page.fill('[name="email"]', 'person@musterfirma.test');
  await page.locator('[name="name"]').focus();
  await page.locator('[data-fp-feld="website_url"] [data-fp-tipp] button').click();
  await expect(page.locator('[name="website_url"]')).toHaveValue('https://musterfirma.test');
});

for (const quick of [false, true]) {
  test(quick ? 'short question needs consent but no name' : 'guided selection survives back and retry without leaking previous topic', async ({ page }) => {
    const query = quick ? 'kurzfrage=1' : 'type=project';
    await openContact(page, 'website', contactUrl + '?' + query + '&utm_source=fixture&private=skip');
    await controller(page, fixtures.contact.scripts);
    const log = await realEndpoint(page, count => (!quick && count === 1 ? { status: 503, json: { ok: false, message: 'Bitte erneut versuchen.' } } : null));
    let message = 'Können Sie auch eine laufende Website betreuen?';
    if (quick) {
      await expect(page.locator('[name="name"]')).toHaveCount(0);
      await page.fill('[name="message"]', message);
    } else {
      const href = await page.locator('.fp-neben a').first().getAttribute('href');
      expect(href).toContain('kurzfrage=1');
      expect(href).toContain('utm_source=fixture');
      expect(href).not.toContain('private=');
      await answer(page, 'focus', 'website');
      await page.locator('[name="fp_lage"]:not(:disabled)').first().check();
      await expect(step(page, 'zeit')).toBeVisible();
      await page.click('[data-fp-zu="thema"]');
      await answer(page, 'focus', 'tracking');
      await expect(page.locator('[name="fp_lage"]:not(:disabled):checked')).toHaveCount(0);
      await answer(page, 'fp_lage', firstTrackingAnswer);
      message = 'Was soll bei der Messung besser werden? ' + firstTrackingAnswer;
      await expect(page.locator('[data-fp-halt="lage"] [data-fp-wert]')).toHaveText(firstTrackingAnswer);
      await answer(page, 'timeline', 'this_week');
      await answer(page, 'budget', '');
    }
    await page.fill('[name="email"]', 'fixture@example.test');
    await page.click(fahrplan.button);
    await expect(page.locator('[data-fp-feld="consent"] [data-fp-fehler]')).toBeVisible();
    expect(log.payloads).toHaveLength(0);
    await page.check('[name="consent"]');
    await page.click(fahrplan.button);
    if (!quick) {
      await expect(page.locator(fahrplan.feedback)).toContainText('Bitte erneut versuchen');
      await page.click(fahrplan.button);
    }
    await expect(page.locator(fahrplan.success)).toHaveClass(/is-success/);
    await expect(page.locator('[data-fp-zeile="frist"] dd')).toHaveText(/^bis /);
    const focus = quick ? 'question' : 'tracking';
    for (const payload of log.payloads) expect(payload).toMatchObject({
      focus, message, request_type: quick ? 'general' : 'project', contact_variant: 'guided', consent: '1',
    });
    const [result] = log.results;
    expect(result.status).toBe(201);
    expect(result.meta['1']).toMatchObject({ _nexus_contact_focus: focus, _nexus_contact_message: message });
    expect(result.meta['1']).not.toHaveProperty('_nexus_contact_name');
    expect(result.mails[0].body).toContain(message.split('?')[0]);
  });
}

for (const [focus, title, price, focusLabel, budget] of [
  ['landingpage', 'Landingpage für Ihr Angebot.', /€/, 'WordPress-Landingpage für ein Angebot', true],
  ['takeover', 'Ihre Website übernehmen.', /€/, 'WordPress-Übernahme-Check', false],
  ['seo', 'Technisches SEO für WordPress.', null, 'Technisches SEO', true],
]) {
  test(`${focus} entry keeps its product briefing through REST, CRM and mail`, async ({ page }) => {
    await openContact(page, focus, `${contactUrl}?type=project&focus=${focus}`);
    // The server-rendered page already carries the selection and useful copy.
    await expect(page.locator('h1')).toHaveText(title);
    await expect(page.locator('[name="focus"]:checked')).toHaveValue(focus);
    await expect(page.locator('[name="request_type"]')).toHaveValue('project');
    await expect(page.locator('.kontakt-wege a').first()).toHaveAttribute('href', 'https://cal.com/hasim-uener/30min?overlayCalendar=true');
    await expect(page.locator('.kontakt-wege a').nth(1)).toHaveAttribute('href', 'mailto:kontakt@hasimuener.de');

    const log = await realEndpoint(page);
    await controller(page, fixtures.contact.scripts);
    await expect(step(page, 'thema')).toBeHidden();
    await expect(step(page, 'lage')).toBeVisible();
    const own = page.locator('[name="fp_lage"][value="eigene"]:not(:disabled)');
    if (await own.count()) await own.check();
    const briefing = 'Bisherige Betreuung endet. Formular und Angebotsseite sollen verbessert werden.';
    await page.locator('[name="fp_text"]').fill(briefing);
    if (!budget && price) await expect(page.locator('[data-fp-festpreis]')).toHaveText(price);
    await next(page);
    await answer(page, 'timeline', 'this_week');
    if (budget) {
      await expect(step(page, 'rahmen')).toBeVisible();
      if (price) await expect(page.locator('[data-fp-preis]')).toHaveText(price);
      await answer(page, 'budget', '');
    }
    await page.fill('[name="name"]', 'Fixture Person');
    await page.fill('[name="email"]', 'fixture@example.test');
    await page.check('[name="consent"]');
    await page.click(fahrplan.button);
    await expect(page.locator(fahrplan.success)).toHaveClass(/is-success/);

    const [payload] = log.payloads;
    const [response] = log.results;
    expect(payload).toMatchObject({ request_type: 'project', focus, consent: '1' });
    expect(payload.message).toContain(briefing);
    expect(response.status).toBe(201);
    expect(response.meta['1']).toMatchObject({
      _nexus_contact_focus: focus,
      _nexus_contact_focus_label: focusLabel,
      _nexus_contact_source: 'project_request',
      _nexus_contact_message: payload.message,
    });
    expect(response.mails).toHaveLength(2);
    for (const mail of response.mails) expect(mail.body).toContain(focusLabel);
  });
}

test('unscoped project intake offers seven Vorhaben and asks each its own question', async ({ page }) => {
  await openContact(page, 'project', contactUrl + '?type=project');
  await controller(page, fixtures.contact.scripts);
  expect(await page.locator('[name="focus"]').evaluateAll(els => els.map(el => el.value))).toEqual([
    'website', 'landingpage_anfragestrecke', 'tracking', 'kampagnen', 'implementation_scope', 'energy', 'analyse_sonstiges',
  ]);
  const seen = new Set();
  for (const focus of ['website', 'landingpage_anfragestrecke', 'tracking', 'kampagnen', 'implementation_scope', 'energy', 'analyse_sonstiges']) {
    await answer(page, 'focus', focus);
    await expect(step(page, 'lage')).toBeVisible();
    await expect(step(page, 'lage').locator('.fp-frage:visible')).toHaveCount(1);
    seen.add(await step(page, 'lage').locator('.fp-frage:visible').textContent());
    // Every question leaves room for the visitor's own words.
    const own = page.locator('[name="fp_lage"][value="eigene"]:not(:disabled)');
    if (await own.count()) await own.check();
    await expect(page.locator('[name="fp_text"]')).toBeVisible();
    await page.click('[data-fp-zurueck]');
    await expect(step(page, 'thema')).toBeVisible();
  }
  expect(seen.size).toBeGreaterThanOrEqual(6);
});

test('a budget below the fixed price gets honest advice instead of a rejection', async ({ page }) => {
  await page.emulateMedia({ reducedMotion: 'reduce' });
  await openContact(page, 'project', contactUrl + '?type=project');
  await controller(page, fixtures.contact.scripts);
  const plan = await page.locator('[data-fp-plan]').evaluate(form => JSON.parse(form.dataset.fpPlan));
  const [focus, { klein }] = Object.entries(plan).find(([, entry]) => entry.klein.length && entry.rahmen === 'projekt' && entry.statt.wunsch);
  await answer(page, 'focus', focus);
  await page.locator('[name="fp_lage"]:not(:disabled)').first().check();
  await answer(page, 'timeline', 'this_week');
  await answer(page, 'budget', klein[0]);
  await expect(page.locator('[data-fp-rat]')).toBeInViewport();
  await page.clock.install();
  await expect(step(page, 'rahmen')).toBeVisible();
  const log = await realEndpoint(page);
  await page.click('[data-fp-rat-ja]');
  await page.fill('[name="email"]', 'fixture@example.test');
  await page.check('[name="consent"]');
  await page.click(fahrplan.button);
  await expect(page.locator(fahrplan.success)).toHaveClass(/is-success/);
  expect(log.payloads[0].budget).toBe(klein[0]);
  expect(log.payloads[0].message).toContain('Wunsch: ' + plan[focus].statt.wunsch);
  // The internal reading aid stays in the notification, never in the confirmation.
  expect(log.results[0].mails[0].body).toMatch(/>Einordnung</);
  expect(log.results[0].mails[1].body).not.toContain('Einordnung');
});

test('advice accepted for one project never travels to another', async ({ page }) => {
  await openContact(page, 'project', contactUrl + '?type=project');
  await controller(page, fixtures.contact.scripts);
  const plan = await page.locator('[data-fp-plan]').evaluate(form => JSON.parse(form.dataset.fpPlan));
  const small = Object.entries(plan).filter(([, entry]) => entry.klein.length && entry.rahmen === 'projekt');
  const [first, { statt }] = small.find(([, entry]) => entry.statt.wunsch);
  const budget = plan[first].klein[0];
  const [second] = small.find(([key, entry]) => key !== first && entry.klein.includes(budget));
  const log = await realEndpoint(page);
  await answer(page, 'focus', first);
  await page.locator('[name="fp_lage"]:not(:disabled)').first().check();
  await answer(page, 'timeline', 'this_week');
  await answer(page, 'budget', budget);
  await page.click('[data-fp-rat-ja]');
  await page.click('[data-fp-zu="thema"]');
  await answer(page, 'focus', second);
  await page.locator('[name="fp_lage"]:not(:disabled)').first().check();
  await expect(step(page, 'zeit')).toBeVisible();
  await next(page);
  // The advice of the new project shows again before the form moves on.
  await expect(page.locator('[data-fp-rat]')).toBeVisible();
  await expect(page.locator('[data-fp-weiter]')).toBeHidden();
  await page.click('[data-fp-rat-nein]');
  await page.fill('[name="email"]', 'fixture@example.test');
  await page.check('[name="consent"]');
  await page.click(fahrplan.button);
  await expect(page.locator(fahrplan.success)).toHaveClass(/is-success/);
  expect(log.payloads[0].focus).toBe(second);
  expect(log.payloads[0].message).not.toContain(statt.wunsch);
});

for (const focus of ['energy', 'sofortkontakt']) {
  test(`${focus} link opens on its own question`, async ({ page }) => {
    await openContact(page, focus, `${contactUrl}?type=project&focus=${focus}`);
    await controller(page, fixtures.contact.scripts);
    await expect(page.locator('[name="focus"]:checked')).toHaveValue(focus);
    await expect(step(page, 'thema')).toBeHidden();
    await expect(step(page, 'lage')).toBeVisible();
  });
}

test('whitelabel case link swaps form texts, validation and payload case', async ({ page }) => {
  const f = await setup(page, 'whitelabel', { url: 'https://example.test/whitelabel-retainer/', filled: false });
  const texts = await page.locator(f.form).evaluate(form => JSON.parse(form.dataset.wlCaseTexts));
  // A second visitor arrives through the link that names the later project.
  await page.goto('https://example.test/whitelabel-retainer/?case=vormerken');
  await page.setContent(hiddenStyle + f.html);
  await page.evaluate(() => {
    window.requests = [];
    window.fetch = (url, options) => new Promise(resolve => { window.requests.push({ url, options, resolve }); });
  });
  await controller(page, f.scripts);
  await expect(page.locator('[name="case"]:checked')).toHaveValue('vormerken');
  await expect(step(page, 'aufgabe')).toBeVisible();
  await expect(page.locator('[data-wl-frage]')).toHaveText(texts.vormerken.field);
  await expect(page.locator('#wl-task')).toHaveAttribute('placeholder', texts.vormerken.placeholder);
  await next(page);
  await expect(page.locator('[data-fp-feld="task"] [data-fp-fehler]')).toHaveText(texts.vormerken.error);
  await page.fill('[name="task"]', 'WordPress mit Elementor, im Frühjahr zwei Relaunches.');
  await next(page);
  await answer(page, 'timeframe', 'Noch offen');
  await page.fill('[name="email"]', 'fixture@example.test');
  await expect(page.locator(f.button)).toHaveText(texts.vormerken.submit);
  await submit(page, f);
  expect((await sent(page)).case).toBe('vormerken');
  await respond(page, 201, '{"ok":true,"case":"vormerken","message":"Danke, ihr seid vorgemerkt."}');
  await expect(page.locator('[data-fp-danke-text]')).toHaveText('Danke, ihr seid vorgemerkt.');
});

test('marketcheck tells resellers before they continue and counts anonymously', async ({ page }) => {
  await setup(page, 'marketcheck', { filled: false });
  await page.evaluate(() => {
    window.seen = [];
    window.addEventListener('nexus:solar-form', event => window.seen.push(event.detail));
  });
  await answer(page, 'solution_focus', 'photovoltaik');
  await answer(page, 'business_fit', 'resale_or_short_term');
  await page.clock.fastForward(1000);
  await expect(page.locator('[data-fp-rat]')).toBeVisible();
  await expect(step(page, 'projekte')).toBeVisible();
  await page.click('[data-fp-rat-nein]');
  await answer(page, 'sales_team_size', 'one');
  await answer(page, 'project_timing', 'sofort');
  await expect(step(page, 'betrieb')).toBeVisible();
  const events = await page.evaluate(() => window.seen);
  expect(events).toEqual([{ event: 'form_step_two', door: 'marktcheck' }]);
});

test('meta ads betreuung entry: visible offer, own budget question, server error, then success', async ({ page }) => {
  await openContact(page, 'meta_ads_betreuung', contactUrl + '?type=project&focus=meta_ads_betreuung&utm_source=akquise&utm_campaign=ausschreibung');
  // Server-rendered context: own heading, no Marktcheck way.
  await expect(page.locator('h1')).toHaveText('Ihre Meta-Kampagnen besprechen.');
  await expect(page.locator('[name="focus"]:checked')).toHaveValue('meta_ads_betreuung');
  expect(await page.locator('a[href*="marktcheck"], a[href*="solar-waermepumpen-leadgenerierung"]').count()).toBe(0);

  const events = [];
  await page.exposeFunction('recordFlow', name => events.push(name));
  await page.evaluate(() => { window.addEventListener('nexus:contact-form', event => window.recordFlow(event.detail.event)); });
  const log = await realEndpoint(page, count => (count === 1
    ? { status: 400, json: { ok: false, error: 'Bitte Werbebudget prüfen.', message: 'Bitte Werbebudget prüfen.', error_code: 'invalid_ad_budget' } } : null));
  await controller(page, fixtures.contact.scripts);

  const briefing = 'Kampagnen: Leadformulare und Website · Betreut bisher: Agentur · Einsatzgebiet: Region Hannover';
  const own = page.locator('[name="fp_lage"][value="eigene"]:not(:disabled)');
  if (await own.count()) await own.check();
  await page.locator('[name="fp_text"]').fill(briefing);
  await next(page);
  await answer(page, 'timeline', 'this_week');
  await expect(page.locator('[name="budget"]:not(:disabled)')).toHaveCount(0);
  await answer(page, 'ad_budget', '1000_5000');
  await page.fill('[name="name"]', 'Fixture Person');
  await page.fill('[name="email"]', 'fixture@example.test');

  // Client validation: no consent, no request, no success event.
  await page.click(fahrplan.button);
  await expect(page.locator('[name="consent"]')).toHaveAttribute('aria-invalid', 'true');
  expect(log.payloads).toHaveLength(0);

  // Server validation: the error lands on the budget question, still no success event.
  await page.check('[name="consent"]');
  await page.click(fahrplan.button);
  await expect(step(page, 'rahmen')).toBeVisible();
  await expect(page.locator('[data-fp-gruppe]:visible [data-fp-fehler]')).toContainText('Bitte Werbebudget prüfen');
  expect(events).not.toContain('form_submitted');

  await answer(page, 'ad_budget', '1000_5000');
  const more = page.locator('[data-fp-weiter]:visible');
  if (await more.count()) await more.click();
  await page.click(fahrplan.button);
  await expect(page.locator(fahrplan.success)).toHaveClass(/is-success/);
  expect(log.payloads[1]).toMatchObject({ request_type: 'project', focus: 'meta_ads_betreuung', ad_budget: '1000_5000', consent: '1', ads_source: 'akquise', utm_campaign: 'ausschreibung' });
  expect(log.payloads[1].message).toContain(briefing);
  const [accepted] = log.results;
  expect(accepted.status).toBe(201);
  expect(accepted.meta['1']).toMatchObject({ _nexus_contact_focus: 'meta_ads_betreuung', _nexus_contact_focus_label: 'Meta-Ads-Betreuung für PV-Betriebe' });
  for (const mail of accepted.mails) expect(mail.body).toContain('Meta-Ads-Betreuung für PV-Betriebe');
  expect(events.filter(name => name === 'form_validation_error').length).toBeGreaterThan(0);
  expect(events.filter(name => name === 'form_submitted')).toHaveLength(1);
  for (const name of ['step_message', 'step_timeline', 'step_budget', 'step_identity']) expect(events).toContain(name);
});

test('performance page link preselects Kampagnen and asks for the ad budget', async ({ page }) => {
  await openContact(page, 'kampagnen', contactUrl + '?type=project&focus=kampagnen');
  await controller(page, fixtures.contact.scripts);
  await expect(page.locator('h1')).toHaveText('Ihre Werbung betreuen lassen.');
  await expect(page.locator('[name="focus"]:checked')).toHaveValue('kampagnen');
  await expect(page.locator('[name="budget"]:not(:disabled)')).toHaveCount(0);
  expect(await page.locator('[name="ad_budget"]:not(:disabled)').count()).toBeGreaterThan(2);
});

test('WooCommerce shop URL preselects the shop focus and submits', async ({ page }) => {
  const shop = pageHtml('render-page.php', 'woocommerce', 'page-woocommerce-agentur-hannover.php');
  await page.route('**/*', route => {
    const url = new URL(route.request().url());
    if (url.pathname === '/kontakt/') {
      return route.fulfill({ contentType: 'text/html; charset=utf-8', body: hiddenStyle + contactHtml('woocommerce', url.search.slice(1)) });
    }
    return route.fulfill({ contentType: 'text/html; charset=utf-8', body: url.pathname === '/woocommerce-agentur-hannover/' ? shop : '' });
  });
  await page.goto('https://hasimuener.de/woocommerce-agentur-hannover/');
  await expect(page.locator('#hero .tun')).toHaveAttribute('href', 'https://hasimuener.de/kontakt/?type=project&focus=woocommerce');
  await page.fill('#shop-url', 'shop.example.test');
  await page.click('#shop-url + button');
  await expect(page).toHaveURL('https://hasimuener.de/kontakt/?type=project&focus=woocommerce&url=shop.example.test');
  const log = await realEndpoint(page);
  await controller(page, fixtures.contact.scripts);
  await expect(page.locator('[name="focus"]:checked')).toHaveValue('woocommerce');
  await expect(page.locator('#contact-title')).toHaveText('Ihr WooCommerce-Shop.');
  await expect(page.locator('[name="website_url"]')).toHaveValue('https://shop.example.test');
  const own = page.locator('[name="fp_lage"][value="eigene"]:not(:disabled)');
  if (await own.count()) await own.check();
  await page.fill('[name="fp_text"]', 'Bestehender Shop, etwa 200 Produkte, die Kasse soll schneller werden.');
  await next(page);
  await answer(page, 'timeline', 'this_week');
  await answer(page, 'budget', '');
  await page.fill('[name="email"]', 'fixture@example.test');
  await page.check('[name="consent"]');
  await page.click(fahrplan.button);
  await expect(page.locator(fahrplan.success)).toHaveClass(/is-success/);
  expect(log.results[0].status).toBe(201);
  expect(log.payloads[0].website_url).toBe('https://shop.example.test');
});

// Every question of every form, at phone, tablet and desktop widths: nothing
// may stick out of the card, be hard to read or make the page scroll sideways.
for (const kind of ['contact', 'assessment', 'sst', 'landingpage', 'whitelabel', 'marketcheck']) {
  test(`${kind} stays inside its card at every width`, async ({ page }) => {
    await page.emulateMedia({ reducedMotion: 'reduce' });
    await setup(page, kind, { filled: false });
    await page.addStyleTag({ content: '*,*::before,*::after{box-sizing:border-box}body{margin:0;padding:0 16px}a{color:inherit}' }); // Links take their colour from the page.
    for (const file of ['system.css', 'fahrplan.css']) await page.addStyleTag({ path: css(file) });
    for (const width of [320, 390, 768, 1024, 1440]) {
      await page.setViewportSize({ width, height: 900 });
      const parts = await page.locator('.fp-karte').locator('[data-fp-schritt], [data-fp-danke]').count();
      for (let index = 0; index < parts; index += 1) {
        const name = await page.evaluate(index => {
          const parts = [...document.querySelectorAll('.fp-karte [data-fp-schritt], .fp-karte [data-fp-danke]')];
          parts.forEach((part, other) => { part.hidden = other !== index; });
          const radio = parts[index].querySelector('input[type="radio"]:not(:disabled)');
          if (radio) radio.checked = true;
          // Colours fade over; the check needs the final ones.
          document.getAnimations().forEach(animation => animation.finish());
          return parts[index].dataset.fpSchritt || 'danke';
        }, index);
        expect(await page.evaluate(sichtpruefung), `${name} ${width} px`).toEqual([]);
        expect(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth), `${name} ${width} px sideways`).toBe(true);
      }
    }
  });
}
