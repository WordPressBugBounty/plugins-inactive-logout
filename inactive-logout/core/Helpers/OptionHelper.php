<?php

namespace Codemanas\InactiveLogout\Helpers;

/**
 * Native WordPress option access with multisite awareness.
 */
class OptionHelper {

	/**
	 * Get an option, honoring the network override when present.
	 *
	 * @param string $key Option name.
	 *
	 * @return mixed|void
	 */
	public static function get( $key ) {
		if ( is_multisite() ) {
			$network_id = get_main_network_id();
			$override   = get_network_option( $network_id, '__ina_overrideby_multisite_setting' );
			if ( ! empty( $override ) ) {
				return get_network_option( $network_id, $key );
			}

			if ( is_main_site() || is_network_admin() ) {
				return get_site_option( $key );
			}

			return get_option( $key );
		}

		return get_option( $key );
	}

	/**
	 * Update an option in the correct multisite location.
	 *
	 * @param string $key      Option name.
	 * @param mixed  $value    Option value.
	 * @param bool   $autoload Whether to autoload the option.
	 *
	 * @return void
	 */
	public static function update( $key, $value, $autoload = true ) {
		if ( self::isMultisite() ) {
			update_site_option( $key, $value );

			return;
		}

		update_option( $key, $value, $autoload );
	}

	/**
	 * Whether the current request is for the main site of a multisite network.
	 *
	 * @return bool
	 */
	public static function isMultisite(): bool {
		return is_multisite() && get_main_network_id() == get_current_blog_id();
	}
}
