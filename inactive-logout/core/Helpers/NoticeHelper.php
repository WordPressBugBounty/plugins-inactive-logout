<?php

namespace Codemanas\InactiveLogout\Helpers;

/**
 * One-time and in-request admin messages.
 */
class NoticeHelper {

	private static $message;

	/**
	 * Get the saved message, otherwise the in-request fallback.
	 *
	 * @param mixed $fallback Optional fallback supplied by the legacy facade.
	 *
	 * @return mixed|null
	 */
	public static function getMessage( $fallback = null ) {
		$saved_message = self::consumeSavedMessage();

		if ( '' !== $saved_message ) {
			return $saved_message;
		}

		return apply_filters( 'ina_admin_get_message', null !== $fallback ? $fallback : self::$message );
	}

	/**
	 * Read and clear the one-time saved-settings message.
	 *
	 * @return string
	 */
	public static function consumeSavedMessage(): string {
		$message = OptionHelper::get( '__ina_saved_options' );

		if ( empty( $message ) ) {
			return '';
		}

		OptionHelper::update( '__ina_saved_options', '', false );

		return is_string( $message ) ? $message : '';
	}

	/**
	 * Set an in-request message.
	 *
	 * @param mixed $message Message value.
	 *
	 * @return void
	 */
	public static function setMessage( $message ) {
		self::$message = $message;
	}
}
