const { test, expect } = require('@playwright/test');
const { execFileSync } = require('node:child_process');
const path = require('node:path');

const theme = path.resolve(__dirname, '../../blocksy-child');
async function openReadingView(page, width) {
  // The PHP test checks the locked and unlocked branches before returning the guest view.
  const html = execFileSync('php', [path.join(__dirname, 'event-demo.php'), '--guest'], { encoding: 'utf8' });
  await page.setViewportSize({ width, height: 850 });
  await page.emulateMedia({ reducedMotion: 'reduce' });
  await page.setContent('<!doctype html><style>body{margin:0}</style>' + html);
  for (const name of ['system', 'event-demo']) {
    await page.addStyleTag({ path: path.join(theme, 'assets/css', name + '.css') });
  }
}

async function openDemo(page, width) {
  await openReadingView(page, width);
  await page.addScriptTag({ path: path.join(theme, 'assets/js/event-demo.js') });
}

for (const width of [320, 390, 1440]) {
  test('Leseansicht · Tafel vor dem Skript und stabiler Einstieg bei ' + width, async ({ page }) => {
    await openReadingView(page, width);
    const field = (name) => page.locator('#hu-ed-' + name);
    const stage = page.locator('.supper, .journey-steps, .scene, .scene-actions');
    const layout = () => stage.evaluateAll((nodes) =>
      nodes.filter((el) => !el.hidden && el.offsetHeight).map((el) => [el.offsetTop, el.offsetHeight]),
    );
    await expect(page.locator('.supper > svg')).toBeVisible();
    await expect(field('table-status')).toHaveText('24 Gäste geplant');
    await expect(field('table').locator('.booking-marks').first()).toBeHidden();
    await expect(field('card-label')).toHaveText('Leseansicht');
    await expect(field('question')).toHaveText('Wie findet die Firma uns?');
    await expect(field('message')).toContainText('Kochevent für Firmen in Berlin');
    await expect(field('card')).toBeDisabled();
    await expect(page.locator('[data-channel="ad"]')).toBeDisabled();
    await expect(page.locator('#hu-event-summary')).toContainText('Zahlung separat');
    await page.locator('.scenario summary').press('Enter');
    await expect(field('low')).toHaveText('30');
    await expect(field('high')).toHaveText('50');
    const before = await layout();
    await page.addScriptTag({ path: path.join(theme, 'assets/js/event-demo.js') });
    await expect(field('card')).toBeEnabled();
    await expect(field('card-label')).toHaveText('Überblick öffnen');
    await expect(page.locator('#hu-event-summary')).toBeHidden();
    await expect(field('low')).toBeVisible();
    expect(await layout()).toEqual(before);
    await expect(page.locator('.art svg')).toHaveCount(0);
    await page.locator('[data-channel="ad"]').press('Enter');
    await expect(field('message')).toContainText('Heute kocht das ganze Büro');
    await page.locator('[data-channel="search"]').press('Enter');
    await expect(field('message')).toContainText('Kochevent für Firmen in Berlin');
    for (const view of [0, 3, 0]) await page.locator('[data-v="' + view + '"]').press('Space');
    await expect(page.locator('.art svg')).toHaveCount(1);
    await expect(page.locator('.art svg')).toBeVisible();
  });
}

for (const [width, channel, consent] of [
  [320, 'search', false],
  [390, 'ad', false],
  [736, 'search', true],
  [1120, 'ad', true],
]) {
  test('Firmenabend ' + width + ' · ' + channel + ' bis zur Zahlung', async ({ page }) => {
    const requests = [];
    page.on('request', (request) => requests.push(request.url()));
    await openDemo(page, width);
    const field = (name) => page.locator('#hu-ed-' + name);
    const next = () => field('forward').press('Enter');
    const fits = async () =>
      expect(
        await page.evaluate(() => {
          const root = document.querySelector('#hu-event-demo');
          return root.scrollWidth <= root.clientWidth && document.documentElement.scrollWidth <= innerWidth;
        }),
      ).toBe(true);
    const source = channel === 'ad' ? 'Anzeige' : 'Google-Suche';
    await page.locator('[data-channel="' + channel + '"]').press('Space');
    await expect(field('reservation')).toContainText(source);
    await fits();
    await next();
    await expect(field('effect')).toContainText(channel === 'ad' ? 'Pasta-Idee' : 'Suche');
    await next();
    await field('method').locator('summary').press('Enter');
    await expect(field('method').locator('p').first()).toBeVisible();
    if (consent) await field('opt-in').press('Space');
    await field('back').click();
    await next();
    expect(await field('opt-in').isChecked()).toBe(consent);
    await next();
    await expect(field('effect')).toContainText(consent ? /mit Zustimmung/i : /Ohne Zustimmung/);
    await expect(field('table-status')).toHaveText('24 Plätze angefragt');
    await expect(field('attempts')).toHaveText('1 Versuch');
    await expect(field('inbox')).toHaveText('1 Anfrage');
    await expect(field('reported')).toHaveText(channel === 'ad' && consent ? '1 Meldung' : '0 Meldungen');
    await page.locator('[data-step="0"]').click();
    await page.locator('[data-step="2"]').click();
    await expect(field('forward')).toContainText('Zum Auftrag');
    await fits();
    await next();
    await next();
    await expect(field('origin')).toContainText(source);
    await field('case-next').click();
    await field('case-next').click();
    await field(channel === 'ad' ? 'case-next' : 'case-alt').click();
    await expect(field('deals')).toHaveText('1');
    await field('return').click();
    await expect(field('table-status')).toHaveText('24 Plätze gebucht');
    const rows = field('table').locator('.booking-marks');
    await expect(rows).toHaveCount(2);
    for (const row of await rows.all()) {
      await expect(row).toBeVisible();
      // Each row must fit all twelve repeats, even on a narrow phone.
      expect(await row.evaluate((strip) => {
        const pattern = document.getElementById('ed-booking');
        const table = strip.closest('#hu-ed-table').getBoundingClientRect();
        const bounds = strip.getBoundingClientRect();
        return strip.width.baseVal.value / pattern.width.baseVal.value === 12 &&
          bounds.left >= table.left && bounds.right <= table.right &&
          bounds.top >= table.top - 1 && bounds.bottom <= table.bottom + 1;
      })).toBe(true);
    }
    await expect(field('message')).toContainText('0 € eingegangen');
    await fits();
    await next();
    await field('case-next').click();
    await field('case-alt').click();
    await field('return').click();
    await expect(field('example')).toContainText('800 €');
    await next();
    await field('case-next').click();
    await field('return').click();
    await expect(field('message')).toHaveText('1.200 € eingegangen');
    await field('again').click();
    await expect(field('table-status')).toHaveText('24 Gäste geplant');
    await expect(field('table').locator('.booking-marks').first()).toBeHidden();
    expect(requests).toEqual([]);
  });
}

