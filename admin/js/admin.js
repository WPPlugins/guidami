/**
 * Guidami admin — small progressive enhancements (the screens work without JS).
 */
( function () {
	'use strict';

	var __ = window.wp && wp.i18n ? wp.i18n.__ : function ( s ) { return s; };
	var sprintf = window.wp && wp.i18n ? wp.i18n.sprintf : function ( s, a ) { return s.replace( '%s', a ); };

	// Code input: keep digits only, show as "123 456".
	var code = document.getElementById( 'guidami_code' );
	if ( code ) {
		code.addEventListener( 'input', function () {
			var digits = code.value.replace( /\D/g, '' ).slice( 0, 6 );
			code.value = digits.length > 3 ? digits.slice( 0, 3 ) + ' ' + digits.slice( 3 ) : digits;
		} );
	}

	// Countdown until the code expires. Text updates silently; only expiry is announced.
	var timer = document.querySelector( '.g-timer[data-expires]' );
	if ( timer ) {
		var offset = Date.now() / 1000 - parseInt( timer.getAttribute( 'data-now' ), 10 );
		var expires = parseInt( timer.getAttribute( 'data-expires' ), 10 );

		var tick = function () {
			var left = Math.round( expires - ( Date.now() / 1000 - offset ) );
			if ( left <= 0 ) {
				timer.textContent = __( 'This code has expired. Send a new code below.', 'guidami' );
				timer.classList.add( 'is-expired' );
				timer.setAttribute( 'role', 'alert' );
				return;
			}
			var m = Math.floor( left / 60 );
			var s = left % 60;
			/* translators: %s: remaining time, e.g. 9:41 */
			timer.textContent = sprintf( __( 'The code expires in %s.', 'guidami' ), m + ':' + ( s < 10 ? '0' : '' ) + s );
			window.setTimeout( tick, 1000 );
		};
		tick();
	}

	var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	// Code screen: replace the form with a progress panel while Guidami sets things up (20–30 s).
	// The steps follow the order Core works in; their timing is approximate.
	var startProgress = function ( form ) {
		var panel = form.querySelector( '.g-progress' );
		if ( ! panel ) {
			return;
		}
		form.classList.add( 'is-busy' );
		panel.hidden = false;
		var steps = panel.querySelectorAll( '.g-progress__steps li' );
		var at = [ 0, 3000, 9000, 16000 ];
		steps.forEach( function ( li, i ) {
			window.setTimeout( function () {
				if ( i > 0 ) {
					steps[ i - 1 ].classList.remove( 'is-active' );
					steps[ i - 1 ].classList.add( 'is-done' );
				}
				li.classList.add( 'is-active' );
			}, at[ i ] || 0 );
		} );
	};

	// Prevent double submits and show that something is happening (calls to Guidami can be slow).
	// The busy state is drawn first and the form is sent right after: some browsers (Safari) stop
	// repainting the page once a form submission has started.
	document.querySelectorAll( '.guidami-app form' ).forEach( function ( form ) {
		form.addEventListener( 'submit', function ( event ) {
			if ( form.getAttribute( 'data-sending' ) ) {
				event.preventDefault();
				return;
			}
			if ( typeof form.checkValidity === 'function' && ! form.checkValidity() ) {
				return;
			}
			event.preventDefault();
			form.setAttribute( 'data-sending', '1' );

			var btn = form.querySelector( 'button[type="submit"]' );
			if ( btn ) {
				btn.disabled = true;
				btn.setAttribute( 'aria-busy', 'true' );
				var label = btn.getAttribute( 'data-busy-label' );
				if ( label ) {
					btn.innerHTML = '<span class="g-spinner g-spinner--sm" aria-hidden="true"></span> ';
					btn.appendChild( document.createTextNode( label ) );
				}
			}
			if ( 'progress' === form.getAttribute( 'data-busy' ) ) {
				startProgress( form );
			}

			var send = function () {
				HTMLFormElement.prototype.submit.call( form );
			};
			if ( window.requestAnimationFrame ) {
				window.requestAnimationFrame( function () {
					window.setTimeout( send, 60 );
				} );
			} else {
				window.setTimeout( send, 60 );
			}
		} );
	} );

	// Back button: a page restored from the browser cache would keep its busy state; load it fresh.
	window.addEventListener( 'pageshow', function ( event ) {
		if ( event.persisted && document.querySelector( '.guidami-app form[data-sending]' ) ) {
			window.location.reload();
		}
	} );

	if ( reduceMotion ) {
		document.documentElement.classList.add( 'g-reduce-motion' );
	}
}() );
