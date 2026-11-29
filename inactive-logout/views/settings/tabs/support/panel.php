<?php
/**
 * Support settings panel.
 *
 * @package inactive-logout
 */

use Codemanas\InactiveLogout\Views\SettingsPanel;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

SettingsPanel::renderTab( 'ina-support', INACTIVE_LOGOUT_VIEWS . '/settings/tabs/support/body.php' );
