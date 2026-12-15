<?php
/**
 * Small, dependency-free shortcodes used by the built-in pages.
 *
 * @package Bagheri_Tools
 */

defined( 'ABSPATH' ) || exit;

/**
 * FAQ accordion: [bt_faq question="…"]answer[/bt_faq] items can be nested inside
 * [bt_faq_group] … [/bt_faq_group]. Because nested shortcodes are fragile,
 * the recommended syntax is a single [bt_faq] block with one Q/A per line:
 *
 * [bt_faq_list]
 * سوال اول ؟ | پاسخ اول
 * سوال دوم ؟ | پاسخ دوم
 * [/bt_faq_list]
 *
 * @param array  $atts    Attributes.
 * @param string $content Content.
 * @return string
 */
function bt_faq_list_shortcode( $atts, $content = '' ) {
	$content = trim( wp_strip_all_tags( str_replace( array( '<br />', '<br>', '<br/>' ), "\n", (string) $content ) ) );

	if ( '' === $content ) {
		return '';
	}

	$pairs = array();

	foreach ( preg_split( '/\r\n|\r|\n/', $content ) as $row ) {
		$row = trim( $row );

		if ( '' === $row ) {
			continue;
		}

		if ( false !== strpos( $row, '|' ) ) {
			$parts   = array_map( 'trim', explode( '|', $row, 2 ) );
			$pairs[] = array(
				'q' => $parts[0],
				'a' => isset( $parts[1] ) ? $parts[1] : '',
			);
		} elseif ( $pairs ) {
			// A wrapped line: keep it as a continuation of the previous answer.
			$last             = count( $pairs ) - 1;
			$pairs[ $last ]['a'] = trim( $pairs[ $last ]['a'] . ' ' . $row );
		} else {
			$pairs[] = array(
				'q' => $row,
				'a' => '',
			);
		}
	}

	$html = '<div class="bt-faq" data-bt-accordion>';

	foreach ( $pairs as $pair ) {
		$html .= '<details class="bt-faq__item">';
		$html .= '<summary class="bt-faq__q">' . esc_html( $pair['q'] ) . '</summary>';
		$html .= '<div class="bt-faq__a">' . wp_kses_post( wpautop( $pair['a'] ) ) . '</div>';
		$html .= '</details>';
	}

	$html .= '</div>';

	return $html;
}

add_shortcode( 'bt_faq_list', 'bt_faq_list_shortcode' );

/**
 * Feature boxes: [bt_features] with one "title | text | icon" per line.
 *
 * @param array  $atts    Attributes.
 * @param string $content Content.
 * @return string
 */
function bt_features_shortcode( $atts, $content = '' ) {
	$content = trim( wp_strip_all_tags( $content ) );

	if ( '' === $content ) {
		return '';
	}

	$html = '<div class="bt-features bt-features--inline">';

	foreach ( preg_split( '/\r\n|\r|\n/', $content ) as $row ) {
		$row = trim( $row );
		if ( '' === $row ) {
			continue;
		}

		$parts = array_map( 'trim', explode( '|', $row ) );
		$icon  = isset( $parts[2] ) ? $parts[2] : 'check';

		$html .= '<div class="bt-feature">';
		$html .= '<span class="bt-feature__icon">' . bt_get_icon( $icon, array( 'size' => 24 ) ) . '</span>';
		$html .= '<div class="bt-feature__body">';
		$html .= '<h3 class="bt-feature__title">' . esc_html( $parts[0] ) . '</h3>';
		if ( isset( $parts[1] ) && '' !== $parts[1] ) {
			$html .= '<p class="bt-feature__text">' . esc_html( $parts[1] ) . '</p>';
		}
		$html .= '</div></div>';
	}

	$html .= '</div>';

	return $html;
}
add_shortcode( 'bt_features', 'bt_features_shortcode' );

/**
 * Contact form shortcode: [bt_contact_form].
 *
 * @return string
 */
function bt_contact_form_shortcode() {
	ob_start();
	get_template_part( 'template-parts/components/contact-form' );
	return ob_get_clean();
}
add_shortcode( 'bt_contact_form', 'bt_contact_form_shortcode' );

/**
 * Simple call-to-action button: [bt_button url="/shop/" text="خرید"].
 *
 * @param array $atts Attributes.
 * @return string
 */
function bt_button_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'url'   => bt_shop_url(),
			'text'  => esc_html__( 'مشاهده فروشگاه', 'bagheri-tools' ),
			'style' => 'accent',
		),
		$atts,
		'bt_button'
	);

	return sprintf(
		'<a class="bt-btn bt-btn--%s" href="%s">%s</a>',
		esc_attr( $atts['style'] ),
		esc_url( $atts['url'] ),
		esc_html( $atts['text'] )
	);
}
add_shortcode( 'bt_button', 'bt_button_shortcode' );

/**
 * Products grid shortcode: [bt_products limit="4" type="sale|best|new" columns="4"].
 *
 * @param array $atts Attributes.
 * @return string
 */
