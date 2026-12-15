<?php
/**
 * Blog index (when a static page is assigned as the posts page).
 *
 * @package Bagheri_Tools
 */

get_header();

$bt_page_id = (int) get_option( 'page_for_posts' );

get_template_part(
	'template-parts/components/page-header',
	null,
	array(
		'title'    => $bt_page_id ? get_the_title( $bt_page_id ) : esc_html__( 'مقالات آموزشی', 'bagheri-tools' ),
		'subtitle' => $bt_page_id ? get_post_field( 'post_excerpt', $bt_page_id ) : esc_html__( 'راهنمای خرید و آموزش استفاده از ابزارآلات', 'bagheri-tools' ),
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
				<h2 class="bt-empty-box__title"><?php esc_html_e( 'هنوز مقاله‌ای منتشر نشده است', 'bagheri-tools' ); ?></h2>
				<p class="bt-empty-box__text"><?php esc_html_e( 'اولین مقاله آموزشی خود را از پیشخوان ← نوشته‌ها منتشر کنید.', 'bagheri-tools' ); ?></p>
			</div>
		<?php endif; ?>
	</div>

	<?php get_sidebar(); ?>
</div>

<?php
get_footer();
