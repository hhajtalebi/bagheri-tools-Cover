<?php
/**
 * Footer main columns.
 *
 * @package Bagheri_Tools
 */

$bt_options    = bt_options();
$bt_categories = bt_product_categories( 8, 'name' );

$bt_quick_links = array(
	'about'          => esc_html__( 'درباره ما', 'bagheri-tools' ),
	'contact'        => esc_html__( 'تماس با ما', 'bagheri-tools' ),
	'faq'            => esc_html__( 'سوالات متداول', 'bagheri-tools' ),
	'terms'          => esc_html__( 'قوانین و مقررات', 'bagheri-tools' ),
	'shipping'       => esc_html__( 'شرایط ارسال کالا', 'bagheri-tools' ),
	'returns'        => esc_html__( 'شرایط مرجوعی کالا', 'bagheri-tools' ),
	'order-tracking' => esc_html__( 'پیگیری سفارش', 'bagheri-tools' ),
);
?>
<footer class="bt-footer" role="contentinfo">
	<div class="bt-container">
		<div class="bt-footer__grid">

			<div class="bt-footer__col bt-footer__col--about">
				<div class="bt-footer__brand">
					<?php if ( has_custom_logo() ) : ?>
						<?php the_custom_logo(); ?>
					<?php else : ?>
						<a class="bt-brand__link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
							<span class="bt-brand__mark" aria-hidden="true"><?php bt_icon( 'wrench', array( 'size' => 24 ) ); ?></span>
							<span class="bt-brand__text">
								<span class="bt-brand__name"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
								<span class="bt-brand__tagline">BAGHERI TOOLS</span>
							</span>
						</a>
					<?php endif; ?>
				</div>

				<?php if ( $bt_options['footer_about'] ) : ?>
					<p class="bt-footer__about"><?php echo esc_html( $bt_options['footer_about'] ); ?></p>
				<?php endif; ?>

				<?php if ( bt_social_links() ) : ?>
					<div class="bt-socials">
						<?php foreach ( bt_social_links() as $bt_social ) : ?>
							<a href="<?php echo esc_url( $bt_social['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $bt_social['label'] ); ?>">
								<?php bt_icon( $bt_social['icon'], array( 'size' => 18 ) ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="bt-footer__col">
				<h3 class="bt-footer__title"><?php echo esc_html( $bt_options['footer_cats_title'] ); ?></h3>
				<?php if ( has_nav_menu( 'footer-1' ) ) : ?>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer-1',
							'container'      => false,
							'menu_class'     => 'bt-footer__menu',
							'depth'          => 1,
							'fallback_cb'    => false,
						)
					);
					?>
				<?php elseif ( $bt_categories ) : ?>
					<ul class="bt-footer__menu">
						<?php foreach ( $bt_categories as $bt_term ) : ?>
							<li><a href="<?php echo esc_url( get_term_link( $bt_term ) ); ?>"><?php echo esc_html( $bt_term->name ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<p class="bt-footer__muted"><?php esc_html_e( 'پس از ساخت دسته‌بندی محصولات، این بخش به‌صورت خودکار پر می‌شود.', 'bagheri-tools' ); ?></p>
				<?php endif; ?>
			</div>

			<div class="bt-footer__col">
				<h3 class="bt-footer__title"><?php echo esc_html( $bt_options['footer_links_title'] ); ?></h3>
				<?php if ( has_nav_menu( 'footer-2' ) ) : ?>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer-2',
							'container'      => false,
							'menu_class'     => 'bt-footer__menu',
							'depth'          => 1,
							'fallback_cb'    => false,
						)
					);
					?>
				<?php else : ?>
					<ul class="bt-footer__menu">
						<?php foreach ( $bt_quick_links as $bt_slug => $bt_label ) : ?>
							<li><a href="<?php echo esc_url( bt_link( $bt_slug ) ); ?>"><?php echo esc_html( $bt_label ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

			<div class="bt-footer__col bt-footer__col--contact">
				<h3 class="bt-footer__title"><?php echo esc_html( $bt_options['footer_contact_title'] ); ?></h3>

				<ul class="bt-footer__contact">
					<?php if ( $bt_options['phone'] ) : ?>
						<li>
							<?php bt_icon( 'phone', array( 'size' => 18 ) ); ?>
							<a href="<?php echo esc_url( bt_tel_link( $bt_options['phone'] ) ); ?>" dir="ltr"><?php echo esc_html( $bt_options['phone'] ); ?></a>
						</li>
					<?php endif; ?>

					<?php if ( $bt_options['mobile'] ) : ?>
						<li>
							<?php bt_icon( 'headset', array( 'size' => 18 ) ); ?>
							<a href="<?php echo esc_url( bt_tel_link( $bt_options['mobile'] ) ); ?>" dir="ltr"><?php echo esc_html( $bt_options['mobile'] ); ?></a>
						</li>
					<?php endif; ?>

					<?php if ( $bt_options['email'] ) : ?>
						<li>
							<?php bt_icon( 'mail', array( 'size' => 18 ) ); ?>
							<a href="mailto:<?php echo esc_attr( antispambot( $bt_options['email'] ) ); ?>" dir="ltr"><?php echo esc_html( antispambot( $bt_options['email'] ) ); ?></a>
						</li>
					<?php endif; ?>

					<?php if ( $bt_options['address'] ) : ?>
						<li>
							<?php bt_icon( 'map-pin', array( 'size' => 18 ) ); ?>
							<span><?php echo esc_html( $bt_options['address'] ); ?></span>
						</li>
					<?php endif; ?>

					<?php if ( $bt_options['work_hours'] ) : ?>
						<li>
							<?php bt_icon( 'clock', array( 'size' => 18 ) ); ?>
							<span><?php echo esc_html( $bt_options['work_hours'] ); ?></span>
						</li>
					<?php endif; ?>
				</ul>

				<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
					<div class="bt-footer__widgets">
						<?php dynamic_sidebar( 'footer-3' ); ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</footer>
