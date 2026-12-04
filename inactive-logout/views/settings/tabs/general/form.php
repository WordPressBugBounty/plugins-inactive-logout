<?php
/**
 * Shared general settings form.
 *
 * All category panels live in the same form so saving any category preserves
 * values from the others.
 *
 * @package inactive-logout
 */

use Codemanas\InactiveLogout\Controllers\Admin\TabController;
use Codemanas\InactiveLogout\Controllers\Admin\TabRegistry;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$ina_registry   = TabRegistry::getInstance();
$ina_active_tab = isset( $active_tab )
        ? $ina_registry->resolve( (string) $active_tab )
        : TabController::getInstance()->getActiveTab();

$ina_general_sections = [];
foreach ( $ina_registry->getGroups() as $ina_group ) {
    foreach ( $ina_group['items'] as $ina_item ) {
        if ( ! empty( $ina_item['general'] ) && ! empty( $ina_item['partial'] ) ) {
            $ina_general_sections[] = $ina_item;
        }
    }
}

?>
<form method="post" class="ina-form" id="ina-settings-form" action="<?php echo esc_url( add_query_arg( [ 'page' => 'inactive-logout', 'tab' => 'ina-basic' ] ) ); ?>">
    <?php wp_nonce_field( '_nonce_action_save_timeout_settings', '_save_timeout_settings' ); ?>

    <?php foreach ( $ina_general_sections as $ina_section ) : ?>
        <div class="ina-settings-panel" data-settings-panel="<?php echo esc_attr( $ina_section['slug'] ); ?>" <?php echo $ina_section['slug'] === $ina_active_tab ? '' : 'hidden'; ?>>
            <?php require INACTIVE_LOGOUT_VIEWS . '/' . $ina_section['partial']; ?>
        </div>
    <?php endforeach; ?>

<!--    <div class="submit submit-wrapper">-->
<!--        <input type="submit" name="submit" id="ina-settings-save" class="ina-button ina-button-primary ina-settings-save-button" data-loading="--><?php //esc_attr_e( 'Saving..', 'inactive-logout' ); ?><!--..." value="--><?php //esc_attr_e( 'Save', 'inactive-logout' ); ?><!--">-->
<!--    </div>-->
</form>
