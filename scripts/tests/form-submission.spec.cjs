const { test, expect } = require('@playwright/test');
const path = require('node:path');
const { execFileSync } = require('node:child_process');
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

// Actual contact PHP template; small native fixtures for the adjacent forms.
const contactHtml = kind => execFileSync('php', [path.join(__dirname, 'render-contact.php'), kind], { encoding: 'utf8' });

const fixtures = {
  contact: { script: 'contact.js', html: contactHtml('contact'), form: '[data-contact-form]', feedback: '[data-contact-feedback]', button: '[data-contact-submit]' },
  assessment: { script: 'contact.js', html: contactHtml('assessment'), form: '[data-contact-form]', feedback: '[data-contact-feedback]', button: '[data-contact-submit]' },
  whitelabel: {
    script: 'whitelabel.js', form: '[data-wl-request-form]', feedback: '[data-wl-feedback]', button: '[data-wl-submit]',
    html: `<div data-wl-error-summary class="is-hidden" tabindex="-1"><ul data-wl-error-list></ul></div>
      <form data-wl-request-form action="https://example.test/wp-json/nexus/v1/whitelabel-request" novalidate>
      <textarea id="wl-task" name="task"></textarea><input id="wl-email" name="email" type="email">
      <input data-wl-case name="case" value="aufgabe" hidden>
      <input type="hidden" name="ads_source" id="wl-ads-source" value=""><input type="hidden" name="utm_campaign" id="wl-utm-campaign" value="">
      <button data-wl-submit>Aufgabe senden</button>
      <div data-wl-feedback role="status"></div></form>`,
  },
  blog: {
    script: 'blog-notify.js', form: '[data-blog-notify-form]', feedback: '[data-blog-notify-feedback]', button: 'button[type="submit"]',
    html: `<form data-blog-notify-form><input name="email" type="email"><input name="nonce" value="fixture-nonce" hidden>
      <button type="submit">Neue Artikel erhalten</button><div data-blog-notify-feedback role="status"></div></form>`,
  },
  marketcheck: {
    script: 'solar-marketcheck-compact.js', form: '.mc2-form', feedback: '.mc2-submit-error', button: '.mc2-primary[type="submit"]',
    html: '<div class="solara-landing"><div id="sol-quiz-mount"></div></div>',
  },
};

