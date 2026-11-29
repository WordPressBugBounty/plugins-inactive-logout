<?php
/**
 * Idle logout settings section.
 *
 * @package inactive-logout
 */

use Codemanas\InactiveLogout\Helpers\OptionHelper;
use Codemanas\InactiveLogout\Helpers\SessionHelper;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ina_idle_override_network  = OptionHelper::get( '__ina_overrideby_multisite_setting' );
$ina_idle_time              = OptionHelper::get( '__ina_logout_time' );
$ina_idle_countdown_enable  = OptionHelper::get( '__ina_disable_countdown' );
$ina_idle_countdown_timeout = OptionHelper::get( '__ina_countdown_timeout' );
$ina_idle_warn_enabled      = OptionHelper::get( '__ina_warn_message_enabled' );
$ina_idle_popup_behaviour   = OptionHelper::get( '__ina_popup_behaviour' );
$ina_idle_debugger          = OptionHelper::get( '__ina_enable_debugger' );
$ina_iframe_activity        = OptionHelper::get( '__ina_iframe_activity' );

$ina_session_length_seconds          = SessionHelper::getLoginLength();
$ina_session_length_hours            = 0 < $ina_session_length_seconds ? (int) ( $ina_session_length_seconds / HOUR_IN_SECONDS ) : 0;
$ina_remember_session_length_seconds = SessionHelper::getRememberLength();
$ina_remember_session_length_days    = 0 < $ina_remember_session_length_seconds ? (int) ( $ina_remember_session_length_seconds / DAY_IN_SECONDS ) : 0;
?>
<div class="ina-settings-section">
    <h4 class="ina-settings-section__title"><?php esc_html_e( 'Idle Logout Settings', 'inactive-logout' ); ?></h4>
    <div class="panel">
        <table class="ina-form-tbl form-table">
            <tbody>
            <?php if ( is_network_admin() ) : ?>
                <tr>
                    <th scope="row"><label for="idle_overrideby_multisite_setting"><?php esc_html_e( 'Override for all sites', 'inactive-logout' ); ?></label></th>
                    <td>
                        <input class="regular-text" name="idle_overrideby_multisite_setting" type="checkbox" id="idle_overrideby_multisite_setting" <?php checked( ! empty( $ina_idle_override_network ) ); ?> value="1">
                        <p class="description"><?php esc_html_e( 'When checked below settings will be effective and used for all sites in the network.', 'inactive-logout' ); ?></p>
                    </td>
                </tr>
            <?php endif; ?>
            <tr>
                <th scope="row"><label for="idle_timeout"><?php esc_html_e( 'Idle Timeout', 'inactive-logout' ); ?></label></th>
                <td>
                    <input class="regular-text ina-idle-timeout-input" name="idle_timeout" min="1" max="1440" type="number" id="idle_timeout" value="<?php echo ! empty( $ina_idle_time ) ? esc_attr( $ina_idle_time / 60 ) : 15; ?>">
                    <i><?php esc_html_e( 'Minute(s)', 'inactive-logout' ); ?></i>
                    <p class="description"><?php esc_html_e( 'Note: When multi-role is activated, the modal will be displayed based on the idle timeout selected for each individual user role.', 'inactive-logout' ); ?></p>
                    <p class="description"><?php esc_html_e( 'Limited to 24 hours i.e 1440 minutes.', 'inactive-logout' ); ?><?php
                    printf(
                        /* translators: 1: Opening link tag, 2: Closing link tag. */
                        esc_html__( ' If these timeouts are not working for you then, %1$sread this post%2$s.', 'inactive-logout' ),
                        '<a target="_blank" href="https://inactive-logout.com/blog/how-to-troubleshoot-idle-timeout-problems">',
                        '</a>'
                    );
                    ?></p>
                </td>
            </tr>
            <tr class="ina-hide-section" <?php echo ! empty( $ina_idle_warn_enabled ) ? 'style="display:none;"' : 'style="display:table-row;"'; ?>>
                <th scope="row"><label for="idle_message_text"><?php esc_html_e( 'Idle Message Content', 'inactive-logout' ); ?></label></th>
                <td>
                    <?php
                    $ina_idle_editor_settings = [
                            'media_buttons' => false,
                            'teeny'         => true,
                            'textarea_rows' => 8,
                    ];
                    $ina_idle_message         = OptionHelper::get( '__ina_logout_message' );
                    $ina_idle_message_content = $ina_idle_message ? $ina_idle_message : '<p>You are being timed-out out due to inactivity. Please choose to stay signed in or to logoff.</p><p>Otherwise, you will be logged off automatically.</p>';
                    wp_editor( $ina_idle_message_content, 'idle_message_text', $ina_idle_editor_settings );
                    ?>
                    <p class="description"><?php esc_html_e( 'Message to be shown when idle timeout screen shows.', 'inactive-logout' ); ?></p>
                </td>
            </tr>
            <tr class="ina-hide-section" <?php echo ! empty( $ina_idle_warn_enabled ) ? 'style="display:none;"' : 'style="display:table-row;"'; ?>>
                <th scope="row"><label for="after_session_logout_message"><?php esc_html_e( 'Session Logout Message', 'inactive-logout' ); ?></label></th>
                <td>
                    <?php
                    $ina_after_logout_editor_settings = [
                            'media_buttons' => false,
                            'teeny'         => true,
                            'textarea_rows' => 5,
                    ];
                    $ina_after_logout_message         = OptionHelper::get( '__ina_after_logout_message' );
                    $ina_after_logout_content         = $ina_after_logout_message ?: '<p>You have been logged out because of inactivity.</p>';
                    wp_editor( $ina_after_logout_content, 'after_session_logout_message', $ina_after_logout_editor_settings );
                    ?>
                    <p class="description"><?php esc_html_e( 'Message to be shown when idle timeout screen shows.', 'inactive-logout' ); ?></p>
                </td>
            </tr>
            <tr class="ina-hide-section" <?php echo ! empty( $ina_idle_warn_enabled ) ? 'style="display:none;"' : 'style="display:table-row;"'; ?>>
                <th scope="row"><label for="idle_countdown_timeout"><?php esc_html_e( 'Timeout Countdown Period', 'inactive-logout' ); ?></label></th>
                <td>
                    <input name="idle_countdown_timeout" type="number" placeholder="10" id="idle_countdown_timeout" value="<?php echo ( ! empty( $ina_idle_countdown_timeout ) ) ? esc_attr( $ina_idle_countdown_timeout ) : ''; ?>">
                    <i><?php esc_html_e( 'Second(s)', 'inactive-logout' ); ?></i>
                    <p class="description"><?php esc_html_e( 'Countdown before the actual logout to the user in a pop-up. If you set this to 0, the countdown will be set to 10 seconds.', 'inactive-logout' ); ?></p>
                </td>
            </tr>
            <tr class="ina-hide-section" <?php echo ! empty( $ina_idle_warn_enabled ) ? 'style="display:none;"' : 'style="display:table-row;"'; ?>>
                <th scope="row"><label for="idle_disable_countdown"><?php esc_html_e( 'Disable Timeout Countdown', 'inactive-logout' ); ?></label></th>
                <td>
                    <input name="idle_disable_countdown" type="checkbox" id="idle_disable_countdown" <?php checked( ! empty( $ina_idle_countdown_enable ) ); ?> value="1">
                    <p class="description"><?php esc_html_e( 'Check this box to immediately logout the user after the idle timeout minute without any timeout grace.', 'inactive-logout' ); ?></p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="ina_show_warn_message_only"><?php esc_html_e( 'Show Popup Message Only', 'inactive-logout' ); ?></label></th>
                <td>
                    <input name="ina_show_warn_message_only" type="checkbox" id="ina_show_warn_message_only" <?php checked( ! empty( $ina_idle_warn_enabled ) ); ?> value="1">
                    <p class="description"><?php esc_html_e( 'This will show the warning message in a pop-up, but the user will not be logged out.', 'inactive-logout' ); ?></p>
                </td>
            </tr>
            <tr class="show_on_warn_message_enabled" <?php echo ! empty( $ina_idle_warn_enabled ) && (int) $ina_idle_warn_enabled === 1 ? 'style="display:table-row;"' : 'style="display:none;"'; ?>>
                <th scope="row"><label for="ina_popup_behaviour"><?php esc_html_e( 'Show Popup Behaviour', 'inactive-logout' ); ?></label></th>
                <td>
                    <select name="ina_popup_behaviour" id="ina_popup_behaviour">
                        <option value="1" <?php selected( ! empty( $ina_idle_popup_behaviour ) && '1' === (string) $ina_idle_popup_behaviour ); ?>><?php esc_html_e( 'Only to Authenticated Users', 'inactive-logout' ); ?></option>
                        <option value="2" <?php selected( ! empty( $ina_idle_popup_behaviour ) && '2' === (string) $ina_idle_popup_behaviour ); ?>><?php esc_html_e( 'To all Users (Non Authenticated users as well)', 'inactive-logout' ); ?></option>
                    </select>
                    <p class="description"><?php esc_html_e( 'You can choose to show this popup for all users or only authenticated users. You can mix this with a bit of redirection from redirection settings.', 'inactive-logout' ); ?></p>
                </td>
            </tr>
            <tr class="show_on_warn_message_enabled" <?php echo ! empty( $ina_idle_warn_enabled ) && (int) $ina_idle_warn_enabled === 1 ? 'style="display:table-row;"' : 'style="display:none;"'; ?>>
                <th scope="row"><label for="ina_show_warn_message"><?php esc_html_e( 'Warning Message Content', 'inactive-logout' ); ?></label></th>
                <td>
                    <?php
                    $ina_warn_editor_settings = [
                            'media_buttons' => false,
                            'teeny'         => true,
                            'textarea_rows' => 15,
                    ];
                    $ina_warn_message         = OptionHelper::get( '__ina_warn_message' );
                    $ina_warn_content         = ! empty( $ina_warn_message ) ? $ina_warn_message : '<h3>' . esc_html__( 'Wakeup !', 'inactive-logout' ) . '</h3><p>' . esc_html__( 'You have been inactive for {wakup_timout}. Press continue to continue browsing.', 'inactive-logout' ) . '</p>';
                    wp_editor( $ina_warn_content, 'ina_show_warn_message', $ina_warn_editor_settings );
                    ?>
                    <p class="description"><?php esc_html_e( 'Use {wakup_timout} to show minutes. This is message that will be shown when inactive.', 'inactive-logout' ); ?></p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="ina_enable_debugger"><?php esc_html_e( 'Enable Countdown?', 'inactive-logout' ); ?></label></th>
                <td>
                    <input name="ina_enable_debugger" type="checkbox" <?php checked( ! empty( $ina_idle_debugger ) ); ?> id="ina_enable_debugger" value="1">
                    <p class="description"><?php esc_html_e( 'This will show a countdown at the bottom of the screen for both backend and frontend users - indicating that the user will be logged out in a defined period.', 'inactive-logout' ); ?></p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="ina_iframe_activity"><?php esc_html_e( 'Treat Iframe Activity as User Activity', 'inactive-logout' ); ?></label></th>
                <td>
                    <input name="ina_iframe_activity" type="checkbox" <?php checked( ! empty( $ina_iframe_activity ) ); ?> id="ina_iframe_activity" value="1">
                    <p class="description"><?php esc_html_e( 'Keeps the session active when the user interacts with an embedded iframe, such as hovering over it, focusing it, or when the embedded page reports activity. Useful for pages containing videos or other embedded content.', 'inactive-logout' ); ?></p>
                    <p class="description"><?php esc_html_e( 'Note: This feature may not work consistently across all embedded content due to cross-origin browser security restrictions. Activity detection depends on what the embedded iframe allows the plugin to access. Hovering over an embedded player may also count as activity, preventing idle logout.', 'inactive-logout' ); ?></p>
                </td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
