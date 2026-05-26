<?php
/**
 * Enhanced Smart Upload System
 * Removes URL fields, improves auto-detection, adds better UX
 *
 * @package jnbcoffee
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---- Enhanced Image Type Detection ---- */
function jnbcoffee_detect_image_type_enhanced( $field_name, $context = '' ) {
	$type_map = array(
		// Site-wide images
		'logo' => array(
			'label' => 'LOGO',
			'usage' => 'Site logo displayed in header and favicon',
			'aspect' => '1:1',
			'size' => '500x500',
		),
		'favicon' => array(
			'label' => 'FAVICON',
			'usage' => 'Browser tab icon',
			'aspect' => '1:1',
			'size' => '512x512',
		),
		'banner' => array(
			'label' => 'BANNER',
			'usage' => 'Full-width hero banner',
			'aspect' => '16:9',
			'size' => '1920x1080',
		),
		'hero_image' => array(
			'label' => 'HERO',
			'usage' => 'Page hero background',
			'aspect' => '16:9',
			'size' => '1920x1080',
		),
		'thumbnail' => array(
			'label' => 'THUMBNAIL',
			'usage' => 'Small preview image',
			'aspect' => '4:3',
			'size' => '400x300',
		),
		'qr_logo' => array(
			'label' => 'QR LOGO',
			'usage' => 'Logo overlay on QR codes',
			'aspect' => '1:1',
			'size' => '200x200',
		),
		
		// Content images
		'profile_image' => array(
			'label' => 'PROFILE',
			'usage' => 'Team member or staff photo',
			'aspect' => '1:1',
			'size' => '400x400',
		),
		'certificate_image' => array(
			'label' => 'CERTIFICATE',
			'usage' => 'Certificate background or photo',
			'aspect' => '4:3',
			'size' => '800x600',
		),
		'gallery_image' => array(
			'label' => 'GALLERY',
			'usage' => 'Photo gallery image',
			'aspect' => '4:3',
			'size' => '1200x900',
		),
		'menu_item_photo' => array(
			'label' => 'MENU ITEM',
			'usage' => 'Food or drink photo for menu',
			'aspect' => '4:3',
			'size' => '700x520',
		),
		'location_photo' => array(
			'label' => 'LOCATION',
			'usage' => 'Franchise location photo',
			'aspect' => '16:9',
			'size' => '1200x675',
		),
		'supporting_image' => array(
			'label' => 'SUPPORTING',
			'usage' => 'FAQ or content supporting image',
			'aspect' => '4:3',
			'size' => '700x520',
		),
		'social_image' => array(
			'label' => 'SOCIAL PREVIEW',
			'usage' => 'Social media share preview',
			'aspect' => '16:9',
			'size' => '1200x630',
		),
		
		// Document images
		'document' => array(
			'label' => 'DOCUMENT',
			'usage' => 'Document or certificate scan',
			'aspect' => 'A4',
			'size' => '800x1130',
		),
		'background' => array(
			'label' => 'BACKGROUND',
			'usage' => 'Section background image',
			'aspect' => '16:9',
			'size' => '1920x1080',
		),
	);
	
	// Detect from field name
	$field_lower = strtolower( $field_name );
	foreach ( $type_map as $key => $info ) {
		if ( strpos( $field_lower, $key ) !== false ) {
			return $info;
		}
	}
	
	// Detect from context
	if ( $context === 'menu_item' ) {
		return $type_map['menu_item_photo'];
	}
	if ( $context === 'team_member' ) {
		return $type_map['profile_image'];
	}
	if ( $context === 'franchise' ) {
		return $type_map['location_photo'];
	}
	if ( $context === 'faq' ) {
		return $type_map['supporting_image'];
	}
	if ( $context === 'certificate' ) {
		return $type_map['certificate_image'];
	}
	
	// Default to gallery image
	return $type_map['gallery_image'];
}

/* ---- Override Smart Upload Field to Remove URL Input ---- */
add_action( 'admin_enqueue_scripts', 'jnbcoffee_enhanced_upload_scripts' );
function jnbcoffee_enhanced_upload_scripts( $hook ) {
	$screen = get_current_screen();
	if ( ! $screen ) return;
	
	$cpts = array( 'menu_item', 'review', 'faq', 'team_member', 'franchise', 'course', 'certificate', 'page', 'post' );
	if ( in_array( $screen->post_type, $cpts, true ) || in_array( $screen->base, array( 'appearance_page_jnbcoffee-site-images', 'themes_page_jnbcoffee-site-images' ), true ) ) {
		wp_enqueue_media();
		wp_enqueue_script( 'plupload-all' );
	}
}

