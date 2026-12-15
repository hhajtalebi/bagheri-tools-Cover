<?php
/**
 * Off-canvas mobile navigation.
 *
 * @package Bagheri_Tools
 */

$bt_options    = bt_options();
$bt_categories = bt_product_categories( 20, 'name' );
?>
<div class="bt-mobile-nav" id="bt-mobile-nav" aria-hidden="true">
	<div class="bt-mobile-nav__overlay" data-bt-menu-close></div>

	<div class="bt-mobile-nav__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'منوی موبایل', 'bagheri-tools' ); ?>">
		<div class="bt-mobile-nav__head">
			<span class="bt-mobile-nav__title"><?php esc_html_e( 'منوی فروشگاه', 'bagheri-tools' ); ?></span>
			<button type="button" class="bt-icon-btn" data-bt-menu-close aria-label="<?php esc_attr_e( 'بستن منو', 'bagheri-tools' ); ?>">
				<?php bt_icon( 'close', array( 'size' => 22 ) ); ?>
			</button>
		</div>

		<form role="search" method="get" class="bt-mobile-nav__search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="bt-sr-only" for="bt-mobile-search"><?php esc_html_e( 'جست‌وجو', 'bagheri-tools' ); ?></label>
			<?php if ( bt_is_wc() ) : ?>
				<input type="hidden" name="post_type" value="product">
			<?php endif; ?>
			<input type="search" id="bt-mobile-search" name="s" placeholder="<?php esc_attr_e( 'جست‌وجوی محصول…', 'bagheri-tools' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
			<button type="submit" aria-label="<?php esc_attr_e( 'جست‌وجو', 'bagheri-tools' ); ?>"><?php bt_icon( 'search', array( 'size' => 20 ) ); ?></button>
		</form>

		<nav class="bt-mobile-nav__body" aria-label="<?php esc_attr_e( 'دسته‌بندی محصولات', 'bagheri-tools' ); ?>">
			<?php if ( $bt_categories ) : ?>
				<ul class="bt-mobile-nav__list bt-mobile-nav__list--cats">
					<?php
					foreach ( $bt_categories as $bt_term ) :
						$bt_children = bt_product_subcategories( $bt_term->term_id, 8 );
						?>
						<li class="bt-mobile-nav__item">
							<?php if ( $bt_children ) : ?>
								<div class="bt-mobile-nav__row">
									<a href="<?php echo esc_url( get_term_link( $bt_term ) ); ?>">
										<?php bt_icon( bt_category_icon( $bt_term->slug ), array( 'size' => 18 ) ); ?>
										<span><?php echo esc_html( $bt_term->name ); ?></span>
									</a>
									<button type="button" class="bt-mobile-nav__toggle" aria-expanded="false" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: category name */ __( 'نمایش زیردسته‌های %s', 'bagheri-tools' ), $bt_term->name ) ); ?>">
										<?php bt_icon( 'chevron-down', array( 'size' => 16 ) ); ?>
									</button>
								</div>
								<ul class="bt-mobile-nav__sub" hidden>
									<?php foreach ( $bt_children as $bt_child ) : ?>
										<li><a href="<?php echo esc_url( get_term_link( $bt_child ) ); ?>"><?php echo esc_html( $bt_child->name ); ?></a></li>
									<?php endforeach; ?>
								</ul>
							<?php else : ?>
								<a class="bt-mobile-nav__row-link" href="<?php echo esc_url( get_term_link( $bt_term ) ); ?>">
									<?php bt_icon( bt_category_icon( $bt_term->slug ), array( 'size' => 18 ) ); ?>
									<span><?php echo esc_html( $bt_term->name ); ?></span>
								</a>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<ul class="bt-mobile-nav__list bt-mobile-nav__list--links">
				<li><a href="<?php echo esc_url( bt_shop_url() ); ?>"><?php bt_icon( 'grid', array( 'size' => 18 ) ); ?><span><?php esc_html_e( 'همه محصولات', 'bagheri-tools' ); ?></span></a></li>
				<li><a href="<?php echo esc_url( add_query_arg( 'bt_sale', '1', bt_shop_url() ) ); ?>"><?php bt_icon( 'percent', array( 'size' => 18 ) ); ?><span><?php esc_html_e( 'پیشنهاد ویژه', 'bagheri-tools' ); ?></span></a></li>
				<li><a href="<?php echo esc_url( bt_wishlist_url() ); ?>"><?php bt_icon( 'heart', array( 'size' => 18 ) ); ?><span><?php esc_html_e( 'علاقه‌مندی‌ها', 'bagheri-tools' ); ?></span></a></li>
				<li><a href="<?php echo esc_url( bt_account_url() ); ?>"><?php bt_icon( 'user', array( 'size' => 18 ) ); ?><span><?php esc_html_e( 'حساب کاربری', 'bagheri-tools' ); ?></span></a></li>
				<li><a href="<?php echo esc_url( bt_link( 'contact' ) ); ?>"><?php bt_icon( 'support', array( 'size' => 18 ) ); ?><span><?php esc_html_e( 'تماس با ما', 'bagheri-tools' ); ?></span></a></li>
				<li><a href="<?php echo esc_url( bt_link( 'order-tracking' ) ); ?>"><?php bt_icon( 'truck', array( 'size' => 18 ) ); ?><span><?php esc_html_e( 'پیگیری سفارش', 'bagheri-tools' ); ?></span></a></li>
			</ul>
		</nav>

		<div class="bt-mobile-nav__footer">
			<?php if ( $bt_options['phone'] ) : ?>
				<a class="bt-mobile-nav__phone" href="<?php echo esc_url( bt_tel_link( $bt_options['phone'] ) ); ?>">
					<?php bt_icon( 'phone', array( 'size' => 18 ) ); ?>
					<span dir="ltr"><?php echo esc_html( $bt_options['phone'] ); ?></span>
				</a>
			<?php endif; ?>

			<?php if ( bt_social_links() ) : ?>
				<div class="bt-socials bt-socials--sm">
					<?php foreach ( bt_social_links() as $bt_social ) : ?>
						<a href="<?php echo esc_url( $bt_social['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $bt_social['label'] ); ?>">
							<?php bt_icon( $bt_social['icon'], array( 'size' => 18 ) ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>
