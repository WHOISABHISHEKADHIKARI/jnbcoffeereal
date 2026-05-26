<?php
/**
 * Admin UI Cleanup - Remove Technical WordPress Experience
 * Replaces technical elements with guided, form-based interfaces
 *
 * @package jnbcoffee
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---- Remove Technical WordPress Menus ---- */
add_action( 'admin_menu', 'jnbcoffee_remove_technical_menus', 999 );
function jnbcoffee_remove_technical_menus() {
	// Remove technical menus for non-admin users
	if ( ! current_user_can( 'manage_options' ) ) {
		remove_menu_page( 'tools.php' );
		remove_menu_page( 'options-general.php' );
		remove_menu_page( 'edit.php?post_type=page' );
	}
	
	// Always remove these for all users
	remove_menu_page( 'edit-comments.php' );
	
	// Remove Appearance submenus except those we need
	remove_submenu_page( 'themes.php', 'themes.php' );
	remove_submenu_page( 'themes.php', 'customize.php?return=%2Fwp-admin%2F' );
	
	// Remove Settings submenus except those we need
	remove_submenu_page( 'options-general.php', 'options-writing.php' );
	remove_submenu_page( 'options-general.php', 'options-reading.php' );
	remove_submenu_page( 'options-general.php', 'options-discussion.php' );
	remove_submenu_page( 'options-general.php', 'options-media.php' );
	remove_submenu_page( 'options-general.php', 'options-permalink.php' );
}

/* ---- Remove Block Editor for Custom Post Types ---- */
add_filter( 'use_block_editor_for_post_type', 'jnbcoffee_disable_block_editor', 10, 2 );
function jnbcoffee_disable_block_editor( $use_block_editor, $post_type ) {
	$disabled_types = array( 'menu_item', 'review', 'faq', 'team_member', 'franchise', 'course', 'certificate' );
	return in_array( $post_type, $disabled_types, true ) ? false : $use_block_editor;
}

/* ---- Remove Classic Editor for Custom Post Types ---- */
add_filter( 'use_block_editor_for_post', 'jnbcoffee_disable_block_editor_post', 10, 2 );
function jnbcoffee_disable_block_editor_post( $use_block_editor, $post ) {
	$disabled_types = array( 'menu_item', 'review', 'faq', 'team_member', 'franchise', 'course', 'certificate' );
	return in_array( $post->post_type, $disabled_types, true ) ? false : $use_block_editor;
}

/* ---- Remove TinyMCE Editor ---- */
add_action( 'admin_init', 'jnbcoffee_remove_tinymce' );
function jnbcoffee_remove_tinymce() {
	$disabled_types = array( 'menu_item', 'review', 'faq', 'team_member', 'franchise', 'course', 'certificate' );
	foreach ( $disabled_types as $type ) {
		add_filter( 'user_can_richedit', function( $can ) use ( $type ) {
			$screen = get_current_screen();
			if ( $screen && $screen->post_type === $type ) {
				return false;
			}
			return $can;
		}, 10, 1 );
	}
}

/* ---- Remove Screen Options Tab ---- */
add_filter( 'screen_options_show_screen', 'jnbcoffee_remove_screen_options' );
function jnbcoffee_remove_screen_options( $show ) {
	$screen = get_current_screen();
	if ( $screen ) {
		$disabled_screens = array( 
			'edit-menu_item',
			'edit-review',
			'edit-faq',
			'edit-team_member',
			'edit-franchise',
			'edit-course',
			'edit-certificate',
			'jnbcoffee-certs',
			'jnbcoffee-design'
		);
		if ( in_array( $screen->id, $disabled_screens, true ) ) {
			return false;
		}
	}
	return $show;
}

/* ---- Remove Help Tab ---- */
add_action( 'admin_head', 'jnbcoffee_remove_help_tab' );
function jnbcoffee_remove_help_tab() {
	$screen = get_current_screen();
	if ( $screen ) {
		$disabled_screens = array( 
			'edit-menu_item',
			'edit-review',
			'edit-faq',
			'edit-team_member',
			'edit-franchise',
			'edit-course',
			'edit-certificate',
			'jnbcoffee-certs',
			'jnbcoffee-design'
		);
		if ( in_array( $screen->id, $disabled_screens, true ) ) {
			$screen->remove_help_tabs();
		}
	}
}

/* ---- Remove Admin Bar Items for Non-Admins ---- */
add_action( 'admin_bar_menu', 'jnbcoffee_clean_admin_bar', 999 );
function jnbcoffee_clean_admin_bar( $wp_admin_bar ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		$wp_admin_bar->remove_node( 'wp-logo' );
		$wp_admin_bar->remove_node( 'comments' );
		$wp_admin_bar->remove_node( 'new-content' );
	}
}

