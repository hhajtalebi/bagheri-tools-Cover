<?php
/**
 * Store advantages strip.
 *
 * @package Bagheri_Tools
 */

$bt_features = array(
	array(
		'icon'  => 'shield',
		'title' => esc_html__( 'تضمین اصالت کالا', 'bagheri-tools' ),
		'text'  => esc_html__( 'کالای اصل با ضمانت بازگشت', 'bagheri-tools' ),
	),
	array(
		'icon'  => 'truck',
		'title' => esc_html__( 'ارسال سریع سفارش', 'bagheri-tools' ),
		'text'  => esc_html__( 'ارسال به سراسر ایران', 'bagheri-tools' ),
	),
	array(
		'icon'  => 'support',
		'title' => esc_html__( 'پشتیبانی و مشاوره', 'bagheri-tools' ),
		'text'  => esc_html__( 'راهنمایی تخصصی انتخاب ابزار', 'bagheri-tools' ),
	),
	array(
		'icon'  => 'card',
		'title' => esc_html__( 'پرداخت امن', 'bagheri-tools' ),
		'text'  => esc_html__( 'درگاه بانکی معتبر', 'bagheri-tools' ),
	),
	array(
		'icon'  => 'award',
		'title' => esc_html__( 'تضمین کیفیت', 'bagheri-tools' ),
		'text'  => esc_html__( 'انتخاب کالا با بررسی فنی', 'bagheri-tools' ),
	),
);

/**
 * Filter the home page feature boxes.
 *
 * @param array $bt_features Features.
 */
$bt_features = apply_filters( 'bt_home_features', $bt_features );
?>
<section class="bt-section bt-section--features">
	<div class="bt-container">
		<div class="bt-features">
			<?php foreach ( $bt_features as $bt_feature ) : ?>
				<div class="bt-feature">
					<span class="bt-feature__icon">
						<?php bt_icon( $bt_feature['icon'], array( 'size' => 26 ) ); ?>
					</span>
					<div class="bt-feature__body">
						<h3 class="bt-feature__title"><?php echo esc_html( $bt_feature['title'] ); ?></h3>
						<p class="bt-feature__text"><?php echo esc_html( $bt_feature['text'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
