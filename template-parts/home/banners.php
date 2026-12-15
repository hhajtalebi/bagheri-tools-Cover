<?php
/**
 * Promotional banners (two columns, managed from theme options).
 *
 * @package Bagheri_Tools
 */

$bt_banners = array_filter(
	(array) bt_opt( 'banners', array() ),
	static function ( $banner ) {
		return ! empty( $banner['image'] ) || ! empty( $banner['title'] );
	}
);

if ( empty( $bt_banners ) ) {
	return;
}
?>
<section class="bt-section bt-section--banners">
	<div class="bt-container">
		<div class="bt-banners">
			<?php
			foreach ( $bt_banners as $bt_banner ) :
				$bt_link = ! empty( $bt_banner['btn_link'] ) ? $bt_banner['btn_link'] : bt_shop_url();
				?>
				<article class="bt-banner">
					<?php if ( ! empty( $bt_banner['image'] ) ) : ?>
						<div class="bt-banner__media">
							<?php
							bt_picture(
								$bt_banner['image'],
								! empty( $bt_banner['title'] ) ? $bt_banner['title'] : get_bloginfo( 'name' ),
								array(
									'width'  => 900,
									'height' => 600,
									'class'  => 'bt-banner__img',
								)
							);
							?>
						</div>
					<?php endif; ?>

					<div class="bt-banner__content">
						<?php if ( ! empty( $bt_banner['label'] ) ) : ?>
							<span class="bt-banner__label"><?php echo esc_html( $bt_banner['label'] ); ?></span>
						<?php endif; ?>

						<?php if ( ! empty( $bt_banner['title'] ) ) : ?>
							<h3 class="bt-banner__title"><?php echo esc_html( $bt_banner['title'] ); ?></h3>
						<?php endif; ?>

						<?php if ( ! empty( $bt_banner['subtitle'] ) ) : ?>
							<p class="bt-banner__text"><?php echo esc_html( $bt_banner['subtitle'] ); ?></p>
						<?php endif; ?>

						<a class="bt-btn bt-btn--accent bt-btn--sm" href="<?php echo esc_url( $bt_link ); ?>">
							<?php echo esc_html( ! empty( $bt_banner['btn_text'] ) ? $bt_banner['btn_text'] : __( 'مشاهده محصولات', 'bagheri-tools' ) ); ?>
							<?php bt_icon( 'chevron-left', array( 'size' => 16 ) ); ?>
						</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
