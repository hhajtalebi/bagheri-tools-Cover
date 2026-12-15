<?php
/**
 * Wishlist (علاقه‌مندی‌ها) — works for guests (cookie) and members (user meta).
 *
 * @package Bagheri_Tools
 */

defined( 'ABSPATH' ) || exit;

define( 'BT_WISHLIST_META', 'bt_wishlist' );
define( 'BT_WISHLIST_COOKIE', 'bt_wishlist' );

/**
 * Current wishlist product IDs.
 *
 * @return int[]
 */
function bt_wishlist_ids() {
	if ( is_user_logged_in() ) {
		$ids = get_user_meta( get_current_user_id(), BT_WISHLIST_META, true );
	} else {
		$cookie = isset( $_COOKIE[ BT_WISHLIST_COOKIE ] ) ? sanitize_text_field( wp_unslash( $_COOKIE[ BT_WISHLIST_COOKIE ] ) ) : '';
		$ids    = $cookie ? explode( ',', $cookie ) : array();
	}

	if ( ! is_array( $ids ) ) {
		$ids = array();
	}

	$ids = array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) );

	// Keep guest cookies and user metadata bounded in size.
	return array_slice( $ids, -50 );
}

/**
 * Number of wishlist items.
 *
 * @return int
 */
function bt_wishlist_count() {
	return count( bt_wishlist_ids() );
}

/**
 * Persist the wishlist.
 *
 * @param int[] $ids Product IDs.
 * @return void
 */
function bt_wishlist_save( $ids ) {
	$ids = array_slice( array_values( array_unique( array_filter( array_map( 'absint', (array) $ids ) ) ) ), -50 );

	if ( is_user_logged_in() ) {
		update_user_meta( get_current_user_id(), BT_WISHLIST_META, $ids );
	} else {
		$value = implode( ',', $ids );
		if ( headers_sent() ) {
			return;
		}
		setcookie(
			BT_WISHLIST_COOKIE,
			$value,
			array(
				'expires'  => time() + MONTH_IN_SECONDS,
				'path'     => defined( 'COOKIEPATH' ) && COOKIEPATH ? COOKIEPATH : '/',
				'domain'   => defined( 'COOKIE_DOMAIN' ) && COOKIE_DOMAIN ? COOKIE_DOMAIN : '',
				'secure'   => is_ssl(),
				'httponly' => true,
				'samesite' => 'Lax',
			)
		);
		$_COOKIE[ BT_WISHLIST_COOKIE ] = $value;
	}
}

/**
 * Is a product in the wishlist?
 *
 * @param int $product_id Product ID.
 * @return bool
 */
function bt_in_wishlist( $product_id ) {
	return in_array( (int) $product_id, bt_wishlist_ids(), true );
}

/**
 * Render the wishlist toggle button.
 *
 * @param int    $product_id Product ID.
 * @param string $style      "icon" or "button".
 * @return void
 */
function bt_wishlist_button( $product_id = 0, $style = 'icon' ) {
	$product_id = $product_id ? (int) $product_id : (int) get_the_ID();

	if ( ! $product_id ) {
		return;
	}

	$active = bt_in_wishlist( $product_id );
	$label  = $active ? esc_html__( 'حذف از علاقه‌مندی‌ها', 'bagheri-tools' ) : esc_html__( 'افزودن به علاقه‌مندی‌ها', 'bagheri-tools' );

	printf(
		'<button type="button" class="bt-wishlist-btn bt-wishlist-btn--%1$s %2$s" data-bt-wishlist="%3$d" aria-pressed="%4$s" aria-label="%5$s" title="%5$s">%6$s<span class="bt-wishlist-btn__text">%5$s</span></button>',
		esc_attr( $style ),
		$active ? 'is-active' : '',
		(int) $product_id,
		$active ? 'true' : 'false',
		esc_attr( $label ),
		bt_get_icon( $active ? 'heart-filled' : 'heart', array( 'size' => 20 ) ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	);
}

/**
 * AJAX: toggle a product in the wishlist.
 *
 * @return void
 */
function bt_ajax_toggle_wishlist() {
	check_ajax_referer( 'bt_ajax', 'nonce' );

	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;

	if ( ! $product_id || 'product' !== get_post_type( $product_id ) || 'publish' !== get_post_status( $product_id ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'محصول نامعتبر است.', 'bagheri-tools' ) ), 400 );
	}

	$ids = bt_wishlist_ids();

	if ( in_array( $product_id, $ids, true ) ) {
		$ids = array_values( array_diff( $ids, array( $product_id ) ) );
		$added = false;
	} else {
		// Preserve the newest 49 entries when adding another product.
		$ids   = array_slice( $ids, -49 );
		$ids[] = $product_id;
		$added = true;
	}

	bt_wishlist_save( $ids );

	wp_send_json_success(
		array(
			'added' => $added,
			'count' => count( $ids ),
			'html'  => bt_get_icon( $added ? 'heart-filled' : 'heart', array( 'size' => 20 ) ),
			'label' => $added ? esc_html__( 'حذف از علاقه‌مندی‌ها', 'bagheri-tools' ) : esc_html__( 'افزودن به علاقه‌مندی‌ها', 'bagheri-tools' ),
			'message' => $added ? esc_html__( 'به علاقه‌مندی‌ها اضافه شد.', 'bagheri-tools' ) : esc_html__( 'از علاقه‌مندی‌ها حذف شد.', 'bagheri-tools' ),
		)
	);
}
add_action( 'wp_ajax_bt_toggle_wishlist', 'bt_ajax_toggle_wishlist' );
add_action( 'wp_ajax_nopriv_bt_toggle_wishlist', 'bt_ajax_toggle_wishlist' );

