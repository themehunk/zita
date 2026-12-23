<?php
/**
 * The template for displaying all single posts
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#woocommerce
 * @packageWpZita
 */
get_header();
if ( ! class_exists( 'WooCommerce' ) ){
    return;
}
if(is_shop()){
$shop_page_id = get_option( 'woocommerce_shop_page_id' );
$postid=$shop_page_id;	
}else{
$postid=get_the_ID();
}
$page_woo_post_meta_set     = get_post_meta( $postid, 'zita_sidebar_dyn', true );
$page_content_post_meta_set = get_post_meta( $postid, 'zita_content_dyn', true );
$zita_woo_layout            = zita_woo_sidebar_layout( $page_woo_post_meta_set );
?>
<div id="content" class="site-content product <?php echo esc_attr(zita_page_content_layout($page_content_post_meta_set,'')); ?>">
  <div id="container" class="site-container <?php echo esc_attr( $zita_woo_layout ); ?>">
	<div id="primary" class="main content-area">
		<main id="main" class="site-main" role="main">
			<article id="post-<?php the_ID(); ?>" class="zita-article">
		     <?php woocommerce_content(); ?>
		    </article>
		</main>
	</div>
	<?php
	// The shop sidebar is opt-in: shown when Left/Right is chosen for WooCommerce or for this page.
	if ( in_array( $zita_woo_layout, array( 'left', 'right' ), true ) ) {
		get_sidebar();
	}
	?>
  </div>
</div>
<?php get_footer();