<?php
/**
 * Shared settings content panel layout.
 *
 * Expected variables come from SettingsPanel::render().
 *
 * @package inactive-logout
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ina_wrapper_classes = trim( 'ina-settings-content ' . $panel['classes'] );
$ina_attributes_html = '';

foreach ( (array) $panel['attributes'] as $ina_attribute => $ina_value ) {
	$ina_attributes_html .= ' ' . esc_attr( $ina_attribute ) . '="' . esc_attr( $ina_value ) . '"';
}
?>
<div class="<?php echo esc_attr( $ina_wrapper_classes ); ?>"<?php echo $ina_attributes_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php require __DIR__ . '/notices.php'; ?>

	<div class="ina-settings-content__header">
		<div class="ina-settings-content__heading">
			<h3><?php echo esc_html( $panel['title'] ); ?></h3>
			<?php if ( '' !== $panel['description'] ) : ?>
				<p class="description"><?php echo esc_html( $panel['description'] ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( '' !== $panel['form_id'] ) : ?>
			<button type="submit"
			        form="<?php echo esc_attr( $panel['form_id'] ); ?>"
			        name="<?php echo esc_attr( $panel['submit_name'] ); ?>"
			        value="<?php echo esc_attr( $panel['submit_label'] ); ?>"
			        class="ina-button ina-button-primary ina-settings-save-button"
			        data-loading="<?php echo esc_attr( __( 'Saving.. Please wait', 'inactive-logout' ) ); ?>..."><?php echo esc_html( $panel['submit_label'] ); ?></button>
		<?php endif; ?>
	</div>

	<div class="<?php echo esc_attr( trim( 'ina-settings-content__body ' . $panel['body_classes'] ) ); ?>">
		<?php require $panel['body']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</div>
