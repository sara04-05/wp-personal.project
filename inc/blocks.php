<?php
/**
 * Gutenberg blocks for Medical Clinic Theme
 *
 * @package Medical_Clinic_Theme
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Gutenberg blocks
 */
function medical_clinic_register_blocks() {
    // Register block script
    wp_register_script(
        'medical-clinic-blocks',
        get_template_directory_uri() . '/assets/js/blocks.js',
        array('wp-blocks', 'wp-element', 'wp-editor', 'wp-components', 'wp-i18n'),
        '1.0.0',
        true
    );

    // Register block styles
    wp_register_style(
        'medical-clinic-blocks',
        get_template_directory_uri() . '/assets/css/blocks.css',
        array(),
        '1.0.0'
    );

    // Doctor Cards Block
    register_block_type('medical-clinic/doctor-cards', array(
        'editor_script' => 'medical-clinic-blocks',
        'editor_style' => 'medical-clinic-blocks',
        'style' => 'medical-clinic-blocks',
        'render_callback' => 'medical_clinic_doctor_cards_block_render',
        'attributes' => array(
            'numberOfDoctors' => array(
                'type' => 'number',
                'default' => 3,
            ),
            'showSpecialization' => array(
                'type' => 'boolean',
                'default' => true,
            ),
            'showExperience' => array(
                'type' => 'boolean',
                'default' => true,
            ),
            'layout' => array(
                'type' => 'string',
                'default' => 'grid',
                'enum' => array('grid', 'list'),
            ),
        ),
    ));

    // Appointment CTA Block
    register_block_type('medical-clinic/appointment-cta', array(
        'editor_script' => 'medical-clinic-blocks',
        'editor_style' => 'medical-clinic-blocks',
        'style' => 'medical-clinic-blocks',
        'render_callback' => 'medical_clinic_appointment_cta_block_render',
        'attributes' => array(
            'title' => array(
                'type' => 'string',
                'default' => __('Book an Appointment', 'medical-clinic'),
            ),
            'description' => array(
                'type' => 'string',
                'default' => __('Schedule your visit today.', 'medical-clinic'),
            ),
            'buttonText' => array(
                'type' => 'string',
                'default' => __('Book Now', 'medical-clinic'),
            ),
            'buttonUrl' => array(
                'type' => 'string',
                'default' => '#',
            ),
            'backgroundColor' => array(
                'type' => 'string',
                'default' => '#007cba',
            ),
            'textColor' => array(
                'type' => 'string',
                'default' => '#ffffff',
            ),
        ),
    ));

    // Medical Stats Block
    register_block_type('medical-clinic/medical-stats', array(
        'editor_script' => 'medical-clinic-blocks',
        'editor_style' => 'medical-clinic-blocks',
        'style' => 'medical-clinic-blocks',
        'render_callback' => 'medical_clinic_medical_stats_block_render',
        'attributes' => array(
            'patientsServed' => array(
                'type' => 'string',
                'default' => '1000+',
            ),
            'doctors' => array(
                'type' => 'string',
                'default' => '50+',
            ),
            'years' => array(
                'type' => 'string',
                'default' => '20+',
            ),
            'satisfaction' => array(
                'type' => 'string',
                'default' => '98%',
            ),
            'layout' => array(
                'type' => 'string',
                'default' => 'horizontal',
                'enum' => array('horizontal', 'vertical'),
            ),
        ),
    ));

    // Services Grid Block
    register_block_type('medical-clinic/services-grid', array(
        'editor_script' => 'medical-clinic-blocks',
        'editor_style' => 'medical-clinic-blocks',
        'style' => 'medical-clinic-blocks',
        'render_callback' => 'medical_clinic_services_grid_block_render',
        'attributes' => array(
            'numberOfServices' => array(
                'type' => 'number',
                'default' => 6,
            ),
            'showDescription' => array(
                'type' => 'boolean',
                'default' => true,
            ),
            'showPrice' => array(
                'type' => 'boolean',
                'default' => false,
            ),
            'columns' => array(
                'type' => 'number',
                'default' => 3,
                'enum' => array(2, 3, 4),
            ),
        ),
    ));

    // Testimonials Slider Block
    register_block_type('medical-clinic/testimonials-slider', array(
        'editor_script' => 'medical-clinic-blocks',
        'editor_style' => 'medical-clinic-blocks',
        'style' => 'medical-clinic-blocks',
        'render_callback' => 'medical_clinic_testimonials_slider_block_render',
        'attributes' => array(
            'numberOfTestimonials' => array(
                'type' => 'number',
                'default' => 3,
            ),
            'autoplay' => array(
                'type' => 'boolean',
                'default' => true,
            ),
            'autoplaySpeed' => array(
                'type' => 'number',
                'default' => 5000,
            ),
        ),
    ));

    // Emergency Contact Block
    register_block_type('medical-clinic/emergency-contact', array(
        'editor_script' => 'medical-clinic-blocks',
        'editor_style' => 'medical-clinic-blocks',
        'style' => 'medical-clinic-blocks',
        'render_callback' => 'medical_clinic_emergency_contact_block_render',
        'attributes' => array(
            'title' => array(
                'type' => 'string',
                'default' => __('Emergency Contact', 'medical-clinic'),
            ),
            'phone' => array(
                'type' => 'string',
                'default' => get_option('medical_clinic_emergency_phone'),
            ),
            'description' => array(
                'type' => 'string',
                'default' => __('For medical emergencies, call immediately.', 'medical-clinic'),
            ),
            'showIcon' => array(
                'type' => 'boolean',
                'default' => true,
            ),
        ),
    ));
}
add_action('init', 'medical_clinic_register_blocks');

