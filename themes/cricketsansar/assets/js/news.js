/**
 * News page:
 * - Category tabs, sort and search load in place: the stories area shows
 *   skeleton cards straight away and is swapped when the new stories arrive.
 *   Back and forward work (history). Without JavaScript the links and forms
 *   load the page normally.
 * - "Load More Stories" adds stories without reloading the page.
 * - Story photos (from the news site) shimmer until they have loaded.
 */
( function () {
	'use strict';

	var results = document.querySelector( '[data-cs-news-results]' );
	var tabs = document.querySelector( '[data-cs-news-tabs]' );
	var search = document.querySelector( '.cs-nsearch' );
	var controller = null;

	/* ----------------------------------------------------------------------
	   Photos: fade in once loaded
	   ---------------------------------------------------------------------- */
	var watchImages = function ( root ) {
		root.querySelectorAll( '.cs-nfeat__media img, .cs-ncard__media img, .cs-nrow__media img' ).forEach( function ( img ) {
			var done = function () {
				img.classList.add( 'is-loaded' );
			};
			if ( img.complete && img.naturalWidth ) {
				done();
			} else {
				img.addEventListener( 'load', done, { once: true } );
				img.addEventListener( 'error', done, { once: true } );
			}
		} );
	};
	document.documentElement.classList.add( 'cs-news-js' );
	watchImages( document );

	/* ----------------------------------------------------------------------
	   Skeleton shown while new stories load
	   ---------------------------------------------------------------------- */
	var line = function ( mod ) {
		return '<span class="cs-skel cs-skel--' + mod + '"></span>';
	};

	var skeleton = function () {
		var card = '<li><div class="cs-ncard"><span class="cs-ncard__media cs-skel"></span><span class="cs-ncard__body">' +
			line( 'meta' ) + line( 'title' ) + line( 'title-short' ) + line( 'text' ) + '</span></div></li>';
		var row = '<li><div class="cs-nrow"><span class="cs-nrow__media cs-skel"></span><span class="cs-nrow__text">' +
			line( 'meta' ) + line( 'title' ) + '</span></div></li>';
		var repeat = function ( html, times ) {
			return new Array( times + 1 ).join( html );
		};

		return '<div class="cs-nskeleton" aria-hidden="true">' +
			'<section class="cs-nfeat"><div class="cs-container cs-nfeat__inner">' +
				'<span class="cs-nfeat__media cs-skel"></span>' +
				'<div class="cs-nfeat__text">' + line( 'pill' ) + line( 'h1' ) + line( 'h1-short' ) + line( 'text' ) + line( 'text-short' ) + line( 'button' ) + '</div>' +
			'</div></section>' +
			'<section class="cs-nlatest"><div class="cs-container">' +
				'<div class="cs-nlatest__head">' + line( 'heading' ) + '</div>' +
				'<ul class="cs-ngrid">' + repeat( card, 6 ) + '</ul>' +
			'</div></section>' +
			'<section class="cs-nmore"><div class="cs-container cs-nmore__inner"><div class="cs-nmore__main">' +
				'<ul class="cs-nlist">' + repeat( row, 4 ) + '</ul>' +
			'</div></div></section>' +
		'</div>';
	};

	/* ----------------------------------------------------------------------
	   Load a filtered view in place
	   ---------------------------------------------------------------------- */
	var markTab = function ( url ) {
		if ( ! tabs ) {
			return;
		}
		var want = new URL( url, window.location.href ).searchParams.get( 'category' ) || '';
		tabs.querySelectorAll( '.cs-ntab' ).forEach( function ( tab ) {
			var slug = new URL( tab.href, window.location.href ).searchParams.get( 'category' ) || '';
			var on = slug === want;
			tab.classList.toggle( 'is-active', on );
			if ( on ) {
				tab.setAttribute( 'aria-current', 'page' );
			} else {
				tab.removeAttribute( 'aria-current' );
			}
		} );
	};

	var load = function ( url, push ) {
		if ( ! results || ! window.fetch || ! window.DOMParser ) {
			window.location.href = url;
			return;
		}

		if ( controller ) {
			controller.abort();
		}
		controller = window.AbortController ? new window.AbortController() : null;

		markTab( url );
		results.setAttribute( 'aria-busy', 'true' );
		results.innerHTML = skeleton();

		// Keep the new stories in view when the page was scrolled down.
		var top = results.getBoundingClientRect().top;
		if ( top < 0 ) {
			window.scrollTo( { top: window.scrollY + top - 140, behavior: 'smooth' } );
		}

		window.fetch( url, { credentials: 'same-origin', signal: controller ? controller.signal : undefined } )
			.then( function ( response ) {
				if ( ! response.ok ) {
					throw new Error( response.status );
				}
				return response.text();
			} )
			.then( function ( html ) {
				var doc = new window.DOMParser().parseFromString( html, 'text/html' );
				var fresh = doc.querySelector( '[data-cs-news-results]' );
				if ( ! fresh ) {
					throw new Error( 'missing' );
				}

				results.innerHTML = fresh.innerHTML;
				results.removeAttribute( 'aria-busy' );
				watchImages( results );
				initForms( results );

				// Tabs carry the current search in their links.
				var freshTabs = doc.querySelector( '[data-cs-news-tabs]' );
				if ( tabs && freshTabs ) {
					tabs.innerHTML = freshTabs.innerHTML;
				}
				if ( search ) {
					var freshSearch = doc.querySelector( '.cs-nsearch' );
					if ( freshSearch ) {
						search.innerHTML = freshSearch.innerHTML;
					}
				}
				if ( doc.title ) {
					document.title = doc.title;
				}
				if ( push ) {
					window.history.pushState( { csNews: true }, '', url );
				}
			} )
			.catch( function ( error ) {
				if ( error && 'AbortError' === error.name ) {
					return;
				}
				window.location.href = url;
			} );
	};

	// Contact Form 7 needs to set up the newsletter form again after a swap.
	var initForms = function ( root ) {
		if ( window.wpcf7 && 'function' === typeof window.wpcf7.init ) {
			root.querySelectorAll( '.wpcf7 > form' ).forEach( function ( form ) {
				window.wpcf7.init( form );
			} );
		}
	};

	var plainClick = function ( event ) {
		return ! ( event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || 1 < event.button );
	};

	// Category tabs and the links inside the results ("All Stories" when empty).
	document.addEventListener( 'click', function ( event ) {
		var link = event.target.closest( '.cs-ntab, .cs-nempty__actions a[href^="' + window.location.origin + '"]' );
		if ( ! link || ! plainClick( event ) ) {
			return;
		}
		event.preventDefault();
		if ( link.href !== window.location.href || link.classList.contains( 'cs-ntab' ) ) {
			load( link.href, true );
		}
	} );

	// Search and sort.
	document.addEventListener( 'submit', function ( event ) {
		var form = event.target;
		if ( ! form.matches( '.cs-nsearch, [data-cs-news-sort]' ) ) {
			return;
		}
		event.preventDefault();
		var url = new URL( form.action, window.location.href );
		new window.FormData( form ).forEach( function ( value, key ) {
			if ( '' !== value && ! ( 'sort' === key && 'newest' === value ) ) {
				url.searchParams.set( key, value );
			}
		} );
		load( url.toString(), true );
	} );

	document.addEventListener( 'change', function ( event ) {
		var form = event.target.closest( '[data-cs-news-sort]' );
		if ( form ) {
			form.requestSubmit ? form.requestSubmit() : form.dispatchEvent( new window.Event( 'submit', { cancelable: true, bubbles: true } ) );
		}
	} );

	window.addEventListener( 'popstate', function () {
		load( window.location.href, false );
	} );

	/* ----------------------------------------------------------------------
	   Load More Stories
	   ---------------------------------------------------------------------- */
	document.addEventListener( 'click', function ( event ) {
		var link = event.target.closest( '[data-cs-news-next]' );
		if ( ! link || ! plainClick( event ) ) {
			return;
		}
		var area = document.querySelector( '[data-cs-news-more]' );
		if ( ! area || ! window.fetch || ! window.DOMParser ) {
			return;
		}

		event.preventDefault();
		if ( area.classList.contains( 'is-loading' ) ) {
			return;
		}
		area.classList.add( 'is-loading' );

		// Skeleton rows under the list while the next stories load.
		var list = area.querySelector( '[data-cs-news-list]' );
		if ( list ) {
			var row = '<li class="cs-nskeleton-row" aria-hidden="true"><div class="cs-nrow"><span class="cs-nrow__media cs-skel"></span><span class="cs-nrow__text">' +
				line( 'meta' ) + line( 'title' ) + '</span></div></li>';
			list.insertAdjacentHTML( 'beforeend', new Array( 4 ).join( row ) );
		}

		var url = link.href;
		var count = area.querySelectorAll( '[data-cs-news-list] > li:not(.cs-nskeleton-row)' ).length;

		window.fetch( url, { credentials: 'same-origin' } )
			.then( function ( response ) {
				if ( ! response.ok ) {
					throw new Error( response.status );
				}
				return response.text();
			} )
			.then( function ( html ) {
				var fresh = new window.DOMParser().parseFromString( html, 'text/html' ).querySelector( '[data-cs-news-more]' );
				if ( ! fresh ) {
					throw new Error( 'missing' );
				}
				area.innerHTML = fresh.innerHTML;
				watchImages( area );
				window.history.replaceState( { csNews: true }, '', url );

				// Focus the first new story for keyboard and screen reader users.
				var added = area.querySelectorAll( '[data-cs-news-list] > li' )[ count ];
				var first = added && added.querySelector( 'a' );
				if ( first ) {
					first.focus( { preventScroll: true } );
				}
			} )
			.catch( function () {
				window.location.href = url;
			} )
			.then( function () {
				area.classList.remove( 'is-loading' );
			} );
	} );
}() );
