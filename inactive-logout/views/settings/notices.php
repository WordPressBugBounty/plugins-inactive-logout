<?php
/**
 * Settings-page notices.
 *
 * Fired inside the active content panel so notices are part of the settings
 * content instead of sitting above the page shell.
 *
 * @package inactive-logout
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'ina_notices' );
