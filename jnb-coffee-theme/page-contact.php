<?php
/**
 * Template Name: Contact Page
 *
 * @package jnbcoffee
 */

get_header(); ?>

<!-- PAGE HERO -->
<?php jnbcoffee_page_hero(
	'Say Hello', 
	'Contact Us', 
	'Have a question, feedback, or just want to say hi? We\'d love to hear from you.',
	'ambiance.png'
); ?>

<!-- Contact Info + Form -->
<section class="py-20 md:py-28">
	<div class="container mx-auto px-5 md:px-8">
		<div class="grid md:grid-cols-2 gap-16 max-w-5xl mx-auto">

			<!-- Left: Info -->
			<div>
				<p class="text-accent text-sm font-bold tracking-[0.2em] uppercase mb-3"><?php esc_html_e( 'Find Us', 'jnbcoffee' ); ?></p>
				<h2 class="text-3xl md:text-4xl font-bold text-primary mb-8"><?php esc_html_e( "We're easy to reach.", 'jnbcoffee' ); ?></h2>

				<?php 
				$phone = get_theme_mod('jnbcoffee_phone', '+977 980-000-0000');
				$email = get_theme_mod('jnbcoffee_email', 'hello@jnbcoffee.com.np');
				$address = get_theme_mod('jnbcoffee_address', 'Kathmandu, Nepal');
				$instagram = get_theme_mod('jnbcoffee_instagram', 'https://www.instagram.com/jnbcoffee/');
				$facebook = get_theme_mod('jnbcoffee_facebook', 'https://www.facebook.com/jnbcoffee/');
				$h_mon_fri = get_theme_mod('jnbcoffee_hours_mon_fri', '7:00 AM – 8:00 PM');
				$h_sat = get_theme_mod('jnbcoffee_hours_sat', '8:00 AM – 9:00 PM');
				$h_sun = get_theme_mod('jnbcoffee_hours_sun', '8:00 AM – 8:00 PM');
				?>

				<div class="space-y-7">
					<div class="flex gap-5">
						<div class="w-11 h-11 rounded-2xl bg-primary/10 flex items-center justify-center shrink-0">
							<i data-lucide="map-pin" class="w-5 h-5 text-primary"></i>
						</div>
						<div>
							<h3 class="font-bold text-foreground mb-1"><?php esc_html_e( 'Our Location', 'jnbcoffee' ); ?></h3>
							<p class="text-muted-foreground text-sm leading-relaxed contact-address"><?php echo esc_html($address); ?></p>
							<a href="https://maps.google.com" target="_blank" rel="noopener noreferrer"
								class="text-primary text-sm font-semibold mt-2 inline-block hover:underline">
								<?php esc_html_e( 'Open in Google Maps', 'jnbcoffee' ); ?> →
							</a>
						</div>
					</div>

					<div class="flex gap-5">
						<div class="w-11 h-11 rounded-2xl bg-primary/10 flex items-center justify-center shrink-0">
							<i data-lucide="phone" class="w-5 h-5 text-primary"></i>
						</div>
						<div>
							<h3 class="font-bold text-foreground mb-1"><?php esc_html_e( 'Phone', 'jnbcoffee' ); ?></h3>
							<a href="tel:<?php echo esc_attr( str_replace( array(' ', '-'), '', $phone ) ); ?>" class="text-muted-foreground text-sm hover:text-primary transition-colors contact-phone"><?php echo esc_html($phone); ?></a>
							<p class="text-muted-foreground text-xs mt-1"><?php esc_html_e( 'Mon–Sun, 7:00 AM – 8:00 PM', 'jnbcoffee' ); ?></p>
						</div>
					</div>

					<div class="flex gap-5">
						<div class="w-11 h-11 rounded-2xl bg-primary/10 flex items-center justify-center shrink-0">
							<i data-lucide="mail" class="w-5 h-5 text-primary"></i>
						</div>
						<div>
							<h3 class="font-bold text-foreground mb-1"><?php esc_html_e( 'Email', 'jnbcoffee' ); ?></h3>
							<a href="mailto:<?php echo esc_attr($email); ?>" class="text-muted-foreground text-sm hover:text-primary transition-colors contact-email"><?php echo esc_html($email); ?></a>
							<p class="text-muted-foreground text-xs mt-1"><?php esc_html_e( 'We reply within 24 hours', 'jnbcoffee' ); ?></p>
						</div>
					</div>

					<div class="flex gap-5">
						<div class="w-11 h-11 rounded-2xl bg-primary/10 flex items-center justify-center shrink-0">
							<i data-lucide="clock" class="w-5 h-5 text-primary"></i>
						</div>
						<div>
							<h3 class="font-bold text-foreground mb-2"><?php esc_html_e( 'Opening Hours', 'jnbcoffee' ); ?></h3>
							<div class="space-y-1 text-sm text-muted-foreground">
								<div class="flex justify-between gap-8"><span><?php esc_html_e( 'Mon – Fri', 'jnbcoffee' ); ?></span><span><?php echo esc_html($h_mon_fri); ?></span></div>
								<div class="flex justify-between gap-8"><span><?php esc_html_e( 'Saturday', 'jnbcoffee' ); ?></span><span><?php echo esc_html($h_sat); ?></span></div>
								<div class="flex justify-between gap-8"><span><?php esc_html_e( 'Sunday', 'jnbcoffee' ); ?></span><span><?php echo esc_html($h_sun); ?></span></div>
							</div>
						</div>
					</div>

					<div class="flex gap-5">
						<div class="w-11 h-11 rounded-2xl bg-primary/10 flex items-center justify-center shrink-0">
							<i data-lucide="message-circle" class="w-5 h-5 text-primary"></i>
						</div>
						<div>
							<h3 class="font-bold text-foreground mb-2"><?php esc_html_e( 'Follow Us', 'jnbcoffee' ); ?></h3>
							<div class="flex gap-3">
								<a href="<?php echo esc_url($instagram); ?>" target="_blank" rel="noopener noreferrer"
									class="flex items-center gap-2 text-sm text-muted-foreground hover:text-primary transition-colors font-medium">
									<i data-lucide="instagram" class="w-4 h-4"></i> <?php esc_html_e( 'Instagram', 'jnbcoffee' ); ?>
								</a>
								<a href="<?php echo esc_url($facebook); ?>" target="_blank" rel="noopener noreferrer"
									class="flex items-center gap-2 text-sm text-muted-foreground hover:text-primary transition-colors font-medium">
									<i data-lucide="facebook" class="w-4 h-4"></i> <?php esc_html_e( 'Facebook', 'jnbcoffee' ); ?>
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Right: Form -->
			<div x-data="{ submitted: <?php echo isset($_GET['submitted']) && $_GET['submitted'] === 'success' ? 'true' : 'false'; ?> }">
				<p class="text-primary text-sm font-bold tracking-[0.2em] uppercase mb-3"><?php esc_html_e( 'Send a Message', 'jnbcoffee' ); ?></p>
				<h2 class="text-3xl md:text-4xl font-bold text-foreground mb-8"><?php esc_html_e( 'Get in touch.', 'jnbcoffee' ); ?></h2>

				<div x-show="submitted" x-transition class="bg-green-50 border border-green-200 rounded-2xl p-10 text-center h-full flex flex-col items-center justify-center">
					<i data-lucide="check-circle-2" class="w-14 h-14 text-green-500 mb-4"></i>
					<h3 class="text-2xl font-bold text-green-800 mb-2"><?php esc_html_e( 'Message Sent!', 'jnbcoffee' ); ?></h3>
					<p class="text-green-700"><?php esc_html_e( "Thanks for reaching out! Your message has been sent to jagadish.bidari29@gmail.com. We'll get back to you within 24 hours.", 'jnbcoffee' ); ?></p>
					<button @click="submitted = false; window.history.replaceState({}, '', window.location.pathname);" class="mt-6 text-primary font-bold hover:underline"><?php esc_html_e( 'Send another message', 'jnbcoffee' ); ?></button>
				</div>

				<form x-show="!submitted" method="POST" class="space-y-4">
					<input type="hidden" name="jnb_action" value="contact_form">
					<?php wp_nonce_field( 'jnb_contact_nonce', 'jnb_nonce' ); ?>
					
					<div class="grid sm:grid-cols-2 gap-4">
						<div class="space-y-2">
							<label class="text-sm font-bold text-foreground ml-1"><?php esc_html_e( 'Name', 'jnbcoffee' ); ?></label>
							<input type="text" name="name" required placeholder="<?php esc_attr_e( 'Your name', 'jnbcoffee' ); ?>" class="w-full px-5 py-4 rounded-xl border border-border bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
						</div>
						<div class="space-y-2">
							<label class="text-sm font-bold text-foreground ml-1"><?php esc_html_e( 'Email', 'jnbcoffee' ); ?></label>
							<input type="email" name="email" required placeholder="<?php esc_attr_e( 'Your email', 'jnbcoffee' ); ?>" class="w-full px-5 py-4 rounded-xl border border-border bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
						</div>
					</div>
					<div class="space-y-2">
						<label class="text-sm font-bold text-foreground ml-1"><?php esc_html_e( 'Subject', 'jnbcoffee' ); ?></label>
						<input type="text" name="subject" required placeholder="<?php esc_attr_e( 'How can we help?', 'jnbcoffee' ); ?>" class="w-full px-5 py-4 rounded-xl border border-border bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
					</div>
					<div class="space-y-2">
						<label class="text-sm font-bold text-foreground ml-1"><?php esc_html_e( 'Message', 'jnbcoffee' ); ?></label>
						<textarea name="message" required rows="5" placeholder="<?php esc_attr_e( 'Tell us more...', 'jnbcoffee' ); ?>" class="w-full px-5 py-4 rounded-xl border border-border bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all resize-none"></textarea>
					</div>
					<button type="submit" class="w-full bg-primary hover:bg-primary/85 text-white font-bold py-4 rounded-xl shadow-lg shadow-primary/20 transition-all hover:-translate-y-0.5 mt-2">
						<?php esc_html_e( 'Send Message', 'jnbcoffee' ); ?>
					</button>
				</form>
			</div>

		</div>
	</div>
</section>

<?php get_footer(); ?>
