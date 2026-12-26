/* Cpatrut Booking Widgets – front end. No dependencies. */
( function () {
	'use strict';

	var cfg = window.cpatrutBwBooking || {};
	var origin = cfg.origin || 'https://pointr.org';

	/*
	 * Auto-height. A widget page on pointr.org can post
	 *   { type: 'pointr:resize', height: <px> }
	 * to its parent. The message type is sent by those widgets and stays
	 * pointr:resize. The listener accepts it only from the pointr.org origin
	 * (the origin passed in from PHP, which is https://pointr.org unless
	 * CPATRUT_BW_BASE_URL points somewhere else). The matching iframe then
	 * grows or shrinks to fit, so the page never shows a scrollbar inside
	 * the widget. Until the widget sends a height, the fixed recommended
	 * height is used.
	 */
	window.addEventListener( 'message', function ( event ) {
		if ( event.origin !== origin ) {
			return;
		}
		var data = event.data;
		if ( typeof data === 'string' ) {
			try { data = JSON.parse( data ); } catch ( e ) { return; }
		}
		if ( ! data || data.type !== 'pointr:resize' ) {
			return;
		}
		var height = Math.round( Number( data.height ) );
		if ( ! isFinite( height ) || height < 150 || height > 5000 ) {
			return;
		}
		var frames = document.querySelectorAll( 'iframe[data-cpatrut-bw-widget]' );
		for ( var i = 0; i < frames.length; i++ ) {
			if ( frames[ i ].contentWindow === event.source ) {
				frames[ i ].style.height = height + 'px';
				frames[ i ].setAttribute( 'height', String( height ) );
				break;
			}
		}
	} );

	/* Floating "Book now" button. */
	function setupButton() {
		var openBtn = document.querySelector( '[data-cpatrut-bw-open]' );
		var dialog = document.getElementById( 'cpatrut-bw-dialog' );
		if ( ! openBtn || ! dialog ) {
			return;
		}
		var body = dialog.querySelector( '.cpatrut-bw-dialog__body' );
		var src = body.getAttribute( 'data-cpatrut-bw-src' );

		// Very old browsers without <dialog>: open the booking page in a new tab.
		if ( typeof dialog.showModal !== 'function' ) {
			openBtn.addEventListener( 'click', function () {
				window.open( src, '_blank', 'noopener' );
			} );
			return;
		}

		openBtn.addEventListener( 'click', function () {
			if ( ! body.querySelector( 'iframe' ) ) {
				var frame = document.createElement( 'iframe' );
				frame.src = src;
				frame.title = body.getAttribute( 'data-cpatrut-bw-title' ) || '';
				frame.className = 'cpatrut-bw-dialog__frame';
				frame.setAttribute( 'data-cpatrut-bw-widget', 'popup' );
				frame.setAttribute( 'referrerpolicy', 'strict-origin-when-cross-origin' );
				body.appendChild( frame );
			}
			dialog.showModal();
			document.documentElement.classList.add( 'cpatrut-bw-dialog-open' );
		} );

		dialog.querySelector( '[data-cpatrut-bw-close]' ).addEventListener( 'click', function () {
			dialog.close();
		} );

		// Click on the dimmed backdrop closes the popup.
		dialog.addEventListener( 'click', function ( event ) {
			if ( event.target === dialog ) {
				dialog.close();
			}
		} );

		dialog.addEventListener( 'close', function () {
			document.documentElement.classList.remove( 'cpatrut-bw-dialog-open' );
			openBtn.focus();
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', setupButton );
	} else {
		setupButton();
	}
} )();
