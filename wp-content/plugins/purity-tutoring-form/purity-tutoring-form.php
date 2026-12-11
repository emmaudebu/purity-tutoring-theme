<?php
/**
 * Plugin Name: Purity Tutoring Enrollment & Consultation Form
 * Plugin URI:  https://puritytutoring.com
 * Description: A custom plugin for enrollment, scheduling, and notifications.
 * Version:     1.0.0
 * Author:      Your Name
 * License:     GPL-2.0+
 * Text Domain: purity-tutoring-form
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

define( 'PTF_VERSION', '1.0.0' );
define( 'PTF_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'PTF_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Autoload includes
$ptf_includes = [
    'includes/class-db.php',
    'includes/class-programs.php',
    'includes/class-submissions.php',
    'includes/class-email.php',
    'includes/class-whatsapp.php',
    'includes/class-admin.php',
    'includes/class-form.php',
    'includes/class-ajax-handler.php',
];

foreach ( $ptf_includes as $file ) {
    if ( file_exists( PTF_PLUGIN_DIR . $file ) ) {
        require_once PTF_PLUGIN_DIR . $file;
    }
}

// Activation Hook
register_activation_hook( __FILE__, [ 'PTF_DB', 'create_tables' ] );

// Initialize components
function ptf_init() {
    if ( is_admin() ) {
        new PTF_Admin();
    }
    new PTF_Form();
    new PTF_Ajax_Handler();
}
add_action( 'plugins_loaded', 'ptf_init' );
