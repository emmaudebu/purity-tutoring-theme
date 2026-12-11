<?php
/**
 * Enrollment & Consultation Form module (formerly the purity-tutoring-form plugin).
 * Enrollment, scheduling, and notifications.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

define( 'PTF_VERSION', '1.0.0' );
define( 'PTF_PLUGIN_DIR', trailingslashit( __DIR__ ) );
define( 'PTF_PLUGIN_URL', get_template_directory_uri() . '/inc/modules/purity-tutoring-form/' );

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

// Create tables when the theme is activated (dbDelta is safe on existing tables).
add_action( 'after_switch_theme', [ 'PTF_DB', 'create_tables' ] );

// Initialize components
function ptf_init() {
    if ( is_admin() ) {
        new PTF_Admin();
    }
    new PTF_Form();
    new PTF_Ajax_Handler();
}
ptf_init();
