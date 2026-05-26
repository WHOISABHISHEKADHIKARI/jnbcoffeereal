<?php
/**
 * Enhanced Certificate System
 * Auto QR generation, preview, and improved UX
 *
 * @package jnbcoffee
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---- Enhanced Certificate Save with Auto QR ---- */
add_action( 'wp_ajax_jnb_cert_save_enhanced', 'jnbcoffee_cert_save_enhanced' );
function jnbcoffee_cert_save_enhanced() {
	if ( ! current_user_can( 'manage_options' ) ) wp_die( -1 );
	if ( ! wp_verify_nonce( $_POST['_jnb_cert_nonce'] ?? '', 'jnb_cert_save' ) ) wp_die( -1 );
	
	$id       = intval( $_POST['cert_id'] ?? 0 );
	$is_new   = ! $id;
	$name     = sanitize_text_field( $_POST['full_name'] ?? '' );
	if ( ! $name ) wp_send_json_error( 'Name required' );
	
	$ref      = sanitize_text_field( $_POST['reference'] ?? '' );
	if ( ! $ref ) $ref = 'JNB-' . strtoupper( wp_generate_password( 8, false, false ) );
	
	if ( $id ) {
		$post = get_post( $id );
		if ( ! $post || 'certificate' !== $post->post_type ) wp_send_json_error( 'Invalid' );
	} else {
		$existing_ref = get_posts( array( 
			'post_type' => 'certificate', 
			'meta_key' => '_jnb_cert_reference', 
			'meta_value' => $ref, 
			'posts_per_page' => 1, 
			'fields' => 'ids', 
			'suppress_filters' => true 
		) );
		if ( ! empty( $existing_ref ) ) {
			$id     = $existing_ref[0];
			$is_new = false;
		} else {
			$id = wp_insert_post( array( 'post_type' => 'certificate', 'post_title' => $name, 'post_status' => 'publish' ) );
			if ( is_wp_error( $id ) ) wp_send_json_error( 'Create failed' );
		}
	}
	
	$fields = array( 'gender', 'joined_as', 'duration', 'start_date', 'end_date', 'status' );
	foreach ( $fields as $k ) {
		$v = sanitize_text_field( $_POST[ $k ] ?? '' );
		update_post_meta( $id, '_jnb_cert_' . $k, $v );
	}
	
	if ( $is_new ) {
		update_post_meta( $id, '_jnb_cert_full_name', $name );
		update_post_meta( $id, '_jnb_cert_reference', $ref );
		wp_update_post( array( 'ID' => $id, 'post_title' => $name ) );
	}
	
	// Auto-generate QR code URL based on verification link
	$verify_link = home_url( '/verify/' . rawurlencode( get_post_meta( $id, '_jnb_cert_reference', true ) ) . '/' );
	update_post_meta( $id, '_jnb_cert_verify_link', $verify_link );
	update_post_meta( $id, '_jnb_cert_qr_code', $verify_link );
	
	$visible = isset( $_POST['visible'] ) ? 1 : 0;
	update_post_meta( $id, '_jnb_cert_visible', $visible );
	
	wp_send_json_success( array( 
		'id' => $id, 
		'ref' => get_post_meta( $id, '_jnb_cert_reference', true ), 
		'verify_link' => $verify_link 
	) );
}

/* ---- AJAX: Regenerate QR Code ---- */
add_action( 'wp_ajax_jnb_cert_regenerate_qr', 'jnbcoffee_cert_regenerate_qr' );
function jnbcoffee_cert_regenerate_qr() {
	if ( ! current_user_can( 'manage_options' ) ) wp_die( -1 );
	if ( ! wp_verify_nonce( $_POST['_jnb_cert_nonce'] ?? '', 'jnb_cert_save' ) ) wp_die( -1 );
	
	$id = intval( $_POST['cert_id'] ?? 0 );
	if ( $id ) {
		$post = get_post( $id );
		if ( $post && 'certificate' === $post->post_type ) {
			$ref = get_post_meta( $id, '_jnb_cert_reference', true );
			$verify_link = home_url( '/verify/' . rawurlencode( $ref ) . '/' );
			update_post_meta( $id, '_jnb_cert_verify_link', $verify_link );
			update_post_meta( $id, '_jnb_cert_qr_code', $verify_link );
			wp_send_json_success( array( 'verify_link' => $verify_link ) );
		}
	}
	wp_send_json_error();
}

