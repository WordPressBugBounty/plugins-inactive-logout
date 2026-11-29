<?php

namespace Codemanas\InactiveLogout\Helpers;

/**
 * Formatting helpers for settings and messages.
 */
class FormatHelper {

	/**
	 * Convert seconds to a localized minute label.
	 *
	 * @param int $value Seconds.
	 *
	 * @return string
	 */
	public static function toMinutes( $value ): string {
		$minutes = floor( $value / 60 );

		return $minutes . ' ' . esc_html__( 'Minute(s)', 'inactive-logout' );
	}
}
