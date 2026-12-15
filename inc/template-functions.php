<?php
/**
 * Template helper functions.
 *
 * @package Bagheri_Tools
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is WooCommerce active?
 *
 * @return bool
 */
function bt_is_wc() {
	return class_exists( 'WooCommerce' );
}

/**
 * Shop archive URL with a safe fallback.
 *
 * @return string
 */
function bt_shop_url() {
	if ( bt_is_wc() ) {
		$url = wc_get_page_permalink( 'shop' );
		if ( $url ) {
			return $url;
		}
	}

	return home_url( '/' );
}

/**
 * Cart URL with a safe fallback.
 *
 * @return string
 */
function bt_cart_url() {
	if ( bt_is_wc() ) {
		$url = wc_get_cart_url();
		if ( $url ) {
			return $url;
		}
	}

	return bt_shop_url();
}

/**
 * Account URL with a safe fallback.
 *
 * @return string
 */
function bt_account_url() {
	if ( bt_is_wc() && wc_get_page_permalink( 'myaccount' ) ) {
		return wc_get_page_permalink( 'myaccount' );
	}

	return wp_login_url();
}

/**
 * Checkout URL.
 *
 * @return string
 */
function bt_checkout_url() {
	if ( bt_is_wc() ) {
		$url = wc_get_checkout_url();
		if ( $url ) {
			return $url;
		}
	}

	return bt_cart_url();
}

/**
 * Return the permalink of a page by slug, or an empty string.
 *
 * @param string $slug Page slug.
 * @return string
 */
function bt_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}

	return '';
}

/**
 * Link to a page slug when it exists, otherwise to the shop.
 *
 * @param string $slug Page slug.
 * @param string $fallback Fallback URL.
 * @return string
 */
function bt_link( $slug, $fallback = '' ) {
	$url = bt_page_url( $slug );

	if ( $url ) {
		return $url;
	}

	return $fallback ? $fallback : bt_shop_url();
}

/**
 * Convert a number to Persian digits.
 *
 * @param string|int $number Number.
 * @return string
 */
function bt_persian_digits( $number ) {
	$latin   = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' );
	$persian = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' );

	return str_replace( $latin, $persian, (string) $number );
}

/**
 * Convert Latin digits to Persian digits inside an HTML string while keeping
 * character entities (e.g. &#8206;) intact.
 *
 * @param string $html HTML string.
 * @return string
 */
function bt_persian_digits_html( $html ) {
	$parts = preg_split( '/(&#?[a-zA-Z0-9]+;)/', (string) $html, -1, PREG_SPLIT_DELIM_CAPTURE );

	if ( ! is_array( $parts ) ) {
		return bt_persian_digits( $html );
	}

	foreach ( $parts as $index => $part ) {
		// Odd indexes are entities and must not be touched.
		if ( 0 === $index % 2 ) {
			$parts[ $index ] = bt_persian_digits( $part );
		}
	}

	return implode( '', $parts );
}

/**
 * Convert a Gregorian date to the Jalali (Shamsi) calendar.
 *
 * @param int $gy Gregorian year.
 * @param int $gm Gregorian month.
 * @param int $gd Gregorian day.
 * @return array{0:int,1:int,2:int}
 */
function bt_gregorian_to_jalali( $gy, $gm, $gd ) {
	$g_d_m = array( 0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334 );

	$gy2  = ( $gm > 2 ) ? ( $gy + 1 ) : $gy;
	$days = 355666 + ( 365 * $gy ) + (int) ( ( $gy2 + 3 ) / 4 ) - (int) ( ( $gy2 + 99 ) / 100 )
		+ (int) ( ( $gy2 + 399 ) / 400 ) + $gd + $g_d_m[ $gm - 1 ];

	$jy    = -1595 + ( 33 * (int) ( $days / 12053 ) );
	$days %= 12053;
	$jy   += 4 * (int) ( $days / 1461 );
	$days %= 1461;

	if ( $days > 365 ) {
		$jy  += (int) ( ( $days - 1 ) / 365 );
		$days = ( $days - 1 ) % 365;
	}

	if ( $days < 186 ) {
		$jm = 1 + (int) ( $days / 31 );
		$jd = 1 + ( $days % 31 );
	} else {
		$jm = 7 + (int) ( ( $days - 186 ) / 30 );
		$jd = 1 + ( ( $days - 186 ) % 30 );
	}

	return array( $jy, $jm, $jd );
}

/**
 * Format a timestamp as a Jalali date string.
 *
 * @param string   $type    Either "date" (default) or "datetime" or "time".
 * @param int|null $post_id Post ID or null for current post.
 * @return string
 */
