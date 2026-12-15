# راهنمای توسعه‌دهنده

این راهنما برای کسی است که می‌خواهد پوسته را تغییر دهد، با پوسته فرزند توسعه بدهد یا هوک‌های پوسته را بشناسد.

## ۱. ساختار پوشه‌ها

```
bagheri-tools/
├── style.css                  هدر پوسته و استایل‌های پایه
├── functions.php              بارگذاری ماژول‌ها + ثابت‌ها
├── screenshot.png             ۱۲۰۰×۹۰۰
├── readme.txt
├── docs/                      همین راهنماها (فارسی)
├── assets/
│   ├── css/  fonts.css, main.css, rtl.css, woocommerce.css, editor.css, admin.css
│   ├── js/   main.js, admin.js, customizer.js
│   ├── images/ تصاویر پیش‌فرض اسلایدر و بنر + images/demo/ (عکس محصولات و مقالات نمونه)
│   └── fonts/ Vazirmatn-*.woff2 + OFL.txt
├── inc/
│   ├── setup.php              supports، اندازه تصاویر، منوها، سایدبارها
│   ├── enqueue.php            بارگذاری شرطی دارایی‌ها + متغیرهای CSS
│   ├── theme-options.php      پنل تنظیمات (Settings API) + پاک‌سازی
│   ├── icons.php              ~۶۰ آیکون SVG درون‌خطی
│   ├── template-functions.php توابع کمکی (تاریخ شمسی، ارقام فارسی، بردکرامب، …)
│   ├── jalali.php             تبدیل تقویم جلالی با فیلتر date_i18n
│   ├── woocommerce.php        همه سفارشی‌سازی‌های ووکامرس با هوک/فیلتر
│   ├── wishlist.php           علاقه‌مندی‌ها (AJAX + Endpoint حساب)
│   ├── search.php             جست‌وجوی زنده AJAX
│   ├── shortcodes.php         شورت‌کدهای محتوا
│   ├── schema.php             اسکیمای Product/Organization/Article
│   ├── contact.php            فرم تماس با ما (nonce + اعتبارسنجی)
│   ├── demo-content.php       داده‌های ساختاری: دسته‌بندی‌ها، برگه‌ها، ابزار تک‌مرحله‌ای
│   ├── demo-import.php        نصب اطلاعات نمونه: محصولات، مقالات، عکس‌ها، منوها، تنظیمات
│   ├── customizer.php         تنظیمات سفارشی‌ساز
│   └── security.php           سخت‌سازی‌های کوچک
├── template-parts/
│   ├── header/    topbar, main-header, nav, mega-menu, mini-cart, mobile-nav
│   ├── home/      hero-slider, categories, product-section, banners, special, brands, features, posts
│   ├── shop/      filters, toolbar
│   ├── product/   trust
│   ├── components/page-header, post-card, contact-form, empty-section, wc-required
│   └── footer/    main, bottom, mobile-bar
├── page-templates/  contact.php (تماس با ما) , faq.php (سوالات متداول)
└── languages/       محل قرارگیری فایل‌های ترجمه

> پوشه `woocommerce/` وجود ندارد: پوسته هیچ فایل قالبی از ووکامرس را بازنویسی نکرده است.
```

**اصل مهم:** پوسته هیچ فایل قالبی از ووکامرس را بازنویسی نکرده است؛ همه تغییرات با `add_action` / `add_filter` انجام شده‌اند تا با به‌روزرسانی ووکامرس نشکنند.

## ۲. ثابت‌ها و کلیدها

| مورد | مقدار |
|------|--------|
| نسخه | `BT_VERSION` |
| مسیر / آدرس | `BT_DIR` / `BT_URI` |
| کلید تنظیمات | `bagheri_tools_options` |
| nonce آجاکس | `bt_ajax` |
| namespace REST | `bagheri-tools/v1` |
| صفحه تنظیمات | `themes.php?page=bagheri-tools` |
| Text domain | `bagheri-tools` |
| گزینه نصب دمو | `bt_demo_imported` (زمان نصب)، `bt_demo_import_ids` (شناسه‌های ساخته‌شده)، `bt_demo_auto` (`off` = خاموش) |

### هوک‌ها و فیلترهای اطلاعات نمونه

| هوک | نوع | کاربرد |
|-----|-----|---------|
| `bt_demo_auto_install` | filter (bool) | خاموش کردن نصب خودکار: `add_filter( 'bt_demo_auto_install', '__return_false' );` |
| `admin_post_bt_install_demo` | action | اجرای دستی نصب (دکمه زبانه ابزار راه‌اندازی) |
| `admin_post_bt_remove_demo` | action | حذف فقط داده‌های ساخته‌شده توسط پوسته |

داده‌های دمو در توابع `bt_demo_products()`، `bt_demo_posts()` و `bt_default_pages()` نگه‌داری می‌شوند. برای جایگزینی محتوای نمونه با محتوای خودتان، همین توابع را در پوسته فرزند بازنویسی کنید (توابع داخل `function_exists` نیستند، پس با فیلتر `bt_default_options` و توابع سفارشی کار کنید یا فایل را در پوسته فرزند بازنویسی کنید).

## ۳. CSS Variables

