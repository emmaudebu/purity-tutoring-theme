<?php
/**
 * AJAX Form Submission Handler.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class PTF_Ajax_Handler {

    public function __construct() {
        add_action( 'wp_ajax_ptf_submit_form', [ $this, 'handle_submission' ] );
        add_action( 'wp_ajax_nopriv_ptf_submit_form', [ $this, 'handle_submission' ] );
    }

    public function handle_submission() {
        // Verify Nonce
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'ptf_form_nonce' ) ) {
            wp_send_json_error( 'Security check failed. Please refresh the page.' );
        }

        // Check Honeypot
        if ( ! empty( $_POST['ptf_honeypot'] ) ) {
            wp_send_json_error( 'Spam detected.' );
        }

        // Basic Validation
        $required_fields = [ 'program_id', 'preferred_date', 'first_name', 'last_name', 'email', 'phone', 'consent' ];
        foreach ( $required_fields as $field ) {
            if ( empty( $_POST[$field] ) ) {
                wp_send_json_error( 'Please fill out all required fields.' );
            }
        }

        $email = sanitize_email( $_POST['email'] );
        if ( ! is_email( $email ) ) {
            wp_send_json_error( 'Please enter a valid email address.' );
        }

        // Prepare Data
        $data = [
            'submission_id'     => 'PT-' . date('Ymd-His') . '-' . rand(100,999),
            'first_name'        => sanitize_text_field( $_POST['first_name'] ),
            'last_name'         => sanitize_text_field( $_POST['last_name'] ),
            'email'             => $email,
            'phone'             => sanitize_text_field( $_POST['phone'] ),
            'program_id'        => intval( $_POST['program_id'] ),
            'schedule_id'       => 0, // No longer used
            'preferred_date'    => sanitize_text_field( $_POST['preferred_date'] ), // Can be YYYY-MM-DD
            'preferred_session' => '', // No longer used
            'message'           => sanitize_textarea_field( $_POST['message'] ?? '' ),
            'status'            => 'New',
        ];

        // Insert into Database
        $submission_id = PTF_Submissions::insert( $data );

        // Send Email Notification
        PTF_Email::send( $submission_id, $data );
        
        // Generate WhatsApp Redirect URL
        $whatsapp_url = PTF_WhatsApp::get_redirect_url( $submission_id, $data );

        if ( $whatsapp_url ) {
            wp_send_json_success( [
                'message' => 'Submission successful. Redirecting to WhatsApp...',
                'redirect_url' => $whatsapp_url
            ] );
        }

        wp_send_json_success( [
            'message' => 'Submission successful.',
            'redirect_url' => ''
        ] );
    }
}
