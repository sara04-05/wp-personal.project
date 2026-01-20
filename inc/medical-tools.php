<?php
/**
 * Medical Tools for Medical Clinic Theme
 *
 * @package Medical_Clinic_Theme
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Symptom checker shortcode
 */
function medical_clinic_symptom_checker_shortcode() {
    ob_start();
    ?>
    <div class="symptom-checker">
        <h2><?php _e('Symptom Checker', 'medical-clinic'); ?></h2>
        <p><?php _e('This tool is for informational purposes only and is not a substitute for professional medical advice. Please consult a healthcare provider for proper diagnosis and treatment.', 'medical-clinic'); ?></p>

        <form id="symptom-checker-form">
            <?php wp_nonce_field('symptom_checker', 'symptom_nonce'); ?>
            <div class="form-group">
                <label for="symptoms"><?php _e('Describe your symptoms:', 'medical-clinic'); ?></label>
                <textarea id="symptoms" name="symptoms" rows="4" placeholder="<?php _e('e.g., headache, fever, cough...', 'medical-clinic'); ?>" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary"><?php _e('Check Symptoms', 'medical-clinic'); ?></button>
        </form>

        <div id="symptom-results" style="display: none;">
            <h3><?php _e('Results:', 'medical-clinic'); ?></h3>
            <div id="advice"></div>
            <p class="disclaimer"><?php _e('Remember: This is not medical advice. Please see a doctor for proper evaluation.', 'medical-clinic'); ?></p>
        </div>
    </div>

    <script>
    jQuery(document).ready(function($) {
        $('#symptom-checker-form').submit(function(e) {
            e.preventDefault();

            var symptoms = $('#symptoms').val();
            var nonce = $('#symptom_nonce').val();

            $.ajax({
                url: medical_clinic_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'symptom_checker',
                    symptoms: symptoms,
                    nonce: nonce
                },
                success: function(response) {
                    if (response.success) {
                        $('#advice').html('<p>' + response.data + '</p>');
                        $('#symptom-results').show();
                    } else {
                        alert('<?php _e('Error processing request. Please try again.', 'medical-clinic'); ?>');
                    }
                },
                error: function() {
                    alert('<?php _e('Error processing request. Please try again.', 'medical-clinic'); ?>');
                }
            });
        });
    });
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('symptom_checker', 'medical_clinic_symptom_checker_shortcode');

/**
 * Online consultation page content
 */
