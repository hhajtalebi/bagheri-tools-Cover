<?php
/**
 * Demo content installer.
 *
 * Creates everything a fresh install needs to look like the theme demo:
 * product categories, six sample products with photos, three blog posts,
 * all store pages, the navigation menus and the static front page.
 * The store settings (currency, shipping, cash on delivery) are only touched
 * on the very first, automatic run of a brand-new site.
 *
 * @package Bagheri_Tools
 */

defined( 'ABSPATH' ) || exit;

/** Option that stores the import timestamp. */
const BT_DEMO_FLAG = 'bt_demo_imported';

/** Option that stores every post / term / attachment created by the importer. */
const BT_DEMO_IDS = 'bt_demo_import_ids';

/* ==========================================================================
   Demo data
   ========================================================================== */

/**
 * Products created on install.
 *
 * The catalogue itself lives in inc/demo-catalog.php: 150 real, sellable
 * products spread over the twelve store categories. This function only
 * reshapes it into the structure the importer below consumes.
 *
 * @return array
 */
function bt_demo_products() {
	static $cache = null;

	if ( null !== $cache ) {
		return $cache;
	}

	$cache = array();

	foreach ( bt_catalog_products() as $row ) {
		$row['cats']    = array( $row['category'] );
		$row['excerpt'] = bt_catalog_excerpt( $row );
		$row['content'] = bt_catalog_description( $row );
		$row['image']   = bt_catalog_image_base( $row );

		$cache[] = $row;
	}

	return $cache;
}

/**
 * Pick the photo for a catalogue product.
 *
 * Keyword rules first so a «دریل» card always shows a drill, then the
 * category default. ZWNJ is stripped on both sides before comparing.
 *
 * @param array $product Catalogue row.
 * @return string Base name (without .jpg) inside assets/images/demo/.
 */
function bt_catalog_image_base( $product ) {
	/* Leading space so a keyword only matches at a word start: «کاره» must not
	   match the «اره» rule, «متر پارچه‌ای» must still match «متر پارچه». */
	$haystack = ' ' . bt_catalog_normalize( $product['base_name'] . ' ' . $product['name'] );

	$rules = array(
		'پیچ گوشتی شارژی' => 'cordless-tools-2',
		'پرچ کن'          => 'cordless-tools-2',
		'دریل'            => 'cordless-tools-1',
		'باتری'           => 'cordless-tools-1',
		'شارژر'           => 'cordless-tools-1',
		'پیچ گوشتی'       => 'hand-tools-2',
		'فرز'             => 'power-tools-2',
		'پیکور'           => 'power-tools-2',
		'بتن کن'          => 'power-tools-2',
		'دمنده'           => 'power-tools-2',
		'پولیشر'          => 'power-tools-2',
		'میکسر'           => 'power-tools-2',
		'شیارزن'          => 'power-tools-2',
		'اره باغبانی'     => 'garden-1',
		'اره'             => 'power-tools-1',
		'سنگ رومیزی'      => 'power-tools-2',
		'سشوار'           => 'power-tools-2',
		'انبردست'         => 'hand-tools-2',
		'دم باریک'        => 'hand-tools-2',
		'آچار تخت'        => 'hand-tools-2',
		'آچار آلن'        => 'hand-tools-2',
		'چمن زن'          => 'garden-1',
		'قیچی پرچین'      => 'garden-1',
		'آچار بکس'        => 'hand-tools-1',
		'متر لیزری'       => 'measuring-2',
		'کولیس'           => 'measuring-1',
		'میکرومتر'        => 'measuring-1',
		'گونیا'           => 'measuring-1',
		'زاویه سنج'       => 'measuring-1',
		'تراز دیجیتال'    => 'measuring-1',
		'گیج'             => 'measuring-1',
		'متر پارچه'       => 'measuring-1',
		'متر فلزی'        => 'measuring-1',
		'دیواریاب'        => 'measuring-2',
		'کلاه ایمنی'      => 'safety-2',
		'ماسک جوش'        => 'welding-1',
		'ست ۱۰۰ پارچه'    => 'other-1',
		'جعبه ابزار'      => 'other-1',
		'کیف ابزار'       => 'other-1',
		'کارتون ابزار'    => 'other-1',
	);

	foreach ( $rules as $needle => $base ) {
		if ( false !== strpos( $haystack, ' ' . bt_catalog_normalize( $needle ) ) ) {
			return $base;
		}
	}

	return $product['image_base'];
}

/**
 * Strip the zero-width non-joiner and friends so Persian words compare reliably.
 *
 * @param string $text Text.
 * @return string
 */
function bt_catalog_normalize( $text ) {
	/* Drop zero-width joiners and unify Arabic yeh / kaf with the Persian
	   letters, so «پیچ‌گوشتی» and «پیچگوشتی» compare equally. */
	return str_replace(
		array( "\xE2\x80\x8C", "\xE2\x80\x8D", "\xD9\x8A", "\xD9\x83" ),
		array( '', '', "\xDB\x8C", "\xDA\xA9" ),
		$text
	);
}

/**
 * Sample blog posts.
 *
 * @return array
 */
