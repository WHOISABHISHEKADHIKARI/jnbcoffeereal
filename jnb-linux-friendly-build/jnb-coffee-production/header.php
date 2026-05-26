<?php
/**
 * Header.
 *
 * @package jnbcoffee
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<?php wp_head(); ?>
	<style>
		:root{--jnb-primary:<?php echo esc_attr( jnbcoffee_setting( 'primary_color', '#7A3A3A' ) ); ?>;--jnb-accent:<?php echo esc_attr( jnbcoffee_setting( 'accent_color', '#240202' ) ); ?>;--jnb-secondary:<?php echo esc_attr( jnbcoffee_setting( 'secondary_color', '#5E2525' ) ); ?>;--jnb-footer:<?php echo esc_attr( jnbcoffee_setting( 'footer_color', '#130813' ) ); ?>;--jnb-open:<?php echo esc_attr( jnbcoffee_setting( 'open_color', '#62d987' ) ); ?>}
		.admin-bar .site-header { top: 32px; }
		@media (max-width: 782px) { .admin-bar .site-header { top: 46px; } }
	</style>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#primary"><?php esc_html_e( 'Skip to content', 'jnbcoffee' ); ?></a>
<header class="site-header" data-jnb-header>
	<div class="jnb-container header-inner">
		<a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<?php
			$logo_id = get_theme_mod( 'custom_logo' );
			$use_logo = false;
			if ( $logo_id && wp_attachment_is_image( $logo_id ) ) {
				$meta = wp_get_attachment_metadata( $logo_id );
				if ( $meta && ! empty( $meta['file'] ) ) {
					$upload_dir = wp_upload_dir();
					if ( file_exists( $upload_dir['basedir'] . '/' . $meta['file'] ) ) {
						$use_logo = true;
					}
				}
			}
			if ( $use_logo ) {
				echo wp_get_attachment_image( $logo_id, 'full', false, array( 'class' => 'custom-logo', 'alt' => get_bloginfo( 'name' ) ) );
			} else {
				echo '<span class="custom-logo brand-text">' . esc_html( jnbcoffee_setting( 'brand_name', 'J&B Coffee' ) ) . '</span>';
			}
			?>
		</a>
		<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'jnbcoffee' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => 'jnbcoffee_nav_fallback',
					'menu_class'     => 'nav-list',
				)
			);
			?>
		</nav>
		<button class="mobile-toggle" type="button" data-jnb-menu aria-controls="mobile-menu" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'jnbcoffee' ); ?>">
			<span></span><span></span><span></span>
		</button>
	</div>
</header>
<div class="mobile-panel" id="mobile-menu">
	<div class="mobile-panel-scroll">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'fallback_cb'    => 'jnbcoffee_nav_fallback',
				'menu_class'     => 'mobile-nav-list',
			)
		);
		?>
	</div>
</div>
