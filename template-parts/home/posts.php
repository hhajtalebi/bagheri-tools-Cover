<?php
/**
 * Latest blog posts.
 *
 * @package Bagheri_Tools
 */

$bt_count = isset( $args['count'] ) ? (int) $args['count'] : 3;
$bt_blog  = (int) get_option( 'page_for_posts' );
$bt_more  = $bt_blog ? get_permalink( $bt_blog ) : home_url( '/' );

$bt_posts = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => max( 3, $bt_count ),
		'post_status'         => 'publish',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

if ( ! $bt_posts->have_posts() ) {
	wp_reset_postdata();
	return;
}
?>
<section class="bt-section bt-section--posts">
	<div class="bt-container">
		<?php bt_section_head( esc_html__( 'مقالات آموزشی', 'bagheri-tools' ), esc_html__( 'راهنمای خرید و آموزش استفاده از ابزارآلات', 'bagheri-tools' ), $bt_more, 'box' ); ?>

		<div class="bt-posts-grid">
			<?php
			while ( $bt_posts->have_posts() ) :
				$bt_posts->the_post();
				$bt_cats = get_the_category();
				?>
				<article class="bt-post-card">
					<a class="bt-post-card__thumb" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
						<?php
						if ( has_post_thumbnail() ) {
							the_post_thumbnail( 'bt-blog', array( 'loading' => 'lazy', 'alt' => the_title_attribute( array( 'echo' => false ) ) ) );
						} else {
							echo '<span class="bt-post-card__placeholder">' . bt_get_icon( 'box', array( 'size' => 40 ) ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						}
						?>
					</a>

					<div class="bt-post-card__body">
						<div class="bt-post-card__meta">
							<?php if ( $bt_cats ) : ?>
								<a class="bt-post-card__cat" href="<?php echo esc_url( get_category_link( $bt_cats[0]->term_id ) ); ?>"><?php echo esc_html( $bt_cats[0]->name ); ?></a>
							<?php endif; ?>
							<time class="bt-post-card__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( bt_get_post_date() ); ?></time>
						</div>

						<h3 class="bt-post-card__title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h3>

						<p class="bt-post-card__excerpt"><?php echo esc_html( bt_excerpt( 18 ) ); ?></p>

						<a class="bt-post-card__more" href="<?php the_permalink(); ?>">
							<?php esc_html_e( 'ادامه مطلب', 'bagheri-tools' ); ?>
							<?php bt_icon( 'chevron-left', array( 'size' => 15 ) ); ?>
						</a>
					</div>
				</article>
			<?php endwhile; ?>
			<?php wp_reset_postdata(); ?>
		</div>
	</div>
</section>
