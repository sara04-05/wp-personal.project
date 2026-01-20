<?php
/**
 * Performance optimizations for Medical Clinic Theme
 *
 * @package Medical_Clinic_Theme
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Performance optimization setup
 */
function medical_clinic_performance_setup() {
    // Enable lazy loading for images
    add_filter('wp_get_attachment_image_attributes', 'medical_clinic_lazy_loading', 10, 3);
    add_filter('the_content', 'medical_clinic_lazy_load_content_images');
    add_filter('post_thumbnail_html', 'medical_clinic_lazy_load_post_thumbnail');

    // Optimize database queries
    add_action('wp_loaded', 'medical_clinic_optimize_queries');

    // Add caching headers
    add_action('send_headers', 'medical_clinic_cache_headers');

    // Minify HTML output
    if (!is_admin() && !is_user_logged_in()) {
        add_action('wp_loaded', 'medical_clinic_html_minification');
    }

    // Defer JavaScript loading
    add_filter('script_loader_tag', 'medical_clinic_defer_scripts', 10, 3);

    // Remove query strings from static resources
    add_filter('script_loader_src', 'medical_clinic_remove_query_strings', 15, 1);
    add_filter('style_loader_src', 'medical_clinic_remove_query_strings', 15, 1);

    // Optimize Google Fonts loading
    add_action('wp_enqueue_scripts', 'medical_clinic_optimize_google_fonts');

    // Add preload for critical resources
    add_action('wp_head', 'medical_clinic_preload_critical_resources', 1);

    // Optimize emoji loading
    add_action('init', 'medical_clinic_disable_emojis');

    // Clean up wp_head
    add_action('init', 'medical_clinic_cleanup_wp_head');
}
add_action('after_setup_theme', 'medical_clinic_performance_setup');

/**
 * Lazy loading for images
 */
function medical_clinic_lazy_loading($attr, $attachment, $size) {
    if (!is_admin() && !wp_doing_ajax()) {
        $attr['loading'] = 'lazy';
        $attr['decoding'] = 'async';
    }
    return $attr;
}

/**
 * Lazy load content images
 */
function medical_clinic_lazy_load_content_images($content) {
    if (!is_admin() && !wp_doing_ajax() && !is_feed()) {
        $content = preg_replace_callback(
            '/<img([^>]+)src=["\']([^"\']+)["\']([^>]*)>/i',
            function($matches) {
                $img_tag = $matches[0];
                if (strpos($img_tag, 'loading=') === false) {
                    $img_tag = str_replace('<img', '<img loading="lazy" decoding="async"', $img_tag);
                }
                return $img_tag;
            },
            $content
        );
    }
    return $content;
}

/**
 * Lazy load post thumbnails
 */
function medical_clinic_lazy_load_post_thumbnail($html) {
    if (!is_admin() && !wp_doing_ajax()) {
        $html = str_replace('<img', '<img loading="lazy" decoding="async"', $html);
    }
    return $html;
}

/**
 * Optimize database queries
 */
function medical_clinic_optimize_queries() {
    // Disable pingbacks and trackbacks
    add_filter('xmlrpc_methods', function($methods) {
        unset($methods['pingback.ping']);
        unset($methods['pingback.extensions.getPingbacks']);
        return $methods;
    });

    // Remove unnecessary post revisions
    if (!defined('WP_POST_REVISIONS')) {
        define('WP_POST_REVISIONS', 5);
    }

    // Optimize autosave interval
    if (!defined('AUTOSAVE_INTERVAL')) {
        define('AUTOSAVE_INTERVAL', 300); // 5 minutes
    }
}

/**
 * Add caching headers
 */
