<?php
/**
 * Empty-state block for home sections.
 *
 * @package Bagheri_Tools
 */

$bt_title = isset( $args['title'] ) ? $args['title'] : '';
$bt_text  = isset( $args['text'] ) ? $args['text'] : '';
?>
<section class="bt-section bt-section--empty">
	<div class="bt-container">
		<div class="bt-empty-box">
			<?php if ( $bt_title ) : ?>
				<h2 class="bt-empty-box__title"><?php echo esc_html( $bt_title ); ?></h2>
			<?php endif; ?>
			<p class="bt-empty-box__text"><?php echo esc_html( $bt_text ); ?></p>
			<?php if ( current_user_can( 'manage_options' ) ) : ?>
				<a class="bt-btn bt-btn--dark bt-btn--sm" href="<?php echo esc_url( admin_url( 'themes.php?page=bagheri-tools&tab=tools' ) ); ?>">
					<?php esc_html_e( 'رفتن به ابزار راه‌اندازی پوسته', 'bagheri-tools' ); ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</section>
