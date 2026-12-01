<?php

namespace Codemanas\InactiveLogout;

use Codemanas\InactiveLogout\Helpers\ConcurrentLoginHelper;
use Codemanas\InactiveLogout\Helpers\OptionHelper;
use WP_Error;
use WP_Session_Tokens;
use WP_User;

/**
 * Core Functions for Concurrent Logins
 *
 * Derived from Prevent Concurrent Logins by Frankie Jarrett
 *
 * @since  1.1.0
 */
class ConcurrentLogin {

	/**
	 * User ID captured when WordPress issues a login session.
	 *
	 * @var int
	 */
	private int $login_user_id = 0;

	/**
	 * Raw session token captured when WordPress issues a login session.
	 *
	 * @var string
	 */
	private string $login_token = '';

	/**
	 * Inactive_Concurrent_Login_Functions constructor.
	 */
	public function __construct() {
		add_action( 'set_logged_in_cookie', array( $this, 'capture_login_token' ), 10, 6 );
		add_action( 'wp_login', array( $this, 'enforce_on_login' ), 10, 2 );
		add_filter( 'wp_authenticate_user', array( $this, 'block_new_login' ), 1000 );
	}

	/**
	 * Detect if the current user has multiple sessions
	 *
	 * @return bool
	 * @since  1.1.0
	 */
	public function user_has_multiple_sessions() {
		return ( is_user_logged_in() && count( wp_get_all_sessions() ) > 1 );
	}

	/**
	 * Get the user's current session array
	 *
	 * @return array
	 */
	public function get_current_session() {
		$sessions = WP_Session_Tokens::get_instance( get_current_user_id() );

		return $sessions->get( wp_get_session_token() );
	}

	/**
	 * Capture the session token created for a successful login.
	 *
	 * WordPress creates the session before firing this action but has not sent
	 * the auth cookie to the browser yet. Holding the token here lets the
	 * login-time enforcer protect the session that is being established.
	 *
	 * @param  string $logged_in_cookie Logged-in cookie value. Unused.
	 * @param  int    $expire           Cookie grace-period timestamp. Unused.
	 * @param  int    $expiration       Cookie expiration timestamp. Unused.
	 * @param  int    $user_id          User ID.
	 * @param  string $scheme           Authentication scheme. Unused.
	 * @param  string $token            Raw session token.
	 *
	 * @return void
	 */
	public function capture_login_token( $logged_in_cookie, $expire, $expiration, $user_id, $scheme, $token ) {
		unset( $logged_in_cookie, $expire, $expiration, $scheme );

		$this->login_user_id = absint( $user_id );
		$this->login_token   = is_string( $token ) ? $token : '';
	}

	/**
	 * Enforce logout modes for a newly created login session.
	 *
	 * Existing sessions are deliberately left alone: changing the settings or
	 * loading a page must not log out a user who is already signed in.
	 *
	 * @param  string  $user_login Username. Unused.
	 * @param  WP_User $user       Authenticated user.
	 *
	 * @return void
	 */
	public function enforce_on_login( $user_login, $user ) {
		unset( $user_login );

		$user_id          = $user instanceof WP_User ? (int) $user->ID : 0;
		$captured_user_id = $this->login_user_id;
		$token            = $this->login_token;

		$this->login_user_id = 0;
		$this->login_token   = '';

		if ( ! $user_id || '' === $token || $user_id !== $captured_user_id || wp_doing_cron() ) {
			return;
		}

		if ( ! $this->is_user_enforced( $user_id, $user, 'authentication' ) ) {
			return;
		}

		/**
		 * Filter to allow certain users to have concurrent sessions when necessary
		 *
		 * @param  bool  $prevent
		 * @param  int   $user_id  ID of the current user
		 *
		 * @return bool
		 */
		if ( false === (bool) apply_filters( 'ina_allow_multiple_sessions', true, $user_id ) ) {
			return;
		}

		/**
		 * Legacy filter to disable count-based enforcement.
		 */
		if ( false === (bool) apply_filters( 'ina_limit_logins_by_count', $user_id ) ) {
			return;
		}

		$mode = ConcurrentLoginHelper::getMode();

		if ( 'block_new' === $mode ) {
			return;
		}

		$manager      = WP_Session_Tokens::get_instance( $user_id );
		$sessions     = $this->get_verifier_sessions( $manager );
		$new_verifier = hash( 'sha256', $token );

		// Without the freshly created session there is nothing safe to protect.
		if ( ! isset( $sessions[ $new_verifier ] ) ) {
			return;
		}

		if ( 'logout_all' === $mode ) {
			$this->logout_all( $user_id, $sessions, $new_verifier, $manager );

			return;
		}

		if ( 'logout_oldest' === $mode ) {
			$this->logout_oldest( $user_id, $sessions, $user, $manager, $new_verifier );
		}
	}

