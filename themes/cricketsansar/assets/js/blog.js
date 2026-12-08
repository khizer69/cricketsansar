/**
 * Single story: reading progress bar, "In this story" highlighting the
 * section being read, copy link, and the native share sheet on phones.
 */
( function () {
	'use strict';

	var article = document.querySelector( '[data-cs-article]' );
	var bar = document.querySelector( '[data-cs-progress]' );

	// Progress through the story text, from its top to its bottom.
	if ( article && bar ) {
		var ticking = false;
		var update = function () {
			ticking = false;
			place();
			var rect = article.getBoundingClientRect();
			var total = rect.height - window.innerHeight * 0.6;
			var done = total > 0 ? ( -rect.top + window.innerHeight * 0.2 ) / total : 1;
			bar.style.transform = 'scaleX(' + Math.max( 0, Math.min( 1, done ) ) + ')';
		};
		var request = function () {
			if ( ! ticking ) {
				ticking = true;
				window.requestAnimationFrame( update );
			}
		};

		// The bar sticks just below the sticky header, whatever its height.
		var header = document.querySelector( '.cs-header' );
		var place = function () {
			if ( header ) {
				bar.parentNode.style.top = Math.max( 0, header.getBoundingClientRect().bottom ) + 'px';
			}
		};

		window.addEventListener( 'scroll', request, { passive: true } );
		window.addEventListener( 'resize', function () {
			place();
			request();
		} );
		place();
		update();
	}

	// "In this story": mark the heading most recently scrolled past.
	var toc = document.querySelector( '[data-cs-toc]' );
	if ( toc && article ) {
		var links = Array.prototype.slice.call( toc.querySelectorAll( 'a[href^="#"]' ) );
		var headings = links.map( function ( link ) {
			return document.getElementById( decodeURIComponent( link.getAttribute( 'href' ).slice( 1 ) ) );
		} );
		var mark = function () {
			var current = 0;
			headings.forEach( function ( heading, i ) {
				if ( heading && heading.getBoundingClientRect().top < window.innerHeight * 0.35 ) {
					current = i;
				}
			} );
			links.forEach( function ( link, i ) {
				link.classList.toggle( 'is-active', i === current );
			} );
		};
		window.addEventListener( 'scroll', function () {
			window.requestAnimationFrame( mark );
		}, { passive: true } );
		mark();
	}

	// Copy link.
	document.addEventListener( 'click', function ( event ) {
		var button = event.target.closest( '[data-cs-copy-link]' );
		if ( ! button ) {
			return;
		}
		var url = button.getAttribute( 'data-cs-copy-link' );
		var done = function () {
			var label = button.getAttribute( 'aria-label' );
			button.classList.add( 'is-copied' );
			button.setAttribute( 'aria-label', button.getAttribute( 'data-cs-copied' ) );
			window.setTimeout( function () {
				button.classList.remove( 'is-copied' );
				button.setAttribute( 'aria-label', label );
			}, 1800 );
		};
		if ( navigator.clipboard && window.isSecureContext ) {
			navigator.clipboard.writeText( url ).then( done );
			return;
		}
		// Older browsers and plain http: copy through a hidden field.
		var field = document.createElement( 'textarea' );
		field.value = url;
		field.setAttribute( 'readonly', '' );
		field.style.position = 'fixed';
		field.style.opacity = '0';
		document.body.appendChild( field );
		field.select();
		try {
			if ( document.execCommand( 'copy' ) ) {
				done();
			}
		} catch ( e ) {}
		document.body.removeChild( field );
	} );

	// Share button in the byline: the phone's share sheet, or jump to the share buttons.
	document.addEventListener( 'click', function ( event ) {
		var button = event.target.closest( '[data-cs-share]' );
		if ( ! button ) {
			return;
		}
		if ( navigator.share ) {
			navigator.share( {
				title: button.getAttribute( 'data-title' ),
				url: button.getAttribute( 'data-url' ),
			} ).catch( function () {} );
			return;
		}
		var row = document.querySelector( '.cs-story__share-row' );
		if ( row ) {
			row.scrollIntoView( { behavior: 'smooth', block: 'center' } );
		}
	} );
}() );
