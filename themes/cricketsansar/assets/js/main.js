/* Cricket Sansar theme scripts. */
( function () {
	'use strict';

	document.documentElement.classList.add( 'cs-js' );

	var desktop = window.matchMedia( '(min-width: 1025px)' );

	/* ----------------------------------------------------------------------
	   Mega menu (desktop)
	   ---------------------------------------------------------------------- */
	// One white backdrop sits behind every panel. It wipes down on open and
	// grows or shrinks to the next panel's height while the content slides
	// sideways (--cs-mega-height, --cs-mega-reveal and --cs-mega-shift).
	var nav = document.querySelector( '.cs-nav' );
	var megaItems = Array.prototype.slice.call( document.querySelectorAll( '.cs-nav__item--mega' ) );
	var openItem = null;
	var closeTimer;
	var warm = false;

	if ( nav && megaItems.length ) {
		[ 'cs-nav__dropdown', 'cs-nav__scrim' ].forEach( function ( name ) {
			var layer = document.createElement( 'div' );
			layer.className = name;
			layer.setAttribute( 'aria-hidden', 'true' );
			nav.appendChild( layer );
		} );
		nav.classList.add( 'cs-nav--fx' );
	}

	function panelOf( item ) {
		return item.querySelector( '.cs-mega' );
	}

	function setMega( item, open ) {
		var link = item.querySelector( '.cs-nav__link' );
		item.classList.toggle( 'is-open', open );
		if ( link ) {
			link.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		}
	}

	function fitMega() {
		if ( openItem && desktop.matches ) {
			nav.style.setProperty( '--cs-mega-height', panelOf( openItem ).offsetHeight + 'px' );
		}
	}

	// The old panel stays on screen while it fades or is wiped away.
	function leaveMega( item ) {
		var panel = panelOf( item );
		setMega( item, false );
		panel.classList.add( 'is-leaving' );
		clearTimeout( panel.csLeave );
		panel.csLeave = setTimeout( function () {
			panel.classList.remove( 'is-leaving' );
		}, 500 );
	}

	function openMega( item ) {
		if ( ! nav || item === openItem ) {
			return;
		}
		var current = openItem;
		var panel = panelOf( item );
		var shift = current ? Math.sign( megaItems.indexOf( item ) - megaItems.indexOf( current ) ) : 0;

		nav.style.setProperty( '--cs-mega-shift', shift );
		nav.classList.toggle( 'cs-nav--switch', 0 !== shift );
		// Fast hovering: only the panel being left now may fade out. Drop
		// any older ones still on screen so panels never stack up.
		megaItems.forEach( function ( other ) {
			var otherPanel = panelOf( other );
			if ( other !== current && otherPanel.classList.contains( 'is-leaving' ) ) {
				clearTimeout( otherPanel.csLeave );
				otherPanel.classList.remove( 'is-leaving' );
			}
		} );
		if ( current ) {
			leaveMega( current );
		}
		clearTimeout( panel.csLeave );
		panel.classList.remove( 'is-leaving' );
		setMega( item, true );
		openItem = item;
		nav.classList.add( 'is-mega-open' );

		if ( desktop.matches ) {
			// From closed the height jumps and only the wipe animates.
			if ( ! current ) {
				nav.classList.add( 'cs-nav--instant' );
			}
			fitMega();
			if ( ! current ) {
				void nav.offsetHeight;
				nav.classList.remove( 'cs-nav--instant' );
			}
		}
	}

	function closeMega() {
		if ( ! openItem ) {
			return;
		}
		nav.style.setProperty( '--cs-mega-shift', 0 );
		nav.classList.remove( 'cs-nav--switch', 'is-mega-open' );
		leaveMega( openItem );
		openItem = null;
	}

	if ( nav && megaItems.length ) {
		// Load panel images on first approach so heights don't jump later.
		nav.addEventListener( 'pointerenter', function ( event ) {
			if ( warm || 'mouse' !== event.pointerType || ! desktop.matches ) {
				return;
			}
			warm = true;
			nav.querySelectorAll( '.cs-mega img' ).forEach( function ( image ) {
				image.loading = 'eager';
			} );
		} );

		if ( window.ResizeObserver ) {
			var resize = new ResizeObserver( fitMega );
			megaItems.forEach( function ( item ) {
				resize.observe( panelOf( item ) );
			} );
		}

		desktop.addEventListener( 'change', closeMega );

		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key && openItem ) {
				var link = openItem.querySelector( '.cs-nav__link' );
				closeMega();
				link.focus();
			}
		} );
	}

	megaItems.forEach( function ( item ) {
		item.addEventListener( 'pointerenter', function ( event ) {
			if ( 'mouse' !== event.pointerType || ! desktop.matches ) {
				return;
			}
			clearTimeout( closeTimer );
			openMega( item );
		} );

		item.addEventListener( 'pointerleave', function ( event ) {
			if ( 'mouse' !== event.pointerType || ! desktop.matches ) {
				return;
			}
			clearTimeout( closeTimer );
			closeTimer = setTimeout( closeMega, 150 );
		} );

		item.addEventListener( 'focusin', function () {
			clearTimeout( closeTimer );
			openMega( item );
		} );

		item.addEventListener( 'focusout', function ( event ) {
			var next = event.relatedTarget && event.relatedTarget.closest ? event.relatedTarget.closest( '.cs-nav__item--mega' ) : null;
			if ( ! next && item === openItem ) {
				closeMega();
			}
		} );
	} );

	/* ----------------------------------------------------------------------
	   Drawer menu (mobile)
	   ---------------------------------------------------------------------- */
	var drawer = document.getElementById( 'cs-drawer' );
	var lastFocus = null;

	if ( drawer ) {
		var panel = drawer.querySelector( '.cs-drawer__panel' );
		var openButtons = document.querySelectorAll( '[data-cs-drawer-open]' );

		// Submenu views are printed inside their list item; move them up so
		// they slide over the whole panel.
		drawer.querySelectorAll( '.cs-sub' ).forEach( function ( sub ) {
			panel.appendChild( sub );
		} );

		var closeSubs = function () {
			drawer.querySelectorAll( '.cs-sub.is-active' ).forEach( function ( sub ) {
				sub.classList.remove( 'is-active' );
			} );
			drawer.querySelectorAll( '[data-cs-sub]' ).forEach( function ( button ) {
				button.setAttribute( 'aria-expanded', 'false' );
			} );
		};

		var subsTimer;

		var openDrawer = function () {
			clearTimeout( subsTimer );
			lastFocus = document.activeElement;
			drawer.classList.add( 'is-open' );
			document.body.classList.add( 'cs-drawer-open' );
			openButtons.forEach( function ( button ) {
				button.setAttribute( 'aria-expanded', 'true' );
			} );
			var close = drawer.querySelector( '.cs-drawer__main [data-cs-drawer-close]' );
			if ( close ) {
				close.focus();
			}
		};

		var closeDrawer = function () {
			drawer.classList.remove( 'is-open' );
			document.body.classList.remove( 'cs-drawer-open' );
			openButtons.forEach( function ( button ) {
				button.setAttribute( 'aria-expanded', 'false' );
			} );
			// Reset submenus once the drawer has slid away, not during.
			clearTimeout( subsTimer );
			subsTimer = setTimeout( closeSubs, 350 );
			if ( lastFocus ) {
				lastFocus.focus();
			}
		};

		openButtons.forEach( function ( button ) {
			button.addEventListener( 'click', openDrawer );
		} );

		drawer.addEventListener( 'click', function ( event ) {
			var target = event.target;

			if ( target.closest( '[data-cs-drawer-close]' ) ) {
				closeDrawer();
				return;
			}

			var subButton = target.closest( '[data-cs-sub]' );
			if ( subButton ) {
				var sub = document.getElementById( subButton.getAttribute( 'data-cs-sub' ) );
				if ( sub ) {
					sub.classList.add( 'is-active' );
					subButton.setAttribute( 'aria-expanded', 'true' );
					var back = sub.querySelector( '[data-cs-sub-back]' );
					// The view is still off to the right; don't let focus
					// scroll the panel sideways to reach it.
					if ( back ) {
						back.focus( { preventScroll: true } );
					}
				}
				return;
			}

			var backButton = target.closest( '[data-cs-sub-back]' );
			if ( backButton ) {
				var current = backButton.closest( '.cs-sub' );
				var opener = drawer.querySelector( '[data-cs-sub="' + current.id + '"]' );
				closeSubs();
				if ( opener ) {
					opener.focus();
				}
			}
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' !== event.key || ! drawer.classList.contains( 'is-open' ) ) {
				return;
			}
			if ( drawer.querySelector( '.cs-sub.is-active' ) ) {
				drawer.querySelector( '.cs-sub.is-active [data-cs-sub-back]' ).click();
			} else {
				closeDrawer();
			}
		} );

		// Keep keyboard focus inside the open drawer.
		drawer.addEventListener( 'keydown', function ( event ) {
			if ( 'Tab' !== event.key ) {
				return;
			}
			var view = drawer.querySelector( '.cs-sub.is-active' ) || drawer.querySelector( '.cs-drawer__main' );
			var focusable = view.querySelectorAll( 'a[href], button:not([disabled]), input:not([type="hidden"])' );
			if ( ! focusable.length ) {
				return;
			}
			var first = focusable[ 0 ];
			var last = focusable[ focusable.length - 1 ];
			if ( event.shiftKey && document.activeElement === first ) {
				event.preventDefault();
				last.focus();
			} else if ( ! event.shiftKey && document.activeElement === last ) {
				event.preventDefault();
				first.focus();
			}
		} );

		desktop.addEventListener( 'change', function ( event ) {
			if ( event.matches && drawer.classList.contains( 'is-open' ) ) {
				closeDrawer();
			}
		} );
	}

	/* ----------------------------------------------------------------------
	   Mobile search icon focuses the search field below the logo
	   ---------------------------------------------------------------------- */
	document.querySelectorAll( '[data-cs-focus-search]' ).forEach( function ( button ) {
		button.addEventListener( 'click', function () {
			var input = document.getElementById( button.getAttribute( 'data-cs-focus-search' ) );
			if ( input ) {
				input.focus();
			}
		} );
	} );

	/* ----------------------------------------------------------------------
	   Product carousels: arrows glide one card (the last used arrow is red),
	   mouse drag on desktop, the progress line follows every frame, and
	   optional slow autoplay (data-cs-autoplay="4000" on the carousel).
	   ---------------------------------------------------------------------- */
	document.querySelectorAll( '[data-cs-carousel]' ).forEach( function ( carousel ) {
		var track = carousel.querySelector( '[data-cs-carousel-track]' );
		var prev = carousel.querySelector( '[data-cs-carousel-prev]' );
		var next = carousel.querySelector( '[data-cs-carousel-next]' );
		var thumb = carousel.querySelector( '[data-cs-carousel-thumb]' );
		var reduce = window.matchMedia ? window.matchMedia( '(prefers-reduced-motion: reduce)' ) : { matches: false };
		var delay = parseInt( carousel.getAttribute( 'data-cs-autoplay' ), 10 ) || 0;

		if ( ! track ) {
			return;
		}

		var maxScroll = function () {
			return Math.max( 0, track.scrollWidth - track.clientWidth );
		};

		var step = function () {
			var card = track.firstElementChild;
			if ( ! card ) {
				return track.clientWidth;
			}
			var gap = parseFloat( window.getComputedStyle( track ).columnGap ) || 0;
			return card.getBoundingClientRect().width + gap;
		};

		var update = function () {
			var max = maxScroll();
			var pos = track.scrollLeft;
			if ( prev ) {
				prev.disabled = pos <= 1;
			}
			if ( next ) {
				next.disabled = pos >= max - 1;
			}
			if ( thumb ) {
				var visible = track.scrollWidth ? track.clientWidth / track.scrollWidth : 1;
				thumb.style.width = ( visible * 100 ) + '%';
				thumb.style.transform = 'translateX(' + ( max > 0 ? ( pos / max ) * ( ( 1 / visible ) - 1 ) * 100 : 0 ) + '%)';
				thumb.hidden = max <= 1;
			}
		};

		// Keep the progress line in step with the cards (one update per frame).
		var ticking = false;
		track.addEventListener( 'scroll', function () {
			if ( ! ticking ) {
				ticking = true;
				window.requestAnimationFrame( function () {
					ticking = false;
					update();
				} );
			}
		}, { passive: true } );
		window.addEventListener( 'resize', update );

		/* Smooth glide (slower and softer than the browser's own smooth scroll). */
		var frame = null;
		var stopGlide = function () {
			if ( frame ) {
				window.cancelAnimationFrame( frame );
				frame = null;
			}
			track.classList.remove( 'is-animating' );
		};
		var glide = function ( target, duration ) {
			var start = track.scrollLeft;
			var distance = Math.max( 0, Math.min( maxScroll(), target ) ) - start;
			var began = null;

			stopGlide();
			if ( reduce.matches || Math.abs( distance ) < 1 ) {
				track.scrollLeft = start + distance;
				return;
			}

			track.classList.add( 'is-animating' );
			var tick = function ( now ) {
				began = began || now;
				var p = Math.min( 1, ( now - began ) / duration );
				var eased = p < 0.5 ? 4 * p * p * p : 1 - Math.pow( -2 * p + 2, 3 ) / 2;
				track.scrollLeft = start + distance * eased;
				if ( p < 1 ) {
					frame = window.requestAnimationFrame( tick );
				} else {
					frame = null;
					track.classList.remove( 'is-animating' );
				}
			};
			frame = window.requestAnimationFrame( tick );
		};

		var nearest = function () {
			var size = step();
			return Math.round( track.scrollLeft / size ) * size;
		};

		/* Arrows: the arrow you used last stays red (none at the start). */
		var setActive = function ( button ) {
			[ prev, next ].forEach( function ( arrow ) {
				if ( arrow ) {
					arrow.classList.toggle( 'is-active', arrow === button );
				}
			} );
		};

		if ( prev ) {
			prev.addEventListener( 'click', function () {
				setActive( prev );
				glide( nearest() - step(), 900 );
				restart();
			} );
		}
		if ( next ) {
			next.addEventListener( 'click', function () {
				setActive( next );
				glide( nearest() + step(), 900 );
				restart();
			} );
		}

		/* Mouse drag on desktop: the cards follow the pointer 1:1, then settle
		   on the nearest card. A drag does not open the product. */
		var drag = null;
		var blockClick = false;

		track.addEventListener( 'pointerdown', function ( event ) {
			if ( 'mouse' !== event.pointerType || 0 !== event.button ) {
				return;
			}
			stopGlide();
			drag = { x: event.clientX, left: track.scrollLeft, id: event.pointerId, moved: false };
		} );

		track.addEventListener( 'pointermove', function ( event ) {
			if ( ! drag || event.pointerId !== drag.id ) {
				return;
			}
			var dx = event.clientX - drag.x;
			if ( ! drag.moved && Math.abs( dx ) > 5 ) {
				drag.moved = true;
				track.classList.add( 'is-dragging' );
				track.setPointerCapture( drag.id );
			}
			if ( drag.moved ) {
				event.preventDefault();
				track.scrollLeft = drag.left - dx;
			}
		} );

		var endDrag = function () {
			if ( ! drag ) {
				return;
			}
			if ( drag.moved ) {
				blockClick = true;
				track.classList.remove( 'is-dragging' );
				glide( nearest(), 450 );
			}
			drag = null;
		};
		track.addEventListener( 'pointerup', endDrag );
		track.addEventListener( 'pointercancel', endDrag );
		track.addEventListener( 'lostpointercapture', endDrag );

		track.addEventListener( 'click', function ( event ) {
			if ( blockClick ) {
				event.preventDefault();
				event.stopPropagation();
				blockClick = false;
			}
		}, true );

		track.addEventListener( 'dragstart', function ( event ) {
			event.preventDefault();
		} );

		/* Slow autoplay: one card every few seconds, back to the start at the
		   end. Pauses on hover, focus, touch and drag, off screen and in a
		   hidden tab, and never runs with reduced motion. */
		var timer = null;
		var hovered = false;
		var focused = false;
		var visible = false;

		function restart() {
			window.clearTimeout( timer );
			if ( ! delay || reduce.matches || hovered || focused || drag || ! visible || document.hidden || maxScroll() <= 1 ) {
				return;
			}
			timer = window.setTimeout( function () {
				if ( track.scrollLeft >= maxScroll() - 2 ) {
					glide( 0, 1400 );
				} else {
					glide( nearest() + step(), 900 );
				}
				restart();
			}, delay );
		}

		if ( delay ) {
			carousel.addEventListener( 'mouseenter', function () {
				hovered = true;
				restart();
			} );
			carousel.addEventListener( 'mouseleave', function () {
				hovered = false;
				restart();
			} );
			carousel.addEventListener( 'focusin', function () {
				focused = true;
				restart();
			} );
			carousel.addEventListener( 'focusout', function ( event ) {
				if ( ! carousel.contains( event.relatedTarget ) ) {
					focused = false;
					restart();
				}
			} );
			// A swipe on a touch screen pauses it for one more round.
			track.addEventListener( 'touchstart', function () {
				stopGlide();
				restart();
			}, { passive: true } );
			document.addEventListener( 'visibilitychange', restart );

			if ( 'IntersectionObserver' in window ) {
				new IntersectionObserver( function ( entries ) {
					visible = entries[ 0 ].isIntersecting;
					restart();
				}, { threshold: 0.3 } ).observe( carousel );
			} else {
				visible = true;
				restart();
			}
		}

		update();
	} );

	/* ----------------------------------------------------------------------
	   Smooth accordions (How it works): <details> steps glide open and shut
	   and only one is open at a time. Without this script the native
	   <details name> behaviour still works.
	   ---------------------------------------------------------------------- */
	document.querySelectorAll( '[data-cs-accordion]' ).forEach( function ( group ) {
		var items = Array.prototype.slice.call( group.querySelectorAll( 'details' ) );
		var reduce = window.matchMedia ? window.matchMedia( '(prefers-reduced-motion: reduce)' ) : { matches: false };
		var DURATION = 450;
		var EASE = 'cubic-bezier(0.22, 1, 0.36, 1)';

		if ( ! items.length || ! items[ 0 ].animate ) {
			return;
		}

		// The script keeps one step open, so drop the native exclusive group
		// (it would snap the other step shut without animation).
		items.forEach( function ( item ) {
			item.removeAttribute( 'name' );
		} );

		var heightOf = function ( item, open ) {
			var was = item.open;
			var style = item.style.height;
			item.style.height = '';
			item.open = open;
			var height = item.getBoundingClientRect().height;
			item.open = was;
			item.style.height = style;
			return height;
		};

		var run = function ( item, open ) {
			var body = item.querySelector( '.cs-match__body, .cs-pdp-detail__body' );
			var from = item.getBoundingClientRect().height;

			if ( item.csAnimation ) {
				item.csAnimation.cancel();
			}
			if ( item.csFade ) {
				item.csFade.cancel();
			}

			var to = heightOf( item, open );
			item.classList.toggle( 'is-closing', ! open );
			item.open = true;
			item.style.overflow = 'hidden';

			if ( reduce.matches ) {
				item.open = open;
				item.style.overflow = '';
				item.classList.remove( 'is-closing' );
				return;
			}

			item.csAnimation = item.animate( { height: [ from + 'px', to + 'px' ] }, { duration: DURATION, easing: EASE } );
			if ( body ) {
				item.csFade = body.animate(
					open ? { opacity: [ 0, 1 ], transform: [ 'translateY(-8px)', 'none' ] } : { opacity: [ 1, 0 ] },
					{ duration: open ? DURATION : DURATION * 0.6, easing: EASE, fill: 'both' }
				);
			}

			item.csAnimation.onfinish = function () {
				item.open = open;
				item.style.overflow = '';
				item.classList.remove( 'is-closing' );
				item.csAnimation = null;
				if ( item.csFade ) {
					item.csFade.cancel();
					item.csFade = null;
				}
			};
		};

		items.forEach( function ( item ) {
			var summary = item.querySelector( 'summary' );
			if ( ! summary ) {
				return;
			}
			summary.addEventListener( 'click', function ( event ) {
				event.preventDefault();
				var opening = ! item.open || item.classList.contains( 'is-closing' );
				if ( opening ) {
					items.forEach( function ( other ) {
						if ( other !== item && other.open && ! other.classList.contains( 'is-closing' ) ) {
							run( other, false );
						}
					} );
				}
				run( item, opening );
			} );
		} );
	} );

	/* ----------------------------------------------------------------------
	   Matchday kit: hovering a photo dot lifts its list row and the other way
	   round (as on cricketershop.com). Dots and rows are links to the product.
	   ---------------------------------------------------------------------- */
	document.querySelectorAll( '[data-cs-kit]' ).forEach( function ( kit ) {
		var set = function ( number, on ) {
			kit.querySelectorAll( '[data-cs-kit-dot="' + number + '"], [data-cs-kit-row="' + number + '"]' ).forEach( function ( el ) {
				el.classList.toggle( 'is-active', on );
			} );
		};

		kit.querySelectorAll( '[data-cs-kit-dot], [data-cs-kit-row]' ).forEach( function ( el ) {
			var number = el.getAttribute( 'data-cs-kit-dot' ) || el.getAttribute( 'data-cs-kit-row' );
			el.addEventListener( 'mouseenter', function () {
				set( number, true );
			} );
			el.addEventListener( 'mouseleave', function () {
				set( number, false );
			} );
			el.addEventListener( 'focus', function () {
				set( number, true );
			} );
			el.addEventListener( 'blur', function () {
				set( number, false );
			} );
		} );
	} );

	/* ----------------------------------------------------------------------
	   Swipe rows with dots: the active dot follows the scroll position
	   ---------------------------------------------------------------------- */
	document.querySelectorAll( '[data-cs-dots-scope]' ).forEach( function ( scope ) {
		var track = scope.querySelector( '[data-cs-dots-track]' );
		var dots = scope.querySelectorAll( '[data-cs-dots] > *' );
		if ( ! track || ! dots.length ) {
			return;
		}

		var update = function () {
			var max = track.scrollWidth - track.clientWidth;
			var index = max > 0 ? Math.round( ( track.scrollLeft / max ) * ( dots.length - 1 ) ) : 0;
			dots.forEach( function ( dot, i ) {
				dot.classList.toggle( 'is-active', i === index );
			} );
		};

		track.addEventListener( 'scroll', update, { passive: true } );
	} );

	/* ----------------------------------------------------------------------
	   Collection tabs: the "Jump to" chips filter the directory to one
	   collection; "All" shows every card again. Works from #cs-col-slug links.
	   ---------------------------------------------------------------------- */
	document.querySelectorAll( '[data-cs-tabs]' ).forEach( function ( list ) {
		var panel = document.getElementById( list.getAttribute( 'data-cs-tabs' ) );
		var tabs = list.querySelectorAll( '[data-cs-tab]' );
		if ( ! panel || ! tabs.length ) {
			return;
		}
		var cards = panel.querySelectorAll( '[data-cs-col]' );

		var select = function ( slug, scroll ) {
			var found = 'all' === slug;
			cards.forEach( function ( card ) {
				if ( card.getAttribute( 'data-cs-col' ) === slug ) {
					found = true;
				}
			} );
			if ( ! found ) {
				slug = 'all';
			}

			tabs.forEach( function ( tab ) {
				var on = tab.getAttribute( 'data-cs-tab' ) === slug;
				tab.classList.toggle( 'is-active', on );
				if ( on ) {
					tab.setAttribute( 'aria-current', 'true' );
				} else {
					tab.removeAttribute( 'aria-current' );
				}
			} );

			cards.forEach( function ( card ) {
				card.hidden = 'all' !== slug && card.getAttribute( 'data-cs-col' ) !== slug;
			} );
			panel.classList.toggle( 'is-filtered', 'all' !== slug );

			if ( scroll ) {
				panel.scrollIntoView( { behavior: 'smooth', block: 'start' } );
			}
		};

		tabs.forEach( function ( tab ) {
			tab.addEventListener( 'click', function ( event ) {
				var slug = tab.getAttribute( 'data-cs-tab' );
				event.preventDefault();
				select( slug, true );
				if ( window.history && window.history.replaceState ) {
					window.history.replaceState( null, '', 'all' === slug ? window.location.pathname + window.location.search : '#cs-col-' + slug );
				}
			} );
		} );

		// Open the tab named in the address, for example #cs-col-bats.
		var match = window.location.hash.match( /^#cs-col-(.+)$/ );
		if ( match ) {
			select( decodeURIComponent( match[ 1 ] ), false );
		}
	} );

	/* ----------------------------------------------------------------------
	   Footer link groups (accordion on small screens)
	   ---------------------------------------------------------------------- */
	document.querySelectorAll( '.cs-footer__toggle' ).forEach( function ( button ) {
		button.addEventListener( 'click', function () {
			var open = 'true' !== button.getAttribute( 'aria-expanded' );
			button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			button.closest( '.cs-footer__col' ).classList.toggle( 'is-open', open );
		} );
	} );
	/* ----------------------------------------------------------------------
	   Live search: products, categories and blog posts under the search bar
	   (endpoint in inc/search.php).
	   ---------------------------------------------------------------------- */
	( function () {
		var config = window.csSearch;
		if ( ! config || ! window.fetch ) {
			return;
		}
		var t = config.i18n;
		var cache = {};

		function el( tag, className, text ) {
			var node = document.createElement( tag );
			if ( className ) {
				node.className = className;
			}
			if ( text ) {
				node.textContent = text;
			}
			return node;
		}

		// Title with the searched words wrapped in <mark>.
		function highlight( text, query ) {
			var frag = document.createDocumentFragment();
			var words = query.trim().split( /\s+/ ).filter( Boolean ).map( function ( w ) {
				return w.replace( /[.*+?^${}()|[\]\\]/g, '\\$&' );
			} );
			if ( ! words.length ) {
				frag.appendChild( document.createTextNode( text ) );
				return frag;
			}
			var re = new RegExp( '(' + words.join( '|' ) + ')', 'ig' );
			text.split( re ).forEach( function ( part, i ) {
				if ( part ) {
					frag.appendChild( i % 2 ? el( 'mark', '', part ) : document.createTextNode( part ) );
				}
			} );
			return frag;
		}

		function format( template, value ) {
			return template.replace( '%s', value );
		}

		document.querySelectorAll( '.cs-search' ).forEach( function ( form, formIndex ) {
			var input = form.querySelector( '.cs-search__input' );
			if ( ! input ) {
				return;
			}

			var panelId = ( input.id || 'cs-search-' + formIndex ) + '-results';
			var panel = el( 'div', 'cs-ls' );
			panel.id = panelId;
			panel.hidden = true;
			panel.setAttribute( 'role', 'listbox' );
			panel.setAttribute( 'aria-label', input.getAttribute( 'placeholder' ) || '' );
			form.appendChild( panel );

			input.setAttribute( 'role', 'combobox' );
			input.setAttribute( 'aria-autocomplete', 'list' );
			input.setAttribute( 'aria-expanded', 'false' );
			input.setAttribute( 'aria-controls', panelId );
			input.setAttribute( 'autocomplete', 'off' );

			var timer = null;
			var controller = null;
			var active = -1;

			function options() {
				return Array.prototype.slice.call( panel.querySelectorAll( '[role="option"]' ) );
			}

			function open() {
				panel.hidden = false;
				form.classList.add( 'is-searching' );
				input.setAttribute( 'aria-expanded', 'true' );
			}

			function close() {
				panel.hidden = true;
				form.classList.remove( 'is-searching' );
				input.setAttribute( 'aria-expanded', 'false' );
				input.removeAttribute( 'aria-activedescendant' );
				active = -1;
			}

			function setActive( index ) {
				var items = options();
				items.forEach( function ( item ) {
					item.classList.remove( 'is-active' );
					item.setAttribute( 'aria-selected', 'false' );
				} );
				active = items.length ? ( index + items.length ) % items.length : -1;
				if ( active > -1 ) {
					items[ active ].classList.add( 'is-active' );
					items[ active ].setAttribute( 'aria-selected', 'true' );
					input.setAttribute( 'aria-activedescendant', items[ active ].id );
					items[ active ].scrollIntoView( { block: 'nearest' } );
				}
			}

			function option( href, className ) {
				var link = el( 'a', 'cs-ls__item ' + ( className || '' ) );
				link.href = href;
				link.id = panelId + '-o' + panel.querySelectorAll( '[role="option"]' ).length;
				link.setAttribute( 'role', 'option' );
				link.setAttribute( 'aria-selected', 'false' );
				link.tabIndex = -1;
				return link;
			}

			function section( title, count ) {
				var box = el( 'div', 'cs-ls__section' );
				var head = el( 'p', 'cs-ls__head', title );
				if ( count ) {
					head.appendChild( el( 'span', 'cs-ls__total', format( t.results, count ) ) );
				}
				box.appendChild( head );
				panel.appendChild( box );
				return box;
			}

			function render( data ) {
				panel.textContent = '';
				active = -1;
				var query = data.query;

				if ( ! data.products.length && ! data.categories.length && ! data.posts.length ) {
					var empty = el( 'div', 'cs-ls__empty' );
					empty.appendChild( el( 'p', 'cs-ls__empty-title', format( t.none, query ) ) );
					empty.appendChild( el( 'p', 'cs-ls__empty-text', t.noneHint ) );
					panel.appendChild( empty );
					open();
					return;
				}

				if ( data.products.length ) {
					var products = section( t.products, data.counts.products );
					data.products.forEach( function ( item ) {
						var link = option( item.url, 'cs-ls__product' );
						var img = el( 'img', 'cs-ls__img' );
						img.src = item.image;
						img.alt = '';
						img.width = 56;
						img.height = 56;
						img.loading = 'lazy';
						link.appendChild( img );
						var body = el( 'span', 'cs-ls__body' );
						if ( item.category ) {
							body.appendChild( el( 'span', 'cs-ls__cat', item.category ) );
						}
						var name = el( 'span', 'cs-ls__title' );
						name.appendChild( highlight( item.title, query ) );
						body.appendChild( name );
						var meta = el( 'span', 'cs-ls__meta' );
						if ( item.price ) {
							meta.appendChild( el( 'span', 'cs-ls__price', item.price ) );
						}
						if ( item.was ) {
							meta.appendChild( el( 'del', 'cs-ls__was', item.was ) );
						}
						meta.appendChild( el( 'span', 'cs-ls__stock' + ( item.inStock ? '' : ' is-out' ), item.inStock ? t.inStock : t.outOfStock ) );
						body.appendChild( meta );
						link.appendChild( body );
						products.appendChild( link );
					} );
					var allProducts = option( data.links.products, 'cs-ls__all' );
					allProducts.textContent = format( t.allProducts, data.counts.products );
					products.appendChild( allProducts );
				}

				if ( data.categories.length ) {
					var cats = section( t.categories );
					var chips = el( 'div', 'cs-ls__chips' );
					data.categories.forEach( function ( item ) {
						var chip = option( item.url, 'cs-ls__chip' );
						var label = el( 'span', 'cs-ls__chip-name' );
						label.appendChild( highlight( item.title, query ) );
						chip.appendChild( label );
						if ( item.parent ) {
							chip.appendChild( el( 'span', 'cs-ls__chip-parent', item.parent ) );
						}
						chip.appendChild( el( 'span', 'cs-ls__chip-count', String( item.count ) ) );
						chips.appendChild( chip );
					} );
					cats.appendChild( chips );
				}

				if ( data.posts.length ) {
					var posts = section( t.posts, data.counts.posts );
					data.posts.forEach( function ( item ) {
						var link = option( item.url, 'cs-ls__post' );
						var thumb = el( 'span', 'cs-ls__thumb' );
						if ( item.image ) {
							var pic = el( 'img' );
							pic.src = item.image;
							pic.alt = '';
							pic.loading = 'lazy';
							thumb.appendChild( pic );
						}
						link.appendChild( thumb );
						var body = el( 'span', 'cs-ls__body' );
						var name = el( 'span', 'cs-ls__title' );
						name.appendChild( highlight( item.title, query ) );
						body.appendChild( name );
						body.appendChild( el( 'span', 'cs-ls__date', item.date ) );
						link.appendChild( body );
						posts.appendChild( link );
					} );
					if ( data.counts.posts > data.posts.length ) {
						var allPosts = option( data.links.posts, 'cs-ls__all' );
						allPosts.textContent = format( t.allPosts, data.counts.posts );
						posts.appendChild( allPosts );
					}
				}

				open();
			}

			function search( query ) {
				if ( cache[ query ] ) {
					render( cache[ query ] );
					return;
				}
				if ( controller ) {
					controller.abort();
				}
				controller = window.AbortController ? new AbortController() : null;
				form.classList.add( 'is-loading' );
				fetch( config.endpoint + ( config.endpoint.indexOf( '?' ) > -1 ? '&' : '?' ) + 'q=' + encodeURIComponent( query ), {
					credentials: 'same-origin',
					signal: controller ? controller.signal : undefined
				} ).then( function ( response ) {
					if ( ! response.ok ) {
						throw new Error( 'HTTP ' + response.status );
					}
					return response.json();
				} ).then( function ( data ) {
					cache[ query ] = data;
					form.classList.remove( 'is-loading' );
					if ( input.value.trim() === query ) {
						render( data );
					}
				} ).catch( function ( error ) {
					if ( ! error || 'AbortError' !== error.name ) {
						form.classList.remove( 'is-loading' );
					}
				} );
			}

			input.addEventListener( 'input', function () {
				var query = input.value.trim();
				window.clearTimeout( timer );
				if ( query.length < 2 ) {
					close();
					return;
				}
				timer = window.setTimeout( function () {
					search( query );
				}, 200 );
			} );

			input.addEventListener( 'focus', function () {
				if ( input.value.trim().length >= 2 && panel.childNodes.length ) {
					open();
				}
			} );

			input.addEventListener( 'keydown', function ( event ) {
				if ( 'ArrowDown' === event.key || 'ArrowUp' === event.key ) {
					if ( panel.hidden ) {
						return;
					}
					event.preventDefault();
					setActive( active + ( 'ArrowDown' === event.key ? 1 : -1 ) );
				} else if ( 'Enter' === event.key && active > -1 && ! panel.hidden ) {
					event.preventDefault();
					window.location.href = options()[ active ].href;
				} else if ( 'Escape' === event.key && ! panel.hidden ) {
					event.preventDefault();
					close();
				}
			} );

			// Close when focus or a click leaves the search.
			form.addEventListener( 'focusout', function ( event ) {
				if ( ! form.contains( event.relatedTarget ) ) {
					window.setTimeout( function () {
						if ( ! form.contains( document.activeElement ) ) {
							close();
						}
					}, 150 );
				}
			} );
			document.addEventListener( 'click', function ( event ) {
				if ( ! form.contains( event.target ) ) {
					close();
				}
			} );

			// Keep the highlight on the item under the mouse.
			panel.addEventListener( 'mousemove', function ( event ) {
				var item = event.target.closest( '[role="option"]' );
				if ( item ) {
					var index = options().indexOf( item );
					if ( index !== active ) {
						setActive( index );
					}
				}
			} );
		} );
	}() );

	/* ----------------------------------------------------------------------
	   Scroll reveal: sections fade up 40px, cards fade up 32px (carousel
	   cards grow from 96%) one after another, 120ms apart. Start states are
	   in style.css (Motion) and only apply when <html> has .cs-anim.
	   ---------------------------------------------------------------------- */
	( function () {
		var root = document.documentElement;
		if ( ! root.classList.contains( 'cs-anim' ) || ! ( 'IntersectionObserver' in window ) ) {
			return;
		}

		// Keep in sync with the Motion selectors in style.css.
		var SECTIONS = '.cs-site-main > :not(:first-child):not(.cs-hero):not(.cs-chero):not(.cs-bhero):not(.cs-cintro):not(script):not(style)';
		var ITEMS = '.cs-card, .cs-gear__big, .cs-gear__card, .cs-range__card, .cs-make__card, .cs-fans__photo, .cs-stories__lead, .cs-stories__item, .cs-dir__card, .cs-bcats__card, .cs-trust__item, .cs-cta, .cs-sresult';
		var STAGGER = 120;
		var MAX_STEPS = 7;

		function settle( el ) {
			el.classList.remove( 'is-revealing', 'is-revealing--item' );
			el.style.removeProperty( '--cs-delay' );
		}

		function reveal( el, delay, isItem ) {
			el.style.setProperty( '--cs-delay', delay + 'ms' );
			el.classList.add( isItem ? 'is-revealing--item' : 'is-revealing' );
			// Next frame, so the transition starts from the hidden state.
			window.requestAnimationFrame( function () {
				el.classList.add( 'is-in' );
			} );
			window.setTimeout( function () {
				settle( el );
			}, delay + ( isItem ? 1400 : 1300 ) );
		}

		var observer = new IntersectionObserver( function ( entries ) {
			var batch = entries.filter( function ( entry ) {
				return entry.isIntersecting;
			} ).map( function ( entry ) {
				return entry.target;
			} );

			// Reveal in page order; cards that arrive together are staggered.
			batch.sort( function ( a, b ) {
				return a.compareDocumentPosition( b ) & Node.DOCUMENT_POSITION_FOLLOWING ? -1 : 1;
			} );

			var step = 0;
			batch.forEach( function ( el ) {
				observer.unobserve( el );
				var isItem = el.matches( ITEMS );
				reveal( el, isItem ? Math.min( step++, MAX_STEPS ) * STAGGER : 0, isItem );
			} );
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0 } );

		function watch( scope ) {
			var list = [];
			if ( scope.matches && ( scope.matches( SECTIONS ) || scope.matches( ITEMS ) ) ) {
				list.push( scope );
			}
			if ( scope.querySelectorAll ) {
				list = list.concat( Array.prototype.slice.call( scope.querySelectorAll( SECTIONS + ', ' + ITEMS ) ) );
			}
			list.forEach( function ( el ) {
				if ( ! el.classList.contains( 'is-in' ) && ! el.closest( '.cs-header, .cs-drawer, .cs-ls' ) ) {
					observer.observe( el );
				}
			} );
		}

		watch( document );

		// Cards added later (catalog filters, Load More, carousels) reveal too.
		var main = document.querySelector( '.cs-site-main' );
		if ( main && 'MutationObserver' in window ) {
			new MutationObserver( function ( mutations ) {
				mutations.forEach( function ( mutation ) {
					mutation.addedNodes.forEach( function ( node ) {
						if ( 1 === node.nodeType ) {
							watch( node );
						}
					} );
				} );
			} ).observe( main, { childList: true, subtree: true } );
		}

		root.classList.add( 'cs-anim-ready' );
	}() );

	/* ----------------------------------------------------------------------
	   Cart drawer: opens from the cart icon and after every add to cart.
	   Lines are changed in place (inc/cart-drawer.php).
	   ---------------------------------------------------------------------- */
	( function () {
		var drawer = document.getElementById( 'cs-cdrawer' );
		var settings = window.csCart;
		if ( ! drawer || ! settings || ! window.fetch ) {
			return;
		}

		var panel = drawer.querySelector( '.cs-cdrawer__panel' );
		var added = drawer.querySelector( '[data-cs-cdrawer-added]' );
		var errorBox = drawer.querySelector( '[data-cs-cdrawer-errors]' );
		var countEl = drawer.querySelector( '[data-cs-cdrawer-count]' );
		var lastFocus = null;
		var busy = false;

		function isOpen() {
			return drawer.classList.contains( 'is-open' );
		}

		function open( justAdded ) {
			// The mobile menu may be open (it has a cart icon too).
			var menu = document.getElementById( 'cs-drawer' );
			if ( menu && menu.classList.contains( 'is-open' ) ) {
				var menuClose = menu.querySelector( '[data-cs-drawer-close]' );
				if ( menuClose ) {
					menuClose.click();
				}
			}
			added.hidden = ! justAdded;
			if ( ! isOpen() ) {
				lastFocus = document.activeElement;
			}
			drawer.classList.add( 'is-open' );
			document.body.classList.add( 'cs-drawer-open' );
			window.setTimeout( function () {
				var close = drawer.querySelector( '.cs-cdrawer__close' );
				if ( close ) {
					close.focus( { preventScroll: true } );
				}
			}, 50 );
		}

		function close() {
			drawer.classList.remove( 'is-open' );
			document.body.classList.remove( 'cs-drawer-open' );
			if ( lastFocus && lastFocus.focus ) {
				lastFocus.focus( { preventScroll: true } );
			}
		}

		function showErrors( errors ) {
			errorBox.textContent = '';
			( errors || [] ).forEach( function ( text ) {
				var p = document.createElement( 'p' );
				p.textContent = text;
				errorBox.appendChild( p );
			} );
			errorBox.hidden = ! errors || ! errors.length;
		}

		function setCount( count ) {
			countEl.textContent = count;
			document.querySelectorAll( '.cs-cart-count' ).forEach( function ( badge ) {
				badge.textContent = count;
				badge.setAttribute( 'data-count', count );
			} );
		}

		function linesNow() {
			var lines = {};
			drawer.querySelectorAll( '.cs-cdrawer__item' ).forEach( function ( item ) {
				lines[ item.getAttribute( 'data-key' ) ] = Number( item.getAttribute( 'data-qty' ) );
			} );
			return lines;
		}

		// Swap in the new drawer and mark lines that are new or grew.
		function render( data, before ) {
			var inner = drawer.querySelector( '[data-cs-cdrawer-inner]' );
			var holder = document.createElement( 'div' );
			holder.innerHTML = data.html;
			var fresh = holder.firstElementChild;
			if ( inner && fresh ) {
				inner.replaceWith( fresh );
			}
			if ( before ) {
				fresh.querySelectorAll( '.cs-cdrawer__item' ).forEach( function ( item ) {
					var key = item.getAttribute( 'data-key' );
					if ( ! ( key in before ) || Number( item.getAttribute( 'data-qty' ) ) > before[ key ] ) {
						item.classList.add( 'is-new' );
					}
				} );
			}
			if ( data.nonce ) {
				settings.nonce = data.nonce;
			}
			setCount( data.count );
			showErrors( data.errors );
		}

		function post( url, body ) {
			return fetch( url, {
				method: 'POST',
				credentials: 'same-origin',
				body: body,
			} ).then( function ( response ) {
				if ( ! response.ok ) {
					throw new Error( response.status );
				}
				return response.json();
			} );
		}

		// Add to cart, then open the drawer.
		function add( body, done ) {
			var before = linesNow();
			post( settings.add, body )
				.then( function ( data ) {
					render( data, before );
					open( data.ok );
				} )
				.catch( function () {
					showErrors( [ settings.error ] );
					open( false );
				} )
				.then( done, done );
		}

		function changeQty( item, qty ) {
			if ( busy ) {
				return;
			}
			busy = true;
			item.classList.add( 'is-busy' );
			var body = new FormData();
			body.append( 'key', item.getAttribute( 'data-key' ) );
			body.append( 'qty', qty );
			body.append( 'nonce', settings.nonce );

			var finish = function () {
				busy = false;
				item.classList.remove( 'is-busy' );
			};

			if ( 0 === qty ) {
				item.classList.add( 'is-leaving' );
			}
			post( settings.qty, body )
				.then( function ( data ) {
					render( data );
				} )
				.catch( function () {
					item.classList.remove( 'is-leaving' );
					showErrors( [ settings.error ] );
				} )
				.then( finish, finish );
		}

		// Cart icons open the drawer instead of going to the cart page.
		document.addEventListener( 'click', function ( event ) {
			var link = event.target.closest( 'a.cs-cart' );
			if ( ! link || event.metaKey || event.ctrlKey || event.shiftKey || 1 < event.button ) {
				return;
			}
			event.preventDefault();
			open( false );
		} );

		// "+" on product cards and "Add" under "Goes well with".
		document.addEventListener( 'click', function ( event ) {
			var button = event.target.closest( '[data-cs-cart-add]' );
			if ( ! button ) {
				return;
			}
			event.preventDefault();
			if ( button.classList.contains( 'loading' ) ) {
				return;
			}
			button.classList.add( 'loading' );
			var body = new FormData();
			body.append( 'add-to-cart', button.getAttribute( 'data-cs-cart-add' ) );
			body.append( 'quantity', button.getAttribute( 'data-quantity' ) || 1 );
			add( body, function () {
				button.classList.remove( 'loading' );
			} );
		} );

		// Product page forms. Buy It Now still goes to checkout.
		document.addEventListener( 'submit', function ( event ) {
			var form = event.target;
			if ( event.defaultPrevented || ! form.matches( 'form[data-cs-pdp], form.cart' ) || ! form.querySelector( '[name="add-to-cart"]' ) ) {
				return;
			}
			var submitter = event.submitter;
			if ( submitter && 'cs_buy_now' === submitter.name ) {
				return;
			}
			event.preventDefault();
			var body = new FormData( form );
			if ( submitter && submitter.name ) {
				body.append( submitter.name, submitter.value );
			}
			add( body, function () {
				form.querySelectorAll( 'button[type="submit"]' ).forEach( function ( button ) {
					button.classList.remove( 'is-loading' );
				} );
			} );
		} );

		// Inside the drawer: close, quantity and remove.
		drawer.addEventListener( 'click', function ( event ) {
			if ( event.target.closest( '[data-cs-cdrawer-close]' ) ) {
				close();
				return;
			}
			var qtyButton = event.target.closest( '[data-cs-cart-qty]' );
			if ( qtyButton ) {
				changeQty( qtyButton.closest( '.cs-cdrawer__item' ), Number( qtyButton.getAttribute( 'data-cs-cart-qty' ) ) );
			}
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key && isOpen() ) {
				close();
			}
		} );

		// Keep keyboard focus inside the open drawer.
		panel.addEventListener( 'keydown', function ( event ) {
			if ( 'Tab' !== event.key ) {
				return;
			}
			var items = Array.prototype.filter.call(
				panel.querySelectorAll( 'a[href], button:not([disabled])' ),
				function ( el ) {
					return el.offsetParent !== null && '-1' !== el.getAttribute( 'tabindex' );
				}
			);
			if ( ! items.length ) {
				return;
			}
			var first = items[ 0 ];
			var last = items[ items.length - 1 ];
			if ( event.shiftKey && document.activeElement === first ) {
				event.preventDefault();
				last.focus();
			} else if ( ! event.shiftKey && document.activeElement === last ) {
				event.preventDefault();
				first.focus();
			}
		} );

		// Other scripts that add with WooCommerce's own AJAX.
		if ( window.jQuery ) {
			window.jQuery( document.body ).on( 'added_to_cart', function () {
				var before = linesNow();
				post( settings.get, new FormData() ).then( function ( data ) {
					render( data, before );
					open( true );
				} );
			} );
		}

		// Added on the last page load (kit button, no-JS add).
		if ( drawer.hasAttribute( 'data-open-on-load' ) ) {
			open( true );
		}
	}() );

}() );
