<?php
/**
 * Plugin Name: Webtechee – Elementor Dynamic Widget Builder
 * Plugin URI: https://webtechee.com
 * Description: Build custom Elementor widgets dynamically without writing code.
 * Version: 1.0.0
 * Author: Webtechee
 * Author URI: https://webtechee.com
 * Text Domain: webtechee-edwb
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'WTEDWB_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'WTEDWB_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'WTEDWB_PLUGIN_VERSION', '1.0.0' );

require_once WTEDWB_PLUGIN_PATH . 'includes/Core/WTEDWB_Plugin_Bootstrap.php';

add_action( 'plugins_loaded', function () {
    \WTEDWB\Core\WTEDWB_Plugin_Bootstrap::get_instance();
});
