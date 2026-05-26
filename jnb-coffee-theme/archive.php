<?php
/**
 * The template for displaying blog posts
 *
 * @package jnbcoffee
 */

get_header(); ?>

<!-- PAGE HERO -->
<?php jnbcoffee_page_hero(
	'Our Journal', 
	'Stories & News', 
	'Stay updated with the latest happenings, coffee tips, and community stories.',
	'ambiance.png'
); ?>

<section class="py-20 md:py-28 bg-background">
	<div class="container mx-auto px-5 md:px-8">
		<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
			<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
				<article <?php post_class( 'bg-white rounded-2xl overflow-hidden border border-border/50 shadow-sm hover:shadow-md transition-all flex flex-col h-full' ); ?>>
					<a href="<?php the_permalink(); ?>" class="block aspect-[16/10] overflow-hidden">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'jnb-card', array( 'class' => 'w-full h-full object-cover hover:scale-105 transition-transform duration-500', 'alt' => esc_attr( get_the_title() ) ) ); ?>
						<?php else : ?>
							<img src="<?php echo esc_url( get_parent_theme_file_uri( 'images/hero.png' ) ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
						<?php endif; ?>
					</a>
					<div class="p-6 flex flex-col flex-grow">
						<div class="flex items-center gap-3 text-xs text-primary font-bold uppercase tracking-wider mb-3">
							<span><?php echo esc_html( get_the_date() ); ?></span>
							<span class="w-1 h-1 rounded-full bg-border"></span>
							<span><?php echo esc_html( get_comments_number() ); ?> Comments</span>
						</div>
						<h2 class="text-xl font-bold text-foreground mb-3 leading-tight hover:text-primary transition-colors">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>
						<p class="text-muted-foreground text-sm leading-relaxed mb-6 line-clamp-3">
							<?php echo esc_html( wp_trim_words( get_the_excerpt(), 25 ) ); ?>
						</p>
						<a href="<?php the_permalink(); ?>" class="mt-auto text-primary font-bold text-sm flex items-center gap-1 group">
							Read More <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
						</a>
					</div>
				</article>
			<?php endwhile; ?>
		</div>

		<div class="mt-16 flex justify-center">
			<?php
			the_posts_pagination( array(
				'mid_size'  => 2,
				'prev_text' => '<i data-lucide="chevron-left" class="w-5 h-5"></i>',
				'next_text' => '<i data-lucide="chevron-right" class="w-5 h-5"></i>',
				'class'     => 'pagination-custom',
			) );
			?>
		</div>

		<?php else : ?>
			<div class="col-span-full text-center py-20">
				<p class="text-muted-foreground">No stories found yet. Check back soon!</p>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
