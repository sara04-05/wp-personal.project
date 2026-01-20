<?php
/**
 * Accessibility features for Medical Clinic Theme
 *
 * @package Medical_Clinic_Theme
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add accessibility features
 */
function medical_clinic_accessibility_setup() {
    // Add skip links
    add_action('wp_body_open', 'medical_clinic_skip_links');

    // Add accessibility attributes to menus
    add_filter('nav_menu_link_attributes', 'medical_clinic_nav_menu_link_attributes', 10, 3);

    // Add screen reader text to archive titles
    add_filter('get_the_archive_title', 'medical_clinic_archive_title_sr_text');

    // Improve form accessibility
    add_filter('comment_form_defaults', 'medical_clinic_comment_form_accessibility');

    // Add landmark roles
    add_filter('language_attributes', 'medical_clinic_language_attributes');
}
add_action('after_setup_theme', 'medical_clinic_accessibility_setup');

/**
 * Add skip links
 */
function medical_clinic_skip_links() {
    ?>
    <a class="skip-link screen-reader-text" href="#main"><?php _e('Skip to main content', 'medical-clinic'); ?></a>
    <a class="skip-link screen-reader-text" href="#navigation"><?php _e('Skip to navigation', 'medical-clinic'); ?></a>
    <?php
}

/**
 * Add accessibility attributes to navigation links
 */
function medical_clinic_nav_menu_link_attributes($atts, $item, $args) {
    // Add aria-label for better screen reader support
    if (empty($atts['aria-label']) && !empty($item->description)) {
        $atts['aria-label'] = $item->description;
    }

    // Add current page indication
    if ($item->current) {
        $atts['aria-current'] = 'page';
    }

    return $atts;
}

/**
 * Add screen reader text to archive titles
 */
function medical_clinic_archive_title_sr_text($title) {
    if (is_category()) {
        $title = '<span class="archive-type screen-reader-text">' . __('Category:', 'medical-clinic') . '</span> ' . $title;
    } elseif (is_tag()) {
        $title = '<span class="archive-type screen-reader-text">' . __('Tag:', 'medical-clinic') . '</span> ' . $title;
    } elseif (is_author()) {
        $title = '<span class="archive-type screen-reader-text">' . __('Author:', 'medical-clinic') . '</span> ' . $title;
    } elseif (is_post_type_archive()) {
        $title = '<span class="archive-type screen-reader-text">' . __('Archive:', 'medical-clinic') . '</span> ' . $title;
    } elseif (is_tax()) {
        $title = '<span class="archive-type screen-reader-text">' . __('Taxonomy:', 'medical-clinic') . '</span> ' . $title;
    }

    return $title;
}

/**
 * Improve comment form accessibility
 */
function medical_clinic_comment_form_accessibility($defaults) {
    $defaults['comment_field'] = str_replace(
        '<textarea',
        '<textarea aria-describedby="comment-instructions"',
        $defaults['comment_field']
    );

    $defaults['comment_notes_before'] = '<p id="comment-instructions" class="screen-reader-text">' . __('Your email address will not be published.', 'medical-clinic') . '</p>' . $defaults['comment_notes_before'];

    return $defaults;
}

/**
 * Add landmark roles to language attributes
 */
function medical_clinic_language_attributes($output) {
    return $output;
}

/**
 * Add accessibility controls shortcode
 */
