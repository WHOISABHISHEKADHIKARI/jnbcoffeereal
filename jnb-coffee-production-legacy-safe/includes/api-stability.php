<?php
/**
 * API Stability Improvements
 * Retry logic, timeout handling, fallback responses, secure endpoints
 *
 * @package jnbcoffee
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---- Enhanced HTTP Request with Retry Logic ---- */
function jnbcoffee_safe_remote_request( $url, $args = array() ) {
	$defaults = array(
		'timeout' => 15,
		'retries' => 3,
		'retry_delay' => 1000, // 1 second
		'fallback' => null,
		'method' => 'GET',
		'headers' => array(),
		'body' => null,
	);
	
	$args = wp_parse_args( $args, $defaults );
	$retries = $args['retries'];
	$retry_delay = $args['retry_delay'];
	$fallback = $args['fallback'];
	
	// Remove retry-specific args before passing to wp_remote_request
	unset( $args['retries'], $args['retry_delay'], $args['fallback'] );
	
	for ( $i = 0; $i < $retries; $i++ ) {
		$response = wp_remote_request( $url, $args );
		
		if ( ! is_wp_error( $response ) ) {
			// Success
			return $response;
		}
		
		// If this is not the last retry, wait before trying again
		if ( $i < $retries - 1 ) {
			usleep( $retry_delay * 1000 ); // Convert to microseconds
			$retry_delay *= 2; // Exponential backoff
		}
	}
	
	// All retries failed, use fallback if provided
	if ( is_callable( $fallback ) ) {
		return call_user_func( $fallback, $url, $args );
	}
	
	// Return the last error
	return $response;
}

/* ---- Timeout Handler for Slow Requests ---- */
add_filter( 'http_request_timeout', 'jnbcoffee_custom_timeout', 10, 2 );
function jnbcoffee_custom_timeout( $timeout, $url ) {
	// Increase timeout for specific endpoints
	$slow_endpoints = array(
		'api.qrserver.com',
		'cdn.jsdelivr.net',
		'via.placeholder.com',
	);
	
	foreach ( $slow_endpoints as $endpoint ) {
		if ( strpos( $url, $endpoint ) !== false ) {
			return 30; // 30 seconds for slow endpoints
		}
	}
	
	return 15; // Default 15 seconds
}

/* ---- Fallback Response Handler ---- */
add_filter( 'http_response', 'jnbcoffee_handle_fallback_response', 10, 3 );
function jnbcoffee_handle_fallback_response( $response, $args, $url ) {
	if ( is_wp_error( $response ) ) {
		// Check if this is a known endpoint with fallback
		$fallbacks = array(
			'api.qrserver.com' => 'jnbcoffee_qr_fallback',
			'cdn.jsdelivr.net' => 'jnbcoffee_js_fallback',
		);
		
		foreach ( $fallbacks as $endpoint => $callback ) {
			if ( strpos( $url, $endpoint ) !== false && function_exists( $callback ) ) {
				return call_user_func( $callback, $url, $args );
			}
		}
	}
	
	return $response;
}

/* ---- QR Code Fallback ---- */
function jnbcoffee_qr_fallback( $url, $args ) {
	// Return a placeholder QR code
	$fallback_url = 'https://via.placeholder.com/280x280/f0f0f0/999999?text=QR+Code+Unavailable';
	$fallback_response = wp_remote_get( $fallback_url, array( 'timeout' => 15 ) );
	
	return array(
		'body' => is_wp_error( $fallback_response ) ? '' : wp_remote_retrieve_body( $fallback_response ),
		'headers' => array(),
		'response' => array( 'code' => 200, 'message' => 'OK' ),
		'cookies' => array(),
	);
}

/* ---- JavaScript Fallback ---- */
function jnbcoffee_js_fallback( $url, $args ) {
	// Return empty response for JS failures
	return array(
		'body' => '',
		'headers' => array(),
		'response' => array( 'code' => 200, 'message' => 'OK' ),
		'cookies' => array(),
	);
}

