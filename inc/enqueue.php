<?php
/**
 * Assets: styles and scripts.
 *
 * @package Bagheri_Tools
 */

defined( 'ABSPATH' ) || exit;

/**
 * Preload the main font files to improve LCP.
 *
 * @return void
 */
function bt_preload_fonts() {
	$fonts = array( 'Vazirmatn-Regular.woff2', 'Vazirmatn-Bold.woff2' );
	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( BT_URI . 'assets/fonts/' . $font )
		);
	}
}
add_action( 'wp_head', 'bt_preload_fonts', 1 );

/**
 * Enqueue front-end assets.
 *
 * @return void
 */
function bt_enqueue_assets() {
	/* Fonts. */
	wp_enqueue_style( 'bt-fonts', BT_URI . 'assets/css/fonts.css', array(), BT_VERSION );

	/* Main stylesheet. */
	wp_enqueue_style( 'bt-main', BT_URI . 'assets/css/main.css', array( 'bt-fonts' ), BT_VERSION );

	/* RTL overrides (the theme is RTL-first, this file holds LTR-specific fixes). */
	if ( is_rtl() ) {
		wp_enqueue_style( 'bt-rtl', BT_URI . 'rtl.css', array( 'bt-main' ), BT_VERSION );
	}

	/* WooCommerce styles only where they are actually used. */
	if ( class_exists( 'WooCommerce' ) && bt_needs_wc_styles() ) {
		wp_enqueue_style( 'bt-woocommerce', BT_URI . 'assets/css/woocommerce.css', array( 'bt-main' ), BT_VERSION );
	}

	/* Sidebar panels and the discounts page (all pages). */
	if ( class_exists( 'WooCommerce' ) ) {
		$bt_panels_deps = wp_style_is( 'bt-woocommerce', 'enqueued' ) ? array( 'bt-woocommerce' ) : array( 'bt-main' );
		wp_enqueue_style( 'bt-panels', BT_URI . 'assets/css/panels.css', $bt_panels_deps, BT_VERSION );
	}

	/* Cart / checkout / account pages get their own layout layer. */
	if ( class_exists( 'WooCommerce' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
		$bt_page_deps = wp_style_is( 'bt-woocommerce', 'enqueued' ) ? array( 'bt-woocommerce' ) : array( 'bt-main' );
		wp_enqueue_style( 'bt-wc-pages', BT_URI . 'assets/css/wc-pages.css', $bt_page_deps, BT_VERSION );
	}

	/* Home page layout (hero split, rails, flash offers). */
	if ( is_front_page() ) {
		$bt_home_deps = wp_style_is( 'bt-woocommerce', 'enqueued' ) ? array( 'bt-woocommerce' ) : array( 'bt-main' );
		wp_enqueue_style( 'bt-home', BT_URI . 'assets/css/home.css', $bt_home_deps, BT_VERSION );
	}

	/* Mobile app layer — last stylesheet, so it can override every layer. */
	$bt_mobile_deps = array( 'bt-main' );

	foreach ( array( 'bt-woocommerce', 'bt-panels', 'bt-wc-pages', 'bt-home' ) as $bt_handle ) {
		if ( wp_style_is( $bt_handle, 'enqueued' ) ) {
			$bt_mobile_deps[] = $bt_handle;
		}
	}

	wp_enqueue_style( 'bt-mobile', BT_URI . 'assets/css/mobile.css', $bt_mobile_deps, BT_VERSION );

	/* Main script (deferred, in footer). */
	wp_enqueue_script( 'bt-main', BT_URI . 'assets/js/main.js', array(), BT_VERSION, true );
	wp_enqueue_script( 'bt-mobile', BT_URI . 'assets/js/mobile.js', array( 'bt-main' ), BT_VERSION, true );

	$options = bt_options();

	wp_localize_script(
		'bt-main',
		'btData',
		array(
			'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
			'restUrl'    => esc_url_raw( rest_url( 'bagheri-tools/v1/' ) ),
			'nonce'      => wp_create_nonce( 'bt_ajax' ),
			'isRtl'      => is_rtl(),
			'isLoggedIn' => is_user_logged_in(),
			'cartUrl'    => class_exists( 'WooCommerce' ) ? esc_url_raw( wc_get_cart_url() ) : '',
			'searchUrl'  => esc_url_raw( home_url( '/' ) ),
			'i18n'       => array(
				'added'      => esc_html__( 'به سبد خرید اضافه شد', 'bagheri-tools' ),
				'wishAdded'  => esc_html__( 'به علاقه‌مندی‌ها اضافه شد', 'bagheri-tools' ),
				'wishRemoved'=> esc_html__( 'از علاقه‌مندی‌ها حذف شد', 'bagheri-tools' ),
				'error'      => esc_html__( 'خطایی رخ داد، دوباره تلاش کنید.', 'bagheri-tools' ),
				'noResults'  => esc_html__( 'محصولی یافت نشد.', 'bagheri-tools' ),
				'searching'  => esc_html__( 'در حال جست‌وجو…', 'bagheri-tools' ),
				'copied'     => esc_html__( 'کپی شد', 'bagheri-tools' ),
			),
			'searchLimit' => (int) $options['search_suggestions'],
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'bt_enqueue_assets' );

/**
 * Print dynamic CSS variables (theme colours) in the head.
 *
 * @return void
 */
function bt_dynamic_css() {
	$options = bt_options();

	$primary = sanitize_hex_color( $options['primary_color'] );
	$accent  = sanitize_hex_color( $options['accent_color'] );

	if ( ! $primary ) {
		$primary = '#16202c';
	}
	if ( ! $accent ) {
		$accent = '#f97316';
	}

	$css = ':root{--bt-primary:' . $primary . ';--bt-accent:' . $accent . ';'
		. '--bt-accent-dark:' . bt_color_shade( $accent, -12 ) . ';'
		. '--bt-primary-soft:' . bt_color_shade( $primary, 18 ) . ';
	}';

	wp_register_style( 'bt-inline', false, array(), BT_VERSION );
	wp_enqueue_style( 'bt-inline' );
	wp_add_inline_style( 'bt-inline', $css );
}
add_action( 'wp_enqueue_scripts', 'bt_dynamic_css', 20 );

/**
 * Apply a light/dark percentage to a hex colour.
 *
 * @param string $hex     Hex colour.
 * @param int    $percent Positive to lighten, negative to darken.
 * @return string
 */
function bt_color_shade( $hex, $percent ) {
	$hex = ltrim( (string) $hex, '#' );

	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}

	if ( 6 !== strlen( $hex ) || ! ctype_xdigit( $hex ) ) {
		return '#' . $hex;
	}

	$rgb = array(
		hexdec( substr( $hex, 0, 2 ) ),
		hexdec( substr( $hex, 2, 2 ) ),
		hexdec( substr( $hex, 4, 2 ) ),
	);

	foreach ( $rgb as $i => $channel ) {
		$new = $percent > 0
			? $channel + ( 255 - $channel ) * ( $percent / 100 )
			: $channel * ( 1 + $percent / 100 );

		$rgb[ $i ] = max( 0, min( 255, (int) round( $new ) ) );
	}

	return sprintf( '#%02x%02x%02x', $rgb[0], $rgb[1], $rgb[2] );
}

/**
 * Admin styles for the theme settings screen.
 *
 * @param string $hook Current admin page.
 * @return void
 */
function bt_admin_assets( $hook ) {
	$is_our_page = ( false !== strpos( (string) $hook, 'bagheri-tools' ) );

	if ( ! $is_our_page ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_style( 'bt-admin', BT_URI . 'assets/css/admin.css', array(), BT_VERSION );
	wp_enqueue_script( 'bt-admin', BT_URI . 'assets/js/admin.js', array( 'jquery', 'wp-color-picker' ), BT_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'bt_admin_assets' );

/**
 * Does the current request render WooCommerce markup?
 *
 * @return bool
 */
function bt_needs_wc_styles() {
	if ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) {
		return true;
	}

	if ( is_front_page() || is_home() ) {
		return true;
	}

	if ( is_singular() ) {
		$post = get_post();

		if ( $post instanceof WP_Post ) {
			foreach ( array( 'bt_products', 'bt_sale_products', 'woocommerce_cart', 'woocommerce_checkout', 'woocommerce_my_account', 'woocommerce_order_tracking', 'bt_contact_form' ) as $shortcode ) {
				if ( has_shortcode( $post->post_content, $shortcode ) ) {
					return true;
				}
			}
		}
	}

	/**
	 * Filter whether the WooCommerce stylesheet is needed.
	 *
	 * @param bool $needs Needs.
	 */
	return (bool) apply_filters( 'bt_needs_wc_styles', false );
}