function bt_demo_posts() {
	return array(
		array(
			'title'   => 'راهنمای انتخاب فرز آهنگری مناسب کارگاه',
			'image'   => 'post-1.jpg',
			'excerpt' => 'توان موتور، قطر صفحه و سرعت دور، سه معیار اصلی انتخاب فرز آهنگری است. در این راهنما بررسی می‌کنیم کدام فرز برای کار شما مناسب است.',
			'content' => "<p>فرز آهنگری یکی از پرکاربردترین ابزارهای برقی کارگاه است؛ از برش پروفیل و لوله تا سنگ‌زنی جوش و آماده‌سازی سطح. انتخاب درست این ابزار، هم کیفیت کار و هم ایمنی شما را تعیین می‌کند.</p>\n<h2>۱. قطر صفحه را بر اساس نوع کار انتخاب کنید</h2>\n<p>فرز ۱۱۵ و ۱۲۵ میلی‌متری برای کارهای سبک، برش لوله و تیزکردن مناسب است. برای برش مقاطع ضخیم و سنگ‌زنی طولانی، فرز ۱۸۰ و ۲۳۰ میلی‌متر انتخاب بهتری است؛ چون عمق برش بیشتر و فشار کمتری روی موتور وارد می‌شود.</p>\n<h2>۲. به توان و سرعت دور توجه کنید</h2>\n<p>برای کارهای حرفه‌ای و مداوم، توان بالای ۲۰۰۰ وات و سرعت حدود ۶۵۰۰ تا ۸۵۰۰ دور در دقیقه توصیه می‌شود. موتورهای ضعیف در برش مداوم داغ می‌کنند و عمر کربن و آرمیچر کاهش می‌یابد.</p>\n<h2>۳. ایمنی را جدی بگیرید</h2>\n<p>همیشه از محافظ صفحه، دسته کمکی و عینک ایمنی استفاده کنید. صفحه مناسب جنس کار (آهن، استیل، سنگ یا بتن) انتخاب کنید و پیش از تعویض صفحه، دستگاه را از برق جدا کنید.</p>\n<h2>جمع‌بندی</h2>\n<p>اگر کارگاه شما مصرف مداوم دارد، سرمایه‌گذاری روی فرز ۲۳۰ میلی‌متری با توان بالا اقتصادی‌تر است؛ برای کارهای پراکنده و سبک، مدل‌های ۱۲۵ میلی‌متری کافی و سبک‌تر هستند.</p>",
		),
		array(
			'title'   => 'چطور ابزار دستی خود را نگهداری کنیم؟',
			'image'   => 'post-2.jpg',
			'excerpt' => 'نگهداری صحیح ابزار دستی عمر آن را چند برابر می‌کند. از روغن‌کاری و جلوگیری از زنگ‌زدگی تا تیزکردن و انبارش درست.',
			'content'  => "<p>ابزار دستی خوب، سرمایه‌ای بلندمدت است؛ اما تنها در صورتی که درست نگهداری شود. چند عادت ساده، عمر آچار و انبردست و پیچ‌گوشتی شما را چند برابر می‌کند.</p>\n<h2>پاک‌سازی بعد از هر کار</h2>\n<p>گرد و غبار، روغن و رطوبت دشمن ابزار هستند. پس از هر استفاده، ابزار را با پارچه تمیز پاک کنید و در صورت تماس با آب یا مواد شیمیایی، خشک کنید.</p>\n<h2>جلوگیری از زنگ‌زدگی</h2>\n<p>لایه نازکی از روغن ابزار یا WD-40 روی سطوح فلزی، از زنگ‌زدگی جلوگیری می‌کند — به‌ویژه در کارگاه‌هایی که رطوبت دارند. ابزار را در جعبه یا کیف بسته نگه دارید، نه روی میز کار.</p>\n<h2>تیزکردن و بازبینی</h2>\n<p>لبه انبردست، تیغه قیچی و نوک پیچ‌گوشتی را دوره‌ای بررسی کنید. ابزار کند، فشار بیشتری به دست و به قطعه کار وارد می‌کند و احتمال آسیب بیشتر می‌شود.</p>\n<h2>انبارش درست</h2>\n<p>ابزارها را به‌صورت آویز یا در جعبه‌های طبقه‌بندی‌شده نگه دارید تا لبه‌ها به هم ساییده نشوند. برای ابزار دقیق مثل متر و تراز، جای جداگانه در نظر بگیرید.</p>",
		),
		array(
			'title'   => 'تفاوت پیچ و مهره استاندارد و متریک',
			'image'   => 'post-3.jpg',
			'excerpt' => 'انتخاب پیچ و مهره مناسب، استحکام اتصال را تعیین می‌کند. در این راهنما استاندارد اینچی و متریک را مقایسه می‌کنیم.',
			'content'  => "<p>در بازار ایران، پیچ و مهره هم به صورت متریک (میلی‌متری) و هم اینچی (استاندارد) عرضه می‌شود. شناخت تفاوت این دو، از خرید اشتباه و خرابی اتصال جلوگیری می‌کند.</p>\n<h2>سیستم متریک</h2>\n<p>در سیستم متریک، قطر پیچ با میلی‌متر بیان می‌شود (مثلاً M10 یعنی قطر ۱۰ میلی‌متر) و گام دنده نیز میلی‌متری است. این سیستم در خودروهای اروپایی و آسیایی، صنعت و سازه‌های فلزی رایج است.</p>\n<h2>سیستم اینچی (استاندارد)</h2>\n<p>در سیستم اینچی، قطر به اینچ و تعداد دنده در هر اینچ (TPI) مشخص می‌شود؛ مثلاً ۳/۸-۱۶ یعنی قطر ۳/۸ اینچ با ۱۶ دنده در اینچ. این استاندارد بیشتر در تجهیزات آمریکایی و برخی ماشین‌آلات قدیمی به کار می‌رود.</p>\n<h2>کلاس استحکام را فراموش نکنید</h2>\n<p>روی سر پیچ‌های متریک، عددی مثل ۸.۸ یا ۱۰.۹ حک شده که کلاس استحکام است. برای اتصالات باربر، همیشه کلاس ۸.۸ به بالا انتخاب کنید.</p>\n<h2>یک راه ساده تشخیص</h2>\n<p>با یک شاخص گام دنده (Thread Pitch Gauge) می‌توانید در چند ثانیه گام پیچ را تشخیص دهید؛ روشی مطمئن‌تر از حدس زدن و بستن مهره روی پیچ اشتباه.</p>",
		),
	);
}

/**
 * Short descriptions for the default product categories.
 *
 * @return array
 */
function bt_demo_category_descriptions() {
	return array(
		'power-tools'  => 'دریل، فرز، سنگ، اره برقی و سایر ابزارهای برقی حرفه‌ای برای کارگاه و ساختمان.',
		'cordless-tools' => 'ابزار شارژی با باتری لیتیومی؛ آزادی حرکت بدون سیم برای کار در هر شرایط.',
		'hand-tools'   => 'آچار، پیچ‌گوشتی، انبردست و ست‌های کامل ابزار دستی با کیفیت حرفه‌ای.',
		'hardware'     => 'لولا، قفل، ریل، دستگیره و تمام یراق‌آلات مورد نیاز درب، کابینت و سازه.',
		'construction' => 'ابزار و تجهیزات ساختمانی برای بتن‌ریزی، کاشی‌کاری، گچ‌کاری و نازک‌کاری.',
		'welding'      => 'دستگاه جوش، الکترود، ماسک جوش و لوازم جانبی جوشکاری.',
		'safety'       => 'کلاه ایمنی، عینک، دستکش، ماسک و تجهیزات حفاظت فردی مطابق استاندارد.',
		'measuring'    => 'متر، تراز، متر لیزری و ابزارهای اندازه‌گیری دقیق.',
		'fasteners'    => 'پیچ، مهره، واشر و اتصالات استاندارد و متریک در سایزهای مختلف.',
		'plumbing'     => 'آچار لوله‌گیر، پرس، شیر و لوازم تأسیسات آب و فاضلاب.',
		'garden'       => 'ابزار باغبانی، قیچی، اره و لوازم نگهداری فضای سبز.',
		'other'        => 'سایر محصولات و لوازم جانبی فروشگاه.',
	);
}

/* ==========================================================================
   Helpers
   ========================================================================== */

/**
 * Track an ID created by the importer so it can be removed later.
 *
 * @param string $type Post type, taxonomy or 'attachment'.
 * @param int    $id   Object ID.
 * @return void
 */
function bt_demo_track( $type, $id ) {
	$ids = (array) get_option( BT_DEMO_IDS, array() );

	if ( ! isset( $ids[ $type ] ) ) {
		$ids[ $type ] = array();
	}

	$ids[ $type ][] = (int) $id;

	update_option( BT_DEMO_IDS, $ids, false );
}

/**
 * Import a bundled demo image into the media library.
 *
 * @param string $file   File name inside assets/images/demo/.
 * @param int    $parent Parent post ID.
 * @param string $alt    Alternative text.
 * @return int Attachment ID or 0.
 */
