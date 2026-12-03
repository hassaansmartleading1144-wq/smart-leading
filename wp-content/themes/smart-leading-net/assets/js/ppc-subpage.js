/**
 * PPC sub-pages — interactive guide (tabs, autoplay, swipe), staggered
 * reveals, hero ad swap and smooth FAQ. Loaded after ppc-google-ads-page.js.
 */
(function () {
	'use strict';

	var page = document.querySelector('.sln-ppc-subpage');

	if (!page) {
		return;
	}

	var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	if (!reducedMotion && 'IntersectionObserver' in window) {
		page.classList.add('sln-ppc-anim');
	}

	/* Stagger cards inside grids */
	['.sln-ppc-reality-grid', '.sln-ppc-modules', '.sln-ppc-industry-grid', '.sln-ppc-faqs', '.sln-ppc-tiles'].forEach(function (selector) {
		page.querySelectorAll(selector).forEach(function (grid) {
			Array.prototype.forEach.call(grid.children, function (child, index) {
				child.style.setProperty('--i', String(index % 6));
			});
		});
	});

	/* Hero: re-animate the ad each time a new search starts typing */
	var query = page.querySelector('.sln-ppc-search-query');
	var result = page.querySelector('.sln-ppc-search-result');

	if (query && result && !reducedMotion && 'MutationObserver' in window) {
		new MutationObserver(function () {
			if (query.textContent.length === 1) {
				result.classList.remove('is-swapping');
				void result.offsetWidth;
				result.classList.add('is-swapping');
			}
		}).observe(query, { childList: true, characterData: true, subtree: true });
	}

	/* FAQ: smooth height animation */
	page.querySelectorAll('.sln-ppc-faq').forEach(function (details) {
		var summary = details.querySelector('summary');
		var answer = details.querySelector('.sln-ppc-faq-answer');

		if (!summary || !answer || reducedMotion || !answer.animate) {
			return;
		}

		summary.addEventListener('click', function (event) {
			event.preventDefault();

			if (details.open) {
				var closing = answer.animate([{ height: answer.offsetHeight + 'px', opacity: 1 }, { height: '0px', opacity: 0 }], { duration: 260, easing: 'ease' });
				closing.onfinish = function () {
					details.open = false;
				};
			} else {
				details.open = true;
				answer.animate([{ height: '0px', opacity: 0 }, { height: answer.offsetHeight + 'px', opacity: 1 }], { duration: 320, easing: 'cubic-bezier(.22,.61,.36,1)' });
			}
		});
	});

	/* Interactive guide */
	page.querySelectorAll('[data-sln-ppc-guide]').forEach(function (guide) {
		var tabs = Array.prototype.slice.call(guide.querySelectorAll('[role="tab"]'));
		var panels = Array.prototype.slice.call(guide.querySelectorAll('[role="tabpanel"]'));
		var panelWrap = guide.querySelector('[data-sln-ppc-guide-panels]');
		var counter = guide.querySelector('[data-sln-ppc-guide-current]');
		var duration = 7000;
		var current = 0;
		var timer = null;
		var stopped = reducedMotion;
		var inView = false;
		var hovering = false;

		if (!tabs.length || tabs.length !== panels.length) {
			return;
		}

		guide.classList.add('is-enhanced');
		guide.style.setProperty('--sln-guide-dur', duration / 1000 + 's');

		function show(index, focus) {
			current = (index + tabs.length) % tabs.length;

			tabs.forEach(function (tab, i) {
				var active = i === current;
				tab.classList.toggle('is-active', active);
				tab.setAttribute('aria-selected', active ? 'true' : 'false');
				tab.tabIndex = active ? 0 : -1;
			});

			panels.forEach(function (panel, i) {
				var active = i === current;
				panel.classList.remove('is-active');
				panel.hidden = !active;

				if (active) {
					void panel.offsetWidth;
					panel.classList.add('is-active');
				}
			});

			if (counter) {
				counter.textContent = String(current + 1);
			}

			if (focus) {
				tabs[current].focus();
			}

			var strip = tabs[current].parentElement;

			if (strip && strip.scrollWidth > strip.clientWidth) {
				strip.scrollTo({ left: tabs[current].offsetLeft - 16, behavior: reducedMotion ? 'auto' : 'smooth' });
			}

			schedule();
		}

		function clear() {
			if (timer) {
				window.clearTimeout(timer);
				timer = null;
			}
		}

		function schedule() {
			clear();
			guide.classList.remove('is-playing');

			if (stopped || !inView || hovering) {
				return;
			}

			void guide.offsetWidth;
			guide.classList.add('is-playing');
			timer = window.setTimeout(function () {
				show(current + 1, false);
			}, duration);
		}

		function stop() {
			stopped = true;
			clear();
			guide.classList.remove('is-playing');
		}

		tabs.forEach(function (tab, index) {
			tab.addEventListener('click', function () {
				stop();
				show(index, false);
			});

			tab.addEventListener('keydown', function (event) {
				var next = null;

				if (event.key === 'ArrowDown' || event.key === 'ArrowRight') {
					next = current + 1;
				} else if (event.key === 'ArrowUp' || event.key === 'ArrowLeft') {
					next = current - 1;
				} else if (event.key === 'Home') {
					next = 0;
				} else if (event.key === 'End') {
					next = tabs.length - 1;
				}

				if (next !== null) {
					event.preventDefault();
					stop();
					show(next, true);
				}
			});
		});

		guide.querySelectorAll('.sln-ppc-guide-arrow').forEach(function (arrow) {
			arrow.addEventListener('click', function () {
				stop();
				show(current + Number(arrow.dataset.dir || 1), false);
			});
		});

		guide.addEventListener('mouseenter', function () {
			hovering = true;
			clear();
			guide.classList.add('is-paused');
		});

		guide.addEventListener('mouseleave', function () {
			hovering = false;
			guide.classList.remove('is-paused');
			schedule();
		});

		/* Swipe between steps on touch screens */
		if (panelWrap) {
			var startX = 0;
			var startY = 0;

			panelWrap.addEventListener('touchstart', function (event) {
				startX = event.touches[0].clientX;
				startY = event.touches[0].clientY;
			}, { passive: true });

			panelWrap.addEventListener('touchend', function (event) {
				var dx = event.changedTouches[0].clientX - startX;
				var dy = event.changedTouches[0].clientY - startY;

				if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) {
					stop();
					show(current + (dx < 0 ? 1 : -1), false);
				}
			}, { passive: true });
		}

		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					var wasInView = inView;
					inView = entry.isIntersecting;

					if (inView && !wasInView) {
						show(current, false);
					} else if (!inView) {
						clear();
						guide.classList.remove('is-playing');
					}
				});
			}, { threshold: 0.35 }).observe(guide);
		}

		show(0, false);
	});
}());

