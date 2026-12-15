<?php
/**
 * WooCommerce integration — done with hooks and filters wherever possible.
 *
 * @package Bagheri_Tools
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sensible WooCommerce defaults the first time the theme is activated.
 *
 * @return void
 */
function bt_wc_activate_defaults() {
	$defaults = array(
		'woocommerce_enable_ajax_add_to_cart'     => 'yes',
		'woocommerce_cart_redirect_after_add'     => 'no',
		'woocommerce_enable_guest_checkout'       => 'yes',
		'woocommerce_enable_checkout_login_reminder' => 'yes',
		'woocommerce_enable_review_rating'        => 'yes',
		'woocommerce_review_rating_verification_required' => 'no',
		'woocommerce_calc_taxes'                  => 'yes',
	);

	foreach ( $defaults as $key => $value ) {
		if ( false === get_option( $key, false ) ) {
			update_option( $key, $value );
		}
	}

	$currency = get_option( 'woocommerce_currency' );

	/* Switch to Toman only when the store still uses the WooCommerce default. */
	if ( ! $currency || 'USD' === $currency ) {
		update_option( 'woocommerce_currency', 'IRT' );
	}

	update_option( 'woocommerce_default_country', 'IR:THR' );
	update_option( 'woocommerce_price_num_decimals', 0 );
	update_option( 'woocommerce_currency_pos', 'right_space' );
	update_option( 'woocommerce_price_thousand_sep', ',' );
	update_option( 'woocommerce_price_decimal_sep', '.' );
	update_option( 'woocommerce_ship_to_countries', '' );
	update_option( 'woocommerce_enable_shipping_calc', 'yes' );
	update_option( 'woocommerce_thumbnail_cropping', '1:1' );
}
add_action( 'after_switch_theme', 'bt_wc_activate_defaults' );

/* -------------------------------------------------------------------------
 * Layout wrappers
 * ---------------------------------------------------------------------- */

remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

/**
 * Open the shop content wrapper (with optional filter column).
 *
 * @return void
 */
function bt_wc_wrapper_start() {
	$options     = bt_options();
	$is_archive  = ( is_shop() || is_product_taxonomy() );
	$with_filter = $is_archive && ! empty( $options['show_shop_filters'] );
	$with_sidebar = $is_archive && ( $with_filter || function_exists( 'bt_sidebar_panels' ) );

	if ( ! $is_archive ) {
		echo '<div class="bt-container bt-wc-page">';
		return;
	}

	/* Archive pages always get their side column: the filter form when it is
	   switched on, plus the "offers / latest products / brands" panels that
	   make the column worth its width. */
	$layout_class = $with_sidebar ? 'bt-shop-layout' : 'bt-shop-layout bt-shop-layout--full';

	echo '<div class="bt-container ' . esc_attr( $layout_class ) . '">';

	if ( $with_sidebar ) {
		echo '<aside class="bt-shop-sidebar" id="bt-shop-filters">';

		if ( $with_filter ) {
			get_template_part( 'template-parts/shop/filters' );
		}

		if ( function_exists( 'bt_sidebar_panels' ) ) {
			echo '<div class="bt-shop-sidebar__panels' . ( $with_filter ? '' : ' bt-shop-sidebar__panels--first' ) . '">';
			bt_sidebar_panels( 'shop' );
			echo '</div>';
		}

		echo '</aside>';
	}

	echo '<div class="bt-shop-main">';
}
add_action( 'woocommerce_before_main_content', 'bt_wc_wrapper_start', 10 );

/**
 * Close the shop content wrapper.
 *
 * @return void
 */
function bt_wc_wrapper_end() {
	if ( is_shop() || is_product_taxonomy() ) {
		echo '</div></div>';
		return;
	}

	echo '</div>';
}
add_action( 'woocommerce_after_main_content', 'bt_wc_wrapper_end', 10 );

/**
 * Remove the default WooCommerce breadcrumb (the theme prints its own).
 *
 * @return void
 */
function bt_wc_remove_breadcrumb() {
	remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
}
add_action( 'init', 'bt_wc_remove_breadcrumb' );

/**
 * The theme prints its own archive hero, so WooCommerce must not print a
 * second title or description block.
 *
 * @return bool
 */
function bt_wc_show_page_title() {
	return false;
}
add_filter( 'woocommerce_show_page_title', 'bt_wc_show_page_title' );