/* ---- AJAX: Copy Verification URL ---- */
add_action( 'wp_ajax_jnb_cert_copy_url', 'jnbcoffee_cert_copy_url' );
function jnbcoffee_cert_copy_url() {
	if ( ! current_user_can( 'manage_options' ) ) wp_die( -1 );
	if ( ! wp_verify_nonce( $_POST['_jnb_cert_nonce'] ?? '', 'jnb_cert_save' ) ) wp_die( -1 );
	
	$id = intval( $_POST['cert_id'] ?? 0 );
	if ( $id ) {
		$ref = get_post_meta( $id, '_jnb_cert_reference', true );
		$verify_link = home_url( '/verify/' . rawurlencode( $ref ) . '/' );
		wp_send_json_success( array( 'url' => $verify_link ) );
	}
	wp_send_json_error();
}

/* ---- Enhanced Certificate Dashboard UI ---- */
add_action( 'admin_enqueue_scripts', 'jnbcoffee_enhanced_cert_admin_scripts' );
function jnbcoffee_enhanced_cert_admin_scripts( $hook ) {
	$screen = get_current_screen();
	if ( $screen && false !== strpos( $screen->base, 'jnbcoffee-certs' ) ) {
		wp_enqueue_script( 'qrcodejs', 'https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js', array(), null, true );
	}
}

