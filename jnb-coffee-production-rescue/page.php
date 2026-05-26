<?php get_header(); ?>
<main id="primary" class="jnb-container wp-content" style="padding:80px 0;">
	<?php while ( have_posts() ) : the_post(); ?>
		<h1><?php the_title(); ?></h1>
		<?php the_content(); ?>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
