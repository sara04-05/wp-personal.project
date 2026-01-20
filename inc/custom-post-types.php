<?php
/**
 * Custom post types and taxonomies for Medical Clinic Theme
 *
 * @package Medical_Clinic_Theme
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register custom post types
 */
function medical_clinic_register_post_types() {
    // Medical Services post type
    register_post_type('medical_service', array(
        'labels' => array(
            'name' => __('Medical Services', 'medical-clinic'),
            'singular_name' => __('Medical Service', 'medical-clinic'),
            'add_new' => __('Add New Service', 'medical-clinic'),
            'add_new_item' => __('Add New Medical Service', 'medical-clinic'),
            'edit_item' => __('Edit Medical Service', 'medical-clinic'),
            'new_item' => __('New Medical Service', 'medical-clinic'),
            'view_item' => __('View Medical Service', 'medical-clinic'),
            'search_items' => __('Search Medical Services', 'medical-clinic'),
            'not_found' => __('No medical services found', 'medical-clinic'),
            'not_found_in_trash' => __('No medical services found in trash', 'medical-clinic'),
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'services'),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'menu_icon' => 'dashicons-heart',
        'show_in_rest' => true,
    ));

    // Doctors post type
    register_post_type('doctor', array(
        'labels' => array(
            'name' => __('Doctors', 'medical-clinic'),
            'singular_name' => __('Doctor', 'medical-clinic'),
            'add_new' => __('Add New Doctor', 'medical-clinic'),
            'add_new_item' => __('Add New Doctor', 'medical-clinic'),
            'edit_item' => __('Edit Doctor', 'medical-clinic'),
            'new_item' => __('New Doctor', 'medical-clinic'),
            'view_item' => __('View Doctor', 'medical-clinic'),
            'search_items' => __('Search Doctors', 'medical-clinic'),
            'not_found' => __('No doctors found', 'medical-clinic'),
            'not_found_in_trash' => __('No doctors found in trash', 'medical-clinic'),
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'doctors'),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'menu_icon' => 'dashicons-businessman',
        'show_in_rest' => true,
    ));

    // Health Articles post type
    register_post_type('health_article', array(
        'labels' => array(
            'name' => __('Health Articles', 'medical-clinic'),
            'singular_name' => __('Health Article', 'medical-clinic'),
            'add_new' => __('Add New Article', 'medical-clinic'),
            'add_new_item' => __('Add New Health Article', 'medical-clinic'),
            'edit_item' => __('Edit Health Article', 'medical-clinic'),
            'new_item' => __('New Health Article', 'medical-clinic'),
            'view_item' => __('View Health Article', 'medical-clinic'),
            'search_items' => __('Search Health Articles', 'medical-clinic'),
            'not_found' => __('No health articles found', 'medical-clinic'),
            'not_found_in_trash' => __('No health articles found in trash', 'medical-clinic'),
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'health-articles'),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'author', 'comments', 'custom-fields'),
        'menu_icon' => 'dashicons-media-document',
        'show_in_rest' => true,
    ));

    // Appointments post type (for admin management)
    register_post_type('appointment', array(
        'labels' => array(
            'name' => __('Appointments', 'medical-clinic'),
            'singular_name' => __('Appointment', 'medical-clinic'),
            'add_new' => __('Add New Appointment', 'medical-clinic'),
            'add_new_item' => __('Add New Appointment', 'medical-clinic'),
            'edit_item' => __('Edit Appointment', 'medical-clinic'),
            'new_item' => __('New Appointment', 'medical-clinic'),
            'view_item' => __('View Appointment', 'medical-clinic'),
            'search_items' => __('Search Appointments', 'medical-clinic'),
            'not_found' => __('No appointments found', 'medical-clinic'),
            'not_found_in_trash' => __('No appointments found in trash', 'medical-clinic'),
        ),
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'capability_type' => 'post',
        'capabilities' => array(
            'create_posts' => 'do_not_allow',
        ),
        'map_meta_cap' => true,
        'supports' => array('title', 'custom-fields'),
        'menu_icon' => 'dashicons-calendar-alt',
    ));
}
add_action('init', 'medical_clinic_register_post_types');

/**
 * Register custom taxonomies
 */