function bt_products_shortcode( $atts ) {
	if ( ! bt_is_wc() ) {
		return '';
	}

	$atts = shortcode_atts(
		array(
			'limit'   => 4,
			'type'    => 'new',
			'columns' => 4,
		),
		$atts,
		'bt_products'
	);

	$args = array(
		'post_type'      => 'product',
		'posts_per_page' => max( 1, (int) $atts['limit'] ),
		'post_status'    => 'publish',
	);

	switch ( $atts['type'] ) {
		case 'sale':
			$args['post__in'] = array_merge( array( 0 ), wc_get_product_ids_on_sale() );
			break;
		case 'best':
			$args['meta_key'] = 'total_sales'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			$args['orderby']  = 'meta_value_num';
			break;
		default:
			$args['orderby'] = 'date';
			break;
	}

	$query = new WP_Query( $args );

	if ( ! $query->have_posts() ) {
		return '';
	}

	wc_set_loop_prop( 'columns', max( 1, (int) $atts['columns'] ) );

	ob_start();
	woocommerce_product_loop_start();
	while ( $query->have_posts() ) {
		$query->the_post();
		wc_get_template_part( 'content', 'product' );
	}
	woocommerce_product_loop_end();
	wp_reset_postdata();

	return ob_get_clean();
}
add_shortcode( 'bt_products', 'bt_products_shortcode' );

/**
 * [bt_sale_products] — every discounted product on one page, paginated.
 *
 * Used by the "تخفیف‌های ویژه" page that the theme creates automatically.
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function bt_sale_products_shortcode( $atts ) {
	if ( ! bt_is_wc() ) {
		return '';
	}

	$atts = shortcode_atts(
		array(
			'per_page' => 12,
			'columns'  => 4,
		),
		$atts,
		'bt_sale_products'
	);

	$bt_on_sale = wc_get_product_ids_on_sale();
	$bt_per_page = max( 4, (int) $atts['per_page'] );

	$bt_paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

	if ( empty( $bt_on_sale ) ) {
		return '<div class="bt-empty-box"><h2 class="bt-empty-box__title">' . esc_html__( 'در حال حاضر تخفیفی فعال نیست', 'bagheri-tools' ) . '</h2><p class="bt-empty-box__text">' . esc_html__( 'به‌محض تعیین «قیمت حراج» برای محصولات، همه آن‌ها به‌صورت خودکار در این صفحه فهرست می‌شوند.', 'bagheri-tools' ) . '</p><a class="bt-btn bt-btn--accent" href="' . esc_url( bt_shop_url() ) . '">' . esc_html__( 'رفتن به فروشگاه', 'bagheri-tools' ) . '</a></div>';
	}

	$bt_query = new WP_Query(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'post__in'       => $bt_on_sale,
			'posts_per_page' => $bt_per_page,
			'paged'          => $bt_paged,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);

	/* Biggest discount first: customers expect a deal list to be sorted. */
	$bt_best_discount = 0;

	ob_start();

	echo '<div class="bt-offers">';

	echo '<div class="bt-offers__head">';
	echo '<span class="bt-offers__badge">';
	bt_icon( 'percent', array( 'size' => 15 ) );
	esc_html_e( 'فروش ویژه', 'bagheri-tools' );
	echo '</span>';
	printf(
		'<p class="bt-offers__count">%s</p>',
		esc_html(
			sprintf(
				/* translators: %s: number of discounted products */
				__( '%s محصول تخفیف‌دار', 'bagheri-tools' ),
				bt_persian_digits( $bt_query->found_posts )
			)
		)
	);
	echo '</div>';

	if ( $bt_query->have_posts() ) {
		wc_set_loop_prop( 'columns', max( 2, (int) $atts['columns'] ) );

		echo '<ul class="products bt-offers__grid">';

		while ( $bt_query->have_posts() ) {
			$bt_query->the_post();
			wc_get_template_part( 'content', 'product' );
		}

		echo '</ul>';

		$bt_links = paginate_links(
			array(
				'total'     => (int) $bt_query->max_num_pages,
				'current'   => $bt_paged,
				'mid_size'  => 1,
				'end_size'  => 1,
				'prev_text' => '&rarr;',
				'next_text' => '&larr;',
				'type'      => 'array',
			)
		);

		if ( ! empty( $bt_links ) ) {
			echo '<nav class="bt-offers__pagination navigation pagination" aria-label="' . esc_attr__( 'صفحه‌بندی تخفیف‌ها', 'bagheri-tools' ) . '">';
			echo '<div class="nav-links">';

			foreach ( $bt_links as $bt_link ) {
				echo wp_kses_post( $bt_link );
			}

			echo '</div></nav>';
		}
	}

	wp_reset_postdata();

	echo '</div>';

	return ob_get_clean();
}
add_shortcode( 'bt_sale_products', 'bt_sale_products_shortcode' );
