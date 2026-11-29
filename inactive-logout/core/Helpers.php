<?php

namespace Codemanas\InactiveLogout;

use Codemanas\InactiveLogout\Helpers\ActivityHelper;
use Codemanas\InactiveLogout\Helpers\CompatibilityHelper;
use Codemanas\InactiveLogout\Helpers\ConcurrentLoginHelper;
use Codemanas\InactiveLogout\Helpers\FormatHelper;
use Codemanas\InactiveLogout\Helpers\NoticeHelper;
use Codemanas\InactiveLogout\Helpers\OptionHelper;
use Codemanas\InactiveLogout\Helpers\RedirectHelper;
use Codemanas\InactiveLogout\Helpers\RoleHelper;
use Codemanas\InactiveLogout\Helpers\SessionHelper;
use Codemanas\InactiveLogout\Helpers\SettingsHelper;

/**
 * Backward-compatible facade for the focused helper classes.
 *
 * New code should call the class that owns the behavior. This facade exists
 * for the Pro addon and third-party integrations that already use Helpers.
 */
class Helpers {

	public static $message;

	public static function convertToMinutes( $value ) {
		return FormatHelper::toMinutes( $value );
	}

	public static function getAllRoles() {
		return RoleHelper::all();
	}

	public static function CheckRoleForMultiUser( $role = null ) {
		return RoleHelper::hasMultiUserRole( $role );
	}

	public static function getConcurrentLoginModes(): array {
		return ConcurrentLoginHelper::getModes();
	}

	public static function getConcurrentLoginMode(): string {
		return ConcurrentLoginHelper::getMode();
	}

	public static function getConcurrentLoginLimit(): int {
		return ConcurrentLoginHelper::getLimit();
	}

	public static function getSessionLength(): int {
		return SessionHelper::getLoginLength();
	}

	public static function getRememberSessionLength(): int {
		return SessionHelper::getRememberLength();
	}

	public static function getLastActiveTimestamp( int $user_id ): int {
		return ActivityHelper::getTimestamp( $user_id );
	}

	public static function getLastActiveFormatted( int $user_id ): string {
		return ActivityHelper::getFormatted( $user_id );
	}

	public static function updateLastActive( int $user_id, string $token = '' ): void {
		ActivityHelper::touch( $user_id, $token );
	}

	public static function getSettings( $type = '' ) {
		return SettingsHelper::get( $type );
	}

	public static function getInactiveSettingsData() {
		return SettingsHelper::getData();
	}

	public static function is_pro_version_active() {
		return CompatibilityHelper::isProActive();
	}

	public static function get_min_compatible_pro_version(): string {
		return CompatibilityHelper::getMinCompatibleProVersion();
	}

	public static function get_installed_pro_version(): string {
		return CompatibilityHelper::getInstalledProVersion();
	}

	public static function is_compatible_pro_active(): bool {
		return CompatibilityHelper::isCompatibleProActive();
	}

	public static function has_incompatible_pro_version(): bool {
		return CompatibilityHelper::hasIncompatibleProVersion();
	}

	public static function render_incompatible_pro_notice(): void {
		CompatibilityHelper::renderNotice();
	}

	public static function render_incompatible_pro_notice_settings_page(): void {
		CompatibilityHelper::renderSettingsPageNotice();
	}

	public static function get_option( $key ) {
		return OptionHelper::get( $key );
	}

	public static function isMultisite(): bool {
		return OptionHelper::isMultisite();
	}

	public static function update_option( $key, $value, $autoload = true ) {
		OptionHelper::update( $key, $value, $autoload );
	}

	public static function getLogoutRedirectPage( $settings = false ) {
		return RedirectHelper::getLogoutRedirectPage( $settings );
	}

	public static function getMessage() {
		return NoticeHelper::getMessage( self::$message );
	}

	public static function consumeSavedMessage(): string {
		return NoticeHelper::consumeSavedMessage();
	}

	public static function set_message( $message ) {
		self::$message = $message;
		NoticeHelper::setMessage( $message );
	}
}
