<?php
/**
 * Friendly notice when WooCommerce is not active (admins only).
 *
 * @package Bagheri_Tools
 */

if ( ! current_user_can( 'manage_options' ) ) {
	return;
}
?>
<section class="bt-section">
	<div class="bt-container">
		<div class="bt-notice bt-notice--warning">
			<?php bt_icon( 'box', array( 'size' => 26 ) ); ?>
			<div>
				<h3><?php esc_html_e( 'افزونه ووکامرس فعال نیست', 'bagheri-tools' ); ?></h3>
				<p><?php esc_html_e( 'برای نمایش محصولات، دسته‌بندی‌ها، سبد خرید و فرآیند پرداخت، افزونه ووکامرس را نصب و فعال کنید.', 'bagheri-tools' ); ?></p>
				<a class="bt-btn bt-btn--accent bt-btn--sm" href="<?php echo esc_url( admin_url( 'plugin-install.php?s=woocommerce&tab=search&type=term' ) ); ?>">
					<?php esc_html_e( 'نصب ووکامرس', 'bagheri-tools' ); ?>
				</a>
			</div>
		</div>
	</div>
</section>
