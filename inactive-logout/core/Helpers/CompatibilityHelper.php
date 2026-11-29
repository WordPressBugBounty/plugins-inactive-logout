<?php

namespace Codemanas\InactiveLogout\Helpers;

/**
 * Pro compatibility checks and settings-page notices.
 */
class CompatibilityHelper {

	private static bool $noticePrinted = false;

	private static bool $settingsNoticePrinted = false;

	/**
	 * Check whether the Pro addon is active.
	 *
	 * @return bool
	 */
	public static function isProActive(): bool {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';

		return is_plugin_active( 'inactive-logout-addon/inactive-logout-addon.php' );
	}

	/**
	 * Minimum Pro version that supports the current settings views.
	 *
	 * @return string
	 */
	public static function getMinCompatibleProVersion(): string {
		return defined( 'INACTIVE_LOGOUT_MIN_PRO_VERSION' ) ? (string) INACTIVE_LOGOUT_MIN_PRO_VERSION : '2.15.0';
	}

	/**
	 * Installed Pro version, preferring the constant defined by Pro.
	 *
	 * @return string Empty string when Pro is not installed.
	 */
	public static function getInstalledProVersion(): string {
		static $version = null;

		if ( null !== $version ) {
			return apply_filters( 'ina_installed_pro_version', $version );
		}

		if ( defined( 'INLOGOUT_ADDON_VERSION' ) ) {
			$version = (string) INLOGOUT_ADDON_VERSION;
		} else {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
			$plugins = get_plugins();
			$plugin  = 'inactive-logout-addon/inactive-logout-addon.php';
			$version = ! empty( $plugins[ $plugin ]['Version'] ) ? (string) $plugins[ $plugin ]['Version'] : '';
		}

		return apply_filters( 'ina_installed_pro_version', $version );
	}

	/**
	 * Whether the active Pro version can be used with the current views.
	 *
	 * @return bool
	 */
	public static function isCompatibleProActive(): bool {
		if ( ! self::isProActive() ) {
			return false;
		}

		$version = self::getInstalledProVersion();

		return '' !== $version && version_compare( $version, self::getMinCompatibleProVersion(), '>=' );
	}

	/**
	 * Whether an outdated Pro plugin is active.
	 *
	 * @return bool
	 */
	public static function hasIncompatibleProVersion(): bool {
		return self::isProActive() && ! self::isCompatibleProActive();
	}

	/**
	 * Render the admin notice for an outdated Pro version.
	 *
	 * @return void
	 */
	public static function renderNotice(): void {
		if ( self::$noticePrinted || ! self::hasIncompatibleProVersion() ) {
			return;
		}

		self::$noticePrinted = true;

		printf(
			'<div class="notice notice-warning is-dismissible"><p>%s</p></div>',
			sprintf(
			/* translators: 1: minimum Pro version, 2: plugins page link open, 3: link close */
				wp_kses_post( __( 'Inactive Logout Pro %1$s or newer is required for the current settings screens. Pro integrations are disabled until you %2$supdate the plugin%3$s.', 'inactive-logout' ) ),
				esc_html( self::getMinCompatibleProVersion() ),
				'<a href="' . esc_url( admin_url( 'plugins.php' ) ) . '">',
				'</a>'
			)
		);
	}

	/**
	 * Render the settings-page notice for an outdated Pro version.
	 *
	 * @return void
	 */
	public static function renderSettingsPageNotice(): void {
		if ( self::$settingsNoticePrinted || ! self::hasIncompatibleProVersion() ) {
			return;
		}

		self::$settingsNoticePrinted = true;

		printf(
			'<div class="ina-notices-settings"><p>%s</p></div>',
			sprintf(
			/* translators: 1: minimum Pro version, 2: plugins page link open, 3: link close */
				wp_kses_post( __( 'Inactive Logout Pro %1$s or newer is required for the current settings screens. Pro integrations are disabled until you %2$supdate the plugin%3$s.', 'inactive-logout' ) ),
				esc_html( self::getMinCompatibleProVersion() ),
				'<a href="' . esc_url( admin_url( 'plugins.php' ) ) . '">',
				'</a>'
			)
		);
	}
}
