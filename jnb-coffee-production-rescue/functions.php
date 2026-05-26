<?php
/**
 * Rescue-safe theme functions.
 *
 * This file intentionally avoids optional modules and newer PHP syntax so the
 * site can recover on strict or older hosting environments.
 *
 * @package jnbcoffee
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'JNB_VERSION', '3.4.1-rescue' );

function jnbcoffee_setting( $key, $default = '' ) {
	$value = get_theme_mod( 'jnbcoffee_' . $key );
	return ( '' !== $value && false !== $value ) ? $value : $default;
}

function jnbcoffee_design_setting( $key, $default = '' ) {
	return jnbcoffee_setting( $key, $default );
}

function jnbcoffee_asset( $file ) {
	return get_template_directory_uri() . '/images/' . ltrim( $file, '/' );
}

function jnbcoffee_asset_exists( $file ) {
	return file_exists( get_template_directory() . '/images/' . ltrim( $file, '/' ) );
}

function jnbcoffee_page_url( $key ) {
	$map = array(
		'story'     => 'our-story',
		'menu'      => 'menu',
		'events'    => 'events',
		'franchise' => 'franchise',
		'training'  => 'training',
		'contact'   => 'contact',
		'blog'      => 'blog',
	);
	$slug = isset( $map[ $key ] ) ? $map[ $key ] : sanitize_title( $key );
	$page = get_page_by_path( $slug );
	if ( $page && 'publish' === get_post_status( $page ) ) {
		return get_permalink( $page );
	}
	return home_url( '/' . $slug . '/' );
}

function jnbcoffee_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'automatic-feed-links' );
	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'jnbcoffee' ),
			'footer'  => __( 'Footer Menu', 'jnbcoffee' ),
		)
	);
}
add_action( 'after_setup_theme', 'jnbcoffee_setup' );

function jnbcoffee_enqueue_assets() {
	wp_register_style( 'jnbcoffee-rescue', false, array(), JNB_VERSION );
	wp_enqueue_style( 'jnbcoffee-rescue' );
	wp_add_inline_style(
		'jnbcoffee-rescue',
		'body{margin:0;font-family:Arial,Helvetica,sans-serif;color:#241414;background:#fff8f3}a{color:#6f2f2f}.jnb-container{width:min(1120px,92vw);margin:0 auto}.site-header{background:#fff;border-bottom:1px solid #eadbd1;position:sticky;top:0;z-index:10}.header-inner{display:flex;align-items:center;justify-content:space-between;gap:20px;min-height:76px}.brand{display:flex;align-items:center;gap:12px;font-weight:800;text-decoration:none;color:#241414}.brand-mark{display:inline-grid;place-items:center;width:52px;height:52px;border-radius:14px;background:#6f2f2f;color:#fff;font-weight:900}.primary-nav{display:flex;gap:16px;flex-wrap:wrap}.primary-nav a{text-decoration:none;font-weight:700}.hero{position:relative;min-height:520px;display:flex;align-items:center;background:linear-gradient(135deg,#321515,#8b4a34 55%,#d7a268);color:#fff}.hero-content{padding:80px 0}.hero h1{font-size:clamp(42px,7vw,78px);line-height:1;margin:10px 0}.hero p{font-size:18px;max-width:680px}.eyebrow{text-transform:uppercase;letter-spacing:.12em;font-weight:800;font-size:13px}.button{display:inline-flex;align-items:center;justify-content:center;min-height:46px;padding:0 20px;border-radius:999px;text-decoration:none;font-weight:800;margin:6px 8px 6px 0}.button-primary{background:#fff;color:#321515}.button-ghost{border:1px solid rgba(255,255,255,.7);color:#fff}.split-section,.wp-content{padding:70px 0}.section-heading{max-width:780px}.section-heading h2,.wp-content h1{font-size:clamp(30px,4vw,48px);line-height:1.1}.site-footer{background:#241414;color:#fff;padding:46px 0}.footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr;gap:28px}.site-footer a{color:#fff}.footer-logo-mark{display:inline-grid;place-items:center;width:72px;height:72px;border-radius:18px;background:#d7a268;color:#241414;font-weight:900;font-size:26px}@media(max-width:760px){.header-inner,.footer-grid{display:block}.primary-nav{margin:14px 0}.hero{min-height:460px}}'
	);
}
add_action( 'wp_enqueue_scripts', 'jnbcoffee_enqueue_assets' );

function jnbcoffee_rescue_redirects() {
	if ( is_admin() ) {
		return;
	}
	$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
	$path = trim( (string) parse_url( $request_uri, PHP_URL_PATH ), '/' );
	$path = sanitize_title( $path );
	if ( 'home' === $path ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
	if ( 'favicon-ico' === $path || 'favicon.ico' === strtolower( trim( (string) parse_url( $request_uri, PHP_URL_PATH ), '/' ) ) ) {
		$favicon = get_site_icon_url( 32 );
		if ( ! $favicon ) {
			$favicon = jnbcoffee_asset( 'logo.png' );
		}
		wp_safe_redirect( $favicon, 302 );
		exit;
	}
}
add_action( 'template_redirect', 'jnbcoffee_rescue_redirects', 0 );

function jnbcoffee_rescue_form_handler() {
	if ( ! isset( $_SERVER['REQUEST_METHOD'] ) || 'POST' !== $_SERVER['REQUEST_METHOD'] || empty( $_POST['jnb_form'] ) ) {
		return;
	}
	if ( empty( $_POST['jnb_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jnb_nonce'] ) ), 'jnb_form' ) ) {
		return;
	}
	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone   = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	$type    = sanitize_key( wp_unslash( $_POST['jnb_form'] ) );
	$to      = sanitize_email( jnbcoffee_setting( 'form_recipient', get_option( 'admin_email' ) ) );
	if ( ! $to ) {
		$to = get_option( 'admin_email' );
	}
	$subject = 'J&B Coffee ' . $type . ': ' . ( $name ? $name : $email );
	$body    = "New website form submission\n\n";
	$body   .= "Type: " . $type . "\n";
	$body   .= "Name: " . $name . "\n";
	$body   .= "Email: " . $email . "\n";
	$body   .= "Phone: " . $phone . "\n\n";
	$body   .= "Message:\n" . $message . "\n";
	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
	if ( $email ) {
		$headers[] = 'Reply-To: ' . $email;
	}
	wp_mail( $to, $subject, $body, $headers );
	wp_safe_redirect( add_query_arg( 'form_sent', '1', wp_get_referer() ? wp_get_referer() : home_url( '/' ) ) );
	exit;
}
add_action( 'template_redirect', 'jnbcoffee_rescue_form_handler' );
