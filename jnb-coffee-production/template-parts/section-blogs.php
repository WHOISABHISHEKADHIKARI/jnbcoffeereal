<?php
$sticky = get_option( 'sticky_posts', array() );
$args   = array(
	'post_type'           => 'post',
	'posts_per_page'      => 6,
	'ignore_sticky_posts' => true,
);
if ( ! empty( $sticky ) ) {
	$args['post__in']          = $sticky;
	$args['orderby']           = 'post__in';
	$args['posts_per_page']    = count( $sticky );
	$sticky_query = new WP_Query( $args );
	$recent_args  = array(
		'post_type'           => 'post',
		'posts_per_page'      => 6 - count( $sticky ),
		'post__not_in'        => $sticky,
		'ignore_sticky_posts' => true,
	);
	$recent_query = new WP_Query( $recent_args );
	$all_posts    = array();
	if ( $sticky_query->have_posts() ) {
		while ( $sticky_query->have_posts() ) { $sticky_query->the_post(); $all_posts[] = get_post(); }
		wp_reset_postdata();
	}
	if ( $recent_query->have_posts() ) {
		while ( $recent_query->have_posts() ) { $recent_query->the_post(); $all_posts[] = get_post(); }
		wp_reset_postdata();
	}
	$combined = $all_posts;
} else {
	$args['ignore_sticky_posts'] = true;
	$combined = get_posts( $args );
}
if ( empty( $combined ) ) { return; }
?>
<section class="featured-blog-section">
	<div class="jnb-container">
		<div class="section-heading reveal">
			<p class="eyebrow color-accent"><?php echo esc_html( jnbcoffee_setting( 'blogs_section_eyebrow', 'Hetauda Coffee Guide' ) ); ?></p>
			<h2><?php echo esc_html( jnbcoffee_setting( 'blogs_section_title', 'Cafe tips, local guides & best coffee in Hetauda, Nepal' ) ); ?></h2>
			<p><?php echo esc_html( jnbcoffee_setting( 'blogs_section_text', 'Articles about the best cafes in Hetauda, specialty coffee, brunch spots, homemade cakes, and events near Makwanpur | written for coffee lovers and local explorers.' ) ); ?></p>
		</div>
		<div class="post-grid">
			<?php
			$article_schemas = array();
			global $post;
			foreach ( $combined as $post ) : setup_postdata( $post );
				$pid     = get_the_ID();
				$title   = get_the_title();
				$excerpt = get_the_excerpt() ?: wp_trim_words( wp_strip_all_tags( get_the_content() ), intval( jnbcoffee_design_setting( 'blog_excerpt_length', '20' ) ), '...' );
				$img     = jnbcoffee_post_image( $pid, 'hero.jpg' );
				$date    = get_the_date( 'M j, Y' );
				$cats    = get_the_category();
				$cat_name = ! empty( $cats ) ? $cats[0]->name : '';
				$blog_page = get_option( 'page_for_posts' );
				$cat_link = $blog_page && 'publish' === get_post_status( $blog_page ) ? get_permalink( $blog_page ) : home_url( '/blog/' );
				$article_schemas[] = array(
					'@type'      => 'Article',
					'headline'   => $title,
					'url'        => get_permalink(),
					'image'      => $img,
					'datePublished' => get_the_date( 'c' ),
					'author'     => array( '@type' => 'Person', 'name' => get_the_author() ),
				);
			?>
				<article class="post-card reveal">
					<a href="<?php echo esc_url( get_permalink() ); ?>" class="post-card-link">
						<div class="post-card-image">
							<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" decoding="async">
							<?php if ( $cat_name ) : ?>
							<span class="post-card-cat"><?php echo esc_html( $cat_name ); ?></span>
							<?php endif; ?>
						</div>
						<div class="post-card-body">
							<time class="post-card-date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( $date ); ?> · <?php echo esc_html( jnbcoffee_reading_time( $pid ) ); ?> <?php esc_html_e( 'min', 'jnbcoffee' ); ?></time>
							<h3><?php echo esc_html( $title ); ?></h3>
							<p><?php echo esc_html( $excerpt ); ?></p>
							<span class="text-link"><?php echo esc_html( jnbcoffee_design_setting( 'blog_read_more', 'Read guide' ) ); ?></span>
						</div>
					</a>
				</article>
			<?php endforeach; wp_reset_postdata(); ?>
		</div>
		<?php
		$blog_page = get_option( 'page_for_posts' );
		if ( $blog_page && 'publish' === get_post_status( $blog_page ) ) : ?>
		<div class="section-footer-link">
			<a href="<?php echo esc_url( get_permalink( $blog_page ) ); ?>" class="button button-secondary"><?php echo esc_html( jnbcoffee_design_setting( 'blog_read_all_text', 'View all guides' ) ); ?></a>
		</div>
		<?php endif; ?>
		<?php if ( ! empty( $article_schemas ) ) : ?>
		<script type="application/ld+json"><?php echo wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'ItemList', 'itemListElement' => array_map( function( $i, $s ) { return array( '@type' => 'ListItem', 'position' => $i + 1, 'item' => $s ); }, array_keys( $article_schemas ), $article_schemas ) ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
		<?php endif; ?>
	</div>
</section>
