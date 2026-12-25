/* Kontakt- und Server-Side-Formular am Endpunkt contact-request.
   Ablauf: fahrplan.js. Hier steht nur, was dieses Formular besonders macht:
   Fragen je Vorhaben, Preisorientierung, Zusammensetzen der Nachricht. */
(function () {
  'use strict';

  function starten() {
    var root = document.querySelector('[data-fahrplan="kontakt"]');
    if (!root || !window.HuFahrplan) return;
    var form = root.querySelector('[data-fp-form]');
    var plan = {};
    try { plan = JSON.parse(form.getAttribute('data-fp-plan') || '{}'); } catch (error) {}
    var rat = root.querySelector('[data-fp-rat]');
    var trotzdem = ''; // Vorhaben und Budget, zu denen die Person den Rat schon gesehen hat.
    var wunsch = '';

    function q(auswahl) { return root.querySelector(auswahl); }

    function text(auswahl, inhalt) {
      var ort = q(auswahl);
      if (!ort) return;
      ort.textContent = inhalt;
      ort.hidden = !inhalt;
    }

    function zuKlein(api) {
      var p = plan[api.wert('focus')];
      return p && p.klein.indexOf(api.wert('budget')) >= 0 ? p.statt : null;
    }

    function wahl(api) { return api.wert('focus') + '|' + api.wert('budget'); }

    function anpassen(api) {
      var p = plan[api.wert('focus')];
      if (!p) { // Festes Vorhaben (Server-Side Tracking): nur das eigene Textfeld umschalten.
        var frei = q('[data-fp-feld="fp_text"]');
        if (!form.elements.namedItem('fp_lage')) return; // Landingpage: Das Textfeld ist selbst die Frage.
        frei.hidden = api.wert('fp_lage') !== 'eigene';
        frei.querySelector('textarea').required = !frei.hidden;
        return;
      }
      var lage = api.schritt('lage');
      var rahmen = api.schritt('rahmen');
      var worte = q('[data-fp-feld="fp_text"]');
      api.fuer(lage, p.frage || 'text');
      var eigene = !p.frage || api.wert('fp_lage') === 'eigene';
      worte.hidden = !eigene;
      worte.querySelector('textarea').required = eigene;
      worte.querySelector('textarea').placeholder = p.muster;
      text('[data-fp-feld="fp_text"] [data-fp-hilfe]', p.hilfe);
      text('[data-fp-feld="fp_notiz"] [data-fp-hilfe]', p.hilfe);
      q('[data-fp-muster]').placeholder = p.muster;
      text('[data-fp-festpreis]', p.rahmen ? '' : p.preis);

      api.schalte('rahmen', !!p.rahmen);
      api.fuer(rahmen, p.rahmen);
      if (p.rahmen === 'projekt') text('[data-fp-preis]', p.preis);
      var umfang = q('[data-fp-umfang]');
      if (umfang) umfang.hidden = umfang.getAttribute('data-fp-umfang') !== api.wert('focus');

      var statt = zuKlein(api);
      rat.hidden = !statt;
      if (!statt) return;
      text('[data-fp-rat-text]', statt.hinweis);
      text('[data-fp-rat-ja]', statt.wunsch ? statt.knopf : '');
      text('[data-fp-rat-link]', statt.link ? statt.knopf : '');
      if (statt.link) q('[data-fp-rat-link]').href = statt.link;
    }

    // Frage, Antwort und Ergaenzung bilden zusammen die Nachricht. Mail, CRM
    // und die Mindestlaenge am Server bleiben damit unveraendert.
    function nachricht(werte, api) {
      if (!('fp_lage' in werte) && !('fp_text' in werte)) return;
      var frage = Array.prototype.filter.call(api.schritt('lage').querySelectorAll('.fp-frage'), function (h) { return !h.hidden; })[0];
      var eigene = !('fp_lage' in werte) || werte.fp_lage === 'eigene';
      var teile = [frage.textContent.trim() + ' ' + (eigene ? werte.fp_text : werte.fp_lage)];
      if (wunsch && zuKlein(api) && trotzdem === wahl(api)) teile.push('Wunsch: ' + wunsch + '.');
      if (werte.fp_notiz) teile.push(werte.fp_notiz);
      werte.message = teile.join('\n');
    }

    // Nur der bekannte Weg vom Google-Unternehmensprofil. Die Kontakt-URL
    // bleibt unmarkiert, damit der interne Klick keinen zweiten Besuch zaehlt.
    function unternehmensprofil(payload) {
      if (payload.ads_source || payload.utm_medium || payload.utm_campaign || !document.referrer) return;
      var vorher = new URL(document.referrer);
      if (vorher.origin === window.location.origin && vorher.pathname === '/wordpress-agentur-hannover/' &&
          vorher.searchParams.get('utm_source') === 'google' && vorher.searchParams.get('utm_medium') === 'organic' &&
          vorher.searchParams.get('utm_campaign') === 'google_business_profile') {
        payload.ads_source = 'google';
        payload.utm_medium = 'organic';
        payload.utm_campaign = 'google_business_profile';
      }
    }

    var api = window.HuFahrplan.mount(root, {
      endpunkt: window.NexusContactConfig && window.NexusContactConfig.restEndpoint,
      anpassen: q('[data-fp-feld="fp_text"]') ? anpassen : null,
      bleibt: function (schritt, api) {
        return schritt.getAttribute('data-fp-schritt') === 'rahmen' && !!zuKlein(api) && trotzdem !== wahl(api);
      },
      nutzlast: function (werte, formular, api) {
        if (api.schritt('lage')) nachricht(werte, api);
        // Thema und Typ muessen zusammenpassen, sonst lehnt der Server ab
        // (invalid_focus_type). Zweite Sicherung neben der gefilterten Liste.
        var thema = formular.querySelector('[name="focus"]:checked');
        if (thema && thema.getAttribute('data-types') && thema.getAttribute('data-types').split(',').indexOf(werte.request_type) < 0) werte.request_type = thema.getAttribute('data-types').split(',')[0];
        ['fp_lage', 'fp_text', 'fp_notiz'].forEach(function (name) { delete werte[name]; });
        if (!werte.budget) delete werte.budget;
        window.HuFahrplan.herkunft(werte);
        unternehmensprofil(werte);
        return werte;
      },
      fehler: {
        missing_name: 'name', invalid_email: 'email', missing_focus: 'focus', invalid_focus_type: 'focus',
        invalid_timeline: 'timeline', invalid_budget: 'budget', invalid_ad_budget: 'ad_budget',
        invalid_website: 'website_url', missing_website: 'website_url',
        message_too_short: form.elements.namedItem('message') ? 'message' : 'fp_text', missing_consent: 'consent'
      },
      danke: function (daten) {
        return {
          frist: daten.replyBy ? 'bis ' + daten.replyBy : '',
          mail: daten.confirmationSent === false ? 'konnte gerade nicht gesendet werden, Ihre Anfrage ist trotzdem da' : 'liegt gleich in Ihrem Postfach'
        };
      },
      mailtext: function (payload) {
        return [payload.message, payload.website_url, payload.name].filter(Boolean).join('\n\n');
      },
      // contact-events.js zaehlt anonym und nur bekannte Namen.
      meldet: function (name) {
        window.dispatchEvent(new CustomEvent('nexus:contact-form', { detail: { event: name } }));
      }
    });
    if (!api || !rat) return;

    q('[data-fp-rat-ja]').addEventListener('click', function () {
      wunsch = zuKlein(api).wunsch;
      trotzdem = wahl(api);
      api.vor();
    });
    q('[data-fp-rat-nein]').addEventListener('click', function () {
      wunsch = '';
      trotzdem = wahl(api);
      api.vor();
    });

    // Interne Einstiege behalten nur die bekannten Kampagnenparameter.
    var hier = new URLSearchParams(window.location.search);
    root.querySelectorAll('[data-fp-link]').forEach(function (link) {
      var ziel = new URL(link.href);
      ['utm_source', 'ads_source', 'keyword', 'ads_keyword', 'utm_medium', 'utm_campaign', 'gclid', 'matchtype'].forEach(function (name) {
        if (hier.has(name)) ziel.searchParams.set(name, hier.get(name));
      });
      link.href = ziel.href;
    });
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', starten);
  else starten();
}());
