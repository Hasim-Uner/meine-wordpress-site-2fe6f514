/**
 * KI-Assistent: the band at the bottom edge with its line, streaming, safe
 * markdown and handover card.
 *
 * Loaded as a module only after the first click on the facade
 * (inc/chat-assistant/facade.php). The history lives in sessionStorage and is
 * sent with every message; the server keeps nothing. No innerHTML anywhere:
 * model text is rendered through createElement/textContent only.
 */

const STORE_KEY = 'hu-chat-v1';
const MAX_CHARS = 2000;
const MAX_USER_TURNS = 20;
const CARD_NOTE = '[Übergabe-Karte mit Name, E-Mail und Zusammenfassung angezeigt]';
/** Least distance between two stops: 44px targets, 52px face. */
const STOP_GAP = 48;

let instance = null;

const SVG = 'http://www.w3.org/2000/svg';
const icon = (paths, size = 20, stroke = 2.2) => {
	const svg = document.createElementNS(SVG, 'svg');
	const set = (node, attrs) => Object.entries(attrs).forEach(([key, value]) => node.setAttribute(key, value));
	set(svg, { viewBox: '0 0 24 24', width: size, height: size, 'aria-hidden': 'true', focusable: 'false', fill: 'none', stroke: 'currentColor', 'stroke-width': stroke, 'stroke-linecap': 'round', 'stroke-linejoin': 'round' });
	for (const d of paths) {
		const path = document.createElementNS(SVG, 'path');
		path.setAttribute('d', d);
		svg.append(path);
	}
	return svg;
};
const arrowIcon = () => icon(['M5 12h13M13 6l6 6-6 6']);
const calendarIcon = () => icon(['M4 6.5A1.5 1.5 0 0 1 5.5 5h13A1.5 1.5 0 0 1 20 6.5v12a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5z', 'M4 10h16M8.5 3v4M15.5 3v4'], 18, 1.8);

const el = (tag, attrs = {}, children = []) => {
	const node = document.createElement(tag);
	for (const [key, value] of Object.entries(attrs)) {
		if (value === false || value === null || value === undefined) continue;
		if (key === 'class') node.className = value;
		else if (key === 'text') node.textContent = value;
		else if (key.startsWith('on')) node.addEventListener(key.slice(2), value);
		else node.setAttribute(key, value === true ? '' : String(value));
	}
	for (const child of [].concat(children)) {
		if (child !== null && child !== undefined && child !== false) node.append(child);
	}
	return node;
};

const storage = {
	read() {
		try {
			const raw = window.sessionStorage.getItem(STORE_KEY);
			const data = raw ? JSON.parse(raw) : null;
			return data && Array.isArray(data.messages) ? data : null;
		} catch (error) {
			return null;
		}
	},
	write(state) {
		try {
			window.sessionStorage.setItem(STORE_KEY, JSON.stringify(state));
		} catch (error) {
			/* Chat keeps working without memory. */
		}
	},
	clear() {
		try {
			window.sessionStorage.removeItem(STORE_KEY);
		} catch (error) {
			/* ignore */
		}
	},
};

/** Internal links and the configured booking links only. Everything else stays text. */
let bookingPrefixes = [];
const safeHref = (href) => {
	try {
		const url = new URL(href, window.location.origin);
		if (url.protocol !== 'https:' && url.protocol !== 'http:') return null;
		if (url.host === window.location.host) return url.href;
		const bare = url.origin + url.pathname;
		return bookingPrefixes.some((prefix) => bare === prefix) ? url.href : null;
	} catch (error) {
		return null;
	}
};
const isExternal = (href) => {
	try {
		return new URL(href, window.location.origin).host !== window.location.host;
	} catch (error) {
		return false;
	}
};
const link = (href, text) => el('a', isExternal(href) ? { href, text, target: '_blank', rel: 'noopener' } : { href, text });

/** Inline markdown: **bold** and [text](url). */
const isBooking = (href) => {
	try {
		const url = new URL(href, window.location.origin);
		return bookingPrefixes.includes(url.origin + url.pathname);
	} catch (error) {
		return false;
	}
};

/** Booking links become a button; cal-embed.js opens it as the Cal.com overlay. */
const bookingButton = (href, label) => el('a', {
	class: 'hu-chat__cta',
	href,
	target: '_blank',
	rel: 'noopener',
	'data-track-action': 'chat_booking',
	'data-track-category': 'lead_gen',
	'data-track-section': 'chat_answer',
}, [calendarIcon(), el('span', { text: label }), arrowIcon()]);

