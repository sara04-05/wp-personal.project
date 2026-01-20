<?php
/**
 * Admin functions for Medical Clinic Theme
 *
 * @package Medical_Clinic_Theme
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add admin menu pages
 */
function medical_clinic_admin_menu() {
    add_menu_page(
        __('Medical Clinic', 'medical-clinic'),
        __('Medical Clinic', 'medical-clinic'),
        'manage_options',
        'medical-clinic-admin',
        'medical_clinic_admin_page',
        'dashicons-heart',
        30
    );

    add_submenu_page(
        'medical-clinic-admin',
        __('Settings', 'medical-clinic'),
        __('Settings', 'medical-clinic'),
        'manage_options',
        'medical-clinic-settings',
        'medical_clinic_settings_page'
    );

    add_submenu_page(
        'medical-clinic-admin',
        __('Emergency Alerts', 'medical-clinic'),
        __('Emergency Alerts', 'medical-clinic'),
        'manage_options',
        'medical-clinic-alerts',
        'medical_clinic_alerts_page'
    );

    add_submenu_page(
        'medical-clinic-admin',
        __('Reports', 'medical-clinic'),
        __('Reports', 'medical-clinic'),
        'manage_options',
        'medical-clinic-reports',
        'medical_clinic_reports_page'
    );
}
add_action('admin_menu', 'medical_clinic_admin_menu');

/**
 * Main admin page
 */
