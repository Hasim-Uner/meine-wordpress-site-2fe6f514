/* Marktcheck am Endpunkt audit-request. Ablauf: fahrplan.js.
   Hier: fester Vertrag des Systems, Hinweis bei Vermittlung, anonyme Zaehler. */
(function () {
  'use strict';

  function starten() {
    var root = document.querySelector('[data-fahrplan="marktcheck"]');
    if (!root || !window.HuFahrplan) return;
    var cfg = window.NexusMarktcheckConfig || {};
    var form = root.querySelector('[data-fp-form]');
    var rat = root.querySelector('[data-fp-rat]');
    var gelesen = false;

    function vermittlung(api) { return api.wert('business_fit') === 'resale_or_short_term'; }

    function zaehle(name) {
      window.dispatchEvent(new CustomEvent('nexus:solar-form', { detail: { event: name, door: 'marktcheck' } }));
    }

    var api = window.HuFahrplan.mount(root, {
      endpunkt: cfg.restEndpoint,
      anpassen: function (api) { rat.hidden = !vermittlung(api); },
      bleibt: function (schritt, api) {
        return schritt.getAttribute('data-fp-schritt') === 'projekte' && vermittlung(api) && !gelesen;
      },
      nutzlast: function (werte) {
        var herkunft = window.HuFahrplan.herkunft({});
        ['landing_page_url', 'entry_page_url', 'previous_internal_url', 'referrer_url', 'ads_source', 'ads_keyword'].forEach(function (name) {
          werte[name] = herkunft[name] || '';
        });
        return Object.assign(werte, {
          contract_version: cfg.contractVersion || '',
          intake_variant: 'energy_systems',
          audit_type: 'b2b_system_intake',
          phone: '',
          page_url: cfg.pageUrl || window.location.href
        });
      },
      fehler: { missing_position: 'position', missing_name: 'name', invalid_email: 'email' },
      danke: function (daten) {
        var q = daten.qualification || {};
        return {
          titel: q.headline,
          text: q.message || 'Ihr Marktcheck ist da. Ich prüfe ihn selbst und schreibe Ihnen.',
          frist: q.response_deadline_human ? 'bis ' + q.response_deadline_human : '',
          mail: 'liegt gleich in Ihrem Postfach',
          nummer: q.ticket_id
        };
      },
      mailtext: function (payload) {
        return ['Marktcheck', payload.company, payload.postal_code, payload.name].filter(Boolean).join('\n');
      },
      // solar-events.js zaehlt anonym. "Schritt zwei" heisst dort: bei den Kontaktdaten angekommen.
      meldet: function (name, daten) {
        if (name === 'step_identity') zaehle('form_step_two');
        else if (name === 'form_validation_error' || name === 'form_submitted') zaehle(name);
        else if (name === 'form_submit_error' && daten.feld) zaehle('form_validation_error');
      }
    });
    if (!api) return;
    root.querySelector('[data-fp-rat-nein]').addEventListener('click', function () {
      gelesen = true;
      api.vor();
    });
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', starten);
  else starten();
}());
