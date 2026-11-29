<?php
/**
 * Redirection settings section.
 *
 * @package inactive-logout
 */

use Codemanas\InactiveLogout\Helpers\OptionHelper;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ina_redirect_enabled       = OptionHelper::get( '__ina_enable_redirect' );
$ina_redirect_page_link     = OptionHelper::get( '__ina_redirect_page_link' );
$ina_redirect_custom_link   = 'custom-page-redirect' === $ina_redirect_page_link ? OptionHelper::get( '__ina_custom_redirect_text_field' ) : '';
$ina_redirect_show_custom   = ! empty( $ina_redirect_page_link ) && 'custom-page-redirect' === $ina_redirect_page_link;
$ina_redirect_disable_auto  = OptionHelper::get( '__ina_disable_automatic_redirect_on_logout' );
?>
<div class="ina-settings-section">
    <h4 class="ina-settings-section__title"><?php esc_html_e( 'Redirection Settings', 'inactive-logout' ); ?></h4>
    <div class="panel">
        <table class="form-table">
            <tbody>
            <tr>
                <th scope="row"><label for="ina_enable_redirect_link"><?php esc_html_e( 'Enable Redirection', 'inactive-logout' ); ?></label></th>
                <td>
                    <input name="ina_enable_redirect_link" type="checkbox" <?php checked( ! empty( $ina_redirect_enabled ) ); ?> id="ina_enable_redirect_link" value="1">
                    <p class="description"><?php esc_html_e( 'Redirect a user to specific page after session logout or on logout button click.', 'inactive-logout' ); ?></p>
                </td>
            </tr>
            <tr class="show_on_enable_redirect_link" <?php echo ! empty( $ina_redirect_enabled ) ? 'style="display:table-row;"' : 'style="display:none;"'; ?>>
                <th scope="row"><label for="ina_redirect_page"><?php esc_html_e( 'Logout Redirect Page', 'inactive-logout' ); ?></label></th>
                <td>
                    <select name="ina_redirect_page" id="ina_redirect_page"
                            class="ina_redirect_page regular-text"
                            data-ina-combobox
                            data-ina-combobox-action="ina_get_post_types_for_redirection"
                            data-ina-combobox-placeholder="<?php esc_attr_e( 'Search by page name or &quot;External page redirect&quot;…', 'inactive-logout' ); ?>"
                            data-ina-combobox-allow-clear="true"
                            data-ina-combobox-external-value="custom-page-redirect"
                            data-ina-combobox-external-label="<?php echo esc_attr__( 'External Page Redirect', 'inactive-logout' ); ?>"
                            data-ina-combobox-min-length="2">
						<?php if ( ! empty( $ina_redirect_page_link ) ) : ?>
							<?php if ( 'custom-page-redirect' === $ina_redirect_page_link ) : ?>
                                <option selected value="custom-page-redirect"><?php echo esc_html__( 'External Page Redirect', 'inactive-logout' ); ?></option>
							<?php else : ?>
                                <option selected value="<?php echo esc_attr( $ina_redirect_page_link ); ?>"><?php echo esc_html( get_the_title( $ina_redirect_page_link ) ); ?></option>
							<?php endif; ?>
						<?php endif; ?>
                    </select>
                    <span id="show_if_custom_redirect" <?php echo $ina_redirect_show_custom ? '' : 'style="display:none;"'; ?>>
                        <input name="custom_redirect_text_field" type="url" id="custom_redirect_text_field" class="regular-text code" placeholder="https://www.imdpen.com" value="<?php echo ! empty( $ina_redirect_custom_link ) ? esc_attr( $ina_redirect_custom_link ) : ''; ?>">
                    </span>
                    <p class="description"><?php esc_html_e( 'Select a page to redirect to after session timeout and clicking OK. Search for "External page redirect" in order to apply external page redirect.', 'inactive-logout' ); ?></p>
                </td>
            </tr>
            <tr class="show_on_enable_redirect_link" <?php echo ! empty( $ina_redirect_enabled ) ? 'style="display:table-row;"' : 'style="display:none;"'; ?>>
                <th scope="row"><label for="ina_disable_automatic_redirect"><?php esc_html_e( 'Turn off Automatic Redirect', 'inactive-logout' ); ?></label></th>
                <td>
                    <input name="ina_disable_automatic_redirect" type="checkbox" <?php checked( ! empty( $ina_redirect_disable_auto ) ); ?> id="ina_disable_automatic_redirect" value="1">
                    <p class="description"><?php esc_html_e( 'Check this option to disable automatic redirect after inactive popup; instead, the user will be redirected to a defined page upon clicking the "OK" button.', 'inactive-logout' ); ?></p>
                </td>
            </tr>

            <?php
            /**
             * Fires inside the Redirection settings table for addon-owned fields.
             */
            do_action( 'ina_redirection_settings_fields' );
            ?>
            </tbody>
        </table>
    </div>
</div>
