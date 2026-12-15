<?php
/**
 * Theme options: defaults, getters, Settings API registration and admin screen.
 *
 * @package Bagheri_Tools
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default option values.
 *
 * @return array
 */
function bt_defaults() {
	$defaults = array(
		/* --- General --- */
		'primary_color'       => '#16202c',
		'accent_color'        => '#f97316',
		'phone'               => '021-00000000',
		'mobile'              => '0912-0000000',
		'email'               => '',
		'address'             => 'تهران، خیابان نمونه، پلاک ۰ — (این آدرس نمونه است و باید از پنل تنظیمات پوسته تغییر کند.)',
		'work_hours'          => 'شنبه تا پنجشنبه، ۹:۰۰ تا ۱۸:۰۰',
		'topbar_note'         => 'ارسال سفارش‌ها به سراسر ایران',
		'topbar_notice'       => 'تخفیف ویژه ابزارآلات شارژی — تا پایان ماه',
		'topbar_notice_link'  => '',
		'enable_topbar'       => 1,
		'header_search_note'  => 'جست‌وجو در بیش از ۱۲ دسته‌بندی ابزار و یراق',
		'search_suggestions'  => 6,
		'sticky_header'       => 1,
		'persian_price_digits' => 1,
		'jalali_dates'         => 1,

		/* --- Social --- */
		'social_instagram'    => '',
		'social_telegram'     => '',
		'social_whatsapp'     => '',
		'social_youtube'      => '',
		'social_aparat'       => '',

		/* --- Home sections --- */
		'enable_slider'       => 1,
		'enable_categories'   => 1,
		'enable_bestsellers'  => 1,
		'enable_new'          => 1,
		'enable_special'      => 1,
		'enable_banners'      => 1,
		'enable_brands'       => 1,
		'enable_features'     => 1,
		'enable_posts'        => 1,

		'count_bestsellers'   => 10,
		'count_new'           => 10,
		'count_special'       => 8,
		'count_categories'    => 0,
		'count_posts'         => 3,
		'count_brands'        => 0,
		'home_categories'     => '',

		/* --- Shop --- */
		'shop_columns'        => 5,
		'products_per_page'   => 10,
		'show_shop_filters'   => 1,

		/* --- Slider (3 slides) --- */
		'slider'              => array(
			array(
				'image'    => BT_URI . 'assets/images/slide-1.jpg',
				'title'    => 'ابزار حرفه‌ای برای حرفه‌ای‌ها',
				'subtitle' => 'مجموعه‌ای از ابزارآلات صنعتی و شارژی از برندهای معتبر، با ضمانت اصالت کالا.',
				'btn_text' => 'مشاهده محصولات',
				'btn_link' => '',
			),
			array(
				'image'    => BT_URI . 'assets/images/slide-2.jpg',
				'title'    => 'هر آنچه کارگاه شما نیاز دارد',
				'subtitle' => 'از ابزار دستی و برقی تا تجهیزات ایمنی و لوازم تأسیسات؛ همه در یک فروشگاه.',
				'btn_text' => 'ورود به فروشگاه',
				'btn_link' => '',
			),
			array(
				'image'    => BT_URI . 'assets/images/slide-1.jpg',
				'title'    => 'مشاوره تخصصی خرید ابزار',
				'subtitle' => 'پیش از خرید، با کارشناسان ما گفت‌وگو کنید و ابزار مناسب کار خود را انتخاب کنید.',
				'btn_text' => 'تماس با کارشناسان',
				'btn_link' => '',
			),
		),

		/* --- Promo banners (2) --- */
		'banners'             => array(
			array(
				'image'    => BT_URI . 'assets/images/banner-1.jpg',
				'title'    => 'ابزار شارژی و برقی',
				'subtitle' => 'دریل، فرز، پیچ‌گوشتی شارژی و…',
				'btn_text' => 'مشاهده دسته‌بندی',
				'btn_link' => '',
				'label'    => 'پیشنهاد نمایشی',
			),
			array(
				'image'    => BT_URI . 'assets/images/banner-2.jpg',
				'title'    => 'ابزار دستی و یراق‌آلات',
				'subtitle' => 'آچار، پیچ‌گوشتی، انبردست و…',
				'btn_text' => 'مشاهده دسته‌بندی',
				'btn_link' => '',
				'label'    => 'پیشنهاد نمایشی',
			),
		),

		/* --- Brands (one per line: name | image URL | link) --- */
		'brands'              => "Bosch | | \nMakita | | \nDeWalt | | \nRonix | | \nتوسن | | \nآروا | | ",

		/* --- Special offers --- */
		'special_deadline'    => '',
		'special_title'       => 'پیشنهادهای ویژه ابزار و یراق',
		'special_subtitle'    => 'محصولات تخفیف‌دار با موجودی محدود',

		/* --- Footer --- */
		'footer_about'        => 'فروشگاه ابزار و یراق باقری، تأمین‌کننده ابزارآلات صنعتی، ساختمانی، دستی و برقی برای استادکاران، مهندسان، پیمانکاران و مصرف‌کنندگان است. هدف ما ارائه ابزار اصل با قیمت منصفانه و مشاوره تخصصی است.',
		'footer_copyright'    => 'تمام حقوق مادی و معنوی این سایت متعلق به فروشگاه ابزار و یراق باقری است.',
		'footer_show_payments'=> 1,
		'footer_enamad_img'   => '',
		'footer_enamad_link'  => '',
		'footer_links_title'  => 'لینک‌های کاربردی',
		'footer_cats_title'   => 'دسته‌بندی محصولات',
		'footer_contact_title'=> 'راه‌های ارتباطی',
	);

	/**
	 * Filter the theme default options.
	 *
	 * @param array $defaults Defaults.
	 */
	return apply_filters( 'bt_default_options', $defaults );
}