/* Why SLS — problem → fix flip cards */
(function () {
	'use strict';

	var wrap = document.querySelector('.sln-ppc-subpage [data-sln-why]');

	if (!wrap) {
		return;
	}

	var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var cards = Array.prototype.slice.call(wrap.querySelectorAll('.sln-why-card'));
	var toggle = wrap.querySelector('.sln-why-toggle');
	var buttons = toggle ? Array.prototype.slice.call(toggle.querySelectorAll('.sln-why-toggle-btn')) : [];
	var timers = [];

	if (!cards.length || reducedMotion || !('IntersectionObserver' in window)) {
		return;
	}

	if (toggle) {
		toggle.hidden = false;
	}

	function clearTimers() {
		timers.forEach(window.clearTimeout);
		timers = [];
	}

	function setSide(side, stagger) {
		var them = side !== 'us';

		clearTimers();
		wrap.classList.toggle('is-them', them);
		wrap.classList.toggle('is-inhouse', side === 'inhouse');

		buttons.forEach(function (button) {
			var on = button.dataset.side === side;
			button.classList.toggle('is-on', on);
			button.setAttribute('aria-pressed', on ? 'true' : 'false');
		});

		cards.forEach(function (card, index) {
			timers.push(window.setTimeout(function () {
				card.classList.toggle('is-flipped', them);
				card.classList.remove('is-landed');

				if (!them) {
					timers.push(window.setTimeout(function () {
						card.classList.add('is-landed');
					}, 420));
				}
			}, stagger ? index * stagger : 0));
		});
	}

	// Start on the problem side; flip to SLS once the grid is in view.
	cards.forEach(function (card) {
		card.classList.add('is-flipped');
	});
	wrap.classList.add('is-them');
	buttons.forEach(function (button) {
		var on = button.dataset.side === 'them';
		button.classList.toggle('is-on', on);
		button.setAttribute('aria-pressed', on ? 'true' : 'false');
	});

	var observer = new IntersectionObserver(function (entries) {
		entries.forEach(function (entry) {
			if (entry.isIntersecting) {
				observer.disconnect();
				timers.push(window.setTimeout(function () {
					setSide('us', 380);
				}, 900));
			}
		});
	}, { threshold: 0.35 });

	observer.observe(wrap.querySelector('.sln-why-grid'));

	buttons.forEach(function (button) {
		button.addEventListener('click', function () {
			observer.disconnect();
			setSide(button.dataset.side, 120);
		});
	});
}());

