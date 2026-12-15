<?php
/**
 * Brand strip (managed from theme options).
 *
 * @package Bagheri_Tools
 */

$bt_brands = bt_get_brands();

if ( empty( $bt_brands ) ) {
	return;
}
?>
<section class="bt-section bt-section--brands">
	<div class="bt-container">
		<?php bt_section_head( esc_html__( 'برندهای معتبر', 'bagheri-tools' ), esc_html__( 'تنها برندهایی که به کیفیت‌شان اعتماد داریم', 'bagheri-tools' ), '', 'shield' ); ?>

		<ul class="bt-brands">
			<?php foreach ( $bt_brands as $bt_brand ) : ?>
				<li class="bt-brands__item">
					<?php if ( $bt_brand['link'] ) : ?>
						<a href="<?php echo esc_url( $bt_brand['link'] ); ?>" aria-label="<?php echo esc_attr( $bt_brand['name'] ); ?>">
					<?php else : ?>
						<span class="bt-brands__plain">
					<?php endif; ?>

						<?php if ( $bt_brand['image'] ) : ?>
							<img src="<?php echo esc_url( $bt_brand['image'] ); ?>" alt="<?php echo esc_attr( $bt_brand['name'] ); ?>" width="140" height="60" loading="lazy">
						<?php else : ?>
							<span class="bt-brands__name"><?php echo esc_html( $bt_brand['name'] ); ?></span>
						<?php endif; ?>

					<?php if ( $bt_brand['link'] ) : ?>
						</a>
					<?php else : ?>
						</span>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
