/**
 * News page: "Load More Stories" swaps in the longer list without reloading
 * the page (the link still works without JavaScript), and the sort menu
 * applies as soon as it changes.
 */
( function () {
	'use strict';

	var sort = document.querySelector( '[data-cs-news-sort]' );
	if ( sort ) {
		var select = sort.querySelector( 'select' );
		if ( select ) {
			select.addEventListener( 'change', function () {
				sort.submit();
			} );
		}
	}

	document.addEventListener( 'click', function ( event ) {
		var link = event.target.closest( '[data-cs-news-next]' );
		if ( ! link || event.metaKey || event.ctrlKey || event.shiftKey ) {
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

		var url = link.href;
		var count = area.querySelectorAll( '[data-cs-news-list] > li' ).length;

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
				window.history.replaceState( null, '', url );

				// Focus the first new story for keyboard and screen reader users.
				var added = area.querySelectorAll( '[data-cs-news-list] > li' )[ count ];
				if ( added ) {
					var first = added.querySelector( 'a' );
					if ( first ) {
						first.focus( { preventScroll: true } );
					}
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
