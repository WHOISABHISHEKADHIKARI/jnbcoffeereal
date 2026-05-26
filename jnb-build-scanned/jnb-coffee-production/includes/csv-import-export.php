<?php
/**
 * CSV Import/Export System
 * For certificates and entries
 *
 * @package jnbcoffee
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---- CSV Export for Certificates ---- */
add_action( 'admin_menu', 'jnbcoffee_csv_export_menu' );
function jnbcoffee_csv_export_menu() {
	add_submenu_page(
		'jnbcoffee-certs',
		'Export Certificates',
		'Export CSV',
		'manage_options',
		'jnb-cert-csv-export',
		'jnbcoffee_render_cert_csv_export'
	);
}

function jnbcoffee_render_cert_csv_export() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Access denied' );
	}
	
	// Handle export
	if ( isset( $_POST['jnb_export_nonce'] ) && wp_verify_nonce( $_POST['jnb_export_nonce'], 'jnb_cert_export' ) ) {
		$profession = isset( $_POST['profession'] ) ? sanitize_text_field( $_POST['profession'] ) : '';
		
		$args = array(
			'post_type' => 'certificate',
			'posts_per_page' => -1,
			'post_status' => 'any',
			'orderby' => 'title',
			'order' => 'ASC',
			'suppress_filters' => true
		);
		
		if ( $profession ) {
			$args['meta_query'] = array(
				array( 'key' => '_jnb_cert_joined_as', 'value' => $profession, 'compare' => '=' )
			);
		}
		
		$certificates = get_posts( $args );
		
		// Generate CSV
		$csv = fopen( 'php://output', 'w' );
		header( 'Content-Type: text/csv' );
		header( 'Content-Disposition: attachment; filename=jnb_certificates_' . date( 'Y-m-d' ) . '.csv' );
		header( 'Pragma: no-cache' );
		header( 'Expires: 0' );
		
		// Header row
		fputcsv( $csv, array( 'Reference', 'Full Name', 'Gender', 'Joined As', 'Duration', 'Start Date', 'End Date', 'Status', 'Visible', 'Verify Link' ) );
		
		// Data rows
		foreach ( $certificates as $cert ) {
			$ref = get_post_meta( $cert->ID, '_jnb_cert_reference', true );
			$name = get_post_meta( $cert->ID, '_jnb_cert_full_name', true );
			$gender = get_post_meta( $cert->ID, '_jnb_cert_gender', true );
			$joined = get_post_meta( $cert->ID, '_jnb_cert_joined_as', true );
			$duration = get_post_meta( $cert->ID, '_jnb_cert_duration', true );
			$start = get_post_meta( $cert->ID, '_jnb_cert_start_date', true );
			$end = get_post_meta( $cert->ID, '_jnb_cert_end_date', true );
			$status = get_post_meta( $cert->ID, '_jnb_cert_status', true );
			$visible = get_post_meta( $cert->ID, '_jnb_cert_visible', true );
			$verify_link = home_url( '/verify/' . rawurlencode( $ref ) . '/' );
			
			fputcsv( $csv, array( $ref, $name, $gender, $joined, $duration, $start, $end, $status, $visible ? 'Yes' : 'No', $verify_link ) );
		}
		
		fclose( $csv );
		exit;
	}
	
	// Get available professions
	$professions = array();
	$certs = get_posts( array( 'post_type' => 'certificate', 'posts_per_page' => -1, 'fields' => 'ids', 'suppress_filters' => true ) );
	foreach ( $certs as $cert_id ) {
		$joined = get_post_meta( $cert_id, '_jnb_cert_joined_as', true );
		if ( $joined && ! in_array( $joined, $professions, true ) ) {
			$professions[] = $joined;
		}
	}
	
	?>
	<div class="wrap">
		<h1>Export Certificates to CSV</h1>
		
		<form method="post">
			<?php wp_nonce_field( 'jnb_cert_export', 'jnb_export_nonce' ); ?>
			
			<table class="form-table">
				<tr>
					<th scope="row">Filter by Profession</th>
					<td>
						<select name="profession" class="regular-text">
							<option value="">All Professions</option>
							<?php foreach ( $professions as $prof ) : ?>
								<option value="<?php echo esc_attr( $prof ); ?>"><?php echo esc_html( $prof ); ?></option>
							<?php endforeach; ?>
						</select>
						<p class="description">Leave empty to export all certificates</p>
					</td>
				</tr>
			</table>
			
			<p class="submit">
				<button type="submit" class="button button-primary">Download CSV</button>
			</p>
		</form>
	</div>
	<?php
}

