<?php
/**
 * Shared general settings form panel.
 *
 * @package inactive-logout
 */

use Codemanas\InactiveLogout\Controllers\Admin\TabController;
use Codemanas\InactiveLogout\Views\SettingsPanel;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ina_active_tab = $active_tab ?? TabController::getInstance()->getActiveTab();

SettingsPanel::renderTab( (string) $ina_active_tab, INACTIVE_LOGOUT_VIEWS . '/settings/tabs/general/form.php', [
	'classes'     => 'ina-settings-content--general',
	'form_id'     => 'ina-settings-form',
	'submit_name' => 'submit',
] );