function medical_clinic_cache_headers() {
    if (!is_user_logged_in() && !is_admin()) {
        // Cache static resources for 1 year
        if (isset($_SERVER['REQUEST_URI']) && preg_match('/\.(css|js|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$/', $_SERVER['REQUEST_URI'])) {
            header('Cache-Control: public, max-age=31536000');
            header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 31536000) . ' GMT');
        }
        // Cache pages for 1 hour
        elseif (!is_page() || !preg_match('/\?/', $_SERVER['REQUEST_URI'])) {
            header('Cache-Control: public, max-age=3600');
            header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 3600) . ' GMT');
        }
    }
}

/**
 * HTML minification
 */
function medical_clinic_html_minification() {
    ob_start('medical_clinic_minify_html');
}

/**
 * Minify HTML output
 */
function medical_clinic_minify_html($buffer) {
    if (substr($buffer, 0, 5) === '<?xml') {
        return $buffer;
    }

    // Remove HTML comments (except IE and conditional comments)
    $buffer = preg_replace('/<!--(?!\s*(?:\[if [^\]]+]|<!|>))(?:(?!-->).)*-->/s', '', $buffer);

    // Remove whitespace between tags
    $buffer = preg_replace('/>\s+</', '><', $buffer);

    // Remove whitespace at the beginning and end of the buffer
    $buffer = trim($buffer);

    return $buffer;
}

/**
 * Defer JavaScript loading
 */
function medical_clinic_defer_scripts($tag, $handle, $src) {
    // List of scripts to defer
    $defer_scripts = array(
        'jquery-migrate',
        'medical-clinic-main-js',
        'medical-clinic-ajax-js'
    );

    if (in_array($handle, $defer_scripts)) {
        return str_replace('<script ', '<script defer ', $tag);
    }

    return $tag;
}

/**
 * Remove query strings from static resources
 */
function medical_clinic_remove_query_strings($src) {
    if (strpos($src, 'ver=')) {
        $src = remove_query_arg('ver', $src);
    }
    return $src;
}

/**
 * Optimize Google Fonts loading
 */
function medical_clinic_optimize_google_fonts() {
    // Remove existing Google Fonts enqueue if any
    wp_dequeue_style('google-fonts');

    // Add preconnect for Google Fonts
    add_filter('wp_resource_hints', function($hints, $relation_type) {
        if ('preconnect' === $relation_type) {
            $hints[] = array(
                'href' => 'https://fonts.gstatic.com',
                'crossorigin' => '',
            );
        }
        return $hints;
    }, 10, 2);

    // Enqueue Google Fonts with display=swap
    wp_enqueue_style(
        'medical-clinic-google-fonts',
        'https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&family=Roboto:wght@300;400;500;700&display=swap',
        array(),
        null
    );
}

/**
 * Preload critical resources
 */
function medical_clinic_preload_critical_resources() {
    // Preload critical CSS
    echo '<link rel="preload" href="' . get_stylesheet_uri() . '" as="style" onload="this.onload=null;this.rel=\'stylesheet\'">';

    // Preload critical fonts
    echo '<link rel="preload" href="https://fonts.gstatic.com/s/opensans/v27/mem8YaGs126MiZpBA-UFVZ0bf8pkAg.woff2" as="font" type="font/woff2" crossorigin>';
    echo '<link rel="preload" href="https://fonts.gstatic.com/s/roboto/v29/KFOmCnqEu92Fr1Mu4mxK.woff2" as="font" type="font/woff2" crossorigin>';

    // Preload critical images (hero image, logo, etc.)
    $hero_image = get_theme_mod('medical_clinic_hero_image');
    if ($hero_image) {
        echo '<link rel="preload" href="' . esc_url($hero_image) . '" as="image">';
    }

    $logo = get_theme_mod('custom_logo');
    if ($logo) {
        $logo_url = wp_get_attachment_image_url($logo, 'full');
        if ($logo_url) {
            echo '<link rel="preload" href="' . esc_url($logo_url) . '" as="image">';
        }
    }
}

/**
 * Disable emojis
 */
function medical_clinic_disable_emojis() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
    add_filter('tiny_mce_plugins', 'medical_clinic_disable_emojis_tinymce');
}

