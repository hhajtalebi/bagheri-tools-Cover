<?php
/**
 * 404 template.
 *
 * @package Bagheri_Tools
 */

get_header();
?>
<div class="bt-404">
	<div class="bt-container">
		<div class="bt-404__inner">
			<span class="bt-404__code" aria-hidden="true">۴۰۴</span>
			<h1 class="bt-404__title"><?php esc_html_e( 'صفحه‌ای که به دنبال آن بودید پیدا نشد', 'bagheri-tools' ); ?></h1>
			<p class="bt-404__text">
				<?php esc_html_e( 'ممکن است آدرس صفحه تغییر کرده یا محصول از فروشگاه حذف شده باشد. از جست‌وجو یا دسته‌بندی‌های زیر استفاده کنید.', 'bagheri-tools' ); ?>
			</p>

			<form role="search" method="get" class="bt-search bt-search--404" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<div class="bt-search__field">
					<?php bt_icon( 'search', array( 'size' => 20, 'class' => 'bt-search__icon' ) ); ?>
					<label class="bt-sr-only" for="bt-404-search"><?php esc_html_e( 'جست‌وجو', 'bagheri-tools' ); ?></label>
					<input type="search" id="bt-404-search" name="s" placeholder="<?php esc_attr_e( 'نام محصول یا برند…', 'bagheri-tools' ); ?>">
					<?php if ( bt_is_wc() ) : ?>
						<input type="hidden" name="post_type" value="product">
					<?php endif; ?>
					<button type="submit" class="bt-search__submit"><?php esc_html_e( 'جست‌وجو', 'bagheri-tools' ); ?></button>
				</div>
			</form>

			<div class="bt-404__actions">
				<a class="bt-btn bt-btn--accent" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'بازگشت به صفحه اصلی', 'bagheri-tools' ); ?></a>
				<a class="bt-btn bt-btn--ghost bt-btn--dark-text" href="<?php echo esc_url( bt_shop_url() ); ?>"><?php esc_html_e( 'مشاهده فروشگاه', 'bagheri-tools' ); ?></a>
			</div>

			<?php
			$bt_cats_404 = bt_product_categories( 8, 'count' );

			if ( $bt_cats_404 ) :
				?>
				<div class="bt-404__cats">
					<h2 class="bt-404__cats-title"><?php esc_html_e( 'دسته‌بندی‌های پرطرفدار', 'bagheri-tools' ); ?></h2>
					<ul>
						<?php foreach ( $bt_cats_404 as $bt_term_404 ) : ?>
							<li><a href="<?php echo esc_url( get_term_link( $bt_term_404 ) ); ?>"><?php echo esc_html( $bt_term_404->name ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>
<?php
get_footer();
