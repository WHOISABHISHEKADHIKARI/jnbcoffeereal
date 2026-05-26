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
			<p class="text-accent text-sm font-bold tracking-[0.2em] uppercase mb-3">What We Host</p>
			<h2 class="text-3xl md:text-4xl font-bold text-primary">Every occasion, done beautifully.</h2>
		</div>

		<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 max-w-5xl mx-auto">
			<?php 
			$eventTypes = array(
				array('i' => 'party-popper', 't' => 'Birthday Celebrations', 'd' => 'Make someone\'s day truly special. We\'ll set up the space, sort the cake, and make sure the coffee is flowing.', 'c' => 'Up to 35 guests', 'inc' => array('Private setup', 'Custom cake coordination', 'Dedicated service team')),
				array('i' => 'heart', 't' => 'Anniversaries & Date Nights', 'd' => 'An intimate, candlelit setting for two (or more). Let us curate a special menu pairing for you.', 'c' => '2–10 guests', 'inc' => array('Reserved seating', 'Set menu available', 'Champagne on arrival')),
				array('i' => 'briefcase', 't' => 'Corporate Brunches', 'd' => 'Start your workday the right way — a great team brunch with great coffee. We handle the logistics.', 'c' => '10–45 guests', 'inc' => array('A/V setup available', 'Custom menu planning', 'Batch brewing available')),
				array('i' => 'baby', 't' => 'Baby Showers', 'd' => 'Warm, beautiful, and stress-free. Our team will help you plan a lovely gathering for the guest of honor.', 'c' => 'Up to 30 guests', 'inc' => array('Custom decor theme', 'Custom cake coordination', 'Canapés & finger food')),
				array('i' => 'users', 't' => 'Reunions & Gatherings', 'd' => 'Long-overdue catch-ups deserve a great setting. Book our space for your group and let the conversation flow.', 'c' => '10–45 guests', 'inc' => array('Flexible layout', 'Family-style dining', 'Dietary requirements met')),
			);
			foreach ($eventTypes as $ev) : ?>
				<div class="bg-white rounded-2xl p-7 border border-border/50 shadow-sm hover:shadow-md transition-all hover:-translate-y-0.5">
					<div class="w-12 h-12 rounded-2xl bg-accent/10 flex items-center justify-center mb-5">
						<i data-lucide="<?php echo $ev['i']; ?>" class="w-6 h-6 text-accent"></i>
					</div>
					<span class="text-xs font-bold text-muted-foreground tracking-wider uppercase"><?php echo $ev['c']; ?></span>
					<h3 class="text-lg font-bold text-primary mt-1 mb-3"><?php echo $ev['t']; ?></h3>
					<p class="text-muted-foreground text-sm leading-relaxed mb-5"><?php echo $ev['d']; ?></p>
					<ul class="space-y-1.5">
						<?php foreach ($ev['inc'] as $item) : ?>
							<li class="flex items-center gap-2 text-xs text-muted-foreground">
								<i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-accent shrink-0"></i>
								<?php echo $item; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Packages -->
<section class="py-20 md:py-28 bg-muted/40">
	<div class="container mx-auto px-5 md:px-8">
		<div class="text-center mb-14">
			<p class="text-accent text-sm font-bold tracking-[0.2em] uppercase mb-3">Packages</p>
			<h2 class="text-3xl md:text-4xl font-bold text-primary">Pick your experience.</h2>
		</div>

		<div class="grid md:grid-cols-3 gap-6 max-w-4xl mx-auto">
			<?php 
			$packages = array(
				array('n' => 'Coffee & Cake', 'p' => 'Rs. 1,500 / person', 'm' => 'Minimum 10 guests', 'c' => 'border-border', 'f' => array('2 hours venue use', 'Unlimited coffee & tea', 'Cake slice per person', 'Standard setup')),
				array('n' => 'Full Celebration', 'p' => 'Rs. 2,800 / person', 'm' => 'Minimum 10 guests', 'c' => 'border-accent ring-2 ring-accent/20', 'b' => 'Most Popular', 'f' => array('3 hours venue use', 'Full brunch / lunch menu', 'Specialty coffee bar', 'Custom cake coordination', 'Decorations & florals')),
				array('n' => 'Private Dining', 'p' => 'Custom Quote', 'm' => 'Up to 20 guests', 'c' => 'border-primary', 'f' => array('4 hours exclusive use', 'Multi-course curated menu', 'Premium drinks package', 'Full custom decor', 'Photography setup')),
			);
			foreach ($packages as $pkg) : ?>
				<div class="bg-white rounded-3xl p-8 border <?php echo $pkg['c']; ?> relative flex flex-col h-full shadow-sm">
					<?php if (isset($pkg['b'])) : ?>
						<span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-primary text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider"><?php echo $pkg['b']; ?></span>
					<?php endif; ?>
					<h3 class="text-xl font-bold text-foreground mb-2"><?php echo $pkg['n']; ?></h3>
					<p class="text-primary font-bold text-2xl mb-1"><?php echo $pkg['p']; ?></p>
					<p class="text-muted-foreground text-xs mb-8"><?php echo $pkg['m']; ?></p>
					<ul class="space-y-4 mb-10 flex-grow">
						<?php foreach ($pkg['f'] as $feature) : ?>
							<li class="flex items-start gap-3 text-sm text-muted-foreground">
								<i data-lucide="check-circle-2" class="w-4 h-4 text-primary shrink-0 mt-0.5"></i>
								<?php echo $feature; ?>
							</li>
						<?php endforeach; ?>
					</ul>
					<button @click="document.getElementById('booking-form').scrollIntoView({behavior: 'smooth'}); document.getElementsByName('package')[0].value = '<?php echo $pkg['n']; ?>';" class="w-full py-3.5 rounded-xl font-bold transition-all bg-accent text-white hover:bg-accent/90">
						Select Package
					</button>
				</div>
<?php endforeach; ?>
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
			<p class="text-accent text-sm font-bold tracking-[0.2em] uppercase mb-3">Questions?</p>
			<h2 class="text-3xl md:text-4xl font-bold text-primary">Frequently asked</h2>
		</div>

		<div class="space-y-4">
			<?php 
			$faqs = array(
				array('q' => 'How far in advance should I book?', 'a' => 'We recommend booking at least 7 days in advance for smaller gatherings and 2–3 weeks for larger events. Peak dates fill up quickly.'),
				array('q' => 'Can I bring my own cake?', 'a' => 'You\'re welcome to bring your own cake — there\'s no corkage fee. We can also coordinate a custom cake through our partner bakery.'),
				array('q' => 'Do you accommodate dietary restrictions?', 'a' => 'Absolutely. We offer vegetarian, vegan, and gluten-free options across our menu. Just let us know in advance.'),
			);
			foreach ($faqs as $i => $faq) : ?>
				<div class="border border-border/60 rounded-2xl overflow-hidden bg-white">
					<button @click="openFaq = (openFaq === <?php echo $i; ?> ? null : <?php echo $i; ?>)"
							class="w-full flex items-center justify-between p-6 text-left hover:bg-muted/30 transition-colors">
						<span class="font-bold text-primary"><?php echo $faq['q']; ?></span>
						<i data-lucide="chevron-down" class="w-5 h-5 text-accent transition-transform" :class="openFaq === <?php echo $i; ?> ? 'rotate-180' : ''"></i>
					</button>
					<div x-show="openFaq === <?php echo $i; ?>" x-collapse>
						<div class="px-6 pb-6 text-muted-foreground leading-relaxed">
							<?php echo $faq['a']; ?>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
