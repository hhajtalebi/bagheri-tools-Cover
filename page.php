<?php
/**
 * Single page template.
 *
 * @package Bagheri_Tools
 */

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part(
		'template-parts/components/page-header',
		null,
		array(
			'title' => get_the_title(),
		)
	);
	?>
	<div class="bt-container bt-layout <?php echo bt_page_has_sidebar() ? 'bt-layout--with-sidebar' : ''; ?>">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'bt-entry' ); ?>>
			<?php if ( has_post_thumbnail() && ! is_page_template( 'page-templates/contact.php' ) ) : ?>
				<figure class="bt-entry__thumb">
					<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?>
				</figure>
			<?php endif; ?>

			<div class="bt-entry__content">
				<?php
				the_content();

				wp_link_pages(
					array(
						'before' => '<div class="bt-entry__pages">',
						'after'  => '</div>',
					)
				);
				?>
			</div>

			<?php if ( comments_open() || get_comments_number() ) : ?>
				<div class="bt-entry__comments">
					<?php comments_template(); ?>
				</div>
			<?php endif; ?>
		</article>

		<?php
		if ( bt_page_has_sidebar() ) {
			get_sidebar();
		}
		?>
	</div>
	<?php
endwhile;

get_footer();
