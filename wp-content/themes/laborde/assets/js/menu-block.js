/**
 * Editor side of laborde/menu: the links are managed in Appearance → Menus, so the editor
 * shows a short note in their place (the site renders them on the server, inc/menus.php).
 */
( function ( wp ) {
	var el = wp.element.createElement;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var notes = {
		nav: 'Menú principal: se edita en Apariencia → Menús',
		mega: 'Paneles del megamenú (desplegables): se editan en Apariencia → Menús → Menú principal',
		footer: 'Enlaces: se editan en Apariencia → Menús',
	};

	wp.blocks.registerBlockType( 'laborde/menu', {
		title: 'Menú (Apariencia → Menús)',
		edit: function ( props ) {
			var variant = props.attributes.variant || 'nav';
			return el(
				'div',
				useBlockProps( { className: 'lm-menu-note lm-menu-note--' + variant } ),
				notes[ variant ] || notes.nav
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );
