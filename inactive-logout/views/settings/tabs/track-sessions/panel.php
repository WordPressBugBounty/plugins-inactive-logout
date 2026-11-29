<?php
/**
 * Track Sessions settings panel.
 *
 * @package inactive-logout
 */

use Codemanas\InactiveLogout\Views\SettingsPanel;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

SettingsPanel::renderTab( 'ina-track-sessions', INACTIVE_LOGOUT_VIEWS . '/settings/tabs/track-sessions/body.php', [
	'classes' => 'ina-settings-pro-dummy',
] );
