<?php
$categories = get_terms( array( 'taxonomy' => 'menu_category', 'hide_empty' => true ) );
?>
<section class="menu-section">
	<div class="jnb-container">
		<div class="section-heading reveal">
			<p class="eyebrow color-accent"><?php echo esc_html( jnbcoffee_setting( 'menu_section_eyebrow', 'Best Coffee in Hetauda' ) ); ?></p>
			<h2><?php echo esc_html( jnbcoffee_setting( 'menu_section_title', 'Specialty coffee, cakes & bites in Hetauda' ) ); ?></h2>
			<p><?php echo esc_html( jnbcoffee_setting( 'menu_section_text', 'Specialty coffee beans, house-made cakes, pastries, and savory bites | J&B Coffee serves Hetauda best menu.' ) ); ?></p>
		</div>
		<?php if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) : ?>
			<div class="tabs menu-premium" data-jnb-tabs>
				<div class="tab-wrapper"><div class="tab-buttons" role="tablist">
					<?php foreach ( $categories as $index => $category ) : ?>
						<button type="button" class="<?php echo 0 === $index ? 'is-active' : ''; ?>" data-tab="<?php echo esc_attr( $index ); ?>"><?php echo esc_html( $category->name ); ?></button>
					<?php endforeach; ?>
				</div></div>
				<?php
				$menu_schemas = array();
				foreach ( $categories as $index => $category ) : ?>
					<div class="tab-panel <?php echo 0 === $index ? 'is-active' : ''; ?>" data-panel="<?php echo esc_attr( $index ); ?>">
						<h3 class="menu-category-heading"><?php echo esc_html( $category->name ); ?></h3>
						<?php
						$items = new WP_Query(
							array(
								'post_type'      => 'menu_item',
								'posts_per_page' => -1,
								'tax_query'      => array(
									array(
										'taxonomy' => 'menu_category',
										'field'    => 'term_id',
										'terms'    => $category->term_id,
									),
								),
							)
						);
						while ( $items->have_posts() ) :
							$items->the_post();
							$badge = get_post_meta( get_the_ID(), '_jnb_badge', true );
							$price = get_post_meta( get_the_ID(), '_jnb_price', true );
							$extra = get_post_meta( get_the_ID(), '_jnb_extra', true );
							$item_name = get_the_title();
							$item_desc = get_post_meta( get_the_ID(), '_jnb_description', true ) ?: wp_strip_all_tags( get_the_content() );
							$fallback_images = array( 'cake.jpg', 'hero.jpg', 'latte.jpg', 'events.jpg', 'latte.jpg', 'latte.jpg' );
							$fb_idx = $index < count( $fallback_images ) ? $index : 2;
							$item_img  = jnbcoffee_post_image( get_the_ID(), '' );
							$menu_schemas[] = array(
								'@type'       => 'MenuItem',
								'name'        => $item_name,
								'description' => wp_strip_all_tags( $item_desc ),
								'offers'      => $price ? array( '@type' => 'Offer', 'price' => preg_replace( '/[^0-9.]/', '', $price ), 'priceCurrency' => 'NPR' ) : null,
								'image'       => $item_img ? $item_img : null,
							);
							?>
							<article class="menu-card reveal">
								<div class="menu-card-media">
									<img class="menu-card-image" src="<?php echo esc_url( jnbcoffee_post_image( get_the_ID(), $fallback_images[ $fb_idx ] ) ); ?>" alt="<?php echo esc_attr( $item_name ); ?>" width="800" height="500" loading="lazy" decoding="async">
									<?php if ( $badge ) : ?>
										<span class="menu-card-badge"><?php echo esc_html( $badge ); ?></span>
									<?php endif; ?>
									<?php if ( $price ) : ?>
										<span class="menu-card-price"><?php echo esc_html( $price ); ?></span>
									<?php endif; ?>
								</div>
								<div class="menu-card-body">
									<div class="menu-card-kicker"><?php echo esc_html( $category->name ); ?></div>
									<h3><?php echo esc_html( $item_name ); ?></h3>
									<p><?php echo esc_html( $item_desc ); ?></p>
								<?php if ( $extra ) : ?>
									<details class="menu-card-details">
										<summary><?php echo esc_html( jnbcoffee_design_setting( 'menu_view_more', 'View More' ) ); ?></summary>
										<p><?php echo esc_html( $extra ); ?></p>
									</details>
								<?php endif; ?>
								</div>
							</article>
							<?php
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				<?php endforeach; ?>
				<?php
				$menu_schemas = array_values( array_filter( $menu_schemas ) );
				if ( ! empty( $menu_schemas ) ) {
					echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $menu_schemas ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
				}
				?>
			</div>
		<?php endif; ?>
		<?php if ( ! is_page_template( 'page-menu.php' ) ) : ?>
		<p class="center"><a class="button button-dark" href="<?php echo esc_url( jnbcoffee_page_url( 'menu' ) ); ?>"><?php echo esc_html( jnbcoffee_design_setting( 'menu_view_full', 'View Full Menu' ) ); ?></a></p>
		<?php endif; ?>
	</div>
</section>
