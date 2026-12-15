<?php
/**
 * Shop filter panel — powered by real WooCommerce/WP queries.
 *
 * Supported parameters:
 *  - min_price / max_price (handled natively by WooCommerce)
 *  - bt_brand             (brand taxonomy)
 *  - bt_stock=instock     (in-stock products only)
 *  - bt_sale=1            (on-sale products only)
 *
 * @package Bagheri_Tools
 */

if ( ! bt_is_wc() ) {
	return;
}

// phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only public filters.
$bt_active_brand = isset( $_GET['bt_brand'] ) ? sanitize_title( wp_unslash( $_GET['bt_brand'] ) ) : '';
$bt_active_stock = isset( $_GET['bt_stock'] ) ? sanitize_key( wp_unslash( $_GET['bt_stock'] ) ) : '';
$bt_active_sale  = isset( $_GET['bt_sale'] ) ? sanitize_key( wp_unslash( $_GET['bt_sale'] ) ) : '';
$bt_min_raw     = isset( $_GET['min_price'] ) ? preg_replace( '/[^0-9]/', '', bt_to_latin_digits( wp_unslash( $_GET['min_price'] ) ) ) : '';
$bt_max_raw     = isset( $_GET['max_price'] ) ? preg_replace( '/[^0-9]/', '', bt_to_latin_digits( wp_unslash( $_GET['max_price'] ) ) ) : '';
$bt_min_price   = min( 1000000000000, absint( $bt_min_raw ) );
$bt_max_price   = min( 1000000000000, absint( $bt_max_raw ) );
$bt_orderby_raw = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : '';
$bt_orderby     = in_array( $bt_orderby_raw, array( 'menu_order', 'popularity', 'rating', 'date', 'price', 'price-desc' ), true ) ? $bt_orderby_raw : '';
// phpcs:enable WordPress.Security.NonceVerification.Recommended

/* Base URL of the current archive (filters always submit here). */
if ( is_product_taxonomy() ) {
	$bt_queried = get_queried_object();
	$bt_form_url = $bt_queried instanceof WP_Term ? get_term_link( $bt_queried ) : bt_shop_url();
} else {
	$bt_form_url = bt_shop_url();
}

if ( is_wp_error( $bt_form_url ) ) {
	$bt_form_url = bt_shop_url();
}

$bt_cats      = bt_product_categories( 30, 'name' );
$bt_brands    = bt_brand_terms();
$bt_current   = is_product_taxonomy() && get_queried_object() instanceof WP_Term ? get_queried_object()->term_id : 0;

