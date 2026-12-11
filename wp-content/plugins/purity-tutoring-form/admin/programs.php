<?php
/**
 * Programs Management UI.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Handle form submission
if ( isset( $_POST['ptf_add_program'] ) && check_admin_referer( 'ptf_add_program_action' ) ) {
    $data = [
        'name'          => sanitize_text_field( $_POST['program_name'] ),
        'description'   => sanitize_textarea_field( $_POST['program_desc'] ),
        'duration'      => sanitize_text_field( $_POST['program_duration'] ),
        'status'        => sanitize_text_field( $_POST['program_status'] ),
        'display_order' => intval( $_POST['program_order'] ),
    ];
    PTF_Programs::insert( $data );
    echo '<div class="notice notice-success is-dismissible"><p>Program added successfully.</p></div>';
}

// Handle delete
if ( isset( $_GET['action'] ) && $_GET['action'] === 'delete' && isset( $_GET['id'] ) ) {
    PTF_Programs::delete( intval( $_GET['id'] ) );
    echo '<div class="notice notice-success is-dismissible"><p>Program deleted successfully.</p></div>';
}

$programs = PTF_Programs::get_all();
?>

<div class="wrap">
    <h1>Purity Tutoring - Programs</h1>

    <table class="wp-list-table widefat fixed striped">
        <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Duration</th>
                <th>Status</th>
                <th>Order</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ( ! empty( $programs ) ) : ?>
                <?php foreach ( $programs as $prog ) : ?>
                    <tr>
                        <td><?php echo esc_html( $prog->name ); ?></td>
                        <td><?php echo esc_html( $prog->description ); ?></td>
                        <td><?php echo esc_html( $prog->duration ); ?></td>
                        <td><?php echo esc_html( $prog->status ); ?></td>
                        <td><?php echo esc_html( $prog->display_order ); ?></td>
                        <td>
                            <a href="?page=ptf-programs&action=delete&id=<?php echo $prog->id; ?>" onclick="return confirm('Are you sure?');" class="button button-small">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="6">No programs found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <hr>
    <h2>Add New Program</h2>
    <form method="post" action="">
        <?php wp_nonce_field( 'ptf_add_program_action' ); ?>
        <table class="form-table">
            <tr valign="top">
                <th scope="row">Program Name</th>
                <td><input type="text" name="program_name" required class="regular-text" /></td>
            </tr>
            <tr valign="top">
                <th scope="row">Short Description</th>
                <td><textarea name="program_desc" class="regular-text"></textarea></td>
            </tr>
            <tr valign="top">
                <th scope="row">Duration</th>
                <td><input type="text" name="program_duration" class="regular-text" /></td>
            </tr>
            <tr valign="top">
                <th scope="row">Status</th>
                <td>
                    <select name="program_status">
                        <option value="Active">Active</option>
                        <option value="Disabled">Disabled</option>
                    </select>
                </td>
            </tr>
            <tr valign="top">
                <th scope="row">Display Order</th>
                <td><input type="number" name="program_order" value="1" class="small-text" /></td>
            </tr>
        </table>
        <?php submit_button( 'Save Program', 'primary', 'ptf_add_program' ); ?>
    </form>
</div>
