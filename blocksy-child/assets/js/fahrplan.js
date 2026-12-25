/* Fahrplan: Ablauf aller Anfrageformulare (Markup: inc/fahrplan.php).

   Eine Frage je Ansicht. Wer mit Maus oder Finger antwortet, faehrt sofort
   weiter; mit der Tastatur entscheidet der Knopf "Weiter", weil dort schon
   die Pfeiltaste eine Antwort waehlt. Jede Antwort steht danach an ihrem
   Halt der Strecke und laesst sich dort aendern. Die Zuruecktaste des
   Browsers geht eine Frage zurueck, die Adresse bleibt gleich.

   Nichts wird im Browser gespeichert. Gesendet wird einmal, ueber
   NexusCore.submitJson(). Erfolg nur bei HTTP 2xx und ok === true.

   window.HuFahrplan.mount(root, optionen):
     endpunkt  Adresse, sonst action des Formulars
     nutzlast  (werte, form) => Payload
     anpassen  (api) => void, nach jeder Aenderung (Schritte ein-/ausblenden)
     bleibt    (schritt, api) => true haelt die Weiterfahrt an
     fehler    { error_code: Feldname }
     danke     (daten, api) => { titel, text, frist, mail, nummer }
     meldet    (name, daten) => void, anonyme Zaehler
     mailtext  (payload) => string fuer den Notweg per E-Mail */
