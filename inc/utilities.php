<?php
/**
 * Utility functions for Medical Clinic Theme
 *
 * @package Medical_Clinic_Theme
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Get theme option with fallback
 */
function medical_clinic_get_option($option_name, $default = '') {
    $option = get_option($option_name);
    return $option !== false ? $option : $default;
}

/**
 * Get theme mod with fallback
 */
function medical_clinic_get_theme_mod($mod_name, $default = '') {
    $mod = get_theme_mod($mod_name);
    return $mod !== false ? $mod : $default;
}

/**
 * Sanitize phone number
 */
function medical_clinic_sanitize_phone($phone) {
    return preg_replace('/[^\d+\-\(\)\s]/', '', $phone);
}

/**
 * Format phone number for display
 */
function medical_clinic_format_phone($phone) {
    $phone = medical_clinic_sanitize_phone($phone);

    // Remove all non-digit characters
    $phone = preg_replace('/\D/', '', $phone);

    // Format US phone numbers
    if (strlen($phone) === 10) {
        return '(' . substr($phone, 0, 3) . ') ' . substr($phone, 3, 3) . '-' . substr($phone, 6);
    } elseif (strlen($phone) === 11 && $phone[0] === '1') {
        $phone = substr($phone, 1);
        return '(' . substr($phone, 0, 3) . ') ' . substr($phone, 3, 3) . '-' . substr($phone, 6);
    }

    return $phone;
}

/**
 * Get clinic hours formatted
 */
function medical_clinic_get_clinic_hours() {
    $days = array(
        'monday' => __('Monday', 'medical-clinic'),
        'tuesday' => __('Tuesday', 'medical-clinic'),
        'wednesday' => __('Wednesday', 'medical-clinic'),
        'thursday' => __('Thursday', 'medical-clinic'),
        'friday' => __('Friday', 'medical-clinic'),
        'saturday' => __('Saturday', 'medical-clinic'),
        'sunday' => __('Sunday', 'medical-clinic')
    );

    $hours = array();

    foreach ($days as $key => $day_name) {
        $open = get_theme_mod('medical_clinic_' . $key . '_open');
        $close = get_theme_mod('medical_clinic_' . $key . '_close');

        if ($open && $close) {
            $hours[$key] = array(
                'day' => $day_name,
                'open' => $open,
                'close' => $close,
                'formatted' => $day_name . ': ' . $open . ' - ' . $close
            );
        }
    }

    return $hours;
}

/**
 * Check if clinic is currently open
 */
function medical_clinic_is_open() {
    $now = current_time('timestamp');
    $day_of_week = strtolower(date('l', $now));
    $current_time = date('H:i', $now);

    $open_time = get_theme_mod('medical_clinic_' . $day_of_week . '_open');
    $close_time = get_theme_mod('medical_clinic_' . $day_of_week . '_close');

    if (!$open_time || !$close_time) {
        return false;
    }

    return ($current_time >= $open_time && $current_time <= $close_time);
}

/**
 * Get next available appointment time
 */
function medical_clinic_get_next_available_time($doctor_id = null) {
    $clinic_hours = medical_clinic_get_clinic_hours();
    $now = current_time('timestamp');

    // Check today first
    $today = strtolower(date('l', $now));
    if (isset($clinic_hours[$today]) && medical_clinic_is_open()) {
        $next_time = date('H:i', strtotime('+1 hour', $now));
        if ($next_time <= $clinic_hours[$today]['close']) {
            return array(
                'date' => date('Y-m-d', $now),
                'time' => $next_time,
                'formatted' => date('l, F j, Y', $now) . ' at ' . $next_time
            );
        }
    }

    // Find next available day
    $days = array('monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday');
    $current_day_index = array_search(strtolower(date('l', $now)), $days);

    for ($i = 1; $i <= 7; $i++) {
        $check_day_index = ($current_day_index + $i) % 7;
        $check_day = $days[$check_day_index];

        if (isset($clinic_hours[$check_day])) {
            $next_date = date('Y-m-d', strtotime('+' . $i . ' days', $now));
            return array(
                'date' => $next_date,
                'time' => $clinic_hours[$check_day]['open'],
                'formatted' => date('l, F j, Y', strtotime($next_date)) . ' at ' . $clinic_hours[$check_day]['open']
            );
        }
    }

    return false;
}

