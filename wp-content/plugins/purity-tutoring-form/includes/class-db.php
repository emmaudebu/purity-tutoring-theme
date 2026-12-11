<?php
/**
 * Database schema and creation.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class PTF_DB {

    public static function create_tables() {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();

        $table_programs = $wpdb->prefix . 'purity_programs';
        $table_schedules = $wpdb->prefix . 'purity_schedules';
        $table_submissions = $wpdb->prefix . 'purity_submissions';

        $sql = "
        CREATE TABLE $table_programs (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            name varchar(255) NOT NULL,
            description text,
            duration varchar(100),
            status varchar(50) DEFAULT 'Active' NOT NULL,
            display_order int(4) DEFAULT 1 NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY  (id)
        ) $charset_collate;

        CREATE TABLE $table_schedules (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            program_id mediumint(9) NOT NULL,
            date date NOT NULL,
            session varchar(100) NOT NULL,
            start_time varchar(50),
            end_time varchar(50),
            available_seats int(4) DEFAULT 0,
            booked_seats int(4) DEFAULT 0,
            status varchar(50) DEFAULT 'Available' NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY  (id)
        ) $charset_collate;

        CREATE TABLE $table_submissions (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            submission_id varchar(50) NOT NULL,
            first_name varchar(100) NOT NULL,
            last_name varchar(100) NOT NULL,
            email varchar(100) NOT NULL,
            phone varchar(100) NOT NULL,
            program_id mediumint(9) NOT NULL,
            schedule_id mediumint(9) NOT NULL,
            preferred_date date,
            preferred_session varchar(100),
            message text,
            status varchar(50) DEFAULT 'New' NOT NULL,
            email_status varchar(50) DEFAULT 'Pending',
            whatsapp_status varchar(50) DEFAULT 'Pending',
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY  (id),
            UNIQUE KEY submission_id (submission_id)
        ) $charset_collate;
        ";

        require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
        dbDelta( $sql );
    }
}
