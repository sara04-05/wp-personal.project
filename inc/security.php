<?php
/**
 * Security functions for Medical Clinic Theme
 *
 * @package Medical_Clinic_Theme
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add security headers
 */
function medical_clinic_security_headers() {
    if (!is_admin()) {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    }
}
add_action('send_headers', 'medical_clinic_security_headers');

/**
 * Sanitize and validate form inputs
 */
function medical_clinic_sanitize_input($input, $type = 'text') {
    switch ($type) {
        case 'email':
            return sanitize_email($input);
        case 'url':
            return esc_url_raw($input);
        case 'textarea':
            return sanitize_textarea_field($input);
        case 'html':
            return wp_kses_post($input);
        default:
            return sanitize_text_field($input);
    }
}

/**
 * Verify nonce for forms
 */
function medical_clinic_verify_nonce($nonce_action, $nonce_name = '_wpnonce') {
    if (!isset($_POST[$nonce_name]) || !wp_verify_nonce($_POST[$nonce_name], $nonce_action)) {
        wp_die(__('Security check failed. Please try again.', 'medical-clinic'));
    }
}

/**
 * Rate limiting for forms
 */
function medical_clinic_rate_limit_check($action = 'general', $limit = 5, $time_window = 3600) {
    $user_ip = $_SERVER['REMOTE_ADDR'];
    $transient_key = 'medical_clinic_rate_limit_' . $action . '_' . md5($user_ip);

    $attempts = get_transient($transient_key);

    if ($attempts === false) {
        $attempts = 0;
    }

    if ($attempts >= $limit) {
        wp_die(__('Too many attempts. Please try again later.', 'medical-clinic'));
    }

    set_transient($transient_key, $attempts + 1, $time_window);
}

/**
 * Encrypt sensitive data
 */
function medical_clinic_encrypt_data($data) {
    if (!extension_loaded('openssl')) {
        return $data; // Fallback if openssl is not available
    }

    $key = wp_salt('auth'); // Use WordPress salt
    $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
    $encrypted = openssl_encrypt($data, 'aes-256-cbc', $key, 0, $iv);

    return base64_encode($iv . $encrypted);
}

/**
 * Decrypt sensitive data
 */
function medical_clinic_decrypt_data($encrypted_data) {
    if (!extension_loaded('openssl')) {
        return $encrypted_data; // Fallback if openssl is not available
    }

    $key = wp_salt('auth');
    $data = base64_decode($encrypted_data);
    $iv_length = openssl_cipher_iv_length('aes-256-cbc');
    $iv = substr($data, 0, $iv_length);
    $encrypted = substr($data, $iv_length);

    return openssl_decrypt($encrypted, 'aes-256-cbc', $key, 0, $iv);
}

/**
 * Secure file upload
 */
function medical_clinic_secure_file_upload($file) {
    // Check file type
    $allowed_types = array(
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'pdf' => 'application/pdf',
        'doc' => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    );

    $file_type = wp_check_filetype($file['name']);

    if (!in_array($file_type['type'], $allowed_types)) {
        return new WP_Error('invalid_file_type', __('Invalid file type.', 'medical-clinic'));
    }

    // Check file size (5MB limit)
    $max_size = 5 * 1024 * 1024;
    if ($file['size'] > $max_size) {
        return new WP_Error('file_too_large', __('File size too large.', 'medical-clinic'));
    }

    // Scan for malware (basic check)
    $file_content = file_get_contents($file['tmp_name']);
    $suspicious_patterns = array(
        '<?php',
        '<script',
        'eval(',
        'base64_decode',
    );

    foreach ($suspicious_patterns as $pattern) {
        if (stripos($file_content, $pattern) !== false) {
            return new WP_Error('suspicious_file', __('File contains suspicious content.', 'medical-clinic'));
        }
    }

    return true;
}

/**
 * Log security events
 */
function medical_clinic_log_security_event($event, $details = '') {
    $log_entry = sprintf(
        "[%s] %s: %s (IP: %s, User: %s)\n",
        current_time('Y-m-d H:i:s'),
        $event,
        $details,
        $_SERVER['REMOTE_ADDR'],
        is_user_logged_in() ? wp_get_current_user()->user_login : 'Anonymous'
    );

    $log_file = WP_CONTENT_DIR . '/medical-clinic-security.log';
    file_put_contents($log_file, $log_entry, FILE_APPEND | LOCK_EX);
}

/**
 * Block common attack vectors
 */
