/* NexaTech: Case Study (نمودار و Lightbox) */
(() => {
	const root = document.documentElement;

	/* ---------- ظهور نمودار ---------- */
	const charts = Array.from(document.querySelectorAll('[data-chart]'));
	if ('IntersectionObserver' in window) {
		const io = new IntersectionObserver((entries) => {
			entries.forEach((entry) => {
				if (!entry.isIntersecting) return;
				entry.target.classList.add('is-in');
				io.unobserve(entry.target);
			});
		}, { threshold: 0.35 });
		charts.forEach((chart) => io.observe(chart));
	} else {
		charts.forEach((chart) => chart.classList.add('is-in'));
	}

	/* ---------- Lightbox با <dialog> ---------- */
	const items = Array.from(document.querySelectorAll('.cs-gallery__item'));
	if (!items.length || typeof HTMLDialogElement === 'undefined') return;

	const icon = (shape) => `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${shape}</svg>`;
	const dialog = document.createElement('dialog');
	dialog.className = 'lightbox';
	dialog.setAttribute('aria-label', 'نمایش تصویر');
	dialog.innerHTML = `
		<button class="lightbox__btn lightbox__close" type="button" aria-label="بستن">${icon('<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>')}</button>
		<button class="lightbox__btn lightbox__prev" type="button" aria-label="تصویر قبلی">${icon('<polyline points="9 18 15 12 9 6"/>')}</button>
		<button class="lightbox__btn lightbox__next" type="button" aria-label="تصویر بعدی">${icon('<polyline points="15 18 9 12 15 6"/>')}</button>
		<figure class="lightbox__figure"><img alt=""><figcaption></figcaption></figure>`;
	document.body.append(dialog);

	const img = dialog.querySelector('img');
	const caption = dialog.querySelector('figcaption');
	let index = 0;

	const show = (i) => {
		index = (i + items.length) % items.length;
		const link = items[index];
		img.src = link.dataset.full || link.href;
		img.alt = link.dataset.alt || '';
		caption.textContent = `${link.dataset.caption || ''}`.trim();
	};

	const open = (i) => {
		show(i);
		root.classList.add('lightbox-open');
		window.tcLenis?.stop();
		dialog.showModal();
	};

	dialog.addEventListener('close', () => {
		root.classList.remove('lightbox-open');
		window.tcLenis?.start();
	});

	items.forEach((link, i) => {
		link.addEventListener('click', (e) => { e.preventDefault(); open(i); });
	});

	dialog.querySelector('.lightbox__close').addEventListener('click', () => dialog.close());
	dialog.querySelector('.lightbox__prev').addEventListener('click', () => show(index - 1));
	dialog.querySelector('.lightbox__next').addEventListener('click', () => show(index + 1));

	// در RTL: ← تصویر بعدی، → تصویر قبلی
	dialog.addEventListener('keydown', (e) => {
		if (e.key === 'ArrowLeft') show(index + 1);
		if (e.key === 'ArrowRight') show(index - 1);
	});

	// کلیک روی فضای خالی = بستن
	dialog.addEventListener('click', (e) => { if (e.target === dialog) dialog.close(); });

	// سوایپ
	let startX = null;
	dialog.addEventListener('pointerdown', (e) => { startX = e.clientX; });
	dialog.addEventListener('pointerup', (e) => {
		if (startX === null) return;
		const dx = e.clientX - startX;
		startX = null;
		if (Math.abs(dx) > 60) show(index + (dx < 0 ? 1 : -1));
	});
})();