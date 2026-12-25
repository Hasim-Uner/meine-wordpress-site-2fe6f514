/**
 * NEXUS CORE JS v1.0
 * Zentrale Utilities für alle Seiten
 * 
 * Module:
 * 1. Scroll-Spy Navigation
 * 2. FAQ Accordion
 * 3. KPI Counter Animation
 * 4. Reading Progress Bar
 * 5. Smooth Scroll
 * 6. Intersection Observer Reveal
 */

(function () {
    'use strict';

    function runWhenIdle(callback, timeout) {
        if (typeof callback !== 'function') {
            return 0;
        }

        if (typeof window.requestIdleCallback === 'function') {
            return window.requestIdleCallback(callback, { timeout: timeout || 1200 });
        }

        return window.setTimeout(callback, timeout || 1200);
    }

    function runAfterNextPaint(callback) {
        if (typeof callback !== 'function') {
            return;
        }

        window.requestAnimationFrame(function () {
            window.requestAnimationFrame(callback);
        });
    }

    const NexusCore = {

        /**
         * One bounded intake attempt, including reading the response body.
         * Never retry a POST: an interrupted response can follow a stored lead.
         * Settling only once also isolates late responses from a newer attempt.
         */
        submitJson: function (endpoint, options) {
            var uncertain = 'Die Übermittlung ist nicht bestätigt. Ihre Angaben bleiben erhalten. Die Anfrage kann bereits angekommen sein. Bitte prüfen Sie Ihr Postfach oder fragen Sie per E-Mail nach, bevor Sie erneut senden.';
            var controller = typeof window.AbortController === 'function' ? new window.AbortController() : null;
            var requestOptions = Object.assign({}, options);
            if (controller) requestOptions.signal = controller.signal;

            // Zeitsperre gegen Bots: Millisekunden seit Seitenaufruf mitschicken.
            // Der Server verwirft Absendungen unter 3 Sekunden (inc/intake-spam-guard.php).
            if (typeof requestOptions.body === 'string' && window.performance && typeof window.performance.now === 'function') {
                try {
                    var parsedBody = JSON.parse(requestOptions.body);
                    if (parsedBody && typeof parsedBody === 'object' && !Array.isArray(parsedBody)) {
                        parsedBody.form_elapsed_ms = Math.round(window.performance.now());
                        requestOptions.body = JSON.stringify(parsedBody);
                    }
                } catch (error) {
                    // Kein JSON-Objekt: Body unverändert senden.
                }
            }

            return new Promise(function (resolve, reject) {
                var settled = false;
                var deadline = Date.now() + 30000;
                var timer = window.setTimeout(function () {
                    finish(new Error('Die Antwort dauert zu lange. ' + uncertain));
                    if (controller) controller.abort();
                }, 30000);

                function finish(error, result) {
                    if (settled) return;
                    settled = true;
                    window.clearTimeout(timer);
                    if (!error && Date.now() >= deadline) error = new Error('Die Antwort dauert zu lange. ' + uncertain);
                    if (error) reject(error);
                    else resolve(result);
                }

                Promise.resolve().then(function () {
                    return window.fetch(endpoint, requestOptions);
                }).then(function (response) {
                    return response.json().then(function (data) {
                        if (!data || typeof data !== 'object' || Array.isArray(data) || typeof data.ok !== 'boolean') {
                            throw new Error(uncertain);
                        }
                        finish(null, { ok: response.ok, data: data });
                    });
                }).catch(function () {
                    finish(new Error(uncertain));
                });
            });
        },

        // Freeze the submitted values and navigation until this attempt settles.
        // Call after serialization; restore pre-existing disabled states exactly.
        lockForm: function (form) {
            var controls = Array.prototype.map.call(form.elements, function (control) {
                var state = { control: control, disabled: control.disabled };
                control.disabled = true;
                return state;
            });
            form.setAttribute('aria-busy', 'true');
            return function () {
                controls.forEach(function (state) { state.control.disabled = state.disabled; });
                form.setAttribute('aria-busy', 'false');
            };
        },

        /**
         * 1. SCROLL-SPY NAVIGATION
         * Funktioniert mit .smart-nav, .nx-sidenav oder beliebigem Selektor.
         * Sucht sections mit [id] und markiert passende Links als .active.
         */
        initScrollSpy: function (navSelector, sectionSelector, offset) {
            const navLinks = Array.prototype.slice.call(document.querySelectorAll(navSelector + ' a'));
            const sections = Array.prototype.slice.call(document.querySelectorAll(sectionSelector)).filter(function (section) {
                return !!section.getAttribute('id');
            });
            var sectionPositions = [];
            var activeId = '';
            var isQueued = false;
            var measurementTimer = 0;
            var observer = null;
            var observedState = {};
            var sectionIndexes = {};

            if (!navLinks.length || !sections.length) return;

            offset = offset || 300;

            sections.forEach(function (section, index) {
                sectionIndexes[section.getAttribute('id')] = index;
            });

            function setActive(current) {
                if (current === activeId) {
                    return;
                }

                activeId = current;
                navLinks.forEach(function (link) {
                    var href = link.getAttribute('href');
                    link.classList.toggle('active', !!current && !!href && href.indexOf('#' + current) !== -1);
                });
            }

            function resolveObservedActiveId() {
                var candidates = Object.keys(observedState).map(function (id) {
                    return observedState[id];
                });

                if (!candidates.length) {
                    return '';
                }

                candidates.sort(function (left, right) {
                    var leftPassed = left.top <= offset;
                    var rightPassed = right.top <= offset;

                    if (leftPassed && rightPassed) {
                        return right.index - left.index;
                    }

                    if (leftPassed !== rightPassed) {
                        return leftPassed ? -1 : 1;
                    }

                    return left.top - right.top;
                });

                return candidates[0].id;
            }

            function createObserver() {
                if (typeof window.IntersectionObserver !== 'function') {
                    return false;
                }

                observedState = {};
                observer = new window.IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        var id = entry.target.getAttribute('id');

                        if (!id) {
                            return;
                        }

                        if (entry.isIntersecting) {
                            observedState[id] = {
                                id: id,
                                index: sectionIndexes[id] || 0,
                                top: entry.boundingClientRect.top
                            };
                            return;
                        }

                        delete observedState[id];
                    });

                    setActive(resolveObservedActiveId());
                }, {
                    rootMargin: '-' + Math.max(80, offset - 80) + 'px 0px -55% 0px',
                    threshold: [0, 0.1, 0.35, 0.6]
                });

                sections.forEach(function (section) {
                    observer.observe(section);
                });

                return true;
            }

            function syncMeasurements() {
                measurementTimer = 0;
                sectionPositions = sections.map(function (section) {
                    var rect = section.getBoundingClientRect();

                    return {
                        id: section.getAttribute('id'),
                        top: rect.top + window.scrollY
                    };
                }).filter(function (entry) {
                    return !!entry.id;
                });

                update();
            }

            function update() {
                isQueued = false;

                let current = '';
                var scrollPosition = window.scrollY + offset;

                sectionPositions.forEach(function (section) {
                    if (scrollPosition >= section.top) {
                        current = section.id;
                    }
                });

                setActive(current);
            }

            function queueUpdate() {
                if (isQueued) {
                    return;
                }

                isQueued = true;
                window.requestAnimationFrame(update);
            }

            function queueMeasurementSync(delay) {
                if (measurementTimer) {
                    window.clearTimeout(measurementTimer);
                }

                measurementTimer = window.setTimeout(syncMeasurements, typeof delay === 'number' ? delay : 180);
            }

            if (createObserver()) {
                window.addEventListener('resize', function () {
                    if (observer) {
                        observer.disconnect();
                    }

                    createObserver();
                }, { passive: true });

                window.addEventListener('load', function () {
                    setActive(resolveObservedActiveId());
                }, { once: true });

                return;
            }

            queueMeasurementSync(220);
            window.addEventListener('scroll', queueUpdate, { passive: true });
            window.addEventListener('resize', function () {
                queueMeasurementSync(160);
            }, { passive: true });
            window.addEventListener('load', function () {
                queueMeasurementSync(0);
            }, { once: true });
        },


        /**
         * FAQ-Container. Neue Seiten setzen data-faq-group, die Bestandsklassen
         * stehen hier, damit dieser Umbau ohne Template-Aenderung auskommt.
         *
         * Bewusst NICHT enthalten: .hu-faq (Startseite), .sol-faq-list
         * (Solar-Money-Page) und .nexus-article-content (Blog). Die ersten
         * beiden oeffnen bereits exklusiv ueber eigene Handler, die zusaetzlich
         * ein +/- Icon umschalten; der Blog nutzt einen delegierten Handler auf
         * editor-getippten Elementen. Zwei Handler auf denselben Knoten wuerden
         * sich gegenseitig ueberholen.
         */
        FAQ_GROUPS: [
            '[data-faq-group]',
            '.hu-intercept__faq-list',
            '.hu-buy__faq-list',
            '.hu-sst__faq-list',
            '.nx-faq',
            '.wl-faq',
            '#faq-accordion'
        ].join(', '),

        /**
         * 2. FAQ ACCORDION
         * Oeffnet exklusiv: ein zweiter Eintrag schliesst den ersten.
         *
         * Frueher lief das ungescopt ueber document und griff damit auf JEDES
         * <details> der Seite zu -- auch auf die optionalen Formularfelder im
         * Kontaktformular, den CPO-Rechner und den Vertragscheck. Ein FAQ-Klick
         * konnte dort ein ausgeklapptes Feld zuklappen. Jetzt nur noch
         * innerhalb echter FAQ-Container.
         *
         * Bedient nur noch Button + .is-open. Native <details> gruppiert
         * initDetailsGroups auf jeder Seite, ohne Containerliste.
         * data-faq-multi haelt eine Gruppe bewusst mehrfach offen.
         */
        initFaqAccordion: function (scope) {
            var self = this;
            var roots = document.querySelectorAll(scope || this.FAQ_GROUPS);

            roots.forEach(function (root) {
                if (root.hasAttribute('data-faq-multi')) return;
                self.bindFaqButtons(root);
            });
        },

        /**
         * Aufklapplisten: Von benachbarten <details> ist immer nur eins offen,
         * auf jeder Seite und auch in Artikeln aus der Datenbank. Fehlt der
         * gemeinsame name=, bekommt die Liste hier einen; schliessen erledigt
         * der Browser. Eine Zwischenueberschrift beginnt eine neue Liste.
         * Navigation, Fusszeile und optionale Formularfelder bleiben aussen vor,
         * data-faq-multi haelt eine Liste bewusst mehrfach offen.
         */
        initDetailsGroups: function () {
            var lists = new Map();
            var count = 0;

            document.querySelectorAll('details').forEach(function (item) {
                if (item.closest('nav, footer, form, [data-faq-multi]')) return;
                var list = item.parentElement.matches('li') ? item.parentElement.parentElement : item.parentElement;
                if (!lists.has(list)) lists.set(list, []);
                lists.get(list).push(item);
            });

            lists.forEach(function (items, list) {
                var groups = [[]];
                Array.prototype.forEach.call(list.children, function (child) {
                    if (child.matches('h1, h2, h3, h4')) groups.push([]);
                    items.forEach(function (item) {
                        if (item === child || item.parentElement === child) groups[groups.length - 1].push(item);
                    });
                });
                groups.forEach(function (group) {
                    if (group.length < 2) return;
                    if (group.some(function (item) { return !item.hasAttribute('name'); })) {
                        count += 1;
                        group.forEach(function (item) { item.setAttribute('name', 'hu-liste-' + count); });
                    }
                    if ('name' in HTMLDetailsElement.prototype) return;
                    group.forEach(function (item) {
                        item.addEventListener('toggle', function () {
                            if (!item.open) return;
                            group.forEach(function (other) { if (other !== item) other.open = false; });
                        });
                    });
                });
            });

            document.addEventListener('click', function (event) {
                var summary = event.target.closest && event.target.closest('summary');
                var item = summary && summary.parentElement;
                if (item && item.hasAttribute('name') && !item.open) NexusCore.holdInView(summary);
            }, true);
        },

        /** Schliesst sich eine Antwort weiter oben, bleibt die gewaehlte Frage
         *  an ihrer Stelle im Bild. Sobald jemand selbst scrollt oder ein Skript
         *  woandershin springt, endet das. */
        holdInView: function (el) {
            var top = el.getBoundingClientRect().top;
            var scrolled = window.scrollY;
            var place = top + scrolled;
            var end = performance.now() + 600;
            var inputs = ['wheel', 'touchstart', 'pointerdown', 'keydown'];
            var stop = function () {
                end = 0;
                inputs.forEach(function (type) { window.removeEventListener(type, stop, true); });
            };
            inputs.forEach(function (type) { window.addEventListener(type, stop, { capture: true, passive: true }); });

            window.requestAnimationFrame(function step() {
                if (performance.now() > end) return stop();
                var now = el.getBoundingClientRect().top;
                var moved = Math.abs(now + window.scrollY - place) >= 1;
                // Nur das Zuklappen verschiebt die Frage im Dokument, fremdes Scrollen nicht.
                if (!moved && Math.abs(window.scrollY - scrolled) >= 1) return stop();
                if (moved && Math.abs(now - top) >= 1) window.scrollBy({ top: now - top, behavior: 'instant' });
                scrolled = window.scrollY;
                place = el.getBoundingClientRect().top + scrolled;
                window.requestAnimationFrame(step);
            });
        },

        /** Button + .is-open. Der Eintrag ist das Elternelement des Buttons --
         *  das trifft auf alle Varianten im Theme zu. */
        bindFaqButtons: function (root) {
            var triggers = root.querySelectorAll('button[aria-expanded], [role="button"][aria-expanded]');
            if (!triggers.length) return;

            triggers.forEach(function (trigger) {
                var item = trigger.parentElement;
                if (!item) return;

                trigger.addEventListener('click', function () {
                    var willOpen = !item.classList.contains('is-open');

                    triggers.forEach(function (other) {
                        var otherItem = other.parentElement;
                        if (!otherItem || otherItem === item) return;
                        otherItem.classList.remove('is-open');
                        other.setAttribute('aria-expanded', 'false');
                    });

                    item.classList.toggle('is-open', willOpen);
                    trigger.setAttribute('aria-expanded', String(willOpen));
                });
            });
        },


        /**
         * 3. KPI COUNTER ANIMATION
         * Animiert numerische Werte von 0 bis zum Endwert.
         * Verwendet IntersectionObserver für Performance.
         * 
         * HTML: <span class="nx-counter" data-value="97" data-suffix="%">0</span>
         * Falls kein data-value, wird innerText als Wert genommen.
         */
        initCounters: function (selector) {
            selector = selector || '.nx-counter, .wp-metric-value, .counter';
            var elements = document.querySelectorAll(selector);
            if (!elements.length) return;

            function animateValue(el, end, duration, prefix, suffix, decimals) {
                var startTime = null;

                if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    el.textContent = prefix + end.toFixed(decimals) + suffix;
                    return;
                }

                function step(timestamp) {
                    if (!startTime) startTime = timestamp;
                    var progress = Math.min((timestamp - startTime) / duration, 1);
                    var ease = 1 - Math.pow(1 - progress, 4);
                    var current = end * ease;
                    el.textContent = prefix + current.toFixed(decimals) + suffix;
                    if (progress < 1) {
                        window.requestAnimationFrame(step);
                    } else {
                        el.textContent = prefix + end.toFixed(decimals) + suffix;
                    }
                }
                window.requestAnimationFrame(step);
            }

            function getCounterConfig(el) {
                var explicitTarget = el.getAttribute('data-target');
                var explicitValue = el.getAttribute('data-value');
                var rawText = (el.textContent || '').trim();
                var source = explicitTarget || explicitValue || rawText;
                var normalized = source.replace(',', '.').replace(/[^0-9.+-]/g, '');
                var target = parseFloat(normalized);

                if (Number.isNaN(target)) {
                    return null;
                }

                var prefix = el.getAttribute('data-prefix') || '';
                var suffix = el.getAttribute('data-suffix') || '';
                var decimals = 0;

                if (normalized.indexOf('.') !== -1) {
                    decimals = normalized.split('.')[1].length;
                }

                if (!prefix && rawText.charAt(0) === '+') {
                    prefix = '+';
                }

                return {
                    target: target,
                    prefix: prefix,
                    suffix: suffix,
                    decimals: decimals
                };
            }

            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;

                    var el = entry.target;
                    var config = getCounterConfig(el);
                    if (!config) {
                        observer.unobserve(el);
                        return;
                    }

                    animateValue(el, config.target, 1500, config.prefix, config.suffix, config.decimals);
                    observer.unobserve(el);
                });
            }, { threshold: 0.5 });

            elements.forEach(function (el) { observer.observe(el); });
        },


        /**
         * 4. READING PROGRESS BAR
         * Zeigt Lesefortschritt als Balken oben am Fenster.
         * Erstellt das Element automatisch, falls es nicht existiert.
         */
        initProgressBar: function () {
            var bar = document.getElementById('nx-progress-bar');
            var isQueued = false;

            if (!bar) {
                bar = document.createElement('div');
                bar.id = 'nx-progress-bar';
                document.body.prepend(bar);
            }

            function updateProgress() {
                isQueued = false;

                var scrollTop = window.scrollY;
                var docHeight = document.documentElement.scrollHeight - window.innerHeight;
                if (docHeight <= 0) {
                    bar.style.width = '0%';
                    return;
                }

                var percent = Math.min((scrollTop / docHeight) * 100, 100);
                bar.style.width = percent + '%';
            }

            function queueUpdateProgress() {
                if (isQueued) {
                    return;
                }

                isQueued = true;
                window.requestAnimationFrame(updateProgress);
            }

            window.addEventListener('scroll', queueUpdateProgress, { passive: true });
            window.addEventListener('resize', queueUpdateProgress, { passive: true });
            updateProgress();
        },


        /**
         * 5. SMOOTH SCROLL
         * Für alle Anker-Links auf der Seite.
         * Respektiert Header-Höhe.
         */
        initSmoothScroll: function (headerOffset) {
            // Native Anker erhalten Fokus und die Bewegungseinstellung des Browsers.
            if (document.querySelector('[data-motion-page]')) return;
            if (document.body.classList.contains('hu-wordpress-freelancer-page')) return;

            headerOffset = headerOffset || 100;

            document.addEventListener('click', function (e) {
                if (e.defaultPrevented) return;
                var link = e.target.closest('a[href^="#"]');
                if (!link) return;
                if (link.closest('[data-aroundhome-decision]')) return;

                var targetId = link.getAttribute('href');
                if (!targetId || targetId === '#') return;

                var target = document.querySelector(targetId);
                if (!target) return;

                e.preventDefault();
                var top = target.getBoundingClientRect().top + window.scrollY - headerOffset;
                window.scrollTo({ top: top, behavior: 'smooth' });
            });
        },


        /**
         * 6. INTERSECTION OBSERVER REVEAL
         * Fügt .nx-visible hinzu wenn Elemente in den Viewport kommen.
         * CSS: .nx-reveal { opacity:0; transform:translateY(20px); transition:... }
         *      .nx-reveal.nx-visible { opacity:1; transform:translateY(0); }
         */
        initReveal: function (selector) {
            selector = selector || '.nx-reveal, .reveal, .reveal-stagger';
            var elements = document.querySelectorAll(selector);
            if (!elements.length) return;

            function markVisible(el) {
                el.classList.add('nx-visible');
                el.classList.add('is-visible');
            }

            function isAboveFold(el) {
                var rect = el.getBoundingClientRect();
                return rect.bottom > 0 && rect.top < (window.innerHeight * 0.92);
            }

            if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                elements.forEach(function (el) {
                    markVisible(el);
                });
                return;
            }

            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        markVisible(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.12,
                rootMargin: '0px 0px -60px 0px'
            });

            elements.forEach(function (el) {
                if (isAboveFold(el)) {
                    markVisible(el);
                    return;
                }

                observer.observe(el);
            });
        },


        /**
         * 7. CTA ATTENTION PULSE
         * Einmaliger Impuls fuer die primaere Hero-CTA nach 5s Idle-Zeit.
         */
        initCtaPulse: function () {
            var cta = document.querySelector('.hero .btn-primary, .hero .nx-btn--primary, .hero .wp-btn-primary, .nx-hero .nx-btn--primary, .wp-hero .wp-btn-primary');
            if (!cta || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            var hasPulsed = false;
            var pulseTimer = null;
            var interactionTargets = [
                { node: window, eventName: 'scroll', options: { passive: true } },
                { node: document, eventName: 'pointerdown', options: { passive: true } },
                { node: document, eventName: 'keydown', options: false }
            ];

            function cleanup() {
                interactionTargets.forEach(function (binding) {
                    binding.node.removeEventListener(binding.eventName, queuePulse, binding.options);
                });
            }

            function queuePulse() {
                if (hasPulsed) return;
                window.clearTimeout(pulseTimer);
                pulseTimer = window.setTimeout(function () {
                    cta.classList.add('btn-primary--pulse');
                    hasPulsed = true;
                    cleanup();
                }, 5000);
            }

            interactionTargets.forEach(function (binding) {
                binding.node.addEventListener(binding.eventName, queuePulse, binding.options);
            });

            queuePulse();
        },


        /**
         * 8. TOC (Table of Contents) GENERATOR
         * Scannt einen Container nach h2/h3 und befüllt eine TOC-Liste.
         */
        initToc: function (contentSelector, tocListSelector) {
            var content = document.querySelector(contentSelector);
            var tocList = document.querySelector(tocListSelector);
            var headingPositions = [];
            var activeId = '';
            var isQueued = false;

            if (!content || !tocList) return;

            var headings;
            if (tocList.hasAttribute('data-toc-static')) {
                headings = Array.prototype.map.call(tocList.querySelectorAll('a[href^="#"]'), function (link) {
                    return document.getElementById(link.getAttribute('href').slice(1));
                }).filter(function (heading) {
                    return heading && content.contains(heading);
                });
                if (!headings.length) return;
            } else {
                headings = content.querySelectorAll('h2, h3');
                if (!headings.length) {
                    if (!tocList.children.length) {
                        var li = document.createElement('li');
                        li.textContent = 'Inhaltsverzeichnis wird geladen...';
                        tocList.appendChild(li);
                    }
                    return;
                }

                tocList.innerHTML = '';
                headings.forEach(function (heading, index) {
                    if (!heading.id) {
                        heading.id = 'section-' + index;
                    }

                    var li = document.createElement('li');
                    var link = document.createElement('a');
                    link.href = '#' + heading.id;
                    link.textContent = heading.textContent;
                    link.className = 'toc-link';

                    if (heading.tagName === 'H3') {
                        li.style.marginLeft = '15px';
                        li.style.fontSize = '0.9em';
                    }

                    li.appendChild(link);
                    tocList.appendChild(li);
                });
            }

            // Scroll-Spy für TOC Links
            var tocLinks = tocList.querySelectorAll('a');
            function syncMeasurements() {
                headingPositions = Array.prototype.map.call(headings, function (heading) {
                    return {
                        id: heading.id,
                        top: heading.offsetTop
                    };
                });

                updateTocActive();
            }

            function updateTocActive() {
                isQueued = false;

                var current = '';
                var scrollPosition = window.scrollY + 150;

                headingPositions.forEach(function (heading) {
                    if (scrollPosition >= heading.top) {
                        current = heading.id;
                    }
                });

                if (current === activeId) {
                    return;
                }

                activeId = current;
                tocLinks.forEach(function (a) {
                    a.classList.toggle('active', a.getAttribute('href') === '#' + current);
                });
            }

            function queueTocActive() {
                if (isQueued) {
                    return;
                }

                isQueued = true;
                window.requestAnimationFrame(updateTocActive);
            }

            syncMeasurements();
            window.addEventListener('scroll', queueTocActive, { passive: true });
            window.addEventListener('resize', syncMeasurements, { passive: true });
            window.addEventListener('load', syncMeasurements, { once: true });
        },


        /**
         * 9. TOC DUPLICATE CLEANUP
         * Entfernt doppelte oder inline-injizierte TOCs im Artikelbereich.
         */
        cleanupDuplicateToc: function () {
            var sidebarTocs = document.querySelectorAll('.nexus-sidebar .sticky-toc');
            if (sidebarTocs.length > 1) {
                sidebarTocs.forEach(function (toc, index) {
                    if (index > 0) toc.remove();
                });
            }

            var inlineTocSelectors = [
                '.nexus-article-content .wp-block-table-of-contents',
                '.nexus-article-content .ez-toc-container',
                '.nexus-article-content .rank-math-toc-block',
                '.nexus-article-content .aioseo-table-of-contents',
                '.nexus-article-content .luckywp-table-of-contents',
                '.nexus-article-content .lwptoc'
            ];

            inlineTocSelectors.forEach(function (selector) {
                document.querySelectorAll(selector).forEach(function (node) {
                    node.remove();
                });
            });
        },


        /**
         * 13. THEME TOGGLE
         * Erzwingt das globale Dark-Theme.
         */
        initThemeToggle: function () {
            var root = document.documentElement;
            root.setAttribute('data-nx-theme', 'dark');
            root.setAttribute('data-theme', 'dark');
            root.style.colorScheme = 'dark';
        },


        /**
         * Lead attribution. Ohne Einwilligung speichert der Browser nichts: Die
         * Formulare senden nur, was die Seite selbst mitbringt (Adresse,
         * utm-Parameter, verweisende Seite). Die Sitzung ueber mehrere Seiten
         * (Einstieg, Kampagne vom ersten Aufruf) braucht den sessionStorage und
         * damit nach § 25 TDDDG eine Einwilligung. Ein spaeteres Consent-Tool
         * setzt window.huConsent = { attribution: true } und ruft danach
         * NexusCore.initLeadAttributionSession() auf.
         */
        hasAttributionConsent: function () {
            return !!(window.huConsent && window.huConsent.attribution === true);
        },

        normalizeAttributionUrl: function (url) {
            if (!url || !window.location || !window.location.origin) {
                return '';
            }

            try {
                var parsed = new URL(url, window.location.origin);

                if (parsed.origin !== window.location.origin) {
                    return '';
                }

                var path = parsed.pathname || '/';

                if (path !== '/' && path.slice(-1) !== '/') {
                    path += '/';
                }

                return parsed.origin + path;
            } catch (error) {
                return '';
            }
        },

        /**
         * Kampagnenangaben aus der Adresse dieser Seite.
         */
        getUrlCampaign: function () {
            var searchParams = new URLSearchParams(window.location.search || '');
            var source = (searchParams.get('utm_source') || '').trim();

            if (!source && searchParams.get('gclid')) {
                source = 'google-ads';
            }

            if (!source && searchParams.get('fbclid')) {
                source = 'meta-ads';
            }

            return {
                source: source.slice(0, 120),
                keyword: (searchParams.get('utm_term') || searchParams.get('keyword') || '').trim().slice(0, 180),
                medium: (searchParams.get('utm_medium') || '').trim().slice(0, 120),
                campaign: (searchParams.get('utm_campaign') || '').trim().slice(0, 180)
            };
        },

        getReferrerOrigin: function () {
            if (!document.referrer) {
                return '';
            }

            try {
                return new URL(document.referrer, window.location.origin).origin || '';
            } catch (error) {
                return '';
            }
        },

        initLeadAttributionSession: function () {
            if (!this.hasAttributionConsent() || typeof window.sessionStorage === 'undefined') {
                return;
            }

            try {
                var campaign = this.getUrlCampaign();
                var currentUrl = this.normalizeAttributionUrl(window.location.href);
                var firstUrl = window.sessionStorage.getItem('nexus_first_internal_url') || '';
                var lastUrl = window.sessionStorage.getItem('nexus_last_internal_url') || '';
                var referrerOrigin = this.getReferrerOrigin();

                if (campaign.source) {
                    window.sessionStorage.setItem('nexus_ads_source', campaign.source);
                }

                if (campaign.keyword) {
                    window.sessionStorage.setItem('nexus_ads_keyword', campaign.keyword);
                }

                // Medium und Kampagne gehoeren zusammen: ein neuer Kampagnenlink
                // ersetzt beide, damit keine zwei Kampagnen vermischt werden.
                if (campaign.medium || campaign.campaign) {
                    window.sessionStorage.setItem('nexus_utm_medium', campaign.medium);
                    window.sessionStorage.setItem('nexus_utm_campaign', campaign.campaign);
                }

                if (!currentUrl) {
                    return;
                }

                if (referrerOrigin && referrerOrigin !== window.location.origin) {
                    window.sessionStorage.setItem('nexus_first_internal_url', currentUrl);
                    window.sessionStorage.removeItem('nexus_previous_internal_url');
                    window.sessionStorage.setItem('nexus_last_internal_url', currentUrl);
                    // Nur Herkunft und Pfad, keine Query: dort stehen Suchbegriffe und Klick-IDs.
                    window.sessionStorage.setItem('nexus_entry_referrer', this.normalizeExternalReferrer(document.referrer));
                    return;
                }

                if (!firstUrl) {
                    window.sessionStorage.setItem('nexus_first_internal_url', currentUrl);
                    window.sessionStorage.removeItem('nexus_entry_referrer');
                }

                if (lastUrl && lastUrl !== currentUrl) {
                    window.sessionStorage.setItem('nexus_previous_internal_url', lastUrl);
                }

                window.sessionStorage.setItem('nexus_last_internal_url', currentUrl);
            } catch (error) {
                // Ignore storage access failures.
            }
        },

        getLeadAttributionPayload: function () {
            var payload = {
                landing_page_url: this.normalizeAttributionUrl(window.location.href),
                entry_page_url: '',
                previous_internal_url: '',
                referrer_url: '',
                ads_source: '',
                ads_keyword: ''
            };

            if (document.referrer) {
                try {
                    var referrer = new URL(document.referrer, window.location.origin);
                    payload.referrer_url = referrer.origin + (referrer.pathname || '/');
                } catch (error) {
                    payload.referrer_url = '';
                }
            }

            if (!this.hasAttributionConsent() || typeof window.sessionStorage === 'undefined') {
                var campaign = this.getUrlCampaign();
                var referrerOrigin = this.getReferrerOrigin();

                payload.ads_source = campaign.source;
                payload.ads_keyword = campaign.keyword;

                // Interne Vorseite ist bekannt, der Einstieg davor nicht. Ohne
                // interne Vorseite beginnt der Besuch auf dieser Seite.
                if (referrerOrigin === window.location.origin) {
                    payload.previous_internal_url = this.normalizeAttributionUrl(document.referrer);
                } else {
                    payload.entry_page_url = payload.landing_page_url;
                }

                return payload;
            }

            if (typeof window.sessionStorage !== 'undefined') {
                try {
                    payload.entry_page_url = this.normalizeAttributionUrl(window.sessionStorage.getItem('nexus_first_internal_url') || '');
                    payload.previous_internal_url = this.normalizeAttributionUrl(window.sessionStorage.getItem('nexus_previous_internal_url') || '');
                    payload.ads_source = (window.sessionStorage.getItem('nexus_ads_source') || '').slice(0, 120);
                    payload.ads_keyword = (window.sessionStorage.getItem('nexus_ads_keyword') || '').slice(0, 180);
                } catch (error) {
                    payload.entry_page_url = '';
                    payload.previous_internal_url = '';
                    payload.ads_source = '';
                    payload.ads_keyword = '';
                }
            }

            if (!payload.entry_page_url && payload.landing_page_url) {
                payload.entry_page_url = payload.landing_page_url;
            }

            return payload;
        },

        /**
         * Kampagnen-Medium und -Name, mit Einwilligung aus der Sitzung.
         *
         * Getrennt von getLeadAttributionPayload(), damit der versionierte
         * Marktcheck-Payload unveraendert bleibt.
         */
        getCampaignContext: function () {
            var context = {
                utm_medium: '',
                utm_campaign: '',
                entry_referrer_url: ''
            };

            if (!this.hasAttributionConsent() || typeof window.sessionStorage === 'undefined') {
                var campaign = this.getUrlCampaign();
                var referrerOrigin = this.getReferrerOrigin();

                context.utm_medium = campaign.medium;
                context.utm_campaign = campaign.campaign;

                if (referrerOrigin && referrerOrigin !== window.location.origin) {
                    context.entry_referrer_url = this.normalizeExternalReferrer(document.referrer).slice(0, 300);
                }

                return context;
            }

            try {
                context.utm_medium = (window.sessionStorage.getItem('nexus_utm_medium') || '').slice(0, 120);
                context.utm_campaign = (window.sessionStorage.getItem('nexus_utm_campaign') || '').slice(0, 180);
                context.entry_referrer_url = (window.sessionStorage.getItem('nexus_entry_referrer') || '').slice(0, 300);
            } catch (error) {
                // Gesperrter Speicher liefert leere Werte.
            }

            return context;
        },

        normalizeExternalReferrer: function (url) {
            try {
                var parsed = new URL(url);

                if (parsed.protocol !== 'https:' && parsed.protocol !== 'http:') {
                    return '';
                }

                return parsed.origin + (parsed.pathname || '/');
            } catch (error) {
                return '';
            }
        },


        /**
         * INIT: Wird auf DOMContentLoaded automatisch aufgerufen.
         * Prüft welche Elemente auf der Seite existieren und initialisiert nur relevante Module.
         */
        init: function () {
            var self = this;

            this.initLeadAttributionSession();

            // Smart Nav (Homepage & About)
            if (document.querySelector('.smart-nav')) {
                runWhenIdle(function () {
                    self.initScrollSpy('.smart-nav', 'section[id], .audit-section[id]');
                }, 900);
            }
            if (document.querySelector('.nx-sidenav')) {
                runWhenIdle(function () {
                    self.initScrollSpy('.nx-sidenav', 'section[id]');
                }, 900);
            }

            runAfterNextPaint(function () {
                self.initThemeToggle();
            });

            // Smooth Scroll
            this.initSmoothScroll();

            runAfterNextPaint(function () {
                self.initFaqAccordion();
                self.initDetailsGroups();
                self.initCounters();
                self.initReveal();
            });

            runWhenIdle(function () {
                self.initCtaPulse();
            }, 1400);

            runWhenIdle(function () {
                if (document.querySelector('.nexus-single-container, .single-post, #nx-progress-bar')) {
                    self.initProgressBar();
                }

                if (document.querySelector('#article-content') && document.querySelector('#toc-list')) {
                    self.initToc('#article-content', '#toc-list');
                    self.cleanupDuplicateToc();
                }
            }, 1600);
        }
    };

    // Auto-Init
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () { NexusCore.init(); });
    } else {
        NexusCore.init();
    }

    // Global verfügbar machen für manuelle Initialisierung
    window.NexusCore = NexusCore;

})();
