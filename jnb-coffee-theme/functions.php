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
	add_editor_style( 'style-editor.css' );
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
		'home'     => array(
			'title' => 'Home', 
			'template' => 'front-page.php',
			'content' => 'Kathmandu\'s neighborhood coffee house blending Nepali warmth with specialty coffee culture since 2019.'
		),
		'story'    => array(
			'title' => 'Our Story', 
			'template' => 'page-story.php',
			'content' => 'J&B Coffee started as a conversation between two friends who couldn\'t find their perfect cup in Kathmandu. Jaya and Bikash had spent years abroad, tasting specialty coffee from Tokyo to London, and came home with one mission: bring that world-class experience home.' . "\n\n" . 'But they didn\'t just replicate something foreign — they fused it with Nepal\'s own rich tea traditions, local art, and the warmth of Nepali hospitality. The result? Something that feels like nowhere else in the world.'
		),
		'menu'     => array(
			'title' => 'Menu', 
			'template' => 'page-menu.php',
			'content' => 'Specialty coffee, decadent cakes, and wholesome food — all crafted from scratch.'
		),
		'ambiance' => array(
			'title' => 'Ambiance', 
			'template' => 'page-ambiance.php',
			'content' => 'Every inch of J&B Coffee was designed intentionally. The Nepali murals aren\'t decoration — they\'re a statement. The warm pendant lights aren\'t just lighting — they set a mood. The handwoven cushions aren\'t just comfortable — they tell you to stay a while.' . "\n\n" . 'This is a place where time moves differently. Come in for 20 minutes, leave three hours later. That\'s the J&B effect.'
		),
		'events'   => array(
			'title' => 'Events', 
			'template' => 'page-events.php',
			'content' => 'Looking for the perfect backdrop for a birthday, anniversary, team breakfast, or intimate gathering? J&B Coffee\'s warm, artsy space is yours. We handle the coffee, cakes, and ambiance — you focus on the memories.'
		),
		'contact'  => array(
			'title' => 'Contact', 
			'template' => 'page-contact.php',
			'content' => 'Have a question about our menu, interested in booking an event, or just want to say hi? We\'d love to hear from you.'
		),
	);

	$created_ids = array();

	foreach ( $pages as $key => $data ) {
		$existing = get_page_by_path( sanitize_title( $data['title'] ) );
		if ( ! $existing ) {
			$page_id = wp_insert_post( array(
				'post_title'   => $data['title'],
				'post_content' => $data['content'],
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
	set_theme_mod( 'jnbcoffee_address', 'Thamel / New Baneshwor, Kathmandu, Nepal' );
	set_theme_mod( 'jnbcoffee_hours_mon_fri', '7:00 AM – 8:00 PM' );
	set_theme_mod( 'jnbcoffee_hours_sat', '8:00 AM – 9:00 PM' );
	set_theme_mod( 'jnbcoffee_hours_sun', '8:00 AM – 8:00 PM' );
	set_theme_mod( 'jnbcoffee_instagram', 'https://www.instagram.com/jnbcoffee' );
	set_theme_mod( 'jnbcoffee_facebook', 'https://www.facebook.com/jnbcoffee' );
	
	// Default Ambiance Features
	$features = array(
		array('wifi', 'Fast Free WiFi', 'Dedicated high-speed connection — work comfortably for hours without worrying about connectivity.'),
		array('zap', 'Power Outlets', 'Charging points at every table. Plug in, order another latte, and stay as long as you need.'),
		array('paw-print', 'Pet Friendly', 'Your four-legged friends are welcome too. We have water bowls and outdoor seating ready.'),
		array('volume-2', 'Curated Playlist', 'Handpicked music that shifts from morning focus beats to warm evening jazz.'),
		array('armchair', 'Cozy Seating', 'From solo nooks to communal tables — whether you want to work or socialize.'),
		array('sun', 'Natural Light', 'Floor-to-ceiling windows flood the space with golden morning light.'),
	);
	foreach ($features as $i => $f) {
		set_theme_mod( 'jnbcoffee_feature_icon_' . ($i+1), $f[0] );
		set_theme_mod( 'jnbcoffee_feature_title_' . ($i+1), $f[1] );
		set_theme_mod( 'jnbcoffee_feature_desc_' . ($i+1), $f[2] );
	}

	// Default Our Values
	$values = array(
		array('heart', 'Made with Love', 'Every bean is sourced consciously, every cake is baked fresh, and every interaction is genuine.'),
		array('leaf', 'Local First', 'We partner with Nepali coffee farmers, support local artists, and source ingredients from nearby markets.'),
		array('users', 'Community First', 'We\'re more than a cafe; we\'re a gathering spot for creators, dreamers, and neighbors.'),
		array('coffee', 'Quality Coffee', 'We take our brewing seriously, ensuring every cup meets the highest specialty standards.'),
	);
	foreach ($values as $i => $v) {
		set_theme_mod( 'jnbcoffee_value_icon_' . ($i+1), $v[0] );
		set_theme_mod( 'jnbcoffee_value_title_' . ($i+1), $v[1] );
		set_theme_mod( 'jnbcoffee_value_desc_' . ($i+1), $v[2] );
	}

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

	// 6. Create Sample Content (Menu, Spaces, Events, FAQs, Reviews, Timeline)
	
	// Menu Items
	$menu_items_data = array(
		array(
			'title' => 'J&B Signature Latte',
			'desc' => 'House blend espresso with velvety microfoam and a hint of cardamom',
			'price' => 'Rs. 280',
			'badge' => 'Signature',
			'category' => 'Signature Coffee',
			'extra' => 'Our most-loved drink. Cardamom is hand-ground fresh each morning. Oat milk recommended.'
		),
		array(
			'title' => 'Cold Brew Nectar',
			'desc' => '18-hour cold brewed, naturally sweet with a smooth finish',
			'price' => 'Rs. 320',
			'badge' => 'Bestseller',
			'category' => 'Cold Drinks',
			'extra' => 'Steeped for 18 hours in filtered cold water. Served over large ice cubes. Dairy-free.'
		),
		array(
			'title' => 'Belgian Chocolate Tart',
			'desc' => 'Dark chocolate ganache on a buttery almond crust',
			'price' => 'Rs. 380',
			'badge' => 'Bestseller',
			'category' => 'Cakes & Pastries',
			'extra' => '70% Belgian dark chocolate ganache. Contains: gluten, dairy, tree nuts (almonds).'
		),
		array(
			'title' => 'Avocado Toast',
			'desc' => 'Sourdough topped with smashed avocado, cherry tomatoes, and feta',
			'price' => 'Rs. 420',
			'badge' => 'Popular',
			'category' => 'Food & Bites',
			'extra' => 'Vegan without feta. Sourdough baked in-house. Add a poached egg for +Rs. 60.'
		),
	);

	foreach ($menu_items_data as $item) {
		$existing = get_page_by_path(sanitize_title($item['title']), OBJECT, 'menu_item');
		if (!$existing) {
			$post_id = wp_insert_post(array(
				'post_title' => $item['title'],
				'post_content' => $item['desc'],
				'post_status' => 'publish',
				'post_type' => 'menu_item',
			));
			update_post_meta($post_id, '_menu_item_price', $item['price']);
			update_post_meta($post_id, '_menu_item_badge', $item['badge']);
			update_post_meta($post_id, '_menu_item_extra', $item['extra']);
			wp_set_object_terms($post_id, $item['category'], 'menu_category');
		}
	}

	// Spaces
	$spaces_data = array(
		array(
			'title' => 'The Main Hall',
			'desc' => 'Our heart — open, airy, buzzing with the right kind of energy. The murals line every wall, baristas work their craft at the open counter, and the smell of freshly ground coffee fills the room.',
			'capacity' => 'Up to 45 guests'
		),
		array(
			'title' => 'The Corner Nook',
			'desc' => 'Tucked behind the main hall, this intimate alcove has just four tables. It\'s where writers finish chapters, creatives sketch ideas, and people have conversations that last for hours.',
			'capacity' => 'Up to 12 guests'
		),
		array(
			'title' => 'The Private Room',
			'desc' => 'A fully enclosed space perfect for team meetings, private celebrations, or intimate dinners. Book it as a whole for your group. A/V setup available on request.',
			'capacity' => 'Up to 20 guests'
		),
	);

	foreach ($spaces_data as $space) {
		$existing = get_page_by_path(sanitize_title($space['title']), OBJECT, 'coffee_space');
		if (!$existing) {
			$post_id = wp_insert_post(array(
				'post_title' => $space['title'],
				'post_content' => $space['desc'],
				'post_status' => 'publish',
				'post_type' => 'coffee_space',
			));
			update_post_meta($post_id, '_space_capacity', $space['capacity']);
		}
	}

	// Event Types
	$event_types_data = array(
		array(
			'title' => 'Birthday Celebrations',
			'desc' => 'Make someone\'s day truly special. We\'ll set up the space, sort the cake, and make sure the coffee is flowing. You just show up and celebrate.',
			'capacity' => 'Up to 35 guests',
			'icon' => 'party-popper',
			'includes' => "Private setup\nCustom cake coordination\nDedicated service team\nDecorations available"
		),
		array(
			'title' => 'Anniversaries & Date Nights',
			'desc' => 'An intimate, candlelit setting for two (or more). Let us curate a special menu pairing and set the mood for a memorable evening.',
			'capacity' => '2–10 guests',
			'icon' => 'heart',
			'includes' => "Reserved seating\nSet menu available\nChampagne on arrival\nFloral arrangement"
		),
		array(
			'title' => 'Corporate Brunches',
			'desc' => 'Start your workday the right way — a great team brunch with great coffee. We handle the logistics, you handle the conversation.',
			'capacity' => '10–45 guests',
			'icon' => 'briefcase',
			'includes' => "A/V setup available\nCustom menu planning\nBatch brewing available\nInvoice & receipts"
		),
	);

	foreach ($event_types_data as $et) {
		$existing = get_page_by_path(sanitize_title($et['title']), OBJECT, 'event_type');
		if (!$existing) {
			$post_id = wp_insert_post(array(
				'post_title' => $et['title'],
				'post_content' => $et['desc'],
				'post_status' => 'publish',
				'post_type' => 'event_type',
			));
			update_post_meta($post_id, '_event_type_icon', $et['icon']);
			update_post_meta($post_id, '_event_type_capacity', $et['capacity']);
			update_post_meta($post_id, '_event_type_includes', $et['includes']);
		}
	}

	// Packages
	$packages_data = array(
		array(
			'title' => 'Coffee & Cake',
			'price' => 'Rs. 1,500 / person',
			'min' => 'Minimum 10 guests',
			'badge' => '',
			'features' => "2 hours venue use\nUnlimited coffee & tea\nCake slice per person\nStandard setup"
		),
		array(
			'title' => 'Full Celebration',
			'price' => 'Rs. 2,800 / person',
			'min' => 'Minimum 10 guests',
			'badge' => 'Most Popular',
			'features' => "3 hours venue use\nFull brunch / lunch menu\nSpecialty coffee bar\nCustom cake coordination\nDecorations & florals\nDedicated event host"
		),
		array(
			'title' => 'Private Dining',
			'price' => 'Custom Quote',
			'min' => 'Up to 20 guests',
			'badge' => '',
			'features' => "4 hours exclusive use\nMulti-course curated menu\nPremium drinks package\nFull custom decor\nPhotography setup\nWhite-glove service"
		),
	);

	foreach ($packages_data as $pkg) {
		$existing = get_page_by_path(sanitize_title($pkg['title']), OBJECT, 'event_package');
		if (!$existing) {
			$post_id = wp_insert_post(array(
				'post_title' => $pkg['title'],
				'post_content' => 'Special event package for ' . $pkg['title'],
				'post_status' => 'publish',
				'post_type' => 'event_package',
			));
			update_post_meta($post_id, '_package_price', $pkg['price']);
			update_post_meta($post_id, '_package_min', $pkg['min']);
			update_post_meta($post_id, '_package_badge', $pkg['badge']);
			update_post_meta($post_id, '_package_features', $pkg['features']);
		}
	}

	// FAQs
	$faqs_data = array(
		array('How far in advance should I book?', 'We recommend booking at least 7 days in advance for smaller gatherings and 2–3 weeks for larger events. Peak dates (weekends and holidays) fill up quickly.'),
		array('Can I bring my own cake?', 'You\'re welcome to bring your own cake — there\'s no corkage fee. We can also coordinate a custom cake through our partner bakery if you\'d like us to handle it.'),
		array('Do you accommodate dietary restrictions?', 'Absolutely. We offer vegetarian, vegan, and gluten-free options across our menu. Just let us know in advance and we\'ll ensure everyone is catered for.'),
	);

	foreach ($faqs_data as $faq) {
		$existing = get_page_by_path(sanitize_title($faq[0]), OBJECT, 'faq');
		if (!$existing) {
			wp_insert_post(array(
				'post_title' => $faq[0],
				'post_content' => $faq[1],
				'post_status' => 'publish',
				'post_type' => 'faq',
			));
		}
	}

	// Reviews
	$reviews_data = array(
		array('The vibe here is incredible. The murals, the cozy seats, and honestly the best latte art I\'ve seen in the valley. J&B is my daily ritual now.', 'Priya S.', 5),
		array('Hosted my sister\'s birthday here and the team was so accommodating. The mango cheesecake alone is worth the trip. Magical atmosphere!', 'Rahul P.', 5),
		array('Love the energy! It\'s playful but you can tell they take their coffee seriously. The signature latte is life-changing. Can\'t stop coming back.', 'Jessica T.', 5),
	);

	foreach ($reviews_data as $rev) {
		$existing = get_page_by_path(sanitize_title(substr($rev[0], 0, 20)), OBJECT, 'review');
		if (!$existing) {
			$post_id = wp_insert_post(array(
				'post_title' => 'Review by ' . $rev[1],
				'post_content' => $rev[0],
				'post_status' => 'publish',
				'post_type' => 'review',
			));
			update_post_meta($post_id, '_review_author', $rev[1]);
			update_post_meta($post_id, '_review_rating', $rev[2]);
		}
	}

	// Timeline
	$timeline_data = array(
		array('2019', 'The Beginning', 'Two friends, Jaya and Bikash, turned a shared obsession with great coffee into a tiny 12-seat cafe in Thamel. Word spread faster than they could brew.'),
		array('2020', 'Roots & Murals', 'Local artists transformed the walls into a celebration of Nepali culture. The murals became iconic — a reason people walked in even before trying the coffee.'),
		array('2024', 'Today', 'With 10,000+ happy guests and counting, J&B Coffee is still growing — but it still feels like the neighborhood\'s best-kept secret.'),
	);

	foreach ($timeline_data as $tl) {
		$existing = get_page_by_path(sanitize_title($tl[1]), OBJECT, 'timeline_event');
		if (!$existing) {
			$post_id = wp_insert_post(array(
				'post_title' => $tl[1],
				'post_content' => $tl[2],
				'post_status' => 'publish',
				'post_type' => 'timeline_event',
			));
			update_post_meta($post_id, '_timeline_year', $tl[0]);
		}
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
<section class="wp-block-group relative h-screen flex items-center justify-center overflow-hidden bg-zinc-900">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"absolute inset-0 z-0 w-full h-full object-cover opacity-60"} -->
<figure class="wp-block-image size-full absolute inset-0 z-0 w-full h-full object-cover opacity-60"><img src="' . get_template_directory_uri() . '/images/hero.png" alt=""/></figure>
<!-- /wp:image -->
<div class="absolute inset-0 bg-gradient-to-b from-black/60 via-transparent to-black/70"></div>
<div class="relative z-10 container mx-auto px-5 text-center text-white">
<!-- wp:paragraph {"textAlign":"center","className":"text-white/70 text-sm md:text-base font-bold tracking-[0.25em] uppercase mb-5"} -->
<p class="has-text-align-center text-white/70 text-sm md:text-base font-bold tracking-[0.25em] uppercase mb-5">Welcome to J&B Coffee</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"textAlign":"center","level":1,"className":"text-5xl sm:text-6xl md:text-8xl font-bold leading-[1.05] mb-6 drop-shadow-lg"} -->
<h1 class="wp-block-heading has-text-align-center text-5xl sm:text-6xl md:text-8xl font-bold leading-[1.05] mb-6 drop-shadow-lg">Bold Flavors.<br>Warm Connections.</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"textAlign":"center","className":"text-lg md:text-xl text-white/85 mb-10 max-w-xl mx-auto leading-relaxed font-light"} -->
<p class="has-text-align-center text-lg md:text-xl text-white/85 mb-10 max-w-xl mx-auto leading-relaxed font-light">Kathmandu\'s neighborhood coffee house blending Nepali warmth with specialty coffee culture since 2019.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"bg-primary hover:bg-primary/85 text-white rounded-full text-base px-9 h-14 shadow-xl hover:shadow-2xl transition-all hover:-translate-y-1 font-semibold flex items-center justify-center"} -->
<div class="wp-block-button bg-primary hover:bg-primary/85 text-white rounded-full text-base px-9 h-14 shadow-xl hover:shadow-2xl transition-all hover:-translate-y-1 font-semibold flex items-center justify-center"><a class="wp-block-button__link wp-element-button">Explore Menu</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
</section>
<!-- /wp:group -->',
	) );

	// 2. Stats Section Pattern
	register_block_pattern( 'jnbcoffee/stats', array(
		'title'       => __( 'J&B Stats Strip', 'jnbcoffee' ),
		'categories'  => array( 'jnbcoffee' ),
		'content'     => '<!-- wp:group {"tagName":"section","className":"bg-primary py-10","layout":{"type":"constrained"}} -->
<section class="wp-block-group bg-primary py-10"><!-- wp:columns {"className":"container mx-auto px-5 grid grid-cols-2 md:grid-cols-4 gap-6 text-center text-white"} -->
<div class="wp-block-columns container mx-auto px-5 grid grid-cols-2 md:grid-cols-4 gap-6 text-center text-white"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"text-4xl md:text-5xl font-bold text-white mb-1"} --><p class="text-4xl md:text-5xl font-bold text-white mb-1">5+</p><!-- /wp:paragraph --><!-- wp:paragraph {"className":"text-sm font-medium tracking-wider uppercase text-white/70"} --><p class="text-sm font-medium tracking-wider uppercase text-white/70">Years Brewing</p><!-- /wp:paragraph --></div>
<!-- /wp:column --><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"text-4xl md:text-5xl font-bold text-white mb-1"} --><p class="text-4xl md:text-5xl font-bold text-white mb-1">40+</p><!-- /wp:paragraph --><!-- wp:paragraph {"className":"text-sm font-medium tracking-wider uppercase text-white/70"} --><p class="text-sm font-medium tracking-wider uppercase text-white/70">Menu Items</p><!-- /wp:paragraph --></div>
<!-- /wp:column --><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"text-4xl md:text-5xl font-bold text-white mb-1"} --><p class="text-4xl md:text-5xl font-bold text-white mb-1">10K+</p><!-- /wp:paragraph --><!-- wp:paragraph {"className":"text-sm font-medium tracking-wider uppercase text-white/70"} --><p class="text-sm font-medium tracking-wider uppercase text-white/70">Happy Guests</p><!-- /wp:paragraph --></div>
<!-- /wp:column --><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"text-4xl md:text-5xl font-bold text-white mb-1"} --><p class="text-4xl md:text-5xl font-bold text-white mb-1">100%</p><!-- /wp:paragraph --><!-- wp:paragraph {"className":"text-sm font-medium tracking-wider uppercase text-white/70"} --><p class="text-sm font-medium tracking-wider uppercase text-white/70">Local Love</p><!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->',
	) );
	// 3. Menu Highlight Pattern
	register_block_pattern( 'jnbcoffee/menu-highlight', array(
		'title'       => __( 'J&B Menu Highlight', 'jnbcoffee' ),
		'categories'  => array( 'jnbcoffee' ),
		'content'     => '<!-- wp:group {"tagName":"section","className":"py-20 md:py-32 bg-background","layout":{"type":"constrained"}} -->
<section class="wp-block-group py-20 md:py-32 bg-background"><!-- wp:group {"className":"container mx-auto px-5 md:px-8","layout":{"type":"constrained"}} -->
<div class="wp-block-group container mx-auto px-5 md:px-8"><!-- wp:group {"className":"text-center mb-16","layout":{"type":"constrained"}} -->
<div class="wp-block-group text-center mb-16"><!-- wp:paragraph {"className":"text-primary text-sm font-bold tracking-[0.2em] uppercase mb-3"} --><p class="text-primary text-sm font-bold tracking-[0.2em] uppercase mb-3">A Taste of What\'s Inside</p><!-- /wp:paragraph --><!-- wp:heading {"textAlign":"center","className":"text-3xl md:text-5xl font-bold text-foreground mb-6"} --><h2 class="wp-block-heading has-text-align-center text-3xl md:text-5xl font-bold text-foreground mb-6">Crafted with care</h2><!-- /wp:heading --><!-- wp:group {"className":"w-20 h-1.5 bg-primary mx-auto rounded-full","layout":{"type":"constrained"}} --><div class="wp-block-group w-20 h-1.5 bg-primary mx-auto rounded-full"></div><!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:paragraph {"textAlign":"center"} --><p class="has-text-align-center">Menu items will appear here automatically when you add them in the Menu section.</p><!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->',
	) );

	// 4. Reviews Section Pattern
	register_block_pattern( 'jnbcoffee/reviews', array(
		'title'       => __( 'J&B Reviews', 'jnbcoffee' ),
		'categories'  => array( 'jnbcoffee' ),
		'content'     => '<!-- wp:group {"tagName":"section","className":"py-20 md:py-32 bg-muted/30","layout":{"type":"constrained"}} -->
<section class="wp-block-group py-20 md:py-32 bg-muted/30"><!-- wp:group {"className":"container mx-auto px-5 md:px-8","layout":{"type":"constrained"}} -->
<div class="wp-block-group container mx-auto px-5 md:px-8"><!-- wp:columns {"className":"grid lg:grid-cols-3 gap-16 items-center"} -->
<div class="wp-block-columns grid lg:grid-cols-3 gap-16 items-center"><!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:paragraph {"className":"text-primary text-sm font-bold tracking-[0.2em] uppercase mb-3"} --><p class="text-primary text-sm font-bold tracking-[0.2em] uppercase mb-3">Community Love</p><!-- /wp:paragraph --><!-- wp:heading {"className":"text-3xl md:text-4xl font-bold text-foreground mb-6"} --><h2 class="wp-block-heading text-3xl md:text-4xl font-bold text-foreground mb-6">What our guests are saying</h2><!-- /wp:heading --><!-- wp:paragraph {"className":"text-muted-foreground mb-8 leading-relaxed"} --><p class="text-muted-foreground mb-8 leading-relaxed">We\'re proud to be Kathmandu\'s favorite corner. Here\'s why people keep coming back.</p><!-- /wp:paragraph --></div>
<!-- /wp:column --><!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:paragraph --> <p>Reviews will appear here automatically.</p> <!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->',
	) );

	// 5. Features Grid Pattern
	register_block_pattern( 'jnbcoffee/features', array(
		'title'       => __( 'J&B Features Grid', 'jnbcoffee' ),
		'categories'  => array( 'jnbcoffee' ),
		'content'     => '<!-- wp:group {"tagName":"section","className":"py-20 md:py-28 bg-muted/40","layout":{"type":"constrained"}} -->
<section class="wp-block-group py-20 md:py-28 bg-muted/40"><!-- wp:group {"className":"container mx-auto px-5 md:px-8","layout":{"type":"constrained"}} -->
<div class="wp-block-group container mx-auto px-5 md:px-8"><!-- wp:group {"className":"text-center mb-14","layout":{"type":"constrained"}} -->
<div class="wp-block-group text-center mb-14"><!-- wp:paragraph {"className":"text-accent text-sm font-bold tracking-[0.2em] uppercase mb-3"} --><p class="text-accent text-sm font-bold tracking-[0.2em] uppercase mb-3">Built For You</p><!-- /wp:paragraph --><!-- wp:heading {"className":"text-3xl md:text-4xl font-bold text-primary"} --><h2 class="wp-block-heading text-3xl md:text-4xl font-bold text-primary">Every detail, considered.</h2><!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:paragraph {"textAlign":"center"} --><p class="has-text-align-center">Features set in the Customizer will appear here.</p><!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->',
	) );

	// 6. Values Grid Pattern
	register_block_pattern( 'jnbcoffee/values', array(
		'title'       => __( 'J&B Values Grid', 'jnbcoffee' ),
		'categories'  => array( 'jnbcoffee' ),
		'content'     => '<!-- wp:group {"tagName":"section","className":"py-20 md:py-28","layout":{"type":"constrained"}} -->
<section class="wp-block-group py-20 md:py-28"><!-- wp:group {"className":"container mx-auto px-5 md:px-8","layout":{"type":"constrained"}} -->
<div class="wp-block-group container mx-auto px-5 md:px-8"><!-- wp:group {"className":"text-center mb-16","layout":{"type":"constrained"}} -->
<div class="wp-block-group text-center mb-16"><!-- wp:paragraph {"className":"text-primary text-sm font-bold tracking-[0.2em] uppercase mb-3"} --><p class="text-primary text-sm font-bold tracking-[0.2em] uppercase mb-3">What We Stand For</p><!-- /wp:paragraph --><!-- wp:heading {"className":"text-3xl md:text-4xl font-bold text-foreground"} --><h2 class="wp-block-heading text-3xl md:text-4xl font-bold text-foreground">Our values</h2><!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:paragraph {"textAlign":"center"} --><p class="has-text-align-center">Values set in the Customizer will appear here.</p><!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->',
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
	wp_enqueue_style( 'jnbcoffee-style', get_stylesheet_uri(), array(), '1.0.2' );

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
							DEFAULT: '#240202',
							foreground: '#ffffff'
						},
						secondary: {
							DEFAULT: '#8B4343',
							foreground: '#ffffff'
						},
						accent: {
							DEFAULT: '#8B4343',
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
 * Run auto-setup on theme activation
 */
add_action( 'after_switch_theme', 'jnbcoffee_auto_setup' );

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
		'template' => array(
			array( 'core/paragraph', array( 'placeholder' => 'Enter item description...' ) ),
		),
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

	// Event Packages
	register_post_type( 'event_package', array(
		'labels' => array(
			'name' => __( 'Packages', 'jnbcoffee' ),
			'singular_name' => __( 'Package', 'jnbcoffee' ),
		),
		'public' => true,
		'menu_icon' => 'dashicons-cart',
		'supports' => array( 'title', 'editor' ),
		'show_in_rest' => true,
		'template' => array(
			array( 'core/paragraph', array( 'placeholder' => 'Enter package description...' ) ),
			array( 'core/list', array( 'placeholder' => 'Add package features...' ) ),
		),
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
	// Enable Selective Refresh
	$wp_customize->get_setting( 'blogname' )->transport = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport = 'postMessage';
	
	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial( 'blogname', array(
			'selector' => '.site-title',
			'render_callback' => function() { return get_bloginfo( 'name' ); },
		) );
	}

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
		$wp_customize->add_setting( 'jnbcoffee_' . $id, array( 
			'default' => '',
			'transport' => 'postMessage',
			'sanitize_callback' => 'sanitize_text_field',
		) );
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
		$wp_customize->add_setting( 'jnbcoffee_hours_' . $id, array( 
			'default' => '',
			'transport' => 'postMessage',
			'sanitize_callback' => 'sanitize_text_field',
		) );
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
		$wp_customize->add_setting( 'jnbcoffee_stat_number_' . $i, array( 
			'default' => '',
			'transport' => 'postMessage',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'jnbcoffee_stat_number_' . $i, array(
			'label' => "Stat $i Number (e.g. 5+)",
			'section' => 'jnbcoffee_stats',
			'type' => 'text',
		) );
		$wp_customize->add_setting( 'jnbcoffee_stat_label_' . $i, array( 
			'default' => '',
			'transport' => 'postMessage',
			'sanitize_callback' => 'sanitize_text_field',
		) );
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
		$wp_customize->add_setting( 'jnbcoffee_gallery_img_' . $i, array(
			'transport' => 'refresh', // Images usually need refresh or complex JS
			'sanitize_callback' => 'esc_url_raw',
		) );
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
		$wp_customize->add_setting( 'jnbcoffee_page_' . $id, array( 
			'default' => '',
			'transport' => 'refresh',
		) );
		$wp_customize->add_control( 'jnbcoffee_page_' . $id, array(
			'label' => $label,
			'section' => 'jnbcoffee_routing',
			'type' => 'dropdown-pages',
		) );
	}

	// Ambiance Features
	$wp_customize->add_section( 'jnbcoffee_features', array(
		'title' => __( 'Ambiance Features', 'jnbcoffee' ),
		'priority' => 35,
	) );

	for ( $i = 1; $i <= 6; $i++ ) {
		$wp_customize->add_setting( 'jnbcoffee_feature_icon_' . $i, array( 
			'default' => '',
			'transport' => 'postMessage',
		) );
		$wp_customize->add_control( 'jnbcoffee_feature_icon_' . $i, array(
			'label' => "Feature $i Icon (Lucide name)",
			'section' => 'jnbcoffee_features',
			'type' => 'text',
		) );
		$wp_customize->add_setting( 'jnbcoffee_feature_title_' . $i, array( 
			'default' => '',
			'transport' => 'postMessage',
		) );
		$wp_customize->add_control( 'jnbcoffee_feature_title_' . $i, array(
			'label' => "Feature $i Title",
			'section' => 'jnbcoffee_features',
			'type' => 'text',
		) );
		$wp_customize->add_setting( 'jnbcoffee_feature_desc_' . $i, array( 
			'default' => '',
			'transport' => 'postMessage',
		) );
		$wp_customize->add_control( 'jnbcoffee_feature_desc_' . $i, array(
			'label' => "Feature $i Description",
			'section' => 'jnbcoffee_features',
			'type' => 'textarea',
		) );
	}

	// Our Values
	$wp_customize->add_section( 'jnbcoffee_values', array(
		'title' => __( 'Our Values', 'jnbcoffee' ),
		'priority' => 36,
	) );

	for ( $i = 1; $i <= 4; $i++ ) {
		$wp_customize->add_setting( 'jnbcoffee_value_icon_' . $i, array( 
			'default' => '',
			'transport' => 'postMessage',
		) );
		$wp_customize->add_control( 'jnbcoffee_value_icon_' . $i, array(
			'label' => "Value $i Icon (Lucide name)",
			'section' => 'jnbcoffee_values',
			'type' => 'text',
		) );
		$wp_customize->add_setting( 'jnbcoffee_value_title_' . $i, array( 
			'default' => '',
			'transport' => 'postMessage',
		) );
		$wp_customize->add_control( 'jnbcoffee_value_title_' . $i, array(
			'label' => "Value $i Title",
			'section' => 'jnbcoffee_values',
			'type' => 'text',
		) );
		$wp_customize->add_setting( 'jnbcoffee_value_desc_' . $i, array( 
			'default' => '',
			'transport' => 'postMessage',
		) );
		$wp_customize->add_control( 'jnbcoffee_value_desc_' . $i, array(
			'label' => "Value $i Description",
			'section' => 'jnbcoffee_values',
			'type' => 'textarea',
		) );
	}

	// Hero Customization
	$wp_customize->add_section( 'jnbcoffee_hero', array(
		'title' => __( 'Hero Section', 'jnbcoffee' ),
		'priority' => 29,
	) );

	$wp_customize->add_setting( 'jnbcoffee_hero_tag', array( 'default' => 'Welcome to J&B Coffee', 'transport' => 'postMessage' ) );
	$wp_customize->add_control( 'jnbcoffee_hero_tag', array( 'label' => 'Hero Tagline', 'section' => 'jnbcoffee_hero', 'type' => 'text' ) );

	$wp_customize->add_setting( 'jnbcoffee_hero_title', array( 'default' => 'Bold Flavors. Warm Connections.', 'transport' => 'postMessage' ) );
	$wp_customize->add_control( 'jnbcoffee_hero_title', array( 'label' => 'Hero Title', 'section' => 'jnbcoffee_hero', 'type' => 'textarea' ) );

	$wp_customize->add_setting( 'jnbcoffee_hero_desc', array( 'default' => 'Kathmandu\'s neighborhood coffee house blending Nepali warmth with specialty coffee culture since 2019.', 'transport' => 'postMessage' ) );
	$wp_customize->add_control( 'jnbcoffee_hero_desc', array( 'label' => 'Hero Description', 'section' => 'jnbcoffee_hero', 'type' => 'textarea' ) );

	$wp_customize->add_setting( 'jnbcoffee_hero_img', array( 'transport' => 'refresh', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'jnbcoffee_hero_img', array(
		'label' => 'Hero Background Image',
		'section' => 'jnbcoffee_hero',
	) ) );

	// Footer CTA
	$wp_customize->add_section( 'jnbcoffee_footer', array(
		'title' => __( 'Footer Settings', 'jnbcoffee' ),
		'priority' => 37,
	) );

	$wp_customize->add_setting( 'jnbcoffee_footer_cta_title', array( 'default' => 'Ready for your next favorite cup?', 'transport' => 'postMessage' ) );
	$wp_customize->add_control( 'jnbcoffee_footer_cta_title', array( 'label' => 'Footer CTA Title', 'section' => 'jnbcoffee_footer', 'type' => 'text' ) );

	$wp_customize->add_setting( 'jnbcoffee_footer_cta_desc', array( 'default' => 'Walk in any time or book ahead for your gathering.', 'transport' => 'postMessage' ) );
	$wp_customize->add_control( 'jnbcoffee_footer_cta_desc', array( 'label' => 'Footer CTA Description', 'section' => 'jnbcoffee_footer', 'type' => 'text' ) );
}
add_action( 'customize_register', 'jnbcoffee_customize_register' );

/**
 * Customizer Preview JS
 */
function jnbcoffee_customize_preview_js() {
	wp_enqueue_script( 'jnbcoffee-customizer', get_parent_theme_file_uri( 'js/customizer.js' ), array( 'customize-preview', 'jquery' ), '1.0.0', true );
}
add_action( 'customize_preview_init', 'jnbcoffee_customize_preview_js' );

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
	$bg_image = get_parent_theme_file_uri( 'images/' . $image_name );
	if ( has_post_thumbnail() ) {
		$bg_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
	}
	?>
	<section class="relative pt-32 pb-20 md:pt-48 md:pb-32 bg-primary text-white overflow-hidden">
		<div class="absolute inset-0 z-0 opacity-40">
			<img src="<?php echo esc_url($bg_image); ?>" alt="" class="w-full h-full object-cover" style="image-rendering: -webkit-optimize-contrast;">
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
