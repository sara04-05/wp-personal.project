<?php
/**
 * Custom meta boxes for Medical Clinic Theme
 *
 * @package Medical_Clinic_Theme
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add meta boxes
 */
function medical_clinic_add_meta_boxes() {
    // Doctor meta box
    add_meta_box(
        'doctor_details',
        __('Doctor Details', 'medical-clinic'),
        'medical_clinic_doctor_meta_box_callback',
        'doctor',
        'normal',
        'high'
    );

    // Medical Service meta box
    add_meta_box(
        'service_details',
        __('Service Details', 'medical-clinic'),
        'medical_clinic_service_meta_box_callback',
        'medical_service',
        'normal',
        'high'
    );

    // Appointment meta box
    add_meta_box(
        'appointment_details',
        __('Appointment Details', 'medical-clinic'),
        'medical_clinic_appointment_meta_box_callback',
        'appointment',
        'normal',
        'high'
    );

    // Health Article meta box
    add_meta_box(
        'article_details',
        __('Article Details', 'medical-clinic'),
        'medical_clinic_article_meta_box_callback',
        'health_article',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'medical_clinic_add_meta_boxes');

/**
 * Doctor meta box callback
 */
function medical_clinic_doctor_meta_box_callback($post) {
    wp_nonce_field('medical_clinic_doctor_meta_box', 'medical_clinic_doctor_meta_box_nonce');

    $specialization = get_post_meta($post->ID, '_doctor_specialization', true);
    $qualifications = get_post_meta($post->ID, '_doctor_qualifications', true);
    $experience = get_post_meta($post->ID, '_doctor_experience', true);
    $available_days = get_post_meta($post->ID, '_doctor_available_days', true);
    $available_times = get_post_meta($post->ID, '_doctor_available_times', true);
    $languages = get_post_meta($post->ID, '_doctor_languages', true);
    $phone = get_post_meta($post->ID, '_doctor_phone', true);
    $email = get_post_meta($post->ID, '_doctor_email', true);

    ?>
    <table class="form-table">
        <tr>
            <th><label for="doctor_specialization"><?php _e('Specialization', 'medical-clinic'); ?></label></th>
            <td><input type="text" id="doctor_specialization" name="doctor_specialization" value="<?php echo esc_attr($specialization); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="doctor_qualifications"><?php _e('Qualifications', 'medical-clinic'); ?></label></th>
            <td><input type="text" id="doctor_qualifications" name="doctor_qualifications" value="<?php echo esc_attr($qualifications); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="doctor_experience"><?php _e('Years of Experience', 'medical-clinic'); ?></label></th>
            <td><input type="number" id="doctor_experience" name="doctor_experience" value="<?php echo esc_attr($experience); ?>" min="0" /></td>
        </tr>
        <tr>
            <th><label for="doctor_available_days"><?php _e('Available Days', 'medical-clinic'); ?></label></th>
            <td>
                <select id="doctor_available_days" name="doctor_available_days[]" multiple class="regular-text">
                    <option value="monday" <?php echo in_array('monday', (array)$available_days) ? 'selected' : ''; ?>><?php _e('Monday', 'medical-clinic'); ?></option>
                    <option value="tuesday" <?php echo in_array('tuesday', (array)$available_days) ? 'selected' : ''; ?>><?php _e('Tuesday', 'medical-clinic'); ?></option>
                    <option value="wednesday" <?php echo in_array('wednesday', (array)$available_days) ? 'selected' : ''; ?>><?php _e('Wednesday', 'medical-clinic'); ?></option>
                    <option value="thursday" <?php echo in_array('thursday', (array)$available_days) ? 'selected' : ''; ?>><?php _e('Thursday', 'medical-clinic'); ?></option>
                    <option value="friday" <?php echo in_array('friday', (array)$available_days) ? 'selected' : ''; ?>><?php _e('Friday', 'medical-clinic'); ?></option>
                    <option value="saturday" <?php echo in_array('saturday', (array)$available_days) ? 'selected' : ''; ?>><?php _e('Saturday', 'medical-clinic'); ?></option>
                    <option value="sunday" <?php echo in_array('sunday', (array)$available_days) ? 'selected' : ''; ?>><?php _e('Sunday', 'medical-clinic'); ?></option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="doctor_available_times"><?php _e('Available Times', 'medical-clinic'); ?></label></th>
            <td><input type="text" id="doctor_available_times" name="doctor_available_times" value="<?php echo esc_attr($available_times); ?>" class="regular-text" placeholder="e.g., 9:00 AM - 5:00 PM" /></td>
        </tr>
        <tr>
            <th><label for="doctor_languages"><?php _e('Languages Spoken', 'medical-clinic'); ?></label></th>
            <td><input type="text" id="doctor_languages" name="doctor_languages" value="<?php echo esc_attr($languages); ?>" class="regular-text" placeholder="e.g., English, Spanish" /></td>
        </tr>
        <tr>
            <th><label for="doctor_phone"><?php _e('Phone Number', 'medical-clinic'); ?></label></th>
            <td><input type="tel" id="doctor_phone" name="doctor_phone" value="<?php echo esc_attr($phone); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="doctor_email"><?php _e('Email', 'medical-clinic'); ?></label></th>
            <td><input type="email" id="doctor_email" name="doctor_email" value="<?php echo esc_attr($email); ?>" class="regular-text" /></td>
        </tr>
    </table>
    <?php
}

/**
 * Service meta box callback
 */
function medical_clinic_service_meta_box_callback($post) {
    wp_nonce_field('medical_clinic_service_meta_box', 'medical_clinic_service_meta_box_nonce');

    $symptoms = get_post_meta($post->ID, '_service_symptoms', true);
    $procedure = get_post_meta($post->ID, '_service_procedure', true);
    $cost = get_post_meta($post->ID, '_service_cost', true);
    $duration = get_post_meta($post->ID, '_service_duration', true);
    $related_doctors = get_post_meta($post->ID, '_service_related_doctors', true);

    ?>
    <table class="form-table">
        <tr>
            <th><label for="service_symptoms"><?php _e('Symptoms Treated', 'medical-clinic'); ?></label></th>
            <td><textarea id="service_symptoms" name="service_symptoms" rows="3" class="regular-text"><?php echo esc_textarea($symptoms); ?></textarea></td>
        </tr>
        <tr>
            <th><label for="service_procedure"><?php _e('Procedure Overview', 'medical-clinic'); ?></label></th>
            <td><textarea id="service_procedure" name="service_procedure" rows="5" class="regular-text"><?php echo esc_textarea($procedure); ?></textarea></td>
        </tr>
        <tr>
            <th><label for="service_cost"><?php _e('Cost Estimate', 'medical-clinic'); ?></label></th>
            <td><input type="text" id="service_cost" name="service_cost" value="<?php echo esc_attr($cost); ?>" class="regular-text" placeholder="e.g., $150 - $300" /></td>
        </tr>
        <tr>
            <th><label for="service_duration"><?php _e('Duration', 'medical-clinic'); ?></label></th>
            <td><input type="text" id="service_duration" name="service_duration" value="<?php echo esc_attr($duration); ?>" class="regular-text" placeholder="e.g., 30 minutes" /></td>
        </tr>
        <tr>
            <th><label for="service_related_doctors"><?php _e('Related Doctors', 'medical-clinic'); ?></label></th>
            <td>
                <select id="service_related_doctors" name="service_related_doctors[]" multiple class="regular-text">
                    <?php
                    $doctors = get_posts(array('post_type' => 'doctor', 'posts_per_page' => -1));
                    foreach ($doctors as $doctor) {
                        $selected = in_array($doctor->ID, (array)$related_doctors) ? 'selected' : '';
                        echo '<option value="' . esc_attr($doctor->ID) . '" ' . $selected . '>' . esc_html($doctor->post_title) . '</option>';
                    }
                    ?>
                </select>
            </td>
        </tr>
    </table>
    <?php
}

/**
 * Appointment meta box callback
 */
function medical_clinic_appointment_meta_box_callback($post) {
    wp_nonce_field('medical_clinic_appointment_meta_box', 'medical_clinic_appointment_meta_box_nonce');

    $patient_name = get_post_meta($post->ID, '_patient_name', true);
    $patient_email = get_post_meta($post->ID, '_patient_email', true);
    $patient_phone = get_post_meta($post->ID, '_patient_phone', true);
    $doctor_id = get_post_meta($post->ID, '_doctor_id', true);
    $appointment_date = get_post_meta($post->ID, '_appointment_date', true);
    $appointment_time = get_post_meta($post->ID, '_appointment_time', true);
    $department = get_post_meta($post->ID, '_appointment_department', true);
    $status = get_post_meta($post->ID, '_appointment_status', true);
    $notes = get_post_meta($post->ID, '_appointment_notes', true);

    ?>
    <table class="form-table">
        <tr>
            <th><label for="patient_name"><?php _e('Patient Name', 'medical-clinic'); ?></label></th>
            <td><input type="text" id="patient_name" name="patient_name" value="<?php echo esc_attr($patient_name); ?>" class="regular-text" required /></td>
        </tr>
        <tr>
            <th><label for="patient_email"><?php _e('Patient Email', 'medical-clinic'); ?></label></th>
            <td><input type="email" id="patient_email" name="patient_email" value="<?php echo esc_attr($patient_email); ?>" class="regular-text" required /></td>
        </tr>
        <tr>
            <th><label for="patient_phone"><?php _e('Patient Phone', 'medical-clinic'); ?></label></th>
            <td><input type="tel" id="patient_phone" name="patient_phone" value="<?php echo esc_attr($patient_phone); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="doctor_id"><?php _e('Doctor', 'medical-clinic'); ?></label></th>
            <td>
                <select id="doctor_id" name="doctor_id" class="regular-text" required>
                    <option value=""><?php _e('Select Doctor', 'medical-clinic'); ?></option>
                    <?php
                    $doctors = get_posts(array('post_type' => 'doctor', 'posts_per_page' => -1));
                    foreach ($doctors as $doctor) {
                        $selected = ($doctor->ID == $doctor_id) ? 'selected' : '';
                        echo '<option value="' . esc_attr($doctor->ID) . '" ' . $selected . '>' . esc_html($doctor->post_title) . '</option>';
                    }
                    ?>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="appointment_date"><?php _e('Appointment Date', 'medical-clinic'); ?></label></th>
            <td><input type="date" id="appointment_date" name="appointment_date" value="<?php echo esc_attr($appointment_date); ?>" class="regular-text" required /></td>
        </tr>
        <tr>
            <th><label for="appointment_time"><?php _e('Appointment Time', 'medical-clinic'); ?></label></th>
            <td><input type="time" id="appointment_time" name="appointment_time" value="<?php echo esc_attr($appointment_time); ?>" class="regular-text" required /></td>
        </tr>
        <tr>
            <th><label for="appointment_department"><?php _e('Department', 'medical-clinic'); ?></label></th>
            <td><input type="text" id="appointment_department" name="appointment_department" value="<?php echo esc_attr($department); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="appointment_status"><?php _e('Status', 'medical-clinic'); ?></label></th>
            <td>
                <select id="appointment_status" name="appointment_status" class="regular-text">
                    <option value="pending" <?php selected($status, 'pending'); ?>><?php _e('Pending', 'medical-clinic'); ?></option>
                    <option value="confirmed" <?php selected($status, 'confirmed'); ?>><?php _e('Confirmed', 'medical-clinic'); ?></option>
                    <option value="completed" <?php selected($status, 'completed'); ?>><?php _e('Completed', 'medical-clinic'); ?></option>
                    <option value="cancelled" <?php selected($status, 'cancelled'); ?>><?php _e('Cancelled', 'medical-clinic'); ?></option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="appointment_notes"><?php _e('Notes', 'medical-clinic'); ?></label></th>
            <td><textarea id="appointment_notes" name="appointment_notes" rows="3" class="regular-text"><?php echo esc_textarea($notes); ?></textarea></td>
        </tr>
    </table>
    <?php
}

/**
 * Article meta box callback
 */
function medical_clinic_article_meta_box_callback($post) {
    wp_nonce_field('medical_clinic_article_meta_box', 'medical_clinic_article_meta_box_nonce');

    $medical_disclaimer = get_post_meta($post->ID, '_article_medical_disclaimer', true);
    $reading_time = get_post_meta($post->ID, '_article_reading_time', true);

    ?>
    <table class="form-table">
        <tr>
            <th><label for="article_medical_disclaimer"><?php _e('Medical Disclaimer', 'medical-clinic'); ?></label></th>
            <td><textarea id="article_medical_disclaimer" name="article_medical_disclaimer" rows="3" class="regular-text"><?php echo esc_textarea($medical_disclaimer); ?></textarea></td>
        </tr>
        <tr>
            <th><label for="article_reading_time"><?php _e('Reading Time (minutes)', 'medical-clinic'); ?></label></th>
            <td><input type="number" id="article_reading_time" name="article_reading_time" value="<?php echo esc_attr($reading_time); ?>" min="1" /></td>
        </tr>
    </table>
    <?php
}

/**
 * Save meta box data
 */
function medical_clinic_save_meta_boxes($post_id) {
    // Check if our nonce is set
    if (!isset($_POST['medical_clinic_doctor_meta_box_nonce']) &&
        !isset($_POST['medical_clinic_service_meta_box_nonce']) &&
        !isset($_POST['medical_clinic_appointment_meta_box_nonce']) &&
        !isset($_POST['medical_clinic_article_meta_box_nonce'])) {
        return;
    }

    // Verify that the nonce is valid
    if ((isset($_POST['medical_clinic_doctor_meta_box_nonce']) && !wp_verify_nonce($_POST['medical_clinic_doctor_meta_box_nonce'], 'medical_clinic_doctor_meta_box')) ||
        (isset($_POST['medical_clinic_service_meta_box_nonce']) && !wp_verify_nonce($_POST['medical_clinic_service_meta_box_nonce'], 'medical_clinic_service_meta_box')) ||
        (isset($_POST['medical_clinic_appointment_meta_box_nonce']) && !wp_verify_nonce($_POST['medical_clinic_appointment_meta_box_nonce'], 'medical_clinic_appointment_meta_box')) ||
        (isset($_POST['medical_clinic_article_meta_box_nonce']) && !wp_verify_nonce($_POST['medical_clinic_article_meta_box_nonce'], 'medical_clinic_article_meta_box'))) {
        return;
    }

    // If this is an autosave, our form has not been submitted, so we don't want to do anything
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Check the user's permissions
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Save doctor meta
    if (isset($_POST['doctor_specialization'])) {
        update_post_meta($post_id, '_doctor_specialization', sanitize_text_field($_POST['doctor_specialization']));
    }
    if (isset($_POST['doctor_qualifications'])) {
        update_post_meta($post_id, '_doctor_qualifications', sanitize_text_field($_POST['doctor_qualifications']));
    }
    if (isset($_POST['doctor_experience'])) {
        update_post_meta($post_id, '_doctor_experience', sanitize_text_field($_POST['doctor_experience']));
    }
    if (isset($_POST['doctor_available_days'])) {
        update_post_meta($post_id, '_doctor_available_days', array_map('sanitize_text_field', $_POST['doctor_available_days']));
    }
    if (isset($_POST['doctor_available_times'])) {
        update_post_meta($post_id, '_doctor_available_times', sanitize_text_field($_POST['doctor_available_times']));
    }
    if (isset($_POST['doctor_languages'])) {
        update_post_meta($post_id, '_doctor_languages', sanitize_text_field($_POST['doctor_languages']));
    }
    if (isset($_POST['doctor_phone'])) {
        update_post_meta($post_id, '_doctor_phone', sanitize_text_field($_POST['doctor_phone']));
    }
    if (isset($_POST['doctor_email'])) {
        update_post_meta($post_id, '_doctor_email', sanitize_email($_POST['doctor_email']));
    }

    // Save service meta
    if (isset($_POST['service_symptoms'])) {
        update_post_meta($post_id, '_service_symptoms', sanitize_textarea_field($_POST['service_symptoms']));
    }
    if (isset($_POST['service_procedure'])) {
        update_post_meta($post_id, '_service_procedure', sanitize_textarea_field($_POST['service_procedure']));
    }
    if (isset($_POST['service_cost'])) {
        update_post_meta($post_id, '_service_cost', sanitize_text_field($_POST['service_cost']));
    }
    if (isset($_POST['service_duration'])) {
        update_post_meta($post_id, '_service_duration', sanitize_text_field($_POST['service_duration']));
    }
    if (isset($_POST['service_related_doctors'])) {
        update_post_meta($post_id, '_service_related_doctors', array_map('intval', $_POST['service_related_doctors']));
    }

    // Save appointment meta
    if (isset($_POST['patient_name'])) {
        update_post_meta($post_id, '_patient_name', sanitize_text_field($_POST['patient_name']));
    }
    if (isset($_POST['patient_email'])) {
        update_post_meta($post_id, '_patient_email', sanitize_email($_POST['patient_email']));
    }
    if (isset($_POST['patient_phone'])) {
        update_post_meta($post_id, '_patient_phone', sanitize_text_field($_POST['patient_phone']));
    }
    if (isset($_POST['doctor_id'])) {
        update_post_meta($post_id, '_doctor_id', intval($_POST['doctor_id']));
    }
    if (isset($_POST['appointment_date'])) {
        update_post_meta($post_id, '_appointment_date', sanitize_text_field($_POST['appointment_date']));
    }
    if (isset($_POST['appointment_time'])) {
        update_post_meta($post_id, '_appointment_time', sanitize_text_field($_POST['appointment_time']));
    }
    if (isset($_POST['appointment_department'])) {
        update_post_meta($post_id, '_appointment_department', sanitize_text_field($_POST['appointment_department']));
    }
    if (isset($_POST['appointment_status'])) {
        update_post_meta($post_id, '_appointment_status', sanitize_text_field($_POST['appointment_status']));
    }
    if (isset($_POST['appointment_notes'])) {
        update_post_meta($post_id, '_appointment_notes', sanitize_textarea_field($_POST['appointment_notes']));
    }

    // Save article meta
    if (isset($_POST['article_medical_disclaimer'])) {
        update_post_meta($post_id, '_article_medical_disclaimer', sanitize_textarea_field($_POST['article_medical_disclaimer']));
    }
    if (isset($_POST['article_reading_time'])) {
        update_post_meta($post_id, '_article_reading_time', intval($_POST['article_reading_time']));
    }
}
add_action('save_post', 'medical_clinic_save_meta_boxes');