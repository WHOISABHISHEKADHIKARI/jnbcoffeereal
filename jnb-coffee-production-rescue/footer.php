<footer class="site-footer">
	<div class="jnb-container footer-grid">
		<div>
			<?php if ( jnbcoffee_asset_exists( 'logo.png' ) ) : ?>
			<img class="footer-logo" src="<?php echo esc_url( jnbcoffee_asset( 'logo.png' ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="120" height="68">
			<?php else : ?>
			<span class="footer-logo-mark">J&B</span>
			<?php endif; ?>
			<p><?php bloginfo( 'description' ); ?></p>
		</div>
		<div>
			<h3><?php esc_html_e( 'Key Pages', 'jnbcoffee' ); ?></h3>
			<p><a href="<?php echo esc_url( jnbcoffee_page_url( 'menu' ) ); ?>"><?php esc_html_e( 'Menu', 'jnbcoffee' ); ?></a></p>
			<p><a href="<?php echo esc_url( jnbcoffee_page_url( 'events' ) ); ?>"><?php esc_html_e( 'Events', 'jnbcoffee' ); ?></a></p>
			<p><a href="<?php echo esc_url( jnbcoffee_page_url( 'training' ) ); ?>"><?php esc_html_e( 'Training', 'jnbcoffee' ); ?></a></p>
			<p><a href="<?php echo esc_url( jnbcoffee_page_url( 'franchise' ) ); ?>"><?php esc_html_e( 'Franchise', 'jnbcoffee' ); ?></a></p>
		</div>
		<div>
			<h3><?php esc_html_e( 'Contact', 'jnbcoffee' ); ?></h3>
			<p><a href="<?php echo esc_url( jnbcoffee_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Get in Touch', 'jnbcoffee' ); ?></a></p>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
