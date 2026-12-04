<?php

namespace Codemanas\InactiveLogout\Controllers\Admin;

use Codemanas\InactiveLogout\Helpers\CompatibilityHelper;

/**
 * Registry for the settings screen navigation.
 *
 * Keeps the tab definitions in one place so the sidebar, router, and section
 * templates all agree on the same slugs and labels.
 */
class TabRegistry {

	/**
	 * Registered tabs keyed by slug.
	 *
	 * @var array
	 */
	protected array $tabs = [];

	/**
	 * Navigation groups in display order.
	 *
	 * @var array
	 */
	protected array $groups = [];

	/**
	 * Legacy slugs mapped to their canonical replacement.
	 *
	 * @var array
	 */
	protected array $aliases = [
		'ina-basic' => 'ina-idle',
	];

	/**
	 * Tab slugs owned by the Pro addon and rendered through its hooks.
	 *
	 * @var array
	 */
	protected array $proTabs = [
		'ina-addon-settings',
		'ina-modal-settings',
		'ina-track-sessions',
		'ina-logs',
	];

	/**
	 * Default tab when no valid tab is requested.
	 *
	 * @var string
	 */
	protected string $defaultTab = 'ina-idle';

	private static ?TabRegistry $_instance = null;

	public static function getInstance(): ?TabRegistry {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}