function bt_jalali_date( $type = 'date', $post_id = null ) {
	$timestamp = $post_id ? get_post_timestamp( $post_id ) : get_post_timestamp();

	if ( ! $timestamp ) {
		$timestamp = current_time( 'timestamp' ); // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp.Requested
	}

	$date = getdate( $timestamp );
	$jal  = bt_gregorian_to_jalali( (int) $date['year'], (int) $date['mon'], (int) $date['mday'] );

	$months = array( 'فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند' );

	if ( 'time' === $type ) {
		return bt_persian_digits( gmdate( 'H:i', $timestamp ) );
	}

	if ( 'datetime' === $type ) {
		return bt_persian_digits( $jal[2] ) . ' ' . $months[ $jal[1] - 1 ] . ' ' . bt_persian_digits( $jal[0] ) . ' — ' . bt_persian_digits( gmdate( 'H:i', $timestamp ) );
	}

	return bt_persian_digits( $jal[2] ) . ' ' . $months[ $jal[1] - 1 ] . ' ' . bt_persian_digits( $jal[0] );
}

/**
 * Post date meta (Jalali).
 *
 * @param int|null $post_id Post ID.
 * @return string
 */
function bt_get_post_date( $post_id = null ) {
	return bt_jalali_date( 'date', $post_id ? $post_id : get_the_ID() );
}

/**
 * Reading time for a post.
 *
 * @param int|null $post_id Post ID.
 * @return string
 */
function bt_reading_time( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$content = get_post_field( 'post_content', $post_id );
	$words   = str_word_count( wp_strip_all_tags( (string) $content ) );
	$words   = $words > 0 ? $words : mb_strlen( wp_strip_all_tags( (string) $content ) ) / 5;
	$minutes = max( 1, (int) ceil( $words / 200 ) );

	/* translators: %s: number of minutes */
	return sprintf( esc_html__( '%s دقیقه مطالعه', 'bagheri-tools' ), bt_persian_digits( $minutes ) );
}

/**
 * Trimmed excerpt of any post by word count.
 *
 * @param int $limit Words.
 * @return string
 */
function bt_excerpt( $limit = 22 ) {
	$text = get_the_excerpt();
	if ( ! $text ) {
		$text = wp_strip_all_tags( get_the_content() );
	}

	return wp_trim_words( $text, $limit, '…' );
}

/**
 * Star rating markup.
 *
 * @param float $rating Rating 0-5.
 * @param int   $count  Review count.
 * @return string
 */
function bt_stars( $rating = 0, $count = 0 ) {
	$rating = max( 0, min( 5, (float) $rating ) );

	$html  = '<span class="bt-stars" role="img" aria-label="' . esc_attr( sprintf( /* translators: %s: rating */ __( 'امتیاز %s از ۵', 'bagheri-tools' ), bt_persian_digits( number_format( $rating, 1 ) ) ) ) . '">';
	$html .= '<span class="bt-stars__bg" aria-hidden="true">';
	$html .= str_repeat( bt_get_icon( 'star' ), 5 );
	$html .= '</span>';
	$html .= '<span class="bt-stars__fg" style="width:' . esc_attr( ( $rating / 5 ) * 100 ) . '%" aria-hidden="true">';
	$html .= str_repeat( bt_get_icon( 'star' ), 5 );
	$html .= '</span>';
	$html .= '</span>';

	if ( $count ) {
		$html .= '<span class="bt-stars__count">(' . esc_html( bt_persian_digits( $count ) ) . ')</span>';
	}

	return $html;
}

/**
 * Contact phone as a tel: link.
 *
 * @param string $number Raw number.
 * @return string
 */
function bt_tel_link( $number ) {
	$clean = preg_replace( '/[^0-9\+]/', '', bt_to_latin_digits( (string) $number ) );

	return $clean ? 'tel:' . $clean : '';
}

/**
 * Convert Persian/Arabic digits to Latin digits.
 *
 * @param string $string Input.
 * @return string
 */
function bt_to_latin_digits( $string ) {
	$persian = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' );
	$arabic  = array( '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩' );
	$latin   = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' );

	return str_replace( array_merge( $persian, $arabic ), array_merge( $latin, $latin ), (string) $string );
}

/**
 * Social links defined in theme options.
 *
 * @return array
 */
