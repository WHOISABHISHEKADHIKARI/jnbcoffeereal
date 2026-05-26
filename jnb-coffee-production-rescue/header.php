<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
	<div class="jnb-container header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php if ( jnbcoffee_asset_exists( 'logo.png' ) ) : ?>
			<img src="<?php echo esc_url( jnbcoffee_asset( 'logo.png' ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="96" height="54">
			<?php else : ?>
			<span class="brand-mark">J&B</span>
			<?php endif; ?>
			<span><?php bloginfo( 'name' ); ?></span>
		</a>
		<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'jnbcoffee' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'jnbcoffee' ); ?></a>
			<a href="<?php echo esc_url( jnbcoffee_page_url( 'menu' ) ); ?>"><?php esc_html_e( 'Menu', 'jnbcoffee' ); ?></a>
			<a href="<?php echo esc_url( jnbcoffee_page_url( 'training' ) ); ?>"><?php esc_html_e( 'Training', 'jnbcoffee' ); ?></a>
			<a href="<?php echo esc_url( jnbcoffee_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact', 'jnbcoffee' ); ?></a>
		</nav>
	</div>
</header>