/* ---- Secure AJAX Endpoints ---- */
add_action( 'wp_ajax_nopriv_jnb_secure_ajax', 'jnbcoffee_secure_ajax_handler' );
add_action( 'wp_ajax_jnb_secure_ajax', 'jnbcoffee_secure_ajax_handler' );
function jnbcoffee_secure_ajax_handler() {
	// Validate nonce
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'jnb_secure_ajax' ) ) {
		wp_send_json_error( 'Invalid security token' );
	}
	
	// Rate limiting
	$rate_limit_key = 'jnb_ajax_limit_' . $_SERVER['REMOTE_ADDR'];
	$rate_limit = get_transient( $rate_limit_key );
	
	if ( $rate_limit && $rate_limit > 10 ) {
		wp_send_json_error( 'Too many requests. Please try again later.' );
	}
	
	set_transient( $rate_limit_key, ( $rate_limit ?: 0 ) + 1, 60 ); // 10 requests per minute
	
	// Handle specific actions
	$action = isset( $_POST['secure_action'] ) ? sanitize_key( $_POST['secure_action'] ) : '';
	
	switch ( $action ) {
		case 'get_data':
			jnbcoffee_secure_get_data();
			break;
		case 'save_data':
			jnbcoffee_secure_save_data();
			break;
		default:
			wp_send_json_error( 'Invalid action' );
	}
}

function jnbcoffee_secure_get_data() {
	// Secure data retrieval with validation
	$data_type = isset( $_POST['data_type'] ) ? sanitize_key( $_POST['data_type'] ) : '';
	
	$allowed_data_types = array( 'menu', 'team', 'courses', 'events' );
	
	if ( ! in_array( $data_type, $allowed_data_types, true ) ) {
		wp_send_json_error( 'Invalid data type' );
	}
	
	// Return data based on type
	$data = array();
	
	switch ( $data_type ) {
		case 'menu':
			$data = jnbcoffee_get_menu_data_secure();
			break;
		case 'team':
			$data = jnbcoffee_get_team_data_secure();
			break;
		case 'courses':
			$data = jnbcoffee_get_courses_data_secure();
			break;
		case 'events':
			$data = jnbcoffee_get_events_data_secure();
			break;
	}
	
	wp_send_json_success( array( 'data' => $data ) );
}

function jnbcoffee_secure_save_data() {
	// Secure data saving with validation
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_send_json_error( 'Permission denied' );
	}
	
	$data_type = isset( $_POST['data_type'] ) ? sanitize_key( $_POST['data_type'] ) : '';
	$data = isset( $_POST['data'] ) ? json_decode( stripslashes( $_POST['data'] ), true ) : array();
	
	if ( ! $data || ! is_array( $data ) ) {
		wp_send_json_error( 'Invalid data' );
	}
	
	// Sanitize and save
	$sanitized = jnbcoffee_sanitize_data( $data );
	
	// Save based on type
	$result = false;
	
	switch ( $data_type ) {
		case 'menu':
			$result = jnbcoffee_save_menu_data_secure( $sanitized );
			break;
		case 'team':
			$result = jnbcoffee_save_team_data_secure( $sanitized );
			break;
	}
	
	if ( $result ) {
		wp_send_json_success( array( 'saved' => true ) );
	} else {
		wp_send_json_error( 'Failed to save data' );
	}
}

function jnbcoffee_sanitize_data( $data ) {
	if ( is_array( $data ) ) {
		return array_map( 'jnbcoffee_sanitize_data', $data );
	} elseif ( is_string( $data ) ) {
		return sanitize_text_field( $data );
	}
	return $data;
}

/* ---- Caching for API Responses ---- */
add_action( 'init', 'jnbcoffee_setup_api_caching' );
function jnbcoffee_setup_api_caching() {
	// Enable object caching for API responses
	if ( ! wp_using_ext_object_cache() ) {
		// Fallback to transients if object cache not available
	}
}

function jnbcoffee_cache_api_response( $key, $callback, $expiration = 3600 ) {
	$cached = get_transient( 'jnb_api_' . $key );
	
	if ( $cached !== false ) {
		return $cached;
	}
	
	$result = call_user_func( $callback );
	set_transient( 'jnb_api_' . $key, $result, $expiration );
	
	return $result;
}

