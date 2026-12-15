<?php
/**
 * Customizer integration (branding, colours, header/footer shortcuts).
 *
 * All values are stored inside the same theme option array, so the settings
 * page and the Customizer always stay in sync.
 *
 * @package Bagheri_Tools
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register customizer controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @return void
 */
function bt_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport        = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport = 'postMessage';

	$wp_customize->add_panel(
		'bt_panel',
		array(
			'title'       => esc_html__( 'پوسته ابزار و یراق باقری', 'bagheri-tools' ),
			'description' => esc_html__( 'تنظیمات سریع رنگ‌ها و اطلاعات تماس. برای گزینه‌های کامل (اسلایدر، بنرها، برندها و…) از پیشخوان ← نمایش ← تنظیمات پوسته استفاده کنید.', 'bagheri-tools' ),
			'priority'    => 20,
		)
	);

	$wp_customize->add_section(
		'bt_colors',
		array(
			'title' => esc_html__( 'رنگ‌های برند', 'bagheri-tools' ),
			'panel' => 'bt_panel',
		)
	);

	$colors = array(
		'primary_color' => esc_html__( 'رنگ اصلی (سرمه‌ای/ذغالی)', 'bagheri-tools' ),
		'accent_color'  => esc_html__( 'رنگ تأکیدی (نارنجی صنعتی)', 'bagheri-tools' ),
	);

	foreach ( $colors as $key => $label ) {
		$wp_customize->add_setting(
			BT_OPTION . '[' . $key . ']',
			array(
				'type'              => 'option',
				'default'           => bt_defaults()[ $key ],
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				'bt_' . $key,
				array(
					'label'   => $label,
					'section' => 'bt_colors',
					'settings' => BT_OPTION . '[' . $key . ']',
				)
			)
		);
	}

	$wp_customize->add_section(
		'bt_contact',
		array(
			'title' => esc_html__( 'اطلاعات تماس', 'bagheri-tools' ),
			'panel' => 'bt_panel',
		)
	);

	$texts = array(
		'phone'   => array( 'label' => esc_html__( 'تلفن', 'bagheri-tools' ), 'type' => 'text' ),
		'mobile'  => array( 'label' => esc_html__( 'موبایل', 'bagheri-tools' ), 'type' => 'text' ),
		'email'   => array( 'label' => esc_html__( 'ایمیل', 'bagheri-tools' ), 'type' => 'email' ),
		'address' => array( 'label' => esc_html__( 'آدرس', 'bagheri-tools' ), 'type' => 'textarea' ),
	);

	foreach ( $texts as $key => $data ) {
		$wp_customize->add_setting(
			BT_OPTION . '[' . $key . ']',
			array(
				'type'              => 'option',
				'default'           => bt_defaults()[ $key ],
				'sanitize_callback' => 'email' === $data['type'] ? 'sanitize_email' : 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			'bt_' . $key,
			array(
				'label'   => $data['label'],
				'section' => 'bt_contact',
				'settings' => BT_OPTION . '[' . $key . ']',
				'type'    => $data['type'],
			)
		);
	}

	$wp_customize->add_section(
		'bt_footer_section',
		array(
			'title' => esc_html__( 'فوتر', 'bagheri-tools' ),
			'panel' => 'bt_panel',
		)
	);

	$wp_customize->add_setting(
		BT_OPTION . '[footer_copyright]',
		array(
			'type'              => 'option',
			'default'           => bt_defaults()['footer_copyright'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'bt_footer_copyright',
		array(
			'label'   => esc_html__( 'متن کپی‌رایت', 'bagheri-tools' ),
			'section' => 'bt_footer_section',
			'settings' => BT_OPTION . '[footer_copyright]',
			'type'    => 'text',
		)
	);

	if ( $wp_customize->get_section( 'title_tagline' ) ) {
		$wp_customize->get_section( 'title_tagline' )->title = esc_html__( 'لوگو، نام سایت و فاوآیکون', 'bagheri-tools' );
	}
}
add_action( 'customize_register', 'bt_customize_register' );

/**
 * Live preview helper for the site title.
 *
 * @return void
 */
function bt_customize_preview_js() {
	wp_enqueue_script(
		'bt-customizer',
		BT_URI . 'assets/js/customizer.js',
		array( 'customize-preview' ),
		BT_VERSION,
		true
	);
}
add_action( 'customize_preview_init', 'bt_customize_preview_js' );