<div class="ina-settings-section">
    <div class="ina-settings-section__subtitle">
        <h3><?php esc_html_e( 'Session Length Settings', 'inactive-logout' ); ?></h3>
        <p class="description"><?php esc_html_e( 'Control how long users remain logged in to your WordPress site by configuring the default login session duration and the duration of the Remember Me option.', 'inactive-logout' ); ?></p>
    </div>
    <div class="panel">
        <table class="ina-form-tbl form-table">
            <tbody>
            <tr>
                <th scope="row"><label for="ina_session_length"><?php esc_html_e( 'Session Length', 'inactive-logout' ); ?></label></th>
                <td>
                    <input class="regular-text" name="ina_session_length" min="0" max="8760" type="number" id="ina_session_length" value="<?php echo esc_attr( $ina_session_length_hours ); ?>">
                    <i><?php esc_html_e( 'Hour(s)', 'inactive-logout' ); ?></i>
                    <p class="description"><?php esc_html_e( 'Leave 0 to use the WordPress default of 48 hours. Applies when Remember Me is not checked.', 'inactive-logout' ); ?></p>
                    <p class="description"><?php esc_html_e( 'This controls how long the login session lasts, even when the user stays active. It is separate from the idle timeout.', 'inactive-logout' ); ?></p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="ina_remember_session_length"><?php esc_html_e( 'Remember Me Session Length', 'inactive-logout' ); ?></label></th>
                <td>
                    <input class="regular-text" name="ina_remember_session_length" min="0" max="365" type="number" id="ina_remember_session_length" value="<?php echo esc_attr( $ina_remember_session_length_days ); ?>">
                    <i><?php esc_html_e( 'Day(s)', 'inactive-logout' ); ?></i>
                    <p class="description"><?php esc_html_e( 'Leave 0 to use the WordPress default of 14 days. Applies only when Remember Me is checked at login.', 'inactive-logout' ); ?></p>
                </td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
