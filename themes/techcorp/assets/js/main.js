(() => {
	const root = document.documentElement;
	const reduceMotion = window.matchMedia(
		"(prefers-reduced-motion: reduce)",
	).matches;
	const finePointer = window.matchMedia(
		"(hover: hover) and (pointer: fine)",
	).matches;

	/* ---------- تغییر تم ---------- */
	const themeButton = document.querySelector(".theme-toggle");
	themeButton?.addEventListener("click", () => {
		const next = root.dataset.theme === "dark" ? "light" : "dark";
		root.dataset.theme = next;
		try {
			localStorage.setItem("tc-theme", next);
		} catch (e) {
			/* ignore */
		}
		document
			.querySelector('meta[name="theme-color"]')
			?.setAttribute("content", next === "dark" ? "#060913" : "#fafbff");
	});

	/* ---------- هدر و نوار پیشرفت ---------- */
	const header = document.getElementById("site-header");
	const bar = document.querySelector(".scroll-progress");
	let ticking = false;
	const onScroll = () => {
		const y = window.scrollY;
		header?.classList.toggle("is-scrolled", y > 10);
		if (bar) {
			const max = root.scrollHeight - window.innerHeight;
			bar.style.setProperty(
				"--p",
				max > 0 ? Math.min(y / max, 1).toFixed(4) : "0",
			);
		}
		ticking = false;
	};
	window.addEventListener(
		"scroll",
		() => {
			if (!ticking) {
				ticking = true;
				requestAnimationFrame(onScroll);
			}
		},
		{ passive: true },
	);
	onScroll();

	/* ---------- منوی موبایل ---------- */
	const toggle = document.querySelector(".nav-toggle");
	const nav = document.getElementById("primary-nav");
	const closeNav = () => {
		nav?.classList.remove("is-open");
		toggle?.setAttribute("aria-expanded", "false");
	};
	toggle?.addEventListener("click", () => {
		const open = nav.classList.toggle("is-open");
		toggle.setAttribute("aria-expanded", String(open));
	});
	nav?.addEventListener("click", (e) => {
		if (e.target.closest("a")) closeNav();
	});
	document.addEventListener("keydown", (e) => {
		if (e.key === "Escape") closeNav();
	});

	/* ---------- Spotlight، نور هیرو و دکمه‌های مغناطیسی ---------- */
	if (finePointer) {
		const SPOT =
			".service-card, .project-card, .review, .stat, .info-item, .team-card, .side-card";
		document.addEventListener(
			"pointermove",
			(e) => {
				const el = e.target.closest?.(SPOT);
				if (!el) return;
				const r = el.getBoundingClientRect();
				el.style.setProperty("--mx", e.clientX - r.left + "px");
				el.style.setProperty("--my", e.clientY - r.top + "px");
			},
			{ passive: true },
		);

		const hero = document.querySelector(".hero");
		if (hero) {
			const stage = hero.querySelector("[data-tilt]");
			hero.addEventListener(
				"pointermove",
				(e) => {
					const r = hero.getBoundingClientRect();
					const x = (e.clientX - r.left) / r.width;
					const y = (e.clientY - r.top) / r.height;
					hero.style.setProperty("--mx", (x * 100).toFixed(1) + "%");
					hero.style.setProperty("--my", (y * 100).toFixed(1) + "%");
					if (stage && !reduceMotion) {
						stage.style.setProperty(
							"--ry",
							((x - 0.5) * 10).toFixed(2) + "deg",
						);
						stage.style.setProperty(
							"--rx",
							((0.5 - y) * 8).toFixed(2) + "deg",
						);
					}
				},
				{ passive: true },
			);
			hero.addEventListener("pointerleave", () => {
				stage?.style.setProperty("--rx", "0deg");
				stage?.style.setProperty("--ry", "0deg");
			});
		}

		if (!reduceMotion) {
			document
				.querySelectorAll(".hero .btn, .cta .btn")
				.forEach((btn) => {
					btn.addEventListener("pointermove", (e) => {
						const r = btn.getBoundingClientRect();
						const x = (e.clientX - r.left - r.width / 2) * 0.25;
						const y = (e.clientY - r.top - r.height / 2) * 0.35;
						btn.style.transform = `translate(${x}px, ${y}px)`;
					});
					btn.addEventListener("pointerleave", () => {
						btn.style.transform = "";
					});
				});
		}
	}

	/* ---------- بج سازنده ---------- */
	const badge = document.getElementById("creator-badge");
	if (badge) {
		let dismissed = false;
		try {
			dismissed = sessionStorage.getItem("tc-badge") === "1";
		} catch (e) {
			/* ignore */
		}

		if (dismissed) {
			badge.classList.add("is-hidden");
		} else {
			let shown = false;
			const trigger = () => {
				if (shown) return;
				shown = true;
				badge.classList.add("is-shown");
				window.removeEventListener("scroll", onFirstScroll);
			};
			const onFirstScroll = () => {
				if (window.scrollY > 400) trigger();
			};
			window.addEventListener("scroll", onFirstScroll, { passive: true });
			setTimeout(trigger, 4000);

			badge
				.querySelector(".creator-badge__close")
				?.addEventListener("click", () => {
					badge.classList.add("is-hidden");
					try {
						sessionStorage.setItem("tc-badge", "1");
					} catch (e) {
						/* ignore */
					}
				});

			// وقتی فوتر (با کارت اعتبار خودش) دیده می‌شود، بج کنار می‌رود
			const footer = document.querySelector(".site-footer");
			if (footer && "IntersectionObserver" in window) {
				new IntersectionObserver(
					([entry]) =>
						badge.classList.toggle("is-away", entry.isIntersecting),
					{ threshold: 0.3 },
				).observe(footer);
			}
		}
	}

	console.log(
		"%cDesigned & built by sohilpro",
		"padding:6px 12px;border-radius:6px;color:#fff;background:linear-gradient(120deg,#3b5bff,#8b5cf6);font-weight:700",
	);
})();
