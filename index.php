<?php
/**
 * Fallback template (also the blog index when no home.php logic applies).
 *
 * @package Bagheri_Tools
 */

get_header();

get_template_part(
	'template-parts/components/page-header',
	null,
	array(
		'title'    => is_home() && ! is_front_page() ? get_the_title( (int) get_option( 'page_for_posts' ) ) : esc_html__( 'آخرین مطالب', 'bagheri-tools' ),
		'subtitle' => esc_html__( 'مقالات، راهنماها و اخبار فروشگاه', 'bagheri-tools' ),
	)
);
?>

<div class="bt-container bt-layout <?php echo bt_sidebar_has_content() ? 'bt-layout--with-sidebar' : ''; ?>">
	<div class="bt-content-area">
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
				<h2 class="bt-empty-box__title"><?php esc_html_e( 'مطلبی یافت نشد', 'bagheri-tools' ); ?></h2>
				<p class="bt-empty-box__text"><?php esc_html_e( 'هنوز مطلبی منتشر نشده است. از بخش مقالات آموزشی می‌توانید راهنمای خرید ابزار را مطالعه کنید.', 'bagheri-tools' ); ?></p>
				<a class="bt-btn bt-btn--accent" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'بازگشت به خانه', 'bagheri-tools' ); ?></a>
			</div>
		<?php endif; ?>
	</div>

	<?php get_sidebar(); ?>
</div>

<?php
get_footer();
