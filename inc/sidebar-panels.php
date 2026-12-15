<?php
/**
 * Sidebar panels shared by the blog and shop sidebars.
 *
 * The theme ships with real content in its sidebars (recent products, current
 * offers, categories, brands, support card) instead of an empty column that
 * waits for somebody to drag widgets in.
 *
 * @package Bagheri_Tools
 */

defined( 'ABSPATH' ) || exit;

/**
 * Compact product row used inside the sidebars.
 *
 * @param WC_Product|int $product Product or id.
 * @return void
 */
function bt_mini_product( $product ) {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return;
	}

	$product = is_numeric( $product ) ? wc_get_product( (int) $product ) : $product;

	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$price_html = $product->get_price_html();
	$thumb_id   = (int) $product->get_image_id();
	?>
	<li class="bt-mini">
		<a class="bt-mini__link" href="<?php echo esc_url( $product->get_permalink() ); ?>">
			<span class="bt-mini__media">
				<?php
				if ( $thumb_id ) {
					echo wp_kses_post( wp_get_attachment_image( $thumb_id, 'bt-product-thumb', false, array( 'alt' => $product->get_name(), 'loading' => 'lazy' ) ) );
				} else {
					echo wc_placeholder_img( 'bt-product-thumb' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			</span>
			<span class="bt-mini__body">
				<span class="bt-mini__title"><?php echo esc_html( $product->get_name() ); ?></span>
				<span class="bt-mini__price"><?php echo wp_kses_post( $price_html ); ?></span>
			</span>
			<?php if ( $product->is_on_sale() ) : ?>
				<span class="bt-mini__off"><?php esc_html_e( 'تخفیف', 'bagheri-tools' ); ?></span>
			<?php endif; ?>
		</a>
	</li>
	<?php
}

/**
 * Render one sidebar panel.
 *
 * @param string   $title Panel title.
 * @param callable $render Callback that prints the panel body.
 * @param string   $class  Extra class.
 * @return void
 */
function bt_sidebar_panel( $title, $render, $class = '' ) {
	?>
	<section class="bt-widget bt-panel <?php echo esc_attr( $class ); ?>">
		<h3 class="bt-widget__title"><?php echo esc_html( $title ); ?></h3>
		<?php $render(); ?>
	</section>
	<?php
}

/**
 * The built-in panel stack.
 *
 * @param string $context blog|shop.
 * @return void
 */
function bt_sidebar_panels( $context = 'blog' ) {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return;
	}

	/* 1. ویزارد تخفیف‌ها — always on top, it is the most clicked panel. */
	$bt_sale_ids = wc_get_product_ids_on_sale();

	if ( ! empty( $bt_sale_ids ) ) {
		$bt_sale_query = new WP_Query(
			array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'post__in'       => $bt_sale_ids,
				'posts_per_page' => 4,
				'orderby'        => 'date',
				'no_found_rows'  => true,
			)
		);

		if ( $bt_sale_query->have_posts() ) {
			bt_sidebar_panel(
				__( 'پیشنهادهای شگفت‌انگیز', 'bagheri-tools' ),
				static function () use ( $bt_sale_query ) {
					echo '<ul class="bt-mini-list">';

					while ( $bt_sale_query->have_posts() ) {
						$bt_sale_query->the_post();
						bt_mini_product( wc_get_product( get_the_ID() ) );
					}

					echo '</ul>';
					wp_reset_postdata();
					printf(
						'<a class="bt-panel__more" href="%s">%s %s</a>',
						esc_url( bt_offers_url() ),
						esc_html__( 'همه تخفیف‌ها', 'bagheri-tools' ),
						'<span aria-hidden="true">←</span>'
					);
				},
				'bt-panel--sale'
			);
		}
	}

	/* 2. آخرین محصولات. */
	$bt_recent = new WP_Query(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => 4,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'no_found_rows'  => true,
		)
	);

	if ( $bt_recent->have_posts() ) {
		bt_sidebar_panel(
			__( 'آخرین محصولات', 'bagheri-tools' ),
			static function () use ( $bt_recent ) {
				echo '<ul class="bt-mini-list">';

				while ( $bt_recent->have_posts() ) {
					$bt_recent->the_post();
					bt_mini_product( wc_get_product( get_the_ID() ) );
				}

				echo '</ul>';
				wp_reset_postdata();
			}
		);
	}

	/* 3. دسته‌بندی‌ها. */
	if ( taxonomy_exists( 'product_cat' ) ) {
		$bt_cats = bt_product_categories( 10, 'count' );

		if ( ! empty( $bt_cats ) ) {
			bt_sidebar_panel(
				__( 'دسته‌بندی محصولات', 'bagheri-tools' ),
				static function () use ( $bt_cats ) {
					echo '<ul class="bt-panel__list">';

					foreach ( $bt_cats as $bt_term ) {
						$bt_link = get_term_link( $bt_term );

						if ( is_wp_error( $bt_link ) ) {
							continue;
						}

						printf(
							'<li><a href="%s"><span>%s</span><em>%s</em></a></li>',
							esc_url( $bt_link ),
							esc_html( $bt_term->name ),
							esc_html( bt_persian_digits( $bt_term->count ) )
						);
					}

					echo '</ul>';
				}
			);
		}
	}

	/* 4. مقالات تازه — replaces the plain "Recent Posts" widget. */
	$bt_recent_posts = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);

	if ( $bt_recent_posts->have_posts() ) {
		bt_sidebar_panel(
			__( 'مقالات تازه', 'bagheri-tools' ),
			static function () use ( $bt_recent_posts ) {
				echo '<ul class="bt-post-list">';

				while ( $bt_recent_posts->have_posts() ) {
					$bt_recent_posts->the_post();
					?>
					<li class="bt-post-item">
						<a class="bt-post-item__link" href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<span class="bt-post-item__media">
									<?php the_post_thumbnail( 'thumbnail', array( 'alt' => get_the_title(), 'loading' => 'lazy' ) ); ?>
								</span>
							<?php endif; ?>
							<span class="bt-post-item__body">
								<span class="bt-post-item__title"><?php the_title(); ?></span>
								<span class="bt-post-item__meta">
									<?php bt_icon( 'clock', array( 'size' => 12 ) ); ?>
									<?php echo esc_html( bt_get_post_date() ); ?>
								</span>
							</span>
						</a>
					</li>
					<?php
				}

				echo '</ul>';

				$bt_blog_id  = (int) get_option( 'page_for_posts' );
				$bt_blog_url = $bt_blog_id ? get_permalink( $bt_blog_id ) : home_url( '/' );

				printf(
					'<a class="bt-panel__more" href="%s">%s <span aria-hidden="true">←</span></a>',
					esc_url( $bt_blog_url ),
					esc_html__( 'همه مقالات', 'bagheri-tools' )
				);

				wp_reset_postdata();
			}
		);
	}

	/* 5. دیدگاه‌های اخیر — only when there really are comments (an empty
	   "Recent Comments" box was one of the two useless sidebar blocks). */
	$bt_comments = get_comments(
		array(
			'number'      => 3,
			'status'      => 'approve',
			'post_status' => 'publish',
		)
	);

	if ( ! empty( $bt_comments ) ) {
		bt_sidebar_panel(
			__( 'تازه‌ترین دیدگاه‌ها', 'bagheri-tools' ),
			static function () use ( $bt_comments ) {
				echo '<ul class="bt-comment-list">';

				foreach ( $bt_comments as $bt_comment ) {
					printf(
						'<li class="bt-comment-item">
							<span class="bt-comment-item__author">%1$s</span>
							<a class="bt-comment-item__text" href="%2$s">%3$s</a>
							<span class="bt-comment-item__on">%4$s %5$s</span>
						</li>',
						esc_html( $bt_comment->comment_author ),
						esc_url( get_comment_link( $bt_comment ) ),
						esc_html( wp_trim_words( $bt_comment->comment_content, 12, '…' ) ),
						esc_html__( 'در:', 'bagheri-tools' ),
						esc_html( get_the_title( $bt_comment->comment_post_ID ) )
					);
				}

				echo '</ul>';
			}
		);
	}

	/* 6. برندها. */
	if ( function_exists( 'bt_brand_terms' ) ) {
		$bt_brands = bt_brand_terms();

		if ( ! empty( $bt_brands ) ) {
			bt_sidebar_panel(
				__( 'برندهای معتبر', 'bagheri-tools' ),
				static function () use ( $bt_brands ) {
					echo '<div class="bt-panel__chips">';

					foreach ( array_slice( $bt_brands, 0, 10 ) as $bt_brand ) {
						if ( ! $bt_brand instanceof WP_Term ) {
							continue;
						}

						$bt_brand_link = get_term_link( $bt_brand );

						if ( is_wp_error( $bt_brand_link ) ) {
							continue;
						}

						printf(
							'<a class="bt-chip" href="%s">%s</a>',
							esc_url( $bt_brand_link ),
							esc_html( $bt_brand->name )
						);
					}

					echo '</div>';
				}
			);
		}
	}

	/* 7. کارت پشتیبانی. */
	if ( 'shop' === $context ) {
		return;
	}
	?>
	<section class="bt-widget bt-panel bt-panel--support">
		<span class="bt-panel__badge"><?php bt_icon( 'headset', array( 'size' => 16 ) ); ?><?php esc_html_e( 'مشاوره خرید', 'bagheri-tools' ); ?></span>
		<h3 class="bt-panel__support-title"><?php esc_html_e( 'در انتخاب ابزار مناسب شک دارید؟', 'bagheri-tools' ); ?></h3>
		<p class="bt-panel__support-text"><?php esc_html_e( 'کارشناسان ما راهنمای شما هستند تا ابزار درست را برای کار درست انتخاب کنید.', 'bagheri-tools' ); ?></p>
		<a class="bt-btn bt-btn--accent bt-btn--block" href="<?php echo esc_url( bt_opt( 'phone' ) ? 'tel:' . preg_replace( '/[^0-9+]/', '', (string) bt_opt( 'phone' ) ) : bt_link( 'contact' ) ); ?>">
			<?php bt_icon( 'phone', array( 'size' => 16 ) ); ?>
			<?php echo esc_html( bt_opt( 'phone' ) ? bt_opt( 'phone' ) : __( 'تماس با ما', 'bagheri-tools' ) ); ?>
		</a>
	</section>
	<?php
}

