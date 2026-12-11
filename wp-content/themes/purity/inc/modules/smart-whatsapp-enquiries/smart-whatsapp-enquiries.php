<?php
/**
 * Smart WhatsApp Enquiry Widget module (formerly the smart-whatsapp-enquiries plugin).
 * A guided WhatsApp customer-support button and enquiry system.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define plugin constants
define( 'SWE_VERSION', '1.0.0' );
define( 'SWE_PLUGIN_DIR', trailingslashit( __DIR__ ) );
define( 'SWE_PLUGIN_URL', get_template_directory_uri() . '/inc/modules/smart-whatsapp-enquiries/' );

// Include core plugin class
require_once SWE_PLUGIN_DIR . 'includes/class-plugin.php';

// Initialize the plugin
function run_smart_whatsapp_enquiries() {
	$plugin = SWE_Plugin::get_instance();
}
run_smart_whatsapp_enquiries();

// Seed default subjects when the theme is activated (skipped if any exist).
add_action( 'after_switch_theme', [ 'SWE_Plugin', 'activate' ] );
