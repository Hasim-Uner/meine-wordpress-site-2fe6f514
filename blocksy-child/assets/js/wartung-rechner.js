/**
 * Rechner „Was kostet ein Formular, das still ausfällt?“ ([hu_wartung_rechner]).
 * Zeigt Ergebnisse erst, wenn alle Eingaben gültig sind.
 */
(function () {
	'use strict';

	var eur = new Intl.NumberFormat('de-DE', { style: 'currency', currency: 'EUR', maximumFractionDigits: 0 });
	var eins = new Intl.NumberFormat('de-DE', { maximumFractionDigits: 1 });

	function init(root) {
		var felder = Array.from(root.querySelectorAll('[data-wr-feld]'));
		var ergebnis = root.querySelector('[data-wr-results]');
		var hinweis = root.querySelector('[data-wr-prompt]');
		var ausgabe = {};
		root.querySelectorAll('[data-wr-out]').forEach(function (el) { ausgabe[el.getAttribute('data-wr-out')] = el; });
		hinweis.textContent = 'Füllen Sie alle Felder mit Ihren eigenen Werten aus, um den möglichen Verlust zu berechnen.';

		function rechne() {
			var werte = {};
			var vollstaendig = felder.every(function (feld) {
				var wert = feld.valueAsNumber;
				if (!feld.validity.valid || !Number.isFinite(wert)) return false;
				werte[feld.getAttribute('data-wr-feld')] = wert;
				return true;
			});
			ergebnis.hidden = !vollstaendig;
			hinweis.hidden = vollstaendig;
			if (!vollstaendig) return;

			var quote = werte.quote / 100;
			var anfragenProTag = werte.anfragen / 30;
			var verlustProTag = anfragenProTag * quote * werte.db;
			var anfragen = anfragenProTag * werte.tage;
			var auftraege = anfragen * quote;
			var verlust = verlustProTag * werte.tage;
			var jahrespreis = werte.wartung * 12;
			if (![anfragen, auftraege, verlust, jahrespreis].every(Number.isFinite)) {
				ergebnis.hidden = true;
				hinweis.hidden = false;
				return;
			}

			var satz;
			if (jahrespreis === 0) {
				satz = 'Ohne Wartungskosten gibt es nichts gegenzurechnen.';
			} else if (verlustProTag === 0) {
				satz = 'Aus diesen Angaben ergibt sich kein verlorener Deckungsbeitrag pro Ausfalltag.';
			} else {
				var tageBisAmortisation = Math.ceil(jahrespreis / verlustProTag);
				if (tageBisAmortisation > 365) {
					satz = 'Mit diesen Zahlen trägt sich die Wartung über stille Ausfälle nicht. Dann zählen eher Sicherheit und Ihre eingesparte Zeit.';
				} else {
					satz = 'Die Wartung hat sich bezahlt gemacht, wenn sie einmal im Jahr ' + tageBisAmortisation + (tageBisAmortisation === 1 ? ' Tag' : ' Tage') + ' stillen Ausfall verhindert.';
					if (verlust > jahrespreis) { satz += ' Dieser eine Ausfall kostet mehr als ein Jahr Wartung.'; }
				}
			}

			ausgabe.verlust.textContent = eur.format(verlust);
			ausgabe.anfragen.textContent = eins.format(anfragen);
			ausgabe.auftraege.textContent = eins.format(auftraege);
			ausgabe.jahr.textContent = eur.format(jahrespreis);
			ausgabe.satz.textContent = satz;
		}

		felder.forEach(function (feld) { feld.addEventListener('input', rechne); });
		rechne();
	}

	function start() {
		document.querySelectorAll('[data-hu-wartung-rechner]').forEach(init);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', start);
	} else {
		start();
	}
})();
