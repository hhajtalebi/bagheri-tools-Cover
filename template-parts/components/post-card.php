<?php
/**
 * Blog post card.
 *
 * @package Bagheri_Tools
 */

$bt_cats = get_the_category();
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'bt-post-card' ); ?>>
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
			<span class="bt-post-card__reading"><?php echo esc_html( bt_reading_time() ); ?></span>
		</div>

		<h2 class="bt-post-card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>

		<p class="bt-post-card__excerpt"><?php echo esc_html( bt_excerpt( 22 ) ); ?></p>

		<a class="bt-post-card__more" href="<?php the_permalink(); ?>">
			<?php esc_html_e( 'ادامه مطلب', 'bagheri-tools' ); ?>
			<?php bt_icon( 'chevron-left', array( 'size' => 15 ) ); ?>
		</a>
	</div>
</article>
