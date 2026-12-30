const { test, expect } = require('@playwright/test');
const { execFileSync } = require('node:child_process');
const { readFileSync } = require('node:fs');
const path = require('node:path');
const theme = path.resolve(__dirname, '../../blocksy-child');
const render = route => execFileSync('php', [path.join(__dirname, 'render-chat.php'), route], { encoding: 'utf8' });
const system = readFileSync(path.join(theme, 'assets/css/system.css'), 'utf8');
const answer = 'event: text\ndata: {"text":"Gern. Was soll Ihre Website leisten?"}\n\n';

async function setup(page, { fail = false, delayed = false, home = false, body = answer, start = '/', footer = '<footer class="fuss" role="contentinfo">Kontakt <a href="/kontakt/" data-hu-chat-open>Argos fragen</a></footer>' } = {}) {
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
    if (url.pathname.startsWith('/wp-json/')) {
      requests.push(url.pathname);
      await responseReady;
      return route.fulfill(fail
        ? { status: 503, contentType: 'application/json', body: JSON.stringify({ message: 'Bitte erneut versuchen.' }) }
        : { contentType: 'text/event-stream', body });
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
    await expect(page.locator('.hu-chat__name')).toHaveText('ARGOS·');
    await expect(page.locator('.hu-chat__top')).not.toContainText('KI-');
    await expect(page.locator('.hu-chat__meta')).toContainText('KI-Assistent');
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
    await expect(page.locator('.hu-chat__name')).toBeVisible();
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
  await expect(page.locator('.hu-chat__status')).toHaveText('Bitte erneut versuchen.');
  await expect(input).toHaveValue('Meine Frage');
  // One message, one error: neither the question nor the failure stays in the log.
  await expect(page.locator('.hu-chat__msg')).toHaveCount(1);
  await expect(page.locator('.hu-chat__said')).toHaveText('Sie: Eine frühere Frage');
  await page.getByRole('button', { name: 'Neues Gespräch' }).click();
  await expect(page.locator('.hu-chat__status')).toBeHidden();
  await expect(page.getByRole('heading', { name: 'Wo hakt es gerade?' })).toBeVisible();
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
  await page.getByRole('button', { name: 'Was kostet das?' }).click();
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
    await page.getByRole('button', { name: 'Was kostet das?' }).click();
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
  await expect(page.locator('.hu-chat__description')).toContainText('fragt frei');
  await expect(page.locator('.hu-chat__direct')).toHaveCount(0);
  await expect(page.locator('.hu-chat__bar a[href*="cal.com"]')).toHaveCount(0);
  await page.getByRole('button', { name: 'Erst mal klein testen' }).click();
  await expect(page.locator('.hu-chat__said')).toHaveText(/^Ihr: /);
  await expect(page.locator('.hu-chat__end')).toHaveText('Eure Anfrage');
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
  const gap = await page.locator('.hu-chat__rail').evaluate(rail => rail.getBoundingClientRect().right - rail.querySelector('.hu-chat__face').getBoundingClientRect().right);
  expect(Math.abs(gap)).toBeLessThan(1);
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

test('the face drives to the entry under the pointer and its eyes rest with reduced motion', async ({ page }) => {
  await setup(page);
  await launcherOf(page).click();
  await arrived(page);
  const chip = page.locator('.hu-chat__chip').nth(2);
  const eyes = page.locator('.hu-chat__rail .hu-chat__eyes');
  const offset = async () => Math.abs((await page.locator('.hu-chat__rail .hu-chat__face').boundingBox()).x + 26 - (await chip.boundingBox()).x - 9);
  await chip.hover();
  await expect.poll(offset).toBeLessThan(1);
  await expect(eyes).not.toHaveCSS('translate', 'none');
  await page.keyboard.press('Escape');
  await page.emulateMedia({ reducedMotion: 'reduce' });
  await page.reload();
  await launcherOf(page).click();
  await chip.hover();
  await expect.poll(offset).toBeLessThan(1);
  await expect(eyes).toHaveCSS('translate', 'none');
  await expect(eyes).toHaveCSS('animation-name', 'none');
});
