<?php
/**
 * Product catalogue used by the demo installer.
 *
 * The catalogue is a complete, sellable starting point: 150 real product
 * records (name, brand, model, price, stock, description, photo) spread over
 * the twelve store categories. Nothing here is labelled as a dummy product —
 * the store owner edits the prices, stock and photos and starts selling.
 *
 * @package Bagheri_Tools
 */

defined( 'ABSPATH' ) || exit;

/**
 * SKU prefix per category slug.
 *
 * @return array
 */
function bt_catalog_prefixes() {
	return array(
		'power-tools'    => 'PT',
		'cordless-tools' => 'CT',
		'hand-tools'     => 'HT',
		'hardware'       => 'HW',
		'construction'   => 'CN',
		'welding'        => 'WL',
		'safety'         => 'SF',
		'measuring'      => 'MS',
		'fasteners'      => 'FS',
		'plumbing'       => 'PL',
		'garden'         => 'GD',
		'other'          => 'OT',
	);
}

/**
 * Brands that are plausible for each category (rotated when generating).
 *
 * @return array
 */
function bt_catalog_brands() {
	return array(
		'power-tools'    => array( 'Bosch', 'Makita', 'DeWalt', 'Ronix', 'آروا', 'توسن' ),
		'cordless-tools' => array( 'Bosch', 'Makita', 'DeWalt', 'Ronix', 'آروا' ),
		'hand-tools'     => array( 'Ronix', 'DeWalt', 'توسن', 'آروا', 'Stanley' ),
		'hardware'       => array( 'توسن', 'Ronix', 'Stanley' ),
		'construction'   => array( 'Ronix', 'توسن', 'Bosch' ),
		'welding'        => array( 'آروا', 'Ronix', 'توسن' ),
		'safety'         => array( 'Ronix', 'توسن', '3M' ),
		'measuring'      => array( 'Bosch', 'Ronix', 'توسن', 'DeWalt' ),
		'fasteners'      => array( 'توسن', 'Ronix' ),
		'plumbing'       => array( 'Ronix', 'توسن', 'آروا' ),
		'garden'         => array( 'Ronix', 'توسن', 'آروا' ),
		'other'          => array( 'Ronix', 'توسن', 'آروا', 'Bosch' ),
	);
}

/**
 * One photo per category (more than one where the range is wide).
 *
 * @return array
 */
function bt_catalog_images() {
	return array(
		'power-tools'    => array( 'power-tools-1', 'power-tools-2' ),
		'cordless-tools' => array( 'cordless-tools-1' ),
		'hand-tools'     => array( 'hand-tools-1', 'hand-tools-2' ),
		'hardware'       => array( 'hardware-1' ),
		'construction'   => array( 'construction-1' ),
		'welding'        => array( 'welding-1' ),
		'safety'         => array( 'safety-1' ),
		'measuring'      => array( 'measuring-1' ),
		'fasteners'      => array( 'fasteners-1' ),
		'plumbing'       => array( 'plumbing-1' ),
		'garden'         => array( 'garden-1' ),
		'other'          => array( 'other-1' ),
	);
}

/**
 * The catalogue: category slug => list of [ product name, price in Toman ].
 *
 * @return array
 */