function medical_clinic_block_attacks() {
    // Block SQL injection attempts
    $sql_patterns = array(
        'union select',
        'information_schema',
        'concat(',
        'load_file',
        'into outfile',
    );

    $query_string = strtolower($_SERVER['QUERY_STRING']);
    foreach ($sql_patterns as $pattern) {
        if (strpos($query_string, $pattern) !== false) {
            medical_clinic_log_security_event('SQL Injection Attempt', $query_string);
            wp_die(__('Access denied.', 'medical-clinic'));
        }
    }

    // Block XSS attempts
    $xss_patterns = array(
        '<script',
        'javascript:',
        'onload=',
        'onerror=',
    );

    foreach ($_GET as $key => $value) {
        $value = strtolower($value);
        foreach ($xss_patterns as $pattern) {
            if (strpos($value, $pattern) !== false) {
                medical_clinic_log_security_event('XSS Attempt', $key . '=' . $value);
                wp_die(__('Access denied.', 'medical-clinic'));
            }
        }
    }
}
add_action('init', 'medical_clinic_block_attacks');

/**
 * Secure AJAX endpoints
 */
function medical_clinic_secure_ajax() {
    if (defined('DOING_AJAX') && DOING_AJAX) {
        // Verify nonce for all AJAX requests
        if (isset($_REQUEST['nonce'])) {
            if (!wp_verify_nonce($_REQUEST['nonce'], 'medical_clinic_nonce')) {
                wp_send_json_error(__('Security check failed.', 'medical-clinic'));
            }
        } else {
            wp_send_json_error(__('Nonce missing.', 'medical-clinic'));
        }

        // Rate limit AJAX requests
        medical_clinic_rate_limit_check('ajax', 10, 60); // 10 requests per minute
    }
}
add_action('admin_init', 'medical_clinic_secure_ajax');
add_action('wp_ajax_nopriv_*', 'medical_clinic_secure_ajax');

/**
 * Privacy policy notice
 */
function medical_clinic_privacy_notice_shortcode() {
    ob_start();
    ?>
    <div class="privacy-notice">
        <h3><?php _e('Privacy Notice', 'medical-clinic'); ?></h3>
        <p><?php _e('This website collects personal health information for appointment booking and medical services. All data is encrypted and stored securely in compliance with HIPAA guidelines. We do not share your information with third parties without your consent.', 'medical-clinic'); ?></p>
        <p><?php printf(__('For more information, please read our <a href="%s">Privacy Policy</a>.', 'medical-clinic'), get_privacy_policy_url()); ?></p>
        <p><button id="accept-privacy" class="btn"><?php _e('I Accept', 'medical-clinic'); ?></button></p>
    </div>

    <script>
    jQuery(document).ready(function($) {
        $('#accept-privacy').click(function() {
            $('.privacy-notice').fadeOut();
            // Set cookie to remember acceptance
            document.cookie = "privacy_accepted=1; path=/; max-age=" + (365 * 24 * 60 * 60);
        });

        // Check if privacy was already accepted
        if (document.cookie.indexOf('privacy_accepted=1') !== -1) {
            $('.privacy-notice').hide();
        }
    });
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('privacy_notice', 'medical_clinic_privacy_notice_shortcode');

/**
 * Data retention policy
 */
function medical_clinic_cleanup_old_data() {
    // Delete old appointment data (keep for 7 years as per medical records retention)
    $seven_years_ago = date('Y-m-d', strtotime('-7 years'));

    $old_appointments = get_posts(array(
        'post_type' => 'appointment',
        'date_query' => array(
            array(
                'before' => $seven_years_ago,
            ),
        ),
        'posts_per_page' => -1,
    ));

    foreach ($old_appointments as $appointment) {
        wp_delete_post($appointment->ID, true);
    }

    // Clean up old log files (keep for 1 year)
    $log_file = WP_CONTENT_DIR . '/medical-clinic-security.log';
    if (file_exists($log_file)) {
        $log_content = file_get_contents($log_file);
        $lines = explode("\n", $log_content);
        $one_year_ago = strtotime('-1 year');
        $filtered_lines = array();

        foreach ($lines as $line) {
            if (preg_match('/\[(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\]/', $line, $matches)) {
                $log_date = strtotime($matches[1]);
                if ($log_date > $one_year_ago) {
                    $filtered_lines[] = $line;
                }
            }
        }

        file_put_contents($log_file, implode("\n", $filtered_lines));
    }
}
// Schedule daily cleanup
if (!wp_next_scheduled('medical_clinic_daily_cleanup')) {
    wp_schedule_event(time(), 'daily', 'medical_clinic_daily_cleanup');
}
add_action('medical_clinic_daily_cleanup', 'medical_clinic_cleanup_old_data');