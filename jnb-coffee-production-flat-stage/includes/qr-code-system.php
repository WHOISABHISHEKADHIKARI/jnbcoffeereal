<?php
/**
 * Enhanced QR Code System
 * Prevents 404 errors, auto logo integration, high-res generation
 *
 * @package jnbcoffee
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---- Prevent 404 on Verification Routes ---- */
add_action( 'template_redirect', 'jnbcoffee_prevent_verify_404', 1 );
function jnbcoffee_prevent_verify_404() {
	// Check if this is a verify URL
	$request_uri = $_SERVER['REQUEST_URI'] ?? '';
	if ( preg_match( '#^/verify/#', $request_uri ) ) {
		global $wp_query;
		$wp_query->is_404 = false;
		status_header( 200 );
	}
}

/* ---- Auto-create Verification Routes ---- */
add_action( 'init', 'jnbcoffee_add_verify_rewrite_rules' );
function jnbcoffee_add_verify_rewrite_rules() {
	add_rewrite_rule( '^verify/([^/]+)/?$', 'index.php?jnb_verify_ref=$matches[1]', 'top' );
}

add_action( 'admin_init', 'jnbcoffee_maybe_flush_verify_rewrite' );
function jnbcoffee_maybe_flush_verify_rewrite() {
	if ( get_option( 'jnbcoffee_verify_rewrite_flushed' ) ) {
		return;
	}
	jnbcoffee_add_verify_rewrite_rules();
	flush_rewrite_rules( false );
	update_option( 'jnbcoffee_verify_rewrite_flushed', 1 );
}

add_filter( 'query_vars', 'jnbcoffee_add_verify_query_var' );
function jnbcoffee_add_verify_query_var( $query_vars ) {
	$query_vars[] = 'jnb_verify_ref';
	return $query_vars;
}

/* ---- Handle Verification Route ---- */
add_action( 'template_redirect', 'jnbcoffee_handle_verify_route' );
function jnbcoffee_handle_verify_route() {
	$ref = get_query_var( 'jnb_verify_ref' );
	if ( $ref ) {
		// Redirect to the verify page with the reference
		$verify_page = get_page_by_path( 'verify' );
		if ( $verify_page ) {
			// Set a transient to pass the reference
			set_transient( 'jnb_verify_ref_' . $ref, $ref, 300 );
			wp_redirect( home_url( '/verify/?ref=' . rawurlencode( $ref ) ) );
			exit;
		}
	}
}

/* ---- Enhanced QR Code Generation with Auto Logo ---- */
function jnbcoffee_generate_qr_code( $url, $size = 512 ) {
	// Get site logo from customizer or favicon
	$logo_url = jnbcoffee_setting( 'favicon' );
	if ( ! $logo_url ) {
		$logo_url = get_site_icon_url();
	}
	
	// Generate QR code data URL
	$qr_data = jnbcoffee_qr_code_data_url( $url, $size );
	
	if ( $qr_data && $logo_url ) {
		// Add logo overlay
		$qr_data = jnbcoffee_add_logo_to_qr( $qr_data, $logo_url, $size );
	}
	
	return $qr_data;
}

function jnbcoffee_qr_code_data_url( $text, $size = 512 ) {
	// Use qrcodejs library for client-side generation
	// This function returns a placeholder for now - actual generation happens in JS
	return '';
}

function jnbcoffee_add_logo_to_qr( $qr_data_url, $logo_url, $size ) {
	// This would add the logo overlay server-side
	// For now, we'll rely on client-side generation
	return $qr_data_url;
}

/* ---- AJAX: Generate QR Code Server-Side ---- */
add_action( 'wp_ajax_jnb_generate_qr', 'jnbcoffee_ajax_generate_qr' );
add_action( 'wp_ajax_nopriv_jnb_generate_qr', 'jnbcoffee_ajax_generate_qr' );
function jnbcoffee_ajax_generate_qr() {
	$url = isset( $_POST['url'] ) ? esc_url_raw( wp_unslash( $_POST['url'] ) ) : '';
	$size = isset( $_POST['size'] ) ? intval( $_POST['size'] ) : 512;
	
	if ( ! $url ) {
		wp_send_json_error( 'URL required' );
	}
	
	// Validate URL is from this site
	if ( ! jnbcoffee_is_site_url( $url ) ) {
		wp_send_json_error( 'Invalid URL' );
	}
	
	// Generate QR code using a library or API
	$qr_data = jnbcoffee_generate_qr_code_api( $url, $size );
	
	if ( $qr_data ) {
		wp_send_json_success( array( 'qr_data' => $qr_data ) );
	} else {
		wp_send_json_error( 'Failed to generate QR code' );
	}
}

