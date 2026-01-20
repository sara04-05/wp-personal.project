<?php
/**
 * Patient Portal functionality for Medical Clinic Theme
 *
 * @package Medical_Clinic_Theme
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Patient portal page template
 */
function medical_clinic_patient_portal_content() {
    if (!is_user_logged_in()) {
        echo '<p>' . __('Please log in to access your patient portal.', 'medical-clinic') . '</p>';
        wp_login_form();
        return;
    }

    $user = wp_get_current_user();
    $user_id = $user->ID;

    // Check if user has patient role
    if (!in_array('patient', $user->roles) && !current_user_can('manage_options')) {
        echo '<p>' . __('Access denied. This area is for patients only.', 'medical-clinic') . '</p>';
        return;
    }

    ?>
    <div class="patient-portal">
        <h1><?php _e('Patient Portal', 'medical-clinic'); ?></h1>

        <div class="portal-tabs">
            <button class="tab-button active" data-tab="appointments"><?php _e('My Appointments', 'medical-clinic'); ?></button>
            <button class="tab-button" data-tab="history"><?php _e('Medical History', 'medical-clinic'); ?></button>
            <button class="tab-button" data-tab="prescriptions"><?php _e('Prescriptions', 'medical-clinic'); ?></button>
            <button class="tab-button" data-tab="results"><?php _e('Lab Results', 'medical-clinic'); ?></button>
            <button class="tab-button" data-tab="profile"><?php _e('My Profile', 'medical-clinic'); ?></button>
        </div>

        <div class="tab-content">
            <!-- Appointments Tab -->
            <div id="appointments-tab" class="tab-pane active">
                <h2><?php _e('My Appointments', 'medical-clinic'); ?></h2>
                <?php medical_clinic_display_patient_appointments($user_id); ?>
                <a href="<?php echo get_permalink(get_page_by_title('Appointment Booking')); ?>" class="btn btn-primary"><?php _e('Book New Appointment', 'medical-clinic'); ?></a>
            </div>

            <!-- Medical History Tab -->
            <div id="history-tab" class="tab-pane">
                <h2><?php _e('Medical History', 'medical-clinic'); ?></h2>
                <?php medical_clinic_display_medical_history($user_id); ?>
            </div>

            <!-- Prescriptions Tab -->
            <div id="prescriptions-tab" class="tab-pane">
                <h2><?php _e('Prescriptions', 'medical-clinic'); ?></h2>
                <?php medical_clinic_display_prescriptions($user_id); ?>
            </div>

            <!-- Lab Results Tab -->
            <div id="results-tab" class="tab-pane">
                <h2><?php _e('Lab Results', 'medical-clinic'); ?></h2>
                <?php medical_clinic_display_lab_results($user_id); ?>
            </div>

            <!-- Profile Tab -->
            <div id="profile-tab" class="tab-pane">
                <h2><?php _e('My Profile', 'medical-clinic'); ?></h2>
                <?php medical_clinic_display_patient_profile($user_id); ?>
            </div>
        </div>
    </div>

    <script>
    jQuery(document).ready(function($) {
        $('.tab-button').click(function() {
            var tab = $(this).data('tab');
            $('.tab-button').removeClass('active');
            $('.tab-pane').removeClass('active');
            $(this).addClass('active');
            $('#' + tab + '-tab').addClass('active');
        });
    });
    </script>
    <?php
}

/**
 * Display patient appointments
 */
function medical_clinic_display_patient_appointments($user_id) {
    $appointments = medical_clinic_get_patient_appointments($user_id);

    if (empty($appointments)) {
        echo '<p>' . __('You have no upcoming appointments.', 'medical-clinic') . '</p>';
        return;
    }

    echo '<div class="appointments-list">';
    foreach ($appointments as $appointment) {
        $doctor_id = get_post_meta($appointment->ID, '_doctor_id', true);
        $doctor_name = get_the_title($doctor_id);
        $date = get_post_meta($appointment->ID, '_appointment_date', true);
        $time = get_post_meta($appointment->ID, '_appointment_time', true);
        $status = get_post_meta($appointment->ID, '_appointment_status', true);

        echo '<div class="appointment-item">';
        echo '<h3>' . esc_html($doctor_name) . '</h3>';
        echo '<p><strong>' . __('Date:', 'medical-clinic') . '</strong> ' . esc_html($date) . '</p>';
        echo '<p><strong>' . __('Time:', 'medical-clinic') . '</strong> ' . esc_html($time) . '</p>';
        echo '<p><strong>' . __('Status:', 'medical-clinic') . '</strong> <span class="status-' . esc_attr($status) . '">' . esc_html(ucfirst($status)) . '</span></p>';
        echo '</div>';
    }
    echo '</div>';
}

