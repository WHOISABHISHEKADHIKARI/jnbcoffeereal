<?php
/*
Template Name: Certificate Verification
*/

$ref = get_query_var( 'jnb_verify_ref' );
if ( ! $ref ) {
	$ref = get_query_var( 'cert_ref' );
}
$from_rewrite = ! empty( $ref );
if ( ! $ref ) {
	$request_path = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) : '';
	$request_path = trim( (string) $request_path, '/' );
	if ( preg_match( '#^verify/([^/]+)/?$#', $request_path, $matches ) ) {
		$ref          = sanitize_text_field( rawurldecode( $matches[1] ) );
		$from_rewrite = true;
	}
}
if ( ! $ref && isset( $_GET['ref'] ) ) {
	$ref = sanitize_text_field( wp_unslash( $_GET['ref'] ) );
}

$cert         = null;
$entry        = null;
$lookup_error = '';
$verify_url   = $ref ? home_url( '/verify/' . rawurlencode( $ref ) . '/' ) : home_url( '/verify/' );
$ip           = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
$rate_key     = $ip ? 'jnb_verify_rate_' . wp_hash( $ip ) : '';

if ( $ref ) {
	if ( ! $from_rewrite && isset( $_GET['_wpnonce'] ) && ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'cert_lookup' ) ) {
		$lookup_error = __( 'Invalid or expired verification link. Please try again.', 'jnbcoffee' );
	} elseif ( $rate_key ) {
		$attempts = (int) get_transient( $rate_key );
		if ( $attempts >= 10 ) {
			$lookup_error = __( 'Too many verification attempts. Please try again later.', 'jnbcoffee' );
		} else {
			set_transient( $rate_key, $attempts + 1, 3600 );
		}
	}

	if ( ! $lookup_error ) {
		$posts = get_posts( array(
			'post_type'        => 'certificate',
			'posts_per_page'   => 1,
			'meta_query'       => array(
				'relation' => 'AND',
				array( 'key' => '_jnb_cert_reference', 'value' => $ref ),
				array(
					'relation' => 'OR',
					array( 'key' => '_jnb_cert_visible', 'value' => '1' ),
					array( 'key' => '_jnb_cert_visible', 'compare' => 'NOT EXISTS' ),
				),
			),
			'suppress_filters' => true,
		) );
		if ( ! empty( $posts ) ) {
			$cert = $posts[0];
		}

		if ( ! $cert ) {
			$entry_posts = get_posts( array(
				'post_type'        => 'jnb_entry',
				'posts_per_page'   => 1,
				'meta_key'         => '_entry_reference',
				'meta_value'       => $ref,
				'suppress_filters' => true,
			) );
			if ( empty( $entry_posts ) ) {
				$entry_posts = get_posts( array(
					'post_type'        => 'jnb_entry',
					'posts_per_page'   => 1,
					'meta_key'         => '_entry_data',
					'meta_value'       => $ref,
					'meta_compare'     => 'LIKE',
					'suppress_filters' => true,
				) );
			}
			if ( ! empty( $entry_posts ) ) {
				$entry = $entry_posts[0];
			}
		}
	}
}

$record_type = $cert ? 'certificate' : ( $entry ? 'entry' : 'empty' );
$qr_logo     = function_exists( 'jnbcoffee_qr_logo_url' ) ? jnbcoffee_qr_logo_url() : jnbcoffee_asset( 'logo.png' );