function jnbcoffee_generate_qr_code_api( $url, $size ) {
	// Use a free QR code API (e.g., goqr.me or qrserver)
	$api_url = 'https://api.qrserver.com/v1/create-qr-code/?size=' . $size . 'x' . $size . '&data=' . urlencode( $url ) . '&ecc=H';
	
	$response = wp_remote_get( $api_url, array( 'timeout' => 15 ) );
	
	if ( is_wp_error( $response ) ) {
		return false;
	}
	
	$body = wp_remote_retrieve_body( $response );
	
	if ( $body ) {
		// Convert to base64 data URL
		$base64 = base64_encode( $body );
		return 'data:image/png;base64,' . $base64;
	}
	
	return false;
}

function jnbcoffee_is_site_url( $url ) {
	$site_url = home_url();
	$parsed_url = parse_url( $url );
	$parsed_site = parse_url( $site_url );
	
	return $parsed_url['host'] === $parsed_site['host'];
}

/* ---- Enhanced Verify Page Template Override ---- */
add_filter( 'template_include', 'jnbcoffee_verify_template_override' );
function jnbcoffee_verify_template_override( $template ) {
	if ( is_page( 'verify' ) || get_query_var( 'jnb_verify_ref' ) ) {
		$verify_template = locate_template( array( 'page-verify.php' ) );
		if ( $verify_template ) {
			return $verify_template;
		}
	}
	return $template;
}

/* ---- Add QR Code Actions to Certificate Dashboard ---- */
add_action( 'admin_footer', 'jnbcoffee_qr_action_buttons_script' );
function jnbcoffee_qr_action_buttons_script() {
	$screen = get_current_screen();
	if ( function_exists( 'jnbcoffee_render_cert_dashboard_premium' ) ) {
		return;
	}
	if ( $screen && false !== strpos( $screen->base, 'jnbcoffee-certs' ) ) {
		?>
		<script>
		// Add QR action buttons to certificate table
		jQuery(document).ready(function($){
			$('.jnb-certs-table tbody tr').each(function(){
				var row = $(this);
				var ref = row.find('td:nth-child(8) code').text();
				var name = row.find('td:nth-child(2)').text();
				var joined = row.find('td:nth-child(4)').text();
				var verifyUrl = '<?php echo home_url( '/verify/' ); ?>' + encodeURIComponent(ref) + '/';
				
				// Replace QR column with enhanced actions
				var qrCell = row.find('td:nth-child(10)');
				qrCell.html(`
					<div style="display:flex;flex-direction:column;gap:4px;">
						<button type="button" class="button button-small" onclick="jnbQRView('${verifyUrl}')">View QR</button>
						<button type="button" class="button button-small" onclick="jnbQRDownload('${verifyUrl}','${name}','${joined}')">Download</button>
						<button type="button" class="button button-small" onclick="jnbQRCopy('${verifyUrl}')">Copy URL</button>
					</div>
				`);
			});
		});
		
		function jnbQRView(url){
			jnbQRShowPreview(url);
		}
		
		function jnbQRDownload(url, name, prof){
			var n = name.replace(/[^a-zA-Z0-9\-_ ]/g,'').replace(/\s+/g,'_');
			var p = prof.replace(/[^a-zA-Z0-9\-_ ]/g,'').replace(/\s+/g,'_');
			var d = document.createElement('div');
			d.style.position = 'absolute'; d.style.left = '-9999px';
			document.body.appendChild(d);
			if (typeof QRCode !== 'undefined') {
				new QRCode(d,{text:url,width:512,height:512,correctLevel:QRCode.CorrectLevel.H});
			}
			setTimeout(function(){
				var c = d.querySelector('canvas');
				if(c){ jnbQRWithLogo(c); var a = document.createElement('a'); a.download = n + '-' + p + '-qr.png'; a.href = c.toDataURL('image/png'); a.click(); }
				document.body.removeChild(d);
			},300);
		}
		
		function jnbQRCopy(url){
			navigator.clipboard.writeText(url).then(function(){
				alert('Verification URL copied to clipboard!');
			});
		}
		</script>
		<?php
	}
}

