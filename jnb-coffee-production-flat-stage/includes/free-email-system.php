<?php
/**
 * Free Email System
 * Zero-cost email using WordPress wp_mail
 *
 * @package jnbcoffee
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---- Configure Free Email System ---- */
add_action( 'init', 'jnbcoffee_configure_free_email' );
function jnbcoffee_configure_free_email() {
	// Set up WordPress mail to use server's mail function
	add_filter( 'wp_mail_from', 'jnbcoffee_free_email_from' );
	add_filter( 'wp_mail_from_name', 'jnbcoffee_free_email_from_name' );
	add_filter( 'wp_mail_content_type', 'jnbcoffee_free_email_content_type' );
}

function jnbcoffee_free_email_from() {
	$email = jnbcoffee_setting( 'email', get_option( 'admin_email' ) );
	return sanitize_email( $email );
}

function jnbcoffee_free_email_from_name() {
	return jnbcoffee_setting( 'brand_name', 'J&B Coffee Hetauda' );
}

function jnbcoffee_free_email_content_type() {
	return 'text/html';
}

/* ---- Send HTML Email Template ---- */
function jnbcoffee_send_free_email( $to, $subject, $message, $attachments = array() ) {
	// Get brand settings
	$brand_name = jnbcoffee_setting( 'brand_name', 'J&B Coffee Hetauda' );
	$brand_email = jnbcoffee_setting( 'email', get_option( 'admin_email' ) );
	$site_url = home_url();
	$logo_url = jnbcoffee_setting( 'logo' );
	
	// Build HTML email template
	$html = '<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>' . esc_html( $subject ) . '</title>
<style>
	body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
	.container { max-width: 600px; margin: 0 auto; background: #fff; }
	.header { background: linear-gradient(135deg, #7a3a3a, #5e2525); padding: 30px; text-align: center; color: #fff; }
	.header h1 { margin: 0; font-size: 28px; }
	.content { padding: 30px; }
	.footer { background: #f9f9f9; padding: 20px; text-align: center; font-size: 12px; color: #666; }
	.button { display: inline-block; padding: 12px 24px; background: #7a3a3a; color: #fff; text-decoration: none; border-radius: 4px; }
	.button:hover { background: #5e2525; }
</style>
</head>
<body>
<div class="container">
	<div class="header">
		<h1>' . esc_html( $brand_name ) . '</h1>
	</div>
	<div class="content">
		' . $message . '
	</div>
	<div class="footer">
		<p>&copy; ' . date( 'Y' ) . ' ' . esc_html( $brand_name ) . '</p>
		<p><a href="' . esc_url( $site_url ) . '">' . esc_url( $site_url ) . '</a></p>
		<p>Contact us: <a href="mailto:' . esc_html( $brand_email ) . '">' . esc_html( $brand_email ) . '</a></p>
	</div>
</div>
</body>
</html>';
	
	// Send email
	$headers = array(
		'From: ' . $brand_name . ' <' . $brand_email . '>',
		'Content-Type: text/html; charset=UTF-8',
	);
	
	return wp_mail( $to, $subject, $html, $headers, $attachments );
}

/* ---- Email Templates for Different Purposes ---- */

// Certificate verification email
function jnbcoffee_send_certificate_email( $to, $certificate_data ) {
	$subject = 'Your Certificate from J&B Coffee Hetauda';
	
	$message = '<h2>Certificate Verification</h2>
	<p>Dear ' . esc_html( $certificate_data['name'] ) . ',</p>
	<p>Your certificate has been successfully generated.</p>
	<p><strong>Reference:</strong> ' . esc_html( $certificate_data['reference'] ) . '</p>
	<p><strong>Course:</strong> ' . esc_html( $certificate_data['course'] ) . '</p>
	<p><strong>Duration:</strong> ' . esc_html( $certificate_data['duration'] ) . '</p>
	<p>You can verify your certificate at:</p>
	<p><a href="' . esc_url( $certificate_data['verify_url'] ) . '" class="button">Verify Certificate</a></p>
	<p>Or scan the QR code attached to this email.</p>
	<p>Thank you for choosing J&B Coffee Hetauda!</p>';
	
	return jnbcoffee_send_free_email( $to, $subject, $message );
}

// Form submission confirmation
function jnbcoffee_send_form_confirmation( $to, $form_data ) {
	$subject = 'Thank you for your submission - J&B Coffee';
	
	$message = '<h2>Form Submission Received</h2>
	<p>Dear ' . esc_html( $form_data['name'] ) . ',</p>
	<p>Thank you for submitting your information to J&B Coffee Hetauda.</p>
	<p><strong>Reference:</strong> ' . esc_html( $form_data['reference'] ) . '</p>
	<p>We have received your ' . esc_html( $form_data['form_type'] ) . ' form and will review it shortly.</p>
	<p>If you have any questions, please contact us.</p>
	<p>Best regards,<br>J&B Coffee Hetauda Team</p>';
	
	return jnbcoffee_send_free_email( $to, $subject, $message );
}

// Training enrollment confirmation
function jnbcoffee_send_training_enrollment( $to, $enrollment_data ) {
	$subject = 'Training Enrollment Confirmed - J&B Coffee';
	
	$message = '<h2>Training Enrollment Confirmed</h2>
	<p>Dear ' . esc_html( $enrollment_data['name'] ) . ',</p>
	<p>Your enrollment for ' . esc_html( $enrollment_data['course'] ) . ' has been confirmed.</p>
	<p><strong>Course:</strong> ' . esc_html( $enrollment_data['course'] ) . '</p>
	<p><strong>Level:</strong> ' . esc_html( $enrollment_data['level'] ) . '</p>
	<p><strong>Start Date:</strong> ' . esc_html( $enrollment_data['start_date'] ) . '</p>
	<p>We will contact you with further details.</p>
	<p>Best regards,<br>J&B Coffee Hetauda Team</p>';
	
	return jnbcoffee_send_free_email( $to, $subject, $message );
}

// Franchise inquiry response
function jnbcoffee_send_franchise_response( $to, $inquiry_data ) {
	$subject = 'Franchise Inquiry Received - J&B Coffee';
	
	$message = '<h2>Franchise Inquiry</h2>
	<p>Dear ' . esc_html( $inquiry_data['name'] ) . ',</p>
	<p>Thank you for your interest in franchising with J&B Coffee.</p>
	<p>We have received your inquiry and will review your proposal.</p>
	<p><strong>Location:</strong> ' . esc_html( $inquiry_data['location'] ) . '</p>
	<p><strong>Investment:</strong> ' . esc_html( $inquiry_data['investment'] ) . '</p>
	<p>Our team will contact you within 2-3 business days.</p>
	<p>Best regards,<br>J&B Coffee Franchise Team</p>';
	
	return jnbcoffee_send_free_email( $to, $subject, $message );
}

// Event booking confirmation
function jnbcoffee_send_event_booking( $to, $booking_data ) {
	$subject = 'Event Booking Confirmed - J&B Coffee';
	
	$message = '<h2>Event Booking Confirmed</h2>
	<p>Dear ' . esc_html( $booking_data['name'] ) . ',</p>
	<p>Your booking for ' . esc_html( $booking_data['event'] ) . ' has been confirmed.</p>
	<p><strong>Event:</strong> ' . esc_html( $booking_data['event'] ) . '</p>
	<p><strong>Date:</strong> ' . esc_html( $booking_data['date'] ) . '</p>
	<p><strong>Time:</strong> ' . esc_html( $booking_data['time'] ) . '</p>
	<p><strong>Guests:</strong> ' . esc_html( $booking_data['guests'] ) . '</p>
	<p>We look forward to seeing you!</p>
	<p>Best regards,<br>J&B Coffee Events Team</p>';
	
	return jnbcoffee_send_free_email( $to, $subject, $message );
}

/* ---- Admin Email Notifications ---- */

// Notify admin of new form submission
function jnbcoffee_notify_admin_form_submission( $form_data ) {
	$admin_email = jnbcoffee_setting( 'form_recipient', get_option( 'admin_email' ) );
	$subject = 'New Form Submission - ' . $form_data['form_type'];
	
	$message = '<h2>New Form Submission</h2>
	<p>A new ' . esc_html( $form_data['form_type'] ) . ' form has been submitted.</p>
	<p><strong>Name:</strong> ' . esc_html( $form_data['name'] ) . '</p>
	<p><strong>Email:</strong> ' . esc_html( $form_data['email'] ) . '</p>
	<p><strong>Phone:</strong> ' . esc_html( $form_data['phone'] ) . '</p>
	<p><strong>Reference:</strong> ' . esc_html( $form_data['reference'] ) . '</p>
	<p><a href="' . admin_url( 'admin.php?page=jnbcoffee-certs' ) . '" class="button">View in Admin</a></p>';
	
	return jnbcoffee_send_free_email( $admin_email, $subject, $message );
}

// Notify admin of new certificate
function jnbcoffee_notify_admin_certificate( $certificate_data ) {
	$admin_email = jnbcoffee_setting( 'form_recipient', get_option( 'admin_email' ) );
	$subject = 'New Certificate Created';
	
	$message = '<h2>New Certificate Created</h2>
	<p>A new certificate has been created.</p>
	<p><strong>Name:</strong> ' . esc_html( $certificate_data['name'] ) . '</p>
	<p><strong>Reference:</strong> ' . esc_html( $certificate_data['reference'] ) . '</p>
	<p><strong>Course:</strong> ' . esc_html( $certificate_data['course'] ) . '</p>
	<p><a href="' . admin_url( 'admin.php?page=jnbcoffee-certs' ) . '" class="button">View Certificates</a></p>';
	
	return jnbcoffee_send_free_email( $admin_email, $subject, $message );
}

/* ---- Email Settings in Admin ---- */
add_action( 'admin_menu', 'jnbcoffee_free_email_settings_menu' );
function jnbcoffee_free_email_settings_menu() {
	add_submenu_page(
		'themes.php',
		'Email Settings',
		'Email Settings',
		'manage_options',
		'jnbcoffee-email-settings',
		'jnbcoffee_render_email_settings'
	);
}

function jnbcoffee_render_email_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Access denied' );
	}
	
	// Save settings
	if ( isset( $_POST['jnb_email_settings_nonce'] ) && wp_verify_nonce( $_POST['jnb_email_settings_nonce'], 'jnb_email_settings' ) ) {
		update_option( 'jnb_email_from_name', sanitize_text_field( $_POST['from_name'] ) );
		update_option( 'jnb_email_from_address', sanitize_email( $_POST['from_address'] ) );
		update_option( 'jnb_email_footer_text', sanitize_textarea_field( $_POST['footer_text'] ) );
		update_option( 'jnb_email_enable_notifications', isset( $_POST['enable_notifications'] ) ? 1 : 0 );
		
		echo '<div class="notice notice-success"><p>Email settings saved successfully!</p></div>';
	}
	
	$from_name = get_option( 'jnb_email_from_name', jnbcoffee_setting( 'brand_name', 'J&B Coffee Hetauda' ) );
	$from_address = get_option( 'jnb_email_from_address', jnbcoffee_setting( 'email', get_option( 'admin_email' ) ) );
	$footer_text = get_option( 'jnb_email_footer_text', '' );
	$enable_notifications = get_option( 'jnb_email_enable_notifications', 1 );
	
	?>
	<div class="wrap">
		<h1>Email Settings</h1>
		<p>Configure your free email system. No additional cost - uses WordPress built-in mail function.</p>
		
		<form method="post">
			<?php wp_nonce_field( 'jnb_email_settings', 'jnb_email_settings_nonce' ); ?>
			
			<table class="form-table">
				<tr>
					<th scope="row">From Name</th>
					<td>
						<input type="text" name="from_name" value="<?php echo esc_attr( $from_name ); ?>" class="regular-text">
						<p class="description">The name that appears in the "From" field of emails.</p>
					</td>
				</tr>
				<tr>
					<th scope="row">From Email Address</th>
					<td>
						<input type="email" name="from_address" value="<?php echo esc_attr( $from_address ); ?>" class="regular-text">
						<p class="description">The email address that sends emails. Uses server mail function.</p>
					</td>
				</tr>
				<tr>
					<th scope="row">Footer Text</th>
					<td>
						<textarea name="footer_text" rows="3" class="large-text"><?php echo esc_textarea( $footer_text ); ?></textarea>
						<p class="description">Custom footer text for all emails.</p>
					</td>
				</tr>
				<tr>
					<th scope="row">Admin Notifications</th>
					<td>
						<label>
							<input type="checkbox" name="enable_notifications" value="1" <?php checked( $enable_notifications, 1 ); ?>>
							Enable admin email notifications for new submissions
						</label>
					</td>
				</tr>
			</table>
			
			<p class="submit">
				<button type="submit" class="button button-primary">Save Settings</button>
			</p>
		</form>
		
		<hr>
		
		<h2>Test Email</h2>
		<p>Send a test email to verify your email system is working.</p>
		<form method="post">
			<?php wp_nonce_field( 'jnb_email_test', 'jnb_email_test_nonce' ); ?>
			<table class="form-table">
				<tr>
					<th scope="row">Send Test Email To</th>
					<td>
						<input type="email" name="test_email" value="<?php echo esc_attr( get_option( 'admin_email' ) ); ?>" class="regular-text" required>
					</td>
				</tr>
			</table>
			<p class="submit">
				<button type="submit" name="send_test_email" class="button">Send Test Email</button>
			</p>
		</form>
		
		<?php
		if ( isset( $_POST['send_test_email'] ) && isset( $_POST['jnb_email_test_nonce'] ) && wp_verify_nonce( $_POST['jnb_email_test_nonce'], 'jnb_email_test' ) ) {
			$test_email = sanitize_email( $_POST['test_email'] );
			$test_subject = 'Test Email from J&B Coffee';
			$test_message = '<h2>Test Email</h2><p>This is a test email to verify your email system is working correctly.</p><p>If you received this email, your email system is configured properly!</p>';
			
			$result = jnbcoffee_send_free_email( $test_email, $test_subject, $test_message );
			
			if ( $result ) {
				echo '<div class="notice notice-success"><p>Test email sent successfully to ' . esc_html( $test_email ) . '</p></div>';
			} else {
				echo '<div class="notice notice-error"><p>Failed to send test email. Please check your server mail configuration.</p></div>';
			}
		}
		?>
	</div>
	<?php
}

/* ---- Apply Email Settings to wp_mail ---- */
add_filter( 'wp_mail_from', function() {
	$custom_from = get_option( 'jnb_email_from_address' );
	if ( $custom_from ) {
		return sanitize_email( $custom_from );
	}
	return jnbcoffee_setting( 'email', get_option( 'admin_email' ) );
} );

add_filter( 'wp_mail_from_name', function() {
	$custom_name = get_option( 'jnb_email_from_name' );
	if ( $custom_name ) {
		return sanitize_text_field( $custom_name );
	}
	return jnbcoffee_setting( 'brand_name', 'J&B Coffee Hetauda' );
} );