/**
 * Remove the default archive descriptions (rendered in the hero instead).
 *
 * @return void
 */
function bt_wc_remove_archive_description() {
	remove_action( 'woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10 );
	remove_action( 'woocommerce_archive_description', 'woocommerce_product_archive_description', 10 );
}
add_action( 'init', 'bt_wc_remove_archive_description' );

/**
 * Shop / product category hero: H1, breadcrumb and term description.
 *
 * @return void
 */
function bt_wc_archive_hero() {
	if ( ! is_shop() && ! is_product_taxonomy() ) {
		return;
	}

	$title       = is_shop() ? get_the_title( (int) wc_get_page_id( 'shop' ) ) : single_term_title( '', false );
	$description = '';

	if ( is_product_taxonomy() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$description = term_description( $term );
		}
	}
	?>
	<header class="bt-page-header bt-page-header--shop">
		<div class="bt-container">
			<?php bt_breadcrumbs(); ?>
			<h1 class="bt-page-header__title"><?php echo esc_html( $title ? $title : esc_html__( 'فروشگاه', 'bagheri-tools' ) ); ?></h1>
			<?php if ( $description ) : ?>
				<div class="bt-page-header__desc term-description"><?php echo wp_kses_post( $description ); ?></div>
			<?php endif; ?>
		</div>
	</header>
	<?php
}
add_action( 'woocommerce_before_main_content', 'bt_wc_archive_hero', 5 );

/* -------------------------------------------------------------------------
 * Grid / pagination
 * ---------------------------------------------------------------------- */

/**
 * Columns of the product loop.
 *
 * @return int
 */
function bt_wc_loop_columns() {
	$columns = (int) bt_opt( 'shop_columns', 5 );

	return $columns >= 2 ? $columns : 5;
}
add_filter( 'loop_shop_columns', 'bt_wc_loop_columns' );

/**
 * Products per page.
 *
 * @param int $per_page Default.
 * @return int
 */
function bt_wc_products_per_page( $per_page ) {
	$custom = (int) bt_opt( 'products_per_page', 10 );

	/* Never fewer than 10 on an archive: a four-product page was the most
	   common complaint and looks like an empty shop. */
	return $custom >= 4 ? max( 10, $custom ) : 10;
}
add_filter( 'loop_shop_per_page', 'bt_wc_products_per_page', 20 );

/**
 * Keep the theme filters alive while paginating.
 *
 * @param array $args Pagination args.
 * @return array
 */
function bt_wc_pagination_args( $args ) {
	$args['add_args'] = bt_filter_query_args();
	return $args;
}
add_filter( 'woocommerce_pagination_args', 'bt_wc_pagination_args' );

/**
 * Shop toolbar (result count, filter button, grid/list switch).
 *
 * @return void
 */
function bt_wc_shop_toolbar() {
	get_template_part( 'template-parts/shop/toolbar' );
}
add_action( 'woocommerce_before_shop_loop', 'bt_wc_shop_toolbar', 35 );

/* -------------------------------------------------------------------------
 * Product cards
 * ---------------------------------------------------------------------- */

/**
 * Order status as a coloured pill in the account orders table.
 *
 * WooCommerce prints the status as bare text; the filter below is the
 * documented hook for that cell, so no template override is needed.
 *
 * @param WC_Order $order Order object.
 * @return void
 */
function bt_my_orders_status_pill( $order ) {
	if ( ! $order instanceof WC_Order ) {
		return;
	}

	printf(
		'<mark class="order-status status-%1$s bt-order-status">%2$s</mark>',
		esc_attr( $order->get_status() ),
		esc_html( wc_get_order_status_name( $order->get_status() ) )
	);
}
add_action( 'woocommerce_my_account_my_orders_column_order-status', 'bt_my_orders_status_pill' );

/**
 * Checkout progress bar (cart → details → payment).
 *
 * @return void
 */
