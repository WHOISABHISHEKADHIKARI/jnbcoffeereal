<?php
/**
 * The front page template
 *
 * @package jnbcoffee
 */

get_header(); ?>

<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
	<main id="primary" class="site-main pt-24 md:pt-28">
		<div class="container mx-auto px-5 md:px-8">
			<?php the_content(); ?>
		</div>
	</main>
<?php endwhile; endif; ?>

<!-- FALLBACK FOR EMPTY PAGES (Legacy Layout) -->
<?php if ( ! get_the_content() ) : ?>
<!-- HERO -->
<section class="relative h-screen flex items-center justify-center overflow-hidden bg-zinc-900">
	<div class="absolute inset-0 z-0">
		<?php 
		$hero_img = get_theme_mod( 'jnbcoffee_hero_img' );
		if ( ! $hero_img ) {
			$hero_img = get_the_post_thumbnail_url(get_the_ID(), 'full');
		}
		if ( ! $hero_img ) {
			$hero_img = get_parent_theme_file_uri( 'images/hero.png' );
		}
		?>
		<img src="<?php echo esc_url($hero_img); ?>" 
			 alt="<?php echo esc_attr( get_bloginfo('name') ); ?> Interior" 
			 class="w-full h-full object-cover opacity-60"
			 style="image-rendering: -webkit-optimize-contrast;">
		<div class="absolute inset-0 bg-gradient-to-b from-black/60 via-transparent to-black/70"></div>
	</div>

	<div class="relative z-10 container mx-auto px-5 text-center text-white">
		<div x-data="{ visible: false }" x-init="setTimeout(() => visible = true, 100)"
			 x-show="visible" x-transition:enter="transition ease-out duration-1000"
			 x-transition:enter-start="opacity-0 transform translate-y-10"
			 x-transition:enter-end="opacity-100 transform translate-y-0">
			<p class="text-white/70 text-sm md:text-base font-bold tracking-[0.25em] uppercase mb-5 hero-tagline"><?php echo esc_html( get_theme_mod( 'jnbcoffee_hero_tag', 'Welcome to J&B Coffee' ) ); ?></p>
			<h1 class="text-5xl sm:text-6xl md:text-8xl font-bold leading-[1.05] mb-6 drop-shadow-lg hero-title">
				<?php echo nl2br( esc_html( get_theme_mod( 'jnbcoffee_hero_title', "Bold Flavors.\nWarm Connections." ) ) ); ?>
			</h1>
			<p class="text-lg md:text-xl text-white/85 mb-10 max-w-xl mx-auto leading-relaxed font-light hero-desc">
				<?php echo esc_html( get_theme_mod( 'jnbcoffee_hero_desc', "Kathmandu's neighborhood coffee house blending Nepali warmth with specialty coffee culture since 2019." ) ); ?>
			</p>
			<div class="flex flex-col sm:flex-row items-center justify-center gap-4">
				<a href="<?php echo esc_url( jnbcoffee_get_page_link('menu') ); ?>" class="bg-primary hover:bg-primary/85 text-white rounded-full text-base px-9 h-14 shadow-xl hover:shadow-2xl transition-all hover:-translate-y-1 font-semibold flex items-center justify-center">
					Explore Menu
				</a>
				<a href="<?php echo esc_url( jnbcoffee_get_page_link('events') ); ?>" class="bg-white/10 hover:bg-white/20 text-white border-white/40 rounded-full text-base px-9 h-14 backdrop-blur-sm font-semibold flex items-center justify-center">
					Book a Table
				</a>
			</div>
		</div>
	</div>

	<a href="#story" class="absolute bottom-8 left-1/2 -translate-x-1/2 text-white/70 hover:text-white flex flex-col items-center gap-1 transition-colors">
		<span class="text-xs tracking-widest uppercase">Scroll</span>
		<i data-lucide="chevron-down" class="w-5 h-5 animate-bounce"></i>
	</a>
</section>

<!-- STATS STRIP -->
<section class="bg-primary py-10">
	<div class="container mx-auto px-5">
		<div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center text-white">
			<?php 
			for ( $i = 1; $i <= 4; $i++ ) {
				$n = get_theme_mod( "jnbcoffee_stat_number_$i", $i === 1 ? '5+' : ($i === 2 ? '40+' : ($i === 3 ? '10K+' : '100%')) );
				$l = get_theme_mod( "jnbcoffee_stat_label_$i", $i === 1 ? 'Years Brewing' : ($i === 2 ? 'Menu Items' : ($i === 3 ? 'Happy Guests' : 'Local Love')) );
				if ( $n || $l ) : ?>
					<div>
						<p class="text-4xl md:text-5xl font-bold text-white mb-1 stat-number-<?php echo $i; ?>"><?php echo esc_html( $n ); ?></p>
						<p class="text-sm font-medium tracking-wider uppercase text-white/70 stat-label-<?php echo $i; ?>"><?php echo esc_html( $l ); ?></p>
					</div>
				<?php endif;
			} ?>
		</div>
	</div>
