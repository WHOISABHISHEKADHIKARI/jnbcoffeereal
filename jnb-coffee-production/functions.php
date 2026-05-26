<?php
/**
 * Theme functions.
 *
 * @package jnbcoffee
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'JNB_VERSION', '3.4.2' );
define( 'JNB_DEMO_VERSION', '20260520-core-page-repair' );

add_filter( 'wp_mail_from_name', function() { return jnbcoffee_setting( 'brand_name', 'J&B Coffee' ); } );
add_filter( 'wp_mail_from', function() {
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	$host = $host ? preg_replace( '/^www\./', '', strtolower( $host ) ) : '';
	if ( $host ) {
		return 'wordpress@' . $host;
	}
	$email = sanitize_email( get_option( 'admin_email' ) );
	return $email ? $email : 'wordpress@localhost';
} );

add_filter( 'bloginfo', function( $output, $show ) {
	if ( 'name' === $show ) {
		return 'J&B Coffee Hetauda';
	}
	if ( 'description' === $show ) {
		return 'Best coffee, cakes, and training programs in Hetauda, Nepal.';
	}
	return $output;
}, 10, 2 );

add_filter( 'pre_option_blogname', function() { return 'J&B Coffee Hetauda'; } );
add_filter( 'pre_option_blogdescription', function() { return 'Best coffee, cakes, and training programs in Hetauda, Nepal.'; } );

add_filter( 'body_class', function( $classes ) {
	if ( is_singular() ) {
		$classes[] = 'post-type-' . get_post_type();
		$template  = get_page_template_slug();
		if ( $template ) {
			$classes[] = 'page-template-' . sanitize_title( str_replace( array( '.php', '/' ), array( '', '-' ), $template ) );
		}
	}
	if ( is_front_page() ) { $classes[] = 'is-front-page'; }
	return $classes;
} );

function jnbcoffee_content_type_config() {
	return array(
		'menu_item'       => array( 'Menu Items', 'Menu Item', 'dashicons-food', array( 'title', 'thumbnail' ), 'menu-item' ),
		'review'          => array( 'Reviews', 'Review', 'dashicons-star-filled', array( 'title' ), 'review' ),
		'faq'             => array( 'FAQs', 'FAQ', 'dashicons-editor-help', array( 'title', 'page-attributes' ), 'faq' ),
		'team_member'     => array( 'Team Members', 'Team Member', 'dashicons-groups', array( 'title', 'thumbnail' ), 'team-member' ),
		'franchise'       => array( 'Franchise Locations', 'Franchise Location', 'dashicons-store', array( 'title', 'thumbnail' ), 'franchise' ),
		'course'          => array( 'Training Courses', 'Training Course', 'dashicons-welcome-learn-more', array( 'title', 'thumbnail', 'page-attributes' ), 'course' ),

		'certificate'      => array( 'Certificates', 'Certificate', 'dashicons-awards', array( 'title' ), 'certificate' ),
	);
}

function jnbcoffee_content_slug( $post_type ) {
	$config  = jnbcoffee_content_type_config();
	$default = isset( $config[ $post_type ][4] ) ? $config[ $post_type ][4] : str_replace( '_', '-', $post_type );
	$slug    = get_theme_mod( 'jnbcoffee_slug_' . $post_type, $default );
	$slug    = sanitize_title( $slug );
	return $slug ? $slug : $default;
}

function jnbcoffee_setup() {
	load_theme_textdomain( 'jnbcoffee', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 128, 'width' => 256, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );
	add_post_type_support( 'page', 'excerpt' );
	add_image_size( 'jnb-hero', 1920, 1080, true );
	add_image_size( 'jnb-card', 700, 520, true );
	add_image_size( 'jnb-spotlight', 600, 480, true );
	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'jnbcoffee' ),
			'footer'  => __( 'Footer Menu', 'jnbcoffee' ),
		)
	);
}
add_action( 'after_setup_theme', 'jnbcoffee_setup' );

add_filter( 'attachment_fields_to_edit', 'jnbcoffee_media_crop_preview', 10, 2 );
function jnbcoffee_media_crop_preview( $fields, $post ) {
	if ( ! wp_attachment_is_image( $post->ID ) ) {
		return $fields;
	}
	$sizes = array( 'jnb-hero' => '1920×1080 (Hero)', 'jnb-card' => '700×520 (Card)', 'jnb-spotlight' => '600×480 (Spotlight)' );
	$html  = '';
	foreach ( $sizes as $name => $label ) {
		$url = wp_get_attachment_image_url( $post->ID, $name );
		if ( ! $url ) {
			continue;
		}
		$html .= '<div style="margin-bottom:10px;border-bottom:1px solid #eee;padding-bottom:10px;">';
		$html .= '<strong>' . esc_html( $label ) . '</strong><br>';
		$html .= '<img src="' . esc_url( $url ) . '" style="max-width:100%;border-radius:4px;border:1px solid #ddd;margin-top:4px;" loading="lazy">';
		$html .= '</div>';
	}
	if ( $html ) {
		$fields['jnb_crop_preview'] = array(
			'label' => __( 'Site crop previews', 'jnbcoffee' ),
			'input' => 'html',
			'html'  => $html,
		);
	}
	return $fields;
}

function jnbcoffee_security_headers( $headers ) {
	$headers['X-Frame-Options'] = 'SAMEORIGIN';
	$headers['X-Content-Type-Options'] = 'nosniff';
	$headers['Referrer-Policy'] = 'strict-origin-when-cross-origin';
	$headers['Permissions-Policy'] = 'geolocation=(), microphone=(), camera=()';
	return $headers;
}
add_filter( 'wp_headers', 'jnbcoffee_security_headers' );

function jnbcoffee_assets() {
	wp_enqueue_style( 'jnbcoffee-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800;900&display=swap', array(), JNB_VERSION );
	$adobe_url = trim( jnbcoffee_setting( 'adobe_fonts_url' ) );
	if ( $adobe_url ) {
		wp_enqueue_style( 'jnbcoffee-adobe-fonts', esc_url( $adobe_url ), array(), null );
	}
	wp_enqueue_style( 'jnbcoffee-theme', get_template_directory_uri() . '/assets/css/theme.css', array( 'jnbcoffee-fonts' ), JNB_VERSION );
	wp_enqueue_script( 'jnbcoffee-theme', get_template_directory_uri() . '/assets/js/theme.js', array(), JNB_VERSION, true );
	wp_localize_script( 'jnbcoffee-theme', 'jnbUX', array(
		'nameRequired'     => jnbcoffee_design_setting( 'form_validation_name_required', 'Please enter your name.' ),
		'nameTooLong'      => jnbcoffee_design_setting( 'form_validation_name_long', 'Name must be under 100 characters.' ),
		'emailRequired'    => jnbcoffee_design_setting( 'form_validation_email_required', 'Please enter your email address.' ),
		'emailInvalid'     => jnbcoffee_design_setting( 'form_validation_email_invalid', 'Please enter a valid email address.' ),
		'messageRequired'  => jnbcoffee_design_setting( 'form_validation_message_required', 'Please write a short message.' ),
		'messageTooLong'   => jnbcoffee_design_setting( 'form_validation_message_long', 'Message must be under 50000 characters.' ),
		'dateRequired'     => jnbcoffee_design_setting( 'form_validation_date_required', 'Please choose a preferred date.' ),
		'guestsRequired'   => jnbcoffee_design_setting( 'form_validation_guests_required', 'Please enter the guest count.' ),
		'waitBeforeSubmit' => jnbcoffee_design_setting( 'form_validation_wait', 'Please wait a moment before sending the form.' ),
		'sending'          => jnbcoffee_design_setting( 'form_sending_text', 'Sending...' ),
		'savedOnly'        => jnbcoffee_design_setting( 'form_saved_only_message', 'Thank you! Your message has been received. Our team can view it in the admin dashboard.' ),
		'defaultError'     => jnbcoffee_design_setting( 'form_error', 'Something went wrong. Please try again or email us directly.' ),
		'defaultSuccess'   => jnbcoffee_design_setting( 'form_success', 'Thank you! Your message has been sent. We will get back to you soon.' ),
		'defaultButton'    => jnbcoffee_design_setting( 'form_btn_contact', 'Send Message' ),
		'verifyLabel'      => jnbcoffee_design_setting( 'cert_search_btn', 'Verify' ),
		'referenceLabel'   => jnbcoffee_design_setting( 'form_reference_label', 'Your reference' ),
		'selectedLabel'    => jnbcoffee_design_setting( 'training_selected_label', 'Selected' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'jnbcoffee_assets' );

function jnbcoffee_customizer_assets() {
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_script( 'wp-color-picker' );
}
add_action( 'customize_controls_enqueue_scripts', 'jnbcoffee_customizer_assets' );

function jnbcoffee_use_classic_editor_for_simple_content( $use_block_editor, $post_type ) {
	if ( in_array( $post_type, array_merge( array( 'post', 'page' ), array_keys( jnbcoffee_content_type_config() ) ), true ) ) {
		return false;
	}
	return $use_block_editor;
}
add_filter( 'use_block_editor_for_post_type', 'jnbcoffee_use_classic_editor_for_simple_content', 10, 2 );

function jnbcoffee_plugin_install_url( $plugin_slug ) {
	return add_query_arg(
		array(
			'tab'    => 'plugin-information',
			'plugin' => sanitize_key( $plugin_slug ),
		),
		admin_url( 'plugin-install.php' )
	);
}

function jnbcoffee_asset_deploy_check() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$required = array(
		'assets',
		'assets/css',
		'assets/css/theme.css',
		'assets/js',
		'assets/js/theme.js',
		'images',
		'images/logo.png',
		'images/hero.jpg',
		'includes',
		'template-parts',
		'template-parts/page-hero.php',
		'template-parts/form-inquiry.php',
	);
	$missing = array();
	foreach ( $required as $relative_path ) {
		if ( ! file_exists( get_template_directory() . '/' . $relative_path ) ) {
			$missing[] = $relative_path;
		}
	}
	if ( $missing ) {
		echo '<div class="notice notice-error"><p><strong>' . esc_html__( 'J&B Coffee: Theme files missing.', 'jnbcoffee' ) . '</strong> ' . esc_html__( 'Upload the complete theme folder again. Missing:', 'jnbcoffee' ) . ' <code>' . esc_html( implode( ', ', $missing ) ) . '</code></p></div>';
		return;
	}
	echo '<div class="notice notice-success is-dismissible"><p><strong>' . esc_html__( 'J&B Coffee: Theme file scan passed.', 'jnbcoffee' ) . '</strong> ' . esc_html__( 'Required assets, images, includes, and template parts are present.', 'jnbcoffee' ) . '</p></div>';
}
add_action( 'admin_notices', 'jnbcoffee_asset_deploy_check' );

function jnbcoffee_permalink_health_check() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$struc = get_option( 'permalink_structure' );
	if ( empty( $struc ) ) {
		echo '<div class="notice notice-warning is-dismissible"><p><strong>' . esc_html__( 'J&B Coffee: Permalinks not set.', 'jnbcoffee' ) . '</strong> ' . esc_html__( 'Go to Settings → Permalinks, select "Post name", and click Save Changes. Without this, all page links (Menu, Franchise, etc.) will show the homepage instead of the correct page.', 'jnbcoffee' ) . '</p></div>';
		return;
	}
	if ( get_transient( 'jnbcoffee_permalink_404' ) ) {
		echo '<div class="notice notice-warning is-dismissible"><p><strong>' . esc_html__( 'J&B Coffee: Permalinks not working.', 'jnbcoffee' ) . '</strong> ' . esc_html__( 'Page URLs return 404 on your server. Go to Settings → Permalinks and click Save Changes to regenerate rewrite rules. If the issue persists, your hosting provider needs to enable mod_rewrite for clean URLs.', 'jnbcoffee' ) . '</p></div>';
	}
}
add_action( 'admin_notices', 'jnbcoffee_permalink_health_check' );

function jnbcoffee_test_permalink_health() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( get_transient( 'jnbcoffee_permalink_tested' ) ) {
		return;
	}
	$test_url = home_url( '/menu/' );
	$response = wp_remote_head( $test_url, array( 'timeout' => 5 ) );
	if ( ! is_wp_error( $response ) && 404 === wp_remote_retrieve_response_code( $response ) ) {
		set_transient( 'jnbcoffee_permalink_404', 1, DAY_IN_SECONDS );
	}
	set_transient( 'jnbcoffee_permalink_tested', 1, DAY_IN_SECONDS );
}
add_action( 'admin_init', 'jnbcoffee_test_permalink_health' );

function jnbcoffee_recommended_plugin_notice() {
	if ( ! current_user_can( 'install_plugins' ) ) {
		return;
	}

	$missing = array();
	if ( ! defined( 'WPSEO_VERSION' ) && ! class_exists( 'WPSEO_Frontend' ) ) {
		$missing[] = array( 'Yoast SEO', 'wordpress-seo', __( 'SEO titles, meta descriptions, sitemap, schema, and social previews.', 'jnbcoffee' ) );
	}
	if ( ! class_exists( 'Jetpack' ) ) {
		$missing[] = array( 'Jetpack', 'jetpack', __( 'Image CDN, lazy image helpers, site stats, and content tools.', 'jnbcoffee' ) );
	}
	if ( ! $missing ) {
		return;
	}

	echo '<div class="notice notice-info"><p><strong>' . esc_html__( 'J&B Coffee recommended free plugins:', 'jnbcoffee' ) . '</strong> ' . esc_html__( 'Install these from the official WordPress plugin directory for easier no-code management.', 'jnbcoffee' ) . '</p><p>';
	foreach ( $missing as $plugin ) {
		echo '<a class="button button-primary" style="margin-right:8px;" href="' . esc_url( jnbcoffee_plugin_install_url( $plugin[1] ) ) . '">' . esc_html__( 'Install', 'jnbcoffee' ) . ' ' . esc_html( $plugin[0] ) . '</a>';
	}
	echo '</p><ul style="list-style:disc;margin-left:20px;">';
	foreach ( $missing as $plugin ) {
		echo '<li><strong>' . esc_html( $plugin[0] ) . ':</strong> ' . esc_html( $plugin[2] ) . '</li>';
	}
	echo '</ul></div>';
}
add_action( 'admin_notices', 'jnbcoffee_recommended_plugin_notice' );

function jnbcoffee_register_content_types() {
	$types = jnbcoffee_content_type_config();

	$labels = array(
		'menu_item'       => array( __( 'Menu Items', 'jnbcoffee' ), __( 'Menu Item', 'jnbcoffee' ) ),
		'review'          => array( __( 'Reviews', 'jnbcoffee' ), __( 'Review', 'jnbcoffee' ) ),
		'faq'             => array( __( 'FAQs', 'jnbcoffee' ), __( 'FAQ', 'jnbcoffee' ) ),
		'team_member'     => array( __( 'Team Members', 'jnbcoffee' ), __( 'Team Member', 'jnbcoffee' ) ),
		'franchise'       => array( __( 'Franchise Locations', 'jnbcoffee' ), __( 'Franchise Location', 'jnbcoffee' ) ),
		'course'          => array( __( 'Training Courses', 'jnbcoffee' ), __( 'Training Course', 'jnbcoffee' ) ),

		'certificate'      => array( __( 'Certificates', 'jnbcoffee' ), __( 'Certificate', 'jnbcoffee' ) ),
	);

	foreach ( $types as $slug => $data ) {
		$l = isset( $labels[ $slug ] ) ? $labels[ $slug ] : array( $data[0], $data[1] );
		$args = array(
			'labels'       => array(
				'name'          => $l[0],
				'singular_name' => $l[1],
				'add_new_item'  => sprintf( __( 'Add New %s', 'jnbcoffee' ), $l[1] ),
				'edit_item'     => sprintf( __( 'Edit %s', 'jnbcoffee' ), $l[1] ),
			),
			'public'       => true,
			'has_archive'  => false,
			'menu_icon'    => $data[2],
			'supports'     => $data[3],
			'show_in_rest' => true,
			'show_ui'      => true,
			'show_in_menu' => true,
			'capability_type' => 'post',
			'rewrite'      => array( 'slug' => jnbcoffee_content_slug( $slug ), 'with_front' => false ),
		);
		if ( 'certificate' === $slug ) {
			$args['publicly_queryable'] = false;
			$args['exclude_from_search'] = true;
			$args['public'] = false;
			$args['show_ui'] = false;
			$args['show_in_menu'] = false;
			$args['show_in_nav_menus'] = false;
			$args['show_in_admin_bar'] = false;
			$args['rewrite'] = false;
		}
		register_post_type( $slug, $args );
	}

	register_taxonomy(
		'menu_category',
		'menu_item',
		array(
			'labels'       => array(
				'name'          => __( 'Menu Categories', 'jnbcoffee' ),
				'singular_name' => __( 'Menu Category', 'jnbcoffee' ),
			),
			'hierarchical' => true,
			'show_ui'      => true,
			'query_var'    => true,
			'show_in_rest' => true,
			'show_admin_column' => true,
			'rewrite'      => array( 'slug' => jnbcoffee_setting( 'slug_menu_category', 'menu-category' ), 'with_front' => false ),
		)
	);
}
add_action( 'init', 'jnbcoffee_register_content_types' );

function jnbcoffee_register_page_alias_rewrites() {
	$rules = array(
		'story'                  => 'our-story',
		'our-story'              => 'our-story',
		'franchising'            => 'franchise',
		'coffee-training'        => 'training',
		'barista-training'       => 'training',
		'event'                  => 'events',
		'events'                 => 'events',
	);
	foreach ( $rules as $alias => $pagename ) {
		add_rewrite_rule( '^' . preg_quote( $alias, '/' ) . '/?$', 'index.php?pagename=' . $pagename, 'top' );
	}
	add_rewrite_rule( '^verify/?$', 'index.php?pagename=verify', 'top' );
	add_rewrite_rule( '^verify/([^/]+)/?$', 'index.php?jnb_verify_ref=$matches[1]', 'top' );
}
add_action( 'init', 'jnbcoffee_register_page_alias_rewrites' );

function jnbcoffee_verify_query_vars_core( $vars ) {
	$vars[] = 'jnb_verify_ref';
	$vars[] = 'cert_ref';
	return array_unique( $vars );
}
add_filter( 'query_vars', 'jnbcoffee_verify_query_vars_core' );

function jnbcoffee_verify_route_status_core() {
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '', PHP_URL_PATH ), '/' );
	if ( 'verify' === $path || 0 === strpos( $path, 'verify/' ) || get_query_var( 'jnb_verify_ref' ) ) {
		global $wp_query;
		if ( $wp_query ) {
			$wp_query->is_404 = false;
		}
		status_header( 200 );
	}
}
add_action( 'template_redirect', 'jnbcoffee_verify_route_status_core', 0 );

function jnbcoffee_verify_template_core( $template ) {
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '', PHP_URL_PATH ), '/' );
	if ( 'verify' === $path || 0 === strpos( $path, 'verify/' ) || get_query_var( 'jnb_verify_ref' ) ) {
		$verify_template = locate_template( array( 'page-verify.php' ) );
		if ( $verify_template ) {
			return $verify_template;
		}
	}
	return $template;
}
add_filter( 'template_include', 'jnbcoffee_verify_template_core', 0 );

function jnbcoffee_redirect_page_aliases() {
	if ( ! is_404() ) {
		return;
	}
	$request = trim( (string) parse_url( isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '', PHP_URL_PATH ), '/' );
	$segments = explode( '/', $request );
	foreach ( jnbcoffee_page_aliases() as $key => $aliases ) {
		foreach ( $segments as $segment ) {
			$s = sanitize_title( $segment );
			if ( $s && in_array( $s, $aliases, true ) ) {
				$page_id = jnbcoffee_find_page_id_for_key( $key );
				if ( $page_id ) {
					wp_safe_redirect( get_permalink( $page_id ), 301 );
					exit;
				}
			}
		}
	}
}

function jnbcoffee_redirect_cpt_singles() {
	if ( is_singular() && ! is_singular( array( 'post', 'page' ) ) ) {
		$post_type = get_post_type();
		$targets = array(
			'menu_item'    => jnbcoffee_page_url( 'menu' ),
			'faq'          => jnbcoffee_page_url( 'contact' ),
			'review'       => home_url( '/' ),
			'team_member'  => jnbcoffee_page_url( 'story' ),
			'franchise'    => jnbcoffee_page_url( 'franchise' ),
			'course'       => jnbcoffee_page_url( 'training' ),
			'certificate'  => home_url( '/verify/' ),
		);
		$target = isset( $targets[ $post_type ] ) ? $targets[ $post_type ] : home_url( '/' );
		wp_safe_redirect( $target, 301 );
		exit;
	}
}
add_action( 'template_redirect', 'jnbcoffee_redirect_cpt_singles' );

add_action( 'template_redirect', 'jnbcoffee_redirect_page_aliases', 1 );

function jnbcoffee_serve_root_favicon() {
	if ( is_admin() ) {
		return;
	}
	$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
	$path = trim( (string) wp_parse_url( $request_uri, PHP_URL_PATH ), '/' );
	if ( 'favicon.ico' !== strtolower( $path ) ) {
		return;
	}
	$favicon = get_site_icon_url( 32 );
	if ( ! $favicon ) {
		$theme_favicon = jnbcoffee_setting( 'favicon', '' );
		$favicon = $theme_favicon ? $theme_favicon : jnbcoffee_asset( 'logo.png' );
	}
	wp_safe_redirect( $favicon, 302 );
	exit;
}
add_action( 'template_redirect', 'jnbcoffee_serve_root_favicon', 0 );

function jnbcoffee_crawl_budget_redirects() {
	if ( is_admin() || ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) ) {
		return;
	}
	$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
	$path = trim( (string) wp_parse_url( $request_uri, PHP_URL_PATH ), '/' );
	$path = sanitize_title( $path );
	if ( 'home' === $path ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
	if ( 'ambiance' === $path ) {
		wp_safe_redirect( jnbcoffee_page_url( 'story' ), 301 );
		exit;
	}
	$gone_slugs = array(
		'hello-world',
		'sample-page',
		'cooking-as-a-whole-package-item-like-it-did',
		'cooking-as-a-whole-package-item-like-it-did-2',
	);
	if ( in_array( $path, $gone_slugs, true ) ) {
		status_header( 410 );
		nocache_headers();
		header( 'X-Robots-Tag: noindex, nofollow', true );
		exit;
	}
	if ( is_author() ) {
		wp_safe_redirect( home_url( '/blog/' ), 301 );
		exit;
	}
	if ( is_category() ) {
		wp_safe_redirect( home_url( '/blog/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'jnbcoffee_crawl_budget_redirects', 0 );

function jnbcoffee_setting( $key, $default = '' ) {
	$value = get_theme_mod( 'jnbcoffee_' . $key );
	return ( '' !== $value && false !== $value ) ? $value : $default;
}

function jnbcoffee_safe_brand_name() {
	$brand = jnbcoffee_setting( 'brand_name', 'J&B Coffee Hetauda' );
	if ( ! is_string( $brand ) || false !== strpos( $brand, 'http://' ) || false !== strpos( $brand, 'https://' ) || false !== strpos( $brand, '/wp-content/' ) ) {
		$brand = 'J&B Coffee Hetauda';
	}
	return wp_strip_all_tags( $brand );
}

function jnbcoffee_repair_bad_brand_settings() {
	$brand = get_theme_mod( 'jnbcoffee_brand_name' );
	if ( is_string( $brand ) && ( false !== strpos( $brand, 'http://' ) || false !== strpos( $brand, 'https://' ) || false !== strpos( $brand, '/wp-content/' ) ) ) {
		set_theme_mod( 'jnbcoffee_brand_name', 'J&B Coffee Hetauda' );
	}
	$subtitle = get_theme_mod( 'jnbcoffee_single_hero_subtitle' );
	if ( is_string( $subtitle ) && ( false !== strpos( $subtitle, 'http://' ) || false !== strpos( $subtitle, 'https://' ) || false !== strpos( $subtitle, '/wp-content/' ) ) ) {
		remove_theme_mod( 'jnbcoffee_single_hero_subtitle' );
	}
}
add_action( 'admin_init', 'jnbcoffee_repair_bad_brand_settings' );

function jnbcoffee_page_url( $key ) {
	$page_id = absint( jnbcoffee_setting( 'page_' . $key ) );
	if ( $page_id && 'publish' === get_post_status( $page_id ) ) {
		return get_permalink( $page_id );
	}
	$page = get_page_by_path( sanitize_title( $key ), OBJECT, 'page' );
	if ( $page && 'publish' === $page->post_status ) {
		set_theme_mod( 'jnbcoffee_page_' . $key, $page->ID );
		return get_permalink( $page->ID );
	}
	return home_url( '/' . sanitize_title( $key ) . '/' );
}

function jnbcoffee_internal_link_map() {
	$links = array(
		'core' => array(
			array( 'label' => __( 'Home', 'jnbcoffee' ), 'url' => home_url( '/' ) ),
			array( 'label' => __( 'Menu', 'jnbcoffee' ), 'url' => jnbcoffee_page_url( 'menu' ) ),
			array( 'label' => __( 'Our Story', 'jnbcoffee' ), 'url' => jnbcoffee_page_url( 'story' ) ),
			array( 'label' => __( 'Events', 'jnbcoffee' ), 'url' => jnbcoffee_page_url( 'events' ) ),
			array( 'label' => __( 'Training', 'jnbcoffee' ), 'url' => jnbcoffee_page_url( 'training' ) ),
			array( 'label' => __( 'Franchise', 'jnbcoffee' ), 'url' => jnbcoffee_page_url( 'franchise' ) ),
			array( 'label' => __( 'Contact', 'jnbcoffee' ), 'url' => jnbcoffee_page_url( 'contact' ) ),
		),
		'guides' => array(),
	);
	$blog_page = get_option( 'page_for_posts' );
	$links['core'][] = array( 'label' => __( 'Coffee Guide', 'jnbcoffee' ), 'url' => $blog_page && 'publish' === get_post_status( $blog_page ) ? get_permalink( $blog_page ) : home_url( '/blog/' ) );
	$guide_posts = get_posts( array(
		'post_type'              => 'post',
		'post_status'            => 'publish',
		'posts_per_page'         => 8,
		'orderby'                => 'modified',
		'order'                  => 'DESC',
		'ignore_sticky_posts'    => true,
		'no_found_rows'          => true,
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
	) );
	foreach ( $guide_posts as $post ) {
		$links['guides'][] = array( 'label' => get_the_title( $post ), 'url' => get_permalink( $post ) );
	}
	return $links;
}

function jnbcoffee_render_internal_link_map( $context = 'footer' ) {
	return;
}

function jnbcoffee_page_aliases() {
	return array(
		'story'     => array( 'our-story', 'story' ),
		'menu'      => array( 'menu' ),
		'contact'   => array( 'contact' ),
		'events'    => array( 'events', 'event' ),
		'franchise' => array( 'franchise', 'franchising' ),
		'training'  => array( 'training', 'barista-training', 'coffee-training' ),
	);
}

function jnbcoffee_find_page_id_for_key( $key ) {
	$page_id = absint( jnbcoffee_setting( 'page_' . $key ) );
	if ( $page_id ) {
		return $page_id;
	}
	$aliases = jnbcoffee_page_aliases();
	if ( empty( $aliases[ $key ] ) ) {
		return 0;
	}
	foreach ( $aliases[ $key ] as $slug ) {
		$pages = get_posts( array( 'name' => $slug, 'post_type' => 'page', 'post_status' => 'publish', 'posts_per_page' => 1, 'fields' => 'ids' ) );
		if ( $pages ) {
			return (int) $pages[0];
		}
	}
	return 0;
}

function jnbcoffee_asset( $name ) {
	$path = get_template_directory() . '/images/' . ltrim( $name, '/' );
	if ( file_exists( $path ) ) {
		return get_template_directory_uri() . '/images/' . ltrim( $name, '/' );
	}
	$palette = array(
		'cake.jpg'   => array( '#d4a373', '#fefae0' ),
		'latte.jpg'  => array( '#c7a27b', '#f5ebe0' ),
		'hero.jpg'   => array( '#7a3a3a', '#d4a373' ),
		'events.jpg' => array( '#8c6b4a', '#f5ebe0' ),
	);
	$colors  = isset( $palette[ $name ] ) ? $palette[ $name ] : array( '#7a3a3a', '#d4a373' );
	$label   = ucfirst( str_replace( array( '.jpg', '.png', '.svg' ), '', $name ) );
	$svg     = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 500" preserveAspectRatio="xMidYMid meet"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="' . $colors[0] . '"/><stop offset="1" stop-color="' . $colors[1] . '"/></linearGradient></defs><rect width="800" height="500" fill="url(#g)"/><circle cx="400" cy="220" r="70" fill="#fff" opacity=".12"/><text x="400" y="340" text-anchor="middle" font-family="Arial,sans-serif" font-size="28" font-weight="700" fill="#fff" opacity=".9">J&amp;B Coffee</text><text x="400" y="375" text-anchor="middle" font-family="Arial,sans-serif" font-size="15" fill="#fff" opacity=".65">' . $label . '</text></svg>';
	return 'data:image/svg+xml;charset=utf-8,' . rawurlencode( $svg );
}

function jnbcoffee_nav_fallback( $args ) {
	$class    = ! empty( $args['menu_class'] ) ? $args['menu_class'] : 'menu';
	$order    = array( 'home', 'menu', 'franchise', 'training', 'contact' );
	$items    = array();
	$site_url = home_url( '/' );
	foreach ( $order as $key ) {
		$page_id = 'home' === $key ? 0 : jnbcoffee_find_page_id_for_key( $key );
		if ( 'home' === $key ) {
			$title = get_bloginfo( 'name' );
			$url   = $site_url;
		} elseif ( $page_id ) {
			$title = get_the_title( $page_id );
			$url   = get_permalink( $page_id );
		} else {
			$title = jnbcoffee_setting( 'brand_name', 'J&B Coffee' );
			$url   = $site_url;
			foreach ( jnbcoffee_page_aliases()[ $key ] as $slug ) {
				$alt = get_posts( array( 'name' => $slug, 'post_type' => 'page', 'post_status' => 'publish', 'posts_per_page' => 1 ) );
				if ( $alt ) {
					$title = get_the_title( $alt[0] );
					$url   = get_permalink( $alt[0] );
					break;
				}
			}
		}
		$home_id = 'home' === $key ? get_option( 'page_on_front' ) : 0;
		$items[] = sprintf( '<li class="page_item page-item-%d"><a href="%s">%s</a></li>', $home_id ? $home_id : $page_id, esc_url( $url ), esc_html( $title ) );
	}
	if ( $items ) {
		printf( '<ul class="%s">%s</ul>', esc_attr( $class ), implode( '', $items ) );
	}
}

function jnbcoffee_post_image( $post_id, $fallback, $size = 'jnb-card' ) {
	$img_meta = get_post_meta( $post_id, '_jnb_image', true );
	if ( $img_meta && filter_var( $img_meta, FILTER_VALIDATE_URL ) ) {
		return $img_meta;
	}
	$image = get_the_post_thumbnail_url( $post_id, $size );
	if ( $image ) {
		return $image;
	}
	$meta = get_post_meta( $post_id, '_jnb_fallback_image', true );
	if ( $meta ) {
		return filter_var( $meta, FILTER_VALIDATE_URL ) ? $meta : jnbcoffee_asset( $meta );
	}
	$custom_default = jnbcoffee_setting( 'default_fallback' );
	if ( $custom_default ) {
		return $custom_default;
	}
	return jnbcoffee_asset( $fallback );
}

function jnbcoffee_reading_time( $post_id = null ) {
	if ( ! $post_id ) { $post_id = get_the_ID(); }
	$content = get_post_field( 'post_content', $post_id );
	$words   = str_word_count( wp_strip_all_tags( $content ) );
	$minutes = max( 1, ceil( $words / 200 ) );
	return $minutes;
}

function jnbcoffee_customize_register( $wp_customize ) {
	$wp_customize->add_panel( 'jnbcoffee_panel', array( 'title' => __( 'J&B Coffee Settings', 'jnbcoffee' ), 'priority' => 25 ) );

	$sections = array(
		'brand'   => array( __( 'Brand, Colors & Typography', 'jnbcoffee' ), __( 'Edit your brand name, logo, and color scheme. Changes appear across the entire site instantly.', 'jnbcoffee' ) ),
		'hero'    => array( __( 'Hero Section', 'jnbcoffee' ), __( 'Edit the main headline, description, and background image on the homepage hero.', 'jnbcoffee' ) ),
		'contact' => array( __( 'Contact & Social', 'jnbcoffee' ), __( 'Phone, email, address, and social media links shown in the contact section and footer.', 'jnbcoffee' ) ),
		'email'   => array( __( 'Email & Form Routing', 'jnbcoffee' ), __( 'Configure where contact form submissions go and the Formspree endpoint.', 'jnbcoffee' ) ),
		'hours'   => array( __( 'Opening Hours', 'jnbcoffee' ), __( 'Set your business hours displayed on the contact section and used in Google search results.', 'jnbcoffee' ) ),
		'stats'   => array( __( 'Stats', 'jnbcoffee' ), __( 'Numbers shown in the stats bar on the homepage (e.g. years in business, menu items).', 'jnbcoffee' ) ),
		'footer'  => array( __( 'Footer CTA', 'jnbcoffee' ), __( 'The call-to-action text shown at the bottom of pages above the footer.', 'jnbcoffee' ) ),
		'pages'   => array( __( 'Page Links', 'jnbcoffee' ), __( 'Assign which WordPress pages are used for each template (Home, Story, Menu, etc.).', 'jnbcoffee' ) ),
		'slugs'   => array( __( 'URL Slugs', 'jnbcoffee' ), __( 'Change the URL structure for menu items, gallery, events, and other custom content.', 'jnbcoffee' ) ),
		'seo'     => array( __( 'Business Search Info', 'jnbcoffee' ), __( 'Structured data used by Google, Facebook, and search engines. Fill this out carefully for better local SEO.', 'jnbcoffee' ) ),
		'sections' => array( __( 'Section Headings', 'jnbcoffee' ), __( 'Edit the eyebrow labels, titles, and descriptions for each section on the homepage.', 'jnbcoffee' ) ),
		'training' => array( __( 'Training Page', 'jnbcoffee' ), __( 'Edit all course content, hero, and level data for the Training page. Update course names, descriptions, L1-L4 pricing, syllabi, and durations.', 'jnbcoffee' ) ),
		'whatyouget' => array( __( 'Franchise — What You Get', 'jnbcoffee' ), __( 'Edit the "What You Get" section cards on the Franchise page.', 'jnbcoffee' ) ),
		'events_content' => array( __( 'Events — Content', 'jnbcoffee' ), __( 'Edit the What We Host, Packages, and Booking sections on the Events page.', 'jnbcoffee' ) ),
	);

	foreach ( $sections as $id => $data ) {
		$wp_customize->add_section( 'jnbcoffee_' . $id, array( 'title' => $data[0], 'description' => $data[1], 'panel' => 'jnbcoffee_panel' ) );
	}

	$text_settings = array(
		'brand_name'       => array( 'Brand Name', 'brand', 'J&B Coffee Hetauda', 'text', 'The main business name shown in the site header, footer, and search engine results.' ),
		'primary_color'    => array( 'Primary Brand Color', 'brand', '#7A3A3A', 'color', 'Main brand color used for buttons, links, headings, and accents throughout the site.' ),
		'accent_color'     => array( 'Accent Color', 'brand', '#240202', 'color', 'Dark accent used for secondary text, hover states, and design depth.' ),
		'secondary_color'  => array( 'Secondary Color', 'brand', '#5E2525', 'color', 'Used for decorative elements, highlights, and special callouts.' ),
		'footer_color'     => array( 'Footer Background Color', 'brand', '#130813', 'color', 'Background color for the site footer at the bottom of every page.' ),
		'open_color'       => array( '"Open Now" Badge Color', 'brand', '#62d987', 'color', 'Color of the "Open Now" badge that shows during business hours.' ),
		'home_rating'      => array( 'Homepage Rating Number', 'brand', '4.9', 'text', 'The rating number shown on the homepage story section rating card.' ),
		'home_rating_label' => array( 'Homepage Rating Label', 'brand', 'Hetauda top-rated cafe | loved by 10,000+ guests', 'text', 'Small text below the rating number on the homepage story section.' ),
		'hero_eyebrow'     => array( 'Hero Eyebrow Text', 'hero', 'Welcome to J&B Coffee', 'text', 'Small label displayed above the main headline on the homepage hero section.' ),
		'hero_title'       => array( 'Hero Main Headline', 'hero', "Bold Flavors.\nWarm Connections.", 'textarea', 'Large headline text on the homepage hero. Press Enter for a line break.' ),
		'hero_short_desc'  => array( 'Hero Short Tagline (for AI / Speakable)', 'hero', "Hetauda's warm neighborhood coffee house blending Nepali hospitality with specialty coffee culture.", 'text', 'A concise one-line description of the business for AI search snippets and voice assistants.' ),
		'hero_text'        => array( 'Hero Description', 'hero', "Hetauda's warm neighborhood coffee house blending Nepali hospitality with specialty coffee culture.", 'textarea', 'Paragraph text below the headline on the homepage hero.' ),
		'phone'            => array( 'Phone Number', 'contact', '+977 984-5641441', 'text', 'Business phone number displayed in the contact section and schema markup.' ),
		'email'            => array( 'Email Address', 'contact', 'coffeeshop.htd@gmail.com', 'email', 'Business email for general inquiries, shown in contact section and schema.' ),
		'form_recipient'   => array( 'All Form Recipient Email', 'email', 'abhishekadhikari1254@gmail.com', 'email', 'Every contact, event booking, franchise, and training form submission is sent to this address.' ),
		'form_cc'          => array( 'CC Email (optional)', 'email', '', 'email', 'Send a copy of every form submission to this email address.' ),
		'form_bcc'         => array( 'BCC Email (optional)', 'email', '', 'email', 'Send a blind copy of every form submission to this email address.' ),
		'contact_subject'  => array( 'Contact Email Subject Prefix', 'email', 'J&B Coffee inquiry', 'text', 'Prefix added to the subject line of contact form emails sent via PHP mail.' ),
		'booking_subject'  => array( 'Booking Email Subject Prefix', 'email', 'J&B Coffee event booking', 'text', 'Prefix added to the subject line of event booking form emails sent via PHP mail.' ),
		'franchise_subject' => array( 'Franchise Email Subject Prefix', 'email', 'J&B Coffee franchise inquiry', 'text', 'Prefix added to the subject line of franchise inquiry emails sent via PHP mail.' ),
		'training_subject' => array( 'Training Email Subject Prefix', 'email', 'J&B Coffee training inquiry', 'text', 'Prefix added to the subject line of training inquiry emails sent via PHP mail.' ),
		'form_success'     => array( 'Form Success Message', 'email', 'Thank you! Your message has been sent. We will get back to you soon.', 'textarea', 'Message shown to visitors after they successfully submit the contact form.' ),
		'form_error'       => array( 'Form Error Message', 'email', 'Something went wrong. Please try again or email us directly.', 'textarea', 'Message shown to visitors if the form submission fails.' ),
		'address'          => array( 'Business Address', 'contact', 'Hetauda, Makwanpur, Nepal', 'textarea', 'Full business address shown in the contact section and used in schema.org markup for Google Maps.' ),
		'instagram'        => array( 'Instagram Profile URL', 'contact', 'https://www.instagram.com/jnbcoffee/', 'url', 'Full URL to your Instagram profile. Used in the contact section and schema social links.' ),
		'facebook'         => array( 'Facebook Page URL', 'contact', 'https://www.facebook.com/jnbcoffee/', 'url', 'Full URL to your Facebook page. Used in the contact section and schema social links.' ),
		'hours_weekdays'   => array( 'Weekday Business Hours', 'hours', 'Every day: 7:00 AM - 8:00 PM', 'text', 'Opening hours for Monday through Friday. Displayed in the contact section.' ),
		'hours_saturday'   => array( 'Saturday Hours', 'hours', 'Saturday: 8:00 AM - 9:00 PM', 'text', 'Opening hours for Saturday. Displayed in the contact section.' ),
		'hours_sunday'     => array( 'Sunday Hours', 'hours', 'Sunday: 8:00 AM - 8:00 PM', 'text', 'Opening hours for Sunday. Displayed in the contact section.' ),
		'footer_title'     => array( 'Footer CTA Title', 'footer', 'Ready for your next favorite cup?', 'text', 'Heading text in the footer call-to-action section encouraging visitors to visit or book.' ),
		'footer_text'      => array( 'Footer CTA Description', 'footer', 'Walk in any time or book ahead for your gathering.', 'text', 'Description text below the footer CTA title.' ),
		'global_seo_title' => array( 'Default SEO Title', 'seo', 'J&B Coffee - Best Coffee Shop and Cafe in Hetauda', 'text', 'Used as the page title on the front page. For all other pages, appended after the page title: "Page Name | Default SEO Title".' ),
		'global_seo_title_suffix' => array( 'SEO Title Suffix', 'seo', 'Hetauda', 'text', 'Text appended to SEO titles, e.g. "Page Name - Site Name - Hetauda".' ),
		'global_seo_description' => array( 'Default SEO Description', 'seo', "J&B Coffee is a warm coffee shop and cafe in Hetauda for espresso, cold coffee, cakes, breakfast, brunch, events, and friendly gatherings.", 'textarea', 'Fallback meta description used in search results when no per-page description is set.' ),
		'seo_keywords'     => array( 'Local Search Keywords', 'seo', 'coffee shop in Hetauda, cafe in Hetauda, best coffee Hetauda, cold coffee Hetauda, birthday cafe Hetauda, breakfast cafe Hetauda, coffee and cake Hetauda, J&B Coffee Hetauda', 'textarea', 'Comma-separated list of keywords describing your business for local SEO.' ),
		'schema_price_range' => array( 'Price Range Indicator', 'seo', 'NPR 150 - NPR 750', 'text', 'Price range shown in Google search results. Examples: "$", "$$", "NPR 150 - NPR 750".' ),
		'schema_street'    => array( 'Street Address', 'seo', 'Hetauda, Makwanpur', 'text', 'Street address for schema.org structured data. Used by Google Knowledge Panel.' ),
		'schema_city'      => array( 'City', 'seo', 'Hetauda', 'text', 'City name for schema.org structured data.' ),
		'schema_region'    => array( 'Region / State', 'seo', 'Bagmati Province', 'text', 'Region or state for schema.org structured data.' ),
		'schema_postcode'  => array( 'Postal Code', 'seo', '44107', 'text', 'Postal / ZIP code for schema.org structured data.' ),
		'schema_country'   => array( 'Country Code', 'seo', 'NP', 'text', 'Two-letter ISO country code for schema.org structured data. Examples: NP, US, UK.' ),
		'schema_latitude'  => array( 'Latitude Coordinate', 'seo', '27.4284', 'text', 'Latitude for Google Maps pin. Find yours at google.com/maps, right-click on your location.' ),
		'schema_longitude' => array( 'Longitude Coordinate', 'seo', '85.0322', 'text', 'Longitude for Google Maps pin. Find yours at google.com/maps, right-click on your location.' ),
		'schema_serves'       => array( 'Cuisine / Products Served', 'seo', 'Coffee, Cold Coffee, Bakery, Cakes, Breakfast, Brunch, Snacks', 'textarea', 'Comma-separated list of food and drink categories for schema.org. Shown in Google search.' ),
	'schema_weekday_open' => array( 'Weekday Opening Hour', 'seo', '07:00', 'text', 'Opening time for weekdays in schema.org markup (24h format). Example: 07:00' ),
	'schema_weekday_close' => array( 'Weekday Closing Hour', 'seo', '20:00', 'text', 'Closing time for weekdays in schema.org markup.' ),
	'schema_saturday_open' => array( 'Saturday Opening Hour', 'seo', '08:00', 'text', 'Opening time for Saturday.' ),
	'schema_saturday_close' => array( 'Saturday Closing Hour', 'seo', '21:00', 'text', 'Closing time for Saturday.' ),
	'schema_sunday_open'  => array( 'Sunday Opening Hour', 'seo', '08:00', 'text', 'Opening time for Sunday.' ),
	'schema_sunday_close' => array( 'Sunday Closing Hour', 'seo', '20:00', 'text', 'Closing time for Sunday.' ),
		'menu_section_eyebrow' => array( 'Menu Section Eyebrow', 'sections', 'Best Coffee in Hetauda', 'text', 'Small label above the menu section heading on the homepage.' ),
		'menu_section_title' => array( 'Menu Section Title', 'sections', 'Specialty coffee, cakes & bites in Hetauda', 'text', 'Main heading for the menu section on the homepage.' ),
		'menu_section_text' => array( 'Menu Section Description', 'sections', 'Specialty coffee beans, house-made cakes, pastries, and savory bites | J&B Coffee serves Hetauda best menu.', 'textarea', 'Paragraph text below the menu section heading.' ),
		'ambiance_section_eyebrow' => array( 'Ambiance Section Eyebrow', 'sections', 'The Space', 'text', 'Small label above the ambiance section heading.' ),
		'ambiance_section_title' => array( 'Ambiance Section Title', 'sections', "A cafe you'll want to live in.", 'text', 'Main heading for the ambiance section.' ),
		'ambiance_section_text' => array( 'Ambiance Section Description', 'sections', 'Towering murals, warm pendant lights, handwoven textiles, cozy alcoves, communal tables, and the smell of freshly ground coffee.', 'textarea', 'Paragraph text below the ambiance section heading.' ),

		'contact_section_eyebrow' => array( 'Contact Section Eyebrow', 'sections', 'Find Us', 'text', 'Small label above the contact section heading.' ),
		'contact_section_title' => array( 'Contact Section Title', 'sections', 'Come visit us', 'text', 'Main heading for the contact section.' ),
		'contact_heading_location' => array( 'Contact Card: Location Heading', 'sections', 'Our Location', 'text', 'Heading for the location card in the contact section.' ),
		'contact_heading_hours' => array( 'Contact Card: Hours Heading', 'sections', 'Opening Hours', 'text', 'Heading for the opening hours card in the contact section.' ),
		'contact_heading_touch' => array( 'Contact Card: Get in Touch Heading', 'sections', 'Get in Touch', 'text', 'Heading for the get in touch card in the contact section.' ),
		'team_section_eyebrow' => array( 'Team Section Eyebrow', 'sections', 'Our Team', 'text', 'Small label above the team section heading.' ),
		'team_section_title' => array( 'Team Section Title', 'sections', 'Meet the faces behind J&B Coffee Hetauda', 'text', 'Main heading for the team section on the homepage.' ),
		'team_section_text' => array( 'Team Section Description', 'sections', 'The people who make every cup special at Hetauda favorite coffee shop.', 'textarea', 'Paragraph text below the team section heading.' ),
		'twitter_handle'    => array( 'Twitter/X Username', 'contact', '@jnbcoffee', 'text', 'Your Twitter/X username (with @) used in Twitter Card meta tags. Example: @jnbcoffee' ),
		'story_section_eyebrow' => array( 'Story Section Eyebrow (homepage)', 'sections', 'Our Story', 'text', 'Small label above the Our Story section on the homepage.' ),
		'story_section_title' => array( 'Story Section Title (homepage)', 'sections', 'Best coffee shop in Hetauda | where every cup tells a story', 'text', 'Main heading for the Our Story section on the homepage.' ),
		'story_section_text' => array( 'Story Section Description (homepage)', 'sections', "J&B Coffee in Hetauda was born from a simple belief: the best moments in life happen over a great cup. We blend Nepal's rich hospitality with modern specialty coffee.", 'textarea', 'Paragraph text for the Our Story section on the homepage.' ),
		'story_image_alt' => array( 'Story Section Image Alt Text', 'sections', 'Inside J&B Coffee', 'text', 'Alt text for the story image on the homepage.' ),
		'story_hero_eyebrow' => array( 'Story Page Hero Eyebrow', 'sections', 'Our Story', 'text', 'Small label above the hero on the Story page.' ),
		'story_hero_subtitle' => array( 'Story Page Hero Subtitle', 'sections', 'How J&B Coffee became Hetauda favorite coffee shop | a story of Nepali warmth and specialty coffee.', 'textarea', 'Subtitle text in the Story page hero.' ),
		'story_hero_alt' => array( 'Story Page Hero Alt Text', 'sections', 'Inside J&B Coffee in Hetauda | warm lighting and cozy seating', 'text', 'Alt text for the hero image on the Story page.' ),
		'story_timeline_eyebrow' => array( 'Timeline Section Eyebrow', 'sections', 'Our Journey', 'text', 'Small label above the timeline section.' ),
		'story_timeline_title' => array( 'Timeline Section Title', 'sections', 'The story behind the brew', 'text', 'Main heading for the timeline section.' ),
		'story_timeline_year_1' => array( 'Timeline Item 1 — Year', 'sections', '2019', 'text', 'Year for the first timeline entry.' ),
		'story_timeline_heading_1' => array( 'Timeline Item 1 — Heading', 'sections', 'The Beginning', 'text', 'Heading for the first timeline entry.' ),
		'story_timeline_text_1' => array( 'Timeline Item 1 — Text', 'sections', 'Jagdish Bidari turned a passion for great coffee into a specialty coffee destination in Hetauda. Word spread faster than he could brew.', 'textarea', 'Text for the first timeline entry.' ),
		'story_timeline_year_2' => array( 'Timeline Item 2 — Year', 'sections', '2020', 'text', 'Year for the second timeline entry.' ),
		'story_timeline_heading_2' => array( 'Timeline Item 2 — Heading', 'sections', 'Roots and Murals', 'text', 'Heading for the second timeline entry.' ),
		'story_timeline_text_2' => array( 'Timeline Item 2 — Text', 'sections', "Local artists transformed the walls into a celebration of Nepali culture. The murals became iconic — a reason people walked in even before trying the coffee.", 'textarea', 'Text for the second timeline entry.' ),
		'story_timeline_year_3' => array( 'Timeline Item 3 — Year', 'sections', '2024', 'text', 'Year for the third timeline entry.' ),
		'story_timeline_heading_3' => array( 'Timeline Item 3 — Heading', 'sections', 'Today', 'text', 'Heading for the third timeline entry.' ),
		'story_timeline_text_3' => array( 'Timeline Item 3 — Text', 'sections', "With 10,000+ happy guests and counting, J&B Coffee is still growing — but it still feels like the neighborhood's best-kept secret.", 'textarea', 'Text for the third timeline entry.' ),
		'ambiance_img_1_alt' => array( 'Ambiance Image 1 Alt Text', 'sections', 'J&B Coffee interior with warm lighting and murals', 'text', 'Alt text for the first ambiance photo.' ),
		'ambiance_img_2_alt' => array( 'Ambiance Image 2 Alt Text', 'sections', 'Latte art at J&B Coffee in Hetauda', 'text', 'Alt text for the second ambiance photo.' ),
		'ambiance_img_3_alt' => array( 'Ambiance Image 3 Alt Text', 'sections', 'Fresh cakes and pastries at J&B Coffee', 'text', 'Alt text for the third ambiance photo.' ),
		'ambiance_img_4_alt' => array( 'Ambiance Image 4 Alt Text', 'sections', 'Event celebration setup at J&B Coffee', 'text', 'Alt text for the fourth ambiance photo.' ),
		'reviews_section_eyebrow' => array( 'Reviews Section Eyebrow', 'sections', 'Community', 'text', 'Small label above the reviews section on the homepage.' ),
		'reviews_section_title' => array( 'Reviews Section Title', 'sections', 'Best coffee shop in Hetauda | what guests say about J&B Coffee', 'text', 'Main heading for the guest reviews section.' ),
		'faq_section_eyebrow' => array( 'FAQ Section Eyebrow', 'sections', 'FAQ', 'text', 'Small label above the FAQ section on the homepage.' ),
		'faq_section_title' => array( 'FAQ Section Title', 'sections', 'Everything about J&B Coffee Hetauda | menu, events, workspace & more', 'text', 'Main heading for the frequently asked questions section.' ),
		'faq_section_text' => array( 'FAQ Section Description', 'sections', 'Find answers about Hetauda best specialty coffee shop: private dining, birthday parties, co-working space, cakes, opening hours, and booking your next event.', 'textarea', 'Paragraph text below the FAQ section heading.' ),
		'gallery_section_eyebrow' => array( 'Gallery Section Eyebrow', 'sections', 'Gallery', 'text', 'Small label above the gallery section on the homepage.' ),
		'gallery_section_title' => array( 'Gallery Section Title', 'sections', 'J&B Coffee Hetauda | cafe, drinks & vibes in pictures', 'text', 'Main heading for the photo gallery section.' ),
		'gallery_section_text' => array( 'Gallery Section Description', 'sections', 'A visual tour of Hetauda best specialty coffee shop: our drinks, homemade cakes, cozy ambiance, events, and the community that makes J&B Coffee special.', 'textarea', 'Paragraph text below the gallery section heading.' ),
		'gallery_empty_text' => array( 'Gallery Empty Message', 'sections', 'No gallery images yet. Check back soon!', 'text', 'Message shown when no gallery images are added.' ),
		'blogs_section_eyebrow' => array( 'Blogs Section Eyebrow', 'sections', 'Hetauda Coffee Guide', 'text', 'Small label above the blogs section on the homepage.' ),
		'blogs_section_title' => array( 'Blogs Section Title', 'sections', 'Cafe tips, local guides & best coffee in Hetauda, Nepal', 'text', 'Main heading for the blog posts section.' ),
		'blogs_section_text' => array( 'Blogs Section Description', 'sections', 'Articles about the best cafes in Hetauda, specialty coffee, brunch spots, homemade cakes, and events near Makwanpur | written for coffee lovers and local explorers.', 'textarea', 'Paragraph text below the blogs section heading.' ),
		'footer_explore_heading' => array( 'Footer Column: Explore Heading', 'sections', 'Explore', 'text', 'Heading for the footer navigation column.' ),
		'footer_contact_heading' => array( 'Footer Column: Contact Heading', 'sections', 'Contact', 'text', 'Heading for the footer contact information column.' ),
		'footer_hours_heading' => array( 'Footer Column: Hours Heading', 'sections', 'Opening Hours', 'text', 'Heading for the footer opening hours column.' ),
		'footer_instagram_label' => array( 'Footer Instagram Link Label', 'contact', 'Instagram', 'text', 'Text label shown next to the Instagram icon in the footer.' ),
		'footer_facebook_label' => array( 'Footer Facebook Link Label', 'contact', 'Facebook', 'text', 'Text label shown next to the Facebook icon in the footer.' ),
		'ambiance_feature_1' => array( 'Ambiance Feature #1', 'sections', 'Free WiFi for remote work in Hetauda', 'text', 'First feature pill text in the Ambiance section on the homepage.' ),
		'ambiance_feature_2' => array( 'Ambiance Feature #2', 'sections', 'Power outlets for studying & co-working', 'text', 'Second feature pill text in the Ambiance section.' ),
		'ambiance_feature_3' => array( 'Ambiance Feature #3', 'sections', 'Cozy private corners & event space in Hetauda', 'text', 'Third feature pill text in the Ambiance section.' ),
		'seo_tagline' => array( 'SEO Tagline (used in all page titles)', 'seo', 'Best Coffee Shop and Cafe in Hetauda, Nepal', 'text', 'The main descriptor appended to every page title. Example: "Our Story | J&B Coffee Hetauda | Best Coffee Shop and Cafe in Hetauda, Nepal".' ),
		'seo_location' => array( 'SEO Location (used in descriptions)', 'seo', 'Hetauda, Nepal', 'text', 'Location name used in meta descriptions and schema markup. Example: "in Hetauda, Nepal" or "near Makwanpur".' ),
		'google_verification' => array( 'Google Site Verification Code', 'seo', '', 'text', 'Google Search Console verification meta content. Go to Search Console → Add property → HTML tag → copy the content="..." value.' ),
		'bing_verification' => array( 'Bing Site Verification Code', 'seo', '', 'text', 'Bing Webmaster Tools verification code. Go to Bing Webmaster Tools → Add site → Copy the content="..." value from meta tag.' ),
		'training_hero_eyebrow' => array( 'Training Hero Eyebrow', 'training', 'Learn With Us', 'text', 'Small label above the main heading on the Training page hero section.' ),
		'training_hero_subtitle' => array( 'Training Hero Subtitle', 'training', 'Professional training programs in hospitality, culinary arts, and barista skills. Start your journey in Hetauda, Nepal.', 'textarea', 'Text below the page title on the Training page hero.' ),
		'training_section_title' => array( 'Courses Section Title', 'training', 'Choose your path in hospitality.', 'text', 'Main heading for the "Our Courses" section on the Training page.' ),
		'training_durations_title' => array( 'Durations Section Title', 'training', 'Program Durations', 'text', 'Main heading for the "Program Durations" section.' ),
		'training_durations_subtitle' => array( 'Durations Section Subtitle', 'training', 'Flexible training that fits your schedule.', 'text', 'Subtitle text below the durations section heading.' ),
		'franchise_section_eyebrow' => array( 'Why J&B Coffee Eyebrow', 'franchise', 'Why J&B Coffee', 'text', 'Small label above the "Why J&B Coffee" section heading.' ),
		'franchise_section_title' => array( 'Why J&B Coffee Title', 'franchise', 'Why Invest in a Specialty Coffee Franchise?', 'text', 'Main heading for the "Why J&B Coffee" section.' ),
		'franchise_metric_1_label' => array( 'Metric 1 — Value', 'franchise', '3', 'text', 'First metric number value.' ),
		'franchise_metric_1_text' => array( 'Metric 1 — Label', 'franchise', 'Cafes in Hetauda', 'text', 'First metric label text.' ),
		'franchise_metric_2_label' => array( 'Metric 2 — Value', 'franchise', '2', 'text', 'Second metric number value.' ),
		'franchise_metric_2_text' => array( 'Metric 2 — Label', 'franchise', 'Training Centers', 'text', 'Second metric label text.' ),
		'franchise_metric_3_label' => array( 'Metric 3 — Value', 'franchise', '5+', 'text', 'Third metric number value.' ),
		'franchise_metric_3_text' => array( 'Metric 3 — Label', 'franchise', 'Years Brewing', 'text', 'Third metric label text.' ),
		'franchise_metric_4_label' => array( 'Metric 4 — Value', 'franchise', '10K+', 'text', 'Fourth metric number value.' ),
		'franchise_metric_4_text' => array( 'Metric 4 — Label', 'franchise', 'Happy Guests', 'text', 'Fourth metric label text.' ),
		'franchise_feature_1_title' => array( 'Feature 1 — Title', 'franchise', 'Proven Concept', 'text', 'First feature card title.' ),
		'franchise_feature_1_text' => array( 'Feature 1 — Description', 'franchise', 'Years of experience running a thriving specialty coffee shop in Hetauda with a loyal customer base and a strong brand reputation.', 'textarea', 'First feature card description.' ),
		'franchise_feature_2_title' => array( 'Feature 2 — Title', 'franchise', 'Full Support', 'text', 'Second feature card title.' ),
		'franchise_feature_2_text' => array( 'Feature 2 — Description', 'franchise', 'From site selection and setup to training, marketing, and ongoing operational guidance — we stand with you at every step.', 'textarea', 'Second feature card description.' ),
		'franchise_feature_3_title' => array( 'Feature 3 — Title', 'franchise', 'Quality Standards', 'text', 'Third feature card title.' ),
		'franchise_feature_3_text' => array( 'Feature 3 — Description', 'franchise', 'Access to our curated menu, trusted supplier network, signature recipes, and the same warm hospitality that defines J&B Coffee.', 'textarea', 'Third feature card description.' ),

		'whatyouget_eyebrow' => array( 'What You Get Eyebrow', 'whatyouget', 'What You Get', 'text', 'Small label above the "What You Get" section heading.' ),
		'whatyouget_title' => array( 'What You Get Title', 'whatyouget', 'Franchise Opportunities in Kathmandu, Pokhara & Bharatpur', 'text', 'Main heading for the "What You Get" section.' ),

		'event_eyebrow' => array( 'What We Host — Eyebrow', 'events_content', 'What We Host', 'text', 'Small label above the event types section.' ),
		'event_section_title' => array( 'What We Host — Section Title', 'events_content', 'Every occasion, done beautifully.', 'text', 'Main heading for the event types section.' ),
		'event_type_1_heading' => array( 'Event Type 1 — Heading', 'events_content', 'Birthday Celebrations', 'text', 'First event type card heading.' ),
		'event_type_1_capacity' => array( 'Event Type 1 — Capacity', 'events_content', 'Up to 35 guests', 'text', 'Capacity label for first event type.' ),
		'event_type_1_text' => array( 'Event Type 1 — Description', 'events_content', 'Make someone day truly special. We will set up the space, sort the cake, and make sure the coffee is flowing. You just show up and celebrate.', 'textarea', 'Description for first event type.' ),
		'event_type_1_items' => array( 'Event Type 1 — Features (one per line)', 'events_content', "Private setup\nCustom cake coordination\nDedicated service team\nDecorations available", 'textarea', 'Feature list items for first event type.' ),
		'event_type_2_heading' => array( 'Event Type 2 — Heading', 'events_content', 'Anniversaries & Date Nights', 'text', 'Second event type card heading.' ),
		'event_type_2_capacity' => array( 'Event Type 2 — Capacity', 'events_content', '2-10 guests', 'text', 'Capacity label for second event type.' ),
		'event_type_2_text' => array( 'Event Type 2 — Description', 'events_content', 'An intimate, candlelit setting for two (or more). Let us curate a special menu pairing and set the mood for a memorable evening.', 'textarea', 'Description for second event type.' ),
		'event_type_2_items' => array( 'Event Type 2 — Features (one per line)', 'events_content', "Reserved seating\nSet menu available\nChampagne on arrival\nFloral arrangement", 'textarea', 'Feature list items for second event type.' ),
		'event_type_3_heading' => array( 'Event Type 3 — Heading', 'events_content', 'Corporate Brunches', 'text', 'Third event type card heading.' ),
		'event_type_3_capacity' => array( 'Event Type 3 — Capacity', 'events_content', '10-45 guests', 'text', 'Capacity label for third event type.' ),
		'event_type_3_text' => array( 'Event Type 3 — Description', 'events_content', 'Start your workday the right way a great team brunch with great coffee. We handle the logistics, you handle the conversation.', 'textarea', 'Description for third event type.' ),
		'event_type_3_items' => array( 'Event Type 3 — Features (one per line)', 'events_content', "A/V setup available\nCustom menu planning\nBatch brewing available\nInvoice & receipts", 'textarea', 'Feature list items for third event type.' ),
		'event_type_4_heading' => array( 'Event Type 4 — Heading', 'events_content', 'Baby Showers', 'text', 'Fourth event type card heading.' ),
		'event_type_4_capacity' => array( 'Event Type 4 — Capacity', 'events_content', 'Up to 30 guests', 'text', 'Capacity label for fourth event type.' ),
		'event_type_4_text' => array( 'Event Type 4 — Description', 'events_content', 'Warm, beautiful, and stress-free. Our team will help you plan a lovely gathering for the guest of honor.', 'textarea', 'Description for fourth event type.' ),
		'event_type_4_items' => array( 'Event Type 4 — Features (one per line)', 'events_content', "Custom decor theme\nCustom cake coordination\nCanapes & finger food\nPhoto spots setup", 'textarea', 'Feature list items for fourth event type.' ),
		'event_type_5_heading' => array( 'Event Type 5 — Heading', 'events_content', 'Reunions & Gatherings', 'text', 'Fifth event type card heading.' ),
		'event_type_5_capacity' => array( 'Event Type 5 — Capacity', 'events_content', '10-45 guests', 'text', 'Capacity label for fifth event type.' ),
		'event_type_5_text' => array( 'Event Type 5 — Description', 'events_content', 'Long-overdue catch-ups deserve a great setting. Book our space for your group and let the conversation flow freely.', 'textarea', 'Description for fifth event type.' ),
		'event_type_5_items' => array( 'Event Type 5 — Features (one per line)', 'events_content', "Flexible layout\nFamily-style dining\nDietary requirements met\nKids-friendly options", 'textarea', 'Feature list items for fifth event type.' ),

		'package_eyebrow' => array( 'Packages — Eyebrow', 'events_content', 'Packages', 'text', 'Small label above the packages section heading.' ),
		'package_section_title' => array( 'Packages — Section Title', 'events_content', 'Pick your experience.', 'text', 'Main heading for the packages section.' ),
		'package_1_badge' => array( 'Package 1 — Badge', 'events_content', '', 'text', 'Badge label for first package (leave empty to hide).' ),
		'package_1_heading' => array( 'Package 1 — Heading', 'events_content', 'Coffee & Cake', 'text', 'First package card heading.' ),
		'package_1_price' => array( 'Package 1 — Price', 'events_content', 'Rs. 1,500 / person', 'text', 'Price label for first package.' ),
		'package_1_min' => array( 'Package 1 — Minimum Guests', 'events_content', 'Minimum 10 guests', 'text', 'Minimum guest requirement text.' ),
		'package_1_items' => array( 'Package 1 — Features (one per line)', 'events_content', "2 hours venue use\nUnlimited coffee & tea\nCake slice per person\nStandard setup", 'textarea', 'Feature list items for first package.' ),
		'package_2_badge' => array( 'Package 2 — Badge', 'events_content', 'Most Popular', 'text', 'Badge label for second package (leave empty to hide).' ),
		'package_2_heading' => array( 'Package 2 — Heading', 'events_content', 'Full Celebration', 'text', 'Second package card heading.' ),
		'package_2_price' => array( 'Package 2 — Price', 'events_content', 'Rs. 2,800 / person', 'text', 'Price label for second package.' ),
		'package_2_min' => array( 'Package 2 — Minimum Guests', 'events_content', 'Minimum 10 guests', 'text', 'Minimum guest requirement text.' ),
		'package_2_items' => array( 'Package 2 — Features (one per line)', 'events_content', "3 hours venue use\nFull brunch / lunch menu\nSpecialty coffee bar\nCustom cake coordination\nDecorations & florals\nDedicated event host", 'textarea', 'Feature list items for second package.' ),
		'package_3_badge' => array( 'Package 3 — Badge', 'events_content', '', 'text', 'Badge label for third package (leave empty to hide).' ),
		'package_3_heading' => array( 'Package 3 — Heading', 'events_content', 'Private Dining', 'text', 'Third package card heading.' ),
		'package_3_price' => array( 'Package 3 — Price', 'events_content', 'Custom Quote', 'text', 'Price label for third package.' ),
		'package_3_min' => array( 'Package 3 — Minimum Guests', 'events_content', 'Up to 20 guests', 'text', 'Minimum guest requirement text.' ),
		'package_3_items' => array( 'Package 3 — Features (one per line)', 'events_content', "4 hours exclusive use\nMulti-course curated menu\nPremium drinks package\nFull custom decor\nPhotography setup\nWhite-glove service", 'textarea', 'Feature list items for third package.' ),

		'booking_eyebrow' => array( 'Book an Event — Eyebrow', 'events_content', 'Reserve Your Date', 'text', 'Small label above the booking section heading.' ),
		'booking_section_title' => array( 'Book an Event — Section Title', 'events_content', 'Book an Event', 'text', 'Main heading for the event booking form section.' ),

		'event_page_subtitle' => array( 'Events Page Hero Subtitle', 'events_content', 'Birthdays, private dining, corporate brunches, and warm gatherings hosted with J&B Coffee hospitality.', 'textarea', 'Subtitle text shown in the Events page hero.' ),
		'event_hero_alt' => array( 'Events Hero Image Alt Text', 'events_content', 'Celebration setup at J&B Coffee in Hetauda', 'text', 'Alt text for the Events page hero image.' ),
		'event_section_text' => array( 'What We Host Section Description', 'events_content', 'Choose the gathering style that fits your moment. We help with setup, coffee, cakes, food, and service details.', 'textarea', 'Paragraph below the event types section heading.' ),
		'booking_section_text' => array( 'Book an Event Section Description', 'events_content', 'Send your preferred date and guest count. We will confirm availability and suggest the best package for your celebration.', 'textarea', 'Paragraph beside the event booking form.' ),
		'promo_banner_text' => array( 'Promo Banner Text (Training)', 'training', 'Get 10% instant bonus on joining J&B Coffee Training Bar', 'text', 'Text shown in the promo banner on the Training page.' ),

		'story_section_text_2' => array( 'Story Section Second Paragraph (homepage)', 'sections', 'Every corner features local art, every brew reflects our passion for quality, and every visit feels like home. Come experience the best coffee in Hetauda at J&B Coffee.', 'textarea', 'Second paragraph below the main story description on the homepage.' ),
	);


	$text_settings['training_durations_data'] = array(
		'Program Durations (JSON)', 'training',
		'{"l1":{"name":"2 Weeks Basic","desc":"Perfect introduction to the fundamentals. For beginners exploring a new skill.","items":"Foundation techniques|Basic theory & practice|Certificate of completion"},"l2":{"name":"1 Month Intermediate","desc":"Deeper dive with hands-on practice. Build real confidence in your chosen field.","items":"Advanced techniques|Hands-on lab sessions|Mid-level certification"},"l3":{"name":"45 Days Advance","desc":"Real-world scenarios and advanced skills. Prepare for professional roles.","items":"Professional workflow|Kitchen/service management|Advanced certification"},"l4":{"name":"3 Months Master","desc":"Full mastery of your field. Job-ready with portfolio and expert-level certification.","items":"Expert-level mastery|Portfolio & job prep|Master certification"}}',
		'textarea',
		'JSON for the Program Durations cards. Format: {"l1":{"name":"...","desc":"...","items":"item1|item2|item3"},"l2":{...},"l3":{...},"l4":{...}}',
	);
	$text_settings['whatyouget_cards_data'] = array(
		'What You Get Cards (JSON)', 'whatyouget',
		'[{"heading":"Brand & Identity","text":"Full rights to the J&B Coffee name, logo, color palette, interior design guidelines, and branded collateral."},{"heading":"Menu & Recipes","text":"Complete access to our signature drink recipes, food menu, seasonal specials, and supplier pricing."},{"heading":"Training Program","text":"Hands-on training for you and your team in coffee preparation, customer service, operations, and quality control."},{"heading":"Marketing Support","text":"Social media templates, local advertising guidelines, grand opening playbook, and ongoing promotional materials."}]',
		'textarea',
		'JSON array of What You Get cards. Format: [{"heading":"Card Title","text":"Card description"},{"heading":"Title","text":"Description"}]. Add or remove objects to add/remove cards.',
	);

	foreach ( $text_settings as $id => $data ) {
		$sanitize = 'sanitize_text_field';
		if ( 'url' === $data[3] ) {
			$sanitize = 'esc_url_raw';
		} elseif ( 'email' === $data[3] ) {
			$sanitize = 'sanitize_email';
		} elseif ( 'textarea' === $data[3] ) {
			$sanitize = 'sanitize_textarea_field';
		} elseif ( 'color' === $data[3] ) {
			$sanitize = 'sanitize_hex_color';
		}
		$wp_customize->add_setting(
			'jnbcoffee_' . $id,
			array(
				'default'           => $data[2],
				'sanitize_callback' => $sanitize,
			)
		);
		$args = array(
			'label'       => $data[0],
			'section'     => 'jnbcoffee_' . $data[1],
		);
		if ( ! empty( $data[4] ) ) {
			$args['description'] = $data[4];
		}
		if ( 'color' === $data[3] ) {
			$wp_customize->add_control(
				new WP_Customize_Color_Control( $wp_customize, 'jnbcoffee_' . $id, $args )
			);
		} else {
			$args['type'] = $data[3];
			$wp_customize->add_control( 'jnbcoffee_' . $id, $args );
		}
	}

	$wp_customize->add_setting( 'jnbcoffee_hero_image', array( 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'jnbcoffee_hero_image',
			array(
				'label'       => __( 'Hero Background Image', 'jnbcoffee' ),
				'description' => __( 'Upload or select the homepage hero background image. Recommended size: 1408x768 px or wider.', 'jnbcoffee' ),
				'section'     => 'jnbcoffee_hero',
			)
		)
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		$stat_descriptions = array(
			__( 'First statistic number shown in the stats bar. Example: 5+', 'jnbcoffee' ),
			__( 'Second statistic number. Example: 40+', 'jnbcoffee' ),
			__( 'Third statistic number. Example: 10K+', 'jnbcoffee' ),
			__( 'Fourth statistic number. Example: 100%', 'jnbcoffee' ),
		);
		$wp_customize->add_setting( "jnbcoffee_stat_{$i}_number", array( 'default' => array( '5+', '40+', '10K+', '100%' )[ $i - 1 ], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_setting( "jnbcoffee_stat_{$i}_label", array( 'default' => array( 'Years Brewing', 'Menu Items', 'Happy Guests', 'Local Love' )[ $i - 1 ], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( "jnbcoffee_stat_{$i}_number", array( 'label' => sprintf( __( 'Stat %d Number', 'jnbcoffee' ), $i ), 'description' => $stat_descriptions[ $i - 1 ], 'section' => 'jnbcoffee_stats', 'type' => 'text' ) );
		$wp_customize->add_control( "jnbcoffee_stat_{$i}_label", array( 'label' => sprintf( __( 'Stat %d Label', 'jnbcoffee' ), $i ), 'description' => sprintf( __( 'Label shown below Stat %d number.', 'jnbcoffee' ), $i ), 'section' => 'jnbcoffee_stats', 'type' => 'text' ) );
	}

	$page_descriptions = array(
		'home'    => __( 'Select the page used as the homepage. Must have the "Home" template assigned.', 'jnbcoffee' ),
		'story'   => __( 'Select the "Our Story" page with the "J&B Story" template.', 'jnbcoffee' ),
		'menu'    => __( 'Select the menu page with the "J&B Menu" template.', 'jnbcoffee' ),
		'events'  => __( 'Select the events page with the "Events" template.', 'jnbcoffee' ),
		'franchise' => __( 'Select the franchise page with the "J&B Franchise" template.', 'jnbcoffee' ),
		'training'  => __( 'Select the training page with the "J&B Training" template.', 'jnbcoffee' ),
		'contact' => __( 'Select the contact page with the "J&B Contact" template.', 'jnbcoffee' ),
	);
	foreach ( array( 'home', 'story', 'menu', 'events', 'franchise', 'training', 'contact' ) as $page ) {
		$wp_customize->add_setting( 'jnbcoffee_page_' . $page, array( 'sanitize_callback' => 'absint' ) );
		$wp_customize->add_control( 'jnbcoffee_page_' . $page, array( 'label' => ucwords( $page ) . ' Page', 'description' => $page_descriptions[ $page ], 'section' => 'jnbcoffee_pages', 'type' => 'dropdown-pages' ) );
	}

	$wp_customize->add_setting( 'jnbcoffee_form_enabled', array( 'default' => 1, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( 'jnbcoffee_form_enabled', array( 'label' => __( 'Enable Contact & Booking Forms', 'jnbcoffee' ), 'description' => __( 'Uncheck to disable all forms and show a custom "form closed" message instead.', 'jnbcoffee' ), 'section' => 'jnbcoffee_email', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'jnbcoffee_form_disabled_message', array( 'default' => 'We are currently not accepting new inquiries. Please contact us via phone or email.', 'sanitize_callback' => 'sanitize_textarea_field' ) );
	$wp_customize->add_control( 'jnbcoffee_form_disabled_message', array( 'label' => __( 'Form Disabled Message', 'jnbcoffee' ), 'description' => __( 'Shown when the form is turned off. Visitors will see this instead of the form fields.', 'jnbcoffee' ), 'section' => 'jnbcoffee_email', 'type' => 'textarea' ) );

	$image_section = __( 'Images', 'jnbcoffee' );
	$wp_customize->add_section( 'jnbcoffee_images', array( 'title' => $image_section, 'description' => __( 'All site images are now managed under Appearance → Site Images. Go there for size guidance, crop tools, and organized uploads.', 'jnbcoffee' ), 'panel' => 'jnbcoffee_panel' ) );

	$wp_customize->add_setting( 'jnbcoffee_images_moved', array( 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'jnbcoffee_images_moved',
			array(
				'label'       => __( 'Images moved to admin page', 'jnbcoffee' ),
				'description' => __( 'Go to Appearance → Site Images to upload and crop all theme images with size guidance and previews.', 'jnbcoffee' ),
				'section'     => 'jnbcoffee_images',
			)
		)
	);

	foreach ( jnbcoffee_content_type_config() as $post_type => $data ) {
		$wp_customize->add_setting( 'jnbcoffee_slug_' . $post_type, array( 'default' => $data[4], 'sanitize_callback' => 'sanitize_title' ) );
		$wp_customize->add_control( 'jnbcoffee_slug_' . $post_type, array( 'label' => $data[0] . ' URL Slug', 'description' => sprintf( __( 'URL base for %s pages. Example: /menu-item/ becomes /%s/ after saving Customizer.', 'jnbcoffee' ), $data[0], $data[4] ), 'section' => 'jnbcoffee_slugs', 'type' => 'text' ) );
	}
	$wp_customize->add_setting( 'jnbcoffee_slug_menu_category', array( 'default' => 'menu-category', 'sanitize_callback' => 'sanitize_title' ) );
	$wp_customize->add_control( 'jnbcoffee_slug_menu_category', array( 'label' => __( 'Menu Category URL Slug', 'jnbcoffee' ), 'description' => __( 'URL base for menu categories. Example: /menu-category/ becomes /your-slug/ after saving.', 'jnbcoffee' ), 'section' => 'jnbcoffee_slugs', 'type' => 'text' ) );



	$wp_customize->add_section( 'jnbcoffee_fonts', array( 'title' => __( 'Fonts', 'jnbcoffee' ), 'description' => __( 'Paste your Adobe Fonts (Typekit) embed URL to use Cooper Black for headings. Get it from https://fonts.adobe.com | create a web project with Cooper Black, then paste the embed link here.', 'jnbcoffee' ), 'panel' => 'jnbcoffee_panel' ) );
	$wp_customize->add_setting( 'jnbcoffee_adobe_fonts_url', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( 'jnbcoffee_adobe_fonts_url', array( 'label' => __( 'Adobe Fonts Embed URL', 'jnbcoffee' ), 'description' => __( 'e.g. https://use.typekit.net/xxxxx.css', 'jnbcoffee' ), 'section' => 'jnbcoffee_fonts', 'type' => 'url', 'input_attrs' => array( 'placeholder' => 'https://use.typekit.net/xxxxx.css' ) ) );
}
add_action( 'customize_register', 'jnbcoffee_customize_register' );

function jnbcoffee_flush_after_customizer_save() {
	jnbcoffee_register_content_types();

	$core_page_slugs = array( 'our-story', 'menu', 'events', 'franchise', 'training', 'contact' );
	$meta_to_clear   = array( '_jnb_seo_title', '_jnb_seo_description', '_jnb_seo_focus_keyword', '_jnb_seo_canonical', '_jnb_seo_schema_type', '_jnb_seo_noindex', '_jnb_seo_image', '_jnb_hero_eyebrow', '_jnb_hero_subtitle', '_jnb_cta_label', '_jnb_cta_url', '_jnb_hero_image' );
	$front_id        = get_option( 'page_on_front' );
	$clear_ids       = $front_id ? array( $front_id ) : array();
	foreach ( $core_page_slugs as $slug ) {
		$pages = get_posts( array( 'name' => $slug, 'post_type' => 'page', 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids', 'suppress_filters' => true, 'no_found_rows' => true ) );
		if ( ! empty( $pages ) ) {
			$clear_ids[] = (int) $pages[0];
		}
	}
	foreach ( $clear_ids as $pid ) {
		foreach ( $meta_to_clear as $key ) {
			delete_post_meta( $pid, $key );
		}
	}

	flush_rewrite_rules();
}
add_action( 'customize_save_after', 'jnbcoffee_flush_after_customizer_save' );

function jnbcoffee_document_title( $title ) {
	$site_name = get_bloginfo( 'name' );
	$suffix    = jnbcoffee_setting( 'global_seo_title_suffix' );
	$suffix_str = $suffix ? ' - ' . $suffix : '';
	if ( is_front_page() && jnbcoffee_setting( 'global_seo_title' ) ) {
		return wp_strip_all_tags( jnbcoffee_setting( 'global_seo_title' ) . $suffix_str );
	}
	if ( is_front_page() ) {
		return wp_strip_all_tags( $site_name . $suffix_str );
	}
	if ( is_singular() ) {
		$post_id   = get_queried_object_id();
		$seo_title = get_post_meta( $post_id, '_jnb_seo_title', true );
		if ( $seo_title ) {
			return wp_strip_all_tags( $seo_title );
		}
		$post_title  = get_the_title( $post_id );
		$global_seo  = jnbcoffee_setting( 'global_seo_title', $site_name );
		return wp_strip_all_tags( $post_title . ' | ' . $global_seo . $suffix_str );
	}
	if ( is_404() ) {
		return __( 'Page not found', 'jnbcoffee' ) . ' - ' . $site_name . $suffix_str;
	}
	if ( is_archive() ) {
		return wp_strip_all_tags( get_the_archive_title() . ' - ' . $site_name . $suffix_str );
	}
	return $title;
}
add_filter( 'pre_get_document_title', 'jnbcoffee_document_title' );

function jnbcoffee_register_meta() {
	$hero_post_types = array_merge( array( 'page', 'post' ), jnbcoffee_seo_post_types() );
	foreach ( $hero_post_types as $pt ) {
		register_post_meta(
			$pt,
			'_jnb_hero_image',
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'esc_url_raw',
				'auth_callback'     => function() { return current_user_can( 'edit_posts' ); },
			)
		);
	}
	foreach ( array( 'hero_eyebrow', 'hero_subtitle', 'cta_label', 'cta_url', 'show_inquiry_form' ) as $key ) {
		register_post_meta(
			'page',
			'_jnb_' . $key,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'cta_url' === $key ? 'esc_url_raw' : 'sanitize_textarea_field',
				'auth_callback'     => function() {
					return current_user_can( 'edit_pages' );
				},
			)
		);
	}
	foreach ( jnbcoffee_seo_post_types() as $post_type ) {
		foreach ( array( 'seo_title', 'seo_description', 'seo_canonical', 'seo_image', 'seo_focus_keyword', 'seo_schema_type', 'seo_noindex' ) as $key ) {
			register_post_meta(
				$post_type,
				'_jnb_' . $key,
				array(
					'type'              => 'string',
					'single'            => true,
					'show_in_rest'      => true,
					'sanitize_callback' => in_array( $key, array( 'seo_canonical', 'seo_image' ), true ) ? 'esc_url_raw' : 'sanitize_textarea_field',
					'auth_callback'     => function() {
						return current_user_can( 'edit_posts' );
					},
				)
			);
		}
	}
}
add_action( 'init', 'jnbcoffee_register_meta' );

function jnbcoffee_seo_post_types() {
	return array( 'post', 'page', 'menu_item', 'review', 'faq', 'team_member', 'franchise' );
}

add_action( 'admin_enqueue_scripts', 'jnbcoffee_admin_media_uploader' );
function jnbcoffee_admin_media_uploader() {
	wp_enqueue_media();
}

add_action( 'admin_enqueue_scripts', 'jnbcoffee_admin_styles' );
function jnbcoffee_admin_styles() {
	$screen = get_current_screen();
	if ( ! $screen ) return;
	$cpts = array( 'menu_item', 'review', 'faq', 'team_member', 'franchise', 'course', 'certificate' );
	if ( in_array( $screen->post_type, $cpts, true ) || 'post' === $screen->post_type || 'page' === $screen->post_type ) {
		echo '<style>
		/* ── Clean form-style admin ── */
		body.branch-6 .block-editor-page .edit-post-layout .edit-post-header, .block-editor-editor .edit-post-layout .edit-post-header{display:none}
		#poststuff #post-body.columns-2 #side-sortables{width:300px}
		#post-body.columns-2 #postbox-container-1{width:300px}
		#poststuff #post-body.columns-2{margin-right:310px}
		#poststuff .postbox{background:#fff;border:1px solid #e0e0e0;border-radius:8px;box-shadow:0 1px 3px rgba(0,0,0,.04);margin-bottom:16px}
		#poststuff .postbox .hndle{border-bottom:1px solid #f0f0f0;padding:12px 16px;font-size:13px;font-weight:700;color:#1d2327;cursor:default;border-radius:8px 8px 0 0}
		#poststuff .postbox .handle-actions{display:none}
		#poststuff .postbox .inside{padding:12px 16px 16px}
		.postbox .form-table th, .postbox .form-table td{padding:8px 0}
		#poststuff .inside p{margin:0 0 8px;font-size:13px;color:#1d2327;font-weight:600}
		#poststuff .inside textarea,#poststuff .inside input[type="text"],#poststuff .inside input[type="number"],#poststuff .inside input[type="url"],#poststuff .inside select{width:100%;padding:10px 12px;border:1.5px solid #d0d0d0;border-radius:6px;font-size:14px;line-height:1.4;background:#fcfcfc;transition:border-color .2s,box-shadow .2s;box-sizing:border-box}
		#poststuff .inside textarea:focus,#poststuff .inside input:focus,#poststuff .inside select:focus{border-color:#7a3a3a;box-shadow:0 0 0 2px rgba(122,58,58,.1);outline:0;background:#fff}
		#poststuff .inside textarea{min-height:80px;resize:vertical}
		#poststuff .inside select{cursor:pointer;appearance:auto}
		#poststuff .inside label{display:block;margin-bottom:4px;font-size:12px;font-weight:600;color:#555}
		.jnb-admin-section{background:#fafafa;border:1px solid #e8e8e8;border-radius:8px;padding:14px 16px;margin-bottom:12px}
		.jnb-admin-section h4{margin:0 0 8px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.04em;color:#7a3a3a}
		.jnb-admin-row{display:flex;gap:12px;margin-bottom:10px}
		.jnb-admin-row > *{flex:1}
		.jnb-admin-field{margin-bottom:12px}
		.jnb-admin-field label{display:block;margin-bottom:4px;font-size:12px;font-weight:600;color:#444}
		.jnb-admin-field .helper{display:block;margin-top:4px;font-size:11px;color:#999;font-weight:400}
		.jnb-repeater-wrap{border:1px solid #e8e8e8;border-radius:8px;padding:12px;margin-bottom:12px;background:#fcfcfc}
		.jnb-repeater-wrap .jnb-repeater-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;padding-bottom:8px;border-bottom:1px solid #eee}
		.jnb-repeater-wrap .jnb-repeater-head strong{font-size:13px;color:#1d2327}
		.jnb-repeater-wrap .jnb-repeater-item{border:1px solid #e8e8e8;border-radius:6px;padding:12px;margin-bottom:8px;background:#fff}
		.jnb-repeater-wrap .jnb-repeater-item:last-child{margin-bottom:0}
		.jnb-repeater-wrap .jnb-repeater-actions{display:flex;gap:6px;margin-top:8px}
		.jnb-repeater-wrap .jnb-repeater-actions button{background:linear-gradient(135deg,#7a3a3a,#5e2525);color:#fff;border:0;border-radius:6px;padding:6px 14px;font-size:12px;font-weight:600;cursor:pointer;transition:opacity .2s}
		.jnb-repeater-wrap .jnb-repeater-actions button:hover{opacity:.85}
		.jnb-repeater-wrap .jnb-repeater-actions button.remove-btn{background:#e0e0e0;color:#555}
		.jnb-repeater-wrap .jnb-repeater-actions button.remove-btn:hover{background:#d32f2f;color:#fff}
		.jnb-toggle-wrap{display:flex;align-items:center;gap:8px;margin-bottom:12px}
		.jnb-toggle-wrap input[type="checkbox"]{width:20px;height:20px;border-radius:4px;border:1.5px solid #d0d0d0;cursor:pointer;accent-color:#7a3a3a}
		.jnb-toggle-wrap label{margin:0;font-weight:400;font-size:13px;color:#1d2327;cursor:pointer}
		.jnb-image-field .jnb-upload-preview{display:flex;align-items:center;gap:12px;padding:10px;background:#fafafa;border:1px dashed #d0d0d0;border-radius:6px;margin-bottom:6px}
		.jnb-image-field .jnb-upload-preview img{width:64px;height:64px;border-radius:4px;object-fit:cover}
		.jnb-image-field .jnb-upload-preview .file-name{font-size:12px;color:#555;flex:1;word-break:break-all}
		.jnb-image-field .jnb-upload-btn{background:linear-gradient(135deg,#7a3a3a,#5e2525);color:#fff;border:0;border-radius:6px;padding:8px 16px;font-size:13px;font-weight:600;cursor:pointer;transition:opacity .2s;display:inline-flex;align-items:center;gap:6px}
		.jnb-image-field .jnb-upload-btn:hover{opacity:.85}
		.jnb-image-field .jnb-remove-btn{background:transparent;color:#d32f2f;border:1px solid #d32f2f;border-radius:6px;padding:7px 14px;font-size:12px;font-weight:600;cursor:pointer;transition:all .2s;margin-left:6px}
		.jnb-image-field .jnb-remove-btn:hover{background:#d32f2f;color:#fff}
		#poststuff .inside .jnb-drag-handle{cursor:grab;color:#bbb;font-size:16px;margin-right:8px;user-select:none}
		#poststuff .inside .jnb-drag-handle:active{cursor:grabbing}
		#poststuff .postbox .inside .submitbox{display:none}
		.postbox .jnb-field-count{display:inline-block;background:#7a3a3a;color:#fff;border-radius:50%;width:22px;height:22px;text-align:center;line-height:22px;font-size:11px;font-weight:700;margin-right:6px}
		#poststuff .inside .jnb-admin-field input[type="text"]::placeholder,#poststuff .inside textarea::placeholder{color:#bbb}
		#poststuff #slugdiv,#poststuff #screen-meta-links,#poststuff #screen-meta{display:none}
		#post-body-content .editor-post-title .editor-post-title__input,.block-editor .edit-post-visual-editor .editor-post-title,.edit-post-visual-editor .editor-post-title__input{border:0;padding:12px 0;font-size:20px;font-weight:700;line-height:1.3;background:0 0;box-shadow:none;margin:0}
		#titlediv #title{height:48px;padding:12px 14px;font-size:18px;font-weight:700;border:1.5px solid #d0d0d0;border-radius:8px;background:#fcfcfc;transition:border-color .2s}
		#titlediv #title:focus{border-color:#7a3a3a;box-shadow:0 0 0 2px rgba(122,58,58,.1);background:#fff}
		.jnb-admin-group-heading{font-size:14px;font-weight:700;color:#7a3a3a;padding:10px 0 6px;margin:16px 0 8px;border-bottom:2px solid #7a3a3a;text-transform:uppercase;letter-spacing:.03em}
		.jnb-admin-group-heading:first-child{margin-top:0}
		@media(max-width:782px){
			#poststuff #post-body.columns-2{margin-right:0}
			#post-body.columns-2 #postbox-container-1{width:100%}
			.jnb-admin-row{flex-direction:column}
		}
		</style>';
	}
}

// Disable default WP editor for CPTs
add_action( 'add_meta_boxes', 'jnbcoffee_remove_default_meta', 0 );
function jnbcoffee_remove_default_meta() {
	$cpts = array( 'menu_item', 'review', 'faq', 'team_member', 'franchise', 'course' );
	foreach ( $cpts as $cpt ) {
		remove_post_type_support( $cpt, 'editor' );
		remove_meta_box( 'postexcerpt', $cpt, 'normal' );
		remove_meta_box( 'slugdiv', $cpt, 'normal' );
		remove_meta_box( 'commentsdiv', $cpt, 'normal' );
		remove_meta_box( 'trackbacksdiv', $cpt, 'normal' );
		remove_meta_box( 'authordiv', $cpt, 'normal' );
		remove_meta_box( 'revisionsdiv', $cpt, 'normal' );
		remove_meta_box( 'postcustom', $cpt, 'normal' );
		remove_meta_box( 'pageparentdiv', $cpt, 'normal' );
	}
	// Remove editor from jnb_entry
	remove_post_type_support( 'jnb_entry', 'editor' );
}

function jnbcoffee_meta_box() {
	$all_types = array( 'menu_item', 'review', 'faq', 'team_member', 'franchise' );

	$config = array(
		'menu_item' => array(
			'title' => __( 'Menu Item Details', 'jnbcoffee' ),
			'fields' => array(
				array( 'type' => 'group', 'label' => __( 'Basic Info', 'jnbcoffee' ) ),
				array( 'key' => 'description', 'label' => __( 'Description', 'jnbcoffee' ), 'type' => 'textarea', 'placeholder' => __( 'Describe this menu item...', 'jnbcoffee' ) ),
				array( 'key' => 'price', 'label' => __( 'Price in Rs.', 'jnbcoffee' ), 'type' => 'text', 'placeholder' => __( 'e.g. 350', 'jnbcoffee' ), 'helper' => __( 'NPR price without currency symbol', 'jnbcoffee' ) ),
				array( 'type' => 'group', 'label' => __( 'Photo & Badge', 'jnbcoffee' ) ),
				array( 'key' => 'image', 'label' => __( 'Menu Item Photo', 'jnbcoffee' ), 'type' => 'image', 'w' => 700, 'h' => 520 ),
				array( 'key' => 'badge', 'label' => __( 'Badge Label', 'jnbcoffee' ), 'type' => 'select', 'options' => array( '' => __( 'No badge', 'jnbcoffee' ), 'Popular' => 'Popular', 'New' => 'New', 'Seasonal' => 'Seasonal', 'Limited' => 'Limited' ), 'placeholder' => '' ),
				array( 'type' => 'group', 'label' => __( 'Additional Info', 'jnbcoffee' ) ),
				array( 'key' => 'extra', 'label' => __( 'Extra Details', 'jnbcoffee' ), 'type' => 'textarea', 'placeholder' => __( 'Write additional details about ingredients, allergens, etc.', 'jnbcoffee' ) ),
			),
		),
		'review' => array(
			'title' => __( 'Review Details', 'jnbcoffee' ),
			'fields' => array(
				array( 'type' => 'group', 'label' => __( 'Review Content', 'jnbcoffee' ) ),
				array( 'key' => 'description', 'label' => __( 'Review Text', 'jnbcoffee' ), 'type' => 'textarea', 'placeholder' => __( 'What did this customer say?', 'jnbcoffee' ) ),
				array( 'key' => 'author', 'label' => __( 'Reviewer Name', 'jnbcoffee' ), 'type' => 'text', 'placeholder' => __( 'e.g. Ram Sharma', 'jnbcoffee' ) ),
				array( 'key' => 'rating', 'label' => __( 'Star Rating', 'jnbcoffee' ), 'type' => 'select', 'options' => array( '5' => '★★★★★ (5)', '4' => '★★★★☆ (4)', '3' => '★★★☆☆ (3)', '2' => '★★☆☆☆ (2)', '1' => '★☆☆☆☆ (1)' ), 'placeholder' => '' ),
			),
		),
		'faq' => array(
			'title' => __( 'FAQ Details', 'jnbcoffee' ),
			'fields' => array(
				array( 'type' => 'group', 'label' => __( 'Answer', 'jnbcoffee' ) ),
				array( 'key' => 'answer', 'label' => __( 'Answer', 'jnbcoffee' ), 'type' => 'textarea', 'placeholder' => __( 'Write the answer here...', 'jnbcoffee' ) ),
				array( 'key' => 'image', 'label' => __( 'Supporting Image', 'jnbcoffee' ), 'type' => 'image', 'w' => 700, 'h' => 520, 'helper' => __( 'Optional image to illustrate the answer', 'jnbcoffee' ) ),
			),
		),
		'team_member' => array(
			'title' => __( 'Team Member Details', 'jnbcoffee' ),
			'fields' => array(
				array( 'type' => 'group', 'label' => __( 'Profile Info', 'jnbcoffee' ) ),
				array( 'key' => 'role', 'label' => __( 'Job Title', 'jnbcoffee' ), 'type' => 'text', 'placeholder' => __( 'e.g. Head Barista', 'jnbcoffee' ) ),
				array( 'key' => 'description', 'label' => __( 'Bio', 'jnbcoffee' ), 'type' => 'textarea', 'placeholder' => __( 'Write a short bio...', 'jnbcoffee' ) ),
				array( 'type' => 'group', 'label' => __( 'Photo & Social', 'jnbcoffee' ) ),
				array( 'key' => 'image', 'label' => __( 'Staff Photo', 'jnbcoffee' ), 'type' => 'image', 'w' => 400, 'h' => 400 ),
				array( 'key' => 'social_url', 'label' => __( 'Social Profile Link', 'jnbcoffee' ), 'type' => 'url', 'placeholder' => __( 'https://instagram.com/username', 'jnbcoffee' ), 'helper' => __( 'Link to their Instagram or Facebook profile', 'jnbcoffee' ) ),
			),
		),
		'franchise' => array(
			'title' => __( 'Franchise Details', 'jnbcoffee' ),
			'fields' => array(
				array( 'type' => 'group', 'label' => __( 'Location Info', 'jnbcoffee' ) ),
				array( 'key' => 'location', 'label' => __( 'Location', 'jnbcoffee' ), 'type' => 'text', 'placeholder' => __( 'e.g. Bharatpur, Pokhara', 'jnbcoffee' ) ),
				array( 'key' => 'description', 'label' => __( 'Description', 'jnbcoffee' ), 'type' => 'textarea', 'placeholder' => __( 'Describe this franchise opportunity...', 'jnbcoffee' ) ),
				array( 'key' => 'investment', 'label' => __( 'Investment Range', 'jnbcoffee' ), 'type' => 'text', 'placeholder' => __( 'e.g. Rs. 10 – 25 Lakhs', 'jnbcoffee' ) ),
				array( 'type' => 'group', 'label' => __( 'Photo', 'jnbcoffee' ) ),
				array( 'key' => 'image', 'label' => __( 'Location Photo', 'jnbcoffee' ), 'type' => 'image', 'w' => 700, 'h' => 520 ),
			),
		),
	);

	foreach ( $all_types as $post_type ) {
		if ( isset( $config[ $post_type ] ) ) {
			add_meta_box(
				'jnb_details',
				$config[ $post_type ]['title'],
				'jnbcoffee_render_meta_box',
				$post_type,
				'normal',
				'high',
				$config[ $post_type ]
			);
		}
	}

	add_meta_box( 'jnb_page_hero', __( 'Hero', 'jnbcoffee' ), 'jnbcoffee_render_page_display_meta_box', 'page', 'normal', 'high' );

	$all_with_hero = array_merge( array( 'post' ), $all_types );
	foreach ( $all_with_hero as $pt ) {
		add_meta_box( 'jnb_top_image', __( 'Top Image', 'jnbcoffee' ), 'jnbcoffee_render_top_image_meta_box', $pt, 'side', 'high' );
	}
	$seo_types = array_merge( array( 'post', 'page' ), $all_types );
	foreach ( array_unique( $seo_types ) as $pt ) {
		add_meta_box( 'jnb_seo', __( 'SEO', 'jnbcoffee' ), 'jnbcoffee_render_seo_meta_box', $pt, 'normal', 'low' );
	}
}
add_action( 'add_meta_boxes', 'jnbcoffee_meta_box' );

// ── Rich field renderers ──

function jnbcoffee_render_field( $field, $value, $name_prefix ) {
	$type  = isset( $field['type'] ) ? $field['type'] : 'text';
	$label = isset( $field['label'] ) ? $field['label'] : '';
	$key   = isset( $field['key'] ) ? $field['key'] : '';
	$ph    = isset( $field['placeholder'] ) ? $field['placeholder'] : '';
	$helper = isset( $field['helper'] ) ? $field['helper'] : '';
	$name  = $name_prefix . '[' . $key . ']';

	if ( 'group' === $type ) {
		echo '<div class="jnb-admin-group-heading">' . esc_html( $label ) . '</div>';
		return;
	}

	echo '<div class="jnb-admin-field">';
	if ( $label && 'checkbox' !== $type ) {
		echo '<label for="field-' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label>';
	}

	switch ( $type ) {
		case 'textarea':
			echo '<textarea id="field-' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '" rows="5" placeholder="' . esc_attr( $ph ) . '">' . esc_textarea( $value ) . '</textarea>';
			break;
		case 'select':
			echo '<select id="field-' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '">';
			$opts = isset( $field['options'] ) ? $field['options'] : array();
			foreach ( $opts as $opt_val => $opt_label ) {
				echo '<option value="' . esc_attr( $opt_val ) . '"' . selected( $value, $opt_val, false ) . '>' . esc_html( $opt_label ) . '</option>';
			}
			echo '</select>';
			break;
		case 'checkbox':
			echo '<div class="jnb-toggle-wrap">';
			echo '<input type="checkbox" id="field-' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '" value="1"' . checked( $value, '1', false ) . '>';
			if ( $label ) echo '<label for="field-' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label>';
			echo '</div>';
			break;
		case 'number':
			echo '<input type="number" id="field-' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '" placeholder="' . esc_attr( $ph ) . '" step="' . esc_attr( $field['step'] ?? '1' ) . '" min="' . esc_attr( $field['min'] ?? '' ) . '">';
			break;
		case 'url':
			echo '<input type="url" id="field-' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '" placeholder="' . esc_attr( $ph ) . '">';
			break;
		case 'image':
			echo '<div class="jnb-image-field">';
			$slot = array( 'key' => $name, 'label' => $label, 'w' => $field['w'] ?? 700, 'h' => $field['h'] ?? 520, 'ratio' => '', 'rendered' => $helper );
			jnbcoffee_smart_upload_field( $slot, $value );
			echo '</div>';
			break;
		default:
			echo '<input type="text" id="field-' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '" placeholder="' . esc_attr( $ph ) . '">';
	}

	if ( $helper && 'image' !== $type ) {
		echo '<span class="helper">' . esc_html( $helper ) . '</span>';
	}
	echo '</div>';
}

function jnbcoffee_render_seo_meta_box( $post ) {
	wp_nonce_field( 'jnbcoffee_save_meta', 'jnbcoffee_meta_nonce' );
	?>
	<div class="jnb-admin-section">
		<h4><?php esc_html_e( 'Search Engine Settings', 'jnbcoffee' ); ?></h4>
		<?php
		jnbcoffee_render_field( array( 'key' => 'seo_title', 'label' => __( 'SEO Title', 'jnbcoffee' ), 'type' => 'text', 'placeholder' => __( 'Custom title for search results', 'jnbcoffee' ) ), get_post_meta( $post->ID, '_jnb_seo_title', true ), 'jnb_meta' );
		jnbcoffee_render_field( array( 'key' => 'seo_description', 'label' => __( 'Meta Description', 'jnbcoffee' ), 'type' => 'textarea', 'placeholder' => __( 'Brief description for search results', 'jnbcoffee' ) ), get_post_meta( $post->ID, '_jnb_seo_description', true ), 'jnb_meta' );
		jnbcoffee_render_field( array( 'key' => 'seo_focus_keyword', 'label' => __( 'Focus Keyword', 'jnbcoffee' ), 'type' => 'text', 'placeholder' => __( 'Primary keyword for this page', 'jnbcoffee' ) ), get_post_meta( $post->ID, '_jnb_seo_focus_keyword', true ), 'jnb_meta' );
		jnbcoffee_render_field( array( 'key' => 'seo_canonical', 'label' => __( 'Canonical URL', 'jnbcoffee' ), 'type' => 'url', 'placeholder' => 'https://' ), get_post_meta( $post->ID, '_jnb_seo_canonical', true ), 'jnb_meta' );
		jnbcoffee_render_field( array( 'key' => 'seo_image', 'label' => __( 'Social Share Image', 'jnbcoffee' ), 'type' => 'image', 'w' => 1200, 'h' => 630, 'helper' => __( '1200x630 image for social sharing preview', 'jnbcoffee' ) ), get_post_meta( $post->ID, '_jnb_seo_image', true ), 'jnb_meta' );
		jnbcoffee_render_field( array( 'key' => 'joined_as', 'label' => __( 'Profession', 'jnbcoffee' ), 'type' => 'select', 'options' => array( '' => __( 'Select...', 'jnbcoffee' ), 'Barista Training' => 'Barista Training', 'Bakery Training' => 'Bakery Training', 'Bartending Training' => 'Bartending Training', 'Cooking Training' => 'Cooking Training', 'Sushi Training' => 'Sushi Training', 'Housekeeping Training' => 'Housekeeping Training', 'Soft Skills Training' => 'Soft Skills Training', 'Tandoor Training' => 'Tandoor Training', 'Waiter Training' => 'Waiter Training', 'Pizza Maker Training' => 'Pizza Maker Training' ) ), get_post_meta( $post->ID, '_jnb_joined_as', true ), 'jnb_meta' );
		jnbcoffee_render_field( array( 'key' => 'seo_schema_type', 'label' => __( 'Schema Type', 'jnbcoffee' ), 'type' => 'select', 'options' => array( '' => __( 'Auto-detect', 'jnbcoffee' ), 'WebPage' => 'WebPage', 'Article' => 'Article', 'FAQPage' => 'FAQPage', 'Product' => 'Product', 'Person' => 'Person', 'Event' => 'Event', 'AboutPage' => 'AboutPage', 'ContactPage' => 'ContactPage' ) ), get_post_meta( $post->ID, '_jnb_seo_schema_type', true ), 'jnb_meta' );
		jnbcoffee_render_field( array( 'key' => 'seo_noindex', 'label' => __( 'Hide from search engines', 'jnbcoffee' ), 'type' => 'checkbox' ), get_post_meta( $post->ID, '_jnb_seo_noindex', true ), 'jnb_meta' );
		?>
	</div>
	<?php
}

function jnbcoffee_render_meta_box( $post, $box ) {
	wp_nonce_field( 'jnbcoffee_save_meta', 'jnbcoffee_meta_nonce' );
	$fields = isset( $box['args']['fields'] ) ? $box['args']['fields'] : array();
	?>
	<div class="jnb-admin-section">
		<?php
		foreach ( $fields as $field ) {
			$key   = isset( $field['key'] ) ? $field['key'] : '';
			$value = $key ? get_post_meta( $post->ID, '_jnb_' . $key, true ) : '';
			jnbcoffee_render_field( $field, $value, 'jnb_meta' );
		}
		?>
	</div>
	<?php
}

function jnbcoffee_render_page_display_meta_box( $post ) {
	wp_nonce_field( 'jnbcoffee_save_page_display', 'jnbcoffee_page_display_nonce' );
	?>
	<div class="jnb-admin-section">
		<h4><?php esc_html_e( 'Hero Section', 'jnbcoffee' ); ?></h4>
		<?php
		jnbcoffee_render_field( array( 'key' => 'hero_eyebrow', 'label' => __( 'Eyebrow', 'jnbcoffee' ), 'type' => 'text', 'placeholder' => __( 'e.g. Who We Are', 'jnbcoffee' ) ), get_post_meta( $post->ID, '_jnb_hero_eyebrow', true ), 'jnb_page_display' );
		jnbcoffee_render_field( array( 'key' => 'hero_subtitle', 'label' => __( 'Subtitle', 'jnbcoffee' ), 'type' => 'textarea', 'placeholder' => __( 'e.g. Two friends, one obsession...', 'jnbcoffee' ) ), get_post_meta( $post->ID, '_jnb_hero_subtitle', true ), 'jnb_page_display' );
		jnbcoffee_render_field( array( 'key' => 'hero_image', 'label' => __( 'Hero Background Image', 'jnbcoffee' ), 'type' => 'image', 'w' => 1920, 'h' => 400, 'helper' => __( 'Large hero background (1920x400 recommended)', 'jnbcoffee' ) ), get_post_meta( $post->ID, '_jnb_hero_image', true ), 'jnb_page_display' );
		?>
	</div>
	<div class="jnb-admin-section">
		<h4><?php esc_html_e( 'Call to Action Button', 'jnbcoffee' ); ?></h4>
		<?php
		jnbcoffee_render_field( array( 'key' => 'cta_label', 'label' => __( 'Button Label', 'jnbcoffee' ), 'type' => 'text', 'placeholder' => __( 'e.g. Book Now', 'jnbcoffee' ) ), get_post_meta( $post->ID, '_jnb_cta_label', true ), 'jnb_page_display' );
		jnbcoffee_render_field( array( 'key' => 'cta_url', 'label' => __( 'Button Link', 'jnbcoffee' ), 'type' => 'url', 'placeholder' => __( 'https://example.com/booking', 'jnbcoffee' ) ), get_post_meta( $post->ID, '_jnb_cta_url', true ), 'jnb_page_display' );
		?>
	</div>
	<?php
}

function jnbcoffee_render_top_image_meta_box( $post ) {
	wp_nonce_field( 'jnbcoffee_save_top_image', 'jnbcoffee_top_image_nonce' );
	$value = get_post_meta( $post->ID, '_jnb_hero_image', true );
	?>
	<div class="jnb-image-field">
		<?php
		$slot = array( 'key' => 'jnb_top_image', 'label' => __( 'Top Image', 'jnbcoffee' ), 'w' => 1920, 'h' => 400, 'ratio' => '', 'rendered' => __( 'Hero background for this post/page', 'jnbcoffee' ) );
		jnbcoffee_smart_upload_field( $slot, $value );
		?>
		<span class="helper" style="display:block;margin-top:6px;font-size:11px;color:#999"><?php esc_html_e( 'Used as hero/banner image at the top. Leave blank to use featured image.', 'jnbcoffee' ); ?></span>
	</div>
	<?php
}

function jnbcoffee_save_top_image_meta( $post_id ) {
	if ( ! isset( $_POST['jnbcoffee_top_image_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jnbcoffee_top_image_nonce'] ) ), 'jnbcoffee_save_top_image' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$posted = isset( $_POST['jnb_top_image'] ) && is_string( $_POST['jnb_top_image'] ) ? esc_url_raw( wp_unslash( $_POST['jnb_top_image'] ) ) : '';
	update_post_meta( $post_id, '_jnb_hero_image', jnbcoffee_validate_url( $posted ) ? $posted : '' );
}
add_action( 'save_post', 'jnbcoffee_save_top_image_meta' );

function jnbcoffee_save_meta( $post_id ) {
	if ( ! isset( $_POST['jnbcoffee_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jnbcoffee_meta_nonce'] ) ), 'jnbcoffee_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) || empty( $_POST['jnb_meta'] ) || ! is_array( $_POST['jnb_meta'] ) ) {
		return;
	}
	$url_keys = array( 'image', 'url', 'social_url', 'cta_url', 'hero_image', 'seo_image', 'seo_canonical' );
	foreach ( wp_unslash( $_POST['jnb_meta'] ) as $key => $value ) {
		$safe_key = sanitize_key( $key );
		$raw      = is_string( $value ) ? $value : '';
		if ( in_array( $safe_key, $url_keys, true ) ) {
			$raw = esc_url_raw( $raw );
			update_post_meta( $post_id, '_jnb_' . $safe_key, jnbcoffee_validate_url( $raw ) ? $raw : '' );
		} else {
			update_post_meta( $post_id, '_jnb_' . $safe_key, sanitize_textarea_field( $raw ) );
		}
	}
}
add_action( 'save_post', 'jnbcoffee_save_meta' );

function jnbcoffee_save_page_display_meta( $post_id ) {
	if ( ! isset( $_POST['jnbcoffee_page_display_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jnbcoffee_page_display_nonce'] ) ), 'jnbcoffee_save_page_display' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) || 'page' !== get_post_type( $post_id ) ) {
		return;
	}
	$posted = isset( $_POST['jnb_page_display'] ) && is_array( $_POST['jnb_page_display'] ) ? wp_unslash( $_POST['jnb_page_display'] ) : array();
	foreach ( array( 'hero_eyebrow', 'hero_subtitle', 'hero_image', 'cta_label', 'cta_url' ) as $key ) {
		$value = isset( $posted[ $key ] ) && is_string( $posted[ $key ] ) ? $posted[ $key ] : '';
		if ( in_array( $key, array( 'hero_image', 'cta_url' ), true ) ) {
			$value = esc_url_raw( $value );
			update_post_meta( $post_id, '_jnb_' . $key, jnbcoffee_validate_url( $value ) ? $value : '' );
		} else {
			update_post_meta( $post_id, '_jnb_' . $key, sanitize_textarea_field( $value ) );
		}
	}
	update_post_meta( $post_id, '_jnb_show_inquiry_form', ! empty( $posted['show_inquiry_form'] ) ? '1' : '' );
}
add_action( 'save_post', 'jnbcoffee_save_page_display_meta' );

function jnbcoffee_training_durations() {
	$raw     = jnbcoffee_setting( 'training_durations_data', '' );
	$default = array(
		'l1' => array( 'name' => '2 Weeks Basic', 'desc' => 'Perfect introduction to the fundamentals. For beginners exploring a new skill.', 'items' => 'Foundation techniques|Basic theory & practice|Certificate of completion' ),
		'l2' => array( 'name' => '1 Month Intermediate', 'desc' => 'Deeper dive with hands-on practice. Build real confidence in your chosen field.', 'items' => 'Advanced techniques|Hands-on lab sessions|Mid-level certification' ),
		'l3' => array( 'name' => '45 Days Advance', 'desc' => 'Real-world scenarios and advanced skills. Prepare for professional roles.', 'items' => 'Professional workflow|Kitchen/service management|Advanced certification' ),
		'l4' => array( 'name' => '3 Months Master', 'desc' => 'Full mastery of your field. Job-ready with portfolio and expert-level certification.', 'items' => 'Expert-level mastery|Portfolio & job prep|Master certification' ),
	);
	if ( ! $raw ) {
		return $default;
	}
	$data = json_decode( $raw, true );
	if ( ! is_array( $data ) || empty( $data ) ) {
		return $default;
	}
	$keys = array( 'l1', 'l2', 'l3', 'l4' );
	$out  = array();
	foreach ( $keys as $k ) {
		$out[ $k ] = isset( $data[ $k ] ) && is_array( $data[ $k ] ) ? $data[ $k ] : $default[ $k ];
	}
	return $out;
}

function jnbcoffee_get_seo_value( $post_id, $key, $fallback = '' ) {
	$value = $post_id ? get_post_meta( $post_id, '_jnb_' . $key, true ) : '';
	return '' !== $value ? $value : $fallback;
}

function jnbcoffee_yoast_focuskw() {
	if ( ! is_singular() ) {
		return '';
	}
	$post_id = get_queried_object_id();
	$manual  = get_post_meta( $post_id, '_yoast_wpseo_focuskw', true );
	if ( $manual ) {
		return $manual;
	}
	$post_type = get_post_type( $post_id );
	$title     = get_the_title( $post_id );
	$template  = get_page_template_slug( $post_id );
	if ( is_front_page() ) {
		return 'best coffee shop in Hetauda J&B Coffee';
	}
	$kw = array(
		'page-story.php'    => 'J&B Coffee story Hetauda best coffee shop history',
		'page-menu.php'     => 'best coffee in Hetauda menu specialty coffee cakes',
		'page-events.php'   => 'J&B Coffee events Hetauda celebrate party venue',
		'page-franchise.php' => 'J&B Coffee franchise opportunity Nepal own coffee shop',
		'page-training.php' => 'J&B Coffee barista training course Hetauda learn coffee',
		'page-contact.php'  => 'cafe in Hetauda contact address phone hours location',
	);
	if ( isset( $kw[ $template ] ) ) {
		return $kw[ $template ];
	}
	if ( 'menu_item' === $post_type ) {
		return $title . ' in Hetauda J&B Coffee menu price ingredients';
	}
	if ( 'faq' === $post_type ) {
		$question = wp_strip_all_tags( get_the_title( $post_id ) );
		return $question . ' Hetauda J&B Coffee answered';
	}
	if ( 'team_member' === $post_type ) {
		return $title . ' barista J&B Coffee Hetauda team staff';
	}
	if ( 'review' === $post_type ) {
		return 'review of J&B Coffee Hetauda guest testimonial rating';
	}
	if ( 'post' === $post_type ) {
		return $title . ' | J&B Coffee | Coffee Guide & Tips';
	}
	return $title;
}

function jnbcoffee_yoast_metadesc() {
	$brand    = jnbcoffee_setting( 'brand_name', 'J&B Coffee Hetauda' );
	$tagline  = jnbcoffee_setting( 'seo_tagline', 'Best Coffee Shop and Cafe in Hetauda, Nepal' );
	$location = jnbcoffee_setting( 'seo_location', 'Hetauda, Nepal' );
	$loc_short = strtok( $location, ',' );
	$site_desc = $brand . ' | ' . $tagline . '. ';
	if ( is_404() ) {
		return 'Page not found at ' . $brand . '. Visit our homepage to explore ' . strtolower( $tagline ) . ' for specialty coffee, cakes, brunch, and warm hospitality.';
	}
	if ( is_search() ) {
		return 'Search results for "' . esc_attr( get_search_query() ) . '" at ' . $brand . ' | ' . strtolower( $tagline ) . '. Find articles about specialty coffee, cakes, brunch, events, and cafe tips.';
	}
	if ( is_home() && ! is_front_page() ) {
		return 'Read the ' . $brand . ' blog for expert coffee guides, cafe tips, local food recommendations, and updates from ' . strtolower( $tagline ) . '. Discover specialty coffee, cold brew, homemade cakes, and events near ' . $loc_short . '.';
	}
	if ( is_category() || is_tag() || is_tax() ) {
		$queried = get_queried_object();
		if ( 'menu_category' === $queried->taxonomy ) {
			$term = single_term_title( '', false );
			return 'Browse our ' . $term . ' menu at ' . $brand . '. View prices, ingredients, and dietary options for the best ' . $term . ' at ' . $loc_short . ' favorite specialty coffee shop and cafe.';
		}
		return 'Browse articles in ' . single_term_title( '', false ) . ' at ' . $brand . ' | ' . strtolower( $tagline ) . '. Discover expert tips about specialty coffee, cakes, brunch, and local cafe culture near ' . $loc_short . '.';
	}
	if ( is_post_type_archive( 'menu_item' ) ) {
		return 'Explore the full menu at ' . $brand . ' | featuring specialty espresso, cold brew, cappuccino, flat white, signature lattes, homemade Belgian chocolate tart, mango cheesecake, red velvet, croissants, avocado toast, club sandwich, shakshuka, masala chai, and more. View all prices, ingredients, and dietary options at ' . $loc_short . ' best coffee shop.';
	}
	if ( is_post_type_archive( 'review' ) ) {
		return 'Read genuine guest reviews of ' . $brand . '. See why customers call us ' . strtolower( $tagline ) . ' for specialty coffee, homemade cakes, warm hospitality, and cozy ambiance. Rated 4.9 stars by our guests.';
	}
	if ( is_post_type_archive( 'faq' ) ) {
		return 'Find answers to frequently asked questions about ' . $brand . '. Learn about our menu, opening hours, event bookings, private dining, cake orders, WiFi, and more at ' . $loc_short . ' best specialty coffee shop and cafe.';
	}
	if ( is_author() ) {
		return 'Read articles by ' . get_the_author() . ' at ' . $brand . ' | ' . strtolower( $tagline ) . '. Expert insights about specialty coffee, cafe culture, local food, and events near ' . $loc_short . '.';
	}
	if ( is_archive() ) {
		return 'Explore our collection of articles and guides at ' . $brand . ' | ' . strtolower( $tagline ) . '. Discover specialty coffee, homemade cakes, brunch, events, and warm Nepali hospitality near ' . $loc_short . '.';
	}
	if ( ! is_singular() ) {
		return '';
	}
	$post_id   = get_queried_object_id();
	$manual    = get_post_meta( $post_id, '_yoast_wpseo_metadesc', true );
	if ( $manual ) {
		return $manual;
	}
	$post_type = get_post_type( $post_id );
	$template  = get_page_template_slug( $post_id );
	$excerpt   = has_excerpt( $post_id ) ? wp_strip_all_tags( get_the_excerpt( $post_id ) ) : '';
	if ( is_front_page() ) {
		return $brand . ' in ' . $location . ' is ' . strtolower( $tagline ) . ' serving espresso, cold brew, homemade cakes, breakfast, brunch, and private event dining. Experience warm Nepali hospitality, free WiFi, and cozy ambiance at ' . $loc_short . ' favorite neighborhood coffee house. Visit us today for the best coffee in ' . $loc_short . '.';
	}
	$desc = array(
		'default'           => 'Visit ' . get_the_title( $post_id ) . ' at ' . $brand . ' | ' . strtolower( $tagline ) . '. Learn more about our specialty coffee, homemade cakes, cozy ambiance, and warm Nepali hospitality near ' . $loc_short . '.',
		'page-story.php'    => 'Discover the inspiring story of ' . $brand . ' | how two friends turned a passion for specialty coffee into ' . $loc_short . ' most beloved coffee shop. Learn about our journey, local art, Nepali hospitality, and commitment to brewing the best coffee in ' . $loc_short . ' since 2019.',
		'page-menu.php'     => 'Explore the full menu at ' . $brand . ' | featuring specialty espresso, cold brew, cappuccino, flat white, signature lattes, homemade Belgian chocolate tart, mango cheesecake, red velvet, croissants, avocado toast, club sandwich, shakshuka, masala chai, and more. View prices, ingredients, and dietary options at ' . $loc_short . ' best coffee shop.',
		'page-contact.php'  => 'Visit ' . $brand . ' | ' . strtolower( $tagline ) . '. Located in ' . $location . '. Call ' . jnbcoffee_setting( 'phone', '+977 984-5641441' ) . ' or email ' . jnbcoffee_setting( 'email', 'coffeeshop.htd@gmail.com' ) . ' for reservations, event bookings, and inquiries. Open ' . jnbcoffee_setting( 'hours_weekdays', 'Mon - Fri: 7:00 AM - 8:00 PM' ) . ', ' . jnbcoffee_setting( 'hours_saturday', 'Saturday: 8:00 AM - 9:00 PM' ) . ', ' . jnbcoffee_setting( 'hours_sunday', 'Sunday: 8:00 AM - 8:00 PM' ) . '. Walk-ins welcome at ' . $loc_short . ' favorite neighborhood coffee house.',
		'page-events.php'   => 'Celebrate your special moments at ' . $brand . ' in ' . $location . '. We host birthdays, anniversaries, corporate brunches, baby showers, and private dining events. Book your event today at ' . $loc_short . ' favorite coffee shop and cafe.',
		'page-franchise.php' => 'Own a ' . $brand . ' franchise in Nepal. Bring our proven specialty coffee shop model to your community with full training, marketing support, and quality standards. Start your journey today in ' . $loc_short . '.',
		'page-training.php' => 'Learn the art of specialty coffee at ' . $brand . ' in ' . $location . '. Join our barista training program | espresso, latte art, brewing, and cafe operations. Start your coffee career in ' . $loc_short . '.',
	);
	if ( isset( $desc[ $template ] ) ) {
		return $desc[ $template ];
	}
	if ( 'menu_item' === $post_type ) {
		$item_title = get_the_title( $post_id );
		$price      = get_post_meta( $post_id, '_jnb_price', true );
		$content    = wp_strip_all_tags( get_the_content( $post_id ) );
		return $item_title . ( $price ? ' at Rs. ' . $price : '' ) . ' at ' . $brand . '. ' . $content . ' Order the best ' . $item_title . ' in ' . $loc_short . ' at our specialty coffee shop and cafe.';
	}
	if ( 'faq' === $post_type ) {
		$question = wp_strip_all_tags( get_the_title( $post_id ) );
		$answer   = wp_trim_words( wp_strip_all_tags( get_the_content( $post_id ) ), 30 );
		return $question . ' | ' . $answer . ' Learn more about ' . $brand . ' | ' . strtolower( $tagline ) . ' for specialty coffee, cakes, events, and warm Nepali hospitality near ' . $loc_short . '.';
	}
	if ( 'team_member' === $post_type ) {
		$name = get_the_title( $post_id );
		$role = get_post_meta( $post_id, '_jnb_role', true );
		return 'Meet ' . $name . ( $role ? ', ' . $role : '' ) . ' at ' . $brand . '. Our dedicated team member brings passion and expertise to every cup at ' . $loc_short . ' best specialty coffee shop and cafe. Visit us for the best coffee in ' . $loc_short . '.';
	}
	if ( 'review' === $post_type ) {
		$author = get_post_meta( $post_id, '_jnb_author', true );
		$text   = wp_trim_words( wp_strip_all_tags( get_the_content( $post_id ) ), 25 );
		return '"' . $text . '" | ' . ( $author ? $author . ' | ' : '' ) . ' Read genuine guest reviews of ' . $brand . '. See why customers call us ' . strtolower( $tagline ) . ' for specialty coffee, homemade cakes, cozy ambiance, and warm hospitality. Rated 4.9 stars.';
	}
	if ( 'post' === $post_type ) {
		$post_title = get_the_title( $post_id );
		return $excerpt ? $excerpt . ' Read more at ' . $brand . ' | ' . strtolower( $tagline ) . ' for specialty espresso, cold brew, homemade cakes, brunch, and warm Nepali hospitality near ' . $loc_short . '.' : $post_title . ' | helpful guide and tips from ' . $brand . '. Discover the best coffee shop and cafe in ' . $loc_short . ' for specialty coffee, cold coffee, cakes, breakfast, and cafe culture near ' . $loc_short . '.';
	}
	return isset( $desc['default'] ) ? $desc['default'] : '';
}
function jnbcoffee_yoast_title() {
	if ( is_singular() ) {
		$post_id = get_queried_object_id();
		$yoast_custom = get_post_meta( $post_id, '_yoast_wpseo_title', true );
		if ( ! empty( $yoast_custom ) ) {
			return wp_strip_all_tags( $yoast_custom );
		}
	}
	$brand    = jnbcoffee_setting( 'brand_name', 'J&B Coffee Hetauda' );
	$tagline  = jnbcoffee_setting( 'seo_tagline', 'Best Coffee Shop and Cafe in Hetauda, Nepal' );
	$location = jnbcoffee_setting( 'seo_location', 'Hetauda, Nepal' );
	$loc_short = explode( ',', $location )[0] ?? $location;
	if ( is_front_page() ) {
		return $brand . ' | ' . $tagline;
	}
	if ( ! is_singular() ) {
		$title = wp_get_document_title();
		return $title ? $title . ' | ' . $brand : $brand;
	}
	$post_id   = get_queried_object_id();
	$post_type = get_post_type( $post_id );
	$post_title = get_the_title( $post_id );
	if ( 'menu_item' === $post_type ) {
		return $post_title . ' | ' . $brand . ' Menu';
	}
	if ( 'faq' === $post_type ) {
		return wp_strip_all_tags( $post_title ) . ' | ' . $brand . ' FAQ';
	}
	if ( 'team_member' === $post_type ) {
		return 'Meet ' . $post_title . ' | ' . $brand;
	}
	if ( 'review' === $post_type ) {
		return 'Review: ' . $post_title . ' | ' . $brand;
	}
	if ( 'post' === $post_type ) {
		return $post_title . ' | ' . $brand . ' | Coffee Guide & Tips';
	}
	return $post_title . ' | ' . $brand;
}
add_filter( 'wpseo_focuskw', 'jnbcoffee_yoast_focuskw' );
add_filter( 'wpseo_title', 'jnbcoffee_yoast_title' );
add_filter( 'wpseo_metadesc', 'jnbcoffee_yoast_metadesc' );

function jnbcoffee_low_value_post_types() {
	return array( 'menu_item', 'faq', 'review', 'team_member', 'franchise', 'course', 'certificate', 'jnb_entry', 'jnb_document' );
}

function jnbcoffee_low_value_taxonomies() {
	return array( 'menu_category' );
}

function jnbcoffee_should_noindex_current_request() {
	if ( is_search() || is_date() || is_author() ) {
		return true;
	}
	if ( is_singular( jnbcoffee_low_value_post_types() ) ) {
		return true;
	}
	if ( is_tax( jnbcoffee_low_value_taxonomies() ) ) {
		return true;
	}
	if ( is_category() || is_tag() ) {
		return true;
	}
	return false;
}

function jnbcoffee_output_seo_tags() {
	global $wp;
	if ( is_admin() ) {
		return;
	}
	if ( defined( 'WPSEO_VERSION' ) || class_exists( 'WPSEO_Frontend' ) || function_exists( 'wpseo_init' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || class_exists( 'SEOPress' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' ) ) {
		return;
	}
	if ( is_404() ) {
		$site_name = get_bloginfo( 'name' );
		$tagline   = get_bloginfo( 'description' );
		echo "<meta name=\"robots\" content=\"noindex,nofollow\">\n";
		echo '<link rel="canonical" href="' . esc_url( home_url( '/' ) ) . "\">\n";
		echo '<meta name="description" content="' . esc_attr( __( 'Page not found | ', 'jnbcoffee' ) . $site_name . '. ' . $tagline ) . "\">\n";
		echo '<meta property="og:locale" content="' . esc_attr( get_locale() ) . "\">\n";
		echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . "\">\n";
		echo '<meta property="og:title" content="' . esc_attr( __( 'Page Not Found', 'jnbcoffee' ) . ' | ' . $site_name ) . "\">\n";
		echo '<meta property="og:description" content="' . esc_attr( __( 'The page you are looking for does not exist.', 'jnbcoffee' ) . ' ' . $site_name . ' | ' . $tagline ) . "\">\n";
		echo '<meta property="og:type" content="website">' . "\n";
		echo '<meta property="og:url" content="' . esc_url( home_url( '/' ) ) . "\">\n";
		echo '<meta property="og:image" content="' . esc_url( jnbcoffee_setting( 'schema_image', jnbcoffee_asset( 'hero.jpg' ) ) ) . "\">\n";
		echo '<meta property="og:image:width" content="1200">' . "\n";
		echo '<meta property="og:image:height" content="630">' . "\n";
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		echo '<meta name="twitter:title" content="' . esc_attr( __( 'Page Not Found', 'jnbcoffee' ) . ' | ' . $site_name ) . "\">\n";
		echo '<meta name="twitter:description" content="' . esc_attr( __( 'The page you are looking for does not exist.', 'jnbcoffee' ) . ' ' . $site_name . ' | ' . $tagline ) . "\">\n";
		echo '<meta name="twitter:image" content="' . esc_url( jnbcoffee_setting( 'schema_image', jnbcoffee_asset( 'hero.jpg' ) ) ) . "\">\n";
		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => array( array( '@type' => 'WebPage', '@id' => home_url( '/#webpage' ), 'url' => home_url( '/' ), 'name' => __( 'Page Not Found', 'jnbcoffee' ) . ' | ' . $site_name, 'isPartOf' => array( '@id' => home_url( '/#website' ) ) ) ) ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
		return;
	}
	$post_id = is_singular() ? get_queried_object_id() : 0;
	$title   = $post_id ? jnbcoffee_get_seo_value( $post_id, 'seo_title', wp_get_document_title() ) : wp_get_document_title();
	$desc    = '';
	if ( $post_id ) {
		$desc = jnbcoffee_get_seo_value( $post_id, 'seo_description' );
		if ( ! $desc ) {
			$desc = has_excerpt( $post_id ) ? get_the_excerpt( $post_id ) : wp_trim_words( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ), 28 );
		}
	}
	if ( ! $desc ) {
		$desc = jnbcoffee_setting( 'global_seo_description', get_bloginfo( 'description' ) );
	}
	$request_path = isset( $wp->request ) ? $wp->request : '';
	$url          = $post_id ? get_permalink( $post_id ) : home_url( $request_path );
	$canonical = $post_id ? jnbcoffee_get_seo_value( $post_id, 'seo_canonical', $url ) : trailingslashit( $url );
	$image     = $post_id ? jnbcoffee_get_seo_value( $post_id, 'seo_image' ) : '';
	if ( ! $image && $post_id && has_post_thumbnail( $post_id ) ) {
		$image = get_the_post_thumbnail_url( $post_id, 'large' );
	}
	if ( ! $image && $post_id ) {
		$hero_img = get_post_meta( $post_id, '_jnb_hero_image', true );
		if ( $hero_img && filter_var( $hero_img, FILTER_VALIDATE_URL ) ) {
			$image = $hero_img;
		}
	}
	if ( ! $image ) {
		$image = jnbcoffee_setting( 'schema_image', jnbcoffee_asset( 'hero.jpg' ) );
	}
	if ( jnbcoffee_should_noindex_current_request() || ( is_archive() && is_paged() ) ) {
		echo "<meta name=\"robots\" content=\"noindex,follow\">\n";
	} elseif ( $post_id && '1' === get_post_meta( $post_id, '_jnb_seo_noindex', true ) ) {
		echo "<meta name=\"robots\" content=\"noindex,nofollow\">\n";
	}
	echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $desc ) ) . "\">\n";
	echo '<link rel="canonical" href="' . esc_url( $canonical ) . "\">\n";
	echo '<link rel="alternate" hreflang="' . esc_attr( get_locale() ) . '" href="' . esc_url( $canonical ) . "\">\n";
	echo '<meta property="og:locale" content="' . esc_attr( get_locale() ) . "\">\n";
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . "\">\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . "\">\n";
	echo '<meta property="og:description" content="' . esc_attr( wp_strip_all_tags( $desc ) ) . "\">\n";
	echo '<meta property="og:type" content="' . esc_attr( is_singular() ? 'article' : 'website' ) . "\">\n";
	echo '<meta property="og:url" content="' . esc_url( $canonical ) . "\">\n";
	if ( $post_id ) {
		echo '<meta property="article:published_time" content="' . esc_attr( get_the_date( 'c', $post_id ) ) . "\">\n";
		echo '<meta property="article:modified_time" content="' . esc_attr( get_the_modified_date( 'c', $post_id ) ) . "\">\n";
	}
	echo '<meta property="og:image" content="' . esc_url( $image ) . "\">\n";
	echo '<meta property="og:image:width" content="1200">' . "\n";
	echo '<meta property="og:image:height" content="630">' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="twitter:site" content="' . esc_attr( jnbcoffee_setting( 'twitter_handle', '@jnbcoffee' ) ) . '">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . "\">\n";
	echo '<meta name="twitter:description" content="' . esc_attr( wp_strip_all_tags( $desc ) ) . "\">\n";
	echo '<meta name="twitter:image" content="' . esc_url( $image ) . "\">\n";
	$keywords = $post_id ? jnbcoffee_get_seo_value( $post_id, 'seo_focus_keyword', jnbcoffee_setting( 'seo_keywords' ) ) : jnbcoffee_setting( 'seo_keywords' );
	if ( $keywords ) {
		echo '<meta name="keywords" content="' . esc_attr( wp_strip_all_tags( $keywords ) ) . "\">\n";
	}
	jnbcoffee_output_schema_json( $post_id, $title, $desc, $canonical, $image );
}
add_action( 'wp_head', 'jnbcoffee_output_seo_tags', 2 );

function jnbcoffee_output_favicon() {
	$icon = jnbcoffee_setting( 'favicon' );
	if ( $icon && filter_var( $icon, FILTER_VALIDATE_URL ) ) {
		echo '<link rel="icon" href="' . esc_url( $icon ) . '" sizes="any">' . "\n";
		echo '<link rel="apple-touch-icon" href="' . esc_url( $icon ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'jnbcoffee_output_favicon', 1 );

function jnbcoffee_sitemap_rewrite() {
	add_rewrite_rule( '^sitemap_index\.xml$', 'index.php?jnb_sitemap=index', 'top' );
	add_rewrite_rule( '^([a-z0-9_-]+)-sitemap\.xml$', 'index.php?jnb_sitemap=$matches[1]', 'top' );
}
add_action( 'init', 'jnbcoffee_sitemap_rewrite' );

function jnbcoffee_sitemap_query_vars( $vars ) {
	$vars[] = 'jnb_sitemap';
	return $vars;
}
add_filter( 'query_vars', 'jnbcoffee_sitemap_query_vars' );

function jnbcoffee_handle_sitemap() {
	$sitemap_type = get_query_var( 'jnb_sitemap' );
	if ( ! $sitemap_type ) {
		return;
	}
	$home_url   = home_url( '/' );
	$site_name  = get_bloginfo( 'name' );
	$public_types = array(
		'page' => get_post_type_object( 'page' ),
		'post' => get_post_type_object( 'post' ),
	);
	if ( 'index' === $sitemap_type ) {
		header( 'Content-Type: application/xml; charset=UTF-8' );
		echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
		echo '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
		foreach ( $public_types as $pt => $obj ) {
			if ( ! $obj ) {
				continue;
			}
			$count = wp_count_posts( $pt );
			$pub   = isset( $count->publish ) ? intval( $count->publish ) : 0;
			if ( $pub > 0 ) {
				echo "\t<sitemap>\n";
				echo "\t\t<loc>" . esc_url( $home_url . $pt . '-sitemap.xml' ) . "</loc>\n";
				echo "\t\t<lastmod>" . esc_html( current_time( 'c' ) ) . "</lastmod>\n";
				echo "\t</sitemap>\n";
			}
		}
		echo '</sitemapindex>' . "\n";
		exit;
	}
	$post_type = $sitemap_type;
	$suffix = '-sitemap';
	if ( substr( $post_type, -strlen( $suffix ) ) === $suffix ) {
		$post_type = substr( $post_type, 0, -8 );
	}
	if ( ! post_type_exists( $post_type ) ) {
		wp_die( 'Invalid sitemap.', '', array( 'response' => 404 ) );
	}
	if ( ! in_array( $post_type, array( 'page', 'post' ), true ) ) {
		wp_die( 'Invalid sitemap.', '', array( 'response' => 404 ) );
	}
	$posts = get_posts( array(
		'post_type'      => $post_type,
		'post_status'    => 'publish',
		'posts_per_page' => 50000,
		'orderby'        => 'modified',
		'order'          => 'DESC',
	) );
	header( 'Content-Type: application/xml; charset=UTF-8' );
	echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
	echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
	if ( 'page' === $post_type ) {
		echo "\t<url>\n\t\t<loc>" . esc_url( $home_url ) . "</loc>\n\t\t<priority>1.0</priority>\n\t</url>\n";
	}
	foreach ( $posts as $p ) {
		if ( in_array( $p->post_name, array( 'hello-world', 'sample-page', 'cooking-as-a-whole-package-item-like-it-did', 'cooking-as-a-whole-package-item-like-it-did-2' ), true ) ) {
			continue;
		}
		if ( '1' === get_post_meta( $p->ID, '_jnb_seo_noindex', true ) ) {
			continue;
		}
		$permalink = get_permalink( $p->ID );
		if ( ! $permalink ) {
			continue;
		}
		echo "\t<url>\n";
		echo "\t\t<loc>" . esc_url( $permalink ) . "</loc>\n";
		echo "\t\t<lastmod>" . esc_html( get_the_modified_date( 'c', $p->ID ) ) . "</lastmod>\n";
		echo "\t\t<changefreq>monthly</changefreq>\n";
		echo "\t\t<priority>" . ( 'page' === $post_type ? '0.8' : '0.6' ) . "</priority>\n";
		echo "\t</url>\n";
	}
	echo '</urlset>' . "\n";
	exit;
}
add_action( 'template_redirect', 'jnbcoffee_handle_sitemap' );

function jnbcoffee_register_sitemap_tag() {
	add_rewrite_tag( '%jnb_sitemap%', '([^&]+)' );
}
add_action( 'init', 'jnbcoffee_register_sitemap_tag', 1 );

function jnbcoffee_robots_txt( $output, $public ) {
	if ( ! $public ) {
		return $output;
	}
	$site_url = home_url( '/' );
	$sitemap  = $site_url . 'sitemap_index.xml';
	$output  = "# J&B Coffee Custom robots.txt\n";
	$output .= "User-agent: *\n";
	$output .= "Disallow: /wp-admin/\n";
	$output .= "Disallow: /wp-includes/\n";
	$output .= "Disallow: /cgi-bin/\n";
	$output .= "Allow: /wp-content/uploads/\n";
	$output .= "Allow: /wp-includes/js/\n";
	$output .= "Allow: /wp-includes/css/\n";
	$output .= "Sitemap: " . $sitemap . "\n";
	return $output;
}
add_filter( 'robots_txt', 'jnbcoffee_robots_txt', 10, 2 );

function jnbcoffee_pagination_rel_links() {
	if ( ! is_singular() ) {
		global $wp_query;
		$max = $wp_query->max_num_pages;
		$paged = get_query_var( 'paged' ) ? (int) get_query_var( 'paged' ) : 1;
		if ( $paged > 1 ) {
			echo '<link rel="prev" href="' . esc_url( get_pagenum_link( $paged - 1 ) ) . "\">\n";
		}
		if ( $paged < $max ) {
			echo '<link rel="next" href="' . esc_url( get_pagenum_link( $paged + 1 ) ) . "\">\n";
		}
	}
}
add_action( 'wp_head', 'jnbcoffee_pagination_rel_links', 3 );

function jnbcoffee_og_article_tags() {
	if ( ! is_singular( 'post' ) ) {
		return;
	}
	$post_id = get_queried_object_id();
	$author  = get_the_author_meta( 'display_name', get_post_field( 'post_author', $post_id ) );
	if ( $author ) {
		echo '<meta property="article:author" content="' . esc_attr( $author ) . "\">\n";
	}
	$cats = get_the_category( $post_id );
	if ( $cats ) {
		$names = array();
		foreach ( $cats as $c ) {
			$names[] = $c->name;
		}
		echo '<meta property="article:section" content="' . esc_attr( implode( ', ', $names ) ) . "\">\n";
	}
}
add_action( 'wp_head', 'jnbcoffee_og_article_tags', 2 );

function jnbcoffee_verification_meta() {
	$google = jnbcoffee_setting( 'google_verification', '' );
	if ( $google ) {
		echo '<meta name="google-site-verification" content="' . esc_attr( $google ) . "\">\n";
	}
	$bing = jnbcoffee_setting( 'bing_verification', '' );
	if ( $bing ) {
		echo '<meta name="msvalidate.01" content="' . esc_attr( $bing ) . "\">\n";
	}
}
add_action( 'wp_head', 'jnbcoffee_verification_meta', 1 );

function jnbcoffee_schema_type_for_post( $post_id ) {
	$manual = $post_id ? get_post_meta( $post_id, '_jnb_seo_schema_type', true ) : '';
	if ( $manual ) {
		return $manual;
	}
	if ( ! $post_id ) {
		return 'WebSite';
	}
	$type = get_post_type( $post_id );
	if ( 'menu_item' === $type ) {
		return 'Product';
	}
	if ( 'faq' === $type ) {
		return 'FAQPage';
	}
	if ( 'team_member' === $type ) {
		return 'Person';
	}
	if ( 'post' === $type ) {
		return 'Article';
	}
	return 'WebPage';
}

function jnbcoffee_output_schema_json( $post_id, $title, $desc, $canonical, $image ) {
	$lang        = get_bloginfo( 'language' );
	$business_id = home_url( '/#business' );
	$website_id  = home_url( '/#website' );
	$breadcrumb_id = home_url( '/#breadcrumb' );
	$schema_logo = jnbcoffee_setting( 'footer_logo' );
	if ( ! $schema_logo ) {
		$schema_logo = get_site_icon_url();
	}
	if ( ! $schema_logo ) {
		$logo_id = get_theme_mod( 'custom_logo' );
		if ( $logo_id ) {
			$schema_logo = wp_get_attachment_image_url( $logo_id, 'full' );
		}
	}
	if ( ! $schema_logo ) {
		$schema_logo = jnbcoffee_asset( 'logo.png' );
	}
	$maps_url = jnbcoffee_setting( 'google_map_url', 'https://maps.app.goo.gl/example' );
	$business    = array(
		'@type'      => array( 'CafeOrCoffeeShop', 'FoodEstablishment', 'LocalBusiness', 'TrainingSchool' ),
		'@id'        => $business_id,
		'name'       => jnbcoffee_setting( 'brand_name', get_bloginfo( 'name' ) ),
		'url'        => home_url( '/' ),
		'image'      => jnbcoffee_setting( 'schema_image', jnbcoffee_asset( 'hero.jpg' ) ),
		'logo'       => $schema_logo,
		'telephone'  => jnbcoffee_setting( 'phone', '+977 984-5641441' ),
		'email'      => jnbcoffee_setting( 'email', get_option( 'admin_email' ) ),
		'priceRange' => jnbcoffee_setting( 'schema_price_range', 'NPR 150 - NPR 750' ),
		'servesCuisine' => array_map( 'trim', explode( ',', jnbcoffee_setting( 'schema_serves', 'Coffee, Bakery, Breakfast' ) ) ),
		'sameAs'     => array_filter( array(
			jnbcoffee_setting( 'facebook' ),
			jnbcoffee_setting( 'instagram' ),
		) ),
		'hasMap'     => $maps_url,
		'areaServed' => 'Hetauda, Makwanpur, Nepal',
		'knowsAbout' => array(
			'Specialty Coffee Brewing',
			'Cardamom Signature Latte',
			'Barista Training',
			'Latte Art',
			'Homemade Bakery & Cakes',
			'Event Hosting in Hetauda',
		),
		'foundingDate'     => '2019',
		'foundingLocation' => array( '@type' => 'Place', 'address' => array( '@type' => 'PostalAddress', 'addressLocality' => 'Hetauda', 'addressRegion' => 'Bagmati Province', 'addressCountry' => 'NP' ) ),
		'founder'          => array(
			array( '@type' => 'Person', 'name' => 'Jagdish Bidari' ),
		),
		'description' => 'J&B Coffee is a specialty coffee shop and barista training center in Hetauda, Nepal. Founded in 2019 by Jagdish Bidari, we serve specialty espresso, cold brew, signature cardamom lattes, homemade cakes, and host events.',
		'openingHoursSpecification' => array(
			array( '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ), 'opens' => jnbcoffee_setting( 'schema_weekday_open', '07:00' ), 'closes' => jnbcoffee_setting( 'schema_weekday_close', '20:00' ) ),
			array( '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => 'Saturday', 'opens' => jnbcoffee_setting( 'schema_saturday_open', '08:00' ), 'closes' => jnbcoffee_setting( 'schema_saturday_close', '21:00' ) ),
			array( '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => 'Sunday', 'opens' => jnbcoffee_setting( 'schema_sunday_open', '08:00' ), 'closes' => jnbcoffee_setting( 'schema_sunday_close', '20:00' ) ),
		),
		'address'    => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => jnbcoffee_setting( 'schema_street', jnbcoffee_setting( 'address', 'Hetauda, Makwanpur' ) ),
			'addressLocality' => jnbcoffee_setting( 'schema_city', 'Hetauda' ),
			'addressRegion'   => jnbcoffee_setting( 'schema_region', 'Bagmati Province' ),
			'postalCode'      => jnbcoffee_setting( 'schema_postcode', '44107' ),
			'addressCountry'  => jnbcoffee_setting( 'schema_country', 'NP' ),
		),
		'geo'        => array( '@type' => 'GeoCoordinates', 'latitude' => jnbcoffee_setting( 'schema_latitude', '27.4284' ), 'longitude' => jnbcoffee_setting( 'schema_longitude', '85.0322' ) ),
		'contactPoint' => array(
			'@type'       => 'ContactPoint',
			'telephone'   => jnbcoffee_setting( 'phone', '+977 984-5641441' ),
			'contactType' => 'customer service',
			'areaServed'  => 'NP',
		),
		'potentialAction' => array(
			'@type' => 'OrderAction',
			'target' => array(
				'@type'       => 'EntryPoint',
				'urlTemplate' => home_url( '/contact/' ),
				'inLanguage'  => $lang,
			),
			'description' => 'Contact J&B Coffee for orders, inquiries, and event bookings.',
		),
	);
	$reviews = get_posts( array( 'post_type' => 'review', 'posts_per_page' => -1, 'fields' => 'ids', 'meta_key' => '_jnb_rating', 'meta_value_num' => 0, 'meta_compare' => '>' ) );
	if ( ! empty( $reviews ) ) {
		$ratings = array();
		foreach ( $reviews as $rid ) {
			$r = floatval( get_post_meta( $rid, '_jnb_rating', true ) );
			if ( $r > 0 ) { $ratings[] = $r; }
		}
		if ( count( $ratings ) >= 2 ) {
			$business['aggregateRating'] = array(
				'@type'       => 'AggregateRating',
				'ratingValue' => round( array_sum( $ratings ) / count( $ratings ), 1 ),
				'bestRating'  => '5',
				'worstRating' => '1',
				'ratingCount' => count( $ratings ),
			);
		}
	}
	$website     = array(
		'@type'       => 'WebSite',
		'@id'         => $website_id,
		'url'         => home_url( '/' ),
		'name'        => get_bloginfo( 'name' ),
		'inLanguage'  => $lang,
		'description' => jnbcoffee_setting( 'global_seo_description', get_bloginfo( 'description' ) ),
		'publisher'   => array( '@id' => $business_id ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => home_url( '/?s={search_term_string}' ),
			'query-input' => 'required name=search_term_string',
		),
	);

	$breadcrumb_elements = array(
		array( '@type' => 'ListItem', 'position' => 1, 'name' => get_bloginfo( 'name' ), 'item' => array( '@id' => home_url( '/' ) ) ),
	);
	$is_front = $post_id && (int) $post_id === (int) get_option( 'page_on_front' );
	if ( $post_id && ! $is_front ) {
		$breadcrumb_elements[] = array(
			'@type'    => 'ListItem',
			'position' => 2,
			'name'     => wp_strip_all_tags( get_the_title( $post_id ) ),
			'item'     => array( '@id' => $canonical . '#schema' ),
		);
	}

				$speakable = $is_front ? array(
		'@type' => 'SpeakableSpecification',
		'cssSelector' => array( '.speakable-summary', '.hero-content p', '.section-copy p:first-of-type' ),
	) : array();

	$article_extra = array();
	if ( $post_id && 'Article' === jnbcoffee_schema_type_for_post( $post_id ) ) {
		$author_id   = get_post_field( 'post_author', $post_id );
		$author_name = get_the_author_meta( 'display_name', $author_id );
		$content_raw = get_post_field( 'post_content', $post_id );
		$word_count  = str_word_count( wp_strip_all_tags( $content_raw ) );
		$article_extra = array(
			'author'          => array( '@type' => 'Person', 'name' => $author_name, 'url' => get_author_posts_url( $author_id ) ),
			'publisher'       => array( '@id' => $business_id ),
			'datePublished'   => get_the_date( 'c', $post_id ),
			'dateModified'    => get_the_modified_date( 'c', $post_id ),
			'wordCount'       => $word_count,
			'headline'        => wp_strip_all_tags( $title ),
		);
	}

	$schema = array(
		'@context' => 'https://schema.org',
		'@graph'   => array_merge(
			array( $business, $website ),
			array(
				array(
					'@type'           => 'BreadcrumbList',
					'@id'             => $breadcrumb_id,
					'itemListElement' => $breadcrumb_elements,
				),
			),
			$is_front ? array( $speakable ) : array(),
			$post_id ? array(
				array_merge(
					array(
						'@type'       => jnbcoffee_schema_type_for_post( $post_id ),
						'@id'         => $canonical . '#schema',
						'url'         => $canonical,
						'name'        => wp_strip_all_tags( $title ),
						'description' => wp_strip_all_tags( $desc ),
						'inLanguage'  => $lang,
						'image'       => $image,
						'isPartOf'    => array( '@id' => $website_id ),
						'breadcrumb'  => array( '@id' => $breadcrumb_id ),
						'mainEntityOfPage' => array( '@id' => $canonical . '#schema' ),
					),
					'Product' === jnbcoffee_schema_type_for_post( $post_id ) ? ( ( $price_raw = get_post_meta( $post_id, '_jnb_price', true ) ) ? array(
						'offers' => array(
							'@type'         => 'Offer',
							'price'         => preg_replace( '/[^0-9.]/', '', $price_raw ),
							'priceCurrency' => 'NPR',
						),
					) : array() ) : array(),
					'FAQPage' === jnbcoffee_schema_type_for_post( $post_id ) ? array(
						'mainEntity' => array(
							array(
								'@type'          => 'Question',
								'name'           => get_the_title( $post_id ),
								'acceptedAnswer' => array(
									'@type' => 'Answer',
									'text'  => wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ),
								),
							),
						),
					) : array(),
					! empty( $article_extra ) ? $article_extra : array()
				),
			) : ( ! is_404() ? array(
				array(
					'@type'           => 'CollectionPage',
					'@id'             => $canonical . '#schema',
					'url'             => $canonical,
					'name'            => wp_strip_all_tags( $title ),
					'description'     => wp_strip_all_tags( $desc ),
					'inLanguage'      => $lang,
					'isPartOf'        => array( '@id' => $website_id ),
					'breadcrumb'      => array( '@id' => $breadcrumb_id ),
					'mainEntityOfPage'=> array( '@id' => $canonical . '#schema' ),
				),
			) : array() )
		),
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}



function jnbcoffee_menu_item_filters() {
	global $typenow;
	if ( ! isset( $typenow ) || 'menu_item' !== $typenow ) {
		return;
	}
	wp_dropdown_categories(
		array(
			'show_option_all' => __( 'All Menu Categories', 'jnbcoffee' ),
			'taxonomy'        => 'menu_category',
			'name'            => 'menu_category',
			'orderby'         => 'name',
			'selected'        => isset( $_GET['menu_category'] ) ? sanitize_text_field( wp_unslash( $_GET['menu_category'] ) ) : '',
			'hierarchical'    => true,
			'value_field'     => 'slug',
		)
	);
}
add_action( 'restrict_manage_posts', 'jnbcoffee_menu_item_filters' );

function jnbcoffee_menu_item_admin_query_guard( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'edit-menu_item' !== $screen->id ) {
		return;
	}
	$query->set( 'post_type', 'menu_item' );
	if ( isset( $_GET['menu_category'] ) ) {
		$menu_category = sanitize_title( wp_unslash( $_GET['menu_category'] ) );
		if ( $menu_category ) {
			$query->set(
				'tax_query',
				array(
					array(
						'taxonomy' => 'menu_category',
						'field'    => 'slug',
						'terms'    => $menu_category,
					),
				)
			);
		}
	}
}
add_action( 'pre_get_posts', 'jnbcoffee_menu_item_admin_query_guard', 1 );







function jnbcoffee_insert_post_once( $post_type, $title, $content, $meta = array(), $terms = array(), $image = '' ) {
	$existing = get_posts( array( 'name' => sanitize_title( $title ), 'post_type' => $post_type, 'post_status' => 'publish', 'posts_per_page' => 1, 'fields' => 'ids' ) );
	if ( $existing ) {
		return (int) $existing[0];
	}
	$post_id = wp_insert_post(
		array(
			'post_title'   => $title,
			'post_content' => $content,
			'post_status'  => 'publish',
			'post_type'    => $post_type,
		)
	);
	if ( ! is_wp_error( $post_id ) && $post_id ) {
		foreach ( $meta as $key => $value ) {
			update_post_meta( $post_id, '_jnb_' . sanitize_key( $key ), $value );
		}
		foreach ( $terms as $taxonomy => $term ) {
			wp_set_object_terms( $post_id, $term, $taxonomy );
		}
			if ( $image ) {
				update_post_meta( $post_id, '_jnb_fallback_image', $image );
			}
	}
	return $post_id;
}

function jnbcoffee_insert_blog_once( $title, $slug, $content, $seo_title, $seo_description, $focus_keyword, $image = 'hero.jpg' ) {
	$existing = get_posts( array( 'name' => sanitize_title( $slug ), 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 1, 'fields' => 'ids' ) );
	$blog_data = array(
		'title'           => $title,
		'slug'            => $slug,
		'content'         => $content,
		'excerpt'         => $seo_description,
		'seo_title'       => $seo_title . ' - ' . get_bloginfo( 'name' ),
		'seo_description' => $seo_description,
		'keywords'        => $focus_keyword,
		'category'        => 'Hetauda Coffee Guide',
	);
	if ( function_exists( 'jnbcoffee_prepare_blog_content_for_seo_skill' ) ) {
		$content = jnbcoffee_prepare_blog_content_for_seo_skill( $blog_data );
	}
	if ( $existing ) {
		if ( function_exists( 'jnbcoffee_blog_skill_meta' ) ) {
			wp_update_post( array( 'ID' => (int) $existing[0], 'post_content' => $content, 'post_excerpt' => $seo_description ) );
			jnbcoffee_blog_skill_meta( (int) $existing[0], $blog_data );
		}
		return (int) $existing[0];
	}
	$post_id = wp_insert_post(
		array(
			'post_title'   => $title,
			'post_name'    => sanitize_title( $slug ),
			'post_content' => $content,
			'post_excerpt' => $seo_description,
			'post_status'  => 'publish',
			'post_type'    => 'post',
		)
	);
	if ( ! is_wp_error( $post_id ) && $post_id ) {
		if ( function_exists( 'jnbcoffee_blog_skill_meta' ) ) {
			jnbcoffee_blog_skill_meta( $post_id, $blog_data );
		} else {
			update_post_meta( $post_id, '_jnb_seo_title', $seo_title . ' - ' . get_bloginfo( 'name' ) );
			update_post_meta( $post_id, '_jnb_seo_description', $seo_description );
			update_post_meta( $post_id, '_jnb_seo_focus_keyword', $focus_keyword );
			update_post_meta( $post_id, '_jnb_seo_schema_type', 'Article' );
		}
		update_post_meta( $post_id, '_jnb_fallback_image', $image );
		wp_set_object_terms( $post_id, array( 'Hetauda Coffee Guide' ), 'category', false );
		stick_post( $post_id );
	}
	return $post_id;
}

function jnbcoffee_find_page_for_slug( $slug, $fallback_slug = '' ) {
	$slugs = array_filter( array( sanitize_title( $slug ), sanitize_title( $fallback_slug ) ) );
	foreach ( $slugs as $page_slug ) {
		$pages = get_posts(
			array(
				'name'           => $page_slug,
				'post_type'      => 'page',
				'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		if ( $pages ) {
			return (int) $pages[0];
		}
	}
	return 0;
}

function jnbcoffee_repair_core_page( $key, $data ) {
	$fallback_slug = 'story' === $key ? 'story' : '';
	$page_id       = jnbcoffee_find_page_for_slug( $data[3], $fallback_slug );

	if ( ! $page_id ) {
		$page_id = wp_insert_post(
			array(
				'post_title'   => $data[0],
				'post_name'    => $data[3],
				'post_content' => $data[2],
				'post_status'  => 'publish',
				'post_type'    => 'page',
			)
		);
	}

	if ( ! $page_id || is_wp_error( $page_id ) ) {
		return 0;
	}

	wp_update_post(
		array(
			'ID'           => $page_id,
			'post_title'   => $data[0],
			'post_name'    => $data[3],
			'post_status'  => 'publish',
			'post_type'    => 'page',
		)
	);

	if ( $data[1] ) {
		update_post_meta( $page_id, '_wp_page_template', $data[1] );
	}

	set_theme_mod( 'jnbcoffee_page_' . $key, $page_id );
	return (int) $page_id;
}

function jnbcoffee_allowed_svg() {
	return array(
		'svg'    => array( 'width' => true, 'height' => true, 'viewbox' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'xmlns' => true, 'role' => true, 'aria-hidden' => true ),
		'circle' => array( 'cx' => true, 'cy' => true, 'r' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true ),
		'path'   => array( 'd' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true ),
		'rect'   => array( 'x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true, 'ry' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true ),
		'line'   => array( 'x1' => true, 'y1' => true, 'x2' => true, 'y2' => true, 'stroke' => true, 'stroke-width' => true ),
	);
}

function jnbcoffee_event_icon_svg( $name = '' ) {
	$icons = array(
		'party-popper' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="2"/><path d="M12 2v2m0 16v2m10-10h-2M4 12H2m15.07-7.07-1.41 1.41M8.34 17.66l-1.41 1.41m10.73 0-1.41-1.41M6.34 6.34 4.93 4.93"/><path d="M15 12a3 3 0 1 1-6 0"/></svg>',
		'heart'        => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M19 14c1.5-1.5 2.5-3 2.5-5A4.5 4.5 0 0 0 12 5.5 4.5 4.5 0 0 0 2.5 9c0 2 1 3.5 2.5 5L12 22z"/></svg>',
		'briefcase'    => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/><line x1="12" y1="12" x2="12.01" y2="12"/></svg>',
		'baby'         => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><path d="M12 6v2m0 4v2m3-4a3 3 0 0 0-6 0"/></svg>',
		'users'        => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
	);
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="2" x2="6" y2="4"/><line x1="10" y1="2" x2="10" y2="4"/><line x1="14" y1="2" x2="14" y2="4"/></svg>';
}

function jnbcoffee_activate_demo() {
	jnbcoffee_register_content_types();
	$pages = array(
		'home'     => array( 'Home', '', '', 'home' ),
		'story'    => array( 'Our Story', 'page-story.php', 'J&B Coffee started as a conversation between two friends who wanted a Hetauda cafe that felt warm, creative, and exacting about coffee.', 'our-story' ),
		'menu'     => array( 'Menu', 'page-menu.php', 'Specialty coffee, decadent cakes, and wholesome food crafted from scratch.', 'menu' ),
		'contact'  => array( 'Contact', 'page-contact.php', 'Questions, bookings, catering, and hello notes are welcome here.', 'contact' ),
		'events'   => array( 'Events', 'page-events.php', 'Your special moments deserve a beautiful backdrop. Let J&B Coffee make it unforgettable.', 'events' ),
		'franchise' => array( 'Franchise', 'page-franchise.php', 'Bring Hetauda favorite coffee shop experience to your community. Own a J&B Coffee franchise today.', 'franchise' ),
		'training'  => array( 'Training', 'page-training.php', 'Learn the art of specialty coffee at J&B Coffee. Join our barista training program in Hetauda, Nepal.', 'training' ),
	);
	$page_ids = array();
	foreach ( $pages as $key => $data ) {
		$page_id = jnbcoffee_repair_core_page( $key, $data );
		if ( $page_id ) {
			$page_ids[ $key ] = $page_id;
		}
	}
	$page_display = array(
		'home'      => array( 'Welcome to J&B Coffee', "Hetauda's warm neighborhood coffee house blending Nepali hospitality with specialty coffee culture.", 'Explore Menu', isset( $page_ids['menu'] ) ? get_permalink( $page_ids['menu'] ) : home_url( '/menu/' ) ),
		'menu'      => array( 'What We Serve', 'Specialty coffee, decadent cakes, and wholesome food - all crafted from scratch.', 'Make a Reservation', isset( $page_ids['contact'] ) ? get_permalink( $page_ids['contact'] ) : home_url( '/contact/' ) ),
		'franchise' => array( 'Own a J&B Coffee', 'Bring Hetauda favorite coffee shop experience to your community. Start your franchise journey today.', 'Inquire Now', isset( $page_ids['contact'] ) ? get_permalink( $page_ids['contact'] ) : home_url( '/contact/' ) ),
		'training'  => array( 'Learn With Us', 'Professional training programs in hospitality, culinary arts, and barista skills in Hetauda, Nepal.', 'Enroll Now', isset( $page_ids['contact'] ) ? get_permalink( $page_ids['contact'] ) : home_url( '/contact/' ) ),
		'contact'   => array( 'Say Hello', "Have a question, feedback, or just want to say hi? We'd love to hear from you.", 'Call Now', 'tel:' . preg_replace( '/[^0-9+]/', '', jnbcoffee_setting( 'phone', '+977 984-5641441' ) ) ),
	);
	foreach ( $page_display as $key => $display ) {
		if ( ! empty( $page_ids[ $key ] ) ) {
			update_post_meta( $page_ids[ $key ], '_jnb_hero_eyebrow', $display[0] );
			update_post_meta( $page_ids[ $key ], '_jnb_hero_subtitle', $display[1] );
			update_post_meta( $page_ids[ $key ], '_jnb_cta_label', $display[2] );
			update_post_meta( $page_ids[ $key ], '_jnb_cta_url', $display[3] );
			$site_name = get_bloginfo( 'name' );
			update_post_meta( $page_ids[ $key ], '_jnb_seo_title', get_the_title( $page_ids[ $key ] ) . ' - ' . $site_name );
			update_post_meta( $page_ids[ $key ], '_jnb_seo_description', $display[1] );
			update_post_meta( $page_ids[ $key ], '_jnb_seo_focus_keyword', $key . ' ' . $site_name );
			update_post_meta( $page_ids[ $key ], '_jnb_seo_schema_type', 'WebPage' );
		}
	}
	if ( ! empty( $page_ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['home'] );
	}
	update_option( 'permalink_structure', '/%postname%/' );

	$menu_object = wp_get_nav_menu_object( 'J&B Main Menu' );
	if ( $menu_object ) {
		wp_delete_nav_menu( $menu_object->term_id );
	}
	$menu_id = wp_create_nav_menu( 'J&B Main Menu' );
	foreach ( array( 'home', 'menu', 'franchise', 'training', 'contact' ) as $key ) {
		if ( ! empty( $page_ids[ $key ] ) ) {
			wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => get_the_title( $page_ids[ $key ] ), 'menu-item-object' => 'page', 'menu-item-object-id' => $page_ids[ $key ], 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
		}
	}
	$locations            = get_theme_mod( 'nav_menu_locations', array() );
	$locations['primary'] = $menu_id;
	$locations['footer']  = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );

	$menu_items = array(
		array( 'Espresso', 'Pure, concentrated, short and powerful.', 'Rs. 180', 'Espresso Drinks', '', 'Single or double shot available. Origin: blend of Ethiopian and Brazilian beans. Dairy-free.', 'latte.jpg' ),
		array( 'Americano', 'Espresso pulled long with hot water.', 'Rs. 200', 'Espresso Drinks', '', 'Served black. Request a splash of milk anytime. Dairy-free by default.', 'latte.jpg' ),
		array( 'Flat White', 'Ristretto shots with velvety microfoam.', 'Rs. 240', 'Espresso Drinks', 'Popular', 'Available with oat, almond, or soy milk. Stronger than a latte with a silkier texture.', 'latte.jpg' ),
		array( 'Cappuccino', 'Equal parts espresso, steamed milk, and foam.', 'Rs. 230', 'Espresso Drinks', '', 'Classic Italian ratio. Ask for a dry cap or wet cap. Plant milk available.', 'latte.jpg' ),
		array( 'Cortado', 'Double shot balanced with equal warm milk.', 'Rs. 220', 'Espresso Drinks', '', 'Spanish-origin small drink. Less milk than a latte, more than a macchiato.', 'latte.jpg' ),
		array( 'J&B Signature Latte', 'House blend with cardamom-kissed microfoam.', 'Rs. 280', 'Espresso Drinks', 'Signature', 'Our most-loved drink. Cardamom is hand-ground fresh each morning. Oat milk recommended.', 'latte.jpg' ),
		array( 'Rose Chai Latte', 'Masala chai with rose water and oat milk.', 'Rs. 260', 'Espresso Drinks', 'Bestseller', 'Vegan. Made with Nepali black tea, house spice blend, rose water, and oat milk. No espresso.', 'latte.jpg' ),
		array( 'Dirty Matcha', 'Ceremonial matcha with a double espresso shot.', 'Rs. 300', 'Espresso Drinks', '', 'Ceremonial-grade matcha layered over a double ristretto. Vegan with oat milk.', 'latte.jpg' ),

		array( 'Cold Brew Nectar', '18-hour cold brew, naturally sweet.', 'Rs. 320', 'Cold Drinks', 'Bestseller', 'Steeped for 18 hours in filtered cold water. Served over large ice cubes. Dairy-free.', 'hero.jpg' ),
		array( 'Iced Caramel Latte', 'Espresso, caramel, milk over ice.', 'Rs. 290', 'Cold Drinks', '', 'Made with house-made salted caramel sauce. Available with oat or almond milk.', 'hero.jpg' ),
		array( 'Iced Matcha Latte', 'Ceremonial matcha, oat milk, over ice.', 'Rs. 280', 'Cold Drinks', 'Popular', 'Vegan. Oat milk is our default for this drink. Add a shot of espresso to make it dirty.', 'hero.jpg' ),
		array( 'Cold Brew Tonic', 'Cold brew over sparkling water with citrus.', 'Rs. 340', 'Cold Drinks', '', 'Cold brew poured over tonic water with a twist of lemon. Surprisingly refreshing. Dairy-free.', 'hero.jpg' ),
		array( 'Mango Cold Brew', 'House cold brew with Nepali mango syrup.', 'Rs. 350', 'Cold Drinks', 'Seasonal', 'Available May-August with fresh local Nepali mangoes. Dairy-free and vegan.', 'hero.jpg' ),
		array( 'Strawberry Milk', 'Fresh strawberry syrup with steamed milk.', 'Rs. 250', 'Cold Drinks', '', 'No coffee. Strawberry compote made in-house with seasonal berries. Great for kids too.', 'hero.jpg' ),

		array( 'Nepali Black Tea', 'Single-origin Ilam black tea, brewed to order.', 'Rs. 160', 'Teas & Infusions', '', "Sourced directly from Ilam, Nepal's premier tea region. Served with milk on the side.", 'ambiance.jpg' ),
		array( 'Masala Chai', 'House spice blend with full-cream milk.', 'Rs. 180', 'Teas & Infusions', 'Bestseller', 'Cardamom, cinnamon, ginger, cloves, and black pepper simmered fresh each batch.', 'ambiance.jpg' ),
		array( 'Mint Green Tea', 'Japanese sencha with fresh garden mint.', 'Rs. 200', 'Teas & Infusions', '', 'Brewed gently to preserve sweetness. Mint is grown in our kitchen garden.', 'ambiance.jpg' ),
		array( 'Chamomile Honey', 'Organic chamomile with local wild honey.', 'Rs. 210', 'Teas & Infusions', '', 'Caffeine-free. Honey is sourced from a family apiary in Chitwan, Nepal.', 'ambiance.jpg' ),
		array( 'Ginger Lemon Infusion', 'Fresh ginger, lemon, and turmeric.', 'Rs. 220', 'Teas & Infusions', '', 'Caffeine-free anti-inflammatory blend with freshly grated ginger and turmeric.', 'ambiance.jpg' ),

		array( 'Belgian Chocolate Tart', 'Dark ganache on a buttery almond crust.', 'Rs. 380', 'Cakes & Pastries', 'Bestseller', 'Contains gluten, dairy, and almonds. Made with 70% Belgian dark chocolate ganache.', 'cake.jpg' ),
		array( 'Mango Cheesecake', 'Local Nepali mango with New York-style cheesecake.', 'Rs. 350', 'Cakes & Pastries', 'Signature', 'Seasonal May-August with fresh Nepali mangoes. Contains gluten and dairy.', 'cake.jpg' ),
		array( 'Red Velvet Slice', 'Moist layers with cream cheese frosting.', 'Rs. 300', 'Cakes & Pastries', 'Popular', 'House-baked daily. Contains gluten, dairy, and eggs.', 'cake.jpg' ),
		array( 'Cardamom Croissant', 'Buttery layers with a fragrant cardamom glaze.', 'Rs. 220', 'Cakes & Pastries', '', 'Laminated dough made in-house. Best enjoyed warm within 30 minutes of baking.', 'cake.jpg' ),
		array( 'Blueberry Scone', 'Classic British scone with seasonal blueberries.', 'Rs. 240', 'Cakes & Pastries', '', 'Served with clotted cream and house jam on request.', 'cake.jpg' ),
		array( 'Tiramisu Cup', 'House espresso soaked ladyfingers with mascarpone.', 'Rs. 320', 'Cakes & Pastries', '', 'Made with our own espresso. Individual serving in a glass jar.', 'cake.jpg' ),
		array( 'Lemon Tart', 'Bright, silky lemon curd in a sweet pastry shell.', 'Rs. 300', 'Cakes & Pastries', '', 'Curd made with fresh lemons. Dairy-free crust available on request.', 'cake.jpg' ),
		array( 'Almond Financier', 'French-style brown butter almond cakes.', 'Rs. 200', 'Cakes & Pastries', '', 'Mini cakes served in pairs. Contains almonds, dairy, eggs, and gluten.', 'cake.jpg' ),

		array( 'Avocado Toast', 'Sourdough with smashed avocado, cherry tomatoes, and feta.', 'Rs. 420', 'Food & Mains', 'Popular', 'Vegan without feta. Sourdough baked in-house. Add a poached egg for Rs. 60.', 'events.jpg' ),
		array( 'Club Sandwich', 'Triple-decker with roasted chicken, bacon, egg, and aioli.', 'Rs. 480', 'Food & Mains', 'Bestseller', 'Served with house fries or salad. Substitute chicken for grilled mushrooms.', 'events.jpg' ),
		array( 'Shakshuka Bowl', 'Eggs poached in spiced tomato, served with crusty bread.', 'Rs. 440', 'Food & Mains', 'Signature', 'Vegetarian. Spiced with cumin, coriander, and smoked paprika. GF bread available.', 'events.jpg' ),
		array( 'Granola Parfait', 'House granola, Greek yogurt, seasonal berries, honey.', 'Rs. 320', 'Food & Mains', '', 'Vegetarian. Oat-based granola with honey from Chitwan. Vegan option available.', 'events.jpg' ),
		array( 'Smoked Salmon Bagel', 'Cream cheese, capers, red onion on a toasted bagel.', 'Rs. 520', 'Food & Mains', '', 'Bagel baked fresh each morning. Add avocado for Rs. 80.', 'events.jpg' ),
		array( 'Mushroom Bruschetta', 'Sauteed wild mushrooms on sourdough with truffle oil.', 'Rs. 380', 'Food & Mains', '', 'Vegan. Wild mushroom mix sauteed in garlic and thyme, finished with truffle oil.', 'events.jpg' ),
		array( 'Breakfast Burrito', 'Scrambled eggs, cheddar, peppers, salsa in a flour tortilla.', 'Rs. 450', 'Food & Mains', '', 'Vegetarian. Add bacon or chicken for Rs. 80. Mild to spicy salsa available.', 'events.jpg' ),
		array( 'Garden Salad Bowl', 'Seasonal greens, roasted veg, seeds, lemon vinaigrette.', 'Rs. 360', 'Food & Mains', '', 'Vegan and gluten-free. Add grilled halloumi for Rs. 100.', 'events.jpg' ),

		array( 'Weekend Brunch Set', 'Any main, any drink, and a pastry, available Sat-Sun 8am-12pm.', 'Rs. 750', 'Specials', 'Weekend Only', 'Best value on the menu. Choose any main, hot or cold drink, and pastry. Dine-in only.', 'hero.jpg' ),
		array( "Barista's Pick", "Chef's weekly choice. Ask your barista for today's selection.", 'Market Price', 'Specials', 'Rotating', "Changes weekly based on seasonal ingredients and the team's creativity.", 'latte.jpg' ),
		array( 'Whole Cake Order', 'Custom cakes for celebrations. 48hr advance order required.', 'From Rs. 2,200', 'Specials', 'Custom', 'Available flavours: chocolate, mango, red velvet, lemon. Serves 8-12.', 'cake.jpg' ),
	);
	foreach ( $menu_items as $item ) {
		jnbcoffee_insert_post_once( 'menu_item', $item[0], $item[1], array( 'price' => $item[2], 'badge' => $item[4], 'extra' => $item[5] ), array( 'menu_category' => $item[3] ), $item[6] );
	}
	foreach ( array(
		array( 'Review by Priya S.', "The vibe here is incredible. The murals, the cozy seats, and the best latte art I've seen in the valley.", 'Priya S.' ),
		array( 'Review by Rahul P.', "Hosted my sister's birthday here and the team was so accommodating. Magical atmosphere.", 'Rahul P.' ),
		array( 'Review by Jessica T.', "Playful energy, serious coffee, and a signature latte I keep coming back for.", 'Jessica T.' ),
	) as $review ) {
		jnbcoffee_insert_post_once( 'review', $review[0], $review[1], array( 'author' => $review[2], 'rating' => '5' ) );
	}
	foreach ( array(
		array( 'Where is the best coffee shop in Hetauda?', 'J&B Coffee is widely regarded as the best coffee shop in Hetauda, located in the heart of Makwanpur. We serve specialty espresso, cold brew, lattes, cappuccinos, and fresh bakery items in a warm, pet-friendly environment with free WiFi.' ),
		array( 'Does Hetauda have a good cafe for working or studying?', 'Yes. J&B Coffee in Hetauda offers free high-speed WiFi, plenty of power outlets, comfortable seating, and a calm atmosphere perfect for students, remote workers, and freelancers looking for a productive cafe environment.' ),
		array( 'What cold coffee drinks are available in Hetauda?', 'J&B Coffee serves a variety of cold coffee in Hetauda including Cold Brew Nectar, Iced Caramel Latte, Iced Matcha Latte, Cold Brew Tonic, and Mango Cold Brew. All cold drinks are available with dairy-free milk options.' ),
		array( 'Which cafe in Hetauda serves breakfast and brunch?', 'J&B Coffee is the top breakfast cafe in Hetauda serving avocado toast, shakshuka bowls, granola parfait, breakfast burritos, and club sandwiches. Weekend brunch sets are available Saturday and Sunday from 8 AM to 12 PM.' ),
		array( 'Can I order a cake for a birthday celebration in Hetauda?', 'Yes. J&B Coffee offers whole cake orders for birthday celebrations in Hetauda. Choose from Belgian Chocolate Tart, Mango Cheesecake, Red Velvet, or Lemon Tart. Advance 48-hour order is required. We also host birthday parties with custom packages.' ),
		array( 'Is there a family friendly cafe in Hetauda?', 'Absolutely. J&B Coffee is a family friendly cafe in Hetauda with a welcoming atmosphere, kid-friendly menu items like strawberry milk and granola parfait, and comfortable seating for groups of all sizes.' ),
		array( 'What is the best latte in Hetauda?', 'The J&B Signature Latte is widely considered the best latte in Hetauda. It features our house blend with cardamom-kissed microfoam, made with hand-ground cardamom fresh each morning. Oat milk is recommended for a dairy-free option.' ),
		array( 'Does any cafe in Hetauda have private event space?', 'Yes. J&B Coffee offers private event space in Hetauda including The Main Hall (up to 45 guests), The Corner Nook (up to 12 guests), and The Private Room (up to 20 guests). Perfect for birthdays, anniversaries, corporate brunches, and private dining.' ),
		array( 'What are the opening hours of J&B Coffee in Hetauda?', 'J&B Coffee is open Monday to Friday from 7:00 AM to 8:00 PM, Saturday from 8:00 AM to 9:00 PM, and Sunday from 8:00 AM to 8:00 PM. We are the most popular early morning coffee shop in Hetauda for breakfast and morning meetings.' ),
		array( 'How far in advance should I book an event at J&B Coffee?', 'We recommend booking 7 days ahead for smaller gatherings and 2-3 weeks for larger weekend events. You can book birthdays, anniversaries, corporate brunches, baby showers, reunions, and private dining through our booking form.' ),
		array( 'Can I bring my own cake to an event?', 'You are welcome to bring your own cake | there is no corkage fee. We can also coordinate a custom cake through our partner bakery if you would like us to handle it.' ),
		array( 'Do you accommodate dietary restrictions for events?', 'Absolutely. We offer vegetarian, vegan, and gluten-free options across our event menu. Just let us know in advance and we will ensure everyone is catered for.' ),
		array( 'Is there a minimum spend for event bookings?', 'Yes | there is a minimum spend depending on the space and time slot. Our team will provide full details when you inquire.' ),
	) as $faq ) {
		jnbcoffee_insert_post_once( 'faq', $faq[0], $faq[1] );
	}
	foreach ( array(
		array( 'Bharatpur', 'Prime location in Chitwan Valley with high foot traffic near the main bus park. Perfect for a second J&B Coffee outlet.', 'Bharatpur, Chitwan', 'Rs. 25 – 50 Lakhs' ),
		array( 'Pokhara', 'Tourist hub with Lakeside location. Established coffee culture and year-round visitors from around the world.', 'Pokhara, Lakeside', 'Rs. 25 – 50 Lakhs' ),
		array( 'Kathmandu', 'Thamel area flagship opportunity. Join the neighborhood that inspired J&B Coffee.', 'Kathmandu, Thamel', 'Rs. 50 Lakhs+' ),
	) as $f ) {
		jnbcoffee_insert_post_once( 'franchise', $f[0], $f[1], array( 'location' => $f[2], 'investment' => $f[3] ) );
	}
	$blog_intro = "J&B Coffee created this local guide for coffee lovers in Hetauda. If you are searching for a warm cafe, fresh espresso, cold coffee, cake, breakfast, brunch, or a friendly place to meet, this guide helps you choose confidently.";
	$blog_cta   = "Visit J&B Coffee in Hetauda for handcrafted drinks, fresh bakery items, comfortable seating, and friendly service.";
	$blogs      = array(
		array( 'Best Coffee Shop in Hetauda for Fresh Espresso and Cozy Seating', 'best-coffee-shop-in-hetauda', 'best coffee shop in Hetauda', 'Find the best coffee shop in Hetauda for espresso, cold coffee, cakes, comfortable seating, and friendly cafe service at J&B Coffee.', 'latte.jpg' ),
		array( 'Best Cafe in Hetauda for Friends, Work, and Relaxed Meetings', 'best-cafe-in-hetauda', 'best cafe in Hetauda', 'Looking for the best cafe in Hetauda? Discover coffee, food, cakes, WiFi, cozy seating, and a warm place to meet at J&B Coffee.', 'ambiance.jpg' ),
		array( 'Cold Coffee in Hetauda: What to Order at J&B Coffee', 'cold-coffee-in-hetauda', 'cold coffee Hetauda', 'Explore cold coffee in Hetauda, from cold brew to iced lattes, and learn what to order when you visit J&B Coffee.', 'hero.jpg' ),
		array( 'Birthday Cafe in Hetauda for Small Celebrations and Cake', 'birthday-cafe-in-hetauda', 'birthday cafe Hetauda', 'Plan a birthday at a cafe in Hetauda with coffee, cake, warm seating, event packages, and friendly hosting at J&B Coffee.', 'events.jpg' ),
		array( 'Coffee and Cake in Hetauda: Best Pairings to Try', 'coffee-and-cake-in-hetauda', 'coffee and cake Hetauda', 'Discover coffee and cake pairings in Hetauda, including latte, cold brew, chocolate tart, cheesecake, and fresh bakery treats.', 'cake.jpg' ),
		array( 'Breakfast Cafe in Hetauda for Coffee, Toast, and Morning Meetings', 'breakfast-cafe-in-hetauda', 'breakfast cafe Hetauda', 'Start your day at a breakfast cafe in Hetauda with coffee, toast, brunch plates, bakery items, and comfortable seating.', 'events.jpg' ),
		array( 'Where to Drink Specialty Coffee in Hetauda', 'specialty-coffee-in-hetauda', 'specialty coffee Hetauda', 'Learn where to drink specialty coffee in Hetauda and what makes espresso, latte, cappuccino, and cold brew taste better.', 'latte.jpg' ),
		array( 'Family Friendly Cafe in Hetauda with Food and Drinks for Everyone', 'family-friendly-cafe-in-hetauda', 'family friendly cafe Hetauda', 'Find a family friendly cafe in Hetauda with coffee, cakes, snacks, comfortable tables, and a welcoming atmosphere.', 'ambiance.jpg' ),
		array( 'Cafe with WiFi in Hetauda for Students and Remote Work', 'cafe-with-wifi-in-hetauda', 'cafe with WiFi Hetauda', 'Need a cafe with WiFi in Hetauda? J&B Coffee offers comfortable seating, power-friendly corners, coffee, and snacks for work sessions.', 'ambiance.jpg' ),
		array( 'Best Latte in Hetauda: Smooth Coffee for Every Mood', 'best-latte-in-hetauda', 'best latte Hetauda', 'Looking for the best latte in Hetauda? Learn what makes a smooth latte and why J&B Coffee is a warm local choice.', 'latte.jpg' ),
		array( 'Event Venue Cafe in Hetauda for Brunches and Private Gatherings', 'event-venue-cafe-in-hetauda', 'event venue cafe Hetauda', 'Book an event venue cafe in Hetauda for birthdays, anniversaries, brunches, and private gatherings with coffee and cake.', 'events.jpg' ),
		array( 'Dessert Cafe in Hetauda for Cakes, Pastries, and Coffee', 'dessert-cafe-in-hetauda', 'dessert cafe Hetauda', 'Visit a dessert cafe in Hetauda for cakes, pastries, chocolate tart, cheesecake, coffee, and sweet cafe moments.', 'cake.jpg' ),
		array( 'Brunch Cafe in Hetauda for Weekend Coffee and Food', 'brunch-cafe-in-hetauda', 'brunch cafe Hetauda', 'Explore brunch in Hetauda with coffee, breakfast plates, cakes, cold drinks, and relaxed weekend seating at J&B Coffee.', 'events.jpg' ),
		array( 'Romantic Cafe in Hetauda for Date Nights and Anniversaries', 'romantic-cafe-in-hetauda', 'romantic cafe Hetauda', 'Find a romantic cafe in Hetauda for coffee dates, anniversary moments, cakes, warm lighting, and cozy seating.', 'ambiance.jpg' ),
		array( 'Coffee Near Me in Hetauda: How to Choose the Right Cafe', 'coffee-near-me-hetauda', 'coffee near me Hetauda', 'Searching coffee near me in Hetauda? Learn what to check: fresh coffee, clean seating, bakery quality, service, and location.', 'hero.jpg' ),
		array( 'Cappuccino in Hetauda: A Simple Guide for Coffee Lovers', 'cappuccino-in-hetauda', 'cappuccino Hetauda', 'Learn where to enjoy cappuccino in Hetauda and how espresso, milk texture, and fresh beans create a better cup.', 'latte.jpg' ),
		array( 'Cafe for Meetings in Hetauda with Coffee and Comfortable Seating', 'cafe-for-meetings-in-hetauda', 'cafe for meetings Hetauda', 'Choose a cafe for meetings in Hetauda with good coffee, comfortable seating, snacks, and a calm atmosphere.', 'ambiance.jpg' ),
		array( 'Cake Order in Hetauda for Birthdays and Celebrations', 'cake-order-in-hetauda', 'cake order Hetauda', 'Need a cake order in Hetauda? Learn about whole cakes, cafe celebrations, coffee pairings, and advance booking tips.', 'cake.jpg' ),
		array( 'Affordable Cafe in Hetauda with Quality Coffee and Food', 'affordable-cafe-in-hetauda', 'affordable cafe Hetauda', 'Find an affordable cafe in Hetauda with quality coffee, cold drinks, cakes, breakfast, and warm service.', 'hero.jpg' ),
		array( 'Best Place to Hangout in Hetauda for Coffee Lovers', 'best-place-to-hangout-in-hetauda', 'best place to hangout in Hetauda', 'Looking for the best place to hangout in Hetauda? J&B Coffee offers coffee, food, dessert, and a cozy neighborhood vibe.', 'ambiance.jpg' ),
	);
	foreach ( $blogs as $blog ) {
		$content  = '<!-- wp:paragraph --><p>' . $blog_intro . '</p><!-- /wp:paragraph -->';
		$content .= '<!-- wp:heading --><h2>Why this matters for people searching ' . $blog[2] . '</h2><!-- /wp:heading -->';
		$content .= '<!-- wp:paragraph --><p>People searching this term usually want a real local cafe, clear menu choices, reliable service, and a place that feels comfortable. A strong cafe experience depends on fresh drinks, clean seating, helpful staff, and food that matches the moment.</p><!-- /wp:paragraph -->';
		$content .= '<!-- wp:heading --><h2>What to try at J&B Coffee</h2><!-- /wp:heading -->';
		$content .= '<!-- wp:list --><ul><li>Espresso drinks such as latte, cappuccino, flat white, and americano.</li><li>Cold drinks such as cold brew, iced latte, and seasonal specials.</li><li>Cakes, pastries, breakfast plates, and brunch-friendly food.</li><li>Event packages for birthdays, anniversaries, meetings, and small gatherings.</li></ul><!-- /wp:list -->';
		$content .= '<!-- wp:paragraph --><p>' . $blog_cta . '</p><!-- /wp:paragraph -->';
		jnbcoffee_insert_blog_once( $blog[0], $blog[1], $content, $blog[0], $blog[3], $blog[2], $blog[4] );
	}
	update_option( 'jnbcoffee_demo_version', JNB_DEMO_VERSION, false );

	// --- Zero-effort SEO auto-config on activation ---

	// 1. Yoast: keep only strong pages/posts indexable; hide thin utility CPTs from sitemap/index.
	if ( defined( 'WPSEO_VERSION' ) ) {
		$titles = get_option( 'wpseo_titles', array() );
		foreach ( jnbcoffee_low_value_post_types() as $cpt ) {
			$titles[ 'noindex-post_type-' . $cpt ] = true;
		}
		foreach ( jnbcoffee_low_value_taxonomies() as $tax ) {
			$titles[ 'noindex-tax-' . $tax ] = true;
		}
		$titles['noindex-author-wpseo'] = true;
		$titles['noindex-archive-wpseo'] = true;
		update_option( 'wpseo_titles', $titles );
		// Force Yoast to regenerate sitemap on next visit
		delete_option( 'wpseo_sitemap_cache' );
	}

	// 2. Set Site Icon from theme if none set
	if ( ! get_option( 'site_icon' ) ) {
		$icon_file = get_template_directory() . '/images/logo.png';
		if ( file_exists( $icon_file ) ) {
			require_once ABSPATH . 'wp-admin/includes/image.php';
			require_once ABSPATH . 'wp-admin/includes/file.php';
			$uploads  = wp_upload_dir();
			$dest     = $uploads['path'] . '/jnb-site-icon.png';
			if ( ! file_exists( $dest ) ) {
				copy( $icon_file, $dest );
			}
			$filetype   = wp_check_filetype( basename( $dest ), null );
			$attachment = array(
				'guid'           => $uploads['url'] . '/jnb-site-icon.png',
				'post_mime_type' => $filetype['type'],
				'post_title'     => 'J&B Coffee Site Icon',
				'post_content'   => '',
				'post_status'    => 'inherit',
			);
			$attach_id  = wp_insert_attachment( $attachment, $dest );
			if ( $attach_id ) {
				wp_update_attachment_metadata( $attach_id, wp_generate_attachment_metadata( $attach_id, $dest ) );
				update_option( 'site_icon', $attach_id );
			}
		}
	}

	flush_rewrite_rules( true );
}
add_action( 'after_switch_theme', 'jnbcoffee_activate_demo' );

function jnbcoffee_maybe_update_demo_content() {
	if ( current_user_can( 'manage_options' ) && JNB_DEMO_VERSION !== get_option( 'jnbcoffee_demo_version' ) ) {
		jnbcoffee_activate_demo();
	}
}
add_action( 'admin_init', 'jnbcoffee_maybe_update_demo_content' );

function jnbcoffee_maybe_flush_rewrites() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$version = get_option( 'jnbcoffee_rewrite_version' );
	if ( JNB_VERSION !== $version ) {
		jnbcoffee_register_content_types();
		flush_rewrite_rules();
		update_option( 'jnbcoffee_rewrite_version', JNB_VERSION, false );
	}
}
add_action( 'admin_init', 'jnbcoffee_maybe_flush_rewrites' );

function jnbcoffee_validate_url( $url, $allowed_protocols = array( 'http', 'https' ) ) {
	if ( ! is_string( $url ) || '' === $url ) {
		return false;
	}
	$url = filter_var( $url, FILTER_VALIDATE_URL );
	if ( false === $url ) {
		return false;
	}
	$protocol = wp_parse_url( $url, PHP_URL_SCHEME );
	if ( ! in_array( $protocol, $allowed_protocols, true ) ) {
		return false;
	}
	return true;
}

function jnbcoffee_validate_form( $input ) {
	$errors = array();
	$form_type = isset( $input['jnb_form'] ) ? sanitize_key( wp_unslash( $input['jnb_form'] ) ) : 'contact';
	$allowed_forms = array( 'contact', 'event_booking', 'franchise', 'training' );
	if ( ! in_array( $form_type, $allowed_forms, true ) ) {
		$errors[] = 'invalid_form';
	}
	if ( ! empty( $input['_gotcha'] ) ) {
		$errors[] = 'spam';
	}
	$ts = isset( $input['_jnb_ts'] ) ? (int) $input['_jnb_ts'] : 0;
	if ( $ts > 0 ) {
		$age = time() - ( $ts / 1000 );
		if ( $age < 3 || $age > 86400 ) {
			$errors[] = 'spam';
		}
	}
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	if ( $ip ) {
		$rate_key  = 'jnb_rate_' . wp_hash( $ip );
		$attempts  = (int) get_transient( $rate_key );
		if ( $attempts >= 5 ) {
			$errors[] = 'rate_limit';
		} else {
			set_transient( $rate_key, $attempts + 1, 3600 );
		}
	}
	$name    = isset( $input['name'] ) ? sanitize_text_field( wp_unslash( $input['name'] ) ) : '';
	$email   = isset( $input['email'] ) ? sanitize_email( wp_unslash( $input['email'] ) ) : '';
	$message = isset( $input['message'] ) ? sanitize_textarea_field( wp_unslash( $input['message'] ) ) : '';
	if ( '' === trim( $name ) ) {
		$errors[] = 'missing_name';
	}
	if ( ! $email || ! is_email( $email ) ) {
		$errors[] = 'invalid_email';
	}
	if ( '' === trim( $message ) ) {
		$errors[] = 'missing_message';
	}
	if ( strlen( $name ) > 100 ) {
		$errors[] = 'name_too_long';
	}
	if ( strlen( $message ) > 50000 ) {
		$errors[] = 'message_too_long';
	}
	if ( 'event_booking' === $form_type ) {
		$event_date = isset( $input['event_date'] ) ? sanitize_text_field( wp_unslash( $input['event_date'] ) ) : '';
		$guests     = isset( $input['guests'] ) ? absint( $input['guests'] ) : 0;
		if ( ! $event_date ) {
			$errors[] = 'missing_event_date';
		}
		if ( $guests < 1 ) {
			$errors[] = 'missing_guests';
		}
	}
	return $errors;
}

function jnbcoffee_form_error_message( $errors ) {
	$errors = is_array( $errors ) ? $errors : array( $errors );
	if ( in_array( 'spam', $errors, true ) ) {
		return jnbcoffee_design_setting( 'form_validation_wait', 'Please wait a moment before sending the form.' );
	}
	if ( in_array( 'rate_limit', $errors, true ) ) {
		return jnbcoffee_design_setting( 'form_validation_rate_limit', 'Too many attempts. Please wait and try again.' );
	}
	if ( in_array( 'missing_name', $errors, true ) ) {
		return jnbcoffee_design_setting( 'form_validation_name_required', 'Please enter your name.' );
	}
	if ( in_array( 'invalid_email', $errors, true ) ) {
		return jnbcoffee_design_setting( 'form_validation_email_invalid', 'Please enter a valid email address.' );
	}
	if ( in_array( 'missing_event_date', $errors, true ) ) {
		return jnbcoffee_design_setting( 'form_validation_date_required', 'Please choose a preferred date.' );
	}
	if ( in_array( 'missing_guests', $errors, true ) ) {
		return jnbcoffee_design_setting( 'form_validation_guests_required', 'Please enter the guest count.' );
	}
	if ( in_array( 'missing_message', $errors, true ) ) {
		return jnbcoffee_design_setting( 'form_validation_message_required', 'Please write a short message.' );
	}
	return jnbcoffee_design_setting( 'form_error', 'Something went wrong. Please try again or email us directly.' );
}

function jnbcoffee_contact_handler() {
	if ( ! isset( $_SERVER['REQUEST_METHOD'] ) || 'POST' !== $_SERVER['REQUEST_METHOD'] || empty( $_POST['jnb_form'] ) ) {
		return;
	}
	if ( ! jnbcoffee_setting( 'form_enabled', 1 ) ) {
		return;
	}
	$form_type = sanitize_key( wp_unslash( $_POST['jnb_form'] ) );
	if ( ! in_array( $form_type, array( 'contact', 'event_booking', 'franchise', 'training' ), true ) ) {
		return;
	}
	if ( empty( $_POST['jnb_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jnb_nonce'] ) ), 'jnb_form' ) ) {
		return;
	}
	$validation = jnbcoffee_validate_form( $_POST );
	if ( ! empty( $validation ) ) {
		$is_ajax = ! empty( $_SERVER['HTTP_X_REQUESTED_WITH'] ) && 'xmlhttprequest' === strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_REQUESTED_WITH'] ) ) );
		if ( $is_ajax ) {
			wp_send_json( array( 'ok' => false, 'error' => $validation, 'message' => jnbcoffee_form_error_message( $validation ) ) );
		}
		$referer = wp_get_referer() ? wp_get_referer() : home_url();
		$token   = wp_generate_password( 16, false );
		set_transient( 'jnb_error_' . $token, $validation, HOUR_IN_SECONDS );
		wp_safe_redirect( add_query_arg( 'jnb_form_id', $token, $referer ) );
		exit;
	}
	$name      = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email     = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone     = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$message   = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	$referer   = wp_get_referer() ? wp_get_referer() : home_url();
	$is_ajax   = ! empty( $_SERVER['HTTP_X_REQUESTED_WITH'] ) && 'xmlhttprequest' === strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_REQUESTED_WITH'] ) ) );
	$to = sanitize_email( jnbcoffee_setting( 'form_recipient', jnbcoffee_setting( 'email', get_option( 'admin_email' ) ) ) );
	if ( ! $to || ! is_email( $to ) ) {
		$to = sanitize_email( get_option( 'admin_email' ) );
	}
	if ( ! $to || ! is_email( $to ) ) {
		$to = 'coffeeshop.htd@gmail.com';
	}
	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	$cc = sanitize_email( jnbcoffee_setting( 'form_cc', '' ) );
	if ( $cc ) {
		$headers[] = 'Cc: ' . $cc;
	}
	$bcc = sanitize_email( jnbcoffee_setting( 'form_bcc', '' ) );
	if ( $bcc ) {
		$headers[] = 'Bcc: ' . $bcc;
	}
	if ( $name && $email ) {
		$headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
	} elseif ( $email ) {
		$headers[] = 'Reply-To: ' . $email;
	}
	$brand = jnbcoffee_setting( 'brand_name', 'J&B Coffee' );
	$html  = '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>' . esc_html( $brand ) . ' - ' . esc_html( ucfirst( $form_type ) ) . '</title></head><body style="font-family:Arial,sans-serif;max-width:680px;margin:0;padding:24px;background:#f8f4f1">';
	$html .= '<div style="background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 10px 30px rgba(94,37,37,.12)">';
	$html .= '<div style="background:#5E2525;color:#fff;padding:20px 24px">';
	$html .= '<p style="margin:0 0 6px;font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:#f4d9bf">New website inquiry</p>';
	$html .= '<h2 style="margin:0;color:#fff;font-size:22px">' . esc_html( $brand ) . ' - ' . esc_html( ucfirst( str_replace( '_', ' ', $form_type ) ) ) . '</h2>';
	$html .= '</div>';
	$html .= '<div style="padding:24px">';
	$html .= '<table style="width:100%;border-collapse:collapse">';
	$rows = array(
		__( 'Name', 'jnbcoffee' ) => $name,
		__( 'Email', 'jnbcoffee' ) => $email,
		__( 'Phone', 'jnbcoffee' ) => $phone,
		__( 'Page', 'jnbcoffee' ) => $referer,
		__( 'Type', 'jnbcoffee' ) => $form_type,
	);
	if ( ! empty( $_POST['file_upload_id'] ) ) {
		$file_id = absint( $_POST['file_upload_id'] );
		$rows[ __( 'Attachment', 'jnbcoffee' ) ] = add_query_arg(
			array(
				'jnb_download' => '1',
				'file_id'      => $file_id,
				'nonce'        => wp_create_nonce( 'jnb_download_' . $file_id ),
			),
			home_url( '/' )
		);
	}
	if ( 'event_booking' === $form_type ) {
		$event_date = isset( $_POST['event_date'] ) ? sanitize_text_field( wp_unslash( $_POST['event_date'] ) ) : '';
		$guests     = isset( $_POST['guests'] ) ? sanitize_text_field( wp_unslash( $_POST['guests'] ) ) : '';
		$event_type = isset( $_POST['event_type'] ) ? sanitize_text_field( wp_unslash( $_POST['event_type'] ) ) : '';
		$package    = isset( $_POST['package'] ) ? sanitize_text_field( wp_unslash( $_POST['package'] ) ) : '';
		$subject    = jnbcoffee_setting( 'booking_subject', 'J&B Coffee event booking' ) . ': ' . ( $name ?: $email );
		$rows[ __( 'Event Date', 'jnbcoffee' ) ] = $event_date;
		$rows[ __( 'Guests', 'jnbcoffee' ) ] = $guests;
		$rows[ __( 'Event Type', 'jnbcoffee' ) ] = $event_type;
		$rows[ __( 'Package', 'jnbcoffee' ) ] = $package;
	} elseif ( 'franchise' === $form_type ) {
		$location   = isset( $_POST['location'] ) ? sanitize_text_field( wp_unslash( $_POST['location'] ) ) : '';
		$investment = isset( $_POST['investment'] ) ? sanitize_text_field( wp_unslash( $_POST['investment'] ) ) : '';
		$experience = isset( $_POST['experience'] ) ? sanitize_textarea_field( wp_unslash( $_POST['experience'] ) ) : '';
		$subject    = jnbcoffee_setting( 'franchise_subject', 'J&B Coffee franchise inquiry' ) . ': ' . ( $name ?: $email );
		$rows[ __( 'Location', 'jnbcoffee' ) ] = $location;
		$rows[ __( 'Investment', 'jnbcoffee' ) ] = $investment;
		$rows[ __( 'Experience', 'jnbcoffee' ) ] = $experience;
	} elseif ( 'training' === $form_type ) {
		$course   = isset( $_POST['course'] ) ? sanitize_text_field( wp_unslash( $_POST['course'] ) ) : '';
		$duration = isset( $_POST['duration'] ) ? sanitize_text_field( wp_unslash( $_POST['duration'] ) ) : '';
		$level    = isset( $_POST['level'] ) ? sanitize_text_field( wp_unslash( $_POST['level'] ) ) : '';
		$subject  = jnbcoffee_setting( 'training_subject', 'J&B Coffee training inquiry' ) . ': ' . ( $name ?: $email );
		$rows[ __( 'Course', 'jnbcoffee' ) ] = $course;
		$rows[ __( 'Duration', 'jnbcoffee' ) ] = $duration;
		if ( $level ) $rows[ __( 'Level', 'jnbcoffee' ) ] = $level;
	} else {
		$subject = jnbcoffee_setting( 'contact_subject', 'J&B Coffee inquiry' ) . ': ' . ( $name ?: $email );
	}
	foreach ( $rows as $label => $val ) {
		if ( ! $val ) {
			continue;
		}
		$display_val = esc_html( $val );
		if ( __( 'Attachment', 'jnbcoffee' ) === $label || __( 'Page', 'jnbcoffee' ) === $label ) {
			$display_val = '<a href="' . esc_url( $val ) . '" style="color:#5E2525;font-weight:600;text-decoration:none" target="_blank" rel="noopener">Open link</a>';
		}
		$html .= '<tr><td style="padding:10px 12px;border-bottom:1px solid #eee;font-weight:700;color:#333;width:150px;vertical-align:top">' . esc_html( $label ) . '</td><td style="padding:10px 12px;border-bottom:1px solid #eee;color:#555">' . $display_val . '</td></tr>';
	}
	$html .= '</table>';
	if ( $message ) {
		$html .= '<h3 style="margin:16px 0 8px;color:#5E2525;font-size:14px">' . __( 'Message', 'jnbcoffee' ) . '</h3>';
		$html .= '<div style="color:#555;white-space:pre-wrap;background:#fbf7f4;border:1px solid #f0e2d8;border-radius:10px;padding:14px">' . esc_html( $message ) . '</div>';
	}
	$html .= '<hr style="border:none;border-top:1px solid #eee;margin:20px 0 12px">';
	$html .= '<p style="font-size:11px;color:#999;margin:0">' . sprintf( __( 'Sent via %s - %s', 'jnbcoffee' ), esc_html( $brand ), esc_url( home_url() ) ) . '</p>';
	$html .= '</div></div></body></html>';
	$mailed = wp_mail( $to, sanitize_text_field( $subject ), $html, $headers );
	$entry_ref = isset( $GLOBALS['_jnb_last_entry_ref'] ) ? $GLOBALS['_jnb_last_entry_ref'] : '';
	$entry_id  = isset( $GLOBALS['_jnb_last_entry_id'] ) ? absint( $GLOBALS['_jnb_last_entry_id'] ) : 0;
	if ( $entry_id ) {
		update_post_meta( $entry_id, '_entry_mail_status', $mailed ? 'sent' : 'saved_only' );
		update_post_meta( $entry_id, '_entry_mail_to', $to );
		update_post_meta( $entry_id, '_entry_mail_subject', sanitize_text_field( $subject ) );
		update_post_meta( $entry_id, '_entry_mail_checked_at', current_time( 'mysql' ) );
	}
	if ( $is_ajax ) {
		wp_send_json( array(
			'ok'       => true,
			'mailed'   => (bool) $mailed,
			'saved'    => (bool) $entry_id,
			'reference'=> $entry_ref,
			'message'  => $mailed ? 'sent' : 'saved_only',
		) );
	}
	if ( ! $mailed ) {
		$token = wp_generate_password( 16, false );
		set_transient( 'jnb_success_' . $token, array( 'ref' => $entry_ref, 'saved_only' => true ), HOUR_IN_SECONDS );
		wp_safe_redirect( add_query_arg( 'jnb_form_id', $token, $referer ) );
		exit;
	}
	$token = wp_generate_password( 16, false );
	set_transient( 'jnb_success_' . $token, array( 'ref' => $entry_ref ), HOUR_IN_SECONDS );
	wp_safe_redirect( add_query_arg( 'jnb_form_id', $token, $referer ) );
	exit;
}
add_action( 'template_redirect', 'jnbcoffee_contact_handler' );

function jnbcoffee_block_patterns() {
	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}
	register_block_pattern_category( 'jnbcoffee', array( 'label' => __( 'J&B Coffee', 'jnbcoffee' ) ) );
	register_block_pattern(
		'jnbcoffee/section-heading',
		array(
			'title'      => __( 'J&B Section Heading', 'jnbcoffee' ),
			'categories' => array( 'jnbcoffee' ),
			'content'    => '<!-- wp:group {"align":"wide","className":"jnb-pattern-heading"} --><div class="wp-block-group alignwide jnb-pattern-heading"><!-- wp:paragraph {"className":"jnb-eyebrow"} --><p class="jnb-eyebrow">The Menu</p><!-- /wp:paragraph --><!-- wp:heading {"textAlign":"center"} --><h2 class="wp-block-heading has-text-align-center">Crafted with Love</h2><!-- /wp:heading --><!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center">Edit this reusable section directly in Gutenberg.</p><!-- /wp:paragraph --></div><!-- /wp:group -->',
		)
	);
}
add_action( 'init', 'jnbcoffee_block_patterns' );

function jnbcoffee_bulk_populate_yoast() {
	if ( ! isset( $_GET['populate_yoast'] ) || '1' !== $_GET['populate_yoast'] || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( ! isset( $_GET['_jnbnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_jnbnonce'] ) ), 'jnb_populate_yoast' ) ) {
		wp_die( esc_html__( 'Security check failed.', 'jnbcoffee' ) );
	}
	$site_name = get_bloginfo( 'name' );
	$count     = 0;
	$details   = array();

	$page_q = new WP_Query( array( 'post_type' => 'page', 'posts_per_page' => -1, 'post_status' => 'any', 'suppress_filters' => true, 'no_found_rows' => true ) );
	foreach ( $page_q->posts as $post ) {
		$template = get_page_template_slug( $post->ID );
		$title    = get_the_title( $post->ID );
		$kw       = '';
		$seo_title = '';
		$desc     = '';

		if ( 'page-story.php' === $template ) {
			$kw = 'J&B Coffee Hetauda story';
			$seo_title = 'Our Story | J&B Coffee Hetauda | Best Coffee Shop in Hetauda, Nepal';
			$desc = 'Discover the inspiring story of J&B Coffee in Hetauda, Nepal | how two friends turned a passion for specialty coffee into Hetauda most beloved coffee shop. Learn about our journey, local art, Nepali hospitality, and commitment to brewing the best coffee in Hetauda since 2019.';
		} elseif ( 'page-menu.php' === $template ) {
			$kw = 'Hetauda coffee menu';
			$seo_title = 'Best Coffee in Hetauda | Menu, Cakes & Brunch | J&B Coffee Hetauda';
			$desc = 'Explore the full menu at J&B Coffee in Hetauda, Nepal | featuring specialty espresso, cold brew, cappuccino, flat white, signature lattes, homemade Belgian chocolate tart, mango cheesecake, red velvet, croissants, avocado toast, club sandwich, shakshuka, masala chai, and more. View prices, ingredients, and dietary options at Hetauda best coffee shop.';
		} elseif ( 'page-contact.php' === $template ) {
			$kw = 'Hetauda cafe contact';
			$seo_title = 'Contact J&B Coffee Hetauda | Address, Phone & Opening Hours';
			$desc = 'Visit J&B Coffee in Hetauda, Nepal | the best coffee shop and cafe in town. Located in Hetauda, Makwanpur. Call ' . jnbcoffee_setting( 'phone', '+977 984-5641441' ) . ' or email ' . jnbcoffee_setting( 'email', 'coffeeshop.htd@gmail.com' ) . ' for reservations, event bookings, and inquiries. Open ' . jnbcoffee_setting( 'hours_weekdays', 'Mon - Fri: 7:00 AM - 8:00 PM' ) . ', ' . jnbcoffee_setting( 'hours_saturday', 'Saturday: 8:00 AM - 9:00 PM' ) . ', ' . jnbcoffee_setting( 'hours_sunday', 'Sunday: 8:00 AM - 8:00 PM' ) . '. Walk-ins welcome at Hetauda favorite neighborhood coffee house.';
		} elseif ( 'page-events.php' === $template ) {
			$kw = 'J&B Coffee events Hetauda';
			$seo_title = 'Events at J&B Coffee Hetauda | Birthdays, Corporate & Private Dining';
			$desc = 'Celebrate your special moments at J&B Coffee in Hetauda, Nepal. We host birthdays, anniversaries, corporate brunches, baby showers, and private dining events. Book your event today at Hetauda favorite coffee shop and cafe.';
		} elseif ( 'page-franchise.php' === $template ) {
			$kw = 'J&B Coffee franchise Nepal';
			$seo_title = 'J&B Coffee Franchise Opportunity | Coffee Shop Franchise in Nepal';
			$desc = 'Partner with J&B Coffee Hetauda. A proven specialty coffee model with full training, marketing support, and quality standards for new franchises across Nepal. Start your journey today.';
		} elseif ( 'page-training.php' === $template ) {
			$kw = 'J&B Coffee barista training Hetauda';
			$seo_title = 'Barista Training at J&B Coffee Hetauda | Learn Specialty Coffee in Nepal';
			$desc = 'Learn the art of specialty coffee at J&B Coffee in Hetauda, Nepal. Join our barista training program covering espresso, latte art, brewing methods, and cafe operations. Start your coffee career today.';
		} else {
			$kw = $title;
			$seo_title = $title . ' | J&B Coffee Hetauda | Best Coffee Shop and Cafe in Hetauda, Nepal';
			$desc = 'Visit ' . esc_html( $title ) . ' at J&B Coffee in Hetauda, Nepal | the best coffee shop and cafe in Hetauda. Learn more about our specialty coffee, homemade cakes, cozy ambiance, and warm Nepali hospitality near Makwanpur.';
		}

		if ( $kw || $seo_title || $desc ) {
			update_post_meta( $post->ID, '_yoast_wpseo_focuskw', $kw );
			update_post_meta( $post->ID, '_yoast_wpseo_title', $seo_title );
			update_post_meta( $post->ID, '_yoast_wpseo_metadesc', $desc );
			$count++;
			$details[] = $title . ' (ID:' . $post->ID . ', template:' . $template . ')';
		}
	}

	$post_types = array( 'menu_item', 'faq', 'team_member', 'review', 'franchise', 'post' );
	foreach ( $post_types as $pt ) {
		$items = new WP_Query( array( 'post_type' => $pt, 'posts_per_page' => -1, 'post_status' => 'any', 'suppress_filters' => true, 'no_found_rows' => true ) );
		foreach ( $items->posts as $item ) {
			$item_title = get_the_title( $item->ID );
			$content    = wp_strip_all_tags( get_the_content( $item->ID ) );
			$excerpt    = has_excerpt( $item->ID ) ? wp_strip_all_tags( get_the_excerpt( $item->ID ) ) : wp_trim_words( $content, 25 );
			$price      = get_post_meta( $item->ID, '_jnb_price', true );
			$role       = get_post_meta( $item->ID, '_jnb_role', true );
			$location   = get_post_meta( $item->ID, '_jnb_location', true );
			$badge      = get_post_meta( $item->ID, '_jnb_badge', true );
			$kw         = '';
			$seo_title  = '';
			$desc       = '';

			if ( 'menu_item' === $pt ) {
				$kw = $item_title;
				$seo_title = $item_title . ' | Price, Ingredients & Info | J&B Coffee Hetauda Menu';
				$desc = $item_title . ( $price ? ' at Rs. ' . $price : '' ) . ' at J&B Coffee in Hetauda, Nepal. ' . wp_trim_words( $content, 20 ) . ' Order the best ' . $item_title . ' in Hetauda at our specialty coffee shop and cafe.';
			} elseif ( 'faq' === $pt ) {
				$kw = wp_strip_all_tags( $item_title );
				$seo_title = wp_strip_all_tags( $item_title ) . ' | J&B Coffee Hetauda FAQ';
				$desc = wp_strip_all_tags( $item_title ) . ' | ' . wp_trim_words( $content, 30 ) . ' Learn more about J&B Coffee in Hetauda, Nepal | the best coffee shop and cafe in Hetauda for specialty coffee, cakes, events, and warm Nepali hospitality near Makwanpur.';
			} elseif ( 'team_member' === $pt ) {
				$kw = $item_title;
				$seo_title = 'Meet ' . $item_title . ' | Our Barista at J&B Coffee Hetauda';
				$desc = 'Meet ' . $item_title . ( $role ? ', ' . $role : '' ) . ' at J&B Coffee in Hetauda, Nepal. Our dedicated team member brings passion and expertise to every cup at Hetauda best specialty coffee shop and cafe. Visit us for the best coffee in Hetauda.';
			} elseif ( 'review' === $pt ) {
				$author = get_post_meta( $item->ID, '_jnb_author', true );
				$kw = 'J&B Coffee review';
				$seo_title = 'Review by ' . ( $author ? $author : 'Guest' ) . ' | J&B Coffee Hetauda Guest Stories';
				$desc = '"' . wp_trim_words( $content, 25 ) . '" | ' . ( $author ? $author . ' | ' : '' ) . ' Read genuine guest reviews of J&B Coffee in Hetauda, Nepal. See why customers call us the best coffee shop and cafe in Hetauda for specialty coffee, homemade cakes, cozy ambiance, and warm hospitality. Rated 4.9 stars.';
			} elseif ( 'franchise' === $pt ) {
				$kw = 'J&B Coffee franchise ' . ( $location ? $location : 'Nepal' );
				$seo_title = $item_title . ' | J&B Coffee Franchise Opportunity in Nepal';
				$desc = 'Own a J&B Coffee franchise in ' . ( $location ? $location : 'Nepal' ) . '. ' . wp_trim_words( $content, 25 ) . ' Explore investment options and start your journey with J&B Coffee today.';
			} elseif ( 'post' === $pt ) {
				$kw = $item_title;
				$seo_title = $item_title . ' | J&B Coffee Hetauda | Coffee Guide & Cafe Tips';
				$desc = $excerpt . ' Read more at J&B Coffee Hetauda | the best coffee shop and cafe in Hetauda, Nepal for specialty espresso, cold brew, homemade cakes, brunch, and warm Nepali hospitality near Makwanpur.';
			}

			if ( $kw || $seo_title || $desc ) {
				update_post_meta( $item->ID, '_yoast_wpseo_focuskw', $kw );
				update_post_meta( $item->ID, '_yoast_wpseo_title', $seo_title );
				update_post_meta( $item->ID, '_yoast_wpseo_metadesc', $desc );
				$count++;
				$details[] = '[' . $pt . '] ' . $item_title . ' (ID:' . $item->ID . ')';
			}
		}
	}

	$front_id = get_option( 'page_on_front' );
	if ( $front_id ) {
		update_post_meta( $front_id, '_yoast_wpseo_focuskw', 'best coffee shop in Hetauda J&B Coffee' );
		update_post_meta( $front_id, '_yoast_wpseo_title', 'J&B Coffee Hetauda | Best Coffee Shop and Cafe in Hetauda, Nepal' );
		update_post_meta( $front_id, '_yoast_wpseo_metadesc', 'J&B Coffee in Hetauda, Nepal is the best specialty coffee shop and cafe serving espresso, cold brew, homemade cakes, breakfast, brunch, and private dining. Experience warm Nepali hospitality, free WiFi, and cozy ambiance at Hetauda favorite neighborhood coffee house. Visit us today for the best coffee in Hetauda.' );
		$count++;
		$details[] = '[front page] (ID:' . $front_id . ')';
	}

	set_transient( 'jnb_yoast_populate_result', array( 'count' => $count, 'pages' => $details ), 60 );
	update_option( 'jnb_yoast_populate_done', 1 );
}
add_action( 'admin_init', 'jnbcoffee_bulk_populate_yoast' );

function jnbcoffee_yoast_populate_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$result = get_transient( 'jnb_yoast_populate_result' );
	if ( false !== $result ) {
		delete_transient( 'jnb_yoast_populate_result' );
		$list = '';
		if ( ! empty( $result['pages'] ) ) {
			$list = '<br><small>Updated: ' . esc_html( implode( ' | ', $result['pages'] ) ) . '</small>';
		}
		/* translators: %d: number of posts updated */
		echo '<div class="notice notice-success is-dismissible"><p><strong>' . esc_html__( 'Yoast SEO populated!', 'jnbcoffee' ) . '</strong> ' . sprintf( esc_html__( 'Updated %d posts.', 'jnbcoffee' ), intval( $result['count'] ) ) . $list . '</p></div>';
		return;
	}
	if ( ! defined( 'WPSEO_VERSION' ) && ! defined( 'WPSEO_PREMIUM_VERSION' ) && ! class_exists( 'WPSEO_Frontend' ) && ! function_exists( 'wpseo_init' ) ) {
		return;
	}
	if ( get_option( 'jnb_yoast_populate_done' ) ) {
		$url = esc_url( wp_nonce_url( admin_url( 'index.php?populate_yoast=1' ), 'jnb_populate_yoast', '_jnbnonce' ) );
		echo '<div class="notice notice-info is-dismissible"><p><strong>' . esc_html__( 'J&B Coffee | Yoast SEO', 'jnbcoffee' ) . '</strong> | <a href="' . $url . '">' . esc_html__( 'Re-populate ALL Yoast fields', 'jnbcoffee' ) . '</a> ' . esc_html__( '(overwrites existing).', 'jnbcoffee' ) . '</p></div>';
		return;
	}
	$url = esc_url( wp_nonce_url( admin_url( 'index.php?populate_yoast=1' ), 'jnb_populate_yoast', '_jnbnonce' ) );
	echo '<div class="notice notice-info is-dismissible"><p><strong>' . esc_html__( 'J&B Coffee | Yoast SEO', 'jnbcoffee' ) . '</strong> | <a href="' . $url . '">' . esc_html__( 'Click here', 'jnbcoffee' ) . '</a> ' . esc_html__( 'to auto-fill Yoast SEO fields for all pages, menu items, FAQs, team members, reviews, events, gallery items, and blog posts.', 'jnbcoffee' ) . '</p></div>';
}
add_action( 'admin_notices', 'jnbcoffee_yoast_populate_notice' );

/* -------------------------------------------------------------------------- */
/*  Certificate System (Admin GUI + Frontend Verification)                    */
/* -------------------------------------------------------------------------- */

/* === Certificate Dashboard === */
add_action( 'admin_menu', 'jnbcoffee_certificate_dashboard_page' );
function jnbcoffee_certificate_dashboard_page() {
	add_menu_page( __( 'Certificates', 'jnbcoffee' ), __( 'Certificates', 'jnbcoffee' ), 'manage_options', 'jnbcoffee-certs', 'jnbcoffee_render_cert_dashboard', 'dashicons-awards', 26 );
	add_submenu_page( 'jnbcoffee-certs', __( 'Dashboard', 'jnbcoffee' ), __( 'Dashboard', 'jnbcoffee' ), 'manage_options', 'jnbcoffee-certs', 'jnbcoffee_render_cert_dashboard' );
}

function jnbcoffee_cert_save() {
	if ( ! current_user_can( 'manage_options' ) ) wp_die( -1 );
	if ( ! wp_verify_nonce( $_POST['_jnb_cert_nonce'] ?? '', 'jnb_cert_save' ) ) wp_die( -1 );
	$id       = intval( $_POST['cert_id'] ?? 0 );
	$is_new   = ! $id;
	$name     = sanitize_text_field( $_POST['full_name'] ?? '' );
	if ( ! $name ) wp_send_json_error( 'Name required' );
	$ref      = sanitize_text_field( $_POST['reference'] ?? '' );
	if ( ! $ref ) {
		$ref = jnbcoffee_generate_unique_reference( 'certificate' );
	}
	if ( $id ) {
		$post = get_post( $id );
		if ( ! $post || 'certificate' !== $post->post_type ) wp_send_json_error( 'Invalid' );
		$current_ref = get_post_meta( $id, '_jnb_cert_reference', true );
		if ( $current_ref ) {
			$ref = $current_ref;
		}
	} else {
		$existing_ref = get_posts( array( 'post_type' => 'certificate', 'meta_key' => '_jnb_cert_reference', 'meta_value' => $ref, 'posts_per_page' => 1, 'fields' => 'ids', 'suppress_filters' => true ) );
		if ( ! empty( $existing_ref ) ) {
			wp_send_json_error( 'That reference already exists. Please leave it empty to auto-generate a new one.' );
		} else {
			$id = wp_insert_post( array( 'post_type' => 'certificate', 'post_title' => $name, 'post_status' => 'publish' ) );
			if ( is_wp_error( $id ) ) wp_send_json_error( 'Create failed' );
		}
	}
	$fields = array( 'gender', 'joined_as', 'duration', 'start_date', 'end_date', 'status' );
	foreach ( $fields as $k ) {
		$v = sanitize_text_field( $_POST[ $k ] ?? '' );
		update_post_meta( $id, '_jnb_cert_' . $k, $v );
	}
	update_post_meta( $id, '_jnb_cert_full_name', $name );
	update_post_meta( $id, '_jnb_cert_reference', $ref );
	wp_update_post( array( 'ID' => $id, 'post_title' => $name ) );
	$verify_link = jnbcoffee_certificate_verify_url( $ref );
	update_post_meta( $id, '_jnb_cert_qr_code', $verify_link );
	update_post_meta( $id, '_jnb_cert_verify_link', $verify_link );
	$visible = isset( $_POST['visible'] ) ? 1 : 0;
	update_post_meta( $id, '_jnb_cert_visible', $visible );
	wp_send_json_success( array( 'id' => $id, 'ref' => $ref, 'verify_link' => $verify_link ) );
}
add_action( 'wp_ajax_jnb_cert_save', 'jnbcoffee_cert_save' );

function jnbcoffee_generate_unique_reference( $scope = 'certificate' ) {
	$prefix = 'entry' === $scope ? 'JNB-E-' : 'JNB-C-';
	for ( $i = 0; $i < 25; $i++ ) {
		$ref = $prefix . strtoupper( wp_generate_password( 8, false, false ) );
		$cert_exists = get_posts( array(
			'post_type'        => 'certificate',
			'meta_key'         => '_jnb_cert_reference',
			'meta_value'       => $ref,
			'posts_per_page'   => 1,
			'fields'           => 'ids',
			'suppress_filters' => true,
		) );
		$entry_exists = get_posts( array(
			'post_type'        => 'jnb_entry',
			'meta_key'         => '_entry_reference',
			'meta_value'       => $ref,
			'posts_per_page'   => 1,
			'fields'           => 'ids',
			'suppress_filters' => true,
		) );
		if ( empty( $cert_exists ) && empty( $entry_exists ) ) {
			return $ref;
		}
	}
	return $prefix . strtoupper( time() );
}

function jnbcoffee_certificate_verify_url( $ref ) {
	return home_url( '/verify/' . rawurlencode( sanitize_text_field( $ref ) ) . '/' );
}

function jnbcoffee_cert_delete() {
	if ( ! current_user_can( 'manage_options' ) ) wp_die( -1 );
	if ( ! wp_verify_nonce( $_POST['_jnb_cert_nonce'] ?? '', 'jnb_cert_save' ) ) wp_die( -1 );
	$id = intval( $_POST['cert_id'] ?? 0 );
	if ( $id ) {
		$post = get_post( $id );
		if ( $post && 'certificate' === $post->post_type ) {
			wp_delete_post( $id, true );
			wp_send_json_success();
		}
	}
	wp_send_json_error();
}
add_action( 'wp_ajax_jnb_cert_delete', 'jnbcoffee_cert_delete' );

function jnbcoffee_cert_toggle_visible() {
	if ( ! current_user_can( 'manage_options' ) ) wp_die( -1 );
	if ( ! wp_verify_nonce( $_POST['_jnb_cert_nonce'] ?? '', 'jnb_cert_save' ) ) wp_die( -1 );
	$id = intval( $_POST['cert_id'] ?? 0 );
	if ( $id ) {
		$v = intval( $_POST['visible'] ?? 0 );
		update_post_meta( $id, '_jnb_cert_visible', $v );
		wp_send_json_success();
	}
	wp_send_json_error();
}
add_action( 'wp_ajax_jnb_cert_toggle_visible', 'jnbcoffee_cert_toggle_visible' );



function jnbcoffee_render_cert_dashboard( $profession = '' ) {
	if ( ! current_user_can( 'manage_options' ) ) wp_die( esc_html__( 'Access denied.', 'jnbcoffee' ) );
	if ( function_exists( 'jnbcoffee_render_cert_dashboard_premium' ) ) {
		jnbcoffee_render_cert_dashboard_premium( $profession );
		return;
	}
	$current_page = isset( $_GET['page'] ) ? sanitize_key( $_GET['page'] ) : 'jnbcoffee-certs';
	$search = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
	$paged  = isset( $_GET['paged'] ) ? max( 1, intval( $_GET['paged'] ) ) : 1;
	$per_page = 20;
	$args = array( 'post_type' => 'certificate', 'posts_per_page' => $per_page, 'paged' => $paged, 'post_status' => 'any', 'orderby' => 'title', 'order' => 'ASC', 'suppress_filters' => true );
	$meta_query = array();
	if ( $search ) {
		$meta_query[] = array(
			'relation' => 'OR',
			array( 'key' => '_jnb_cert_reference', 'value' => $search, 'compare' => 'LIKE' ),
			array( 'key' => '_jnb_cert_full_name', 'value' => $search, 'compare' => 'LIKE' ),
			array( 'key' => '_jnb_cert_joined_as', 'value' => $search, 'compare' => 'LIKE' ),
			array( 'key' => '_jnb_cert_gender', 'value' => $search, 'compare' => 'LIKE' ),
			array( 'key' => '_jnb_cert_status', 'value' => $search, 'compare' => 'LIKE' ),
		);
	}
	if ( $profession ) {
		$meta_query[] = array( 'key' => '_jnb_cert_joined_as', 'value' => $profession, 'compare' => '=' );
	}
	if ( $meta_query ) {
		if ( count( $meta_query ) > 1 ) {
			$meta_query['relation'] = 'AND';
		}
		$args['meta_query'] = $meta_query;
	}
	$q = new WP_Query( $args );
	$total = wp_count_posts( 'certificate' )->publish;
	?>
	<div class="wrap jnb-certs-wrap">
	<h1><?php echo $profession ? esc_html( sprintf( __( '%s Certificates', 'jnbcoffee' ), $profession ) ) : esc_html__( 'All Certificates', 'jnbcoffee' ); ?></h1>
	<div id="jnb-cert-notice" style="margin-bottom:16px;padding:12px;border-radius:4px;display:none;"></div>
<div style="display:flex;gap:12px;margin-bottom:16px;flex-wrap:wrap;align-items:center;">
	<div style="display:flex;gap:8px;flex-wrap:wrap;">
		<button type="button" class="button button-primary" onclick="jnbCertOpenForm(0)">+ <?php esc_html_e( 'Add New', 'jnbcoffee' ); ?></button>
		<button type="button" class="button" onclick="jnbCertExportCSV()"><?php esc_html_e( 'Export CSV', 'jnbcoffee' ); ?></button>
		<button type="button" class="button" style="display:none;" id="jnb-import-trigger"><?php esc_html_e( 'Import CSV', 'jnbcoffee' ); ?></button>
		<label for="jnb-csv-file" style="display:none;" id="jnb-import-label" class="button"><?php esc_html_e( 'Choose File', 'jnbcoffee' ); ?></label>
		<input type="file" id="jnb-csv-file" accept=".csv" style="display:none;">
	</div>
	<form method="get" style="display:inline-flex;gap:8px;margin-left:auto;">
		<input type="hidden" name="page" value="<?php echo esc_attr( $current_page ); ?>">
		<input type="text" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="<?php esc_attr_e( 'Search name or ref…', 'jnbcoffee' ); ?>">
		<button type="submit" class="button"><?php esc_html_e( 'Search', 'jnbcoffee' ); ?></button>
		<?php if ( $search ) echo '<a class="button" href="' . esc_url( admin_url( 'admin.php?page=' . $current_page ) ) . '">' . esc_html_e( 'Clear', 'jnbcoffee' ) . '</a>'; ?>
	</form>
</div>
	<table class="wp-list-table widefat fixed striped jnb-certs-table">
	<thead><tr>
		<th style="width:30px;">#</th>
		<th><?php esc_html_e( 'Name', 'jnbcoffee' ); ?></th>
		<th><?php esc_html_e( 'Gender', 'jnbcoffee' ); ?></th>
		<th><?php esc_html_e( 'Joined As', 'jnbcoffee' ); ?></th>
		<th><?php esc_html_e( 'Duration', 'jnbcoffee' ); ?></th>
		<th><?php esc_html_e( 'Start', 'jnbcoffee' ); ?></th>
		<th><?php esc_html_e( 'End', 'jnbcoffee' ); ?></th>
		<th><?php esc_html_e( 'Reference', 'jnbcoffee' ); ?></th>
		<th><?php esc_html_e( 'Status', 'jnbcoffee' ); ?></th>
		<th><?php esc_html_e( 'QR', 'jnbcoffee' ); ?></th>
		<th><?php esc_html_e( 'Visible', 'jnbcoffee' ); ?></th>
		<th style="width:120px;"><?php esc_html_e( 'Actions', 'jnbcoffee' ); ?></th>
	</tr></thead>
	<tbody>
	<?php if ( $q->have_posts() ) : $i = ( $paged - 1 ) * $per_page; while ( $q->have_posts() ) : $q->the_post(); $i++;
		$pid   = get_the_ID();
		$ref   = get_post_meta( $pid, '_jnb_cert_reference', true );
		$name  = get_the_title();
		$gender = get_post_meta( $pid, '_jnb_cert_gender', true );
		$joined = get_post_meta( $pid, '_jnb_cert_joined_as', true );
		$dur   = get_post_meta( $pid, '_jnb_cert_duration', true );
		$sd    = get_post_meta( $pid, '_jnb_cert_start_date', true );
		$ed    = get_post_meta( $pid, '_jnb_cert_end_date', true );
		$stat  = get_post_meta( $pid, '_jnb_cert_status', true );
		$qr    = get_post_meta( $pid, '_jnb_cert_qr_code', true );
		$vis   = get_post_meta( $pid, '_jnb_cert_visible', true );
		if ( '' === $vis ) $vis = 1;
		$vlink = home_url( '/verify/' . rawurlencode( $ref ) . '/' );
	?>
		<tr data-id="<?php echo intval( $pid ); ?>" data-qr="<?php echo esc_attr( $qr ); ?>">
			<td><?php echo intval( $i ); ?></td>
			<td><strong><?php echo esc_html( $name ); ?></strong></td>
			<td><?php echo esc_html( $gender ); ?></td>
			<td><?php echo esc_html( $joined ); ?></td>
			<td><?php echo esc_html( $dur ); ?></td>
			<td><?php echo esc_html( $sd ); ?></td>
			<td><?php echo esc_html( $ed ); ?></td>
			<td><code><?php echo esc_html( $ref ); ?></code></td>
			<td><span class="jnb-cert-status" data-status="<?php echo esc_attr( $stat ); ?>"><?php echo esc_html( $stat ?: '—' ); ?></span></td>
			<td><button type="button" class="button button-small" onclick="jnbCertDownloadQR(<?php echo intval( $pid ); ?>,this)"><?php esc_html_e( '⬇ QR', 'jnbcoffee' ); ?></button>
				<small style="display:block;font-size:10px;color:#999;word-break:break-all;max-width:100px;"><a href="<?php echo esc_url( $vlink ); ?>" target="_blank"><?php echo esc_html( $ref ); ?></a></small>
			</td>
			<td><button type="button" class="button button-small jnb-vis-toggle" data-visible="<?php echo intval( $vis ); ?>" onclick="jnbCertToggleVis(<?php echo intval( $pid ); ?>,this)"><?php echo $vis ? esc_html__( 'Hide', 'jnbcoffee' ) : esc_html__( 'Show', 'jnbcoffee' ); ?></button></td>
			<td>
				<button type="button" class="button button-small" onclick="jnbCertOpenForm(<?php echo intval( $pid ); ?>)"><?php esc_html_e( 'Edit', 'jnbcoffee' ); ?></button>
				<button type="button" class="button button-small" onclick="jnbCertDelete(<?php echo intval( $pid ); ?>)" style="color:#c0392b;"><?php esc_html_e( 'Del', 'jnbcoffee' ); ?></button>
			</td>
		</tr>
	<?php endwhile; else : ?>
		<tr><td colspan="12"><?php esc_html_e( 'No certificates found.', 'jnbcoffee' ); ?></td></tr>
	<?php endif; wp_reset_postdata(); ?>
	</tbody></table>
	<?php if ( $q->max_num_pages > 1 ) : ?>
	<div class="tablenav"><div class="tablenav-pages"><?php
		echo paginate_links( array( 'total' => $q->max_num_pages, 'current' => $paged, 'format' => '?paged=%#%', 'add_args' => array( 'page' => $current_page, 's' => $search ) ) );
	?></div></div>
	<?php endif; ?>

	<div id="jnb-cert-modal" style="display:none;position:fixed;inset:0;z-index:100000;background:rgba(0,0,0,.5);align-items:center;justify-content:center;">
		<div style="background:#fff;border-radius:12px;max-width:640px;width:94%;max-height:90vh;overflow-y:auto;padding:28px;box-shadow:0 20px 60px rgba(0,0,0,.3);position:relative;">
			<button type="button" style="position:absolute;top:12px;right:16px;font-size:24px;border:0;background:0;cursor:pointer;color:#999;line-height:1;" onclick="jnbCertCloseForm()">&times;</button>
			<h2 id="jnb-cert-modal-title" style="margin-top:0;"><?php esc_html_e( 'Add Certificate', 'jnbcoffee' ); ?></h2>
			<form id="jnb-cert-form">
				<input type="hidden" name="cert_id" id="jnb-cert-id" value="0">
				<input type="hidden" name="_jnb_cert_nonce" value="<?php echo esc_attr( wp_create_nonce( 'jnb_cert_save' ) ); ?>">
				<table class="form-table"><tbody>
					<tr><th scope="row"><?php esc_html_e( 'Full Name', 'jnbcoffee' ); ?></th><td><input type="text" name="full_name" id="f-name" class="regular-text" required><p id="f-name-note" class="description" style="display:none;color:#888;"><?php esc_html_e( 'Name cannot be changed after creation.', 'jnbcoffee' ); ?></p></td></tr>
					<tr><th scope="row"><?php esc_html_e( 'Gender', 'jnbcoffee' ); ?></th><td><select name="gender" id="f-gender"><option value="">—</option><option value="Male"><?php esc_html_e( 'Male', 'jnbcoffee' ); ?></option><option value="Female"><?php esc_html_e( 'Female', 'jnbcoffee' ); ?></option><option value="Other"><?php esc_html_e( 'Other', 'jnbcoffee' ); ?></option></select></td></tr>
					<tr><th scope="row"><?php esc_html_e( 'Joined As', 'jnbcoffee' ); ?></th><td><select name="joined_as" id="f-joined" class="regular-text"><option value="">—</option><option value="Barista Training">Barista Training</option><option value="Bakery Training">Bakery Training</option><option value="Cooking Training">Cooking Training</option><option value="Soft Skills Training">Soft Skills Training</option><option value="Tandoor Training">Tandoor Training</option><option value="Waiter / Waitress Training">Waiter / Waitress Training</option><option value="Bartending Training">Bartending Training</option><option value="Pizza Maker Training">Pizza Maker Training</option><option value="Sushi Training">Sushi Training</option></select></td></tr>
					<tr><th scope="row"><?php esc_html_e( 'Duration', 'jnbcoffee' ); ?></th><td><input type="text" name="duration" id="f-duration" class="regular-text"></td></tr>
					<tr><th scope="row"><?php esc_html_e( 'Start Date', 'jnbcoffee' ); ?></th><td><input type="date" name="start_date" id="f-start"></td></tr>
					<tr><th scope="row"><?php esc_html_e( 'End Date', 'jnbcoffee' ); ?></th><td><input type="date" name="end_date" id="f-end"></td></tr>
					<tr><th scope="row"><?php esc_html_e( 'Reference', 'jnbcoffee' ); ?></th><td><input type="text" name="reference" id="f-ref" class="regular-text" placeholder="<?php esc_attr_e( 'Auto-generate if empty', 'jnbcoffee' ); ?>"><p id="f-ref-note" class="description" style="display:none;color:#888;"><?php esc_html_e( 'Reference cannot be changed after creation.', 'jnbcoffee' ); ?></p><p class="description"><?php esc_html_e( 'Leave empty to auto-generate.', 'jnbcoffee' ); ?></p></td></tr>
					<tr><th scope="row"><?php esc_html_e( 'Status', 'jnbcoffee' ); ?></th><td><select name="status" id="f-status"><option value="">—</option><option value="Valid"><?php esc_html_e( 'Valid', 'jnbcoffee' ); ?></option><option value="Expired"><?php esc_html_e( 'Expired', 'jnbcoffee' ); ?></option><option value="Revoked"><?php esc_html_e( 'Revoked', 'jnbcoffee' ); ?></option></select></td></tr>
					<tr><th scope="row"><?php esc_html_e( 'QR Code URL', 'jnbcoffee' ); ?></th><td><input type="url" name="qr_code" id="f-qr" class="regular-text code" placeholder="https://example.com/qr.png"><p class="description"><?php esc_html_e( 'Optional. Paste a QR image URL or use the Generate button in the table.', 'jnbcoffee' ); ?></p></td></tr>
					<tr><th scope="row"><?php esc_html_e( 'Visible', 'jnbcoffee' ); ?></th><td><label><input type="checkbox" name="visible" id="f-visible" value="1" checked> <?php esc_html_e( 'Show on certificate lookup page', 'jnbcoffee' ); ?></label></td></tr>
				</tbody></table>
				<p><button type="submit" class="button button-primary"><?php esc_html_e( 'Save Certificate', 'jnbcoffee' ); ?></button> <button type="button" class="button" onclick="jnbCertCloseForm()"><?php esc_html_e( 'Cancel', 'jnbcoffee' ); ?></button></p>
			</form>
		</div>
	</div>

	<style>
	.jnb-certs-wrap .jnb-cert-status[data-status="Valid"] { color:#008000; font-weight:700; }
	.jnb-certs-wrap .jnb-cert-status[data-status="Expired"] { color:#cc6600; font-weight:700; }
	.jnb-certs-wrap .jnb-cert-status[data-status="Revoked"] { color:#cc0000; font-weight:700; }
	</style>
	<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
	<script>
	var jnbCertNonce = '<?php echo esc_js( wp_create_nonce( 'jnb_cert_save' ) ); ?>';
	var jnbFaviconUrl = '<?php echo esc_js( function_exists( 'jnbcoffee_qr_logo_url' ) ? jnbcoffee_qr_logo_url() : ( jnbcoffee_setting( 'favicon' ) ?: jnbcoffee_asset( 'logo.png' ) ) ); ?>';
	var jnbFaviconImg = null;
	if (jnbFaviconUrl) { jnbFaviconImg = new Image(); jnbFaviconImg.crossOrigin = 'anonymous'; jnbFaviconImg.src = jnbFaviconUrl; }
	function jnbCertOpenForm(id){
		document.getElementById('jnb-cert-id').value = id || 0;
		document.getElementById('jnb-cert-modal-title').textContent = id ? 'Edit Certificate' : 'Add Certificate';
		['f-name','f-gender','f-joined','f-duration','f-start','f-end','f-ref','f-status','f-qr'].forEach(function(el){ document.getElementById(el).value = ''; });
		['f-name','f-ref'].forEach(function(el){ document.getElementById(el).readOnly = false; });
		document.getElementById('f-name-note').style.display = 'none';
		document.getElementById('f-ref-note').style.display = 'none';
		document.getElementById('f-visible').checked = true;
		if(id){
			var row = document.querySelector('.jnb-certs-table tr[data-id="'+id+'"]');
			if(row){
				var cells = row.querySelectorAll('td');
				document.getElementById('f-name').value = cells[1].textContent.trim();
				document.getElementById('f-gender').value = cells[2].textContent.trim();
				document.getElementById('f-joined').value = cells[3].textContent.trim();
				document.getElementById('f-duration').value = cells[4].textContent.trim();
				document.getElementById('f-start').value = cells[5].textContent.trim();
				document.getElementById('f-end').value = cells[6].textContent.trim();
				document.getElementById('f-ref').value = cells[7].textContent.trim();
				var st = cells[8].querySelector('.jnb-cert-status');
				if(st) document.getElementById('f-status').value = st.getAttribute('data-status');
				var visBtn = cells[10].querySelector('.jnb-vis-toggle');
				if(visBtn) document.getElementById('f-visible').checked = visBtn.getAttribute('data-visible') == '1';
				var qr = row.getAttribute('data-qr');
				if(qr) document.getElementById('f-qr').value = qr;
			}
			document.getElementById('f-name').readOnly = true;
			document.getElementById('f-ref').readOnly = true;
			document.getElementById('f-name-note').style.display = 'block';
			document.getElementById('f-ref-note').style.display = 'block';
		}
		document.getElementById('jnb-cert-modal').style.display = 'flex';
	}
	function jnbCertCloseForm(){ document.getElementById('jnb-cert-modal').style.display = 'none'; }
document.getElementById('jnb-cert-form').addEventListener('submit',function(e){
		e.preventDefault();
		var data = new FormData(this);
		data.append('action','jnb_cert_save');
		data.append('_jnb_cert_nonce', jnbCertNonce);
		fetch(ajaxurl,{method:'POST',body:data}).then(function(r){ return r.json(); }).then(function(res){
			if(res.success){
				// Show success notice
				var notice = document.getElementById('jnb-cert-notice');
				notice.style.backgroundColor = '#d4edda';
				notice.style.color = '#155724';
				notice.style.border = '1px solid #c3e6cb';
				notice.textContent = 'Certificate saved successfully!';
				notice.style.display = 'block';
				// Reload after a short delay to let user see the notice
				setTimeout(function(){ location.reload(); }, 1500);
			}else{
				// Show error notice
				var notice = document.getElementById('jnb-cert-notice');
				notice.style.backgroundColor = '#f8d7da';
				notice.style.color = '#721c24';
				notice.style.border = '1px solid #f5c6cb';
				notice.textContent = 'Error: ' + (res.data || 'Unknown error');
				notice.style.display = 'block';
			}
		});
		});
	function jnbCertDelete(id){
		if(!confirm('Delete this certificate?')) return;
		var data = new FormData();
		data.append('action','jnb_cert_delete');
		data.append('cert_id',id);
		data.append('_jnb_cert_nonce', jnbCertNonce);
		fetch(ajaxurl,{method:'POST',body:data}).then(function(r){ return r.json(); }).then(function(res){
			if(res.success) location.reload();
			else alert('Delete failed');
		});
	}
	function jnbCertToggleVis(id,btn){
		var vis = btn.getAttribute('data-visible') == '1' ? 0 : 1;
		var data = new FormData();
		data.append('action','jnb_cert_toggle_visible');
		data.append('cert_id',id);
		data.append('visible',vis);
		data.append('_jnb_cert_nonce', jnbCertNonce);
		fetch(ajaxurl,{method:'POST',body:data}).then(function(r){ return r.json(); }).then(function(res){
			if(res.success){ btn.setAttribute('data-visible',vis); btn.textContent = vis ? 'Hide' : 'Show'; }
		});
	}
	function jnbQRWithLogo(cvs){
		var ctx = cvs.getContext('2d');
		var s = cvs.width, r = s * 0.16, cx = s/2, cy = s/2;
		ctx.fillStyle = '#fff';
		ctx.beginPath(); ctx.arc(cx, cy, r, 0, 2 * Math.PI); ctx.fill();
		if (jnbFaviconImg && jnbFaviconImg.complete && jnbFaviconImg.naturalWidth > 0) {
			ctx.save();
			ctx.beginPath(); ctx.arc(cx, cy, r, 0, 2 * Math.PI); ctx.clip();
			var imgSize = r * 1.6;
			ctx.drawImage(jnbFaviconImg, cx - imgSize/2, cy - imgSize/2, imgSize, imgSize);
			ctx.restore();
		} else {
			ctx.fillStyle = '#240202';
			ctx.font = 'bold ' + Math.round(s * 0.055) + 'px Poppins,Arial,sans-serif';
			ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
			ctx.fillText('J&B', cx, cy - Math.round(s * 0.01));
			ctx.fillStyle = '#7a3a3a';
			ctx.font = Math.round(s * 0.025) + 'px Poppins,Arial,sans-serif';
			ctx.fillText('COFFEE', cx, cy + Math.round(s * 0.045));
		}
		return cvs;
	}
	function jnbCertDownloadQR(id,btn){
		var row = btn.closest('tr');
		var ref = row.querySelector('td:nth-child(8) code');
		var nameEl = row.querySelector('td:nth-child(2)');
		if(!ref) return;
		var name = (nameEl ? nameEl.textContent.trim() : 'certificate').replace(/[^a-zA-Z0-9\-_ ]/g,'').replace(/\s+/g,'_');
		var joined = row.querySelector('td:nth-child(4)');
		var prof = (joined ? joined.textContent.trim() : 'training').replace(/[^a-zA-Z0-9\-_ ]/g,'').replace(/\s+/g,'_');
		var url = '<?php echo esc_js( home_url( '/verify/' ) ); ?>' + encodeURIComponent(ref.textContent.trim()) + '/';
		var div = document.createElement('div');
		div.style.position = 'absolute'; div.style.left = '-9999px';
		document.body.appendChild(div);
		if (typeof QRCode !== 'undefined') {
			new QRCode(div,{text:url,width:280,height:280,correctLevel:QRCode.CorrectLevel.H});
		}
		setTimeout(function(){
			var cvs = div.querySelector('canvas');
			if(cvs){ jnbQRWithLogo(cvs); var a = document.createElement('a'); a.download = name + '-' + prof + '-qr.png'; a.href = cvs.toDataURL('image/png'); a.click(); }
			document.body.removeChild(div);
		},300);
	}
	
	function jnbCertExportCSV(){
		// Create CSV content
		var csv = 'Reference,Name,Gender,Joined As,Duration,Start Date,End Date,Status,Visible,QR Code,Verify Link\\n';
		jQuery('.jnb-certs-table tbody tr').each(function(){
			var ref = jQuery(this).find('td:nth-child(8) code').text() || '';
			var name = jQuery(this).find('td:nth-child(2)').text() || '';
			var gender = jQuery(this).find('td:nth-child(3)').text() || '';
			var joined = jQuery(this).find('td:nth-child(4)').text() || '';
			var duration = jQuery(this).find('td:nth-child(5)').text() || '';
			var start = jQuery(this).find('td:nth-child(6)').text() || '';
			var end = jQuery(this).find('td:nth-child(7)').text() || '';
			var status = jQuery(this).find('.jnb-cert-status').attr('data-status') || '';
			var visible = jQuery(this).find('input[name="visible"]').is(':checked') ? 'Yes' : 'No';
			var qr = jQuery(this).find('input[name="qr_code"]').val() || '';
			var verify = jQuery(this).find('input[name="verify_link"]').val() || '';
			
			// Escape quotes and commas for CSV
			function escapeCSV(text) {
				if (text.includes('"') || text.includes(',') || text.includes('\\n')) {
					return '"' + text.replace(/"/g, '""') + '"';
				}
				return text;
			}
			
			csv += escapeCSV(ref) + ',' + 
			       escapeCSV(name) + ',' + 
			       escapeCSV(gender) + ',' + 
			       escapeCSV(joined) + ',' + 
			       escapeCSV(duration) + ',' + 
			       escapeCSV(start) + ',' + 
			       escapeCSV(end) + ',' + 
			       escapeCSV(status) + ',' + 
			       escapeCSV(visible) + ',' + 
			       escapeCSV(qr) + ',' + 
			       escapeCSV(verify) + '\\n';
		});
		
		// Create blob and download
		var blob = new Blob([csv], {type: 'text/csv;charset=utf-8;'});
		var url = URL.createObjectURL(blob);
		var a = document.createElement('a');
		a.href = url;
		var date = new Date();
		var dateStr = date.getFullYear() + 
		              ('0' + (date.getMonth() + 1)).slice(-2) + 
		              ('0' + date.getDate()).slice(-2);
		a.download = 'jnbcoffee_certificates_' + dateStr + '.csv';
		document.body.appendChild(a);
		a.click();
		document.body.removeChild(a);
		URL.revokeObjectURL(url);
		
		// Show success notice
		var notice = document.getElementById('jnb-cert-notice');
		notice.style.backgroundColor = '#d4edda';
		notice.style.color = '#155724';
		notice.style.border = '1px solid #c3e6cb';
		notice.textContent = 'Certificates exported successfully!';
		notice.style.display = 'block';
		setTimeout(function(){ notice.style.display = 'none'; }, 3000);
	}
	
	function jnbCertImportCSV(){
		var fileInput = document.getElementById('jnb-csv-file');
		var file = fileInput.files[0];
		if (!file) {
			alert('Please select a CSV file first');
			return;
		}
		
		var reader = new FileReader();
		reader.onload = function(e){
			var contents = e.target.result;
			var lines = contents.split('\\n');
			if (lines.length < 2) {
				alert('CSV file appears to be empty or invalid');
				return;
			}
			
			var headers = lines[0].split(',');
			var successCount = 0;
			var errorCount = 0;
			
			// Process each row (skip header)
			for (var i = 1; i < lines.length; i++) {
				var line = lines[i].trim();
				if (!line) continue;
				
				// Simple CSV parsing (handles quoted fields)
				var values = [];
				var current = '';
				var inQuotes = false;
				for (var j = 0; j < line.length; j++) {
					var char = line[j];
					if (char === '"' && line[j+1] === '"') {
						current += '"';
						j++; // Skip next quote
					} else if (char === '"') {
						inQuotes = !inQuotes;
					} else if (char === ',' && !inQuotes) {
						values.push(current);
						current = '';
					} else {
						current += char;
					}
				}
				values.push(current); // Add last field
				
				// Map values to fields
				var data = {};
				for (var j = 0; j < Math.min(headers.length, values.length); j++) {
					var header = headers[j].trim().toLowerCase();
					var value = values[j] ? values[j].trim() : '';
					data[header] = value;
				}
				
				// Validate required fields
				if (!data['name'] || !data['reference']) {
					errorCount++;
					continue;
				}
				
				// Prepare data for AJAX
				var formData = new FormData();
				formData.append('action', 'jnb_cert_save');
				formData.append('_jnb_cert_nonce', jnbCertNonce);
				formData.append('full_name', data['name'] || '');
				formData.append('gender', data['gender'] || '');
				formData.append('joined_as', data['joined as'] || data['joined_as'] || '');
				formData.append('duration', data['duration'] || '');
				formData.append('start_date', data['start date'] || data['start_date'] || '');
				formData.append('end_date', data['end date'] || data['end_date'] || '');
				formData.append('status', data['status'] || '');
				formData.append('reference', data['reference'] || '');
				formData.append('visible', data['visible'] && (data['visible'].toLowerCase() === 'yes' || data['visible'] === '1') ? '1' : '0');
				formData.append('qr_code', data['qr code'] || data['qr_code'] || '');
				
				// Send AJAX request
				jQuery.ajax({
					url: ajaxurl,
					type: 'POST',
					data: formData,
					processData: false,
					contentType: false,
					success: function(response){
						if (response.success) {
							successCount++;
						} else {
							errorCount++;
							console.error('Import error:', response.data);
						}
						
						// If this was the last row, show results
						if (i === lines.length - 1) {
							var notice = document.getElementById('jnb-cert-notice');
							if (errorCount === 0) {
								notice.style.backgroundColor = '#d4edda';
								notice.style.color = '#155724';
								notice.style.border = '1px solid #c3e6cb';
							} else {
								notice.style.backgroundColor = '#fff3cd';
								notice.style.color = '#856404';
								notice.style.border = '1px solid #ffeeba';
							}
							notice.textContent = 'Import completed: ' + successCount + ' successful, ' + errorCount + ' failed';
							notice.style.display = 'block';
							setTimeout(function(){ 
								notice.style.display = 'none'; 
								// Reload page to show new data
								location.reload();
							}, 3000);
						}
					},
					error: function(){
						errorCount++;
						if (i === lines.length - 1) {
							var notice = document.getElementById('jnb-cert-notice');
							notice.style.backgroundColor = '#f8d7da';
							notice.style.color = '#721c24';
							notice.style.border = '1px solid #f5c6cb';
							notice.textContent = 'Import completed with errors: ' + successCount + ' successful, ' + errorCount + ' failed';
							notice.style.display = 'block';
							setTimeout(function(){ 
								notice.style.display = 'none'; 
								location.reload();
							}, 3000);
						}
					}
				});
			}
		};
		reader.onerror = function(){
			alert('Error reading CSV file');
		};
		reader.readAsText(file);
	}
	
	// Handle file selection
	document.getElementById('jnb-csv-file').addEventListener('change', function(){
		if (this.files.length > 0) {
			document.getElementById('jnb-import-label').textContent = this.files[0].name;
			jnbCertImportCSV(); // Auto-import on file select
			this.value = ''; // Reset for next selection
		}
	});
	
	// Handle import button click
	document.getElementById('jnb-import-trigger').addEventListener('click', function(){
		document.getElementById('jnb-csv-file').click();
	});
	</script>

	<?php
	/* ---- Form Entries section on same page ---- */
	$e_search = isset( $_GET['es'] ) ? sanitize_text_field( wp_unslash( $_GET['es'] ) ) : '';
	$e_paged  = isset( $_GET['epaged'] ) ? max( 1, intval( $_GET['epaged'] ) ) : 1;
	$e_per_page = 20;
	$e_args = array( 'post_type' => 'jnb_entry', 'posts_per_page' => $e_per_page, 'paged' => $e_paged, 'post_status' => 'any', 'orderby' => 'date', 'order' => 'DESC', 'suppress_filters' => true );
	if ( $e_search ) {
		$e_args['meta_query'] = array( 'relation' => 'OR',
			array( 'key' => '_entry_reference', 'value' => $e_search, 'compare' => 'LIKE' ),
			array( 'key' => '_entry_email', 'value' => $e_search, 'compare' => 'LIKE' ),
			array( 'key' => '_entry_data', 'value' => $e_search, 'compare' => 'LIKE' ),
		);
	}
	$eq = new WP_Query( $e_args );
	?>
	<hr style="margin:32px 0;">
	<h2 style="display:inline-block;vertical-align:middle;"><?php esc_html_e( 'Form Entries', 'jnbcoffee' ); ?></h2>
	<span style="font-size:.8rem;color:#888;margin-left:12px;"><?php esc_html_e( '(click a row to expand details)', 'jnbcoffee' ); ?></span>
	<div style="display:flex;gap:12px;margin-bottom:16px;align-items:center;">
		<form method="get" style="display:inline-flex;gap:8px;margin-left:auto;">
			<input type="hidden" name="page" value="<?php echo esc_attr( $current_page ); ?>">
			<input type="text" name="es" value="<?php echo esc_attr( $e_search ); ?>" placeholder="<?php esc_attr_e( 'Search ref, name, email…', 'jnbcoffee' ); ?>">
			<button type="submit" class="button"><?php esc_html_e( 'Search', 'jnbcoffee' ); ?></button>
			<?php if ( $e_search ) echo '<a class="button" href="' . esc_url( admin_url( 'admin.php?page=' . $current_page ) ) . '">' . esc_html__( 'Clear', 'jnbcoffee' ) . '</a>'; ?>
		</form>
	</div>
	<table class="wp-list-table widefat fixed striped">
	<thead><tr>
		<th style="width:30px;">#</th>
		<th><?php esc_html_e( 'Reference', 'jnbcoffee' ); ?></th>
		<th><?php esc_html_e( 'Name', 'jnbcoffee' ); ?></th>
		<th><?php esc_html_e( 'Email', 'jnbcoffee' ); ?></th>
		<th><?php esc_html_e( 'Phone', 'jnbcoffee' ); ?></th>
		<th><?php esc_html_e( 'Form', 'jnbcoffee' ); ?></th>
		<th><?php esc_html_e( 'Course', 'jnbcoffee' ); ?></th>
		<th><?php esc_html_e( 'Date', 'jnbcoffee' ); ?></th>
		<th style="width:70px;">⬇ QR</th>
	</tr></thead>
	<tbody>
	<?php if ( $eq->have_posts() ) : $ei = ( $e_paged - 1 ) * $e_per_page; while ( $eq->have_posts() ) : $eq->the_post(); $ei++;
		$epid   = get_the_ID();
		$eed    = get_post_meta( $epid, '_entry_data', true );
		$eref   = is_array( $eed ) && isset( $eed['reference'] ) ? $eed['reference'] : get_post_meta( $epid, '_entry_reference', true );
		$ename  = is_array( $eed ) && isset( $eed['name'] ) ? $eed['name'] : get_the_title();
		$eemail = is_array( $eed ) && isset( $eed['email'] ) ? $eed['email'] : '';
		$ephone = is_array( $eed ) && isset( $eed['phone'] ) ? $eed['phone'] : '';
		$eform  = is_array( $eed ) && isset( $eed['form_type'] ) ? $eed['form_type'] : get_post_meta( $epid, '_entry_form', true );
		$ecourse = is_array( $eed ) && isset( $eed['extra']['course'] ) ? $eed['extra']['course'] : '';
		$emessage = is_array( $eed ) && isset( $eed['message'] ) ? $eed['message'] : '';
		$elevel = is_array( $eed ) && isset( $eed['level'] ) ? $eed['level'] : '';
		$enote  = is_array( $eed ) && isset( $eed['note'] ) ? $eed['note'] : '';
		$everify_url = $eref ? home_url( '/verify/' . rawurlencode( $eref ) . '/' ) : '';
	?><tr class="jnb-entry-row" onclick="jnbEntryView(<?php echo intval( $ei ); ?>)" style="cursor:pointer;">
		<td><?php echo intval( $ei ); ?></td>
		<td><code><?php echo esc_html( $eref ?: '—' ); ?></code></td>
		<td><strong><?php echo esc_html( $ename ); ?></strong></td>
		<td><?php echo esc_html( $eemail ); ?></td>
		<td><?php echo esc_html( $ephone ); ?></td>
		<td><?php echo esc_html( $eform ); ?></td>
		<td><?php echo esc_html( $ecourse ); ?></td>
		<td><?php echo esc_html( get_the_date( 'Y-m-d H:i' ) ); ?></td>
		<td style="cursor:default;" onclick="event.stopPropagation();jnbEntryDownloadQR('<?php echo esc_js( $everify_url ); ?>','<?php echo esc_js( $ename ); ?>','<?php echo esc_js( $ecourse ?: 'entry' ); ?>')"><button type="button" class="button button-small">⬇ QR</button></td>
	</tr>
	<tr id="entry-detail-<?php echo intval( $ei ); ?>" style="display:none;">
		<td colspan="9" style="background:#f9f9f9;padding:16px 20px;">
			<div style="display:grid;grid-template-columns:1fr 1fr;gap:8px 24px;max-width:600px;">
				<strong><?php esc_html_e( 'Name:', 'jnbcoffee' ); ?></strong> <span><?php echo esc_html( $ename ); ?></span>
				<strong><?php esc_html_e( 'Email:', 'jnbcoffee' ); ?></strong> <span><?php echo esc_html( $eemail ); ?></span>
				<strong><?php esc_html_e( 'Phone:', 'jnbcoffee' ); ?></strong> <span><?php echo esc_html( $ephone ); ?></span>
				<strong><?php esc_html_e( 'Form:', 'jnbcoffee' ); ?></strong> <span><?php echo esc_html( $eform ); ?></span>
				<strong><?php esc_html_e( 'Course:', 'jnbcoffee' ); ?></strong> <span><?php echo esc_html( $ecourse ); ?></span>
				<strong><?php esc_html_e( 'Level:', 'jnbcoffee' ); ?></strong> <span><?php echo esc_html( $elevel ); ?></span>
				<?php if ( $emessage ) : ?><strong style="align-self:start;"><?php esc_html_e( 'Message:', 'jnbcoffee' ); ?></strong> <span><?php echo esc_html( $emessage ); ?></span><?php endif; ?>
				<?php if ( $enote ) : ?><strong style="align-self:start;"><?php esc_html_e( 'Note:', 'jnbcoffee' ); ?></strong> <span><?php echo esc_html( $enote ); ?></span><?php endif; ?>
			</div>
		</td>
	</tr>
	<?php endwhile; else : ?>
		<tr><td colspan="10"><?php esc_html_e( 'No entries found.', 'jnbcoffee' ); ?></td></tr>
	<?php endif; wp_reset_postdata(); ?>
	</tbody></table>
	<?php if ( $eq->max_num_pages > 1 ) : ?>
	<div class="tablenav"><div class="tablenav-pages"><?php
		echo paginate_links( array( 'total' => $eq->max_num_pages, 'current' => $e_paged, 'format' => '?epaged=%#%&page=' . $current_page, 'add_args' => array( 'es' => $e_search ) ) );
	?></div></div>
	<?php endif; ?>
	<script>
	function jnbEntryDownloadQR(url, name, prof) {
		var n = name.replace(/[^a-zA-Z0-9\-_ ]/g,'').replace(/\s+/g,'_');
		var p = prof.replace(/[^a-zA-Z0-9\-_ ]/g,'').replace(/\s+/g,'_');
		var d = document.createElement('div');
		d.style.position = 'absolute'; d.style.left = '-9999px';
		document.body.appendChild(d);
		if (typeof QRCode !== 'undefined') {
			new QRCode(d,{text:url,width:280,height:280,correctLevel:QRCode.CorrectLevel.H});
		}
		setTimeout(function(){
			var c = d.querySelector('canvas');
			if(c){ jnbQRWithLogo(c); var a = document.createElement('a'); a.download = n + '-' + p + '-qr.png'; a.href = c.toDataURL('image/png'); a.click(); }
			document.body.removeChild(d);
		},300);
	}
	function jnbEntryView(id){
		var r = document.getElementById('entry-detail-'+id);
		if(r) r.style.display = r.style.display === 'none' ? 'table-row' : 'none';
	}
	</script>
	</div>
	<?php
}

// ====== CONSOLIDATED DESIGN SYSTEM ADMIN PAGE ======
add_action( 'admin_menu', 'jnbcoffee_design_system_menu' );
function jnbcoffee_design_system_menu() {
	add_submenu_page( 'themes.php', __( 'Design System', 'jnbcoffee' ), __( 'Design System', 'jnbcoffee' ), 'manage_options', 'jnbcoffee-design', 'jnbcoffee_render_design_system_page' );
	add_submenu_page( 'themes.php', __( 'Site Images', 'jnbcoffee' ), __( 'Site Images', 'jnbcoffee' ), 'manage_options', 'jnbcoffee-site-images', 'jnbcoffee_render_site_images_page' );
}

function jnbcoffee_site_image_slots() {
	return array(
		'logo' => array(
			'label'  => __( 'Site Logo', 'jnbcoffee' ),
			'w'      => 500,
			'h'      => 500,
			'helper' => __( 'Main brand logo. Transparent PNG is supported and preserved.', 'jnbcoffee' ),
		),
		'favicon' => array(
			'label'  => __( 'Favicon', 'jnbcoffee' ),
			'w'      => 512,
			'h'      => 512,
			'helper' => __( 'Browser tab icon and fallback QR center logo.', 'jnbcoffee' ),
		),
		'qr_logo' => array(
			'label'  => __( 'QR Center Logo', 'jnbcoffee' ),
			'w'      => 400,
			'h'      => 400,
			'helper' => __( 'Logo placed in the center of admin QR previews and downloaded QR PNG files. Use a transparent PNG for best results.', 'jnbcoffee' ),
		),
	);
}

function jnbcoffee_render_site_images_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have sufficient permissions.', 'jnbcoffee' ) );
	}
	$slots = jnbcoffee_site_image_slots();
	if ( isset( $_POST['jnb_site_images_save'] ) && isset( $_POST['_jnbnonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_jnbnonce'] ) ), 'jnb_site_images_save' ) ) {
		foreach ( $slots as $key => $slot ) {
			$value = isset( $_POST[ $key ] ) ? esc_url_raw( wp_unslash( $_POST[ $key ] ) ) : '';
			set_theme_mod( 'jnbcoffee_' . $key, $value );
		}
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Site images saved. QR previews and downloads will use the QR Center Logo.', 'jnbcoffee' ) . '</p></div>';
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Site Images', 'jnbcoffee' ); ?></h1>
		<p><?php esc_html_e( 'Upload brand images visually. The QR Center Logo is automatically drawn in the middle of admin QR previews and downloaded QR PNG files.', 'jnbcoffee' ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'jnb_site_images_save', '_jnbnonce' ); ?>
			<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:18px;max-width:1100px;">
				<?php foreach ( $slots as $key => $slot ) : ?>
				<div style="background:#fff;border:1px solid #dcdcde;border-radius:10px;padding:18px;">
					<?php
					$value = jnbcoffee_setting( $key, '' );
					if ( function_exists( 'jnbcoffee_smart_upload_field' ) ) {
						jnbcoffee_smart_upload_field(
							array(
								'key'      => $key,
								'label'    => $slot['label'],
								'w'        => $slot['w'],
								'h'        => $slot['h'],
								'rendered' => $slot['helper'],
							),
							$value
						);
					} else {
						echo '<label for="' . esc_attr( $key ) . '">' . esc_html( $slot['label'] ) . '</label>';
						echo '<input type="url" class="regular-text" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '">';
						echo '<p class="description">' . esc_html( $slot['helper'] ) . '</p>';
					}
					?>
				</div>
				<?php endforeach; ?>
			</div>
			<p class="submit"><button type="submit" name="jnb_site_images_save" class="button button-primary"><?php esc_html_e( 'Save Site Images', 'jnbcoffee' ); ?></button></p>
		</form>
	</div>
	<?php
}

function jnbcoffee_design_system_config() {
	return array(
		'cards' => array(
			'label' => __( 'Cards', 'jnbcoffee' ),
			'desc'  => __( 'Global card design presets used across the site.', 'jnbcoffee' ),
			'fields' => array(
				'card_radius' => array( __( 'Card Border Radius', 'jnbcoffee' ), 'select', '12', array( '0' => '0px', '4' => '4px', '8' => '8px', '10' => '10px', '12' => '12px', '16' => '16px', '20' => '20px', '22' => '22px' ) ),
				'card_shadow' => array( __( 'Card Shadow', 'jnbcoffee' ), 'select', '1', array( '0' => 'None', '1' => 'Soft (0 2px 8px)', '2' => 'Medium (0 4px 16px)', '3' => 'Strong (0 8px 32px)' ) ),
				'card_hover' => array( __( 'Card Hover Effect', 'jnbcoffee' ), 'select', 'lift', array( 'none' => 'None', 'lift' => 'Lift up', 'shadow' => 'Deepen shadow', 'lift-shadow' => 'Lift + shadow', 'border' => 'Border accent' ) ),
				'card_hover_lift' => array( __( 'Hover Lift Distance', 'jnbcoffee' ), 'select', '6', array( '2' => '2px', '4' => '4px', '6' => '6px', '8' => '8px', '10' => '10px' ) ),
				'card_aspect_ratio' => array( __( 'Default Card Image Ratio', 'jnbcoffee' ), 'select', '4:3', array( '1:1' => 'Square 1:1', '4:3' => 'Landscape 4:3', '16:9' => 'Wide 16:9', '3:2' => 'Photo 3:2', '3:4' => 'Portrait 3:4' ) ),
				'card_button_style' => array( __( 'Card Button Style', 'jnbcoffee' ), 'select', 'text-link', array( 'text-link' => 'Text link', 'button-sm' => 'Small button', 'button-full' => 'Full-width button' ) ),
				'card_badge_style' => array( __( 'Card Badge Style', 'jnbcoffee' ), 'select', 'pill', array( 'pill' => 'Pill', 'corner' => 'Corner ribbon', 'none' => 'Hidden' ) ),
			),
		),
		'blog' => array(
			'label' => __( 'Blog', 'jnbcoffee' ),
			'desc'  => __( 'Blog page layout and post display settings.', 'jnbcoffee' ),
			'fields' => array(
				'blog_layout' => array( __( 'Blog Page Layout', 'jnbcoffee' ), 'select', 'grid', array( 'grid' => 'Grid (2-3 columns)', 'list' => 'List (single column)', 'classic' => 'Classic (featured image top)' ) ),
				'blog_sidebar' => array( __( 'Show Sidebar', 'jnbcoffee' ), 'checkbox', '1' ),
				'blog_excerpt_length' => array( __( 'Excerpt Length (words)', 'jnbcoffee' ), 'number', '20' ),
				'blog_read_more' => array( __( 'Read More Text', 'jnbcoffee' ), 'text', 'Read guide' ),
				'blog_hero_title' => array( __( 'Blog Hero Title', 'jnbcoffee' ), 'text', 'Blog' ),
				'blog_hero_subtitle' => array( __( 'Blog Hero Subtitle', 'jnbcoffee' ), 'text', 'Stories, guides & coffee wisdom from Hetauda' ),
				'blog_read_all_text' => array( __( '"View All" Button Text', 'jnbcoffee' ), 'text', 'View all guides' ),
				'single_author_box' => array( __( 'Show Author Box on Posts', 'jnbcoffee' ), 'checkbox', '1' ),
				'single_related_posts' => array( __( 'Show Related Posts', 'jnbcoffee' ), 'checkbox', '1' ),
				'single_social_share' => array( __( 'Show Social Share', 'jnbcoffee' ), 'checkbox', '1' ),
				'single_breadcrumb' => array( __( 'Show Breadcrumb on Posts', 'jnbcoffee' ), 'checkbox', '1' ),
			),
		),
		'hero' => array(
			'label' => __( 'Hero Settings', 'jnbcoffee' ),
			'desc'  => __( 'Default hero text and styling for pages. Each page can override these per-edit-screen.', 'jnbcoffee' ),
			'fields' => array(
				'hero_alignment' => array( __( 'Hero Text Alignment', 'jnbcoffee' ), 'select', 'center', array( 'left' => 'Left', 'center' => 'Center', 'right' => 'Right' ) ),
				'hero_height' => array( __( 'Hero Height', 'jnbcoffee' ), 'select', 'full', array( 'small' => 'Small (300px)', 'medium' => 'Medium (400px)', 'full' => 'Full (60vh)', 'tall' => 'Tall (80vh)' ) ),
				'hero_overlay_opacity' => array( __( 'Hero Overlay Opacity', 'jnbcoffee' ), 'select', '50', array( '30' => '30%', '40' => '40%', '50' => '50%', '60' => '60%', '70' => '70%' ) ),
				'hero_breadcrumb' => array( __( 'Show Breadcrumb in Hero', 'jnbcoffee' ), 'checkbox', '1' ),
				'hero_cta_style' => array( __( 'Hero CTA Button Style', 'jnbcoffee' ), 'select', 'button', array( 'button' => 'Solid button', 'outline' => 'Outline button', 'text' => 'Text link', 'none' => 'No CTA' ) ),
				'hero_alt_template' => array( __( 'Hero Image Alt Template', 'jnbcoffee' ), 'text', '%s at %s in Hetauda, Nepal' ),
			),
		),
		'forms' => array(
			'label' => __( 'Forms', 'jnbcoffee' ),
			'desc'  => __( 'Form field labels, placeholders, and validation messages.', 'jnbcoffee' ),
			'fields' => array(
				'form_kicker' => array( __( 'Form Eyebrow Label', 'jnbcoffee' ), 'text', 'Quick Inquiry' ),
				'form_contact_title' => array( __( 'Contact Form Title', 'jnbcoffee' ), 'text', 'Send us a message' ),
				'form_contact_text' => array( __( 'Contact Form Intro', 'jnbcoffee' ), 'textarea', 'Share your question and our team will reply as soon as possible.' ),
				'form_event_title' => array( __( 'Event Form Title', 'jnbcoffee' ), 'text', 'Plan your event' ),
				'form_event_text' => array( __( 'Event Form Intro', 'jnbcoffee' ), 'textarea', 'Tell us your date, guest count, and celebration style so we can guide the next step.' ),
				'form_franchise_title' => array( __( 'Franchise Form Title', 'jnbcoffee' ), 'text', 'Start your franchise inquiry' ),
				'form_franchise_text' => array( __( 'Franchise Form Intro', 'jnbcoffee' ), 'textarea', 'Share your location and investment plan so we can review fit and follow up.' ),
				'form_training_title' => array( __( 'Training Form Title', 'jnbcoffee' ), 'text', 'Enroll in training' ),
				'form_training_text' => array( __( 'Training Form Intro', 'jnbcoffee' ), 'textarea', 'Choose a course and send your details. We will contact you with schedule and fee information.' ),
				'form_label_name' => array( __( 'Name Field Label', 'jnbcoffee' ), 'text', 'Name' ),
				'form_label_email' => array( __( 'Email Field Label', 'jnbcoffee' ), 'text', 'Email' ),
				'form_label_phone' => array( __( 'Phone Field Label', 'jnbcoffee' ), 'text', 'Phone' ),
				'form_label_message' => array( __( 'Message Field Label', 'jnbcoffee' ), 'text', 'Message' ),
				'form_placeholder_name' => array( __( 'Name Placeholder', 'jnbcoffee' ), 'text', '' ),
				'form_placeholder_email' => array( __( 'Email Placeholder', 'jnbcoffee' ), 'text', '' ),
				'form_placeholder_phone' => array( __( 'Phone Placeholder', 'jnbcoffee' ), 'text', '+977 98...' ),
				'form_placeholder_message' => array( __( 'Message Placeholder', 'jnbcoffee' ), 'text', '' ),
				'form_select_placeholder' => array( __( 'Dropdown Placeholder', 'jnbcoffee' ), 'text', 'Select an option' ),
				'form_select_range_placeholder' => array( __( 'Range Dropdown Placeholder', 'jnbcoffee' ), 'text', 'Select a range' ),
				'form_label_event_date' => array( __( 'Event Date Label', 'jnbcoffee' ), 'text', 'Preferred Date' ),
				'form_label_guests' => array( __( 'Guest Count Label', 'jnbcoffee' ), 'text', 'Guests' ),
				'form_placeholder_guests' => array( __( 'Guest Count Placeholder', 'jnbcoffee' ), 'text', 'How many people?' ),
				'form_label_event_type' => array( __( 'Event Type Label', 'jnbcoffee' ), 'text', 'Event Type' ),
				'form_label_package' => array( __( 'Package Label', 'jnbcoffee' ), 'text', 'Package' ),
				'form_label_notes' => array( __( 'Event Notes Label', 'jnbcoffee' ), 'text', 'Notes' ),
				'form_event_option_birthday' => array( __( 'Event Option: Birthday', 'jnbcoffee' ), 'text', 'Birthday' ),
				'form_event_option_anniversary' => array( __( 'Event Option: Anniversary', 'jnbcoffee' ), 'text', 'Anniversary' ),
				'form_event_option_corporate' => array( __( 'Event Option: Corporate', 'jnbcoffee' ), 'text', 'Corporate' ),
				'form_event_option_baby' => array( __( 'Event Option: Baby Shower', 'jnbcoffee' ), 'text', 'Baby Shower' ),
				'form_event_option_private' => array( __( 'Event Option: Private Dining', 'jnbcoffee' ), 'text', 'Private Dining' ),
				'form_option_other' => array( __( 'Option: Other', 'jnbcoffee' ), 'text', 'Other' ),
				'form_label_location' => array( __( 'Franchise Location Label', 'jnbcoffee' ), 'text', 'Location Preference' ),
				'form_placeholder_location' => array( __( 'Franchise Location Placeholder', 'jnbcoffee' ), 'text', 'e.g. Bharatpur, Pokhara' ),
				'form_label_investment' => array( __( 'Investment Range Label', 'jnbcoffee' ), 'text', 'Investment Range' ),
				'form_investment_under_10' => array( __( 'Investment Option: Under 10 Lakhs', 'jnbcoffee' ), 'text', 'Under 10 Lakhs' ),
				'form_investment_10_25' => array( __( 'Investment Option: 10 - 25 Lakhs', 'jnbcoffee' ), 'text', '10 - 25 Lakhs' ),
				'form_investment_25_50' => array( __( 'Investment Option: 25 - 50 Lakhs', 'jnbcoffee' ), 'text', '25 - 50 Lakhs' ),
				'form_investment_50_plus' => array( __( 'Investment Option: 50 Lakhs+', 'jnbcoffee' ), 'text', '50 Lakhs+' ),
				'form_label_course' => array( __( 'Training Course Label', 'jnbcoffee' ), 'text', 'Course' ),
				'form_label_duration' => array( __( 'Training Duration Label', 'jnbcoffee' ), 'text', 'Duration' ),
				'form_label_experience' => array( __( 'Experience Field Label', 'jnbcoffee' ), 'text', 'Experience' ),
				'form_placeholder_experience' => array( __( 'Experience Placeholder', 'jnbcoffee' ), 'text', 'Tell us about your background...' ),
				'form_btn_contact' => array( __( 'Contact Submit Button Text', 'jnbcoffee' ), 'text', 'Send Message' ),
				'form_btn_booking' => array( __( 'Booking Submit Button Text', 'jnbcoffee' ), 'text', 'Send Booking' ),
				'form_btn_franchise' => array( __( 'Franchise Submit Button Text', 'jnbcoffee' ), 'text', 'Send Inquiry' ),
				'form_btn_training' => array( __( 'Training Submit Button Text', 'jnbcoffee' ), 'text', 'Enroll Now' ),
				'form_validation_required' => array( __( 'Required Field Error', 'jnbcoffee' ), 'text', 'This field is required' ),
				'form_validation_email' => array( __( 'Invalid Email Error', 'jnbcoffee' ), 'text', 'Please enter a valid email address' ),
				'form_validation_name_required' => array( __( 'Name Required Message', 'jnbcoffee' ), 'text', 'Please enter your name.' ),
				'form_validation_name_long' => array( __( 'Name Too Long Message', 'jnbcoffee' ), 'text', 'Name must be under 100 characters.' ),
				'form_validation_email_required' => array( __( 'Email Required Message', 'jnbcoffee' ), 'text', 'Please enter your email address.' ),
				'form_validation_email_invalid' => array( __( 'Email Invalid Message', 'jnbcoffee' ), 'text', 'Please enter a valid email address.' ),
				'form_validation_message_required' => array( __( 'Message Required Message', 'jnbcoffee' ), 'text', 'Please write a short message.' ),
				'form_validation_message_long' => array( __( 'Message Too Long Message', 'jnbcoffee' ), 'text', 'Message must be under 50000 characters.' ),
				'form_validation_date_required' => array( __( 'Event Date Required Message', 'jnbcoffee' ), 'text', 'Please choose a preferred date.' ),
				'form_validation_guests_required' => array( __( 'Guest Count Required Message', 'jnbcoffee' ), 'text', 'Please enter the guest count.' ),
				'form_validation_wait' => array( __( 'Too Fast Submission Message', 'jnbcoffee' ), 'text', 'Please wait a moment before sending the form.' ),
				'form_validation_rate_limit' => array( __( 'Rate Limit Message', 'jnbcoffee' ), 'text', 'Too many attempts. Please wait and try again.' ),
				'form_sending_text' => array( __( 'Sending Button Text', 'jnbcoffee' ), 'text', 'Sending...' ),
				'form_saved_only_message' => array( __( 'Saved Without Email Message', 'jnbcoffee' ), 'textarea', 'Thank you! Your message has been received. Our team can view it in the admin dashboard.' ),
				'form_reference_label' => array( __( 'Reference Label', 'jnbcoffee' ), 'text', 'Your reference' ),
			),
		),
		'certificate' => array(
			'label' => __( 'Certificate', 'jnbcoffee' ),
			'desc'  => __( 'Text and messages for the certificate verification page.', 'jnbcoffee' ),
			'fields' => array(
				'cert_page_title' => array( __( 'Verification Page Title', 'jnbcoffee' ), 'text', 'Certificate Verification' ),
				'cert_page_subtitle' => array( __( 'Verification Page Subtitle', 'jnbcoffee' ), 'text', 'Verify the authenticity of J&B Coffee certificates.' ),
				'cert_search_placeholder' => array( __( 'Search Input Placeholder', 'jnbcoffee' ), 'text', 'Enter your certificate reference code' ),
				'cert_search_btn' => array( __( 'Search Button Text', 'jnbcoffee' ), 'text', 'Verify' ),
				'cert_success_heading' => array( __( 'Verified Heading', 'jnbcoffee' ), 'text', 'Certificate Verified' ),
				'cert_not_found' => array( __( 'Not Found Message', 'jnbcoffee' ), 'text', 'No certificate found with this reference code.' ),
				'cert_empty_heading' => array( __( 'Empty State Heading', 'jnbcoffee' ), 'text', 'Enter Reference' ),
				'cert_empty_text' => array( __( 'Empty State Text', 'jnbcoffee' ), 'textarea', 'Enter your certificate reference code above to verify its authenticity.' ),
			),
		),
		'mobile' => array(
			'label' => __( 'Mobile', 'jnbcoffee' ),
			'desc'  => __( 'Mobile-specific display overrides.', 'jnbcoffee' ),
			'fields' => array(
				'mob_section_spacing' => array( __( 'Section Padding (mobile)', 'jnbcoffee' ), 'select', '32', array( '16' => '16px', '24' => '24px', '32' => '32px', '48' => '48px', '64' => '64px' ) ),
				'mob_hero_height' => array( __( 'Hero Height (mobile)', 'jnbcoffee' ), 'select', '50vh', array( '30vh' => '30vh', '40vh' => '40vh', '50vh' => '50vh', '60vh' => '60vh', 'auto' => 'Auto (content height)' ) ),
				'mob_type_scale' => array( __( 'Typography Scale (mobile)', 'jnbcoffee' ), 'select', '90', array( '80' => '80%', '85' => '85%', '90' => '90%', '95' => '95%', '100' => '100%' ) ),
				'mob_menu_style' => array( __( 'Mobile Menu Style', 'jnbcoffee' ), 'select', 'slide', array( 'slide' => 'Slide from right', 'dropdown' => 'Dropdown accordion', 'full' => 'Full-screen overlay' ) ),
				'mob_hide_sections' => array( __( 'Sections to Hide (comma-separated slugs)', 'jnbcoffee' ), 'text', '' ),
				'mob_card_columns' => array( __( 'Cards Per Row (mobile)', 'jnbcoffee' ), 'select', '1', array( '1' => '1 column', '2' => '2 columns' ) ),
			),
		),
		'content' => array(
			'label' => __( 'Content', 'jnbcoffee' ),
			'desc'  => __( 'Editable text for pages across the site.', 'jnbcoffee' ),
			'fields' => array(
				'404_heading' => array( __( '404 Heading', 'jnbcoffee' ), 'text', "Oops! That page wandered off." ),
				'404_eyebrow' => array( __( '404 Eyebrow', 'jnbcoffee' ), 'text', 'Page not found' ),
				'404_text' => array( __( '404 Text', 'jnbcoffee' ), 'textarea', "The page you're looking for doesn't exist or was moved. Let's get you back to the best coffee in Hetauda." ),
				'404_btn_home' => array( __( '404 "Go Home" Button', 'jnbcoffee' ), 'text', 'Go Home' ),
				'404_btn_menu' => array( __( '404 "View Menu" Button', 'jnbcoffee' ), 'text', 'View Menu' ),
				'404_btn_contact' => array( __( '404 "Get in Touch" Button', 'jnbcoffee' ), 'text', 'Get in Touch' ),
				'search_not_found' => array( __( 'Search Not Found Text', 'jnbcoffee' ), 'text', 'No results found. Try a different search term.' ),
				'footer_cta_text' => array( __( 'Footer CTA Button Text', 'jnbcoffee' ), 'text', 'Get in Touch' ),
				'footer_description' => array( __( 'Footer Description Fallback', 'jnbcoffee' ), 'textarea', "Hetauda's warm neighborhood coffee house blending Nepali hospitality with modern specialty coffee culture." ),
				'footer_dev_text' => array( __( 'Footer Developer Credit Text', 'jnbcoffee' ), 'text', 'Developed by' ),
				'hero_btn_menu' => array( __( 'Hero "Explore Menu" Button', 'jnbcoffee' ), 'text', 'Explore Menu' ),
				'hero_btn_contact' => array( __( 'Hero "Get in Touch" Button', 'jnbcoffee' ), 'text', 'Get in Touch' ),
				'hero_scroll_text' => array( __( 'Hero Scroll Cue Text', 'jnbcoffee' ), 'text', 'Scroll' ),
				'story_read_more' => array( __( 'Story "Read More" Text', 'jnbcoffee' ), 'text', 'Read the story' ),
				'contact_social_instagram' => array( __( 'Contact Instagram Button', 'jnbcoffee' ), 'text', 'Follow on Instagram' ),
				'contact_social_facebook' => array( __( 'Contact Facebook Button', 'jnbcoffee' ), 'text', 'Follow on Facebook' ),
				'menu_view_more' => array( __( 'Menu "View More" Label', 'jnbcoffee' ), 'text', 'View More' ),
				'menu_view_full' => array( __( 'Menu "View Full Menu" Button', 'jnbcoffee' ), 'text', 'View Full Menu' ),
				'training_courses_eyebrow' => array( __( 'Training Courses Eyebrow', 'jnbcoffee' ), 'text', 'Our Courses' ),
				'training_courses_desc' => array( __( 'Training Courses Description', 'jnbcoffee' ), 'textarea', 'Hands-on training led by industry professionals. Each program includes multiple levels to match your experience.' ),
				'training_courses_empty' => array( __( 'Training Courses Empty Text', 'jnbcoffee' ), 'text', 'Courses are being added. Check back soon.' ),
				'training_step_1_name' => array( __( 'Training Step 1 Title', 'jnbcoffee' ), 'text', 'Choose your course' ),
				'training_step_1_text' => array( __( 'Training Step 1 Text', 'jnbcoffee' ), 'textarea', 'Browse our barista, bartending, cooking, sushi, and hospitality programs.' ),
				'training_step_2_name' => array( __( 'Training Step 2 Title', 'jnbcoffee' ), 'text', 'Send your details' ),
				'training_step_2_text' => array( __( 'Training Step 2 Text', 'jnbcoffee' ), 'textarea', 'Fill out the enrollment form and our team will contact you with the next step.' ),
				'training_step_3_name' => array( __( 'Training Step 3 Title', 'jnbcoffee' ), 'text', 'Confirm your schedule' ),
				'training_step_3_text' => array( __( 'Training Step 3 Text', 'jnbcoffee' ), 'textarea', 'Choose the course duration and timing that fits your routine.' ),
				'training_step_4_name' => array( __( 'Training Step 4 Title', 'jnbcoffee' ), 'text', 'Start training' ),
				'training_step_4_text' => array( __( 'Training Step 4 Text', 'jnbcoffee' ), 'textarea', 'Join practical sessions with experienced instructors in Hetauda.' ),
				'training_step_5_name' => array( __( 'Training Step 5 Title', 'jnbcoffee' ), 'text', 'Get certified' ),
				'training_step_5_text' => array( __( 'Training Step 5 Text', 'jnbcoffee' ), 'textarea', 'Receive a completion certificate and guidance for your next opportunity.' ),
				'training_how_eyebrow' => array( __( 'Training How It Works Eyebrow', 'jnbcoffee' ), 'text', 'How It Works' ),
				'training_how_title' => array( __( 'Training How It Works Title', 'jnbcoffee' ), 'text', 'Your path to certification.' ),
				'training_how_schema_name' => array( __( 'Training Schema Name', 'jnbcoffee' ), 'text', 'How to enroll in J&B Coffee training' ),
				'training_how_schema_desc' => array( __( 'Training Schema Description', 'jnbcoffee' ), 'textarea', 'Steps to join professional training programs in Hetauda, Nepal.' ),
				'training_benefits_eyebrow' => array( __( 'Training Benefits Eyebrow', 'jnbcoffee' ), 'text', 'Why Train With Us' ),
				'training_benefits_title' => array( __( 'Training Benefits Title', 'jnbcoffee' ), 'text', 'Built for your growth.' ),
				'training_benefit_1_title' => array( __( 'Benefit 1 Title', 'jnbcoffee' ), 'text', 'Expert Instructors' ),
				'training_benefit_1_text' => array( __( 'Benefit 1 Text', 'jnbcoffee' ), 'textarea', 'Learn from certified professionals with years of industry experience in hospitality and culinary arts.' ),
				'training_benefit_2_title' => array( __( 'Benefit 2 Title', 'jnbcoffee' ), 'text', 'Hands-On Training' ),
				'training_benefit_2_text' => array( __( 'Benefit 2 Text', 'jnbcoffee' ), 'textarea', 'Practice with real equipment in our dedicated training lab. Theory meets practical from day one.' ),
				'training_benefit_3_title' => array( __( 'Benefit 3 Title', 'jnbcoffee' ), 'text', 'Certification' ),
				'training_benefit_3_text' => array( __( 'Benefit 3 Text', 'jnbcoffee' ), 'textarea', 'Earn a verified completion certificate with QR code verification for each program level.' ),
				'training_benefit_4_title' => array( __( 'Benefit 4 Title', 'jnbcoffee' ), 'text', 'Placement Support' ),
				'training_benefit_4_text' => array( __( 'Benefit 4 Text', 'jnbcoffee' ), 'textarea', 'Get job placement assistance and career guidance after completing your training program.' ),
				'training_dur_desc' => array( __( 'Training Durations Description', 'jnbcoffee' ), 'textarea', 'Choose the duration that works best for your schedule and learning goals.' ),
				'training_book_btn' => array( __( 'Training Course Button', 'jnbcoffee' ), 'text', 'Enroll for This Course' ),
				'training_selected_label' => array( __( 'Training Selected Notice Label', 'jnbcoffee' ), 'text', 'Selected' ),
				'training_enroll_eyebrow' => array( __( 'Training Enroll Eyebrow', 'jnbcoffee' ), 'text', 'Enroll Now' ),
				'training_enroll_title' => array( __( 'Training Enroll Title', 'jnbcoffee' ), 'text', 'Ready to start your training?' ),
				'training_enroll_text' => array( __( 'Training Enroll Text', 'jnbcoffee' ), 'textarea', 'Tell us which course interests you and we will share the full details, schedule, and fees.' ),
				'training_promo_label' => array( __( 'Training Promo Label', 'jnbcoffee' ), 'text', 'Promo' ),
				'single_hero_eyebrow' => array( __( 'Single Post Hero Eyebrow', 'jnbcoffee' ), 'text', 'Coffee Guide' ),
				'single_hero_subtitle' => array( __( 'Single Post Hero Subtitle', 'jnbcoffee' ), 'text', '%s - a practical coffee guide from %s in Hetauda, Nepal.' ),
				'single_share_label' => array( __( 'Single Share Heading', 'jnbcoffee' ), 'text', 'Share this guide:' ),
				'single_related_heading' => array( __( 'Single Related Heading', 'jnbcoffee' ), 'text', 'Related guides' ),
				'page_form_eyebrow' => array( __( 'Page Form Eyebrow', 'jnbcoffee' ), 'text', 'Send Inquiry' ),
				'page_form_title' => array( __( 'Page Form Title', 'jnbcoffee' ), 'text', 'Send us a message — J&B Coffee Hetauda' ),
				'page_form_text' => array( __( 'Page Form Text', 'jnbcoffee' ), 'textarea', 'Have a question about our menu, events, or space? Reach out to the J&B Coffee team in Hetauda and we will get back to you.' ),
				'event_page_subtitle' => array( __( 'Events Hero Subtitle', 'jnbcoffee' ), 'textarea', 'Birthdays, private dining, corporate brunches, and warm gatherings hosted with J&B Coffee hospitality.' ),
				'event_hero_alt' => array( __( 'Events Hero Alt Text', 'jnbcoffee' ), 'text', 'Celebration setup at J&B Coffee in Hetauda' ),
				'event_section_text' => array( __( 'Events Section Description', 'jnbcoffee' ), 'textarea', 'Choose the gathering style that fits your moment. We help with setup, coffee, cakes, food, and service details.' ),
				'booking_section_text' => array( __( 'Event Booking Form Description', 'jnbcoffee' ), 'textarea', 'Send your preferred date and guest count. We will confirm availability and suggest the best package for your celebration.' ),
				'franchise_form_eyebrow' => array( __( 'Franchise Form Eyebrow', 'jnbcoffee' ), 'text', 'Take the Next Step' ),
				'franchise_form_title' => array( __( 'Franchise Form Title', 'jnbcoffee' ), 'text', 'Interested in Franchising?' ),
				'franchise_form_text' => array( __( 'Franchise Form Text', 'jnbcoffee' ), 'textarea', 'Tell us a little about yourself and we will get back to you with everything you need to know about owning a J&B Coffee franchise.' ),
				'contact_hero_eyebrow' => array( __( 'Contact Hero Eyebrow', 'jnbcoffee' ), 'text', 'Contact' ),
				'contact_hero_subtitle' => array( __( 'Contact Hero Subtitle', 'jnbcoffee' ), 'textarea', 'Get in touch with J&B Coffee in Hetauda - call, email, or visit us for the best coffee in town.' ),
				'contact_hero_alt' => array( __( 'Contact Hero Alt Text', 'jnbcoffee' ), 'text', 'J&B Coffee Hetauda - contact and location' ),
				'menu_hero_eyebrow' => array( __( 'Menu Hero Eyebrow', 'jnbcoffee' ), 'text', 'Menu' ),
				'menu_hero_subtitle' => array( __( 'Menu Hero Subtitle', 'jnbcoffee' ), 'textarea', 'Explore the best coffee, cakes, pastries, and bites in Hetauda at J&B Coffee.' ),
				'menu_hero_alt' => array( __( 'Menu Hero Alt Text', 'jnbcoffee' ), 'text', 'Latte art at J&B Coffee - best coffee in Hetauda' ),
				'franchise_hero_eyebrow' => array( __( 'Franchise Hero Eyebrow', 'jnbcoffee' ), 'text', 'Own a J&B Coffee' ),
				'franchise_hero_subtitle' => array( __( 'Franchise Hero Subtitle', 'jnbcoffee' ), 'textarea', '%s favorite coffee shop experience to your community. Start your franchise journey with J&B Coffee today.' ),
				'franchise_hero_alt' => array( __( 'Franchise Hero Alt Text', 'jnbcoffee' ), 'text', 'J&B Coffee franchise opportunity in Nepal' ),
				'story_hero_eyebrow' => array( __( 'Story Hero Eyebrow', 'jnbcoffee' ), 'text', 'Our Story' ),
				'story_hero_subtitle' => array( __( 'Story Hero Subtitle', 'jnbcoffee' ), 'textarea', 'How J&B Coffee became Hetauda favorite coffee shop | a story of Nepali warmth and specialty coffee.' ),
				'story_hero_alt' => array( __( 'Story Hero Alt Text', 'jnbcoffee' ), 'text', 'Inside J&B Coffee in Hetauda | warm lighting and cozy seating' ),
				'team_section_eyebrow' => array( __( 'Team Section Eyebrow', 'jnbcoffee' ), 'text', 'Our Team' ),
				'team_section_title' => array( __( 'Team Section Title', 'jnbcoffee' ), 'text', 'Meet the faces behind J&B Coffee Hetauda' ),
				'team_section_text' => array( __( 'Team Section Text', 'jnbcoffee' ), 'textarea', 'The people who make every cup special at Hetauda favorite coffee shop.' ),
				'reviews_section_eyebrow' => array( __( 'Reviews Section Eyebrow', 'jnbcoffee' ), 'text', 'Community' ),
				'reviews_section_title' => array( __( 'Reviews Section Title', 'jnbcoffee' ), 'text', 'Best coffee shop in Hetauda | what guests say about J&B Coffee' ),
				'faq_section_eyebrow' => array( __( 'FAQ Section Eyebrow', 'jnbcoffee' ), 'text', 'FAQ' ),
				'faq_section_title' => array( __( 'FAQ Section Title', 'jnbcoffee' ), 'text', 'Everything about J&B Coffee Hetauda | menu, events, workspace & more' ),
				'faq_section_text' => array( __( 'FAQ Section Text', 'jnbcoffee' ), 'textarea', 'Find answers about Hetauda best specialty coffee shop: private dining, birthday parties, co-working space, cakes, opening hours, and booking your next event.' ),
				'ambiance_section_eyebrow' => array( __( 'Ambiance Section Eyebrow', 'jnbcoffee' ), 'text', 'The Space' ),
				'ambiance_section_title' => array( __( 'Ambiance Section Title', 'jnbcoffee' ), 'text', "A cafe you'll want to live in." ),
				'ambiance_section_text' => array( __( 'Ambiance Section Text', 'jnbcoffee' ), 'textarea', 'Towering murals, warm pendant lights, handwoven textiles, cozy alcoves, communal tables, and the smell of freshly ground coffee.' ),
				'ambiance_feature_1' => array( __( 'Ambiance Feature 1', 'jnbcoffee' ), 'text', 'Free WiFi for remote work in Hetauda' ),
				'ambiance_feature_2' => array( __( 'Ambiance Feature 2', 'jnbcoffee' ), 'text', 'Power outlets for studying & co-working' ),
				'ambiance_feature_3' => array( __( 'Ambiance Feature 3', 'jnbcoffee' ), 'text', 'Cozy private corners & event space in Hetauda' ),
				'gallery_section_eyebrow' => array( __( 'Gallery Section Eyebrow', 'jnbcoffee' ), 'text', 'Gallery' ),
				'gallery_section_title' => array( __( 'Gallery Section Title', 'jnbcoffee' ), 'text', 'J&B Coffee Hetauda | cafe, drinks & vibes in pictures' ),
				'gallery_section_text' => array( __( 'Gallery Section Text', 'jnbcoffee' ), 'textarea', 'A visual tour of Hetauda best specialty coffee shop: our drinks, homemade cakes, cozy ambiance, events, and the community that makes J&B Coffee special.' ),
				'gallery_empty_text' => array( __( 'Gallery Empty Text', 'jnbcoffee' ), 'text', 'No gallery images yet. Check back soon!' ),
				'training_hero_eyebrow' => array( __( 'Training Hero Eyebrow', 'jnbcoffee' ), 'text', 'Learn With Us' ),
				'training_hero_subtitle' => array( __( 'Training Hero Subtitle', 'jnbcoffee' ), 'textarea', 'Professional training programs in hospitality, culinary arts, and barista skills. Start your journey in Hetauda, Nepal.' ),
				'training_hero_alt' => array( __( 'Training Hero Alt Text', 'jnbcoffee' ), 'text', 'J&B Coffee training programs in Hetauda, Nepal' ),
				'training_section_title' => array( __( 'Training Courses Title', 'jnbcoffee' ), 'text', 'Choose your path in hospitality.' ),
				'training_durations_title' => array( __( 'Training Durations Title', 'jnbcoffee' ), 'text', 'Program Durations' ),
				'training_durations_subtitle' => array( __( 'Training Durations Subtitle', 'jnbcoffee' ), 'text', 'Flexible training that fits your schedule.' ),
				'training_promo_text' => array( __( 'Training Promo Text', 'jnbcoffee' ), 'textarea', 'Get 10% instant bonus on joining J&B Coffee Training Bar' ),
			),
		),
	);
}

function jnbcoffee_render_design_system_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have sufficient permissions.', 'jnbcoffee' ) );
	}
	$tabs = jnbcoffee_design_system_config();
	$tab  = isset( $_GET['tab'] ) && isset( $tabs[ $_GET['tab'] ] ) ? sanitize_key( $_GET['tab'] ) : key( $tabs );
	if ( isset( $_POST['jnb_design_save'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_jnbnonce'] ) ), 'jnb_design_save' ) ) {
		$config = jnbcoffee_design_system_config();
		foreach ( $config as $group_id => $group ) {
			foreach ( $group['fields'] as $key => $f ) {
				if ( isset( $_POST[ $key ] ) ) {
					$value = 'textarea' === $f[1] ? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) : sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
					set_theme_mod( 'jnbcoffee_' . $key, $value );
				} elseif ( 'checkbox' === $f[1] ) {
					set_theme_mod( 'jnbcoffee_' . $key, '' );
				}
			}
		}
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Design settings saved!', 'jnbcoffee' ) . '</p></div>';
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Design System', 'jnbcoffee' ); ?></h1>
		<p><?php esc_html_e( 'Global design and content settings. Changes apply site-wide instantly.', 'jnbcoffee' ); ?></p>
		<nav class="nav-tab-wrapper">
			<?php foreach ( $tabs as $id => $group ) : ?>
			<a href="?page=jnbcoffee-design&tab=<?php echo esc_attr( $id ); ?>" class="nav-tab<?php echo $tab === $id ? ' nav-tab-active' : ''; ?>"><?php echo esc_html( $group['label'] ); ?></a>
			<?php endforeach; ?>
		</nav>
		<form method="post">
			<?php wp_nonce_field( 'jnb_design_save', '_jnbnonce' ); ?>
			<table class="form-table">
				<?php if ( $tabs[ $tab ]['desc'] ) : ?>
				<tr><td colspan="2"><p style="color:#555;margin:0 0 12px"><?php echo esc_html( $tabs[ $tab ]['desc'] ); ?></p></td></tr>
				<?php endif; ?>
				<?php foreach ( $tabs[ $tab ]['fields'] as $key => $f ) :
					$value = get_theme_mod( 'jnbcoffee_' . $key, $f[2] );
				?>
				<tr>
					<th scope="row"><label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $f[0] ); ?></label></th>
					<td>
						<?php if ( 'textarea' === $f[1] ) : ?>
							<textarea id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>" rows="3" class="large-text"><?php echo esc_textarea( $value ); ?></textarea>
						<?php elseif ( 'checkbox' === $f[1] ) : ?>
							<label><input id="<?php echo esc_attr( $key ); ?>" type="checkbox" name="<?php echo esc_attr( $key ); ?>" value="1"<?php checked( $value, '1' ); ?>> <?php esc_html_e( 'Enable', 'jnbcoffee' ); ?></label>
						<?php elseif ( 'number' === $f[1] ) : ?>
							<input id="<?php echo esc_attr( $key ); ?>" type="number" name="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $value ); ?>" class="small-text" min="0" max="999">
						<?php elseif ( 'select' === $f[1] ) : ?>
							<select id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>">
							<?php $opts = $f[3] ?? array(); foreach ( $opts as $opt_val => $opt_label ) : ?>
								<option value="<?php echo esc_attr( $opt_val ); ?>"<?php selected( $value, $opt_val ); ?>><?php echo esc_html( $opt_label ); ?></option>
							<?php endforeach; ?>
							</select>
						<?php else : ?>
							<input id="<?php echo esc_attr( $key ); ?>" type="text" name="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $value ); ?>" class="regular-text">
						<?php endif; ?>
					</td>
				</tr>
				<?php endforeach; ?>
			</table>
			<p class="submit"><button type="submit" name="jnb_design_save" class="button button-primary"><?php esc_html_e( 'Save Settings', 'jnbcoffee' ); ?></button></p>
		</form>
	</div>
	<?php
}

// Output card design CSS custom properties based on theme mods
add_action( 'wp_head', 'jnbcoffee_card_design_css', 1 );
function jnbcoffee_card_design_css() {
	$radius  = get_theme_mod( 'jnbcoffee_card_radius', '12' );
	$shadow  = get_theme_mod( 'jnbcoffee_card_shadow', '1' );
	$hover   = get_theme_mod( 'jnbcoffee_card_hover', 'lift' );
	$lift    = get_theme_mod( 'jnbcoffee_card_hover_lift', '6' );
	$shadow_map = array( '0' => 'none', '1' => '0 2px 8px rgba(0,0,0,.08)', '2' => '0 4px 16px rgba(0,0,0,.1)', '3' => '0 8px 32px rgba(0,0,0,.14)' );
	$shadow_hover_map = array( '0' => 'none', '1' => '0 4px 16px rgba(0,0,0,.12)', '2' => '0 8px 24px rgba(0,0,0,.16)', '3' => '0 12px 40px rgba(0,0,0,.2)' );
	$s = $shadow_map[ $shadow ] ?? '0 2px 8px rgba(0,0,0,.08)';
	$sh = $shadow_hover_map[ $shadow ] ?? '0 4px 16px rgba(0,0,0,.12)';
	$h_style = 'none';
	if ( 'lift' === $hover || 'lift-shadow' === $hover ) $h_style = 'translateY(-' . $lift . 'px)';
	elseif ( 'shadow' === $hover ) $h_style = 'none';
	elseif ( 'border' === $hover ) $h_style = 'none';
	$hover_transform = ( 'lift' === $hover || 'lift-shadow' === $hover ) ? 'translateY(-' . $lift . 'px)' : 'none';
	$hover_shadow_use = ( 'shadow' === $hover || 'lift-shadow' === $hover ) ? $sh : $s;
	$aspect = get_theme_mod( 'jnbcoffee_card_aspect_ratio', '4:3' );
	$asp_map = array( '1:1' => '100%', '4:3' => '75%', '16:9' => '56.25%', '3:2' => '66.67%', '3:4' => '133.33%' );
	$asp = $asp_map[ $aspect ] ?? '75%';
	?>
	<style id="jnb-card-design">
	:root{--jnb-card-radius:<?php echo esc_attr( $radius ); ?>px;--jnb-card-shadow:<?php echo esc_attr( $s ); ?>;--jnb-card-shadow-hover:<?php echo esc_attr( $hover_shadow_use ); ?>;--jnb-card-transition:transform .3s ease,box-shadow .3s ease;--jnb-card-hover-transform:<?php echo esc_attr( $hover_transform ); ?>;--jnb-card-aspect:<?php echo esc_attr( $asp ); ?>;--jnb-hero-align:<?php echo esc_attr( get_theme_mod( 'jnbcoffee_hero_alignment', 'center' ) ); ?>;}
	<?php
	$hero_h = get_theme_mod( 'jnbcoffee_hero_height', 'full' );
	$hero_h_map = array( 'small' => '300px', 'medium' => '400px', 'full' => '60vh', 'tall' => '80vh' );
	echo '.page-hero{min-height:' . esc_attr( $hero_h_map[ $hero_h ] ?? '60vh' ) . '}';
	$overlay = intval( get_theme_mod( 'jnbcoffee_hero_overlay_opacity', '50' ) );
	echo '.page-hero-overlay{opacity:' . esc_attr( $overlay / 100 ) . '}';
	$mob_h = get_theme_mod( 'jnbcoffee_mob_hero_height', '50vh' );
	echo '@media(max-width:768px){.page-hero{min-height:' . esc_attr( $mob_h ) . '}}';
	$mob_sp = get_theme_mod( 'jnbcoffee_mob_section_spacing', '32' );
	echo '@media(max-width:768px){.section{padding-top:' . esc_attr( $mob_sp ) . 'px;padding-bottom:' . esc_attr( $mob_sp ) . 'px}}';
	$mob_scale = intval( get_theme_mod( 'jnbcoffee_mob_type_scale', '90' ) );
	echo '@media(max-width:768px){body{font-size:' . esc_attr( $mob_scale ) . '%}}';
	?>
	</style>
	<?php
}

function jnbcoffee_design_setting( $key, $default = '' ) {
	return get_theme_mod( 'jnbcoffee_' . $key, $default );
}

function jnbcoffee_backfill_entry_refs() {
	if ( get_option( 'jnbcoffee_entry_refs_backfilled' ) ) return;
	$entries = get_posts( array( 'post_type' => 'jnb_entry', 'posts_per_page' => -1, 'post_status' => 'any', 'fields' => 'ids', 'suppress_filters' => true ) );
	$count = 0;
	foreach ( $entries as $pid ) {
		$existing = get_post_meta( $pid, '_entry_reference', true );
		if ( $existing ) continue;
		$data = get_post_meta( $pid, '_entry_data', true );
		$ref  = is_array( $data ) && isset( $data['reference'] ) ? $data['reference'] : '';
		if ( ! $ref ) {
			$ref = 'JNB-' . strtoupper( wp_generate_password( 8, false, false ) );
			if ( is_array( $data ) ) {
				$data['reference'] = $ref;
				update_post_meta( $pid, '_entry_data', $data );
			}
		}
		update_post_meta( $pid, '_entry_reference', $ref );
		$count++;
	}
	if ( $count > 0 ) update_option( 'jnbcoffee_entry_refs_backfilled', 1 );
}

/* ---- Form entry storage (database backup for all submissions) ---- */
add_action( 'init', 'jnbcoffee_register_entry_cpt' );
function jnbcoffee_register_entry_cpt() {
	register_post_type( 'jnb_entry', array(
		'labels'          => array(
			'name'          => __( 'Form Entries', 'jnbcoffee' ),
			'singular_name' => __( 'Form Entry', 'jnbcoffee' ),
			'all_items'     => __( 'Form Entries', 'jnbcoffee' ),
			'search_items'  => __( 'Search Entries', 'jnbcoffee' ),
			'not_found'     => __( 'No entries found.', 'jnbcoffee' ),
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_icon'       => 'dashicons-email-alt',
		'menu_position'   => 26,
		'supports'        => array( 'title', 'editor' ),
		'capability_type' => 'post',
		'capabilities'    => array(
			'create_posts' => 'do_not_allow',
		),
		'map_meta_cap'    => true,
	) );
}

add_action( 'template_redirect', 'jnbcoffee_save_form_entry', 9 );
function jnbcoffee_save_form_entry() {
	if ( ! isset( $_SERVER['REQUEST_METHOD'] ) || 'POST' !== $_SERVER['REQUEST_METHOD'] || empty( $_POST['jnb_form'] ) ) {
		return;
	}
	if ( empty( $_POST['jnb_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jnb_nonce'] ) ), 'jnb_form' ) ) {
		return;
	}
	$validation = jnbcoffee_validate_form( $_POST );
	if ( ! empty( $validation ) ) {
		return;
	}
	$form_type = sanitize_key( wp_unslash( $_POST['jnb_form'] ) );
	$name      = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email     = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone     = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$message   = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	$level     = isset( $_POST['level'] ) ? sanitize_text_field( wp_unslash( $_POST['level'] ) ) : '';
	$referer   = wp_get_referer() ? wp_get_referer() : home_url();
	$extra     = array();
	foreach ( $_POST as $k => $v ) {
		$k = sanitize_key( $k );
		if ( in_array( $k, array( 'jnb_form', 'jnb_nonce', '_wp_http_referer', '_language', '_gotcha', '_jnb_ts', 'name', 'email', 'phone', 'message', 'level' ), true ) ) {
			continue;
		}
		$extra[ $k ] = sanitize_textarea_field( wp_unslash( $v ) );
	}
	$data = array(
		'form_type' => $form_type,
		'name'      => $name,
		'email'     => $email,
		'phone'     => $phone,
		'message'   => $message,
		'level'     => $level,
		'referer'   => $referer,
		'extra'     => $extra,
		'ip'        => isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '',
		'user_agent'=> isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '',
	);
	$title = $name ? $name . ' (' . $form_type . ')' : $email . ' (' . $form_type . ')';
	$pid = wp_insert_post( array(
		'post_title'   => $title,
		'post_type'    => 'jnb_entry',
		'post_status'  => 'publish',
		'post_content' => wp_kses_post( '<pre>' . print_r( $data, true ) . '</pre>' ),
	) );
	if ( $pid && ! is_wp_error( $pid ) ) {
		update_post_meta( $pid, '_entry_data', $data );
		update_post_meta( $pid, '_entry_form', $form_type );
		update_post_meta( $pid, '_entry_email', $email );
		update_post_meta( $pid, '_entry_mail_status', 'pending' );
		update_post_meta( $pid, '_entry_mail_to', sanitize_email( jnbcoffee_setting( 'form_recipient', jnbcoffee_setting( 'email', get_option( 'admin_email' ) ) ) ) );
		$ref = jnbcoffee_generate_unique_reference( 'entry' );
		update_post_meta( $pid, '_entry_reference', $ref );
		$data['reference'] = $ref;
		if ( ! empty( $_POST['file_upload_id'] ) ) {
			$file_id = absint( $_POST['file_upload_id'] );
			update_post_meta( $pid, '_entry_file_id', $file_id );
			$data['file_id'] = $file_id;
			$data['file_url'] = isset( $_POST['file_upload_url'] ) ? esc_url_raw( wp_unslash( $_POST['file_upload_url'] ) ) : '';
		}
		update_post_meta( $pid, '_entry_data', $data );
		$GLOBALS['_jnb_last_entry_id'] = $pid;
		$GLOBALS['_jnb_last_entry_ref'] = $ref;
		do_action( 'jnbcoffee_form_entry_saved', $pid, $data );
	}
}

add_filter( 'manage_jnb_entry_posts_columns', 'jnbcoffee_entry_columns' );
function jnbcoffee_entry_columns( $cols ) {
	return array(
		'cb'          => $cols['cb'],
		'title'       => __( 'From', 'jnbcoffee' ),
		'entry_form'  => __( 'Form', 'jnbcoffee' ),
		'entry_email' => __( 'Email', 'jnbcoffee' ),
		'entry_date'  => __( 'Date', 'jnbcoffee' ),
	);
}
add_action( 'manage_jnb_entry_posts_custom_column', 'jnbcoffee_entry_column_data', 10, 2 );
function jnbcoffee_entry_column_data( $col, $pid ) {
	if ( 'entry_form' === $col ) {
		echo esc_html( get_post_meta( $pid, '_entry_form', true ) );
	}
	if ( 'entry_email' === $col ) {
		echo esc_html( get_post_meta( $pid, '_entry_email', true ) );
	}
	if ( 'entry_date' === $col ) {
		echo esc_html( get_the_date( '', $pid ) );
	}
}

add_filter( 'post_row_actions', 'jnbcoffee_remove_entry_quick_edit', 10, 2 );
function jnbcoffee_remove_entry_quick_edit( $actions, $post ) {
	if ( 'jnb_entry' === get_post_type( $post ) ) {
		unset( $actions['edit'], $actions['inline hide-if-no-js'] );
	}
	return $actions;
}
add_action( 'admin_menu', 'jnbcoffee_remove_entry_submenu' );
function jnbcoffee_remove_entry_submenu() {
	remove_submenu_page( 'edit.php?post_type=jnb_entry', 'post-new.php?post_type=jnb_entry' );
}

/* One-time seed: creates default courses if none exist */
add_action( 'admin_init', 'jnbcoffee_seed_courses' );
function jnbcoffee_course_level_def( $title, $levels ) {
	$out = array();
	foreach ( $levels as $lv ) {
		$syllabi = array();
		if ( ! empty( $lv['syllabus'] ) && is_array( $lv['syllabus'] ) ) {
			foreach ( $lv['syllabus'] as $s ) { $syllabi[] = $s; }
		}
		$out[] = array(
			'name'     => $lv['name'],
			'timing'   => $lv['timing'],
			'price'    => $lv['price'],
			'syllabus' => $syllabi,
		);
	}
	return $out;
}

function jnbcoffee_seed_courses() {
	if ( get_option( 'jnbcoffee_courses_seeded' ) ) return;
	$existing = get_posts( array( 'post_type' => 'course', 'posts_per_page' => 1, 'fields' => 'ids', 'suppress_filters' => true ) );
	if ( ! empty( $existing ) ) {
		update_option( 'jnbcoffee_courses_seeded', 1 );
		return;
	}
	$all = array();
	$all[] = jnbcoffee_course_level_def( 'Housekeeping Training', array(
		array( 'name' => 'Room Attendant Basics', 'timing' => '2 Weeks Basic', 'price' => 'NPR 3,500', 'syllabus' => array( 'Room cleaning standards', 'Bed making techniques', 'Bathroom sanitation', 'Linen management' ) ),
		array( 'name' => 'Advanced Housekeeping', 'timing' => '1 Month Intermediate', 'price' => 'NPR 7,000', 'syllabus' => array( 'Deep cleaning protocols', 'Inventory & stock control', 'Public area maintenance', 'Laundry operations' ) ),
		array( 'name' => 'Housekeeping Supervisor', 'timing' => '45 Days Advance', 'price' => 'NPR 12,000', 'syllabus' => array( 'Team supervision', 'Quality assurance', 'Scheduling & payroll', 'Budget management' ) ),
		array( 'name' => 'Executive Housekeeper', 'timing' => '3 Months Master', 'price' => 'NPR 22,000', 'syllabus' => array( 'Department management', 'Training & development', 'Hotel standards compliance', 'Sustainability practices' ) ),
	) );
	$all[] = jnbcoffee_course_level_def( 'Bartending Training', array(
		array( 'name' => 'Bar Basics', 'timing' => '2 Weeks Basic', 'price' => 'NPR 4,000', 'syllabus' => array( 'Bar setup & tools', 'Glassware & garnishes', 'Pouring techniques', 'Responsible service' ) ),
		array( 'name' => 'Mixology', 'timing' => '1 Month Intermediate', 'price' => 'NPR 9,000', 'syllabus' => array( 'Classic cocktails', 'Shaking & stirring', 'Balance & flavor', 'Speed well drills' ) ),
		array( 'name' => 'Advanced Cocktails', 'timing' => '45 Days Advance', 'price' => 'NPR 16,000', 'syllabus' => array( 'Molecular mixology', 'Flair bartending', 'Signature drink creation', 'Wine & spirits knowledge' ) ),
		array( 'name' => 'Bar Management', 'timing' => '3 Months Master', 'price' => 'NPR 28,000', 'syllabus' => array( 'Bar operations', 'Inventory & costing', 'Staff management', 'Event & VIP service' ) ),
	) );
	$all[] = jnbcoffee_course_level_def( 'Cooking Training', array(
		array( 'name' => 'Kitchen Basics', 'timing' => '2 Weeks Basic', 'price' => 'NPR 5,000', 'syllabus' => array( 'Knife skills', 'Basic cooking methods', 'Kitchen hygiene', 'Mise en place' ) ),
		array( 'name' => 'Cuisine Preparation', 'timing' => '1 Month Intermediate', 'price' => 'NPR 11,000', 'syllabus' => array( 'Sauce making', 'Stock & soup preparation', 'Vegetable & meat prep', 'Starch cooking' ) ),
		array( 'name' => 'Advanced Cooking', 'timing' => '45 Days Advance', 'price' => 'NPR 20,000', 'syllabus' => array( 'Braising & roasting', 'Pastry & dessert prep', 'Menu planning', 'Plating techniques' ) ),
		array( 'name' => 'Chef Training', 'timing' => '3 Months Master', 'price' => 'NPR 35,000', 'syllabus' => array( 'Kitchen management', 'Recipe development', 'Buffet & banquet', 'Team leadership' ) ),
	) );
	$all[] = jnbcoffee_course_level_def( 'Barista Training', array(
		array( 'name' => 'Barista Basics', 'timing' => '2 Weeks Basic', 'price' => 'NPR 5,000', 'syllabus' => array( 'Espresso extraction & dialing in', 'Milk steaming & texturing', 'Latte art fundamentals', 'Machine maintenance' ) ),
		array( 'name' => 'Advanced Barista', 'timing' => '1 Month Intermediate', 'price' => 'NPR 12,000', 'syllabus' => array( 'Advanced espresso techniques', 'Pour-over & brewing methods', 'Latte art — rosettas & tulips', 'Coffee bean origins' ) ),
		array( 'name' => 'Latte Art Mastery', 'timing' => '45 Days Advance', 'price' => 'NPR 20,000', 'syllabus' => array( 'Professional workflow', 'Multi-brew methods mastery', 'Latte art — swans & etching', 'Cafe operations' ) ),
		array( 'name' => 'Coffee Master', 'timing' => '3 Months Master', 'price' => 'NPR 35,000', 'syllabus' => array( 'Coffee roasting fundamentals', 'Menu development', 'Barista competition prep', 'Trainer certification' ) ),
	) );
	$all[] = jnbcoffee_course_level_def( 'Soft Skills Training', array(
		array( 'name' => 'Communication Skills', 'timing' => '2 Weeks Basic', 'price' => 'NPR 3,000', 'syllabus' => array( 'Verbal communication', 'Active listening', 'Professional writing', 'Non-verbal cues' ) ),
		array( 'name' => 'Teamwork & Collaboration', 'timing' => '1 Month Intermediate', 'price' => 'NPR 6,000', 'syllabus' => array( 'Team dynamics', 'Conflict resolution', 'Feedback skills', 'Collaborative problem solving' ) ),
		array( 'name' => 'Leadership Essentials', 'timing' => '45 Days Advance', 'price' => 'NPR 12,000', 'syllabus' => array( 'Situational leadership', 'Decision making', 'Coaching & mentoring', 'Performance management' ) ),
		array( 'name' => 'Management Skills', 'timing' => '3 Months Master', 'price' => 'NPR 20,000', 'syllabus' => array( 'Strategic planning', 'Change management', 'Organizational behavior', 'Executive presence' ) ),
	) );
	$all[] = jnbcoffee_course_level_def( 'Tandoor Training', array(
		array( 'name' => 'Tandoor Basics', 'timing' => '2 Weeks Basic', 'price' => 'NPR 4,000', 'syllabus' => array( 'Tandoor setup & safety', 'Dough preparation', 'Basic breads — naan, roti', 'Temperature control' ) ),
		array( 'name' => 'Bread & Kebabs', 'timing' => '1 Month Intermediate', 'price' => 'NPR 8,000', 'syllabus' => array( 'Stuffed breads — kulcha, paratha', 'Chicken & paneer tikka', 'Seekh kebab mastery', 'Marination techniques' ) ),
		array( 'name' => 'Advanced Tandoor', 'timing' => '45 Days Advance', 'price' => 'NPR 15,000', 'syllabus' => array( 'Tandoori whole dishes', 'Tandoor seafood', 'Regional tandoor specialties', 'Menu development' ) ),
		array( 'name' => 'Tandoor Master Chef', 'timing' => '3 Months Master', 'price' => 'NPR 25,000', 'syllabus' => array( 'Fusion tandoor cooking', 'Kitchen management', 'Recipe innovation', 'Trainer certification' ) ),
	) );
	$all[] = jnbcoffee_course_level_def( 'Waiter / Waitress Training', array(
		array( 'name' => 'Service Basics', 'timing' => '2 Weeks Basic', 'price' => 'NPR 3,000', 'syllabus' => array( 'Table setup & etiquette', 'Order taking', 'Serving techniques', 'Customer greeting' ) ),
		array( 'name' => 'Fine Dining Service', 'timing' => '1 Month Intermediate', 'price' => 'NPR 7,000', 'syllabus' => array( 'Fine dining protocols', 'Wine service', 'Silver service', 'Guest relation skills' ) ),
		array( 'name' => 'Hospitality Management', 'timing' => '45 Days Advance', 'price' => 'NPR 13,000', 'syllabus' => array( 'Floor management', 'Event service coordination', 'Complaint handling', 'Team coordination' ) ),
		array( 'name' => 'Restaurant Management', 'timing' => '3 Months Master', 'price' => 'NPR 22,000', 'syllabus' => array( 'Operations management', 'Staff training', 'Revenue optimization', 'Guest experience design' ) ),
	) );
	$all[] = jnbcoffee_course_level_def( 'Bakery Training', array(
		array( 'name' => 'Baking Basics', 'timing' => '2 Weeks Basic', 'price' => 'NPR 4,500', 'syllabus' => array( 'Ingredient fundamentals', 'Mixing methods', 'Oven management', 'Basic cakes & cookies' ) ),
		array( 'name' => 'Bread & Pastry', 'timing' => '1 Month Intermediate', 'price' => 'NPR 10,000', 'syllabus' => array( 'Artisan bread baking', ' laminated dough — croissant, puff', 'Custards & creams', 'Tart & pie making' ) ),
		array( 'name' => 'Advanced Baking', 'timing' => '45 Days Advance', 'price' => 'NPR 18,000', 'syllabus' => array( 'Patisserie techniques', 'Sugar work basics', 'Chocolate tempering', 'Plated desserts' ) ),
		array( 'name' => 'Patisserie Master', 'timing' => '3 Months Master', 'price' => 'NPR 30,000', 'syllabus' => array( 'Showpiece creation', 'Wedding & celebration cakes', 'Menu innovation', 'Bakery business management' ) ),
	) );
	$all[] = jnbcoffee_course_level_def( 'Pizza Maker Training', array(
		array( 'name' => 'Pizza Basics', 'timing' => '2 Weeks Basic', 'price' => 'NPR 3,500', 'syllabus' => array( 'Dough fundamentals', 'Sauce preparation', 'Cheese & toppings', 'Oven operation' ) ),
		array( 'name' => 'Dough & Sauce Mastery', 'timing' => '1 Month Intermediate', 'price' => 'NPR 8,000', 'syllabus' => array( 'Neapolitan & New York styles', 'Artisanal sauce making', 'Fermentation techniques', 'Topping combinations' ) ),
		array( 'name' => 'Artisan Pizza', 'timing' => '45 Days Advance', 'price' => 'NPR 14,000', 'syllabus' => array( 'Wood-fired techniques', 'Gourmet pizza design', 'Gluten-free & vegan', 'Menu engineering' ) ),
		array( 'name' => 'Pizzeria Management', 'timing' => '3 Months Master', 'price' => 'NPR 24,000', 'syllabus' => array( 'Pizzeria operations', 'Quality control', 'Staff training', 'Business growth strategy' ) ),
	) );
	$all[] = jnbcoffee_course_level_def( 'Sushi Training', array(
		array( 'name' => 'Sushi Basics', 'timing' => '2 Weeks Basic', 'price' => 'NPR 5,000', 'syllabus' => array( 'Rice preparation & seasoning', 'Nori handling', 'Basic rolls — maki, uramaki', 'Fish identification' ) ),
		array( 'name' => 'Nigiri & Maki', 'timing' => '1 Month Intermediate', 'price' => 'NPR 11,000', 'syllabus' => array( 'Nigiri techniques', 'Temaki & hand rolls', 'Knife skills for fish', 'Plating & presentation' ) ),
		array( 'name' => 'Advanced Sushi', 'timing' => '45 Days Advance', 'price' => 'NPR 20,000', 'syllabus' => array( 'Omakase preparation', 'Sashimi mastery', 'Fusion sushi creation', 'Fish sourcing & storage' ) ),
		array( 'name' => 'Sushi Master', 'timing' => '3 Months Master', 'price' => 'NPR 35,000', 'syllabus' => array( 'Edomae techniques', 'Restaurant consulting', 'Team training', 'Menu & cost management' ) ),
	) );
	$course_names = array(
		'Housekeeping Training', 'Bartending Training', 'Cooking Training', 'Barista Training',
		'Soft Skills Training', 'Tandoor Training', 'Waiter / Waitress Training',
		'Bakery Training', 'Pizza Maker Training', 'Sushi Training',
	);
	foreach ( $course_names as $idx => $name ) {
		$pid = wp_insert_post( array(
			'post_title'  => $name,
			'post_type'   => 'course',
			'post_status' => 'publish',
			'menu_order'  => $idx + 1,
		) );
		if ( $pid && ! is_wp_error( $pid ) ) {
			update_post_meta( $pid, '_course_status', 'show' );
			update_post_meta( $pid, '_course_order', $idx + 1 );
			update_post_meta( $pid, '_course_levels', isset( $all[ $idx ] ) ? $all[ $idx ] : array() );
		}
	}
	update_option( 'jnbcoffee_courses_seeded', 1 );
}

add_action( 'init', 'jnbcoffee_migrate_course_levels' );
function jnbcoffee_migrate_course_levels() {
	if ( get_option( 'jnbcoffee_levels_migrated' ) ) return;
	$posts = get_posts( array( 'post_type' => 'course', 'posts_per_page' => -1, 'fields' => 'ids', 'suppress_filters' => true ) );
	if ( empty( $posts ) ) { update_option( 'jnbcoffee_levels_migrated', 1 ); return; }
	$defs = array(
		'Housekeeping Training' => jnbcoffee_course_level_def( 'Housekeeping Training', array(
			array( 'name' => 'Room Attendant Basics', 'timing' => '2 Weeks Basic', 'price' => 'NPR 3,500', 'syllabus' => array( 'Room cleaning standards', 'Bed making techniques', 'Bathroom sanitation', 'Linen management' ) ),
			array( 'name' => 'Advanced Housekeeping', 'timing' => '1 Month Intermediate', 'price' => 'NPR 7,000', 'syllabus' => array( 'Deep cleaning protocols', 'Inventory & stock control', 'Public area maintenance', 'Laundry operations' ) ),
			array( 'name' => 'Housekeeping Supervisor', 'timing' => '45 Days Advance', 'price' => 'NPR 12,000', 'syllabus' => array( 'Team supervision', 'Quality assurance', 'Scheduling & payroll', 'Budget management' ) ),
			array( 'name' => 'Executive Housekeeper', 'timing' => '3 Months Master', 'price' => 'NPR 22,000', 'syllabus' => array( 'Department management', 'Training & development', 'Hotel standards compliance', 'Sustainability practices' ) ),
		) ),
		'Bartending Training' => jnbcoffee_course_level_def( 'Bartending Training', array(
			array( 'name' => 'Bar Basics', 'timing' => '2 Weeks Basic', 'price' => 'NPR 4,000', 'syllabus' => array( 'Bar setup & tools', 'Glassware & garnishes', 'Pouring techniques', 'Responsible service' ) ),
			array( 'name' => 'Mixology', 'timing' => '1 Month Intermediate', 'price' => 'NPR 9,000', 'syllabus' => array( 'Classic cocktails', 'Shaking & stirring', 'Balance & flavor', 'Speed well drills' ) ),
			array( 'name' => 'Advanced Cocktails', 'timing' => '45 Days Advance', 'price' => 'NPR 16,000', 'syllabus' => array( 'Molecular mixology', 'Flair bartending', 'Signature drink creation', 'Wine & spirits knowledge' ) ),
			array( 'name' => 'Bar Management', 'timing' => '3 Months Master', 'price' => 'NPR 28,000', 'syllabus' => array( 'Bar operations', 'Inventory & costing', 'Staff management', 'Event & VIP service' ) ),
		) ),
		'Cooking Training' => jnbcoffee_course_level_def( 'Cooking Training', array(
			array( 'name' => 'Kitchen Basics', 'timing' => '2 Weeks Basic', 'price' => 'NPR 5,000', 'syllabus' => array( 'Knife skills', 'Basic cooking methods', 'Kitchen hygiene', 'Mise en place' ) ),
			array( 'name' => 'Cuisine Preparation', 'timing' => '1 Month Intermediate', 'price' => 'NPR 11,000', 'syllabus' => array( 'Sauce making', 'Stock & soup preparation', 'Vegetable & meat prep', 'Starch cooking' ) ),
			array( 'name' => 'Advanced Cooking', 'timing' => '45 Days Advance', 'price' => 'NPR 20,000', 'syllabus' => array( 'Braising & roasting', 'Pastry & dessert prep', 'Menu planning', 'Plating techniques' ) ),
			array( 'name' => 'Chef Training', 'timing' => '3 Months Master', 'price' => 'NPR 35,000', 'syllabus' => array( 'Kitchen management', 'Recipe development', 'Buffet & banquet', 'Team leadership' ) ),
		) ),
		'Barista Training' => jnbcoffee_course_level_def( 'Barista Training', array(
			array( 'name' => 'Barista Basics', 'timing' => '2 Weeks Basic', 'price' => 'NPR 5,000', 'syllabus' => array( 'Espresso extraction & dialing in', 'Milk steaming & texturing', 'Latte art fundamentals', 'Machine maintenance' ) ),
			array( 'name' => 'Advanced Barista', 'timing' => '1 Month Intermediate', 'price' => 'NPR 12,000', 'syllabus' => array( 'Advanced espresso techniques', 'Pour-over & brewing methods', 'Latte art — rosettas & tulips', 'Coffee bean origins' ) ),
			array( 'name' => 'Latte Art Mastery', 'timing' => '45 Days Advance', 'price' => 'NPR 20,000', 'syllabus' => array( 'Professional workflow', 'Multi-brew methods mastery', 'Latte art — swans & etching', 'Cafe operations' ) ),
			array( 'name' => 'Coffee Master', 'timing' => '3 Months Master', 'price' => 'NPR 35,000', 'syllabus' => array( 'Coffee roasting fundamentals', 'Menu development', 'Barista competition prep', 'Trainer certification' ) ),
		) ),
		'Soft Skills Training' => jnbcoffee_course_level_def( 'Soft Skills Training', array(
			array( 'name' => 'Communication Skills', 'timing' => '2 Weeks Basic', 'price' => 'NPR 3,000', 'syllabus' => array( 'Verbal communication', 'Active listening', 'Professional writing', 'Non-verbal cues' ) ),
			array( 'name' => 'Teamwork & Collaboration', 'timing' => '1 Month Intermediate', 'price' => 'NPR 6,000', 'syllabus' => array( 'Team dynamics', 'Conflict resolution', 'Feedback skills', 'Collaborative problem solving' ) ),
			array( 'name' => 'Leadership Essentials', 'timing' => '45 Days Advance', 'price' => 'NPR 12,000', 'syllabus' => array( 'Situational leadership', 'Decision making', 'Coaching & mentoring', 'Performance management' ) ),
			array( 'name' => 'Management Skills', 'timing' => '3 Months Master', 'price' => 'NPR 20,000', 'syllabus' => array( 'Strategic planning', 'Change management', 'Organizational behavior', 'Executive presence' ) ),
		) ),
		'Tandoor Training' => jnbcoffee_course_level_def( 'Tandoor Training', array(
			array( 'name' => 'Tandoor Basics', 'timing' => '2 Weeks Basic', 'price' => 'NPR 4,000', 'syllabus' => array( 'Tandoor setup & safety', 'Dough preparation', 'Basic breads — naan, roti', 'Temperature control' ) ),
			array( 'name' => 'Bread & Kebabs', 'timing' => '1 Month Intermediate', 'price' => 'NPR 8,000', 'syllabus' => array( 'Stuffed breads — kulcha, paratha', 'Chicken & paneer tikka', 'Seekh kebab mastery', 'Marination techniques' ) ),
			array( 'name' => 'Advanced Tandoor', 'timing' => '45 Days Advance', 'price' => 'NPR 15,000', 'syllabus' => array( 'Tandoori whole dishes', 'Tandoor seafood', 'Regional tandoor specialties', 'Menu development' ) ),
			array( 'name' => 'Tandoor Master Chef', 'timing' => '3 Months Master', 'price' => 'NPR 25,000', 'syllabus' => array( 'Fusion tandoor cooking', 'Kitchen management', 'Recipe innovation', 'Trainer certification' ) ),
		) ),
		'Waiter / Waitress Training' => jnbcoffee_course_level_def( 'Waiter / Waitress Training', array(
			array( 'name' => 'Service Basics', 'timing' => '2 Weeks Basic', 'price' => 'NPR 3,000', 'syllabus' => array( 'Table setup & etiquette', 'Order taking', 'Serving techniques', 'Customer greeting' ) ),
			array( 'name' => 'Fine Dining Service', 'timing' => '1 Month Intermediate', 'price' => 'NPR 7,000', 'syllabus' => array( 'Fine dining protocols', 'Wine service', 'Silver service', 'Guest relation skills' ) ),
			array( 'name' => 'Hospitality Management', 'timing' => '45 Days Advance', 'price' => 'NPR 13,000', 'syllabus' => array( 'Floor management', 'Event service coordination', 'Complaint handling', 'Team coordination' ) ),
			array( 'name' => 'Restaurant Management', 'timing' => '3 Months Master', 'price' => 'NPR 22,000', 'syllabus' => array( 'Operations management', 'Staff training', 'Revenue optimization', 'Guest experience design' ) ),
		) ),
		'Bakery Training' => jnbcoffee_course_level_def( 'Bakery Training', array(
			array( 'name' => 'Baking Basics', 'timing' => '2 Weeks Basic', 'price' => 'NPR 4,500', 'syllabus' => array( 'Ingredient fundamentals', 'Mixing methods', 'Oven management', 'Basic cakes & cookies' ) ),
			array( 'name' => 'Bread & Pastry', 'timing' => '1 Month Intermediate', 'price' => 'NPR 10,000', 'syllabus' => array( 'Artisan bread baking', 'Laminated dough — croissant, puff', 'Custards & creams', 'Tart & pie making' ) ),
			array( 'name' => 'Advanced Baking', 'timing' => '45 Days Advance', 'price' => 'NPR 18,000', 'syllabus' => array( 'Patisserie techniques', 'Sugar work basics', 'Chocolate tempering', 'Plated desserts' ) ),
			array( 'name' => 'Patisserie Master', 'timing' => '3 Months Master', 'price' => 'NPR 30,000', 'syllabus' => array( 'Showpiece creation', 'Wedding & celebration cakes', 'Menu innovation', 'Bakery business management' ) ),
		) ),
		'Pizza Maker Training' => jnbcoffee_course_level_def( 'Pizza Maker Training', array(
			array( 'name' => 'Pizza Basics', 'timing' => '2 Weeks Basic', 'price' => 'NPR 3,500', 'syllabus' => array( 'Dough fundamentals', 'Sauce preparation', 'Cheese & toppings', 'Oven operation' ) ),
			array( 'name' => 'Dough & Sauce Mastery', 'timing' => '1 Month Intermediate', 'price' => 'NPR 8,000', 'syllabus' => array( 'Neapolitan & New York styles', 'Artisanal sauce making', 'Fermentation techniques', 'Topping combinations' ) ),
			array( 'name' => 'Artisan Pizza', 'timing' => '45 Days Advance', 'price' => 'NPR 14,000', 'syllabus' => array( 'Wood-fired techniques', 'Gourmet pizza design', 'Gluten-free & vegan', 'Menu engineering' ) ),
			array( 'name' => 'Pizzeria Management', 'timing' => '3 Months Master', 'price' => 'NPR 24,000', 'syllabus' => array( 'Pizzeria operations', 'Quality control', 'Staff training', 'Business growth strategy' ) ),
		) ),
		'Sushi Training' => jnbcoffee_course_level_def( 'Sushi Training', array(
			array( 'name' => 'Sushi Basics', 'timing' => '2 Weeks Basic', 'price' => 'NPR 5,000', 'syllabus' => array( 'Rice preparation & seasoning', 'Nori handling', 'Basic rolls — maki, uramaki', 'Fish identification' ) ),
			array( 'name' => 'Nigiri & Maki', 'timing' => '1 Month Intermediate', 'price' => 'NPR 11,000', 'syllabus' => array( 'Nigiri techniques', 'Temaki & hand rolls', 'Knife skills for fish', 'Plating & presentation' ) ),
			array( 'name' => 'Advanced Sushi', 'timing' => '45 Days Advance', 'price' => 'NPR 20,000', 'syllabus' => array( 'Omakase preparation', 'Sashimi mastery', 'Fusion sushi creation', 'Fish sourcing & storage' ) ),
			array( 'name' => 'Sushi Master', 'timing' => '3 Months Master', 'price' => 'NPR 35,000', 'syllabus' => array( 'Edomae techniques', 'Restaurant consulting', 'Team training', 'Menu & cost management' ) ),
		) ),
	);
	$title_map = array(
		'sushi training' => 'Sushi Training',
		'bartending training' => 'Bartending Training',
		'cooking training' => 'Cooking Training',
		'barista training' => 'Barista Training',
		'soft skills training' => 'Soft Skills Training',
		'housekeeping training' => 'Housekeeping Training',
		'tandoor training' => 'Tandoor Training',
		'waiter / waitress training' => 'Waiter / Waitress Training',
		'waiter training' => 'Waiter / Waitress Training',
		'waitress training' => 'Waiter / Waitress Training',
		'bakery training' => 'Bakery Training',
		'pizza maker training' => 'Pizza Maker Training',
	);
	foreach ( $posts as $pid ) {
		$levels = get_post_meta( $pid, '_course_levels', true );
		if ( ! empty( $levels ) && is_array( $levels ) && count( $levels ) > 0 ) continue;
		$title  = get_the_title( $pid );
		$key    = strtolower( trim( $title ) );
		$def    = isset( $title_map[ $key ] ) && isset( $defs[ $title_map[ $key ] ] ) ? $defs[ $title_map[ $key ] ] : null;
		if ( $def ) {
			update_post_meta( $pid, '_course_levels', $def );
		}
	}
	update_option( 'jnbcoffee_levels_migrated', 1 );
}


/* ---- Image Optimization & PNG Transparency Fix ---- */
function jnbcoffee_png_has_alpha( $path ) {
	if ( ! is_readable( $path ) ) {
		return false;
	}
	$fh = fopen( $path, 'rb' );
	if ( ! $fh ) {
		return false;
	}
	$header = fread( $fh, 33 );
	if ( strlen( $header ) < 33 || "\x89PNG\r\n\x1a\n" !== substr( $header, 0, 8 ) ) {
		fclose( $fh );
		return false;
	}
	$color_type = ord( $header[25] );
	if ( 4 === $color_type || 6 === $color_type ) {
		fclose( $fh );
		return true;
	}
	while ( ! feof( $fh ) ) {
		$length_data = fread( $fh, 4 );
		if ( strlen( $length_data ) < 4 ) {
			break;
		}
		$length = unpack( 'N', $length_data )[1];
		$type   = fread( $fh, 4 );
		if ( 'tRNS' === $type ) {
			fclose( $fh );
			return true;
		}
		fseek( $fh, $length + 4, SEEK_CUR );
	}
	fclose( $fh );
	return false;
}

add_filter( 'jpeg_quality', function() { return 85; } );
add_filter( 'wp_editor_set_quality', function( $quality, $mime_type = '' ) {
	return 'image/png' === $mime_type ? 9 : 85;
}, 10, 2 );
add_filter( 'big_image_size_threshold', function( $threshold, $imagesize = array(), $file = '' ) {
	if ( $file && preg_match( '/\.png$/i', $file ) && jnbcoffee_png_has_alpha( $file ) ) {
		return false;
	}
	return 2560;
}, 10, 3 );
add_filter( 'upload_mimes', function( $mimes ) {
	$mimes['webp'] = 'image/webp';
	return $mimes;
} );

add_filter( 'wp_handle_upload_prefilter', function( $file ) {
	if ( empty( $file['tmp_name'] ) || empty( $file['type'] ) || ! in_array( $file['type'], array( 'image/png', 'image/jpeg', 'image/webp' ), true ) ) {
		return $file;
	}
	$size = @getimagesize( $file['tmp_name'] );
	if ( ! $size ) {
		return $file;
	}
	$max = 2560;
	if ( $size[0] <= $max && $size[1] <= $max ) {
		return $file;
	}
	if ( 'image/png' === $file['type'] && jnbcoffee_png_has_alpha( $file['tmp_name'] ) ) {
		return $file;
	}
	$editor = wp_get_image_editor( $file['tmp_name'] );
	if ( is_wp_error( $editor ) ) {
		return $file;
	}
	if ( 'image/png' === $file['type'] && method_exists( $editor, 'set_quality' ) ) {
		$editor->set_quality( 9 );
	} else {
		$editor->set_quality( 85 );
	}
	$editor->resize( $max, $max, false );
	$result = $editor->save( $file['tmp_name'], $file['type'] );
	if ( is_wp_error( $result ) ) {
		return $file;
	}
	$file['size'] = filesize( $file['tmp_name'] );
	return $file;
} );

/* ---- Include Enhanced Certificate System ---- */
require_once get_template_directory() . '/includes/enhanced-certificate-system.php';

/* ---- Include Premium Certificate Admin ---- */
require_once get_template_directory() . '/includes/premium-certificate-admin.php';

/* ---- Include QR Code System ---- */
require_once get_template_directory() . '/includes/qr-code-system.php';

/* ---- Include Admin UI Cleanup ---- */
require_once get_template_directory() . '/includes/admin-ui-cleanup.php';

/* ---- Include Enhanced Smart Upload System ---- */
require_once get_template_directory() . '/includes/enhanced-smart-upload.php';

/* ---- Include Automated File System ---- */
require_once get_template_directory() . '/includes/automated-file-system.php';

/* ---- Include Entry Management Cards ---- */
require_once get_template_directory() . '/includes/entry-management-cards.php';

/* ---- Include Image Fallback System ---- */
require_once get_template_directory() . '/includes/image-fallback-system.php';

/* ---- Include API Stability Improvements ---- */
require_once get_template_directory() . '/includes/api-stability.php';

/* ---- Include SEO & Performance Improvements ---- */
require_once get_template_directory() . '/includes/seo-performance.php';

/* ---- Include Free Email System ---- */
require_once get_template_directory() . '/includes/free-email-system.php';

/* ---- Include Document Dashboard ---- */
require_once get_template_directory() . '/includes/document-dashboard.php';

/* ---- Include CSV Import/Export ---- */
require_once get_template_directory() . '/includes/csv-import-export.php';

/* ---- Include Certificate Import / Export Operations ---- */
require_once get_template_directory() . '/includes/certificate-import-export-module.php';

/* ---- Include Static SEO Blogs ---- */
require_once get_template_directory() . '/includes/static-seo-blogs.php';