/**
 * Does this sidebar have anything to show (widgets or the built-in panels)?
 *
 * @return bool
 */
function bt_sidebar_has_content() {
	if ( is_active_sidebar( 'blog-sidebar' ) ) {
		return true;
	}

	return function_exists( 'wc_get_product' );
}

/**
 * Should a regular page render the panel sidebar?
 *
 * Cart, checkout and the account area are full-width by design.
 *
 * @return bool
 */
function bt_page_has_sidebar() {
	if ( is_page_template() ) {
		return false;
	}

	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
		return false;
	}

	if ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url() ) {
		return false;
	}

	return bt_sidebar_has_content();
}

/**
 * Move WordPress' default "Recent Posts" and "Recent Comments" widgets out of
 * the sidebars.
 *
 * They shipped with every new site, duplicated the theme panels, printed
 * Gregorian dates and an empty box when there were no comments. They are moved
 * to wp_inactive_widgets (nothing is deleted, they can be re-added from
 * Appearance → Widgets) instead of being shown on every page.
 *
 * @return int Number of widgets removed.
 */
function bt_strip_default_sidebar_widgets() {
	$bt_sidebars = (array) get_option( 'sidebars_widgets', array() );
	$bt_removed  = 0;
	$bt_inactive = isset( $bt_sidebars['wp_inactive_widgets'] ) ? (array) $bt_sidebars['wp_inactive_widgets'] : array();

	foreach ( $bt_sidebars as $bt_area => $bt_widgets ) {
		if ( 'wp_inactive_widgets' === $bt_area || 'array_version' === $bt_area ) {
			continue;
		}

		$bt_keep = array();

		foreach ( (array) $bt_widgets as $bt_widget ) {
			if ( preg_match( '/^(recent-posts|recent-comments)-/', (string) $bt_widget ) ) {
				$bt_inactive[] = $bt_widget;
				$bt_removed++;
				continue;
			}

			$bt_keep[] = $bt_widget;
		}

		$bt_sidebars[ $bt_area ] = $bt_keep;
	}

	$bt_sidebars['wp_inactive_widgets'] = array_values( array_unique( $bt_inactive ) );

	update_option( 'sidebars_widgets', $bt_sidebars );

	return $bt_removed;
}

/**
 * Run the widget cleanup once per site (and after every theme switch).
 *
 * @return void
 */
function bt_maybe_clean_sidebar_widgets() {
	if ( 'done' === get_option( 'bt_widgets_cleaned' ) ) {
		return;
	}

	bt_strip_default_sidebar_widgets();

	update_option( 'bt_widgets_cleaned', 'done', false );
}
add_action( 'after_switch_theme', 'bt_maybe_clean_sidebar_widgets', 20 );