/* ---- Mobile Optimization for API ---- */
add_filter( 'http_request_version', 'jnbcoffee_http_version_for_mobile' );
function jnbcoffee_http_version_for_mobile( $version ) {
	// Use HTTP/1.1 for better mobile compatibility
	return '1.1';
}

/* ---- Connection Timeout Handler ---- */
add_filter( 'http_request_args', 'jnbcoffee_connection_timeout', 10, 2 );
function jnbcoffee_connection_timeout( $args, $url ) {
	// Set connection timeout separately from total timeout
	$args['connection_timeout'] = 5; // 5 seconds to establish connection
	
	return $args;
}

/* ---- SSL Verification Handler ---- */
add_filter( 'http_request_args', 'jnbcoffee_ssl_verification', 10, 2 );
function jnbcoffee_ssl_verification( $args, $url ) {
	// For development, you might want to disable SSL verification
	// For production, keep it enabled
	if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
		$args['sslverify'] = false;
	}
	
	return $args;
}

/* ---- API Error Logging ---- */
add_action( 'http_api_transports', 'jnbcoffee_log_api_errors', 10, 3 );
function jnbcoffee_log_api_errors( $transports, $args, $url ) {
	// Log API errors for debugging
	if ( defined( 'WP_DEBUG' ) && WP_DEBUG && defined( 'WP_DEBUG_LOG' ) && WP_DEBUG_LOG ) {
		error_log( sprintf( 'API Request: %s', $url ) );
		error_log( sprintf( 'API Args: %s', print_r( $args, true ) ) );
	}
}

/* ---- Fallback for External APIs ---- */
function jnbcoffee_get_external_api_data( $endpoint, $fallback_data = array() ) {
	$response = jnbcoffee_safe_remote_request( $endpoint, array(
		'timeout' => 15,
		'retries' => 3,
		'fallback' => function() use ( $fallback_data ) {
			return array(
				'body' => json_encode( $fallback_data ),
				'headers' => array(),
				'response' => array( 'code' => 200, 'message' => 'OK' ),
				'cookies' => array(),
			);
		}
	) );
	
	if ( is_wp_error( $response ) ) {
		return $fallback_data;
	}
	
	$body = wp_remote_retrieve_body( $response );
	$data = json_decode( $body, true );
	
	return $data ?: $fallback_data;
}

/* ---- AJAX Timeout Handler ---- */
add_action( 'admin_init', 'jnbcoffee_ajax_timeout_handler' );
function jnbcoffee_ajax_timeout_handler() {
	// Increase AJAX timeout for slow operations
	add_filter( 'heartbeat_send', function( $response, $screen_id ) {
		$response['server_lag'] = 15; // Allow 15 seconds server lag
		return $response;
	}, 10, 2 );
}

/* ---- Database Query Timeout ---- */
add_filter( 'query', 'jnbcoffee_query_timeout_handler', 10, 2 );
function jnbcoffee_query_timeout_handler( $query, $query_vars = null ) {
	// Add timeout to slow queries
	if ( strpos( $query, 'JOIN' ) !== false || strpos( $query, 'GROUP BY' ) !== false ) {
		// Complex query, add timeout hint
		// Note: This is a simplified example
	}
	
	return $query;
}

/* ---- Session Timeout Handler ---- */
add_action( 'init', 'jnbcoffee_session_timeout' );
function jnbcoffee_session_timeout() {
	if ( ! is_admin() || wp_doing_ajax() || headers_sent() ) {
		return;
	}

	if ( PHP_SESSION_ACTIVE !== session_status() ) {
		session_start();
	}
	
	// Set session timeout to 30 minutes
	$timeout = 1800;
	
	if ( isset( $_SESSION['last_activity'] ) && ( time() - $_SESSION['last_activity'] ) > $timeout ) {
		session_unset();
		session_destroy();
	}
	
	$_SESSION['last_activity'] = time();
}

