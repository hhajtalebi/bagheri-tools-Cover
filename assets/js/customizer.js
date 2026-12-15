/**
 * Customizer live preview for the site title and tagline.
 */
( function ( $ ) {
	'use strict';

	wp.customize( 'blogname', function ( value ) {
		value.bind( function ( to ) {
			$( '.bt-brand__name' ).text( to );
		} );
	} );

	wp.customize( 'blogdescription', function ( value ) {
		value.bind( function ( to ) {
			$( '.bt-brand__tagline' ).text( to );
		} );
	} );
} )( jQuery );
