<?php
/**
 * Blog sidebar: user widgets (if any) plus the built-in panels.
 *
 * @package Bagheri_Tools
 */

if ( ! bt_sidebar_has_content() ) {
	return;
}
?>
<aside class="bt-sidebar" aria-label="<?php esc_attr_e( 'ستون کنار', 'bagheri-tools' ); ?>">
	<?php
	if ( is_active_sidebar( 'blog-sidebar' ) ) {
		dynamic_sidebar( 'blog-sidebar' );
	}

	bt_sidebar_panels( 'blog' );
	?>
</aside>
