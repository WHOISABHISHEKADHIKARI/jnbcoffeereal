<?php get_header(); ?>
<main id="primary">
	<section class="hero">
		<?php if ( jnbcoffee_asset_exists( 'hero.jpg' ) ) : ?>
		<img src="<?php echo esc_url( jnbcoffee_asset( 'hero.jpg' ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" loading="eager" decoding="async">
		<?php endif; ?>
		<div class="hero-shade"></div>
		<div class="jnb-container hero-content">
			<p class="eyebrow"><?php esc_html_e( 'Welcome to J&B Coffee', 'jnbcoffee' ); ?></p>
			<h1><?php esc_html_e( 'J&B Coffee Hetauda', 'jnbcoffee' ); ?></h1>
			<p><?php esc_html_e( 'Coffee, cakes, events, training programs, and warm hospitality in Hetauda, Nepal.', 'jnbcoffee' ); ?></p>
			<div class="hero-actions">
				<a class="button button-primary" href="<?php echo esc_url( jnbcoffee_page_url( 'menu' ) ); ?>"><?php esc_html_e( 'Explore Menu', 'jnbcoffee' ); ?></a>
				<a class="button button-ghost" href="<?php echo esc_url( jnbcoffee_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact Us', 'jnbcoffee' ); ?></a>
			</div>
		</div>
	</section>
	<section class="jnb-container split-section">
		<div class="section-heading">
			<p class="eyebrow color-accent"><?php esc_html_e( 'Website Recovery Mode', 'jnbcoffee' ); ?></p>
			<h2><?php esc_html_e( 'The website is online safely.', 'jnbcoffee' ); ?></h2>
			<p><?php esc_html_e( 'This rescue build keeps the public site available while advanced certificate, upload, and admin modules are checked against the live server PHP version.', 'jnbcoffee' ); ?></p>
		</div>
	</section>
</main>
<?php get_footer(); ?>