function bt_demo_import_image_file( $path, $parent = 0, $alt = '', $name = '' ) {
	if ( ! $path || ! file_exists( $path ) ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$file = $name ? $name : basename( $path );
	$tmp  = wp_tempnam( $file );

	if ( ! $tmp || ! copy( $path, $tmp ) ) {
		return 0;
	}

	$attachment_id = media_handle_sideload(
		array(
			'name'     => $file,
			'tmp_name' => $tmp,
		),
		$parent
	);

	if ( is_wp_error( $attachment_id ) ) {
		if ( file_exists( $tmp ) ) {
			wp_delete_file( $tmp );
		}
		return 0;
	}

	if ( $alt ) {
		update_post_meta( $attachment_id, '_wp_attachment_image_alt', $alt );
	}

	bt_demo_track( 'attachment', $attachment_id );

	return (int) $attachment_id;
}

/**
 * Import a bundled demo image into the media library.
 *
 * @param string $file   File name inside assets/images/demo/.
 * @param int    $parent Parent post ID.
 * @param string $alt    Alternative text.
 * @return int Attachment ID or 0.
 */
function bt_demo_import_image( $file, $parent = 0, $alt = '' ) {
	return bt_demo_import_image_file( BT_DIR . 'assets/images/demo/' . $file, $parent, $alt, $file );
}

/**
 * One media library file per catalogue photo, shared by every product that
 * uses it. Four variants exist per base photo so a category page does not
 * show the very same picture on a dozen cards.
 *
 * @param string $base    Base photo name inside assets/images/demo/.
 * @param int    $variant Variant index (0-3).
 * @param string $alt     Alternative text.
 * @return int Attachment ID or 0.
 */
function bt_demo_shared_image( $base, $variant = 0, $alt = '' ) {
	static $map = array();

	$base    = $base ? $base : 'other-1';
	$variant = max( 0, min( 7, (int) $variant ) );
	$key     = $base . '-' . $variant;

	if ( isset( $map[ $key ] ) && get_post( $map[ $key ] ) ) {
		return $map[ $key ];
	}

	$path = bt_demo_variant_path( $base, $variant );

	if ( ! $path ) {
		return 0;
	}

	$map[ $key ] = bt_demo_import_image_file( $path, 0, $alt, $base . ( $variant ? '-' . $variant : '' ) . '.jpg' );

	return $map[ $key ];
}

/**
 * Build (once) a slightly different rendition of a bundled photo.
 *
 * Variant 0 is the original file. The others are cropped a little tighter and
 * nudged in brightness / warmth with GD, so the cards look varied without any
 * photo ever showing the wrong kind of tool.
 *
 * @param string $base    Base photo name inside assets/images/demo/.
 * @param int    $variant Variant index.
 * @return string Absolute path or ''.
 */
function bt_demo_variant_path( $base, $variant ) {
	$source = BT_DIR . 'assets/images/demo/' . $base . '.jpg';

	if ( ! file_exists( $source ) ) {
		return '';
	}

	if ( ! $variant ) {
		return $source;
	}

	$uploads = wp_upload_dir( null, false );

	if ( empty( $uploads['basedir'] ) ) {
		return $source;
	}

	$dir = trailingslashit( $uploads['basedir'] ) . 'bt-catalog';

	if ( ! function_exists( 'imagecreatefromjpeg' ) || ! wp_mkdir_p( $dir ) ) {
		return $source;
	}

	$target = trailingslashit( $dir ) . $base . '-' . $variant . '.jpg';

	if ( file_exists( $target ) ) {
		return $target;
	}

	$image = @imagecreatefromjpeg( $source ); // phpcs:ignore WordPress.PHP.NoSilencedErrors

	if ( ! $image ) {
		return $source;
	}

	$width  = imagesx( $image );
	$height = imagesy( $image );

	if ( $variant <= 3 ) {
		/* Whole frame, cropped a little tighter and shifted. */
		$zoom   = 1 + ( 0.11 * $variant );
		$crop_w = (int) round( $width / $zoom );
		$crop_h = (int) round( $height / $zoom );
		$offset_x = (int) round( ( $width - $crop_w ) * ( 0.35 + 0.15 * $variant ) );
		$offset_y = (int) round( ( $height - $crop_h ) * 0.5 );
	} else {
		/* Variants 4-7 zoom into one quarter of the frame, which turns a group
		   shot of several tools into four different "single product" photos
		   without shipping four extra JPEGs in the theme package. */
		$quadrant = $variant - 4;
		$crop_w   = (int) round( $width * 0.58 );
		$crop_h   = (int) round( $height * 0.58 );
		$col      = $quadrant % 2;
		$row      = (int) floor( $quadrant / 2 );
		$offset_x = (int) round( ( $width - $crop_w ) * ( $col ? 0.92 : 0.06 ) );
		$offset_y = (int) round( ( $height - $crop_h ) * ( $row ? 0.88 : 0.10 ) );
	}

	$canvas = imagecreatetruecolor( $width, $height );
	imagecopyresampled( $canvas, $image, 0, 0, $offset_x, $offset_y, $width, $height, $crop_w, $crop_h );

	/* Slight exposure / warmth difference so no two cards match exactly. */
	$tint = array(
		1 => array( 14, 6, -8 ),
		2 => array( -10, 0, 16 ),
		3 => array( 20, 18, 14 ),
		4 => array( 6, 2, 0 ),
		5 => array( -4, 2, 8 ),
		6 => array( 10, 8, 2 ),
		7 => array( 0, 4, -6 ),
	);

	$shift = isset( $tint[ $variant ] ) ? $tint[ $variant ] : array( 0, 0, 0 );

	imagefilter(
		$canvas,
		IMG_FILTER_COLORIZE,
		$shift[0],
		$shift[1],
		$shift[2]
	);

	@imagejpeg( $canvas, $target, 72 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	imagedestroy( $image );
	imagedestroy( $canvas );

	return file_exists( $target ) ? $target : $source;
}

/**
 * Does the site already contain content that the site owner created?
 *
 * A brand new WordPress + WooCommerce install already ships with a sample
 * page, a privacy policy page, the "Hello world!" post and the four
 * WooCommerce system pages — none of those mean the store is in use.
 *
 * @return bool
 */
function bt_has_real_content() {
	if ( post_type_exists( 'product' ) && (int) wp_count_posts( 'product' )->publish > 0 ) {
		return true;
	}

	$ignored_ids = array_filter(
		array_map(
			'intval',
			array(
				get_option( 'woocommerce_shop_page_id' ),
				get_option( 'woocommerce_cart_page_id' ),
				get_option( 'woocommerce_checkout_page_id' ),
				get_option( 'woocommerce_myaccount_page_id' ),
				get_option( 'woocommerce_terms_page_id' ),
				get_option( 'wp_page_for_privacy_policy' ),
				get_option( 'page_on_front' ),
				get_option( 'page_for_posts' ),
			)
		)
	);

	$ignored_slugs = array( 'sample-page', 'privacy-policy', 'shop', 'cart', 'checkout', 'my-account', 'refund_returns', 'home', 'blog' );

	$pages = get_posts(
		array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			'numberposts' => 20,
			'fields'      => 'ids',
		)
	);

	foreach ( $pages as $page_id ) {
		if ( in_array( (int) $page_id, $ignored_ids, true ) ) {
			continue;
		}

		if ( in_array( get_post_field( 'post_name', $page_id ), $ignored_slugs, true ) ) {
			continue;
		}

		return true;
	}

	$posts = get_posts(
		array(
			'post_type'   => 'post',
			'post_status' => 'publish',
			'numberposts' => 5,
			'fields'      => 'ids',
		)
	);

	foreach ( $posts as $post_id ) {
		if ( 'hello-world' === get_post_field( 'post_name', $post_id ) ) {
			continue;
		}

		return true;
	}

	return false;
}

/**
 * Ensure the WooCommerce system pages exist and hold the right shortcodes.
 *
 * @return void
 */
function bt_demo_wc_pages() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	if ( ! function_exists( 'wc_create_page' ) ) {
		include_once WC_ABSPATH . 'includes/wc-page-functions.php';
	}

	/* Slugs must match WooCommerce's own (my-account, not myaccount) or the
	   whole account area 404s. */
	$pages = function_exists( 'bt_store_page_spec' ) ? bt_store_page_spec() : array();

	foreach ( $pages as $key => $page ) {
		$existing = (int) get_option( 'woocommerce_' . $key . '_page_id' );

		if ( $existing && get_post( $existing ) ) {
			continue;
		}

		$page_id = wc_create_page(
			$page['slug'],
			'woocommerce_' . $key . '_page_id',
			$page['title'],
			$page['content'],
			''
		);

		if ( ! is_wp_error( $page_id ) && $page_id ) {
			bt_demo_track( 'page', $page_id );
		}
	}
}

