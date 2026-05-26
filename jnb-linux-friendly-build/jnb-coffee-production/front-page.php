<?php
/**
 * Front page.
 *
 * @package jnbcoffee
 */
get_header();
$front_id = get_queried_object_id();
$hero = get_post_meta( $front_id, '_jnb_hero_image', true );
if ( ! $hero ) {
    $hero = jnbcoffee_setting( 'hero_image' );
}
if ( ! $hero ) {
    $hero = jnbcoffee_asset( 'hero.jpg' );
}
?>
<main id="primary">
	<section class="hero">
		<img src="<?php echo esc_url( $hero ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) . ' | ' . wp_strip_all_tags( jnbcoffee_setting( 'hero_title', 'Bold Flavors. Warm Connections.' ) ) ); ?>" loading="eager" decoding="async" fetchpriority="high" width="1408" height="768">
		<div class="hero-shade"></div>
		<div class="jnb-container hero-content reveal">
			<p class="eyebrow"><?php echo esc_html( jnbcoffee_setting( 'hero_eyebrow', 'Welcome to J&B Coffee' ) ); ?></p>
			<h1><?php echo nl2br( esc_html( jnbcoffee_setting( 'hero_title', "Bold Flavors.\nWarm Connections." ) ) ); ?></h1>
			<p class="speakable-summary"><?php echo esc_html( jnbcoffee_setting( 'hero_text', "Hetauda's warm neighborhood coffee house blending Nepali hospitality with specialty coffee culture." ) ); ?></p>
			<p class="hero-info"><?php echo esc_html( jnbcoffee_setting( 'address', 'Hetauda, Makwanpur, Nepal' ) ); ?> &middot; <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', jnbcoffee_setting( 'phone', '+977 984-5641441' ) ) ); ?>"><?php echo esc_html( jnbcoffee_setting( 'phone', '+977 984-5641441' ) ); ?></a></p>
			<div class="hero-actions">
				<a class="button button-primary" href="<?php echo esc_url( jnbcoffee_page_url( 'menu' ) ); ?>"><?php echo esc_html( jnbcoffee_design_setting( 'hero_btn_menu', 'Explore Menu' ) ); ?></a>
				<a class="button button-ghost" href="<?php echo esc_url( jnbcoffee_page_url( 'contact' ) ); ?>"><?php echo esc_html( jnbcoffee_design_setting( 'hero_btn_contact', 'Get in Touch' ) ); ?></a>
			</div>
		</div>
		<a class="scroll-cue" href="#story"><?php echo esc_html( jnbcoffee_design_setting( 'hero_scroll_text', 'Scroll' ) ); ?></a>
	</section>
	<section class="stats-band">
		<div class="jnb-container stats-grid">
			<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
				<div>
					<strong><?php echo esc_html( jnbcoffee_setting( "stat_{$i}_number", array( '5+', '40+', '10K+', '100%' )[ $i - 1 ] ) ); ?></strong>
					<span><?php echo esc_html( jnbcoffee_setting( "stat_{$i}_label", array( 'Years Brewing', 'Menu Items', 'Happy Guests', 'Local Love' )[ $i - 1 ] ) ); ?></span>
				</div>
			<?php endfor; ?>
		</div>
	</section>
	<section class="split-section" id="story">
		<div class="jnb-container split-grid">
			<div class="section-copy reveal">
				<p class="eyebrow color-accent"><?php echo esc_html( jnbcoffee_setting( 'story_section_eyebrow', 'Our Story' ) ); ?></p>
				<h2><?php echo esc_html( jnbcoffee_setting( 'story_section_title', 'Best coffee shop in Hetauda | where every cup tells a story' ) ); ?></h2>
				<p><?php echo esc_html( jnbcoffee_setting( 'story_section_text', "J&B Coffee in Hetauda was born from a simple belief: the best moments in life happen over a great cup. We blend Nepal's rich hospitality with modern specialty coffee." ) ); ?></p>
				<p><?php echo esc_html( jnbcoffee_setting( 'story_section_text_2', "Every corner features local art, every brew reflects our passion for quality, and every visit feels like home. Come experience the best coffee in Hetauda at J&B Coffee." ) ); ?></p>
				<a class="text-link" href="<?php echo esc_url( jnbcoffee_page_url( 'story' ) ); ?>"><?php echo esc_html( jnbcoffee_design_setting( 'story_read_more', 'Read the story' ) ); ?></a>
			</div>
			<div class="image-stack reveal">
				<img src="<?php echo esc_url( jnbcoffee_setting( 'story_image', jnbcoffee_asset( 'ambiance.jpg' ) ) ); ?>" alt="<?php echo esc_attr( jnbcoffee_setting( 'story_image_alt', 'Inside J&B Coffee' ) ); ?>" loading="eager" decoding="async" width="1408" height="768">
				<div class="rating-card" aria-label="<?php echo esc_attr( jnbcoffee_setting( 'home_rating', '4.9' ) . ' out of 5 stars' ); ?>"><strong><?php echo esc_html( jnbcoffee_setting( 'home_rating', '4.9' ) ); ?></strong><span aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span><small><?php echo esc_html( jnbcoffee_setting( 'home_rating_label', 'Hetauda top-rated cafe | loved by 10,000+ guests' ) ); ?></small></div>
			</div>
		</div>
	</section>
	<?php get_template_part( 'template-parts/section', 'menu' ); ?>
	<?php get_template_part( 'template-parts/section', 'gallery' ); ?>
	<?php get_template_part( 'template-parts/section', 'ambiance' ); ?>
	<?php get_template_part( 'template-parts/section', 'reviews' ); ?>

	<?php get_template_part( 'template-parts/section', 'team' ); ?>
	<?php get_template_part( 'template-parts/section', 'faq' ); ?>
	<?php get_template_part( 'template-parts/section', 'contact' ); ?>
	<?php get_template_part( 'template-parts/section', 'blogs' ); ?>
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); if ( trim( get_the_content() ) ) : ?>
		<section class="wp-content jnb-container"><?php the_content(); ?></section>
	<?php endif; endwhile; endif; ?>
</main>
<?php get_footer(); ?>
