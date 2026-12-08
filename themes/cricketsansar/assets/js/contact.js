/**
 * Contact page: animated FAQ accordion, and the chosen photo's file name in
 * the attach box (restored to the hint after Contact Form 7 sends and resets).
 */
( function () {
	'use strict';

	var reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	var EASE = 'cubic-bezier(0.16, 1, 0.3, 1)';

	/*
	 * FAQ: the answer's height and opacity animate between closed and open.
	 * Clicking again mid-animation reverses from wherever the answer is.
	 */
	document.querySelectorAll( '[data-cs-faq]' ).forEach( function ( item ) {
		var summary = item.querySelector( 'summary' );
		var body = item.querySelector( '.cs-cfaq__body' );
		var answer = body && body.firstElementChild;
		var animation = null;

		if ( ! summary || ! body || ! body.animate ) {
			return;
		}

		var run = function ( opening ) {
			// A closed details element can still report its content's height, so start at 0.
			var from = item.open ? body.getBoundingClientRect().height : 0;

			if ( animation ) {
				animation.cancel();
			}

			item.classList.toggle( 'is-open', opening );
			if ( opening ) {
				item.open = true;
			}

			var to = opening ? body.scrollHeight : 0;
			var duration = reduceMotion.matches ? 0 : ( opening ? 450 : 350 );

			animation = body.animate(
				[
					{ height: from + 'px', opacity: opening ? 0 : 1 },
					{ height: to + 'px', opacity: opening ? 1 : 0 },
				],
				{ duration: duration, easing: EASE }
			);

			if ( answer && opening && duration ) {
				answer.animate(
					[
						{ transform: 'translateY(-8px)' },
						{ transform: 'translateY(0)' },
					],
					{ duration: duration, easing: EASE }
				);
			}

			animation.onfinish = function () {
				animation = null;
				if ( ! opening ) {
					item.open = false;
				}
			};
		};

		summary.addEventListener( 'click', function ( event ) {
			event.preventDefault();
			run( ! item.classList.contains( 'is-open' ) );
		} );
	} );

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