/**
 * Get all theme options merged with defaults.
 *
 * @return array
 */
function bt_options() {
	static $options = null;

	if ( null !== $options ) {
		return $options;
	}

	$saved   = get_option( BT_OPTION, array() );
	$saved   = is_array( $saved ) ? $saved : array();
	$options = wp_parse_args( $saved, bt_defaults() );

	// Nested structures need a deeper merge so newly added fields do not break.
	$defaults = bt_defaults();
	foreach ( array( 'slider', 'banners' ) as $group ) {
		$merged = array();
		$count  = count( $defaults[ $group ] );
		for ( $i = 0; $i < $count; $i++ ) {
			$saved_item = isset( $options[ $group ][ $i ] ) && is_array( $options[ $group ][ $i ] ) ? $options[ $group ][ $i ] : array();
			$merged[ $i ] = wp_parse_args( $saved_item, $defaults[ $group ][ $i ] );

			/* A slide or banner whose fields are all blank (a settings screen
			   saved before any image was picked, or a wiped option) used to
			   render as an empty grey block at the top of the home page. Fall
			   back to the shipped demo slide instead of showing nothing. */
			$has_content = false;

			foreach ( array( 'image', 'title', 'subtitle', 'btn_text' ) as $field ) {
				if ( isset( $merged[ $i ][ $field ] ) && '' !== trim( (string) $merged[ $i ][ $field ] ) ) {
					$has_content = true;
					break;
				}
			}

			if ( ! $has_content ) {
				$merged[ $i ] = $defaults[ $group ][ $i ];
			}
		}
		$options[ $group ] = $merged;
	}

	return $options;
}

/**
 * One-time upgrade of the stored options for version 1.4.0.
 *
 * Sites that were configured with the old four-product layout (4 per page,
 * 4 items per home section) keep those numbers in the database, so a theme
 * update alone never shows more products. This raises the values once per
 * version, and only upwards.
 *
 * @return void
 */
function bt_maybe_upgrade_options() {
	$stored = (string) get_option( 'bt_options_version', '0' );

	if ( version_compare( $stored, '1.5.1', '>=' ) ) {
		return;
	}

	$options = get_option( BT_OPTION, array() );
	$options = is_array( $options ) ? $options : array();

	$minimums = array(
		'products_per_page' => 10,
		'shop_columns'      => 5,
		'count_bestsellers' => 10,
		'count_new'         => 10,
		'count_special'     => 8,
	);

	/* 1.5.0: the category rail shows every category (0 = all) and the brand
	   strip too, so a site stuck on "4 categories" gets the full row. */
	foreach ( array( 'count_categories', 'count_brands' ) as $bt_key ) {
		if ( isset( $options[ $bt_key ] ) && (int) $options[ $bt_key ] < 8 ) {
			$options[ $bt_key ] = 0;
		}
	}

	foreach ( $minimums as $key => $min ) {
		if ( ! isset( $options[ $key ] ) || (int) $options[ $key ] < $min ) {
			$options[ $key ] = $min;
		}
	}

	update_option( BT_OPTION, $options );
	/* 1.5.1: remove WordPress' default Recent Posts / Recent Comments
	   widgets from the sidebars (replaced by the theme panels). */
	if ( function_exists( 'bt_maybe_clean_sidebar_widgets' ) ) {
		bt_maybe_clean_sidebar_widgets();
	}

	update_option( 'bt_options_version', '1.5.1', false );
}
add_action( 'admin_init', 'bt_maybe_upgrade_options', 4 );

/**
 * Get a single option value.
 *
 * @param string $key     Option key.
 * @param mixed  $default Fallback value.
 * @return mixed
 */
function bt_opt( $key, $default = '' ) {
	$options = bt_options();

	if ( array_key_exists( $key, $options ) ) {
		return $options[ $key ];
	}

	return $default;
}

/**
 * Field definitions used by the settings screen and the sanitizer.
 *
 * @return array
 */