function medical_clinic_admin_page() {
    ?>
    <div class="wrap">
        <h1><?php _e('Medical Clinic Dashboard', 'medical-clinic'); ?></h1>

        <div class="dashboard-widgets">
            <div class="dashboard-widget">
                <h2><?php _e('Quick Stats', 'medical-clinic'); ?></h2>
                <?php
                $total_appointments = wp_count_posts('appointment')->publish;
                $pending_appointments = count(get_posts(array(
                    'post_type' => 'appointment',
                    'meta_query' => array(
                        array('key' => '_appointment_status', 'value' => 'pending')
                    ),
                    'posts_per_page' => -1
                )));
                $total_doctors = wp_count_posts('doctor')->publish;
                $total_services = wp_count_posts('medical_service')->publish;
                ?>
                <ul>
                    <li><?php printf(__('%d Total Appointments', 'medical-clinic'), $total_appointments); ?></li>
                    <li><?php printf(__('%d Pending Appointments', 'medical-clinic'), $pending_appointments); ?></li>
                    <li><?php printf(__('%d Doctors', 'medical-clinic'), $total_doctors); ?></li>
                    <li><?php printf(__('%d Services', 'medical-clinic'), $total_services); ?></li>
                </ul>
            </div>

            <div class="dashboard-widget">
                <h2><?php _e('Recent Appointments', 'medical-clinic'); ?></h2>
                <?php
                $recent_appointments = get_posts(array(
                    'post_type' => 'appointment',
                    'posts_per_page' => 5,
                    'orderby' => 'date',
                    'order' => 'DESC'
                ));

                if ($recent_appointments) {
                    echo '<ul>';
                    foreach ($recent_appointments as $appointment) {
                        $patient_name = get_post_meta($appointment->ID, '_patient_name', true);
                        $status = get_post_meta($appointment->ID, '_appointment_status', true);
                        echo '<li>';
                        echo '<strong>' . esc_html($patient_name) . '</strong> - ';
                        echo '<span class="status-' . esc_attr($status) . '">' . esc_html(ucfirst($status)) . '</span>';
                        echo ' <a href="' . get_edit_post_link($appointment->ID) . '">' . __('View', 'medical-clinic') . '</a>';
                        echo '</li>';
                    }
                    echo '</ul>';
                } else {
                    echo '<p>' . __('No recent appointments.', 'medical-clinic') . '</p>';
                }
                ?>
            </div>
        </div>
    </div>

    <style>
    .dashboard-widgets {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }

    .dashboard-widget {
        background: #fff;
        border: 1px solid #ddd;
        padding: 20px;
        border-radius: 4px;
    }

    .dashboard-widget h2 {
        margin-top: 0;
    }

    .status-pending { color: #ffa500; }
    .status-confirmed { color: #007cba; }
    .status-completed { color: #28a745; }
    .status-cancelled { color: #dc3545; }
    </style>
    <?php
}

/**
 * Settings page
 */
function medical_clinic_settings_page() {
    if (isset($_POST['submit'])) {
        check_admin_referer('medical_clinic_settings');

        update_option('medical_clinic_clinic_name', sanitize_text_field($_POST['clinic_name']));
        update_option('medical_clinic_clinic_address', sanitize_textarea_field($_POST['clinic_address']));
        update_option('medical_clinic_clinic_phone', sanitize_text_field($_POST['clinic_phone']));
        update_option('medical_clinic_clinic_email', sanitize_email($_POST['clinic_email']));
        update_option('medical_clinic_emergency_phone', sanitize_text_field($_POST['emergency_phone']));
        update_option('medical_clinic_working_hours', sanitize_text_field($_POST['working_hours']));

        echo '<div class="notice notice-success"><p>' . __('Settings saved successfully.', 'medical-clinic') . '</p></div>';
    }

    $clinic_name = get_option('medical_clinic_clinic_name', get_bloginfo('name'));
    $clinic_address = get_option('medical_clinic_clinic_address');
    $clinic_phone = get_option('medical_clinic_clinic_phone');
    $clinic_email = get_option('medical_clinic_clinic_email', get_bloginfo('admin_email'));
    $emergency_phone = get_option('medical_clinic_emergency_phone');
    $working_hours = get_option('medical_clinic_working_hours', 'Mon-Fri: 9AM-5PM, Sat: 9AM-1PM');

    ?>
    <div class="wrap">
        <h1><?php _e('Medical Clinic Settings', 'medical-clinic'); ?></h1>

        <form method="post">
            <?php wp_nonce_field('medical_clinic_settings'); ?>

            <table class="form-table">
                <tr>
                    <th><label for="clinic_name"><?php _e('Clinic Name', 'medical-clinic'); ?></label></th>
                    <td><input type="text" id="clinic_name" name="clinic_name" value="<?php echo esc_attr($clinic_name); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th><label for="clinic_address"><?php _e('Clinic Address', 'medical-clinic'); ?></label></th>
                    <td><textarea id="clinic_address" name="clinic_address" rows="3" class="regular-text"><?php echo esc_textarea($clinic_address); ?></textarea></td>
                </tr>
                <tr>
                    <th><label for="clinic_phone"><?php _e('Clinic Phone', 'medical-clinic'); ?></label></th>
                    <td><input type="tel" id="clinic_phone" name="clinic_phone" value="<?php echo esc_attr($clinic_phone); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th><label for="clinic_email"><?php _e('Clinic Email', 'medical-clinic'); ?></label></th>
                    <td><input type="email" id="clinic_email" name="clinic_email" value="<?php echo esc_attr($clinic_email); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th><label for="emergency_phone"><?php _e('Emergency Phone', 'medical-clinic'); ?></label></th>
                    <td><input type="tel" id="emergency_phone" name="emergency_phone" value="<?php echo esc_attr($emergency_phone); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th><label for="working_hours"><?php _e('Working Hours', 'medical-clinic'); ?></label></th>
                    <td><input type="text" id="working_hours" name="working_hours" value="<?php echo esc_attr($working_hours); ?>" class="regular-text"></td>
                </tr>
            </table>

            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

/**
 * Emergency alerts page
 */
function medical_clinic_alerts_page() {
    if (isset($_POST['add_alert'])) {
        check_admin_referer('medical_clinic_add_alert');

        $alerts = get_option('medical_clinic_emergency_alerts', array());
        $alerts[] = array(
            'title' => sanitize_text_field($_POST['alert_title']),
            'message' => sanitize_textarea_field($_POST['alert_message']),
            'type' => sanitize_text_field($_POST['alert_type']),
            'active' => isset($_POST['alert_active']),
        );
        update_option('medical_clinic_emergency_alerts', $alerts);

        echo '<div class="notice notice-success"><p>' . __('Alert added successfully.', 'medical-clinic') . '</p></div>';
    }

    if (isset($_GET['delete_alert'])) {
        $alerts = get_option('medical_clinic_emergency_alerts', array());
        $index = intval($_GET['delete_alert']);
        if (isset($alerts[$index])) {
            unset($alerts[$index]);
            $alerts = array_values($alerts);
            update_option('medical_clinic_emergency_alerts', $alerts);
        }
        wp_redirect(remove_query_arg('delete_alert'));
        exit;
    }

    $alerts = get_option('medical_clinic_emergency_alerts', array());

    ?>
    <div class="wrap">
        <h1><?php _e('Emergency Alerts', 'medical-clinic'); ?></h1>

        <h2><?php _e('Add New Alert', 'medical-clinic'); ?></h2>
        <form method="post">
            <?php wp_nonce_field('medical_clinic_add_alert'); ?>
            <table class="form-table">
                <tr>
                    <th><label for="alert_title"><?php _e('Alert Title', 'medical-clinic'); ?></label></th>
                    <td><input type="text" id="alert_title" name="alert_title" class="regular-text" required></td>
                </tr>
                <tr>
                    <th><label for="alert_message"><?php _e('Alert Message', 'medical-clinic'); ?></label></th>
                    <td><textarea id="alert_message" name="alert_message" rows="3" class="regular-text" required></textarea></td>
                </tr>
                <tr>
                    <th><label for="alert_type"><?php _e('Alert Type', 'medical-clinic'); ?></label></th>
                    <td>
                        <select id="alert_type" name="alert_type">
                            <option value="info"><?php _e('Info', 'medical-clinic'); ?></option>
                            <option value="warning"><?php _e('Warning', 'medical-clinic'); ?></option>
                            <option value="danger"><?php _e('Danger', 'medical-clinic'); ?></option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th><label for="alert_active"><?php _e('Active', 'medical-clinic'); ?></label></th>
                    <td><input type="checkbox" id="alert_active" name="alert_active" checked></td>
                </tr>
            </table>
            <p><input type="submit" name="add_alert" class="button button-primary" value="<?php _e('Add Alert', 'medical-clinic'); ?>"></p>
        </form>

        <h2><?php _e('Current Alerts', 'medical-clinic'); ?></h2>
        <?php if (empty($alerts)): ?>
            <p><?php _e('No alerts configured.', 'medical-clinic'); ?></p>
        <?php else: ?>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php _e('Title', 'medical-clinic'); ?></th>
                        <th><?php _e('Message', 'medical-clinic'); ?></th>
                        <th><?php _e('Type', 'medical-clinic'); ?></th>
                        <th><?php _e('Status', 'medical-clinic'); ?></th>
                        <th><?php _e('Actions', 'medical-clinic'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alerts as $index => $alert): ?>
                        <tr>
                            <td><?php echo esc_html($alert['title']); ?></td>
                            <td><?php echo esc_html(wp_trim_words($alert['message'], 10)); ?></td>
                            <td><?php echo esc_html(ucfirst($alert['type'])); ?></td>
                            <td><?php echo $alert['active'] ? __('Active', 'medical-clinic') : __('Inactive', 'medical-clinic'); ?></td>
                            <td>
                                <a href="<?php echo wp_nonce_url(add_query_arg('delete_alert', $index), 'delete_alert'); ?>" class="button button-small button-link-delete"><?php _e('Delete', 'medical-clinic'); ?></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * Reports page
 */
function medical_clinic_reports_page() {
    ?>
    <div class="wrap">
        <h1><?php _e('Medical Clinic Reports', 'medical-clinic'); ?></h1>

        <div class="reports-grid">
            <div class="report-card">
                <h3><?php _e('Appointment Statistics', 'medical-clinic'); ?></h3>
                <canvas id="appointment-chart"></canvas>
            </div>

            <div class="report-card">
                <h3><?php _e('Popular Services', 'medical-clinic'); ?></h3>
                <canvas id="services-chart"></canvas>
            </div>

            <div class="report-card">
                <h3><?php _e('Doctor Performance', 'medical-clinic'); ?></h3>
                <canvas id="doctor-chart"></canvas>
            </div>

            <div class="report-card">
                <h3><?php _e('Patient Demographics', 'medical-clinic'); ?></h3>
                <canvas id="patient-chart"></canvas>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    // This would be populated with real data from the database
    var appointmentCtx = document.getElementById('appointment-chart').getContext('2d');
    var appointmentChart = new Chart(appointmentCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Appointments',
                data: [12, 19, 3, 5, 2, 3],
                borderColor: 'rgb(75, 192, 192)',
                tension: 0.1
            }]
        }
    });

    var servicesCtx = document.getElementById('services-chart').getContext('2d');
    var servicesChart = new Chart(servicesCtx, {
        type: 'bar',
        data: {
            labels: ['Cardiology', 'Dermatology', 'Orthopedics', 'Pediatrics', 'General'],
            datasets: [{
                label: 'Services',
                data: [65, 59, 80, 81, 56],
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        }
    });

    var doctorCtx = document.getElementById('doctor-chart').getContext('2d');
    var doctorChart = new Chart(doctorCtx, {
        type: 'doughnut',
        data: {
            labels: ['Dr. Smith', 'Dr. Johnson', 'Dr. Williams', 'Dr. Brown'],
            datasets: [{
                data: [300, 50, 100, 80],
                backgroundColor: [
                    'rgb(255, 99, 132)',
                    'rgb(54, 162, 235)',
                    'rgb(255, 205, 86)',
                    'rgb(75, 192, 192)'
                ]
            }]
        }
    });

    var patientCtx = document.getElementById('patient-chart').getContext('2d');
    var patientChart = new Chart(patientCtx, {
        type: 'pie',
        data: {
            labels: ['18-30', '31-50', '51-70', '70+'],
            datasets: [{
                data: [120, 200, 150, 80],
                backgroundColor: [
                    'rgb(255, 99, 132)',
                    'rgb(54, 162, 235)',
                    'rgb(255, 205, 86)',
                    'rgb(75, 192, 192)'
                ]
            }]
        }
    });
    </script>

    <style>
    .reports-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }

    .report-card {
        background: #fff;
        border: 1px solid #ddd;
        padding: 20px;
        border-radius: 4px;
    }

    .report-card h3 {
        margin-top: 0;
    }

    .report-card canvas {
        max-height: 300px;
    }
    </style>
    <?php
}

/**
 * Add admin notices
 */
function medical_clinic_admin_notices() {
    if (isset($_GET['page']) && $_GET['page'] === 'medical-clinic-admin') {
        $pending_appointments = count(get_posts(array(
            'post_type' => 'appointment',
            'meta_query' => array(
                array('key' => '_appointment_status', 'value' => 'pending')
            ),
            'posts_per_page' => -1
        )));

        if ($pending_appointments > 0) {
            echo '<div class="notice notice-warning is-dismissible">';
            echo '<p>' . sprintf(_n('You have %d pending appointment.', 'You have %d pending appointments.', $pending_appointments, 'medical-clinic'), $pending_appointments) . '</p>';
            echo '</div>';
        }
    }
}
add_action('admin_notices', 'medical_clinic_admin_notices');

/**
 * Customize admin bar
 */
function medical_clinic_admin_bar($wp_admin_bar) {
    if (current_user_can('manage_options')) {
        $wp_admin_bar->add_node(array(
            'id' => 'medical-clinic',
            'title' => __('Medical Clinic', 'medical-clinic'),
            'href' => admin_url('admin.php?page=medical-clinic-admin'),
        ));
    }
}
add_action('admin_bar_menu', 'medical_clinic_admin_bar', 999);

/**
 * Add dashboard widget
 */
function medical_clinic_dashboard_widget() {
    wp_add_dashboard_widget(
        'medical_clinic_dashboard_widget',
        __('Medical Clinic Overview', 'medical-clinic'),
        'medical_clinic_dashboard_widget_content'
    );
}
add_action('wp_dashboard_setup', 'medical_clinic_dashboard_widget');

function medical_clinic_dashboard_widget_content() {
    $total_appointments = wp_count_posts('appointment')->publish;
    $pending_appointments = count(get_posts(array(
        'post_type' => 'appointment',
        'meta_query' => array(
            array('key' => '_appointment_status', 'value' => 'pending')
        ),
        'posts_per_page' => -1
    )));

    echo '<ul>';
    echo '<li><strong>' . __('Total Appointments:', 'medical-clinic') . '</strong> ' . $total_appointments . '</li>';
    echo '<li><strong>' . __('Pending Appointments:', 'medical-clinic') . '</strong> ' . $pending_appointments . '</li>';
    echo '<li><a href="' . admin_url('admin.php?page=medical-clinic-admin') . '">' . __('View Full Dashboard', 'medical-clinic') . '</a></li>';
    echo '</ul>';
}