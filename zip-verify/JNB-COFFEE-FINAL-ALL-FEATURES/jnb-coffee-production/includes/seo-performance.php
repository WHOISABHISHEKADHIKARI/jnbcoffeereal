<?php
/**
 * Yoast SEO Compatibility & Performance Improvements
 * Ensures compatibility with Yoast SEO while improving Core Web Vitals
 *
 * @package jnbcoffee
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---- Yoast SEO Compatibility ---- */

// Ensure Yoast SEO meta boxes work with our custom post types
add_filter( 'wpseo_metabox_prio', 'jnbcoffee_yoast_metabox_priority', 10, 2 );
function jnbcoffee_yoast_metabox_priority( $priority, $post_type ) {
	// Keep Yoast SEO meta boxes for standard content types
	$standard_types = array( 'post', 'page' );
	
	if ( in_array( $post_type, $standard_types, true ) ) {
		return 'high';
	}
	
	// Lower priority for custom post types
	return 'low';
}

// Ensure our custom SEO fields don't conflict with Yoast
add_filter( 'wpseo_metabox_section_misc', 'jnbcoffee_yoast_misc_section', 10, 2 );
function jnbcoffee_yoast_misc_section( $html, $post_type ) {
	// Return empty to avoid conflicts
	return '';
}

// Integrate our custom SEO data with Yoast
add_filter( 'wpseo_title', 'jnbcoffee_custom_yoast_title', 10, 2 );
function jnbcoffee_custom_yoast_title( $title, $presentation ) {
	if ( is_singular() ) {
		$post_id = get_queried_object_id();
		$custom_title = get_post_meta( $post_id, '_jnb_seo_title', true );
		
		if ( $custom_title ) {
			return $custom_title;
		}
	}
	
	return $title;
}

add_filter( 'wpseo_metadesc', 'jnbcoffee_custom_yoast_description', 10, 2 );
function jnbcoffee_custom_yoast_description( $description, $presentation ) {
	if ( is_singular() ) {
		$post_id = get_queried_object_id();
		$custom_desc = get_post_meta( $post_id, '_jnb_seo_description', true );
		
		if ( $custom_desc ) {
			return $custom_desc;
		}
	}
	
	return $description;
}

// Ensure Yoast doesn't override our custom canonical URLs
add_filter( 'wpseo_canonical', 'jnbcoffee_custom_canonical', 10, 2 );
function jnbcoffee_custom_canonical( $canonical, $presentation ) {
	if ( is_singular() ) {
		$post_id = get_queried_object_id();
		$custom_canonical = get_post_meta( $post_id, '_jnb_seo_canonical', true );
		
		if ( $custom_canonical ) {
			return $custom_canonical;
		}
	}
	
	return $canonical;
}

/* ---- Performance Improvements ---- */

// Defer non-critical CSS
add_action( 'wp_enqueue_scripts', 'jnbcoffee_defer_non_critical_css', 999 );
function jnbcoffee_defer_non_critical_css() {
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	
	// Re-enqueue with defer
	wp_register_style( 'wp-block-library-defer', includes_url( 'css/dist/block-library/style.min.css' ), array(), null );
	wp_enqueue_style( 'wp-block-library-defer' );
}

// Optimize script loading
add_action( 'wp_enqueue_scripts', 'jnbcoffee_optimize_scripts', 999 );
function jnbcoffee_optimize_scripts() {
	// Defer jQuery for non-admin pages
	if ( ! is_admin() ) {
		wp_scripts()->add_data( 'jquery', 'defer', true );
	}
	
	// Remove unnecessary scripts
	wp_dequeue_script( 'jquery-migrate' );
}

// Add async/defer to specific scripts
add_filter( 'script_loader_tag', 'jnbcoffee_add_async_defer', 10, 3 );
function jnbcoffee_add_async_defer( $tag, $handle, $src ) {
	// Add defer to non-critical scripts
	$defer_scripts = array(
		'jquery-core',
		'jquery-migrate',
	);
	
	if ( in_array( $handle, $defer_scripts, true ) ) {
		return str_replace( ' src', ' defer src', $tag );
	}
	
	return $tag;
}

// Preload critical resources
add_action( 'wp_head', 'jnbcoffee_preload_critical_resources', 1 );
function jnbcoffee_preload_critical_resources() {
	// Preload critical CSS
	echo '<link rel="preload" href="' . get_template_directory_uri() . '/assets/css/theme.css" as="style">' . "\n";
	
	// Preload critical fonts
	echo '<link rel="preload" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@400;500;600&display=swap" as="style">' . "\n";
}

// Add DNS prefetch for external domains
add_action( 'wp_head', 'jnbcoffee_dns_prefetch', 2 );
function jnbcoffee_dns_prefetch() {
	$domains = array(
		'fonts.googleapis.com',
		'fonts.gstatic.com',
		'cdn.jsdelivr.net',
	);
	
	foreach ( $domains as $domain ) {
		echo '<link rel="dns-prefetch" href="//' . $domain . '">' . "\n";
	}
}

