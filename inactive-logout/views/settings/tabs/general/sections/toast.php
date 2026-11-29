<?php
/**
 * Toast logout settings section.
 *
 * @package inactive-logout
 */

use Codemanas\InactiveLogout\Helpers\SettingsHelper;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ina_toast_settings       = SettingsHelper::get();
$ina_toast_default        = \Codemanas\InactiveLogout\Toast::getDefaultMessage();
$ina_manual_toast_default = \Codemanas\InactiveLogout\Toast::getDefaultMessage( \Codemanas\InactiveLogout\Toast::REASON_MANUAL );
?>
<div class="ina-settings-section">
    <h4 class="ina-settings-section__title"><?php esc_html_e( 'Toast Logout Settings', 'inactive-logout' ); ?></h4>
    <div class="panel">
        <table class="ina-form-tbl form-table">
            <tbody>
            <tr>
                <th scope="row"><label for="ina_show_toast_notification"><?php esc_html_e( 'Display Logout Toast Notification', 'inactive-logout' ); ?></label></th>
                <td>
                    <input name="ina_show_toast_notification" type="checkbox" id="ina_show_toast_notification" <?php checked( ! empty( $ina_toast_settings['show_toast_notification'] ) ); ?> value="1">
                    <p class="description">
						<?php esc_html_e( 'Enable this to show a notification informing the user that they have been logged out due to inactivity. Only works Logout with Redirect.', 'inactive-logout' ); ?>
                        <button type="button" class="button-link ina-trigger-front-toast-notification"><?php esc_html_e( 'Try it out!', 'inactive-logout' ); ?></button>
                    </p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="ina_after_redirection_toast_message"><?php esc_html_e( 'Toast Message', 'inactive-logout' ); ?></label></th>
                <td>
                    <input class="regular-text" style="width: 100%;" name="ina_after_redirection_toast_message" type="text" id="ina_after_redirection_toast_message" maxlength="200" value="<?php echo ! empty( $ina_toast_settings['after_redirection_toast_message'] ) ? esc_attr( $ina_toast_settings['after_redirection_toast_message'] ) : esc_attr( $ina_toast_default ); ?>">
                    <p class="description"><?php esc_html_e( 'Replace your message here; which is displayed in a toast notification confirming successful logout whenever an inactive user is automatically logged out (Applicable only when "Show Logout Toast Message" is enabled)', 'inactive-logout' ); ?></p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="ina_show_manual_logout_toast_notification"><?php esc_html_e( 'Display Manual Logout Toast Notification', 'inactive-logout' ); ?></label></th>
                <td>
                    <input name="ina_show_manual_logout_toast_notification" type="checkbox" id="ina_show_manual_logout_toast_notification" <?php checked( ! empty( $ina_toast_settings['show_manual_logout_toast_notification'] ) ); ?> value="1">
                    <p class="description"><?php esc_html_e( 'Enable this to show a notification when a user logs out from wp-admin, the frontend, or a logout hook.', 'inactive-logout' ); ?></p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="ina_manual_logout_toast_message"><?php esc_html_e( 'Manual Logout Toast Message', 'inactive-logout' ); ?></label></th>
                <td>
                    <input class="regular-text" style="width: 100%;" name="ina_manual_logout_toast_message" type="text" id="ina_manual_logout_toast_message" maxlength="200" value="<?php echo ! empty( $ina_toast_settings['manual_logout_toast_message'] ) ? esc_attr( $ina_toast_settings['manual_logout_toast_message'] ) : esc_attr( $ina_manual_toast_default ); ?>">
                    <p class="description"><?php esc_html_e( 'Replace your message here; which is displayed after a manual logout (Applicable only when "Display Manual Logout Toast Notification" is enabled)', 'inactive-logout' ); ?></p>
                </td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
