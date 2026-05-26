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
$form_intro_map   = array(
	'contact'       => array(
		'title' => jnbcoffee_design_setting( 'form_contact_title', 'Send us a message' ),
		'text'  => jnbcoffee_design_setting( 'form_contact_text', 'Share your question and our team will reply as soon as possible.' ),
	),
	'event_booking' => array(
		'title' => jnbcoffee_design_setting( 'form_event_title', 'Plan your event' ),
		'text'  => jnbcoffee_design_setting( 'form_event_text', 'Tell us your date, guest count, and celebration style so we can guide the next step.' ),
	),
	'franchise'     => array(
		'title' => jnbcoffee_design_setting( 'form_franchise_title', 'Start your franchise inquiry' ),
		'text'  => jnbcoffee_design_setting( 'form_franchise_text', 'Share your location and investment plan so we can review fit and follow up.' ),
	),
	'training'      => array(
		'title' => jnbcoffee_design_setting( 'form_training_title', 'Enroll in training' ),
		'text'  => jnbcoffee_design_setting( 'form_training_text', 'Choose a course and send your details. We will contact you with schedule and fee information.' ),
	),
);
$form_intro       = isset( $form_intro_map[ $form_type ] ) ? $form_intro_map[ $form_type ] : $form_intro_map['contact'];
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
?><form class="contact-form" id="jnb-form" data-jnb-form action="<?php echo esc_url( remove_query_arg( array( 'jnb_form_id', 'form_sent', 'error' ) ) ); ?>" method="post" enctype="multipart/form-data" data-success="<?php echo esc_attr( $form_success_msg ); ?>" data-error="<?php echo esc_attr( $form_error_msg ); ?>" novalidate>
	<div class="form-panel-head">
		<p class="form-kicker"><?php echo esc_html( jnbcoffee_design_setting( 'form_kicker', 'Quick Inquiry' ) ); ?></p>
		<h2><?php echo esc_html( $form_intro['title'] ); ?></h2>
		<p><?php echo esc_html( $form_intro['text'] ); ?></p>
	</div>
	<div class="form-notice-area" aria-live="polite">
		<?php if ( $has_notice ) : ?>
			<div class="form-notice success" role="alert"><?php echo esc_html( $saved_only ? jnbcoffee_design_setting( 'form_saved_only_message', 'Thank you! Your message has been received. Our team can view it in the admin dashboard.' ) : $form_success_msg ); ?><?php if ( $entry_ref ) : ?><br><small><?php echo esc_html( jnbcoffee_design_setting( 'form_reference_label', 'Your reference' ) . ': ' . $entry_ref ); ?> - <a href="<?php echo esc_url( home_url( '/verify/' . rawurlencode( $entry_ref ) . '/' ) ); ?>"><?php echo esc_html( jnbcoffee_design_setting( 'cert_search_btn', 'Verify' ) ); ?></a></small><?php endif; ?></div>
		<?php elseif ( $has_error ) : ?>
			<div class="form-notice error" role="alert"><?php echo esc_html( $form_error_msg ); ?></div>
		<?php endif; ?>
	</div>
	<?php wp_nonce_field( 'jnb_form', 'jnb_nonce' ); ?>
	<input type="hidden" name="jnb_form" value="<?php echo esc_attr( $form_type ); ?>">
	<input type="hidden" name="_language" value="<?php echo esc_attr( get_bloginfo( 'language' ) ); ?>">
	<input type="hidden" name="_gotcha" style="display:none!important" tabindex="-1" autocomplete="off" aria-hidden="true">
	<input type="hidden" name="_jnb_ts" value="" data-jnb-ts>
	<?php if ( $is_training ) : ?>
	<input type="hidden" name="level" value="">
	<?php endif; ?>
	<div class="form-row">
		<label><?php echo esc_html( jnbcoffee_design_setting( 'form_label_name', 'Name' ) ); ?><span class="form-required">*</span><input name="name" autocomplete="name" maxlength="100" required placeholder="<?php echo esc_attr( jnbcoffee_design_setting( 'form_placeholder_name' ) ); ?>"></label>
		<label><?php echo esc_html( jnbcoffee_design_setting( 'form_label_email', 'Email' ) ); ?><span class="form-required">*</span><input name="email" type="email" autocomplete="email" maxlength="254" required placeholder="<?php echo esc_attr( jnbcoffee_design_setting( 'form_placeholder_email' ) ); ?>"></label>
		<label><?php echo esc_html( jnbcoffee_design_setting( 'form_label_phone', 'Phone' ) ); ?><input name="phone" autocomplete="tel" placeholder="<?php echo esc_attr( jnbcoffee_design_setting( 'form_placeholder_phone', '+977 98...' ) ); ?>"></label>
	</div>
	<?php if ( $is_event ) : ?>
	<div class="form-row">
		<label><?php echo esc_html( jnbcoffee_design_setting( 'form_label_event_date', 'Preferred Date' ) ); ?><span class="form-required">*</span><input name="event_date" type="date" required></label>
		<label><?php echo esc_html( jnbcoffee_design_setting( 'form_label_guests', 'Guests' ) ); ?><span class="form-required">*</span><input name="guests" type="number" min="1" required placeholder="<?php echo esc_attr( jnbcoffee_design_setting( 'form_placeholder_guests', 'How many people?' ) ); ?>"></label>
	</div>
	<div class="form-row form-row-3">
		<label><?php echo esc_html( jnbcoffee_design_setting( 'form_label_event_type', 'Event Type' ) ); ?>
			<select name="event_type">
				<option value=""><?php echo esc_html( jnbcoffee_design_setting( 'form_select_placeholder', 'Select an option' ) ); ?></option>
				<option><?php echo esc_html( jnbcoffee_design_setting( 'form_event_option_birthday', 'Birthday' ) ); ?></option>
				<option><?php echo esc_html( jnbcoffee_design_setting( 'form_event_option_anniversary', 'Anniversary' ) ); ?></option>
				<option><?php echo esc_html( jnbcoffee_design_setting( 'form_event_option_corporate', 'Corporate' ) ); ?></option>
				<option><?php echo esc_html( jnbcoffee_design_setting( 'form_event_option_baby', 'Baby Shower' ) ); ?></option>
				<option><?php echo esc_html( jnbcoffee_design_setting( 'form_event_option_private', 'Private Dining' ) ); ?></option>
				<option><?php echo esc_html( jnbcoffee_design_setting( 'form_option_other', 'Other' ) ); ?></option>
			</select>
		</label>
		<label><?php echo esc_html( jnbcoffee_design_setting( 'form_label_package', 'Package' ) ); ?>
			<select name="package">
				<option value=""><?php echo esc_html( jnbcoffee_design_setting( 'form_select_placeholder', 'Select an option' ) ); ?></option>
				<option><?php echo esc_html( jnbcoffee_setting( 'package_1_heading', 'Coffee & Cake' ) ); ?></option>
				<option><?php echo esc_html( jnbcoffee_setting( 'package_2_heading', 'Full Celebration' ) ); ?></option>
				<option><?php echo esc_html( jnbcoffee_setting( 'package_3_heading', 'Private Dining' ) ); ?></option>
			</select>
		</label>
	</div>
	<?php endif; ?>
	<?php if ( $is_franchise ) : ?>
	<div class="form-row">
		<label><?php echo esc_html( jnbcoffee_design_setting( 'form_label_location', 'Location Preference' ) ); ?><input name="location" placeholder="<?php echo esc_attr( jnbcoffee_design_setting( 'form_placeholder_location', 'e.g. Bharatpur, Pokhara' ) ); ?>"></label>
		<label><?php echo esc_html( jnbcoffee_design_setting( 'form_label_investment', 'Investment Range' ) ); ?>
			<select name="investment">
				<option value=""><?php echo esc_html( jnbcoffee_design_setting( 'form_select_range_placeholder', 'Select a range' ) ); ?></option>
				<option><?php echo esc_html( jnbcoffee_design_setting( 'form_investment_under_10', 'Under 10 Lakhs' ) ); ?></option>
				<option><?php echo esc_html( jnbcoffee_design_setting( 'form_investment_10_25', '10 - 25 Lakhs' ) ); ?></option>
				<option><?php echo esc_html( jnbcoffee_design_setting( 'form_investment_25_50', '25 - 50 Lakhs' ) ); ?></option>
				<option><?php echo esc_html( jnbcoffee_design_setting( 'form_investment_50_plus', '50 Lakhs+' ) ); ?></option>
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
		<label><?php echo esc_html( jnbcoffee_design_setting( 'form_label_course', 'Course' ) ); ?>
			<select name="course">
				<option value=""><?php echo esc_html( jnbcoffee_design_setting( 'form_select_placeholder', 'Select an option' ) ); ?></option>
				<?php foreach ( $course_posts as $cp ) : ?>
				<option value="<?php echo esc_attr( get_the_title( $cp ) ); ?>"><?php echo esc_html( get_the_title( $cp ) ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>
		<label><?php echo esc_html( jnbcoffee_design_setting( 'form_label_duration', 'Duration' ) ); ?>
			<select name="duration">
				<option value=""><?php echo esc_html( jnbcoffee_design_setting( 'form_select_placeholder', 'Select an option' ) ); ?></option>
				<?php foreach ( $training_durations as $d ) : if ( ! empty( $d['name'] ) ) : ?>
				<option value="<?php echo esc_attr( $d['name'] ); ?>"><?php echo esc_html( $d['name'] ); ?></option>
				<?php endif; endforeach; ?>
			</select>
		</label>
	</div>
	<?php endif; ?>
	<?php if ( $is_training || $is_franchise ) : ?>
		<?php jnbcoffee_file_upload_field( 'file_upload', $is_training ? __( 'CV or Supporting Document', 'jnbcoffee' ) : __( 'Business Profile or Supporting Document', 'jnbcoffee' ) ); ?>
	<?php endif; ?>
	<label><?php echo esc_html( $is_event ? jnbcoffee_design_setting( 'form_label_notes', 'Notes' ) : jnbcoffee_design_setting( 'form_label_message', 'Message' ) ); ?><span class="form-required">*</span><textarea name="message" rows="6" required placeholder="<?php echo esc_attr( jnbcoffee_design_setting( 'form_placeholder_message' ) ); ?>"></textarea></label>
	<button class="button button-dark" type="submit"><?php echo esc_html( $is_event ? jnbcoffee_design_setting( 'form_btn_booking', 'Send Booking' ) : ( $is_franchise ? jnbcoffee_design_setting( 'form_btn_franchise', 'Send Inquiry' ) : ( $is_training ? jnbcoffee_design_setting( 'form_btn_training', 'Enroll Now' ) : jnbcoffee_design_setting( 'form_btn_contact', 'Send Message' ) ) ) ); ?></button>
</form>