/**
 * Disable emojis in TinyMCE
 */
function medical_clinic_disable_emojis_tinymce($plugins) {
    if (is_array($plugins)) {
        return array_diff($plugins, array('wpemoji'));
    } else {
        return array();
    }
}

/**
 * Clean up wp_head
 */
function medical_clinic_cleanup_wp_head() {
    // Remove unnecessary actions from wp_head
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wp_shortlink_wp_head');
    remove_action('wp_head', 'adjacent_posts_rel_link_wp_head');
    remove_action('wp_head', 'feed_links_extra', 3);
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_head', 'wp_resource_hints', 2);

    // Remove DNS prefetch for WordPress.org
    add_filter('wp_resource_hints', function($hints, $relation_type) {
        if ('dns-prefetch' === $relation_type) {
            $hints = array_filter($hints, function($hint) {
                return strpos($hint, 'wordpress.org') === false;
            });
        }
        return $hints;
    }, 10, 2);
}

/**
 * Optimize images on upload
 */
function medical_clinic_optimize_image_on_upload($metadata, $attachment_id) {
    // Compress images
    if (function_exists('wp_get_image_editor')) {
        $file = get_attached_file($attachment_id);
        $editor = wp_get_image_editor($file);

        if (!is_wp_error($editor)) {
            $editor->set_quality(85); // Compress to 85% quality
            $editor->save($file);
        }
    }

    return $metadata;
}
add_filter('wp_generate_attachment_metadata', 'medical_clinic_optimize_image_on_upload', 10, 2);

/**
 * Add WebP support
 */
function medical_clinic_webp_support() {
    add_filter('upload_mimes', function($mimes) {
        $mimes['webp'] = 'image/webp';
        return $mimes;
    });

    add_filter('wp_check_filetype_and_ext', function($data, $file, $filename, $mimes) {
        $filetype = wp_check_filetype($filename, $mimes);
        return array(
            'ext' => $filetype['ext'],
            'type' => $filetype['type'],
            'proper_filename' => $data['proper_filename']
        );
    }, 10, 4);
}
add_action('init', 'medical_clinic_webp_support');

/**
 * Optimize database with cleanup functions
 */
