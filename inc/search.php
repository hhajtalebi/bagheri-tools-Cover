<?php
/**
 * Live search (AJAX) used by the header search box.
 *
 * @package Bagheri_Tools
 */

defined( 'ABSPATH' ) || exit;

/**
 * AJAX handler: return matching products/posts as JSON.
 *
 * @return void
 */
function bt_ajax_live_search() {
	check_ajax_referer( 'bt_ajax', 'nonce' );

	$term = isset( $_POST['term'] ) ? sanitize_text_field( wp_unslash( $_POST['term'] ) ) : '';
	$term = trim( $term );
	if ( function_exists( 'mb_substr' ) ) {
		$term = mb_substr( $term, 0, 80 );
	} else {
		$term = substr( $term, 0, 80 );
	}

	if ( mb_strlen( $term ) < 2 ) {
		wp_send_json_success(
			array(
				'items' => array(),
				'label' => esc_html__( 'برای جست‌وجو حداقل ۲ حرف وارد کنید.', 'bagheri-tools' ),
			)
		);
	}

	$limit = min( 10, max( 3, (int) bt_opt( 'search_suggestions', 6 ) ) );
	$args  = array(
		'post_type'           => bt_is_wc() ? array( 'product' ) : array( 'post', 'page' ),
		'post_status'         => 'publish',
		'posts_per_page'      => $limit,
		's'                   => $term,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => false,
	);

	$query = new WP_Query( $args );
	$items = array();

	foreach ( $query->posts as $post ) {
		$thumb = get_the_post_thumbnail_url( $post, 'bt-product-thumb' );
		$price = '';

		$url = get_permalink( $post );

		if ( bt_is_wc() && 'product' === $post->post_type ) {
			$product = wc_get_product( $post->ID );

			if ( $product ) {
				$price = $product->get_price_html();
				$url   = get_permalink( $product->get_id() );
				if ( ! $thumb ) {
					$thumb = wp_get_attachment_image_url( (int) $product->get_image_id(), 'bt-product-thumb' );
				}
			}
		}

		$items[] = array(
			'id'         => (int) $post->ID,
			'title'      => wp_strip_all_tags( get_the_title( $post ) ),
			'url'        => esc_url_raw( $url ),
			'thumb'      => $thumb ? esc_url_raw( $thumb ) : '',
			'price_html' => wp_kses_post( $price ),
		);
	}

	wp_send_json_success(
		array(
			'items' => $items,
			'total' => (int) $query->found_posts,
			'label' => $items
				? ''
				: esc_html__( 'محصولی با این عبارت پیدا نشد.', 'bagheri-tools' ),
			'all'   => add_query_arg(
				array(
					's'         => $term,
					'post_type' => bt_is_wc() ? 'product' : '',
				),
				home_url( '/' )
			),
			'allLabel' => esc_html__( 'مشاهده همه نتایج', 'bagheri-tools' ),
		)
	);
}
add_action( 'wp_ajax_bt_live_search', 'bt_ajax_live_search' );
add_action( 'wp_ajax_nopriv_bt_live_search', 'bt_ajax_live_search' );
