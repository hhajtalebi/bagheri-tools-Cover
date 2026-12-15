<?php
/**
 * Store health checks and one-click repair.
 *
 * A storefront theme is only useful when the whole store exists: the shop page,
 * cart, checkout, my-account, a published front page and reachable category
 * URLs. Anything of that can be missing on a site where WooCommerce was
 * installed later, pages were deleted, or permalinks were never flushed — and
 * the result looks exactly like a "broken theme": 404 on /shop/, an empty home
 * page and no account area.
 *
 * This module checks all of it and repairs it, both automatically (throttled,
 * once per hour in the admin) and from a button.
 *
 * @package Bagheri_Tools
 */

defined( 'ABSPATH' ) || exit;

/**
 * Pages the storefront needs, with their default content.
 *
 * @return array
 */
function bt_store_page_spec() {
	return array(
		'shop'      => array(
			'title'   => __( 'فروشگاه', 'bagheri-tools' ),
			'slug'    => 'shop',
			'option'  => 'woocommerce_shop_page_id',
			'content' => '',
		),
		'cart'      => array(
			'title'   => __( 'سبد خرید', 'bagheri-tools' ),
			'slug'    => 'cart',
			'option'  => 'woocommerce_cart_page_id',
			'content' => '[woocommerce_cart]',
		),
		'checkout'  => array(
			'title'   => __( 'تسویه حساب', 'bagheri-tools' ),
			'slug'    => 'checkout',
			'option'  => 'woocommerce_checkout_page_id',
			'content' => '[woocommerce_checkout]',
		),
		'myaccount' => array(
			'title'   => __( 'حساب کاربری', 'bagheri-tools' ),
			/* WooCommerce uses my-account, not myaccount: the wrong slug makes
			   /my-account/ a 404 and breaks the whole account area. */
			'slug'    => 'my-account',
			'option'  => 'woocommerce_myaccount_page_id',
			'content' => '[woocommerce_my_account]',
		),
		'terms'     => array(
			'title'   => __( 'قوانین و مقررات', 'bagheri-tools' ),
			'slug'    => 'terms-and-conditions',
			'option'  => 'woocommerce_terms_page_id',
			'content' => '',
		),
	);
}

/**
 * Is a WooCommerce system page present and published?
 *
 * @param string $key shop|cart|checkout|myaccount.
 * @return array{id:int,ok:bool,reason:string,edit:string}
 */
function bt_store_page_status( $key ) {
	$id   = (int) get_option( 'woocommerce_' . $key . '_page_id' );
	$post = $id ? get_post( $id ) : null;
	$spec = bt_store_page_spec();

	$result = array(
		'id'     => $id,
		'ok'     => false,
		'reason' => '',
		'edit'   => $id ? get_edit_post_link( $id, 'raw' ) : '',
		'title'  => isset( $spec[ $key ] ) ? $spec[ $key ]['title'] : $key,
	);

	if ( ! $id ) {
		$result['reason'] = __( 'برگه‌اش ساخته نشده است', 'bagheri-tools' );
		return $result;
	}

	if ( ! $post ) {
		$result['reason'] = __( 'برگه حذف شده ولی شناسه‌اش در تنظیمات ووکامرس مانده است', 'bagheri-tools' );
		return $result;
	}

	if ( 'publish' !== $post->post_status ) {
		$result['reason'] = __( 'برگه منتشر نشده است (پیش‌نویس یا زباله‌دان)', 'bagheri-tools' );
		return $result;
	}

	$want = isset( $spec[ $key ] ) ? $spec[ $key ]['slug'] : $key;

	if ( $post->post_name !== $want ) {
		$result['reason'] = sprintf(
			/* translators: 1: current slug, 2: expected slug */
			__( 'آدرس برگه «%1$s» است ولی باید «%2$s» باشد', 'bagheri-tools' ),
			$post->post_name,
			$want
		);
		return $result;
	}

	$result['ok'] = true;

	return $result;
}

/**
 * Every health check, ready for the admin table.
 *
 * @return array
 */