get_header();
?>
<main id="primary" class="verify-page">
	<section class="verify-hero">
		<div class="jnb-container verify-hero-inner">
			<div>
				<p class="eyebrow color-accent"><?php echo esc_html( jnbcoffee_design_setting( 'cert_page_title', 'Certificate Verification' ) ); ?></p>
				<h1><?php echo esc_html( jnbcoffee_design_setting( 'cert_success_heading', 'Certificate Verification' ) ); ?></h1>
				<p><?php echo esc_html( jnbcoffee_design_setting( 'cert_page_subtitle', 'Verify the authenticity of J&B Coffee certificates and inquiry references.' ) ); ?></p>
			</div>
			<form class="verify-search" method="get">
				<?php wp_nonce_field( 'cert_lookup' ); ?>
				<input type="text" name="ref" value="<?php echo esc_attr( $ref ); ?>" placeholder="<?php echo esc_attr( jnbcoffee_design_setting( 'cert_search_placeholder', 'Enter your certificate reference code' ) ); ?>" required>
				<button class="button button-primary" type="submit"><?php echo esc_html( jnbcoffee_design_setting( 'cert_search_btn', 'Verify' ) ); ?></button>
			</form>
		</div>
	</section>

	<section class="verify-shell">
		<div class="jnb-container">
			<div class="verify-layout verify-layout-<?php echo esc_attr( $record_type ); ?>">
				<article class="verify-result-card jnb-card">
					<?php if ( $cert ) :
						$name     = get_post_meta( $cert->ID, '_jnb_cert_full_name', true ) ?: get_the_title( $cert );
						$gender   = get_post_meta( $cert->ID, '_jnb_cert_gender', true );
						$joined   = get_post_meta( $cert->ID, '_jnb_cert_joined_as', true );
						$duration = get_post_meta( $cert->ID, '_jnb_cert_duration', true );
						$start    = get_post_meta( $cert->ID, '_jnb_cert_start_date', true );
						$end      = get_post_meta( $cert->ID, '_jnb_cert_end_date', true );
						$status   = get_post_meta( $cert->ID, '_jnb_cert_status', true ) ?: 'Valid';
						$ref_val  = get_post_meta( $cert->ID, '_jnb_cert_reference', true );
						$qr_url   = jnbcoffee_certificate_verify_url( $ref_val );
					?>
					<div class="verify-card-head">
						<span class="verify-status is-<?php echo esc_attr( strtolower( $status ) ); ?>"><?php echo esc_html( $status ); ?></span>
						<span class="verify-kicker"><?php esc_html_e( 'Official Record', 'jnbcoffee' ); ?></span>
					</div>
					<div class="verify-title-block">
						<span class="verify-mark" aria-hidden="true">J&B</span>
						<h2><?php echo esc_html( $name ); ?></h2>
						<p><?php esc_html_e( 'Certificate of Completion', 'jnbcoffee' ); ?></p>
					</div>
					<div class="verify-fields">
						<?php if ( $joined ) : ?><div><span><?php esc_html_e( 'Course', 'jnbcoffee' ); ?></span><strong><?php echo esc_html( $joined ); ?></strong></div><?php endif; ?>
						<?php if ( $duration ) : ?><div><span><?php esc_html_e( 'Duration', 'jnbcoffee' ); ?></span><strong><?php echo esc_html( $duration ); ?></strong></div><?php endif; ?>
						<?php if ( $gender ) : ?><div><span><?php esc_html_e( 'Gender', 'jnbcoffee' ); ?></span><strong><?php echo esc_html( $gender ); ?></strong></div><?php endif; ?>
						<?php if ( $start || $end ) : ?><div><span><?php esc_html_e( 'Period', 'jnbcoffee' ); ?></span><strong><?php echo esc_html( ( $start ?: '-' ) . ' to ' . ( $end ?: '-' ) ); ?></strong></div><?php endif; ?>
						<div><span><?php esc_html_e( 'Reference', 'jnbcoffee' ); ?></span><strong><code><?php echo esc_html( $ref_val ); ?></code></strong></div>
					</div>
					<div class="verify-actions">
						<a class="button button-dark" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Visit Website', 'jnbcoffee' ); ?></a>
						<button class="button button-ghost-dark" type="button" data-verify-download data-name="<?php echo esc_attr( $name ); ?>" data-course="<?php echo esc_attr( $joined ?: 'certificate' ); ?>"><?php esc_html_e( 'Download QR', 'jnbcoffee' ); ?></button>
					</div>
					<?php elseif ( $entry ) :
						$entry_data = get_post_meta( $entry->ID, '_entry_data', true );
						$e_name     = is_array( $entry_data ) && isset( $entry_data['name'] ) ? $entry_data['name'] : get_the_title( $entry );
						$e_email    = is_array( $entry_data ) && isset( $entry_data['email'] ) ? $entry_data['email'] : '';
						$e_phone    = is_array( $entry_data ) && isset( $entry_data['phone'] ) ? $entry_data['phone'] : '';
						$e_course   = is_array( $entry_data ) && isset( $entry_data['extra']['course'] ) ? $entry_data['extra']['course'] : '';
						$qr_url     = home_url( '/verify/' . rawurlencode( $ref ) . '/' );
					?>
					<div class="verify-card-head">
						<span class="verify-status is-valid"><?php esc_html_e( 'Record Found', 'jnbcoffee' ); ?></span>
						<span class="verify-kicker"><?php esc_html_e( 'Inquiry Reference', 'jnbcoffee' ); ?></span>
					</div>
					<div class="verify-title-block">
						<span class="verify-mark" aria-hidden="true">J&B</span>
						<h2><?php echo esc_html( $e_name ); ?></h2>
						<p><?php esc_html_e( 'Submission received by J&B Coffee', 'jnbcoffee' ); ?></p>
					</div>
					<div class="verify-fields">
						<?php if ( $e_email ) : ?><div><span><?php esc_html_e( 'Email', 'jnbcoffee' ); ?></span><strong><?php echo esc_html( $e_email ); ?></strong></div><?php endif; ?>
						<?php if ( $e_phone ) : ?><div><span><?php esc_html_e( 'Phone', 'jnbcoffee' ); ?></span><strong><?php echo esc_html( $e_phone ); ?></strong></div><?php endif; ?>
						<?php if ( $e_course ) : ?><div><span><?php esc_html_e( 'Course', 'jnbcoffee' ); ?></span><strong><?php echo esc_html( $e_course ); ?></strong></div><?php endif; ?>
						<div><span><?php esc_html_e( 'Reference', 'jnbcoffee' ); ?></span><strong><code><?php echo esc_html( $ref ); ?></code></strong></div>
					</div>
					<div class="verify-actions">
						<a class="button button-dark" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Visit Website', 'jnbcoffee' ); ?></a>
						<button class="button button-ghost-dark" type="button" data-verify-download data-name="<?php echo esc_attr( $e_name ); ?>" data-course="<?php echo esc_attr( $e_course ?: 'entry' ); ?>"><?php esc_html_e( 'Download QR', 'jnbcoffee' ); ?></button>
					</div>
					<?php elseif ( $lookup_error ) : ?>
					<div class="verify-empty-state is-error">
						<span aria-hidden="true">!</span>
						<h2><?php esc_html_e( 'Verification Error', 'jnbcoffee' ); ?></h2>
						<p><?php echo esc_html( $lookup_error ); ?></p>
					</div>
					<?php elseif ( $ref ) : ?>
					<div class="verify-empty-state">
						<span aria-hidden="true">?</span>
						<h2><?php esc_html_e( 'Not Found', 'jnbcoffee' ); ?></h2>
						<p><?php echo esc_html( jnbcoffee_design_setting( 'cert_not_found', 'No certificate found with this reference code.' ) ); ?></p>
					</div>
					<?php else : ?>
					<div class="verify-empty-state">
						<span aria-hidden="true">J&B</span>
						<h2><?php echo esc_html( jnbcoffee_design_setting( 'cert_empty_heading', 'Enter Reference' ) ); ?></h2>
						<p><?php echo esc_html( jnbcoffee_design_setting( 'cert_empty_text', 'Enter your certificate reference code above to verify its authenticity.' ) ); ?></p>
					</div>
					<?php endif; ?>
				</article>

				<aside class="verify-side-card jnb-card">
					<div class="verify-qr-box" data-verify-qr="<?php echo esc_url( $verify_url ); ?>" data-qr-logo="<?php echo esc_url( $qr_logo ); ?>"></div>
					<h3><?php esc_html_e( 'Scan to Verify', 'jnbcoffee' ); ?></h3>
					<p><?php esc_html_e( 'Every QR points to this secure verification page and includes the J&B Coffee center logo.', 'jnbcoffee' ); ?></p>
					<?php if ( $ref ) : ?>
						<code><?php echo esc_html( $ref ); ?></code>
					<?php endif; ?>
				</aside>
			</div>
		</div>
	</section>
