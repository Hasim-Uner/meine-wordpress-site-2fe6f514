/* Die Anfrage-Website. Progressive enhancement; no cookies or stored visitor state. */
(function () {
    'use strict';
    var root = document.querySelector('[data-website-product]');
    if (!root) return;
    var $ = function (selector) { return root.querySelector(selector); };
    var $$ = function (selector) { return Array.prototype.slice.call(root.querySelectorAll(selector)); };
    var rules;
    try { rules = JSON.parse(root.dataset.websiteRules); } catch (error) { return; }
    if (!rules || !rules.prices || !Number.isFinite(rules.prices.relaunch_per_page) || !rules.days || !Number.isFinite(rules.max_pages) || !Object.values(rules.prices).concat(Object.values(rules.days)).every(Number.isFinite)) return;
    var base = rules.prices.base, trackingPrice = rules.prices.tracking, max = rules.max_pages;
    var factors = rules.days;
    var state = { utility: 0, standard: 1, sales: 1, art: 'neubau', texte: false, tracking: false, design: 'basis', designLayouts: 1, crm: false, dashboard: false };
    var media = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : { matches: true };
    var eur = function (number) { return number.toLocaleString('de-DE') + '\u00a0€'; };
    var days = function (number) { return number.toLocaleString('de-DE') + (number === 1 ? ' Werktag' : ' Werktage'); };
    var totalPages = function (selection) { var config = selection || state; return 1 + config.utility + config.standard + config.sales; };
    function scopeLabel(selection) {
        var config = selection || state, pages = totalPages(config);
        var parts = [pages + (pages === 1 ? ' Seite' : ' Seiten'), config.art === 'relaunch' ? 'Relaunch' : 'Neubau'];
        if (config.sales) parts.push('davon ' + config.sales + (config.sales === 1 ? ' Leistungsseite' : ' Leistungsseiten'));
        return parts.join(' · ');
    }
    function relaunchPrice(kind, pages) {
        return kind === 'relaunch' ? pages * rules.prices.relaunch_per_page : 0;
    }
    function prospectiveTextPrice(selection) {
        var config = selection || state;
        return rules.prices.copy_base
            + config.utility * rules.prices.copy_utility
            + config.standard * rules.prices.copy_standard
            + config.sales * rules.prices.copy_sales;
    }
    // UI and WebMCP share the same formula and PHP-rendered canonical factors.
    function quote(selection) {
        var config = selection || state;
        var components = {
            implementation: factors.base_implementation
                + config.utility * factors.page_utility
                + config.standard * factors.page_standard
                + config.sales * factors.page_sales,
            texts: config.texte ? factors.copy_base
                + config.utility * factors.copy_utility
                + config.standard * factors.copy_standard
                + config.sales * factors.copy_sales : 0,
            design: config.design === 'neu' ? factors.design_first + (config.designLayouts - 1) * factors.design_extra_layout : 0,
            tracking: config.tracking ? factors.tracking : 0,
            relaunch: config.art === 'relaunch' ? factors.relaunch : 0,
            crm: config.crm ? factors.crm : 0
        };
        var pagePrice = config.utility * rules.prices.page_utility
            + config.standard * rules.prices.page_standard
            + config.sales * rules.prices.page_sales;
        var relaunch = relaunchPrice(config.art, totalPages(config));
        var textPrice = config.texte ? prospectiveTextPrice(config) : 0;
        var designPrice = config.design === 'neu' ? rules.prices.design_first + (config.designLayouts - 1) * rules.prices.design_extra : 0;
        return {
            components: components,
            days: Math.ceil(Object.values(components).reduce(function (a, b) { return a + b; }, 0)),
            pagePrice: pagePrice,
            relaunchPrice: relaunch,
            textPrice: textPrice,
            designPrice: designPrice,
            price: base + pagePrice + relaunch + textPrice + (config.tracking ? trackingPrice : 0) + designPrice + (config.crm ? rules.prices.crm : 0)
        };
    }
    var link = new URL($('[data-website-cta]').href, window.location.href);
    function inquiryLink(config) {
        var target = new URL(link.href);
        target.searchParams.set('seiten', totalPages(config));
        target.searchParams.set('art', config.art);
        target.searchParams.set('kurz', config.utility);
        target.searchParams.set('standard', config.standard);
        target.searchParams.set('leistung', config.sales);
        target.searchParams.set('texte', config.texte ? '1' : '0');
        ['tracking', 'crm', 'dashboard'].forEach(function (key) { if (config[key]) target.searchParams.set(key, '1'); else target.searchParams.delete(key); });
        if (config.design !== 'basis') target.searchParams.set('design', config.design); else target.searchParams.delete('design');
        if (config.design === 'neu') { target.searchParams.set('screendesign', '1'); target.searchParams.set('design_layouts', config.designLayouts); }
        else { target.searchParams.delete('screendesign'); target.searchParams.delete('design_layouts'); }
        return target.href;
    }
    function createEl(tag, className, text) {
        var node = document.createElement(tag);
        if (className) node.className = className;
        if (typeof text === 'string') node.textContent = text;
        return node;
    }
    function updateBauplan(pages) {
        var countNode = $('#bauplan-count');
        var seitenWrap = $('#bauplan-seiten');
        var moduleWrap = $('#bauplan-module');
        if (!seitenWrap || !moduleWrap) return;
        if (countNode) countNode.textContent = pages + (pages === 1 ? ' Seite' : ' Seiten');
        var tiles = [createEl('span', 'aw-bp-tile aw-bp-tile--basis', '01 Hauptseite')];
        for (var s = 1; s <= state.sales; s++) tiles.push(createEl('span', 'aw-bp-tile aw-bp-tile--leistung', 'Leistung ' + s));
        for (var p = 1; p <= state.standard; p++) tiles.push(createEl('span', 'aw-bp-tile aw-bp-tile--standard', 'Seite ' + p));
        for (var u = 1; u <= state.utility; u++) tiles.push(createEl('span', 'aw-bp-tile aw-bp-tile--standard', 'Kurzseite ' + u));
        seitenWrap.replaceChildren.apply(seitenWrap, tiles);

        var mods = [
            createEl('span', 'aw-bp-mod is-inkl', 'SEO'),
            createEl('span', 'aw-bp-mod is-inkl', 'Anfrage'),
            createEl('span', 'aw-bp-mod is-inkl', 'Cockpit')
        ];
        if (state.art === 'relaunch') mods.push(createEl('span', 'aw-bp-mod is-aktiv', 'Relaunch-Redirects'));
        if (state.texte) mods.push(createEl('span', 'aw-bp-mod is-aktiv', 'Texte'));
        if (state.design === 'neu') mods.push(createEl('span', 'aw-bp-mod is-aktiv', 'Screendesign (' + state.designLayouts + ')'));
        else if (state.design === 'vorhanden') mods.push(createEl('span', 'aw-bp-mod is-aktiv', 'Eig. Design'));
        if (state.tracking) mods.push(createEl('span', 'aw-bp-mod is-aktiv', 'Tracking'));
        if (state.crm) mods.push(createEl('span', 'aw-bp-mod is-aktiv', 'CRM'));
        if (state.dashboard) mods.push(createEl('span', 'aw-bp-mod is-aktiv', 'Dashboard'));
        moduleWrap.replaceChildren.apply(moduleWrap, mods);
    }
    function timeline(result) {
        var parts = result.components;
        var duration = (state.dashboard ? 'Mindestens ' : '') + days(result.days);
        var prepDays = parts.texts + parts.design;
        var buildDays = parts.implementation + parts.tracking + parts.relaunch + parts.crm;
        var buildWeight = Math.max(1.2, Math.min(3.2, result.days / 2.2));
        var phases = [
            { name: 'Briefing & Material', label: 'Vor dem Start', weight: 1 },
            { name: 'Umsetzung & Prüfung', label: duration, weight: buildWeight },
            { name: 'Freigabe & Livegang', label: 'danach', className: 'ende', weight: 1 }
        ];
        $('#bahn').replaceChildren();
        phases.forEach(function (phase) {
            var box = document.createElement('div'), label = document.createElement('span'), title = document.createElement('b');
            box.className = 'phase ' + (phase.className || ''); label.className = 'mono';
            box.style.setProperty('--w', phase.weight.toFixed(2));
            label.textContent = phase.label; title.textContent = phase.name;
            box.append(label, title); $('#bahn').append(box);
        });
        var zbVor = $('#zb-vor'), zbBau = $('#zb-bau');
        if (zbVor && zbBau) {
            zbVor.hidden = prepDays <= 0;
            zbVor.style.setProperty('--aw-seg', prepDays.toFixed(2));
            zbBau.style.setProperty('--aw-seg', Math.max(0.5, buildDays).toFixed(2));
        }
        $('#zeit-gesamt').textContent = duration + ' geplant';
        $('#zeit-umfang').textContent = 'Ihr Umfang: ' + scopeLabel();
        $('#bauzeit').textContent = duration;
        $('#hero-bauzeit').textContent = 'Konfigurator-Auswahl (' + totalPages(state) + (totalPages(state) === 1 ? ' Seite' : ' Seiten') + '): ' + (state.dashboard ? 'mindestens ' : '') + days(result.days) + ' geplant.';
        $('#dauer-label').textContent = state.dashboard ? 'Produktionszeit ohne Dashboard' : 'Produktionszeit';
        $('#zeit-aufteilung').textContent = 'Vorbereitung ' + days(parts.texts + parts.design) + ' · Umsetzung ' + days(parts.implementation + parts.tracking + parts.relaunch + parts.crm);
        $('#zeit-hinweis').textContent = 'Planung bis zum geprüften Abnahmestand. Ihre Freigabezeiten und der Starttermin kommen separat dazu.' + (state.dashboard ? ' Dashboard-Aufwand ist noch nicht enthalten.' : '') + (state.crm ? ' CRM-Standardumfang nach Systemprüfung bestätigen.' : '') + (state.design === 'vorhanden' ? ' Vorlagen vor Beauftragung prüfen.' : '');
        ['implementation', 'texts', 'design', 'tracking', 'relaunch', 'crm'].forEach(function (key) {
            $('#tage-' + key).textContent = days(parts[key]);
            if (key !== 'implementation') $('#zeit-' + (key === 'texts' ? 'texte' : key)).hidden = !parts[key];
        });
        $('#zeit-dashboard').hidden = !state.dashboard;
    }
    var selectionAnimations = new Map(), announcement, lastNumericPrice = null, deltaTimer;
    function confirmChange(element) {
        if (selectionAnimations.has(element)) selectionAnimations.get(element).cancel();
        if (media.matches || !element.animate) return;
        var style = getComputedStyle(root);
        var motion = element.animate([{ opacity: .7, transform: 'translateY(4px)' }, { opacity: 1, transform: 'translateY(0)' }], {
            duration: parseFloat(style.getPropertyValue('--t-norm')) || 200,
            easing: style.getPropertyValue('--ease-aus').trim() || 'ease-out'
        });
        selectionAnimations.set(element, motion);
        motion.finished.then(function () { if (selectionAnimations.get(element) === motion) selectionAnimations.delete(element); }, function () {});
    }
    function calculate() {
        var previousPrice = $('#gesamt').textContent, detailsWereHidden = $('#design-details').hidden;
        var pages = totalPages();
        state.designLayouts = Math.min(pages, Math.max(1, state.designLayouts));
        var layoutSelect = $('#design-layouts');
        if (layoutSelect.options.length !== pages) {
            layoutSelect.replaceChildren();
            for (var n = 1; n <= pages; n++) {
                var option = document.createElement('option'); option.value = n; option.textContent = n + (n === 1 ? ' Layout' : ' Layouts'); layoutSelect.append(option);
            }
        }
        layoutSelect.value = state.designLayouts;
        var result = quote(), newDesign = state.design === 'neu', total = result.price, scope = scopeLabel();

        ['standard', 'sales'].forEach(function (key) {
            var count = state[key];
            $('#' + key + '-pages').textContent = count;
            $('#' + key + '-minus').disabled = count <= 0;
            $('#' + key + '-plus').disabled = pages >= max;
            $('#summary-' + key).hidden = count === 0;
            $('#count-' + key).textContent = count;
            var labelEl = $('#label-' + key);
            if (labelEl) {
                labelEl.textContent = key === 'standard'
                    ? (count === 1 ? 'weitere Seite' : 'weitere Seiten')
                    : (count === 1 ? 'Leistungsseite' : 'Leistungsseiten');
            }
            var rowEl = $('[data-page-row="' + key + '"]');
            if (rowEl) rowEl.classList.toggle('ist-aktiv', count > 0);
            $('#betrag-' + key).textContent = eur(count * rules.prices['page_' + key]);
        });

        var capWrap = $('.aw-kapazitaet');
        var capText = $('#kapazitaet-text');
        var capFrei = $('#kapazitaet-frei');
        var capFill = $('#kapazitaet-fuell');
        if (capText) capText.textContent = pages + ' von ' + max + ' Inhaltsseiten';
        if (capFrei) capFrei.textContent = pages >= max ? 'Maximum erreicht' : 'noch ' + (max - pages) + ' frei';
        if (capFill) capFill.style.setProperty('--aw-anteil', (pages / max).toFixed(3));
        if (capWrap) capWrap.classList.toggle('ist-voll', pages >= max);

        var isRelaunch = state.art === 'relaunch';
        var formula = pages + ' × ' + eur(rules.prices.relaunch_per_page);
        $('#relaunch-hinweis').classList.toggle('ist-relaunch', isRelaunch);
        $('#relaunch-kosten').hidden = !isRelaunch;
        $('#summary-relaunch').hidden = !isRelaunch;
        if (isRelaunch) {
            $('#relaunch-kosten').textContent = 'Relaunch-Aufpreis: ' + formula + ' = ' + eur(result.relaunchPrice) + ' netto';
            $('#relaunch-formel').textContent = '(' + formula + ')';
            $('#betrag-relaunch').textContent = eur(result.relaunchPrice);
        }

        $('#gesamt').textContent = eur(total);
        var deltaNode = $('#preis-delta');
        if (lastNumericPrice !== null && total !== lastNumericPrice && deltaNode) {
            var diff = total - lastNumericPrice;
            deltaNode.textContent = (diff > 0 ? '+' : '−') + eur(Math.abs(diff));
            deltaNode.classList.toggle('is-plus', diff > 0);
            deltaNode.classList.toggle('is-minus', diff < 0);
            deltaNode.classList.add('is-sichtbar');
            clearTimeout(deltaTimer);
            deltaTimer = setTimeout(function () { deltaNode.classList.remove('is-sichtbar'); }, 1400);
        }
        lastNumericPrice = total;

        var equation = [eur(base)];
        if (state.utility) equation.push(state.utility + ' × ' + eur(rules.prices.page_utility) + ' Seite');
        if (state.standard) equation.push(state.standard + ' × ' + eur(rules.prices.page_standard) + ' Seite');
        if (state.sales) equation.push(state.sales + ' × ' + eur(rules.prices.page_sales) + ' Leistungsseite');
        if (isRelaunch) equation.push(formula + ' Relaunch');
        if (state.texte) equation.push(eur(result.textPrice) + ' Texte');
        if (newDesign) equation.push(eur(result.designPrice) + ' Design');
        if (state.tracking) equation.push(eur(trackingPrice) + ' Tracking');
        if (state.crm) equation.push(eur(rules.prices.crm) + ' CRM');
        $('#rechnung').textContent = equation.join(' + ');
        $('#auswahl-art').textContent = scope;
        $('#abschluss-umfang').textContent = scope;
        $('#abschluss-preis').textContent = eur(total);
        $('#abschluss-preiszusatz').textContent = 'netto · zzgl. USt.' + (state.dashboard ? ' · Zusätzlich: individuelles Daten-Dashboard nach Angebot' : '');

        $('#text-option-preis').textContent = '+' + eur(prospectiveTextPrice());
        $('#auswahl-texte').textContent = state.texte ? 'Texte erstellen lassen' : 'Eigene Texte';
        $('#betrag-texte').textContent = state.texte ? eur(result.textPrice) : eur(0);
        $('#text-hinweis').textContent = state.texte
            ? eur(result.textPrice) + ' für die gewählten Seitentypen · +' + days(result.components.texts) + ' Vorbereitung.'
            : 'Fertige, freigegebene Texte werden eingepflegt. Texterstellung für diese Auswahl: +' + eur(prospectiveTextPrice()) + '.';

        $('#auswahl-design').textContent = newDesign ? 'Screendesign · ' + state.designLayouts + (state.designLayouts === 1 ? ' Layout' : ' Layouts') : state.design === 'vorhanden' ? 'Vorhandenes Design umsetzen' : 'Basisdesign inklusive';
        $('#design-details').hidden = !newDesign;
        $('#design-option-preis').textContent = '+' + eur(rules.prices.design_first + (state.designLayouts - 1) * rules.prices.design_extra);
        $('#design-option-layouts').textContent = state.designLayouts + (state.designLayouts === 1 ? ' Layout' : ' Layouts');
        var extras = ['tracking', 'crm', 'dashboard'].filter(function (key) { return state[key]; }).length;
        var extrasCount = $('#extras-count');
        extrasCount.textContent = extras ? extras + ' gewählt' : 'Keine gewählt';
        extrasCount.classList.toggle('ist-gewaehlt', extras > 0);
        $('#design-hinweis').textContent = newDesign ? eur(result.designPrice) + ' · +' + days(result.components.design) + ' · Desktop und Mobil inklusive.' : state.design === 'vorhanden' ? '*Kein Design-Aufpreis. Umfang, Mobilansichten und Sonderfunktionen vorab prüfen.' : 'Basisdesign inklusive.';
        ['tracking', 'crm', 'dashboard'].forEach(function (key) { $('#summary-' + key).hidden = !state[key]; });
        $('#summary-screendesign').hidden = !newDesign; $('#betrag-design').textContent = eur(result.designPrice);
        $('#summary-screendesign dt').textContent = 'Screendesign · ' + state.designLayouts + (state.designLayouts === 1 ? ' Layout' : ' Layouts');
        $('#preis-label').textContent = state.dashboard ? 'Einmalpreis ohne Dashboard' : 'Ihr Einmalpreis';
        var notes = [];
        if (state.dashboard) notes.push('Zusätzlich: individuelles Daten-Dashboard nach Angebot: Preis und Zeit separat.');
        if (state.crm) notes.push('CRM: Standardumfang vorab prüfen.');
        if (state.design === 'vorhanden') notes.push('Vorlage: Umsetzungsumfang vorab prüfen.');
        $('#angebot-hinweis').hidden = !notes.length; $('#angebot-hinweis').textContent = notes.join(' ');
        $('#pos-weiterleitung').classList.toggle('aus', state.art !== 'relaunch');

        $$('[data-website-scenario]').forEach(function (button) {
            var preset = button.querySelector('[data-base-price]');
            preset.textContent = eur(Number(preset.dataset.basePrice) + relaunchPrice(state.art, Number(button.dataset.websiteScenario)));
            var match = Number(button.dataset.utility) === state.utility
                && Number(button.dataset.standard) === state.standard
                && Number(button.dataset.sales) === state.sales;
            button.setAttribute('aria-pressed', String(match));
        });
        $$('.art button').forEach(function (button) { button.setAttribute('aria-pressed', String(button.dataset.art === state.art)); });

        var selected = [];
        if (state.texte) selected.push('Texte');
        if (newDesign) selected.push('Screendesign');
        if (state.tracking) selected.push('Tracking');
        if (state.crm) selected.push('CRM');
        if (state.dashboard) selected.push('Dashboard nach Angebot');
        $('#leiste-text').textContent = scope + (selected.length ? ' · ' + selected.join(' · ') : '');
        $('#leiste-preis').textContent = eur(total) + ' netto' + (state.dashboard ? ' + Dashboard' : '') + ' · ' + (state.dashboard ? 'ab ' : '') + days(result.days);
        clearTimeout(announcement);
        announcement = setTimeout(function () {
            $('#konfiguration-status').textContent = scope + ' · ' + eur(total) + ' netto. ' + (state.dashboard ? 'Daten-Dashboard zusätzlich nach Angebot. Mindestens ' : '') + days(result.days) + ' geplant.';
        }, 180);
        updateBauplan(pages);
        timeline(result);

        var requestUrl = inquiryLink(state);
        document.querySelectorAll('[data-website-product] [data-website-cta], [data-offer-nav] .tuer').forEach(function (cta) { cta.href = requestUrl; });
        if (previousPrice !== $('#gesamt').textContent) confirmChange($('#gesamt'));
        if (newDesign && detailsWereHidden) confirmChange($('#design-details'));
    }
    $$('[data-page-delta]').forEach(function (button) {
        button.addEventListener('click', function () {
            var key = button.dataset.pageType, delta = Number(button.dataset.pageDelta);
            if (!Object.prototype.hasOwnProperty.call(state, key) || !Number.isFinite(delta)) return;
            if (delta > 0 && totalPages() >= max) return;
            state[key] = Math.max(0, state[key] + delta);
            calculate();
        });
    });
    $$('[data-website-scenario]').forEach(function (button) {
        button.addEventListener('click', function () {
            state.utility = Number(button.dataset.utility) || 0;
            state.standard = Number(button.dataset.standard) || 0;
            state.sales = Number(button.dataset.sales) || 0;
            state.designLayouts = Math.min(state.designLayouts, totalPages());
            calculate();
        });
    });
    $$('.art button').forEach(function (button) {
        button.addEventListener('click', function () { if (state.art !== button.dataset.art) { state.art = button.dataset.art; calculate(); } });
    });
    ['texte', 'tracking', 'crm', 'dashboard'].forEach(function (key) {
        $('#' + key).addEventListener('change', function () { state[key] = this.checked; calculate(); });
    });
    $$('[name="website-design"]').forEach(function (input) {
        input.addEventListener('change', function () { if (this.checked) { state.design = this.value; calculate(); } });
    });
    $('#design-layouts').addEventListener('change', function () { state.designLayouts = Number(this.value); calculate(); });
    function cancelMotion() {
        if (!media.matches) return;
        selectionAnimations.forEach(function (motion) { motion.cancel(); });
        selectionAnimations.clear();
    }
    $('.aw-extras-panel').addEventListener('toggle', function () {
        if (this.open) confirmChange(this.querySelector('.aw-extras'));
        scheduleSticky();
    });
    $$('[data-exclusive-details]').forEach(function (group) {
        var items = Array.from(group.children).filter(function (item) { return item.tagName === 'DETAILS'; });
        items.forEach(function (item) {
            item.addEventListener('toggle', function () {
                if (!item.open) return;
                items.forEach(function (other) {
                    if (other !== item && other.open) other.open = false;
                });
            });
        });
    });
    // Abschnitt 01: Die Schicht des Textes, der gerade gelesen wird, leuchtet im Modell.
    var anatomy = $('[data-aw-anatomie]');
    if (anatomy && window.IntersectionObserver) {
        var stage = anatomy.querySelector('.aw-anatomie-buehne');
        var layers = $$('[data-aw-ebene]');
        var layerNumber = $('#aw-ebene-nr'), layerName = $('#aw-ebene-name');
        var stageNav = $('[data-aw-buehne-nav]');
        var jumpButtons = $$('[data-aw-jump]');
        var showLayer = function (layer) {
            var activeNum = layer.dataset.awEbene;
            stage.dataset.aktiv = activeNum;
            layers.forEach(function (other) { other.classList.toggle('ist-aktiv', other === layer); });
            jumpButtons.forEach(function (btn) { btn.setAttribute('aria-pressed', String(btn.dataset.awJump === activeNum)); });
            if (layerNumber) layerNumber.textContent = '0' + activeNum;
            if (layerName) layerName.textContent = layer.dataset.awName;
            if (layerNumber && layerNumber.nextElementSibling) {
                layerNumber.nextElementSibling.textContent = '/ 0' + layers.length;
            }
        };
        anatomy.classList.add('aw-anatomie-live');
        if (stageNav) stageNav.hidden = false;
        var layerObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) { if (entry.isIntersecting) showLayer(entry.target); });
        }, { rootMargin: '-46% 0px -42% 0px' });
        layers.forEach(function (layer) { layerObserver.observe(layer); });
        var openObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                anatomy.classList.add('ist-offen');
                if (stage.dataset.aktiv === '0' && layers[0]) showLayer(layers[0]);
                observer.disconnect();
            });
        }, { rootMargin: '0px 0px -30% 0px' });
        openObserver.observe(stage);
        jumpButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var targetLayer = layers.find(function (l) { return l.dataset.awEbene === btn.dataset.awJump; });
                if (!targetLayer) return;
                anatomy.classList.add('ist-offen');
                showLayer(targetLayer);
                targetLayer.scrollIntoView({ block: 'center' });
            });
        });
        if (window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
            layers.forEach(function (layer) {
                layer.addEventListener('mouseenter', function () { showLayer(layer); });
                layer.addEventListener('focusin', function () { showLayer(layer); });
            });
        }
    }
    // Hero: das Modell folgt dem Zeiger leicht. Nur mit Maus und ohne reduzierte Bewegung.
    var heroModel = $('.aw-modell--hero'), heroSection = $('#hero');
    if (heroModel && heroSection && !media.matches && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        var tiltFrame = 0;
        heroSection.addEventListener('pointermove', function (event) {
            if (tiltFrame) return;
            tiltFrame = requestAnimationFrame(function () {
                tiltFrame = 0;
                var box = heroSection.getBoundingClientRect();
                heroModel.style.setProperty('--aw-tx', ((event.clientX - box.left) / box.width - .5).toFixed(3));
                heroModel.style.setProperty('--aw-ty', ((event.clientY - box.top) / box.height - .5).toFixed(3));
            });
        });
        heroSection.addEventListener('pointerleave', function () {
            heroModel.style.removeProperty('--aw-tx');
            heroModel.style.removeProperty('--aw-ty');
        });
    }
    if (media.addEventListener) media.addEventListener('change', cancelMotion);
    calculate();
    root.classList.add('aw-ready');
    $$('[data-website-controls]').forEach(function (control) { control.hidden = false; });
    // Hide the CTA from both keyboard and accessibility tree at the hero and close.
    var bar = $('#leiste'), stickyCTA = $('#cta-leiste'), scheduled = false;
    function updateSticky() {
        scheduled = false;
        var summaryCTA = $('#cta-angebot').getBoundingClientRect();
        var examples = $('#beispiele').getBoundingClientRect();
        var angebot = $('#angebot').getBoundingClientRect();
        var viewportTop = parseFloat(getComputedStyle(root).getPropertyValue('--leiste-h')) || 52;
        var examplesVisible = examples.top < window.innerHeight && examples.bottom > viewportTop;
        var summaryVisible = summaryCTA.top < window.innerHeight && summaryCTA.bottom > viewportTop;
        var mobileConfigVisible = window.innerWidth < 980 && angebot.top < window.innerHeight * 0.85 && angebot.bottom > viewportTop;
        var visible = !examplesVisible && !summaryVisible && !mobileConfigVisible && $('#hero').getBoundingClientRect().bottom <= 0 && $('#anfrage').getBoundingClientRect().top >= window.innerHeight;
        var focused = bar.contains(document.activeElement);
        if (focused) visible = true;
        bar.hidden = !visible;
        // At large text sizes the normal summary remains available; avoid covering the page.
        if (visible && !focused && bar.getBoundingClientRect().height > window.innerHeight / 3) visible = false;
        bar.hidden = !visible; bar.inert = !visible;
        bar.classList.toggle('zeigen', visible); bar.setAttribute('aria-hidden', String(!visible)); stickyCTA.tabIndex = visible ? 0 : -1;
        var barHeight = visible ? Math.ceil(bar.getBoundingClientRect().height) : 0;
        root.style.setProperty('--aw-sticky-space', barHeight + 'px');
        if (document.body) {
            document.body.style.setProperty('--hu-sticky-cta-h', (visible && window.innerWidth < 980) ? barHeight + 'px' : '0px');
        }
    }
    function scheduleSticky() { if (!scheduled) { scheduled = true; requestAnimationFrame(updateSticky); } }
    bar.addEventListener('focusout', scheduleSticky);
    window.addEventListener('scroll', scheduleSticky, { passive: true });
    window.addEventListener('resize', scheduleSticky, { passive: true });
    if (window.IntersectionObserver) {
        var observer = new IntersectionObserver(scheduleSticky);
        observer.observe($('#hero')); observer.observe($('#beispiele')); observer.observe($('#angebot')); observer.observe($('#anfrage')); observer.observe($('#cta-angebot'));
    }
    if (window.ResizeObserver) new ResizeObserver(scheduleSticky).observe(bar);
    updateSticky();

    // Optional browser API: registration failure must leave the human calculator usable.
    function registerQuoteTool() {
        var context = document.modelContext;
        if (!context || typeof context.registerTool !== 'function') return;
        var properties = {
            utility_pages: { type: 'integer', minimum: 0, maximum: max - 1, default: 0, description: 'Veraltet: wird wie standard_pages berechnet. Neue Anfragen nutzen standard_pages.' },
            standard_pages: { type: 'integer', minimum: 0, maximum: max - 1, default: 0, description: 'Weitere Seiten, etwa Über uns, Team oder Kontakt. Die erste Hauptseite ist bereits enthalten.' },
            sales_pages: { type: 'integer', minimum: 0, maximum: max - 1, default: 0, description: 'Zusätzliche Leistungs- oder Verkaufsseiten.' },
            art: { type: 'string', enum: ['neubau', 'relaunch'], default: 'neubau', description: 'Neue Website oder Relaunch einer bestehenden Website.' },
            texte: { type: 'boolean', default: false, description: 'Texte für die ausgewählten Seiten erstellen lassen.' },
            design: { type: 'string', enum: ['basis', 'vorhanden', 'neu'], default: 'basis', description: 'Inklusive Basisgestaltung, fertige Vorlage oder neues individuelles Screendesign.' },
            design_layouts: { type: 'integer', minimum: 1, maximum: max, default: 1, description: 'Anzahl unterschiedlicher Layouts bei neuem Screendesign, höchstens die Gesamtseitenzahl.' },
            tracking: { type: 'boolean', default: false, description: 'Projektweites Conversion-Tracking ergänzen.' },
            crm: { type: 'boolean', default: false, description: 'Standard-CRM-Anbindung ergänzen; Umfang vor Auftrag prüfen.' },
            dashboard: { type: 'boolean', default: false, description: 'Individuelles Dashboard anfragen; Preis und Zeit hierfür werden separat angeboten.' }
        };
        var tool = {
            name: 'calculate_website_quote',
            description: 'Berechnet eine unverbindliche WordPress-Website-Kalkulation mit Nettopreis, geplanter Produktionszeit, Umfang und vorbereitetem Anfragelink. Eine Hauptseite ist immer enthalten, insgesamt sind höchstens ' + max + ' Inhaltsseiten möglich. Ohne Optionen wird eine Hauptseite mit Basisgestaltung und eigenen Texten kalkuliert. Die aktuelle Seitenauswahl bleibt erhalten; die Anfrage wird über den zurückgegebenen Link fortgesetzt.',
            inputSchema: { type: 'object', properties: properties, additionalProperties: false },
            annotations: { readOnlyHint: true, consequentialHint: false, untrustedContentHint: false },
            execute: function (input) {
                if (!input || typeof input !== 'object' || Array.isArray(input)) return { error: 'invalid_input', message: 'Die Konfiguration muss ein Objekt sein.' };
                if (Object.keys(input).some(function (key) { return !Object.prototype.hasOwnProperty.call(properties, key); })) return { error: 'unknown_option', message: 'Bitte nur die im Eingabeschema aufgeführten Optionen verwenden.' };
                var values = {}, invalid = [];
                Object.keys(properties).forEach(function (key) {
                    var definition = properties[key];
                    var value = Object.prototype.hasOwnProperty.call(input, key) ? input[key] : definition.default;
                    if ((definition.type === 'integer' && (!Number.isInteger(value) || value < definition.minimum || value > definition.maximum))
                        || (definition.type === 'boolean' && typeof value !== 'boolean')
                        || (definition.enum && definition.enum.indexOf(value) === -1)) invalid.push(key);
                    values[key] = value;
                });
                if (invalid.length) return { error: 'invalid_option', fields: invalid, message: 'Typ, Wertebereich oder Auswahl prüfen; Seitenzahlen müssen ganze Zahlen sein.' };
                var config = { utility: values.utility_pages, standard: values.standard_pages, sales: values.sales_pages, art: values.art, texte: values.texte, design: values.design, designLayouts: values.design_layouts, tracking: values.tracking, crm: values.crm, dashboard: values.dashboard };
                var pages = totalPages(config);
                if (pages > max) return { error: 'too_many_pages', max_pages: max, message: 'Die erste Hauptseite und alle zusätzlichen Seiten dürfen zusammen höchstens ' + max + ' Inhaltsseiten ergeben.' };
                if (config.design === 'neu' && config.designLayouts > pages) return { error: 'too_many_layouts', max_layouts: pages, message: 'Die Layoutanzahl darf die Gesamtseitenzahl nicht übersteigen.' };
                var result = quote(config), review = [], excluded = ['Domain', 'Hosting', 'Externe Dienste'];
                if (config.design === 'vorhanden') review.push('Vorhandene Designvorlage und Umsetzungsumfang prüfen.');
                if (config.crm) review.push('Standardumfang der CRM-Anbindung vor Auftrag bestätigen.');
                if (config.dashboard) { review.push('Individuelles Dashboard: Preis und Produktionszeit separat anbieten.'); excluded.push('Individuelles Daten-Dashboard'); }
                return {
                    kind: 'non_binding_estimate', calculation_version: rules.version, scope: scopeLabel(config), pages: pages,
                    selection: values, currency: 'EUR', price_net: result.price, vat_included: false,
                    price_excludes: excluded, scope_review: review,
                    price_breakdown: { base: base, pages: result.pagePrice, relaunch: result.relaunchPrice, texts: result.textPrice, design: result.designPrice, tracking: config.tracking ? trackingPrice : 0, crm: config.crm ? rules.prices.crm : 0 },
                    production_days: result.days, production_days_are_minimum: config.dashboard, production_components: result.components,
                    timing_note: 'Geplante Werktage bis zum geprüften Abnahmestand. Starttermin, Kundenfreigaben und Livegang separat vereinbaren.',
                    terms: 'Unverbindliche Kalkulation. Festpreis und Starttermin werden vor Auftrag bestätigt.',
                    request_url: inquiryLink(config)
                };
            }
        };
        Promise.resolve(context.registerTool(tool)).catch(function () { /* Unsupported trial or policy: normal UI remains available. */ });
    }
    try { registerQuoteTool(); } catch (error) { /* Experimental API may be unavailable in this browsing context. */ }
})();