/**
 * Doctor Cards Block Render
 */
function medical_clinic_doctor_cards_block_render($attributes) {
    $number_of_doctors = isset($attributes['numberOfDoctors']) ? $attributes['numberOfDoctors'] : 3;
    $show_specialization = isset($attributes['showSpecialization']) ? $attributes['showSpecialization'] : true;
    $show_experience = isset($attributes['showExperience']) ? $attributes['showExperience'] : true;
    $layout = isset($attributes['layout']) ? $attributes['layout'] : 'grid';

    $args = array(
        'post_type' => 'doctor',
        'posts_per_page' => $number_of_doctors,
        'orderby' => 'menu_order',
        'order' => 'ASC',
    );

    $doctors = get_posts($args);

    if (empty($doctors)) {
        return '<p>' . __('No doctors found.', 'medical-clinic') . '</p>';
    }

    $classes = 'wp-block-doctor-cards';
    if ($layout === 'list') {
        $classes .= ' layout-list';
    }

    $output = '<div class="' . esc_attr($classes) . '">';

    foreach ($doctors as $doctor) {
        $output .= '<div class="doctor-card">';

        if (has_post_thumbnail($doctor->ID)) {
            $output .= '<div class="doctor-photo">' . get_the_post_thumbnail($doctor->ID, 'medium') . '</div>';
        }

        $output .= '<div class="doctor-info">';
        $output .= '<h3 class="doctor-name">' . esc_html(get_the_title($doctor->ID)) . '</h3>';

        if ($show_specialization) {
            $specializations = get_the_terms($doctor->ID, 'specialization');
            if ($specializations && !is_wp_error($specializations)) {
                $spec_names = wp_list_pluck($specializations, 'name');
                $output .= '<p class="doctor-specialization">' . esc_html(implode(', ', $spec_names)) . '</p>';
            }
        }

        if ($show_experience) {
            $experience = get_post_meta($doctor->ID, '_doctor_experience', true);
            if ($experience) {
                $output .= '<p class="doctor-experience">' . sprintf(__('%s years experience', 'medical-clinic'), esc_html($experience)) . '</p>';
            }
        }

        $output .= '<a href="' . esc_url(get_permalink($doctor->ID)) . '" class="btn btn-primary">' . __('Learn More', 'medical-clinic') . '</a>';
        $output .= '</div></div>';
    }

    $output .= '</div>';

    return $output;
}

/**
 * Appointment CTA Block Render
 */
