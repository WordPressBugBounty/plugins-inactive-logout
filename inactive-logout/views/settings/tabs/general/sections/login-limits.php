<?php
/**
 * Login limit settings section.
 *
 * @package inactive-logout
 */

use Codemanas\InactiveLogout\Helpers\ConcurrentLoginHelper;
use Codemanas\InactiveLogout\Helpers\OptionHelper;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ina_login_limit_concurrent = ! empty( OptionHelper::get( '__ina_concurrent_login' ) );
$ina_concurrent_mode        = ConcurrentLoginHelper::getMode();
$ina_concurrent_limit       = ConcurrentLoginHelper::getLimit();
$ina_concurrent_rows_hidden = $ina_login_limit_concurrent ? '' : 'hidden';
$ina_limit_row_hidden       = $ina_login_limit_concurrent && 'logout_all' !== $ina_concurrent_mode ? '' : 'hidden';
?>
<div class="ina-settings-section">
    <h4 class="ina-settings-section__title"><?php esc_html_e( 'Login Limit Settings', 'inactive-logout' ); ?></h4>
    <div class="panel">
        <table class="form-table">
            <tbody>
            <tr>
                <th scope="row"><label for="ina_disable_multiple_login"><?php esc_html_e( 'Prevent Multiple Logins', 'inactive-logout' ); ?></label></th>
                <td>
                    <input name="ina_disable_multiple_login" type="checkbox" id="ina_disable_multiple_login" <?php checked( $ina_login_limit_concurrent ); ?> value="1">
                    <p class="description"><?php esc_html_e( 'This will prevent the same user from logging in at multiple locations.', 'inactive-logout' ); ?></p>
                </td>
            </tr>
            <tr class="ina_concurrent-login-priority-show" <?php echo esc_attr( $ina_concurrent_rows_hidden ); ?>>
                <th scope="row"><?php esc_html_e( 'When the login limit is reached', 'inactive-logout' ); ?></th>
                <td>
                    <div class="ina-login-mode-buttons" role="radiogroup" aria-label="<?php esc_attr_e( 'Concurrent login mode', 'inactive-logout' ); ?>">
                        <span class="ina-login-mode-option">
                            <input type="radio" name="ina_concurrent_login_mode" id="ina_concurrent_login_mode_oldest" value="logout_oldest" <?php checked( $ina_concurrent_mode, 'logout_oldest' ); ?>>
                            <label for="ina_concurrent_login_mode_oldest"><?php esc_html_e( 'Logout Oldest', 'inactive-logout' ); ?></label>
                        </span>
                        <span class="ina-login-mode-option">
                            <input type="radio" name="ina_concurrent_login_mode" id="ina_concurrent_login_mode_all" value="logout_all" <?php checked( $ina_concurrent_mode, 'logout_all' ); ?>>
                            <label for="ina_concurrent_login_mode_all"><?php esc_html_e( 'Logout All', 'inactive-logout' ); ?></label>
                        </span>
                        <span class="ina-login-mode-option">
                            <input type="radio" name="ina_concurrent_login_mode" id="ina_concurrent_login_mode_block" value="block_new" <?php checked( $ina_concurrent_mode, 'block_new' ); ?>>
                            <label for="ina_concurrent_login_mode_block"><?php esc_html_e( 'Block New', 'inactive-logout' ); ?></label>
                        </span>
                    </div>
                    <p class="description"><?php esc_html_e( 'Logout Oldest ends the oldest active session, Logout All ends every other session, and Block New refuses the new login.', 'inactive-logout' ); ?></p>
                </td>
            </tr>
            <tr class="ina_concurrent-login-priority-show ina-concurrent-login-limit-field" <?php echo esc_attr( $ina_limit_row_hidden ); ?>>
                <th scope="row"><label for="ina_concurrent_login_limit"><?php esc_html_e( 'Login Limit', 'inactive-logout' ); ?></label></th>
                <td>
                    <input name="ina_concurrent_login_limit" type="number" min="1" class="regular-text" id="ina_concurrent_login_limit" value="<?php echo esc_attr( $ina_concurrent_limit ); ?>">
                    <p class="description"><?php esc_html_e( 'Number of active sessions an account can have at the same time. (Set individual limit from role based or user based in pro version).', 'inactive-logout' ); ?></p>
                </td>
            </tr>
            </tbody>
        </table>
    </div>
</div>

<?php do_action( 'ina_login_limits_concurrent_settings' ); ?>
