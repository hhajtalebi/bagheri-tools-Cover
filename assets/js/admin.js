/**
 * Theme settings screen: colour pickers and image selectors.
 */
( function ( $ ) {
	'use strict';

	$( function () {
		if ( $.fn.wpColorPicker ) {
			$( '.bt-color' ).wpColorPicker();
		}

		$( document ).on( 'click', '.bt-image-pick', function ( event ) {
			event.preventDefault();

			const button = $( this );
			const field = button.closest( '.bt-image-field' );
			const input = field.find( '.bt-image-url' );
			const previewWrap = field.next( '.bt-image-preview' );

			const frame = wp.media( {
				title: 'انتخاب تصویر',
				button: { text: 'استفاده از این تصویر' },
				library: { type: 'image' },
				multiple: false
			} );

			frame.on( 'select', function () {
				const attachment = frame.state().get( 'selection' ).first().toJSON();
				input.val( attachment.url );

				if ( previewWrap.length ) {
					previewWrap.find( 'img' ).attr( 'src', attachment.url );
				} else {
					field.after( '<span class="bt-image-preview"><img src="' + attachment.url + '" alt=""></span>' );
				}
			} );

			frame.open();
		} );

		$( document ).on( 'click', '.bt-image-clear', function ( event ) {
			event.preventDefault();

			const field = $( this ).closest( '.bt-image-field' );
			field.find( '.bt-image-url' ).val( '' );
			field.next( '.bt-image-preview' ).remove();
		} );
	} );
} )( jQuery );
