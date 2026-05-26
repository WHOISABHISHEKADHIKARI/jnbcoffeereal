<?php
/**
 * Image Fallback System
 * Prevents broken images, provides stable layouts, retry handling
 *
 * @package jnbcoffee
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---- Fallback Image URL Function ---- */
function jnbcoffee_get_fallback_image( $type = 'default', $size = 'medium' ) {
	$fallback_images = array(
		'default' => get_template_directory_uri() . '/assets/images/fallback.png',
		'menu_item' => get_template_directory_uri() . '/assets/images/fallback-menu.png',
		'team_member' => get_template_directory_uri() . '/assets/images/fallback-avatar.png',
		'certificate' => get_template_directory_uri() . '/assets/images/fallback-certificate.png',
		'logo' => get_template_directory_uri() . '/assets/images/fallback-logo.png',
		'banner' => get_template_directory_uri() . '/assets/images/fallback-banner.png',
	);
	
	// Check if custom fallback is set in theme settings
	$custom_fallback = jnbcoffee_setting( 'fallback_image_' . $type );
	if ( $custom_fallback ) {
		return $custom_fallback;
	}
	
	return isset( $fallback_images[ $type ] ) ? $fallback_images[ $type ] : $fallback_images['default'];
}

/* ---- Intercept Image URLs and Validate ---- */
add_filter( 'wp_get_attachment_image_src', 'jnbcoffee_validate_attachment_image', 10, 4 );
function jnbcoffee_validate_attachment_image( $image, $attachment_id, $size, $icon ) {
	if ( ! $image || empty( $image[0] ) ) {
		// Return fallback if image is empty
		$fallback = jnbcoffee_get_fallback_image( 'default', $size );
		return array( $fallback, 800, 600, false );
	}
	
	// Check if file exists
	$file_path = get_attached_file( $attachment_id );
	if ( $file_path && ! file_exists( $file_path ) ) {
		// File doesn't exist, return fallback
		$fallback = jnbcoffee_get_fallback_image( 'default', $size );
		return array( $fallback, 800, 600, false );
	}
	
	return $image;
}

/* ---- Add Fallback to Post Thumbnails ---- */
add_filter( 'post_thumbnail_html', 'jnbcoffee_add_fallback_to_thumbnail', 10, 5 );
function jnbcoffee_add_fallback_to_thumbnail( $html, $post_id, $post_thumbnail_id, $size, $attr ) {
	if ( empty( $html ) ) {
		$post_type = get_post_type( $post_id );
		$fallback = jnbcoffee_get_fallback_image( $post_type, $size );
		
		$attr = wp_parse_args( $attr, array(
			'src' => $fallback,
			'class' => 'attachment-' . $size . ' size-' . $size . ' wp-post-image fallback-image',
			'alt' => get_the_title( $post_id ),
		) );
		
		$html = '<img ' . jnbcoffee_build_attributes( $attr ) . ' />';
	}
	
	return $html;
}

/* ---- Helper to Build HTML Attributes ---- */
function jnbcoffee_build_attributes( $attr ) {
	$html = '';
	foreach ( $attr as $key => $value ) {
		if ( $value === true ) {
			$html .= esc_html( $key ) . ' ';
		} elseif ( $value !== false && $value !== null ) {
			$html .= esc_html( $key ) . '="' . esc_attr( $value ) . '" ';
		}
	}
	return $html;
}

/* ---- Lazy Loading with Fallback ---- */
add_filter( 'the_content', 'jnbcoffee_add_lazy_loading_with_fallback', 10 );
function jnbcoffee_add_lazy_loading_with_fallback( $content ) {
	// Add loading="lazy" to all images
	$content = preg_replace( '/<img([^>]+)>/i', '<img$1 loading="lazy">', $content );
	
	// Add onerror handler for fallback
	$fallback_url = jnbcoffee_get_fallback_image();
	$content = preg_replace_callback( '/<img([^>]+)>/i', function( $matches ) use ( $fallback_url ) {
		$img_tag = $matches[0];
		if ( strpos( $img_tag, 'onerror' ) === false ) {
			$img_tag = str_replace( '<img', '<img onerror="this.src=\'' . esc_js( $fallback_url ) . '\';this.classList.add(\'fallback-image\');"', $img_tag );
		}
		return $img_tag;
	}, $content );
	
	return $content;
}