</main>

<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
(function(){
	function safeName(value) {
		return (value || 'verify').replace(/[^a-zA-Z0-9\-_ ]/g, '').replace(/\s+/g, '_');
	}
	function addLogo(canvas, logoUrl) {
		var ctx = canvas.getContext('2d');
		var s = canvas.width, r = s * 0.16, cx = s / 2, cy = s / 2;
		function fallback() {
			ctx.save();
			ctx.fillStyle = '#fff';
			ctx.beginPath(); ctx.arc(cx, cy, r, 0, Math.PI * 2); ctx.fill();
			ctx.fillStyle = '#5e2525';
			ctx.font = 'bold ' + Math.round(s * 0.055) + 'px Arial,sans-serif';
			ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
			ctx.fillText('J&B', cx, cy);
			ctx.restore();
		}
		if (!logoUrl) { fallback(); return; }
		var img = new Image();
		img.crossOrigin = 'anonymous';
		img.onload = function(){
			ctx.save();
			ctx.fillStyle = '#fff';
			ctx.beginPath(); ctx.arc(cx, cy, r, 0, Math.PI * 2); ctx.fill();
			ctx.beginPath(); ctx.arc(cx, cy, r * 0.82, 0, Math.PI * 2); ctx.clip();
			ctx.drawImage(img, cx - r * 0.72, cy - r * 0.72, r * 1.44, r * 1.44);
			ctx.restore();
		};
		img.onerror = fallback;
		img.src = logoUrl;
	}
	function renderQR(box) {
		var url = box.getAttribute('data-verify-qr');
		var logo = box.getAttribute('data-qr-logo');
		if (!url || typeof QRCode === 'undefined') return;
		box.innerHTML = '';
		new QRCode(box, { text:url, width:220, height:220, correctLevel:QRCode.CorrectLevel.H });
		setTimeout(function(){
			var canvas = box.querySelector('canvas');
			if (canvas) addLogo(canvas, logo);
		}, 120);
	}
	document.querySelectorAll('.verify-qr-box').forEach(renderQR);
	document.querySelectorAll('[data-verify-download]').forEach(function(button){
		button.addEventListener('click', function(){
			var box = document.querySelector('.verify-qr-box');
			var canvas = box ? box.querySelector('canvas') : null;
			if (!canvas) return;
			var a = document.createElement('a');
			a.download = safeName(button.getAttribute('data-name')) + '-' + safeName(button.getAttribute('data-course')) + '-qr.png';
			a.href = canvas.toDataURL('image/png');
			a.click();
		});
	});
})();
</script>
<?php get_footer(); ?>
