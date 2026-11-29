<?php

namespace Codemanas\InactiveLogout\Helpers;

/**
 * Owns the shared last-active timestamp.
 *
 * The meta key is intentionally unchanged so existing Pro installs keep their
 * history when ownership moves from the addon to the free plugin.
 */
class ActivityHelper {

	const META_KEY = '__ina_last_active_session';

	/**
	 * Timestamps already written in the current request, keyed by site, user,
	 * and session token.
	 *
	 * @var array<string,int>
	 */
	private static array $touched = [];

	/**
	 * Get the raw last-active Unix timestamp for a user.
	 *
	 * @param  int $user_id User ID.
	 *
	 * @return int Zero when the user has no recorded activity.
	 */
	public static function getTimestamp( int $user_id ): int {
		return absint( get_user_meta( $user_id, self::META_KEY, true ) );
	}

	/**
	 * Refresh the last-active timestamp for a user.
	 *
	 * Repeated writes for the same site, user, session token, and second are
	 * skipped. The action still fires so hook subscribers see the same events.
	 *
	 * @param  int    $user_id User ID.
	 * @param  string $token   Current session token, when available.
	 *
	 * @return void
	 */
	public static function touch( int $user_id, string $token = '' ): void {
		$user_id = absint( $user_id );
		if ( empty( $user_id ) ) {
			return;
		}

		$now = time();
		$key = get_current_blog_id() . '|' . $user_id . '|' . $token;

		if ( isset( self::$touched[ $key ] ) && self::$touched[ $key ] === $now ) {
			do_action( 'ina_after_update_last_active', $user_id, $now, $token );

			return;
		}

		self::$touched[ $key ] = $now;
		update_user_meta( $user_id, self::META_KEY, $now );

		do_action( 'ina_after_update_last_active', $user_id, $now, $token );
	}

	/**
	 * Format last activity as a relative human-readable string.
	 *
	 * @param  int $user_id User ID.
	 *
	 * @return string
	 */
	public static function getFormatted( int $user_id ): string {
		$timestamp = self::getTimestamp( $user_id );
		if ( empty( $timestamp ) ) {
			return __( 'Never Logged In', 'inactive-logout' );
		}

		$formatted = self::relativeTime( $timestamp );

		return (string) apply_filters( 'ina_last_active_formatted', $formatted, $user_id, $timestamp );
	}

	/**
	 * Build the relative time string from whole elapsed units.
	 *
	 * @param  int $timestamp Unix timestamp.
	 *
	 * @return string
	 */
	public static function relativeTime( int $timestamp ): string {
		$diff = max( 0, time() - $timestamp );

		if ( 0 === $diff ) {
			return __( 'Just now', 'inactive-logout' );
		}

		if ( $diff < MINUTE_IN_SECONDS ) {
			return sprintf(
				/* translators: %d: Number of seconds since the last activity. */
				_n( '%d sec ago', '%d secs ago', $diff, 'inactive-logout' ),
				$diff
			);
		}

		$minutes = (int) floor( $diff / MINUTE_IN_SECONDS );
		if ( $minutes < 60 ) {
			return sprintf(
				/* translators: %d: Number of minutes since the last activity. */
				_n( '%d minute ago', '%d minutes ago', $minutes, 'inactive-logout' ),
				$minutes
			);
		}

		$hours = (int) floor( $diff / HOUR_IN_SECONDS );
		if ( $hours < 24 ) {
			return sprintf(
				/* translators: %d: Number of hours since the last activity. */
				_n( '%d hour ago', '%d hours ago', $hours, 'inactive-logout' ),
				$hours
			);
		}

		$days = (int) floor( $diff / DAY_IN_SECONDS );
		if ( $days < 7 ) {
			return sprintf(
				/* translators: %d: Number of days since the last activity. */
				_n( '%d day ago', '%d days ago', $days, 'inactive-logout' ),
				$days
			);
		}

		$weeks = (int) floor( $days / 7 );
		if ( $weeks < 5 ) {
			return sprintf(
				/* translators: %d: Number of weeks since the last activity. */
				_n( '%d week ago', '%d weeks ago', $weeks, 'inactive-logout' ),
				$weeks
			);
		}

		$months = (int) floor( $days / 30 );
		if ( $months < 12 ) {
			return sprintf(
				/* translators: %d: Number of months since the last activity. */
				_n( '%d month ago', '%d months ago', $months, 'inactive-logout' ),
				$months
			);
		}

		$years = (int) floor( $days / 365 );

		return sprintf(
			/* translators: %d: Number of years since the last activity. */
			_n( '%d year ago', '%d years ago', $years, 'inactive-logout' ),
			$years
		);
	}
}
