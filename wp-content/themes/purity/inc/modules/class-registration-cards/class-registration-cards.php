<?php
/**
 * Class Registration Cards module (formerly the class-registration-cards plugin).
 * Creates a dynamic Class Registration / Course Cards section via shortcode.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CRC_PLUGIN_DIR', trailingslashit( __DIR__ ) );
define( 'CRC_PLUGIN_URL', get_template_directory_uri() . '/inc/modules/class-registration-cards/' );
define( 'CRC_VERSION', '1.0.0' );

// Include necessary files
require_once CRC_PLUGIN_DIR . 'includes/class-post-type.php';
require_once CRC_PLUGIN_DIR . 'includes/class-settings.php';
require_once CRC_PLUGIN_DIR . 'includes/class-meta-boxes.php';
require_once CRC_PLUGIN_DIR . 'includes/class-shortcode.php';
require_once CRC_PLUGIN_DIR . 'includes/class-assets.php';

/**
 * Initialize the plugin
 */
function crc_init_plugin() {
	new CRC_Post_Type();
	new CRC_Settings();
	new CRC_Meta_Boxes();
	new CRC_Shortcode();
	new CRC_Assets();
}
crc_init_plugin();
