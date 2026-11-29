<?php

namespace Codemanas\InactiveLogout\Helpers;

/**
 * Logout redirect resolution.
 */
class RedirectHelper {

	/**
	 * Resolve the configured logout redirect URL.
	 *
	 * @param object|bool $settings Optional runtime settings.
	 *
	 * @return false|mixed|string
	 */
	public static function getLogoutRedirectPage( $settings = false ) {
		if ( empty( $settings ) ) {
			$settings = SettingsHelper::getData();
		}

		$redirect_link = false;

		if ( ! empty( $settings->advanced ) && ! empty( $settings->advanced['redirect_page'] ) ) {
			$redirect_link = get_the_permalink( $settings->advanced['redirect_page'] );

			return ! empty( $redirect_link ) ? $redirect_link : $settings->advanced['redirect_page'];
		}

		if ( ! empty( $settings->enabled_redirect ) ) {
			if ( 'custom-page-redirect' === $settings->redirect_page_link ) {
				$redirect_link = OptionHelper::get( '__ina_custom_redirect_text_field' );
			} else {
				$redirect_link = get_the_permalink( $settings->redirect_page_link );
			}
		}

		return ! empty( $redirect_link ) ? $redirect_link : false;
	}
}
