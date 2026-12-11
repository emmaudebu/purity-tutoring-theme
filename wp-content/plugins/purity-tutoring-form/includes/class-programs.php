<?php
/**
 * Programs Data Model.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class PTF_Programs {
    public static function get_all() {
        global $wpdb;
        $table = $wpdb->prefix . 'purity_programs';
        return $wpdb->get_results( "SELECT * FROM {$table} ORDER BY display_order ASC" );
    }

    public static function get_active() {
        global $wpdb;
        $table = $wpdb->prefix . 'purity_programs';
        return $wpdb->get_results( "SELECT * FROM {$table} WHERE status = 'Active' ORDER BY display_order ASC" );
    }

    public static function get_by_id( $id ) {
        global $wpdb;
        $table = $wpdb->prefix . 'purity_programs';
        return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", $id ) );
    }

    public static function insert( $data ) {
        global $wpdb;
        $table = $wpdb->prefix . 'purity_programs';
        $wpdb->insert( $table, $data );
        return $wpdb->insert_id;
    }

    public static function update( $id, $data ) {
        global $wpdb;
        $table = $wpdb->prefix . 'purity_programs';
        return $wpdb->update( $table, $data, [ 'id' => $id ] );
    }

    public static function delete( $id ) {
        global $wpdb;
        $table = $wpdb->prefix . 'purity_programs';
        return $wpdb->delete( $table, [ 'id' => $id ] );
    }
}
