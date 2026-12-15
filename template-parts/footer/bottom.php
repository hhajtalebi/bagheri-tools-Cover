<?php
/**
 * Footer bottom bar: copyright, payment badges, trust seal.
 *
 * @package Bagheri_Tools
 */

$bt_options = bt_options();
?>
<div class="bt-footer-bottom">
	<div class="bt-container bt-footer-bottom__inner">

		<p class="bt-footer-bottom__copy">
			<?php
			if ( $bt_options['footer_copyright'] ) {
				echo esc_html( $bt_options['footer_copyright'] );
			} else {
				printf(
					/* translators: %s: site name */
					esc_html__( 'تمام حقوق برای %s محفوظ است.', 'bagheri-tools' ),
					esc_html( get_bloginfo( 'name' ) )
				);
			}
			?>
			<span class="bt-footer-bottom__year"><?php echo esc_html( bt_jalali_date( 'date', null ) ); ?></span>
		</p>

		<?php if ( ! empty( $bt_options['footer_show_payments'] ) ) : ?>
			<div class="bt-footer-bottom__payments">
				<span class="bt-pay-badge"><?php bt_icon( 'card', array( 'size' => 18 ) ); ?><?php esc_html_e( 'پرداخت امن اینترنتی', 'bagheri-tools' ); ?></span>
				<span class="bt-pay-badge"><?php bt_icon( 'shield', array( 'size' => 18 ) ); ?><?php esc_html_e( 'درگاه معتبر بانکی', 'bagheri-tools' ); ?></span>

				<?php if ( ! empty( $bt_options['footer_enamad_img'] ) ) : ?>
					<a class="bt-enamad" href="<?php echo esc_url( $bt_options['footer_enamad_link'] ); ?>" target="_blank" rel="noopener noreferrer nofollow">
						<img src="<?php echo esc_url( $bt_options['footer_enamad_img'] ); ?>" alt="<?php esc_attr_e( 'نماد اعتماد الکترونیکی', 'bagheri-tools' ); ?>" width="80" height="80" loading="lazy">
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</div>