function bt_store_health() {
	$checks = array();

	$wc = class_exists( 'WooCommerce' ) && function_exists( 'wc_get_page_id' );

	$checks['woocommerce'] = array(
		'label' => __( 'ووکامرس', 'bagheri-tools' ),
		'ok'    => $wc,
		'value' => $wc ? __( 'فعال', 'bagheri-tools' ) : __( 'غیرفعال است — بدون ووکامرس فروشگاه ساخته نمی‌شود', 'bagheri-tools' ),
	);

	if ( $wc ) {
		foreach ( array_keys( bt_store_page_spec() ) as $key ) {
			$status = bt_store_page_status( $key );

			$checks[ 'page_' . $key ] = array(
				'label' => sprintf(
					/* translators: %s: page title */
					__( 'برگه «%s»', 'bagheri-tools' ),
					$status['title']
				),
				'ok'    => $status['ok'],
				'value' => $status['ok']
					? sprintf( '%s — %s', get_permalink( $status['id'] ), get_post_status( $status['id'] ) )
					: $status['reason'],
			);
		}
	}

	$front_id  = (int) get_option( 'page_on_front' );
	$front     = $front_id ? get_post( $front_id ) : null;
	$front_ok  = $front && 'publish' === $front->post_status && 'page' === get_option( 'show_on_front' );

	$checks['front_page'] = array(
		'label' => __( 'صفحه اصلی', 'bagheri-tools' ),
		'ok'    => (bool) $front_ok,
		'value' => $front_ok
			? $front->post_title
			: __( 'صفحه اصلی ثابت تنظیم نشده یا منتشر نیست', 'bagheri-tools' ),
	);

	/* «تخفیف‌های ویژه» page: created automatically, but users delete pages. */
	$bt_offers = get_page_by_path( 'offers' );
	$bt_offers_ok = $bt_offers && 'publish' === $bt_offers->post_status && false !== strpos( (string) $bt_offers->post_content, 'bt_sale_products' );

	$checks['offers_page'] = array(
		'label' => __( 'برگه «تخفیف‌های ویژه»', 'bagheri-tools' ),
		'ok'    => (bool) $bt_offers_ok,
		'value' => $bt_offers_ok
			? get_permalink( $bt_offers->ID )
			: __( 'برگه تخفیف‌ها ساخته نشده یا شورت‌کد آن حذف شده است', 'bagheri-tools' ),
	);

	$options = bt_options();
	$sections = array(
		'enable_slider'      => __( 'اسلایدر', 'bagheri-tools' ),
		'enable_categories'  => __( 'دسته‌بندی‌های محبوب', 'bagheri-tools' ),
		'enable_bestsellers' => __( 'پرفروش‌ترین‌ها', 'bagheri-tools' ),
		'enable_new'         => __( 'جدیدترین‌ها', 'bagheri-tools' ),
		'enable_special'     => __( 'پیشنهاد ویژه', 'bagheri-tools' ),
		'enable_brands'      => __( 'برندها', 'bagheri-tools' ),
		'enable_banners'     => __( 'بنرها', 'bagheri-tools' ),
		'enable_features'    => __( 'مزیت‌های فروشگاه', 'bagheri-tools' ),
		'enable_posts'       => __( 'مقالات', 'bagheri-tools' ),
	);

	$off = array();

	foreach ( $sections as $key => $label ) {
		if ( empty( $options[ $key ] ) ) {
			$off[] = $label;
		}
	}

	/* Only a fully empty home page is a problem: the owner is free to turn
	   individual sections off. */
	$checks['home_sections'] = array(
		'label' => __( 'بخش‌های صفحه اصلی', 'bagheri-tools' ),
		'ok'    => count( $off ) < count( $sections ),
		'value' => empty( $off )
			? __( 'همه بخش‌ها روشن هستند', 'bagheri-tools' )
			: sprintf(
				/* translators: %s: section names */
				__( 'خاموش: %s', 'bagheri-tools' ),
				implode( '، ', $off )
			),
	);

	$permalink = (string) get_option( 'permalink_structure' );

	$checks['permalink'] = array(
		'label' => __( 'پیوند یکتا', 'bagheri-tools' ),
		'ok'    => '' !== $permalink,
		'value' => '' !== $permalink
			? $permalink
			: __( 'ساده — آدرس /shop/ و دسته‌بندی‌ها کار نمی‌کند', 'bagheri-tools' ),
	);

	$products = function_exists( 'bt_demo_product_total' ) ? bt_demo_product_total() : 0;

	$checks['products'] = array(
		'label' => __( 'محصولات منتشرشده', 'bagheri-tools' ),
		'ok'    => $products >= 100,
		'value' => sprintf(
			/* translators: %s: count */
			__( '%s محصول', 'bagheri-tools' ),
			bt_persian_digits( number_format_i18n( $products ) )
		),
	);

	if ( $wc ) {
		$checks['coming_soon'] = array(
			'label' => __( 'حالت «به‌زودی»', 'bagheri-tools' ),
			'ok'    => 'yes' !== get_option( 'woocommerce_coming_soon' ),
			'value' => 'yes' === get_option( 'woocommerce_coming_soon' )
				? __( 'روشن است — فروشگاه برای بازدیدکننده‌ها مخفی می‌ماند', 'bagheri-tools' )
				: __( 'خاموش', 'bagheri-tools' ),
		);
	}

	return $checks;
}

