/**
 * Smart Leading Net — Homepage sections: hero slides with USP cards (pinned
 * scroll on desktop), services card deck, Why-us 3D card stack, sliders,
 * scroll effects on the lower sections and scroll reveal.
 */
(function () {
	'use strict';

	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	document.documentElement.classList.add('sls-home-js');

	function toArray(list) {
		return Array.prototype.slice.call(list);
	}

	/* Hero USP cards: the active card on top, earlier ones tilted behind ---- */
	function syncUsp(scope, index) {
		toArray(scope.querySelectorAll('[data-usp-card]')).forEach(function (card, i) {
			card.classList.remove('is-top', 'is-under', 'is-waiting');
			if (i === index) {
				card.classList.add('is-top');
				card.removeAttribute('aria-hidden');
			} else {
				card.classList.add(i < index ? 'is-under' : 'is-waiting');
				card.setAttribute('aria-hidden', 'true');
			}
			card.style.setProperty('--d', i < index ? String(index - i) : '0');
		});
	}

	/* Hero slides ---------------------------------------------------------- */
	/*
	 * Desktop (992px+, motion allowed, hero fits the screen): the hero pins
	 * and scrolling moves through the three slides. Elsewhere the slides
	 * rotate on a timer as before.
	 */
	function initHero() {
		var hero = document.querySelector('[data-home-hero]');
		if (!hero) {
			return;
		}

		var slides = toArray(hero.querySelectorAll('[data-home-slide]'));
		var dots = toArray(hero.querySelectorAll('[data-home-dot]'));
		var pin = hero.querySelector('[data-hero-pin]');
		var container = hero.querySelector('.hero-banner__container');
		var desktop = window.matchMedia('(min-width: 992px)');
		var interval = 7000;
		var current = 0;
		var timer = null;
		var paused = false;
		var pinned = false;
		var step = 0;
		var ticking = false;

		syncUsp(hero, 0);

		if (slides.length < 2) {
			return;
		}

		hero.style.setProperty('--home-hero-interval', interval + 'ms');

		function show(index) {
			current = (index + slides.length) % slides.length;
			hero.classList.add('has-rotated');

			slides.forEach(function (slide, i) {
				var active = i === current;
				slide.classList.toggle('is-active', active);
				if (active) {
					slide.removeAttribute('aria-hidden');
					slide.removeAttribute('inert');
				} else {
					slide.setAttribute('aria-hidden', 'true');
					slide.setAttribute('inert', '');
				}
			});

			syncUsp(hero, current);

			dots.forEach(function (dot, i) {
				var active = i === current;
				dot.classList.toggle('is-active', active);
				dot.setAttribute('aria-selected', active ? 'true' : 'false');
				// Restart the progress animation.
				var fill = dot.querySelector('.home-hero__dot-fill');
				if (fill && active) {
					fill.style.animation = 'none';
					void fill.offsetWidth;
					fill.style.animation = '';
				}
			});
		}

		function stop() {
			window.clearInterval(timer);
			timer = null;
			hero.classList.remove('is-autoplay');
		}

		function start() {
			stop();
			if (reduceMotion || pinned) {
				return;
			}
			hero.classList.add('is-autoplay');
			timer = window.setInterval(function () {
				if (!paused && !document.hidden) {
					show(current + 1);
				}
			}, interval);
		}

		/* Pinned scroll (desktop) ------------------------------------------- */
		function pinTop() {
			return pin ? parseFloat(window.getComputedStyle(pin).top) || 0 : 0;
		}

		function canPin() {
			if (!pin || !container || reduceMotion || !desktop.matches) {
				return false;
			}
			var headerH = parseFloat(window.getComputedStyle(document.documentElement).getPropertyValue('--header-height')) || 100;
			return container.offsetHeight + 70 <= window.innerHeight - headerH;
		}

		function onScroll() {
			ticking = false;
			if (!pinned) {
				return;
			}
			var scrolled = pinTop() - hero.getBoundingClientRect().top;
			var index = Math.max(0, Math.min(slides.length - 1, Math.round(scrolled / step)));
			if (index !== current) {
				show(index);
			}
		}

		function requestScroll() {
			if (pinned && !ticking) {
				ticking = true;
				window.requestAnimationFrame(onScroll);
			}
		}

		function layoutPin() {
			var should = canPin();
			if (should !== pinned) {
				pinned = should;
				hero.classList.toggle('is-pinned', pinned);
				if (!pinned) {
					hero.style.height = '';
				}
				start();
			}
			if (pinned) {
				step = Math.round(window.innerHeight * 0.55);
				hero.style.height = (pin.offsetHeight + step * (slides.length - 1)) + 'px';
				onScroll();
			}
		}

		dots.forEach(function (dot, i) {
			dot.addEventListener('click', function () {
				if (pinned) {
					var target = window.pageYOffset + hero.getBoundingClientRect().top - pinTop() + i * step + 2;
					window.scrollTo({ top: target, behavior: reduceMotion ? 'auto' : 'smooth' });
					return;
				}
				show(i);
				start();
			});
		});

		function pause() {
			paused = true;
			hero.classList.add('is-paused');
		}

		function resume() {
			paused = false;
			hero.classList.remove('is-paused');
		}

		var content = hero.querySelector('.hero-banner__content');
		if (content) {
			content.addEventListener('mouseenter', pause);
			content.addEventListener('mouseleave', resume);
			content.addEventListener('focusin', pause);
			content.addEventListener('focusout', resume);
		}

		window.addEventListener('scroll', requestScroll, { passive: true });
		window.addEventListener('resize', layoutPin);
		window.addEventListener('load', layoutPin);

		layoutPin();
		start();
	}

	/* Services: dropping card deck ----------------------------------------- */
	function initDeck() {
		var section = document.querySelector('[data-home-deck]');
		if (!section) {
			return;
		}

		var wrap = section.querySelector('.home-svc');
		var cards = toArray(section.querySelectorAll('[data-deck-card]'));
		var tabsWrap = section.querySelector('[data-deck-tabs]');
		var tabs = toArray(section.querySelectorAll('[data-deck-tab]'));
		var controls = section.querySelector('[data-deck-controls]');
		var counter = section.querySelector('[data-deck-current]');
		var stage = section.querySelector('.home-svc__stage');
		var n = cards.length;
		var interval = 6000;
		var current = 0;
		var timer = null;
		var hovering = false;
		var focused = false;
		var inView = false;

		if (!wrap || n < 2) {
			return;
		}

		wrap.classList.add('is-deck');
		wrap.style.setProperty('--deck-interval', interval + 'ms');
		tabsWrap.hidden = false;
		controls.hidden = false;
		// The cards become tab panels, so the list around them is only layout.
		section.querySelector('[data-deck]').setAttribute('role', 'presentation');
		cards.forEach(function (card) {
			card.setAttribute('role', 'tabpanel');
		});

		function pad(i) {
			return (i < 9 ? '0' : '') + (i + 1);
		}

		function restartFill() {
			var fill = tabs[current] && tabs[current].querySelector('.home-svc__tab-fill');
			if (fill) {
				fill.style.animation = 'none';
				void fill.offsetWidth;
				fill.style.animation = '';
			}
		}

		function layout() {
			cards.forEach(function (card, i) {
				var p = (i - current + n) % n;
				card.style.setProperty('--p', String(Math.min(p, 4)));
				card.classList.toggle('is-front', p === 0);
				card.classList.toggle('is-hidden', p > 3);
				if (p === 0) {
					card.removeAttribute('aria-hidden');
					card.removeAttribute('inert');
				} else {
					card.setAttribute('aria-hidden', 'true');
					card.setAttribute('inert', '');
				}
			});

			tabs.forEach(function (tab, i) {
				var active = i === current;
				tab.classList.toggle('is-active', active);
				tab.setAttribute('aria-selected', active ? 'true' : 'false');
				tab.setAttribute('tabindex', active ? '0' : '-1');
			});

			if (counter) {
				counter.textContent = pad(current);
			}

			// Keep the active pill in view (tablet and phone row).
			var tab = tabs[current];
			if (tab && tabsWrap.scrollWidth > tabsWrap.clientWidth + 2) {
				tabsWrap.scrollTo({ left: tab.offsetLeft - 16, behavior: reduceMotion ? 'auto' : 'smooth' });
			}

			restartFill();
		}

		function go(target, backwards) {
			target = (target + n) % n;
			if (target === current) {
				return;
			}

			var old = cards[current];

			if (reduceMotion) {
				current = target;
				layout();
				return;
			}

			if (backwards && target === (current - 1 + n) % n) {
				// The previous card rises back up onto the front.
				var card = cards[target];
				current = target;
				layout();
				card.classList.remove('is-rising');
				void card.offsetWidth;
				card.classList.add('is-rising');
				window.setTimeout(function () {
					card.classList.remove('is-rising');
				}, 700);
				return;
			}

			// The front card drops away; the stack moves forward.
			old.classList.remove('is-dropping');
			void old.offsetWidth;
			old.classList.add('is-dropping');
			current = target;
			layout();
			window.setTimeout(function () {
				old.classList.remove('is-dropping');
			}, 720);
		}

		function stop() {
			window.clearInterval(timer);
			timer = null;
			wrap.classList.remove('is-autoplay');
		}

		function start() {
			stop();
			if (reduceMotion || !inView || hovering || focused) {
				wrap.classList.toggle('is-paused', inView && (hovering || focused));
				return;
			}
			wrap.classList.remove('is-paused');
			wrap.classList.add('is-autoplay');
			restartFill();
			timer = window.setInterval(function () {
				if (!document.hidden) {
					go(current + 1, false);
				}
			}, interval);
		}

		tabs.forEach(function (tab, i) {
			tab.addEventListener('click', function () {
				go(i, i < current);
			});

			tab.addEventListener('keydown', function (event) {
				var next = null;
				if (event.key === 'ArrowDown' || event.key === 'ArrowRight') {
					next = (i + 1) % n;
				} else if (event.key === 'ArrowUp' || event.key === 'ArrowLeft') {
					next = (i - 1 + n) % n;
				} else if (event.key === 'Home') {
					next = 0;
				} else if (event.key === 'End') {
					next = n - 1;
				}
				if (next !== null) {
					event.preventDefault();
					go(next, next < i);
					tabs[next].focus();
				}
			});
		});

		section.querySelector('[data-deck-prev]').addEventListener('click', function () {
			go(current - 1, true);
		});

		section.querySelector('[data-deck-next]').addEventListener('click', function () {
			go(current + 1, false);
		});

		// Swipe sideways on the deck (vertical page scroll stays free).
		var startX = null;
		var startY = null;
		var swiped = false;
		stage.addEventListener('pointerdown', function (event) {
			startX = event.clientX;
			startY = event.clientY;
			swiped = false;
		});
		stage.addEventListener('pointerup', function (event) {
			if (startX === null) {
				return;
			}
			var dx = event.clientX - startX;
			var dy = event.clientY - startY;
			startX = null;
			if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) {
				swiped = true;
				go(dx < 0 ? current + 1 : current - 1, dx > 0);
				start();
			}
		});
		stage.addEventListener('click', function (event) {
			if (swiped) {
				event.preventDefault();
				swiped = false;
			}
		}, true);

		wrap.addEventListener('mouseenter', function () {
			hovering = true;
			start();
		});
		wrap.addEventListener('mouseleave', function () {
			hovering = false;
			start();
		});
		wrap.addEventListener('focusin', function () {
			focused = true;
			start();
		});
		wrap.addEventListener('focusout', function () {
			focused = false;
			start();
		});

		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (entries) {
				inView = entries[0].isIntersecting;
				start();
			}, { threshold: 0.35 }).observe(wrap);
		}

		layout();
	}

	/* Why us: covered cards tilt back in 3D --------------------------------- */
	function initWhyStack() {
		var section = document.querySelector('[data-home-why]');
		if (!section || reduceMotion) {
			return;
		}

		var cards = toArray(section.querySelectorAll('[data-why-card]'));
		var inners = cards.map(function (card) {
			return card.querySelector('.home-why__card-inner');
		});
		var active = true;
		var ticking = false;

		if (cards.length < 2) {
			return;
		}

		function update() {
			ticking = false;
			for (var i = 0; i < cards.length - 1; i++) {
				var r = cards[i].getBoundingClientRect();
				var d = cards[i + 1].getBoundingClientRect().top - r.top;
				var p = 1 - Math.max(0, Math.min(1, d / r.height));
				inners[i].style.setProperty('--p', p.toFixed(3));
			}
		}

		function request() {
			if (active && !ticking) {
				ticking = true;
				window.requestAnimationFrame(update);
			}
		}

		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (entries) {
				active = entries[0].isIntersecting;
				request();
			}).observe(section);
		}

		window.addEventListener('scroll', request, { passive: true });
		window.addEventListener('resize', request);
		update();
	}

	/* Scroll reveal ------------------------------------------------------------ */
	function initReveal() {
		var items = document.querySelectorAll('[data-home-reveal]');

		if (!('IntersectionObserver' in window)) {
			items.forEach(function (el) {
				el.classList.add('is-revealed');
			});
			return;
		}

		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (!entry.isIntersecting) {
					return;
				}
				var el = entry.target;
				el.classList.add('is-revealed');
				observer.unobserve(el);
			});
		}, { rootMargin: '0px 0px -10% 0px', threshold: 0.15 });

		items.forEach(function (el) {
			observer.observe(el);
		});
	}

	/* Partner slider (mobile: two badges on screen) ------------------------ */
	function initPartners() {
		var section = document.querySelector('[data-home-partners]');
		if (!section) {
			return;
		}

		var list = section.querySelector('.home-partners__list');
		var items = Array.prototype.slice.call(list.children);
		var dots = Array.prototype.slice.call(section.querySelectorAll('.home-partners__dot'));
		var mobile = window.matchMedia('(max-width: 767.98px)');
		var timer = null;
		var userBusy = false;

		function perView() {
			return 2;
		}

		function positions() {
			return Math.max(1, items.length - perView() + 1);
		}

		function currentIndex() {
			var step = items[1] ? items[1].offsetLeft - items[0].offsetLeft : list.clientWidth;
			return Math.round(list.scrollLeft / step);
		}

		function updateDots() {
			var count = positions();
			var index = Math.min(currentIndex(), count - 1);
			dots.forEach(function (dot, i) {
				dot.hidden = i >= count;
				dot.classList.toggle('is-active', i === index);
			});
		}

		function goTo(index) {
			var target = items[index];
			if (target) {
				list.scrollTo({ left: target.offsetLeft - items[0].offsetLeft, behavior: reduceMotion ? 'auto' : 'smooth' });
			}
		}

		function stop() {
			window.clearInterval(timer);
			timer = null;
		}

		function start() {
			stop();
			if (!mobile.matches || reduceMotion) {
				return;
			}
			timer = window.setInterval(function () {
				if (userBusy || document.hidden) {
					return;
				}
				var next = currentIndex() + 1;
				goTo(next >= positions() ? 0 : next);
			}, 3000);
		}

		list.addEventListener('scroll', function () {
			window.requestAnimationFrame(updateDots);
		}, { passive: true });

		list.addEventListener('touchstart', function () {
			userBusy = true;
		}, { passive: true });

		list.addEventListener('touchend', function () {
			window.setTimeout(function () {
				userBusy = false;
			}, 4000);
		}, { passive: true });

		if (mobile.addEventListener) {
			mobile.addEventListener('change', function () {
				updateDots();
				start();
			});
		}

		updateDots();
		start();
	}

	/* Partner badges: tilt toward the mouse (mouse and trackpad only) ----- */
	function initPartnerTilt() {
		if (reduceMotion || !window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
			return;
		}

		document.querySelectorAll('.home-partners__card').forEach(function (card) {
			card.addEventListener('pointermove', function (event) {
				var r = card.getBoundingClientRect();
				var x = (event.clientX - r.left) / r.width;
				var y = (event.clientY - r.top) / r.height;
				card.style.setProperty('--ry', ((x - 0.5) * 16).toFixed(2) + 'deg');
				card.style.setProperty('--rx', ((0.5 - y) * 16).toFixed(2) + 'deg');
				card.style.setProperty('--mx', (x * 100).toFixed(1) + '%');
				card.style.setProperty('--my', (y * 100).toFixed(1) + '%');
				card.classList.add('is-tilting');
			});

			card.addEventListener('pointerleave', function () {
				card.classList.remove('is-tilting');
				card.style.removeProperty('--rx');
				card.style.removeProperty('--ry');
			});
		});
	}

	/* Scroll helper: run fn on scroll/resize only while el is near view ---- */
	function onScrollWhileVisible(el, fn) {
		var active = true;
		var ticking = false;

		function run() {
			ticking = false;
			fn();
		}

		function request() {
			if (active && !ticking) {
				ticking = true;
				window.requestAnimationFrame(run);
			}
		}

		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (entries) {
				active = entries[0].isIntersecting;
				request();
			}, { rootMargin: '200px 0px' }).observe(el);
		}

		window.addEventListener('scroll', request, { passive: true });
		window.addEventListener('resize', request);
		fn();
	}

	/* Offer seal: the text ring turns as you scroll ------------------------- */
	function initOfferSeal() {
		var seal = document.querySelector('[data-offer-seal]');
		if (!seal || reduceMotion) {
			return;
		}

		onScrollWhileVisible(seal, function () {
			var r = seal.getBoundingClientRect();
			var spin = (window.innerHeight - r.top) * 0.35;
			seal.style.setProperty('--spin', spin.toFixed(1) + 'deg');
		});
	}

	/* Lead steps: the line draws and each step lights up in turn ----------- */
	function initLeadFlow() {
		var flow = document.querySelector('[data-lead-steps]');
		if (!flow || reduceMotion) {
			return;
		}

		var track = flow.querySelector('.home-leads__track');
		var steps = toArray(flow.querySelectorAll('[data-lead-step]'));
		var last = steps.length - 1;

		if (!track || last < 1) {
			return;
		}

		flow.classList.add('is-tracking');

		onScrollWhileVisible(flow, function () {
			var r = flow.getBoundingClientRect();
			var vh = window.innerHeight;
			var span = Math.max(r.height * 0.9, vh * 0.45);
			var lp = Math.max(0, Math.min(1, (vh * 0.75 - r.top) / span));

			track.style.setProperty('--lp', lp.toFixed(3));
			steps.forEach(function (step, i) {
				step.classList.toggle('is-lit', lp >= i / last - 0.02);
			});
		});
	}

	/* Final CTA: glow follows the mouse, underline draws, box types -------- */
	function initFinalCta() {
		var section = document.querySelector('[data-home-final]');
		if (!section) {
			return;
		}

		var card = section.querySelector('.starts-cta__card');
		var input = section.querySelector('[data-type-examples]');

		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (entries, observer) {
				if (entries[0].isIntersecting) {
					section.classList.add('is-drawn');
					observer.disconnect();
				}
			}, { threshold: 0.4 }).observe(section);
		} else {
			section.classList.add('is-drawn');
		}

		if (reduceMotion) {
			return;
		}

		if (card && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
			card.addEventListener('pointermove', function (event) {
				var r = card.getBoundingClientRect();
				card.style.setProperty('--gx', (event.clientX - r.left) + 'px');
				card.style.setProperty('--gy', (event.clientY - r.top) + 'px');
			});
		}

		if (!input) {
			return;
		}

		var examples = [];
		try {
			examples = JSON.parse(input.getAttribute('data-type-examples')) || [];
		} catch (e) {
			examples = [];
		}
		if (!examples.length) {
			return;
		}

		var original = input.getAttribute('placeholder');
		var word = 0;
		var chars = 0;
		var deleting = false;
		var timer = null;
		var visible = false;

		function stopTyping() {
			window.clearTimeout(timer);
			timer = null;
			input.setAttribute('placeholder', original);
		}

		function tick() {
			if (!visible || input.value || document.activeElement === input) {
				stopTyping();
				return;
			}

			var text = examples[word];
			chars += deleting ? -1 : 1;
			input.setAttribute('placeholder', text.slice(0, chars) + '|');

			var delay = deleting ? 45 : 95;
			if (!deleting && chars >= text.length) {
				deleting = true;
				delay = 1600;
			} else if (deleting && chars <= 0) {
				deleting = false;
				word = (word + 1) % examples.length;
				delay = 400;
			}
			timer = window.setTimeout(tick, delay);
		}

		function startTyping() {
			if (!timer && visible && !input.value && document.activeElement !== input) {
				timer = window.setTimeout(tick, 600);
			}
		}

		input.addEventListener('focus', stopTyping);
		input.addEventListener('blur', startTyping);

		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (entries) {
				visible = entries[0].isIntersecting;
				if (visible) {
					startTyping();
				} else {
					stopTyping();
				}
			}).observe(input);
		}
	}

	function init() {
		initHero();
		initPartners();
		initDeck();
		initWhyStack();
		initPartnerTilt();
		initOfferSeal();
		initLeadFlow();
		initFinalCta();
		initReveal();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
