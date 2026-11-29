<?php
/**
 * User based settings panel.
 *
 * @package inactive-logout
 */

use Codemanas\InactiveLogout\Views\SettingsPanel;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

SettingsPanel::renderTab( 'ina-user-based', INACTIVE_LOGOUT_VIEWS . '/settings/tabs/user-based/body.php', [
	'classes' => 'ina-settings-user-based',
] );