test('Berlin-Test · Grenzen des Beispiels', async ({ page }) => {
  await openDemo(page, 320);
  await page.locator('.scenario summary').click();
  await expect(page.locator('#hu-ed-low')).toHaveText('30');
  await expect(page.locator('#hu-ed-high')).toHaveText('50');
  await page.locator('#hu-ed-try-budget').click();
  await expect(page.locator('#hu-ed-budget')).toHaveValue('1500');
  await expect(page.locator('#hu-ed-price')).toHaveText('50,00 €');
  await page.locator('#hu-ed-count').press('End');
  await expect(page.locator('#hu-ed-val')).toHaveText('50');
  await expect(page.locator('#hu-ed-price')).toHaveText('30,00 €');
  await page.locator('#hu-ed-count').press('Home');
  await expect(page.locator('#hu-ed-price')).toHaveText('–');
});

for (const [width, consent] of [
  [320, false],
  [1120, true],
]) {
  test('Anfrage ' + width + ' · erst nach erfolgreichem Speichern zählen', async ({ page }) => {
    const requests = [];
    page.on('request', (request) => requests.push(request.url()));
    await openDemo(page, width);
    const field = (name) => page.locator('#hu-ed-' + name);
    const receipt = async (attempts, inbox, reports) => {
      await expect(field('attempts')).toHaveText(attempts);
      await expect(field('inbox')).toHaveText(inbox);
      await expect(field('reported')).toHaveText(reports);
      expect(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth)).toBe(true);
    };
    await page.locator('[data-channel="ad"]').press('Enter');
    await page.locator('[data-step="2"]').press('Enter');
    for (const [key, value] of [
      ['city', 'berlin'],
      ['date', 'Freitag im April'],
    ]) {
      await field(key).selectOption('');
      await expect(field('fail')).toBeHidden();
      await field('forward').press('Enter');
      await expect(field(key)).toBeFocused();
      await expect(field(key)).toHaveAttribute('aria-invalid', 'true');
      await receipt('0 Versuche', '0 Anfragen', '0 Meldungen');
      await field(key).selectOption(value);
    }
    if (consent) await field('opt-in').press('Space');
    await field('fail').press('Enter');
    await expect(field('table-status')).toHaveText('Eingang fehlt');
    await receipt('1 Versuch', '0 Anfragen', '0 Meldungen');
    await page.locator('[data-v="1"]').press('Enter');
    await expect(field('origin')).toHaveText('0 Anfragen');
    await expect(field('case-next')).toHaveText('Zur Anfrage');
    await field('case-next').press('Enter');
    await expect(field('date')).toHaveValue('Freitag im April');
    expect(await field('opt-in').isChecked()).toBe(consent);
    await field('forward').press('Enter');
    await expect(field('request')).toBeHidden();
    await receipt('2 Versuche', '1 Anfrage', consent ? '1 Meldung' : '0 Meldungen');
    await page.locator('[data-v="1"]').press('Enter');
    await expect(field('origin')).toContainText('Freitag, 9. April · Anzeige');
    await field('return').press('Enter');
    await field('back').press('Enter');
    await receipt('2 Versuche', '1 Anfrage', consent ? '1 Meldung' : '0 Meldungen');
    await field('again').press('Enter');
    await page.locator('[data-step="2"]').press('Enter');
    await expect(field('opt-in')).not.toBeChecked();
    await receipt('0 Versuche', '0 Anfragen', '0 Meldungen');
    expect(requests).toEqual([]);
  });
}

for (const [width, owner] of [
  [320, 'Team Berlin'],
  [1120, 'Zentrale'],
]) {
  test('Vertrieb ' + width + ' · ein Angebot mit zwei möglichen Antworten', async ({ page }) => {
    const requests = [];
    page.on('request', (request) => requests.push(request.url()));
    await openDemo(page, width);
    const field = (name) => page.locator('#hu-ed-' + name);
    const press = (name) => field(name).press('Enter');
    const order = () => page.locator('[data-step="3"]').press('Enter');
    const checkTotals = async (value, paid, count) => {
      await expect(field('value')).toHaveText(value);
      await expect(field('paid')).toHaveText(paid);
      await expect(field('deals')).toHaveText(count);
      expect(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth)).toBe(true);
    };
    await order();
    await expect(field('plan')).toBeHidden();
    await press('forward');
    await field('date').selectOption('Freitag im April');
    await press('forward');
    await press('forward');
    await expect(field('plan').locator('circle')).toHaveCount(24);
    await expect(field('example')).toContainText('Freitag, 9. April');
    await press(owner === 'Zentrale' ? 'alternative' : 'decide');
    await expect(field('question')).toBeFocused();
    await expect(field('effect')).toContainText('24 Gäste zu je 50 €, insgesamt 1.200 €');
    await expect(field('context')).toContainText(owner);
    await press('forward');
    await expect(field('origin')).toContainText(owner);
    await press('return');
    await press('decide');
    await expect(field('table-status')).toHaveText('Angebot verschickt');
    await checkTotals('0 €', '0 €', '0');
    await press('alternative');
    await expect(field('seats')).toHaveText('24 Plätze bleiben frei');
    await expect(field('table').locator('.booking-marks').first()).toBeHidden();
    await checkTotals('0 €', '0 €', '0');
    await press('forward');
    await expect(field('case-status')).toContainText('Kein Auftrag');
    await expect(page.locator('.case-steps .reached')).toHaveCount(2);
    await expect(field('case-next')).toBeHidden();
    await press('return');
    await press('decide');
    await expect(field('message')).toHaveText('Angebot über 1.200 €');
    await press('team');
    await expect(field('seats')).toHaveText('24 Plätze gebucht');
    await expect(field('plan')).toHaveClass(/booked/);
    await checkTotals('1.200 €', '0 €', '1');
    await press('forward');
    await press('forward');
    await press('case-next');
    await press('case-alt');
    await press('return');
    await order();
    await checkTotals('1.200 €', '400 €', '1');
    await expect(field('sales')).toBeHidden();
    await press('again');
    await order();
    await expect(field('plan')).toBeHidden();
    await expect(field('deals')).toHaveText('0');
    expect(requests).toEqual([]);
  });
}