/**
 * Give the WooCommerce system pages their Persian titles.
 *
 * WooCommerce creates "Shop", "Cart", "Checkout" and "My account" in English
 * before the theme is activated; the slugs stay untouched so the URLs work.
 *
 * @return void
 */
function bt_demo_translate_wc_pages() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	$titles = array(
		'woocommerce_shop_page_id'      => array( 'Shop', 'فروشگاه' ),
		'woocommerce_cart_page_id'      => array( 'Cart', 'سبد خرید' ),
		'woocommerce_checkout_page_id'  => array( 'Checkout', 'تسویه حساب' ),
		'woocommerce_myaccount_page_id' => array( 'My account', 'حساب کاربری' ),
	);

	foreach ( $titles as $option => $pair ) {
		$page_id = (int) get_option( $option );

		if ( ! $page_id || ! get_post( $page_id ) ) {
			continue;
		}

		$current = get_the_title( $page_id );

		if ( in_array( $current, array( $pair[0], $pair[1] ), true ) ) {
			wp_update_post(
				array(
					'ID'         => $page_id,
					'post_title' => $pair[1],
				)
			);
		}
	}
}

/**
 * Store settings for a brand new shop. Only the untouched defaults are
 * changed, so a store owner who already configured things keeps their values.
 *
 * @return void
 */
function bt_demo_wc_settings( $fresh = true ) {
	if ( ! class_exists( 'WooCommerce' ) || get_option( 'bt_demo_configured' ) ) {
		return;
	}

	if ( 'IRT' !== get_option( 'woocommerce_currency' ) && 'USD' === get_option( 'woocommerce_currency' ) ) {
		update_option( 'woocommerce_currency', 'IRT' );
		update_option( 'woocommerce_price_num_decimals', 0 );
		update_option( 'woocommerce_price_thousand_sep', ',' );
		update_option( 'woocommerce_price_decimal_sep', '' );
		update_option( 'woocommerce_currency_pos', 'right_space' );
	}

	if ( ! get_option( 'woocommerce_default_country' ) || 'US:CA' === get_option( 'woocommerce_default_country' ) ) {
		update_option( 'woocommerce_default_country', 'IR:THR' );
	}

	/* A store that is already running keeps its own store settings. */
	if ( ! $fresh ) {
		update_option( 'bt_demo_configured', time(), false );
		return;
	}

	update_option( 'woocommerce_coming_soon', 'no' );

	/* Cash on delivery, usable out of the box. */
	$cod = (array) get_option( 'woocommerce_cod_settings', array() );

	if ( empty( $cod ) ) {
		update_option(
			'woocommerce_cod_settings',
			array(
				'enabled'            => 'yes',
				'title'              => 'پرداخت در محل',
				'description'        => 'پرداخت نقدی هنگام تحویل کالا',
				'instructions'       => 'پرداخت نقدی هنگام تحویل کالا',
				'enable_for_methods' => array(),
				'enable_for_shipping_methods' => array(),
			)
		);
	}

	update_option( 'bt_demo_configured', time(), false );

	/* One flat-rate shipping zone for Iran. */
	$zones = class_exists( 'WC_Shipping_Zones' ) ? WC_Shipping_Zones::get_zones() : array();

	if ( empty( $zones ) ) {
		$zone = new WC_Shipping_Zone();
		$zone->set_zone_name( 'ایران' );
		$zone->add_location( 'IR', 'country' );
		$zone->save();

		$instance_id = $zone->add_shipping_method( 'flat_rate' );

		if ( $instance_id ) {
			update_option(
				'woocommerce_flat_rate_' . $instance_id . '_settings',
				array(
					'title'      => 'پست پیشتاز',
					'tax_status' => 'taxable',
					'cost'       => '85000',
				)
			);
		}
	}
}

/* ==========================================================================
   The importer
   ========================================================================== */

/**
 * Run the demo import. Every step is idempotent: existing items are reused
 * instead of being duplicated.
 *
 * @return array Report with counts.
 */
/**
 * Which brand taxonomy this site uses (WooCommerce Brands or the pa_brand
 * attribute), or '' when neither is available.
 *
 * @return string
 */
function bt_demo_brand_taxonomy() {
	foreach ( array( 'product_brand', 'pa_brand' ) as $taxonomy ) {
		if ( taxonomy_exists( $taxonomy ) ) {
			return $taxonomy;
		}
	}

	return '';
}

/**
 * Create (or repair) a slice of the catalogue.
 *
 * The loop is resumable: the one-click installer walks the catalogue in small
 * batches, so even a host with a 30 second PHP limit finishes all 150 products.
 *
 * @param string $brand_taxonomy Brand taxonomy slug (may be '').
 * @param int    $offset         Start index in the catalogue.
 * @param int    $limit          How many products to handle (0 = all).
 * @return array Counts: processed, created, brands.
 */
