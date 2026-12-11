<?php
/**
 * Email Notification Service.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class PTF_Email {
    public static function send( $submission_id, $data ) {
        if ( ! get_option( 'ptf_enable_email' ) ) {
            return false;
        }

        $to = get_option( 'ptf_notification_email' );
        if ( empty( $to ) ) {
            return false;
        }

        $cc = get_option( 'ptf_cc_emails' );
        
        $format = get_option( 'ptf_email_format', 'plain' );
        $content_type = ( $format === 'html' ) ? 'text/html' : 'text/plain';
        $headers = [ 'Content-Type: ' . $content_type . '; charset=UTF-8' ];
        
        if ( ! empty( $cc ) ) {
            $headers[] = 'Cc: ' . sanitize_text_field( $cc );
        }

        $prog = PTF_Programs::get_by_id( $data['program_id'] );
        $prog_name = $prog ? $prog->name : 'Unknown Program';
        
        $date = $data['preferred_date'];

        // Default templates
        $default_subj = 'New Enrollment Request - {program_name} - {first_name} {last_name}';
        $default_body = "NEW PURITY TUTORING REQUEST\n\nSubmission ID: {submission_id}\n\nStudent Information\n-------------------\nFirst Name: {first_name}\nLast Name: {last_name}\nEmail: {email}\nPhone: {phone}\n\nProgram\n-------------------\n{program_name}\n\nPreferred Date\n-------------------\n{preferred_date}\n\nMessage\n-------------------\n{message}";

        $subject_template = get_option( 'ptf_email_subject' );
        if ( empty( $subject_template ) ) {
            $subject_template = $default_subj;
        }

        $body_template = get_option( 'ptf_email_body' );
        if ( empty( $body_template ) ) {
            $body_template = $default_body;
        }

        // Replacements map
        $replacements = [
            '{submission_id}'  => $data['submission_id'],
            '{first_name}'     => $data['first_name'],
            '{last_name}'      => $data['last_name'],
            '{email}'          => $data['email'],
            '{phone}'          => $data['phone'],
            '{program_name}'   => $prog_name,
            '{preferred_date}' => $date,
            '{message}'        => $data['message'],
        ];

        $subject = str_replace( array_keys( $replacements ), array_values( $replacements ), $subject_template );
        $body = str_replace( array_keys( $replacements ), array_values( $replacements ), $body_template );
        
        // If HTML format but no tags found, convert newlines for them
        if ( $format === 'html' && strpos( $body, '<' ) === false ) {
            $body = nl2br( $body );
        }

        $sent = wp_mail( $to, $subject, $body, $headers );
        
        if ( $sent ) {
            PTF_Submissions::update_email_status( $submission_id, 'Sent' );
        } else {
            PTF_Submissions::update_email_status( $submission_id, 'Failed' );
        }

        return $sent;
    }
}
