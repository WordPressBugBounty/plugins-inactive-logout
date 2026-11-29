<?php
/**
 * One-time save confirmation toast for the settings screen.
 *
 * @package inactive-logout
 */

use Codemanas\InactiveLogout\Helpers\NoticeHelper;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ina_saved_message = NoticeHelper::getMessage();

if ( empty( $ina_saved_message ) ) {
	return;
}
?>
<div class="ina-toast visible" id="ina-toast" role="status" aria-live="polite">
    <div class="ina-toast-body">
        <span class="dashicons dashicons-yes-alt" aria-hidden="true"></span>
        <span class="ina-toast-message"><?php echo esc_html( $ina_saved_message ); ?></span>
        <button type="button" class="ina-toast__close" aria-label="<?php esc_attr_e( 'Dismiss notification', 'inactive-logout' ); ?>">
            <span class="dashicons dashicons-no-alt" aria-hidden="true"></span>
        </button>
    </div>
</div>