function bt_demo_import_products( $brand_taxonomy = '', $offset = 0, $limit = 0 ) {
	$all = bt_demo_products();

	if ( $limit > 0 || $offset > 0 ) {
		$all = array_slice( $all, max( 0, (int) $offset ), $limit > 0 ? (int) $limit : null );
	}

	if ( ! class_exists( 'WC_Product_Simple' ) || ! taxonomy_exists( 'product_cat' ) ) {
		return array( 'processed' => 0, 'created' => 0, 'brands' => 0 );
	}

	$created = 0;
	$brands  = 0;

	foreach ( $all as $data ) {
		$existing = bt_demo_find_post( $data['name'], 'product' );

		if ( $existing ) {
			/* A previous partial run may have left the photo out. */
			if ( ! has_post_thumbnail( $existing->ID ) ) {
				$missing_image = bt_demo_shared_image(
					$data['image'],
					isset( $data['image_variant'] ) ? $data['image_variant'] : 0,
					$data['brand'] . ' - ' . $data['base_name']
				);

				if ( $missing_image ) {
					set_post_thumbnail( $existing->ID, $missing_image );
				}
			}

			continue;
		}

		$product = new WC_Product_Simple();
		$product->set_name( $data['name'] );
		$product->set_status( 'publish' );
		$product->set_catalog_visibility( 'visible' );
		$product->set_sku( $data['sku'] );
		$product->set_regular_price( (string) $data['regular'] );

		if ( ! empty( $data['sale'] ) ) {
			$product->set_sale_price( (string) $data['sale'] );
		}

		$product->set_manage_stock( true );
		$product->set_stock_quantity( (int) $data['stock'] );
		$product->set_stock_status( 'instock' );
		$product->set_short_description( $data['excerpt'] );
		$product->set_description( $data['content'] );
		$product->set_featured( ! empty( $data['featured'] ) );

		if ( ! empty( $data['date'] ) ) {
			$product->set_date_created( $data['date'] );
		}
		$product->set_category_ids( array_filter( array_map( 'bt_demo_term_id', $data['cats'] ) ) );

		$product_id = $product->save();

		if ( ! $product_id ) {
			continue;
		}

		bt_demo_track( 'product', $product_id );

		/* Sales counter so the "bestsellers" section has an order. */
		$product->set_total_sales( isset( $data['total_sales'] ) ? (int) $data['total_sales'] : 8 );
		$product->save();

		$image_id = bt_demo_shared_image(
			$data['image'],
			isset( $data['image_variant'] ) ? $data['image_variant'] : 0,
			$data['brand'] . ' - ' . $data['base_name']
		);

		if ( $image_id ) {
			$product->set_image_id( $image_id );
			$product->save();
		}

		if ( $brand_taxonomy && ! empty( $data['brand'] ) ) {
			$term = term_exists( $data['brand'], $brand_taxonomy );

			if ( ! $term ) {
				$term = wp_insert_term( $data['brand'], $brand_taxonomy );
				$brands++;
			}

			if ( ! is_wp_error( $term ) ) {
				wp_set_object_terms( $product_id, array( (int) ( is_array( $term ) ? $term['term_id'] : $term ) ), $brand_taxonomy );
			}
		}

		$created++;
	}


	return array(
		'processed' => count( $all ),
		'created'   => $created,
		'brands'    => $brands,
	);
}

function bt_demo_import( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'products' => 'all',
			'offset'   => 0,
			'limit'    => 0,
		)
	);

	/* On a store that already has its own content we only add the catalogue and
	   the pages it is missing — no destructive "fresh install" clean-up. */
	$bt_is_fresh = ! bt_has_real_content();

	$report = array(
		'categories' => 0,
		'brands'     => 0,
		'products'   => 0,
		'posts'      => 0,
		'pages'      => 0,
	);
		/* Categories ------------------------------------------------------ */
		$descriptions = bt_demo_category_descriptions();

		if ( taxonomy_exists( 'product_cat' ) ) {
			foreach ( bt_default_categories() as $name => $slug ) {
				$term = get_term_by( 'slug', $slug, 'product_cat' );

				if ( $term ) {
					continue;
				}

				$new = wp_insert_term(
					$name,
					'product_cat',
					array(
						'slug'        => $slug,
						'description' => isset( $descriptions[ $slug ] ) ? $descriptions[ $slug ] : '',
					)
				);

				if ( ! is_wp_error( $new ) ) {
					bt_demo_track( 'term', $new['term_id'] );
					$report['categories']++;
				}
			}
		}

		/* Brands ---------------------------------------------------------- */
		$brand_taxonomy = '';

		foreach ( array( 'product_brand', 'pa_brand' ) as $taxonomy ) {
			if ( taxonomy_exists( $taxonomy ) ) {
				$brand_taxonomy = $taxonomy;
				break;
			}
		}

		/* Products -------------------------------------------------------- */
		$wc_ready = class_exists( 'WC_Product_Simple' ) && taxonomy_exists( 'product_cat' );

		if ( ! $wc_ready ) {
			/* WooCommerce may be installed after the theme: remember to come back. */
			update_option( 'bt_demo_products_pending', 1, false );
		} else {
			delete_option( 'bt_demo_products_pending' );
		}

		if ( $wc_ready && 'skip' !== $args['products'] ) {
			$bt_products_report = bt_demo_import_products( $brand_taxonomy, (int) $args['offset'], (int) $args['limit'] );
			$report['products'] = $bt_products_report['processed'];
			$report['brands']  += $bt_products_report['brands'];

			if ( 'all' === $args['products'] ) {
				update_option( 'bt_demo_setup_done', 1, false );
			}
		}

		/* Blog posts ------------------------------------------------------ */
		$post_category = term_exists( 'مجله ابزار', 'category' );

		if ( ! $post_category ) {
			$post_category = wp_insert_term( 'مجله ابزار', 'category', array( 'slug' => 'mag' ) );

			if ( ! is_wp_error( $post_category ) ) {
				bt_demo_track( 'term', $post_category['term_id'] );
			}
		}

		$post_term_id = is_wp_error( $post_category ) ? 1 : (int) ( is_array( $post_category ) ? $post_category['term_id'] : $post_category );

		foreach ( bt_demo_posts() as $data ) {
			$existing = bt_demo_find_post( $data['title'], 'post' );

			if ( $existing ) {
				continue;
			}

			$post_id = wp_insert_post(
				array(
					'post_title'    => $data['title'],
					'post_content'  => $data['content'],
					'post_excerpt'  => $data['excerpt'],
					'post_status'   => 'publish',
					'post_type'     => 'post',
					'post_category' => array( $post_term_id ),
				)
			);

			if ( ! $post_id || is_wp_error( $post_id ) ) {
				continue;
			}

			bt_demo_track( 'post', $post_id );

			$image_id = bt_demo_import_image( $data['image'], $post_id, $data['title'] );

			if ( $image_id ) {
				set_post_thumbnail( $post_id, $image_id );
			}

			$report['posts']++;
		}

		/* Pages ----------------------------------------------------------- */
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

			if ( ! $page_id || is_wp_error( $page_id ) ) {
				continue;
			}

			bt_demo_track( 'page', $page_id );
			$report['pages']++;

			if ( ! empty( $page['template'] ) ) {
				update_post_meta( $page_id, '_wp_page_template', $page['template'] );
			}
		}

		/* Front page + blog page ------------------------------------------ */
		$home = get_page_by_path( 'home' );

		if ( ! $home ) {
			$home_id = wp_insert_post(
				array(
					'post_title'  => 'خانه',
					'post_name'   => 'home',
					'post_type'   => 'page',
					'post_status' => 'publish',
				)
			);

			bt_demo_track( 'page', $home_id );
		} else {
			$home_id = $home->ID;
		}

		$blog = get_page_by_path( 'blog' );

		if ( ! $blog ) {
			$blog_id = wp_insert_post(
				array(
					'post_title'   => 'وبلاگ',
					'post_name'    => 'blog',
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_content' => 'آخرین مقالات آموزشی، راهنمای خرید و نکات کاربردی ابزارآلات.',
				)
			);

			bt_demo_track( 'page', $blog_id );
		} else {
			$blog_id = $blog->ID;
		}

		if ( $home_id && ! is_wp_error( $home_id ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', (int) $home_id );
		}

		if ( $blog_id && ! is_wp_error( $blog_id ) ) {
			update_option( 'page_for_posts', (int) $blog_id );
		}

		/* Site basics ------------------------------------------------------ */
		if ( ! get_option( BT_DEMO_FLAG ) && $bt_is_fresh ) {
			if ( ! get_option( 'blogdescription' ) || 'Just another WordPress site' === get_option( 'blogdescription' ) ) {
				update_option( 'blogdescription', 'فروشگاه تخصصی ابزارآلات صنعتی و ساختمانی' );
			}

			if ( ! get_option( 'permalink_structure' ) ) {
				update_option( 'permalink_structure', '/%postname%/' );
			}

			/* Drop the placeholder content of a fresh WordPress install. */
			$placeholder_post = get_page_by_path( 'hello-world', OBJECT, 'post' );

			if ( $placeholder_post ) {
				wp_delete_post( $placeholder_post->ID, true );
			}

			$placeholder_page = get_page_by_path( 'sample-page', OBJECT, 'page' );

			if ( $placeholder_page ) {
				wp_delete_post( $placeholder_page->ID, true );
			}

			/* Start with clean sidebars: WordPress drops its default widgets
			   (search, recent posts, recent comments) into the blog sidebar and
			   they do not match the theme layout. */
			$sidebars = (array) get_option( 'sidebars_widgets', array() );

			foreach ( $sidebars as $sidebar_id => $widgets ) {
				if ( 'wp_inactive_widgets' === $sidebar_id || 'array_version' === $sidebar_id ) {
					continue;
				}

				$sidebars[ $sidebar_id ] = array();
			}

			update_option( 'sidebars_widgets', $sidebars );

			/* A Persian store should not open with English WooCommerce buttons. */
			if ( 'en_US' === get_locale() && in_array( 'fa_IR', get_available_languages(), true ) ) {
				update_option( 'WPLANG', 'fa_IR' );
			}
		}

		/* WooCommerce pages + settings ------------------------------------ */
		bt_demo_wc_pages();
		bt_demo_translate_wc_pages();
		bt_demo_wc_settings( $bt_is_fresh );

		/* Menus ----------------------------------------------------------- */
		bt_demo_build_menus();

	update_option( BT_DEMO_FLAG, time(), false );

	/* Always finish with a tidy state. */
	if ( function_exists( 'wc_delete_product_transients' ) ) {
		wc_delete_product_transients();
	}

	delete_transient( 'wc_term_counts' );
	flush_rewrite_rules( false );

	return $report;
}

