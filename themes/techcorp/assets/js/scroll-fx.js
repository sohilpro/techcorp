/* NexaTech: اسکرول نرم (Lenis) و انیمیشن‌های اسکرول‌محور */
(() => {
	const root = document.documentElement;
	const reduce = window.matchMedia(
		"(prefers-reduced-motion: reduce)",
	).matches;

	const clamp = (v, min = 0, max = 1) => Math.min(max, Math.max(min, v));
	const range = (v, a, b) => (b === a ? 0 : clamp((v - a) / (b - a)));
	const $ = (selector, ctx = document) => ctx.querySelector(selector);
	const $$ = (selector, ctx = document) =>
		Array.from(ctx.querySelectorAll(selector));
	const debounce = (fn, ms) => {
		let timer;
		return (...args) => {
			clearTimeout(timer);
			timer = setTimeout(() => fn(...args), ms);
		};
	};

	/* ================= ۱) Lenis ================= */
	let lenis = null;
	if (!reduce) {
		root.classList.add("fx");
		if (typeof window.Lenis === "function") {
			lenis = new window.Lenis({ lerp: 0.1, wheelMultiplier: 1 });
			window.tcLenis = lenis;
		}
	}

	// لینک‌های # با اسکرول نرم
	document.addEventListener("click", (event) => {
		const link = event.target.closest('a[href^="#"]');
		if (!lenis || !link || link.classList.contains("skip-link")) return;
		const hash = link.getAttribute("href");
		if (hash === "#") return;
		let target = null;
		if (hash === "#top") {
			target = 0;
		} else {
			try {
				target = document.querySelector(hash);
			} catch (e) {
				target = null;
			}
		}
		if (target === null) return;
		event.preventDefault();
		lenis.scrollTo(target, { offset: target === 0 ? 0 : -96 });
	});

	/* ================= ۲) تیترها: ظهور کلمه‌به‌کلمه ================= */
	const splitWords = (el) => {
		let index = 0;
		const makeMask = () => {
			const mask = document.createElement("span");
			mask.className = "sw";
			mask.style.setProperty("--wi", index++);
			return mask;
		};
		Array.from(el.childNodes).forEach((node) => {
			if (node.nodeType === 3) {
				const frag = document.createDocumentFragment();
				node.textContent.split(/(\s+)/).forEach((part) => {
					if (!part) return;
					if (/^\s+$/.test(part)) {
						frag.append(" ");
						return;
					}
					const mask = makeMask();
					const inner = document.createElement("span");
					inner.textContent = part;
					mask.append(inner);
					frag.append(mask);
				});
				node.replaceWith(frag);
			} else if (node.nodeType === 1) {
				const mask = makeMask();
				node.replaceWith(mask);
				mask.append(node); // المنت‌هایی مثل <em> یک‌تکه حرکت می‌کنند
			}
		});
	};

	if (!reduce) {
		$$(
			".section-head h2, .cta h2, .page-header__title, .error-404 h1",
		).forEach((el) => {
			el.setAttribute(
				"aria-label",
				el.textContent.trim().replace(/\s+/g, " "),
			);
			splitWords(el);
			el.classList.add("split");
		});
	}

	/* ================= ۳) Manifesto: متن اسکرب‌شونده ================= */
	const scrubs = $$("[data-scrub]");
	scrubs.forEach((el) => {
		const words = el.textContent.trim().split(/\s+/);
		el.textContent = "";
		words.forEach((word, i) => {
			const span = document.createElement("span");
			span.className = "sc";
			span.style.setProperty("--i", i);
			span.textContent = word;
			el.append(span, " ");
		});
		el.style.setProperty("--n", words.length);
	});

	/* ================= ۴) نمایش مرحله‌ای و شمارنده‌ها ================= */
	const animateCount = (el) => {
		const target = Number(el.dataset.count);
		const suffix = el.dataset.suffix || "";
		const decimals = Number(el.dataset.decimals || 0);
		const format = (n) =>
			n.toLocaleString("fa-IR", {
				minimumFractionDigits: decimals,
				maximumFractionDigits: decimals,
			}) + suffix;
		if (reduce) {
			el.textContent = format(target);
			return;
		}
		const start = performance.now();
		const duration = 1600;
		const tick = (now) => {
			const p = Math.min((now - start) / duration, 1);
			el.textContent = format(target * (1 - Math.pow(1 - p, 4)));
			if (p < 1) requestAnimationFrame(tick);
		};
		requestAnimationFrame(tick);
	};

	const items = $$(".reveal, [data-count], .split");
	const showNow = (el) => {
		el.classList.add("is-visible", "is-in");
		if (el.dataset.count) animateCount(el);
	};

	if (!("IntersectionObserver" in window)) {
		items.forEach(showNow);
	} else {
		const observer = new IntersectionObserver(
			(entries) => {
				entries.forEach((entry) => {
					if (!entry.isIntersecting) return;
					const el = entry.target;
					observer.unobserve(el);
					if (el.dataset.count) animateCount(el);
					if (el.classList.contains("split"))
						el.classList.add("is-in");
					if (el.classList.contains("reveal")) {
						el.classList.add("is-visible");
						// پس از پایان انیمیشن، حالت reveal برداشته می‌شود تا hover کارت‌ها بدون تأخیر کار کند
						const delay =
							parseFloat(getComputedStyle(el).transitionDelay) ||
							0;
						setTimeout(
							() => el.classList.remove("reveal", "is-visible"),
							(delay + 0.9) * 1000,
						);
					}
				});
			},
			{ threshold: 0.15, rootMargin: "0px 0px -6% 0px" },
		);
		items.forEach((el) => observer.observe(el));
	}

	/* ================= ۵) «چرا نکسا‌تک»: فعال‌شدن آیتم‌ها ================= */
	const whyItems = $$(".why-item");
	if (!reduce && whyItems.length && "IntersectionObserver" in window) {
		whyItems[0].classList.add("is-active");
		const whyObserver = new IntersectionObserver(
			(entries) => {
				entries.forEach((entry) => {
					if (entry.isIntersecting)
						whyItems.forEach((item) =>
							item.classList.toggle(
								"is-active",
								item === entry.target,
							),
						);
				});
			},
			{ rootMargin: "-42% 0px -42% 0px" },
		);
		whyItems.forEach((item) => whyObserver.observe(item));
	}

	/* ================= ۶) انیمیشن‌های وابسته به اسکرول ================= */
	if (reduce) return;

	const hero = $(".hero");
	const footer = $(".site-footer");
	const whyList = $(".why__list");
	const marquee = $(".marquee");
	const track = marquee ? $(".marquee__track", marquee) : null;

	// Parallax: [selector, speed, mode]  (scroll = نسبت به اسکرول صفحه، center = نسبت به مرکز صفحه)
	const parallax = [];
	[
		[".hero .aurora span:nth-child(1)", 0.2, "scroll"],
		[".hero .aurora span:nth-child(2)", 0.12, "scroll"],
		[".hero .aurora span:nth-child(3)", 0.28, "scroll"],
		[".hero__visual", 0.1, "scroll"],
		[".project-card__media img", 0.07, "center"],
		[".cs-cover img", 0.06, "center"],
	].forEach(([selector, speed, mode]) => {
		$$(selector).forEach((el) =>
			parallax.push({ el, speed, mode, top: 0, h: 0, max: 0 }),
		);
	});

	let vh = window.innerHeight;
	const geo = {
		heroH: 1,
		footerTop: 0,
		footerH: 1,
		whyTop: 0,
		whyH: 1,
		scrub: [],
	};

	const applyScroll = (y) => {
		if (hero)
			hero.style.setProperty(
				"--hp",
				clamp(y / (geo.heroH * 0.85)).toFixed(4),
			);
		if (footer)
			footer.style.setProperty(
				"--fp",
				range(
					y + vh,
					geo.footerTop,
					geo.footerTop + geo.footerH,
				).toFixed(4),
			);
		if (whyList)
			whyList.style.setProperty(
				"--wp",
				range(y + vh * 0.5, geo.whyTop, geo.whyTop + geo.whyH).toFixed(
					4,
				),
			);
		geo.scrub.forEach(({ el, start, end }) =>
			el.style.setProperty("--p", range(y, start, end).toFixed(4)),
		);

		parallax.forEach((p) => {
			let value;
			if (p.mode === "scroll") {
				value = y * p.speed;
			} else {
				if (p.top + p.h < y - vh || p.top > y + vh * 2) return; // خارج از دید
				value = clamp(
					-(p.top + p.h / 2 - (y + vh / 2)) * p.speed,
					-p.max,
					p.max,
				);
			}
			p.el.style.translate = `0 ${value.toFixed(1)}px`;
		});
	};

	const measure = () => {
		vh = window.innerHeight;
		const y = window.scrollY;
		const abs = (el) => {
			const r = el.getBoundingClientRect();
			return { top: r.top + y, h: r.height };
		};
		if (hero) geo.heroH = hero.offsetHeight || 1;
		if (footer) {
			const f = abs(footer);
			geo.footerTop = f.top;
			geo.footerH = f.h;
		}
		if (whyList) {
			const w = abs(whyList);
			geo.whyTop = w.top;
			geo.whyH = w.h;
		}
		geo.scrub = scrubs.map((el) => {
			const s = abs(el.closest(".manifesto") || el);
			return { el, start: s.top - vh * 0.25, end: s.top + s.h - vh };
		});
		parallax.forEach((p) => {
			if (p.mode !== "center") return;
			const r = abs(p.el.parentElement || p.el);
			p.top = r.top;
			p.h = r.h;
			p.max = r.h * 0.055;
		});
		applyScroll(y);
	};

	const remeasure = debounce(measure, 150);
	measure();
	window.addEventListener("load", measure);
	window.addEventListener("resize", remeasure);
	document.fonts?.ready.then(measure);
	if ("ResizeObserver" in window)
		new ResizeObserver(remeasure).observe(document.body);

	/* Marquee: سرعت و جهت وابسته به اسکرول */
	let marqueeX = 0;
	let marqueeHalf = 0;
	let marqueeVisible = true;
	if (track) {
		marquee.classList.add("is-js");
		const calc = () => {
			marqueeHalf = track.scrollWidth / 2;
		};
		calc();
		window.addEventListener("resize", debounce(calc, 150));
		document.fonts?.ready.then(calc);
		if ("IntersectionObserver" in window) {
			new IntersectionObserver(([entry]) => {
				marqueeVisible = entry.isIntersecting;
			}).observe(marquee);
		}
	}

	let last = performance.now();
	let lastY = window.scrollY;
	let lastApplied = -1;
	let velocity = 0;
	let dir = 1;

	const loop = (now) => {
		const dt = Math.min((now - last) / 1000, 0.05) || 0.016;
		last = now;

		lenis?.raf(now);

		const y = window.scrollY;
		velocity +=
			((y - lastY) / Math.max(dt, 0.001) - velocity) *
			Math.min(1, dt * 8);
		lastY = y;
		if (Math.abs(velocity) > 40) dir = velocity > 0 ? 1 : -1;

		if (y !== lastApplied) {
			lastApplied = y;
			applyScroll(y);
		}

		if (track && marqueeVisible && marqueeHalf) {
			const speed = 55 + Math.min(Math.abs(velocity) * 0.35, 900);
			marqueeX -= speed * dt * dir;
			if (marqueeX <= -marqueeHalf) marqueeX += marqueeHalf;
			if (marqueeX > 0) marqueeX -= marqueeHalf;
			track.style.transform = `translate3d(${marqueeX.toFixed(1)}px,0,0)`;
		}

		requestAnimationFrame(loop);
	};
	requestAnimationFrame(loop);
})();
