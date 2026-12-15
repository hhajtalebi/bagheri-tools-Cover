<?php
/**
 * Front page fallback when the site is set to "latest posts".
 *
 * @package Bagheri_Tools
 */

$bt_options = bt_options();
?>
<section class="bt-page-header">
	<div class="bt-container">
		<h1 class="bt-page-header__title"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
		<p class="bt-page-header__subtitle"><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
	</div>
</section>

<div class="bt-container bt-section">
	<div class="bt-posts-grid bt-posts-grid--archive">
		<?php
		if ( have_posts() ) {
			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/components/post-card' );
			}
		} else {
			echo '<div class="bt-empty-box"><p class="bt-empty-box__text">' . esc_html__( 'هنوز مطلبی منتشر نشده است.', 'bagheri-tools' ) . '</p></div>';
		}
		?>
	</div>

	<?php bt_pagination(); ?>
</div>
