<?php get_header(); ?>
<main id="primary" class="single-guide-page">
	<?php while ( have_posts() ) : the_post();
		$pid         = get_the_ID();
		$title       = get_the_title();
		$cats        = get_the_category();
		$cat_name    = ! empty( $cats ) ? $cats[0]->name : __( 'Coffee Guide', 'jnbcoffee' );
		$blog_page   = get_option( 'page_for_posts' );
		$blog_url    = $blog_page && 'publish' === get_post_status( $blog_page ) ? get_permalink( $blog_page ) : home_url( '/blog/' );
		$author_id   = get_post_field( 'post_author', $pid );
		$author_name = get_the_author_meta( 'display_name', $author_id );
		$read_time   = jnbcoffee_reading_time( $pid );
		$share_url   = rawurlencode( get_permalink() );
		$share_title = rawurlencode( $title );
		$post_img    = has_post_thumbnail() ? get_the_post_thumbnail_url( $pid, 'jnb-hero' ) : jnbcoffee_post_image( $pid, 'hero.jpg', 'jnb-hero' );
		if ( ! $post_img ) {
			$post_img = jnbcoffee_asset( 'hero.jpg' );
		}
		$description = get_the_excerpt();
		if ( ! $description ) {
			$description = wp_trim_words( wp_strip_all_tags( get_the_content() ), 28, '...' );
		}
		$schema = array(
			'@context'      => 'https://schema.org',
			'@type'         => 'BlogPosting',
			'headline'      => wp_strip_all_tags( $title ),
			'description'   => wp_strip_all_tags( $description ),
			'image'         => $post_img,
			'datePublished' => get_the_date( DATE_W3C ),
			'dateModified'  => get_the_modified_date( DATE_W3C ),
			'author'        => array(
				'@type' => 'Person',
				'name'  => $author_name ? $author_name : get_bloginfo( 'name' ),
			),
			'publisher'     => array(
				'@type' => 'Organization',
				'name'  => get_bloginfo( 'name' ),
			),
			'mainEntityOfPage' => get_permalink(),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
		get_template_part( 'template-parts/page', 'hero', array(
			'eyebrow'   => $cat_name,
			'subtitle'  => $description,
			'image_url' => $post_img,
			'alt'       => $title . ' at ' . get_bloginfo( 'name' ),
		) );
	?>
	<nav class="breadcrumbs single-guide-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'jnbcoffee' ); ?>">
		<span><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'jnbcoffee' ); ?></a></span>
		<span class="breadcrumb-sep" aria-hidden="true">/</span>
		<span><a href="<?php echo esc_url( $blog_url ); ?>"><?php esc_html_e( 'Coffee Guide', 'jnbcoffee' ); ?></a></span>
		<span class="breadcrumb-sep" aria-hidden="true">/</span>
		<span aria-current="page"><?php echo esc_html( $title ); ?></span>
	</nav>
	<article <?php post_class( 'single-article jnb-container' ); ?>>
		<header class="single-article-header">
			<p class="single-article-kicker"><?php echo esc_html( $cat_name ); ?></p>
			<h1><?php echo esc_html( $title ); ?></h1>
			<div class="single-article-meta">
				<span><?php esc_html_e( 'By', 'jnbcoffee' ); ?> <?php echo esc_html( $author_name ? $author_name : get_bloginfo( 'name' ) ); ?></span>
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></time>
				<span><?php echo esc_html( sprintf( __( '%d min read', 'jnbcoffee' ), $read_time ) ); ?></span>
			</div>
		</header>

		<div class="single-article-featured">
			<img src="<?php echo esc_url( $post_img ); ?>" alt="<?php echo esc_attr( $title ); ?>" class="single-featured-img" loading="eager" decoding="async">
		</div>

		<div class="wp-content single-guide-content"><?php the_content(); ?></div>

		<aside class="single-share">
			<span><?php echo esc_html( jnbcoffee_design_setting( 'single_share_label', 'Share this guide:' ) ); ?></span>
			<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_attr( $share_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on Facebook', 'jnbcoffee' ); ?>">f</a>
			<a href="https://twitter.com/intent/tweet?text=<?php echo esc_attr( $share_title ); ?>&url=<?php echo esc_attr( $share_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on X', 'jnbcoffee' ); ?>">X</a>
			<a href="https://wa.me/?text=<?php echo esc_attr( $share_title . '%20' . $share_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on WhatsApp', 'jnbcoffee' ); ?>">WA</a>
		</aside>

		<nav class="single-post-nav">
			<div class="single-post-nav-prev"><?php previous_post_link( '%link', '<span class="single-post-nav-label">' . esc_html__( 'Previous guide', 'jnbcoffee' ) . '</span><span class="single-post-nav-title">%title</span>' ); ?></div>
			<div class="single-post-nav-next"><?php next_post_link( '%link', '<span class="single-post-nav-label">' . esc_html__( 'Next guide', 'jnbcoffee' ) . '</span><span class="single-post-nav-title">%title</span>' ); ?></div>
		</nav>
	</article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
