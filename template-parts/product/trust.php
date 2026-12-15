<?php
/**
 * Trust / service boxes under the single product buy box.
 *
 * @package Bagheri_Tools
 */

$bt_items = array(
	array(
		'icon'  => 'shield',
		'title' => esc_html__( 'ضمانت اصالت کالا', 'bagheri-tools' ),
		'text'  => esc_html__( 'کالای اورجینال با ضمانت بازگشت', 'bagheri-tools' ),
	),
	array(
		'icon'  => 'truck',
		'title' => esc_html__( 'ارسال سریع', 'bagheri-tools' ),
		'text'  => esc_html__( 'ارسال به سراسر ایران', 'bagheri-tools' ),
	),
	array(
		'icon'  => 'support',
		'title' => esc_html__( 'مشاوره تخصصی', 'bagheri-tools' ),
		'text'  => esc_html__( 'پاسخ کارشناس در ساعات کاری', 'bagheri-tools' ),
	),
	array(
		'icon'  => 'card',
		'title' => esc_html__( 'پرداخت امن', 'bagheri-tools' ),
		'text'  => esc_html__( 'درگاه بانکی معتبر', 'bagheri-tools' ),
	),
);
?>
<div class="bt-product-trust">
	<?php foreach ( $bt_items as $bt_item ) : ?>
		<div class="bt-product-trust__item">
			<span class="bt-product-trust__icon"><?php bt_icon( $bt_item['icon'], array( 'size' => 22 ) ); ?></span>
			<span class="bt-product-trust__body">
				<strong><?php echo esc_html( $bt_item['title'] ); ?></strong>
				<small><?php echo esc_html( $bt_item['text'] ); ?></small>
			</span>
		</div>
	<?php endforeach; ?>
</div>
