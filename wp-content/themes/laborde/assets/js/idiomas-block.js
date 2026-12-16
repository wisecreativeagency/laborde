/**
 * Editor side of laborde/idiomas: the languages come from WPML → Languages, so the editor
 * shows a short note in their place (the site renders them on the server, inc/idiomas.php).
 */
( function ( wp ) {
	var el = wp.element.createElement;
	var useBlockProps = wp.blockEditor.useBlockProps;

	wp.blocks.registerBlockType( 'laborde/idiomas', {
		title: 'Selector de idioma (WPML)',
		edit: function () {
			return el(
				'p',
				useBlockProps( { className: 'lm-topbar__lang lm-menu-note' } ),
				'ES | EN (idiomas: WPML → Idiomas)'
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );
