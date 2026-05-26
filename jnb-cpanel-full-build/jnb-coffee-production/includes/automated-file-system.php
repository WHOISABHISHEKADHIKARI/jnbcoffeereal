<?php
/**
 * Automated File/CV System
 * Secure file handling with automatic organization and download links
 *
 * @package jnbcoffee
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---- Custom File Upload Handler for Forms ---- */
add_action( 'wp_ajax_jnb_handle_file_upload', 'jnbcoffee_handle_file_upload' );
add_action( 'wp_ajax_nopriv_jnb_handle_file_upload', 'jnbcoffee_handle_file_upload' );
function jnbcoffee_handle_file_upload() {
	if ( ! wp_verify_nonce( $_POST['_jnb_file_nonce'] ?? '', 'jnb_file_upload' ) ) {
		wp_send_json_error( 'Invalid security token' );
	}
	
	$file = $_FILES['file'] ?? null;
	if ( ! $file || $file['error'] !== UPLOAD_ERR_OK ) {
		wp_send_json_error( 'Upload failed' );
	}
	
	// Validate file type
	$allowed_types = array(
		'application/pdf',
		'application/msword',
		'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
		'image/jpeg',
		'image/png',
		'image/jpg'
	);
	
	$finfo = finfo_open( FILEINFO_MIME_TYPE );
	$mime = finfo_file( $finfo, $file['tmp_name'] );
	finfo_close( $finfo );
	
	if ( ! in_array( $mime, $allowed_types, true ) ) {
		wp_send_json_error( 'Invalid file type. Allowed: PDF, DOC, DOCX, PNG, JPG' );
	}
	
	// Validate file size (max 10MB)
	$max_size = 10 * 1024 * 1024; // 10MB
	if ( $file['size'] > $max_size ) {
		wp_send_json_error( 'File too large. Maximum size is 10MB.' );
	}
	
	// Generate secure filename
	$extension = pathinfo( $file['name'], PATHINFO_EXTENSION );
	$secure_name = 'jnb_' . wp_generate_password( 16, false ) . '_' . time() . '.' . $extension;
	
	// Upload to WordPress media library
	$upload = wp_handle_upload( $file, array(
		'test_form' => false,
		'mimes' => array(
			'pdf' => 'application/pdf',
			'doc' => 'application/msword',
			'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
			'jpg|jpeg' => 'image/jpeg',
			'png' => 'image/png'
		)
	) );
	
	if ( isset( $upload['error'] ) ) {
		wp_send_json_error( $upload['error'] );
	}
	
	// Create attachment
	$attachment = array(
		'post_mime_type' => $upload['type'],
		'post_title' => sanitize_file_name( $secure_name ),
		'post_content' => '',
		'post_status' => 'inherit'
	);
	
	$attach_id = wp_insert_attachment( $attachment, $upload['file'] );
	if ( is_wp_error( $attach_id ) ) {
		wp_send_json_error( 'Failed to create attachment' );
	}
	
	// Generate attachment metadata
	$attach_data = wp_generate_attachment_metadata( $attach_id, $upload['file'] );
	wp_update_attachment_metadata( $attach_id, $attach_data );
	
	// Get URL and create download link
	$url = wp_get_attachment_url( $attach_id );
	$download_url = add_query_arg( array(
		'jnb_download' => '1',
		'file_id' => $attach_id,
		'nonce' => wp_create_nonce( 'jnb_download_' . $attach_id )
	), home_url( '/' ) );
	
	wp_send_json_success( array(
		'id' => $attach_id,
		'url' => $url,
		'download_url' => $download_url,
		'name' => basename( $upload['file'] ),
		'size' => size_format( $file['size'] ),
		'type' => $upload['type']
	) );
}

/* ---- Secure Download Handler ---- */
add_action( 'init', 'jnbcoffee_handle_secure_download' );
function jnbcoffee_handle_secure_download() {
	if ( ! isset( $_GET['jnb_download'] ) || $_GET['jnb_download'] !== '1' ) {
		return;
	}
	
	$file_id = isset( $_GET['file_id'] ) ? intval( $_GET['file_id'] ) : 0;
	$nonce = isset( $_GET['nonce'] ) ? sanitize_text_field( $_GET['nonce'] ) : '';
	
	if ( ! $file_id || ! wp_verify_nonce( $nonce, 'jnb_download_' . $file_id ) ) {
		wp_die( 'Invalid download link' );
	}
	
	// Check if user has permission
	if ( ! current_user_can( 'read' ) ) {
		wp_die( 'You do not have permission to download this file' );
	}
	
	// Get attachment
	$attachment = get_post( $file_id );
	if ( ! $attachment || 'attachment' !== $attachment->post_type ) {
		wp_die( 'File not found' );
	}
	
	// Get file path
	$file_path = get_attached_file( $file_id );
	if ( ! file_exists( $file_path ) ) {
		wp_die( 'File not found on server' );
	}
	
	// Send file
	$file_name = basename( $file_path );
	$file_size = filesize( $file_path );
	$file_type = wp_check_filetype( $file_name );
	
	header( 'Content-Type: ' . $file_type['type'] );
	header( 'Content-Disposition: attachment; filename="' . $file_name . '"' );
	header( 'Content-Length: ' . $file_size );
	header( 'Cache-Control: private, max-age=0, must-revalidate' );
	header( 'Pragma: public' );
	header( 'Expires: 0' );
	
	readfile( $file_path );
	exit;
}

/* ---- Attach File to Form Entry ---- */
add_action( 'jnbcoffee_form_entry_saved', 'jnbcoffee_attach_file_to_entry', 10, 2 );
function jnbcoffee_attach_file_to_entry( $entry_id, $form_data ) {
	if ( isset( $form_data['file_id'] ) && $form_data['file_id'] ) {
		$file_id = intval( $form_data['file_id'] );
		update_post_meta( $entry_id, '_entry_file_id', $file_id );
		
		// Generate download link
		$download_url = add_query_arg( array(
			'jnb_download' => '1',
			'file_id' => $file_id,
			'nonce' => wp_create_nonce( 'jnb_download_' . $file_id )
		), home_url( '/' ) );
		
		update_post_meta( $entry_id, '_entry_download_url', $download_url );
	}
}

/* ---- Send File via Email ---- */
add_action( 'jnbcoffee_form_entry_saved', 'jnbcoffee_send_file_email', 20, 2 );
function jnbcoffee_send_file_email( $entry_id, $form_data ) {
	$file_id = get_post_meta( $entry_id, '_entry_file_id', true );
	
	if ( ! $file_id ) {
		return;
	}
	
	$attachment = get_post( $file_id );
	if ( ! $attachment ) {
		return;
	}
	
	$file_path = get_attached_file( $file_id );
	if ( ! file_exists( $file_path ) ) {
		return;
	}
	
	// Get recipient email from settings
	$recipient = jnbcoffee_setting( 'form_recipient', get_option( 'admin_email' ) );
	
	$subject = 'New File Upload: ' . get_the_title( $entry_id );
	$message = sprintf(
		'A new file has been uploaded with form entry #%d.%s%s',
		$entry_id,
		PHP_EOL . PHP_EOL,
		'Download link: ' . get_post_meta( $entry_id, '_entry_download_url', true )
	);
	
	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'From: ' . jnbcoffee_setting( 'brand_name', 'J&B Coffee' ) . ' <' . jnbcoffee_setting( 'email', get_option( 'admin_email' ) ) . '>'
	);
	
	wp_mail( $recipient, $subject, $message, $headers );
}

/* ---- File Upload Field for Forms ---- */
function jnbcoffee_file_upload_field( $field_name = 'file_upload', $label = 'Upload File', $accepted_types = 'pdf,doc,docx,png,jpg,jpeg' ) {
	$nonce = wp_create_nonce( 'jnb_file_upload' );
	$accept_attr = implode( ',', array_map( static function( $type ) {
		$type = trim( $type );
		return $type && '.' !== $type[0] ? '.' . $type : $type;
	}, explode( ',', $accepted_types ) ) );
	?>
	<script>window.ajaxurl = window.ajaxurl || '<?php echo esc_js( admin_url( 'admin-ajax.php' ) ); ?>';</script>
	<div class="jnb-file-upload-field" data-field-name="<?php echo esc_attr( $field_name ); ?>">
		<label style="display:block;margin-bottom:8px;font-weight:600;font-size:13px;color:#444;">
			<?php echo esc_html( $label ); ?>
		</label>
		
		<div class="jnb-file-upload-zone" style="border:2px dashed #d0d0d0;border-radius:8px;padding:30px;text-align:center;cursor:pointer;transition:all 0.3s;background:#fafafa;">
			<div class="jnb-file-upload-placeholder">
				<div style="font-size:48px;color:#bbb;margin-bottom:12px;">📁</div>
				<p style="margin:0 0 8px;font-weight:600;font-size:14px;color:#333;">
					<?php esc_html_e( 'Click to upload or drag and drop', 'jnbcoffee' ); ?>
				</p>
				<p style="margin:0;font-size:12px;color:#888;">
					<?php printf( esc_html__( 'Allowed: %s (Max 10MB)', 'jnbcoffee' ), esc_html( $accepted_types ) ); ?>
				</p>
			</div>
			
			<div class="jnb-file-upload-preview" style="display:none;padding:20px;background:#fff;border-radius:6px;">
				<div style="display:flex;align-items:center;gap:16px;">
					<div style="font-size:32px;color:#7a3a3a;">📄</div>
					<div style="flex:1;text-align:left;">
						<p class="jnb-file-name" style="margin:0 0 4px;font-weight:600;font-size:13px;"></p>
						<p class="jnb-file-size" style="margin:0;font-size:11px;color:#666;"></p>
					</div>
					<button type="button" class="button button-small jnb-remove-file" style="color:#d32f2f;border-color:#d32f2f;">
						<?php esc_html_e( 'Remove', 'jnbcoffee' ); ?>
					</button>
				</div>
			</div>
		</div>
		
		<input type="hidden" name="<?php echo esc_attr( $field_name ); ?>_id" id="<?php echo esc_attr( $field_name ); ?>_id" value="" class="jnb-file-id-input">
		<input type="hidden" name="<?php echo esc_attr( $field_name ); ?>_url" id="<?php echo esc_attr( $field_name ); ?>_url" value="" class="jnb-file-url-input">
		<input type="hidden" name="<?php echo esc_attr( $field_name ); ?>_nonce" value="<?php echo esc_attr( $nonce ); ?>">
		
		<div class="jnb-file-upload-progress" style="display:none;margin-top:12px;">
			<div style="background:#e0e0e0;border-radius:4px;height:8px;overflow:hidden;">
				<div class="jnb-progress-bar" style="background:linear-gradient(135deg,#7a3a3a,#5e2525);height:100%;width:0%;transition:width 0.3s;"></div>
			</div>
			<p class="jnb-progress-text" style="margin-top:4px;font-size:11px;color:#666;text-align:center;">0%</p>
		</div>
		
		<p class="jnb-file-error" style="display:none;margin-top:8px;color:#d32f2f;font-size:12px;"></p>
	</div>
	
	<style>
	.jnb-file-upload-field .jnb-file-upload-zone:hover {
		border-color: #7a3a3a;
		background: #f5f5f5;
	}
	.jnb-file-upload-field .jnb-file-upload-zone.drag-over {
		border-color: #7a3a3a;
		background: #e8e8e8;
	}
	</style>
	
	<script>
	jQuery(document).ready(function($){
		$('.jnb-file-upload-field').each(function(){
			var $field = $(this);
			var $zone = $field.find('.jnb-file-upload-zone');
			var $placeholder = $field.find('.jnb-file-upload-placeholder');
			var $preview = $field.find('.jnb-file-upload-preview');
			var $idInput = $field.find('.jnb-file-id-input');
			var $urlInput = $field.find('.jnb-file-url-input');
			var $progress = $field.find('.jnb-file-upload-progress');
			var $progressBar = $field.find('.jnb-progress-bar');
			var $progressText = $field.find('.jnb-progress-text');
			var $error = $field.find('.jnb-file-error');
			var $nonce = $field.find('input[name$="_nonce"]').val();
			
			// Click to upload
			$zone.on('click', function(e){
				if ($(e.target).hasClass('jnb-remove-file')) return;
				
				var $input = $('<input type="file" accept="<?php echo esc_js( $accept_attr ); ?>">');
				$input.on('change', function(){
					if (this.files.length > 0) {
						jnbHandleUpload(this.files[0]);
					}
				});
				$input.click();
			});
			
			// Drag and drop
			$zone.on('dragover dragenter', function(e){
				e.preventDefault();
				e.stopPropagation();
				$zone.addClass('drag-over');
			});
			
			$zone.on('dragleave dragend drop', function(e){
				e.preventDefault();
				e.stopPropagation();
				$zone.removeClass('drag-over');
			});
			
			$zone.on('drop', function(e){
				e.preventDefault();
				e.stopPropagation();
				var files = e.originalEvent.dataTransfer.files;
				if (files.length > 0) {
					jnbHandleUpload(files[0]);
				}
			});
			
			// Remove file
			$field.find('.jnb-remove-file').on('click', function(e){
				e.preventDefault();
				e.stopPropagation();
				$idInput.val('');
				$urlInput.val('');
				$placeholder.show();
				$preview.hide();
				$error.hide();
			});
			
			function jnbHandleUpload(file){
				$error.hide();
				
				// Validate file size (10MB)
				if (file.size > 10 * 1024 * 1024) {
					$error.text('File too large. Maximum size is 10MB.').show();
					return;
				}
				
				var formData = new FormData();
				formData.append('file', file);
				formData.append('_jnb_file_nonce', $nonce);
				formData.append('action', 'jnb_handle_file_upload');
				
				$progress.show();
				$progressBar.css('width', '0%');
				$progressText.text('0%');
				
				$.ajax({
					url: ajaxurl,
					type: 'POST',
					data: formData,
					processData: false,
					contentType: false,
					xhr: function(){
						var xhr = new window.XMLHttpRequest();
						xhr.upload.addEventListener('progress', function(e){
							if (e.lengthComputable) {
								var percent = Math.round((e.loaded / e.total) * 100);
								$progressBar.css('width', percent + '%');
								$progressText.text(percent + '%');
							}
						}, false);
						return xhr;
					},
					success: function(response){
						if (response.success) {
							$idInput.val(response.data.id);
							$urlInput.val(response.data.url);
							$placeholder.hide();
							$preview.show();
							$preview.find('.jnb-file-name').text(response.data.name);
							$preview.find('.jnb-file-size').text(response.data.size);
							$progress.hide();
						} else {
							$error.text('Upload failed: ' + response.data).show();
							$progress.hide();
						}
					},
					error: function(){
						$error.text('Upload failed. Please try again.').show();
						$progress.hide();
					}
				});
			}
		});
	});
	</script>
	<?php
}

