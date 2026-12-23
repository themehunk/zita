<?php
/**
 *Sidebar Function for Zita Theme
 */
if ( ! function_exists( 'zita_sidebar_layout' ) ){
function zita_sidebar_layout($page_post_meta_set='default', $default='right'){
    $default_layout = get_theme_mod('zita_sidebar_default_layout', $default );
    $page_layout = get_theme_mod('zita_sidebar_page_layout','default' );
    $blog_layout = get_theme_mod('zita_sidebar_blog_layout','default');
    $archive_layout = get_theme_mod('zita_sidebar_archive_layout','default' );
    $woo_layout = get_theme_mod('zita_sidebar_woo_layout','default' );
    $singleproduct_layout = get_theme_mod('zita_single_sidebar_disable',true);
    $layout='';
if($page_post_meta_set=='default' || $page_post_meta_set==''){
    if((is_home()) && ($blog_layout!=='default')){
       $layout = $blog_layout;
    }
    elseif(is_page() && $page_layout!=='default'){
     $layout = $page_layout;
    }
    elseif((is_single() || is_archive()) && (class_exists( 'WooCommerce' ) && !is_woocommerce() && !is_product()) && $archive_layout!=='default'){
        $layout = $archive_layout;
    }
    elseif((class_exists( 'WooCommerce' )) && (is_woocommerce() || is_checkout() || is_cart() || is_account_page()) && $woo_layout!=='default'){
        $layout = $woo_layout;
    }
    elseif((class_exists( 'WooCommerce' )) && (is_product()) && ($singleproduct_layout ==true)){
    $layout = 'no-sidebar';
    }
    else{
    $layout = $default_layout;
    }   
    return apply_filters( 'zita_sidebar_layout', $layout, $default ); 
  }else{
   if(is_home() && $blog_layout!=='default'){
       $layout = $blog_layout;
    }
   elseif(is_page()){
       $layout = $page_post_meta_set;
    }
   elseif((is_single() || is_archive())){
       $layout = $page_post_meta_set;
    } 
   elseif((class_exists( 'WooCommerce' )) && (is_woocommerce() || is_checkout() || is_cart() || is_account_page())){
       $layout = $page_post_meta_set;
    }
   
   else{
       $layout = $default_layout;
    }
    return apply_filters( 'zita_sidebar_layout',$layout); 
   }
 }
}

if ( ! function_exists( 'zita_woo_sidebar_layout' ) ) {
	/**
	 * Sidebar layout for shop, product archive and product pages.
	 *
	 * Only an explicit choice (page setting, or the WooCommerce sidebar option) adds a
	 * sidebar. Otherwise the content uses the full width.
	 *
	 * @since 1.8.0
	 * @param string $page_setting Value of the zita_sidebar_dyn post meta.
	 * @return string left, right or no-sidebar.
	 */
	function zita_woo_sidebar_layout( $page_setting = '' ) {
		$choices = array( 'left', 'right', 'no-sidebar' );
		$layout  = 'no-sidebar';
		if ( in_array( $page_setting, $choices, true ) ) {
			$layout = $page_setting;
		} elseif ( ! is_product() || ! get_theme_mod( 'zita_single_sidebar_disable', true ) ) {
			$option = get_theme_mod( 'zita_sidebar_woo_layout', 'default' );
			$layout = in_array( $option, $choices, true ) ? $option : 'no-sidebar';
		}
		return apply_filters( 'zita_sidebar_layout', $layout, '' );
	}
}