function bt_option_fields() {
	$fields = array();

	$fields['general'] = array(
		array(
			'path'  => array( 'primary_color' ),
			'type'  => 'color',
			'label' => 'رنگ اصلی سایت',
			'desc'  => 'پیشنهاد: سرمه‌ای تیره یا ذغالی.',
		),
		array(
			'path'  => array( 'accent_color' ),
			'type'  => 'color',
			'label' => 'رنگ مکمل / تأکیدی',
			'desc'  => 'برای دکمه خرید و اقدامات مهم (پیشنهاد: نارنجی صنعتی).',
		),
		array(
			'path'  => array( 'phone' ),
			'type'  => 'tel',
			'label' => 'شماره تماس فروشگاه',
		),
		array(
			'path'  => array( 'mobile' ),
			'type'  => 'tel',
			'label' => 'شماره موبایل / پشتیبانی',
		),
		array(
			'path'  => array( 'email' ),
			'type'  => 'email',
			'label' => 'ایمیل فروشگاه',
		),
		array(
			'path'  => array( 'address' ),
			'type'  => 'textarea',
			'label' => 'آدرس فروشگاه',
		),
		array(
			'path'  => array( 'work_hours' ),
			'type'  => 'text',
			'label' => 'ساعات کاری',
		),
		array(
			'path'  => array( 'topbar_note' ),
			'type'  => 'text',
			'label' => 'پیام ارسال سفارش (نوار بالایی)',
		),
		array(
			'path'  => array( 'topbar_notice' ),
			'type'  => 'text',
			'label' => 'متن اطلاع‌رسانی تخفیف‌ها',
		),
		array(
			'path'  => array( 'topbar_notice_link' ),
			'type'  => 'url',
			'label' => 'لینک اطلاع‌رسانی',
			'desc'  => 'مثلاً لینک صفحه پیشنهادهای ویژه.',
		),
		array(
			'path'  => array( 'enable_topbar' ),
			'type'  => 'checkbox',
			'label' => 'نمایش نوار بالایی',
		),
		array(
			'path'  => array( 'header_search_note' ),
			'type'  => 'text',
			'label' => 'متن راهنمای زیر کادر جست‌وجو',
		),
		array(
			'path'  => array( 'search_suggestions' ),
			'type'  => 'number',
			'label' => 'تعداد نتایج جست‌وجوی زنده',
			'min'   => 3,
			'max'   => 12,
		),
		array(
			'path'  => array( 'sticky_header' ),
			'type'  => 'checkbox',
			'label' => 'هدر چسبان هنگام اسکرول',
		),
		array(
			'path'  => array( 'persian_price_digits' ),
			'type'  => 'checkbox',
			'label' => 'نمایش اعداد قیمت با ارقام فارسی',
			'desc'  => 'برای غیرفعال‌سازی (نمایش ارقام لاتین) این گزینه را بردارید.',
		),
		array(
			'path'  => array( 'jalali_dates' ),
			'type'  => 'checkbox',
			'label' => 'نمایش تاریخ‌ها به تقویم شمسی',
			'desc'  => 'تاریخ نوشته‌ها، دیدگاه‌ها و سفارش‌های ووکامرس به تقویم جلالی تبدیل می‌شود.',
		),
		array(
			'path'  => array( 'social_instagram' ),
			'type'  => 'url',
			'label' => 'اینستاگرام',
		),
		array(
			'path'  => array( 'social_telegram' ),
			'type'  => 'url',
			'label' => 'تلگرام',
		),
		array(
			'path'  => array( 'social_whatsapp' ),
			'type'  => 'url',
			'label' => 'واتساپ',
		),
		array(
			'path'  => array( 'social_youtube' ),
			'type'  => 'url',
			'label' => 'یوتیوب',
		),
		array(
			'path'  => array( 'social_aparat' ),
			'type'  => 'url',
			'label' => 'آپارات',
		),
	);

	$fields['home'] = array(
		array( 'path' => array( 'enable_slider' ), 'type' => 'checkbox', 'label' => 'نمایش اسلایدر اصلی' ),
		array( 'path' => array( 'enable_categories' ), 'type' => 'checkbox', 'label' => 'نمایش دسته‌بندی‌های محبوب' ),
		array(
			'path'  => array( 'home_categories' ),
			'type'  => 'text',
			'label' => 'دسته‌بندی‌های بخش «محبوب»',
			'desc'  => 'شناسه یا اسلاگ دسته‌بندی‌ها را با کاما جدا کنید. خالی = دسته‌بندی‌های اصلی فروشگاه به ترتیب تعداد محصول.',
		),
		array( 'path' => array( 'count_categories' ), 'type' => 'number', 'label' => 'تعداد دسته‌بندی‌ها', 'min' => 0, 'max' => 30, 'desc' => '۰ = همه دسته‌بندی‌ها در یک ردیف' ),
		array( 'path' => array( 'enable_bestsellers' ), 'type' => 'checkbox', 'label' => 'نمایش محصولات پرفروش' ),
		array( 'path' => array( 'count_bestsellers' ), 'type' => 'number', 'label' => 'تعداد محصولات پرفروش', 'min' => 4, 'max' => 16 ),
		array( 'path' => array( 'enable_new' ), 'type' => 'checkbox', 'label' => 'نمایش جدیدترین محصولات' ),
		array( 'path' => array( 'count_new' ), 'type' => 'number', 'label' => 'تعداد محصولات جدید', 'min' => 4, 'max' => 16 ),
		array( 'path' => array( 'enable_special' ), 'type' => 'checkbox', 'label' => 'نمایش پیشنهادهای ویژه' ),
		array( 'path' => array( 'count_special' ), 'type' => 'number', 'label' => 'تعداد محصولات پیشنهاد ویژه', 'min' => 2, 'max' => 12 ),
		array( 'path' => array( 'special_title' ), 'type' => 'text', 'label' => 'عنوان بخش پیشنهاد ویژه' ),
		array( 'path' => array( 'special_subtitle' ), 'type' => 'text', 'label' => 'زیرعنوان بخش پیشنهاد ویژه' ),
		array(
			'path'  => array( 'special_deadline' ),
			'type'  => 'date',
			'label' => 'مهلت پیشنهادهای ویژه',
			'desc'  => 'برای شمارش معکوس؛ خالی = بدون شمارش معکوس.',
		),
		array( 'path' => array( 'enable_banners' ), 'type' => 'checkbox', 'label' => 'نمایش بنرهای تبلیغاتی' ),
		array( 'path' => array( 'enable_brands' ), 'type' => 'checkbox', 'label' => 'نمایش برندهای معتبر' ),
		array( 'path' => array( 'enable_features' ), 'type' => 'checkbox', 'label' => 'نمایش مزیت‌های فروشگاه' ),
		array( 'path' => array( 'enable_posts' ), 'type' => 'checkbox', 'label' => 'نمایش مقالات آموزشی' ),
		array( 'path' => array( 'count_posts' ), 'type' => 'number', 'label' => 'تعداد مقالات', 'min' => 3, 'max' => 9 ),
	);

	foreach ( bt_defaults()['slider'] as $i => $slide ) {
		$n = $i + 1;
		$fields['slider'][] = array( 'path' => array( 'slider', $i, 'image' ), 'type' => 'image', 'label' => sprintf( 'اسلاید %d — تصویر', $n ), 'desc' => 'پیشنهاد: ۱۹۲۰×۶۸۰ پیکسل' );
		$fields['slider'][] = array( 'path' => array( 'slider', $i, 'title' ), 'type' => 'text', 'label' => sprintf( 'اسلاید %d — عنوان', $n ) );
		$fields['slider'][] = array( 'path' => array( 'slider', $i, 'subtitle' ), 'type' => 'textarea', 'label' => sprintf( 'اسلاید %d — توضیح', $n ) );
		$fields['slider'][] = array( 'path' => array( 'slider', $i, 'btn_text' ), 'type' => 'text', 'label' => sprintf( 'اسلاید %d — متن دکمه', $n ) );
		$fields['slider'][] = array( 'path' => array( 'slider', $i, 'btn_link' ), 'type' => 'url', 'label' => sprintf( 'اسلاید %d — لینک دکمه', $n ), 'desc' => 'خالی = صفحه فروشگاه' );
	}

	foreach ( bt_defaults()['banners'] as $i => $banner ) {
		$n = $i + 1;
		$fields['banners'][] = array( 'path' => array( 'banners', $i, 'image' ), 'type' => 'image', 'label' => sprintf( 'بنر %d — تصویر', $n ), 'desc' => 'پیشنهاد: ۹۰۰×۶۰۰ پیکسل' );
		$fields['banners'][] = array( 'path' => array( 'banners', $i, 'label' ), 'type' => 'text', 'label' => sprintf( 'بنر %d — برچسب کوچک', $n ) );
		$fields['banners'][] = array( 'path' => array( 'banners', $i, 'title' ), 'type' => 'text', 'label' => sprintf( 'بنر %d — عنوان', $n ) );
		$fields['banners'][] = array( 'path' => array( 'banners', $i, 'subtitle' ), 'type' => 'text', 'label' => sprintf( 'بنر %d — زیرعنوان', $n ) );
		$fields['banners'][] = array( 'path' => array( 'banners', $i, 'btn_text' ), 'type' => 'text', 'label' => sprintf( 'بنر %d — متن دکمه', $n ) );
		$fields['banners'][] = array( 'path' => array( 'banners', $i, 'btn_link' ), 'type' => 'url', 'label' => sprintf( 'بنر %d — لینک', $n ) );
	}

	$fields['brands'] = array(
		array(
			'path'  => array( 'brands' ),
			'type'  => 'textarea',
			'rows'  => 8,
			'label' => 'فهرست برندها',
			'desc'  => 'هر برند در یک خط با ساختار: نام | آدرس تصویر | لینک. نمونه: Bosch | https://site.com/bosch.png | https://site.com/brand/bosch — اگر تصویر خالی باشد، نام برند به‌صورت متنی نمایش داده می‌شود.',
		),
		array( 'path' => array( 'count_brands' ), 'type' => 'number', 'label' => 'حداکثر تعداد برند نمایشی', 'min' => 4, 'max' => 24 ),
	);

	$fields['footer'] = array(
		array( 'path' => array( 'footer_about' ), 'type' => 'textarea', 'label' => 'معرفی فروشگاه (فوتر)', 'rows' => 5 ),
		array( 'path' => array( 'footer_cats_title' ), 'type' => 'text', 'label' => 'عنوان ستون دسته‌بندی‌ها' ),
		array( 'path' => array( 'footer_links_title' ), 'type' => 'text', 'label' => 'عنوان ستون لینک‌ها' ),
		array( 'path' => array( 'footer_contact_title' ), 'type' => 'text', 'label' => 'عنوان ستون راه‌های ارتباطی' ),
		array( 'path' => array( 'footer_show_payments' ), 'type' => 'checkbox', 'label' => 'نمایش روش‌های پرداخت و نماد اعتماد' ),
		array( 'path' => array( 'footer_enamad_img' ), 'type' => 'image', 'label' => 'تصویر نماد اعتماد الکترونیکی', 'desc' => 'کد تصویر نماد را از سایت enamad دریافت و اینجا بارگذاری کنید.' ),
		array( 'path' => array( 'footer_enamad_link' ), 'type' => 'url', 'label' => 'لینک نماد اعتماد' ),
		array( 'path' => array( 'footer_copyright' ), 'type' => 'text', 'label' => 'متن کپی‌رایت' ),
	);

	$fields['shop'] = array(
		array(
			'path'    => array( 'shop_columns' ),
			'type'    => 'select',
			'label'   => 'تعداد ستون‌های شبکه محصولات',
			'options' => array( '2' => '۲ ستون', '3' => '۳ ستون', '4' => '۴ ستون' ),
		),
		array( 'path' => array( 'products_per_page' ), 'type' => 'number', 'label' => 'تعداد محصول در هر صفحه', 'min' => 4, 'max' => 48 ),
		array( 'path' => array( 'show_shop_filters' ), 'type' => 'checkbox', 'label' => 'نمایش ستون فیلترها در صفحه فروشگاه' ),
	);

	/**
	 * Filter the theme option field definitions.
	 *
	 * @param array $fields Fields grouped by tab.
	 */
	return apply_filters( 'bt_option_fields', $fields );
}