function medical_clinic_online_consultation_content() {
    if (!is_user_logged_in()) {
        echo '<p>' . __('Please log in to start an online consultation.', 'medical-clinic') . '</p>';
        wp_login_form();
        return;
    }

    ?>
    <div class="online-consultation">
        <h1><?php _e('Online Consultation', 'medical-clinic'); ?></h1>

        <div class="consultation-interface">
            <div class="video-section">
                <h2><?php _e('Video Call', 'medical-clinic'); ?></h2>
                <div id="video-container">
                    <div class="local-video" id="local-video"></div>
                    <div class="remote-video" id="remote-video"></div>
                </div>
                <div class="video-controls">
                    <button id="start-call" class="btn"><?php _e('Start Call', 'medical-clinic'); ?></button>
                    <button id="end-call" class="btn" style="display: none;"><?php _e('End Call', 'medical-clinic'); ?></button>
                </div>
            </div>

            <div class="chat-section">
                <h2><?php _e('Chat', 'medical-clinic'); ?></h2>
                <div id="chat-messages" class="chat-messages"></div>
                <div class="chat-input">
                    <input type="text" id="chat-input" placeholder="<?php _e('Type your message...', 'medical-clinic'); ?>">
                    <button id="send-message" class="btn"><?php _e('Send', 'medical-clinic'); ?></button>
                </div>
            </div>

            <div class="file-upload-section">
                <h2><?php _e('Upload Medical Reports', 'medical-clinic'); ?></h2>
                <form id="file-upload-form" enctype="multipart/form-data">
                    <?php wp_nonce_field('file_upload', 'file_nonce'); ?>
                    <input type="file" id="medical-file" name="medical_file" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                    <button type="submit" class="btn"><?php _e('Upload', 'medical-clinic'); ?></button>
                </form>
                <div id="upload-status"></div>
            </div>
        </div>
    </div>

    <script>
    // This is a mock implementation. In a real scenario, you'd integrate with WebRTC and a chat API
    jQuery(document).ready(function($) {
        var localStream;
        var peerConnection;

        $('#start-call').click(function() {
            // Mock video call start
            $('#local-video').html('<div class="mock-video">Your Camera</div>');
            $('#remote-video').html('<div class="mock-video">Doctor\'s Camera</div>');
            $(this).hide();
            $('#end-call').show();
        });

        $('#end-call').click(function() {
            $('#local-video').empty();
            $('#remote-video').empty();
            $(this).hide();
            $('#start-call').show();
        });

        $('#send-message').click(function() {
            var message = $('#chat-input').val();
            if (message.trim() !== '') {
                $('#chat-messages').append('<div class="message sent">' + message + '</div>');
                $('#chat-input').val('');

                // Mock doctor response
                setTimeout(function() {
                    $('#chat-messages').append('<div class="message received">Thank you for your message. The doctor will respond shortly.</div>');
                }, 1000);
            }
        });

        $('#chat-input').keypress(function(e) {
            if (e.which === 13) {
                $('#send-message').click();
            }
        });

        $('#file-upload-form').submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                url: medical_clinic_ajax.ajax_url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        $('#upload-status').html('<p class="success">File uploaded successfully!</p>');
                    } else {
                        $('#upload-status').html('<p class="error">Upload failed. Please try again.</p>');
                    }
                },
                error: function() {
                    $('#upload-status').html('<p class="error">Upload failed. Please try again.</p>');
                }
            });
        });
    });
    </script>

    <style>
    .consultation-interface {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .video-section, .chat-section, .file-upload-section {
        background-color: #f9f9f9;
        padding: 20px;
        border-radius: 8px;
    }

    #video-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 20px;
    }

    .mock-video {
        background-color: #333;
        color: #fff;
        height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
    }

    .chat-messages {
        height: 300px;
        overflow-y: auto;
        border: 1px solid #ddd;
        padding: 10px;
        margin-bottom: 10px;
    }

    .message {
        margin-bottom: 10px;
        padding: 8px;
        border-radius: 4px;
    }

    .message.sent {
        background-color: #007cba;
        color: #fff;
        text-align: right;
    }

    .message.received {
        background-color: #f0f0f0;
    }

    .chat-input {
        display: flex;
    }

    .chat-input input {
        flex: 1;
        margin-right: 10px;
    }

    @media (max-width: 768px) {
        .consultation-interface {
            grid-template-columns: 1fr;
        }
    }
    </style>
    <?php
}

/**
 * Handle file upload for medical reports
 */
function medical_clinic_handle_file_upload() {
    check_ajax_referer('file_upload', 'file_nonce');

    if (!is_user_logged_in()) {
        wp_send_json_error(__('Please log in to upload files.', 'medical-clinic'));
    }

    if (empty($_FILES['medical_file'])) {
        wp_send_json_error(__('No file uploaded.', 'medical-clinic'));
    }

    $file = $_FILES['medical_file'];

    // Validate file type
    $allowed_types = array('pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx');
    $file_type = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($file_type, $allowed_types)) {
        wp_send_json_error(__('Invalid file type. Please upload PDF, image, or document files.', 'medical-clinic'));
    }

    // Validate file size (5MB max)
    if ($file['size'] > 5 * 1024 * 1024) {
        wp_send_json_error(__('File size too large. Maximum size is 5MB.', 'medical-clinic'));
    }

    // Upload file
    $upload_dir = wp_upload_dir();
    $user_id = get_current_user_id();
    $user_dir = $upload_dir['basedir'] . '/medical-reports/' . $user_id;

    if (!file_exists($user_dir)) {
        wp_mkdir_p($user_dir);
    }

    $filename = sanitize_file_name($file['name']);
    $filepath = $user_dir . '/' . $filename;

    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        // Store file info in user meta
        $existing_files = get_user_meta($user_id, 'medical_reports', true);
        if (!is_array($existing_files)) {
            $existing_files = array();
        }
        $existing_files[] = array(
            'filename' => $filename,
            'filepath' => $filepath,
            'upload_date' => current_time('mysql'),
        );
        update_user_meta($user_id, 'medical_reports', $existing_files);

        wp_send_json_success(__('File uploaded successfully!', 'medical-clinic'));
    } else {
        wp_send_json_error(__('Failed to upload file. Please try again.', 'medical-clinic'));
    }
}
add_action('wp_ajax_upload_medical_file', 'medical_clinic_handle_file_upload');