/* Why SLS — tap (touch) or keyboard to peek at the SLS side of a flipped card */
(function () {
	'use strict';

	var wrap = document.querySelector('.sln-ppc-subpage [data-sln-why]');

	if (!wrap) {
		return;
	}

	wrap.classList.add('is-enhanced');

	wrap.querySelectorAll('.sln-why-card').forEach(function (card) {
		card.tabIndex = 0;

		function peek() {
			if (card.classList.contains('is-flipped')) {
				card.classList.toggle('is-peek');
			}
		}

		card.addEventListener('click', function () {
			if (!window.matchMedia('(hover: hover)').matches) {
				peek();
			}
		});

		card.addEventListener('keydown', function (event) {
			if (event.key === 'Enter' || event.key === ' ') {
				event.preventDefault();
				peek();
			}
		});
	});

	// Reset peeks whenever the toggle flips all cards.
	wrap.querySelectorAll('.sln-why-toggle-btn').forEach(function (button) {
		button.addEventListener('click', function () {
			wrap.querySelectorAll('.sln-why-card.is-peek').forEach(function (card) {
				card.classList.remove('is-peek');
			});
		});
	});
}());

/* Hub: SEO vs PPC toggle + FAQ tabs + Why SLS 3-way */
(function () {
	'use strict';

	var page = document.querySelector('.sln-ppc-subpage');

	if (!page) {
		return;
	}

	// SEO vs PPC
	page.querySelectorAll('[data-sln-svp]').forEach(function (wrap) {
		var buttons = Array.prototype.slice.call(wrap.querySelectorAll('.sln-svp-btn'));
		var panels = Array.prototype.slice.call(wrap.querySelectorAll('.sln-svp-panel'));

		wrap.classList.add('is-enhanced');
		wrap.dataset.side = buttons[0] ? buttons[0].dataset.side : 'ppc';
		wrap.dataset.index = '0';

		function show(index) {
			buttons.forEach(function (button, i) {
				var on = i === index;
				button.classList.toggle('is-on', on);
				button.setAttribute('aria-selected', on ? 'true' : 'false');
				button.tabIndex = on ? 0 : -1;
			});
			panels.forEach(function (panel, i) {
				panel.classList.remove('is-active');
				panel.hidden = i !== index;
				if (i === index) {
					void panel.offsetWidth;
					panel.classList.add('is-active');
				}
			});
			wrap.dataset.side = buttons[index].dataset.side;
			wrap.dataset.index = String(index);
		}

		buttons.forEach(function (button, index) {
			button.addEventListener('click', function () {
				show(index);
			});
			button.addEventListener('keydown', function (event) {
				if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') {
					event.preventDefault();
					var next = (index + (event.key === 'ArrowRight' ? 1 : -1) + buttons.length) % buttons.length;
					show(next);
					buttons[next].focus();
				}
			});
		});

		show(0);
	});

	// FAQ tabs
	page.querySelectorAll('[data-sln-faq-tabs]').forEach(function (tabs) {
		var list = tabs.parentElement.querySelector('.sln-ppc-faqs');
		var buttons = Array.prototype.slice.call(tabs.querySelectorAll('.sln-faq-tab'));

		if (!list) {
			return;
		}

		list.classList.add('is-grouped');

		function show(group) {
			buttons.forEach(function (button) {
				var on = button.dataset.group === String(group);
				button.classList.toggle('is-on', on);
				button.setAttribute('aria-selected', on ? 'true' : 'false');
			});
			list.querySelectorAll('.sln-ppc-faq[data-group]').forEach(function (item) {
				item.hidden = item.dataset.group !== String(group);
				if (!item.hidden) {
					item.classList.add('sln-ppc-is-in');
				}
			});
		}

		buttons.forEach(function (button) {
			button.addEventListener('click', function () {
				show(button.dataset.group);
			});
		});

		show(0);
	});

}());