/**
 * Are all checks green?
 *
 * @return bool
 */
function bt_store_ok() {
	foreach ( bt_store_health() as $check ) {
		if ( empty( $check['ok'] ) ) {
			return false;
		}
	}

	return true;
}

/**
 * Create or repair one WooCommerce system page.
 *
 * @param string $key shop|cart|checkout|myaccount.
 * @return int Page ID (0 on failure).
 */
function bt_store_repair_page( $key ) {
	$spec  = bt_store_page_spec();
	$id    = (int) get_option( 'woocommerce_' . $key . '_page_id' );
	$title = isset( $spec[ $key ] ) ? $spec[ $key ]['title'] : ucfirst( $key );
	$body  = isset( $spec[ $key ] ) ? $spec[ $key ]['content'] : '';
	$want  = isset( $spec[ $key ] ) ? $spec[ $key ]['slug'] : $key;

	$post = $id ? get_post( $id ) : null;

	if ( $post ) {
		$update = array( 'ID' => $post->ID );

		if ( 'publish' !== $post->post_status ) {
			$update['post_status'] = 'publish';
		}

		if ( $post->post_name !== $want && ! get_page_by_path( $want ) ) {
			$update['post_name'] = $want;
		}

		/* Repair an emptied cart / checkout / account page: WooCommerce shortcodes
		   are the only way those pages can work. */
		if ( $body && false === strpos( (string) $post->post_content, '[' ) ) {
			$update['post_content'] = $body;
		}

		if ( count( $update ) > 1 ) {
			wp_update_post( $update );
		}

		return (int) $post->ID;
	}

	$slug = $want;

	if ( get_page_by_path( $slug ) ) {
		$slug .= '-' . $key;
	}

	$created = wp_insert_post(
		array(
			'post_title'     => $title,
			'post_name'      => $slug,
			'post_content'   => $body,
			'post_status'    => 'publish',
			'post_type'      => 'page',
			'comment_status' => 'closed',
			'ping_status'    => 'closed',
		)
	);

	if ( ! $created || is_wp_error( $created ) ) {
		return 0;
	}

	update_option( 'woocommerce_' . $key . '_page_id', (int) $created );

	return (int) $created;
}

/**
 * Repair everything the storefront needs. Safe to run on a live site: it only
 * creates what is missing, publishes pages that were drafted and re-enables
 * the home sections. It never deletes or overwrites product data.
 *
 * @return array Counts of what was fixed.
 */
