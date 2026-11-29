<?php

namespace Codemanas\InactiveLogout\Views;

use Codemanas\InactiveLogout\Controllers\Admin\TabRegistry;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shared renderer for settings screen content panels.
 *
 * Keeps notices, headings, save buttons, and wrapper markup in one place so
 * tab templates only need to provide their body content.
 */
class SettingsPanel {

	/**
	 * Render a settings content panel.
	 *
	 * @param array $args {
	 *     @type string $title       Panel heading.
	 *     @type string $description Optional heading description.
	 *     @type string $form_id     Form ID for the header save button. Empty means no button.
	 *     @type string $submit_name Submit field name for the header button.
	 *     @type string $submit_label Header button label and value.
	 *     @type string $classes     Additional content wrapper classes.
	 *     @type string $body_classes Additional body classes.
	 *     @type array  $attributes  Extra wrapper attributes as key/value pairs.
	 *     @type string $body        Absolute path to the body template.
	 * }
	 * @return void
	 */
	public static function render( array $args = [] ): void {
		$defaults = [
			'title'        => '',
			'description'  => '',
			'form_id'      => '',
			'submit_name'  => 'submit',
			'submit_label' => __( 'Save Changes', 'inactive-logout' ),
			'classes'      => '',
			'body_classes' => '',
			'attributes'   => [],
			'body'         => '',
		];

		$panel = wp_parse_args( $args, $defaults );

		if ( empty( $panel['body'] ) || ! is_readable( $panel['body'] ) ) {
			return;
		}

		require INACTIVE_LOGOUT_VIEWS . '/settings/layout.php';
	}

	/**
	 * Render a registered free settings tab panel.
	 *
	 * The heading is resolved from the registry so it is correct on the first
	 * server-rendered response, without JavaScript title syncing.
	 *
	 * @param string $slug Canonical tab slug.
	 * @param string $body Absolute path to the body template.
	 * @param array  $args Optional renderer arguments.
	 * @return void
	 */
	public static function renderTab( string $slug, string $body, array $args = [] ): void {
		$registry = TabRegistry::getInstance();
		$tab      = $registry->has( $slug ) ? $registry->get( $slug ) : [];

		if ( empty( $args['title'] ) ) {
			$args['title'] = $registry->getHeading( $slug );
		}

		if ( ! isset( $args['description'] ) ) {
			$args['description'] = $tab['description'] ?? '';
		}

		$args['body'] = $body;

		self::render( $args );
	}
}
