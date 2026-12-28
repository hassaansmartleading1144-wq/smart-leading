/**
 * Homepage regional heads: one panel open at a time (hover, tap or keyboard),
 * live local time per market, and a staggered entrance. The panel for the
 * visitor's own time zone opens first; nothing is stored or sent.
 */
(function () {
	'use strict';

	var section = document.querySelector('[data-home-regions]');
	if (!section) {
		return;
	}

	var panels = Array.prototype.slice.call(section.querySelectorAll('[data-region]'));
	var mouse = {};
	var canHover = window.matchMedia('(hover: hover) and (min-width: 992px)');

	/* Which panel is open --------------------------------------------------- */
	function open(panel) {
		panels.forEach(function (p) {
			var on = p === panel;
			p.classList.toggle('is-open', on);
			p.querySelector('[data-region-toggle]').setAttribute('aria-expanded', on ? 'true' : 'false');
		});
	}

	function homeRegion() {
		var zone = '';
		try {
			zone = Intl.DateTimeFormat().resolvedOptions().timeZone || '';
		} catch (e) {}
		if (/^Australia\//.test(zone)) {
			return 'au';
		}
		if (/^Europe\/(London|Belfast|Jersey|Guernsey|Isle_of_Man)$/.test(zone)) {
			return 'uk';
		}
		return /^Europe\//.test(zone) ? 'eu' : 'us';
	}

	var start = homeRegion();
	open(panels.filter(function (p) { return p.getAttribute('data-region') === start; })[0] || panels[0]);
	section.classList.add('is-ready');

	panels.forEach(function (panel) {
		panel.querySelector('[data-region-toggle]').addEventListener('click', function () {
			open(panel);
		});
		panel.addEventListener('pointermove', function (event) {
			// Only a real move counts: panels also slide under a resting mouse.
			var moved = event.screenX !== mouse.x || event.screenY !== mouse.y;
			mouse = { x: event.screenX, y: event.screenY };
			if (moved && event.pointerType === 'mouse' && canHover.matches && !panel.classList.contains('is-open')) {
				open(panel);
			}
		});
	});

	/* Local time ------------------------------------------------------------ */
	var clocks = [];
	Array.prototype.forEach.call(section.querySelectorAll('[data-region-clock]'), function (el) {
		try {
			clocks.push({
				el: el,
				out: el.querySelector('.home-regions__time'),
				format: new Intl.DateTimeFormat('en-US', { hour: 'numeric', minute: '2-digit', timeZone: el.getAttribute('data-region-clock') })
			});
		} catch (e) {}
	});

	function tick() {
		var now = new Date();
		clocks.forEach(function (clock) {
			clock.out.textContent = clock.format.format(now);
			clock.el.hidden = false;
		});
		window.setTimeout(tick, 60000 - (Date.now() % 60000) + 50);
	}
	tick();

	/* Entrance --------------------------------------------------------------- */
	if (!('IntersectionObserver' in window)) {
		section.classList.add('is-in');
		return;
	}

	section.classList.add('is-armed');
	var io = new IntersectionObserver(function (entries) {
		if (entries[0].isIntersecting) {
			section.classList.add('is-in');
			io.disconnect();
		}
	}, { rootMargin: '0px 0px -12% 0px' });
	io.observe(section.querySelector('.home-regions__list'));
})();
