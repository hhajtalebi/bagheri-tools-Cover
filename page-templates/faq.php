<?php
/**
 * Template Name: سوالات متداول (ابزار باقری)
 * Template Post Type: page
 *
 * @package Bagheri_Tools
 */

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part(
		'template-parts/components/page-header',
		null,
		array(
			'title'    => get_the_title(),
			'subtitle' => esc_html__( 'پاسخ پرتکرارترین پرسش‌های مشتریان', 'bagheri-tools' ),
		)
	);
	?>
	<div class="bt-container bt-faq-page">
		<div class="bt-faq-page__grid">
			<div class="bt-entry bt-faq-page__content">
				<?php the_content(); ?>
			</div>

			<aside class="bt-faq-page__aside">
				<div class="bt-support-card">
					<?php bt_icon( 'support', array( 'size' => 34 ) ); ?>
					<h2 class="bt-support-card__title"><?php esc_html_e( 'پاسخ خود را پیدا نکردید؟', 'bagheri-tools' ); ?></h2>
					<p class="bt-support-card__text"><?php esc_html_e( 'کارشناسان ما در ساعات کاری آماده پاسخ‌گویی هستند.', 'bagheri-tools' ); ?></p>
					<a class="bt-btn bt-btn--accent bt-btn--block" href="<?php echo esc_url( bt_link( 'contact' ) ); ?>">
						<?php esc_html_e( 'تماس با پشتیبانی', 'bagheri-tools' ); ?>
					</a>
					<a class="bt-support-card__link" href="<?php echo esc_url( bt_link( 'order-tracking' ) ); ?>">
						<?php esc_html_e( 'پیگیری سفارش', 'bagheri-tools' ); ?>
					</a>
				</div>
			</aside>
		</div>
	</div>
	<?php
endwhile;

get_footer();