	/**
	 * Block a new login when Block New is selected and the limit is reached.
	 *
	 * @param  WP_User|WP_Error  $user WordPress user or error from an earlier authenticator.
	 *
	 * @return WP_User|WP_Error
	 */
	public function block_new_login( $user ) {
		if ( is_wp_error( $user ) || ! $user instanceof WP_User || wp_doing_cron() ) {
			return $user;
		}

		if ( 'block_new' !== ConcurrentLoginHelper::getMode() ) {
			return $user;
		}

		if ( ! $this->is_user_enforced( $user->ID, $user, 'authentication' ) ) {
			return $user;
		}

		$limit = $this->get_limit_for_user( $user->ID, $user );
		$sessions = WP_Session_Tokens::get_instance( $user->ID )->get_all();

		if ( count( $sessions ) < $limit ) {
			return $user;
		}

		/**
		 * Fires immediately before a login is blocked by the login limit.
		 *
		 * @param  WP_User  $user  User attempting to log in.
		 * @param  int      $limit Effective login limit.
		 */
		do_action( 'ina_concurrent_login_blocked', $user, $limit );

		$message = '<p>' . esc_html__( 'User login has reached its limit. Please logout from other devices to continue login in.', 'inactive-logout' ) . '</p>';

		/**
		 * Filter the message shown when a new login is blocked.
		 *
		 * @param  string   $message Default message.
		 * @param  WP_User  $user    User attempting to log in.
		 * @param  int      $limit   Effective login limit.
		 */
		$message = apply_filters( 'ina_concurrent_blocked_message', $message, $user, $limit );

		/**
		 * Filter the title used when a new login is blocked.
		 *
		 * @param  string   $title Default title.
		 * @param  WP_User  $user  User attempting to log in.
		 */
		$title = apply_filters( 'ina_concurrent_blocked_title', __( 'Login Limit Reached', 'inactive-logout' ), $user );

		/**
		 * Filter whether an AJAX login receives a WP_Error instead of a wp_die screen.
		 *
		 * @param  bool     $use_error Use the AJAX error response.
		 * @param  WP_User  $user     User attempting to log in.
		 */
		$use_error = apply_filters( 'ina_concurrent_blocked_use_ajax_error', true, $user );

		if ( wp_doing_ajax() && $use_error ) {
			return new WP_Error( 'ina_concurrent_login_limit', $message );
		}

		wp_die( wp_kses_post( $message ), esc_html( $title ) );

		return $user;
	}

	/**
	 * Get the effective limit for a user.
	 *
	 * @param  int          $user_id User ID.
	 * @param  WP_User|null $user    User object when available.
	 *
	 * @return int
	 */
	public function get_limit_for_user( $user_id, $user = null ): int {
		$limit = ConcurrentLoginHelper::getLimit();

		/**
		 * Filter the effective login limit for a user.
		 *
		 * @param  int          $limit   Default limit from settings.
		 * @param  int          $user_id User ID.
		 * @param  WP_User|null $user    User object when available.
		 */
		$limit = apply_filters( 'ina_concurrent_login_limit_for_user', $limit, $user_id, $user );

		return max( 1, absint( $limit ) );
	}

	/**
	 * Get sessions keyed by their WordPress session verifier.
	 *
	 * WP_Session_Tokens::get_all() drops verifier keys on WordPress 7.1+, so
	 * the protected get_sessions() method is used to keep them. Destroying a
	 * specific session requires its verifier, not the raw cookie token.
	 *
	 * @param  WP_Session_Tokens $manager Session manager.
	 *
	 * @return array<string,array> Sessions keyed by verifier.
	 */
	private function get_verifier_sessions( $manager ): array {
		try {
			$method = new \ReflectionMethod( $manager, 'get_sessions' );
			if ( PHP_VERSION_ID < 80100 ) {
				$method->setAccessible( true );
			}
			$sessions = $method->invoke( $manager );

			if ( is_array( $sessions ) ) {
				return $sessions;
			}
		} catch ( \ReflectionException $e ) {
			// Fall back to the public API below.
		}

		return wp_get_all_sessions();
	}

