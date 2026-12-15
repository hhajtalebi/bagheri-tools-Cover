<?php
/**
 * Top bar: phone, shipping note, notice, quick links.
 *
 * @package Bagheri_Tools
 */

$bt_options = bt_options();

if ( empty( $bt_options['enable_topbar'] ) ) {
	return;
}

$bt_notice_link = $bt_options['topbar_notice_link'] ? $bt_options['topbar_notice_link'] : bt_link( 'shop' );
?>
<div class="bt-topbar">
	<div class="bt-container bt-topbar__inner">
		<div class="bt-topbar__right">
			<?php if ( $bt_options['phone'] ) : ?>
				<a class="bt-topbar__item" href="<?php echo esc_url( bt_tel_link( $bt_options['phone'] ) ); ?>">
					<?php bt_icon( 'phone', array( 'size' => 16 ) ); ?>
					<span><?php echo esc_html( $bt_options['phone'] ); ?></span>
				</a>
			<?php endif; ?>

			<?php if ( $bt_options['topbar_note'] ) : ?>
				<span class="bt-topbar__item bt-topbar__item--note">
					<?php bt_icon( 'truck', array( 'size' => 16 ) ); ?>
					<span><?php echo esc_html( $bt_options['topbar_note'] ); ?></span>
				</span>
			<?php endif; ?>
		</div>

		<div class="bt-topbar__left">
			<?php if ( $bt_options['topbar_notice'] ) : ?>
				<a class="bt-topbar__notice" href="<?php echo esc_url( $bt_notice_link ); ?>">
					<?php bt_icon( 'percent', array( 'size' => 16 ) ); ?>
					<span><?php echo esc_html( $bt_options['topbar_notice'] ); ?></span>
				</a>
			<?php endif; ?>

			<nav class="bt-topbar__nav" aria-label="<?php esc_attr_e( 'لینک‌های سریع', 'bagheri-tools' ); ?>">
				<?php
				if ( has_nav_menu( 'topbar' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'topbar',
							'container'      => false,
							'menu_class'     => 'bt-topbar__menu',
							'depth'          => 1,
							'fallback_cb'    => false,
						)
					);
				} else {
					?>
					<ul class="bt-topbar__menu">
						<li><a href="<?php echo esc_url( bt_link( 'order-tracking' ) ); ?>"><?php esc_html_e( 'پیگیری سفارش', 'bagheri-tools' ); ?></a></li>
						<li><a href="<?php echo esc_url( bt_link( 'contact' ) ); ?>"><?php esc_html_e( 'تماس با ما', 'bagheri-tools' ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</nav>
		</div>
	</div>
</div>
