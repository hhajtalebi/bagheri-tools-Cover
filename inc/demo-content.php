<?php
/**
 * One-click setup helpers (categories, pages, menu) and options reset.
 *
 * Nothing here is fake shop data: only the structure (categories, pages, menu)
 * is created so the store owner can start adding products.
 *
 * @package Bagheri_Tools
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default product categories: name => slug.
 *
 * @return array
 */
function bt_default_categories() {
	return array(
		'ابزار برقی'          => 'power-tools',
		'ابزار شارژی'         => 'cordless-tools',
		'ابزار دستی'          => 'hand-tools',
		'یراق‌آلات'           => 'hardware',
		'ابزار ساختمانی'      => 'construction',
		'ابزار جوشکاری'       => 'welding',
		'تجهیزات ایمنی'       => 'safety',
		'ابزار اندازه‌گیری'   => 'measuring',
		'پیچ و مهره'          => 'fasteners',
		'لوازم تأسیسات'       => 'plumbing',
		'ابزار باغبانی'       => 'garden',
		'سایر محصولات'        => 'other',
	);
}

/**
 * Create the default product categories.
 *
 * @return void
 */
function bt_tool_create_categories() {
	bt_verify_admin_request( 'bt_create_categories' );

	if ( ! taxonomy_exists( 'product_cat' ) ) {
		bt_redirect_settings( 'tools', 'categories' );
	}

	foreach ( bt_default_categories() as $name => $slug ) {
		if ( get_term_by( 'slug', $slug, 'product_cat' ) ) {
			continue;
		}

		wp_insert_term( $name, 'product_cat', array( 'slug' => $slug ) );
	}

	flush_rewrite_rules( false );
	bt_redirect_settings( 'tools', 'categories' );
}
add_action( 'admin_post_bt_create_categories', 'bt_tool_create_categories' );

/**
 * Pages created by the setup tool: slug => [title, template, content].
 *
 * @return array
 */
