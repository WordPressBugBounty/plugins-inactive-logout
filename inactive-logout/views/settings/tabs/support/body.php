<?php
/**
 * Template for Support & Pro Features settings tab.
 *
 * @package inactive-logout
 */

use Codemanas\InactiveLogout\Helpers\CompatibilityHelper;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$is_pro_active = CompatibilityHelper::isCompatibleProActive();

?>
<?php if ( ! $is_pro_active ) : ?>
    <div class="ina-support__pro-banner">
        <div class="ina-support__pro-header">
            <span class="ina-support__badge"><?php esc_html_e( 'Pro Add-on', 'inactive-logout' ); ?></span>
            <h4><?php esc_html_e( 'Need more control over user sessions?', 'inactive-logout' ); ?></h4>
            <p>
                <?php esc_html_e( 'Inactive Logout Pro adds granular session tracking, forced logouts, custom redirects, and advanced multi-tab protections.', 'inactive-logout' ); ?>
            </p>
            <a class="ina-button ina-button-primary" target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( 'https://www.inactive-logout.com/pricing' ); ?>">
                <?php esc_html_e( 'Explore Inactive Logout Pro', 'inactive-logout' ); ?>
                <span class="dashicons dashicons-external" aria-hidden="true"></span>
            </a>
        </div>

        <ul class="ina-support__feature-list">
            <li>
                <a href="<?php echo esc_url( 'https://www.inactive-logout.com/blog/automatically-end-sessions-users-on-browser-tab-close-with-inactive-logout' ); ?>" target="_blank" rel="noopener noreferrer">
                    <?php esc_html_e( 'Automatic logout when closing the browser tab', 'inactive-logout' ); ?>
                </a>
            </li>
            <li><?php esc_html_e( 'Multi-tab activity synchronization', 'inactive-logout' ); ?></li>
            <li>
                <?php
                printf(
                /* translators: 1: opening link tag, 2: closing link tag, 3: opening strong tag, 4: closing strong tag */
                        esc_html__( '%1$sVisitor & Session Tracking%2$s %3$s(login/logout time, browser, online status, session duration, role, OS, IP)%4$s', 'inactive-logout' ),
                        '<a href="' . esc_url( 'https://www.inactive-logout.com/blog/how-to-track-user-login-logout-history-using-inactive-logout-pro' ) . '" target="_blank" rel="noopener noreferrer">',
                        '</a>',
                        '<strong>',
                        '</strong>'
                );
                ?>
            </li>
            <li>
                <a href="<?php echo esc_url( 'https://www.inactive-logout.com/blog/how-to-track-user-login-logout-history-using-inactive-logout-pro' ); ?>" target="_blank" rel="noopener noreferrer">
                    <?php esc_html_e( 'Individual user session history and per-user logouts', 'inactive-logout' ); ?>
                </a>
            </li>
            <li>
                <a href="<?php echo esc_url( 'https://www.inactive-logout.com/blog/how-to-force-logout-any-users-in-wordpress' ); ?>" target="_blank" rel="noopener noreferrer">
                    <?php esc_html_e( 'Force logout any active user from the admin dashboard', 'inactive-logout' ); ?>
                </a>
            </li>
            <li>
                <a href="<?php echo esc_url( 'https://www.inactive-logout.com/blog/how-to-force-logout-any-users-in-wordpress' ); ?>" target="_blank" rel="noopener noreferrer">
                    <?php esc_html_e( 'Instant logout popups for manually revoked sessions', 'inactive-logout' ); ?>
                </a>
            </li>
            <li><?php esc_html_e( 'Custom login and logout redirects per role or user', 'inactive-logout' ); ?></li>
            <li><?php esc_html_e( 'Expanded role-based settings and concurrent login priority overrides', 'inactive-logout' ); ?></li>
            <li><?php esc_html_e( 'Last active timestamp and real-time online status indicators', 'inactive-logout' ); ?></li>
            <li><?php esc_html_e( 'Disable inactive logout on specific pages or URLs', 'inactive-logout' ); ?></li>
            <li><?php esc_html_e( 'Full logout modal popup customization', 'inactive-logout' ); ?></li>
            <li><?php esc_html_e( 'Disable the native WordPress login popup after logout', 'inactive-logout' ); ?></li>
            <li><?php esc_html_e( 'OpenID Connect Generic Client compatibility (including Kinde)', 'inactive-logout' ); ?></li>
        </ul>
    </div>
