<?php
/**
 * Role based settings panel.
 *
 * @package inactive-logout
 */

use Codemanas\InactiveLogout\Views\SettingsPanel;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

SettingsPanel::renderTab( 'ina-advanced', INACTIVE_LOGOUT_VIEWS . '/settings/tabs/role-based/body.php', [
	'form_id'     => 'ina-advanced-form',
	'submit_name' => 'adv_submit',
] );