for (const [width, first] of [
  [320, 'online'],
  [1120, 'team'],
]) {
  test('Automatisierung · ' + first + ' zuerst, beide Zusagen zählen einmal', async ({ page }) => {
    const requests = [];
    page.on('request', (request) => requests.push(request.url()));
    await openDemo(page, width);
    const field = (name) => page.locator('#hu-ed-' + name);
    const press = (name) => field(name).press('Enter');
    const other = first === 'online' ? 'team' : 'online';
    const check = async (count, paid = '0 €') => {
      await expect(field('result')).toHaveText(
        count === 2 ? '2 Bestätigungen · 1 Auftrag' : '1 Bestätigung · 1 Auftrag',
      );
      await expect(field('routes').locator('.recorded')).toHaveCount(count);
      await expect(field('table').locator('.booking-marks').first()).toBeVisible();
      await expect(field('seats')).toHaveText('24 Plätze gebucht');
      await expect(field('deals')).toHaveText('1');
      await expect(field('value')).toHaveText('1.200 €');
      await expect(field('paid')).toHaveText(paid);
      await expect(field(first)).toBeDisabled();
      expect(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth)).toBe(true);
    };
    await page.locator('[data-step="2"]').press('Enter');
    await press('forward');
    await press('forward');
    await press('decide');
    await press('decide');
    await expect(field('result')).toHaveText('B-042 · 0 Aufträge');
    await expect(field('table').locator('.booking-marks').first()).toBeHidden();
    await field(first).press('Space');
    await expect(field('question')).toBeFocused();
    await check(1);
    await field('match').locator('summary').press('Enter');
    await expect(field('match').locator('p')).toBeVisible();
    await press(other);
    await check(2);
    await expect(field(other)).toBeDisabled();
    await page.locator('[data-v="1"]').press('Enter');
    await expect(field('case-status')).toContainText(
      first === 'online' ? 'Online angenommen' : 'Durch das Team bestätigt',
    );
    await expect(field('case-text')).toContainText('Beide Bestätigungen');
    await press('return');
    await press('back');
    await check(2);
    await press('decide');
    await expect(field('result')).toHaveText('B-042 · 0 Aufträge');
    await expect(field('table').locator('.booking-marks').first()).toBeHidden();
    await expect(field('deals')).toHaveText('0');
    await press('forward');
    await press(first === 'online' ? 'case-alt' : 'case-next');
    await press('case-next');
    await press('case-alt');
    await press('return');
    await press('back');
    await check(1, '400 €');
    await press(other);
    await check(2, '400 €');
    await press('forward');
    await expect(field('example')).toContainText('800 €');
    await press('forward');
    await press('case-next');
    await press('return');
    await press('back');
    await check(2, '1.200 €');
    await expect(field('sales')).toBeHidden();
    await press('again');
    await expect(field('routes')).toBeHidden();
    await expect(field('deals')).toHaveText('0');
    expect(requests).toEqual([]);
  });
}

for (const [width, partial] of [
  [320, true],
  [1120, false],
]) {
  test('Finanzen ' + width + ' · Rechnung, Kurs und Gutschein im selben Beispieltag', async ({ page }) => {
    const requests = [];
    page.on('request', (request) => requests.push(request.url()));
    await openDemo(page, width);
    const field = (name) => page.locator('#hu-ed-' + name);
    const press = (name) => field(name).press('Enter');
    const totals = async (income, due) => {
      for (const prefix of ['', 'total-']) {
        await expect(field(prefix + 'in')).toHaveText(income);
        await expect(field(prefix + 'due')).toHaveText(due);
      }
      expect(
        await page.evaluate(() => {
          const demo = document.querySelector('#hu-event-demo');
          return demo.scrollWidth <= demo.clientWidth && document.documentElement.scrollWidth <= innerWidth;
        }),
      ).toBe(true);
    };
    await page.locator('[data-step="4"]').press('Enter');
    await expect(field('payments')).toBeHidden();
    await totals('100 €', '120 €');
    await page.locator('[data-step="2"]').press('Enter');
    await press('forward');
    await press('forward');
    await press('decide');
    await press('decide');
    await press('online');
    await press('forward');
    await expect(field('order-value')).toHaveText('1.200 €');
    await expect(field('berlin-due')).toHaveText('–');
    await totals('100 €', '120 €');
    await press('bill');
    await expect(field('question')).toBeFocused();
    await totals('100 €', '1.320 €');
    if (partial) {
      await press('deposit');
      await expect(field('deposit')).toBeHidden();
      await expect(field('portion')).toHaveText('Ein Drittel');
      await expect(field('berlin-due')).toHaveText('800 €');
      await totals('500 €', '920 €');
    }
    await press('course');
    await totals(partial ? '620 €' : '220 €', partial ? '800 €' : '1.200 €');
    await press('voucher');
    await expect(field('gift-state')).toContainText('eingelöst');
    await expect(field('impact')).toContainText('schon beim Verkauf');
    await totals(partial ? '620 €' : '220 €', partial ? '800 €' : '1.200 €');
    await field('cashbook').locator('summary').press('Enter');
    await expect(field('addition')).toContainText(partial ? '620 €' : '220 €');
    await press('forward');
    await page.locator('[data-a="1"]').press('Enter');
    await press('return');
    await totals(partial ? '500 €' : '100 €', partial ? '920 €' : '1.320 €');
    await expect(field('addition')).toBeVisible();
    await press('settle');
    await expect(field('payments')).toBeHidden();
    await expect(field('message')).toHaveText('1.200 € eingegangen');
    await expect(field('portion')).toHaveText('100 %');
    await totals('1.300 €', '120 €');
    await press('course');
    await press('voucher');
    await totals('1.420 €', '0 €');
    await expect(field('deals')).toHaveText('1');
    await press('again');
    await page.locator('[data-step="4"]').press('Enter');
    await totals('100 €', '120 €');
    await expect(field('balance')).toBeHidden();
    expect(requests).toEqual([]);
  });
}

