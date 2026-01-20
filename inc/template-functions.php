<?php
/**
 * Functions which enhance the theme by hooking into WordPress.
 *
 * @package Medical_Clinic_Theme
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function medical_clinic_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present.
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}

	// Add class for medical clinic specific pages
	if (is_post_type_archive('doctor') || is_singular('doctor')) {
		$classes[] = 'medical-doctors';
	}

	if (is_post_type_archive('medical_service') || is_singular('medical_service')) {
		$classes[] = 'medical-services';
	}

	if (is_post_type_archive('health_article') || is_singular('health_article')) {
		$classes[] = 'health-articles';
	}

	// Add class for patient portal pages
	if (is_page_template('page-templates/patient-portal.php')) {
		$classes[] = 'patient-portal';
	}

	// Add class for appointment booking pages
	if (is_page_template('page-templates/book-appointment.php')) {
		$classes[] = 'appointment-booking';
	}

	return $classes;
}
add_filter( 'body_class', 'medical_clinic_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function medical_clinic_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'medical_clinic_pingback_header' );

/**
 * Changes comment form default fields.
 *
 * @param array $fields The comment fields.
 * @return array
 */
function medical_clinic_comment_form_defaults( $fields ) {
	$comment_field = $fields['comment'];
	unset( $fields['comment'] );

	$fields['comment'] = $comment_field;

	return $fields;
}
add_filter( 'comment_form_fields', 'medical_clinic_comment_form_defaults' );

/**
 * Filters the default archive titles.
 */
function medical_clinic_get_the_archive_title() {
	if ( is_post_type_archive( 'doctor' ) ) {
		return __( 'Our Doctors', 'medical-clinic' );
	}

	if ( is_post_type_archive( 'medical_service' ) ) {
		return __( 'Our Services', 'medical-clinic' );
	}

	if ( is_post_type_archive( 'health_article' ) ) {
		return __( 'Health Articles', 'medical-clinic' );
	}

	return get_the_archive_title();
}
add_filter( 'get_the_archive_title', 'medical_clinic_get_the_archive_title' );

/**
 * Filters the default archive descriptions.
 */
function medical_clinic_get_the_archive_description() {
	if ( is_post_type_archive( 'doctor' ) ) {
		return __( 'Meet our experienced healthcare professionals dedicated to providing exceptional patient care.', 'medical-clinic' );
	}

	if ( is_post_type_archive( 'medical_service' ) ) {
		return __( 'Comprehensive healthcare services provided by our experienced medical professionals.', 'medical-clinic' );
	}

	if ( is_post_type_archive( 'health_article' ) ) {
		return __( 'Educational articles and health information to help you make informed decisions about your health.', 'medical-clinic' );
	}

	return get_the_archive_description();
}
add_filter( 'get_the_archive_description', 'medical_clinic_get_the_archive_description' );

/**
 * Custom excerpt length for different post types
 */
function medical_clinic_excerpt_length( $length ) {
	if ( is_post_type_archive( 'doctor' ) || is_singular( 'doctor' ) ) {
		return 25;
	}

	if ( is_post_type_archive( 'medical_service' ) ) {
		return 20;
	}

	if ( is_post_type_archive( 'health_article' ) ) {
		return 30;
	}

	return 25;
}
add_filter( 'excerpt_length', 'medical_clinic_excerpt_length', 999 );

/**
 * Custom excerpt more text
 */
function medical_clinic_excerpt_more( $more ) {
	if ( is_post_type_archive( 'doctor' ) ) {
		return '... <a href="' . get_permalink() . '" class="read-more">' . __( 'View Profile', 'medical-clinic' ) . '</a>';
	}

	if ( is_post_type_archive( 'medical_service' ) ) {
		return '... <a href="' . get_permalink() . '" class="read-more">' . __( 'Learn More', 'medical-clinic' ) . '</a>';
	}

	return '... <a href="' . get_permalink() . '" class="read-more">' . __( 'Read More', 'medical-clinic' ) . '</a>';
}
add_filter( 'excerpt_more', 'medical_clinic_excerpt_more' );

/**
 * Add custom image sizes
 */
function medical_clinic_image_sizes() {
	add_image_size( 'doctor-profile', 400, 400, true );
	add_image_size( 'service-thumbnail', 300, 200, true );
	add_image_size( 'article-featured', 800, 400, true );
}
add_action( 'after_setup_theme', 'medical_clinic_image_sizes' );

/**
 * Add custom query vars for medical clinic functionality
 */
function medical_clinic_query_vars( $vars ) {
	$vars[] = 'doctor_id';
	$vars[] = 'service_id';
	$vars[] = 'appointment_date';
	return $vars;
}
add_filter( 'query_vars', 'medical_clinic_query_vars' );

/**
 * Modify main query for custom post types
 */
function medical_clinic_pre_get_posts( $query ) {
	if ( ! is_admin() && $query->is_main_query() ) {
		// Order doctors by featured status and experience
		if ( is_post_type_archive( 'doctor' ) ) {
			$query->set( 'meta_key', '_doctor_featured' );
			$query->set( 'orderby', array( 'meta_value_num' => 'DESC', 'menu_order' => 'ASC' ) );
		}

		// Order services by menu order
		if ( is_post_type_archive( 'medical_service' ) ) {
			$query->set( 'orderby', 'menu_order' );
			$query->set( 'order', 'ASC' );
		}

		// Order health articles by date
		if ( is_post_type_archive( 'health_article' ) ) {
			$query->set( 'orderby', 'date' );
			$query->set( 'order', 'DESC' );
		}
	}
}
add_action( 'pre_get_posts', 'medical_clinic_pre_get_posts' );

/**
 * Add schema markup to posts
 */
function medical_clinic_post_schema() {
	if ( is_single() ) {
		global $post;
		$schema = array(
			'@context' => 'https://schema.org',
			'@type' => 'Article',
			'headline' => get_the_title(),
			'author' => array(
				'@type' => 'Person',
				'name' => get_the_author(),
			),
			'datePublished' => get_the_date( 'c' ),
			'dateModified' => get_the_modified_date( 'c' ),
		);

		if ( has_post_thumbnail() ) {
			$schema['image'] = get_the_post_thumbnail_url( null, 'large' );
		}

		echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . '</script>';
	}
}
add_action( 'wp_head', 'medical_clinic_post_schema' );

/**
 * Add accessibility improvements
 */
function medical_clinic_skip_link() {
	echo '<a class="skip-link screen-reader-text" href="#content">' . __( 'Skip to content', 'medical-clinic' ) . '</a>';
}
add_action( 'wp_body_open', 'medical_clinic_skip_link' );

/**
 * Add custom CSS classes to navigation menu items
 */
function medical_clinic_nav_menu_css_class( $classes, $item, $args ) {
	// Add class for current page ancestors
	if ( in_array( 'current-page-ancestor', $classes ) || in_array( 'current-menu-ancestor', $classes ) ) {
		$classes[] = 'menu-item-ancestor';
	}

	// Add class for medical clinic specific pages
	if ( strpos( $item->url, 'patient-portal' ) !== false ) {
		$classes[] = 'menu-patient-portal';
	}

	if ( strpos( $item->url, 'book-appointment' ) !== false ) {
		$classes[] = 'menu-book-appointment';
	}

	return $classes;
}
add_filter( 'nav_menu_css_class', 'medical_clinic_nav_menu_css_class', 10, 3 );