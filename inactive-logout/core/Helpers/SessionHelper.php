<?php

namespace Codemanas\InactiveLogout\Helpers;

/**
 * Login session duration settings.
 */
class SessionHelper {

	/**
	 * Get the login session length in seconds.
	 *
	 * Zero means WordPress defaults should be used.
	 *
	 * @return int
	 */
	public static function getLoginLength(): int {
		return max( 0, absint( OptionHelper::get( '__ina_session_length' ) ) );
	}

	/**
	 * Get the Remember Me session length in seconds.
	 *
	 * Zero means WordPress defaults should be used.
	 *
	 * @return int
	 */
	public static function getRememberLength(): int {
		return max( 0, absint( OptionHelper::get( '__ina_remember_session_length' ) ) );
	}
}
