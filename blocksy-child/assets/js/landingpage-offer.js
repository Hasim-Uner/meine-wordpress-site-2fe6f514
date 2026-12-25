/* Musterbeispiel auf /landingpage-erstellen-lassen/: vier Reiter.
   Ohne Skript stehen alle vier Felder untereinander. */
(function () {
  'use strict';
  var weg = document.querySelector('[data-lp-weg]');
  if (!weg) return;
  var reiter = Array.prototype.slice.call(weg.querySelectorAll('[role="tab"]'));
  var felder = Array.prototype.slice.call(weg.querySelectorAll('[role="tabpanel"]'));

  function zeige(nummer, fokus) {
    reiter.forEach(function (knopf, i) {
      knopf.setAttribute('aria-selected', String(i === nummer));
      knopf.tabIndex = i === nummer ? 0 : -1;
      knopf.classList.toggle('ist-da', i <= nummer);
      felder[i].classList.toggle('ist-an', i === nummer);
    });
    if (fokus) reiter[nummer].focus();
  }

  reiter.forEach(function (knopf, i) {
    knopf.addEventListener('click', function () { zeige(i); });
    knopf.addEventListener('keydown', function (ereignis) {
      var ziel = { ArrowRight: (i + 1) % 4, ArrowLeft: (i + 3) % 4, Home: 0, End: 3 }[ereignis.key];
      if (ziel === undefined) return;
      ereignis.preventDefault();
      zeige(ziel, true);
    });
  });
  zeige(0);
  weg.classList.add('ist-bereit');
}());
