( function () {
	'use strict';

	// Mobile menu toggle.
	var header = document.querySelector( '.site-header' );
	var toggle = header && header.querySelector( '.menu-toggle' );
	if ( toggle ) {
		toggle.addEventListener( 'click', function () {
			var open = header.classList.toggle( 'is-open' );
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		} );
	}

	// Accordions marked data-single keep only one item open at a time.
	document.querySelectorAll( '.accordion[data-single]' ).forEach( function ( accordion ) {
		accordion.addEventListener( 'toggle', function ( e ) {
			if ( ! e.target.open ) {
				return;
			}
			accordion.querySelectorAll( 'details[open]' ).forEach( function ( item ) {
				if ( item !== e.target ) {
					item.open = false;
				}
			} );
		}, true );
	} );

	// Count-up numbers (replaces the Elementor counter widget): <span data-count="98.4">0</span>.
	function countUp( el ) {
		var target = parseFloat( el.dataset.count );
		var decimals = ( el.dataset.count.split( '.' )[ 1 ] || '' ).length;
		var start = null;
		function step( now ) {
			start = start || now;
			var progress = Math.min( ( now - start ) / 2000, 1 );
			el.textContent = ( target * progress ).toLocaleString( 'en-US', {
				minimumFractionDigits: decimals,
				maximumFractionDigits: decimals
			} );
			if ( progress < 1 ) {
				window.requestAnimationFrame( step );
			}
		}
		window.requestAnimationFrame( step );
	}
	var counters = document.querySelectorAll( '[data-count]' );
	if ( counters.length && 'IntersectionObserver' in window ) {
		var counterObserver = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					countUp( entry.target );
					counterObserver.unobserve( entry.target );
				}
			} );
		} );
		counters.forEach( function ( el ) {
			counterObserver.observe( el );
		} );
	} else {
		counters.forEach( function ( el ) {
			el.textContent = parseFloat( el.dataset.count ).toLocaleString( 'en-US' );
		} );
	}

	// Entrance animations: reveal elements the first time they scroll into view.
	var items = document.querySelectorAll( '.reveal' );
	if ( ! items.length ) {
		return;
	}
	if ( ! ( 'IntersectionObserver' in window ) ) {
		items.forEach( function ( el ) {
			el.classList.add( 'is-visible' );
		} );
		return;
	}
	var observer = new IntersectionObserver( function ( entries ) {
		entries.forEach( function ( entry ) {
			if ( entry.isIntersecting ) {
				entry.target.classList.add( 'is-visible' );
				observer.unobserve( entry.target );
			}
		} );
	} );
	items.forEach( function ( el ) {
		observer.observe( el );
	} );
}() );
