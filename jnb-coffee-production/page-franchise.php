<?php
/*
Template Name: J&B Franchise
*/
get_header();
?>
<main id="primary">
	<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/page', 'hero', array( 'image_url' => jnbcoffee_setting( 'hero_image_franchise' ), 'eyebrow' => jnbcoffee_design_setting( 'franchise_hero_eyebrow', 'Own a J&B Coffee' ), 'subtitle' => sprintf( jnbcoffee_design_setting( 'franchise_hero_subtitle', '%s favorite coffee shop experience to your community. Start your franchise journey with J&B Coffee today.' ), jnbcoffee_setting( 'seo_location', 'Hetauda' ) ), 'image' => 'hero.jpg', 'alt' => jnbcoffee_design_setting( 'franchise_hero_alt', 'J&B Coffee franchise opportunity in Nepal' ) ) ); endwhile; ?>

	<section class="split-section" style="background:var(--jnb-soft)">
		<div class="jnb-container">
			<div class="section-copy reveal" style="text-align:center;margin-bottom:3rem">
				<p class="eyebrow color-accent"><?php echo esc_html( jnbcoffee_setting( 'whatyouget_eyebrow', 'What You Get' ) ); ?></p>
				<h2><?php echo esc_html( jnbcoffee_setting( 'whatyouget_title', 'Everything you need to succeed.' ) ); ?></h2>
			</div>
			<div class="events-grid events-grid-2">
				<?php
				$wyg_raw = jnbcoffee_setting( 'whatyouget_cards_data', '' );
				$wyg_cards = array();
				if ( $wyg_raw ) {
					$decoded = json_decode( $wyg_raw, true );
					if ( is_array( $decoded ) ) {
						$wyg_cards = $decoded;
					}
				}
				if ( empty( $wyg_cards ) ) {
					$wyg_cards = array(
						array( 'heading' => 'Brand & Identity', 'text' => 'Full rights to the J&B Coffee name, logo, color palette, interior design guidelines, and branded collateral.' ),
						array( 'heading' => 'Menu & Recipes', 'text' => 'Complete access to our signature drink recipes, food menu, seasonal specials, and supplier pricing.' ),
						array( 'heading' => 'Training Program', 'text' => 'Hands-on training for you and your team in coffee preparation, customer service, operations, and quality control.' ),
						array( 'heading' => 'Marketing Support', 'text' => 'Social media templates, local advertising guidelines, grand opening playbook, and ongoing promotional materials.' ),
					);
				}
				?>
				<?php foreach ( $wyg_cards as $wyg ) : ?>
				<div class="events-card">
					<h3><?php echo esc_html( isset( $wyg['heading'] ) ? $wyg['heading'] : '' ); ?></h3>
					<p><?php echo esc_html( isset( $wyg['text'] ) ? $wyg['text'] : '' ); ?></p>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php
	$f_metric_1_l = jnbcoffee_setting( 'franchise_metric_1_label' );
	if ( $f_metric_1_l ) :
	?>
	<section class="franchise-why" style="background:var(--jnb-white)">
		<div class="jnb-container">
			<div class="section-copy reveal" style="text-align:center;margin-bottom:2.5rem">
				<p class="eyebrow color-accent"><?php echo esc_html( jnbcoffee_setting( 'franchise_section_eyebrow', 'Why J&B Coffee' ) ); ?></p>
				<h2><?php echo esc_html( jnbcoffee_setting( 'franchise_section_title', 'Built for franchise success.' ) ); ?></h2>
			</div>
			<div class="franchise-metrics">
				<?php for ( $mi = 1; $mi <= 4; $mi++ ) :
					$ml = jnbcoffee_setting( 'franchise_metric_' . $mi . '_label' );
					$mt = jnbcoffee_setting( 'franchise_metric_' . $mi . '_text' );
					if ( ! $ml ) { continue; }
				?>
				<div class="franchise-metric">
					<strong><?php echo esc_html( $ml ); ?></strong>
					<span><?php echo esc_html( $mt ); ?></span>
				</div>
				<?php endfor; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php
	$f_feat_1_t = jnbcoffee_setting( 'franchise_feature_1_title' );
	if ( $f_feat_1_t ) :
	?>
	<section style="background:var(--jnb-soft);padding:3rem 0">
		<div class="jnb-container">
			<div class="franchise-features">
				<?php for ( $fi = 1; $fi <= 3; $fi++ ) :
					$ft = jnbcoffee_setting( 'franchise_feature_' . $fi . '_title' );
					$fx = jnbcoffee_setting( 'franchise_feature_' . $fi . '_text' );
					if ( ! $ft ) { continue; }
				?>
				<div class="franchise-feature">
					<div class="franchise-feature-icon" aria-hidden="true">
						<?php
						$icons = array( "\xe2\x98\x95", "\xf0\x9f\x92\xa1", "\xf0\x9f\x93\x88" );
						echo $icons[ ( $fi - 1 ) % 3 ];
						?>
					</div>
					<h3><?php echo esc_html( $ft ); ?></h3>
					<p><?php echo esc_html( $fx ); ?></p>
				</div>
				<?php endfor; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<section class="form-section" id="franchise-inquiry">
		<div class="jnb-container form-grid">
			<div class="section-copy reveal">
				<p class="eyebrow color-accent"><?php echo esc_html( jnbcoffee_design_setting( 'franchise_form_eyebrow', 'Take the Next Step' ) ); ?></p>
				<h2><?php echo esc_html( jnbcoffee_design_setting( 'franchise_form_title', 'Interested in Franchising?' ) ); ?></h2>
				<p><?php echo esc_html( jnbcoffee_design_setting( 'franchise_form_text', 'Tell us a little about yourself and we will get back to you with everything you need to know about owning a J&B Coffee franchise.' ) ); ?></p>
			</div>
			<?php get_template_part( 'template-parts/form', 'inquiry', array( 'type' => 'franchise' ) ); ?>
		</div>
	</section>

	<?php get_template_part( 'template-parts/section', 'faq' ); ?>
</main>
<?php get_footer(); ?>