function bt_catalog_items() {
	return array(
		'power-tools'    => array(
			array( 'فرز آهنگری ۲۳۰ میلی‌متر', 6800000 ),
			array( 'فرز آهنگری ۱۸۰ میلی‌متر', 4950000 ),
			array( 'فرز مینی ۱۲۵ میلی‌متر', 2650000 ),
			array( 'دریل برقی ۱۳ میلی‌متر', 3250000 ),
			array( 'دریل برقی ۱۰ میلی‌متر', 2250000 ),
			array( 'دریل ستونی ۱۶ میلی‌متر', 18500000 ),
			array( 'اره چکشی برقی ۸۰۰ وات', 5450000 ),
			array( 'اره گردبر ۱۴۰۰ وات', 6950000 ),
			array( 'پولیشر برقی ۱۲۰۰ وات', 3950000 ),
			array( 'سنگ رومیزی ۲۵۰ میلی‌متر', 4350000 ),
			array( 'پیکور برقی ۱۵۰۰ وات', 12900000 ),
			array( 'سشوار صنعتی ۲۰۰۰ وات', 2850000 ),
			array( 'دریل میکسر ۱۰۵۰ وات', 3150000 ),
		),
		'cordless-tools' => array(
			array( 'دریل شارژی ۱۸ ولت ۱۳ میلی‌متر', 4850000 ),
			array( 'دریل شارژی ۱۲ ولت ۱۰ میلی‌متر', 2950000 ),
			array( 'پیچ‌گوشتی شارژی ۳.۶ ولت', 1250000 ),
			array( 'پیچ‌گوشتی شارژی ۱۲ ولت', 2450000 ),
			array( 'آچار بکس شارژی ۱/۲ اینچ', 6450000 ),
			array( 'فرز شارژی ۱۲۵ میلی‌متر', 5950000 ),
			array( 'اره گردبر شارژی ۱۸ ولت', 7850000 ),
			array( 'اره چکشی شارژی ۱۸ ولت', 6950000 ),
			array( 'چمن‌زن شارژی ۳۶ ولت', 9450000 ),
			array( 'دمنده شارژی ۱۸ ولت', 3250000 ),
			array( 'باتری شارژی ۱۸ ولت ۴ آمپرساعت', 2150000 ),
			array( 'شارژر سریع ۱۸ ولت', 1450000 ),
			array( 'پرچ‌کن شارژی ۳.۶ ولت', 1950000 ),
		),
		'hand-tools'     => array(
			array( 'ست آچار بکس ۴۰ پارچه کروم وانادیوم', 2980000 ),
			array( 'ست آچار بکس ۲۴ پارچه', 1850000 ),
			array( 'آچار بکس جغجغه‌ای ۱/۲ اینچ', 1250000 ),
			array( 'آچار فرانسه ۱۰ اینچ', 480000 ),
			array( 'ست آچار تخت و رینگی ۱۲ پارچه', 1950000 ),
			array( 'پیچ‌گوشتی دوطرفه ۶ پارچه', 420000 ),
			array( 'انبردست ۸ اینچ', 380000 ),
			array( 'دم‌باریک ۶ اینچ', 320000 ),
			array( 'چکش آهنگری ۵۰۰ گرم', 450000 ),
			array( 'چکش لاستیکی ۴۵۰ گرم', 290000 ),
			array( 'آچار آلن ۹ پارچه', 350000 ),
			array( 'قیچی آهن‌بر ۱۰ اینچ', 620000 ),
			array( 'ست پیچ‌گوشتی دقیق ۶ پارچه', 380000 ),
		),
		'hardware'       => array(
			array( 'لولا کتابی ۱۰۰ میلی‌متر (جفت)', 120000 ),
			array( 'لولا مخفی هیدرولیک', 380000 ),
			array( 'قفل رمزی درب', 850000 ),
			array( 'قفل سوئیچی درب', 520000 ),
			array( 'دستگیره آلومینیومی درب', 450000 ),
			array( 'ریل کشو ۴۵ سانتی‌متر', 320000 ),
			array( 'ریل کشو ۳۵ سانتی‌متر', 280000 ),
			array( 'چشمی درب برنجی', 95000 ),
			array( 'کلون درب ۸ اینچ', 210000 ),
			array( 'درب‌بر هیدرولیک', 690000 ),
			array( 'پیچ خودکار ۴×۳۰ (بسته ۵۰۰ عددی)', 180000 ),
			array( 'دستگیره درب ضد سرقت', 1250000 ),
		),
		'construction'   => array(
			array( 'ماله پروانه‌ای ۲۴ اینچ', 1850000 ),
			array( 'ماله دستی ۱۰ اینچ', 240000 ),
			array( 'ماله دندانه‌دار ۸ میلی‌متر', 260000 ),
			array( 'تراز ۸۰ سانتی‌متر', 450000 ),
			array( 'تراز لیزری خطی', 2950000 ),
			array( 'ویبره بتن ۱۵۰۰ وات', 8900000 ),
			array( 'میکسر رنگ ۱۰۵۰ وات', 2650000 ),
			array( 'شیارزن دیواربر ۳۰۰۰ وات', 7450000 ),
			array( 'قیچی آرماتور ۴۲ اینچ', 1250000 ),
			array( 'خم‌کن آرماتور ۱۶ میلی‌متر', 2450000 ),
			array( 'شمشه مگنزی ۲ متری', 680000 ),
			array( 'بتن‌کن برقی ۱۵۰۰ وات', 21000000 ),
		),
		'welding'        => array(
			array( 'اینورتر جوشکاری ۲۰۰ آمپر', 8450000 ),
			array( 'اینورتر جوشکاری ۲۵۰ آمپر', 11900000 ),
			array( 'دستگاه جوش CO2 ۲۵۰ آمپر', 32000000 ),
			array( 'ماسک جوش اتوماتیک', 1950000 ),
			array( 'ماسک جوش دستی', 250000 ),
			array( 'الکترود ۶۰۱۳ (بسته ۵ کیلویی)', 420000 ),
			array( 'الکترود ۷۰۱۸ (بسته ۵ کیلویی)', 520000 ),
			array( 'انبر الکترود ۵۰۰ آمپر', 380000 ),
			array( 'انبر اتصال بدنه ۳۰۰ آمپر', 290000 ),
			array( 'سیم جوش CO2 (قرقره ۱۵ کیلویی)', 1850000 ),
			array( 'دستکش جوشکاری چرمی', 260000 ),
			array( 'پایه کار جوشکاری تاشو', 2450000 ),
		),
		'safety'         => array(
			array( 'کلاه ایمنی صنعتی استاندارد', 320000 ),
			array( 'کلاه ایمنی با گوشی محافظ', 450000 ),
			array( 'عینک ایمنی ضد خش', 180000 ),
			array( 'ماسک تنفسی فیلتردار', 650000 ),
			array( 'ماسک گرد و غبار یکبار مصرف (بسته ۱۰ عددی)', 150000 ),
			array( 'دستکش ایمنی ضد برش', 220000 ),
			array( 'دستکش لاتکس صنعتی', 90000 ),
			array( 'گوشی محافظ صدا', 240000 ),
			array( 'کفش ایمنی سرپنجه فولادی', 1450000 ),
			array( 'جلیقه ایمنی شبرنگ', 260000 ),
			array( 'هارنس ایمنی کامل', 1950000 ),
			array( 'طناب ایمنی ۱۲ میلی‌متر (۱۰ متر)', 780000 ),
			array( 'پیش‌بند محافظ جوشکاری', 380000 ),
		),
		'measuring'      => array(
			array( 'متر لیزری ۴۰ متری', 1890000 ),
			array( 'متر لیزری ۸۰ متری', 3450000 ),
			array( 'متر پارچه‌ای ۵ متری', 65000 ),
			array( 'متر فلزی ۸ متری', 180000 ),
			array( 'کولیس دیجیتال ۱۵۰ میلی‌متر', 950000 ),
			array( 'کولیس ورنیه ۲۰۰ میلی‌متر', 780000 ),
			array( 'میکرومتر ۲۵ میلی‌متر', 1250000 ),
			array( 'گونیا مهندسی ۳۰ سانتی‌متر', 320000 ),
			array( 'زاویه‌سنج دیجیتال', 1150000 ),
			array( 'تراز دیجیتال ۴۰ سانتی‌متر', 1450000 ),
			array( 'گیج گام پیچ', 180000 ),
			array( 'دیواریاب دیجیتال', 2650000 ),
			array( 'متر لیزری ۶۰ متری با سه‌پایه', 2850000 ),
		),
		'fasteners'      => array(
			array( 'پیچ خشکه شش‌گوش M8×40 (بسته ۱۰۰ عددی)', 380000 ),
			array( 'پیچ خشکه شش‌گوش M10×50 (بسته ۵۰ عددی)', 420000 ),
			array( 'مهره شش‌گوش M8 (بسته ۲۰۰ عددی)', 260000 ),
			array( 'مهره شش‌گوش M10 (بسته ۱۰۰ عددی)', 290000 ),
			array( 'واشر تخت M8 (بسته ۵۰۰ عددی)', 180000 ),
			array( 'واشر فنری M10 (بسته ۲۰۰ عددی)', 150000 ),
			array( 'پیچ خودکار سرلنگر ۴×۲۵ (بسته ۱۰۰۰ عددی)', 320000 ),
			array( 'پیچ ام‌دی‌اف ۴×۵۰ (بسته ۵۰۰ عددی)', 280000 ),
			array( 'رول‌پلاک ۸ میلی‌متر (بسته ۱۰۰ عددی)', 120000 ),
			array( 'پیچ متریک M12×60 (بسته ۲۵ عددی)', 295000 ),
			array( 'بست فلزی لوله ۱/۲ اینچ (بسته ۵۰ عددی)', 190000 ),
			array( 'پیچ آلن سر گرد M6×25 (بسته ۱۰۰ عددی)', 340000 ),
		),
		'plumbing'       => array(
			array( 'آچار لوله‌گیر ۱۴ اینچ', 980000 ),
			array( 'آچار لوله‌گیر ۱۸ اینچ', 1450000 ),
			array( 'آچار لوله‌گیر زنجیری ۱۲ اینچ', 1850000 ),
			array( 'پرس لوله مسی دستی', 3250000 ),
			array( 'شیر توپی برنجی ۳/۴ اینچ', 320000 ),
			array( 'شیر توپی برنجی ۱ اینچ', 450000 ),
			array( 'شیر یکطرفه ۱/۲ اینچ', 180000 ),
			array( 'اتصال مسی ۱۵ میلی‌متر (بسته ۱۰ عددی)', 380000 ),
			array( 'سه‌راهی پلی‌پروپیلن ۲۵ میلی‌متر', 65000 ),
			array( 'لوله پلی‌پروپیلن ۲۵ میلی‌متر (شاخه ۴ متری)', 280000 ),
			array( 'چسب لوله PVC ۲۵۰ گرمی', 95000 ),
			array( 'شیلنگ آب بهداشتی ۱/۲ اینچ (۱۰ متری)', 220000 ),
		),
		'garden'         => array(
			array( 'قیچی باغبانی حرفه‌ای', 480000 ),
			array( 'قیچی چمن‌زنی دستی', 320000 ),
			array( 'اره باغبانی تاشو', 390000 ),
			array( 'بیل دستی باغبانی', 280000 ),
			array( 'شن‌کش باغبانی', 340000 ),
			array( 'کلنگ باغبانی', 420000 ),
			array( 'آب‌پاش پلاستیکی ۵ لیتری', 180000 ),
			array( 'شیلنگ آبیاری ۱/۲ اینچ (۲۵ متر)', 650000 ),
			array( 'سرشیلنگ برنجی ۵ کاره', 280000 ),
			array( 'دستکش باغبانی ضد آب', 110000 ),
			array( 'قیچی پرچین برقی ۶۰۰ وات', 4850000 ),
			array( 'چمن‌زن برقی ۱۰۰۰ وات', 5950000 ),
		),
		'other'          => array(
			array( 'جعبه ابزار فلزی ۲۰ اینچ', 950000 ),
			array( 'کیف ابزار پارچه‌ای ۱۶ اینچ', 480000 ),
			array( 'نردبان آلومینیومی ۷ پله', 4250000 ),
			array( 'چراغ کار LED شارژی ۳۰ وات', 780000 ),
			array( 'سه‌پایه نورافکن ۵۰ وات', 1250000 ),
			array( 'گریس‌پمپ دستی ۵۰۰ گرمی', 620000 ),
			array( 'کارتون ابزار ۴ طبقه', 2850000 ),
			array( 'ست ۱۰۰ پارچه پیچ‌گوشتی و بیت', 890000 ),
			array( 'بخاری کارگاهی ۳ کیلووات', 3950000 ),
			array( 'ترازوی دیجیتال ۵۰ کیلوگرمی', 1150000 ),
			array( 'کمپرسور باد ۲۴ لیتری', 9450000 ),
			array( 'پمپ باد دیجیتال شارژی', 1350000 ),
			array( 'زنجیر و قفل ابزار', 420000 ),
		),
	);
}

