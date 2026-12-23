/* Infinite scroll */
jQuery( function ( $ ) {
	var $source = $( '#loadMore' );
	if ( ! $source.length ) {
		return;
	}
	var next = 2,
		total = parseInt( $source.data( 'total' ), 10 ) || 0,
		busy = false,
		$loader = $( '.inifiniteLoader' ),
		$masonry = $( '.zta-masnory' );

	function finish() {
		$( window ).off( 'scroll.zitaInfinite' );
		$( '.scroll-error' ).html( $( '<p id="no-more" class="text-center" role="status">' ).text( my_ajax_object.no_more ) );
	}

	function load() {
		busy = true;
		$loader.show();
		$.ajax( {
			url: $source.data( 'url' ),
			type: 'POST',
			data: {
				action: 'zita_ajax_script_load_more',
				security: my_ajax_object.ajax_nonce,
				paged: next,
				catid: $source.data( 'catid' ),
				tagid: $source.data( 'tagid' ),
				authorid: $source.data( 'authorid' ),
				yearid: $source.data( 'year' ),
				monthid: $source.data( 'month' ),
				dayid: $source.data( 'day' ),
				search: $source.attr( 'data-search' )
			}
		} ).done( function ( response ) {
			var $posts = $( $.parseHTML( $.trim( response ) ) );
			next++;
			if ( $masonry.length && $.fn.masonry ) {
				$masonry.append( $posts ).masonry( 'appended', $posts );
			} else {
				$( '#main .main-content-row' ).append( $posts );
			}
			if ( next > total ) {
				finish();
			}
			busy = false;
		} ).fail( function () {
			// Stop instead of repeating a failing request on every scroll event.
			$( window ).off( 'scroll.zitaInfinite' );
		} ).always( function () {
			$loader.hide();
		} );
	}

	if ( total > 1 ) {
		$( window ).on( 'scroll.zitaInfinite', function () {
			var remaining = document.documentElement.scrollHeight - window.innerHeight - window.pageYOffset;
			if ( ! busy && next <= total && remaining < 200 ) {
				load();
			}
		} );
	}
} );