/**
 * Find a post by its exact title (get_page_by_title is deprecated in WP 6.2).
 *
 * @param string $title     Post title.
 * @param string $post_type Post type.
 * @return WP_Post|null
 */
function bt_demo_find_post( $title, $post_type = 'post' ) {
	$found = get_posts(
		array(
			'post_type'              => $post_type,
			'title'                  => $title,
			'post_status'            => 'any',
			'numberposts'            => 1,
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);

	return $found ? $found[0] : null;
}

/**
 * Term ID from a product_cat slug.
 *
 * @param string $slug Term slug.
 * @return int
 */
function bt_demo_term_id( $slug ) {
	$term = get_term_by( 'slug', $slug, 'product_cat' );

	return $term ? (int) $term->term_id : 0;
}

/**
 * Create the navigation menus and assign them to the theme locations.
 *
 * @return void
 */
function bt_demo_build_menus() {
	$menus = array(
		'primary'  => array(
			'name'  => 'منوی اصلی باقری',
			'items' => 'categories',
		),
		'footer-1' => array(
			'name'  => 'فوتر — دسته‌بندی محصولات',
			'items' => 'categories',
			'limit' => 8,
		),
		'footer-2' => array(
			'name'  => 'فوتر — لینک‌های کاربردی',
			'items' => 'pages',
		),
		'topbar'   => array(
			'name'  => 'نوار بالایی — لینک‌های سریع',
			'items' => 'topbar',
		),
	);

	$locations = (array) get_theme_mod( 'nav_menu_locations', array() );

	foreach ( $menus as $location => $data ) {
		$menu    = wp_get_nav_menu_object( $data['name'] );
		$menu_id = 0;

		if ( $menu ) {
			$menu_id = (int) $menu->term_id;
		} else {
			$new_id = wp_create_nav_menu( $data['name'] );

			if ( is_wp_error( $new_id ) ) {
				continue;
			}

			$menu_id = (int) $new_id;
			bt_demo_track( 'menu', $menu_id );
		}

		$existing_items = wp_get_nav_menu_items( $menu_id );

		/* Only fill a menu that is still empty: content the site owner added
		   to a menu must never be duplicated. */
		if ( empty( $existing_items ) ) {
			bt_demo_fill_menu( $menu_id, $data['items'], isset( $data['limit'] ) ? (int) $data['limit'] : 0 );
		}

		$locations[ $location ] = $menu_id;
	}

	set_theme_mod( 'nav_menu_locations', $locations );

	/* The discounts page is a plain page, not a product category, so give it
	   its own slot in the primary menu. */
	$bt_offers_page = get_page_by_path( 'offers' );

	if ( $bt_offers_page && function_exists( 'bt_store_ensure_menu_item' ) ) {
		bt_store_ensure_menu_item( $bt_offers_page->ID );
	}
}

/**
 * Add the demo items to a menu.
 *
 * @param int    $menu_id Menu term ID.
 * @param string $type    categories | pages | topbar.
 * @param int    $limit   Maximum number of category items (0 = all).
 * @return void
 */
function bt_demo_fill_menu( $menu_id, $type, $limit = 0 ) {
	$slugs = array();

	if ( 'categories' === $type ) {
		$slugs = array_slice( array_values( bt_default_categories() ), 0, $limit > 0 ? $limit : null );
		$taxonomy = 'product_cat';
	} elseif ( 'pages' === $type ) {
		$slugs    = array( 'offers', 'about', 'contact', 'faq', 'shipping', 'returns', 'terms', 'order-tracking', 'blog' );
		$taxonomy = '';
	} else {
		$slugs    = array( 'order-tracking', 'contact', 'faq' );
		$taxonomy = '';
	}

	if ( $taxonomy ) {
		foreach ( $slugs as $slug ) {
			$term = get_term_by( 'slug', $slug, $taxonomy );

			if ( ! $term ) {
				continue;
			}

			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => $term->name,
					'menu-item-object'    => $taxonomy,
					'menu-item-object-id' => $term->term_id,
					'menu-item-type'      => 'taxonomy',
					'menu-item-status'    => 'publish',
				)
			);
		}

		return;
	}

	foreach ( $slugs as $slug ) {
		$page = get_page_by_path( $slug );

		if ( ! $page ) {
			continue;
		}

		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => get_the_title( $page ),
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $page->ID,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			)
		);
	}
}

/* ==========================================================================
   Removal (so the demo can be re-installed cleanly)
   ========================================================================== */

/**
 * Delete everything the importer created.
 *
 * @return void
 */
