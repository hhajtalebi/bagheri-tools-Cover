<?php
/**
 * Front page template — marketplace style layout (hero, service strip,
 * category circles, flash offers, product carousels, brands, blog).
 *
 * @package Bagheri_Tools
 */

get_header();

$bt_options = bt_options();

if ( 'posts' === get_option( 'show_on_front' ) && ! bt_is_wc() ) {
	/* Classic blog layout fallback when WooCommerce is not installed. */
	get_template_part( 'template-parts/home/latest-posts-list' );
} else {
	/* 1. Hero: slider + two stacked banners. */
	if ( ! empty( $bt_options['enable_slider'] ) ) {
		get_template_part( 'template-parts/home/hero-slider' );
	}

	/* 2. Service strip right under the hero. */
	if ( ! empty( $bt_options['enable_features'] ) ) {
		get_template_part( 'template-parts/home/features' );
	}

	/* 3. Category circles. */
	if ( ! empty( $bt_options['enable_categories'] ) ) {
		get_template_part( 'template-parts/home/categories' );
	}

	/* 4. Flash offers with countdown. */
	if ( ! empty( $bt_options['enable_special'] ) ) {
		get_template_part( 'template-parts/home/special' );
	}

	/* 5. Bestsellers carousel. */
	if ( ! empty( $bt_options['enable_bestsellers'] ) ) {
		get_template_part(
			'template-parts/home/product-section',
			null,
			array(
				'title'    => esc_html__( 'پرفروش‌ترین محصولات', 'bagheri-tools' ),
				'subtitle' => esc_html__( 'انتخاب مشتریان فروشگاه در ماه‌های گذشته', 'bagheri-tools' ),
				'type'     => 'best',
				'count'    => (int) $bt_options['count_bestsellers'],
				'icon'     => 'award',
			)
		);
	}

	/* 6. Newest products carousel. */
	if ( ! empty( $bt_options['enable_new'] ) ) {
		get_template_part(
			'template-parts/home/product-section',
			null,
			array(
				'title'    => esc_html__( 'جدیدترین محصولات', 'bagheri-tools' ),
				'subtitle' => esc_html__( 'تازه‌ترین ابزارآلات اضافه‌شده به فروشگاه', 'bagheri-tools' ),
				'type'     => 'new',
				'count'    => (int) $bt_options['count_new'],
				'icon'     => 'bolt',
			)
		);
	}

	/* 7. Promo banners — only when they are not already shown in the hero. */
	$bt_banner_count = count( (array) bt_opt( 'banners', array() ) );
	$bt_hero_used    = ! empty( $bt_options['enable_slider'] ) && $bt_banner_count <= 2;

	if ( ! empty( $bt_options['enable_banners'] ) && ! $bt_hero_used ) {
		get_template_part( 'template-parts/home/banners' );
	}

	/* 8. Brand strip. */
	if ( ! empty( $bt_options['enable_brands'] ) ) {
		get_template_part( 'template-parts/home/brands' );
	}

	/* 9. Blog. */
	if ( ! empty( $bt_options['enable_posts'] ) ) {
		get_template_part(
			'template-parts/home/posts',
			null,
			array( 'count' => (int) $bt_options['count_posts'] )
		);
	}

	/* Optional editor content of the static front page. */
	$bt_front_id = (int) get_option( 'page_on_front' );

	if ( $bt_front_id && get_post_field( 'post_content', $bt_front_id ) ) {
		while ( have_posts() ) {
			the_post();
			?>
			<section class="bt-section bt-section--content">
				<div class="bt-container bt-entry">
					<?php the_content(); ?>
				</div>
			</section>
			<?php
		}
	}
}

get_footer();
