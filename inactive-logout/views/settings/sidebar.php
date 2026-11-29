<?php
/**
 * Sidebar wrapper for the settings screen.
 *
 * @package inactive-logout
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$active_tab = $active_tab ?? \Codemanas\InactiveLogout\Controllers\Admin\TabController::getInstance()->getActiveTab();

require __DIR__ . '/navigation.php';