/**
 * Display medical history
 */
function medical_clinic_display_medical_history($user_id) {
    $medical_history = get_user_meta($user_id, 'medical_history', true);

    if (empty($medical_history)) {
        echo '<p>' . __('No medical history records found.', 'medical-clinic') . '</p>';
        return;
    }

    echo '<div class="medical-history">';
    echo wp_kses_post($medical_history);
    echo '</div>';
}

/**
 * Display prescriptions
 */
function medical_clinic_display_prescriptions($user_id) {
    $prescriptions = get_user_meta($user_id, 'prescriptions', true);

    if (empty($prescriptions)) {
        echo '<p>' . __('No prescriptions found.', 'medical-clinic') . '</p>';
        return;
    }

    echo '<div class="prescriptions">';
    echo wp_kses_post($prescriptions);
    echo '</div>';
}

/**
 * Display lab results
 */
function medical_clinic_display_lab_results($user_id) {
    $lab_results = get_user_meta($user_id, 'lab_results', true);

    if (empty($lab_results)) {
        echo '<p>' . __('No lab results found.', 'medical-clinic') . '</p>';
        return;
    }

    echo '<div class="lab-results">';
    echo wp_kses_post($lab_results);
    echo '</div>';
}

/**
 * Display patient profile
 */
function medical_clinic_display_patient_profile($user_id) {
    $user = get_userdata($user_id);

    ?>
    <form method="post" action="">
        <?php wp_nonce_field('update_patient_profile', 'patient_profile_nonce'); ?>
        <input type="hidden" name="action" value="update_patient_profile">

        <div class="form-group">
            <label for="first_name"><?php _e('First Name', 'medical-clinic'); ?></label>
            <input type="text" id="first_name" name="first_name" value="<?php echo esc_attr($user->first_name); ?>">
        </div>

        <div class="form-group">
            <label for="last_name"><?php _e('Last Name', 'medical-clinic'); ?></label>
            <input type="text" id="last_name" name="last_name" value="<?php echo esc_attr($user->last_name); ?>">
        </div>

        <div class="form-group">
            <label for="email"><?php _e('Email', 'medical-clinic'); ?></label>
            <input type="email" id="email" name="email" value="<?php echo esc_attr($user->user_email); ?>">
        </div>

        <div class="form-group">
            <label for="phone"><?php _e('Phone Number', 'medical-clinic'); ?></label>
            <input type="tel" id="phone" name="phone" value="<?php echo esc_attr(get_user_meta($user_id, 'phone', true)); ?>">
        </div>

        <div class="form-group">
            <label for="emergency_contact"><?php _e('Emergency Contact', 'medical-clinic'); ?></label>
            <input type="text" id="emergency_contact" name="emergency_contact" value="<?php echo esc_attr(get_user_meta($user_id, 'emergency_contact', true)); ?>">
        </div>

        <div class="form-group">
            <label for="medical_history"><?php _e('Medical History', 'medical-clinic'); ?></label>
            <textarea id="medical_history" name="medical_history" rows="5"><?php echo esc_textarea(get_user_meta($user_id, 'medical_history', true)); ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary"><?php _e('Update Profile', 'medical-clinic'); ?></button>
    </form>
    <?php
}

/**
 * Handle patient profile update
 */
function medical_clinic_handle_profile_update() {
    if (!isset($_POST['patient_profile_nonce']) || !wp_verify_nonce($_POST['patient_profile_nonce'], 'update_patient_profile')) {
        return;
    }

    if (!is_user_logged_in()) {
        return;
    }

    $user_id = get_current_user_id();

    // Update user data
    wp_update_user(array(
        'ID' => $user_id,
        'first_name' => sanitize_text_field($_POST['first_name']),
        'last_name' => sanitize_text_field($_POST['last_name']),
        'user_email' => sanitize_email($_POST['email']),
    ));

    // Update user meta
    update_user_meta($user_id, 'phone', sanitize_text_field($_POST['phone']));
    update_user_meta($user_id, 'emergency_contact', sanitize_text_field($_POST['emergency_contact']));
    update_user_meta($user_id, 'medical_history', sanitize_textarea_field($_POST['medical_history']));

    wp_redirect(add_query_arg('profile_updated', '1', wp_get_referer()));
    exit;
}
add_action('admin_post_update_patient_profile', 'medical_clinic_handle_profile_update');

