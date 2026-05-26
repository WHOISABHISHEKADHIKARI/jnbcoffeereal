<?php get_header(); ?>
<main id="primary" class="not-found">
	<section class="page-hero" style="background:linear-gradient(135deg,var(--jnb-accent),#4a0e0e);align-items:center;min-height:60vh;">
		<div class="jnb-container" style="text-align:center;">
			<span class="jnb-eyebrow" style="color:var(--jnb-primary);"><?php echo esc_html( jnbcoffee_design_setting( '404_eyebrow', 'Page not found' ) ); ?></span>
			<h1 style="font-size:clamp(2.8rem,6vw,5rem);margin:16px 0;"><?php echo esc_html( jnbcoffee_design_setting( '404_heading', "Oops! That page wandered off." ) ); ?></h1>
			<p style="font-size:1.15rem;opacity:.8;max-width:560px;margin:0 auto 32px;"><?php echo esc_html( jnbcoffee_design_setting( '404_text', "The page you're looking for doesn't exist or was moved. Let's get you back to the best coffee in Hetauda." ) ); ?></p>
			<?php get_search_form(); ?>
			<div class="not-found-links">
				<a class="button button-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( jnbcoffee_design_setting( '404_btn_home', 'Go Home' ) ); ?></a>
				<a class="button button-light" href="<?php echo esc_url( jnbcoffee_page_url( 'menu' ) ); ?>"><?php echo esc_html( jnbcoffee_design_setting( '404_btn_menu', 'View Menu' ) ); ?></a>
				<a class="button button-light" href="<?php echo esc_url( jnbcoffee_page_url( 'contact' ) ); ?>"><?php echo esc_html( jnbcoffee_design_setting( '404_btn_contact', 'Get in Touch' ) ); ?></a>
			</div>
		</div>
	</section>
</main>
<?php get_footer(); ?>