رنگ‌ها به‌صورت متغیر CSS از تنظیمات پوسته تزریق می‌شوند:

```css
:root {
  --bt-primary: #16202c;      /* سرمه‌ای تیره */
  --bt-accent: #f97316;       /* نارنجی صنعتی */
  --bt-accent-dark: #e2600a;
  --bt-ink: #26303c;
  --bt-line: #e5e9ef;
  --bt-bg-soft: #f6f7f9;
  --bt-radius: 14px;
  --bt-radius-sm: 9px;
}
```

برای تغییر موقت، در پوسته فرزند همین متغیرها را بازنویسی کنید؛ برای تغییر دائم از تنظیمات پوسته استفاده کنید.

## ۴. فیلترها و هوک‌های قابل استفاده

| هوک | نوع | کاربرد |
|-----|-----|--------|
| `bt_default_options` | filter | تغییر مقادیر پیش‌فرض تنظیمات پوسته |
| `bt_option_fields` | filter | افزودن فیلد به پنل تنظیمات (به‌همراه پاک‌سازی خودکار بر اساس `type`) |
| `bt_home_features` | filter | تغییر چهار مزیت فروشگاه در صفحه اصلی |
| `bt_icons` | filter | افزودن/تغییر آیکون‌های SVG |
| `bt_needs_wc_styles` | filter | اجبار به بارگذاری `woocommerce.css` در صفحه‌های دلخواه |
| `bt_print_schema` | filter | خاموش کردن اسکیمای پوسته (مثلاً وقتی افزونه سئو اسکیما می‌سازد) |

نمونه افزودن یک فیلد تنظیمات از پوسته فرزند:

```php
add_filter( 'bt_option_fields', function ( $fields ) {
	$fields['general'][] = array(
		'path'  => array( 'my_custom_text' ),
		'type'  => 'text',
		'label' => 'متن سفارشی من',
	);
	return $fields;
} );

// سپس در قالب فرزند:
echo esc_html( bt_opt( 'my_custom_text' ) );
```

## ۵. توابع کمکی پرکاربرد

| تابع | کار |
|------|-----|
| `bt_opt( $key, $default )` | خواندن یک گزینه پوسته |
| `bt_icon( $name, $args )` | چاپ آیکون SVG |
| `bt_persian_digits( $string )` | تبدیل ارقام لاتین به فارسی |
| `bt_persian_digits_html( $html )` | همان کار، ایمن برای رشته‌های HTML (بدون خراب کردن موجودیت‌ها) |
| `bt_jalali_date( $type, $post_id )` | تاریخ شمسی (`date` / `time` / `datetime`) |
| `bt_breadcrumbs()` | بردکرامب با اسکیمای BreadcrumbList |
| `bt_pagination()` | صفحه‌بندی هماهنگ با طراحی |
| `bt_picture( $attachment_id, $size )` | تصویر با پشتیبانی WebP و `loading="lazy"` |
| `bt_wishlist_count()` | تعداد علاقه‌مندی‌ها |

## ۶. پوسته فرزند

1. پوشه `bagheri-tools-child` بسازید با فایل `style.css`:

```css
/*
Theme Name: Bagheri Tools Child
Template: bagheri-tools
Version: 1.1.0
*/
```

2. فایل `functions.php`:

```php
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'bagheri-tools-child',
		get_stylesheet_directory_uri() . '/style.css',
		array( 'bagheri-tools' ),
		wp_get_theme()->get( 'Version' )
	);
}, 20 );
```

3. فعال‌سازی از **نمایش ← پوسته‌ها**.

برای بازنویسی ظاهر یک بخش، فایل قالب را در پوسته فرزند با همان مسیر کپی کنید، مثلاً `template-parts/home/hero-slider.php`.

## ۷. کارایی

* `woocommerce.css` فقط در صفحه‌های فروشگاهی بارگذاری می‌شود (`bt_needs_wc_styles()`).
* JavaScript در فوتر و بدون jQuery نوشته شده است.
* تصاویر `lazy`، فونت با `preload`، و آیکون‌ها SVG درون‌خطی (بدون درخواست اضافی).
* هیچ کتابخانه خارجی (اسلایدر، آیکون، فونت) بارگذاری نمی‌شود.

## ۸. امنیت

* همه فرم‌ها `nonce` دارند (`bt_ajax`، `bt_contact_form`، `bt_wishlist`).
* در پنل تنظیمات: بررسی `current_user_can( 'manage_options' )` + `settings_fields()`.
* در آجاکس: `check_ajax_referer()`.
* همه خروجی‌ها با `esc_html`، `esc_attr`، `esc_url`، `wp_kses_post` پاک‌سازی می‌شوند.
* ورودی‌ها با `sanitize_text_field`، `sanitize_hex_color`، `absint`، `esc_url_raw` پاک‌سازی می‌شوند.

## ۹. ترجمه

همه رشته‌های متنی با text domain `bagheri-tools` و توابع `__()` / `esc_html_e()` نوشته شده‌اند. فایل ترجمه را با Poedit بسازید و در `languages/bagheri-tools-fa_IR.po/.mo` قرار دهید. (پوسته به‌صورت پیش‌فرض فارسی است و نیازی به ترجمه ندارد.)
