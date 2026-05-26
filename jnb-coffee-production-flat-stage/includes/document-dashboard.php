<?php
/**
 * Document Dashboard System
 * Separate from CV system - for general document management
 *
 * @package jnbcoffee
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---- Register Document Custom Post Type ---- */
add_action( 'init', 'jnbcoffee_register_document_post_type' );
function jnbcoffee_register_document_post_type() {
	$labels = array(
		'name' => 'Documents',
		'singular_name' => 'Document',
		'menu_name' => 'Documents',
		'all_items' => 'All Documents',
		'add_new' => 'Add New',
		'add_new_item' => 'Add New Document',
		'edit_item' => 'Edit Document',
		'new_item' => 'New Document',
		'view_item' => 'View Document',
		'search_items' => 'Search Documents',
		'not_found' => 'No documents found',
		'not_found_in_trash' => 'No documents found in trash',
	);
	
	$args = array(
		'labels' => $labels,
		'public' => true,
		'publicly_queryable' => true,
		'show_ui' => true,
		'show_in_menu' => true,
		'query_var' => true,
		'rewrite' => array( 'slug' => 'documents' ),
		'capability_type' => 'post',
		'has_archive' => true,
		'hierarchical' => false,
		'menu_position' => 30,
		'menu_icon' => 'dashicons-media-document',
		'supports' => array( 'title', 'excerpt' ),
	);
	
	register_post_type( 'jnb_document', $args );
}

/* ---- Document Categories ---- */
add_action( 'init', 'jnbcoffee_register_document_taxonomy' );
function jnbcoffee_register_document_taxonomy() {
	$labels = array(
		'name' => 'Document Categories',
		'singular_name' => 'Document Category',
		'menu_name' => 'Categories',
		'all_items' => 'All Categories',
		'add_new' => 'Add New',
		'add_new_item' => 'Add New Category',
		'edit_item' => 'Edit Category',
		'new_item' => 'New Category',
		'search_items' => 'Search Categories',
		'not_found' => 'No categories found',
	);
	
	$args = array(
		'labels' => $labels,
		'hierarchical' => true,
		'public' => true,
		'show_ui' => true,
		'show_admin_column' => true,
		'query_var' => true,
		'rewrite' => array( 'slug' => 'document-category' ),
	);
	
	register_taxonomy( 'document_category', 'jnb_document', $args );
}

/* ---- Document Meta Boxes ---- */
add_action( 'add_meta_boxes', 'jnbcoffee_document_meta_boxes' );
function jnbcoffee_document_meta_boxes() {
	add_meta_box(
		'jnb_document_details',
		'Document Details',
		'jnbcoffee_document_details_meta_box',
		'jnb_document',
		'normal',
		'high'
	);
	
	add_meta_box(
		'jnb_document_file',
		'Document File',
		'jnbcoffee_document_file_meta_box',
		'jnb_document',
		'normal',
		'high'
	);
}

function jnbcoffee_document_details_meta_box( $post ) {
	wp_nonce_field( 'jnb_document_meta', 'jnb_document_meta_nonce' );
	
	$doc_type = get_post_meta( $post->ID, '_doc_type', true );
	$doc_number = get_post_meta( $post->ID, '_doc_number', true );
	$issue_date = get_post_meta( $post->ID, '_issue_date', true );
	$expiry_date = get_post_meta( $post->ID, '_expiry_date', true );
	$status = get_post_meta( $post->ID, '_doc_status', true );
	$notes = get_post_meta( $post->ID, '_doc_notes', true );
	
	?>
	<table class="form-table">
		<tr>
			<th scope="row">Document Type</th>
			<td>
				<select name="doc_type" id="doc_type" class="regular-text">
					<option value="">— Select Type —</option>
					<option value="certificate" <?php selected( $doc_type, 'certificate' ); ?>>Certificate</option>
					<option value="license" <?php selected( $doc_type, 'license' ); ?>>License</option>
					<option value="permit" <?php selected( $doc_type, 'permit' ); ?>>Permit</option>
					<option value="contract" <?php selected( $doc_type, 'contract' ); ?>>Contract</option>
					<option value="invoice" <?php selected( $doc_type, 'invoice' ); ?>>Invoice</option>
					<option value="receipt" <?php selected( $doc_type, 'receipt' ); ?>>Receipt</option>
					<option value="report" <?php selected( $doc_type, 'report' ); ?>>Report</option>
					<option value="other" <?php selected( $doc_type, 'other' ); ?>>Other</option>
				</select>
			</td>
		</tr>
		<tr>
			<th scope="row">Document Number</th>
			<td>
				<input type="text" name="doc_number" id="doc_number" value="<?php echo esc_attr( $doc_number ); ?>" class="regular-text">
				<p class="description">Unique document identifier</p>
			</td>
		</tr>
		<tr>
			<th scope="row">Issue Date</th>
			<td>
				<input type="date" name="issue_date" id="issue_date" value="<?php echo esc_attr( $issue_date ); ?>" class="regular-text">
			</td>
		</tr>
		<tr>
			<th scope="row">Expiry Date</th>
			<td>
				<input type="date" name="expiry_date" id="expiry_date" value="<?php echo esc_attr( $expiry_date ); ?>" class="regular-text">
				<p class="description">Leave blank if no expiry</p>
			</td>
		</tr>
		<tr>
			<th scope="row">Status</th>
			<td>
				<select name="doc_status" id="doc_status" class="regular-text">
					<option value="active" <?php selected( $status, 'active' ); ?>>Active</option>
					<option value="expired" <?php selected( $status, 'expired' ); ?>>Expired</option>
					<option value="pending" <?php selected( $status, 'pending' ); ?>>Pending</option>
					<option value="revoked" <?php selected( $status, 'revoked' ); ?>>Revoked</option>
				</select>
			</td>
		</tr>
		<tr>
			<th scope="row">Notes</th>
			<td>
				<textarea name="doc_notes" id="doc_notes" rows="4" class="large-text"><?php echo esc_textarea( $notes ); ?></textarea>
			</td>
		</tr>
	</table>
	<?php
}