function bt_demo_remove() {
	$ids = (array) get_option( BT_DEMO_IDS, array() );

	foreach ( array( 'product', 'post', 'page', 'attachment' ) as $type ) {
		if ( empty( $ids[ $type ] ) ) {
			continue;
		}

		foreach ( array_unique( (array) $ids[ $type ] ) as $id ) {
			if ( 'attachment' === $type ) {
				wp_delete_attachment( (int) $id, true );
			} else {
				wp_delete_post( (int) $id, true );
			}
		}
	}

	foreach ( array( 'term', 'menu' ) as $type ) {
		if ( empty( $ids[ $type ] ) ) {
			continue;
		}

		foreach ( array_unique( (array) $ids[ $type ] ) as $id ) {
			if ( 'menu' === $type ) {
				wp_delete_nav_menu( (int) $id );
			} else {
				foreach ( array( 'product_cat', 'product_brand', 'category' ) as $taxonomy ) {
					if ( term_exists( (int) $id, $taxonomy ) ) {
						wp_delete_term( (int) $id, $taxonomy );
					}
				}
			}
		}
	}

	delete_option( BT_DEMO_IDS );
	delete_option( BT_DEMO_FLAG );
	delete_option( 'bt_demo_last_report' );
	/* The owner removed the generated catalogue on purpose: stop prompting. */
	update_option( 'bt_demo_setup_done', 1, false );
	update_option( 'bt_demo_auto', 'off', false );

	if ( function_exists( 'wc_delete_product_transients' ) ) {
		wc_delete_product_transients();
	}

	flush_rewrite_rules( false );
}

/* ==========================================================================
   Triggers
   ========================================================================== */

/**
 * Install the demo content on the first admin page load after the theme has
 * been activated.
 *
 * The `after_switch_theme` hook fires before the new theme is loaded, so it
 * cannot be used here: the check runs on admin_init instead, which is the
 * first request where this theme's own code is available.
 *
 * @return void
 */
function bt_demo_maybe_auto_import() {
	if ( ! is_admin() || wp_doing_ajax() || ( defined( 'DOING_CRON' ) && DOING_CRON ) ) {
		return;
	}

	if ( ! current_user_can( 'switch_themes' ) ) {
		return;
	}

	/* WooCommerce was installed after the theme: finish the demo now. */
	if ( get_option( 'bt_demo_products_pending' ) && class_exists( 'WC_Product_Simple' ) && 'off' !== get_option( 'bt_demo_auto' ) ) {
		bt_demo_import();

		return;
	}

	if ( get_option( BT_DEMO_FLAG ) || 'off' === get_option( 'bt_demo_auto' ) ) {
		return;
	}

	/* Never touch a site that already has its own content. */
	if ( bt_has_real_content() ) {
		update_option( 'bt_demo_auto', 'off', false );
		return;
	}

	if ( get_transient( 'bt_demo_running' ) ) {
		return;
	}

	set_transient( 'bt_demo_running', 1, MINUTE_IN_SECONDS );

	/**
	 * Allow site owners to skip the automatic demo content.
	 *
	 * @param bool $enabled Whether to install demo content automatically.
	 */
	if ( apply_filters( 'bt_demo_auto_install', true ) ) {
		bt_demo_import();
		set_transient( 'bt_demo_installed_notice', 1, 5 * MINUTE_IN_SECONDS );
	} else {
		update_option( 'bt_demo_auto', 'off', false );
	}

	delete_transient( 'bt_demo_running' );
}
add_action( 'admin_init', 'bt_demo_maybe_auto_import', 20 );

/**
 * Tell the site owner that the demo content is in place.
 *
 * @return void
 */
function bt_demo_notices() {
	if ( ! current_user_can( 'switch_themes' ) ) {
		return;
	}

	if ( get_transient( 'bt_demo_installed_notice' ) ) {
		delete_transient( 'bt_demo_installed_notice' );

		printf(
			'<div class="notice notice-success is-dismissible"><p><strong>%s</strong> %s <a href="%s" target="_blank">%s</a> | <a href="%s">%s</a></p></div>',
			esc_html__( 'اطلاعات نمونه نصب شد.', 'bagheri-tools' ),
			esc_html__( 'دسته‌بندی‌ها، ۱۵۰ محصول، ۳ مقاله، همه برگه‌ها، منوها و صفحه اصلی ساخته شد؛ می‌توانید همین حالا محصولات را ویرایش کنید.', 'bagheri-tools' ),
			esc_url( home_url( '/' ) ),
			esc_html__( 'مشاهده سایت', 'bagheri-tools' ),
			esc_url( admin_url( 'themes.php?page=bagheri-tools&tab=tools' ) ),
			esc_html__( 'مدیریت اطلاعات نمونه', 'bagheri-tools' )
		);
	}
}
add_action( 'admin_notices', 'bt_demo_notices' );

/**
 * Point the site at the theme's home / blog pages (creating them if needed).
 *
 * Used by the one-click installer and by the tooling tab, so a site that
 * already had content still ends up with a real front page instead of the
 * default blog listing.
 *
 * @return void
 */
function bt_demo_set_front_page() {
	$home = get_page_by_path( 'home' );

	if ( ! $home ) {
		$found = get_page_by_title( 'خانه' );

		if ( $found ) {
			$home = $found;
		}
	}

	if ( ! $home ) {
		$home_id = wp_insert_post(
			array(
				'post_title'   => 'خانه',
				'post_name'    => 'home',
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_content' => '',
			)
		);

		if ( $home_id && ! is_wp_error( $home_id ) ) {
			bt_demo_track( 'page', $home_id );
			$home = get_post( $home_id );
		}
	}

	$blog = get_page_by_path( 'blog' );

	if ( ! $blog ) {
		$blog_id = wp_insert_post(
			array(
				'post_title'   => 'وبلاگ',
				'post_name'    => 'blog',
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_content' => '',
			)
		);

		if ( $blog_id && ! is_wp_error( $blog_id ) ) {
			bt_demo_track( 'page', $blog_id );
			$blog = get_post( $blog_id );
		}
	}

	if ( $home instanceof WP_Post ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) $home->ID );
	}

	if ( $blog instanceof WP_Post ) {
		update_option( 'page_for_posts', (int) $blog->ID );
	}
}

/**
 * How many published products the store has right now.
 *
 * @return int
 */
function bt_demo_product_total() {
	if ( ! post_type_exists( 'product' ) ) {
		return 0;
	}

	return (int) wp_count_posts( 'product' )->publish;
}

/**
 * Is the generated store complete on this site?
 *
 * @return bool
 */
function bt_demo_is_complete() {
	if ( get_option( 'bt_demo_setup_done' ) ) {
		return true;
	}

	if ( bt_demo_product_total() < count( bt_demo_products() ) ) {
		return false;
	}

	if ( 'page' !== get_option( 'show_on_front' ) ) {
		return false;
	}

	return true;
}

/**
 * Persistent admin notice: the store is not built yet (or only partly).
 *
 * WordPress skips the automatic import on a site that already has content, so
 * the store owner must be able to finish the job with one click from anywhere
 * in the admin — not only from the theme settings page.
 *
 * @return void
 */