/* Price bounds from the product lookup table. */
$bt_bounds = bt_price_bounds();
?>
<div class="bt-filters" data-bt-filters>

	<div class="bt-filters__head">
		<h2 class="bt-filters__title">
			<?php bt_icon( 'filter', array( 'size' => 20 ) ); ?>
			<?php esc_html_e( 'فیلتر محصولات', 'bagheri-tools' ); ?>
		</h2>
		<button type="button" class="bt-filters__close" data-bt-filters-close aria-label="<?php esc_attr_e( 'بستن فیلترها', 'bagheri-tools' ); ?>">
			<?php bt_icon( 'close', array( 'size' => 20 ) ); ?>
		</button>
	</div>

	<?php if ( bt_has_active_filters() ) : ?>
		<div class="bt-filters__active">
			<?php foreach ( bt_active_filter_chips() as $bt_chip ) : ?>
				<a class="bt-chip" href="<?php echo esc_url( $bt_chip['remove'] ); ?>">
					<span><?php echo esc_html( $bt_chip['label'] ); ?></span>
					<?php bt_icon( 'close', array( 'size' => 12 ) ); ?>
				</a>
			<?php endforeach; ?>
			<a class="bt-filters__reset" href="<?php echo esc_url( $bt_form_url ); ?>"><?php esc_html_e( 'حذف همه فیلترها', 'bagheri-tools' ); ?></a>
		</div>
	<?php endif; ?>

	<?php if ( $bt_cats ) : ?>
		<div class="bt-filter-group">
			<h3 class="bt-filter-group__title"><?php esc_html_e( 'دسته‌بندی', 'bagheri-tools' ); ?></h3>
			<ul class="bt-filter-list">
				<li>
					<a class="<?php echo is_shop() ? 'is-active' : ''; ?>" href="<?php echo esc_url( bt_shop_url() ); ?>"><?php esc_html_e( 'همه محصولات', 'bagheri-tools' ); ?></a>
				</li>
				<?php foreach ( $bt_cats as $bt_cat ) : ?>
					<li>
						<a class="<?php echo (int) $bt_cat->term_id === (int) $bt_current ? 'is-active' : ''; ?>"
							href="<?php echo esc_url( add_query_arg( bt_filter_query_args_except( 'cat' ), get_term_link( $bt_cat ) ) ); ?>">
							<?php echo esc_html( $bt_cat->name ); ?>
							<?php if ( (int) $bt_cat->count > 0 ) : ?>
								<span class="bt-filter-list__count"><?php echo esc_html( bt_persian_digits( $bt_cat->count ) ); ?></span>
							<?php endif; ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<?php if ( $bt_brands ) : ?>
		<div class="bt-filter-group">
			<h3 class="bt-filter-group__title"><?php esc_html_e( 'برند', 'bagheri-tools' ); ?></h3>
			<ul class="bt-filter-list bt-filter-list--brands">
				<li>
					<a class="<?php echo $bt_active_brand ? '' : 'is-active'; ?>" href="<?php echo esc_url( add_query_arg( bt_filter_query_args_except( 'bt_brand' ), $bt_form_url ) ); ?>"><?php esc_html_e( 'همه برندها', 'bagheri-tools' ); ?></a>
				</li>
				<?php foreach ( $bt_brands as $bt_brand ) : ?>
					<li>
						<a class="<?php echo $bt_active_brand === $bt_brand->slug ? 'is-active' : ''; ?>"
							href="<?php echo esc_url( add_query_arg( array_merge( bt_filter_query_args_except( 'bt_brand' ), array( 'bt_brand' => $bt_brand->slug ) ), $bt_form_url ) ); ?>">
							<?php echo esc_html( $bt_brand->name ); ?>
							<span class="bt-filter-list__count"><?php echo esc_html( bt_persian_digits( $bt_brand->count ) ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<form method="get" action="<?php echo esc_url( $bt_form_url ); ?>" class="bt-filters__form" data-bt-filter-form>
		<?php if ( $bt_orderby ) : ?>
			<input type="hidden" name="orderby" value="<?php echo esc_attr( $bt_orderby ); ?>">
		<?php endif; ?>

		<?php if ( ! $bt_brands ) : ?>
			<div class="bt-filter-group">
				<h3 class="bt-filter-group__title"><?php esc_html_e( 'برند', 'bagheri-tools' ); ?></h3>
				<p class="bt-filter-hint">
					<?php esc_html_e( 'برای فعال‌سازی فیلتر برند، ویژگی «برند» (pa_brand) یا تاکسونومی برند ووکامرس را بسازید.', 'bagheri-tools' ); ?>
				</p>
			</div>
		<?php endif; ?>

		<div class="bt-filter-group">
			<h3 class="bt-filter-group__title"><?php esc_html_e( 'محدوده قیمت (تومان)', 'bagheri-tools' ); ?></h3>
			<div class="bt-price-range">
				<label class="bt-price-range__field">
					<span><?php esc_html_e( 'از', 'bagheri-tools' ); ?></span>
					<input type="number" inputmode="numeric" name="min_price" min="0" step="1000"
						value="<?php echo '' !== $bt_min_price && $bt_min_price > 0 ? esc_attr( (int) $bt_min_price ) : ''; ?>"
						placeholder="<?php echo esc_attr( (int) $bt_bounds['min'] ); ?>">
				</label>
				<label class="bt-price-range__field">
					<span><?php esc_html_e( 'تا', 'bagheri-tools' ); ?></span>
					<input type="number" inputmode="numeric" name="max_price" min="0" step="1000"
						value="<?php echo '' !== $bt_max_price && $bt_max_price > 0 ? esc_attr( (int) $bt_max_price ) : ''; ?>"
						placeholder="<?php echo esc_attr( (int) $bt_bounds['max'] ); ?>">
				</label>
			</div>
			<p class="bt-filter-hint">
				<?php
				printf(
					/* translators: 1: min price, 2: max price */
					esc_html__( 'بازه موجود در فروشگاه: از %1$s تا %2$s تومان', 'bagheri-tools' ),
					esc_html( bt_persian_digits( number_format_i18n( (int) $bt_bounds['min'] ) ) ),
					esc_html( bt_persian_digits( number_format_i18n( (int) $bt_bounds['max'] ) ) )
				);
				?>
			</p>
		</div>

		<div class="bt-filter-group">
			<h3 class="bt-filter-group__title"><?php esc_html_e( 'وضعیت و تخفیف', 'bagheri-tools' ); ?></h3>
			<ul class="bt-filter-list">
				<li>
					<label class="bt-check">
						<input type="checkbox" name="bt_stock" value="instock" <?php checked( $bt_active_stock, 'instock' ); ?> data-bt-auto-submit>
						<span><?php esc_html_e( 'فقط کالاهای موجود', 'bagheri-tools' ); ?></span>
					</label>
				</li>
				<li>
					<label class="bt-check">
						<input type="checkbox" name="bt_sale" value="1" <?php checked( $bt_active_sale, '1' ); ?> data-bt-auto-submit>
						<span><?php esc_html_e( 'فقط محصولات تخفیف‌دار', 'bagheri-tools' ); ?></span>
					</label>
				</li>
			</ul>
		</div>

		<div class="bt-filters__actions">
			<button type="submit" class="bt-btn bt-btn--accent bt-btn--block"><?php esc_html_e( 'اعمال فیلتر', 'bagheri-tools' ); ?></button>
			<a class="bt-filters__reset-link" href="<?php echo esc_url( $bt_form_url ); ?>"><?php esc_html_e( 'حذف فیلترها', 'bagheri-tools' ); ?></a>
		</div>
	</form>

	<?php if ( is_active_sidebar( 'shop-sidebar' ) ) : ?>
		<div class="bt-filters__widgets">
			<?php dynamic_sidebar( 'shop-sidebar' ); ?>
		</div>
	<?php endif; ?>
</div>
