/**
 * Our Team page: department filter, card flip, stat counters, reveal.
 * Content is fully readable without this script.
 */
(function () {
	'use strict';

	var page = document.querySelector('.sln-team-page');
	if (!page) {
		return;
	}

	var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var hasIO = 'IntersectionObserver' in window;

	/* ---------- Reveal on scroll ---------- */
	if (hasIO && !reduced) {
		page.classList.add('js-reveal');
		var revealIO = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-visible');
					revealIO.unobserve(entry.target);
				}
			});
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

		page.querySelectorAll('.sln-reveal').forEach(function (el) {
			revealIO.observe(el);
		});
	}

	/* ---------- Stat counters ---------- */
	var counters = page.querySelectorAll('[data-count]');
	function runCounter(el) {
		var target = parseInt(el.getAttribute('data-count'), 10) || 0;
		var suffix = el.getAttribute('data-suffix') || '';
		var start = null;
		var duration = 1200;

		function step(ts) {
			if (!start) {
				start = ts;
			}
			var p = Math.min((ts - start) / duration, 1);
			var eased = 1 - Math.pow(1 - p, 3);
			el.textContent = Math.round(target * eased) + suffix;
			if (p < 1) {
				window.requestAnimationFrame(step);
			}
		}
		window.requestAnimationFrame(step);
	}

	if (hasIO && !reduced && counters.length) {
		var countIO = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					runCounter(entry.target);
					countIO.unobserve(entry.target);
				}
			});
		}, { threshold: 0.6 });
		counters.forEach(function (el) {
			countIO.observe(el);
		});
	}

	/* ---------- Profile bio: word-by-word reveal ---------- */
	var bio = page.querySelector('.sln-member-about__bio');
	if (bio && hasIO && !reduced) {
		var text = bio.textContent.trim();
		var sr = document.createElement('span');
		sr.className = 'screen-reader-text';
		sr.textContent = text;
		var shown = document.createElement('span');
		shown.setAttribute('aria-hidden', 'true');
		text.split(/\s+/).forEach(function (word, i) {
			var w = document.createElement('span');
			w.className = 'sln-member-bio-w';
			w.style.setProperty('--w', i);
			w.textContent = word;
			shown.appendChild(w);
			shown.appendChild(document.createTextNode(' '));
		});
		bio.textContent = '';
		bio.appendChild(sr);
		bio.appendChild(shown);
	}

	/* ---------- Card flip (tap / keyboard) ---------- */
	page.querySelectorAll('.sln-team-card__flip').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var card = btn.closest('.sln-team-card');
			var open = card.classList.toggle('is-flipped');
			btn.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	});

	// Tapping the back of a flipped card (outside its links) turns it back.
	page.querySelectorAll('.sln-team-card__back').forEach(function (back) {
		back.addEventListener('click', function (e) {
			if (e.target.closest('a')) {
				return;
			}
			var card = back.closest('.sln-team-card');
			card.classList.remove('is-flipped');
			var btn = card.querySelector('.sln-team-card__flip');
			if (btn) {
				btn.setAttribute('aria-expanded', 'false');
			}
		});
	});

	/* ---------- Department explorer (tabs) ---------- */
	var explorer = page.querySelector('[data-explorer]');
	if (explorer) {
		var tabs = Array.prototype.slice.call(explorer.querySelectorAll('[role="tab"]'));
		var panels = explorer.querySelectorAll('[role="tabpanel"]');
		explorer.classList.add('js-tabs');

		var selectTab = function (tab, focus) {
			tabs.forEach(function (t) {
				var on = t === tab;
				t.classList.toggle('is-active', on);
				t.setAttribute('aria-selected', on ? 'true' : 'false');
				t.setAttribute('tabindex', on ? '0' : '-1');
			});
			panels.forEach(function (p) {
				p.classList.toggle('is-active', p.id === tab.getAttribute('aria-controls'));
			});
			if (focus) {
				tab.focus();
			}
			// Keep the active tab in view on the mobile scroll rail.
			if (tab.scrollIntoView && window.matchMedia('(max-width: 991px)').matches) {
				tab.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'nearest', inline: 'center' });
			}
		};

		tabs.forEach(function (tab, i) {
			tab.addEventListener('click', function () {
				selectTab(tab, false);
			});
			tab.addEventListener('keydown', function (e) {
				var next = null;
				if (e.key === 'ArrowDown' || e.key === 'ArrowRight') {
					next = tabs[(i + 1) % tabs.length];
				} else if (e.key === 'ArrowUp' || e.key === 'ArrowLeft') {
					next = tabs[(i - 1 + tabs.length) % tabs.length];
				} else if (e.key === 'Home') {
					next = tabs[0];
				} else if (e.key === 'End') {
					next = tabs[tabs.length - 1];
				}
				if (next) {
					e.preventDefault();
					selectTab(next, true);
				}
			});
		});
	}

	/* ---------- Department filter ---------- */
	var filters = page.querySelectorAll('.sln-team-filter');
	var cards = page.querySelectorAll('.sln-team-card');
	var status = page.querySelector('[data-team-status]');
	var teamSection = document.getElementById('team');

	function applyFilter(key) {
		var shown = 0;
		var label = '';

		filters.forEach(function (f) {
			var active = f.getAttribute('data-filter') === key;
			f.classList.toggle('is-active', active);
			f.setAttribute('aria-pressed', active ? 'true' : 'false');
			if (active) {
				label = f.firstChild ? f.firstChild.textContent.trim() : key;
			}
		});

		cards.forEach(function (card) {
			var match = key === 'all' || card.getAttribute('data-dept') === key;
			card.classList.remove('is-entering', 'is-flipped');
			card.classList.toggle('is-hidden', !match);
			if (match) {
				card.style.setProperty('--n', shown);
				if (!reduced) {
					// Restart the entrance animation.
					void card.offsetWidth;
					card.classList.add('is-entering');
				}
				card.classList.add('is-visible');
				shown++;
			}
		});

		if (status) {
			status.textContent = shown + ' ' + (shown === 1 ? 'person' : 'people') + ' shown: ' + label;
		}
	}

	filters.forEach(function (f) {
		f.addEventListener('click', function () {
			applyFilter(f.getAttribute('data-filter'));
		});
	});

	// "See their profiles" buttons in the department explorer.
	page.querySelectorAll('[data-filter]:not(.sln-team-filter)').forEach(function (btn) {
		btn.addEventListener('click', function () {
			applyFilter(btn.getAttribute('data-filter'));
			if (teamSection) {
				teamSection.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' });
			}
			if (window.history && window.history.replaceState) {
				window.history.replaceState(null, '', '#team-' + btn.getAttribute('data-filter'));
			}
		});
	});

	// Deep link: /our-team/#team-seo
	var hash = (window.location.hash || '').replace('#team-', '');
	if (hash && page.querySelector('.sln-team-filter[data-filter="' + hash.replace(/[^a-z-]/g, '') + '"]')) {
		applyFilter(hash);
		if (teamSection) {
			teamSection.scrollIntoView();
		}
	}
})();
