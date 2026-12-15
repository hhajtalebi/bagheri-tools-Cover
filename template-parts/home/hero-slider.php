<?php
/**
 * Home hero: large slider plus two stacked banner panels (marketplace layout).
 *
 * @package Bagheri_Tools
 */

$bt_slides = array_filter(
	(array) bt_opt( 'slider', array() ),
	static function ( $slide ) {
		return ! empty( $slide['image'] ) || ! empty( $slide['title'] );
	}
);

$bt_side_banners = array_values(
	array_filter(
		(array) bt_opt( 'banners', array() ),
		static function ( $banner ) {
			return ! empty( $banner['image'] ) || ! empty( $banner['title'] );
		}
	)
);

$bt_side_banners = array_slice( $bt_side_banners, 0, 2 );

if ( empty( $bt_slides ) && empty( $bt_side_banners ) ) {
	return;
}
?>
<section class="bt-hero bt-hero--split" aria-label="<?php esc_attr_e( 'پیشنهادهای اصلی فروشگاه', 'bagheri-tools' ); ?>">
	<div class="bt-container">
		<div class="bt-hero__grid<?php echo empty( $bt_side_banners ) ? ' bt-hero__grid--single' : ''; ?>">

			<?php if ( ! empty( $bt_slides ) ) : ?>
				<div class="bt-slider mt-none" data-bt-slider data-autoplay="7000" aria-roledescription="carousel">

					<div class="bt-slider__track" data-bt-slider-track>
						<?php
						$bt_index = 0;
						foreach ( $bt_slides as $bt_slide ) :
							$bt_link  = ! empty( $bt_slide['btn_link'] ) ? $bt_slide['btn_link'] : bt_shop_url();
							$bt_first = 0 === $bt_index;
							?>
							<div class="bt-slide <?php echo $bt_first ? 'is-active' : ''; ?>" data-bt-slide
								role="group" aria-roledescription="slide"
								aria-label="<?php echo esc_attr( sprintf( /* translators: 1: index, 2: total */ __( 'اسلاید %1$s از %2$s', 'bagheri-tools' ), bt_persian_digits( $bt_index + 1 ), bt_persian_digits( count( $bt_slides ) ) ) ); ?>"
								<?php echo $bt_first ? '' : 'aria-hidden="true"'; ?>>

								<?php if ( ! empty( $bt_slide['image'] ) ) : ?>
									<div class="bt-slide__media">
										<?php
										bt_picture(
											$bt_slide['image'],
											! empty( $bt_slide['title'] ) ? $bt_slide['title'] : get_bloginfo( 'name' ),
											array(
												'width'  => 1920,
												'height' => 680,
												'class'  => 'bt-slide__img',
												'eager'  => $bt_first,
											)
										);
										?>
									</div>
								<?php endif; ?>

								<?php if ( ! empty( $bt_slide['title'] ) || ! empty( $bt_slide['subtitle'] ) ) : ?>
									<div class="bt-slide__content">
										<?php if ( ! empty( $bt_slide['title'] ) ) : ?>
											<h2 class="bt-slide__title"><?php echo esc_html( $bt_slide['title'] ); ?></h2>
										<?php endif; ?>

										<?php if ( ! empty( $bt_slide['subtitle'] ) ) : ?>
											<p class="bt-slide__text"><?php echo esc_html( $bt_slide['subtitle'] ); ?></p>
										<?php endif; ?>

										<div class="bt-slide__actions">
											<a class="bt-btn bt-btn--accent" href="<?php echo esc_url( $bt_link ); ?>">
												<?php echo esc_html( ! empty( $bt_slide['btn_text'] ) ? $bt_slide['btn_text'] : __( 'مشاهده محصولات', 'bagheri-tools' ) ); ?>
												<?php bt_icon( 'chevron-left', array( 'size' => 16 ) ); ?>
											</a>
										</div>
									</div>
								<?php endif; ?>
							</div>
							<?php
							$bt_index++;
						endforeach;
						?>
					</div>

					<?php if ( count( $bt_slides ) > 1 ) : ?>
						<button type="button" class="bt-slider__nav bt-slider__nav--prev" data-bt-slider-prev aria-label="<?php esc_attr_e( 'اسلاید قبلی', 'bagheri-tools' ); ?>">
							<?php bt_icon( 'chevron-right', array( 'size' => 22 ) ); ?>
						</button>
						<button type="button" class="bt-slider__nav bt-slider__nav--next" data-bt-slider-next aria-label="<?php esc_attr_e( 'اسلاید بعدی', 'bagheri-tools' ); ?>">
							<?php bt_icon( 'chevron-left', array( 'size' => 22 ) ); ?>
						</button>

						<div class="bt-slider__dots" role="tablist" aria-label="<?php esc_attr_e( 'انتخاب اسلاید', 'bagheri-tools' ); ?>">
							<?php for ( $bt_i = 0; $bt_i < count( $bt_slides ); $bt_i++ ) : ?>
								<button type="button" role="tab" class="bt-slider__dot <?php echo 0 === $bt_i ? 'is-active' : ''; ?>"
									data-bt-slider-dot="<?php echo esc_attr( $bt_i ); ?>"
									aria-label="<?php echo esc_attr( sprintf( /* translators: %s: slide number */ __( 'اسلاید %s', 'bagheri-tools' ), bt_persian_digits( $bt_i + 1 ) ) ); ?>"
									aria-selected="<?php echo 0 === $bt_i ? 'true' : 'false'; ?>"></button>
							<?php endfor; ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $bt_side_banners ) ) : ?>
				<div class="bt-hero__side">
					<?php foreach ( $bt_side_banners as $bt_banner ) : ?>
						<?php
						$bt_link = ! empty( $bt_banner['btn_link'] ) ? $bt_banner['btn_link'] : bt_shop_url();
						?>
						<a class="bt-hero-card" href="<?php echo esc_url( $bt_link ); ?>">
							<?php if ( ! empty( $bt_banner['image'] ) ) : ?>
								<?php
								bt_picture(
									$bt_banner['image'],
									! empty( $bt_banner['title'] ) ? $bt_banner['title'] : get_bloginfo( 'name' ),
									array(
										'width'  => 600,
										'height' => 400,
										'class'  => 'bt-hero-card__img',
									)
								);
								?>
							<?php endif; ?>
							<?php
							/* The demo banners already carry their own artwork and
							   Persian headline: printing the title on top of it
							   produced two overlapping texts. Only print the
							   caption when the card has no image. */
							?>
							<?php if ( empty( $bt_banner['image'] ) ) : ?>
								<span class="bt-hero-card__body">
									<?php if ( ! empty( $bt_banner['title'] ) ) : ?>
										<span class="bt-hero-card__title"><?php echo esc_html( $bt_banner['title'] ); ?></span>
									<?php endif; ?>
									<?php if ( ! empty( $bt_banner['subtitle'] ) ) : ?>
										<span class="bt-hero-card__text"><?php echo esc_html( $bt_banner['subtitle'] ); ?></span>
									<?php endif; ?>
									<span class="bt-hero-card__cta">
										<?php esc_html_e( 'مشاهده', 'bagheri-tools' ); ?>
										<?php bt_icon( 'chevron-left', array( 'size' => 14 ) ); ?>
									</span>
								</span>
							<?php endif; ?>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

		</div>
	</div>
</section>