function bt_social_links() {
	$networks = array(
		'instagram' => array( 'label' => 'اینستاگرام', 'icon' => 'instagram' ),
		'telegram'  => array( 'label' => 'تلگرام', 'icon' => 'telegram' ),
		'whatsapp'  => array( 'label' => 'واتساپ', 'icon' => 'whatsapp' ),
		'youtube'   => array( 'label' => 'یوتیوب', 'icon' => 'youtube' ),
		'aparat'    => array( 'label' => 'آپارات', 'icon' => 'aparat' ),
	);

	$links = array();

	foreach ( $networks as $slug => $data ) {
		$url = bt_opt( 'social_' . $slug );
		if ( $url ) {
			$links[] = array(
				'url'   => $url,
				'label' => $data['label'],
				'icon'  => $data['icon'],
			);
		}
	}

	return $links;
}

/**
 * Parse the brands textarea into an array.
 *
 * @return array
 */
function bt_get_brands() {
	$raw    = (string) bt_opt( 'brands' );
	$limit  = (int) bt_opt( 'count_brands', 12 );
	$brands = array();

	foreach ( preg_split( '/\r\n|\r|\n/', $raw ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}

		$parts = array_map( 'trim', explode( '|', $line ) );

		$brands[] = array(
			'name'  => $parts[0],
			'image' => isset( $parts[1] ) ? esc_url_raw( $parts[1] ) : '',
			'link'  => isset( $parts[2] ) ? esc_url_raw( $parts[2] ) : '',
		);

		if ( count( $brands ) >= $limit ) {
			break;
		}
	}

	return $brands;
}

/**
 * Breadcrumbs with schema markup.
 *
 * Automatically disabled when Yoast SEO or Rank Math is printing their own.
 *
 * @return void
 */
function bt_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}

	if ( defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) ) {
		return;
	}

	$items = array(
		array(
			'name' => esc_html__( 'خانه', 'bagheri-tools' ),
			'url'  => home_url( '/' ),
		),
	);

	$handled = false;

	/* WooCommerce screens. */
	if ( bt_is_wc() ) {
		if ( is_shop() ) {
			$shop_page = (int) wc_get_page_id( 'shop' );
			$items[]   = array(
				'name' => $shop_page ? get_the_title( $shop_page ) : esc_html__( 'فروشگاه', 'bagheri-tools' ),
				'url'  => '',
			);
			$handled = true;
		} elseif ( is_product_taxonomy() ) {
			$items[] = array(
				'name' => esc_html__( 'فروشگاه', 'bagheri-tools' ),
				'url'  => bt_shop_url(),
			);

			$term = get_queried_object();

			if ( $term instanceof WP_Term ) {
				$parents = array_reverse( get_ancestors( $term->term_id, $term->taxonomy, 'taxonomy' ) );

				foreach ( $parents as $parent_id ) {
					$parent = get_term( $parent_id, $term->taxonomy );
					if ( $parent instanceof WP_Term ) {
						$items[] = array(
							'name' => $parent->name,
							'url'  => get_term_link( $parent ),
						);
					}
				}

				$items[] = array(
					'name' => $term->name,
					'url'  => '',
				);
			}

			$handled = true;
		} elseif ( is_product() ) {
			$items[] = array(
				'name' => esc_html__( 'فروشگاه', 'bagheri-tools' ),
				'url'  => bt_shop_url(),
			);

			$terms = get_the_terms( get_the_ID(), 'product_cat' );

			if ( $terms && ! is_wp_error( $terms ) ) {
				$term = array_shift( $terms );
				$items[] = array(
					'name' => $term->name,
					'url'  => get_term_link( $term ),
				);
			}

			$items[] = array(
				'name' => get_the_title(),
				'url'  => '',
			);

			$handled = true;
		} elseif ( is_cart() ) {
			$items[] = array( 'name' => esc_html__( 'سبد خرید', 'bagheri-tools' ), 'url' => '' );
			$handled = true;
		} elseif ( is_checkout() ) {
			$items[] = array( 'name' => esc_html__( 'تسویه حساب', 'bagheri-tools' ), 'url' => '' );
			$handled = true;
		} elseif ( is_account_page() ) {
			$items[] = array( 'name' => esc_html__( 'حساب کاربری', 'bagheri-tools' ), 'url' => '' );
			$handled = true;
		}
	}

	/* Blog and regular content. */
	if ( ! $handled ) {
		if ( is_singular( 'post' ) ) {
			$blog_id = (int) get_option( 'page_for_posts' );

			if ( $blog_id ) {
				$items[] = array(
					'name' => get_the_title( $blog_id ),
					'url'  => get_permalink( $blog_id ),
				);
			}

			$cats = get_the_category();

			if ( $cats ) {
				$items[] = array(
					'name' => $cats[0]->name,
					'url'  => get_category_link( $cats[0]->term_id ),
				);
			}

			$items[] = array( 'name' => get_the_title(), 'url' => '' );
		} elseif ( is_home() && ! is_front_page() ) {
			$blog_id = (int) get_option( 'page_for_posts' );

			if ( $blog_id ) {
				$items[] = array( 'name' => get_the_title( $blog_id ), 'url' => '' );
			}
		} elseif ( is_category() || is_tag() || is_tax() ) {
			$items[] = array( 'name' => single_term_title( '', false ), 'url' => '' );
		} elseif ( is_archive() ) {
			$items[] = array( 'name' => wp_strip_all_tags( get_the_archive_title() ), 'url' => '' );
		} elseif ( is_search() ) {
			$items[] = array( 'name' => esc_html__( 'نتایج جست‌وجو', 'bagheri-tools' ), 'url' => '' );
		} elseif ( is_404() ) {
			$items[] = array( 'name' => esc_html__( 'صفحه یافت نشد', 'bagheri-tools' ), 'url' => '' );
		} elseif ( is_page() ) {
			$ancestors = array_reverse( get_post_ancestors( get_the_ID() ) );

			foreach ( $ancestors as $ancestor_id ) {
				$items[] = array(
					'name' => get_the_title( $ancestor_id ),
					'url'  => get_permalink( $ancestor_id ),
				);
			}

			$items[] = array( 'name' => get_the_title(), 'url' => '' );
		}
	}

	/* Drop duplicated consecutive crumbs (e.g. shop title twice). */
	$names = array_column( $items, 'name' );
	$items = array_values( array_filter( $items, static function ( $item, $index ) use ( $names ) {
		return 0 === $index || $names[ $index - 1 ] !== $item['name'];
	}, ARRAY_FILTER_USE_BOTH ) );

	if ( count( $items ) < 2 ) {
		return;
	}

	echo '<nav class="bt-breadcrumb" aria-label="' . esc_attr__( 'مسیر صفحه', 'bagheri-tools' ) . '">';
	echo '<ol itemscope itemtype="https://schema.org/BreadcrumbList">';

	$position = 1;
	$total    = count( $items );

	foreach ( $items as $item ) {
		echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';

		if ( ! empty( $item['url'] ) ) {
			echo '<a itemprop="item" href="' . esc_url( $item['url'] ) . '"><span itemprop="name">' . esc_html( $item['name'] ) . '</span></a>';
		} else {
			echo '<span itemprop="name" aria-current="page">' . esc_html( $item['name'] ) . '</span>';
		}

		echo '<meta itemprop="position" content="' . esc_attr( $position ) . '">';
		echo '</li>';

		if ( $position < $total ) {
			echo '<li class="bt-breadcrumb__sep" aria-hidden="true">' . bt_get_icon( 'chevron-left', array( 'size' => 14 ) ) . '</li>';
		}

		$position++;
	}

	echo '</ol>';
	echo '</nav>';
}

