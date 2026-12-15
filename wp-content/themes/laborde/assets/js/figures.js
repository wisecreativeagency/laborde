/**
 * Key figures: show 0 until the strip scrolls into view, then roll up to the real value.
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
		var duration = 1600;
		var start = null;
		// Lock the final width so the centred layout doesn't jiggle while digits change.
		el.textContent = p.final;
		el.style.minWidth = el.getBoundingClientRect().width + 'px';
		el.textContent = p.pre + '0' + p.suf;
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
			var el = entry.target;
			if ( el.lmFigure ) {
				window.setTimeout( function () {
					run( el, el.lmFigure );
				}, 400 );
			}
		} );
	// Starts as soon as any part is on screen (no threshold: on phones a wide number can be
	// partly cut off at the side and would stay at 0), after the same pause as reveal.js.
	}, { threshold: 0 } );

	els.forEach( function ( el ) {
		var p = parse( el.textContent.trim() );
		if ( ! p ) {
			return;
		}
		el.lmFigure = p;
		// Already scrolled past (reload halfway down): leave the real value.
		if ( el.getBoundingClientRect().bottom < 0 ) {
			return;
		}
		el.textContent = p.pre + '0' + p.suf;
		observer.observe( el );
	} );
} )();
