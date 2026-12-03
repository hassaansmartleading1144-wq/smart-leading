/* Case study page: scroll reveals, number count-up, "On this page" highlight, website preview. */
(function () {
	'use strict';

	var root = document.querySelector('.sls-csd');
	if (!root) { return; }

	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var hasIO = 'IntersectionObserver' in window;

	/* ---------- Scroll reveal ---------- */
	if (!reduce && hasIO) {
		root.classList.add('sls-csd--anim');

		// Stagger children inside groups.
		root.querySelectorAll('[data-reveal-group]').forEach(function (group) {
			Array.prototype.forEach.call(group.querySelectorAll('[data-reveal]'), function (el, i) {
				el.style.setProperty('--reveal-delay', Math.min(i * 110, 660) + 'ms');
			});
		});

		var revealIO = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				if (!e.isIntersecting) { return; }
				var el = e.target;
				el.classList.add('is-in');
				revealIO.unobserve(el);
				// Drop the stagger delay afterwards so hover effects respond instantly.
				setTimeout(function () { el.style.setProperty('--reveal-delay', '0ms'); }, 1600);
			});
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

		root.querySelectorAll('[data-reveal]').forEach(function (el) { revealIO.observe(el); });
	}

	/* ---------- Count-up for result numbers ---------- */
	function parseCount(text) {
		var m = String(text).match(/^([^\d]*)([\d,]*\.?\d+)(.*)$/);
		if (!m) { return null; }
		var raw = m[2].replace(/,/g, '');
		return {
			prefix: m[1],
			value: parseFloat(raw),
			decimals: raw.indexOf('.') > -1 ? raw.split('.')[1].length : 0,
			comma: m[2].indexOf(',') > -1,
			suffix: m[3]
		};
	}

	function format(n, p) {
		var s = n.toFixed(p.decimals);
		if (p.comma) { s = Number(s).toLocaleString('en-US', { minimumFractionDigits: p.decimals, maximumFractionDigits: p.decimals }); }
		return p.prefix + s + p.suffix;
	}

	function countUp(el) {
		var p = parseCount(el.getAttribute('data-count'));
		if (!p || !isFinite(p.value)) { return; }
		var start = null;
		var dur = 1400;
		function tick(t) {
			if (!start) { start = t; }
			var k = Math.min(1, (t - start) / dur);
			var eased = 1 - Math.pow(1 - k, 3);
			el.textContent = format(p.value * eased, p);
			if (k < 1) { requestAnimationFrame(tick); } else { el.textContent = el.getAttribute('data-count'); }
		}
		requestAnimationFrame(tick);
	}

	if (!reduce && hasIO) {
		var counters = root.querySelectorAll('[data-count]');
		var countIO = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				if (!e.isIntersecting) { return; }
				countUp(e.target);
				countIO.unobserve(e.target);
			});
		}, { threshold: 0.6 });
		counters.forEach(function (el) {
			var p = parseCount(el.getAttribute('data-count'));
			if (p) { el.textContent = format(0, p); countIO.observe(el); }
		});
	}

	/* ---------- Website preview: scroll distance matches the screenshot ---------- */
	var project = root.querySelector('.sls-csd__project');
	if (project) {
		var view = project.querySelector('.sls-csd__project-view');
		var img = project.querySelector('.sls-csd__project-img');
		var setDistance = function () {
			if (!view || !img || !img.offsetHeight) { return; }
			var distance = Math.max(0, img.offsetHeight - view.offsetHeight);
			project.style.setProperty('--scroll-distance', '-' + distance + 'px');
			// ~ 220px per second feels like a calm read of the page.
			project.style.setProperty('--scroll-time', Math.max(8, Math.min(24, distance / 220)) + 's');
		};
		if (img) {
			if (img.complete) { setDistance(); } else { img.addEventListener('load', setDistance); }
			window.addEventListener('resize', setDistance);
		}
		// Touch screens have no hover: tap toggles the scroll instead of following the link the first time.
		if (window.matchMedia('(hover: none)').matches) {
			project.addEventListener('click', function (e) {
				if (!project.classList.contains('is-scrolling')) {
					e.preventDefault();
					project.classList.add('is-scrolling');
				}
			});
		}
	}

	/* ---------- Process: rail fills and step icons light up as you scroll ---------- */
	var processWrap = root.querySelector('.sls-csd__process-wrap');
	if (processWrap) {
		var psteps = Array.prototype.slice.call(processWrap.querySelectorAll('.sls-csd__pstep'));
		if (reduce || !hasIO) {
			processWrap.style.setProperty('--process', '1');
			psteps.forEach(function (li) { li.classList.add('is-done'); });
		} else {
			var ticking = false;
			var updateProcess = function () {
				ticking = false;
				var line = window.innerHeight * 0.6;
				var box = processWrap.getBoundingClientRect();
				var k = Math.max(0, Math.min(1, (line - box.top - 30) / Math.max(1, box.height - 60)));
				processWrap.style.setProperty('--process', k.toFixed(3));
				psteps.forEach(function (li) {
					var icon = li.querySelector('.sls-csd__pstep-icon');
					li.classList.toggle('is-done', !!icon && icon.getBoundingClientRect().top < line);
				});
			};
			var onScroll = function () {
				if (!ticking) { ticking = true; requestAnimationFrame(updateProcess); }
			};
			window.addEventListener('scroll', onScroll, { passive: true });
			window.addEventListener('resize', onScroll);
			updateProcess();
		}
	}

	/* ---------- Screenshot lightbox (process steps, evidence, challenge image) ---------- */
	var lightbox = null;
	function openLightbox(src, caption, opener) {
		if (!lightbox) {
			lightbox = document.createElement('dialog');
			lightbox.className = 'sls-csd-lightbox';
			lightbox.setAttribute('aria-label', 'Screenshot');
			lightbox.innerHTML = '<button type="button" aria-label="Close">&times;</button><figure><img alt=""><figcaption></figcaption></figure>';
			document.body.appendChild(lightbox);
			lightbox.querySelector('button').addEventListener('click', function () { lightbox.close(); });
			lightbox.addEventListener('click', function (e) { if (e.target === lightbox) { lightbox.close(); } });
			lightbox.addEventListener('close', function () {
				document.documentElement.style.overflow = '';
				if (lightbox._opener) { lightbox._opener.focus(); }
			});
		}
		var img = lightbox.querySelector('img');
		var cap = lightbox.querySelector('figcaption');
		img.src = src;
		img.alt = caption || '';
		cap.textContent = caption || '';
		cap.hidden = !caption;
		lightbox._opener = opener;
		document.documentElement.style.overflow = 'hidden';
		lightbox.showModal();
	}
	if (typeof HTMLDialogElement === 'function') {
		root.addEventListener('click', function (e) {
			var a = e.target.closest('.sls-csd__zoomable a, .sls-csd__evidence a, .sls-csd__figure a');
			if (!a || !/\.(png|jpe?g|webp|gif|avif)(\?|$)/i.test(a.getAttribute('href') || '')) { return; }
			if (e.metaKey || e.ctrlKey || e.shiftKey) { return; }
			e.preventDefault();
			var fig = a.closest('figure');
			var capEl = fig ? fig.querySelector('figcaption') : null;
			var imgEl = a.querySelector('img');
			openLightbox(a.href, capEl ? capEl.textContent.trim() : (imgEl ? imgEl.alt : ''), a);
		});
	}

	/* ---------- Keyword rankings: filter chips ---------- */
	var kwBox = root.querySelector('.sls-csd__kw');
	if (kwBox) {
		var kwButtons = Array.prototype.slice.call(kwBox.querySelectorAll('[data-kw-filter]'));
		var kwRows = Array.prototype.slice.call(kwBox.querySelectorAll('.sls-csd__kw-row'));
		var kwEmpty = kwBox.querySelector('.sls-csd__kw-empty');
		kwButtons.forEach(function (btn) {
			btn.addEventListener('click', function () {
				var f = btn.getAttribute('data-kw-filter');
				kwButtons.forEach(function (b) {
					var on = b === btn;
					b.classList.toggle('is-active', on);
					b.setAttribute('aria-pressed', on ? 'true' : 'false');
				});
				var shown = 0;
				kwRows.forEach(function (row) {
					var t = row.getAttribute('data-kw-tier');
					var show = f === 'all' || (f === 'top' && t === 'top') || (f === 'page1' && (t === 'top' || t === 'page1'));
					row.hidden = !show;
					row.classList.remove('is-filtering');
					if (show) {
						shown++;
						row.classList.add('is-in');
						if (!reduce) { void row.offsetWidth; row.classList.add('is-filtering'); }
					}
				});
				if (kwEmpty) { kwEmpty.hidden = shown > 0; }
			});
		});
	}

	/* ---------- Mobile sticky CTA: after the hero, hidden again at the final CTA ---------- */
	var sticky = root.querySelector('.sls-csd__sticky-cta');
	var hero = root.querySelector('.sls-csd__hero');
	var endCta = root.querySelector('.sls-csd__cta');
	if (sticky && hero && hasIO) {
		var pastHero = false;
		var atEnd = false;
		var setSticky = function () {
			var show = pastHero && !atEnd;
			sticky.classList.toggle('is-visible', show);
			sticky.setAttribute('aria-hidden', show ? 'false' : 'true');
			var btn = sticky.querySelector('a');
			if (btn) { btn.tabIndex = show ? 0 : -1; }
		};
		new IntersectionObserver(function (e) { pastHero = !e[0].isIntersecting && e[0].boundingClientRect.top < 0; setSticky(); }).observe(hero);
		if (endCta) {
			new IntersectionObserver(function (e) { atEnd = e[0].isIntersecting || e[0].boundingClientRect.top < 0; setSticky(); }).observe(endCta);
		}
	}

	/* ---------- "On this page" highlight ---------- */
	var links = Array.prototype.slice.call(root.querySelectorAll('.sls-csd__toc a'));
	if (!links.length || !hasIO) { return; }
	var map = {};
	links.forEach(function (a) { map[a.getAttribute('href').slice(1)] = a; });
	var tocIO = new IntersectionObserver(function (entries) {
		entries.forEach(function (e) {
			if (!e.isIntersecting) { return; }
			links.forEach(function (a) { a.removeAttribute('aria-current'); });
			if (map[e.target.id]) { map[e.target.id].setAttribute('aria-current', 'true'); }
		});
	}, { rootMargin: '-30% 0px -60% 0px' });
	Object.keys(map).forEach(function (id) {
		var el = document.getElementById(id);
		if (el) { tocIO.observe(el); }
	});
})();
