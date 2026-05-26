<?php
/**
 * Entry Management UX - Card-Based Interface
 * Replaces technical tables with modern, expandable cards
 *
 * @package jnbcoffee
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---- Override Entry Listing with Cards ---- */
add_action( 'admin_init', 'jnbcoffee_override_entry_listing' );
function jnbcoffee_override_entry_listing() {
	// Remove default columns
	add_filter( 'manage_jnb_entry_posts_columns', '__return_empty_array', 99 );
	
	// Remove bulk actions
	add_filter( 'bulk_actions-edit-jnb_entry', '__return_empty_array', 99 );
	
	// Remove row actions
	add_filter( 'post_row_actions', '__return_empty_array', 99, 2 );
	
	// Add custom card view
	add_action( 'admin_head-edit.php', 'jnbcoffee_entry_card_styles' );
	add_action( 'admin_head-edit.php', 'jnbcoffee_entry_card_scripts' );
}

/* ---- Entry Card Styles ---- */
function jnbcoffee_entry_card_styles() {
	$screen = get_current_screen();
	if ( ! $screen || $screen->post_type !== 'jnb_entry' ) {
		return;
	}
	?>
	<style>
		/* Hide default table */
		.wp-list-table { display: none !important; }
		
		/* Card container */
		.jnb-entry-cards-container {
			display: grid;
			grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
			gap: 20px;
			padding: 20px 0;
		}
		
		/* Individual card */
		.jnb-entry-card {
			background: #fff;
			border: 1px solid #e0e0e0;
			border-radius: 12px;
			padding: 20px;
			box-shadow: 0 2px 8px rgba(0,0,0,0.04);
			transition: all 0.3s ease;
		}
		
		.jnb-entry-card:hover {
			box-shadow: 0 4px 16px rgba(0,0,0,0.08);
			transform: translateY(-2px);
		}
		
		/* Card header */
		.jnb-entry-card-header {
			display: flex;
			justify-content: space-between;
			align-items: flex-start;
			margin-bottom: 16px;
			padding-bottom: 12px;
			border-bottom: 1px solid #f0f0f0;
		}
		
		.jnb-entry-card-title {
			font-size: 16px;
			font-weight: 700;
			color: #1d2327;
			margin: 0;
		}
		
		.jnb-entry-card-ref {
			background: #7a3a3a;
			color: #fff;
			padding: 4px 10px;
			border-radius: 4px;
			font-size: 11px;
			font-weight: 600;
		}
		
		/* Card body */
		.jnb-entry-card-body {
			margin-bottom: 16px;
		}
		
		.jnb-entry-card-field {
			display: flex;
			margin-bottom: 8px;
			font-size: 13px;
		}
		
		.jnb-entry-card-field-label {
			font-weight: 600;
			color: #666;
			width: 80px;
			flex-shrink: 0;
		}
		
		.jnb-entry-card-field-value {
			color: #333;
			flex: 1;
		}
		
		/* Status badge */
		.jnb-entry-status-badge {
			display: inline-block;
			padding: 4px 12px;
			border-radius: 12px;
			font-size: 11px;
			font-weight: 600;
			text-transform: uppercase;
		}
		
		.jnb-entry-status-badge.new {
			background: #e3f2fd;
			color: #1976d2;
		}
		
		.jnb-entry-status-badge.processed {
			background: #e8f5e9;
			color: #388e3c;
		}
		
		.jnb-entry-status-badge.pending {
			background: #fff3e0;
			color: #f57c00;
		}
		
		/* Card actions */
		.jnb-entry-card-actions {
			display: flex;
			gap: 8px;
			flex-wrap: wrap;
			padding-top: 12px;
			border-top: 1px solid #f0f0f0;
		}
		
		.jnb-entry-card-actions .button {
			flex: 1;
			min-width: 80px;
			padding: 8px 12px;
			font-size: 12px;
			text-align: center;
		}
		
		/* Expanded details */
		.jnb-entry-card-expanded {
			display: none;
			margin-top: 16px;
			padding-top: 16px;
			border-top: 1px solid #f0f0f0;
		}
		
		.jnb-entry-card-expanded.show {
			display: block;
		}
		
		.jnb-entry-card-expanded h4 {
			margin: 0 0 12px;
			font-size: 14px;
			color: #7a3a3a;
		}
		
		.jnb-entry-card-expanded pre {
			background: #f9f9f9;
			padding: 12px;
			border-radius: 6px;
			font-size: 11px;
			overflow-x: auto;
			margin: 0;
		}
		
		/* Search and filters */
		.jnb-entry-filters {
			display: flex;
			gap: 12px;
			margin-bottom: 20px;
			flex-wrap: wrap;
			align-items: center;
		}
		
		.jnb-entry-filters input[type="text"],
		.jnb-entry-filters select {
			padding: 8px 12px;
			border: 1.5px solid #d0d0d0;
			border-radius: 6px;
			font-size: 14px;
		}
		
		/* Empty state */
		.jnb-entry-empty {
			text-align: center;
			padding: 60px 20px;
			color: #666;
		}
		
		.jnb-entry-empty-icon {
			font-size: 64px;
			margin-bottom: 16px;
		}
		
		.jnb-entry-empty h3 {
			margin: 0 0 8px;
			font-size: 20px;
			color: #333;
		}
	</style>
	<?php
}

