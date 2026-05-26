( function( $ ) {
	// Site Title
	wp.customize( 'blogname', function( value ) {
		value.bind( function( newval ) {
			$( '.site-title' ).text( newval );
		} );
	} );

	// Hero Section
	wp.customize( 'jnbcoffee_hero_tag', function( value ) {
		value.bind( function( newval ) {
			$( '.hero-tagline' ).text( newval );
		} );
	} );
	wp.customize( 'jnbcoffee_hero_title', function( value ) {
		value.bind( function( newval ) {
			$( '.hero-title' ).html( newval.replace( /\n/g, '<br>' ) );
		} );
	} );
	wp.customize( 'jnbcoffee_hero_desc', function( value ) {
		value.bind( function( newval ) {
			$( '.hero-desc' ).text( newval );
		} );
	} );

	// Contact Info
	wp.customize( 'jnbcoffee_phone', function( value ) {
		value.bind( function( newval ) {
			$( '.contact-phone' ).text( newval ).attr( 'href', 'tel:' + newval.replace( /\D/g, '' ) );
		} );
	} );
	wp.customize( 'jnbcoffee_email', function( value ) {
		value.bind( function( newval ) {
			$( '.contact-email' ).text( newval ).attr( 'href', 'mailto:' + newval );
		} );
	} );
	wp.customize( 'jnbcoffee_address', function( value ) {
		value.bind( function( newval ) {
			$( '.contact-address' ).text( newval );
		} );
	} );

	// Footer CTA
	wp.customize( 'jnbcoffee_footer_cta_title', function( value ) {
		value.bind( function( newval ) {
			$( '.footer-cta-title' ).text( newval );
		} );
	} );
	wp.customize( 'jnbcoffee_footer_cta_desc', function( value ) {
		value.bind( function( newval ) {
			$( '.footer-cta-desc' ).text( newval );
		} );
	} );

	// Stats
	for ( let i = 1; i <= 4; i++ ) {
		wp.customize( 'jnbcoffee_stat_number_' + i, function( value ) {
			value.bind( function( newval ) {
				$( '.stat-number-' + i ).text( newval );
			} );
		} );
		wp.customize( 'jnbcoffee_stat_label_' + i, function( value ) {
			value.bind( function( newval ) {
				$( '.stat-label-' + i ).text( newval );
			} );
		} );
	}

} )( jQuery );