/* ---- Image Error Handler Script ---- */
add_action( 'wp_footer', 'jnbcoffee_image_error_handler_script' );
function jnbcoffee_image_error_handler_script() {
	?>
	<script>
	// Global image error handler
	window.addEventListener('load', function(){
		var images = document.querySelectorAll('img');
		var fallbackUrl = '<?php echo esc_js( jnbcoffee_get_fallback_image() ); ?>';
		
		images.forEach(function(img){
			img.addEventListener('error', function(){
				if (!this.classList.contains('fallback-image')) {
					this.src = fallbackUrl;
					this.classList.add('fallback-image');
				}
			});
		});
	});
	
	// Observer for dynamically added images
	if ('MutationObserver' in window) {
		var observer = new MutationObserver(function(mutations){
			mutations.forEach(function(mutation){
				mutation.addedNodes.forEach(function(node){
					if (node.nodeType === 1) {
						var images = node.querySelectorAll ? node.querySelectorAll('img') : [];
						if (node.tagName === 'IMG') images.push(node);
						
						images.forEach(function(img){
							img.addEventListener('error', function(){
								if (!this.classList.contains('fallback-image')) {
									this.src = fallbackUrl;
									this.classList.add('fallback-image');
								}
							});
						});
					}
				});
			});
		});
		
		observer.observe(document.body, {
			childList: true,
			subtree: true
		});
	}
	</script>
	<?php
}

/* ---- Fallback CSS Styles ---- */
add_action( 'wp_head', 'jnbcoffee_fallback_css_styles' );
function jnbcoffee_fallback_css_styles() {
	?>
	<style>
		.fallback-image {
			opacity: 0.7;
			transition: opacity 0.3s;
		}
		
		.fallback-image:hover {
			opacity: 1;
		}
		
		/* Placeholder styling for images loading */
		img[loading="lazy"] {
			background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
			background-size: 200% 100%;
			animation: shimmer 1.5s infinite;
		}
		
		img[loading="lazy"]:not(.src-loaded) {
			min-height: 200px;
		}
		
		@keyframes shimmer {
			0% { background-position: 200% 0; }
			100% { background-position: -200% 0; }
		}
		
		/* Stable layout for images */
		.jnb-image-wrapper {
			position: relative;
			overflow: hidden;
			background: #f9f9f9;
		}
		
		.jnb-image-wrapper img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			position: absolute;
			top: 0;
			left: 0;
		}
		
		.jnb-image-wrapper .fallback-placeholder {
			position: absolute;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			display: flex;
			align-items: center;
			justify-content: center;
			background: #f9f9f9;
			color: #999;
			font-size: 48px;
		}
	</style>
	<?php
}

/* ---- Retry Failed Image Loads ---- */
add_action( 'wp_footer', 'jnbcoffee_image_retry_script' );
function jnbcoffee_image_retry_script() {
	?>
	<script>
	// Retry failed image loads with exponential backoff
	function jnbRetryImage(img, maxRetries = 3) {
		var retries = 0;
		var originalSrc = img.src;
		
		function attemptLoad() {
			if (retries >= maxRetries) {
				// Give up and use fallback
				var fallbackUrl = '<?php echo esc_js( jnbcoffee_get_fallback_image() ); ?>';
				img.src = fallbackUrl;
				img.classList.add('fallback-image');
				return;
			}
			
			retries++;
			var delay = Math.pow(2, retries) * 1000; // Exponential backoff: 2s, 4s, 8s
			
			setTimeout(function(){
				var tempImg = new Image();
				tempImg.onload = function(){
					img.src = originalSrc;
					img.classList.add('src-loaded');
				};
				tempImg.onerror = function(){
					attemptLoad();
				};
				tempImg.src = originalSrc + '?retry=' + retries + '&t=' + Date.now();
			}, delay);
		}
		
		attemptLoad();
	}
	
	// Apply retry to images that fail
	document.addEventListener('DOMContentLoaded', function(){
		var images = document.querySelectorAll('img');
		images.forEach(function(img){
			img.addEventListener('error', function(){
				if (!this.dataset.retryAttempted) {
					this.dataset.retryAttempted = 'true';
					jnbRetryImage(this);
				}
			});
		});
	});
	</script>
	<?php
}

/* ---- Placeholder Image Generator ---- */
function jnbcoffee_generate_placeholder( $width = 800, $height = 600, $text = 'Image Not Available' ) {
	$placeholder_url = 'https://via.placeholder.com/' . $width . 'x' . $height . '/f0f0f0/999999?text=' . urlencode( $text );
	return $placeholder_url;
}

/* ---- Add Placeholder to Empty Images in Admin ---- */
add_action( 'admin_head', 'jnbcoffee_admin_image_fallback' );
function jnbcoffee_admin_image_fallback() {
	?>
	<script>
	jQuery(document).ready(function($){
		// Check admin images and add placeholders
		$('.wp-list-table img, .attachment-preview img').each(function(){
			if (this.complete && this.naturalHeight === 0) {
				var fallback = '<?php echo esc_js( jnbcoffee_get_fallback_image() ); ?>';
				this.src = fallback;
			}
		});
	});
	</script>
	<?php
}