function bt_demo_setup_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	/* The theme settings page shows the same actions with more detail. */
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only screen check.
	if ( isset( $_GET['page'] ) && 'bagheri-tools' === $_GET['page'] ) {
		return;
	}

	$catalogue_done = bt_demo_is_complete();
	$store_ok       = function_exists( 'bt_store_ok' ) ? bt_store_ok() : true;

	if ( $catalogue_done && $store_ok ) {
		return;
	}

	$count    = bt_demo_product_total();
	$cat_url  = admin_url( 'edit-tags.php?taxonomy=product_cat&post_type=product' );
	$prod_url = admin_url( 'edit.php?post_type=product' );
	$tools    = admin_url( 'themes.php?page=bagheri-tools&tab=tools' );
	?>
	<div class="notice notice-warning bt-setup-notice">
		<p>
			<strong><?php esc_html_e( 'فروشگاه هنوز کامل ساخته نشده است.', 'bagheri-tools' ); ?></strong>
			<?php
			printf(
				/* translators: %s: product count */
				esc_html__( 'در حال حاضر %s محصول منتشرشده دارید. با یک کلیک، ۱۵۰ محصول آماده (۱۲ تا ۱۳ محصول در هر دسته‌بندی)، دسته‌بندی‌ها، برگه‌ها، منوها و صفحه اصلی ساخته می‌شود. محصولات و برگه‌های موجود شما دست‌نخورده می‌مانند.', 'bagheri-tools' ),
				esc_html( bt_persian_digits( number_format_i18n( $count ) ) )
			);
			?>
		</p>
		<?php if ( ! $store_ok ) : ?>
			<p>
				<strong><?php esc_html_e( 'همچنین بخشی از صفحات ضروری فروشگاه (فروشگاه، سبد خرید، تسویه حساب، حساب کاربری یا صفحه اصلی) وجود ندارد.', 'bagheri-tools' ); ?></strong>
			</p>
		<?php endif; ?>
		<p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline-block;margin:0 0 10px">
				<input type="hidden" name="action" value="bt_install_demo">
				<?php wp_nonce_field( 'bt_install_demo' ); ?>
				<button type="submit" class="button button-primary"><?php esc_html_e( 'ساخت فروشگاه (۱۵۰ محصول)', 'bagheri-tools' ); ?></button>
			</form>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline-block;margin:0 0 10px">
				<input type="hidden" name="action" value="bt_repair_store">
				<?php wp_nonce_field( 'bt_repair_store' ); ?>
				<button type="submit" class="button"><?php esc_html_e( 'تعمیر و بازسازی صفحات فروشگاه', 'bagheri-tools' ); ?></button>
			</form>
			<a class="button" href="<?php echo esc_url( $tools ); ?>"><?php esc_html_e( 'تنظیمات و وضعیت نصب', 'bagheri-tools' ); ?></a>
			<a class="button" href="<?php echo esc_url( $prod_url ); ?>"><?php esc_html_e( 'محصولات فعلی', 'bagheri-tools' ); ?></a>
			<a class="button" href="<?php echo esc_url( $cat_url ); ?>"><?php esc_html_e( 'دسته‌بندی‌ها', 'bagheri-tools' ); ?></a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'bt_demo_setup_notice', 9 );

/**
 * Manual install from the theme settings page.
 *
 * @return void
 */
function bt_demo_handle_install() {
	bt_verify_admin_request( 'bt_install_demo' );

	/* Never hit the PHP limit on a slow host. */
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 0 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors, Squiz.PHP.DiscouragedFunctions
	}
	@ignore_user_abort( true ); // phpcs:ignore WordPress.PHP.NoSilencedErrors, Squiz.PHP.DiscouragedFunctions

	$step   = 20;
	$total  = count( bt_demo_products() );
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- verified above.
	$offset = isset( $_POST['bt_offset'] ) ? absint( wp_unslash( $_POST['bt_offset'] ) ) : 0;
	$before = bt_demo_product_total();

	/* Everything that is not a product (categories, pages, menus, posts,
	   settings) is built once, on the first request. */
	if ( 0 === $offset ) {
		bt_demo_import( array( 'products' => 'skip' ) );
	}

	bt_demo_import_products( bt_demo_brand_taxonomy(), $offset, $step );

	$next = $offset + $step;

	if ( $next < $total ) {
		bt_demo_render_progress( $next, $total );
		exit;
	}

	/* Done: finish the site setup. */
	bt_demo_set_front_page();
	delete_option( 'bt_demo_auto' );
	update_option( 'bt_demo_setup_done', 1, false );
	flush_rewrite_rules( false );

	update_option(
		'bt_demo_last_report',
		array(
			'total'  => bt_demo_product_total(),
			'before' => $before,
		),
		false
	);

	bt_redirect_settings( 'tools', 'demo-installed' );
}

/**
 * Tiny self-submitting page that walks the catalogue batch by batch.
 *
 * It keeps every request short, so even a host with a 30 second PHP limit
 * builds all 150 products instead of stopping after three.
 *
 * @param int $next  Offset of the next batch.
 * @param int $total Total products in the catalogue.
 * @return void
 */
function bt_demo_render_progress( $next, $total ) {
	$percent = (int) round( ( $next / max( 1, $total ) ) * 100 );
	$admin   = admin_url( 'admin-post.php' );

	nocache_headers();
	header( 'Content-Type: text/html; charset=utf-8' );
	?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php esc_html_e( 'در حال ساخت فروشگاه', 'bagheri-tools' ); ?></title>
	<style>
		body { font-family: Tahoma, sans-serif; background: #f0f2f5; margin: 0; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
		.box { background: #fff; border-radius: 14px; padding: 32px 36px; width: min(440px, 90vw); box-shadow: 0 12px 40px rgba(15, 23, 42, .12); text-align: center; }
		h1 { font-size: 1.15rem; margin: 0 0 8px; color: #101923; }
		p { color: #64748b; margin: 0 0 18px; font-size: .92rem; }
		.bar { height: 10px; border-radius: 999px; background: #e8edf3; overflow: hidden; }
		.bar span { display: block; height: 100%; background: linear-gradient(90deg, #f97316, #fb923c); transition: width .3s ease; }
		button { margin-top: 18px; border: 0; border-radius: 10px; background: #101923; color: #fff; padding: 10px 22px; font-size: .9rem; cursor: pointer; }
	</style>
</head>
<body>
	<div class="box">
		<h1><?php esc_html_e( 'در حال ساخت محصولات فروشگاه…', 'bagheri-tools' ); ?></h1>
		<p>
			<?php
			printf(
				/* translators: 1: done count, 2: total count */
				esc_html__( '%1$s از %2$s محصول ساخته شد. این صفحه به‌صورت خودکار ادامه می‌دهد؛ آن را نبندید.', 'bagheri-tools' ),
				esc_html( bt_persian_digits( number_format_i18n( $next ) ) ),
				esc_html( bt_persian_digits( number_format_i18n( $total ) ) )
			);
			?>
		</p>
		<div class="bar"><span style="width:<?php echo (int) $percent; ?>%"></span></div>
		<form method="post" action="<?php echo esc_url( $admin ); ?>" id="bt-continue">
			<input type="hidden" name="action" value="bt_install_demo">
			<input type="hidden" name="bt_offset" value="<?php echo (int) $next; ?>">
			<?php wp_nonce_field( 'bt_install_demo' ); ?>
			<button type="submit"><?php esc_html_e( 'ادامه', 'bagheri-tools' ); ?></button>
		</form>
	</div>
	<script>document.getElementById('bt-continue').submit();</script>
</body>
</html>
	<?php
}
add_action( 'admin_post_bt_install_demo', 'bt_demo_handle_install' );

/**
 * Manual removal from the theme settings page.
 *
 * @return void
 */
function bt_demo_handle_remove() {
	bt_verify_admin_request( 'bt_remove_demo' );

	bt_demo_remove();

	bt_redirect_settings( 'tools', 'demo-removed' );
}
add_action( 'admin_post_bt_remove_demo', 'bt_demo_handle_remove' );