/**
 * AJAX: return the wishlist count (used after login/logout in another tab).
 *
 * @return void
 */
function bt_ajax_wishlist_count() {
	check_ajax_referer( 'bt_ajax', 'nonce' );
	wp_send_json_success( array( 'count' => bt_wishlist_count() ) );
}
add_action( 'wp_ajax_bt_wishlist_count', 'bt_ajax_wishlist_count' );
add_action( 'wp_ajax_nopriv_bt_wishlist_count', 'bt_ajax_wishlist_count' );

/**
 * Register the "wishlist" endpoint inside My Account.
 *
 * @return void
 */
function bt_wishlist_account_endpoint() {
	add_rewrite_endpoint( 'wishlist', EP_ROOT | EP_PAGES );
}
add_action( 'init', 'bt_wishlist_account_endpoint' );

/**
 * URL of the wishlist page.
 *
 * @return string
 */
function bt_wishlist_url() {
	if ( bt_is_wc() && wc_get_page_permalink( 'myaccount' ) ) {
		return wc_get_endpoint_url( 'wishlist', '', wc_get_page_permalink( 'myaccount' ) );
	}

	return bt_account_url();
}

/**
 * Add the wishlist tab to the My Account navigation.
 *
 * @param array $items Menu items.
 * @return array
 */
function bt_wishlist_account_menu( $items ) {
	$new = array();

	foreach ( $items as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'customer-logout' === $key ) {
			$new['wishlist'] = sprintf( '%s (%s)', esc_html__( 'علاقه‌مندی‌ها', 'bagheri-tools' ), bt_persian_digits( bt_wishlist_count() ) );
		}
	}

	if ( ! isset( $new['wishlist'] ) ) {
		$new['wishlist'] = esc_html__( 'علاقه‌مندی‌ها', 'bagheri-tools' );
	}

	return $new;
}
add_filter( 'woocommerce_account_menu_items', 'bt_wishlist_account_menu' );

/**
 * Render the wishlist endpoint content.
 *
 * @return void
 */
function bt_wishlist_account_content() {
	$ids = bt_wishlist_ids();

	if ( empty( $ids ) ) {
		?>
		<div class="bt-empty">
			<?php bt_icon( 'heart', array( 'size' => 48 ) ); ?>
			<h3><?php esc_html_e( 'فهرست علاقه‌مندی‌های شما خالی است', 'bagheri-tools' ); ?></h3>
			<p><?php esc_html_e( 'محصولات مورد علاقه خود را با زدن آیکون قلب ذخیره کنید تا بعداً راحت‌تر پیدایشان کنید.', 'bagheri-tools' ); ?></p>
			<a class="bt-btn bt-btn--accent" href="<?php echo esc_url( bt_shop_url() ); ?>"><?php esc_html_e( 'رفتن به فروشگاه', 'bagheri-tools' ); ?></a>
		</div>
		<?php
		return;
	}

	$products = wc_get_products(
		array(
			'include' => $ids,
			'limit'   => count( $ids ),
			'status'  => 'publish',
		)
	);

	if ( empty( $products ) ) {
		esc_html_e( 'محصولات این فهرست در دسترس نیستند.', 'bagheri-tools' );
		return;
	}

	woocommerce_product_loop_start();

	foreach ( $products as $product ) {
		$post_object = get_post( $product->get_id() );
		setup_postdata( $GLOBALS['post'] = $post_object ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		wc_get_template_part( 'content', 'product' );
	}

	wp_reset_postdata();
	woocommerce_product_loop_end();
}
add_action( 'woocommerce_account_wishlist_endpoint', 'bt_wishlist_account_content' );

/**
 * Flush rewrite rules once so the wishlist endpoint resolves.
 *
 * @return void
 */
function bt_wishlist_maybe_flush() {
	if ( get_option( 'bt_rewrite_flushed' ) === BT_VERSION ) {
		return;
	}

	flush_rewrite_rules( false );
	update_option( 'bt_rewrite_flushed', BT_VERSION );
}
add_action( 'init', 'bt_wishlist_maybe_flush', 99 );
