<?php

namespace Codemanas\InactiveLogout\Helpers;

/**
 * WordPress role helpers used by role-based settings.
 */
class RoleHelper {

	/**
	 * Get all roles, including the no-role bucket.
	 *
	 * @return array
	 */
	public static function all(): array {
		global $wp_roles;

		$result = [];
		foreach ( $wp_roles->roles as $role => $details ) {
			$result[ $role ] = $details['name'];
		}

		$result['no_role'] = 'No User Roles assigned users';

		return $result;
	}

	/**
	 * Check whether a role is included in the multi-user settings.
	 *
	 * @param null|string $role Role name.
	 *
	 * @return bool
	 */
	public static function hasMultiUserRole( $role = null ): bool {
		if ( empty( $role ) ) {
			return false;
		}

		$selected = false;
		$settings = OptionHelper::get( '__ina_multiusers_settings' );
		if ( ! empty( $settings ) ) {
			foreach ( $settings as $setting ) {
				if ( in_array( $role, $setting, true ) ) {
					$selected = true;
				}
			}
		}

		return $selected;
	}
}
