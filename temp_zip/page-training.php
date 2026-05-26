<?php
/*
Template Name: J&B Training
*/
get_header();
$howto_steps = array(
	array( 'name' => __( 'Choose your course', 'jnbcoffee' ), 'text' => __( 'Browse our barista, bartending, cooking, sushi, or hospitality programs.', 'jnbcoffee' ) ),
	array( 'name' => __( 'Contact us', 'jnbcoffee' ), 'text' => __( 'Fill out the enrollment form or call +977 984-5641441.', 'jnbcoffee' ) ),
	array( 'name' => __( 'Confirm your schedule', 'jnbcoffee' ), 'text' => __( 'Select your preferred duration — 2 weeks to 3 months.', 'jnbcoffee' ) ),
	array( 'name' => __( 'Start training', 'jnbcoffee' ), 'text' => __( 'Attend hands-on sessions with expert instructors in Hetauda.', 'jnbcoffee' ) ),
	array( 'name' => __( 'Get certified', 'jnbcoffee' ), 'text' => __( 'Receive a completion certificate and job placement support.', 'jnbcoffee' ) ),
);
$howto_json = array();
foreach ( $howto_steps as $step ) {
	$howto_json[] = array( '@type' => 'HowToStep', 'name' => $step['name'], 'text' => $step['text'] );
}
echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'HowTo', 'name' => __( 'How to Enroll in J&B Coffee Training', 'jnbcoffee' ), 'description' => __( 'Steps to join our professional training programs in Hetauda, Nepal.', 'jnbcoffee' ), 'step' => $howto_json ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";

