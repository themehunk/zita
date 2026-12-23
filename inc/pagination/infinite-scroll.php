<?php 
//**********************/
// Inifinite pagination
//**********************/
function zita_scrolling_ajax(){
global $wp_query;
?>
<div class="infinite-loader"><span class="inifiniteLoader"></span></div>
<div class="scroll-error"></div>

<?php
	$attributes = array(
		'page'  => 1,
		'url'   => admin_url( 'admin-ajax.php' ),
		'total' => (int) $wp_query->max_num_pages,
	);
	if ( is_category() ) {
		$attributes['catid'] = get_queried_object_id();
	} elseif ( is_tag() ) {
		$attributes['tagid'] = get_queried_object_id();
	} elseif ( is_author() ) {
		$attributes['authorid'] = get_queried_object_id();
	} elseif ( is_date() ) {
		$attributes['year']  = (int) get_query_var( 'year' );
		$attributes['month'] = (int) get_query_var( 'monthnum' );
		$attributes['day']   = (int) get_query_var( 'day' );
	} elseif ( is_search() ) {
		$attributes['search'] = get_search_query( false );
	}
	echo '<div id="loadMore" hidden';
	foreach ( $attributes as $name => $value ) {
		printf( ' data-%s="%s"', esc_attr( $name ), esc_attr( $value ) );
	}
	echo '></div>';
}
/*
 * load more script ajax hooks
 */
add_action('wp_ajax_nopriv_zita_ajax_script_load_more', 'zita_ajax_script_load_more');
add_action('wp_ajax_zita_ajax_script_load_more', 'zita_ajax_script_load_more');
/*
 * enqueue js script
 */
add_action( 'wp_enqueue_scripts', 'zita_ajax_enqueue_script' );
/*
 * enqueue js script call back
 */
function zita_ajax_enqueue_script() {
	// Numbered pagination (the default) needs no script.
	if ( 'num' === get_theme_mod( 'zita_blog_post_pagination', 'num' ) ) {
		return;
	}
	wp_enqueue_script( 'script_ajax', get_parent_theme_file_uri() . '/inc/pagination/js/infinite-scroll.js', array( 'jquery' ), ZITA_THEME_VERSION, true );
	wp_localize_script(
		'script_ajax',
		'my_ajax_object',
		array(
			'ajax_url'   => admin_url( 'admin-ajax.php' ),
			'ajax_nonce' => wp_create_nonce( 'zita_load_more_nonce' ),
			'no_more'    => __( 'No more posts to load.', 'zita' ),
		)
	);
}

/**
 * Return the next page of published posts for the archive being viewed.
 */
function zita_ajax_script_load_more() {
	check_ajax_referer( 'zita_load_more_nonce', 'security' );

	$number = function ( $key ) {
		return isset( $_POST[ $key ] ) ? absint( $_POST[ $key ] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- verified above.
	};

	// The page size always comes from the site settings, never from the request.
	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => (int) get_option( 'posts_per_page' ),
		'paged'               => max( 1, $number( 'paged' ) ),
		'ignore_sticky_posts' => true,
	);
	if ( $number( 'catid' ) ) {
		$args['cat'] = $number( 'catid' );
	}
	if ( $number( 'tagid' ) ) {
		$args['tag_id'] = $number( 'tagid' );
	}
	if ( $number( 'authorid' ) ) {
		$args['author'] = $number( 'authorid' );
	}
	foreach ( array( 'yearid' => 'year', 'monthid' => 'monthnum', 'dayid' => 'day' ) as $key => $query_var ) {
		if ( $number( $key ) ) {
			$args[ $query_var ] = $number( $key );
		}
	}
	$search = isset( $_POST['search'] ) ? sanitize_text_field( wp_unslash( $_POST['search'] ) ) : '';
	if ( '' !== $search ) {
		$args['s'] = $search;
		unset( $args['post_type'] );
	}

	$loop = new WP_Query( $args );
	while ( $loop->have_posts() ) {
		$loop->the_post();
		get_template_part( 'template-parts/content', '' !== $search ? 'search' : get_post_format() );
	}
	wp_reset_postdata();
	wp_die();
}
