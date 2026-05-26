<?php
$brand    = jnbcoffee_setting( 'brand_name', 'J&B Coffee' );
$location = jnbcoffee_setting( 'seo_location', 'Hetauda, Nepal' );
$images   = array();
for ( $i = 1; $i <= 6; $i++ ) {
	$url = jnbcoffee_setting( 'gallery_img_' . $i, '' );
	if ( $url && filter_var( $url, FILTER_VALIDATE_URL ) ) {
		$images[] = $url;
	}
}
if ( empty( $images ) ) {
	$fallback_url = jnbcoffee_setting( 'default_fallback', jnbcoffee_asset( 'ambiance.jpg' ) );
	for ( $i = 1; $i <= 6; $i++ ) {
		$images[] = $fallback_url;
	}
}
?>
<?php if ( ! empty( $images ) ) : $sg = array( '@context' => 'https://schema.org', '@type' => 'ImageGallery', 'name' => $brand . ' Gallery', 'description' => jnbcoffee_design_setting( 'gallery_section_text', 'Photo gallery of ' . $brand . ' in ' . $location ), 'url' => home_url( '/' ), 'image' => array_map( function( $u ) use ( $brand ) { return array( '@type' => 'ImageObject', 'url' => $u, 'caption' => $brand . ' gallery' ); }, $images ) ); if ( count( $images ) > 6 ) $sg['associatedMedia'] = array_slice( $images, 0, 20 ); ?>
<script type="application/ld+json"><?php echo wp_json_encode( $sg, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
<?php endif; ?>
<section class="gallery-section">
	<div class="jnb-container">
		<div class="section-heading reveal">
			<p class="eyebrow color-accent"><?php echo esc_html( jnbcoffee_design_setting( 'gallery_section_eyebrow', 'Gallery' ) ); ?></p>
			<h2><?php echo esc_html( jnbcoffee_design_setting( 'gallery_section_title', 'J&B Coffee Hetauda | cafe, drinks & vibes in pictures' ) ); ?></h2>
			<p><?php echo esc_html( jnbcoffee_design_setting( 'gallery_section_text', 'A visual tour of Hetauda best specialty coffee shop: our drinks, homemade cakes, cozy ambiance, events, and the community that makes J&B Coffee special.' ) ); ?></p>
		</div>
		<?php if ( empty( $images ) ) : ?>
			<div class="gallery-empty">
				<span class="gallery-empty-icon">
					<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
				</span>
				<p><?php echo esc_html( jnbcoffee_design_setting( 'gallery_empty_text', 'No gallery images yet. Check back soon!' ) ); ?></p>
			</div>
		<?php else : ?>
			<div class="gallery-set-grid">
				<?php foreach ( $images as $index => $img_url ) : ?>
					<article class="gallery-set-card reveal">
						<div class="gallery-set-media">
							<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( sprintf( __( 'Gallery image %d | %s', 'jnbcoffee' ), $index + 1, $brand ) ); ?>" width="800" height="500" loading="lazy" decoding="async" onerror="this.nextElementSibling.style.display='flex'">
							<span class="gallery-set-placeholder">
								<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
							</span>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
