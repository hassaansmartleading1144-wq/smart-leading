/**
 * About Us: regional leadership.
 * - Lead cards stack as you scroll; covered cards tilt back in 3D (--p),
 *   the same motion as the homepage "Why us" stack.
 * - The card in front lights its pin and legend row, and the route to its
 *   region draws on the map.
 * - Pins drop in one by one when the map scrolls into view.
 * - Pins and legend rows scroll to their card.
 */
( function () {
	'use strict';

	function toArray( list ) {
		return Array.prototype.slice.call( list );
	}

	function init( root ) {
		var stack = root.querySelector( '.sln-leads__stack' );
		var cards = toArray( root.querySelectorAll( '.sln-lead' ) );
		var inners = cards.map( function ( card ) {
			return card.querySelector( '.sln-lead__inner' );
		} );
		var pins = toArray( root.querySelectorAll( '.sln-leads__pin' ) );
		var legend = toArray( root.querySelectorAll( '.sln-leads__legend-item' ) );
		var routes = toArray( root.querySelectorAll( '.sln-leads__route' ) );
		var map = root.querySelector( '.sln-leads__map' );
		var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		var active = -1;
		var ticking = false;
		var visible = true;

		if ( ! stack || ! cards.length ) {
			return;
		}

		function stickyTop( card ) {
			var top = parseFloat( window.getComputedStyle( card ).top );
			return isNaN( top ) ? 0 : top;
		}

		function setActive( n ) {
			if ( n === active ) {
				return;
			}
			active = n;
			var slug = cards[ n ].dataset.lead;
			pins.forEach( function ( el ) {
				el.classList.toggle( 'is-active', el.dataset.lead === slug );
			} );
			legend.forEach( function ( el ) {
				var on = el.dataset.lead === slug;
				el.classList.toggle( 'is-active', on );
				if ( on ) {
					el.setAttribute( 'aria-current', 'true' );
				} else {
					el.removeAttribute( 'aria-current' );
				}
			} );
			routes.forEach( function ( el ) {
				el.classList.toggle( 'is-lit', parseInt( el.dataset.route, 10 ) <= n );
			} );
		}

		function update() {
			ticking = false;
			var front = 0;

			cards.forEach( function ( card, i ) {
				var r = card.getBoundingClientRect();
				if ( r.top <= stickyTop( card ) + 60 ) {
					front = i;
				}
				if ( ! reduce && i < cards.length - 1 ) {
					var d = cards[ i + 1 ].getBoundingClientRect().top - r.top;
					var p = 1 - Math.max( 0, Math.min( 1, d / r.height ) );
					inners[ i ].style.setProperty( '--p', p.toFixed( 3 ) );
				}
			} );

			setActive( front );
		}

		function request() {
			if ( visible && ! ticking ) {
				ticking = true;
				window.requestAnimationFrame( update );
			}
		}

		// Where a card sits before it sticks, so a pin can scroll to it.
		function scrollToCard( n ) {
			var gap = parseFloat( window.getComputedStyle( stack ).rowGap ) || 0;
			var y = stack.getBoundingClientRect().top + window.pageYOffset;
			for ( var i = 0; i < n; i++ ) {
				y += cards[ i ].offsetHeight + gap;
			}
			window.scrollTo( {
				top: Math.max( 0, y - stickyTop( cards[ n ] ) + 2 ),
				behavior: reduce ? 'auto' : 'smooth',
			} );
		}

		pins.concat( legend ).forEach( function ( el ) {
			el.addEventListener( 'click', function ( e ) {
				var n = cards.findIndex( function ( card ) {
					return card.dataset.lead === el.dataset.lead;
				} );
				if ( n < 0 ) {
					return;
				}
				e.preventDefault();
				scrollToCard( n );
			} );
		} );

		if ( 'IntersectionObserver' in window ) {
			new IntersectionObserver( function ( entries ) {
				visible = entries[ 0 ].isIntersecting;
				request();
			} ).observe( root );

			if ( ! reduce && map ) {
				root.classList.add( 'is-armed' );
				var mapObserver = new IntersectionObserver( function ( entries ) {
					if ( entries[ 0 ].isIntersecting ) {
						root.classList.add( 'is-in' );
						mapObserver.disconnect();
					}
				}, { threshold: 0.4 } );
				mapObserver.observe( map );
			}
		}

		window.addEventListener( 'scroll', request, { passive: true } );
		window.addEventListener( 'resize', request );
		update();
	}

	function boot() {
		document.querySelectorAll( '[data-sln-leads]' ).forEach( init );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}
}() );