/**
 * Tab labels.
 *
 * @return array
 */
function bt_option_tabs() {
	return array(
		'general' => 'عمومی و تماس',
		'home'    => 'صفحه اصلی',
		'slider'  => 'اسلایدر',
		'banners' => 'بنرها',
		'brands'  => 'برندها',
		'shop'    => 'فروشگاه',
		'footer'  => 'فوتر',
		'tools'   => 'ابزار راه‌اندازی',
	);
}

/**
 * Register the settings page and option.
 *
 * @return void
 */
function bt_register_settings() {
	register_setting(
		'bt_options_group',
		BT_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'bt_sanitize_options',
			'default'           => bt_defaults(),
			'show_in_rest'      => false,
		)
	);
}
add_action( 'admin_init', 'bt_register_settings' );

/**
 * Add the theme settings page.
 *
 * @return void
 */
function bt_add_settings_page() {
	add_theme_page(
		esc_html__( 'تنظیمات پوسته باقری', 'bagheri-tools' ),
		esc_html__( 'تنظیمات پوسته', 'bagheri-tools' ),
		'manage_options',
		'bagheri-tools',
		'bt_render_settings_page'
	);
}
add_action( 'admin_menu', 'bt_add_settings_page' );

/**
 * Sanitize every option field.
 *
 * @param mixed $input Raw input from the form.
 * @return array
 */
