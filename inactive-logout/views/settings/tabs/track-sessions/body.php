<?php
/**
 * Free fallback Track Sessions body.
 *
 * @package inactive-logout
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="ina-pro-dummy-filters">
	<div class="ina-pro-form-control">
		<label for="ina-ts-date-range"><?php esc_html_e( 'Date Range', 'inactive-logout' ); ?></label>
		<input type="text" id="ina-ts-date-range" placeholder="<?php esc_attr_e( 'Select range of dates to filter', 'inactive-logout' ); ?>" disabled>
	</div>
	<div class="ina-pro-form-control">
		<label for="ina-ts-type"><?php esc_html_e( 'Type', 'inactive-logout' ); ?></label>
		<select id="ina-ts-type" disabled>
			<option value="login"><?php esc_html_e( 'Login', 'inactive-logout' ); ?></option>
			<option value="logout"><?php esc_html_e( 'Logout', 'inactive-logout' ); ?></option>
		</select>
	</div>
	<div class="ina-pro-form-control">
		<label for="ina-ts-browser"><?php esc_html_e( 'Browser', 'inactive-logout' ); ?></label>
		<select id="ina-ts-browser" disabled>
			<option value=""><?php esc_html_e( 'Any', 'inactive-logout' ); ?></option>
		</select>
	</div>
	<div class="ina-pro-form-control">
		<label for="ina-ts-role"><?php esc_html_e( 'Role', 'inactive-logout' ); ?></label>
		<select id="ina-ts-role" disabled>
			<option value=""><?php esc_html_e( 'All Roles', 'inactive-logout' ); ?></option>
		</select>
	</div>
	<button type="button" class="button action" disabled><?php esc_html_e( 'Filter', 'inactive-logout' ); ?></button>
</div>

<table class="ina-form-tbl ina-pro-dummy-table wp-list-table widefat fixed striped pages">
	<thead>
	<tr>
		<th scope="col"><?php esc_html_e( 'User', 'inactive-logout' ); ?></th>
		<th scope="col"><?php esc_html_e( 'Login Time', 'inactive-logout' ); ?></th>
		<th scope="col"><?php esc_html_e( 'Logout Time', 'inactive-logout' ); ?></th>
		<th scope="col"><?php esc_html_e( 'Browser / OS', 'inactive-logout' ); ?></th>
		<th scope="col"><?php esc_html_e( 'IP Address', 'inactive-logout' ); ?></th>
		<th scope="col"><?php esc_html_e( 'Status', 'inactive-logout' ); ?></th>
		<th scope="col"><?php esc_html_e( 'Last Active', 'inactive-logout' ); ?></th>
	</tr>
	</thead>
	<tbody>
	<tr>
		<td><?php esc_html_e( 'Administrator', 'inactive-logout' ); ?></td>
		<td><?php esc_html_e( '2 mins ago', 'inactive-logout' ); ?></td>
		<td><?php esc_html_e( '—', 'inactive-logout' ); ?></td>
		<td><?php echo esc_html( 'Chrome / Windows' ); ?></td>
		<td><?php echo esc_html( '192.0.2.10' ); ?></td>
		<td><?php esc_html_e( 'Online', 'inactive-logout' ); ?></td>
		<td><?php esc_html_e( 'Just now', 'inactive-logout' ); ?></td>
	</tr>
	<tr>
		<td><?php esc_html_e( 'Editor', 'inactive-logout' ); ?></td>
		<td><?php esc_html_e( '1 hour ago', 'inactive-logout' ); ?></td>
		<td><?php esc_html_e( '45 mins ago', 'inactive-logout' ); ?></td>
		<td><?php echo esc_html( 'Safari / macOS' ); ?></td>
		<td><?php echo esc_html( '192.0.2.20' ); ?></td>
		<td><?php esc_html_e( 'Offline', 'inactive-logout' ); ?></td>
		<td><?php esc_html_e( '45 mins ago', 'inactive-logout' ); ?></td>
	</tr>
	<tr>
		<td><?php esc_html_e( 'Subscriber', 'inactive-logout' ); ?></td>
		<td><?php esc_html_e( 'Yesterday', 'inactive-logout' ); ?></td>
		<td><?php esc_html_e( 'Yesterday', 'inactive-logout' ); ?></td>
		<td><?php echo esc_html( 'Firefox / Linux' ); ?></td>
		<td><?php echo esc_html( '192.0.2.30' ); ?></td>
		<td><?php esc_html_e( 'Offline', 'inactive-logout' ); ?></td>
		<td><?php esc_html_e( '1 day ago', 'inactive-logout' ); ?></td>
	</tr>
	</tbody>
</table>

<div class="ina-floating-widget">
	<h2><?php esc_html_e( 'Track Sessions is a PRO feature', 'inactive-logout' ); ?></h2>
	<p><?php esc_html_e( 'See exactly where and when your users are active.', 'inactive-logout' ); ?></p>
	<ul>
		<li><span class="dashicons dashicons-yes-alt" aria-hidden="true"></span> <?php esc_html_e( 'Login and logout history', 'inactive-logout' ); ?></li>
		<li><span class="dashicons dashicons-yes-alt" aria-hidden="true"></span> <?php esc_html_e( 'Browser, operating system, and IP address', 'inactive-logout' ); ?></li>
		<li><span class="dashicons dashicons-yes-alt" aria-hidden="true"></span> <?php esc_html_e( 'Real-time online status and last active time', 'inactive-logout' ); ?></li>
		<li><span class="dashicons dashicons-yes-alt" aria-hidden="true"></span> <?php esc_html_e( 'Active session duration, export, and print', 'inactive-logout' ); ?></li>
	</ul>
	<p><?php esc_html_e( 'Upgrade to unlock session tracking, forced logouts, and more.', 'inactive-logout' ); ?></p>
	<div class="ina-floating-widget__link">
		<a href="<?php echo esc_url( 'https://www.inactive-logout.com/pricing' ); ?>" target="_blank" rel="noopener noreferrer">
			<?php esc_html_e( 'Unlock Track Sessions', 'inactive-logout' ); ?>
		</a>
	</div>
</div>