function bt_default_pages() {
	$features_about = "[bt_features]\n" .
		"تضمین اصالت کالا | تمام کالاها با ضمانت اصالت عرضه می‌شوند | shield\n" .
		"مشاوره تخصصی | انتخاب ابزار مناسب با راهنمایی کارشناسان | support\n" .
		"ارسال سریع | ارسال به سراسر ایران | truck\n" .
		"ضمانت بازگشت | بازگشت کالا تا ۷ روز | award\n" .
		"[/bt_features]";

	return array(
		'about'          => array(
			'title'    => 'درباره ما',
			'template' => '',
			'content'  => "<h2>ابزار مناسب، کیفیت کار را تغییر می‌دهد</h2>\n" .
				"<p>فروشگاه «ابزار و یراق باقری» با هدف تأمین ابزارآلات حرفه‌ای برای استادکاران، مهندسان، پیمانکاران و علاقه‌مندان به کارهای فنی راه‌اندازی شده است. ما بر این باوریم که ابزار درست، هم کیفیت کار را بالا می‌برد و هم ایمنی را؛ به همین دلیل تنها کالاهایی را عرضه می‌کنیم که اصالت و کیفیت آن‌ها برای ما روشن است.</p>\n" .
				"<h2>چرا فروشگاه ما؟</h2>\n" .
				$features_about . "\n" .
				"<h2>ما را بیشتر بشناسید</h2>\n" .
				"<p>تیم ما سال‌ها در کارگاه و پروژه‌های ساختمانی کار کرده است. همین تجربه باعث می‌شود پیش از خرید، دقیقاً بدانیم کدام ابزار برای چه کاری مناسب است و کدام نیست. اگر مطمئن نیستید کدام مدل را انتخاب کنید، تلفن را بردارید؛ مشاوره خرید ابزار، بخشی از کار ما است.</p>\n" .
				"<ul>\n<li>تأمین ابزارآلات برقی، شارژی، دستی و تجهیزات ایمنی</li>\n<li>همکاری با برندهای معتبر داخلی و خارجی</li>\n<li>ارسال به سراسر ایران با بسته‌بندی ایمن</li>\n<li>پشتیبانی پس از فروش و پیگیری سفارش‌ها</li>\n</ul>\n" .
				"<p>آدرس: تهران، خیابان نمونه، پلاک ۰ — تلفن: ۰۲۱-۰۰۰۰۰۰۰</p>",
		),
		'contact'        => array(
			'title'    => 'تماس با ما',
			'template' => 'page-templates/contact.php',
			'content'  => "<h2>در خدمت شماییم</h2>\n" .
				"<p>برای مشاوره خرید، پیگیری سفارش یا هر پرسش دیگری از فرم زیر استفاده کنید یا با شماره‌های تماس در ارتباط باشید. پیام‌های شما در ساعات کاری حداکثر تا یک روز کاری پاسخ داده می‌شود.</p>\n\n" .
				"[bt_contact_form]",
		),
		'faq'            => array(
			'title'    => 'سوالات متداول',
			'template' => 'page-templates/faq.php',
			'content'  => "<h2>پاسخ پرسش‌های رایج مشتریان</h2>\n" .
				"<p>اگر پاسخ پرسش خود را پیدا نکردید، از صفحه تماس با ما برای ما پیام بگذارید.</p>\n\n" .
				"[bt_faq_list]\n" .
				"آیا کالاها اصل هستند؟ | بله، تمام کالاها با ضمانت اصالت عرضه می‌شوند و در صورت مغایرت، امکان بازگشت کالا وجود دارد.\n" .
				"چطور سفارش خود را پیگیری کنم؟ | از طریق صفحه «پیگیری سفارش» با وارد کردن شماره سفارش و ایمیل، وضعیت سفارش را مشاهده کنید.\n" .
				"هزینه ارسال چقدر است؟ | هزینه ارسال بر اساس وزن و مقصد در صفحه تسویه حساب محاسبه و نمایش داده می‌شود.\n" .
				"امکان مرجوعی کالا وجود دارد؟ | بله، تا ۷ روز پس از دریافت، در صورت سالم بودن بسته‌بندی و کالا، امکان مرجوعی وجود دارد.\n" .
				"آیا امکان خرید عمده وجود دارد؟ | بله، برای خرید عمده و صدور پیش‌فاکتور با شماره تماس فروشگاه در ارتباط باشید.\n" .
				"آیا امکان پرداخت در محل وجود دارد؟ | بله، برای سفارش‌های در محدوده ارسال، پرداخت نقدی هنگام تحویل کالا فعال است.\n" .
				"[/bt_faq_list]",
		),
		'terms'          => array(
			'title'    => 'قوانین و مقررات',
			'template' => '',
			'content'  => "<p>استفاده از این فروشگاه به معنی پذیرش قوانین زیر است:</p>\n" .
				"<ol>\n<li>اطلاعات ثبت‌شده توسط کاربر باید صحیح و کامل باشد؛ سفارش‌هایی که اطلاعات آن‌ها ناقص باشد پردازش نمی‌شوند.</li>\n<li>قیمت‌ها و موجودی کالاها ممکن است بدون اطلاع قبلی تغییر کند؛ قیمت قطعی، مبلغ نمایش‌داده‌شده در لحظه ثبت سفارش است.</li>\n<li>ثبت سفارش به معنی نهایی شدن خرید پس از تأیید پرداخت است.</li>\n<li>تصاویر محصولات ممکن است با کالای واقعی تفاوت جزئی داشته باشند.</li>\n<li>هرگونه سوءاستفاده از سایت، انتشار محتوا یا تلاش برای دسترسی غیرمجاز پیگرد قانونی دارد.</li>\n<li>برای حل اختلاف، ابتدا از طریق راه‌های ارتباطی با پشتیبانی در تماس باشید.</li>\n</ol>\n" .
				"<h2>حریم خصوصی</h2>\n<p>اطلاعات شخصی مشتریان فقط برای پردازش سفارش و ارتباط با آن‌ها استفاده می‌شود و در اختیار شخص ثالث قرار نمی‌گیرد.</p>",
		),
		'shipping'       => array(
			'title'    => 'شرایط ارسال کالا',
			'template' => '',
			'content'  => "<h2>ارسال به سراسر ایران</h2>\n" .
				"<p>سفارش‌های ثبت‌شده تا ساعت ۱۴ در همان روز کاری پردازش و تحویل پست یا باربری می‌شوند.</p>\n" .
				"<h2>زمان تحویل</h2>\n<ul>\n<li>تهران: ۱ تا ۲ روز کاری</li>\n<li>مراکز استان‌ها: ۲ تا ۳ روز کاری</li>\n<li>شهرهای دیگر: ۲ تا ۴ روز کاری</li>\n</ul>\n" .
				"<h2>هزینه ارسال</h2>\n" .
				"<p>هزینه ارسال بر اساس وزن، ابعاد و مقصد بسته محاسبه می‌شود و پیش از پرداخت در صفحه تسویه حساب نمایش داده می‌شود. برای سفارش‌های بالای مبلغ مشخص، ارسال در محدوده شهر تهران رایگان است.</p>\n" .
				"<h2>بسته‌بندی</h2>\n<p>کالاهای شکستنی و ابزارهای شارژی با بسته‌بندی چندلایه و فوم ارسال می‌شوند تا در مسیر آسیب نبینند.</p>",
		),
		'returns'        => array(
			'title'    => 'شرایط مرجوعی کالا',
			'template' => '',
			'content'  => "<h2>بازگشت کالا تا ۷ روز</h2>\n" .
				"<p>اگر کالای خریداری‌شده با سفارش شما مطابقت ندارد یا ایرادی دارد، می‌توانید آن را مرجوع کنید.</p>\n" .
				"<h2>شرایط پذیرش مرجوعی</h2>\n<ul>\n<li>حداکثر تا ۷ روز پس از دریافت کالا</li>\n<li>کالا و بسته‌بندی سالم و بدون استفاده باشد</li>\n<li>لوازم جانبی و فاکتور خرید همراه کالا باشد</li>\n</ul>\n" .
				"<h2>مراحل مرجوعی</h2>\n<ol>\n<li>با پشتیبانی تماس بگیرید و شماره سفارش را اعلام کنید.</li>\n<li>کالا را با بسته‌بندی مناسب تحویل پست کنید.</li>\n<li>پس از بررسی کالا، مبلغ به حساب شما بازگردانده یا کالا تعویض می‌شود.</li>\n</ol>\n" .
				"<p>هزینه ارسال مرجوعی در صورت ایراد کالا بر عهده فروشگاه است.</p>",
		),
		'offers'         => array(
			'title'    => 'تخفیف‌های ویژه',
			'template' => '',
			'content'  => "<h2>همه محصولات تخفیف‌دار در یک صفحه</h2>\n" .
				"<p>هر کالایی که در فروشگاه تخفیف خورده است، به‌صورت خودکار در این صفحه فهرست می‌شود؛ نیازی به افزودن دستی محصول نیست.</p>\n\n" .
				"[bt_sale_products per_page=\"12\"]",
		),
		'order-tracking' => array(
			'title'    => 'پیگیری سفارش',
			'template' => '',
			'content'  => "<p>برای مشاهده وضعیت سفارش، شماره سفارش و ایمیل ثبت‌شده را وارد کنید. شماره سفارش در ایمیل تأیید سفارش برای شما ارسال شده است.</p>\n\n" .
				"[woocommerce_order_tracking]",
		),
	);
}

