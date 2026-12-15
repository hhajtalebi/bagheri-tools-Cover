<?php
/**
 * Single post template.
 *
 * @package Bagheri_Tools
 */

get_header();

while ( have_posts() ) :
	the_post();

	$bt_cats = get_the_category();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'bt-single' ); ?>>

		<header class="bt-page-header bt-page-header--article">
			<div class="bt-container bt-container--narrow">
				<?php bt_breadcrumbs(); ?>

				<?php if ( $bt_cats ) : ?>
					<a class="bt-single__cat" href="<?php echo esc_url( get_category_link( $bt_cats[0]->term_id ) ); ?>"><?php echo esc_html( $bt_cats[0]->name ); ?></a>
				<?php endif; ?>

				<h1 class="bt-page-header__title"><?php the_title(); ?></h1>

				<div class="bt-single__meta">
					<span class="bt-single__meta-item"><?php bt_icon( 'user', array( 'size' => 16 ) ); ?><?php the_author(); ?></span>
					<time class="bt-single__meta-item" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
						<?php bt_icon( 'clock', array( 'size' => 16 ) ); ?><?php echo esc_html( bt_get_post_date() ); ?>
					</time>
					<span class="bt-single__meta-item"><?php bt_icon( 'box', array( 'size' => 16 ) ); ?><?php echo esc_html( bt_reading_time() ); ?></span>
					<?php if ( comments_open() ) : ?>
						<a class="bt-single__meta-item" href="#comments"><?php bt_icon( 'support', array( 'size' => 16 ) ); ?><?php echo esc_html( bt_persian_digits( get_comments_number() ) ); ?> <?php esc_html_e( 'نظر', 'bagheri-tools' ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</header>

		<?php $bt_has_sidebar = bt_sidebar_has_content(); ?>
		<div class="bt-container bt-layout <?php echo $bt_has_sidebar ? 'bt-layout--with-sidebar' : ''; ?>">
			<div class="bt-content-area">
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="bt-entry__thumb bt-entry__thumb--wide">
						<?php the_post_thumbnail( 'large', array( 'loading' => 'eager' ) ); ?>
					</figure>
				<?php endif; ?>

				<div class="bt-entry bt-entry__content">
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

				<?php if ( has_tag() ) : ?>
					<div class="bt-entry__tags"><?php the_tags( '', '', '' ); ?></div>
				<?php endif; ?>

				<div class="bt-post-nav">
					<?php
					$bt_prev = get_previous_post();
					$bt_next = get_next_post();

					if ( $bt_prev ) :
						?>
						<a class="bt-post-nav__item bt-post-nav__item--prev" href="<?php echo esc_url( get_permalink( $bt_prev ) ); ?>">
							<span class="bt-post-nav__label"><?php bt_icon( 'chevron-right', array( 'size' => 14 ) ); ?><?php esc_html_e( 'مطلب قبلی', 'bagheri-tools' ); ?></span>
							<span class="bt-post-nav__title"><?php echo esc_html( get_the_title( $bt_prev ) ); ?></span>
						</a>
						<?php
					endif;

					if ( $bt_next ) :
						?>
						<a class="bt-post-nav__item bt-post-nav__item--next" href="<?php echo esc_url( get_permalink( $bt_next ) ); ?>">
							<span class="bt-post-nav__label"><?php esc_html_e( 'مطلب بعدی', 'bagheri-tools' ); ?><?php bt_icon( 'chevron-left', array( 'size' => 14 ) ); ?></span>
							<span class="bt-post-nav__title"><?php echo esc_html( get_the_title( $bt_next ) ); ?></span>
						</a>
						<?php
					endif;
					?>
				</div>

				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>

			<?php
			if ( $bt_has_sidebar ) {
				get_sidebar();
			}
			?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
