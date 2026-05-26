<?php get_header(); ?>
<main id="primary">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php get_template_part( 'template-parts/page', 'hero', array( 'subtitle' => get_the_excerpt() ) ); ?>
		<section class="wp-content jnb-container"><?php the_content(); ?></section>
		<?php if ( '1' === get_post_meta( get_the_ID(), '_jnb_show_inquiry_form', true ) ) : ?>
			<section class="form-section" id="inquiry">
				<div class="jnb-container form-grid">
					<div class="section-copy reveal">
						<p class="eyebrow color-accent"><?php esc_html_e( 'Send Inquiry', 'jnbcoffee' ); ?></p>
						<h2><?php esc_html_e( 'Send us a message — J&B Coffee Hetauda', 'jnbcoffee' ); ?></h2>
						<p><?php esc_html_e( 'Have a question about our menu, events, or space? Reach out to the J&B Coffee team in Hetauda and we will get back to you.', 'jnbcoffee' ); ?></p>
					</div>
					<?php get_template_part( 'template-parts/form', 'inquiry', array( 'type' => 'contact' ) ); ?>
				</div>
			</section>
		<?php endif; ?>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
