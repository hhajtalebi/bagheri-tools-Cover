<?php
/**
 * Primary navigation bar + mega menu trigger.
 *
 * @package Bagheri_Tools
 */

$bt_categories = bt_product_categories( 20, 'name' );
?>
<div class="bt-navbar" id="bt-navbar">
	<div class="bt-container bt-navbar__inner">

		<?php if ( $bt_categories ) : ?>
			<button type="button" class="bt-cat-toggle" data-bt-mega-toggle aria-expanded="false" aria-controls="bt-mega">
				<?php bt_icon( 'grid', array( 'size' => 20 ) ); ?>
				<span><?php esc_html_e( 'دسته‌بندی محصولات', 'bagheri-tools' ); ?></span>
				<?php bt_icon( 'chevron-down', array( 'size' => 16, 'class' => 'bt-cat-toggle__caret' ) ); ?>
			</button>
		<?php else : ?>
			<a class="bt-cat-toggle" href="<?php echo esc_url( bt_shop_url() ); ?>">
				<?php bt_icon( 'grid', array( 'size' => 20 ) ); ?>
				<span><?php esc_html_e( 'فروشگاه', 'bagheri-tools' ); ?></span>
			</a>
		<?php endif; ?>

		<nav class="bt-nav" aria-label="<?php esc_attr_e( 'منوی اصلی', 'bagheri-tools' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'bt-nav__menu',
						'depth'          => 2,
						'fallback_cb'    => false,
					)
				);
			} else {
				?>
				<ul class="bt-nav__menu">
					<li><a href="<?php echo esc_url( bt_shop_url() ); ?>"><?php esc_html_e( 'همه محصولات', 'bagheri-tools' ); ?></a></li>
					<?php if ( $bt_categories ) : ?>
						<?php foreach ( array_slice( $bt_categories, 0, 6 ) as $bt_term ) : ?>
							<li>
								<a href="<?php echo esc_url( get_term_link( $bt_term ) ); ?>"><?php echo esc_html( $bt_term->name ); ?></a>
							</li>
						<?php endforeach; ?>
					<?php endif; ?>
				</ul>
				<?php
			}
			?>
		</nav>

		<div class="bt-navbar__extra">
			<a class="bt-navbar__extra-link" href="<?php echo esc_url( add_query_arg( 'bt_sale', '1', bt_shop_url() ) ); ?>">
				<?php bt_icon( 'percent', array( 'size' => 18 ) ); ?>
				<span><?php esc_html_e( 'پیشنهاد ویژه', 'bagheri-tools' ); ?></span>
			</a>
			<a class="bt-navbar__extra-link" href="<?php echo esc_url( bt_link( 'contact' ) ); ?>">
				<?php bt_icon( 'support', array( 'size' => 18 ) ); ?>
				<span><?php esc_html_e( 'مشاوره خرید', 'bagheri-tools' ); ?></span>
			</a>
		</div>
	</div>

	<?php
	if ( $bt_categories ) {
		get_template_part( 'template-parts/header/mega-menu', null, array( 'categories' => $bt_categories ) );
	}
	?>
</div>
