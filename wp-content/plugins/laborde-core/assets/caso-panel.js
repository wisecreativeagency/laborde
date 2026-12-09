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
	var SelectControl = wp.components.SelectControl;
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

		var lastGroup = null;
		var children = [];
		Object.keys( config.fields ).forEach( function ( key ) {
			var field = config.fields[ key ];
			var value = data.meta[ key ];
			var set = function ( next ) {
				var meta = {};
				meta[ key ] = next;
				editPost( { meta: Object.assign( {}, data.meta, meta ) } );
			};

			// Group heading ("Cifras", "En prensa"…) before the first field of each group.
			if ( field.group && field.group !== lastGroup ) {
				lastGroup = field.group;
				children.push(
					el( 'p', { key: 'group-' + key, className: 'laborde-panel-group', style: { margin: children.length ? '20px 0 8px' : '0 0 8px', fontSize: '11px', fontWeight: 600, textTransform: 'uppercase' } }, field.group )
				);
			}

			if ( 'boolean' === field.type ) {
				children.push( el( CheckboxControl, {
					key: key,
					label: field.label,
					checked: !! value,
					__nextHasNoMarginBottom: true,
					onChange: function ( checked ) {
						set( !! checked );
					},
				} ) );
				return;
			}
			if ( field.options ) {
				children.push( el( SelectControl, {
					key: key,
					label: field.label,
					value: value || '',
					options: field.options.map( function ( option ) {
						return { value: option, label: option || '—' };
					} ),
					__nextHasNoMarginBottom: true,
					__next40pxDefaultSize: true,
					onChange: set,
				} ) );
				return;
			}
			var isNumber = 'string' !== field.type;
			children.push( el( TextControl, {
				key: key,
				label: field.label,
				type: isNumber ? 'number' : ( 'url' === field.format ? 'url' : 'text' ),
				min: isNumber ? 0 : undefined,
				step: 'integer' === field.type ? 1 : undefined,
				value: isNumber ? ( value ? String( value ) : '' ) : ( value || '' ),
				__nextHasNoMarginBottom: true,
				__next40pxDefaultSize: true,
				onChange: function ( raw ) {
					set( toValue( field.type, raw ) );
				},
			} ) );
		} );

		return el(
			PluginDocumentSettingPanel,
			{ name: 'laborde-datos', title: config.title, initialOpen: true },
			el( 'div', { style: { display: 'flex', flexDirection: 'column', gap: '12px' } }, children )
		);
	}

	registerPlugin( 'laborde-datos-' + ( config.postType || 'caso' ), { render: CasoPanel, icon: { insight: 'media-document', persona: 'groups' }[ config.postType ] || 'awards' } );
} )( window.wp, window.labordeCaso );