/**
 * Accessible pagination.
 *
 * @param WP_Query|null $query Optional query.
 * @return void
 */
function bt_pagination( $query = null ) {
	$args = array(
		'mid_size'           => 1,
		'prev_text'          => bt_get_icon( 'chevron-right', array( 'size' => 16 ) ) . '<span class="bt-sr-only">' . esc_html__( 'قبلی', 'bagheri-tools' ) . '</span>',
		'next_text'          => bt_get_icon( 'chevron-left', array( 'size' => 16 ) ) . '<span class="bt-sr-only">' . esc_html__( 'بعدی', 'bagheri-tools' ) . '</span>',
		'type'               => 'array',
		'class'              => 'bt-pagination',
	);

	if ( $query instanceof WP_Query ) {
		$total = (int) $query->max_num_pages;
		$current = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
		$links   = paginate_links(
			array_merge(
				$args,
				array(
					'total'   => $total,
					'current' => $current,
					'base'    => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
				)
			)
		);
	} else {
		$links = paginate_links( $args );
	}

	if ( empty( $links ) ) {
		return;
	}

	echo '<nav class="bt-pagination-wrap" aria-label="' . esc_attr__( 'صفحه‌بندی', 'bagheri-tools' ) . '"><ul class="bt-pagination">';
	foreach ( $links as $link ) {
		echo '<li>' . wp_kses_post( $link ) . '</li>';
	}
	echo '</ul></nav>';
}

/**
 * Section heading used across the home page.
 *
 * @param string $title    Title.
 * @param string $subtitle Subtitle.
 * @param string $link     Optional "see all" link.
 * @param string $icon     Optional icon name.
 * @return void
 */