function bt_store_repair() {
	$fixed = array(
		'pages'    => 0,
		'offers'   => 0,
		'front'    => 0,
		'sections' => 0,
		'permalink' => 0,
	);

	if ( class_exists( 'WooCommerce' ) ) {
		foreach ( array_keys( bt_store_page_spec() ) as $key ) {
			$before = bt_store_page_status( $key );

			if ( $before['ok'] ) {
				continue;
			}

			if ( bt_store_repair_page( $key ) ) {
				$fixed['pages']++;
			}
		}

		/* Discounts page (theme page, not a WooCommerce page). */
		$bt_offers = get_page_by_path( 'offers' );
		$bt_offers_body = "[bt_sale_products per_page=\"12\"]";

		if ( ! $bt_offers ) {
			$bt_offers_id = wp_insert_post(
				array(
					'post_title'   => __( 'تخفیف‌های ویژه', 'bagheri-tools' ),
					'post_name'    => 'offers',
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_content' => '<h2>' . __( 'همه محصولات تخفیف‌دار در یک صفحه', 'bagheri-tools' ) . '</h2>' . "\n\n" . $bt_offers_body,
				)
			);

			if ( ! is_wp_error( $bt_offers_id ) ) {
				$fixed['offers'] = 1;
				$bt_offers       = get_post( $bt_offers_id );
			}
		} elseif ( 'publish' !== $bt_offers->post_status || false === strpos( (string) $bt_offers->post_content, 'bt_sale_products' ) ) {
			wp_update_post(
				array(
					'ID'           => $bt_offers->ID,
					'post_status'  => 'publish',
					'post_content' => (string) $bt_offers->post_content . "\n\n" . $bt_offers_body,
				)
			);

			$fixed['offers'] = 1;
			$bt_offers       = get_post( $bt_offers->ID );
		}

		if ( $bt_offers instanceof WP_Post ) {
			bt_store_ensure_menu_item( $bt_offers->ID );
		}

		/* The shop page must be the one WooCommerce itself believes in. */
		$shop_id = (int) get_option( 'woocommerce_shop_page_id' );

		if ( $shop_id && get_post( $shop_id ) && function_exists( 'wc_get_page_id' ) ) {
			if ( (int) wc_get_page_id( 'shop' ) !== $shop_id ) {
				update_option( 'woocommerce_shop_page_id', $shop_id );
			}
		}
	}

	/* Front page + blog page. */
	$front_id = (int) get_option( 'page_on_front' );
	$front    = $front_id ? get_post( $front_id ) : null;

	if ( ! $front || 'publish' !== $front->post_status || 'page' !== get_option( 'show_on_front' ) ) {
		if ( function_exists( 'bt_demo_set_front_page' ) ) {
			bt_demo_set_front_page();
			$fixed['front']++;
		}
	}

	/* Home sections: when every single one is off the front page renders as an
	   empty white strip (this is what a "broken home page" almost always is).
	   We restore them only in that case, never overriding a deliberate choice
	   to hide one section. */
	$options  = get_option( BT_OPTION, array() );
	$options  = is_array( $options ) ? $options : array();
	$defaults = bt_defaults();
	$flags    = array();
	$off      = 0;

	foreach ( array_keys( $defaults ) as $key ) {
		if ( 0 !== strpos( $key, 'enable_' ) ) {
			continue;
		}

		$flags[] = $key;

		if ( empty( $options[ $key ] ) ) {
			$off++;
		}
	}

	if ( $flags && $off === count( $flags ) ) {
		foreach ( $flags as $key ) {
			$options[ $key ] = 1;
		}

		update_option( BT_OPTION, $options );
		$fixed['sections'] = $off;
	}

	/* A plain permalink structure breaks /shop/ and every category URL. */
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		$fixed['permalink']++;
	}

	if ( function_exists( 'wc_delete_product_transients' ) ) {
		wc_delete_product_transients();
	}

	flush_rewrite_rules( false );
	delete_transient( 'bt_store_health_checked' );

	return $fixed;
}

/**
 * Keep the store healthy without asking: run the repair once an hour when a
 * check fails (page deleted, front page lost, permalinks reset, …).
 *
 * @return void
 */
function bt_store_self_heal() {
	if ( ! is_admin() || wp_doing_ajax() || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( get_transient( 'bt_store_health_checked' ) ) {
		return;
	}

	set_transient( 'bt_store_health_checked', 1, HOUR_IN_SECONDS );

	if ( bt_store_ok() ) {
		return;
	}

	bt_store_repair();
}
add_action( 'admin_init', 'bt_store_self_heal', 30 );

/**
 * Button handler: «تعمیر فروشگاه».
 *
 * @return void
 */
function bt_store_handle_repair() {
	bt_verify_admin_request( 'bt_repair_store' );

	$fixed = bt_store_repair();

	/* Finish an incomplete catalogue in the same click. */
	if ( function_exists( 'bt_demo_product_total' ) && bt_demo_product_total() < 100 ) {
		wp_safe_redirect( admin_url( 'admin-post.php?action=bt_install_demo' ) );
		exit;
	}

	update_option( 'bt_store_last_repair', array_merge( $fixed, array( 'time' => time() ) ), false );

	bt_redirect_settings( 'tools', 'store-repaired' );
}
add_action( 'admin_post_bt_repair_store', 'bt_store_handle_repair' );

/**
 * Make sure the primary menu links to the discounts page (once).
 *
 * @param int $page_id Page to link to.
 * @return void
 */
function bt_store_ensure_menu_item( $page_id ) {
	$bt_locations = (array) get_theme_mod( 'nav_menu_locations', array() );
	$bt_menu_id   = isset( $bt_locations['primary'] ) ? (int) $bt_locations['primary'] : 0;

	if ( ! $bt_menu_id ) {
		$bt_menu = wp_get_nav_menu_object( 'منوی اصلی' );

		if ( ! $bt_menu ) {
			return;
		}

		$bt_menu_id = (int) $bt_menu->term_id;
	}

	foreach ( (array) wp_get_nav_menu_items( $bt_menu_id ) as $bt_item ) {
		if ( (int) $bt_item->object_id === (int) $page_id ) {
			return;
		}
	}

	wp_update_nav_menu_item(
		$bt_menu_id,
		0,
		array(
			'menu-item-title'     => get_the_title( $page_id ),
			'menu-item-object'    => 'page',
			'menu-item-object-id' => (int) $page_id,
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
		)
	);
}
