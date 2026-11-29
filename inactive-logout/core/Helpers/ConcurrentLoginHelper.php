<?php

namespace Codemanas\InactiveLogout\Helpers;

/**
 * Concurrent login setting access.
 */
class ConcurrentLoginHelper {

	/**
	 * Allowed concurrent login modes.
	 *
	 * @return string[]
	 */
	public static function getModes(): array {
		return [ 'logout_oldest', 'logout_all', 'block_new' ];
	}

	/**
	 * Get the sanitized concurrent login mode.
	 *
	 * @return string
	 */
	public static function getMode(): string {
		$mode = OptionHelper::get( '__ina_concurrent_login_mode' );

		return in_array( $mode, self::getModes(), true ) ? $mode : 'block_new';
	}

	/**
	 * Get the sanitized login limit.
	 *
	 * @return int
	 */
	public static function getLimit(): int {
		return max( 1, absint( OptionHelper::get( '__ina_concurrent_login_limit' ) ) );
	}
}
