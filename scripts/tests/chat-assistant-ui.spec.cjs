const { test, expect } = require('@playwright/test');
const { execFileSync } = require('node:child_process');
const { readFileSync } = require('node:fs');
const path = require('node:path');
const theme = path.resolve(__dirname, '../../blocksy-child');
const render = route => execFileSync('php', [path.join(__dirname, 'render-chat.php'), route], { encoding: 'utf8' });
const system = readFileSync(path.join(theme, 'assets/css/system.css'), 'utf8');
const answer = 'event: text\ndata: {"text":"Gern. Was soll Ihre Website leisten?"}\n\n';

const slot = (day, hour) => ({ start: `2027-01-0${day}T${String(hour - 1).padStart(2, '0')}:00:00Z`, uhr: `${hour}:00` });
const freeDays = [
  { datum: '2027-01-04', kurz: 'Mo 4. Jan.', knapp: 'Mo, 4. Januar', lang: 'Montag, 4. Januar', zeiten: Array.from({ length: 12 }, (_, i) => slot(4, 8 + i)) },
  { datum: '2027-01-05', kurz: 'Di 5. Jan.', knapp: 'Di, 5. Januar', lang: 'Dienstag, 5. Januar', zeiten: [slot(5, 10), slot(5, 11)] },
];

const weekendDays = [
  { datum: '2027-01-02', kurz: 'Sa 2. Jan.', zeiten: [slot(2, 9)] },
  { datum: '2027-01-03', kurz: 'So 3. Jan.', zeiten: [slot(3, 10)] },
];

async function setup(page, { slots = { ok: true, tage: freeDays }, bookings = [], fail = false, delayed = false, home = false, body = answer, cut = false, start = '/', footer = '<footer class="fuss" role="contentinfo">Kontakt <a href="/kontakt/" data-hu-chat-open>Argos fragen</a></footer>' } = {}) {
  const facade = render(start);
  const requests = [];
  let release;
  const responseReady = delayed ? new Promise(resolve => { release = resolve; }) : Promise.resolve();
  await page.route('**/*', async route => {
    const url = new URL(route.request().url());
    if (url.pathname.startsWith('/theme/assets/')) {
      requests.push(url.pathname);
      return route.fulfill({
        contentType: url.pathname.endsWith('.js') ? 'text/javascript' : 'text/css',
        body: readFileSync(path.join(theme, url.pathname.replace('/theme/', '')), 'utf8'),
      });
    }
    if (url.pathname.endsWith('/chat/handover')) {
      requests.push(route.request().postDataJSON());
      return route.fulfill({ status: 201, contentType: 'application/json', body: JSON.stringify({ ok: true, message: 'Danke, angekommen.' }) });
    }
    if (url.pathname.endsWith('/chat/slots')) {
      requests.push(url.pathname + url.search);
      return route.fulfill({ status: slots ? 200 : 503, contentType: 'application/json', body: JSON.stringify(slots || { ok: false }) });
    }
    if (url.pathname.endsWith('/chat/booking')) {
      const data = route.request().postDataJSON();
      requests.push(data);
      const [status, result] = bookings.shift() || [201, { ok: true, wann: 'Dienstag, 5. Januar, 10:00 Uhr', message: `Die Einladung geht an ${data.email}.` }];
      return route.fulfill({ status, contentType: 'application/json', body: JSON.stringify(result) });
    }
    if (url.pathname.startsWith('/wp-json/')) {
      requests.push(url.pathname);
      await responseReady;
      return route.fulfill(fail
        ? { status: 503, contentType: 'application/json', body: JSON.stringify({ message: 'Bitte erneut versuchen.' }) }
        : { contentType: 'text/event-stream', body: cut || body.includes('event: error') ? body : `${body}event: done\ndata: {}\n\n` });
    }
    if (url.origin !== 'https://hasimuener.de') return route.abort();
    return route.fulfill({ contentType: 'text/html', body: `<!doctype html><html lang="de"><head>
      <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><style>${system}</style>
      <style>body{margin:0}main{min-height:2600px;padding:24px}#contact{margin-top:1800px}footer.fuss{min-height:400px;padding:24px}</style>
      </head><body><main>${home ? '<div data-st-home><section data-st-hero style="height:1200px">Projektbelege</section></div>' : '<h1>WordPress-Projekte</h1>'}<section id="contact"><h2>Projekt anfragen</h2>
      <label>E-Mail<input id="contact-email" type="email"></label></section></main>
      ${footer}${facade}</body></html>` });
  });
  await page.goto('https://hasimuener.de/');
  return { requests, release: () => release?.() };
}

const launcherOf = page => page.getByRole('button', { name: /Argos fragen, KI-Assistent öffnen$/ });
/** The band slides up; geometry counts once it has arrived. */
const arrived = page => page.locator('#hu-chat-bar').evaluate(bar => Promise.all(bar.getAnimations({ subtree: true }).filter(a => a.effect.getTiming().iterations !== Infinity && a.animationName !== 'hu-chat-blink').map(a => a.finished.catch(() => {}))));
const store = (page, messages) => page.evaluate(m => sessionStorage.setItem('hu-chat-v1', JSON.stringify({ messages: m })), messages);
const talk = count => Array.from({ length: count }, (_, i) => [{ role: 'user', text: `Frage ${i + 1}` }, { role: 'assistant', text: `Antwort ${i + 1}` }]).flat();

test('footer never auto-opens the chat; the launcher steps aside and the footer entry opens it', async ({ page }) => {
  const { requests } = await setup(page);
  const launcher = page.getByRole('button', { name: /Argos fragen, KI-Assistent öffnen$/ });
  await expect(launcher).toHaveText(/Wo hakt es gerade\?\s*Argos fragen, KI-Assistent/);
  expect((await launcher.boundingBox()).height).toBe(64);
  await page.locator('footer').scrollIntoViewIfNeeded();
  await expect(launcher).toBeHidden();
  await expect(page.locator('#hu-chat-bar')).toHaveCount(0);
  expect(requests).toEqual([]);
  const entry = page.getByRole('link', { name: 'Argos fragen' });
  await entry.click();
  await expect(page.locator('#hu-chat-bar')).toBeVisible();
  await expect(page).toHaveURL('https://hasimuener.de/');
  await expect(page.locator('.hu-chat__input')).toBeFocused();
  expect(requests.some(url => url.includes('/wp-json/'))).toBe(false);
  await page.locator('.hu-chat__input').press('Escape');
  await expect(page.locator('#hu-chat-bar')).toBeHidden();
  await expect(entry).toBeFocused();
  await expect(launcher).toBeHidden();
  await page.evaluate(() => scrollTo(0, 0));
  await expect(launcher).toBeVisible();
});

