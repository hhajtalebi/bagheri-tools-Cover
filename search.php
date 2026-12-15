<?php
/**
 * Search results.
 *
 * @package Bagheri_Tools
 */

get_header();

$bt_query_string = get_search_query();

get_template_part(
	'template-parts/components/page-header',
	null,
	array(
		'title'    => sprintf( /* translators: %s: search term */ esc_html__( 'نتایج جست‌وجو برای «%s»', 'bagheri-tools' ), $bt_query_string ),
		'subtitle' => sprintf( /* translators: %s: result count */ esc_html__( '%s نتیجه یافت شد', 'bagheri-tools' ), bt_persian_digits( (int) $GLOBALS['wp_query']->found_posts ) ),
	)
);
?>

<div class="bt-container bt-layout <?php echo bt_sidebar_has_content() ? 'bt-layout--with-sidebar' : ''; ?>">
	<div class="bt-content-area">

		<form role="search" method="get" class="bt-search bt-search--inline" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="bt-sr-only" for="bt-search-again"><?php esc_html_e( 'جست‌وجوی دوباره', 'bagheri-tools' ); ?></label>
			<div class="bt-search__field">
				<?php bt_icon( 'search', array( 'size' => 20, 'class' => 'bt-search__icon' ) ); ?>
				<input type="search" id="bt-search-again" name="s" value="<?php echo esc_attr( $bt_query_string ); ?>" placeholder="<?php esc_attr_e( 'جست‌وجو…', 'bagheri-tools' ); ?>">
				<button type="submit" class="bt-search__submit"><?php esc_html_e( 'جست‌وجو', 'bagheri-tools' ); ?></button>
			</div>
		</form>

		<?php if ( bt_is_wc() ) : ?>
			<p class="bt-search__hint">
				<a href="<?php echo esc_url( add_query_arg( array( 's' => $bt_query_string, 'post_type' => 'product' ), home_url( '/' ) ) ); ?>">
					<?php esc_html_e( 'جست‌وجو فقط در محصولات فروشگاه', 'bagheri-tools' ); ?>
				</a>
			</p>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="bt-posts-grid bt-posts-grid--archive">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/components/post-card' );
				endwhile;
				?>
			</div>

			<?php bt_pagination(); ?>
		<?php else : ?>
			<div class="bt-empty-box">
				<h2 class="bt-empty-box__title"><?php esc_html_e( 'نتیجه‌ای پیدا نشد', 'bagheri-tools' ); ?></h2>
				<p class="bt-empty-box__text"><?php esc_html_e( 'عبارت دیگری را امتحان کنید یا از دسته‌بندی‌های فروشگاه استفاده کنید.', 'bagheri-tools' ); ?></p>
				<a class="bt-btn bt-btn--accent" href="<?php echo esc_url( bt_shop_url() ); ?>"><?php esc_html_e( 'مشاهده فروشگاه', 'bagheri-tools' ); ?></a>
			</div>
		<?php endif; ?>
	</div>

	<?php get_sidebar(); ?>
</div>

<?php
get_footer();
