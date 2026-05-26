<?php
/*
Template Name: Events
*/
get_header();

$event_cards = array();
for ( $i = 1; $i <= 5; $i++ ) {
	$heading = jnbcoffee_setting( 'event_type_' . $i . '_heading' );
	if ( ! $heading ) {
		continue;
	}
	$items = array_filter( array_map( 'trim', explode( "\n", jnbcoffee_setting( 'event_type_' . $i . '_items', '' ) ) ) );
	$event_cards[] = array(
		'heading'  => $heading,
		'capacity' => jnbcoffee_setting( 'event_type_' . $i . '_capacity' ),
		'text'     => jnbcoffee_setting( 'event_type_' . $i . '_text' ),
		'items'    => $items,
	);
}

$package_cards = array();
for ( $i = 1; $i <= 3; $i++ ) {
	$heading = jnbcoffee_setting( 'package_' . $i . '_heading' );
	if ( ! $heading ) {
		continue;
	}
	$items = array_filter( array_map( 'trim', explode( "\n", jnbcoffee_setting( 'package_' . $i . '_items', '' ) ) ) );
	$package_cards[] = array(
		'heading' => $heading,
		'badge'   => jnbcoffee_setting( 'package_' . $i . '_badge' ),
		'price'   => jnbcoffee_setting( 'package_' . $i . '_price' ),
		'min'     => jnbcoffee_setting( 'package_' . $i . '_min' ),
		'items'   => $items,
	);
}
?>
<main id="primary">
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part(
			'template-parts/page',
			'hero',
			array(
				'image_url' => jnbcoffee_setting( 'hero_image_events' ),
				'eyebrow'   => jnbcoffee_setting( 'event_eyebrow', 'What We Host' ),
				'subtitle'  => get_the_excerpt() ?: jnbcoffee_setting( 'event_page_subtitle', 'Birthdays, private dining, corporate brunches, and warm gatherings hosted with J&B Coffee hospitality.' ),
				'image'     => 'events.jpg',
				'alt'       => jnbcoffee_setting( 'event_hero_alt', 'Celebration setup at J&B Coffee in Hetauda' ),
			)
		);
	endwhile;
	?>

	<section class="event-types-section split-section">
		<div class="jnb-container">
			<div class="section-heading reveal">
				<span class="jnb-eyebrow" style="color:var(--jnb-primary)"><?php echo esc_html( jnbcoffee_setting( 'event_eyebrow', 'What We Host' ) ); ?></span>
				<h2><?php echo esc_html( jnbcoffee_setting( 'event_section_title', 'Every occasion, done beautifully.' ) ); ?></h2>
				<p><?php echo esc_html( jnbcoffee_setting( 'event_section_text', 'Choose the gathering style that fits your moment. We help with setup, coffee, cakes, food, and service details.' ) ); ?></p>
			</div>
			<div class="events-grid events-grid-3">
				<?php foreach ( $event_cards as $card ) : ?>
				<article class="event-type-card reveal">
					<?php if ( $card['capacity'] ) : ?>
						<span><?php echo esc_html( $card['capacity'] ); ?></span>
					<?php endif; ?>
					<h3><?php echo esc_html( $card['heading'] ); ?></h3>
					<?php if ( $card['text'] ) : ?>
						<p><?php echo esc_html( $card['text'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $card['items'] ) ) : ?>
					<ul>
						<?php foreach ( $card['items'] as $item ) : ?>
							<li><?php echo esc_html( $item ); ?></li>
						<?php endforeach; ?>
					</ul>
					<?php endif; ?>
				</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="split-section">
		<div class="jnb-container">
			<div class="section-heading reveal">
				<span class="jnb-eyebrow" style="color:var(--jnb-primary)"><?php echo esc_html( jnbcoffee_setting( 'package_eyebrow', 'Packages' ) ); ?></span>
				<h2><?php echo esc_html( jnbcoffee_setting( 'package_section_title', 'Pick your experience.' ) ); ?></h2>
			</div>
			<div class="events-grid events-grid-3">
				<?php foreach ( $package_cards as $card ) : ?>
				<article class="events-card pricing-card<?php echo $card['badge'] ? ' events-card-featured' : ''; ?> reveal">
					<?php if ( $card['badge'] ) : ?>
						<span class="events-card-badge"><?php echo esc_html( $card['badge'] ); ?></span>
					<?php endif; ?>
					<h3><?php echo esc_html( $card['heading'] ); ?></h3>
					<?php if ( $card['price'] ) : ?>
						<strong><?php echo esc_html( $card['price'] ); ?></strong>
					<?php endif; ?>
					<?php if ( $card['min'] ) : ?>
						<p class="events-card-min"><?php echo esc_html( $card['min'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $card['items'] ) ) : ?>
					<ul class="events-card-list">
						<?php foreach ( $card['items'] as $item ) : ?>
							<li><?php echo esc_html( $item ); ?></li>
						<?php endforeach; ?>
					</ul>
					<?php endif; ?>
				</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="form-section" id="event-booking">
		<div class="jnb-container form-grid">
			<div class="section-copy reveal">
				<p class="eyebrow color-accent"><?php echo esc_html( jnbcoffee_setting( 'booking_eyebrow', 'Reserve Your Date' ) ); ?></p>
				<h2><?php echo esc_html( jnbcoffee_setting( 'booking_section_title', 'Book an Event' ) ); ?></h2>
				<p><?php echo esc_html( jnbcoffee_setting( 'booking_section_text', 'Send your preferred date and guest count. We will confirm availability and suggest the best package for your celebration.' ) ); ?></p>
			</div>
			<?php get_template_part( 'template-parts/form', 'inquiry', array( 'type' => 'event_booking' ) ); ?>
		</div>
	</section>

	<?php get_template_part( 'template-parts/section', 'faq' ); ?>
</main>
<?php get_footer(); ?>