/* ---- Print Certificate Functionality ---- */
add_action( 'wp_ajax_jnb_print_certificate', 'jnbcoffee_print_certificate' );
function jnbcoffee_print_certificate() {
	$cert_id = isset( $_POST['cert_id'] ) ? intval( $_POST['cert_id'] ) : 0;
	
	if ( ! $cert_id || ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error();
	}
	
	$cert = get_post( $cert_id );
	if ( ! $cert || 'certificate' !== $cert->post_type ) {
		wp_send_json_error();
	}
	
	// Generate print HTML
	$html = jnbcoffee_generate_certificate_print_html( $cert_id );
	
	wp_send_json_success( array( 'html' => $html ) );
}

function jnbcoffee_generate_certificate_print_html( $cert_id ) {
	$name = get_post_meta( $cert_id, '_jnb_cert_full_name', true );
	$ref = get_post_meta( $cert_id, '_jnb_cert_reference', true );
	$joined = get_post_meta( $cert_id, '_jnb_cert_joined_as', true );
	$duration = get_post_meta( $cert_id, '_jnb_cert_duration', true );
	$start_date = get_post_meta( $cert_id, '_jnb_cert_start_date', true );
	$end_date = get_post_meta( $cert_id, '_jnb_cert_end_date', true );
	$status = get_post_meta( $cert_id, '_jnb_cert_status', true );
	$verify_url = home_url( '/verify/' . rawurlencode( $ref ) . '/' );
	
	ob_start();
	?>
	<!DOCTYPE html>
	<html>
	<head>
		<title>Certificate - <?php echo esc_html( $name ); ?></title>
		<style>
			body { font-family: 'Georgia', serif; margin: 0; padding: 20px; }
			.certificate { 
				max-width: 800px; margin: 0 auto; border: 10px solid #7a3a3a; padding: 40px; text-align: center;
				background: linear-gradient(135deg, #fff5f5 0%, #fff 100%);
			}
			.certificate h1 { color: #7a3a3a; font-size: 36px; margin: 0 0 10px; }
			.certificate h2 { color: #5e2525; font-size: 48px; margin: 20px 0; }
			.certificate .details { font-size: 18px; color: #333; margin: 30px 0; }
			.certificate .details p { margin: 10px 0; }
			.certificate .qr { margin: 30px auto; }
			.certificate .footer { font-size: 14px; color: #666; margin-top: 40px; }
			@media print {
				body { padding: 0; }
				.certificate { border: 5px solid #7a3a3a; }
			}
		</style>
	</head>
	<body>
		<div class="certificate">
			<h1>CERTIFICATE OF COMPLETION</h1>
			<p>This is to certify that</p>
			<h2><?php echo esc_html( $name ); ?></h2>
			<div class="details">
				<p><strong>Course:</strong> <?php echo esc_html( $joined ); ?></p>
				<p><strong>Duration:</strong> <?php echo esc_html( $duration ); ?></p>
				<p><strong>Period:</strong> <?php echo esc_html( $start_date ); ?> to <?php echo esc_html( $end_date ); ?></p>
				<p><strong>Status:</strong> <?php echo esc_html( $status ); ?></p>
				<p><strong>Reference:</strong> <?php echo esc_html( $ref ); ?></p>
			</div>
			<div class="qr" id="print-qr"></div>
			<div class="footer">
				<p>Verify this certificate at: <?php echo esc_html( $verify_url ); ?></p>
				<p>J&B Coffee Hetauda - Best Coffee Shop and Training Center</p>
			</div>
		</div>
		<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
		<script>
			new QRCode(document.getElementById('print-qr'), {
				text: '<?php echo esc_js( $verify_url ); ?>',
				width: 200,
				height: 200,
				correctLevel: QRCode.CorrectLevel.H
			});
			setTimeout(function(){ window.print(); }, 500);
		</script>
	</body>
	</html>
	<?php
	return ob_get_clean();
}