/* ---- CSV Import for Certificates ---- */
add_action( 'admin_menu', 'jnbcoffee_csv_import_menu' );
function jnbcoffee_csv_import_menu() {
	add_submenu_page(
		'jnbcoffee-certs',
		'Import Certificates',
		'Import CSV',
		'manage_options',
		'jnb-cert-csv-import',
		'jnbcoffee_render_cert_csv_import'
	);
}

function jnbcoffee_render_cert_csv_import() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Access denied' );
	}
	
	$message = '';
	
	// Handle import
	if ( isset( $_POST['jnb_import_nonce'] ) && wp_verify_nonce( $_POST['jnb_import_nonce'], 'jnb_cert_import' ) ) {
		if ( isset( $_FILES['csv_file'] ) && $_FILES['csv_file']['error'] === UPLOAD_ERR_OK ) {
			$file = $_FILES['csv_file'];
			$file_ext = strtolower( pathinfo( $file['name'], PATHINFO_EXTENSION ) );
			
			if ( $file_ext !== 'csv' ) {
				$message = '<div class="notice notice-error"><p>Please upload a CSV file.</p></div>';
			} else {
				$handle = fopen( $file['tmp_name'], 'r' );
				$header = fgetcsv( $handle ); // Skip header
				
				$success_count = 0;
				$error_count = 0;
				$skip_count = 0;
				
				while ( ( $row = fgetcsv( $handle ) ) !== false ) {
					// Expected columns: Reference, Full Name, Gender, Joined As, Duration, Start Date, End Date, Status, Visible
					if ( count( $row ) < 9 ) {
						$error_count++;
						continue;
					}
					
					$ref = sanitize_text_field( $row[0] );
					$name = sanitize_text_field( $row[1] );
					$gender = sanitize_text_field( $row[2] );
					$joined = sanitize_text_field( $row[3] );
					$duration = sanitize_text_field( $row[4] );
					$start = sanitize_text_field( $row[5] );
					$end = sanitize_text_field( $row[6] );
					$status = sanitize_text_field( $row[7] );
					$visible = strtolower( $row[8] ) === 'yes' ? 1 : 0;
					
					// Check if certificate already exists
					$existing = get_posts( array(
						'post_type' => 'certificate',
						'meta_key' => '_jnb_cert_reference',
						'meta_value' => $ref,
						'posts_per_page' => 1,
						'fields' => 'ids',
						'suppress_filters' => true
					) );
					
					if ( ! empty( $existing ) ) {
						$skip_count++;
						continue;
					}
					
					// Create certificate
					$post_id = wp_insert_post( array(
						'post_type' => 'certificate',
						'post_title' => $name,
						'post_status' => 'publish'
					) );
					
					if ( ! is_wp_error( $post_id ) ) {
						update_post_meta( $post_id, '_jnb_cert_full_name', $name );
						update_post_meta( $post_id, '_jnb_cert_reference', $ref );
						update_post_meta( $post_id, '_jnb_cert_gender', $gender );
						update_post_meta( $post_id, '_jnb_cert_joined_as', $joined );
						update_post_meta( $post_id, '_jnb_cert_duration', $duration );
						update_post_meta( $post_id, '_jnb_cert_start_date', $start );
						update_post_meta( $post_id, '_jnb_cert_end_date', $end );
						update_post_meta( $post_id, '_jnb_cert_status', $status );
						update_post_meta( $post_id, '_jnb_cert_visible', $visible );
						update_post_meta( $post_id, '_jnb_cert_verify_link', home_url( '/verify/' . rawurlencode( $ref ) . '/' ) );
						
						$success_count++;
					} else {
						$error_count++;
					}
				}
				
				fclose( $handle );
				
				$message = '<div class="notice notice-success"><p>Import completed: ' . $success_count . ' successful, ' . $error_count . ' failed, ' . $skip_count . ' skipped (duplicates)</p></div>';
			}
		} else {
			$message = '<div class="notice notice-error"><p>Please upload a CSV file.</p></div>';
		}
	}
	
	?>
	<div class="wrap">
		<h1>Import Certificates from CSV</h1>
		<?php echo $message; ?>
		
		<div class="jnb-import-instructions" style="background: #f9f9f9; padding: 20px; border-radius: 6px; margin-bottom: 20px;">
			<h3>CSV Format Instructions</h3>
			<p>Your CSV file should have the following columns in this order:</p>
			<code>Reference, Full Name, Gender, Joined As, Duration, Start Date, End Date, Status, Visible</code>
			
			<p><strong>Example row:</strong></p>
			<code>JNB-ABC123,John Doe,Male,Barista Training,2 Months,2024-01-01,2024-03-01,Valid,Yes</code>
			
			<p><strong>Notes:</strong></p>
			<ul>
				<li>Reference will be auto-generated if left empty</li>
				<li>Status options: Valid, Expired, Revoked</li>
				<li>Visible options: Yes, No</li>
				<li>Duplicates will be skipped</li>
			</ul>
		</div>
		
		<form method="post" enctype="multipart/form-data">
			<?php wp_nonce_field( 'jnb_cert_import', 'jnb_import_nonce' ); ?>
			
			<table class="form-table">
				<tr>
					<th scope="row">Upload CSV File</th>
					<td>
						<input type="file" name="csv_file" accept=".csv" required>
						<p class="description">Maximum file size: 10MB</p>
					</td>
				</tr>
			</table>
			
			<p class="submit">
				<button type="submit" class="button button-primary">Import CSV</button>
			</p>
		</form>
	</div>
	<?php
}

