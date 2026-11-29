<?php

namespace Codemanas\InactiveLogout\Controllers\Admin;

use Codemanas\InactiveLogout\Helpers\CompatibilityHelper;

class TabController {

	protected TabRegistry $tabs;

	protected function __construct() {
		$this->tabs = TabRegistry::getInstance();
	}

	/**
	 * Get the raw tab slug from the request.
	 *
	 * @return string
	 */
	public function getRequestedTab(): string {
		$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : '';

		return $tab;
	}

	/**
	 * Get the canonical active tab slug.
	 *
	 * @return string
	 */
	public function getActiveTab(): string {
		$requested = $this->getRequestedTab();

		// Pro tabs are rendered by the addon through the settings hooks, so
		// preserve their slug instead of resolving to a free default tab.
		if ( CompatibilityHelper::isCompatibleProActive() && $this->tabs->isProTab( $requested ) ) {
			return $requested;
		}

		return $this->tabs->resolve( $requested );
	}

	/**
	 * Get the active section inside the shared general settings form.
	 *
	 * @return string
	 */
	public function getActiveSection(): string {
		$tab = $this->getActiveTab();

		if ( $this->tabs->has( $tab ) && $this->tabs->isGeneralSection( $tab ) ) {
			return $tab;
		}

		return $this->tabs->getDefaultTab();
	}

	public function handleTabRouter() {
		$tab = $this->getActiveTab();

		if ( $this->tabs->has( $tab ) ) {
			$template = $this->tabs->getTemplate( $tab );
			$active_tab = $tab;

			if ( CompatibilityHelper::isCompatibleProActive() && 'ina-user-based' === $tab ) {
				require_once INLOGOUT_ADDON_PLUGIN_VIEWS . $template;
			} else {
				require_once INACTIVE_LOGOUT_VIEWS . '/' . $template;
			}
		}

		// Old Pro templates do not understand the current view contract, so
		// keep their callbacks out of the settings screen until Pro is updated.
		if ( CompatibilityHelper::hasIncompatibleProVersion() ) {
			return;
		}

		/**
		 * Fires after the settings tab template is rendered.
		 *
		 * The first argument keeps the legacy `ina-basic` value for tabs that
		 * belong to the shared general settings form. The second argument is
		 * the canonical tab slug.
		 */
		$legacy_tab = $this->tabs->has( $tab ) ? $this->tabs->getLegacyTab( $tab ) : $tab;

		do_action( 'ina_after_settings_wrapper', $legacy_tab, $tab );
	}

	private static ?TabController $_instance = null;

	public static function getInstance(): ?TabController {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}

		return self::$_instance;
	}
}
