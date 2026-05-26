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
	<?php endwhile; ?>
		<div class="mt-16 flex justify-center">
			<?php
			the_posts_pagination( array(
				'mid_size'  => 2,
				'prev_text' => '<i data-lucide="chevron-left" class="w-5 h-5"></i>',
				'next_text' => '<i data-lucide="chevron-right" class="w-5 h-5"></i>',
			) );
			?>
		</div>
	<?php else : ?>
		<div class="text-center py-20">
			<p class="text-muted-foreground"><?php esc_html_e( 'Nothing found here.', 'jnbcoffee' ); ?></p>
		</div>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
