( function () {
	'use strict';

	function lightbox( id ) {
		var box = document.createElement( 'div' );
		box.className = 'ytfeed-lightbox';
		box.setAttribute( 'role', 'dialog' );
		box.setAttribute( 'aria-modal', 'true' );
		box.innerHTML =
			'<button type="button" class="ytfeed-lightbox__close" aria-label="Close">&times;</button>' +
			'<div class="ytfeed-lightbox__frame"><iframe src="https://www.youtube-nocookie.com/embed/' + encodeURIComponent( id ) +
			'?autoplay=1&rel=0" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen title="YouTube video"></iframe></div>';

		function close() {
			box.remove();
			document.removeEventListener( 'keydown', onKey );
		}
		function onKey( e ) {
			if ( e.key === 'Escape' ) {
				close();
			}
		}
		box.addEventListener( 'click', function ( e ) {
			if ( e.target === box || e.target.classList.contains( 'ytfeed-lightbox__close' ) ) {
				close();
			}
		} );
		document.addEventListener( 'keydown', onKey );
		document.body.appendChild( box );
		box.querySelector( '.ytfeed-lightbox__close' ).focus();
	}

	function init( feed ) {
		var items = Array.prototype.slice.call( feed.querySelectorAll( '.ytfeed__item' ) );
		var more = feed.querySelector( '.ytfeed__btn--more' );
		var mobile = window.matchMedia( '(max-width: 480px)' ).matches;
		var step = parseInt( mobile ? feed.dataset.numMobile : feed.dataset.num, 10 ) || 6;
		var shown = step;

		function update() {
			items.forEach( function ( item, i ) {
				item.classList.toggle( 'is-hidden', i >= shown );
			} );
			more.hidden = shown >= items.length;
		}

		more.addEventListener( 'click', function () {
			shown += step;
			update();
		} );

		feed.addEventListener( 'click', function ( e ) {
			var thumb = e.target.closest( '.ytfeed__thumb' );
			if ( thumb && ! e.metaKey && ! e.ctrlKey ) {
				e.preventDefault();
				lightbox( thumb.dataset.video );
			}
		} );

		update();
	}

	document.querySelectorAll( '.ytfeed' ).forEach( init );
}() );