	/**
	 * Destroy a session by its verifier.
	 *
	 * @param  WP_Session_Tokens $manager  Session manager.
	 * @param  string            $verifier Session verifier.
	 *
	 * @return void
	 */
	private function destroy_verifier_session( $manager, string $verifier ): void {
		try {
			$method = new \ReflectionMethod( $manager, 'update_session' );
			if ( PHP_VERSION_ID < 80100 ) {
				$method->setAccessible( true );
			}
			$method->invoke( $manager, $verifier, null );

			return;
		} catch ( \ReflectionException $e ) {
			// Fall back to the public API below.
		}

		if ( is_object( $manager ) && method_exists( $manager, 'destroy' ) ) {
			$manager->destroy( $verifier );
		}
	}

	/**
	 * Whether concurrent login enforcement applies to a user.
	 *
	 * @param  int          $user_id User ID.
	 * @param  WP_User|null $user    User object when available.
	 *
	 * @return bool
	 */
	private function is_user_enforced( $user_id, $user = null, $context = 'session' ): bool {
		if ( ! $this->is_feature_enabled( $user_id, $user, $context ) ) {
			return false;
		}

		/**
		 * Filter whether concurrent login enforcement applies to a user.
		 *
		 * @param  bool         $enforce Default enforcement state.
		 * @param  int          $user_id User ID.
		 * @param  WP_User|null $user    User object when available.
		 * @param  string       $context Either "session" or "authentication".
		 */
		$enforce = apply_filters( 'ina_concurrent_login_allow_user', true, $user_id, $user, $context );

		return false !== (bool) $enforce;
	}

	/**
	 * Determine whether concurrent login enforcement is enabled for a user.
	 *
	 * Hierarchy: Global < Role Based < User Based (User Based is applied via `ina_concurrent_login_enabled`, highest).
	 * - Global: "__ina_concurrent_login" enables enforcement by default.
	 * - Role Based: if a matching role setting exists, a checked "enforce" flag (disabled_concurrent_login truthy)
	 *   enables enforcement (overrides global). If unchecked/falsy, enforcement is disabled for that role in all
	 *   contexts (session and authentication).
	 * - User Based: highest priority; addons set this via the `ina_concurrent_login_enabled` filter.
	 *
	 * @param  int          $user_id User ID.
	 * @param  WP_User|null $user    User object when available.
	 * @param  string       $context Either "session" or "authentication".
	 *
	 * @return bool
	 */
	private function is_feature_enabled( $user_id, $user = null, $context = 'session' ): bool {
		$enabled      = ! empty( OptionHelper::get( '__ina_concurrent_login' ) );
		$role_setting = $this->get_role_setting_for_user( $user_id, $user );

		// Role Based overrides (Global < Role Based).
		if ( null !== $role_setting ) {
			if ( ! empty( $role_setting['disabled_concurrent_login'] ) ) {
				// Checked/enforce: override global to enable.
				$enabled = true;
			} else {
				// Unchecked: never enforce for this role in any context.
				$enabled = false;
			}
		}

		/**
		 * Filter whether concurrent login enforcement is enabled.
		 * User Based (highest) should be applied here by addons.
		 *
		 * @param  bool         $enabled Current enforcement state.
		 * @param  int          $user_id User ID.
		 * @param  WP_User|null $user    User object when available.
		 * @param  string       $context Either "session" or "authentication".
		 */
		return false !== (bool) apply_filters( 'ina_concurrent_login_enabled', $enabled, $user_id, $user, $context );
	}

	/**
	 * Get the role setting that applies to a user.
	 *
	 * @param  int          $user_id User ID.
	 * @param  WP_User|null $user    User object when available.
	 *
	 * @return array|null
	 */
	private function get_role_setting_for_user( $user_id, $user = null ): ?array {
		if ( empty( OptionHelper::get( '__ina_enable_timeout_multiusers' ) ) ) {
			return null;
		}

		$settings = OptionHelper::get( '__ina_multiusers_settings' );
		if ( ! is_array( $settings ) ) {
			return null;
		}

		$user = $user instanceof WP_User ? $user : get_user_by( 'id', $user_id );
		if ( ! $user ) {
			return null;
		}

		$roles = (array) $user->roles;
		if ( empty( $roles ) ) {
			$roles = array( 'no_role' );
		}

		foreach ( $settings as $setting ) {
			if ( ! is_array( $setting ) || empty( $setting['role'] ) ) {
				continue;
			}

			if ( in_array( $setting['role'], $roles, true ) ) {
				return $setting;
			}
		}

		return null;
	}

