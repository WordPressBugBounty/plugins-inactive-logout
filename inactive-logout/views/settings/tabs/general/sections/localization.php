<?php
/**
 * Localization settings section.
 *
 * @package inactive-logout
 */

use Codemanas\InactiveLogout\Helpers\OptionHelper;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ina_locale_modal              = OptionHelper::get( '__ina_logout_popup_localizations' );
$ina_locale_close_without_load = OptionHelper::get( '__ina_disable_close_without_reload' );
?>
<div class="ina-settings-section">
    <h4 class="ina-settings-section__title"><?php esc_html_e( 'Localization Settings', 'inactive-logout' ); ?></h4>
    <div class="panel">
        <table class="ina-form-tbl form-table">
            <tbody>
            <tr>
                <th scope="row"><label for="popup_modal_text_popup_heading"><?php esc_html_e( 'Header Text', 'inactive-logout' ); ?></label></th>
                <td>
                    <input class="regular-text" name="popup_modal_text_popup_heading" type="text" id="popup_modal_text_popup_heading" value="<?php echo ! empty( $ina_locale_modal['popup_heading_text'] ) ? esc_attr( $ina_locale_modal['popup_heading_text'] ) : esc_attr__( 'Session Timeout', 'inactive-logout' ); ?>">
                    <span><a href="<?php echo esc_url( 'https://www.awesomescreenshot.com/image/31874471?key=5b097167626deb116edfa8f5db3f1577' ); ?>" target="_blank" rel="noopener noreferrer"><i><?php esc_html_e( 'Example', 'inactive-logout' ); ?></i></a></span>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="popup_modal_text_close"><?php esc_html_e( 'Close Modal Button Text', 'inactive-logout' ); ?></label></th>
                <td>
                    <input class="regular-text" name="popup_modal_text_close" type="text" id="popup_modal_text_close" value="<?php echo ! empty( $ina_locale_modal['text_close'] ) ? esc_attr( $ina_locale_modal['text_close'] ) : esc_attr__( 'Close without Reloading', 'inactive-logout' ); ?>">
                    <span><a href="<?php echo esc_url( 'https://www.awesomescreenshot.com/image/31872612?key=51ee43e94f274fb9d250865e0b16f5ba' ); ?>" target="_blank" rel="noopener noreferrer"><i><?php esc_html_e( 'Example', 'inactive-logout' ); ?></i></a></span>
                    <span style="margin-left:20px;">
                        <input type="checkbox" name="popup_modal_close_without_reload_hide" id="popup_modal_close_without_reload_hide" <?php checked( ! empty( $ina_locale_close_without_load ) ); ?> value="1">
                        <label for="popup_modal_close_without_reload_hide"><?php esc_html_e( 'Check this to hide this button', 'inactive-logout' ); ?></label>
                    </span>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="popup_modal_text_ok"><?php esc_html_e( 'After Logout Button Text', 'inactive-logout' ); ?></label></th>
                <td>
                    <input class="regular-text" name="popup_modal_text_ok" type="text" id="popup_modal_text_ok" value="<?php echo ! empty( $ina_locale_modal['text_ok'] ) ? esc_attr( $ina_locale_modal['text_ok'] ) : esc_attr__( 'OK', 'inactive-logout' ); ?>">
                    <span><a href="<?php echo esc_url( 'https://www.awesomescreenshot.com/image/31874394?key=7aa54c0e54c6fa203d260627c709a36e' ); ?>" target="_blank" rel="noopener noreferrer"><i><?php esc_html_e( 'Example', 'inactive-logout' ); ?></i></a></span>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="popup_modal_text_continue_browsing"><?php esc_html_e( 'Continue Button Text', 'inactive-logout' ); ?></label></th>
                <td>
                    <input class="regular-text" name="popup_modal_text_continue_browsing" type="text" id="popup_modal_text_continue_browsing" value="<?php echo ! empty( $ina_locale_modal['continue_browsing_text'] ) ? esc_attr( $ina_locale_modal['continue_browsing_text'] ) : esc_attr__( 'Continue Browsing', 'inactive-logout' ); ?>">
                    <span><a href="<?php echo esc_url( 'https://www.awesomescreenshot.com/image/32589581?key=a94fb8e514739f7ae6cfaecee3f9c4b8' ); ?>" target="_blank" rel="noopener noreferrer"><i><?php esc_html_e( 'Example', 'inactive-logout' ); ?></i></a></span>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="popup_modal_wakeup_continue_btn"><?php esc_html_e( 'Wakeup Button Text', 'inactive-logout' ); ?></label></th>
                <td>
                    <input class="regular-text" name="popup_modal_wakeup_continue_btn" type="text" id="popup_modal_wakeup_continue_btn" value="<?php echo ! empty( $ina_locale_modal['wakeup_cta'] ) ? esc_attr( $ina_locale_modal['wakeup_cta'] ) : esc_attr__( 'Ok', 'inactive-logout' ); ?>">
                    <span><a href="<?php echo esc_url( 'https://www.awesomescreenshot.com/image/31874603?key=45480c8897d7ffea254839ba1b19fbae' ); ?>" target="_blank" rel="noopener noreferrer"><i><?php esc_html_e( 'Example', 'inactive-logout' ); ?></i></a></span>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="bottom_countdown_logout_text"><?php esc_html_e( 'Bottom Bar Countdown Text', 'inactive-logout' ); ?></label></th>
                <td>
                    <input class="regular-text" name="bottom_countdown_logout_text" type="text" id="bottom_countdown_logout_text" value="<?php echo ! empty( $ina_locale_modal['bottom_countdown_logout_text'] ) ? esc_attr( $ina_locale_modal['bottom_countdown_logout_text'] ) : esc_attr__( 'You will be logged out in', 'inactive-logout' ); ?>">
                    <span><a href="<?php echo esc_url( 'https://www.awesomescreenshot.com/image/49054048?key=dca8f7b5c33877df2dd952918a37f15c' ); ?>" target="_blank" rel="noopener noreferrer"><i><?php esc_html_e( 'Example', 'inactive-logout' ); ?></i></a></span>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="bottom_countdown_last_active_text"><?php esc_html_e( 'Bottom Bar Last Active Text', 'inactive-logout' ); ?></label></th>
                <td>
                    <input class="regular-text" name="bottom_countdown_last_active_text" type="text" id="bottom_countdown_last_active_text" value="<?php echo ! empty( $ina_locale_modal['bottom_countdown_last_active_text'] ) ? esc_attr( $ina_locale_modal['bottom_countdown_last_active_text'] ) : esc_attr__( 'You were last active on', 'inactive-logout' ); ?>">
                    <span><a href="<?php echo esc_url( 'https://www.awesomescreenshot.com/image/49054048?key=dca8f7b5c33877df2dd952918a37f15c' ); ?>" target="_blank" rel="noopener noreferrer"><i><?php esc_html_e( 'Example', 'inactive-logout' ); ?></i></a></span>
                </td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
