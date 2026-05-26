<?php get_header(); ?>
<main id="primary" class="jnb-container wp-content" style="padding:80px 0;">
	<h1><?php esc_html_e( 'Page Not Found', 'jnbcoffee' ); ?></h1>
	<p><?php esc_html_e( 'The page you requested could not be found.', 'jnbcoffee' ); ?></p>
	<p><a class="button button-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go Home', 'jnbcoffee' ); ?></a></p>
</main>
<?php get_footer(); ?>
