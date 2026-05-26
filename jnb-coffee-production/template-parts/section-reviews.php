<?php $reviews = new WP_Query( array( 'post_type' => 'review', 'posts_per_page' => 6 ) ); ?>
<?php if ( $reviews->have_posts() ) : ?>
<section class="reviews-section">
	<div class="jnb-container">
		<div class="section-heading reveal">
			<p class="eyebrow color-accent"><?php echo esc_html( jnbcoffee_design_setting( 'reviews_section_eyebrow', 'Community' ) ); ?></p>
			<h2><?php echo esc_html( jnbcoffee_design_setting( 'reviews_section_title', 'Best coffee shop in Hetauda | what guests say about J&B Coffee' ) ); ?></h2>
		</div>
		<div class="review-grid">
			<?php while ( $reviews->have_posts() ) : $reviews->the_post(); ?>
				<article class="review-card reveal" itemscope itemtype="https://schema.org/Review">
					<?php $rating = absint( get_post_meta( get_the_ID(), '_jnb_rating', true ) ?: 5 ); ?>
				<div class="stars" aria-label="<?php echo esc_attr( $rating . ' out of 5 stars' ); ?>" itemprop="reviewRating" itemscope itemtype="https://schema.org/Rating"><span aria-hidden="true"><?php echo str_repeat( '&#9733;', $rating ) . str_repeat( '&#9734;', 5 - $rating ); ?></span><meta itemprop="ratingValue" content="<?php echo esc_attr( $rating ); ?>"></div>
					<p itemprop="reviewBody">&ldquo;<?php echo esc_html( get_post_meta( get_the_ID(), '_jnb_description', true ) ?: wp_strip_all_tags( get_the_content() ) ); ?>&rdquo;</p>
					<strong itemprop="author" itemscope itemtype="https://schema.org/Person"><span itemprop="name"><?php echo esc_html( get_post_meta( get_the_ID(), '_jnb_author', true ) ? get_post_meta( get_the_ID(), '_jnb_author', true ) : get_the_title() ); ?></span></strong>
					<meta itemprop="itemReviewed" content="<?php echo esc_attr( jnbcoffee_setting( 'brand_name', get_bloginfo( 'name' ) ) ); ?>">
				</article>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
	</div>
</section>
<?php endif; ?>