/* Free PPC Audit form */
(function () {
	'use strict';

	var form = document.querySelector('[data-sln-audit-form]');

	if (!form || !window.fetch || !window.FormData) {
		return;
	}

	var msg = form.querySelector('.sln-audform-msg');
	var button = form.querySelector('.sln-audform-submit');
	var success = form.parentElement.querySelector('.sln-audform-success');

	function showError(text) {
		msg.textContent = text;
		msg.hidden = false;
	}

	form.addEventListener('submit', function (event) {
		event.preventDefault();
		msg.hidden = true;

		var data = new FormData(form);

		if (!String(data.get('name') || '').trim()) {
			showError('Please enter your name.');
			return;
		}

		if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(String(data.get('email') || ''))) {
			showError('Please enter a valid email address.');
			return;
		}

		if (form.querySelector('[name="platforms[]"]') && !data.getAll('platforms[]').length) {
			showError('Please choose at least one platform to audit.');
			return;
		}

		button.disabled = true;

		fetch(form.action, { method: 'POST', body: data, credentials: 'same-origin' })
			.then(function (response) {
				return response.json();
			})
			.then(function (json) {
				if (!json || !json.success) {
					throw new Error(json && json.message ? json.message : 'Something went wrong. Please try again.');
				}

				success.querySelector('[data-title]').textContent = json.title || 'Thank you!';
				success.querySelector('[data-message]').textContent = json.message || '';
				success.querySelector('[data-message-2]').textContent = json.message_2 || '';
				form.hidden = true;
				success.hidden = false;
			})
			.catch(function (error) {
				showError(error.message || 'Something went wrong. Please try again.');
			})
			.then(function () {
				button.disabled = false;
			});
	});
}());

/* SEO pages — "The Problem" journey map: stage track + cards.
   Desktop: track and cards highlight each other, gentle auto-advance while
   in view. Mobile: cards swipe (scroll-snap), the track and arrows page them. */
(function () {
	'use strict';

	var wraps = document.querySelectorAll('[data-sln-jrny]');

	if (!wraps.length) {
		return;
	}

	var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var mobile = window.matchMedia('(max-width: 767px)');

	Array.prototype.forEach.call(wraps, function (wrap) {
		var list = wrap.querySelector('[data-sln-jrny-cards]');
		var cards = Array.prototype.slice.call(list.querySelectorAll('.sln-jrny-card'));
		var nodes = Array.prototype.slice.call(wrap.querySelectorAll('.sln-jrny-node'));
		var fill = wrap.querySelector('.sln-jrny-line-fill');
		var nav = wrap.querySelector('.sln-jrny-nav');
		var counter = wrap.querySelector('[data-sln-jrny-current]');
		var arrows = Array.prototype.slice.call(wrap.querySelectorAll('.sln-jrny-arrow'));
		var total = cards.length;
		var active = 0;
		var timer = null;
		var paused = false;
		var inView = false;
		var ticking = false;

		if (!total) {
			return;
		}

		if (nav) {
			nav.hidden = false;
		}

		function setActive(index) {
			active = Math.max(0, Math.min(total - 1, index));

			cards.forEach(function (card, i) {
				card.classList.toggle('is-active', i === active);
			});
			nodes.forEach(function (node, i) {
				node.classList.toggle('is-active', i === active);
				var button = node.querySelector('button');
				if (button) {
					button.setAttribute('aria-current', i === active ? 'step' : 'false');
				}
			});
			if (fill) {
				fill.style.setProperty('--p', (total > 1 ? (active / (total - 1)) * 100 : 0) + '%');
			}
			if (counter) {
				counter.textContent = String(active + 1);
			}
			if (arrows.length === 2) {
				arrows[0].disabled = active === 0;
				arrows[1].disabled = active === total - 1;
			}
		}

		function goTo(index) {
			setActive(index);

			if (mobile.matches) {
				var card = cards[active];
				list.scrollTo({
					left: card.offsetLeft - (list.clientWidth - card.clientWidth) / 2,
					behavior: reduced ? 'auto' : 'smooth'
				});
			}
		}

		function stop() {
			if (timer) {
				window.clearInterval(timer);
				timer = null;
			}
		}

		function start() {
			stop();
			if (reduced || mobile.matches || paused || !inView) {
				return;
			}
			timer = window.setInterval(function () {
				setActive((active + 1) % total);
			}, 3200);
		}

		nodes.forEach(function (node, i) {
			var button = node.querySelector('button');
			if (button) {
				button.addEventListener('click', function () {
					paused = true;
					stop();
					goTo(i);
				});
			}
		});

		arrows.forEach(function (arrow) {
			arrow.addEventListener('click', function () {
				goTo(active + Number(arrow.dataset.dir || 1));
			});
		});

		cards.forEach(function (card, i) {
			card.addEventListener('mouseenter', function () {
				if (!mobile.matches) {
					paused = true;
					stop();
					setActive(i);
				}
			});
			card.addEventListener('focusin', function () {
				setActive(i);
			});
		});

		wrap.addEventListener('mouseleave', function () {
			paused = false;
			start();
		});

		// Mobile: follow the swipe.
		list.addEventListener('scroll', function () {
			if (!mobile.matches || ticking) {
				return;
			}
			ticking = true;
			window.requestAnimationFrame(function () {
				var center = list.scrollLeft + list.clientWidth / 2;
				var best = 0;
				var bestDist = Infinity;
				cards.forEach(function (card, i) {
					var dist = Math.abs(card.offsetLeft + card.clientWidth / 2 - center);
					if (dist < bestDist) {
						bestDist = dist;
						best = i;
					}
				});
				if (best !== active) {
					setActive(best);
				}
				ticking = false;
			});
		}, { passive: true });

		list.addEventListener('keydown', function (event) {
			if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') {
				event.preventDefault();
				goTo(active + (event.key === 'ArrowRight' ? 1 : -1));
			}
		});

		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (entries) {
				inView = entries[0].isIntersecting;
				if (inView) {
					start();
				} else {
					stop();
				}
			}, { threshold: 0.35 }).observe(wrap);
		}

		var onChange = function () {
			stop();
			goTo(active);
			start();
		};
		if (mobile.addEventListener) {
			mobile.addEventListener('change', onChange);
		} else if (mobile.addListener) {
			mobile.addListener(onChange);
		}

		setActive(0);
	});
}());