/**
 * Create the essential pages.
 *
 * @return void
 */
function bt_tool_create_pages() {
	bt_verify_admin_request( 'bt_create_pages' );

	foreach ( bt_default_pages() as $slug => $page ) {
		if ( get_page_by_path( $slug ) ) {
			continue;
		}

		$page_id = wp_insert_post(
			array(
				'post_title'     => $page['title'],
				'post_name'      => $slug,
				'post_content'   => $page['content'],
				'post_status'    => 'publish',
				'post_type'      => 'page',
				'comment_status' => 'closed',
			)
		);

		if ( $page_id && ! is_wp_error( $page_id ) && $page['template'] ) {
			update_post_meta( $page_id, '_wp_page_template', $page['template'] );
		}
	}

	/* Blog page. */
	if ( ! get_option( 'page_for_posts' ) ) {
		$blog = get_page_by_path( 'blog' );

		if ( ! $blog ) {
			$blog_id = wp_insert_post(
				array(
					'post_title'  => 'وبلاگ',
					'post_name'   => 'blog',
					'post_status' => 'publish',
					'post_type'   => 'page',
					'post_content' => 'آخرین مقالات آموزشی، راهنمای خرید و نکات کاربردی ابزارآلات.',
				)
			);
		} else {
			$blog_id = $blog->ID;
		}

		if ( ! is_wp_error( $blog_id ) && $blog_id ) {
			update_option( 'page_for_posts', (int) $blog_id );
		}
	}

	flush_rewrite_rules( false );
	bt_redirect_settings( 'tools', 'pages' );
}
add_action( 'admin_post_bt_create_pages', 'bt_tool_create_pages' );

/**
 * Build the main menu from product categories.
 *
 * @return void
 */
function bt_tool_create_menu() {
	bt_verify_admin_request( 'bt_create_menu' );

	$menu_name = 'منوی اصلی باقری';
	$menu      = wp_get_nav_menu_object( $menu_name );

	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $menu_name );
	} else {
		$menu_id = $menu->term_id;
	}

	if ( is_wp_error( $menu_id ) ) {
		bt_redirect_settings( 'tools', 'menu' );
	}

	$existing = wp_get_nav_menu_items( $menu_id );
	if ( $existing && count( $existing ) > 0 ) {
		bt_redirect_settings( 'tools', 'menu' );
	}

	if ( taxonomy_exists( 'product_cat' ) ) {
		foreach ( bt_default_categories() as $name => $slug ) {
			$term = get_term_by( 'slug', $slug, 'product_cat' );

			if ( ! $term ) {
				continue;
			}

			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => $term->name,
					'menu-item-object'    => 'product_cat',
					'menu-item-object-id' => $term->term_id,
					'menu-item-type'      => 'taxonomy',
					'menu-item-status'    => 'publish',
				)
			);
		}
	}

	$locations            = (array) get_theme_mod( 'nav_menu_locations', array() );
	$locations['primary'] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );

	bt_redirect_settings( 'tools', 'menu' );
}
add_action( 'admin_post_bt_create_menu', 'bt_tool_create_menu' );

/**
 * Reset the theme options to defaults.
 *
 * @return void
 */
function bt_tool_reset_options() {
	bt_verify_admin_request( 'bt_reset_options' );

	delete_option( BT_OPTION );

	bt_redirect_settings( 'tools', 'reset' );
}
add_action( 'admin_post_bt_reset_options', 'bt_tool_reset_options' );
