/**
 * Editor only: give each team area accordion (core/details "lm-area") the same
 * "lm-area--<slug>" class the site adds in PHP (laborde_area_class), read from its Query
 * Loop's área filter. Dirección then shows its large cards (4 per row) in the editor too.
 */
( function ( wp, slugs ) {
	if ( ! wp || ! wp.hooks || ! slugs ) {
		return;
	}
	var el = wp.element.createElement;
	var useSelect = wp.data.useSelect;

	function areaSlug( blocks ) {
		for ( var i = 0; i < blocks.length; i++ ) {
			var b = blocks[ i ];
			if ( 'core/query' !== b.name ) {
				continue;
			}
			var tax = ( b.attributes.query && b.attributes.query.taxQuery ) || {};
			var ids = tax.laborde_area || ( tax.include && tax.include.laborde_area ) || [];
			return ids.length ? slugs[ ids[ 0 ] ] || '' : '';
		}
		return '';
	}

	var withAreaClass = wp.compose.createHigherOrderComponent( function ( BlockListBlock ) {
		return function ( props ) {
			var isArea = 'core/details' === props.name && / lm-area /.test( ' ' + ( props.attributes.className || '' ) + ' ' );
			var slug = useSelect(
				function ( select ) {
					return isArea ? areaSlug( select( 'core/block-editor' ).getBlocks( props.clientId ) ) : '';
				},
				[ isArea, props.clientId ]
			);
			if ( ! slug ) {
				return el( BlockListBlock, props );
			}
			return el( BlockListBlock, Object.assign( {}, props, {
				className: ( props.className ? props.className + ' ' : '' ) + 'lm-area--' + slug,
			} ) );
		};
	}, 'withLabordeAreaClass' );

	wp.hooks.addFilter( 'editor.BlockListBlock', 'laborde/area-class', withAreaClass );
}( window.wp, window.labordeAreaSlugs ) );
