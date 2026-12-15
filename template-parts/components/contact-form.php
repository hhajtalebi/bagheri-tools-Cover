<?php
/**
 * Contact form (secure, nonce protected, sends mail to the store address).
 *
 * @package Bagheri_Tools
 */

$bt_options = bt_options();
?>
<div class="bt-contact-form-wrap">
	<?php bt_contact_form_message(); ?>

	<form class="bt-contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="bt_contact">
		<?php wp_nonce_field( 'bt_contact_form', 'bt_contact_nonce' ); ?>

		<p class="bt-field bt-hp" aria-hidden="true">
			<label for="bt_contact_hp"><?php esc_html_e( 'این فیلد را خالی بگذارید', 'bagheri-tools' ); ?></label>
			<input type="text" id="bt_contact_hp" name="bt_contact_hp" tabindex="-1" autocomplete="off">
		</p>

		<div class="bt-form-grid">
			<p class="bt-field">
				<label for="bt_name"><?php esc_html_e( 'نام و نام خانوادگی', 'bagheri-tools' ); ?> <span class="required">*</span></label>
				<input type="text" id="bt_name" name="bt_name" required maxlength="80">
			</p>

			<p class="bt-field">
				<label for="bt_email"><?php esc_html_e( 'ایمیل', 'bagheri-tools' ); ?> <span class="required">*</span></label>
				<input type="email" id="bt_email" name="bt_email" required maxlength="120" dir="ltr">
			</p>

			<p class="bt-field">
				<label for="bt_phone"><?php esc_html_e( 'شماره تماس', 'bagheri-tools' ); ?></label>
				<input type="tel" id="bt_phone" name="bt_phone" maxlength="20" dir="ltr">
			</p>

			<p class="bt-field">
				<label for="bt_subject"><?php esc_html_e( 'موضوع', 'bagheri-tools' ); ?></label>
				<input type="text" id="bt_subject" name="bt_subject" maxlength="120">
			</p>
		</div>

		<p class="bt-field">
			<label for="bt_message"><?php esc_html_e( 'متن پیام', 'bagheri-tools' ); ?> <span class="required">*</span></label>
			<textarea id="bt_message" name="bt_message" rows="6" required></textarea>
		</p>

		<p class="bt-field bt-field--submit">
			<button type="submit" class="bt-btn bt-btn--accent">
				<?php bt_icon( 'mail', array( 'size' => 18 ) ); ?>
				<?php esc_html_e( 'ارسال پیام', 'bagheri-tools' ); ?>
			</button>
			<?php if ( $bt_options['phone'] ) : ?>
				<a class="bt-contact-form__call" href="<?php echo esc_url( bt_tel_link( $bt_options['phone'] ) ); ?>">
					<?php esc_html_e( 'یا تماس تلفنی:', 'bagheri-tools' ); ?>
					<strong dir="ltr"><?php echo esc_html( $bt_options['phone'] ); ?></strong>
				</a>
			<?php endif; ?>
		</p>
	</form>
</div>