/* ---- Enhanced Smart Upload Field Renderer ---- */
if ( ! function_exists( 'jnbcoffee_smart_upload_field' ) ) {
	function jnbcoffee_smart_upload_field( $slot, $value = '' ) {
		jnbcoffee_smart_upload_field_enhanced( $slot, $value );
	}
}

function jnbcoffee_smart_upload_field_enhanced( $slot, $value ) {
	$field_name = $slot['key'];
	$label = $slot['label'];
	$width = $slot['w'] ?? 700;
	$height = $slot['h'] ?? 520;
	$helper = $slot['rendered'] ?? '';
	$context = $slot['context'] ?? '';
	
	// Detect image type
	$image_type = jnbcoffee_detect_image_type_enhanced( $field_name, $context );
	
	$has_image = ! empty( $value );
	$image_url = $has_image ? $value : '';
	$image_id = $has_image ? attachment_url_to_postid( $value ) : 0;
	
	?>
	<div class="jnb-image-field-enhanced" data-field-name="<?php echo esc_attr( $field_name ); ?>" data-width="<?php echo intval( $width ); ?>" data-height="<?php echo intval( $height ); ?>">
		
		<?php if ( $label ) : ?>
			<label style="display:block;margin-bottom:8px;font-weight:600;font-size:13px;color:#444;">
				<?php echo esc_html( $label ); ?>
				<?php if ( $image_type ) : ?>
					<span style="background:#7a3a3a;color:#fff;padding:2px 8px;border-radius:4px;font-size:10px;margin-left:8px;">
						<?php echo esc_html( $image_type['label'] ); ?>
					</span>
				<?php endif; ?>
			</label>
		<?php endif; ?>
		
		<!-- Upload Zone -->
		<div class="jnb-upload-zone" style="border:2px dashed #d0d0d0;border-radius:8px;padding:30px;text-align:center;cursor:pointer;transition:all 0.3s;background:#fafafa;">
			<?php if ( $has_image ) : ?>
				<div class="jnb-upload-preview" style="display:flex;align-items:center;gap:16px;padding:20px;background:#fff;border-radius:6px;margin-bottom:16px;">
					<img src="<?php echo esc_url( $image_url ); ?>" alt="" style="width:80px;height:80px;object-fit:contain;border-radius:4px;background-color:#fff;background-image:linear-gradient(45deg,#eee 25%,transparent 25%),linear-gradient(-45deg,#eee 25%,transparent 25%),linear-gradient(45deg,transparent 75%,#eee 75%),linear-gradient(-45deg,transparent 75%,#eee 75%);background-size:16px 16px;background-position:0 0,0 8px,8px -8px,-8px 0;">
					<div style="flex:1;text-align:left;">
						<p style="margin:0 0 4px;font-weight:600;font-size:13px;">Image Uploaded</p>
						<p style="margin:0;font-size:11px;color:#666;word-break:break-all;"><?php echo esc_html( basename( $image_url ) ); ?></p>
					</div>
				</div>
			<?php else : ?>
				<div style="padding:20px;">
					<div style="font-size:48px;color:#bbb;margin-bottom:12px;">📷</div>
					<p style="margin:0 0 8px;font-weight:600;font-size:14px;color:#333;">
						<?php esc_html_e( 'Click to upload or drag and drop', 'jnbcoffee' ); ?>
					</p>
					<p style="margin:0;font-size:12px;color:#888;">
						<?php printf( esc_html__( 'Recommended: %s (%s)', 'jnbcoffee' ), esc_html( $image_type['aspect'] ), esc_html( $image_type['size'] ) ); ?>
					</p>
					<?php if ( $image_type['usage'] ) : ?>
						<p style="margin:8px 0 0;font-size:11px;color:#666;">
							<?php echo esc_html( $image_type['usage'] ); ?>
						</p>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
		
		<!-- Hidden input for storing the URL -->
		<input type="hidden" name="<?php echo esc_attr( $field_name ); ?>" id="<?php echo esc_attr( $field_name ); ?>" value="<?php echo esc_attr( $image_url ); ?>" class="jnb-image-url-input">
		
		<!-- Hidden input for attachment ID -->
		<input type="hidden" name="<?php echo esc_attr( $field_name ); ?>_id" id="<?php echo esc_attr( $field_name ); ?>_id" value="<?php echo intval( $image_id ); ?>" class="jnb-image-id-input">
		
		<!-- Action Buttons -->
		<div class="jnb-upload-actions" style="display:flex;gap:8px;margin-top:12px;">
			<?php if ( $has_image ) : ?>
				<button type="button" class="button button-small jnb-replace-image">
					<?php esc_html_e( 'Replace Image', 'jnbcoffee' ); ?>
				</button>
				<button type="button" class="button button-small jnb-remove-image" style="color:#d32f2f;border-color:#d32f2f;">
					<?php esc_html_e( 'Remove', 'jnbcoffee' ); ?>
				</button>
				<button type="button" class="button button-small jnb-preview-image">
					<?php esc_html_e( 'Preview', 'jnbcoffee' ); ?>
				</button>
			<?php else : ?>
				<button type="button" class="button button-primary jnb-upload-button">
					<?php esc_html_e( 'Upload Image', 'jnbcoffee' ); ?>
				</button>
			<?php endif; ?>
		</div>
		
		<?php if ( $helper ) : ?>
			<p class="description" style="margin-top:8px;font-size:11px;color:#666;">
				<?php echo esc_html( $helper ); ?>
			</p>
		<?php endif; ?>
		
		<!-- Progress Bar -->
		<div class="jnb-upload-progress" style="display:none;margin-top:12px;">
			<div style="background:#e0e0e0;border-radius:4px;height:8px;overflow:hidden;">
				<div class="jnb-progress-bar" style="background:linear-gradient(135deg,#7a3a3a,#5e2525);height:100%;width:0%;transition:width 0.3s;"></div>
			</div>
			<p class="jnb-progress-text" style="margin-top:4px;font-size:11px;color:#666;text-align:center;">0%</p>
		</div>
	</div>
	
	<style>
	.jnb-image-field-enhanced .jnb-upload-zone:hover {
		border-color: #7a3a3a;
		background: #f5f5f5;
	}
	.jnb-image-field-enhanced .jnb-upload-zone.drag-over {
		border-color: #7a3a3a;
		background: #e8e8e8;
	}
	.jnb-image-field-enhanced .jnb-upload-preview img {
		background-color:#fff;
		background-image:linear-gradient(45deg,#eee 25%,transparent 25%),linear-gradient(-45deg,#eee 25%,transparent 25%),linear-gradient(45deg,transparent 75%,#eee 75%),linear-gradient(-45deg,transparent 75%,#eee 75%);
		background-size:16px 16px;
		background-position:0 0,0 8px,8px -8px,-8px 0;
	}
	</style>
	
	<script>
	jQuery(document).ready(function($){
		$('.jnb-image-field-enhanced').each(function(){
			var $field = $(this);
			if ($field.data('jnbUploadReady')) {
				return;
			}
			$field.data('jnbUploadReady', true);
			var $zone = $field.find('.jnb-upload-zone');
			var $urlInput = $field.find('.jnb-image-url-input');
			var $idInput = $field.find('.jnb-image-id-input');
			var $progress = $field.find('.jnb-upload-progress');
			var $progressBar = $field.find('.jnb-progress-bar');
			var $progressText = $field.find('.jnb-progress-text');
			var width = $field.data('width');
			var height = $field.data('height');
			
			// Click to upload
			$field.on('click', '.jnb-upload-button, .jnb-replace-image', function(e){
				e.preventDefault();
				var mediaUploader = wp.media({
					title: 'Select Image',
					button: { text: 'Use This Image' },
					multiple: false
				});
				
				mediaUploader.on('select', function(){
					var attachment = mediaUploader.state().get('selection').first().toJSON();
					$urlInput.val(attachment.url);
					$idInput.val(attachment.id);
					jnbUpdatePreview($field, attachment.url);
				});
				
				mediaUploader.open();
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
					jnbHandleUpload(files[0], $field);
				}
			});
			
			// Remove image
			$field.on('click', '.jnb-remove-image', function(e){
				e.preventDefault();
				$urlInput.val('');
				$idInput.val('');
				jnbUpdatePreview($field, '');
			});
			
			// Preview image
			$field.on('click', '.jnb-preview-image', function(e){
				e.preventDefault();
				var url = $urlInput.val();
				if (url) {
					window.open(url, '_blank');
				}
			});
			
			function jnbHandleUpload(file, $field){
				if (!file.type.match('image.*')) {
					alert('Please select an image file.');
					return;
				}
				
				var formData = new FormData();
				formData.append('action', 'jnb_handle_dropped_upload_enhanced');
				formData.append('file', file);
				formData.append('width', width);
				formData.append('height', height);
				formData.append('_jnb_upload_nonce', '<?php echo wp_create_nonce('jnb_upload'); ?>');
				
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
							$urlInput.val(response.data.url);
							$idInput.val(response.data.id);
							jnbUpdatePreview($field, response.data.url);
							$progress.hide();
						} else {
							alert('Upload failed: ' + response.data);
							$progress.hide();
						}
					},
					error: function(){
						alert('Upload failed. Please try again.');
						$progress.hide();
					}
				});
			}
			
			function jnbUpdatePreview($field, url){
				var $zone = $field.find('.jnb-upload-zone');
				var $actions = $field.find('.jnb-upload-actions');
				
				if (url) {
					$zone.html(`
						<div class="jnb-upload-preview" style="display:flex;align-items:center;gap:16px;padding:20px;background:#fff;border-radius:6px;margin-bottom:16px;">
							<img src="${url}" alt="" style="width:80px;height:80px;object-fit:contain;border-radius:4px;">
							<div style="flex:1;text-align:left;">
								<p style="margin:0 0 4px;font-weight:600;font-size:13px;">Image Uploaded</p>
								<p style="margin:0;font-size:11px;color:#666;word-break:break-all;">${url.split('/').pop()}</p>
							</div>
						</div>
					`);
					$actions.html(`
						<button type="button" class="button button-small jnb-replace-image">Replace Image</button>
						<button type="button" class="button button-small jnb-remove-image" style="color:#d32f2f;border-color:#d32f2f;">Remove</button>
						<button type="button" class="button button-small jnb-preview-image">Preview</button>
					`);
				} else {
					$zone.html(`
						<div style="padding:20px;">
							<div style="font-size:48px;color:#bbb;margin-bottom:12px;">📷</div>
							<p style="margin:0 0 8px;font-weight:600;font-size:14px;color:#333;">Click to upload or drag and drop</p>
							<p style="margin:0;font-size:12px;color:#888;">Recommended: ${width}x${height}</p>
						</div>
					`);
					$actions.html(`<button type="button" class="button button-primary jnb-upload-button">Upload Image</button>`);
				}
			}
		});
	});
	</script>
	<?php
}

