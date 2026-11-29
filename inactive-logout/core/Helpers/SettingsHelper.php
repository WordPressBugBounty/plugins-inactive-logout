<?php

namespace Codemanas\InactiveLogout\Helpers;

/**
 * Access to aggregated and runtime Inactive Logout settings.
 */
class SettingsHelper {

	/**
	 * Get a value from the aggregated general settings option.
	 *
	 * @param string $type Optional setting key.
	 *
	 * @return mixed
	 */
	public static function get( $type = '' ) {
		$settings = OptionHelper::get( '__ina_general_settings' );

		if ( ! empty( $type ) ) {
			return ! empty( $settings[ $type ] ) ? $settings[ $type ] : '';
		}

		return $settings;
	}

	/**
	 * Build the runtime settings object used by logout handlers and assets.
	 *
	 * @return \stdClass
	 */
	public static function getData() {
		$settings                          = new \stdClass();
		$settings->logout_time             = self::getOptionWithDefault( '__ina_logout_time', 15 * 60 );
		$settings->prompt_countdown_timer  = self::getOptionWithDefault( '__ina_countdown_timeout', 10 );
		$settings->disable_prompt_timer    = self::getBoolOption( '__ina_disable_countdown' );
		$settings->warn_only_enable        = self::getBoolOption( '__ina_warn_message_enabled' );
		$settings->popup_behaviour         = ( $settings->warn_only_enable && ! empty( OptionHelper::get( '__ina_popup_behaviour' ) ) ) ? OptionHelper::get( '__ina_popup_behaviour' ) : false;
		$settings->concurrent_enabled      = self::getBoolOption( '__ina_concurrent_login' );
		$settings->concurrent_login_mode   = ConcurrentLoginHelper::getMode();
		$settings->concurrent_login_limit  = ConcurrentLoginHelper::getLimit();
		$settings->session_length          = SessionHelper::getLoginLength();
		$settings->remember_session_length = SessionHelper::getRememberLength();
		$settings->enabled_redirect        = self::getBoolOption( '__ina_enable_redirect' );
		$settings->redirect_page_link      = self::getOptionWithDefault( '__ina_redirect_page_link', false );
		$settings->automatic_redirect      = self::getBoolOption( '__ina_disable_automatic_redirect_on_logout' );
		$settings->debugger                = self::getBoolOption( '__ina_enable_debugger' );
		$settings->iframe_activity         = self::getBoolOption( '__ina_iframe_activity' );

		if ( ! empty( OptionHelper::get( '__ina_enable_timeout_multiusers' ) ) ) {
			global $current_user;
			$user_roles          = $current_user->roles ?? [];
			$multi_user_settings = OptionHelper::get( '__ina_multiusers_settings' ) ?? [];
			if ( ! empty( $multi_user_settings ) ) {
				$result = array_values( array_filter( $multi_user_settings, function ( $data ) use ( $user_roles ) {
					if ( empty( $user_roles ) ) {
						return isset( $data['role'] ) && 'no_role' === $data['role'];
					}

					return isset( $data['role'] ) && in_array( $data['role'], $user_roles, true );
				} ) );

				if ( ! empty( $result ) ) {
					$settings->advanced = $result[0];
				}
			}
		}

		return $settings;
	}

	/**
	 * Get a boolean option without losing an explicit default.
	 *
	 * @param string $key     Option name.
	 * @param bool   $default Default value.
	 *
	 * @return bool
	 */
	private static function getBoolOption( $key, $default = false ) {
		$value = OptionHelper::get( $key );

		return null !== $value ? (bool) $value : (bool) $default;
	}

	/**
	 * Get an option or a fallback when it is empty.
	 *
	 * @param string $key     Option name.
	 * @param mixed  $default Default value.
	 *
	 * @return mixed
	 */
	private static function getOptionWithDefault( $key, $default ) {
		$value = OptionHelper::get( $key );

		return ! empty( $value ) ? $value : $default;
	}
}
