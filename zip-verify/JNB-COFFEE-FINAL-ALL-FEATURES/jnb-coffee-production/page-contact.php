<?php
/*
Template Name: J&B Contact
*/
get_header();
?>
<main id="primary">
	<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/page', 'hero', array( 'image_url' => jnbcoffee_setting( 'hero_image_contact' ), 'eyebrow' => get_post_meta( get_the_ID(), '_jnb_hero_eyebrow', true ) ?: __( 'Contact', 'jnbcoffee' ), 'subtitle' => get_the_excerpt() ?: __( 'Get in touch with J&B Coffee in Hetauda — call, email, or visit us for the best coffee in town.', 'jnbcoffee' ), 'image' => 'hero.jpg', 'alt' => __( 'J&B Coffee Hetauda — contact and location', 'jnbcoffee' ) ) ); endwhile; ?>
	<section class="form-section" id="inquiry">
		<div class="jnb-container form-grid">
			<?php get_template_part( 'template-parts/section', 'contact' ); ?>
			<?php get_template_part( 'template-parts/form', 'inquiry', array( 'type' => 'contact' ) ); ?>
		</div>
	</section>
</main>
<?php get_footer(); ?>