/**
 * Get doctor specialties
 */
function medical_clinic_get_doctor_specialties($doctor_id) {
    return get_the_terms($doctor_id, 'doctor_specialty');
}

/**
 * Get service categories
 */
function medical_clinic_get_service_categories($service_id) {
    return get_the_terms($service_id, 'service_category');
}

/**
 * Get related doctors for a service
 */
function medical_clinic_get_related_doctors($service_id, $limit = 3) {
    $service_categories = medical_clinic_get_service_categories($service_id);

    if (!$service_categories) {
        return array();
    }

    $category_ids = wp_list_pluck($service_categories, 'term_id');

    $related_doctors = get_posts(array(
        'post_type' => 'doctor',
        'posts_per_page' => $limit,
        'tax_query' => array(
            array(
                'taxonomy' => 'doctor_specialty',
                'field' => 'term_id',
                'terms' => $category_ids,
            ),
        ),
        'post__not_in' => array($service_id),
    ));

    return $related_doctors;
}

/**
 * Get related services for a doctor
 */
function medical_clinic_get_related_services($doctor_id, $limit = 3) {
    $doctor_specialties = medical_clinic_get_doctor_specialties($doctor_id);

    if (!$doctor_specialties) {
        return array();
    }

    $specialty_ids = wp_list_pluck($doctor_specialties, 'term_id');

    $related_services = get_posts(array(
        'post_type' => 'medical_service',
        'posts_per_page' => $limit,
        'tax_query' => array(
            array(
                'taxonomy' => 'service_category',
                'field' => 'term_id',
                'terms' => $specialty_ids,
            ),
        ),
        'post__not_in' => array($doctor_id),
    ));

    return $related_services;
}

/**
 * Get patient testimonials
 */
function medical_clinic_get_testimonials($limit = 6) {
    return get_posts(array(
        'post_type' => 'testimonial',
        'posts_per_page' => $limit,
        'meta_query' => array(
            array(
                'key' => '_medical_clinic_testimonial_approved',
                'value' => '1',
                'compare' => '='
            )
        )
    ));
}

/**
 * Calculate BMI
 */
function medical_clinic_calculate_bmi($weight_kg, $height_cm) {
    if ($weight_kg <= 0 || $height_cm <= 0) {
        return false;
    }

    $height_m = $height_cm / 100;
    $bmi = $weight_kg / ($height_m * $height_m);

    return round($bmi, 1);
}

/**
 * Get BMI category
 */
function medical_clinic_get_bmi_category($bmi) {
    if ($bmi < 18.5) {
        return array(
            'category' => __('Underweight', 'medical-clinic'),
            'color' => '#3498db',
            'description' => __('Consider gaining some weight for better health.', 'medical-clinic')
        );
    } elseif ($bmi < 25) {
        return array(
            'category' => __('Normal weight', 'medical-clinic'),
            'color' => '#27ae60',
            'description' => __('Great! You are in a healthy weight range.', 'medical-clinic')
        );
    } elseif ($bmi < 30) {
        return array(
            'category' => __('Overweight', 'medical-clinic'),
            'color' => '#f39c12',
            'description' => __('Consider losing some weight for better health.', 'medical-clinic')
        );
    } else {
        return array(
            'category' => __('Obese', 'medical-clinic'),
            'color' => '#e74c3c',
            'description' => __('Consult with a healthcare professional for weight management.', 'medical-clinic')
        );
    }
}

