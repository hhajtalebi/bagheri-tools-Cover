<?php
/**
 * Theme hardening and small security helpers.
 *
 * @package Bagheri_Tools
 */

defined( 'ABSPATH' ) || exit;

/**
 * Clean up the <head> output.
 *
 * @return void
 */
function bt_clean_head() {
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10 );
}
add_action( 'init', 'bt_clean_head' );

/**
 * Remove the emoji detection script (unnecessary requests).
 *
 * @return void
 */
function bt_disable_emojis() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'bt_disable_emojis' );

/**
 * Disable XML-RPC (a common brute-force vector).
 *
 * @return bool
 */
function bt_disable_xmlrpc() {
	return false;
}
add_filter( 'xmlrpc_enabled', 'bt_disable_xmlrpc' );

/**
 * Harden the login error message.
 *
 * @return string
 */
function bt_login_error_message() {
	return esc_html__( 'نام کاربری یا رمز عبور نادرست است.', 'bagheri-tools' );
}
add_filter( 'login_errors', 'bt_login_error_message' );

/**
 * Use a generic comment error to avoid user enumeration.
 *
 * @return void
 */
function bt_comment_form_honeypot() {
	echo '<p class="bt-hp" aria-hidden="true" style="position:absolute;left:-9999px;top:-9999px;">';
	echo '<label for="bt-hp-field">' . esc_html__( 'این فیلد را خالی بگذارید', 'bagheri-tools' ) . '</label>';
	echo '<input type="text" id="bt-hp-field" name="bt_hp_field" value="" tabindex="-1" autocomplete="off">';
	echo '</p>';
}
add_action( 'comment_form_after_fields', 'bt_comment_form_honeypot' );
add_action( 'comment_form_logged_in_after', 'bt_comment_form_honeypot' );

/**
 * Reject comments submitted by the honeypot.
 *
 * @param array $commentdata Comment data.
 * @return array
 */
function bt_comment_honeypot_check( $commentdata ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- honeypot check.
	if ( ! empty( $_POST['bt_hp_field'] ) ) {
		wp_die(
			esc_html__( 'ارسال نظر ناموفق بود. لطفاً دوباره تلاش کنید.', 'bagheri-tools' ),
			esc_html__( 'خطا', 'bagheri-tools' ),
			array( 'response' => 403 )
		);
	}

	return $commentdata;
}
add_filter( 'preprocess_comment', 'bt_comment_honeypot_check' );

/**
 * Verify an admin-post request: nonce + capability.
 *
 * @param string $action Action name (also the nonce action).
 * @return void Dies on failure.
 */
function bt_verify_admin_request( $action ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'شما اجازه انجام این کار را ندارید.', 'bagheri-tools' ), 403 );
	}

	check_admin_referer( $action );
}

/**
 * Redirect back to the theme settings page with a status message.
 *
 * @param string $tab     Tab slug.
 * @param string $status  Message key.
 * @return void
 */
function bt_redirect_settings( $tab = 'tools', $status = 'done' ) {
	$url = add_query_arg(
		array(
			'page'   => 'bagheri-tools',
			'tab'    => $tab,
			'bt-msg' => $status,
		),
		admin_url( 'themes.php' )
	);

	wp_safe_redirect( $url );
	exit;
}

/**
 * Show the result message of a setup tool.
 *
 * @return void
 */
function bt_render_tool_message() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display-only flag.
	if ( empty( $_GET['bt-msg'] ) ) {
		return;
	}

	$messages = array(
		'categories' => esc_html__( 'دسته‌بندی‌های پیش‌فرض بررسی و در صورت نیاز ساخته شدند.', 'bagheri-tools' ),
		'pages'      => esc_html__( 'برگه‌های ضروری بررسی و در صورت نیاز ساخته شدند.', 'bagheri-tools' ),
		'menu'       => esc_html__( 'منوی اصلی ساخته و به جایگاه منوی اصلی اختصاص یافت.', 'bagheri-tools' ),
		'reset'      => esc_html__( 'تنظیمات پوسته به مقادیر پیش‌فرض بازگشت.', 'bagheri-tools' ),
		'demo-installed' => esc_html__( 'اطلاعات نمونه نصب شد: دسته‌بندی‌ها، محصولات، مقالات، برگه‌ها، منوها و صفحه اصلی.', 'bagheri-tools' ),
		'demo-removed'   => esc_html__( 'همه اطلاعات نمونه‌ای که این پوسته ساخته بود حذف شد.', 'bagheri-tools' ),
		'denied'     => esc_html__( 'دسترسی غیرمجاز.', 'bagheri-tools' ),
	);

	$key = sanitize_key( wp_unslash( $_GET['bt-msg'] ) );

	if ( ! isset( $messages[ $key ] ) ) {
		return;
	}

	printf(
		'<div class="notice notice-success is-dismissible"><p>%s</p></div>',
		esc_html( $messages[ $key ] )
	);
}
add_action( 'admin_notices', 'bt_render_tool_message' );

/**
 * Restrict the allowed HTML tags used in theme option output.
 *
 * @return array
 */
function bt_allowed_html() {
	return array(
		'a'      => array( 'href' => true, 'title' => true, 'class' => true, 'rel' => true, 'target' => true ),
		'strong' => array(),
		'em'     => array(),
		'br'     => array(),
		'span'   => array( 'class' => true ),
	);
}
