<?php
/**
 * Block editor integration.
 *
 * Exposes the Customizer colors and container width to blocks through the native
 * theme.json data layer, so the editor and the front end share one set of values.
 *
 * @package Zita
 * @since 1.8.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme color palette, taken from Customizer > Global Colors.
 *
 * @return array[]
 */
function zita_editor_palette() {
	$primary = get_theme_mod( 'zita_theme_clr', '#006799' );
	$colors  = array(
		'zita-primary' => array( __( 'Theme Color', 'zita' ), $primary ),
		'zita-link'    => array( __( 'Link', 'zita' ), get_theme_mod( 'zita_link_clr', '' ) ),
		'zita-text'    => array( __( 'Text', 'zita' ), get_theme_mod( 'zita_text_clr', '' ) ),
		'zita-title'   => array( __( 'Title', 'zita' ), get_theme_mod( 'zita_title_clr', '' ) ),
	);
	$default = array(
		'zita-primary' => '#006799',
		'zita-link'    => $primary,
		'zita-text'    => '#333333',
		'zita-title'   => '#333333',
	);

	$palette = array();
	foreach ( $colors as $slug => $color ) {
		$palette[] = array(
			'slug'  => $slug,
			'name'  => $color[0],
			'color' => $color[1] ? $color[1] : $default[ $slug ],
		);
	}
	return apply_filters( 'zita_editor_palette', $palette );
}

/**
 * Feed the palette and the container width into the theme's theme.json data.
 *
 * @param WP_Theme_JSON_Data $theme_json Theme data (WordPress 6.1+).
 * @return WP_Theme_JSON_Data
 */
function zita_theme_json_data( $theme_json ) {
	$width = absint( get_theme_mod( 'zita_conatiner_width', 1200 ) );
	return $theme_json->update_with(
		array(
			'version'  => 3,
			'settings' => array(
				'color'  => array( 'palette' => zita_editor_palette() ),
				'layout' => array( 'wideSize' => ( $width ? $width : 1200 ) . 'px' ),
			),
		)
	);
}
if ( version_compare( get_bloginfo( 'version' ), '6.6', '>=' ) ) {
	add_filter( 'wp_theme_json_data_theme', 'zita_theme_json_data' );
}

/**
 * Give the editor canvas the Customizer text, title and link colors.
 *
 * @param array $settings Editor settings.
 * @return array
 */
function zita_block_editor_settings( $settings ) {
	$rules = array(
		'body'                     => get_theme_mod( 'zita_text_clr', '' ),
		'.editor-post-title,h1'    => get_theme_mod( 'zita_title_clr', '' ),
		'a:not(.wp-element-button)' => get_theme_mod( 'zita_link_clr', '' ),
	);
	$css   = '';
	foreach ( $rules as $selector => $color ) {
		if ( $color ) {
			$css .= $selector . '{color:' . zita_sanitize_color( $color ) . '}';
		}
	}
	if ( $css ) {
		$settings['styles'][] = array( 'css' => $css );
	}
	return $settings;
}
add_filter( 'block_editor_settings_all', 'zita_block_editor_settings' );
