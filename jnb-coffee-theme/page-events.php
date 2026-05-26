<?php
/**
 * Template Name: Events Page
 *
 * @package jnbcoffee
 */

get_header(); ?>

<!-- PAGE HERO -->
<?php jnbcoffee_page_hero(
	'Celebrate With Us', 
	'Events & Celebrations', 
	'Your special moments deserve a beautiful backdrop. Let J&B Coffee make it unforgettable.',
	'events.png'
); ?>

<!-- Event Types -->
<section class="py-20 md:py-28">
	<div class="container mx-auto px-5 md:px-8">
		<div class="text-center mb-14">
			<p class="text-primary text-sm font-bold tracking-[0.2em] uppercase mb-3">What We Host</p>
			<h2 class="text-3xl md:text-4xl font-bold text-foreground">Every occasion, done beautifully.</h2>
		</div>

		<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 max-w-5xl mx-auto">
			<?php 
			$ev_types = new WP_Query( array(
				'post_type' => 'event_type',
				'posts_per_page' => -1,
			) );
			if ( $ev_types->have_posts() ) : 
				while ( $ev_types->have_posts() ) : $ev_types->the_post(); 
					$icon = get_post_meta( get_the_ID(), '_event_type_icon', true );
					$capacity = get_post_meta( get_the_ID(), '_event_type_capacity', true );
					$includes = get_post_meta( get_the_ID(), '_event_type_includes', true );
					$inc_array = explode("\n", $includes);
					?>
					<div class="bg-white rounded-2xl p-7 border border-border/50 shadow-sm hover:shadow-md transition-all hover:-translate-y-0.5">
						<div class="w-12 h-12 rounded-2xl bg-primary/10 flex items-center justify-center mb-5">
							<i data-lucide="<?php echo esc_attr($icon ?: 'party-popper'); ?>" class="w-6 h-6 text-primary"></i>
						</div>
						<span class="text-xs font-bold text-muted-foreground tracking-wider uppercase"><?php echo esc_html($capacity); ?></span>
						<h3 class="text-lg font-bold text-foreground mt-1 mb-3"><?php the_title(); ?></h3>
						<div class="text-muted-foreground text-sm leading-relaxed mb-5"><?php the_content(); ?></div>
						<ul class="space-y-1.5">
							<?php foreach ($inc_array as $item) : if(trim($item)) : ?>
								<li class="flex items-center gap-2 text-xs text-muted-foreground">
									<i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-primary shrink-0"></i>
									<?php echo esc_html($item); ?>
								</li>
							<?php endif; endforeach; ?>
						</ul>
					</div>
				<?php endwhile;
				wp_reset_postdata();
			endif; ?>
		</div>
	</div>
</section>

<!-- Packages -->
<section class="py-20 md:py-28 bg-muted/40">
	<div class="container mx-auto px-5 md:px-8">
		<div class="text-center mb-14">
			<p class="text-primary text-sm font-bold tracking-[0.2em] uppercase mb-3">Packages</p>
			<h2 class="text-3xl md:text-4xl font-bold text-foreground">Pick your experience.</h2>
		</div>

		<div class="grid md:grid-cols-3 gap-6 max-w-4xl mx-auto">
			<?php 
			$pkgs = new WP_Query( array(
				'post_type' => 'event_package',
				'posts_per_page' => -1,
			) );
			if ( $pkgs->have_posts() ) : 
				while ( $pkgs->have_posts() ) : $pkgs->the_post(); 
					$price = get_post_meta( get_the_ID(), '_package_price', true );
					$min = get_post_meta( get_the_ID(), '_package_min', true );
					$badge = get_post_meta( get_the_ID(), '_package_badge', true );
					$features = get_post_meta( get_the_ID(), '_package_features', true );
					$feat_array = explode("\n", $features);
					?>
					<div class="bg-white rounded-3xl p-8 border <?php echo $badge ? 'border-primary ring-2 ring-primary/20' : 'border-border'; ?> relative flex flex-col h-full shadow-sm">
						<?php if ($badge) : ?>
							<span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-primary text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider"><?php echo esc_html($badge); ?></span>
						<?php endif; ?>
						<h3 class="text-xl font-bold text-foreground mb-2"><?php the_title(); ?></h3>
						<p class="text-primary font-bold text-2xl mb-1"><?php echo esc_html($price); ?></p>
						<p class="text-muted-foreground text-xs mb-8"><?php echo esc_html($min); ?></p>
						<ul class="space-y-4 mb-10 flex-grow">
							<?php foreach ($feat_array as $feature) : if(trim($feature)) : ?>
								<li class="flex items-start gap-3 text-sm text-muted-foreground">
									<i data-lucide="check-circle-2" class="w-4 h-4 text-primary shrink-0 mt-0.5"></i>
									<?php echo esc_html($feature); ?>
								</li>
							<?php endif; endforeach; ?>
						</ul>
						<button @click="document.getElementById('booking-form').scrollIntoView({behavior: 'smooth'}); document.getElementsByName('package')[0].value = '<?php the_title(); ?>';" class="w-full py-3.5 rounded-xl font-bold transition-all bg-accent text-white hover:bg-accent/90">
							Select Package
						</button>
					</div>
				<?php endwhile;
				wp_reset_postdata();
			endif; ?>
		</div>
	</div>
</section>

