<?php
/**
 * Shop toolbar: result count, mobile filter button, grid/list switch.
 *
 * Hooked to woocommerce_before_shop_loop.
 *
 * @package Bagheri_Tools
 */

if ( ! bt_is_wc() ) {
	return;
}
// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only sorting value.
$bt_orderby = isset( $_GET['orderby'] ) ? sanitize_text_field( wp_unslash( $_GET['orderby'] ) ) : '';

$bt_sort_options = array(
	'menu_order' => esc_html__( 'پیش‌فرض فروشگاه', 'bagheri-tools' ),
	'popularity' => esc_html__( 'پرفروش‌ترین', 'bagheri-tools' ),
	'rating'     => esc_html__( 'بیشترین امتیاز', 'bagheri-tools' ),
	'date'       => esc_html__( 'جدیدترین', 'bagheri-tools' ),
	'price'      => esc_html__( 'ارزان‌ترین', 'bagheri-tools' ),
	'price-desc' => esc_html__( 'گران‌ترین', 'bagheri-tools' ),
);
?>
<div class="bt-shop-toolbar">
	<span class="bt-shop-toolbar__count"><?php echo esc_html( bt_found_posts_text() ); ?></span>

	<div class="bt-shop-toolbar__actions">
		<label class="bt-sr-only" for="bt-ordering"><?php esc_html_e( 'ترتیب نمایش محصولات', 'bagheri-tools' ); ?></label>
		<select id="bt-ordering" class="bt-ordering" data-bt-ordering>
			<?php foreach ( $bt_sort_options as $bt_value => $bt_label ) : ?>
				<option value="<?php echo esc_attr( $bt_value ); ?>" <?php selected( $bt_orderby, $bt_value ); ?>><?php echo esc_html( $bt_label ); ?></option>
			<?php endforeach; ?>
		</select>

		<?php if ( ! empty( bt_options()['show_shop_filters'] ) ) : ?>
			<button type="button" class="bt-btn bt-btn--outline bt-btn--sm bt-shop-toolbar__filter" data-bt-filters-open>
				<?php bt_icon( 'filter', array( 'size' => 18 ) ); ?>
				<?php esc_html_e( 'فیلترها', 'bagheri-tools' ); ?>
			</button>
		<?php endif; ?>

		<div class="bt-view-switch" role="group" aria-label="<?php esc_attr_e( 'حالت نمایش محصولات', 'bagheri-tools' ); ?>">
			<button type="button" class="bt-view-switch__btn is-active" data-bt-view="grid" aria-pressed="true" aria-label="<?php esc_attr_e( 'نمایش شبکه‌ای', 'bagheri-tools' ); ?>">
				<?php bt_icon( 'grid', array( 'size' => 18 ) ); ?>
			</button>
			<button type="button" class="bt-view-switch__btn" data-bt-view="list" aria-pressed="false" aria-label="<?php esc_attr_e( 'نمایش لیستی', 'bagheri-tools' ); ?>">
				<?php bt_icon( 'list', array( 'size' => 18 ) ); ?>
			</button>
		</div>
	</div>
</div>
