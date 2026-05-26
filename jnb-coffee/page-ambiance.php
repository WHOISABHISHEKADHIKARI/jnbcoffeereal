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

<!-- Gallery Grid (Simplified for standard WP use) -->
<section class="pb-20">
	<div class="container mx-auto px-5 md:px-8">
		<div class="grid grid-cols-3 grid-rows-2 gap-3 h-[420px] md:h-[560px]">
			<?php 
			$images = array(
				array('s' => 'hero.png', 'c' => 'col-span-2 row-span-2'),
				array('s' => 'latte.png', 'c' => ''),
				array('s' => 'cake.png', 'c' => ''),
				array('s' => 'ambiance.png', 'c' => ''),
				array('s' => 'events.png', 'c' => ''),
			);
			foreach ($images as $img) : ?>
				<div class="overflow-hidden rounded-2xl <?php echo esc_attr( $img['c'] ); ?>">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/images/' . $img['s'] ); ?>" alt="" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
				</div>
			<?php endforeach; ?>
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
			$features = array(
				array('i' => 'wifi', 't' => 'Fast Free WiFi', 'd' => 'Dedicated high-speed connection — work comfortably for hours without worrying about connectivity.'),
				array('i' => 'zap', 't' => 'Power Outlets', 'd' => 'Charging points at every table. Plug in, order another latte, and stay as long as you need.'),
				array('i' => 'paw-print', 't' => 'Pet Friendly', 'd' => 'Your four-legged friends are welcome too. We have water bowls and outdoor seating ready.'),
				array('i' => 'volume-2', 't' => 'Curated Playlist', 'd' => 'Handpicked music that shifts from morning focus beats to warm evening jazz.'),
				array('i' => 'armchair', 't' => 'Cozy Seating', 'd' => 'From solo nooks to communal tables — whether you want to work or socialize.'),
				array('i' => 'sun', 't' => 'Natural Light', 'd' => 'Floor-to-ceiling windows flood the space with golden morning light.'),
			);
			foreach ($features as $f) : ?>
				<div class="bg-white rounded-2xl p-7 shadow-sm border border-border/50 hover:shadow-md transition-shadow">
					<div class="w-11 h-11 rounded-xl bg-accent/10 flex items-center justify-center mb-5">
						<i data-lucide="<?php echo $f['i']; ?>" class="w-5 h-5 text-accent"></i>
					</div>
					<h3 class="font-bold text-primary text-base mb-2"><?php echo $f['t']; ?></h3>
					<p class="text-muted-foreground text-sm leading-relaxed"><?php echo $f['d']; ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Spaces -->
<section class="py-20 md:py-28">
	<div class="container mx-auto px-5 md:px-8">
		<div class="text-center mb-14">
			<p class="text-accent text-sm font-bold tracking-[0.2em] uppercase mb-3">Find Your Spot</p>
			<h2 class="text-3xl md:text-4xl font-bold text-primary">Our spaces</h2>
		</div>

		<div class="space-y-8 max-w-4xl mx-auto">
			<?php 
			$spaces = array(
				array('n' => 'The Main Hall', 'd' => 'Our heart — open, airy, buzzing with the right kind of energy. The murals line every wall, baristas work their craft at the open counter.', 'c' => 'Up to 45 guests', 'i' => 'hero.png'),
				array('n' => 'The Corner Nook', 'd' => 'Tucked behind the main hall, this intimate alcove has just four tables. It\'s where writers finish chapters and creatives sketch ideas.', 'c' => 'Up to 12 guests', 'i' => 'ambiance.png'),
				array('n' => 'The Private Room', 'd' => 'A fully enclosed space perfect for team meetings, private celebrations, or intimate dinners. A/V setup available on request.', 'c' => 'Up to 20 guests', 'i' => 'events.png'),
			);
			foreach ($spaces as $i => $space) : ?>
				<div class="grid md:grid-cols-2 gap-8 items-center <?php echo $i % 2 !== 0 ? 'md:flex-row-reverse' : ''; ?>">
					<div class="<?php echo $i % 2 !== 0 ? 'md:order-2' : ''; ?>">
						<div class="aspect-[4/3] rounded-2xl overflow-hidden shadow-lg">
							<img src="<?php echo esc_url( get_template_directory_uri() . '/images/' . $space['i'] ); ?>" alt="<?php echo esc_attr($space['n']); ?>" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
						</div>
					</div>
					<div class="<?php echo $i % 2 !== 0 ? 'md:order-1' : ''; ?>">
						<span class="text-xs font-bold text-accent tracking-wider uppercase"><?php echo esc_html($space['c']); ?></span>
						<h3 class="text-2xl font-bold text-primary mt-2 mb-4"><?php echo esc_html($space['n']); ?></h3>
						<p class="text-muted-foreground leading-relaxed mb-6"><?php echo esc_html($space['d']); ?></p>
						<a href="<?php echo esc_url( home_url( '/events' ) ); ?>" class="bg-accent hover:bg-accent/85 text-white rounded-full px-7 h-11 font-semibold inline-flex items-center justify-center">
							Reserve This Space
						</a>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
