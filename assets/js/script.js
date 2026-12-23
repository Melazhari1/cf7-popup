/**
 * CF7 Popup: shows a popup after a Contact Form 7 submission.
 */
( function () {
	'use strict';

	function init() {
		var popups = window.cf7PopupSettings || {};
		var overlay = document.getElementById( 'cf7-popup-overlay' );

		if ( ! overlay ) {
			return;
		}

		var dialog = document.getElementById( 'cf7-popup-content' );
		var title = document.getElementById( 'cf7-popup-title' );
		var message = document.getElementById( 'cf7-popup-message' );
		var closeButton = document.getElementById( 'cf7-popup-close' );
		var actionButton = document.getElementById( 'cf7-popup-btn' );
		var previousFocus = null;
		var hideTimer = null;

		// A themed ancestor must not clip or offset the fixed overlay.
		document.body.appendChild( overlay );

		function close() {
			if ( ! overlay.classList.contains( 'show' ) ) {
				return;
			}
			overlay.classList.remove( 'show' );
			hideTimer = setTimeout( function () {
				overlay.hidden = true;
			}, 300 );
			if ( previousFocus && document.contains( previousFocus ) ) {
				previousFocus.focus();
			}
		}

		function open( popup, type ) {
			clearTimeout( hideTimer );
			if ( ! overlay.classList.contains( 'show' ) ) {
				previousFocus = document.activeElement;
			}

			dialog.classList.toggle( 'success', type === 'success' );
			dialog.classList.toggle( 'error', type === 'error' );

			var heading = type === 'error' ? popup.error_title : popup.title;
			title.textContent = heading;
			title.hidden = ! heading;
			if ( heading ) {
				dialog.setAttribute( 'aria-labelledby', 'cf7-popup-title' );
			} else {
				dialog.removeAttribute( 'aria-labelledby' );
			}

			// The server already cleaned this HTML with wp_kses_post().
			message.innerHTML = popup[ type ];
			actionButton.textContent = popup.btn_text;

			overlay.hidden = false;
			// Read the layout, so that the transition starts from the hidden state.
			void overlay.offsetHeight;
			overlay.classList.add( 'show' );
			dialog.focus();
		}

		function keepFocusInside( event ) {
			var items = dialog.querySelectorAll( 'a[href], button, input, select, textarea' );
			var first = items[ 0 ];
			var last = items[ items.length - 1 ];
			var active = document.activeElement;

			if ( event.shiftKey && ( active === first || active === dialog ) ) {
				event.preventDefault();
				last.focus();
			} else if ( ! event.shiftKey && active === last ) {
				event.preventDefault();
				first.focus();
			}
		}

		closeButton.addEventListener( 'click', close );
		actionButton.addEventListener( 'click', close );
		overlay.addEventListener( 'click', function ( event ) {
			if ( event.target === overlay ) {
				close();
			}
		} );
		document.addEventListener( 'keydown', function ( event ) {
			if ( ! overlay.classList.contains( 'show' ) ) {
				return;
			}
			if ( event.key === 'Escape' ) {
				close();
			} else if ( event.key === 'Tab' ) {
				keepFocusInside( event );
			}
		} );

		function onResult( type ) {
			return function ( event ) {
				var popup = popups[ event.detail.contactFormId ];
				var hasMessage = Boolean( popup && popup[ type ] );

				// Hide the default message only when the popup replaces it.
				event.target.classList.toggle( 'cf7-popup-replaces-response', hasMessage );

				if ( hasMessage ) {
					open( popup, type );
				}
			};
		}

		document.addEventListener( 'wpcf7mailsent', onResult( 'success' ) );
		[ 'invalid', 'unaccepted', 'spam', 'aborted', 'mailfailed' ].forEach( function ( status ) {
			document.addEventListener( 'wpcf7' + status, onResult( 'error' ) );
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
