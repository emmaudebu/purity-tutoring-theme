<?php
/**
 * WhatsApp Notification Service.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class PTF_WhatsApp {
    public static function get_redirect_url( $submission_id, $data ) {
        if ( ! get_option( 'ptf_enable_whatsapp' ) ) {
            return false;
        }

        $number = get_option( 'ptf_whatsapp_number' );
        
        if ( empty( $number ) ) {
            PTF_Submissions::update_whatsapp_status( $submission_id, 'Skipped (No Number)' );
            return false;
        }

        // Clean number (remove non-digits, ensuring it starts with country code, e.g., 234)
        $clean_number = preg_replace( '/\D/', '', $number );

        $prog = PTF_Programs::get_by_id( $data['program_id'] );
        $prog_name = $prog ? $prog->name : 'Unknown Program';
        
        $date = $data['preferred_date'];

        $message = "Hello, I just submitted a consultation booking on the purity tutoring website.\n\n";
        $message .= "*Name:* " . $data['first_name'] . " " . $data['last_name'] . "\n";
        $message .= "*Email:* " . $data['email'] . "\n";
        $message .= "*Program:* " . $prog_name . "\n";
        $message .= "*Preferred Date:* " . $date . "\n";
        if ( ! empty( $data['message'] ) ) {
            $message .= "*Message:* " . $data['message'] . "\n";
        }

        $url = 'https://wa.me/' . $clean_number . '?text=' . urlencode( $message );
        
        PTF_Submissions::update_whatsapp_status( $submission_id, 'Redirected to WhatsApp' );
        
        return $url;
    }
}
