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

	register_nav_menus( array(
		'primary' => esc_html__( 'Primary Menu', 'jnbcoffee' ),
		'footer'  => esc_html__( 'Footer Menu', 'jnbcoffee' ),
	) );
}
add_action( 'after_setup_theme', 'jnbcoffee_setup' );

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
	wp_enqueue_style( 'jnbcoffee-style', get_stylesheet_uri(), array(), '1.0.0' );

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
							DEFAULT: '#A25656', // hsl(0 31% 49%)
							foreground: '#ffffff'
						},
						secondary: {
							DEFAULT: '#971F9E', // hsl(297 67% 37%)
							foreground: '#ffffff'
						},
						accent: {
							DEFAULT: '#240202', // hsl(0 90% 7%)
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
		'supports' => array( 'title', 'thumbnail', 'editor' ),
		'show_in_rest' => true,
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
		'show_in_rest' => true,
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
