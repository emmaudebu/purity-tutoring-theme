<?php
/**
 * Schedules Management UI.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Handle form submission
if ( isset( $_POST['ptf_add_schedule'] ) && check_admin_referer( 'ptf_add_schedule_action' ) ) {
    $data = [
        'program_id'     => intval( $_POST['sched_program'] ),
        'date'           => sanitize_text_field( $_POST['sched_date'] ),
        'session'        => sanitize_text_field( $_POST['sched_session'] ),
        'start_time'     => sanitize_text_field( $_POST['sched_start'] ),
        'end_time'       => sanitize_text_field( $_POST['sched_end'] ),
        'available_seats'=> intval( $_POST['sched_seats'] ),
        'status'         => sanitize_text_field( $_POST['sched_status'] ),
    ];
    PTF_Schedules::insert( $data );
    echo '<div class="notice notice-success is-dismissible"><p>Schedule added successfully.</p></div>';
}

// Handle delete
if ( isset( $_GET['action'] ) && $_GET['action'] === 'delete' && isset( $_GET['id'] ) ) {
    PTF_Schedules::delete( intval( $_GET['id'] ) );
    echo '<div class="notice notice-success is-dismissible"><p>Schedule deleted successfully.</p></div>';
}

$schedules = PTF_Schedules::get_all();
$programs = PTF_Programs::get_all();
?>

<div class="wrap">
    <h1>Purity Tutoring - Schedules</h1>

    <table class="wp-list-table widefat fixed striped">
        <thead>
            <tr>
                <th>Program</th>
                <th>Date</th>
                <th>Session</th>
                <th>Time</th>
                <th>Seats (Avail/Booked)</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ( ! empty( $schedules ) ) : ?>
                <?php foreach ( $schedules as $sched ) : 
                    $prog = PTF_Programs::get_by_id( $sched->program_id );
                    $prog_name = $prog ? $prog->name : 'Unknown';
                ?>
                    <tr>
                        <td><?php echo esc_html( $prog_name ); ?></td>
                        <td><?php echo esc_html( $sched->date ); ?></td>
                        <td><?php echo esc_html( $sched->session ); ?></td>
                        <td><?php echo esc_html( $sched->start_time . ' - ' . $sched->end_time ); ?></td>
                        <td><?php echo esc_html( $sched->available_seats . ' / ' . $sched->booked_seats ); ?></td>
                        <td><?php echo esc_html( $sched->status ); ?></td>
                        <td>
                            <a href="?page=ptf-schedules&action=delete&id=<?php echo $sched->id; ?>" onclick="return confirm('Are you sure?');" class="button button-small">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="7">No schedules found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <hr>
    <h2>Add New Schedule</h2>
    <form method="post" action="">
        <?php wp_nonce_field( 'ptf_add_schedule_action' ); ?>
        <table class="form-table">
            <tr valign="top">
                <th scope="row">Program</th>
                <td>
                    <select name="sched_program" required>
                        <option value="">Select a Program</option>
                        <?php foreach ( $programs as $p ) : ?>
                            <option value="<?php echo esc_attr( $p->id ); ?>"><?php echo esc_html( $p->name ); ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr valign="top">
                <th scope="row">Date</th>
                <td><input type="date" name="sched_date" required class="regular-text" /></td>
            </tr>
            <tr valign="top">
                <th scope="row">Session</th>
                <td>
                    <select name="sched_session">
                        <option value="Morning">Morning</option>
                        <option value="Afternoon">Afternoon</option>
                        <option value="Evening">Evening</option>
                        <option value="Flexible">Flexible</option>
                    </select>
                </td>
            </tr>
            <tr valign="top">
                <th scope="row">Start Time</th>
                <td><input type="time" name="sched_start" class="regular-text" /></td>
            </tr>
            <tr valign="top">
                <th scope="row">End Time</th>
                <td><input type="time" name="sched_end" class="regular-text" /></td>
            </tr>
            <tr valign="top">
                <th scope="row">Available Seats</th>
                <td><input type="number" name="sched_seats" value="20" class="small-text" /></td>
            </tr>
            <tr valign="top">
                <th scope="row">Status</th>
                <td>
                    <select name="sched_status">
                        <option value="Available">Available</option>
                        <option value="Full">Full</option>
                        <option value="Disabled">Disabled</option>
                    </select>
                </td>
            </tr>
        </table>
        <?php submit_button( 'Save Schedule', 'primary', 'ptf_add_schedule' ); ?>
    </form>
</div>
