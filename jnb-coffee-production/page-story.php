<?php
/*
Template Name: J&B Story
*/
get_header();
?>
<main id="primary">
	<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/page', 'hero', array( 'image_url' => jnbcoffee_setting( 'hero_image_story' ), 'eyebrow' => jnbcoffee_design_setting( 'story_hero_eyebrow', 'Our Story' ), 'subtitle' => jnbcoffee_design_setting( 'story_hero_subtitle', 'How J&B Coffee became Hetauda favorite coffee shop | a story of Nepali warmth and specialty coffee.' ), 'alt' => jnbcoffee_design_setting( 'story_hero_alt', 'Inside J&B Coffee in Hetauda | warm lighting and cozy seating' ) ) ); ?>
	<section class="split-section">
		<div class="jnb-container split-grid">
			<div class="wp-content"><?php the_content(); ?></div>
		</div>
	</section>
	<section class="timeline-section">
		<div class="jnb-container">
			<div class="section-copy reveal" style="text-align:center;margin-bottom:3rem">
				<p class="eyebrow color-accent"><?php echo esc_html( jnbcoffee_setting( 'story_timeline_eyebrow', 'Our Journey' ) ); ?></p>
				<h2><?php echo esc_html( jnbcoffee_setting( 'story_timeline_title', 'The story behind the brew' ) ); ?></h2>
			</div>
			<div class="timeline">
				<div class="timeline-item reveal">
					<span class="timeline-year"><?php echo esc_html( jnbcoffee_setting( 'story_timeline_year_1', '2019' ) ); ?></span>
					<div class="timeline-content">
						<h3><?php echo esc_html( jnbcoffee_setting( 'story_timeline_heading_1', 'The Beginning' ) ); ?></h3>
						<p><?php echo esc_html( jnbcoffee_setting( 'story_timeline_text_1', 'Two friends, Jaya and Bikash, turned a shared obsession with great coffee into a tiny 12-seat cafe in Thamel. Word spread faster than they could brew.' ) ); ?></p>
					</div>
				</div>
				<div class="timeline-item reveal">
					<span class="timeline-year"><?php echo esc_html( jnbcoffee_setting( 'story_timeline_year_2', '2020' ) ); ?></span>
					<div class="timeline-content">
						<h3><?php echo esc_html( jnbcoffee_setting( 'story_timeline_heading_2', 'Roots and Murals' ) ); ?></h3>
						<p><?php echo esc_html( jnbcoffee_setting( 'story_timeline_text_2', "Local artists transformed the walls into a celebration of Nepali culture. The murals became iconic | a reason people walked in even before trying the coffee." ) ); ?></p>
					</div>
				</div>
				<div class="timeline-item reveal">
					<span class="timeline-year"><?php echo esc_html( jnbcoffee_setting( 'story_timeline_year_3', '2024' ) ); ?></span>
					<div class="timeline-content">
						<h3><?php echo esc_html( jnbcoffee_setting( 'story_timeline_heading_3', 'Today' ) ); ?></h3>
						<p><?php echo esc_html( jnbcoffee_setting( 'story_timeline_text_3', "With 10,000+ happy guests and counting, J&B Coffee is still growing | but it still feels like the neighborhood's best-kept secret." ) ); ?></p>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php endwhile; ?>
	<?php get_template_part( 'template-parts/section', 'team' ); ?>
</main>
<?php get_footer(); ?>