/**
 * Format currency
 */
function medical_clinic_format_currency($amount, $currency = '$') {
    return $currency . number_format($amount, 2);
}

/**
 * Get emergency contact info
 */
function medical_clinic_get_emergency_info() {
    return array(
        'phone' => get_theme_mod('medical_clinic_emergency_phone', '911'),
        'message' => get_theme_mod('medical_clinic_emergency_message', __('For medical emergencies, call 911 immediately.', 'medical-clinic')),
        'hours' => get_theme_mod('medical_clinic_emergency_hours', __('24/7 Emergency Services Available', 'medical-clinic'))
    );
}

/**
 * Check if user is patient
 */
function medical_clinic_is_patient($user_id = null) {
    if (!$user_id) {
        $user_id = get_current_user_id();
    }

    $user = get_userdata($user_id);
    return in_array('patient', $user->roles);
}

/**
 * Check if user is doctor
 */
function medical_clinic_is_doctor($user_id = null) {
    if (!$user_id) {
        $user_id = get_current_user_id();
    }

    $user = get_userdata($user_id);
    return in_array('doctor', $user->roles);
}

/**
 * Get patient medical records
 */
function medical_clinic_get_patient_records($patient_id) {
    return get_posts(array(
        'post_type' => 'medical_record',
        'author' => $patient_id,
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'DESC'
    ));
}

/**
 * Format appointment date and time
 */
function medical_clinic_format_appointment_datetime($date, $time) {
    $datetime = $date . ' ' . $time;
    $timestamp = strtotime($datetime);

    return array(
        'formatted_date' => date_i18n(get_option('date_format'), $timestamp),
        'formatted_time' => date_i18n(get_option('time_format'), $timestamp),
        'formatted_datetime' => date_i18n(get_option('date_format') . ' ' . get_option('time_format'), $timestamp),
        'timestamp' => $timestamp
    );
}

/**
 * Get appointment status label
 */
function medical_clinic_get_appointment_status_label($status) {
    $statuses = array(
        'pending' => array(__('Pending', 'medical-clinic'), '#f39c12'),
        'confirmed' => array(__('Confirmed', 'medical-clinic'), '#27ae60'),
        'completed' => array(__('Completed', 'medical-clinic'), '#3498db'),
        'cancelled' => array(__('Cancelled', 'medical-clinic'), '#e74c3c'),
        'no_show' => array(__('No Show', 'medical-clinic'), '#95a5a6')
    );

    return isset($statuses[$status]) ? $statuses[$status] : array(__('Unknown', 'medical-clinic'), '#95a5a6');
}

/**
 * Send notification email
 */
function medical_clinic_send_notification($to, $subject, $message, $headers = array()) {
    $default_headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: ' . get_bloginfo('name') . ' <' . get_option('admin_email') . '>'
    );

    $headers = array_merge($default_headers, $headers);

    // Add clinic branding to message
    $message = medical_clinic_email_template($message);

    return wp_mail($to, $subject, $message, $headers);
}

/**
 * Email template wrapper
 */