/* ---- Remove Dashboard Widgets ---- */
add_action( 'wp_dashboard_setup', 'jnbcoffee_remove_dashboard_widgets' );
function jnbcoffee_remove_dashboard_widgets() {
	remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );
	remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );
	remove_meta_box( 'dashboard_right_now', 'dashboard', 'normal' );
	
	// Add custom welcome widget
	wp_add_dashboard_widget(
		'jnbcoffee_welcome_widget',
		'Welcome to J&B Coffee Admin',
		'jnbcoffee_welcome_widget_content'
	);
}

function jnbcoffee_welcome_widget_content() {
	?>
	<div style="padding: 10px 0;">
		<h3 style="margin-top: 0;">Quick Actions</h3>
		<div style="display: flex; gap: 10px; flex-wrap: wrap;">
			<a href="<?php echo admin_url( 'admin.php?page=jnbcoffee-certs' ); ?>" class="button button-primary">Manage Certificates</a>
			<a href="<?php echo admin_url( 'edit.php?post_type=menu_item' ); ?>" class="button">Manage Menu</a>
			<a href="<?php echo admin_url( 'edit.php?post_type=team_member' ); ?>" class="button">Manage Team</a>
		</div>
		<p style="margin-top: 20px; color: #666;">
			<strong>Tip:</strong> Use the "Design System" under Appearance to customize your site's appearance.
		</p>
	</div>
	<?php
}

/* ---- Simplify Admin Footer ---- */
add_filter( 'admin_footer_text', 'jnbcoffee_admin_footer_text' );
function jnbcoffee_admin_footer_text( $text ) {
	return 'J&B Coffee Admin Panel | <a href="https://jnbcoffee.com.np" target="_blank">Visit Site</a>';
}

/* ---- Remove WordPress Update Nag for Non-Admins ---- */
add_action( 'admin_menu', 'jnbcoffee_remove_update_nag' );
function jnbcoffee_remove_update_nag() {
	if ( ! current_user_can( 'manage_options' ) ) {
		remove_action( 'admin_notices', 'update_nag', 3 );
		remove_action( 'admin_notices', 'maintenance_nag', 10 );
	}
}

/* ---- Hide Plugin Editor and Theme Editor ---- */
add_action( 'admin_init', 'jnbcoffee_hide_editors' );
function jnbcoffee_hide_editors() {
	if ( ! current_user_can( 'manage_options' ) ) {
		if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
			define( 'DISALLOW_FILE_EDIT', true );
		}
		if ( ! defined( 'DISALLOW_FILE_MODS' ) ) {
			define( 'DISALLOW_FILE_MODS', true );
		}
	}
}

/* ---- Remove Yoast SEO Metabox for Custom Post Types ---- */
add_filter( 'wpseo_metabox_prio', 'jnbcoffee_remove_yoast_metabox', 10, 2 );
function jnbcoffee_remove_yoast_metabox( $priority, $post_type ) {
	$disabled_types = array( 'menu_item', 'review', 'faq', 'team_member', 'franchise', 'course', 'certificate' );
	return in_array( $post_type, $disabled_types, true ) ? 'low' : $priority;
}

