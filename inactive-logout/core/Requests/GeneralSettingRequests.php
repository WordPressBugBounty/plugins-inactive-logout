<?php

namespace Codemanas\InactiveLogout\Requests;

use Codemanas\InactiveLogout\Helpers\ConcurrentLoginHelper;

class GeneralSettingRequests {

	/**
	 * Sanitize the posted concurrent login mode.
	 *
	 * @param mixed $mode Posted mode.
	 *
	 * @return string
	 */
	private static function sanitizeConcurrentLoginMode( $mode ): string {
		$mode = is_string( $mode ) ? sanitize_key( $mode ) : '';

		return in_array( $mode, ConcurrentLoginHelper::getModes(), true ) ? $mode : 'block_new';
	}

	/**
	 * Sanitize a displayed session duration and convert it to seconds.
	 *
	 * Zero is preserved so WordPress defaults remain in effect.
	 *
	 * @param string $field     Posted field name.
	 * @param int    $unit      Seconds in one display unit.
	 * @param int    $max_units Maximum allowed display units.
	 *
	 * @return int
	 */
	private static function sanitizeSessionDuration( string $field, int $unit, int $max_units ): int {
		$value = absint( filter_input( INPUT_POST, $field, FILTER_SANITIZE_NUMBER_INT ) );

		if ( $max_units < $value ) {
			$value = $max_units;
		}

		return $value * $unit;
	}

	/**
	 * Get main general settings data.
	 *
	 * @return array
	 */
	public static function get(): array {
		$show_toast_notification        = filter_input( INPUT_POST, 'ina_show_toast_notification', FILTER_SANITIZE_NUMBER_INT );
		$toast_message                  = filter_input( INPUT_POST, 'ina_after_redirection_toast_message' );
		$toast_message                  = is_string( $toast_message ) ? sanitize_text_field( $toast_message ) : '';
		$show_manual_toast_notification = filter_input( INPUT_POST, 'ina_show_manual_logout_toast_notification', FILTER_SANITIZE_NUMBER_INT );
		$manual_toast_message           = filter_input( INPUT_POST, 'ina_manual_logout_toast_message' );
		$manual_toast_message           = is_string( $manual_toast_message ) ? sanitize_text_field( $manual_toast_message ) : '';

		return [
			'logout_time'                          => filter_input( INPUT_POST, 'idle_timeout', FILTER_SANITIZE_NUMBER_INT ),
			'session_length'                       => self::sanitizeSessionDuration( 'ina_session_length', HOUR_IN_SECONDS, 8760 ),
			'remember_session_length'              => self::sanitizeSessionDuration( 'ina_remember_session_length', DAY_IN_SECONDS, 365 ),
			'logout_message'                       => wp_kses_post( filter_input( INPUT_POST, 'idle_message_text' ) ),
			'after_logout_message'                 => wp_kses_post( filter_input( INPUT_POST, 'after_session_logout_message' ) ),
			'disable_countdown'                    => filter_input( INPUT_POST, 'idle_disable_countdown', FILTER_SANITIZE_NUMBER_INT ),
			'countdown_timeout'                    => filter_input( INPUT_POST, 'idle_countdown_timeout', FILTER_SANITIZE_NUMBER_INT ),
			'warn_message_enabled'                 => filter_input( INPUT_POST, 'ina_show_warn_message_only', FILTER_SANITIZE_NUMBER_INT ),
			'popup_behaviour'                      => filter_input( INPUT_POST, 'ina_popup_behaviour', FILTER_SANITIZE_NUMBER_INT ),
			'warn_message'                         => wp_kses_post( filter_input( INPUT_POST, 'ina_show_warn_message' ) ),
			'concurrent_login'                     => filter_input( INPUT_POST, 'ina_disable_multiple_login', FILTER_SANITIZE_NUMBER_INT ),
			'concurrent_login_mode'                => self::sanitizeConcurrentLoginMode( filter_input( INPUT_POST, 'ina_concurrent_login_mode' ) ),
			'concurrent_login_limit'               => max( 1, absint( filter_input( INPUT_POST, 'ina_concurrent_login_limit', FILTER_SANITIZE_NUMBER_INT ) ) ),
			'enable_redirect'                      => filter_input( INPUT_POST, 'ina_enable_redirect_link', FILTER_SANITIZE_NUMBER_INT ),
			'show_toast_notification'              => min( absint( $show_toast_notification ), 1 ),
			'after_redirection_toast_message'      => substr( $toast_message, 0, 200 ),
			'show_manual_logout_toast_notification' => min( absint( $show_manual_toast_notification ), 1 ),
			'manual_logout_toast_message'          => substr( $manual_toast_message, 0, 200 ),
			'redirect_page_link'                   => filter_input( INPUT_POST, 'ina_redirect_page' ),
			'enable_debugger'                      => filter_input( INPUT_POST, 'ina_enable_debugger' ),
			'disable_close_without_reload'         => filter_input( INPUT_POST, 'popup_modal_close_without_reload_hide' ),
			'disable_automatic_redirect_on_logout' => filter_input( INPUT_POST, 'ina_disable_automatic_redirect' ),
			'iframe_activity'                      => filter_input( INPUT_POST, 'ina_iframe_activity', FILTER_SANITIZE_NUMBER_INT )
		];
	}

	/**
	 * Get localization posted data
	 *
	 * @return array
	 */
	public static function getLocalizations(): array {
		return [
			'text_close'                        => filter_input( INPUT_POST, 'popup_modal_text_close' ),
			'text_ok'                           => filter_input( INPUT_POST, 'popup_modal_text_ok' ),
			'continue_browsing_text'            => filter_input( INPUT_POST, 'popup_modal_text_continue_browsing' ),
			'popup_heading_text'                => filter_input( INPUT_POST, 'popup_modal_text_popup_heading' ),
			'wakeup_cta'                        => filter_input( INPUT_POST, 'popup_modal_wakeup_continue_btn' ),
			'bottom_countdown_logout_text'      => filter_input( INPUT_POST, 'bottom_countdown_logout_text' ),
			'bottom_countdown_last_active_text' => filter_input( INPUT_POST, 'bottom_countdown_last_active_text' ),
		];
	}
}