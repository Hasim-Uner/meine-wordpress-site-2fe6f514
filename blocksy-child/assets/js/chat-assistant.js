/**
 * KI-Assistent: the band at the bottom edge with its line, streaming, safe
 * markdown, booking card and handover card.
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
/** Times shown before „Mehr Zeiten“. */
const TIMES_SHOWN = 8;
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
const topics = {
	inbox: ['M3 14l3.2-9h11.6l3.2 9v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z', 'M3 14h5l1.5 2h5l1.5-2h5', 'M12 2v9m-3-3 3 3 3-3'],
	site: ['M10 19H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v6M3 9h18M6 6.5h.2M9 6.5h.2', 'M13 12l8 3.5-3.5 1.7L16 21z'],
	chart: ['M4 20v-4m5 4v-7m5 7v-4m5 4V10', 'M3 11l6-5 5 4 7-7m-5 0h5v5'],
};
const checkIcon = () => icon(['M5 12.5l4.5 4.5L19 7.5'], 18, 2.4);
const calendarIcon = () => icon(['M4 6.5A1.5 1.5 0 0 1 5.5 5h13A1.5 1.5 0 0 1 20 6.5v12a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5z', 'M4 10h16M8.5 3v4M15.5 3v4'], 18, 1.8);

/** Cards are stored as `card` (enquiry) or `termin` (booking), never as text. */
const isCard = (message) => !!(message?.card || message?.termin);
const cardNote = (message, pending) => {
	if (message.card) return CARD_NOTE;
	if (pending && !message.cardDone) return `[Buchung für ${pending} abgeschickt, Ausgang unklar]`;
	return message.cardDone ? `[Der Besucher hat selbst gebucht: ${message.wann || 'Termin'}]` : '[Karte mit freien Zeiten angezeigt, noch nichts gebucht]';
};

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
// The server supplies a Berlin calendar date. Read it without a browser timezone shift.
const isWeekday = (date) => {
	const day = new Date(date + 'T00:00:00Z').getUTCDay();
	return day >= 1 && day <= 5;
};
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
		/** A booking request is on its way. state.pending outlives it and a reload. */
		this.booking = false;
		/** One entry per question: { question, node, stop, card, booking }. */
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
		this.name = el('span', { class: 'hu-chat__name' }, [el('strong', { text: 'Argos' }), ' KI-Assistent']);
		this.meta = el('p', { class: 'hu-chat__meta' }, [
			'Bitte keine sensiblen Daten · ',
			el('a', { href: this.cfg.privacy, text: 'Datenschutz' }),
		]);
		this.greet = el('h2', { class: 'hu-chat__greet', id: 'hu-chat-greet' });
		this.said = el('p', { class: 'hu-chat__said', id: 'hu-chat-said' });
		this.run = el('span', { class: 'hu-chat__run' });
		this.stops = el('div', { class: 'hu-chat__stops' });
		this.face = this.orb.querySelector('.hu-chat__face').cloneNode(true);
		this.face.setAttribute('aria-hidden', 'true');
		this.eyes = this.face.querySelector('.hu-chat__eyes');
		// The end of the line is the next step, in every state.
		this.end = el('button', { type: 'button', class: 'hu-chat__end', 'data-track-action': 'chat_booking_open', 'data-track-category': 'lead_gen', 'data-track-section': 'chat_bar', onclick: () => this.finish() });
		this.rail = el('div', { class: 'hu-chat__rail' }, [this.run, this.stops, this.face]);
		this.thread = el('div', { class: 'hu-chat__thread' });
		this.replies = el('div', { class: 'hu-chat__replies', role: 'group', 'aria-label': 'Antwortvorschläge', hidden: true });
		this.forward = el('button', { type: 'button', class: 'hu-chat__reply hu-chat__forward', text: 'Weiter im Gespräch', hidden: true, onclick: () => { this.show(this.exchanges.length - 1); this.rest(); } });
		// Live only while an answer arrives; going back to a stop announces nothing.
		this.log = el('div', { class: 'hu-chat__log', role: 'log', 'aria-label': 'Gespräch', 'aria-labelledby': 'hu-chat-said', 'aria-live': 'off', 'aria-relevant': 'additions', tabindex: '-1' }, [this.thread, this.replies, this.forward]);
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
		this.chips = el('div', { class: 'hu-chat__chips', role: 'group', 'aria-labelledby': 'hu-chat-greet' });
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
			this.line = el('div', { class: 'hu-chat__line' }, [
				this.rail,
				this.greet,
				this.end,
				el('button', { type: 'button', class: 'hu-chat__close', 'aria-label': 'Argos einklappen', onclick: () => this.close() }, icon(['M6 9l6 6 6-6'], 22)),
			]),
			this.chips,
			this.said,
			this.log,
			this.form,
			this.errorStatus,
			el('div', { class: 'hu-chat__foot' }, [
				this.meta,
				this.resetButton,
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
			else if (message.termin) this.renderBooking(message);
			else if (message.card) this.renderCard(message);
			else if (message.text && message.text !== CARD_NOTE) this.addAnswer(message.text);
		}
		this.sync();
		this.show(this.exchanges.length - 1);
	}

	/** A question opens an exchange: its own page of the log and its own stop on the line. */
	begin(question, label = question) {
		const exchange = { question, node: el('div', { class: 'hu-chat__exchange', hidden: true }), card: null };
		exchange.stop = el('button', {
			type: 'button',
			class: 'hu-chat__stop',
			'aria-label': `Zurück zu: ${label || 'Anfang'}`,
			title: label,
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
		this.wake();
	}

	/** Free times are fetched only once their card is really on screen. */
	wake() {
		if (!this.bar.hidden) this.exchanges[this.at]?.booking?.start();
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
		this.finishLabel();
		const count = this.exchanges.length;
		this.line.classList.remove('is-narrow');
		if (!count) {
			this.face.style.left = '0px';
			this.run.style.transform = 'scaleX(0)';
			return;
		}
		const half = this.face.offsetWidth / 2;
		// Enlarged text on a narrow screen: the end keeps its symbol, the label gives way.
		this.line.classList.toggle('is-narrow', this.rail.clientWidth - 2 * half - 10 < STOP_GAP);
		const width = this.rail.clientWidth;
		if (!width) return;
		const last = this.exchanges[count - 1];
		// A little air before the end, so the face never touches the button.
		const span = Math.max(0, width - 2 * half - 10);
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
		const filled = this.closed() ? width : start + shown < count ? half + span : at(count - 1);
		this.face.style.left = `${(at(this.at) - half).toFixed(1)}px`;
		this.run.style.transform = `scaleX(${(filled / width).toFixed(4)})`;
	}

	/** The message that ended the line: a booked call before a sent enquiry. */
	closed() {
		const done = this.state.messages.filter((m) => isCard(m) && m.cardDone);
		return done.find((m) => m.termin) || done[0] || null;
	}

	finishLabel() {
		const done = this.closed();
		const label = !done ? 'Termin wählen' : done.termin ? 'Termin steht' : 'Anfrage ist raus';
		if (this.end.textContent !== label) {
			const title = done ? label : ['Termin', el('span', { text: ' wählen' })];
			this.end.replaceChildren(done ? checkIcon() : calendarIcon(), el('span', {}, title));
		}
		this.end.classList.toggle('is-done', !!done);
		// With an open card on screen its own button leads; one filled button at a time.
		this.end.disabled = this.booking;
		this.resetButton.disabled = this.booking;
		const card = this.exchanges[this.at]?.card;
		this.end.classList.toggle('is-quiet', !done && !!card && !card.cardDone);
	}

	/** End of the line: opens the times without asking the assistant, or shows what is settled. */
	finish() {
		const done = this.closed();
		const index = this.exchanges.findLastIndex((exchange) => (done ? exchange.card === done : exchange.card?.termin && !exchange.card.cardDone));
		if (index !== -1) {
			this.show(index);
			this.exchanges[index].node.querySelector('.hu-chat__done, .hu-chat__card h3')?.focus({ preventScroll: true });
			return;
		}
		if (done) return;
		// The visitor's opening words are the best known subject; they stay editable.
		const termin = { gespraech: this.say('projekt', 'agentur'), anliegen: String(this.state.messages.find((m) => m.role === 'user')?.text || '').slice(0, 1500) };
		if (this.busy) {
			// Do not make anybody wait for an answer they no longer need.
			this.interrupt = termin;
			this.controller?.abort();
			return;
		}
		const message = { role: 'assistant', termin: { ...termin, eigen: true }, cardDone: false };
		this.state.messages.push(message);
		this.save();
		this.errorStatus.hidden = true;
		this.sync();
		this.cyclePlaceholder();
		this.renderBooking(message);
		this.show(this.exchanges.length - 1);
		this.exchanges[this.at].node.querySelector('h3').focus({ preventScroll: true });
	}

	/** Head, entries and reset follow the conversation state. */
	sync() {
		const talking = this.hasConversation();
		this.bar.classList.toggle('is-talking', talking);
		this.greet.hidden = talking;
		if (talking) this.meta.prepend(this.name);
		else this.greet.before(this.name);
		this.resetButton.hidden = !talking;
		this.chips.replaceChildren();
		if (talking) return;
		for (const chip of this.cfg.intro?.chips || []) {
			const attrs = {
				class: 'hu-chat__chip',
				'data-track-action': chip.track || 'chat_starter',
				'data-track-category': chip.href ? 'lead_gen' : 'engagement',
				'data-track-section': 'chat_bar',
			};
			const entry = chip.href
				? el('a', { ...attrs, href: chip.href, ...(isExternal(chip.href) ? { target: '_blank', rel: 'noopener' } : {}) })
				: el('button', { ...attrs, type: 'button', onclick: () => this.submit(chip.send) });
			if (Object.hasOwn(topics, chip.icon)) entry.append(icon(topics[chip.icon], 26, 1.6));
			entry.append(el('span', { text: chip.label }), arrowIcon());
			this.chips.append(entry);
		}
	}

	/** Reply buttons belong to the latest answer only. */
	offerReplies() {
		const last = this.state.messages[this.state.messages.length - 1];
		const replies = !this.busy && this.at === this.exchanges.length - 1 && last?.role === 'assistant' && !isCard(last) ? splitReplies(String(last.text || '')).replies : [];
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
		this.wake();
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
		if (this.busy || this.booking) return;
		// A booking with an unknown outcome must not be forgotten: it could be made twice.
		const { pending } = this.state;
		this.state = pending ? { messages: [], pending } : { messages: [] };
		if (pending) this.save();
		else storage.clear();
		this.errorStatus.hidden = true;
		this.errorStatus.textContent = '';
		this.restore();
		this.typeGreeting();
		this.cyclePlaceholder();
		this.input.focus({ preventScroll: true });
	}

	/** Every failure offers a way on that works without the assistant. */
	showError(text) {
		this.errorStatus.replaceChildren(`${text} `, el('a', { href: this.cfg.kontakt || '/kontakt/', text: 'Zur Kontaktseite' }));
		this.errorStatus.hidden = false;
	}

	setBusy(busy) {
		this.busy = busy;
		this.send.disabled = busy;
		this.bar.classList.toggle('is-busy', busy);
	}

	/** Plain role/text turns only; cards travel as a fixed note. */
	payloadMessages(cards = true) {
		return this.state.messages
			.filter((m) => (m.role === 'user' || m.role === 'assistant') && (cards || !isCard(m)))
			.map((m) => ({ role: m.role, text: isCard(m) ? cardNote(m, this.state.pending) : String(m.text || '') }))
			.filter((m) => m.text.trim());
	}

	async submit(preset) {
		if (this.busy) return;
		const text = (preset ?? this.input.value).trim().slice(0, MAX_CHARS);
		if (!text) return;
		const turns = this.state.messages.filter((m) => m.role === 'user').length;
		if (turns >= MAX_USER_TURNS) {
			this.showError(`Dieses Gespräch ist lang geworden. Bitte beginnen Sie ein neues Gespräch oder schreiben Sie direkt an ${this.cfg.contact}.`);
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
		let termin = null;
		let failed = '';
		let finished = false;
		const unreachable = `Der Assistent ist gerade nicht erreichbar. Schreiben Sie bitte an ${this.cfg.contact}.`;
		this.controller = new AbortController();
		try {
			const headers = { 'Content-Type': 'application/json', Accept: 'text/event-stream' };
			if (this.cfg.nonce) headers['X-WP-Nonce'] = this.cfg.nonce;
			const response = await fetch(this.cfg.endpoint, {
				method: 'POST',
				credentials: 'same-origin',
				cache: 'no-store',
				signal: this.controller.signal,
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
				throw new Error(message || unreachable);
			}
			for await (const { event, data } of readEvents(response)) {
				if (event === 'text' && typeof data.text === 'string') {
					answer += data.text;
					body.parentElement.classList.remove('is-typing');
					this.renderAnswer(body, answer);
				} else if (event === 'tool' && data.name === 'anfrage_uebergeben' && data.input) {
					card = data.input;
				} else if (event === 'tool' && data.name === 'termin_anbieten' && data.input) {
					termin = data.input;
				} else if (event === 'error') {
					failed = data.text || unreachable;
				} else if (event === 'done') {
					finished = true;
				}
			}
			// A server or proxy that dies closes the stream without a word.
			if (!finished && !failed) failed = unreachable;
		} catch (error) {
			// Browsers report a lost connection as a TypeError with an untranslated message.
			failed = (error instanceof TypeError ? '' : error.message) || unreachable;
		}
		body.parentElement.classList.remove('is-typing');
		const interrupted = this.interrupt;
		this.interrupt = null;
		if (interrupted) {
			termin = interrupted;
			card = null;
			answer = '';
		}
		if (failed && !answer && !card && !termin) {
			this.showError(failed);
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
			// A cut-off answer stays readable; the visitor still learns that it is incomplete.
			if (failed && !interrupted && !card && !termin) this.showError(failed);
			if (card || termin) {
				const message = card ? { role: 'assistant', card, cardDone: false } : { role: 'assistant', termin, cardDone: false };
				this.state.messages.push(message);
				if (card) this.renderCard(message);
				else this.renderBooking(message);
				this.place();
				if (!exchange.node.hidden) {
					this.settle();
					this.wake();
				}
			}
			this.save();
		}
		this.log.removeAttribute('aria-busy');
		this.setBusy(false);
		this.offerReplies();
		this.autosize();
		if (interrupted) {
			this.show(this.exchanges.length - 1);
			if (!this.bar.hidden) exchange.node.querySelector('.hu-chat__card h3').focus({ preventScroll: true });
			return;
		}
		const active = document.activeElement;
		if (!this.bar.hidden && (this.form.contains(active) || active === document.body || (active === this.log && !this.hasConversation()))) {
			if ((card || termin) && !exchange.node.hidden) exchange.node.querySelector('.hu-chat__card h3').focus({ preventScroll: true });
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

	/**
	 * Booking card: first the time, then the details. The times come fresh from
	 * the server and are never stored; the visitor books, not the assistant.
	 */
	renderBooking(message) {
		const termin = message.termin;
		const exchange = termin.eigen ? this.begin('', 'Termin wählen') : this.latest();
		exchange.card = message;
		if (message.cardDone) {
			exchange.node.append(this.confirmation(message));
			return;
		}
		const id = 'hu-chat-termin-' + Math.random().toString(36).slice(2, 8);
		const ask = this.say('Wann passt es Ihnen?', 'Wann passt es euch?');
		const title = el('h3', { id, tabindex: '-1', text: ask });
		const stage = el('div', { class: 'hu-chat__stage' });
		const status = el('p', { class: 'hu-chat__card-status', role: 'status' });
		const card = el('div', { class: 'hu-chat__card hu-chat__booking', role: 'group', 'aria-labelledby': id }, [title, status, stage]);
		const kept = { name: termin.name || '', email: termin.email || '', weise: 'video', telefon: '', anliegen: termin.anliegen || '' };
		let days = [];
		let picked = null;

		const headers = this.cfg.nonce ? { 'X-WP-Nonce': this.cfg.nonce } : {};
		const refocus = () => {
			this.settle();
			if (!this.bar.hidden) title.focus({ preventScroll: true });
		};
		const wayOut = () => bookingButton(this.cfg.calendar?.[termin.gespraech] || this.cfg.calendar?.projekt || `mailto:${this.cfg.contact}`, 'Kalender öffnen');

		/** Outcome unknown, in any card of this session: no second way to book. */
		const unclear = () => {
			title.textContent = 'Der Termin ist noch nicht bestätigt';
			card.insertBefore(status, stage);
			status.textContent = `Ob ${this.state.pending} gebucht ist, ist gerade unklar. ${this.say('Bitte sehen Sie in Ihr Postfach', 'Bitte seht in euer Postfach')}: Kommt in den nächsten Minuten keine Einladung, bitte an ${this.cfg.contact} schreiben.`;
			stage.replaceChildren();
		};

		const pick = (day, time) => {
			picked = { day, time };
			details();
			refocus();
		};
		const times = (note = '') => {
			title.textContent = ask;
			card.insertBefore(status, stage);
			status.textContent = note;
			if (!days.length) {
				status.textContent = note || 'Die freien Zeiten lassen sich hier gerade nicht zeigen. Im Kalender stehen sie alle.';
				stage.replaceChildren(wayOut());
				return;
			}
			const wish = days.find((day) => day.datum === termin.tag);
			const beyond = !!termin.tag && termin.tag > days[days.length - 1].datum;
			if (termin.tag && !isWeekday(termin.tag) && !note) status.textContent = 'Am Wochenende finden keine Gespräche statt. Hier sind die nächsten freien Termine.';
			else if (beyond && !note) status.textContent = 'Hier stehen nur die nächsten freien Tage. Spätere Termine zeigt der ganze Kalender.';
			else if (termin.tag && !wish && !note) status.textContent = this.say('Ihr Wunschtag ist nicht frei. Das sind die nächsten Termine.', 'Euer Wunschtag ist nicht frei. Das sind die nächsten Termine.');
			const row = el('div', { class: 'hu-chat__times', role: 'group', 'aria-label': 'Uhrzeit' });
			const fill = (day, all = false) => {
				const shown = all || day.zeiten.length <= TIMES_SHOWN + 1 ? day.zeiten : day.zeiten.slice(0, TIMES_SHOWN);
				row.replaceChildren(...shown.map((time) => el('button', {
					type: 'button',
					class: 'hu-chat__pick',
					text: time.uhr,
					'data-track-action': 'chat_booking_time',
					'data-track-category': 'lead_gen',
					'data-track-section': 'chat_booking',
					onclick: () => pick(day, time),
				})));
				if (shown.length < day.zeiten.length) {
					row.append(el('button', { type: 'button', class: 'hu-chat__pick hu-chat__pick--more', text: 'Mehr Zeiten', onclick: () => { fill(day, true); row.children[shown.length].focus({ preventScroll: true }); } }));
				}
			};
			const buttons = days.map((day) => el('button', {
				type: 'button',
				class: 'hu-chat__pick',
				text: day.kurz,
				onclick: (event) => {
					buttons.forEach((button) => button.setAttribute('aria-pressed', String(button === event.currentTarget)));
					fill(day);
				},
			}));
			const first = days.find((day) => day.datum === picked?.day.datum) || wish || days.find((day) => day.datum > (termin.tag || '')) || days[0];
			buttons.forEach((button, i) => button.setAttribute('aria-pressed', String(days[i] === first)));
			fill(first);
			stage.replaceChildren(el('div', { class: 'hu-chat__days', role: 'group', 'aria-label': 'Tag' }, buttons), row, ...(beyond ? [wayOut()] : []));
		};

		const details = () => {
			const { day, time } = picked;
			title.textContent = `${day.knapp}, ${time.uhr} Uhr`;
			status.textContent = '';
			const field = (name, label, attrs) => el('label', { class: 'hu-chat__field' }, [el('span', { text: label }), el('input', { name, value: kept[name], ...attrs })]);
			const phone = field('telefon', 'Telefonnummer', { type: 'tel', autocomplete: 'tel', maxlength: 40 });
			const shared = el('span');
			const way = (value, label) => el('label', { class: 'hu-chat__way' }, [el('input', { type: 'radio', name: 'weise', value, checked: kept.weise === value }), el('span', { text: label })]);
			const back = el('button', { type: 'button', class: 'hu-chat__back', text: 'Andere Zeit', onclick: () => { keep(); times(); refocus(); } });
			const form = el('form', { class: 'hu-chat__details', 'aria-labelledby': id }, [
				back,
				field('name', 'Name', { type: 'text', autocomplete: 'name', maxlength: 120, required: true }),
				field('email', 'E-Mail', { type: 'email', autocomplete: 'email', maxlength: 120, required: true }),
				el('div', { class: 'hu-chat__how' }, [
					el('fieldset', { class: 'hu-chat__ways' }, [el('legend', { text: 'Gespräch per' }), way('video', 'Video'), way('telefon', 'Telefon')]),
					phone,
				]),
				el('label', { class: 'hu-chat__field hu-chat__field--wide' }, [
					el('span', { text: 'Worum es geht (optional)' }),
					el('textarea', { name: 'anliegen', rows: 2, maxlength: 1500, text: kept.anliegen }),
				]),
				el('div', { class: 'hu-chat__card-end' }, [
					el('input', { type: 'text', name: 'company_website', tabindex: '-1', autocomplete: 'off', class: 'hu-chat__hp', 'aria-hidden': 'true' }),
					el('button', { type: 'submit', class: 'hu-chat__primary', text: `${day.knapp}, ${time.uhr} buchen`, 'data-track-action': 'chat_booking_submit', 'data-track-category': 'lead_gen', 'data-track-section': 'chat_booking' }),
					status,
					el('p', { class: 'hu-chat__card-sub' }, [
						'30 Minuten, unverbindlich. ', shared, ' gehen dafür an den Kalenderdienst Cal.com in den USA. ',
						el('a', { href: this.cfg.termin || this.cfg.privacy, text: 'Datenschutz' }),
					]),
				]),
			]);
			const keep = () => {
				const data = new FormData(form);
				Object.keys(kept).forEach((key) => { kept[key] = String(data.get(key) || '').trim(); });
			};
			const toggle = () => {
				const call = form.elements.weise.value === 'telefon';
				phone.hidden = !call;
				form.elements.telefon.required = call;
				shared.textContent = call ? 'Name, E-Mail, Telefonnummer und Anliegen' : 'Name, E-Mail und Anliegen';
			};
			form.addEventListener('change', toggle);
			toggle();
			form.addEventListener('submit', async (event) => {
				event.preventDefault();
				const button = form.querySelector('.hu-chat__primary');
				if (button.disabled) return;
				keep();
				const say = (text, ...more) => {
					status.replaceChildren(text, ...more);
					status.scrollIntoView({ block: 'nearest' });
				};
				// Another card of this session may have sent a booking meanwhile.
				if (this.booking || this.state.pending) {
					unclear();
					refocus();
					return;
				}
				const lock = (on) => {
					this.booking = on;
					button.disabled = on;
					back.disabled = on;
					this.finishLabel();
				};
				// Stored before the request: a reload must not offer the same step again.
				this.state.pending = `${day.knapp}, ${time.uhr} Uhr`;
				this.save();
				lock(true);
				say('Wird gebucht …');
				let result = {};
				let code = 0;
				try {
					const response = await fetch(this.cfg.book, {
						method: 'POST',
						credentials: 'same-origin',
						headers: { 'Content-Type': 'application/json', ...headers },
						body: JSON.stringify({ ...kept, art: termin.gespraech, start: time.start, page: this.cfg.page, company_website: form.elements.company_website.value }),
					});
					code = response.status;
					result = await response.json();
				} catch (error) {
					/* handled below */
				}
				lock(false);
				const booked = code >= 200 && code < 300 && result.ok;
				// Only a clear answer of our own server lifts the lock.
				const refused = (code >= 400 && code < 500 && (result.error_code || result.code)) || ['calendar_unavailable', 'booking_rejected'].includes(result.error_code);
				if (!booked && !refused) {
					unclear();
					refocus();
					return;
				}
				delete this.state.pending;
				this.save();
				if (booked) {
					message.cardDone = true;
					message.wann = result.wann || '';
					message.doneText = result.message || '';
					message.termin = { gespraech: termin.gespraech, ...(termin.eigen ? { eigen: true } : {}) };
					this.save();
					const done = this.confirmation(message);
					card.replaceWith(done);
					this.place();
					if (done.checkVisibility?.() ?? !this.bar.hidden) {
						this.settle();
						done.focus({ preventScroll: true });
					}
					return;
				}
				if (code === 409 && Array.isArray(result.tage)) {
					days = result.tage.filter((day) => isWeekday(day.datum));
					times(result.error);
					refocus();
					return;
				}
				const text = result.error || result.message || `Das Buchen hat nicht geklappt. Bitte an ${this.cfg.contact} schreiben.`;
				if (result.error_code === 'calendar_unavailable' || result.error_code === 'booking_rejected') say(text, ' ', wayOut());
				else say(text);
			});
			stage.replaceChildren(form);
		};

		let started = false;
		exchange.booking = {
			start: async () => {
				if (this.state.pending) {
					// Not while its own request runs: that form still shows the progress.
					if (this.booking && stage.querySelector('.hu-chat__primary:disabled')) return;
					unclear();
					started = false;
					return;
				}
				if (started) return;
				started = true;
				status.textContent = 'Freie Zeiten werden geholt …';
				try {
					const url = new URL(this.cfg.slots, window.location.origin);
					url.searchParams.set('art', termin.gespraech);
					const response = await fetch(url, { credentials: 'same-origin', cache: 'no-store', headers });
					const result = await response.json();
					days = response.ok && Array.isArray(result.tage) ? result.tage.filter((day) => isWeekday(day.datum)) : [];
				} catch (error) {
					days = [];
				}
				times();
			},
		};
		exchange.node.append(card);
	}

	/** End of the line; replaces the form once it is sent. */
	confirmation(message) {
		if (message.termin) {
			return el('div', { class: 'hu-chat__done', tabindex: '-1' }, [
				el('h3', { text: message.wann ? `${message.wann} steht.` : 'Der Termin steht.' }),
				el('p', { text: message.doneText || 'Die Einladung kommt per E-Mail.' }),
				this.cfg.projects ? el('p', {}, el('a', { href: this.cfg.projects, text: 'Bis dahin: Projekte ansehen' })) : null,
			]);
		}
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
			verlauf: includeLog ? this.payloadMessages(false).map((m) => (m.role === 'assistant' ? { ...m, text: splitReplies(m.text).text } : m)) : [],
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