function medical_clinic_email_template($content) {
    $clinic_name = get_theme_mod('medical_clinic_name', get_bloginfo('name'));
    $clinic_logo = get_theme_mod('medical_clinic_logo');
    $clinic_address = get_theme_mod('medical_clinic_address');
    $clinic_phone = get_theme_mod('medical_clinic_phone');

    ob_start();
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title><?php echo esc_html($clinic_name); ?></title>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .header { background: #007cba; color: #fff; padding: 20px; text-align: center; }
            .content { padding: 20px; max-width: 600px; margin: 0 auto; }
            .footer { background: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #666; }
            .logo { max-width: 200px; height: auto; }
        </style>
    </head>
    <body>
        <div class="header">
            <?php if ($clinic_logo): ?>
                <img src="<?php echo esc_url($clinic_logo); ?>" alt="<?php echo esc_attr($clinic_name); ?>" class="logo">
            <?php else: ?>
                <h1><?php echo esc_html($clinic_name); ?></h1>
            <?php endif; ?>
        </div>

        <div class="content">
            <?php echo wp_kses_post($content); ?>
        </div>

        <div class="footer">
            <p><?php echo esc_html($clinic_name); ?></p>
            <?php if ($clinic_address): ?>
                <p><?php echo esc_html($clinic_address); ?></p>
            <?php endif; ?>
            <?php if ($clinic_phone): ?>
                <p><?php _e('Phone:', 'medical-clinic'); ?> <?php echo esc_html(medical_clinic_format_phone($clinic_phone)); ?></p>
            <?php endif; ?>
            <p><?php _e('This is an automated message. Please do not reply.', 'medical-clinic'); ?></p>
        </div>
    </body>
    </html>
    <?php

    return ob_get_clean();
}

/**
 * Log activity for audit trail
 */
function medical_clinic_log_activity($action, $details = '', $user_id = null) {
    if (!$user_id) {
        $user_id = get_current_user_id();
    }

    $log_entry = array(
        'timestamp' => current_time('mysql'),
        'user_id' => $user_id,
        'action' => $action,
        'details' => $details,
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? ''
    );

    // Store in custom table or option for simplicity
    $logs = get_option('medical_clinic_activity_logs', array());
    $logs[] = $log_entry;

    // Keep only last 1000 entries
    if (count($logs) > 1000) {
        $logs = array_slice($logs, -1000);
    }

    update_option('medical_clinic_activity_logs', $logs);
}

/**
 * Get activity logs
 */
function medical_clinic_get_activity_logs($limit = 50) {
    $logs = get_option('medical_clinic_activity_logs', array());
    return array_slice(array_reverse($logs), 0, $limit);
}

/**
 * Validate date format
 */
function medical_clinic_validate_date($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

/**
 * Validate time format
 */
function medical_clinic_validate_time($time, $format = 'H:i') {
    $d = DateTime::createFromFormat($format, $time);
    return $d && $d->format($format) === $time;
}

/**
 * Get time slots for appointment booking
 */
function medical_clinic_get_time_slots($date = null, $doctor_id = null, $interval = 30) {
    $clinic_hours = medical_clinic_get_clinic_hours();

    if (!$date) {
        $date = date('Y-m-d');
    }

    $day_of_week = strtolower(date('l', strtotime($date)));

    if (!isset($clinic_hours[$day_of_week])) {
        return array(); // Clinic closed on this day
    }

    $open_time = $clinic_hours[$day_of_week]['open'];
    $close_time = $clinic_hours[$day_of_week]['close'];

    $slots = array();
    $current_time = strtotime($open_time);
    $end_time = strtotime($close_time);

    while ($current_time < $end_time) {
        $time_slot = date('H:i', $current_time);

        // Check if slot is available (not booked)
        $is_available = true;
        if ($doctor_id) {
            $is_available = medical_clinic_is_time_slot_available($date, $time_slot, $doctor_id);
        }

        $slots[] = array(
            'time' => $time_slot,
            'formatted' => date('g:i A', $current_time),
            'available' => $is_available
        );

        $current_time = strtotime('+' . $interval . ' minutes', $current_time);
    }

    return $slots;
}

/**
 * Check if time slot is available
 */
function medical_clinic_is_time_slot_available($date, $time, $doctor_id) {
    $appointments = get_posts(array(
        'post_type' => 'appointment',
        'meta_query' => array(
            'relation' => 'AND',
            array(
                'key' => '_medical_clinic_appointment_doctor',
                'value' => $doctor_id,
                'compare' => '='
            ),
            array(
                'key' => '_medical_clinic_appointment_date',
                'value' => $date,
                'compare' => '='
            ),
            array(
                'key' => '_medical_clinic_appointment_time',
                'value' => $time,
                'compare' => '='
            ),
            array(
                'key' => '_medical_clinic_appointment_status',
                'value' => array('cancelled', 'no_show'),
                'compare' => 'NOT IN'
            )
        )
    ));

    return empty($appointments);
}

/**
 * Get FAQ categories
 */
function medical_clinic_get_faq_categories() {
    return get_terms(array(
        'taxonomy' => 'faq_category',
        'hide_empty' => false,
    ));
}

/**
 * Get FAQs by category
 */
function medical_clinic_get_faqs_by_category($category_id, $limit = -1) {
    return get_posts(array(
        'post_type' => 'faq',
        'posts_per_page' => $limit,
        'tax_query' => array(
            array(
                'taxonomy' => 'faq_category',
                'field' => 'term_id',
                'terms' => $category_id,
            ),
        ),
    ));
}

/**
 * Search FAQs
 */
function medical_clinic_search_faqs($query, $limit = 10) {
    return get_posts(array(
        'post_type' => 'faq',
        'posts_per_page' => $limit,
        's' => $query,
    ));
}

/**
 * Get symptom checker results
 */
function medical_clinic_get_symptom_results($symptoms) {
    // This is a simplified version - in a real implementation,
    // you would integrate with a medical API or database
    $results = array();

    $common_symptoms = array(
        'headache' => array(
            'condition' => __('Tension Headache', 'medical-clinic'),
            'severity' => 'mild',
            'recommendation' => __('Rest, hydration, and over-the-counter pain relief. See a doctor if persistent.', 'medical-clinic')
        ),
        'fever' => array(
            'condition' => __('Viral Infection', 'medical-clinic'),
            'severity' => 'moderate',
            'recommendation' => __('Rest, fluids, and fever reducers. Contact doctor if fever >103°F or lasts >3 days.', 'medical-clinic')
        ),
        'cough' => array(
            'condition' => __('Upper Respiratory Infection', 'medical-clinic'),
            'severity' => 'mild',
            'recommendation' => __('Rest, hydration, and cough syrup. See doctor if symptoms worsen.', 'medical-clinic')
        ),
        'fatigue' => array(
            'condition' => __('General Fatigue', 'medical-clinic'),
            'severity' => 'mild',
            'recommendation' => __('Check sleep, diet, and stress levels. Consult doctor for persistent fatigue.', 'medical-clinic')
        )
    );

    foreach ($symptoms as $symptom) {
        $symptom = strtolower(trim($symptom));
        if (isset($common_symptoms[$symptom])) {
            $results[] = $common_symptoms[$symptom];
        }
    }

    if (empty($results)) {
        $results[] = array(
            'condition' => __('Unable to determine', 'medical-clinic'),
            'severity' => 'unknown',
            'recommendation' => __('Please consult with a healthcare professional for proper diagnosis.', 'medical-clinic')
        );
    }

    return $results;
}

/**
 * Get health articles by category
 */
function medical_clinic_get_health_articles($category = '', $limit = 6) {
    $args = array(
        'post_type' => 'health_article',
        'posts_per_page' => $limit,
        'orderby' => 'date',
        'order' => 'DESC'
    );

    if ($category) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'health_category',
                'field' => 'slug',
                'terms' => $category,
            ),
        );
    }

    return get_posts($args);
}

