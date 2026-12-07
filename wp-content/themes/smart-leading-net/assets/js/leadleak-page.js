/**
 * Smart Leading Net — LeadLeak page: reveal on scroll, score tabs, flip cards,
 * live-test console, hero dials and a click-to-load YouTube player.
 */
(function () {
	'use strict';

	var page = document.querySelector('.sln-ll-page');

	if (!page) {
		return;
	}

	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var hasIO = 'IntersectionObserver' in window;

	document.documentElement.classList.add('sln-ll-js');

	function onVisible(elements, callback, options) {
		if (!hasIO || reduceMotion) {
			elements.forEach(callback);
			return;
		}

		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					callback(entry.target);
					observer.unobserve(entry.target);
				}
			});
		}, options || { rootMargin: '0px 0px -10% 0px', threshold: 0.1 });

		elements.forEach(function (el) {
			observer.observe(el);
		});
	}

	/* Reveal */
	onVisible(Array.prototype.slice.call(page.querySelectorAll('[data-ll-reveal]')), function (el) {
		el.classList.add('is-visible');
	});

	/* Hero dials count up */
	page.querySelectorAll('.sln-ll-dial').forEach(function (dial) {
		var label = dial.querySelector('[data-count]');
		var target = parseInt(label ? label.getAttribute('data-count') : '0', 10);

		if (reduceMotion || !target) {
			return;
		}

		var start = null;
		var duration = 1400;
		var delay = dial.closest('.sln-ll-hero__badge--ai') ? 900 : 500;

		dial.style.setProperty('--fill', '0');
		label.textContent = '0';

		window.setTimeout(function () {
			function frame(ts) {
				if (start === null) {
					start = ts;
				}

				var t = Math.min(1, (ts - start) / duration);
				var eased = 1 - Math.pow(1 - t, 3);
				var value = Math.round(target * eased);

				dial.style.setProperty('--fill', String(value));
				label.textContent = String(value);

				if (t < 1) {
					window.requestAnimationFrame(frame);
				}
			}

			window.requestAnimationFrame(frame);
		}, delay);
	});

	/* Score tabs */
	page.querySelectorAll('[data-ll-tabs]').forEach(function (wrap) {
		var tabs = Array.prototype.slice.call(wrap.querySelectorAll('[role="tab"]'));

		function select(tab, focus) {
			tabs.forEach(function (t) {
				var on = t === tab;
				var panel = document.getElementById(t.getAttribute('aria-controls'));

				t.setAttribute('aria-selected', on ? 'true' : 'false');
				t.tabIndex = on ? 0 : -1;

				if (!panel) {
					return;
				}

				panel.hidden = !on;
				panel.classList.remove('is-entering');

				if (on && !reduceMotion) {
					void panel.offsetWidth;
					panel.classList.add('is-entering');
				}
			});

			if (focus) {
				tab.focus();
			}
		}

		tabs.forEach(function (tab, i) {
			tab.addEventListener('click', function () {
				select(tab, false);
			});

			tab.addEventListener('keydown', function (event) {
				var next = null;

				if ('ArrowRight' === event.key) {
					next = tabs[(i + 1) % tabs.length];
				} else if ('ArrowLeft' === event.key) {
					next = tabs[(i - 1 + tabs.length) % tabs.length];
				} else if ('Home' === event.key) {
					next = tabs[0];
				} else if ('End' === event.key) {
					next = tabs[tabs.length - 1];
				}

				if (next) {
					event.preventDefault();
					select(next, true);
				}
			});
		});
	});

	/* Flip cards: tap to flip on touch screens */
	page.querySelectorAll('.sln-ll-flip__inner').forEach(function (card) {
		card.addEventListener('click', function () {
			card.setAttribute('aria-pressed', 'true' === card.getAttribute('aria-pressed') ? 'false' : 'true');
		});
	});

	/* Live-test console plays once when in view */
	var consoleEl = page.querySelector('[data-ll-console]');

	if (consoleEl) {
		var status = consoleEl.querySelector('[data-ll-status]');
		var count = consoleEl.querySelectorAll('.sln-ll-console__events li').length;

		onVisible([consoleEl], function () {
			consoleEl.classList.add('is-running');

			if (!status) {
				return;
			}

			window.setTimeout(function () {
				status.textContent = 'Test form sent. Checking tracking…';
			}, reduceMotion ? 0 : 900);

			window.setTimeout(function () {
				status.textContent = '1 leak found: Meta Pixel did not fire';
				consoleEl.classList.add('is-done');
			}, reduceMotion ? 0 : 1100 + count * 900 + 300);
		}, { threshold: 0.4 });
	}

	/* YouTube: load the player only when clicked */
	page.querySelectorAll('[data-ll-player]').forEach(function (player) {
		var button = player.querySelector('button');
		var id = player.getAttribute('data-video');

		if (!button || !id) {
			return;
		}

		button.addEventListener('click', function () {
			var iframe = document.createElement('iframe');

			iframe.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(id) + '?autoplay=1&rel=0&modestbranding=1';
			iframe.title = 'LeadLeak demo video';
			iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
			iframe.allowFullscreen = true;

			player.replaceChild(iframe, button);
			iframe.focus();
		});
	});
})();
