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
} )( window.wp );