/* ---- Custom Admin Welcome Screen ---- */
add_action( 'admin_head', 'jnbcoffee_custom_admin_styles' );
function jnbcoffee_custom_admin_styles() {
	?>
	<style>
		/* Hide technical elements */
		#wpadminbar #wp-admin-bar-updates,
		#wpadminbar #wp-admin-bar-site-name-default,
		.update-nag,
		.notice,
		.updated {
			display: none !important;
		}
		
		/* Keep only important notices */
		.notice.notice-success,
		.notice.notice-error,
		.notice.notice-warning {
			display: block !important;
		}
		
		/* Simplify admin interface */
		.wrap h1 {
			font-size: 24px;
			font-weight: 600;
			color: #1d2327;
		}
		
		/* Custom button styles */
		.button-primary {
			background: linear-gradient(135deg, #7a3a3a, #5e2525);
			border-color: #5e2525;
		}
		
		.button-primary:hover {
			background: linear-gradient(135deg, #5e2525, #4a1e1e);
			border-color: #4a1e1e;
		}
		
		/* Card-style admin sections */
		.jnb-admin-card {
			background: #fff;
			border: 1px solid #e0e0e0;
			border-radius: 8px;
			padding: 20px;
			margin-bottom: 20px;
			box-shadow: 0 1px 3px rgba(0,0,0,0.04);
		}
		
		.jnb-admin-card h2 {
			margin-top: 0;
			font-size: 18px;
			color: #7a3a3a;
			border-bottom: 2px solid #7a3a3a;
			padding-bottom: 10px;
		}
		
		/* Form improvements */
		input[type="text"],
		input[type="email"],
		input[type="url"],
		input[type="number"],
		input[type="date"],
		select,
		textarea {
			padding: 10px 12px;
			border: 1.5px solid #d0d0d0;
			border-radius: 6px;
			font-size: 14px;
			transition: border-color 0.2s, box-shadow 0.2s;
		}
		
		input[type="text"]:focus,
		input[type="email"]:focus,
		input[type="url"]:focus,
		input[type="number"]:focus,
		input[type="date"]:focus,
		select:focus,
		textarea:focus {
			border-color: #7a3a3a;
			box-shadow: 0 0 0 2px rgba(122,58,58,0.1);
			outline: none;
		}
		
		/* Helper text */
		.description {
			font-size: 12px;
			color: #666;
			margin-top: 4px;
		}
		
		/* Hide technical meta boxes */
		#slugdiv,
		#authordiv,
		#commentsdiv,
		#trackbacksdiv,
		#revisionsdiv,
		#postcustom {
			display: none;
		}
	</style>
	<?php
}

/* ---- Add Custom Admin Menu Items ---- */
add_action( 'admin_menu', 'jnbcoffee_custom_admin_menu' );
function jnbcoffee_custom_admin_menu() {
	// Add a main "Management" menu item
	add_menu_page(
		'Management',
		'Management',
		'manage_options',
		'jnbcoffee-management',
		'jnbcoffee_management_page',
		'dashicons-admin-generic',
		25
	);
	
	add_submenu_page(
		'jnbcoffee-management',
		'Overview',
		'Overview',
		'manage_options',
		'jnbcoffee-management',
		'jnbcoffee_management_page'
	);
}

function jnbcoffee_management_page() {
	?>
	<div class="wrap">
		<h1>Management Dashboard</h1>
		
		<div class="jnb-admin-card">
			<h2>Quick Stats</h2>
			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
				<div style="text-align: center; padding: 20px; background: #f9f9f9; border-radius: 6px;">
					<h3 style="margin: 0; font-size: 32px; color: #7a3a3a;">
						<?php echo wp_count_posts( 'certificate' )->publish; ?>
					</h3>
					<p style="margin: 5px 0 0; color: #666;">Certificates</p>
				</div>
				<div style="text-align: center; padding: 20px; background: #f9f9f9; border-radius: 6px;">
					<h3 style="margin: 0; font-size: 32px; color: #7a3a3a;">
						<?php echo wp_count_posts( 'menu_item' )->publish; ?>
					</h3>
					<p style="margin: 5px 0 0; color: #666;">Menu Items</p>
				</div>
				<div style="text-align: center; padding: 20px; background: #f9f9f9; border-radius: 6px;">
					<h3 style="margin: 0; font-size: 32px; color: #7a3a3a;">
						<?php echo wp_count_posts( 'jnb_entry' )->publish; ?>
					</h3>
					<p style="margin: 5px 0 0; color: #666;">Form Entries</p>
				</div>
				<div style="text-align: center; padding: 20px; background: #f9f9f9; border-radius: 6px;">
					<h3 style="margin: 0; font-size: 32px; color: #7a3a3a;">
						<?php echo wp_count_posts( 'team_member' )->publish; ?>
					</h3>
					<p style="margin: 5px 0 0; color: #666;">Team Members</p>
				</div>
			</div>
		</div>
		
		<div class="jnb-admin-card">
			<h2>Quick Actions</h2>
			<div style="display: flex; gap: 10px; flex-wrap: wrap;">
				<a href="<?php echo admin_url( 'admin.php?page=jnbcoffee-certs' ); ?>" class="button button-primary">
					Manage Certificates
				</a>
				<a href="<?php echo admin_url( 'edit.php?post_type=menu_item' ); ?>" class="button">
					Manage Menu
				</a>
				<a href="<?php echo admin_url( 'edit.php?post_type=team_member' ); ?>" class="button">
					Manage Team
				</a>
				<a href="<?php echo admin_url( 'edit.php?post_type=course' ); ?>" class="button">
					Manage Courses
				</a>
				<a href="<?php echo admin_url( 'admin.php?page=jnbcoffee-design' ); ?>" class="button">
					Design System
				</a>
				<a href="<?php echo admin_url( 'admin.php?page=jnbcoffee-site-images' ); ?>" class="button">
					Site Images
				</a>
			</div>
		</div>
		
		<div class="jnb-admin-card">
			<h2>Recent Activity</h2>
			<?php
			$recent_entries = get_posts( array(
				'post_type' => 'jnb_entry',
				'posts_per_page' => 5,
				'orderby' => 'date',
				'order' => 'DESC'
			) );
			
			if ( $recent_entries ) :
				?>
				<ul style="list-style: none; padding: 0; margin: 0;">
					<?php foreach ( $recent_entries as $entry ) : ?>
						<li style="padding: 10px 0; border-bottom: 1px solid #eee;">
							<strong><?php echo esc_html( get_the_title( $entry->ID ) ); ?></strong>
							<span style="color: #666; font-size: 12px;">
								- <?php echo human_time_diff( get_the_time( 'U', $entry->ID ), current_time( 'timestamp' ) ); ?> ago
							</span>
						</li>
					<?php endforeach; ?>
				</ul>
				<?php
			else :
				?>
				<p style="color: #666;">No recent activity.</p>
				<?php
			endif;
			?>
		</div>
	</div>
	<?php
}
