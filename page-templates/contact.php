<?php
/**
 * Template Name: تماس با ما (ابزار باقری)
 * Template Post Type: page
 *
 * @package Bagheri_Tools
 */

get_header();

$bt_options = bt_options();

while ( have_posts() ) :
	the_post();

	get_template_part(
		'template-parts/components/page-header',
		null,
		array(
			'title'    => get_the_title(),
			'subtitle' => esc_html__( 'پاسخ سوالات شما درباره محصولات، سفارش‌ها و خرید عمده', 'bagheri-tools' ),
		)
	);
	?>
	<div class="bt-container bt-contact-page">
		<div class="bt-contact-page__grid">

			<div class="bt-contact-page__info">
				<h2 class="bt-contact-page__title"><?php esc_html_e( 'راه‌های ارتباط با ما', 'bagheri-tools' ); ?></h2>

				<ul class="bt-contact-cards">
					<?php if ( $bt_options['phone'] ) : ?>
						<li class="bt-contact-card">
							<span class="bt-contact-card__icon"><?php bt_icon( 'phone', array( 'size' => 22 ) ); ?></span>
							<span class="bt-contact-card__body">
								<small><?php esc_html_e( 'تلفن فروشگاه', 'bagheri-tools' ); ?></small>
								<a href="<?php echo esc_url( bt_tel_link( $bt_options['phone'] ) ); ?>" dir="ltr"><?php echo esc_html( $bt_options['phone'] ); ?></a>
							</span>
						</li>
					<?php endif; ?>

					<?php if ( $bt_options['mobile'] ) : ?>
						<li class="bt-contact-card">
							<span class="bt-contact-card__icon"><?php bt_icon( 'headset', array( 'size' => 22 ) ); ?></span>
							<span class="bt-contact-card__body">
								<small><?php esc_html_e( 'پشتیبانی و مشاوره خرید', 'bagheri-tools' ); ?></small>
								<a href="<?php echo esc_url( bt_tel_link( $bt_options['mobile'] ) ); ?>" dir="ltr"><?php echo esc_html( $bt_options['mobile'] ); ?></a>
							</span>
						</li>
					<?php endif; ?>

					<?php if ( $bt_options['email'] ) : ?>
						<li class="bt-contact-card">
							<span class="bt-contact-card__icon"><?php bt_icon( 'mail', array( 'size' => 22 ) ); ?></span>
							<span class="bt-contact-card__body">
								<small><?php esc_html_e( 'ایمیل', 'bagheri-tools' ); ?></small>
								<a href="mailto:<?php echo esc_attr( antispambot( $bt_options['email'] ) ); ?>" dir="ltr"><?php echo esc_html( antispambot( $bt_options['email'] ) ); ?></a>
							</span>
						</li>
					<?php endif; ?>

					<?php if ( $bt_options['address'] ) : ?>
						<li class="bt-contact-card">
							<span class="bt-contact-card__icon"><?php bt_icon( 'map-pin', array( 'size' => 22 ) ); ?></span>
							<span class="bt-contact-card__body">
								<small><?php esc_html_e( 'آدرس فروشگاه', 'bagheri-tools' ); ?></small>
								<span><?php echo esc_html( $bt_options['address'] ); ?></span>
							</span>
						</li>
					<?php endif; ?>

					<?php if ( $bt_options['work_hours'] ) : ?>
						<li class="bt-contact-card">
							<span class="bt-contact-card__icon"><?php bt_icon( 'clock', array( 'size' => 22 ) ); ?></span>
							<span class="bt-contact-card__body">
								<small><?php esc_html_e( 'ساعات کاری', 'bagheri-tools' ); ?></small>
								<span><?php echo esc_html( $bt_options['work_hours'] ); ?></span>
							</span>
						</li>
					<?php endif; ?>
				</ul>

				<?php if ( bt_social_links() ) : ?>
					<div class="bt-contact-page__socials">
						<span><?php esc_html_e( 'ما را در شبکه‌های اجتماعی دنبال کنید:', 'bagheri-tools' ); ?></span>
						<div class="bt-socials">
							<?php foreach ( bt_social_links() as $bt_social ) : ?>
								<a href="<?php echo esc_url( $bt_social['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $bt_social['label'] ); ?>">
									<?php bt_icon( $bt_social['icon'], array( 'size' => 18 ) ); ?>
								</a>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>
			</div>

			<div class="bt-contact-page__form bt-entry">
				<?php
				$bt_content = get_the_content();

				if ( has_shortcode( $bt_content, 'bt_contact_form' ) ) {
					the_content();
				} else {
					if ( trim( wp_strip_all_tags( $bt_content ) ) ) {
						echo '<div class="bt-entry__content">';
						the_content();
						echo '</div>';
					}
					get_template_part( 'template-parts/components/contact-form' );
				}
				?>
			</div>
		</div>
	</div>
	<?php
endwhile;

get_footer();