/* ---- Enhanced Certificate Modal HTML ---- */
function jnbcoffee_enhanced_cert_modal() {
	?>
	<div id="jnb-cert-modal-enhanced" style="display:none;position:fixed;inset:0;z-index:100000;background:rgba(0,0,0,.5);align-items:center;justify-content:center;">
		<div style="background:#fff;border-radius:12px;max-width:700px;width:94%;max-height:90vh;overflow-y:auto;padding:28px;box-shadow:0 20px 60px rgba(0,0,0,.3);position:relative;">
			<button type="button" style="position:absolute;top:12px;right:16px;font-size:24px;border:0;background:0;cursor:pointer;color:#999;line-height:1;" onclick="jnbCertCloseFormEnhanced()">&times;</button>
			<h2 id="jnb-cert-modal-title-enhanced" style="margin-top:0;"><?php esc_html_e( 'Add Certificate', 'jnbcoffee' ); ?></h2>
			
			<!-- Live Certificate Preview -->
			<div id="jnb-cert-live-preview" style="background:linear-gradient(135deg,#7a3a3a,#5e2525);border-radius:8px;padding:20px;margin-bottom:24px;color:#fff;display:none;">
				<div style="text-align:center;">
					<h3 style="margin:0 0 8px;font-size:18px;"><?php esc_html_e( 'Certificate Preview', 'jnbcoffee' ); ?></h3>
					<div style="background:#fff;border-radius:6px;padding:16px;color:#333;">
						<p style="margin:0 0 4px;font-size:12px;color:#888;"><?php esc_html_e( 'CERTIFICATE OF COMPLETION', 'jnbcoffee' ); ?></p>
						<h4 id="preview-name" style="margin:0 0 8px;font-size:20px;font-weight:700;color:#7a3a3a;">—</h4>
						<p id="preview-course" style="margin:0 0 4px;font-size:14px;">—</p>
						<p id="preview-duration" style="margin:0 0 8px;font-size:12px;color:#666;">—</p>
						<div id="preview-qr" style="display:flex;justify-content:center;margin-top:12px;"></div>
					</div>
				</div>
			</div>
			
			<form id="jnb-cert-form-enhanced">
				<input type="hidden" name="cert_id" id="jnb-cert-id-enhanced" value="0">
				<input type="hidden" name="_jnb_cert_nonce" value="<?php echo esc_attr( wp_create_nonce( 'jnb_cert_save' ) ); ?>">
				
				<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
					<div>
						<label style="display:block;margin-bottom:4px;font-weight:600;font-size:13px;"><?php esc_html_e( 'Full Name', 'jnbcoffee' ); ?></label>
						<input type="text" name="full_name" id="f-name-enhanced" style="width:100%;padding:10px;border:1.5px solid #d0d0d0;border-radius:6px;font-size:14px;" required>
						<p id="f-name-note-enhanced" class="description" style="display:none;font-size:11px;color:#888;margin-top:4px;"><?php esc_html_e( 'Name cannot be changed after creation.', 'jnbcoffee' ); ?></p>
					</div>
					<div>
						<label style="display:block;margin-bottom:4px;font-weight:600;font-size:13px;"><?php esc_html_e( 'Gender', 'jnbcoffee' ); ?></label>
						<select name="gender" id="f-gender-enhanced" style="width:100%;padding:10px;border:1.5px solid #d0d0d0;border-radius:6px;font-size:14px;">
							<option value="">—</option>
							<option value="Male"><?php esc_html_e( 'Male', 'jnbcoffee' ); ?></option>
							<option value="Female"><?php esc_html_e( 'Female', 'jnbcoffee' ); ?></option>
							<option value="Other"><?php esc_html_e( 'Other', 'jnbcoffee' ); ?></option>
						</select>
					</div>
				</div>
				
				<div style="margin-bottom:16px;">
					<label style="display:block;margin-bottom:4px;font-weight:600;font-size:13px;"><?php esc_html_e( 'Joined As', 'jnbcoffee' ); ?></label>
					<select name="joined_as" id="f-joined-enhanced" style="width:100%;padding:10px;border:1.5px solid #d0d0d0;border-radius:6px;font-size:14px;">
						<option value="">—</option>
						<option value="Barista Training">Barista Training</option>
						<option value="Bakery Training">Bakery Training</option>
						<option value="Cooking Training">Cooking Training</option>
						<option value="Soft Skills Training">Soft Skills Training</option>
						<option value="Tandoor Training">Tandoor Training</option>
						<option value="Waiter / Waitress Training">Waiter / Waitress Training</option>
						<option value="Bartending Training">Bartending Training</option>
						<option value="Pizza Maker Training">Pizza Maker Training</option>
						<option value="Sushi Training">Sushi Training</option>
					</select>
				</div>
				
				<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
					<div>
						<label style="display:block;margin-bottom:4px;font-weight:600;font-size:13px;"><?php esc_html_e( 'Duration', 'jnbcoffee' ); ?></label>
						<input type="text" name="duration" id="f-duration-enhanced" style="width:100%;padding:10px;border:1.5px solid #d0d0d0;border-radius:6px;font-size:14px;" placeholder="e.g. 2 Months">
					</div>
					<div>
						<label style="display:block;margin-bottom:4px;font-weight:600;font-size:13px;"><?php esc_html_e( 'Status', 'jnbcoffee' ); ?></label>
						<select name="status" id="f-status-enhanced" style="width:100%;padding:10px;border:1.5px solid #d0d0d0;border-radius:6px;font-size:14px;">
							<option value="">—</option>
							<option value="Valid"><?php esc_html_e( 'Valid', 'jnbcoffee' ); ?></option>
							<option value="Expired"><?php esc_html_e( 'Expired', 'jnbcoffee' ); ?></option>
							<option value="Revoked"><?php esc_html_e( 'Revoked', 'jnbcoffee' ); ?></option>
						</select>
					</div>
				</div>
				
				<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
					<div>
						<label style="display:block;margin-bottom:4px;font-weight:600;font-size:13px;"><?php esc_html_e( 'Start Date', 'jnbcoffee' ); ?></label>
						<input type="date" name="start_date" id="f-start-enhanced" style="width:100%;padding:10px;border:1.5px solid #d0d0d0;border-radius:6px;font-size:14px;">
					</div>
					<div>
						<label style="display:block;margin-bottom:4px;font-weight:600;font-size:13px;"><?php esc_html_e( 'End Date', 'jnbcoffee' ); ?></label>
						<input type="date" name="end_date" id="f-end-enhanced" style="width:100%;padding:10px;border:1.5px solid #d0d0d0;border-radius:6px;font-size:14px;">
					</div>
				</div>
				
				<div style="margin-bottom:16px;">
					<label style="display:block;margin-bottom:4px;font-weight:600;font-size:13px;"><?php esc_html_e( 'Reference', 'jnbcoffee' ); ?></label>
					<div style="display:flex;gap:8px;">
						<input type="text" name="reference" id="f-ref-enhanced" style="flex:1;padding:10px;border:1.5px solid #d0d0d0;border-radius:6px;font-size:14px;" placeholder="<?php esc_attr_e( 'Auto-generate if empty', 'jnbcoffee' ); ?>">
						<button type="button" id="btn-copy-ref" style="padding:10px 16px;border:1.5px solid #d0d0d0;border-radius:6px;background:#f5f5f5;cursor:pointer;font-size:13px;" onclick="jnbCertCopyRef()"><?php esc_html_e( 'Copy', 'jnbcoffee' ); ?></button>
					</div>
					<p id="f-ref-note-enhanced" class="description" style="display:none;font-size:11px;color:#888;margin-top:4px;"><?php esc_html_e( 'Reference cannot be changed after creation.', 'jnbcoffee' ); ?></p>
					<p class="description" style="font-size:11px;color:#666;margin-top:4px;"><?php esc_html_e( 'Leave empty to auto-generate unique reference.', 'jnbcoffee' ); ?></p>
				</div>
				
				<div style="margin-bottom:20px;">
					<label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
						<input type="checkbox" name="visible" id="f-visible-enhanced" value="1" checked style="width:18px;height:18px;">
						<span style="font-size:13px;"><?php esc_html_e( 'Show on certificate lookup page', 'jnbcoffee' ); ?></span>
					</label>
				</div>
				
				<div style="display:flex;gap:12px;padding-top:16px;border-top:1px solid #eee;">
					<button type="submit" class="button button-primary" style="padding:10px 24px;font-size:14px;"><?php esc_html_e( 'Save Certificate', 'jnbcoffee' ); ?></button>
					<button type="button" class="button" onclick="jnbCertCloseFormEnhanced()" style="padding:10px 24px;font-size:14px;"><?php esc_html_e( 'Cancel', 'jnbcoffee' ); ?></button>
				</div>
			</form>
		</div>
	</div>
	
	<!-- QR Preview Modal -->
	<div id="jnb-qr-preview-modal" style="display:none;position:fixed;inset:0;z-index:100001;background:rgba(0,0,0,.5);align-items:center;justify-content:center;">
		<div style="background:#fff;border-radius:12px;max-width:400px;width:94%;padding:28px;box-shadow:0 20px 60px rgba(0,0,0,.3);position:relative;text-align:center;">
			<button type="button" style="position:absolute;top:12px;right:16px;font-size:24px;border:0;background:0;cursor:pointer;color:#999;line-height:1;" onclick="jnbQRClosePreview()">&times;</button>
			<h3 style="margin-top:0;margin-bottom:16px;"><?php esc_html_e( 'QR Code Preview', 'jnbcoffee' ); ?></h3>
			<div id="jnb-qr-preview-container" style="display:flex;justify-content:center;margin-bottom:16px;"></div>
			<p id="jnb-qr-preview-url" style="font-size:12px;color:#666;word-break:break-all;margin-bottom:16px;"></p>
			<div style="display:flex;gap:8px;justify-content:center;flex-wrap:wrap;">
				<button type="button" class="button button-primary" onclick="jnbQRDownloadPreview()"><?php esc_html_e( 'Download', 'jnbcoffee' ); ?></button>
				<button type="button" class="button" onclick="jnbQRCopyURL()"><?php esc_html_e( 'Copy URL', 'jnbcoffee' ); ?></button>
				<button type="button" class="button" onclick="jnbQROpenVerify()"><?php esc_html_e( 'Open Verify Page', 'jnbcoffee' ); ?></button>
			</div>
		</div>
	</div>
	
	<script>
	var jnbCertNonceEnhanced = '<?php echo esc_js( wp_create_nonce( 'jnb_cert_save' ) ); ?>';
	var jnbFaviconUrl = '<?php echo esc_js( function_exists( 'jnbcoffee_qr_logo_url' ) ? jnbcoffee_qr_logo_url() : ( jnbcoffee_setting( 'favicon' ) ?: jnbcoffee_asset( 'logo.png' ) ) ); ?>';
	var jnbFaviconImg = null;
	if (jnbFaviconUrl) { jnbFaviconImg = new Image(); jnbFaviconImg.crossOrigin = 'anonymous'; jnbFaviconImg.src = jnbFaviconUrl; }
	var currentQRUrl = '';
	
	function jnbCertOpenFormEnhanced(id){
		document.getElementById('jnb-cert-id-enhanced').value = id || 0;
		document.getElementById('jnb-cert-modal-title-enhanced').textContent = id ? 'Edit Certificate' : 'Add Certificate';
		['f-name-enhanced','f-gender-enhanced','f-joined-enhanced','f-duration-enhanced','f-start-enhanced','f-end-enhanced','f-ref-enhanced','f-status-enhanced'].forEach(function(el){ document.getElementById(el).value = ''; });
		['f-name-enhanced','f-ref-enhanced'].forEach(function(el){ document.getElementById(el).readOnly = false; });
		document.getElementById('f-name-note-enhanced').style.display = 'none';
		document.getElementById('f-ref-note-enhanced').style.display = 'none';
		document.getElementById('f-visible-enhanced').checked = true;
		document.getElementById('jnb-cert-live-preview').style.display = 'none';
		
		if(id){
			// Load existing certificate data
			var data = new FormData();
			data.append('action', 'jnb_cert_get_data');
			data.append('cert_id', id);
			data.append('_jnb_cert_nonce', jnbCertNonceEnhanced);
			fetch(ajaxurl,{method:'POST',body:data}).then(function(r){ return r.json(); }).then(function(res){
				if(res.success && res.data){
					document.getElementById('f-name-enhanced').value = res.data.full_name || '';
					document.getElementById('f-gender-enhanced').value = res.data.gender || '';
					document.getElementById('f-joined-enhanced').value = res.data.joined_as || '';
					document.getElementById('f-duration-enhanced').value = res.data.duration || '';
					document.getElementById('f-start-enhanced').value = res.data.start_date || '';
					document.getElementById('f-end-enhanced').value = res.data.end_date || '';
					document.getElementById('f-ref-enhanced').value = res.data.reference || '';
					document.getElementById('f-status-enhanced').value = res.data.status || '';
					document.getElementById('f-visible-enhanced').checked = res.data.visible == '1';
					
					document.getElementById('f-name-enhanced').readOnly = true;
					document.getElementById('f-ref-enhanced').readOnly = true;
					document.getElementById('f-name-note-enhanced').style.display = 'block';
					document.getElementById('f-ref-note-enhanced').style.display = 'block';
					
					jnbUpdateLivePreview();
				}
			});
		}
		document.getElementById('jnb-cert-modal-enhanced').style.display = 'flex';
	}
	
	function jnbCertCloseFormEnhanced(){ 
		document.getElementById('jnb-cert-modal-enhanced').style.display = 'none'; 
	}
	
	function jnbUpdateLivePreview(){
		var name = document.getElementById('f-name-enhanced').value || '—';
		var course = document.getElementById('f-joined-enhanced').value || '—';
		var duration = document.getElementById('f-duration-enhanced').value || '—';
		var ref = document.getElementById('f-ref-enhanced').value || '';
		
		document.getElementById('preview-name').textContent = name;
		document.getElementById('preview-course').textContent = course;
		document.getElementById('preview-duration').textContent = duration;
		
		if(ref){
			document.getElementById('jnb-cert-live-preview').style.display = 'block';
			var url = '<?php echo esc_js( home_url( '/verify/' ) ); ?>' + encodeURIComponent(ref) + '/';
			var qrContainer = document.getElementById('preview-qr');
			qrContainer.innerHTML = '';
			if (typeof QRCode !== 'undefined') {
				new QRCode(qrContainer,{text:url,width:120,height:120,correctLevel:QRCode.CorrectLevel.H});
				setTimeout(function(){
					var cvs = qrContainer.querySelector('canvas');
					if(cvs) jnbQRWithLogo(cvs);
				},200);
			}
		}
	}
	
	// Live preview on input change
	['f-name-enhanced','f-joined-enhanced','f-duration-enhanced','f-ref-enhanced'].forEach(function(id){
		document.getElementById(id).addEventListener('input', jnbUpdateLivePreview);
	});
	
	document.getElementById('jnb-cert-form-enhanced').addEventListener('submit',function(e){
		e.preventDefault();
		var data = new FormData(this);
		data.append('action','jnb_cert_save_enhanced');
		data.append('_jnb_cert_nonce', jnbCertNonceEnhanced);
		fetch(ajaxurl,{method:'POST',body:data}).then(function(r){ return r.json(); }).then(function(res){
			if(res.success){
				alert('Certificate saved successfully!');
				location.reload();
			}else{
				alert('Error: ' + (res.data || 'Unknown error'));
			}
		});
	});
	
	function jnbCertCopyRef(){
		var ref = document.getElementById('f-ref-enhanced').value;
		if(ref){
			navigator.clipboard.writeText(ref).then(function(){
				alert('Reference copied to clipboard!');
			});
		}
	}
	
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
			ctx.font = 'bold ' + Math.round(s * 0.055) + 'px Poppins,Arial,sans-serif';
			ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
			ctx.fillText('J&B', cx, cy - Math.round(s * 0.01));
			ctx.fillStyle = '#7a3a3a';
			ctx.font = Math.round(s * 0.025) + 'px Poppins,Arial,sans-serif';
			ctx.fillText('COFFEE', cx, cy + Math.round(s * 0.045));
		}
		return cvs;
	}
	
	function jnbQRShowPreview(url){
		currentQRUrl = url;
		document.getElementById('jnb-qr-preview-modal').style.display = 'flex';
		document.getElementById('jnb-qr-preview-url').textContent = url;
		var container = document.getElementById('jnb-qr-preview-container');
		container.innerHTML = '';
		if (typeof QRCode !== 'undefined') {
			new QRCode(container,{text:url,width:280,height:280,correctLevel:QRCode.CorrectLevel.H});
			setTimeout(function(){
				var cvs = container.querySelector('canvas');
				if(cvs) jnbQRWithLogo(cvs);
			},300);
		}
	}
	
	function jnbQRClosePreview(){
		document.getElementById('jnb-qr-preview-modal').style.display = 'none';
	}
	
	function jnbQRDownloadPreview(){
		var container = document.getElementById('jnb-qr-preview-container');
		var cvs = container.querySelector('canvas');
		if(cvs){
			var a = document.createElement('a');
			a.download = 'certificate-qr.png';
			a.href = cvs.toDataURL('image/png');
			a.click();
		}
	}
	
	function jnbQRCopyURL(){
		if(currentQRUrl){
			navigator.clipboard.writeText(currentQRUrl).then(function(){
				alert('Verification URL copied to clipboard!');
			});
		}
	}
	
	function jnbQROpenVerify(){
		if(currentQRUrl){
			window.open(currentQRUrl, '_blank');
		}
	}
	</script>
	<?php
}

/* ---- Include Enhanced Certificate System ---- */
add_action( 'admin_menu', 'jnbcoffee_include_enhanced_cert_system' );
function jnbcoffee_include_enhanced_cert_system() {
	// This will be called to include the enhanced modal in the certificate dashboard
}
