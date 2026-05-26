<?php
/*
Template Name: Certificate Verification
*/
$ref = get_query_var( 'cert_ref' );
$from_rewrite = ! empty( $ref );
if ( ! $ref && isset( $_GET['ref'] ) ) {
	$ref = sanitize_text_field( wp_unslash( $_GET['ref'] ) );
}
$cert     = null;
$entry    = null;
$lookup_error = '';

$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
$rate_key = $ip ? 'jnb_verify_rate_' . wp_hash( $ip ) : '';

if ( $ref ) {
	if ( ! $from_rewrite && ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'cert_lookup' ) ) ) {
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
			'post_type'      => 'certificate',
			'posts_per_page' => 1,
			'meta_query'     => array(
				'relation' => 'AND',
				array( 'key' => '_jnb_cert_reference', 'value' => $ref ),
				array( 'relation' => 'OR',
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
				'post_type'      => 'jnb_entry',
				'posts_per_page' => 1,
				'meta_key'       => '_entry_reference',
				'meta_value'     => $ref,
				'suppress_filters' => true,
			) );
			if ( empty( $entry_posts ) ) {
				$entry_posts = get_posts( array(
					'post_type'      => 'jnb_entry',
					'posts_per_page' => 1,
					'meta_key'       => '_entry_data',
					'meta_value'     => $ref,
					'meta_compare'   => 'LIKE',
					'suppress_filters' => true,
				) );
			}
			if ( empty( $entry_posts ) ) {
				$entry_posts = get_posts( array(
					'post_type'      => 'jnb_entry',
					'posts_per_page' => 1,
					's'              => $ref,
					'suppress_filters' => true,
				) );
			}
			if ( ! empty( $entry_posts ) ) {
				$entry = $entry_posts[0];
			}
		}
	}
}

$profession = '';
if ( $cert ) {
	$profession = get_post_meta( $cert->ID, '_jnb_cert_joined_as', true );
} elseif ( $entry ) {
	$ed = get_post_meta( $entry->ID, '_entry_data', true );
	$profession = is_array( $ed ) && isset( $ed['extra']['course'] ) ? $ed['extra']['course'] : '';
}

