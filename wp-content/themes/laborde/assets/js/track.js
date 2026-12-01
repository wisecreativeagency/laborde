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

		addControls( track );
	} );

	/**
	 * Controls under the track (markup lives in the pattern: .lm-casos__controls):
	 * a thin progress line whose thumb is the visible share of the track and follows the
	 * scroll, and prev / next buttons that move one card (430 + 27 = 457px) per click.
	 */
	function addControls( track ) {
		var bar = track.parentElement.querySelector( '.lm-casos__controls' );
		if ( ! bar ) {
			return;
		}
		var reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		var thumb = bar.querySelector( '.lm-track-progress__thumb' );
		var progress = bar.querySelector( '.lm-track-progress' );
		var prev = bar.querySelector( '.lm-track-btn--prev button' );
		var next = bar.querySelector( '.lm-track-btn--next button' );

		if ( ! track.id ) {
			track.id = 'lm-track-' + Math.random().toString( 36 ).slice( 2, 8 );
		}
		[ [ prev, 'Anterior' ], [ next, 'Siguiente' ] ].forEach( function ( pair ) {
			if ( pair[ 0 ] ) {
				pair[ 0 ].setAttribute( 'aria-controls', track.id );
				pair[ 0 ].setAttribute( 'aria-label', pair[ 0 ].textContent.trim() || pair[ 1 ] );
			}
		} );
		if ( progress ) {
			progress.setAttribute( 'aria-hidden', 'true' );
		}

		function step() {
			var first = track.querySelector( '.wp-block-post' );
			var gap = parseFloat( getComputedStyle( track ).columnGap ) || 0;
			return first ? first.getBoundingClientRect().width + gap : 457;
		}

		// Remember where we're heading, so quick repeated clicks add up instead of
		// restarting from a position that is still mid-animation.
		var target = null;
		function go( dir ) {
			var s = step();
			var max = track.scrollWidth - track.clientWidth;
			var base = ( null !== target && Math.abs( track.scrollLeft - target ) > 2 ) ? target : track.scrollLeft;
			target = Math.max( 0, Math.min( max, ( Math.round( base / s ) + dir ) * s ) );
			track.scrollTo( { left: target, behavior: reduceMotion ? 'auto' : 'smooth' } );
			window.clearTimeout( go.timer );
			go.timer = window.setTimeout( function () {
				target = null; // fallback where 'scrollend' isn't supported.
			}, 800 );
		}
		track.addEventListener( 'scrollend', function () {
			target = null;
		} );
		track.addEventListener( 'pointerdown', function () {
			target = null;
		} );

		if ( prev ) {
			prev.addEventListener( 'click', function () {
				go( -1 );
			} );
		}
		if ( next ) {
			next.addEventListener( 'click', function () {
				go( 1 );
			} );
		}

		var queued = false;
		function update() {
			queued = false;
			var max = track.scrollWidth - track.clientWidth;
			bar.classList.toggle( 'is-static', max <= 1 );
			var visible = Math.min( 1, track.clientWidth / track.scrollWidth );
			var pos = max > 0 ? track.scrollLeft / max : 0;
			if ( thumb ) {
				thumb.style.width = ( visible * 100 ) + '%';
				thumb.style.left = ( pos * ( 1 - visible ) * 100 ) + '%';
			}
			if ( prev ) {
				prev.disabled = track.scrollLeft <= 1;
			}
			if ( next ) {
				next.disabled = track.scrollLeft >= max - 1;
			}
		}
		function queue() {
			if ( ! queued ) {
				queued = true;
				window.requestAnimationFrame( update );
			}
		}

		track.addEventListener( 'scroll', queue, { passive: true } );
		window.addEventListener( 'resize', queue );
		window.addEventListener( 'load', queue );
		update();
	}
} )();

/**
 * Brand logos (.lm-marcas__track): slow, seamless right-to-left marquee.
 * The pattern holds one static row (that's what the editor and no-JS visitors see);
 * here we append aria-hidden copies so the loop has no gap, then let CSS animate it.
 * Nothing moves for prefers-reduced-motion.
 */
( function () {
	if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}
	var SPEED = 45; // px per second: about 48s per loop for the 17 logos.

	document.querySelectorAll( '.lm-marcas__track' ).forEach( function ( track ) {
		var items = Array.prototype.slice.call( track.children );
		if ( ! items.length ) {
			return;
		}
		var first = items[ 0 ];
		var last = items[ items.length - 1 ];
		var gap = parseFloat( getComputedStyle( track ).columnGap ) || 0;
		// One full set, including the gap before the next set starts.
		var setWidth = ( last.offsetLeft + last.offsetWidth ) - first.offsetLeft + gap;
		if ( setWidth <= gap ) {
			return;
		}
		var copies = Math.max( 1, Math.ceil( window.screen.width / setWidth ) );
		for ( var c = 0; c < copies; c++ ) {
			items.forEach( function ( item ) {
				var clone = item.cloneNode( true );
				clone.setAttribute( 'aria-hidden', 'true' );
				clone.querySelectorAll( 'img' ).forEach( function ( img ) {
					img.alt = '';
				} );
				track.appendChild( clone );
			} );
		}
		track.style.setProperty( '--lm-marquee-distance', setWidth + 'px' );
		track.style.setProperty( '--lm-marquee-duration', Math.round( setWidth / SPEED ) + 's' );
		track.classList.add( 'is-marquee' );
	} );
} )();