function jnbcoffee_document_file_meta_box( $post ) {
	$file_id = get_post_meta( $post->ID, '_doc_file_id', true );
	$file_url = $file_id ? wp_get_attachment_url( $file_id ) : '';
	
	?>
	<div class="jnb-document-file-upload">
		<?php if ( $file_url ) : ?>
			<div class="jnb-file-preview" style="padding: 20px; background: #f9f9f9; border-radius: 6px; margin-bottom: 16px;">
				<p><strong>Current File:</strong> <a href="<?php echo esc_url( $file_url ); ?>" target="_blank"><?php echo esc_html( basename( $file_url ) ); ?></a></p>
				<p><input type="hidden" name="doc_file_id" value="<?php echo intval( $file_id ); ?>"></p>
				<button type="button" class="button button-small" id="remove-doc-file">Remove File</button>
			</div>
		<?php else : ?>
			<div class="jnb-upload-zone" style="border: 2px dashed #d0d0d0; border-radius: 8px; padding: 30px; text-align: center; cursor:pointer;">
				<div style="font-size: 48px; color: #bbb; margin-bottom: 12px;">📁</div>
				<p style="margin: 0 0 8px; font-weight: 600; font-size: 14px; color: #333;">Click to upload or drag and drop</p>
				<p style="margin: 0; font-size: 12px; color: #888;">Allowed: PDF, DOC, DOCX, PNG, JPG (Max 10MB)</p>
			</div>
			<input type="hidden" name="doc_file_id" id="doc_file_id" value="">
		<?php endif; ?>
	</div>
	
	<script>
	jQuery(document).ready(function($){
		$('.jnb-upload-zone').on('click', function(){
			var $input = $('<input type="file" accept=".pdf,.doc,.docx,.png,.jpg,.jpeg">');
			$input.on('change', function(){
				if (this.files.length > 0) {
					jnbHandleDocUpload(this.files[0]);
				}
			});
			$input.click();
		});
		
		$('#remove-doc-file').on('click', function(){
			$('input[name="doc_file_id"]').val('');
			$('.jnb-file-preview').remove();
			$('.jnb-upload-zone').show();
		});
		
		function jnbHandleDocUpload(file){
			var formData = new FormData();
			formData.append('file', file);
			formData.append('action', 'jnb_handle_doc_upload');
			formData.append('nonce', '<?php echo wp_create_nonce('jnb_doc_upload'); ?>');
			
			$.ajax({
				url: ajaxurl,
				type: 'POST',
				data: formData,
				processData: false,
				contentType: false,
				success: function(response){
					if (response.success) {
						$('input[name="doc_file_id"]').val(response.data.id);
						location.reload();
					} else {
						alert('Upload failed: ' + response.data);
					}
				},
				error: function(){
					alert('Upload failed. Please try again.');
				}
			});
		}
	});
	</script>
	<?php
}

