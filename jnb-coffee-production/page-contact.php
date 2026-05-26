<?php
/*
Template Name: J&B Contact
*/
get_header();
?>
<main id="primary">
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part(
			'template-parts/page',
			'hero',
			array(
				'image_url' => jnbcoffee_setting( 'hero_image_contact' ),
				'eyebrow'   => get_post_meta( get_the_ID(), '_jnb_hero_eyebrow', true ) ?: jnbcoffee_design_setting( 'contact_hero_eyebrow', 'Contact' ),
				'subtitle'  => get_the_excerpt() ?: jnbcoffee_design_setting( 'contact_hero_subtitle', 'Get in touch with J&B Coffee in Hetauda - call, email, or visit us for the best coffee in town.' ),
				'image'     => 'hero.jpg',
				'alt'       => jnbcoffee_design_setting( 'contact_hero_alt', 'J&B Coffee Hetauda - contact and location' ),
			)
		);
	endwhile;
	?>
	<section class="form-section" id="inquiry">
		<div class="jnb-container form-grid">
			<?php get_template_part( 'template-parts/section', 'contact', array( 'compact' => true ) ); ?>
			<?php get_template_part( 'template-parts/form', 'inquiry', array( 'type' => 'contact' ) ); ?>
		</div>
	</section>
</main>
<?php get_footer(); ?>