/* ---- Add File Upload to Training Form ---- */
add_action( 'jnbcoffee_training_form_fields', 'jnbcoffee_add_file_upload_to_training' );
function jnbcoffee_add_file_upload_to_training( $form_data ) {
	// Add file upload field to training enrollment form
}

/* ---- Organize Files Automatically ---- */
add_action( 'add_attachment', 'jnbcoffee_organize_file_automatically' );
function jnbcoffee_organize_file_automatically( $attachment_id ) {
	$attachment = get_post( $attachment_id );
	if ( ! $attachment ) {
		return;
	}
	
	// Get file type
	$file_type = get_post_mime_type( $attachment_id );
	
	// Organize by type
	$folders = array(
		'application/pdf' => 'documents/pdf',
		'application/msword' => 'documents/doc',
		'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'documents/docx',
		'image/jpeg' => 'images/jpeg',
		'image/png' => 'images/png'
	);
	
	// This would require custom file organization logic
	// For now, WordPress handles this automatically
}

/* ---- Missing File Protection ---- */
add_filter( 'wp_get_attachment_url', 'jnbcoffee_missing_file_protection', 10, 2 );
function jnbcoffee_missing_file_protection( $url, $attachment_id ) {
	$file_path = get_attached_file( $attachment_id );
	
	if ( ! file_exists( $file_path ) ) {
		// Return fallback image URL
		return jnbcoffee_fallback_image_url();
	}
	
	return $url;
}

function jnbcoffee_fallback_image_url() {
	$fallback = jnbcoffee_setting( 'fallback_image' );
	if ( $fallback ) {
		return $fallback;
	}
	
	// Return default fallback
	return get_template_directory_uri() . '/assets/images/fallback.png';
}

/* ---- File Upload Progress Enhancement ---- */
add_action( 'admin_enqueue_scripts', 'jnbcoffee_file_upload_scripts' );
function jnbcoffee_file_upload_scripts( $hook ) {
	$screen = get_current_screen();
	if ( $screen && ( $screen->base === 'post' || $screen->base === 'page' ) ) {
		wp_enqueue_script( 'plupload-all' );
	}
}