/* ---- Entry Card Scripts ---- */
function jnbcoffee_entry_card_scripts() {
	$screen = get_current_screen();
	if ( ! $screen || $screen->post_type !== 'jnb_entry' ) {
		return;
	}
	?>
	<script>
	jQuery(document).ready(function($){
		// Replace table with cards
		$('.wrap h1').after(`
			<div class="jnb-entry-filters">
				<input type="text" id="jnb-entry-search" placeholder="Search name, email, reference..." style="flex:1;max-width:300px;">
				<select id="jnb-entry-filter-form">
					<option value="">All Forms</option>
					<option value="contact">Contact</option>
					<option value="franchise">Franchise</option>
					<option value="training">Training</option>
					<option value="event">Event Booking</option>
				</select>
				<select id="jnb-entry-filter-status">
					<option value="">All Status</option>
					<option value="new">New</option>
					<option value="processed">Processed</option>
					<option value="pending">Pending</option>
				</select>
				<button type="button" class="button" id="jnb-entry-filter-btn">Filter</button>
				<button type="button" class="button" id="jnb-entry-reset-btn">Reset</button>
			</div>
			<div class="jnb-entry-cards-container" id="jnb-entry-cards"></div>
		`);
		
		// Hide original table
		$('.wp-list-table').hide();
		
		// Load entries
		jnbLoadEntries();
		
		// Filter handlers
		$('#jnb-entry-filter-btn').on('click', jnbLoadEntries);
		$('#jnb-entry-reset-btn').on('click', function(){
			$('#jnb-entry-search').val('');
			$('#jnb-entry-filter-form').val('');
			$('#jnb-entry-filter-status').val('');
			jnbLoadEntries();
		});
		
		// Search on enter
		$('#jnb-entry-search').on('keypress', function(e){
			if (e.which === 13) {
				jnbLoadEntries();
			}
		});
		
		function jnbLoadEntries(){
			var search = $('#jnb-entry-search').val();
			var form = $('#jnb-entry-filter-form').val();
			var status = $('#jnb-entry-filter-status').val();
			
			$.ajax({
				url: ajaxurl,
				type: 'POST',
				data: {
					action: 'jnb_get_entries_cards',
					search: search,
					form: form,
					status: status,
					nonce: '<?php echo wp_create_nonce('jnb_entry_cards'); ?>'
				},
				success: function(response){
					if (response.success) {
						$('#jnb-entry-cards').html(response.data.html);
					}
				}
			});
		}
	});
	
	// Card interactions
	jQuery(document).on('click', '.jnb-entry-card-expand', function(){
		var $card = jQuery(this).closest('.jnb-entry-card');
		$card.find('.jnb-entry-card-expanded').toggleClass('show');
		jQuery(this).text(jQuery(this).text() === 'Show Details' ? 'Hide Details' : 'Show Details');
	});
	
	jQuery(document).on('click', '.jnb-entry-card-qr', function(){
		var url = jQuery(this).data('url');
		var name = jQuery(this).data('name');
		var ref = jQuery(this).data('ref');
		jnbQRDownload(url, name, ref);
	});
	
	jQuery(document).on('click', '.jnb-entry-card-verify', function(){
		var url = jQuery(this).data('url');
		window.open(url, '_blank');
	});
	
	jQuery(document).on('click', '.jnb-entry-card-copy', function(){
		var url = jQuery(this).data('url');
		navigator.clipboard.writeText(url).then(function(){
			alert('URL copied to clipboard!');
		});
	});
	
	jQuery(document).on('click', '.jnb-entry-card-delete', function(){
		if (!confirm('Delete this entry?')) return;
		var id = jQuery(this).data('id');
		jQuery.ajax({
			url: ajaxurl,
			type: 'POST',
			data: {
				action: 'jnb_delete_entry_card',
				id: id,
				nonce: '<?php echo wp_create_nonce('jnb_entry_cards'); ?>'
			},
			success: function(response){
				if (response.success) {
					location.reload();
				}
			}
		});
	});
	
	jQuery(document).on('change', '.jnb-entry-status-select', function(){
		var id = jQuery(this).data('id');
		var status = jQuery(this).val();
		jQuery.ajax({
			url: ajaxurl,
			type: 'POST',
			data: {
				action: 'jnb_update_entry_status',
				id: id,
				status: status,
				nonce: '<?php echo wp_create_nonce('jnb_entry_cards'); ?>'
			},
			success: function(response){
				if (response.success) {
					// Update badge
					jQuery(this).closest('.jnb-entry-card').find('.jnb-entry-status-badge')
						.removeClass('new processed pending')
						.addClass(status)
						.text(status.charAt(0).toUpperCase() + status.slice(1));
				}
			}
		});
	});
	</script>
	<?php
}