<!-- Booking Form -->
<section id="booking-form" class="py-20 md:py-32 bg-white" x-data="{ submitted: <?php echo isset($_GET['submitted']) && $_GET['submitted'] === 'success' ? 'true' : 'false'; ?> }">
	<div class="container mx-auto px-5 md:px-8 max-w-4xl">
		<div class="text-center mb-14">
			<p class="text-accent text-sm font-bold tracking-[0.2em] uppercase mb-3">Reserve Your Date</p>
			<h2 class="text-3xl md:text-4xl font-bold text-primary">Book an Event</h2>
		</div>

		<div x-show="submitted" x-transition class="bg-green-50 border border-green-200 rounded-2xl p-10 text-center flex flex-col items-center justify-center">
			<i data-lucide="check-circle-2" class="w-14 h-14 text-green-500 mb-4"></i>
			<h3 class="text-2xl font-bold text-green-800 mb-2">Booking Request Sent!</h3>
			<p class="text-green-700">Thanks for your interest! Your request has been sent to jagadish.bidari29@gmail.com. We'll be in touch shortly to confirm details.</p>
			<button @click="submitted = false; window.history.replaceState({}, '', window.location.pathname);" class="mt-6 text-accent font-bold hover:underline">Make another booking</button>
		</div>

		<form x-show="!submitted" method="POST" class="grid md:grid-cols-2 gap-6">
			<input type="hidden" name="jnb_action" value="event_booking">
			<?php wp_nonce_field( 'jnb_event_nonce', 'jnb_nonce' ); ?>

			<div class="space-y-2">
				<label class="text-sm font-bold text-primary ml-1">Name</label>
				<input type="text" name="name" required placeholder="Your name" class="w-full px-5 py-4 rounded-xl border border-border bg-white focus:outline-none focus:ring-2 focus:ring-accent/20 focus:border-accent transition-all">
			</div>
			<div class="space-y-2">
				<label class="text-sm font-bold text-primary ml-1">Email</label>
				<input type="email" name="email" required placeholder="Your email" class="w-full px-5 py-4 rounded-xl border border-border bg-white focus:outline-none focus:ring-2 focus:ring-accent/20 focus:border-accent transition-all">
			</div>
			<div class="space-y-2">
				<label class="text-sm font-bold text-primary ml-1">Phone</label>
				<input type="text" name="phone" required placeholder="Your phone number" class="w-full px-5 py-4 rounded-xl border border-border bg-white focus:outline-none focus:ring-2 focus:ring-accent/20 focus:border-accent transition-all">
			</div>
			<div class="space-y-2">
				<label class="text-sm font-bold text-primary ml-1">Event Type</label>
				<select name="type" class="w-full px-5 py-4 rounded-xl border border-border bg-white focus:outline-none focus:ring-2 focus:ring-accent/20 focus:border-accent transition-all">
					<option>Birthday Party</option>
					<option>Corporate Event</option>
					<option>Baby Shower</option>
					<option>Anniversary</option>
					<option>Other</option>
				</select>
			</div>
			<div class="space-y-2">
				<label class="text-sm font-bold text-primary ml-1">Preferred Date</label>
				<input type="date" name="date" required class="w-full px-5 py-4 rounded-xl border border-border bg-white focus:outline-none focus:ring-2 focus:ring-accent/20 focus:border-accent transition-all">
			</div>
			<div class="space-y-2">
				<label class="text-sm font-bold text-primary ml-1">Number of Guests</label>
				<input type="number" name="guests" required placeholder="e.g. 20" class="w-full px-5 py-4 rounded-xl border border-border bg-white focus:outline-none focus:ring-2 focus:ring-accent/20 focus:border-accent transition-all">
			</div>
			<div class="md:col-span-2 space-y-2">
				<label class="text-sm font-bold text-primary ml-1">Selected Package</label>
				<input type="text" name="package" readonly placeholder="Select a package above" class="w-full px-5 py-4 rounded-xl border border-border bg-gray-50 focus:outline-none transition-all">
			</div>
			<div class="md:col-span-2 space-y-2">
				<label class="text-sm font-bold text-primary ml-1">Special Notes</label>
				<textarea name="notes" rows="4" placeholder="Any special requirements?" class="w-full px-5 py-4 rounded-xl border border-border bg-white focus:outline-none focus:ring-2 focus:ring-accent/20 focus:border-accent transition-all resize-none"></textarea>
			</div>
			<div class="md:col-span-2 mt-4">
				<button type="submit" class="w-full bg-accent hover:bg-accent/85 text-white font-bold py-4 rounded-xl shadow-lg shadow-accent/20 transition-all hover:-translate-y-0.5">
					Send Booking Request
				</button>
			</div>
		</form>
	</div>
</section>

<!-- FAQs -->
<section class="py-20 md:py-32" x-data="{ openFaq: null }">
	<div class="container mx-auto px-5 md:px-8 max-w-3xl">
		<div class="text-center mb-14">
			<p class="text-primary text-sm font-bold tracking-[0.2em] uppercase mb-3">Questions?</p>
			<h2 class="text-3xl md:text-4xl font-bold text-foreground">Frequently asked</h2>
		</div>

		<div class="space-y-4">
			<?php 
			$faqs = new WP_Query( array(
				'post_type' => 'faq',
				'posts_per_page' => -1,
			) );
			$i = 0;
			if ( $faqs->have_posts() ) : 
				while ( $faqs->have_posts() ) : $faqs->the_post(); 
					?>
					<div class="border border-border/60 rounded-2xl overflow-hidden bg-white">
						<button @click="openFaq = (openFaq == <?php echo $i; ?> ? null : <?php echo $i; ?>)"
								class="w-full flex items-center justify-between p-6 text-left hover:bg-muted/30 transition-colors">
							<span class="font-bold text-foreground"><?php the_title(); ?></span>
							<i data-lucide="chevron-down" class="w-5 h-5 text-primary transition-transform" :class="openFaq == <?php echo $i; ?> ? 'rotate-180' : ''"></i>
						</button>
						<div x-show="openFaq == <?php echo $i; ?>" x-collapse>
							<div class="px-6 pb-6 text-muted-foreground leading-relaxed">
								<?php the_content(); ?>
							</div>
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
