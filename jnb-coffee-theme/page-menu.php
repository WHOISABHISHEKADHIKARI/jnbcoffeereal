<?php
/**
 * Template Name: Menu Page
 *
 * @package jnbcoffee
 */

get_header(); ?>

<!-- PAGE HERO -->
<?php jnbcoffee_page_hero(
	'What We Serve', 
	'Our Menu', 
	'Specialty coffee, decadent cakes, and wholesome food — all crafted from scratch.',
	'latte.png'
); ?>

<section class="py-16 md:py-24" x-data="{ activeCat: null, expanded: null }" x-init="activeCat = <?php echo isset($first_cat_id) ? $first_cat_id : 'null'; ?>">
	<div class="container mx-auto px-5 md:px-8">
		<!-- Category Tabs -->
		<div class="flex flex-wrap gap-2 md:gap-3 justify-center mb-12">
			<?php 
			$categories = get_terms( array(
				'taxonomy' => 'menu_category',
				'hide_empty' => true,
			) );
			if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) : 
				$first_cat_id = $categories[0]->term_id;
				?>
				<script>document.addEventListener('alpine:init', () => { Alpine.data('menuData', () => ({ activeCat: <?php echo $first_cat_id; ?> })) })</script>
				<?php
				foreach ( $categories as $cat ) : ?>
				<button @click="activeCat = <?php echo $cat->term_id; ?>; expanded = null"
					:class="activeCat == <?php echo $cat->term_id; ?> ? 'bg-primary text-white shadow-lg shadow-primary/30' : 'bg-white text-muted-foreground border border-border'"
					class="flex items-center gap-2 px-5 py-2.5 rounded-full font-semibold text-sm transition-all duration-300">
					<?php echo esc_html( $cat->name ); ?>
				</button>
				<?php endforeach;
			endif; ?>
		</div>

		<!-- Menu Grid -->
		<div class="max-w-6xl mx-auto">
			<?php 
			if ( ! empty( $categories ) ) : 
				foreach ( $categories as $cat ) : ?>
				<div x-show="activeCat == <?php echo $cat->term_id; ?>" x-transition:enter="transition ease-out duration-400" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
					<div class="text-center mb-10">
						<h2 class="text-3xl md:text-4xl font-bold text-primary"><?php echo esc_html( $cat->name ); ?></h2>
					</div>

					<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
						<?php 
						$items = new WP_Query( array(
							'post_type' => 'menu_item',
							'posts_per_page' => -1,
							'tax_query' => array(
								array(
									'taxonomy' => 'menu_category',
									'field' => 'term_id',
									'terms' => $cat->term_id,
								),
							),
						) );
						if ( $items->have_posts() ) : 
							while ( $items->have_posts() ) : $items->the_post(); 
								$price = get_post_meta( get_the_ID(), '_menu_item_price', true );
								$badge = get_post_meta( get_the_ID(), '_menu_item_badge', true );
								$extra = get_post_meta( get_the_ID(), '_menu_item_extra', true );
								$item_id = get_the_ID();
								?>
								<div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-all border border-border/50 group overflow-hidden flex flex-col"
									 @click="expanded = (expanded == <?php echo $item_id; ?> ? null : <?php echo $item_id; ?>)">
									
									<div class="relative overflow-hidden h-48">
										<?php if ( has_post_thumbnail() ) : ?>
											<?php the_post_thumbnail( 'medium_large', array( 'class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500', 'style' => 'image-rendering: -webkit-optimize-contrast;' ) ); ?>
										<?php else : ?>
											<img src="<?php echo esc_url( get_parent_theme_file_uri( 'images/latte.png' ) ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" style="image-rendering: -webkit-optimize-contrast;">
										<?php endif; ?>
										
										<?php if ( $badge ) : ?>
											<span class="absolute top-3 right-3 text-[10px] font-bold px-2.5 py-1 rounded-full bg-accent text-white shadow">
												<?php echo esc_html( $badge ); ?>
											</span>
										<?php endif; ?>
									</div>

									<div class="p-6 flex-grow">
										<div class="flex justify-between items-start gap-4 mb-2">
											<h3 class="text-lg font-bold text-foreground"><?php the_title(); ?></h3>
											<span class="text-primary font-bold shrink-0"><?php echo esc_html( $price ); ?></span>
										</div>
										<p class="text-muted-foreground text-sm leading-relaxed mb-4"><?php echo get_the_content(); ?></p>
										
										<div class="flex items-center gap-1 text-primary text-xs font-bold uppercase tracking-wider cursor-pointer">
											<span x-text="expanded == <?php echo $item_id; ?> ? 'Show Less' : 'More Details'"></span>
											<i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform" :class="expanded == <?php echo $item_id; ?> ? 'rotate-180' : ''"></i>
										</div>

										<div x-show="expanded == <?php echo $item_id; ?>" x-collapse class="mt-4 pt-4 border-t border-border/50 text-xs text-muted-foreground leading-relaxed">
											<?php echo wpautop( $extra ); ?>
										</div>
									</div>
								</div>
								<?php
							endwhile;
							wp_reset_postdata();
						endif; ?>
					</div>
				</div>
				<?php endforeach;
			endif; ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