function bt_checkout_steps() {
	if ( ! function_exists( 'is_checkout' ) || ! is_checkout() || is_wc_endpoint_url( 'order-received' ) ) {
		return;
	}
	?>
	<div class="bt-checkout-steps" aria-label="<?php esc_attr_e( 'مراحل خرید', 'bagheri-tools' ); ?>">
		<span class="bt-checkout-steps__step is-done">
			<span class="bt-checkout-steps__num"><?php echo esc_html( bt_persian_digits( 1 ) ); ?></span>
			<?php esc_html_e( 'سبد خرید', 'bagheri-tools' ); ?>
		</span>
		<span class="bt-checkout-steps__line"></span>
		<span class="bt-checkout-steps__step is-active">
			<span class="bt-checkout-steps__num"><?php echo esc_html( bt_persian_digits( 2 ) ); ?></span>
			<?php esc_html_e( 'اطلاعات ارسال و پرداخت', 'bagheri-tools' ); ?>
		</span>
		<span class="bt-checkout-steps__line"></span>
		<span class="bt-checkout-steps__step">
			<span class="bt-checkout-steps__num"><?php echo esc_html( bt_persian_digits( 3 ) ); ?></span>
			<?php esc_html_e( 'تأیید سفارش', 'bagheri-tools' ); ?>
		</span>
	</div>
	<?php
}
add_action( 'woocommerce_before_checkout_form', 'bt_checkout_steps', 5 );

/**
 * Sale badge with the discount percentage.
 *
 * @param string     $html    Current badge.
 * @param WP_Post    $post    Post object.
 * @param WC_Product $product Product.
 * @return string
 */
function bt_wc_sale_flash( $html, $post = null, $product_obj = null ) {
	$product = $product_obj instanceof WC_Product ? $product_obj : ( $GLOBALS['product'] ?? null );

	if ( ! $product instanceof WC_Product ) {
		return $html;
	}

	$percentage = bt_wc_discount_percentage( $product );

	$text = $percentage > 0
		/* translators: %s: discount percentage */
		? sprintf( esc_html__( '%s٪ تخفیف', 'bagheri-tools' ), bt_persian_digits( $percentage ) )
		: esc_html__( 'تخفیف', 'bagheri-tools' );

	return '<span class="onsale bt-badge bt-badge--sale">' . esc_html( $text ) . '</span>';
}
add_filter( 'woocommerce_sale_flash', 'bt_wc_sale_flash', 10, 3 );

/**
 * Discount percentage of a product.
 *
 * @param WC_Product $product Product.
 * @return int
 */
function bt_wc_discount_percentage( $product ) {
	if ( ! $product instanceof WC_Product || ! $product->is_on_sale() ) {
		return 0;
	}

	if ( $product->is_type( 'variable' ) ) {
		$regular = (float) $product->get_variation_regular_price( 'max', true );
		$sale    = (float) $product->get_variation_sale_price( 'min', true );
	} else {
		$regular = (float) $product->get_regular_price();
		$sale    = (float) $product->get_sale_price();
	}

	if ( $regular <= 0 || $sale <= 0 || $sale >= $regular ) {
		return 0;
	}

	return (int) round( ( ( $regular - $sale ) / $regular ) * 100 );
}

/**
 * "New" badge for products published in the last 30 days.
 *
 * @return void
 */
function bt_wc_new_badge() {
	$post_date = get_post_time( 'U', true, get_the_ID() );

	if ( $post_date && ( time() - $post_date ) < ( 30 * DAY_IN_SECONDS ) ) {
		echo '<span class="bt-badge bt-badge--new">' . esc_html__( 'جدید', 'bagheri-tools' ) . '</span>';
	}
}
add_action( 'woocommerce_before_shop_loop_item_title', 'bt_wc_new_badge', 8 );

/**
 * Brand name above the product title in loops.
 *
 * @return void
 */
function bt_wc_loop_brand() {
	$brand = bt_get_product_brand( get_the_ID() );

	if ( ! $brand ) {
		return;
	}

	printf(
		'<span class="bt-product-card__brand">%s</span>',
		esc_html( $brand )
	);
}
add_action( 'woocommerce_shop_loop_item_title', 'bt_wc_loop_brand', 5 );

/**
 * Wishlist button inside the product card (rendered outside the product link
 * so the markup stays valid HTML).
 *
 * @return void
 */
function bt_wc_loop_wishlist() {
	echo '<div class="bt-product-card__actions">';
	bt_wishlist_button( get_the_ID(), 'icon' );
	echo '</div>';
}
add_action( 'woocommerce_after_shop_loop_item', 'bt_wc_loop_wishlist', 20 );

/**
 * Stock status line under the price in cards.
 *
 * @return void
 */
