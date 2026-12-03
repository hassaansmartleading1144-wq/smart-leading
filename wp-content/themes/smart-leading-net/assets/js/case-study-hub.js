/* Case studies hub: reveal on scroll and count-up numbers. */
(function () {
	'use strict';
	var root = document.querySelector('.sls-csh');
	if (!root || !('IntersectionObserver' in window)) { return; }
	if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }

	root.classList.add('sls-csh--anim');
	var revealIO = new IntersectionObserver(function (entries) {
		entries.forEach(function (e) {
			if (e.isIntersecting) {
				e.target.classList.add('is-in');
				revealIO.unobserve(e.target);
			}
		});
	}, { rootMargin: '0px 0px -10% 0px', threshold: 0.08 });
	root.querySelectorAll('[data-reveal]').forEach(function (el) { revealIO.observe(el); });

	// Count up "+658%", "5,809", "23.8K", "$1.2M" style values.
	function countUp(el) {
		var text = el.getAttribute('data-count');
		var m = text.match(/^([^\d]*)([\d,]*\.?\d+)(.*)$/);
		if (!m) { return; }
		var target = parseFloat(m[2].replace(/,/g, ''));
		var decimals = (m[2].split('.')[1] || '').length;
		var commas = m[2].indexOf(',') > -1;
		var start = null;
		var dur = 1400;
		function fmt(n) {
			var s = n.toFixed(decimals);
			if (commas) { s = s.replace(/\B(?=(\d{3})+(?!\d))/g, ','); }
			return m[1] + s + m[3];
		}
		function tick(t) {
			if (!start) { start = t; }
			var p = Math.min(1, (t - start) / dur);
			el.textContent = fmt(target * (1 - Math.pow(1 - p, 3)));
			if (p < 1) { requestAnimationFrame(tick); } else { el.textContent = text; }
		}
		requestAnimationFrame(tick);
	}
	var countIO = new IntersectionObserver(function (entries) {
		entries.forEach(function (e) {
			if (e.isIntersecting) {
				countUp(e.target);
				countIO.unobserve(e.target);
			}
		});
	}, { threshold: 0.6 });
	root.querySelectorAll('[data-count]').forEach(function (el) { countIO.observe(el); });
})();