for (const [width, date, day, week] of [
  [320, 'Donnerstag im März', 2, '16. bis 19. März'],
  [1120, 'Freitag im April', 3, '6. bis 9. April'],
]) {
  test('Standorte · ' + date + ' von der Anfrage bis zur Anzahlung', async ({ page }) => {
    const requests = [];
    page.on('request', (request) => requests.push(request.url()));
    await openDemo(page, width);
    const field = (name) => page.locator('#hu-ed-' + name);
    const press = (name) => field(name).press('Enter');
    const row = (i) => page.locator('.week-row').nth(i);
    const slot = (i, j) => row(i).locator('button').nth(j);
    const berlin = row(0).locator('.load b');
    await page.locator('[data-step="2"]').press('Enter');
    await field('date').selectOption(date);
    for (const action of ['forward', 'forward', 'decide', 'decide', 'compare']) await press(action);
    await expect(field('venue-title')).toBeFocused();
    await expect(field('week')).toContainText(week);
    await expect(berlin).toHaveText('50 %');
    await expect(slot(0, day)).toHaveAccessibleName(/Frei, Firmenabend für 24 Gäste, Auftrag öffnen/);
    await expect(slot(0, day)).not.toHaveAttribute('aria-pressed', /.*/);
    await slot(0, day).press('Space');
    await expect(field('question')).toBeFocused();
    await expect(field('result')).toHaveText('B-042 · 0 Aufträge');
    await expect(field('table').locator('.booking-marks').first()).toBeHidden();
    await press('compare');
    await expect(field('consequence')).toContainText('8 von 16');
    await slot(1, 1).press('Space');
    await expect(row(1).locator('.load b')).toHaveText('100 %');
    await expect(field('consequence')).toContainText('Hamburg ist ausgebucht');
    await slot(1, 1).press('Space');
    for (const action of ['back-to-story', 'online', 'team', 'compare']) await press(action);
    await expect(berlin).toHaveText('75 %');
    await expect(slot(0, day)).toHaveAccessibleName(/Belegt, Firmenabend für 24 Gäste, Zahlung öffnen/);
    await expect(page.locator('.company-night')).toHaveCount(1);
    const background = (el) => el.evaluate((node) => getComputedStyle(node).backgroundColor);
    expect(await background(slot(0, day))).not.toEqual(await background(slot(0, 0)));
    await expect(field('deals')).toHaveText('1');
    await expect(field('consequence')).toContainText('7 von 16');
    await press('plan-ads');
    await field('proof').check();
    await field('slots').check();
    await press('check-week');
    await slot(0, day === 2 ? 3 : 2).press('Space');
    await expect(berlin).toHaveText('100 %');
    await expect(field('consequence')).toContainText('6 von 16');
    await expect(field('free')).toHaveText(
      day === 2 ? 'Frei am Freitag · Hannover' : 'Frei am Donnerstag · Hannover, Bremen',
    );
    await expect(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth)).toBe(true);
    await press('plan-ads');
    await expect(field('slots')).toBeDisabled();
    await expect(field('slots')).not.toBeChecked();
    await expect(field('status')).toHaveText('Keine freien Abende');
    await press('check-week');
    await press('reset-week');
    await expect(berlin).toHaveText('75 %');
    for (const action of ['back-to-story', 'forward', 'bill', 'deposit', 'compare']) await press(action);
    await expect(berlin).toHaveText('75 %');
    await press('back-to-story');
    await expect(field('berlin-due')).toHaveText('800 €');
    expect(requests).toEqual([]);
  });
}

for (const width of [320, 1120]) {
  test('Geschäftsführung · vom Firmenabend zur nächsten Anzeige bei ' + width, async ({ page }) => {
    const requests = [];
    page.on('request', (request) => requests.push(request.url()));
    await openDemo(page, width);
    const field = (name) => page.locator('#hu-ed-' + name);
    const press = (name) => field(name).press('Enter');
    await page.locator('[data-channel="ad"]').press('Space');
    for (const step of [
      'forward',
      'forward',
      'forward',
      'forward',
      'decide',
      'decide',
      'online',
      'team',
      'forward',
      'bill',
      'deposit',
      'forward',
      'review',
    ])
      await press(step);
    await expect(field('review-title')).toBeFocused();
    await expect(field('capacity')).toContainText('75 %');
    await expect(field('invest')).toBeDisabled();
    await field('proof').press('Space');
    await expect(field('invest')).toBeDisabled();
    await field('slots').press('Space');
    await expect(field('order-price')).toHaveText('300 €');
    await expect(field('yield')).toHaveText('2 von 12 gebucht · 16,7 %');
    await press('invest');
    await expect(field('brief-title')).toContainText('Freitag, 19. März');
    await expect(field('brief-note')).toContainText('je 150 €');
    await expect(field('used')).toHaveText('600 €');
    await expect(field('planned')).toHaveText('300 €');
    await expect(field('committed')).toHaveCSS('stroke', /hu-ed-reserve/);
    await expect(field('committed')).toHaveAttribute('d', 'M0 5H180');
    await expect(field('spent')).toHaveAttribute('d', 'M0 5H120');
    await expect(field('left')).toHaveText('600 €');
    await page.locator('.allocation summary').press('Enter');
    await expect(field('invest')).toHaveAttribute('aria-pressed', 'true');
    expect(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth)).toBe(true);
    await press('hold');
    await expect(field('left')).toHaveText('900 €');
    await expect(field('variants')).toBeHidden();
    await press('invest');
    await press('resume');
    await expect(field('berlin-due')).toHaveText('800 €');
    await press('compare');
    await page.locator('.evening').nth(3).press('Space');
    await press('plan-ads');
    await expect(field('status')).toHaveText('Keine freien Abende');
    await expect(field('planned')).toHaveText('0 €');
    await expect(field('invest')).toBeDisabled();
    await expect(field('variants')).toBeHidden();
    expect(requests).toEqual([]);
  });
}