function bt_wc_loop_stock() {
	global $product;

	if ( ! $product instanceof WC_Product ) {
		return;
	}

	if ( $product->is_in_stock() ) {
		$label = esc_html__( 'موجود در انبار', 'bagheri-tools' );
		$class = 'in-stock';
	} else {
		$label = esc_html__( 'ناموجود', 'bagheri-tools' );
		$class = 'out-of-stock';
	}

	printf( '<span class="bt-stock bt-stock--%s">%s</span>', esc_attr( $class ), esc_html( $label ) );
}
add_action( 'woocommerce_after_shop_loop_item_title', 'bt_wc_loop_stock', 8 );

add_filter( 'woocommerce_product_get_rating_html', 'bt_wc_rating_html', 10, 3 );

/**
 * Custom rating HTML.
 *
 * @param string $html   Rating HTML.
 * @param float  $rating Rating.
 * @param int    $count  Count.
 * @return string
 */
function bt_wc_rating_html( $html, $rating, $count ) {
	if ( $rating <= 0 ) {
		return $html;
	}

	return bt_stars( $rating, $count );
}

/**
 * Brand of a product: WooCommerce Brands taxonomy or the pa_brand attribute.
 *
 * @param int $product_id Product ID.
 * @return string
 */
function bt_get_product_brand( $product_id ) {
	if ( ! $product_id ) {
		return '';
	}

	$taxonomy = bt_brand_taxonomy();

	if ( $taxonomy ) {
		$terms = get_the_terms( $product_id, $taxonomy );
		if ( $terms && ! is_wp_error( $terms ) ) {
			return $terms[0]->name;
		}
	}

	return '';
}

/**
 * Which taxonomy stores the brand?
 *
 * @return string Empty string when the store has no brand taxonomy.
 */
function bt_brand_taxonomy() {
	foreach ( array( 'product_brand', 'pa_brand', 'pa_brands', 'pa_manufacturer' ) as $taxonomy ) {
		if ( taxonomy_exists( $taxonomy ) ) {
			return $taxonomy;
		}
	}

	return '';
}

/**
 * Brand terms for the shop filter.
 *
 * @return WP_Term[]
 */
function bt_brand_terms() {
	$taxonomy = bt_brand_taxonomy();

	if ( ! $taxonomy ) {
		return array();
	}

	$terms = get_terms(
		array(
			'taxonomy'   => $taxonomy,
			'hide_empty' => true,
			'number'     => 60,
			'orderby'    => 'name',
		)
	);

	return is_wp_error( $terms ) ? array() : $terms;
}

/* -------------------------------------------------------------------------
 * Shop filters
 * ---------------------------------------------------------------------- */

/**
 * Query args of the active filters (used for pagination and sorting).
 *
 * @return array
 */
