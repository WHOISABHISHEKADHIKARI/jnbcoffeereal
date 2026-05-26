<?php
/**
 * Premium Certificate Import / Export Module.
 *
 * @package jnbcoffee
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', 'jnbcoffee_certificate_operations_menu', 30 );
function jnbcoffee_certificate_operations_menu() {
	// Certificate import/export is embedded into the main Certificates dashboard.
}

function jnbcoffee_cert_export_columns() {
	return array(
		'reference'   => 'Reference',
		'full_name'   => 'Full Name',
		'email'       => 'Email',
		'gender'      => 'Gender',
		'joined_as'   => 'Joined As',
		'duration'    => 'Duration',
		'start_date'  => 'Start Date',
		'end_date'    => 'End Date',
		'status'      => 'Status',
		'visible'     => 'Visibility',
		'verify_link' => 'Verification URL',
		'qr_code'     => 'QR Data',
		'created'     => 'Created Date',
	);
}

function jnbcoffee_cert_column_aliases() {
	return array(
		'reference'  => array( 'reference', 'ref', 'certificate reference', 'reference number', 'certificate id', 'id' ),
		'full_name'  => array( 'full name', 'name', 'student name', 'candidate name', 'recipient', 'recipient name' ),
		'email'      => array( 'email', 'email address', 'recipient email', 'student email' ),
		'gender'     => array( 'gender', 'sex' ),
		'joined_as'  => array( 'joined as', 'course', 'program', 'training', 'profession', 'designation' ),
		'duration'   => array( 'duration', 'course duration', 'training duration' ),
		'start_date' => array( 'start date', 'started', 'from', 'from date', 'begin date' ),
		'end_date'   => array( 'end date', 'ended', 'to', 'to date', 'completion date', 'completed date' ),
		'status'     => array( 'status', 'certificate status', 'validity' ),
		'visible'    => array( 'visible', 'visibility', 'public', 'show', 'show online', 'verification visible' ),
	);
}

function jnbcoffee_cert_normalize_header( $value ) {
	$value = strtolower( trim( (string) $value ) );
	$value = preg_replace( '/[^a-z0-9]+/', ' ', $value );
	return trim( $value );
}

function jnbcoffee_cert_detect_mapping( $headers ) {
	$aliases = jnbcoffee_cert_column_aliases();
	$mapping = array();
	foreach ( $headers as $index => $header ) {
		$clean = jnbcoffee_cert_normalize_header( $header );
		foreach ( $aliases as $field => $names ) {
			if ( in_array( $clean, $names, true ) && ! isset( $mapping[ $field ] ) ) {
				$mapping[ $field ] = $index;
				break;
			}
		}
	}
	return $mapping;
}

function jnbcoffee_cert_truthy( $value ) {
	$value = strtolower( trim( (string) $value ) );
	return in_array( $value, array( '1', 'yes', 'y', 'true', 'public', 'visible', 'show', 'active' ), true ) ? 1 : 0;
}

function jnbcoffee_cert_clean_date( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}
	if ( is_numeric( $value ) && (float) $value > 25569 ) {
		return gmdate( 'Y-m-d', ( (float) $value - 25569 ) * DAY_IN_SECONDS );
	}
	$time = strtotime( $value );
	return $time ? gmdate( 'Y-m-d', $time ) : sanitize_text_field( $value );
}

function jnbcoffee_cert_unique_reference() {
	if ( function_exists( 'jnbcoffee_generate_unique_reference' ) ) {
		return jnbcoffee_generate_unique_reference( 'certificate' );
	}
	for ( $i = 0; $i < 20; $i++ ) {
		$ref = 'JNB-' . strtoupper( wp_generate_password( 8, false, false ) );
		$existing = get_posts( array(
			'post_type'        => 'certificate',
			'meta_key'         => '_jnb_cert_reference',
			'meta_value'       => $ref,
			'posts_per_page'   => 1,
			'fields'           => 'ids',
			'suppress_filters' => true,
		) );
		if ( empty( $existing ) ) {
			return $ref;
		}
	}
	return 'JNB-' . strtoupper( wp_generate_uuid4() );
}

function jnbcoffee_cert_verify_url_for_ref( $ref ) {
	if ( function_exists( 'jnbcoffee_certificate_verify_url' ) ) {
		return jnbcoffee_certificate_verify_url( $ref );
	}
	return home_url( '/verify/' . rawurlencode( sanitize_text_field( $ref ) ) . '/' );
}

function jnbcoffee_cert_parse_delimited_file( $path, $delimiter = ',' ) {
	$rows = array();
	$handle = fopen( $path, 'r' );
	if ( ! $handle ) {
		return $rows;
	}
	while ( ( $row = fgetcsv( $handle, 0, $delimiter ) ) !== false ) {
		$rows[] = $row;
	}
	fclose( $handle );
	return $rows;
}

function jnbcoffee_cert_parse_xlsx_file( $path ) {
	if ( ! class_exists( 'ZipArchive' ) || ! function_exists( 'simplexml_load_string' ) ) {
		return new WP_Error( 'xlsx_unavailable', __( 'XLSX reading is not available on this server. Please save the file as CSV and upload again.', 'jnbcoffee' ) );
	}
	$zip = new ZipArchive();
	if ( true !== $zip->open( $path ) ) {
		return new WP_Error( 'xlsx_open_failed', __( 'The Excel file could not be opened.', 'jnbcoffee' ) );
	}
	$shared = array();
	$shared_xml = $zip->getFromName( 'xl/sharedStrings.xml' );
	if ( $shared_xml ) {
		$xml = simplexml_load_string( $shared_xml );
		if ( $xml ) {
			foreach ( $xml->si as $si ) {
				$text = '';
				if ( isset( $si->t ) ) {
					$text = (string) $si->t;
				} elseif ( isset( $si->r ) ) {
					foreach ( $si->r as $run ) {
						$text .= (string) $run->t;
					}
				}
				$shared[] = $text;
			}
		}
	}
	$sheet = $zip->getFromName( 'xl/worksheets/sheet1.xml' );
	$zip->close();
	if ( ! $sheet ) {
		return new WP_Error( 'xlsx_sheet_missing', __( 'No first worksheet was found in the Excel file.', 'jnbcoffee' ) );
	}
	$xml = simplexml_load_string( $sheet );
	if ( ! $xml ) {
		return new WP_Error( 'xlsx_sheet_invalid', __( 'The first worksheet could not be read.', 'jnbcoffee' ) );
	}
	$rows = array();
	foreach ( $xml->sheetData->row as $row ) {
		$out = array();
		foreach ( $row->c as $cell ) {
			$ref = (string) $cell['r'];
			preg_match( '/^([A-Z]+)/', $ref, $match );
			$col = 0;
			if ( ! empty( $match[1] ) ) {
				$letters = $match[1];
				for ( $i = 0; $i < strlen( $letters ); $i++ ) {
					$col = $col * 26 + ( ord( $letters[ $i ] ) - 64 );
				}
				$col--;
			}
			$value = isset( $cell->v ) ? (string) $cell->v : '';
			if ( 's' === (string) $cell['t'] && isset( $shared[ (int) $value ] ) ) {
				$value = $shared[ (int) $value ];
			}
			$out[ $col ] = $value;
		}
		if ( ! empty( $out ) ) {
			ksort( $out );
			$rows[] = array_values( $out );
		}
	}
	return $rows;
}

function jnbcoffee_cert_parse_import_file( $file ) {
	$name = isset( $file['name'] ) ? sanitize_file_name( $file['name'] ) : '';
	$path = isset( $file['tmp_name'] ) ? $file['tmp_name'] : '';
	$ext  = strtolower( pathinfo( $name, PATHINFO_EXTENSION ) );
	if ( ! $path || ! file_exists( $path ) ) {
		return new WP_Error( 'missing_file', __( 'Please choose a certificate file to import.', 'jnbcoffee' ) );
	}
	if ( 'xlsx' === $ext ) {
		return jnbcoffee_cert_parse_xlsx_file( $path );
	}
	if ( 'tsv' === $ext ) {
		return jnbcoffee_cert_parse_delimited_file( $path, "\t" );
	}
	if ( in_array( $ext, array( 'csv', 'txt', 'xls' ), true ) ) {
		return jnbcoffee_cert_parse_delimited_file( $path, ',' );
	}
	return new WP_Error( 'invalid_type', __( 'Upload CSV, TSV, XLS, or XLSX files only.', 'jnbcoffee' ) );
}

function jnbcoffee_cert_existing_by_ref( $ref ) {
	if ( ! $ref ) {
		return 0;
	}
	$existing = get_posts( array(
		'post_type'        => 'certificate',
		'meta_key'         => '_jnb_cert_reference',
		'meta_value'       => $ref,
		'posts_per_page'   => 1,
		'fields'           => 'ids',
		'suppress_filters' => true,
	) );
	return empty( $existing ) ? 0 : (int) $existing[0];
}

function jnbcoffee_cert_prepare_row( $row, $mapping ) {
	$get = function( $key ) use ( $row, $mapping ) {
		if ( ! isset( $mapping[ $key ] ) ) {
			return '';
		}
		$index = (int) $mapping[ $key ];
		return isset( $row[ $index ] ) ? $row[ $index ] : '';
	};
	$data = array(
		'reference'  => sanitize_text_field( $get( 'reference' ) ),
		'full_name'  => sanitize_text_field( $get( 'full_name' ) ),
		'email'      => sanitize_email( $get( 'email' ) ),
		'gender'     => sanitize_text_field( $get( 'gender' ) ),
		'joined_as'  => sanitize_text_field( $get( 'joined_as' ) ),
		'duration'   => sanitize_text_field( $get( 'duration' ) ),
		'start_date' => jnbcoffee_cert_clean_date( $get( 'start_date' ) ),
		'end_date'   => jnbcoffee_cert_clean_date( $get( 'end_date' ) ),
		'status'     => sanitize_text_field( $get( 'status' ) ),
		'visible'    => jnbcoffee_cert_truthy( $get( 'visible' ) ),
	);
	if ( '' === $data['status'] ) {
		$data['status'] = 'Valid';
	}
	if ( ! isset( $mapping['visible'] ) ) {
		$data['visible'] = 1;
	}
	if ( '' === $data['reference'] ) {
		$data['reference'] = jnbcoffee_cert_unique_reference();
	}
	return $data;
}

function jnbcoffee_cert_validate_row( $data ) {
	$errors = array();
	if ( '' === $data['full_name'] ) {
		$errors[] = __( 'Full Name is required.', 'jnbcoffee' );
	}
	if ( $data['email'] && ! is_email( $data['email'] ) ) {
		$errors[] = __( 'Email is not valid.', 'jnbcoffee' );
	}
	if ( $data['status'] && ! in_array( strtolower( $data['status'] ), array( 'valid', 'expired', 'revoked', 'active', 'inactive' ), true ) ) {
		$errors[] = __( 'Status should be Valid, Expired, or Revoked.', 'jnbcoffee' );
	}
	return $errors;
}

function jnbcoffee_cert_save_from_import( $data, $mode = 'skip' ) {
	$existing_id = jnbcoffee_cert_existing_by_ref( $data['reference'] );
	if ( $existing_id && 'skip' === $mode ) {
		return array( 'status' => 'duplicate', 'id' => $existing_id );
	}
	if ( $existing_id && 'update' === $mode ) {
		$post_id = $existing_id;
		wp_update_post( array( 'ID' => $post_id, 'post_title' => $data['full_name'], 'post_status' => 'publish' ) );
	} else {
		if ( $existing_id && 'new' === $mode ) {
			$data['reference'] = jnbcoffee_cert_unique_reference();
		}
		$post_id = wp_insert_post( array(
			'post_type'   => 'certificate',
			'post_title'  => $data['full_name'],
			'post_status' => 'publish',
		) );
		if ( is_wp_error( $post_id ) ) {
			return array( 'status' => 'error', 'message' => $post_id->get_error_message() );
		}
	}
	$verify_link = jnbcoffee_cert_verify_url_for_ref( $data['reference'] );
	update_post_meta( $post_id, '_jnb_cert_full_name', $data['full_name'] );
	update_post_meta( $post_id, '_jnb_cert_email', $data['email'] );
	update_post_meta( $post_id, '_jnb_cert_reference', $data['reference'] );
	update_post_meta( $post_id, '_jnb_cert_gender', $data['gender'] );
	update_post_meta( $post_id, '_jnb_cert_joined_as', $data['joined_as'] );
	update_post_meta( $post_id, '_jnb_cert_duration', $data['duration'] );
	update_post_meta( $post_id, '_jnb_cert_start_date', $data['start_date'] );
	update_post_meta( $post_id, '_jnb_cert_end_date', $data['end_date'] );
	update_post_meta( $post_id, '_jnb_cert_status', $data['status'] );
	update_post_meta( $post_id, '_jnb_cert_visible', $data['visible'] );
	update_post_meta( $post_id, '_jnb_cert_verify_link', $verify_link );
	update_post_meta( $post_id, '_jnb_cert_qr_code', $verify_link );
	return array( 'status' => $existing_id ? 'updated' : 'created', 'id' => $post_id, 'reference' => $data['reference'] );
}

function jnbcoffee_cert_history_add( $type, $summary ) {
	$history = get_option( 'jnbcoffee_cert_io_history', array() );
	if ( ! is_array( $history ) ) {
		$history = array();
	}
	array_unshift( $history, array(
		'time'    => current_time( 'mysql' ),
		'type'    => sanitize_text_field( $type ),
		'user'    => wp_get_current_user()->display_name,
		'summary' => array_map( 'sanitize_text_field', $summary ),
	) );
	$history = array_slice( $history, 0, 50 );
	update_option( 'jnbcoffee_cert_io_history', $history, false );
}

function jnbcoffee_cert_query_for_export( $filters = array(), $ids = array() ) {
	$args = array(
		'post_type'        => 'certificate',
		'post_status'      => 'any',
		'posts_per_page'   => -1,
		'orderby'          => 'date',
		'order'            => 'DESC',
		'suppress_filters' => true,
	);
	if ( $ids ) {
		$args['post__in'] = array_map( 'absint', $ids );
		$args['orderby']  = 'post__in';
	}
	$meta_query = array();
	foreach ( array( 'joined_as', 'status', 'gender' ) as $field ) {
		if ( ! empty( $filters[ $field ] ) ) {
			$meta_query[] = array( 'key' => '_jnb_cert_' . $field, 'value' => sanitize_text_field( $filters[ $field ] ) );
		}
	}
	if ( ! empty( $filters['search'] ) ) {
		$search = sanitize_text_field( $filters['search'] );
		$meta_query[] = array(
			'relation' => 'OR',
			array( 'key' => '_jnb_cert_full_name', 'value' => $search, 'compare' => 'LIKE' ),
			array( 'key' => '_jnb_cert_reference', 'value' => $search, 'compare' => 'LIKE' ),
			array( 'key' => '_jnb_cert_email', 'value' => $search, 'compare' => 'LIKE' ),
		);
	}
	if ( $meta_query ) {
		$args['meta_query'] = count( $meta_query ) > 1 ? array_merge( array( 'relation' => 'AND' ), $meta_query ) : $meta_query;
	}
	return get_posts( $args );
}

function jnbcoffee_cert_row_for_export( $post ) {
	$ref = get_post_meta( $post->ID, '_jnb_cert_reference', true );
	$url = jnbcoffee_cert_verify_url_for_ref( $ref );
	return array(
		'reference'   => $ref,
		'full_name'   => get_post_meta( $post->ID, '_jnb_cert_full_name', true ) ?: $post->post_title,
		'email'       => get_post_meta( $post->ID, '_jnb_cert_email', true ),
		'gender'      => get_post_meta( $post->ID, '_jnb_cert_gender', true ),
		'joined_as'   => get_post_meta( $post->ID, '_jnb_cert_joined_as', true ),
		'duration'    => get_post_meta( $post->ID, '_jnb_cert_duration', true ),
		'start_date'  => get_post_meta( $post->ID, '_jnb_cert_start_date', true ),
		'end_date'    => get_post_meta( $post->ID, '_jnb_cert_end_date', true ),
		'status'      => get_post_meta( $post->ID, '_jnb_cert_status', true ) ?: 'Valid',
		'visible'     => get_post_meta( $post->ID, '_jnb_cert_visible', true ) ? 'Yes' : 'No',
		'verify_link' => $url,
		'qr_code'     => get_post_meta( $post->ID, '_jnb_cert_qr_code', true ) ?: $url,
		'created'     => get_the_date( 'Y-m-d', $post ),
	);
}

function jnbcoffee_cert_send_csv( $posts, $filename ) {
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=' . $filename );
	$out = fopen( 'php://output', 'w' );
	fputcsv( $out, array_values( jnbcoffee_cert_export_columns() ) );
	foreach ( $posts as $post ) {
		$row = jnbcoffee_cert_row_for_export( $post );
		fputcsv( $out, array_values( $row ) );
	}
	fclose( $out );
	exit;
}

function jnbcoffee_cert_send_json( $posts, $filename ) {
	$rows = array();
	foreach ( $posts as $post ) {
		$rows[] = jnbcoffee_cert_row_for_export( $post );
	}
	nocache_headers();
	header( 'Content-Type: application/json; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=' . $filename );
	echo wp_json_encode( $rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES );
	exit;
}

function jnbcoffee_cert_send_excel( $posts, $filename ) {
	nocache_headers();
	header( 'Content-Type: application/vnd.ms-excel; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=' . $filename );
	echo '<table><thead><tr>';
	foreach ( jnbcoffee_cert_export_columns() as $label ) {
		echo '<th>' . esc_html( $label ) . '</th>';
	}
	echo '</tr></thead><tbody>';
	foreach ( $posts as $post ) {
		echo '<tr>';
		foreach ( jnbcoffee_cert_row_for_export( $post ) as $value ) {
			echo '<td>' . esc_html( $value ) . '</td>';
		}
		echo '</tr>';
	}
	echo '</tbody></table>';
	exit;
}

function jnbcoffee_cert_printable_html( $posts, $auto_print = false ) {
	?>
	<!doctype html>
	<html>
	<head>
		<meta charset="utf-8">
		<title><?php esc_html_e( 'J&B Coffee Certificates', 'jnbcoffee' ); ?></title>
		<style>
			body{font-family:Arial,sans-serif;background:#f6f2ef;margin:0;padding:24px;color:#2c1714}.cert{page-break-after:always;background:#fff;border:12px solid #6f2d2a;min-height:680px;padding:48px;margin:0 auto 24px;max-width:920px;text-align:center;box-shadow:0 10px 30px rgba(0,0,0,.08)}.eyebrow{letter-spacing:.18em;text-transform:uppercase;color:#8f5a3f;font-weight:700}.name{font-family:Georgia,serif;font-size:44px;color:#5e2525;margin:28px 0 10px}.meta{font-size:18px;line-height:1.7}.ref{margin-top:32px;font-weight:700}.qr{margin-top:18px;font-size:13px;word-break:break-all;color:#555}@media print{body{background:#fff;padding:0}.cert{box-shadow:none;margin:0;max-width:none}}
		</style>
	</head>
	<body>
	<?php foreach ( $posts as $post ) : $row = jnbcoffee_cert_row_for_export( $post ); ?>
		<section class="cert">
			<div class="eyebrow"><?php esc_html_e( 'Certificate of Completion', 'jnbcoffee' ); ?></div>
			<div><?php esc_html_e( 'This certifies that', 'jnbcoffee' ); ?></div>
			<h1 class="name"><?php echo esc_html( $row['full_name'] ); ?></h1>
			<div class="meta">
				<?php esc_html_e( 'has completed', 'jnbcoffee' ); ?> <strong><?php echo esc_html( $row['joined_as'] ); ?></strong><br>
				<?php echo esc_html( $row['duration'] ); ?> · <?php echo esc_html( $row['start_date'] ); ?> - <?php echo esc_html( $row['end_date'] ); ?><br>
				<?php esc_html_e( 'Status:', 'jnbcoffee' ); ?> <strong><?php echo esc_html( $row['status'] ); ?></strong>
			</div>
			<div class="ref"><?php esc_html_e( 'Reference:', 'jnbcoffee' ); ?> <?php echo esc_html( $row['reference'] ); ?></div>
			<div class="qr"><?php echo esc_html( $row['verify_link'] ); ?></div>
		</section>
	<?php endforeach; ?>
	<?php if ( $auto_print ) : ?><script>window.print();</script><?php endif; ?>
	</body>
	</html>
	<?php
	exit;
}

function jnbcoffee_cert_send_zip( $posts, $filename ) {
	if ( ! class_exists( 'ZipArchive' ) ) {
		jnbcoffee_cert_send_csv( $posts, str_replace( '.zip', '.csv', $filename ) );
	}
	$tmp = wp_tempnam( $filename );
	$zip = new ZipArchive();
	$zip->open( $tmp, ZipArchive::OVERWRITE );
	$csv = fopen( 'php://temp', 'r+' );
	fputcsv( $csv, array_values( jnbcoffee_cert_export_columns() ) );
	$json = array();
	foreach ( $posts as $post ) {
		$row = jnbcoffee_cert_row_for_export( $post );
		$json[] = $row;
		fputcsv( $csv, array_values( $row ) );
		$html = '<h1>Certificate</h1><p><strong>Name:</strong> ' . esc_html( $row['full_name'] ) . '</p><p><strong>Reference:</strong> ' . esc_html( $row['reference'] ) . '</p><p><strong>Verify:</strong> ' . esc_html( $row['verify_link'] ) . '</p>';
		$zip->addFromString( 'certificates/' . sanitize_file_name( $row['reference'] ) . '.html', $html );
	}
	rewind( $csv );
	$zip->addFromString( 'certificates.csv', stream_get_contents( $csv ) );
	fclose( $csv );
	$zip->addFromString( 'certificates.json', wp_json_encode( $json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) );
	$zip->close();
	nocache_headers();
	header( 'Content-Type: application/zip' );
	header( 'Content-Disposition: attachment; filename=' . $filename );
	header( 'Content-Length: ' . filesize( $tmp ) );
	readfile( $tmp );
	wp_delete_file( $tmp );
	exit;
}

add_action( 'admin_post_jnb_cert_sample', 'jnbcoffee_cert_sample_download' );
function jnbcoffee_cert_sample_download() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Access denied.', 'jnbcoffee' ) );
	}
	check_admin_referer( 'jnb_cert_sample' );
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=jnb-certificate-sample.csv' );
	$out = fopen( 'php://output', 'w' );
	fputcsv( $out, array( 'Full Name', 'Email', 'Gender', 'Joined As', 'Duration', 'Start Date', 'End Date', 'Reference', 'Status', 'Visible' ) );
	fputcsv( $out, array( 'Aarav Sharma', 'aarav@example.com', 'Male', 'Barista Training', '2 Months', '2026-01-01', '2026-03-01', '', 'Valid', 'Yes' ) );
	fputcsv( $out, array( 'Sita Tamang', 'sita@example.com', 'Female', 'Bakery Training', '1 Month', '2026-02-01', '2026-03-01', 'JNB-SAMPLE1', 'Valid', 'Yes' ) );
	fclose( $out );
	exit;
}

add_action( 'admin_post_jnb_cert_import', 'jnbcoffee_cert_handle_import' );
function jnbcoffee_cert_handle_import() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Access denied.', 'jnbcoffee' ) );
	}
	check_admin_referer( 'jnb_cert_import_module' );
	$redirect = admin_url( 'admin.php?page=jnbcoffee-certs' );
	if ( empty( $_FILES['certificate_file'] ) ) {
		wp_safe_redirect( add_query_arg( 'jnb_msg', rawurlencode( __( 'Please choose a file first.', 'jnbcoffee' ) ), $redirect ) );
		exit;
	}
	$rows = jnbcoffee_cert_parse_import_file( $_FILES['certificate_file'] );
	if ( is_wp_error( $rows ) ) {
		wp_safe_redirect( add_query_arg( 'jnb_msg', rawurlencode( $rows->get_error_message() ), $redirect ) );
		exit;
	}
	if ( count( $rows ) < 2 ) {
		wp_safe_redirect( add_query_arg( 'jnb_msg', rawurlencode( __( 'The file does not contain certificate rows.', 'jnbcoffee' ) ), $redirect ) );
		exit;
	}
	$headers = array_shift( $rows );
	$mapping = jnbcoffee_cert_detect_mapping( $headers );
	if ( empty( $mapping['full_name'] ) && ! isset( $mapping['full_name'] ) ) {
		wp_safe_redirect( add_query_arg( 'jnb_msg', rawurlencode( __( 'Full Name column was not found. Download the sample file and match its headings.', 'jnbcoffee' ) ), $redirect ) );
		exit;
	}
	$mode = isset( $_POST['duplicate_mode'] ) ? sanitize_key( $_POST['duplicate_mode'] ) : 'skip';
	if ( ! in_array( $mode, array( 'skip', 'update', 'new' ), true ) ) {
		$mode = 'skip';
	}
	$stats = array( 'created' => 0, 'updated' => 0, 'duplicate' => 0, 'error' => 0, 'validated' => 0 );
	foreach ( $rows as $row ) {
		if ( ! array_filter( $row ) ) {
			continue;
		}
		$data = jnbcoffee_cert_prepare_row( $row, $mapping );
		$errors = jnbcoffee_cert_validate_row( $data );
		if ( $errors ) {
			$stats['error']++;
			continue;
		}
		$stats['validated']++;
		$result = jnbcoffee_cert_save_from_import( $data, $mode );
		if ( isset( $stats[ $result['status'] ] ) ) {
			$stats[ $result['status'] ]++;
		} else {
			$stats['error']++;
		}
	}
	jnbcoffee_cert_history_add( 'Import', $stats );
	wp_safe_redirect( add_query_arg( 'jnb_msg', rawurlencode( sprintf( 'Import complete: %d created, %d updated, %d duplicates skipped, %d errors.', $stats['created'], $stats['updated'], $stats['duplicate'], $stats['error'] ) ), $redirect ) );
	exit;
}

add_action( 'admin_post_jnb_cert_export', 'jnbcoffee_cert_handle_export' );
function jnbcoffee_cert_handle_export() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Access denied.', 'jnbcoffee' ) );
	}
	check_admin_referer( 'jnb_cert_export_module' );
	$format = isset( $_REQUEST['format'] ) ? sanitize_key( $_REQUEST['format'] ) : 'csv';
	$ids = isset( $_REQUEST['cert_ids'] ) ? array_filter( array_map( 'absint', (array) $_REQUEST['cert_ids'] ) ) : array();
	$filters = array(
		'search'    => isset( $_REQUEST['search'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['search'] ) ) : '',
		'joined_as' => isset( $_REQUEST['joined_as'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['joined_as'] ) ) : '',
		'status'    => isset( $_REQUEST['status'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['status'] ) ) : '',
		'gender'    => isset( $_REQUEST['gender'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['gender'] ) ) : '',
	);
	$posts = jnbcoffee_cert_query_for_export( $filters, $ids );
	jnbcoffee_cert_history_add( 'Export', array( 'format' => $format, 'count' => count( $posts ) ) );
	$date = gmdate( 'Y-m-d' );
	if ( 'json' === $format ) {
		jnbcoffee_cert_send_json( $posts, 'jnb-certificates-' . $date . '.json' );
	} elseif ( 'excel' === $format || 'xls' === $format ) {
		jnbcoffee_cert_send_excel( $posts, 'jnb-certificates-' . $date . '.xls' );
	} elseif ( 'zip' === $format ) {
		jnbcoffee_cert_send_zip( $posts, 'jnb-certificates-' . $date . '.zip' );
	} elseif ( 'pdf' === $format || 'print' === $format ) {
		jnbcoffee_cert_printable_html( $posts, true );
	} else {
		jnbcoffee_cert_send_csv( $posts, 'jnb-certificates-' . $date . '.csv' );
	}
}

add_action( 'admin_post_jnb_cert_bulk_action', 'jnbcoffee_cert_handle_bulk_action' );
function jnbcoffee_cert_handle_bulk_action() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Access denied.', 'jnbcoffee' ) );
	}
	check_admin_referer( 'jnb_cert_bulk_module' );
	$action = isset( $_POST['bulk_action'] ) ? sanitize_key( $_POST['bulk_action'] ) : '';
	$ids = isset( $_POST['cert_ids'] ) ? array_filter( array_map( 'absint', (array) $_POST['cert_ids'] ) ) : array();
	$redirect = admin_url( 'admin.php?page=jnbcoffee-certs' );
	if ( empty( $ids ) ) {
		wp_safe_redirect( add_query_arg( 'jnb_msg', rawurlencode( __( 'Select at least one certificate.', 'jnbcoffee' ) ), $redirect ) );
		exit;
	}
	if ( in_array( $action, array( 'csv', 'excel', 'json', 'zip', 'pdf', 'print' ), true ) ) {
		$posts = jnbcoffee_cert_query_for_export( array(), $ids );
		jnbcoffee_cert_history_add( 'Bulk Export', array( 'format' => $action, 'count' => count( $posts ) ) );
		$date = gmdate( 'Y-m-d' );
		if ( 'json' === $action ) {
			jnbcoffee_cert_send_json( $posts, 'jnb-certificates-' . $date . '.json' );
		} elseif ( 'excel' === $action ) {
			jnbcoffee_cert_send_excel( $posts, 'jnb-certificates-' . $date . '.xls' );
		} elseif ( 'zip' === $action ) {
			jnbcoffee_cert_send_zip( $posts, 'jnb-certificates-' . $date . '.zip' );
		} elseif ( 'pdf' === $action || 'print' === $action ) {
			jnbcoffee_cert_printable_html( $posts, true );
		} else {
			jnbcoffee_cert_send_csv( $posts, 'jnb-certificates-' . $date . '.csv' );
		}
	}
	$count = 0;
	foreach ( $ids as $id ) {
		if ( 'certificate' !== get_post_type( $id ) ) {
			continue;
		}
		$ref = get_post_meta( $id, '_jnb_cert_reference', true );
		if ( 'regenerate_qr' === $action ) {
			$url = jnbcoffee_cert_verify_url_for_ref( $ref );
			update_post_meta( $id, '_jnb_cert_qr_code', $url );
			update_post_meta( $id, '_jnb_cert_verify_link', $url );
			$count++;
		} elseif ( 'verify' === $action ) {
			update_post_meta( $id, '_jnb_cert_visible', 1 );
			$count++;
		} elseif ( 'delete' === $action ) {
			wp_trash_post( $id );
			$count++;
		} elseif ( 'email' === $action ) {
			$email = get_post_meta( $id, '_jnb_cert_email', true );
			if ( is_email( $email ) ) {
				$name = get_post_meta( $id, '_jnb_cert_full_name', true ) ?: get_the_title( $id );
				$url = jnbcoffee_cert_verify_url_for_ref( $ref );
				wp_mail( $email, 'Your J&B Coffee Certificate', 'Hello ' . $name . ",\n\nYour certificate is ready:\n" . $url . "\n\nReference: " . $ref );
				$count++;
			}
		}
	}
	jnbcoffee_cert_history_add( 'Bulk ' . $action, array( 'count' => $count ) );
	wp_safe_redirect( add_query_arg( 'jnb_msg', rawurlencode( sprintf( 'Bulk action complete: %d certificate(s) processed.', $count ) ), $redirect ) );
	exit;
}

function jnbcoffee_cert_distinct_meta_values( $key ) {
	global $wpdb;
	$values = $wpdb->get_col( $wpdb->prepare(
		"SELECT DISTINCT meta_value FROM {$wpdb->postmeta} WHERE meta_key = %s AND meta_value <> '' ORDER BY meta_value ASC LIMIT 200",
		$key
	) );
	return array_filter( array_map( 'sanitize_text_field', $values ) );
}

function jnbcoffee_server_health_scan() {
	$theme_dir = get_template_directory();
	$checks = array();
	$add = function( $label, $ok, $detail ) use ( &$checks ) {
		$checks[] = array(
			'label'  => $label,
			'ok'     => (bool) $ok,
			'detail' => $detail,
		);
	};
	$required = array(
		'style.css',
		'functions.php',
		'page-verify.php',
		'assets/css/theme.css',
		'assets/js/theme.js',
		'images/logo.png',
		'images/hero.jpg',
		'includes/certificate-import-export-module.php',
	);
	foreach ( $required as $file ) {
		$add( $file, file_exists( $theme_dir . '/' . $file ), file_exists( $theme_dir . '/' . $file ) ? __( 'Found', 'jnbcoffee' ) : __( 'Missing on server', 'jnbcoffee' ) );
	}
	$upload = wp_upload_dir();
	$add( __( 'Uploads writable', 'jnbcoffee' ), empty( $upload['error'] ) && wp_is_writable( $upload['basedir'] ), empty( $upload['error'] ) ? $upload['basedir'] : $upload['error'] );
	$add( __( 'Pretty permalinks', 'jnbcoffee' ), (bool) get_option( 'permalink_structure' ), get_option( 'permalink_structure' ) ? __( 'Enabled', 'jnbcoffee' ) : __( 'Save Settings > Permalinks once', 'jnbcoffee' ) );
	$add( __( 'Verify page route', 'jnbcoffee' ), function_exists( 'jnbcoffee_verify_template_core' ) || function_exists( 'jnbcoffee_handle_verify_route' ), home_url( '/verify/' ) );
	$add( __( 'ZIP support', 'jnbcoffee' ), class_exists( 'ZipArchive' ), class_exists( 'ZipArchive' ) ? __( 'Available', 'jnbcoffee' ) : __( 'ZIP export will fall back to CSV', 'jnbcoffee' ) );
	$add( __( 'Excel reader support', 'jnbcoffee' ), class_exists( 'ZipArchive' ) && function_exists( 'simplexml_load_string' ), class_exists( 'ZipArchive' ) && function_exists( 'simplexml_load_string' ) ? __( 'XLSX import available', 'jnbcoffee' ) : __( 'Use CSV if XLSX fails', 'jnbcoffee' ) );
	$add( __( 'PHP version', 'jnbcoffee' ), version_compare( PHP_VERSION, '7.4', '>=' ), PHP_VERSION );
	$add( __( 'WP debug', 'jnbcoffee' ), ! ( defined( 'WP_DEBUG' ) && WP_DEBUG ), defined( 'WP_DEBUG' ) && WP_DEBUG ? __( 'Enabled, turn off for production', 'jnbcoffee' ) : __( 'Production safe', 'jnbcoffee' ) );
	return $checks;
}

function jnbcoffee_render_certificate_operations_embedded() {
	$history = get_option( 'jnbcoffee_cert_io_history', array() );
	$checks  = jnbcoffee_server_health_scan();
	$failed  = array_filter( $checks, function( $check ) { return empty( $check['ok'] ); } );
	?>
	<section class="jnb-panel jnb-ops-panel">
		<style>
			.jnb-ops-panel{--jnb-brown:#5e2525;--jnb-ink:#1d1715;--jnb-muted:#746662;--jnb-line:#eadfda;--jnb-soft:#f8f4f1}.jnb-ops-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}.jnb-ops-card{background:#fff;border:1px solid var(--jnb-line);border-radius:12px;padding:16px;box-shadow:0 6px 20px rgba(29,23,21,.04)}.jnb-ops-card h3{margin:0 0 12px;color:var(--jnb-ink)}.jnb-drop{display:flex;flex-direction:column;gap:6px;align-items:center;justify-content:center;text-align:center;border:2px dashed #c9aaa0;background:var(--jnb-soft);border-radius:12px;padding:20px;margin-bottom:12px;cursor:pointer}.jnb-drop input{display:none}.jnb-drop.is-over{background:#fff3ec;border-color:var(--jnb-brown)}.jnb-health-badge{display:inline-flex;border-radius:999px;padding:7px 12px;font-size:12px;font-weight:900;text-transform:uppercase}.jnb-health-badge.is-ok{background:#eaf7ef;color:#176336}.jnb-health-badge.is-bad{background:#feecec;color:#a92929}.jnb-health-list,.jnb-history-list{margin:0;display:grid;gap:8px}.jnb-health-list li,.jnb-history-list li{display:flex;justify-content:space-between;gap:10px;padding:8px 0;border-bottom:1px solid #f1e6e1}.jnb-health-list li span,.jnb-history-list li span{color:var(--jnb-muted);text-align:right}.jnb-health-list li.is-bad strong{color:#a92929}.jnb-health-list li.is-ok strong{color:#176336}@media(max-width:782px){.jnb-ops-grid{grid-template-columns:1fr}.jnb-health-list li,.jnb-history-list li{display:block}.jnb-health-list li span,.jnb-history-list li span{text-align:left;display:block;margin-top:3px}}
		</style>
		<div class="jnb-panel-head">
			<div>
				<h2><?php esc_html_e( 'Import, Export & Server Health', 'jnbcoffee' ); ?></h2>
				<p><?php esc_html_e( 'One place for bulk upload, downloads, QR regeneration, and server issue checks.', 'jnbcoffee' ); ?></p>
			</div>
			<span class="jnb-health-badge <?php echo empty( $failed ) ? 'is-ok' : 'is-bad'; ?>"><?php echo empty( $failed ) ? esc_html__( 'Server OK', 'jnbcoffee' ) : esc_html( count( $failed ) . ' issue(s)' ); ?></span>
		</div>
		<div class="jnb-ops-grid">
			<div class="jnb-ops-card">
				<h3><?php esc_html_e( 'Bulk Import', 'jnbcoffee' ); ?></h3>
				<form method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="jnb_cert_import">
					<?php wp_nonce_field( 'jnb_cert_import_module' ); ?>
					<label class="jnb-drop" id="jnb-cert-drop-embedded">
						<input type="file" name="certificate_file" id="jnb-cert-file-embedded" accept=".csv,.tsv,.xls,.xlsx" required>
						<strong><?php esc_html_e( 'Drop Excel or CSV file here', 'jnbcoffee' ); ?></strong>
						<span id="jnb-file-name-embedded"><?php esc_html_e( 'Columns are mapped automatically.', 'jnbcoffee' ); ?></span>
					</label>
					<label><?php esc_html_e( 'Duplicate handling', 'jnbcoffee' ); ?>
						<select name="duplicate_mode">
							<option value="skip"><?php esc_html_e( 'Skip duplicate references', 'jnbcoffee' ); ?></option>
							<option value="update"><?php esc_html_e( 'Update matching references', 'jnbcoffee' ); ?></option>
							<option value="new"><?php esc_html_e( 'Create new reference for duplicates', 'jnbcoffee' ); ?></option>
						</select>
					</label>
					<div class="jnb-card-actions">
						<button class="button button-primary" type="submit"><?php esc_html_e( 'Import and Generate QR', 'jnbcoffee' ); ?></button>
						<a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=jnb_cert_sample' ), 'jnb_cert_sample' ) ); ?>"><?php esc_html_e( 'Sample File', 'jnbcoffee' ); ?></a>
					</div>
				</form>
			</div>
			<div class="jnb-ops-card">
				<h3><?php esc_html_e( 'Export Everything', 'jnbcoffee' ); ?></h3>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="jnb_cert_export">
					<?php wp_nonce_field( 'jnb_cert_export_module' ); ?>
					<label><?php esc_html_e( 'Format', 'jnbcoffee' ); ?>
						<select name="format"><option value="csv">CSV</option><option value="excel">Excel</option><option value="json">JSON</option><option value="zip">ZIP Package</option><option value="pdf">PDF / Print</option></select>
					</label>
					<button class="button button-primary" type="submit"><?php esc_html_e( 'Download Export', 'jnbcoffee' ); ?></button>
				</form>
				<p class="jnb-muted"><?php esc_html_e( 'Use checkboxes on certificate cards for selected bulk export, print, email, verify, delete, or QR regeneration.', 'jnbcoffee' ); ?></p>
			</div>
			<div class="jnb-ops-card">
				<h3><?php esc_html_e( 'Server Issue Scan', 'jnbcoffee' ); ?></h3>
				<ul class="jnb-health-list">
					<?php foreach ( $checks as $check ) : ?>
						<li class="<?php echo $check['ok'] ? 'is-ok' : 'is-bad'; ?>"><strong><?php echo esc_html( $check['label'] ); ?></strong><span><?php echo esc_html( $check['detail'] ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div class="jnb-ops-card">
				<h3><?php esc_html_e( 'History & Re-export', 'jnbcoffee' ); ?></h3>
				<?php if ( ! empty( $history ) && is_array( $history ) ) : ?>
					<ul class="jnb-history-list">
						<?php foreach ( array_slice( $history, 0, 5 ) as $item ) : ?>
							<li>
								<strong><?php echo esc_html( $item['type'] ); ?></strong>
								<span><?php echo esc_html( $item['time'] ); ?></span>
								<?php if ( false !== stripos( $item['type'], 'export' ) && ! empty( $item['summary']['format'] ) ) : ?>
									<a class="button button-small" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=jnb_cert_export&format=' . rawurlencode( $item['summary']['format'] ) ), 'jnb_cert_export_module' ) ); ?>"><?php esc_html_e( 'Re-export', 'jnbcoffee' ); ?></a>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<p class="jnb-muted"><?php esc_html_e( 'No import or export jobs yet.', 'jnbcoffee' ); ?></p>
				<?php endif; ?>
			</div>
		</div>
		<script>
		(function(){
			var drop=document.getElementById('jnb-cert-drop-embedded'), file=document.getElementById('jnb-cert-file-embedded'), name=document.getElementById('jnb-file-name-embedded');
			if(!drop||!file) return;
			['dragenter','dragover'].forEach(function(ev){drop.addEventListener(ev,function(e){e.preventDefault();drop.classList.add('is-over');});});
			['dragleave','drop'].forEach(function(ev){drop.addEventListener(ev,function(e){e.preventDefault();drop.classList.remove('is-over');});});
			drop.addEventListener('drop',function(e){if(e.dataTransfer.files.length){file.files=e.dataTransfer.files;name.textContent=e.dataTransfer.files[0].name;}});
			file.addEventListener('change',function(){if(file.files.length){name.textContent=file.files[0].name;}});
		})();
		</script>
	</section>
	<?php
}

function jnbcoffee_render_certificate_operations_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Access denied.', 'jnbcoffee' ) );
	}
	$message = isset( $_GET['jnb_msg'] ) ? sanitize_text_field( wp_unslash( $_GET['jnb_msg'] ) ) : '';
	$filters = array(
		'search'    => isset( $_GET['search'] ) ? sanitize_text_field( wp_unslash( $_GET['search'] ) ) : '',
		'joined_as' => isset( $_GET['joined_as'] ) ? sanitize_text_field( wp_unslash( $_GET['joined_as'] ) ) : '',
		'status'    => isset( $_GET['status'] ) ? sanitize_text_field( wp_unslash( $_GET['status'] ) ) : '',
		'gender'    => isset( $_GET['gender'] ) ? sanitize_text_field( wp_unslash( $_GET['gender'] ) ) : '',
	);
	$certs = array_slice( jnbcoffee_cert_query_for_export( $filters ), 0, 80 );
	$total = (int) wp_count_posts( 'certificate' )->publish;
	$valid = count( jnbcoffee_cert_query_for_export( array( 'status' => 'Valid' ) ) );
	$history = get_option( 'jnbcoffee_cert_io_history', array() );
	$jobs = is_array( $history ) ? count( $history ) : 0;
	$courses = jnbcoffee_cert_distinct_meta_values( '_jnb_cert_joined_as' );
	$statuses = jnbcoffee_cert_distinct_meta_values( '_jnb_cert_status' );
	?>
	<div class="wrap jnb-cert-ops">
		<h1><?php esc_html_e( 'Certificate Import / Export', 'jnbcoffee' ); ?></h1>
		<p class="jnb-muted"><?php esc_html_e( 'Bulk upload, validate, generate QR links, export, print, email, and manage certificates from one guided screen.', 'jnbcoffee' ); ?></p>
		<?php if ( $message ) : ?><div class="notice notice-success is-dismissible"><p><?php echo esc_html( $message ); ?></p></div><?php endif; ?>
		<style>
			.jnb-cert-ops{--jnb-brown:#5e2525;--jnb-soft:#f7f1ed;--jnb-line:#eadbd2}.jnb-muted{color:#6b5d57}.jnb-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin:18px 0}.jnb-card{background:#fff;border:1px solid var(--jnb-line);border-radius:10px;padding:18px;box-shadow:0 8px 22px rgba(94,37,37,.06)}.jnb-card h2,.jnb-card h3{margin-top:0;color:var(--jnb-brown)}.jnb-stat strong{display:block;font-size:28px;color:var(--jnb-brown)}.jnb-ops-layout{display:grid;grid-template-columns:minmax(0,1fr) 360px;gap:18px}.jnb-drop{border:2px dashed #c8a99d;border-radius:12px;background:var(--jnb-soft);padding:26px;text-align:center;transition:.2s}.jnb-drop.is-over{background:#fff2e9;border-color:var(--jnb-brown)}.jnb-drop input{display:none}.jnb-actions{display:flex;gap:10px;flex-wrap:wrap;align-items:center}.jnb-table{width:100%;border-collapse:collapse}.jnb-table th,.jnb-table td{padding:10px;border-bottom:1px solid #eee;text-align:left;vertical-align:top}.jnb-table th{font-size:12px;text-transform:uppercase;color:#6b5d57}.jnb-pill{display:inline-flex;border-radius:999px;padding:4px 9px;background:#f2ebe7;font-size:12px;font-weight:700}.jnb-filter{display:grid;grid-template-columns:2fr 1fr 1fr 1fr auto;gap:10px}.jnb-card select,.jnb-card input[type=text],.jnb-card input[type=file]{width:100%;max-width:100%}@media(max-width:960px){.jnb-grid{grid-template-columns:repeat(2,1fr)}.jnb-ops-layout{grid-template-columns:1fr}.jnb-filter{grid-template-columns:1fr}}@media(max-width:600px){.jnb-grid{grid-template-columns:1fr}.jnb-actions .button{width:100%;text-align:center}}
		</style>
		<div class="jnb-grid">
			<div class="jnb-card jnb-stat"><span><?php esc_html_e( 'Certificates', 'jnbcoffee' ); ?></span><strong><?php echo esc_html( number_format_i18n( $total ) ); ?></strong></div>
			<div class="jnb-card jnb-stat"><span><?php esc_html_e( 'Valid', 'jnbcoffee' ); ?></span><strong><?php echo esc_html( number_format_i18n( $valid ) ); ?></strong></div>
			<div class="jnb-card jnb-stat"><span><?php esc_html_e( 'History Logs', 'jnbcoffee' ); ?></span><strong><?php echo esc_html( number_format_i18n( $jobs ) ); ?></strong></div>
			<div class="jnb-card jnb-stat"><span><?php esc_html_e( 'Public Verify Page', 'jnbcoffee' ); ?></span><strong>ON</strong></div>
		</div>
		<div class="jnb-ops-layout">
			<div>
				<div class="jnb-card">
					<h2><?php esc_html_e( 'Bulk Import', 'jnbcoffee' ); ?></h2>
					<form method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="jnb_cert_import">
						<?php wp_nonce_field( 'jnb_cert_import_module' ); ?>
						<label class="jnb-drop" id="jnb-cert-drop">
							<input type="file" name="certificate_file" id="jnb-cert-file" accept=".csv,.tsv,.xls,.xlsx" required>
							<strong><?php esc_html_e( 'Drop Excel or CSV file here', 'jnbcoffee' ); ?></strong><br>
							<span id="jnb-file-name"><?php esc_html_e( 'or click to choose a file. Columns are mapped automatically.', 'jnbcoffee' ); ?></span>
						</label>
						<p>
							<label><?php esc_html_e( 'Duplicate handling', 'jnbcoffee' ); ?></label>
							<select name="duplicate_mode">
								<option value="skip"><?php esc_html_e( 'Skip duplicate references', 'jnbcoffee' ); ?></option>
								<option value="update"><?php esc_html_e( 'Update matching references', 'jnbcoffee' ); ?></option>
								<option value="new"><?php esc_html_e( 'Create new reference for duplicates', 'jnbcoffee' ); ?></option>
							</select>
						</p>
						<div class="jnb-actions">
							<button class="button button-primary button-hero" type="submit"><?php esc_html_e( 'Import and Generate QR', 'jnbcoffee' ); ?></button>
							<a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=jnb_cert_sample' ), 'jnb_cert_sample' ) ); ?>"><?php esc_html_e( 'Download Sample File', 'jnbcoffee' ); ?></a>
						</div>
					</form>
				</div>
				<div class="jnb-card">
					<h2><?php esc_html_e( 'Searchable Certificate Database', 'jnbcoffee' ); ?></h2>
					<form method="get" class="jnb-filter">
						<input type="hidden" name="page" value="jnbcoffee-certs">
						<input type="text" name="search" value="<?php echo esc_attr( $filters['search'] ); ?>" placeholder="<?php esc_attr_e( 'Search name, email, or reference', 'jnbcoffee' ); ?>">
						<select name="joined_as"><option value=""><?php esc_html_e( 'All courses', 'jnbcoffee' ); ?></option><?php foreach ( $courses as $course ) : ?><option value="<?php echo esc_attr( $course ); ?>" <?php selected( $filters['joined_as'], $course ); ?>><?php echo esc_html( $course ); ?></option><?php endforeach; ?></select>
						<select name="status"><option value=""><?php esc_html_e( 'All status', 'jnbcoffee' ); ?></option><?php foreach ( $statuses as $status ) : ?><option value="<?php echo esc_attr( $status ); ?>" <?php selected( $filters['status'], $status ); ?>><?php echo esc_html( $status ); ?></option><?php endforeach; ?></select>
						<select name="gender"><option value=""><?php esc_html_e( 'All gender', 'jnbcoffee' ); ?></option><option value="Male" <?php selected( $filters['gender'], 'Male' ); ?>>Male</option><option value="Female" <?php selected( $filters['gender'], 'Female' ); ?>>Female</option><option value="Other" <?php selected( $filters['gender'], 'Other' ); ?>>Other</option></select>
						<button class="button"><?php esc_html_e( 'Filter', 'jnbcoffee' ); ?></button>
					</form>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="jnb_cert_bulk_action">
						<?php wp_nonce_field( 'jnb_cert_bulk_module' ); ?>
						<div class="jnb-actions" style="margin:14px 0">
							<select name="bulk_action" required>
								<option value=""><?php esc_html_e( 'Bulk action', 'jnbcoffee' ); ?></option>
								<option value="csv">Export CSV</option><option value="excel">Export Excel</option><option value="json">Export JSON</option><option value="zip">Export ZIP</option><option value="pdf">Bulk PDF / Print</option>
								<option value="email">Email Verification Links</option><option value="verify">Make Publicly Verifiable</option><option value="regenerate_qr">Regenerate QR</option><option value="delete">Move to Trash</option>
							</select>
							<button class="button button-primary"><?php esc_html_e( 'Apply', 'jnbcoffee' ); ?></button>
						</div>
						<table class="jnb-table">
							<thead><tr><th><input type="checkbox" id="jnb-check-all"></th><th><?php esc_html_e( 'Certificate', 'jnbcoffee' ); ?></th><th><?php esc_html_e( 'Course', 'jnbcoffee' ); ?></th><th><?php esc_html_e( 'Status', 'jnbcoffee' ); ?></th><th><?php esc_html_e( 'Actions', 'jnbcoffee' ); ?></th></tr></thead>
							<tbody>
							<?php if ( $certs ) : foreach ( $certs as $cert ) : $row = jnbcoffee_cert_row_for_export( $cert ); ?>
								<tr>
									<td><input type="checkbox" name="cert_ids[]" value="<?php echo esc_attr( $cert->ID ); ?>"></td>
									<td><strong><?php echo esc_html( $row['full_name'] ); ?></strong><br><code><?php echo esc_html( $row['reference'] ); ?></code><br><small><?php echo esc_html( $row['email'] ); ?></small></td>
									<td><?php echo esc_html( $row['joined_as'] ); ?><br><small><?php echo esc_html( $row['duration'] ); ?></small></td>
									<td><span class="jnb-pill"><?php echo esc_html( $row['status'] ); ?></span></td>
									<td><a class="button button-small" target="_blank" href="<?php echo esc_url( $row['verify_link'] ); ?>"><?php esc_html_e( 'Verify', 'jnbcoffee' ); ?></a></td>
								</tr>
							<?php endforeach; else : ?>
								<tr><td colspan="5"><?php esc_html_e( 'No certificates found for this filter.', 'jnbcoffee' ); ?></td></tr>
							<?php endif; ?>
							</tbody>
						</table>
					</form>
				</div>
			</div>
			<aside>
				<div class="jnb-card">
					<h3><?php esc_html_e( 'Filter-Based Export', 'jnbcoffee' ); ?></h3>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="jnb_cert_export">
						<?php wp_nonce_field( 'jnb_cert_export_module' ); ?>
						<input type="hidden" name="search" value="<?php echo esc_attr( $filters['search'] ); ?>">
						<input type="hidden" name="joined_as" value="<?php echo esc_attr( $filters['joined_as'] ); ?>">
						<input type="hidden" name="status" value="<?php echo esc_attr( $filters['status'] ); ?>">
						<input type="hidden" name="gender" value="<?php echo esc_attr( $filters['gender'] ); ?>">
						<p><select name="format"><option value="csv">CSV</option><option value="excel">Excel</option><option value="json">JSON</option><option value="zip">ZIP Package</option><option value="pdf">PDF / Print</option></select></p>
						<p><button class="button button-primary" style="width:100%"><?php esc_html_e( 'Export Current Filter', 'jnbcoffee' ); ?></button></p>
					</form>
				</div>
				<div class="jnb-card">
					<h3><?php esc_html_e( 'Import / Export History', 'jnbcoffee' ); ?></h3>
					<?php if ( ! empty( $history ) && is_array( $history ) ) : ?>
						<table class="jnb-table">
						<?php foreach ( array_slice( $history, 0, 8 ) as $item ) : ?>
							<tr>
								<td><strong><?php echo esc_html( $item['type'] ); ?></strong><br><small><?php echo esc_html( $item['time'] ); ?></small></td>
								<td>
									<?php echo esc_html( implode( ', ', array_map( function( $k, $v ) { return $k . ': ' . $v; }, array_keys( $item['summary'] ), $item['summary'] ) ) ); ?>
									<?php if ( false !== stripos( $item['type'], 'export' ) && ! empty( $item['summary']['format'] ) ) : ?>
										<br><a class="button button-small" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=jnb_cert_export&format=' . rawurlencode( $item['summary']['format'] ) ), 'jnb_cert_export_module' ) ); ?>"><?php esc_html_e( 'Re-export', 'jnbcoffee' ); ?></a>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
						</table>
					<?php else : ?>
						<p class="jnb-muted"><?php esc_html_e( 'No import or export jobs yet.', 'jnbcoffee' ); ?></p>
					<?php endif; ?>
				</div>
				<div class="jnb-card">
					<h3><?php esc_html_e( 'What Happens Automatically', 'jnbcoffee' ); ?></h3>
					<ul>
						<li><?php esc_html_e( 'References are generated when blank.', 'jnbcoffee' ); ?></li>
						<li><?php esc_html_e( 'Duplicate references are detected before saving.', 'jnbcoffee' ); ?></li>
						<li><?php esc_html_e( 'Verification URLs and QR data are generated for every certificate.', 'jnbcoffee' ); ?></li>
						<li><?php esc_html_e( 'Every job is logged for one-click re-export and audit.', 'jnbcoffee' ); ?></li>
					</ul>
				</div>
			</aside>
		</div>
		<script>
		(function(){
			var drop=document.getElementById('jnb-cert-drop'), file=document.getElementById('jnb-cert-file'), name=document.getElementById('jnb-file-name'), all=document.getElementById('jnb-check-all');
			if(drop&&file){['dragenter','dragover'].forEach(function(ev){drop.addEventListener(ev,function(e){e.preventDefault();drop.classList.add('is-over');});});['dragleave','drop'].forEach(function(ev){drop.addEventListener(ev,function(e){e.preventDefault();drop.classList.remove('is-over');});});drop.addEventListener('drop',function(e){if(e.dataTransfer.files.length){file.files=e.dataTransfer.files;name.textContent=e.dataTransfer.files[0].name;}});file.addEventListener('change',function(){if(file.files.length){name.textContent=file.files[0].name;}});}
			if(all){all.addEventListener('change',function(){document.querySelectorAll('input[name="cert_ids[]"]').forEach(function(cb){cb.checked=all.checked;});});}
		})();
		</script>
	</div>
	<?php
}
