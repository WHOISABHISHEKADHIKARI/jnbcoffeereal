<?php
/**
 * Comprehensive SEO Framework for Blog Posts
 * Adds enhanced SEO meta fields and schema markup
 *
 * @package jnbcoffee
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Add enhanced SEO meta box for posts only (lower priority to avoid conflicts with Yoast)
add_action( 'add_meta_boxes', 'jnbcoffee_seo_framework_meta_box', 20 );

function jnbcoffee_seo_framework_meta_box() {
	add_meta_box( 'jnb_seo_framework', __( 'Blog SEO Framework', 'jnbcoffee' ), 'jnbcoffee_render_seo_framework_meta_box', 'post', 'normal', 'default' );
}

function jnbcoffee_render_seo_framework_meta_box( $post ) {
	wp_nonce_field( 'jnbcoffee_save_seo_framework', 'jnbcoffee_seo_framework_nonce' );
	?>
	<div class="jnb-admin-section">
		<h4><?php esc_html_e( 'Blog SEO Framework', 'jnbcoffee' ); ?></h4>
		<?php
		jnbcoffee_render_field( array( 'key' => 'seo_slug', 'label' => __( 'SEO Slug', 'jnbcoffee' ), 'type' => 'text', 'placeholder' => __( 'URL-friendly slug', 'jnbcoffee' ), 'helper' => __( 'Custom URL slug (leave blank to auto-generate)', 'jnbcoffee' ) ), get_post_meta( $post->ID, '_jnb_seo_slug', true ), 'jnb_seo_framework' );
		jnbcoffee_render_field( array( 'key' => 'seo_secondary_keywords', 'label' => __( 'Secondary Keywords', 'jnbcoffee' ), 'type' => 'text', 'placeholder' => __( 'Comma-separated secondary keywords', 'jnbcoffee' ), 'helper' => __( 'e.g. specialty coffee, coffee brewing, coffee culture', 'jnbcoffee' ) ), get_post_meta( $post->ID, '_jnb_seo_secondary_keywords', true ), 'jnb_seo_framework' );
		jnbcoffee_render_field( array( 'key' => 'seo_longtail_keywords', 'label' => __( 'Long-tail Keywords', 'jnbcoffee' ), 'type' => 'textarea', 'placeholder' => __( 'One per line', 'jnbcoffee' ), 'helper' => __( 'Long-tail search phrases (one per line)', 'jnbcoffee' ) ), get_post_meta( $post->ID, '_jnb_seo_longtail_keywords', true ), 'jnb_seo_framework' );
		jnbcoffee_render_field( array( 'key' => 'seo_internal_links', 'label' => __( 'Internal Link Suggestions', 'jnbcoffee' ), 'type' => 'textarea', 'placeholder' => __( 'One per line: URL|Anchor text', 'jnbcoffee' ), 'helper' => __( 'Suggested internal links (format: https://example.com/page|Anchor Text)', 'jnbcoffee' ) ), get_post_meta( $post->ID, '_jnb_seo_internal_links', true ), 'jnb_seo_framework' );
		jnbcoffee_render_field( array( 'key' => 'seo_external_sources', 'label' => __( 'External Authority Sources', 'jnbcoffee' ), 'type' => 'textarea', 'placeholder' => __( 'One per line: URL|Source name', 'jnbcoffee' ), 'helper' => __( 'Authority sources to cite (format: https://example.com|Source Name)', 'jnbcoffee' ) ), get_post_meta( $post->ID, '_jnb_seo_external_sources', true ), 'jnb_seo_framework' );
		?>
	</div>
	<div class="jnb-admin-section">
		<h4><?php esc_html_e( 'AI Citation Optimization', 'jnbcoffee' ); ?></h4>
		<?php
		jnbcoffee_render_field( array( 'key' => 'seo_key_takeaways', 'label' => __( 'Key Takeaways', 'jnbcoffee' ), 'type' => 'textarea', 'placeholder' => __( 'Bullet points of main insights', 'jnbcoffee' ), 'helper' => __( '3-5 bullet points summarizing key insights (one per line)', 'jnbcoffee' ) ), get_post_meta( $post->ID, '_jnb_seo_key_takeaways', true ), 'jnb_seo_framework' );
		jnbcoffee_render_field( array( 'key' => 'seo_expert_insights', 'label' => __( 'Expert Insights', 'jnbcoffee' ), 'type' => 'textarea', 'placeholder' => __( 'Expert quotes or insights', 'jnbcoffee' ), 'helper' => __( 'Expert quotes or insights (one per line)', 'jnbcoffee' ) ), get_post_meta( $post->ID, '_jnb_seo_expert_insights', true ), 'jnb_seo_framework' );
		jnbcoffee_render_field( array( 'key' => 'seo_data_research', 'label' => __( 'Data & Research', 'jnbcoffee' ), 'type' => 'textarea', 'placeholder' => __( 'Statistics and research findings', 'jnbcoffee' ), 'helper' => __( 'Statistics and research findings with sources (one per line)', 'jnbcoffee' ) ), get_post_meta( $post->ID, '_jnb_seo_data_research', true ), 'jnb_seo_framework' );
		?>
	</div>
	<div class="jnb-admin-section">
		<h4><?php esc_html_e( 'FAQ Schema', 'jnbcoffee' ); ?></h4>
		<?php
		jnbcoffee_render_field( array( 'key' => 'seo_faq_questions', 'label' => __( 'FAQ Questions', 'jnbcoffee' ), 'type' => 'textarea', 'placeholder' => __( 'One per line: Question|Answer', 'jnbcoffee' ), 'helper' => __( 'FAQ pairs for schema markup (format: Question?|Answer text)', 'jnbcoffee' ) ), get_post_meta( $post->ID, '_jnb_seo_faq_questions', true ), 'jnb_seo_framework' );
		?>
	</div>
	<div class="jnb-admin-section">
		<h4><?php esc_html_e( 'Social Media Content', 'jnbcoffee' ); ?></h4>
		<?php
		jnbcoffee_render_field( array( 'key' => 'seo_social_caption', 'label' => __( 'Social Media Caption', 'jnbcoffee' ), 'type' => 'textarea', 'placeholder' => __( 'Caption for Facebook/Instagram', 'jnbcoffee' ) ), get_post_meta( $post->ID, '_jnb_seo_social_caption', true ), 'jnb_seo_framework' );
		jnbcoffee_render_field( array( 'key' => 'seo_pinterest_title', 'label' => __( 'Pinterest Title', 'jnbcoffee' ), 'type' => 'text', 'placeholder' => __( 'Pinterest pin title', 'jnbcoffee' ) ), get_post_meta( $post->ID, '_jnb_seo_pinterest_title', true ), 'jnb_seo_framework' );
		jnbcoffee_render_field( array( 'key' => 'seo_linkedin_post', 'label' => __( 'LinkedIn Post Copy', 'jnbcoffee' ), 'type' => 'textarea', 'placeholder' => __( 'LinkedIn post content', 'jnbcoffee' ) ), get_post_meta( $post->ID, '_jnb_seo_linkedin_post', true ), 'jnb_seo_framework' );
		?>
	</div>
	<?php
}

// Save the SEO framework meta fields
add_action( 'save_post', 'jnbcoffee_save_seo_framework_meta' );

function jnbcoffee_save_seo_framework_meta( $post_id ) {
	if ( ! isset( $_POST['jnbcoffee_seo_framework_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jnbcoffee_seo_framework_nonce'] ) ), 'jnbcoffee_save_seo_framework' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) || empty( $_POST['jnb_seo_framework'] ) || ! is_array( $_POST['jnb_seo_framework'] ) ) {
		return;
	}
	
	$fields_to_save = array(
		'seo_slug',
		'seo_secondary_keywords',
		'seo_longtail_keywords',
		'seo_internal_links',
		'seo_external_sources',
		'seo_key_takeaways',
		'seo_expert_insights',
		'seo_data_research',
		'seo_faq_questions',
		'seo_social_caption',
		'seo_pinterest_title',
		'seo_linkedin_post',
	);
	
	foreach ( $fields_to_save as $field ) {
		$value = isset( $_POST['jnb_seo_framework'][ $field ] ) ? sanitize_textarea_field( wp_unslash( $_POST['jnb_seo_framework'][ $field ] ) ) : '';
		update_post_meta( $post_id, '_jnb_' . $field, $value );
	}
}

// Output FAQ schema JSON-LD
add_action( 'wp_head', 'jnbcoffee_output_faq_schema' );

function jnbcoffee_output_faq_schema() {
	if ( ! is_single() ) {
		return;
	}
	
	$post_id = get_the_ID();
	$faq_questions = get_post_meta( $post_id, '_jnb_seo_faq_questions', true );
	
	if ( empty( $faq_questions ) ) {
		return;
	}
	
	$faq_items = array();
	$lines = explode( "\n", $faq_questions );
	
	foreach ( $lines as $line ) {
		$parts = explode( '|', $line, 2 );
		if ( count( $parts ) === 2 ) {
			$faq_items[] = array(
				'@type'          => 'Question',
				'name'           => sanitize_text_field( $parts[0] ),
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => sanitize_text_field( $parts[1] ),
				),
			);
		}
	}
	
	if ( empty( $faq_items ) ) {
		return;
	}
	
	$schema = array(
		'@context' => 'https://schema.org',
		'@type'    => 'FAQPage',
		'mainEntity' => $faq_items,
	);
	
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}

// Helper function to get SEO framework field
function jnbcoffee_get_seo_field( $field, $post_id = 0 ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	return get_post_meta( $post_id, '_jnb_' . $field, true );
}

// Helper function to parse FAQ questions
function jnbcoffee_parse_faq_questions( $faq_string ) {
	$faqs = array();
	if ( empty( $faq_string ) ) {
		return $faqs;
	}
	
	$lines = explode( "\n", $faq_string );
	foreach ( $lines as $line ) {
		$parts = explode( '|', $line, 2 );
		if ( count( $parts ) === 2 ) {
			$faqs[] = array(
				'question' => sanitize_text_field( $parts[0] ),
				'answer'   => wp_kses_post( $parts[1] ),
			);
		}
	}
	
	return $faqs;
}

// Helper function to parse internal links
function jnbcoffee_parse_internal_links( $links_string ) {
	$links = array();
	if ( empty( $links_string ) ) {
		return $links;
	}
	
	$lines = explode( "\n", $links_string );
	foreach ( $lines as $line ) {
		$parts = explode( '|', $line, 2 );
		if ( count( $parts ) === 2 ) {
			$links[] = array(
				'url'   => esc_url( $parts[0] ),
				'anchor' => sanitize_text_field( $parts[1] ),
			);
		}
	}
	
	return $links;
}
