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
} )( window.wp );
