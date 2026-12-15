<?php
/**
 * My Account Dashboard — theme override.
 *
 * Replaces WooCommerce's "Hello name (not name? Log out)" line with a proper
 * account header, quick links and the store's stat cards.
 *
 * @package Bagheri_Tools
 * @version 4.4.0
 */

defined( 'ABSPATH' ) || exit;

$bt_user  = wp_get_current_user();
$bt_name  = $bt_user->display_name ? $bt_user->display_name : __( 'کاربر', 'bagheri-tools' );
$bt_init  = mb_substr( $bt_name, 0, 1 );
$bt_first = $bt_user->first_name ? $bt_user->first_name : $bt_name;
?>

<div class="bt-account-hello">
	<span class="bt-account-hello__avatar" aria-hidden="true"><?php echo esc_html( $bt_init ); ?></span>

	<div class="bt-account-hello__text">
		<h2 class="bt-account-hello__title">
			<?php
			printf(
				/* translators: %s: customer name */
				esc_html__( 'سلام %s عزیز', 'bagheri-tools' ),
				esc_html( $bt_first )
			);
			?>
		</h2>
		<p class="bt-account-hello__sub">
			<?php printf( esc_html__( 'خوش آمدید. از این بخش می‌توانید سفارش‌ها، نشانی‌ها و اطلاعات حساب %s را مدیریت کنید.', 'bagheri-tools' ), esc_html( $bt_name ) ); ?>
		</p>
	</div>

	<a class="bt-account-hello__logout" href="<?php echo esc_url( wc_logout_url() ); ?>">
		<?php bt_icon( 'chevron-left', array( 'size' => 14 ) ); ?>
		<?php esc_html_e( 'خروج از حساب', 'bagheri-tools' ); ?>
	</a>
</div>

<div class="bt-account-links">
	<a class="bt-account-link" href="<?php echo esc_url( wc_get_endpoint_url( 'orders' ) ); ?>">
		<span class="bt-account-link__icon"><?php bt_icon( 'box', array( 'size' => 18 ) ); ?></span>
		<span>
			<strong><?php esc_html_e( 'سفارش‌های من', 'bagheri-tools' ); ?></strong>
			<small><?php esc_html_e( 'پیگیری و مشاهده فاکتورها', 'bagheri-tools' ); ?></small>
		</span>
	</a>

	<a class="bt-account-link" href="<?php echo esc_url( wc_get_endpoint_url( 'edit-address' ) ); ?>">
		<span class="bt-account-link__icon"><?php bt_icon( 'map-pin', array( 'size' => 18 ) ); ?></span>
		<span>
			<strong><?php esc_html_e( 'نشانی‌های من', 'bagheri-tools' ); ?></strong>
			<small><?php esc_html_e( 'مدیریت نشانی ارسال کالا', 'bagheri-tools' ); ?></small>
		</span>
	</a>

	<a class="bt-account-link" href="<?php echo esc_url( wc_get_endpoint_url( 'edit-account' ) ); ?>">
		<span class="bt-account-link__icon"><?php bt_icon( 'user', array( 'size' => 18 ) ); ?></span>
		<span>
			<strong><?php esc_html_e( 'اطلاعات حساب', 'bagheri-tools' ); ?></strong>
			<small><?php esc_html_e( 'نام، ایمیل و رمز عبور', 'bagheri-tools' ); ?></small>
		</span>
	</a>

	<?php if ( function_exists( 'bt_wishlist_url' ) ) : ?>
		<a class="bt-account-link" href="<?php echo esc_url( bt_wishlist_url() ); ?>">
			<span class="bt-account-link__icon"><?php bt_icon( 'heart', array( 'size' => 18 ) ); ?></span>
			<span>
				<strong><?php esc_html_e( 'علاقه‌مندی‌ها', 'bagheri-tools' ); ?></strong>
				<small><?php esc_html_e( 'کالاهای ذخیره‌شده', 'bagheri-tools' ); ?></small>
			</span>
		</a>
	<?php endif; ?>
</div>

<?php
/**
 * My Account dashboard.
 *
 * @since   2.6.0
 */
do_action( 'woocommerce_account_dashboard' );

/** This action is documented in woocommerce/templates/myaccount/dashboard.php */
do_action( 'woocommerce_before_my_account' );

/** This action is documented in woocommerce/templates/myaccount/dashboard.php */
do_action( 'woocommerce_after_my_account' );
