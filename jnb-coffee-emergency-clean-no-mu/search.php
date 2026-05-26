<?php get_header(); global $wp_query; ?>
<main id="primary" class="blog-archive-page">
	<section class="page-hero">
		<img src="<?php echo esc_url( jnbcoffee_asset( 'hero.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Search results', 'jnbcoffee' ); ?>" loading="eager" decoding="async" fetchpriority="high">
		<div class="page-hero-overlay"></div>
		<div class="jnb-container">
			<h1><?php echo esc_html( sprintf( __( 'Search: %s', 'jnbcoffee' ), get_search_query() ) ); ?></h1>
			<p><?php echo esc_html( sprintf( __( '%d result(s) for your search at %s', 'jnbcoffee' ), $wp_query->found_posts, get_bloginfo( 'name' ) ) ); ?></p>
		</div>
	</section>
	<div class="jnb-container archive-page">
		<?php if ( have_posts() ) : ?>
		<div class="post-grid">
			<?php while ( have_posts() ) : the_post();
				$pid     = get_the_ID();
				$title   = get_the_title();
				$excerpt = get_the_excerpt() ?: wp_trim_words( wp_strip_all_tags( get_the_content() ), 20, '...' );
				$img     = jnbcoffee_post_image( $pid, 'hero.jpg' );
				$date    = get_the_date( 'M j, Y' );
				$cats    = get_the_category();
				$cat_name = ! empty( $cats ) ? $cats[0]->name : '';
				$read    = jnbcoffee_reading_time( $pid );
			?>
				<article <?php post_class( 'post-card' ); ?>>
					<a href="<?php echo esc_url( get_permalink() ); ?>" class="post-card-link">
						<div class="post-card-image">
							<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" decoding="async">
							<?php if ( $cat_name ) : ?>
							<span class="post-card-cat"><?php echo esc_html( $cat_name ); ?></span>
							<?php endif; ?>
						</div>
						<div class="post-card-body">
							<time class="post-card-date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( $date ); ?> / <?php echo esc_html( $read ); ?> <?php esc_html_e( 'min', 'jnbcoffee' ); ?></time>
							<h2><?php echo esc_html( $title ); ?></h2>
							<p><?php echo esc_html( $excerpt ); ?></p>
							<span class="text-link"><?php echo esc_html( jnbcoffee_design_setting( 'blog_read_more', 'Read guide' ) ); ?></span>
						</div>
					</a>
				</article>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
		<?php the_posts_pagination(); ?>
		<?php else : ?>
		<div style="text-align:center;padding:60px 0;">
			<p style="font-size:1.1rem;color:var(--jnb-muted);margin-bottom:20px;"><?php echo esc_html( jnbcoffee_design_setting( 'search_not_found', 'No results found. Try a different search term.' ) ); ?></p>
			<?php get_search_form(); ?>
		</div>
		<?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
