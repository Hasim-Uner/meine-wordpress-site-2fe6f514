/**
 * Interaktive Signal-Modelle, Graphen und Entscheidungsfuehrung fuer /ga4-tracking-setup/.
 *
 * Reine Browser-Logik ohne Cookies, Speicher oder Netzwerkaufrufe.
 * Bei deaktiviertem JavaScript bleiben alle Inhalte und der Grundpreis sichtbar.
 */
(function () {
	'use strict';

	if (typeof document === 'undefined') {
		return;
	}

	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	if (!reduceMotion) {
		document.documentElement.classList.add('ga4-motion-ready');
	}

	function parseJsonAttr(el, attr) {
		if (!el) {
			return null;
		}
		var raw = el.getAttribute(attr);
		if (!raw) {
			return null;
		}
		try {
			return JSON.parse(raw);
		} catch (e) {
			return null;
		}
	}

	function each(list, fn) {
		Array.prototype.forEach.call(list, fn);
	}

	/* ── 1. Scroll-Reveal & Kapitel-Nummer-Aktivierung ────────────────── */
	(function initScrollMotion() {
		var reveals = document.querySelectorAll('.ga4-page .ga4-reveal');
		var sections = document.querySelectorAll('.ga4-page section[id]');

		if (reduceMotion || !('IntersectionObserver' in window)) {
			each(reveals, function (el) {
				el.classList.add('is-visible');
			});
			if (sections.length) {
				sections[0].classList.add('aktiv');
			}
			return;
		}

		function markInView() {
			var limit = window.innerHeight + 80;
			each(reveals, function (el) {
				if (el.classList.contains('is-visible')) {
					return;
				}
				var rect = el.getBoundingClientRect();
				if (rect.top <= limit) {
					el.classList.add('is-visible');
					revealObserver.unobserve(el);
				}
			});
		}

		var revealObserver = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-visible');
						revealObserver.unobserve(entry.target);
					}
				});
			},
			{ rootMargin: '0px 0px 80px 0px', threshold: 0.01 }
		);

		each(reveals, function (el) {
			revealObserver.observe(el);
		});

		markInView();
		window.addEventListener('hashchange', markInView, { passive: true });
		window.addEventListener('scroll', markInView, { passive: true });

		if (sections.length) {
			sections[0].classList.add('aktiv');
			var chapterObserver = new IntersectionObserver(
				function (entries) {
					entries.forEach(function (entry) {
						if (entry.isIntersecting) {
							each(sections, function (sec) {
								sec.classList.toggle('aktiv', sec === entry.target);
							});
						}
					});
				},
				{ rootMargin: '-28% 0px -55% 0px' }
			);
			each(sections, function (sec) {
				chapterObserver.observe(sec);
			});
		}
	}());

	/* ── 2. Hero Signal-Pruefstand ────────────────────────────────────── */
	(function initHeroMonitor() {
		var root = document.querySelector('[data-ga4-monitor]');
		var scenarios = parseJsonAttr(root, 'data-ga4-monitor');
		if (!root || !scenarios) {
			return;
		}

		var tabs = root.querySelectorAll('[data-monitor-tab]');
		var tagEl = root.querySelector('[data-monitor-tag]');
		var flowEl = root.querySelector('[data-monitor-flow]');
		var stepEls = root.querySelectorAll('.ga4-m-step');
		var verdictEl = root.querySelector('[data-monitor-verdict]');
		var order = ['valid', 'invalid', 'denied'];
		var activeKey = 'valid';
		var paused = false;
		var timerId = 0;

		function applyScenario(key) {
			var data = scenarios[key];
			if (!data) {
				return;
			}
			activeKey = key;

			each(tabs, function (tab) {
				var isCurrent = tab.getAttribute('data-monitor-tab') === key;
				tab.classList.toggle('is-active', isCurrent);
				tab.setAttribute('aria-selected', isCurrent ? 'true' : 'false');
			});

			if (tagEl) {
				tagEl.textContent = data.tag || '';
			}
			if (flowEl) {
				flowEl.setAttribute('data-tone', data.tone || 'ok');
			}
			if (verdictEl) {
				verdictEl.textContent = data.verdict || '';
				verdictEl.setAttribute('data-tone', data.tone || 'ok');
			}

			each(stepEls, function (stepEl, idx) {
				var item = data.steps && data.steps[idx];
				if (!item) {
					return;
				}
				stepEl.setAttribute('data-tone', item.tone || 'ok');
				var code = stepEl.querySelector('.ga4-m-step__code');
				var state = stepEl.querySelector('.ga4-m-step__state');
				var badge = stepEl.querySelector('.ga4-m-step__badge');
				if (code) {
					code.textContent = item.code || '';
				}
				if (state) {
					state.textContent = item.state || '';
				}
				if (badge) {
					badge.textContent = item.badge || '';
				}
			});
		}

		each(tabs, function (tab) {
			tab.addEventListener('click', function () {
				paused = true;
				if (timerId) {
					window.clearInterval(timerId);
					timerId = 0;
				}
				applyScenario(tab.getAttribute('data-monitor-tab') || 'valid');
			});
		});

		root.addEventListener('mouseenter', function () {
			paused = true;
		});
		root.addEventListener('mouseleave', function () {
			if (timerId) {
				paused = false;
			}
		});
		root.addEventListener('focusin', function () {
			paused = true;
		});

		if (!reduceMotion) {
			timerId = window.setInterval(function () {
				if (paused || document.hidden) {
					return;
				}
				var nextIndex = (order.indexOf(activeKey) + 1) % order.length;
				applyScenario(order[nextIndex]);
			}, 5500);
		}
	}());

	/* ── 3. Vorher / Nachher / Ausbau Vergleichs-Graph ────────────────── */
	(function initDiagnosisChart() {
		var root = document.querySelector('[data-ga4-diagnosis]');
		var states = parseJsonAttr(root, 'data-ga4-diagnosis');
		if (!root || !states) {
			return;
		}

		var buttons = root.querySelectorAll('[data-diag-mode]');
		var badgeEl = root.querySelector('[data-diag-badge]');
		var adsBar = root.querySelector('[data-diag-ads-bar]');
		var adsLabel = root.querySelector('[data-diag-ads-label]');
		var blindBar = root.querySelector('[data-diag-blind-bar]');
		var blindLabel = root.querySelector('[data-diag-blind-label]');
		var ceoTitle = root.querySelector('[data-diag-ceo-title]');
		var ceoText = root.querySelector('[data-diag-ceo-text]');
		var techTitle = root.querySelector('[data-diag-tech-title]');
		var techText = root.querySelector('[data-diag-tech-text]');

		function applyMode(mode) {
			var state = states[mode];
			if (!state) {
				return;
			}

			each(buttons, function (btn) {
				var active = btn.getAttribute('data-diag-mode') === mode;
				btn.classList.toggle('is-active', active);
				btn.setAttribute('aria-selected', active ? 'true' : 'false');
			});

			if (badgeEl) {
				badgeEl.textContent = state.badge || '';
			}
			if (adsBar) {
				adsBar.style.setProperty('--fill', String(state.adsWidth || '0.58'));
				adsBar.classList.toggle('is-over', Boolean(state.adsOver));
			}
			if (adsLabel) {
				adsLabel.textContent = state.adsLabel || '';
			}
			if (blindBar) {
				blindBar.style.setProperty('--fill', String(state.blindWidth || '0.2'));
			}
			if (blindLabel) {
				blindLabel.textContent = state.blindLabel || '';
			}
			if (ceoTitle) {
				ceoTitle.textContent = state.ceoTitle || '';
			}
			if (ceoText) {
				ceoText.textContent = state.ceoText || '';
			}
			if (techTitle) {
				techTitle.textContent = state.techTitle || '';
			}
			if (techText) {
				techText.textContent = state.techText || '';
			}
		}

		each(buttons, function (btn) {
			btn.addEventListener('click', function () {
				applyMode(btn.getAttribute('data-diag-mode') || 'vorher');
			});
		});
	}());

	/* ── 4. Dual-Perspektiv Architektur-Pipeline ──────────────────────── */
	(function initArchitecturePipeline() {
		var board = document.querySelector('[data-ga4-arch]');
		var nodes = parseJsonAttr(board, 'data-ga4-arch');
		if (!board || !Array.isArray(nodes) || !nodes.length) {
			return;
		}

		var section = board.closest('section') || document;
		var viewBtns = section.querySelectorAll('[data-arch-view]');
		var nodeBtns = board.querySelectorAll('[data-arch-node]');
		var eyebrowEl = board.querySelector('[data-arch-eyebrow]');
		var titleEl = board.querySelector('[data-arch-title]');
		var textEl = board.querySelector('[data-arch-text]');
		var checkEl = board.querySelector('[data-arch-check]');
		var codeEl = board.querySelector('[data-arch-code]');

		var currentView = 'ceo';
		var currentIdx = 0;

		function renderInspector() {
			var node = nodes[currentIdx];
			if (!node) {
				return;
			}
			var isTech = currentView === 'tech';

			each(viewBtns, function (btn) {
				var active = btn.getAttribute('data-arch-view') === currentView;
				btn.classList.toggle('is-active', active);
				btn.setAttribute('aria-selected', active ? 'true' : 'false');
			});

			each(nodeBtns, function (btn, idx) {
				var active = idx === currentIdx;
				btn.classList.toggle('is-active', active);
				btn.setAttribute('aria-selected', active ? 'true' : 'false');
			});

			if (eyebrowEl) {
				eyebrowEl.textContent =
					'Station ' +
					(node.nr || '') +
					' · ' +
					(node.label || '') +
					' · ' +
					(isTech ? 'Techniker-Sicht' : 'Geschäftsführer-Sicht');
			}
			if (titleEl) {
				titleEl.textContent = isTech ? (node.techTitle || '') : (node.ceoTitle || '');
			}
			if (textEl) {
				textEl.textContent = isTech ? (node.techText || '') : (node.ceoText || '');
			}
			if (checkEl) {
				checkEl.textContent = isTech ? (node.role || '') : (node.ceoCheck || '');
			}
			if (codeEl) {
				codeEl.textContent = node.techCode || '';
			}
		}

		each(viewBtns, function (btn) {
			btn.addEventListener('click', function () {
				currentView = btn.getAttribute('data-arch-view') === 'tech' ? 'tech' : 'ceo';
				renderInspector();
			});
		});

		each(nodeBtns, function (btn) {
			btn.addEventListener('click', function () {
				var idx = parseInt(btn.getAttribute('data-arch-node') || '0', 10);
				if (!Number.isNaN(idx) && nodes[idx]) {
					currentIdx = idx;
					renderInspector();
				}
			});
		});
	}());

	/* ── 5. Interaktiver QA-Testfall-Pruefstand ───────────────────────── */
	(function initQaRunner() {
		var runner = document.querySelector('.ga4-qa-runner');
		if (!runner) {
			return;
		}

		var rows = runner.querySelectorAll('[data-qa-row]');
		var runBtn = runner.querySelector('[data-qa-run]');
		var summaryEl = runner.querySelector('[data-qa-summary]');
		var timers = [];

		function updateSummary() {
			if (!summaryEl) {
				return;
			}
			var passed = runner.querySelectorAll('.ga4-qa-row.is-passed').length;
			summaryEl.textContent = passed === rows.length
				? rows.length + ' / ' + rows.length + ' Prüffälle bestanden'
				: passed + ' / ' + rows.length + ' Prüffälle geprüft · Rest spezifiziert';
		}

		function passRow(row) {
			row.classList.add('is-passed');
			var badge = row.querySelector('[data-qa-badge]');
			if (badge) {
				badge.textContent = 'Bestanden';
			}
		}

		each(rows, function (row) {
			row.addEventListener('click', function () {
				each(rows, function (other) {
					other.classList.toggle('is-active', other === row);
				});
				passRow(row);
				updateSummary();
			});
		});

		if (runBtn) {
			runBtn.addEventListener('click', function () {
				timers.forEach(window.clearTimeout);
				timers = [];

				if (reduceMotion) {
					each(rows, function (row) {
						row.classList.remove('is-active');
						passRow(row);
					});
					updateSummary();
					return;
				}

				each(rows, function (row) {
					row.classList.remove('is-passed', 'is-active');
					var badge = row.querySelector('[data-qa-badge]');
					if (badge) {
						badge.textContent = 'Läuft …';
					}
				});

				each(rows, function (row, index) {
					var id = window.setTimeout(function () {
						each(rows, function (other) {
							other.classList.toggle('is-active', other === row);
						});
						passRow(row);
						updateSummary();
					}, (index + 1) * 280);
					timers.push(id);
				});
			});
		}
	}());

	/* ── 6. 3-Klick-Stufen-Finder + Messleiter-Synchronisation ────────── */
	(function initStageFinder() {
		var finder = document.querySelector('[data-ga4-finder]');
		var stages = parseJsonAttr(finder, 'data-stages');
		if (!finder || !stages) {
			return;
		}

		var answers = {
			setup: 'fresh',
			channels: 'ads_only',
			goal: 'leads'
		};

		var tagEl = finder.querySelector('[data-finder-tag]');
		var nameEl = finder.querySelector('[data-finder-name]');
		var priceEl = finder.querySelector('[data-finder-price]');
		var weeksEl = finder.querySelector('[data-finder-weeks]');
		var scopeEl = finder.querySelector('[data-finder-scope]');
		var rationaleEl = finder.querySelector('[data-finder-rationale]');
		var sstEl = finder.querySelector('[data-finder-sst]');
		var ladderRows = document.querySelectorAll('.ga4-page .messleiter-stufen .stufe');

		function resolveStageKey() {
			if (answers.goal === 'crm') {
				return 'individual';
			}
			if (answers.channels === 'ads_meta') {
				return 'pro';
			}
			if (answers.setup === 'browser_limits') {
				return 'standard';
			}
			return 'measurement';
		}

		function updateFinder() {
			var key = resolveStageKey();
			var stage = stages[key];
			if (!stage) {
				return;
			}

			if (tagEl) {
				tagEl.textContent = 'Empfehlung · Stufe ' + stage.stage;
			}
			if (nameEl) {
				nameEl.textContent = stage.name || '';
			}
			if (priceEl) {
				priceEl.textContent = stage.price || '';
			}
			if (weeksEl) {
				weeksEl.textContent = stage.weeks || '';
			}
			if (scopeEl) {
				scopeEl.textContent = stage.scope || '';
			}
			if (rationaleEl) {
				rationaleEl.textContent = stage.rationale || '';
			}
			if (sstEl) {
				if (stage.showSst) {
					sstEl.removeAttribute('hidden');
				} else {
					sstEl.setAttribute('hidden', '');
				}
			}

			each(ladderRows, function (row, index) {
				row.classList.toggle('is-recommended', index + 1 === Number(stage.stage));
			});
		}

		var optionButtons = finder.querySelectorAll('button[data-q][data-v]');
		each(optionButtons, function (btn) {
			btn.addEventListener('click', function () {
				var q = btn.getAttribute('data-q');
				var v = btn.getAttribute('data-v');
				if (!q || !v) {
					return;
				}
				answers[q] = v;

				each(finder.querySelectorAll('button[data-q="' + q + '"]'), function (peer) {
					var selected = peer === btn;
					peer.classList.toggle('is-active', selected);
					peer.setAttribute('aria-pressed', selected ? 'true' : 'false');
				});

				updateFinder();
			});
		});

		updateFinder();
	}());

	/* ── 7. FAQ-Accordion-Fallback (ohne natives details[name]) ───────── */
	(function initFaqFallback() {
		var details = document.querySelectorAll('.ga4-page .fragen[data-faq-group] details');
		if (!details.length || ('name' in HTMLDetailsElement.prototype)) {
			return;
		}

		each(details, function (item) {
			item.addEventListener('toggle', function () {
				if (!item.open) {
					return;
				}
				each(details, function (other) {
					if (other !== item) {
						other.open = false;
					}
				});
			});
		});
	}());
}());