/**
 * Doctor dashboard
 */
function medical_clinic_doctor_dashboard_content() {
    if (!current_user_can('doctor') && !current_user_can('manage_options')) {
        echo '<p>' . __('Access denied. This area is for doctors only.', 'medical-clinic') . '</p>';
        return;
    }

    $user_id = get_current_user_id();

    // In a real implementation, you'd need to link users to doctor posts
    // For now, we'll assume doctors can see all appointments
    $appointments = get_posts(array(
        'post_type' => 'appointment',
        'posts_per_page' => -1,
        'orderby' => 'meta_value',
        'meta_key' => '_appointment_date',
        'order' => 'ASC',
    ));

    ?>
    <div class="doctor-dashboard">
        <h1><?php _e('Doctor Dashboard', 'medical-clinic'); ?></h1>

        <div class="dashboard-stats">
            <div class="stat">
                <h3><?php echo count($appointments); ?></h3>
                <p><?php _e('Total Appointments', 'medical-clinic'); ?></p>
            </div>
            <div class="stat">
                <h3><?php echo count(array_filter($appointments, function($apt) { return get_post_meta($apt->ID, '_appointment_status', true) === 'pending'; })); ?></h3>
                <p><?php _e('Pending Appointments', 'medical-clinic'); ?></p>
            </div>
            <div class="stat">
                <h3><?php echo count(array_filter($appointments, function($apt) { return get_post_meta($apt->ID, '_appointment_status', true) === 'confirmed'; })); ?></h3>
                <p><?php _e('Confirmed Appointments', 'medical-clinic'); ?></p>
            </div>
        </div>

        <h2><?php _e('Recent Appointments', 'medical-clinic'); ?></h2>
        <div class="appointments-table">
            <table>
                <thead>
                    <tr>
                        <th><?php _e('Patient', 'medical-clinic'); ?></th>
                        <th><?php _e('Date & Time', 'medical-clinic'); ?></th>
                        <th><?php _e('Status', 'medical-clinic'); ?></th>
                        <th><?php _e('Actions', 'medical-clinic'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_slice($appointments, 0, 10) as $appointment): ?>
                        <tr>
                            <td><?php echo esc_html(get_post_meta($appointment->ID, '_patient_name', true)); ?></td>
                            <td><?php echo esc_html(get_post_meta($appointment->ID, '_appointment_date', true) . ' ' . get_post_meta($appointment->ID, '_appointment_time', true)); ?></td>
                            <td><?php echo esc_html(ucfirst(get_post_meta($appointment->ID, '_appointment_status', true))); ?></td>
                            <td>
                                <a href="<?php echo get_edit_post_link($appointment->ID); ?>" class="btn btn-small"><?php _e('View', 'medical-clinic'); ?></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php
}

/**
 * Patient registration form
 */
function medical_clinic_patient_registration_form() {
    if (is_user_logged_in()) {
        echo '<p>' . __('You are already logged in.', 'medical-clinic') . '</p>';
        return;
    }

    ?>
    <div class="patient-registration">
        <h2><?php _e('Patient Registration', 'medical-clinic'); ?></h2>

        <?php if (isset($_GET['registration_success'])): ?>
            <div class="registration-success">
                <?php _e('Registration successful! Please check your email to activate your account.', 'medical-clinic'); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <?php wp_nonce_field('patient_registration', 'registration_nonce'); ?>
            <input type="hidden" name="action" value="patient_registration">

            <div class="form-group">
                <label for="reg_username"><?php _e('Username *', 'medical-clinic'); ?></label>
                <input type="text" id="reg_username" name="username" required>
            </div>

            <div class="form-group">
                <label for="reg_email"><?php _e('Email *', 'medical-clinic'); ?></label>
                <input type="email" id="reg_email" name="email" required>
            </div>

            <div class="form-group">
                <label for="reg_password"><?php _e('Password *', 'medical-clinic'); ?></label>
                <input type="password" id="reg_password" name="password" required>
            </div>

            <div class="form-group">
                <label for="reg_first_name"><?php _e('First Name', 'medical-clinic'); ?></label>
                <input type="text" id="reg_first_name" name="first_name">
            </div>

            <div class="form-group">
                <label for="reg_last_name"><?php _e('Last Name', 'medical-clinic'); ?></label>
                <input type="text" id="reg_last_name" name="last_name">
            </div>

            <div class="form-group">
                <label for="reg_phone"><?php _e('Phone Number', 'medical-clinic'); ?></label>
                <input type="tel" id="reg_phone" name="phone">
            </div>

            <button type="submit" class="btn btn-primary"><?php _e('Register', 'medical-clinic'); ?></button>
        </form>
    </div>
    <?php
}