/* SEO pages — mobile swipe slider for card grids ([data-sln-mslider]). */
(function () {
	'use strict';

	var lists = document.querySelectorAll('[data-sln-mslider]');

	if (!lists.length) {
		return;
	}

	var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var mobile = window.matchMedia('(max-width: 767px)');

	Array.prototype.forEach.call(lists, function (list) {
		var nav = list.parentElement.querySelector('[data-sln-mslider-nav]');
		var cards = Array.prototype.slice.call(list.children);
		var dots = nav ? Array.prototype.slice.call(nav.querySelectorAll('.sln-mslider-dots i')) : [];
		var arrows = nav ? Array.prototype.slice.call(nav.querySelectorAll('.sln-mslider-arrow')) : [];
		var current = nav ? nav.querySelector('[data-sln-mslider-current]') : null;
		var active = 0;
		var ticking = false;

		if (!nav || cards.length < 2) {
			return;
		}

		nav.hidden = false;

		function setActive(index) {
			active = Math.max(0, Math.min(cards.length - 1, index));
			dots.forEach(function (dot, i) {
				dot.classList.toggle('is-on', i === active);
			});
			if (current) {
				current.textContent = String(active + 1);
			}
			arrows[0].disabled = active === 0;
			arrows[1].disabled = active === cards.length - 1;
		}

		function goTo(index) {
			setActive(index);
			var card = cards[active];
			list.scrollTo({
				left: card.offsetLeft - list.offsetLeft - (list.clientWidth - card.clientWidth) / 2,
				behavior: reduced ? 'auto' : 'smooth'
			});
		}

		arrows.forEach(function (arrow) {
			arrow.addEventListener('click', function () {
				goTo(active + Number(arrow.dataset.dir || 1));
			});
		});

		list.addEventListener('scroll', function () {
			if (!mobile.matches || ticking) {
				return;
			}
			ticking = true;
			window.requestAnimationFrame(function () {
				var center = list.scrollLeft + list.clientWidth / 2;
				var best = 0;
				var bestDist = Infinity;
				cards.forEach(function (card, i) {
					var dist = Math.abs(card.offsetLeft - list.offsetLeft + card.clientWidth / 2 - center);
					if (dist < bestDist) {
						bestDist = dist;
						best = i;
					}
				});
				if (best !== active) {
					setActive(best);
				}
				ticking = false;
			});
		}, { passive: true });

		list.addEventListener('keydown', function (event) {
			if (mobile.matches && (event.key === 'ArrowRight' || event.key === 'ArrowLeft')) {
				event.preventDefault();
				goTo(active + (event.key === 'ArrowRight' ? 1 : -1));
			}
		});

		setActive(0);
	});
}());

/* SEO pages — Local SEO self-check ([data-sln-chk]). Answers stay in the
   browser; nothing is stored or sent. */
