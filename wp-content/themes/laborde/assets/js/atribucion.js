/**
 * Lead source, kept in the browser for the contact form (localStorage "lm_atribucion", 30 days).
 *
 * - landing: first page of the visit on this site; referrer: the external site it came from.
 * - utm_source, utm_medium, utm_campaign, utm_term, utm_content and gclid from the URL.
 * A new visit from outside (another referrer, or new UTMs / gclid in the URL) replaces the
 * stored values: the last campaign that brought the visitor is the one reported.
 *
 * The form (contacto.js) copies these values into its hidden fields, so they arrive in the
 * email to info@labordemarcet.com.
 */
( function () {
	'use strict';

	var KEY = 'lm_atribucion';
	var DAYS = 30;
	var CAMPAIGN = [ 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid' ];

	function read() {
		try {
			var data = JSON.parse( window.localStorage.getItem( KEY ) || 'null' );
			if ( data && data.ts && Date.now() - data.ts < DAYS * 864e5 ) {
				return data;
			}
		} catch ( e ) {}
		return null;
	}

	function write( data ) {
		try {
			window.localStorage.setItem( KEY, JSON.stringify( data ) );
		} catch ( e ) {}
	}

	var params = new URLSearchParams( window.location.search );
	var fromUrl = {};
	var hasCampaign = false;
	CAMPAIGN.forEach( function ( key ) {
		var value = params.get( key );
		if ( value ) {
			fromUrl[ key ] = value.slice( 0, 200 );
			hasCampaign = true;
		}
	} );

	var referrer = '';
	try {
		if ( document.referrer && new URL( document.referrer ).host !== window.location.host ) {
			referrer = document.referrer.slice( 0, 300 );
		}
	} catch ( e ) {}

	var stored = read();
	var landing = ( window.location.origin + window.location.pathname + window.location.search ).slice( 0, 300 );

	if ( ! stored || hasCampaign || referrer ) {
		var data = { ts: Date.now(), landing: landing, referrer: referrer };
		CAMPAIGN.forEach( function ( key ) {
			data[ key ] = fromUrl[ key ] || '';
		} );
		write( data );
	}

	window.labordeAtribucion = read;
}() );
