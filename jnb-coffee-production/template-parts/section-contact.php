<?php
$contact_img = jnbcoffee_setting( 'contact_image', '' );
$map_url     = jnbcoffee_setting( 'google_map_url', '' );
$ig_url      = jnbcoffee_setting( 'instagram', '' );
$fb_url      = jnbcoffee_setting( 'facebook', '' );
$compact     = ! empty( $args['compact'] );
?>
<<?php echo $compact ? 'div' : 'section'; ?> class="<?php echo esc_attr( $compact ? 'contact-section-compact' : 'contact-section' ); ?>">
	<?php if ( ! $compact ) : ?><div class="jnb-container"><?php endif; ?>
		<div class="section-heading reveal">
			<p class="eyebrow color-accent"><?php echo esc_html( jnbcoffee_setting( 'contact_section_eyebrow', 'Find Us' ) ); ?></p>
			<h2><?php echo esc_html( jnbcoffee_setting( 'contact_section_title', 'Come visit us' ) ); ?></h2>
		</div>
		<?php if ( $contact_img ) : ?>
		<div class="contact-image-wrap reveal" style="margin-bottom:2rem;text-align:center;">
			<img src="<?php echo esc_url( $contact_img ); ?>" alt="<?php echo esc_attr( jnbcoffee_setting( 'brand_name', 'J&B Coffee' ) . ' ' . __( 'location', 'jnbcoffee' ) ); ?>" width="800" height="500" style="max-width:100%;border-radius:14px;box-shadow:0 8px 30px rgba(0,0,0,.08);">
		</div>
		<?php endif; ?>
		<div class="contact-cards">
			<article class="contact-card reveal">
				<span class="contact-card-icon" aria-hidden="true">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
				</span>
				<div>
					<h3><?php echo esc_html( jnbcoffee_setting( 'contact_heading_location', 'Our Location' ) ); ?></h3>
					<p><?php echo nl2br( esc_html( jnbcoffee_setting( 'address', 'Hetauda, Makwanpur, Nepal' ) ) ); ?></p>
				</div>
			</article>
			<article class="contact-card reveal">
				<span class="contact-card-icon" aria-hidden="true">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
				</span>
				<div>
					<h3><?php echo esc_html( jnbcoffee_setting( 'contact_heading_hours', 'Opening Hours' ) ); ?></h3>
					<p><?php echo esc_html( jnbcoffee_setting( 'hours_weekdays', 'Every day: 7:00 AM - 8:00 PM' ) ); ?></p>
				</div>
			</article>
			<article class="contact-card reveal">
				<span class="contact-card-icon" aria-hidden="true">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
				</span>
				<div>
					<h3><?php echo esc_html( jnbcoffee_setting( 'contact_heading_touch', 'Get in Touch' ) ); ?></h3>
					<p><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', jnbcoffee_setting( 'phone', '+977 984-5641441' ) ) ); ?>"><?php echo esc_html( jnbcoffee_setting( 'phone', '+977 984-5641441' ) ); ?></a></p>
					<p><a href="mailto:<?php echo esc_attr( jnbcoffee_setting( 'email', 'coffeeshop.htd@gmail.com' ) ); ?>"><?php echo esc_html( jnbcoffee_setting( 'email', 'coffeeshop.htd@gmail.com' ) ); ?></a></p>
				</div>
			</article>
		</div>
		<?php if ( $map_url && filter_var( $map_url, FILTER_VALIDATE_URL ) ) : ?>
		<div class="contact-map reveal" style="margin-top:2rem;">
			<iframe src="<?php echo esc_url( $map_url ); ?>" width="100%" height="400" style="border:0;border-radius:14px;box-shadow:0 8px 30px rgba(0,0,0,.08);" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade" sandbox="allow-scripts allow-same-origin allow-presentation" title="<?php esc_attr_e( 'J&B Coffee location on Google Maps', 'jnbcoffee' ); ?>"></iframe>
		</div>
		<?php endif; ?>
		<?php if ( $ig_url && $ig_url !== '#' && filter_var( $ig_url, FILTER_VALIDATE_URL ) ) : ?>
		<div class="contact-socials reveal" style="margin-top:1.5rem;text-align:center;">
			<a href="<?php echo esc_url( $ig_url ); ?>" target="_blank" rel="noopener" class="jnb-btn-secondary" style="display:inline-flex;align-items:center;gap:8px;margin:0 6px;"><?php echo esc_html( jnbcoffee_design_setting( 'contact_social_instagram', 'Follow on Instagram' ) ); ?></a>
			<?php if ( $fb_url && $fb_url !== '#' && filter_var( $fb_url, FILTER_VALIDATE_URL ) ) : ?>
			<a href="<?php echo esc_url( $fb_url ); ?>" target="_blank" rel="noopener" class="jnb-btn-secondary" style="display:inline-flex;align-items:center;gap:8px;margin:0 6px;"><?php echo esc_html( jnbcoffee_design_setting( 'contact_social_facebook', 'Follow on Facebook' ) ); ?></a>
			<?php endif; ?>
		</div>
		<?php endif; ?>
	<?php if ( ! $compact ) : ?></div><?php endif; ?>
</<?php echo $compact ? 'div' : 'section'; ?>>
