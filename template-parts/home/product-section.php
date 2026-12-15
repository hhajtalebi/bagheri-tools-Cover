<?php
/**
 * Home product rail (bestsellers / newest / featured) — a horizontal
 * marketplace-style carousel with arrow controls and ten products.
 *
 * @package Bagheri_Tools
 */

$bt_args = wp_parse_args(
	isset( $args ) ? $args : array(),
	array(
		'title'    => '',
		'subtitle' => '',
		'type'     => 'new',
		'count'    => 10,
		'icon'     => '',
		'link'     => '',
		'label'    => '',
	)
);

if ( ! bt_is_wc() ) {
	get_template_part( 'template-parts/components/wc-required' );
	return;
}

$bt_query_args = array(
	'post_type'           => 'product',
	'post_status'         => 'publish',
	'posts_per_page'      => min( 20, max( 2, (int) $bt_args['count'] ) ),
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
);

switch ( $bt_args['type'] ) {
	case 'best':
		$bt_query_args['meta_key'] = 'total_sales'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		$bt_query_args['orderby']  = 'meta_value_num';
		$bt_query_args['order']    = 'DESC';
		break;

	case 'sale':
		$bt_on_sale                = wc_get_product_ids_on_sale();
		$bt_query_args['post__in'] = ! empty( $bt_on_sale ) ? $bt_on_sale : array( 0 );
		break;

	case 'featured':
		$bt_query_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			array(
				'taxonomy' => 'product_visibility',
				'field'    => 'name',
				'terms'    => 'featured',
			),
		);
		break;

	default:
		$bt_query_args['orderby'] = 'date';
		$bt_query_args['order']   = 'DESC';
		break;
}

$bt_products_query = new WP_Query( $bt_query_args );

if ( ! $bt_products_query->have_posts() ) {
	wp_reset_postdata();
	get_template_part(
		'template-parts/components/empty-section',
		null,
		array(
			'title' => $bt_args['title'],
			'text'  => esc_html__( 'هنوز محصولی در این بخش ثبت نشده است. پس از افزودن محصولات، این بخش به‌صورت خودکار پر می‌شود.', 'bagheri-tools' ),
		)
	);
	return;
}

$bt_rail_id = wp_unique_id( 'rail-' . sanitize_title( $bt_args['type'] ) . '-' );
$bt_link    = $bt_args['link'] ? $bt_args['link'] : bt_shop_url();
?>
<section class="bt-section bt-rail-section">
	<div class="bt-container">

		<div class="bt-rail-head">
			<div class="bt-rail-head__titles">
				<h2 class="bt-rail-head__title">
					<?php if ( $bt_args['icon'] ) : ?>
						<span class="bt-rail-head__icon"><?php bt_icon( $bt_args['icon'], array( 'size' => 20 ) ); ?></span>
					<?php endif; ?>
					<?php echo esc_html( $bt_args['title'] ); ?>
				</h2>
				<?php if ( $bt_args['subtitle'] ) : ?>
					<p class="bt-rail-head__sub"><?php echo esc_html( $bt_args['subtitle'] ); ?></p>
				<?php endif; ?>
			</div>

			<div class="bt-rail-head__side">
				<a class="bt-rail-head__all" href="<?php echo esc_url( $bt_link ); ?>">
					<?php echo esc_html( $bt_args['label'] ? $bt_args['label'] : __( 'مشاهده همه', 'bagheri-tools' ) ); ?>
					<?php bt_icon( 'chevron-left', array( 'size' => 14 ) ); ?>
				</a>

				<div class="bt-rail-navs" data-bt-rail-navs>
					<button type="button" class="bt-rail-nav" data-bt-rail-prev aria-label="<?php esc_attr_e( 'قبلی', 'bagheri-tools' ); ?>">
						<?php bt_icon( 'chevron-right', array( 'size' => 18 ) ); ?>
					</button>
					<button type="button" class="bt-rail-nav" data-bt-rail-next aria-label="<?php esc_attr_e( 'بعدی', 'bagheri-tools' ); ?>">
						<?php bt_icon( 'chevron-left', array( 'size' => 18 ) ); ?>
					</button>
				</div>
			</div>
		</div>

		<div class="bt-rail" data-bt-rail>
			<ul class="products bt-rail__track" id="<?php echo esc_attr( $bt_rail_id ); ?>">
				<?php
				while ( $bt_products_query->have_posts() ) {
					$bt_products_query->the_post();
					/* content-product.php prints its own <li>, keep the loop clean. */
					wc_get_template_part( 'content', 'product' );
				}
				wp_reset_postdata();
				?>
			</ul>
		</div>

	</div>
</section>