function bt_sanitize_options( $input ) {
	$defaults = bt_defaults();
	$output   = bt_options();

	if ( ! is_array( $input ) ) {
		return $defaults;
	}

	foreach ( bt_option_fields() as $fields ) {
		foreach ( $fields as $field ) {
			$path = $field['path'];
			$raw  = bt_get_by_path( $input, $path );
			$value = bt_sanitize_field( $field, $raw );
			$output = bt_set_by_path( $output, $path, $value );
		}
	}

	return $output;
}

/**
 * Read a nested value from an array by path.
 *
 * @param array $data Data.
 * @param array $path Path.
 * @return mixed|null
 */
function bt_get_by_path( $data, $path ) {
	$ref = $data;
	foreach ( $path as $key ) {
		if ( ! is_array( $ref ) || ! array_key_exists( $key, $ref ) ) {
			return null;
		}
		$ref = $ref[ $key ];
	}
	return $ref;
}

/**
 * Write a nested value into an array by path.
 *
 * @param array $data  Data.
 * @param array $path  Path.
 * @param mixed $value Value.
 * @return array
 */
function bt_set_by_path( $data, $path, $value ) {
	$ref = &$data;
	foreach ( $path as $key ) {
		if ( ! isset( $ref[ $key ] ) || ! is_array( $ref[ $key ] ) ) {
			$ref[ $key ] = array();
		}
		$ref = &$ref[ $key ];
	}
	$ref = $value;
	return $data;
}

/**
 * Sanitize a single field value based on its type.
 *
 * @param array $field Field definition.
 * @param mixed $raw   Raw value.
 * @return mixed
 */