/** Inline markdown: **bold** (may contain links), [text](url) and bare booking URLs. */
const inline = (text) => {
	const out = document.createDocumentFragment();
	const pattern = /\*\*(.+?)\*\*|\[([^\]]+)\]\(([^)\s]+)\)|(https?:\/\/[^\s)<>]+)/g;
	let last = 0;
	let match;
	while ((match = pattern.exec(text))) {
		if (match.index > last) out.append(text.slice(last, match.index));
		if (match[1] !== undefined) {
			const inner = inline(match[1]);
			// A bold wrapper around a lone booking link is decoration, not emphasis.
			const only = inner.childNodes.length === 1 && inner.firstChild.classList?.contains('hu-chat__cta');
			out.append(only ? inner : el('strong', {}, inner));
		} else if (match[2] !== undefined) {
			const href = safeHref(match[3]);
			if (href && isBooking(href)) out.append(bookingButton(href, match[2]));
			else out.append(href ? link(href, match[2]) : match[2]);
		} else {
			const href = safeHref(match[4]);
			if (href && isBooking(href)) out.append(bookingButton(href, 'Termin mit Haşim wählen'));
			else out.append(href ? link(href, match[4]) : match[4]);
		}
		last = pattern.lastIndex;
	}
	if (last < text.length) out.append(text.slice(last));
	return out;
};

/** Block markdown: paragraphs, bullet and numbered lists, headings as bold lines. */
const renderMarkdown = (target, source) => {
	target.replaceChildren();
	const lines = source.replace(/\r/g, '').split('\n');
	let list = null;
	let para = [];
	const flushPara = () => {
		if (para.length) {
			const p = el('p');
			para.forEach((line, i) => {
				if (i) p.append(el('br'));
				p.append(inline(line));
			});
			target.append(p);
			para = [];
		}
	};
	for (const raw of lines) {
		const line = raw.trimEnd();
		const bullet = /^\s*[-*•]\s+(.*)$/.exec(line);
		const numbered = /^\s*\d+[.)]\s+(.*)$/.exec(line);
		const heading = /^#{1,6}\s+(.*)$/.exec(line);
		if (bullet || numbered) {
			flushPara();
			const tag = numbered ? 'ol' : 'ul';
			if (!list || list.tagName.toLowerCase() !== tag) {
				list = el(tag);
				target.append(list);
			}
			list.append(el('li', {}, inline((bullet || numbered)[1])));
			continue;
		}
		list = null;
		if (!line.trim()) {
			flushPara();
			continue;
		}
		if (heading) {
			flushPara();
			target.append(el('p', {}, el('strong', { text: heading[1] })));
			continue;
		}
		para.push(line);
	}
	flushPara();
};

/**
 * Suggested replies travel as the last line of an answer:
 * "Antworten: Neubau | Relaunch". The visitor sees buttons, never the line,
 * also when the model wraps it in code or bold marks.
 */