(function () {
	'use strict';

	var wrap = document.querySelector('[data-sln-chk]');

	if (!wrap) {
		return;
	}

	var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var mobile = window.matchMedia('(max-width: 767px)');
	var list = wrap.querySelector('[data-sln-chk-list]');
	var items = Array.prototype.slice.call(list.querySelectorAll('.sln-chk-item'));
	var ring = wrap.querySelector('.sln-chk-ring-fg');
	var pctEl = wrap.querySelector('[data-sln-chk-pct]');
	var answeredEl = wrap.querySelector('[data-sln-chk-answered]');
	var seeBtn = wrap.querySelector('[data-sln-chk-see]');
	var result = wrap.querySelector('[data-sln-chk-result]');
	var scoreEl = wrap.querySelector('[data-sln-chk-score]');
	var perfect = wrap.querySelector('[data-sln-chk-perfect]');
	var steps = Array.prototype.slice.call(wrap.querySelectorAll('[data-step]'));
	var resetBtn = wrap.querySelector('[data-sln-chk-reset]');
	var total = items.length;

	wrap.classList.add('is-js');

	function part(name) {
		return wrap.querySelectorAll('.sln-chk-side [data-part="' + name + '"]');
	}

	function counts() {
		var yes = 0;
		var answered = 0;
		var gaps = {};
		items.forEach(function (item) {
			var state = item.dataset.state || '';
			if (state) {
				answered++;
			}
			if (state === 'yes') {
				yes++;
			}
			if (state === 'no') {
				gaps[item.dataset.service] = (gaps[item.dataset.service] || 0) + 1;
			}
		});
		return { yes: yes, answered: answered, gaps: gaps, pct: Math.round((yes / total) * 100) };
	}

	function showResult() {
		var c = counts();
		var any = false;

		scoreEl.textContent = String(c.pct);
		steps.forEach(function (step) {
			var n = c.gaps[step.dataset.step] || 0;
			step.hidden = n === 0;
			step.querySelector('[data-step-count]').textContent = String(n);
			if (n) {
				any = true;
			}
		});
		perfect.hidden = any;
		if (!any) {
			// Nothing to fix: still offer the audit, without a count.
			var local = wrap.querySelector('[data-step="local"]');
			local.hidden = false;
			local.querySelector('.sln-chk-step-count').hidden = true;
		} else {
			wrap.querySelector('[data-step="local"] .sln-chk-step-count').hidden = false;
		}
		result.hidden = false;
		seeBtn.hidden = true;
		if (mobile.matches) {
			result.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'nearest' });
		}
	}

	function update() {
		var c = counts();
		ring.style.setProperty('--pct', String(c.pct));
		pctEl.textContent = String(c.pct);
		answeredEl.textContent = String(c.answered);

		if (c.answered === total) {
			showResult();
		} else if (!result.hidden) {
			showResult();
		} else {
			seeBtn.hidden = c.answered === 0;
		}
	}

	function scrollToItem(index) {
		var item = items[index];
		if (!item) {
			return;
		}
		list.scrollTo({
			left: item.offsetLeft - list.offsetLeft - (list.clientWidth - item.clientWidth) / 2,
			behavior: reduced ? 'auto' : 'smooth'
		});
	}

	items.forEach(function (item, index) {
		Array.prototype.forEach.call(item.querySelectorAll('[data-ans]'), function (button) {
			button.addEventListener('click', function () {
				var ans = button.dataset.ans;
				item.dataset.state = ans;
				item.classList.toggle('is-yes', ans === 'yes');
				item.classList.toggle('is-no', ans === 'no');
				Array.prototype.forEach.call(item.querySelectorAll('[data-ans]'), function (b) {
					b.setAttribute('aria-pressed', b === button ? 'true' : 'false');
				});
				Array.prototype.forEach.call(part(item.dataset.part), function (p) {
					p.classList.toggle('is-on', ans === 'yes');
				});
				update();

				// Mobile: a "Yes" moves on to the next question; "Not yet" stays
				// so the fix can be read.
				if (mobile.matches && ans === 'yes' && index < total - 1) {
					window.setTimeout(function () {
						scrollToItem(index + 1);
					}, reduced ? 0 : 450);
				}
			});
		});
	});

	seeBtn.addEventListener('click', showResult);

	resetBtn.addEventListener('click', function () {
		items.forEach(function (item) {
			delete item.dataset.state;
			item.classList.remove('is-yes', 'is-no');
			Array.prototype.forEach.call(item.querySelectorAll('[data-ans]'), function (b) {
				b.setAttribute('aria-pressed', 'false');
			});
		});
		Array.prototype.forEach.call(wrap.querySelectorAll('.sln-chk-side .sln-chk-part'), function (p) {
			p.classList.remove('is-on');
		});
		result.hidden = true;
		update();
		if (mobile.matches) {
			scrollToItem(0);
		}
		items[0].querySelector('[data-ans]').focus({ preventScroll: true });
	});

	update();
}());

