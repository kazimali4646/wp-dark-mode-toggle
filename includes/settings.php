<?php
/**
 * Settings → Dark Mode.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', function () {
	add_options_page( 'Dark Mode', 'Dark Mode', 'manage_options', 'wp-dark-mode-toggle', 'wpdmt_render_settings' );
} );

add_action( 'admin_init', function () {
	register_setting( 'wpdmt', WPDMT_OPTION, array(
		'type'              => 'array',
		'sanitize_callback' => function ( $in ) {
			$positions = array( 'bottom-right', 'bottom-left', 'top-right' );
			return array(
				'floating'  => empty( $in['floating'] ) ? 0 : 1,
				'follow_os' => empty( $in['follow_os'] ) ? 0 : 1,
				'position'  => in_array( $in['position'] ?? '', $positions, true ) ? $in['position'] : 'bottom-right',
			);
		},
	) );
} );

function wpdmt_render_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$s    = wpdmt_settings();
	$name = esc_attr( WPDMT_OPTION );
	?>
	<div class="wrap">
		<h1>Dark Mode</h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'wpdmt' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">Floating button</th>
					<td><label><input type="checkbox" name="<?php echo $name; ?>[floating]" value="1" <?php checked( $s['floating'] ); ?>> Show a floating toggle on every page</label></td>
				</tr>
				<tr>
					<th scope="row"><label for="wpdmt-position">Position</label></th>
					<td>
						<select id="wpdmt-position" name="<?php echo $name; ?>[position]">
							<?php foreach ( array( 'bottom-right' => 'Bottom right', 'bottom-left' => 'Bottom left', 'top-right' => 'Top right' ) as $val => $label ) : ?>
								<option value="<?php echo esc_attr( $val ); ?>" <?php selected( $s['position'], $val ); ?>><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row">Follow system setting</th>
					<td><label><input type="checkbox" name="<?php echo $name; ?>[follow_os]" value="1" <?php checked( $s['follow_os'] ); ?>> Start in dark mode when the visitor's device prefers it</label></td>
				</tr>
			</table>
			<p>Place the toggle anywhere with the shortcode <code>[dark_mode_toggle]</code>.</p>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