/**
 * Smart search functionality
 */
function medical_clinic_smart_search_shortcode() {
    ob_start();
    ?>
    <div class="smart-search">
        <h2><?php _e('Smart Search', 'medical-clinic'); ?></h2>
        <div class="search-container">
            <input type="text" id="smart-search-input" placeholder="<?php _e('Search for doctors, services, articles...', 'medical-clinic'); ?>">
            <button id="smart-search-btn" class="btn"><?php _e('Search', 'medical-clinic'); ?></button>
        </div>
        <div id="search-results" class="search-results"></div>
    </div>

    <script>
    jQuery(document).ready(function($) {
        var searchTimeout;

        $('#smart-search-input').on('input', function() {
            clearTimeout(searchTimeout);
            var query = $(this).val();

            if (query.length > 2) {
                searchTimeout = setTimeout(function() {
                    performSearch(query);
                }, 300);
            } else {
                $('#search-results').empty();
            }
        });

        $('#smart-search-btn').click(function() {
            var query = $('#smart-search-input').val();
            if (query.length > 0) {
                performSearch(query);
            }
        });

        function performSearch(query) {
            $.ajax({
                url: medical_clinic_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'smart_search',
                    search_term: query,
                    nonce: medical_clinic_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        displayResults(response.data);
                    }
                }
            });
        }

        function displayResults(results) {
            var html = '';
            if (results.length > 0) {
                html += '<ul>';
                results.forEach(function(result) {
                    var typeLabel = result.type.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
                    html += '<li>';
                    html += '<a href="' + result.url + '">' + result.title + '</a>';
                    html += '<span class="result-type">' + typeLabel + '</span>';
                    html += '</li>';
                });
                html += '</ul>';
            } else {
                html = '<p><?php _e('No results found.', 'medical-clinic'); ?></p>';
            }
            $('#search-results').html(html);
        }
    });
    </script>

    <style>
    .smart-search {
        max-width: 600px;
        margin: 0 auto;
    }

    .search-container {
        display: flex;
        margin-bottom: 20px;
    }

    .search-container input {
        flex: 1;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px 0 0 4px;
    }

    .search-container .btn {
        border-radius: 0 4px 4px 0;
    }

    .search-results ul {
        list-style: none;
        padding: 0;
    }

    .search-results li {
        padding: 10px;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .search-results a {
        text-decoration: none;
        color: #007cba;
    }

    .result-type {
        background-color: #f0f0f0;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 0.8em;
        color: #666;
    }
    </style>
    <?php
    return ob_get_clean();
}
add_shortcode('smart_search', 'medical_clinic_smart_search_shortcode');

/**
 * Emergency alerts system
 */
function medical_clinic_emergency_alerts() {
    $alerts = get_option('medical_clinic_emergency_alerts', array());

    if (empty($alerts)) {
        return;
    }

    echo '<div class="emergency-alerts">';
    foreach ($alerts as $alert) {
        if ($alert['active']) {
            echo '<div class="alert alert-' . esc_attr($alert['type']) . '">';
            echo '<h3>' . esc_html($alert['title']) . '</h3>';
            echo '<p>' . esc_html($alert['message']) . '</p>';
            echo '</div>';
        }
    }
    echo '</div>';
}
add_action('wp_body_open', 'medical_clinic_emergency_alerts');

/**
 * FAQ accordion
 */
