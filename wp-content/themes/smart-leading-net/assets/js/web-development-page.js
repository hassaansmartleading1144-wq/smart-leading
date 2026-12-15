/**
 * Web Development page — Figma layout interactions.
 */
(function () {
	'use strict';

	var page = document.querySelector('.web-development-page');

	if (!page) {
		return;
	}

	var motionOk = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	if (motionOk) {
		page.classList.add('web-development-motion');
	}

	function observeOnce(elements, className, threshold) {
		if (!elements.length) {
			return;
		}

		if (!('IntersectionObserver' in window)) {
			elements.forEach(function (el) {
				el.classList.add(className);
			});
			return;
		}

		var observer = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (!entry.isIntersecting) {
						return;
					}
					entry.target.classList.add(className);
					observer.unobserve(entry.target);
				});
			},
			{ threshold: threshold, rootMargin: '0px 0px -8% 0px' }
		);

		elements.forEach(function (el) {
			observer.observe(el);
		});
	}

	function initAnimate() {
		var items = page.querySelectorAll('.wd-animate');
		if (!motionOk) {
			items.forEach(function (el) {
				el.classList.add('is-in');
			});
			return;
		}
		observeOnce(items, 'is-in', 0.14);
	}

	function initFaq() {
		var list = page.querySelector('[data-wd-faq]');
		if (!list) {
			return;
		}

		var items = Array.prototype.slice.call(list.querySelectorAll('.wd-faq__item'));

		function setOpen(item, open) {
			var button = item.querySelector('.wd-faq__button');
			var panel = item.querySelector('.wd-faq__panel');
			if (!button || !panel) {
				return;
			}
			button.setAttribute('aria-expanded', open ? 'true' : 'false');
			panel.hidden = !open;
			item.classList.toggle('is-open', open);
		}

		function closeOthers(except) {
			items.forEach(function (item) {
				if (item !== except) {
					setOpen(item, false);
				}
			});
		}

		items.forEach(function (item) {
			var button = item.querySelector('.wd-faq__button');
			if (!button) {
				return;
			}

			button.addEventListener('click', function () {
				var isOpen = button.getAttribute('aria-expanded') === 'true';
				closeOthers(item);
				setOpen(item, !isOpen);
			});

			button.addEventListener('keydown', function (event) {
				// Arrow keys move within the open topic only.
				var group = item.parentNode;
				var groupItems = items.filter(function (el) { return el.parentNode === group; });
				var index = groupItems.indexOf(item);
				var next = null;
				if (event.key === 'ArrowDown') {
					event.preventDefault();
					next = groupItems[Math.min(index + 1, groupItems.length - 1)];
				} else if (event.key === 'ArrowUp') {
					event.preventDefault();
					next = groupItems[Math.max(index - 1, 0)];
				} else if (event.key === 'Home') {
					event.preventDefault();
					next = groupItems[0];
				} else if (event.key === 'End') {
					event.preventDefault();
					next = groupItems[groupItems.length - 1];
				}
				if (next) {
					var nextButton = next.querySelector('.wd-faq__button');
					if (nextButton) {
						nextButton.focus();
					}
				}
			});
		});
	}

	function initForm() {
		var form = document.getElementById('wd-page-form');
		var card = form ? form.closest('.wd-quote') : null;
		if (!form || !card) {
			return;
		}

		var config = window.slnWebDevForm || {};
		var submitButton = form.querySelector('button[type="submit"]');
		var submitText = submitButton ? submitButton.querySelector('.sls-btn__text') : null;
		var defaultLabel = submitText ? submitText.textContent : '';
		var messageEl = form.querySelector('.wd-form__message');
		var successBox = card.querySelector('.wd-form__success');
		var note = card.querySelector('.wd-quote__note');
		var isSubmitting = false;

		function hideMessage() {
			if (!messageEl) {
				return;
			}
			messageEl.hidden = true;
			messageEl.textContent = '';
		}

		function showError(message) {
			if (successBox) {
				successBox.hidden = true;
			}
			if (!messageEl) {
				return;
			}
			messageEl.textContent = message;
			messageEl.hidden = false;
		}

		function showSuccess(data) {
			hideMessage();
			form.reset();
			form.classList.add('is-hidden');
			if (note) {
				note.hidden = true;
			}
			if (successBox) {
				successBox.hidden = false;
			}
			if (submitButton) {
				submitButton.disabled = true;
				submitButton.setAttribute('aria-busy', 'false');
			}
			var redirectUrl =
				(data && data.redirect_url) ||
				form.getAttribute('data-thank-you-url') ||
				'/thank-you/';
			window.setTimeout(function () {
				window.location.href = redirectUrl;
			}, 1200);
		}

		form.addEventListener('submit', function (event) {
			event.preventDefault();
			hideMessage();

			if (isSubmitting) {
				return;
			}

			if (!config.ajaxUrl || !config.action || !config.nonce) {
				showError(config.errorMessage || 'Something went wrong. Please try again.');
				return;
			}

			var nameInput = form.querySelector('[name="name"]');
			var emailInput = form.querySelector('[name="email"]');
			var needInput = form.querySelector('[name="need"]:checked');
			var name = nameInput ? nameInput.value.trim() : '';
			var email = emailInput ? emailInput.value.trim() : '';

			if (!name) {
				showError('Please enter your name.');
				if (nameInput) {
					nameInput.focus();
				}
				return;
			}
			if (!email || email.indexOf('@') === -1) {
				showError('Please enter a valid email address.');
				if (emailInput) {
					emailInput.focus();
				}
				return;
			}
			if (!needInput) {
				showError('Please choose what you need.');
				form.querySelector('[name="need"]').focus();
				return;
			}

			isSubmitting = true;
			if (submitButton) {
				submitButton.disabled = true;
				submitButton.setAttribute('aria-busy', 'true');
			}
			if (submitText) {
				submitText.textContent = config.sendingLabel || 'Sending…';
			}

			var body = new FormData();
			body.append('action', config.action);
			body.append('nonce', config.nonce);
			body.append('name', name);
			body.append('email', email);
			body.append('need', needInput.value);

			fetch(config.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: body,
			})
				.then(function (response) {
					return response.json().then(function (data) {
						return { ok: response.ok, data: data };
					});
				})
				.then(function (result) {
					var data = result.data || {};
					if (data.success) {
						showSuccess(data.data || data);
						return;
					}
					isSubmitting = false;
					showError(
						data.message ||
							(data.data && data.data.message) ||
							config.errorMessage ||
							'Something went wrong. Please try again.'
					);
				})
				.catch(function () {
					isSubmitting = false;
					showError(config.errorMessage || 'Something went wrong. Please try again.');
				})
				.finally(function () {
					if (form.classList.contains('is-hidden')) {
						return;
					}
					if (submitButton) {
						submitButton.disabled = false;
						submitButton.removeAttribute('aria-busy');
					}
					if (submitText) {
						submitText.textContent = defaultLabel;
					}
				});
		});
	}

	// Process: once the steps are on screen, a "current step" moves 1 → 9 and repeats.
	function initProcessSteps() {
		var grid = page.querySelector('[data-wd-process]');
		if (!grid || !motionOk) {
			return;
		}

		var steps = Array.prototype.slice.call(grid.querySelectorAll('.wd-process__step'));
		var cols = Array.prototype.slice.call(grid.querySelectorAll('.wd-process__col'));
		var index = -1;
		var timer = null;

		if (!steps.length) {
			return;
		}

		function tick() {
			if (document.hidden) {
				return;
			}
			index = (index + 1) % steps.length;
			steps.forEach(function (el, i) {
				el.classList.toggle('is-current', i === index);
			});
			cols.forEach(function (col) {
				col.classList.toggle('has-current', col.contains(steps[index]));
			});
		}

		function begin() {
			if (timer) {
				return;
			}
			// Let the steps finish playing in first.
			window.setTimeout(function () {
				tick();
				timer = window.setInterval(tick, 1800);
			}, 1600);
		}

		if (!('IntersectionObserver' in window)) {
			begin();
			return;
		}

		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					begin();
					observer.disconnect();
				}
			});
		}, { threshold: 0.3 });
		observer.observe(grid);
	}

	// FAQ topic tabs (Planning / Building & care): click or arrow keys.
	function initFaqTabs() {
		var tabs = Array.prototype.slice.call(page.querySelectorAll('[data-wd-faq-tab]'));
		if (tabs.length < 2) {
			return;
		}

		function select(tab, focus) {
			tabs.forEach(function (t) {
				var on = t === tab;
				var panel = document.getElementById(t.getAttribute('aria-controls'));
				t.classList.toggle('is-active', on);
				t.setAttribute('aria-selected', on ? 'true' : 'false');
				t.setAttribute('tabindex', on ? '0' : '-1');
				if (panel) {
					panel.hidden = !on;
					panel.classList.toggle('is-active', on);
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
				if (event.key === 'ArrowDown' || event.key === 'ArrowRight') {
					next = tabs[(i + 1) % tabs.length];
				} else if (event.key === 'ArrowUp' || event.key === 'ArrowLeft') {
					next = tabs[(i - 1 + tabs.length) % tabs.length];
				}
				if (next) {
					event.preventDefault();
					select(next, true);
				}
			});
		});
	}

	// Platform finder: pick a need, see the suggested platform, light up its card.
	function initFinder() {
		var finder = page.querySelector('[data-wd-finder]');
		if (!finder) {
			return;
		}
		var needs = Array.prototype.slice.call(finder.querySelectorAll('.wd-finder__need'));
		var results = finder.querySelectorAll('.wd-finder__result');
		var cards = page.querySelectorAll('.wd-platforms__card');
		var live = finder.querySelector('[data-wd-finder-live]');
		var section = finder.closest('.wd-platforms');
		var current = 0;
		var timer = null;

		function show(index) {
			current = index;
			var match = needs[index].getAttribute('data-match').split(' ');
			needs.forEach(function (need, i) {
				need.classList.toggle('is-active', i === index);
				need.setAttribute('aria-pressed', i === index ? 'true' : 'false');
				results[i].classList.toggle('is-active', i === index);
			});
			cards.forEach(function (card) {
				var own = card.getAttribute('data-platform').split(' ');
				card.classList.toggle('is-match', own.some(function (slug) {
					return match.indexOf(slug) !== -1;
				}));
			});
		}

		// The demo runs until the visitor touches the section, then stays theirs.
		var taken = false;
		function stop() {
			window.clearInterval(timer);
			timer = null;
		}
		function take() {
			taken = true;
			stop();
		}

		needs.forEach(function (need, i) {
			need.addEventListener('click', function () {
				take();
				show(i);
				live.textContent = results[i].querySelector('.wd-finder__label').textContent + ' ' +
					results[i].querySelector('.wd-finder__answer').textContent + '. ' +
					results[i].querySelector('.wd-finder__why').textContent;
			});
		});
		section.addEventListener('pointerover', take);
		section.addEventListener('focusin', take);
		show(0);

		if (motionOk && 'IntersectionObserver' in window) {
			new IntersectionObserver(function (entries) {
				stop();
				if (entries[entries.length - 1].isIntersecting && !taken) {
					timer = window.setInterval(function () {
						show((current + 1) % needs.length);
					}, 3500);
				}
			}, { threshold: 0.4 }).observe(finder);
		}
	}

	// "What a good website needs": light up the matching part of the drawing.
	function initAnatomy() {
		var stage = page.querySelector('[data-wd-anatomy]');
		if (!stage) {
			return;
		}
		var needs = Array.prototype.slice.call(stage.querySelectorAll('[data-need]'));
		var parts = stage.querySelectorAll('[data-part]');
		var timer = null;
		var taken = false;

		function light(key) {
			needs.forEach(function (need) {
				need.classList.toggle('is-active', need.getAttribute('data-need') === key);
			});
			parts.forEach(function (part) {
				part.classList.toggle('is-lit', part.getAttribute('data-part') === key);
			});
		}

		function take(key) {
			taken = true;
			window.clearInterval(timer);
			light(key);
		}

		needs.forEach(function (need) {
			['pointerenter', 'click'].forEach(function (type) {
				need.addEventListener(type, function () {
					take(need.getAttribute('data-need'));
				});
			});
		});
		parts.forEach(function (part) {
			part.addEventListener('pointerenter', function () {
				take(part.getAttribute('data-part'));
			});
		});
		light(needs[0].getAttribute('data-need'));

		// One guided tour through the needs, then it rests.
		if (motionOk && 'IntersectionObserver' in window) {
			var i = 0;
			var seen = new IntersectionObserver(function (entries) {
				if (!entries[entries.length - 1].isIntersecting || taken) {
					return;
				}
				seen.disconnect();
				timer = window.setInterval(function () {
					i += 1;
					light(needs[i % needs.length].getAttribute('data-need'));
					if (i >= needs.length) {
						window.clearInterval(timer);
					}
				}, 2200);
			}, { threshold: 0.35 });
			seen.observe(stage);
		}
	}

	// Quote buttons jump to the form in the hero and put the cursor in it.
	function initQuoteLinks() {
		var card = document.getElementById('wd-contact');
		if (!card) {
			return;
		}
		var name = card.querySelector('[name="name"]');
		page.querySelectorAll('a[href="#wd-contact"]').forEach(function (link) {
			link.addEventListener('click', function (event) {
				event.preventDefault();
				if (link.closest('.wd-care')) {
					var care = card.querySelector('[name="need"][value="Ongoing care"]');
					if (care) {
						care.checked = true;
					}
				}
				window.scrollTo({
					top: Math.max(0, card.getBoundingClientRect().top + window.pageYOffset - 120),
					behavior: motionOk ? 'smooth' : 'auto',
				});
				if (name) {
					name.focus({ preventScroll: true });
				}
			});
		});
	}

	function init() {
		initAnimate();
		initFinder();
		initAnatomy();
		initFaqTabs();
		initProcessSteps();
		initFaq();
		initForm();
		initQuoteLinks();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
