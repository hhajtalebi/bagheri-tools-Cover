<?php
/**
 * Page header: title, subtitle and breadcrumb.
 *
 * @package Bagheri_Tools
 */

$bt_title    = isset( $args['title'] ) ? $args['title'] : get_the_title();
$bt_subtitle = isset( $args['subtitle'] ) ? $args['subtitle'] : '';
$bt_align    = isset( $args['align'] ) ? $args['align'] : '';
?>
<header class="bt-page-header <?php echo esc_attr( $bt_align ? 'bt-page-header--' . $bt_align : '' ); ?>">
	<div class="bt-container">
		<?php bt_breadcrumbs(); ?>
		<h1 class="bt-page-header__title"><?php echo esc_html( $bt_title ); ?></h1>
		<?php if ( $bt_subtitle ) : ?>
			<p class="bt-page-header__subtitle"><?php echo esc_html( $bt_subtitle ); ?></p>
		<?php endif; ?>
	</div>
</header>
