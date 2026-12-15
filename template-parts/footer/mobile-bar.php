<?php
/**
 * Sticky bottom bar for mobile devices — the app-style tab bar.
 *
 * @package Bagheri_Tools
 */

$bt_count = bt_is_wc() && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
$bt_home  = ( is_front_page() ) ? 'is-current' : '';
$bt_shop_page = bt_is_wc() && function_exists( 'wc_get_page_id' ) ? (int) wc_get_page_id( 'shop' ) : 0;
$bt_is_shop   = ( bt_is_wc() && ( is_shop() || is_product_taxonomy() ) ) ? 'is-current' : '';
$bt_is_cart   = ( bt_is_wc() && is_cart() ) ? 'is-current' : '';
$bt_is_account = ( bt_is_wc() && function_exists( 'is_account_page' ) && is_account_page() ) ? 'is-current' : '';
?>
<nav class="bt-mobile-bar" aria-label="<?php esc_attr_e( 'دسترسی سریع', 'bagheri-tools' ); ?>">

	<a class="bt-mobile-bar__item <?php echo esc_attr( $bt_home ); ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>"<?php echo $bt_home ? ' aria-current="page"' : ''; ?>>
		<span class="bt-mobile-bar__icon"><?php bt_icon( 'home', array( 'size' => 22 ) ); ?></span>
		<span class="bt-mobile-bar__label"><?php esc_html_e( 'خانه', 'bagheri-tools' ); ?></span>
	</a>

	<button type="button" class="bt-mobile-bar__item <?php echo esc_attr( $bt_is_shop ); ?>" data-bt-menu-open aria-controls="bt-mobile-nav" aria-expanded="false">
		<span class="bt-mobile-bar__icon"><?php bt_icon( 'grid', array( 'size' => 22 ) ); ?></span>
		<span class="bt-mobile-bar__label"><?php esc_html_e( 'دسته‌بندی', 'bagheri-tools' ); ?></span>
	</button>

	<button type="button" class="bt-mobile-bar__item" data-bt-focus-search>
		<span class="bt-mobile-bar__icon"><?php bt_icon( 'search', array( 'size' => 22 ) ); ?></span>
		<span class="bt-mobile-bar__label"><?php esc_html_e( 'جست‌وجو', 'bagheri-tools' ); ?></span>
	</button>

	<a class="bt-mobile-bar__item bt-mobile-bar__item--cart <?php echo esc_attr( $bt_is_cart ); ?>" href="<?php echo esc_url( bt_cart_url() ); ?>"<?php echo $bt_is_cart ? ' aria-current="page"' : ''; ?>>
		<span class="bt-mobile-bar__icon">
			<?php bt_icon( 'cart', array( 'size' => 22 ) ); ?>
			<span class="bt-cart-count" data-bt-cart-count><?php echo esc_html( bt_persian_digits( $bt_count ) ); ?></span>
		</span>
		<span class="bt-mobile-bar__label"><?php esc_html_e( 'سبد خرید', 'bagheri-tools' ); ?></span>
	</a>

	<a class="bt-mobile-bar__item <?php echo esc_attr( $bt_is_account ); ?>" href="<?php echo esc_url( bt_account_url() ); ?>"<?php echo $bt_is_account ? ' aria-current="page"' : ''; ?>>
		<span class="bt-mobile-bar__icon"><?php bt_icon( 'user', array( 'size' => 22 ) ); ?></span>
		<span class="bt-mobile-bar__label"><?php esc_html_e( 'حساب من', 'bagheri-tools' ); ?></span>
	</a>
</nav>
