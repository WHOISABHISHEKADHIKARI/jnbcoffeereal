<?php
/**
 * J&B Coffee Theme functions and definitions
 *
 * @package jnbcoffee
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Theme Setup
 */
function jnbcoffee_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'wp-block-styles' );

	// Image sizes for performance
	add_image_size( 'jnb-hero', 1920, 1080, true );
	add_image_size( 'jnb-card', 600, 400, true );

	register_nav_menus( array(
		'primary' => esc_html__( 'Primary Menu', 'jnbcoffee' ),
		'footer'  => esc_html__( 'Footer Menu', 'jnbcoffee' ),
	) );
}
add_action( 'after_setup_theme', 'jnbcoffee_setup' );

/**
 * "Automation Hell" - Zero-Deployment Auto-Setup
 * Creates pages, assigns templates, sets homepage, and builds menu on activation.
 */
function jnbcoffee_auto_setup() {
	// 1. Register CPTs/Taxonomies first so we can use them
	jnbcoffee_register_cpts();
	jnbcoffee_register_taxonomies();

	// 2. Define pages to create
	$pages = array(
		'home'     => array('title' => 'Home', 'template' => 'front-page.php'),
		'story'    => array('title' => 'Our Story', 'template' => 'page-story.php'),
		'menu'     => array('title' => 'Menu', 'template' => 'page-menu.php'),
		'ambiance' => array('title' => 'Ambiance', 'template' => 'page-ambiance.php'),
		'events'   => array('title' => 'Events', 'template' => 'page-events.php'),
		'contact'  => array('title' => 'Contact', 'template' => 'page-contact.php'),
	);

	$created_ids = array();

	foreach ( $pages as $key => $data ) {
		$existing = get_page_by_path( sanitize_title( $data['title'] ) );
		if ( ! $existing ) {
			$page_id = wp_insert_post( array(
				'post_title'   => $data['title'],
				'post_content' => 'Welcome to ' . $data['title'] . '. This content is fully manageable via the WordPress CMS.',
				'post_status'  => 'publish',
				'post_type'    => 'page',
			) );
		} else {
			$page_id = $existing->ID;
		}

		if ( $page_id ) {
			if ( $data['template'] !== 'front-page.php' ) {
				update_post_meta( $page_id, '_wp_page_template', $data['template'] );
			}
			set_theme_mod( 'jnbcoffee_page_' . $key, $page_id );
			$created_ids[$key] = $page_id;
		}
	}

	// 3. Set Homepage
	if ( isset( $created_ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $created_ids['home'] );
	}

	// 4. Create & Assign Menu
	$menu_name = 'Main Menu';
	$menu_exists = wp_get_nav_menu_object( $menu_name );
	if ( ! $menu_exists ) {
		$menu_id = wp_create_nav_menu( $menu_name );
		foreach ( $created_ids as $key => $id ) {
			wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-title'     => $pages[$key]['title'],
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $id,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			) );
		}
		$locations = get_theme_mod( 'nav_menu_locations' );
		$locations['primary'] = $menu_id;
		$locations['footer'] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	// 5. Automate Customizer Settings (Contact, Hours, Stats)
	set_theme_mod( 'jnbcoffee_phone', '+977 980-000-0000' );
	set_theme_mod( 'jnbcoffee_email', 'jagadish.bidari29@gmail.com' );
	set_theme_mod( 'jnbcoffee_address', 'Kathmandu, Nepal' );
	set_theme_mod( 'jnbcoffee_hours_mon_fri', '7:00 AM – 8:00 PM' );
	set_theme_mod( 'jnbcoffee_hours_sat', '8:00 AM – 9:00 PM' );
	set_theme_mod( 'jnbcoffee_hours_sun', '8:00 AM – 8:00 PM' );
	
	// Stats
	$stats = array(
		array('5+', 'Years Brewing'),
		array('40+', 'Menu Items'),
		array('10K+', 'Happy Guests'),
		array('100%', 'Local Love'),
	);
	foreach ($stats as $i => $s) {
		set_theme_mod( 'jnbcoffee_stat_number_' . ($i+1), $s[0] );
		set_theme_mod( 'jnbcoffee_stat_label_' . ($i+1), $s[1] );
	}

	// 6. Create Sample Content (Menu, Spaces, Events, FAQs)
	
	// Sample Menu Item
	$menu_check = new WP_Query( array('post_type' => 'menu_item', 'posts_per_page' => 1) );
	if ( ! $menu_check->have_posts() ) {
		$latte_id = wp_insert_post( array(
			'post_title'   => 'Signature Latte',
			'post_content' => '<!-- wp:paragraph --><p>Our classic double-shot latte made with locally sourced Nepali beans. Rich, creamy, and perfectly balanced.</p><!-- /wp:paragraph -->',
			'post_status'  => 'publish',
			'post_type'    => 'menu_item',
		) );
		update_post_meta( $latte_id, '_menu_item_price', 'Rs. 280' );
		update_post_meta( $latte_id, '_menu_item_badge', 'Signature' );
		wp_set_object_terms( $latte_id, 'Hot Coffee', 'menu_category' );
	}

	// Sample Space
	$space_check = new WP_Query( array('post_type' => 'coffee_space', 'posts_per_page' => 1) );
	if ( ! $space_check->have_posts() ) {
		$space_id = wp_insert_post( array(
			'post_title'   => 'The Main Hall',
			'post_content' => 'Our heart — open, airy, buzzing with the right kind of energy. Perfect for gatherings.',
			'post_status'  => 'publish',
			'post_type'    => 'coffee_space',
		) );
		update_post_meta( $space_id, '_space_capacity', 'Up to 45 guests' );
	}

	// Sample Event Type
	$event_type_check = new WP_Query( array('post_type' => 'event_type', 'posts_per_page' => 1) );
	if ( ! $event_type_check->have_posts() ) {
		$et_id = wp_insert_post( array(
			'post_title'   => 'Birthday Celebrations',
			'post_content' => 'Make someone\'s day truly special. We\'ll set up the space and sort the cake.',
			'post_status'  => 'publish',
			'post_type'    => 'event_type',
		) );
		update_post_meta( $et_id, '_event_type_icon', 'party-popper' );
		update_post_meta( $et_id, '_event_type_capacity', 'Up to 35 guests' );
		update_post_meta( $et_id, '_event_type_includes', "Private setup\nCustom cake coordination\nDedicated service team" );
	}

	// Sample Package
	$pkg_check = new WP_Query( array('post_type' => 'event_package', 'posts_per_page' => 1) );
	if ( ! $pkg_check->have_posts() ) {
		$pkg_id = wp_insert_post( array(
			'post_title'   => 'Full Celebration',
			'post_content' => 'The ultimate J&B experience for your special day.',
			'post_status'  => 'publish',
			'post_type'    => 'event_package',
		) );
		update_post_meta( $pkg_id, '_package_price', 'Rs. 2,800 / person' );
		update_post_meta( $pkg_id, '_package_min', 'Minimum 10 guests' );
		update_post_meta( $pkg_id, '_package_badge', 'Most Popular' );
		update_post_meta( $pkg_id, '_package_features', "3 hours venue use\nFull brunch menu\nSpecialty coffee bar" );
	}

	// Sample FAQ
	$faq_check = new WP_Query( array('post_type' => 'faq', 'posts_per_page' => 1) );
	if ( ! $faq_check->have_posts() ) {
		wp_insert_post( array(
			'post_title'   => 'How far in advance should I book?',
			'post_content' => 'We recommend booking at least 7 days in advance for smaller gatherings and 2–3 weeks for larger events.',
			'post_status'  => 'publish',
			'post_type'    => 'faq',
		) );
	}

	// 7. Final Flush
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'jnbcoffee_auto_setup' );

