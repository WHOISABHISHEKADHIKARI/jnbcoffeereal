<?php get_header(); ?>
<main id="primary">
	<?php while ( have_posts() ) : the_post();
		$pid       = get_the_ID();
		$title     = get_the_title();
		$cats      = get_the_category();
		$cat_name  = ! empty( $cats ) ? $cats[0]->name : '';
		$blog_page = get_option( 'page_for_posts' );
		$blog_url  = $blog_page && 'publish' === get_post_status( $blog_page ) ? get_permalink( $blog_page ) : home_url( '/blog/' );
		$cat_link  = $blog_url;
		$author_id = get_post_field( 'post_author', $pid );
		$author_name = get_the_author_meta( 'display_name', $author_id );
		$author_url  = $blog_url;
		$author_desc = get_the_author_meta( 'description', $author_id );
		$read_time   = jnbcoffee_reading_time( $pid );
		$share_url   = rawurlencode( get_permalink() );
		$share_title = rawurlencode( $title );
		$post_img    = jnbcoffee_post_image( $pid, 'hero.jpg', 'jnb-hero' );
		if ( ! $post_img ) { $post_img = jnbcoffee_setting( 'single_hero_default' ); }
		if ( ! $post_img ) { $post_img = jnbcoffee_setting( 'default_fallback' ); }
		if ( ! $post_img ) { $post_img = jnbcoffee_asset( 'hero.jpg' ); }
		$brand_name = jnbcoffee_safe_brand_name();
		get_template_part( 'template-parts/page', 'hero', array(
			'eyebrow'    => jnbcoffee_design_setting( 'single_hero_eyebrow', 'Coffee Guide' ),
			'subtitle'   => sprintf( __( '%s - a practical coffee guide from %s in Hetauda, Nepal.', 'jnbcoffee' ), $title, $brand_name ),
			'image_url'  => $post_img,
			'hide_title' => true,
		) );
	?>
	<nav class="breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'jnbcoffee' ); ?>">
		<span><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'jnbcoffee' ); ?></a></span>
		<span class="breadcrumb-sep" aria-hidden="true">→</span>
		<?php if ( $cat_name ) : ?>
		<span><a href="<?php echo esc_url( $cat_link ); ?>"><?php echo esc_html( $cat_name ); ?></a></span>
		<span class="breadcrumb-sep" aria-hidden="true">→</span>
		<?php endif; ?>
		<span aria-current="page"><?php echo esc_html( $title ); ?></span>
	</nav>
	<article <?php post_class( 'single-article jnb-container' ); ?>>
		<header class="single-article-header">
			<h1><?php echo esc_html( $title ); ?></h1>
			<div class="single-article-meta">
				<span class="single-article-author"><?php esc_html_e( 'By', 'jnbcoffee' ); ?> <a href="<?php echo esc_url( $author_url ); ?>"><?php echo esc_html( $author_name ); ?></a></span>
				<time class="single-article-date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></time>
				<span class="single-article-readtime"><?php echo esc_html( sprintf( __( '%d min read', 'jnbcoffee' ), $read_time ) ); ?></span>
				<?php if ( $cat_name ) : ?>
				<span class="single-article-cat"><a href="<?php echo esc_url( $cat_link ); ?>"><?php echo esc_html( $cat_name ); ?></a></span>
				<?php endif; ?>
			</div>
		</header>
		<?php
		$feat_img = has_post_thumbnail() ? get_the_post_thumbnail_url( $pid, 'jnb-hero' ) : jnbcoffee_post_image( $pid, 'hero.jpg', 'jnb-hero' );
		if ( $feat_img ) : ?>
		<div class="single-article-featured">
			<img src="<?php echo esc_url( $feat_img ); ?>" alt="<?php echo esc_attr( $title ); ?>" class="single-featured-img" loading="lazy" decoding="async">
		</div>
		<?php endif; ?>
		<div class="wp-content"><?php the_content(); ?></div>
		
		<?php
		// SEO Framework Sections
		$key_takeaways = get_post_meta( $pid, '_jnb_seo_key_takeaways', true );
		$expert_insights = get_post_meta( $pid, '_jnb_seo_expert_insights', true );
		$data_research = get_post_meta( $pid, '_jnb_seo_data_research', true );
		$faq_questions = get_post_meta( $pid, '_jnb_seo_faq_questions', true );
		$internal_links = get_post_meta( $pid, '_jnb_seo_internal_links', true );
		$external_sources = get_post_meta( $pid, '_jnb_seo_external_sources', true );
		?>
		
		<?php if ( $key_takeaways ) : ?>
		<section class="seo-section seo-key-takeaways">
			<h2><?php esc_html_e( 'Key Takeaways', 'jnbcoffee' ); ?></h2>
			<ul class="seo-takeaways-list">
				<?php
				$takeaways = explode( "\n", $key_takeaways );
				foreach ( $takeaways as $takeaway ) {
					$takeaway = trim( $takeaway );
					if ( $takeaway ) {
						echo '<li>' . esc_html( $takeaway ) . '</li>';
					}
				}
				?>
			</ul>
		</section>
		<?php endif; ?>
		
		<?php if ( $expert_insights ) : ?>
		<section class="seo-section seo-expert-insights">
			<h2><?php esc_html_e( 'Expert Insights', 'jnbcoffee' ); ?></h2>
			<div class="seo-insights-content">
				<?php
				$insights = explode( "\n", $expert_insights );
				foreach ( $insights as $insight ) {
					$insight = trim( $insight );
					if ( $insight ) {
						echo '<blockquote class="seo-insight-quote">' . wp_kses_post( $insight ) . '</blockquote>';
					}
				}
				?>
			</div>
		</section>
		<?php endif; ?>
		
		<?php if ( $data_research ) : ?>
		<section class="seo-section seo-data-research">
			<h2><?php esc_html_e( 'Data & Research', 'jnbcoffee' ); ?></h2>
			<div class="seo-data-content">
				<?php
				$data_items = explode( "\n", $data_research );
				foreach ( $data_items as $item ) {
					$item = trim( $item );
					if ( $item ) {
						echo '<p class="seo-data-item">' . wp_kses_post( $item ) . '</p>';
					}
				}
				?>
			</div>
		</section>
		<?php endif; ?>
		
		<?php if ( $faq_questions ) : ?>
		<section class="seo-section seo-faq">
			<h2><?php esc_html_e( 'Frequently Asked Questions', 'jnbcoffee' ); ?></h2>
			<div class="seo-faq-content">
				<?php
				$faqs = explode( "\n", $faq_questions );
				foreach ( $faqs as $faq ) {
					$parts = explode( '|', $faq, 2 );
					if ( count( $parts ) === 2 ) {
						$question = trim( $parts[0] );
						$answer = trim( $parts[1] );
						if ( $question && $answer ) {
							echo '<div class="seo-faq-item">';
							echo '<h3 class="seo-faq-question">' . esc_html( $question ) . '</h3>';
							echo '<div class="seo-faq-answer">' . wp_kses_post( $answer ) . '</div>';
							echo '</div>';
						}
					}
				}
				?>
			</div>
		</section>
		<?php endif; ?>
		
		<?php if ( $internal_links ) : ?>
		<section class="seo-section seo-internal-links">
			<h2><?php esc_html_e( 'Related Resources', 'jnbcoffee' ); ?></h2>
			<ul class="seo-links-list">
				<?php
				$links = explode( "\n", $internal_links );
				foreach ( $links as $link ) {
					$parts = explode( '|', $link, 2 );
					if ( count( $parts ) === 2 ) {
						$url = trim( $parts[0] );
						$anchor = trim( $parts[1] );
						if ( $url && $anchor ) {
							echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $anchor ) . '</a></li>';
						}
					}
				}
				?>
			</ul>
		</section>
		<?php endif; ?>
		
		<?php if ( $external_sources ) : ?>
		<section class="seo-section seo-sources">
			<h2><?php esc_html_e( 'Sources & References', 'jnbcoffee' ); ?></h2>
			<ul class="seo-sources-list">
				<?php
				$sources = explode( "\n", $external_sources );
				foreach ( $sources as $source ) {
					$parts = explode( '|', $source, 2 );
					if ( count( $parts ) === 2 ) {
						$url = trim( $parts[0] );
						$name = trim( $parts[1] );
						if ( $url && $name ) {
							echo '<li><a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $name ) . '</a></li>';
						}
					}
				}
				?>
			</ul>
		</section>
		<?php endif; ?>
		
		<aside class="single-share">
			<span><?php echo esc_html( jnbcoffee_design_setting( 'single_share_label', 'Share this guide:' ) ); ?></span>
			<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_attr( $share_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on Facebook', 'jnbcoffee' ); ?>"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
			<a href="https://twitter.com/intent/tweet?text=<?php echo esc_attr( $share_title ); ?>&url=<?php echo esc_attr( $share_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on Twitter', 'jnbcoffee' ); ?>"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg></a>
			<a href="https://wa.me/?text=<?php echo esc_attr( $share_title . '%20' . $share_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on WhatsApp', 'jnbcoffee' ); ?>"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg></a>
		</aside>
		<?php if ( $author_desc ) : ?>
		<aside class="single-author-box" itemscope itemtype="https://schema.org/Person">
			<div class="single-author-avatar"><?php echo get_avatar( $author_id, 80 ); ?></div>
			<div class="single-author-info">
				<strong><a href="<?php echo esc_url( $author_url ); ?>" itemprop="url"><span itemprop="name"><?php echo esc_html( $author_name ); ?></span></a></strong>
				<p itemprop="description"><?php echo esc_html( $author_desc ); ?></p>
			</div>
		</aside>
		<?php endif; ?>
		<nav class="single-post-nav">
			<div class="single-post-nav-prev"><?php previous_post_link( '%link', '<span class="single-post-nav-label">' . __( 'Previous guide', 'jnbcoffee' ) . '</span><span class="single-post-nav-title">%title</span>' ); ?></div>
			<div class="single-post-nav-next"><?php next_post_link( '%link', '<span class="single-post-nav-label">' . __( 'Next guide', 'jnbcoffee' ) . '</span><span class="single-post-nav-title">%title</span>' ); ?></div>
		</nav>
		<?php
		$related = new WP_Query( array(
			'post_type'      => 'post',
			'posts_per_page' => 3,
			'post__not_in'   => array( $pid ),
			'category__in'   => ! empty( $cats ) ? wp_list_pluck( $cats, 'term_id' ) : array(),
		) );
		if ( $related->have_posts() ) : ?>
		<section class="related-posts">
			<h2><?php echo esc_html( jnbcoffee_design_setting( 'single_related_heading', 'Related guides' ) ); ?></h2>
			<div class="post-grid">
				<?php while ( $related->have_posts() ) : $related->the_post();
					$rpid     = get_the_ID();
					$rtitle   = get_the_title();
					$rimg     = jnbcoffee_post_image( $rpid, 'hero.jpg' );
					$rdate    = get_the_date( 'M j, Y' );
					$rcats    = get_the_category();
					$rcat_name = ! empty( $rcats ) ? $rcats[0]->name : '';
					$rread    = jnbcoffee_reading_time( $rpid );
				?>
				<article class="post-card">
					<a href="<?php echo esc_url( get_permalink() ); ?>" class="post-card-link">
						<div class="post-card-image">
							<img src="<?php echo esc_url( $rimg ); ?>" alt="<?php echo esc_attr( $rtitle ); ?>" loading="lazy" decoding="async">
							<?php if ( $rcat_name ) : ?>
							<span class="post-card-cat"><?php echo esc_html( $rcat_name ); ?></span>
							<?php endif; ?>
						</div>
						<div class="post-card-body">
							<time class="post-card-date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( $rdate ); ?> · <?php echo esc_html( $rread ); ?> <?php esc_html_e( 'min', 'jnbcoffee' ); ?></time>
							<h3><?php echo esc_html( $rtitle ); ?></h3>
							<p><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_content() ), 15, '...' ) ); ?></p>
							<span class="text-link"><?php echo esc_html( jnbcoffee_design_setting( 'blog_read_more', 'Read guide' ) ); ?></span>
						</div>
					</a>
				</article>
				<?php endwhile; wp_reset_postdata(); ?>
			</div>
		</section>
		<?php endif; ?>
	</article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
