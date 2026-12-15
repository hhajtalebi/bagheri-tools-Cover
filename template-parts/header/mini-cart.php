<?php
/**
 * Mini cart panel (uses the WooCommerce cart API and updates via fragments).
 *
 * @package Bagheri_Tools
 */

if ( ! bt_is_wc() || ! WC()->cart ) {
	echo '<p class="bt-mini-cart__empty">' . esc_html__( 'ووکامرس فعال نیست.', 'bagheri-tools' ) . '</p>';
	return;
}

$bt_cart_items = WC()->cart->get_cart();
?>
<div class="bt-mini-cart__inner">
	<?php if ( empty( $bt_cart_items ) ) : ?>
		<div class="bt-mini-cart__empty">
			<?php bt_icon( 'cart', array( 'size' => 36 ) ); ?>
			<p><?php esc_html_e( 'سبد خرید شما خالی است.', 'bagheri-tools' ); ?></p>
			<a class="bt-btn bt-btn--accent bt-btn--sm" href="<?php echo esc_url( bt_shop_url() ); ?>"><?php esc_html_e( 'مشاهده محصولات', 'bagheri-tools' ); ?></a>
		</div>
	<?php else : ?>
		<ul class="bt-mini-cart__items">
			<?php
			foreach ( $bt_cart_items as $bt_key => $bt_item ) :
				$bt_product = isset( $bt_item['data'] ) ? $bt_item['data'] : null;

				if ( ! $bt_product instanceof WC_Product ) {
					continue;
				}
				?>
				<li class="bt-mini-cart__item">
					<a class="bt-mini-cart__thumb" href="<?php echo esc_url( get_permalink( $bt_product->get_id() ) ); ?>">
						<?php echo wp_kses_post( $bt_product->get_image( 'bt-product-thumb' ) ); ?>
					</a>
					<div class="bt-mini-cart__info">
						<a class="bt-mini-cart__name" href="<?php echo esc_url( get_permalink( $bt_product->get_id() ) ); ?>">
							<?php echo esc_html( $bt_product->get_name() ); ?>
						</a>
						<span class="bt-mini-cart__qty"><?php echo esc_html( bt_persian_digits( $bt_item['quantity'] ) ); ?> × <?php echo wp_kses_post( WC()->cart->get_product_subtotal( $bt_product, $bt_item['quantity'] ) ); ?></span>
					</div>
					<a class="bt-mini-cart__remove" href="<?php echo esc_url( wc_get_cart_remove_url( $bt_key ) ); ?>" aria-label="<?php esc_attr_e( 'حذف از سبد', 'bagheri-tools' ); ?>">
						<?php bt_icon( 'close', array( 'size' => 16 ) ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>

		<div class="bt-mini-cart__footer">
			<div class="bt-mini-cart__total">
				<span><?php esc_html_e( 'جمع سبد خرید', 'bagheri-tools' ); ?></span>
				<strong><?php echo wp_kses_post( WC()->cart->get_cart_subtotal() ); ?></strong>
			</div>
			<a class="bt-btn bt-btn--accent bt-btn--block" href="<?php echo esc_url( bt_checkout_url() ); ?>">
				<?php esc_html_e( 'تسویه حساب', 'bagheri-tools' ); ?>
			</a>
			<a class="bt-mini-cart__cart-link" href="<?php echo esc_url( bt_cart_url() ); ?>">
				<?php esc_html_e( 'مشاهده سبد خرید', 'bagheri-tools' ); ?>
			</a>
		</div>
	<?php endif; ?>
</div>
