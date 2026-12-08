/**
 * Contact page: show the chosen photo's file name in the attach box, and
 * restore the hint after Contact Form 7 sends and resets the form.
 */
( function () {
	'use strict';

	document.querySelectorAll( '.cs-cform__attach' ).forEach( function ( box ) {
		var input = box.querySelector( 'input[type="file"]' );
		var text = box.querySelector( '[data-cs-attach-text]' );
		if ( ! input || ! text ) {
			return;
		}

		var hint = text.textContent;
		var update = function () {
			var file = input.files && input.files[ 0 ];
			text.textContent = file ? file.name : hint;
			box.classList.toggle( 'has-file', !! file );
		};

		input.addEventListener( 'change', update );
		document.addEventListener( 'wpcf7mailsent', function () {
			window.setTimeout( update, 0 );
		} );
	} );
}() );
