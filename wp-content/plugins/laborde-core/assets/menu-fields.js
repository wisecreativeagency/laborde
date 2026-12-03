/**
 * Appearance → Menus: photo picker for the megamenu fields (includes/menu-fields.php).
 * Delegated, so it also works on items added after the page loaded.
 */
( function ( $ ) {
	var frame;

	$( document ).on( 'click', '.laborde-menu-photo__choose', function ( e ) {
		e.preventDefault();
		var box = $( this ).closest( '.laborde-menu-photo' );
		frame = wp.media( {
			title: 'Elegir foto',
			button: { text: 'Usar esta foto' },
			library: { type: 'image' },
			multiple: false,
		} );
		frame.on( 'select', function () {
			var file = frame.state().get( 'selection' ).first().toJSON();
			var url = file.sizes && file.sizes.thumbnail ? file.sizes.thumbnail.url : file.url;
			box.find( '.laborde-menu-photo__id' ).val( file.id ).trigger( 'change' );
			box.find( '.laborde-menu-photo__preview' ).attr( 'src', url ).show();
			box.find( '.laborde-menu-photo__remove' ).show();
		} );
		frame.open();
	} );

	$( document ).on( 'click', '.laborde-menu-photo__remove', function ( e ) {
		e.preventDefault();
		var box = $( this ).closest( '.laborde-menu-photo' );
		box.find( '.laborde-menu-photo__id' ).val( '' ).trigger( 'change' );
		box.find( '.laborde-menu-photo__preview' ).attr( 'src', '' ).hide();
		$( this ).hide();
	} );
} )( jQuery );