function medical_clinic_appointment_cta_block_render($attributes) {
    $title = isset($attributes['title']) ? $attributes['title'] : __('Book an Appointment', 'medical-clinic');
    $description = isset($attributes['description']) ? $attributes['description'] : __('Schedule your visit today.', 'medical-clinic');
    $button_text = isset($attributes['buttonText']) ? $attributes['buttonText'] : __('Book Now', 'medical-clinic');
    $button_url = isset($attributes['buttonUrl']) ? $attributes['buttonUrl'] : '#';
    $bg_color = isset($attributes['backgroundColor']) ? $attributes['backgroundColor'] : '#007cba';
    $text_color = isset($attributes['textColor']) ? $attributes['textColor'] : '#ffffff';

    $style = sprintf('background-color: %s; color: %s;', esc_attr($bg_color), esc_attr($text_color));

    $output = '<div class="wp-block-appointment-cta" style="' . $style . '">';
    $output .= '<div class="cta-content">';
    $output .= '<h2 class="cta-title">' . esc_html($title) . '</h2>';
    $output .= '<p class="cta-description">' . esc_html($description) . '</p>';
    $output .= '<a href="' . esc_url($button_url) . '" class="btn btn-primary" style="background-color: ' . esc_attr($text_color) . '; color: ' . esc_attr($bg_color) . ';">' . esc_html($button_text) . '</a>';
    $output .= '</div></div>';

    return $output;
}

/**
 * Medical Stats Block Render
 */
function medical_clinic_medical_stats_block_render($attributes) {
    $patients = isset($attributes['patientsServed']) ? $attributes['patientsServed'] : '1000+';
    $doctors = isset($attributes['doctors']) ? $attributes['doctors'] : '50+';
    $years = isset($attributes['years']) ? $attributes['years'] : '20+';
    $satisfaction = isset($attributes['satisfaction']) ? $attributes['satisfaction'] : '98%';
    $layout = isset($attributes['layout']) ? $attributes['layout'] : 'horizontal';

    $classes = 'wp-block-medical-stats';
    if ($layout === 'vertical') {
        $classes .= ' layout-vertical';
    }

    $output = '<div class="' . esc_attr($classes) . '">';
    $output .= '<div class="stat-item">';
    $output .= '<div class="stat-number">' . esc_html($patients) . '</div>';
    $output .= '<div class="stat-label">' . __('Patients Served', 'medical-clinic') . '</div>';
    $output .= '</div>';

    $output .= '<div class="stat-item">';
    $output .= '<div class="stat-number">' . esc_html($doctors) . '</div>';
    $output .= '<div class="stat-label">' . __('Expert Doctors', 'medical-clinic') . '</div>';
    $output .= '</div>';

    $output .= '<div class="stat-item">';
    $output .= '<div class="stat-number">' . esc_html($years) . '</div>';
    $output .= '<div class="stat-label">' . __('Years of Experience', 'medical-clinic') . '</div>';
    $output .= '</div>';

    if ($satisfaction) {
        $output .= '<div class="stat-item">';
        $output .= '<div class="stat-number">' . esc_html($satisfaction) . '</div>';
        $output .= '<div class="stat-label">' . __('Patient Satisfaction', 'medical-clinic') . '</div>';
        $output .= '</div>';
    }

    $output .= '</div>';

    return $output;
}

/**
 * Services Grid Block Render
 */
function medical_clinic_services_grid_block_render($attributes) {
    $number_of_services = isset($attributes['numberOfServices']) ? $attributes['numberOfServices'] : 6;
    $show_description = isset($attributes['showDescription']) ? $attributes['showDescription'] : true;
    $show_price = isset($attributes['showPrice']) ? $attributes['showPrice'] : false;
    $columns = isset($attributes['columns']) ? $attributes['columns'] : 3;

    $args = array(
        'post_type' => 'medical_service',
        'posts_per_page' => $number_of_services,
        'orderby' => 'menu_order',
        'order' => 'ASC',
    );

    $services = get_posts($args);

    if (empty($services)) {
        return '<p>' . __('No services found.', 'medical-clinic') . '</p>';
    }

    $style = '--columns: ' . esc_attr($columns);
    $output = '<div class="wp-block-services-grid" style="' . $style . '">';

    foreach ($services as $service) {
        $output .= '<div class="service-card">';
        $output .= '<h3 class="service-title"><a href="' . esc_url(get_permalink($service->ID)) . '">' . esc_html(get_the_title($service->ID)) . '</a></h3>';

        if ($show_description) {
            $excerpt = get_the_excerpt($service->ID);
            if ($excerpt) {
                $output .= '<p class="service-description">' . esc_html($excerpt) . '</p>';
            }
        }

        if ($show_price) {
            $cost = get_post_meta($service->ID, '_service_cost', true);
            if ($cost) {
                $output .= '<p class="service-price">' . esc_html($cost) . '</p>';
            }
        }

        $output .= '<a href="' . esc_url(get_permalink($service->ID)) . '" class="btn btn-secondary">' . __('Learn More', 'medical-clinic') . '</a>';
        $output .= '</div>';
    }

    $output .= '</div>';

    return $output;
}

