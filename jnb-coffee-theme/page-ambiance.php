<?php
/**
 * Template Name: Ambiance Page
 *
 * @package jnbcoffee
 */

get_header(); ?>

<!-- PAGE HERO -->
<?php jnbcoffee_page_hero(
	'The Space', 
	'Our Ambiance', 
	'A cafe that feels like a neighborhood living room — always warm, always welcoming.',
	'hero.png'
); ?>

<!-- Intro -->
<section class="py-20 md:py-28">
	<div class="container mx-auto px-5 md:px-8 max-w-3xl text-center">
		<p class="text-accent text-sm font-bold tracking-[0.2em] uppercase mb-3">Designed for People</p>
		<h2 class="text-3xl md:text-4xl font-bold text-primary mb-6">A place to slow down.</h2>
		<div class="prose prose-lg text-muted-foreground leading-relaxed mx-auto">
			<?php the_content(); ?>
		</div>
	</div>
</section>

<!-- Gallery Grid -->
<section class="pb-20">
	<div class="container mx-auto px-5 md:px-8">
		<div class="grid grid-cols-3 grid-rows-2 gap-3 h-[420px] md:h-[560px]">
			<?php 
			$spans = array('col-span-2 row-span-2', '', '', '', '');
			$defaults = array('hero.png', 'latte.png', 'cake.png', 'ambiance.png', 'events.png');
			for ( $i = 1; $i <= 5; $i++ ) {
				$img_url = get_theme_mod( "jnbcoffee_gallery_img_$i" );
				if ( ! $img_url ) {
					$img_url = get_parent_theme_file_uri( 'images/' . $defaults[$i-1] );
				}
				?>
				<div class="overflow-hidden rounded-2xl bg-muted <?php echo esc_attr( $spans[$i-1] ); ?>">
					<img src="<?php echo esc_url( $img_url ); ?>" 
						 alt="Gallery image <?php echo $i; ?>" 
						 class="w-full h-full object-cover hover:scale-105 transition-transform duration-700"
						 style="image-rendering: -webkit-optimize-contrast;">
				</div>
			<?php } ?>
		</div>
	</div>
</section>

<!-- Features -->
<section class="py-20 md:py-28 bg-muted/40">
	<div class="container mx-auto px-5 md:px-8">
		<div class="text-center mb-14">
			<p class="text-accent text-sm font-bold tracking-[0.2em] uppercase mb-3">Built For You</p>
			<h2 class="text-3xl md:text-4xl font-bold text-primary">Every detail, considered.</h2>
		</div>

		<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5 max-w-5xl mx-auto">
			<?php 
			for ( $i = 1; $i <= 6; $i++ ) {
				$icon = get_theme_mod( "jnbcoffee_feature_icon_$i" );
				$title = get_theme_mod( "jnbcoffee_feature_title_$i" );
				$desc = get_theme_mod( "jnbcoffee_feature_desc_$i" );
				
				if ( $title ) : ?>
					<div class="bg-white rounded-2xl p-7 shadow-sm border border-border/50 hover:shadow-md transition-shadow">
						<div class="w-11 h-11 rounded-xl bg-accent/10 flex items-center justify-center mb-5">
							<i data-lucide="<?php echo esc_attr($icon ?: 'check'); ?>" class="w-5 h-5 text-accent"></i>
						</div>
						<h3 class="font-bold text-primary text-base mb-2"><?php echo esc_html($title); ?></h3>
						<p class="text-muted-foreground text-sm leading-relaxed"><?php echo esc_html($desc); ?></p>
					</div>
				<?php endif;
			} ?>
		</div>
	</div>
</section>

<!-- Spaces -->
<section class="py-20 md:py-28">
	<div class="container mx-auto px-5 md:px-8">
		<div class="text-center mb-14">
			<p class="text-primary text-sm font-bold tracking-[0.2em] uppercase mb-3">Find Your Spot</p>
			<h2 class="text-3xl md:text-4xl font-bold text-foreground">Our spaces</h2>
		</div>

		<div class="space-y-8 max-w-4xl mx-auto">
			<?php 
			$spaces = new WP_Query( array(
				'post_type' => 'coffee_space',
				'posts_per_page' => -1,
			) );
			$i = 0;
			if ( $spaces->have_posts() ) : 
				while ( $spaces->have_posts() ) : $spaces->the_post(); 
					$capacity = get_post_meta( get_the_ID(), '_space_capacity', true );
					?>
					<div class="grid md:grid-cols-2 gap-8 items-center <?php echo $i % 2 !== 0 ? 'md:flex-row-reverse' : ''; ?>">
						<div class="<?php echo $i % 2 !== 0 ? 'md:order-2' : ''; ?>">
							<div class="aspect-[4/3] rounded-2xl overflow-hidden shadow-lg">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-full object-cover hover:scale-105 transition-transform duration-700' ) ); ?>
								<?php else : ?>
									<img src="<?php echo esc_url( get_template_directory_uri() . '/images/hero.png' ); ?>" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
								<?php endif; ?>
							</div>
						</div>
						<div class="<?php echo $i % 2 !== 0 ? 'md:order-1' : ''; ?>">
							<span class="text-xs font-bold text-primary tracking-wider uppercase"><?php echo esc_html($capacity); ?></span>
							<h3 class="text-2xl font-bold text-foreground mt-2 mb-4"><?php the_title(); ?></h3>
							<div class="text-muted-foreground leading-relaxed mb-6"><?php the_content(); ?></div>
							<a href="<?php echo esc_url( jnbcoffee_get_page_link('events') ); ?>" class="bg-primary hover:bg-primary/85 text-white rounded-full px-7 h-11 font-semibold inline-flex items-center justify-center">
								Reserve This Space
							</a>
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

<?php get_footer(); ?>