for (const viewport of [{ width: 1440, height: 900 }, { width: 1024, height: 768 }, { width: 820, height: 1180 }, { width: 390, height: 844 }, { width: 320, height: 568 }]) {
  test(`launcher stays at the end of the site footer and covers nothing ${viewport.width}`, async ({ page }) => {
    await page.setViewportSize(viewport);
    const html = execFileSync('php', [path.join(__dirname, 'render-navigation.php'), 'home'], { encoding: 'utf8' });
    await setup(page, { footer: `<style>*{box-sizing:border-box}footer.fuss{min-height:0}</style>${html.match(/<footer[\s\S]*<\/footer>/)[0]}` });
    await page.evaluate(() => scrollTo(0, document.documentElement.scrollHeight));
    const launcher = page.getByRole('button', { name: /Argos fragen, KI-Assistent öffnen$/ });
    await expect(launcher).toBeVisible();
    await expect(page.locator('.hu-chat')).toHaveClass(/is-compact/);
    await expect(page.locator('.hu-chat')).not.toHaveClass(/is-yielding/);
    await page.waitForTimeout(400);
    const covered = await launcher.evaluate(orb => {
      const o = orb.getBoundingClientRect();
      return [...document.querySelectorAll('.fuss :is(a, summary, span, address, p)')].filter(el => el.checkVisibility()).filter(el => {
        const range = document.createRange();
        range.selectNodeContents(el);
        return [...range.getClientRects()].some(r => r.width > 1 && r.right > o.left && r.left < o.right && r.bottom > o.top && r.top < o.bottom);
      }).map(el => el.textContent.trim());
    });
    expect(covered).toEqual([]);
    await launcher.click();
    await expect(page.locator('#hu-chat-bar')).toBeVisible();
  });
}