function bt_sanitize_field( $field, $raw ) {
	$type = isset( $field['type'] ) ? $field['type'] : 'text';

	switch ( $type ) {
		case 'checkbox':
			return ( '1' === (string) $raw || 1 === $raw || true === $raw ) ? 1 : 0;

		case 'color':
			$color = sanitize_hex_color( (string) $raw );
			return $color ? $color : '';

		case 'url':
		case 'image':
			$url = trim( (string) $raw );
			if ( '' === $url ) {
				return '';
			}
			$url = esc_url_raw( $url );
			return $url;

		case 'email':
			return sanitize_email( (string) $raw );

		case 'tel':
			return preg_replace( '/[^0-9۰-۹\+\-\s\(\)]/u', '', (string) $raw );

		case 'number':
			$number = (int) $raw;
			if ( isset( $field['min'] ) ) {
				$number = max( (int) $field['min'], $number );
			}
			if ( isset( $field['max'] ) ) {
				$number = min( (int) $field['max'], $number );
			}
			return $number;

		case 'select':
			$options = isset( $field['options'] ) ? array_keys( $field['options'] ) : array();
			return in_array( (string) $raw, array_map( 'strval', $options ), true ) ? (string) $raw : '';

		case 'date':
			return preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) $raw ) ? (string) $raw : '';

		case 'textarea':
			return sanitize_textarea_field( (string) $raw );

		case 'html':
			return wp_kses_post( (string) $raw );

		case 'text':
		default:
			return sanitize_text_field( (string) $raw );
	}
}

/**
 * Render a form field.
 *
 * @param array  $field Field definition.
 * @param string $group Group key used in the input name.
 * @return void
 */
function bt_render_field( $field, $group ) {
	$path   = $field['path'];
	$name   = BT_OPTION . '[' . implode( '][', $path ) . ']';
	$id     = 'bt-' . implode( '-', array_map( 'sanitize_key', $path ) );
	$value  = bt_get_by_path( bt_options(), $path );
	$type   = isset( $field['type'] ) ? $field['type'] : 'text';
	$desc   = isset( $field['desc'] ) ? $field['desc'] : '';
	$attrs  = '';

	if ( 'number' === $type ) {
		if ( isset( $field['min'] ) ) {
			$attrs .= ' min="' . esc_attr( $field['min'] ) . '"';
		}
		if ( isset( $field['max'] ) ) {
			$attrs .= ' max="' . esc_attr( $field['max'] ) . '"';
		}
	}

	echo '<p class="bt-field bt-field--' . esc_attr( $type ) . '">';
	echo '<label for="' . esc_attr( $id ) . '" class="bt-field__label">' . esc_html( $field['label'] ) . '</label>';

	switch ( $type ) {
		case 'checkbox':
			echo '<input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="1" ' . checked( 1, (int) $value, false ) . '>';
			break;

		case 'color':
			echo '<input type="text" class="bt-color" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '" data-default-color="' . esc_attr( $value ) . '">';
			break;

		case 'textarea':
			$rows = isset( $field['rows'] ) ? (int) $field['rows'] : 4;
			echo '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" rows="' . esc_attr( $rows ) . '" class="large-text">' . esc_textarea( $value ) . '</textarea>';
			break;

		case 'select':
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
			foreach ( $field['options'] as $key => $label ) {
				echo '<option value="' . esc_attr( $key ) . '" ' . selected( (string) $key, (string) $value, false ) . '>' . esc_html( $label ) . '</option>';
			}
			echo '</select>';
			break;

		case 'image':
			printf(
				'<span class="bt-image-field"><input type="text" id="%1$s" name="%2$s" value="%3$s" class="bt-image-url regular-text" dir="ltr"><button type="button" class="button bt-image-pick">انتخاب تصویر</button><button type="button" class="button bt-image-clear">حذف</button></span>',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $value )
			);
			if ( ! empty( $value ) ) {
				echo '<span class="bt-image-preview"><img src="' . esc_url( $value ) . '" alt=""></span>';
			}
			break;

		case 'number':
			echo '<input type="number" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '"' . $attrs . ' class="small-text">';
			break;

		case 'date':
			echo '<input type="date" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '" dir="ltr">';
			break;

		default:
			echo '<input type="text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '" class="regular-text">';
			break;
	}

	if ( $desc ) {
		echo '<span class="bt-field__desc">' . wp_kses_post( $desc ) . '</span>';
	}

	echo '</p>';
}

/**
 * Render the settings page.
 *
 * @return void
 */
function bt_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'دسترسی غیرمجاز.', 'bagheri-tools' ) );
	}

	$tabs   = bt_option_tabs();
	$fields = bt_option_fields();
	$active = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only tab switch.

	if ( ! isset( $tabs[ $active ] ) ) {
		$active = 'general';
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- settings-updated flag from core.
	$updated = isset( $_GET['settings-updated'] ) && 'true' === sanitize_text_field( wp_unslash( $_GET['settings-updated'] ) );
	?>
	<div class="wrap bt-admin">
		<h1 class="bt-admin__title">
			<span class="bt-admin__logo" aria-hidden="true">BT</span>
			<?php esc_html_e( 'تنظیمات پوسته ابزار و یراق باقری', 'bagheri-tools' ); ?>
		</h1>

		<?php if ( $updated ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'تنظیمات با موفقیت ذخیره شد.', 'bagheri-tools' ); ?></p></div>
		<?php endif; ?>

		<?php settings_errors(); ?>

		<nav class="nav-tab-wrapper bt-admin__tabs">
			<?php foreach ( $tabs as $slug => $label ) : ?>
				<a href="<?php echo esc_url( admin_url( 'themes.php?page=bagheri-tools&tab=' . $slug ) ); ?>"
					class="nav-tab <?php echo $active === $slug ? 'nav-tab-active' : ''; ?>">
					<?php echo esc_html( $label ); ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<?php if ( 'tools' === $active ) : ?>
			<?php bt_render_tools_tab(); ?>
		<?php else : ?>
			<form method="post" action="options.php" class="bt-admin__form">
				<?php settings_fields( 'bt_options_group' ); ?>

				<div class="bt-admin__panel">
					<?php
					if ( isset( $fields[ $active ] ) ) {
						foreach ( $fields[ $active ] as $field ) {
							bt_render_field( $field, $active );
						}
					}
					?>
				</div>

				<?php submit_button( esc_html__( 'ذخیره تنظیمات', 'bagheri-tools' ) ); ?>
			</form>
		<?php endif; ?>

		<p class="bt-admin__hint">
			<?php
			printf(
				/* translators: 1: link to customizer */
				esc_html__( 'برای بارگذاری لوگو و فاوآیکون از %s استفاده کنید.', 'bagheri-tools' ),
				'<a href="' . esc_url( admin_url( 'customize.php' ) ) . '">' . esc_html__( 'سفارشی‌ساز وردپرس', 'bagheri-tools' ) . '</a>'
			);
			?>
		</p>
	</div>
	<?php
}