(function () {
  'use strict';

  var PAUSE = 170; // So lange bleibt die gewaehlte Antwort sichtbar markiert.
  var RUHE = 350;  // So lange nimmt eine neue Frage keinen Zeiger an (Doppelklick).
  var FREEMAIL = /^(gmail|googlemail|gmx|web|t-online|outlook|hotmail|live|icloud|me|yahoo|aol|freenet|mail|posteo|mailbox|proton|protonmail|arcor|online|vodafone|1und1)\./;
  var TIPPFEHLER = {
    'gmial.com': 'gmail.com', 'gmai.com': 'gmail.com', 'gmail.de': 'gmail.com', 'gamil.com': 'gmail.com', 'gmail.con': 'gmail.com', 'gmail.co': 'gmail.com',
    'gmx.d': 'gmx.de', 'gxm.de': 'gmx.de', 'gmx.ed': 'gmx.de', 'web.d': 'web.de', 'wbe.de': 'web.de', 'web.ed': 'web.de',
    't-online.d': 't-online.de', 'tonline.de': 't-online.de', 't-onlne.de': 't-online.de',
    'hotmial.com': 'hotmail.com', 'hotmai.com': 'hotmail.com', 'outlok.com': 'outlook.com', 'outlook.con': 'outlook.com', 'outloo.com': 'outlook.com',
    'iclod.com': 'icloud.com', 'icloud.con': 'icloud.com', 'yaho.de': 'yahoo.de', 'yahoo.con': 'yahoo.com'
  };
  var zaehler = 0;

  function alle(wurzel, auswahl) {
    return Array.prototype.slice.call(wurzel.querySelectorAll(auswahl));
  }

  function ruhig() {
    return !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
  }

  function emailOk(wert) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(wert);
  }

  function adresse(wert) {
    wert = wert.trim();
    return wert && !/^[a-z][a-z0-9+.-]*:/i.test(wert) ? 'https://' + wert.replace(/^\/+/, '') : wert;
  }

  function adresseOk(wert) {
    try {
      var url = new URL(adresse(wert));
      return /^https?:$/.test(url.protocol) && /\.[^.\s]{2,}$/.test(url.hostname);
    } catch (error) {
      return false;
    }
  }

  function mount(root, optionen) {
    var form = root && root.querySelector('[data-fp-form]');
    if (!form || root.hasAttribute('data-fp-bereit') || typeof window.fetch !== 'function') return null;
    optionen = optionen || {};

    var kennung = 'fp' + (zaehler += 1);
    var schritte = alle(form, '[data-fp-schritt]');
    var gleis = root.querySelector('[data-fp-gleis]');
    var gleisStand = gleis && gleis.querySelector('.fp-gleis__stand');
    var kapsel = gleis && gleis.querySelector('.fp-kapsel');
    var kapselPfad = kapsel && kapsel.querySelector('path');
    var ziel = root.querySelector('[data-fp-ziel]');
    var stand = root.querySelector('[data-fp-stand]');
    var weiter = form.querySelector('[data-fp-weiter]');
    var zurueck = form.querySelector('[data-fp-zurueck]');
    var senden = form.querySelector('[data-fp-senden]');
    var sendenText = senden.textContent;
    var panne = form.querySelector('[data-fp-panne]');
    var danke = root.querySelector('[data-fp-danke]');
    var pfadHaken = 'M5 12.5l4.5 4.5L19 7.5';
    var jetzt = 0;
    var basis = 0;      // Verlaufseintrag, mit dem das Formular geladen wurde.
    var zeiger = false; // Letzte Eingabe kam von Maus oder Finger.
    var gedrueckt = false;
    var uhr = 0;
    var ruheUhr = 0;
    var sendet = false;
    var fertig = false;
    var api = {};

    function aktive() {
      return schritte.filter(function (schritt) { return !schritt.hasAttribute('data-fp-aus'); });
    }

    function schluessel(schritt) {
      return schritt ? schritt.getAttribute('data-fp-schritt') : '';
    }

    function halt(name) {
      return gleis && gleis.querySelector('[data-fp-halt="' + name + '"]');
    }

    function sichtbar(knoten) {
      return !knoten.disabled && !knoten.closest('[hidden]:not([data-fp-schritt])');
    }

    function gewaehlt(schritt) {
      return alle(schritt, 'input[type="radio"]').filter(function (radio) { return radio.checked && sichtbar(radio); })[0] || null;
    }

    function meldet(name, daten) {
      if (!name || typeof optionen.meldet !== 'function') return;
      // Zaehlen darf das Formular nie blockieren.
      try { optionen.meldet(name, daten || {}); } catch (error) {}
    }

    /* ── Werte an der Strecke ─────────────────────────────────── */

    function wertVon(schritt) {
      // Stehen Textfeld und Auswahl in einem Schritt, kann der Text die Antwort sein.
      var radio = schritt.hasAttribute('data-fp-text-gilt') ? null : gewaehlt(schritt);
      var text = '';
      if (radio && !radio.hasAttribute('data-fp-offen')) {
        var titel = radio.closest('label').querySelector('[data-fp-titel]');
        return titel ? titel.textContent : radio.value;
      }
      var haekchen = alle(schritt, '[data-fp-gruppe] input[type="checkbox"]').filter(function (box) { return box.checked && sichtbar(box); });
      if (haekchen.length) {
        return haekchen.map(function (box) { return box.closest('label').querySelector('[data-fp-titel]').textContent; }).join(', ');
      }
      var feld = alle(schritt, '[data-fp-zeige], textarea').filter(sichtbar)[0];
      if (feld) text = (feld.value || '').trim().replace(/^https?:\/\/(www\.)?/, '').replace(/\/$/, '');
      if (radio && !text) return 'In eigenen Worten';
      return text.length > 60 ? text.slice(0, 57).replace(/\s+\S*$/, '') + ' …' : text;
    }

    function strecke() {
      var liste = aktive();
      schritte.forEach(function (schritt) {
        var eintrag = halt(schluessel(schritt));
        if (!eintrag) return;
        var stelle = liste.indexOf(schritt);
        // Beim Senden sind die Felder gesperrt, danach ist das Formular weg: Die Antworten bleiben stehen.
        var wert = fertig || sendet ? eintrag.querySelector('[data-fp-wert]').textContent : wertVon(schritt);
        var hier = !fertig && stelle === jetzt;
        eintrag.hidden = stelle < 0;
        eintrag.classList.toggle('ist-hier', hier);
        eintrag.classList.toggle('ist-da', fertig || (stelle >= 0 && stelle < jetzt));
        eintrag.querySelector('[data-fp-wert]').textContent = wert;
        var knopf = eintrag.querySelector('[data-fp-zu]');
        knopf.disabled = fertig || sendet || stelle < 0 || stelle >= jetzt;
        knopf.setAttribute('aria-label', eintrag.querySelector('.fp-halt__name').textContent + (wert ? ': ' + wert : '') + (knopf.disabled ? '' : ', ändern'));
        if (hier) eintrag.setAttribute('aria-current', 'step');
        else eintrag.removeAttribute('aria-current');
      });
      if (stand) stand.textContent = fertig ? 'Angekommen' : liste.length > 1 ? 'Frage ' + (jetzt + 1) + ' von ' + liste.length : '';
      ziel.classList.toggle('ist-hier', fertig);
      fahren();
    }

    // Kapsel und gefuellte Strecke auf den aktuellen Halt setzen. Gemessen,
    // weil die Strecke am Schreibtisch senkrecht und am Handy waagerecht liegt.
    function fahren() {
      if (!gleis) return;
      var punkte = alle(gleis, '.fp-halt').filter(function (eintrag) { return !eintrag.hidden; });
      var am = fertig ? ziel : halt(schluessel(aktive()[jetzt])) || punkte[0];
      var rahmen = gleis.getBoundingClientRect();
      if (!rahmen.width || !am) return;
      function mitte(eintrag) {
        var r = eintrag.querySelector('.fp-halt__punkt').getBoundingClientRect();
        return { x: r.left + r.width / 2 - rahmen.left, y: r.top + r.height / 2 - rahmen.top };
      }
      var a = mitte(punkte[0]);
      var b = mitte(ziel);
      var p = mitte(am);
      var laenge = Math.max(1, Math.hypot(b.x - a.x, b.y - a.y));
      gleis.style.setProperty('--ax', a.x + 'px');
      gleis.style.setProperty('--ay', a.y + 'px');
      gleis.style.setProperty('--laenge', laenge + 'px');
      gleis.style.setProperty('--anteil', (Math.hypot(p.x - a.x, p.y - a.y) / laenge).toFixed(4));
      kapsel.style.setProperty('--x', p.x + 'px');
      kapsel.style.setProperty('--y', p.y + 'px');
      var pfad = fertig ? pfadHaken : am.getAttribute('data-fp-pfad') || '';
      if (kapselPfad.getAttribute('d') !== pfad) {
        kapselPfad.setAttribute('d', pfad);
        if (!ruhig() && kapselPfad.animate) {
          kapselPfad.animate([{ strokeDashoffset: 1 }, { strokeDashoffset: 0 }], { duration: 420, delay: 260, easing: 'ease-out', fill: 'backwards' });
        }
      }
    }

    // Die Antwort fliegt an ihren Halt. Nur wo die Strecke Text zeigt.
    function flug(schritt) {
      var radio = gewaehlt(schritt);
      var titel = radio && radio.closest('label').querySelector('[data-fp-titel]');
      var eintrag = halt(schluessel(schritt));
      var wert = eintrag && eintrag.querySelector('[data-fp-wert]');
      if (!titel || !wert || ruhig() || !titel.animate || !wert.offsetParent) return null;
      if (window.getComputedStyle(wert.parentNode).position === 'absolute') return null; // Am Handy ist der Wert nur zum Vorlesen da.
      var von = titel.getBoundingClientRect();
      return function () {
        var nach = wert.getBoundingClientRect();
        if (!nach.width) return;
        var kopie = document.createElement('span');
        kopie.className = 'fp-flug';
        kopie.setAttribute('aria-hidden', 'true');
        kopie.textContent = titel.textContent;
        kopie.style.left = nach.left + 'px';
        kopie.style.top = nach.top + 'px';
        root.appendChild(kopie);
        wert.style.opacity = '0';
        var lauf = kopie.animate([
          { transform: 'translate(' + (von.left - nach.left) + 'px,' + (von.top - nach.top) + 'px)', opacity: .9 },
          { transform: 'none', opacity: 1 }
        ], { duration: 460, easing: 'cubic-bezier(0.22, 1, 0.36, 1)' });
        lauf.onfinish = lauf.oncancel = function () {
          wert.style.opacity = '';
          kopie.remove();
        };
      };
    }

    /* ── Schritte ─────────────────────────────────────────────── */

    function knoepfe() {
      var liste = aktive();
      var schritt = liste[jetzt];
      var letzter = jetzt === liste.length - 1;
      var radio = gewaehlt(schritt);
      var hatWahl = alle(schritt, 'input[type="radio"]').some(sichtbar);
      var angehalten = !!(radio && typeof optionen.bleibt === 'function' && optionen.bleibt(schritt, api));
      zurueck.hidden = jetzt === 0;
      senden.hidden = !letzter;
      weiter.hidden = letzter || angehalten || (hatWahl && !radio);
    }

    function aktualisieren() {
      if (typeof optionen.anpassen === 'function') optionen.anpassen(api);
      knoepfe();
      strecke();
    }

    function zeige(nummer, lage) {
      lage = lage || {};
      window.clearTimeout(uhr);
      var liste = aktive();
      nummer = Math.max(0, Math.min(nummer, liste.length - 1));
      var richtung = nummer < jetzt ? -1 : 1;
      var fliegt = lage.flug ? flug(liste[jetzt]) : null;
      jetzt = nummer;
      if (typeof optionen.anpassen === 'function') optionen.anpassen(api);
      schritte.forEach(function (schritt) {
        var an = schritt === liste[jetzt];
        schritt.hidden = !an;
        schritt.classList.remove('fp-ein');
        if (an && !lage.still) {
          schritt.style.setProperty('--richtung', richtung);
          void schritt.offsetWidth; // Startet die Einblendung neu.
          schritt.classList.add('fp-ein');
        }
      });
      panne.hidden = true;
      knoepfe();
      strecke();
      if (fliegt) fliegt();
      if (!lage.still) {
        ruhe();
        meldet(liste[jetzt].getAttribute('data-fp-meldet'));
        insBild();
        var frage = alle(liste[jetzt], '.fp-frage').filter(sichtbar)[0];
        if (frage) frage.focus({ preventScroll: true });
      }
    }

    // Ein Doppelklick traefe sonst die Antwort, die gerade an derselben Stelle erscheint.
    function ruhe() {
      window.clearTimeout(ruheUhr);
      form.style.pointerEvents = 'none';
      ruheUhr = window.setTimeout(function () { form.style.pointerEvents = ''; }, RUHE);
    }

    // Nur rollen, wenn der Kopf der Karte nicht frei unter der Leiste steht.
    function insBild() {
      var oben = root.getBoundingClientRect().top;
      if (oben < (parseFloat(window.getComputedStyle(root).scrollMarginTop) || 0) - 1 || oben > window.innerHeight * .6) root.scrollIntoView({ block: 'start', behavior: 'instant' });
    }

    function verlauf(nummer) {
      try {
        window.history.scrollRestoration = 'manual';
        window.history.pushState({ fahrplan: kennung, halt: nummer }, '');
      } catch (error) {}
    }

    function vor(mitFlug) {
      var liste = aktive();
      if (!pruefe(liste[jetzt]) || jetzt >= liste.length - 1) return;
      verlauf(jetzt + 1);
      zeige(jetzt + 1, { flug: mitFlug });
    }

    // Rueckwaerts ueber den Verlauf, damit Knopf und Zuruecktaste dasselbe tun.
    function hin(nummer) {
      var hier = window.history.state;
      if (nummer >= basis && nummer < jetzt && hier && hier.fahrplan === kennung && hier.halt === jetzt) {
        window.history.go(nummer - jetzt);
      } else {
        zeige(nummer);
      }
    }

    window.addEventListener('popstate', function (ereignis) {
      if (fertig || sendet) return;
      var ort = ereignis.state;
      if (ort && ort.fahrplan === kennung && ort.halt !== jetzt) zeige(ort.halt);
    });

    /* ── Pruefen ──────────────────────────────────────────────── */

    function fehlerzeile(feld) {
      var rahmen = feld.closest('[data-fp-feld], [data-fp-gruppe]');
      return rahmen && rahmen.querySelector('[data-fp-fehler]');
    }

    function zeigeFehler(feld, text) {
      var zeile = fehlerzeile(feld);
      feld.setAttribute('aria-invalid', 'true');
      if (zeile) {
        zeile.textContent = text;
        zeile.hidden = false;
      }
    }

    function loescheFehler(feld) {
      var rahmen = feld.closest('[data-fp-feld], [data-fp-gruppe]');
      if (!rahmen) return;
      alle(rahmen, '[aria-invalid]').forEach(function (knoten) { knoten.removeAttribute('aria-invalid'); });
      var zeile = rahmen.querySelector('[data-fp-fehler]');
      if (zeile) {
        zeile.hidden = true;
        zeile.textContent = '';
      }
    }

    // Prueft einen Schritt und gibt das erste fehlerhafte Feld zurueck.
    function finde(schritt) {
      var erstes = null;
      function falsch(feld, text) {
        zeigeFehler(feld, text);
        erstes = erstes || feld;
      }
      alle(schritt, '[data-fp-gruppe]').forEach(function (gruppe) {
        var radios = alle(gruppe, 'input[type="radio"]');
        if (gruppe.hidden || !radios.length) return; // Haekchen sind immer freiwillig.
        loescheFehler(radios[0]);
        if (!radios.some(function (radio) { return radio.checked; })) falsch(radios[0], gruppe.getAttribute('data-fp-fehlt'));
      });
      alle(schritt, '[data-fp-feld] input, [data-fp-feld] textarea, [data-fp-feld] select').filter(sichtbar).forEach(function (feld) {
        if (feld.type === 'radio') return;
        loescheFehler(feld);
        var wert = feld.type === 'checkbox' ? (feld.checked ? '1' : '') : feld.value.trim();
        var fehlt = feld.getAttribute('data-fp-fehlt') || 'Bitte ausfüllen.';
        if (feld.required && !wert) falsch(feld, fehlt);
        // Der Browser erkennt auch Umlaute und Kommas, die der Server sonst entfernen wuerde.
        else if (feld.type === 'email' && wert && (!emailOk(wert) || (feld.validity && feld.validity.typeMismatch))) falsch(feld, 'Bitte eine gültige E-Mail-Adresse angeben.');
        else if (feld.type === 'url' && wert && !adresseOk(wert)) falsch(feld, 'Bitte die Adresse prüfen, zum Beispiel ihre-firma.de.');
        else if (feld.pattern && wert && !new RegExp('^(?:' + feld.pattern + ')$').test(wert)) falsch(feld, fehlt);
        else if (feld.required && feld.minLength > 0 && wert.length < feld.minLength) falsch(feld, 'Bitte etwas ausführlicher, mindestens ' + feld.minLength + ' Zeichen.');
      });
      return erstes;
    }

    function pruefe(schritt) {
      var feld = finde(schritt);
      if (!feld) return true;
      meldet('form_validation_error', { schritt: schluessel(schritt) });
      feld.focus();
      return false;
    }

    /* ── Kleine Hilfen beim Tippen ────────────────────────────── */

    function tipp(feld, text, tun) {
      var ort = feld && feld.closest('[data-fp-feld]').querySelector('[data-fp-tipp]');
      if (!ort) return;
      ort.replaceChildren();
      ort.hidden = !text;
      if (!text) return;
      var knopf = document.createElement('button');
      knopf.type = 'button';
      knopf.textContent = text;
      knopf.addEventListener('click', function () {
        ort.hidden = true;
        tun();
        feld.focus();
        strecke();
      });
      ort.appendChild(knopf);
    }

    function pruefeMail(feld) {
      var wert = feld.value.trim();
      var teile = wert.toLowerCase().split('@');
      var web = form.elements.namedItem('website_url');
      tipp(feld, '');
      if (teile.length !== 2 || !teile[0]) return;
      if (TIPPFEHLER[teile[1]]) {
        var besser = wert.slice(0, wert.indexOf('@') + 1) + TIPPFEHLER[teile[1]];
        tipp(feld, 'Tippfehler? ' + besser + ' übernehmen', function () { feld.value = besser; });
        return;
      }
      if (web && !web.value.trim() && sichtbar(web) && emailOk(wert)) {
        tipp(web, FREEMAIL.test(teile[1]) ? '' : teile[1] + ' übernehmen', function () { web.value = 'https://' + teile[1]; });
      }
    }

    // Hinweise verschieben, was darunter steht. Verlaesst jemand das Feld mit
    // einem Klick auf Haekchen oder Knopf, kommen sie deshalb erst danach:
    // sonst rutscht das Ziel unter dem Zeiger weg und der Klick geht verloren.
    function nachKlick(tun) {
      function spaeter() { window.setTimeout(function () { if (!sendet && !fertig) tun(); }, 80); }
      if (gedrueckt) window.addEventListener('pointerup', spaeter, { once: true });
      else spaeter();
    }

    /* ── Senden ───────────────────────────────────────────────── */

    function werte() {
      var daten = {};
      new window.FormData(form).forEach(function (wert, name) {
        daten[name] = typeof wert === 'string' ? wert.trim() : wert;
      });
      return daten;
    }

    function zeigePanne(text, payload) {
      var mail = panne.querySelector('[data-fp-panne-mail]');
      panne.querySelector('[data-fp-panne-text]').textContent = text;
      if (mail && payload && typeof optionen.mailtext === 'function') {
        mail.href = mail.href.split('?')[0] + '?subject=' + encodeURIComponent('Anfrage über die Website') + '&body=' + encodeURIComponent(optionen.mailtext(payload).slice(0, 1500));
      }
      panne.hidden = false;
      panne.focus();
    }

    function ankommen(daten) {
      var text = (typeof optionen.danke === 'function' && optionen.danke(daten, api)) || {};
      fertig = true;
      form.hidden = true;
      root.classList.add('ist-angekommen');
      if (text.titel) danke.querySelector('[data-fp-danke-titel]').textContent = text.titel;
      if (text.text) danke.querySelector('[data-fp-danke-text]').textContent = text.text;
      ['frist', 'mail', 'nummer'].forEach(function (name) {
        var zeile = danke.querySelector('[data-fp-zeile="' + name + '"]');
        if (!zeile || !text[name]) return;
        zeile.querySelector('dd').textContent = text[name];
        zeile.hidden = false;
      });
      danke.hidden = false;
      danke.classList.add('is-success', 'fp-ein');
      strecke();
      insBild();
      danke.querySelector('[data-fp-danke-titel]').focus({ preventScroll: true });
      // Die Zuruecktaste verlaesst danach die Seite, statt leere Fragen zu zeigen.
      // Die Tiefe steht im Verlauf: Waehrend des Sendens kann jemand zurueckgegangen sein.
      var hier = window.history.state;
      if (hier && hier.fahrplan === kennung && hier.halt > basis) window.history.go(basis - hier.halt);
    }

    function abschicken() {
      var liste = aktive();
      var feld = null;
      for (var i = 0; i < liste.length && !feld; i += 1) {
        feld = finde(liste[i]);
        if (feld && i !== jetzt) zeige(i);
      }
      if (feld) {
        meldet('form_validation_error', { schritt: schluessel(liste[jetzt]) });
        feld.focus();
        return;
      }

      alle(form, 'input[type="url"]').forEach(function (url) { url.value = adresse(url.value); });
      var payload = werte();
      if (typeof optionen.nutzlast === 'function') payload = optionen.nutzlast(payload, form, api);
      sendet = true;
      panne.hidden = true;
      var frei = window.NexusCore.lockForm(form);
      root.classList.add('ist-unterwegs');
      senden.textContent = 'Wird gesendet …';
      strecke();
      meldet('form_submit_attempt');

      window.NexusCore.submitJson(optionen.endpunkt || form.getAttribute('action'), {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(payload)
      }).then(function (antwort) {
        if (antwort.ok && antwort.data.ok === true) return antwort.data;
        var daten = antwort.data || {};
        var fehler = new Error(daten.error || daten.message || 'Die Anfrage konnte gerade nicht gesendet werden. Bitte noch einmal versuchen.');
        fehler.feld = (daten.error_details && daten.error_details.field) || (optionen.fehler || {})[daten.error_code] || '';
        throw fehler;
      }).then(function (daten) {
        // Vor dem Aufraeumen melden: Eine angenommene Anfrage darf nicht als
        // Fehler zaehlen, falls danach etwas wirft.
        meldet('form_submitted', daten);
        loesen(frei);
        ankommen(daten);
      }).catch(function (fehler) {
        if (fertig) return;
        meldet('form_submit_error', { feld: fehler.feld || '' });
        loesen(frei);
        var feldname = fehler.feld && alle(form, '[name="' + fehler.feld + '"]').filter(function (knoten) { return knoten.type !== 'hidden' && !knoten.disabled; })[0];
        if (!feldname) {
          zeigePanne(fehler.message, payload);
          return;
        }
        var ort = aktive().indexOf(feldname.closest('[data-fp-schritt]'));
        if (ort >= 0 && ort !== jetzt) zeige(ort);
        zeigeFehler(feldname, fehler.message);
        feldname.focus();
      });
    }

    function loesen(frei) {
      frei();
      sendet = false;
      root.classList.remove('ist-unterwegs');
      senden.textContent = sendenText;
      strecke();
    }

    /* ── Eingaben ─────────────────────────────────────────────── */

    root.addEventListener('pointerdown', function () { zeiger = true; });
    root.addEventListener('keydown', function () { zeiger = false; });
    window.addEventListener('pointerdown', function () { gedrueckt = true; }, true);
    ['pointerup', 'pointercancel'].forEach(function (name) {
      window.addEventListener(name, function () { gedrueckt = false; }, true);
    });

    form.addEventListener('click', function (ereignis) {
      var radio = ereignis.target;
      if (radio.type !== 'radio' || sendet) return;
      loescheFehler(radio);
      aktualisieren();
      var schritt = aktive()[jetzt];
      if (!schritt || !schritt.contains(radio)) return;
      // Haelt ein Rat die Fahrt an, muss man ihn sehen: Er steht unter den Antworten.
      var rat = alle(schritt, '[data-fp-rat]').filter(sichtbar)[0];
      if (rat) rat.scrollIntoView({ block: 'nearest', behavior: ruhig() ? 'auto' : 'smooth' });
      if (!zeiger) return;
      if (radio.hasAttribute('data-fp-offen')) {
        var text = alle(schritt, 'textarea').filter(sichtbar)[0];
        if (text) text.focus();
        return;
      }
      if (schritt.hasAttribute('data-fp-bleibt') || (typeof optionen.bleibt === 'function' && optionen.bleibt(schritt, api)) || jetzt === aktive().length - 1) return;
      window.clearTimeout(uhr);
      uhr = window.setTimeout(function () { vor(true); }, ruhig() ? 0 : PAUSE);
    });

    form.addEventListener('input', function (ereignis) {
      loescheFehler(ereignis.target);
      if (ereignis.target.type !== 'radio') strecke();
    });

    form.addEventListener('change', function (ereignis) {
      var feld = ereignis.target;
      if (feld.type === 'radio') aktualisieren();
      if (feld.type === 'checkbox') strecke();
      if (feld.type === 'email') nachKlick(function () { pruefeMail(feld); });
      if (feld.type === 'url' && feld.value.trim()) {
        feld.value = adresse(feld.value);
        nachKlick(function () { tipp(feld, ''); });
        strecke();
      }
    });

    weiter.addEventListener('click', function () { if (!sendet) vor(false); });
    zurueck.addEventListener('click', function () { if (!sendet && jetzt > 0) hin(jetzt - 1); });
    if (gleis) {
      gleis.addEventListener('click', function (ereignis) {
        var knopf = ereignis.target.closest('[data-fp-zu]');
        if (!knopf || knopf.disabled || sendet) return;
        var nummer = aktive().map(schluessel).indexOf(knopf.getAttribute('data-fp-zu'));
        if (nummer >= 0) hin(nummer);
      });
    }

    form.addEventListener('submit', function (ereignis) {
      ereignis.preventDefault();
      if (sendet || fertig) return;
      if (jetzt < aktive().length - 1) vor(false);
      else abschicken();
    });

    api.root = root;
    api.form = form;
    api.schritt = function (name) { return form.querySelector('[data-fp-schritt="' + name + '"]'); };
    api.schalte = function (name, an) {
      var schritt = api.schritt(name);
      if (schritt) schritt.toggleAttribute('data-fp-aus', !an);
    };
    // Blendet in einem Schritt den Teil zum Schluessel ein (data-fp-fuer).
    api.fuer = function (schritt, name) {
      alle(schritt, '[data-fp-fuer]').forEach(function (teil) {
        var an = teil.getAttribute('data-fp-fuer') === name;
        teil.hidden = !an;
        alle(teil, 'input').forEach(function (feld) { feld.disabled = !an; });
      });
    };
    api.wert = function (name) {
      var feld = alle(form, '[name="' + name + '"]').filter(function (knoten) {
        return !knoten.disabled && (knoten.type !== 'radio' || knoten.checked);
      })[0];
      return feld ? feld.value : '';
    };
    api.vor = function () { vor(false); };
    // still: ohne Einblendung, Zaehler, Rollen und Fokus.
    api.zu = function (name, still) {
      var nummer = aktive().map(schluessel).indexOf(name);
      if (fertig || sendet || nummer < 0 || nummer === jetzt) return;
      if (nummer > jetzt) {
        verlauf(nummer);
        zeige(nummer, { still: still });
      } else hin(nummer);
    };
    api.sendenText = function (text) {
      sendenText = text;
      if (!sendet) senden.textContent = text;
    };
    api.aktualisieren = aktualisieren;

    root.setAttribute('data-fp-bereit', '');
    if (typeof optionen.anpassen === 'function') optionen.anpassen(api);
    basis = Math.max(0, aktive().map(schluessel).indexOf(root.getAttribute('data-fp-start') || ''));
    try {
      window.history.replaceState(Object.assign({}, window.history.state, { fahrplan: kennung, halt: basis }), '');
    } catch (error) {}
    zeige(basis, { still: true });
    meldet(aktive()[jetzt].getAttribute('data-fp-meldet'));
    if (window.ResizeObserver && gleis) new window.ResizeObserver(fahren).observe(gleis);
    window.requestAnimationFrame(function () { root.classList.add('ist-bereit'); });
    return api;
  }

  /* Herkunft fuer alle Formulare: Parameter dieser Seite zuerst, dann was
     NexusCore kennt. Ohne Einwilligung ist das nur diese Seite und ihre
     Vorseite. utm_source behaelt den Transportnamen ads_source. */
  function herkunft(payload) {
    var karte = {
      utm_source: 'ads_source', ads_source: 'ads_source', keyword: 'ads_keyword', ads_keyword: 'ads_keyword',
      utm_medium: 'utm_medium', utm_campaign: 'utm_campaign', gclid: 'gclid', matchtype: 'matchtype'
    };
    var url = new URLSearchParams(window.location.search);
    var core = window.NexusCore || {};
    var seite = typeof core.getLeadAttributionPayload === 'function' ? core.getLeadAttributionPayload() : {};
    var kampagne = typeof core.getCampaignContext === 'function' ? core.getCampaignContext() : {};
    Object.keys(karte).forEach(function (name) { if (url.get(name)) payload[karte[name]] = url.get(name); });
    ['landing_page_url', 'entry_page_url', 'previous_internal_url', 'referrer_url'].forEach(function (name) {
      if (seite[name]) payload[name] = seite[name];
    });
    if (kampagne.entry_referrer_url) payload.referrer_url = kampagne.entry_referrer_url;
    [['ads_source', seite], ['ads_keyword', seite], ['utm_medium', kampagne], ['utm_campaign', kampagne]].forEach(function (paar) {
      if (!payload[paar[0]] && paar[1][paar[0]]) payload[paar[0]] = paar[1][paar[0]];
    });
    return payload;
  }

  window.HuFahrplan = { mount: mount, herkunft: herkunft };
}());