const REPLY_MARK = 'Antworten:';
const splitReplies = (source) => {
	const cut = source.lastIndexOf('\n') + 1;
	const raw = source.slice(cut).trim();
	const last = raw.replace(/[`*]/g, '').trim();
	if (last.startsWith(REPLY_MARK)) {
		const replies = last.slice(REPLY_MARK.length).split('|').map((part) => part.trim()).filter((part) => part && part.length <= 48).slice(0, 3);
		return { text: source.slice(0, cut).trimEnd(), replies: replies.length > 1 ? replies : [] };
	}
	// The mark is still arriving: hold the fragment back instead of flashing it.
	if (cut && raw && REPLY_MARK.startsWith(last)) return { text: source.slice(0, cut).trimEnd(), replies: [] };
	return { text: source, replies: [] };
};

/** A tap must not raise the on-screen keyboard over the answers. */
const touchFirst = () => window.matchMedia('(pointer: coarse)').matches;
const isWide = () => window.matchMedia('(min-width: 768px)').matches;
const isCalm = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/** Short answers are set large; lists, several paragraphs and long texts one step smaller. */
const isLong = (body) => body.textContent.length > 260 || body.querySelector('ul, ol') !== null || body.querySelectorAll('p').length > 2;

/** Minimal SSE reader over fetch; yields {event, data}. */
async function* readEvents(response) {
	const reader = response.body.getReader();
	const decoder = new TextDecoder();
	let buffer = '';
	for (;;) {
		const { value, done } = await reader.read();
		if (done) break;
		buffer += decoder.decode(value, { stream: true }).replace(/\r\n/g, '\n');
		let boundary;
		while ((boundary = buffer.indexOf('\n\n')) !== -1) {
			const frame = buffer.slice(0, boundary);
			buffer = buffer.slice(boundary + 2);
			const event = /^event: (.+)$/m.exec(frame)?.[1];
			const data = /^data: (.+)$/m.exec(frame)?.[1];
			if (!event || !data) continue; // padding comments
			try {
				yield { event, data: JSON.parse(data) };
			} catch (error) {
				/* skip malformed frame */
			}
		}
	}
}

class Chat {
	constructor(root, cfg) {
		this.root = root;
		this.cfg = cfg;
		this.orb = root.querySelector('.hu-chat__orb');
		this.state = storage.read() || { messages: [] };
		this.busy = false;
		/** One entry per question: { question, node, stop, card }. */
		this.exchanges = [];
		this.at = -1;
		bookingPrefixes = (cfg.booking || []).map((href) => {
			try {
				const url = new URL(href);
				return url.origin + url.pathname;
			} catch (error) {
				return '';
			}
		}).filter(Boolean);
		this.build();
		this.restore();
	}

	build() {
		this.greet = el('h2', { class: 'hu-chat__greet', id: 'hu-chat-greet' });
		this.description = el('p', { class: 'hu-chat__description', text: this.say('Argos kennt Leistungen, Preise und Ablauf. Tippen Sie an, was passt, oder fragen Sie frei.', 'Argos kennt Leistungen, Preise und Ablauf. Tippt an, was passt, oder fragt frei.') });
		this.said = el('p', { class: 'hu-chat__said', id: 'hu-chat-said' });
		this.run = el('span', { class: 'hu-chat__run' });
		this.stops = el('div', { class: 'hu-chat__stops' });
		this.face = this.orb.querySelector('.hu-chat__face').cloneNode(true);
		this.face.setAttribute('aria-hidden', 'true');
		this.eyes = this.face.querySelector('.hu-chat__eyes');
		this.end = el('span', { class: 'hu-chat__end' }, el('span', { text: this.say('Ihre Anfrage', 'Eure Anfrage') }));
		this.rail = el('div', { class: 'hu-chat__rail' }, [this.run, this.stops, this.end, this.face]);
		this.thread = el('div', { class: 'hu-chat__thread' });
		this.replies = el('div', { class: 'hu-chat__replies', role: 'group', 'aria-label': 'Antwortvorschläge', hidden: true });
		this.forward = el('button', { type: 'button', class: 'hu-chat__reply hu-chat__forward', text: 'Weiter im Gespräch', hidden: true, onclick: () => { this.show(this.exchanges.length - 1); this.rest(); } });
		// Live only while an answer arrives; going back to a stop announces nothing.
		this.log = el('div', { class: 'hu-chat__log', role: 'log', 'aria-labelledby': 'hu-chat-said', 'aria-live': 'off', 'aria-relevant': 'additions', tabindex: '-1' }, [this.thread, this.replies, this.forward]);
		this.input = el('textarea', {
			class: 'hu-chat__input',
			rows: 1,
			maxlength: MAX_CHARS,
			placeholder: this.say('Was möchten Sie wissen?', 'Was möchtet ihr wissen?'),
			'aria-label': 'Frage an Argos',
			oninput: () => this.autosize(),
			onkeydown: (event) => {
				if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
					event.preventDefault();
					this.submit();
				}
			},
		});
		this.send = el('button', { type: 'submit', class: 'hu-chat__send', 'aria-label': 'Senden' }, arrowIcon());
		this.form = el('form', { class: 'hu-chat__form', onsubmit: (event) => { event.preventDefault(); this.submit(); } }, [this.input, this.send]);
		this.errorStatus = el('p', { class: 'hu-chat__status', role: 'status', hidden: true });
		this.chips = el('div', { class: 'hu-chat__chips', onpointerover: (event) => this.visit(event), onfocusin: (event) => this.visit(event) });
		const direct = this.cfg.intro?.direct;
		this.direct = direct?.href
			? el('a', { class: 'hu-chat__direct', href: direct.href, text: direct.label, 'data-track-action': 'chat_direct', 'data-track-category': 'lead_gen', 'data-track-section': 'chat_bar' })
			: null;
		this.resetButton = el('button', { type: 'button', class: 'hu-chat__reset', text: 'Neues Gespräch', hidden: true, onclick: () => this.reset() });
		this.bar = el('section', {
			id: 'hu-chat-bar',
			tabindex: '-1',
			class: 'hu-chat__bar tafel tafel--chat',
			'aria-label': 'ARGOS · KI-Projektassistent',
			hidden: true,
			onkeydown: (event) => {
				if (event.key === 'Escape') {
					event.stopPropagation();
					this.close();
				}
			},
		}, [
			el('div', { class: 'hu-chat__top' }, [
				el('div', { class: 'hu-chat__headline' }, [this.greet, this.description, this.said]),
				this.resetButton,
				el('button', { type: 'button', class: 'hu-chat__close', 'aria-label': 'Argos einklappen', onclick: () => this.close() }, icon(['M6 9l6 6 6-6'], 22)),
			]),
			this.rail,
			el('div', { class: 'hu-chat__welcome' }, [this.chips, this.direct]),
			this.log,
			this.form,
			this.errorStatus,
			el('p', { class: 'hu-chat__meta' }, [
				el('span', { class: 'hu-chat__name' }, ['ARGOS', el('span', { 'aria-hidden': 'true', text: '·' })]),
				' KI-Assistent · bitte keine sensiblen Daten · ',
				el('a', { href: this.cfg.privacy, text: 'Datenschutz' }),
			]),
		]);
		this.root.append(this.bar);
		// VisualViewport also accounts for the on-screen keyboard on mobile.
		const fitViewport = () => {
			const viewport = window.visualViewport;
			const height = viewport ? viewport.height : window.innerHeight;
			const keyboard = viewport ? Math.max(0, window.innerHeight - viewport.height - viewport.offsetTop) : 0;
			this.root.style.setProperty('--hu-chat-viewport', `${height}px`);
			this.root.style.setProperty('--hu-chat-keyboard', `${keyboard}px`);
			// A media query would miss the keyboard.
			this.bar.classList.toggle('is-tight', height < 480);
		};
		fitViewport();
		window.addEventListener('resize', fitViewport, { passive: true });
		window.visualViewport?.addEventListener('resize', fitViewport, { passive: true });
		window.visualViewport?.addEventListener('scroll', fitViewport, { passive: true });
		// Also fires when the band opens. A cut-off answer can be scrolled by keyboard.
		const measure = new ResizeObserver(() => {
			// Page fields reached by keyboard scroll clear of the band.
			document.documentElement.style.scrollPaddingBottom = this.bar.hidden ? '' : `${this.bar.offsetHeight}px`;
			this.place();
			this.log.tabIndex = this.log.scrollHeight > this.log.clientHeight + 1 ? 0 : -1;
		});
		[this.bar, this.rail, this.log, this.thread].forEach((node) => measure.observe(node));
		let frame = 0;
		this.gaze = (event) => {
			if (event.pointerType === 'touch' || frame) return;
			frame = window.requestAnimationFrame(() => {
				frame = 0;
				const box = this.face.getBoundingClientRect();
				const dx = event.clientX - box.left - box.width / 2;
				const dy = event.clientY - box.top - box.height / 2;
				const reach = 3 / Math.max(160, Math.hypot(dx, dy));
				this.eyes.style.translate = `${(dx * reach).toFixed(1)}px ${(dy * reach).toFixed(1)}px`;
			});
		};
	}

	/** Agencies are addressed as „ihr“, everyone else as „Sie“. */
	say(formal, informal) {
		return this.cfg.intro?.form === 'ihr' ? informal : formal;
	}

	hasConversation() {
		return this.state.messages.length > 0;
	}

	restore() {
		this.thread.replaceChildren();
		this.stops.replaceChildren();
		this.exchanges = [];
		// Left while the answer was on its way: the question goes back into the input.
		if (this.state.messages[this.state.messages.length - 1]?.role === 'user') {
			this.input.value = String(this.state.messages.pop().text || '');
			this.save();
		}
		for (const message of this.state.messages) {
			if (message.role === 'user') this.begin(String(message.text || ''));
			else if (message.card) this.renderCard(message);
			else if (message.text && message.text !== CARD_NOTE) this.addAnswer(message.text);
		}
		this.sync();
		this.show(this.exchanges.length - 1);
	}

	/** A question opens an exchange: its own page of the log and its own stop on the line. */
	begin(question) {
		const exchange = { question, node: el('div', { class: 'hu-chat__exchange', hidden: true }), card: null };
		exchange.stop = el('button', {
			type: 'button',
			class: 'hu-chat__stop',
			'aria-label': `Zurück zu: ${question}`,
			title: question,
			onclick: () => {
				this.show(this.exchanges.indexOf(exchange));
				this.log.focus({ preventScroll: true });
			},
		});
		this.exchanges.push(exchange);
		this.thread.append(exchange.node);
		this.stops.append(exchange.stop);
		return exchange;
	}

	/** Answers and cards join the latest exchange; a stored conversation may start with one. */
	latest() {
		return this.exchanges[this.exchanges.length - 1] || this.begin('');
	}

	show(index) {
		this.at = index;
		this.exchanges.forEach((exchange, i) => { exchange.node.hidden = i !== index; });
		// Back on the exchange that still waits for its answer: announce it.
		this.log.setAttribute('aria-live', this.busy && index === this.exchanges.length - 1 ? 'polite' : 'off');
		const question = this.exchanges[index]?.question || '';
		this.said.textContent = question ? `${this.say('Sie', 'Ihr')}: ${question}` : '';
		this.said.title = question;
		this.forward.hidden = index === this.exchanges.length - 1;
		this.offerReplies();
		this.place();
		this.settle();
	}

	/** An exchange is read from its start, an open card from its first field. */
	settle() {
		this.log.scrollTop = 0;
		const form = this.exchanges[this.at]?.node.querySelector('.hu-chat__card');
		if (form) this.log.scrollTop = form.getBoundingClientRect().top - this.log.getBoundingClientRect().top - 8;
	}

	/**
	 * Positions on the line. Few stops approach the end in shrinking steps, more
	 * stand evenly, and where not all fit, a window around the shown one remains.
	 */
	place() {
		const width = this.rail.clientWidth;
		const count = this.exchanges.length;
		if (!width) return;
		const last = this.exchanges[count - 1];
		const sent = this.exchanges.some((exchange) => exchange.card?.cardDone);
		const arrived = count > 0 && this.at === count - 1 && !!last.card?.cardDone;
		this.rail.classList.toggle('is-sent', sent);
		this.rail.classList.toggle('is-arrived', arrived);
		if (!count) {
			this.face.style.left = '0px';
			this.run.style.transform = 'scaleX(0)';
			return;
		}
		const half = this.face.offsetWidth / 2;
		const room = () => width - this.end.offsetWidth - 2 * half - 8;
		// Enlarged text on a narrow screen: the ring stays, its label gives way.
		this.rail.classList.remove('is-narrow');
		this.rail.classList.toggle('is-narrow', room() < STOP_GAP);
		const span = Math.max(0, room());
		const shown = Math.min(count, Math.floor(span / STOP_GAP) + 1);
		const start = Math.min(Math.max(this.at - Math.floor(shown / 2), 0), count - shown);
		const curved = shown < 2 || 0.34 * 0.66 ** (shown - 2) * span >= STOP_GAP;
		const step = Math.max(STOP_GAP, span / shown);
		const at = (i) => {
			if (i === count - 1 && last.card) return half + span;
			return half + (curved ? span * (1 - 0.66 ** (i - start)) : step * (i - start));
		};
		this.exchanges.forEach((exchange, i) => {
			const visible = i !== this.at && i >= start && i < start + shown;
			if (visible) exchange.stop.style.left = `${at(i).toFixed(1)}px`;
			else if (exchange.stop === document.activeElement) this.log.focus({ preventScroll: true });
			exchange.stop.hidden = !visible;
		});
		const filled = sent ? width : start + shown < count ? half + span : at(count - 1);
		this.face.style.left = `${(arrived ? width - 2 * half : at(this.at) - half).toFixed(1)}px`;
		this.run.style.transform = `scaleX(${(filled / width).toFixed(4)})`;
	}

	/** On wide screens the face drives to the entry under the pointer or focus. */
	visit(event) {
		const chip = event.target.closest('.hu-chat__chip');
		if (!chip || !isWide()) return;
		const ring = chip.getBoundingClientRect().left - this.rail.getBoundingClientRect().left + 9;
		this.face.style.left = `${ring - this.face.offsetWidth / 2}px`;
	}

	/** Head, entries and reset follow the conversation state. */
	sync() {
		const talking = this.hasConversation();
		this.bar.classList.toggle('is-talking', talking);
		this.greet.hidden = talking;
		this.description.hidden = talking;
		this.resetButton.hidden = !talking;
		this.chips.replaceChildren();
		if (talking) return;
		for (const chip of this.cfg.intro?.chips || []) {
			const attrs = {
				class: 'hu-chat__chip',
				'data-track-action': chip.track || 'chat_starter',
				'data-track-category': chip.href ? 'lead_gen' : 'engagement',
				'data-track-section': 'chat_bar',
				text: chip.label,
			};
			this.chips.append(chip.href
				? el('a', { ...attrs, href: chip.href, ...(isExternal(chip.href) ? { target: '_blank', rel: 'noopener' } : {}) })
				: el('button', { ...attrs, type: 'button', onclick: () => this.submit(chip.send) }));
		}
	}

	/** Reply buttons belong to the latest answer only. */
	offerReplies() {
		const last = this.state.messages[this.state.messages.length - 1];
		const replies = !this.busy && this.at === this.exchanges.length - 1 && last?.role === 'assistant' && !last.card ? splitReplies(String(last.text || '')).replies : [];
		this.replies.replaceChildren(...replies.map((label) => el('button', {
			type: 'button',
			class: 'hu-chat__reply',
			text: label,
			'data-track-action': 'chat_reply',
			'data-track-category': 'engagement',
			'data-track-section': 'chat_answer',
			onclick: () => this.submit(label),
		})));
		this.replies.hidden = replies.length === 0;
	}

	/** The welcome stays readable immediately, including with reduced motion. */
	typeGreeting() {
		if (this.hasConversation()) return;
		this.greet.textContent = this.cfg.intro?.greeting || 'Wo hakt es gerade?';
	}

	cyclePlaceholder() {
		this.input.placeholder = this.hasConversation() ? 'Antwort schreiben …' : this.say('Was möchten Sie wissen?', 'Was möchtet ihr wissen?');
	}

	addAnswer(text) {
		const body = el('div', { class: 'hu-chat__text' });
		this.latest().node.append(el('div', { class: 'hu-chat__msg hu-chat__msg--assistant' }, body));
		this.renderAnswer(body, text);
		return body;
	}

	renderAnswer(body, text) {
		renderMarkdown(body, splitReplies(text).text);
		body.classList.toggle('is-long', isLong(body));
	}

	/** Buttons vanish once tapped; keep the focus inside the band. */
	rest(quiet = touchFirst()) {
		(!quiet ? this.input : this.hasConversation() ? this.log : this.bar).focus({ preventScroll: true });
	}

	autosize() {
		this.input.style.height = 'auto';
		this.input.style.height = Math.min(this.input.scrollHeight, 140) + 'px';
		this.form.classList.toggle('has-text', this.input.value.trim() !== '');
	}

	save() {
		storage.write(this.state);
	}

	/** Auto-open (scroll trigger) never moves focus, so no keyboard pops up. */
	open(opts = {}) {
		if (!this.bar.hidden) return this;
		this.typeGreeting();
		this.cyclePlaceholder();
		this.returnTo = opts.returnTo || this.orb;
		this.bar.hidden = false;
		this.bar.classList.toggle('is-auto', !!opts.auto);
		this.root.classList.add('is-open');
		this.orb.setAttribute('aria-expanded', 'true');
		this.autosize();
		this.place();
		this.settle();
		if (!isCalm()) window.addEventListener('pointermove', this.gaze, { passive: true });
		if (!opts.auto) window.requestAnimationFrame(() => (touchFirst() ? this.bar : this.input).focus({ preventScroll: true }));
		return this;
	}

	close() {
		const hadFocus = this.bar.contains(document.activeElement);
		this.bar.hidden = true;
		window.removeEventListener('pointermove', this.gaze);
		this.root.classList.remove('is-open');
		this.orb.setAttribute('aria-expanded', 'false');
		if (!hadFocus) return;
		// Back to whatever opened the chat; the launcher may be hidden at the footer.
		const target = this.returnTo && this.returnTo.isConnected ? this.returnTo : this.orb;
		target.focus();
		if (document.activeElement !== target) this.orb.focus();
	}

	reset() {
		if (this.busy) return;
		this.state = { messages: [] };
		storage.clear();
		this.errorStatus.hidden = true;
		this.errorStatus.textContent = '';
		this.restore();
		this.typeGreeting();
		this.cyclePlaceholder();
		this.input.focus({ preventScroll: true });
	}

	setBusy(busy) {
		this.busy = busy;
		this.send.disabled = busy;
		this.bar.classList.toggle('is-busy', busy);
	}

	/** Plain role/text turns only; cards travel as a fixed note. */
	payloadMessages() {
		return this.state.messages
			.filter((m) => m.role === 'user' || m.role === 'assistant')
			.map((m) => ({ role: m.role, text: m.card ? CARD_NOTE : String(m.text || '') }))
			.filter((m) => m.text.trim());
	}

	async submit(preset) {
		if (this.busy) return;
		const text = (preset ?? this.input.value).trim().slice(0, MAX_CHARS);
		if (!text) return;
		const turns = this.state.messages.filter((m) => m.role === 'user').length;
		if (turns >= MAX_USER_TURNS) {
			this.errorStatus.textContent = `Dieses Gespräch ist lang geworden. Bitte beginnen Sie ein neues Gespräch oder schreiben Sie direkt an ${this.cfg.contact}.`;
			this.errorStatus.hidden = false;
			return;
		}
		this.input.value = '';
		this.autosize();
		this.state.messages.push({ role: 'user', text });
		this.busy = true;
		this.save();
		this.sync();
		this.cyclePlaceholder();
		this.begin(text);
		this.show(this.exchanges.length - 1);
		if (preset !== undefined) this.rest();
		await this.ask();
	}

	async ask() {
		this.errorStatus.hidden = true;
		this.errorStatus.textContent = '';
		this.setBusy(true);
		const exchange = this.latest();
		const body = this.addAnswer('');
		body.parentElement.classList.add('is-typing');
		body.append(el('span', { class: 'hu-chat__typing', text: 'Argos sieht nach …' }));
		// Announce the finished answer once instead of every streamed fragment.
		this.log.setAttribute('aria-live', 'polite');
		this.log.setAttribute('aria-busy', 'true');
		let answer = '';
		let card = null;
		let failed = '';
		try {
			const headers = { 'Content-Type': 'application/json', Accept: 'text/event-stream' };
			if (this.cfg.nonce) headers['X-WP-Nonce'] = this.cfg.nonce;
			const response = await fetch(this.cfg.endpoint, {
				method: 'POST',
				credentials: 'same-origin',
				cache: 'no-store',
				headers,
				body: JSON.stringify({ messages: this.payloadMessages(), page: this.cfg.page }),
			});
			const type = response.headers.get('Content-Type') || '';
			if (!response.ok || !type.startsWith('text/event-stream') || !response.body) {
				let message = '';
				try {
					message = (await response.json()).message || '';
				} catch (error) {
					/* non-JSON error */
				}
				throw new Error(message || `Der Assistent ist gerade nicht erreichbar. Schreiben Sie bitte an ${this.cfg.contact}.`);
			}
			for await (const { event, data } of readEvents(response)) {
				if (event === 'text' && typeof data.text === 'string') {
					answer += data.text;
					body.parentElement.classList.remove('is-typing');
					this.renderAnswer(body, answer);
				} else if (event === 'tool' && data.name === 'anfrage_uebergeben' && data.input) {
					card = data.input;
				} else if (event === 'error') {
					failed = data.text || 'Der Assistent ist gerade nicht erreichbar.';
				}
			}
		} catch (error) {
			failed = error.message || 'Der Assistent ist gerade nicht erreichbar.';
		}
		body.parentElement.classList.remove('is-typing');
		if (failed && !answer && !card) {
			this.errorStatus.textContent = failed;
			this.errorStatus.hidden = false;
			exchange.node.remove();
			exchange.stop.remove();
			this.exchanges.pop();
			// The turn goes back into the input so the visitor can resend it.
			const lost = this.state.messages.pop();
			if (lost && lost.role === 'user' && !this.input.value) this.input.value = lost.text;
			this.save();
			this.sync();
			this.cyclePlaceholder();
			if (this.at >= this.exchanges.length) this.show(this.exchanges.length - 1);
			else this.show(this.at);
		} else {
			if (answer) {
				this.state.messages.push({ role: 'assistant', text: answer });
			} else {
				body.parentElement.remove();
			}
			if (card) {
				const message = { role: 'assistant', card, cardDone: false };
				this.state.messages.push(message);
				this.renderCard(message);
				this.place();
				if (!exchange.node.hidden) this.settle();
			}
			this.save();
		}
		this.log.removeAttribute('aria-busy');
		this.setBusy(false);
		this.offerReplies();
		this.autosize();
		const active = document.activeElement;
		if (!this.bar.hidden && (this.form.contains(active) || active === document.body || (active === this.log && !this.hasConversation()))) {
			if (card && !exchange.node.hidden) exchange.node.querySelector('.hu-chat__card h3').focus({ preventScroll: true });
			else this.rest();
		}
	}

	renderCard(message) {
		const card = message.card;
		const exchange = this.latest();
		exchange.card = message;
		if (message.cardDone) {
			exchange.node.append(this.confirmation(message));
			return;
		}
		const id = 'hu-chat-card-' + Math.random().toString(36).slice(2, 8);
		const field = (name, label, value, type = 'text', required = false) => el('label', { class: 'hu-chat__field' }, [
			el('span', { text: label + (required ? '' : ' (optional)') }),
			el('input', { type, name, value: value || '', required, autocomplete: name === 'email' ? 'email' : name === 'firma' ? 'organization' : 'name', maxlength: name === 'firma' ? 160 : 120 }),
		]);
		const status = el('p', { class: 'hu-chat__card-status', role: 'status' });
		const form = el('form', { class: 'hu-chat__card', 'aria-labelledby': id + '-h' }, [
			el('h3', { id: id + '-h', tabindex: '-1', text: 'Anfrage an Haşim Üner' }),
			el('p', { class: 'hu-chat__card-sub', text: 'Kurz prüfen und bei Bedarf ändern. Gesendet wird erst mit dem Klick unten.' }),
			field('name', 'Name', card.name, 'text', true),
			field('email', 'E-Mail', card.email, 'email', true),
			field('firma', 'Firma', card.firma),
			el('label', { class: 'hu-chat__field hu-chat__field--wide' }, [
				el('span', { text: 'Worum es geht' }),
				el('textarea', { name: 'zusammenfassung', rows: 4, maxlength: 1500, required: true, text: card.zusammenfassung || '' }),
			]),
			el('div', { class: 'hu-chat__card-end' }, [
				el('label', { class: 'hu-chat__check' }, [
					el('input', { type: 'checkbox', name: 'verlauf' }),
					el('span', { text: 'Gesprächsverlauf mitsenden' }),
				]),
				el('label', { class: 'hu-chat__check' }, [
					el('input', { type: 'checkbox', name: 'consent', required: true }),
					el('span', {}, ['Ich stimme zu, dass meine Angaben zur Bearbeitung meiner Anfrage verarbeitet werden. Mehr dazu in der ', el('a', { href: this.cfg.privacy, text: 'Datenschutzerklärung' }), '.']),
				]),
				el('input', { type: 'text', name: 'company_website', tabindex: '-1', autocomplete: 'off', class: 'hu-chat__hp', 'aria-hidden': 'true' }),
				el('div', { class: 'hu-chat__card-actions' }, [
					el('button', { type: 'submit', class: 'hu-chat__primary', text: 'Anfrage senden', 'data-track-action': 'chat_handover_submit', 'data-track-category': 'lead_gen', 'data-track-section': 'chat_bar' }),
				]),
				this.cfg.promise ? el('p', { class: 'hu-chat__card-sub', text: `Unverbindlich. Haşim antwortet ${this.cfg.promise}.` }) : null,
				status,
			]),
		]);
		form.addEventListener('submit', (event) => {
			event.preventDefault();
			this.handover(form, message, status);
		});
		exchange.node.append(form);
	}

	/** End of the line; replaces the form once it is sent. */
	confirmation(message) {
		return el('div', { class: 'hu-chat__done', tabindex: '-1' }, [
			el('h3', { text: 'Die Anfrage ist bei Haşim.' }),
			el('p', { text: message.doneText || 'Danke, Ihre Anfrage ist angekommen.' }),
			message.card.email ? el('p', { class: 'hu-chat__card-sub', text: `Die Antwort geht an ${message.card.email}.` }) : null,
			this.cfg.projects ? el('p', {}, el('a', { href: this.cfg.projects, text: 'Bis dahin: Projekte ansehen' })) : null,
		]);
	}

	async handover(form, message, status) {
		const card = message.card;
		const button = form.querySelector('button[type="submit"]');
		const data = new FormData(form);
		button.disabled = true;
		status.textContent = 'Wird gesendet …';
		const includeLog = data.get('verlauf') === 'on';
		const payload = {
			name: String(data.get('name') || '').trim(),
			email: String(data.get('email') || '').trim(),
			firma: String(data.get('firma') || '').trim(),
			weg: card.weg,
			zusammenfassung: String(data.get('zusammenfassung') || '').trim(),
			naechster_schritt: card.naechster_schritt || '',
			page: this.cfg.page,
			company_website: String(data.get('company_website') || ''),
			verlauf_mitsenden: includeLog,
			verlauf: includeLog ? this.payloadMessages().filter((m) => m.text !== CARD_NOTE).map((m) => (m.role === 'assistant' ? { ...m, text: splitReplies(m.text).text } : m)) : [],
		};
		try {
			const headers = { 'Content-Type': 'application/json' };
			if (this.cfg.nonce) headers['X-WP-Nonce'] = this.cfg.nonce;
			const response = await fetch(this.cfg.handover, { method: 'POST', credentials: 'same-origin', headers, body: JSON.stringify(payload) });
			const result = await response.json().catch(() => ({}));
			if (!response.ok || !result.ok) throw new Error(result.error || result.message || '');
			message.cardDone = true;
			message.doneText = result.message || '';
			message.card = { ...card, name: payload.name, email: payload.email, firma: payload.firma, zusammenfassung: payload.zusammenfassung };
			this.save();
			const done = this.confirmation(message);
			form.replaceWith(done);
			this.place();
			if (done.checkVisibility?.() ?? !this.bar.hidden) {
				this.settle();
				done.focus({ preventScroll: true });
			}
		} catch (error) {
			status.textContent = error.message || `Senden hat nicht geklappt. Bitte direkt an ${this.cfg.contact} schreiben.`;
			button.disabled = false;
		}
	}
}

export function mount(root, cfg) {
	if (!instance) instance = new Chat(root, cfg);
	return instance;
}