/**
 * Tools tab: one-click helpers (categories, pages, menu).
 *
 * @return void
 */
function bt_render_tools_tab() {
	$actions = array(
		'bt_create_categories' => array(
			'title' => 'ساخت دسته‌بندی‌های پیش‌فرض محصولات',
			'desc'  => '۱۲ دسته‌بندی اصلی فروشگاه (ابزار برقی، شارژی، دستی و…) با اسلاگ انگلیسی ساخته می‌شود. دسته‌بندی‌های موجود دوباره ساخته نمی‌شوند.',
		),
		'bt_create_pages'      => array(
			'title' => 'ساخت برگه‌های ضروری سایت',
			'desc'  => 'برگه‌های درباره ما، تماس با ما، سوالات متداول، قوانین، شرایط ارسال، شرایط مرجوعی و پیگیری سفارش ساخته می‌شود.',
		),
		'bt_create_menu'       => array(
			'title' => 'ساخت منوی اصلی از دسته‌بندی‌ها',
			'desc'  => 'یک منو با نام «منوی اصلی باقری» از دسته‌بندی‌های محصولات ساخته و به جایگاه منوی اصلی اختصاص داده می‌شود.',
		),
	);
	$bt_health = function_exists( 'bt_store_health' ) ? bt_store_health() : array();
	$bt_broken = 0;

	foreach ( $bt_health as $bt_check ) {
		if ( empty( $bt_check['ok'] ) ) {
			$bt_broken++;
		}
	}
	?>
	<div class="bt-admin__panel">
		<h2><?php esc_html_e( 'وضعیت نصب و راه‌اندازی', 'bagheri-tools' ); ?></h2>
		<p class="description">
			<?php esc_html_e( 'این جدول همه چیزهایی را که یک فروشگاه کامل لازم دارد بررسی می‌کند: صفحات فروشگاه، سبد خرید، تسویه حساب، حساب کاربری، صفحه اصلی، بخش‌های صفحه اصلی، پیوند یکتا و تعداد محصولات. هر ردیف قرمز را می‌توانید با دکمه «تعمیر و بازسازی» درست کنید.', 'bagheri-tools' ); ?>
		</p>
		<table class="widefat striped" style="max-width:860px;margin:12px 0 16px">
			<tbody>
			<?php foreach ( $bt_health as $bt_key => $bt_check ) : ?>
				<tr>
					<td style="width:220px"><strong><?php echo esc_html( $bt_check['label'] ); ?></strong></td>
					<td>
						<span aria-hidden="true" style="color:<?php echo $bt_check['ok'] ? '#46b450' : '#d63638'; ?>;font-weight:700">
							<?php echo $bt_check['ok'] ? '✔' : '✖'; ?>
						</span>
						<?php echo esc_html( $bt_check['value'] ); ?>
						<?php if ( 'coming_soon' === $bt_key && ! $bt_check['ok'] ) : ?>
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=wc-settings&tab=site-visibility' ) ); ?>" style="margin-inline-start:8px"><?php esc_html_e( 'تنظیمات', 'bagheri-tools' ); ?></a>
						<?php endif; ?>
					</td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-bottom:6px">
			<input type="hidden" name="action" value="bt_repair_store">
			<?php wp_nonce_field( 'bt_repair_store' ); ?>
			<?php submit_button( esc_html__( 'تعمیر و بازسازی فروشگاه', 'bagheri-tools' ), $bt_broken ? 'primary' : 'secondary', 'submit', false ); ?>
			<span class="description" style="margin-inline-start:10px">
				<?php esc_html_e( 'برگه‌های حذف‌شده را بازمی‌سازد، صفحه اصلی و بخش‌های آن را برمی‌گرداند و پیوند یکتا را اصلاح می‌کند. به محصولات و سفارش‌ها دست نمی‌زند.', 'bagheri-tools' ); ?>
			</span>
		</form>
	</div>

		<div class="bt-admin__panel">
		<h2><?php esc_html_e( 'اطلاعات نمونه (دمو)', 'bagheri-tools' ); ?></h2>
		<p class="description">
			<?php esc_html_e( 'با یک کلیک، فروشگاه کامل ساخته می‌شود: ۱۲ دسته‌بندی، ۱۵۰ محصول واقعی و قابل ویرایش با عکس و توضیحات، ۳ مقاله، همه برگه‌ها (درباره ما، تماس، سوالات متداول، قوانین، ارسال، مرجوعی، پیگیری سفارش)، منوها، صفحه اصلی و تنظیمات پایه فروشگاه (تومان، ارسال، پرداخت در محل).', 'bagheri-tools' ); ?>
		</p>

		<?php if ( get_option( 'bt_demo_imported' ) ) : ?>
			<p>
				<span class="dashicons dashicons-yes-alt" style="color:#46b450"></span>
				<?php
				printf(
					/* translators: %s: date */
					esc_html__( 'اطلاعات نمونه در تاریخ %s نصب شده است. اجرای دوباره موارد موجود را تکرار نمی‌کند و فقط موارد ناقص را می‌سازد.', 'bagheri-tools' ),
					esc_html( date_i18n( get_option( 'date_format' ), (int) get_option( 'bt_demo_imported' ) ) )
				);
				?>
			</p>
		<?php endif; ?>

		<div class="bt-tools">
			<div class="bt-tools__card">
				<h3><?php esc_html_e( 'نصب اطلاعات نمونه', 'bagheri-tools' ); ?></h3>
				<p><?php esc_html_e( 'محصولات و مقالات نمونه با عکس‌های آماده ساخته می‌شوند تا ظاهر فروشگاه همانند پیش‌نمایش پوسته باشد. موارد موجود دست‌نخورده می‌مانند.', 'bagheri-tools' ); ?></p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="bt_install_demo">
					<?php wp_nonce_field( 'bt_install_demo' ); ?>
					<?php submit_button( esc_html__( 'نصب اطلاعات نمونه', 'bagheri-tools' ), 'primary', 'submit', false ); ?>
				</form>
			</div>

			<?php if ( get_option( 'bt_demo_import_ids' ) ) : ?>
				<div class="bt-tools__card">
					<h3><?php esc_html_e( 'حذف اطلاعات نمونه', 'bagheri-tools' ); ?></h3>
					<p><?php esc_html_e( 'فقط مواردی که این پوسته ساخته است حذف می‌شوند (محصولات، مقالات، برگه‌های نمونه، عکس‌ها و منوها). مطمئن شوید محصولات واقعی خود را ثبت نکرده‌اید.', 'bagheri-tools' ); ?></p>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('همه اطلاعات نمونه حذف شود؟ این کار قابل بازگشت نیست.');">
						<input type="hidden" name="action" value="bt_remove_demo">
						<?php wp_nonce_field( 'bt_remove_demo' ); ?>
						<?php submit_button( esc_html__( 'حذف اطلاعات نمونه', 'bagheri-tools' ), 'delete', 'submit', false ); ?>
					</form>
				</div>
			<?php endif; ?>
		</div>

		<hr>

		<h2><?php esc_html_e( 'ابزار راه‌اندازی سریع', 'bagheri-tools' ); ?></h2>
		<p class="description">
			<?php esc_html_e( 'با این ابزارها می‌توانید ساختار اولیه فروشگاه را در چند کلیک آماده کنید. هیچ محصول یا داده نمایشی ساخته نمی‌شود؛ فقط ساختار دسته‌بندی و برگه‌ها.', 'bagheri-tools' ); ?>
		</p>

		<?php if ( ! class_exists( 'WooCommerce' ) ) : ?>
			<div class="notice notice-warning inline"><p><?php esc_html_e( 'برای ساخت دسته‌بندی محصولات، افزونه ووکامرس باید فعال باشد.', 'bagheri-tools' ); ?></p></div>
		<?php endif; ?>

		<div class="bt-tools">
			<?php foreach ( $actions as $action => $data ) : ?>
				<div class="bt-tools__card">
					<h3><?php echo esc_html( $data['title'] ); ?></h3>
					<p><?php echo esc_html( $data['desc'] ); ?></p>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="<?php echo esc_attr( $action ); ?>">
						<?php wp_nonce_field( $action ); ?>
						<?php submit_button( esc_html__( 'اجرا', 'bagheri-tools' ), 'secondary', 'submit', false ); ?>
					</form>
				</div>
			<?php endforeach; ?>
		</div>

		<hr>

		<h2><?php esc_html_e( 'بازنشانی تنظیمات', 'bagheri-tools' ); ?></h2>
		<p class="description"><?php esc_html_e( 'تمام تنظیمات پوسته به مقادیر پیش‌فرض بازمی‌گردد. محصولات و برگه‌ها حذف نمی‌شوند.', 'bagheri-tools' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="bt_reset_options">
			<?php wp_nonce_field( 'bt_reset_options' ); ?>
			<?php submit_button( esc_html__( 'بازنشانی به پیش‌فرض', 'bagheri-tools' ), 'delete', 'submit', false ); ?>
		</form>
	</div>
	<?php
}
