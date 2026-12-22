/**
 * Editor preview for the "laborde/caso-kicker" Block Bindings source (registered in PHP).
 * Shows "Sector · Operación" from the caso's terms, also inside Query Loop previews.
 * Read-only: the kicker is edited through the Sector / Tipo de operación panels.
 */
( function ( wp ) {
	if ( ! wp || ! wp.blocks || ! wp.blocks.registerBlockBindingsSource ) {
		return;
	}

	function names( select, postType, postId, taxonomy ) {
		var core = select( 'core' );
		var post = core.getEditedEntityRecord( 'postType', postType, postId );
		var ids = ( post && post[ taxonomy ] ) || [];
		return ids
			.map( function ( id ) {
				var term = core.getEntityRecord( 'taxonomy', taxonomy, id );
				return term ? term.name : '';
			} )
			.filter( Boolean );
	}

	wp.blocks.registerBlockBindingsSource( {
		name: 'laborde/caso-kicker',
		usesContext: [ 'postId', 'postType' ],
		getValues: function ( args ) {
			var context = args.context || {};
			var values = {};
			var text = '';
			if ( context.postId && 'caso' === context.postType ) {
				text = names( args.select, context.postType, context.postId, 'laborde_sector' )
					.concat( names( args.select, context.postType, context.postId, 'laborde_operacion' ) )
					.join( ' · ' );
			}
			Object.keys( args.bindings || {} ).forEach( function ( attribute ) {
				values[ attribute ] = text || 'Sector · Operación';
			} );
			return values;
		},
		canUserEditValue: function () {
			return false;
		},
	} );

	// Caso card: "Asesoramos a …" from the ficha's "Asesoramos a" field (same wording as PHP).
	var ASESORAMOS = {
		'todas las partes': 'todas las partes',
		'las dos partes': 'las dos partes',
		comprador: 'la parte compradora',
		vendedor: 'la parte vendedora',
		propiedad: 'la propiedad',
		propietario: 'la propiedad',
		inquilino: 'la marca',
		marca: 'la marca',
		'propiedad y comprador': 'la propiedad y al comprador',
	};
	wp.blocks.registerBlockBindingsSource( {
		name: 'laborde/caso-asesoramos',
		usesContext: [ 'postId', 'postType' ],
		getValues: function ( args ) {
			var context = args.context || {};
			var values = {};
			var text = '';
			if ( context.postId && 'caso' === context.postType ) {
				var post = args.select( 'core' ).getEditedEntityRecord( 'postType', context.postType, context.postId );
				var raw = ( ( post && post.meta && post.meta.laborde_asesoramos ) || '' ).trim().toLowerCase();
				text = raw ? 'Asesoramos a ' + ( ASESORAMOS[ raw ] || raw ) : '';
			}
			Object.keys( args.bindings || {} ).forEach( function ( attribute ) {
				values[ attribute ] = text || 'Asesoramos a…';
			} );
			return values;
		},
		canUserEditValue: function () {
			return false;
		},
	} );

	// Insights: type ("Insights · Informe" with args.prefix) and the button (label / link).
	wp.blocks.registerBlockBindingsSource( {
		name: 'laborde/insight-tipo',
		usesContext: [ 'postId', 'postType' ],
		getValues: function ( args ) {
			var context = args.context || {};
			var tipo = '';
			if ( context.postId && 'insight' === context.postType ) {
				tipo = names( args.select, context.postType, context.postId, 'laborde_insight_tipo' ).join( ' · ' );
			}
			var values = {};
			Object.keys( args.bindings || {} ).forEach( function ( attribute ) {
				var prefix = ( args.bindings[ attribute ].args || {} ).prefix || '';
				values[ attribute ] = prefix && tipo ? prefix + ' · ' + tipo : ( tipo || prefix || 'Tipo' );
			} );
			return values;
		},
		canUserEditValue: function () {
			return false;
		},
	} );

	wp.blocks.registerBlockBindingsSource( {
		name: 'laborde/insight-cta',
		usesContext: [ 'postId', 'postType' ],
		getValues: function ( args ) {
			var context = args.context || {};
			var post = context.postId ? args.select( 'core' ).getEditedEntityRecord( 'postType', context.postType, context.postId ) : null;
			var label = post && post.meta && post.meta.laborde_cta_label ? post.meta.laborde_cta_label : 'Leer más';
			var values = {};
			Object.keys( args.bindings || {} ).forEach( function ( attribute ) {
				values[ attribute ] = 'url' === attribute ? ( post && post.link ) || '#' : label;
			} );
			return values;
		},
		canUserEditValue: function () {
			return false;
		},
	} );
	// Ficha del caso: the caso's own fields where the editor has them, sample text elsewhere
	// (sector-dependent buttons and headings are worked out on the server).
	var FICHA_META = {
		titular: 'laborde_titular',
		ubicacion: 'laborde_ubicacion',
		superficie: 'laborde_superficie_txt',
		importe: 'laborde_importe_txt',
		unidades: 'laborde_unidades',
		ano: 'laborde_ano',
		asesoramos: 'laborde_asesoramos',
		'prensa-titular': 'laborde_prensa_titular',
		'prensa-url': 'laborde_prensa_url',
	};
	var FICHA_SAMPLE = {
		titular: 'Titular de la ficha',
		entradilla: 'Entradilla del caso (extracto).',
		ubicacion: 'Ubicación',
		superficie: 'Superficie',
		importe: 'Importe',
		unidades: 'Unidades',
		ano: 'Año',
		asesoramos: 'Asesoramos a',
		apertura: 'Apertura en…',
		'prensa-meta': 'En prensa · Medio · Fecha',
		'prensa-titular': 'Titular de la noticia',
		'cta-vender': 'Botón según el sector',
		'cta-invertir': 'Comparte tus criterios de inversión',
		'cta-sector': 'Ver nuestro servicio del sector →',
		relacionados: 'Otras operaciones del sector',
	};

	wp.blocks.registerBlockBindingsSource( {
		name: 'laborde/caso',
		usesContext: [ 'postId', 'postType' ],
		getValues: function ( args ) {
			var context = args.context || {};
			var post = context.postId && 'caso' === context.postType ? args.select( 'core' ).getEditedEntityRecord( 'postType', context.postType, context.postId ) : null;
			var meta = ( post && post.meta ) || {};
			var values = {};
			Object.keys( args.bindings || {} ).forEach( function ( attribute ) {
				var key = ( args.bindings[ attribute ].args || {} ).key || '';
				var value = FICHA_META[ key ] ? meta[ FICHA_META[ key ] ] : '';
				if ( ! value && 'titular' === key && post ) {
					value = post.title;
				}
				if ( ! value && 'entradilla' === key && post ) {
					value = post.excerpt;
				}
				values[ attribute ] = 'url' === attribute ? value || '#' : value || FICHA_SAMPLE[ key ] || key;
			} );
			return values;
		},
		canUserEditValue: function () {
			return false;
		},
	} );
} )( window.wp );
