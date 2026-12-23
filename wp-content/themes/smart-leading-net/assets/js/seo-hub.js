/**
 * Main SEO page: hero search demo, reveals, service tabs, stacking layers,
 * project phases, pledge words. Everything is readable without it.
 */
(function () {
	'use strict';

	var root = document.querySelector('.sln-seohub');

	if (!root || !('IntersectionObserver' in window)) {
		return;
	}

	var calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var all = function (sel, el) {
		return Array.prototype.slice.call((el || root).querySelectorAll(sel));
	};
	var clamp = function (n) {
		return Math.min(1, Math.max(0, n));
	};

	/* Service tabs */
	all('[data-sh-tabs]').forEach(function (wrap) {
		var list = wrap.querySelector('[role="tablist"]');
		var tabs = all('[role="tab"]', wrap);
		var panels = all('.sh-panel', wrap);

		function show(index, focus) {
			tabs.forEach(function (tab, i) {
				tab.setAttribute('aria-selected', i === index ? 'true' : 'false');
				tab.tabIndex = i === index ? 0 : -1;
				panels[i].hidden = i !== index;
			});

			if (list.scrollWidth > list.clientWidth) {
				list.scrollTo({ left: tabs[index].offsetLeft - list.offsetLeft - 16, behavior: calm ? 'auto' : 'smooth' });
			}

			if (focus) {
				tabs[index].focus({ preventScroll: true });
			}
		}

		tabs.forEach(function (tab, i) {
			panels[i].setAttribute('role', 'tabpanel');
			panels[i].setAttribute('aria-labelledby', tab.id);
			tab.addEventListener('click', function () {
				show(i);
			});
			tab.addEventListener('keydown', function (event) {
				var next = { ArrowDown: i + 1, ArrowRight: i + 1, ArrowUp: i - 1, ArrowLeft: i - 1, Home: 0, End: tabs.length - 1 }[event.key];

				if (undefined !== next) {
					event.preventDefault();
					show((next + tabs.length) % tabs.length, true);
				}
			});
		});

		list.hidden = false;
		wrap.classList.add('is-on');
		show(0);
	});

	/* Client work: a deck of projects. Pick one (button, back card or swipe). */
	all('[data-sh-deck]').forEach(function (deck) {
		var items = all('.sh-proj', deck);
		var nav = deck.querySelector('.sh-deck__nav');
		var buttons = all('button', nav);
		var front = 0;
		var startX = 0;
		var startY = 0;

		function show(index) {
			front = (index + items.length) % items.length;
			items.forEach(function (item, i) {
				var place = (i - front + items.length) % items.length;
				item.style.setProperty('--o', place);
				item.classList.toggle('is-front', 0 === place);
				buttons[i].setAttribute('aria-pressed', 0 === place ? 'true' : 'false');
			});

			if (nav.scrollWidth > nav.clientWidth) {
				nav.scrollTo({ left: buttons[front].offsetLeft - nav.offsetLeft - 16, behavior: calm ? 'auto' : 'smooth' });
			}
		}

		items.forEach(function (item, i) {
			item.querySelector('.sh-proj__shot').addEventListener('click', function () {
				if (i !== front) {
					show(i);
				}
			});
			buttons[i].addEventListener('click', function () {
				show(i);
			});
		});

		var list = deck.querySelector('.sh-deck__list');
		list.addEventListener('touchstart', function (event) {
			startX = event.touches[0].clientX;
			startY = event.touches[0].clientY;
		}, { passive: true });
		list.addEventListener('touchend', function (event) {
			var x = event.changedTouches[0].clientX - startX;
			var y = event.changedTouches[0].clientY - startY;

			if (Math.abs(x) > 45 && Math.abs(x) > Math.abs(y) * 1.5) {
				show(front + (x < 0 ? 1 : -1));
			}
		}, { passive: true });

		deck.classList.add('is-deck');
		nav.hidden = false;
		show(0);
	});

	/* Industries: hover or tap lights an icon; otherwise the light moves along. */
	all('[data-sh-inds]').forEach(function (list) {
		var items = all('li', list);
		var at = -1;
		var seen = false;
		var held = false;

		function light(index) {
			at = index;
			items.forEach(function (item, i) {
				item.classList.toggle('is-on', i === index);
			});
		}

		items.forEach(function (item, i) {
			item.addEventListener('mouseenter', function () {
				held = true;
				light(i);
			});
			item.addEventListener('click', function () {
				light(i);
			});
		});
		list.addEventListener('mouseleave', function () {
			held = false;
		});

		if (calm) {
			return;
		}

		new IntersectionObserver(function (entries) {
			seen = entries[0].isIntersecting;
		}, { threshold: 0.3 }).observe(list);
		window.setInterval(function () {
			if (seen && !held && !document.hidden) {
				light((at + 1) % items.length);
			}
		}, 1800);
	});

	/* Problem panels and project phases: one open at a time. Panels also open on hover. */
	all('[data-sh-leaks]').forEach(function (list) {
		var items = all('.sh-leak, .sh-phase', list);
		var hover = window.matchMedia('(hover: hover) and (min-width: 901px)');

		function open(index) {
			items.forEach(function (item, i) {
				item.classList.toggle('is-open', i === index);
				item.querySelector('button').setAttribute('aria-expanded', i === index ? 'true' : 'false');
			});
		}

		items.forEach(function (item, i) {
			var wait;
			item.addEventListener('click', function () {
				var before = item.getBoundingClientRect().top;
				open(i);
				// Keep the tapped item in place when one above it closes.
				window.scrollBy({ top: item.getBoundingClientRect().top - before, behavior: 'instant' });
			});
			item.addEventListener('mouseenter', function () {
				if (hover.matches && item.classList.contains('sh-leak')) {
					wait = window.setTimeout(open, 120, i);
				}
			});
			item.addEventListener('mouseleave', function () {
				window.clearTimeout(wait);
			});
		});

		list.classList.add('is-on');
		open(0);
	});

	if (calm) {
		all('.sh-plates i').forEach(function (plate) {
			plate.classList.add('is-on');
		});
		return;
	}

	root.classList.add('sh-js');

	/* Reveals */
	var seen = new IntersectionObserver(function (entries) {
		entries.forEach(function (entry) {
			if (entry.isIntersecting) {
				entry.target.classList.add('is-in');
				seen.unobserve(entry.target);
			}
		});
	}, { rootMargin: '0px 0px -8% 0px' });

	all('[data-sh-reveal]').forEach(function (el) {
		seen.observe(el);
	});

	/* Pledge: one span per word */
	all('[data-sh-words]').forEach(function (el) {
		var words = el.textContent.trim().split(/\s+/);
		el.textContent = '';
		words.forEach(function (word, i) {
			var span = document.createElement('span');
			span.textContent = word;
			el.appendChild(span);
			if (i < words.length - 1) {
				el.appendChild(document.createTextNode(' '));
			}
		});
	});

	/* Scroll-driven parts */
	var cards = all('.sh-layer');
	var plates = all('.sh-plates i');
	var pledge = root.querySelector('[data-sh-words]');
	var pledgeWords = pledge ? all('span', pledge) : [];
	var ticking = false;

	function update() {
		ticking = false;
		var vh = window.innerHeight;

		if (cards.length) {
			var current = 0;
			cards.forEach(function (card, i) {
				var next = cards[i + 1];
				if (card.getBoundingClientRect().top < vh * 0.55) {
					current = i;
				}
				if (!next) {
					return;
				}
				var top = parseFloat(window.getComputedStyle(card).top) || 0;
				var q = clamp(1 - (next.getBoundingClientRect().top - top) / card.offsetHeight);
				card.style.transform = q > 0 ? 'perspective(1400px) rotateX(' + (q * 8).toFixed(2) + 'deg) scale(' + (1 - q * 0.05).toFixed(4) + ')' : '';
			});
			plates.forEach(function (plate, i) {
				plate.classList.toggle('is-on', i <= current);
				plate.classList.toggle('is-now', i === current);
			});
		}

		if (pledge) {
			var box = pledge.getBoundingClientRect();
			var done = clamp((vh * 0.85 - box.top) / (vh * 0.4 + box.height * 0.5)) * pledgeWords.length;
			pledgeWords.forEach(function (word, i) {
				word.classList.toggle('is-lit', i < done);
			});
		}
	}

	function onScroll() {
		if (!ticking) {
			ticking = true;
			window.requestAnimationFrame(update);
		}
	}

	window.addEventListener('scroll', onScroll, { passive: true });
	window.addEventListener('resize', onScroll);
	update();

	/* Hero search demo: Google → Google Maps → AI search */
	var finder = root.querySelector('[data-sh-finder]');

	if (finder) {
		var query = finder.querySelector('[data-sh-query]');
		var tabs = all('.sh-finder__tabs span', finder);
		var panes = all('.sh-finder__pane', finder);
		var texts = ['kitchen remodeling company', 'kitchen remodeling near me', 'who can remodel my kitchen?'];
		var at = 0;
		var visible = false;
		var typing;

		new IntersectionObserver(function (entries) {
			visible = entries[0].isIntersecting;
		}).observe(finder);

		window.setInterval(function () {
			if (!visible || document.hidden) {
				return;
			}

			at = (at + 1) % panes.length;
			finder.querySelector('.sh-finder__tabs').style.setProperty('--at', at);
			tabs.forEach(function (tab, i) {
				tab.classList.toggle('is-on', i === at);
			});
			panes.forEach(function (pane, i) {
				pane.classList.toggle('is-on', i === at);
			});

			var n = 0;
			window.clearInterval(typing);
			typing = window.setInterval(function () {
				n++;
				query.textContent = texts[at].slice(0, n);
				if (n >= texts[at].length) {
					window.clearInterval(typing);
				}
			}, 38);
		}, 4600);
	}
}());