function medical_clinic_faq_accordion_shortcode($atts) {
    $atts = shortcode_atts(array(
        'category' => '',
    ), $atts);

    $args = array(
        'post_type' => 'faq',
        'posts_per_page' => -1,
        'orderby' => 'menu_order',
        'order' => 'ASC',
    );

    if (!empty($atts['category'])) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'faq_category',
                'field' => 'slug',
                'terms' => $atts['category'],
            ),
        );
    }

    $faqs = get_posts($args);

    if (empty($faqs)) {
        return '<p>' . __('No FAQs found.', 'medical-clinic') . '</p>';
    }

    ob_start();
    ?>
    <div class="faq-accordion">
        <?php foreach ($faqs as $faq): ?>
            <div class="faq-item">
                <button class="faq-question">
                    <?php echo esc_html(get_the_title($faq)); ?>
                    <span class="faq-toggle">+</span>
                </button>
                <div class="faq-answer">
                    <?php echo wp_kses_post(get_the_content(null, false, $faq->ID)); ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <script>
    jQuery(document).ready(function($) {
        $('.faq-question').click(function() {
            var $item = $(this).parent();
            var $answer = $item.find('.faq-answer');
            var $toggle = $(this).find('.faq-toggle');

            if ($answer.is(':visible')) {
                $answer.slideUp();
                $toggle.text('+');
            } else {
                $('.faq-answer').slideUp();
                $('.faq-toggle').text('+');
                $answer.slideDown();
                $toggle.text('-');
            }
        });
    });
    </script>

    <style>
    .faq-accordion {
        max-width: 800px;
        margin: 0 auto;
    }

    .faq-item {
        border: 1px solid #ddd;
        margin-bottom: 10px;
        border-radius: 4px;
    }

    .faq-question {
        width: 100%;
        padding: 15px;
        background: none;
        border: none;
        text-align: left;
        cursor: pointer;
        font-size: 1.1em;
        font-weight: bold;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .faq-answer {
        display: none;
        padding: 15px;
        border-top: 1px solid #ddd;
        background-color: #f9f9f9;
    }

    .faq-toggle {
        font-size: 1.2em;
        font-weight: bold;
    }
    </style>
    <?php
    return ob_get_clean();
}
add_shortcode('faq_accordion', 'medical_clinic_faq_accordion_shortcode');

/**
 * Medical calculator (BMI calculator example)
 */
function medical_clinic_bmi_calculator_shortcode() {
    ob_start();
    ?>
    <div class="bmi-calculator">
        <h2><?php _e('BMI Calculator', 'medical-clinic'); ?></h2>
        <form id="bmi-form">
            <div class="form-group">
                <label for="height"><?php _e('Height (cm)', 'medical-clinic'); ?></label>
                <input type="number" id="height" required>
            </div>
            <div class="form-group">
                <label for="weight"><?php _e('Weight (kg)', 'medical-clinic'); ?></label>
                <input type="number" id="weight" required>
            </div>
            <button type="submit" class="btn"><?php _e('Calculate BMI', 'medical-clinic'); ?></button>
        </form>
        <div id="bmi-result" style="display: none;">
            <h3><?php _e('Your BMI:', 'medical-clinic'); ?> <span id="bmi-value"></span></h3>
            <p id="bmi-category"></p>
            <p class="disclaimer"><?php _e('BMI is a screening tool. Please consult a healthcare provider for a comprehensive assessment.', 'medical-clinic'); ?></p>
        </div>
    </div>

    <script>
    jQuery(document).ready(function($) {
        $('#bmi-form').submit(function(e) {
            e.preventDefault();

            var height = parseFloat($('#height').val()) / 100; // Convert to meters
            var weight = parseFloat($('#weight').val());

            if (height > 0 && weight > 0) {
                var bmi = (weight / (height * height)).toFixed(1);
                var category = '';

                if (bmi < 18.5) {
                    category = '<?php _e('Underweight', 'medical-clinic'); ?>';
                } else if (bmi < 25) {
                    category = '<?php _e('Normal weight', 'medical-clinic'); ?>';
                } else if (bmi < 30) {
                    category = '<?php _e('Overweight', 'medical-clinic'); ?>';
                } else {
                    category = '<?php _e('Obese', 'medical-clinic'); ?>';
                }

                $('#bmi-value').text(bmi);
                $('#bmi-category').text('<?php _e('Category:', 'medical-clinic'); ?> ' + category);
                $('#bmi-result').show();
            }
        });
    });
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('bmi_calculator', 'medical_clinic_bmi_calculator_shortcode');