test('Berlin-Test · keine Aufträge, zu teure Anfragen und Budgetgrenzen', async ({ page }) => {
  await openDemo(page, 390);
  const field = (name) => page.locator('#hu-ed-' + name);
  await page.locator('[data-v="2"]').press('Enter');
  await field('proof').check();
  await field('slots').check();
  await field('orders').press('Home');
  await expect(field('order-price')).toHaveText('–');
  await expect(field('status')).toHaveText('Anfragen nachfassen');
  await expect(field('invest')).toBeDisabled();
  await field('orders').press('End');
  await field('count').press('ArrowLeft');
  await expect(field('won')).toHaveText('11');
  await expect(field('status')).toHaveText('Werbung pausieren');
  await field('count').press('Home');
  await expect(field('orders')).toBeDisabled();
  await expect(field('won')).toHaveText('0');
  await expect(field('invest')).toBeDisabled();
  await field('count').press('End');
  await field('orders').press('ArrowRight');
  await expect(field('status')).toHaveText('Qualität prüfen');
  await field('budget').press('End');
  await expect(field('status')).toHaveText('Budget ausgeschöpft');
  await expect(field('left')).toHaveText('0 €');
  await expect(field('invest')).toBeDisabled();
  await field('budget').press('ArrowLeft');
  await field('count').press('ArrowLeft');
  await field('count').press('ArrowLeft');
  await field('invest').press('Enter');
  await expect(field('planned')).toHaveText('50 €');
  await expect(field('brief-note')).toContainText('je 25 €');
  await expect(field('left')).toHaveText('0 €');
  await field('proof').uncheck();
  await expect(field('planned')).toHaveText('0 €');
  await expect(field('invest')).toBeDisabled();
});

for (const width of [320, 1120]) {
  test('Tischkarte · aus dem Rückblick zur offenen Rechnung bei ' + width, async ({ page }) => {
    const requests = [];
    page.on('request', (request) => requests.push(request.url()));
    await openDemo(page, width);
    const field = (name) => page.locator('#hu-ed-' + name);
    const press = (name) => field(name).press('Enter');
    const stop = (name) => page.locator('[data-stop="' + name + '"]');
    const tab = (n) => page.locator('[data-v="' + n + '"]').press('Enter');
    await press('card');
    await expect(field('route-title')).toBeFocused();
    await expect(stop('inbox')).toContainText('Noch kein Eingang');
    await stop('money').press('Space');
    await expect(field('question')).toBeFocused();
    await expect(page.locator('.journey-steps .passed')).toHaveCount(0);
    await tab(1);
    await expect(field('origin')).toHaveText('0 Anfragen');
    await expect(page.locator('.case-steps .reached')).toHaveCount(0);
    await tab(3);
    await press('card');
    await stop('start').press('Enter');
    await page.locator('[data-channel="ad"]').press('Space');
    for (const action of ['forward', 'forward', 'fail', 'card']) await press(action);
    await expect(stop('inbox')).toHaveAttribute('aria-current', 'step');
    await expect(stop('inbox')).toContainText('fehlgeschlagen');
    await stop('inbox').press('Space');
    await expect(field('attempts')).toHaveText('1 Versuch');
    for (const action of [
      'forward',
      'forward',
      'decide',
      'decide',
      'online',
      'team',
      'forward',
      'bill',
      'deposit',
    ])
      await press(action);
    await page.locator('[data-step="0"]').press('Enter');
    await press('card');
    await expect(field('route-title')).toContainText('800 €');
    await expect(stop('money')).toHaveAttribute('aria-current', 'step');
    await expect(stop('money')).toContainText('400 € bezahlt');
    await expect(stop('week')).toContainText('1 von 4');
    await expect(stop('order')).toContainText('1 Auftrag · 1.200 €');
    await expect(stop('start')).toContainText('Anzeige');
    await expect(page.locator('.journey-steps')).toBeHidden();
    expect(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth)).toBe(true);
    await page.keyboard.press('Escape');
    await expect(field('card')).toBeFocused();
    await expect(field('card')).toHaveAttribute('aria-expanded', 'false');
    await expect(page.locator('[data-step="0"]')).toHaveAttribute('aria-pressed', 'true');
    await press('card');
    await stop('money').press('Enter');
    await expect(field('berlin-due')).toHaveText('800 €');
    await press('settle');
    await press('card');
    await expect(stop('money')).toContainText('1.200 € bezahlt · 0 € offen');
    await expect(stop('ads')).toHaveAttribute('aria-current', 'step');
    await stop('ads').press('Enter');
    await field('proof').check();
    await field('slots').check();
    await press('invest');
    await press('resume');
    await press('card');
    await expect(stop('ads')).toContainText('300 € eingeplant');
    await stop('week').press('Enter');
    await expect(field('venue-title')).toBeFocused();
    await press('back-to-story');
    await expect(field('berlin-due')).toHaveText('0 €');
    await expect(field('deals')).toHaveText('1');
    expect(requests).toEqual([]);
  });
}

test('Tischkarte · direkter Einstieg im Dashboard mit Absage und Neustart', async ({ page }) => {
  await openDemo(page, 390);
  const press = (name) => page.locator('#hu-ed-' + name).press('Enter');
  await page.locator('[data-v="1"]').press('Space');
  for (const action of ['case-next', 'case-alt', 'return', 'card']) await press(action);
  await expect(page.locator('[data-stop="start"]')).toContainText('Herkunft unbekannt');
  await expect(page.locator('[data-stop="order"]')).toContainText('Abgesagt');
  await expect(page.locator('[data-stop="week"]')).toHaveAttribute('aria-current', 'step');
  await press('again');
  await expect(page.locator('#hu-ed-route')).toBeHidden();
  await press('card');
  await expect(page.locator('[data-stop="inbox"]')).toContainText('Noch kein Eingang');
  await press('close-route');
  await expect(page.locator('#hu-ed-card')).toBeFocused();
});

