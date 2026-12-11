<?php
/**
 * Schedules Data Model.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class PTF_Schedules {
    public static function get_all() {
        global $wpdb;
        $table = $wpdb->prefix . 'purity_schedules';
        return $wpdb->get_results( "SELECT * FROM {$table} ORDER BY date ASC, start_time ASC" );
    }

    public static function get_by_program( $program_id ) {
        global $wpdb;
        $table = $wpdb->prefix . 'purity_schedules';
        // Only return available ones where date is in future
        return $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$table} WHERE program_id = %d AND status = 'Available' AND date >= CURDATE() ORDER BY date ASC, start_time ASC", $program_id ) );
    }

    public static function get_by_id( $id ) {
        global $wpdb;
        $table = $wpdb->prefix . 'purity_schedules';
        return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", $id ) );
    }

    public static function insert( $data ) {
        global $wpdb;
        $table = $wpdb->prefix . 'purity_schedules';
        $wpdb->insert( $table, $data );
        return $wpdb->insert_id;
    }

    public static function update( $id, $data ) {
        global $wpdb;
        $table = $wpdb->prefix . 'purity_schedules';
        return $wpdb->update( $table, $data, [ 'id' => $id ] );
    }

    public static function delete( $id ) {
        global $wpdb;
        $table = $wpdb->prefix . 'purity_schedules';
        return $wpdb->delete( $table, [ 'id' => $id ] );
    }
}
