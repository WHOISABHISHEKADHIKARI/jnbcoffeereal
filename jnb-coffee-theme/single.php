<?php
/**
 * The template for displaying a single blog post
 *
 * @package jnbcoffee
 */

get_header(); ?>

<?php while ( have_posts() ) : the_post(); ?>
	<article class="pt-32 pb-20 bg-background">
		<div class="container mx-auto px-5 md:px-8 max-w-4xl">
			<!-- Header -->
			<header class="text-center mb-12">
				<div class="flex items-center justify-center gap-3 text-xs text-primary font-bold uppercase tracking-wider mb-4">
					<span><?php echo esc_html( get_the_date() ); ?></span>
					<span class="w-1 h-1 rounded-full bg-border"></span>
					<span><?php esc_html_e( 'By', 'jnbcoffee' ); ?> <?php echo esc_html( get_the_author() ); ?></span>
				</div>
				<h1 class="text-3xl md:text-5xl font-bold text-foreground mb-8 leading-tight"><?php the_title(); ?></h1>
				
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="rounded-3xl overflow-hidden shadow-2xl aspect-[16/9] mb-12">
						<?php the_post_thumbnail( 'jnb-hero', array( 'class' => 'w-full h-full object-cover', 'style' => 'image-rendering: -webkit-optimize-contrast;' ) ); ?>
					</div>
				<?php endif; ?>
			</header>

			<!-- Content -->
			<div class="prose prose-lg prose-rose mx-auto leading-relaxed text-muted-foreground">
				<?php the_content(); ?>
			</div>

			<!-- Footer -->
			<footer class="mt-16 pt-8 border-t border-border/50 max-w-prose mx-auto">
				<div class="flex flex-wrap items-center justify-between gap-6">
					<div class="flex items-center gap-4">
						<div class="w-12 h-12 rounded-full bg-muted flex items-center justify-center overflow-hidden">
							<?php echo get_avatar( get_the_author_meta( 'ID' ), 48 ); ?>
						</div>
						<div>
							<p class="text-xs text-muted-foreground uppercase font-bold tracking-widest"><?php esc_html_e( 'Written By', 'jnbcoffee' ); ?></p>
							<p class="font-bold text-foreground"><?php echo esc_html( get_the_author() ); ?></p>
						</div>
					</div>
					
					<div class="flex items-center gap-3">
						<span class="text-xs font-bold text-muted-foreground uppercase tracking-widest mr-2"><?php esc_html_e( 'Share', 'jnbcoffee' ); ?></span>
						<a href="#" class="w-9 h-9 rounded-full bg-muted flex items-center justify-center hover:bg-primary hover:text-white transition-all" aria-label="<?php esc_attr_e( 'Share on Facebook', 'jnbcoffee' ); ?>">
							<i data-lucide="facebook" class="w-4 h-4"></i>
						</a>
						<a href="#" class="w-9 h-9 rounded-full bg-muted flex items-center justify-center hover:bg-primary hover:text-white transition-all" aria-label="<?php esc_attr_e( 'Share on Twitter', 'jnbcoffee' ); ?>">
							<i data-lucide="twitter" class="w-4 h-4"></i>
						</a>
						<a href="#" class="w-9 h-9 rounded-full bg-muted flex items-center justify-center hover:bg-primary hover:text-white transition-all" aria-label="<?php esc_attr_e( 'Copy link', 'jnbcoffee' ); ?>">
							<i data-lucide="link" class="w-4 h-4"></i>
						</a>
					</div>
				</div>
			</footer>

			<!-- Navigation -->
			<div class="mt-12 flex flex-col sm:flex-row items-center justify-between gap-6 border-t border-border/50 pt-12">
				<?php 
				$prev_post = get_previous_post();
				$next_post = get_next_post();
				?>
				<div class="w-full sm:w-1/2">
					<?php if ( ! empty( $prev_post ) ) : ?>
						<a href="<?php echo esc_url( get_permalink( $prev_post->ID ) ); ?>" class="group flex flex-col gap-2">
							<span class="text-xs text-muted-foreground uppercase font-bold tracking-widest flex items-center gap-1 group-hover:text-primary transition-colors">
								<i data-lucide="chevron-left" class="w-4 h-4"></i> <?php esc_html_e( 'Previous Post', 'jnbcoffee' ); ?>
							</span>
							<span class="font-bold text-foreground line-clamp-1 group-hover:text-primary transition-colors"><?php echo esc_html( $prev_post->post_title ); ?></span>
						</a>
					<?php endif; ?>
				</div>
				<div class="w-full sm:w-1/2 text-right">
					<?php if ( ! empty( $next_post ) ) : ?>
						<a href="<?php echo esc_url( get_permalink( $next_post->ID ) ); ?>" class="group flex flex-col gap-2">
							<span class="text-xs text-muted-foreground uppercase font-bold tracking-widest flex items-center gap-1 justify-end group-hover:text-primary transition-colors">
								<?php esc_html_e( 'Next Post', 'jnbcoffee' ); ?> <i data-lucide="chevron-right" class="w-4 h-4"></i>
							</span>
							<span class="font-bold text-foreground line-clamp-1 group-hover:text-primary transition-colors"><?php echo esc_html( $next_post->post_title ); ?></span>
						</a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</article>
<?php endwhile; ?>

<?php get_footer(); ?>
