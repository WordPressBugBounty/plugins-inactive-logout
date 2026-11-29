<?php

namespace Codemanas\InactiveLogout;

use Codemanas\InactiveLogout\Helpers\SettingsHelper;

/**
 * Owns the post-logout toast notification lifecycle.
 *
 * The toast is rendered server-side because the logout redirect can leave the
 * React application entirely. This class keeps the cookie, markup, styles and
 * behaviour in one place so every surface renders the same notification.
 */
class Toast {

	public const COOKIE_NAME = 'ina_redirection_logged_out';

	public const REASON_IDLE = 'idle';

	public const REASON_MANUAL = 'manual';

	private const COOKIE_LIFETIME = 120;

	private const COOKIE_SEPARATOR = ':';

	private bool $captured = false;

	private bool $pending = false;

	private string $reason = self::REASON_IDLE;

	private bool $flagged = false;

	private bool $rendered = false;

	private bool $assetsRegistered = false;

	public function __construct() {
		// Consume the flag before any redirect template can print output.
		add_action( 'init', [ $this, 'capturePendingToast' ], 0 );

		// Run before redirect handlers so every normal logout gets a toast flag.
		add_action( 'wp_logout', [ $this, 'setManualLogoutFlag' ], 0, 0 );

		add_action( 'wp_enqueue_scripts', [ $this, 'maybeEnqueueAssets' ] );
		add_action( 'login_enqueue_scripts', [ $this, 'maybeEnqueueAssets' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueueAdminAssets' ] );

		add_action( 'wp_footer', [ $this, 'renderMarkup' ] );
		add_action( 'login_footer', [ $this, 'renderMarkup' ] );
		add_action( 'admin_footer', [ $this, 'renderMarkup' ] );
	}

	/**
	 * Read the one-time flag and remove it from the browser.
	 *
	 * `init` runs on the front end, in wp-admin and on wp-login.php, so the
	 * toast is consumed exactly once regardless of the logout destination.
	 */
	public function capturePendingToast(): void {
		if ( $this->captured ) {
			return;
		}

		$this->captured = true;

		if ( empty( $_COOKIE[ self::COOKIE_NAME ] ) ) {
			return;
		}

		$value = wp_unslash( $_COOKIE[ self::COOKIE_NAME ] );

		if ( is_string( $value ) ) {
			$this->pending = $this->isCookieValueValid( $value );
		}

		$this->clearFlag();
	}

	/**
	 * Set the one-time flag after a tracked logout.
	 *
	 * @param string $reason Logout reason, one of the REASON_* constants.
	 */
	public function setFlag( string $reason = self::REASON_IDLE ): void {
		if ( $this->flagged || ! $this->isValidReason( $reason ) ) {
			return;
		}

		if ( ! $this->isToastEnabled( $reason ) ) {
			return;
		}

		$this->flagged = true;

		nocache_headers();
		$this->writeCookie( $this->getCookieValue( $reason ), time() + self::COOKIE_LIFETIME );
	}

	/**
	 * Set the manual logout flag from the core `wp_logout` action.
	 *
	 * A dedicated callback keeps the user ID passed by WordPress from being
	 * treated as a toast reason. If the idle AJAX handler already set a reason
	 * in this request, that reason wins.
	 */
	public function setManualLogoutFlag(): void {
		$this->setFlag( self::REASON_MANUAL );
	}

	/**
	 * Whether a valid logout flag is waiting to be shown.
	 */
	public function shouldShowToast(): bool {
		return $this->pending
			&& ! is_user_logged_in()
			&& $this->isToastEnabled( $this->reason );
	}

	/**
	 * Enqueue the toast assets when a toast will be printed.
	 */
	public function maybeEnqueueAssets(): void {
		if ( ! $this->shouldShowToast() ) {
			return;
		}

		$this->enqueueAssets();
	}

	/**
	 * The settings screen also needs the assets for the live preview.
	 *
	 * @param string $hook_suffix Admin screen hook suffix.
	 */
	public function enqueueAdminAssets( $hook_suffix ): void {
		$settings_hooks = [ 'settings_page_inactive-logout', 'toplevel_page_inactive-logout' ];

		if ( ! in_array( $hook_suffix, $settings_hooks, true ) ) {
			return;
		}

		$this->enqueueAssets();
	}

	/**
	 * Print the toast markup once on the current request.
	 */
	public function renderMarkup(): void {
		if ( $this->rendered || ! $this->shouldShowToast() ) {
			return;
		}

		$this->rendered = true;

		echo $this->getMarkup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup is escaped by getMarkup().
	}

	/**
	 * Get the configured toast message, falling back to a reason-aware default.
	 *
	 * @param string|null $reason Logout reason. Defaults to the captured reason.
	 */
	public function getMessage( ?string $reason = null ): string {
		$reason      = $reason ?? ( $this->pending ? $this->reason : self::REASON_IDLE );
		$message_key = self::REASON_MANUAL === $reason ? 'manual_logout_toast_message' : 'after_redirection_toast_message';
		$message     = SettingsHelper::get( $message_key );
		$message     = is_string( $message ) ? trim( $message ) : '';

		if ( '' === $message ) {
			$message = self::getDefaultMessage( $reason );
		}

		return (string) apply_filters( 'ina_logout_toast_message', $message, $reason );
	}

	/**
	 * Get the translated default message for a logout reason.
	 *
	 * @param string $reason Logout reason, one of the REASON_* constants.
	 */
	public static function getDefaultMessage( string $reason = self::REASON_IDLE ): string {
		if ( self::REASON_MANUAL === $reason ) {
			return __( 'You have been logged out.', 'inactive-logout' );
		}

		return __( 'You have been automatically logged out due to inactivity.', 'inactive-logout' );
	}

	/**
	 * Build the toast markup.
	 *
	 * @param string|null $message Optional message override.
	 */
	public function getMarkup( $message = null ): string {
		if ( null === $message ) {
			$message = $this->getMessage();
		}

		$message = is_string( $message ) ? $message : '';

		ob_start();
		?>
        <div class="ina-logout-toast-container">
            <div aria-live="assertive" role="alert" class="ina-logout-toast__content">
                <svg viewBox="0 0 24 24" width="100%" height="100%" fill="#f1c40f" aria-hidden="true" focusable="false">
                    <path d="M12 0a12 12 0 1012 12A12.013 12.013 0 0012 0zm.25 5a1.5 1.5 0 11-1.5 1.5 1.5 1.5 0 011.5-1.5zm2.25 13.5h-4a1 1 0 010-2h.75a.25.25 0 00.25-.25v-4.5a.25.25 0 00-.25-.25h-.75a1 1 0 010-2h1a2 2 0 012 2v4.75a.25.25 0 00.25.25h.75a1 1 0 110 2z"></path>
                </svg>
                <p><?php echo esc_html( $message ); ?></p>
            </div>
            <button class="ina-logout-toast__close" type="button" aria-label="<?php echo esc_attr__( 'Close notification', 'inactive-logout' ); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path d="M 4.7070312 3.2929688 L 3.2929688 4.7070312 L 10.585938 12 L 3.2929688 19.292969 L 4.707031 20.707031 L 12 13.414062 L 19.292969 20.707031 L 20.707031 19.292969 L 13.414062 12 L 20.707031 4.7070312 L 19.292969 3.2929688 L 12 10.585938 L 4.7070312 3.2929688 z"></path>
                </svg>
            </button>
        </div>
		<?php
		return ob_get_clean();
	}

	/**
	 * Get the shared toast CSS.
	 */
	public static function getCss(): string {
		return <<<'CSS'
.ina-logout-toast-container {
    z-index: 99999;
    position: fixed;
    width: min(400px, calc(100vw - 40px));
    box-sizing: border-box;
    color: #000;
    top: 20px;
    right: 20px;
    padding: 20px;
    background: #fff;
    line-height: 26px;
    border-radius: 6px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
    animation: bounceInRightToastr 0.4s ease both;
}

@keyframes bounceInRightToastr {
    0% { opacity: 0; transform: translateX(300%); }
    60% { opacity: 1; transform: translateX(-25px); }
    80% { transform: translateX(10px); }
    100% { transform: translateX(0); }
}

.ina-logout-toast__content {
    display: flex;
    gap: 10px;
    align-items: center;
    position: relative;
}

.ina-logout-toast__content p {
    margin: 0;
    font-size: 1rem;
    color: #545454;
}

.ina-logout-toast__content svg {
    width: 40px;
    height: 40px;
}

.ina-logout-toast__close {
    position: absolute;
    right: 5px;
    top: 5px;
    background: transparent;
    border: none;
    cursor: pointer;
}

.ina-logout-toast__close:focus-visible {
    outline: 2px solid #7b2d8e;
    outline-offset: 2px;
}
CSS;
	}

	/**
	 * Get the delegated close handler.
	 */
	public static function getScript(): string {
		return <<<'JS'
document.addEventListener('click', function (event) {
    const target = event.target instanceof Element ? event.target : null;
    const button = target ? target.closest('.ina-logout-toast__close') : null;

    if (!button) {
        return;
    }

    const toast = button.closest('.ina-logout-toast-container');

    if (toast) {
        toast.remove();
    }
});
JS;
	}

	/**
	 * Register and enqueue the shared toast assets.
	 */
	private function enqueueAssets(): void {
		if ( ! $this->assetsRegistered ) {
			wp_register_style( 'inactive-logout-toast', false, [], INACTIVE_LOGOUT_VERSION );
			wp_add_inline_style( 'inactive-logout-toast', self::getCss() );

			wp_register_script( 'inactive-logout-toast', '', [], INACTIVE_LOGOUT_VERSION, true );
			wp_add_inline_script( 'inactive-logout-toast', self::getScript() );

			$this->assetsRegistered = true;
		}

		wp_enqueue_style( 'inactive-logout-toast' );
		wp_enqueue_script( 'inactive-logout-toast' );
	}

	/**
	 * Get the signed cookie value for a logout reason.
	 *
	 * @param string $reason Logout reason, one of the REASON_* constants.
	 */
	private function getCookieValue( string $reason = self::REASON_IDLE ): string {
		return $reason . self::COOKIE_SEPARATOR . wp_hash( self::COOKIE_NAME . self::COOKIE_SEPARATOR . $reason );
	}

	/**
	 * Get the legacy cookie value used before reasons were signed.
	 */
	private function getLegacyCookieValue(): string {
		return wp_hash( self::COOKIE_NAME );
	}

	/**
	 * Verify a cookie value and read its reason.
	 *
	 * The legacy format is accepted as an idle logout so cookies issued before
	 * the reason-aware format keep working until they expire.
	 */
	private function isCookieValueValid( string $value ): bool {
		if ( hash_equals( $this->getLegacyCookieValue(), $value ) ) {
			$this->reason = self::REASON_IDLE;

			return true;
		}

		$parts = explode( self::COOKIE_SEPARATOR, $value, 2 );

		if ( 2 !== count( $parts ) ) {
			return false;
		}

		$reason = $parts[0];

		if ( ! $this->isValidReason( $reason ) || ! hash_equals( $this->getCookieValue( $reason ), $value ) ) {
			return false;
		}

		$this->reason = $reason;

		return true;
	}

	/**
	 * Whether a logout reason is supported.
	 */
	private function isValidReason( string $reason ): bool {
		return in_array( $reason, [ self::REASON_IDLE, self::REASON_MANUAL ], true );
	}

	/**
	 * Whether the toast is enabled for a logout reason.
	 *
	 * @param string $reason Logout reason, one of the REASON_* constants.
	 */
	private function isToastEnabled( string $reason ): bool {
		$setting = self::REASON_MANUAL === $reason
			? 'show_manual_logout_toast_notification'
			: 'show_toast_notification';

		return ! empty( SettingsHelper::get( $setting ) );
	}

	/**
	 * Write or delete the toast flag cookie.
	 *
	 * @param string $value   Cookie value.
	 * @param int    $expires Expiration timestamp.
	 */
	private function writeCookie( string $value, int $expires ): void {
		setcookie(
			self::COOKIE_NAME,
			$value,
			[
				'expires'  => $expires,
				'path'     => '/',
				'secure'   => is_ssl(),
				'httponly' => true,
				'samesite' => 'Lax',
			]
		);
	}

	/**
	 * Delete the toast flag cookie.
	 */
	private function clearFlag(): void {
		$this->writeCookie( '', time() - HOUR_IN_SECONDS );
	}

	private static ?Toast $_instance = null;

	public static function instance(): Toast {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}

		return self::$_instance;
	}
}