for (const width of [320, 390, 1440]) {
  test('Gedeck · Rückweg, Terminwechsel und doppelte Schriftgröße bei ' + width, async ({ page }) => {
    await openDemo(page, width);
    await page.evaluate(() => {
      document.documentElement.style.fontSize = '200%';
    });
    const field = (key) => page.locator('#hu-ed-' + key);
    const press = (key) => field(key).press('Enter');
    const marker = page.locator('.company-night');
    const fits = async () =>
      expect(
        await page.evaluate(() =>
          [
            ...document.querySelectorAll(
              'html, #hu-event-demo, .week-row, .evening, .allocation-key, .rowlabel',
            ),
          ].every((el) => el.scrollWidth <= el.clientWidth + 1),
        ),
      ).toBe(true);
    await page.locator('[data-v="4"]').press('Enter');
    await expect(marker).toHaveAccessibleName(/Donnerstag, 18. März, Frei.*Anfrage öffnen/);
    await fits();
    await marker.press('Enter');
    await expect(field('question')).toBeFocused();
    await fits();
    await field('date').selectOption('Freitag im April');
    await press('compare');
    await expect(marker).toHaveAccessibleName(/Freitag, 9. April, Frei.*Anfrage öffnen/);
    await expect(page.locator('.week-row').first().locator('[aria-pressed]')).toHaveCount(3);
    await marker.press('Space');
    await expect(field('attempts')).toHaveText('0 Versuche');
    for (const key of ['forward', 'forward', 'decide', 'decide', 'online', 'compare']) await press(key);
    await expect(marker).toHaveAccessibleName(/Freitag, 9. April, Belegt.*Zahlung öffnen/);
    await marker.press('Enter');
    await expect(field('bill')).toBeVisible();
    await press('bill');
    await press('deposit');
    await press('compare');
    await marker.press('Space');
    await expect(field('berlin-due')).toHaveText('800 €');
    await expect(field('deals')).toHaveText('1');
    await press('compare');
    await press('plan-ads');
    await field('proof').check();
    await field('slots').check();
    await press('invest');
    await expect(field('planned')).toHaveText('300 €');
    await fits();
  });
}

for (const [width, request, target, date, other] of [
  [320, 'Donnerstag im März', 2, 'Donnerstag, 18. März', 'Freitag, 19. März'],
  [1120, 'Freitag im April', 3, 'Freitag, 9. April', 'Donnerstag, 8. April'],
]) {
  test('Absage · freien Abend neu planen und Angebot wieder öffnen bei ' + width, async ({ page }) => {
    const requests = [];
    page.on('request', (request) => requests.push(request.url()));
    await openDemo(page, width);
    const field = (name) => page.locator('#hu-ed-' + name);
    const press = (name) => field(name).press('Enter');
    const days = field('replan').getByRole('radio');
    const checkBudget = async (planned, left) => {
      await expect(field('used')).toHaveText('600 €');
      await expect(field('planned')).toHaveText(planned);
      await expect(field('left')).toHaveText(left);
      await expect(field('won')).toHaveText('2');
      await expect(field('val')).toHaveText('12');
    };
    await page.locator('[data-step="2"]').press('Enter');
    await field('date').selectOption(request);
    for (const action of ['forward', 'forward', 'decide', 'decide', 'compare', 'plan-ads'])
      await press(action);
    await field('proof').check();
    await field('slots').check();
    await press('invest');
    await expect(field('brief-title')).toContainText(other);
    for (const action of ['resume', 'alternative', 'compare']) await press(action);
    await expect(page.locator('.company-night')).toHaveAccessibleName(/Absage öffnen/);
    await press('plan-ads');
    await expect(field('review-title')).toBeFocused();
    await expect(days.nth(0)).toBeDisabled();
    await expect(days.nth(1)).toBeDisabled();
    await expect(days.nth(target)).toBeChecked();
    await expect(field('selection')).toContainText(date);
    await expect(field('slots')).not.toBeChecked();
    await expect(field('invest')).toBeDisabled();
    await checkBudget('0 €', '900 €');
    await field('slots').press('Space');
    await press('invest');
    await expect(field('brief-title')).toContainText(date);
    await expect(field('copy-b')).toContainText(date.split(', ')[1]);
    await checkBudget('300 €', '600 €');
    await days.nth(target).press(target === 2 ? 'ArrowRight' : 'ArrowLeft');
    await expect(days.nth(5 - target)).toBeFocused();
    await expect(field('selection')).toContainText(other);
    await expect(field('slots')).not.toBeChecked();
    await expect(field('variants')).toBeHidden();
    await checkBudget('0 €', '900 €');
    await field('slots').check();
    await press('invest');
    await expect(field('brief-title')).toContainText(other);
    await press('check-week');
    await page
      .locator('.week-row')
      .first()
      .locator('button')
      .nth(5 - target)
      .press('Space');
    await press('plan-ads');
    await expect(days.nth(5 - target)).toBeDisabled();
    await expect(days.nth(target)).toBeChecked();
    await checkBudget('0 €', '900 €');
    await field('slots').check();
    await press('invest');
    await press('resume');
    await expect(field('deals')).toHaveText('0');
    await expect(field('seats')).toHaveText('24 Plätze bleiben frei');
    await expect(field('table').locator('.booking-marks').first()).toBeHidden();
    await press('decide');
    await press('online');
    await expect(field('deals')).toHaveText('1');
    await press('compare');
    await press('plan-ads');
    await expect(field('replan')).toBeHidden();
    await expect(field('invest')).toBeDisabled();
    await expect(field('status')).toHaveText('Keine freien Abende');
    await checkBudget('0 €', '900 €');
    expect(requests).toEqual([]);
  });
}

