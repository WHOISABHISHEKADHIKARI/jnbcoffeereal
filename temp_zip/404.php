<?php get_header(); ?>
<main id="primary" class="not-found">
	<section class="page-hero" style="background:linear-gradient(135deg,var(--jnb-accent),#4a0e0e);align-items:center;min-height:60vh;">
		<div class="jnb-container" style="text-align:center;">
			<span class="jnb-eyebrow" style="color:var(--jnb-primary);"><?php esc_html_e( '404 — Page Not Found', 'jnbcoffee' ); ?></span>
			<h1 style="font-size:clamp(2.8rem,6vw,5rem);margin:16px 0;"><?php esc_html_e( 'Oops! That page wandered off.', 'jnbcoffee' ); ?></h1>
			<p style="font-size:1.15rem;opacity:.8;max-width:560px;margin:0 auto 32px;"><?php esc_html_e( "The page you're looking for doesn't exist or was moved. Let's get you back to the best coffee in Hetauda.", 'jnbcoffee' ); ?></p>
			<?php get_search_form(); ?>
			<div class="not-found-links">
				<a class="button button-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go Home', 'jnbcoffee' ); ?></a>
				<a class="button button-light" href="<?php echo esc_url( jnbcoffee_page_url( 'menu' ) ); ?>"><?php esc_html_e( 'View Menu', 'jnbcoffee' ); ?></a>
				<a class="button button-light" href="<?php echo esc_url( jnbcoffee_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Get in Touch', 'jnbcoffee' ); ?></a>
			</div>
		</div>
	</section>
</main>
<?php get_footer(); ?>