/**
 * Handle patient registration
 */
function medical_clinic_handle_patient_registration() {
    if (!isset($_POST['registration_nonce']) || !wp_verify_nonce($_POST['registration_nonce'], 'patient_registration')) {
        return;
    }

    $username = sanitize_user($_POST['username']);
    $email = sanitize_email($_POST['email']);
    $password = $_POST['password'];
    $first_name = sanitize_text_field($_POST['first_name']);
    $last_name = sanitize_text_field($_POST['last_name']);
    $phone = sanitize_text_field($_POST['phone']);

    // Validate input
    if (empty($username) || empty($email) || empty($password)) {
        wp_die(__('Please fill in all required fields.', 'medical-clinic'));
    }

    // Check if username exists
    if (username_exists($username)) {
        wp_die(__('Username already exists.', 'medical-clinic'));
    }

    // Check if email exists
    if (email_exists($email)) {
        wp_die(__('Email already exists.', 'medical-clinic'));
    }

    // Create user
    $user_id = wp_create_user($username, $password, $email);

    if (is_wp_error($user_id)) {
        wp_die(__('Error creating account. Please try again.', 'medical-clinic'));
    }

    // Set user role
    wp_update_user(array('ID' => $user_id, 'role' => 'patient'));

    // Update user meta
    update_user_meta($user_id, 'first_name', $first_name);
    update_user_meta($user_id, 'last_name', $last_name);
    update_user_meta($user_id, 'phone', $phone);

    // Send activation email (simplified)
    wp_new_user_notification($user_id, null, 'user');

    wp_redirect(add_query_arg('registration_success', '1', wp_get_referer()));
    exit;
}
add_action('admin_post_nopriv_patient_registration', 'medical_clinic_handle_patient_registration');
add_action('admin_post_patient_registration', 'medical_clinic_handle_patient_registration');

/**
 * Patient login form
 */
function medical_clinic_patient_login_form() {
    if (is_user_logged_in()) {
        echo '<p>' . __('You are already logged in.', 'medical-clinic') . '</p>';
        return;
    }

    ?>
    <div class="patient-login">
        <h2><?php _e('Patient Login', 'medical-clinic'); ?></h2>

        <?php if (isset($_GET['login_success'])): ?>
            <div class="login-success">
                <?php _e('Login successful!', 'medical-clinic'); ?>
            </div>
        <?php endif; ?>

        <?php wp_login_form(array(
            'redirect' => add_query_arg('login_success', '1', wp_get_referer()),
            'form_id' => 'patient-login-form',
            'label_username' => __('Username or Email', 'medical-clinic'),
            'label_password' => __('Password', 'medical-clinic'),
            'label_remember' => __('Remember Me', 'medical-clinic'),
            'label_log_in' => __('Log In', 'medical-clinic'),
        )); ?>

        <p><a href="<?php echo wp_lostpassword_url(); ?>"><?php _e('Forgot Password?', 'medical-clinic'); ?></a></p>
        <p><?php _e('Don\'t have an account?', 'medical-clinic'); ?> <a href="<?php echo get_permalink(get_page_by_title('Patient Registration')); ?>"><?php _e('Register here', 'medical-clinic'); ?></a></p>
    </div>
    <?php
}

/**
 * Restrict patient access
 */
function medical_clinic_restrict_patient_access() {
    if (is_user_logged_in() && current_user_can('patient')) {
        // Allow access to patient portal and related pages
        $allowed_pages = array('patient-portal', 'appointment-booking', 'patient-profile');
        $current_page = get_query_var('pagename');

        if (!in_array($current_page, $allowed_pages) && !is_front_page() && !is_home()) {
            wp_redirect(home_url('/patient-portal/'));
            exit;
        }
    }
}
add_action('template_redirect', 'medical_clinic_restrict_patient_access');