function medical_clinic_database_cleanup() {
    global $wpdb;

    // Delete orphaned post meta
    $wpdb->query("
        DELETE pm
        FROM {$wpdb->postmeta} pm
        LEFT JOIN {$wpdb->posts} wp ON wp.ID = pm.post_id
        WHERE wp.ID IS NULL
    ");

    // Delete orphaned comment meta
    $wpdb->query("
        DELETE cm
        FROM {$wpdb->commentmeta} cm
        LEFT JOIN {$wpdb->comments} wc ON wc.comment_ID = cm.comment_id
        WHERE wc.comment_ID IS NULL
    ");

    // Delete orphaned user meta
    $wpdb->query("
        DELETE um
        FROM {$wpdb->usermeta} um
        LEFT JOIN {$wpdb->users} wu ON wu.ID = um.user_id
        WHERE wu.ID IS NULL
    ");

    // Delete spam comments older than 30 days
    $wpdb->query("
        DELETE FROM {$wpdb->comments}
        WHERE comment_approved = 'spam'
        AND comment_date < DATE_SUB(NOW(), INTERVAL 30 DAY)
    ");

    // Delete trashed posts older than 30 days
    $wpdb->query("
        DELETE FROM {$wpdb->posts}
        WHERE post_status = 'trash'
        AND post_date < DATE_SUB(NOW(), INTERVAL 30 DAY)
    ");
}

/**
 * Add performance monitoring
 */
function medical_clinic_performance_monitoring() {
    if (current_user_can('manage_options') && isset($_GET['performance_check'])) {
        global $wpdb;

        $stats = array(
            'total_posts' => $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_status = 'publish'"),
            'total_comments' => $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->comments} WHERE comment_approved = '1'"),
            'total_users' => $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->users}"),
            'db_size' => $wpdb->get_var("SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) as size FROM information_schema.TABLES WHERE table_schema = '" . DB_NAME . "'"),
            'query_count' => get_num_queries(),
            'load_time' => timer_stop(0, 3)
        );

        wp_send_json($stats);
    }
}
add_action('wp_ajax_performance_check', 'medical_clinic_performance_monitoring');

/**
 * Add performance dashboard widget
 */
function medical_clinic_performance_dashboard_widget() {
    wp_add_dashboard_widget(
        'medical_clinic_performance_widget',
        __('Site Performance', 'medical-clinic'),
        'medical_clinic_performance_widget_content'
    );
}
add_action('wp_dashboard_setup', 'medical_clinic_performance_dashboard_widget');

/**
 * Performance dashboard widget content
 */
function medical_clinic_performance_widget_content() {
    ?>
    <div id="performance-stats">
        <p><?php _e('Loading performance data...', 'medical-clinic'); ?></p>
    </div>

    <script>
    jQuery(document).ready(function($) {
        $.ajax({
            url: ajaxurl,
            data: {
                action: 'performance_check',
                performance_check: 1
            },
            success: function(response) {
                $('#performance-stats').html(`
                    <ul>
                        <li><strong><?php _e('Total Posts:', 'medical-clinic'); ?></strong> ${response.total_posts}</li>
                        <li><strong><?php _e('Total Comments:', 'medical-clinic'); ?></strong> ${response.total_comments}</li>
                        <li><strong><?php _e('Total Users:', 'medical-clinic'); ?></strong> ${response.total_users}</li>
                        <li><strong><?php _e('Database Size:', 'medical-clinic'); ?></strong> ${response.db_size} MB</li>
                        <li><strong><?php _e('Queries:', 'medical-clinic'); ?></strong> ${response.query_count}</li>
                        <li><strong><?php _e('Load Time:', 'medical-clinic'); ?></strong> ${response.load_time}s</li>
                    </ul>
                `);
            }
        });
    });
    </script>
    <?php
}

/**
 * Add critical CSS inline
 */
function medical_clinic_critical_css() {
    if (!is_admin() && !is_user_logged_in()) {
        $critical_css = "
            body { font-family: 'Open Sans', sans-serif; margin: 0; padding: 0; }
            .site-header { background: #007cba; color: #fff; padding: 1rem; }
            .site-main { max-width: 1200px; margin: 0 auto; padding: 2rem; }
            .hero-section { background: linear-gradient(135deg, #007cba 0%, #005a87 100%); color: #fff; padding: 4rem 2rem; text-align: center; }
            .btn { display: inline-block; padding: 0.75rem 1.5rem; background: #007cba; color: #fff; text-decoration: none; border-radius: 4px; }
            .btn:hover { background: #005a87; }
        ";

        echo '<style>' . $critical_css . '</style>';
    }
}
add_action('wp_head', 'medical_clinic_critical_css', 5);

/**
 * Defer non-critical CSS
 */
function medical_clinic_defer_css() {
    if (!is_admin() && !is_user_logged_in()) {
        add_filter('style_loader_tag', function($tag, $handle) {
            $defer_styles = array('medical-clinic-style');

            if (in_array($handle, $defer_styles)) {
                $tag = str_replace('rel=\'stylesheet\'', 'rel=\'preload\' as=\'style\' onload="this.onload=null;this.rel=\'stylesheet\'"', $tag);
                $tag .= '<noscript>' . str_replace('rel=\'preload\' as=\'style\' onload="this.onload=null;this.rel=\'stylesheet\'"', 'rel=\'stylesheet\'', $tag) . '</noscript>';
            }

            return $tag;
        }, 10, 2);
    }
}
add_action('wp_enqueue_scripts', 'medical_clinic_defer_css', 999);