function medical_clinic_register_taxonomies() {
    // Service Categories taxonomy
    register_taxonomy('service_category', 'medical_service', array(
        'labels' => array(
            'name' => __('Service Categories', 'medical-clinic'),
            'singular_name' => __('Service Category', 'medical-clinic'),
            'search_items' => __('Search Service Categories', 'medical-clinic'),
            'all_items' => __('All Service Categories', 'medical-clinic'),
            'parent_item' => __('Parent Service Category', 'medical-clinic'),
            'parent_item_colon' => __('Parent Service Category:', 'medical-clinic'),
            'edit_item' => __('Edit Service Category', 'medical-clinic'),
            'update_item' => __('Update Service Category', 'medical-clinic'),
            'add_new_item' => __('Add New Service Category', 'medical-clinic'),
            'new_item_name' => __('New Service Category Name', 'medical-clinic'),
            'menu_name' => __('Service Categories', 'medical-clinic'),
        ),
        'hierarchical' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'service-category'),
        'show_in_rest' => true,
    ));

    // Specialization taxonomy for doctors
    register_taxonomy('specialization', 'doctor', array(
        'labels' => array(
            'name' => __('Specializations', 'medical-clinic'),
            'singular_name' => __('Specialization', 'medical-clinic'),
            'search_items' => __('Search Specializations', 'medical-clinic'),
            'all_items' => __('All Specializations', 'medical-clinic'),
            'parent_item' => __('Parent Specialization', 'medical-clinic'),
            'parent_item_colon' => __('Parent Specialization:', 'medical-clinic'),
            'edit_item' => __('Edit Specialization', 'medical-clinic'),
            'update_item' => __('Update Specialization', 'medical-clinic'),
            'add_new_item' => __('Add New Specialization', 'medical-clinic'),
            'new_item_name' => __('New Specialization Name', 'medical-clinic'),
            'menu_name' => __('Specializations', 'medical-clinic'),
        ),
        'hierarchical' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'specialization'),
        'show_in_rest' => true,
    ));

    // Department taxonomy
    register_taxonomy('department', array('medical_service', 'doctor', 'health_article'), array(
        'labels' => array(
            'name' => __('Departments', 'medical-clinic'),
            'singular_name' => __('Department', 'medical-clinic'),
            'search_items' => __('Search Departments', 'medical-clinic'),
            'all_items' => __('All Departments', 'medical-clinic'),
            'parent_item' => __('Parent Department', 'medical-clinic'),
            'parent_item_colon' => __('Parent Department:', 'medical-clinic'),
            'edit_item' => __('Edit Department', 'medical-clinic'),
            'update_item' => __('Update Department', 'medical-clinic'),
            'add_new_item' => __('Add New Department', 'medical-clinic'),
            'new_item_name' => __('New Department Name', 'medical-clinic'),
            'menu_name' => __('Departments', 'medical-clinic'),
        ),
        'hierarchical' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'department'),
        'show_in_rest' => true,
    ));

    // Health Topics taxonomy for articles
    register_taxonomy('health_topic', 'health_article', array(
        'labels' => array(
            'name' => __('Health Topics', 'medical-clinic'),
            'singular_name' => __('Health Topic', 'medical-clinic'),
            'search_items' => __('Search Health Topics', 'medical-clinic'),
            'all_items' => __('All Health Topics', 'medical-clinic'),
            'parent_item' => __('Parent Health Topic', 'medical-clinic'),
            'parent_item_colon' => __('Parent Health Topic:', 'medical-clinic'),
            'edit_item' => __('Edit Health Topic', 'medical-clinic'),
            'update_item' => __('Update Health Topic', 'medical-clinic'),
            'add_new_item' => __('Add New Health Topic', 'medical-clinic'),
            'new_item_name' => __('New Health Topic Name', 'medical-clinic'),
            'menu_name' => __('Health Topics', 'medical-clinic'),
        ),
        'hierarchical' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'health-topic'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'medical_clinic_register_taxonomies');

/**
 * Flush rewrite rules on theme activation
 */
function medical_clinic_rewrite_flush() {
    medical_clinic_register_post_types();
    medical_clinic_register_taxonomies();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'medical_clinic_rewrite_flush');

/**
 * Add custom columns to admin lists
 */
function medical_clinic_add_custom_columns($columns) {
    global $post_type;

    if ($post_type === 'doctor') {
        $columns['specialization'] = __('Specialization', 'medical-clinic');
        $columns['experience'] = __('Experience', 'medical-clinic');
    } elseif ($post_type === 'medical_service') {
        $columns['service_category'] = __('Category', 'medical-clinic');
        $columns['cost'] = __('Cost', 'medical-clinic');
    } elseif ($post_type === 'appointment') {
        $columns['patient_name'] = __('Patient', 'medical-clinic');
        $columns['doctor'] = __('Doctor', 'medical-clinic');
        $columns['appointment_date'] = __('Date & Time', 'medical-clinic');
        $columns['status'] = __('Status', 'medical-clinic');
    }

    return $columns;
}
add_filter('manage_posts_columns', 'medical_clinic_add_custom_columns');

/**
 * Populate custom columns
 */
function medical_clinic_custom_column_content($column, $post_id) {
    global $post_type;

    if ($post_type === 'doctor') {
        if ($column === 'specialization') {
            $terms = get_the_terms($post_id, 'specialization');
            if ($terms && !is_wp_error($terms)) {
                $specializations = array();
                foreach ($terms as $term) {
                    $specializations[] = $term->name;
                }
                echo esc_html(implode(', ', $specializations));
            }
        } elseif ($column === 'experience') {
            echo esc_html(get_post_meta($post_id, '_doctor_experience', true)) . ' years';
        }
    } elseif ($post_type === 'medical_service') {
        if ($column === 'service_category') {
            $terms = get_the_terms($post_id, 'service_category');
            if ($terms && !is_wp_error($terms)) {
                $categories = array();
                foreach ($terms as $term) {
                    $categories[] = $term->name;
                }
                echo esc_html(implode(', ', $categories));
            }
        } elseif ($column === 'cost') {
            echo '$' . esc_html(get_post_meta($post_id, '_service_cost', true));
        }
    } elseif ($post_type === 'appointment') {
        if ($column === 'patient_name') {
            echo esc_html(get_post_meta($post_id, '_patient_name', true));
        } elseif ($column === 'doctor') {
            $doctor_id = get_post_meta($post_id, '_doctor_id', true);
            if ($doctor_id) {
                echo esc_html(get_the_title($doctor_id));
            }
        } elseif ($column === 'appointment_date') {
            $date = get_post_meta($post_id, '_appointment_date', true);
            $time = get_post_meta($post_id, '_appointment_time', true);
            echo esc_html($date . ' ' . $time);
        } elseif ($column === 'status') {
            $status = get_post_meta($post_id, '_appointment_status', true);
            $status_labels = array(
                'pending' => __('Pending', 'medical-clinic'),
                'confirmed' => __('Confirmed', 'medical-clinic'),
                'completed' => __('Completed', 'medical-clinic'),
                'cancelled' => __('Cancelled', 'medical-clinic'),
            );
            echo isset($status_labels[$status]) ? esc_html($status_labels[$status]) : __('Unknown', 'medical-clinic');
        }
    }
}
add_action('manage_posts_custom_column', 'medical_clinic_custom_column_content', 10, 2);

/**
 * Make custom columns sortable
 */
function medical_clinic_sortable_columns($columns) {
    global $post_type;

    if ($post_type === 'appointment') {
        $columns['appointment_date'] = 'appointment_date';
        $columns['status'] = 'status';
    }

    return $columns;
}
add_filter('manage_edit-post_sortable_columns', 'medical_clinic_sortable_columns');

/**
 * Custom query for sorting
 */
function medical_clinic_custom_query_sort($query) {
    if (!is_admin() || !$query->is_main_query()) {
        return;
    }

    global $post_type;

    if ($post_type === 'appointment') {
        $orderby = $query->get('orderby');

        if ($orderby === 'appointment_date') {
            $query->set('meta_key', '_appointment_date');
            $query->set('orderby', 'meta_value');
        } elseif ($orderby === 'status') {
            $query->set('meta_key', '_appointment_status');
            $query->set('orderby', 'meta_value');
        }
    }
}
add_action('pre_get_posts', 'medical_clinic_custom_query_sort');