<?php

namespace Codemanas\InactiveLogout\Backend;

use Codemanas\InactiveLogout\Helpers\ActivityHelper;
use Codemanas\InactiveLogout\Helpers\CompatibilityHelper;

/**
 * Owns the free Last Active user column.
 *
 * The column is skipped when an outdated Pro version is active so the old Pro
 * column is not duplicated. Compatible Pro versions no longer register it.
 */
class UsersTable {
	private static ?UsersTable $_instance = null;

	public static function getInstance(): ?UsersTable {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}

		return self::$_instance;
	}

	protected function __construct() {
		if ( CompatibilityHelper::hasIncompatibleProVersion() ) {
			return;
		}

		add_filter( 'manage_users_columns', [ $this, 'addColumns' ] );
		add_filter( 'manage_users_custom_column', [ $this, 'renderColumn' ], 10, 3 );
		add_filter( 'manage_users_sortable_columns', [ $this, 'addSortableColumn' ] );
		add_filter( 'users_list_table_query_args', [ $this, 'setUserQuery' ] );
	}

	/**
	 * Sort the column by the shared activity timestamp.
	 *
	 * @param  array $args WP_User_Query arguments.
	 *
	 * @return array
	 */
	public function setUserQuery( array $args ): array {
		if ( isset( $args['orderby'] ) && 'ina_last_active' === $args['orderby'] ) {
			$args['meta_key'] = ActivityHelper::META_KEY;
		}

		return $args;
	}

	/**
	 * Register the column.
	 *
	 * @param  array $columns Existing columns.
	 *
	 * @return array
	 */
	public function addColumns( array $columns ): array {
		$columns['ina_last_active'] = __( 'Last Active', 'inactive-logout' );

		return $columns;
	}

	/**
	 * Make the column sortable.
	 *
	 * @param  array $columns Existing sortable columns.
	 *
	 * @return array
	 */
	public function addSortableColumn( array $columns ): array {
		$columns['ina_last_active'] = 'ina_last_active';

		return $columns;
	}

	/**
	 * Render the relative last-active value.
	 *
	 * @param  string $value      Existing column value.
	 * @param  string $column_name Column being rendered.
	 * @param  int    $user_id    User ID.
	 *
	 * @return string
	 */
	public function renderColumn( $value, string $column_name, $user_id ): string {
		if ( 'ina_last_active' !== $column_name ) {
			return (string) $value;
		}

		return esc_html( ActivityHelper::getFormatted( absint( $user_id ) ) );
	}
}
