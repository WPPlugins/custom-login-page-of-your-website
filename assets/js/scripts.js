/**
 * Custom Login Page of Your Website – settings screen.
 *
 * @package CustomLoginPageOfYourWebsite
 */
( function ( $ ) {
	'use strict';

	var l10n = window.webclpL10n || { selected: '', removed: '' };
	var frames = {};

	function speak( message ) {
		if ( message && window.wp && wp.a11y && wp.a11y.speak ) {
			wp.a11y.speak( message, 'polite' );
		}
	}

	function reducedMotion() {
		return window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	}

	$( function () {
		var $type = $( '#webclp_background_type' );
		var $imageRow = $( 'tr.webclp-row--image' );
		var $gradientRow = $( 'tr.webclp-row--gradient' );

		// Color pickers.
		$( '.webclp-color-picker' ).wpColorPicker();

		// Show only the rows that belong to the selected background type.
		// Rows are visible in the HTML, so the page still works without JavaScript.
		function toggleRows( animate ) {
			var value = $type.val();
			var speed = animate && ! reducedMotion() ? 200 : 0;

			$imageRow.toggle( 'image' === value );
			$gradientRow.toggle( 'gradient' === value );

			if ( speed ) {
				$imageRow.add( $gradientRow ).filter( ':visible' ).hide().fadeIn( speed );
			}
		}

		toggleRows( false );
		$type.on( 'change', function () {
			toggleRows( true );
		} );

		// Media library: one frame per target field.
		$( '.webclp-media-select' ).on( 'click', function ( event ) {
			var $button = $( this );
			var target = $button.data( 'target' );

			event.preventDefault();

			if ( ! window.wp || ! wp.media ) {
				return;
			}

			if ( ! frames[ target ] ) {
				frames[ target ] = wp.media( {
					title: $button.data( 'title' ),
					button: { text: $button.data( 'button' ) },
					library: { type: 'image' },
					multiple: false
				} );

				frames[ target ].on( 'select', function () {
					var attachment = frames[ target ].state().get( 'selection' ).first().toJSON();
					$( '#' + target ).val( attachment.url ).trigger( 'change' );
					speak( l10n.selected );
				} );

				// Return focus to the button that opened the modal.
				frames[ target ].on( 'close', function () {
					$button.trigger( 'focus' );
				} );
			}

			frames[ target ].open();
		} );

		$( '.webclp-media-remove' ).on( 'click', function ( event ) {
			var target = $( this ).data( 'target' );

			event.preventDefault();
			$( '#' + target ).val( '' ).trigger( 'change' ).trigger( 'focus' );
			speak( l10n.removed );
		} );
	} );
}( jQuery ) );
