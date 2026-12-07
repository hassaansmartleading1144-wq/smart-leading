/**
 * Smart Leading Net — Trust pages: reading progress, table-of-contents
 * highlight, reveal-on-scroll, copy section link, print, back to top.
 */
(function () {
	'use strict';

	var page = document.querySelector('.sln-legal-page');

	if (!page) {
		return;
	}

	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	document.documentElement.classList.add('sln-legal-js');

	/* Reveal on scroll */
	var revealEls = page.querySelectorAll('[data-reveal]');

	if ('IntersectionObserver' in window && !reduceMotion) {
		var revealObserver = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-visible');
						revealObserver.unobserve(entry.target);
					}
				});
			},
			{ rootMargin: '0px 0px -8% 0px', threshold: 0.08 }
		);

		revealEls.forEach(function (el) {
			revealObserver.observe(el);
		});
	} else {
		revealEls.forEach(function (el) {
			el.classList.add('is-visible');
		});
	}

	/* Table of contents: highlight the section being read */
	var links = Array.prototype.slice.call(page.querySelectorAll('.sln-legal-toc__link'));
	var sections = links
		.map(function (link) {
			return document.getElementById(link.getAttribute('href').slice(1));
		})
		.filter(Boolean);
	var tocList = page.querySelector('.sln-legal-toc__list');
	var activeId = '';

	function setActive(id) {
		if (id === activeId) {
			return;
		}

		activeId = id;

		links.forEach(function (link) {
			var on = link.getAttribute('href') === '#' + id;
			link.classList.toggle('is-active', on);

			if (on) {
				link.setAttribute('aria-current', 'true');

				if (tocList && tocList.scrollHeight > tocList.clientHeight) {
					var top = link.offsetTop - tocList.clientHeight / 2;
					tocList.scrollTo({ top: top, behavior: reduceMotion ? 'auto' : 'smooth' });
				}
			} else {
				link.removeAttribute('aria-current');
			}
		});

		sections.forEach(function (section) {
			section.classList.toggle('is-current', section.id === id);
		});
	}

	/* Reading progress, active section and back-to-top in one scroll pass */
	var bar = page.querySelector('.sln-legal-progress__bar');
	var article = page.querySelector('.sln-legal-article');
	var topBtn = page.querySelector('[data-legal-top]');
	var ticking = false;

	function onScroll() {
		ticking = false;

		var scrollY = window.scrollY || window.pageYOffset;
		var viewH = window.innerHeight;

		if (bar && article) {
			var rect = article.getBoundingClientRect();
			var start = rect.top + scrollY - viewH * 0.3;
			var end = rect.bottom + scrollY - viewH;
			var progress = end > start ? (scrollY - start) / (end - start) : 0;
			bar.style.setProperty('--progress', Math.min(1, Math.max(0, progress)).toFixed(4));
		}

		if (sections.length) {
			var marker = viewH * 0.3;
			var current = sections[0].id;

			sections.forEach(function (section) {
				if (section.getBoundingClientRect().top <= marker) {
					current = section.id;
				}
			});

			// At the end of the article the last sections may never reach the marker.
			var last = sections[sections.length - 1];
			if (last.getBoundingClientRect().bottom <= viewH) {
				current = last.id;
			}

			setActive(current);
		}

		if (topBtn) {
			topBtn.classList.toggle('is-shown', scrollY > viewH * 1.2);
		}
	}

	function requestTick() {
		if (!ticking) {
			ticking = true;
			window.requestAnimationFrame(onScroll);
		}
	}

	window.addEventListener('scroll', requestTick, { passive: true });
	window.addEventListener('resize', requestTick);
	onScroll();

	if (topBtn) {
		topBtn.hidden = false;
		topBtn.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
		});
	}

	/* On small screens the contents list starts closed and closes after a jump */
	var tocBox = page.querySelector('.sln-legal-toc__box');
	var mobile = window.matchMedia('(max-width: 991.98px)');

	if (tocBox && mobile.matches) {
		tocBox.open = false;
	}

	links.forEach(function (link) {
		link.addEventListener('click', function () {
			if (tocBox && mobile.matches) {
				tocBox.open = false;
			}
		});
	});

	/* Copy a link to a section */
	page.querySelectorAll('[data-legal-copy]').forEach(function (anchor) {
		anchor.addEventListener('click', function (event) {
			if (!navigator.clipboard) {
				return;
			}

			event.preventDefault();

			var url = window.location.href.split('#')[0] + anchor.getAttribute('href');

			navigator.clipboard.writeText(url).then(function () {
				history.replaceState(null, '', anchor.getAttribute('href'));
				anchor.classList.add('is-copied');
				window.setTimeout(function () {
					anchor.classList.remove('is-copied');
				}, 1600);
			});
		});
	});

	/* Print / save as PDF: show every section first */
	var printBtn = page.querySelector('[data-legal-print]');

	if (printBtn) {
		printBtn.addEventListener('click', function () {
			revealEls.forEach(function (el) {
				el.classList.add('is-visible');
			});
			window.print();
		});
	}
})();