function bt_filter_query_args( $except = array() ) {
	$args = array();

	foreach ( array( 'bt_brand', 'bt_stock', 'bt_sale', 'min_price', 'max_price', 'orderby' ) as $key ) {
		if ( in_array( $key, (array) $except, true ) ) {
			continue;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only filter values.
		if ( ! empty( $_GET[ $key ] ) ) {
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$args[ $key ] = sanitize_text_field( wp_unslash( $_GET[ $key ] ) );
		}
	}

	return $args;
}

/**
 * Apply theme filters to the product query.
 *
 * @param WP_Query $query Product query.
 * @return void
 */
function bt_wc_filter_query( $query ) {
	if ( is_admin() || ! $query instanceof WP_Query ) {
		return;
	}

	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- public, read-only filters.
	$brand = isset( $_GET['bt_brand'] ) ? sanitize_title( wp_unslash( $_GET['bt_brand'] ) ) : '';
	$stock = isset( $_GET['bt_stock'] ) ? sanitize_key( wp_unslash( $_GET['bt_stock'] ) ) : '';
	$sale  = isset( $_GET['bt_sale'] ) ? sanitize_key( wp_unslash( $_GET['bt_sale'] ) ) : '';
	// phpcs:enable WordPress.Security.NonceVerification.Recommended

	if ( $brand && bt_brand_taxonomy() ) {
		$tax_query   = (array) $query->get( 'tax_query' );
		$tax_query[] = array(
			'taxonomy' => bt_brand_taxonomy(),
			'field'    => 'slug',
			'terms'    => array( $brand ),
		);
		$query->set( 'tax_query', $tax_query );
	}

	if ( 'instock' === $stock ) {
		$meta_query   = (array) $query->get( 'meta_query' );
		$meta_query[] = array(
			'key'     => '_stock_status',
			'value'   => 'instock',
			'compare' => '=',
		);
		$query->set( 'meta_query', $meta_query );
	}

	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- public, read-only filters.
	$min_price = isset( $_GET['min_price'] ) ? (float) bt_to_latin_digits( wp_unslash( $_GET['min_price'] ) ) : 0;
	$max_price = isset( $_GET['max_price'] ) ? (float) bt_to_latin_digits( wp_unslash( $_GET['max_price'] ) ) : 0;
	// phpcs:enable WordPress.Security.NonceVerification.Recommended

	if ( $min_price > 0 || $max_price > 0 ) {
		$meta_query = (array) $query->get( 'meta_query' );

		if ( $min_price > 0 && $max_price > 0 && $max_price >= $min_price ) {
			$meta_query[] = array(
				'key'     => '_price',
				'value'   => array( $min_price, $max_price ),
				'compare' => 'BETWEEN',
				'type'    => 'NUMERIC',
			);
		} elseif ( $min_price > 0 ) {
			$meta_query[] = array(
				'key'     => '_price',
				'value'   => $min_price,
				'compare' => '>=',
				'type'    => 'NUMERIC',
			);
		} else {
			$meta_query[] = array(
				'key'     => '_price',
				'value'   => $max_price,
				'compare' => '<=',
				'type'    => 'NUMERIC',
			);
		}

		$query->set( 'meta_query', $meta_query );
	}

	if ( '1' === $sale && function_exists( 'wc_get_product_ids_on_sale' ) ) {
		$on_sale = wc_get_product_ids_on_sale();

		if ( empty( $on_sale ) ) {
			$on_sale = array( 0 );
		}

		$query->set( 'post__in', array_merge( (array) $query->get( 'post__in' ), $on_sale ) );
	}
}
add_action( 'woocommerce_product_query', 'bt_wc_filter_query', 20 );

/* -------------------------------------------------------------------------
 * Single product
 * ---------------------------------------------------------------------- */

/**
 * Keep the cart and checkout pages on the classic templates.
 *
 * Newer WooCommerce versions create these pages with Cart/Checkout blocks. This
 * is a classic theme, so if a page still holds the block markup it is swapped
 * for the matching shortcode on output (the stored content is left untouched).
 *
 * @param string $content Post content.
 * @return string
 */
function bt_classic_cart_checkout_content( $content ) {
	if ( ! function_exists( 'wc_get_page_id' ) || ! is_singular( 'page' ) ) {
		return $content;
	}

	$page_id = get_queried_object_id();

	if ( $page_id > 0 && $page_id === wc_get_page_id( 'cart' ) && has_block( 'woocommerce/cart' ) ) {
		return '[woocommerce_cart]';
	}

	if ( $page_id > 0 && $page_id === wc_get_page_id( 'checkout' ) && has_block( 'woocommerce/checkout' ) ) {
		return '[woocommerce_checkout]';
	}

	return $content;
}
add_filter( 'the_content', 'bt_classic_cart_checkout_content', 5 );

/**
 * Breadcrumb bar above the single product.
 *
 * @return void
 */
function bt_wc_single_breadcrumb() {
	echo '<div class="bt-single-breadcrumb">';
	bt_breadcrumbs();
	echo '</div>';
}
add_action( 'woocommerce_before_single_product', 'bt_wc_single_breadcrumb', 5 );

/**
 * Brand + SKU line above the product title.
 *
 * @return void
 */
function bt_wc_single_brand() {
	global $product;

	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$brand = bt_get_product_brand( $product->get_id() );
	$sku   = $product->get_sku();

	echo '<div class="bt-single-meta">';

	if ( $brand ) {
		echo '<span class="bt-single-meta__item"><strong>' . esc_html__( 'برند:', 'bagheri-tools' ) . '</strong> ' . esc_html( $brand ) . '</span>';
	}

	if ( $sku ) {
		echo '<span class="bt-single-meta__item"><strong>' . esc_html__( 'کد کالا:', 'bagheri-tools' ) . '</strong> <span dir="ltr">' . esc_html( $sku ) . '</span></span>';
	}

	echo '</div>';
}
add_action( 'woocommerce_single_product_summary', 'bt_wc_single_brand', 4 );

/**
 * Quick buy + wishlist buttons after the add-to-cart form.
 *
 * @return void
 */
function bt_wc_single_actions() {
	global $product;

	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$quick_url = bt_quick_buy_url( $product );
	?>
	<div class="bt-single-actions">
		<?php if ( $quick_url ) : ?>
			<a class="bt-btn bt-btn--dark bt-btn--quick" href="<?php echo esc_url( $quick_url ); ?>">
				<?php bt_icon( 'bolt', array( 'size' => 18 ) ); ?>
				<?php esc_html_e( 'خرید فوری', 'bagheri-tools' ); ?>
			</a>
		<?php endif; ?>
		<?php bt_wishlist_button( $product->get_id(), 'button' ); ?>
	</div>
	<?php
}
add_action( 'woocommerce_single_product_summary', 'bt_wc_single_actions', 35 );

/**
 * Trust badges / shipping note under the buy box.
 *
 * @return void
 */
function bt_wc_single_trust() {
	get_template_part( 'template-parts/product/trust' );
}
add_action( 'woocommerce_single_product_summary', 'bt_wc_single_trust', 45 );

/**
 * Quick-buy URL for a product.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function bt_quick_buy_url( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return '';
	}

	if ( ! $product->is_purchasable() || ! $product->is_in_stock() ) {
		return '';
	}

	if ( $product->is_type( 'simple' ) ) {
		return add_query_arg(
			array(
				'add-to-cart'   => $product->get_id(),
				'quantity'      => 1,
				'bt_quick_buy'  => 1,
			),
			bt_shop_url()
		);
	}

	return get_permalink( $product->get_id() );
}

/**
 * Send "quick buy" customers straight to checkout.
 *
 * @param string $url Redirect URL.
 * @return string
 */
function bt_wc_quick_buy_redirect( $url ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- WooCommerce add-to-cart flow.
	if ( ! empty( $_REQUEST['bt_quick_buy'] ) ) {
		return bt_checkout_url();
	}

	return $url;
}
add_filter( 'woocommerce_add_to_cart_redirect', 'bt_wc_quick_buy_redirect' );

/**
 * Related products: 4 items in 4 columns.
 *
 * @param array $args Args.
 * @return array
 */
function bt_wc_related_args( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;

	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'bt_wc_related_args' );

/**
 * Add brand and stock rows to the additional-information table.
 *
 * @param array $attributes Attributes.
 * @return array
 */
function bt_wc_attributes_table( $attributes ) {
	global $product;

	if ( ! $product instanceof WC_Product ) {
		return $attributes;
	}

	$brand = bt_get_product_brand( $product->get_id() );

	$extra = array();

	if ( $brand ) {
		$extra['bt_brand'] = array(
			'label' => esc_html__( 'برند', 'bagheri-tools' ),
			'value' => $brand,
		);
	}

	if ( $product->get_sku() ) {
		$extra['bt_sku'] = array(
			'label' => esc_html__( 'کد کالا (SKU)', 'bagheri-tools' ),
			'value' => '<span dir="ltr">' . esc_html( $product->get_sku() ) . '</span>',
		);
	}

	$extra['bt_weight'] = array(
		'label' => esc_html__( 'وزن', 'bagheri-tools' ),
		'value' => $product->has_weight() ? wc_format_weight( $product->get_weight() ) : esc_html__( '—', 'bagheri-tools' ),
	);

	return array_merge( $extra, $attributes );
}
add_filter( 'woocommerce_display_product_attributes', 'bt_wc_attributes_table' );

/* -------------------------------------------------------------------------
 * Cart / mini cart fragments
 * ---------------------------------------------------------------------- */

/**
 * Cart count + total for the header and mobile bar.
 *
 * @param array $fragments Fragments.
 * @return array
 */
function bt_wc_cart_fragments( $fragments ) {
	$count = bt_is_wc() ? WC()->cart->get_cart_contents_count() : 0;
	$total = bt_is_wc() && WC()->cart ? WC()->cart->get_cart_subtotal() : '';

	$fragments['span.bt-cart-count'] = '<span class="bt-cart-count">' . esc_html( bt_persian_digits( $count ) ) . '</span>';
	$fragments['span.bt-cart-total'] = '<span class="bt-cart-total">' . wp_kses_post( $total ) . '</span>';

	ob_start();
	get_template_part( 'template-parts/header/mini-cart' );
	$fragments['div.bt-mini-cart'] = '<div class="bt-mini-cart">' . ob_get_clean() . '</div>';

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'bt_wc_cart_fragments' );

/* -------------------------------------------------------------------------
 * My account helpers
 * ---------------------------------------------------------------------- */

/**
 * Remove the default "dashboard" info dump in favour of our grid.
 *
 * @return void
 */
function bt_wc_account_dashboard() {
	$customer = bt_is_wc() ? new WC_Customer( get_current_user_id() ) : null;

	if ( ! $customer ) {
		return;
	}

	$orders_url = wc_get_endpoint_url( 'orders', '', wc_get_page_permalink( 'myaccount' ) );
	$orders     = wc_get_orders(
		array(
			'customer' => get_current_user_id(),
			'limit'    => 1,
		)
	);
	?>
	<div class="bt-account-stats">
		<a class="bt-stat" href="<?php echo esc_url( $orders_url ); ?>">
			<?php bt_icon( 'box', array( 'size' => 24 ) ); ?>
			<span class="bt-stat__value"><?php echo esc_html( bt_persian_digits( count( $orders ) ? $customer->get_order_count() : 0 ) ); ?></span>
			<span class="bt-stat__label"><?php esc_html_e( 'سفارش‌های من', 'bagheri-tools' ); ?></span>
		</a>
		<a class="bt-stat" href="<?php echo esc_url( bt_wishlist_url() ); ?>">
			<?php bt_icon( 'heart', array( 'size' => 24 ) ); ?>
			<span class="bt-stat__value"><?php echo esc_html( bt_persian_digits( bt_wishlist_count() ) ); ?></span>
			<span class="bt-stat__label"><?php esc_html_e( 'علاقه‌مندی‌ها', 'bagheri-tools' ); ?></span>
		</a>
		<a class="bt-stat" href="<?php echo esc_url( wc_get_endpoint_url( 'edit-address', '', wc_get_page_permalink( 'myaccount' ) ) ); ?>">
			<?php bt_icon( 'location', array( 'size' => 24 ) ); ?>
			<span class="bt-stat__label"><?php esc_html_e( 'آدرس‌های من', 'bagheri-tools' ); ?></span>
		</a>
		<a class="bt-stat" href="<?php echo esc_url( wc_get_endpoint_url( 'edit-account', '', wc_get_page_permalink( 'myaccount' ) ) ); ?>">
			<?php bt_icon( 'user', array( 'size' => 24 ) ); ?>
			<span class="bt-stat__label"><?php esc_html_e( 'اطلاعات حساب', 'bagheri-tools' ); ?></span>
		</a>
	</div>
	<?php
}
add_action( 'woocommerce_account_dashboard', 'bt_wc_account_dashboard', 5 );

/* -------------------------------------------------------------------------
 * Category helpers
 * ---------------------------------------------------------------------- */

/**
 * Product categories for the home page / mega menu.
 *
 * @param int    $limit Number of terms.
 * @param string $order Order: "count" or "name".
 * @return WP_Term[]
 */
function bt_product_categories( $limit = 12, $order = 'count' ) {
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return array();
	}

	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => false,
			'number'     => $limit,
			'orderby'    => 'count' === $order ? 'count' : 'name',
			'order'      => 'count' === $order ? 'DESC' : 'ASC',
		)
	);

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return array();
	}

	// Never show the "uncategorized" term.
	$uncategorized = (int) get_option( 'default_product_cat' );

	return array_values(
		array_filter(
			$terms,
			static function ( $term ) use ( $uncategorized ) {
				return (int) $term->term_id !== $uncategorized && 'uncategorized' !== $term->slug;
			}
		)
	);
}

