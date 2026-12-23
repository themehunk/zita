<?php
/**
 * Template for displaying search form
 *
 * @package Zita
 * @since 1.0.0
 */
?>
<form role="search" method="get" id="searchform" action="<?php echo esc_url(home_url( '/' )); ?>">
	<div class="form-content">
		<input type="text" aria-label="<?php esc_attr_e( 'Search', 'zita' ); ?>" placeholder="<?php echo esc_attr( get_theme_mod( 'zita_search_placeholder_txt', __( 'search..', 'zita' ) ) ); ?>" name="s" id="s" value="<?php echo get_search_query(); ?>"/>
		<input type="submit" value="<?php echo esc_attr_x( 'Search', 'submit button', 'zita' ); ?>" />
	</div>
</form>