/* ---- CSV Export for Entries ---- */
add_action( 'admin_menu', 'jnbcoffee_entry_csv_export_menu' );
function jnbcoffee_entry_csv_export_menu() {
	add_submenu_page(
		'jnbcoffee-management',
		'Export Entries',
		'Export Entries CSV',
		'manage_options',
		'jnb-entry-csv-export',
		'jnbcoffee_render_entry_csv_export'
	);
}

function jnbcoffee_render_entry_csv_export() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Access denied' );
	}
	
	// Handle export
	if ( isset( $_POST['jnb_export_nonce'] ) && wp_verify_nonce( $_POST['jnb_export_nonce'], 'jnb_entry_export' ) ) {
		$form_type = isset( $_POST['form_type'] ) ? sanitize_key( $_POST['form_type'] ) : '';
		$date_from = isset( $_POST['date_from'] ) ? sanitize_text_field( $_POST['date_from'] ) : '';
		$date_to = isset( $_POST['date_to'] ) ? sanitize_text_field( $_POST['date_to'] ) : '';
		
		$args = array(
			'post_type' => 'jnb_entry',
			'posts_per_page' => -1,
			'post_status' => 'any',
			'orderby' => 'date',
			'order' => 'DESC',
			'suppress_filters' => true
		);
		
		$meta_query = array();
		
		if ( $form_type ) {
			$meta_query[] = array( 'key' => '_entry_form', 'value' => $form_type, 'compare' => '=' );
		}
		
		if ( $date_from ) {
			$meta_query[] = array(
				'key' => '_entry_date',
				'value' => $date_from,
				'compare' => '>='
			);
		}
		
		if ( $date_to ) {
			$meta_query[] = array(
				'key' => '_entry_date',
				'value' => $date_to,
				'compare' => '<='
			);
		}
		
		if ( $meta_query ) {
			$args['meta_query'] = $meta_query;
		}
		
		$entries = get_posts( $args );
		
		// Generate CSV
		$csv = fopen( 'php://output', 'w' );
		header( 'Content-Type: text/csv' );
		header( 'Content-Disposition: attachment; filename=jnb_entries_' . date( 'Y-m-d' ) . '.csv' );
		header( 'Pragma: no-cache' );
		header( 'Expires: 0' );
		
		// Header row
		fputcsv( $csv, array( 'Reference', 'Name', 'Email', 'Phone', 'Form Type', 'Date', 'Status' ) );
		
		// Data rows
		foreach ( $entries as $entry ) {
			$ref = get_post_meta( $entry->ID, '_entry_reference', true );
			$data = get_post_meta( $entry->ID, '_entry_data', true );
			$name = is_array( $data ) && isset( $data['name'] ) ? $data['name'] : get_the_title( $entry->ID );
			$email = is_array( $data ) && isset( $data['email'] ) ? $data['email'] : '';
			$phone = is_array( $data ) && isset( $data['phone'] ) ? $data['phone'] : '';
			$form = get_post_meta( $entry->ID, '_entry_form', true );
			$status = get_post_meta( $entry->ID, '_entry_status', true );
			
			fputcsv( $csv, array( $ref, $name, $email, $phone, $form, get_the_date( 'Y-m-d H:i', $entry->ID ), $status ) );
		}
		
		fclose( $csv );
		exit;
	}
	
	?>
	<div class="wrap">
		<h1>Export Form Entries to CSV</h1>
		
		<form method="post">
			<?php wp_nonce_field( 'jnb_entry_export', 'jnb_export_nonce' ); ?>
			
			<table class="form-table">
				<tr>
					<th scope="row">Filter by Form Type</th>
					<td>
						<select name="form_type" class="regular-text">
							<option value="">All Forms</option>
							<option value="contact">Contact</option>
							<option value="franchise">Franchise</option>
							<option value="training">Training</option>
							<option value="event">Event Booking</option>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row">Date Range</th>
					<td>
						<input type="date" name="date_from" class="regular-text"> to
						<input type="date" name="date_to" class="regular-text">
						<p class="description">Optional: filter by date range</p>
					</td>
				</tr>
			</table>
			
			<p class="submit">
				<button type="submit" class="button button-primary">Download CSV</button>
			</p>
		</form>
	</div>
	<?php
}

