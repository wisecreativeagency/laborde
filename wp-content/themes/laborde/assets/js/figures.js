/**
 * Key figures: count up when the strip scrolls into view.
 * The final value is in the HTML, so nothing breaks without JS;
 * skipped entirely for prefers-reduced-motion.
 */
( function () {
	var els = document.querySelectorAll( '.lm-figure__number' );
	if ( ! els.length || ! ( 'IntersectionObserver' in window ) ) {
		return;
	}
	if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	// "+100" -> { pre: "+", n: 100 }, "40.000 m²" -> { n: 40000, dots: true, suf: " m²" }.
	function parse( text ) {
		var m = text.match( /^(\D*)(\d[\d.]*)([\s\S]*)$/ );
		if ( ! m ) {
			return null;
		}
		return { pre: m[ 1 ], n: parseInt( m[ 2 ].replace( /\./g, '' ), 10 ), dots: m[ 2 ].indexOf( '.' ) !== -1, suf: m[ 3 ], final: text };
	}

	function format( v, dots ) {
		var s = String( v );
		return dots ? s.replace( /\B(?=(\d{3})+(?!\d))/g, '.' ) : s;
	}

	function run( el, p ) {
		var duration = 1400;
		var start = null;
		// Lock the width so the centred layout doesn't jiggle while digits change.
		el.style.minWidth = el.getBoundingClientRect().width + 'px';
		function step( t ) {
			if ( start === null ) {
				start = t;
			}
			var k = Math.min( 1, ( t - start ) / duration );
			var eased = 1 - Math.pow( 1 - k, 3 );
			el.textContent = k < 1 ? p.pre + format( Math.round( p.n * eased ), p.dots ) + p.suf : p.final;
			if ( k < 1 ) {
				window.requestAnimationFrame( step );
			}
		}
		window.requestAnimationFrame( step );
	}

	var observer = new IntersectionObserver( function ( entries ) {
		entries.forEach( function ( entry ) {
			if ( ! entry.isIntersecting ) {
				return;
			}
			observer.unobserve( entry.target );
			var p = parse( entry.target.textContent.trim() );
			if ( p ) {
				run( entry.target, p );
			}
		} );
	}, { threshold: 0.6 } );

	els.forEach( function ( el ) {
		observer.observe( el );
	} );
} )();