$durations = jnbcoffee_training_durations();
$eyebrow = jnbcoffee_setting( 'training_hero_eyebrow', 'Learn With Us' );
$subtitle = jnbcoffee_setting( 'training_hero_subtitle', 'Professional training programs in hospitality, culinary arts, and barista skills. Start your journey in Hetauda, Nepal.' );
$hero_img = jnbcoffee_setting( 'hero_image_training' );
$section_title = jnbcoffee_setting( 'training_section_title', 'Choose your path in hospitality.' );
$dur_title = jnbcoffee_setting( 'training_durations_title', 'Program Durations' );
$dur_subtitle = jnbcoffee_setting( 'training_durations_subtitle', 'Flexible training that fits your schedule.' );
?>
<main id="primary">
	<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/page', 'hero', array( 'image_url' => $hero_img, 'eyebrow' => $eyebrow, 'subtitle' => $subtitle, 'alt' => __( 'J&B Coffee training programs in Hetauda, Nepal', 'jnbcoffee' ) ) ); endwhile; ?>

	<?php
	$course_query = new WP_Query( array(
		'post_type'      => 'course',
		'posts_per_page' => -1,
		'meta_query'     => array(
			'relation' => 'AND',
			array( 'key' => '_course_status', 'value' => 'show' ),
			'order_clause' => array( 'key' => '_course_order', 'type' => 'NUMERIC' ),
		),
		'orderby'        => 'order_clause',
		'order'          => 'ASC',
		'suppress_filters' => true,
	) );
	?>
	<section class="train-courses" id="courses">
		<div class="jnb-container">
			<div class="section-heading">
				<span class="jnb-eyebrow" style="color:var(--jnb-primary)"><?php esc_html_e( 'Our Courses', 'jnbcoffee' ); ?></span>
				<h2><?php echo esc_html( $section_title ); ?></h2>
				<p><?php esc_html_e( 'Hands-on training led by industry professionals. Each program includes multiple levels to match your experience.', 'jnbcoffee' ); ?></p>
			</div>
			<?php if ( $course_query->have_posts() ) : ?>
			<div class="train-course-grid">
				<?php
				$course_schemas = array();
				while ( $course_query->have_posts() ) : $course_query->the_post();
					$pid       = get_the_ID();
					$cname     = get_the_title();
					$cdesc     = get_the_excerpt() ?: get_the_content();
					$course_fallbacks = array( 'cake.jpg', 'latte.jpg', 'hero.jpg', 'events.jpg', 'cake.jpg', 'latte.jpg', 'hero.jpg', 'events.jpg', 'cake.jpg', 'latte.jpg' );
					$fb_key = $pid % count( $course_fallbacks );
					$cimg      = jnbcoffee_post_image( $pid, $course_fallbacks[ $fb_key ], 'jnb-spotlight' );
					$cimg_alt  = get_the_title();
					$letter    = mb_strtoupper( mb_substr( $cname, 0, 1 ) );
					$colors    = array( '#7a3a3a', '#240202', '#5e2525', '#8c4a4a', '#6b2f2f', '#9e5a5a', '#4a1a1a', '#7a3a3a', '#5e2525', '#8c4a4a' );
					$bg_idx    = $pid % count( $colors );
					$bg_color  = $colors[ $bg_idx ];
					$levels = get_post_meta( $pid, '_course_levels', true );
					if ( ! is_array( $levels ) ) $levels = array();
					$course_id    = 'course-' . $pid;
					$level_count  = count( $levels );
					$level_colors = array( '#e8d5c4', '#d4b8a0', '#7a3a3a', '#240202' );
					$level_texts  = array( '#240202', '#240202', '#ffffff', '#ffffff' );
				?>
				<article class="train-spotlight" id="<?php echo esc_attr( $course_id ); ?>">
					<div class="train-spotlight-frame">
						<div class="train-spotlight-media">
							<?php if ( $cimg ) : ?>
								<img src="<?php echo esc_url( $cimg ); ?>" alt="<?php echo esc_attr( $cimg_alt ); ?>" width="600" height="480" loading="lazy">
							<?php else : ?>
								<div class="train-spotlight-placeholder" style="background:linear-gradient(135deg,<?php echo esc_attr( $bg_color ); ?>,<?php echo esc_attr( $colors[ ( $bg_idx + 1 ) % count( $colors ) ] ); ?>);">
									<span class="train-spotlight-initial"><?php echo esc_html( $letter ); ?></span>
								</div>
							<?php endif; ?>
						</div>
					</div>
					<div class="train-spotlight-main">
						<div class="train-spotlight-body">
							<h3 class="train-spotlight-title"><?php echo esc_html( $cname ); ?></h3>
							<?php if ( $cdesc ) : ?>
							<p class="train-spotlight-desc"><?php echo esc_html( $cdesc ); ?></p>
							<?php endif; ?>
						</div>
						<?php if ( $level_count > 0 ) : ?>
						<div class="train-spotlight-levels">
							<?php foreach ( $levels as $li => $lv ) : $level_num = $li + 1;
								$lname   = isset( $lv['name'] ) ? $lv['name'] : '';
								$ltiming = isset( $lv['timing'] ) ? $lv['timing'] : '';
								$lprice  = isset( $lv['price'] ) ? $lv['price'] : '';
								$syllabi = isset( $lv['syllabus'] ) && is_array( $lv['syllabus'] ) ? $lv['syllabus'] : array();
								$filtered = array_filter( $syllabi );
								$lv_bg = $level_colors[ $level_num - 1 ];
								$lv_txt = $level_texts[ $level_num - 1 ];
							?>
							<div class="train-spotlight-level" style="--lvl-clr:<?php echo esc_attr( $lv_bg ); ?>;">
								<div class="train-spotlight-lvl-head">
									<span class="train-spotlight-lvl-badge" style="background:<?php echo esc_attr( $lv_bg ); ?>;color:<?php echo esc_attr( $lv_txt ); ?>;">L<?php echo intval( $level_num ); ?></span>
									<span class="train-spotlight-lvl-name"><?php echo esc_html( $lname ); ?></span>
									<?php if ( $ltiming ) : ?>
									<span class="train-spotlight-lvl-time"><?php echo esc_html( $ltiming ); ?></span>
									<?php endif; ?>
									<?php if ( $lprice ) : ?>
									<span class="train-spotlight-lvl-price"><?php echo esc_html( $lprice ); ?></span>
									<?php endif; ?>
								</div>
								<?php if ( ! empty( $filtered ) ) : ?>
								<ul class="train-spotlight-lvl-list">
									<?php foreach ( $syllabi as $item ) : $item = trim( $item ); if ( $item ) : ?>
									<li><?php echo esc_html( $item ); ?></li>
									<?php endif; endforeach; ?>
								</ul>
								<?php endif; ?>
								<a href="#train-enroll" class="train-spotlight-lvl-enroll" data-course="<?php echo esc_attr( $cname ); ?>" data-level="<?php echo esc_attr( $lname ); ?>">
									<?php esc_html_e( 'Book Your Seat', 'jnbcoffee' ); ?>
									<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
								</a>
							</div>
							<?php endforeach; ?>
						</div>
						<?php endif; ?>
					</div>
				</article>
				<?php
				$cname_clean = esc_js( $cname );
				$cdesc_clean = esc_js( wp_strip_all_tags( $cdesc ) );
				$provider    = esc_js( jnbcoffee_setting( 'brand_name', 'J&B Coffee' ) );
				$has_image   = $cimg ? esc_url( $cimg ) : '';
				$cschema     = array( '@type' => 'Course', 'name' => $cname_clean, 'description' => $cdesc_clean, 'provider' => array( '@type' => 'Organization', 'name' => $provider, 'sameAs' => home_url() ) );
				if ( $has_image ) $cschema['image'] = $has_image;
				if ( ! empty( $levels ) ) {
					$has_offer = false;
					foreach ( $levels as $li_lv ) {
						if ( ! empty( $li_lv['price'] ) ) { $has_offer = true; break; }
					}
					if ( $has_offer ) {
						$offers = array();
						foreach ( $levels as $li_lv ) {
							if ( ! empty( $li_lv['price'] ) ) {
								$offers[] = array( '@type' => 'Offer', 'name' => ( $li_lv['name'] ?: 'Level' ) . ' (' . $li_lv['price'] . ')', 'price' => preg_replace( '/[^0-9.]/', '', $li_lv['price'] ), 'priceCurrency' => 'NPR', 'availability' => 'https://schema.org/InStock' );
							}
						}
						if ( ! empty( $offers ) ) $cschema['offers'] = $offers;
					}
				}
				$course_schemas[] = $cschema;
				endwhile; wp_reset_postdata();
				if ( ! empty( $course_schemas ) ) {
					echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $course_schemas ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
				}
				?>
			</div>
			<?php else : ?>
			<p style="text-align:center;color:var(--jnb-muted);padding:40px 0;"><?php esc_html_e( 'Courses are being added. Check back soon.', 'jnbcoffee' ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="train-steps">
		<div class="jnb-container">
			<div class="section-heading">
				<span class="jnb-eyebrow" style="color:var(--jnb-primary)"><?php esc_html_e( 'How It Works', 'jnbcoffee' ); ?></span>
				<h2><?php esc_html_e( 'Your path to certification.', 'jnbcoffee' ); ?></h2>
			</div>
			<div class="train-steps-grid">
				<?php foreach ( $howto_steps as $i => $step ) : $num = $i + 1; ?>
				<div class="train-step-card">
					<span class="train-step-num">0<?php echo intval( $num ); ?></span>
					<h3><?php echo esc_html( $step['name'] ); ?></h3>
					<p><?php echo esc_html( $step['text'] ); ?></p>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="train-benefits" style="background:var(--jnb-soft)">
		<div class="jnb-container">
			<div class="section-heading">
				<span class="jnb-eyebrow" style="color:var(--jnb-primary)"><?php esc_html_e( 'Why Train With Us', 'jnbcoffee' ); ?></span>
				<h2><?php esc_html_e( 'Built for your growth.', 'jnbcoffee' ); ?></h2>
			</div>
			<div class="train-benefits-grid">
				<div class="train-benefit-card">
					<span class="train-benefit-icon">&#9733;</span>
					<h3><?php esc_html_e( 'Expert Instructors', 'jnbcoffee' ); ?></h3>
					<p><?php esc_html_e( 'Learn from certified professionals with years of industry experience in hospitality and culinary arts.', 'jnbcoffee' ); ?></p>
				</div>
				<div class="train-benefit-card">
					<span class="train-benefit-icon">&#9998;</span>
					<h3><?php esc_html_e( 'Hands-On Training', 'jnbcoffee' ); ?></h3>
					<p><?php esc_html_e( 'Practice with real equipment in our dedicated training lab. Theory meets practical from day one.', 'jnbcoffee' ); ?></p>
				</div>
				<div class="train-benefit-card">
					<span class="train-benefit-icon">&#10003;</span>
					<h3><?php esc_html_e( 'Certification', 'jnbcoffee' ); ?></h3>
					<p><?php esc_html_e( 'Earn a verified completion certificate with QR code verification for each program level.', 'jnbcoffee' ); ?></p>
				</div>
				<div class="train-benefit-card">
					<span class="train-benefit-icon">&#8594;</span>
					<h3><?php esc_html_e( 'Placement Support', 'jnbcoffee' ); ?></h3>
					<p><?php esc_html_e( 'Get job placement assistance and career guidance after completing your training program.', 'jnbcoffee' ); ?></p>
				</div>
			</div>
		</div>
	</section>

	<section class="train-durations">
		<div class="jnb-container">
			<div class="section-heading">
				<h2><?php echo esc_html( $dur_title ); ?></h2>
				<span class="jnb-eyebrow" style="color:var(--jnb-primary)"><?php echo esc_html( $dur_subtitle ); ?></span>
				<p><?php esc_html_e( 'Choose the duration that works best for your schedule and learning goals.', 'jnbcoffee' ); ?></p>
			</div>
			<div class="train-dur-grid">
				<?php foreach ( array( 'l1', 'l2', 'l3', 'l4' ) as $dk ) :
					$d = isset( $durations[ $dk ] ) ? $durations[ $dk ] : array();
					$dname = isset( $d['name'] ) ? $d['name'] : '';
					$ddesc = isset( $d['desc'] ) ? $d['desc'] : '';
					$ditems = isset( $d['items'] ) ? $d['items'] : '';
					$dlevel = str_replace( 'l', '', $dk );
				?>
				<div class="train-dur-card">
					<span class="train-dur-badge train-dur-badge-<?php echo esc_attr( $dlevel ); ?>">L<?php echo esc_html( $dlevel ); ?></span>
					<h3><?php echo esc_html( $dname ); ?></h3>
					<p><?php echo esc_html( $ddesc ); ?></p>
					<?php if ( $ditems ) : $items = explode( '|', $ditems ); ?>
					<ul class="train-dur-list">
						<?php foreach ( $items as $item ) : $item = trim( $item ); if ( $item ) : ?>
						<li><?php echo esc_html( $item ); ?></li>
						<?php endif; endforeach; ?>
					</ul>
					<?php endif; ?>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="train-enroll" id="train-enroll">
		<div class="jnb-container form-grid">
			<div class="section-copy reveal">
				<p class="eyebrow color-accent"><?php esc_html_e( 'Enroll Now', 'jnbcoffee' ); ?></p>
				<h2><?php esc_html_e( 'Ready to start your training?', 'jnbcoffee' ); ?></h2>
				<p><?php esc_html_e( 'Tell us which course interests you and we will share the full details, schedule, and fees.', 'jnbcoffee' ); ?></p>
				<div class="train-promo" style="margin-top:24px;padding:20px;background:var(--jnb-soft);border-radius:var(--jnb-radius);border:1px solid var(--jnb-border);">
					<span style="display:block;font-weight:800;color:var(--jnb-primary);font-size:.75rem;text-transform:uppercase;letter-spacing:.08em;margin-bottom:4px;"><?php esc_html_e( 'Promo', 'jnbcoffee' ); ?></span>
					<p style="margin:0;font-size:.9rem;"><?php echo esc_html( jnbcoffee_setting( 'promo_banner_text', 'Get 10% instant bonus on joining J&B Coffee Training Bar' ) ); ?></p>
				</div>
			</div>
			<?php get_template_part( 'template-parts/form', 'inquiry', array( 'type' => 'training' ) ); ?>
		</div>
	</section>

	<?php get_template_part( 'template-parts/section', 'faq' ); ?>
</main>
<?php get_footer(); ?>
