/**
 * "Datos del caso" / "Datos del insight" panel in the block editor sidebar (fields come from PHP).
 * Text inputs for the display lines, number inputs for superficie / importe (0 = empty).
 * Sector, operación and zona are taxonomies: WordPress shows their checkbox panels itself.
 * No build step.
 */
( function ( wp, config ) {
	if ( ! wp || ! config ) {
		return;
	}
	var el = wp.element.createElement;
	var registerPlugin = wp.plugins.registerPlugin;
	var PluginDocumentSettingPanel = ( wp.editor && wp.editor.PluginDocumentSettingPanel ) || ( wp.editPost && wp.editPost.PluginDocumentSettingPanel );
	var TextControl = wp.components.TextControl;
	var CheckboxControl = wp.components.CheckboxControl;
	var useSelect = wp.data.useSelect;
	var useDispatch = wp.data.useDispatch;

	function toValue( type, raw ) {
		if ( 'string' === type ) {
			return raw;
		}
		if ( '' === raw || null === raw || undefined === raw ) {
			return 0;
		}
		var n = 'integer' === type ? parseInt( raw, 10 ) : parseFloat( raw );
		return isNaN( n ) || n < 0 ? 0 : n;
	}

	function CasoPanel() {
		var data = useSelect( function ( select ) {
			var editor = select( 'core/editor' );
			return {
				postType: editor.getCurrentPostType(),
				meta: editor.getEditedPostAttribute( 'meta' ) || {},
			};
		}, [] );
		var editPost = useDispatch( 'core/editor' ).editPost;

		if ( ( config.postType || 'caso' ) !== data.postType ) {
			return null;
		}

		return el(
			PluginDocumentSettingPanel,
			{ name: 'laborde-datos', title: config.title, initialOpen: true },
			Object.keys( config.fields ).map( function ( key ) {
				var field = config.fields[ key ];
				var value = data.meta[ key ];
				if ( 'boolean' === field.type ) {
					return el( CheckboxControl, {
						key: key,
						label: field.label,
						checked: !! value,
						__nextHasNoMarginBottom: true,
						onChange: function ( checked ) {
							var meta = {};
							meta[ key ] = !! checked;
							editPost( { meta: Object.assign( {}, data.meta, meta ) } );
						},
					} );
				}
				var isNumber = 'string' !== field.type;
				return el( TextControl, {
					key: key,
					label: field.label,
					type: isNumber ? 'number' : 'text',
					min: isNumber ? 0 : undefined,
					step: 'integer' === field.type ? 1 : undefined,
					value: isNumber ? ( value ? String( value ) : '' ) : ( value || '' ),
					__nextHasNoMarginBottom: true,
					__next40pxDefaultSize: true,
					onChange: function ( raw ) {
						var meta = {};
						meta[ key ] = toValue( field.type, raw );
						editPost( { meta: Object.assign( {}, data.meta, meta ) } );
					},
				} );
			} )
		);
	}

	registerPlugin( 'laborde-datos-' + ( config.postType || 'caso' ), { render: CasoPanel, icon: { insight: 'media-document', persona: 'groups' }[ config.postType ] || 'awards' } );
} )( window.wp, window.labordeCaso );
