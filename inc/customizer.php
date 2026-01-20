<?php
/**
 * Medical Clinic Theme Customizer
 *
 * @package Medical_Clinic_Theme
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function medical_clinic_customize_register( $wp_customize ) {
	/**
	 * Add Clinic Information Section
	 */
	$wp_customize->add_section(
		'clinic_information',
		array(
			'title'    => __( 'Clinic Information', 'medical-clinic' ),
			'priority' => 30,
		)
	);

	// Clinic Name
	$wp_customize->add_setting(
		'clinic_name',
		array(
			'default'           => get_bloginfo( 'name' ),
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		'clinic_name',
		array(
			'label'   => __( 'Clinic Name', 'medical-clinic' ),
			'section' => 'clinic_information',
			'type'    => 'text',
		)
	);

	// Clinic Address
	$wp_customize->add_setting(
		'clinic_address',
		array(
			'default'           => '',
			'sanitize_callback' => 'wp_kses_post',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		'clinic_address',
		array(
			'label'   => __( 'Clinic Address', 'medical-clinic' ),
			'section' => 'clinic_information',
			'type'    => 'textarea',
		)
	);

	// Clinic Phone
	$wp_customize->add_setting(
		'clinic_phone',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		'clinic_phone',
		array(
			'label'   => __( 'Clinic Phone', 'medical-clinic' ),
			'section' => 'clinic_information',
			'type'    => 'text',
		)
	);

	// Emergency Phone
	$wp_customize->add_setting(
		'clinic_emergency_phone',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		'clinic_emergency_phone',
		array(
			'label'   => __( 'Emergency Phone', 'medical-clinic' ),
			'section' => 'clinic_information',
			'type'    => 'text',
		)
	);

	// Clinic Email
	$wp_customize->add_setting(
		'clinic_email',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_email',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		'clinic_email',
		array(
			'label'   => __( 'Clinic Email', 'medical-clinic' ),
			'section' => 'clinic_information',
			'type'    => 'email',
		)
	);

	// Clinic Hours
	$wp_customize->add_setting(
		'clinic_hours',
		array(
			'default'           => '',
			'sanitize_callback' => 'medical_clinic_sanitize_clinic_hours',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		new Medical_Clinic_Hours_Control(
			$wp_customize,
			'clinic_hours',
			array(
				'label'   => __( 'Clinic Hours', 'medical-clinic' ),
				'section' => 'clinic_information',
			)
		)
	);

	/**
	 * Add Homepage Settings Section
	 */
	$wp_customize->add_section(
		'homepage_settings',
		array(
			'title'    => __( 'Homepage Settings', 'medical-clinic' ),
			'priority' => 31,
		)
	);

	// Hero Title
	$wp_customize->add_setting(
		'hero_title',
		array(
			'default'           => __( 'Welcome to Our Medical Clinic', 'medical-clinic' ),
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		'hero_title',
		array(
			'label'   => __( 'Hero Title', 'medical-clinic' ),
			'section' => 'homepage_settings',
			'type'    => 'text',
		)
	);

	// Hero Subtitle
	$wp_customize->add_setting(
		'hero_subtitle',
		array(
			'default'           => __( 'Providing exceptional healthcare services with compassion and expertise.', 'medical-clinic' ),
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		'hero_subtitle',
		array(
			'label'   => __( 'Hero Subtitle', 'medical-clinic' ),
			'section' => 'homepage_settings',
			'type'    => 'text',
		)
	);

	// Hero Background Image
	$wp_customize->add_setting(
		'hero_background_image',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'hero_background_image',
			array(
				'label'   => __( 'Hero Background Image', 'medical-clinic' ),
				'section' => 'homepage_settings',
			)
		)
	);

	// Featured Services Count
	$wp_customize->add_setting(
		'featured_services_count',
		array(
			'default'           => 6,
			'sanitize_callback' => 'absint',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		'featured_services_count',
		array(
			'label'   => __( 'Number of Featured Services', 'medical-clinic' ),
			'section' => 'homepage_settings',
			'type'    => 'number',
			'input_attrs' => array(
				'min' => 1,
				'max' => 12,
			),
		)
	);

	// Featured Doctors Count
	$wp_customize->add_setting(
		'featured_doctors_count',
		array(
			'default'           => 4,
			'sanitize_callback' => 'absint',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		'featured_doctors_count',
		array(
			'label'   => __( 'Number of Featured Doctors', 'medical-clinic' ),
			'section' => 'homepage_settings',
			'type'    => 'number',
			'input_attrs' => array(
				'min' => 1,
				'max' => 8,
			),
		)
	);

	/**
	 * Add Social Media Section
	 */
	$wp_customize->add_section(
		'social_media',
		array(
			'title'    => __( 'Social Media', 'medical-clinic' ),
			'priority' => 32,
		)
	);

	$social_platforms = array(
		'facebook'  => __( 'Facebook URL', 'medical-clinic' ),
		'twitter'   => __( 'Twitter URL', 'medical-clinic' ),
		'instagram' => __( 'Instagram URL', 'medical-clinic' ),
		'linkedin'  => __( 'LinkedIn URL', 'medical-clinic' ),
		'youtube'   => __( 'YouTube URL', 'medical-clinic' ),
	);

	foreach ( $social_platforms as $platform => $label ) {
		$wp_customize->add_setting(
			'social_' . $platform,
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
				'transport'         => 'postMessage',
			)
		);

		$wp_customize->add_control(
			'social_' . $platform,
			array(
				'label'   => $label,
				'section' => 'social_media',
				'type'    => 'url',
			)
		);
	}

	/**
	 * Add Theme Colors Section
	 */
	$wp_customize->add_section(
		'theme_colors',
		array(
			'title'    => __( 'Theme Colors', 'medical-clinic' ),
			'priority' => 33,
		)
	);

	// Primary Color
	$wp_customize->add_setting(
		'primary_color',
		array(
			'default'           => '#007cba',
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'primary_color',
			array(
				'label'   => __( 'Primary Color', 'medical-clinic' ),
				'section' => 'theme_colors',
			)
		)
	);

	// Secondary Color
	$wp_customize->add_setting(
		'secondary_color',
		array(
			'default'           => '#005a87',
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'secondary_color',
			array(
				'label'   => __( 'Secondary Color', 'medical-clinic' ),
				'section' => 'theme_colors',
			)
		)
	);

	// Accent Color
	$wp_customize->add_setting(
		'accent_color',
		array(
			'default'           => '#27ae60',
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'accent_color',
			array(
				'label'   => __( 'Accent Color', 'medical-clinic' ),
				'section' => 'theme_colors',
			)
		)
	);

	// PostMessage support for existing controls
	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->selective_refresh->add_partial(
		'blogname',
		array(
			'selector'        => '.site-title a',
			'render_callback' => 'medical_clinic_customize_partial_blogname',
		)
	);
	$wp_customize->selective_refresh->add_partial(
		'blogdescription',
		array(
			'selector'        => '.site-description',
			'render_callback' => 'medical_clinic_customize_partial_blogdescription',
		)
	);
}
add_action( 'customize_register', 'medical_clinic_customize_register' );

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function medical_clinic_customize_partial_blogname() {
	bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function medical_clinic_customize_partial_blogdescription() {
	bloginfo( 'description' );
}

/**
 * Sanitize clinic hours setting
 */
function medical_clinic_sanitize_clinic_hours( $input ) {
	if ( ! is_array( $input ) ) {
		return array();
	}

	$sanitized = array();
	$days = array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' );

	foreach ( $days as $day ) {
		if ( isset( $input[ $day ] ) ) {
			$sanitized[ $day ] = sanitize_text_field( $input[ $day ] );
		}
	}

	return $sanitized;
}

/**
 * Custom control for clinic hours
 */
if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'Medical_Clinic_Hours_Control' ) ) {
	class Medical_Clinic_Hours_Control extends WP_Customize_Control {
		public $type = 'clinic_hours';

		public function render_content() {
			$days = array(
				'Monday'    => __( 'Monday', 'medical-clinic' ),
				'Tuesday'   => __( 'Tuesday', 'medical-clinic' ),
				'Wednesday' => __( 'Wednesday', 'medical-clinic' ),
				'Thursday'  => __( 'Thursday', 'medical-clinic' ),
				'Friday'    => __( 'Friday', 'medical-clinic' ),
				'Saturday'  => __( 'Saturday', 'medical-clinic' ),
				'Sunday'    => __( 'Sunday', 'medical-clinic' ),
			);

			$value = $this->value();
			if ( ! is_array( $value ) ) {
				$value = array();
			}

			echo '<span class="customize-control-title">' . esc_html( $this->label ) . '</span>';

			foreach ( $days as $day_key => $day_label ) {
				$field_value = isset( $value[ $day_key ] ) ? $value[ $day_key ] : '';
				echo '<div class="clinic-hours-field">';
				echo '<label for="' . esc_attr( $this->id ) . '-' . esc_attr( $day_key ) . '">' . esc_html( $day_label ) . ':</label>';
				echo '<input type="text" id="' . esc_attr( $this->id ) . '-' . esc_attr( $day_key ) . '" name="' . esc_attr( $this->id ) . '[' . esc_attr( $day_key ) . ']" value="' . esc_attr( $field_value ) . '" placeholder="9:00 AM - 5:00 PM" />';
				echo '</div>';
			}

			echo '<input type="hidden" ' . $this->get_link() . ' value="' . esc_attr( wp_json_encode( $value ) ) . '" />';
		}
	}
}

/**
 * Bind JS handlers to instantly live-preview changes.
 */
function medical_clinic_customize_preview_js() {
	wp_enqueue_script(
		'medical-clinic-customizer',
		get_theme_file_uri( '/assets/js/customizer.js' ),
		array( 'customize-preview' ),
		MEDICAL_CLINIC_VERSION,
		true
	);
}
add_action( 'customize_preview_init', 'medical_clinic_customize_preview_js' );