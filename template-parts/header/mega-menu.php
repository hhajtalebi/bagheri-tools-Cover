<?php
/**
 * Mega menu panel: product categories with their sub-categories.
 *
 * @package Bagheri_Tools
 */

$bt_args  = isset( $args ) ? $args : array();
$bt_terms = isset( $bt_args['categories'] ) ? $bt_args['categories'] : bt_product_categories( 20, 'name' );

if ( empty( $bt_terms ) ) {
	return;
}
?>
<div class="bt-mega" id="bt-mega" data-bt-mega hidden>
	<div class="bt-container bt-mega__inner">
		<div class="bt-mega__grid">
			<?php
			foreach ( $bt_terms as $bt_term ) :
				$bt_children = bt_product_subcategories( $bt_term->term_id, 6 );
				$bt_thumb_id = (int) get_term_meta( $bt_term->term_id, 'thumbnail_id', true );
				?>
				<div class="bt-mega__col">
					<a class="bt-mega__head" href="<?php echo esc_url( get_term_link( $bt_term ) ); ?>">
						<span class="bt-mega__icon">
							<?php
							if ( $bt_thumb_id ) {
								echo wp_kses_post( wp_get_attachment_image( $bt_thumb_id, 'thumbnail', false, array( 'alt' => $bt_term->name, 'loading' => 'lazy' ) ) );
							} else {
								bt_icon( bt_category_icon( $bt_term->slug ), array( 'size' => 20 ) );
							}
							?>
						</span>
						<span class="bt-mega__title"><?php echo esc_html( $bt_term->name ); ?></span>
						<span class="bt-mega__count"><?php echo esc_html( bt_persian_digits( $bt_term->count ) ); ?></span>
					</a>

					<?php if ( $bt_children ) : ?>
						<ul class="bt-mega__list">
							<?php foreach ( $bt_children as $bt_child ) : ?>
								<li>
									<a href="<?php echo esc_url( get_term_link( $bt_child ) ); ?>"><?php echo esc_html( $bt_child->name ); ?></a>
								</li>
							<?php endforeach; ?>
							<li>
								<a class="bt-mega__all" href="<?php echo esc_url( get_term_link( $bt_term ) ); ?>">
									<?php esc_html_e( 'همه محصولات', 'bagheri-tools' ); ?>
								</a>
							</li>
						</ul>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="bt-mega__promo">
			<span class="bt-mega__promo-label"><?php esc_html_e( 'راهنمای خرید', 'bagheri-tools' ); ?></span>
			<h3 class="bt-mega__promo-title"><?php esc_html_e( 'ابزار مناسب کارتان را پیدا کنید', 'bagheri-tools' ); ?></h3>
			<p class="bt-mega__promo-text"><?php esc_html_e( 'کارشناسان ما در انتخاب ابزار درست کنار شما هستند.', 'bagheri-tools' ); ?></p>
			<a class="bt-btn bt-btn--accent bt-btn--sm" href="<?php echo esc_url( bt_link( 'contact' ) ); ?>">
				<?php esc_html_e( 'مشاوره تلفنی', 'bagheri-tools' ); ?>
			</a>
		</div>
	</div>
</div>