/**
 * Get login form HTML
 */
function medical_clinic_get_login_form() {
    ob_start();
    ?>
    <form method="post" action="<?php echo wp_login_url(); ?>" class="medical-clinic-form login-form">
        <?php wp_nonce_field('medical_clinic_login', 'login_nonce'); ?>

        <div class="form-group">
            <label for="user_login"><?php _e('Username or Email', 'medical-clinic'); ?></label>
            <input type="text" name="log" id="user_login" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="user_pass"><?php _e('Password', 'medical-clinic'); ?></label>
            <input type="password" name="pwd" id="user_pass" class="form-control" required>
        </div>

        <div class="form-group checkbox-group">
            <label>
                <input type="checkbox" name="rememberme" id="rememberme" value="forever">
                <?php _e('Remember Me', 'medical-clinic'); ?>
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" name="wp-submit" class="btn btn-primary btn-block">
                <?php _e('Login', 'medical-clinic'); ?>
            </button>
        </div>

        <input type="hidden" name="redirect_to" value="<?php echo esc_url(home_url('/patient-portal')); ?>">
    </form>
    <?php
    return ob_get_clean();
}

/**
 * Get registration form HTML
 */
function medical_clinic_get_register_form() {
    if (!get_option('users_can_register')) {
        return '<p>' . __('Registration is currently disabled.', 'medical-clinic') . '</p>';
    }

    ob_start();
    ?>
    <form method="post" action="<?php echo wp_registration_url(); ?>" class="medical-clinic-form register-form">
        <?php wp_nonce_field('medical_clinic_register', 'register_nonce'); ?>

        <div class="form-group">
            <label for="user_login"><?php _e('Username', 'medical-clinic'); ?></label>
            <input type="text" name="user_login" id="user_login" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="user_email"><?php _e('Email', 'medical-clinic'); ?></label>
            <input type="email" name="user_email" id="user_email" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="first_name"><?php _e('First Name', 'medical-clinic'); ?></label>
            <input type="text" name="first_name" id="first_name" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="last_name"><?php _e('Last Name', 'medical-clinic'); ?></label>
            <input type="text" name="last_name" id="last_name" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="phone"><?php _e('Phone Number', 'medical-clinic'); ?></label>
            <input type="tel" name="phone" id="phone" class="form-control">
        </div>

        <div class="form-group">
            <label for="emergency_contact"><?php _e('Emergency Contact', 'medical-clinic'); ?></label>
            <input type="text" name="emergency_contact" id="emergency_contact" class="form-control">
        </div>

        <div class="form-actions">
            <button type="submit" name="wp-submit" class="btn btn-primary btn-block">
                <?php _e('Register', 'medical-clinic'); ?>
            </button>
        </div>

        <input type="hidden" name="redirect_to" value="<?php echo esc_url(home_url('/patient-portal')); ?>">
    </form>
    <?php
    return ob_get_clean();
}

