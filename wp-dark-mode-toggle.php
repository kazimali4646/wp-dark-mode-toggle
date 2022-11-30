<?php
/**
 * Plugin Name:       WP Dark Mode Toggle
 * Description:       A lightweight dark/light switch for your site that remembers each visitor's choice.
 * Version:           1.1.5
 * Requires at least: 5.6
 * Requires PHP:      7.4
 * Author:            Kazim Ali
 * License:           GPL-2.0-or-later
 * Text Domain:       wp-dark-mode-toggle
 */

defined( 'ABSPATH' ) || exit;

define( 'WPDMT_VERSION', '1.1.5' );
define( 'WPDMT_OPTION', 'wpdmt_settings' );

function wpdmt_settings() {
	return wp_parse_args( get_option( WPDMT_OPTION, array() ), array(
		'floating'   => 1,
		'position'   => 'bottom-right',
		'follow_os'  => 1,
	) );
}

/**
 * Load styles and script on the front end.
 */
add_action( 'wp_enqueue_scripts', function () {
	$url = plugin_dir_url( __FILE__ );
	wp_enqueue_style( 'wpdmt', $url . 'assets/dark-mode.css', array(), WPDMT_VERSION );
	wp_enqueue_script( 'wpdmt', $url . 'assets/dark-mode.js', array(), WPDMT_VERSION, true );
	wp_localize_script( 'wpdmt', 'wpdmtSettings', array(
		'followOs' => (bool) wpdmt_settings()['follow_os'],
	) );
} );

/**
 * Apply the saved theme before first paint, so there is no white flash.
 */
add_action( 'wp_head', function () {
	$follow = wpdmt_settings()['follow_os'] ? 'true' : 'false';
	?>
	<script>
	(function(){try{var t=localStorage.getItem('wpdmt-theme');if(!t&&<?php echo $follow; ?>&&window.matchMedia('(prefers-color-scheme: dark)').matches){t='dark';}if(t==='dark'){document.documentElement.classList.add('wpdmt-dark');}}catch(e){}})();
	</script>
	<?php
}, 1 );

/**
 * Toggle button markup.
 */
function wpdmt_button( $extra_class = '' ) {
	return sprintf(
		'<button type="button" class="wpdmt-toggle %1$s" aria-label="%2$s" aria-pressed="false"><span class="wpdmt-icon" aria-hidden="true"></span></button>',
		esc_attr( $extra_class ),
		esc_attr__( 'Toggle dark mode', 'wp-dark-mode-toggle' )
	);
}

add_shortcode( 'dark_mode_toggle', function () {
	return wpdmt_button( 'wpdmt-inline' );
} );

add_action( 'wp_footer', function () {
	$s = wpdmt_settings();
	if ( $s['floating'] ) {
		echo wpdmt_button( 'wpdmt-floating wpdmt-' . sanitize_html_class( $s['position'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
} );

if ( is_admin() ) {
	require_once __DIR__ . '/includes/settings.php';
}