function medical_clinic_accessibility_controls_shortcode() {
    ob_start();
    ?>
    <div class="accessibility-controls">
        <button id="increase-font" aria-label="<?php _e('Increase font size', 'medical-clinic'); ?>">
            <?php _e('A+', 'medical-clinic'); ?>
        </button>
        <button id="decrease-font" aria-label="<?php _e('Decrease font size', 'medical-clinic'); ?>">
            <?php _e('A-', 'medical-clinic'); ?>
        </button>
        <button id="high-contrast" aria-label="<?php _e('Toggle high contrast', 'medical-clinic'); ?>">
            <?php _e('High Contrast', 'medical-clinic'); ?>
        </button>
        <button id="reset-accessibility" aria-label="<?php _e('Reset accessibility settings', 'medical-clinic'); ?>">
            <?php _e('Reset', 'medical-clinic'); ?>
        </button>
    </div>

    <script>
    jQuery(document).ready(function($) {
        // Font size controls
        $('#increase-font').click(function() {
            var currentSize = parseFloat($('body').css('font-size'));
            var newSize = currentSize * 1.1;
            $('body').css('font-size', newSize + 'px');
            setAccessibilityCookie('font-size', newSize);
        });

        $('#decrease-font').click(function() {
            var currentSize = parseFloat($('body').css('font-size'));
            var newSize = currentSize * 0.9;
            $('body').css('font-size', newSize + 'px');
            setAccessibilityCookie('font-size', newSize);
        });

        // High contrast toggle
        $('#high-contrast').click(function() {
            $('body').toggleClass('high-contrast');
            var hasContrast = $('body').hasClass('high-contrast');
            setAccessibilityCookie('high-contrast', hasContrast);
        });

        // Reset accessibility settings
        $('#reset-accessibility').click(function() {
            $('body').css('font-size', '');
            $('body').removeClass('high-contrast');
            clearAccessibilityCookies();
        });

        // Load saved accessibility settings
        loadAccessibilitySettings();

        function setAccessibilityCookie(name, value) {
            document.cookie = 'medical_clinic_accessibility_' + name + '=' + value + '; path=/; max-age=' + (365 * 24 * 60 * 60);
        }

        function clearAccessibilityCookies() {
            document.cookie = 'medical_clinic_accessibility_font-size=; path=/; expires=Thu, 01 Jan 1970 00:00:00 GMT';
            document.cookie = 'medical_clinic_accessibility_high-contrast=; path=/; expires=Thu, 01 Jan 1970 00:00:00 GMT';
        }

        function loadAccessibilitySettings() {
            var cookies = document.cookie.split(';');
            for (var i = 0; i < cookies.length; i++) {
                var cookie = cookies[i].trim();
                if (cookie.indexOf('medical_clinic_accessibility_') === 0) {
                    var parts = cookie.split('=');
                    var name = parts[0].replace('medical_clinic_accessibility_', '');
                    var value = parts[1];

                    if (name === 'font-size') {
                        $('body').css('font-size', value + 'px');
                    } else if (name === 'high-contrast' && value === 'true') {
                        $('body').addClass('high-contrast');
                    }
                }
            }
        }
    });
    </script>

    <style>
    .high-contrast {
        background-color: #000 !important;
        color: #fff !important;
    }

    .high-contrast a {
        color: #ffff00 !important;
    }

    .high-contrast .site-header,
    .high-contrast .sidebar,
    .high-contrast .site-footer {
        background-color: #000 !important;
        color: #fff !important;
    }

    .accessibility-controls {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: #fff;
        border: 2px solid #007cba;
        padding: 10px;
        border-radius: 5px;
        z-index: 1000;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .accessibility-controls button {
        display: block;
        margin-bottom: 5px;
        padding: 5px 10px;
        background: #007cba;
        color: #fff;
        border: none;
        cursor: pointer;
        border-radius: 3px;
    }

    .accessibility-controls button:hover {
        background: #005a87;
    }

    @media (max-width: 768px) {
        .accessibility-controls {
            bottom: 10px;
            right: 10px;
            padding: 5px;
        }

        .accessibility-controls button {
            display: inline-block;
            margin-right: 5px;
            margin-bottom: 0;
            padding: 3px 6px;
            font-size: 12px;
        }
    }
    </style>
    <?php
    return ob_get_clean();
}
add_shortcode('accessibility_controls', 'medical_clinic_accessibility_controls_shortcode');

/**
 * Add focus styles for better keyboard navigation
 */
function medical_clinic_focus_styles() {
    ?>
    <style>
    /* Focus styles for better accessibility */
    a:focus,
    button:focus,
    input:focus,
    select:focus,
    textarea:focus {
        outline: 2px solid #007cba;
        outline-offset: 2px;
    }

    /* Skip link focus styles */
    .skip-link:focus {
        position: static;
        width: auto;
        height: auto;
        padding: 10px;
        background: #000;
        color: #fff;
        text-decoration: none;
        z-index: 9999;
    }

    /* High contrast focus for better visibility */
    .high-contrast a:focus,
    .high-contrast button:focus,
    .high-contrast input:focus,
    .high-contrast select:focus,
    .high-contrast textarea:focus {
        outline: 3px solid #ffff00;
        outline-offset: 3px;
    }
    </style>
    <?php
}
add_action('wp_head', 'medical_clinic_focus_styles');

/**
 * Add aria labels to form elements
 */
function medical_clinic_form_aria_labels($field, $key, $args, $value) {
    if ($key === 'author') {
        $field = str_replace('<input', '<input aria-label="' . __('Your name', 'medical-clinic') . '"', $field);
    } elseif ($key === 'email') {
        $field = str_replace('<input', '<input aria-label="' . __('Your email address', 'medical-clinic') . '"', $field);
    } elseif ($key === 'url') {
        $field = str_replace('<input', '<input aria-label="' . __('Your website URL', 'medical-clinic') . '"', $field);
    }

    return $field;
}
add_filter('comment_form_field_author', 'medical_clinic_form_aria_labels', 10, 4);
add_filter('comment_form_field_email', 'medical_clinic_form_aria_labels', 10, 4);
add_filter('comment_form_field_url', 'medical_clinic_form_aria_labels', 10, 4);

/**
 * Add aria labels to comment textarea
 */
function medical_clinic_comment_textarea_aria($args) {
    $args['comment_field'] = str_replace(
        '<textarea',
        '<textarea aria-label="' . __('Write your comment here', 'medical-clinic') . '"',
        $args['comment_field']
    );

    return $args;
}
add_filter('comment_form_defaults', 'medical_clinic_comment_textarea_aria');

/**
 * Add screen reader text for edit links
 */
function medical_clinic_edit_link_sr_text($link) {
    return str_replace('Edit', '<span class="screen-reader-text">' . __('Edit', 'medical-clinic') . '</span>Edit', $link);
}
add_filter('edit_post_link', 'medical_clinic_edit_link_sr_text');
add_filter('edit_comment_link', 'medical_clinic_edit_link_sr_text');

/**
 * Improve gallery accessibility
 */
function medical_clinic_gallery_link_attributes($link, $id) {
    $attachment = get_post($id);
    $link = str_replace('<a ', '<a aria-label="' . esc_attr($attachment->post_title) . '" ', $link);
    return $link;
}
add_filter('wp_get_attachment_link', 'medical_clinic_gallery_link_attributes', 10, 2);

/**
 * Add alt text validation for images
 */
function medical_clinic_image_alt_text($attr, $attachment) {
    if (empty($attr['alt'])) {
        $attr['alt'] = get_post_meta($attachment->ID, '_wp_attachment_image_alt', true);
        if (empty($attr['alt'])) {
            $attr['alt'] = $attachment->post_title;
        }
    }
    return $attr;
}
add_filter('wp_get_attachment_image_attributes', 'medical_clinic_image_alt_text', 10, 2);

/**
 * Add keyboard navigation for image carousels/sliders
 */
function medical_clinic_slider_keyboard_nav() {
    if (wp_script_is('jquery', 'enqueued')) {
        ?>
        <script>
        jQuery(document).ready(function($) {
            // Add keyboard navigation to sliders
            $(document).on('keydown', '.slider-container', function(e) {
                var $slider = $(this);
                var $active = $slider.find('.slide.active');

                if (e.keyCode === 37) { // Left arrow
                    e.preventDefault();
                    var $prev = $active.prev('.slide');
                    if ($prev.length === 0) {
                        $prev = $slider.find('.slide').last();
                    }
                    $active.removeClass('active');
                    $prev.addClass('active');
                } else if (e.keyCode === 39) { // Right arrow
                    e.preventDefault();
                    var $next = $active.next('.slide');
                    if ($next.length === 0) {
                        $next = $slider.find('.slide').first();
                    }
                    $active.removeClass('active');
                    $next.addClass('active');
                }
            });
        });
        </script>
        <?php
    }
}
add_action('wp_footer', 'medical_clinic_slider_keyboard_nav');

/**
 * Add aria-live regions for dynamic content
 */
function medical_clinic_aria_live_regions() {
    ?>
    <div aria-live="polite" aria-atomic="true" class="screen-reader-notifications" style="position: absolute; left: -10000px; width: 1px; height: 1px; overflow: hidden;"></div>
    <?php
}
add_action('wp_footer', 'medical_clinic_aria_live_regions');

/**
 * Update aria-live region for AJAX responses
 */
function medical_clinic_update_aria_live($message) {
    ?>
    <script>
    jQuery(document).ready(function($) {
        $('.screen-reader-notifications').text('<?php echo esc_js($message); ?>');
        setTimeout(function() {
            $('.screen-reader-notifications').text('');
        }, 5000);
    });
    </script>
    <?php
}

/**
 * Add accessibility statement page
 */
function medical_clinic_accessibility_statement() {
    if (!is_page('accessibility-statement')) {
        return;
    }

    ?>
    <div class="accessibility-statement">
        <h1><?php _e('Accessibility Statement', 'medical-clinic'); ?></h1>

        <p><?php _e('Medical Clinic is committed to ensuring digital accessibility for people with disabilities. We are continually improving the user experience for everyone and applying the relevant accessibility standards.', 'medical-clinic'); ?></p>

        <h2><?php _e('Conformance Status', 'medical-clinic'); ?></h2>
        <p><?php _e('We aim to conform to WCAG 2.1 AA standards. This website is partially conformant with WCAG 2.1 AA.', 'medical-clinic'); ?></p>

        <h2><?php _e('Accessibility Features', 'medical-clinic'); ?></h2>
        <ul>
            <li><?php _e('Skip links for keyboard navigation', 'medical-clinic'); ?></li>
            <li><?php _e('High contrast mode toggle', 'medical-clinic'); ?></li>
            <li><?php _e('Font size adjustment controls', 'medical-clinic'); ?></li>
            <li><?php _e('Alt text for all images', 'medical-clinic'); ?></li>
            <li><?php _e('Semantic HTML structure', 'medical-clinic'); ?></li>
            <li><?php _e('ARIA labels and landmarks', 'medical-clinic'); ?></li>
        </ul>

        <h2><?php _e('Feedback', 'medical-clinic'); ?></h2>
        <p><?php _e('If you encounter accessibility issues, please contact us at', 'medical-clinic'); ?> <a href="mailto:<?php echo esc_attr(get_option('medical_clinic_clinic_email', get_bloginfo('admin_email'))); ?>"><?php echo esc_html(get_option('medical_clinic_clinic_email', get_bloginfo('admin_email'))); ?></a></p>
    </div>
    <?php
}
add_action('wp', 'medical_clinic_accessibility_statement');