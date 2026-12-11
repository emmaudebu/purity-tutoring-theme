( function () {
	'use strict';

	var cfg = window.purityEnquiry || {};
	var msg = cfg.messages || {};

	function init( form ) {
		var phone = form.querySelector( 'input[type="tel"]' );
		var iti = null;

		if ( phone && window.intlTelInput ) {
			iti = window.intlTelInput( phone, {
				initialCountry: 'us',
				formatOnDisplay: false,
				utilsScript: cfg.utilsUrl,
				customPlaceholder: function ( placeholder, country ) {
					return '+' + country.dialCode + ' ' + placeholder;
				}
			} );
		}

		var box = form.querySelector( '.enquiry-form__message' );

		function clearErrors() {
			form.querySelectorAll( '.enquiry-form__error' ).forEach( function ( el ) {
				el.remove();
			} );
		}

		function fieldError( name, text ) {
			var input = form.querySelector( '[name="' + name + '"]' );
			if ( ! input ) {
				return;
			}
			var note = document.createElement( 'span' );
			note.className = 'enquiry-form__error';
			note.textContent = text;
			input.closest( '.enquiry-form__field' ).appendChild( note );
		}

		function show( text, ok ) {
			box.hidden = false;
			box.textContent = text;
			box.className = 'enquiry-form__message ' + ( ok ? 'is-success' : 'is-error' );
		}

		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			clearErrors();
			box.hidden = true;

			var invalid = false;
			form.querySelectorAll( '[required]' ).forEach( function ( input ) {
				if ( ! input.value.trim() || ( input.type === 'email' && ! input.checkValidity() ) ) {
					fieldError( input.name, msg.required );
					invalid = true;
				}
			} );
			if ( invalid ) {
				show( msg.invalid, false );
				return;
			}

			var data = new FormData( form );
			if ( iti && phone.value.trim() ) {
				data.set( 'phone', iti.getNumber() || phone.value );
			}

			form.classList.add( 'is-busy' );
			fetch( cfg.ajaxUrl, { method: 'POST', body: data, credentials: 'same-origin' } )
				.then( function ( res ) {
					return res.json().catch( function () {
						return { success: false, data: { message: msg.server } };
					} );
				} )
				.then( function ( json ) {
					if ( json.success ) {
						form.reset();
						show( ( json.data && json.data.message ) || msg.success, true );
						return;
					}
					var d = json.data || {};
					Object.keys( d.fields || {} ).forEach( function ( name ) {
						fieldError( name, d.fields[ name ] );
					} );
					show( d.message || msg.error, false );
				} )
				.catch( function () {
					show( msg.server, false );
				} )
				.finally( function () {
					form.classList.remove( 'is-busy' );
				} );
		} );
	}

	document.querySelectorAll( '.enquiry-form' ).forEach( init );
}() );