/* ---- Image Validation Before Display ---- */
add_filter( 'image_downsize', 'jnbcoffee_validate_image_before_downsize', 10, 3 );
function jnbcoffee_validate_image_before_downsize( $downsize, $id, $size ) {
	if ( ! $downsize ) {
		// Return fallback if downsize failed
		$fallback = jnbcoffee_get_fallback_image();
		return array( $fallback, 800, 600, false );
	}
	
	// Check if file exists
	$file_path = get_attached_file( $id );
	if ( $file_path && ! file_exists( $file_path ) ) {
		$fallback = jnbcoffee_get_fallback_image();
		return array( $fallback, 800, 600, false );
	}
	
	return $downsize;
}

/* ---- Create Default Fallback Images ---- */
add_action( 'after_setup_theme', 'jnbcoffee_create_default_fallbacks' );
function jnbcoffee_create_default_fallbacks() {
	// This function would create SVG fallback images if they don't exist
	// For now, we'll rely on the theme's assets folder
}

/* ---- Add Fallback to Custom Image Fields ---- */
add_filter( 'jnbcoffee_image_field_output', 'jnbcoffee_add_fallback_to_custom_field', 10, 2 );
function jnbcoffee_add_fallback_to_custom_field( $html, $url ) {
	if ( empty( $url ) ) {
		$fallback = jnbcoffee_get_fallback_image();
		return '<img src="' . esc_url( $fallback ) . '" alt="" class="fallback-image" loading="lazy" />';
	}
	
	// Check if URL is valid
	if ( ! filter_var( $url, FILTER_VALIDATE_URL ) ) {
		$fallback = jnbcoffee_get_fallback_image();
		return '<img src="' . esc_url( $fallback ) . '" alt="" class="fallback-image" loading="lazy" />';
	}
	
	// Add error handler
	$fallback = jnbcoffee_get_fallback_image();
	$html = str_replace( '<img', '<img onerror="this.src=\'' . esc_js( $fallback ) . '\';this.classList.add(\'fallback-image\');"', $html );
	
	return $html;
}

/* ---- Image Health Check ---- */
add_action( 'wp_ajax_jnb_image_health_check', 'jnbcoffee_image_health_check' );
function jnbcoffee_image_health_check() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error();
	}
	
	$attachments = get_posts( array(
		'post_type' => 'attachment',
		'posts_per_page' => -1,
		'post_status' => 'any',
		'fields' => 'ids',
		'suppress_filters' => true
	) );
	
	$broken = array();
	$checked = 0;
	
	foreach ( $attachments as $attachment_id ) {
		$file_path = get_attached_file( $attachment_id );
		if ( $file_path && ! file_exists( $file_path ) ) {
			$broken[] = array(
				'id' => $attachment_id,
				'url' => wp_get_attachment_url( $attachment_id ),
				'title' => get_the_title( $attachment_id )
			);
		}
		$checked++;
		
		// Limit to prevent timeout
		if ( $checked >= 100 ) break;
	}
	
	wp_send_json_success( array(
		'checked' => $checked,
		'broken' => $broken,
		'broken_count' => count( $broken )
	) );
}

/* ---- Add Image Health Check to Admin Dashboard ---- */
add_action( 'wp_dashboard_setup', 'jnbcoffee_add_image_health_widget' );
function jnbcoffee_add_image_health_widget() {
	if ( current_user_can( 'manage_options' ) ) {
		wp_add_dashboard_widget(
			'jnb_image_health',
			'Image Health Check',
			'jnbcoffee_image_health_widget_content'
		);
	}
}

function jnbcoffee_image_health_widget_content() {
	?>
	<div id="jnb-image-health-widget">
		<p>Checking image health...</p>
		<button type="button" class="button" id="jnb-run-health-check">Run Health Check</button>
		<div id="jnb-health-results" style="margin-top:12px;"></div>
	</div>
	<script>
	jQuery(document).ready(function($){
		$('#jnb-run-health-check').on('click', function(){
			var $btn = $(this);
			$btn.prop('disabled', true).text('Checking...');
			$('#jnb-health-results').html('<p>Checking images...</p>');
			
			$.ajax({
				url: ajaxurl,
				type: 'POST',
				data: {
					action: 'jnb_image_health_check',
					nonce: '<?php echo wp_create_nonce('jnb_image_health'); ?>'
				},
				success: function(response){
					if (response.success) {
						var html = '<p><strong>Checked:</strong> ' + response.data.checked + ' images</p>';
						html += '<p><strong>Broken:</strong> ' + response.data.broken_count + ' images</p>';
						
						if (response.data.broken_count > 0) {
							html += '<p style="color:#d32f2f;">Some images are missing. Please check your media library.</p>';
						} else {
							html += '<p style="color:#388e3c;">All images are healthy!</p>';
						}
						
						$('#jnb-health-results').html(html);
					}
					$btn.prop('disabled', false).text('Run Health Check');
				},
				error: function(){
					$('#jnb-health-results').html('<p style="color:#d32f2f;">Error checking images.</p>');
					$btn.prop('disabled', false).text('Run Health Check');
				}
			});
		});
	});
	</script>
	<?php
}
