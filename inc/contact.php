<?php
/**
 * Front-end contact form (template based, no plugin required).
 *
 * @package Bagheri_Tools
 */

defined( 'ABSPATH' ) || exit;

/**
 * Handle the contact form submission.
 *
 * @return void
 */
function bt_handle_contact_form() {
	$referer  = wp_get_referer();
	$redirect = $referer ? $referer : home_url( '/' );

	if ( ! isset( $_POST['bt_contact_nonce'] ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'error', $redirect ) );
		exit;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['bt_contact_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'bt_contact_form' ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'error', $redirect ) );
		exit;
	}

	// Reject automated submissions before doing any further work.
	if ( ! empty( $_POST['bt_contact_hp'] ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'error', $redirect ) );
		exit;
	}

	$name    = isset( $_POST['bt_name'] ) ? sanitize_text_field( wp_unslash( $_POST['bt_name'] ) ) : '';
	$email   = isset( $_POST['bt_email'] ) ? sanitize_email( wp_unslash( $_POST['bt_email'] ) ) : '';
	$phone   = isset( $_POST['bt_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['bt_phone'] ) ) : '';
	$subject = isset( $_POST['bt_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['bt_subject'] ) ) : '';
	$message = isset( $_POST['bt_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['bt_message'] ) ) : '';

	$name_length    = function_exists( 'mb_strlen' ) ? mb_strlen( $name ) : strlen( $name );
	$message_length = function_exists( 'mb_strlen' ) ? mb_strlen( $message ) : strlen( $message );

	if ( '' === $name || $name_length > 100 || '' === $message || $message_length > 5000 || ! is_email( $email ) || strlen( $phone ) > 40 ) {
		wp_safe_redirect( add_query_arg( 'contact', 'invalid', $redirect ) );
		exit;
	}

	// Use the server-provided remote address only; do not trust forwarded headers.
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	if ( ! filter_var( $ip, FILTER_VALIDATE_IP ) ) {
		$ip = 'unknown';
	}
	$key = 'bt_contact_' . md5( $ip );

	if ( get_transient( $key ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'slow', $redirect ) );
		exit;
	}
	set_transient( $key, 1, 5 * MINUTE_IN_SECONDS );

	$to = sanitize_email( (string) bt_opt( 'email' ) );
	if ( ! is_email( $to ) ) {
		$to = sanitize_email( (string) get_option( 'admin_email' ) );
	}
	if ( ! is_email( $to ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'error', $redirect ) );
		exit;
	}

	$subject = sprintf(
		/* translators: 1: site name, 2: subject */
		__( '[%1$s] پیام از فرم تماس: %2$s', 'bagheri-tools' ),
		wp_strip_all_tags( get_bloginfo( 'name' ) ),
		$subject ? $subject : __( 'بدون موضوع', 'bagheri-tools' )
	);
	$subject = sanitize_text_field( $subject );

	$body  = sprintf( "%s: %s\n", __( 'نام', 'bagheri-tools' ), $name );
	$body .= sprintf( "%s: %s\n", __( 'ایمیل', 'bagheri-tools' ), $email );
	$body .= sprintf( "%s: %s\n", __( 'تلفن', 'bagheri-tools' ), $phone );
	$body .= "\n" . $message . "\n\n";
	$body .= sprintf( "%s: %s\n", __( 'ارسال شده از', 'bagheri-tools' ), home_url( '/' ) );

	// Keep user-controlled names out of mail headers to prevent header injection.
	$headers = array( 'Reply-To: ' . $email );
	$sent    = wp_mail( $to, $subject, $body, $headers );

	wp_safe_redirect( add_query_arg( 'contact', $sent ? 'success' : 'error', $redirect ) );
	exit;
}
add_action( 'admin_post_nopriv_bt_contact', 'bt_handle_contact_form' );
add_action( 'admin_post_bt_contact', 'bt_handle_contact_form' );

/**
 * Show the result message above the contact form.
 *
 * @return void
 */
function bt_contact_form_message() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
	if ( empty( $_GET['contact'] ) ) {
		return;
	}

	$status = sanitize_key( wp_unslash( $_GET['contact'] ) );

	$messages = array(
		'success' => array( 'success', esc_html__( 'پیام شما ارسال شد. کارشناسان ما در اولین فرصت پاسخ می‌دهند.', 'bagheri-tools' ) ),
		'invalid' => array( 'error', esc_html__( 'لطفاً نام، ایمیل معتبر و متن پیام را کامل وارد کنید.', 'bagheri-tools' ) ),
		'slow'    => array( 'error', esc_html__( 'کمی پیش یک پیام ارسال کرده‌اید؛ لطفاً چند دقیقه بعد دوباره تلاش کنید.', 'bagheri-tools' ) ),
		'error'   => array( 'error', esc_html__( 'ارسال پیام انجام نشد. لطفاً تلفنی با ما تماس بگیرید.', 'bagheri-tools' ) ),
	);

	if ( ! isset( $messages[ $status ] ) ) {
		return;
	}
	?>
	<div class="bt-alert bt-alert--<?php echo esc_attr( $messages[ $status ][0] ); ?>" role="status">
		<?php echo esc_html( $messages[ $status ][1] ); ?>
	</div>
	<?php
}
