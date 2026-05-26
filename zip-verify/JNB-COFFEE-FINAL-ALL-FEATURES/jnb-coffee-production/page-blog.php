<?php
/**
 * Template Name: J&B Blog
 */
$paged  = max( 1, get_query_var( 'paged' ) );
$query  = new WP_Query( array(
	'post_type'      => 'post',
	'posts_per_page' => get_option( 'posts_per_page', 10 ),
	'paged'          => $paged,
	'ignore_sticky_posts' => false,
) );
$title    = get_the_title() ?: jnbcoffee_design_setting( 'blog_hero_title', 'Blog' );
$subtitle = get_post_meta( get_the_ID(), 'hero_subtitle', true ) ?: jnbcoffee_design_setting( 'blog_hero_subtitle', 'Stories, guides & coffee wisdom from Hetauda' );
get_header();
?>
<main id="primary">
	<section class="page-hero">
		<img src="<?php echo esc_url( jnbcoffee_setting( 'archive_hero', jnbcoffee_asset( 'hero.jpg' ) ) ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="eager" decoding="async" fetchpriority="high">
		<div class="page-hero-overlay"></div>
		<div class="jnb-container">
			<h1><?php echo esc_html( $title ); ?></h1>
			<p><?php echo esc_html( $subtitle ); ?></p>
		</div>
	</section>
	<div class="jnb-container archive-page">
		<?php if ( $query->have_posts() ) : ?>
		<div class="post-grid">
			<?php while ( $query->have_posts() ) : $query->the_post();
				$pid      = get_the_ID();
				$title    = get_the_title();
				$excerpt  = get_the_excerpt() ?: wp_trim_words( wp_strip_all_tags( get_the_content() ), intval( jnbcoffee_design_setting( 'blog_excerpt_length', '20' ) ), '...' );
				$img      = jnbcoffee_post_image( $pid, 'hero.jpg' );
				$date     = get_the_date( 'M j, Y' );
				$cats     = get_the_category();
				$cat_name = ! empty( $cats ) ? $cats[0]->name : '';
				$read     = jnbcoffee_reading_time( $pid );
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
							<time class="post-card-date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( $date ); ?> · <?php echo esc_html( $read ); ?> <?php esc_html_e( 'min', 'jnbcoffee' ); ?></time>
							<h2><?php echo esc_html( $title ); ?></h2>
							<p><?php echo esc_html( $excerpt ); ?></p>
							<?php 
							$focus_keyword = get_post_meta( $pid, '_jnb_seo_focus_keyword', true );
							if ( $focus_keyword ) : 
							?>
							<span class="post-card-keyword"><?php esc_html_e( 'Focus:', 'jnbcoffee' ); ?> <?php echo esc_html( $focus_keyword ); ?></span>
							<?php endif; ?>
							<span class="text-link"><?php echo esc_html( jnbcoffee_design_setting( 'blog_read_more', 'Read guide' ) ); ?></span>
						</div>
					</a>
				</article>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
		<div class="pagination-wrap">
			<?php
			echo paginate_links( array(
				'total'     => $query->max_num_pages,
				'current'   => $paged,
				'prev_text' => '&larr; ' . __( 'Previous', 'jnbcoffee' ),
				'next_text' => __( 'Next', 'jnbcoffee' ) . ' &rarr;',
				'type'      => 'list',
			) );
			?>
		</div>
		<?php else : ?>
		<div style="text-align:center;padding:60px 0;">
			<p style="font-size:1.1rem;color:var(--jnb-muted);margin-bottom:20px;"><?php esc_html_e( 'No posts yet. Check back soon!', 'jnbcoffee' ); ?></p>
		</div>
		<?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