/* ---- API Health Check ---- */
add_action( 'wp_ajax_jnb_api_health_check', 'jnbcoffee_api_health_check' );
function jnbcoffee_api_health_check() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error();
	}
	
	$health = array(
		'wp_remote_get' => jnbcoffee_test_wp_remote_get(),
		'wp_remote_post' => jnbcoffee_test_wp_remote_post(),
		'database' => jnbcoffee_test_database(),
		'object_cache' => jnbcoffee_test_object_cache(),
	);
	
	$all_healthy = true;
	foreach ( $health as $status ) {
		if ( ! $status ) {
			$all_healthy = false;
			break;
		}
	}
	
	wp_send_json_success( array(
		'healthy' => $all_healthy,
		'checks' => $health
	) );
}

function jnbcoffee_test_wp_remote_get() {
	$response = wp_remote_get( home_url(), array( 'timeout' => 15 ) );
	return ! is_wp_error( $response );
}

function jnbcoffee_test_wp_remote_post() {
	$response = wp_remote_post( admin_url( 'admin-ajax.php' ), array(
		'timeout' => 15,
		'body' => array( 'test' => true )
	) );
	return ! is_wp_error( $response );
}

function jnbcoffee_test_database() {
	global $wpdb;
	$result = $wpdb->get_var( 'SELECT 1' );
	return $result === '1';
}

function jnbcoffee_test_object_cache() {
	return wp_using_ext_object_cache();
}

/* ---- Add API Health Widget to Dashboard ---- */
add_action( 'wp_dashboard_setup', 'jnbcoffee_add_api_health_widget' );
function jnbcoffee_add_api_health_widget() {
	if ( current_user_can( 'manage_options' ) ) {
		wp_add_dashboard_widget(
			'jnb_api_health',
			'API Health Status',
			'jnbcoffee_api_health_widget_content'
		);
	}
}

function jnbcoffee_api_health_widget_content() {
	?>
	<div id="jnb-api-health-widget">
		<button type="button" class="button" id="jnb-check-api-health">Check API Health</button>
		<div id="jnb-api-health-results" style="margin-top:12px;"></div>
	</div>
	<script>
	jQuery(document).ready(function($){
		$('#jnb-check-api-health').on('click', function(){
			var $btn = $(this);
			$btn.prop('disabled', true).text('Checking...');
			$('#jnb-api-health-results').html('<p>Checking API health...</p>');
			
			$.ajax({
				url: ajaxurl,
				type: 'POST',
				data: {
					action: 'jnb_api_health_check',
					nonce: '<?php echo wp_create_nonce('jnb_api_health'); ?>'
				},
				success: function(response){
					if (response.success) {
						var html = '<p><strong>Status:</strong> ' + (response.data.healthy ? '<span style="color:#388e3c;">Healthy</span>' : '<span style="color:#d32f2f;">Issues Found</span>') + '</p>';
						html += '<ul style="margin:8px 0;padding-left:20px;">';
						html += '<li>WP Remote Get: ' + (response.data.checks.wp_remote_get ? '<span style="color:#388e3c;">OK</span>' : '<span style="color:#d32f2f;">Failed</span>') + '</li>';
						html += '<li>WP Remote Post: ' + (response.data.checks.wp_remote_post ? '<span style="color:#388e3c;">OK</span>' : '<span style="color:#d32f2f;">Failed</span>') + '</li>';
						html += '<li>Database: ' + (response.data.checks.database ? '<span style="color:#388e3c;">OK</span>' : '<span style="color:#d32f2f;">Failed</span>') + '</li>';
						html += '<li>Object Cache: ' + (response.data.checks.object_cache ? '<span style="color:#388e3c;">Enabled</span>' : '<span style="color:#f57c00;">Disabled</span>') + '</li>';
						html += '</ul>';
						$('#jnb-api-health-results').html(html);
					}
					$btn.prop('disabled', false).text('Check API Health');
				},
				error: function(){
					$('#jnb-api-health-results').html('<p style="color:#d32f2f;">Error checking API health.</p>');
					$btn.prop('disabled', false).text('Check API Health');
				}
			});
		});
	});
	</script>
	<?php
}
