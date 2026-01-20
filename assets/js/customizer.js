/**
 * File customizer.js.
 *
 * Theme Customizer enhancements for a better user experience.
 *
 * Contains handlers to make Theme Customizer preview reload changes asynchronously.
 */

( function( $ ) {

	// Site title and description.
	wp.customize( 'blogname', function( value ) {
		value.bind( function( to ) {
			$( '.site-title a' ).text( to );
		} );
	} );
	wp.customize( 'blogdescription', function( value ) {
		value.bind( function( to ) {
			$( '.site-description' ).text( to );
		} );
	} );

	// Clinic information
	wp.customize( 'clinic_name', function( value ) {
		value.bind( function( to ) {
			$( '.clinic-name' ).text( to );
		} );
	} );

	wp.customize( 'clinic_phone', function( value ) {
		value.bind( function( to ) {
			$( '.clinic-phone' ).text( to );
			$( '.clinic-phone-link' ).attr( 'href', 'tel:' + to.replace(/\D/g, '') );
		} );
	} );

	wp.customize( 'clinic_emergency_phone', function( value ) {
		value.bind( function( to ) {
			$( '.emergency-phone' ).text( to );
			$( '.emergency-phone-link' ).attr( 'href', 'tel:' + to.replace(/\D/g, '') );
		} );
	} );

	wp.customize( 'clinic_email', function( value ) {
		value.bind( function( to ) {
			$( '.clinic-email' ).text( to );
			$( '.clinic-email-link' ).attr( 'href', 'mailto:' + to );
		} );
	} );

	// Hero section
	wp.customize( 'hero_title', function( value ) {
		value.bind( function( to ) {
			$( '.hero-title' ).text( to );
		} );
	} );

	wp.customize( 'hero_subtitle', function( value ) {
		value.bind( function( to ) {
			$( '.hero-subtitle' ).text( to );
		} );
	} );

	wp.customize( 'hero_background_image', function( value ) {
		value.bind( function( to ) {
			if ( to ) {
				$( '.hero-section' ).css( 'background-image', 'url(' + to + ')' );
			} else {
				$( '.hero-section' ).css( 'background-image', '' );
			}
		} );
	} );

	// Theme colors
	wp.customize( 'primary_color', function( value ) {
		value.bind( function( to ) {
			$( ':root' ).css( '--primary-color', to );
			$( '.btn-primary, .bg-primary' ).css( 'background-color', to );
			$( '.text-primary' ).css( 'color', to );
			$( 'a' ).css( 'color', to );
		} );
	} );

	wp.customize( 'secondary_color', function( value ) {
		value.bind( function( to ) {
			$( ':root' ).css( '--secondary-color', to );
			$( '.btn-secondary, .bg-secondary' ).css( 'background-color', to );
			$( '.text-secondary' ).css( 'color', to );
		} );
	} );

	wp.customize( 'accent_color', function( value ) {
		value.bind( function( to ) {
			$( ':root' ).css( '--accent-color', to );
			$( '.accent-color' ).css( 'color', to );
			$( '.bg-accent' ).css( 'background-color', to );
		} );
	} );

	// Social media links
	var socialPlatforms = ['facebook', 'twitter', 'instagram', 'linkedin', 'youtube'];
	socialPlatforms.forEach( function( platform ) {
		wp.customize( 'social_' + platform, function( value ) {
			value.bind( function( to ) {
				var $link = $( '.social-' + platform );
				if ( to ) {
					if ( $link.length ) {
						$link.attr( 'href', to ).show();
					} else {
						// Create link if it doesn't exist
						$( '.social-links' ).append( '<a href="' + to + '" class="social-link social-' + platform + '" target="_blank"><i class="fab fa-' + platform + '"></i></a>' );
					}
				} else {
					$link.hide();
				}
			} );
		} );
	} );

} )( jQuery );