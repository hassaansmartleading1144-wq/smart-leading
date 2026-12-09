/**
 * Homepage case studies: fan-out entrance and count-up numbers on hover.
 */
( function () {
	'use strict';

	var section = document.querySelector( '.home-cases' );
	if ( ! section ) {
		return;
	}

	var items   = Array.prototype.slice.call( section.querySelectorAll( '.home-cases__item' ) );
	var reduced = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var touch   = window.matchMedia && window.matchMedia( '(max-width: 767px), (hover: none)' ).matches;

	/* ---------- Count-up numbers ("5,809", "1.64K", "≈ 580", "18 of 19") ---------- */

	function countUp( el ) {
		if ( ! el || el.dataset.counted ) {
			return;
		}
		el.dataset.counted = '1';

		var text  = el.textContent.trim();
		var match = text.match( /^([^\d]*)([\d][\d,]*(?:\.\d+)?)(.*)$/ );
		if ( ! match || reduced ) {
			return;
		}

		var prefix   = match[1];
		var raw      = match[2];
		var suffix   = match[3];
		var target   = parseFloat( raw.replace( /,/g, '' ) );
		var decimals = ( raw.split( '.' )[1] || '' ).length;
		var commas   = raw.indexOf( ',' ) > -1;
		var start    = null;

		function format( n ) {
			var s = n.toFixed( decimals );
			if ( commas ) {
				var parts = s.split( '.' );
				parts[0]  = parts[0].replace( /\B(?=(\d{3})+(?!\d))/g, ',' );
				s         = parts.join( '.' );
			}
			return prefix + s + suffix;
		}

		function step( t ) {
			if ( null === start ) {
				start = t;
			}
			var p = Math.min( 1, ( t - start ) / 1100 );
			el.textContent = format( target * ( 1 - Math.pow( 1 - p, 3 ) ) );
			if ( p < 1 ) {
				window.requestAnimationFrame( step );
			} else {
				el.textContent = text;
			}
		}

		el.textContent = format( 0 );
		window.requestAnimationFrame( step );
	}

	items.forEach( function ( item ) {
		var value = item.querySelector( '[data-case-count]' );
		item.addEventListener( 'mouseenter', function () {
			countUp( value );
		} );
		item.addEventListener( 'focusin', function () {
			countUp( value );
		} );
	} );

	/* ---------- Entrance: cards rise and fan out ---------- */

	if ( ! ( 'IntersectionObserver' in window ) ) {
		return;
	}

	if ( ! reduced ) {
		section.classList.add( 'is-armed' );
	}

	var io = new IntersectionObserver(
		function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( ! entry.isIntersecting ) {
					return;
				}
				io.disconnect();
				section.classList.add( 'is-in' );
				// Drop the entrance delays so hover reacts instantly.
				window.setTimeout( function () {
					section.classList.add( 'is-settled' );
				}, 1400 );
				// On touch screens the numbers are always visible: count them now.
				if ( touch ) {
					items.forEach( function ( item ) {
						countUp( item.querySelector( '[data-case-count]' ) );
					} );
				}
			} );
		},
		{ rootMargin: '0px 0px -20% 0px', threshold: 0.15 }
	);

	io.observe( section.querySelector( '.home-cases__fan' ) );
} )();