		return self::$_instance;
	}

	protected function __construct() {
		$this->tabs = [
			'ina-idle'           => [
				'label'      => __( 'Idle Logout', 'inactive-logout' ),
				'heading'    => __( 'Idle Logout Settings', 'inactive-logout' ),
				'icon'       => 'dashicons-clock',
				'template'   => 'settings/tabs/general/panel.php',
				'partial'    => 'settings/tabs/general/sections/idle.php',
				'group'      => 'session',
				'general'    => true,
				'legacy_tab' => 'ina-basic',
				'is_pro'     => false,
			],
			'ina-redirect'       => [
				'label'      => __( 'Redirection', 'inactive-logout' ),
				'heading'    => __( 'Redirection Settings', 'inactive-logout' ),
				'icon'       => 'dashicons-external',
				'template'   => 'settings/tabs/general/panel.php',
				'partial'    => 'settings/tabs/general/sections/redirect.php',
				'group'      => 'session',
				'general'    => true,
				'legacy_tab' => 'ina-basic',
				'is_pro'     => false,
			],
			'ina-toast'          => [
				'label'      => __( 'Toast Logout', 'inactive-logout' ),
				'heading'    => __( 'Toast Logout Settings', 'inactive-logout' ),
				'icon'       => 'dashicons-megaphone',
				'template'   => 'settings/tabs/general/panel.php',
				'partial'    => 'settings/tabs/general/sections/toast.php',
				'group'      => 'session',
				'general'    => true,
				'legacy_tab' => 'ina-basic',
				'is_pro'     => false,
			],
			'ina-localization'   => [
				'label'      => __( 'Localization', 'inactive-logout' ),
				'heading'    => __( 'Localization Settings', 'inactive-logout' ),
				'icon'       => 'dashicons-translation',
				'template'   => 'settings/tabs/general/panel.php',
				'partial'    => 'settings/tabs/general/sections/localization.php',
				'group'      => 'session',
				'general'    => true,
				'legacy_tab' => 'ina-basic',
				'is_pro'     => false,
			],
			'ina-advanced'       => [
				'label'       => __( 'Role Based', 'inactive-logout' ),
				'heading'     => __( 'Role Based Settings', 'inactive-logout' ),
				'description' => __( 'Configure timeout, redirect, and login rules for each user role.', 'inactive-logout' ),
				'icon'        => 'dashicons-groups',
				'template'    => 'settings/tabs/role-based/panel.php',
				'group'       => 'access',
				'general'     => false,
				'is_pro'     => false,
			],
			'ina-login-limits'   => [
				'label'      => __( 'Login Limits', 'inactive-logout' ),
				'heading'    => __( 'Login Limit Settings', 'inactive-logout' ),
				'icon'       => 'dashicons-lock',
				'template'   => 'settings/tabs/general/panel.php',
				'partial'    => 'settings/tabs/general/sections/login-limits.php',
				'group'      => 'access',
				'general'    => true,
				'legacy_tab' => 'ina-basic',
				'is_pro'     => false,
			],
			'ina-user-based'     => [
				'label'       => __( 'User Based', 'inactive-logout' ),
				'heading'     => __( 'User Based Settings', 'inactive-logout' ),
				'description' => __( 'Configure timeout, redirect, and more by user.', 'inactive-logout' ),
				'icon'        => 'dashicons-admin-users',
				'template'    => 'settings/tabs/user-based/panel.php',
				'group'       => 'access',
				'general'     => false,
				'is_pro'      => true,
			],
			'ina-track-sessions' => [
				'label'       => __( 'Track Sessions', 'inactive-logout' ),
				'heading'     => __( 'Track Sessions', 'inactive-logout' ),
				'description' => __( 'Review login, logout, browser, IP, and online-status details for every session.', 'inactive-logout' ),
				'icon'        => 'dashicons-visibility',
				'template'    => 'settings/tabs/track-sessions/panel.php',
				'group'       => 'access',
				'general'     => false,
				'is_pro'      => true,
			],
			'ina-support'        => [
				'label'       => __( 'Resources', 'inactive-logout' ),
				'heading'     => __( 'Support & Resources', 'inactive-logout' ),
				'description' => __( 'Get help, explore documentation, or upgrade to unlock advanced session controls.', 'inactive-logout' ),
				'icon'        => 'dashicons-admin-comments',
				'template'    => 'settings/tabs/support/panel.php',
				'group'       => 'help',
				'general'     => false,
				'is_pro'     => false,
			],
		];

		$this->groups = [
			'session' => [
				'label' => __( 'Session & Logout', 'inactive-logout' ),
				'tabs'  => [ 'ina-idle', 'ina-toast', 'ina-redirect', 'ina-localization' ],
			],
			'access'  => [
				'label' => __( 'Access & Limits', 'inactive-logout' ),
				'tabs'  => [ 'ina-advanced', 'ina-login-limits', 'ina-user-based', 'ina-track-sessions' ],
			],
		];

		// Compatible Pro installs provide their own Track Sessions screen.
		if ( CompatibilityHelper::isCompatibleProActive() ) {
			unset( $this->tabs['ina-track-sessions'] );
			$this->groups['access']['tabs'] = array_values(
				array_diff( $this->groups['access']['tabs'], [ 'ina-track-sessions' ] )
			);
		}

		if ( ! CompatibilityHelper::isProActive() ) {
			$this->groups['help'] = [
				'label' => __( 'Help', 'inactive-logout' ),
				'tabs'  => [ 'ina-support' ],
			];
		}
	}

	/**
	 * Get the fallback tab slug.
	 *
	 * @return string
	 */
	public function getDefaultTab(): string {
		return $this->defaultTab;
	}

	/**
	 * Whether a canonical or legacy slug is registered.
	 *
	 * @param string $slug Tab slug.
	 *
	 * @return bool
	 */
	public function has( string $slug ): bool {
		$slug = $this->aliases[ $slug ] ?? $slug;

		return isset( $this->tabs[ $slug ] );
	}

	/**
	 * Whether a slug belongs to the Pro addon.
	 *
	 * @param string $slug Tab slug.
	 *
	 * @return bool
	 */
	public function isProTab( string $slug ): bool {
		return in_array( $slug, $this->proTabs, true );
	}

	/**
	 * Resolve a requested slug to its canonical value.
	 *
	 * @param string $slug Requested tab slug.
	 *
	 * @return string
	 */
	public function resolve( string $slug ): string {
		if ( isset( $this->aliases[ $slug ] ) ) {
			return $this->aliases[ $slug ];
		}

		return isset( $this->tabs[ $slug ] ) ? $slug : $this->defaultTab;
	}

	/**
	 * Get a registered tab definition.
	 *
	 * @param string $slug Canonical or legacy tab slug.
	 *
	 * @return array
	 */
	public function get( string $slug ): array {
		$slug = $this->resolve( $slug );

		return $this->tabs[ $slug ];
	}

	/**
	 * Get the template file name for a tab.
	 *
	 * @param string $slug Canonical or legacy tab slug.
	 *
	 * @return string
	 */
	public function getTemplate( string $slug ): string {
		$tab = $this->get( $slug );

		return $tab['template'];
	}

	/**
	 * Get the server-rendered panel heading for a tab.
	 *
	 * @param string $slug Canonical or legacy tab slug.
	 *
	 * @return string
	 */
	public function getHeading( string $slug ): string {
		if ( ! $this->has( $slug ) ) {
			return '';
		}

		$tab = $this->get( $slug );

		return (string) ( $tab['heading'] ?? $tab['label'] ?? '' );
	}

	/**
	 * Get navigation groups with their tab definitions attached.
	 *
	 * @return array
	 */
	public function getGroups(): array {
		$groups = [];

		foreach ( $this->groups as $group_id => $group ) {
			$groups[ $group_id ] = [
				'id'    => $group_id,
				'label' => $group['label'],
				'items' => [],
			];

			foreach ( $group['tabs'] as $slug ) {
				$groups[ $group_id ]['items'][] = array_merge(
					[ 'slug' => $slug ],
					$this->tabs[ $slug ]
				);
			}
		}

		return $groups;
	}

	/**
	 * Whether a tab belongs to the shared general settings form.
	 *
	 * @param string $slug Canonical or legacy tab slug.
	 *
	 * @return bool
	 */
	public function isGeneralSection( string $slug ): bool {
		$tab = $this->get( $slug );

		return ! empty( $tab['general'] );
	}

	/**
	 * Get the legacy tab slug for hooks and old links.
	 *
	 * @param string $slug Canonical or legacy tab slug.
	 *
	 * @return string
	 */
	public function getLegacyTab( string $slug ): string {
		$tab = $this->get( $slug );

		return $tab['legacy_tab'] ?? $this->resolve( $slug );
	}
}
