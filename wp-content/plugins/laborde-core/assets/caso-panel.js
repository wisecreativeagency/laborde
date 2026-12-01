/**
 * "Datos del caso" panel in the block editor sidebar for the caso post type.
 * Edits the laborde_tipo / laborde_dato / laborde_direccion meta. No build step.
 */
( function ( wp, config ) {
	if ( ! wp || ! config ) {
		return;
	}
	var el = wp.element.createElement;
	var registerPlugin = wp.plugins.registerPlugin;
	var PluginDocumentSettingPanel = ( wp.editor && wp.editor.PluginDocumentSettingPanel ) || ( wp.editPost && wp.editPost.PluginDocumentSettingPanel );
	var TextControl = wp.components.TextControl;
	var useSelect = wp.data.useSelect;
	var useDispatch = wp.data.useDispatch;

	function CasoPanel() {
		var data = useSelect( function ( select ) {
			var editor = select( 'core/editor' );
			return {
				postType: editor.getCurrentPostType(),
				meta: editor.getEditedPostAttribute( 'meta' ) || {},
			};
		}, [] );
		var editPost = useDispatch( 'core/editor' ).editPost;

		if ( 'caso' !== data.postType ) {
			return null;
		}

		return el(
			PluginDocumentSettingPanel,
			{ name: 'laborde-caso-datos', title: config.title, initialOpen: true },
			Object.keys( config.fields ).map( function ( key ) {
				return el( TextControl, {
					key: key,
					label: config.fields[ key ],
					value: data.meta[ key ] || '',
					__nextHasNoMarginBottom: true,
					__next40pxDefaultSize: true,
					onChange: function ( value ) {
						var meta = {};
						meta[ key ] = value;
						editPost( { meta: Object.assign( {}, data.meta, meta ) } );
					},
				} );
			} )
		);
	}

	registerPlugin( 'laborde-caso-datos', { render: CasoPanel, icon: 'awards' } );
} )( window.wp, window.labordeCaso );
