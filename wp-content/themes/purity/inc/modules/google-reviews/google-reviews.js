( function () {
	'use strict';

	function init( root ) {
		var viewport = root.querySelector( '.greviews__viewport' );
		var track = root.querySelector( '.greviews__track' );
		var items = track.children;
		var prev = root.querySelector( '.greviews__nav--prev' );
		var next = root.querySelector( '.greviews__nav--next' );
		var delay = parseInt( root.dataset.autoplay, 10 ) || 0;
		var index = 0;
		var cols = 3;
		var timer = null;

		// One column per ~300px of width, capped at 3 (Trustindex behaviour).
		function layout() {
			cols = Math.max( 1, Math.min( 3, Math.floor( viewport.clientWidth / 300 ) ) );
			root.style.setProperty( '--cols', cols );
			go( index );
			root.querySelectorAll( '.greviews__card' ).forEach( function ( card ) {
				var text = card.querySelector( '.greviews__text' );
				var more = card.querySelector( '.greviews__more' );
				if ( ! card.classList.contains( 'is-expanded' ) ) {
					more.hidden = text.scrollHeight <= text.clientHeight + 1;
				}
			} );
		}

		function maxIndex() {
			return Math.max( 0, items.length - cols );
		}

		function go( i ) {
			index = Math.max( 0, Math.min( i, maxIndex() ) );
			track.style.transform = 'translateX(' + ( -index * 100 / cols ) + '%)';
			prev.hidden = index === 0;
			next.hidden = index >= maxIndex();
		}

		function play() {
			if ( ! delay ) {
				return;
			}
			clearInterval( timer );
			timer = setInterval( function () {
				go( index >= maxIndex() ? 0 : index + 1 );
			}, delay );
		}

		prev.addEventListener( 'click', function () {
			go( index - 1 );
			play();
		} );
		next.addEventListener( 'click', function () {
			go( index + 1 );
			play();
		} );
		root.addEventListener( 'mouseenter', function () {
			clearInterval( timer );
		} );
		root.addEventListener( 'mouseleave', play );

		root.querySelectorAll( '.greviews__more' ).forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				var card = btn.closest( '.greviews__card' );
				var open = card.classList.toggle( 'is-expanded' );
				btn.textContent = open ? 'Hide' : 'Read more';
			} );
		} );

		window.addEventListener( 'resize', layout );
		layout();
		play();
	}

	document.querySelectorAll( '.greviews' ).forEach( init );
}() );