	/**
	 * Destroy every session except the one created by this login.
	 *
	 * @param  int               $user_id      User ID.
	 * @param  array             $sessions     Sessions keyed by verifier.
	 * @param  string            $new_verifier Verifier for the new session.
	 * @param  WP_Session_Tokens $manager      Session manager.
	 *
	 * @return void
	 */
	private function logout_all( $user_id, array $sessions, string $new_verifier, $manager ) {
		if ( ! isset( $sessions[ $new_verifier ] ) ) {
			return;
		}

		$destroyed = array_values( array_diff( array_keys( $sessions ), array( $new_verifier ) ) );

		if ( empty( $destroyed ) ) {
			return;
		}

		foreach ( $destroyed as $verifier ) {
			$this->destroy_verifier_session( $manager, $verifier );
		}

		do_action( 'ina_sessionsLoggedOut', $user_id, $destroyed, 'logout_all' );
		do_action( 'ina_otherSessionsLoggedOut', $user_id );
	}

	/**
	 * Destroy the oldest sessions until the user is within the limit.
	 *
	 * The session created by this login is never a candidate, so a fresh login
	 * cannot be undone by the enforcement that it triggered.
	 *
	 * @param  int               $user_id      User ID.
	 * @param  array             $sessions     Sessions keyed by verifier.
	 * @param  WP_User|null      $user         User object when available.
	 * @param  WP_Session_Tokens $manager      Session manager.
	 * @param  string            $new_verifier Verifier for the new session.
	 *
	 * @return void
	 */
	private function logout_oldest( $user_id, array $sessions, $user, $manager, string $new_verifier ) {
		$limit    = $this->get_limit_for_user( $user_id, $user );
		$total    = count( $sessions );
		$to_prune = $total - $limit;

		if ( $to_prune < 1 || ! isset( $sessions[ $new_verifier ] ) ) {
			return;
		}

		$candidates = $sessions;
		unset( $candidates[ $new_verifier ] );

		if ( empty( $candidates ) ) {
			return;
		}

		$tokens = $this->get_oldest_tokens( $candidates, min( $to_prune, count( $candidates ) ), $new_verifier );

		if ( empty( $tokens ) ) {
			return;
		}

		foreach ( $tokens as $token ) {
			$this->destroy_verifier_session( $manager, $token );
		}

		do_action( 'ina_sessionsLoggedOut', $user_id, $tokens, 'logout_oldest' );
		do_action( 'ina_otherSessionsLoggedOut', $user_id );
	}

	/**
	 * Get the oldest session verifiers.
	 *
	 * When login timestamps match, the current session is sorted last so a
	 * newly created session is not destroyed instead of the older one.
	 *
	 * @param  array  $sessions         Sessions keyed by verifier.
	 * @param  int    $count            Number of verifiers to return.
	 * @param  string $current_verifier Verifier for the current session.
	 *
	 * @return string[]
	 */
	private function get_oldest_tokens( array $sessions, int $count, string $current_verifier = '' ): array {
		$items = array();

		foreach ( $sessions as $verifier => $session ) {
			$items[] = array(
				'verifier' => (string) $verifier,
				'login'    => isset( $session['login'] ) ? (int) $session['login'] : 0,
			);
		}

		usort( $items, function ( $a, $b ) use ( $current_verifier ) {
			if ( $a['login'] === $b['login'] ) {
				$a_is_current = $a['verifier'] === $current_verifier;
				$b_is_current = $b['verifier'] === $current_verifier;

				if ( $a_is_current !== $b_is_current ) {
					return $a_is_current ? 1 : -1;
				}

				return strcmp( $a['verifier'], $b['verifier'] );
			}

			return $a['login'] < $b['login'] ? -1 : 1;
		} );

		return array_column( array_slice( $items, 0, $count ), 'verifier' );
	}

	/**
	 * Instance property
	 *
	 * @var null
	 */
	private static $_instance = null;

	/**
	 * Create only one instance so that it may not Repeat
	 *
	 * @since 1.0.0
	 */
	public static function getInstance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}

		return self::$_instance;
	}
}
