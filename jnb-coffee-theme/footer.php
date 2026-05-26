<?php
/**
 * The template for displaying the footer
 *
 * @package jnbcoffee
 */

$phone = get_theme_mod('jnbcoffee_phone', '+977 980-000-0000');
$email = get_theme_mod('jnbcoffee_email', 'hello@jnbcoffee.com.np');
$address = get_theme_mod('jnbcoffee_address', 'Kathmandu, Nepal');
$instagram = get_theme_mod('jnbcoffee_instagram', 'https://www.instagram.com/jnbcoffee/');
$facebook = get_theme_mod('jnbcoffee_facebook', 'https://www.facebook.com/jnbcoffee/');
$h_mon_fri = get_theme_mod('jnbcoffee_hours_mon_fri', '7:00 AM – 8:00 PM');
$h_sat = get_theme_mod('jnbcoffee_hours_sat', '8:00 AM – 9:00 PM');
$h_sun = get_theme_mod('jnbcoffee_hours_sun', '8:00 AM – 8:00 PM');
?>

<footer class="bg-accent text-white">
	<div class="bg-primary">
		<div class="container mx-auto px-5 md:px-8 py-10 flex flex-col md:flex-row items-center justify-between gap-5">
			<div>
				<h3 class="text-2xl md:text-3xl font-bold text-white mb-1 footer-cta-title"><?php echo esc_html( get_theme_mod( 'jnbcoffee_footer_cta_title', 'Ready for your next favorite cup?' ) ); ?></h3>
				<p class="text-white/80 footer-cta-desc"><?php echo esc_html( get_theme_mod( 'jnbcoffee_footer_cta_desc', 'Walk in any time or book ahead for your gathering.' ) ); ?></p>
			</div>
			<a href="<?php echo esc_url( jnbcoffee_get_page_link('events') ); ?>" class="bg-white text-primary hover:bg-white/90 rounded-full px-8 h-12 font-bold text-base shadow-lg shrink-0 flex items-center justify-center transition-all">
				<?php esc_html_e( 'Book Now', 'jnbcoffee' ); ?>
			</a>
		</div>
	</div>

	<div class="container mx-auto px-5 md:px-8 pt-16 pb-10">
		<div class="grid md:grid-cols-4 gap-12 mb-12">
			<div>
				<?php 
				$custom_logo_id = get_theme_mod( 'custom_logo' );
				$logo = wp_get_attachment_image_src( $custom_logo_id , 'full' );
				if ( has_custom_logo() && $logo ) {
					echo '<img src="' . esc_url( $logo[0] ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" class="h-16 w-auto mb-5" style="image-rendering: -webkit-optimize-contrast;">';
				} else {
					$fallback_logo = get_parent_theme_file_uri( 'images/logo.png' );
					echo '<img src="' . esc_url( $fallback_logo ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" class="h-16 w-auto mb-5" style="image-rendering: -webkit-optimize-contrast;" onerror="this.outerHTML=\'<h4 class=\\\'text-2xl font-bold mb-5\\\'>' . esc_html( get_bloginfo( 'name' ) ) . '</h4>\'">';
				}
				?>
				<p class="text-white/55 text-sm leading-relaxed mb-6">
					<?php esc_html_e( "Kathmandu's neighborhood coffee house blending Nepali warmth with modern specialty coffee culture.", 'jnbcoffee' ); ?>
				</p>
				<div class="flex gap-3">
					<?php if ( $instagram ) : ?>
					<a href="<?php echo esc_url( $instagram ); ?>" target="_blank" rel="noopener noreferrer"
						class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-primary transition-colors text-white"
						aria-label="<?php esc_attr_e( 'Follow us on Instagram', 'jnbcoffee' ); ?>">
						<i data-lucide="instagram" class="w-4 h-4"></i>
					</a>
					<?php endif; ?>
					<?php if ( $facebook ) : ?>
					<a href="<?php echo esc_url( $facebook ); ?>" target="_blank" rel="noopener noreferrer"
						class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-primary transition-colors text-white"
						aria-label="<?php esc_attr_e( 'Follow us on Facebook', 'jnbcoffee' ); ?>">
						<i data-lucide="facebook" class="w-4 h-4"></i>
					</a>
					<?php endif; ?>
				</div>
			</div>

			<div>
				<h4 class="text-xs font-bold tracking-[0.2em] uppercase text-rose-300 mb-6"><?php esc_html_e( 'Explore', 'jnbcoffee' ); ?></h4>
				<ul class="space-y-3 text-white/60 text-sm">
					<?php
					if ( has_nav_menu( 'footer' ) ) {
						wp_nav_menu( array(
							'theme_location' => 'footer',
							'container'      => false,
							'items_wrap'     => '%3$s',
							'walker'         => new JNBCoffee_Footer_Walker_Nav_Menu(),
						) );
					} else {
						?>
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-white transition-colors"><?php esc_html_e( 'Home', 'jnbcoffee' ); ?></a></li>
						<?php
					}
					?>
				</ul>
			</div>

			<div>
				<h4 class="text-xs font-bold tracking-[0.2em] uppercase text-rose-300 mb-6"><?php esc_html_e( 'Contact', 'jnbcoffee' ); ?></h4>
				<ul class="space-y-4 text-white/60 text-sm">
					<li class="flex items-start gap-3">
						<i data-lucide="map-pin" class="w-4 h-4 text-rose-300 shrink-0 mt-0.5"></i>
						<span class="contact-address"><?php echo esc_html( $address ); ?></span>
					</li>
					<li class="flex items-center gap-3">
						<i data-lucide="phone" class="w-4 h-4 text-rose-300 shrink-0"></i>
						<a href="tel:<?php echo esc_attr( str_replace( array(' ', '-'), '', $phone ) ); ?>" class="hover:text-white transition-colors contact-phone"><?php echo esc_html( $phone ); ?></a>
					</li>
					<li class="flex items-center gap-3">
						<i data-lucide="mail" class="w-4 h-4 text-rose-300 shrink-0"></i>
						<a href="mailto:<?php echo esc_attr( $email ); ?>" class="hover:text-white transition-colors contact-email"><?php echo esc_html( $email ); ?></a>
					</li>
				</ul>
			</div>

			<div>
				<h4 class="text-xs font-bold tracking-[0.2em] uppercase text-rose-300 mb-6"><?php esc_html_e( 'Opening Hours', 'jnbcoffee' ); ?></h4>
				<ul class="space-y-2.5 text-sm">
					<li class="flex justify-between text-white/60"><span><?php esc_html_e( 'Mon – Fri', 'jnbcoffee' ); ?></span><span><?php echo esc_html( $h_mon_fri ); ?></span></li>
					<li class="flex justify-between text-white/60"><span><?php esc_html_e( 'Saturday', 'jnbcoffee' ); ?></span><span><?php echo esc_html( $h_sat ); ?></span></li>
					<li class="flex justify-between text-white/60"><span><?php esc_html_e( 'Sunday', 'jnbcoffee' ); ?></span><span><?php echo esc_html( $h_sun ); ?></span></li>
					<li class="mt-4 pt-4 border-t border-white/10 flex items-center gap-2 text-green-400 text-sm font-medium">
						<span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
						<?php esc_html_e( 'Open now — walk on in', 'jnbcoffee' ); ?>
					</li>
				</ul>
			</div>
		</div>

		<div class="border-t border-white/10 pt-8 flex flex-col md:flex-row items-center justify-between gap-3 text-white/35 text-xs">
			<p>&copy; <?php echo date('Y'); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'jnbcoffee' ); ?></p>
		</div>
	</div>
</footer>

<button x-data="{ showTop: false }" 
		x-init="window.addEventListener('scroll', () => { showTop = window.scrollY > 400 })"
		x-show="showTop"
		x-transition:enter="transition ease-out duration-300"
		x-transition:enter-start="opacity-0 transform scale-75 translate-y-5"
		x-transition:enter-end="opacity-100 transform scale-100 translate-y-0"
		x-transition:leave="transition ease-in duration-200"
		x-transition:leave-start="opacity-100 transform scale-100 translate-y-0"
		x-transition:leave-end="opacity-0 transform scale-75 translate-y-5"
		@click="window.scrollTo({ top: 0, behavior: 'smooth' })"
		class="fixed bottom-6 right-6 z-50 w-11 h-11 rounded-full bg-primary text-white shadow-lg hover:shadow-xl hover:-translate-y-1 transition-transform flex items-center justify-center"
		aria-label="Back to top">
	<i data-lucide="arrow-up" class="w-5 h-5"></i>
</button>

<?php
/**
 * Footer Menu Walker
 */
class JNBCoffee_Footer_Walker_Nav_Menu extends Walker_Nav_Menu {
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$output .= '<li><a href="' . esc_url( $item->url ) . '" class="hover:text-white transition-colors">' . esc_html( $item->title ) . '</a></li>';
	}
}
?>

<?php wp_footer(); ?>
</body>
</html>
