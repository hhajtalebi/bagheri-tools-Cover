<?php
/**
 * Main header: logo, search, account, wishlist, cart.
 *
 * @package Bagheri_Tools
 */

$bt_options = bt_options();
$bt_count   = bt_is_wc() && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
$bt_total   = bt_is_wc() && WC()->cart ? WC()->cart->get_cart_subtotal() : '';
?>
<header class="bt-header" id="bt-header" data-bt-sticky="<?php echo ! empty( $bt_options['sticky_header'] ) ? '1' : '0'; ?>">
	<div class="bt-container bt-header__inner">

		<button type="button" class="bt-icon-btn bt-burger" data-bt-menu-open aria-label="<?php esc_attr_e( 'باز کردن منو', 'bagheri-tools' ); ?>" aria-controls="bt-mobile-nav" aria-expanded="false">
			<?php bt_icon( 'menu', array( 'size' => 24 ) ); ?>
		</button>

		<div class="bt-brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="bt-brand__link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="bt-brand__mark" aria-hidden="true"><?php bt_icon( 'wrench', array( 'size' => 26 ) ); ?></span>
					<span class="bt-brand__text">
						<span class="bt-brand__name"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
						<span class="bt-brand__tagline">BAGHERI TOOLS</span>
					</span>
				</a>
			<?php endif; ?>
		</div>

		<div class="bt-header__search" id="bt-header-search">
			<form role="search" method="get" class="bt-search" action="<?php echo esc_url( home_url( '/' ) ); ?>" data-bt-search-form>
				<label class="bt-sr-only" for="bt-search-input"><?php esc_html_e( 'جست‌وجوی محصولات', 'bagheri-tools' ); ?></label>
				<?php if ( bt_is_wc() ) : ?>
					<input type="hidden" name="post_type" value="product">
				<?php endif; ?>
				<div class="bt-search__field">
					<?php bt_icon( 'search', array( 'size' => 20, 'class' => 'bt-search__icon' ) ); ?>
					<input
						type="search"
						id="bt-search-input"
						name="s"
						value="<?php echo esc_attr( get_search_query() ); ?>"
						placeholder="<?php esc_attr_e( 'نام محصول، برند یا کد کالا را جست‌وجو کنید…', 'bagheri-tools' ); ?>"
						autocomplete="off"
						data-bt-live-search
						aria-autocomplete="list"
						aria-expanded="false"
					>
					<button type="submit" class="bt-search__submit">
						<?php esc_html_e( 'جست‌وجو', 'bagheri-tools' ); ?>
					</button>
				</div>
				<div class="bt-search__results" data-bt-search-results hidden></div>
			</form>
			<?php if ( ! empty( $bt_options['header_search_note'] ) ) : ?>
				<p class="bt-header__search-note"><?php echo esc_html( $bt_options['header_search_note'] ); ?></p>
			<?php endif; ?>
		</div>

		<div class="bt-header__actions">

			<button type="button" class="bt-icon-btn bt-header__search-toggle" data-bt-search-toggle aria-label="<?php esc_attr_e( 'جست‌وجوی محصولات', 'bagheri-tools' ); ?>" aria-controls="bt-header-search" aria-expanded="false">
				<?php bt_icon( 'search', array( 'size' => 22 ) ); ?>
			</button>

			<div class="bt-header__action bt-account-wrap">
				<a class="bt-header__action-link" href="<?php echo esc_url( bt_account_url() ); ?>">
					<?php bt_icon( 'user', array( 'size' => 22 ) ); ?>
					<span class="bt-header__action-text">
						<span class="bt-header__action-label">
							<?php echo is_user_logged_in() ? esc_html__( 'حساب من', 'bagheri-tools' ) : esc_html__( 'ورود / ثبت‌نام', 'bagheri-tools' ); ?>
						</span>
					</span>
				</a>
				<?php if ( is_user_logged_in() ) : ?>
					<div class="bt-dropdown bt-account-dropdown">
						<ul>
							<li><a href="<?php echo esc_url( bt_account_url() ); ?>"><?php esc_html_e( 'داشبورد', 'bagheri-tools' ); ?></a></li>
							<li><a href="<?php echo esc_url( bt_is_wc() ? wc_get_endpoint_url( 'orders', '', bt_account_url() ) : bt_account_url() ); ?>"><?php esc_html_e( 'سفارش‌های من', 'bagheri-tools' ); ?></a></li>
							<li><a href="<?php echo esc_url( bt_wishlist_url() ); ?>"><?php esc_html_e( 'علاقه‌مندی‌ها', 'bagheri-tools' ); ?></a></li>
							<li><a href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>"><?php esc_html_e( 'خروج', 'bagheri-tools' ); ?></a></li>
						</ul>
					</div>
				<?php endif; ?>
			</div>

			<a class="bt-header__action" href="<?php echo esc_url( bt_wishlist_url() ); ?>" aria-label="<?php esc_attr_e( 'علاقه‌مندی‌ها', 'bagheri-tools' ); ?>">
				<span class="bt-header__action-icon">
					<?php bt_icon( 'heart', array( 'size' => 22 ) ); ?>
					<span class="bt-wishlist-count"><?php echo esc_html( bt_persian_digits( bt_wishlist_count() ) ); ?></span>
				</span>
				<span class="bt-header__action-text">
					<span class="bt-header__action-label"><?php esc_html_e( 'علاقه‌مندی‌ها', 'bagheri-tools' ); ?></span>
				</span>
			</a>

			<div class="bt-header__action bt-cart-wrap">
				<a class="bt-header__action-link" href="<?php echo esc_url( bt_cart_url() ); ?>" aria-label="<?php esc_attr_e( 'سبد خرید', 'bagheri-tools' ); ?>">
					<span class="bt-header__action-icon">
						<?php bt_icon( 'cart', array( 'size' => 22 ) ); ?>
						<span class="bt-cart-count"><?php echo esc_html( bt_persian_digits( $bt_count ) ); ?></span>
					</span>
					<span class="bt-header__action-text">
						<span class="bt-header__action-label"><?php esc_html_e( 'سبد خرید', 'bagheri-tools' ); ?></span>
						<span class="bt-cart-total"><?php echo wp_kses_post( $bt_total ); ?></span>
					</span>
				</a>
				<div class="bt-mini-cart">
					<?php get_template_part( 'template-parts/header/mini-cart' ); ?>
				</div>
			</div>

		</div>
	</div>
</header>
