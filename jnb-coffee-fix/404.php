<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package jnbcoffee
 */

get_header(); ?>

<section class="min-h-[70vh] flex items-center justify-center pt-32 pb-20 bg-muted/30">
	<div class="container mx-auto px-5 text-center">
		<div class="max-w-md mx-auto">
			<span class="text-primary font-bold text-9xl mb-4 block opacity-20">404</span>
			<h1 class="text-4xl font-bold text-foreground mb-4">Lost in the Aroma?</h1>
			<p class="text-muted-foreground text-lg mb-10 leading-relaxed">
				The page you're looking for seems to have vanished like steam. Let's get you back to the warmth of our coffee house.
			</p>
			<div class="flex flex-col sm:flex-row items-center justify-center gap-4">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="bg-primary hover:bg-primary/85 text-white rounded-full px-8 h-12 font-bold flex items-center justify-center transition-all w-full sm:w-auto">
					Back to Home
				</a>
				<a href="<?php echo esc_url( home_url( '/menu' ) ); ?>" class="bg-white text-primary border border-primary/20 hover:border-primary rounded-full px-8 h-12 font-bold flex items-center justify-center transition-all w-full sm:w-auto">
					Explore Menu
				</a>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
