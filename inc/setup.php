<?php
/**
 * Theme setup: supports, menus, image sizes, widgets.
 *
 * @package Bagheri_Tools
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme supports.
 *
 * @return void
 */
function bt_setup() {
	load_theme_textdomain( 'bagheri-tools', BT_DIR . 'languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );

	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
			'unlink-homepage-logo' => false,
		)
	);

	add_theme_support(
		'post-formats',
		array( 'aside', 'gallery', 'link', 'image', 'quote', 'video' )
	);

	/* WooCommerce support. */
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	/* Image sizes. */
	add_image_size( 'bt-product', 600, 600, true );
	add_image_size( 'bt-product-thumb', 150, 150, true );
	add_image_size( 'bt-blog', 800, 450, true );
	add_image_size( 'bt-slide', 1920, 680, true );
	add_image_size( 'bt-category', 320, 320, true );

	/* Menus. */
	register_nav_menus(
		array(
			'primary'   => esc_html__( 'منوی اصلی (مگامنو)', 'bagheri-tools' ),
			'topbar'    => esc_html__( 'منوی نوار بالایی', 'bagheri-tools' ),
			'footer-1'  => esc_html__( 'فوتر — ستون دسته‌بندی‌ها', 'bagheri-tools' ),
			'footer-2'  => esc_html__( 'فوتر — ستون لینک‌های کاربردی', 'bagheri-tools' ),
		)
	);

	/* Content width. */
	if ( ! isset( $GLOBALS['content_width'] ) ) {
		$GLOBALS['content_width'] = 860;
	}
}
add_action( 'after_setup_theme', 'bt_setup' );

/**
 * Register widget areas.
 *
 * @return void
 */
function bt_widgets_init() {
	/* The blog sidebar is registered first so the WordPress default widgets
	   land there instead of inside the shop filter column. */
	$areas = array(
		'blog-sidebar' => esc_html__( 'ستون کنار وبلاگ', 'bagheri-tools' ),
		'shop-sidebar' => esc_html__( 'ستون کنار فروشگاه (فیلترهای تکمیلی)', 'bagheri-tools' ),
		'footer-3'     => esc_html__( 'فوتر — ستون ابزارک‌ها', 'bagheri-tools' ),
	);

	foreach ( $areas as $id => $name ) {
		register_sidebar(
			array(
				'name'          => $name,
				'id'            => $id,
				'description'   => esc_html__( 'ابزارک‌های این بخش در پوسته ابزار و یراق باقری نمایش داده می‌شوند.', 'bagheri-tools' ),
				'before_widget' => '<section id="%1$s" class="bt-widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h3 class="bt-widget__title">',
				'after_title'   => '</h3>',
			)
		);
	}
}
add_action( 'widgets_init', 'bt_widgets_init' );

/**
 * Custom excerpt length and more text.
 *
 * @param string $more Current more string.
 * @return string
 */
function bt_excerpt_more( $more ) {
	if ( is_admin() ) {
		return $more;
	}
	return '&hellip;';
}
add_filter( 'excerpt_more', 'bt_excerpt_more' );

/**
 * Excerpt length.
 *
 * @return int
 */
function bt_excerpt_length() {
	return 24;
}
add_filter( 'excerpt_length', 'bt_excerpt_length', 999 );

/**
 * Mark body classes used by the CSS.
 *
 * @param array $classes Body classes.
 * @return array
 */
function bt_body_classes( $classes ) {
	$classes[] = 'bt-rtl';

	if ( ! is_active_sidebar( 'blog-sidebar' ) ) {
		$classes[] = 'bt-no-sidebar';
	}

	if ( function_exists( 'is_product' ) && is_product() ) {
		$classes[] = 'bt-single-product-page';
	}

	return $classes;
}
add_filter( 'body_class', 'bt_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts.
 *
 * @return void
 */
function bt_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'bt_pingback_header' );