/**
 * Get popular health articles
 */
function medical_clinic_get_popular_articles($limit = 5) {
    return get_posts(array(
        'post_type' => 'health_article',
        'posts_per_page' => $limit,
        'meta_key' => '_medical_clinic_article_views',
        'orderby' => 'meta_value_num',
        'order' => 'DESC'
    ));
}

/**
 * Track article views
 */
function medical_clinic_track_article_view($post_id) {
    if (get_post_type($post_id) === 'health_article') {
        $views = get_post_meta($post_id, '_medical_clinic_article_views', true);
        $views = $views ? $views + 1 : 1;
        update_post_meta($post_id, '_medical_clinic_article_views', $views);
    }
}

/**
 * Get clinic statistics
 */
function medical_clinic_get_statistics() {
    return array(
        'total_doctors' => wp_count_posts('doctor')->publish,
        'total_services' => wp_count_posts('medical_service')->publish,
        'total_articles' => wp_count_posts('health_article')->publish,
        'total_appointments' => wp_count_posts('appointment')->publish,
        'total_patients' => count(get_users(array('role' => 'patient'))),
        'total_testimonials' => wp_count_posts('testimonial')->publish
    );
}

/**
 * Generate random medical ID
 */
function medical_clinic_generate_medical_id($prefix = 'MC') {
    return $prefix . date('Y') . strtoupper(substr(md5(uniqid()), 0, 6));
}

/**
 * Sanitize medical data
 */
function medical_clinic_sanitize_medical_data($data) {
    if (is_array($data)) {
        return array_map('medical_clinic_sanitize_medical_data', $data);
    }

    // Remove any potentially harmful characters while preserving medical terminology
    return sanitize_text_field($data);
}

