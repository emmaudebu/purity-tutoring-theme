<?php
/**
 * Submissions Data Model.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class PTF_Submissions {
    public static function insert( $data ) {
        global $wpdb;
        $table = $wpdb->prefix . 'purity_submissions';
        $wpdb->insert( $table, $data );
        return $wpdb->insert_id;
    }

    public static function update_status( $id, $status ) {
        global $wpdb;
        $table = $wpdb->prefix . 'purity_submissions';
        return $wpdb->update( $table, [ 'status' => $status ], [ 'id' => $id ] );
    }
    
    public static function update_email_status( $id, $status ) {
        global $wpdb;
        $table = $wpdb->prefix . 'purity_submissions';
        return $wpdb->update( $table, [ 'email_status' => $status ], [ 'id' => $id ] );
    }

    public static function update_whatsapp_status( $id, $status ) {
        global $wpdb;
        $table = $wpdb->prefix . 'purity_submissions';
        return $wpdb->update( $table, [ 'whatsapp_status' => $status ], [ 'id' => $id ] );
    }

    public static function get_all() {
        global $wpdb;
        $table = $wpdb->prefix . 'purity_submissions';
        return $wpdb->get_results( "SELECT * FROM {$table} ORDER BY created_at DESC" );
    }

    public static function get_by_id( $id ) {
        global $wpdb;
        $table = $wpdb->prefix . 'purity_submissions';
        return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", $id ) );
    }
    
    public static function delete( $id ) {
        global $wpdb;
        $table = $wpdb->prefix . 'purity_submissions';
        return $wpdb->delete( $table, [ 'id' => $id ] );
    }
}
