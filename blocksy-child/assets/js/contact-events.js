/* Kontakt-Tageszaehler: wie weit kommt ein Besuch im Formular? Keine
   Speicherung im Browser, keine Kennung, kein Referrer, keine Formularwerte.
   Jedes Ereignis zaehlt hoechstens einmal je Seitenladung. */
(function () {
  'use strict';
  var config = window.NexusContactEventsConfig || {};
  if (!config.endpoint || !config.page || typeof window.fetch !== 'function') return;
  // Automatisierte Browser (z. B. der woechentliche Anfrage-Monitor) zaehlen nicht.
  if (window.navigator && window.navigator.webdriver) return;
  try {
    if (new URL(config.endpoint, window.location.href).origin !== window.location.origin) return;
  } catch (error) { return; }

  var names = ['form_opened', 'step_focus', 'step_message', 'step_timeline', 'step_budget', 'step_identity',
    'form_validation_error', 'form_submit_error', 'form_submitted'];
  var variants = ['kurz', 'mit_thema', 'ohne_thema'];
  var counted = {};
  var form = null;
  var variant = '';

  function send(event) {
    if (!variant || counted[event] || names.indexOf(event) < 0) return;
    counted[event] = true;
    window.fetch(config.endpoint, {
      method: 'POST',
      credentials: 'omit',
      referrerPolicy: 'no-referrer',
      keepalive: true,
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ event: event, door: variant, page: config.page, day: new Date().toISOString().slice(0, 10) })
    }).catch(function () {});
  }

  function bind() {
    if (form) return true;
    form = document.querySelector('[data-contact-form][data-contact-events-variant]');
    if (!form) return false;
    variant = form.getAttribute('data-contact-events-variant') || '';
    if (variants.indexOf(variant) < 0) {
      variant = '';
      return false;
    }
    form.addEventListener('focusin', function () { send('form_opened'); });
    return true;
  }

  // contact.js meldet Schritte, Fehler und das Ergebnis; es kann vor oder nach
  // diesem Skript starten, deshalb wird das Formular beim ersten Ereignis gesucht.
  window.addEventListener('nexus:contact-form', function (event) {
    if (!bind()) return;
    var detail = event.detail || {};
    send(detail.event);
  });

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bind);
  } else {
    bind();
  }
}());