/**
 * Format file size
 */
function medical_clinic_format_file_size($bytes) {
    $units = array('B', 'KB', 'MB', 'GB', 'TB');
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= pow(1024, $pow);

    return round($bytes, 2) . ' ' . $units[$pow];
}

/**
 * Check file type for medical uploads
 */
function medical_clinic_validate_medical_file($file) {
    $allowed_types = array(
        'image/jpeg',
        'image/png',
        'image/gif',
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
    );

    $max_size = 5 * 1024 * 1024; // 5MB

    if (!in_array($file['type'], $allowed_types)) {
        return new WP_Error('invalid_file_type', __('Invalid file type. Only images, PDF, and Word documents are allowed.', 'medical-clinic'));
    }

    if ($file['size'] > $max_size) {
        return new WP_Error('file_too_large', __('File size too large. Maximum size is 5MB.', 'medical-clinic'));
    }

    return true;
}

/**
 * Get clinic social media links
 */
function medical_clinic_get_social_links() {
    return array(
        'facebook' => get_theme_mod('medical_clinic_facebook'),
        'twitter' => get_theme_mod('medical_clinic_twitter'),
        'instagram' => get_theme_mod('medical_clinic_instagram'),
        'linkedin' => get_theme_mod('medical_clinic_linkedin'),
        'youtube' => get_theme_mod('medical_clinic_youtube')
    );
}

/**
 * Render social media links
 */
function medical_clinic_render_social_links() {
    $social_links = medical_clinic_get_social_links();
    $output = '';

    foreach ($social_links as $platform => $url) {
        if ($url) {
            $output .= '<a href="' . esc_url($url) . '" target="_blank" rel="noopener noreferrer" class="social-link social-' . $platform . '" aria-label="' . ucfirst($platform) . '">';
            $output .= '<span class="screen-reader-text">' . ucfirst($platform) . '</span>';
            $output .= '</a>';
        }
    }

    return $output;
}

/**
 * Get clinic contact information
 */
function medical_clinic_get_contact_info() {
    return array(
        'address' => get_theme_mod('medical_clinic_address'),
        'phone' => get_theme_mod('medical_clinic_phone'),
        'email' => get_theme_mod('medical_clinic_email', get_bloginfo('admin_email')),
        'hours' => medical_clinic_get_clinic_hours(),
        'emergency' => medical_clinic_get_emergency_info()
    );
}

/**
 * Debug function for development
 */
function medical_clinic_debug($data, $label = '') {
    if (defined('WP_DEBUG') && WP_DEBUG) {
        echo '<pre style="background: #f1f1f1; padding: 10px; margin: 10px; border: 1px solid #ddd;">';
        if ($label) {
            echo '<strong>' . esc_html($label) . ':</strong><br>';
        }
        var_dump($data);
        echo '</pre>';
    }
}

/**
 * Get theme version for cache busting
 */
function medical_clinic_get_theme_version() {
    $theme = wp_get_theme();
    return $theme->get('Version');
}

/**
 * Minify CSS string
 */
function medical_clinic_minify_css($css) {
    // Remove comments
    $css = preg_replace('!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $css);
    // Remove space after colons
    $css = str_replace(': ', ':', $css);
    // Remove whitespace
    $css = str_replace(array("\r\n", "\r", "\n", "\t", '  ', '    ', '    '), '', $css);
    return $css;
}

/**
 * Minify JS string
 */
function medical_clinic_minify_js($js) {
    // Remove comments
    $js = preg_replace('/\/\*.*?\*\//s', '', $js);
    $js = preg_replace('/\/\/.*$/m', '', $js);
    // Remove whitespace
    $js = str_replace(array("\r\n", "\r", "\n", "\t", '  ', '    ', '    '), '', $js);
    return $js;
}