(() => {
	const root = document.documentElement;
	const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

	/* ---------- تغییر تم ---------- */
	const themeButton = document.querySelector('.theme-toggle');
	themeButton?.addEventListener('click', () => {
		const next = root.dataset.theme === 'dark' ? 'light' : 'dark';
		root.dataset.theme = next;
		try { localStorage.setItem('tc-theme', next); } catch (e) { /* ignore */ }
		document.querySelector('meta[name="theme-color"]')?.setAttribute('content', next === 'dark' ? '#060913' : '#fafbff');
	});

	/* ---------- هدر و نوار پیشرفت ---------- */
	const header = document.getElementById('site-header');
	const bar = document.querySelector('.scroll-progress');
	let ticking = false;
	const onScroll = () => {
		const y = window.scrollY;
		header?.classList.toggle('is-scrolled', y > 10);
		if (bar) {
			const max = root.scrollHeight - window.innerHeight;
			bar.style.setProperty('--p', max > 0 ? Math.min(y / max, 1).toFixed(4) : '0');
		}
		ticking = false;
	};
	window.addEventListener('scroll', () => {
		if (!ticking) { ticking = true; requestAnimationFrame(onScroll); }
	}, { passive: true });
	onScroll();

	/* ---------- منوی موبایل ---------- */
	const toggle = document.querySelector('.nav-toggle');
	const nav = document.getElementById('primary-nav');
	const closeNav = () => { nav?.classList.remove('is-open'); toggle?.setAttribute('aria-expanded', 'false'); };
	toggle?.addEventListener('click', () => {
		const open = nav.classList.toggle('is-open');
		toggle.setAttribute('aria-expanded', String(open));
	});
	nav?.addEventListener('click', (e) => { if (e.target.closest('a')) closeNav(); });
	document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeNav(); });

	/* ---------- Spotlight، نور هیرو و دکمه‌های مغناطیسی ---------- */
	if (finePointer) {
		const SPOT = '.service-card, .project-card, .review, .stat, .info-item, .team-card, .side-card';
		document.addEventListener('pointermove', (e) => {
			const el = e.target.closest?.(SPOT);
			if (!el) return;
			const r = el.getBoundingClientRect();
			el.style.setProperty('--mx', (e.clientX - r.left) + 'px');
			el.style.setProperty('--my', (e.clientY - r.top) + 'px');
		}, { passive: true });

		const hero = document.querySelector('.hero');
		if (hero) {
			const stage = hero.querySelector('[data-tilt]');
			hero.addEventListener('pointermove', (e) => {
				const r = hero.getBoundingClientRect();
				const x = (e.clientX - r.left) / r.width;
				const y = (e.clientY - r.top) / r.height;
				hero.style.setProperty('--mx', (x * 100).toFixed(1) + '%');
				hero.style.setProperty('--my', (y * 100).toFixed(1) + '%');
				if (stage && !reduceMotion) {
					stage.style.setProperty('--ry', ((x - 0.5) * 10).toFixed(2) + 'deg');
					stage.style.setProperty('--rx', ((0.5 - y) * 8).toFixed(2) + 'deg');
				}
			}, { passive: true });
			hero.addEventListener('pointerleave', () => {
				stage?.style.setProperty('--rx', '0deg');
				stage?.style.setProperty('--ry', '0deg');
			});
		}

		if (!reduceMotion) {
			document.querySelectorAll('.hero .btn, .cta .btn').forEach((btn) => {
				btn.addEventListener('pointermove', (e) => {
					const r = btn.getBoundingClientRect();
					const x = (e.clientX - r.left - r.width / 2) * 0.25;
					const y = (e.clientY - r.top - r.height / 2) * 0.35;
					btn.style.transform = `translate(${x}px, ${y}px)`;
				});
				btn.addEventListener('pointerleave', () => { btn.style.transform = ''; });
			});
		}
	}
})();