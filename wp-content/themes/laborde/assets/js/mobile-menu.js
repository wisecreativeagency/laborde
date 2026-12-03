/**
 * Mobile and tablet menu (below 1200px).
 * Built from what is already in the header, so editors change links in one place:
 * the navigation items, the megamenu panels' rows (as accordions), the Contacto button
 * and the top bar's phone, email, social links and ES | EN.
 * Full-screen panel under the header; body scroll locked, focus kept inside, Escape closes.
 */
( function () {
	var header = document.querySelector( '.lm-header' );
	var bar = header && header.querySelector( '.lm-header__bar' );
	if ( ! bar ) {
		return;
	}
	var desktop = window.matchMedia( '(min-width: 1200px)' );
	var root = document.documentElement;
	var uid = 0;

	function el( tag, cls, text ) {
		var node = document.createElement( tag );
		if ( cls ) {
			node.className = cls;
		}
		if ( text ) {
			node.textContent = text;
		}
		return node;
	}

	function label( node ) {
		return ( node ? node.textContent : '' ).replace( /\s+/g, ' ' ).trim();
	}

	// ES | EN next to the button.
	var tools = el( 'div', 'lm-header__tools' );
	var lang = header.querySelector( '.lm-topbar__lang' );
	if ( lang ) {
		var langCopy = lang.cloneNode( true );
		langCopy.className = 'lm-header__lang';
		tools.appendChild( langCopy );
	}

	var button = el( 'button', 'lm-burger' );
	button.type = 'button';
	button.setAttribute( 'aria-expanded', 'false' );
	button.setAttribute( 'aria-controls', 'lm-mnav' );
	button.setAttribute( 'aria-label', 'Abrir menú' );
	button.appendChild( el( 'span', 'lm-burger__lines' ) );
	tools.appendChild( button );
	bar.appendChild( tools );

	// Panel.
	var panel = el( 'div', 'lm-mnav' );
	panel.id = 'lm-mnav';
	panel.hidden = true;
	var nav = el( 'nav' );
	nav.setAttribute( 'aria-label', 'Menú' );
	var list = el( 'ul', 'lm-mnav__list' );

	header.querySelectorAll( '.lm-nav .wp-block-navigation-item' ).forEach( function ( item ) {
		var link = item.querySelector( 'a' );
		if ( ! link ) {
			return;
		}
		var li = el( 'li', 'lm-mnav__item' );
		var match = item.className.match( /lm-mega-for-([a-z0-9-]+)/ );
		var mega = match && document.getElementById( 'lm-mega-' + match[ 1 ] );
		var rows = mega ? mega.querySelectorAll( '.lm-mega__row' ) : [];

		if ( rows.length ) {
			var id = 'lm-mnav-sub-' + ( ++uid );
			var toggle = el( 'button', 'lm-mnav__toggle', label( link ) );
			toggle.type = 'button';
			toggle.setAttribute( 'aria-expanded', 'false' );
			toggle.setAttribute( 'aria-controls', id );
			var sub = el( 'ul', 'lm-mnav__sub' );
			sub.id = id;
			sub.hidden = true;
			rows.forEach( function ( row ) {
				var a = row.querySelector( '.lm-mega__row-title a' );
				if ( ! a ) {
					return;
				}
				var rowLi = el( 'li' );
				var rowLink = el( 'a', 'lm-mnav__row' );
				rowLink.href = a.getAttribute( 'href' );
				rowLink.appendChild( el( 'span', 'lm-mnav__row-title', label( a ) ) );
				var text = label( row.querySelector( '.lm-mega__row-text' ) );
				if ( text ) {
					rowLink.appendChild( el( 'span', 'lm-mnav__row-text', text ) );
				}
				var icon = row.querySelector( '.lm-mega__row-icon img' );
				if ( icon ) {
					var img = el( 'img', 'lm-mnav__row-icon' );
					img.src = icon.getAttribute( 'src' );
					img.alt = '';
					rowLink.appendChild( img );
				}
				rowLi.appendChild( rowLink );
				sub.appendChild( rowLi );
			} );
			toggle.addEventListener( 'click', function () {
				var open = 'true' !== toggle.getAttribute( 'aria-expanded' );
				toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
				sub.hidden = ! open;
			} );
			li.appendChild( toggle );
			li.appendChild( sub );
		} else {
			var plain = el( 'a', 'lm-mnav__link', label( link ) );
			plain.href = link.getAttribute( 'href' );
			li.appendChild( plain );
		}
		list.appendChild( li );
	} );
	nav.appendChild( list );
	panel.appendChild( nav );

	// Contacto, phone, email, social.
	var foot = el( 'div', 'lm-mnav__foot' );
	var cta = header.querySelector( '.lm-header__cta a' );
	if ( cta ) {
		var ctaCopy = el( 'a', 'lm-mnav__cta', label( cta ) );
		ctaCopy.href = cta.getAttribute( 'href' );
		foot.appendChild( ctaCopy );
	}
	[ '.lm-topbar__tel a', '.lm-topbar__mail a' ].forEach( function ( sel ) {
		var a = header.querySelector( sel );
		if ( a ) {
			var copy = el( 'a', 'lm-mnav__contact', label( a ) );
			copy.href = a.getAttribute( 'href' );
			foot.appendChild( copy );
		}
	} );
	var socials = header.querySelectorAll( '.lm-topbar__social a' );
	if ( socials.length ) {
		var social = el( 'div', 'lm-mnav__social' );
		socials.forEach( function ( a ) {
			var copy = a.cloneNode( true );
			copy.removeAttribute( 'class' );
			social.appendChild( copy );
		} );
		foot.appendChild( social );
	}
	panel.appendChild( foot );
	header.appendChild( panel );

	// Open / close.
	function isOpen() {
		return 'true' === button.getAttribute( 'aria-expanded' );
	}

	function place() {
		panel.style.setProperty( '--lm-mnav-top', Math.max( 0, header.getBoundingClientRect().bottom ) + 'px' );
	}

	function setOpen( open, returnFocus ) {
		button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		button.setAttribute( 'aria-label', open ? 'Cerrar menú' : 'Abrir menú' );
		panel.hidden = ! open;
		root.classList.toggle( 'lm-mnav-open', open );
		if ( open ) {
			place();
			panel.scrollTop = 0;
		} else if ( returnFocus ) {
			button.focus();
		}
	}

	button.addEventListener( 'click', function () {
		setOpen( ! isOpen(), false );
	} );

	// Any link in the panel (also same-page anchors like /#hablemos) closes it.
	panel.addEventListener( 'click', function ( e ) {
		if ( e.target.closest( 'a' ) ) {
			setOpen( false, false );
		}
	} );

	document.addEventListener( 'keydown', function ( e ) {
		if ( ! isOpen() ) {
			return;
		}
		if ( 'Escape' === e.key ) {
			setOpen( false, true );
			return;
		}
		if ( 'Tab' !== e.key ) {
			return;
		}
		// Keep focus on the button and inside the panel.
		var focusable = [ button ].concat( Array.prototype.filter.call(
			panel.querySelectorAll( 'a[href], button' ),
			function ( node ) {
				return null !== node.offsetParent;
			}
		) );
		var first = focusable[ 0 ];
		var last = focusable[ focusable.length - 1 ];
		if ( e.shiftKey && document.activeElement === first ) {
			e.preventDefault();
			last.focus();
		} else if ( ! e.shiftKey && document.activeElement === last ) {
			e.preventDefault();
			first.focus();
		} else if ( focusable.indexOf( document.activeElement ) < 0 ) {
			e.preventDefault();
			first.focus();
		}
	} );

	window.addEventListener( 'resize', function () {
		if ( isOpen() ) {
			place();
		}
	} );

	function onBreakpoint() {
		if ( desktop.matches && isOpen() ) {
			setOpen( false, false );
		}
	}
	if ( desktop.addEventListener ) {
		desktop.addEventListener( 'change', onBreakpoint );
	}
} )();