/**
 * Children of a product category (for the mega menu).
 *
 * @param int $parent_id Parent term ID.
 * @param int $limit     Max children.
 * @return WP_Term[]
 */
function bt_product_subcategories( $parent_id, $limit = 8 ) {
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return array();
	}

	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => (int) $parent_id,
			'hide_empty' => false,
			'number'     => $limit,
		)
	);

	return is_wp_error( $terms ) ? array() : $terms;
}

/**
 * Keep filter args except one key (used by category links).
 *
 * @param string $key Key to drop.
 * @return array
 */
function bt_filter_query_args_except( $key ) {
	return bt_filter_query_args( array( $key ) );
}

/**
 * Is any theme filter active?
 *
 * @return bool
 */
function bt_has_active_filters() {
	foreach ( array( 'bt_brand', 'bt_stock', 'bt_sale', 'min_price', 'max_price' ) as $key ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only.
		if ( ! empty( $_GET[ $key ] ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Chips for the active filters, each with a removal URL.
 *
 * @return array
 */
function bt_active_filter_chips() {
	$chips = array();

	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only.
	$brand = isset( $_GET['bt_brand'] ) ? sanitize_title( wp_unslash( $_GET['bt_brand'] ) ) : '';
	$stock = isset( $_GET['bt_stock'] ) ? sanitize_key( wp_unslash( $_GET['bt_stock'] ) ) : '';
	$sale  = isset( $_GET['bt_sale'] ) ? sanitize_key( wp_unslash( $_GET['bt_sale'] ) ) : '';
	$min   = isset( $_GET['min_price'] ) ? (float) bt_to_latin_digits( wp_unslash( $_GET['min_price'] ) ) : 0;
	$max   = isset( $_GET['max_price'] ) ? (float) bt_to_latin_digits( wp_unslash( $_GET['max_price'] ) ) : 0;
	// phpcs:enable WordPress.Security.NonceVerification.Recommended

	if ( $brand ) {
		$chips[] = array(
			/* translators: %s: brand name */
			'label'  => sprintf( esc_html__( 'برند: %s', 'bagheri-tools' ), $brand ),
			'remove' => remove_query_arg( 'bt_brand' ),
		);
	}

	if ( 'instock' === $stock ) {
		$chips[] = array(
			'label'  => esc_html__( 'فقط موجود', 'bagheri-tools' ),
			'remove' => remove_query_arg( 'bt_stock' ),
		);
	}

	if ( '1' === $sale ) {
		$chips[] = array(
			'label'  => esc_html__( 'فقط تخفیف‌دار', 'bagheri-tools' ),
			'remove' => remove_query_arg( 'bt_sale' ),
		);
	}

	if ( $min > 0 || $max > 0 ) {
		$chips[] = array(
			/* translators: 1: min price, 2: max price */
			'label'  => sprintf(
				esc_html__( 'قیمت: %1$s تا %2$s تومان', 'bagheri-tools' ),
				bt_persian_digits( number_format_i18n( (int) $min ) ),
				bt_persian_digits( number_format_i18n( (int) $max ) )
			),
			'remove' => remove_query_arg( array( 'min_price', 'max_price' ) ),
		);
	}

	return $chips;
}

/**
 * Lowest / highest product price in the store.
 *
 * Reads the WooCommerce product lookup table when available and falls back to
 * the post meta table so the filter always shows sensible numbers.
 *
 * @return array{min:int,max:int}
 */
function bt_price_bounds() {
	global $wpdb;

	$bounds = array(
		'min' => 0,
		'max' => 0,
	);

	$lookup = $wpdb->prefix . 'wc_product_meta_lookup';
	$exists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $lookup ) ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

	if ( $exists === $lookup ) {
		$row = $wpdb->get_row( "SELECT MIN(min_price) AS min_price, MAX(max_price) AS max_price FROM {$lookup}", ARRAY_A ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared

		if ( ! empty( $row ) && null !== $row['min_price'] ) {
			$bounds['min'] = (int) floor( (float) $row['min_price'] );
			$bounds['max'] = (int) ceil( (float) $row['max_price'] );
		}
	}

	if ( $bounds['min'] <= 0 && $bounds['max'] <= 0 ) {
		$row = $wpdb->get_row( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			"SELECT MIN(CAST(pm.meta_value AS DECIMAL(18,4))) AS min_price, MAX(CAST(pm.meta_value AS DECIMAL(18,4))) AS max_price
			 FROM {$wpdb->postmeta} pm
			 INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
			 WHERE pm.meta_key = '_price' AND pm.meta_value <> '' AND p.post_status = 'publish' AND p.post_type = 'product'",
			ARRAY_A
		);

		if ( ! empty( $row ) && null !== $row['min_price'] ) {
			$bounds['min'] = (int) floor( (float) $row['min_price'] );
			$bounds['max'] = (int) ceil( (float) $row['max_price'] );
		}
	}

	return $bounds;
}

/**
 * Show prices in Persian digits (can be disabled from the theme settings).
 *
 * @param string $html  Price HTML.
 * @param float  $price Price.
 * @return string
 */
function bt_wc_persian_price( $html, $price = 0 ) {
	if ( ! bt_opt( 'persian_price_digits', 1 ) ) {
		return $html;
	}

	return bt_persian_digits_html( $html );
}
add_filter( 'wc_price', 'bt_wc_persian_price', 10, 2 );
