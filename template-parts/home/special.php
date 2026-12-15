<?php
/**
 * "پیشنهاد شگفت‌انگیز" rail: countdown header plus a horizontal carousel of
 * discounted products (marketplace layout).
 *
 * @package Bagheri_Tools
 */

if ( ! bt_is_wc() ) {
	return;
}

$bt_options = bt_options();
$bt_on_sale = wc_get_product_ids_on_sale();

if ( empty( $bt_on_sale ) ) {
	get_template_part(
		'template-parts/components/empty-section',
		null,
		array(
			'title' => $bt_options['special_title'],
			'text'  => esc_html__( 'در حال حاضر محصول تخفیف‌داری وجود ندارد. با تعیین «قیمت حراج» برای محصولات، این بخش به‌صورت خودکار فعال می‌شود.', 'bagheri-tools' ),
		)
	);
	return;
}

$bt_query = new WP_Query(
	array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => max( 4, (int) $bt_options['count_special'] ),
		'post__in'       => $bt_on_sale,
		'orderby'        => 'date',
		'no_found_rows'  => true,
	)
);

if ( ! $bt_query->have_posts() ) {
	wp_reset_postdata();
	return;
}

$bt_deadline = $bt_options['special_deadline'];
$bt_ts       = $bt_deadline ? strtotime( $bt_deadline . ' 23:59:59' ) : 0;
$bt_active   = $bt_ts && $bt_ts > time();
$bt_deadline = $bt_active ? $bt_ts : strtotime( 'tomorrow 23:59:59' );
?>
<section class="bt-section bt-section--flash">
	<div class="bt-container">
		<div class="bt-flash" data-bt-countdown="<?php echo esc_attr( $bt_deadline ); ?>">

			<div class="bt-flash__aside">
				<span class="bt-flash__badge">
					<?php bt_icon( 'percent', array( 'size' => 15 ) ); ?>
					<?php esc_html_e( 'فروش ویژه', 'bagheri-tools' ); ?>
				</span>
				<h2 class="bt-flash__title"><?php echo esc_html( $bt_options['special_title'] ); ?></h2>
				<p class="bt-flash__text"><?php echo esc_html( $bt_options['special_subtitle'] ); ?></p>

				<div class="bt-countdown" aria-live="off">
					<span class="bt-countdown__unit">
						<span class="bt-countdown__value" data-bt-cd="hours">۰۰</span>
						<span class="bt-countdown__label"><?php esc_html_e( 'ساعت', 'bagheri-tools' ); ?></span>
					</span>
					<span class="bt-countdown__sep">:</span>
					<span class="bt-countdown__unit">
						<span class="bt-countdown__value" data-bt-cd="minutes">۰۰</span>
						<span class="bt-countdown__label"><?php esc_html_e( 'دقیقه', 'bagheri-tools' ); ?></span>
					</span>
					<span class="bt-countdown__sep">:</span>
					<span class="bt-countdown__unit">
						<span class="bt-countdown__value" data-bt-cd="seconds">۰۰</span>
						<span class="bt-countdown__label"><?php esc_html_e( 'ثانیه', 'bagheri-tools' ); ?></span>
					</span>
				</div>

				<a class="bt-flash__all" href="<?php echo esc_url( bt_offers_url() ); ?>">
					<?php esc_html_e( 'مشاهده همه تخفیف‌ها', 'bagheri-tools' ); ?>
					<?php bt_icon( 'chevron-left', array( 'size' => 14 ) ); ?>
				</a>
			</div>

			<div class="bt-flash__main">
				<div class="bt-rail bt-rail--flash" data-bt-rail>
					<ul class="products bt-rail__track">
						<?php
						while ( $bt_query->have_posts() ) {
							$bt_query->the_post();
							wc_get_template_part( 'content', 'product' );
						}
						wp_reset_postdata();
						?>
					</ul>
				</div>

				<div class="bt-rail-navs bt-rail-navs--float" data-bt-rail-navs>
					<button type="button" class="bt-rail-nav" data-bt-rail-prev aria-label="<?php esc_attr_e( 'قبلی', 'bagheri-tools' ); ?>">
						<?php bt_icon( 'chevron-right', array( 'size' => 18 ) ); ?>
					</button>
					<button type="button" class="bt-rail-nav" data-bt-rail-next aria-label="<?php esc_attr_e( 'بعدی', 'bagheri-tools' ); ?>">
						<?php bt_icon( 'chevron-left', array( 'size' => 18 ) ); ?>
					</button>
				</div>
			</div>

		</div>
	</div>
</section>