/* ---- Core Web Vitals Optimization ---- */

// Optimize Largest Contentful Paint (LCP)
add_filter( 'the_content', 'jnbcoffee_optimize_lcp', 10 );
function jnbcoffee_optimize_lcp( $content ) {
	// Add loading="lazy" to images below the fold
	$content = preg_replace( '/<img([^>]+)>/i', '<img$1 loading="lazy">', $content );
	
	// Add fetchpriority="high" to first image
	$first_image_pos = strpos( $content, '<img' );
	if ( $first_image_pos !== false ) {
		$content = substr_replace( '<img', '<img fetchpriority="high"', $content, $first_image_pos, 4 );
	}
	
	return $content;
}

// Optimize Cumulative Layout Shift (CLS)
add_action( 'wp_head', 'jnbcoffee_prevent_cls', 5 );
function jnbcoffee_prevent_cls() {
	echo '<style>
		img { max-width: 100%; height: auto; }
		.jnb-card { contain: layout; }
	</style>' . "\n";
}

// Optimize First Input Delay (FID)
add_action( 'wp_enqueue_scripts', 'jnbcoffee_optimize_fid', 1 );
function jnbcoffee_optimize_fid() {
	// Minimize main thread work
	wp_deregister_script( 'jquery-migrate' );
}

/* ---- Image Optimization for Performance ---- */

// Add WebP support
add_filter( 'wp_generate_attachment_metadata', 'jnbcoffee_generate_webp', 10, 2 );
function jnbcoffee_generate_webp( $metadata, $attachment_id ) {
	$file_path = get_attached_file( $attachment_id );
	$file_info = pathinfo( $file_path );
	
	// Only process JPEG and PNG
	if ( ! in_array( strtolower( $file_info['extension'] ), array( 'jpg', 'jpeg', 'png' ), true ) ) {
		return $metadata;
	}
	
	// Generate WebP version
	$webp_path = $file_info['dirname'] . '/' . $file_info['filename'] . '.webp';
	
	if ( file_exists( $webp_path ) ) {
		return $metadata;
	}
	
	// Use WordPress image editor
	$image = wp_get_image_editor( $file_path );
	
	if ( ! is_wp_error( $image ) ) {
		$image->set_quality( 85 );
		$result = $image->save( $webp_path, 'image/webp' );
		
		if ( ! is_wp_error( $result ) ) {
			// Add WebP to metadata
			$metadata['sizes']['webp'] = array(
				'file' => basename( $webp_path ),
				'width' => $result['width'],
				'height' => $result['height'],
				'mime-type' => 'image/webp',
			);
		}
	}
	
	return $metadata;
}

// Serve WebP to supported browsers
add_filter( 'wp_get_attachment_image_src', 'jnbcoffee_serve_webp', 10, 4 );
function jnbcoffee_serve_webp( $image, $attachment_id, $size, $icon ) {
	if ( ! $image || empty( $image[0] ) ) {
		return $image;
	}
	
	// Check if browser supports WebP
	if ( ! isset( $_SERVER['HTTP_ACCEPT'] ) || strpos( $_SERVER['HTTP_ACCEPT'], 'image/webp' ) === false ) {
		return $image;
	}
	
	$metadata = wp_get_attachment_metadata( $attachment_id );
	
	if ( isset( $metadata['sizes']['webp'] ) ) {
		$webp_file = pathinfo( $image[0], PATHINFO_DIRNAME ) . '/' . $metadata['sizes']['webp']['file'];
		if ( file_exists( $webp_file ) ) {
			$image[0] = $webp_file;
		}
	}
	
	return $image;
}

/* ---- Semantic HTML Improvements ---- */

// Add schema.org structured data
add_action( 'wp_head', 'jnbcoffee_add_structured_data', 10 );
function jnbcoffee_add_structured_data() {
	if ( is_singular( 'menu_item' ) ) {
		jnbcoffee_menu_item_schema();
	} elseif ( is_singular( 'team_member' ) ) {
		jnbcoffee_person_schema();
	} elseif ( is_singular( 'course' ) ) {
		jnbcoffee_course_schema();
	} elseif ( is_page( 'verify' ) ) {
		jnbcoffee_certificate_schema();
	}
}

function jnbcoffee_menu_item_schema() {
	global $post;
	$name = get_the_title();
	$description = get_post_meta( $post->ID, '_jnb_description', true );
	$price = get_post_meta( $post->ID, '_jnb_price', true );
	$image = get_the_post_thumbnail_url( $post->ID, 'large' );
	
	$schema = array(
		'@context' => 'https://schema.org',
		'@type' => 'MenuItem',
		'name' => $name,
		'description' => $description,
		'offers' => array(
			'@type' => 'Offer',
			'price' => $price,
			'priceCurrency' => 'NPR',
		),
	);
	
	if ( $image ) {
		$schema['image'] = $image;
	}
	
	echo '<script type="application/ld+json">' . json_encode( $schema ) . '</script>' . "\n";
}

