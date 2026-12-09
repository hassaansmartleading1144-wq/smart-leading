/**
 * Reusable "Meet the team" section: staggered entrance and arrow controls.
 */
( function () {
	'use strict';

	var strips  = document.querySelectorAll( '.sln-tstrip' );
	var reduced = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	if ( ! strips.length ) {
		return;
	}

	/* ---------- Arrows: scroll one card at a time ---------- */

	strips.forEach( function ( strip ) {
		var list = strip.querySelector( '.sln-tstrip__grid' );
		var prev = strip.querySelector( '.sln-tstrip__nav--prev' );
		var next = strip.querySelector( '.sln-tstrip__nav--next' );

		if ( ! list || ! prev || ! next ) {
			return;
		}

		function step() {
			var card = list.querySelector( '.sln-tstrip__card' );
			var gap  = parseFloat( window.getComputedStyle( list ).columnGap ) || 0;
			return card ? card.getBoundingClientRect().width + gap : list.clientWidth;
		}

		function sync() {
			var scrollable = list.scrollWidth > list.clientWidth + 2;
			list.classList.toggle( 'is-scrollable', scrollable );
			prev.hidden = ! scrollable;
			next.hidden = ! scrollable;
			prev.disabled = list.scrollLeft <= 2;
			next.disabled = list.scrollLeft + list.clientWidth >= list.scrollWidth - 2;
		}

		prev.addEventListener( 'click', function () {
			list.scrollBy( { left: -step(), behavior: reduced ? 'auto' : 'smooth' } );
		} );
		next.addEventListener( 'click', function () {
			list.scrollBy( { left: step(), behavior: reduced ? 'auto' : 'smooth' } );
		} );
		list.addEventListener( 'scroll', sync, { passive: true } );
		window.addEventListener( 'resize', sync );
		sync();
	} );

	/* ---------- Entrance ---------- */

	if ( reduced || ! ( 'IntersectionObserver' in window ) ) {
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
		{ rootMargin: '0px 0px -12% 0px', threshold: 0.1 }
	);

	strips.forEach( function ( strip ) {
		strip.classList.add( 'is-armed' );
		io.observe( strip );
	} );
} )();
