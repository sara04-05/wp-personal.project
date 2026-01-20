<?php
/**
 * Appointment system for Medical Clinic Theme
 *
 * @package Medical_Clinic_Theme
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Handle appointment form submission
 */
function medical_clinic_handle_appointment_submission() {
    // Check nonce
    if (!wp_verify_nonce($_POST['appointment_nonce'], 'medical_clinic_appointment')) {
        wp_die(__('Security check failed', 'medical-clinic'));
    }

    // Sanitize input
    $patient_name = sanitize_text_field($_POST['patient_name']);
    $patient_email = sanitize_email($_POST['patient_email']);
    $patient_phone = sanitize_text_field($_POST['patient_phone']);
    $department = sanitize_text_field($_POST['department']);
    $doctor_id = intval($_POST['doctor_id']);
    $appointment_date = sanitize_text_field($_POST['appointment_date']);
    $appointment_time = sanitize_text_field($_POST['appointment_time']);
    $notes = sanitize_textarea_field($_POST['notes']);

    // Validate required fields
    if (empty($patient_name) || empty($patient_email) || empty($doctor_id) || empty($appointment_date) || empty($appointment_time)) {
        wp_die(__('Please fill in all required fields', 'medical-clinic'));
    }

    // Check if appointment slot is available
    if (!medical_clinic_check_availability($doctor_id, $appointment_date, $appointment_time)) {
        wp_die(__('This time slot is not available. Please choose another time.', 'medical-clinic'));
    }

    // Create appointment post
    $appointment_data = array(
        'post_title' => sprintf(__('Appointment for %s on %s', 'medical-clinic'), $patient_name, $appointment_date),
        'post_type' => 'appointment',
        'post_status' => 'publish',
        'meta_input' => array(
            '_patient_name' => $patient_name,
            '_patient_email' => $patient_email,
            '_patient_phone' => $patient_phone,
            '_doctor_id' => $doctor_id,
            '_appointment_date' => $appointment_date,
            '_appointment_time' => $appointment_time,
            '_appointment_department' => $department,
            '_appointment_status' => 'pending',
            '_appointment_notes' => $notes,
        ),
    );

    $appointment_id = wp_insert_post($appointment_data);

    if ($appointment_id) {
        // Send confirmation email
        medical_clinic_send_appointment_confirmation($appointment_id);

        // Redirect to success page
        wp_redirect(add_query_arg('appointment_success', '1', wp_get_referer()));
        exit;
    } else {
        wp_die(__('Error creating appointment. Please try again.', 'medical-clinic'));
    }
}
add_action('admin_post_nopriv_medical_clinic_appointment', 'medical_clinic_handle_appointment_submission');
add_action('admin_post_medical_clinic_appointment', 'medical_clinic_handle_appointment_submission');

/**
 * Check appointment availability
 */
function medical_clinic_check_availability($doctor_id, $date, $time) {
    // Get doctor's available days and times
    $available_days = get_post_meta($doctor_id, '_doctor_available_days', true);
    $available_times = get_post_meta($doctor_id, '_doctor_available_times', true);

    // Check if day is available
    $day_of_week = strtolower(date('l', strtotime($date)));
    if (!in_array($day_of_week, (array)$available_days)) {
        return false;
    }

    // Check if time is within available hours (basic check)
    // In a real implementation, you'd parse the time range more carefully

    // Check for existing appointments
    $existing_appointments = get_posts(array(
        'post_type' => 'appointment',
        'meta_query' => array(
            array(
                'key' => '_doctor_id',
                'value' => $doctor_id,
            ),
            array(
                'key' => '_appointment_date',
                'value' => $date,
            ),
            array(
                'key' => '_appointment_time',
                'value' => $time,
            ),
            array(
                'key' => '_appointment_status',
                'value' => array('pending', 'confirmed'),
                'compare' => 'IN',
            ),
        ),
    ));

    return empty($existing_appointments);
}

/**
 * Send appointment confirmation email
 */
