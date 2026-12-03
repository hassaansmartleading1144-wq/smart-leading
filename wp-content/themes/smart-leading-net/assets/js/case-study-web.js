/* Website design case study: before/after slider, visitor tabs, section nav, colour copy. */
(function () {
	'use strict';
	var root = document.querySelector('.sls-csw');
	if (!root) { return; }
	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	// Before / after slider (range input drives --pos).
	root.querySelectorAll('.sls-csw__compare').forEach(function (fig) {
		var range = fig.querySelector('.sls-csw__compare-range');
		if (!range) { return; }
		var set = function (v) { fig.style.setProperty('--pos', v + '%'); };
		range.addEventListener('input', function () { fig.classList.remove('is-hinting'); set(range.value); });
		['pointerdown', 'touchstart'].forEach(function (ev) {
			range.addEventListener(ev, function () { fig.classList.add('is-dragging'); }, { passive: true });
		});
		['pointerup', 'touchend', 'blur'].forEach(function (ev) {
			range.addEventListener(ev, function () { fig.classList.remove('is-dragging'); });
		});
		// One gentle sweep when it first comes into view, so people see it moves.
		if (!reduce && 'IntersectionObserver' in window) {
			var io = new IntersectionObserver(function (entries) {
				if (!entries[0].isIntersecting) { return; }
				io.disconnect();
				fig.classList.add('is-hinting');
				var steps = [[600, 72], [1600, 30], [2600, 50]];
				steps.forEach(function (s) {
					setTimeout(function () {
						if (!fig.classList.contains('is-hinting')) { return; }
						set(s[1]);
						range.value = s[1];
					}, s[0]);
				});
				setTimeout(function () { fig.classList.remove('is-hinting'); }, 3600);
			}, { threshold: 0.5 });
			io.observe(fig);
		}
	});

	// Visitor tabs (arrow keys move between tabs).
	root.querySelectorAll('[data-tabs]').forEach(function (box) {
		var tabs = Array.prototype.slice.call(box.querySelectorAll('[role="tab"]'));
		var select = function (tab, focus) {
			tabs.forEach(function (t) {
				var on = t === tab;
				t.setAttribute('aria-selected', on ? 'true' : 'false');
				t.tabIndex = on ? 0 : -1;
				var panel = document.getElementById(t.getAttribute('aria-controls'));
				if (panel) { panel.hidden = !on; }
			});
			if (focus) { tab.focus(); }
			if (tab.scrollIntoView && window.matchMedia('(max-width: 991px)').matches) {
				tab.scrollIntoView({ block: 'nearest', inline: 'nearest', behavior: reduce ? 'auto' : 'smooth' });
			}
		};
		tabs.forEach(function (tab, i) {
			tab.addEventListener('click', function () { select(tab, false); });
			tab.addEventListener('keydown', function (e) {
				var next = null;
				if (e.key === 'ArrowDown' || e.key === 'ArrowRight') { next = tabs[(i + 1) % tabs.length]; }
				if (e.key === 'ArrowUp' || e.key === 'ArrowLeft') { next = tabs[(i - 1 + tabs.length) % tabs.length]; }
				if (e.key === 'Home') { next = tabs[0]; }
				if (e.key === 'End') { next = tabs[tabs.length - 1]; }
				if (next) { e.preventDefault(); select(next, true); }
			});
		});
	});

	// Highlight the section in view in the sticky nav.
	var links = Array.prototype.slice.call(root.querySelectorAll('.sls-csw__nav a'));
	if (links.length && 'IntersectionObserver' in window) {
		var byId = {};
		links.forEach(function (a) { byId[a.getAttribute('href').slice(1)] = a; });
		var navIO = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				if (!e.isIntersecting) { return; }
				links.forEach(function (a) { a.classList.remove('is-active'); });
				var a = byId[e.target.id];
				if (a) {
					a.classList.add('is-active');
					var ul = a.closest('ul');
					if (ul) { ul.scrollTo({ left: a.offsetLeft - 24, behavior: reduce ? 'auto' : 'smooth' }); }
				}
			});
		}, { rootMargin: '-45% 0px -50% 0px' });
		Object.keys(byId).forEach(function (id) {
			var sec = document.getElementById(id);
			if (sec) { navIO.observe(sec); }
		});
	}

	// Click a colour to copy its hex code.
	root.querySelectorAll('[data-copy]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var hex = btn.getAttribute('data-copy');
			if (!navigator.clipboard) { return; }
			navigator.clipboard.writeText(hex).then(function () {
				btn.classList.add('is-copied');
				setTimeout(function () { btn.classList.remove('is-copied'); }, 1600);
			});
		});
	});
})();
