<?php
/**
 * Admin Settings UI.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="wrap">
    <h1>Purity Tutoring - Form Settings</h1>
    <form method="post" action="options.php">
        <?php settings_fields( 'ptf_settings_group' ); ?>
        <?php do_settings_sections( 'ptf_settings_group' ); ?>

        <h2>Email Notification Settings</h2>
        <table class="form-table">
            <tr valign="top">
                <th scope="row">Enable Email Notifications</th>
                <td>
                    <input type="checkbox" name="ptf_enable_email" value="1" <?php checked( 1, get_option( 'ptf_enable_email' ), true ); ?> />
                </td>
            </tr>
            <tr valign="top">
                <th scope="row">Primary Notification Email</th>
                <td>
                    <input type="email" name="ptf_notification_email" value="<?php echo esc_attr( get_option( 'ptf_notification_email', get_option( 'admin_email' ) ) ); ?>" class="regular-text" />
                </td>
            </tr>
            <tr valign="top">
                <th scope="row">CC Emails (Comma separated)</th>
                <td>
                    <input type="text" name="ptf_cc_emails" value="<?php echo esc_attr( get_option( 'ptf_cc_emails' ) ); ?>" class="regular-text" />
                </td>
            </tr>
            <tr valign="top">
                <th scope="row">Email Format</th>
                <td>
                    <select name="ptf_email_format">
                        <option value="plain" <?php selected( get_option( 'ptf_email_format' ), 'plain' ); ?>>Plain Text</option>
                        <option value="html" <?php selected( get_option( 'ptf_email_format' ), 'html' ); ?>>HTML</option>
                    </select>
                </td>
            </tr>
            <tr valign="top">
                <th scope="row">Email Subject Template</th>
                <td>
                    <?php 
                        $default_subj = 'New Enrollment Request - {program_name} - {first_name} {last_name}';
                    ?>
                    <input type="text" name="ptf_email_subject" value="<?php echo esc_attr( get_option( 'ptf_email_subject', $default_subj ) ); ?>" class="large-text" />
                </td>
            </tr>
            <tr valign="top">
                <th scope="row">Email Body Template<br><small style="font-weight:normal;">Available placeholders:<br><code>{submission_id}</code>, <code>{first_name}</code>, <code>{last_name}</code>, <code>{email}</code>, <code>{phone}</code>, <code>{program_name}</code>, <code>{preferred_date}</code>, <code>{message}</code></small></th>
                <td>
                    <?php 
                        $default_body = "NEW PURITY TUTORING REQUEST\n\nSubmission ID: {submission_id}\n\nStudent Information\n-------------------\nFirst Name: {first_name}\nLast Name: {last_name}\nEmail: {email}\nPhone: {phone}\n\nProgram\n-------------------\n{program_name}\n\nPreferred Date\n-------------------\n{preferred_date}\n\nMessage\n-------------------\n{message}";
                        $body_val = get_option( 'ptf_email_body' );
                        if ( $body_val === false || $body_val === '' ) {
                            $body_val = $default_body;
                        }
                    ?>
                    <textarea name="ptf_email_body" rows="12" class="large-text"><?php echo esc_textarea( $body_val ); ?></textarea>
                </td>
            </tr>
        </table>

        <h2>WhatsApp Notification Settings</h2>
        <table class="form-table">
            <tr valign="top">
                <th scope="row">Enable WhatsApp Notifications</th>
                <td>
                    <input type="checkbox" name="ptf_enable_whatsapp" value="1" <?php checked( 1, get_option( 'ptf_enable_whatsapp' ), true ); ?> />
                </td>
            </tr>
            <tr valign="top">
                <th scope="row">WhatsApp Number (e.g., +234XXXXXXXXXX)</th>
                <td>
                    <input type="text" name="ptf_whatsapp_number" value="<?php echo esc_attr( get_option( 'ptf_whatsapp_number' ) ); ?>" class="regular-text" />
                </td>
            </tr>
            <tr valign="top">
                <th scope="row">WhatsApp Provider</th>
                <td>
                    <select name="ptf_whatsapp_provider">
                        <option value="none" <?php selected( get_option( 'ptf_whatsapp_provider' ), 'none' ); ?>>None / Manual (Click to Chat)</option>
                        <option value="custom_api" <?php selected( get_option( 'ptf_whatsapp_provider' ), 'custom_api' ); ?>>Custom API / Webhook</option>
                    </select>
                </td>
            </tr>
            <tr valign="top">
                <th scope="row">API URL / Webhook Endpoint</th>
                <td>
                    <input type="url" name="ptf_whatsapp_api_url" value="<?php echo esc_attr( get_option( 'ptf_whatsapp_api_url' ) ); ?>" class="regular-text" />
                    <p class="description">Used if Provider is Custom API.</p>
                </td>
            </tr>
            <tr valign="top">
                <th scope="row">API Key / Token (if required)</th>
                <td>
                    <input type="password" name="ptf_whatsapp_api_key" value="<?php echo esc_attr( get_option( 'ptf_whatsapp_api_key' ) ); ?>" class="regular-text" />
                </td>
            </tr>
        </table>

        <?php submit_button(); ?>
    </form>
</div>