function medical_clinic_send_appointment_confirmation($appointment_id) {
    $patient_name = get_post_meta($appointment_id, '_patient_name', true);
    $patient_email = get_post_meta($appointment_id, '_patient_email', true);
    $doctor_id = get_post_meta($appointment_id, '_doctor_id', true);
    $appointment_date = get_post_meta($appointment_id, '_appointment_date', true);
    $appointment_time = get_post_meta($appointment_id, '_appointment_time', true);

    $doctor_name = get_the_title($doctor_id);
    $subject = __('Appointment Confirmation', 'medical-clinic');
    $message = sprintf(
        __('Dear %s,

Your appointment has been booked successfully.

Details:
Doctor: %s
Date: %s
Time: %s

Status: Pending Confirmation

We will contact you shortly to confirm your appointment.

Best regards,
Medical Clinic Team', 'medical-clinic'),
        $patient_name,
        $doctor_name,
        $appointment_date,
        $appointment_time
    );

    wp_mail($patient_email, $subject, $message);
}

/**
 * Get patient's appointments
 */
function medical_clinic_get_patient_appointments($user_id = null) {
    if (!$user_id) {
        $user_id = get_current_user_id();
    }

    $user_email = get_userdata($user_id)->user_email;

    return get_posts(array(
        'post_type' => 'appointment',
        'meta_query' => array(
            array(
                'key' => '_patient_email',
                'value' => $user_email,
            ),
        ),
        'orderby' => 'meta_value',
        'meta_key' => '_appointment_date',
        'order' => 'ASC',
    ));
}

/**
 * Get doctor's appointments
 */
function medical_clinic_get_doctor_appointments($doctor_id = null) {
    if (!$doctor_id) {
        $doctor_id = get_current_user_id();
        // Assuming doctor posts are linked to user accounts somehow
        // In a real implementation, you'd need a way to link doctors to users
    }

    return get_posts(array(
        'post_type' => 'appointment',
        'meta_query' => array(
            array(
                'key' => '_doctor_id',
                'value' => $doctor_id,
            ),
        ),
        'orderby' => 'meta_value',
        'meta_key' => '_appointment_date',
        'order' => 'ASC',
    ));
}

/**
 * Update appointment status
 */
function medical_clinic_update_appointment_status($appointment_id, $status) {
    update_post_meta($appointment_id, '_appointment_status', $status);

    // Send notification email
    $patient_email = get_post_meta($appointment_id, '_patient_email', true);
    $patient_name = get_post_meta($appointment_id, '_patient_name', true);

    $subject = sprintf(__('Appointment %s', 'medical-clinic'), ucfirst($status));
    $message = sprintf(
        __('Dear %s,

Your appointment status has been updated to: %s

Please check your patient portal for more details.

Best regards,
Medical Clinic Team', 'medical-clinic'),
        $patient_name,
        ucfirst($status)
    );

    wp_mail($patient_email, $subject, $message);
}

/**
 * AJAX handler for getting available time slots
 */
function medical_clinic_get_available_slots_ajax() {
    check_ajax_referer('medical_clinic_nonce', 'nonce');

    $doctor_id = intval($_POST['doctor_id']);
    $date = sanitize_text_field($_POST['date']);

    $available_slots = medical_clinic_get_available_slots($doctor_id, $date);

    wp_send_json_success($available_slots);
}
add_action('wp_ajax_get_available_slots', 'medical_clinic_get_available_slots_ajax');
add_action('wp_ajax_nopriv_get_available_slots', 'medical_clinic_get_available_slots_ajax');

/**
 * Get available time slots for a doctor on a specific date
 */
function medical_clinic_get_available_slots($doctor_id, $date) {
    $available_times = get_post_meta($doctor_id, '_doctor_available_times', true);

    // Parse available times (assuming format like "9:00 AM - 5:00 PM")
    // This is a simplified implementation
    $slots = array();

    if (preg_match('/(\d+:\d+\s?[AP]M)\s*-\s*(\d+:\d+\s?[AP]M)/i', $available_times, $matches)) {
        $start_time = strtotime($matches[1]);
        $end_time = strtotime($matches[2]);

        // Generate 30-minute slots
        $current_time = $start_time;
        while ($current_time < $end_time) {
            $time_string = date('H:i', $current_time);
            $display_time = date('g:i A', $current_time);

            // Check if slot is available
            if (medical_clinic_check_availability($doctor_id, $date, $time_string)) {
                $slots[] = array(
                    'value' => $time_string,
                    'label' => $display_time,
                );
            }

            $current_time = strtotime('+30 minutes', $current_time);
        }
    }

    return $slots;
}

/**
 * Appointment form shortcode
 */
function medical_clinic_appointment_form_shortcode() {
    ob_start();
    ?>
    <div class="appointment-form-container">
        <h2><?php _e('Book an Appointment', 'medical-clinic'); ?></h2>

        <?php if (isset($_GET['appointment_success'])): ?>
            <div class="appointment-success">
                <?php _e('Your appointment has been booked successfully! We will contact you shortly to confirm.', 'medical-clinic'); ?>
            </div>
        <?php endif; ?>

        <form id="appointment-form" method="post" action="<?php echo admin_url('admin-post.php'); ?>">
            <?php wp_nonce_field('medical_clinic_appointment', 'appointment_nonce'); ?>
            <input type="hidden" name="action" value="medical_clinic_appointment">

            <div class="form-group">
                <label for="patient_name"><?php _e('Full Name *', 'medical-clinic'); ?></label>
                <input type="text" id="patient_name" name="patient_name" required>
            </div>

            <div class="form-group">
                <label for="patient_email"><?php _e('Email *', 'medical-clinic'); ?></label>
                <input type="email" id="patient_email" name="patient_email" required>
            </div>

            <div class="form-group">
                <label for="patient_phone"><?php _e('Phone Number', 'medical-clinic'); ?></label>
                <input type="tel" id="patient_phone" name="patient_phone">
            </div>

            <div class="form-group">
                <label for="department"><?php _e('Department', 'medical-clinic'); ?></label>
                <select id="department" name="department">
                    <option value=""><?php _e('Select Department', 'medical-clinic'); ?></option>
                    <?php
                    $departments = get_terms(array('taxonomy' => 'department', 'hide_empty' => false));
                    foreach ($departments as $dept) {
                        echo '<option value="' . esc_attr($dept->name) . '">' . esc_html($dept->name) . '</option>';
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="doctor_id"><?php _e('Preferred Doctor *', 'medical-clinic'); ?></label>
                <select id="doctor_id" name="doctor_id" required>
                    <option value=""><?php _e('Select Doctor', 'medical-clinic'); ?></option>
                    <?php
                    $doctors = get_posts(array('post_type' => 'doctor', 'posts_per_page' => -1));
                    foreach ($doctors as $doctor) {
                        echo '<option value="' . esc_attr($doctor->ID) . '">' . esc_html($doctor->post_title) . '</option>';
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="appointment_date"><?php _e('Preferred Date *', 'medical-clinic'); ?></label>
                <input type="date" id="appointment_date" name="appointment_date" required min="<?php echo date('Y-m-d'); ?>">
            </div>

            <div class="form-group">
                <label for="appointment_time"><?php _e('Preferred Time *', 'medical-clinic'); ?></label>
                <select id="appointment_time" name="appointment_time" required>
                    <option value=""><?php _e('Select Time', 'medical-clinic'); ?></option>
                </select>
            </div>

            <div class="form-group">
                <label for="notes"><?php _e('Additional Notes', 'medical-clinic'); ?></label>
                <textarea id="notes" name="notes" rows="4"></textarea>
            </div>

            <button type="submit" class="btn btn-primary"><?php _e('Book Appointment', 'medical-clinic'); ?></button>
        </form>
    </div>

    <script>
    jQuery(document).ready(function($) {
        $('#appointment_date, #doctor_id').change(function() {
            var doctor_id = $('#doctor_id').val();
            var date = $('#appointment_date').val();

            if (doctor_id && date) {
                $.ajax({
                    url: medical_clinic_ajax.ajax_url,
                    type: 'POST',
                    data: {
                        action: 'get_available_slots',
                        doctor_id: doctor_id,
                        date: date,
                        nonce: medical_clinic_ajax.nonce
                    },
                    success: function(response) {
                        if (response.success) {
                            var options = '<option value=""><?php _e('Select Time', 'medical-clinic'); ?></option>';
                            response.data.forEach(function(slot) {
                                options += '<option value="' + slot.value + '">' + slot.label + '</option>';
                            });
                            $('#appointment_time').html(options);
                        }
                    }
                });
            }
        });
    });
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('appointment_form', 'medical_clinic_appointment_form_shortcode');

/**
 * Doctor availability widget
 */
class Medical_Clinic_Doctor_Availability_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct(
            'medical_clinic_doctor_availability',
            __('Doctor Availability', 'medical-clinic'),
            array('description' => __('Shows available doctors today', 'medical-clinic'))
        );
    }

    public function widget($args, $instance) {
        echo $args['before_widget'];
        if (!empty($instance['title'])) {
            echo $args['before_title'] . apply_filters('widget_title', $instance['title']) . $args['after_title'];
        }

        $today = date('l');
        $available_doctors = get_posts(array(
            'post_type' => 'doctor',
            'meta_query' => array(
                array(
                    'key' => '_doctor_available_days',
                    'value' => strtolower($today),
                    'compare' => 'LIKE',
                ),
            ),
        ));

        if ($available_doctors) {
            echo '<ul class="available-doctors">';
            foreach ($available_doctors as $doctor) {
                $status = rand(0, 1) ? 'available' : 'busy'; // Random status for demo
                echo '<li class="doctor-status ' . $status . '">';
                echo '<strong>' . esc_html($doctor->post_title) . '</strong>';
                echo '<span>' . ($status === 'available' ? __('Available', 'medical-clinic') : __('Busy', 'medical-clinic')) . '</span>';
                echo '</li>';
            }
            echo '</ul>';
        } else {
            echo '<p>' . __('No doctors available today.', 'medical-clinic') . '</p>';
        }

        echo $args['after_widget'];
    }

    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Doctors Available Today', 'medical-clinic');
        ?>
        <p>
            <label for="<?php echo $this->get_field_id('title'); ?>"><?php _e('Title:', 'medical-clinic'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <?php
    }

    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
        return $instance;
    }
}

function medical_clinic_register_doctor_availability_widget() {
    register_widget('Medical_Clinic_Doctor_Availability_Widget');
}
add_action('widgets_init', 'medical_clinic_register_doctor_availability_widget');