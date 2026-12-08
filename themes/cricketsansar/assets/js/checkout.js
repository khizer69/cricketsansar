/**
 * Cart page: the - / + buttons change the quantity input, and the cart
 * updates by itself a moment after the last change (WooCommerce's cart
 * script does the update when "Update cart" is clicked, so this clicks it).
 */
( function ( $ ) {
	'use strict';

	var timer = null;

	var update = function () {
		window.clearTimeout( timer );
		timer = window.setTimeout( function () {
			var button = document.querySelector( '.woocommerce-cart-form [name="update_cart"]' );
			if ( button ) {
				button.disabled = false;
				button.click();
			}
		}, 600 );
	};

	$( document ).on( 'click', '.woocommerce-cart-form [data-cs-qty-step]', function () {
		var input = this.parentNode.querySelector( 'input.qty' );
		if ( ! input ) {
			return;
		}

		var step = parseInt( this.getAttribute( 'data-cs-qty-step' ), 10 );
		var min = input.min !== '' ? parseFloat( input.min ) : 0;
		var max = input.max !== '' ? parseFloat( input.max ) : Infinity;
		var value = ( parseFloat( input.value ) || 0 ) + step;

		value = Math.max( min, Math.min( max, value ) );
		if ( String( value ) === input.value ) {
			return;
		}

		input.value = value;
		$( input ).trigger( 'change' );
		$( this ).closest( '.cs-citem' ).addClass( 'is-updating' );
		update();
	} );

	// Typed quantities update too, once the field loses focus or Enter is pressed.
	$( document ).on( 'change', '.woocommerce-cart-form input.qty', function ( event ) {
		if ( event.originalEvent ) {
			$( this ).closest( '.cs-citem' ).addClass( 'is-updating' );
			update();
		}
	} );

	// The coupon field is part of the cart form: Enter there applies the coupon, not "Update cart".
	$( document ).on( 'keydown', '.woocommerce-cart-form #coupon_code', function ( event ) {
		if ( 'Enter' === event.key ) {
			event.preventDefault();
			$( '.woocommerce-cart-form [name="apply_coupon"]' ).trigger( 'click' );
		}
	} );
}( jQuery ) );
