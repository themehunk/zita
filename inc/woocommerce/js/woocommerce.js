jQuery( function ( $ ) {
	$( document.body ).on( 'click', 'form.cart button.plus, form.cart button.minus', function () {
		var $qty = $( this ).siblings( '.quantity' ).find( '.qty' ),
			value = parseFloat( $qty.val() ) || 0,
			max = parseFloat( $qty.attr( 'max' ) ),
			min = parseFloat( $qty.attr( 'min' ) ) || 0,
			step = parseFloat( $qty.attr( 'step' ) ) || 1,
			decimals = ( String( step ).split( '.' )[ 1 ] || '' ).length;

		value += $( this ).hasClass( 'plus' ) ? step : -step;
		if ( ! isNaN( max ) ) {
			value = Math.min( value, max );
		}
		value = Math.max( value, min );
		// WooCommerce and extensions listen for "change".
		$qty.val( value.toFixed( decimals ) ).trigger( 'change' );
	} );
} );
