<?php
/**
 * Bagheri Tools theme bootstrap.
 *
 * @package Bagheri_Tools
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme constants.
 */
define( 'BT_VERSION', '1.7.1' );
define( 'BT_DIR', trailingslashit( get_template_directory() ) );
define( 'BT_URI', trailingslashit( get_template_directory_uri() ) );
define( 'BT_OPTION', 'bagheri_tools_options' );

/**
 * Load theme modules.
 */
$bt_includes = array(
	'inc/class-theme-updater.php',
	'inc/setup.php',
	'inc/enqueue.php',
	'inc/icons.php',
	'inc/template-functions.php',
	'inc/jalali.php',
	'inc/theme-options.php',
	'inc/customizer.php',
	'inc/security.php',
	'inc/shortcodes.php',
	'inc/schema.php',
	'inc/contact.php',
	'inc/search.php',
	'inc/demo-content.php',
	'inc/demo-catalog.php',
	'inc/demo-import.php',
	'inc/store-health.php',
	'inc/sidebar-panels.php',
);

foreach ( $bt_includes as $bt_file ) {
	$bt_path = BT_DIR . $bt_file;
	if ( file_exists( $bt_path ) ) {
		require_once $bt_path;
	}
}

/**
 * Load WooCommerce integration only when WooCommerce is active.
 */
if ( class_exists( 'WooCommerce' ) ) {
	require_once BT_DIR . 'inc/woocommerce.php';
}

// The wishlist also works without WooCommerce being fully loaded (it fails gracefully).
require_once BT_DIR . 'inc/wishlist.php';

/**
 * Fallback for themes header check and admin notices.
 *
 * @return void
 */
function bt_admin_notices() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( ! class_exists( 'WooCommerce' ) ) {
		echo '<div class="notice notice-warning"><p>';
		printf(
			/* translators: %s: plugin name */
			esc_html__( 'پوسته «ابزار و یراق باقری» برای نمایش فروشگاه به افزونه %s نیاز دارد. لطفاً ووکامرس را نصب و فعال کنید.', 'bagheri-tools' ),
			'<strong>WooCommerce</strong>'
		);
		echo '</p></div>';
	}
}
add_action( 'admin_notices', 'bt_admin_notices' );
