/**
 * Plugin landing page behaviour (plugin-page-template.php).
 *
 * Progressive enhancement only: without this script every section is fully
 * visible and the screenshots show as a plain grid.
 *  - Reveal-on-scroll for section content.
 *  - Sticky "why" cards tilt back as the next card slides over them.
 *  - How-it-works line fills as the visitor scrolls.
 *  - Screenshot gallery becomes tabs built from each caption's bold label.
 */
( function () {
	'use strict';

	var page = document.querySelector( '.pl-page' );
	if ( ! page ) {
		return;
	}

	var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	page.classList.add( 'pl-js' );

	/* Reveal on scroll ------------------------------------------------- */
	var revealSelector = [
		'.pl-section:not(.pl-hero) .pl-head',
		'.pl-who__intro',
		'.pl-faq__intro',
		'.pl-dev__intro',
		'.pl-tile',
		'.pl-row',
		'.pl-step',
		'.pl-faq__item',
		'.pl-link',
		'.pl-tabs',
		'.pl-cta > *'
	].join( ',' );

	function markReveal( root ) {
		var items = root.querySelectorAll( revealSelector );
		var counts = new Map();

		items.forEach( function ( el ) {
			var parent = el.parentElement;
			var n = counts.get( parent ) || 0;
			counts.set( parent, n + 1 );
			el.setAttribute( 'data-pl-reveal', '' );
			el.style.setProperty( '--pl-delay', Math.min( n, 6 ) * 0.07 + 's' );
		} );

		return root.querySelectorAll( '[data-pl-reveal]' );
	}

	function startReveal() {
		var items = markReveal( page );

		if ( reduce || ! ( 'IntersectionObserver' in window ) ) {
			items.forEach( function ( el ) {
				el.classList.add( 'is-in' );
			} );
			return;
		}

		var io = new IntersectionObserver(
			function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting ) {
						entry.target.classList.add( 'is-in' );
						io.unobserve( entry.target );
					}
				} );
			},
			{ rootMargin: '0px 0px -8% 0px', threshold: 0.12 }
		);

		items.forEach( function ( el ) {
			io.observe( el );
		} );
	}

	/* Screenshot tabs -------------------------------------------------- */
	function buildTabs() {
		var gallery = page.querySelector( '.pl-shots__gallery' );
		if ( ! gallery ) {
			return;
		}

		var figures = Array.prototype.slice.call( gallery.querySelectorAll( ':scope > figure.wp-block-image' ) );
		if ( figures.length < 2 ) {
			return;
		}

		var list = document.createElement( 'div' );
		list.className = 'pl-tabs';
		list.setAttribute( 'role', 'tablist' );
		list.setAttribute( 'aria-label', 'Screenshots' );

		var buttons = figures.map( function ( fig, i ) {
			var strong = fig.querySelector( 'figcaption strong' );
			var img = fig.querySelector( 'img' );
			var label = strong ? strong.textContent : img ? img.alt : 'Screenshot ' + ( i + 1 );
			var id = 'pl-shot-' + i;
			var btn = document.createElement( 'button' );

			btn.type = 'button';
			btn.id = id + '-tab';
			btn.textContent = label.trim();
			btn.setAttribute( 'role', 'tab' );
			btn.setAttribute( 'aria-controls', id );

			fig.id = id;
			fig.setAttribute( 'role', 'tabpanel' );
			fig.setAttribute( 'aria-labelledby', btn.id );

			btn.addEventListener( 'click', function () {
				select( i, false );
			} );

			btn.setAttribute( 'aria-selected', 'false' );

			list.appendChild( btn );
			return btn;
		} );

		function select( index, focus ) {
			buttons.forEach( function ( btn, i ) {
				var on = i === index;
				btn.setAttribute( 'aria-selected', on ? 'true' : 'false' );
				btn.tabIndex = on ? 0 : -1;
				figures[ i ].classList.toggle( 'is-active', on );
				figures[ i ].hidden = ! on;
			} );

			if ( focus ) {
				buttons[ index ].focus();
			}

			// Keep the chosen tab visible in the scrollable tab bar on phones,
			// without scrolling the page itself.
			var btn = buttons[ index ];
			list.scrollLeft = Math.max( 0, btn.offsetLeft - ( list.clientWidth - btn.offsetWidth ) / 2 );
		}

		list.addEventListener( 'keydown', function ( e ) {
			var current = buttons.indexOf( document.activeElement );
			var next = -1;

			if ( current < 0 ) {
				return;
			}

			if ( 'ArrowRight' === e.key ) {
				next = ( current + 1 ) % buttons.length;
			} else if ( 'ArrowLeft' === e.key ) {
				next = ( current - 1 + buttons.length ) % buttons.length;
			} else if ( 'Home' === e.key ) {
				next = 0;
			} else if ( 'End' === e.key ) {
				next = buttons.length - 1;
			}

			if ( next > -1 ) {
				e.preventDefault();
				select( next, true );
			}
		} );

		gallery.parentNode.insertBefore( list, gallery );
		gallery.classList.add( 'is-tabs' );

		// Start on the frontend catalog when it exists.
		var start = 0;
		figures.forEach( function ( fig, i ) {
			if ( /catalog/i.test( buttons[ i ].textContent ) && /frontend/i.test( buttons[ i ].textContent ) ) {
				start = i;
			}
		} );
		select( start, false );
	}

	/* Scroll-driven effects -------------------------------------------- */
	var cards = Array.prototype.slice.call( page.querySelectorAll( '.pl-stack__card' ) );
	var track = page.querySelector( '.pl-steps__track' );
	var steps = track ? Array.prototype.slice.call( track.querySelectorAll( '.pl-step' ) ) : [];
	var ticking = false;

	function clamp( v ) {
		return Math.max( 0, Math.min( 1, v ) );
	}

	function onScroll() {
		ticking = false;
		var vh = window.innerHeight;

		// Each card tilts back while the next one covers it.
		cards.forEach( function ( card, i ) {
			var next = cards[ i + 1 ];
			if ( ! next ) {
				return;
			}
			var a = card.getBoundingClientRect();
			var b = next.getBoundingClientRect();
			var p = clamp( ( a.bottom - b.top ) / a.height );
			card.style.transform = p > 0 ? 'scale(' + ( 1 - p * 0.06 ) + ') rotateX(' + p * 9 + 'deg)' : '';
			card.style.filter = p > 0 ? 'brightness(' + ( 1 - p * 0.18 ) + ')' : '';
		} );

		// Timeline fills from the first step to the last as it crosses 65% of the screen.
		if ( track && steps.length ) {
			var r = track.getBoundingClientRect();
			var line = vh * 0.65;
			var progress = clamp( ( line - r.top ) / Math.max( r.height, 1 ) );
			track.style.setProperty( '--progress', progress.toFixed( 3 ) );

			steps.forEach( function ( step ) {
				var s = step.getBoundingClientRect();
				step.classList.toggle( 'is-lit', s.top < line );
			} );
		}
	}

	function requestTick() {
		if ( ! ticking ) {
			ticking = true;
			window.requestAnimationFrame( onScroll );
		}
	}

	buildTabs();
	startReveal();

	if ( ! reduce ) {
		if ( track ) {
			track.style.setProperty( '--progress', '0' );
		}
		window.addEventListener( 'scroll', requestTick, { passive: true } );
		window.addEventListener( 'resize', requestTick );
		onScroll();
	} else {
		steps.forEach( function ( step ) {
			step.classList.add( 'is-lit' );
		} );
	}
} )();