/**
 * Build the final product list: names, SKU, brand, prices, stock and the base
 * photo to derive the product image from.
 *
 * @return array
 */
function bt_catalog_products() {
	$items    = bt_catalog_items();
	$brands   = bt_catalog_brands();
	$images   = bt_catalog_images();
	$prefixes = bt_catalog_prefixes();
	$products = array();
	$counter  = 0;

	foreach ( $items as $category => $rows ) {
		$category_brands = isset( $brands[ $category ] ) ? $brands[ $category ] : array( 'Ronix' );
		$category_images = isset( $images[ $category ] ) ? $images[ $category ] : array( 'other-1' );
		$prefix          = isset( $prefixes[ $category ] ) ? $prefixes[ $category ] : 'BT';

		foreach ( $rows as $index => $row ) {
			$counter++;

			$name  = $row[0];
			$price = (int) $row[1];

			/* Deterministic variety: no random() so a re-import stays stable. */
			$brand      = $category_brands[ $index % count( $category_brands ) ];
			$model      = $prefix . '-' . ( 100 + $index + 1 );
			$on_sale    = ( 0 === ( $counter + $index ) % 3 );
			$sale_price = $on_sale ? (int) round( $price * ( 0.76 + ( ( $index % 5 ) * 0.04 ) ) / 10000 ) * 10000 : 0;
			$out_stock  = ( 0 === ( $counter + $index ) % 13 );
			$stock      = $out_stock ? 0 : ( 4 + ( ( $counter * 7 + $index * 3 ) % 55 ) );
			$sales      = ( $counter * 13 + $index * 7 ) % 90;

			/* Publish dates spread over the past ten months and mixed across
			   categories (hash instead of counter order), so «جدیدترین» and
			   «تخفیف‌ها» show a varied selection rather than one category. */
			$age_days = ( ( $counter * 61 ) % 150 ) * 2;

			$products[] = array(
				'name'       => $name,
				'date'       => gmdate( 'Y-m-d H:i:s', time() - ( $age_days * DAY_IN_SECONDS ) ),
				'base_name'  => $name,
				'model'      => $model,
				'sku'        => $model,
				'brand'      => $brand,
				'category'   => $category,
				'regular'    => $price,
				'sale'       => $sale_price,
				'stock'      => $stock,
				'total_sales' => $sales,
				'featured'   => ( 0 === $counter % 17 ),
				'image_base' => $category_images[ $index % count( $category_images ) ],
				'image_variant' => $counter % 8,
			);
		}
	}

	return $products;
}

