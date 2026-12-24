/* =============================================================
   Ratgeber mit Werkzeug (inc/ratgeber.php)

   1. Kopfbild: Der kurze Clip kommt erst nach dem Seitenaufbau, laeuft
      einmal und bleibt auf dem letzten Bild stehen. Kein Clip bei
      reduzierter Bewegung, Datensparen oder sehr langsamer Verbindung.
   2. Selbsttest, Rechner und Vorlagen. Alles bleibt im Browser.
   ============================================================= */
(function () {
    'use strict';

    var ruhig = window.matchMedia('(prefers-reduced-motion: reduce)');
    var alle = function (wurzel, wahl) { return Array.prototype.slice.call(wurzel.querySelectorAll(wahl)); };

    /* ── Kopfbild ──────────────────────────────────────────── */

    function film(figur) {
        var netz = navigator.connection || {};
        if (ruhig.matches || netz.saveData || /(^|-)2g$/.test(netz.effectiveType || '')) return;

        var video = document.createElement('video');
        video.muted = true;
        video.playsInline = true;
        video.preload = 'auto';
        video.setAttribute('aria-hidden', 'true');
        video.tabIndex = -1;
        video.disableRemotePlayback = true;

        var nochmal = document.createElement('button');
        nochmal.type = 'button';
        nochmal.className = 'hu-ratgeber-hero__nochmal';
        nochmal.textContent = 'Nochmal';
        nochmal.setAttribute('aria-label', 'Bewegung im Bild noch einmal abspielen');
        nochmal.hidden = true;

        function spielen() {
            nochmal.hidden = true;
            video.currentTime = 0;
            var start = video.play();
            if (start) start.catch(function () { video.remove(); nochmal.remove(); });
        }

        video.addEventListener('playing', function () { figur.classList.add('laeuft'); }, { once: true });
        video.addEventListener('ended', function () { nochmal.hidden = false; });
        video.addEventListener('error', function () { video.remove(); nochmal.remove(); });
        nochmal.addEventListener('click', spielen);

        video.addEventListener('canplaythrough', function () {
            if (!('IntersectionObserver' in window)) { spielen(); return; }
            var blick = new IntersectionObserver(function (eintraege) {
                if (!eintraege[0].isIntersecting) return;
                blick.disconnect();
                spielen();
            }, { threshold: 0.6 });
            blick.observe(figur);
        }, { once: true });

        video.src = figur.getAttribute('data-hu-film');
        figur.appendChild(video);
        figur.appendChild(nochmal);
    }

    /* ── Gemeinsames ───────────────────────────────────────── */

    function kopieren(text, hinweis) {
        var ok = function () { hinweis.textContent = 'Kopiert.'; };
        var nein = function () {
            var feld = document.createElement('textarea');
            feld.value = text;
            feld.style.position = 'fixed';
            feld.style.opacity = '0';
            document.body.appendChild(feld);
            feld.select();
            var geklappt = false;
            try { geklappt = document.execCommand('copy'); } catch (fehler) { geklappt = false; }
            feld.remove();
            hinweis.textContent = geklappt ? 'Kopiert.' : 'Kopieren ist in diesem Browser nicht möglich.';
        };
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(ok, nein);
        } else {
            nein();
        }
    }

    function quelle() { return window.location.href.split('#')[0].split('?')[0]; }

    /* ── Selbsttest ────────────────────────────────────────── */

    function finder(wurzel) {
        var fragen = alle(wurzel, '.hu-finder__frage');
        var stuecke = alle(wurzel, '.hu-finder__stueck');
        var rinne = wurzel.querySelector('.hu-finder__rinne');
        var kugel = wurzel.querySelector('.hu-finder__kugel');
        var ergebnis = wurzel.querySelector('.hu-werkzeug__ergebnis');
        var titel = wurzel.querySelector('[data-finder="titel"]');
        var satz = wurzel.querySelector('[data-finder="satz"]');
        var hinweis = wurzel.querySelector('.hu-werkzeug__hinweis');
        var worte = { ja: 'Ja', nein: 'Nein', offen: 'Weiß ich nicht', '': 'offen' };

        wurzel.classList.add('ist-aktiv');
        rinne.hidden = false;
        alle(wurzel, '.hu-finder__antworten').forEach(function (el) { el.hidden = false; });

        function antworten() {
            return fragen.map(function (frage) {
                var wahl = frage.querySelector('input:checked');
                return wahl ? wahl.value : '';
            });
        }

        function zeigen() {
            var werte = antworten();
            var beantwortet = werte.filter(Boolean).length;
            // Die Kugel kommt so weit, wie der Weg ohne Luecke beantwortet ist.
            var weit = 0;
            while (weit < werte.length && werte[weit] === 'ja') weit += 1;
            var luecke = werte.findIndex(function (w) { return w === 'nein' || w === 'offen'; });
            var faellt = weit < werte.length && luecke === weit;

            werte.forEach(function (wert, i) {
                fragen[i].setAttribute('data-antwort', wert);
                stuecke[i].setAttribute('data-antwort', wert);
            });
            kugel.style.setProperty('--weit', String((weit + (faellt ? 0.5 : 0)) / werte.length));
            kugel.classList.toggle('faellt', faellt);
            kugel.classList.toggle('ist-da', weit === werte.length);

            ergebnis.hidden = beantwortet < werte.length;
            if (ergebnis.hidden) return;

            if (luecke === -1) {
                titel.textContent = 'Der Weg hält.';
                satz.textContent = 'Kein Schritt bremst erkennbar. Dann lohnt sich mehr Reichweite: weitere passende Suchbegriffe oder Anzeigen auf dieselbe Strecke.';
                return;
            }
            var ort = fragen[luecke].getAttribute('data-ort');
            var weitere = werte.filter(function (w, i) { return i > luecke && w !== 'ja'; }).length;
            titel.textContent = 'Zuerst: ' + ort;
            satz.textContent = (werte[luecke] === 'offen'
                ? 'Hier fehlt Ihnen eine Antwort. Machen Sie zuerst die kurze Prüfung, die bei der Frage steht.'
                : fragen[luecke].querySelector('.hu-finder__rat').lastChild.textContent.trim())
                + (weitere ? ' ' + (weitere === 1 ? 'Eine weitere Lücke liegt' : weitere + ' weitere Lücken liegen') + ' dahinter und ' + (weitere === 1 ? 'kann' : 'können') + ' warten.' : '');
        }

        wurzel.addEventListener('change', zeigen);
        wurzel.querySelector('[data-hu-leeren]').addEventListener('click', function () {
            alle(wurzel, 'input:checked').forEach(function (el) { el.checked = false; });
            zeigen();
            fragen[0].querySelector('input').focus();
        });
        wurzel.querySelector('[data-hu-kopieren]').addEventListener('click', function () {
            var werte = antworten();
            var zeilen = ['Selbsttest: Wo gehen unsere Anfragen verloren?', '', titel.textContent, satz.textContent, ''];
            fragen.forEach(function (frage, i) {
                zeilen.push((i + 1) + '. ' + frage.querySelector('legend').textContent + ' ' + worte[werte[i]]);
                if (werte[i] !== 'ja') zeilen.push('   ' + frage.querySelector('.hu-finder__rat').lastChild.textContent.trim());
            });
            kopieren(zeilen.concat('', quelle()).join('\n'), hinweis);
        });
        zeigen();
    }

    /* ── Rechner ───────────────────────────────────────────── */

    var ganz = new Intl.NumberFormat('de-DE', { maximumFractionDigits: 0 });
    var eins = new Intl.NumberFormat('de-DE', { maximumFractionDigits: 1 });
    var euro = new Intl.NumberFormat('de-DE', { style: 'currency', currency: 'EUR', maximumFractionDigits: 0 });
    var menge = function (n) { return n >= 100 ? ganz.format(n) : eins.format(n); };

    var rechnungen = {
        relaunch: function (w) {
            var heute = w.besucher * w.start * w.ab / 1e4;
            var ziel = w.besucher_ziel * w.start_ziel * w.ab_ziel / 1e4;
            var auftraege = heute * w.auftrag / 100;
            var auftraegeZiel = ziel * w.auftrag_ziel / 100;
            var satz = 'Aufträge im Monat: ' + menge(auftraege) + ' heute, ' + menge(auftraegeZiel) + ' mit Ihren Zielen.';
            if (ziel < heute) satz += ' Ihre Ziele liegen unter dem heutigen Stand.';
            return {
                zahl: menge(heute) + ' → ' + menge(ziel),
                werte: [heute, ziel],
                texte: [menge(heute), menge(ziel)],
                satz: satz,
                zusatz: 'Die Kehrseite: Fällt das Formular nach dem Livegang zwei Wochen lang still aus, fehlen Ihnen heute schon ' + menge(heute * 14 / 30) + ' Anfragen.'
            };
        },
        auslagern: function (w) {
            var selbst = w.intern * w.satz;
            var abgeben = w.angebot + w.eigen * w.satz;
            var frei = w.intern - w.eigen;
            var grenze = w.satz > 0 ? (selbst - w.angebot) / w.satz : 0;
            var unterschied = Math.abs(selbst - abgeben);
            var satz;
            if (frei <= 0) {
                satz = 'Ihr Team steckt genauso viel Zeit hinein wie beim Selbstbauen. Diese Aufgabe behalten Sie besser, oder Sie schneiden sie anders zu.';
            } else if (abgeben <= selbst) {
                satz = 'Abgeben ist ' + euro.format(unterschied) + ' günstiger, und Ihr Team bekommt ' + menge(frei) + ' Stunden frei.';
            } else {
                satz = 'Abgeben kostet ' + euro.format(unterschied) + ' mehr. Dafür werden ' + menge(frei) + ' Stunden frei. Es lohnt sich, wenn Ihr Team in dieser Zeit mehr als ' + euro.format(unterschied / frei) + ' je Stunde zusätzlich erwirtschaftet.';
            }
            return {
                zahl: euro.format(selbst) + ' oder ' + euro.format(abgeben),
                werte: [selbst, abgeben],
                texte: [euro.format(selbst), euro.format(abgeben)],
                satz: satz,
                zusatz: grenze > 0
                    ? 'Die Grenze: Bis zu ' + menge(grenze) + ' eigene Stunden bleibt Abgeben rechnerisch günstiger.'
                    : 'Das Angebot allein liegt schon über den internen Kosten. Dann entscheidet, ob die freie Zeit mehr wert ist.'
            };
        }
    };

    function rechner(wurzel) {
        var rechnung = rechnungen[wurzel.getAttribute('data-hu-rechner')];
        var felder = alle(wurzel, '[data-feld]');
        var teil = function (name) { return wurzel.querySelector('[data-rechner="' + name + '"]'); };
        var balken = alle(wurzel, '.hu-rechner__balken span');
        var beispiel = wurzel.querySelector('[data-hu-beispiel]');
        beispiel.hidden = false;

        function zeigen() {
            var werte = {};
            var voll = felder.every(function (feld) {
                var wert = feld.valueAsNumber;
                werte[feld.getAttribute('data-feld')] = wert;
                return feld.validity.valid && isFinite(wert);
            });
            teil('voll').hidden = !voll;
            teil('leer').hidden = voll;
            if (!voll) return;

            var aus = rechnung(werte);
            var hoch = Math.max.apply(null, aus.werte) || 1;
            ['zahl', 'satz', 'zusatz'].forEach(function (name) { teil(name).textContent = aus[name]; });
            balken.forEach(function (el, i) {
                el.style.setProperty('--teil', String(aus.werte[i] / hoch));
                el.querySelector('em').textContent = aus.texte[i];
            });
        }

        wurzel.addEventListener('input', zeigen);
        beispiel.addEventListener('click', function () {
            felder.forEach(function (feld) { feld.value = feld.getAttribute('data-beispiel'); });
            zeigen();
        });
        zeigen();
    }

    /* ── Vorlagen ──────────────────────────────────────────── */

    // Woerter, die eine Taetigkeit beschreiben, wo ein Zustand stehen sollte.
    var taetigkeit = /\b(überarbeiten|verbessern|optimieren|anpassen|modernisieren|aufräumen|prüfen|verschönern)\b/i;

    function baukasten(wurzel) {
        var felder = alle(wurzel, '.hu-baukasten__feld');
        var texte = felder.map(function (feld) { return feld.querySelector('textarea'); });
        var stand = wurzel.querySelector('[data-baukasten="stand"]');
        var hinweis = wurzel.querySelector('.hu-werkzeug__hinweis');

        wurzel.classList.add('ist-aktiv');
        texte.forEach(function (el) { el.hidden = false; });
        wurzel.querySelector('.hu-werkzeug__ergebnis').hidden = false;

        function zeigen() {
            var fertig = 0;
            texte.forEach(function (el, i) {
                var text = el.value.trim();
                var rat = felder[i].querySelector('.hu-baukasten__hinweis');
                if (text) fertig += 1;
                felder[i].classList.toggle('ist-voll', !!text);
                var neu = text && el.hasAttribute('data-zustand') && taetigkeit.test(text)
                    ? 'Das klingt nach einer Tätigkeit. Was soll stimmen, wenn sie erledigt ist?'
                    : '';
                if (rat.textContent !== neu) rat.textContent = neu;
                el.style.height = 'auto';
                el.style.height = (el.scrollHeight + 2) + 'px';
            });
            stand.textContent = fertig + ' von ' + texte.length + ' Feldern ausgefüllt';
            wurzel.style.setProperty('--teil', String(fertig / texte.length));
        }

        wurzel.addEventListener('input', zeigen);
        wurzel.querySelector('[data-hu-beispiel]').addEventListener('click', function () {
            // Eigene Eingaben bleiben stehen.
            texte.forEach(function (el, i) {
                if (!el.value.trim()) el.value = felder[i].querySelector('.hu-baukasten__beispiel span').textContent;
            });
            zeigen();
        });
        wurzel.querySelector('[data-hu-leeren]').addEventListener('click', function () {
            texte.forEach(function (el) { el.value = ''; });
            zeigen();
            texte[0].focus();
        });
        wurzel.querySelector('[data-hu-kopieren]').addEventListener('click', function () {
            kopieren(felder.map(function (feld, i) {
                return feld.getAttribute('data-name') + '\n' + (texte[i].value.trim() || '(noch offen)');
            }).join('\n\n') + '\n', hinweis);
        });
        zeigen();
    }

    /* ── Start ─────────────────────────────────────────────── */

    function start() {
        alle(document, '[data-hu-finder]').forEach(finder);
        alle(document, '[data-hu-rechner]').forEach(rechner);
        alle(document, '[data-hu-baukasten]').forEach(baukasten);
    }

    function spaeter() {
        var figur = document.querySelector('[data-hu-film]');
        if (!figur) return;
        if ('requestIdleCallback' in window) {
            window.requestIdleCallback(function () { film(figur); }, { timeout: 2000 });
        } else {
            window.setTimeout(function () { film(figur); }, 300);
        }
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start);
    else start();
    if (document.readyState === 'complete') spaeter();
    else window.addEventListener('load', spaeter);
})();
