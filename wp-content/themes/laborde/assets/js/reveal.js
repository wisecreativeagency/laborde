/**
 * Scroll animations: each animated block type always animates, wherever it is used.
 *
 * The <head> snippet (laborde_reveal_head) adds .lm-anim to <html> unless the visitor
 * prefers reduced motion; animations.css hides the items below only under that class,
 * so without JS (or with reduced motion) everything is simply visible.
 * Keep ITEMS in step with the selectors in animations.css.
 */
( function () {
	var root = document.documentElement;
	if ( ! root.classList.contains( 'lm-anim' ) ) {
		return;
	}
	if ( ! ( 'IntersectionObserver' in window ) ) {
		root.classList.remove( 'lm-anim' );
		return;
	}
	root.classList.add( 'lm-anim-ready' );

	var ITEMS = [
		// Hero (home and Laborde Marcet page): plays on load, photo settles.
		'.lm-hero > .wp-block-cover__image-background',
		'.lm-hero .lm-hero__eyebrow',
		'.lm-hero .lm-hero__title',
		'.lm-hero .lm-hero__text',
		'.lm-hero .lm-hero__buttons',
		// Casos de éxito.
		'.lm-casos .lm-section-head',
		'.lm-casos__list > li',
		'.lm-casos__all',
		// Sectores.
		'.lm-sectores .lm-section-head',
		'.lm-sectores .lm-sector',
		// Off-market.
		'.lm-offmarket .lm-tag',
		'.lm-offmarket__content',
		// Cómo te ayudamos (also "Enfoque").
		'.lm-ayudamos .lm-section-head',
		'.lm-ayudamos__rule',
		'.lm-ayudamos__columns > .wp-block-column',
		// Insights.
		'.lm-insights .lm-section-head',
		'.lm-insights__featured',
		'.lm-insights__list > li',
		// Equipo.
		'.lm-equipo .lm-section-head',
		'.lm-equipo__photo',
		'.lm-equipo__intro',
		'.lm-equipo__rule',
		'.lm-equipo__info',
		// Hablemos (also the contact band on the Laborde Marcet page).
		'.lm-hablemos__rule',
		'.lm-hablemos__title',
		'.lm-hablemos__text',
		'.lm-hablemos__buttons',
		'.lm-acceso'
	];

	var STEP = 100; // ms between items that enter together
	var MAX_STEPS = 6;

	var els = document.querySelectorAll( ITEMS.join( ',' ) );
	if ( ! els.length ) {
		return;
	}

	// Horizontal tracks: cards off to the side never scroll into view vertically, so the
	// whole track plays together as soon as its first card shows.
	var GROUPS = '.lm-casos__track';

	function onEnter( entries, observer ) {
		// Items entering in the same frame play one after another, in page order.
		var i = 0;
		function reveal( el ) {
			if ( el.classList.contains( 'is-in' ) ) {
				return;
			}
			observer.unobserve( el );
			el.style.setProperty( '--lm-delay', Math.min( i, MAX_STEPS ) * STEP + 'ms' );
			el.classList.add( 'is-in' );
			i++;
		}
		entries.forEach( function ( entry ) {
			if ( ! entry.isIntersecting ) {
				return;
			}
			var group = entry.target.closest( GROUPS );
			if ( group ) {
				Array.prototype.forEach.call( els, function ( el ) {
					if ( group.contains( el ) ) {
						reveal( el );
					}
				} );
				return;
			}
			reveal( entry.target );
		} );
	}

	// Start once the item is about a fifth of the way up the screen, not as soon as it
	// peeks in at the bottom edge, so the visitor actually sees it play.
	var onScroll = new IntersectionObserver( onEnter, { rootMargin: '0px 0px -20% 0px', threshold: 0 } );
	// The hero plays on load: its buttons can sit in that bottom fifth of the first screen
	// and must not wait for a scroll.
	var onLoad = new IntersectionObserver( onEnter, { threshold: 0.15 } );

	els.forEach( function ( el ) {
		// Already scrolled past (reload halfway down): show it without animating.
		if ( el.getBoundingClientRect().bottom < 0 ) {
			el.classList.add( 'is-in', 'is-instant' );
			return;
		}
		( el.closest( '.lm-hero' ) ? onLoad : onScroll ).observe( el );
	} );
} )();
