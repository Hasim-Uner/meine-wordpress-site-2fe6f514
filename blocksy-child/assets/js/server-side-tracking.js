/* Server-Side Tracking: Prüftools, Register, Scroll-Regie und Formular-Chips. */
(function () {
	'use strict';

	if (typeof document === 'undefined' || typeof window === 'undefined') {
		return;
	}

	var root = document.querySelector('.hu-sst[data-track-page="server-side-tracking-b2b"]');
	if (!root) {
		return;
	}

	var onViewSwitchCallbacks = [];

	function initTablist(tabSelector, panelSelector, tabAttr, panelAttr, onActivate) {
		var tabs = Array.prototype.slice.call(root.querySelectorAll(tabSelector));
		var panels = Array.prototype.slice.call(root.querySelectorAll(panelSelector));
		if (!tabs.length || !panels.length) {
			return;
		}

		function activate(targetTab, shouldFocus) {
			var key = targetTab.getAttribute(tabAttr);
			if (!key) {
				return;
			}

			tabs.forEach(function (tab) {
				var active = tab === targetTab;
				tab.setAttribute('aria-selected', active ? 'true' : 'false');
				tab.setAttribute('tabindex', active ? '0' : '-1');
			});

			panels.forEach(function (panel) {
				panel.hidden = panel.getAttribute(panelAttr) !== key;
			});

			if (typeof onActivate === 'function') {
				onActivate(targetTab, key);
			}

			if (shouldFocus && typeof targetTab.focus === 'function') {
				targetTab.focus();
			}
		}

		tabs.forEach(function (tab, index) {
			var initialSelected = tab.getAttribute('aria-selected') === 'true';
			tab.setAttribute('tabindex', initialSelected ? '0' : '-1');

			tab.addEventListener('click', function () {
				activate(tab, false);
			});

			tab.addEventListener('keydown', function (event) {
				var nextIndex = -1;
				if (event.key === 'ArrowRight' || event.key === 'ArrowDown') {
					nextIndex = (index + 1) % tabs.length;
				} else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') {
					nextIndex = (index - 1 + tabs.length) % tabs.length;
				} else if (event.key === 'Home') {
					nextIndex = 0;
				} else if (event.key === 'End') {
					nextIndex = tabs.length - 1;
				}

				if (nextIndex !== -1) {
					event.preventDefault();
					activate(tabs[nextIndex], true);
				}
			});
		});
	}

	function initHeroMonitor() {
		var pipeline = root.querySelector('[data-sst-pipeline]');
		var badge = root.querySelector('[data-sst-monitor-badge]');

		initTablist(
			'[data-sst-scenario]',
			'[data-sst-scenario-panel]',
			'data-sst-scenario',
			'data-sst-scenario-panel',
			function (tab, key) {
				if (pipeline) {
					pipeline.setAttribute('data-active-scenario', key);
				}
				if (badge) {
					var label = tab.getAttribute('data-badge');
					if (label) {
						badge.textContent = label;
					}
				}
			}
		);
	}

	function initDiffSwitcher() {
		initTablist(
			'[data-sst-diff-tab]',
			'[data-sst-diff-panel]',
			'data-sst-diff-tab',
			'data-sst-diff-panel'
		);
	}

	function initDualView() {
		var controls = root.querySelector('[data-sst-dual-controls]');
		var container = root.querySelector('[data-sst-dual-container]');
		if (!controls || !container) {
			return;
		}

		var buttons = Array.prototype.slice.call(controls.querySelectorAll('[data-sst-view]'));
		var businessPanes = Array.prototype.slice.call(container.querySelectorAll('[data-view-role="business"]'));
		var techPanes = Array.prototype.slice.call(container.querySelectorAll('[data-view-role="tech"]'));

		function setView(view) {
			container.setAttribute('data-sst-dual-view', view);

			buttons.forEach(function (btn) {
				btn.setAttribute('aria-pressed', btn.getAttribute('data-sst-view') === view ? 'true' : 'false');
			});

			businessPanes.forEach(function (pane) {
				if (view === 'tech') {
					pane.setAttribute('aria-hidden', 'true');
				} else {
					pane.removeAttribute('aria-hidden');
				}
			});

			techPanes.forEach(function (pane) {
				if (view === 'business') {
					pane.setAttribute('aria-hidden', 'true');
				} else {
					pane.removeAttribute('aria-hidden');
				}
			});

			Array.prototype.forEach.call(container.querySelectorAll('[data-sst-reveal]'), function (node) {
				node.setAttribute('data-sst-revealed', 'true');
			});

			onViewSwitchCallbacks.forEach(function (cb) {
				cb();
			});
		}

		buttons.forEach(function (btn) {
			btn.addEventListener('click', function () {
				var next = btn.getAttribute('data-sst-view') || 'all';
				setView(next);
			});
		});
	}

	function initFormChips() {
		var group = root.querySelector('[data-sst-chips]');
		var textarea = root.querySelector('#contact-message');
		var form = root.querySelector('[data-contact-form]');
		if (!group || !textarea) {
			return;
		}

		var chips = Array.prototype.slice.call(group.querySelectorAll('[data-sst-chip]'));
		if (!chips.length) {
			return;
		}

		group.hidden = false;

		var activeKeys = [];
		var lastPrefix = '';

		function getChipText(key) {
			for (var i = 0; i < chips.length; i += 1) {
				if (chips[i].getAttribute('data-sst-chip') === key) {
					return chips[i].getAttribute('data-sst-chip-text') || '';
				}
			}
			return '';
		}

		function extractManualText(currentValue, prefix) {
			var trimmed = currentValue.trim();
			if (!trimmed) {
				return '';
			}
			if (!prefix) {
				return trimmed;
			}
			if (currentValue.indexOf(prefix) === 0) {
				return currentValue.slice(prefix.length).trim();
			}
			if (currentValue.indexOf(prefix) !== -1) {
				return currentValue.replace(prefix, '').trim();
			}
			return trimmed;
		}

		function syncTextarea() {
			var lines = activeKeys.map(getChipText).filter(Boolean);
			var nextPrefix = lines.join('\n');
			var manual = extractManualText(textarea.value, lastPrefix);

			if (nextPrefix && manual) {
				textarea.value = nextPrefix + '\n\n' + manual;
			} else if (nextPrefix) {
				textarea.value = nextPrefix;
			} else {
				textarea.value = manual;
			}

			lastPrefix = nextPrefix;
			textarea.dispatchEvent(new Event('input', { bubbles: true }));
		}

		chips.forEach(function (chip) {
			chip.addEventListener('click', function () {
				var key = chip.getAttribute('data-sst-chip');
				if (!key) {
					return;
				}

				var existingIndex = activeKeys.indexOf(key);
				if (existingIndex === -1) {
					activeKeys.push(key);
					chip.setAttribute('aria-pressed', 'true');
				} else {
					activeKeys.splice(existingIndex, 1);
					chip.setAttribute('aria-pressed', 'false');
				}

				syncTextarea();
			});
		});

		if (form) {
			form.addEventListener('reset', function () {
				activeKeys = [];
				lastPrefix = '';
				chips.forEach(function (chip) {
					chip.setAttribute('aria-pressed', 'false');
				});
			});
		}
	}

	function initScrollRegie() {
		var nav = root.querySelector('[data-sst-register]');
		var links = nav ? Array.prototype.slice.call(nav.querySelectorAll('a[href^="#"]')) : [];
		var sections = links
			.map(function (link) {
				var id = link.getAttribute('href').slice(1);
				return id ? document.getElementById(id) : null;
			})
			.filter(Boolean);

		var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		var revealNodes = Array.prototype.slice.call(root.querySelectorAll('[data-sst-reveal]'));
		var chartNodes = Array.prototype.slice.call(root.querySelectorAll('[data-sst-chart]'));

		function sweepVisibility() {
			var limit = window.innerHeight * 0.98;
			revealNodes.forEach(function (node) {
				if (node.getAttribute('data-sst-revealed') !== 'true' && node.getBoundingClientRect().top <= limit) {
					node.setAttribute('data-sst-revealed', 'true');
				}
			});
			chartNodes.forEach(function (node) {
				if (node.getAttribute('data-sst-seen') !== 'true' && node.getBoundingClientRect().top <= limit) {
					node.setAttribute('data-sst-seen', 'true');
				}
			});
		}

		var activeId = '';
		var queued = false;

		function getThreshold() {
			var leiste = document.querySelector('.leiste');
			var headerHeight = leiste ? leiste.getBoundingClientRect().height : 52;
			return Math.max(64, Math.round(headerHeight)) + 48;
		}

		function setActiveSection(nextId) {
			if (!nextId || nextId === activeId) {
				return;
			}
			activeId = nextId;

			links.forEach(function (link) {
				var isCurrent = link.getAttribute('href') === '#' + activeId;
				if (isCurrent) {
					link.setAttribute('aria-current', 'location');
					if (nav && nav.scrollWidth > nav.clientWidth + 2) {
						nav.scrollLeft = Math.max(0, link.offsetLeft - (nav.clientWidth - link.offsetWidth) / 2);
					}
				} else {
					link.removeAttribute('aria-current');
				}
			});

			sections.forEach(function (section) {
				section.classList.toggle('aktiv', section.id === activeId);
			});
		}

		function evaluateScroll() {
			queued = false;
			sweepVisibility();

			if (!sections.length) {
				return;
			}

			var threshold = getThreshold();
			var nextId = sections[0].id;
			var atBottom = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4;

			if (atBottom) {
				nextId = sections[sections.length - 1].id;
			} else {
				sections.forEach(function (section) {
					if (section.getBoundingClientRect().top <= threshold) {
						nextId = section.id;
					}
				});
			}

			setActiveSection(nextId);
		}

		function queueEvaluate() {
			if (queued) {
				return;
			}
			queued = true;
			window.requestAnimationFrame(evaluateScroll);
		}

		onViewSwitchCallbacks.push(queueEvaluate);

		if (reducedMotion || typeof window.IntersectionObserver !== 'function') {
			revealNodes.forEach(function (node) {
				node.setAttribute('data-sst-revealed', 'true');
			});
			chartNodes.forEach(function (node) {
				node.setAttribute('data-sst-seen', 'true');
			});
			evaluateScroll();
			window.addEventListener('scroll', queueEvaluate, { passive: true });
			window.addEventListener('resize', queueEvaluate, { passive: true });
			window.addEventListener('hashchange', queueEvaluate, { passive: true });
			window.addEventListener('load', queueEvaluate, { once: true });
			return;
		}

		sweepVisibility();
		root.setAttribute('data-sst-motion', 'ready');
		evaluateScroll();

		var observer = new window.IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (!entry.isIntersecting) {
						return;
					}
					if (entry.target.hasAttribute('data-sst-reveal')) {
						entry.target.setAttribute('data-sst-revealed', 'true');
					}
					if (entry.target.hasAttribute('data-sst-chart')) {
						entry.target.setAttribute('data-sst-seen', 'true');
					}
					observer.unobserve(entry.target);
				});
			},
			{
				threshold: 0.01,
				rootMargin: '0px'
			}
		);

		revealNodes.forEach(function (node) {
			if (node.getAttribute('data-sst-revealed') !== 'true') {
				observer.observe(node);
			}
		});

		chartNodes.forEach(function (node) {
			if (node.getAttribute('data-sst-seen') !== 'true') {
				observer.observe(node);
			}
		});

		window.addEventListener('scroll', queueEvaluate, { passive: true });
		window.addEventListener('resize', queueEvaluate, { passive: true });
		window.addEventListener('hashchange', queueEvaluate, { passive: true });
		window.addEventListener('load', queueEvaluate, { once: true });
	}

	function init() {
		initHeroMonitor();
		initDiffSwitcher();
		initDualView();
		initFormChips();
		initScrollRegie();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