/**
 * Register J&B Block Patterns
 */
function jnbcoffee_register_block_patterns() {
	register_block_pattern_category( 'jnbcoffee', array( 'label' => __( 'J&B Coffee', 'jnbcoffee' ) ) );

	// 1. Hero Section Pattern
	register_block_pattern( 'jnbcoffee/hero', array(
		'title'       => __( 'J&B Hero Section', 'jnbcoffee' ),
		'categories'  => array( 'jnbcoffee' ),
		'content'     => '<!-- wp:group {"tagName":"section","className":"relative h-screen flex items-center justify-center overflow-hidden bg-zinc-900","layout":{"type":"constrained"}} -->
<section class="wp-block-group relative h-screen flex items-center justify-center overflow-hidden bg-zinc-900"><!-- wp:heading {"textAlign":"center","level":1,"className":"text-5xl sm:text-6xl md:text-8xl font-bold text-white drop-shadow-lg"} -->
<h1 class="wp-block-heading has-text-align-center text-5xl sm:text-6xl md:text-8xl font-bold text-white drop-shadow-lg">Bold Flavors.<br>Warm Connections.</h1>
<!-- /wp:heading --></section>
<!-- /wp:group -->',
	) );

	// 2. Stats Section Pattern
	register_block_pattern( 'jnbcoffee/stats', array(
		'title'       => __( 'J&B Stats Strip', 'jnbcoffee' ),
		'categories'  => array( 'jnbcoffee' ),
		'content'     => '<!-- wp:columns {"className":"bg-primary py-10 text-white"} -->
<div class="wp-block-columns bg-primary py-10 text-white"><!-- wp:column {"className":"text-center"} -->
<div class="wp-block-column text-center"><!-- wp:paragraph {"className":"text-4xl font-bold"} --><p class="text-4xl font-bold">5+</p><!-- /wp:paragraph --><!-- wp:paragraph {"className":"text-xs uppercase tracking-widest"} --><p class="text-xs uppercase tracking-widest">Years Brewing</p><!-- /wp:paragraph --></div>
<!-- /wp:column --><!-- wp:column {"className":"text-center"} -->
<div class="wp-block-column text-center"><!-- wp:paragraph {"className":"text-4xl font-bold"} --><p class="text-4xl font-bold">40+</p><!-- /wp:paragraph --><!-- wp:paragraph {"className":"text-xs uppercase tracking-widest"} --><p class="text-xs uppercase tracking-widest">Menu Items</p><!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->',
	) );
}
add_action( 'init', 'jnbcoffee_register_block_patterns' );

