<?php
/**
 * Premium certificate and entry management dashboard.
 *
 * @package jnbcoffee
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jnbcoffee_qr_logo_url() {
	$qr_logo = jnbcoffee_setting( 'qr_logo' );
	if ( $qr_logo ) {
		return $qr_logo;
	}
	$theme_logo = jnbcoffee_setting( 'logo' );
	if ( $theme_logo ) {
		return $theme_logo;
	}
	$footer_logo = jnbcoffee_setting( 'footer_logo' );
	if ( $footer_logo ) {
		return $footer_logo;
	}
	$logo_id = get_theme_mod( 'custom_logo' );
	if ( $logo_id ) {
		$url = wp_get_attachment_image_url( $logo_id, 'thumbnail' );
		if ( $url ) {
			return $url;
		}
	}
	$favicon = jnbcoffee_setting( 'favicon' );
	if ( $favicon ) {
		return $favicon;
	}
	$site_icon = get_site_icon_url( 192 );
	return $site_icon ? $site_icon : jnbcoffee_asset( 'logo.png' );
}

function jnbcoffee_cert_courses() {
	$defaults = array(
		'Barista Training',
		'Bakery Training',
		'Bartending Training',
		'Cooking Training',
		'Housekeeping Training',
		'Pizza Maker Training',
		'Soft Skills Training',
		'Sushi Training',
		'Tandoor Training',
		'Waiter / Waitress Training',
	);
	$courses = get_posts( array(
		'post_type'        => 'course',
		'posts_per_page'   => -1,
		'orderby'          => 'menu_order title',
		'order'            => 'ASC',
		'suppress_filters' => true,
	) );
	foreach ( $courses as $course ) {
		$title = get_the_title( $course );
		if ( $title && ! in_array( $title, $defaults, true ) ) {
			$defaults[] = $title;
		}
	}
	return $defaults;
}

function jnbcoffee_render_cert_dashboard_premium( $profession = '' ) {
	$current_page = isset( $_GET['page'] ) ? sanitize_key( $_GET['page'] ) : 'jnbcoffee-certs';
	$search       = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
	$status       = isset( $_GET['status'] ) ? sanitize_text_field( wp_unslash( $_GET['status'] ) ) : '';
	$paged        = isset( $_GET['paged'] ) ? max( 1, intval( $_GET['paged'] ) ) : 1;
	$per_page     = 18;

	$args = array(
		'post_type'        => 'certificate',
		'posts_per_page'   => $per_page,
		'paged'            => $paged,
		'post_status'      => 'any',
		'orderby'          => 'date',
		'order'            => 'DESC',
		'suppress_filters' => true,
	);
	$meta_query = array();
	if ( $search ) {
		$meta_query[] = array(
			'relation' => 'OR',
			array( 'key' => '_jnb_cert_reference', 'value' => $search, 'compare' => 'LIKE' ),
			array( 'key' => '_jnb_cert_full_name', 'value' => $search, 'compare' => 'LIKE' ),
			array( 'key' => '_jnb_cert_joined_as', 'value' => $search, 'compare' => 'LIKE' ),
		);
	}
	if ( $profession ) {
		$meta_query[] = array( 'key' => '_jnb_cert_joined_as', 'value' => $profession, 'compare' => '=' );
	}
	if ( $status ) {
		$meta_query[] = array( 'key' => '_jnb_cert_status', 'value' => $status, 'compare' => '=' );
	}
	if ( $meta_query ) {
		if ( count( $meta_query ) > 1 ) {
			$meta_query['relation'] = 'AND';
		}
		$args['meta_query'] = $meta_query;
	}
	$q = new WP_Query( $args );
	$count_cert  = wp_count_posts( 'certificate' );
	$count_entry = wp_count_posts( 'jnb_entry' );
	$nonce       = wp_create_nonce( 'jnb_cert_save' );
	$qr_logo     = jnbcoffee_qr_logo_url();
	$courses     = jnbcoffee_cert_courses();
	?>
	<div class="wrap jnb-premium-admin">
		<div class="jnb-admin-hero">
			<div>
				<p class="jnb-kicker"><?php esc_html_e( 'Guided Management', 'jnbcoffee' ); ?></p>
				<h1><?php echo $profession ? esc_html( sprintf( __( '%s Certificates', 'jnbcoffee' ), $profession ) ) : esc_html__( 'Certificates & Entries', 'jnbcoffee' ); ?></h1>
				<p><?php esc_html_e( 'Create certificates, preview QR codes, review form entries, and handle documents without touching technical WordPress screens.', 'jnbcoffee' ); ?></p>
			</div>
			<button type="button" class="jnb-primary-action" onclick="jnbCertOpen()"><?php esc_html_e( 'Add Certificate', 'jnbcoffee' ); ?></button>
		</div>

		<div id="jnb-cert-notice" class="jnb-toast" hidden></div>

		<div class="jnb-stats-grid">
			<div class="jnb-stat"><span><?php esc_html_e( 'Certificates', 'jnbcoffee' ); ?></span><strong><?php echo esc_html( intval( $count_cert->publish ) ); ?></strong></div>
			<div class="jnb-stat"><span><?php esc_html_e( 'Form Entries', 'jnbcoffee' ); ?></span><strong><?php echo esc_html( intval( $count_entry->publish ) ); ?></strong></div>
			<div class="jnb-stat"><span><?php esc_html_e( 'QR Routing', 'jnbcoffee' ); ?></span><strong><?php esc_html_e( 'Active', 'jnbcoffee' ); ?></strong></div>
			<div class="jnb-stat"><span><?php esc_html_e( 'Upload Flow', 'jnbcoffee' ); ?></span><strong><?php esc_html_e( 'Visual', 'jnbcoffee' ); ?></strong></div>
		</div>

		<?php if ( function_exists( 'jnbcoffee_render_certificate_operations_embedded' ) ) : ?>
			<?php jnbcoffee_render_certificate_operations_embedded(); ?>
		<?php endif; ?>

		<form class="jnb-filter-bar" method="get">
			<input type="hidden" name="page" value="<?php echo esc_attr( $current_page ); ?>">
			<input type="search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="<?php esc_attr_e( 'Search name, course, or reference', 'jnbcoffee' ); ?>">
			<select name="status">
				<option value=""><?php esc_html_e( 'All statuses', 'jnbcoffee' ); ?></option>
				<?php foreach ( array( 'Valid', 'Expired', 'Revoked' ) as $opt ) : ?>
					<option value="<?php echo esc_attr( $opt ); ?>" <?php selected( $status, $opt ); ?>><?php echo esc_html( $opt ); ?></option>
				<?php endforeach; ?>
			</select>
			<button type="submit" class="button button-primary"><?php esc_html_e( 'Filter', 'jnbcoffee' ); ?></button>
			<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=' . $current_page ) ); ?>"><?php esc_html_e( 'Reset', 'jnbcoffee' ); ?></a>
		</form>

		<section class="jnb-panel">
			<div class="jnb-panel-head">
				<h2><?php esc_html_e( 'Certificate Cards', 'jnbcoffee' ); ?></h2>
				<p><?php esc_html_e( 'Quick actions are available on every certificate.', 'jnbcoffee' ); ?></p>
			</div>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="jnb-bulk-form">
				<input type="hidden" name="action" value="jnb_cert_bulk_action">
				<?php wp_nonce_field( 'jnb_cert_bulk_module' ); ?>
				<div class="jnb-bulk-bar">
					<label><input type="checkbox" id="jnb-card-check-all"> <?php esc_html_e( 'Select all visible', 'jnbcoffee' ); ?></label>
					<select name="bulk_action" required>
						<option value=""><?php esc_html_e( 'Bulk action', 'jnbcoffee' ); ?></option>
						<option value="csv"><?php esc_html_e( 'Export CSV', 'jnbcoffee' ); ?></option>
						<option value="excel"><?php esc_html_e( 'Export Excel', 'jnbcoffee' ); ?></option>
						<option value="json"><?php esc_html_e( 'Export JSON', 'jnbcoffee' ); ?></option>
						<option value="zip"><?php esc_html_e( 'Export ZIP', 'jnbcoffee' ); ?></option>
						<option value="pdf"><?php esc_html_e( 'Bulk PDF / Print', 'jnbcoffee' ); ?></option>
						<option value="email"><?php esc_html_e( 'Email Verification Links', 'jnbcoffee' ); ?></option>
						<option value="verify"><?php esc_html_e( 'Make Publicly Verifiable', 'jnbcoffee' ); ?></option>
						<option value="regenerate_qr"><?php esc_html_e( 'Regenerate QR', 'jnbcoffee' ); ?></option>
						<option value="delete"><?php esc_html_e( 'Move to Trash', 'jnbcoffee' ); ?></option>
					</select>
					<button class="button button-primary" type="submit"><?php esc_html_e( 'Apply', 'jnbcoffee' ); ?></button>
				</div>
			<div class="jnb-cert-grid">
			<?php if ( $q->have_posts() ) : while ( $q->have_posts() ) : $q->the_post();
				$pid      = get_the_ID();
				$ref      = get_post_meta( $pid, '_jnb_cert_reference', true );
				$name     = get_post_meta( $pid, '_jnb_cert_full_name', true ) ?: get_the_title();
				$joined   = get_post_meta( $pid, '_jnb_cert_joined_as', true );
				$duration = get_post_meta( $pid, '_jnb_cert_duration', true );
				$gender   = get_post_meta( $pid, '_jnb_cert_gender', true );
				$start    = get_post_meta( $pid, '_jnb_cert_start_date', true );
				$end      = get_post_meta( $pid, '_jnb_cert_end_date', true );
				$stat     = get_post_meta( $pid, '_jnb_cert_status', true ) ?: 'Valid';
				$vis      = get_post_meta( $pid, '_jnb_cert_visible', true );
				$vis      = '' === $vis ? 1 : intval( $vis );
				$vlink    = jnbcoffee_certificate_verify_url( $ref );
				$payload  = array(
					'id' => $pid, 'full_name' => $name, 'gender' => $gender, 'joined_as' => $joined, 'duration' => $duration,
					'start_date' => $start, 'end_date' => $end, 'reference' => $ref, 'status' => $stat, 'visible' => $vis,
					'verify_link' => $vlink,
				);
				?>
				<article class="jnb-cert-card" data-cert="<?php echo esc_attr( wp_json_encode( $payload ) ); ?>">
					<div class="jnb-card-top">
						<label class="jnb-card-select"><input type="checkbox" name="cert_ids[]" value="<?php echo esc_attr( $pid ); ?>"> <span class="jnb-status is-<?php echo esc_attr( strtolower( $stat ) ); ?>"><?php echo esc_html( $stat ); ?></span></label>
						<span class="jnb-visible"><?php echo $vis ? esc_html__( 'Visible', 'jnbcoffee' ) : esc_html__( 'Hidden', 'jnbcoffee' ); ?></span>
					</div>
					<h3><?php echo esc_html( $name ); ?></h3>
					<p class="jnb-muted"><?php echo esc_html( $joined ?: __( 'Course not selected', 'jnbcoffee' ) ); ?></p>
					<div class="jnb-mini-fields">
						<span><?php esc_html_e( 'Duration', 'jnbcoffee' ); ?><strong><?php echo esc_html( $duration ?: '-' ); ?></strong></span>
						<span><?php esc_html_e( 'Reference', 'jnbcoffee' ); ?><strong><?php echo esc_html( $ref ); ?></strong></span>
					</div>
					<div class="jnb-card-actions">
						<button type="button" class="button" onclick="jnbCertEdit(this)"><?php esc_html_e( 'Edit', 'jnbcoffee' ); ?></button>
						<button type="button" class="button" onclick="jnbQRPreview('<?php echo esc_js( $vlink ); ?>','<?php echo esc_js( $name ); ?>','<?php echo esc_js( $joined ); ?>')"><?php esc_html_e( 'QR Preview', 'jnbcoffee' ); ?></button>
						<button type="button" class="button" onclick="jnbCopy('<?php echo esc_js( $vlink ); ?>')"><?php esc_html_e( 'Copy URL', 'jnbcoffee' ); ?></button>
						<button type="button" class="button" onclick="window.open('<?php echo esc_url( $vlink ); ?>','_blank')"><?php esc_html_e( 'Open', 'jnbcoffee' ); ?></button>
						<button type="button" class="button" onclick="jnbCertPrint(<?php echo intval( $pid ); ?>)"><?php esc_html_e( 'Print', 'jnbcoffee' ); ?></button>
						<button type="button" class="button jnb-danger" onclick="jnbCertDelete(<?php echo intval( $pid ); ?>)"><?php esc_html_e( 'Delete', 'jnbcoffee' ); ?></button>
					</div>
				</article>
			<?php endwhile; else : ?>
				<div class="jnb-empty-state">
					<h3><?php esc_html_e( 'No certificates yet', 'jnbcoffee' ); ?></h3>
					<p><?php esc_html_e( 'Add the first certificate with the guided form. Reference and QR are created automatically.', 'jnbcoffee' ); ?></p>
					<button type="button" class="button button-primary" onclick="jnbCertOpen()"><?php esc_html_e( 'Add Certificate', 'jnbcoffee' ); ?></button>
				</div>
			<?php endif; wp_reset_postdata(); ?>
			</div>
			</form>
			<?php if ( $q->max_num_pages > 1 ) : ?>
				<div class="tablenav"><div class="tablenav-pages"><?php echo paginate_links( array( 'total' => $q->max_num_pages, 'current' => $paged, 'format' => '?paged=%#%', 'add_args' => array( 'page' => $current_page, 's' => $search, 'status' => $status ) ) ); ?></div></div>
			<?php endif; ?>
		</section>

		<?php jnbcoffee_render_entry_cards_panel( $current_page ); ?>
	</div>

	<div class="jnb-modal" id="jnb-cert-modal" hidden>
		<div class="jnb-modal-card">
			<button type="button" class="jnb-close" onclick="jnbCertClose()">×</button>
			<div class="jnb-modal-grid">
				<form id="jnb-cert-form" class="jnb-guided-form">
					<input type="hidden" name="cert_id" id="f-id" value="0">
					<input type="hidden" name="_jnb_cert_nonce" value="<?php echo esc_attr( $nonce ); ?>">
					<h2 id="jnb-cert-modal-title"><?php esc_html_e( 'Add Certificate', 'jnbcoffee' ); ?></h2>
					<p><?php esc_html_e( 'Fill the form and save. Reference, verification link, and QR are handled automatically.', 'jnbcoffee' ); ?></p>
					<div class="jnb-form-grid">
						<label><?php esc_html_e( 'Full Name', 'jnbcoffee' ); ?><input id="f-name" name="full_name" required autocomplete="name"></label>
						<label><?php esc_html_e( 'Gender', 'jnbcoffee' ); ?><select id="f-gender" name="gender"><option value=""><?php esc_html_e( 'Select', 'jnbcoffee' ); ?></option><option>Male</option><option>Female</option><option>Other</option></select></label>
						<label class="wide"><?php esc_html_e( 'Joined As', 'jnbcoffee' ); ?><select id="f-joined" name="joined_as"><option value=""><?php esc_html_e( 'Select course', 'jnbcoffee' ); ?></option><?php foreach ( $courses as $course ) : ?><option><?php echo esc_html( $course ); ?></option><?php endforeach; ?></select></label>
						<label><?php esc_html_e( 'Duration', 'jnbcoffee' ); ?><input id="f-duration" name="duration" placeholder="<?php esc_attr_e( 'Example: 1 Month', 'jnbcoffee' ); ?>"></label>
						<label><?php esc_html_e( 'Status', 'jnbcoffee' ); ?><select id="f-status" name="status"><option>Valid</option><option>Expired</option><option>Revoked</option></select></label>
						<label><?php esc_html_e( 'Start Date', 'jnbcoffee' ); ?><input type="date" id="f-start" name="start_date"></label>
						<label><?php esc_html_e( 'End Date', 'jnbcoffee' ); ?><input type="date" id="f-end" name="end_date"></label>
						<label class="wide"><?php esc_html_e( 'Reference', 'jnbcoffee' ); ?><input id="f-ref" name="reference" placeholder="<?php esc_attr_e( 'Leave empty to auto-generate', 'jnbcoffee' ); ?>"><small><?php esc_html_e( 'Use this only when you already have a printed reference.', 'jnbcoffee' ); ?></small></label>
					</div>
					<label class="jnb-check"><input type="checkbox" id="f-visible" name="visible" value="1" checked> <?php esc_html_e( 'Show on verification page', 'jnbcoffee' ); ?></label>
					<div class="jnb-form-actions">
						<button type="submit" class="button button-primary"><?php esc_html_e( 'Save Certificate', 'jnbcoffee' ); ?></button>
						<button type="button" class="button" onclick="jnbCertClose()"><?php esc_html_e( 'Cancel', 'jnbcoffee' ); ?></button>
					</div>
				</form>
				<aside class="jnb-live-preview">
					<span class="jnb-preview-badge" id="p-status">Valid</span>
					<p><?php esc_html_e( 'Certificate of Completion', 'jnbcoffee' ); ?></p>
					<h3 id="p-name"><?php esc_html_e( 'Student Name', 'jnbcoffee' ); ?></h3>
					<strong id="p-course"><?php esc_html_e( 'Course', 'jnbcoffee' ); ?></strong>
					<span id="p-duration"><?php esc_html_e( 'Duration', 'jnbcoffee' ); ?></span>
					<div id="p-qr" class="jnb-preview-qr"></div>
					<small id="p-ref"><?php esc_html_e( 'Reference auto-generates on save', 'jnbcoffee' ); ?></small>
				</aside>
			</div>
		</div>
	</div>

	<div class="jnb-modal" id="jnb-qr-modal" hidden>
		<div class="jnb-qr-card">
			<button type="button" class="jnb-close" onclick="jnbQRClose()">×</button>
			<h2><?php esc_html_e( 'QR Preview', 'jnbcoffee' ); ?></h2>
			<div id="jnb-qr-box"></div>
			<p id="jnb-qr-url"></p>
			<div class="jnb-card-actions centered">
				<button type="button" class="button button-primary" onclick="jnbQRDownload()"><?php esc_html_e( 'Download QR', 'jnbcoffee' ); ?></button>
				<button type="button" class="button" onclick="jnbQRPrint()"><?php esc_html_e( 'Print QR', 'jnbcoffee' ); ?></button>
				<button type="button" class="button" onclick="jnbCopy(window.jnbCurrentQR.url)"><?php esc_html_e( 'Copy URL', 'jnbcoffee' ); ?></button>
				<button type="button" class="button" onclick="window.open(window.jnbCurrentQR.url,'_blank')"><?php esc_html_e( 'Open Page', 'jnbcoffee' ); ?></button>
			</div>
		</div>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
	<script>
	window.jnbCertNonce = '<?php echo esc_js( $nonce ); ?>';
	window.jnbQRLogo = '<?php echo esc_js( $qr_logo ); ?>';
	window.jnbVerifyBase = '<?php echo esc_js( home_url( '/verify/' ) ); ?>';
	window.jnbCurrentQR = { url: '', name: 'certificate', course: 'training' };
	</script>
	<?php jnbcoffee_premium_admin_assets(); ?>
	<?php
}

function jnbcoffee_render_entry_cards_panel( $current_page ) {
	$entries = get_posts( array(
		'post_type'        => 'jnb_entry',
		'posts_per_page'   => 12,
		'post_status'      => 'any',
		'orderby'          => 'date',
		'order'            => 'DESC',
		'suppress_filters' => true,
	) );
	?>
	<section class="jnb-panel">
		<div class="jnb-panel-head">
			<h2><?php esc_html_e( 'Recent Form Entries', 'jnbcoffee' ); ?></h2>
			<p><?php esc_html_e( 'Expandable cards with reference, attachment, and quick actions.', 'jnbcoffee' ); ?></p>
		</div>
		<div class="jnb-entry-grid">
		<?php if ( $entries ) : foreach ( $entries as $entry ) :
			$data      = get_post_meta( $entry->ID, '_entry_data', true );
			$ref       = get_post_meta( $entry->ID, '_entry_reference', true );
			$form      = get_post_meta( $entry->ID, '_entry_form', true );
			$email     = get_post_meta( $entry->ID, '_entry_email', true );
			$status    = get_post_meta( $entry->ID, '_entry_status', true ) ?: 'new';
			$name      = is_array( $data ) && ! empty( $data['name'] ) ? $data['name'] : get_the_title( $entry );
			$phone     = is_array( $data ) && ! empty( $data['phone'] ) ? $data['phone'] : '';
			$message   = is_array( $data ) && ! empty( $data['message'] ) ? $data['message'] : '';
			$file_id   = absint( get_post_meta( $entry->ID, '_entry_file_id', true ) );
			$file_url  = $file_id ? get_post_meta( $entry->ID, '_entry_download_url', true ) : '';
			$verify    = $ref ? jnbcoffee_certificate_verify_url( $ref ) : '';
			?>
			<article class="jnb-entry-card">
				<div class="jnb-card-top"><span class="jnb-status is-<?php echo esc_attr( $status ); ?>"><?php echo esc_html( ucfirst( $status ) ); ?></span><span><?php echo esc_html( $form ); ?></span></div>
				<h3><?php echo esc_html( $name ); ?></h3>
				<p class="jnb-muted"><?php echo esc_html( $email ); ?><?php echo $phone ? ' · ' . esc_html( $phone ) : ''; ?></p>
				<div class="jnb-mini-fields"><span><?php esc_html_e( 'Reference', 'jnbcoffee' ); ?><strong><?php echo esc_html( $ref ?: '-' ); ?></strong></span><span><?php esc_html_e( 'Date', 'jnbcoffee' ); ?><strong><?php echo esc_html( get_the_date( 'Y-m-d', $entry ) ); ?></strong></span></div>
				<details>
					<summary><?php esc_html_e( 'Quick View', 'jnbcoffee' ); ?></summary>
					<p><?php echo esc_html( $message ?: __( 'No message added.', 'jnbcoffee' ) ); ?></p>
					<?php if ( is_array( $data ) && ! empty( $data['extra'] ) && is_array( $data['extra'] ) ) : ?>
						<ul><?php foreach ( $data['extra'] as $key => $value ) : ?><li><strong><?php echo esc_html( ucwords( str_replace( '_', ' ', $key ) ) ); ?>:</strong> <?php echo esc_html( $value ); ?></li><?php endforeach; ?></ul>
					<?php endif; ?>
				</details>
				<div class="jnb-card-actions">
					<?php if ( $verify ) : ?><button type="button" class="button" onclick="window.open('<?php echo esc_url( $verify ); ?>','_blank')"><?php esc_html_e( 'Verify', 'jnbcoffee' ); ?></button><?php endif; ?>
					<?php if ( $verify ) : ?><button type="button" class="button" onclick="jnbQRPreview('<?php echo esc_js( $verify ); ?>','<?php echo esc_js( $name ); ?>','entry')"><?php esc_html_e( 'QR Preview', 'jnbcoffee' ); ?></button><?php endif; ?>
					<?php if ( $file_url ) : ?><a class="button" href="<?php echo esc_url( $file_url ); ?>"><?php esc_html_e( 'Download File', 'jnbcoffee' ); ?></a><?php endif; ?>
					<?php if ( $verify ) : ?><button type="button" class="button" onclick="jnbCopy('<?php echo esc_js( $verify ); ?>')"><?php esc_html_e( 'Copy URL', 'jnbcoffee' ); ?></button><?php endif; ?>
				</div>
			</article>
		<?php endforeach; else : ?>
			<div class="jnb-empty-state"><h3><?php esc_html_e( 'No form entries yet', 'jnbcoffee' ); ?></h3><p><?php esc_html_e( 'Submissions will appear here automatically with references and attachments.', 'jnbcoffee' ); ?></p></div>
		<?php endif; ?>
		</div>
	</section>
	<?php
}

function jnbcoffee_premium_admin_assets() {
	?>
	<style>
	.jnb-premium-admin{--jnb-brown:#5e2525;--jnb-ink:#1d1715;--jnb-muted:#746662;--jnb-line:#eadfda;--jnb-soft:#f8f4f1;max-width:1360px}
	.jnb-admin-hero{display:flex;align-items:center;justify-content:space-between;gap:24px;margin:22px 0;padding:28px;border-radius:14px;background:linear-gradient(135deg,#fff,#f6eee9);border:1px solid var(--jnb-line);box-shadow:0 10px 28px rgba(94,37,37,.08)}
	.jnb-admin-hero h1{margin:0;color:var(--jnb-ink);font-size:32px;line-height:1.1}.jnb-admin-hero p{max-width:720px;color:var(--jnb-muted);font-size:15px}.jnb-kicker{margin:0 0 6px;color:var(--jnb-brown);font-weight:800;text-transform:uppercase;letter-spacing:.08em;font-size:12px}
	.jnb-primary-action,.jnb-guided-form .button-primary{background:var(--jnb-brown)!important;border-color:var(--jnb-brown)!important;color:#fff!important;border-radius:8px;padding:10px 18px;font-weight:700;cursor:pointer}
	.jnb-stats-grid,.jnb-cert-grid,.jnb-entry-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px}.jnb-stat,.jnb-panel,.jnb-cert-card,.jnb-entry-card{background:#fff;border:1px solid var(--jnb-line);border-radius:12px;box-shadow:0 6px 20px rgba(29,23,21,.04)}
	.jnb-stat{padding:18px}.jnb-stat span{display:block;color:var(--jnb-muted);font-size:12px;text-transform:uppercase;font-weight:800}.jnb-stat strong{display:block;margin-top:8px;color:var(--jnb-ink);font-size:28px}
	.jnb-filter-bar{display:flex;gap:10px;align-items:center;margin:18px 0;flex-wrap:wrap}.jnb-filter-bar input,.jnb-filter-bar select{min-height:42px;border-radius:8px;border:1px solid var(--jnb-line);padding:0 12px}.jnb-filter-bar input{min-width:min(420px,100%);flex:1}
	.jnb-bulk-bar{display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-bottom:16px;background:var(--jnb-soft);border:1px solid var(--jnb-line);border-radius:10px;padding:12px}.jnb-bulk-bar select{min-height:38px;border-radius:8px;border:1px solid var(--jnb-line)}.jnb-card-select{display:flex;gap:8px;align-items:center}
	.jnb-ops-panel{margin-top:18px}.jnb-ops-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}.jnb-ops-card{background:#fff;border:1px solid var(--jnb-line);border-radius:12px;padding:16px}.jnb-ops-card h3{margin:0 0 12px;color:var(--jnb-ink)}.jnb-drop{display:flex;flex-direction:column;gap:6px;align-items:center;justify-content:center;text-align:center;border:2px dashed #c9aaa0;background:var(--jnb-soft);border-radius:12px;padding:20px;margin-bottom:12px;cursor:pointer}.jnb-drop input{display:none}.jnb-drop.is-over{background:#fff3ec;border-color:var(--jnb-brown)}.jnb-health-badge{display:inline-flex;border-radius:999px;padding:7px 12px;font-size:12px;font-weight:900;text-transform:uppercase}.jnb-health-badge.is-ok{background:#eaf7ef;color:#176336}.jnb-health-badge.is-bad{background:#feecec;color:#a92929}.jnb-health-list,.jnb-history-list{margin:0;display:grid;gap:8px}.jnb-health-list li,.jnb-history-list li{display:flex;justify-content:space-between;gap:10px;padding:8px 0;border-bottom:1px solid #f1e6e1}.jnb-health-list li span,.jnb-history-list li span{color:var(--jnb-muted);text-align:right}.jnb-health-list li.is-bad strong{color:#a92929}.jnb-health-list li.is-ok strong{color:#176336}
	.jnb-panel{margin-top:20px;padding:20px}.jnb-panel-head{display:flex;justify-content:space-between;gap:14px;align-items:end;margin-bottom:16px}.jnb-panel-head h2{margin:0;color:var(--jnb-ink)}.jnb-panel-head p{margin:0;color:var(--jnb-muted)}
	.jnb-cert-card,.jnb-entry-card{padding:18px;display:flex;flex-direction:column;gap:12px}.jnb-cert-card h3,.jnb-entry-card h3{margin:0;color:var(--jnb-ink);font-size:19px}.jnb-muted{margin:0;color:var(--jnb-muted)}
	.jnb-card-top{display:flex;justify-content:space-between;align-items:center;gap:8px}.jnb-status,.jnb-visible{display:inline-flex;align-items:center;border-radius:999px;padding:5px 10px;font-size:11px;font-weight:800;text-transform:uppercase}.jnb-status{background:#eef7f1;color:#16733b}.jnb-status.is-expired{background:#fff4e5;color:#9a5b00}.jnb-status.is-revoked{background:#feecec;color:#a92929}.jnb-status.is-new{background:#eaf3ff;color:#1b66a8}.jnb-visible{background:var(--jnb-soft);color:var(--jnb-muted)}
	.jnb-mini-fields{display:grid;grid-template-columns:1fr 1fr;gap:8px}.jnb-mini-fields span{background:var(--jnb-soft);border-radius:8px;padding:10px;color:var(--jnb-muted);font-size:11px;text-transform:uppercase;font-weight:800}.jnb-mini-fields strong{display:block;margin-top:4px;color:var(--jnb-ink);font-size:13px;text-transform:none;word-break:break-word}
	.jnb-card-actions{display:flex;gap:8px;flex-wrap:wrap;margin-top:auto}.jnb-card-actions .button{border-radius:7px}.jnb-card-actions.centered{justify-content:center}.jnb-danger{color:#b42318!important;border-color:#f2bbb4!important}
	.jnb-entry-card details{background:var(--jnb-soft);border-radius:8px;padding:10px}.jnb-entry-card summary{cursor:pointer;font-weight:800;color:var(--jnb-brown)}
	.jnb-empty-state{grid-column:1/-1;text-align:center;padding:40px;background:var(--jnb-soft);border-radius:12px}.jnb-toast{margin:12px 0;padding:12px 14px;border-radius:10px;background:#eaf7ef;color:#176336;border:1px solid #bfe5ca}
	.jnb-modal[hidden]{display:none}.jnb-modal{position:fixed;inset:0;z-index:100000;background:rgba(20,10,8,.54);display:flex;align-items:center;justify-content:center;padding:18px}.jnb-modal-card,.jnb-qr-card{background:#fff;border-radius:16px;max-width:980px;width:min(980px,96vw);max-height:92vh;overflow:auto;padding:24px;position:relative;box-shadow:0 24px 70px rgba(0,0,0,.22)}.jnb-qr-card{max-width:460px;text-align:center}
	.jnb-close{position:absolute;right:14px;top:12px;border:0;background:transparent;font-size:28px;line-height:1;cursor:pointer;color:var(--jnb-muted)}.jnb-modal-grid{display:grid;grid-template-columns:minmax(0,1.2fr) minmax(280px,.8fr);gap:22px}.jnb-guided-form h2{margin:0 0 6px}.jnb-guided-form p{margin:0 0 18px;color:var(--jnb-muted)}
	.jnb-form-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}.jnb-form-grid label{display:flex;flex-direction:column;gap:6px;font-weight:800;color:var(--jnb-ink)}.jnb-form-grid .wide{grid-column:1/-1}.jnb-form-grid input,.jnb-form-grid select{min-height:44px;border:1px solid var(--jnb-line);border-radius:8px;padding:0 12px}.jnb-form-grid small{color:var(--jnb-muted);font-weight:500}.jnb-check{display:flex;gap:8px;align-items:center;margin:14px 0;font-weight:700}.jnb-form-actions{display:flex;gap:10px;flex-wrap:wrap}
	.jnb-live-preview{border:1px solid var(--jnb-line);border-radius:14px;padding:22px;text-align:center;background:linear-gradient(180deg,#fff,#fbf7f4);display:flex;flex-direction:column;align-items:center;gap:10px}.jnb-live-preview h3{font-family:Georgia,serif;color:var(--jnb-brown);font-size:28px;margin:0}.jnb-live-preview p{margin:0;color:var(--jnb-muted);text-transform:uppercase;font-weight:800;letter-spacing:.08em;font-size:11px}.jnb-preview-badge{align-self:flex-end;background:#eef7f1;color:#16733b;border-radius:999px;padding:5px 10px;font-weight:800}.jnb-preview-qr canvas,.jnb-preview-qr img,#jnb-qr-box canvas,#jnb-qr-box img{border-radius:10px;max-width:100%;height:auto;background:#fff}#jnb-qr-url{word-break:break-all;color:var(--jnb-muted)}.jnb-qr-logo-note{margin:8px 0 0!important;color:var(--jnb-muted);font-size:12px}
	@media(max-width:782px){.jnb-admin-hero,.jnb-panel-head{align-items:flex-start;flex-direction:column}.jnb-modal-grid,.jnb-form-grid,.jnb-ops-grid{grid-template-columns:1fr}.jnb-mini-fields{grid-template-columns:1fr}.jnb-card-actions .button{flex:1}.jnb-premium-admin{margin-right:10px}.jnb-admin-hero{padding:20px}.jnb-admin-hero h1{font-size:26px}.jnb-health-list li,.jnb-history-list li{display:block}.jnb-health-list li span,.jnb-history-list li span{text-align:left;display:block;margin-top:3px}}
	</style>
	<script>
	(function(){
		var logo = null;
		if (window.jnbQRLogo) {
			logo = new Image();
			logo.crossOrigin = 'anonymous';
			logo.src = window.jnbQRLogo;
		}
		function byId(id){ return document.getElementById(id); }
		function notice(text, bad){
			var n = byId('jnb-cert-notice');
			if (!n) return;
			n.hidden = false;
			n.textContent = text;
			n.style.background = bad ? '#feecec' : '#eaf7ef';
			n.style.color = bad ? '#a92929' : '#176336';
			setTimeout(function(){ n.hidden = true; }, 3600);
		}
		function fillQR(container, url, size){
			container.innerHTML = '';
			if (typeof QRCode === 'undefined' || !url) return;
			new QRCode(container, { text: url, width: size || 256, height: size || 256, correctLevel: QRCode.CorrectLevel.H });
			setTimeout(function(){
				var canvas = container.querySelector('canvas');
				if (canvas) addLogoWhenReady(canvas);
			}, 180);
		}
		function addLogoWhenReady(canvas){
			if (!logo) {
				addLogo(canvas);
				return;
			}
			if (logo.complete && logo.naturalWidth) {
				addLogo(canvas);
				return;
			}
			logo.onload = function(){ addLogo(canvas); };
			logo.onerror = function(){ addLogo(canvas); };
		}
		function addLogo(canvas){
			var ctx = canvas.getContext('2d'), s = canvas.width, r = s * .15, cx = s / 2, cy = s / 2;
			ctx.save();
			ctx.fillStyle = '#fff';
			ctx.beginPath();
			ctx.arc(cx, cy, r, 0, Math.PI * 2);
			ctx.fill();
			if (logo && logo.complete && logo.naturalWidth) {
				ctx.beginPath();
				ctx.arc(cx, cy, r * .82, 0, Math.PI * 2);
				ctx.clip();
				ctx.drawImage(logo, cx - r * .72, cy - r * .72, r * 1.44, r * 1.44);
			} else {
				ctx.fillStyle = '#5e2525';
				ctx.font = 'bold ' + Math.round(s * .052) + 'px Arial,sans-serif';
				ctx.textAlign = 'center';
				ctx.textBaseline = 'middle';
				ctx.fillText('J&B', cx, cy);
			}
			ctx.restore();
		}
		function currentRef(){
			var ref = byId('f-ref').value.trim();
			return ref || 'AUTO';
		}
		function preview(){
			byId('p-name').textContent = byId('f-name').value.trim() || 'Student Name';
			byId('p-course').textContent = byId('f-joined').value || 'Course';
			byId('p-duration').textContent = byId('f-duration').value.trim() || 'Duration';
			byId('p-status').textContent = byId('f-status').value || 'Valid';
			byId('p-ref').textContent = currentRef() === 'AUTO' ? 'Reference auto-generates on save' : currentRef();
			var ref = byId('f-ref').value.trim();
			fillQR(byId('p-qr'), ref ? window.jnbVerifyBase + encodeURIComponent(ref) + '/' : '', 142);
		}
		window.jnbCertOpen = function(){
			byId('jnb-cert-form').reset();
			byId('f-id').value = 0;
			byId('f-name').readOnly = false;
			byId('f-ref').readOnly = false;
			byId('jnb-cert-modal-title').textContent = 'Add Certificate';
			byId('jnb-cert-modal').hidden = false;
			preview();
		};
		window.jnbCertEdit = function(btn){
			var card = btn.closest('.jnb-cert-card');
			var data = JSON.parse(card.getAttribute('data-cert'));
			byId('f-id').value = data.id || 0;
			byId('f-name').value = data.full_name || '';
			byId('f-gender').value = data.gender || '';
			byId('f-joined').value = data.joined_as || '';
			byId('f-duration').value = data.duration || '';
			byId('f-start').value = data.start_date || '';
			byId('f-end').value = data.end_date || '';
			byId('f-ref').value = data.reference || '';
			byId('f-status').value = data.status || 'Valid';
			byId('f-visible').checked = String(data.visible) === '1';
			byId('f-name').readOnly = false;
			byId('f-ref').readOnly = true;
			byId('jnb-cert-modal-title').textContent = 'Edit Certificate';
			byId('jnb-cert-modal').hidden = false;
			preview();
		};
		window.jnbCertClose = function(){ byId('jnb-cert-modal').hidden = true; };
		window.jnbCertDelete = function(id){
			if (!confirm('Delete this certificate?')) return;
			var data = new FormData();
			data.append('action', 'jnb_cert_delete');
			data.append('cert_id', id);
			data.append('_jnb_cert_nonce', window.jnbCertNonce);
			fetch(ajaxurl, { method:'POST', body:data }).then(function(r){ return r.json(); }).then(function(res){
				if (res.success) location.reload();
				else notice('Delete failed. Please try again.', true);
			});
		};
		window.jnbCertPrint = function(id){
			var data = new FormData();
			data.append('action', 'jnb_print_certificate');
			data.append('cert_id', id);
			fetch(ajaxurl, { method:'POST', body:data }).then(function(r){ return r.json(); }).then(function(res){
				if (!res.success) { notice('Print preview failed.', true); return; }
				var w = window.open('', '_blank');
				w.document.write(res.data.html);
				w.document.close();
			});
		};
		window.jnbQRPreview = function(url, name, course){
			window.jnbCurrentQR = { url:url, name:name || 'certificate', course:course || 'training' };
			byId('jnb-qr-modal').hidden = false;
			byId('jnb-qr-url').textContent = url;
			fillQR(byId('jnb-qr-box'), url, 340);
		};
		window.jnbQRClose = function(){ byId('jnb-qr-modal').hidden = true; };
		window.jnbQRDownload = function(){
			var canvas = byId('jnb-qr-box').querySelector('canvas');
			if (!canvas) return;
			var safe = (window.jnbCurrentQR.name + '-' + window.jnbCurrentQR.course + '-qr').replace(/[^a-z0-9\-_]+/gi, '_');
			var a = document.createElement('a');
			a.download = safe + '.png';
			try {
				a.href = canvas.toDataURL('image/png');
			} catch (e) {
				notice('QR logo could not be exported because the image is blocked by browser security. Upload the logo in Site Images and try again.', true);
				return;
			}
			a.click();
		};
		window.jnbQRPrint = function(){
			var canvas = byId('jnb-qr-box').querySelector('canvas');
			if (!canvas) return;
			var w = window.open('', '_blank');
			w.document.write('<html><head><title>QR</title><style>body{font-family:Arial,sans-serif;text-align:center;padding:32px}img{width:360px;max-width:90vw}p{word-break:break-all;color:#555}</style></head><body><img src="'+canvas.toDataURL('image/png')+'"><p>'+window.jnbCurrentQR.url+'</p><script>window.print();<\/script></body></html>');
			w.document.close();
		};
		window.jnbCopy = function(text){
			if (!text) return;
			navigator.clipboard.writeText(text).then(function(){ notice('Copied to clipboard.'); });
		};
		document.querySelectorAll('#jnb-cert-form input,#jnb-cert-form select').forEach(function(el){ el.addEventListener('input', preview); el.addEventListener('change', preview); });
		byId('jnb-cert-form').addEventListener('submit', function(e){
			e.preventDefault();
			var data = new FormData(this);
			data.append('action', 'jnb_cert_save');
			data.append('_jnb_cert_nonce', window.jnbCertNonce);
			fetch(ajaxurl, { method:'POST', body:data }).then(function(r){ return r.json(); }).then(function(res){
				if (res.success) {
					notice('Certificate saved. QR and verification link are ready.');
					setTimeout(function(){ location.reload(); }, 650);
				} else {
					notice(res.data || 'Save failed. Please check the form.', true);
				}
			}).catch(function(){ notice('Network error. Please try again.', true); });
		});
	})();
	</script>
	<?php
}
