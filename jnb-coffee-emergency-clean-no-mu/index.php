<?php get_header();
$archive_title   = get_the_archive_title() ? get_the_archive_title() : get_bloginfo( 'name' );
$archive_desc    = get_the_archive_description();
$site_name       = get_bloginfo( 'name' );
$post_type       = get_query_var( 'post_type' );
if ( is_array( $post_type ) ) {
	$post_type = ! empty( $post_type ) ? $post_type[0] : '';
}
$seo_descriptions = array(
	'menu_item'      => sprintf( __( 'Explore the full menu at %s in Hetauda — specialty coffee, cakes, breakfast, and more.', 'jnbcoffee' ), $site_name ),
	'review'         => sprintf( __( 'Read real reviews of %s in Hetauda from our happy guests.', 'jnbcoffee' ), $site_name ),
);
$seo_desc = isset( $seo_descriptions[ $post_type ] ) ? $seo_descriptions[ $post_type ] : ( $archive_desc ? $archive_desc : sprintf( __( 'Browse all articles and guides from %s in Hetauda, Nepal.', 'jnbcoffee' ), $site_name ) );
?>
<main id="primary" class="blog-archive-page">
	<section class="page-hero">
		<img src="<?php echo esc_url( jnbcoffee_setting( 'archive_hero', jnbcoffee_asset( 'hero.jpg' ) ) ); ?>" alt="<?php echo esc_attr( $archive_title . ' — ' . $site_name ); ?>" loading="eager" decoding="async" fetchpriority="high">
		<div class="page-hero-overlay"></div>
		<div class="jnb-container">
			<h1><?php echo esc_html( $archive_title ); ?></h1>
			<p><?php echo esc_html( $seo_desc ); ?></p>
		</div>
	</section>
	<div class="jnb-container archive-page">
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
	</div>
</main>
<?php get_footer(); ?>
