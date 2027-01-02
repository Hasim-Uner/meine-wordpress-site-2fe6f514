(() => {
  const app = document.getElementById('hu-event-demo');
  if (!app) return;
  const get = (s) => app.querySelector(s),
    all = (s) => [...app.querySelectorAll(s)],
    id = (s) => get('#hu-ed-' + s);
  const shapes = [
    'M3 4h18v13H9l-5 4v-4H3z M7 9h10M7 12h6',
    'M4 8h16l2 13H2L4 8z M8 10V6a4 4 0 0 1 8 0v4',
    'M2 8h20v4H2z M4 12v9h16v-9M12 8v13 M12 8C0 8 5-4 12 8C19-4 24 8 12 8',
    'M13 2L4 14h7l-1 8 10-13h-8z',
    'M5 21v-2a7 5 0 0 1 14 0v2 M16 7a4 4 0 1 1-8 0a4 4 0 1 1 8 0',
  ];
  const icon = (i) =>
    '<svg class="ico" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="' +
    shapes[i] +
    '"/></svg>';
  const many = (n, fn) => Array.from({ length: n }, (_, i) => fn(i)).join('');
  function showPlate() {
    const art = get('.art');
    if (art.firstElementChild) return;
    art.innerHTML = `<svg viewBox="0 0 350 280">
<defs>
<linearGradient id="lcsilver" x2="1" y2="0"><stop stop-color="#b48949"/><stop offset=".23" stop-color="#ffedbd"/><stop offset=".51" stop-color="#d5aa64"/><stop offset=".8" stop-color="#ffedbf"/><stop offset="1" stop-color="#98723a"/></linearGradient>
<radialGradient id="lcplate" cx=".46" cy=".41"><stop stop-color="#fffff8"/><stop offset=".7" stop-color="#fff5db"/><stop offset=".8" stop-color="#ddd4b8"/><stop offset=".86" stop-color="#ffffed"/><stop offset="1" stop-color="#ede7cb"/></radialGradient>
<radialGradient id="lcpasta" cx=".33" cy=".22"><stop stop-color="#fff3ac"/><stop offset=".65" stop-color="#f8c059"/><stop offset="1" stop-color="#db8c28"/></radialGradient>
<pattern id="lccloth" patternUnits="userSpaceOnUse" width="15" height="15"><rect width="15" height="15" fill="#ffe5c4"/><path d="M4 0v15M0 4h15" stroke="#af3f28" stroke-width="7" opacity=".66"/></pattern>
<filter id="lcshade" x="-35%" y="-35%" width="180%" height="190%"><feDropShadow dx="2" dy="5" stdDeviation="4" flood-opacity=".28"/></filter>
<g id="lcleaf"><path d="M0 0Q-8 -22 27 -21Q27 3 0 0" fill="#3c7137" stroke="#204b2d" stroke-width=".8"/><path d="M0 0Q7 -10 26 -20Q9 0 0 0" fill="#78a137"/><path d="M0 0L22 -17M10 -8l2 -7M15 -12l7 -1" stroke="#cdd284" stroke-width=".7" fill="none"/></g>
<g id="lcrav"><rect x="-20" y="-20" width="41" height="41" rx="4" fill="#cc8828"/><rect x="-20" y="-22" width="40" height="40" rx="5" fill="#ffda75" stroke="#ffe699" stroke-width="2.3" stroke-dasharray="3 1"/>${many(4, (i) => '<g transform="rotate(' + i * 90 + ')">' + many(8, (j) => '<path d="M' + (-16 + j * 4) + ' -19v4" stroke="#ce872b" opacity=".55"/>') + '</g>')}<rect x="-15" y="-16" width="30" height="30" rx="11" fill="url(#lcpasta)" stroke="#da9f36"/><path d="M-12 -6q2 -8 12 -7" fill="none" stroke="#fff3bc" stroke-width="2.3" stroke-linecap="round"/></g>
<g id="lctom"><circle r="11" fill="#a72e1e"/><circle cy="-1" r="10" fill="#ef5028"/><path d="M-6 3Q-9 -6 -2 -8L0 -1M5 -6Q11 2 3 6L2 0" fill="#b4361c"/><path d="M-4 -5l1 2M5 -3l-1 1M-5 0l1 1M5 2l-1 -1" stroke="#ffe79b" stroke-width="1.8" stroke-linecap="round"/></g>
</defs>
<g filter="url(#lcshade)">
<g transform="rotate(-13 175 140)"><rect x="66" y="46" width="223" height="188" rx="4" fill="url(#lccloth)"/><rect x="71" y="51" width="213" height="178" rx="4" stroke="#fff6d8" stroke-dasharray="3 3" fill="none"/></g>
<g fill="url(#lcsilver)" transform="translate(22 66) rotate(-5 10 70)"><path d="M2 0L5 0L5 29Q6 32 7 29V0H10V29Q11 32 12 29V0H15V29Q16 32 17 29V0H20V36C20 44 14 42 14 53L17 153Q11 161 5 153L8 53C8 42 2 44 2 36Z"/></g>
<path transform="translate(311 65) rotate(4 8 70)" d="M15 0Q-2 14 0 77L9 80L4 154Q10 162 16 154Z" fill="url(#lcsilver)"/>
<circle cx="175" cy="140" r="113" fill="url(#lcplate)" stroke="#d6b17c" stroke-width="2"/>
</g>
<g transform="translate(175 140)">
<circle r="106" fill="none" stroke="#29594c" stroke-width="1.6"/><circle r="94" fill="none" stroke="#29594c" stroke-width="1"/>
${many(40, (i) => '<g transform="rotate(' + i * 9 + ')"><path d="M-4 -100Q0 -107 4 -100Q0 -94 -4 -100" fill="' + (i % 2 ? '#2d6855' : '#d97844') + '"/><circle cy="-100" r="1.5" fill="#fff3d4"/></g>')}
<circle r="78" fill="#efd688" opacity=".19"/>
${many(42, (i) => '<circle transform="rotate(' + i * 137 + ') translate(0 ' + (37 + (i % 7) * 7) + ')" r="' + (1 + (i % 3) * 1.1) + '" fill="#eda52d" opacity=".55"/>')}
<g filter="url(#lcshade)">
${many(7, (i) => '<use href="#lcrav" transform="rotate(' + (i * 360) / 7 + ') translate(0 -51) rotate(' + ((i % 3) * 13 - 18) + ')"/>')}
<use href="#lcrav" transform="rotate(18) scale(1.13)"/>
</g>
${many(5, (i) => '<use href="#lctom" transform="rotate(' + ((i * 360) / 5 + 26) + ') translate(0 ' + (i % 2 ? -36 : -67) + ') rotate(' + i * 55 + ')"/>')}
${many(6, (i) => '<use href="#lcleaf" transform="rotate(' + (i * 60 + 17) + ') translate(0 -42) rotate(-64) scale(.79)"/>')}
<use href="#lcleaf"/><use href="#lcleaf" transform="rotate(115) scale(.8)"/><use href="#lcleaf" transform="rotate(215) scale(.72)"/>
${many(68, (i) => '<path transform="rotate(' + i * 137.5 + ') translate(0 ' + (15 + (i % 11) * 6) + ') rotate(' + i * 41 + ')" d="M0 0l' + (i % 4 ? 2 : 6) + ' 1" stroke="' + (i % 4 ? '#5c441c' : '#fff8dd') + '" stroke-width="' + (i % 4 ? 1.1 : 2.4) + '"/>')}
</g>
</svg>`;
  }
  const names = ['Firmenabend', 'Kurskauf', 'Gutschein'];
  const paths = [
    [
      [
        'Anfrage erhalten',
        'Ein Team plant einen Abend in Berlin.',
        'Das Formular bestätigt den Eingang. Eine Vorgangsnummer hält die Anfrage zusammen, auch wenn jemand die Bestätigungsseite neu lädt.',
      ],
      [
        'Berlin zuordnen',
        'Die Anfrage landet beim richtigen Team.',
        'Berlin erhält den Terminwunsch und die Gruppengröße. Fehlt die Stadt, geht der Vorgang zur Klärung an die Zentrale. Eine ausbleibende Antwort fällt in der Tagesübersicht auf.',
      ],
      [
        'Angebot prüfen',
        'Passt die Gruppe in die Küche?',
        'Das Team prüft Termin und Plätze, kalkuliert den Abend und gibt das Angebot frei. Eine reine Raumanfrage bleibt getrennt. Erst die Zusage macht daraus eine Buchung.',
        1,
      ],
      [
        'Auftrag bestätigen',
        'Die Zusage zählt als Auftrag.',
        'Bei einer verbindlichen Online-Annahme übernimmt das System die Bestätigung. Bei einer E-Mail oder einem Anruf reicht ein Klick im Angebot. Zahlung und Rechnung folgen separat.',
        1,
      ],
    ],
    [
      [
        'Kurs wählen',
        'Ein Gast wählt einen Termin in Hamburg.',
        'Die Kursauswahl verbindet Termin und Standort. Erst mit der bestätigten Bestellung entsteht ein Vorgang im Shop.',
      ],
      [
        'Bestellung anlegen',
        'Eine Bestellung, eine Nummer.',
        'Die Bestätigung hält Kurs und Preis fest. Dieselbe Bestellung darf beim erneuten Laden nicht noch einmal zum Umsatz beitragen.',
      ],
      [
        'Zahlung abgleichen',
        'Ist das Geld schon da?',
        'Die Zahlung wird der Bestellnummer zugeordnet. Bei Überweisung bleibt der Betrag bis zum Eingang offen. Eine Abweichung landet zur Prüfung beim Team.',
      ],
      [
        'Platz bestätigen',
        'Hamburg kann die Gruppe einplanen.',
        'Im Beispiel ist die Zahlung bestätigt. Der Gast bekommt die Buchungsbestätigung, die Küche die aktuelle Zahl der Plätze. Eine Erstattung korrigiert die Übersicht.',
      ],
    ],
    [
      [
        'Gutschein kaufen',
        'Ein Gast verschenkt einen Kochabend.',
        'Der Shop erkennt den Gutschein als Teil der Bestellung. Auch wenn ein Kurs im Warenkorb liegt, bleibt es eine einzige Bestellung.',
      ],
      [
        'Zahlung erkennen',
        'Der Zahlungseingang löst die Ausgabe aus.',
        'Erst nach erfolgreicher Zahlung wird der Gutschein bereitgestellt. Bleibt die Zahlung offen, bleibt der Versand aus.',
      ],
      [
        'Code versenden',
        'Der Gutschein erreicht den Gast.',
        'Der Code wird einmal erstellt. Bei einer fehlgeschlagenen Zustellung bekommt das Team eine Aufgabe und kann denselben Code erneut senden.',
      ],
      [
        'Wert einlösen',
        'Ein Geschenk wird zum gebuchten Platz.',
        'Bei der Einlösung sinkt das Guthaben. Ein zusätzlicher Geldzufluss entsteht nur bei einer Zuzahlung. So bleibt der ursprüngliche Verkauf einmal erfasst.',
      ],
    ],
  ];
  // The example keeps each transition on one enquiry. Booking and cash are separate.
  const amount = 1200;
  const deposit = 400;
  const coursePrice = 120;
  const voucherPrice = 100;
  const bill = { stage: 'billed', last: 4 };
  const advance = { paid: deposit, last: 4 };
  const settle = { stage: 'settled', paid: amount, last: 4 };
  const euro = (value) => value.toLocaleString('de-DE') + ' €';
  const emptyCase = { stage: 'new', owner: '', sent: false, acceptedVia: '', duplicate: false, paid: 0 };
  // The table and dashboard act on the same enquiry, including when switching mid-offer.
  const takeBerlin = { stage: 'assigned', owner: 'Team Berlin' };
  const takeCentral = { stage: 'assigned', owner: 'Zentrale' };
  const offer = { stage: 'offered', sent: true, acceptedVia: '', duplicate: false };
  const decline = { stage: 'lost' };
  // A visit can be explored freely. Only the simulated receipt fixes the source.
  const startVisit = {
    step: 0,
    channel: 'search',
    origin: '',
    optIn: false,
    receiptConsent: false,
    city: 'berlin',
    date: id('date').options[0].value,
    attempts: 0,
    drafting: false,
  };
  const channels = {
    search: {
      name: 'Google-Suche',
      caption: id('context').textContent,
      headline: id('message').textContent,
      copy: id('example').textContent,
      reason: id('effect').textContent,
    },
    ad: {
      name: 'Anzeige',
      caption: 'Beispielanzeige · Berlin',
      headline: '„Heute kocht das ganze Büro.“',
      copy: 'Ein Abend für euer Team in Berlin. Gemeinsam Pasta machen und an einer langen Tafel genießen.',
      reason:
        'Die Firma sucht noch nicht aktiv. Die Anzeige gibt ihr eine konkrete Idee für den nächsten Teamabend.',
    },
  };
  function storyText(field, value) {
    const element = id(field);
    if (element.textContent !== value) element.textContent = value;
  }
  // Only a saved request reaches the team. The ad report is a separate, optional outcome.
  function requestScene() {
    const { city, date, attempts, origin, receiptConsent, optIn, channel } = state;
    const received = Boolean(origin);
    const ad = channel === 'ad' && origin !== 'Beispiel ab Eingang';
    const report = received && ad && receiptConsent;
    const missing = !city || !date;
    const failed = !received && attempts > 0;
    const draft = !received && state.step === 2;
    id('receipt').hidden = state.step !== 2;
    // Keep the same button and keyboard action next to the fields until the request arrives.
    if (draft !== id('request').contains(id('forward'))) {
      if (draft) id('fail').before(id('forward'));
      else get('.scene-actions').append(id('forward'));
    }
    id('request').hidden = !draft;
    id('fail').hidden = !draft || missing || failed;
    id('city').value = city;
    id('date').value = date;
    id('opt-in').checked = optIn;
    id('city').setAttribute('aria-invalid', !city);
    id('date').setAttribute('aria-invalid', !date);

    const row = (key, count, singular, plural) => {
      storyText(key, count + ' ' + (count === 1 ? singular : plural));
      id(key).parentElement.classList.toggle('recorded', count > 0);
    };
    row('attempts', attempts, 'Versuch', 'Versuche');
    row('inbox', Number(received), 'Anfrage', 'Anfragen');
    row('reported', Number(report), 'Meldung', 'Meldungen');

    if (received) {
      const permission = !receiptConsent
        ? 'Ohne Zustimmung erhält die Werbeplattform keine Meldung.'
        : report
          ? 'Mit Zustimmung erhält die Werbeplattform im Beispiel eine Meldung zur Anzeige.'
          : 'Auch mit Zustimmung bleibt die Anfrage der Google-Suche zugeordnet.';
      return [
        'Was ist angekommen?',
        'Berlin hat die Anfrage einmal erhalten. ' + permission,
        'Posteingang · Berlin',
        'B-042 · Pastakurs für 24',
        requestedEvening() + ' · ' + origin,
        'Zum Auftrag →',
      ];
    }

    const inputHint = !city
      ? 'Wähle Berlin, damit die Anfrage direkt beim richtigen Team landet.'
      : 'Wähle einen Terminwunsch, damit das Team die Verfügbarkeit prüfen kann.';
    const effect = missing
      ? inputHint
      : failed
        ? 'Die Anfrage ließ sich nicht speichern. Versuche es mit den gleichen Angaben noch einmal.'
        : 'Wo und wann kochen die 24 Gäste?';
    const note = missing
      ? 'Der Entwurf bleibt hier, bis Stadt und Termin feststehen.'
      : failed
        ? 'Weder das Berliner Team noch die Werbeplattform haben eine Meldung erhalten.'
        : ad && optIn
          ? 'Nach dem Speichern erhält die Werbeplattform im Beispiel eine Meldung.'
          : !ad && optIn
            ? 'Die Firma kam über die Suche. Es gibt keine Anzeige, der die Anfrage zugerechnet wird.'
            : 'Auch ohne Werbemessung kommt die Anfrage in Berlin an.';
    return [
      missing ? 'Was fehlt noch?' : failed ? 'Hat der Klick gereicht?' : 'Was braucht das Team?',
      effect,
      'Simulation · ' + channels[channel].name,
      missing ? 'Angaben unvollständig' : failed ? 'Nicht gespeichert' : 'Bereit zum Absenden',
      note,
      missing ? 'Angaben ergänzen →' : failed ? 'Erneut versuchen →' : 'Anfrage simulieren →',
    ];
  }

  function sendExample(fails) {
    if (state.origin || state.step !== 2) return;
    if (!state.city || !state.date) {
      id(state.city ? 'date' : 'city').focus();
      return;
    }
    const receipt = fails ? {} : { origin: channels[state.channel].name, receiptConsent: state.optIn };
    visit(2, { attempts: state.attempts + 1, ...receipt });
  }
  // Both surfaces use the same offer. A later confirmation cannot reopen an invoice or change its payment.
  function confirmation(via) {
    if (state.stage === 'offered') return { stage: 'won', acceptedVia: via };
    if (state.acceptedVia && state.acceptedVia !== via && !state.duplicate) return { duplicate: true };
    return null;
  }

  function applyDecision(change) {
    set(change);
    id('question').focus({ preventScroll: true });
    const scene = get('.scene');
    scene.scrollIntoView({ block: scene.offsetHeight > window.innerHeight ? 'start' : 'nearest' });
  }

  for (const via of ['online', 'team']) {
    id(via).onclick = () => {
      const change = confirmation(via);
      if (change) applyDecision(change);
    };
  }

  function renderRoutes(active) {
    const { stage, acceptedVia, duplicate } = state;
    const visible = active && (stage === 'offered' || Boolean(acceptedVia));
    id('routes').hidden = !visible;
    if (!visible) return;
    const labels = {
      online: ['Online zusagen', 'System bucht sofort', 'Online zugesagt', 'Automatisch gebucht'],
      team: ['Zusage eintragen', 'Nach dem Anruf', 'Zusage eingetragen', 'Vom Team gebucht'],
    };
    for (const [via, [action, note, done, result]] of Object.entries(labels)) {
      const first = acceptedVia === via;
      const recorded = first || duplicate;
      id(via).disabled = recorded;
      id(via + '-line').classList.toggle('recorded', recorded);
      storyText(via + '-label', recorded ? done : action);
      const second = via === 'team' ? 'Auch per Telefon' : 'Auch online';
      const hint = acceptedVia ? second : note;
      storyText(via + '-note', first ? result : duplicate ? 'Bereits gebucht' : hint);
    }
    storyText(
      'result',
      duplicate
        ? '2 Bestätigungen · 1 Auftrag'
        : acceptedVia
          ? '1 Bestätigung · 1 Auftrag'
          : 'B-042 · 0 Aufträge',
    );
  }

  function salesScene() {
    const { step, origin, stage, owner, acceptedVia, sent, paid } = state;
    const active = step === 3 && Boolean(origin);
    const booked = Boolean(acceptedVia);
    const lost = stage === 'lost';
    const price = euro(amount);
    renderRoutes(active);
    const plan = id('plan');
    plan.hidden = !active;
    plan.classList.toggle('booked', booked);
    storyText(
      'seats',
      booked ? '24 Plätze gebucht' : lost ? '24 Plätze bleiben frei' : '0 von 24 Plätzen gebucht',
    );
    storyText('value', euro(booked ? amount : 0));
    storyText('paid', euro(paid));

    const replay = sent && (lost || stage === 'won');
    const decisions = {
      new: [
        ['Team Berlin übernimmt', takeBerlin],
        ['Zentrale übernimmt', takeCentral],
      ],
      assigned: [['Angebot versenden', offer]],
      offered: [null, ['Absage erfassen', decline]],
    };
    id('sales').classList.toggle('replay', replay || stage === 'offered');
    const options = replay ? [['Zurück zum offenen Angebot', offer]] : decisions[stage] || [];
    id('sales').hidden = !active || !options.length;
    ['decide', 'alternative'].forEach((key, i) => {
      const button = id(key);
      const option = options[i];
      button.hidden = !option;
      storyText(key, option ? option[0] : '');
      button.onclick =
        active && option
          ? (event) => {
              if (event.detail > 1 || state.stage !== stage) return;
              applyDecision(option[1]);
            }
          : null;
    });
    if (!origin)
      return [
        'Liegt die Anfrage vor?',
        'Erst wenn Berlin die Anfrage erhalten hat, kann jemand den Termin prüfen.',
        'Vertrieb · Berlin',
        'Noch kein Eingang',
        'Die Firma muss zuerst ihren Termin anfragen.',
        'Zur Anfrage →',
      ];
    const scenes = {
      new: [
        'Wer übernimmt die Anfrage?',
        'Wer die Anfrage übernimmt, prüft den Termin und antwortet der Firma. Beide Teams sehen sofort, wer sich kümmert.',
        'Anfrage für 24 Gäste',
      ],
      assigned: [
        'Passt der Termin?',
        (owner === 'Zentrale' ? 'Die Zentrale' : 'Das Berliner Team') +
          ' hat den Termin geprüft. Die Tafel ist frei für 24 Gäste zu je ' +
          euro(amount / 24) +
          ', insgesamt ' +
          price +
          '.',
        'Angebot in Vorbereitung',
      ],
      offered: [
        'Wie sagt die Firma zu?',
        'Online bucht das System sofort. Am Telefon trägt das Team die Zusage ein.',
        'Angebot über ' + price,
      ],
      lost: [
        'Was bleibt nach der Absage?',
        'Die Anfrage zählt weiter. Unter „Freie Abende ansehen“ kannst du den Termin für eine neue Anzeige auswählen.',
        'Absage · kein Auftrag',
      ],
    };
    const [question, effect, title] = booked
      ? [
          state.duplicate ? 'Zwei Zusagen, zwei Aufträge?' : 'Wer hat die Plätze gebucht?',
          (state.duplicate
            ? 'Für B-042 bleibt es bei einem Auftrag. '
            : acceptedVia === 'online'
              ? 'Das System hat die 24 Plätze automatisch gebucht. '
              : 'Das Team hat die telefonische Zusage mit einem Klick bestätigt. ') +
            (paid
              ? 'Der Auftrag bleibt bei ' + price + ', davon sind ' + euro(paid) + ' bezahlt.'
              : 'Die ' + price + ' sind noch offen.'),
          'Firmenabend bestätigt',
        ]
      : scenes[stage];
    return [
      question,
      effect,
      'B-042 · ' + (owner || 'Berlin · Noch nicht vergeben'),
      title,
      requestedEvening() + ' · Pastakurs',
      booked ? 'Zur Zahlung →' : 'Im Dashboard ansehen →',
    ];
  }

  // One ledger for the Berlin story and the dashboard. A gift redemption consumes credit, never cash.
  function renderMoney(has) {
    const { paid, stage, acceptedVia, step, last } = state;
    const coursePaid = has(1);
    const redeemed = has(2);
    const invoiced = stage === 'billed' || stage === 'settled';
    const berlinDue = invoiced ? amount - paid : 0;
    const courseIn = coursePaid ? coursePrice : 0;
    const courseDue = coursePrice - courseIn;
    const totalIn = paid + courseIn + voucherPrice;
    const totalDue = berlinDue + courseDue;
    storyText('in', euro(totalIn));
    storyText('due', euro(totalDue));
    id('cashbook').hidden = step !== 4;
    id('balance').hidden = step !== 4 || !acceptedVia;
    id('payments').hidden = step !== 4 || !acceptedVia || stage === 'settled';
    if (step !== 4) return;

    id('bill').hidden = stage !== 'won';
    id('deposit').hidden = stage !== 'billed' || paid > 0;
    id('settle').hidden = stage !== 'billed';
    storyText('deposit', euro(deposit) + ' Anzahlung');
    storyText('settle', euro(berlinDue) + (paid ? ' Rest bestätigen' : ' auf einmal'));
    id('fill').style.transform = 'scaleX(' + paid / amount + ')';
    storyText('order-value', euro(acceptedVia ? amount : 0));
    storyText('portion', paid === deposit ? 'Ein Drittel' : paid === amount ? '100 %' : '0 %');

    storyText('berlin-in', euro(paid));
    storyText('berlin-due', invoiced ? euro(berlinDue) : '–');
    storyText('course-in', euro(courseIn));
    storyText('course-due', euro(courseDue));
    storyText('gift-in', euro(voucherPrice));
    storyText('gift-state', redeemed ? 'Gutschein eingelöst' : 'Gutschein');
    storyText('total-in', euro(totalIn));
    storyText('total-due', euro(totalDue));
    storyText('course', coursePaid ? 'Kurszahlung zurücknehmen' : 'Kurs bezahlen');
    storyText('voucher', redeemed ? 'Einlösung zurücknehmen' : 'Gutschein einlösen');
    storyText(
      'addition',
      euro(paid) +
        ' aus Berlin + ' +
        euro(courseIn) +
        ' aus Hamburg + ' +
        euro(voucherPrice) +
        ' aus Hannover = ' +
        euro(totalIn) +
        '.',
    );
    const total = euro(totalIn);
    let impact =
      'Insgesamt sind ' +
      total +
      ' eingegangen. Darin sind ' +
      euro(voucherPrice) +
      ' aus dem Gutscheinverkauf enthalten.';
    if (last === 1) {
      impact = coursePaid
        ? 'Der Hamburger Kurs ist bezahlt. Der Geldeingang steigt um ' +
          euro(coursePrice) +
          ' auf ' +
          total +
          '.'
        : 'Die Kurszahlung ist zurückgenommen. Damit sind insgesamt ' + total + ' eingegangen.';
    }
    if (last === 2) {
      impact = redeemed
        ? 'Der Gutschein ist eingelöst. Es bleibt bei ' +
          total +
          ', weil die ' +
          euro(voucherPrice) +
          ' schon beim Verkauf eingegangen sind.'
        : 'Der Gutschein ist wieder verfügbar. Der Geldeingang bleibt bei ' + total + '.';
    }
    storyText('impact', impact);
  }

  function paymentScene() {
    const { stage, acceptedVia, paid } = state;
    const ready = stage === 'won';
    const settled = stage === 'settled';
    const question = !acceptedVia
      ? 'Gibt es schon eine Buchung?'
      : ready
        ? 'Wann ist das Geld da?'
        : settled
          ? 'Ist die Rechnung bezahlt?'
          : 'Was hat die Firma bezahlt?';
    let effect = 'Erst nach der verbindlichen Zusage kann die Buchhaltung eine Rechnung zuordnen.';
    if (ready)
      effect =
        'Der Auftrag zählt schon. In der Tagesübersicht erscheint der offene Betrag, sobald du die Rechnung zuordnest.';
    if (stage === 'billed')
      effect = paid
        ? 'Die Anzahlung deckt ein Drittel der Rechnung. Bestätige den Rest, sobald er eingegangen ist.'
        : 'Die Rechnung ist zugeordnet. Spiele eine Anzahlung oder die vollständige Zahlung durch.';
    if (settled) effect = 'Die Rechnung ist ausgeglichen. Der Firmenabend bleibt ein einziger Auftrag.';
    if (stage === 'lost') effect = 'Die Firma hat abgesagt. Für diesen Abend gibt es keine Rechnung.';
    return [
      question,
      effect,
      state.origin
        ? 'Berlin · B-042 · ' + requestedEvening() + (acceptedVia && !ready ? ' · Rechnung R-042' : '')
        : 'Berlin · Firmenabend',
      euro(paid) + ' eingegangen',
      !acceptedVia
        ? 'Kein offener Betrag für Berlin.'
        : ready
          ? 'Auftrag B-042 · Noch ohne Rechnung'
          : settled
            ? 'Vollständig bezahlt'
            : euro(amount - paid) + ' stehen noch aus.',
      acceptedVia || stage === 'lost' ? 'Zum Dashboard →' : 'Zum Auftrag →',
    ];
  }
  id('bill').onclick = () => {
    if (state.stage === 'won') applyDecision(bill);
  };
  id('deposit').onclick = () => {
    if (state.stage === 'billed' && !state.paid) applyDecision(advance);
  };
  id('settle').onclick = (event) => {
    if (state.stage === 'billed' && event.detail <= 1) applyDecision(settle);
  };

  // Opening the table card only reads the current case. A jump visits a scene without acting on it.
  const route = id('route');
  const card = id('card');
  const stops = all('[data-stop]');
  // Share the actual bar and labels so both views always show the same budget.
  const budgetView = [get('.budget-line'), get('.allocation-key')];
  const destinations = {
    start: () => visit(0),
    site: () => visit(1),
    inbox: () => visit(2),
    order: () => visit(3),
    money: () => visit(4),
    week: showWeek,
    ads: () => {
      showPlanning();
      if (state.decision && !id('invest').disabled) {
        id('choice-title').focus({ preventScroll: true });
        id('choice-title').scrollIntoView({ block: 'start' });
      }
    },
  };

  function showRoute(open) {
    route.hidden = !open;
    card.setAttribute('aria-expanded', open);
    storyText('card-label', open ? 'Überblick schließen' : 'Überblick öffnen');
    if (!open) {
      if (route.contains(budgetView[0])) get('.brief').before(...budgetView);
      return;
    }
    const { stage, origin, attempts, owner, acceptedVia, paid, decision, channel, drafting } = state;
    const direct = origin === 'Beispiel ab Eingang';
    const booked = Boolean(acceptedVia);
    const due = amount - paid;
    const week = schedule();
    const free = week.rows[0].filter((taken) => !taken).length;
    const day = advertisingDay(week);
    const evening = day < 0 ? '' : eveningDate(week, day);
    const sales = {
      new: 'Noch nicht übernommen',
      assigned: owner + ' übernimmt',
      offered: 'Angebot über ' + euro(amount),
      lost: 'Abgesagt · kein Auftrag',
    };
    const summary = {
      start: direct ? 'Herkunft unbekannt' : origin || channels[channel].name,
      site: direct ? 'Weg unbekannt' : 'Pastakurs in Berlin',
      inbox: origin
        ? 'B-042 · ' + eveningDate(week, week.target)
        : attempts
          ? 'Speichern fehlgeschlagen'
          : 'Noch kein Eingang',
      order: booked ? '1 Auftrag · ' + euro(amount) : origin ? sales[stage] : 'Noch kein Auftrag',
      money:
        stage === 'won'
          ? 'Rechnung fehlt · 0 € bezahlt'
          : booked
            ? euro(paid) + ' bezahlt · ' + euro(due) + ' offen'
            : 'Keine Rechnung',
      week: 'Berlin · ' + free + ' von 4 Abenden frei',
      ads:
        decision === 'invest'
          ? id('planned').textContent + ' eingeplant · ' + evening
          : decision === 'hold'
            ? 'Pausiert' + (evening ? ' · ' + evening : '')
            : 'Budget prüfen',
    };
    const next = {
      new: [
        'order',
        'Wer übernimmt die Anfrage?',
        'Berlin hat die Anfrage erhalten. Jetzt braucht die Firma eine Antwort.',
      ],
      assigned: [
        'order',
        'Das Angebot fehlt noch.',
        'Der Termin ist geprüft. Jetzt kann das Team das Angebot verschicken.',
      ],
      offered: [
        'order',
        'Die Antwort steht noch aus.',
        'Erst die Zusage belegt den Abend und zählt als Auftrag.',
      ],
      lost: [
        'week',
        'Der Abend bleibt frei.',
        'Die Anfrage bleibt gezählt. Prüfe, welche Termine das Team wieder anbieten kann.',
      ],
      won: [
        'money',
        'Der Abend ist gebucht.',
        'Die 24 Plätze sind belegt. Ordne jetzt die Rechnung zu, damit das Team den offenen Betrag sieht.',
      ],
      billed: [
        'money',
        'Noch ' + euro(due) + ' offen.',
        (paid ? euro(paid) + ' sind bereits eingegangen. ' : '') +
          'Bestätige den Rest erst, wenn das Geld da ist.',
      ],
      settled: [
        'ads',
        'Der Abend ist bezahlt.',
        'Prüfe vor der nächsten Werberunde, wie viele Abende in Berlin noch frei sind.',
      ],
    };
    let [target, title, note] = origin
      ? next[stage]
      : attempts
        ? [
            'inbox',
            'Die Anfrage fehlt in Berlin.',
            'Das Speichern ist fehlgeschlagen. Versuche es mit denselben Angaben noch einmal.',
          ]
        : drafting || state.step === 1
          ? [
              'inbox',
              'Die Firma möchte einen Termin.',
              'Erst wenn die Anfrage gespeichert ist, sieht das Team sie im Postfach.',
            ]
          : [
              'start',
              'Wie wird aus Interesse ein Auftrag?',
              'Wähle einen Einstieg und begleite die Firma bis zur Zahlung. Jede Zeile führt zur passenden Entscheidung.',
            ];
    // A pending request, offer or payment takes priority over ad planning.
    const planningOnly = !origin && !attempts && !drafting && state.step === 0;
    if (decision && (planningOnly || stage === 'lost' || stage === 'settled')) {
      const paused = decision === 'hold';
      target = 'ads';
      title = paused ? 'Die Werbung pausiert.' : 'Die nächste Runde ist geplant.';
      note = 'Am ' + evening + ', ist noch Platz. Unter „Werbung“ ' +
        (paused ? 'kannst du die nächste Runde planen.' : 'findest du die beiden Anzeigen.');
      if (paused && id('invest').disabled) note = id('action').textContent;
      id('route-note').after(...budgetView);
    }
    storyText('route-title', title);
    storyText('route-note', note);
    stops.forEach((button) => {
      const key = button.dataset.stop;
      button.querySelector('span').textContent = summary[key];
      if (key === target) button.setAttribute('aria-current', 'step');
      else button.removeAttribute('aria-current');
    });
  }
  card.onclick = () => {
    showRoute(route.hidden);
    if (!route.hidden) {
      id('route-title').focus({ preventScroll: true });
      route.scrollIntoView({ block: route.offsetHeight > window.innerHeight ? 'start' : 'nearest' });
    }
  };
  function closeRoute() {
    showRoute(false);
    card.focus();
  }
  id('close-route').onclick = closeRoute;
  route.onkeydown = (event) => {
    if (event.key === 'Escape') closeRoute();
  };
  stops.forEach((button) => {
    button.onclick = () => {
      showRoute(false);
      destinations[button.dataset.stop]();
    };
  });

  function renderJourney() {
    const { step, origin, stage, acceptedVia } = state;
    const source = channels[state.channel];
    const booked = Boolean(acceptedVia);
    const direct = origin === 'Beispiel ab Eingang';
    const lost = stage === 'lost';
    const received = Boolean(origin);
    const website =
      source === channels.search
        ? 'Die Suche führt direkt zum Berliner Angebot. Ort und Gruppengröße helfen der Firma, die passende Küche zu wählen.'
        : 'Die Seite greift die Pasta-Idee aus der Anzeige auf. Die Firma erkennt den Abend wieder und kann direkt einen Termin anfragen.';
    const status = lost
      ? '24 Plätze frei'
      : booked
        ? '24 Plätze gebucht'
        : stage === 'offered'
          ? 'Angebot verschickt'
          : received
            ? '24 Plätze angefragt'
            : '24 Gäste geplant';
    storyText(
      'reservation',
      received ? 'Berlin · B-042' : (state.city ? 'Berlin' : 'Stadt offen') + ' · ' + source.name,
    );
    storyText('table-status', !received && state.attempts ? 'Eingang fehlt' : status);
    get('.placecard').classList.toggle('reserved', booked);
    id('table').classList.toggle('booked', booked);

    const progress = stage === 'settled' ? 5 : booked ? 4 : received ? 3 : 0;
    all('[data-step]').forEach((button, i) => {
      button.setAttribute('aria-pressed', i === step);
      button.classList.toggle('passed', i < progress && (!direct || i >= 2));
    });
    get('.channels').hidden = step !== 0 || received;
    all('[data-channel]').forEach((el) =>
      el.setAttribute('aria-pressed', el.dataset.channel === state.channel),
    );
    id('forward').classList.toggle('secondary', step === 3 && received && !booked && !lost);
    id('method').hidden = step !== 2;
    id('back').hidden = step === 0;
    const scenes = [
      [
        received ? 'Wie kam die Anfrage zu uns?' : 'Wie findet die Firma uns?',
        source.reason + (received ? ' Über „Von vorn beginnen“ lässt sich der andere Weg testen.' : ''),
        source.caption,
        source.headline,
        source.copy,
        'Zur Website →',
      ],
      [
        'Passt der Abend zum Team?',
        website,
        'Website · Berlin',
        !direct && source === channels.search
          ? 'Kochevent in Berlin für 24 Personen'
          : 'Pasta von Hand. Ein Abend für 24.',
        'Gemeinsam Teig kneten, Ravioli füllen und am Ende zusammen essen. Welche Termine passen euch?',
        'Anfrage ansehen →',
      ],
      requestScene(),
      salesScene(),
      paymentScene(),
    ];
    if (direct) {
      scenes[0] = [
        'Wie kam die Anfrage zu uns?',
        'Das Dashboard beginnt mit einer vorhandenen Anfrage. Wähle „Von vorn beginnen“, um die Herkunft selbst festzulegen.',
        'Berlin · B-042',
        'Herkunft unbekannt',
        'In diesem Beispiel ist kein Werbeweg hinterlegt.',
        'Zur Anfrage →',
      ];
      scenes[1][1] =
        'So könnte die Angebotsseite aussehen. Welchen Weg die Firma genommen hat, ist in diesem Beispiel offen.';
    }
    const fields = ['question', 'effect', 'context', 'message', 'example', 'forward'];
    fields.forEach((field, i) => storyText(field, scenes[step][i]));
  }
  // Show the result and the next action together. If space is tight, keep the choice in view.
  function revealExample(anchor) {
    const actions = get('.scene-actions');
    const top = anchor.getBoundingClientRect().top;
    const bottom = actions.getBoundingClientRect().bottom;
    const inset = parseFloat(getComputedStyle(anchor).scrollMarginTop);
    if (top < inset || bottom - top > window.innerHeight - inset) {
      anchor.scrollIntoView({ block: 'start', behavior: 'instant' });
    } else if (bottom > window.innerHeight) {
      actions.scrollIntoView({ block: 'end', behavior: 'instant' });
    }
  }
  function visit(step, patch = {}) {
    set({ v: 3, step, ...patch });
    id('question').focus({ preventScroll: true });
    revealExample(get(step <= 2 ? '.scene' : '.journey-steps'));
  }
  all('[data-step]').forEach((button) => {
    button.onclick = () => {
      const step = Number(button.dataset.step);
      set({ step });
      revealExample(get('.journey-steps'));
    };
  });
  all('[data-channel]').forEach((el) => {
    el.onclick = () => {
      // A source comparison affects the story only. Once saved, its origin is fixed.
      if (state.origin) return;
      if (!route.hidden) showRoute(false);
      state.channel = el.dataset.channel;
      renderJourney();
      revealExample(get('.scene'));
    };
  });
  id('opt-in').onchange = (event) => set({ optIn: event.target.checked });
  for (const key of ['city', 'date']) id(key).onchange = (event) => set({ [key]: event.target.value });
  id('fail').onclick = () => sendExample(true);
  id('back').onclick = () => visit(state.step - 1);
  id('again').onclick = () => {
    set({
      ...startVisit,
      ...emptyCase,
      actions: 0,
      last: 4,
      calendars: weeks.map(freshWeek),
      slots: false,
      decision: '',
    });
    get('[data-channel="search"]').focus();
  };
  id('forward').onclick = (event) => {
    if (event.detail > 1) return;
    const { step, origin, acceptedVia, stage } = state;
    if (step === 0 && origin === 'Beispiel ab Eingang') return visit(2);
    if (step < 2) return visit(step + 1);
    if (step === 2) return origin ? visit(3) : sendExample(false);
    if (step === 3 && !origin) return visit(2);
    if (step === 3 && acceptedVia) return visit(4);
    if (step === 4 && !acceptedVia && stage !== 'lost') return visit(3);
    set({ v: 1, real: false });
    id('return').focus();
    get('.cash').scrollIntoView({ block: 'nearest' });
  };
  id('return').onclick = () => visit(state.acceptedVia ? 4 : state.origin ? 3 : 0);
  const testBudget = Number(id('budget').max);
  id('try-budget').onclick = () => {
    set({ v: 2, budget: testBudget, count: Number(id('low').textContent) });
    id('budget').focus();
  };
  function renderCase() {
    const { stage, acceptedVia, paid } = state;
    const remaining = amount - paid;
    const confirmationLabel = acceptedVia === 'online' ? 'Online angenommen' : 'Durch das Team bestätigt';
    const cases = {
      new: [
        0,
        'Automatisch erfasst · Noch nicht übernommen',
        'Stadt, Gruppengröße und Terminwunsch kommen aus dem Formular. Das zentrale Team sieht die Anfrage sofort. Wer sie übernimmt, ist für alle sichtbar.',
        ['Team Berlin übernimmt', takeBerlin],
        ['Zentrale übernimmt', takeCentral],
      ],
      assigned: [
        0,
        state.owner + ' prüft den Termin',
        'Du prüfst Termin und Plätze. Die Angaben stehen bereits im Angebot. In der Vorschau kannst du den Versand eines Angebots über ' +
          euro(amount) +
          ' nachspielen.',
        ['Angebot versenden', offer],
        ['Absage erfassen', decline],
      ],
      offered: [
        1,
        'Angebot versandt · ' + euro(amount),
        'Erst die verbindliche Zusage zählt. Bei einer Zusage per Mail oder Telefon bestätigst du sie hier. Eine Online-Annahme kann das automatisch erledigen.',
        ['Telefonische Zusage bestätigen', confirmation('team')],
        ['Online-Annahme simulieren', confirmation('online')],
        ['Absage erfassen', decline],
      ],
      lost: [
        state.sent ? 1 : 0,
        'Abgesagt · Kein Auftrag',
        'Der Vorgang bleibt für die Auswertung erhalten. Die Erinnerung endet und es entsteht keine Rechnung.',
      ],
      won: [
        2,
        confirmationLabel + ' · Auftragswert ' + euro(amount),
        'Der Auftrag zählt jetzt einmal. Es ist noch kein Geld eingegangen. Sobald die Rechnung vorliegt, verbindet ihre Nummer sie mit diesem Vorgang.',
        ['Rechnung zuordnen', bill],
      ],
      billed: [
        3,
        'Rechnung R-042 · ' + euro(remaining) + ' offen',
        (paid ? euro(paid) + ' sind bereits eingegangen. ' : '') +
          'Die Buchhaltung bestätigt nur einen geprüften Eingang. Ein eindeutiger Abgleich mit dem Rechnungssystem kann diesen Schritt später übernehmen.',
        ['Eingang von ' + euro(remaining) + ' bestätigen', settle],
        !paid && [euro(deposit) + ' Anzahlung simulieren', advance],
      ],
      settled: [
        4,
        'Vollständig bezahlt · ' + euro(amount),
        'Der offene Betrag ist ausgeglichen. Der Auftrag wurde bereits bei der Zusage gezählt. Der Geldeingang erzeugt keinen zweiten Abschluss.',
      ],
    };
    const pending = state.drafting && !state.origin;
    const preview = !state.origin && !pending;
    const [position, title, note, ...options] = pending
      ? [
          -1,
          'Noch kein Eingang',
          'Berlin kann erst nach dem Speichern ein Angebot vorbereiten.',
          ['Zur Anfrage'],
        ]
      : cases[stage];
    id('case-status').textContent = preview ? 'Beispiel ab Posteingang' : title;
    id('case-text').textContent = preview
      ? 'Noch ist keine Anfrage eingegangen. Du kannst an der Tafel starten oder hier mit einer Beispielanfrage direkt einsteigen.'
      : state.duplicate
        ? 'Beide Bestätigungen gehören zu B-042. ' + note
        : note;
    all('.case-steps li').forEach((el, i) => {
      el.classList.toggle('reached', !preview && i <= position);
      if (!preview && i === position && stage !== 'lost') el.setAttribute('aria-current', 'step');
      else el.removeAttribute('aria-current');
    });
    const controls = all('.case-actions button:not(#hu-ed-case-restart)');
    const focused = controls.includes(document.activeElement);
    controls.forEach((button, i) => {
      const option = options[i];
      button.hidden = !option;
      button.textContent = option ? option[0] : '';
      button.onclick = option
        ? (event) => {
            if (event.detail > 1 || state.stage !== stage || state.paid !== paid) return;
            if (pending) return visit(2);
            const sample = state.origin ? {} : { origin: 'Beispiel ab Eingang', attempts: 1 };
            set({ ...sample, ...option[1] });
          }
        : null;
    });
    id('case-restart').hidden = stage === 'new';
    if (focused && document.activeElement.hidden) {
      (options[0] ? controls[0] : id('case-restart')).focus();
    }
  }
  // The highlighted evening belongs to B-042. Only the sales decision can book it.
  const weekdays = ['Dienstag', 'Mittwoch', 'Donnerstag', 'Freitag'];
  const weeks = [
    { month: 'März', start: 16, target: 2 },
    { month: 'April', start: 6, target: 3 },
  ];
  // Use the calendar's dates even in a narrow select. Keep the original values for the story.
  weeks.forEach((week, index) => {
    const option = id('date').options[index];
    option.value = option.text;
    option.textContent =
      weekdays[week.target].slice(0, 2) + '., ' + (week.start + week.target) + '. ' + week.month;
    option.setAttribute('aria-label', eveningDate(week, week.target));
  });
  const venueRows = all('.week-row').map((row) => ({
    name: row.getAttribute('aria-label'),
    buttons: [...row.querySelectorAll('.evening')],
    rate: row.querySelector('b'),
    free: row.querySelector('.load span'),
  }));
  const freshWeek = () => [
    [true, true, false, false],
    [true, false, true, true],
    [false, true, false, false],
    [true, false, false, true],
  ];
  function requestWeekIndex() {
    return state.date === id('date').options[1].value ? 1 : 0;
  }
  function requestedEvening() {
    const week = weeks[requestWeekIndex()];
    return eveningDate(week, week.target);
  }
  function schedule() {
    const index = requestWeekIndex();
    const week = weeks[index];
    const rows = state.calendars[index].map((days) => days.slice());
    rows[0][week.target] = Boolean(state.acceptedVia);
    return { ...week, index, rows, berlinFull: rows[0].every(Boolean) };
  }

  function showWeek() {
    set({ v: 4 });
    id('venue-title').focus({ preventScroll: true });
    get('.venues').scrollIntoView({ block: 'start' });
  }
  id('compare').onclick = showWeek;
  id('check-week').onclick = showWeek;
  id('back-to-story').onclick = () => visit(state.step);
  function showPlanning() {
    set({ v: 2 });
    id('review-title').focus({ preventScroll: true });
    get('.planning').scrollIntoView({ block: 'start' });
  }
  id('review').onclick = showPlanning;
  id('plan-ads').onclick = showPlanning;
  id('revisit').onclick = showWeek;
  id('resume').onclick = () => visit(state.step);
  for (const decision of ['hold', 'invest']) {
    id(decision).onclick = () => {
      set({ decision });
      get('.brief').scrollIntoView({ block: 'nearest' });
    };
  }
  id('reset-week').onclick = () => {
    const calendars = state.calendars.slice();
    calendars[schedule().index] = freshWeek();
    set({ calendars, changed: null, slots: false });
  };
  venueRows.forEach(({ buttons }, city) =>
    buttons.forEach((button, day) => {
      button.onclick = () => {
        const { index, target, rows } = schedule();
        if (city === 0 && day === target) {
          // The marker opens the case. Only a confirmation in the case can take this evening.
          return visit(state.acceptedVia ? 4 : state.origin ? 3 : 2);
        }
        const calendars = state.calendars.slice();
        const updated = calendars[index].slice();
        updated[city] = updated[city].slice();
        updated[city][day] = !rows[city][day];
        calendars[index] = updated;
        set({ calendars, changed: { city, day }, slots: city === 0 ? false : state.slots });
      };
    }),
  );

  function renderSchedule(week) {
    const { rows, start, target, month, berlinFull } = week;
    const date = (day) => eveningDate(week, day);
    const berlinFree = rows[0].filter((taken) => !taken).length;
    const occupied = rows[0].length - berlinFree;
    id('compare').hidden = state.step < 2;
    const lost = state.stage === 'lost';
    storyText('compare', lost ? 'Freie Abende ansehen' : 'Standorte vergleichen');
    storyText('plan-ads', lost ? 'Abend für Werbung wählen →' : 'Zum Berlin-Test →');
    id('slots').disabled = berlinFull;
    storyText('check-week', berlinFree + ' von 4 Abenden frei · Termine ansehen →');
    // The offer and the venue comparison share the same four evenings.
    if (state.v === 3 && state.step === 3 && state.origin) {
      storyText('occupancy', 'Berlin · ' + occupied * 25 + '\u00a0% belegt');
      storyText('available', berlinFree === 1 ? '1 Abend frei' : berlinFree + ' Abende frei');
      all('#hu-ed-evenings li').forEach((item, day) => {
        const taken = rows[0][day];
        const selected = day === target;
        item.classList.toggle('taken', taken);
        item.classList.toggle('requested', selected);
        item.querySelector('span').textContent = weekdays[day].slice(0, 2) + ' ' + (start + day) + '.';
        item.querySelector('b').textContent = taken ? (selected ? 'Gebucht' : 'Belegt') : 'Frei';
      });
    }
    if (state.v !== 4) return;
    storyText('week', 'Beispielwoche · ' + start + '. bis ' + (start + 3) + '. ' + month + ' 2027');
    const destination = lost
      ? 'Absage'
      : state.acceptedVia
        ? 'Zahlung'
        : state.origin
          ? 'Auftrag'
          : 'Anfrage';
    const note = !state.date
      ? 'Der Donnerstag ist ein Beispiel. In der Anfrage kannst du den Termin wählen.'
      : state.acceptedVia
        ? '24 Gäste am ' +
          date(target) +
          '. Der Auftrag hebt die Auslastung in Berlin von ' +
          (occupied - 1) * 25 +
          '\u00a0% auf ' +
          occupied * 25 +
          '\u00a0%.'
        : lost
          ? 'Die Firma hat abgesagt. Der ' + weekdays[target] + ' bleibt in Berlin frei.'
          : 'Für 24 Gäste ist am ' + date(target) + ' noch Platz. Erst die Zusage belegt den Abend.';
    storyText('booking-note', note);
    storyText(
      'week-guide',
      'Das Gedeck öffnet ' +
        (destination === 'Auftrag' ? 'den ' : 'die ') +
        destination +
        '. Die anderen Abende kannst du belegen oder freigeben.',
    );
    all('.week-head b').forEach((el, i) => (el.textContent = start + i + '.'));
    let totalFree = 0;
    venueRows.forEach(({ name, buttons, rate, free }, city) => {
      const count = rows[city].filter(Boolean).length;
      totalFree += 4 - count;
      rate.textContent = count * 25 + ' %';
      free.textContent = 4 - count + ' frei';
      buttons.forEach((button, day) => {
        const reserved = rows[city][day];
        const special = city === 0 && day === target;
        const status = reserved ? 'Belegt' : 'Frei';
        button.classList.toggle('company-night', special);
        if (special) button.removeAttribute('aria-pressed');
        else button.setAttribute('aria-pressed', reserved);
        button.setAttribute(
          'aria-label',
          name +
            ', ' +
            date(day) +
            ', ' +
            status +
            (special ? ', Firmenabend für 24 Gäste, ' + destination + ' öffnen' : ''),
        );
        button.querySelector('small').textContent = weekdays[day].slice(0, 2) + ' ' + (start + day) + '.';
        button.querySelector('span').textContent = status;
        button
          .querySelector('path')
          .setAttribute(
            'd',
            special ? id('setting').getAttribute('d') : reserved ? 'M4 12l5 5L20 6' : 'M5 12h14M12 5v14',
          );
      });
    });
    const { city, day } = state.changed || { city: 0, day: target };
    const selected = venueRows[city].name;
    const available = venueRows.filter((_, i) => !rows[i][day]).map((row) => row.name);
    const result = available.length
      ? 'Frei am ' + weekdays[day] + ' · ' + available.join(', ')
      : 'Am ' + weekdays[day] + ' sind alle vier Standorte belegt.';
    const remaining = 4 - rows[city].filter(Boolean).length;
    const advice =
      remaining === 0
        ? selected + ' ist ausgebucht – biete eine andere Woche an.'
        : selected + ' hat ' + (remaining === 1 ? 'noch einen freien Abend.' : remaining + ' freie Abende.');
    storyText('free', result);
    storyText('consequence', advice + ' Insgesamt sind ' + totalFree + ' von 16 Abenden frei.');
  }

  // Earlier ad results and today's booking are separate. B-042 only changes availability.
  function recommendation(week, day, cost) {
    const { proof, slots, budget, count, orders } = state;
    if (!proof)
      return ['Start gesperrt', 'Prüfe zuerst den Eingang, die Einwilligung und die Erfolgsmessung.'];
    if (week.berlinFull)
      return [
        'Keine freien Abende',
        'Berlin ist ausgebucht. Prüfe eine andere Woche, bevor du wieder wirbst.',
      ];
    if (day < 0)
      return [
        'Termin klären',
        'Nur der angefragte Abend ist noch frei. Kläre zuerst die offene Anfrage B-042.',
      ];
    if (!slots) return ['Kapazität klären', 'Bestätige die freien Termine und wer die Anfragen beantwortet.'];
    if (budget === testBudget)
      return ['Budget ausgeschöpft', 'Für diese Runde bleibt kein Geld übrig. Werte die Aufträge aus.'];
    if (!count || budget > count * 50)
      return ['Werbung pausieren', 'Prüfe, ob Anzeige und Angebot zusammenpassen, bevor du mehr ausgibst.'];
    if (!orders)
      return [
        'Anfragen nachfassen',
        'Bisher hat keine Firma gebucht. Kläre mit dem Team, welche Angebote noch offen sind.',
      ];
    if (budget < count * 30)
      return [
        'Qualität prüfen',
        'Unter 30 € je Anfrage prüfen wir zuerst, ob alle Anfragen wirklich passen.',
      ];
    return [
      'Fortsetzung prüfen',
      'Um die Werbung zu decken, müssen nach den Kosten für den Abend im Schnitt noch ' +
        cost +
        ' je Auftrag übrig bleiben.',
      Math.min(300, testBudget - budget),
    ];
  }

  const adDates = all('.ad-dates input');
  adDates.forEach((radio, index) => {
    radio.onchange = () => {
      if (radio.checked) set({ adDay: index, slots: false });
    };
  });

  function eveningDate(week, day) {
    return weekdays[day] + ', ' + (week.start + day) + '. ' + week.month;
  }

  function advertisingDay(week) {
    if (state.stage === 'lost') return state.adDay ?? week.target;
    const pending = state.origin && !state.acceptedVia;
    return week.rows[0].findIndex((taken, index) => !taken && !(pending && index === week.target));
  }

  function renderPlanning(week) {
    const { count, orders, budget, decision, acceptedVia, stage, origin } = state;
    const free = week.rows[0].filter((occupied) => !occupied).length;
    const pending = origin && !acceptedVia && stage !== 'lost';
    const lost = stage === 'lost';
    const day = advertisingDay(week);
    const cost = orders
      ? (budget / orders).toLocaleString('de-DE', { maximumFractionDigits: 2 }) + ' €'
      : '–';
    const [title, action, limit = 0] = recommendation(week, day, cost);
    const planned = decision === 'invest' ? limit : 0;
    const date = day < 0 ? '' : eveningDate(week, day);
    id('replan').hidden = !lost;
    if (lost) {
      adDates.forEach((radio, index) => {
        radio.disabled = week.rows[0][index];
        radio.checked = day === index;
        const label = radio.nextElementSibling;
        label.querySelector('b').textContent = eveningDate(week, index).replace('. ', '.\u00a0');
        label.querySelector('small').textContent = radio.disabled
          ? 'Belegt'
          : index === week.target
            ? 'Frei nach Absage'
            : 'Frei';
      });
      storyText(
        'selection',
        date +
          ' · ' +
          (planned
            ? 'Zwei Anzeigen mit je ' + euro(planned / 2) + ' sind eingeplant.'
            : decision === 'hold'
              ? 'Die Werbung pausiert.'
              : !state.slots
                ? 'Prüfe unten den Termin und die Zuständigkeit.'
                : 'Der Abend bleibt bis zur Buchung frei.'),
      );
    }
    const booking = acceptedVia
      ? 'Der Firmenabend für 24 Gäste ist gebucht.'
      : lost
        ? 'Die Firma hat abgesagt. Die Anfrage kam erst nach den zwei Wochen im Rückblick.'
        : pending
          ? 'Die Zusage für 24 Gäste steht aus.'
          : 'Der Firmenabend für 24 Gäste ist noch in Planung.';
    storyText(
      'capacity',
      booking +
        ' In der ' +
        week.month +
        'woche ' +
        (free === 3 ? 'ist ' : 'sind ') +
        (4 - free) +
        ' von 4 Abenden belegt (' +
        (4 - free) * 25 +
        '\u00a0%).',
    );
    id('orders').max = count;
    id('orders').value = orders;
    id('orders').disabled = !count;
    storyText('won', String(orders));
    storyText('order-price', cost);
    storyText('envelope', 'Testbudget · ' + euro(testBudget) + ' · je Feld 50 €');
    storyText(
      'yield',
      count
        ? orders +
            ' von ' +
            count +
            ' gebucht · ' +
            ((100 * orders) / count).toLocaleString('de-DE', { maximumFractionDigits: 1 }) +
            ' %'
        : 'Ohne Anfragen gibt es keine Abschlussquote.',
    );
    storyText('status', title);
    storyText('action', action);
    id('invest').disabled = !limit;
    storyText('invest', limit ? euro(limit) + ' einplanen' : 'Weiterplanen');
    id('invest').setAttribute('aria-pressed', planned > 0);
    id('hold').setAttribute('aria-pressed', decision === 'hold');
    for (const [key, value] of [
      ['spent', budget],
      ['committed', budget + planned],
    ]) {
      id(key).setAttribute('d', 'M0 5H' + (300 * value) / testBudget);
    }
    storyText('used', euro(budget));
    storyText('planned', euro(planned));
    storyText('left', euro(testBudget - budget - planned));
    id('variants').hidden = !planned;
    if (planned) {
      storyText('brief-title', 'Berlin · ' + date);
      storyText(
        'brief-note',
        'Zwei Anzeigen mit je ' +
          euro(planned / 2) +
          ' für den freien ' +
          weekdays[day] +
          '. So lässt sich vergleichen, welcher Text zu Buchungen führt.',
      );
      storyText('copy-a', 'A · Gemeinsam Pasta machen und an einer langen Tafel genießen.');
      storyText(
        'copy-b',
        'B · Euer Teamabend in Berlin am ' + (week.start + day) + '. ' + week.month + ' – jetzt anfragen.',
      );
    } else {
      const hold = decision === 'hold';
      storyText('brief-title', hold ? 'Werbung pausiert' : 'Noch nichts eingeplant');
      storyText(
        'brief-note',
        hold
          ? 'Für neue Anzeigen sind 0 € eingeplant. Das Team kann jetzt die bisherigen Anfragen auswerten.'
          : limit
            ? (lost ? 'Ausgewählt für die Werbung ist ' : 'Nächster freier Termin für die Werbung ist ') +
              date +
              '.'
            : 'Du kannst die Werbung pausieren oder die Annahmen oben ändern.',
      );
    }
  }

  const initial = {
    v: 3,
    calendars: weeks.map(freshWeek),
    changed: null,
    ...startVisit,
    consent: false,
    c: 0,
    n: 0,
    proof: false,
    slots: false,
    adDay: null,
    count: 12,
    orders: 2,
    decision: '',
    budget: 600,
    real: false,
    ...emptyCase,
    actions: 0,
    last: 4,
  };
  const state = { ...initial };
  function render() {
    // Keep shared totals current, but draw each chart only in its own view.
    if (state.v === 0) renderProcess();
    if (state.v === 1 && state.real) showBars();
    const real = state.real;
    id('day').setAttribute('aria-pressed', !real);
    id('real').setAttribute('aria-pressed', real);
    id('actual').hidden = !real;
    id('demo').hidden = real;
    id('dashhead').innerHTML = real
      ? 'Wie viele Anfragen <em>sehen wir?</em>'
      : 'Vier Häuser, <em>ein Überblick.</em>';
    id('dashkind').textContent = real
      ? 'Simulation · Beispielvergleich'
      : 'Simulation · Frei erfundene Beispiele';
    const has = (i) => !!(state.actions & (1 << i));
    id('origin').textContent = !state.origin
      ? '0 Anfragen'
      : 'Anfrage B-042 · 24 Gäste · ' +
        requestedEvening() +
        ' · ' +
        state.origin +
        (state.owner ? ' · ' + state.owner : '');
    renderCase();
    if (state.v === 3) renderJourney();
    const records = [
      null,
      [
        ['Platz reserviert', euro(coursePrice) + ' noch offen', 'Zahlung einspielen'],
        ['Bezahlt', 'Bestätigung ausgelöst', 'Zahlung zurücknehmen'],
      ],
      [
        ['Gutschein bezahlt', euro(voucherPrice) + ' Guthaben', 'Gutschein einlösen'],
        ['Guthaben verbraucht', 'Kursplatz zugeordnet', 'Einlösung zurücknehmen'],
      ],
      [
        ['Rückruf fällig', 'Team wurde erinnert', 'Rückruf erledigen'],
        ['Rückruf erledigt', 'Angebot vorbereiten', 'Rückruf wieder öffnen'],
      ],
    ];
    all('[data-a]').forEach((btn) => {
      const i = Number(btn.dataset.a);
      const [title, note, act] = records[i][+has(i)];
      id('d' + i).innerHTML = '<b>' + title + '</b><span class="sub">' + note + '</span>';
      btn.textContent = act;
      btn.setAttribute('aria-pressed', has(i));
    });
    renderMoney(has);
    const week = schedule();
    renderSchedule(week);
    id('deals').textContent = state.acceptedVia ? '1' : '0';
    id('journal').textContent =
      state.last === 4
        ? 'Die drei anderen Häuser zeigen einen Kurskauf, eine Gutscheineinlösung und einen Rückruf. Alle vier Vorgänge fließen in die Übersicht oben ein.'
        : !has(state.last)
          ? 'Der letzte Schritt wurde im Beispiel rückgängig gemacht.'
          : {
              1: 'Hamburg · 120 € wechseln von „offen“ zu „eingegangen“. Die Bestellnummer schützt vor doppelter Zählung.',
              2: 'Hannover · Der Gutschein war schon bezahlt. Sein Wert wird beim Einlösen kein zweites Mal als Geldeingang verbucht.',
              3: 'Bremen · Die Erinnerung endet, das Team bereitet ein Angebot vor. Erst eine Zusage zählt als Buchung.',
            }[state.last];
    all('[data-page]').forEach((el) => (el.hidden = Number(el.dataset.page) !== state.v));
    all('[data-v]').forEach((el) => el.setAttribute('aria-pressed', Number(el.dataset.v) === state.v));
    for (const k of ['slots', 'proof']) id(k).checked = state[k];
    if (state.v === 2) renderCost();
    // The overview can also show a paused or planned campaign.
    renderPlanning(week);
  }
  function renderProcess() {
    showPlate();
    all('[data-c]').forEach((el, i) => el.setAttribute('aria-pressed', i === state.c));
    all('[data-n]').forEach((el, i) => {
      const entry = paths[state.c][i],
        human = !!entry[3];
      el.setAttribute('aria-pressed', i === state.n);
      el.dataset.human = human;
      el.innerHTML =
        '<span class="num">0' +
        (i + 1) +
        '</span><b>' +
        entry[0] +
        '</b><small>' +
        icon(human ? 4 : 3) +
        (human ? 'Team entscheidet' : 'Automatisch') +
        '</small>';
    });
    let entry = paths[state.c][state.n];
    id('role').textContent =
      'Beispiel · ' + (state.n + 1) + ' von 4 · ' + (entry[3] ? 'Persönlich' : 'Automatisch geplant');
    id('title').textContent = entry[1];
    id('note').textContent = entry[2];
    id('next').textContent = state.n === 3 ? 'Zum Dashboard →' : 'Weiter →';
    id('consent').checked = state.consent;
    id('permission').textContent = state.consent
      ? state.c === 0
        ? 'Bei einer Anzeige kann die Werbeplattform mit Zustimmung eine Meldung erhalten.'
        : 'Mit Werbeeinwilligung kann Google Ads den bestätigten Kauf zuordnen.'
      : 'Ohne Werbeeinwilligung läuft der Vorgang intern weiter. Die Werbeplattform erhält keine Meldung.';
  }
  function renderCost() {
    const n = state.count;
    const minCount = Math.ceil(state.budget / 50);
    id('spend').textContent = state.budget.toLocaleString('de-DE') + ' €';
    id('threshold').textContent =
      'Für höchstens 50 € pro Anfrage braucht es mindestens ' + minCount + ' Anfragen.';
    id('budget').value = state.budget;
    id('count').value = n;
    id('val').textContent = n;
    const mark = id('mark');
    if (!mark.firstElementChild) mark.innerHTML = '<i></i>'.repeat(Number(id('count').max));
    [...mark.children].forEach((tick, i) => {
      tick.classList.toggle('on', i < n);
      tick.classList.toggle('threshold', i === minCount - 1);
    });
    id('price').textContent = n
      ? (state.budget / n).toLocaleString('de-DE', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) +
        ' €'
      : '–';
    id('band').textContent =
      n === 0
        ? 'Keine passende Anfrage. Ein Stückpreis lässt sich nicht berechnen.'
        : n < minCount
          ? 'Über der Grenze von 50 €. Es fehlen ' +
            (minCount - n) +
            (minCount - n === 1 ? ' passende Anfrage.' : ' passende Anfragen.')
          : state.budget / n < 30
            ? 'Unter 30 €. Qualität der Anfragen nochmals prüfen.'
            : 'Im Zielbereich von 30 bis 50 €.';
  }
  function set(patch) {
    if (!route.hidden) showRoute(false);
    const dateChanged = 'date' in patch && patch.date !== state.date;
    if (dateChanged || 'acceptedVia' in patch) state.changed = null;
    // A changed offer or Berlin calendar needs a fresh check of the advertised evening.
    const berlinChanged =
      patch.calendars && patch.calendars[schedule().index][0] !== state.calendars[schedule().index][0];
    const declineChanged = 'stage' in patch && (patch.stage === 'lost') !== (state.stage === 'lost');
    if (declineChanged || berlinChanged || dateChanged) {
      state.adDay = null;
      state.slots = false;
    }
    // Recheck a commitment after changes. A deliberate pause lasts until a new plan or restart.
    const planChanged = ['budget', 'count', 'orders', 'proof', 'slots', 'date', 'origin', 'acceptedVia', 'adDay']
      .some((key) => key in patch && patch[key] !== state[key]);
    if (state.decision === 'invest' && (planChanged || berlinChanged || declineChanged)) state.decision = '';
    Object.assign(state, patch);
    state.orders = Math.min(state.orders, state.count);
    if (state.slots && schedule().berlinFull) state.slots = false;
    if (state.step === 2 && !state.origin) state.drafting = true;
    render();
  }
  const msg = document.createElement('div');
  msg.className = 'callout';
  msg.id = 'hu-ed-permission';
  msg.setAttribute('aria-live', 'polite');
  get('.insight').after(msg);
  all('[data-c]').forEach((el, i) => {
    el.innerHTML = icon(i) + names[i];
    el.onclick = () => set({ c: i, n: 0 });
  });
  all('[data-v]').forEach((el) => (el.onclick = () => set({ v: Number(el.dataset.v) })));
  all('[data-n]').forEach((el, i) => (el.onclick = () => set({ n: i })));
  id('next').onclick = () => (state.n === 3 ? set({ v: 1, real: false }) : set({ n: state.n + 1 }));
  id('day').onclick = () => set({ real: false });
  id('real').onclick = () => set({ real: true });
  id('case-restart').onclick = () => {
    set({ ...emptyCase, ...startVisit, decision: '' });
    id('case-next').focus();
  };
  function toggleExample(i) {
    set({ actions: state.actions ^ (1 << i), last: i });
  }
  all('[data-a]').forEach((btn) => {
    btn.onclick = () => toggleExample(Number(btn.dataset.a));
  });
  id('course').onclick = () => toggleExample(1);
  id('voucher').onclick = () => toggleExample(2);
  for (const k of ['consent', 'proof', 'slots']) id(k).onchange = (e) => set({ [k]: e.target.checked });
  id('budget').oninput = (e) => set({ budget: e.target.valueAsNumber });
  id('orders').oninput = (e) => set({ orders: e.target.valueAsNumber });
  id('count').oninput = (e) => set({ count: e.target.valueAsNumber });
  id('source').onclick = () => {
    let el = id('notes');
    el.hidden = !el.hidden;
    id('source').setAttribute('aria-expanded', !el.hidden);
    id('source').textContent = 'Zur Simulation ' + (el.hidden ? '＋' : '−');
  };
  function showBars() {
    if (id('bars').firstElementChild) return;
    id('bars').innerHTML = [
      ['Aug.', 60, 65],
      ['Sept.', 75, 70],
      ['Okt.', 90, 55],
      ['Nov.', 80, 40],
    ]
      .map(
        ([m, a, b]) =>
          '<div class="group"><b>' +
          m +
          '</b><div>' +
          [a, b]
            .map(
              (val, i) =>
                '<div class="bar" role="img" aria-label="' +
                m +
                ' ' +
                (2025 + i) +
                ', ' +
                val +
                ' Anfragen"><i class="year' +
                (i + 1) +
                '" style="width:' +
                (val / 90) * 80 +
                '%"></i>' +
                val +
                '</div>',
            )
            .join('') +
          '</div></div>',
      )
      .join('');
  }
  render();
  storyText('card-label', 'Überblick öffnen');
  app.disabled = false;
  document.getElementById('hu-event-summary').hidden = true;
})();
