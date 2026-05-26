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
$cert     = null;
$entry    = null;
$lookup_error = '';
$current_verify_url = $ref ? home_url( '/verify/' . rawurlencode( $ref ) . '/' ) : home_url( '/verify/' );

$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
$rate_key = $ip ? 'jnb_verify_rate_' . wp_hash( $ip ) : '';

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
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="robots" content="noindex,nofollow">
	<meta name="description" content="<?php bloginfo( 'description' ); ?>">
	<link rel="canonical" href="<?php echo esc_url( $current_verify_url ); ?>">
	<meta property="og:title" content="<?php echo esc_attr( wp_get_document_title() ); ?>">
	<meta property="og:description" content="<?php bloginfo( 'description' ); ?>">
	<meta property="og:url" content="<?php echo esc_url( $current_verify_url ); ?>">
	<meta property="og:type" content="website">
	<meta property="og:site_name" content="<?php bloginfo( 'name' ); ?>">
	<meta name="twitter:card" content="summary">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
	<title><?php
		if ( $cert ) {
			echo esc_html( sprintf( __( 'Certificate | %s', 'jnbcoffee' ), get_post_meta( $cert->ID, '_jnb_cert_full_name', true ) ) );
		} elseif ( $entry ) {
			$entry_data = get_post_meta( $entry->ID, '_entry_data', true );
			$entry_name = is_array( $entry_data ) && isset( $entry_data['name'] ) ? $entry_data['name'] : '';
			echo esc_html( sprintf( __( 'Inquiry Reference | %s', 'jnbcoffee' ), $entry_name ?: get_the_title( $entry ) ) );
		} else {
			echo esc_html( jnbcoffee_design_setting( 'cert_page_title', 'Certificate Verification' ) ) . ' — ' . esc_html__( 'Not Found', 'jnbcoffee' );
		}
	?> | <?php bloginfo( 'name' ); ?></title>
	<style>
		*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
		html{-webkit-font-smoothing:antialiased;}
		body{font-family:Inter,Poppins,Arial,sans-serif;background:linear-gradient(160deg,#f4efe9 0%,#e8dfd9 50%,#f0e9e3 100%);color:#1a1412;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;}
		.verify-wrap{width:100%;max-width:560px;display:flex;flex-direction:column;gap:24px;}
		.verify-brand{text-align:center;display:flex;flex-direction:column;align-items:center;gap:4px;}
		.verify-brand .brand-icon{font-size:2.8rem;line-height:1;display:block;}
		.verify-brand .brand-name{font-family:"Playfair Display",Georgia,serif;font-size:1.75rem;font-weight:700;color:#240202;letter-spacing:-.01em;line-height:1.15;}
		.verify-brand .brand-tag{font-size:.68rem;color:#7a3a3a;text-transform:uppercase;letter-spacing:.18em;font-weight:600;opacity:.85;}
		.verify-card{background:#fff;border-radius:22px;padding:24px 32px 28px;box-shadow:0 8px 24px rgba(36,2,2,.04);position:relative;overflow:hidden;border:1px solid rgba(236,228,221,.7);display:flex;flex-direction:column;min-height:560px;width:100%;}
		@media(min-width:600px){.verify-card{min-height:580px;}}
		.verify-card .accent-bar{position:absolute;top:0;left:0;right:0;height:5px;background:<?php echo esc_attr( $profile['color'] ); ?>;}
		.verify-card-inner{display:flex;flex-direction:column;flex:1;overflow:hidden;}
		.verify-card-inner .v-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;min-height:44px;gap:8px;flex-shrink:0;}
		.verify-card-inner .prof-badge{display:inline-flex;align-items:center;gap:7px;background:<?php echo esc_attr( $profile['color'] ); ?>;color:#fff;padding:5px 15px 5px 11px;border-radius:999px;font-size:.7rem;font-weight:700;letter-spacing:.02em;white-space:nowrap;overflow:hidden;max-width:60%;flex-shrink:0;}
		.verify-card-inner .prof-badge .v-pi{font-size:.95rem;flex-shrink:0;}
		.verify-card-inner .prof-badge .v-pb{overflow:hidden;text-overflow:ellipsis;}
		.verify-card-inner .v-title-area{text-align:center;margin-bottom:16px;flex-shrink:0;}
		.verify-card-inner .v-title-area h1{font-family:"Playfair Display",Georgia,serif;font-size:1.35rem;font-weight:700;color:#240202;line-height:1.2;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
		.verify-card-inner .v-title-area .v-sub{color:#7a3a3a;font-size:.75rem;font-weight:500;letter-spacing:.05em;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
		.verify-card-inner .v-title-area .v-sub em{font-style:normal;color:#6b5550;font-weight:400;}
		.verify-card-inner .v-body{flex:1;overflow-y:auto;scrollbar-width:thin;scrollbar-color:#e0d6d0 transparent;}
		.verify-card-inner .v-body::-webkit-scrollbar{width:4px;}
		.verify-card-inner .v-body::-webkit-scrollbar-thumb{background:#e0d6d0;border-radius:4px;}
		.v-field-group{margin-top:6px;}
		.v-field{display:flex;align-items:center;padding:9px 0;border-bottom:1px solid #f0e8e4;min-height:40px;gap:8px;}
		.v-field:last-of-type{border-bottom:0;}
		.v-field strong{width:110px;flex-shrink:0;font-size:.68rem;text-transform:uppercase;letter-spacing:.09em;color:#7a3a3a;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
		.v-field .v-val{flex:1;font-size:.88rem;color:#1a1412;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-weight:500;}
		.v-field .v-val code{font-size:.8rem;background:#f4eeea;padding:2px 8px;border-radius:6px;color:#3d2b26;font-weight:500;}
		.verify-status{display:inline-flex;align-items:center;gap:6px;padding:5px 16px;border-radius:999px;font-weight:700;font-size:.7rem;letter-spacing:.05em;flex-shrink:0;white-space:nowrap;overflow:hidden;}
		.verify-status.valid{background:#e8f5ee;color:#1a7d42;}
		.verify-status.expired{background:#fff3e8;color:#a85700;}
		.verify-status.revoked{background:#fdeaea;color:#a12727;}
		.verify-status::before{content:'';width:6px;height:6px;border-radius:50%;background:currentColor;flex-shrink:0;}
		.verify-stamp{display:flex;flex-direction:column;align-items:center;gap:2px;flex-shrink:0;}
		.verify-stamp svg{width:36px;height:36px;display:block;}
		.verify-stamp .stamp-label{font-size:.5rem;text-transform:uppercase;letter-spacing:.16em;color:#7a3a3a;font-weight:700;}
		.v-qr-section{display:flex;align-items:center;justify-content:center;gap:16px;margin-top:auto;padding-top:16px;border-top:1px solid #f0e8e4;flex-shrink:0;min-height:70px;}
		.v-qr-section .v-qr-img{width:64px;height:64px;border-radius:10px;object-fit:cover;flex-shrink:0;box-shadow:0 2px 8px rgba(0,0,0,.04);}
		.v-qr-section .v-qr-btn{background:transparent;border:1.5px solid #240202;color:#240202;border-radius:999px;padding:7px 18px;font-size:.72rem;font-weight:600;cursor:pointer;font-family:inherit;transition:all .2s;white-space:nowrap;}
		.v-qr-section .v-qr-btn:hover{background:#240202;color:#fff;}
		.verify-visit{margin-top:12px;flex-shrink:0;}
		.verify-visit a{display:flex;align-items:center;justify-content:center;gap:8px;background:linear-gradient(135deg,#240202,#3d1515);color:#fff;padding:11px 24px;border-radius:999px;font-weight:600;font-size:.82rem;text-decoration:none;transition:transform .25s ease,box-shadow .25s ease;box-shadow:0 3px 12px rgba(36,2,2,.15);}
		.verify-visit a:hover{transform:translateY(-2px);box-shadow:0 14px 32px rgba(36,2,2,.2);}
		.verify-visit a .v-arr{font-size:1.05rem;transition:transform .2s;}
		.verify-visit a:hover .v-arr{transform:translateX(3px);}
		.verify-lookup{margin-top:auto;padding-top:16px;border-top:1px solid #f0e8e4;flex-shrink:0;}
		.verify-lookup .look-label{font-size:.68rem;text-transform:uppercase;letter-spacing:.12em;color:#7a3a3a;font-weight:700;margin-bottom:10px;text-align:center;}
		.verify-lookup form{display:flex;gap:8px;}
		.verify-lookup input[type="text"]{flex:1;border:1.5px solid #e4dad5;border-radius:12px;padding:11px 16px;font:inherit;font-size:.85rem;background:#fcfaf9;color:#1a1412;outline:0;transition:border-color .2s,background .2s;}
		.verify-lookup input[type="text"]:focus{border-color:#7a3a3a;background:#fff;}
		.verify-lookup button{border:0;border-radius:12px;background:#240202;color:#fff;padding:11px 24px;font-weight:600;cursor:pointer;white-space:nowrap;font-size:.85rem;transition:background .2s ease,transform .2s ease;box-shadow:0 4px 12px rgba(36,2,2,.15);}
		.verify-lookup button:hover{background:#7a3a3a;transform:translateY(-1px);box-shadow:0 6px 16px rgba(36,2,2,.2);}
		.verify-footer{text-align:center;font-size:.72rem;color:#999;line-height:1.6;}
		.verify-footer a{color:#7a3a3a;text-decoration:none;font-weight:600;}
		.verify-footer a:hover{text-decoration:underline;}
		.not-found{display:flex;flex-direction:column;align-items:center;justify-content:center;flex:1;text-align:center;padding:20px 0;min-height:200px;}
		.not-found .nf-icon{font-size:2.8rem;margin-bottom:10px;display:block;line-height:1;}
		.not-found h2{font-family:"Playfair Display",Georgia,serif;color:#240202;margin-bottom:6px;font-size:1.5rem;font-weight:700;}
		.not-found p{color:#7a3a3a;font-size:.85rem;max-width:320px;line-height:1.5;}
		.v-empty-state{display:flex;flex-direction:column;align-items:center;justify-content:center;flex:1;text-align:center;padding:20px 0;min-height:200px;}
		.v-empty-state .v-es-icon{font-size:2.4rem;margin-bottom:10px;display:block;line-height:1;}
		.v-empty-state h2{font-family:"Playfair Display",Georgia,serif;color:#240202;font-size:1.2rem;font-weight:700;margin-bottom:4px;}
		.v-empty-state p{color:#7a3a3a;font-size:.82rem;line-height:1.5;}
		.dl-btn-icon{display:inline-flex;align-items:center;gap:5px;}
		@media(max-width:480px){
			.verify-card{padding:18px 20px 22px;min-height:520px;border-radius:22px;}
			.verify-wrap{gap:18px;}
			.verify-card-inner .v-head{flex-wrap:wrap;min-height:auto;gap:6px;}
			.verify-card-inner .prof-badge{max-width:100%;font-size:.65rem;}
			.v-field strong{width:85px;font-size:.64rem;}
			.v-field .v-val{font-size:.82rem;}
			.verify-card-inner .v-title-area h1{font-size:1.15rem;}
			.verify-lookup form{flex-direction:column;}
			.verify-brand .brand-icon{font-size:2.2rem;}
			.verify-brand .brand-name{font-size:1.4rem;}
			.v-qr-section{gap:10px;flex-wrap:wrap;}
			.v-qr-section .v-qr-img{width:52px;height:52px;}
			.not-found .nf-icon{font-size:2.2rem;}
			.not-found h2{font-size:1.2rem;}
		}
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
			<div class="verify-card-inner">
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
				<div class="v-head">
					<div class="verify-stamp">
						<svg viewBox="0 0 50 50" fill="none"><circle cx="25" cy="25" r="22" stroke="<?php echo esc_attr( $profile['color'] ); ?>" stroke-width="2.5"/><path d="M14 26l8 7 14-16" stroke="<?php echo esc_attr( $profile['color'] ); ?>" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
						<div class="stamp-label"><?php esc_html_e( 'Verified', 'jnbcoffee' ); ?></div>
					</div>
					<div class="verify-status <?php echo esc_attr( strtolower( $status ?: 'valid' ) ); ?>"><?php echo esc_html( $status ?: 'Valid' ); ?></div>
				</div>
				<div class="prof-badge"><span class="v-pi"><?php echo esc_html( $profile['icon'] ); ?></span><span class="v-pb"><?php echo esc_html( $profile['badge'] ); ?></span></div>
				<div class="v-title-area">
					<h1><?php esc_html_e( 'Certificate of Completion', 'jnbcoffee' ); ?></h1>
					<p class="v-sub"><em><?php esc_html_e( 'issued by', 'jnbcoffee' ); ?></em> J&B Coffee Hetauda</p>
				</div>
				<div class="v-body">
					<div class="v-field-group">
						<div class="v-field"><strong><?php esc_html_e( 'Full Name', 'jnbcoffee' ); ?></strong><span class="v-val"><?php echo esc_html( $name ); ?></span></div>
						<?php if ( $gender ) : ?>
						<div class="v-field"><strong><?php esc_html_e( 'Gender', 'jnbcoffee' ); ?></strong><span class="v-val"><?php echo esc_html( $gender ); ?></span></div>
						<?php endif; ?>
						<?php if ( $joined ) : ?>
						<div class="v-field"><strong><?php esc_html_e( 'Course', 'jnbcoffee' ); ?></strong><span class="v-val"><?php echo esc_html( $joined ); ?></span></div>
						<?php endif; ?>
						<?php if ( $duration ) : ?>
						<div class="v-field"><strong><?php esc_html_e( 'Duration', 'jnbcoffee' ); ?></strong><span class="v-val"><?php echo esc_html( $duration ); ?></span></div>
						<?php endif; ?>
						<?php if ( $start || $end ) : ?>
						<div class="v-field"><strong><?php esc_html_e( 'Period', 'jnbcoffee' ); ?></strong><span class="v-val"><?php echo esc_html( $start ?: '—' ); ?> → <?php echo esc_html( $end ?: '—' ); ?></span></div>
						<?php endif; ?>
						<div class="v-field"><strong><?php esc_html_e( 'Reference', 'jnbcoffee' ); ?></strong><span class="v-val"><code><?php echo esc_html( $ref_val ); ?></code></span></div>
					</div>
				</div>
				<?php if ( $qr ) : ?>
				<div class="v-qr-section">
					<img class="v-qr-img" src="<?php echo esc_url( $qr ); ?>" alt="QR Code">
					<button class="v-qr-btn dl-btn-icon" onclick="jnbVerifyDownloadQR('<?php echo esc_js( $name ?: 'certificate' ); ?>','<?php echo esc_js( $joined ?: 'training' ); ?>')">⬇ <?php esc_html_e( 'Download QR', 'jnbcoffee' ); ?></button>
				</div>
				<?php endif; ?>
				<div class="verify-visit"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Visit J&B Coffee Website', 'jnbcoffee' ); ?> <span class="v-arr">→</span></a></div>
				<?php elseif ( $entry ) :
					$entry_data = get_post_meta( $entry->ID, '_entry_data', true );
					$e_name     = is_array( $entry_data ) && isset( $entry_data['name'] ) ? $entry_data['name'] : get_the_title( $entry );
					$e_email    = is_array( $entry_data ) && isset( $entry_data['email'] ) ? $entry_data['email'] : '';
					$e_phone    = is_array( $entry_data ) && isset( $entry_data['phone'] ) ? $entry_data['phone'] : '';
					$e_course   = is_array( $entry_data ) && isset( $entry_data['extra']['course'] ) ? $entry_data['extra']['course'] : '';
					$e_duration = is_array( $entry_data ) && isset( $entry_data['extra']['duration'] ) ? $entry_data['extra']['duration'] : '';
					$e_message  = is_array( $entry_data ) && isset( $entry_data['message'] ) ? $entry_data['message'] : '';
				?>
				<div class="v-head" style="justify-content:flex-end;">
					<div class="verify-status valid"><?php esc_html_e( 'Record Found', 'jnbcoffee' ); ?></div>
				</div>
				<div class="prof-badge"><span class="v-pi"><?php echo esc_html( $profile['icon'] ); ?></span><span class="v-pb"><?php echo esc_html( $profile['badge'] ?: 'Training Inquiry' ); ?></span></div>
				<div class="v-title-area">
					<h1><?php esc_html_e( 'Inquiry Reference', 'jnbcoffee' ); ?></h1>
					<p class="v-sub"><em><?php esc_html_e( 'submitted to', 'jnbcoffee' ); ?></em> J&B Coffee Hetauda</p>
				</div>
				<div class="v-body">
					<div class="v-field-group">
						<div class="v-field"><strong><?php esc_html_e( 'Name', 'jnbcoffee' ); ?></strong><span class="v-val"><?php echo esc_html( $e_name ); ?></span></div>
						<?php if ( $e_email ) : ?>
						<div class="v-field"><strong><?php esc_html_e( 'Email', 'jnbcoffee' ); ?></strong><span class="v-val"><?php echo esc_html( $e_email ); ?></span></div>
						<?php endif; ?>
						<?php if ( $e_phone ) : ?>
						<div class="v-field"><strong><?php esc_html_e( 'Phone', 'jnbcoffee' ); ?></strong><span class="v-val"><?php echo esc_html( $e_phone ); ?></span></div>
						<?php endif; ?>
						<?php if ( $e_course ) : ?>
						<div class="v-field"><strong><?php esc_html_e( 'Course', 'jnbcoffee' ); ?></strong><span class="v-val"><?php echo esc_html( $e_course ); ?></span></div>
						<?php endif; ?>
						<?php if ( $e_duration ) : ?>
						<div class="v-field"><strong><?php esc_html_e( 'Duration', 'jnbcoffee' ); ?></strong><span class="v-val"><?php echo esc_html( $e_duration ); ?></span></div>
						<?php endif; ?>
						<?php if ( $e_message ) : ?>
						<div class="v-field"><strong><?php esc_html_e( 'Message', 'jnbcoffee' ); ?></strong><span class="v-val"><?php echo esc_html( $e_message ); ?></span></div>
						<?php endif; ?>
						<div class="v-field"><strong><?php esc_html_e( 'Reference', 'jnbcoffee' ); ?></strong><span class="v-val"><code><?php echo esc_html( $ref ); ?></code></span></div>
					</div>
				</div>
				<div class="v-qr-section" style="justify-content:center;">
					<button class="v-qr-btn dl-btn-icon" onclick="jnbVerifyDownloadQR('<?php echo esc_js( $e_name ?: 'entry' ); ?>','<?php echo esc_js( $e_course ?: 'training' ); ?>')">⬇ <?php esc_html_e( 'Download QR', 'jnbcoffee' ); ?></button>
				</div>
				<div class="verify-visit"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Visit J&B Coffee Website', 'jnbcoffee' ); ?> <span class="v-arr">→</span></a></div>
				<?php elseif ( $lookup_error ) : ?>
				<div class="not-found">
					<span class="nf-icon">⚠️</span>
					<h2><?php esc_html_e( 'Verification Error', 'jnbcoffee' ); ?></h2>
					<p><?php echo esc_html( $lookup_error ); ?></p>
				</div>
				<div class="verify-visit"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Visit J&B Coffee Website', 'jnbcoffee' ); ?> <span class="v-arr">→</span></a></div>
				<?php elseif ( $ref ) : ?>
				<div class="not-found">
					<span class="nf-icon">🔍</span>
					<h2><?php esc_html_e( 'Not Found', 'jnbcoffee' ); ?></h2>
					<p><?php echo esc_html( jnbcoffee_design_setting( 'cert_not_found', 'No certificate found with this reference code.' ) ); ?></p>
				</div>
				<div class="verify-visit"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Visit J&B Coffee Website', 'jnbcoffee' ); ?> <span class="v-arr">→</span></a></div>
				<?php else : ?>
				<div class="v-empty-state">
					<span class="v-es-icon">🔐</span>
					<h2><?php echo esc_html( jnbcoffee_design_setting( 'cert_empty_heading', 'Enter Reference' ) ); ?></h2>
					<p><?php echo esc_html( jnbcoffee_design_setting( 'cert_empty_text', 'Type your certificate reference number above to verify its authenticity.' ) ); ?></p>
				</div>
				<?php endif; ?>
			</div>
			<div class="verify-lookup">
				<div class="look-label"><?php esc_html_e( 'Check another reference', 'jnbcoffee' ); ?></div>
				<form method="get">
					<?php wp_nonce_field( 'cert_lookup' ); ?>
					<input type="text" name="ref" value="<?php echo esc_attr( $ref ); ?>" placeholder="<?php echo esc_attr( jnbcoffee_design_setting( 'cert_search_placeholder', 'Enter your certificate reference code' ) ); ?>" required>
					<button type="submit"><?php echo esc_html( jnbcoffee_design_setting( 'cert_search_btn', 'Verify' ) ); ?></button>
				</form>
			</div>
		</div>
		<div class="verify-footer">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'J&B Coffee Hetauda', 'jnbcoffee' ); ?></a> &nbsp;·&nbsp; <?php esc_html_e( 'Est. 2019', 'jnbcoffee' ); ?>
		</div>
	</div>
	<script>
	var jnbFaviconUrl = '<?php echo esc_js( jnbcoffee_setting( 'favicon' ) ?: '' ); ?>';
	var jnbFaviconImg = null;
	if (jnbFaviconUrl) { jnbFaviconImg = new Image(); jnbFaviconImg.crossOrigin = 'anonymous'; jnbFaviconImg.src = jnbFaviconUrl; }
	function jnbQRWithLogo(cvs){
		var ctx = cvs.getContext('2d');
		var s = cvs.width, r = s * 0.16, cx = s/2, cy = s/2;
		ctx.fillStyle = '#fff';
		ctx.beginPath(); ctx.arc(cx, cy, r, 0, 2 * Math.PI); ctx.fill();
		if (jnbFaviconImg && jnbFaviconImg.complete && jnbFaviconImg.naturalWidth > 0) {
			ctx.save();
			ctx.beginPath(); ctx.arc(cx, cy, r, 0, 2 * Math.PI); ctx.clip();
			var imgSize = r * 1.6;
			ctx.drawImage(jnbFaviconImg, cx - imgSize/2, cy - imgSize/2, imgSize, imgSize);
			ctx.restore();
		} else {
			ctx.fillStyle = '#240202';
			ctx.font = 'bold ' + Math.round(s * 0.055) + 'px Inter,Poppins,Arial,sans-serif';
			ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
			ctx.fillText('J&B', cx, cy - Math.round(s * 0.01));
			ctx.fillStyle = '#7a3a3a';
			ctx.font = Math.round(s * 0.025) + 'px Inter,Poppins,Arial,sans-serif';
			ctx.fillText('COFFEE', cx, cy + Math.round(s * 0.045));
		}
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
