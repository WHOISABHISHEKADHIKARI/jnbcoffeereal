<?php
/**
 * Footer.
 *
 * @package jnbcoffee
 */
?>
<footer class="site-footer">
	<section class="footer-cta">
		<div class="jnb-container footer-cta-inner">
			<div>
				<h2><?php echo esc_html( jnbcoffee_setting( 'footer_title', 'Ready for your next favorite cup?' ) ); ?></h2>
				<p><?php echo esc_html( jnbcoffee_setting( 'footer_text', 'Walk in any time or book ahead for your gathering.' ) ); ?></p>
			</div>
			<a class="button button-light" href="<?php echo esc_url( jnbcoffee_page_url( 'contact' ) ); ?>"><?php echo esc_html( jnbcoffee_design_setting( 'footer_cta_text', 'Get in Touch' ) ); ?></a>
		</div>
	</section>
	<div class="jnb-container footer-grid">
		<div>
			<?php
			$footer_logo_url = jnbcoffee_setting( 'footer_logo' );
			if ( $footer_logo_url ) : ?>
				<img class="footer-logo" src="<?php echo esc_url( $footer_logo_url ); ?>" alt="<?php echo esc_attr( jnbcoffee_setting( 'brand_name', 'J&B Coffee' ) ); ?>" width="120" height="68" loading="eager" decoding="async">
			<?php
			else :
				$logo_id = get_theme_mod( 'custom_logo' );
				$use_logo = false;
				if ( $logo_id && wp_attachment_is_image( $logo_id ) ) {
					$meta = wp_get_attachment_metadata( $logo_id );
					if ( $meta && ! empty( $meta['file'] ) ) {
						$upload_dir = wp_upload_dir();
						if ( file_exists( $upload_dir['basedir'] . '/' . $meta['file'] ) ) {
							$use_logo = true;
						}
					}
				}
				if ( $use_logo ) :
					echo wp_get_attachment_image( $logo_id, 'full', false, array( 'class' => 'footer-logo', 'alt' => get_bloginfo( 'name' ), 'loading' => 'eager', 'decoding' => 'async' ) );
				else : ?>
					<img class="footer-logo" src="<?php echo esc_url( jnbcoffee_asset( 'logo.png' ) ); ?>" alt="<?php echo esc_attr( jnbcoffee_setting( 'brand_name', 'J&B Coffee' ) ); ?>" width="120" height="68" loading="eager" decoding="async">
				<?php endif;
			endif; ?>
			<p><?php echo esc_html( get_bloginfo( 'description' ) ? get_bloginfo( 'description' ) : jnbcoffee_design_setting( 'footer_description', "Hetauda's warm neighborhood coffee house blending Nepali hospitality with modern specialty coffee culture." ) ); ?></p>
			<div class="socials">
				<a href="<?php echo esc_url( jnbcoffee_setting( 'instagram', '#' ) ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Follow us on Instagram', 'jnbcoffee' ); ?>"><?php echo esc_html( jnbcoffee_setting( 'footer_instagram_label', 'Instagram' ) ); ?></a>
				<a href="<?php echo esc_url( jnbcoffee_setting( 'facebook', '#' ) ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Follow us on Facebook', 'jnbcoffee' ); ?>"><?php echo esc_html( jnbcoffee_setting( 'footer_facebook_label', 'Facebook' ) ); ?></a>
			</div>
		</div>
		<div>
			<h3><?php echo esc_html( jnbcoffee_setting( 'footer_explore_heading', 'Explore' ) ); ?></h3>
			<nav aria-label="<?php esc_attr_e( 'Footer navigation', 'jnbcoffee' ); ?>"><?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'fallback_cb' => 'jnbcoffee_nav_fallback', 'menu_class' => 'footer-menu' ) ); ?></nav>
		</div>
		<div>
			<h3><?php echo esc_html( jnbcoffee_setting( 'footer_contact_heading', 'Contact' ) ); ?></h3>
			<p><?php echo nl2br( esc_html( jnbcoffee_setting( 'address', 'Hetauda, Makwanpur, Nepal' ) ) ); ?></p>
			<p><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', jnbcoffee_setting( 'phone', '+977 984-5641441' ) ) ); ?>"><?php echo esc_html( jnbcoffee_setting( 'phone', '+977 984-5641441' ) ); ?></a></p>
			<p><a href="mailto:<?php echo esc_attr( jnbcoffee_setting( 'email', 'coffeeshop.htd@gmail.com' ) ); ?>"><?php echo esc_html( jnbcoffee_setting( 'email', 'coffeeshop.htd@gmail.com' ) ); ?></a></p>
		</div>
		<div>
			<h3><?php echo esc_html( jnbcoffee_setting( 'footer_hours_heading', 'Opening Hours' ) ); ?></h3>
			<p><?php echo esc_html( jnbcoffee_setting( 'hours_weekdays', 'Every day: 7:00 AM - 8:00 PM' ) ); ?></p>
		</div>
	</div>
	<div class="jnb-container">
		<?php jnbcoffee_render_internal_link_map( 'footer' ); ?>
	</div>
	<div class="jnb-container footer-bottom">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( jnbcoffee_setting( 'brand_name', 'J&B Coffee' ) ); ?>.</p>
	</div>
	<div class="jnb-container footer-dev">
		<p style="margin:6px 0;font-size:0.8rem;"><?php echo esc_html( jnbcoffee_design_setting( 'footer_dev_text', 'Developed by' ) ); ?> <a href="https://abhishekadhikari.com/" rel="external nofollow noopener" style="color:var(--jnb-accent);text-decoration:underline;font-weight:bold;">Abhishek Adhikari</a></p>
	</div>
</footer>
<button class="jnb-back-to-top" type="button" data-jnb-back-to-top aria-label="<?php esc_attr_e( 'Back to top', 'jnbcoffee' ); ?>">
	<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>
</button>
<?php wp_footer(); ?>
</body>
</html>
