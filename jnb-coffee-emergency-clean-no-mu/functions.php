<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'JNB_VERSION', '3.4.7-emergency' );

function jnbcoffee_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array( 'primary' => __( 'Primary Menu', 'jnbcoffee' ) ) );
	add_image_size( 'jnb-card', 900, 650, true );
}
add_action( 'after_setup_theme', 'jnbcoffee_setup' );

function jnbcoffee_assets() {
	wp_enqueue_style( 'jnbcoffee-theme', get_template_directory_uri() . '/assets/css/theme.css', array(), JNB_VERSION );
	wp_enqueue_script( 'jnbcoffee-theme', get_template_directory_uri() . '/assets/js/theme.js', array(), JNB_VERSION, true );
	wp_localize_script( 'jnbcoffee-theme', 'jnbUX', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'jnb_form_nonce' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'jnbcoffee_assets' );

function jnbcoffee_setting( $key, $default = '' ) {
	return get_theme_mod( 'jnbcoffee_' . $key, $default );
}

function jnbcoffee_design_setting( $key, $default = '' ) {
	return jnbcoffee_setting( $key, $default );
}

function jnbcoffee_safe_brand_name() {
	$name = jnbcoffee_setting( 'brand_name', get_bloginfo( 'name' ) );
	if ( ! $name || false !== strpos( $name, 'wp-content' ) || false !== strpos( $name, '/themes/' ) ) {
		$name = 'J&B Coffee';
	}
	return $name;
}

function jnbcoffee_asset( $name ) {
	$name = ltrim( (string) $name, '/' );
	$path = get_template_directory() . '/images/' . $name;
	if ( file_exists( $path ) ) {
		return get_template_directory_uri() . '/images/' . $name;
	}
	return get_template_directory_uri() . '/images/hero.jpg';
}

function jnbcoffee_page_url( $key ) {
	$map = array(
		'home'      => home_url( '/' ),
		'menu'      => home_url( '/menu/' ),
		'story'     => home_url( '/our-story/' ),
		'events'    => home_url( '/events/' ),
		'training'  => home_url( '/training/' ),
		'franchise' => home_url( '/franchise/' ),
		'contact'   => home_url( '/contact/' ),
		'blog'      => home_url( '/blog/' ),
		'verify'    => home_url( '/verify/' ),
	);
	return isset( $map[ $key ] ) ? $map[ $key ] : home_url( '/' );
}

function jnbcoffee_nav_fallback( $args = array() ) {
	$class = ! empty( $args['menu_class'] ) ? $args['menu_class'] : 'nav-list';
	$items = array(
		'Home'      => home_url( '/' ),
		'Menu'      => jnbcoffee_page_url( 'menu' ),
		'Our Story' => jnbcoffee_page_url( 'story' ),
		'Events'    => jnbcoffee_page_url( 'events' ),
		'Training'  => jnbcoffee_page_url( 'training' ),
		'Franchise' => jnbcoffee_page_url( 'franchise' ),
		'Blog'      => jnbcoffee_page_url( 'blog' ),
		'Contact'   => jnbcoffee_page_url( 'contact' ),
	);
	$out = '';
	foreach ( $items as $label => $url ) {
		$out .= '<li class="menu-item"><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '<ul class="' . esc_attr( $class ) . '">' . $out . '</ul>';
}

function jnbcoffee_post_image( $post_id, $fallback = 'hero.jpg', $size = 'jnb-card' ) {
	$image = get_the_post_thumbnail_url( $post_id, $size );
	if ( $image ) {
		return $image;
	}
	return jnbcoffee_asset( $fallback ? $fallback : 'hero.jpg' );
}

function jnbcoffee_reading_time( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$content = get_post_field( 'post_content', $post_id );
	$words = str_word_count( wp_strip_all_tags( $content ) );
	return max( 1, (int) ceil( $words / 220 ) );
}

function jnbcoffee_training_durations() {
	return array( '2 Weeks Basic', '1 Month Intermediate', '45 Days Advance', '3 Months Master' );
}

function jnbcoffee_file_upload_field( $name, $label ) {
	echo '<label>' . esc_html( $label ) . '<input type="file" name="' . esc_attr( $name ) . '" accept=".pdf,.doc,.docx,.png,.jpg,.jpeg"></label>';
}

function jnbcoffee_certificate_verify_url( $ref ) {
	return home_url( '/verify/' . rawurlencode( sanitize_text_field( $ref ) ) . '/' );
}

function jnbcoffee_content_type_config() {
	return array(
		'menu_item'   => array( 'Menu Items', 'Menu Item', 'dashicons-food', array( 'title', 'thumbnail' ), 'menu-item' ),
		'review'      => array( 'Reviews', 'Review', 'dashicons-star-filled', array( 'title' ), 'review' ),
		'faq'         => array( 'FAQs', 'FAQ', 'dashicons-editor-help', array( 'title' ), 'faq' ),
		'team_member' => array( 'Team Members', 'Team Member', 'dashicons-groups', array( 'title', 'thumbnail' ), 'team-member' ),
		'franchise'   => array( 'Franchises', 'Franchise', 'dashicons-store', array( 'title', 'thumbnail' ), 'franchise' ),
		'course'      => array( 'Training Programs', 'Training Program', 'dashicons-welcome-learn-more', array( 'title', 'thumbnail' ), 'training-program' ),
		'certificate' => array( 'Certificates', 'Certificate', 'dashicons-awards', array( 'title' ), 'certificate' ),
	);
}

function jnbcoffee_register_content_types() {
	foreach ( jnbcoffee_content_type_config() as $type => $cfg ) {
		register_post_type( $type, array(
			'labels'       => array( 'name' => $cfg[0], 'singular_name' => $cfg[1] ),
			'public'       => true,
			'show_ui'      => true,
			'show_in_rest' => true,
			'supports'     => $cfg[3],
			'menu_icon'    => $cfg[2],
			'rewrite'      => array( 'slug' => $cfg[4], 'with_front' => false ),
		) );
	}
	register_post_type( 'jnb_entry', array(
		'labels'       => array(
			'name'          => __( 'Form Entries', 'jnbcoffee' ),
			'singular_name' => __( 'Form Entry', 'jnbcoffee' ),
		),
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => true,
		'show_in_rest' => false,
		'supports'     => array( 'title' ),
		'menu_icon'    => 'dashicons-email-alt',
	) );
	register_taxonomy( 'menu_category', 'menu_item', array(
		'labels'       => array( 'name' => __( 'Menu Categories', 'jnbcoffee' ) ),
		'public'       => true,
		'hierarchical' => true,
		'show_in_rest' => true,
		'rewrite'      => array( 'slug' => 'menu-category', 'with_front' => false ),
	) );
}
add_action( 'init', 'jnbcoffee_register_content_types' );

function jnbcoffee_verify_query_vars( $vars ) {
	$vars[] = 'jnb_verify_ref';
	$vars[] = 'cert_ref';
	return $vars;
}
add_filter( 'query_vars', 'jnbcoffee_verify_query_vars' );

function jnbcoffee_rewrites() {
	add_rewrite_rule( '^verify/?$', 'index.php?pagename=verify', 'top' );
	add_rewrite_rule( '^verify/([^/]+)/?$', 'index.php?jnb_verify_ref=$matches[1]', 'top' );
}
add_action( 'init', 'jnbcoffee_rewrites' );

function jnbcoffee_verify_template( $template ) {
	$path = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) : '';
	$path = trim( (string) $path, '/' );
	if ( 'verify' === $path || 0 === strpos( $path, 'verify/' ) || get_query_var( 'jnb_verify_ref' ) ) {
		global $wp_query;
		if ( $wp_query ) {
			$wp_query->is_404 = false;
		}
		status_header( 200 );
		$verify = locate_template( array( 'page-verify.php' ) );
		if ( $verify ) {
			return $verify;
		}
	}
	return $template;
}
add_filter( 'template_include', 'jnbcoffee_verify_template', 0 );

function jnbcoffee_output_favicon() {
	$favicon = get_template_directory_uri() . '/favicon.ico';
	echo '<link rel="icon" href="' . esc_url( $favicon ) . '">' . "\n";
}
add_action( 'wp_head', 'jnbcoffee_output_favicon', 1 );
add_action( 'admin_head', 'jnbcoffee_output_favicon', 1 );

function jnbcoffee_email_settings_menu() {
	add_menu_page(
		__( 'J&B Settings', 'jnbcoffee' ),
		__( 'J&B Settings', 'jnbcoffee' ),
		'manage_options',
		'jnbcoffee-settings',
		'jnbcoffee_render_email_settings',
		'dashicons-admin-customizer',
		3
	);
	add_submenu_page(
		'jnbcoffee-settings',
		__( 'Main Settings', 'jnbcoffee' ),
		__( 'Main Settings', 'jnbcoffee' ),
		'manage_options',
		'jnbcoffee-settings',
		'jnbcoffee_render_email_settings'
	);
	add_theme_page(
		__( 'J&B Settings', 'jnbcoffee' ),
		__( 'J&B Settings', 'jnbcoffee' ),
		'manage_options',
		'jnbcoffee-settings-appearance',
		'jnbcoffee_render_email_settings'
	);
}
add_action( 'admin_menu', 'jnbcoffee_email_settings_menu' );

function jnbcoffee_entry_label( $value ) {
	return ucwords( str_replace( '_', ' ', (string) $value ) );
}

function jnbcoffee_entry_detail_boxes() {
	add_meta_box(
		'jnb_entry_details',
		__( 'Form Entry Details', 'jnbcoffee' ),
		'jnbcoffee_render_entry_details',
		'jnb_entry',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_jnb_entry', 'jnbcoffee_entry_detail_boxes' );

function jnbcoffee_render_entry_details( $post ) {
	wp_nonce_field( 'jnb_entry_save', 'jnb_entry_nonce' );
	$ref      = get_post_meta( $post->ID, '_entry_reference', true );
	$form     = get_post_meta( $post->ID, '_entry_form', true );
	$name     = get_post_meta( $post->ID, '_entry_name', true );
	$email    = get_post_meta( $post->ID, '_entry_email', true );
	$phone    = get_post_meta( $post->ID, '_entry_phone', true );
	$status   = get_post_meta( $post->ID, '_entry_status', true );
	$mail     = get_post_meta( $post->ID, '_entry_mail_status', true );
	$to       = get_post_meta( $post->ID, '_entry_recipient', true );
	$file_url = get_post_meta( $post->ID, '_entry_attachment_url', true );
	$data     = get_post_meta( $post->ID, '_entry_data', true );
	if ( ! is_array( $data ) ) {
		$data = array();
	}
	$message = isset( $data['message'] ) ? $data['message'] : '';
	?>
	<style>
		.jnb-admin-form{display:grid;gap:18px;max-width:980px}
		.jnb-admin-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:12px}
		.jnb-admin-card{background:#fff8f3;border:1px solid #eadbd0;border-radius:10px;padding:14px}
		.jnb-admin-card strong{display:block;color:#5e2525;margin-bottom:6px}
		.jnb-admin-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
		.jnb-admin-field label{display:block;font-weight:700;margin-bottom:6px;color:#5e2525}
		.jnb-admin-field input,.jnb-admin-field select,.jnb-admin-field textarea{width:100%;max-width:100%;border-radius:8px;border:1px solid #d8c7bc;padding:9px 11px}
		.jnb-admin-field.full{grid-column:1/-1}
		.jnb-admin-badge{display:inline-flex;padding:5px 10px;border-radius:999px;background:#edf7ed;color:#176b35;font-weight:700}
		.jnb-admin-badge.warn{background:#fff4d8;color:#8a5a00}
		.jnb-admin-actions{display:flex;flex-wrap:wrap;gap:8px}
		@media (max-width: 782px){.jnb-admin-grid{grid-template-columns:1fr}}
	</style>
	<div class="jnb-admin-form">
		<div class="jnb-admin-cards">
			<div class="jnb-admin-card"><strong><?php esc_html_e( 'Reference', 'jnbcoffee' ); ?></strong><?php echo esc_html( $ref ? $ref : '-' ); ?></div>
			<div class="jnb-admin-card"><strong><?php esc_html_e( 'Received', 'jnbcoffee' ); ?></strong><?php echo esc_html( get_the_date( 'M j, Y g:i A', $post ) ); ?></div>
			<div class="jnb-admin-card"><strong><?php esc_html_e( 'Mail Status', 'jnbcoffee' ); ?></strong><span class="jnb-admin-badge <?php echo 'sent' === $mail ? '' : 'warn'; ?>"><?php echo esc_html( 'sent' === $mail ? __( 'Email Sent', 'jnbcoffee' ) : __( 'Saved in Admin', 'jnbcoffee' ) ); ?></span></div>
			<div class="jnb-admin-card"><strong><?php esc_html_e( 'Sent To', 'jnbcoffee' ); ?></strong><?php echo esc_html( $to ? $to : '-' ); ?></div>
		</div>
		<div class="jnb-admin-actions">
			<?php if ( $email ) : ?><a class="button button-primary" href="mailto:<?php echo esc_attr( $email ); ?>"><?php esc_html_e( 'Reply Email', 'jnbcoffee' ); ?></a><?php endif; ?>
			<?php if ( $phone ) : ?><a class="button" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php esc_html_e( 'Call', 'jnbcoffee' ); ?></a><?php endif; ?>
			<?php if ( $file_url ) : ?><a class="button" target="_blank" rel="noopener" href="<?php echo esc_url( $file_url ); ?>"><?php esc_html_e( 'Open Attachment', 'jnbcoffee' ); ?></a><?php endif; ?>
		</div>
		<div class="jnb-admin-grid">
			<div class="jnb-admin-field"><label for="jnb_entry_name"><?php esc_html_e( 'Full Name', 'jnbcoffee' ); ?></label><input id="jnb_entry_name" name="jnb_entry_name" value="<?php echo esc_attr( $name ); ?>"></div>
			<div class="jnb-admin-field"><label for="jnb_entry_email"><?php esc_html_e( 'Email', 'jnbcoffee' ); ?></label><input id="jnb_entry_email" name="jnb_entry_email" type="email" value="<?php echo esc_attr( $email ); ?>"></div>
			<div class="jnb-admin-field"><label for="jnb_entry_phone"><?php esc_html_e( 'Phone', 'jnbcoffee' ); ?></label><input id="jnb_entry_phone" name="jnb_entry_phone" value="<?php echo esc_attr( $phone ); ?>"></div>
			<div class="jnb-admin-field"><label for="jnb_entry_form"><?php esc_html_e( 'Form Type', 'jnbcoffee' ); ?></label><select id="jnb_entry_form" name="jnb_entry_form">
				<?php foreach ( array( 'contact', 'training', 'event_booking', 'franchise' ) as $type ) : ?>
					<option value="<?php echo esc_attr( $type ); ?>" <?php selected( $form, $type ); ?>><?php echo esc_html( jnbcoffee_entry_label( $type ) ); ?></option>
				<?php endforeach; ?>
			</select></div>
			<div class="jnb-admin-field"><label for="jnb_entry_status"><?php esc_html_e( 'Status', 'jnbcoffee' ); ?></label><select id="jnb_entry_status" name="jnb_entry_status">
				<?php foreach ( array( 'new', 'contacted', 'in_progress', 'completed', 'closed' ) as $item ) : ?>
					<option value="<?php echo esc_attr( $item ); ?>" <?php selected( $status, $item ); ?>><?php echo esc_html( jnbcoffee_entry_label( $item ) ); ?></option>
				<?php endforeach; ?>
			</select></div>
			<div class="jnb-admin-field"><label for="jnb_entry_reference"><?php esc_html_e( 'Reference', 'jnbcoffee' ); ?></label><input id="jnb_entry_reference" name="jnb_entry_reference" value="<?php echo esc_attr( $ref ); ?>"></div>
			<div class="jnb-admin-field full"><label for="jnb_entry_message"><?php esc_html_e( 'Message / Notes', 'jnbcoffee' ); ?></label><textarea id="jnb_entry_message" name="jnb_entry_message" rows="6"><?php echo esc_textarea( $message ); ?></textarea></div>
			<?php foreach ( $data as $key => $value ) : ?>
				<?php if ( in_array( $key, array( 'jnb_form', 'name', 'email', 'phone', 'message' ), true ) ) { continue; } ?>
				<div class="jnb-admin-field">
					<label for="jnb_extra_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( jnbcoffee_entry_label( $key ) ); ?></label>
					<input id="jnb_extra_<?php echo esc_attr( $key ); ?>" name="jnb_entry_extra[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( is_array( $value ) ? implode( ', ', $value ) : $value ); ?>">
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
}

function jnbcoffee_save_entry_details( $post_id ) {
	if ( ! isset( $_POST['jnb_entry_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jnb_entry_nonce'] ) ), 'jnb_entry_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$name    = isset( $_POST['jnb_entry_name'] ) ? sanitize_text_field( wp_unslash( $_POST['jnb_entry_name'] ) ) : '';
	$email   = isset( $_POST['jnb_entry_email'] ) ? sanitize_email( wp_unslash( $_POST['jnb_entry_email'] ) ) : '';
	$phone   = isset( $_POST['jnb_entry_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['jnb_entry_phone'] ) ) : '';
	$form    = isset( $_POST['jnb_entry_form'] ) ? sanitize_key( wp_unslash( $_POST['jnb_entry_form'] ) ) : 'contact';
	$status  = isset( $_POST['jnb_entry_status'] ) ? sanitize_key( wp_unslash( $_POST['jnb_entry_status'] ) ) : 'new';
	$ref     = isset( $_POST['jnb_entry_reference'] ) ? sanitize_text_field( wp_unslash( $_POST['jnb_entry_reference'] ) ) : '';
	$message = isset( $_POST['jnb_entry_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['jnb_entry_message'] ) ) : '';
	$data    = get_post_meta( $post_id, '_entry_data', true );
	if ( ! is_array( $data ) ) {
		$data = array();
	}
	$data['jnb_form'] = $form;
	$data['name']     = $name;
	$data['email']    = $email;
	$data['phone']    = $phone;
	$data['message']  = $message;
	if ( isset( $_POST['jnb_entry_extra'] ) && is_array( $_POST['jnb_entry_extra'] ) ) {
		foreach ( wp_unslash( $_POST['jnb_entry_extra'] ) as $key => $value ) {
			$data[ sanitize_key( $key ) ] = sanitize_text_field( $value );
		}
	}
	update_post_meta( $post_id, '_entry_reference', $ref );
	update_post_meta( $post_id, '_entry_form', $form );
	update_post_meta( $post_id, '_entry_name', $name );
	update_post_meta( $post_id, '_entry_email', $email );
	update_post_meta( $post_id, '_entry_phone', $phone );
	update_post_meta( $post_id, '_entry_status', $status );
	update_post_meta( $post_id, '_entry_data', $data );
	remove_action( 'save_post_jnb_entry', 'jnbcoffee_save_entry_details' );
	wp_update_post( array( 'ID' => $post_id, 'post_title' => trim( $name . ' - ' . $ref, ' -' ) ) );
	add_action( 'save_post_jnb_entry', 'jnbcoffee_save_entry_details' );
}
add_action( 'save_post_jnb_entry', 'jnbcoffee_save_entry_details' );

function jnbcoffee_entry_columns( $columns ) {
	return array(
		'cb'        => isset( $columns['cb'] ) ? $columns['cb'] : '<input type="checkbox" />',
		'title'     => __( 'Entry', 'jnbcoffee' ),
		'reference' => __( 'Reference', 'jnbcoffee' ),
		'form'      => __( 'Form', 'jnbcoffee' ),
		'contact'   => __( 'Contact', 'jnbcoffee' ),
		'status'    => __( 'Status', 'jnbcoffee' ),
		'mail'      => __( 'Mail', 'jnbcoffee' ),
		'date'      => __( 'Date', 'jnbcoffee' ),
	);
}
add_filter( 'manage_jnb_entry_posts_columns', 'jnbcoffee_entry_columns' );

function jnbcoffee_entry_column_content( $column, $post_id ) {
	if ( 'reference' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_entry_reference', true ) );
	} elseif ( 'form' === $column ) {
		echo esc_html( jnbcoffee_entry_label( get_post_meta( $post_id, '_entry_form', true ) ) );
	} elseif ( 'contact' === $column ) {
		$name  = get_post_meta( $post_id, '_entry_name', true );
		$email = get_post_meta( $post_id, '_entry_email', true );
		$phone = get_post_meta( $post_id, '_entry_phone', true );
		echo esc_html( $name );
		if ( $email ) {
			echo '<br><a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>';
		}
		if ( $phone ) {
			echo '<br>' . esc_html( $phone );
		}
	} elseif ( 'status' === $column ) {
		echo esc_html( jnbcoffee_entry_label( get_post_meta( $post_id, '_entry_status', true ) ) );
	} elseif ( 'mail' === $column ) {
		$mail = get_post_meta( $post_id, '_entry_mail_status', true );
		echo esc_html( 'sent' === $mail ? __( 'Sent', 'jnbcoffee' ) : __( 'Saved Only', 'jnbcoffee' ) );
	}
}
add_action( 'manage_jnb_entry_posts_custom_column', 'jnbcoffee_entry_column_content', 10, 2 );

function jnbcoffee_entry_admin_cleanup() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && 'jnb_entry' === $screen->post_type ) {
		echo '<style>#titlediv,#slugdiv{display:none!important}.post-type-jnb_entry #post-body-content{margin-bottom:0}</style>';
	}
}
add_action( 'admin_head-post.php', 'jnbcoffee_entry_admin_cleanup' );
add_action( 'admin_head-post-new.php', 'jnbcoffee_entry_admin_cleanup' );

function jnbcoffee_guided_form_types() {
	return array( 'certificate', 'team_member', 'menu_item', 'course', 'franchise', 'faq', 'review' );
}

function jnbcoffee_guided_form_config( $post_type ) {
	$config = array(
		'certificate' => array(
			'title'  => __( 'Certificate Details', 'jnbcoffee' ),
			'intro'  => __( 'Fill the certificate form and save. Reference and verification link are handled automatically.', 'jnbcoffee' ),
			'fields' => array(
				'_jnb_cert_full_name'  => array( 'label' => __( 'Full Name', 'jnbcoffee' ), 'type' => 'text', 'required' => true ),
				'_jnb_cert_email'      => array( 'label' => __( 'Email', 'jnbcoffee' ), 'type' => 'email' ),
				'_jnb_cert_gender'     => array( 'label' => __( 'Gender', 'jnbcoffee' ), 'type' => 'select', 'choices' => array( '' => __( 'Select gender', 'jnbcoffee' ), 'Male' => __( 'Male', 'jnbcoffee' ), 'Female' => __( 'Female', 'jnbcoffee' ), 'Other' => __( 'Other', 'jnbcoffee' ) ) ),
				'_jnb_cert_joined_as'  => array( 'label' => __( 'Joined As', 'jnbcoffee' ), 'type' => 'text', 'placeholder' => __( 'Barista Training', 'jnbcoffee' ) ),
				'_jnb_cert_duration'   => array( 'label' => __( 'Duration', 'jnbcoffee' ), 'type' => 'text', 'placeholder' => __( '3 Months', 'jnbcoffee' ) ),
				'_jnb_cert_start_date' => array( 'label' => __( 'Start Date', 'jnbcoffee' ), 'type' => 'date' ),
				'_jnb_cert_end_date'   => array( 'label' => __( 'End Date', 'jnbcoffee' ), 'type' => 'date' ),
				'_jnb_cert_reference'  => array( 'label' => __( 'Reference', 'jnbcoffee' ), 'type' => 'text', 'help' => __( 'Leave empty to auto-generate. Keep this unique.', 'jnbcoffee' ) ),
				'_jnb_cert_status'     => array( 'label' => __( 'Status', 'jnbcoffee' ), 'type' => 'select', 'choices' => array( 'Valid' => __( 'Valid', 'jnbcoffee' ), 'Pending' => __( 'Pending', 'jnbcoffee' ), 'Expired' => __( 'Expired', 'jnbcoffee' ), 'Revoked' => __( 'Revoked', 'jnbcoffee' ) ) ),
				'_jnb_cert_visible'    => array( 'label' => __( 'Show on Verification Page', 'jnbcoffee' ), 'type' => 'checkbox' ),
			),
		),
		'team_member' => array(
			'title'  => __( 'Team Member Details', 'jnbcoffee' ),
			'intro'  => __( 'Add staff details with a visual photo upload. No links or code needed.', 'jnbcoffee' ),
			'fields' => array(
				'_jnb_name'        => array( 'label' => __( 'Full Name', 'jnbcoffee' ), 'type' => 'text', 'title_source' => true ),
				'_jnb_role'        => array( 'label' => __( 'Role', 'jnbcoffee' ), 'type' => 'text', 'placeholder' => __( 'Head Barista', 'jnbcoffee' ) ),
				'_jnb_description' => array( 'label' => __( 'Short Bio', 'jnbcoffee' ), 'type' => 'textarea' ),
				'_jnb_image'       => array( 'label' => __( 'Staff Photo', 'jnbcoffee' ), 'type' => 'image' ),
				'_jnb_social_url'  => array( 'label' => __( 'Social Profile', 'jnbcoffee' ), 'type' => 'url' ),
			),
		),
		'menu_item' => array(
			'title'  => __( 'Menu Item Details', 'jnbcoffee' ),
			'intro'  => __( 'Use this simple form for menu cards. Upload a photo, add price, and save.', 'jnbcoffee' ),
			'fields' => array(
				'_jnb_name'        => array( 'label' => __( 'Item Name', 'jnbcoffee' ), 'type' => 'text', 'title_source' => true ),
				'_jnb_price'       => array( 'label' => __( 'Price', 'jnbcoffee' ), 'type' => 'text', 'placeholder' => __( 'Rs. 250', 'jnbcoffee' ) ),
				'_jnb_badge'       => array( 'label' => __( 'Badge', 'jnbcoffee' ), 'type' => 'text', 'placeholder' => __( 'Popular', 'jnbcoffee' ) ),
				'_jnb_description' => array( 'label' => __( 'Description', 'jnbcoffee' ), 'type' => 'textarea' ),
				'_jnb_extra'       => array( 'label' => __( 'More Details', 'jnbcoffee' ), 'type' => 'textarea' ),
				'_jnb_image'       => array( 'label' => __( 'Menu Photo', 'jnbcoffee' ), 'type' => 'image' ),
			),
		),
		'course' => array(
			'title'  => __( 'Training Program Details', 'jnbcoffee' ),
			'intro'  => __( 'Maintain training content from this beginner-friendly form.', 'jnbcoffee' ),
			'fields' => array(
				'_jnb_name'        => array( 'label' => __( 'Course Name', 'jnbcoffee' ), 'type' => 'text', 'title_source' => true ),
				'_jnb_description' => array( 'label' => __( 'Course Description', 'jnbcoffee' ), 'type' => 'textarea' ),
				'_course_status'   => array( 'label' => __( 'Visibility', 'jnbcoffee' ), 'type' => 'select', 'choices' => array( 'show' => __( 'Show', 'jnbcoffee' ), 'hide' => __( 'Hide', 'jnbcoffee' ) ) ),
				'_course_order'    => array( 'label' => __( 'Display Order', 'jnbcoffee' ), 'type' => 'number' ),
				'_jnb_image'       => array( 'label' => __( 'Course Image', 'jnbcoffee' ), 'type' => 'image' ),
			),
		),
		'franchise' => array(
			'title'  => __( 'Franchise Location Details', 'jnbcoffee' ),
			'intro'  => __( 'Use this guided form for franchise cards and locations.', 'jnbcoffee' ),
			'fields' => array(
				'_jnb_name'        => array( 'label' => __( 'Location Name', 'jnbcoffee' ), 'type' => 'text', 'title_source' => true ),
				'_jnb_description' => array( 'label' => __( 'Description', 'jnbcoffee' ), 'type' => 'textarea' ),
				'_jnb_image'       => array( 'label' => __( 'Location Photo', 'jnbcoffee' ), 'type' => 'image' ),
			),
		),
		'faq' => array(
			'title'  => __( 'FAQ Details', 'jnbcoffee' ),
			'intro'  => __( 'Write the question and answer. The site handles the layout.', 'jnbcoffee' ),
			'fields' => array(
				'_jnb_question' => array( 'label' => __( 'Question', 'jnbcoffee' ), 'type' => 'text', 'title_source' => true ),
				'_jnb_answer'   => array( 'label' => __( 'Answer', 'jnbcoffee' ), 'type' => 'textarea' ),
			),
		),
		'review' => array(
			'title'  => __( 'Review Details', 'jnbcoffee' ),
			'intro'  => __( 'Add customer review text and rating.', 'jnbcoffee' ),
			'fields' => array(
				'_jnb_author'      => array( 'label' => __( 'Customer Name', 'jnbcoffee' ), 'type' => 'text', 'title_source' => true ),
				'_jnb_rating'      => array( 'label' => __( 'Rating', 'jnbcoffee' ), 'type' => 'select', 'choices' => array( '5' => '5', '4' => '4', '3' => '3', '2' => '2', '1' => '1' ) ),
				'_jnb_description' => array( 'label' => __( 'Review Text', 'jnbcoffee' ), 'type' => 'textarea' ),
			),
		),
	);
	return isset( $config[ $post_type ] ) ? $config[ $post_type ] : null;
}

function jnbcoffee_guided_meta_boxes() {
	foreach ( jnbcoffee_guided_form_types() as $type ) {
		$cfg = jnbcoffee_guided_form_config( $type );
		add_meta_box( 'jnb_guided_details', $cfg['title'], 'jnbcoffee_render_guided_form', $type, 'normal', 'high' );
	}
}
add_action( 'add_meta_boxes', 'jnbcoffee_guided_meta_boxes' );

function jnbcoffee_guided_reference( $post_id = 0 ) {
	do {
		$ref = 'JNB-' . gmdate( 'ymd' ) . '-' . strtoupper( wp_generate_password( 5, false, false ) );
		$existing = get_posts( array(
			'post_type'        => 'certificate',
			'posts_per_page'   => 1,
			'post__not_in'     => $post_id ? array( $post_id ) : array(),
			'meta_key'         => '_jnb_cert_reference',
			'meta_value'       => $ref,
			'fields'           => 'ids',
			'suppress_filters' => true,
		) );
	} while ( ! empty( $existing ) );
	return $ref;
}

function jnbcoffee_render_guided_form( $post ) {
	$cfg = jnbcoffee_guided_form_config( $post->post_type );
	if ( ! $cfg ) {
		return;
	}
	wp_nonce_field( 'jnb_guided_save', 'jnb_guided_nonce' );
	?>
	<style>
		.jnb-guided{display:grid;gap:18px;max-width:1040px}
		.jnb-guided-intro{background:#fff8f3;border:1px solid #eadbd0;border-radius:12px;padding:14px 16px;color:#5e2525;font-weight:600}
		.jnb-guided-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
		.jnb-guided-field.full{grid-column:1/-1}
		.jnb-guided-field label{display:block;font-weight:800;color:#5e2525;margin-bottom:7px}
		.jnb-guided-field input,.jnb-guided-field textarea,.jnb-guided-field select{width:100%;max-width:100%;border:1px solid #d8c7bc;border-radius:9px;padding:10px 12px;font-size:14px}
		.jnb-guided-field textarea{min-height:120px}
		.jnb-guided-help{display:block;margin-top:6px;color:#6f6262;font-size:12px}
		.jnb-image-preview{width:180px;max-width:100%;aspect-ratio:4/3;border:1px solid #e8dad2;border-radius:12px;background:#f7f2ef;object-fit:cover;margin-bottom:10px}
		.jnb-image-preview.is-empty{display:none}
		.jnb-guided-actions{display:flex;gap:8px;flex-wrap:wrap}
		.jnb-cert-actions{display:flex;gap:8px;flex-wrap:wrap;margin-top:6px}
		@media(max-width:782px){.jnb-guided-grid{grid-template-columns:1fr}}
	</style>
	<div class="jnb-guided">
		<div class="jnb-guided-intro"><?php echo esc_html( $cfg['intro'] ); ?></div>
		<?php if ( 'certificate' === $post->post_type ) :
			$ref = get_post_meta( $post->ID, '_jnb_cert_reference', true );
			$url = $ref ? jnbcoffee_certificate_verify_url( $ref ) : '';
			if ( $url ) : ?>
			<div class="jnb-guided-intro">
				<strong><?php esc_html_e( 'Verification URL:', 'jnbcoffee' ); ?></strong>
				<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $url ); ?></a>
				<div class="jnb-cert-actions">
					<button type="button" class="button" onclick="navigator.clipboard && navigator.clipboard.writeText('<?php echo esc_js( $url ); ?>')"><?php esc_html_e( 'Copy Verification URL', 'jnbcoffee' ); ?></button>
					<a class="button" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Open Verification Page', 'jnbcoffee' ); ?></a>
				</div>
			</div>
			<?php endif; ?>
		<?php endif; ?>
		<div class="jnb-guided-grid">
			<?php foreach ( $cfg['fields'] as $key => $field ) :
				$value = get_post_meta( $post->ID, $key, true );
				if ( ! $value && ! empty( $field['title_source'] ) ) {
					$value = get_the_title( $post );
				}
				$type = isset( $field['type'] ) ? $field['type'] : 'text';
				$full = in_array( $type, array( 'textarea', 'image' ), true ) ? ' full' : '';
				?>
				<div class="jnb-guided-field<?php echo esc_attr( $full ); ?>">
					<label for="jnb_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
					<?php if ( 'textarea' === $type ) : ?>
						<textarea id="jnb_<?php echo esc_attr( $key ); ?>" name="jnb_guided[<?php echo esc_attr( $key ); ?>]" <?php echo ! empty( $field['required'] ) ? 'required' : ''; ?>><?php echo esc_textarea( $value ); ?></textarea>
					<?php elseif ( 'select' === $type ) : ?>
						<select id="jnb_<?php echo esc_attr( $key ); ?>" name="jnb_guided[<?php echo esc_attr( $key ); ?>]">
							<?php foreach ( $field['choices'] as $choice_value => $choice_label ) : ?>
								<option value="<?php echo esc_attr( $choice_value ); ?>" <?php selected( (string) $value, (string) $choice_value ); ?>><?php echo esc_html( $choice_label ); ?></option>
							<?php endforeach; ?>
						</select>
					<?php elseif ( 'checkbox' === $type ) : ?>
						<label style="font-weight:600;color:#1d2327"><input type="checkbox" id="jnb_<?php echo esc_attr( $key ); ?>" name="jnb_guided[<?php echo esc_attr( $key ); ?>]" value="1" <?php checked( $value, '1' ); ?>> <?php esc_html_e( 'Yes, show this publicly', 'jnbcoffee' ); ?></label>
					<?php elseif ( 'image' === $type ) : ?>
						<img class="jnb-image-preview <?php echo $value ? '' : 'is-empty'; ?>" src="<?php echo esc_url( $value ); ?>" alt="">
						<input type="hidden" id="jnb_<?php echo esc_attr( $key ); ?>" name="jnb_guided[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $value ); ?>" data-jnb-image-input>
						<div class="jnb-guided-actions">
							<button type="button" class="button button-primary" data-jnb-pick-image><?php esc_html_e( 'Choose Image', 'jnbcoffee' ); ?></button>
							<button type="button" class="button" data-jnb-remove-image><?php esc_html_e( 'Remove', 'jnbcoffee' ); ?></button>
						</div>
					<?php else : ?>
						<input id="jnb_<?php echo esc_attr( $key ); ?>" name="jnb_guided[<?php echo esc_attr( $key ); ?>]" type="<?php echo esc_attr( $type ); ?>" value="<?php echo esc_attr( $value ); ?>" placeholder="<?php echo esc_attr( isset( $field['placeholder'] ) ? $field['placeholder'] : '' ); ?>" <?php echo ! empty( $field['required'] ) ? 'required' : ''; ?>>
					<?php endif; ?>
					<?php if ( ! empty( $field['help'] ) ) : ?><span class="jnb-guided-help"><?php echo esc_html( $field['help'] ); ?></span><?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
}

function jnbcoffee_save_guided_form( $post_id, $post ) {
	if ( ! in_array( $post->post_type, jnbcoffee_guided_form_types(), true ) ) {
		return;
	}
	if ( ! isset( $_POST['jnb_guided_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jnb_guided_nonce'] ) ), 'jnb_guided_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$cfg = jnbcoffee_guided_form_config( $post->post_type );
	$raw = isset( $_POST['jnb_guided'] ) && is_array( $_POST['jnb_guided'] ) ? wp_unslash( $_POST['jnb_guided'] ) : array();
	$title = '';
	foreach ( $cfg['fields'] as $key => $field ) {
		$type = isset( $field['type'] ) ? $field['type'] : 'text';
		$value = isset( $raw[ $key ] ) ? $raw[ $key ] : '';
		if ( 'checkbox' === $type ) {
			$value = $value ? '1' : '0';
		} elseif ( 'email' === $type ) {
			$value = sanitize_email( $value );
		} elseif ( 'url' === $type || 'image' === $type ) {
			$value = esc_url_raw( $value );
		} elseif ( 'textarea' === $type ) {
			$value = sanitize_textarea_field( $value );
		} else {
			$value = sanitize_text_field( $value );
		}
		if ( 'certificate' === $post->post_type && '_jnb_cert_reference' === $key && '' === $value ) {
			$value = jnbcoffee_guided_reference( $post_id );
		}
		update_post_meta( $post_id, $key, $value );
		if ( ! empty( $field['title_source'] ) && $value ) {
			$title = $value;
		}
		if ( 'certificate' === $post->post_type && '_jnb_cert_full_name' === $key && $value ) {
			$title = $value;
		}
	}
	if ( 'certificate' === $post->post_type ) {
		$ref = get_post_meta( $post_id, '_jnb_cert_reference', true );
		if ( $ref ) {
			update_post_meta( $post_id, '_jnb_cert_qr_code', jnbcoffee_certificate_verify_url( $ref ) );
		}
	}
	if ( $title && $title !== $post->post_title ) {
		remove_action( 'save_post', 'jnbcoffee_save_guided_form', 10 );
		wp_update_post( array( 'ID' => $post_id, 'post_title' => $title ) );
		add_action( 'save_post', 'jnbcoffee_save_guided_form', 10, 2 );
	}
}
add_action( 'save_post', 'jnbcoffee_save_guided_form', 10, 2 );

function jnbcoffee_guided_admin_assets( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || ! in_array( $screen->post_type, jnbcoffee_guided_form_types(), true ) ) {
		return;
	}
	wp_enqueue_media();
	wp_add_inline_script( 'jquery-core', "
		document.addEventListener('click', function(e) {
			var pick = e.target.closest('[data-jnb-pick-image]');
			var remove = e.target.closest('[data-jnb-remove-image]');
			if (pick) {
				e.preventDefault();
				var wrap = pick.closest('.jnb-guided-field');
				var input = wrap.querySelector('[data-jnb-image-input]');
				var preview = wrap.querySelector('.jnb-image-preview');
				var frame = wp.media({ title: 'Choose image', button: { text: 'Use this image' }, multiple: false });
				frame.on('select', function() {
					var file = frame.state().get('selection').first().toJSON();
					input.value = file.url || '';
					preview.src = file.url || '';
					preview.classList.remove('is-empty');
				});
				frame.open();
			}
			if (remove) {
				e.preventDefault();
				var field = remove.closest('.jnb-guided-field');
				var hidden = field.querySelector('[data-jnb-image-input]');
				var img = field.querySelector('.jnb-image-preview');
				hidden.value = '';
				img.src = '';
				img.classList.add('is-empty');
			}
		});
	" );
}
add_action( 'admin_enqueue_scripts', 'jnbcoffee_guided_admin_assets' );

function jnbcoffee_guided_admin_cleanup() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && in_array( $screen->post_type, jnbcoffee_guided_form_types(), true ) ) {
		echo '<style>#postdivrich,#postexcerpt,#slugdiv{display:none!important}.postbox-container .empty-container{display:none}.post-type-' . esc_attr( $screen->post_type ) . ' #titlediv{margin-bottom:14px}.post-type-certificate #titlediv{display:none!important}</style>';
	}
}
add_action( 'admin_head-post.php', 'jnbcoffee_guided_admin_cleanup' );
add_action( 'admin_head-post-new.php', 'jnbcoffee_guided_admin_cleanup' );

function jnbcoffee_render_email_settings() {
	if ( isset( $_POST['jnb_email_settings_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jnb_email_settings_nonce'] ) ), 'jnb_email_settings' ) ) {
		$email_fields = array( 'form_recipient', 'contact_email' );
		$text_fields  = array(
			'brand_name',
			'contact_phone',
			'contact_address',
			'hero_title',
			'hero_subtitle',
			'hero_btn_menu',
			'hero_btn_contact',
			'footer_description',
			'blog_hero_title',
			'blog_hero_subtitle',
			'form_success',
			'form_error',
			'form_btn_contact',
			'form_btn_training',
			'form_btn_booking',
			'form_btn_franchise',
			'cert_page_title',
			'cert_page_subtitle',
		);
		$ok = true;
		foreach ( $email_fields as $field ) {
			$value = isset( $_POST[ $field ] ) ? sanitize_email( wp_unslash( $_POST[ $field ] ) ) : '';
			if ( $value && ! is_email( $value ) ) {
				$ok = false;
				continue;
			}
			set_theme_mod( 'jnbcoffee_' . $field, $value );
		}
		foreach ( $text_fields as $field ) {
			$value = isset( $_POST[ $field ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $field ] ) ) : '';
			set_theme_mod( 'jnbcoffee_' . $field, $value );
		}
		set_theme_mod( 'jnbcoffee_form_enabled', ! empty( $_POST['form_enabled'] ) ? '1' : '0' );
		echo $ok
			? '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'J&B settings saved.', 'jnbcoffee' ) . '</p></div>'
			: '<div class="notice notice-error is-dismissible"><p>' . esc_html__( 'Some email fields were invalid. Please check and save again.', 'jnbcoffee' ) . '</p></div>';
	}
	$fields = array(
		'email' => array(
			'title' => __( 'Email & Forms', 'jnbcoffee' ),
			'items' => array(
				'form_recipient'    => array( __( 'Form Recipient Email', 'jnbcoffee' ), 'email', get_option( 'admin_email' ) ),
				'form_enabled'      => array( __( 'Enable Public Forms', 'jnbcoffee' ), 'checkbox', '1' ),
				'form_success'      => array( __( 'Success Message', 'jnbcoffee' ), 'text', 'Thank you! Your message has been sent. We will get back to you soon.' ),
				'form_error'        => array( __( 'Error Message', 'jnbcoffee' ), 'text', 'Something went wrong. Please try again or email us directly.' ),
				'form_btn_contact'  => array( __( 'Contact Form Button', 'jnbcoffee' ), 'text', 'Send Message' ),
				'form_btn_training' => array( __( 'Training Form Button', 'jnbcoffee' ), 'text', 'Enroll Now' ),
				'form_btn_booking'  => array( __( 'Event Form Button', 'jnbcoffee' ), 'text', 'Send Booking' ),
				'form_btn_franchise'=> array( __( 'Franchise Form Button', 'jnbcoffee' ), 'text', 'Send Inquiry' ),
			),
		),
		'brand' => array(
			'title' => __( 'Brand & Contact', 'jnbcoffee' ),
			'items' => array(
				'brand_name'      => array( __( 'Brand Name', 'jnbcoffee' ), 'text', 'J&B Coffee' ),
				'contact_email'   => array( __( 'Public Contact Email', 'jnbcoffee' ), 'email', get_option( 'admin_email' ) ),
				'contact_phone'   => array( __( 'Public Phone', 'jnbcoffee' ), 'text', '' ),
				'contact_address' => array( __( 'Address', 'jnbcoffee' ), 'textarea', '' ),
			),
		),
		'home' => array(
			'title' => __( 'Homepage Text', 'jnbcoffee' ),
			'items' => array(
				'hero_title'       => array( __( 'Homepage Hero Title', 'jnbcoffee' ), 'textarea', 'Bold Flavors. Warm Connections.' ),
				'hero_subtitle'    => array( __( 'Homepage Hero Subtitle', 'jnbcoffee' ), 'textarea', '' ),
				'hero_btn_menu'    => array( __( 'Menu Button Text', 'jnbcoffee' ), 'text', 'Explore Menu' ),
				'hero_btn_contact' => array( __( 'Contact Button Text', 'jnbcoffee' ), 'text', 'Contact Us' ),
			),
		),
		'seo' => array(
			'title' => __( 'Blog & Verification', 'jnbcoffee' ),
			'items' => array(
				'blog_hero_title'    => array( __( 'Blog Page Title', 'jnbcoffee' ), 'text', 'Blog' ),
				'blog_hero_subtitle' => array( __( 'Blog Page Subtitle', 'jnbcoffee' ), 'textarea', 'Stories, guides & coffee wisdom from Hetauda' ),
				'cert_page_title'    => array( __( 'Verification Page Title', 'jnbcoffee' ), 'text', 'Certificate Verification' ),
				'cert_page_subtitle' => array( __( 'Verification Page Subtitle', 'jnbcoffee' ), 'textarea', 'Check a J&B Coffee certificate or inquiry reference.' ),
			),
		),
		'footer' => array(
			'title' => __( 'Footer', 'jnbcoffee' ),
			'items' => array(
				'footer_description' => array( __( 'Footer Description', 'jnbcoffee' ), 'textarea', "Hetauda's warm neighborhood coffee house blending Nepali hospitality with modern specialty coffee culture." ),
			),
		),
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'J&B Settings', 'jnbcoffee' ); ?></h1>
		<p><?php esc_html_e( 'Main non-technical control panel for forms, email recipient, brand text, homepage text, blog text, and footer text.', 'jnbcoffee' ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'jnb_email_settings', 'jnb_email_settings_nonce' ); ?>
			<style>
				.jnb-settings-section{background:#fff;border:1px solid #dcdcde;border-radius:10px;margin:18px 0;padding:18px 20px;max-width:980px}
				.jnb-settings-section h2{margin:0 0 12px;color:#5e2525}
				.jnb-settings-grid{display:grid;grid-template-columns:240px minmax(0,1fr);gap:12px 18px;align-items:start}
				.jnb-settings-grid label{font-weight:700;padding-top:8px}
				.jnb-settings-grid input[type=text],.jnb-settings-grid input[type=email],.jnb-settings-grid textarea{width:100%;max-width:620px}
				.jnb-settings-grid textarea{min-height:84px}
				@media(max-width:782px){.jnb-settings-grid{grid-template-columns:1fr}}
			</style>
			<?php foreach ( $fields as $section ) : ?>
				<div class="jnb-settings-section">
					<h2><?php echo esc_html( $section['title'] ); ?></h2>
					<div class="jnb-settings-grid">
						<?php foreach ( $section['items'] as $key => $item ) :
							$value = jnbcoffee_setting( $key, $item[2] );
							?>
							<label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $item[0] ); ?></label>
							<div>
								<?php if ( 'textarea' === $item[1] ) : ?>
									<textarea id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>"><?php echo esc_textarea( $value ); ?></textarea>
								<?php elseif ( 'checkbox' === $item[1] ) : ?>
									<label style="font-weight:600"><input id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>" type="checkbox" value="1" <?php checked( $value, '1' ); ?>> <?php esc_html_e( 'Enabled', 'jnbcoffee' ); ?></label>
								<?php else : ?>
									<input id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>" type="<?php echo esc_attr( $item[1] ); ?>" value="<?php echo esc_attr( $value ); ?>" class="regular-text">
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
			<?php submit_button( __( 'Save J&B Settings', 'jnbcoffee' ) ); ?>
		</form>
	</div>
	<?php
}

function jnbcoffee_form_wants_json() {
	$requested = isset( $_SERVER['HTTP_X_REQUESTED_WITH'] ) ? strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_REQUESTED_WITH'] ) ) ) : '';
	$accept    = isset( $_SERVER['HTTP_ACCEPT'] ) ? strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_ACCEPT'] ) ) ) : '';
	return 'xmlhttprequest' === $requested || false !== strpos( $accept, 'application/json' );
}

function jnbcoffee_entry_reference() {
	do {
		$ref = 'JNB-' . gmdate( 'ymd' ) . '-' . strtoupper( wp_generate_password( 5, false, false ) );
		$existing = get_posts( array(
			'post_type'      => 'jnb_entry',
			'posts_per_page' => 1,
			'meta_key'       => '_entry_reference',
			'meta_value'     => $ref,
			'fields'         => 'ids',
			'suppress_filters' => true,
		) );
	} while ( ! empty( $existing ) );
	return $ref;
}

function jnbcoffee_finish_form_request( $ok, $message, $ref = '', $saved_only = false ) {
	if ( jnbcoffee_form_wants_json() ) {
		wp_send_json( array(
			'ok'         => (bool) $ok,
			'message'    => $message,
			'reference'  => $ref,
			'saved_only' => (bool) $saved_only,
		) );
	}

	$token = wp_generate_password( 12, false, false );
	if ( $ok ) {
		set_transient( 'jnb_success_' . $token, array( 'ref' => $ref, 'saved_only' => $saved_only ), 5 * MINUTE_IN_SECONDS );
		wp_safe_redirect( add_query_arg( 'jnb_form_id', $token, wp_get_referer() ? wp_get_referer() : home_url( '/' ) ) );
		exit;
	}

	set_transient( 'jnb_error_' . $token, 1, 5 * MINUTE_IN_SECONDS );
	wp_safe_redirect( add_query_arg( 'jnb_form_id', $token, wp_get_referer() ? wp_get_referer() : home_url( '/' ) ) );
	exit;
}

function jnbcoffee_handle_form() {
	if ( empty( $_POST['jnb_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jnb_nonce'] ) ), 'jnb_form' ) ) {
		jnbcoffee_finish_form_request( false, __( 'Security check failed. Please refresh the page and try again.', 'jnbcoffee' ) );
	}
	if ( ! empty( $_POST['_gotcha'] ) ) {
		jnbcoffee_finish_form_request( true, __( 'Thank you! Your message has been received.', 'jnbcoffee' ), '' );
	}

	$form_type = isset( $_POST['jnb_form'] ) ? sanitize_key( wp_unslash( $_POST['jnb_form'] ) ) : 'contact';
	$name = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	if ( '' === $name || '' === $email || '' === $message || ! is_email( $email ) ) {
		jnbcoffee_finish_form_request( false, __( 'Please complete the required fields with a valid email address.', 'jnbcoffee' ) );
	}

	$ref = jnbcoffee_entry_reference();
	$data = array();
	foreach ( $_POST as $key => $value ) {
		if ( in_array( $key, array( 'action', 'jnb_nonce', '_wp_http_referer', '_language', '_gotcha', '_jnb_ts' ), true ) ) {
			continue;
		}
		$data[ sanitize_key( $key ) ] = is_array( $value ) ? array_map( 'sanitize_text_field', wp_unslash( $value ) ) : sanitize_text_field( wp_unslash( $value ) );
	}

	$entry_id = wp_insert_post( array(
		'post_type'   => 'jnb_entry',
		'post_status' => 'private',
		'post_title'  => sprintf( '%s - %s', $name, $ref ),
	) );
	if ( $entry_id && ! is_wp_error( $entry_id ) ) {
		update_post_meta( $entry_id, '_entry_reference', $ref );
		update_post_meta( $entry_id, '_entry_form', $form_type );
		update_post_meta( $entry_id, '_entry_name', $name );
		update_post_meta( $entry_id, '_entry_email', $email );
		update_post_meta( $entry_id, '_entry_phone', $phone );
		update_post_meta( $entry_id, '_entry_data', $data );
		update_post_meta( $entry_id, '_entry_status', 'new' );
	}

	$attachment_url = '';
	if ( ! empty( $_FILES['file_upload']['name'] ) ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$attachment_id = media_handle_upload( 'file_upload', $entry_id && ! is_wp_error( $entry_id ) ? $entry_id : 0 );
		if ( ! is_wp_error( $attachment_id ) ) {
			$attachment_url = wp_get_attachment_url( $attachment_id );
			if ( $entry_id && ! is_wp_error( $entry_id ) ) {
				update_post_meta( $entry_id, '_entry_attachment_id', $attachment_id );
				update_post_meta( $entry_id, '_entry_attachment_url', $attachment_url );
			}
		}
	}

	$to = sanitize_email( jnbcoffee_setting( 'form_recipient', get_option( 'admin_email' ) ) );
	if ( ! is_email( $to ) ) {
		$to = get_option( 'admin_email' );
	}
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	$from = $host ? 'wordpress@' . preg_replace( '/^www\./', '', $host ) : $to;
	$subject = sprintf( 'J&B Coffee %s Inquiry - %s', ucwords( str_replace( '_', ' ', $form_type ) ), $ref );
	$body = '<h2>New J&B Coffee Inquiry</h2><table cellpadding="8" cellspacing="0" border="0">' .
		'<tr><th align="left">Reference</th><td>' . esc_html( $ref ) . '</td></tr>' .
		'<tr><th align="left">Form</th><td>' . esc_html( ucwords( str_replace( '_', ' ', $form_type ) ) ) . '</td></tr>' .
		'<tr><th align="left">Name</th><td>' . esc_html( $name ) . '</td></tr>' .
		'<tr><th align="left">Email</th><td>' . esc_html( $email ) . '</td></tr>' .
		'<tr><th align="left">Phone</th><td>' . esc_html( $phone ) . '</td></tr>' .
		'<tr><th align="left">Message</th><td>' . nl2br( esc_html( $message ) ) . '</td></tr>' .
		( $attachment_url ? '<tr><th align="left">Attachment</th><td><a href="' . esc_url( $attachment_url ) . '">' . esc_html__( 'Open uploaded file', 'jnbcoffee' ) . '</a></td></tr>' : '' ) .
		'</table>';
	$headers = array(
		'Content-Type: text/html; charset=UTF-8',
		'From: J&B Coffee <' . $from . '>',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);
	$sent = wp_mail( $to, $subject, $body, $headers );
	if ( $entry_id && ! is_wp_error( $entry_id ) ) {
		update_post_meta( $entry_id, '_entry_mail_status', $sent ? 'sent' : 'saved_only' );
		update_post_meta( $entry_id, '_entry_recipient', $to );
	}

	jnbcoffee_finish_form_request(
		true,
		$sent ? 'sent' : 'saved_only',
		$ref,
		! $sent
	);
}
add_action( 'admin_post_nopriv_jnb_inquiry', 'jnbcoffee_handle_form' );
add_action( 'admin_post_jnb_inquiry', 'jnbcoffee_handle_form' );

function jnbcoffee_maybe_flush_rewrites() {
	$version = get_option( 'jnbcoffee_emergency_rewrite_version' );
	if ( JNB_VERSION !== $version ) {
		jnbcoffee_rewrites();
		flush_rewrite_rules( false );
		update_option( 'jnbcoffee_emergency_rewrite_version', JNB_VERSION, false );
	}
}
add_action( 'admin_init', 'jnbcoffee_maybe_flush_rewrites' );
