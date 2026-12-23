<?php
include_once(ABSPATH . 'wp-admin/includes/plugin.php');

/**
 * Dismiss the welcome notice for seven days. Runs before output so the cookie can be sent.
 */
function zita_dismiss_welcome_notice() {
	if ( empty( $_GET['notice-disable'] ) || isset( $_COOKIE['zita_thms_time'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only hides a notice in this browser.
		return;
	}
	$expires = time() + WEEK_IN_SECONDS;
	setcookie( 'zita_thms_time', (string) $expires, $expires, COOKIEPATH, COOKIE_DOMAIN );
	$_COOKIE['zita_thms_time'] = (string) $expires;
}
add_action( 'admin_init', 'zita_dismiss_welcome_notice' );

/**
 * Show the welcome notice again after the theme is switched.
 */
function zita_clear_notice_cookie() {
	if ( isset( $_COOKIE['zita_thms_time'] ) && ! headers_sent() ) {
		setcookie( 'zita_thms_time', '', time() - HOUR_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN );
	}
}
add_action( 'admin_notices', 'zita_display_admin_notice' );

// Display admin notice
function zita_display_admin_notice() {
    if ( isset( $_COOKIE['zita_thms_time'] ) || ! current_user_can( 'install_plugins' ) ) {
        return;
    }

     $allowed_pages = array(
        'dashboard',             // index.php
        'themes',                // themes.php
        'plugins',               // plugins.php
        'users',
        'appearance_page_thunk_started' // appearance_page_thunk_started
    );

    // Get the current screen
    $current_screen = get_current_screen();

    // Check if the current screen is one of the allowed pages
    if (!in_array($current_screen->base, $allowed_pages)) {
        return; // Exit if not on an allowed page
    }

     global $current_user;
    $user_id   = $current_user->ID;
    $theme_data  = wp_get_theme();

    if ( get_user_meta( $user_id, esc_html( $theme_data->get( 'TextDomain' ) ) . '_notice_ignore' ) ) {
        return;
    }

// Retrieve the theme support data
    $plugin_data = get_theme_support('recommend-plugins');

// Check if the theme support exists and has the plugin data

    $plugin_data = $plugin_data[0];

    // Get the specific plugin data
    $hunk_companion = isset($plugin_data['zita-site-library']) ? $plugin_data['zita-site-library'] : array();
    $th_shop_mania_pro = isset($hunk_companion['pro-plugin']) ? $hunk_companion['pro-plugin'] : array();

    // Extract the values
    $plugin_pro_slug = isset($th_shop_mania_pro['slug']) ? $th_shop_mania_pro['slug'] : 'zita-pro';
    $plugin_pro_file = isset($th_shop_mania_pro['init']) ? $th_shop_mania_pro['init'] : 'zita-pro/zita-pro';
    $plugin_companion_slug = isset($plugin_data['zita-site-library']['slug']) ? $plugin_data['zita-site-library']['slug'] : 'zita-site-library';
    $plugin_companion_file = isset($plugin_data['zita-site-library']['active_filename']) ? $plugin_data['zita-site-library']['active_filename'] : '';


    // Show admin notice to install or activate the secondary plugin
    $plugin_pro_installed = is_plugin_active($plugin_pro_file);
    $plugin_pro_exists = file_exists(WP_PLUGIN_DIR . '/' . $plugin_pro_file);
    $plugin_companion_installed = is_plugin_active($plugin_companion_file);
    $plugin_companion_exists = file_exists(WP_PLUGIN_DIR . '/' . $plugin_companion_file);

    // Check if 'th-shop-mania-pro' is installed
    $plugin_pro_installed = is_plugin_active($plugin_pro_file);
    $plugin_pro_exists = file_exists(WP_PLUGIN_DIR . '/' . $plugin_pro_file);

 if ((isset($_GET['page']) && $_GET['page'] == 'thunk_started' ) || ((!$plugin_pro_exists && !$plugin_companion_exists) ||($plugin_pro_exists && !$plugin_pro_installed) || (!$plugin_pro_exists && $plugin_companion_exists && !$plugin_companion_installed)) ) {


    if ($plugin_pro_exists) {
        // 'th-shop-mania-pro' is installed
        if ($plugin_pro_installed) {
            // Plugin is activated
            echo '<div class="notice notice-info th-shop-mania-wrapper-banner is-dismissible">
                <div class="left"><h2 class="title">
                     '.sprintf( esc_html__( 'Thank you for installing %1$s - Version %2$s', 'zita' ), esc_html( $theme_data->Name ), esc_html( $theme_data->Version ) ).'</h2>
                    <p>' . esc_html__('To take full advantage of all the features this theme has to offer, please install and activate the ', 'zita') . '<strong>Zita Site Library</strong></p>
                    <button class="button button-primary" id="go-to-starter-sites" data-slug="' . esc_attr($plugin_pro_slug) . '">' . esc_html__('Go to Ready To Import website Templates ', 'zita') . '</button>
                </div>
                <div class="right">
                    <img src="' . esc_url(get_template_directory_uri() . '/lib/notification/banner.png') . '" alt="" />
                </div>
            </div>';
        } else {
            // Plugin is installed but not activated
            echo '<div class="notice notice-info th-shop-mania-wrapper-banner is-dismissible">
                <div class="left">
                    <h2 class="title">
                     '.sprintf( esc_html__( 'Thank you for installing %1$s - Version %2$s', 'zita' ), esc_html( $theme_data->Name ), esc_html( $theme_data->Version ) ).'</h2>
                    <p>' . esc_html__('To take full advantage of all the features this theme has to offer, please install and activate the ', 'zita') . '<strong>Zita Pro</strong></p>
                    <button class="button button-primary" id="activate-th-shop-mania-pro" data-slug="' . esc_attr($plugin_pro_slug) . '"><span>' . esc_html__('Activate', 'zita') . '</span><span class="dashicons dashicons-update loader"></span></button>
                     <button class="button button-primary" id="go-to-starter-sites" data-slug="' . esc_attr($plugin_pro_slug) . '" disabled>' . esc_html__('Go to Ready To Import website Templates ', 'zita') . '</button>
                </div>
                <div class="right">
                    <img src="' . esc_url(get_template_directory_uri() . '/lib/notification/banner.png') . '" alt="" />
                </div>
            </div>';
        }
    } else {
        // 'th-shop-mania-pro' is not installed, check 'zita-site-library'
        $plugin_companion_installed = is_plugin_active($plugin_companion_file);
        $plugin_companion_exists = file_exists(WP_PLUGIN_DIR . '/' . $plugin_companion_file);

        echo '<div class="notice notice-info th-shop-mania-wrapper-banner is-dismissible">
            <div class="left">
                  <h2 class="title">
                     '.sprintf( esc_html__( 'Thank you for installing %1$s - Version %2$s', 'zita' ), esc_html( $theme_data->Name ), esc_html( $theme_data->Version ) ).'</h2>
                    <p>' . esc_html__('To take full advantage of all the features this theme has to offer, please install and activate the ', 'zita') . '<strong>Zita Site Library</strong></p>';

        if ($plugin_companion_exists) {
            if ($plugin_companion_installed) {
                echo '<button class="button button-primary" id="go-to-starter-sites" data-slug="' . esc_attr($plugin_pro_slug) . '">' . esc_html__('Go to Ready To Import website Templates ', 'zita') . '<span class="dashicons dashicons-update loader"></span></button>';
            } else {
                echo '<button class="button button-primary" id="activate-zita-site-library" data-slug="' . esc_attr($plugin_companion_slug) . '"><span>' . esc_html__('Activate', 'zita') . '</span><span class="dashicons dashicons-update loader"></span></button> <button class="button button-primary" id="go-to-starter-sites" data-slug="' . esc_attr($plugin_pro_slug) . '" disabled>' . esc_html__('Go to Ready To Import website Templates ', 'zita') . '</button>';
            }
        } else {
            echo '<button class="button button-primary" id="install-zita-site-library" data-slug="' . esc_attr($plugin_companion_slug) . '"><span>' . esc_html__('Install', 'zita') . '</span><span class="dashicons dashicons-update loader"></span></button><button class="button button-primary" id="go-to-starter-sites" data-slug="' . esc_attr($plugin_pro_slug) . '"disabled >' . esc_html__('Go to Ready To Import website Templates ', 'zita') . '</button>';
        }

        echo '</div>
            <div class="right">
                <img src="' . esc_url(get_template_directory_uri() . '/lib/notification/banner.png') . '" alt="" />
            </div>
            <a href="?notice-disable=1" class="notice-dismiss dashicons dashicons-dismiss dashicons-dismiss-icon"></a>
        </div>';
    }
}
}
// add below line containg anchor a tag indise the banner wrapper if you want to use hide banner if clicks on banner close button permanently.
// <a href="?notice-disable=1"  class="notice-dismiss dashicons dashicons-dismiss dashicons-dismiss-icon"></a>


/**
 * Install a plugin from WordPress.org.
 *
 * @param string $plugin_slug Plugin slug.
 * @return true|WP_Error
 */
function zita_install_custom_plugin( $plugin_slug ) {
	require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
	require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';

	$plugin_info = plugins_api( 'plugin_information', array( 'slug' => $plugin_slug ) );
	if ( is_wp_error( $plugin_info ) ) {
		return $plugin_info;
	}

	$skin     = new WP_Ajax_Upgrader_Skin();
	$upgrader = new Plugin_Upgrader( $skin );
	$result   = $upgrader->install( $plugin_info->download_link );
	if ( is_wp_error( $result ) ) {
		return $result;
	}
	if ( ! $result ) {
		$errors = $skin->get_errors();
		return is_wp_error( $errors ) && $errors->has_errors() ? $errors : new WP_Error( 'zita_install_failed', __( 'The plugin could not be installed.', 'zita' ) );
	}
	return true;
}

// AJAX handler for installing and activating plugins.
add_action( 'wp_ajax_zita_install_and_activate_callback', 'zita_install_and_activate_callback' );

/**
 * Install (when needed) and activate the site library or the Pro plugin.
 */
function zita_install_and_activate_callback() {
	check_ajax_referer( 'thactivatenonce', 'security' );

	if ( ! current_user_can( 'activate_plugins' ) ) {
		wp_send_json_error( array( 'message' => __( 'You are not allowed to activate plugins.', 'zita' ) ), 403 );
	}

	// Only the plugins this theme offers can be requested.
	$allowed     = array( 'zita-site-library', 'zita-pro' );
	$plugin_slug = isset( $_POST['plugin_slug'] ) ? sanitize_key( $_POST['plugin_slug'] ) : '';
	if ( ! in_array( $plugin_slug, $allowed, true ) ) {
		wp_send_json_error( array( 'message' => __( 'This plugin is not available here.', 'zita' ) ), 400 );
	}

	$plugin_file = $plugin_slug . '/' . $plugin_slug . '.php';
	if ( ! file_exists( WP_PLUGIN_DIR . '/' . $plugin_file ) ) {
		if ( ! current_user_can( 'install_plugins' ) ) {
			wp_send_json_error( array( 'message' => __( 'You are not allowed to install plugins.', 'zita' ) ), 403 );
		}
		$installed = zita_install_custom_plugin( $plugin_slug );
		if ( is_wp_error( $installed ) ) {
			wp_send_json_error( array( 'message' => $installed->get_error_message() ) );
		}
	}

	if ( ! is_plugin_active( $plugin_file ) ) {
		$activated = activate_plugin( $plugin_file );
		if ( is_wp_error( $activated ) ) {
			wp_send_json_error( array( 'message' => $activated->get_error_message() ) );
		}
	}
	wp_send_json_success( array( 'message' => __( 'Plugin activated.', 'zita' ) ) );
}


function zita_admin_script($hook_suffix) {
    // Define the pages where the script should be enqueued
    $allowed_pages = array(
        'index.php',
        'themes.php',
        'plugins.php',
        'users.php',
        'appearance_page_thunk_started'
    );

    // Check if the current page is one of the allowed pages
    if (!in_array($hook_suffix, $allowed_pages)) {
        return;
    }

    // Enqueue styles and scripts only on the allowed pages
    wp_enqueue_style('zita-admin-notify-css', get_template_directory_uri() . '/lib/notification/css/admin.css', array(), ZITA_THEME_VERSION, 'all');
    wp_enqueue_script('zita-notifyjs', get_template_directory_uri() . '/lib/notification/js/notify.js', array('jquery'), ZITA_THEME_VERSION, true);

    // Pass AJAX URL to the script
    wp_localize_script('zita-notifyjs', 'theme_data', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'security' => wp_create_nonce('thactivatenonce'), // Create nonce for security
        'redirectUrl' => esc_url(admin_url('themes.php?page=zita-site-library')) // Generate dynamic URL
    ));
}
add_action('admin_enqueue_scripts', 'zita_admin_script');


// Hook the function to clear the cookie when the theme is switched to
add_action( 'after_switch_theme', 'zita_clear_notice_cookie' );
?>