/* ---- Save Document Meta ---- */
add_action( 'save_post', 'jnbcoffee_save_document_meta', 10, 2 );
function jnbcoffee_save_document_meta( $post_id, $post ) {
	if ( ! isset( $_POST['jnb_document_meta_nonce'] ) || ! wp_verify_nonce( $_POST['jnb_document_meta_nonce'], 'jnb_document_meta' ) ) {
		return;
	}
	
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	
	if ( $post->post_type !== 'jnb_document' ) {
		return;
	}
	
	// Save fields
	update_post_meta( $post_id, '_doc_type', sanitize_text_field( $_POST['doc_type'] ?? '' ) );
	update_post_meta( $post_id, '_doc_number', sanitize_text_field( $_POST['doc_number'] ?? '' ) );
	update_post_meta( $post_id, '_issue_date', sanitize_text_field( $_POST['issue_date'] ?? '' ) );
	update_post_meta( $post_id, '_expiry_date', sanitize_text_field( $_POST['expiry_date'] ?? '' ) );
	update_post_meta( $post_id, '_doc_status', sanitize_text_field( $_POST['doc_status'] ?? 'active' ) );
	update_post_meta( $post_id, '_doc_notes', sanitize_textarea_field( $_POST['doc_notes'] ?? '' ) );
	update_post_meta( $post_id, '_doc_file_id', intval( $_POST['doc_file_id'] ?? 0 ) );
}

/* ---- AJAX: Handle Document Upload ---- */
add_action( 'wp_ajax_jnb_handle_doc_upload', 'jnbcoffee_handle_doc_upload' );
function jnbcoffee_handle_doc_upload() {
	if ( ! wp_verify_nonce( $_POST['nonce'] ?? '', 'jnb_doc_upload' ) ) {
		wp_send_json_error( 'Invalid security token' );
	}
	
	if ( ! current_user_can( 'upload_files' ) ) {
		wp_send_json_error( 'Permission denied' );
	}
	
	$file = $_FILES['file'] ?? null;
	if ( ! $file || $file['error'] !== UPLOAD_ERR_OK ) {
		wp_send_json_error( 'Upload failed' );
	}
	
	// Validate file type
	$allowed_types = array(
		'application/pdf',
		'application/msword',
		'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
		'image/jpeg',
		'image/png',
		'image/jpg'
	);
	
	$finfo = finfo_open( FILEINFO_MIME_TYPE );
	$mime = finfo_file( $finfo, $file['tmp_name'] );
	finfo_close( $finfo );
	
	if ( ! in_array( $mime, $allowed_types, true ) ) {
		wp_send_json_error( 'Invalid file type' );
	}
	
	// Validate file size (max 10MB)
	$max_size = 10 * 1024 * 1024;
	if ( $file['size'] > $max_size ) {
		wp_send_json_error( 'File too large. Maximum size is 10MB.' );
	}
	
	// Upload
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
	
	// Generate metadata
	$attach_data = wp_generate_attachment_metadata( $attach_id, $upload['file'] );
	wp_update_attachment_metadata( $attach_id, $attach_data );
	
	wp_send_json_success( array(
		'id' => $attach_id,
		'url' => wp_get_attachment_url( $attach_id ),
		'name' => basename( $upload['file'] )
	) );
}

/* ---- Document Dashboard Admin Page ---- */
add_action( 'admin_menu', 'jnbcoffee_document_dashboard_menu' );
function jnbcoffee_document_dashboard_menu() {
	add_menu_page(
		'Document Dashboard',
		'Document Dashboard',
		'manage_options',
		'jnb-document-dashboard',
		'jnbcoffee_render_document_dashboard',
		'dashicons-media-document',
		25
	);
}