for (const width of [320, 1120]) {
  test('Tischkarte · Werbepause und Rückkehr zur Planung bei ' + width, async ({ page }) => {
    await openDemo(page, width);
    const field = (name) => page.locator('#hu-ed-' + name);
    const press = (name) => field(name).press('Enter');
    const ads = page.locator('[data-stop="ads"]');
    const selection = field('replan').getByRole('radio').nth(2);
    const checkFocus = async () => {
      await expect(field('choice-title')).toBeFocused();
      await expect(field('choice-title')).toBeInViewport({ ratio: 1 });
    };
    if (width === 320) {
      await page.setViewportSize({ width, height: 568 });
      await page.evaluate(() => {
        document.documentElement.style.fontSize = '200%';
      });
    }
    const checkCard = async (planned, left) => {
      await expect(ads).toHaveAttribute('aria-current', 'step');
      await expect(ads).toContainText('Donnerstag, 8. April');
      await expect(field('route').locator('.budget-line')).toBeVisible();
      await expect(field('used')).toHaveText('600 €');
      await expect(field('planned')).toHaveText(planned);
      await expect(field('left')).toHaveText(left);
      await expect(page.locator('.budget-line')).toHaveCount(1);
      await expect(page.locator('[data-stop="money"]')).toContainText('Keine Rechnung');
      expect(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth)).toBe(true);
    };
    await page.locator('[data-step="2"]').press('Enter');
    await field('date').selectOption('Freitag im April');
    for (const action of ['forward', 'forward', 'decide', 'decide', 'alternative', 'compare', 'plan-ads'])
      await press(action);
    await selection.check();
    await field('proof').check();
    await field('slots').check();
    for (const action of ['invest', 'hold', 'resume', 'card']) await press(action);
    await expect(field('route-title')).toContainText('pausiert');
    await checkCard('0 €', '900 €');
    await page.keyboard.press('Escape');
    await expect(field('card')).toBeFocused();
    await press('card');
    await ads.press('Enter');
    await checkFocus();
    await expect(page.locator('.allocation .budget-line')).toBeVisible();
    await expect(selection).toBeChecked();
    await field('count').press('ArrowRight');
    await expect(field('hold')).toHaveAttribute('aria-pressed', 'true');
    await field('proof').uncheck();
    await press('resume');
    await press('card');
    await expect(field('route-note')).toContainText('Einwilligung');
    await checkCard('0 €', '900 €');
    await ads.press('Enter');
    await expect(field('review-title')).toBeFocused();
    await expect(field('invest')).toBeDisabled();
    await field('proof').check();
    await press('invest');
    await expect(field('brief-note')).toContainText('je 150 €');
    await press('resume');
    await press('card');
    await checkCard('300 €', '600 €');
    await expect(field('route-note')).toContainText('beiden Anzeigen');
    await ads.press('Space');
    await checkFocus();
    await press('hold');
    await press('resume');
    await press('again');
    await press('card');
    await expect(ads).toContainText('Budget prüfen');
    await expect(field('route').locator('.budget-line')).toHaveCount(0);
  });
}

test('Werbepause · direkter Einstieg und offene Rechnung', async ({ page }) => {
  await openDemo(page, 390);
  const press = (name) => page.locator('#hu-ed-' + name).press('Enter');
  await page.locator('[data-v="2"]').press('Enter');
  for (const step of ['hold', 'resume', 'card']) await press(step);
  await expect(page.locator('[data-stop="ads"]')).toHaveAttribute('aria-current', 'step');
  await page.locator('[data-stop="inbox"]').press('Enter');
  for (const step of ['forward', 'forward', 'decide', 'decide', 'online', 'card']) await press(step);
  await expect(page.locator('[data-stop="ads"]')).toContainText('Pausiert');
  await expect(page.locator('[data-stop="money"]')).toHaveAttribute('aria-current', 'step');
  await page.locator('[data-stop="money"]').press('Enter');
  for (const step of ['bill', 'settle', 'card']) await press(step);
  await expect(page.locator('[data-stop="ads"]')).toHaveAttribute('aria-current', 'step');
  await expect(page.locator('#hu-ed-route-title')).toContainText('pausiert');
  await expect(page.locator('#hu-ed-left')).toHaveText('900 €');
});

test('Abläufe · Team und Automatik bleiben bei doppelter Schrift lesbar', async ({ page }) => {
  await openDemo(page, 320);
  await page.evaluate(() => {
    document.documentElement.style.fontSize = '200%';
  });
  await page.locator('[data-v="0"]').press('Enter');
  for (const width of [320, 390, 540, 640, 1120]) {
    await page.setViewportSize({ width, height: 680 });
    for (const index of [0, 1, 2]) {
      await page.locator('[data-c="' + index + '"]').press('Space');
      const fits = await page.locator('.stage, .node, .node small').evaluateAll((nodes) =>
        nodes.every((node) => node.scrollWidth <= node.clientWidth + 1),
      );
      expect(fits).toBe(true);
    }
  }
});

test('Diagramme · beim Öffnen aufbauen und bei der Rückkehr aktualisieren', async ({ page }) => {
  await openDemo(page, 390);
  const view = (index) => page.locator('[data-v="' + index + '"]').press('Enter');
  const ticks = page.locator('#hu-ed-mark');
  const bars = page.locator('#hu-ed-bars .bar');
  await expect(ticks).toBeEmpty();
  await expect(bars).toHaveCount(0);
  await view(2);
  await expect(ticks.locator('.on')).toHaveCount(12);
  await expect(ticks.locator('i:nth-child(12)')).toHaveClass(/threshold/);
  const first = await ticks.locator('i').first().elementHandle();
  await page.locator('#hu-ed-budget').press('End');
  await page.locator('#hu-ed-count').press('End');
  await view(1);
  await expect(bars).toHaveCount(0);
  await page.locator('#hu-ed-real').press('Enter');
  await expect(bars).toHaveCount(8);
  await view(2);
  expect(await first.evaluate((node) => node.isConnected)).toBe(true);
  await expect(ticks.locator('.on')).toHaveCount(50);
  await expect(ticks.locator('.threshold')).toHaveCount(1);
  await expect(ticks.locator('i:nth-child(30)')).toHaveClass(/threshold/);
  await view(1);
  await expect(bars).toHaveCount(8);
  await expect(bars.first()).toBeVisible();
});

