/**
 * About Us page motion (template-parts/about/*.php, styles in about-v2.css):
 * reveals, the facts card ticking in, the "Who we are" words lighting up,
 * the AI scanning beam, the contract timeline filling and the count-ups.
 * With reduced motion everything shows in its finished state.
 */
(function () {
	'use strict';

	var root = document.querySelector('.sln-about');

	if (!root) {
		return;
	}

	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var hasIO = 'IntersectionObserver' in window;

	document.documentElement.classList.add('sln-about-js');

	function clamp(n) {
		return Math.max(0, Math.min(1, n));
	}

	/* Run fn on scroll/resize, once per frame, only while el is near the viewport. */
	function onScroll(el, fn) {
		var ticking = false;
		var near = !hasIO;

		function run() {
			ticking = false;
			fn();
		}

		function request() {
			if (near && !ticking) {
				ticking = true;
				window.requestAnimationFrame(run);
			}
		}

		if (hasIO) {
			new IntersectionObserver(function (entries) {
				near = entries[0].isIntersecting;
				request();
			}, { rootMargin: '200px 0px' }).observe(el);
		}

		window.addEventListener('scroll', request, { passive: true });
		window.addEventListener('resize', request);
		fn();
	}

	/* Add .is-in once an element scrolls into view. */
	function whenSeen(selector, cb, threshold) {
		var items = root.querySelectorAll(selector);

		if (!hasIO || reduce) {
			Array.prototype.forEach.call(items, function (el) {
				el.classList.add('is-in');
				if (cb) {
					cb(el);
				}
			});
			return;
		}

		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (!entry.isIntersecting) {
					return;
				}
				entry.target.classList.add('is-in');
				if (cb) {
					cb(entry.target);
				}
				io.unobserve(entry.target);
			});
		}, { rootMargin: '0px 0px -10% 0px', threshold: threshold || 0.15 });

		Array.prototype.forEach.call(items, function (el) {
			io.observe(el);
		});
	}

	/* Count-ups ---------------------------------------------------------- */

	function countUp(el) {
		var to = parseInt(el.getAttribute('data-about-count'), 10);
		var from = parseInt(el.getAttribute('data-about-from') || '0', 10);

		if (reduce || isNaN(to)) {
			el.textContent = String(to);
			return;
		}

		var start = null;
		var duration = 1400;

		function step(ts) {
			if (!start) {
				start = ts;
			}
			var t = clamp((ts - start) / duration);
			var eased = 1 - Math.pow(1 - t, 3);
			el.textContent = String(Math.round(from + (to - from) * eased));
			if (t < 1) {
				window.requestAnimationFrame(step);
			}
		}

		el.textContent = String(from);
		window.requestAnimationFrame(step);
	}

	/* Who we are: wrap each word so it can light up ----------------------- */

	function initWords() {
		var el = root.querySelector('[data-about-words]');

		if (!el || reduce) {
			return;
		}

		var words = el.textContent.trim().split(/\s+/);
		el.setAttribute('aria-label', el.textContent.trim());
		el.textContent = '';

		var spans = words.map(function (word, i) {
			var span = document.createElement('span');
			span.className = 'sln-about-who__word';
			span.setAttribute('aria-hidden', 'true');
			span.textContent = word;
			el.appendChild(span);
			if (i < words.length - 1) {
				el.appendChild(document.createTextNode(' '));
			}
			return span;
		});

		onScroll(el, function () {
			var rect = el.getBoundingClientRect();
			var vh = window.innerHeight;
			// Starts when the top reaches 85% of the screen, done at 40%.
			var p = clamp((vh * 0.85 - rect.top) / (rect.height + vh * 0.45));
			var lit = Math.round(p * spans.length);

			spans.forEach(function (span, i) {
				span.classList.toggle('is-lit', i < lit);
			});
		});
	}

	/* AI: the beam follows the middle of the screen over the steps ---------- */

	function initScan() {
		var box = root.querySelector('[data-about-scan]');

		if (!box) {
			return;
		}

		var steps = box.querySelectorAll('[data-about-scan-item]');

		onScroll(box, function () {
			var rect = box.getBoundingClientRect();
			var line = window.innerHeight * 0.55;
			var p = reduce ? 1 : clamp((line - rect.top) / rect.height);

			box.style.setProperty('--scan', p.toFixed(4));

			var beamY = rect.top + p * rect.height;
			Array.prototype.forEach.call(steps, function (step) {
				var r = step.getBoundingClientRect();
				step.classList.toggle('is-lit', reduce || beamY >= r.top + r.height * 0.35);
			});
		});
	}

	/* Working with us: the line fills and milestones tick ----------------- */

	function initTimeline() {
		var track = root.querySelector('[data-about-timeline]');

		if (!track) {
			return;
		}

		var items = track.querySelectorAll('[data-about-milestone]');
		var n = items.length;

		onScroll(track, function () {
			var rect = track.getBoundingClientRect();
			var vh = window.innerHeight;
			var vertical = window.matchMedia('(max-width: 991px)').matches;
			var p;

			if (reduce) {
				p = 1;
			} else if (vertical) {
				p = clamp((vh * 0.6 - rect.top) / rect.height);
			} else {
				// Fills while the track crosses from 80% to 35% of the screen.
				p = clamp((vh * 0.8 - rect.top) / (vh * 0.45));
			}

			track.style.setProperty('--fill', p.toFixed(4));

			Array.prototype.forEach.call(items, function (item, i) {
				var at = vertical ? 0 : i / (n - 1);
				var done = vertical
					? item.getBoundingClientRect().top < vh * 0.6
					: p >= at - 0.001;
				item.classList.toggle('is-done', reduce || done);
			});
		});
	}

	/* FAQ: only one answer open at a time ------------------------------- */

	function initFaq() {
		var items = root.querySelectorAll('[data-about-faq]');

		Array.prototype.forEach.call(items, function (item) {
			item.addEventListener('toggle', function () {
				if (!item.open) {
					return;
				}
				Array.prototype.forEach.call(items, function (other) {
					if (other !== item && other.open) {
						other.open = false;
					}
				});
			});
		});
	}

	whenSeen('[data-about-reveal]');
	whenSeen('[data-about-group]', null, 0.25);
	whenSeen('[data-about-facts]', null, 0.3);
	whenSeen('[data-about-numbers]', function (el) {
		Array.prototype.forEach.call(el.querySelectorAll('[data-about-count]'), countUp);
	}, 0.3);

	whenSeen('[data-about-founder-photo]', null, 0.25);
	whenSeen('[data-about-founder-stats]', function (el) {
		Array.prototype.forEach.call(el.querySelectorAll('[data-about-count]'), countUp);
	}, 0.25);

	initWords();
	initScan();
	initTimeline();
	initFaq();
})();
