<?php
/**
 * The main template file
 *
 * @package jnbcoffee
 */

get_header(); ?>

<main class="pt-32 pb-20 container mx-auto px-5 md:px-8">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<article <?php post_class( 'prose lg:prose-xl mx-auto' ); ?>>
			<h1 class="text-4xl font-bold mb-8"><?php the_title(); ?></h1>
			<div class="prose-content">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; endif; ?>
</main>

<?php get_footer(); ?>
