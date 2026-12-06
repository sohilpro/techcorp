/* NexaTech: کرسر هوشمند (فقط ماوس دسکتاپ) */
(() => {
	const fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
	const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	if (!fine || reduce) return;

	const root = document.documentElement;

	const ring = document.createElement('div');
	ring.className = 'cursor-ring';
	ring.setAttribute('aria-hidden', 'true');
	const label = document.createElement('span');
	label.className = 'cursor-label';
	ring.append(label);

	const dot = document.createElement('div');
	dot.className = 'cursor-dot';
	dot.setAttribute('aria-hidden', 'true');

	document.body.append(ring, dot); // ترتیب مهم است: حلقه، بعد نقطه

	// قوانین: [انتخابگر، حالت، برچسب] (اولی که match شود برنده است)
	const RULES = [
		['.project-card', 'view', 'مشاهده'],
		['.service-card', 'view', 'جزئیات'],
		['.cs-gallery__item', 'zoom', 'بزرگ‌نمایی'],
		['input, textarea, select, [contenteditable="true"]', 'text', ''],
		['a, button, summary, label, [role="button"]', 'link', ''],
	];

	const resolve = (el) => {
		if (!(el instanceof Element)) return { state: '', text: '' };
		// کنترل دستی: data-cursor="view" data-cursor-label="متن"
		const explicit = el.closest('[data-cursor]');
		if (explicit) return { state: explicit.dataset.cursor, text: explicit.dataset.cursorLabel || '' };
		for (const [selector, state, text] of RULES) {
			if (el.closest(selector)) return { state, text };
		}
		return { state: '', text: '' };
	};

	let state = '';
	const setState = (next, text) => {
		if (next !== state) { state = next; ring.dataset.state = next; }
		if (label.textContent !== text) label.textContent = text;
	};

	let x = -100;
	let y = -100;
	let rx = -100;
	let ry = -100;
	let visible = false;
	let started = false;

	const loop = () => {
		rx += (x - rx) * 0.2;
		ry += (y - ry) * 0.2;
		ring.style.transform = `translate3d(${rx.toFixed(1)}px, ${ry.toFixed(1)}px, 0) translate(-50%, -50%)`;
		dot.style.transform = `translate3d(${x}px, ${y}px, 0) translate(-50%, -50%)`;
		requestAnimationFrame(loop);
	};

	window.addEventListener('pointermove', (e) => {
		if (e.pointerType === 'touch') return;
		x = e.clientX;
		y = e.clientY;
		if (!visible) {
			visible = true;
			rx = x;
			ry = y;
			root.classList.add('cursor-on');
		}
		if (!started) { started = true; requestAnimationFrame(loop); }
	}, { passive: true });

	document.addEventListener('pointerover', (e) => {
		if (e.pointerType === 'touch') return;
		const r = resolve(e.target);
		setState(r.state, r.text);
	});

	document.addEventListener('pointerdown', () => ring.setAttribute('data-down', ''));
	document.addEventListener('pointerup', () => ring.removeAttribute('data-down'));

	const hide = () => { visible = false; root.classList.remove('cursor-on'); };
	root.addEventListener('mouseleave', hide);
	window.addEventListener('blur', hide);
})();