</section>

<!-- MENU HIGHLIGHT -->
<section id="menu" class="py-20 md:py-32 bg-background">
	<div class="container mx-auto px-5 md:px-8">
		<div class="text-center mb-16">
			<p class="text-primary text-sm font-bold tracking-[0.2em] uppercase mb-3">A Taste of What's Inside</p>
			<h2 class="text-3xl md:text-5xl font-bold text-foreground mb-6">Crafted with care</h2>
			<div class="w-20 h-1.5 bg-primary mx-auto rounded-full"></div>
		</div>

		<div x-data="{ activeTab: 0 }">
			<div class="flex flex-wrap justify-center gap-4 mb-12">
				<?php 
				$categories = get_terms( array(
					'taxonomy' => 'menu_category',
					'hide_empty' => true,
					'number' => 3,
				) );
				if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) : 
					foreach ( $categories as $i => $cat ) : ?>
					<button @click="activeTab = <?php echo $i; ?>" 
							:class="activeTab === <?php echo $i; ?> ? 'bg-primary text-white shadow-lg' : 'bg-white text-muted-foreground border border-border'"
							class="px-6 py-3 rounded-full font-bold text-sm transition-all duration-300">
						<?php echo esc_html( $cat->name ); ?>
					</button>
					<?php endforeach;
				endif; ?>
			</div>

			<div class="max-w-4xl mx-auto">
				<?php 
				if ( ! empty( $categories ) ) : 
					foreach ( $categories as $i => $cat ) : ?>
					<div x-show="activeTab === <?php echo $i; ?>" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="grid md:grid-cols-2 gap-x-12 gap-y-8">
						<?php 
						$items = new WP_Query( array(
							'post_type' => 'menu_item',
							'posts_per_page' => 4,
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
								?>
								<div class="flex flex-col group">
									<div class="flex justify-between items-baseline mb-2">
										<h3 class="text-lg font-bold text-foreground group-hover:text-primary transition-colors"><?php the_title(); ?></h3>
										<span class="text-primary font-bold"><?php echo esc_html( $price ); ?></span>
									</div>
									<p class="text-muted-foreground text-sm leading-relaxed"><?php echo wp_kses_post( get_the_content() ); ?></p>
								</div>
								<?php
							endwhile;
							wp_reset_postdata();
						endif; ?>
					</div>
					<?php endforeach;
				endif; ?>
			</div>
		</div>

		<div class="text-center mt-16">
			<a href="<?php echo esc_url( jnbcoffee_get_page_link('menu') ); ?>" class="inline-flex items-center gap-2 text-foreground font-bold hover:text-primary transition-colors group">
				View Full Menu <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
			</a>
		</div>
	</div>
</section>

<!-- REVIEWS -->
<section class="py-20 md:py-32 bg-muted/30">
	<div class="container mx-auto px-5 md:px-8">
		<div class="grid lg:grid-cols-3 gap-16 items-center">
			<div class="lg:col-span-1">
				<p class="text-primary text-sm font-bold tracking-[0.2em] uppercase mb-3">Community Love</p>
				<h2 class="text-3xl md:text-4xl font-bold text-foreground mb-6">What our guests are saying</h2>
				<p class="text-muted-foreground mb-8 leading-relaxed">We're proud to be Kathmandu's favorite corner. Here's why people keep coming back.</p>
				<div class="flex items-center gap-1 text-primary">
					<i data-lucide="star" class="fill-current w-5 h-5"></i>
					<i data-lucide="star" class="fill-current w-5 h-5"></i>
					<i data-lucide="star" class="fill-current w-5 h-5"></i>
					<i data-lucide="star" class="fill-current w-5 h-5"></i>
					<i data-lucide="star" class="fill-current w-5 h-5"></i>
					<span class="ml-2 text-foreground font-bold">5.0 / 5.0</span>
				</div>
			</div>
			
			<div class="lg:col-span-2 grid md:grid-cols-2 gap-6">
				<?php 
				$reviews = new WP_Query( array(
					'post_type' => 'review',
					'posts_per_page' => 4,
				) );
				if ( $reviews->have_posts() ) : 
					while ( $reviews->have_posts() ) : $reviews->the_post(); 
						$author = get_post_meta( get_the_ID(), '_review_author', true );
						?>
						<div class="bg-white p-8 rounded-2xl shadow-sm border border-border/50">
							<div class="flex gap-1 text-primary mb-4">
								<?php for($i=0; $i<5; $i++) echo '<i data-lucide="star" class="fill-current w-3 h-3"></i>'; ?>
							</div>
							<p class="text-muted-foreground italic mb-6 leading-relaxed">"<?php echo wp_kses_post( get_the_content() ); ?>"</p>
							<p class="font-bold text-foreground">— <?php echo esc_html( $author ); ?></p>
						</div>
						<?php
					endwhile;
					wp_reset_postdata();
				endif; ?>
			</div>
		</div>
	</div>
</section>

<?php endif; // End fallback check ?>

<?php get_footer(); ?>