function bt_section_head( $title, $subtitle = '', $link = '', $icon = '' ) {
	?>
	<div class="bt-section__head">
		<div class="bt-section__titles">
			<h2 class="bt-section__title">
				<?php
				if ( $icon ) {
					bt_icon( $icon, array( 'size' => 22, 'class' => 'bt-section__icon' ) );
				}
				echo esc_html( $title );
				?>
			</h2>
			<?php if ( $subtitle ) : ?>
				<p class="bt-section__subtitle"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>
		</div>
		<?php if ( $link ) : ?>
			<a class="bt-section__link" href="<?php echo esc_url( $link ); ?>">
				<?php esc_html_e( 'مشاهده همه', 'bagheri-tools' ); ?>
				<?php bt_icon( 'chevron-left', array( 'size' => 16 ) ); ?>
			</a>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Image tag helper with lazy loading and a graceful placeholder.
 *
 * @param string $src    Image URL.
 * @param string $alt    Alt text.
 * @param array  $args   Optional: width, height, class, eager.
 * @return string
 */
function bt_img( $src, $alt = '', $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'width'  => 600,
			'height' => 600,
			'class'  => '',
			'eager'  => false,
		)
	);

	if ( ! $src ) {
		return '';
	}

	return sprintf(
		'<img src="%1$s" alt="%2$s" width="%3$d" height="%4$d" class="%5$s" %6$s decoding="async">',
		esc_url( $src ),
		esc_attr( $alt ),
		(int) $args['width'],
		(int) $args['height'],
		esc_attr( $args['class'] ),
		$args['eager'] ? 'fetchpriority="high"' : 'loading="lazy"'
	);
}

/**
 * Hero slide images ship with a WebP twin; prefer it when it exists on disk.
 *
 * @param string $jpg_url JPG URL.
 * @return string
 */
function bt_webp_url( $jpg_url ) {
	$webp = preg_replace( '/\.(jpe?g)$/i', '.webp', $jpg_url );

	if ( ! $webp || $webp === $jpg_url ) {
		return $jpg_url;
	}

	$path = str_replace( BT_URI, BT_DIR, $webp );

	if ( file_exists( $path ) ) {
		return $webp;
	}

	return $jpg_url;
}

/**
 * Output a <picture> element for bundled demo imagery.
 *
 * @param string $image_url Original image URL.
 * @param string $alt       Alt text.
 * @param array  $args      width/height/class/eager.
 * @return void
 */
function bt_picture( $image_url, $alt, $args = array() ) {
	$args     = wp_parse_args( $args, array( 'width' => 1920, 'height' => 680, 'class' => '', 'eager' => false ) );
	$webp     = bt_webp_url( $image_url );
	$has_webp = ( $webp !== $image_url );
	?>
	<picture>
		<?php if ( $has_webp ) : ?>
			<source srcset="<?php echo esc_url( $webp ); ?>" type="image/webp">
		<?php endif; ?>
		<?php echo bt_img( $image_url, $alt, $args ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside helper. ?>
	</picture>
	<?php
}

/**
 * Formatted number of products found (shop page).
 *
 * @return string
 */
function bt_found_posts_text() {
	global $wp_query;

	if ( ! bt_is_wc() ) {
		return '';
	}

	$total = isset( $wp_query->found_posts ) ? (int) $wp_query->found_posts : 0;

	/* translators: %s: number of products */
	return sprintf( esc_html__( '%s محصول یافت شد', 'bagheri-tools' ), bt_persian_digits( $total ) );
}

/**
 * Icon for a product category term (slug based, with a generic fallback).
 *
 * @param string $slug Term slug.
 * @return string
 */
function bt_category_icon( $slug ) {
	$map = array(
		'power-tools'     => 'drill',
		'cordless-tools'  => 'battery',
		'hand-tools'      => 'wrench',
		'hardware'        => 'layers',
		'construction'    => 'building',
		'welding'         => 'weld',
		'safety'          => 'helmet',
		'measuring'       => 'ruler',
		'fasteners'       => 'screw',
		'plumbing'        => 'pipe',
		'garden'          => 'leaf',
		'other'           => 'box',
	);

	$slug = sanitize_title( $slug );

	if ( isset( $map[ $slug ] ) ) {
		return $map[ $slug ];
	}

	return 'box';
}

/**
 * URL of the "تخفیف‌های ویژه" page (falls back to the shop archive).
 *
 * @return string
 */
function bt_offers_url() {
	static $bt_url = null;

	if ( null !== $bt_url ) {
		return $bt_url;
	}

	$bt_page = get_page_by_path( 'offers' );

	if ( $bt_page && 'publish' === $bt_page->post_status ) {
		$bt_url = (string) get_permalink( $bt_page );
	} else {
		$bt_url = bt_shop_url() . '?bt_sale=1';
	}

	return $bt_url;
}