/* ---- AJAX: Get Entries as Cards ---- */
add_action( 'wp_ajax_jnb_get_entries_cards', 'jnbcoffee_get_entries_cards' );
function jnbcoffee_get_entries_cards() {
	if ( ! wp_verify_nonce( $_POST['nonce'] ?? '', 'jnb_entry_cards' ) ) {
		wp_send_json_error();
	}
	
	$search = sanitize_text_field( $_POST['search'] ?? '' );
	$form = sanitize_key( $_POST['form'] ?? '' );
	$status = sanitize_key( $_POST['status'] ?? '' );
	
	$args = array(
		'post_type' => 'jnb_entry',
		'posts_per_page' => -1,
		'post_status' => 'any',
		'orderby' => 'date',
		'order' => 'DESC',
		'suppress_filters' => true
	);
	
	$meta_query = array();
	if ( $search ) {
		$meta_query[] = array(
			'relation' => 'OR',
			array( 'key' => '_entry_reference', 'value' => $search, 'compare' => 'LIKE' ),
			array( 'key' => '_entry_email', 'value' => $search, 'compare' => 'LIKE' ),
			array( 'key' => '_entry_data', 'value' => $search, 'compare' => 'LIKE' ),
		);
	}
	
	if ( $form ) {
		$meta_query[] = array( 'key' => '_entry_form', 'value' => $form, 'compare' => '=' );
	}
	
	if ( $status ) {
		$meta_query[] = array( 'key' => '_entry_status', 'value' => $status, 'compare' => '=' );
	}
	
	if ( $meta_query ) {
		if ( count( $meta_query ) > 1 ) {
			$meta_query['relation'] = 'AND';
		}
		$args['meta_query'] = $meta_query;
	}
	
	$entries = get_posts( $args );
	
	ob_start();
	
	if ( empty( $entries ) ) {
		?>
		<div class="jnb-entry-empty">
			<div class="jnb-entry-empty-icon">📭</div>
			<h3>No entries found</h3>
			<p>Try adjusting your search or filters</p>
		</div>
		<?php
	} else {
		foreach ( $entries as $entry ) {
			$data = get_post_meta( $entry->ID, '_entry_data', true );
			$ref = get_post_meta( $entry->ID, '_entry_reference', true );
			$form = get_post_meta( $entry->ID, '_entry_form', true );
			$email = get_post_meta( $entry->ID, '_entry_email', true );
			$status = get_post_meta( $entry->ID, '_entry_status', true ) ?: 'new';
			$mail_status = get_post_meta( $entry->ID, '_entry_mail_status', true ) ?: 'pending';
			$mail_label = 'saved_only' === $mail_status ? 'Saved in Admin' : ucfirst( $mail_status );
			$verify_url = $ref ? home_url( '/verify/' . rawurlencode( $ref ) . '/' ) : '';
			$name = is_array( $data ) && isset( $data['name'] ) ? $data['name'] : get_the_title( $entry->ID );
			$phone = is_array( $data ) && isset( $data['phone'] ) ? $data['phone'] : '';
			$message = is_array( $data ) && isset( $data['message'] ) ? $data['message'] : '';
			$level = is_array( $data ) && isset( $data['level'] ) ? $data['level'] : '';
			$date = get_the_date( 'Y-m-d H:i', $entry->ID );
			
			?>
			<div class="jnb-entry-card" data-id="<?php echo intval( $entry->ID ); ?>">
				<div class="jnb-entry-card-header">
					<h3 class="jnb-entry-card-title"><?php echo esc_html( $name ); ?></h3>
					<span class="jnb-entry-card-ref"><?php echo esc_html( $ref ); ?></span>
				</div>
				
				<div class="jnb-entry-card-body">
					<div class="jnb-entry-card-field">
						<span class="jnb-entry-card-field-label">Form:</span>
						<span class="jnb-entry-card-field-value"><?php echo esc_html( $form ); ?></span>
					</div>
					<div class="jnb-entry-card-field">
						<span class="jnb-entry-card-field-label">Email:</span>
						<span class="jnb-entry-card-field-value"><?php echo esc_html( $email ); ?></span>
					</div>
					<?php if ( $phone ) : ?>
					<div class="jnb-entry-card-field">
						<span class="jnb-entry-card-field-label">Phone:</span>
						<span class="jnb-entry-card-field-value"><?php echo esc_html( $phone ); ?></span>
					</div>
					<?php endif; ?>
					<div class="jnb-entry-card-field">
						<span class="jnb-entry-card-field-label">Date:</span>
						<span class="jnb-entry-card-field-value"><?php echo esc_html( $date ); ?></span>
					</div>
					<div class="jnb-entry-card-field">
						<span class="jnb-entry-card-field-label">Status:</span>
						<span class="jnb-entry-card-field-value">
							<span class="jnb-entry-status-badge <?php echo esc_attr( $status ); ?>"><?php echo esc_html( ucfirst( $status ) ); ?></span>
						</span>
					</div>
					<div class="jnb-entry-card-field">
						<span class="jnb-entry-card-field-label">Mail:</span>
						<span class="jnb-entry-card-field-value">
							<span class="jnb-entry-status-badge <?php echo esc_attr( 'sent' === $mail_status ? 'processed' : 'pending' ); ?>"><?php echo esc_html( $mail_label ); ?></span>
						</span>
					</div>
				</div>
				
				<div class="jnb-entry-card-actions">
					<button type="button" class="button jnb-entry-card-expand">Show Details</button>
					<button type="button" class="button jnb-entry-card-qr" data-url="<?php echo esc_url( $verify_url ); ?>" data-name="<?php echo esc_attr( $name ); ?>" data-ref="<?php echo esc_attr( $ref ); ?>">Download QR</button>
					<?php if ( $verify_url ) : ?>
					<button type="button" class="button jnb-entry-card-verify" data-url="<?php echo esc_url( $verify_url ); ?>">Verify</button>
					<?php endif; ?>
					<button type="button" class="button jnb-entry-card-copy" data-url="<?php echo esc_url( $verify_url ); ?>">Copy URL</button>
					<button type="button" class="button jnb-entry-card-delete" data-id="<?php echo intval( $entry->ID ); ?>" style="color:#d32f2f;">Delete</button>
				</div>
				
				<div class="jnb-entry-card-expanded">
					<h4>Full Details</h4>
					<div class="jnb-entry-card-field">
						<span class="jnb-entry-card-field-label">Level:</span>
						<span class="jnb-entry-card-field-value"><?php echo esc_html( $level ); ?></span>
					</div>
					<?php if ( $message ) : ?>
					<div class="jnb-entry-card-field">
						<span class="jnb-entry-card-field-label">Message:</span>
						<span class="jnb-entry-card-field-value"><?php echo esc_html( $message ); ?></span>
					</div>
					<?php endif; ?>
					
					<h4>Raw Data</h4>
					<pre><?php echo esc_html( print_r( $data, true ) ); ?></pre>
				</div>
			</div>
			<?php
		}
	}
	
	$html = ob_get_clean();
	wp_send_json_success( array( 'html' => $html ) );
}

/* ---- AJAX: Update Entry Status ---- */
add_action( 'wp_ajax_jnb_update_entry_status', 'jnbcoffee_update_entry_status' );
function jnbcoffee_update_entry_status() {
	if ( ! wp_verify_nonce( $_POST['nonce'] ?? '', 'jnb_entry_cards' ) ) {
		wp_send_json_error();
	}
	
	$id = intval( $_POST['id'] ?? 0 );
	$status = sanitize_key( $_POST['status'] ?? '' );
	
	if ( $id && $status ) {
		update_post_meta( $id, '_entry_status', $status );
		wp_send_json_success();
	}
	
	wp_send_json_error();
}

/* ---- AJAX: Delete Entry ---- */
add_action( 'wp_ajax_jnb_delete_entry_card', 'jnbcoffee_delete_entry_card' );
function jnbcoffee_delete_entry_card() {
	if ( ! wp_verify_nonce( $_POST['nonce'] ?? '', 'jnb_entry_cards' ) ) {
		wp_send_json_error();
	}
	
	$id = intval( $_POST['id'] ?? 0 );
	
	if ( $id ) {
		wp_delete_post( $id, true );
		wp_send_json_success();
	}
	
	wp_send_json_error();
}
