<?php
/*
Template Name: J&B Menu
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
				'image_url' => jnbcoffee_setting( 'hero_image_menu' ),
				'eyebrow'   => jnbcoffee_design_setting( 'menu_hero_eyebrow', 'Menu' ),
				'subtitle'  => get_the_content() ? wp_strip_all_tags( get_the_content() ) : jnbcoffee_design_setting( 'menu_hero_subtitle', 'Explore the best coffee, cakes, pastries, and bites in Hetauda at J&B Coffee.' ),
				'image'     => 'latte.jpg',
				'alt'       => jnbcoffee_design_setting( 'menu_hero_alt', 'Latte art at J&B Coffee - best coffee in Hetauda' ),
			)
		);
	endwhile;
	?>
	<?php get_template_part( 'template-parts/section', 'menu' ); ?>
</main>
<?php get_footer(); ?>
