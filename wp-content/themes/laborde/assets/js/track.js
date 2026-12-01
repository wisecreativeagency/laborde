/**
 * Horizontal card tracks (.lm-casos__track): native overflow scrolling with scroll-snap,
 * plus mouse click-and-drag, shift + wheel, and keyboard focus. No library.
 */
( function () {
	document.querySelectorAll( '.lm-casos__track' ).forEach( function ( track ) {
		if ( ! track.hasAttribute( 'tabindex' ) ) {
			track.setAttribute( 'tabindex', '0' );
		}
		track.setAttribute( 'role', 'region' );
		if ( ! track.hasAttribute( 'aria-label' ) ) {
			track.setAttribute( 'aria-label', 'Casos de éxito' );
		}

		var down = false;
		var moved = false;
		var startX = 0;
		var startLeft = 0;

		track.addEventListener( 'pointerdown', function ( e ) {
			if ( 'mouse' !== e.pointerType || 0 !== e.button ) {
				return; // touch and pens scroll natively.
			}
			down = true;
			moved = false;
			startX = e.clientX;
			startLeft = track.scrollLeft;
		} );

		window.addEventListener( 'pointermove', function ( e ) {
			if ( ! down ) {
				return;
			}
			var dx = e.clientX - startX;
			if ( ! moved && Math.abs( dx ) > 5 ) {
				moved = true;
				track.classList.add( 'is-dragging' ); // pauses scroll-snap while dragging.
			}
			if ( moved ) {
				track.scrollLeft = startLeft - dx;
				e.preventDefault();
			}
		} );

		window.addEventListener( 'pointerup', function () {
			if ( ! down ) {
				return;
			}
			down = false;
			track.classList.remove( 'is-dragging' ); // snap settles on the nearest card.
		} );

		// A drag must not open the card it started on.
		track.addEventListener( 'click', function ( e ) {
			if ( moved ) {
				e.preventDefault();
				e.stopPropagation();
				moved = false;
			}
		}, true );

		track.addEventListener( 'dragstart', function ( e ) {
			e.preventDefault();
		} );

		track.addEventListener( 'wheel', function ( e ) {
			if ( e.shiftKey && e.deltaY && Math.abs( e.deltaX ) < 1 ) {
				track.scrollLeft += e.deltaY;
				e.preventDefault();
			}
		}, { passive: false } );
	} );
} )();
