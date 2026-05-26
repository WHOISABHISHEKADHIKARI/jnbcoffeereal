<section class="team-section">
	<div class="jnb-container">
		<div class="section-heading reveal">
			<p class="eyebrow color-accent"><?php echo esc_html( jnbcoffee_design_setting( 'team_section_eyebrow', 'Our Team' ) ); ?></p>
			<h2><?php echo esc_html( jnbcoffee_design_setting( 'team_section_title', 'Meet the faces behind J&B Coffee Hetauda' ) ); ?></h2>
			<p><?php echo esc_html( jnbcoffee_design_setting( 'team_section_text', 'The people who make every cup special at Hetauda favorite coffee shop.' ) ); ?></p>
		</div>
		<?php $team = new WP_Query( array( 'post_type' => 'team_member', 'posts_per_page' => 12 ) ); ?>
		<?php if ( $team->have_posts() ) : ?>
			<div class="team-grid">
				<?php while ( $team->have_posts() ) : $team->the_post(); ?>
					<article class="team-card reveal">
						<div class="team-card-media">
							<?php
							$team_img_url = get_post_meta( get_the_ID(), '_jnb_image', true );
							if ( ! $team_img_url || ! filter_var( $team_img_url, FILTER_VALIDATE_URL ) ) {
								$team_img_url = get_the_post_thumbnail_url( get_the_ID(), 'medium' );
							}
							if ( $team_img_url && filter_var( $team_img_url, FILTER_VALIDATE_URL ) ) : ?>
								<img class="team-card-image" src="<?php echo esc_url( $team_img_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" width="400" height="400" loading="lazy" decoding="async">
							<?php else : ?>
								<span class="team-card-placeholder"><?php echo esc_html( substr( get_the_title(), 0, 2 ) ); ?></span>
							<?php endif; ?>
						</div>
						<div class="team-card-body">
							<h3><?php echo esc_html( get_the_title() ); ?></h3>
							<?php $role = get_post_meta( get_the_ID(), '_jnb_role', true ); ?>
							<?php if ( $role ) : ?>
								<span class="team-card-role"><?php echo esc_html( $role ); ?></span>
							<?php endif; ?>
							<p class="team-card-bio"><?php echo esc_html( get_post_meta( get_the_ID(), '_jnb_description', true ) ?: wp_trim_words( wp_strip_all_tags( get_the_content() ), 18 ) ); ?></p>
							<?php $social = get_post_meta( get_the_ID(), '_jnb_social_url', true ); ?>
							<?php if ( $social ) : ?>
								<?php
								$host = wp_parse_url( $social, PHP_URL_HOST );
								$icon = '';
								$label = '';
								if ( $host && stripos( $host, 'instagram' ) !== false ) {
									$label = __( 'Instagram', 'jnbcoffee' );
									$icon = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>';
								} elseif ( $host && stripos( $host, 'facebook' ) !== false ) {
									$label = __( 'Facebook', 'jnbcoffee' );
									$icon = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>';
								} else {
									$label = __( 'Follow', 'jnbcoffee' );
									$icon = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>';
								}
								?>
								<a class="team-card-social" href="<?php echo esc_url( $social ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $label ); ?>"><?php echo $icon; ?><span><?php echo esc_html( $label ); ?></span></a>
							<?php endif; ?>
						</div>
					</article>
				<?php endwhile; wp_reset_postdata(); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
