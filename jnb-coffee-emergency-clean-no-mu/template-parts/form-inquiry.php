<?php
$form_type    = isset( $args['type'] ) ? $args['type'] : 'contact';
$is_event     = 'event_booking' === $form_type;
$is_franchise = 'franchise' === $form_type;
$is_training  = 'training' === $form_type;
$form_enabled = jnbcoffee_setting( 'form_enabled', 1 );
$form_disabled_message = jnbcoffee_setting( 'form_disabled_message', 'We are currently not accepting new inquiries. Please contact us via phone or email.' );
if ( ! $form_enabled ) {
	echo '<div class="form-notice error" role="alert">' . esc_html( $form_disabled_message ) . '</div>';
	return;
}
$form_success_msg = jnbcoffee_setting( 'form_success', 'Thank you! Your message has been sent. We will get back to you soon.' );
$form_error_msg   = jnbcoffee_setting( 'form_error', 'Something went wrong. Please try again or email us directly.' );
$has_notice = isset( $_GET['form_sent'] ) && '1' === $_GET['form_sent'];
$has_error  = isset( $_GET['error'] ) && sanitize_text_field( wp_unslash( $_GET['error'] ) );
$entry_ref  = '';
$saved_only = false;
if ( ! $has_notice && ! $has_error && isset( $_GET['jnb_form_id'] ) ) {
	$token = sanitize_key( wp_unslash( $_GET['jnb_form_id'] ) );
	$data  = get_transient( 'jnb_success_' . $token );
	if ( $data ) {
		$has_notice = true;
		$entry_ref  = is_array( $data ) && isset( $data['ref'] ) ? $data['ref'] : '';
		$saved_only = is_array( $data ) && ! empty( $data['saved_only'] );
		delete_transient( 'jnb_success_' . $token );
	} elseif ( get_transient( 'jnb_error_' . $token ) ) {
		$has_error = true;
		delete_transient( 'jnb_error_' . $token );
	}
}
?><form class="contact-form" id="jnb-form" data-jnb-form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" enctype="multipart/form-data" data-success="<?php echo esc_attr( $form_success_msg ); ?>" data-error="<?php echo esc_attr( $form_error_msg ); ?>">
	<div class="form-notice-area" aria-live="polite">
		<?php if ( $has_notice ) : ?>
			<div class="form-notice success" role="alert"><?php echo esc_html( $saved_only ? __( 'Thank you! Your message has been received and saved. Our team can view it in the admin dashboard.', 'jnbcoffee' ) : $form_success_msg ); ?><?php if ( $entry_ref ) : ?><br><small><?php echo esc_html( sprintf( __( 'Your reference: %s', 'jnbcoffee' ), $entry_ref ) ); ?> - <a href="<?php echo esc_url( home_url( '/verify/' . rawurlencode( $entry_ref ) . '/' ) ); ?>"><?php esc_html_e( 'Verify', 'jnbcoffee' ); ?></a></small><?php endif; ?></div>
		<?php elseif ( $has_error ) : ?>
			<div class="form-notice error" role="alert"><?php echo esc_html( $form_error_msg ); ?></div>
		<?php endif; ?>
	</div>
	<?php wp_nonce_field( 'jnb_form', 'jnb_nonce' ); ?>
	<input type="hidden" name="action" value="jnb_inquiry">
	<input type="hidden" name="jnb_form" value="<?php echo esc_attr( $form_type ); ?>">
	<input type="hidden" name="_language" value="<?php echo esc_attr( get_bloginfo( 'language' ) ); ?>">
	<input type="hidden" name="_gotcha" style="display:none!important" tabindex="-1" autocomplete="off" aria-hidden="true">
	<input type="hidden" name="_jnb_ts" value="" data-jnb-ts>
	<?php if ( $is_training ) : ?>
	<input type="hidden" name="level" value="">
	<?php endif; ?>
	<div class="form-row">
		<label><?php echo esc_html( jnbcoffee_design_setting( 'form_label_name', 'Name' ) ); ?><input name="name" autocomplete="name" maxlength="100" required placeholder="<?php echo esc_attr( jnbcoffee_design_setting( 'form_placeholder_name' ) ); ?>"></label>
		<label><?php echo esc_html( jnbcoffee_design_setting( 'form_label_email', 'Email' ) ); ?><input name="email" type="email" autocomplete="email" maxlength="254" required placeholder="<?php echo esc_attr( jnbcoffee_design_setting( 'form_placeholder_email' ) ); ?>"></label>
		<label><?php echo esc_html( jnbcoffee_design_setting( 'form_label_phone', 'Phone' ) ); ?><input name="phone" autocomplete="tel"></label>
	</div>
	<?php if ( $is_event ) : ?>
	<div class="form-row">
		<label><?php esc_html_e( 'Preferred Date', 'jnbcoffee' ); ?><input name="event_date" type="date"></label>
		<label><?php esc_html_e( 'Guests', 'jnbcoffee' ); ?><input name="guests" type="number" min="1"></label>
	</div>
	<div class="form-row form-row-3">
		<label><?php esc_html_e( 'Event Type', 'jnbcoffee' ); ?>
			<select name="event_type">
				<option value=""><?php echo esc_html( jnbcoffee_design_setting( 'form_select_placeholder', 'Select an option' ) ); ?></option>
				<option><?php esc_html_e( 'Birthday', 'jnbcoffee' ); ?></option>
				<option><?php esc_html_e( 'Anniversary', 'jnbcoffee' ); ?></option>
				<option><?php esc_html_e( 'Corporate', 'jnbcoffee' ); ?></option>
				<option><?php esc_html_e( 'Baby Shower', 'jnbcoffee' ); ?></option>
				<option><?php esc_html_e( 'Private Dining', 'jnbcoffee' ); ?></option>
				<option><?php esc_html_e( 'Other', 'jnbcoffee' ); ?></option>
			</select>
		</label>
		<label><?php esc_html_e( 'Package', 'jnbcoffee' ); ?>
			<select name="package">
				<option value=""><?php echo esc_html( jnbcoffee_design_setting( 'form_select_placeholder', 'Select an option' ) ); ?></option>
				<option><?php esc_html_e( 'Coffee & Cake', 'jnbcoffee' ); ?></option>
				<option><?php esc_html_e( 'Full Celebration', 'jnbcoffee' ); ?></option>
				<option><?php esc_html_e( 'Private Dining', 'jnbcoffee' ); ?></option>
			</select>
		</label>
	</div>
	<?php endif; ?>
	<?php if ( $is_franchise ) : ?>
	<div class="form-row">
		<label><?php esc_html_e( 'Location Preference', 'jnbcoffee' ); ?><input name="location" placeholder="<?php esc_attr_e( 'e.g. Bharatpur, Pokhara', 'jnbcoffee' ); ?>"></label>
		<label><?php esc_html_e( 'Investment Range', 'jnbcoffee' ); ?>
			<select name="investment">
				<option value=""><?php echo esc_html( jnbcoffee_design_setting( 'form_select_range_placeholder', 'Select a range' ) ); ?></option>
				<option><?php esc_html_e( 'Under 10 Lakhs', 'jnbcoffee' ); ?></option>
				<option><?php esc_html_e( '10 - 25 Lakhs', 'jnbcoffee' ); ?></option>
				<option><?php esc_html_e( '25 - 50 Lakhs', 'jnbcoffee' ); ?></option>
				<option><?php esc_html_e( '50 Lakhs+', 'jnbcoffee' ); ?></option>
			</select>
		</label>
	</div>
	<label><?php echo esc_html( jnbcoffee_design_setting( 'form_label_experience', 'Experience' ) ); ?><textarea name="experience" rows="2" placeholder="<?php echo esc_attr( jnbcoffee_design_setting( 'form_placeholder_experience', 'Tell us about your background...' ) ); ?>"></textarea></label>
	<?php endif; ?>
	<?php if ( $is_training ) :
		$training_durations = jnbcoffee_training_durations();
		$course_posts = get_posts( array( 'post_type' => 'course', 'posts_per_page' => -1, 'meta_key' => '_course_status', 'meta_value' => 'show', 'orderby' => 'menu_order', 'order' => 'ASC', 'suppress_filters' => true ) );
	?>
	<div class="form-row">
		<label><?php esc_html_e( 'Course', 'jnbcoffee' ); ?>
			<select name="course">
				<option value=""><?php echo esc_html( jnbcoffee_design_setting( 'form_select_placeholder', 'Select an option' ) ); ?></option>
				<?php foreach ( $course_posts as $cp ) : ?>
				<option value="<?php echo esc_attr( get_the_title( $cp ) ); ?>"><?php echo esc_html( get_the_title( $cp ) ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>
		<label><?php esc_html_e( 'Duration', 'jnbcoffee' ); ?>
			<select name="duration">
				<option value=""><?php echo esc_html( jnbcoffee_design_setting( 'form_select_placeholder', 'Select an option' ) ); ?></option>
				<?php foreach ( $training_durations as $d ) : $duration_name = is_array( $d ) && isset( $d['name'] ) ? $d['name'] : $d; if ( ! empty( $duration_name ) ) : ?>
				<option value="<?php echo esc_attr( $duration_name ); ?>"><?php echo esc_html( $duration_name ); ?></option>
				<?php endif; endforeach; ?>
			</select>
		</label>
	</div>
	<?php endif; ?>
	<?php if ( $is_training || $is_franchise ) : ?>
		<?php jnbcoffee_file_upload_field( 'file_upload', $is_training ? __( 'CV or Supporting Document', 'jnbcoffee' ) : __( 'Business Profile or Supporting Document', 'jnbcoffee' ) ); ?>
	<?php endif; ?>
	<label><?php echo esc_html( $is_event ? __( 'Notes', 'jnbcoffee' ) : jnbcoffee_design_setting( 'form_label_message', 'Message' ) ); ?><textarea name="message" rows="6" required placeholder="<?php echo esc_attr( jnbcoffee_design_setting( 'form_placeholder_message' ) ); ?>"></textarea></label>
	<button class="button button-dark" type="submit"><?php echo esc_html( $is_event ? jnbcoffee_design_setting( 'form_btn_booking', 'Send Booking' ) : ( $is_franchise ? jnbcoffee_design_setting( 'form_btn_franchise', 'Send Inquiry' ) : ( $is_training ? jnbcoffee_design_setting( 'form_btn_training', 'Enroll Now' ) : jnbcoffee_design_setting( 'form_btn_contact', 'Send Message' ) ) ) ); ?></button>
</form>