<?php endif; ?>

<div class="ina-support__grid">
    <?php if ( $is_pro_active ) : ?>
        <div class="ina-support__card">
            <h4><?php esc_html_e( 'Priority Pro Support', 'inactive-logout' ); ?></h4>
            <p>
                <?php
                printf(
                /* translators: 1: opening support link, 2: closing link, 3: opening changelog link, 4: closing link */
                        esc_html__( 'Need assistance? Submit a ticket through the %1$sPro Support Portal%2$s or view recent releases on the %3$sChangelog%4$s.', 'inactive-logout' ),
                        '<a target="_blank" rel="noopener noreferrer" href="' . esc_url( 'https://inactive-logout.com/support/' ) . '">',
                        '</a>',
                        '<a target="_blank" rel="noopener noreferrer" href="' . esc_url( 'https://inactive-logout.com/changelogs/' ) . '">',
                        '</a>'
                );
                ?>
            </p>
        </div>
    <?php else : ?>
        <div class="ina-support__card">
            <h4><?php esc_html_e( 'Need Help?', 'inactive-logout' ); ?></h4>
            <p>
                <?php
                printf(
                /* translators: 1: opening forum link, 2: closing link, 3: opening contact link, 4: closing link */
                        esc_html__( 'Encountered an issue or have a question? Post in the %1$sWordPress.org Support Forum%2$s or %3$ssend a direct message%4$s.', 'inactive-logout' ),
                        '<a href="' . esc_url( 'https://wordpress.org/support/plugin/inactive-logout' ) . '" target="_blank" rel="noopener noreferrer">',
                        '</a>',
                        '<a href="' . esc_url( 'https://www.imdpen.com/contact' ) . '" target="_blank" rel="noopener noreferrer">',
                        '</a>'
                );
                ?>
            </p>
        </div>
    <?php endif; ?>

    <div class="ina-support__card">
        <h4><?php esc_html_e( 'Documentation', 'inactive-logout' ); ?></h4>
        <p>
            <?php
            printf(
            /* translators: %s: documentation link */
                    esc_html__( 'Browse setup guides, hooks, and troubleshooting steps in our %s.', 'inactive-logout' ),
                    '<a href="' . esc_url( 'https://docs.inactive-logout.com' ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'official documentation', 'inactive-logout' ) . '</a>'
            );
            ?>
        </p>
    </div>

    <div class="ina-support__card">
        <h4><?php esc_html_e( 'Contribute Translations', 'inactive-logout' ); ?></h4>
        <p>
            <?php
            printf(
            /* translators: %s: support email link */
                    esc_html__( 'Want to translate Inactive Logout into your language? Send your translation files to %s.', 'inactive-logout' ),
                    '<a href="mailto:support@inactive-logout.com">support@inactive-logout.com</a>'
            );
            ?>
        </p>
    </div>

    <div class="ina-support__card">
        <h4><?php esc_html_e( 'Rate the Plugin', 'inactive-logout' ); ?></h4>
        <p>
            <?php
            printf(
            /* translators: 1: opening review link, 2: closing link */
                    esc_html__( 'Enjoying Inactive Logout? Please take a moment to %1$sleave a 5-star review on WordPress.org%2$s.', 'inactive-logout' ),
                    '<a href="' . esc_url( 'https://wordpress.org/support/plugin/inactive-logout/reviews' ) . '" target="_blank" rel="noopener noreferrer">',
                    '</a>'
            );
            ?>
        </p>
    </div>
</div>