/**
 * Short description for a catalogue product.
 *
 * @param array $product Product row from bt_catalog_products().
 * @return string
 */
function bt_catalog_excerpt( $product ) {
	$category = get_term_by( 'slug', $product['category'], 'product_cat' );
	$category_name = $category ? $category->name : 'ابزارآلات';

	return sprintf(
		'%1$s مدل %2$s از برند %3$s؛ مناسب استفاده حرفه‌ای و نیمه‌حرفه‌ای، با ضمانت اصالت کالا، ارسال سریع و پشتیبانی پس از فروش.',
		$product['base_name'],
		$product['model'],
		$product['brand']
	);
}

/**
 * Full description for a catalogue product.
 *
 * @param array $product Product row from bt_catalog_products().
 * @return string
 */
function bt_catalog_description( $product ) {
	$category      = get_term_by( 'slug', $product['category'], 'product_cat' );
	$category_name = $category ? $category->name : 'ابزارآلات';

	return sprintf(
		"<p>%1\$s یکی از محصولات پرفروش دسته «%2\$s» است که توسط %3\$s تولید و برای استفاده روزمره در کارگاه، پروژه‌های ساختمانی و مصارف خانگی عرضه شده است. طراحی بدنه، تعادل وزن و کیفیت قطعات مصرفی، این محصول را به گزینه‌ای اقتصادی و بادوام تبدیل می‌کند.</p>\n" .
		"<h2>مشخصات فنی</h2>\n<ul>\n<li>برند: %3\$s</li>\n<li>مدل: %4\$s</li>\n<li>دسته‌بندی: %2\$s</li>\n<li>گارانتی: ۱۲ ماه ضمانت خدمات</li>\n<li>اصالت کالا: تضمین‌شده</li>\n</ul>\n" .
		"<h2>نکات خرید</h2>\n<p>پیش از خرید، مشخصات فنی محصول را با نیاز کار خود مقایسه کنید. اگر در انتخاب مدل مناسب شک دارید، با کارشناسان فروشگاه تماس بگیرید تا بر اساس میزان استفاده و بودجه شما، بهترین گزینه پیشنهاد شود.</p>\n" .
		"<h2>ارسال و خدمات</h2>\n<p>ارسال به سراسر ایران انجام می‌شود و امکان پرداخت در محل برای سفارش‌های واجد شرایط فراهم است. برای مشاهده شرایط کامل به صفحه «شرایط ارسال کالا» مراجعه کنید.</p>",
		esc_html( $product['base_name'] ),
		esc_html( $category_name ),
		esc_html( $product['brand'] ),
		esc_html( $product['sku'] )
	);
}
