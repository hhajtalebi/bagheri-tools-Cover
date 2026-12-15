<?php
/**
 * Default search form.
 *
 * @package Bagheri_Tools
 */

$bt_id = 'bt-search-' . wp_unique_id();
?>
<form role="search" method="get" class="bt-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="bt-sr-only" for="<?php echo esc_attr( $bt_id ); ?>"><?php esc_html_e( 'جست‌وجو', 'bagheri-tools' ); ?></label>
	<div class="bt-search__field">
		<?php bt_icon( 'search', array( 'size' => 20, 'class' => 'bt-search__icon' ) ); ?>
		<input type="search" id="<?php echo esc_attr( $bt_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'جست‌وجو…', 'bagheri-tools' ); ?>">
		<button type="submit" class="bt-search__submit"><?php esc_html_e( 'جست‌وجو', 'bagheri-tools' ); ?></button>
	</div>
</form>