/**
 * Testimonials Slider Block Render
 */
function medical_clinic_testimonials_slider_block_render($attributes) {
    $number_of_testimonials = isset($attributes['numberOfTestimonials']) ? $attributes['numberOfTestimonials'] : 3;
    $autoplay = isset($attributes['autoplay']) ? $attributes['autoplay'] : true;
    $autoplay_speed = isset($attributes['autoplaySpeed']) ? $attributes['autoplaySpeed'] : 5000;

    // In a real implementation, you'd have a custom post type for testimonials
    // For now, we'll use a simple array
    $testimonials = array(
        array(
            'content' => __('Excellent care and professional staff. Highly recommended!', 'medical-clinic'),
            'author' => 'John Doe',
            'rating' => 5,
        ),
        array(
            'content' => __('The doctors are very knowledgeable and caring. Great experience.', 'medical-clinic'),
            'author' => 'Jane Smith',
            'rating' => 5,
        ),
        array(
            'content' => __('Clean facility and friendly staff. Will definitely return.', 'medical-clinic'),
            'author' => 'Bob Johnson',
            'rating' => 4,
        ),
    );

    $testimonials = array_slice($testimonials, 0, $number_of_testimonials);

    $data_attributes = '';
    if ($autoplay) {
        $data_attributes .= ' data-autoplay="true"';
        $data_attributes .= ' data-autoplay-speed="' . esc_attr($autoplay_speed) . '"';
    }

    $output = '<div class="wp-block-testimonials-slider"' . $data_attributes . '>';
    $output .= '<div class="testimonials-container">';

    foreach ($testimonials as $testimonial) {
        $output .= '<div class="testimonial-slide">';
        $output .= '<div class="testimonial-content">';
        $output .= '<p class="testimonial-text">' . esc_html($testimonial['content']) . '</p>';
        $output .= '<div class="testimonial-author">';
        $output .= '<span class="author-name">' . esc_html($testimonial['author']) . '</span>';
        $output .= '<div class="rating">';
        for ($i = 1; $i <= 5; $i++) {
            $star_class = $i <= $testimonial['rating'] ? 'filled' : '';
            $output .= '<span class="star ' . $star_class . '">★</span>';
        }
        $output .= '</div></div></div></div>';
    }

    $output .= '</div>';
    $output .= '<div class="slider-controls">';
    $output .= '<button class="prev-slide">‹</button>';
    $output .= '<button class="next-slide">›</button>';
    $output .= '</div></div>';

    return $output;
}

/**
 * Emergency Contact Block Render
 */
function medical_clinic_emergency_contact_block_render($attributes) {
    $title = isset($attributes['title']) ? $attributes['title'] : __('Emergency Contact', 'medical-clinic');
    $phone = isset($attributes['phone']) ? $attributes['phone'] : get_option('medical_clinic_emergency_phone');
    $description = isset($attributes['description']) ? $attributes['description'] : __('For medical emergencies, call immediately.', 'medical-clinic');
    $show_icon = isset($attributes['showIcon']) ? $attributes['showIcon'] : true;

    $output = '<div class="wp-block-emergency-contact">';
    if ($show_icon) {
        $output .= '<div class="emergency-icon">🚨</div>';
    }
    $output .= '<h3 class="emergency-title">' . esc_html($title) . '</h3>';
    $output .= '<p class="emergency-description">' . esc_html($description) . '</p>';
    if ($phone) {
        $output .= '<a href="tel:' . esc_attr($phone) . '" class="emergency-phone btn btn-danger">' . esc_html($phone) . '</a>';
    }
    $output .= '</div>';

    return $output;
}

/**
 * Enqueue block editor assets
 */
function medical_clinic_block_editor_assets() {
    wp_enqueue_script('medical-clinic-blocks');
    wp_enqueue_style('medical-clinic-blocks');
}
add_action('enqueue_block_editor_assets', 'medical_clinic_block_editor_assets');