/* ---- AJAX Handler for Dropped Upload (Enhanced) ---- */
add_action( 'wp_ajax_jnb_handle_dropped_upload_enhanced', 'jnbcoffee_handle_dropped_upload_enhanced' );
function jnbcoffee_handle_dropped_upload_enhanced() {
	$nonce = isset( $_POST['_jnb_upload_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['_jnb_upload_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'jnb_upload' ) ) {
		wp_send_json_error( 'Invalid nonce' );
	}
	
	if ( ! current_user_can( 'upload_files' ) ) {
		wp_send_json_error( 'Permission denied' );
	}
	
	$file = $_FILES['file'] ?? null;
	if ( ! $file || $file['error'] !== UPLOAD_ERR_OK ) {
		wp_send_json_error( 'Upload failed' );
	}
	
	// Validate file type
	$allowed_types = array( 'image/jpeg', 'image/png', 'image/webp', 'image/gif' );
	if ( ! in_array( $file['type'], $allowed_types, true ) ) {
		wp_send_json_error( 'Invalid file type. Please upload JPEG, PNG, WebP, or GIF.' );
	}
	
	// Upload to WordPress media library
	$upload = wp_handle_upload( $file, array( 'test_form' => false ) );
	if ( isset( $upload['error'] ) ) {
		wp_send_json_error( $upload['error'] );
	}
	
	// Create attachment
	$attachment = array(
		'post_mime_type' => $upload['type'],
		'post_title' => sanitize_file_name( $upload['file'] ),
		'post_content' => '',
		'post_status' => 'inherit'
	);
	
	$attach_id = wp_insert_attachment( $attachment, $upload['file'] );
	if ( is_wp_error( $attach_id ) ) {
		wp_send_json_error( 'Failed to create attachment' );
	}
	
	// Generate attachment metadata
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$attach_data = wp_generate_attachment_metadata( $attach_id, $upload['file'] );
	wp_update_attachment_metadata( $attach_id, $attach_data );
	
	// Get URL
	$url = wp_get_attachment_url( $attach_id );
	
	wp_send_json_success( array(
		'id' => $attach_id,
		'url' => $url,
		'name' => basename( $upload['file'] )
	) );
}

/* ---- Override Existing Smart Upload Field ---- */
add_filter( 'jnbcoffee_smart_upload_field', 'jnbcoffee_override_smart_upload_field', 10, 2 );
function jnbcoffee_override_smart_upload_field( $output, $slot ) {
	ob_start();
	jnbcoffee_smart_upload_field_enhanced( $slot, $slot['value'] ?? '' );
	return ob_get_clean();
}