for (const [width, height] of [[320, 640], [390, 844], [1440, 900]]) {
  test('Einstieg · Auswahl, Beispiel und nächster Schritt im Blick bei ' + width, async ({ page }) => {
    await openDemo(page, width);
    await page.setViewportSize({ width, height });
    const field = (name) => page.locator('#hu-ed-' + name);
    const step = (i) => page.locator('[data-step="' + i + '"]');
    const channel = (key) => page.locator('[data-channel="' + key + '"]');
    const inView = async (target) => expect(target).toBeInViewport({ ratio: 1 });
    for (const key of ['ad', 'search']) {
      const choice = channel(key);
      await choice.press('Space');
      await expect(choice).toBeFocused();
      await expect(choice).toHaveAttribute('aria-pressed', 'true');
      await expect(field('message')).toContainText(key === 'ad' ? 'Büro' : 'Kochevent');
      for (const target of [choice, field('message'), field('example'), field('forward')]) await inView(target);
      await field('forward').press('Enter');
      await expect(field('question')).toBeFocused();
      await expect(field('message')).toContainText(key === 'ad' ? 'Pasta von Hand' : 'Berlin für 24');
      for (const target of [field('question'), field('message'), field('forward')]) await inView(target);
      await field('back').press('Enter');
    }
    await expect(field('inbox')).toHaveText('0 Anfragen');
    await expect(field('deals')).toHaveText('0');
    await page.evaluate(() => document.documentElement.style.fontSize = '200%');
    await channel('ad').press('Enter');
    await inView(channel('ad'));
    await step(2).press('Enter');
    await expect(step(2)).toBeFocused();
    await inView(step(2));
    await inView(field('question'));
    await expect(field('context')).toContainText('Anzeige');
  });
}

for (const width of [320, 1024]) {
  test('Anfrage mit großer Schrift · Termin, Tastatur und Rückmeldung bei ' + width, async ({ page }) => {
    await openDemo(page, width);
    const field = (name) => page.locator('#hu-ed-' + name);
    await page.evaluate(() => document.documentElement.style.fontSize = '200%');
    await page.locator('[data-channel="ad"]').press('Enter');
    await field('forward').press('Enter');
    await field('forward').press('Enter');
    await expect(field('question')).toBeFocused();
    await expect(field('question')).toBeInViewport({ ratio: 1 });
    await page.keyboard.press('Tab');
    await expect(field('city')).toBeFocused();
    await page.keyboard.press('Tab');
    await expect(field('date')).toBeFocused();
    await expect(field('date').locator('option:checked')).toHaveAccessibleName('Donnerstag, 18. März');
    for (const name of ['city', 'date']) {
      const room = await field(name).evaluate((select) => {
        const style = getComputedStyle(select);
        const ctx = document.createElement('canvas').getContext('2d');
        ctx.font = style.font;
        const longest = Math.max(...Array.from(select.options, (o) => ctx.measureText(o.label).width));
        return select.clientWidth - parseFloat(style.paddingLeft) - parseFloat(style.paddingRight) - longest;
      });
      expect(room).toBeGreaterThanOrEqual(20); // Platz für den Pfeil des Auswahlfelds.
    }
    await field('date').selectOption('Freitag im April');
    await expect(field('date').locator('option:checked')).toHaveAccessibleName('Freitag, 9. April');
    await page.keyboard.press('Tab');
    await expect(field('opt-in')).toBeFocused();
    await page.keyboard.press('Tab');
    await expect(field('forward')).toBeFocused();
    await page.keyboard.press('Tab');
    await expect(field('fail')).toBeFocused();
    await page.keyboard.press('Enter');
    await expect(field('date')).toHaveValue('Freitag im April');
    await expect(field('inbox')).toHaveText('0 Anfragen');
    await field('forward').press('Enter');
    await expect(field('inbox')).toHaveText('1 Anfrage');
    await expect(field('reported')).toHaveText('0 Meldungen');
    await expect(page.locator('.scene-actions #hu-ed-forward')).toHaveText('Zum Auftrag →');
    const lines = await field('receipt').locator('span, b').evaluateAll((nodes) =>
      nodes.map((el) => {
        const range = document.createRange();
        range.selectNodeContents(el);
        return range.getClientRects().length;
      }),
    );
    expect(lines).toEqual([1, 1, 1, 1, 1, 1]);
    expect(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth)).toBe(true);
  });
}

for (const [width, date, label, target, other] of [
  [320, 'Donnerstag im März', 'Donnerstag, 18. März', 2, 3],
  [390, 'Freitag im April', 'Freitag, 9. April', 3, 2],
  [1440, 'Freitag im April', 'Freitag, 9. April', 3, 2],
]) {
  test('Angebot · derselbe Berliner Abend bis zur Rechnung bei ' + width, async ({ page }) => {
    await openDemo(page, width);
    if (width === 320) await page.evaluate(() => document.documentElement.style.fontSize = '200%');
    const field = (name) => page.locator('#hu-ed-' + name);
    const press = (name) => field(name).press('Enter');
    const days = field('evenings').locator('li');
    const week = async (free, status) => {
      await expect(field('example')).toContainText(label);
      await expect(field('occupancy')).toHaveText('Berlin · ' + (4 - free) * 25 + ' % belegt');
      await expect(field('available')).toHaveText(free === 1 ? '1 Abend frei' : free + ' Abende frei');
      await expect(days).toHaveCount(4);
      await expect(days.nth(target)).toHaveClass(/requested/);
      await expect(days.nth(target).locator('b')).toHaveText(status);
      await expect(field('evenings').locator('.taken')).toHaveCount(4 - free);
      expect(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth)).toBe(true);
    };
    await page.locator('[data-step="2"]').press('Enter');
    await field('date').selectOption(date);
    await press('forward');
    await expect(field('example')).toContainText(label);
    for (const name of ['forward', 'decide', 'decide']) await press(name);
    await week(2, 'Frei');
    if (width === 320) {
      const first = await field('online').boundingBox();
      const second = await field('team').boundingBox();
      expect(second.y).toBeGreaterThanOrEqual(first.y + first.height);
    }
    await press('alternative');
    await week(2, 'Frei');
    await press('decide');
    await press('online');
    await week(1, 'Gebucht');
    await press('team');
    await week(1, 'Gebucht');
    await press('compare');
    await page.locator('.week-row').first().locator('button').nth(other).press('Space');
    await press('back-to-story');
    await week(0, 'Gebucht');
    await press('card');
    await expect(page.locator('[data-stop="inbox"]')).toContainText(label);
    await page.keyboard.press('Escape');
    await press('forward');
    await press('bill');
    await expect(field('context')).toContainText(label);
    await expect(field('context')).toContainText('Rechnung R-042');
    await press('deposit');
    await expect(field('origin')).toContainText(label);
    await press('back');
    await week(0, 'Gebucht');
    await expect(field('paid')).toHaveText('400 €');
  });
}