/**
 * Performance: Standardize and Cleanup
 */
function jnbcoffee_cleanup_performance() {
	// Remove emoji scripts
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );

	// Remove generator tag
	remove_action( 'wp_head', 'wp_generator' );

	// Disable XML-RPC
	add_filter( 'xmlrpc_enabled', '__return_false' );
}
add_action( 'init', 'jnbcoffee_cleanup_performance' );

// Remove script version strings for better caching
function jnbcoffee_remove_wp_ver_css_js( $src ) {
	if ( strpos( $src, 'ver=' . get_bloginfo( 'version' ) ) ) {
		$src = remove_query_arg( 'ver', $src );
	}
	return $src;
}
add_filter( 'style_loader_src', 'jnbcoffee_remove_wp_ver_css_js', 9999 );
add_filter( 'script_loader_src', 'jnbcoffee_remove_wp_ver_css_js', 9999 );

/**
 * Enqueue scripts and styles
 */
function jnbcoffee_scripts() {
	// Tailwind Play CDN (for zero build steps as requested)
	wp_enqueue_script( 'tailwind-cdn', 'https://cdn.tailwindcss.com', array(), null, false );
	
	// Alpine.js for interactions
	wp_enqueue_script( 'alpinejs-collapse', 'https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js', array(), null, true );
	wp_enqueue_script( 'alpinejs', 'https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js', array('alpinejs-collapse'), null, true );

	// Lucide Icons
	wp_enqueue_script( 'lucide-icons', 'https://unpkg.com/lucide@latest', array(), null, true );

	// Theme JS
	wp_add_inline_script( 'lucide-icons', 'lucide.createIcons();' );

	// Theme main stylesheet
	wp_enqueue_style( 'jnbcoffee-style', get_stylesheet_uri(), array(), '1.0.1' );

	// Performance: Preconnect to external domains
	add_action('wp_head', function() {
		echo '<link rel="preconnect" href="https://cdn.tailwindcss.com">';
		echo '<link rel="preconnect" href="https://cdn.jsdelivr.net">';
		echo '<link rel="preconnect" href="https://unpkg.com">';
	}, 1);

	// Tailwind Config
	wp_add_inline_script( 'tailwind-cdn', "
		tailwind.config = {
			theme: {
				extend: {
					colors: {
						background: 'hsl(0 0% 100%)',
						foreground: 'hsl(0 0% 10%)',
						border: 'hsl(0 0% 90%)',
						primary: {
							DEFAULT: '#240202', // Swapped: Deep brown as primary for better UI look
							foreground: '#ffffff'
						},
						secondary: {
							DEFAULT: '#A25656', // Pink as secondary/accent
							foreground: '#ffffff'
						},
						accent: {
							DEFAULT: '#A25656',
							foreground: '#ffffff'
						},
						muted: {
							DEFAULT: 'hsl(0 0% 96%)',
							foreground: 'hsl(0 0% 45%)'
						}
					},
					fontFamily: {
						sans: ['Poppins', 'sans-serif'],
						heading: ['Nunito Sans', 'sans-serif'],
					}
				}
			}
		}
	" );
}
add_action( 'wp_enqueue_scripts', 'jnbcoffee_scripts' );

/**
 * Register Custom Post Types
 */
function jnbcoffee_register_cpts() {
	// Menu Items
	register_post_type( 'menu_item', array(
		'labels' => array(
			'name' => __( 'Menu Items', 'jnbcoffee' ),
			'singular_name' => __( 'Menu Item', 'jnbcoffee' ),
		),
		'public' => true,
		'has_archive' => false,
		'menu_icon' => 'dashicons-food',
		'supports' => array( 'title', 'thumbnail', 'editor', 'excerpt', 'custom-fields' ), // Added editor support for Gutenberg
		'show_in_rest' => true, // CRITICAL for Gutenberg GUI
		'taxonomies' => array( 'menu_category' ),
	) );

	// Reviews
	register_post_type( 'review', array(
		'labels' => array(
			'name' => __( 'Reviews', 'jnbcoffee' ),
			'singular_name' => __( 'Review', 'jnbcoffee' ),
		),
		'public' => true,
		'menu_icon' => 'dashicons-star-filled',
		'supports' => array( 'title', 'editor' ),
		'show_in_rest' => true, // CRITICAL for Gutenberg GUI
	) );

	// Timeline Events
	register_post_type( 'timeline_event', array(
		'labels' => array(
			'name' => __( 'Timeline Events', 'jnbcoffee' ),
			'singular_name' => __( 'Timeline Event', 'jnbcoffee' ),
		),
		'public' => true,
		'menu_icon' => 'dashicons-calendar-alt',
		'supports' => array( 'title', 'editor' ),
		'show_in_rest' => true, // CRITICAL for Gutenberg GUI
	) );

	// Spaces (Ambiance Page)
	register_post_type( 'coffee_space', array(
		'labels' => array(
			'name' => __( 'Spaces', 'jnbcoffee' ),
			'singular_name' => __( 'Space', 'jnbcoffee' ),
		),
		'public' => true,
		'menu_icon' => 'dashicons-store',
		'supports' => array( 'title', 'editor', 'thumbnail' ),
		'show_in_rest' => true,
	) );

	// Event Types (Events Page)
	register_post_type( 'event_type', array(
		'labels' => array(
			'name' => __( 'Event Types', 'jnbcoffee' ),
			'singular_name' => __( 'Event Type', 'jnbcoffee' ),
		),
		'public' => true,
		'menu_icon' => 'dashicons-awards',
		'supports' => array( 'title', 'editor' ),
		'show_in_rest' => true,
	) );

	// Packages (Events Page)
	register_post_type( 'event_package', array(
		'labels' => array(
			'name' => __( 'Packages', 'jnbcoffee' ),
			'singular_name' => __( 'Package', 'jnbcoffee' ),
		),
		'public' => true,
		'menu_icon' => 'dashicons-cart',
		'supports' => array( 'title', 'editor' ),
		'show_in_rest' => true,
	) );

	// FAQs
	register_post_type( 'faq', array(
		'labels' => array(
			'name' => __( 'FAQs', 'jnbcoffee' ),
			'singular_name' => __( 'FAQ', 'jnbcoffee' ),
		),
		'public' => true,
		'menu_icon' => 'dashicons-editor-help',
		'supports' => array( 'title', 'editor' ),
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'jnbcoffee_register_cpts' );

/**
 * Register Taxonomies
 */
function jnbcoffee_register_taxonomies() {
	register_taxonomy( 'menu_category', 'menu_item', array(
		'labels' => array(
			'name' => __( 'Menu Categories', 'jnbcoffee' ),
			'singular_name' => __( 'Menu Category', 'jnbcoffee' ),
		),
		'hierarchical' => true,
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'jnbcoffee_register_taxonomies' );

/**
 * Customizer Settings
 */
function jnbcoffee_customize_register( $wp_customize ) {
	// Contact Info Section
	$wp_customize->add_section( 'jnbcoffee_contact', array(
		'title' => __( 'Contact Info', 'jnbcoffee' ),
		'priority' => 30,
	) );

	$contacts = array(
		'phone' => 'Phone Number',
		'email' => 'Email Address',
		'address' => 'Physical Address',
		'instagram' => 'Instagram URL',
		'facebook' => 'Facebook URL',
	);

	foreach ( $contacts as $id => $label ) {
		$wp_customize->add_setting( 'jnbcoffee_' . $id, array( 'default' => '' ) );
		$wp_customize->add_control( 'jnbcoffee_' . $id, array(
			'label' => $label,
			'section' => 'jnbcoffee_contact',
			'type' => 'text',
		) );
	}

	// Opening Hours
	$wp_customize->add_section( 'jnbcoffee_hours', array(
		'title' => __( 'Opening Hours', 'jnbcoffee' ),
		'priority' => 31,
	) );

	$days = array( 'mon_fri' => 'Mon - Fri', 'sat' => 'Saturday', 'sun' => 'Sunday' );
	foreach ( $days as $id => $label ) {
		$wp_customize->add_setting( 'jnbcoffee_hours_' . $id, array( 'default' => '' ) );
		$wp_customize->add_control( 'jnbcoffee_hours_' . $id, array(
			'label' => $label,
			'section' => 'jnbcoffee_hours',
			'type' => 'text',
		) );
	}

	// Home Page Stats
	$wp_customize->add_section( 'jnbcoffee_stats', array(
		'title' => __( 'Home Page Stats', 'jnbcoffee' ),
		'priority' => 32,
	) );

	for ( $i = 1; $i <= 4; $i++ ) {
		$wp_customize->add_setting( 'jnbcoffee_stat_number_' . $i, array( 'default' => '' ) );
		$wp_customize->add_control( 'jnbcoffee_stat_number_' . $i, array(
			'label' => "Stat $i Number (e.g. 5+)",
			'section' => 'jnbcoffee_stats',
			'type' => 'text',
		) );
		$wp_customize->add_setting( 'jnbcoffee_stat_label_' . $i, array( 'default' => '' ) );
		$wp_customize->add_control( 'jnbcoffee_stat_label_' . $i, array(
			'label' => "Stat $i Label (e.g. Years Brewing)",
			'section' => 'jnbcoffee_stats',
			'type' => 'text',
		) );
	}

	// Ambiance Gallery
	$wp_customize->add_section( 'jnbcoffee_gallery', array(
		'title' => __( 'Ambiance Gallery', 'jnbcoffee' ),
		'priority' => 33,
	) );

	for ( $i = 1; $i <= 5; $i++ ) {
		$wp_customize->add_setting( 'jnbcoffee_gallery_img_' . $i );
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'jnbcoffee_gallery_img_' . $i, array(
			'label' => "Gallery Image $i",
			'section' => 'jnbcoffee_gallery',
		) ) );
	}

	// Page Routing Settings
	$wp_customize->add_section( 'jnbcoffee_routing', array(
		'title' => __( 'Page Routing', 'jnbcoffee' ),
		'description' => __( 'Select which pages correspond to theme sections. All buttons will update automatically.', 'jnbcoffee' ),
		'priority' => 34,
	) );

	$pages = array(
		'menu' => 'Menu Page',
		'events' => 'Events/Booking Page',
		'contact' => 'Contact Page',
		'story' => 'Our Story Page',
		'ambiance' => 'Ambiance Page',
	);

	foreach ( $pages as $id => $label ) {
		$wp_customize->add_setting( 'jnbcoffee_page_' . $id, array( 'default' => '' ) );
		$wp_customize->add_control( 'jnbcoffee_page_' . $id, array(
			'label' => $label,
			'section' => 'jnbcoffee_routing',
			'type' => 'dropdown-pages',
		) );
	}
}
add_action( 'customize_register', 'jnbcoffee_customize_register' );

/**
 * Meta Boxes for Menu Items
 */
function jnbcoffee_add_menu_meta_boxes() {
	add_meta_box( 'menu_item_details', 'Menu Item Details', 'jnbcoffee_menu_item_meta_callback', 'menu_item', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'jnbcoffee_add_menu_meta_boxes' );

function jnbcoffee_menu_item_meta_callback( $post ) {
	wp_nonce_field( 'jnbcoffee_menu_meta_nonce', 'jnbcoffee_menu_meta_nonce_field' );
	$price = get_post_meta( $post->ID, '_menu_item_price', true );
	$badge = get_post_meta( $post->ID, '_menu_item_badge', true );
	$extra = get_post_meta( $post->ID, '_menu_item_extra', true );
	?>
	<p>
		<label for="menu_item_price">Price (e.g. Rs. 280)</label><br>
		<input type="text" id="menu_item_price" name="menu_item_price" value="<?php echo esc_attr( $price ); ?>" class="widefat">
	</p>
	<p>
		<label for="menu_item_badge">Badge (e.g. Signature, Bestseller)</label><br>
		<input type="text" id="menu_item_badge" name="menu_item_badge" value="<?php echo esc_attr( $badge ); ?>" class="widefat">
	</p>
	<p>
		<label for="menu_item_extra">Extra Info (Expanded Details)</label><br>
		<textarea id="menu_item_extra" name="menu_item_extra" class="widefat" rows="4"><?php echo esc_textarea( $extra ); ?></textarea>
	</p>
	<?php
}

function jnbcoffee_save_menu_meta( $post_id ) {
	if ( ! isset( $_POST['jnbcoffee_menu_meta_nonce_field'] ) || ! wp_verify_nonce( $_POST['jnbcoffee_menu_meta_nonce_field'], 'jnbcoffee_menu_meta_nonce' ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	if ( ! current_user_can( 'edit_post', $post_id ) ) return;

	if ( isset( $_POST['menu_item_price'] ) ) update_post_meta( $post_id, '_menu_item_price', sanitize_text_field( $_POST['menu_item_price'] ) );
	if ( isset( $_POST['menu_item_badge'] ) ) update_post_meta( $post_id, '_menu_item_badge', sanitize_text_field( $_POST['menu_item_badge'] ) );
	if ( isset( $_POST['menu_item_extra'] ) ) update_post_meta( $post_id, '_menu_item_extra', sanitize_textarea_field( $_POST['menu_item_extra'] ) );
}
add_action( 'save_post', 'jnbcoffee_save_menu_meta' );

/**
 * Meta Boxes for Reviews
 */
function jnbcoffee_add_review_meta_boxes() {
	add_meta_box( 'review_details', 'Review Details', 'jnbcoffee_review_meta_callback', 'review', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'jnbcoffee_add_review_meta_boxes' );

function jnbcoffee_review_meta_callback( $post ) {
	wp_nonce_field( 'jnbcoffee_review_meta_nonce', 'jnbcoffee_review_meta_nonce_field' );
	$author = get_post_meta( $post->ID, '_review_author', true );
	$rating = get_post_meta( $post->ID, '_review_rating', true );
	?>
	<p>
		<label for="review_author">Author Name</label><br>
		<input type="text" id="review_author" name="review_author" value="<?php echo esc_attr( $author ); ?>" class="widefat">
	</p>
	<p>
		<label for="review_rating">Rating (1-5)</label><br>
		<input type="number" id="review_rating" name="review_rating" value="<?php echo esc_attr( $rating ); ?>" min="1" max="5" class="widefat">
	</p>
	<?php
}

function jnbcoffee_save_review_meta( $post_id ) {
	if ( ! isset( $_POST['jnbcoffee_review_meta_nonce_field'] ) || ! wp_verify_nonce( $_POST['jnbcoffee_review_meta_nonce_field'], 'jnbcoffee_review_meta_nonce' ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	if ( ! current_user_can( 'edit_post', $post_id ) ) return;

	if ( isset( $_POST['review_author'] ) ) update_post_meta( $post_id, '_review_author', sanitize_text_field( $_POST['review_author'] ) );
	if ( isset( $_POST['review_rating'] ) ) update_post_meta( $post_id, '_review_rating', sanitize_text_field( $_POST['review_rating'] ) );
}
add_action( 'save_post', 'jnbcoffee_save_review_meta' );

/**
 * Meta Boxes for Timeline Events
 */
function jnbcoffee_add_timeline_meta_boxes() {
	add_meta_box( 'timeline_details', 'Timeline Details', 'jnbcoffee_timeline_meta_callback', 'timeline_event', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'jnbcoffee_add_timeline_meta_boxes' );

function jnbcoffee_timeline_meta_callback( $post ) {
	wp_nonce_field( 'jnbcoffee_timeline_meta_nonce', 'jnbcoffee_timeline_meta_nonce_field' );
	$year = get_post_meta( $post->ID, '_timeline_year', true );
	?>
	<p>
		<label for="timeline_year">Year (e.g. 2019)</label><br>
		<input type="text" id="timeline_year" name="timeline_year" value="<?php echo esc_attr( $year ); ?>" class="widefat">
	</p>
	<?php
}

function jnbcoffee_save_timeline_meta( $post_id ) {
	if ( ! isset( $_POST['jnbcoffee_timeline_meta_nonce_field'] ) || ! wp_verify_nonce( $_POST['jnbcoffee_timeline_meta_nonce_field'], 'jnbcoffee_timeline_meta_nonce' ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	if ( ! current_user_can( 'edit_post', $post_id ) ) return;

	if ( isset( $_POST['timeline_year'] ) ) update_post_meta( $post_id, '_timeline_year', sanitize_text_field( $_POST['timeline_year'] ) );
}
add_action( 'save_post', 'jnbcoffee_save_timeline_meta' );

/**
 * Meta Boxes for Spaces
 */
function jnbcoffee_add_space_meta_boxes() {
	add_meta_box( 'space_details', 'Space Details', 'jnbcoffee_space_meta_callback', 'coffee_space', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'jnbcoffee_add_space_meta_boxes' );

function jnbcoffee_space_meta_callback( $post ) {
	wp_nonce_field( 'jnb_space_meta_nonce', 'jnb_space_meta_nonce_field' );
	$capacity = get_post_meta( $post->ID, '_space_capacity', true );
	?>
	<p>
		<label for="space_capacity">Capacity (e.g. Up to 45 guests)</label><br>
		<input type="text" id="space_capacity" name="space_capacity" value="<?php echo esc_attr( $capacity ); ?>" class="widefat">
	</p>
	<?php
}

function jnbcoffee_save_space_meta( $post_id ) {
	if ( ! isset( $_POST['jnb_space_meta_nonce_field'] ) || ! wp_verify_nonce( $_POST['jnb_space_meta_nonce_field'], 'jnb_space_meta_nonce' ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	if ( isset( $_POST['space_capacity'] ) ) update_post_meta( $post_id, '_space_capacity', sanitize_text_field( $_POST['space_capacity'] ) );
}
add_action( 'save_post', 'jnbcoffee_save_space_meta' );

/**
 * Meta Boxes for Event Types
 */
function jnbcoffee_add_event_type_meta_boxes() {
	add_meta_box( 'event_type_details', 'Event Type Details', 'jnbcoffee_event_type_meta_callback', 'event_type', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'jnbcoffee_add_event_type_meta_boxes' );

function jnbcoffee_event_type_meta_callback( $post ) {
	wp_nonce_field( 'jnb_event_type_nonce', 'jnb_event_type_nonce_field' );
	$capacity = get_post_meta( $post->ID, '_event_type_capacity', true );
	$includes = get_post_meta( $post->ID, '_event_type_includes', true );
	$icon = get_post_meta( $post->ID, '_event_type_icon', true );
	?>
	<p>
		<label for="event_type_icon">Lucide Icon Name (e.g. heart, party-popper)</label><br>
		<input type="text" id="event_type_icon" name="event_type_icon" value="<?php echo esc_attr( $icon ); ?>" class="widefat">
	</p>
	<p>
		<label for="event_type_capacity">Capacity (e.g. 2–10 guests)</label><br>
		<input type="text" id="event_type_capacity" name="event_type_capacity" value="<?php echo esc_attr( $capacity ); ?>" class="widefat">
	</p>
	<p>
		<label for="event_type_includes">Includes (One per line)</label><br>
		<textarea id="event_type_includes" name="event_type_includes" class="widefat" rows="4"><?php echo esc_textarea( $includes ); ?></textarea>
	</p>
	<?php
}

function jnbcoffee_save_event_type_meta( $post_id ) {
	if ( ! isset( $_POST['jnb_event_type_nonce_field'] ) || ! wp_verify_nonce( $_POST['jnb_event_type_nonce_field'], 'jnb_event_type_nonce' ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	if ( isset( $_POST['event_type_icon'] ) ) update_post_meta( $post_id, '_event_type_icon', sanitize_text_field( $_POST['event_type_icon'] ) );
	if ( isset( $_POST['event_type_capacity'] ) ) update_post_meta( $post_id, '_event_type_capacity', sanitize_text_field( $_POST['event_type_capacity'] ) );
	if ( isset( $_POST['event_type_includes'] ) ) update_post_meta( $post_id, '_event_type_includes', sanitize_textarea_field( $_POST['event_type_includes'] ) );
}
add_action( 'save_post', 'jnbcoffee_save_event_type_meta' );

/**
 * Meta Boxes for Packages
 */
function jnbcoffee_add_package_meta_boxes() {
	add_meta_box( 'package_details', 'Package Details', 'jnbcoffee_package_meta_callback', 'event_package', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'jnbcoffee_add_package_meta_boxes' );

function jnbcoffee_package_meta_callback( $post ) {
	wp_nonce_field( 'jnb_package_nonce', 'jnb_package_nonce_field' );
	$price = get_post_meta( $post->ID, '_package_price', true );
	$min = get_post_meta( $post->ID, '_package_min', true );
	$badge = get_post_meta( $post->ID, '_package_badge', true );
	$features = get_post_meta( $post->ID, '_package_features', true );
	?>
	<p>
		<label for="package_price">Price (e.g. Rs. 2,800 / person)</label><br>
		<input type="text" id="package_price" name="package_price" value="<?php echo esc_attr( $price ); ?>" class="widefat">
	</p>
	<p>
		<label for="package_min">Min Guests (e.g. Minimum 10 guests)</label><br>
		<input type="text" id="package_min" name="package_min" value="<?php echo esc_attr( $min ); ?>" class="widefat">
	</p>
	<p>
		<label for="package_badge">Badge (Optional, e.g. Most Popular)</label><br>
		<input type="text" id="package_badge" name="package_badge" value="<?php echo esc_attr( $badge ); ?>" class="widefat">
	</p>
	<p>
		<label for="package_features">Features (One per line)</label><br>
		<textarea id="package_features" name="package_features" class="widefat" rows="4"><?php echo esc_textarea( $features ); ?></textarea>
	</p>
	<?php
}

function jnbcoffee_save_package_meta( $post_id ) {
	if ( ! isset( $_POST['jnb_package_nonce_field'] ) || ! wp_verify_nonce( $_POST['jnb_package_nonce_field'], 'jnb_package_nonce' ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	if ( isset( $_POST['package_price'] ) ) update_post_meta( $post_id, '_package_price', sanitize_text_field( $_POST['package_price'] ) );
	if ( isset( $_POST['package_min'] ) ) update_post_meta( $post_id, '_package_min', sanitize_text_field( $_POST['package_min'] ) );
	if ( isset( $_POST['package_badge'] ) ) update_post_meta( $post_id, '_package_badge', sanitize_text_field( $_POST['package_badge'] ) );
	if ( isset( $_POST['package_features'] ) ) update_post_meta( $post_id, '_package_features', sanitize_textarea_field( $_POST['package_features'] ) );
}
add_action( 'save_post', 'jnbcoffee_save_package_meta' );

/**
 * Helper: Get dynamic page link with slug fallback
 */
function jnbcoffee_get_page_link($key) {
	$page_id = get_theme_mod('jnbcoffee_page_' . $key);
	if ($page_id) {
		return get_permalink($page_id);
	}
	// Fallback to slug if page not selected in customizer
	return home_url('/' . $key);
}

/**
 * Form Submission Handler
 * Routes all forms to jagadish.bidari29@gmail.com
 */
function jnbcoffee_handle_form_submissions() {
	if ( $_SERVER['REQUEST_METHOD'] !== 'POST' || ! isset( $_POST['jnb_action'] ) ) {
		return;
	}

	$to = 'jagadish.bidari29@gmail.com';
	$subject = '';
	$message = '';
	$headers = array('Content-Type: text/html; charset=UTF-8');

	if ( $_POST['jnb_action'] === 'contact_form' ) {
		if ( ! isset($_POST['jnb_nonce']) || ! wp_verify_nonce( $_POST['jnb_nonce'], 'jnb_contact_nonce' ) ) {
			return;
		}

		$name = isset($_POST['name']) ? sanitize_text_field( $_POST['name'] ) : 'Anonymous';
		$email = isset($_POST['email']) ? sanitize_email( $_POST['email'] ) : '';
		$msg_subject = isset($_POST['subject']) ? sanitize_text_field( $_POST['subject'] ) : 'No Subject';
		$msg_body = isset($_POST['message']) ? sanitize_textarea_field( $_POST['message'] ) : '';

		if ( empty($email) || empty($msg_body) ) {
			return;
		}

		$subject = 'J&B Coffee Contact: ' . $msg_subject;
		$message = "<h2>New Contact Form Submission</h2>";
		$message .= "<p><strong>Name:</strong> $name</p>";
		$message .= "<p><strong>Email:</strong> $email</p>";
		$message .= "<p><strong>Subject:</strong> $msg_subject</p>";
		$message .= "<p><strong>Message:</strong><br>" . nl2br($msg_body) . "</p>";
		
		$headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
	}

	if ( $_POST['jnb_action'] === 'event_booking' ) {
		if ( ! isset($_POST['jnb_nonce']) || ! wp_verify_nonce( $_POST['jnb_nonce'], 'jnb_event_nonce' ) ) {
			return;
		}

		$name = isset($_POST['name']) ? sanitize_text_field( $_POST['name'] ) : 'Anonymous';
		$email = isset($_POST['email']) ? sanitize_email( $_POST['email'] ) : '';
		$phone = isset($_POST['phone']) ? sanitize_text_field( $_POST['phone'] ) : '';
		$date = isset($_POST['date']) ? sanitize_text_field( $_POST['date'] ) : '';
		$guests = isset($_POST['guests']) ? sanitize_text_field( $_POST['guests'] ) : '';
		$type = isset($_POST['type']) ? sanitize_text_field( $_POST['type'] ) : 'Event';
		$package = isset($_POST['package']) ? sanitize_text_field( $_POST['package'] ) : 'Not selected';
		$notes = isset($_POST['notes']) ? sanitize_textarea_field( $_POST['notes'] ) : '';

		if ( empty($email) || empty($name) ) {
			return;
		}

		$subject = 'J&B Event Booking: ' . $type . ' (' . $name . ')';
		$message = "<h2>New Event Booking Request</h2>";
		$message .= "<p><strong>Name:</strong> $name</p>";
		$message .= "<p><strong>Email:</strong> $email</p>";
		$message .= "<p><strong>Phone:</strong> $phone</p>";
		$message .= "<p><strong>Event Type:</strong> $type</p>";
		$message .= "<p><strong>Package:</strong> $package</p>";
		$message .= "<p><strong>Date:</strong> $date</p>";
		$message .= "<p><strong>Guests:</strong> $guests</p>";
		$message .= "<p><strong>Notes:</strong><br>" . nl2br($notes) . "</p>";

		$headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
	}

	if ( $subject && $message ) {
		wp_mail( $to, $subject, $message, $headers );
		
		// Redirect back with success message
		$redirect_url = add_query_arg( 'submitted', 'success', wp_get_referer() );
		wp_safe_redirect( $redirect_url );
		exit;
	}
}
add_action( 'template_redirect', 'jnbcoffee_handle_form_submissions' );

/**
 * Admin Notice: Getting Started
 */
function jnbcoffee_admin_notice() {
	global $pagenow;
	if ( $pagenow == 'themes.php' && isset( $_GET['activated'] ) ) {
		?>
		<div class="notice notice-success is-dismissible">
			<p><strong>J&B Coffee Theme Activated!</strong> To get started, please follow the instructions in the <a href="<?php echo get_template_directory_uri(); ?>/README.md" target="_blank">README.md</a> file. Don't forget to create your pages and assign the correct templates!</p>
		</div>
		<?php
	}
}
add_action( 'admin_notices', 'jnbcoffee_admin_notice' );

/**
 * Helper: Page Hero
 */
function jnbcoffee_page_hero($tag, $title, $subtitle, $image_name = 'hero.png') {
	$bg_image = get_template_directory_uri() . '/images/' . $image_name;
	if ( has_post_thumbnail() ) {
		$bg_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
	}
	?>
	<section class="relative pt-32 pb-20 md:pt-48 md:pb-32 bg-primary text-white overflow-hidden">
		<div class="absolute inset-0 z-0 opacity-40">
			<img src="<?php echo esc_url($bg_image); ?>" class="w-full h-full object-cover">
		</div>
		<div class="container mx-auto px-5 md:px-8 relative z-10 text-center">
			<p class="text-accent text-sm font-bold tracking-[0.2em] uppercase mb-4"><?php echo esc_html($tag); ?></p>
			<h1 class="text-4xl md:text-6xl font-bold mb-6"><?php echo esc_html($title); ?></h1>
			<p class="text-lg md:text-xl text-white/70 max-w-2xl mx-auto leading-relaxed">
				<?php echo esc_html($subtitle); ?>
			</p>
		</div>
	</section>
	<?php
}
