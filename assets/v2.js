/* Заглушка чата «Гусли веб»: открытие/закрытие с короткой анимацией (классы из v3-glass.css). Сетевых запросов нет. */
(function () {
	var root = document.querySelector('[data-gw-chat]');
	if (!root) return;
	var panel = root.querySelector('.gw-v2-chat__panel');
	var bubble = root.querySelector('.gw-v2-chat__bubble');
	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var timer = null;
	function open() {
		clearTimeout(timer);
		panel.hidden = false;
		requestAnimationFrame(function () { requestAnimationFrame(function () { panel.dataset.state = 'open'; }); });
		bubble.setAttribute('aria-expanded', 'true');
		document.documentElement.classList.add('gw-sheet-open');
	}
	function close() {
		panel.dataset.state = 'closed';
		bubble.setAttribute('aria-expanded', 'false');
		document.documentElement.classList.remove('gw-sheet-open');
		timer = setTimeout(function () { panel.hidden = true; }, reduce ? 0 : 260);
	}
	document.addEventListener('click', function (e) {
		if (e.target.closest('[data-gw-chat-open]')) { e.preventDefault(); panel.dataset.state === 'open' ? close() : open(); }
		else if (e.target.closest('[data-gw-chat-close]')) { close(); }
	});
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && panel.dataset.state === 'open') close(); });
})();
