<?php
$fallback_image = get_post_meta( get_the_ID(), '_jnb_hero_image', true );
$site_name      = get_bloginfo( 'name' );

if ( has_post_thumbnail() ) {
	$image = get_the_post_thumbnail_url( get_the_ID(), 'jnb-hero' );
} elseif ( $fallback_image ) {
	$image = $fallback_image;
} elseif ( ! empty( $args['image_url'] ) ) {
	$image = $args['image_url'];
} else {
	$image = jnbcoffee_setting( 'default_fallback' );
	if ( ! $image ) {
		$image = jnbcoffee_asset( isset( $args['image'] ) ? $args['image'] : 'hero.jpg' );
	}
}

$eyebrow   = get_post_meta( get_the_ID(), '_jnb_hero_eyebrow', true );
$subtitle  = get_post_meta( get_the_ID(), '_jnb_hero_subtitle', true );
$cta_label = get_post_meta( get_the_ID(), '_jnb_cta_label', true );
$cta_url   = get_post_meta( get_the_ID(), '_jnb_cta_url', true );

if ( ! $eyebrow ) {
	$eyebrow = isset( $args['eyebrow'] ) ? $args['eyebrow'] : get_the_title();
}
if ( ! $subtitle && isset( $args['subtitle'] ) ) {
	$subtitle = $args['subtitle'];
}
$alt_text = sprintf( jnbcoffee_design_setting( 'hero_alt_template', '%s at %s in Hetauda, Nepal' ), get_the_title(), $site_name );
if ( isset( $args['alt'] ) ) {
	$alt_text = $args['alt'];
}
?>
<section class="page-hero">
	<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $alt_text ); ?>" loading="eager" decoding="async" fetchpriority="high">
	<div class="page-hero-overlay"></div>
	<div class="jnb-container">
		<p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
		<?php if ( empty( $args['hide_title'] ) ) : ?>
		<h1><?php echo esc_html( get_the_title() ); ?></h1>
		<?php endif; ?>
		<?php if ( $subtitle ) : ?>
			<p><?php echo esc_html( $subtitle ); ?></p>
		<?php endif; ?>
		<?php if ( $cta_label && $cta_url ) : ?>
			<a class="button button-primary page-hero-button" href="<?php echo esc_url( $cta_url ); ?>"><?php echo esc_html( $cta_label ); ?></a>
		<?php endif; ?>
	</div>
</section>
