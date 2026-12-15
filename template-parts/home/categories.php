<?php
/**
 * Popular categories grid.
 *
 * @package Bagheri_Tools
 */

$bt_options = bt_options();
/* 0 (the default) means "show every category" — the rail scrolls. */
$bt_limit   = (int) $bt_options['count_categories'];
$bt_custom  = trim( (string) $bt_options['home_categories'] );
$bt_terms   = array();

if ( $bt_custom && taxonomy_exists( 'product_cat' ) ) {
	$bt_tokens = array_filter( array_map( 'trim', explode( ',', $bt_custom ) ) );

	foreach ( $bt_tokens as $bt_token ) {
		$bt_term = ctype_digit( $bt_token )
			? get_term( (int) $bt_token, 'product_cat' )
			: get_term_by( 'slug', sanitize_title( $bt_token ), 'product_cat' );

		if ( $bt_term instanceof WP_Term ) {
			$bt_terms[] = $bt_term;
		}
	}
}

if ( empty( $bt_terms ) ) {
	$bt_terms = bt_product_categories( $bt_limit > 0 ? $bt_limit : 0, 'count' );
}

if ( empty( $bt_terms ) ) {
	get_template_part(
		'template-parts/components/empty-section',
		null,
		array(
			'title' => esc_html__( 'دسته‌بندی‌های محبوب', 'bagheri-tools' ),
			'text'  => bt_is_wc()
				? esc_html__( 'هنوز دسته‌بندی محصولی ساخته نشده است. از بخش «تنظیمات پوسته ← ابزار راه‌اندازی» می‌توانید ۱۲ دسته‌بندی پیش‌فرض را در یک کلیک بسازید.', 'bagheri-tools' )
				: esc_html__( 'برای نمایش دسته‌بندی‌ها، افزونه ووکامرس را فعال کنید.', 'bagheri-tools' ),
		)
	);
	return;
}
?>
<section class="bt-section bt-section--categories">
	<div class="bt-container">
		<div class="bt-rail-head bt-rail-head--tight">
			<div class="bt-rail-head__titles">
				<h2 class="bt-rail-head__title">
					<span class="bt-rail-head__icon"><?php bt_icon( 'grid', array( 'size' => 20 ) ); ?></span>
					<?php esc_html_e( 'دسته‌بندی‌های محبوب', 'bagheri-tools' ); ?>
				</h2>
				<p class="bt-rail-head__sub"><?php esc_html_e( 'سریع‌تر به آنچه می‌خواهید برسید', 'bagheri-tools' ); ?></p>
			</div>

			<div class="bt-rail-head__side">
				<a class="bt-rail-head__all" href="<?php echo esc_url( bt_shop_url() ); ?>">
					<?php esc_html_e( 'همه دسته‌بندی‌ها', 'bagheri-tools' ); ?>
					<?php bt_icon( 'chevron-left', array( 'size' => 14 ) ); ?>
				</a>
				<div class="bt-rail-navs" data-bt-rail-navs>
					<button type="button" class="bt-rail-nav" data-bt-rail-prev aria-label="<?php esc_attr_e( 'قبلی', 'bagheri-tools' ); ?>">
						<?php bt_icon( 'chevron-right', array( 'size' => 18 ) ); ?>
					</button>
					<button type="button" class="bt-rail-nav" data-bt-rail-next aria-label="<?php esc_attr_e( 'بعدی', 'bagheri-tools' ); ?>">
						<?php bt_icon( 'chevron-left', array( 'size' => 18 ) ); ?>
					</button>
				</div>
			</div>
		</div>

		<div class="bt-rail bt-rail--cats" data-bt-rail>
			<ul class="bt-cats">
				<?php
				foreach ( $bt_terms as $bt_term ) :
					$bt_thumb_id = (int) get_term_meta( $bt_term->term_id, 'thumbnail_id', true );
					$bt_link     = get_term_link( $bt_term );

					if ( is_wp_error( $bt_link ) ) {
						continue;
					}
					?>
					<li class="bt-cat-circle">
						<a class="bt-cat-circle__link" href="<?php echo esc_url( $bt_link ); ?>">
							<span class="bt-cat-circle__media">
								<?php
								if ( $bt_thumb_id ) {
									echo wp_kses_post( wp_get_attachment_image( $bt_thumb_id, 'bt-category', false, array( 'alt' => $bt_term->name, 'loading' => 'lazy' ) ) );
								} else {
									echo '<span class="bt-cat-circle__icon">';
									bt_icon( bt_category_icon( $bt_term->slug ), array( 'size' => 32 ) );
									echo '</span>';
								}
								?>
							</span>
							<span class="bt-cat-circle__name"><?php echo esc_html( $bt_term->name ); ?></span>
							<span class="bt-cat-circle__count">
								<?php
								printf(
									/* translators: %s: number of products */
									esc_html__( '%s کالا', 'bagheri-tools' ),
									esc_html( bt_persian_digits( $bt_term->count ) )
								);
								?>
							</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>