for (const viewport of [{ width: 1440, height: 900 }, { width: 768, height: 1024 }, { width: 390, height: 844 }, { width: 320, height: 568 }, { width: 844, height: 390 }]) {
  test(`black band spans and fits ${viewport.width}×${viewport.height}, preserves KI identity and keyboard access`, async ({ page }) => {
    await page.setViewportSize(viewport);
    await setup(page);
    const launcher = page.getByRole('button', { name: /Argos fragen, KI-Assistent öffnen$/ });
    await launcher.click();
    const panel = page.locator('#hu-chat-bar');
    await expect(panel).toBeVisible();
    await expect(panel).toHaveAccessibleName('ARGOS · KI-Projektassistent');
    await expect(page.locator('.hu-chat__line .hu-chat__name')).toHaveText('Argos KI-Assistent');
    await expect(page.getByRole('button', { name: 'Termin wählen' })).toBeInViewport({ ratio: 1 });
    await expect(page.locator('.hu-chat__meta a')).toHaveAttribute('href', /datenschutz\/#ki-chat/);
    await expect(panel).toHaveCSS('background-color', 'rgb(8, 8, 8)');
    await expect(page.getByRole('heading', { name: 'Wo hakt es gerade?' })).toBeVisible();
    await expect(page.getByRole('textbox', { name: 'Frage an Argos' })).toBeFocused();
    const fits = async () => {
      await arrived(page);
      const box = await panel.boundingBox();
      expect(box.width).toBe(viewport.width);
      expect(box.x).toBe(0);
      expect(box.y).toBeGreaterThanOrEqual(0);
      expect(Math.round(box.y + box.height)).toBe(viewport.height);
      expect(await page.evaluate(() => document.documentElement.scrollWidth)).toBeLessThanOrEqual(viewport.width);
      await expect(page.getByRole('button', { name: 'Senden', exact: true })).toBeInViewport();
      await expect(page.locator('.hu-chat__name')).toBeInViewport();
    };
    await fits();
    await page.locator('.hu-chat__input').fill('Ich brauche eine Website.');
    await page.locator('.hu-chat__input').press('Enter');
    await expect(page.locator('.hu-chat__msg--assistant')).toContainText('Was soll Ihre Website leisten?');
    await fits();
    await page.locator('.hu-chat__input').press('Escape');
    await expect(panel).toBeHidden();
    await expect(launcher).toBeFocused();
    await launcher.press('Enter');
    await expect(panel).toBeVisible();
    await expect(page.locator('.hu-chat__msg--assistant')).toContainText('Was soll Ihre Website leisten?');
    await expect(page.locator('.hu-chat__meta .hu-chat__name')).toContainText('KI-Assistent');
  });
}

test('failed response remains visible and keeps the message for retry', async ({ page }) => {
  await setup(page, { fail: true });
  await page.evaluate(() => sessionStorage.setItem('hu-chat-v1', JSON.stringify({ messages: [
    { role: 'user', text: 'Eine frühere Frage' }, { role: 'assistant', text: 'Eine frühere Antwort' },
  ] })));
  await page.getByRole('button', { name: /Argos fragen, KI-Assistent öffnen$/ }).click();
  const input = page.locator('.hu-chat__input');
  await input.fill('Meine Frage');
  await input.press('Enter');
  await expect(page.locator('.hu-chat__status')).toBeVisible();
  await expect(page.locator('.hu-chat__status')).toHaveText('Bitte erneut versuchen. Zur Kontaktseite');
  await expect(page.locator('.hu-chat__status a')).toHaveAttribute('href', 'https://hasimuener.de/kontakt/');
  await expect(input).toHaveValue('Meine Frage');
  // One message, one error: neither the question nor the failure stays in the log.
  await expect(page.locator('.hu-chat__msg')).toHaveCount(1);
  await expect(page.locator('.hu-chat__said')).toHaveText('Sie: Eine frühere Frage');
  await page.getByRole('button', { name: 'Neues Gespräch' }).click();
  await expect(page.locator('.hu-chat__status')).toBeHidden();
  await expect(page.getByRole('heading', { name: 'Wo hakt es gerade?' })).toBeVisible();
});

const sorry = 'event: error\ndata: {"text":"Der Assistent ist gerade nicht erreichbar."}\n\n';
for (const [label, body, kept] of [['before', sorry, false], ['after', answer + sorry, true]]) {
  test(`an error event ${label} the first text leads to the contact page`, async ({ page }) => {
    await setup(page, { body });
    await launcherOf(page).click();
    await page.locator('.hu-chat__input').fill('Ich brauche eine Website.');
    await page.getByRole('button', { name: 'Senden' }).click();
    const status = page.locator('.hu-chat__status');
    await expect(status).toHaveText('Der Assistent ist gerade nicht erreichbar. Zur Kontaktseite');
    await expect(page.locator('.hu-chat__text:visible')).toHaveCount(kept ? 1 : 0);
    await expect(page.locator('.hu-chat__input')).toHaveValue(kept ? '' : 'Ich brauche eine Website.');
    const link = status.getByRole('link', { name: 'Zur Kontaktseite' });
    await expect(link).toHaveAttribute('href', 'https://hasimuener.de/kontakt/');
    await page.locator('.hu-chat__input').focus();
    for (let i = 0; i < 3 && !(await link.evaluate(a => a === document.activeElement)); i++) await page.keyboard.press('Tab');
    await expect(link).toBeFocused();
    const look = await link.evaluate(a => ({ color: getComputedStyle(a).color, text: getComputedStyle(a.parentElement).color, line: getComputedStyle(a).textDecorationLine, outline: getComputedStyle(a).outlineStyle }));
    expect(look).toEqual({ color: look.text, text: look.text, line: 'underline', outline: 'solid' });
  });
}

test('a stream that ends without a word counts as a failure', async ({ page }) => {
  await setup(page, { body: 'event: text\ndata: {"text":"Angefangener Satz"}\n\n', cut: true });
  await launcherOf(page).click();
  await page.locator('.hu-chat__input').fill('Ich brauche eine Website.');
  await page.getByRole('button', { name: 'Senden' }).click();
  await expect(page.locator('.hu-chat__status')).toContainText('Der Assistent ist gerade nicht erreichbar.');
  await expect(page.locator('.hu-chat__status a')).toHaveText('Zur Kontaktseite');
});

test('a lost connection and a conversation that is too long lead to the contact page', async ({ page }) => {
  await setup(page);
  await store(page, talk(19));
  await launcherOf(page).click();
  await page.route('**/chat/messages', route => route.abort());
  const status = page.locator('.hu-chat__status');
  await page.locator('.hu-chat__input').fill('Noch eine Frage');
  await page.getByRole('button', { name: 'Senden' }).click();
  await expect(status).toHaveText('Der Assistent ist gerade nicht erreichbar. Schreiben Sie bitte an test@example.invalid. Zur Kontaktseite');
  await page.unroute('**/chat/messages');
  await page.getByRole('button', { name: 'Senden' }).click();
  await expect(status).toBeHidden();
  await expect(page.locator('.hu-chat__bar')).not.toHaveClass(/is-busy/);
  await page.locator('.hu-chat__input').fill('Und noch eine');
  await page.getByRole('button', { name: 'Senden' }).click();
  await expect(status).toContainText('Dieses Gespräch ist lang geworden.');
  await expect(status.getByRole('link', { name: 'Zur Kontaktseite' })).toBeVisible();
});

test('late answer preserves collapse and focus in another form', async ({ page }) => {
  const { requests, release } = await setup(page, { delayed: true });
  await page.getByRole('button', { name: /Argos fragen, KI-Assistent öffnen$/ }).click();
  await page.locator('.hu-chat__input').fill('Meine Frage');
  await page.locator('.hu-chat__input').press('Enter');
  await expect.poll(() => requests.some(url => url.includes('/wp-json/'))).toBe(true);
  await page.getByRole('button', { name: 'Argos einklappen' }).click();
  await page.locator('#contact-email').focus();
  release();
  await expect(page.locator('.hu-chat__send')).toBeEnabled();
  await expect(page.locator('#hu-chat-bar')).toBeHidden();
  await expect(page.locator('#contact-email')).toBeFocused();
});

test('reduced motion leaves the chat readable without animation', async ({ page }) => {
  await page.emulateMedia({ reducedMotion: 'reduce' });
  await setup(page);
  await page.getByRole('button', { name: /Argos fragen, KI-Assistent öffnen$/ }).click();
  await expect(page.locator('#hu-chat-bar')).toHaveCSS('animation-name', 'none');
  await expect(page.getByRole('heading', { name: 'Wo hakt es gerade?' })).toBeVisible();
});

test('every greeting fits its launcher on phones without being cut off', async ({ page }) => {
  const facade = readFileSync(path.join(theme, 'inc/chat-assistant/facade.php'), 'utf8');
  const greetings = [...facade.matchAll(/'greeting' => '([^']+)'/g)].map(match => match[1]);
  expect(greetings.length).toBeGreaterThan(5);
  await setup(page);
  const label = page.locator('.hu-chat__label strong');
  await expect(label).toBeVisible();
  for (const width of [360, 390, 430]) {
    await page.setViewportSize({ width, height: 844 });
    const cut = await label.evaluate((el, texts) => texts.filter(text => {
      el.textContent = text;
      return el.scrollWidth > el.clientWidth;
    }), greetings);
    expect(cut, `${width}px`).toEqual([]);
  }
});

test('without JavaScript the normal enquiry stays available and no inert launcher appears', async ({ browser }) => {
  const context = await browser.newContext({ javaScriptEnabled: false });
  const page = await context.newPage();
  await setup(page);
  await expect(page.locator('.hu-chat')).toBeHidden();
  await expect(page.locator('#contact-email')).toBeVisible();
  await context.close();
});

test('mobile homepage keeps project proof clear and restores the launcher after the hero', async ({ page }) => {
  await page.setViewportSize({ width: 390, height: 844 });
  await setup(page, { home: true });
  const button = page.locator('.hu-chat__orb');
  await expect(button).toBeHidden();
  await page.setViewportSize({ width: 1024, height: 844 });
  await expect(button).toBeVisible();
  await page.setViewportSize({ width: 390, height: 844 });
  await expect(button).toBeHidden();
  await page.evaluate(() => window.scrollTo(0, 1300));
  await expect(button).toBeVisible();
  await page.evaluate(() => window.scrollTo(0, 0));
  await expect(button).toBeHidden();
});

test('the launcher asks first, shrinks while reading and yields to what lies underneath', async ({ page }) => {
  await page.setViewportSize({ width: 390, height: 844 });
  await setup(page, { home: true });
  const button = page.getByRole('button', { name: 'Wo hakt es gerade? Argos fragen, KI-Assistent öffnen' });
  const width = async () => (await button.boundingBox())?.width ?? 0;
  await page.evaluate(() => {
    const quiet = document.createElement('div');
    quiet.style.height = '9000px';
    document.querySelector('[data-st-hero]').after(quiet);
    document.documentElement.style.scrollBehavior = 'auto';
    scrollTo(0, 2000);
  });
  await expect(button).toBeVisible();
  await expect.poll(width).toBeGreaterThan(200);
  // Global `strong` styles must not tint the question.
  await expect(button.locator('strong')).toHaveCSS('color', 'rgb(245, 245, 245)');
  await page.evaluate(() => scrollTo(0, 3200));
  await expect.poll(width).toBeLessThan(60);
  // A link under the question shrinks the launcher; a link under the symbol hides it.
  await page.evaluate(() => {
    scrollTo(0, 2000);
    const link = Object.assign(document.createElement('a'), { href: '#x', textContent: 'Link', id: 'probe' });
    link.style.cssText = `position:absolute;left:180px;width:40px;top:${2000 + innerHeight - 40}px`;
    document.body.append(link);
    dispatchEvent(new Event('resize'));
  });
  await page.setViewportSize({ width: 389, height: 844 });
  await expect.poll(width).toBeLessThan(60);
  await expect(button).toHaveCSS('opacity', '1');
  await page.evaluate(() => { document.querySelector('#probe').style.left = '340px'; });
  await expect(button).toHaveCSS('opacity', '0');
});

const reply = text => `event: text\ndata: ${JSON.stringify({ text })}\n\n`;

test('suggested replies become buttons, never visible text, and send the tapped answer', async ({ page }) => {
  await setup(page, { body: reply('Geht es um einen Neubau?\nAntwor') + reply('ten: Neubau | Relaunch') });
  await page.getByRole('button', { name: /Argos fragen, KI-Assistent öffnen$/ }).click();
  await page.getByRole('button', { name: 'Zu wenige Anfragen' }).click();
  const answers = page.getByRole('group', { name: 'Antwortvorschläge' });
  await expect(answers.getByRole('button')).toHaveText(['Neubau', 'Relaunch']);
  await expect(page.locator('.hu-chat__msg--assistant')).toHaveText('Geht es um einen Neubau?');
  await answers.getByRole('button', { name: 'Relaunch' }).click();
  await expect(page.locator('.hu-chat__said')).toHaveText('Sie: Relaunch');
  await expect(page.locator('.hu-chat__msg--assistant')).toHaveCount(2);
  await page.reload();
  await page.getByRole('button', { name: /Argos fragen, KI-Assistent öffnen$/ }).click();
  await expect(answers.getByRole('button')).toHaveCount(2);
});

for (const line of ['`Antworten: Neubau | Relaunch`', '**Antworten:** Neubau | Relaunch']) {
  test(`suggested replies survive markup: ${line}`, async ({ page }) => {
    await setup(page, { body: reply('Geht es um einen Neubau?\n\n') + reply(line) });
    await page.getByRole('button', { name: /Argos fragen, KI-Assistent öffnen$/ }).click();
    await page.getByRole('button', { name: 'Zu wenige Anfragen' }).click();
    await expect(page.getByRole('group', { name: 'Antwortvorschläge' }).getByRole('button')).toHaveText(['Neubau', 'Relaunch']);
    await expect(page.locator('.hu-chat__msg--assistant')).toHaveText('Geht es um einen Neubau?');
  });
}

test('enquiry card starts at its first field, sends the edited text and ends in a confirmation', async ({ page }) => {
  const card = { name: 'anfrage_uebergeben', input: { name: 'Petra Muster', email: 'petra@example.invalid', firma: '', weg: 'projekt', zusammenfassung: 'Relaunch mit acht Seiten.' } };
  const { requests } = await setup(page, { body: `${reply('Bitte prüfen.\nAntworten: A | B')}event: tool\ndata: ${JSON.stringify(card)}\n\n` });
  await page.getByRole('button', { name: /Argos fragen, KI-Assistent öffnen$/ }).click();
  await page.locator('.hu-chat__input').fill('Bitte anfragen');
  await page.locator('.hu-chat__input').press('Enter');
  await expect(page.getByLabel('Name', { exact: true })).toBeInViewport();
  await expect(page.getByRole('heading', { name: 'Anfrage an Haşim Üner' })).toBeFocused();
  await expect(page.getByRole('group', { name: 'Antwortvorschläge' })).toBeHidden();
  await page.getByLabel('Worum es geht').fill('Relaunch mit zehn Seiten.');
  await page.getByLabel('Gesprächsverlauf mitsenden').check();
  await page.getByLabel(/Ich stimme zu/).check();
  await page.getByRole('button', { name: 'Anfrage senden' }).click();
  await expect(page.getByRole('heading', { name: 'Die Anfrage ist bei Haşim.' })).toBeVisible();
  await expect(page.locator('.hu-chat__done')).toBeFocused();
  await expect(page.locator('.hu-chat__card')).toHaveCount(0);
  const sent = requests.find(entry => typeof entry === 'object');
  expect(sent.zusammenfassung).toBe('Relaunch mit zehn Seiten.');
  expect(JSON.stringify(sent.verlauf)).not.toContain('Antworten:');
});

test('touch devices open without raising the keyboard', async ({ browser }) => {
  const context = await browser.newContext({ viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true });
  const page = await context.newPage();
  await setup(page);
  await page.getByRole('button', { name: /Argos fragen, KI-Assistent öffnen$/ }).tap();
  await expect(page.locator('#hu-chat-bar')).toBeFocused();
  await context.close();
});

test('entries follow the page family and agencies are addressed informally', async ({ page }) => {
  await setup(page, { start: '/whitelabel-retainer/' });
  await page.getByRole('button', { name: /Argos fragen, KI-Assistent öffnen$/ }).click();
  await expect(page.getByRole('heading', { name: 'Was liegt bei euch auf dem Tisch?' })).toBeVisible();
  await expect(page.getByPlaceholder('Was möchtet ihr wissen?')).toBeVisible();
  await expect(page.locator('.hu-chat__bar a[href*="cal.com"]')).toHaveCount(0);
  await page.getByRole('button', { name: 'Erst mal klein testen' }).click();
  await expect(page.locator('.hu-chat__said')).toHaveText(/^Ihr: /);
  await page.getByRole('button', { name: 'Termin wählen' }).click();
  await expect(page.getByRole('heading', { name: 'Wann passt es euch?' })).toBeFocused();
});

test('stops lead back and forth without losing focus or announcing old answers', async ({ page }) => {
  await setup(page);
  await store(page, talk(3));
  await launcherOf(page).click();
  const log = page.getByRole('log');
  const said = page.locator('.hu-chat__said');
  await expect(said).toHaveText('Sie: Frage 3');
  await expect(page.locator('.hu-chat__exchange:visible')).toHaveText(['Antwort 3']);
  await page.getByRole('button', { name: 'Zurück zu: Frage 1' }).click();
  await expect(said).toHaveText('Sie: Frage 1');
  await expect(page.locator('.hu-chat__exchange:visible')).toHaveText(['Antwort 1']);
  await expect(log).toBeFocused();
  await expect(log).toHaveAttribute('aria-live', 'off');
  const forward = page.getByRole('button', { name: 'Weiter im Gespräch' });
  await forward.click();
  await expect(said).toHaveText('Sie: Frage 3');
  await expect(forward).toBeHidden();
  await expect(page.locator('.hu-chat__input')).toBeFocused();
  await page.getByRole('button', { name: 'Zurück zu: Frage 2' }).click();
  await page.locator('.hu-chat__input').fill('Frage 4');
  await page.locator('.hu-chat__input').press('Enter');
  await expect(said).toHaveText('Sie: Frage 4');
  await expect(page.locator('.hu-chat__exchange:visible')).toContainText('Was soll Ihre Website leisten?');
  await expect(log).toHaveAttribute('aria-live', 'polite');
  await page.getByRole('button', { name: 'Zurück zu: Frage 1' }).click();
  await page.keyboard.press('Escape');
  await expect(page.locator('#hu-chat-bar')).toBeHidden();
  await expect(launcherOf(page)).toBeFocused();
});

for (const width of [320, 1440]) {
  test(`twenty questions keep separate targets and stay reachable at ${width}`, async ({ page }) => {
    await page.setViewportSize({ width, height: 700 });
    await setup(page);
    await store(page, talk(20));
    await launcherOf(page).click();
    const stops = page.locator('.hu-chat__stop:visible');
    for (let shown = 20; shown > 1; shown -= 1) {
      await expect(page.locator('.hu-chat__said')).toHaveText(`Sie: Frage ${shown}`);
      const boxes = await stops.evaluateAll(nodes => nodes.map(node => { const b = node.getBoundingClientRect(); return [b.left, b.right, b.width, b.height]; }));
      expect(boxes.length).toBeGreaterThan(0);
      const end = (await page.locator('.hu-chat__end').boundingBox()).x;
      boxes.forEach(([left, right, w, h], i) => {
        expect(Math.min(w, h)).toBeGreaterThanOrEqual(44);
        expect(left).toBeGreaterThanOrEqual(0);
        expect(right).toBeLessThanOrEqual(boxes[i + 1]?.[0] ?? end);
      });
      await page.getByRole('button', { name: `Zurück zu: Frage ${shown - 1}`, exact: true }).click();
    }
    await expect(page.locator('.hu-chat__said')).toHaveText('Sie: Frage 1');
  });
}

for (const viewport of [{ width: 320, height: 568 }, { width: 1024, height: 560 }]) {
  test(`a long answer scrolls inside the band at ${viewport.width}`, async ({ page }) => {
    await page.setViewportSize(viewport);
    const points = Array.from({ length: 5 }, (_, i) => `- **Punkt ${i + 1}:** Ein längerer Satz, der erklärt, wovon der Preis an dieser Stelle abhängt.`).join('\n');
    await setup(page, { body: reply(`Das hängt davon ab:\n\n${points}\n\nMehr dazu im Gespräch: [Termin mit Haşim wählen](https://cal.com/example/project)\n\nGeht es um einen Neubau?\nAntworten: Neubau | Relaunch`) });
    await launcherOf(page).click();
    await page.locator('.hu-chat__input').fill('Was kostet das?');
    await page.locator('.hu-chat__input').press('Enter');
    await expect(page.getByRole('button', { name: 'Relaunch' })).toBeAttached();
    await arrived(page);
    const log = page.getByRole('log');
    expect(await log.evaluate(node => node.scrollHeight > node.clientHeight && node.scrollTop === 0)).toBe(true);
    await expect(log).toHaveAttribute('tabindex', '0');
    await page.getByRole('link', { name: 'Termin mit Haşim wählen' }).scrollIntoViewIfNeeded();
    for (const part of ['.hu-chat__said', '.hu-chat__rail', '.hu-chat__input', '.hu-chat__meta']) await expect(page.locator(part)).toBeInViewport({ ratio: 1 });
    expect(await page.locator('#hu-chat-bar').evaluate(node => node.scrollTop)).toBe(0);
  });
}

test('a stored conversation may start with a card, and a sent one ends the line', async ({ page }) => {
  await setup(page);
  const card = { name: 'Petra Muster', email: 'petra@example.invalid', weg: 'projekt', zusammenfassung: 'Relaunch' };
  await store(page, [{ role: 'assistant', card, cardDone: false }]);
  await launcherOf(page).click();
  await expect(page.getByLabel('Name', { exact: true })).toBeInViewport();
  await page.getByLabel(/Ich stimme zu/).check();
  await page.getByRole('button', { name: 'Anfrage senden' }).click();
  await expect(page.locator('.hu-chat__done')).toBeFocused();
  await arrived(page);
  await expect(page.locator('.hu-chat__end')).toHaveText('Anfrage ist raus');
  const gap = await page.locator('.hu-chat__rail').evaluate(rail => rail.getBoundingClientRect().right - rail.querySelector('.hu-chat__face').getBoundingClientRect().right);
  expect(gap).toBeGreaterThanOrEqual(0);
  expect(gap).toBeLessThan(12);
});

test('doubled text size at 320 px keeps one stop and causes no sideways scrolling', async ({ page }) => {
  await page.setViewportSize({ width: 320, height: 568 });
  await setup(page);
  await page.addStyleTag({ content: 'html{font-size:200%} h1{font-size:1rem}' });
  await store(page, talk(3));
  await launcherOf(page).click();
  await arrived(page);
  await expect(page.locator('.hu-chat__stop:visible').first()).toBeVisible();
  expect((await page.locator('.hu-chat__said').boundingBox()).width).toBeGreaterThan(80);
  const sizes = await page.evaluate(() => ({ page: document.documentElement.scrollWidth, over: document.querySelector('#hu-chat-bar').scrollWidth - document.querySelector('#hu-chat-bar').clientWidth }));
  expect(sizes.page).toBeLessThanOrEqual(320);
  expect(sizes.over).toBeLessThanOrEqual(0);
});

test('enlarged text at 768 px keeps the enquiry card inside the band', async ({ page }) => {
  await page.setViewportSize({ width: 768, height: 1024 });
  await setup(page);
  await page.addStyleTag({ content: 'html{font-size:200%}' });
  await store(page, [...talk(1), { role: 'user', text: 'Bitte anfragen' }, { role: 'assistant', card: { name: 'Petra Muster', email: 'petra@example.invalid', weg: 'projekt', zusammenfassung: 'Relaunch' }, cardDone: false }]);
  await launcherOf(page).click();
  await arrived(page);
  expect(await page.locator('.hu-chat__log').evaluate(log => log.scrollWidth - log.clientWidth)).toBeLessThanOrEqual(0);
});

test('an answer is still announced after looking back while it is on its way', async ({ page }) => {
  const { release } = await setup(page, { delayed: true });
  await store(page, talk(2));
  await launcherOf(page).click();
  await page.locator('.hu-chat__input').fill('Und der Ablauf?');
  await page.locator('.hu-chat__input').press('Enter');
  await page.locator('.hu-chat__stop:visible').first().click();
  await expect(page.locator('.hu-chat__log')).toHaveAttribute('aria-live', 'off');
  await page.getByRole('button', { name: 'Weiter im Gespräch' }).click();
  await expect(page.locator('.hu-chat__log')).toHaveAttribute('aria-live', 'polite');
  release();
  await expect(page.locator('.hu-chat__exchange:visible')).toContainText('Was soll Ihre Website leisten?');
});

test('a question left unanswered returns to the input', async ({ page }) => {
  await setup(page);
  await store(page, [...talk(1), { role: 'user', text: 'Noch offen' }]);
  await launcherOf(page).click();
  await expect(page.locator('.hu-chat__input')).toHaveValue('Noch offen');
  await expect(page.locator('.hu-chat__said')).toHaveText('Sie: Frage 1');
});

test('the face stays by the greeting while the visitor chooses and respects reduced motion', async ({ page }) => {
  await setup(page);
  await launcherOf(page).click();
  await arrived(page);
  const chip = page.locator('.hu-chat__chip').nth(2);
  const eyes = page.locator('.hu-chat__rail .hu-chat__eyes');
  const face = page.locator('.hu-chat__rail .hu-chat__face');
  const start = await face.boundingBox();
  await expect(page.getByRole('group', { name: 'Wo hakt es gerade?' }).getByRole('button')).toHaveText(['Zu wenige Anfragen', 'Neue Website planen', 'Was bringt meine Werbung?']);
  await expect(page.locator('.hu-chat__run')).toBeHidden();
  expect(await page.locator('.hu-chat__rail').evaluate(n => getComputedStyle(n, '::before').display)).toBe('none');
  await chip.hover();
  await arrived(page);
  expect(await face.boundingBox()).toEqual(start);
  await expect(eyes).not.toHaveCSS('translate', 'none');
  await page.keyboard.press('Escape');
  await page.emulateMedia({ reducedMotion: 'reduce' });
  await page.reload();
  await launcherOf(page).click();
  await chip.hover();
  await arrived(page);
  expect(await face.boundingBox()).toEqual(start);
  await expect(eyes).toHaveCSS('translate', 'none');
  await expect(eyes).toHaveCSS('animation-name', 'none');
});

const endOf = page => page.locator('.hu-chat__end');
const heading = (page, name) => page.getByRole('heading', { name, exact: true });

test('the end of the line books a call without asking the assistant and stays booked after a reload', async ({ page }) => {
  const { requests } = await setup(page);
  await launcherOf(page).click();
  await expect(endOf(page)).toHaveAttribute('data-track-action', 'chat_booking_open');
  await endOf(page).click();
  await expect(heading(page, 'Wann passt es Ihnen?')).toBeFocused();
  const days = page.getByRole('group', { name: 'Tag' });
  const times = page.getByRole('group', { name: 'Uhrzeit' });
  await expect(days.getByRole('button', { name: 'Mo 4. Jan.' })).toHaveAttribute('aria-pressed', 'true');
  await expect(times.getByRole('button')).toHaveCount(9);
  await times.getByRole('button', { name: 'Mehr Zeiten' }).click();
  await expect(times.getByRole('button')).toHaveCount(12);
  await expect(times.getByRole('button').nth(8)).toBeFocused();
  await days.getByRole('button', { name: 'Di 5. Jan.' }).click();
  await expect(times.getByRole('button')).toHaveText(['10:00', '11:00']);
  await expect(times.getByRole('button').first()).toHaveAttribute('data-track-action', 'chat_booking_time');
  await times.getByRole('button', { name: '10:00' }).click();
  await expect(heading(page, 'Di, 5. Januar, 10:00 Uhr')).toBeFocused();
  await page.getByLabel('Name', { exact: true }).fill('Petra Muster');
  await page.getByRole('button', { name: 'Andere Zeit' }).click();
  await expect(days.getByRole('button', { name: 'Di 5. Jan.' })).toHaveAttribute('aria-pressed', 'true');
  await times.getByRole('button', { name: '10:00' }).click();
  await expect(page.getByLabel('Name', { exact: true })).toHaveValue('Petra Muster');
  await page.locator('.hu-chat').getByLabel('E-Mail').fill('petra@example.invalid');
  await expect(page.getByLabel('Telefonnummer')).toBeHidden();
  await page.getByRole('radio', { name: 'Telefon' }).check();
  await page.getByLabel('Telefonnummer').fill('0511 123456');
  await expect(page.locator('.hu-chat__booking')).toContainText('Name, E-Mail, Telefonnummer und Anliegen gehen dafür an den Kalenderdienst Cal.com in den USA.');
  const book = page.getByRole('button', { name: 'Di, 5. Januar, 10:00 buchen' });
  await expect(book).toHaveAttribute('data-track-action', 'chat_booking_submit');
  await book.click();
  await expect(heading(page, 'Dienstag, 5. Januar, 10:00 Uhr steht.')).toBeVisible();
  await expect(page.locator('.hu-chat__done')).toBeFocused();
  await expect(page.locator('.hu-chat__done')).toContainText('Die Einladung geht an petra@example.invalid.');
  await expect(endOf(page)).toHaveText('Termin steht');
  expect(requests.find(entry => typeof entry === 'object')).toEqual({ name: 'Petra Muster', email: 'petra@example.invalid', weise: 'telefon', telefon: '0511 123456', anliegen: '', art: 'projekt', start: '2027-01-05T09:00:00Z', page: '/', company_website: '' });
  expect(requests).not.toContain('/wp-json/nexus/v1/chat/messages');
  const fetched = requests.filter(entry => String(entry).includes('/slots')).length;
  await page.reload();
  await launcherOf(page).click();
  await expect(heading(page, 'Dienstag, 5. Januar, 10:00 Uhr steht.')).toBeVisible();
  await expect(endOf(page)).toHaveText('Termin steht');
  expect(requests.filter(entry => String(entry).includes('/slots')).length).toBe(fetched);
});

test('the assistant can open the card with a wished day; a taken time leads back to fresh ones', async ({ page }) => {
  const tool = { name: 'termin_anbieten', input: { gespraech: 'projekt', anliegen: 'Relaunch bis März.', tag: '2027-01-05', name: 'Petra', email: 'petra@example.invalid' } };
  const taken = [409, { ok: false, error_code: 'slot_taken', error: 'Diese Zeit ist gerade vergeben worden. Bitte eine andere wählen.', tage: [...weekendDays, freeDays[0]] }];
  const { requests } = await setup(page, { bookings: [taken], body: `${reply('Hier sind die Zeiten.')}event: tool\ndata: ${JSON.stringify(tool)}\n\n` });
  await launcherOf(page).click();
  await page.locator('.hu-chat__input').fill('Ich möchte sprechen');
  await page.locator('.hu-chat__input').press('Enter');
  await expect(heading(page, 'Wann passt es Ihnen?')).toBeFocused();
  await expect(page.locator('.hu-chat__msg--assistant')).toHaveText('Hier sind die Zeiten.');
  await expect(page.getByRole('button', { name: 'Di 5. Jan.' })).toHaveAttribute('aria-pressed', 'true');
  await page.reload();
  await launcherOf(page).click();
  await page.getByRole('button', { name: '10:00', exact: true }).click();
  expect(requests.filter(entry => String(entry).includes('/slots')).length).toBe(2);
  await expect(page.getByLabel(/Worum es geht/)).toHaveValue('Relaunch bis März.');
  await page.getByRole('button', { name: /buchen$/ }).click();
  await expect(page.locator('.hu-chat__card-status')).toHaveText('Diese Zeit ist gerade vergeben worden. Bitte eine andere wählen.');
  await expect(heading(page, 'Wann passt es Ihnen?')).toBeFocused();
  await expect(page.getByRole('group', { name: 'Tag' }).getByRole('button')).toHaveCount(1);
  await page.getByRole('button', { name: '9:00', exact: true }).click();
  await expect(page.locator('.hu-chat').getByLabel('E-Mail')).toHaveValue('petra@example.invalid');
});

test('without free times the calendar link remains, and an unclear booking cannot be sent twice', async ({ page }) => {
  await setup(page, { slots: null });
  await launcherOf(page).click();
  await endOf(page).click();
  const out = page.getByRole('link', { name: 'Kalender öffnen' });
  await expect(out).toHaveAttribute('href', 'https://cal.com/example/project');
  await expect(out).toHaveAttribute('data-track-action', 'chat_booking');
  await page.unrouteAll();
  await setup(page, { bookings: [[502, { ok: false, error_code: 'booking_unclear', error: 'Bitte sehen Sie in Ihr Postfach.' }]] });
  await page.evaluate(() => sessionStorage.clear());
  await page.reload();
  await launcherOf(page).click();
  await endOf(page).click();
  await page.getByRole('button', { name: '9:00', exact: true }).click();
  await page.getByLabel('Name', { exact: true }).fill('Petra Muster');
  await page.locator('.hu-chat').getByLabel('E-Mail').fill('petra@example.invalid');
  await page.getByRole('button', { name: /buchen$/ }).click();
  const hint = page.locator('.hu-chat__card-status:visible');
  const only = async () => {
    await expect(hint).toContainText('Ob Mo, 4. Januar, 9:00 Uhr gebucht ist, ist gerade unklar.');
    await expect(hint).toContainText('test@example.invalid');
    await expect(page.locator('.hu-chat__stage:visible :is(button, a)')).toHaveCount(0);
  };
  await only();
  await page.reload();
  await launcherOf(page).click();
  await only();
  await page.getByRole('button', { name: 'Neues Gespräch' }).click();
  await endOf(page).click();
  await only();
});

test('booking does not wait for an answer that is still on its way', async ({ page }) => {
  const { release } = await setup(page, { delayed: true });
  await launcherOf(page).click();
  await page.locator('.hu-chat__input').fill('Meine Frage');
  await page.locator('.hu-chat__input').press('Enter');
  await endOf(page).click();
  await expect(heading(page, 'Wann passt es Ihnen?')).toBeFocused();
  await expect(page.locator('.hu-chat__status')).toBeHidden();
  await expect(page.locator('.hu-chat__said')).toHaveText('Sie: Meine Frage');
  release();
  await endOf(page).click();
  await expect(page.locator('.hu-chat__booking')).toHaveCount(1);
});

for (const [start, entries] of [['/', 3], ['/solar-waermepumpen-leadgenerierung/', 3]]) {
  test(`phone welcome shows ${entries} full entries within 55 % of the height on ${start}`, async ({ page }) => {
    await page.setViewportSize({ width: 390, height: 844 });
    await setup(page, { start });
    await page.locator('.hu-chat__orb').click();
    await arrived(page);
    const chips = page.locator('.hu-chat__chip');
    await expect(chips).toHaveCount(entries);
    if (start !== '/') await expect(chips.last()).toHaveText('Zum kostenlosen Marktcheck');
    for (const chip of await chips.all()) {
      await expect(chip).toBeInViewport({ ratio: 1 });
      expect((await chip.boundingBox()).height).toBeGreaterThanOrEqual(44);
    }
    expect((await page.locator('#hu-chat-bar').boundingBox()).height).toBeLessThanOrEqual(844 * 0.55);
  });
}

for (const width of [320, 390, 768, 1440]) {
  test(`welcome fits at double text size and keeps the entry usable at ${width}`, async ({ page }) => {
    await page.setViewportSize({ width, height: 844 });
    await setup(page);
    await page.addStyleTag({ content: 'html{font-size:200%} h1{font-size:1rem}' });
    await launcherOf(page).click();
    await arrived(page);
    const panel = page.locator('#hu-chat-bar');
    expect(await panel.evaluate(n => n.scrollWidth - n.clientWidth)).toBeLessThanOrEqual(0);
    await expect(page.getByRole('button', { name: 'Termin wählen' })).toBeVisible();
    if (width <= 768) await expect(page.locator('.hu-chat__chips')).toHaveCSS('grid-auto-flow', 'row');
    await page.getByRole('button', { name: 'Neue Website planen' }).press('Enter');
    await expect(page.locator('.hu-chat__said')).toHaveText('Sie: Wir brauchen eine neue Website.');
    await expect(page.locator('.hu-chat__run')).toHaveCSS('display', 'block');
    await expect(page.locator('.hu-chat__msg--assistant')).toBeVisible();
    await page.getByRole('button', { name: 'Neues Gespräch' }).click();
    await expect(page.locator('.hu-chat__line .hu-chat__name')).toContainText('KI-Assistent');
    await expect(page.locator('.hu-chat__chip')).toHaveCount(3);
  });
}

test('booking card fits with doubled text at 320 px', async ({ page }) => {
  await page.setViewportSize({ width: 320, height: 568 });
  await setup(page);
  await page.addStyleTag({ content: 'html{font-size:200%} h1{font-size:1rem}' });
  await launcherOf(page).click();
  await endOf(page).click();
  const over = () => page.evaluate(() => Math.max(document.documentElement.scrollWidth - 320, ...['#hu-chat-bar', '.hu-chat__log'].map(q => { const n = document.querySelector(q); return n.scrollWidth - n.clientWidth; })));
  await page.getByRole('group', { name: 'Uhrzeit' }).waitFor();
  expect(await over()).toBeLessThanOrEqual(0);
  await page.getByRole('button', { name: '9:00', exact: true }).click();
  expect(await over()).toBeLessThanOrEqual(0);
});

test('a running booking locks every other way and stays visible at 320 px', async ({ page }) => {
  await page.setViewportSize({ width: 320, height: 568 });
  const { requests } = await setup(page);
  let release;
  const wait = new Promise(resolve => { release = resolve; });
  await page.route('**/chat/booking', async route => {
    requests.push('booking');
    await wait;
    await route.fulfill({ status: 429, contentType: 'application/json', body: JSON.stringify({ ok: false, error_code: 'rate_limited', error: 'Zu viele Versuche.' }) });
  });
  await launcherOf(page).click();
  await endOf(page).click();
  await page.getByRole('button', { name: '9:00', exact: true }).click();
  await page.getByLabel('Name', { exact: true }).fill('Petra Muster');
  await page.locator('.hu-chat').getByLabel('E-Mail').fill('petra@example.invalid');
  const book = page.getByRole('button', { name: /buchen$/ });
  await book.click();
  const status = page.locator('.hu-chat__card-status');
  await expect(status).toHaveText('Wird gebucht …');
  await expect(status).toBeInViewport({ ratio: 1 });
  for (const name of ['Andere Zeit', 'Termin wählen', 'Neues Gespräch']) await expect(page.getByRole('button', { name })).toBeDisabled();
  // Folding the band away and back keeps the progress.
  await page.getByRole('button', { name: 'Argos einklappen' }).click();
  await page.locator('.hu-chat__orb').click();
  await expect(status).toHaveText('Wird gebucht …');
  release();
  await expect(status).toHaveText('Zu viele Versuche.');
  await expect(status).toBeInViewport({ ratio: 1 });
  await expect(book).toBeEnabled();
  await expect(page.getByRole('button', { name: 'Andere Zeit' })).toBeEnabled();
  expect(requests.filter(entry => entry === 'booking')).toHaveLength(1);
  expect(await page.evaluate(() => JSON.parse(sessionStorage.getItem('hu-chat-v1')).pending)).toBeUndefined();
});

test('weekend wishes show available weekdays even with stale weekend slots', async ({ page }) => {
  await setup(page, { slots: { ok: true, tage: [...weekendDays, ...freeDays] } });
  await store(page, [{ role: 'user', text: 'Am Sonntag?' }, { role: 'assistant', termin: { gespraech: 'agentur', tag: '2027-01-03' } }]);
  await launcherOf(page).click();
  await expect(page.getByRole('group', { name: 'Tag' }).getByRole('button')).toHaveText(['Mo 4. Jan.', 'Di 5. Jan.']);
  await expect(page.locator('.hu-chat__card-status')).toContainText('Am Wochenende finden keine Gespräche statt.');
});

test('a wished day beyond the shown ones is not called taken', async ({ page }) => {
  await setup(page);
  await store(page, [{ role: 'user', text: 'Ende Januar?' }, { role: 'assistant', termin: { gespraech: 'projekt', anliegen: '', tag: '2027-01-29' }, cardDone: false }]);
  await launcherOf(page).click();
  await expect(page.locator('.hu-chat__card-status')).toHaveText('Hier stehen nur die nächsten freien Tage. Spätere Termine zeigt der ganze Kalender.');
  await expect(page.getByRole('link', { name: 'Kalender öffnen' })).toBeVisible();
  await expect(page.getByRole('group', { name: 'Tag' })).toBeVisible();
});

test('the confirmation is not cut off with doubled text at 320 px', async ({ page }) => {
  await page.setViewportSize({ width: 320, height: 568 });
  await setup(page);
  await page.addStyleTag({ content: 'html{font-size:200%} h1{font-size:1rem}' });
  await store(page, [{ role: 'assistant', termin: { gespraech: 'projekt', eigen: true }, cardDone: true, wann: 'Donnerstag, 14. Januar, 10:00 Uhr', doneText: 'Die Einladung geht an petra.mustermann-langername@example.invalid.' }]);
  await launcherOf(page).click();
  expect(await page.locator('.hu-chat__log').evaluate(log => log.scrollWidth - log.clientWidth)).toBeLessThanOrEqual(0);
});
