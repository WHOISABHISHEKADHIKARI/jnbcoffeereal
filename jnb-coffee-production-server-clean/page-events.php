<?php
/*
Template Name: Events
*/
get_header();
?>
<main id="primary">
	<section class="page-hero" style="min-height:40vh;display:flex;align-items:center;justify-content:center;text-align:center;padding:6rem 1rem;background:var(--jnb-soft)">
		<div class="jnb-container">
			<h1 style="margin:0;font-size:2.5rem;opacity:.4"><?php echo esc_html( jnbcoffee_design_setting( 'events_coming_soon', 'Coming Soon' ) ); ?></h1>
		</div>
	</section>
</main>
<?php get_footer(); ?>
