<?php
/**
 * Admin Menu and Routing.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class PTF_Admin {

    public function __construct() {
        add_action( 'admin_menu', [ $this, 'add_admin_menus' ] );
        add_action( 'admin_init', [ $this, 'register_settings' ] );
        add_action( 'admin_init', [ $this, 'handle_export' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_assets' ] );
    }

    public function add_admin_menus() {
        add_menu_page(
            'Purity Tutoring',
            'Purity Tutoring',
            'manage_options',
            'ptf-submissions',
            [ $this, 'render_submissions_page' ],
            'dashicons-clipboard',
            30
        );

        add_submenu_page(
            'ptf-submissions',
            'Submissions',
            'Submissions',
            'manage_options',
            'ptf-submissions',
            [ $this, 'render_submissions_page' ]
        );

        add_submenu_page(
            'ptf-submissions',
            'Programs',
            'Programs',
            'manage_options',
            'ptf-programs',
            [ $this, 'render_programs_page' ]
        );

        add_submenu_page(
            'ptf-submissions',
            'Settings',
            'Settings',
            'manage_options',
            'ptf-settings',
            [ $this, 'render_settings_page' ]
        );
    }

    public function handle_export() {
        if ( isset( $_GET['ptf_export_submissions'] ) && current_user_can( 'manage_options' ) ) {
            $submissions = PTF_Submissions::get_all();
            
            header( 'Content-Type: text/csv; charset=utf-8' );
            header( 'Content-Disposition: attachment; filename=purity_tutoring_submissions_' . date('Y-m-d') . '.csv' );
            
            $output = fopen( 'php://output', 'w' );
            fputcsv( $output, [ 'ID', 'Date Submitted', 'First Name', 'Last Name', 'Email', 'Phone', 'Program', 'Preferred Date', 'Status' ] );
            
            foreach ( $submissions as $sub ) {
                $prog = PTF_Programs::get_by_id( $sub->program_id );
                $prog_name = $prog ? $prog->name : 'Unknown';
                fputcsv( $output, [
                    $sub->submission_id,
                    $sub->created_at,
                    $sub->first_name,
                    $sub->last_name,
                    $sub->email,
                    $sub->phone,
                    $prog_name,
                    $sub->preferred_date,
                    $sub->status
                ] );
            }
            fclose( $output );
            exit;
        }
    }

    public function register_settings() {
        register_setting( 'ptf_settings_group', 'ptf_notification_email' );
        register_setting( 'ptf_settings_group', 'ptf_cc_emails' );
        register_setting( 'ptf_settings_group', 'ptf_enable_email' );
        register_setting( 'ptf_settings_group', 'ptf_email_format' );
        register_setting( 'ptf_settings_group', 'ptf_email_subject' );
        register_setting( 'ptf_settings_group', 'ptf_email_body' );

        register_setting( 'ptf_settings_group', 'ptf_whatsapp_number' );
        register_setting( 'ptf_settings_group', 'ptf_enable_whatsapp' );
        register_setting( 'ptf_settings_group', 'ptf_whatsapp_provider' );
        register_setting( 'ptf_settings_group', 'ptf_whatsapp_api_url' );
        register_setting( 'ptf_settings_group', 'ptf_whatsapp_api_key' );
    }

    public function enqueue_admin_assets( $hook ) {
        if ( strpos( $hook, 'ptf-' ) === false ) {
            return;
        }
        // Enqueue any admin-specific CSS/JS if needed.
    }

    public function render_submissions_page() {
        require_once PTF_PLUGIN_DIR . 'admin/submissions.php';
    }

    public function render_programs_page() {
        require_once PTF_PLUGIN_DIR . 'admin/programs.php';
    }

    public function render_settings_page() {
        require_once PTF_PLUGIN_DIR . 'admin/settings.php';
    }
}
