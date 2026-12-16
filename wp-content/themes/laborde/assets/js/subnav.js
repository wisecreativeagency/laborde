/**
 * In-page section bar (pattern laborde/about-subnav): marks the link of the section being read
 * (aria-current) and keeps it in view if the bar scrolls sideways. Links work without JS.
 */
( function () {
	var nav = document.querySelector( '.lm-subnav' );
	if ( ! nav ) {
		return;
	}

	// Smooth scroll to the section on click (instant for people who ask for reduced motion).
	// scrollIntoView keeps the CSS scroll-margin-top, so the section lands under the header and bar.
	nav.addEventListener( 'click', function ( e ) {
		var a = e.target.closest ? e.target.closest( 'a[href^="#"]' ) : null;
		if ( ! a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey ) {
			return;
		}
		var id = decodeURIComponent( a.getAttribute( 'href' ).slice( 1 ) );
		var target = id && document.getElementById( id );
		if ( ! target ) {
			return;
		}
		e.preventDefault();
		var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		target.scrollIntoView( { behavior: reduce ? 'auto' : 'smooth', block: 'start' } );
		if ( window.history && history.pushState ) {
			history.pushState( null, '', '#' + id );
		}
		// Move keyboard focus to the section without a second jump.
		if ( ! target.hasAttribute( 'tabindex' ) ) {
			target.setAttribute( 'tabindex', '-1' );
		}
		target.focus( { preventScroll: true } );
	} );

	if ( ! ( 'IntersectionObserver' in window ) ) {
		return;
	}
	var links = Array.prototype.slice.call( nav.querySelectorAll( 'a[href^="#"]' ) );
	var targets = links
		.map( function ( a ) {
			return document.getElementById( decodeURIComponent( a.getAttribute( 'href' ).slice( 1 ) ) );
		} )
		.filter( Boolean );
	if ( ! targets.length ) {
		return;
	}

	var current = null;
	function setCurrent( id ) {
		if ( id === current ) {
			return;
		}
		current = id;
		links.forEach( function ( a ) {
			var on = a.getAttribute( 'href' ) === '#' + id;
			if ( on ) {
				a.setAttribute( 'aria-current', 'true' );
				if ( a.scrollIntoView && nav.scrollWidth > nav.clientWidth ) {
					a.scrollIntoView( { block: 'nearest', inline: 'nearest' } );
				}
			} else {
				a.removeAttribute( 'aria-current' );
			}
		} );
	}

	// A section is "current" while it crosses a line just under the header and the bar.
	var visible = {};
	var observer = new IntersectionObserver(
		function ( entries ) {
			entries.forEach( function ( e ) {
				visible[ e.target.id ] = e.isIntersecting;
			} );
			var first = null;
			targets.forEach( function ( t ) {
				if ( ! first && visible[ t.id ] ) {
					first = t.id;
				}
			} );
			setCurrent( first );
		},
		{ rootMargin: '-200px 0px -60% 0px' }
	);
	targets.forEach( function ( t ) {
		observer.observe( t );
	} );
} )();
