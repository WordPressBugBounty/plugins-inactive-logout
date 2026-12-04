<?php
/**
 * Shared settings navigation.
 *
 * Renders grouped tabs for the Inactive Logout settings screen.
 *
 * @package inactive-logout
 */

use Codemanas\InactiveLogout\Controllers\Admin\TabController;
use Codemanas\InactiveLogout\Controllers\Admin\TabRegistry;
use Codemanas\InactiveLogout\Helpers\CompatibilityHelper;
use Codemanas\InactiveLogout\Helpers\OptionHelper;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$ina_registry   = TabRegistry::getInstance();
$ina_active_tab = isset( $active_tab )
        ? $ina_registry->resolve( (string) $active_tab )
        : TabController::getInstance()->getActiveTab();
?>
<div class="ina-settings-sidebar">
    <div class="ina-settings-sidebar__logo">
        <img src="<?php echo esc_url( INACTIVE_LOGOUT_DIR_URI . 'assets/logo-purple-300x135.png' ); ?>" alt="<?php echo esc_attr__( 'Inactive Logout', 'inactive-logout' ); ?>"/>
        <p><strong>v.<?php echo INACTIVE_LOGOUT_VERSION; ?></strong></p>
    </div>
    <nav class="ina-settings-nav-wrapper" aria-label="<?php echo esc_attr__( 'Settings', 'inactive-logout' ); ?>">
        <?php foreach ( $ina_registry->getGroups() as $ina_group ) : ?>
            <?php
            $ina_group_active = false;
            foreach ( $ina_group['items'] as $ina_group_item ) {
                if ( $ina_group_item['slug'] === $ina_active_tab ) {
                    $ina_group_active = true;
                    break;
                }
            }
            ?>
            <div class="ina-settings-nav-group <?php echo $ina_group_active ? 'ina-settings-nav-group--active' : ''; ?>">
                <div class="ina-settings-nav-group__label"><?php echo esc_html( $ina_group['label'] ); ?></div>
                <div class="ina-settings-nav-group__items">
                    <?php foreach ( $ina_group['items'] as $ina_item ) : ?>
                        <?php
                        $ina_item_active = $ina_item['slug'] === $ina_active_tab;
                        $ina_item_url    = add_query_arg(
                                [
                                        'page' => 'inactive-logout',
                                        'tab'  => $ina_item['slug'],
                                ]
                        );
                        ?>
                        <a href="<?php echo esc_url( $ina_item_url ); ?>" class="nav-tab-custom <?php echo $ina_item_active ? 'nav-tab-active' : ''; ?> <?php echo $ina_item['is_pro'] || ('ina-advanced' === $ina_item['slug'] && ! empty( OptionHelper::get( '__ina_enable_timeout_multiusers' ) )) ? 'nav-justify-contents' : ''; ?>" <?php echo $ina_item_active ? 'aria-current="page"' : ''; ?>>
                            <div class="nav-tab-custom-link">
                                <span class="dashicons <?php echo esc_attr( $ina_item['icon'] ); ?>" aria-hidden="true"></span>
                                <?php echo esc_html( $ina_item['label'] ); ?>
                            </div>
                            <?php
                            if ( 'ina-advanced' === $ina_item['slug'] && ! empty( OptionHelper::get( '__ina_enable_timeout_multiusers' ) ) ) {
                                ?>
                                <span class="ina-settings-nav__enabled" aria-hidden="true"></span>
                                <?php
                            }
                            ?>
                            <?php if ( $ina_item['is_pro'] && ! CompatibilityHelper::isProActive() ) { ?>
                                <span class="nav-tab-custom-link-pro-tag"><strong><?php esc_html_e( 'Pro', 'inactive-logout' ); ?></strong></span>
                            <?php } ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <?php
        if ( ! CompatibilityHelper::hasIncompatibleProVersion() ) {
            do_action( 'ina_settings_page_tabs_before' );
        }
        ?>

        <?php
        if ( ! CompatibilityHelper::hasIncompatibleProVersion() ) {
            do_action( 'ina_settings_page_tabs_after' );
        }
        ?>
    </nav>
</div>
