<?php
/**
 * Archive template (categories, tags, dates, authors).
 *
 * @package Bagheri_Tools
 */

get_header();

get_template_part(
	'template-parts/components/page-header',
	null,
	array(
		'title'    => wp_strip_all_tags( get_the_archive_title() ),
		'subtitle' => wp_strip_all_tags( get_the_archive_description() ),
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
				<h2 class="bt-empty-box__title"><?php esc_html_e( 'موردی یافت نشد', 'bagheri-tools' ); ?></h2>
				<a class="bt-btn bt-btn--accent" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'بازگشت به خانه', 'bagheri-tools' ); ?></a>
			</div>
		<?php endif; ?>
	</div>

	<?php get_sidebar(); ?>
</div>

<?php
get_footer();