async function setup(page, kind, { url = 'https://example.test/kontakt/?utm_source=fixture', referer } = {}) {
  const fixture = fixtures[kind];
  // No real server, cookies, CRM or mail: every network attempt is intercepted.
  await page.route('**/*', route => route.fulfill({ contentType: 'text/html', body: '<html></html>' }));
  await page.goto(url, { referer });
  await page.setContent('<style>.is-hidden,[hidden]{display:none!important}</style>' + fixture.html);
  await page.clock.install();
  await page.evaluate(() => {
    window.NexusContactConfig = { restEndpoint: '/wp-json/nexus/v1/contact-request' };
    window.NexusBlogNotifyConfig = { restEndpoint: '/wp-json/nexus/v1/blog-subscribe' };
    window.NexusMarktcheckConfig = { restEndpoint: '/wp-json/nexus/v1/audit-request' };
    window.requests = [];
    window.nativeFetch = window.fetch;
    window.fetch = (url, options) => new Promise((resolve, reject) => {
      // Deliberately ignore abort: prove late transport completions cannot touch UI.
      window.requests.push({ url, options, resolve, reject });
    });
  });
  await page.addScriptTag({ path: js('nexus-core.js') });
  await page.addScriptTag({ path: js(fixture.script) });
  if (kind === 'marketcheck') {
    for (const [name, value] of Object.entries({ solution_focus: 'photovoltaik', business_fit: 'founder_led_regional', sales_team_size: 'one', project_timing: 'sofort' })) {
      await page.selectOption(`[name="${name}"]`, value);
    }
    await page.click(fixture.button);
    await page.fill('[name="company"]', 'Fixture GmbH');
    await page.fill('[name="name"]', 'Fixture Person');
    await page.selectOption('[name="position"]', 'Geschäftsführung / Inhaber');
    await page.fill('[name="postal_code"]', '30159');
    await page.check('[name="consent_privacy"]');
  } else if (kind === 'assessment') {
    // Kurzformular: URL, Ziel (optional), E-Mail, Einwilligung. Kein Weiter, kein Name.
    await page.fill('[name="website_url"]', 'https://example.test/');
    await page.check('[name="consent"]');
  } else if (kind === 'contact') {
    await page.fill('[name="website_url"]', 'https://example.test/');
    await page.fill('[name="message"]', 'Bitte das bestehende Tracking prüfen.');
    await page.click('[data-contact-next]');
    await page.fill('[name="name"]', 'Fixture Person');
    await page.check('[name="consent"]');
  } else if (kind === 'whitelabel') {
    await page.fill('[name="task"]', 'Bitte das bestehende Tracking prüfen.');
  }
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

async function submit(page, fixture) {
  await page.click(fixture.button);
  await expect.poll(() => page.evaluate(() => window.requests.length)).toBe(1);
  await expect(page.locator(fixture.button)).toBeDisabled();
}

const gbpLandingPath = '/wordpress-agentur-hannover/?utm_source=google&utm_medium=organic&utm_campaign=google_business_profile';
const contactUrl = 'https://example.test/kontakt/';

test('contact reads origin fields only on submit and keeps attribution out of storage', async ({ page, context }) => {
  const url = contactUrl + '?type=project&focus=tracking&utm_source=linkedin&utm_medium=organic&utm_campaign=hannover';
  const fixture = await setup(page, 'contact', { url, referer: 'https://referrer.test/article?private=discard#fragment' });
  for (const name of ['landing_page_url', 'entry_page_url', 'previous_internal_url', 'referrer_url', 'ads_source', 'utm_medium', 'utm_campaign']) {
    await expect(page.locator(`[name="${name}"]`)).toHaveValue('');
  }
  expect(await page.evaluate(() => window.requests.length)).toBe(0);
  expect(await page.evaluate(() => [localStorage.length, sessionStorage.length])).toEqual([0, 0]);

  await submit(page, fixture);
  const payload = await page.evaluate(() => JSON.parse(window.requests[0].options.body));
  expect(payload).toMatchObject({
    landing_page_url: contactUrl, entry_page_url: contactUrl, previous_internal_url: '',
    referrer_url: 'https://referrer.test/article', ads_source: 'linkedin', utm_medium: 'organic', utm_campaign: 'hannover',
    request_type: 'project', focus: 'tracking', consent: '1',
  });
  expect(JSON.stringify(payload)).not.toContain('private=');
  await expect(page.locator('[name="utm_campaign"]')).toHaveValue('hannover');
  expect(await page.evaluate(() => [localStorage.length, sessionStorage.length])).toEqual([0, 0]);
  expect(await context.cookies()).toEqual([]);
  expect(page.url()).toBe(url);
});

test('contact retains the known internal page without inventing an earlier entry', async ({ page }) => {
  const fixture = await setup(page, 'contact', { url: contactUrl, referer: 'https://example.test/wordpress-agentur-hannover/?private=discard#woocommerce' });
  await submit(page, fixture);
  const payload = await page.evaluate(() => JSON.parse(window.requests[0].options.body));
  expect(payload).toMatchObject({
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
  const payload = await page.evaluate(() => JSON.parse(window.requests[1].options.body));
  expect(payload).toMatchObject({ ads_source: 'current', utm_medium: '', utm_campaign: '' });
});

for (const [label, url, refererOrigin, expected] of [
  ['keeps the GBP campaign', contactUrl, 'https://example.test', { ads_source: 'google', utm_medium: 'organic', utm_campaign: 'google_business_profile' }],
  ['preserves explicit attribution', contactUrl + '?utm_source=direct&utm_campaign=explicit', 'https://example.test', { ads_source: 'direct', utm_campaign: 'explicit' }],
  ['ignores external referrers', contactUrl, 'https://elsewhere.test', { ads_source: '', utm_campaign: '' }],
]) {
  test(`contact ${label}`, async ({ page }) => {
    const fixture = await setup(page, 'contact', { url, referer: refererOrigin + gbpLandingPath });
    await submit(page, fixture);
    const payload = await page.evaluate(() => JSON.parse(window.requests[0].options.body));
    expect(payload).toMatchObject(expected);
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
    for (const [label, body] of malformed) {
      test(`rejects ${label} with HTTP 200`, async ({ page }) => {
        const f = await setup(page, kind);
        const before = await values(page, f);
        await submit(page, f);
        await respond(page, 200, body);
        await expect(page.locator(f.feedback)).toContainText('nicht bestätigt');
        await expect(page.locator(f.button)).toBeEnabled();
        expect(await values(page, f)).toEqual(before);
        await expect(page.locator('.is-success, .mc2-success')).toHaveCount(0);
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
        if (kind === 'marketcheck') {
          await expect(page.locator('.mc2-success')).toBeVisible();
          await expect(page.locator(f.form)).toHaveCount(0);
        } else {
          await expect(page.locator(f.feedback)).toHaveClass(/is-success/);
          await expect(page.locator('[name="email"]')).toHaveValue('');
          await expect(page.locator(f.button)).toBeEnabled();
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
      await expect(page.locator('.is-success, .mc2-success')).toHaveCount(0);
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
      await expect(page.locator('.is-success, .mc2-success')).toHaveCount(0);
      await respond(page, 429, '{"ok":false,"error":"Bitte später.","message":"Bitte später."}', 1);
      await expect(page.locator(f.feedback)).toContainText('Bitte später');
      await expect(page.locator(f.button)).toBeEnabled();
    });
  });
}

test('assessment short form: three fields, canonical copy, request_type, no browser event sink', async ({ page }) => {
  const f = await setup(page, 'assessment');
  await expect(page.locator('h1')).toHaveText('Welche Website soll ich mir ansehen?');
  await expect(page.locator('.contact-after__text')).toContainText('antworte innerhalb von 24 Stunden werktags');
  await expect(page.locator(f.button)).toHaveText('Drei Befunde anfordern');
  await expect(page.locator('.contact-form__promise')).toHaveText('Antwort innerhalb von 24 Stunden werktags. Passt die Seite nicht zu meiner Arbeit, sage ich das direkt.');
  await expect(page.locator('.contact-form__aux-link')).toContainText('Lieber direkt Termin buchen');
  // Sichtbare Eingaben: genau URL, Ziel, E-Mail (plus die Datenschutz-Checkbox).
  const visible = await page.locator(f.form).evaluate(form => [...form.querySelectorAll('input, select, textarea')]
    .filter(control => control.type !== 'hidden' && control.type !== 'radio' && !control.closest('.contact-form__honeypot') && control.type !== 'checkbox')
    .map(control => control.name));
  expect(visible).toEqual(['website_url', 'message', 'email']);
  await expect(page.locator('[name="name"], [data-contact-focus-select], [data-contact-step="identity"]')).toHaveCount(0);
  await expect(page.locator('[name="website_url"]')).toHaveAttribute('type', 'url');
  await expect(page.locator('[name="website_url"]')).toHaveAttribute('required', '');
  await expect(page.locator('[name="message"]')).not.toHaveAttribute('required', '');
  await submit(page, f);
  const payload = await page.evaluate(() => JSON.parse(window.requests[0].options.body));
  expect(payload).toMatchObject({ request_type: 'ersteinschaetzung', focus: 'ersteinschaetzung', website_url: 'https://example.test/', email: 'fixture@example.test', consent: '1' });
  expect(payload).not.toHaveProperty('name');
  expect(await page.evaluate(() => typeof window.dataLayer)).toBe('undefined');
});

test('whitelabel takes utm_source and utm_campaign from the URL into hidden fields, like the contact form', async ({ page }) => {
  await page.route('**/*', route => route.fulfill({ contentType: 'text/html', body: '<html></html>' }));
  await page.goto('https://example.test/whitelabel-retainer/?utm_source=linkedin&utm_campaign=agentur-herbst');
  await page.setContent('<style>[hidden]{display:none!important}</style>' + fixtures.whitelabel.html);
  await page.evaluate(() => {
    window.requests = [];
    window.fetch = (url, options) => new Promise(resolve => { window.requests.push({ url, options, resolve }); });
  });
  await page.addScriptTag({ path: js('nexus-core.js') });
  await page.addScriptTag({ path: js('whitelabel.js') });
  await expect(page.locator('#wl-ads-source')).toHaveValue('linkedin');
  await expect(page.locator('#wl-utm-campaign')).toHaveValue('agentur-herbst');
  await page.fill('[name="task"]', 'Bitte das bestehende Tracking prüfen.');
  await page.fill('[name="email"]', 'fixture@example.test');
  await page.click('[data-wl-submit]');
  await expect.poll(() => page.evaluate(() => window.requests.length)).toBe(1);
  const payload = await page.evaluate(() => JSON.parse(window.requests[0].options.body));
  expect(payload).toMatchObject({ ads_source: 'linkedin', utm_campaign: 'agentur-herbst', email: 'fixture@example.test' });
});

test('assessment requires the URL on the client before sending', async ({ page }) => {
  const f = await setup(page, 'assessment');
  await page.fill('[name="website_url"]', '');
  await page.click(f.button);
  await expect(page.locator('#contact-website-error')).toContainText('Adresse Ihrer Website');
  expect(await page.evaluate(() => window.requests.length)).toBe(0);
});

for (const kind of ['contact', 'assessment', 'whitelabel', 'marketcheck']) {
  test(`${kind} server validation marks the field and preserves inputs`, async ({ page }) => {
    const f = await setup(page, kind);
    const before = await values(page, f);
    await submit(page, f);
    await respond(page, 400, JSON.stringify({ ok: false, error: 'Bitte E-Mail prüfen.', message: 'Bitte E-Mail prüfen.', error_code: 'invalid_email', error_details: { field: 'email' } }));
    await expect(page.locator('[name="email"]')).toHaveAttribute('aria-invalid', 'true');
    await expect(page.locator(f.button)).toBeEnabled();
    await expect(page.locator(kind === 'marketcheck' ? '[data-field="email"] .mc2-error' : f.feedback)).toContainText('Bitte E-Mail prüfen');
    expect(await values(page, f)).toEqual(before);
  });
}

for (const kind of ['contact', 'assessment']) {
  test(`${kind} website validation reveals the earlier step`, async ({ page }) => {
    const f = await setup(page, kind);
    const before = await values(page, f);
    await submit(page, f);
    await respond(page, 400, '{"ok":false,"error":"Bitte Website prüfen.","error_code":"invalid_website"}');
    await expect(page.locator('[name="website_url"]')).toHaveAttribute('aria-invalid', 'true');
    await expect(page.locator('[name="website_url"]')).toBeVisible();
    await expect(page.locator('[name="website_url"]')).toBeFocused();
    expect(await values(page, f)).toEqual(before);
    await expect(page.locator('[data-contact-next]')).toBeEnabled();
  });
}

test('local validation keeps the assessment URL required and project message required', async ({ page }) => {
  for (const kind of ['contact', 'assessment']) {
    const f = await setup(page, kind);
    const field = kind === 'assessment' ? 'website_url' : 'message';
    // Die Kurzvariante hat nur einen Schritt: kein Zurueck, Pruefung beim Absenden.
    if (kind === 'contact') await page.click('[data-contact-prev]');
    await page.fill(`[name="${field}"]`, '');
    await page.click(kind === 'assessment' ? f.button : '[data-contact-next]');
    await expect(page.locator(`[name="${field}"]`)).toHaveAttribute('aria-invalid', 'true');
    expect(await page.evaluate(() => window.requests.length)).toBe(0);
    await expect(page.locator(f.button)).toBeEnabled();
  }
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
  await expect(page.locator(f.button)).toBeEnabled();
});

test('unscoped project still advances from topic to message to identity', async ({ page }) => {
    await page.route('**/*', route => route.fulfill({ contentType: 'text/html', body: contactHtml('project') }));
    await page.goto('https://example.test/kontakt/?type=project');
    await page.evaluate(() => { window.NexusContactConfig = { restEndpoint: '/wp-json/nexus/v1/contact-request' }; });
    await page.addScriptTag({ path: js('nexus-core.js') });
    await page.addScriptTag({ path: js('contact.js') });
    await page.click('[data-contact-topic="tracking"]');
    await expect(page.locator('[name="message"]')).toBeVisible();
    await page.fill('[name="message"]', 'Bitte das bestehende Tracking prüfen.');
    await page.click('[data-contact-next]');
    await expect(page.locator('[name="email"]')).toBeVisible();
    await expect(page.locator(fixtures.contact.button)).toBeVisible();
});

for (const quick of [false, true]) {
  test(quick ? 'short question needs consent but no name' : 'guided selection survives back and retry without leaking previous topic', async ({ page }) => {
    const query = quick ? 'kurzfrage=1' : 'type=project';
    const html = execFileSync('php', [path.join(__dirname, 'render-contact.php'), 'website', query], { encoding: 'utf8' });
    await page.route('**/*', route => route.fulfill({ contentType: 'text/html', body: html }));
    await page.goto('https://example.test/kontakt/?' + query + '&utm_source=fixture&private=skip');
    await page.evaluate(() => { window.NexusContactConfig = { restEndpoint: '/wp-json/nexus/v1/contact-request' }; });
    for (const file of ['nexus-core.js', 'contact.js']) await page.addScriptTag({ path: js(file) });
    let result;
    const attempts = [];
    await page.route('**/wp-json/nexus/v1/contact-request', async route => {
      const payload = route.request().postDataJSON();
      attempts.push(payload);
      if (!quick && attempts.length === 1) {
        return route.fulfill({ status: 503, json: { message: 'Bitte erneut versuchen.' } });
      }
      result = JSON.parse(execFileSync('php', [path.join(__dirname, 'submit-website-fixture.php')], {
        input: JSON.stringify(payload), encoding: 'utf8',
      }));
      return route.fulfill({ status: result.status, json: result.data });
    });
    let message = 'Können Sie auch eine laufende Website betreuen?';
    if (quick) {
      await expect(page.locator('[name="name"]')).toHaveCount(0);
      await page.fill('[name="message"]', message);
    } else {
      const href = await page.locator('.contact-quick').getAttribute('href');
      expect(href).toContain('kurzfrage=1');
      expect(href).toContain('utm_source=fixture');
      expect(href).not.toContain('private=');
      await page.click('[data-contact-topic="website"]');
      const first = page.locator('[data-contact-answers] button').first();
      await first.click();
      await page.click('[data-contact-prev]');
      await page.click('[data-contact-topic="tracking"]');
      await expect(first).toHaveAttribute('aria-pressed', 'false');
      await first.click();
      message = 'Was soll bei der Messung besser werden? Tracking neu einrichten';
      await page.click('[data-contact-next]');
      await expect(page.locator('[data-contact-summary]')).toContainText('Tracking neu einrichten');
      await page.click('[data-contact-prev]');
      await expect(first).toHaveAttribute('aria-pressed', 'true');
      await page.click('[data-contact-next]');
    }
    await page.fill('[name="email"]', 'fixture@example.test');
    await page.click('[data-contact-submit]');
    await expect(page.locator('#contact-consent-error')).toBeVisible();
    expect(attempts).toHaveLength(0);
    await page.check('[name="consent"]');
    await page.click('[data-contact-submit]');
    if (!quick) {
      await expect(page.locator('[data-contact-feedback]')).toHaveClass(/is-error/);
      await page.click('[data-contact-submit]');
    }
    await expect(page.locator('[data-contact-feedback]')).toHaveClass(/is-success/);
    const focus = quick ? 'question' : 'tracking';
    for (const payload of attempts) expect(payload).toMatchObject({
      focus, message, request_type: quick ? 'general' : 'project', contact_variant: 'guided', consent: '1',
    });
    expect(result.status).toBe(201);
    expect(result.meta['1']).toMatchObject({ _nexus_contact_focus: focus, _nexus_contact_message: message });
    expect(result.meta['1']).not.toHaveProperty('_nexus_contact_name');
    expect(result.mails[0].body).toContain(message);
  });
}

for (const [focus, label, help, submitLabel, focusLabel] of [
  ['landingpage', 'Angebot, Besucherquelle und Termin', 'woher kommen die Besucher', 'Landingpage anfragen', 'WordPress-Landingpage für ein Angebot'],
  ['takeover', 'Website und Anlass der Übernahme', 'Bitte keine Passwörter', 'Übernahme-Check anfragen', 'WordPress-Übernahme-Check'],
  ['seo', 'Website, betroffene Seiten und beobachtetes Problem', 'Umfang und Preis', 'SEO-Projekt anfragen', 'Technisches SEO'],
]) {
  test(`${focus} entry keeps its product briefing through REST, CRM and mail`, async ({ page }) => {
    const html = '<style>.is-hidden,[hidden]{display:none!important}</style>' + contactHtml(focus);
    await page.route('**/*', route => route.fulfill({ contentType: 'text/html; charset=utf-8', body: html }));
    await page.goto(`https://example.test/kontakt/?type=project&focus=${focus}`);

    // The server-rendered page already carries the selection and useful copy.
    await expect(page.locator('[name="focus"]')).toHaveValue(focus);
    await expect(page.locator('[name="request_type"]')).toHaveValue('project');
    await expect(page.locator('[data-contact-step="focus"]')).toHaveAttribute('data-contact-step-skip', 'true');
    await expect(page.locator('[data-contact-message-label]')).toHaveText(label);
    await expect(page.locator('.contact-alternatives a').first()).toHaveAttribute('href', 'https://cal.com/hasim-uener/30min?overlayCalendar=true');
    await expect(page.locator('.contact-alternatives a').last()).toHaveAttribute('href', 'mailto:kontakt@hasimuener.de');

    let response;
    let payload;
    await page.route('**/wp-json/nexus/v1/contact-request', async route => {
      payload = route.request().postDataJSON();
      response = JSON.parse(execFileSync('php', [path.join(__dirname, 'submit-website-fixture.php')], {
        input: JSON.stringify(payload), encoding: 'utf8',
      }));
      await route.fulfill({ status: response.status, contentType: 'application/json', body: JSON.stringify(response.data) });
    });
    await page.evaluate(() => { window.NexusContactConfig = { restEndpoint: '/wp-json/nexus/v1/contact-request' }; });
    for (const file of ['nexus-core.js', 'contact.js']) await page.addScriptTag({ path: js(file) });

    await expect(page.locator('[data-contact-message-help]')).toContainText(help);
    await expect(page.locator('[data-contact-step="focus"]')).toBeHidden();
    await expect(page.locator('[data-contact-step-label]').first()).toHaveText('Schritt 1 von 2 - Ausgangslage');
    const briefing = 'Website: https://example.test/ · Bisherige Betreuung endet. Formular und Angebotsseite sollen verbessert werden.';
    await page.locator('[name="message"]').fill(briefing);
    await page.locator('[data-contact-next]').click();
    await expect(page.locator('[data-contact-summary]')).toContainText(focusLabel);
    await page.locator('[name="name"]').fill('Fixture Person');
    await page.locator('[name="email"]').fill('fixture@example.test');
    await page.locator('[name="consent"]').check();
    await expect(page.locator('[data-contact-submit]')).toHaveText(submitLabel);
    await page.locator('[data-contact-submit]').click();
    await expect(page.locator('[data-contact-feedback]')).toHaveClass(/is-success/);

    expect(payload).toMatchObject({ request_type: 'project', focus, message: briefing, consent: '1' });
    expect(response.status).toBe(201);
    expect(response.meta['1']).toMatchObject({
      _nexus_contact_focus: focus,
      _nexus_contact_focus_label: focusLabel,
      _nexus_contact_source: 'project_request',
      _nexus_contact_message: briefing,
    });
    expect(response.mails).toHaveLength(2);
    for (const mail of response.mails) expect(mail.body).toContain(focusLabel);
  });

}

test('unscoped project intake offers seven Vorhaben and switches their copy', async ({ page }) => {
  await page.route('**/*', route => route.fulfill({ contentType: 'text/html; charset=utf-8', body: contactHtml('project') }));
  await page.goto('https://example.test/kontakt/?type=project');
  await page.evaluate(() => { window.NexusContactConfig = { restEndpoint: '/wp-json/nexus/v1/contact-request' }; });
  for (const file of ['nexus-core.js', 'contact.js']) await page.addScriptTag({ path: js(file) });
  expect(await page.locator('[name="focus"] option:not([value=""])').evaluateAll(els => els.map(el => [el.value, el.textContent]))).toEqual([
    ['website', 'Website oder Relaunch'],
    ['landingpage_anfragestrecke', 'Landingpage oder Anfragestrecke'],
    ['tracking', 'Tracking und Messung'],
    ['kampagnen', 'Google Ads oder Meta betreuen lassen'],
    ['implementation_scope', 'Bestehende Website übernehmen, warten, weiterentwickeln'],
    ['energy', 'Anfragesystem Solar und Wärmepumpe'],
    ['analyse_sonstiges', 'Analyse oder etwas anderes'],
  ]);
  await page.click('[data-contact-topic="website"]');
  await expect(page.locator('[name="message"]')).toBeVisible();
  await expect(page.locator('[data-contact-message-label]')).toHaveText('Ihr Angebot und gewünschter Starttermin');
  await page.locator('[name="message"]').fill('Eine Landingpage für unsere Beratung, Besucher aus Google Ads.');
  await page.locator('[data-contact-next]').click();
  await expect(page.locator('[data-contact-submit]')).toHaveText('Website-Projekt anfragen');
  // Returning to the topic must replace the previous option's copy and label.
  for (const [focus, label, submitLabel] of [
    ['landingpage_anfragestrecke', 'Kurzbeschreibung', 'Projekt anfragen'],
    ['tracking', 'Website, Messziel und aktuelles Setup', 'Tracking anfragen'],
    ['kampagnen', 'Angebot, laufende Werbung und Ziel', 'Betreuung anfragen'],
    ['implementation_scope', 'Kurzbeschreibung', 'Projekt anfragen'],
    ['energy', 'Zielgebiet, Anfragequellen und Start', 'Anfragesystem anfragen'],
    ['analyse_sonstiges', 'Kurzbeschreibung', 'Projekt anfragen'],
  ]) {
    await page.locator('[data-contact-prev]').click();
    await page.locator('[data-contact-prev]').click();
    await page.click('[data-contact-topic="' + focus + '"]');
    await expect(page.locator('[name="message"]')).toBeVisible();
    await expect(page.locator('[data-contact-message-label]')).toHaveText(label);
    await expect(page.locator('[data-contact-message-help]')).not.toContainText('Der Check kostet');
    await expect(page.locator('[name="message"]')).toHaveValue('Eine Landingpage für unsere Beratung, Besucher aus Google Ads.');
    await page.locator('[data-contact-next]').click();
    await expect(page.locator('[data-contact-submit]')).toHaveText(submitLabel);
  }
});

for (const [focus, label, help, placeholder] of [
  ['energy', 'Zielgebiet, Anfragequellen und Start', 'In welcher Region', 'Zielgebiet:'],
  ['sofortkontakt', 'Anfragequellen, CRM und Rückruf', 'wer übernimmt den Rückruf', 'Unser CRM:'],
]) {
  test(`${focus} keeps its product briefing after the contact controller initializes`, async ({ page }) => {
    await page.route('**/*', route => route.fulfill({ contentType: 'text/html; charset=utf-8', body: contactHtml(focus) }));
    await page.goto(`https://example.test/kontakt/?type=project&focus=${focus}`);
    await expect(page.locator('[data-contact-message-label]')).toHaveText(label);
    await expect(page.locator('[data-contact-message-help]')).toContainText(help);
    await page.evaluate(() => { window.NexusContactConfig = { restEndpoint: '/wp-json/nexus/v1/contact-request' }; });
    for (const file of ['nexus-core.js', 'contact.js']) await page.addScriptTag({ path: js(file) });
    await expect(page.locator('[data-contact-message-label]')).toHaveText(label);
    await expect(page.locator('[data-contact-message-help]')).toContainText(help);
    await expect(page.locator('[name="message"]')).toHaveAttribute('placeholder', new RegExp(placeholder));
    await expect(page.locator('[name="focus"]')).toHaveValue(focus);
    await expect(page.locator('[data-contact-step="focus"]')).toBeHidden();
  });
}

test('whitelabel case link swaps form texts, validation and payload case', async ({ page }) => {
  const texts = {
    aufgabe: { label: 'Konkrete Aufgabe', field: 'Aufgabe?', placeholder: 'A', hint: 'Hinweis A', error: 'Fehler A', submit: 'Aufgabe senden' },
    vormerken: { label: 'Vormerken', field: 'Stack?', placeholder: 'V', hint: 'Hinweis V', error: 'Fehler V', submit: 'Vormerken lassen' },
  };
  const f = fixtures.whitelabel;
  await page.route('**/*', route => route.fulfill({ contentType: 'text/html', body: '<html></html>' }));
  await page.goto('https://example.test/whitelabel-retainer/');
  await page.setContent('<style>.is-hidden,[hidden]{display:none!important}</style>'
    + '<a data-wl-form-link href="/whitelabel-retainer/?case=vormerken#aufgabe">Vormerken</a><p data-wl-case-label>Konkrete Aufgabe</p>'
    + f.html.replace('novalidate>', `novalidate data-wl-case-texts='${JSON.stringify(texts)}'><label for="wl-task" data-wl-task-label>Aufgabe?</label><p id="wl-task-hint">Hinweis A</p>`));
  await page.evaluate(() => {
    window.requests = [];
    window.fetch = (url, options) => new Promise(resolve => { window.requests.push({ url, options, resolve }); });
  });
  await page.addScriptTag({ path: js('nexus-core.js') });
  await page.addScriptTag({ path: js(f.script) });
  await page.click('[data-wl-form-link]');
  await expect(page.locator('[data-wl-case-label]')).toHaveText('Vormerken');
  await expect(page.locator('[data-wl-task-label]')).toHaveText('Stack?');
  await expect(page.locator('#wl-task-hint')).toHaveText('Hinweis V');
  await expect(page.locator('#wl-task')).toHaveAttribute('placeholder', 'V');
  await expect(page.locator(f.button)).toHaveText('Vormerken lassen');
  await expect(page.locator('#wl-task')).toBeFocused();
  await page.fill('[name="email"]', 'fixture@example.test');
  await page.click(f.button);
  await expect(page.locator('[data-wl-error-list]')).toContainText('Fehler V');
  expect(await page.evaluate(() => window.requests.length)).toBe(0);
  await page.fill('[name="task"]', 'WordPress mit Elementor, im Frühjahr zwei Relaunches.');
  await submit(page, f);
  expect(await page.evaluate(() => JSON.parse(window.requests[0].options.body).case)).toBe('vormerken');
  await respond(page, 201, '{"ok":true,"case":"vormerken","message":"Danke, ihr seid vorgemerkt."}');
  await expect(page.locator(f.feedback)).toHaveClass(/is-success/);
  await expect(page.locator('[data-wl-case]')).toHaveValue('vormerken');
  await expect(page.locator(f.button)).toHaveText('Vormerken lassen');
});

test('scoped tracking form keeps its submit label and optional payload', async ({ page }) => {
  const f = await setup(page, 'contact');
  await page.evaluate(() => {
    const form = document.querySelector('[data-contact-form]');
    const field = document.createElement('input');
    field.name = 'ad_platform_google_ads';
    field.type = 'hidden';
    field.value = '1';
    form.appendChild(field);
  });
  const label = await page.locator(f.button).textContent();
  await submit(page, f);
  expect(await page.evaluate(() => JSON.parse(window.requests[0].options.body))).toMatchObject({ ad_platform_google_ads: '1', focus: 'tracking' });
  await respond(page, 201, '{"ok":true,"contactId":123}');
  await expect(page.locator(f.feedback)).toHaveClass(/is-success/);
  await expect(page.locator(f.button)).toHaveText(label);
});

test('meta ads betreuung entry: visible offer, own budget field, server error, then success', async ({ page }) => {
  const html = '<style>.is-hidden,[hidden]{display:none!important}</style>' + contactHtml('meta_ads_betreuung');
  await page.route('**/*', route => route.fulfill({ contentType: 'text/html; charset=utf-8', body: html }));
  await page.goto('https://example.test/kontakt/?type=project&focus=meta_ads_betreuung&utm_source=akquise&utm_campaign=ausschreibung');

  // Server-rendered context: own heading, visible offer, no Marktcheck way.
  await expect(page.locator('h1')).toHaveText('Ihre Meta-Kampagnen besprechen.');
  await expect(page.locator('[data-offer-scope]')).toHaveText('Vorhaben: Meta-Ads-Betreuung für PV-Betriebe');
  await expect(page.locator('[name="focus"]')).toHaveValue('meta_ads_betreuung');
  expect(await page.locator('a[href*="marktcheck"], a[href*="solar-waermepumpen-leadgenerierung"]').count()).toBe(0);
  expect(await page.locator('[name="budget"]').count()).toBe(0);

  const events = [];
  await page.exposeFunction('recordFlow', name => events.push(name));
  await page.evaluate(() => {
    window.addEventListener('nexus:contact-form', event => window.recordFlow(event.detail.event));
    window.NexusContactConfig = { restEndpoint: '/wp-json/nexus/v1/contact-request' };
  });
  const responses = [];
  let payload;
  await page.route('**/wp-json/nexus/v1/contact-request', async route => {
    payload = route.request().postDataJSON();
    if (responses.length === 0) {
      responses.push(400);
      return route.fulfill({ status: 400, contentType: 'application/json', body: JSON.stringify({ ok: false, error: 'Bitte Werbebudget prüfen.', message: 'Bitte Werbebudget prüfen.', error_code: 'invalid_ad_budget' }) });
    }
    const response = JSON.parse(execFileSync('php', [path.join(__dirname, 'submit-website-fixture.php')], { input: JSON.stringify(payload), encoding: 'utf8' }));
    responses.push(response);
    await route.fulfill({ status: response.status, contentType: 'application/json', body: JSON.stringify(response.data) });
  });
  for (const file of ['nexus-core.js', 'contact.js']) await page.addScriptTag({ path: js(file) });

  await expect(page.locator('[data-contact-message-label]')).toHaveText('Laufende Kampagnen, Einsatzgebiet und Weg der Anfragen');
  const briefing = 'Kampagnen: Leadformulare und Website · Betreut bisher: Agentur · Einsatzgebiet: Region Hannover · Anfragen landen in unserem CRM';
  await page.locator('[name="message"]').fill(briefing);
  await page.selectOption('[name="ad_budget"]', '1000_5000');
  await page.locator('[data-contact-next]').click();
  await page.locator('[name="name"]').fill('Fixture Person');
  await page.locator('[name="email"]').fill('fixture@example.test');

  // Client validation: no consent, no request, no success event.
  await page.locator('[data-contact-submit]').click();
  await expect(page.locator('[name="consent"]')).toHaveAttribute('aria-invalid', 'true');
  expect(responses).toHaveLength(0);

  // Server validation: the error lands on the budget field, still no success event.
  await page.locator('[name="consent"]').check();
  await expect(page.locator('[data-contact-submit]')).toHaveText('Betreuung besprechen');
  await page.locator('[data-contact-submit]').click();
  await expect(page.locator('[name="ad_budget"]')).toHaveAttribute('aria-invalid', 'true');
  await expect(page.locator('#contact-ad_budget-error')).toBeVisible();
  await expect(page.locator('[name="ad_budget"]')).toBeVisible();
  expect(events).not.toContain('form_submitted');

  // Accepted request: intercepted mails and CRM fixture, no real sending.
  await page.selectOption('[name="ad_budget"]', '1000_5000');
  await page.locator('[data-contact-next]').click();
  await page.locator('[data-contact-submit]').click();
  await expect(page.locator('[data-contact-feedback]')).toHaveClass(/is-success/);
  expect(payload).toMatchObject({ request_type: 'project', focus: 'meta_ads_betreuung', ad_budget: '1000_5000', message: briefing, consent: '1', ads_source: 'akquise', utm_campaign: 'ausschreibung' });
  const accepted = responses[1];
  expect(accepted.status).toBe(201);
  expect(accepted.meta['1']).toMatchObject({ _nexus_contact_focus: 'meta_ads_betreuung', _nexus_contact_focus_label: 'Meta-Ads-Betreuung für PV-Betriebe' });
  for (const mail of accepted.mails) expect(mail.body).toContain('Meta-Ads-Betreuung für PV-Betriebe');
  expect(events.filter(name => name === 'form_validation_error').length).toBeGreaterThan(0);
  expect(events.filter(name => name === 'form_submitted')).toHaveLength(1);
});

test('performance page link preselects Kampagnen and asks for the ad budget', async ({ page }) => {
  await page.route('**/*', route => route.fulfill({ contentType: 'text/html; charset=utf-8', body: contactHtml('kampagnen') }));
  await page.goto('https://example.test/kontakt/?type=project&focus=kampagnen');
  await page.evaluate(() => { window.NexusContactConfig = { restEndpoint: '/wp-json/nexus/v1/contact-request' }; });
  for (const file of ['nexus-core.js', 'contact.js']) await page.addScriptTag({ path: js(file) });
  await expect(page.locator('h1')).toHaveText('Ihre Werbung betreuen lassen.');
  await expect(page.locator('[name="focus"]')).toHaveValue('kampagnen');
  await expect(page.locator('[name="ad_budget"]')).toHaveCount(1);
  await expect(page.locator('[name="budget"]')).toHaveCount(0);
  await expect(page.locator('[data-contact-submit]')).toHaveText('Betreuung anfragen');
});

test('WooCommerce shop URL preselects the shop focus and submits', async ({ page }) => {
  const shop = execFileSync('php', [path.join(__dirname, 'render-page.php'), 'woocommerce', 'page-woocommerce-agentur-hannover.php'], { encoding: 'utf8' });
  await page.route('**/*', route => {
    const url = new URL(route.request().url());
    if (url.pathname === '/kontakt/') {
      const body = execFileSync('php', [path.join(__dirname, 'render-contact.php'), 'woocommerce', url.search.slice(1)], { encoding: 'utf8' });
      return route.fulfill({ contentType: 'text/html; charset=utf-8', body });
    }
    return route.fulfill({ contentType: 'text/html; charset=utf-8', body: url.pathname === '/woocommerce-agentur-hannover/' ? shop : '' });
  });
  await page.goto('https://hasimuener.de/woocommerce-agentur-hannover/');
  await expect(page.locator('#hero .tun')).toHaveAttribute('href', 'https://hasimuener.de/kontakt/?type=project&focus=woocommerce');
  await page.fill('#shop-url', 'shop.example.test');
  await page.click('#shop-url + button');
  await expect(page).toHaveURL('https://hasimuener.de/kontakt/?type=project&focus=woocommerce&url=shop.example.test');
  await page.route('**/wp-json/nexus/v1/contact-request', async route => {
    const response = JSON.parse(execFileSync('php', [path.join(__dirname, 'submit-website-fixture.php')], {
      input: route.request().postData(), encoding: 'utf8',
    }));
    expect(response.status).toBe(201);
    await route.fulfill({ status: response.status, json: response.data });
  });
  await page.evaluate(() => { window.NexusContactConfig = { restEndpoint: '/wp-json/nexus/v1/contact-request' }; });
  for (const file of ['nexus-core.js', 'contact.js']) await page.addScriptTag({ path: js(file) });
  await expect(page.locator('[name="focus"]')).toHaveValue('woocommerce');
  await expect(page.locator('#contact-title')).toHaveText('Ihr WooCommerce-Shop.');
  await expect(page.locator('[name="website_url"]')).toHaveValue('https://shop.example.test');
  await page.fill('[name="message"]', 'Bestehender Shop, etwa 200 Produkte, die Kasse soll schneller werden.');
  await page.click('[data-contact-next]');
  await page.fill('[name="name"]', 'Fixture Person');
  await page.fill('[name="email"]', 'fixture@example.test');
  await page.check('[name="consent"]');
  await page.click('[data-contact-submit]');
  await expect(page.locator('[data-contact-feedback]')).toHaveClass(/is-success/);
});