function jnbcoffee_render_document_dashboard() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Access denied' );
	}
	
	$search = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
	$category = isset( $_GET['cat'] ) ? intval( $_GET['cat'] ) : 0;
	$status = isset( $_GET['status'] ) ? sanitize_key( $_GET['status'] ) : '';
	$paged = isset( $_GET['paged'] ) ? max( 1, intval( $_GET['paged'] ) ) : 1;
	$per_page = 20;
	
	$args = array(
		'post_type' => 'jnb_document',
		'posts_per_page' => $per_page,
		'paged' => $paged,
		'post_status' => 'any',
		'orderby' => 'date',
		'order' => 'DESC',
		'suppress_filters' => true
	);
	
	$meta_query = array();
	$tax_query = array();
	
	if ( $search ) {
		$meta_query[] = array(
			'relation' => 'OR',
			array( 'key' => '_doc_number', 'value' => $search, 'compare' => 'LIKE' ),
			array( 'key' => '_doc_notes', 'value' => $search, 'compare' => 'LIKE' ),
		);
	}
	
	if ( $status ) {
		$meta_query[] = array( 'key' => '_doc_status', 'value' => $status, 'compare' => '=' );
	}
	
	if ( $category ) {
		$tax_query[] = array(
			'taxonomy' => 'document_category',
			'field' => 'term_id',
			'terms' => $category,
		);
	}
	
	if ( $meta_query ) {
		$args['meta_query'] = $meta_query;
	}
	
	if ( $tax_query ) {
		$args['tax_query'] = $tax_query;
	}
	
	$query = new WP_Query( $args );
	
	?>
	<div class="wrap">
		<h1>Document Dashboard</h1>
		
		<div style="display: flex; gap: 12px; margin-bottom: 16px; flex-wrap: wrap; align-items: center;">
			<a href="<?php echo admin_url( 'post-new.php?post_type=jnb_document' ); ?>" class="button button-primary">+ Add New Document</a>
			<a href="<?php echo admin_url( 'admin.php?page=jnb-document-csv-export' ); ?>" class="button">Export CSV</a>
			<a href="<?php echo admin_url( 'admin.php?page=jnb-document-csv-import' ); ?>" class="button">Import CSV</a>
			
			<form method="get" style="display: inline-flex; gap: 8px; margin-left: auto;">
				<input type="hidden" name="page" value="jnb-document-dashboard">
				<input type="text" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="Search documents...">
				<select name="status">
					<option value="">All Status</option>
					<option value="active" <?php selected( $status, 'active' ); ?>>Active</option>
					<option value="expired" <?php selected( $status, 'expired' ); ?>>Expired</option>
					<option value="pending" <?php selected( $status, 'pending' ); ?>>Pending</option>
					<option value="revoked" <?php selected( $status, 'revoked' ); ?>>Revoked</option>
				</select>
				<button type="submit" class="button">Search</button>
			</form>
		</div>
		
		<div class="jnb-documents-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
			<?php if ( $query->have_posts() ) : ?>
				<?php while ( $query->have_posts() ) : $query->the_post(); ?>
					<?php
					$doc_type = get_post_meta( get_the_ID(), '_doc_type', true );
					$doc_number = get_post_meta( get_the_ID(), '_doc_number', true );
					$doc_status = get_post_meta( get_the_ID(), '_doc_status', true );
					$file_id = get_post_meta( get_the_ID(), '_doc_file_id', true );
					$file_url = $file_id ? wp_get_attachment_url( $file_id ) : '';
					?>
					<div class="jnb-document-card" style="background: #fff; border: 1px solid #e0e0e0; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
						<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
							<h3 style="margin: 0; font-size: 16px; font-weight: 700;"><?php the_title(); ?></h3>
							<span class="jnb-status-badge" style="padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 600; text-transform: uppercase; background: <?php echo $doc_status === 'active' ? '#e8f5e9' : '#fff3e0'; ?>; color: <?php echo $doc_status === 'active' ? '#388e3c' : '#f57c00'; ?>;"><?php echo esc_html( $doc_status ); ?></span>
						</div>
						
						<div style="margin-bottom: 12px;">
							<p style="margin: 4px 0; font-size: 13px;"><strong>Type:</strong> <?php echo esc_html( $doc_type ); ?></p>
							<?php if ( $doc_number ) : ?>
								<p style="margin: 4px 0; font-size: 13px;"><strong>Number:</strong> <?php echo esc_html( $doc_number ); ?></p>
							<?php endif; ?>
							<p style="margin: 4px 0; font-size: 13px;"><strong>Date:</strong> <?php echo get_the_date( 'Y-m-d' ); ?></p>
						</div>
						
						<div style="display: flex; gap: 8px; flex-wrap: wrap; padding-top: 12px; border-top: 1px solid #f0f0f0;">
							<?php if ( $file_url ) : ?>
								<a href="<?php echo esc_url( $file_url ); ?>" target="_blank" class="button button-small">View File</a>
							<?php endif; ?>
							<a href="<?php echo get_edit_post_link(); ?>" class="button button-small">Edit</a>
							<a href="<?php echo get_permalink(); ?>" target="_blank" class="button button-small">View</a>
						</div>
					</div>
				<?php endwhile; ?>
			<?php else : ?>
				<div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px; color: #666;">
					<div style="font-size: 64px; margin-bottom: 16px;">📭</div>
					<h3 style="margin: 0 0 8px; font-size: 20px; color: #333;">No documents found</h3>
					<p>Add your first document to get started</p>
				</div>
			<?php endif; ?>
		</div>
		
		<?php if ( $query->max_num_pages > 1 ) : ?>
			<div class="tablenav" style="margin-top: 20px;">
				<div class="tablenav-pages">
					<?php echo paginate_links( array(
						'total' => $query->max_num_pages,
						'current' => $paged,
						'format' => '?paged=%#%&page=jnb-document-dashboard&s=' . urlencode( $search ) . '&status=' . $status
					) ); ?>
				</div>
			</div>
		<?php endif; ?>
		
		<?php wp_reset_postdata(); ?>
	</div>
	<?php
}