function jnbcoffee_person_schema() {
	global $post;
	$name = get_the_title();
	$role = get_post_meta( $post->ID, '_jnb_role', true );
	$image = get_the_post_thumbnail_url( $post->ID, 'large' );
	
	$schema = array(
		'@context' => 'https://schema.org',
		'@type' => 'Person',
		'name' => $name,
		'jobTitle' => $role,
	);
	
	if ( $image ) {
		$schema['image'] = $image;
	}
	
	echo '<script type="application/ld+json">' . json_encode( $schema ) . '</script>' . "\n";
}

function jnbcoffee_course_schema() {
	global $post;
	$name = get_the_title();
	$description = get_post_meta( $post->ID, '_jnb_description', true );
	$levels = get_post_meta( $post->ID, '_course_levels', true );
	
	$schema = array(
		'@context' => 'https://schema.org',
		'@type' => 'Course',
		'name' => $name,
		'description' => $description,
		'provider' => array(
			'@type' => 'Organization',
			'name' => 'J&B Coffee Hetauda',
		),
	);
	
	echo '<script type="application/ld+json">' . json_encode( $schema ) . '</script>' . "\n";
}

function jnbcoffee_certificate_schema() {
	$schema = array(
		'@context' => 'https://schema.org',
		'@type' => 'WebPage',
		'name' => 'Certificate Verification - J&B Coffee',
		'description' => 'Verify J&B Coffee training certificates online',
	);
	
	echo '<script type="application/ld+json">' . json_encode( $schema ) . '</script>' . "\n";
}

/* ---- Accessibility Improvements ---- */

// Add ARIA labels to navigation
add_filter( 'wp_nav_menu_args', 'jnbcoffee_nav_menu_aria', 10, 2 );
function jnbcoffee_nav_menu_aria( $args, $location ) {
	$args['container'] = 'nav';
	$args['container_class'] = 'main-navigation';
	$args['container_aria_label'] = 'Main Navigation';
	return $args;
}

// Add skip to content link
add_action( 'wp_head', 'jnbcoffee_skip_link', 1 );
function jnbcoffee_skip_link() {
	echo '<a href="#main-content" class="skip-link screen-reader-text">Skip to content</a>' . "\n";
}

/* ---- Mobile Optimization ---- */

// Add viewport meta tag
add_action( 'wp_head', 'jnbcoffee_viewport_meta', 1 );
function jnbcoffee_viewport_meta() {
	echo '<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">' . "\n";
}

// Add theme color meta tag
add_action( 'wp_head', 'jnbcoffee_theme_color', 1 );
function jnbcoffee_theme_color() {
	echo '<meta name="theme-color" content="#7a3a3a">' . "\n";
}

/* ---- Caching Headers ---- */

// Add cache headers for static assets
add_action( 'send_headers', 'jnbcoffee_cache_headers', 10, 2 );
function jnbcoffee_cache_headers( $headers, $wp ) {
	if ( ! is_admin() ) {
		// Cache CSS/JS for 1 year
		$cache_time = 31536000; // 1 year in seconds
		
		header( 'Cache-Control: public, max-age=' . $cache_time );
		header( 'Expires: ' . gmdate( 'D, d M Y H:i:s', time() + $cache_time ) . ' GMT' );
	}
}

/* ---- Minify Output ---- */

// Remove whitespace from HTML output
add_action( 'template_redirect', 'jnbcoffee_start_buffer', 1 );
function jnbcoffee_start_buffer() {
	if ( ! is_admin() && ! defined( 'DOING_AJAX' ) ) {
		ob_start( 'jnbcoffee_minify_html' );
	}
}

function jnbcoffee_minify_html( $html ) {
	// Remove comments
	$html = preg_replace( '/<!--.*?-->/', '', $html );
	
	// Remove whitespace between tags
	$html = preg_replace( '/>\s+</', '><', $html );
	
	// Remove multiple spaces
	$html = preg_replace( '/\s+/', ' ', $html );
	
	return $html;
}

/* ---- Performance Monitoring ---- */

// Add performance monitoring script
add_action( 'wp_footer', 'jnbcoffee_performance_monitor', 999 );
function jnbcoffee_performance_monitor() {
	if ( current_user_can( 'manage_options' ) ) {
		?>
		<script>
		if ('performance' in window) {
			window.addEventListener('load', function(){
				setTimeout(function(){
					var perfData = performance.timing;
					var pageLoadTime = perfData.loadEventEnd - perfData.navigationStart;
					var connectTime = perfData.responseEnd - perfData.requestStart;
					
					console.log('Performance Metrics:');
					console.log('Page Load Time:', pageLoadTime + 'ms');
					console.log('Server Response Time:', connectTime + 'ms');
					
					// Send to server for monitoring (optional)
					if (pageLoadTime > 3000) {
						console.warn('Slow page load detected');
					}
				}, 0);
			});
		}
		</script>
		<?php
	}
}

/* ---- Disable Emojis for Performance ---- */
add_action( 'init', 'jnbcoffee_disable_emojis' );
function jnbcoffee_disable_emojis() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
