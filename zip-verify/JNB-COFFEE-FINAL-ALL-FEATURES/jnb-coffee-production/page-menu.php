<?php
/*
Template Name: J&B Menu
*/
get_header();
?>
<main id="primary">
	<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/page', 'hero', array( 'image_url' => jnbcoffee_setting( 'hero_image_menu' ), 'eyebrow' => __( 'Menu', 'jnbcoffee' ), 'subtitle' => get_the_content() ? wp_strip_all_tags( get_the_content() ) : __( 'Explore the best coffee, cakes, pastries, and bites in Hetauda at J&B Coffee.', 'jnbcoffee' ), 'image' => 'latte.jpg', 'alt' => __( 'Latte art at J&B Coffee — best coffee in Hetauda', 'jnbcoffee' ) ) ); endwhile; ?>
	<?php get_template_part( 'template-parts/section', 'menu' ); ?>
</main>
<?php get_footer(); ?>
