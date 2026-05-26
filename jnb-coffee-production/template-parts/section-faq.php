<?php
$faq_items = get_posts( array( 'post_type' => 'faq', 'posts_per_page' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC', 'post_status' => 'publish' ) );
$faq_answers = array();
if ( $faq_items ) {
	$faq_json = array();
	foreach ( $faq_items as $faq_post ) {
		$faq_json[] = array(
			'@type'          => 'Question',
			'name'           => get_the_title( $faq_post ),
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => wp_strip_all_tags( get_post_meta( $faq_post->ID, '_jnb_answer', true ) ?: $faq_post->post_content ),
			),
		);
	}
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faq_json ), JSON_UNESCAPED_SLASHES ) . "</script>\n";
}
if ( $faq_items ) : ?>
<section class="faq-section">
	<div class="jnb-container">
		<div class="section-heading reveal">
			<p class="eyebrow color-accent"><?php echo esc_html( jnbcoffee_design_setting( 'faq_section_eyebrow', 'FAQ' ) ); ?></p>
			<h2><?php echo esc_html( jnbcoffee_design_setting( 'faq_section_title', 'Everything about J&B Coffee Hetauda | menu, events, workspace & more' ) ); ?></h2>
			<p><?php echo esc_html( jnbcoffee_design_setting( 'faq_section_text', 'Find answers about Hetauda best specialty coffee shop: private dining, birthday parties, co-working space, cakes, opening hours, and booking your next event.' ) ); ?></p>
		</div>
		<div class="faq-list" itemscope itemtype="https://schema.org/FAQPage">
			<?php foreach ( $faq_items as $faq_post ) : ?>
				<details class="faq-item reveal" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
					<summary itemprop="name"><?php echo esc_html( get_the_title( $faq_post ) ); ?></summary>
					<div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
						<p itemprop="text"><?php echo esc_html( get_post_meta( $faq_post->ID, '_jnb_answer', true ) ?: $faq_post->post_content ); ?></p>
					</div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>
