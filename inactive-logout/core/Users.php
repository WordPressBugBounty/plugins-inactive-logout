<?php

namespace Codemanas\InactiveLogout;

use Codemanas\InactiveLogout\Helpers\ActivityHelper;

class Users {

	public function __construct() {
		add_action( 'wp', [ $this, 'touchCurrentUser' ], 0 );
		add_action( 'admin_init', [ $this, 'touchCurrentUser' ], 0 );
	}

	/**
	 * Refresh activity for the current authenticated request.
	 *
	 * @return void
	 */
	public function touchCurrentUser(): void {
		if ( ! is_user_logged_in() ) {
			return;
		}

		$token = wp_get_session_token();
		if ( empty( $token ) ) {
			return;
		}

		ActivityHelper::touch( get_current_user_id(), $token );
	}

	/**
	 * Logout the actual session from here
	 *
	 * @since 3.0.0
	 * @author Deepen
	 */
	public function logoutSession() {
		check_ajax_referer( '_inaajax', 'security' );
		$logged_out = false;

		if ( is_user_logged_in() ) {
			$this->setToastMessage();
			wp_logout();
			$logged_out = true;
		}

		wp_send_json( array(
			'isLoggedIn' => is_user_logged_in(),
			'loggedOut'  => $logged_out,
		) );

		wp_die();
	}

	private function setToastMessage() {
		Toast::instance()->setFlag();
	}

	private static ?Users $_instance = null;

	public static function getInstance(): ?Users {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}

		return self::$_instance;
	}
}