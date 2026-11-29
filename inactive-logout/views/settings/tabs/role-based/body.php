<?php
/**
 * Template for Role based settings
 *
 * @package inactive-logout
 */

use Codemanas\InactiveLogout\Helpers\CompatibilityHelper;
use Codemanas\InactiveLogout\Helpers\OptionHelper;
use Codemanas\InactiveLogout\Helpers\RoleHelper;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$ina_multiuser_timeout_enabled = OptionHelper::get( '__ina_enable_timeout_multiusers' );
$multi_role_enabled            = ! empty( $ina_multiuser_timeout_enabled ) && (int) $ina_multiuser_timeout_enabled === 1;
$ina_multiuser_settings        = $multi_role_enabled ? OptionHelper::get( '__ina_multiusers_settings' ) : array();
$ina_global_concurrent_login   = ! empty( OptionHelper::get( '__ina_concurrent_login' ) );

?>
<?php $result_roles = RoleHelper::all(); ?>
<form method="post" class="ina-form" id="ina-advanced-form" action="?page=inactive-logout&tab=ina-advanced">
    <?php wp_nonce_field( '_nonce_action_save_timeout_adv_settings', '_save_timeout_adv_settings' ); ?>

    <div class="ina-role-settings">
        <div class="ina-role-settings__general">
            <div class="ina-role-settings__option">
                <label for="ina_enable_different_role_timeout"><?php esc_html_e( 'Multi-Role Timeout', 'inactive-logout' ); ?></label>
                <div>
                    <input name="ina_enable_different_role_timeout" type="checkbox" id="ina_enable_different_role_timeout" value="1" <?php checked( $multi_role_enabled ); ?>>
                    <p class="description"><?php esc_html_e( 'This will enable multi-user role timeout functionality.', 'inactive-logout' ); ?></p>
                </div>
            </div>

            <div class="ina-role-settings__option ina-multi-role-table" <?php echo $multi_role_enabled ? '' : 'hidden'; ?>>
                <label for="ina_definetime_specific_userroles"><?php esc_html_e( 'Enable Multi-User Feature', 'inactive-logout' ); ?></label>
                <div>
                    <select class="regular-text ina-combobox-source" id="ina_definetime_specific_userroles" multiple="multiple" name="ina_multiuser_roles[]"
                            data-ina-combobox
                            data-ina-combobox-multiple="true"
                            data-ina-combobox-placeholder="<?php esc_attr_e( 'Select user roles', 'inactive-logout' ); ?>"
                            data-ina-combobox-allow-clear="true">
                        <?php
                        foreach ( $result_roles as $k => $role ) {
                            $selected = RoleHelper::hasMultiUserRole( $k );
                            ?>
                            <option value="<?php echo esc_attr( $k ); ?>" <?php echo ! empty( $selected ) ? 'selected' : false; ?>><?php echo esc_html( $role ); ?></option>
                            <?php
                        }
                        ?>
                    </select>
                    <p class="description">
                        <i><?php esc_html_e( 'This will allow you to define different timeout constraint according to different selected user roles.', 'inactive-logout' ); ?></i>
                    </p>
                </div>
            </div>
        </div>

        <?php if ( ! empty( $ina_multiuser_settings ) ) { ?>
            <div class="ina-role-settings__roles">
                <div class="ina-role-settings__grid ina-multi-role-table" <?php echo $multi_role_enabled ? '' : 'hidden'; ?>>
                    <?php
                    foreach ( $ina_multiuser_settings as $k => $ina_multiuser_setting ) {
                        $role                      = $ina_multiuser_setting['role'];
                        $role_id                   = sanitize_html_class( $role );
                        $disabled_feature          = ! empty( $ina_multiuser_setting['disabled_feature'] );
                        $disabled_concurrent_login = ! empty( $ina_multiuser_setting['disabled_concurrent_login'] );
                        $role_label                = $result_roles[ $role ] ?? $role;

                        /**
                         * Detecting if this is a post that was declared previously
                         * For legacy support only - Will be removed soon.
                         */
                        $legacy_url = ! empty( $ina_multiuser_setting['redirect_page'] ) ? get_permalink( $ina_multiuser_setting['redirect_page'] ) : '';
                        ?>
                        <div class="ina-role-settings__role-card">
                            <div class="ina-role-settings__role-header">
                                <div class="ina-role-settings__role-header-inner">
                                    <span class="ina-role-settings__role-name"><?php echo esc_html( $role_label ); ?></span>
                                    <span class="ina-role-settings__badges">
                                                <?php if ( $disabled_feature ) { ?>
                                                    <span class="ina-role-settings__badge ina-role-settings__badge--inactive"><?php esc_html_e( 'Inactive logout disabled', 'inactive-logout' ); ?></span>
                                                <?php } else { ?>
                                                    <span class="ina-role-settings__badge ina-role-settings__badge--active"><?php esc_html_e( 'Active', 'inactive-logout' ); ?></span>
                                                <?php } ?>
                                        <?php if ( $disabled_concurrent_login ) { ?>
                                            <span class="ina-role-settings__badge ina-role-settings__badge--warning"><?php esc_html_e( 'Multiple logins blocked', 'inactive-logout' ); ?></span>
                                        <?php } ?>
                                            </span>
                                </div>
                            </div>
                            <div class="ina-role-settings__fields">
                                <div class="ina-role-settings__field">
                                    <label class="ina-role-settings__field-label" for="ina_role_timeout_<?php echo esc_attr( $role_id ); ?>">
                                        <?php esc_html_e( 'Timeout', 'inactive-logout' ); ?>
                                        <span class="tooltip"><span class="dashicons dashicons-info"></span>
                                                    <span class="tooltiptext"><?php esc_html_e( 'Set different timeout duration for each user roles. Defined in minutes.', 'inactive-logout' ); ?></span>
                                                </span>
                                    </label>
                                    <div class="ina-role-settings__field-control">
                                        <div class="ina-role-settings__input-group">
                                            <input type="number" min="1" max="1440"
                                                   id="ina_role_timeout_<?php echo esc_attr( $role_id ); ?>"
                                                   value="<?php echo ! empty( $ina_multiuser_setting['timeout'] ) ? esc_attr( $ina_multiuser_setting['timeout'] ) : 15; ?>"
                                                   name="ina_individual_user_timeout[<?php echo esc_attr( $role ); ?>]">
                                            <span><?php esc_html_e( 'min', 'inactive-logout' ); ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="ina-role-settings__field">
                                    <label class="ina-role-settings__field-label" for="ina_role_redirect_<?php echo esc_attr( $role_id ); ?>">
                                        <?php esc_html_e( 'Logout Redirect', 'inactive-logout' ); ?>
                                        <span class="tooltip"><span class="dashicons dashicons-info"></span>
                                                    <span class="tooltiptext"><?php esc_html_e( 'Set different redirect page url for each user roles. This is affected when a user is logged out.', 'inactive-logout' ); ?></span>
                                                </span>
                                    </label>
                                    <div class="ina-role-settings__field-control">
                                        <select id="ina_role_redirect_<?php echo esc_attr( $role_id ); ?>"
                                                name="ina_redirect_page_individual_user[<?php echo esc_attr( $role ); ?>]"
                                                class="regular-text ina-combobox-source"
                                                data-ina-combobox
                                                data-ina-combobox-action="ina_get_pages_for_redirection"
                                                data-ina-combobox-placeholder="<?php esc_attr_e( 'Add URL or search by page name…', 'inactive-logout' ); ?>"
                                                data-ina-combobox-allow-clear="true"
                                                data-ina-combobox-tags="true"
                                                data-ina-combobox-validate-url="true"
                                                data-ina-combobox-validation-message="<?php esc_attr_e( 'Valid URL is required for this field.', 'inactive-logout' ); ?>"
                                                data-ina-combobox-min-length="2">
                                            <?php if ( ! empty( $ina_multiuser_setting['redirect_page'] ) ) : ?>
                                                <?php
                                                $url_value = ! empty( $legacy_url ) ? $legacy_url : $ina_multiuser_setting['redirect_page'];
                                                ?>
                                                <option selected value="<?php echo esc_url( $url_value ); ?>">
                                                    <?php echo esc_html( $url_value ); ?>
                                                </option>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="ina-role-settings__field">
                                            <span class="ina-role-settings__field-label">
                                                <?php esc_html_e( 'Disable', 'inactive-logout' ); ?>
                                                <span class="tooltip"><span class="dashicons dashicons-info"></span>
                                                    <span class="tooltiptext"><?php esc_html_e( 'Checking below will disable inactive logout functionality for selected user role.', 'inactive-logout' ); ?></span>
                                                </span>
                                            </span>
                                    <div class="ina-role-settings__field-control">
                                        <div class="ina-role-settings__checkbox-field">
                                            <input type="checkbox"
                                                   id="ina_disable_inactive_logout_<?php echo esc_attr( $role_id ); ?>"
                                                   name="ina_disable_inactive_logout[<?php echo esc_attr( $role ); ?>]"
                                                    <?php checked( $disabled_feature ); ?>
                                                   value="1">
                                            <label for="ina_disable_inactive_logout_<?php echo esc_attr( $role_id ); ?>"><?php esc_html_e( 'Disable', 'inactive-logout' ); ?></label>
                                        </div>
                                    </div>
                                </div>
                                <div class="ina-role-settings__field">
                                            <span class="ina-role-settings__field-label">
                                                <?php esc_html_e( 'Multiple Logins', 'inactive-logout' ); ?>
                                                <span class="tooltip"><span class="dashicons dashicons-info"></span>
                                                    <span class="tooltiptext tooltiptext-left"><?php esc_html_e( 'Checking below will prevent the selected user role from logging in at multiple locations.', 'inactive-logout' ); ?></span>
                                                </span>
                                            </span>
                                    <div class="ina-role-settings__field-control">
                                        <div class="ina-role-settings__checkbox-field">
                                            <?php if ( $ina_global_concurrent_login ) { ?>
                                                <input type="checkbox"
                                                       id="ina_disable_concurrent_login_<?php echo esc_attr( $role_id ); ?>"
                                                       name="ina_disable_inactive_concurrent_login[<?php echo esc_attr( $role ); ?>]"
                                                        <?php checked( $disabled_concurrent_login ); ?>
                                                       value="1">
                                                <label for="ina_disable_concurrent_login_<?php echo esc_attr( $role_id ); ?>"><?php esc_html_e( 'Block', 'inactive-logout' ); ?></label>
                                            <?php } else { ?>
                                                <span class="ina-role-settings__field-disabled">Disabled Globally</span>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                                <?php
                                if ( ! CompatibilityHelper::hasIncompatibleProVersion() ) {
                                    do_action( 'ina__addon_role_based_elements_table_body', $role, $ina_multiuser_setting );
                                }
                                ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>

        <?php do_action( 'ina__after_advanced_form_elements' ); ?>

        <div class="ina-adv-submit-wrapper">
            <input type="submit" name="adv_submit" id="submit" class="ina-button ina-button-primary"
                   value="<?php esc_html_e( 'Save Changes', 'inactive-logout' ); ?>">
            <a id="ina-reset-adv-data" class="ina-button button-reset-ina"
               data-msg="<?php esc_html_e( 'Are you sure you want to erase all advanced settings? This cannot be undone.', 'inactive-logout' ); ?>"><?php esc_html_e( 'Reset Role Based Settings', 'inactive-logout' ); ?></a>
        </div>
    </div>
</form>
