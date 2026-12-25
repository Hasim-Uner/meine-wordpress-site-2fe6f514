/* White-Label-Anfrage am Endpunkt whitelabel-request. Ablauf: fahrplan.js.
   Hier: Texte je Weg, Vorwahl ueber ?case= und die Links der Seite. */
(function () {
  'use strict';

  function starten() {
    var root = document.querySelector('[data-fahrplan="whitelabel"]');
    if (!root || !window.HuFahrplan) return;
    var form = root.querySelector('[data-fp-form]');
    var aufgabe = form.elements.namedItem('task');
    var texte = {};
    try { texte = JSON.parse(form.getAttribute('data-wl-case-texts') || '{}'); } catch (error) {}

    function anpassen(api) {
      var t = texte[api.wert('case')];
      if (!t) return;
      root.querySelector('[data-wl-frage]').textContent = t.field;
      root.querySelector('#wl-task-help').textContent = t.hint;
      aufgabe.placeholder = t.placeholder;
      aufgabe.setAttribute('data-fp-fehlt', t.error);
      api.sendenText(t.submit);
    }

    var api = window.HuFahrplan.mount(root, {
      anpassen: anpassen,
      nutzlast: function (werte) { return window.HuFahrplan.herkunft(werte); },
      fehler: { missing_task: 'task', invalid_email: 'email', invalid_access: 'access' },
      danke: function (daten) {
        return { text: daten.message || 'Danke. Die Aufgabe ist da.', mail: 'liegt gleich in eurem Postfach' };
      },
      mailtext: function (payload) { return payload.task || ''; },
      // Dieses Ereignis feuert kein anderes Formular der Website.
      meldet: function (name, daten) {
        if (name !== 'form_submitted' || !window.dataLayer || typeof window.dataLayer.push !== 'function') return;
        window.dataLayer.push({ event: 'whitelabel_request_submit', event_category: 'lead_gen', event_section: 'naechster_schritt', event_label: daten.case });
      }
    });
    if (!api) return;

    // Waehlt den Weg vor und springt zur Beschreibung. Unbekannte Werte aendern nichts.
    function vorwaehlen(suche) {
      var weg = new URLSearchParams(suche).get('case');
      var radio = Object.prototype.hasOwnProperty.call(texte, weg || '') && form.querySelector('[name="case"][value="' + weg + '"]');
      if (!radio) return;
      radio.checked = true;
      api.aktualisieren();
      api.zu('aufgabe', true);
    }

    vorwaehlen(window.location.search);
    document.querySelectorAll('[data-wl-form-link]').forEach(function (link) {
      link.addEventListener('click', function (ereignis) {
        if (ereignis.metaKey || ereignis.ctrlKey || ereignis.shiftKey || ereignis.altKey || ereignis.button !== 0) return;
        if (link.pathname !== window.location.pathname || link.host !== window.location.host) return;
        ereignis.preventDefault();
        vorwaehlen(link.search);
        root.scrollIntoView({ block: 'start', behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
        if (aufgabe.offsetParent) aufgabe.focus({ preventScroll: true });
      });
    });
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', starten);
  else starten();
}());
