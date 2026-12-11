<?php
/**
 * Frontend Form Rendering.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class PTF_Form {

    public function __construct() {
        add_shortcode( 'purity_tutoring_booking_form', [ $this, 'render_shortcode' ] );
        add_action( 'wp_enqueue_scripts', [ $this, 'register_assets' ] );
    }

    public function register_assets() {
        wp_register_style( 'ptf-style', PTF_PLUGIN_URL . 'public/css/style.css', [], PTF_VERSION );
        wp_register_script( 'ptf-script', PTF_PLUGIN_URL . 'public/js/script.js', [ 'jquery' ], PTF_VERSION, true );
        
        wp_localize_script( 'ptf-script', 'ptf_ajax', [
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'ptf_form_nonce' )
        ] );
    }

    public function render_shortcode() {
        wp_enqueue_style( 'ptf-style' );
        wp_enqueue_script( 'ptf-script' );

        $programs = PTF_Programs::get_active();

        ob_start();
        require PTF_PLUGIN_DIR . 'public/templates/form.php';
        return ob_get_clean();
    }
}
