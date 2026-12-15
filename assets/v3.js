/* Главная v3: reveal-on-scroll (один раз), «Сравнить подробно», «Ещё вопросы». Без библиотек. */
(function () {
	var d = document, h = d.documentElement;
	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	// 1. Появление секций при прокрутке: opacity + translateY(12px), один раз.
	if (!reduce && 'IntersectionObserver' in window) {
		var sections = [].slice.call(d.querySelectorAll('.gw-v3 #content > .main-content__section, .gw-v3 #content > .gw-v3-accent')).slice(1);
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
			});
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
		sections.forEach(function (el) {
			if (el.getBoundingClientRect().top < window.innerHeight) { el.classList.add('gw-v3-rv', 'is-in'); return; }
			el.classList.add('gw-v3-rv'); io.observe(el);
		});
		h.classList.add('gw-v3-reveal');
	}

	// 2. Раскрывашки: кнопка с data-gw-toggle="#id" и блок .gw-v3-collapse.
	d.addEventListener('click', function (e) {
		var btn = e.target.closest('[data-gw-toggle]');
		if (!btn) return;
		var box = d.querySelector(btn.getAttribute('data-gw-toggle'));
		if (!box) return;
		var open = btn.getAttribute('aria-expanded') !== 'true';
		btn.setAttribute('aria-expanded', open ? 'true' : 'false');
		box.classList.toggle('is-open', open);
		var c = btn.querySelector('[data-label-closed]'), o = btn.querySelector('[data-label-open]');
		if (c && o) { c.hidden = open; o.hidden = !open; }
	});

	// 3. FAQ: «Ещё вопросы».
	d.addEventListener('click', function (e) {
		var btn = e.target.closest('[data-gw-faq-more]');
		if (!btn) return;
		var list = btn.parentElement.querySelector('.faq');
		if (list) list.classList.add('gw-v3-faq--all');
		btn.remove();
	});
})();