/* SEO pages — "How It Starts" road: the pin follows the scroll and each step
   lights up when the pin reaches it. Reduced motion: everything reached. */
(function () {
	'use strict';

	var road = document.querySelector('[data-sln-road]');

	if (!road) {
		return;
	}

	var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	if (reduced) {
		return;
	}

	var track = road.querySelector('.sln-road-track');
	var steps = Array.prototype.slice.call(road.querySelectorAll('.sln-road-step'));
	var ticking = false;

	road.classList.add('is-js');

	function update() {
		var rect = road.getBoundingClientRect();
		var height = track.offsetHeight || 1;
		var anchor = window.innerHeight * 0.6;
		var p = Math.max(0, Math.min(1, (anchor - rect.top) / height));
		var reachedY = p * height;

		road.style.setProperty('--p', (p * 100).toFixed(2) + '%');

		steps.forEach(function (step) {
			var mark = step.querySelector('.sln-road-mark');
			var markY = mark.getBoundingClientRect().top + mark.offsetHeight / 2 - rect.top;
			step.classList.toggle('is-reached', markY <= reachedY + 6);
		});

		road.classList.toggle('is-done', p >= 0.98);
		ticking = false;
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
}());

/* SEO pages — animated mid-page audit CTA: the report checks each area in
   turn, shows "ready", then starts again, only while on screen. */
(function () {
	'use strict';

	var cta = document.querySelector('[data-sln-acta]');

	if (!cta) {
		return;
	}

	var items = Array.prototype.slice.call(cta.querySelectorAll('.sln-acta-checks li'));
	var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var step = 0;
	var timer = null;

	function render() {
		items.forEach(function (item, i) {
			item.classList.toggle('is-done', i < step);
			item.classList.toggle('is-active', i === step);
		});
		cta.classList.toggle('is-ready', step >= items.length);
	}

	if (reduced || !items.length) {
		step = items.length;
		render();
		return;
	}

	function tick() {
		if (step >= items.length) {
			// Hold "ready", then start a new scan.
			timer = window.setTimeout(function () {
				step = 0;
				render();
				timer = window.setTimeout(tick, 1100);
			}, 2600);
			return;
		}
		step++;
		render();
		timer = window.setTimeout(tick, 1100);
	}

	function stop() {
		window.clearTimeout(timer);
		timer = null;
	}

	render();

	if ('IntersectionObserver' in window) {
		new IntersectionObserver(function (entries) {
			if (entries[0].isIntersecting) {
				if (!timer) {
					timer = window.setTimeout(tick, 900);
				}
			} else {
				stop();
			}
		}, { threshold: 0.3 }).observe(cta);
	} else {
		step = items.length;
		render();
	}
}());

/* SEO pages — "questions to ask" picker in the How-to-choose section. */
(function () {
	'use strict';

	Array.prototype.forEach.call(document.querySelectorAll('[data-sln-cmp-qs]'), function (box) {
		var tabs = Array.prototype.slice.call(box.querySelectorAll('.sln-cmp-q'));
		var panels = Array.prototype.slice.call(box.querySelectorAll('.sln-cmp-a'));

		if (!tabs.length) {
			return;
		}

		box.classList.add('is-js');

		function show(index) {
			tabs.forEach(function (tab, i) {
				tab.classList.toggle('is-on', i === index);
				tab.setAttribute('aria-selected', i === index ? 'true' : 'false');
				tab.tabIndex = i === index ? 0 : -1;
			});
			panels.forEach(function (panel, i) {
				panel.classList.toggle('is-on', i === index);
			});
		}

		tabs.forEach(function (tab, i) {
			tab.addEventListener('click', function () {
				show(i);
			});
			tab.addEventListener('keydown', function (event) {
				var next = null;
				if (event.key === 'ArrowRight' || event.key === 'ArrowDown') {
					next = (i + 1) % tabs.length;
				} else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') {
					next = (i - 1 + tabs.length) % tabs.length;
				}
				if (next !== null) {
					event.preventDefault();
					show(next);
					tabs[next].focus();
				}
			});
		});

		show(0);
	});
}());

/* SEO pages — Industries switcher: tabs, auto-rotate while on screen until
   the visitor picks an industry. */
