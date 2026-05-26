<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="<?php bloginfo( 'description' ); ?>">
	
	<!-- Open Graph / Facebook -->
	<meta property="og:type" content="website">
	<meta property="og:url" content="<?php echo esc_url( home_url( '/' ) ); ?>">
	<meta property="og:title" content="<?php wp_title( '|', true, 'right' ); ?>">
	<meta property="og:description" content="<?php bloginfo( 'description' ); ?>">
	<meta property="og:image" content="<?php echo esc_url( get_parent_theme_file_uri( 'images/hero.png' ) ); ?>">

	<!-- Twitter -->
	<meta property="twitter:card" content="summary_large_image">
	<meta property="twitter:url" content="<?php echo esc_url( home_url( '/' ) ); ?>">
	<meta property="twitter:title" content="<?php wp_title( '|', true, 'right' ); ?>">
	<meta property="twitter:description" content="<?php bloginfo( 'description' ); ?>">
	<meta property="twitter:image" content="<?php echo esc_url( get_parent_theme_file_uri( 'images/hero.png' ) ); ?>">

	<?php wp_head(); ?>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
	<style>
		h1, h2, h3, h4, h5, h6 { font-family: 'Nunito Sans', sans-serif; }
		body { font-family: 'Poppins', sans-serif; }
	</style>
</head>
<body <?php body_class( 'min-h-screen bg-background overflow-x-hidden' ); ?> x-data="{ mobileOpen: false, isScrolled: false }" @scroll.window="isScrolled = window.scrollY > 30">

<?php 
$transparent = is_front_page(); 
$phone = get_theme_mod('jnbcoffee_phone', '+977 980-000-0000');
$email = get_theme_mod('jnbcoffee_email', 'hello@jnbcoffee.com.np');
?>

<header :class="isScrolled || !<?php echo $transparent ? 'true' : 'false'; ?> ? 'bg-white/95 backdrop-blur-md shadow-sm py-2' : 'bg-transparent py-4'" 
		class="fixed top-0 w-full z-50 transition-all duration-500">
	<div class="container mx-auto px-5 md:px-8 flex items-center justify-between">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center group max-w-[250px] md:max-w-none">
			<?php 
			$custom_logo_id = get_theme_mod( 'custom_logo' );
			$logo = wp_get_attachment_image_src( $custom_logo_id , 'full' );
			if ( has_custom_logo() && $logo ) {
				echo '<img src="' . esc_url( $logo[0] ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" class="h-10 md:h-12 w-auto transition-transform duration-300 group-hover:scale-105" style="image-rendering: -webkit-optimize-contrast;">';
			} else {
				$fallback_logo = get_parent_theme_file_uri( 'images/logo.png' );
				echo '<img src="' . esc_url( $fallback_logo ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" class="h-10 md:h-12 w-auto transition-transform duration-300 group-hover:scale-105" style="image-rendering: -webkit-optimize-contrast;" onerror="this.outerHTML=\'<span class=\\\'text-lg md:text-2xl font-bold text-primary tracking-tight leading-none shrink-0\\\'>' . esc_html( get_bloginfo( 'name' ) ) . '</span>\'">';
			}
			?>
		</a>

		<nav class="hidden lg:flex items-center gap-7 text-[15px] font-medium">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'items_wrap'     => '%3$s',
					'fallback_cb'    => false,
					'walker'         => new JNBCoffee_Walker_Nav_Menu( $transparent ),
				) );
			} else {
				echo '<p class="text-xs text-muted-foreground">' . esc_html__( 'Please assign a menu to the Primary location.', 'jnbcoffee' ) . '</p>';
			}
			?>
		</nav>

		<div class="flex items-center gap-3">
			<a href="<?php echo esc_url( jnbcoffee_get_page_link('events') ); ?>" class="hidden lg:flex bg-accent hover:bg-accent/85 text-white rounded-full px-6 h-10 text-sm font-semibold shadow-md hover:shadow-lg transition-all items-center">
				<?php esc_html_e( 'Book a Table', 'jnbcoffee' ); ?>
			</a>
			<button class="lg:hidden p-2 rounded-lg" @click="mobileOpen = true" aria-label="<?php esc_attr_e( 'Open menu', 'jnbcoffee' ); ?>">
				<i data-lucide="menu" :class="isScrolled || !<?php echo $transparent ? 'true' : 'false'; ?> ? 'text-foreground' : 'text-white drop-shadow'"></i>
			</button>
		</div>
	</div>
</header>

<!-- Mobile Menu -->
<template x-if="mobileOpen">
	<div class="fixed inset-0 z-[100] bg-black/60 backdrop-blur-sm" @click="mobileOpen = false">
		<div class="absolute right-0 top-0 h-full w-72 bg-white shadow-2xl flex flex-col p-8" @click.stop>
			<div class="flex justify-between items-center mb-10">
				<?php 
				if ( has_custom_logo() ) {
					echo '<img src="' . esc_url( $logo[0] ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" class="h-12 w-auto">';
				} else {
					echo '<span class="text-2xl font-bold text-primary">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
				}
				?>
				<button @click="mobileOpen = false" class="p-2 rounded-full hover:bg-muted transition-colors" aria-label="Close menu">
					<i data-lucide="x" class="w-5 h-5"></i>
				</button>
			</div>
			<nav class="flex flex-col gap-5">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-xl font-semibold text-foreground hover:text-accent transition-colors"><?php esc_html_e( 'Home', 'jnbcoffee' ); ?></a>
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu( array(
						'theme_location' => 'primary',
						'container'      => false,
						'items_wrap'     => '%3$s',
						'walker'         => new JNBCoffee_Mobile_Walker_Nav_Menu(),
					) );
				}
				?>
			</nav>
			<a href="<?php echo esc_url( home_url( '/events' ) ); ?>" class="mt-auto bg-accent hover:bg-accent/85 text-white rounded-full h-12 font-semibold flex items-center justify-center">
				<?php esc_html_e( 'Book a Table', 'jnbcoffee' ); ?>
			</a>
		</div>
	</div>
</template>

<?php
/**
 * Custom Walkers for Menus
 */
class JNBCoffee_Walker_Nav_Menu extends Walker_Nav_Menu {
	private $transparent;
	public function __construct( $transparent ) {
		$this->transparent = $transparent;
	}
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes = empty( $item->classes ) ? array() : (array) $item->classes;
		$active_class = in_array( 'current-menu-item', $classes ) ? 'text-accent after:w-full' : 'after:w-0 hover:after:w-full';
		$color_class = $this->transparent ? 'text-white drop-shadow' : 'text-foreground';
		
		$output .= '<a href="' . esc_url( $item->url ) . '" class="transition-colors duration-200 hover:text-accent relative after:content-[\'\'] after:absolute after:-bottom-1 after:left-0 after:h-0.5 after:bg-accent after:transition-all after:duration-300 ' . $active_class . ' ' . $color_class . '">';
		$output .= esc_html( $item->title );
		$output .= '</a>';
	}
}

class JNBCoffee_Mobile_Walker_Nav_Menu extends Walker_Nav_Menu {
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes = empty( $item->classes ) ? array() : (array) $item->classes;
		$active_class = in_array( 'current-menu-item', $classes ) ? 'text-accent' : 'text-foreground hover:text-accent';
		
		$output .= '<a href="' . esc_url( $item->url ) . '" class="text-xl font-semibold transition-colors ' . $active_class . '">';
		$output .= esc_html( $item->title );
		$output .= '</a>';
	}
}
?>
