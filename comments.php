<?php
/**
 * Comments template.
 *
 * @package Bagheri_Tools
 */

if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="bt-comments">

	<?php if ( have_comments() ) : ?>
		<h2 class="bt-comments__title">
			<?php
			$bt_count = get_comments_number();
			printf(
				/* translators: %s: comment count */
				esc_html( _n( '%s دیدگاه', '%s دیدگاه', $bt_count, 'bagheri-tools' ) ),
				esc_html( bt_persian_digits( $bt_count ) )
			);
			?>
		</h2>

		<ol class="bt-comments__list">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
					'avatar_size' => 56,
				)
			);
			?>
		</ol>

		<?php
		the_comments_pagination(
			array(
				'prev_text' => bt_get_icon( 'chevron-right', array( 'size' => 16 ) ) . '<span class="bt-sr-only">' . esc_html__( 'قبلی', 'bagheri-tools' ) . '</span>',
				'next_text' => bt_get_icon( 'chevron-left', array( 'size' => 16 ) ) . '<span class="bt-sr-only">' . esc_html__( 'بعدی', 'bagheri-tools' ) . '</span>',
			)
		);
		?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="bt-comments__closed"><?php esc_html_e( 'دیدگاه‌ها برای این مطلب بسته شده است.', 'bagheri-tools' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'class_form'           => 'bt-comment-form',
			'title_reply'          => esc_html__( 'دیدگاه خود را بنویسید', 'bagheri-tools' ),
			'title_reply_before'   => '<h3 id="reply-title" class="bt-comment-form__title">',
			'title_reply_after'    => '</h3>',
			'comment_notes_before' => '<p class="bt-comment-form__notes">' . esc_html__( 'ایمیل شما منتشر نخواهد شد. بخش‌های الزامی با * مشخص شده‌اند.', 'bagheri-tools' ) . '</p>',
			'label_submit'         => esc_html__( 'ارسال دیدگاه', 'bagheri-tools' ),
			'class_submit'         => 'bt-btn bt-btn--accent',
			'comment_field'        => '<p class="bt-field"><label for="comment">' . esc_html__( 'دیدگاه شما', 'bagheri-tools' ) . ' <span class="required">*</span></label><textarea id="comment" name="comment" rows="5" required></textarea></p>',
			'fields'               => array(
				'author' => '<p class="bt-field bt-field--half"><label for="author">' . esc_html__( 'نام', 'bagheri-tools' ) . ' <span class="required">*</span></label><input id="author" name="author" type="text" required></p>',
				'email'  => '<p class="bt-field bt-field--half"><label for="email">' . esc_html__( 'ایمیل', 'bagheri-tools' ) . ' <span class="required">*</span></label><input id="email" name="email" type="email" required></p>',
				'url'    => '<p class="bt-field"><label for="url">' . esc_html__( 'وب‌سایت', 'bagheri-tools' ) . '</label><input id="url" name="url" type="url"></p>',
			),
		)
	);
	?>
</div>