$profiles = array(
	'Housekeeping Training'   => array( 'icon' => '🏠', 'color' => '#2c6b4a', 'badge' => 'Housekeeping Pro' ),
	'Bartending Training'     => array( 'icon' => '🍸', 'color' => '#8b3a3a', 'badge' => 'Certified Bartender' ),
	'Cooking Training'        => array( 'icon' => '👨‍🍳', 'color' => '#c97d2e', 'badge' => 'Kitchen Certified' ),
	'Barista Training'        => array( 'icon' => '☕', 'color' => '#5c3a1e', 'badge' => 'Certified Barista' ),
	'Soft Skills Training'    => array( 'icon' => '🎯', 'color' => '#2a6f7a', 'badge' => 'Skills Certified' ),
	'Tandoor Training'        => array( 'icon' => '🔥', 'color' => '#b6492a', 'badge' => 'Tandoor Specialist' ),
	'Waiter / Waitress Training' => array( 'icon' => '🤵', 'color' => '#3d3d5c', 'badge' => 'Service Pro' ),
	'Bakery Training'         => array( 'icon' => '🥐', 'color' => '#a6623e', 'badge' => 'Bakery Certified' ),
	'Pizza Maker Training'    => array( 'icon' => '🍕', 'color' => '#b53b2c', 'badge' => 'Pizzaiolo Certified' ),
	'Sushi Training'          => array( 'icon' => '🍣', 'color' => '#2d5a4a', 'badge' => 'Sushi Chef Certified' ),
);
$default_profile = array( 'icon' => '📜', 'color' => '#7a3a3a', 'badge' => 'Training Certificate' );
$profile = isset( $profiles[ $profession ] ) ? $profiles[ $profession ] : $default_profile;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="robots" content="noindex,nofollow">
	<meta name="description" content="<?php bloginfo( 'description' ); ?>">
	<link rel="canonical" href="<?php echo esc_url( home_url( add_query_arg( null, null ) ) ); ?>">
	<meta property="og:title" content="<?php echo esc_attr( wp_get_document_title() ); ?>">
	<meta property="og:description" content="<?php bloginfo( 'description' ); ?>">
	<meta property="og:url" content="<?php echo esc_url( home_url( add_query_arg( null, null ) ) ); ?>">
	<meta property="og:type" content="website">
	<meta property="og:site_name" content="<?php bloginfo( 'name' ); ?>">
	<meta name="twitter:card" content="summary">
	<title><?php
		if ( $cert ) {
			echo esc_html( sprintf( __( 'Certificate | %s', 'jnbcoffee' ), get_post_meta( $cert->ID, '_jnb_cert_full_name', true ) ) );
		} elseif ( $entry ) {
			$entry_data = get_post_meta( $entry->ID, '_entry_data', true );
			$entry_name = is_array( $entry_data ) && isset( $entry_data['name'] ) ? $entry_data['name'] : '';
			echo esc_html( sprintf( __( 'Inquiry Reference | %s', 'jnbcoffee' ), $entry_name ?: get_the_title( $entry ) ) );
		} else {
			esc_html_e( 'Not Found', 'jnbcoffee' );
		}
	?> | <?php bloginfo( 'name' ); ?></title>
	<style>
		*{box-sizing:border-box;margin:0;padding:0;}
		body{font-family:Poppins,Arial,sans-serif;background:linear-gradient(145deg,#f6f3f2 0%,#ede6e2 100%);color:#1a1a1a;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;}
		.verify-wrap{width:100%;max-width:540px;}
		.verify-brand{text-align:center;margin-bottom:24px;}
		.verify-brand .brand-icon{font-size:2.6rem;line-height:1;margin-bottom:6px;display:block;}
		.verify-brand .brand-name{font-family:"cooper-black-std",serif;font-size:1.6rem;color:#240202;letter-spacing:.03em;line-height:1.2;}
		.verify-brand .brand-tag{font-size:.7rem;color:#7a3a3a;text-transform:uppercase;letter-spacing:.16em;margin-top:4px;font-weight:600;}
		.verify-card{background:#fff;border-radius:24px;padding:10px 32px 32px;box-shadow:0 8px 32px rgba(36,2,2,.08),0 2px 8px rgba(36,2,2,.04);position:relative;overflow:hidden;border:1px solid rgba(236,228,225,.6);}
		.verify-card .accent-bar{position:absolute;top:0;left:0;right:0;height:5px;background:<?php echo esc_attr( $profile['color'] ); ?>;border-radius:24px 24px 0 0;}
		.verify-card .prof-badge{display:inline-flex;align-items:center;gap:8px;background:<?php echo esc_attr( $profile['color'] ); ?>;color:#fff;padding:6px 16px 6px 12px;border-radius:999px;font-size:.78rem;font-weight:700;margin-bottom:16px;box-shadow:0 2px 8px rgba(0,0,0,.08);}
		.verify-card .prof-badge .icon{font-size:1rem;}
		.verify-card .title-area{text-align:center;margin-bottom:18px;}
		.verify-card .title-area h1{font-family:"cooper-black-std",serif;font-size:1.45rem;color:#240202;margin-bottom:4px;letter-spacing:-.01em;}
		.verify-card .title-area .sub{color:#7a3a3a;font-size:.8rem;font-weight:600;letter-spacing:.04em;}
		.verify-card .title-area .sub em{font-style:normal;color:#4d4949;font-weight:400;}
		.v-field{margin-bottom:0;display:flex;flex-wrap:wrap;padding:10px 0;border-bottom:1px solid #f0eae7;}
		.v-field:last-of-type{border-bottom:0;}
		.v-field strong{width:120px;flex-shrink:0;font-size:.72rem;text-transform:uppercase;letter-spacing:.08em;color:#7a3a3a;padding-top:3px;font-weight:700;}
		.v-field span{flex:1;font-size:.92rem;color:#1a1a1a;word-break:break-word;}
		.verify-status{display:inline-flex;align-items:center;gap:6px;padding:5px 18px;border-radius:999px;font-weight:800;font-size:.78rem;margin-bottom:18px;letter-spacing:.04em;}
		.verify-status.valid{background:#eaf8ef;color:#176d35;}
		.verify-status.expired{background:#fff4e5;color:#994d00;}
		.verify-status.revoked{background:#fff1f1;color:#8c1d1d;}
		.verify-status::before{content:'';width:7px;height:7px;border-radius:50%;background:currentColor;}
		.v-qr-box{margin:18px 0 16px;text-align:center;background:#faf8f7;border-radius:16px;padding:18px;border:1px dashed #ece4e1;}
		.v-qr-box img{width:130px;height:130px;border-radius:10px;}
		.v-qr-box .v-qr-actions{margin-top:12px;}
		.v-qr-box .v-qr-actions button{background:#240202;color:#fff;border:0;border-radius:999px;padding:9px 22px;font-size:.78rem;font-weight:600;cursor:pointer;font-family:inherit;transition:background .2s,transform .15s;}
		.v-qr-box .v-qr-actions button:hover{background:#7a3a3a;transform:translateY(-1px);}
		.verify-visit{margin-top:18px;}
		.verify-visit a{display:flex;align-items:center;justify-content:center;gap:10px;background:linear-gradient(135deg,#240202,#3d1515);color:#fff;padding:12px 28px;border-radius:999px;font-weight:700;font-size:.85rem;text-decoration:none;transition:transform .2s,box-shadow .2s;box-shadow:0 4px 14px rgba(36,2,2,.15);}
		.verify-visit a:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(36,2,2,.2);}
		.verify-visit a .arr{font-size:1.1rem;transition:transform .2s;}
		.verify-visit a:hover .arr{transform:translateX(3px);}
		.verify-lookup{margin-top:20px;padding-top:20px;border-top:1px solid #ece4e1;}
		.verify-lookup .look-label{font-size:.72rem;text-transform:uppercase;letter-spacing:.1em;color:#7a3a3a;font-weight:700;margin-bottom:10px;text-align:center;}
		.verify-lookup form{display:flex;gap:8px;}
		.verify-lookup input[type="text"]{flex:1;border:2px solid #ece4e1;border-radius:12px;padding:11px 16px;font:inherit;font-size:.88rem;background:#fff;color:#1a1a1a;outline:0;transition:border-color .2s;}
		.verify-lookup input[type="text"]:focus{border-color:#7a3a3a;}
		.verify-lookup button{border:0;border-radius:12px;background:#240202;color:#fff;padding:11px 26px;font-weight:700;cursor:pointer;white-space:nowrap;font-size:.88rem;transition:background .2s;}
		.verify-lookup button:hover{background:#7a3a3a;}
		.verify-footer{margin-top:24px;text-align:center;font-size:.75rem;color:#999;}
		.verify-footer a{color:#7a3a3a;text-decoration:none;font-weight:600;}
		.verify-footer a:hover{text-decoration:underline;}
		.not-found{text-align:center;padding:36px 0 20px;}
		.not-found .nf-icon{font-size:3rem;margin-bottom:12px;display:block;}
		.not-found h2{font-family:"cooper-black-std",serif;color:#240202;margin-bottom:6px;font-size:1.6rem;}
		.not-found p{color:#7a3a3a;font-size:.88rem;}
		.verify-dl-btn{display:inline-flex;align-items:center;gap:6px;}
		.verify-stamp{text-align:center;margin:6px 0 8px;opacity:.7;}
		.verify-stamp svg{width:40px;height:40px;}
		.verify-stamp .stamp-label{font-size:.55rem;text-transform:uppercase;letter-spacing:.14em;color:#7a3a3a;margin-top:2px;}
		@media(max-width:480px){.verify-card{padding:8px 20px 24px;}.v-field strong{width:100%;margin-bottom:2px;font-size:.7rem;}.verify-lookup form{flex-direction:column;}.verify-brand .brand-icon{font-size:2rem;}}
	</style>
	<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
</head>
<body>
	<div class="verify-wrap">
		<div class="verify-brand">
			<span class="brand-icon">☕</span>
			<div class="brand-name">J&B Coffee</div>
			<div class="brand-tag"><?php esc_html_e( 'Official Document Verification', 'jnbcoffee' ); ?></div>
		</div>
		<div class="verify-card">
			<div class="accent-bar"></div>
			<?php if ( $cert ) :
				$name     = get_post_meta( $cert->ID, '_jnb_cert_full_name', true );
				$gender   = get_post_meta( $cert->ID, '_jnb_cert_gender', true );
				$joined   = get_post_meta( $cert->ID, '_jnb_cert_joined_as', true );
				$duration = get_post_meta( $cert->ID, '_jnb_cert_duration', true );
				$start    = get_post_meta( $cert->ID, '_jnb_cert_start_date', true );
				$end      = get_post_meta( $cert->ID, '_jnb_cert_end_date', true );
				$status   = get_post_meta( $cert->ID, '_jnb_cert_status', true );
				$qr       = get_post_meta( $cert->ID, '_jnb_cert_qr_code', true );
				$ref_val  = get_post_meta( $cert->ID, '_jnb_cert_reference', true );
			?>
			<div class="verify-stamp">
				<svg viewBox="0 0 50 50" fill="none"><circle cx="25" cy="25" r="22" stroke="<?php echo esc_attr( $profile['color'] ); ?>" stroke-width="2.5"/><path d="M14 26l8 7 14-16" stroke="<?php echo esc_attr( $profile['color'] ); ?>" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
				<div class="stamp-label"><?php esc_html_e( 'Verified', 'jnbcoffee' ); ?></div>
			</div>
			<div class="prof-badge"><span class="icon"><?php echo esc_html( $profile['icon'] ); ?></span> <?php echo esc_html( $profile['badge'] ); ?></div>
			<div class="title-area">
				<h1><?php esc_html_e( 'Certificate of Completion', 'jnbcoffee' ); ?></h1>
				<p class="sub"><em><?php esc_html_e( 'issued by', 'jnbcoffee' ); ?></em> J&B Coffee Hetauda</p>
			</div>
			<div class="verify-status <?php echo esc_attr( strtolower( $status ?: 'valid' ) ); ?>"><?php echo esc_html( $status ?: 'Valid' ); ?></div>
			<div class="v-field"><strong><?php esc_html_e( 'Full Name', 'jnbcoffee' ); ?></strong><span><?php echo esc_html( $name ); ?></span></div>
			<?php if ( $gender ) : ?>
			<div class="v-field"><strong><?php esc_html_e( 'Gender', 'jnbcoffee' ); ?></strong><span><?php echo esc_html( $gender ); ?></span></div>
			<?php endif; ?>
			<?php if ( $joined ) : ?>
			<div class="v-field"><strong><?php esc_html_e( 'Course', 'jnbcoffee' ); ?></strong><span><?php echo esc_html( $joined ); ?></span></div>
			<?php endif; ?>
			<?php if ( $duration ) : ?>
			<div class="v-field"><strong><?php esc_html_e( 'Duration', 'jnbcoffee' ); ?></strong><span><?php echo esc_html( $duration ); ?></span></div>
			<?php endif; ?>
			<?php if ( $start || $end ) : ?>
			<div class="v-field"><strong><?php esc_html_e( 'Period', 'jnbcoffee' ); ?></strong><span><?php echo esc_html( $start ?: '—' ); ?> → <?php echo esc_html( $end ?: '—' ); ?></span></div>
			<?php endif; ?>
			<div class="v-field"><strong><?php esc_html_e( 'Reference', 'jnbcoffee' ); ?></strong><span><code><?php echo esc_html( $ref_val ); ?></code></span></div>
			<?php if ( $qr ) : ?>
			<div class="v-qr-box">
				<img src="<?php echo esc_url( $qr ); ?>" alt="QR Code">
				<div class="v-qr-actions"><button class="verify-dl-btn" onclick="jnbVerifyDownloadQR('<?php echo esc_js( $name ?: 'certificate' ); ?>','<?php echo esc_js( $joined ?: 'training' ); ?>')">⬇ <?php esc_html_e( 'Download QR', 'jnbcoffee' ); ?></button></div>
			</div>
			<?php endif; ?>
			<div class="verify-visit"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Visit J&B Coffee Website', 'jnbcoffee' ); ?> <span class="arr">→</span></a></div>
			<?php elseif ( $entry ) :
				$entry_data = get_post_meta( $entry->ID, '_entry_data', true );
				$e_name     = is_array( $entry_data ) && isset( $entry_data['name'] ) ? $entry_data['name'] : get_the_title( $entry );
				$e_email    = is_array( $entry_data ) && isset( $entry_data['email'] ) ? $entry_data['email'] : '';
				$e_phone    = is_array( $entry_data ) && isset( $entry_data['phone'] ) ? $entry_data['phone'] : '';
				$e_course   = is_array( $entry_data ) && isset( $entry_data['extra']['course'] ) ? $entry_data['extra']['course'] : '';
				$e_duration = is_array( $entry_data ) && isset( $entry_data['extra']['duration'] ) ? $entry_data['extra']['duration'] : '';
				$e_message  = is_array( $entry_data ) && isset( $entry_data['message'] ) ? $entry_data['message'] : '';
				$e_form     = is_array( $entry_data ) && isset( $entry_data['form_type'] ) ? $entry_data['form_type'] : '';
			?>
			<div class="prof-badge"><span class="icon"><?php echo esc_html( $profile['icon'] ); ?></span> <?php echo esc_html( $profile['badge'] ?: 'Training Inquiry' ); ?></div>
			<div class="title-area">
				<h1><?php esc_html_e( 'Inquiry Reference', 'jnbcoffee' ); ?></h1>
				<p class="sub"><em><?php esc_html_e( 'submitted to', 'jnbcoffee' ); ?></em> J&B Coffee Hetauda</p>
			</div>
			<div class="v-field"><strong><?php esc_html_e( 'Name', 'jnbcoffee' ); ?></strong><span><?php echo esc_html( $e_name ); ?></span></div>
			<?php if ( $e_email ) : ?>
			<div class="v-field"><strong><?php esc_html_e( 'Email', 'jnbcoffee' ); ?></strong><span><?php echo esc_html( $e_email ); ?></span></div>
			<?php endif; ?>
			<?php if ( $e_phone ) : ?>
			<div class="v-field"><strong><?php esc_html_e( 'Phone', 'jnbcoffee' ); ?></strong><span><?php echo esc_html( $e_phone ); ?></span></div>
			<?php endif; ?>
			<?php if ( $e_course ) : ?>
			<div class="v-field"><strong><?php esc_html_e( 'Course', 'jnbcoffee' ); ?></strong><span><?php echo esc_html( $e_course ); ?></span></div>
			<?php endif; ?>
			<?php if ( $e_duration ) : ?>
			<div class="v-field"><strong><?php esc_html_e( 'Duration', 'jnbcoffee' ); ?></strong><span><?php echo esc_html( $e_duration ); ?></span></div>
			<?php endif; ?>
			<?php if ( $e_message ) : ?>
			<div class="v-field"><strong><?php esc_html_e( 'Message', 'jnbcoffee' ); ?></strong><span><?php echo esc_html( $e_message ); ?></span></div>
			<?php endif; ?>
			<div class="v-field"><strong><?php esc_html_e( 'Reference', 'jnbcoffee' ); ?></strong><span><code><?php echo esc_html( $ref ); ?></code></span></div>
			<div class="v-qr-box" style="margin-bottom:0;">
				<button class="verify-dl-btn" onclick="jnbVerifyDownloadQR('<?php echo esc_js( $e_name ?: 'entry' ); ?>','<?php echo esc_js( $e_course ?: 'training' ); ?>')">⬇ <?php esc_html_e( 'Download QR', 'jnbcoffee' ); ?></button>
			</div>
			<div class="verify-visit"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Visit J&B Coffee Website', 'jnbcoffee' ); ?> <span class="arr">→</span></a></div>
			<?php elseif ( $lookup_error ) : ?>
			<div class="not-found">
				<span class="nf-icon">⚠️</span>
				<h2><?php esc_html_e( 'Verification Error', 'jnbcoffee' ); ?></h2>
				<p><?php echo esc_html( $lookup_error ); ?></p>
			</div>
			<?php else : ?>
			<div class="not-found">
				<span class="nf-icon">🔍</span>
				<h2><?php esc_html_e( 'Not Found', 'jnbcoffee' ); ?></h2>
				<p><?php esc_html_e( 'No record matches this reference. Please double-check and try again.', 'jnbcoffee' ); ?></p>
			</div>
			<?php endif; ?>
			<div class="verify-lookup">
				<div class="look-label"><?php esc_html_e( 'Check another reference', 'jnbcoffee' ); ?></div>
				<form method="get">
					<?php wp_nonce_field( 'cert_lookup' ); ?>
					<input type="text" name="ref" value="<?php echo esc_attr( $ref ); ?>" placeholder="<?php esc_attr_e( 'Enter reference number…', 'jnbcoffee' ); ?>" required>
					<button type="submit"><?php esc_html_e( 'Verify', 'jnbcoffee' ); ?></button>
				</form>
			</div>
		</div>
		<div class="verify-footer">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'J&B Coffee Hetauda', 'jnbcoffee' ); ?></a> &nbsp;·&nbsp; <?php esc_html_e( 'Est. 2019', 'jnbcoffee' ); ?>
		</div>
	</div>
	<script>
	function jnbQRWithLogo(cvs){
		var ctx = cvs.getContext('2d');
		var s = cvs.width, r = s * 0.16, cx = s/2, cy = s/2;
		ctx.fillStyle = '#fff';
		ctx.beginPath(); ctx.arc(cx, cy, r, 0, 2 * Math.PI); ctx.fill();
		ctx.fillStyle = '#240202';
		ctx.font = 'bold ' + Math.round(s * 0.055) + 'px Poppins,Arial,sans-serif';
		ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
		ctx.fillText('J&B', cx, cy - Math.round(s * 0.01));
		ctx.fillStyle = '#7a3a3a';
		ctx.font = Math.round(s * 0.025) + 'px Poppins,Arial,sans-serif';
		ctx.fillText('COFFEE', cx, cy + Math.round(s * 0.045));
		return cvs;
	}
	function jnbVerifyDownloadQR(name, prof){
		var n = (name || 'certificate').replace(/[^a-zA-Z0-9\-_ ]/g,'').replace(/\s+/g,'_');
		var p = (prof || 'training').replace(/[^a-zA-Z0-9\-_ ]/g,'').replace(/\s+/g,'_');
		var ref = '<?php echo esc_js( isset( $ref_val ) ? $ref_val : ( isset( $ref ) ? $ref : '' ) ); ?>';
		if(!ref) return;
		var url = '<?php echo esc_js( home_url( '/verify/' ) ); ?>' + encodeURIComponent(ref) + '/';
		var div = document.createElement('div');
		div.style.position = 'absolute'; div.style.left = '-9999px';
		document.body.appendChild(div);
		if (typeof QRCode !== 'undefined') {
			new QRCode(div,{text:url,width:280,height:280,correctLevel:QRCode.CorrectLevel.H});
		}
		setTimeout(function(){
			var cvs = div.querySelector('canvas');
			if(cvs){ jnbQRWithLogo(cvs); var a = document.createElement('a'); a.download = n + '-' + p + '-qr.png'; a.href = cvs.toDataURL('image/png'); a.click(); }
			document.body.removeChild(div);
		},300);
	}
	</script>
</body>
</html>
<?php exit; ?>
