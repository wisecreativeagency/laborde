/**
 * Ficha de caso: «Carrusel» galleries (core/gallery, style lm-carrusel; markup in inc/caso.php).
 * Native horizontal scroll with snap, one photo per view; the arrows move one photo and the
 * counter follows the scroll (also swipes and trackpads). No library.
 */
( function () {
	document.querySelectorAll( '.lm-galeria' ).forEach( function ( root ) {
		var track = root.querySelector( '.wp-block-gallery' );
		var prev = root.querySelector( '.lm-track-btn--prev button' );
		var next = root.querySelector( '.lm-track-btn--next button' );
		var current = root.querySelector( '.lm-galeria__current' );
		if ( ! track || ! prev || ! next ) {
			return;
		}
		var slides = track.querySelectorAll( ':scope > .wp-block-image' );
		track.setAttribute( 'tabindex', '0' );

		function index() {
			return Math.round( track.scrollLeft / Math.max( 1, track.clientWidth ) );
		}

		function update() {
			var i = index();
			if ( current ) {
				current.textContent = String( i + 1 );
			}
			prev.disabled = i <= 0;
			next.disabled = i >= slides.length - 1;
		}

		function go( step ) {
			var i = Math.min( slides.length - 1, Math.max( 0, index() + step ) );
			track.scrollTo( { left: i * track.clientWidth, behavior: 'smooth' } );
		}

		prev.addEventListener( 'click', function () {
			go( -1 );
		} );
		next.addEventListener( 'click', function () {
			go( 1 );
		} );
		track.addEventListener( 'keydown', function ( e ) {
			if ( 'ArrowLeft' === e.key || 'ArrowRight' === e.key ) {
				go( 'ArrowLeft' === e.key ? -1 : 1 );
				e.preventDefault();
			}
		} );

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
		update();
	} );
} )();
