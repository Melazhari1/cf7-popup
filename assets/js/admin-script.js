/**
 * CF7 Popup: settings page.
 */
( function () {
	'use strict';

	document.querySelectorAll( '.cf7p-card' ).forEach( function ( card ) {
		var toggle = card.querySelector( '.cf7p-switch' );
		var body = card.querySelector( '.cf7p-card-body' );
		var badge = card.querySelector( '.cf7p-badge' );

		toggle.addEventListener( 'change', function () {
			body.hidden = ! toggle.checked;
			badge.classList.toggle( 'is-active', toggle.checked );
			badge.textContent = toggle.checked ? window.cf7PopupAdmin.active : window.cf7PopupAdmin.inactive;
		} );
	} );
} )();