/* ---- CSV Import for Entries ---- */
add_action( 'admin_menu', 'jnbcoffee_entry_csv_import_menu' );
function jnbcoffee_entry_csv_import_menu() {
	add_submenu_page(
		'jnbcoffee-management',
		'Import Entries',
		'Import Entries CSV',
		'manage_options',
		'jnb-entry-csv-import',
		'jnbcoffee_render_entry_csv_import'
	);
}

function jnbcoffee_render_entry_csv_import() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Access denied' );
	}
	
	$message = '';
	
	// Handle import
	if ( isset( $_POST['jnb_import_nonce'] ) && wp_verify_nonce( $_POST['jnb_import_nonce'], 'jnb_entry_import' ) ) {
		if ( isset( $_FILES['csv_file'] ) && $_FILES['csv_file']['error'] === UPLOAD_ERR_OK ) {
			$file = $_FILES['csv_file'];
			$file_ext = strtolower( pathinfo( $file['name'], PATHINFO_EXTENSION ) );
			
			if ( $file_ext !== 'csv' ) {
				$message = '<div class="notice notice-error"><p>Please upload a CSV file.</p></div>';
			} else {
				$handle = fopen( $file['tmp_name'], 'r' );
				$header = fgetcsv( $handle ); // Skip header
				
				$success_count = 0;
				$error_count = 0;
				
				while ( ( $row = fgetcsv( $handle ) ) !== false ) {
					// Expected columns: Reference, Name, Email, Phone, Form Type, Date, Status
					if ( count( $row ) < 5 ) {
						$error_count++;
						continue;
					}
					
					$ref = sanitize_text_field( $row[0] );
					$name = sanitize_text_field( $row[1] );
					$email = sanitize_email( $row[2] );
					$phone = sanitize_text_field( $row[3] );
					$form_type = sanitize_key( $row[4] );
					
					// Create entry
					$post_id = wp_insert_post( array(
						'post_type' => 'jnb_entry',
						'post_title' => $name,
						'post_status' => 'publish'
					) );
					
					if ( ! is_wp_error( $post_id ) ) {
						$data = array(
							'name' => $name,
							'email' => $email,
							'phone' => $phone,
							'form_type' => $form_type
						);
						
						update_post_meta( $post_id, '_entry_reference', $ref );
						update_post_meta( $post_id, '_entry_data', $data );
						update_post_meta( $post_id, '_entry_email', $email );
						update_post_meta( $post_id, '_entry_form', $form_type );
						update_post_meta( $post_id, '_entry_status', 'new' );
						
						$success_count++;
					} else {
						$error_count++;
					}
				}
				
				fclose( $handle );
				
				$message = '<div class="notice notice-success"><p>Import completed: ' . $success_count . ' successful, ' . $error_count . ' failed</p></div>';
			}
		} else {
			$message = '<div class="notice notice-error"><p>Please upload a CSV file.</p></div>';
		}
	}
	
	?>
	<div class="wrap">
		<h1>Import Form Entries from CSV</h1>
		<?php echo $message; ?>
		
		<div class="jnb-import-instructions" style="background: #f9f9f9; padding: 20px; border-radius: 6px; margin-bottom: 20px;">
			<h3>CSV Format Instructions</h3>
			<p>Your CSV file should have the following columns in this order:</p>
			<code>Reference, Name, Email, Phone, Form Type</code>
			
			<p><strong>Example row:</strong></p>
			<code>ENT-001,John Doe,john@example.com,977-1234567,contact</code>
			
			<p><strong>Form Type options:</strong></p>
			<ul>
				<li>contact</li>
				<li>franchise</li>
				<li>training</li>
				<li>event</li>
			</ul>
		</div>
		
		<form method="post" enctype="multipart/form-data">
			<?php wp_nonce_field( 'jnb_entry_import', 'jnb_import_nonce' ); ?>
			
			<table class="form-table">
				<tr>
					<th scope="row">Upload CSV File</th>
					<td>
						<input type="file" name="csv_file" accept=".csv" required>
						<p class="description">Maximum file size: 10MB</p>
					</td>
				</tr>
			</table>
			
			<p class="submit">
				<button type="submit" class="button button-primary">Import CSV</button>
			</p>
		</form>
	</div>
	<?php
}
