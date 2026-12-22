/**
 * Contact form (Contact Form 7 "Contacto").
 *
 * 1. Preselects "¿Qué necesitas?" and "Tipo de activo" from the link the visitor came from
 *    (?motivo=vender|invertir|buscar|expandir&sector=retail|oficinas|…, as built by the ficha
 *    buttons). On a sector page (/sectores/retail/) the asset type is that sector's by default.
 *    "expandir" (Representación exclusiva) also starts the message, so the team can tell it apart.
 * 2. On a sent message, sends the GA4 event generate_lead with both selects as parameters
 *    (gtag if the site loads it directly, else the GTM dataLayer).
 * 3. Then opens the thank-you page, /gracias/?form=contacto-<need>&activo=<asset> (one value
 *    per kind of enquiry, for GA4 and Google Ads conversions); without that page CF7 shows its
 *    own confirmation under the form.
 * 4. Fills the hidden lead-source fields (landing page, referrer, UTMs, gclid) kept by
 *    atribucion.js, so they arrive in the email.
 */
( function () {
	'use strict';

	var MOTIVOS = {
		vender: 'Vender o alquilar un activo',
		alquilar: 'Vender o alquilar un activo',
		otras: 'Vender o alquilar un activo',
		invertir: 'Compartir criterios de inversión',
		buscar: 'Buscar un local, una oficina o una nave',
		expandir: 'Buscar un local, una oficina o una nave',
		otra: 'Otra consulta',
	};
	var SECTORES = {
		retail: 'Local comercial',
		oficinas: 'Oficinas',
		living: 'Edificio residencial',
		hoteles: 'Hotel',
		logistica: 'Nave logística o industrial',
		suelo: 'Suelo',
	};

	// First line of the message for the ways in that share an option with another one.
	var MENSAJES = {
		expandir: 'Quiero expandir mi marca en España (representación exclusiva).',
	};

	// Reverse maps: option text -> short slug for the thank-you URL.
	var NECESIDAD_SLUG = {
		'Vender o alquilar un activo': 'vender',
		'Compartir criterios de inversión': 'invertir',
		'Buscar un local, una oficina o una nave': 'buscar',
		'Otra consulta': 'otra',
	};
	var ACTIVO_SLUG = {
		'Local comercial': 'retail',
		'Oficinas': 'oficinas',
		'Edificio residencial': 'living',
		'Hotel': 'hoteles',
		'Nave logística o industrial': 'logistica',
		'Suelo': 'suelo',
		'Otro': 'otro',
	};

	function fillSource( form ) {
		var data = typeof window.labordeAtribucion === 'function' ? window.labordeAtribucion() : null;
		if ( ! data ) {
			return;
		}
		[ 'landing', 'referrer', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid' ].forEach( function ( key ) {
			var input = form.querySelector( 'input[type="hidden"][name="' + key + '"]' );
			if ( input && data[ key ] ) {
				input.value = data[ key ];
			}
		} );
	}

	// Starts the message for this way in, or takes our line back out when another one is chosen.
	// Never touches what the visitor wrote.
	function prefillMessage( form, motivo ) {
		var field = form.querySelector( 'textarea[name="mensaje"]' );
		if ( ! field ) {
			return;
		}
		var ours = Object.keys( MENSAJES ).some( function ( key ) {
			return field.value === MENSAJES[ key ];
		} );
		if ( ! field.value || ours ) {
			field.value = MENSAJES[ motivo ] || '';
		}
	}

	function preselect( form ) {
		var params = new URLSearchParams( window.location.search );
		var sector = params.get( 'sector' ) || ( window.labordeContacto && window.labordeContacto.sector );
		[
			[ 'necesidad', MOTIVOS[ params.get( 'motivo' ) ] ],
			[ 'tipo-activo', SECTORES[ sector ] ],
		].forEach( function ( pair ) {
			var select = form.querySelector( 'select[name="' + pair[ 0 ] + '"]' );
			if ( select && pair[ 1 ] && ! select.value ) {
				select.value = pair[ 1 ];
			}
		} );
		prefillMessage( form, params.get( 'motivo' ) );
	}

	function value( inputs, name ) {
		for ( var i = 0; i < inputs.length; i++ ) {
			if ( inputs[ i ].name === name ) {
				return inputs[ i ].value;
			}
		}
		return '';
	}

	document.querySelectorAll( 'form.lm-form' ).forEach( function ( form ) {
		preselect( form );
		fillSource( form );
		// CF7 empties the form after a message is sent: fill the source again for the next one.
		form.addEventListener( 'reset', function () {
			window.setTimeout( function () {
				fillSource( form );
			}, 0 );
		} );
	} );

	// Links to this same page's form (?motivo=…#contacto, the service pages' buttons): choose the
	// option and scroll to the form without reloading. Without JS the link reloads the page and
	// preselect() does the same.
	document.addEventListener( 'click', function ( e ) {
		var a = e.target.closest ? e.target.closest( 'a[href^="?motivo="]' ) : null;
		var form = document.querySelector( 'form.lm-form' );
		if ( ! a || ! form || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey ) {
			return;
		}
		var url = new URL( a.getAttribute( 'href' ), window.location.href );
		var select = form.querySelector( 'select[name="necesidad"]' );
		var option = MOTIVOS[ url.searchParams.get( 'motivo' ) ];
		if ( select && option ) {
			select.value = option;
		}
		var activo = form.querySelector( 'select[name="tipo-activo"]' );
		var tipo = SECTORES[ url.searchParams.get( 'sector' ) ];
		if ( activo && tipo ) {
			activo.value = tipo;
		}
		prefillMessage( form, url.searchParams.get( 'motivo' ) );
		var target = url.hash && document.getElementById( decodeURIComponent( url.hash.slice( 1 ) ) );
		if ( ! target ) {
			return;
		}
		e.preventDefault();
		var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		target.scrollIntoView( { behavior: reduce ? 'auto' : 'smooth', block: 'start' } );
		if ( window.history && history.replaceState ) {
			history.replaceState( null, '', url.search + url.hash );
		}
	} );

	document.addEventListener( 'wpcf7mailsent', function ( event ) {
		var inputs = ( event.detail && event.detail.inputs ) || [];
		var necesidad = value( inputs, 'necesidad' );
		var activo = value( inputs, 'tipo-activo' );
		var formId = 'contacto-' + ( NECESIDAD_SLUG[ necesidad ] || 'otra' );
		var params = {
			form_name: 'contacto',
			form_id: formId,
			lead_type: necesidad,
			asset_type: activo || 'Sin indicar',
			lead_source: value( inputs, 'origen' ) || 'directo',
		};

		var done = false;
		function next() {
			if ( done ) {
				return;
			}
			done = true;
			var gracias = window.labordeContacto && window.labordeContacto.gracias;
			if ( gracias ) {
				var url = new URL( gracias, window.location.href );
				url.searchParams.set( 'form', formId );
				if ( ACTIVO_SLUG[ activo ] ) {
					url.searchParams.set( 'activo', ACTIVO_SLUG[ activo ] );
				}
				window.location.href = url.toString();
			}
		}

		// Leave the page only once the event is out (or after 1s, if analytics is blocked).
		params.event_callback = next;
		params.event_timeout = 1000;
		if ( typeof window.gtag === 'function' ) {
			window.gtag( 'event', 'generate_lead', params );
		} else {
			window.dataLayer = window.dataLayer || [];
			params.event = 'generate_lead';
			params.eventCallback = next;
			params.eventTimeout = 1000;
			window.dataLayer.push( params );
		}
		window.setTimeout( next, 1200 );
	} );
}() );
