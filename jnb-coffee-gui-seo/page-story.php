<?php
/**
 * Template Name: Story Page
 *
 * @package jnbcoffee
 */

get_header(); ?>

<!-- PAGE HERO -->
<?php jnbcoffee_page_hero(
	'Who We Are', 
	'Our Story', 
	'Two friends, one obsession, and a cafe that became a neighborhood\'s heartbeat.',
	'ambiance.png'
); ?>

<!-- Intro -->
<section class="py-20 md:py-28">
	<div class="container mx-auto px-5 md:px-8">
		<div class="grid md:grid-cols-2 gap-16 items-center max-w-5xl mx-auto">
			<div>
				<p class="text-primary text-sm font-bold tracking-[0.2em] uppercase mb-3">The Beginning</p>
				<h2 class="text-3xl md:text-4xl font-bold text-foreground leading-tight mb-6">More than just a cup of coffee.</h2>
				<div class="prose prose-lg text-muted-foreground leading-relaxed">
					<?php the_content(); ?>
				</div>
			</div>

			<div class="aspect-[4/3] rounded-3xl overflow-hidden shadow-2xl">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-full object-cover' ) ); ?>
				<?php else : ?>
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/hero.png' ); ?>" alt="J&B Coffee" class="w-full h-full object-cover">
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<!-- Timeline -->
<section class="py-20 md:py-28 bg-muted/40">
	<div class="container mx-auto px-5 md:px-8">
		<div class="text-center mb-16">
			<p class="text-primary text-sm font-bold tracking-[0.2em] uppercase mb-3">Our Journey</p>
			<h2 class="text-3xl md:text-4xl font-bold text-foreground">Five years in the making</h2>
		</div>

		<div class="max-w-3xl mx-auto relative">
			<div class="absolute left-[18px] md:left-[50%] top-0 bottom-0 w-px bg-border md:-translate-x-px"></div>

			<?php 
			$timeline = new WP_Query( array(
				'post_type' => 'timeline_event',
				'posts_per_page' => -1,
				'meta_key' => '_timeline_year',
				'orderby' => 'meta_value',
				'order' => 'ASC',
			) );
			$i = 0;
			if ( $timeline->have_posts() ) : 
				while ( $timeline->have_posts() ) : $timeline->the_post(); 
					$year = get_post_meta( get_the_ID(), '_timeline_year', true );
					$side_class = ($i % 2 === 0) ? 'md:flex-row' : 'md:flex-row-reverse';
					$content_class = ($i % 2 === 0) ? 'md:pr-12' : 'md:pl-12';
					?>
					<div class="relative flex gap-8 md:gap-0 mb-12 last:mb-0 <?php echo $side_class; ?>">
						<div class="md:w-1/2 flex md:justify-center">
							<div class="w-9 h-9 rounded-full bg-primary flex items-center justify-center text-white font-bold text-sm shrink-0 z-10 relative border-4 border-background">
								<span class="sr-only"><?php echo esc_html($year); ?></span>
							</div>
						</div>
						<div class="md:w-1/2 pb-2 <?php echo $content_class; ?>">
							<span class="text-primary font-bold text-sm tracking-wider"><?php echo esc_html($year); ?></span>
							<h3 class="text-xl font-bold text-foreground mt-1 mb-2"><?php the_title(); ?></h3>
							<div class="text-muted-foreground leading-relaxed"><?php the_content(); ?></div>
						</div>
					</div>
					<?php
					$i++;
				endwhile;
				wp_reset_postdata();
			endif; ?>
		</div>
	</div>
</section>

<!-- Values -->
<section class="py-20 md:py-28">
	<div class="container mx-auto px-5 md:px-8">
		<div class="text-center mb-16">
			<p class="text-primary text-sm font-bold tracking-[0.2em] uppercase mb-3">What We Stand For</p>
			<h2 class="text-3xl md:text-4xl font-bold text-foreground">Our values</h2>
		</div>

		<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 max-w-5xl mx-auto">
			<?php 
			$values = array(
				array('i' => 'heart', 't' => 'Made with Love', 'd' => 'Every bean is sourced consciously, every cake is baked fresh, and every interaction is genuine.'),
				array('i' => 'leaf', 't' => 'Local First', 'd' => 'We partner with Nepali coffee farmers, support local artists, and source ingredients from nearby markets.'),
				array('i' => 'users', 't' => 'Community at Heart', 'd' => 'J&B isn\'t just ours — it belongs to the neighborhood. We host, we listen, and we grow together.'),
				array('i' => 'star', 't' => 'Obsessive Quality', 'd' => 'Playful vibes, yes. But we\'re deadly serious about the quality of what we put in your cup.'),
			);
			foreach ($values as $v) : ?>
				<div class="bg-white rounded-2xl p-7 shadow-sm border border-border/50 hover:shadow-md transition-shadow text-center">
					<div class="w-12 h-12 rounded-2xl bg-primary/10 flex items-center justify-center mx-auto mb-5">
						<i data-lucide="<?php echo $v['i']; ?>" class="w-6 h-6 text-primary"></i>
					</div>
					<h3 class="font-bold text-foreground text-lg mb-3"><?php echo $v['t']; ?></h3>
					<p class="text-muted-foreground text-sm leading-relaxed"><?php echo $v['d']; ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- CTA -->
<section class="py-20 bg-accent text-white text-center">
	<div class="container mx-auto px-5">
		<h2 class="text-3xl md:text-4xl font-bold mb-4">Come be part of our story.</h2>
		<p class="text-white/75 text-lg mb-8 max-w-md mx-auto">Every visit adds another page. We'd love to see you in the next chapter.</p>
		<div class="flex flex-col sm:flex-row gap-4 justify-center">
			<a href="<?php echo esc_url( jnbcoffee_get_page_link('menu') ); ?>" class="bg-primary hover:bg-primary/85 text-white rounded-full px-8 h-12 font-semibold flex items-center justify-center">
				Explore the Menu <i data-lucide="arrow-right" class="w-4 h-4 ml-2"></i>
			</a>
			<a href="<?php echo esc_url( jnbcoffee_get_page_link('contact') ); ?>" class="border border-white/30 text-white hover:bg-white/10 rounded-full px-8 h-12 font-semibold flex items-center justify-center">
				Find Us
			</a>
		</div>
	</div>
</section>

<?php get_footer(); ?>
