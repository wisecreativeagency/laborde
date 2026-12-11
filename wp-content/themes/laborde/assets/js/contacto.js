/**
 * Contact form (Contact Form 7 "Contacto").
 *
 * 1. Preselects "¿Qué necesitas?" and "Tipo de activo" from the link the visitor came from
 *    (?motivo=vender|invertir|buscar&sector=retail|oficinas|…, as built by the ficha buttons).
 * 2. On a sent message, sends the GA4 event generate_lead with both selects as parameters
 *    (gtag if the site loads it directly, else the GTM dataLayer).
 * 3. Then opens the thank-you page (?form=contacto) once it exists; until then CF7 shows its
 *    own confirmation under the form.
 */
( function () {
	'use strict';

	var MOTIVOS = {
		vender: 'Vender o alquilar un activo',
		alquilar: 'Vender o alquilar un activo',
		invertir: 'Compartir criterios de inversión',
		buscar: 'Buscar un local, una oficina o una nave',
	};
	var SECTORES = {
		retail: 'Local comercial',
		oficinas: 'Oficinas',
		living: 'Edificio residencial',
		hoteles: 'Hotel',
		logistica: 'Nave logística o industrial',
		suelo: 'Suelo',
	};

	function preselect( form ) {
		var params = new URLSearchParams( window.location.search );
		[
			[ 'necesidad', MOTIVOS[ params.get( 'motivo' ) ] ],
			[ 'tipo-activo', SECTORES[ params.get( 'sector' ) ] ],
		].forEach( function ( pair ) {
			var select = form.querySelector( 'select[name="' + pair[ 0 ] + '"]' );
			if ( select && pair[ 1 ] && ! select.value ) {
				select.value = pair[ 1 ];
			}
		} );
	}

	function value( inputs, name ) {
		for ( var i = 0; i < inputs.length; i++ ) {
			if ( inputs[ i ].name === name ) {
				return inputs[ i ].value;
			}
		}
		return '';
	}

	document.querySelectorAll( 'form.lm-form' ).forEach( preselect );

	document.addEventListener( 'wpcf7mailsent', function ( event ) {
		var inputs = ( event.detail && event.detail.inputs ) || [];
		var params = {
			form_name: 'contacto',
			lead_type: value( inputs, 'necesidad' ),
			asset_type: value( inputs, 'tipo-activo' ) || 'Sin indicar',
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
				url.searchParams.set( 'form', 'contacto' );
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
