<?php
/**
 * Submissions Management UI.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Handle status update
if ( isset( $_POST['ptf_update_status'] ) && check_admin_referer( 'ptf_update_status_action' ) ) {
    $id = intval( $_POST['submission_id'] );
    $status = sanitize_text_field( $_POST['new_status'] );
    PTF_Submissions::update_status( $id, $status );
    echo '<div class="notice notice-success is-dismissible"><p>Status updated successfully.</p></div>';
}

// Handle delete
if ( isset( $_GET['action'] ) && $_GET['action'] === 'delete' && isset( $_GET['id'] ) ) {
    PTF_Submissions::delete( intval( $_GET['id'] ) );
    echo '<div class="notice notice-success is-dismissible"><p>Submission deleted successfully.</p></div>';
}

$view_id = isset( $_GET['view'] ) ? intval( $_GET['view'] ) : 0;

if ( $view_id > 0 ) : 
    $sub = PTF_Submissions::get_by_id( $view_id );
    if ( ! $sub ) {
        echo '<div class="wrap"><h1>Submission not found</h1></div>';
        return;
    }
    $prog = PTF_Programs::get_by_id( $sub->program_id );
    $prog_name = $prog ? $prog->name : 'Unknown';
    ?>
    <div class="wrap">
        <h1>Submission Details #<?php echo esc_html( $sub->submission_id ); ?></h1>
        <a href="?page=ptf-submissions" class="button">&laquo; Back to List</a>
        
        <table class="form-table">
            <tr><th scope="row">Date Submitted</th><td><?php echo esc_html( $sub->created_at ); ?></td></tr>
            <tr><th scope="row">Name</th><td><?php echo esc_html( $sub->first_name . ' ' . $sub->last_name ); ?></td></tr>
            <tr><th scope="row">Email</th><td><a href="mailto:<?php echo esc_attr( $sub->email ); ?>"><?php echo esc_html( $sub->email ); ?></a></td></tr>
            <tr><th scope="row">Phone / WhatsApp</th><td><?php echo esc_html( $sub->phone ); ?></td></tr>
            <tr><th scope="row">Program</th><td><?php echo esc_html( $prog_name ); ?></td></tr>
            <tr><th scope="row">Preferred Date</th><td><?php echo esc_html( $sub->preferred_date ); ?></td></tr>
            <tr><th scope="row">Message</th><td><?php echo nl2br( esc_html( $sub->message ) ); ?></td></tr>
            <tr><th scope="row">Email Notif Status</th><td><?php echo esc_html( $sub->email_status ); ?></td></tr>
            <tr><th scope="row">WhatsApp Notif Status</th><td><?php echo esc_html( $sub->whatsapp_status ); ?></td></tr>
        </table>

        <hr>
        <h2>Update Status</h2>
        <form method="post" action="?page=ptf-submissions&view=<?php echo $sub->id; ?>">
            <?php wp_nonce_field( 'ptf_update_status_action' ); ?>
            <input type="hidden" name="submission_id" value="<?php echo $sub->id; ?>">
            <select name="new_status">
                <option value="New" <?php selected( $sub->status, 'New' ); ?>>New</option>
                <option value="Contacted" <?php selected( $sub->status, 'Contacted' ); ?>>Contacted</option>
                <option value="Enrolled" <?php selected( $sub->status, 'Enrolled' ); ?>>Enrolled</option>
                <option value="Completed" <?php selected( $sub->status, 'Completed' ); ?>>Completed</option>
                <option value="Cancelled" <?php selected( $sub->status, 'Cancelled' ); ?>>Cancelled</option>
            </select>
            <?php submit_button( 'Update Status', 'primary', 'ptf_update_status', false ); ?>
        </form>
    </div>
    <?php

else :
    $submissions = PTF_Submissions::get_all();
    ?>
    <div class="wrap">
        <h1 class="wp-heading-inline">Purity Tutoring - Submissions</h1>
        <a href="?page=ptf-submissions&ptf_export_submissions=1" class="page-title-action">Export to CSV</a>
        <hr class="wp-header-end">

        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Program</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ( ! empty( $submissions ) ) : ?>
                    <?php foreach ( $submissions as $sub ) : 
                        $prog = PTF_Programs::get_by_id( $sub->program_id );
                        $prog_name = $prog ? $prog->name : 'Unknown';
                    ?>
                        <tr>
                            <td><?php echo esc_html( $sub->created_at ); ?></td>
                            <td><?php echo esc_html( $sub->first_name . ' ' . $sub->last_name ); ?></td>
                            <td><?php echo esc_html( $sub->email ); ?></td>
                            <td><?php echo esc_html( $prog_name ); ?></td>
                            <td><?php echo esc_html( $sub->status ); ?></td>
                            <td>
                                <a href="?page=ptf-submissions&view=<?php echo $sub->id; ?>" class="button button-small">View</a>
                                <a href="?page=ptf-submissions&action=delete&id=<?php echo $sub->id; ?>" onclick="return confirm('Are you sure?');" class="button button-small" style="color:red;">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="6">No submissions found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
