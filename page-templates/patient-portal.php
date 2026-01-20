<?php
/**
 * Template Name: Patient Portal
 * Description: Patient portal page template with dashboard, appointments, and medical records
 */

get_header();

// Check if user is logged in and has patient role
if (!is_user_logged_in()) {
    // Show login/register form
    get_template_part('template-parts/patient', 'login');
} elseif (!current_user_can('patient') && !current_user_can('administrator')) {
    // Show access denied message
    echo '<div class="container"><div class="alert alert-danger"><h3>Access Denied</h3><p>You do not have permission to access the patient portal.</p></div></div>';
} else {
    // Show patient dashboard
    get_template_part('template-parts/patient', 'dashboard');
}

get_footer();