(function () {
	'use strict';

	var wrap = document.querySelector('[data-sln-ind]');

	if (!wrap) {
		return;
	}

	var tabs = Array.prototype.slice.call(wrap.querySelectorAll('.sln-ind-tab'));
	var panels = Array.prototype.slice.call(wrap.querySelectorAll('.sln-ind-panel'));
	var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var duration = 5500;
	var active = 0;
	var timer = null;
	var userPicked = false;
	var inView = false;

	if (!tabs.length) {
		return;
	}

	wrap.classList.add('is-js');
	wrap.style.setProperty('--sln-ind-dur', duration + 'ms');

	function show(index, focus) {
		active = (index + tabs.length) % tabs.length;
		tabs.forEach(function (tab, i) {
			var on = i === active;
			tab.classList.toggle('is-on', on);
			tab.setAttribute('aria-selected', on ? 'true' : 'false');
			tab.tabIndex = on ? 0 : -1;
			// Restart the progress bar on the newly active tab.
			if (on) {
				var bar = tab.querySelector('.sln-ind-tab-bar i');
				if (bar) {
					bar.style.animation = 'none';
					void bar.offsetWidth;
					bar.style.animation = '';
				}
			}
		});
		panels.forEach(function (panel, i) {
			panel.classList.toggle('is-on', i === active);
		});
		if (focus) {
			tabs[active].focus();
		}
		// Keep the chosen tab visible in the mobile strip.
		var strip = tabs[active].parentElement;
		if (strip.scrollWidth > strip.clientWidth) {
			strip.scrollTo({ left: tabs[active].offsetLeft - strip.offsetLeft - 16, behavior: reduced ? 'auto' : 'smooth' });
		}
	}

	function stop() {
		window.clearInterval(timer);
		timer = null;
		wrap.classList.remove('is-auto');
	}

	function start() {
		stop();
		if (reduced || userPicked || !inView) {
			return;
		}
		wrap.classList.add('is-auto');
		timer = window.setInterval(function () {
			show(active + 1);
		}, duration);
	}

	tabs.forEach(function (tab, i) {
		tab.addEventListener('click', function () {
			userPicked = true;
			stop();
			show(i);
		});
		tab.addEventListener('keydown', function (event) {
			var next = null;
			if (event.key === 'ArrowDown' || event.key === 'ArrowRight') {
				next = i + 1;
			} else if (event.key === 'ArrowUp' || event.key === 'ArrowLeft') {
				next = i - 1;
			}
			if (next !== null) {
				event.preventDefault();
				userPicked = true;
				stop();
				show(next, true);
			}
		});
	});

	if ('IntersectionObserver' in window) {
		new IntersectionObserver(function (entries) {
			inView = entries[0].isIntersecting;
			if (inView) {
				start();
			} else {
				stop();
			}
		}, { threshold: 0.35 }).observe(wrap);
	}

	show(0);
}());

/* SEO pages — "Read more" in the What-is section. */
(function () {
	'use strict';

	var more = document.querySelector('[data-sln-truth-more]');
	var toggle = document.querySelector('[data-sln-truth-toggle]');

	if (!more || !toggle) {
		return;
	}

	function set(open) {
		more.classList.toggle('is-collapsed', !open);
		more.setAttribute('aria-hidden', open ? 'false' : 'true');
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
	}

	toggle.hidden = false;
	set(false);

	toggle.addEventListener('click', function () {
		set(toggle.getAttribute('aria-expanded') !== 'true');
	});
}());

/* SEO hub — "Which sounds like you?" chips highlight the matching services. */
(function () {
	'use strict';

	var section = document.querySelector('[data-sln-hubsvc]');

	if (!section) {
		return;
	}

	var chips = Array.prototype.slice.call(section.querySelectorAll('.sln-hubsvc-chip'));
	var grid = section.querySelector('.sln-hubsvc-grid');
	var cards = Array.prototype.slice.call(section.querySelectorAll('.sln-hubsvc-card[data-fits]'));
	var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var mobile = window.matchMedia('(max-width: 767px)');

	chips.forEach(function (chip) {
		chip.addEventListener('click', function () {
			var on = chip.getAttribute('aria-pressed') !== 'true';
			var fit = chip.dataset.fit;
			var first = null;

			chips.forEach(function (other) {
				other.setAttribute('aria-pressed', other === chip && on ? 'true' : 'false');
			});
			grid.classList.toggle('has-filter', on);

			cards.forEach(function (card) {
				var match = on && card.dataset.fits.split(' ').indexOf(fit) !== -1;
				card.classList.toggle('is-match', match);
				if (match && !first) {
					first = card;
				}
			});

			// Mobile slider: bring the first match into view.
			if (first && mobile.matches) {
				grid.scrollTo({
					left: first.offsetLeft - grid.offsetLeft - (grid.clientWidth - first.clientWidth) / 2,
					behavior: reduced ? 'auto' : 'smooth'
				});
			}
		});
	});
}());
