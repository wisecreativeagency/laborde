/**
 * Desktop megamenu: header items with class "lm-mega-for-<key>" open the panel #lm-mega-<key>.
 * Hover (with a short close delay), click/tap toggle (an item with its own page opens it on
 * mouse click or a second tap), keyboard (Enter/Space, focus, Escape),
 * one panel at a time, a page overlay under the header, and image crossfade on row hover.
 * No library.
 */
( function () {
	var header = document.querySelector( '.lm-header' );
	if ( ! header ) {
		return;
	}
	var CLOSE_DELAY = 200;
	var desktop = window.matchMedia( '(min-width: 1200px)' ); // below that, mobile-menu.js
	var items = [];
	var openItem = null;
	var closeTimer = null;
	var openedAt = 0;
	var pointerFocus = false;
	var lastPointer = '';

	// Focus caused by a mouse/touch press must not open the panel (the click decides).
	document.addEventListener( 'pointerdown', function ( e ) {
		lastPointer = e.pointerType;
		pointerFocus = true;
		window.setTimeout( function () {
			pointerFocus = false;
		}, 0 );
	}, true );

	var overlay = document.createElement( 'div' );
	overlay.className = 'lm-mega-overlay';
	overlay.setAttribute( 'aria-hidden', 'true' );
	document.body.appendChild( overlay );

	header.querySelectorAll( '.wp-block-navigation-item[class*="lm-mega-for-"]' ).forEach( function ( li ) {
		var match = li.className.match( /lm-mega-for-([a-z0-9-]+)/ );
		var panel = match && document.getElementById( 'lm-mega-' + match[ 1 ] );
		var link = li.querySelector( 'a' );
		if ( ! panel || ! link ) {
			return;
		}
		link.setAttribute( 'aria-expanded', 'false' );
		link.setAttribute( 'aria-controls', panel.id );
		link.setAttribute( 'aria-haspopup', 'true' );
		panel.setAttribute( 'aria-hidden', 'true' );
		// An item with its own page (Laborde Marcet -> /laborde-marcet/) stays a link.
		var href = link.getAttribute( 'href' ) || '';
		var item = { li: li, link: link, panel: panel, hasPage: '' !== href && '#' !== href.charAt( 0 ) };
		items.push( item );
		setupImages( panel );

		li.addEventListener( 'mouseenter', function () {
			open( item );
		} );
		li.addEventListener( 'mouseleave', scheduleClose );
		panel.addEventListener( 'mouseenter', cancelClose );
		panel.addEventListener( 'mouseleave', scheduleClose );
		// Any link in the panel closes it, also same-page anchors (/laborde-marcet/#equipo)
		// where the page only scrolls and the pointer is still over the panel.
		panel.addEventListener( 'click', function ( e ) {
			var a = e.target.closest( 'a' );
			if ( a ) {
				close();
				a.blur();
			}
		} );

		link.addEventListener( 'click', function ( e ) {
			if ( item.hasPage && 0 !== e.detail && ( 'mouse' === lastPointer || ( openItem === item && Date.now() - openedAt > 400 ) ) ) {
				// Mouse click (hover already shows the panel), or a second tap: go to the page.
				return;
			}
			e.preventDefault();
			if ( openItem === item ) {
				if ( 0 === e.detail ) {
					// Keyboard Enter/Space on an open item (focus opened it): go into the panel.
					var first = panel.querySelector( 'a' );
					if ( first ) {
						first.focus();
					}
				} else if ( Date.now() - openedAt > 400 ) {
					// A tap fires a synthetic hover just before the click: keep what it opened.
					close();
				}
			} else {
				open( item );
			}
		} );
		link.addEventListener( 'focus', function () {
			if ( ! pointerFocus ) {
				open( item );
			}
		} );
		// Leaving the item and its panel with the keyboard closes it.
		[ li, panel ].forEach( function ( el ) {
			el.addEventListener( 'focusout', function ( e ) {
				var next = e.relatedTarget;
				if ( openItem === item && next && ! li.contains( next ) && ! panel.contains( next ) ) {
					close();
				}
			} );
		} );
	} );

	if ( ! items.length ) {
		return;
	}

	document.addEventListener( 'keydown', function ( e ) {
		if ( 'Escape' === e.key && openItem ) {
			var link = openItem.link;
			close();
			link.focus( { preventScroll: true } );
			// Focus would reopen it: keep it closed until the next interaction.
			close();
		}
	} );
	overlay.addEventListener( 'click', function () {
		close();
	} );

	function open( item ) {
		cancelClose();
		if ( ! desktop.matches ) {
			return;
		}
		if ( openItem === item ) {
			return;
		}
		if ( openItem ) {
			setState( openItem, false );
		}
		openItem = item;
		openedAt = Date.now();
		setState( item, true );
		header.classList.add( 'is-mega-open' );
		overlay.classList.add( 'is-visible' );
	}

	function close() {
		cancelClose();
		if ( openItem ) {
			setState( openItem, false );
		}
		openItem = null;
		header.classList.remove( 'is-mega-open' );
		overlay.classList.remove( 'is-visible' );
	}

	function setState( item, isOpen ) {
		item.li.classList.toggle( 'is-open', isOpen );
		item.panel.classList.toggle( 'is-open', isOpen );
		item.link.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
		item.panel.setAttribute( 'aria-hidden', isOpen ? 'false' : 'true' );
		if ( ! isOpen ) {
			item.panel.querySelectorAll( '.lm-mega__row.is-active' ).forEach( function ( row ) {
				row.classList.remove( 'is-active' );
			} );
			showImage( item.panel, 'default' );
		}
	}

	function scheduleClose() {
		cancelClose();
		closeTimer = window.setTimeout( close, CLOSE_DELAY );
	}

	function cancelClose() {
		if ( closeTimer ) {
			window.clearTimeout( closeTimer );
			closeTimer = null;
		}
	}

	/*
	 * Right column: the panel's default image plus each row's image, stacked; hovering or
	 * focusing a row shows its image, leaving the list shows the default again.
	 */
	function setupImages( panel ) {
		var media = panel.querySelector( '.lm-mega__media' );
		if ( ! media ) {
			return;
		}
		var stack = document.createElement( 'div' );
		stack.className = 'lm-mega__stack';
		media.parentNode.insertBefore( stack, media );
		media.classList.add( 'is-shown' );
		media.setAttribute( 'data-key', 'default' );
		stack.appendChild( media );

		panel.querySelectorAll( '.lm-mega__row' ).forEach( function ( row, i ) {
			var img = row.querySelector( '.lm-mega__row-img img' );
			if ( ! img ) {
				return;
			}
			var layer = document.createElement( 'figure' );
			layer.className = 'lm-mega__layer';
			layer.setAttribute( 'data-key', String( i ) );
			var copy = img.cloneNode( true );
			copy.removeAttribute( 'loading' );
			layer.appendChild( copy );
			stack.appendChild( layer );

			var on = function () {
				panel.querySelectorAll( '.lm-mega__row.is-active' ).forEach( function ( r ) {
					r.classList.remove( 'is-active' );
				} );
				row.classList.add( 'is-active' );
				showImage( panel, String( i ) );
			};
			row.addEventListener( 'mouseenter', on );
			row.addEventListener( 'focusin', on );
		} );

		var list = panel.querySelector( '.lm-mega__list' );
		if ( list ) {
			list.addEventListener( 'mouseleave', function () {
				list.querySelectorAll( '.lm-mega__row.is-active' ).forEach( function ( r ) {
					r.classList.remove( 'is-active' );
				} );
				showImage( panel, 'default' );
			} );
		}
	}

	function showImage( panel, key ) {
		panel.querySelectorAll( '.lm-mega__stack > [data-key]' ).forEach( function ( el ) {
			el.classList.toggle( 'is-shown', el.getAttribute( 'data-key' ) === key );
		} );
	}
} )();
